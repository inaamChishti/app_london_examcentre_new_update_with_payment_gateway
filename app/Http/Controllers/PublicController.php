<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{OfferedSubject, Result, Layout, Session, User, Subjects, StudentRequest, StudentDetail, Payment, AccessPermission, CandidateAndUciNumber, SeatingArrangement};
use App\Models\CandidateInvoice;
use App\Models\ExamBooking;
use App\Models\AddonFee;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Message;
use Carbon\Carbon;
use App\Helpers\EmailLogHelper;


class PublicController extends Controller
{
    // public function showPublicPage()
    // {


    //     $current_session = Session::where('status', 'active')->first()->session_name;
    //     // dd($current_session);
    //     $subjectsData = OfferedSubject::where('session',$current_session)->select('examboard as examBoard', 'qualification as courseType', 'description as subjectName', 'code as subjectCode')
    //         ->orderBy('examboard')
    //         ->orderBy('qualification')
    //         ->orderBy('description')
    //         ->get();

    //     $data = [
    //         'boards' => $subjectsData->pluck('examBoard')->unique()->values(),
    //         'courseTypesByBoard' => $subjectsData->groupBy('examBoard')->map(function ($items) {
    //             return $items->pluck('courseType')->unique()->values();
    //         }),
    //         'subjectsByBoardAndCourse' => $subjectsData->groupBy(['examBoard', 'courseType'])->map(function ($courseTypes) {
    //             return $courseTypes->map(function ($subjects) {
    //                 return $subjects->mapWithKeys(function ($item) {
    //                     return [$item->subjectName => $item->subjectCode];
    //                 });
    //             });
    //         }),
    //         'sessions' => Session::all(), // Fetch all sessions
    //         'activeSession' => Session::where('status', 'active')->first()
    //     ];

    //     return view('student.addStudentPublic', $data);
    // }
    public function showPublicPage()
    {
        // Show only Summer 2027 in the dropdown (Autumn 2026 removed)
        $sessions = Session::whereIn('session_name', ['Summer 2027'])->get();
        $activeSession = Session::where('session_name', 'Summer 2027')->first();

        // Fetch subjects data for Summer 2027
        $subjectsData = OfferedSubject::select('examboard as examBoard', 'qualification as courseType', 'description as subjectName', 'code as subjectCode', 'session', 'amount', 'has_tier', 'nea_type', 'nea_fee', 'practical_endorsement_fee')
            ->whereIn('session', ['Summer 2027'])
            ->orderBy('examboard')
            ->orderBy('qualification')
            ->orderBy('description')
            ->get()
            ->groupBy('session');

        $optionCodesMap = \DB::table('option_codes as oc')
            ->leftJoin('subjects as s', 's.subjectCode', '=', 'oc.entry_code')
            ->whereNotNull('oc.specification_code')
            ->whereNotNull('oc.entry_code')
            ->select(
                'oc.specification_code',
                'oc.entry_code',
                \DB::raw('COALESCE(NULLIF(oc.component_name, ""), s.subjectName) as component_name')
            )
            ->orderBy('oc.entry_code')
            ->get()
            ->groupBy('specification_code')
            ->map(function ($rows) {
                return $rows->unique('entry_code')->values()->map(function ($row) {
                    return [
                        'entry_code' => $row->entry_code,
                        'component_name' => $row->component_name,
                    ];
                });
            });

        // Mock exam fee map keyed by qualification group: {GCSE: 140, IGCSE: 140, AS: 160, 'A-Level': 310}
        $mockExamFeeMap = \App\Models\AddonFee::mockExamFeeMap();

        // Predicted grades & UCAS reference fee map keyed by qualification group
        $predictedGradesFeeMap = \App\Models\AddonFee::predictedGradesFeeMap();

        $data = [
            'sessions' => $sessions,
            'activeSession' => $activeSession,
            'optionCodesMap' => $optionCodesMap,
            'mockExamFeeMap' => $mockExamFeeMap,
            'predictedGradesFeeMap' => $predictedGradesFeeMap,
            'subjectsBySession' => $subjectsData->map(function ($sessionSubjects) {
                return [
                    'boards' => $sessionSubjects->pluck('examBoard')->unique()->values(),
                    'qualifications' => $sessionSubjects->pluck('courseType')->unique()->values(),
                    'boardsByQualification' => $sessionSubjects->groupBy('courseType')->map(function ($items) {
                        return $items->pluck('examBoard')->unique()->values();
                    }),
                    'subjectsByQualificationAndBoard' => $sessionSubjects->groupBy(['courseType', 'examBoard'])->map(function ($boards) {
                        return $boards->map(function ($subjects) {
                            return $subjects->mapWithKeys(function ($item) {
                                // A-Level and AS-Level can never have tier — enforce here too
                                $q = strtolower((string) ($item->courseType ?? ''));
                                $hasTier = (bool) $item->has_tier;
                                if (str_contains($q, 'a level') || str_contains($q, 'a-level') ||
                                    str_contains($q, 'as level') || str_contains($q, 'as-level')) {
                                    $hasTier = false;
                                }
                                return [$item->subjectName => [
                                    'code'                   => $item->subjectCode,
                                    'amount'                 => $item->amount,
                                    'has_tier'               => $hasTier,
                                    'nea_type'               => $item->nea_type ?? 'N/A',
                                    'nea_fee'                => $item->nea_fee !== null ? (float) $item->nea_fee : null,
                                    'practical_endorsement_fee' => $item->practical_endorsement_fee !== null ? (float) $item->practical_endorsement_fee : null,
                                ]];
                            });
                        });
                    }),
                    'courseTypesByBoard' => $sessionSubjects->groupBy('examBoard')->map(function ($items) {
                        return $items->pluck('courseType')->unique()->values();
                    }),
                    'subjectsByBoardAndCourse' => $sessionSubjects->groupBy(['examBoard', 'courseType'])->map(function ($courseTypes) {
                        return $courseTypes->map(function ($subjects) {
                            return $subjects->mapWithKeys(function ($item) {
                                return [$item->subjectName => $item->subjectCode];
                            });
                        });
                    }),
                ];
            }),
        ];

        return view('student.addStudentPublic', $data);
    }

