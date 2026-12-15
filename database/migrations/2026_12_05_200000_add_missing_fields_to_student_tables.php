<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Fields missing from BOTH tables
        Schema::table('student_requests', function (Blueprint $table) {
            $table->json('access_arrangement_types')->nullable()->after('access_arrangement_explanation');
            $table->string('medical_condition_select')->nullable()->after('medical_condition');
        });

        Schema::table('student_details', function (Blueprint $table) {
            $table->json('access_arrangement_types')->nullable()->after('access_arrangement_explanation');
            $table->string('medical_condition_select')->nullable()->after('medical_condition');
        });

        // Fields that exist in student_requests but missing from student_details
        Schema::table('student_details', function (Blueprint $table) {
            $table->json('history_paper2')->nullable()->after('option_code');
            $table->json('mock_exam_addons')->nullable()->after('need_mock_exams');
            $table->json('practical_endorsement_addons')->nullable()->after('mock_exam_addons');
        });
    }

    public function down(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            $table->dropColumn(['access_arrangement_types', 'medical_condition_select']);
        });

        Schema::table('student_details', function (Blueprint $table) {
            $table->dropColumn([
                'access_arrangement_types', 'medical_condition_select',
                'history_paper2', 'mock_exam_addons', 'practical_endorsement_addons',
            ]);
        });
    }
};
