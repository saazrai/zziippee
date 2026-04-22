<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
            $table->uuid('uuid')->index()->comment('Stable identity across question versions');
            $table->string('hash', 64)->comment('Deterministic content hash for idempotent imports');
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
            $table->index('status'); // Frequently queried
            $table->index(['status', 'deleted_at']); // Active questions filter
            $table->index(['bloom_id', 'difficulty_id', 'status']); // Question selection criteria
            $table->index(['type_id', 'status', 'deleted_at']); // Type-based queries
            $table->index('deleted_at'); // Soft delete queries
            $table->index(['uuid', 'created_at']);
        });
        DB::statement('CREATE UNIQUE INDEX questions_active_hash_unique ON questions (hash) WHERE deleted_at IS NULL');

        Schema::create('question_import_runs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('status', 40)->default('queued')->index();
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('processed_rows')->default(0);
            $table->unsignedInteger('created_count')->default(0);
            $table->unsignedInteger('updated_count')->default(0);
            $table->unsignedInteger('skipped_count')->default(0);
            $table->unsignedInteger('error_count')->default(0);
            $table->unsignedTinyInteger('progress')->default(0);
            $table->string('original_filename');
            $table->string('stored_path');
            $table->string('file_extension', 10);
            $table->text('message')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('question_import_errors', function (Blueprint $table) {
            $table->id();
            $table->uuid('import_run_id');
            $table->unsignedInteger('row_number')->nullable();
            $table->text('message');
            $table->timestamps();

            $table->foreign('import_run_id')
                ->references('id')
                ->on('question_import_runs')
                ->cascadeOnDelete();

            $table->index(['import_run_id', 'row_number']);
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

        Schema::dropIfExists('question_import_errors');
        Schema::dropIfExists('question_import_runs');
        DB::statement('DROP INDEX IF EXISTS questions_active_hash_unique');
        Schema::dropIfExists('questions');
    }
};
