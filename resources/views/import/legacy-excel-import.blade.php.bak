@extends('layouts.app')

@section('content')
@php
    $hasMissingExternalReferences = collect($externalDependencies)->contains(fn($dep) => count($dep['missing']) > 0);
    $hasValidationErrors = collect($report)->contains(fn($item) => $item['status'] !== 'Ready');
@endphp
<div class="container-fluid" style="max-width:1500px;">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 style="font-weight:700;color:#252525;margin-bottom:6px;">Legacy Excel Data Replacement</h2>
            <p class="text-muted mb-0">Clear junk records from the seven selected tables and restore the original Excel data with its IDs and timestamps.</p>
        </div>
        <span class="badge" style="background:#fff1e6;color:#F87A14;padding:10px 14px;">7 source files</span>
    </div>

    @if(session('import_summary'))
        <div class="alert alert-success">
            <strong>Excel data restored successfully.</strong>
            <div class="table-responsive mt-2">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Table</th><th>Excel rows</th><th>Inserted</th></tr></thead>
                    <tbody>
                    @foreach(session('import_summary') as $table => $item)
                        <tr><td>{{ $table }}</td><td>{{ $item['sheet_rows'] }}</td><td>{{ $item['inserted'] }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Replacement not completed.</strong>
            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex align-items-start">
                <i class="fas fa-shield-alt mr-3" style="font-size:24px;color:#F87A14;"></i>
                <div>
                    <h5 class="mb-1">Replacement scope</h5>
                    <p class="text-muted mb-0">Only these seven tables are cleared and re-imported. No table structure or migrations are changed. Other tables are not deleted or truncated. Original primary keys, foreign-key values, created_at and updated_at are imported from Excel.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3"><strong>Excel files and target tables</strong></div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background:#f8f9fa;">
                    <tr><th>Excel file</th><th>Target table</th><th class="text-right">Excel rows</th><th class="text-right">Columns</th><th class="text-right">Current matching IDs</th><th class="text-right">IDs not currently present</th><th>Status</th></tr>
                </thead>
                <tbody>
                @foreach($report as $table => $item)
                    <tr>
                        <td>{{ $item['file'] }}</td>
                        <td><code>{{ $table }}</code></td>
                        <td class="text-right">{{ $item['rows'] }}</td>
                        <td class="text-right">{{ $item['columns'] }}</td>
                        <td class="text-right">{{ $item['existing'] }}</td>
                        <td class="text-right">{{ $item['new'] }}</td>
                        <td>
                            @if($item['status'] === 'Ready')
                                <span class="badge badge-success">Ready</span>
                            @else
                                <span class="badge badge-danger">{{ $item['status'] }}</span>
                            @endif
                        </td>
                    </tr>
                    @if($item['error'] || count($item['unknown_columns']) || count($item['missing_required']) || $item['duplicate_ids'] || count($item['foreign_key_issues']))
                        <tr><td colspan="7" class="small text-danger">
                            {{ $item['error'] }}
                            @if(count($item['unknown_columns'])) Unknown columns: {{ implode(', ', $item['unknown_columns']) }}. @endif
                            @if(count($item['missing_required'])) Missing required columns: {{ implode(', ', $item['missing_required']) }}. @endif
                            @if($item['duplicate_ids']) Duplicate IDs inside sheet: {{ $item['duplicate_ids'] }}. @endif
                            @if(count($item['foreign_key_issues'])) Foreign-key issues: {{ implode(', ', array_slice($item['foreign_key_issues'], 0, 8)) }}. @endif
                        </td></tr>
                    @endif
                    @if(count($item['reference_warnings']))
                        <tr><td colspan="7" class="small text-warning">Logical reference warnings (not enforced by a database FK): {{ implode(', ', $item['reference_warnings']) }}</td></tr>
                    @endif
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white py-3"><strong>Foreign-key dependencies from tables outside this import</strong></div>
        <div class="card-body">
            @if(count($externalDependencies))
                @foreach($externalDependencies as $dependency)
                    <div class="mb-2">
                        <strong>{{ $dependency['child_table'] }}.{{ $dependency['child_column'] }}</strong>
                        references <code>{{ $dependency['parent_table'] }}</code> — {{ $dependency['references'] }} existing references.
                        @if(count($dependency['missing']))
                            <div class="text-danger small">IDs absent from the Excel sheet: {{ implode(', ', array_slice($dependency['missing'], 0, 20)) }}</div>
                        @else
                            <div class="text-success small">All referenced IDs exist in the source Excel sheet.</div>
                        @endif
                    </div>
                @endforeach
                @if($hasMissingExternalReferences)
                    <div class="alert alert-danger mb-0 mt-3">Import is blocked because clearing the selected tables would leave foreign-key references pointing to IDs that are not restored. The other tables will not be modified.</div>
                @else
                    <div class="alert alert-warning mb-0 mt-3">These external records will be preserved. Their foreign-key IDs will continue to refer to the restored records with the same IDs.</div>
                @endif
            @else
                <p class="text-muted mb-0">No foreign-key references from outside the seven selected tables were found.</p>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body">
            <h5 class="mb-2">Clear and restore Excel data</h5>
            <p class="text-muted small">This operation empties only the seven listed tables, then inserts all rows from their matching Excel sheets. It does not merge, skip or overwrite individual IDs.</p>
            <div class="alert alert-warning small">
                <strong>Important:</strong> This permanently replaces the current records in these seven tables. A database transaction is used for the delete-and-insert operation. The next AUTO_INCREMENT value is set to maximum imported ID + 1. Take a database backup before running.
            </div>
            <form method="POST" action="{{ route('legacy-excel-import.run') }}" id="legacyImportForm">
                @csrf
                <input type="hidden" name="mode" value="replace">
                <div class="custom-control custom-checkbox mb-3">
                    <input class="custom-control-input" type="checkbox" name="confirm_import" value="1" id="confirmImport" required>
                    <label class="custom-control-label" for="confirmImport">I understand that existing data in these seven tables will be cleared and replaced by the Excel data.</label>
                </div>
                <button type="submit" class="btn text-white px-4" style="background:#F87A14;" id="importButton" {{ ($hasValidationErrors || $hasMissingExternalReferences) ? 'disabled' : '' }}>
                    <i class="fas fa-file-import mr-2"></i> Clear 7 Tables & Restore Excel Data
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('legacyImportForm')?.addEventListener('submit', function (e) {
    if (!window.confirm('This will clear all current records from the seven selected tables and restore the Excel rows with original IDs and timestamps. Other tables will not be cleared. Continue?')) {
        e.preventDefault();
    }
});
</script>
@endsection
