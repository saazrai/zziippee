<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the polymorphic pivot table for usages.
     * Supports questions, PBQs, study notes, and other content types.
     */
    public function up(): void
    {
        Schema::create('usageables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usage_id')
                ->constrained('usages')
                ->cascadeOnDelete();
            $table->unsignedBigInteger('usageable_id');
            $table->string('usageable_type');

            // Unique composite index
            $table->unique(['usage_id', 'usageable_id', 'usageable_type']);

            // Indexes for efficient lookups
            $table->index(['usageable_id', 'usageable_type']);
            $table->index(['usage_id', 'usageable_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usageables');
    }
};
