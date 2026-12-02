<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('option_codes', function (Blueprint $table) {
            $table->id();
            $table->text('specification_code')->nullable();
            $table->text('entry_code')->nullable();
            $table->text('gcse_subject')->nullable();
            $table->text('paper_component')->nullable();
            $table->text('component_code')->nullable();
            $table->text('component_name')->nullable();
            $table->text('component_type')->nullable();
            $table->text('selection_group')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('option_codes');
    }
};
