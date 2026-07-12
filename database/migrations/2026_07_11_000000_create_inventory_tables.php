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
        // inventory_vendors
        Schema::create('inventory_vendors', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('slug');
            $table->string('drive_folder_id')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_inventory_scan_at')->nullable();
            $table->timestamps();
        });

        // inventory_courses
        Schema::create('inventory_courses', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('inventory_vendor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('catalog_course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('slug');
            $table->string('spreadsheet_id')->unique();
            $table->string('drive_folder_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('status')->default('discovered');
            $table->timestamp('last_course_scan_at')->nullable();
            $table->timestamp('last_worksheet_scan_at')->nullable();
            $table->timestamp('last_stats_scan_at')->nullable();
            $table->timestamps();
        });

        // course_scans
        Schema::create('course_scans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('inventory_course_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('level'); // ScanLevel enum value
            $table->string('status')->default('queued'); // ScanStatus enum value
            $table->string('stage')->nullable();
            $table->string('message')->nullable();
            $table->unsignedTinyInteger('progress')->default(0);
            $table->json('cursor')->nullable();
            $table->json('stats')->nullable();
            $table->text('error')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });

        // worksheets
        Schema::create('worksheets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('inventory_course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('gid')->nullable();
            $table->string('type'); // WorksheetType enum value
            $table->string('ontology_kind')->nullable(); // OntologyKind enum value
            $table->unsignedInteger('row_count')->default(0);
            $table->timestamp('last_scanned_at')->nullable();
            $table->timestamps();

            $table->unique(['inventory_course_id', 'title']);
        });

        // worksheet_statistics
        Schema::create('worksheet_statistics', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('worksheet_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedInteger('rows')->default(0);
            $table->unsignedInteger('mapped')->default(0);
            $table->unsignedInteger('ready')->default(0);
            $table->unsignedInteger('importable')->default(0);
            $table->unsignedInteger('needs_mapping')->default(0);
            $table->unsignedInteger('needs_validation')->default(0);
            $table->unsignedInteger('needs_regeneration')->default(0);
            $table->decimal('progress', 5, 2)->default(0);
            $table->timestamp('computed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('worksheet_statistics');
        Schema::dropIfExists('worksheets');
        Schema::dropIfExists('course_scans');
        Schema::dropIfExists('inventory_courses');
        Schema::dropIfExists('inventory_vendors');
    }
};