    /**
     * Handle offline payment (cash / bank transfer):
     * 1. Store payment slip if uploaded
     * 2. Calculate total server-side (same logic as Stripe path)
     * 3. Create ExamBooking (pending_offline) + CandidateInvoice (unpaid)
     * 4. Send invoice email to candidate + exams@londonexamcentre.co.uk
     * 5. Return manual_review-style JSON (no Stripe redirect)
     */
    private function handleOfflinePayment(StudentRequest $student, Request $request): \Illuminate\Http\JsonResponse
    {
        // ── 1. Store payment slip (optional) ─────────────────────────────────
        $slipPath = null;
        if ($request->hasFile('payment_slip')) {
            $slip     = $request->file('payment_slip');
            $slipName = 'payslip_' . time() . '.' . $slip->getClientOriginalExtension();
            $slip->move(public_path('studentDocs'), $slipName);
            $slipPath = 'studentDocs/' . $slipName;
            $student->update(['payment_slip_path' => $slipPath]);
        }

        // ── 2. Calculate server-side total (mirror StripeCheckoutController logic) ──
        $boards         = (array) $student->exam_board;
        $qualifications = (array) $student->course_type;
        $subjects       = (array) $student->subject_name;
        $codes          = (array) $student->subject_code;
        $count          = count($codes);
        $totalPence     = 0;
        $subjectLines   = []; // for the invoice email
        $chargedNeaSubjects = [];

        for ($i = 0; $i < $count; $i++) {
            $offering = OfferedSubject::where('session', $student->exam_session)
                ->where('examboard', $boards[$i])
                ->where('qualification', $qualifications[$i])
                ->where('code', $codes[$i])
                ->where('description', $subjects[$i])
                ->first();
            $price = ($offering && is_numeric($offering->amount) && (float) $offering->amount > 0)
                ? (float) $offering->amount : 0.0;
            $totalPence += (int) round($price * 100);
            $subjectLines[] = ($boards[$i] ?? '') . ' — ' . ($qualifications[$i] ?? '') . ' — ' . ($subjects[$i] ?? '') . ' (' . ($codes[$i] ?? '') . ')';

            if (($student->nea[$i] ?? 'N/A') === "Frobel's NEA") {
                $neaSubjectKey = implode('|', [$boards[$i] ?? '', $qualifications[$i] ?? '', $codes[$i] ?? '', $subjects[$i] ?? '']);
                if (!isset($chargedNeaSubjects[$neaSubjectKey])) {
                    $chargedNeaSubjects[$neaSubjectKey] = true;
                    $neaFee = (float) ($offering->nea_fee ?? 0);
                    $totalPence += (int) round($neaFee * 100);
                    $subjectLines[] = "Frobel's NEA support — " . ($subjects[$i] ?? '') . ' — £' . number_format($neaFee, 2);
                }
            }

            if (($student->nea[$i] ?? 'N/A') === 'Buy Practical') {
                $pracSubjectKey = implode('|', [$boards[$i] ?? '', $qualifications[$i] ?? '', $codes[$i] ?? '', $subjects[$i] ?? '']);
                if (!isset($chargedNeaSubjects[$pracSubjectKey])) {
                    $chargedNeaSubjects[$pracSubjectKey] = true;
                    $pracFee = ($offering && is_numeric($offering->practical_endorsement_fee))
                        ? (float) $offering->practical_endorsement_fee
                        : 0.0;
                    if ($pracFee > 0) {
                        $totalPence += (int) round($pracFee * 100);
                        $subjectLines[] = 'Practical Endorsement — ' . ($subjects[$i] ?? '') . ' — £' . number_format($pracFee, 2);
                    }
                }
            }
        }

        // Add-ons
        foreach ((array) ($student->mock_exam_addons ?? []) as $addon) {
            if (!is_array($addon) || empty($addon)) continue;
            $fee = AddonFee::mockExamFeeMap()[$addon['qualification_group'] ?? ''] ?? null;
            if ($fee) { $totalPence += (int) round((float) $fee * 100); $subjectLines[] = 'Mock exam — ' . ($addon['subject_name'] ?? ''); }
        }
        foreach ((array) ($student->predicted_grades_addons ?? []) as $addon) {
            if (!is_array($addon) || empty($addon)) continue;
            if (($addon['addon_type'] ?? '') === 'predicted_grades_flat') {
                $totalPence += (int) round((float) ($addon['fee'] ?? 150.00) * 100);
                $subjectLines[] = 'Predicted Grades & UCAS Reference (service fee)';
            } else {
                $fee = AddonFee::predictedGradesFeeMap()[$addon['qualification_group'] ?? ''] ?? null;
                if ($fee) { $totalPence += (int) round((float) $fee * 100); $subjectLines[] = 'Predicted Grades & UCAS Ref — ' . ($addon['subject_name'] ?? ''); }
            }
        }

        $totalGbp = $totalPence / 100;

        // ── 3. Create ExamBooking (pending_offline) ───────────────────────────
        $bookingRef = 'INV-' . strtoupper(Str::random(10));
        ExamBooking::create([
            'student_request_id' => $student->id,
            'booking_reference'  => $bookingRef,
            'amount_pence'       => $totalPence,
            'currency'           => strtolower(config('services.stripe.currency', 'gbp')),
            'payment_status'     => 'pending_offline',
            'payment_method'     => 'bank_transfer',
            'metadata'           => ['exam_session' => $student->exam_session],
        ]);

        // ── 4. Create CandidateInvoice (unpaid) ───────────────────────────────
        $paymentDeadline = now()->addDays(7)->format('Y-m-d');
        CandidateInvoice::create([
            'request_id'       => $student->id,
            'email'            => $student->email,
            'candidate_name'   => $student->first_name . ' ' . $student->surname,
            'subjects'         => $subjectLines,
            'total_fee'        => $totalGbp,
            'payment_deadline' => $paymentDeadline,
            'invoice_status'   => 'unpaid',
        ]);

        // ── 5. Build & send invoice email ─────────────────────────────────────
        $candidateName   = $student->first_name . ' ' . $student->surname;
        $deadlineFormatted = now()->addDays(7)->format('d/m/Y');
        $subjectsList    = '<ul style="margin:0;padding-left:20px;">';
        foreach ($subjectLines as $line) {
            $subjectsList .= '<li style="font-weight:bold;margin-bottom:4px;">' . htmlspecialchars($line) . '</li>';
        }
        $subjectsList .= '</ul>';

        $invoiceNumber   = $student->registration_reference;
        $invoiceDate     = now()->format('d/m/Y');

        // ── Build line items for the invoice table ────────────────────────────
        $lineItems = [];
        $lineIndex = 1;
        $boards2         = (array) $student->exam_board;
        $qualifications2 = (array) $student->course_type;
        $subjects2       = (array) $student->subject_name;
        $codes2          = (array) $student->subject_code;
        $entryTypes2     = is_array($student->entry_type) ? $student->entry_type : [];
        $chargedNea2     = [];

        for ($i = 0; $i < count($codes2); $i++) {
            $offering2 = OfferedSubject::where('session', $student->exam_session)
                ->where('examboard', $boards2[$i])
                ->where('qualification', $qualifications2[$i])
                ->where('code', $codes2[$i])
                ->where('description', $subjects2[$i])
                ->first();

            $entryType2 = $entryTypes2[$i] ?? 'written';
            $baseAmt    = ($offering2 && is_numeric($offering2->amount)) ? (float) $offering2->amount : 0.0;
            $pracAmt    = ($offering2 && is_numeric($offering2->practical_endorsement_fee)) ? (float) $offering2->practical_endorsement_fee : 0.0;

            if ($entryType2 === 'written_practical') {
                $itemAmt  = $baseAmt + $pracAmt;
                $itemDesc = ($qualifications2[$i] ?? '') . ' — ' . ($subjects2[$i] ?? '') . ' (' . ($codes2[$i] ?? '') . ')';
                $itemNote = 'Written examination + Practical Endorsement';
            } elseif ($entryType2 === 'practical_only') {
                $itemAmt  = $pracAmt;
                $itemDesc = ($qualifications2[$i] ?? '') . ' — ' . ($subjects2[$i] ?? '') . ' (' . ($codes2[$i] ?? '') . ')';
                $itemNote = 'Practical Endorsement only';
            } else {
                $itemAmt  = $baseAmt;
                $itemDesc = ($qualifications2[$i] ?? '') . ' — ' . ($subjects2[$i] ?? '') . ' (' . ($codes2[$i] ?? '') . ')';
                $itemNote = 'Written examination';
            }

            $lineItems[] = ['no' => $lineIndex++, 'desc' => $itemDesc, 'note' => $itemNote, 'qty' => 1, 'rate' => $itemAmt, 'amount' => $itemAmt];

            // NEA add-on
            if (($student->nea[$i] ?? 'N/A') === "Frobel's NEA") {
                $neaKey2 = implode('|', [$boards2[$i], $qualifications2[$i], $codes2[$i], $subjects2[$i]]);
                if (!isset($chargedNea2[$neaKey2])) {
                    $chargedNea2[$neaKey2] = true;
                    $neaFee2 = (float) ($offering2->nea_fee ?? 0);
                    if ($neaFee2 > 0) {
                        $lineItems[] = ['no' => $lineIndex++, 'desc' => "Frobel's NEA Support — " . ($subjects2[$i] ?? ''), 'note' => '', 'qty' => 1, 'rate' => $neaFee2, 'amount' => $neaFee2];
                    }
                }
            }
        }

        // Mock exam add-ons
        foreach ((array) ($student->mock_exam_addons ?? []) as $addon) {
            if (!is_array($addon) || empty($addon)) continue;
            $fee2 = AddonFee::mockExamFeeMap()[$addon['qualification_group'] ?? ''] ?? null;
            if ($fee2) {
                $lineItems[] = ['no' => $lineIndex++, 'desc' => 'Mock Exam — ' . ($addon['subject_name'] ?? ''), 'note' => ($addon['qualification_group'] ?? ''), 'qty' => 1, 'rate' => (float)$fee2, 'amount' => (float)$fee2];
            }
        }

        // Predicted grades add-ons
        foreach ((array) ($student->predicted_grades_addons ?? []) as $addon) {
            if (!is_array($addon) || empty($addon)) continue;
            if (($addon['addon_type'] ?? '') === 'predicted_grades_flat') {
                $flatFee2 = (float) ($addon['fee'] ?? 150.00);
                $lineItems[] = ['no' => $lineIndex++, 'desc' => 'Predicted Grades & UCAS Reference', 'note' => 'Once per candidate — flat fee', 'qty' => 1, 'rate' => $flatFee2, 'amount' => $flatFee2];
            } else {
                $fee2 = AddonFee::predictedGradesFeeMap()[$addon['qualification_group'] ?? ''] ?? null;
                if ($fee2) {
                    $lineItems[] = ['no' => $lineIndex++, 'desc' => 'Predicted Grades & UCAS Ref — ' . ($addon['subject_name'] ?? ''), 'note' => ($addon['qualification_group'] ?? ''), 'qty' => 1, 'rate' => (float)$fee2, 'amount' => (float)$fee2];
                }
            }
        }

        // ── Build items rows HTML ─────────────────────────────────────────────
        $itemRowsHtml = '';
        foreach ($lineItems as $li) {
            $itemRowsHtml .= '
            <tr>
                <td style="padding:8px 12px;font-size:13px;color:#374151;border-bottom:1px solid #f1f5f9;text-align:center;">' . $li['no'] . '</td>
                <td style="padding:8px 12px;font-size:13px;color:#374151;border-bottom:1px solid #f1f5f9;">
                    <strong>' . htmlspecialchars($li['desc']) . '</strong>'
                    . ($li['note'] ? '<br><span style="font-size:11px;color:#9ca3af;">' . htmlspecialchars($li['note']) . '</span>' : '') .
                '</td>
                <td style="padding:8px 12px;font-size:13px;color:#374151;border-bottom:1px solid #f1f5f9;text-align:center;">' . $li['qty'] . '</td>
                <td style="padding:8px 12px;font-size:13px;color:#374151;border-bottom:1px solid #f1f5f9;text-align:right;">£' . number_format($li['rate'], 2) . '</td>
                <td style="padding:8px 12px;font-size:13px;font-weight:600;color:#374151;border-bottom:1px solid #f1f5f9;text-align:right;">£' . number_format($li['amount'], 2) . '</td>
            </tr>';
        }

        $logoPath = public_path('images/LondonExamCentre.png');
        $logoHtml = file_exists($logoPath)
            ? '<img src="' . asset('images/LondonExamCentre.png') . '" alt="London Exam Centre" style="height:70px;width:auto;object-fit:contain;">'
            : '<strong style="font-size:18px;color:#1a1a2e;">London Exam Centre</strong>';

        $emailHtml = '<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Invoice ' . htmlspecialchars($invoiceNumber) . '</title></head>
<body style="font-family:Arial,sans-serif;background:#f5f7fa;padding:24px;color:#333;margin:0;">

<div style="max-width:700px;margin:0 auto;">

  <div style="background:#fff;border:1px solid #e2e8f0;border-radius:6px;padding:36px 44px;box-shadow:0 2px 16px rgba(0,0,0,.08);">

    <table style="width:100%;border-collapse:collapse;margin-bottom:14px;">
      <tr>
        <td style="vertical-align:top;">' . $logoHtml . '</td>
        <td style="vertical-align:top;text-align:right;">
          <div style="font-size:36px;font-weight:300;color:#1a1a2e;letter-spacing:-1px;line-height:1;">Invoice</div>
          <div style="font-size:13px;font-weight:600;color:#374151;margin-top:6px;">Invoice# ' . htmlspecialchars($invoiceNumber) . '</div>
          <div style="font-size:11px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.8px;margin-top:14px;">BALANCE DUE</div>
          <div style="font-size:22px;font-weight:800;color:#1a1a2e;margin-top:2px;">£' . number_format($totalGbp, 2) . '</div>
        </td>
      </tr>
    </table>

    <hr style="border:none;border-top:1.5px solid #e5e7eb;margin:0 0 14px;">

    <div style="margin-bottom:12px;">
      <strong style="font-size:14px;font-weight:700;color:#1a1a2e;display:block;margin-bottom:2px;">London Exam Centre</strong>
      <span style="font-size:12.5px;color:#4b5563;line-height:1.6;">
        140 Paul Street, Stratford, London – E15 4FF<br>
        exams@londonexamcentre.co.uk<br>
        londonexamcentre.co.uk
      </span>
    </div>

    <table style="width:100%;border-collapse:collapse;margin-bottom:14px;">
      <tr>
        <td style="width:50%;vertical-align:top;padding-right:20px;">
          <div style="font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.8px;margin-bottom:4px;">Bill To</div>
          <strong style="font-size:14px;font-weight:700;color:#1a1a2e;display:block;margin-bottom:2px;">' . htmlspecialchars($candidateName) . '</strong>
          <span style="font-size:12.5px;color:#4b5563;line-height:1.6;">
            ' . htmlspecialchars($student->email ?? '') . '<br>
            ' . htmlspecialchars(trim(($student->address_line1 ?? '') . ', ' . ($student->postcode ?? ''), ', ')) . '
          </span>
        </td>
        <td style="width:50%;vertical-align:top;text-align:right;">
          <table style="border-collapse:collapse;margin-left:auto;">
            <tr><td style="padding:2px 0;font-size:12.5px;color:#6b7280;padding-right:24px;text-align:left;">Invoice Date :</td><td style="padding:2px 0;font-size:12.5px;font-weight:600;color:#1a1a2e;text-align:right;">' . $invoiceDate . '</td></tr>
            <tr><td style="padding:2px 0;font-size:12.5px;color:#6b7280;padding-right:24px;text-align:left;">Terms :</td><td style="padding:2px 0;font-size:12.5px;font-weight:600;color:#1a1a2e;text-align:right;">Due on Receipt</td></tr>
            <tr><td style="padding:2px 0;font-size:12.5px;color:#6b7280;padding-right:24px;text-align:left;">Due Date :</td><td style="padding:2px 0;font-size:12.5px;font-weight:600;color:#1a1a2e;text-align:right;">' . $deadlineFormatted . '</td></tr>
            <tr><td style="padding:2px 0;font-size:12.5px;color:#6b7280;padding-right:24px;text-align:left;">Payment :</td><td style="padding:2px 0;font-size:12.5px;font-weight:600;color:#1a1a2e;text-align:right;">Bank Transfer / Cash</td></tr>
            <tr><td style="padding:2px 0;font-size:12.5px;color:#6b7280;padding-right:24px;text-align:left;">Session :</td><td style="padding:2px 0;font-size:12.5px;font-weight:600;color:#1a1a2e;text-align:right;">' . htmlspecialchars($student->exam_session ?? '') . '</td></tr>
          </table>
        </td>
      </tr>
    </table>

    <table style="width:100%;border-collapse:collapse;margin-bottom:0;">
      <thead>
        <tr style="background:#1a1a2e;">
          <th style="padding:8px 12px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.9px;color:#fff;text-align:center;width:36px;">#</th>
          <th style="padding:8px 12px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.9px;color:#fff;text-align:left;">Item &amp; Description</th>
          <th style="padding:8px 12px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.9px;color:#fff;text-align:center;width:50px;">Qty</th>
          <th style="padding:8px 12px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.9px;color:#fff;text-align:right;width:90px;">Rate</th>
          <th style="padding:8px 12px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.9px;color:#fff;text-align:right;width:100px;">Amount</th>
        </tr>
      </thead>
      <tbody>' . $itemRowsHtml . '
        <tr>
          <td colspan="5" style="padding:18px 0;text-align:center;border-bottom:none;">
            <span style="
              display:inline-block;
              font-size:52px;font-weight:900;
              color:rgba(176,42,55,0.13);
              border:7px solid rgba(176,42,55,0.13);
              border-radius:10px;
              padding:4px 24px;
              letter-spacing:10px;
              text-transform:uppercase;
              font-family:Arial,sans-serif;
              transform:rotate(-20deg);
              -webkit-transform:rotate(-20deg);
              white-space:nowrap;">UNPAID</span>
          </td>
        </tr>
      </tbody>
    </table>

    <table style="width:100%;border-collapse:collapse;border-top:1px solid #e5e7eb;margin-top:0;">
      <tr>
        <td style="width:60%;"></td>
        <td style="width:40%;">
          <table style="width:100%;border-collapse:collapse;">
            <tr>
              <td style="padding:6px 12px;font-size:13px;color:#374151;">Sub Total</td>
              <td style="padding:6px 12px;font-size:13px;font-weight:600;color:#374151;text-align:right;">£' . number_format($totalGbp, 2) . '</td>
            </tr>
            <tr style="background:#f3f4f6;">
              <td style="padding:9px 12px;font-size:15px;font-weight:800;color:#1a1a2e;">Total</td>
              <td style="padding:9px 12px;font-size:15px;font-weight:800;color:#1a1a2e;text-align:right;">£' . number_format($totalGbp, 2) . '</td>
            </tr>
            <tr style="background:#fdecea;">
              <td style="padding:9px 12px;font-size:15px;font-weight:800;color:#b02a37;">Balance Due</td>
              <td style="padding:9px 12px;font-size:15px;font-weight:800;color:#b02a37;text-align:right;">£' . number_format($totalGbp, 2) . '</td>
            </tr>
          </table>
        </td>
      </tr>
    </table>

    <div style="margin-top:16px;padding-top:14px;border-top:1.5px solid #e5e7eb;">
      <strong style="font-size:14px;font-weight:700;color:#1a1a2e;display:block;margin-bottom:6px;">Payment Instructions</strong>
      <p style="font-size:12.5px;color:#4b5563;line-height:1.6;margin:0 0 10px;">
        Please transfer the balance due to:<br>
        <strong>Bank:</strong> Barclays Bank<br>
        <strong>Account Name:</strong> SAEIN LIMITED<br>
        <strong>Account Number:</strong> 53047849<br>
        <strong>Sort Code:</strong> 20-37-21<br>
        <strong>Reference:</strong> ' . htmlspecialchars($invoiceNumber) . '
      </p>
      <p style="font-size:12px;color:#b02a37;font-weight:700;margin:0 0 8px;">
        Payment deadline: ' . $deadlineFormatted . '. Late payments will incur an additional fee.
      </p>
      <p style="font-size:12px;color:#4b5563;margin:0;">
        Once payment is made, email your receipt to
        <a href="mailto:exams@londonexamcentre.co.uk" style="color:#1a1a2e;">exams@londonexamcentre.co.uk</a>
        quoting reference <strong>' . htmlspecialchars($invoiceNumber) . '</strong>.
      </p>
    </div>

  </div>

  <div style="text-align:center;font-size:11px;color:#9ca3af;margin-top:16px;line-height:1.6;">
    140 Paul Street, Stratford, London – E15 4FF<br>
    <a href="mailto:exams@londonexamcentre.co.uk" style="color:#9ca3af;">exams@londonexamcentre.co.uk</a>
    &nbsp;|&nbsp; londonexamcentre.co.uk
  </div>

</div>
</body></html>';

        try {
            $logRecord = EmailLogHelper::log([
                'candidate_name'  => $candidateName,
                'email_address'   => $student->email,
                'uci_number'      => $student->uci_number ?? null,
                'subject_line'    => 'Exam Registration Invoice — ' . $student->registration_reference . ' [UNPAID]',
                'message'         => $emailHtml,
                'message_date'    => now(),
                'session'         => $student->exam_session,
                'sent_status'     => 'sent',
                'tracking_token'  => EmailLogHelper::generateTrackingToken(),
            ]);

            Mail::html($emailHtml, function ($mail) use ($student, $bookingRef) {
                // $mail->to([$student->email, 'exams@londonexamcentre.co.uk'])
                $mail->to([$student->email, 'developer@biztechsols.com'])
                
                    ->subject('Exam Registration Invoice — ' . $student->registration_reference . ' [UNPAID]')
                    ->from('exams@londonexamcentre.co.uk', 'London Exam Centre');
            });
        } catch (\Throwable $e) {
            Log::error('Offline invoice email failed: ' . $e->getMessage());
        }

        return response()->json([
            'manual_review'           => true,
            'offline_invoice'         => true,
            'registration_reference'  => $student->registration_reference,
            'message'                 => 'Your registration has been saved and an invoice has been emailed to ' . $student->email . '. Please pay £' . number_format($totalGbp, 2) . ' by bank transfer before ' . $deadlineFormatted . '. Quote your reference ' . $student->registration_reference . ' with your payment.',
        ]);
    }

