<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            // Unique candidate-facing reference, e.g. LEC-27-SUM-0042
            // (centre + session year + series code + per-session sequence).
            $table->string('registration_reference', 32)->nullable()->after('exam_session');
            $table->unique('registration_reference');
        });
    }

    public function down(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            $table->dropUnique(['registration_reference']);
            $table->dropColumn('registration_reference');
        });
    }
};
