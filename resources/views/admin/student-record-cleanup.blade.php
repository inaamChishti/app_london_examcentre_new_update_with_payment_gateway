<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Record Cleanup</title>
<style>
body{font-family:Arial,sans-serif;background:#f5f6f8;color:#222;margin:0;padding:24px}.wrap{max-width:1500px;margin:auto}.panel{background:#fff;border:1px solid #ddd;border-radius:8px;padding:20px;margin-bottom:20px}h2{margin:0 0 8px}.muted{color:#666;font-size:13px}.table-wrap{overflow:auto;margin-top:12px}table{border-collapse:collapse;width:100%;font-size:13px}th,td{border:1px solid #ddd;padding:9px;text-align:left;vertical-align:top;max-width:280px;overflow-wrap:anywhere}th{background:#f0f1f2;white-space:nowrap}.delete{background:#c9302c;color:#fff;border:0;border-radius:4px;padding:7px 12px;cursor:pointer}.delete:hover{background:#a92320}.count{display:inline-block;background:#eee;border-radius:12px;padding:3px 9px;margin-left:8px}.warning{background:#fff6e8;border-left:4px solid #F87A14;padding:12px;margin:14px 0}.empty{color:#777;padding:14px}
</style>
</head>
<body><div class="wrap">
<div class="panel"><h2>Student Record Cleanup — Student ID: {{ $studentId }}</h2><div class="muted">Each row has its own delete action. Only the selected row will be deleted. This action cannot be undone.</div><div class="warning"><strong>Important:</strong> Delete related records first. Keep the Student Details row until the end because it links to the Student Request. Referral entries may be shared by other students; delete only if no longer needed.</div>
<a href="{{ url('/modify-approved-student/'.$studentId) }}">Open approved student page</a>
@if(session('status'))<p style="color:#176b2c;font-weight:600">{{ session('status') }}</p>@endif
</div>
@foreach($records as $table => $rows)
<div class="panel"><h3>{{ $table }} <span class="count">{{ $rows->count() }} record(s)</span></h3>
@if($rows->isEmpty())<div class="empty">No related records found.</div>@else
<div class="table-wrap"><table><thead><tr>@foreach(array_keys((array)$rows->first()) as $column)<th>{{ $column }}</th>@endforeach<th>Action</th></tr></thead><tbody>
@foreach($rows as $row)<tr>@foreach((array)$row as $value)<td>{{ is_array($value) || is_object($value) ? json_encode($value) : (is_null($value) ? '—' : $value) }}</td>@endforeach<td><form method="POST" action="{{ route('admin.student-record-cleanup.delete', [$studentId, $table, $row->id]) }}" onsubmit="return confirm('Delete this one row from {{ $table }}? This cannot be undone.');">@csrf<button type="submit" class="delete">Delete this row</button></form></td></tr>@endforeach
</tbody></table></div>@endif</div>
@endforeach
</div></body></html>
