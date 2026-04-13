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
        Schema::create('question_topic', function (Blueprint $table) {
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->foreignId('topic_id')->constrained('topics')->cascadeOnDelete();
            $table->tinyInteger('sort_order')->default(0)->comment('Order of question within topic');
            $table->boolean('is_core')->default(false)->comment('Is this a core question for the topic?');
            $table->timestamps();

            $table->unique(['question_id', 'topic_id']);
            $table->index(['topic_id', 'is_core']);
            $table->index(['question_id', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_topic');
    }
};
