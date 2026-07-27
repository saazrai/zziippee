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

            // Question/result presentation
            $table->boolean('randomize_questions')->default(true)
                ->comment('Present questions in randomized order');
            $table->boolean('randomize_answers')->default(true)
                ->comment('Present answer options in randomized order');
            $table->boolean('show_results')->default(true)
                ->comment('Show pass/fail and score immediately after submission');
            $table->boolean('show_correct_answers')->default(false)
                ->comment('Reveal correct answers in the results (off by default to protect item bank)');
            $table->boolean('allow_review')->default(true)
                ->comment('Allow reviewing answers before final submission');

            // Optional scheduling window
            $table->timestamp('available_from')->nullable()
                ->comment('Exam not available before this time (null = no lower bound)');
            $table->timestamp('available_until')->nullable()
                ->comment('Exam not available after this time (null = no upper bound)');

            // Status and timestamps
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            // Indexes for performance
            $table->index(['course_id', 'is_active']);
            $table->index('exam_type_id');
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