    /**
     * Generate a unique registration reference for the given exam session.
     * Format: LEC-{yy}-{SERIES}-{0001}  e.g. LEC-27-SUM-0042
     * Series code is derived from the session name (Summer → SUM, Autumn → AUT,
     * November → NOV, January → JAN, fallback: first 3 letters of first word).
     * The sequence is per session and the candidate is re-checked against the
     * DB before insert (unique index is the final race-safety net).
     */

    /**
     * Resolve the nea_type for each basket subject from the offered_subjects table.
     *
     * Returns a JSON-ready array parallel to exam_board[], subject_name[] etc.
     * Values: 'N/A' | 'Coursework' | 'Speaking'
     * The browser-submitted nea_type_input[] is intentionally ignored — we always
     * re-fetch from the DB so the value cannot be tampered with client-side.
     *
     * @param  array       $boards
     * @param  array       $qualifications
     * @param  array       $codes
     * @param  array       $subjects
     * @param  string|null $session
     * @return array
     */
    private function resolveNeaTypes(array $boards, array $qualifications, array $codes, array $subjects, ?string $session): array
    {
        $count   = count($boards);
        $result  = [];

        for ($i = 0; $i < $count; $i++) {
            $offering = OfferedSubject::where('session',       $session)
                ->where('examboard',     $boards[$i]        ?? '')
                ->where('qualification', $qualifications[$i] ?? '')
                ->where('code',          $codes[$i]         ?? '')
                ->where('description',   $subjects[$i]      ?? '')
                ->first();

            $result[] = $offering ? ($offering->nea_type ?? 'N/A') : 'N/A';
        }

        return $result;
    }
    private function generateRegistrationReference(string $session): string
    {
        // ── Series code + 2-digit year from the session name ──
        $name   = trim((string) $session);
        $words  = preg_split('/\s+/', $name) ?: [];
        $series = strtoupper(substr($words[0] ?? 'EXM', 0, 3));
        $year   = '00';
        foreach ($words as $w) {
            if (preg_match('/\b(20\d{2})\b/', $w, $m)) { $year = substr($m[1], 2); break; }
        }
        if (preg_match('/\b(20\d{2})\b/', $name, $m)) $year = substr($m[1], 2);

        $prefix = 'LEC-' . $year . '-' . $series;

        // ── Next per-session sequence (padded, so max() string compare works) ──
        $last = StudentRequest::where('exam_session', $session)
            ->where('registration_reference', 'LIKE', $prefix . '-%')
            ->max('registration_reference');

        $seq = $last ? ((int) substr($last, strlen($prefix) + 1)) + 1 : 1;

        // ── DB check: keep bumping until the reference is free ──
        do {
            $reference = $prefix . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            $exists = StudentRequest::where('registration_reference', $reference)->exists();
            if ($exists) $seq++;
        } while ($exists && $seq < 10000);

        return $reference;
    }

