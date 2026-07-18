<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the assessment_responses table for storing user answers.
     */
    public function up(): void
    {
        Schema::create('assessment_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('assessment_id')->constrained()->cascadeOnDelete();

            // Polymorphic relationship to questions (Question, KnowledgeCheck, etc.)
            $table->string('questionable_type');
            $table->unsignedBigInteger('questionable_id');
            $table->index(['questionable_type', 'questionable_id']);

            // Response information
            $table->jsonb('selected_options')->nullable()
                ->comment('Array of selected answer option IDs');
            $table->boolean('is_correct')->default(false)
                ->comment('Whether the response was correct');
            $table->decimal('partial_score', 5, 2)->nullable()
                ->comment('Partial credit score (0.00-100.00)');

            // Timing and review info
            $table->boolean('is_flagged')->default(false)
                ->comment('Whether the user flagged this question for review');
            $table->boolean('is_skipped')->default(false)
                ->comment('Whether the user skipped this question initially');

            // Adaptive testing fields
            $table->decimal('ability_before', 8, 4)->nullable()
                ->comment('Ability estimate before answering this question');
            $table->decimal('ability_after', 8, 4)->nullable()
                ->comment('Ability estimate after answering this question');

            // Flexible metadata storage
            $table->jsonb('metadata')->nullable()
                ->comment('Additional data like presentation order, context, etc.');

            $table->timestamp('started_at')->nullable()
                ->comment('When the question was first presented to the user');
            $table->timestamp('answered_at')->nullable()
                ->comment('When the user submitted their answer');
            $table->unsignedInteger('response_time_seconds')->nullable()
                ->comment('Client-reported seconds spent on this question (exam engine only)');
            $table->timestamps();
            $table->softDeletes();

            // Analytics and lookup indexes
            $table->index('assessment_id');
            $table->index('is_correct');
            $table->index('deleted_at');
            $table->index(['assessment_id', 'is_correct']);
            $table->index(
                ['assessment_id', 'questionable_type', 'questionable_id'],
                'idx_assessment_questionable'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessment_responses');
    }
};
