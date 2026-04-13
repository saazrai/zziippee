<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained('vendors')->cascadeOnDelete();
            $table->foreignId('course_level_id')->nullable()->constrained('course_levels')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('code', 20)->unique();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('exam_duration_minutes')->nullable();
            $table->unsignedSmallInteger('passing_score')->nullable();
            $table->unsignedSmallInteger('total_questions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('image_url')->nullable()->after('description');
            $table->decimal('price', 10, 2)->nullable()->after('image_url');
            $table->string('currency', 3)->default('USD')->after('price');
            $table->boolean('is_paid')->default(false)->after('is_active');
            $table->timestamps();

            $table->index(['vendor_id', 'course_level_id']);
            $table->index('is_active');
            $table->index('sort_order');
        });

        // Create pivot table for PBQ-Course relationships
        Schema::create('pbq_course', function (Blueprint $table) {
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->uuid('pbq_id')->constrained('pbqs')->cascadeOnDelete();
            $table->tinyInteger('sort_order')->default(0)->comment('Order of PBQ within course');
            $table->boolean('is_required')->default(true)->comment('Whether this PBQ is required for the course');
            $table->timestamp('assigned_at')->nullable();
            $table->timestamps();

            $table->index(['pbq_id', 'course_id']);
            $table->unique(['course_id', 'pbq_id']);
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('pbq_course');
        Schema::dropIfExists('courses');
    }
};
