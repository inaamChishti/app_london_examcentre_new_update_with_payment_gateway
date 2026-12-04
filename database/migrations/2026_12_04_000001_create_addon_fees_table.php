<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('addon_fees', function (Blueprint $table) {
            $table->id();
            // Which add-on product this row configures
            $table->string('addon_type', 50)->default('mock_exam'); // mock_exam | predicted_grades | ucas_reference
            // Qualification group this fee applies to
            // Values: GCSE, IGCSE, AS, A-Level  (matches offered_subjects.qualification groups)
            $table->string('qualification_group', 50); // e.g. "GCSE", "IGCSE", "AS", "A-Level"
            // Human-readable label shown to candidate
            $table->string('label', 150);
            // Fee in pounds (decimal). NULL = "Price to be confirmed"
            $table->decimal('fee', 8, 2)->nullable();
            // Whether this add-on is currently offered
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['addon_type', 'qualification_group']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addon_fees');
    }
};
