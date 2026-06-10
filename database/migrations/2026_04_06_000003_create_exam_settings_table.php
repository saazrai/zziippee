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
