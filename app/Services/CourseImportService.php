<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseLevel;
use App\Models\Vendor;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

class CourseImportService
{
    /**
     * Import courses from an xlsx file.
     *
     * Expected columns: vendor, name, code, level, description, logo_url.
     * Courses are upserted by code (case-insensitive).
     * - vendor: matched to Vendor.code (case-insensitive)
     * - level:  matched to CourseLevel.code (e.g. L4); optional
     * - logo_url: stored as logo_path
     *
     * @param  callable(array{processed:int,total:int,message:string}):void  $progress
     * @return array{created:int,updated:int,total:int,errors:list<array{row_number:int,message:string}>}
     */
    public function import(string $absolutePath, callable $progress): array
    {
        $vendors = Vendor::all()->keyBy(fn (Vendor $v) => strtoupper((string) $v->code));
        $levels = CourseLevel::all()->keyBy(fn (CourseLevel $l) => strtoupper((string) $l->code));

        $spreadsheet = IOFactory::load($absolutePath);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, false);
        $spreadsheet->disconnectWorksheets();

        if (count($rows) < 2) {
            return ['created' => 0, 'updated' => 0, 'total' => 0, 'errors' => []];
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

        return ['created' => $created, 'updated' => $updated, 'total' => $total, 'errors' => $errors];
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
