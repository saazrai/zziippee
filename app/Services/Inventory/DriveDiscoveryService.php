<?php

namespace App\Services\Inventory;

use App\Enums\ScanLevel;
use App\Enums\ScanStatus;
use App\Models\CourseScan;
use App\Models\InventoryCourse;
use App\Models\InventoryVendor;
use App\Services\GoogleSheetsService;
use RuntimeException;

class DriveDiscoveryService
{
    public function __construct(
        private readonly GoogleSheetsService $googleSheets,
    ) {}

    /**
     * Run Level 1 inventory discovery: list vendors and courses from Google Drive.
     *
     * Idempotent — re-running produces identical rows (upserts by natural keys).
     * Vanished spreadsheets are NOT deleted; they remain in the DB with their current status.
     *
     * @return array{vendors: int, courses: int}
     */
    public function run(): array
    {
        $rootFolderId = config('inventory.root_folder_id');

        try {
            // Step 1: List vendor subfolders of root
            $vendorFolders = $this->googleSheets->listSubfolders($rootFolderId);

            $vendorCount = 0;
            $courseCount = 0;

            foreach ($vendorFolders as $folder) {
                $vendor = $this->upsertVendor($folder);
                $vendorCount++;

                // Step 2: List spreadsheets inside each vendor folder
                $spreadsheets = $this->googleSheets->listSpreadsheetsInFolder($folder['id']);

                foreach ($spreadsheets as $spreadsheet) {
                    $this->upsertCourse($vendor, $spreadsheet);
                    $courseCount++;
                }
            }

            // Stamp last_inventory_scan_at on all discovered vendors
            InventoryVendor::whereIn('drive_folder_id', array_column($vendorFolders, 'id'))
                ->update(['last_inventory_scan_at' => now()]);

            // Record successful scan (use individual setters due to BaseModel's $guarded)
            $scan = new CourseScan;
            $scan->inventory_course_id = null; // Level 1 is inventory-wide
            $scan->level = ScanLevel::Inventory;
            $scan->status = ScanStatus::Completed;
            $scan->started_at = now();
            $scan->finished_at = now();
            $scan->save();

            return [
                'vendors' => $vendorCount,
                'courses' => $courseCount,
            ];
        } catch (RuntimeException $e) {
            // Record failed scan with error (use individual setters due to BaseModel's $guarded)
            $failedScan = new CourseScan;
            $failedScan->inventory_course_id = null;
            $failedScan->level = ScanLevel::Inventory;
            $failedScan->status = ScanStatus::Failed;
            $failedScan->error = $e->getMessage();
            $failedScan->started_at = now();
            $failedScan->finished_at = now();
            $failedScan->save();

            throw $e;
        }
    }

    /**
     * Upsert a vendor by drive_folder_id (natural key).
     *
     * @param  array{id: string, name: string, folderId?: string}  $folder
     */
    private function upsertVendor(array $folder): InventoryVendor
    {
        $vendor = InventoryVendor::where('drive_folder_id', $folder['id'])->first();

        if ($vendor === null) {
            $vendor = new InventoryVendor;
            $vendor->drive_folder_id = $folder['id'];
        }

        // Update name/code/slug from Drive (first match wins — don't overwrite if already set)
        if ($vendor->name === null || $vendor->name === '') {
            $vendor->name = $folder['name'];
        }

        if ($vendor->code === null || $vendor->code === '') {
            $vendor->code = $this->generateUniqueCode(
                base: substr($this->alphanumeric($folder['name']), 0, 3),
                fallback: 'VEN',
                exists: fn (string $code): bool => InventoryVendor::where('code', $code)->exists(),
            );
        }

        if ($vendor->slug === null || $vendor->slug === '') {
            $vendor->slug = str()->slug($folder['name']);
        }

        // Use individual setters due to BaseModel's $guarded behavior
        $vendor->is_active = true; // active by default for discovered vendors
        $vendor->save();

        return $vendor;
    }

    /**
     * Upsert a course by spreadsheet_id (natural key).
     *
     * @param  array{id: string, name: string, folderId?: string}  $spreadsheet
     */
    private function upsertCourse(InventoryVendor $vendor, array $spreadsheet): InventoryCourse
    {
        $course = InventoryCourse::where('spreadsheet_id', $spreadsheet['id'])->first();

        if ($course === null) {
            $course = new InventoryCourse;
            $course->inventory_vendor_id = $vendor->id;
            $course->spreadsheet_id = $spreadsheet['id'];
        }

        // Update name/code/slug from Drive (first match wins)
        if ($course->name === null || $course->name === '') {
            $course->name = $spreadsheet['name'];
        }

        if ($course->code === null || $course->code === '') {
            $course->code = $this->generateUniqueCode(
                base: $this->alphanumeric($spreadsheet['name']),
                fallback: 'COURSE',
                exists: fn (string $code): bool => InventoryCourse::where('code', $code)->exists(),
            );
        }

        if ($course->slug === null || $course->slug === '') {
            $course->slug = str()->slug($spreadsheet['name']);
        }

        // Use individual setters due to BaseModel's $guarded behavior.
        // Status is NOT touched here: Level 1 only discovers the spreadsheet, it never
        // opens it, so a course must not read as "Scanned" until Level 2/3 actually run
        // (new rows keep the migration's 'discovered' default; existing rows keep whatever
        // status their last real scan left them in).
        $course->drive_folder_id = $spreadsheet['folderId'] ?? $vendor->drive_folder_id;
        $course->is_active = ! $this->isArchivedTitle($spreadsheet['name']);
        $course->save();

        return $course;
    }

    /**
     * Strip everything except letters/digits and uppercase, e.g. "EC-Council" → "ECCOUNCIL".
     */
    private function alphanumeric(string $value): string
    {
        return strtoupper((string) preg_replace('/[^A-Za-z0-9]/', '', $value));
    }

    /**
     * Build a unique code from a base string, appending an incrementing numeric
     * suffix on collision (e.g. "CISS" → "CISS2" → "CISS3").
     */
    private function generateUniqueCode(string $base, string $fallback, callable $exists): string
    {
        $base = $base === '' ? $fallback : $base;

        $code = $base;
        $suffix = 2;

        while ($exists($code)) {
            $code = $base.$suffix;
            $suffix++;
        }

        return $code;
    }

    /**
     * Check if a title matches archived patterns (_OLD suffix or year pattern).
     */
    private function isArchivedTitle(string $title): bool
    {
        // Check configured archived patterns (e.g., '_OLD')
        foreach (config('inventory.archived_patterns', []) as $pattern) {
            if (str_contains($title, $pattern)) {
                return true;
            }
        }

        // Check year suffix pattern (e.g., '(2024)')
        $yearPattern = config('inventory.year_suffix_pattern');
        if ($yearPattern && preg_match($yearPattern, $title)) {
            return true;
        }

        return false;
    }
}
