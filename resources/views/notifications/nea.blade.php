@extends('layouts.app')

@section('content')

<style>
    .nea-page { max-width: 1080px; margin: 0 auto; }

    /* Hero */
    .nea-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #1976D2 0%, #0f4c81 100%);
        border-radius: 14px;
        padding: 16px 20px;
        color: #fff;
        box-shadow: 0 10px 24px rgba(25, 118, 210, .22);
    }
    .nea-hero::after {
        content: "";
        position: absolute;
        right: -50px;
        top: -60px;
        width: 180px;
        height: 180px;
        background: radial-gradient(circle, rgba(255,255,255,.16), transparent 70%);
        border-radius: 50%;
    }
    .nea-hero-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        background: rgba(255,255,255,.16);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }
    .nea-hero h1 {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: .2px;
    }
    .nea-hero p {
        margin: 3px 0 0;
        font-size: 11px;
        color: rgba(255,255,255,.82);
    }
    .nea-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: rgba(255,255,255,.14);
        border: 1px solid rgba(255,255,255,.22);
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    /* Stat cards */
    .nea-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 12px;
        margin: 12px 0;
    }
    .nea-stat {
        background: #fff;
        border: 1px solid #eceef3;
        border-radius: 12px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 11px;
        box-shadow: 0 4px 12px rgba(18, 38, 63, .05);
        transition: transform .2s ease, box-shadow .2s ease;
    }
    .nea-stat:hover { transform: translateY(-2px); box-shadow: 0 9px 20px rgba(18, 38, 63, .10); }
    .nea-stat .ico {
        width: 34px; height: 34px; border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; flex-shrink: 0;
    }
    .nea-stat .val { font-size: 18px; font-weight: 800; color: #1f2437; line-height: 1; }
    .nea-stat .lbl { font-size: 10.5px; color: #8a90a2; margin-top: 2px; font-weight: 600; text-transform: uppercase; letter-spacing: .4px; }

    /* Card shell */
    .nea-card {
        background: #fff;
        border: 1px solid #eceef3;
        border-radius: 13px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(18, 38, 63, .06);
    }
    .nea-card-head {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f2f6;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }
    .nea-card-head h6 { margin: 0; font-weight: 700; font-size: 13px; color: #1f2437; }

    /* Table */
    .nea-table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 12px; table-layout: fixed; }
    .nea-table thead th {
        background: #f7f9fc;
        color: #6b7180;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .5px;
        font-weight: 700;
        text-align: left;
        padding: 8px 12px;
        border-bottom: 1px solid #eceef3;
        white-space: nowrap;
    }
    .nea-table tbody td { padding: 9px 12px; border-bottom: 1px solid #f2f3f7; vertical-align: middle; }
    .nea-table tbody tr { transition: background .18s ease; }
    .nea-table tbody tr:hover { background: #f9fbff; }
    .nea-table tbody tr:last-child td { border-bottom: 0; }

    .cand { display: flex; align-items: center; gap: 10px; }
    .avatar {
        width: 30px; height: 30px; border-radius: 50%;
        background: linear-gradient(135deg, #1976D2, #46a6f0);
        color: #fff; font-weight: 700; font-size: 11px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0; text-transform: uppercase;
    }
    .cand-name { font-weight: 700; color: #1f2437; font-size: 12.5px; }
    .cand-sub { font-size: 10.5px; color: #9298a8; margin-top: 1px; }

    .subj-pill {
        display: block;
        background: #eef4fe;
        border-left: 3px solid #1976D2;
        border-radius: 7px;
        padding: 5px 9px;
        margin-bottom: 5px;
    }
    .subj-pill:last-child { margin-bottom: 0; }
    .subj-pill .s-board { font-weight: 700; color: #1976D2; font-size: 11px; }
    .subj-pill .s-fee { font-size: 10px; color: #5a6172; margin-left: 5px; }

    .date-main { color: #3d4352; font-weight: 600; font-size: 11.5px; }
    .date-sub { color: #a2a8b8; font-size: 10px; }

    .btn-view {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 4px 11px;
        background: linear-gradient(135deg, #1976D2, #1565c0);
        color: #fff; border-radius: 7px; font-size: 11px; font-weight: 600;
        text-decoration: none; white-space: nowrap;
        box-shadow: 0 3px 8px rgba(25, 118, 210, .26);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .btn-view:hover { transform: translateY(-1px); box-shadow: 0 6px 13px rgba(25, 118, 210, .34); color: #fff; }

    .empty-state { padding: 40px 20px; text-align: center; }
    .empty-state .ico-wrap {
        width: 60px; height: 60px; margin: 0 auto 12px;
        border-radius: 50%; background: #eafaf0; color: #28a745;
        display: flex; align-items: center; justify-content: center; font-size: 26px;
    }
</style>

<div class="container-fluid nea-page">

    {{-- Hero --}}
    <div class="nea-hero d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="nea-hero-icon"><i class="fas fa-flask"></i></div>
            <div>
                <h1>
                    NEA Support Requests
                    @if($neaRequests->count() > 0)
                        <span style="background:#ff5252;border-radius:999px;padding:2px 9px;font-size:11px;font-weight:800;vertical-align:middle;margin-left:5px;">
                            {{ $neaRequests->count() }} pending
                        </span>
                    @endif
                </h1>
                <p>Candidates who selected a paid NEA option</p>
            </div>
        </div>
        <span class="nea-chip"><i class="fas fa-calendar-alt"></i> Session: {{ $currentSession }}</span>
    </div>

    {{-- Stat cards --}}
    @php
        $totalSubjects = $neaRequests->sum(function ($r) {
            return collect((array) ($r->nea ?? []))
                ->filter(fn($choice) => in_array($choice, ["Frobel's NEA", 'Buy Practical'], true))
                ->count()
                + collect((array) ($r->practical_endorsement_addons ?? []))
                    ->filter(fn($addon) => is_array($addon) && ($addon['nea_choice'] ?? '') === 'frobel_nea')
                    ->count();
        });
    @endphp
    <div class="nea-stats">
        <div class="nea-stat">
            <div class="ico" style="background:#fdece1;color:#F87A14;"><i class="fas fa-hourglass-half"></i></div>
            <div>
                <div class="val">{{ $neaRequests->count() }}</div>
                <div class="lbl">Pending Requests</div>
            </div>
        </div>
        <div class="nea-stat">
            <div class="ico" style="background:#eef4fe;color:#1976D2;"><i class="fas fa-book-open"></i></div>
            <div>
                <div class="val">{{ $totalSubjects }}</div>
                <div class="lbl">NEA Subjects</div>
            </div>
        </div>
        <div class="nea-stat">
            <div class="ico" style="background:#eafaf0;color:#28a745;"><i class="fas fa-circle-check"></i></div>
            <div>
                <div class="val">{{ $neaRequests->count() === 0 ? 'All clear' : 'Awaiting' }}</div>
                <div class="lbl">Status</div>
            </div>
        </div>
    </div>

    {{-- List --}}
    <div class="nea-card">
        <div class="nea-card-head">
            <h6><i class="fas fa-list-ul me-2" style="color:#1976D2;"></i>Pending Approvals</h6>
            <span style="color:#9aa0b0;font-size:11.5px;"><i class="fas fa-sync-alt me-1"></i>Updates on page refresh</span>
        </div>

        @if($neaRequests->count() === 0)
            <div class="empty-state">
                <div class="ico-wrap"><i class="fas fa-check-circle"></i></div>
                <strong style="font-size:16px;color:#2a3040;">No pending NEA support requests</strong>
                <p style="margin:8px 0 0;font-size:13px;color:#8a90a2;">All clear for session {{ $currentSession }}</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="nea-table">
                    <colgroup>
                        <col style="width:21%;">
                        <col style="width:24%;">
                        <col style="width:33%;">
                        <col style="width:11%;">
                        <col style="width:11%;">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>Candidate</th>
                            <th>Email</th>
                            <th>NEA Subjects</th>
                            <th>Submitted</th>
                            <th style="text-align:center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($neaRequests as $req)
                            @php
                                $neaSubjects = collect((array) ($req->nea ?? []))
                                    ->filter(fn($choice) => in_array($choice, ["Frobel's NEA", 'Buy Practical'], true))
                                    ->map(function ($choice, $index) use ($req) {
                                        return [
                                            'board' => $req->exam_board[$index] ?? '',
                                            'qualification' => $req->course_type[$index] ?? '',
                                            'subject' => $req->subject_name[$index] ?? '',
                                            'choice' => $choice,
                                        ];
                                    });

                                // Preserve visibility of historical requests created before Practical
                                // was merged into the main NEA selection.
                                if ($neaSubjects->isEmpty()) {
                                    $neaSubjects = collect((array) ($req->practical_endorsement_addons ?? []))
                                        ->filter(fn($addon) => is_array($addon) && ($addon['nea_choice'] ?? '') === 'frobel_nea')
                                        ->map(fn($addon) => [
                                            'board' => $addon['exam_board'] ?? '',
                                            'qualification' => $addon['qualification_group'] ?? '',
                                            'subject' => $addon['subject_name'] ?? '',
                                            'choice' => "Frobel's NEA",
                                        ]);
                                }
                                $initials = strtoupper(substr($req->first_name ?? '', 0, 1) . substr($req->surname ?? '', 0, 1));
                            @endphp
                            <tr>
                                <td>
                                    <div class="cand">
                                        <div class="avatar">{{ $initials ?: '?' }}</div>
                                        <div style="min-width:0;">
                                            <div class="cand-name">{{ $req->first_name }} {{ $req->surname }}</div>
                                            @if($req->uci_number)
                                                <div class="cand-sub">UCI: {{ $req->uci_number }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td style="word-break:break-word;">
                                    <a href="mailto:{{ $req->email }}" style="color:#1976D2;text-decoration:none;font-weight:600;">
                                        {{ $req->email }}
                                    </a>
                                </td>
                                <td>
                                    @foreach($neaSubjects as $subject)
                                        <div class="subj-pill">
                                            <span class="s-board">
                                                {{ $subject['board'] }} {{ $subject['qualification'] }} — {{ $subject['subject'] }}
                                                ({{ $subject['choice'] === 'Buy Practical' ? 'Practical Endorsement' : "Frobel's NEA support" }})
                                            </span>
                                        </div>
                                    @endforeach
                                </td>
                                <td style="white-space:nowrap;">
                                    <div class="date-main">{{ \Carbon\Carbon::parse($req->created_at)->format('d M Y') }}</div>
                                    <div class="date-sub">{{ \Carbon\Carbon::parse($req->created_at)->format('H:i') }}</div>
                                </td>
                                <td style="text-align:center;">
                                    <a href="{{ url('view-request-studentReq/' . $req->id) }}" class="btn-view">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <p style="margin-top:12px;color:#8a90a2;font-size:10.5px;text-align:center;">
        <i class="fas fa-info-circle" style="color:#1976D2;margin-right:4px;"></i>
        Only unapproved requests with a paid NEA service selection are shown here. Once approved, they are removed from this list.
    </p>

</div>
@endsection
