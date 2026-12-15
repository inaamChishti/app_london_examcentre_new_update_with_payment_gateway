<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('offered_subjects', 'nea_fee')) {
            Schema::table('offered_subjects', function (Blueprint $table) {
                $table->decimal('nea_fee', 10, 2)->nullable()->after('nea_type');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('offered_subjects', 'nea_fee')) {
            Schema::table('offered_subjects', function (Blueprint $table) {
                $table->dropColumn('nea_fee');
            });
        }
    }
};
