<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            $table->boolean('offline_payment')->default(false)->after('registration_reference');
            $table->string('payment_slip_path')->nullable()->after('offline_payment');
        });

        Schema::table('candidate_invoices', function (Blueprint $table) {
            // 'unpaid' = invoice generated, cash/bank transfer pending
            // 'paid'   = admin marked as received
            $table->string('invoice_status', 20)->default('unpaid')->after('payment_deadline');
            $table->timestamp('paid_at')->nullable()->after('invoice_status');
            $table->unsignedBigInteger('marked_paid_by')->nullable()->after('paid_at');
        });
    }

    public function down(): void
    {
        Schema::table('student_requests', function (Blueprint $table) {
            $table->dropColumn(['offline_payment', 'payment_slip_path']);
        });

        Schema::table('candidate_invoices', function (Blueprint $table) {
            $table->dropColumn(['invoice_status', 'paid_at', 'marked_paid_by']);
        });
    }
};
