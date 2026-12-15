<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offered_subjects', function (Blueprint $table) {
            // Whether the candidate must pick Foundation / Higher tier for this subject.
            // Always forced to 0 for A-Level and AS-Level in application logic.
            if (!\Schema::hasColumn('offered_subjects', 'has_tier')) {
                $table->tinyInteger('has_tier')->default(0)->after('amount');
            }

            // NEA component type for this subject: 'N/A', 'Coursework', or 'Speaking'
            if (!\Schema::hasColumn('offered_subjects', 'nea_type')) {
                $table->string('nea_type', 20)->default('N/A')->after('has_tier');
            }
        });
    }

    public function down(): void
    {
        Schema::table('offered_subjects', function (Blueprint $table) {
            $table->dropColumn(['has_tier', 'nea_type']);
        });
    }
};
