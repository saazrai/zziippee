<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_type_import_runs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('status', 40)->default('queued')->index();
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('processed_rows')->default(0);
            $table->unsignedInteger('created_count')->default(0);
            $table->unsignedInteger('updated_count')->default(0);
            $table->unsignedInteger('error_count')->default(0);
            $table->unsignedTinyInteger('progress')->default(0);
            $table->string('original_filename');
            $table->string('stored_path');
            $table->text('message')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('product_type_import_errors', function (Blueprint $table) {
            $table->id();
            $table->uuid('import_run_id');
            $table->unsignedInteger('row_number')->nullable();
            $table->text('message');
            $table->timestamps();

            $table->foreign('import_run_id')
                ->references('id')
                ->on('product_type_import_runs')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_type_import_errors');
        Schema::dropIfExists('product_type_import_runs');
    }
};
