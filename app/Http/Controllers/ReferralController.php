<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Referral;
use App\Models\Subjects;
use App\Models\OfferedSubject;

class ReferralController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the referrals page — global list (not session-filtered).
     */
    public function index()
    {
        $currentSession = session('current_session');
        $referrals = Referral::orderBy('name')->get();

        return view('referrals.index', compact('referrals', 'currentSession'));
    }

    /**
     * Store a new referral (global — no session filter on uniqueness).
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Check for duplicate name globally
        $exists = Referral::whereRaw('LOWER(name) = ?', [strtolower(trim($request->name))])->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'A referral with this name already exists.',
            ], 422);
        }

        $referral = Referral::create([
            'name'    => trim($request->name),
            'session' => session('current_session') ?? 'global',
        ]);

        return response()->json([
            'success'  => true,
            'message'  => 'Referral added successfully.',
            'referral' => $referral,
        ]);
    }

    /**
     * Return a single referral as JSON.
     */
    public function show($id)
    {
        $referral = Referral::findOrFail($id);

        return response()->json([
            'success'  => true,
            'referral' => $referral,
        ]);
    }

    /**
     * Update an existing referral.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $referral = Referral::findOrFail($id);

        // Check for duplicate name globally (excluding current record)
        $exists = Referral::where('id', '!=', $id)
            ->whereRaw('LOWER(name) = ?', [strtolower(trim($request->name))])
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'A referral with this name already exists.',
            ], 422);
        }

        $referral->update([
            'name' => trim($request->name),
        ]);

        return response()->json([
            'success'  => true,
            'message'  => 'Referral updated successfully.',
            'referral' => $referral->fresh(),
        ]);
    }

    /**
     * Delete a referral.
     */
    public function destroy($id)
    {
        $referral = Referral::findOrFail($id);
        $referral->delete();

        return response()->json([
            'success' => true,
            'message' => 'Referral deleted successfully.',
        ]);
    }

    /**
     * Referral report — all referrals listed; selecting one shows
     * students from the current session who have that referral.
     */
    public function report(Request $request)
    {
        $currentSession = session('current_session');
        $referrals      = Referral::orderBy('name')->get();

        $selectedReferral = $request->query('referral');
        $students         = collect();
        $totalCount       = 0;

        if ($selectedReferral) {
            $students = \App\Models\StudentDetail::where('exam_session', $currentSession)
                ->where('referral', $selectedReferral)
                ->select('student_id', 'first_name', 'surname', 'uci_number', 'email', 'contact_number', 'referral')
                ->get()
                ->unique('student_id')
                ->values();

            $totalCount = $students->count();
        }

        return view('referrals.report', compact('referrals', 'selectedReferral', 'students', 'totalCount', 'currentSession'));
    }

    /**
     * One-off: set correct amounts on AQA A-Level and AS-Level offered subjects.
     *
     * Matches rows by examboard = 'AQA', qualification, and subject code,
     * then updates the amount to the value shown in the fee table.
     *
     * GET /fix-aqa-amounts
     */
    public function fixAqaAmounts()
    {
        // ── AQA A-Level fees ─────────────────────────────────────────────────
        $aLevel = [
            ['code' => '7127', 'amount' => 370.00],  // Accounting
            ['code' => '7637', 'amount' => 600.00],  // Bengali
            ['code' => '7677', 'amount' => 600.00],  // Biblical Hebrew / Hebrew (Modern)
            ['code' => '7402', 'amount' => 370.00],  // Biology
            ['code' => '7138', 'amount' => 370.00],  // Business – new specification
            ['code' => '7132', 'amount' => 370.00],  // Business outgoing specification
            ['code' => '7405', 'amount' => 370.00],  // Chemistry
            ['code' => '7136', 'amount' => 370.00],  // Economics
            ['code' => '7702', 'amount' => 420.00],  // English Language
            ['code' => '7707', 'amount' => 420.00],  // English Language and Literature
            ['code' => '7716', 'amount' => 420.00],  // English Literature (B)
            ['code' => '7712', 'amount' => 420.00],  // English Literature A
            ['code' => '7717', 'amount' => 420.00],  // English Literature B
            ['code' => '7652', 'amount' => 600.00],  // French
            ['code' => '7367', 'amount' => 420.00],  // Further Mathematics
            ['code' => '7662', 'amount' => 600.00],  // German
            ['code' => '7672', 'amount' => 600.00],  // Modern Hebrew
            ['code' => '7042', 'amount' => 420.00],  // History
            ['code' => '7162', 'amount' => 370.00],  // Law
            ['code' => '7357', 'amount' => 370.00],  // Mathematics
            ['code' => '7682', 'amount' => 600.00],  // Panjabi
            ['code' => '7172', 'amount' => 600.00],  // Philosophy
            ['code' => '7408', 'amount' => 370.00],  // Physics
            ['code' => '7687', 'amount' => 600.00],  // Polish
            ['code' => '7152', 'amount' => 370.00],  // Politics
            ['code' => '7182', 'amount' => 370.00],  // Psychology
            ['code' => '7062', 'amount' => 370.00],  // Religious Studies
            ['code' => '7192', 'amount' => 370.00],  // Sociology
            ['code' => '7692', 'amount' => 600.00],  // Spanish
        ];

        // ── AQA AS-Level fees ────────────────────────────────────────────────
        $asLevel = [
            ['code' => '7401', 'amount' => 270.00],  // Biology
            ['code' => '7137', 'amount' => 270.00],  // Business
            ['code' => '7131', 'amount' => 270.00],  // Business – outgoing specification
            ['code' => '7404', 'amount' => 270.00],  // Chemistry
            ['code' => '7516', 'amount' => 270.00],  // Computer Science
            ['code' => '7135', 'amount' => 270.00],  // Economics
            ['code' => '7701', 'amount' => 270.00],  // English Language
            ['code' => '7711', 'amount' => 270.00],  // English Literature (A)
            ['code' => '7716', 'amount' => 270.00],  // English Literature B
            ['code' => '7651', 'amount' => 270.00],  // French
            ['code' => '7366', 'amount' => 270.00],  // Further Mathematics
            ['code' => '7661', 'amount' => 270.00],  // German
            ['code' => '7041', 'amount' => 270.00],  // History
            ['code' => '7356', 'amount' => 270.00],  // Mathematics
            ['code' => '7407', 'amount' => 270.00],  // Physics
            ['code' => '7181', 'amount' => 270.00],  // Psychology
            ['code' => '7061', 'amount' => 270.00],  // Religious Studies
            ['code' => '7191', 'amount' => 270.00],  // Sociology
            ['code' => '7691', 'amount' => 270.00],  // Spanish
        ];

        $updated   = [];
        $notFound  = [];

        // Process A-Level
        foreach ($aLevel as $row) {
            $affected = OfferedSubject::whereRaw('LOWER(examboard) = ?', ['aqa'])
                ->whereRaw('LOWER(qualification) LIKE ?', ['%a-level%'])
                ->where('code', $row['code'])
                ->update(['amount' => $row['amount']]);

            if ($affected > 0) {
                $updated[] = "A-Level {$row['code']} → £{$row['amount']} ({$affected} row" . ($affected > 1 ? 's' : '') . ')';
            } else {
                $notFound[] = "A-Level {$row['code']}";
            }
        }

        // Process AS-Level
        foreach ($asLevel as $row) {
            $affected = OfferedSubject::whereRaw('LOWER(examboard) = ?', ['aqa'])
                ->whereRaw('LOWER(qualification) LIKE ?', ['%as%'])
                ->where('code', $row['code'])
                ->update(['amount' => $row['amount']]);

            if ($affected > 0) {
                $updated[] = "AS-Level {$row['code']} → £{$row['amount']} ({$affected} row" . ($affected > 1 ? 's' : '') . ')';
            } else {
                $notFound[] = "AS-Level {$row['code']}";
            }
        }

        // Build a simple HTML response
        $updatedHtml  = $updated  ? implode('', array_map(fn($l) => "<li style='color:#155724;'>✅ $l</li>", $updated))  : '<li>None</li>';
        $notFoundHtml = $notFound ? implode('', array_map(fn($l) => "<li style='color:#721c24;'>❌ $l</li>", $notFound)) : '<li>None</li>';

        return response("
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>AQA Amount Fix</title>
            <style>
                body { font-family: sans-serif; padding: 32px; background: #f5f7fa; }
                .card { background: #fff; border-radius: 8px; padding: 28px;
                        box-shadow: 0 2px 10px rgba(0,0,0,.08); max-width: 700px; }
                h2 { color: #1e2a3a; margin-top: 0; }
                h4 { margin-bottom: 6px; }
                ul { margin-top: 4px; padding-left: 20px; line-height: 1.8; }
            </style>
        </head>
        <body>
            <div class='card'>
                <h2>AQA Amount Fix — Results</h2>
                <h4>Updated (" . count($updated) . ")</h4>
                <ul>$updatedHtml</ul>
                <h4 style='margin-top:20px;'>Not Found (" . count($notFound) . ")</h4>
                <ul>$notFoundHtml</ul>
            </div>
        </body>
        </html>
        ", 200)->header('Content-Type', 'text/html');
    }

    /**
     * One-off: set correct amounts on WJEC/EDUQAS GCSE offered subjects.
     *
     * GET /fix-wjec-gcse-amounts
     */
    public function fixWjecGcseAmounts()
    {
        $gcse = [
            ['code' => 'C700U10-1',  'amount' => 220.00],  // English Language Component 1
            ['code' => 'C300U10-1',  'amount' => 220.00],  // Mathematics Component 1 Foundation Tier
            ['code' => 'C300UA0-1',  'amount' => 220.00],  // Mathematics Component 1 Higher Tier
        ];

        $updated  = [];
        $notFound = [];

        foreach ($gcse as $row) {
            $affected = OfferedSubject::whereRaw('LOWER(examboard) LIKE ?', ['%wjec%'])
                ->whereRaw('LOWER(qualification) LIKE ?', ['%gcse%'])
                ->where('code', $row['code'])
                ->update(['amount' => $row['amount']]);

            $affected > 0
                ? $updated[]  = "GCSE {$row['code']} → £{$row['amount']} ({$affected} row" . ($affected > 1 ? 's' : '') . ')'
                : $notFound[] = "GCSE {$row['code']}";
        }

        $updatedHtml  = $updated  ? implode('', array_map(fn($l) => "<li style='color:#155724;'>✅ $l</li>", $updated))  : '<li>None</li>';
        $notFoundHtml = $notFound ? implode('', array_map(fn($l) => "<li style='color:#721c24;'>❌ $l</li>", $notFound)) : '<li>None</li>';

        return response("
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>WJEC/EDUQAS GCSE Amount Fix</title>
            <style>
                body { font-family: sans-serif; padding: 32px; background: #f5f7fa; }
                .card { background: #fff; border-radius: 8px; padding: 28px;
                        box-shadow: 0 2px 10px rgba(0,0,0,.08); max-width: 700px; }
                h2 { color: #1e2a3a; margin-top: 0; }
                h4 { margin-bottom: 6px; }
                ul { margin-top: 4px; padding-left: 20px; line-height: 1.8; }
            </style>
        </head>
        <body>
            <div class='card'>
                <h2>WJEC/EDUQAS GCSE Amount Fix — Results</h2>
                <h4>Updated (" . count($updated) . ")</h4>
                <ul>$updatedHtml</ul>
                <h4 style='margin-top:20px;'>Not Found (" . count($notFound) . ")</h4>
                <ul>$notFoundHtml</ul>
            </div>
        </body>
        </html>
        ", 200)->header('Content-Type', 'text/html');
    }

    /**
     * One-off: set correct amounts on Pearson AEA, AS Level, GCSE,
     * and International GCSE offered subjects.
     *
     * GET /fix-pearson-rest-amounts
     */
    public function fixPearsonRestAmounts()
    {
        // ── AEA ──────────────────────────────────────────────────────────────
        $aea = [
            ['code' => '9811', 'amount' => 370.00],  // Mathematics
        ];

        // ── AS Level ─────────────────────────────────────────────────────────
        $asLevel = [
            ['code' => '8BN0', 'amount' => 270.00],  // Biology A (Salters Nuffield)
            ['code' => '8BI0', 'amount' => 270.00],  // Biology B
            ['code' => '8BS0', 'amount' => 270.00],  // Business
            ['code' => '8CH0', 'amount' => 270.00],  // Chemistry
            ['code' => '8EC0', 'amount' => 270.00],  // Economics A
            ['code' => '8EN0', 'amount' => 320.00],  // English Language
            ['code' => '8EL0', 'amount' => 320.00],  // English Language & Literature
            ['code' => '8ET0', 'amount' => 320.00],  // English Literature
            ['code' => '8FM0', 'amount' => 320.00],  // Further Mathematics
            ['code' => '8HI0', 'amount' => 320.00],  // History
            ['code' => '8MA0', 'amount' => 270.00],  // Mathematics
            ['code' => '8PH0', 'amount' => 270.00],  // Physics
            ['code' => '8PL0', 'amount' => 270.00],  // Politics
            ['code' => '8PS0', 'amount' => 270.00],  // Psychology
            ['code' => '8RS0', 'amount' => 270.00],  // Religious Studies
        ];

        // ── GCSE ─────────────────────────────────────────────────────────────
        $gcse = [
            ['code' => '1AA0',  'amount' => 350.00],  // Arabic
            ['code' => '1AS0',  'amount' => 220.00],  // Astronomy
            ['code' => '1BH0',  'amount' => 350.00],  // Biblical Hebrew
            ['code' => '1BI0',  'amount' => 220.00],  // Biology
            ['code' => '1BS0',  'amount' => 220.00],  // Business
            ['code' => '1CH0',  'amount' => 220.00],  // Chemistry
            ['code' => '1CN0',  'amount' => 350.00],  // Chinese
            ['code' => '1CS0',  'amount' => 220.00],  // Citizenship Studies
            ['code' => '1SC0',  'amount' => 420.00],  // Combined Science
            ['code' => '1CP2',  'amount' => 320.00],  // Computer Science
            ['code' => '1EN0',  'amount' => 220.00],  // English Language
            ['code' => '1EN2',  'amount' => 220.00],  // English Language 2.0
            ['code' => '1ET0',  'amount' => 220.00],  // English Literature
            ['code' => '1FR1',  'amount' => 350.00],  // French
            ['code' => '1GN1',  'amount' => 350.00],  // German
            ['code' => '1GK0',  'amount' => 350.00],  // Greek
            ['code' => '1GU0',  'amount' => 350.00],  // Gujarati
            ['code' => '1HI0',  'amount' => 270.00],  // History
            ['code' => '1IN0',  'amount' => 350.00],  // Italian
            ['code' => '1JA0',  'amount' => 350.00],  // Japanese
            ['code' => '1MA1F', 'amount' => 220.00],  // Mathematics Foundation Tier
            ['code' => '1MA1H', 'amount' => 220.00],  // Mathematics Higher Tier
            ['code' => '1PN0',  'amount' => 350.00],  // Persian
            ['code' => '1PH0',  'amount' => 220.00],  // Physics
            ['code' => '1PG0',  'amount' => 350.00],  // Portuguese
            ['code' => '1PS0',  'amount' => 220.00],  // Psychology
            ['code' => '1RA0',  'amount' => 220.00],  // Religious Studies A
            ['code' => '1RB0',  'amount' => 220.00],  // Religious Studies B
            ['code' => '1RU0',  'amount' => 350.00],  // Russian
            ['code' => '1SP1',  'amount' => 350.00],  // Spanish
            ['code' => '1ST0',  'amount' => 220.00],  // Statistics
            ['code' => '1TU0',  'amount' => 350.00],  // Turkish
            ['code' => '1UR0',  'amount' => 350.00],  // Urdu
        ];

        // ── International GCSE ───────────────────────────────────────────────
        $igcse = [
            ['code' => '4AC1',  'amount' => 240.00],  // Accounting
            ['code' => '4AA1',  'amount' => 240.00],  // Arabic
            ['code' => '4BA0',  'amount' => 240.00],  // Bangla
            ['code' => '4BI1',  'amount' => 240.00],  // Biology
            ['code' => '4BS1',  'amount' => 240.00],  // Business
            ['code' => '4CH1',  'amount' => 240.00],  // Chemistry
            ['code' => '4CN1',  'amount' => 240.00],  // Chinese
            ['code' => '4CM1',  'amount' => 240.00],  // Commerce
            ['code' => '4CP0',  'amount' => 340.00],  // Computer Science
            ['code' => '4EC1',  'amount' => 240.00],  // Economics
            ['code' => '4EA1',  'amount' => 240.00],  // English Language A
            ['code' => '4EB1',  'amount' => 240.00],  // English Language B
            ['code' => '4ET1',  'amount' => 240.00],  // English Literature
            ['code' => '4FR1',  'amount' => 240.00],  // French
            ['code' => '4PM1',  'amount' => 240.00],  // Further Pure Mathematics
            ['code' => '4GN1',  'amount' => 240.00],  // German
            ['code' => '4GL1',  'amount' => 240.00],  // Global Citizenship
            ['code' => '4GK1',  'amount' => 240.00],  // Greek (First Language)
            ['code' => '4HI1',  'amount' => 240.00],  // History
            ['code' => '4HB1',  'amount' => 240.00],  // Human Biology
            ['code' => '4IT1',  'amount' => 340.00],  // Information And Communication Technology (ICT)
            ['code' => '4IS1',  'amount' => 240.00],  // Islamic Studies
            ['code' => '4MA1F', 'amount' => 240.00],  // Mathematics A (Linear) - Foundation Tier
            ['code' => '4MA1H', 'amount' => 240.00],  // Mathematics A (Linear) - Higher Tier
            ['code' => '4MB1',  'amount' => 240.00],  // Mathematics B
            ['code' => '4PA1',  'amount' => 240.00],  // Pakistan Studies
            ['code' => '4PH1',  'amount' => 240.00],  // Physics
            ['code' => '4RS1',  'amount' => 240.00],  // Religious Studies
            ['code' => '4SD0',  'amount' => 360.00],  // Science (Double Award)
            ['code' => '4SS0',  'amount' => 240.00],  // Science (Single Award)
            ['code' => '4SI1',  'amount' => 240.00],  // Sinhala
            ['code' => '4SP1',  'amount' => 240.00],  // Spanish
            ['code' => '4SW1',  'amount' => 240.00],  // Swahili
            ['code' => '4TA1',  'amount' => 240.00],  // Tamil
        ];

        $updated  = [];
        $notFound = [];

        // AEA
        foreach ($aea as $row) {
            $affected = OfferedSubject::whereRaw('LOWER(examboard) = ?', ['pearson'])
                ->whereRaw('LOWER(qualification) LIKE ?', ['%aea%'])
                ->where('code', $row['code'])
                ->update(['amount' => $row['amount']]);

            $affected > 0
                ? $updated[]  = "AEA {$row['code']} → £{$row['amount']} ({$affected} row" . ($affected > 1 ? 's' : '') . ')'
                : $notFound[] = "AEA {$row['code']}";
        }

        // AS Level
        foreach ($asLevel as $row) {
            $affected = OfferedSubject::whereRaw('LOWER(examboard) = ?', ['pearson'])
                ->whereRaw('LOWER(qualification) LIKE ?', ['%as level%'])
                ->where('code', $row['code'])
                ->update(['amount' => $row['amount']]);

            $affected > 0
                ? $updated[]  = "AS Level {$row['code']} → £{$row['amount']} ({$affected} row" . ($affected > 1 ? 's' : '') . ')'
                : $notFound[] = "AS Level {$row['code']}";
        }

        // GCSE
        foreach ($gcse as $row) {
            $affected = OfferedSubject::whereRaw('LOWER(examboard) = ?', ['pearson'])
                ->whereRaw('LOWER(qualification) = ?', ['gcse'])
                ->where('code', $row['code'])
                ->update(['amount' => $row['amount']]);

            $affected > 0
                ? $updated[]  = "GCSE {$row['code']} → £{$row['amount']} ({$affected} row" . ($affected > 1 ? 's' : '') . ')'
                : $notFound[] = "GCSE {$row['code']}";
        }

        // International GCSE
        foreach ($igcse as $row) {
            $affected = OfferedSubject::whereRaw('LOWER(examboard) = ?', ['pearson'])
                ->whereRaw('LOWER(qualification) LIKE ?', ['%international gcse%'])
                ->where('code', $row['code'])
                ->update(['amount' => $row['amount']]);

            $affected > 0
                ? $updated[]  = "Int GCSE {$row['code']} → £{$row['amount']} ({$affected} row" . ($affected > 1 ? 's' : '') . ')'
                : $notFound[] = "Int GCSE {$row['code']}";
        }

        $updatedHtml  = $updated  ? implode('', array_map(fn($l) => "<li style='color:#155724;'>✅ $l</li>", $updated))  : '<li>None</li>';
        $notFoundHtml = $notFound ? implode('', array_map(fn($l) => "<li style='color:#721c24;'>❌ $l</li>", $notFound)) : '<li>None</li>';

        return response("
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>Pearson AEA / AS / GCSE / IGCSE Amount Fix</title>
            <style>
                body { font-family: sans-serif; padding: 32px; background: #f5f7fa; }
                .card { background: #fff; border-radius: 8px; padding: 28px;
                        box-shadow: 0 2px 10px rgba(0,0,0,.08); max-width: 700px; }
                h2 { color: #1e2a3a; margin-top: 0; }
                h4 { margin-bottom: 6px; }
                ul { margin-top: 4px; padding-left: 20px; line-height: 1.8; }
            </style>
        </head>
        <body>
            <div class='card'>
                <h2>Pearson AEA / AS Level / GCSE / Int GCSE Amount Fix — Results</h2>
                <h4>Updated (" . count($updated) . ")</h4>
                <ul>$updatedHtml</ul>
                <h4 style='margin-top:20px;'>Not Found (" . count($notFound) . ")</h4>
                <ul>$notFoundHtml</ul>
            </div>
        </body>
        </html>
        ", 200)->header('Content-Type', 'text/html');
    }

    /**
     * One-off: set correct amounts on Pearson A Level offered subjects.
     *
     * GET /fix-pearson-alevel-amounts
     */
    public function fixPearsonAlevelAmounts()
    {
        $aLevel = [
            ['code' => '9AA0', 'amount' => 600.00],  // Arabic
            ['code' => '9BN0', 'amount' => 370.00],  // Biology A (Salters Nuffield)
            ['code' => '9BI0', 'amount' =>  10.00],  // Biology B
            ['code' => '9BS0', 'amount' => 370.00],  // Business
            ['code' => '9CH0', 'amount' => 370.00],  // Chemistry
            ['code' => '9CN0', 'amount' => 600.00],  // Chinese
            ['code' => '9EC0', 'amount' => 370.00],  // Economics A
            ['code' => '9EB0', 'amount' => 370.00],  // Economics B (Economics & Business)
            ['code' => '9EN0', 'amount' => 420.00],  // English Language
            ['code' => '9EL0', 'amount' => 420.00],  // English Language & Literature
            ['code' => '9ET0', 'amount' => 420.00],  // English Literature
            ['code' => '9FR0', 'amount' => 600.00],  // French
            ['code' => '9FM0', 'amount' => 420.00],  // Further Mathematics
            ['code' => '9GN0', 'amount' => 600.00],  // German
            ['code' => '9GK0', 'amount' => 600.00],  // Greek
            ['code' => '9GU0', 'amount' => 600.00],  // Gujarati
            ['code' => '9HI0', 'amount' => 420.00],  // History
            ['code' => '9HT0', 'amount' => 370.00],  // History Of Art
            ['code' => '9IN0', 'amount' => 600.00],  // Italian
            ['code' => '9JA0', 'amount' => 600.00],  // Japanese
            ['code' => '9MA0', 'amount' => 370.00],  // Mathematics
            ['code' => '9PN0', 'amount' => 600.00],  // Persian
            ['code' => '9PH0', 'amount' => 370.00],  // Physics
            ['code' => '9PL0', 'amount' => 370.00],  // Politics
            ['code' => '9PG0', 'amount' => 600.00],  // Portuguese
            ['code' => '9PS0', 'amount' => 600.00],  // Psychology
            ['code' => '9RS0', 'amount' => 370.00],  // Religious Studies
            ['code' => '9RU0', 'amount' => 600.00],  // Russian
            ['code' => '9SP0', 'amount' => 600.00],  // Spanish
            ['code' => '9ST0', 'amount' => 370.00],  // Statistics
            ['code' => '9TU0', 'amount' => 600.00],  // Turkish
            ['code' => '9UR0', 'amount' => 600.00],  // Urdu
        ];

        $updated  = [];
        $notFound = [];

        foreach ($aLevel as $row) {
            $affected = OfferedSubject::whereRaw('LOWER(examboard) = ?', ['pearson'])
                ->whereRaw('LOWER(qualification) LIKE ?', ['%a level%'])
                ->where('code', $row['code'])
                ->update(['amount' => $row['amount']]);

            if ($affected > 0) {
                $updated[] = "A Level {$row['code']} → £{$row['amount']} ({$affected} row" . ($affected > 1 ? 's' : '') . ')';
            } else {
                $notFound[] = "A Level {$row['code']}";
            }
        }

        $updatedHtml  = $updated  ? implode('', array_map(fn($l) => "<li style='color:#155724;'>✅ $l</li>", $updated))  : '<li>None</li>';
        $notFoundHtml = $notFound ? implode('', array_map(fn($l) => "<li style='color:#721c24;'>❌ $l</li>", $notFound)) : '<li>None</li>';

        return response("
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>Pearson A Level Amount Fix</title>
            <style>
                body { font-family: sans-serif; padding: 32px; background: #f5f7fa; }
                .card { background: #fff; border-radius: 8px; padding: 28px;
                        box-shadow: 0 2px 10px rgba(0,0,0,.08); max-width: 700px; }
                h2 { color: #1e2a3a; margin-top: 0; }
                h4 { margin-bottom: 6px; }
                ul { margin-top: 4px; padding-left: 20px; line-height: 1.8; }
            </style>
        </head>
        <body>
            <div class='card'>
                <h2>Pearson A Level Amount Fix — Results</h2>
                <h4>Updated (" . count($updated) . ")</h4>
                <ul>$updatedHtml</ul>
                <h4 style='margin-top:20px;'>Not Found (" . count($notFound) . ")</h4>
                <ul>$notFoundHtml</ul>
            </div>
        </body>
        </html>
        ", 200)->header('Content-Type', 'text/html');
    }

    /**
     * One-off: set correct amounts on CIE GCE O Level offered subjects.
     *
     * GET /fix-cie-olevel-amounts
     */
    public function fixCieOlevelAmounts()
    {
        $oLevel = [
            ['code' => '7707', 'amount' => 270.00],  // Accounting
            ['code' => '4037', 'amount' => 270.00],  // Additional Mathematics
            ['code' => '3180', 'amount' => 400.00],  // Arabic
            ['code' => '7094', 'amount' => 270.00],  // Bangladesh Studies
            ['code' => '3204', 'amount' => 270.00],  // Bengali
            ['code' => '2035', 'amount' => 270.00],  // Biblical Studies
            ['code' => '5090', 'amount' => 270.00],  // Biology
            ['code' => '7081', 'amount' => 270.00],  // Business
            ['code' => '7115', 'amount' => 270.00],  // Business Studies
            ['code' => '5070', 'amount' => 270.00],  // Chemistry
            ['code' => '5129', 'amount' => 420.00],  // Combined Science
            ['code' => '7100', 'amount' => 270.00],  // Commerce
            ['code' => '2210', 'amount' => 270.00],  // Computer Science
            ['code' => '2281', 'amount' => 270.00],  // Economics
            ['code' => '1123', 'amount' => 270.00],  // English Language
            ['code' => '3247', 'amount' => 270.00],  // First Language Urdu
            ['code' => '2147', 'amount' => 270.00],  // History
            ['code' => '2068', 'amount' => 270.00],  // Islamic Studies
            ['code' => '2058', 'amount' => 270.00],  // Islamiyat
            ['code' => '2010', 'amount' => 270.00],  // Literature in English
            ['code' => '4024', 'amount' => 270.00],  // Mathematics Syllabus D
            ['code' => '2059', 'amount' => 270.00],  // Pakistan Studies
            ['code' => '5054', 'amount' => 270.00],  // Physics
            ['code' => '3248', 'amount' => 270.00],  // Second Language Urdu
            ['code' => '3205', 'amount' => 350.00],  // Sinhala
            ['code' => '2251', 'amount' => 270.00],  // Sociology
            ['code' => '3226', 'amount' => 350.00],  // Tamil
        ];

        $updated  = [];
        $notFound = [];

        foreach ($oLevel as $row) {
            $affected = OfferedSubject::whereRaw('LOWER(examboard) = ?', ['cie'])
                ->whereRaw('LOWER(qualification) LIKE ?', ['%o level%'])
                ->where('code', $row['code'])
                ->update(['amount' => $row['amount']]);

            if ($affected > 0) {
                $updated[] = "GCE O Level {$row['code']} → £{$row['amount']} ({$affected} row" . ($affected > 1 ? 's' : '') . ')';
            } else {
                $notFound[] = "GCE O Level {$row['code']}";
            }
        }

        $updatedHtml  = $updated  ? implode('', array_map(fn($l) => "<li style='color:#155724;'>✅ $l</li>", $updated))  : '<li>None</li>';
        $notFoundHtml = $notFound ? implode('', array_map(fn($l) => "<li style='color:#721c24;'>❌ $l</li>", $notFound)) : '<li>None</li>';

        return response("
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>CIE GCE O Level Amount Fix</title>
            <style>
                body { font-family: sans-serif; padding: 32px; background: #f5f7fa; }
                .card { background: #fff; border-radius: 8px; padding: 28px;
                        box-shadow: 0 2px 10px rgba(0,0,0,.08); max-width: 700px; }
                h2 { color: #1e2a3a; margin-top: 0; }
                h4 { margin-bottom: 6px; }
                ul { margin-top: 4px; padding-left: 20px; line-height: 1.8; }
            </style>
        </head>
        <body>
            <div class='card'>
                <h2>CIE GCE O Level Amount Fix — Results</h2>
                <h4>Updated (" . count($updated) . ")</h4>
                <ul>$updatedHtml</ul>
                <h4 style='margin-top:20px;'>Not Found (" . count($notFound) . ")</h4>
                <ul>$notFoundHtml</ul>
            </div>
        </body>
        </html>
        ", 200)->header('Content-Type', 'text/html');
    }

    /**
     * One-off: set correct amounts on Cambridge OCR GCSE (9-1) offered subjects.
     *
     * GET /fix-ocr-gcse-amounts
     */
    public function fixOcrGcseAmounts()
    {
        $gcse = [
            ['code' => 'J198',  'amount' => 220.00],  // Ancient History
            ['code' => 'J247F', 'amount' => 220.00],  // Biology A Gateway Science
            ['code' => 'J257F', 'amount' => 220.00],  // Biology B Twenty First Century Science
            ['code' => 'J204',  'amount' => 220.00],  // Business
            ['code' => 'J248F', 'amount' => 220.00],  // Chemistry A Gateway Science
            ['code' => 'J258F', 'amount' => 220.00],  // Chemistry B Twenty First Century Science
            ['code' => 'J270',  'amount' => 220.00],  // Citizenship Studies
            ['code' => 'J199',  'amount' => 220.00],  // Classical Civilisation
            ['code' => 'J292',  'amount' => 220.00],  // Classical Greek
            ['code' => 'J250F', 'amount' => 420.00],  // Combined Science A Gateway Science
            ['code' => 'J260F', 'amount' => 420.00],  // Combined Science B Twenty First Century Science
            ['code' => 'J277',  'amount' => 270.00],  // Computer Science
            ['code' => 'J205',  'amount' => 220.00],  // Economics
            ['code' => 'J351',  'amount' => 220.00],  // English Language
            ['code' => 'J352',  'amount' => 220.00],  // English Literature
            ['code' => 'J410',  'amount' => 270.00],  // History A Explaining the Modern World
            ['code' => 'J411',  'amount' => 270.00],  // History B Schools History Project
            ['code' => 'J282',  'amount' => 350.00],  // Latin
            ['code' => 'J560',  'amount' => 220.00],  // Mathematics
            ['code' => 'J249F', 'amount' => 220.00],  // Physics A Gateway Science
            ['code' => 'J259F', 'amount' => 220.00],  // Physics B Twenty First Century Science
            ['code' => 'J203',  'amount' => 220.00],  // Psychology
            ['code' => 'J625',  'amount' => 270.00],  // Religious Studies
        ];

        $updated  = [];
        $notFound = [];

        foreach ($gcse as $row) {
            $affected = OfferedSubject::whereRaw('LOWER(examboard) = ?', ['cambridge ocr'])
                ->whereRaw('LOWER(qualification) LIKE ?', ['%gcse%'])
                ->where('code', $row['code'])
                ->update(['amount' => $row['amount']]);

            if ($affected > 0) {
                $updated[] = "GCSE(9-1) {$row['code']} → £{$row['amount']} ({$affected} row" . ($affected > 1 ? 's' : '') . ')';
            } else {
                $notFound[] = "GCSE(9-1) {$row['code']}";
            }
        }

        $updatedHtml  = $updated  ? implode('', array_map(fn($l) => "<li style='color:#155724;'>✅ $l</li>", $updated))  : '<li>None</li>';
        $notFoundHtml = $notFound ? implode('', array_map(fn($l) => "<li style='color:#721c24;'>❌ $l</li>", $notFound)) : '<li>None</li>';

        return response("
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>Cambridge OCR GCSE Amount Fix</title>
            <style>
                body { font-family: sans-serif; padding: 32px; background: #f5f7fa; }
                .card { background: #fff; border-radius: 8px; padding: 28px;
                        box-shadow: 0 2px 10px rgba(0,0,0,.08); max-width: 700px; }
                h2 { color: #1e2a3a; margin-top: 0; }
                h4 { margin-bottom: 6px; }
                ul { margin-top: 4px; padding-left: 20px; line-height: 1.8; }
            </style>
        </head>
        <body>
            <div class='card'>
                <h2>Cambridge OCR GCSE (9-1) Amount Fix — Results</h2>
                <h4>Updated (" . count($updated) . ")</h4>
                <ul>$updatedHtml</ul>
                <h4 style='margin-top:20px;'>Not Found (" . count($notFound) . ")</h4>
                <ul>$notFoundHtml</ul>
            </div>
        </body>
        </html>
        ", 200)->header('Content-Type', 'text/html');
    }

    /**
     * One-off: set correct amounts on Cambridge OCR L3 CERTIFICATE offered subjects.
     *
     * GET /fix-ocr-l3-amounts
     */
    public function fixOcrL3Amounts()
    {
        $l3 = [
            ['code' => 'H868', 'amount' => 370.00],  // Core Maths A MEI
            ['code' => 'H869', 'amount' => 370.00],  // Core Maths B MEI
        ];

        $updated  = [];
        $notFound = [];

        foreach ($l3 as $row) {
            $affected = OfferedSubject::whereRaw('LOWER(examboard) = ?', ['cambridge ocr'])
                ->whereRaw('LOWER(qualification) LIKE ?', ['%l3%'])
                ->where('code', $row['code'])
                ->update(['amount' => $row['amount']]);

            if ($affected > 0) {
                $updated[] = "L3 CERT {$row['code']} → £{$row['amount']} ({$affected} row" . ($affected > 1 ? 's' : '') . ')';
            } else {
                $notFound[] = "L3 CERT {$row['code']}";
            }
        }

        $updatedHtml  = $updated  ? implode('', array_map(fn($l) => "<li style='color:#155724;'>✅ $l</li>", $updated))  : '<li>None</li>';
        $notFoundHtml = $notFound ? implode('', array_map(fn($l) => "<li style='color:#721c24;'>❌ $l</li>", $notFound)) : '<li>None</li>';

        return response("
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>Cambridge OCR L3 Certificate Amount Fix</title>
            <style>
                body { font-family: sans-serif; padding: 32px; background: #f5f7fa; }
                .card { background: #fff; border-radius: 8px; padding: 28px;
                        box-shadow: 0 2px 10px rgba(0,0,0,.08); max-width: 700px; }
                h2 { color: #1e2a3a; margin-top: 0; }
                h4 { margin-bottom: 6px; }
                ul { margin-top: 4px; padding-left: 20px; line-height: 1.8; }
            </style>
        </head>
        <body>
            <div class='card'>
                <h2>Cambridge OCR L3 Certificate Amount Fix — Results</h2>
                <h4>Updated (" . count($updated) . ")</h4>
                <ul>$updatedHtml</ul>
                <h4 style='margin-top:20px;'>Not Found (" . count($notFound) . ")</h4>
                <ul>$notFoundHtml</ul>
            </div>
        </body>
        </html>
        ", 200)->header('Content-Type', 'text/html');
    }

    /**
     * One-off: set correct amounts on Cambridge OCR GCE offered subjects.
     *
     * Matches rows by examboard = 'Cambridge OCR', qualification GCE, and subject code,
     * then updates the amount to the value in the fee table.
     *
     * GET /fix-ocr-gce-amounts
     */
    public function fixOcrGceAmounts()
    {
        $gce = [
            ['code' => 'H407', 'amount' => 370.00],  // Ancient History optional
            ['code' => 'H020', 'amount' => 370.00],  // Biology (A) AS
            ['code' => 'H022', 'amount' => 370.00],  // Biology (B) Advancing Biology AS
            ['code' => 'H420', 'amount' => 370.00],  // Biology A
            ['code' => 'H422', 'amount' => 370.00],  // Biology B Advancing Biology
            ['code' => 'H431', 'amount' => 370.00],  // Business
            ['code' => 'H032', 'amount' => 370.00],  // Chemistry (A) AS
            ['code' => 'H033', 'amount' => 370.00],  // Chemistry (B) Salters AS
            ['code' => 'H432', 'amount' => 370.00],  // Chemistry A
            ['code' => 'H433', 'amount' => 370.00],  // Chemistry B Salters
            ['code' => 'H408', 'amount' => 370.00],  // Classical Civilisation
            ['code' => 'H444', 'amount' => 370.00],  // Classical Greek
            ['code' => 'H446', 'amount' => 420.00],  // Computer Science
            ['code' => 'H460', 'amount' => 370.00],  // Economics
            ['code' => 'H470', 'amount' => 420.00],  // English Language
            ['code' => 'H074', 'amount' => 300.00],  // English Language and Literature (EMC) AS
            ['code' => 'H474', 'amount' => 420.00],  // English Language and Literature EMC
            ['code' => 'H472', 'amount' => 420.00],  // English Literature
            ['code' => 'Y410', 'amount' => 420.00],  // Further Mathematics
            ['code' => 'Y101', 'amount' => 420.00],  // History
            ['code' => 'H443', 'amount' => 370.00],  // Latin
            ['code' => 'H418', 'amount' => 370.00],  // Law
            ['code' => 'H240', 'amount' => 370.00],  // Mathematics A
            ['code' => 'H640', 'amount' => 370.00],  // Mathematics B MEI
            ['code' => 'H630', 'amount' => 370.00],  // Mathematics B-MEI AS
            ['code' => 'H230', 'amount' => 370.00],  // Mathematics-A AS
            ['code' => 'H556', 'amount' => 370.00],  // Physics A
            ['code' => 'H557', 'amount' => 370.00],  // Physics B Advancing Physics
            ['code' => 'H156', 'amount' => 370.00],  // Physics-A AS
            ['code' => 'H157', 'amount' => 370.00],  // Physics-B Advancing Physics AS
            ['code' => 'H567', 'amount' => 370.00],  // Psychology
            ['code' => 'H573', 'amount' => 370.00],  // Religious Studies
            ['code' => 'H580', 'amount' => 370.00],  // Sociology
        ];

        $updated  = [];
        $notFound = [];

        foreach ($gce as $row) {
            $affected = OfferedSubject::whereRaw('LOWER(examboard) = ?', ['cambridge ocr'])
                ->whereRaw('LOWER(qualification) LIKE ?', ['%gce%'])
                ->where('code', $row['code'])
                ->update(['amount' => $row['amount']]);

            if ($affected > 0) {
                $updated[] = "GCE {$row['code']} → £{$row['amount']} ({$affected} row" . ($affected > 1 ? 's' : '') . ')';
            } else {
                $notFound[] = "GCE {$row['code']}";
            }
        }

        $updatedHtml  = $updated  ? implode('', array_map(fn($l) => "<li style='color:#155724;'>✅ $l</li>", $updated))  : '<li>None</li>';
        $notFoundHtml = $notFound ? implode('', array_map(fn($l) => "<li style='color:#721c24;'>❌ $l</li>", $notFound)) : '<li>None</li>';

        return response("
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>Cambridge OCR GCE Amount Fix</title>
            <style>
                body { font-family: sans-serif; padding: 32px; background: #f5f7fa; }
                .card { background: #fff; border-radius: 8px; padding: 28px;
                        box-shadow: 0 2px 10px rgba(0,0,0,.08); max-width: 700px; }
                h2 { color: #1e2a3a; margin-top: 0; }
                h4 { margin-bottom: 6px; }
                ul { margin-top: 4px; padding-left: 20px; line-height: 1.8; }
            </style>
        </head>
        <body>
            <div class='card'>
                <h2>Cambridge OCR GCE Amount Fix — Results</h2>
                <h4>Updated (" . count($updated) . ")</h4>
                <ul>$updatedHtml</ul>
                <h4 style='margin-top:20px;'>Not Found (" . count($notFound) . ")</h4>
                <ul>$notFoundHtml</ul>
            </div>
        </body>
        </html>
        ", 200)->header('Content-Type', 'text/html');
    }

    /**
     * One-off: set correct amounts on AQA GCSE offered subjects.
     *
     * Matches rows by examboard = 'AQA', qualification GCSE, and subject code,
     * then updates the amount to the value in the fee table.
     *
     * GET /fix-aqa-gcse-amounts
     */
    public function fixAqaGcseAmounts()
    {
        $gcse = [
            ['code' => '8638F', 'amount' => 350.00],  // Bengali Foundation tier
            ['code' => '8638H', 'amount' => 350.00],  // Bengali Higher tier
            ['code' => '8461F', 'amount' => 220.00],  // Biology Foundation tier
            ['code' => '8461H', 'amount' => 220.00],  // Biology Higher tier
            ['code' => '8132',  'amount' => 220.00],  // Business
            ['code' => '8462F', 'amount' => 220.00],  // Chemistry Foundation tier
            ['code' => '8462H', 'amount' => 220.00],  // Chemistry Higher tier
            ['code' => '8673F', 'amount' => 350.00],  // Chinese (Spoken Mandarin) Foundation tier
            ['code' => '8673H', 'amount' => 350.00],  // Chinese (Spoken Mandarin) Higher tier
            ['code' => '8100',  'amount' => 220.00],  // Citizenship Studies
            ['code' => '8465F', 'amount' => 420.00],  // Combined Science: Synergy Foundation tier
            ['code' => '8465H', 'amount' => 420.00],  // Combined Science: Synergy Higher tier
            ['code' => '8464F', 'amount' => 420.00],  // Combined Science: Trilogy Foundation tier
            ['code' => '8464H', 'amount' => 420.00],  // Combined Science: Trilogy Higher tier
            ['code' => '8525',  'amount' => 220.00],  // Computer Science
            ['code' => '8136',  'amount' => 220.00],  // Economics
            ['code' => '8700',  'amount' => 220.00],  // English Language (both sessions)
            ['code' => '8702',  'amount' => 220.00],  // English Literature
            ['code' => '8652F', 'amount' => 350.00],  // French Foundation tier
            ['code' => '8652H', 'amount' => 350.00],  // French Higher tier
            ['code' => '8662F', 'amount' => 350.00],  // German Foundation tier
            ['code' => '8662H', 'amount' => 350.00],  // German Higher tier
            ['code' => '8145',  'amount' => 270.00],  // History
            ['code' => '8633F', 'amount' => 350.00],  // Italian Foundation tier
            ['code' => '8633H', 'amount' => 350.00],  // Italian Higher tier
            ['code' => '8300F', 'amount' => 220.00],  // Mathematics Foundation tier (both sessions)
            ['code' => '8300H', 'amount' => 220.00],  // Mathematics Higher tier (both sessions)
            ['code' => '8572',  'amount' => 220.00],  // Media Studies
            ['code' => '8678F', 'amount' => 220.00],  // Modern Hebrew Foundation tier
            ['code' => '8678H', 'amount' => 350.00],  // Modern Hebrew Higher tier
            ['code' => '8683F', 'amount' => 350.00],  // Panjabi Foundation tier
            ['code' => '8683H', 'amount' => 350.00],  // Panjabi Higher tier
            ['code' => '8463F', 'amount' => 220.00],  // Physics Foundation tier
            ['code' => '8463H', 'amount' => 220.00],  // Physics Higher tier
            ['code' => '8688F', 'amount' => 350.00],  // Polish Foundation tier
            ['code' => '8688H', 'amount' => 350.00],  // Polish Higher tier
            ['code' => '8182',  'amount' => 350.00],  // Psychology
            ['code' => '8062',  'amount' => 280.00],  // Religious Studies A
            ['code' => '8063',  'amount' => 280.00],  // Religious Studies B
            ['code' => '8192',  'amount' => 220.00],  // Sociology
            ['code' => '8692F', 'amount' => 350.00],  // Spanish Foundation tier
            ['code' => '8692H', 'amount' => 350.00],  // Spanish Higher tier
            ['code' => '8382F', 'amount' => 350.00],  // Statistics Foundation tier
            ['code' => '8382H', 'amount' => 220.00],  // Statistics Higher tier
            ['code' => '8648F', 'amount' => 350.00],  // Urdu Foundation tier
            ['code' => '8648H', 'amount' => 350.00],  // Urdu Higher tier
        ];

        $updated  = [];
        $notFound = [];

        foreach ($gcse as $row) {
            $affected = OfferedSubject::whereRaw('LOWER(examboard) = ?', ['aqa'])
                ->whereRaw('LOWER(qualification) LIKE ?', ['%gcse%'])
                ->where('code', $row['code'])
                ->update(['amount' => $row['amount']]);

            if ($affected > 0) {
                $updated[] = "GCSE {$row['code']} → £{$row['amount']} ({$affected} row" . ($affected > 1 ? 's' : '') . ')';
            } else {
                $notFound[] = "GCSE {$row['code']}";
            }
        }

        $updatedHtml  = $updated  ? implode('', array_map(fn($l) => "<li style='color:#155724;'>✅ $l</li>", $updated))  : '<li>None</li>';
        $notFoundHtml = $notFound ? implode('', array_map(fn($l) => "<li style='color:#721c24;'>❌ $l</li>", $notFound)) : '<li>None</li>';

        return response("
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>AQA GCSE Amount Fix</title>
            <style>
                body { font-family: sans-serif; padding: 32px; background: #f5f7fa; }
                .card { background: #fff; border-radius: 8px; padding: 28px;
                        box-shadow: 0 2px 10px rgba(0,0,0,.08); max-width: 700px; }
                h2 { color: #1e2a3a; margin-top: 0; }
                h4 { margin-bottom: 6px; }
                ul { margin-top: 4px; padding-left: 20px; line-height: 1.8; }
            </style>
        </head>
        <body>
            <div class='card'>
                <h2>AQA GCSE Amount Fix — Results</h2>
                <h4>Updated (" . count($updated) . ")</h4>
                <ul>$updatedHtml</ul>
                <h4 style='margin-top:20px;'>Not Found (" . count($notFound) . ")</h4>
                <ul>$notFoundHtml</ul>
            </div>
        </body>
        </html>
        ", 200)->header('Content-Type', 'text/html');
    }

    /**
     * One-off cleanup of the `subjects` table.
     *
     * Removes the subjects we do not offer:
     *  - Art in AQA A-Level only.
     *  - Geography from all exam boards.
     *  - Film Studies from all exam boards.
     *  - Music from all exam boards (Music Technology is kept).
     *
     * Returns a JSON summary of how many rows were deleted per rule.
     */
    public function cleanSubjects()
    {
        // ── subjects table ───────────────────────────────────────────────────

        // 1. Art subject in AQA A-Level (we do not offer Art)
        $art = Subjects::whereRaw('LOWER(examBoard) = ?', ['aqa'])
            ->whereRaw('LOWER(courseType) = ?', ['a-level'])
            ->where('subjectName', 'like', '%art%')
            ->delete();

        // 2. Geography from all exam boards
        $geography = Subjects::where('subjectName', 'like', '%geograph%')->delete();

        // 3. Film Studies from all exam boards
        $film = Subjects::where('subjectName', 'like', '%film%')->delete();

        // 4. Music from all exam boards (Music Technology is kept)
        $music = Subjects::where('subjectName', 'like', '%music%')->delete();

        // ── offered_subjects table (same rules, column = description) ────────

        // 1. Art in AQA A-Level
        $offeredArt = OfferedSubject::whereRaw('LOWER(examboard) = ?', ['aqa'])
            ->whereRaw('LOWER(qualification) LIKE ?', ['%a-level%'])
            ->where('description', 'like', '%art%')
            ->delete();

        // 2. Geography from all boards
        $offeredGeography = OfferedSubject::where('description', 'like', '%geograph%')->delete();

        // 3. Film Studies from all boards
        $offeredFilm = OfferedSubject::where('description', 'like', '%film%')->delete();

        // 4. Music from all boards
        $offeredMusic = OfferedSubject::where('description', 'like', '%music%')->delete();

        return response()->json([
            'success' => true,
            'deleted' => [
                'subjects_table' => [
                    'aqa_a_level_art' => $art,
                    'geography'       => $geography,
                    'film_studies'    => $film,
                    'music'           => $music,
                    'subtotal'        => $art + $geography + $film + $music,
                ],
                'offered_subjects_table' => [
                    'aqa_a_level_art' => $offeredArt,
                    'geography'       => $offeredGeography,
                    'film_studies'    => $offeredFilm,
                    'music'           => $offeredMusic,
                    'subtotal'        => $offeredArt + $offeredGeography + $offeredFilm + $offeredMusic,
                ],
                'total' => $art + $geography + $film + $music
                         + $offeredArt + $offeredGeography + $offeredFilm + $offeredMusic,
            ],
        ]);
    }

    /**
     * Run the tier / nea_type / NEA-support migrations on live.
     *
     * GET /run-tier-nea-migrations
     */
    public function runTierNeaMigrations()
    {
        $migrations = [
            'database/migrations/2026_12_15_000001_add_tier_neatype_to_offered_subjects_table.php',
            'database/migrations/2026_12_15_000002_add_neatype_to_student_requests_table.php',
            'database/migrations/2026_12_15_000003_add_nea_support_addons_to_student_requests_table.php',
        ];

        $results = [];

        foreach ($migrations as $path) {
            try {
                \Artisan::call('migrate', [
                    '--path'  => $path,
                    '--force' => true,
                ]);
                $output = \Artisan::output();
                $results[] = [
                    'migration' => basename($path),
                    'status'    => 'success',
                    'output'    => trim($output),
                ];
            } catch (\Throwable $e) {
                $results[] = [
                    'migration' => basename($path),
                    'status'    => 'error',
                    'output'    => $e->getMessage(),
                ];
            }
        }

        $rows = '';
        foreach ($results as $r) {
            $colour = $r['status'] === 'success' ? '#155724' : '#721c24';
            $bg     = $r['status'] === 'success' ? '#d4edda' : '#f8d7da';
            $icon   = $r['status'] === 'success' ? '✅' : '❌';
            $rows  .= "
                <tr>
                    <td style='padding:10px 14px;border-bottom:1px solid #dee2e6;font-weight:600;'>{$icon} {$r['migration']}</td>
                    <td style='padding:10px 14px;border-bottom:1px solid #dee2e6;background:{$bg};color:{$colour};font-weight:700;'>{$r['status']}</td>
                    <td style='padding:10px 14px;border-bottom:1px solid #dee2e6;font-size:12px;color:#555;'>" . nl2br(htmlspecialchars($r['output'])) . "</td>
                </tr>";
        }

        return response("
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>Tier / NEA Migrations</title>
            <style>
                body { font-family: sans-serif; padding: 32px; background: #f5f7fa; }
                .card { background: #fff; border-radius: 8px; padding: 28px;
                        box-shadow: 0 2px 10px rgba(0,0,0,.08); max-width: 860px; }
                h2 { color: #1e2a3a; margin-top: 0; }
                table { width: 100%; border-collapse: collapse; margin-top: 16px; }
                th { background: #1e2a3a; color: #fff; padding: 10px 14px; text-align: left; font-size: 13px; }
            </style>
        </head>
        <body>
            <div class='card'>
                <h2>Tier / NEA Migrations — Results</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Migration</th>
                            <th>Status</th>
                            <th>Output</th>
                        </tr>
                    </thead>
                    <tbody>
                        {$rows}
                    </tbody>
                </table>
            </div>
        </body>
        </html>
        ", 200)->header('Content-Type', 'text/html');
    }


}
