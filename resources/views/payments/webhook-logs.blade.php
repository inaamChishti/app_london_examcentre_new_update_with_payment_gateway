@extends('layouts.app')

@section('content')
<style>
    .pd-page{padding:20px}
    .pd-hero{background:linear-gradient(135deg,#F87A14,#d95f04);border-bottom:4px solid #1976D2;border-radius:12px;padding:16px 20px;color:#fff;box-shadow:0 8px 22px rgba(248,122,20,.18);margin-bottom:16px}
    .pd-hero h1{font-size:17px;font-weight:800;margin:0}.pd-hero p{font-size:11px;margin:4px 0 0;color:rgba(255,255,255,.9)}
    .pd-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-bottom:14px}
    .pd-stat,.pd-card{background:#fff;border:1px solid #eceef3;border-radius:11px;box-shadow:0 5px 16px rgba(18,38,63,.06)}
    .pd-stat{padding:12px 15px}.pd-stat span{font-size:10px;color:#858b9b;text-transform:uppercase;font-weight:700;letter-spacing:.4px}.pd-stat strong{display:block;color:#1f2437;font-size:20px;margin-top:3px}
    .pd-card{overflow:hidden}.pd-card-head{padding:12px 15px;background:linear-gradient(90deg,#fff6ee,#fff);border-left:4px solid #F87A14;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}
    .pd-card-head h2{font-size:13px;font-weight:800;margin:0;color:#1f2437}.pd-filter{display:flex;gap:6px;align-items:center;flex-wrap:nowrap}
    .pd-filter input{border:1px solid #d9deea;border-radius:6px;padding:5px 9px;font-size:12px;min-height:32px;width:200px}
    .pd-filter select{border:1px solid #d9deea;border-radius:6px;padding:5px 9px;font-size:12px;min-height:32px;width:160px}
    .pd-filter button{background:#1976D2;color:#fff;border:0;border-radius:6px;padding:5px 12px;font-size:12px;font-weight:700;white-space:nowrap;min-height:32px}
    .pd-table-wrap{overflow-x:auto}.pd-table{width:100%;border-collapse:collapse;font-size:11px;table-layout:fixed}
    .pd-table th{background:#f7f9fc;color:#697184;text-transform:uppercase;font-size:9px;letter-spacing:.35px;text-align:left;padding:9px 10px;border-bottom:1px solid #e9ecf2;white-space:nowrap}
    .pd-table td{padding:9px 10px;border-bottom:1px solid #f0f1f5;color:#40485a;vertical-align:middle;word-break:break-all;overflow-wrap:anywhere}
    .pd-table th:nth-child(1){width:7%}.pd-table th:nth-child(2){width:14%}.pd-table th:nth-child(3){width:7%}
    .pd-table th:nth-child(4){width:10%}.pd-table th:nth-child(5){width:5%}.pd-table th:nth-child(6){width:10%}
    .pd-table th:nth-child(7){width:8%}.pd-table th:nth-child(8){width:7%}.pd-table th:nth-child(9){width:23%}.pd-table th:nth-child(10){width:9%}
    .pd-table tr:hover td{background:#fffaf6}.pd-ref{font-weight:800;color:#1976D2}.pd-muted{color:#9298a6}
    .pd-badge{display:inline-block;border-radius:999px;padding:3px 8px;font-size:9px;font-weight:800;background:#eef1f7;color:#5d6575;white-space:nowrap;word-break:normal}
    .pd-badge.success{background:#e6f7ed;color:#16804a}.pd-badge.rejected_signature,.pd-badge.amount_mismatch,.pd-badge.invalid_payload{background:#fde9e9;color:#b42318}
    .pd-badge.not_paid{background:#fff3d8;color:#9b6500}.pd-empty{text-align:center!important;padding:28px!important;color:#9298a6!important}
    .pd-pagination{padding:12px 15px}.pd-detail summary{cursor:pointer;color:#1976D2;font-weight:700}.pd-detail pre{max-width:100%;max-height:220px;overflow:auto;white-space:pre-wrap;background:#f6f8fb;border-radius:6px;padding:9px;font-size:10px;margin:7px 0;word-break:break-all}
    @media(max-width:700px){.pd-page{padding:12px}.pd-stats{grid-template-columns:1fr}.pd-hero{padding:14px}}
</style>

<div class="container-fluid pd-page">
    <header class="pd-hero">
        <h1><i class="fas fa-plug me-2"></i>Stripe Webhook Logs</h1>
        <p>Stripe event deliveries, signature checks and processing outcomes</p>
    </header>

    <section class="pd-stats">
        <div class="pd-stat"><span>Total webhook events</span><strong>{{ number_format($totalLogs) }}</strong></div>
        <div class="pd-stat"><span>Successful</span><strong>{{ number_format($successfulLogs) }}</strong></div>
        <div class="pd-stat"><span>Rejected / mismatched</span><strong>{{ number_format($rejectedLogs) }}</strong></div>
    </section>

    <section class="pd-card">
        <div class="pd-card-head">
            <h2>Delivery Records <span class="pd-muted">({{ $logs->total() }} results)</span></h2>
            <form class="pd-filter" method="GET">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search event, ref or message">
                <select name="status">
                    <option value="">All outcomes</option>
                    @foreach(['success', 'rejected_signature', 'invalid_payload', 'amount_mismatch', 'ignored', 'not_paid', 'already_processed', 'booking_not_found'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                    @endforeach
                </select>
                <button type="submit"><i class="fas fa-filter me-1"></i>Filter</button>
            </form>
        </div>
        <div class="pd-table-wrap">
            <table class="pd-table">
                <thead>
                    <tr>
                        <th>Event</th><th>Type</th><th>Signature</th><th>Outcome</th><th>HTTP</th>
                        <th>Booking Reference</th><th>Payment</th><th>Amount</th><th>Message / Payload</th><th>Received</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td><span class="pd-ref">#{{ $log->id }}</span><br><span class="pd-muted">{{ $log->event_id ?: 'No event ID' }}</span></td>
                            <td>{{ $log->event_type ?: '—' }}</td>
                            <td><span class="pd-badge {{ $log->signature_valid ? 'success' : 'rejected_signature' }}">{{ $log->signature_valid ? 'Valid' : 'Invalid' }}</span></td>
                            <td><span class="pd-badge {{ $log->status }}">{{ ucwords(str_replace('_', ' ', $log->status)) }}</span></td>
                            <td><span class="pd-badge {{ (int) $log->http_status === 200 ? 'success' : 'rejected_signature' }}">{{ $log->http_status ?: '—' }}</span></td>
                            <td>{{ $log->booking_reference ?: '—' }}</td>
                            <td>{{ $log->payment_status ?: '—' }}</td>
                            <td>{{ $log->amount_total ? '£' . number_format($log->amount_total / 100, 2) : '—' }} {{ strtoupper($log->currency ?? '') }}</td>
                            <td>
                                {{ $log->message ?: '—' }}
                                @if($log->payload)
                                    <details class="pd-detail">
                                        <summary>View event payload</summary>
                                        <pre>{{ json_encode($log->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                    </details>
                                @endif
                            </td>
                            <td>{{ $log->created_at?->format('d M Y, H:i:s') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td class="pd-empty" colspan="10">No webhook delivery logs found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
            <div class="pd-pagination">{{ $logs->links() }}</div>
        @endif
    </section>
</div>
@endsection
