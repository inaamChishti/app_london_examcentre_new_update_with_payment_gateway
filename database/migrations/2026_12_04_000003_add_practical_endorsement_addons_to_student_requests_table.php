<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            // JSON array — one entry per science subject that has practical endorsement selected.
            // Each entry: {
            //   "subject_index": 0,
            //   "addon_type": "practical_fee",
            //   "qualification_group": "A-Level",
            //   "subject_name": "Biology",
            //   "subject_code": "7402",
            //   "exam_board": "AQA",
            //   "nea_choice": "carry_forward" | "frobel_nea",
            //   "fee": 899.00   (null if carry_forward — no charge)
            // }
            $table->json('practical_endorsement_addons')->nullable()->after('mock_exam_addons');
        });
    }

    public function down(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            $table->dropColumn('practical_endorsement_addons');
        });
    }
};
