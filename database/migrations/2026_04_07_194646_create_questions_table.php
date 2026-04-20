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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('type_id')->constrained('question_types')
                ->restrictOnDelete(); // Prevent deletion of question types with questions
            $table->text('content');
            $table->jsonb('options');
            $table->jsonb('correct_options');
            $table->jsonb('justifications')->nullable();
            $table->jsonb('settings')->nullable();         // Store dynamic type-specific config

            // Normalized: FK columns, not flat integers
            $table->foreignId('difficulty_id')->nullable()->constrained('difficulty_levels')
                ->nullOnDelete();
            $table->foreignId('bloom_id')->nullable()->constrained('blooms')->onDelete('set null');
            $table->float('irt_difficulty_b')->nullable(); // IRT: difficulty
            $table->float('irt_discrimination_a')->nullable(); // IRT: discrimination
            $table->float('irt_guessing_c')->nullable(); // IRT: guessing (for 3PL, optional)

            $table->enum('status', ['draft', 'published', 'retired'])->default('published');
            $table->timestamps();
            $table->softDeletes();

            // Performance indexes
            $table->index('type_id'); // Foreign key index
            $table->index('bloom_id'); // Bloom level index
            $table->index('difficulty_id'); // Difficulty level index
            $table->index('status'); // Frequently queried
            $table->index(['status', 'deleted_at']); // Active questions filter
            $table->index(['bloom_id', 'difficulty_id', 'status']); // Question selection criteria
            $table->index(['type_id', 'status', 'deleted_at']); // Type-based queries
            $table->index('deleted_at'); // Soft delete queries
        });

        if (Schema::hasTable('concept_question')) {
            Schema::table('concept_question', function (Blueprint $table) {
                $table->foreign('question_id')
                    ->references('id')
                    ->on('questions')
                    ->cascadeOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('concept_question')) {
            Schema::table('concept_question', function (Blueprint $table) {
                $table->dropForeign(['question_id']);
            });
        }

        Schema::dropIfExists('questions');
    }
};
