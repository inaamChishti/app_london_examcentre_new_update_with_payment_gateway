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
        $entryTypes = is_array($student->entry_type) ? $student->entry_type : [];
        $hasEntryTypes = !empty($entryTypes);
        if ($hasEntryTypes && count($entryTypes) !== count($codes)) {
            return response()->json(['message' => 'Your saved entry type selections are incomplete. Please contact the Exams Team.'], 422);
        }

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

            if (!in_array($neas[$i], ['N/A', 'Carry Forward', "Frobel's NEA", 'Buy Practical'], true)) {
                return response()->json(['message' => 'An exam has an invalid NEA selection. Please review your basket.'], 422);
            }
            $entryType = $hasEntryTypes ? ($entryTypes[$i] ?? null) : null;
            if ($hasEntryTypes && !in_array($entryType, ['written','written_practical','practical_only'], true)) {
                return response()->json(['message' => 'An exam has an invalid entry type. Please review your basket.'], 422);
            }

            $offering = OfferedSubject::query()
                ->where('session', $student->exam_session)
                ->where('examboard', $boards[$i])
                ->where('qualification', $qualifications[$i])
                ->where('code', $codes[$i])
                ->where('description', $subjects[$i])
                ->first();

            if (!$offering || ((!$hasEntryTypes || $entryType !== 'practical_only') && (!is_numeric($offering->amount) || (float) $offering->amount <= 0))) {
                return response()->json(['message' => 'A selected exam is unavailable or does not have an approved price. Please contact the Exams Team.'], 422);
            }
            if ($offering->has_tier && !in_array($tiers[$i], ['Foundation Tier','Higher Tier'], true)) {
                return response()->json(['message' => 'A valid tier selection is required for ' . $subjects[$i] . '.'], 422);
            }
            if (!$offering->has_tier && $tiers[$i] !== 'N/A') {
                return response()->json(['message' => 'Tier selection is not available for ' . $subjects[$i] . '.'], 422);
            }

            $isPractical = ($offering->nea_type ?? 'N/A') === 'Practical';
            $practicalFee = is_numeric($offering->practical_endorsement_fee ?? null) ? (float) $offering->practical_endorsement_fee : 0;
            if ($hasEntryTypes && in_array($entryType, ['written_practical','practical_only'], true) && (!$isPractical || $practicalFee <= 0)) {
                return response()->json(['message' => 'The selected Practical entry type is not available for ' . $subjects[$i] . '.'], 422);
            }
            if ($hasEntryTypes && !$isPractical && $entryType !== 'written') {
                return response()->json(['message' => 'This subject only supports Written examination.'], 422);
            }
            if ($hasEntryTypes && $isPractical && in_array($entryType, ['written_practical','practical_only'], true) && ($neas[$i] ?? 'N/A') !== 'Buy Practical') {
                return response()->json(['message' => 'Practical Endorsement must be included for this entry type.'], 422);
            }
            if ($hasEntryTypes && !$isPractical && ($neas[$i] ?? 'N/A') === 'Buy Practical') {
                return response()->json(['message' => 'Buy Practical is only available for Practical subjects.'], 422);
            }

            $chargeAmount = (float) $offering->amount;
            $lineName = $boards[$i] . ' — ' . $qualifications[$i] . ' — ' . $subjects[$i] . ' (' . $codes[$i] . ')';
            if ($hasEntryTypes && $entryType === 'written_practical') {
                $chargeAmount += $practicalFee;
                $lineName .= ' — Written + Practical Endorsement';
            } elseif ($hasEntryTypes && $entryType === 'practical_only') {
                $chargeAmount = $practicalFee;
                $lineName .= ' — Practical Endorsement only';
            }
            $pence = (int) round($chargeAmount * 100);
            $totalPence += $pence;
            $lineItems[] = [
                'price_data' => [
                    'currency' => strtolower(config('services.stripe.currency', 'gbp')),
                    'product_data' => ['name' => $lineName],
                    'unit_amount' => $pence,
                ],
                'quantity' => 1,
            ];

            if (!$hasEntryTypes && ($offering->nea_type ?? 'N/A') !== 'N/A' && ($neas[$i] ?? 'N/A') === 'N/A') {
                return response()->json(['message' => 'Please choose an NEA option for ' . $subjects[$i] . '.'], 422);
            }

            if (($neas[$i] ?? 'N/A') !== 'N/A' && ($offering->nea_type ?? 'N/A') === 'N/A') {
                return response()->json(['message' => 'NEA support is not available for ' . $subjects[$i] . '.'], 422);
            }

            if (($neas[$i] ?? 'N/A') === "Frobel's NEA") {
                if (($offering->nea_type ?? 'N/A') === 'Practical') {
                    return response()->json(['message' => "Frobel's NEA support is not available for Practical subjects. Please choose Carry Forward or Buy Practical Endorsement."], 422);
                }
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

            // ── Buy Practical — charges practical_endorsement_fee (live DB re-fetch) ──
            if (($neas[$i] ?? 'N/A') === 'Buy Practical' && (!$hasEntryTypes || $entryType === 'written')) {
                if (($offering->nea_type ?? 'N/A') !== 'Practical') {
                    return response()->json(['message' => 'Buy Practical Endorsement is only available for Practical NEA subjects.'], 422);
                }
                if (!is_numeric($offering->practical_endorsement_fee) || (float) $offering->practical_endorsement_fee <= 0) {
                    return response()->json([
                        'registration_reference' => $student->registration_reference,
                        'message' => "The Practical Endorsement fee for {$subjects[$i]} has not been configured. Please contact the Exams Team.",
                    ], 422);
                }

                $pracSubjectKey = implode('|', [$boards[$i], $qualifications[$i], $codes[$i], $subjects[$i]]);
                if (!isset($chargedNeaSubjects[$pracSubjectKey])) {
                    $chargedNeaSubjects[$pracSubjectKey] = true;
                    $pracPence   = (int) round((float) $offering->practical_endorsement_fee * 100);
                    $totalPence += $pracPence;
                    $lineItems[] = [
                        'price_data' => [
                            'currency'     => strtolower(config('services.stripe.currency', 'gbp')),
                            'product_data' => [
                                'name' => 'Practical Endorsement — ' . $boards[$i] . ' — ' . $subjects[$i],
                            ],
                            'unit_amount'  => $pracPence,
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

        // Practical endorsement is charged through the unified NEA selection above.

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
            $subject = 'Payment received - ' . $booking->booking_reference;

            $logoPath = public_path('images/LondonExamCentre.png');
            $logoHtml = file_exists($logoPath)
                ? '<img src="' . asset('images/LondonExamCentre.png') . '" alt="London Exam Centre" style="height:70px;width:auto;object-fit:contain;">'
                : '<strong style="font-size:18px;color:#1a1a2e;">London Exam Centre</strong>';

            $candidateName = htmlspecialchars(trim(($student->first_name ?? '') . ' ' . ($student->surname ?? '')), ENT_QUOTES, 'UTF-8');
            $safeReference = htmlspecialchars($booking->booking_reference, ENT_QUOTES, 'UTF-8');
            $formattedAmount = number_format($booking->amount_pence / 100, 2);
            $currency = strtoupper($booking->currency);
            $amountDisplay = $currency === 'GBP' ? '£' . $formattedAmount : $formattedAmount . ' ' . $currency;

            $emailHtml = '<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>' . htmlspecialchars($subject, ENT_QUOTES, 'UTF-8') . '</title></head>
<body style="margin:0;padding:0;background-color:#f5f7fa;font-family:Arial,Helvetica,sans-serif;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f5f7fa;">
  <tr>
    <td align="center" style="padding:24px 16px;">

      <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;">

        <!-- HEADER -->
        <tr>
          <td style="padding:28px 36px 20px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
              <tr>
                <td style="vertical-align:middle;">' . $logoHtml . '</td>
                <td style="vertical-align:middle;text-align:right;">
                  <div style="font-size:24px;font-weight:700;color:#1a1a2e;font-family:Arial,sans-serif;">Payment received</div>
                  <div style="font-size:12px;color:#6b7280;margin-top:4px;font-family:Arial,sans-serif;">Exam booking acknowledgement</div>
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <!-- DIVIDER -->
        <tr><td style="padding:0 36px;"><hr style="border:0;border-top:1px solid #e5e7eb;margin:0;"></td></tr>

        <!-- BODY -->
        <tr>
          <td style="padding:24px 36px 0;">
            <p style="font-size:15px;color:#1a1a2e;margin:0 0 12px;font-family:Arial,sans-serif;"><strong>Dear ' . $candidateName . ',</strong></p>
            <p style="font-size:14px;color:#4b5563;line-height:1.7;margin:0 0 20px;font-family:Arial,sans-serif;">Thank you for your payment for the following examination booking.</p>
          </td>
        </tr>

        <!-- BOOKING REF + AMOUNT BOX -->
        <tr>
          <td style="padding:0 36px 20px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-clip:padding-box;background-color:#9aa0a64D;border:4px solid transparent;border-radius:8px;overflow:hidden;">
              <tr>
                <td width="50%" style="padding:16px 20px;border-right:1px solid #e2e8f0;vertical-align:top;">
                  <div style="font-size:11px;color:#000000;font-family:Arial,sans-serif;margin-bottom:6px;">Booking reference</div>
                  <div style="font-size:18px;font-weight:700;color:#000000;font-family:Arial,sans-serif;">' . $safeReference . '</div>
                </td>
                <td width="50%" style="padding:16px 20px;vertical-align:top;text-align:right;">
                  <div style="font-size:11px;color:#000000;font-family:Arial,sans-serif;margin-bottom:6px;">Amount received</div>
                  <div style="font-size:22px;font-weight:700;color:#000000;font-family:Arial,sans-serif;">' . $amountDisplay . '</div>
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <!-- AWAITING REVIEW BOX -->
        <tr>
          <td style="padding:0 36px 20px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#fffbf0;border:2px solid #f5a623;border-radius:8px;">
              <tr>
                <td style="padding:16px 18px;">
                  <div style="font-size:13px;font-weight:700;color:#c47d0a;font-family:Arial,sans-serif;margin-bottom:8px;">PAYMENT RECEIVED - AWAITING REVIEW</div>
                  <div style="font-size:13px;color:#374151;line-height:1.65;font-family:Arial,sans-serif;">Your payment does not confirm your examination entry. Our Exams Team will review your booking details, examination availability and required components before confirming your entry.</div>
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <!-- FOOTER TEXT -->
        <tr>
          <td style="padding:0 36px 28px;">
            <p style="font-size:14px;color:#4b5563;line-height:1.7;margin:0 0 12px;font-family:Arial,sans-serif;">Please retain this email for your records. We will contact you once your booking has been reviewed.</p>
            <p style="font-size:14px;color:#374151;margin:0;font-family:Arial,sans-serif;">Kind regards,<br><strong>Exams Team, London Exam Centre</strong></p>
          </td>
        </tr>

      </table>

      <!-- EMAIL FOOTER -->
      <table role="presentation" width="600" cellpadding="0" cellspacing="0">
        <tr>
          <td style="padding:16px;text-align:center;">
            <p style="font-size:11px;color:#9ca3af;line-height:1.7;margin:0;font-family:Arial,sans-serif;">
              140 Paul Street, Stratford, London, E15 4FF<br>
              <a href="mailto:exams@londonexamcentre.co.uk" style="color:#9ca3af;text-decoration:none;">exams@londonexamcentre.co.uk</a>
              &nbsp;|&nbsp;
              <a href="https://londonexamcentre.co.uk" style="color:#9ca3af;text-decoration:none;">londonexamcentre.co.uk</a>
            </p>
          </td>
        </tr>
      </table>

    </td>
  </tr>
</table>
</body>
</html>';

            \Illuminate\Support\Facades\Mail::html($emailHtml, function ($mail) use ($student, $subject) {
                $mail->to($student->email)
                    ->cc('developer@biztechsols.com')
                    ->subject($subject)
                    ->from('exams@londonexamcentre.co.uk', 'London Exam Centre');
            });        } catch (\Throwable $mailException) {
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
