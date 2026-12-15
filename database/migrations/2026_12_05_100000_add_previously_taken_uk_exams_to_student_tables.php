<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            $table->string('previously_taken_uk_exams')->nullable()->after('uci_number');
        });

        Schema::table('student_details', function (Blueprint $table) {
            $table->string('previously_taken_uk_exams')->nullable()->after('uci_number');
        });
    }

    public function down(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            $table->dropColumn('previously_taken_uk_exams');
        });

        Schema::table('student_details', function (Blueprint $table) {
            $table->dropColumn('previously_taken_uk_exams');
        });
    }
};
