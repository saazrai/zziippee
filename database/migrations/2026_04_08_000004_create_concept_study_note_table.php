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
    }
};
