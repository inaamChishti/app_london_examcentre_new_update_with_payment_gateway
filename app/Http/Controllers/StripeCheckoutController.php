<?php

namespace App\Http\Controllers;

use App\Models\ExamBooking;
use App\Models\OfferedSubject;
use App\Models\StripeWebhookLog;
use App\Models\StudentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class StripeCheckoutController extends Controller
{
    public function start(int $studentRequestId, Request $request)
    {
        $student = StudentRequest::findOrFail($studentRequestId);

        // Access Arrangements candidates now proceed to payment as normal once the
        // supporting evidence has been validated (see PublicController::submitStudent).
        // The Exams Team still reviews the request afterwards via the approval queue.

        if (!config('services.stripe.secret')) {
            return response()->json([
                'registration_reference' => $student->registration_reference,
                'message' => 'Online payment is not configured yet. Your registration has been saved; please contact the Exams Team and quote your registration reference ' . $student->registration_reference . '.'
            ], 422);
        }

        $boards = (array) $student->exam_board;
        $qualifications = (array) $student->course_type;
        $subjects = (array) $student->subject_name;
        $codes = (array) $student->subject_code;
        $tiers = (array) $student->tire;
        $neas = (array) $student->nea;

        $count = count($codes);
        if (
            !$count ||
            count($boards) !== $count ||
            count($qualifications) !== $count ||
            count($subjects) !== $count ||
            count($tiers) !== $count ||
            count($neas) !== $count
        ) {
            return response()->json(['message' => 'Your exam basket is incomplete. Please check your selections and try again.'], 422);
        }

        $lineItems = [];
        $totalPence = 0;
        $seen = [];
        $chargedNeaSubjects = [];

        for ($i = 0; $i < $count; $i++) {
            $key = implode('|', [
                $student->exam_session,
                $boards[$i],
                $qualifications[$i],
                $subjects[$i],
                $codes[$i],
            ]);
            if (isset($seen[$key])) {
                return response()->json(['message' => 'Duplicate exam selections are not allowed.'], 422);
            }
            $seen[$key] = true;

            if (!in_array($tiers[$i], ['N/A', 'Foundation Tier', 'Higher Tier'], true)) {
                return response()->json(['message' => 'An exam has an invalid tier selection. Please review your basket.'], 422);
            }

            if (!in_array($neas[$i], ['N/A', 'Carry Forward', "Frobel's NEA"], true)) {
                return response()->json(['message' => 'An exam has an invalid NEA selection. Please review your basket.'], 422);
            }

            $offering = OfferedSubject::query()
                ->where('session', $student->exam_session)
                ->where('examboard', $boards[$i])
                ->where('qualification', $qualifications[$i])
                ->where('code', $codes[$i])
                ->where('description', $subjects[$i])
                ->first();

            if (!$offering || !is_numeric($offering->amount) || (float) $offering->amount <= 0) {
                return response()->json(['message' => 'A selected exam is unavailable or does not have an approved price. Please contact the Exams Team.'], 422);
            }

            $pence = (int) round(((float) $offering->amount) * 100);
            $totalPence += $pence;
            $lineItems[] = [
                'price_data' => [
                    'currency' => strtolower(config('services.stripe.currency', 'gbp')),
                    'product_data' => [
                        'name' => $boards[$i] . ' — ' . $qualifications[$i] . ' — ' . $subjects[$i] . ' (' . $codes[$i] . ')',
                    ],
                    'unit_amount' => $pence,
                ],
                'quantity' => 1,
            ];

            if (($offering->nea_type ?? 'N/A') !== 'N/A' && ($neas[$i] ?? 'N/A') === 'N/A') {
                return response()->json(['message' => 'Please choose an NEA option for ' . $subjects[$i] . '.'], 422);
            }

            if (($neas[$i] ?? 'N/A') !== 'N/A' && ($offering->nea_type ?? 'N/A') === 'N/A') {
                return response()->json(['message' => 'NEA support is not available for ' . $subjects[$i] . '.'], 422);
            }

            if (($neas[$i] ?? 'N/A') === "Frobel's NEA") {
                if (!is_numeric($offering->nea_fee) || (float) $offering->nea_fee <= 0) {
                    return response()->json([
                        'registration_reference' => $student->registration_reference,
                        'message' => "The Frobel's NEA support fee for {$subjects[$i]} has not been configured. Please contact the Exams Team.",
                    ], 422);
                }

                $neaSubjectKey = implode('|', [$boards[$i], $qualifications[$i], $codes[$i], $subjects[$i]]);
                if (!isset($chargedNeaSubjects[$neaSubjectKey])) {
                    $chargedNeaSubjects[$neaSubjectKey] = true;
                    $neaPence = (int) round((float) $offering->nea_fee * 100);
                    $totalPence += $neaPence;
                    $lineItems[] = [
                        'price_data' => [
                            'currency' => strtolower(config('services.stripe.currency', 'gbp')),
                            'product_data' => [
                                'name' => "Frobel's NEA Support — " . $boards[$i] . ' — ' . $subjects[$i],
                            ],
                            'unit_amount' => $neaPence,
                        ],
                        'quantity' => 1,
                    ];
                }
            }
        }

        // ── Mock exam add-on line items ────────────────────────────────────────
        // mock_exam_addons is a JSON array stored on the StudentRequest.
        // Each entry is either null (not selected) or:
        //   { subject_index, addon_type, qualification_group, subject_name, subject_code, exam_board, fee }
        // Fee was resolved server-side in PublicController — we do NOT trust the browser value.
        // We re-verify against the live addon_fees table here as a second gate.
        $mockAddons = (array) ($student->mock_exam_addons ?? []);

        if (!empty($mockAddons)) {
            // Fresh fee map from DB — guards against price changes between form-load and checkout
            $liveMockFees = \App\Models\AddonFee::mockExamFeeMap();

            foreach ($mockAddons as $addon) {
                if (empty($addon) || !is_array($addon)) {
                    continue; // null = not selected for this subject
                }

                $group = $addon['qualification_group'] ?? null;
                if (!$group) {
                    continue;
                }

                $liveFee = $liveMockFees[$group] ?? null;

                // If the fee is not configured or is zero, block checkout rather
                // than silently charging £0 or skipping a charge.
                if ($liveFee === null || (float) $liveFee <= 0) {
                    return response()->json([
                        'registration_reference' => $student->registration_reference,
                        'message' => 'The mock exam fee for one of your subjects has not been configured. '
                            . 'Your registration has been saved as ' . $student->registration_reference
                            . '. Please contact the Exams Team.',
                    ], 422);
                }

                $addonPence  = (int) round((float) $liveFee * 100);
                $totalPence += $addonPence;

                $subjectLabel = trim(($addon['exam_board'] ?? '') . ' — ' . ($addon['qualification_group'] ?? '') . ' — ' . ($addon['subject_name'] ?? ''));
                $lineItems[] = [
                    'price_data' => [
                        'currency'     => strtolower(config('services.stripe.currency', 'gbp')),
                        'product_data' => [
                            'name' => 'Mock Exam: ' . $subjectLabel,
                        ],
                        'unit_amount'  => $addonPence,
                    ],
                    'quantity' => 1,
                ];
            }
        }
        // ─────────────────────────────────────────────────────────────────────

        // ── Practical endorsement add-on line items ───────────────────────────
        // practical_endorsement_addons is a JSON array on StudentRequest.
        // Only 'frobel_nea' choice generates a charge; 'carry_forward' is free (null fee).
        // We re-query offered_subjects.practical_endorsement_fee at checkout time (second
        // gate) so a fee change made between registration and payment is always applied —
        // consistent with how mock exam and predicted grades fees are double-verified.
        $practicalAddons = (array) ($student->practical_endorsement_addons ?? []);

        if (!empty($practicalAddons)) {
            foreach ($practicalAddons as $addon) {
                if (empty($addon) || !is_array($addon)) {
                    continue; // null = not selected for this subject
                }

                $neaChoice = $addon['nea_choice'] ?? 'none';

                if ($neaChoice === 'carry_forward') {
                    continue; // carry forward has no charge
                }

                if ($neaChoice !== 'frobel_nea') {
                    continue;
                }

                $group       = $addon['qualification_group'] ?? '';
                $board       = $addon['exam_board']          ?? '';
                $subject     = $addon['subject_name']        ?? '';
                $code        = $addon['subject_code']        ?? '';

                // Re-fetch the current fee from offered_subjects — same pattern as mock exam
                $practicalOffering = OfferedSubject::where('session',       $student->exam_session)
                    ->where('examboard',     $board)
                    ->where('code',          $code)
                    ->where('description',   $subject)
                    ->first();

                $liveFee = ($practicalOffering && is_numeric($practicalOffering->practical_endorsement_fee))
                    ? (float) $practicalOffering->practical_endorsement_fee
                    : null;

                if ($liveFee === null || $liveFee <= 0) {
                    return response()->json([
                        'registration_reference' => $student->registration_reference,
                        'message' => 'The practical endorsement fee for ' . $subject . ' has not been configured. '
                            . 'Your registration has been saved as ' . $student->registration_reference
                            . '. Please contact the Exams Team.',
                    ], 422);
                }

                $addonPence  = (int) round($liveFee * 100);
                $totalPence += $addonPence;

                $subjectLabel = trim($board . ' — ' . $group . ' — ' . $subject);
                $lineItems[]  = [
                    'price_data' => [
                        'currency'     => strtolower(config('services.stripe.currency', 'gbp')),
                        'product_data' => [
                            'name' => 'Practical Endorsement (Frobel NEA): ' . $subjectLabel,
                        ],
                        'unit_amount'  => $addonPence,
                    ],
                    'quantity' => 1,
                ];
            }
        }
        // ─────────────────────────────────────────────────────────────────────

        // ── Predicted Grades & UCAS Reference add-on line items ──────────────
        // predicted_grades_addons is a JSON array on StudentRequest.
        // Each entry is null (not selected) or has addon_type='predicted_grades' + fee.
        // Fee is re-verified against the live addon_fees table as a second gate.
        $predictedAddons = (array) ($student->predicted_grades_addons ?? []);

        if (!empty($predictedAddons)) {
            $livePredictedFees = \App\Models\AddonFee::predictedGradesFeeMap();

            foreach ($predictedAddons as $addon) {
                if (empty($addon) || !is_array($addon)) {
                    continue; // null = not selected for this subject
                }

                $group   = $addon['qualification_group'] ?? null;
                $subject = $addon['subject_name']        ?? '';
                $board   = $addon['exam_board']          ?? '';

                if (!$group) {
                    continue;
                }

                // Flat-fee predicted grades (Step 2 question — £150 fixed, not from addon_fees table)
                if (($addon['addon_type'] ?? '') === 'predicted_grades_flat') {
                    $flatFee = (float) ($addon['fee'] ?? 150.00);
                    if ($flatFee <= 0) continue;
                    $flatPence   = (int) round($flatFee * 100);
                    $totalPence += $flatPence;
                    $lineItems[] = [
                        'price_data' => [
                            'currency'     => strtolower(config('services.stripe.currency', 'gbp')),
                            'product_data' => ['name' => 'Predicted Grades & UCAS Reference (service fee)'],
                            'unit_amount'  => $flatPence,
                        ],
                        'quantity' => 1,
                    ];
                    continue;
                }

                $liveFee = $livePredictedFees[$group] ?? null;

                // Block checkout if fee is unconfigured — do not silently skip
                if ($liveFee === null || (float) $liveFee <= 0) {
                    return response()->json([
                        'registration_reference' => $student->registration_reference,
                        'message' => 'The predicted grades fee for one of your subjects has not been configured. '
                            . 'Your registration has been saved as ' . $student->registration_reference
                            . '. Please contact the Exams Team.',
                    ], 422);
                }

                $addonPence  = (int) round((float) $liveFee * 100);
                $totalPence += $addonPence;

                $subjectLabel = trim($board . ' — ' . $group . ' — ' . $subject);
                $lineItems[] = [
                    'price_data' => [
                        'currency'     => strtolower(config('services.stripe.currency', 'gbp')),
                        'product_data' => [
                            'name' => 'Predicted Grades & UCAS Reference: ' . $subjectLabel,
                        ],
                        'unit_amount'  => $addonPence,
                    ],
                    'quantity' => 1,
                ];
            }
        }
        // ─────────────────────────────────────────────────────────────────────

        if ($totalPence < 1) {
            return response()->json(['message' => 'The checkout total is invalid.'], 422);
        }

        $booking = ExamBooking::create([
            'student_request_id' => $student->id,
            'booking_reference' => 'EXM-' . strtoupper(Str::random(10)),
            'amount_pence' => $totalPence,
            'currency' => strtolower(config('services.stripe.currency', 'gbp')),
            'payment_status' => 'pending',
            'metadata' => ['exam_session' => $student->exam_session],
        ]);

        $payload = [
            'mode' => 'payment',
            'success_url' => route('stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('stripe.cancel', ['reference' => $booking->booking_reference]),
            'customer_email' => $student->email,
            'billing_address_collection' => 'required',
            'client_reference_id' => $booking->booking_reference,
            'metadata[booking_reference]' => $booking->booking_reference,
            'payment_intent_data[metadata][booking_reference]' => $booking->booking_reference,
            // Explicitly offer cards and Klarna. Stripe still checks merchant,
            // customer country, currency and transaction eligibility at checkout.
            'payment_method_types[0]' => 'card',
        ];

        if (config('services.stripe.klarna_enabled', true)) {
            $payload['payment_method_types[1]'] = 'klarna';
        }

        foreach ($lineItems as $index => $item) {
            $payload["line_items[{$index}][price_data][currency]"] = $item['price_data']['currency'];
            $payload["line_items[{$index}][price_data][product_data][name]"] = $item['price_data']['product_data']['name'];
            $payload["line_items[{$index}][price_data][unit_amount]"] = $item['price_data']['unit_amount'];
            $payload["line_items[{$index}][quantity]"] = 1;
        }

        // Payment methods are selected dynamically by Stripe Dashboard settings.
        // Stripe filters Klarna based on merchant, buyer, currency and order eligibility.

        try {
            $response = Http::withToken(config('services.stripe.secret'))
                ->asForm()
                ->post('https://api.stripe.com/v1/checkout/sessions', $payload);

            if (!$response->successful() || !$response->json('url')) {
                Log::error('Stripe Checkout session creation failed', [
                    'booking_reference' => $booking->booking_reference,
                    'status' => $response->status(),
                    'response' => $response->json(),
                ]);
                $booking->update(['payment_status' => 'checkout_failed']);
                return response()->json([
                    'message' => 'We could not start secure checkout. No payment has been taken. Please try again or contact the Exams Team and quote your registration reference ' . $student->registration_reference . '.',
                    'registration_reference' => $student->registration_reference,
                ], 502);
            }

            $booking->update(['stripe_checkout_session_id' => $response->json('id')]);

            return response()->json([
                'checkout_url' => $response->json('url'),
                'booking_reference' => $booking->booking_reference,
                'registration_reference' => $student->registration_reference,
            ]);
        } catch (\Throwable $exception) {
            Log::error('Stripe Checkout exception: ' . $exception->getMessage());
            $booking->update(['payment_status' => 'checkout_failed']);
            return response()->json([
                'registration_reference' => $student->registration_reference,
                'message' => 'Secure checkout is temporarily unavailable. No payment has been taken. Your registration has been saved as ' . $student->registration_reference . '. Please contact the Exams Team.',
            ], 502);
        }
    }

    public function success(Request $request)
    {
        $sessionId = $request->query('session_id');
        if (!$sessionId) {
            return redirect()->route('public.page')->with('error', 'Missing payment session reference.');
        }

        $booking = ExamBooking::where('stripe_checkout_session_id', $sessionId)->first();
        if (!$booking) {
            return redirect()->route('public.page')->with('error', 'We could not find this booking. Please contact the Exams Team.');
        }

        // The success redirect is not proof of payment. The signed webhook changes the status.
        return response()->view('student.payment-pending', compact('booking'));
    }

    public function cancel(string $reference)
    {
        $booking = ExamBooking::where('booking_reference', $reference)->firstOrFail();
        if ($booking->payment_status === 'pending') {
            $booking->update(['payment_status' => 'cancelled']);
        }

        return redirect()->route('public.page')->with('error',
            'Checkout was cancelled. Your registration details have been saved, but payment was not completed.');
    }

    public function webhook(Request $request)
    {
        $secret    = config('services.stripe.webhook_secret');
        $signature = $request->header('Stripe-Signature');
        $rawBody   = $request->getContent();
        $decoded   = json_decode($rawBody, true);
        $event     = is_array($decoded) ? $decoded : null;

        $eventType = $event['type'] ?? null;
        $session   = ($event && is_array($event['data']['object'] ?? null)) ? $event['data']['object'] : [];
        $reference = $session['metadata']['booking_reference'] ?? $session['client_reference_id'] ?? null;

        $log = [
            'event_id'          => $event['id'] ?? null,
            'event_type'        => $eventType,
            'booking_reference' => $reference,
            'payment_status'    => $session['payment_status'] ?? null,
            'amount_total'      => isset($session['amount_total']) ? (int) $session['amount_total'] : null,
            'currency'          => $session['currency'] ?? null,
            'payload'           => $event,
        ];

        // 1) Signature check — rejects forged or unsigned callers.
        $signatureValid = $secret && $signature && $this->validSignature($rawBody, $signature, $secret);
        if (!$signatureValid) {
            $this->logWebhook($log + [
                'signature_valid' => false,
                'status'          => 'rejected_signature',
                'http_status'     => 400,
                'message'         => 'Invalid or missing Stripe signature.',
            ]);
            return response('Invalid Stripe signature', 400);
        }
        $log['signature_valid'] = true;

        // 2) Payload must be valid JSON.
        if (!$event) {
            $this->logWebhook($log + [
                'status'      => 'invalid_payload',
                'http_status' => 400,
                'message'     => 'Request body was not valid JSON.',
            ]);
            return response('Invalid payload', 400);
        }

        // 3) Only handle the two payment-completion events.
        if (!in_array($eventType, ['checkout.session.completed', 'checkout.session.async_payment_succeeded'], true)) {
            $this->logWebhook($log + [
                'status'      => 'ignored',
                'http_status' => 200,
                'message'     => 'Event type not handled: ' . ($eventType ?? 'unknown'),
            ]);
            return response('ok', 200);
        }

        if (!$reference) {
            $this->logWebhook($log + [
                'status'      => 'no_reference',
                'http_status' => 200,
                'message'     => 'No booking reference found on the checkout session.',
            ]);
            return response('ok', 200);
        }

        if (($session['payment_status'] ?? '') !== 'paid') {
            $this->logWebhook($log + [
                'status'      => 'not_paid',
                'http_status' => 200,
                'message'     => 'Checkout session payment_status is not paid.',
            ]);
            return response('ok', 200);
        }

        $booking = ExamBooking::where('booking_reference', $reference)->first();
        if (!$booking) {
            $this->logWebhook($log + [
                'status'      => 'booking_not_found',
                'http_status' => 200,
                'message'     => 'No booking found for reference ' . $reference,
            ]);
            return response('ok', 200);
        }

        if ($booking->payment_status === 'paid_awaiting_review') {
            $this->logWebhook($log + [
                'status'      => 'already_processed',
                'http_status' => 200,
                'message'     => 'Booking already marked as paid_awaiting_review.',
            ]);
            return response('ok', 200);
        }

        // 4) Verify the paid amount/currency matches what we recorded.
        $expectedAmount = (int) $booking->amount_pence;
        if ((int) ($session['amount_total'] ?? 0) !== $expectedAmount ||
            strtolower($session['currency'] ?? '') !== strtolower($booking->currency)) {
            Log::critical('Stripe amount/currency mismatch for booking ' . $reference);
            $this->logWebhook($log + [
                'status'      => 'amount_mismatch',
                'http_status' => 400,
                'message'     => 'Amount/currency mismatch. Expected ' . $expectedAmount . ' ' . strtoupper($booking->currency)
                                 . ', received ' . (int) ($session['amount_total'] ?? 0) . ' ' . strtoupper((string) ($session['currency'] ?? '')),
            ]);
            return response('Amount mismatch', 400);
        }

        // 5) Mark as paid and email the candidate.
        $booking->update([
            'payment_status' => 'paid_awaiting_review',
            'stripe_payment_intent_id' => $session['payment_intent'] ?? null,
            'payment_method' => implode(',', $session['payment_method_types'] ?? ['stripe']),
            'paid_at' => now(),
        ]);

        $emailNote = 'Payment confirmation email sent.';
        try {
            $student = $booking->studentRequest;
            $subject = 'Frobel exam booking payment received - ' . $booking->booking_reference;
            $message = "Dear {$student->first_name} {$student->surname},\n\n"
                . "We have received your payment for exam booking {$booking->booking_reference}.\n"
                . "Amount: " . number_format($booking->amount_pence / 100, 2) . ' ' . strtoupper($booking->currency) . "\n\n"
                . "Your booking is now PAID — AWAITING REVIEW. Payment does not mean your exam entry is confirmed. "
                . "The Exams Team will check your details, availability and exam components before confirming entry.\n\n"
                . "Frobel Education Exams Team";
            \Illuminate\Support\Facades\Mail::raw($message, function ($mail) use ($student, $subject) {
                $mail->to($student->email)
                
                    // ->cc('exams@londonexamcentre.co.uk')
                    ->cc('developer@biztechsols.com')
                    ->subject($subject);
            });
        } catch (\Throwable $mailException) {
            Log::error('Paid booking email failed: ' . $mailException->getMessage());
            $emailNote = 'Email failed: ' . $mailException->getMessage();
        }

        $this->logWebhook($log + [
            'status'      => 'success',
            'http_status' => 200,
            'message'     => 'Booking marked paid_awaiting_review. ' . $emailNote,
        ]);

        return response('ok', 200);
    }

    private function logWebhook(array $attributes): void
    {
        try {
            StripeWebhookLog::create($attributes);
        } catch (\Throwable $e) {
            Log::error('Failed to write Stripe webhook log: ' . $e->getMessage());
        }
    }

    private function validSignature(string $payload, string $header, string $secret): bool
    {
        $timestamp = null;
        $signatures = [];
        foreach (explode(',', $header) as $part) {
            [$key, $value] = array_pad(explode('=', trim($part), 2), 2, null);
            if ($key === 't') $timestamp = $value;
            if ($key === 'v1') $signatures[] = $value;
        }

        if (!$timestamp || abs(time() - (int) $timestamp) > 300) {
            return false;
        }

        $expected = hash_hmac('sha256', $timestamp . '.' . $payload, $secret);
        foreach ($signatures as $signature) {
            if (is_string($signature) && hash_equals($expected, $signature)) {
                return true;
            }
        }

        return false;
    }
}
