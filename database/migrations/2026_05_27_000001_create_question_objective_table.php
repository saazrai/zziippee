<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_objective', function (Blueprint $table) {
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->foreignId('objective_id')->constrained('objectives')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['question_id', 'objective_id']);
            $table->index('objective_id');
            $table->index('question_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_objective');
    }
};
