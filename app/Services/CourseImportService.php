<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseLevel;
use App\Models\ExamSetting;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\Vendor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

class CourseImportService
{
    /**
     * Import courses (and optional exam settings) from an xlsx file.
     *
     * Sheet 1 "Courses":       vendor, name, code, level, description, logo_url
     * Sheet 2 "Exam Settings": course_id, question_count, duration_minutes,
     *                          passing_percentage, exam_type_id, max_attempts, cooldown_minutes, is_active
     * Sheet 3 "Types":         product, type, sort_order
     *
     * All sheets after "Courses" are optional.
     *
     * @param  callable(array{processed:int,total:int,message:string}):void  $progress
     * @return array{created:int,updated:int,total:int,errors:list<array{row_number:int,message:string}>,exam_settings_created:int,exam_settings_updated:int,types_synced:int}
     */
    public function import(string $absolutePath, callable $progress): array
    {
        $vendors = Vendor::all()->keyBy(fn (Vendor $v) => strtoupper((string) $v->code));
        $levels = CourseLevel::all()->keyBy(fn (CourseLevel $l) => strtoupper((string) $l->code));

        $spreadsheet = IOFactory::load($absolutePath);
        $courseSheet = $spreadsheet->getSheetByName('Courses') ?? $spreadsheet->getActiveSheet();
        $rows = $courseSheet->toArray(null, true, true, false);

        $examSettingsSheet = $spreadsheet->getSheetByName('Exam Settings');
        $examSettingsRows = $examSettingsSheet ? $examSettingsSheet->toArray(null, true, true, false) : [];

        $typesSheet = $spreadsheet->getSheetByName('Types');
        $typesRows = $typesSheet ? $typesSheet->toArray(null, true, true, false) : [];

        $spreadsheet->disconnectWorksheets();

        if (count($rows) < 2) {
            return [
                'created' => 0,
                'updated' => 0,
                'total' => 0,
                'errors' => [],
                'exam_settings_created' => 0,
                'exam_settings_updated' => 0,
                'types_synced' => 0,
            ];
        }

        $rawHeaders = array_shift($rows);
        $headers = array_map(fn ($h) => strtolower(trim((string) $h)), $rawHeaders);

        $rows = array_values(array_filter($rows, function ($row) {
            return ! empty(array_filter(array_map('trim', array_map('strval', $row))));
        }));

        $total = count($rows);
        $created = 0;
        $updated = 0;
        $errors = [];
        $processed = 0;

        foreach ($rows as $rowIndex => $row) {
            $processed++;
            $sheetRow = $rowIndex + 2;

            $data = [];
            foreach ($headers as $i => $header) {
                if ($header !== '') {
                    $data[$header] = trim((string) ($row[$i] ?? ''));
                }
            }

            $code = strtoupper($data['code'] ?? '');
            if ($code === '') {
                $progress(['processed' => $processed, 'total' => $total, 'message' => "Row {$sheetRow}: Skipped (no code)"]);

                continue;
            }

            $name = $data['name'] ?? '';
            if ($name === '') {
                $errors[] = ['row_number' => $sheetRow, 'message' => "Row {$sheetRow}: Missing name for code '{$code}'"];
                $progress(['processed' => $processed, 'total' => $total, 'message' => "Row {$sheetRow}: Error — missing name"]);

                continue;
            }

            $vendorCode = strtoupper($data['vendor'] ?? '');
            if ($vendorCode === '') {
                $errors[] = ['row_number' => $sheetRow, 'message' => "Row {$sheetRow}: Missing vendor for code '{$code}'"];
                $progress(['processed' => $processed, 'total' => $total, 'message' => "Row {$sheetRow}: Error — missing vendor"]);

                continue;
            }

            $vendor = $vendors->get($vendorCode);
            if (! $vendor) {
                $errors[] = ['row_number' => $sheetRow, 'message' => "Row {$sheetRow}: Vendor '{$vendorCode}' not found — sync vendors first"];
                $progress(['processed' => $processed, 'total' => $total, 'message' => "Row {$sheetRow}: Error — vendor '{$vendorCode}' not found"]);

                continue;
            }

            $levelCode = strtoupper($data['level'] ?? '');
            $level = $levelCode !== '' ? $levels->get($levelCode) : null;

            if ($levelCode !== '' && ! $level) {
                $errors[] = ['row_number' => $sheetRow, 'message' => "Row {$sheetRow}: Level '{$levelCode}' not found for course '{$code}'"];
                $progress(['processed' => $processed, 'total' => $total, 'message' => "Row {$sheetRow}: Error — level '{$levelCode}' not found"]);

                continue;
            }

            $courseData = [
                'vendor_id' => $vendor->id,
                'name' => $name,
                'description' => ($data['description'] ?? '') ?: null,
                'logo_path' => ($data['logo_url'] ?? '') ?: null,
                'course_level_id' => $level?->id,
                'is_active' => true,
            ];

            try {
                $existing = Course::where('code', $code)->first();

                if ($existing) {
                    $existing->update($courseData);
                    $updated++;
                    $progress(['processed' => $processed, 'total' => $total, 'message' => "Row {$sheetRow}: Updated course '{$code}'"]);
                } else {
                    $slug = $this->uniqueSlug(Str::slug($name));
                    Course::create(array_merge($courseData, [
                        'code' => $code,
                        'slug' => $slug,
                    ]));
                    $created++;
                    $progress(['processed' => $processed, 'total' => $total, 'message' => "Row {$sheetRow}: Created course '{$code}'"]);
                }
            } catch (\Throwable $e) {
                $errors[] = ['row_number' => $sheetRow, 'message' => "Row {$sheetRow}: {$e->getMessage()}"];
                $progress(['processed' => $processed, 'total' => $total, 'message' => "Row {$sheetRow}: Error — {$e->getMessage()}"]);
            }
        }

        $examResult = $this->importExamSettings($examSettingsRows, $progress);
        $typesResult = $this->importProductTypes($typesRows, $progress);

        return [
            'created' => $created,
            'updated' => $updated,
            'total' => $total,
            'errors' => array_merge($errors, $examResult['errors'], $typesResult['errors']),
            'exam_settings_created' => $examResult['created'],
            'exam_settings_updated' => $examResult['updated'],
            'types_synced' => $typesResult['synced'],
        ];
    }

