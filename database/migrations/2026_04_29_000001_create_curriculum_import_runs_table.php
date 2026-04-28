<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('curriculum_import_runs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->boolean('delete_missing')->default(false);
            $table->string('status', 40)->default('queued')->index();
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('processed_rows')->default(0);
            $table->unsignedInteger('created_count')->default(0);
            $table->unsignedInteger('updated_count')->default(0);
            $table->unsignedInteger('deleted_count')->default(0);
            $table->unsignedInteger('error_count')->default(0);
            $table->unsignedTinyInteger('progress')->default(0);
            $table->string('original_filename');
            $table->string('stored_path');
            $table->string('file_extension', 10);
            $table->text('message')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('curriculum_import_errors', function (Blueprint $table) {
            $table->id();
            $table->uuid('import_run_id');
            $table->string('sheet_name', 50)->nullable();
            $table->unsignedInteger('row_number')->nullable();
            $table->text('message');
            $table->timestamps();

            $table->foreign('import_run_id')
                ->references('id')
                ->on('curriculum_import_runs')
                ->cascadeOnDelete();

            $table->index(['import_run_id', 'sheet_name', 'row_number'], 'curriculum_import_errors_lookup_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_import_errors');
        Schema::dropIfExists('curriculum_import_runs');
    }
};
