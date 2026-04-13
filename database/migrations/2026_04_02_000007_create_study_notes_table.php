<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('study_notes')) {
            return;
        }

        Schema::create('study_notes', function (Blueprint $table) {
            $table->uuid('study_note_id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->string('slug', 255)->nullable()->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->longText('content')->nullable();

            $table->string('content_type')->default('markdown');
            $table->string('study_material_type')->nullable();
            $table->string('access_level')->default('public');

            $table->string('level')->default('beginner');
            $table->unsignedSmallInteger('version')->default(1);

            $table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('topic_id')->nullable();

            $table->integer('estimated_study_minutes')->default(0);
            $table->unsignedInteger('estimated_read_time')->nullable();

            $table->json('tags')->nullable();
            $table->boolean('is_published')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_premium')->default(false);
            $table->integer('sort_order')->default(0);

            $table->integer('view_count')->default(0);
            $table->integer('total_quiz_attempts')->default(0);
            $table->decimal('average_quiz_score', 5, 2)->nullable();

            $table->text('ai_prompt')->nullable();
            $table->json('learn_objectives')->nullable();
            $table->string('created_by')->nullable();
            $table->timestamp('generated_at')->nullable();
            $table->json('generation_metadata')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['course_id', 'is_published', 'sort_order']);
            $table->index(['study_material_type', 'access_level']);
            $table->index(['topic_id']);
            $table->index(['is_premium', 'is_active']);
            $table->index(['topic_id', 'level']);
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('study_notes')) {
            return;
        }

        Schema::dropIfExists('study_notes');
    }
};
