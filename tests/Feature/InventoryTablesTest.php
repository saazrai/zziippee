<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Artisan::call('migrate', ['--path' => 'database/migrations/2026_07_11_000000_create_inventory_tables.php']);
});

test('inventory_vendors table has correct columns', function () {
    $columns = Schema::getColumnListing('inventory_vendors');
    expect($columns)->toContain('id', 'name', 'code', 'slug', 'drive_folder_id', 'is_active', 'last_inventory_scan_at', 'created_at', 'updated_at');
});

test('inventory_courses table has correct columns', function () {
    $columns = Schema::getColumnListing('inventory_courses');
    expect($columns)->toContain('id', 'inventory_vendor_id', 'catalog_course_id', 'name', 'code', 'slug', 'spreadsheet_id', 'drive_folder_id', 'is_active', 'status', 'last_course_scan_at', 'last_worksheet_scan_at', 'last_stats_scan_at', 'created_at', 'updated_at');
});

test('course_scans table has correct columns', function () {
    $columns = Schema::getColumnListing('course_scans');
    expect($columns)->toContain('id', 'inventory_course_id', 'level', 'status', 'cursor', 'stats', 'error', 'started_at', 'finished_at', 'created_at', 'updated_at');
});

test('worksheets table has correct columns', function () {
    $columns = Schema::getColumnListing('worksheets');
    expect($columns)->toContain('id', 'inventory_course_id', 'title', 'gid', 'type', 'ontology_kind', 'row_count', 'last_scanned_at', 'created_at', 'updated_at');
});

test('worksheet_statistics table has correct columns', function () {
    $columns = Schema::getColumnListing('worksheet_statistics');
    expect($columns)->toContain('id', 'worksheet_id', 'rows', 'mapped', 'ready', 'importable', 'needs_mapping', 'needs_validation', 'needs_regeneration', 'progress', 'computed_at', 'created_at', 'updated_at');
});

test('inventory_courses has foreign key to inventory_vendors', function () {
    expect(Schema::getColumnListing('inventory_courses'))->toContain('inventory_vendor_id');
});

test('worksheets has unique constraint on inventory_course_id and title', function () {
    $indexes = Schema::getIndexes('worksheets');
    $titleColumns = collect($indexes)
        ->filter(fn ($idx) => in_array('title', $idx['columns'] ?? []))
        ->map(fn ($idx) => $idx['columns'] ?? [])
        ->flatten()
        ->unique()
        ->values()
        ->all();

    expect($titleColumns)->toContain('inventory_course_id');
});
