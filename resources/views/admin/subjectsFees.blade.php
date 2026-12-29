@extends('layouts.app')

@section('content')
{{-- Server data for the dependent filter dropdowns --}}
<script>
    const boardQualMap = @json($boardQualMap);
    const csrfToken    = "{{ csrf_token() }}";
    const baseUrl      = "{{ url('admin/offered-subjects') }}";
    const filterBoard  = "{{ $selectedBoard }}";
    const filterQual   = "{{ $selectedQual }}";
</script>

<style>
    /* ── Hero ─────────────────────────────────────────────── */
    .sf-hero {
        background: linear-gradient(135deg, #F87A14 0%, #d95f04 100%);
        border-radius: 10px 10px 0 0; border-bottom: 4px solid #1976D2;
        padding: 14px 20px; display: flex; align-items: center; justify-content: space-between;
        color: #fff; box-shadow: 0 6px 18px rgba(248,122,20,.18);
    }
    .sf-hero h3 { margin: 0; color: #fff; font-weight: 700; font-size: 17px; }
    .sf-hero p  { margin: 3px 0 0; font-size: 11px; color: rgba(255,255,255,.9); }

    /* ── Modal overlay ────────────────────────────────────── */
    .os-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.45); z-index: 2000; align-items: center; justify-content: center; }
    .os-overlay.active { display: flex; }
    .os-modal { background: #fff; border-radius: 10px; width: 100%; max-width: 660px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); overflow: hidden; animation: osSlideIn .22s ease; }
    @keyframes osSlideIn { from { transform: translateY(-24px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    .os-modal-header { background: #F87A14; border-bottom: 3px solid #1976D2; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; }
    .os-modal-header h5 { margin: 0; color: #fff; font-weight: 700; font-size: 15px; }
    .os-modal-header .os-close { background: none; border: none; color: #fff; font-size: 20px; cursor: pointer; line-height: 1; }
    .os-modal-body { padding: 22px 24px; }

    .os-form-row { margin-bottom: 14px; }
    .os-form-row label { display: block; font-weight: 600; font-size: 13px; color: #2c3e50; margin-bottom: 4px; }
    .os-form-row label .os-req { color: #e74c3c; margin-left: 2px; }
    .os-form-row input, .os-form-row select { width: 100%; padding: 7px 11px; border: 1px solid #ced4da; border-radius: 6px; font-size: 13px; background: #f8f9fa; transition: border-color .2s; box-sizing: border-box; }
    .os-form-row input:focus, .os-form-row select:focus { outline: none; border-color: #1976D2; background: #fff; }
    .os-form-row .os-error { color: #dc3545; font-size: 12px; margin-top: 3px; display: none; }
    .os-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0 16px; }

    .os-modal-footer { padding: 12px 24px; background: #f8f9fa; border-top: 1px solid #e9ecef; display: flex; justify-content: flex-end; gap: 10px; }

    .btn-os-primary { padding: 7px 20px; background: #1976D2; color: #fff; border: none; border-radius: 6px; font-weight: 600; font-size: 13px; cursor: pointer; transition: background .2s; }
    .btn-os-primary:hover { background: #1565C0; }
    .btn-os-primary:disabled { background: #90CAF9; cursor: not-allowed; }
    .btn-os-cancel { padding: 7px 18px; background: #fff; color: #555; border: 1px solid #ced4da; border-radius: 6px; font-size: 13px; cursor: pointer; }
    .btn-os-cancel:hover { background: #f1f1f1; }
    .btn-os-danger { padding: 7px 20px; background: #dc3545; color: #fff; border: none; border-radius: 6px; font-weight: 600; font-size: 13px; cursor: pointer; }
    .btn-os-danger:hover { background: #c82333; }

    /* ── Toast ────────────────────────────────────────────── */
    #os-toast { display: none; position: fixed; bottom: 28px; right: 28px; padding: 10px 20px; border-radius: 7px; font-size: 14px; color: #fff; z-index: 9999; box-shadow: 0 4px 14px rgba(0,0,0,0.18); animation: osToastIn .25s ease; }
    @keyframes osToastIn { from { transform: translateY(14px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

    /* ── Subjects table ───────────────────────────────────── */
    .os-table-wrap { width:100%; overflow-x:auto; -webkit-overflow-scrolling:touch; }
    .os-table { width:100% !important; min-width:1120px; font-size:.9rem !important; border-collapse:collapse !important; table-layout:auto !important; border:0 !important; color:#444; background:#fff; }
    .os-table thead { background:#F87A14 !important; color:#fff !important; }
    .os-table thead tr, .os-table thead th { background:#F87A14 !important; color:#fff !important; }
    .os-table thead th { padding:10px 15px !important; font-size:.9rem !important; font-weight:600 !important; text-align:left !important; text-transform:none !important; letter-spacing:normal !important; border:0 !important; border-bottom:4px solid #1976D2 !important; white-space:nowrap; }
    .os-table tbody tr { transition:background-color .2s ease; }
    .os-table tbody tr:hover { background:#fff7f0 !important; }
    .os-table tbody td { padding:10px 15px !important; vertical-align:middle !important; font-size:.85rem !important; text-align:left !important; border:0 !important; border-bottom:1px solid #dee2e6 !important; line-height:1.45; }
    .os-table .amount-input { width:90px !important; padding:5px 8px !important; border:1px solid #ced4da !important; border-radius:5px !important; background:#fff !important; color:#444 !important; font:400 13px 'Nunito',sans-serif !important; text-align:right; }
    .os-table .amount-input:focus { outline:none; border-color:#F87A14 !important; box-shadow:0 0 0 2px rgba(248,122,20,.12); }
    .os-table .save-amount-btn { min-width:64px; min-height:30px; padding:5px 9px !important; display:inline-flex; align-items:center; justify-content:center; gap:5px; background:#28a745 !important; font-size:12px; font-weight:600; white-space:nowrap; color:#fff !important; border:0; border-radius:5px !important; }
    .os-table .save-amount-btn:hover { background:#218838 !important; }
    .os-table .btn-edit, .os-table .btn-del { width:auto; min-width:30px; min-height:30px; padding:5px 9px !important; display:inline-flex; align-items:center; justify-content:center; border-radius:5px !important; font-size:12px !important; border:0; cursor:pointer; }
    .os-table .btn-edit { background:#28a745 !important; color:#fff !important; }
    .os-table .btn-edit:hover { background:#218838 !important; }
    .os-table .btn-del { background:#dc3545 !important; color:#fff !important; }
    .os-table .btn-del:hover { background:#c82333 !important; }

    /* ── Inline Tier / NEA controls (edit straight from the row) ── */
    .os-table .flag-select { font:600 12px 'Nunito',sans-serif !important; padding:6px 26px 6px 10px !important; border:1px solid #d7dce3 !important; border-radius:7px !important; background-color:#fff !important; background-image:url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath fill='none' stroke='%236b7180' stroke-width='1.6' stroke-linecap='round' d='M1 1l4 4 4-4'/%3E%3C/svg%3E") !important; background-repeat:no-repeat !important; background-position:right 9px center !important; background-size:10px 6px !important; color:#37474f !important; cursor:pointer; outline:none; -webkit-appearance:none !important; appearance:none !important; transition:border-color .18s, box-shadow .18s, background-color .18s; }
    .os-table .flag-select:hover { border-color:#F87A14 !important; }
    .os-table .flag-select:focus { border-color:#F87A14 !important; box-shadow:0 0 0 2px rgba(248,122,20,.12); }
    .os-table .flag-select[data-field="has_tier"] { min-width:78px; }
    .os-table .flag-select[data-field="nea_type"] { min-width:126px; }
    .os-table .flag-select.saving { opacity:.55; }
    .os-table .flag-select.saved { border-color:#28a745 !important; background-color:#f2fbf5 !important; }
    .os-table .flag-select:disabled { background-color:#f1f3f5 !important; color:#8992a3 !important; border-color:#e4e8ee !important; cursor:not-allowed; }

    /* ── Mock fee table (reused partial classes) ──────────── */
    .fee-table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 12px; }
    .fee-table thead th { background: #f7f9fc; color: #6b7180; font-size: 10px; text-transform: uppercase; letter-spacing: .5px; font-weight: 700; text-align: left; padding: 8px 12px; border-bottom: 1px solid #eceef3; white-space: nowrap; }
    .fee-table tbody td { padding: 9px 12px; border-bottom: 1px solid #f2f3f7; vertical-align: middle; }
    .fee-table tbody tr:hover { background: #f9fbff; }
    .fee-table tbody tr:last-child td { border-bottom: 0; }
    .fee-group { display: inline-block; font-weight: 700; color: #2a3040; background: #eef1f7; border-radius: 6px; padding: 3px 8px; font-size: 11px; }
    .fee-label { color: #5a6172; }
    .fee-value { font-weight: 800; color: #F87A14; font-size: 12.5px; }
    .fee-input { width: 88px; padding: 5px 8px; border: 1px solid #d4d4df; border-radius: 7px; font-size: 12px; text-align: center; font-weight: 700; color: #2a3040; outline: none; transition: border-color .15s ease, box-shadow .15s ease; }
    .fee-input:focus { border-color: #1976D2; box-shadow: 0 0 0 3px rgba(25,118,210,.15); }
    .status-pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 10px; font-weight: 700; }
    .af-toggle { appearance: none; -webkit-appearance: none; width: 40px; height: 22px; border-radius: 999px; background: #cbd2dd; position: relative; cursor: pointer; transition: background .2s ease; vertical-align: middle; outline: none; border: 0; }
    .af-toggle:checked { background: #28a745; }
    .af-toggle::after { content: ""; position: absolute; top: 2px; left: 2px; width: 18px; height: 18px; border-radius: 50%; background: #fff; transition: left .2s ease; box-shadow: 0 1px 3px rgba(0,0,0,.3); }
    .af-toggle:checked::after { left: 20px; }
    .af-btn { display: inline-flex; align-items: center; gap: 5px; border: 0; border-radius: 7px; font-size: 11px; font-weight: 600; padding: 5px 11px; cursor: pointer; color: #fff; transition: transform .15s ease, box-shadow .15s ease; }
    .af-btn:hover { transform: translateY(-1px); }
    .af-btn.edit { background: linear-gradient(135deg, #1976D2, #1565c0); box-shadow: 0 3px 8px rgba(25,118,210,.26); }
    .af-btn.save { background: linear-gradient(135deg, #2eb85c, #28a745); box-shadow: 0 3px 8px rgba(40,167,69,.26); }
    .af-btn.cancel { background: #eef1f7; color: #5a6172; }

    .sf-card-head { padding: 12px 16px; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; border-left: 4px solid #F87A14; background: linear-gradient(90deg, #fff6ee, #fff); }
    .sf-card-head h4 { margin: 0; font-size: 13.5px; font-weight: 800; color: #1f2437; }
    .sf-card-head p  { margin: 2px 0 0; font-size: 10.5px; color: #8a90a2; }
    .sf-chip { font-size: 10px; font-weight: 700; padding: 4px 10px; border-radius: 999px; background: rgba(0,0,0,.05); color: #6b7180; white-space: nowrap; }

    /* ── Bulk delete bar ──────────────────────────────────── */
    #bulkBar {
        display: none; align-items: center; gap: 12px; flex-wrap: wrap;
        background: #fff3cd; border: 1px solid #ffc107; border-radius: 7px;
        padding: 9px 16px; margin-bottom: 12px;
    }
    #bulkBar.visible { display: flex; }
    #bulkBar .bulk-count { font-size: 13px; font-weight: 700; color: #856404; }
    #bulkBar .btn-bulk-del {
        padding: 6px 16px; background: #dc3545; color: #fff; border: none;
        border-radius: 6px; font-weight: 700; font-size: 13px; cursor: pointer;
        display: inline-flex; align-items: center; gap: 6px;
    }
    #bulkBar .btn-bulk-del:hover { background: #c82333; }
    #bulkBar .btn-bulk-cancel {
        padding: 6px 14px; background: #fff; color: #555; border: 1px solid #ced4da;
        border-radius: 6px; font-size: 13px; cursor: pointer;
    }
    #bulkBar .btn-bulk-cancel:hover { background: #f1f1f1; }

    /* ── Row checkbox ─────────────────────────────────────── */
    .row-cb { width: 16px; height: 16px; cursor: pointer; accent-color: #dc3545; }
    #selectAllCb { width: 16px; height: 16px; cursor: pointer; accent-color: #dc3545; }

    /* ── Bulk-delete UI hidden (kept in DOM so inline JS stays intact) ── */
    .os-table .cb-col { display: none !important; }
    #bulkBar { display: none !important; }

    /* ── Compact responsive Subjects & Fees table ───────── */
    #subjectsTable {
        width:100% !important;
        min-width:0 !important;
        table-layout:fixed !important;
        font-size:11px !important;
    }
    #subjectsTable th,
    #subjectsTable td {
        padding:6px 5px !important;
        font-size:11px !important;
        line-height:1.25 !important;
        white-space:normal !important;
        overflow-wrap:anywhere;
        word-break:normal;
    }
    #subjectsTable th:nth-child(1),
    #subjectsTable td:nth-child(1) { display:none !important; }
    #subjectsTable th:nth-child(2),
    #subjectsTable td:nth-child(2) { width:7%; }
    #subjectsTable th:nth-child(3),
    #subjectsTable td:nth-child(3) { width:9%; }
    #subjectsTable th:nth-child(4),
    #subjectsTable td:nth-child(4) { width:7%; }
    #subjectsTable th:nth-child(5),
    #subjectsTable td:nth-child(5) { width:14%; }
    #subjectsTable th:nth-child(6),
    #subjectsTable td:nth-child(6) { width:16%; }
    #subjectsTable th:nth-child(7),
    #subjectsTable td:nth-child(7) { width:9%; }
    #subjectsTable th:nth-child(8),
    #subjectsTable td:nth-child(8) { width:7%; }
    #subjectsTable th:nth-child(9),
    #subjectsTable td:nth-child(9) { width:10%; }
    #subjectsTable th:nth-child(10),
    #subjectsTable td:nth-child(10) { width:10%; }
    #subjectsTable th:nth-child(11),
    #subjectsTable td:nth-child(11) { width:10%; }
    #subjectsTable th:nth-child(12),
    #subjectsTable td:nth-child(12) { width:7%; }
    #subjectsTable .amount-input {
        width:48px !important;
        min-width:0 !important;
        max-width:100% !important;
        padding:4px 3px !important;
        font-size:10px !important;
    }
    #subjectsTable td:nth-child(6) > div,
    #subjectsTable td:nth-child(10) > div,
    #subjectsTable td:nth-child(11) > div {
        gap:3px !important;
        flex-wrap:wrap;
    }
    #subjectsTable .save-amount-btn {
        min-width:25px !important;
        min-height:25px !important;
        padding:4px !important;
        gap:0 !important;
        font-size:10px !important;
    }
    #subjectsTable .save-amount-btn span { display:none; }
    #subjectsTable .flag-select,
    #subjectsTable .flag-select[data-field="has_tier"],
    #subjectsTable .flag-select[data-field="nea_type"] {
        width:100% !important;
        min-width:0 !important;
        max-width:100% !important;
        padding:5px 15px 5px 4px !important;
        font-size:10px !important;
        background-position:right 4px center !important;
    }
    #subjectsTable .btn-edit,
    #subjectsTable .btn-del {
        min-width:24px !important;
        min-height:24px !important;
        padding:4px !important;
        font-size:10px !important;
    }
    #subjectsTable td:nth-child(12) > div { gap:3px !important; }

    #subjectsTableWrap { width:100%; overflow-x:hidden !important; }
    .container-fluid { padding-left:10px !important; padding-right:10px !important; }
    @media (max-width:768px) {
        #subjectsTable th,
        #subjectsTable td { padding:4px 3px !important; font-size:9px !important; }
        #subjectsTable .amount-input { width:40px !important; font-size:9px !important; }
        #subjectsTable .flag-select { font-size:9px !important; }
        #subjectsTable .save-amount-btn,
        #subjectsTable .btn-edit,
        #subjectsTable .btn-del { min-width:21px !important; min-height:21px !important; }
        .sf-hero { padding:10px 12px; }
        .sf-hero h3 { font-size:15px; }
        .sf-hero p { font-size:10px; }
    }
</style>

<div class="container-fluid" style="padding: 20px;">

    {{-- ── Page Header ─────────────────────────────────────── --}}
    <div class="sf-hero">
        <div style="display:flex; align-items:center; gap:12px;">
            <i class="fas fa-layer-group fa-lg" style="color:#fff;"></i>
            <div>
                <h3>Subject &amp; Fees</h3>
                <p>Search subjects by board, qualification and paper code — manage subjects and their prices</p>
            </div>
        </div>
        <button onclick="openAddModal()"
            style="padding: 7px 18px; background:#fff; color:#F87A14; border:none;
                   border-radius:6px; font-weight:700; font-size:13px; cursor:pointer;
                   display:flex; align-items:center; gap:7px; box-shadow:0 2px 6px rgba(0,0,0,.12);">
            <i class="fas fa-plus"></i> Add Subject
        </button>
    </div>

    <div style="background:#fff; border-radius:0 0 8px 8px;
                box-shadow:0 0.15rem 1.75rem rgba(58,59,69,.15); padding:22px;">

        {{-- ── Section: Subjects & Prices ───────────────────── --}}
        <h4 style="margin:0 0 14px; font-size:15px; font-weight:800; color:#1f2437; display:flex; align-items:center; gap:8px;">
            <i class="fas fa-layer-group" style="color:#F87A14;"></i> Subjects &amp; Prices
        </h4>

        {{-- ── Filter Form ─────────────────────────────────── --}}
        <form method="GET" action="{{ url('admin/subjects-fees') }}" id="filterForm">
            <div style="display:flex; flex-wrap:wrap; gap:14px; align-items:flex-end; margin-bottom:18px;">

                <div style="flex:1; min-width:170px;">
                    <label style="font-weight:600; color:#2c3e50; display:block; margin-bottom:4px; font-size:13px;">
                        <i class="fas fa-university" style="color:#1976D2; margin-right:5px;"></i>Board
                    </label>
                    <select name="board" id="boardSelect"
                        style="width:100%; padding:7px 11px; border:1px solid #ced4da;
                               border-radius:6px; font-size:13px; background:#f8f9fa;">
                        <option value="">-- All Boards --</option>
                        @foreach($boards as $b)
                            <option value="{{ $b }}" {{ $selectedBoard === $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="flex:1; min-width:170px;">
                    <label style="font-weight:600; color:#2c3e50; display:block; margin-bottom:4px; font-size:13px;">
                        <i class="fas fa-graduation-cap" style="color:#9370DB; margin-right:5px;"></i>Qualification
                    </label>
                    <select name="qualification" id="qualSelect"
                        style="width:100%; padding:7px 11px; border:1px solid #ced4da;
                               border-radius:6px; font-size:13px; background:#f8f9fa;">
                        <option value="">-- All Qualifications --</option>
                        @foreach($qualifications as $q)
                            <option value="{{ $q }}" {{ $selectedQual === $q ? 'selected' : '' }}>{{ $q }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="flex:1; min-width:170px;">
                    <label style="font-weight:600; color:#2c3e50; display:block; margin-bottom:4px; font-size:13px;">
                        <i class="fas fa-search" style="color:#F87A14; margin-right:5px;"></i>Paper Code
                    </label>
                    <input type="text" name="code" id="codeInput" value="{{ $selectedCode }}"
                        placeholder="Search paper code or description…"
                        style="width:100%; padding:7px 11px; border:1px solid #ced4da;
                               border-radius:6px; font-size:13px; background:#f8f9fa;">
                </div>

                <div style="display:flex; gap:8px;">
                    <button type="submit"
                        style="padding:7px 18px; background:#F87A14; color:#fff; border:none;
                               border-radius:6px; font-weight:600; cursor:pointer; font-size:13px;">
                        <i class="fas fa-filter" style="margin-right:5px;"></i>Filter
                    </button>
                    <a href="{{ url('admin/subjects-fees') }}"
                        style="padding:7px 14px; background:#6c757d; color:#fff; border-radius:6px;
                               font-weight:600; font-size:13px; text-decoration:none;
                               display:inline-flex; align-items:center; gap:5px;">
                        <i class="fas fa-times"></i>Clear
                    </a>
                </div>
            </div>
        </form>

        {{-- ── Result count ────────────────────────────────── --}}
        <div style="margin-bottom:10px; color:#555; font-size:13px; display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
            <span>Showing <strong id="rowCount">{{ $subjects->count() }}</strong> subject(s)</span>
            @if($selectedBoard)
                <span style="background:#cfe2ff; color:#084298; padding:2px 8px; border-radius:4px;">{{ $selectedBoard }}</span>
            @endif
            @if($selectedQual)
                <span style="background:#d1e7dd; color:#0a3622; padding:2px 8px; border-radius:4px;">{{ $selectedQual }}</span>
            @endif
            @if($selectedCode)
                <span style="background:#fff3cd; color:#856404; padding:2px 8px; border-radius:4px;">Code: {{ $selectedCode }}</span>
            @endif
        </div>

        {{-- ── Bulk Delete Bar ─────────────────────────────── --}}
        <div id="bulkBar">
            <span class="bulk-count"><span id="bulkCount">0</span> subject(s) selected</span>
            <button class="btn-bulk-del" onclick="confirmBulkDelete()">
                <i class="fas fa-trash"></i> Delete Selected
            </button>
            <button class="btn-bulk-cancel" onclick="clearSelection()">
                <i class="fas fa-times"></i> Cancel
            </button>
        </div>

        {{-- ── Subjects Table ──────────────────────────────── --}}
        <div class="os-table-wrap" id="subjectsTableWrap">
            <table id="subjectsTable" class="os-table">
                <thead>
                    <tr>
                        <th class="cb-col" style="width:40px; text-align:center;">
                            <input type="checkbox" id="selectAllCb" title="Select all">
                        </th>
                        <th>Exam Board</th>
                        <th>Qualification</th>
                        <th>Code</th>
                        <th>Description</th>
                        <th>Amount (&#163;)</th>
                        <th>Session</th>
                        <th style="white-space:nowrap; text-align:center; width:104px;">Tier</th>
                        <th style="white-space:nowrap; text-align:center; width:150px;">NEA Type</th>
                        <th style="white-space:nowrap;">NEA Fee (£)</th>
                        <th style="white-space:nowrap;">Practical Fee (£)</th>
                        <th style="text-align:center; width:100px;">Actions</th>
                    </tr>
                </thead>
                <tbody id="subjectsBody">
                    @forelse($subjects as $i => $sub)
                    @php $isZero = (float)($sub->amount ?? 0) == 0; @endphp
                    <tr data-id="{{ $sub->id }}" data-has-tier="{{ $sub->has_tier ? '1' : '0' }}" data-nea-type="{{ $sub->nea_type ?? 'N/A' }}" style="background:{{ $isZero ? '#fff5f5' : ($i%2===0?'#fff':'#f8f9fa') }}; border-bottom:1px solid {{ $isZero ? '#f5c6cb' : '#e9ecef' }}; {{ $isZero ? 'outline: 1px solid #f5c6cb;' : '' }}">
                        <td class="cb-col" style="padding:8px 13px; text-align:center;">
                            <input type="checkbox" class="row-cb" value="{{ $sub->id }}">
                        </td>
                        <td style="padding:8px 13px;">
                            <span style="background:#cfe2ff; color:#084298; padding:2px 8px; border-radius:4px; font-size:12px; white-space:nowrap;">
                                {{ $sub->examboard }}
                            </span>
                        </td>
                        <td style="padding:8px 13px;">
                            <span style="background:#d1e7dd; color:#0a3622; padding:2px 8px; border-radius:4px; font-size:12px; white-space:nowrap;">
                                {{ $sub->qualification }}
                            </span>
                        </td>
                        <td style="padding:8px 13px; font-weight:600; color:#333;">{{ $sub->code }}</td>
                        <td style="padding:8px 13px; color:#444;">{{ $sub->description }}</td>
                        <td style="padding:6px 13px;">
                            <div style="display:flex; align-items:center; gap:5px;">
                                <span style="color:#555; font-size:12px;">£</span>
                                <input type="number" min="0" step="0.01" class="amount-input"
                                    data-id="{{ $sub->id }}"
                                    value="{{ $sub->amount !== null ? number_format((float)$sub->amount,2,'.',''): '' }}"
                                    placeholder="0.00"
                                    style="{{ $isZero ? 'border-color:#dc3545; background:#fff5f5; color:#dc3545; font-weight:700;' : '' }}" />
                                <button type="button" class="save-amount-btn" data-id="{{ $sub->id }}" title="Click to save this amount"><i class="fas fa-save"></i><span>Save</span></button>
                                @if($isZero)
                                    <span style="background:#dc3545; color:#fff; font-size:10px; font-weight:700; padding:2px 7px; border-radius:999px; white-space:nowrap;">£0</span>
                                @endif
                            </div>
                        </td>
                        <td style="padding:8px 13px;">
                            @if($sub->session)
                                <span style="background:#fff3cd; color:#856404; padding:2px 8px; border-radius:4px; font-size:12px; white-space:nowrap;">
                                    {{ $sub->session }}
                                </span>
                            @else
                                <span style="color:#aaa; font-size:12px;">—</span>
                            @endif
                        </td>
                        <td style="padding:8px 13px; text-align:center;">
                            @php
                                $q = strtolower($sub->qualification ?? '');
                                $isAL = str_contains($q, 'a level') || str_contains($q, 'a-level') || str_contains($q, 'as level') || str_contains($q, 'as-level');
                                $nt   = $sub->nea_type ?? 'N/A';
                            @endphp
                            <select class="flag-select" data-id="{{ $sub->id }}" data-field="has_tier"
                                {{ $isAL ? 'disabled' : '' }}
                                title="{{ $isAL ? 'Not applicable for A-Level / AS-Level' : 'Toggle tier for this subject' }}">
                                <option value="0" {{ $sub->has_tier ? '' : 'selected' }}>No</option>
                                <option value="1" {{ $sub->has_tier ? 'selected' : '' }}>Yes</option>
                            </select>
                        </td>
                        <td style="padding:8px 13px; text-align:center;">
                            <select class="flag-select" data-id="{{ $sub->id }}" data-field="nea_type" title="Set the NEA component type">
                                <option value="N/A" {{ $nt === 'N/A' ? 'selected' : '' }}>N/A</option>
                                <option value="Coursework" {{ $nt === 'Coursework' ? 'selected' : '' }}>Coursework</option>
                                <option value="Speaking" {{ $nt === 'Speaking' ? 'selected' : '' }}>Speaking</option>
                                <option value="Practical" {{ $nt === 'Practical' ? 'selected' : '' }}>Practical</option>
                            </select>
                        </td>
                        <td style="padding:6px 13px;">
                            <div style="display:flex; align-items:center; gap:5px;">
                                <span style="color:#555; font-size:12px;">£</span>
                                <input type="number" min="0" step="0.01" class="nea-fee-input amount-input"
                                    data-id="{{ $sub->id }}"
                                    value="{{ $sub->nea_fee !== null ? number_format((float)$sub->nea_fee,2,'.','') : '' }}"
                                    placeholder="0.00" title="Fee charged when candidate selects Frobel's NEA support" />
                                <button type="button" class="save-nea-fee-btn save-amount-btn" data-id="{{ $sub->id }}" title="Save NEA fee"><i class="fas fa-save"></i><span>Save</span></button>
                            </div>
                        </td>
                        <td style="padding:6px 13px;">
                            <div style="display:flex; align-items:center; gap:5px;">
                                <span style="color:#555; font-size:12px;">£</span>
                                <input type="number" min="0" step="0.01" class="practical-fee-input amount-input"
                                    data-id="{{ $sub->id }}"
                                    value="{{ $sub->practical_endorsement_fee !== null ? number_format((float)$sub->practical_endorsement_fee,2,'.','') : '' }}"
                                    placeholder="0.00" title="Fee charged when candidate selects Buy Practical Endorsement" />
                                <button type="button" class="save-practical-fee-btn save-amount-btn" data-id="{{ $sub->id }}" title="Save Practical Endorsement fee"><i class="fas fa-save"></i><span>Save</span></button>
                            </div>
                        </td>
                        <td style="padding:8px 13px; text-align:center;">
                            <div style="display:flex; gap:5px; justify-content:center;">
                                <button type="button" class="btn-edit" onclick="openEditModal({{ $sub->id }})" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </button>
                                <button type="button" class="btn-del" onclick="openDeleteModal({{ $sub->id }})" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="12" style="padding:30px; text-align:center; color:#888;">
                            <i class="fas fa-inbox fa-2x" style="display:block; margin-bottom:8px; color:#ccc;"></i>
                            No subjects found for the selected filters.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ── Mock Exam Fees ──────────────────────────────── --}}
        <div style="margin-top:26px; border:1px solid #eceef3; border-radius:13px; overflow:hidden; box-shadow:0 6px 18px rgba(18,38,63,.06);">
            <div class="sf-card-head">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:14px;color:#fff;background:linear-gradient(135deg,#F87A14,#d95f04);">
                        <i class="fas fa-pencil-alt"></i>
                    </div>
                    <div>
                        <h4>Mock Exam Fees</h4>
                        <p>Fee charged per subject when a candidate selects a Mock Exam. Applied to all qualifications.</p>
                    </div>
                </div>
                <span class="sf-chip">{{ $mockExamFees->count() }} groups</span>
            </div>
            <div style="padding:14px 16px 16px;">
                @include('admin._addonFeeTable', ['fees' => $mockExamFees])
            </div>
        </div>

        {{-- ── Candidates (Mock Papers) ────────────────────── --}}
        <div style="margin-top:26px; border:1px solid #eceef3; border-radius:13px; overflow:hidden; box-shadow:0 6px 18px rgba(18,38,63,.06);">
            <div class="sf-card-head">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:14px;color:#fff;background:linear-gradient(135deg,#1976D2,#1565C0);">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div>
                        <h4>Candidates</h4>
                        <p>Approved students (current session) who selected a Mock Paper &mdash; subject and current mock fee.</p>
                    </div>
                </div>
                <span class="sf-chip">
                    {{ $currentSession ? $currentSession . ' · ' : '' }}{{ count($candidateMockRows) }} mock papers
                </span>
            </div>
            <div class="os-table-wrap" style="padding-bottom:4px;">
                <table class="os-table" style="min-width:760px;">
                    <thead>
                        <tr>
                            <th>Candidate</th>
                            <th>Subject</th>
                            <th>Board</th>
                            <th>Qualification</th>
                            <th>Mock Fee (&#163;)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($candidateMockRows as $i => $row)
                        <tr style="background:{{ $i%2===0?'#fff':'#f8f9fa' }};">
                            <td style="padding:9px 15px; font-weight:600; color:#333;">
                                {{ $row['candidate'] ?: '—' }}
                                @if($row['student_id'])
                                    <span style="color:#98a2b3; font-weight:500; font-size:11px;">#{{ $row['student_id'] }}</span>
                                @endif
                            </td>
                            <td style="padding:9px 15px; color:#444;">
                                {{ $row['subject_name'] ?: '—' }}
                                @if($row['subject_code'])
                                    <span style="color:#98a2b3; font-size:11px;">({{ $row['subject_code'] }})</span>
                                @endif
                            </td>
                            <td style="padding:9px 15px; white-space:nowrap;">
                                @if($row['exam_board'])
                                    <span style="background:#cfe2ff; color:#084298; padding:2px 8px; border-radius:4px; font-size:12px;">{{ $row['exam_board'] }}</span>
                                @else
                                    <span style="color:#aaa; font-size:12px;">—</span>
                                @endif
                            </td>
                            <td style="padding:9px 15px; white-space:nowrap;">
                                @if($row['qualification_group'])
                                    <span style="background:#d1e7dd; color:#0a3622; padding:2px 8px; border-radius:4px; font-size:12px;">{{ $row['qualification_group'] }}</span>
                                @else
                                    <span style="color:#aaa; font-size:12px;">—</span>
                                @endif
                            </td>
                            <td style="padding:9px 15px; white-space:nowrap;">
                                @if($row['fee'] !== null)
                                    <span style="font-weight:800; color:#F87A14;">£{{ number_format((float) $row['fee'], 2) }}</span>
                                @else
                                    <span style="color:#98a2b3; font-size:12px;">TBC</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="padding:30px; text-align:center; color:#888;">
                                <i class="fas fa-user-slash fa-2x" style="display:block; margin-bottom:8px; color:#ccc;"></i>
                                No approved candidates selected Mock Papers in the current session.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ════════════ ADD MODAL ════════════ --}}
<div class="os-overlay" id="addOverlay">
    <div class="os-modal">
        <div class="os-modal-header">
            <h5><i class="fas fa-plus-circle" style="margin-right:8px;"></i>Add New Subject</h5>
            <button class="os-close" onclick="closeModal('addOverlay')">&times;</button>
        </div>
        <div class="os-modal-body">
            <div class="os-form-grid">
                <div class="os-form-row">
                    <label>Exam Board <span class="os-req">*</span></label>
                    <input type="text" id="add_examboard" placeholder="e.g. AQA" />
                    <div class="os-error" id="err_add_examboard">Required.</div>
                </div>
                <div class="os-form-row">
                    <label>Qualification <span class="os-req">*</span></label>
                    <input type="text" id="add_qualification" placeholder="e.g. GCSE" />
                    <div class="os-error" id="err_add_qualification">Required.</div>
                </div>
                <div class="os-form-row">
                    <label>Paper Code <span class="os-req">*</span></label>
                    <input type="text" id="add_code" placeholder="e.g. 8700" />
                    <div class="os-error" id="err_add_code">Required.</div>
                </div>
                <div class="os-form-row">
                    <label>Amount (&#163;)</label>
                    <input type="number" id="add_amount" min="0" step="0.01" placeholder="0.00" />
                </div>
            </div>
            <div class="os-form-row">
                <label>Description <span class="os-req">*</span></label>
                <input type="text" id="add_description" placeholder="e.g. English Language" />
                <div class="os-error" id="err_add_description">Required.</div>
            </div>
            <div class="os-form-row">
                <label>Session</label>
                <select id="add_session">
                    <option value="">-- Select Session --</option>
                    @foreach($sessions as $session)
                        <option value="{{ $session }}">{{ $session }}</option>
                    @endforeach
                </select>
            </div>
            <div class="os-form-grid">
                <div class="os-form-row">
                    <label>Tier Required?</label>
                    <select id="add_has_tier">
                        <option value="0">No — no tier selection</option>
                        <option value="1">Yes — Foundation / Higher tier</option>
                    </select>
                    <small style="color:#8090a0;font-size:11px;margin-top:3px;display:block;">Always No for A-Level &amp; AS-Level (enforced automatically)</small>
                </div>
                <div class="os-form-row">
                    <label>NEA Type</label>
                    <select id="add_nea_type">
                        <option value="N/A">N/A — no NEA component</option>
                        <option value="Coursework">Coursework</option>
                        <option value="Speaking">Speaking (oral/spoken language)</option>
                        <option value="Practical">Practical</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="os-modal-footer">
            <button class="btn-os-cancel" onclick="closeModal('addOverlay')">Cancel</button>
            <button class="btn-os-primary" id="addSaveBtn" onclick="saveAdd()">
                <i class="fas fa-save" style="margin-right:5px;"></i>Save Subject
            </button>
        </div>
    </div>
</div>

{{-- ════════════ EDIT MODAL ════════════ --}}
<div class="os-overlay" id="editOverlay">
    <div class="os-modal">
        <div class="os-modal-header">
            <h5><i class="fas fa-pen" style="margin-right:8px;"></i>Edit Subject</h5>
            <button class="os-close" onclick="closeModal('editOverlay')">&times;</button>
        </div>
        <div class="os-modal-body">
            <input type="hidden" id="edit_id" />
            <div class="os-form-grid">
                <div class="os-form-row">
                    <label>Exam Board <span class="os-req">*</span></label>
                    <input type="text" id="edit_examboard" />
                    <div class="os-error" id="err_edit_examboard">Required.</div>
                </div>
                <div class="os-form-row">
                    <label>Qualification <span class="os-req">*</span></label>
                    <input type="text" id="edit_qualification" />
                    <div class="os-error" id="err_edit_qualification">Required.</div>
                </div>
                <div class="os-form-row">
                    <label>Paper Code <span class="os-req">*</span></label>
                    <input type="text" id="edit_code" />
                    <div class="os-error" id="err_edit_code">Required.</div>
                </div>
                <div class="os-form-row">
                    <label>Amount (&#163;)</label>
                    <input type="number" id="edit_amount" min="0" step="0.01" placeholder="0.00" />
                </div>
            </div>
            <div class="os-form-row">
                <label>Description <span class="os-req">*</span></label>
                <input type="text" id="edit_description" />
                <div class="os-error" id="err_edit_description">Required.</div>
            </div>
            <div class="os-form-row">
                <label>Session</label>
                <select id="edit_session">
                    <option value="">-- Select Session --</option>
                    @foreach($sessions as $session)
                        <option value="{{ $session }}">{{ $session }}</option>
                    @endforeach
                </select>
            </div>
            <div class="os-form-grid">
                <div class="os-form-row">
                    <label>Tier Required?</label>
                    <select id="edit_has_tier">
                        <option value="0">No — no tier selection</option>
                        <option value="1">Yes — Foundation / Higher tier</option>
                    </select>
                    <small style="color:#8090a0;font-size:11px;margin-top:3px;display:block;">Always No for A-Level &amp; AS-Level (enforced automatically)</small>
                </div>
                <div class="os-form-row">
                    <label>NEA Type</label>
                    <select id="edit_nea_type">
                        <option value="N/A">N/A — no NEA component</option>
                        <option value="Coursework">Coursework</option>
                        <option value="Speaking">Speaking (oral/spoken language)</option>
                        <option value="Practical">Practical</option>
                    </select>
                </div>
            </div>
            <div class="os-form-row" id="optionCodesSection" style="display:none;margin-top:4px;">
                <label style="margin:0 0 4px;font-weight:600;font-size:13px;color:#2c3e50;display:block;">Option Codes</label>
                <div id="optionCodesLoading" style="display:none;font-size:12px;color:#6c757d;padding:5px 0;">Loading option codes...</div>
                <div id="optionCodesList" style="display:flex;flex-direction:column;gap:6px;max-height:220px;overflow-y:auto;"></div>
            </div>
        </div>
        <div class="os-modal-footer">
            <button class="btn-os-cancel" onclick="closeModal('editOverlay')">Cancel</button>
            <button class="btn-os-primary" id="editSaveBtn" onclick="saveEdit()">
                <i class="fas fa-save" style="margin-right:5px;"></i>Update Subject
            </button>
        </div>
    </div>
</div>

{{-- ════════════ DELETE CONFIRM MODAL ════════════ --}}
<div class="os-overlay" id="deleteOverlay">
    <div class="os-modal" style="max-width:420px;">
        <div class="os-modal-header" style="background:#dc3545; border-bottom-color:#c82333;">
            <h5><i class="fas fa-exclamation-triangle" style="margin-right:8px;"></i>Confirm Delete</h5>
            <button class="os-close" onclick="closeModal('deleteOverlay')">&times;</button>
        </div>
        <div class="os-modal-body" style="text-align:center; padding:28px 24px;">
            <i class="fas fa-trash-alt fa-3x" style="color:#dc3545; margin-bottom:14px;"></i>
            <p style="font-size:14px; color:#444; margin:0;">
                Are you sure you want to delete<br>
                <strong id="deleteSubjectName" style="color:#333;"></strong>?<br>
                <span style="color:#888; font-size:12px;">This action cannot be undone.</span>
            </p>
            <input type="hidden" id="delete_id" />
        </div>
        <div class="os-modal-footer" style="justify-content:center; gap:14px;">
            <button class="btn-os-cancel" onclick="closeModal('deleteOverlay')">Cancel</button>
            <button class="btn-os-danger" id="deleteConfirmBtn" onclick="confirmDelete()">
                <i class="fas fa-trash" style="margin-right:5px;"></i>Yes, Delete
            </button>
        </div>
    </div>
</div>

<div id="os-toast"></div>

<script>
// ── Row data store (populated from PHP) ──────────────────────────────────────
const rowData = {};
@foreach($subjects as $sub)
rowData[{{ $sub->id }}] = {
    examboard:     @json($sub->examboard),
    qualification: @json($sub->qualification),
    code:          @json($sub->code),
    description:   @json($sub->description),
    session:       @json($sub->session ?? ''),
    amount:        {{ $sub->amount !== null ? $sub->amount : 'null' }},
    has_tier:      {{ $sub->has_tier ? 'true' : 'false' }},
    nea_type:      @json($sub->nea_type ?? 'N/A'),
    nea_fee:       {{ $sub->nea_fee !== null ? (float) $sub->nea_fee : 'null' }},
    practical_fee: {{ $sub->practical_endorsement_fee !== null ? (float) $sub->practical_endorsement_fee : 'null' }},
};
@endforeach

// ── Toast ────────────────────────────────────────────────────────────────────
function showToast(msg, type = 'success') {
    const t = document.getElementById('os-toast');
    t.style.background = type === 'success' ? '#28a745' : '#dc3545';
    t.textContent = msg;
    t.style.display = 'block';
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => t.style.display = 'none', 2800);
}

// ── Modal helpers ────────────────────────────────────────────────────────────
function openModal(id)  { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }
document.querySelectorAll('.os-overlay').forEach(ov => {
    ov.addEventListener('click', e => { if (e.target === ov) ov.classList.remove('active'); });
});

// ── Validation ───────────────────────────────────────────────────────────────
function validateField(inputId, errId) {
    const val = document.getElementById(inputId).value.trim();
    const err = document.getElementById(errId);
    if (!val) { err.style.display = 'block'; return false; }
    err.style.display = 'none'; return true;
}
function clearErrors(prefix) {
    ['examboard','qualification','code','description'].forEach(f => {
        const el = document.getElementById(`err_${prefix}_${f}`);
        if (el) el.style.display = 'none';
    });
}

// ── ADD ──────────────────────────────────────────────────────────────────────
function openAddModal() {
    clearErrors('add');
    document.getElementById('add_examboard').value     = filterBoard;
    document.getElementById('add_qualification').value = filterQual;
    document.getElementById('add_session').value       = '';
    document.getElementById('add_code').value          = '';
    document.getElementById('add_description').value   = '';
    document.getElementById('add_amount').value        = '';
    openModal('addOverlay');
    document.getElementById('add_code').focus();
}

function saveAdd() {
    const ok = [
        validateField('add_examboard',     'err_add_examboard'),
        validateField('add_qualification', 'err_add_qualification'),
        validateField('add_code',          'err_add_code'),
        validateField('add_description',   'err_add_description'),
    ].every(Boolean);
    if (!ok) return;

    const btn = document.getElementById('addSaveBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right:5px;"></i>Saving…';

    const payload = {
        examboard:     document.getElementById('add_examboard').value.trim(),
        qualification: document.getElementById('add_qualification').value.trim(),
        code:          document.getElementById('add_code').value.trim(),
        description:   document.getElementById('add_description').value.trim(),
        session:       document.getElementById('add_session').value.trim() || null,
        amount:        document.getElementById('add_amount').value.trim() || null,
        has_tier:      document.getElementById('add_has_tier').value === '1' ? 1 : 0,
        nea_type:      document.getElementById('add_nea_type').value,
    };

    fetch(baseUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        body: JSON.stringify(payload),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            closeModal('addOverlay');
            appendRow(data.subject);
            showToast('Subject added successfully.');
        } else {
            showToast('Failed to add subject.', 'error');
        }
    })
    .catch(() => showToast('Network error.', 'error'))
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save" style="margin-right:5px;"></i>Save Subject';
    });
}

// ── EDIT ─────────────────────────────────────────────────────────────────────
let optionCodesLoaded = false;

function addOptionCodeRow(entryCode, componentName) {
    const row = document.createElement('div');
    row.style.cssText = 'display:flex;gap:6px;align-items:center;';

    const codeInput = document.createElement('input');
    codeInput.type = 'text';
    codeInput.className = 'oc-entry-code';
    codeInput.value = entryCode || '';
    codeInput.readOnly = true;
    codeInput.style.cssText = 'width:80px;flex:0 0 80px;background:#f0f0f0;color:#555;padding:7px 8px;border:1px solid #ced4da;border-radius:6px;font-size:12px;';

    const labelInput = document.createElement('input');
    labelInput.type = 'text';
    labelInput.className = 'oc-label';
    labelInput.value = componentName || '';
    labelInput.placeholder = 'Component name';
    labelInput.maxLength = 255;
    labelInput.style.cssText = 'flex:1;min-width:0;padding:7px 11px;border:1px solid #ced4da;border-radius:6px;font-size:13px;background:#f8f9fa;';

    row.appendChild(codeInput);
    row.appendChild(labelInput);
    document.getElementById('optionCodesList').appendChild(row);
}

function collectOptionCodes() {
    const codes = document.querySelectorAll('#optionCodesList .oc-entry-code');
    const labels = document.querySelectorAll('#optionCodesList .oc-label');

    return Array.from(codes).map((codeInput, index) => ({
        entry_code: codeInput.value.trim(),
        component_name: labels[index].value.trim()
    }));
}

function loadOptionCodes(id) {
    const section = document.getElementById('optionCodesSection');
    const loading = document.getElementById('optionCodesLoading');
    const list = document.getElementById('optionCodesList');
    const saveButton = document.getElementById('editSaveBtn');

    optionCodesLoaded = false;
    list.replaceChildren();
    section.style.display = 'none';
    loading.style.display = 'block';
    saveButton.disabled = true;

    fetch(baseUrl + '/' + id + '/option-codes', {
        headers: { 'Accept': 'application/json' }
    })
    .then(response => {
        if (!response.ok) throw new Error('Unable to load option codes.');
        return response.json();
    })
    .then(data => {
        if (!data.success) throw new Error('Unable to load option codes.');
        const codes = Array.isArray(data.option_codes) ? data.option_codes : [];
        codes.forEach(code => addOptionCodeRow(code.entry_code, code.component_name));
        section.style.display = codes.length ? '' : 'none';
        optionCodesLoaded = true;
    })
    .catch(error => {
        optionCodesLoaded = false;
        showToast(error.message || 'Unable to load option codes.', 'error');
    })
    .finally(() => {
        loading.style.display = 'none';
        saveButton.disabled = !optionCodesLoaded;
    });
}

function openEditModal(id) {
    clearErrors('edit');
    const d = rowData[id];
    document.getElementById('edit_id').value            = id;
    document.getElementById('edit_examboard').value     = d.examboard;
    document.getElementById('edit_qualification').value = d.qualification;
    document.getElementById('edit_code').value          = d.code;
    document.getElementById('edit_description').value   = d.description;
    document.getElementById('edit_session').value       = d.session || '';
    document.getElementById('edit_amount').value        = d.amount !== null ? parseFloat(d.amount).toFixed(2) : '';
    document.getElementById('edit_has_tier').value      = d.has_tier ? '1' : '0';
    document.getElementById('edit_nea_type').value      = d.nea_type || 'N/A';
    openModal('editOverlay');
    loadOptionCodes(id);
    document.getElementById('edit_description').focus();
}

function saveEdit() {
    const ok = [
        validateField('edit_examboard',     'err_edit_examboard'),
        validateField('edit_qualification', 'err_edit_qualification'),
        validateField('edit_code',          'err_edit_code'),
        validateField('edit_description',   'err_edit_description'),
    ].every(Boolean);
    if (!ok) return;

    const id  = document.getElementById('edit_id').value;
    const btn = document.getElementById('editSaveBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right:5px;"></i>Updating…';

    const payload = {
        examboard:     document.getElementById('edit_examboard').value.trim(),
        qualification: document.getElementById('edit_qualification').value.trim(),
        code:          document.getElementById('edit_code').value.trim(),
        description:   document.getElementById('edit_description').value.trim(),
        session:       document.getElementById('edit_session').value.trim() || null,
        amount:        document.getElementById('edit_amount').value.trim() || null,
        has_tier:      document.getElementById('edit_has_tier').value === '1' ? 1 : 0,
        nea_type:      document.getElementById('edit_nea_type').value,
    };

    if (!optionCodesLoaded) {
        showToast('Option codes are still loading. Please try again.', 'error');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save" style="margin-right:5px;"></i>Update Subject';
        return;
    }

    fetch(`${baseUrl}/${id}/update`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        body: JSON.stringify(payload),
    })
    .then(response => {
        if (!response.ok) throw new Error('Unable to update subject.');
        return response.json();
    })
    .then(data => {
        if (!data.success) throw new Error('Failed to update subject.');
        updateRow(data.subject);

        const optionCodes = collectOptionCodes();
        if (optionCodes.length === 0) return data;

        return fetch(`${baseUrl}/${id}/option-codes`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ option_codes: optionCodes }),
        }).then(response => {
            if (!response.ok) throw new Error('Subject updated, but option code names could not be saved.');
            return response.json();
        }).then(optionData => {
            if (!optionData.success) throw new Error('Subject updated, but option code names could not be saved.');
            return data;
        });
    })
    .then(() => {
        closeModal('editOverlay');
        showToast('Subject and option code names updated successfully.');
    })
    .catch(error => showToast(error.message || 'Network error.', 'error'))
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save" style="margin-right:5px;"></i>Update Subject';
    });
}

// ── DELETE ───────────────────────────────────────────────────────────────────
function openDeleteModal(id) {
    document.getElementById('delete_id').value = id;
    const d = rowData[id];
    document.getElementById('deleteSubjectName').textContent = `${d.code} — ${d.description}`;
    openModal('deleteOverlay');
}

function confirmDelete() {
    const id  = document.getElementById('delete_id').value;
    const btn = document.getElementById('deleteConfirmBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right:5px;"></i>Deleting…';

    fetch(`${baseUrl}/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            closeModal('deleteOverlay');
            removeRow(id);
            showToast('Subject deleted successfully.');
        } else {
            showToast('Failed to delete subject.', 'error');
        }
    })
    .catch(() => showToast('Network error.', 'error'))
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-trash" style="margin-right:5px;"></i>Yes, Delete';
    });
}

// ── DOM helpers ──────────────────────────────────────────────────────────────
function buildRow(s, isEven) {
    const amountVal = s.amount !== null ? parseFloat(s.amount).toFixed(2) : '';
    const sessionBadge = s.session
        ? `<span style="background:#fff3cd;color:#856404;padding:2px 8px;border-radius:4px;font-size:12px;white-space:nowrap;">${s.session}</span>`
        : `<span style="color:#aaa;font-size:12px;">—</span>`;

    rowData[s.id] = {
        examboard: s.examboard, qualification: s.qualification,
        code: s.code, description: s.description,
        session: s.session || '', amount: s.amount,
        has_tier: s.has_tier ? true : false,
        nea_type: s.nea_type || 'N/A',
        nea_fee: s.nea_fee ?? null,
        practical_fee: s.practical_endorsement_fee ?? null,
    };

    const tr = document.createElement('tr');
    tr.dataset.id = s.id;
    tr.style.background = isEven ? '#fff' : '#f8f9fa';
    tr.style.borderBottom = '1px solid #e9ecef';
    tr.innerHTML = `
        <td class="cb-col" style="padding:8px 13px;text-align:center;">
            <input type="checkbox" class="row-cb" value="${s.id}">
        </td>
        <td style="padding:8px 13px;">
            <span style="background:#cfe2ff;color:#084298;padding:2px 8px;border-radius:4px;font-size:12px;white-space:nowrap;">${s.examboard}</span>
        </td>
        <td style="padding:8px 13px;">
            <span style="background:#d1e7dd;color:#0a3622;padding:2px 8px;border-radius:4px;font-size:12px;white-space:nowrap;">${s.qualification}</span>
        </td>
        <td style="padding:8px 13px;font-weight:600;color:#333;">${s.code}</td>
        <td style="padding:8px 13px;color:#444;">${s.description}</td>
        <td style="padding:6px 13px;">
            <div style="display:flex;align-items:center;gap:5px;">
                <span style="color:#555;font-size:12px;">&#163;</span>
                <input type="number" min="0" step="0.01" class="amount-input" data-id="${s.id}" value="${amountVal}" placeholder="0.00" />
                <button type="button" class="save-amount-btn" data-id="${s.id}" title="Click to save this amount"><i class="fas fa-save"></i><span>Save</span></button>
            </div>
        </td>
        <td style="padding:8px 13px;">${sessionBadge}</td>
        <td style="padding:8px 13px;text-align:center;">
            <select class="flag-select" data-id="${s.id}" data-field="has_tier" ${isALevelQual(s.qualification) ? 'disabled' : ''}>
                <option value="0" ${s.has_tier ? '' : 'selected'}>No</option>
                <option value="1" ${s.has_tier ? 'selected' : ''}>Yes</option>
            </select>
        </td>
        <td style="padding:8px 13px;text-align:center;">
            <select class="flag-select" data-id="${s.id}" data-field="nea_type">
                <option value="N/A" ${(s.nea_type === 'Coursework' || s.nea_type === 'Speaking' || s.nea_type === 'Practical') ? '' : 'selected'}>N/A</option>
                <option value="Coursework" ${s.nea_type === 'Coursework' ? 'selected' : ''}>Coursework</option>
                <option value="Speaking" ${s.nea_type === 'Speaking' ? 'selected' : ''}>Speaking</option>
                <option value="Practical" ${s.nea_type === 'Practical' ? 'selected' : ''}>Practical</option>
            </select>
        </td>
        <td style="padding:6px 13px;">
            <div style="display:flex;align-items:center;gap:5px;">
                <span style="color:#555;font-size:12px;">&#163;</span>
                <input type="number" min="0" step="0.01" class="nea-fee-input amount-input" data-id="${s.id}" value="${s.nea_fee !== null && s.nea_fee !== undefined ? parseFloat(s.nea_fee).toFixed(2) : ''}" placeholder="0.00" title="Fee charged when candidate selects Frobel's NEA support" />
                <button type="button" class="save-nea-fee-btn save-amount-btn" data-id="${s.id}" title="Save NEA fee"><i class="fas fa-save"></i><span>Save</span></button>
            </div>
        </td>
        <td style="padding:6px 13px;">
            <div style="display:flex;align-items:center;gap:5px;">
                <span style="color:#555;font-size:12px;">&#163;</span>
                <input type="number" min="0" step="0.01" class="practical-fee-input amount-input" data-id="${s.id}" value="${s.practical_fee !== null && s.practical_fee !== undefined ? parseFloat(s.practical_fee).toFixed(2) : ''}" placeholder="0.00" title="Fee charged when candidate selects Buy Practical Endorsement" />
                <button type="button" class="save-practical-fee-btn save-amount-btn" data-id="${s.id}" title="Save Practical Endorsement fee"><i class="fas fa-save"></i><span>Save</span></button>
            </div>
        </td>
        <td style="padding:8px 13px;text-align:center;">
            <div style="display:flex;gap:5px;justify-content:center;">
                <button type="button" class="btn-edit" onclick="openEditModal(${s.id})" title="Edit"><i class="fas fa-pen"></i></button>
                <button type="button" class="btn-del" onclick="openDeleteModal(${s.id})" title="Delete"><i class="fas fa-trash"></i></button>
            </div>
        </td>`;

    tr.querySelector('.save-amount-btn:not(.save-nea-fee-btn)').addEventListener('click', () => saveAmount(s.id));
    tr.querySelector('.amount-input:not(.nea-fee-input)').addEventListener('keydown', e => {
        if (e.key === 'Enter') { e.preventDefault(); saveAmount(s.id); }
    });
    tr.querySelector('.save-nea-fee-btn').addEventListener('click', () => saveNeaFee(s.id));
    tr.querySelector('.nea-fee-input').addEventListener('keydown', e => {
        if (e.key === 'Enter') { e.preventDefault(); saveNeaFee(s.id); }
    });
    tr.querySelector('.save-practical-fee-btn').addEventListener('click', () => savePracticalFee(s.id));
    tr.querySelector('.practical-fee-input').addEventListener('keydown', e => {
        if (e.key === 'Enter') { e.preventDefault(); savePracticalFee(s.id); }
    });
    return tr;
}

function appendRow(subject) {
    const tbody = document.getElementById('subjectsBody');
    const emptyRow = document.getElementById('emptyRow');
    if (emptyRow) emptyRow.remove();
    const isEven = tbody.querySelectorAll('tr').length % 2 === 0;
    tbody.appendChild(buildRow(subject, isEven));
    updateCount(1);
}

function updateRow(subject) {
    const tbody = document.getElementById('subjectsBody');
    const existing = tbody.querySelector(`tr[data-id="${subject.id}"]`);
    if (!existing) return;
    const isEven = existing.style.background === 'rgb(255, 255, 255)';
    const newRow  = buildRow(subject, isEven);
    tbody.replaceChild(newRow, existing);
}

function removeRow(id) {
    const tr = document.querySelector(`tr[data-id="${id}"]`);
    if (tr) tr.remove();
    document.querySelectorAll('#subjectsBody tr').forEach((r, i) => {
        r.style.background = i % 2 === 0 ? '#fff' : '#f8f9fa';
    });
    updateCount(-1);
    if (document.querySelectorAll('#subjectsBody tr').length === 0) {
        const empty = document.createElement('tr');
        empty.id = 'emptyRow';
        empty.innerHTML = `<td colspan="12" style="padding:30px;text-align:center;color:#888;">
            <i class="fas fa-inbox fa-2x" style="display:block;margin-bottom:8px;color:#ccc;"></i>No subjects found.</td>`;
        document.getElementById('subjectsBody').appendChild(empty);
    }
}

function updateCount(delta) {
    const el = document.getElementById('rowCount');
    if (el) el.textContent = parseInt(el.textContent) + delta;
}

// ── Inline Amount Save ───────────────────────────────────────────────────────
function saveAmount(id) {
    const input = document.querySelector(`.amount-input[data-id="${id}"]`);
    const btn   = document.querySelector(`.save-amount-btn[data-id="${id}"]`);
    const amount = input.value.trim();
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Saving...</span>';

    fetch(`${baseUrl}/${id}/amount`, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        body: JSON.stringify({ amount: amount === '' ? null : amount }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            if (data.amount !== null) input.value = parseFloat(data.amount).toFixed(2);
            if (rowData[id]) rowData[id].amount = data.amount;
            input.style.borderColor = '#28a745';
            setTimeout(() => input.style.borderColor = '#ced4da', 1500);
            showToast('Amount saved.');
        } else {
            showToast('Failed to save amount.', 'error');
        }
    })
    .catch(() => showToast('Network error.', 'error'))
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save"></i><span>Save</span>';
    });
}

document.querySelectorAll('.save-amount-btn:not(.save-nea-fee-btn):not(.save-practical-fee-btn)').forEach(btn => {
    btn.addEventListener('click', () => saveAmount(btn.dataset.id));
});
document.querySelectorAll('.amount-input:not(.nea-fee-input):not(.practical-fee-input)').forEach(input => {
    input.addEventListener('keydown', e => {
        if (e.key === 'Enter') { e.preventDefault(); saveAmount(input.dataset.id); }
    });
});

function saveNeaFee(id) {
    const input = document.querySelector(`.nea-fee-input[data-id="${id}"]`);
    const btn = document.querySelector(`.save-nea-fee-btn[data-id="${id}"]`);
    const fee = input.value.trim();
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Saving...</span>';

    fetch(`${baseUrl}/${id}/nea-fee`, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        body: JSON.stringify({ nea_fee: fee === '' ? null : fee }),
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) throw new Error('Unable to save NEA fee.');
        input.value = data.nea_fee !== null ? parseFloat(data.nea_fee).toFixed(2) : '';
        if (rowData[id]) rowData[id].nea_fee = data.nea_fee !== null ? Number(data.nea_fee) : null;
        input.style.borderColor = '#28a745';
        setTimeout(() => input.style.borderColor = '#ced4da', 1500);
        showToast('NEA fee saved.');
    })
    .catch(error => showToast(error.message || 'Network error.', 'error'))
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save"></i><span>Save</span>';
    });
}

document.querySelectorAll('.save-nea-fee-btn').forEach(btn => {
    btn.addEventListener('click', () => saveNeaFee(btn.dataset.id));
});
document.querySelectorAll('.nea-fee-input').forEach(input => {
    input.addEventListener('keydown', e => {
        if (e.key === 'Enter') { e.preventDefault(); saveNeaFee(input.dataset.id); }
    });
});

function savePracticalFee(id) {
    const input = document.querySelector(`.practical-fee-input[data-id="${id}"]`);
    const btn   = document.querySelector(`.save-practical-fee-btn[data-id="${id}"]`);
    const fee   = input.value.trim();
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Saving...</span>';

    fetch(`${baseUrl}/${id}/practical-fee`, {
        method:  'PATCH',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        body:    JSON.stringify({ practical_endorsement_fee: fee === '' ? null : fee }),
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) throw new Error('Unable to save Practical Endorsement fee.');
        input.value = data.practical_endorsement_fee !== null ? parseFloat(data.practical_endorsement_fee).toFixed(2) : '';
        if (rowData[id]) rowData[id].practical_fee = data.practical_endorsement_fee !== null ? Number(data.practical_endorsement_fee) : null;
        input.style.borderColor = '#28a745';
        setTimeout(() => input.style.borderColor = '#ced4da', 1500);
        showToast('Practical Endorsement fee saved.');
    })
    .catch(error => showToast(error.message || 'Network error.', 'error'))
    .finally(() => {
        btn.disabled  = false;
        btn.innerHTML = '<i class="fas fa-save"></i><span>Save</span>';
    });
}

document.querySelectorAll('.save-practical-fee-btn').forEach(btn => {
    btn.addEventListener('click', () => savePracticalFee(btn.dataset.id));
});
document.querySelectorAll('.practical-fee-input').forEach(input => {
    input.addEventListener('keydown', e => {
        if (e.key === 'Enter') { e.preventDefault(); savePracticalFee(input.dataset.id); }
    });
});

// ── Inline Tier / NEA Save ───────────────────────────────────────────────────
function isALevelQual(q) {
    q = (q || '').toLowerCase();
    return q.includes('a level') || q.includes('a-level') || q.includes('as level') || q.includes('as-level');
}

function saveFlags(id, field, value) {
    const sel = document.querySelector(`.flag-select[data-id="${id}"][data-field="${field}"]`);
    if (sel) { sel.classList.add('saving'); sel.disabled = true; }

    const payload = field === 'has_tier'
        ? { has_tier: value === '1' ? 1 : 0 }
        : { nea_type: value };

    fetch(`${baseUrl}/${id}/flags`, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        body: JSON.stringify(payload),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            if (rowData[id]) {
                rowData[id].has_tier = data.has_tier;
                rowData[id].nea_type = data.nea_type;
            }
            const hasTierSel = document.querySelector(`.flag-select[data-id="${id}"][data-field="has_tier"]`);
            const neaSel     = document.querySelector(`.flag-select[data-id="${id}"][data-field="nea_type"]`);
            if (hasTierSel) hasTierSel.value = data.has_tier ? '1' : '0';
            if (neaSel)     neaSel.value     = data.nea_type;

            if (field === 'has_tier' && data.locked_tier) {
                showToast('A-Level / AS-Level cannot have tier.', 'error');
            } else {
                showToast(field === 'has_tier' ? 'Tier updated.' : 'NEA type updated.');
            }

            if (sel) {
                sel.classList.add('saved');
                setTimeout(() => sel.classList.remove('saved'), 1200);
            }
        } else {
            showToast('Failed to update.', 'error');
        }
    })
    .catch(() => showToast('Network error.', 'error'))
    .finally(() => {
        if (sel) {
            sel.classList.remove('saving');
            // A-Level / AS-Level tier stays locked
            sel.disabled = (field === 'has_tier' && isALevelQual(rowData[id] && rowData[id].qualification));
        }
    });
}

// Delegated change handler — covers server-rendered rows and rows added via JS.
document.getElementById('subjectsBody').addEventListener('change', e => {
    const sel = e.target.closest('.flag-select');
    if (!sel) return;
    saveFlags(sel.dataset.id, sel.dataset.field, sel.value);
});

// ── Filter cascade dropdowns ─────────────────────────────────────────────────
const boardSelect = document.getElementById('boardSelect');
const qualSelect  = document.getElementById('qualSelect');

function updateQualDropdown(board, keep) {
    qualSelect.innerHTML = '<option value="">-- All Qualifications --</option>';
    let list;
    if (board && boardQualMap[board]) list = boardQualMap[board];
    else list = Array.from(new Set(Object.values(boardQualMap).flat())).sort();
    list.forEach(q => {
        const o = new Option(q, q, false, q === keep);
        qualSelect.add(o);
    });
}

updateQualDropdown(filterBoard, filterQual);

boardSelect.addEventListener('change', function () {
    updateQualDropdown(this.value, '');
    document.getElementById('filterForm').submit();
});
qualSelect.addEventListener('change', () => document.getElementById('filterForm').submit());
document.getElementById('codeInput').addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); document.getElementById('filterForm').submit(); }
});

// ── Bulk Delete Logic ────────────────────────────────────────────────────────
const selectAllCb = document.getElementById('selectAllCb');

function getCheckedIds() {
    return Array.from(document.querySelectorAll('#subjectsBody .row-cb:checked'))
                .map(cb => parseInt(cb.value));
}

function syncBulkBar() {
    const ids    = getCheckedIds();
    const count  = ids.length;
    const bar    = document.getElementById('bulkBar');
    document.getElementById('bulkCount').textContent = count;
    if (count > 0) bar.classList.add('visible');
    else           bar.classList.remove('visible');

    // Sync select-all checkbox state
    const all = document.querySelectorAll('#subjectsBody .row-cb');
    if (all.length === 0) {
        selectAllCb.checked       = false;
        selectAllCb.indeterminate = false;
    } else if (count === 0) {
        selectAllCb.checked       = false;
        selectAllCb.indeterminate = false;
    } else if (count === all.length) {
        selectAllCb.checked       = true;
        selectAllCb.indeterminate = false;
    } else {
        selectAllCb.checked       = false;
        selectAllCb.indeterminate = true;
    }
}

// Select-all toggle
selectAllCb.addEventListener('change', function () {
    document.querySelectorAll('#subjectsBody .row-cb').forEach(cb => {
        cb.checked = this.checked;
    });
    syncBulkBar();
});

// Individual row checkbox — use event delegation so dynamically added rows work
document.getElementById('subjectsBody').addEventListener('change', function (e) {
    if (e.target.classList.contains('row-cb')) syncBulkBar();
});

function clearSelection() {
    document.querySelectorAll('#subjectsBody .row-cb').forEach(cb => cb.checked = false);
    selectAllCb.checked       = false;
    selectAllCb.indeterminate = false;
    document.getElementById('bulkBar').classList.remove('visible');
}

function confirmBulkDelete() {
    const ids = getCheckedIds();
    if (ids.length === 0) return;

    if (!confirm(`Delete ${ids.length} selected subject(s)? This cannot be undone.`)) return;

    const bar = document.querySelector('#bulkBar .btn-bulk-del');
    bar.disabled    = true;
    bar.innerHTML   = '<i class="fas fa-spinner fa-spin"></i> Deleting…';

    fetch('{{ route("admin.subjects-fees.bulk-delete") }}', {
        method:  'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept':       'application/json',
        },
        body: JSON.stringify({ ids }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            ids.forEach(id => removeRow(id));
            clearSelection();
            showToast(`${data.deleted} subject(s) deleted successfully.`);
        } else {
            showToast('Bulk delete failed.', 'error');
        }
    })
    .catch(() => showToast('Network error.', 'error'))
    .finally(() => {
        bar.disabled  = false;
        bar.innerHTML = '<i class="fas fa-trash"></i> Delete Selected';
    });
}

// Escape key closes active modal
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.os-overlay.active').forEach(ov => ov.classList.remove('active'));
    }
});

// ── Mock Exam Fee inline edit (reused partial) ───────────────────────────────
const origFee    = {};
const origActive = {};

function startEdit(id) {
    origFee[id]    = document.querySelector('.fee-input-'    + id).value;
    origActive[id] = document.querySelector('.active-input-' + id).checked;

    document.querySelector('.fee-display-' + id).style.display  = 'none';
    document.querySelector('.fee-input-'   + id).style.display  = 'inline-block';
    document.querySelector('.active-badge-'+ id).style.display  = 'none';
    document.querySelector('.active-input-'+ id).style.display  = 'inline-block';

    document.getElementById('edit-btn-'   + id).style.display   = 'none';
    document.getElementById('save-btn-'   + id).style.display   = 'inline-block';
    document.getElementById('cancel-btn-' + id).style.display   = 'inline-block';
}

function cancelEdit(id) {
    document.querySelector('.fee-display-' + id).style.display  = 'inline';
    document.querySelector('.fee-input-'   + id).style.display  = 'none';
    document.querySelector('.active-badge-'+ id).style.display  = 'inline';
    document.querySelector('.active-input-'+ id).style.display  = 'none';

    document.getElementById('edit-btn-'   + id).style.display   = 'inline-block';
    document.getElementById('save-btn-'   + id).style.display   = 'none';
    document.getElementById('cancel-btn-' + id).style.display   = 'none';
}

function saveRow(id) {
    const fee      = document.querySelector('.fee-input-'   + id).value;
    const isActive = document.querySelector('.active-input-'+ id).checked ? 1 : 0;

    fetch('/admin/addon-fees/' + id, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
        },
        body: JSON.stringify({ fee: fee, is_active: isActive }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const feeFloat = parseFloat(fee).toFixed(2);
            document.querySelector('.fee-display-' + id).textContent = '£' + feeFloat;

            const badge = document.querySelector('.active-badge-' + id);
            badge.textContent      = isActive ? 'Active' : 'Inactive';
            badge.style.background = isActive ? '#d4edda' : '#f8d7da';
            badge.style.color      = isActive ? '#155724' : '#721c24';

            cancelEdit(id);

            const row = document.getElementById('row-' + id);
            row.style.background = '#d4edda';
            setTimeout(() => { row.style.background = ''; }, 1200);
        } else {
            showToast(data.message || 'Could not save.', 'error');
        }
    })
    .catch(() => showToast('Network error.', 'error'));
}
</script>
@endsection