  public function submitStudent(Request $request)
    {
        // Validate the submitted basket against the server-side exam catalogue.
        // Never trust prices or exam combinations sent by the browser.
        $validator = Validator::make($request->all(), [
            'session' => 'required|string|exists:sessions,session_name',
            'examBoard' => 'required|array|min:1',
            'examBoard.*' => 'required|string|max:255',
            'courseType' => 'required|array|min:1',
            'courseType.*' => 'required|string|max:255',
            'subjectName' => 'required|array|min:1',
            'subjectName.*' => 'required|string|max:255',
            'subjectCode' => 'required|array|min:1',
            'subjectCode.*' => 'required|string|max:100',
            'tire' => 'required|array|min:1',
            'tire.*' => 'nullable|in:N/A,Foundation Tier,Higher Tier',
            'nea' => 'required|array|min:1',
            'nea.*' => "nullable|in:N/A,Carry Forward,Frobel's NEA,Buy Practical",
            'entry_type' => 'required|array|min:1',
            'entry_type.*' => 'required|in:written,written_practical,practical_only',
            // ── File uploads — MIME type + size (Doc 2 §5) ───────────────────
            // mimes: checks actual file bytes, not just extension (prevents spoofing).
            // max: in kilobytes.
            // Photo and ID are mandatory (Step 3: "Mandatory photo and ID upload validation").
            'photo'                    => 'required|file|mimes:jpeg,jpg,png|max:5120',       // 5 MB
            'idDocument'               => 'required|file|mimes:jpeg,jpg,png,pdf|max:10240',  // 10 MB
            'supportingDocuments'      => 'nullable|array|max:10',
            'supportingDocuments.*'    => 'nullable|file|mimes:jpeg,jpg,png,pdf|max:10240',  // 10 MB each
            'result_sheets'            => 'nullable|array|max:10',
            'result_sheets.*'          => 'nullable|file|mimes:jpeg,jpg,png,pdf|max:10240',  // 10 MB each
            'additional_docs'          => 'nullable|array|max:20',
            'additional_docs.*'        => 'nullable|file|mimes:jpeg,jpg,png,pdf|max:10240',  // 10 MB each
        ]);

        $validator->after(function ($validator) use ($request) {
            $boards = $request->input('examBoard', []);
            $qualifications = $request->input('courseType', []);
            $subjects = $request->input('subjectName', []);
            $codes = $request->input('subjectCode', []);
            $tiers = $request->input('tire', []);
            $neas = $request->input('nea', []);
            $entryTypes = $request->input('entry_type', []);

            if (!is_string($request->input('session'))) {
                $validator->errors()->add('session', 'Please select a valid exam session.');
                return;
            }

            foreach ([$boards, $qualifications, $subjects, $codes, $tiers, $neas, $entryTypes] as $basketField) {
                if (!is_array($basketField)) {
                    $validator->errors()->add('basket', 'Your exam basket data is invalid. Please select your exams again.');
                    return;
                }
            }

            $count = count($boards);

            if (
                $count < 1 ||
                count($qualifications) !== $count ||
                count($subjects) !== $count ||
                count($codes) !== $count ||
                count($tiers) !== $count ||
                count($neas) !== $count ||
                count($entryTypes) !== $count
            ) {
                $validator->errors()->add('basket', 'Your exam basket is incomplete. Please remove the selections and add them again.');
                return;
            }

            $seen = [];
            foreach ($boards as $index => $board) {
                if (
                    !isset($qualifications[$index], $subjects[$index], $codes[$index], $tiers[$index], $neas[$index], $entryTypes[$index]) ||
                    !is_string($board) ||
                    !is_string($qualifications[$index] ?? null) ||
                    !is_string($subjects[$index] ?? null) ||
                    !is_string($codes[$index] ?? null)
                ) {
                    $validator->errors()->add('basket', 'Your exam basket rows do not match. Please select your exams again.');
                    continue;
                }

                $optionCodes = $request->input('optionCode', []);
                $key = implode('|', [
                    $request->input('session'),
                    $board,
                    $qualifications[$index],
                    $subjects[$index],
                    $codes[$index],
                    $optionCodes[$index] ?? '',
                ]);

                if (isset($seen[$key])) {
                    $validator->errors()->add('basket', 'The same exam cannot be added to the basket more than once.');
                    continue;
                }
                $seen[$key] = true;

                $offering = OfferedSubject::query()
                    ->where('session', $request->input('session'))
                    ->where('examboard', $board)
                    ->where('qualification', $qualifications[$index])
                    ->where('description', $subjects[$index])
                    ->where('code', $codes[$index])
                    ->first();

                $entryType = $entryTypes[$index] ?? null;
                $neaType = $offering->nea_type ?? 'N/A';
                $isPractical = $neaType === 'Practical';
                $hasPracticalFee = is_numeric($offering->practical_endorsement_fee ?? null) && (float) $offering->practical_endorsement_fee > 0;
                $neaValue = $neas[$index] ?? 'N/A';

                if (!in_array($entryType, ['written','written_practical','practical_only'], true)) {
                    $validator->errors()->add("entry_type.{$index}", 'Please select a valid entry type.');
                } elseif (!$offering || ($entryType !== 'practical_only' && (!is_numeric($offering->amount) || (float) $offering->amount <= 0))) {
                    $validator->errors()->add("subjectCode.{$index}", 'One of your selected exams is not available for this session or does not have an approved price.');
                } elseif (in_array($entryType, ['written_practical','practical_only'], true) && (!$isPractical || !$hasPracticalFee)) {
                    $validator->errors()->add("entry_type.{$index}", 'Practical entry types are not available for this subject.');
                } elseif (!$isPractical && $entryType !== 'written') {
                    $validator->errors()->add("entry_type.{$index}", 'This subject only supports Written examination.');
                } elseif ($isPractical && in_array($entryType, ['written_practical','practical_only'], true) && $neaValue !== 'Buy Practical') {
                    $validator->errors()->add("nea.{$index}", 'Practical Endorsement must be included for this entry type.');
                } elseif ($isPractical && $entryType === 'written' && !in_array($neaValue, ['N/A','Carry Forward','Buy Practical'], true)) {
                    $validator->errors()->add("nea.{$index}", 'Please choose a valid Practical Endorsement option.');
                } elseif (!$isPractical && $neaType === 'N/A' && $neaValue !== 'N/A') {
                    $validator->errors()->add("nea.{$index}", 'NEA support is not available for the selected subject.');
                } elseif (!$isPractical && !in_array($neaValue, ['N/A','Carry Forward',"Frobel's NEA"], true)) {
                    $validator->errors()->add("nea.{$index}", 'NEA support is not available for the selected subject.');
                } elseif (!$isPractical && $neaValue === "Frobel's NEA" && (!is_numeric($offering->nea_fee) || (float) $offering->nea_fee <= 0)) {
                    $validator->errors()->add("nea.{$index}", "The Frobel's NEA support fee has not been configured for {$subjects[$index]}. Please contact the Exams Team.");
                } elseif (!$isPractical && $neaValue === 'Buy Practical') {
                    $validator->errors()->add("nea.{$index}", 'Buy Practical is only available for Practical subjects.');
                } elseif (($offering->has_tier ?? false) && !in_array($tiers[$index] ?? 'N/A', ['Foundation Tier','Higher Tier'], true)) {
                    $validator->errors()->add("tire.{$index}", 'Please select a valid tier for this subject.');
                } elseif (!($offering->has_tier ?? false) && ($tiers[$index] ?? 'N/A') !== 'N/A') {
                    $validator->errors()->add("tire.{$index}", 'Tier selection is not available for this subject.');
                }
            }

            // Access Arrangements: supporting evidence is mandatory (server-side gate).
            // The public form enforces this client-side; this prevents the JS check
            // from being bypassed by a direct POST.
            if ($request->input('accessArrangement') === 'yes' && !$request->hasFile('supportingDocuments')) {
                $validator->errors()->add(
                    'supportingDocuments',
                    'Supporting documents are required when Access Arrangements are selected.'
                );
            }
        });

        $validator->validate();
        // dd($request->all());

        // ── Mock exam add-on server-side resolution ───────────────────────────
        // The browser sends mock_exam_addon[] as '1'/'0' per subject index.
        // We re-resolve the fee from the DB so the browser cannot inject a price.
        $mockExamAddonFlags = $request->input('mock_exam_addon', []);
        $qualificationsInput = $request->input('courseType', []);
        $codesInput          = $request->input('subjectCode', []);
        $subjectNamesInput   = $request->input('subjectName', []);
        $boardsInput         = $request->input('examBoard', []);

        // Fetch all active mock exam fees keyed by qualification group once
        $mockFeeMap = \App\Models\AddonFee::mockExamFeeMap();

        $mockExamAddons = [];
        foreach ($qualificationsInput as $i => $qualification) {
            $selected = ($mockExamAddonFlags[$i] ?? '0') === '1';
            if (!$selected) {
                $mockExamAddons[] = null; // not selected for this subject
                continue;
            }
            $group = \App\Models\AddonFee::groupFor((string) $qualification);
            $fee   = $mockFeeMap[$group] ?? null;
            $mockExamAddons[] = [
                'subject_index'      => $i,
                'addon_type'         => 'mock_exam',
                'qualification_group'=> $group,
                'subject_name'       => $subjectNamesInput[$i] ?? null,
                'subject_code'       => $codesInput[$i] ?? null,
                'exam_board'         => $boardsInput[$i] ?? null,
                'fee'                => $fee, // null = "Price to be confirmed"
            ];
        }
        // ─────────────────────────────────────────────────────────────────────

        // Practical is now a NEA type, not a separate add-on workflow.
        // Keep the legacy JSON field empty for new registrations; existing historical
        // records remain readable by the legacy admin screens.
        $practicalEndorsementAddons = [];

        // ── Predicted Grades & UCAS Reference add-on server-side resolution ──
        // Two paths:
        //   (a) Per-subject: browser sends predicted_grades_addon[] (existing basket checkbox)
        //   (b) Flat fee: browser sends predicted_grades_flat=1 (new Step-2 question, £150 once)
        // Server stores both under predicted_grades_addons — the flat entry has subject_index = null.
        $predictedGradesFlags  = $request->input('predicted_grades_addon', []);
        $predictedGradesFlatOn = $request->input('predicted_grades_flat', '0') === '1';
        $livePredictedFeeMap   = \App\Models\AddonFee::predictedGradesFeeMap();

        $predictedGradesAddons = [];
        foreach ($qualificationsInput as $i => $qualification) {
            $selected = ($predictedGradesFlags[$i] ?? '0') === '1';
            if (!$selected) {
                $predictedGradesAddons[] = null; // not selected for this subject
                continue;
            }
            $group = \App\Models\AddonFee::groupFor((string) $qualification);
            $fee   = $livePredictedFeeMap[$group] ?? null;
            $predictedGradesAddons[] = [
                'subject_index'       => $i,
                'addon_type'          => 'predicted_grades',
                'qualification_group' => $group,
                'subject_name'        => $subjectNamesInput[$i] ?? null,
                'subject_code'        => $codesInput[$i] ?? null,
                'exam_board'          => $boardsInput[$i] ?? null,
                'fee'                 => $fee, // null = "Price to be confirmed"
            ];
        }
        // Flat-fee predicted grades (Step 2 question — £150 once, not per-subject)
        if ($predictedGradesFlatOn) {
            $predictedGradesAddons[] = [
                'subject_index'       => null,
                'addon_type'          => 'predicted_grades_flat',
                'qualification_group' => 'flat',
                'subject_name'        => null,
                'subject_code'        => null,
                'exam_board'          => null,
                'fee'                 => 150.00,
            ];
        }
        // ─────────────────────────────────────────────────────────────────────

        // Result sheets for Carry Forward — optional upload, no hard validation.
        $hasCarryForward = in_array('Carry Forward', (array) $request->input('nea', []), true);
        $emailConfirmed  = $request->boolean('result_sheet_email_confirm');
        $emailConfirmed  = $hasCarryForward && $emailConfirmed;
        // Pending if carry-forward chosen but no sheets uploaded yet
        $resultSheetPending = $hasCarryForward;
        $resultSheetPaths   = [];
        // ─────────────────────────────────────────────────────────────────────

        $activeSession = Session::where('status', 'active')->first();
        $basePath = public_path('studentDocs');

        if (!file_exists($basePath)) {
            mkdir($basePath, 0777, true);
        }

        // Save result sheet files now that the upload directory is ready
        if ($hasCarryForward && $request->hasFile('result_sheets')) {
            foreach ($request->file('result_sheets') as $key => $file) {
                $resultSheetName = 'resultsheet_' . time() . '_' . $key . '.' . $file->getClientOriginalExtension();
                $file->move($basePath, $resultSheetName);
                $resultSheetPaths[] = 'studentDocs/' . $resultSheetName;
            }
            $resultSheetPending = false; // sheets uploaded → nothing awaited
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoName = 'photo_' . time() . '.' . $photo->getClientOriginalExtension();
            $photo->move($basePath, $photoName);
            $photoPath = 'studentDocs/' . $photoName;
        }

        $idDocumentPath = null;
        if ($request->hasFile('idDocument')) {
            $idDocument = $request->file('idDocument');
            $idDocumentName = 'id_' . time() . '.' . $idDocument->getClientOriginalExtension();
            $idDocument->move($basePath, $idDocumentName);
            $idDocumentPath = 'studentDocs/' . $idDocumentName;
        }

        $supportingDocumentsPaths = [];
        if ($request->hasFile('supportingDocuments')) {
            foreach ($request->file('supportingDocuments') as $key => $supportingDoc) {
                $supportingDocName = 'support_' . time() . '_' . $key . '.' . $supportingDoc->getClientOriginalExtension();
                $supportingDoc->move($basePath, $supportingDocName);
                $supportingDocumentsPaths[] = 'studentDocs/' . $supportingDocName;
            }
        }

        $additionalDocsPaths = [];
        if ($request->hasFile('additional_docs')) {
            foreach ($request->file('additional_docs') as $key => $file) {
                $additionalDocName = 'additional_' . time() . '_' . $key . '.' . $file->getClientOriginalExtension();
                $file->move($basePath, $additionalDocName);
                $additionalDocsPaths[] = 'studentDocs/' . $additionalDocName;
            }
        }

        // ── Unique registration reference (LEC-27-SUM-0042) ──────────────
        // Generated BEFORE insert, checked against the DB until free, and
        // stored on the record. Sequence is per exam session.
        $registrationReference = $this->generateRegistrationReference($request->session);

        $studentRequest = StudentRequest::create([
            'registration_reference' => $registrationReference,
            'current_domain' => $request->current_domain ?? null,
            'surname' => $request->surname,
            'first_name' => $request->firstName,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'address_line1' => $request->addressLine1,
            'address_line2' => $request->addressLine2,
            'postcode' => $request->postcode,
            'uci_number' => $request->uciNumber ?? null,
            'previously_taken_uk_exams' => $request->previously_taken_uk_exams ?? 'no',
            'contact_number' => $request->contactNumber,
            'email' => $request->email,
            'emergency_contact' => $request->emergencyContact,
            'uln' => $request->uln,
            'medical_condition' => $request->medicalCondition,
            'medical_condition_select' => $request->medicalSelect ?? null,
            'access_arrangement' => $request->accessArrangement === 'yes',
            'access_arrangement_explanation' => $request->access_arrangement_explanation,
            'access_arrangement_types' => $request->access_arrangement_types ?? null,
            'need_predicted_grades' => $request->need_predicted_grades,
            'need_mock_exams' => $request->need_mock_exams,
            'details_confirmed' => $request->has('details_confirmed'),
            'terms_accepted' => $request->has('terms_accepted'),
            'entry_type' => array_values($request->input('entry_type', [])),
            'mock_exam_addons' => array_values($mockExamAddons),
            'practical_endorsement_addons' => array_values($practicalEndorsementAddons),
            'predicted_grades_addons' => array_values($predictedGradesAddons),
            'result_sheet_paths' => $resultSheetPaths,
            'result_sheet_pending' => $resultSheetPending,
            'result_sheet_email_confirmed' => $emailConfirmed,
            'exam_board' => $request->examBoard,
            'course_type' => $request->courseType,
            'subject_name' => $request->subjectName,
            'subject_code' => $request->subjectCode,
            'option_code' => $request->optionCode ?? null,
            'history_paper2' => $request->historyPaper2 ?? null,
            'tire' => $request->tire,
            'nea' => $request->nea,
            'nea_type' => $this->resolveNeaTypes(
                $request->input('examBoard', []),
                $request->input('courseType', []),
                $request->input('subjectCode', []),
                $request->input('subjectName', []),
                $request->input('session'),
            ),
            'photo_path' => $photoPath,
            'id_document_path' => $idDocumentPath,
            'supporting_documents_path' => !empty($supportingDocumentsPaths) ? json_encode($supportingDocumentsPaths) : null,
            'additional_docs_paths' => $additionalDocsPaths,
            'is_approved' => 0,
            'exam_session' => $request->session,
            'signature' => $request->signature,
            'access_arrangement_explanation' => $request->access_arrangement_explanation,
            'form_filling_date' => $request->formFillDate,
            'offline_payment' => $request->input('offline_payment') === '1',
        ]);

        // Generate registration PDF and email to admin (both paths)
        $this->generateAndEmailRegistrationPdf($studentRequest, $request);

        // ── Payment path: offline (bank transfer / cash) OR online (Stripe) ────
        if ($request->input('offline_payment') === '1') {
            return $this->handleOfflinePayment($studentRequest, $request);
        }

        // New online booking flow: create a server-priced Stripe Checkout session.
        return app(\App\Http\Controllers\StripeCheckoutController::class)->start($studentRequest->id, $request);
    }

