<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('domains', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->unsignedSmallInteger('number')->default(0);
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('weight_percentage')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['course_id', 'slug']);
            $table->index('course_id');
            $table->index('number', 'domains_number_index');
            $table->index(['course_id', 'number'], 'domains_course_id_number_index');
            $table->index('is_active');
            $table->index(['is_active', 'deleted_at']);
            $table->index('deleted_at');
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('domains');
    }
};
