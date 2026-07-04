<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learner_proficiency', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('scope_type', 20);
            $table->unsignedBigInteger('scope_id');
            $table->decimal('proficiency_score', 5, 2)->nullable();
            $table->unsignedTinyInteger('proficiency_level')->nullable();
            $table->string('proficiency_label', 30)->nullable();
            $table->unsignedTinyInteger('best_level')->nullable();
            $table->unsignedSmallInteger('attempts_count')->default(0);
            $table->decimal('coverage', 5, 2)->nullable();
            $table->char('source_assessment_id', 36)->nullable();
            $table->dateTime('last_assessed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'product_id', 'scope_type', 'scope_id']);
            $table->index(['user_id', 'product_id']);
            $table->index('source_assessment_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learner_proficiency');
    }
};
