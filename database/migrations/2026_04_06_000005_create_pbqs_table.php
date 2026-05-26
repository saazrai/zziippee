<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Creates the main PBQ (Performance-Based Question) table.
     *
     * Stores diagram-based interactive assessments including background image config,
     * component definitions, scenario text, and scoring rules.
     */
    public function up(): void
    {
        Schema::create('pbqs', function (Blueprint $table) {
            $table->uuid('id')->primary()->comment('UUID primary key, auto-generated on creation');
            $table->string('title')->comment('PBQ title');
            $table->text('scenario')->nullable()
                ->comment('Scenario text shown to the user (markdown)');
            $table->text('instructions')->comment('User instructions (HTML allowed)');

            $table->string('background_image')->comment('Path to background diagram image');

            $table->json('modals')->nullable()
                ->comment('Canvas hotspot overlays that open modal dialogs: [{id, position, size, tabs, src, label, style}]');
            $table->json('components')->comment('Component definitions with positions, sizes, options, correct_answers');
            $table->json('scoring')->comment('Scoring configuration');
            $table->json('metadata')->nullable()->comment('Tags, difficulty, estimated_time_minutes, option_groups, etc.');

            // Status tracking
            $table->enum('status', ['draft', 'active', 'archived'])->default('draft');

            // Timestamps
            $table->timestamps();

            // Indexes
            $table->index('status');

            $table->comment('Performance-Based Question (PBQ) storage for diagram-based assessments');
        });

        Schema::create('pbq_course', function (Blueprint $table) {
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->uuid('pbq_id');
            $table->foreign('pbq_id')->references('id')->on('pbqs')->cascadeOnDelete();
            $table->tinyInteger('sort_order')->default(0)->comment('Order of PBQ within course');
            $table->boolean('is_required')->default(true)->comment('Whether this PBQ is required for the course');
            $table->timestamp('assigned_at')->nullable();
            $table->timestamps();

            $table->index(['pbq_id', 'course_id']);
            $table->unique(['course_id', 'pbq_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pbq_course');
        Schema::dropIfExists('pbqs');
    }
};
