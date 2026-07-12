<?php

namespace App\Services;

use App\Models\ProductType;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ProductTypeImportService
{
    /**
     * Import product types from an xlsx file.
     *
     * The spreadsheet must have a header row with at minimum "name" or "type".
     * Supported columns: name (or type), slug, description, is_active (or status).
     * Product Types are upserted by name or slug (case-insensitive).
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

        $allTypes = ProductType::all();

        foreach ($rows as $rowIndex => $row) {
            $processed++;
            $sheetRow = $rowIndex + 2; // +1 for header, +1 for 1-based

            $data = [];
            foreach ($headers as $i => $header) {
                if ($header !== '') {
                    $data[$header] = trim((string) ($row[$i] ?? ''));
                }
            }

            $name = $data['name'] ?? ($data['type'] ?? '');
            if ($name === '') {
                $progress(['processed' => $processed, 'total' => $total, 'message' => "Row {$sheetRow}: Skipped (no name)"]);

                continue;
            }

            $slugInput = $data['slug'] ?? '';
            $slug = $slugInput !== '' ? Str::slug($slugInput) : Str::slug($name);

            $statusInput = strtolower($data['is_active'] ?? ($data['status'] ?? 'active'));
            $isActive = ! in_array($statusInput, ['false', '0', 'no', 'inactive'], true);

            $typeData = [
                'name' => $name,
                'slug' => $slug,
                'description' => ($data['description'] ?? '') ?: null,
                'is_active' => $isActive,
            ];

            try {
                $existing = $allTypes->first(function ($t) use ($name, $slug) {
                    return strcasecmp(trim($t->name), trim($name)) === 0 || strcasecmp(trim($t->slug), trim($slug)) === 0;
                });

                if ($existing) {
                    $existing->update($typeData);
                    $updated++;
                    $progress(['processed' => $processed, 'total' => $total, 'message' => "Row {$sheetRow}: Updated product type '{$name}'"]);
                } else {
                    $newType = ProductType::create($typeData);
                    $allTypes->push($newType);
                    $created++;
                    $progress(['processed' => $processed, 'total' => $total, 'message' => "Row {$sheetRow}: Created product type '{$name}'"]);
                }
            } catch (\Throwable $e) {
                $errors[] = ['row_number' => $sheetRow, 'message' => "Row {$sheetRow}: {$e->getMessage()}"];
                $progress(['processed' => $processed, 'total' => $total, 'message' => "Row {$sheetRow}: Error — {$e->getMessage()}"]);
            }
        }

        return ['created' => $created, 'updated' => $updated, 'total' => $total, 'errors' => $errors];
    }
}
