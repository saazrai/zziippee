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
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('number')->nullable();
            $table->string('name');
            $table->string('code')->index();
            $table->string('slug')->index();
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            // Performance indexes
            $table->index('course_id'); // Foreign key index
            $table->index(['course_id', 'number']); // Course lesson ordering
            $table->index('is_active'); // Filter active lessons
            $table->index(['course_id', 'is_active']); // Active lessons by course
            $table->index('deleted_at'); // Soft delete queries
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
