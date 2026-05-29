<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the assessments table for user assessment attempts.
     */
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('exam_setting_id')->nullable()->constrained('exam_settings')->nullOnDelete();

            $table->string('type', 40)->default('exam')
                ->comment('Assessment type: diagnostic, practice, exam, domain, etc.');
            $table->string('status', 30)->default('in_progress')
                ->comment('in_progress, paused, completed, abandoned');

            $table->unsignedInteger('total_questions')->default(0);
            $table->unsignedInteger('answered_questions')->default(0);
            $table->unsignedInteger('correct_answers')->default(0);
            $table->decimal('score', 5, 2)->nullable()
                ->comment('Final score percentage (0.00-100.00)');

            $table->unsignedInteger('duration_seconds')->default(0)
                ->comment('Total elapsed time in seconds');
            $table->unsignedInteger('max_duration_seconds')->default(3600)
                ->comment('Fixed exam time limit in seconds captured at attempt start');
            $table->unsignedInteger('state_version')->default(0)
                ->comment('Optimistic lock version for exam session state writes');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('paused_at')->nullable();

            $table->jsonb('metadata')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'created_at']);
            $table->index(['user_id', 'status']);
            $table->index('type');
            $table->index('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
