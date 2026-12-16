<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('offered_subjects', 'practical_endorsement_fee')) {
            Schema::table('offered_subjects', function (Blueprint $table) {
                $table->decimal('practical_endorsement_fee', 10, 2)->nullable()->after('nea_fee');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('offered_subjects', 'practical_endorsement_fee')) {
            Schema::table('offered_subjects', function (Blueprint $table) {
                $table->dropColumn('practical_endorsement_fee');
            });
        }
    }
};
