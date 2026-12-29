<?php

namespace App\Http\Controllers;

use App\Models\StudentDetail;
use App\Models\StudentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DocumentUploadController extends Controller
{
    private const REQUEST_ID = 180;
    private const STUDENT_ID = 1023;

    public function index()
    {
        $studentRequest = StudentRequest::find(self::REQUEST_ID);
        $studentDetail = StudentDetail::where('student_id', self::STUDENT_ID)
            ->where('exam_session', session('current_session'))
            ->first();

        if (!$studentDetail) {
            $studentDetail = StudentDetail::where('student_id', self::STUDENT_ID)->orderByDesc('id')->first();
        }

        return view('admin.document-uploads', compact('studentRequest', 'studentDetail'));
    }

    public function store(Request $request, string $recordType, int $recordId)
    {
        abort_unless(
            ($recordType === 'request' && $recordId === self::REQUEST_ID)
            || ($recordType === 'student' && $recordId === self::STUDENT_ID),
            404
        );

        $request->validate([
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'id_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'supporting_documents' => 'nullable|array',
            'supporting_documents.*' => 'file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
            'additional_docs' => 'nullable|array',
            'additional_docs.*' => 'file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ]);

        if (!$request->hasFile('photo') && !$request->hasFile('id_document')
            && !$request->hasFile('supporting_documents') && !$request->hasFile('additional_docs')) {
            return back()->withErrors(['documents' => 'Select at least one document to upload.']);
        }

        $basePath = public_path('studentDocs');
        if (!is_dir($basePath)) {
            mkdir($basePath, 0755, true);
        }

        $record = $recordType === 'request'
            ? StudentRequest::findOrFail($recordId)
            : StudentDetail::where('student_id', $recordId)
                ->where('exam_session', session('current_session'))
                ->first();

        if ($recordType === 'student' && !$record) {
            $record = StudentDetail::where('student_id', $recordId)->orderByDesc('id')->firstOrFail();
        }

        $updates = [];
        foreach (['photo' => 'photo_path', 'id_document' => 'id_document_path'] as $input => $column) {
            if ($request->hasFile($input)) {
                $file = $request->file($input);
                $name = $input . '_' . Str::uuid() . '.' . strtolower($file->getClientOriginalExtension());
                $file->move($basePath, $name);
                $updates[$column] = 'studentDocs/' . $name;
            }
        }

        foreach (['supporting_documents' => 'supporting_documents_path', 'additional_docs' => 'additional_docs_paths'] as $input => $column) {
            if ($request->hasFile($input)) {
                $existing = $this->decodePaths($record->{$column} ?? null);
                foreach ((array) $request->file($input) as $file) {
                    if (!$file) continue;
                    $name = ($input === 'additional_docs' ? 'additional_' : 'support_')
                        . Str::uuid() . '.' . strtolower($file->getClientOriginalExtension());
                    $file->move($basePath, $name);
                    $existing[] = 'studentDocs/' . $name;
                }
                $updates[$column] = json_encode(array_values($existing));
            }
        }

        DB::transaction(function () use ($recordType, $recordId, $record, $updates) {
            if ($recordType === 'request') {
                StudentRequest::whereKey($recordId)->update($updates);
            } else {
                // Student documents are shared across the student's exam rows.
                StudentDetail::where('student_id', $recordId)->update($updates);
            }
        });

        return redirect()->route('admin.document-uploads')
            ->with('success', 'Documents uploaded and database paths updated successfully.');
    }

    private function decodePaths($value): array
    {
        if (is_array($value)) return $value;
        if (!$value) return [];
        $decoded = json_decode((string) $value, true);
        return is_array($decoded) ? $decoded : [(string) $value];
    }
}
