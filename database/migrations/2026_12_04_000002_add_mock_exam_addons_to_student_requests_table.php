<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            // JSON array — one entry per subject that has mock exam selected.
            // Each entry: { "subject_index": 0, "addon_type": "mock_exam", "qualification_group": "GCSE", "fee": 140.00 }
            $table->json('mock_exam_addons')->nullable()->after('need_mock_exams');
        });
    }

    public function down(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            $table->dropColumn('mock_exam_addons');
        });
    }
};
