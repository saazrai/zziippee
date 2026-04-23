<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_gateway_settings', function (Blueprint $table) {
            $table->id();
            $table->string('gateway', 32)->unique(); // razorpay, stripe, paypal
            $table->boolean('is_enabled')->default(false);
            $table->boolean('is_default')->default(false);
            $table->enum('mode', ['sandbox', 'live'])->default('sandbox');
            $table->text('credentials')->nullable(); // encrypted JSON
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('payment_gateway_settings');
    }
};
