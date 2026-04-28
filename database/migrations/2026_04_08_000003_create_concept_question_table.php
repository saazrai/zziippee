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
        Schema::create('concept_question', function (Blueprint $table) {
            $table->foreignId('concept_id')->constrained('concepts')->cascadeOnDelete();
            // question_id FK is added in questions migration (questions table is created later).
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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('concept_question');
    }
};
