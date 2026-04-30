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
        Schema::create('exam_settings', function (Blueprint $table) {
            $table->increments('id');
            $table->foreignId('course_id')->constrained()->onDelete('restrict');

            // Exam configuration
            $table->unsignedSmallInteger('question_count')->default(100)
                ->comment('Number of questions in the exam');
            $table->unsignedInteger('duration_minutes')->default(180)
                ->comment('Exam duration in minutes');
            $table->unsignedTinyInteger('passing_percentage')->default(70)
                ->comment('Minimum percentage required to pass');
            $table->foreignId('exam_type_id')->constrained()->onDelete('restrict');

            // Attempt settings
            $table->unsignedTinyInteger('max_attempts')->default(3)
                ->comment('Maximum number of attempts allowed (0 = unlimited)');
            $table->unsignedInteger('cooldown_minutes')->default(0)
                ->comment('Minutes to wait between attempts');

            // Question settings
            $table->boolean('randomize_questions')->default(true)
                ->comment('Whether to randomize question order');
            $table->boolean('randomize_answers')->default(true)
                ->comment('Whether to randomize answer order within questions');

            // Result settings
            $table->boolean('show_results')->default(true)
                ->comment('Whether to show results immediately after completion');
            $table->boolean('show_correct_answers')->default(false)
                ->comment('Whether to show correct answers in results');
            $table->boolean('allow_review')->default(true)
                ->comment('Whether users can review their answers after submission');

            // Advanced settings
            $table->jsonb('question_distribution')->nullable()
                ->comment('JSON configuration for question distribution by difficulty/type/topic');
            $table->jsonb('time_limits')->nullable()
                ->comment('JSON configuration for per-question or per-section time limits');
            $table->jsonb('scoring_rules')->nullable()
                ->comment('JSON configuration for custom scoring rules');
            $table->jsonb('policy_overrides')->nullable()
                ->comment('JSON overrides for exam type policy capabilities');

            // Scheduling
            $table->timestamp('available_from')->nullable()
                ->comment('When the exam becomes available');
            $table->timestamp('available_until')->nullable()
                ->comment('When the exam expires');

            // Status and timestamps
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            // Indexes for performance
            $table->index(['course_id', 'is_active']);
            $table->index('exam_type_id');
            $table->index(['available_from', 'available_until']);
            $table->unique(['course_id', 'exam_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_settings');
    }
};
