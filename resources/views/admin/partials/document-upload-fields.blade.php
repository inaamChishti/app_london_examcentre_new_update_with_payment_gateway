<div class="mb-3">
    <label class="form-label fw-semibold">Photo (JPG, JPEG, PNG)</label>
    <input type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png">
    @if($record->photo_path)
        <small class="d-block mt-1">Current: <a href="{{ asset($record->photo_path) }}" target="_blank">View photo</a></small>
    @endif
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">ID Document (PDF/JPG/PNG)</label>
    <input type="file" name="id_document" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
    @if($record->id_document_path)
        <small class="d-block mt-1">Current: <a href="{{ asset($record->id_document_path) }}" target="_blank">View ID document</a></small>
    @endif
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Supporting Documents (multiple allowed)</label>
    <input type="file" name="supporting_documents[]" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" multiple>
    @php
        $supportingPaths = is_array($record->supporting_documents_path)
            ? $record->supporting_documents_path
            : (json_decode($record->supporting_documents_path ?? '', true) ?: (!empty($record->supporting_documents_path) ? [$record->supporting_documents_path] : []));
    @endphp
    @foreach($supportingPaths as $index => $path)
        <small class="d-block mt-1">Existing supporting file {{ $index + 1 }}: <a href="{{ asset($path) }}" target="_blank">View</a></small>
    @endforeach
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Additional Documents (multiple allowed)</label>
    <input type="file" name="additional_docs[]" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" multiple>
    @php
        $additionalPaths = is_array($record->additional_docs_paths)
            ? $record->additional_docs_paths
            : (json_decode($record->additional_docs_paths ?? '', true) ?: []);
    @endphp
    @foreach($additionalPaths as $index => $path)
        <small class="d-block mt-1">Existing additional file {{ $index + 1 }}: <a href="{{ asset($path) }}" target="_blank">View</a></small>
    @endforeach
</div>
<button type="submit" class="btn text-white" style="background:#F87A14;border:0;">Upload Documents</button>
