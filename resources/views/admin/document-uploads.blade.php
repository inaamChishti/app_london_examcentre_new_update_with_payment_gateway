@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <div>
            <h3 style="color:#263238;font-weight:700;">Student Document Uploads</h3>
            <p class="text-muted mb-0">Upload documents for the selected request and approved student.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header" style="background:#fff;border-bottom:2px solid #F87A14;">
                    <strong>Student Request #180</strong>
                </div>
                <div class="card-body">
                    @if($studentRequest)
                        <p><strong>Name:</strong> {{ $studentRequest->first_name }} {{ $studentRequest->surname }}</p>
                        <p><strong>Email:</strong> {{ $studentRequest->email }}</p>
                        <form method="POST" action="{{ route('admin.document-uploads.store', ['recordType' => 'request', 'recordId' => 180]) }}" enctype="multipart/form-data">
                            @csrf
                            @include('admin.partials.document-upload-fields', ['record' => $studentRequest, 'prefix' => 'request'])
                        </form>
                    @else
                        <div class="alert alert-warning mb-0">Request ID 180 is not present in the current local database/session. This card will work when that request exists in the database.</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header" style="background:#fff;border-bottom:2px solid #F87A14;">
                    <strong>Approved Student #1023</strong>
                </div>
                <div class="card-body">
                    @if($studentDetail)
                        <p><strong>Name:</strong> {{ $studentDetail->first_name }} {{ $studentDetail->surname }}</p>
                        <p><strong>Exam Session:</strong> {{ $studentDetail->exam_session }}</p>
                        <form method="POST" action="{{ route('admin.document-uploads.store', ['recordType' => 'student', 'recordId' => 1023]) }}" enctype="multipart/form-data">
                            @csrf
                            @include('admin.partials.document-upload-fields', ['record' => $studentDetail, 'prefix' => 'student'])
                        </form>
                    @else
                        <div class="alert alert-warning mb-0">Approved student ID 1023 was not found.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