    /**
     * Build a registration PDF from submitted form data and email it to admin only.
     */
    private function generateAndEmailRegistrationPdf(\App\Models\StudentRequest $studentRequest, \Illuminate\Http\Request $request): void
    {
        try {
            $booking       = ExamBooking::where('student_request_id', $studentRequest->id)->first();
            if ($booking) {
                $amountGbp = number_format($booking->amount_pence / 100, 2);
            } else {
                // Booking is created AFTER this PDF (offline/Stripe flow), so compute
                // the server-side total from the basket + add-ons (same logic as the
                // invoice) to avoid showing "TBC".
                $amountGbp = number_format($this->calculateRequestTotalPence($studentRequest) / 100, 2);
            }
            $paymentMethod = $studentRequest->offline_payment ? 'Bank Transfer / Cash' : 'Stripe (Online)';
            $candidateName = trim(($request->firstName ?? '') . ' ' . ($request->surname ?? ''));
            $examSession   = $request->session ?? '';

            $logoPath = public_path('images/LondonExamCentre.png');
            $logoHtml = file_exists($logoPath)
                ? '<img src="' . $logoPath . '" style="max-width:180px;max-height:70px;">'
                : '<strong>London Exam Centre</strong>';

            // ── Build PDF HTML ────────────────────────────────────────────────
            $h  = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>';
            $h .= 'body{font-family:Arial,sans-serif;font-size:11px;color:#333;}';
            $h .= 'h2{text-align:center;color:#1e2a3a;margin-bottom:4px;}';
            $h .= 'h3{color:#F87A14;border-bottom:2px solid #F87A14;padding-bottom:3px;margin-top:16px;}';
            $h .= '.logo{text-align:center;margin-bottom:10px;}';
            $h .= '.ref{text-align:center;font-size:12px;color:#555;margin-bottom:14px;}';
            $h .= 'table{border-collapse:collapse;width:100%;margin-bottom:10px;}';
            $h .= 'th,td{border:1px solid #ddd;padding:6px 8px;text-align:left;vertical-align:top;}';
            $h .= 'th{background:#f5f5f5;font-weight:700;}';
            $h .= '.exam th,.exam td{font-size:8px;padding:3px 4px;}';
            $h .= '</style></head><body>';

            $h .= '<div class="logo">' . $logoHtml . '</div>';
            $h .= '<h2>Student Registration Details</h2>';
            $h .= '<p class="ref">Ref: <strong>' . htmlspecialchars($studentRequest->registration_reference ?? '—') . '</strong>'
                . ' &nbsp;|&nbsp; Session: <strong>' . htmlspecialchars($examSession) . '</strong>'
                . ' &nbsp;|&nbsp; Payment: <strong>' . htmlspecialchars($paymentMethod) . '</strong></p>';

            // ── Field label maps ──────────────────────────────────────────────
            $yesNoMap = [
                'yes' => 'Yes', 'no' => 'No',
                'Yes' => 'Yes', 'No'  => 'No',
                'unsure' => 'Not sure', 'not_sure' => 'Not sure',
            ];
            $aaTypeLabels = [
                '25_extra_time'           => '25% extra time',
                'more_than_25_extra_time' => 'More than 25% extra time',
                'supervised_rest_breaks'  => 'Supervised rest breaks',
                'alternative_rooming'     => 'Alternative rooming',
            ];
            $prevExamsLabel     = $yesNoMap[$request->previously_taken_uk_exams ?? ''] ?? '—';
            $medicalSelectLabel = $yesNoMap[$request->medicalSelect ?? ''] ?? '—';
            $accessChoice       = $request->accessArrangement ?? '';
            $accessLabel        = $yesNoMap[$accessChoice] ?? '—';

            // Personal info
            $dob = '';
            try { $dob = $request->dob ? \Carbon\Carbon::parse($request->dob)->format('d/m/Y') : '—'; } catch (\Throwable $e) { $dob = $request->dob ?? '—'; }
            $h .= '<h3>Personal Information</h3><table>';
            $h .= '<tr><th>Surname</th><td>' . htmlspecialchars($request->surname ?? '—') . '</td><th>First Name</th><td>' . htmlspecialchars($request->firstName ?? '—') . '</td></tr>';
            $h .= '<tr><th>Date of Birth</th><td>' . htmlspecialchars($dob) . '</td><th>Gender</th><td>' . htmlspecialchars($request->gender ?? '—') . '</td></tr>';
            $h .= '<tr><th>Email</th><td>' . htmlspecialchars($request->email ?? '—') . '</td><th>Contact Number</th><td>' . htmlspecialchars($request->contactNumber ?? '—') . '</td></tr>';
            $h .= '<tr><th>Address Line 1</th><td>' . htmlspecialchars($request->addressLine1 ?? '—') . '</td><th>Address Line 2</th><td>' . htmlspecialchars($request->addressLine2 ?? '—') . '</td></tr>';
            $h .= '<tr><th>Postcode</th><td>' . htmlspecialchars($request->postcode ?? '—') . '</td><th>Emergency Contact</th><td>' . htmlspecialchars($request->emergencyContact ?? '—') . '</td></tr>';
            $h .= '<tr><th>ULN</th><td>' . htmlspecialchars($request->uln ?? '—') . '</td><th>UCI Number</th><td>' . htmlspecialchars($request->uciNumber ?: '—') . '</td></tr>';
            $h .= '<tr><th>Current Domain</th><td colspan="3">' . htmlspecialchars($request->current_domain ?: '—') . '</td></tr>';
            $h .= '</table>';

            // ── Add-on services (mock / practical / predicted grades) ──────────
            $mockAddons      = (array) ($studentRequest->mock_exam_addons ?? []);
            $practicalAddons = (array) ($studentRequest->practical_endorsement_addons ?? []);
            $predictedAddons = (array) ($studentRequest->predicted_grades_addons ?? []);

            $hasMock = collect($mockAddons)->contains(fn ($a) => is_array($a));
            $hasPredicted = collect($predictedAddons)->contains(fn ($a) => is_array($a));

            // Exam Services & Declarations
            $h .= '<h3>Exam Services &amp; Declarations</h3><table>';
            $h .= '<tr><th>Previously Taken UK Exams</th><td>' . htmlspecialchars($prevExamsLabel) . '</td><th>Mock Exams Required</th><td>' . ($hasMock ? 'Yes' : 'No') . '</td></tr>';
            $h .= '<tr><th>Predicted Grades / UCAS Reference</th><td>' . ($hasPredicted ? 'Yes' : 'No') . '</td><th>Access Arrangements</th><td>' . htmlspecialchars($accessLabel) . '</td></tr>';
            $h .= '<tr><th>Medical / Safeguarding Info</th><td colspan="3">' . htmlspecialchars($medicalSelectLabel) . '</td></tr>';
            if ($accessChoice === 'yes') {
                $aaTypes = array_map(fn ($t) => $aaTypeLabels[$t] ?? $t, (array) $request->access_arrangement_types);
                $h .= '<tr><th>Access Arrangement Types</th><td colspan="3">' . htmlspecialchars($aaTypes ? implode(', ', $aaTypes) : '—') . '</td></tr>';
            }
            $h .= '<tr><th>Access Arrangement Explanation</th><td colspan="3">' . nl2br(htmlspecialchars($request->access_arrangement_explanation ?: '—')) . '</td></tr>';
            $h .= '<tr><th>Medical Condition Details</th><td colspan="3">' . nl2br(htmlspecialchars($request->medicalCondition ?: '—')) . '</td></tr>';
            $h .= '</table>';

            // Exam details
            $examBoards   = (array) ($request->examBoard   ?? []);
            $courseTypes  = (array) ($request->courseType  ?? []);
            $subjectNames = (array) ($request->subjectName ?? []);
            $subjectCodes = (array) ($request->subjectCode ?? []);
            $optionCodes  = (array) ($request->optionCode  ?? []);
            $paper2s      = (array) ($request->historyPaper2 ?? []);
            $tiers        = (array) ($request->tire        ?? []);
            $neas         = (array) ($request->nea         ?? []);
            $count        = max(count($examBoards), count($subjectNames), 1);

            $h .= '<h3>Exam Details</h3><table class="exam">';
            $h .= '<tr><th>#</th><th>Board</th><th>Qualification</th><th>Subject</th><th>Code</th><th>Option Code</th><th>Paper 2</th><th>Tier</th><th>NEA</th></tr>';
            for ($i = 0; $i < $count; $i++) {
                $h .= '<tr>'
                    . '<td>' . ($i + 1) . '</td>'
                    . '<td>' . htmlspecialchars($examBoards[$i]   ?? '—') . '</td>'
                    . '<td>' . htmlspecialchars($courseTypes[$i]  ?? '—') . '</td>'
                    . '<td>' . htmlspecialchars($subjectNames[$i] ?? '—') . '</td>'
                    . '<td>' . htmlspecialchars($subjectCodes[$i] ?? '—') . '</td>'
                    . '<td>' . htmlspecialchars($optionCodes[$i]  ?? '—') . '</td>'
                    . '<td>' . htmlspecialchars($paper2s[$i]      ?? '—') . '</td>'
                    . '<td>' . htmlspecialchars($tiers[$i]        ?? '—') . '</td>'
                    . '<td>' . htmlspecialchars($neas[$i]         ?? '—') . '</td>'
                    . '</tr>';
            }
            $h .= '</table>';

            // ── Add-on services breakdown ─────────────────────────────────────
            $formatFee = function ($fee) {
                return (isset($fee) && $fee !== null && $fee !== '') ? '£' . number_format((float) $fee, 2) : 'Price to be confirmed';
            };
            $addonRows = '';
            $listedNeaSubjects = [];
            foreach ($neas as $neaIndex => $neaChoice) {
                if (!in_array($neaChoice, ["Frobel's NEA", 'Buy Practical'], true)) {
                    continue;
                }
                $neaSubjectKey = implode('|', [
                    $examBoards[$neaIndex] ?? '',
                    $courseTypes[$neaIndex] ?? '',
                    $subjectCodes[$neaIndex] ?? '',
                    $subjectNames[$neaIndex] ?? '',
                ]);
                if (isset($listedNeaSubjects[$neaSubjectKey])) {
                    continue;
                }
                $listedNeaSubjects[$neaSubjectKey] = true;

                $neaOffering = OfferedSubject::where('session', $studentRequest->exam_session)
                    ->where('examboard', $examBoards[$neaIndex] ?? null)
                    ->where('qualification', $courseTypes[$neaIndex] ?? null)
                    ->where('code', $subjectCodes[$neaIndex] ?? null)
                    ->where('description', $subjectNames[$neaIndex] ?? null)
                    ->first();
                $isPracticalPurchase = $neaChoice === 'Buy Practical';
                $neaFee = $neaOffering
                    ? (is_numeric($isPracticalPurchase ? $neaOffering->practical_endorsement_fee : $neaOffering->nea_fee)
                        ? (float) ($isPracticalPurchase ? $neaOffering->practical_endorsement_fee : $neaOffering->nea_fee) : null)
                    : null;
                $neaLabel = $isPracticalPurchase ? 'Buy Practical Endorsement' : "Frobel's NEA Support";
                $addonRows .= '<tr><td>' . htmlspecialchars($neaLabel) . '</td>'
                    . '<td>' . htmlspecialchars($subjectNames[$neaIndex] ?? '—') . '</td>'
                    . '<td>' . htmlspecialchars($subjectCodes[$neaIndex] ?? '—') . '</td>'
                    . '<td>' . htmlspecialchars($examBoards[$neaIndex] ?? '—') . '</td>'
                    . '<td>' . htmlspecialchars($formatFee($neaFee)) . '</td></tr>';
            }
            foreach ($mockAddons as $a) {
                if (!is_array($a)) { continue; }
                $addonRows .= '<tr><td>Mock Exam</td>'
                    . '<td>' . htmlspecialchars($a['subject_name'] ?? '—') . '</td>'
                    . '<td>' . htmlspecialchars($a['subject_code'] ?? '—') . '</td>'
                    . '<td>' . htmlspecialchars($a['exam_board'] ?? '—') . '</td>'
                    . '<td>' . htmlspecialchars($formatFee($a['fee'] ?? null)) . '</td></tr>';
            }
            foreach ($practicalAddons as $a) {
                if (!is_array($a)) { continue; }
                $isCarry = ($a['nea_choice'] ?? '') === 'carry_forward';
                $label   = $isCarry ? 'Practical Endorsement — Carry Forward (existing NEA)' : "Practical Endorsement — Frobel's NEA support";
                $fee     = $isCarry ? 'No charge' : $formatFee($a['fee'] ?? null);
                $addonRows .= '<tr><td>' . htmlspecialchars($label) . '</td>'
                    . '<td>' . htmlspecialchars($a['subject_name'] ?? '—') . '</td>'
                    . '<td>' . htmlspecialchars($a['subject_code'] ?? '—') . '</td>'
                    . '<td>' . htmlspecialchars($a['exam_board'] ?? '—') . '</td>'
                    . '<td>' . htmlspecialchars($fee) . '</td></tr>';
            }
            foreach ($predictedAddons as $a) {
                if (!is_array($a)) { continue; }
                $isFlat = ($a['addon_type'] ?? '') === 'predicted_grades_flat';
                $addonRows .= '<tr><td>' . htmlspecialchars($isFlat ? 'Predicted Grades & UCAS Reference (all subjects)' : 'Predicted Grades & UCAS Reference') . '</td>'
                    . '<td>' . htmlspecialchars($isFlat ? 'All subjects' : ($a['subject_name'] ?? '—')) . '</td>'
                    . '<td>' . htmlspecialchars($a['subject_code'] ?? '—') . '</td>'
                    . '<td>' . htmlspecialchars($a['exam_board'] ?? '—') . '</td>'
                    . '<td>' . htmlspecialchars($formatFee($a['fee'] ?? null)) . '</td></tr>';
            }

            $h .= '<h3>Add-on Services</h3><table>';
            if ($addonRows === '') {
                $h .= '<tr><td>No add-on services selected.</td></tr>';
            } else {
                $h .= '<tr><th>Service</th><th>Subject</th><th>Code</th><th>Board</th><th>Fee</th></tr>' . $addonRows;
            }
            $h .= '</table>';

            // ── Uploaded documents ────────────────────────────────────────────
            $origName = function ($file) {
                return $file instanceof \Illuminate\Http\UploadedFile ? $file->getClientOriginalName() : null;
            };
            $photoName = $origName($request->file('photo')) ?: ($studentRequest->photo_path ? basename($studentRequest->photo_path) : '—');
            $idName    = $origName($request->file('idDocument')) ?: ($studentRequest->id_document_path ? basename($studentRequest->id_document_path) : '—');

            $supportNames = [];
            foreach ((array) $request->file('supportingDocuments') as $f) { if ($n = $origName($f)) { $supportNames[] = $n; } }
            if (!$supportNames && $studentRequest->supporting_documents_path) {
                $supportNames = array_map('basename', json_decode($studentRequest->supporting_documents_path, true) ?: []);
            }

            $resultSheetNames = [];
            foreach ((array) $request->file('result_sheets') as $f) { if ($n = $origName($f)) { $resultSheetNames[] = $n; } }
            if (!$resultSheetNames && $studentRequest->result_sheet_paths) {
                $resultSheetNames = array_map('basename', (array) $studentRequest->result_sheet_paths);
            }

            $additionalNames = [];
            foreach ((array) $request->file('additional_docs') as $f) { if ($n = $origName($f)) { $additionalNames[] = $n; } }
            if (!$additionalNames && $studentRequest->additional_docs_paths) {
                $additionalNames = array_map('basename', (array) $studentRequest->additional_docs_paths);
            }

            $slipName = $origName($request->file('payment_slip')) ?: ($studentRequest->payment_slip_path ? basename($studentRequest->payment_slip_path) : '—');

            $h .= '<h3>Uploaded Documents</h3><table>';
            $h .= '<tr><th>Passport-style Photo</th><td>' . htmlspecialchars($photoName) . '</td></tr>';
            $h .= '<tr><th>ID Document</th><td>' . htmlspecialchars($idName) . '</td></tr>';
            $h .= '<tr><th>Supporting Documents</th><td>' . htmlspecialchars($supportNames ? implode(', ', $supportNames) : 'None') . '</td></tr>';
            $h .= '<tr><th>Previous Result Sheet(s)</th><td>' . htmlspecialchars($resultSheetNames ? implode(', ', $resultSheetNames) : ($studentRequest->result_sheet_pending ? 'To be emailed by candidate' : 'None')) . '</td></tr>';
            $h .= '<tr><th>Additional Documents</th><td>' . htmlspecialchars($additionalNames ? implode(', ', $additionalNames) : 'None') . '</td></tr>';
            $h .= '<tr><th>Payment Slip</th><td>' . htmlspecialchars($slipName) . '</td></tr>';
            $h .= '</table>';

            // ── Consent & Declaration ─────────────────────────────────────────
            $h .= '<h3>Consent &amp; Declaration</h3><table>';
            $h .= '<tr><th>Details Confirmed</th><td>' . ($studentRequest->details_confirmed ? 'Yes' : 'No') . '</td><th>Terms Accepted</th><td>' . ($studentRequest->terms_accepted ? 'Yes' : 'No') . '</td></tr>';
            $h .= '<tr><th>Result Sheet Email Confirmed</th><td colspan="3">' . ($studentRequest->result_sheet_email_confirmed ? 'Yes — candidate will email result sheet(s)' : 'Not applicable') . '</td></tr>';
            $h .= '</table>';

            // Payment summary
            $paymentChoice = ($request->input('payment_method_choice') === 'offline') ? 'Offline (Bank Transfer / Cash)' : 'Online (Stripe)';
            $h .= '<h3>Payment Summary</h3><table>';
            $h .= '<tr><th>Total Amount</th><td><strong>£' . htmlspecialchars($amountGbp) . '</strong></td><th>Payment Method</th><td>' . htmlspecialchars($paymentMethod) . '</td></tr>';
            $h .= '<tr><th>Payment Choice</th><td>' . htmlspecialchars($paymentChoice) . '</td><th>Exam Session</th><td>' . htmlspecialchars($examSession) . '</td></tr>';
            $h .= '<tr><th>Form Date</th><td>';
            try { $h .= htmlspecialchars($request->formFillDate ? \Carbon\Carbon::parse($request->formFillDate)->format('d/m/Y') : now()->format('d/m/Y')); } catch (\Throwable $e) { $h .= htmlspecialchars(now()->format('d/m/Y')); }
            $h .= '</td><th>Submitted At</th><td>';
            try { $h .= htmlspecialchars($studentRequest->created_at ? $studentRequest->created_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i')); } catch (\Throwable $e) { $h .= htmlspecialchars(now()->format('d/m/Y H:i')); }
            $h .= '</td></tr></table>';

            // Signature
            $sig = $request->signature ?? '';
            $h .= '<h3>Signature</h3><table><tr><td>';
            if ($sig && preg_match('/^data:image\/(png|jpg|jpeg);base64,/', $sig)) {
                $h .= '<img src="' . $sig . '" style="max-width:200px;max-height:80px;">';
            } elseif ($sig && file_exists(public_path($sig))) {
                $h .= '<img src="' . public_path($sig) . '" style="max-width:200px;max-height:80px;">';
            } else {
                $h .= htmlspecialchars($sig ?: 'No signature provided');
            }
            $h .= '</td></tr></table></body></html>';

            // ── Save PDF ──────────────────────────────────────────────────────
            if (!file_exists(public_path('students'))) {
                mkdir(public_path('students'), 0777, true);
            }
            $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', trim(($request->firstName ?? '') . '_' . ($request->surname ?? '')));
            $pdfPath  = public_path('students/' . $safeName . '_' . time() . '.pdf');
            \Barryvdh\DomPDF\Facade\Pdf::loadHtml($h)->save($pdfPath);

            // ── Email PDF to admin only ───────────────────────────────────────
            $adminSubject = 'New student registration';
            $adminBody = '<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>' . $adminSubject . '</title></head>
<body style="font-family:Arial,sans-serif;background:#f5f7fa;padding:24px;color:#333;margin:0;">
<div style="max-width:700px;margin:0 auto;">
  <div style="background:#fff;border:1px solid #e2e8f0;border-radius:6px;padding:32px 36px;">
    <table role="presentation" style="width:100%;border-collapse:collapse;margin-bottom:18px;">
      <tr>
        <td style="vertical-align:middle;"><img src="' . asset('images/LondonExamCentre.png') . '" alt="London Exam Centre" style="height:70px;width:auto;object-fit:contain;"></td>
        <td style="vertical-align:middle;text-align:right;">
          <div style="font-size:25px;font-weight:700;color:#1a1a2e;">New student registration</div>
          <div style="font-size:12px;color:#6b7280;margin-top:5px;">Registration notification</div>
        </td>
      </tr>
    </table>
    <hr style="border:0;border-top:1px solid #e5e7eb;margin:0 0 24px;">
    <p style="font-size:15px;color:#374151;margin:0 0 16px;">Dear <strong>Admin</strong>,</p>
    <p style="font-size:14px;line-height:1.7;color:#4b5563;margin:0 0 18px;">A new student registration has been submitted. Please find the registration PDF attached.</p>
    <table role="presentation" style="width:100%;border-collapse:collapse;background:#f8fafc;border:1px solid #e5e7eb;margin:0 0 20px;">
      <tr><td style="padding:12px 16px;font-size:13px;color:#6b7280;border-bottom:1px solid #e5e7eb;">Student Name</td><td style="padding:12px 16px;font-size:14px;font-weight:700;color:#1a1a2e;text-align:right;border-bottom:1px solid #e5e7eb;">' . htmlspecialchars($candidateName, ENT_QUOTES, 'UTF-8') . '</td></tr>
      <tr><td style="padding:12px 16px;font-size:13px;color:#6b7280;border-bottom:1px solid #e5e7eb;">Email</td><td style="padding:12px 16px;font-size:14px;color:#1a1a2e;text-align:right;border-bottom:1px solid #e5e7eb;">' . htmlspecialchars($request->email ?? '', ENT_QUOTES, 'UTF-8') . '</td></tr>
      <tr><td style="padding:12px 16px;font-size:13px;color:#6b7280;border-bottom:1px solid #e5e7eb;">Reference</td><td style="padding:12px 16px;font-size:14px;font-weight:700;color:#1a1a2e;text-align:right;border-bottom:1px solid #e5e7eb;">' . htmlspecialchars($studentRequest->registration_reference ?? '—', ENT_QUOTES, 'UTF-8') . '</td></tr>
      <tr><td style="padding:12px 16px;font-size:13px;color:#6b7280;border-bottom:1px solid #e5e7eb;">Total Amount</td><td style="padding:12px 16px;font-size:18px;font-weight:700;color:#1a1a2e;text-align:right;border-bottom:1px solid #e5e7eb;">£' . htmlspecialchars($amountGbp, ENT_QUOTES, 'UTF-8') . '</td></tr>
      <tr><td style="padding:12px 16px;font-size:13px;color:#6b7280;border-bottom:1px solid #e5e7eb;">Payment Method</td><td style="padding:12px 16px;font-size:14px;color:#1a1a2e;text-align:right;border-bottom:1px solid #e5e7eb;">' . htmlspecialchars($paymentMethod, ENT_QUOTES, 'UTF-8') . '</td></tr>
      <tr><td style="padding:12px 16px;font-size:13px;color:#6b7280;">Session</td><td style="padding:12px 16px;font-size:14px;color:#1a1a2e;text-align:right;">' . htmlspecialchars($examSession, ENT_QUOTES, 'UTF-8') . '</td></tr>
    </table>
    <p style="font-size:14px;line-height:1.7;color:#374151;margin:18px 0 0;">Best regards,<br><strong>London Exam Centre System</strong></p>
  </div>
  <div style="text-align:center;font-size:11px;color:#9ca3af;margin-top:16px;line-height:1.7;">
    140 Paul Street, Stratford, London – E15 4FF<br>
    <a href="mailto:exams@londonexamcentre.co.uk" style="color:#9ca3af;text-decoration:none;">exams@londonexamcentre.co.uk</a>
    &nbsp;|&nbsp; <a href="https://londonexamcentre.co.uk" style="color:#9ca3af;text-decoration:none;">londonexamcentre.co.uk</a>
  </div>
</div>
</body>
</html>';

            \Illuminate\Support\Facades\Mail::html($adminBody, function ($mail) use ($pdfPath, $examSession) {
                // $mail->to('exams@londonexamcentre.co.uk')
                $mail->to('developer@biztechsols.com')
                
                    ->subject('New Student Registration — ' . $examSession)
                    ->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'))
                    ->attach($pdfPath);
            });

        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Registration PDF generation/email failed: ' . $e->getMessage());
        }
    }

    /**
     * Server-side total (pence) for a registration — mirrors the invoice/Stripe
     * pricing so the PDF and admin email can show the amount before a booking exists.
     */
    private function calculateRequestTotalPence(StudentRequest $student): int
    {
        $boards         = (array) $student->exam_board;
        $qualifications = (array) $student->course_type;
        $subjects       = (array) $student->subject_name;
        $codes          = (array) $student->subject_code;
        $count          = count($codes);
        $totalPence     = 0;
        $chargedNeaSubjects = [];

        for ($i = 0; $i < $count; $i++) {
            $offering = OfferedSubject::where('session', $student->exam_session)
                ->where('examboard', $boards[$i] ?? null)
                ->where('qualification', $qualifications[$i] ?? null)
                ->where('code', $codes[$i] ?? null)
                ->where('description', $subjects[$i] ?? null)
                ->first();
            $price = ($offering && is_numeric($offering->amount) && (float) $offering->amount > 0)
                ? (float) $offering->amount : 0.0;
            $totalPence += (int) round($price * 100);

            if (($student->nea[$i] ?? 'N/A') === "Frobel's NEA" && $offering && is_numeric($offering->nea_fee) && (float) $offering->nea_fee > 0) {
                $neaSubjectKey = implode('|', [$boards[$i] ?? '', $qualifications[$i] ?? '', $codes[$i] ?? '', $subjects[$i] ?? '']);
                if (!isset($chargedNeaSubjects[$neaSubjectKey])) {
                    $chargedNeaSubjects[$neaSubjectKey] = true;
                    $totalPence += (int) round((float) $offering->nea_fee * 100);
                }
            }

            if (($student->nea[$i] ?? 'N/A') === 'Buy Practical' && $offering && is_numeric($offering->practical_endorsement_fee) && (float) $offering->practical_endorsement_fee > 0) {
                $pracSubjectKey = implode('|', [$boards[$i] ?? '', $qualifications[$i] ?? '', $codes[$i] ?? '', $subjects[$i] ?? '']);
                if (!isset($chargedNeaSubjects[$pracSubjectKey])) {
                    $chargedNeaSubjects[$pracSubjectKey] = true;
                    $totalPence += (int) round((float) $offering->practical_endorsement_fee * 100);
                }
            }
        }

        foreach ((array) ($student->mock_exam_addons ?? []) as $addon) {
            if (!is_array($addon) || empty($addon)) continue;
            $fee = AddonFee::mockExamFeeMap()[$addon['qualification_group'] ?? ''] ?? null;
            if ($fee) { $totalPence += (int) round((float) $fee * 100); }
        }
        foreach ((array) ($student->predicted_grades_addons ?? []) as $addon) {
            if (!is_array($addon) || empty($addon)) continue;
            if (($addon['addon_type'] ?? '') === 'predicted_grades_flat') {
                $totalPence += (int) round((float) ($addon['fee'] ?? 150.00) * 100);
            } else {
                $fee = AddonFee::predictedGradesFeeMap()[$addon['qualification_group'] ?? ''] ?? null;
                if ($fee) { $totalPence += (int) round((float) $fee * 100); }
            }
        }

        return $totalPence;
    }

    public function showImportForm()
    {
        $offered = OfferedSubject::all();
        return view('import.importPublicPage', compact('offered'));
    }

    public function showImportFormDatesheet()
    {
        return view('import.datesheet');
    }
    public function destroy($id)
    {
        $subject = OfferedSubject::findOrFail($id);
        $subject->delete();

        return redirect()->back()->with('success', 'Subject deleted successfully.');
    }

    public function submitOfferedDatesheet(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            $file = $request->file('file');
            $spreadsheet = IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            // Remove header row if exists
            $header = array_shift($rows);

            $importedCount = 0;
            $skippedCount = 0;

            foreach ($rows as $row) {
                // Map Excel columns to database fields
                $qualification = $row[0] ?? null; // Qualification
                $subjectCode = $row[1] ?? null; // Code
                $syllabus = $row[2] ?? null; // Syllabus
                $componentTitle = $row[3] ?? null; // Component Title
                $examDate = $row[4] ?? '-'; // Exam Date
                $examTime = $row[5] ?? '-'; // Session
                $duration = $row[6] ?? '-'; // Duration
                $marksDueDeadline = $row[7] ?? '-'; // Marks Due Deadline
                $examBoard = $row[8] ?? null; // Board

                // Convert dates to YYYY/MM/DD format, handle DD/MM/YYYY and DD/MM/YY
                $examDateFormatted = $examDate;
                if (!empty($examDate) && $examDate !== '-') {
                    try {
                        // Try DD/MM/YYYY format first
                        $date = Carbon::createFromFormat('d/m/Y', $examDate);
                        $examDateFormatted = $date->format('Y/m/d');
                        Log::info("Parsed DD/MM/YYYY: $examDate -> $examDateFormatted");
                    } catch (\Exception $e) {
                        try {
                            // Try DD/MM/YY format
                            $date = Carbon::createFromFormat('d/m/y', $examDate);
                            // Adjust two-digit year to 2025 (since exams are for Autumn 2025)
                            if ($date->year < 2000) {
                                $date->year = 2026; // Explicitly set to 2025
                            }
                            $examDateFormatted = $date->format('Y/m/d');
                            Log::info("Parsed DD/MM/YY: $examDate -> $examDateFormatted");
                        } catch (\Exception $e) {
                            try {
                                // Try Y-m-d format as fallback
                                $date = Carbon::createFromFormat('Y-m-d', $examDate);
                                $examDateFormatted = $date->format('Y/m/d');
                                Log::info("Parsed Y-m-d: $examDate -> $examDateFormatted");
                            } catch (\Exception $e) {
                                Log::warning("Invalid date format: $examDate for subjectCode: $subjectCode");
                                $examDateFormatted = '-'; // Keep as '-' if date is invalid
                            }
                        }
                    }
                } else {
                    Log::info("No date provided or date is '-': $examDate for subjectCode: $subjectCode");
                }

                // Determine exam day from exam date
                $examDay = $examDate === '-' ? '-' : null;
                if ($examDateFormatted !== '-') {
                    try {
                        $examDay = Carbon::createFromFormat('Y/m/d', $examDateFormatted)->format('l');
                        Log::info("Calculated exam day: $examDateFormatted -> $examDay");
                    } catch (\Exception $e) {
                        $examDay = '-';
                        Log::warning("Failed to calculate exam day for: $examDateFormatted");
                    }
                }

                // Map examTime (session) to specific times based on exam board
                $mappedExamTime = $examTime;
                if ($examTime !== '-' && !is_null($examTime)) {
                    if (strtoupper($examBoard) === 'CIE') {
                        if (strtoupper($examTime) === 'AM') {
                            $mappedExamTime = '09:30';
                        } elseif (strtoupper($examTime) === 'PM') {
                            $mappedExamTime = '01:30';
                        }
                    } else {
                        if (strtoupper($examTime) === 'AM') {
                            $mappedExamTime = '09:00';
                        } elseif (strtoupper($examTime) === 'PM') {
                            $mappedExamTime = '01:00';
                        }
                    }
                } else {
                    $mappedExamTime = null;
                }

                // Combine Syllabus and Component Title for subjectName
                $subjectName = trim(($syllabus ?? '') . ' ' . ($componentTitle ?? ''));

                // Subjects::create(
                //     [
                //         'subjectCode' => $subjectCode,
                //         'examBoard' => $examBoard,
                //         'courseType' => $qualification,
                //         'subjectName' => $subjectName,
                //         'tier' => null,
                //         'examSession' => 'Summer 2026',
                //         'examTime' => $examTime,
                //         'slot' => $mappedExamTime,
                //         'examDate' => $examDateFormatted === '-' ? null : $examDateFormatted,
                //         'examDay' => $examDay === '-' ? null : $examDay,
                //         'duration' => $duration === '-' ? null : $duration,
                //     ]
                // );
                Subjects::create(
                    [
                        'subjectCode' => ltrim($subjectCode),   // left side space remove
                        'examBoard'   => ltrim($examBoard),
                        'courseType'  => ltrim($qualification),
                        'subjectName' => ltrim($subjectName),
                        'tier'        => null,
                        'examSession' => 'Summer 2027',
                        'examTime'    => ltrim($examTime),
                        'slot'        => ltrim($mappedExamTime),
                        'examDate'    => $examDateFormatted === '-' ? null : ltrim($examDateFormatted),
                        'examDay'     => $examDay === '-' ? null : ltrim($examDay),
                        'duration'    => $duration === '-' ? null : ltrim($duration),
                    ]
                );


                $importedCount++;
            }

            return back()->with([
                'success' => "Import completed!",
                'imported' => $importedCount,
                'skipped' => $skippedCount
            ]);
        } catch (\Exception $e) {
            Log::error("Error importing file: " . $e->getMessage());
            return back()->with('error', 'Error importing file: ' . $e->getMessage());
        }
    }

    // public function submitOffered(Request $request)
    // {

    //     $request->validate([
    //         'file' => 'required|mimes:xlsx,xls,csv'
    //     ]);

    //     try {
    //         $file = $request->file('file');
    //         $spreadsheet = IOFactory::load($file->getPathname());
    //         $worksheet = $spreadsheet->getActiveSheet();
    //         $rows = $worksheet->toArray();

    //         // Remove header row if exists
    //         $header = array_shift($rows);

    //         $importedCount = 0;
    //         $skippedCount = 0;
    //         // dd($rows);
    //         foreach ($rows as $row) {
    //             // Skip empty rows
    //             if (empty(array_filter($row))) {
    //                 $skippedCount++;
    //                 continue;
    //             }

    //             // Map columns:
    //             // 0 = Entry Code
    //             // 1 = Qualification
    //             // 2 = Description
    //             // 3 = Exam Board (column 4 in Excel, key 3 in array)
    //             $code = $row[0] ?? null;
    //             $qualification = $row[1] ?? null;
    //             $description = $row[2] ?? null;
    //             $examboard = $row[3] ?? null; // Exam board from column 4 (key 3)

    //             // Skip if required fields are missing
    //             if (empty($code) || empty($examboard)) {
    //                 $skippedCount++;
    //                 continue;
    //             }

    //             OfferedSubject::updateOrCreate(
    //                 ['code' => $code],
    //                 [
    //                     'examboard' => $examboard,
    //                     'qualification' => $qualification,
    //                     'description' => $description,
    //                 ]
    //             );

    //             $importedCount++;
    //         }

    //         return back()->with([
    //             'success' => "Import completed!",
    //             'imported' => $importedCount,
    //             'skipped' => $skippedCount
    //         ]);
    //     } catch (\Exception $e) {
    //         return back()->with('error', 'Error importing file: ' . $e->getMessage());
    //     }
    // }
    public function submitOffered(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            $file = $request->file('file');
            $spreadsheet = IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            // Remove header row if exists
            $header = array_shift($rows);

            $importedCount = 0;
            $skippedCount = 0;
            // dd($rows);
            foreach ($rows as $row) {
                // Skip empty rows
                if (empty(array_filter($row))) {
                    $skippedCount++;
                    continue;
                }
                // Map columns:
                // 0 = Entry Code
                // 1 = Qualification
                // 2 & 3 = Concatenated Description
                // 4 = Exam Board
                $code = $row[0] ?? null;
                $qualification = $row[1] ?? null;
                // $description = ($row[2] ?? '') . ' ' . ($row[3] ?? ''); // Concatenate keys 2 and 3
                $description = ($row[2]);
                $examboard = $row[3] ?? null; // Exam board from key 4
                // dd($code, $examboard, $description, $row);

                // Skip if required fields are missing
                if (empty($code) || empty($examboard)) {
                    $skippedCount++;
                    continue;
                }


                OfferedSubject::updateOrCreate(
                    // ['code' => $code],
                    [
                        'code' => $code,
                        'examboard' => $examboard,
                        'qualification' => $qualification,
                        'description' => trim($description), // Trim to remove extra spaces
                        'session' => 'Summer 2027',
                    ]
                );

                $importedCount++;
            }

            return back()->with([
                'success' => "Import completed!",
                'imported' => $importedCount,
                'skipped' => $skippedCount
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'Error importing file: ' . $e->getMessage());
        }
    }


    public function sendImprtantMessage(Request $request)
    {
        $session = Session::where('status', 'active')->first();

        $students = StudentDetail::select('student_id', 'email')
            ->where('exam_session', session('current_session'))
            ->where('first_name', 'NOT LIKE', '%widthraw%')
            ->where('first_name', 'NOT LIKE', '%withdrawn%')
            ->distinct('student_id') // Ensures unique student_id
            ->get();
        // dd($students);

        // Transform the collection to an array with unique keys
        $studentArray = $students->mapWithKeys(function ($student, $index) {
            // Use a combination of student_id and email to ensure unique keys
            // Alternatively, use $index to guarantee uniqueness
            return [
                $student->email . '_' . $student->student_id => $student->student_id . ' - ' . $student->email
            ];
        })->toArray();

        // Add the external email
        // $studentArray['inaam.chishti2@gmail.com'] = 'External - inaam.chishti2@gmail.com';

        // $studentArray['ghafoor777@hotmail.com'] = 'External - ghafoor777@hotmail.com';

        // Ensure uniqueness (optional, since keys are already unique)
        $students = array_unique($studentArray);
        // dd($students);
        return view('seatTag.sendImportantMessage', compact('students'));
    }

    public function sendImportantMessagePost(Request $request)
    {
        $validated = $request->validate([
            'emails' => 'required',
            'emails.*' => 'required',
            'subject' => 'required',
            'message' => 'required',
            'attachments.*' => 'nullable',

        ]);

        $emails = $validated['emails'];
        $subject = $validated['subject'];
        $messageContent = $validated['message'];
        $attachments = $request->file('attachments') ?? [];



        if (empty(trim($messageContent))) {

            return redirect()->back()->with('error', 'Message content cannot be empty');
        }

        $cleanedEmails = array_map(function ($email) {
            return preg_replace('/_\d{3,4}$/', '', $email);
        }, $emails);



        if (empty($cleanedEmails)) {
            return redirect()->back()->with('error', 'No valid recipient emails provided');
        }
        // dd($cleanedEmails);

        try {
            foreach ($emails as $emailKey) {
                $cleanEmail = preg_replace('/_\d{3,4}$/', '', $emailKey);

                // Resolve student info
                $parsedStudentId = null;
                if (str_contains($emailKey, '_')) {
                    $parts = explode('_', $emailKey);
                    $parsedStudentId = end($parts) ?: null;
                }
                $student = null;
                if ($parsedStudentId) {
                    $student = StudentDetail::where('student_id', $parsedStudentId)
                        ->where('exam_session', session('current_session'))
                        ->first();
                }
                if (!$student) {
                    $student = StudentDetail::where('email', $cleanEmail)
                        ->where('exam_session', session('current_session'))
                        ->first();
                }
                $candidateName = $student
                    ? trim(($student->first_name ?? '') . ' ' . ($student->surname ?? ''))
                    : null;

                // ── Step 1: Generate tracking token ──────────────────────
                $trackingToken = \App\Helpers\EmailLogHelper::generateTrackingToken();

                // ── Step 2: Save log first to get the DB id ──────────────
                $logRecord = \App\Helpers\EmailLogHelper::log([
                    'candidate_name'  => \App\Helpers\EmailLogHelper::nameFromStudentRequest(null, $candidateName),
                    'email_address'   => $cleanEmail,
                    'student_id'      => $student?->student_id ?? ($parsedStudentId ?: null),
                    'uci_number'      => $student?->uci_number,
                    'subject_line'    => $subject,
                    'message'         => $messageContent,
                    'message_date'    => now(),
                    'session'         => session('current_session'),
                    'sent_status'     => 'sent',
                    'tracking_token'  => $trackingToken,
                ]);

                // ── Step 3: Build pixel URL using real DB id ──────────────
                // Hardcode live domain — url() returns http://localhost locally
                $liveBase  = 'https://examcentre.londonexamcentre.co.uk';
                $logId     = $logRecord ? $logRecord->id : 0;
                $cacheBust = now()->timestamp . '-' . md5($cleanEmail . microtime(true));
                $pixelUrl  = $liveBase . '/email-track/' . $logId . '.png?t=' . $cacheBust;

                // ── Step 4: Pixel tag — display:block (NOT display:none) ──
                $pixelTag = '<div style="font-size:1px;line-height:1px;">'
                    . '<img src="' . $pixelUrl . '" width="1" height="1" alt="" border="0"'
                    . ' style="display:block;width:1px;height:1px;border:0;outline:none;text-decoration:none;" />'
                    . '</div>';

                // ── Step 5: Inject pixel into message ────────────────────
                $trackedMessage = $messageContent;
                if (preg_match('/<\/body>/i', $trackedMessage)) {
                    $trackedMessage = preg_replace('/<\/body>/i', $pixelTag . '</body>', $trackedMessage, 1);
                } elseif (preg_match('/<\/html>/i', $trackedMessage)) {
                    $trackedMessage = preg_replace('/<\/html>/i', $pixelTag . '</html>', $trackedMessage, 1);
                } else {
                    $trackedMessage .= $pixelTag;
                }

                // ── Step 6: Update log with tracked message ───────────────
                if ($logRecord) {
                    $logRecord->message = $trackedMessage;
                    $logRecord->save();
                }

                // ── Step 7: Send email ────────────────────────────────────
                $sentStatus = 'sent';
                try {
                    Mail::send([], [], function ($message) use ($cleanEmail, $subject, $trackedMessage, $attachments) {
                        $message->to($cleanEmail)
                            ->subject($subject)
                            ->html($trackedMessage)
                            ->text(strip_tags($trackedMessage));

                        foreach ($attachments as $attachment) {
                            $message->attach($attachment->getRealPath(), [
                                'as' => $attachment->getClientOriginalName(),
                                'mime' => $attachment->getClientMimeType(),
                            ]);
                        }
                    });
                } catch (\Exception $mailEx) {
                    $sentStatus = 'failed';
                    \Illuminate\Support\Facades\Log::error('Send important message failed for ' . $cleanEmail . ': ' . $mailEx->getMessage());
                }

                // Update sent_status if failed
                if ($logRecord && $sentStatus === 'failed') {
                    $logRecord->sent_status = 'failed';
                    $logRecord->save();
                }
            }

            return redirect()->back()->with('success', 'Emails sent successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to send emails: ' . $e->getMessage());
        }
    }

   public function validateUciNumber(Request $request)
{
    // Validate the incoming request
    $validator = Validator::make($request->all(), [
        'uciNumber' => 'required|string|max:255',
        'session' => 'required|string|exists:sessions,session_name'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    // Check if UCI number exists for the given session
    $uciRecord = StudentDetail::where('uci_number', $request->uciNumber)
                        ->where('exam_session', $request->session)
                        ->first();

    if ($uciRecord) {
        // Already exists → return error
        return response()->json([
            'success' => false,
            'message' => 'This UCI number already exists in the selected session.'
        ], 409); // 409 Conflict
    }

    // Not exists → success
    return response()->json([
        'success' => true,
        'message' => 'UCI number is available for this session.'
    ], 200);
}

public function allpapers()
{
    // Fetch only student details where exam_session is Summer 2026
    $studentDetails = [];//StudentDetail::where('exam_session', 'Summer 2026')->get();

    // Fetch only subjects where examSession is Summer 2026
    $subjects = Subjects::where('examSession', 'Summer 2026')->get();

    return view('tempAllPapers', compact('studentDetails', 'subjects'));
}

// ── GCSE Crash Course Flyer ─────────────────────────────────────────────────

public function showCrashCourseFlyer()
{
    return view('marketing.crash-course-flyer');
}

public function sendCrashCourseFlyerEmail()
{
    $recipientEmail = 'inaam.chishti2@gmail.com';

    $emailHtml = '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>GCSE Crash Course - London Exam Centre</title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    </head>
    <body style="margin:0;padding:0;background:#f3f4f6;font-family:Poppins,Arial,sans-serif;">
        <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f3f4f6;padding:24px 0;">
        <tr><td align="center">
        <table width="600" cellpadding="0" cellspacing="0" border="0" style="background:#ffffff;border-radius:10px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.1);">

            <!-- Header -->
            <tr>
                <td style="background:#002147;padding:28px 32px;text-align:center;">
                    <img src="' . asset('images/LondonExamCentre.png') . '" alt="London Exam Centre" style="max-width:180px;margin-bottom:16px;display:block;margin-left:auto;margin-right:auto;">
                    <h2 style="color:#E5A93C;font-size:14px;font-weight:700;text-transform:uppercase;letter-spacing:3px;margin:0 0 6px;">GCSE Maths &amp; English</h2>
                    <h1 style="color:#ffffff;font-size:42px;font-weight:900;text-transform:uppercase;letter-spacing:-1px;margin:0;line-height:1;">Resit</h1>
                    <h2 style="color:#E5A93C;font-size:26px;font-weight:800;text-transform:uppercase;margin:4px 0 12px;">Crash Course</h2>
                    <div style="background:#E5A93C;color:#002147;font-weight:700;font-size:12px;text-transform:uppercase;letter-spacing:2px;padding:8px 20px;border-radius:5px;display:inline-block;">November 2026 Exam Series</div>
                </td>
            </tr>

            <!-- Tagline -->
            <tr>
                <td style="padding:20px 32px 10px;text-align:center;">
                    <p style="font-size:15px;font-style:italic;font-weight:600;color:#374151;margin:0;">
                        <span style="color:#0056B3;font-weight:900;">Boost</span> Your Grades.
                        <span style="color:#002147;font-weight:900;">Build</span> Confidence.
                        <span style="color:#002147;font-weight:900;">Pass</span> Your Resits.
                    </p>
                </td>
            </tr>

            <!-- Price box -->
            <tr>
                <td style="padding:10px 32px;">
                    <table width="100%" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td width="40%" style="background:#002147;border-radius:10px;padding:20px;text-align:center;vertical-align:middle;">
                                <p style="color:#d1d5db;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:2px;margin:0;">Only</p>
                                <p style="color:#E5A93C;font-size:52px;font-weight:900;margin:4px 0;line-height:1;">£40</p>
                                <p style="color:#ffffff;font-size:13px;font-weight:700;text-transform:uppercase;margin:0;">Per Week</p>
                            </td>
                            <td width="5%"></td>
                            <td width="55%" style="vertical-align:top;">
                                <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:10px;padding:14px;">
                                    <div style="background:#E5A93C;color:#002147;font-weight:900;font-size:10px;text-transform:uppercase;letter-spacing:2px;padding:4px 10px;border-radius:4px;text-align:center;margin-bottom:10px;">What\'s Included?</div>
                                    <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                        ' . implode('', array_map(fn($i) => "<tr><td style=\"font-size:11px;font-weight:700;color:#002147;padding:3px 0;\"><span style=\"color:#E5A93C;margin-right:6px;\">✔</span>{$i}</td></tr>", [
                                            'Weekly GCSE Maths &amp; English Tuition',
                                            'Free Worksheets',
                                            'Free Past Papers',
                                            'Free Full Mock Exam Under Real Conditions',
                                            'Free November 2026 GCSE Resit Exam Entry',
                                            'Experienced Tutors',
                                            'Structured Revision Programme',
                                            'Exam Techniques &amp; Time Management Support',
                                        ])) . '
                                    </table>
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <!-- iGCSE Science -->
            <tr>
                <td style="padding:10px 32px;">
                    <div style="background:#002147;color:#fff;border-radius:10px;padding:16px 20px;display:flex;align-items:center;">
                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td style="color:#E5A93C;font-size:22px;width:44px;vertical-align:middle;">🔬</td>
                                <td style="vertical-align:middle;padding-left:10px;">
                                    <p style="color:#E5A93C;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:2px;margin:0;">Additional Programme</p>
                                    <p style="color:#ffffff;font-size:18px;font-weight:900;text-transform:uppercase;margin:2px 0;">iGCSE Science</p>
                                    <p style="color:#d1d5db;font-size:11px;font-weight:500;text-transform:uppercase;margin:0;">Tuition Available</p>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>

            <!-- Register Today -->
            <tr>
                <td style="padding:10px 32px;">
                    <div style="background:#002147;border-radius:10px;padding:20px 24px;text-align:center;">
                        <h3 style="color:#ffffff;font-size:18px;font-weight:900;text-transform:uppercase;letter-spacing:2px;margin:0 0 4px;">Register</h3>
                        <h1 style="color:#E5A93C;font-size:48px;font-weight:900;text-transform:uppercase;margin:0 0 12px;line-height:1;">Today</h1>
                        <div style="background:#E5A93C;color:#002147;font-weight:900;font-size:11px;text-transform:uppercase;letter-spacing:3px;padding:8px 20px;border-radius:5px;display:inline-block;">Limited Spaces Available</div>
                    </div>
                </td>
            </tr>

            <!-- Important Notice -->
            <tr>
                <td style="padding:10px 32px;">
                    <div style="background:#F2F4F7;border-radius:8px;padding:14px 16px;display:flex;align-items:center;">
                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td style="color:#E5A93C;font-size:22px;width:40px;vertical-align:middle;">⚠️</td>
                                <td style="vertical-align:middle;padding-left:10px;">
                                    <p style="font-size:10px;font-weight:900;color:#002147;text-transform:uppercase;letter-spacing:2px;margin:0 0 4px;">Important Notice</p>
                                    <p style="font-size:11px;color:#374151;font-weight:700;margin:0;">Candidate must remain enrolled on the course until the November 2026 examination series to qualify for the free exam entry.</p>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>

            <!-- Footer / Contact -->
            <tr>
                <td style="background:#002147;padding:20px 32px;border-top:1px solid rgba(255,255,255,.1);">
                    <p style="color:#E5A93C;font-weight:800;font-size:13px;text-transform:uppercase;letter-spacing:3px;margin:0 0 12px;text-align:center;">CONTACT US TODAY</p>
                    <table width="100%" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td style="color:rgba(255,255,255,.85);font-size:11px;font-weight:600;vertical-align:top;width:50%;">
                                <p style="margin:0 0 6px;">📞 +44 7538 555089</p>
                                <p style="margin:0 0 6px;">✉️ exams@londonexamcentre.co.uk</p>
                                <p style="margin:0;color:#d1d5db;font-size:10.5px;">📍 140 Paul Street Stratford, London – E15 4FF</p>
                            </td>
                            <td style="text-align:right;vertical-align:middle;width:50%;">
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

        </table>
        </td></tr>
        </table>
    </body>
    </html>';

    try {
        Mail::html($emailHtml, function ($message) use ($recipientEmail) {
            $message->to($recipientEmail)
                    ->subject('GCSE Maths & English Resit Crash Course – November 2026')
                    ->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
        });

        return response()->json([
            'success' => true,
            'message' => 'Flyer email sent successfully to ' . $recipientEmail,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to send email: ' . $e->getMessage(),
        ], 500);
    }
}
}
