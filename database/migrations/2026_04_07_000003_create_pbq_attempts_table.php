<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Creates the pbq_attempts table.
     *
     * Tracks user sessions, answers, and scored results for each PBQ assessment.
     * Supports practice, exam, review, and preview modes with session state persistence.
     */
    public function up(): void
    {
        Schema::create('pbq_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->uuid('pbq_id');
            $table->foreign('pbq_id')->references('id')->on('pbqs')->onDelete('cascade');

            // Session state
            $table->string('status', 20)->default('in_progress')
                ->comment('in_progress | active | submitted | graded | reviewed | expired');
            $table->string('mode', 20)->default('practice')
                ->comment('practice | exam | review | preview');
            $table->unsignedInteger('current_step')->default(0)
                ->comment('Current step index for multi-step PBQs');
            $table->unsignedInteger('time_remaining')->nullable()
                ->comment('Seconds remaining on the countdown timer (exam mode)');

            // Answers and results
            $table->json('answers')->comment('User answers keyed by component ID → array of selected values');
            $table->json('result')->nullable()->comment('Full scoring result returned to frontend');
            $table->decimal('score', 5, 2)->nullable()->comment('Final score percentage');
            $table->integer('total')->nullable()->comment('Total possible points');
            $table->integer('correct')->nullable()->comment('Number of components answered correctly');
            $table->integer('incorrect')->nullable()->comment('Number of components answered incorrectly');
            $table->json('component_details')->nullable()->comment('Per-component scoring breakdown');

            // Laravel standard timestamps (created_at, updated_at)
            $table->timestamps();

            // Timing
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('graded_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('expires_at')->nullable()
                ->comment('Absolute expiry for exam sessions');
            $table->timestamp('last_saved_at')->nullable()
                ->comment('Last auto-save timestamp');

            // Indexes
            $table->index('status');
            $table->index(['user_id', 'status']);
            $table->index(['pbq_id', 'status']);
            $table->index(['user_id', 'pbq_id']);

            $table->comment('Tracks user sessions and scored results for PBQ assessments');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pbq_attempts');
    }
};
