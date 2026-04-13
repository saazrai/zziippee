<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('payment_gateway');
            $table->string('gateway_order_id')->nullable();
            $table->string('gateway_payment_id')->nullable();
            $table->string('gateway_signature')->nullable();
            $table->decimal('amount', 10, 2);
            $table->decimal('refunded_amount', 10, 2)->default(0);
            $table->string('currency_code', 3)->default('USD');
            $table->string('status', 20)->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->json('response_data')->nullable();
            $table->string('webhook_event_id', 64)->nullable()->unique();
            $table->timestamp('webhook_processed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['order_id', 'status']);
            $table->index('payment_gateway');
            $table->index('gateway_order_id');
            $table->index('gateway_payment_id');
            $table->index('paid_at');
            $table->index('status');
            $table->index(['status', 'created_at']);
            $table->index('deleted_at');
            $table->unique(['payment_gateway', 'gateway_payment_id'], 'payments_gateway_payment_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
