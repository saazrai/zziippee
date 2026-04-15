<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('question_usage_question', function (Blueprint $table) {
            $table->foreignId('question_id')
                ->constrained('questions')
                ->cascadeOnDelete();
            $table->foreignId('usage_id')
                ->constrained('question_usages')
                ->cascadeOnDelete();

            $table->primary(['question_id', 'usage_id']);
            $table->index(['usage_id', 'question_id']);
            $table->index(['question_id', 'usage_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_usage_question');
    }
};