    /**
     * @param  list<list<mixed>>  $rows  Raw rows including header; empty = no sheet present.
     * @param  callable(array{processed:int,total:int,message:string}):void  $progress
     * @return array{created:int,updated:int,errors:list<array{row_number:int,message:string}>}
     */
    private function importExamSettings(array $rows, callable $progress): array
    {
        if (count($rows) < 2) {
            return ['created' => 0, 'updated' => 0, 'errors' => []];
        }

        $rawHeaders = array_shift($rows);
        $headers = array_map(fn ($h) => strtolower(trim((string) $h)), $rawHeaders);

        $rows = array_values(array_filter($rows, function ($row) {
            return ! empty(array_filter(array_map('trim', array_map('strval', $row))));
        }));

        $total = count($rows);
        $created = 0;
        $updated = 0;
        $errors = [];

        foreach ($rows as $rowIndex => $row) {
            $sheetRow = $rowIndex + 2;

            $data = [];
            foreach ($headers as $i => $header) {
                if ($header !== '') {
                    $data[$header] = trim((string) ($row[$i] ?? ''));
                }
            }

            $courseId = (int) ($data['course_id'] ?? 0);
            if ($courseId <= 0) {
                $errors[] = ['row_number' => $sheetRow, 'message' => "Exam Settings row {$sheetRow}: Missing or invalid course_id"];
                $progress(['processed' => $rowIndex + 1, 'total' => $total, 'message' => "Exam Settings row {$sheetRow}: Skipped — missing course_id"]);

                continue;
            }

            if (! Course::where('id', $courseId)->exists()) {
                $errors[] = ['row_number' => $sheetRow, 'message' => "Exam Settings row {$sheetRow}: course_id {$courseId} not found"];
                $progress(['processed' => $rowIndex + 1, 'total' => $total, 'message' => "Exam Settings row {$sheetRow}: Error — course_id {$courseId} not found"]);

                continue;
            }

            $examTypeId = (int) ($data['exam_type_id'] ?? 0);
            if ($examTypeId <= 0) {
                $errors[] = ['row_number' => $sheetRow, 'message' => "Exam Settings row {$sheetRow}: Missing or invalid exam_type_id"];
                $progress(['processed' => $rowIndex + 1, 'total' => $total, 'message' => "Exam Settings row {$sheetRow}: Skipped — missing exam_type_id"]);

                continue;
            }

            $isActive = strtolower($data['is_active'] ?? 'true');
            $isActiveBool = in_array($isActive, ['true', '1', 'yes'], true);

            $payload = [
                'course_id' => $courseId,
                'exam_type_id' => $examTypeId,
                'question_count' => max(1, (int) ($data['question_count'] ?? 100)),
                'duration_minutes' => max(1, (int) ($data['duration_minutes'] ?? 180)),
                'passing_percentage' => max(0, min(100, (int) ($data['passing_percentage'] ?? 70))),
                'max_attempts' => max(0, (int) ($data['max_attempts'] ?? 3)),
                'cooldown_minutes' => max(0, (int) ($data['cooldown_minutes'] ?? 0)),
                'is_active' => $isActiveBool,
            ];

            try {
                $existing = ExamSetting::where('course_id', $courseId)->first();

                if ($existing) {
                    $existing->update($payload);
                    $updated++;
                    $progress(['processed' => $rowIndex + 1, 'total' => $total, 'message' => "Exam Settings row {$sheetRow}: Updated settings for course_id {$courseId}"]);
                } else {
                    ExamSetting::create($payload);
                    $created++;
                    $progress(['processed' => $rowIndex + 1, 'total' => $total, 'message' => "Exam Settings row {$sheetRow}: Created settings for course_id {$courseId}"]);
                }
            } catch (\Throwable $e) {
                $errors[] = ['row_number' => $sheetRow, 'message' => "Exam Settings row {$sheetRow}: {$e->getMessage()}"];
                $progress(['processed' => $rowIndex + 1, 'total' => $total, 'message' => "Exam Settings row {$sheetRow}: Error — {$e->getMessage()}"]);
            }
        }

        return ['created' => $created, 'updated' => $updated, 'errors' => $errors];
    }

