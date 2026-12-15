<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stripe_webhook_logs', function (Blueprint $table) {
            $table->id();
            $table->string('event_id')->nullable()->index();
            $table->string('event_type')->nullable()->index();
            $table->boolean('signature_valid')->default(false);
            $table->string('status', 40)->index();
            $table->unsignedSmallInteger('http_status')->nullable();
            $table->string('booking_reference', 40)->nullable()->index();
            $table->string('payment_status', 40)->nullable();
            $table->unsignedInteger('amount_total')->nullable();
            $table->char('currency', 3)->nullable();
            $table->text('message')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stripe_webhook_logs');
    }
};
