<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            $table->boolean('details_confirmed')->default(false)->after('need_mock_exams');
            $table->boolean('terms_accepted')->default(false)->after('details_confirmed');
        });

        Schema::table('student_details', function (Blueprint $table) {
            $table->boolean('details_confirmed')->default(false)->after('need_mock_exams');
            $table->boolean('terms_accepted')->default(false)->after('details_confirmed');
        });
    }

    public function down(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            $table->dropColumn(['details_confirmed', 'terms_accepted']);
        });

        Schema::table('student_details', function (Blueprint $table) {
            $table->dropColumn(['details_confirmed', 'terms_accepted']);
        });
    }
};