    /**
     * Sync product type links from a "Types" sheet.
     *
     * Matches products by name (case-insensitive) and types by name (case-insensitive).
     * Replaces all type associations for each product that appears in the sheet.
     *
     * @param  list<list<mixed>>  $rows  Raw rows including header.
     * @param  callable(array{processed:int,total:int,message:string}):void  $progress
     * @return array{synced:int,errors:list<array{row_number:int|null,message:string}>}
     */
    private function importProductTypes(array $rows, callable $progress): array
    {
        if (count($rows) < 2) {
            return ['synced' => 0, 'errors' => []];
        }

        $rawHeaders = array_shift($rows);
        $headers = array_map(fn ($h) => str_replace(' ', '_', strtolower(trim((string) $h))), $rawHeaders);

        $rows = array_values(array_filter($rows, function ($row) {
            return ! empty(array_filter(array_map('trim', array_map('strval', $row))));
        }));

        $total = count($rows);
        $allProducts = Product::all()->keyBy(fn (Product $p) => strtoupper(trim($p->name)));
        $allTypes = ProductType::all()->keyBy(fn (ProductType $t) => strtolower(trim($t->name)));

        // Group rows by product first so we can sync all types at once per product.
        $typeMap = []; // PRODUCT_NAME => [type_id => ['sort_order' => int]]
        $errors = [];

        foreach ($rows as $rowIndex => $row) {
            $sheetRow = $rowIndex + 2;

            $data = [];
            foreach ($headers as $i => $header) {
                if ($header !== '') {
                    $data[$header] = trim((string) ($row[$i] ?? ''));
                }
            }

            $productKey = strtoupper($data['product'] ?? '');
            $typeName = strtolower($data['type'] ?? '');
            $rawSortOrder = $data['sort_order'] ?? '';
            $sortOrder = $rawSortOrder !== '' ? max(1, (int) $rawSortOrder) : ($rowIndex + 1);

            if ($productKey === '' || $typeName === '') {
                $progress(['processed' => $rowIndex + 1, 'total' => $total, 'message' => "Types row {$sheetRow}: Skipped (empty)"]);

                continue;
            }

            $product = $allProducts->get($productKey);
            if (! $product) {
                $errors[] = ['row_number' => $sheetRow, 'message' => "Types row {$sheetRow}: Product '{$data['product']}' not found — sync products first"];
                $progress(['processed' => $rowIndex + 1, 'total' => $total, 'message' => "Types row {$sheetRow}: Error — product '{$data['product']}' not found"]);

                continue;
            }

            $type = $allTypes->get($typeName);
            if (! $type) {
                try {
                    $type = ProductType::create([
                        'name' => trim((string) ($data['type'] ?? '')),
                        'slug' => str()->slug(trim((string) ($data['type'] ?? ''))),
                        'is_active' => true,
                    ]);
                    $allTypes->put($typeName, $type);
                    $progress(['processed' => $rowIndex + 1, 'total' => $total, 'message' => "Types row {$sheetRow}: Auto-created product type '{$data['type']}'"]);
                } catch (\Throwable $e) {
                    $errors[] = ['row_number' => $sheetRow, 'message' => "Types row {$sheetRow}: Error creating product type '{$data['type']}' — {$e->getMessage()}"];
                    $progress(['processed' => $rowIndex + 1, 'total' => $total, 'message' => "Types row {$sheetRow}: Error — {$e->getMessage()}"]);

                    continue;
                }
            }

            $typeMap[$productKey][$type->id] = ['sort_order' => $sortOrder];
            $progress(['processed' => $rowIndex + 1, 'total' => $total, 'message' => "Types row {$sheetRow}: Mapped '{$data['product']}' → '{$data['type']}' (order {$sortOrder})"]);
        }

        $synced = 0;
        $now = now();
        foreach ($typeMap as $productKey => $pivotData) {
            $product = $allProducts->get($productKey);
            if (! $product) {
                continue;
            }
            try {
                $newTypeIds = array_keys($pivotData);

                DB::table('product_product_type')
                    ->where('product_id', $product->id)
                    ->whereNotIn('product_type_id', $newTypeIds)
                    ->delete();

                $rows = [];
                foreach ($pivotData as $typeId => $pivot) {
                    $rows[] = [
                        'product_id' => $product->id,
                        'product_type_id' => $typeId,
                        'sort_order' => $pivot['sort_order'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                DB::table('product_product_type')->upsert(
                    $rows,
                    ['product_id', 'product_type_id'],
                    ['sort_order', 'updated_at']
                );

                $synced += count($pivotData);
            } catch (\Throwable $e) {
                $errors[] = ['row_number' => null, 'message' => "Types sync for '{$productKey}': {$e->getMessage()}"];
            }
        }

        return ['synced' => $synced, 'errors' => $errors];
    }

    private function uniqueSlug(string $base): string
    {
        $slug = $base;
        $n = 1;
        while (Course::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }
}
