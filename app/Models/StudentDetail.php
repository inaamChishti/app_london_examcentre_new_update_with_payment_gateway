<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentDetail extends Model
{
    protected $fillable = [
        'student_id','current_domain',
        'surname', 'first_name', 'dob', 'gender', 'address_line1', 'address_line2', 'postcode',
        'uci_number','previously_taken_uk_exams',
        'contact_number', 'email', 'cc_email', 'emergency_contact', 'uln', 'medical_condition',
        'medical_condition_select',
        'access_arrangement', 'access_arrangement_explanation', 'access_arrangement_types',
        'practical_endorsement', 'entry_type',
        'course_work', 'course_work_uci', 'exam_board', 'course_type', 'subject_name',
        'subject_code', 'option_code', 'history_paper2', 'exams', 'tire', 'nea', 'photo_path', 'id_document_path',
        'supporting_documents_path', 'additional_docs_paths', 'student_request_id',
        'day','time', 'date' ,'duration','unit','exam_session','form_fill_date','sign','amount_received','receipt_path','referral',
        'need_predicted_grades','need_mock_exams',
        'mock_exam_addons','practical_endorsement_addons',
        'predicted_grades_addons',
        'result_sheet_paths','result_sheet_pending','result_sheet_email_confirmed',
        'details_confirmed','terms_accepted',
    ];

    protected $casts = [
        'access_arrangement_types' => 'array',
        'history_paper2' => 'array',
        'mock_exam_addons' => 'array',
        'practical_endorsement_addons' => 'array',
        'predicted_grades_addons' => 'array',
        'additional_docs_paths' => 'array',
        'result_sheet_paths' => 'array',
        'result_sheet_pending' => 'boolean',
        'result_sheet_email_confirmed' => 'boolean',
    ];

    public function studentRequest()
    {
        return $this->belongsTo(StudentRequest::class, 'student_request_id');
    }
}
