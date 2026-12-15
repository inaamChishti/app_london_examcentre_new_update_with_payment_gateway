<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            $table->json('result_sheet_paths')->nullable()->after('practical_endorsement_addons');
            $table->boolean('result_sheet_pending')->default(false)->after('result_sheet_paths');
            $table->boolean('result_sheet_email_confirmed')->default(false)->after('result_sheet_pending');
        });

        Schema::table('student_details', function (Blueprint $table) {
            $table->json('result_sheet_paths')->nullable()->after('practical_endorsement_addons');
            $table->boolean('result_sheet_pending')->default(false)->after('result_sheet_paths');
            $table->boolean('result_sheet_email_confirmed')->default(false)->after('result_sheet_pending');
        });
    }

    public function down(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            $table->dropColumn(['result_sheet_paths', 'result_sheet_pending', 'result_sheet_email_confirmed']);
        });

        Schema::table('student_details', function (Blueprint $table) {
            $table->dropColumn(['result_sheet_paths', 'result_sheet_pending', 'result_sheet_email_confirmed']);
        });
    }
};
