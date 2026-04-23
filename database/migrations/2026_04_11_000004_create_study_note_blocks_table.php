<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
     {
        Schema::create('study_note_blocks', function (Blueprint $table) {
             $table->id();
             $table->uuid('study_note_id');
             $table->foreign('study_note_id')->references('study_note_id')->on('study_notes')->cascadeOnDelete();
              $table->index('study_note_id');

             $table->enum('type', [
                 'text',
                 'quiz',
                 'video',
                 'image',
                 'code',
                 'assignment',
                 'case_study',
             ]);

             $table->json('content')->comment('Structure varies by type');

             $table->unsignedInteger('sort_order')->default(0);
             $table->boolean('is_active')->default(true);

             $table->jsonb('difficulty_levels')->default('["beginner"]')
                 ->comment('Array of difficulty levels: beginner, intermediate, advanced');

             $table->timestamps();

             $table->index(['study_note_id', 'sort_order', 'is_active'], 'idx_blocks_note_sort_active');
             $table->index(['type', 'is_active'], 'idx_blocks_type_active');
         });

        DB::statement('CREATE INDEX IF NOT EXISTS idx_blocks_difficulty_levels_gin ON study_note_blocks USING gin (difficulty_levels)');

        Schema::create('study_note_block_completions', function (Blueprint $table) {
             $table->id();
             $table->foreignId('user_id')->constrained()->cascadeOnDelete();
             $table->foreignId('study_note_block_id')->constrained('study_note_blocks')->cascadeOnDelete();

             $table->boolean('is_completed')->default(false);
             $table->timestamp('completed_at')->nullable();
             $table->decimal('completion_time', 8, 2)->nullable()
                 ->comment('Time in seconds to complete this block');

             $table->boolean('is_correct')->nullable()
                 ->comment('For quiz blocks - whether answer was correct');
             $table->json('selected_answer')->nullable()
                 ->comment('User selected answer(s) for quiz blocks');
             $table->integer('attempts')->default(0)
                 ->comment('Number of attempts for quiz blocks');

             $table->timestamps();

             $table->unique(['user_id', 'study_note_block_id'], 'unique_user_block_completion');

             $table->index(['user_id', 'is_completed'], 'idx_completions_user_status');
             $table->index(['study_note_block_id', 'is_completed'], 'idx_completions_block_status');
             $table->index('completed_at', 'idx_completions_time');
         });
     }

    public function down(): void
     {
        DB::statement('DROP INDEX IF EXISTS idx_blocks_difficulty_levels_gin');
        Schema::dropIfExists('study_note_block_completions');
        Schema::dropIfExists('study_note_blocks');
     }
};
