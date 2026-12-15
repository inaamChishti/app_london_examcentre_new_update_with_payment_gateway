<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            // Per-subject NEA type snapshot taken from offered_subjects.nea_type at submission time.
            // Values: 'N/A' | 'Coursework' | 'Speaking'
            // Stored as JSON array parallel to exam_board[], subject_name[] etc.
            // e.g. ["N/A", "Speaking", "Coursework"]
            $table->json('nea_type')->nullable()->after('nea');
        });
    }

    public function down(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            $table->dropColumn('nea_type');
        });
    }
};
