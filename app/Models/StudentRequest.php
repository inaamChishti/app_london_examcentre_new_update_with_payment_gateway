<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentRequest extends Model
{
    use HasFactory;
    protected $fillable = [
        'registration_reference',
        'offline_payment',
        'payment_slip_path',
        'current_domain',
        'surname',
        'first_name',
        'dob',
        'gender',
        'address_line1',
        'address_line2',
        'postcode',
        'uci_number',
        'previously_taken_uk_exams',
        'contact_number',
        'email',
        'emergency_contact',
        'uln',
        'medical_condition',
        'medical_condition_select',
        'access_arrangement',
        'access_arrangement_explanation',
        'access_arrangement_types',
        'practical_endorsement',
        'course_work',
        'course_work_uci',
        'exam_board',
        'course_type',
        'subject_name',
        'subject_code',
        'option_code',
        'history_paper2',
        'tire',
        'nea',
        'entry_type',
        'nea_type',
        'photo_path',
        'id_document_path',
        'supporting_documents_path',
        'additional_docs_paths',
        'is_approved',
        'exam_session',
        'signature',
        'form_filling_date',
        'need_predicted_grades',
        'need_mock_exams',
        'mock_exam_addons',
        'practical_endorsement_addons',
        'predicted_grades_addons',
        'result_sheet_paths',
        'result_sheet_pending',
        'result_sheet_email_confirmed',
        'details_confirmed',
        'terms_accepted',
    ];

    protected $casts = [
        'exam_board' => 'array',
        'course_type' => 'array',
        'subject_name' => 'array',
        'subject_code' => 'array',
        'option_code' => 'array',
        'history_paper2' => 'array',
        'tire' => 'array',
        'nea' => 'array',
        'entry_type' => 'array',
        'nea_type' => 'array',
        'additional_docs_paths' => 'array',
        'access_arrangement' => 'boolean',
        'access_arrangement_types' => 'array',
        'details_confirmed' => 'boolean',
        'terms_accepted' => 'boolean',
        'offline_payment' => 'boolean',
        'mock_exam_addons'              => 'array',
        'practical_endorsement_addons'  => 'array',
        'predicted_grades_addons'       => 'array',
        'result_sheet_paths'            => 'array',
        'result_sheet_pending'          => 'boolean',
        'result_sheet_email_confirmed'  => 'boolean',
    ];

    public function studentDetail()
    {
        return $this->hasOne(StudentDetail::class, 'student_request_id');
    }

    public function bookings()
    {
        return $this->hasMany(ExamBooking::class, 'student_request_id');
    }

    public function latestBooking()
    {
        return $this->hasOne(ExamBooking::class, 'student_request_id')->latestOfMany();
    }
}
