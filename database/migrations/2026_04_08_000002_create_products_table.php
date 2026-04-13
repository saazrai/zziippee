<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('short_description', 500)->nullable();
            $table->text('description')->nullable();
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->unsignedInteger('duration_days')->nullable()
                ->comment('Access duration in days; null = lifetime access');
            $table->enum('access_type', ['lifetime', 'subscription', 'limited'])
                ->default('lifetime')
                ->comment('Lifetime = no expiry, Subscription = auto-renewal possible, Limited = one-time access');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['course_id', 'is_active']);
            $table->index('is_active', 'products_is_active_index');
        });

        Schema::create('product_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('currency_code', 3)->default('USD');
            $table->string('plan')->default('lifetime')->comment('e.g. monthly, annual, lifetime');
            $table->unsignedSmallInteger('duration')->nullable()->comment('Duration in months; null = lifetime');
            $table->decimal('price', 10, 2);
            $table->unsignedTinyInteger('discount_percent')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['product_id', 'currency_code', 'is_active']);
            $table->unique(
                ['product_id', 'plan', 'duration', 'currency_code'],
                'product_prices_unique_plan'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_prices');
        Schema::dropIfExists('products');
    }
};
