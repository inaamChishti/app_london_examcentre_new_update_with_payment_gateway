@extends('layouts.app')

@section('content')
<div class="container-fluid" style="max-width:1450px;">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 style="font-weight:700;color:#252525;margin-bottom:6px;">Legacy Excel Import</h2>
            <p class="text-muted mb-0">Select and upload each Excel file separately. Each upload replaces only its matching table.</p>
        </div>
        <span class="badge" style="background:#fff1e6;color:#F87A14;padding:10px 14px;">7 individual uploads</span>
    </div>

    @if(session('single_import_summary'))
        <div class="alert alert-success">
            <strong>{{ session('single_import_summary.message') }}</strong>
            <div class="mt-1">
                Table: <code>{{ session('single_import_summary.table') }}</code> |
                File: {{ session('single_import_summary.file') }} |
                Rows inserted: <strong>{{ session('single_import_summary.rows') }}</strong>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Upload not completed.</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-2">Important instructions</h5>
            <ul class="mb-0 text-muted">
                <li>Choose the matching Excel file yourself for each table.</li>
                <li>Only the table on that row will be emptied and restored; the other six import tables will not be changed.</li>
                <li>Original <code>id</code>, foreign-key values, <code>created_at</code> and <code>updated_at</code> are preserved from the selected file.</li>
                <li>Upload in the order shown below. If a table depends on a parent table, the parent must already be imported.</li>
                <li>Do not re-upload a parent table after its child tables have been imported. Existing foreign-key constraints will block unsafe replacement.</li>
                <li>Take a database backup before starting. No upload has been performed by opening this page.</li>
            </ul>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <strong>Upload Excel files one by one</strong>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead style="background:#f8f9fa;">
                    <tr>
                        <th style="width:55px;">#</th>
                        <th>Target table</th>
                        <th>Expected source file</th>
                        <th style="min-width:360px;">Choose file and upload</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tables as $table => $expectedFile)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><code>{{ $table }}</code></td>
                            <td>{{ $expectedFile }}</td>
                            <td>
                                <form method="POST" action="{{ route('legacy-excel-import.upload', ['table' => $table]) }}" enctype="multipart/form-data" class="d-flex flex-wrap align-items-center" style="gap:8px;">
                                    @csrf
                                    <input type="file" name="excel_file" accept=".xlsx,.xls,.csv" required class="form-control-file" style="max-width:250px;">
                                    <button type="submit" class="btn text-white btn-sm" style="background:#F87A14;">
                                        <i class="fas fa-upload mr-1"></i> Upload {{ $table }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
