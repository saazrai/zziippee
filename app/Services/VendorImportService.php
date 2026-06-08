<?php

namespace App\Services;

use App\Models\Vendor;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

class VendorImportService
{
    /**
     * Import vendors from an xlsx file.
     *
     * The spreadsheet must have a header row with at minimum "code" and "name".
     * Supported columns: name, code, description, website, logo_url.
     * Vendors are upserted by code (case-insensitive).
     *
     * @param  callable(array{processed:int,total:int,message:string}):void  $progress
     * @return array{created:int,updated:int,total:int,errors:list<array{row_number:int,message:string}>}
     */
    public function import(string $absolutePath, callable $progress): array
    {
        $spreadsheet = IOFactory::load($absolutePath);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, false);
        $spreadsheet->disconnectWorksheets();

        if (count($rows) < 2) {
            return ['created' => 0, 'updated' => 0, 'total' => 0, 'errors' => []];
        }

        $rawHeaders = array_shift($rows);
        $headers = array_map(fn ($h) => strtolower(trim((string) $h)), $rawHeaders);

        // Filter completely empty rows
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
            $sheetRow = $rowIndex + 2; // +1 for header, +1 for 1-based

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

            $vendorData = [
                'name' => $name,
                'description' => ($data['description'] ?? '') ?: null,
                'website' => ($data['website'] ?? '') ?: null,
                'logo_url' => ($data['logo_url'] ?? '') ?: null,
            ];

            try {
                $existing = Vendor::where('code', $code)->first();

                if ($existing) {
                    $existing->update($vendorData);
                    $updated++;
                    $progress(['processed' => $processed, 'total' => $total, 'message' => "Row {$sheetRow}: Updated vendor '{$code}'"]);
                } else {
                    $slug = $this->uniqueSlug(Str::slug($name));
                    Vendor::create(array_merge($vendorData, [
                        'code' => $code,
                        'slug' => $slug,
                        'is_active' => true,
                        'sort_order' => (int) (Vendor::max('sort_order') ?? 0) + 1,
                    ]));
                    $created++;
                    $progress(['processed' => $processed, 'total' => $total, 'message' => "Row {$sheetRow}: Created vendor '{$code}'"]);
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
        while (Vendor::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }
}
