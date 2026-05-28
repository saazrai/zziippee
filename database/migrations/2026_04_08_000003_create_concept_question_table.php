<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questionables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->unsignedBigInteger('questionable_id');
            $table->string('questionable_type');
            $table->tinyInteger('sort_order')->default(0);
            $table->tinyInteger('priority')->default(0);
            $table->boolean('is_core')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['question_id', 'questionable_type', 'questionable_id'], 'questionables_unique');
            $table->index(['questionable_type', 'questionable_id'], 'questionables_poly_index');
            $table->index('question_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questionables');
    }
};
