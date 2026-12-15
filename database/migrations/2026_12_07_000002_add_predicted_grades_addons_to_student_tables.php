<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            $table->json('predicted_grades_addons')->nullable()->after('mock_exam_addons');
        });

        Schema::table('student_details', function (Blueprint $table) {
            $table->json('predicted_grades_addons')->nullable()->after('mock_exam_addons');
        });
    }

    public function down(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            $table->dropColumn('predicted_grades_addons');
        });

        Schema::table('student_details', function (Blueprint $table) {
            $table->dropColumn('predicted_grades_addons');
        });
    }
};
