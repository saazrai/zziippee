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
        Schema::create('concepts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('topic_id')->nullable()->after('id');
            $table->string('name');
            $table->string('code')->nullable()->after('name');
            $table->unsignedTinyInteger('order')->default(0)->after('code');
            $table->string('category')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('topic_id')->references('id')->on('topics')->cascadeOnDelete();
        });

        // Create pivot table for concept-question relationships
        // Note: question_id FK is added in the questions migration (questions table created later)
        Schema::create('concept_question', function (Blueprint $table) {
            $table->foreignId('concept_id')->constrained('concepts')->cascadeOnDelete();
            $table->unsignedBigInteger('question_id');
            $table->tinyInteger('sort_order')->default(0)->comment('Order of question within concept');
            $table->tinyInteger('priority')->default(0)->comment('Priority/importance of this question for the concept');
            $table->boolean('is_core')->default(false)->comment('Is this a core question for the concept?');
            $table->text('notes')->nullable()->comment('Additional notes or context for this relationship');
            $table->timestamp('added_at')->nullable()->comment('When this mapping was created');
            $table->timestamps();

            $table->index(['concept_id', 'sort_order']);
            $table->index(['question_id', 'priority']);
            $table->unique(['concept_id', 'question_id']);
        });

        // Create pivot table for concept-study_note relationships
        Schema::create('concept_study_note', function (Blueprint $table) {
            $table->foreignId('concept_id')->constrained('concepts')->cascadeOnDelete();
            $table->uuid('study_note_id');
            $table->tinyInteger('sort_order')->default(0)->comment('Order of study note within concept');
            $table->tinyInteger('priority')->default(0)->comment('Priority/importance for study flow');
            $table->boolean('is_required')->default(false)->comment('Mandatory study material?');
            $table->text('notes')->nullable()->comment('Context about this study note');
            $table->timestamp('added_at')->nullable()->comment('When mapping was created');
            $table->uuid('order_token')->nullable()->comment('Temporary ordering token');
            $table->timestamps();

            $table->index(['concept_id', 'sort_order']);
            $table->index(['study_note_id', 'priority']);
            $table->unique(['concept_id', 'study_note_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('concept_study_note');
        Schema::dropIfExists('concept_question');
        Schema::dropIfExists('concepts');
    }
};
