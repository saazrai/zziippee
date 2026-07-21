<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\ProductType;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ProductImportService
{
    /**
     * Import products, prices, and type associations from an xlsx file with three sheets.
     *
     * Sheet "Products" columns: course, name, short_description, description, starts_at, ends_at
     * Sheet "Prices"   columns: product, currency_code, plan, duration, price, discount_percent
     * Sheet "Types"    columns: product, type, sort_order
     *
     * Products are upserted by course code (one product per course).
     * Prices are upserted by (product_id, plan, duration, currency_code).
     * Types are synced (replaced) per product via the pivot table.
     *
     * @param  callable(array{processed:int,total:int,message:string}):void  $progress
     * @return array{created:int,updated:int,price_created:int,price_updated:int,type_synced:int,total:int,errors:list<array{row_number:int|null,message:string}>}
     */
    public function import(string $absolutePath, callable $progress): array
    {
        $spreadsheet = IOFactory::load($absolutePath);
        $spreadsheet->disconnectWorksheets();

        $spreadsheetReloaded = IOFactory::load($absolutePath);

        $productsSheet = null;
        $pricesSheet = null;
        $typesSheet = null;

        foreach ($spreadsheetReloaded->getAllSheets() as $sheet) {
            $title = strtolower(trim($sheet->getTitle()));
            if ($title === 'products') {
                $productsSheet = $sheet;
            } elseif ($title === 'prices') {
                $pricesSheet = $sheet;
            } elseif ($title === 'types') {
                $typesSheet = $sheet;
            }
        }

        $productRows = $productsSheet ? $productsSheet->toArray(null, true, true, false) : [];
        $priceRows = $pricesSheet ? $pricesSheet->toArray(null, true, true, false) : [];
        $typeRows = $typesSheet ? $typesSheet->toArray(null, true, true, false) : [];
        $spreadsheetReloaded->disconnectWorksheets();

        $courses = Course::all()->keyBy(fn (Course $c) => strtoupper((string) $c->code));

        $created = 0;
        $updated = 0;
        $priceCreated = 0;
        $priceUpdated = 0;
        $typeSynced = 0;
        $errors = [];

        [$created, $updated, $errors, $productsByName] = $this->importProducts(
            $productRows, $courses, $progress, $created, $updated, $errors
        );

        $productRowCount = max(0, count($productRows) - 1);

        [$priceCreated, $priceUpdated, $errors] = $this->importPrices(
            $priceRows, $productsByName, $progress, $priceCreated, $priceUpdated, $errors,
            $productRowCount
        );

        $priceRowCount = max(0, count($priceRows) - 1);

        [$typeSynced, $errors] = $this->importTypes(
            $typeRows, $productsByName, $progress, $typeSynced, $errors,
            $productRowCount + $priceRowCount
        );

        $total = $productRowCount + $priceRowCount + max(0, count($typeRows) - 1);

        return [
            'created' => $created,
            'updated' => $updated,
            'price_created' => $priceCreated,
            'price_updated' => $priceUpdated,
            'type_synced' => $typeSynced,
            'total' => $total,
            'errors' => $errors,
        ];
    }

    /**
     * @param  array<int, array<int, mixed>>  $rows
     * @param  Collection<string, Course>  $courses
     * @param  callable(array{processed:int,total:int,message:string}):void  $progress
     * @param  list<array{row_number:int|null,message:string}>  $errors
     * @return array{int, int, list<array{row_number:int|null,message:string}>, array<string,Product>}
     */
    private function importProducts(
        array $rows,
        Collection $courses,
        callable $progress,
        int $created,
        int $updated,
        array $errors,
    ): array {
        if (count($rows) < 2) {
            return [$created, $updated, $errors, []];
        }

        $rawHeaders = array_shift($rows);
        $headers = array_map(fn ($h) => strtolower(trim((string) $h)), $rawHeaders);

        $rows = array_values(array_filter($rows, function ($row) {
            return ! empty(array_filter(array_map('trim', array_map('strval', $row))));
        }));

        $productsByName = [];

        foreach ($rows as $rowIndex => $row) {
            $sheetRow = $rowIndex + 2;
            $data = [];
            foreach ($headers as $i => $header) {
                if ($header !== '') {
                    $data[$header] = trim((string) ($row[$i] ?? ''));
                }
            }

            $courseCode = strtoupper($data['course'] ?? '');
            if ($courseCode === '') {
                $progress(['processed' => $rowIndex + 1, 'total' => count($rows), 'message' => "Products row {$sheetRow}: Skipped (no course)"]);

                continue;
            }

            $course = $courses->get($courseCode);
            if (! $course) {
                $errors[] = ['row_number' => $sheetRow, 'message' => "Products row {$sheetRow}: Course '{$courseCode}' not found — sync courses first"];
                $progress(['processed' => $rowIndex + 1, 'total' => count($rows), 'message' => "Products row {$sheetRow}: Error — course '{$courseCode}' not found"]);

                continue;
            }

            $name = $data['name'] ?? '';
            if ($name === '') {
                $errors[] = ['row_number' => $sheetRow, 'message' => "Products row {$sheetRow}: Missing name for course '{$courseCode}'"];
                $progress(['processed' => $rowIndex + 1, 'total' => count($rows), 'message' => "Products row {$sheetRow}: Error — missing name"]);

                continue;
            }

            $shortDesc = ($data['short_description'] ?? '') ?: null;
            if ($shortDesc !== null) {
                $shortDesc = mb_substr($shortDesc, 0, 500);
            }

            $productData = [
                'name' => $name,
                'short_description' => $shortDesc,
                'description' => ($data['description'] ?? '') ?: null,
                'starts_at' => $this->parseDate($data['starts_at'] ?? ''),
                'ends_at' => $this->parseDate($data['ends_at'] ?? ''),
                'is_active' => true,
            ];

            try {
                $existing = Product::where('course_id', $course->id)->first();

                if ($existing) {
                    $existing->update($productData);
                    $productsByName[strtoupper($name)] = $existing->refresh();
                    $updated++;
                    $progress(['processed' => $rowIndex + 1, 'total' => count($rows), 'message' => "Products row {$sheetRow}: Updated '{$name}'"]);
                } else {
                    $slug = $this->uniqueSlug(Str::slug($name));
                    $product = Product::create(array_merge($productData, [
                        'course_id' => $course->id,
                        'slug' => $slug,
                    ]));
                    $productsByName[strtoupper($name)] = $product;
                    $created++;
                    $progress(['processed' => $rowIndex + 1, 'total' => count($rows), 'message' => "Products row {$sheetRow}: Created '{$name}'"]);
                }
            } catch (\Throwable $e) {
                $errors[] = ['row_number' => $sheetRow, 'message' => "Products row {$sheetRow}: {$e->getMessage()}"];
                $progress(['processed' => $rowIndex + 1, 'total' => count($rows), 'message' => "Products row {$sheetRow}: Error — {$e->getMessage()}"]);
            }
        }

        return [$created, $updated, $errors, $productsByName];
    }

    /**
     * @param  array<int, array<int, mixed>>  $rows
     * @param  array<string, Product>  $productsByName
     * @param  callable(array{processed:int,total:int,message:string}):void  $progress
     * @param  list<array{row_number:int|null,message:string}>  $errors
     * @return array{int, int, list<array{row_number:int|null,message:string}>}
     */
    private function importPrices(
        array $rows,
        array $productsByName,
        callable $progress,
        int $priceCreated,
        int $priceUpdated,
        array $errors,
        int $productRowCount,
    ): array {
        if (count($rows) < 2) {
            return [$priceCreated, $priceUpdated, $errors];
        }

        $rawHeaders = array_shift($rows);
        $headers = array_map(fn ($h) => strtolower(trim((string) $h)), $rawHeaders);

        $rows = array_values(array_filter($rows, function ($row) {
            return ! empty(array_filter(array_map('trim', array_map('strval', $row))));
        }));

        // Build lookup keyed by both product name and course code.
        $productLookupForPrices = [];
        foreach (Product::with('course')->get() as $p) {
            $productLookupForPrices[strtoupper(trim($p->name))] = $p;
            if ($p->course) {
                $productLookupForPrices[strtoupper(trim($p->course->code))] = $p;
            }
        }
        $productsByName = array_merge($productLookupForPrices, $productsByName);

        foreach ($rows as $rowIndex => $row) {
            $sheetRow = $rowIndex + 2;
            $processed = $productRowCount + $rowIndex + 1;

            $data = [];
            foreach ($headers as $i => $header) {
                if ($header !== '') {
                    $data[$header] = trim((string) ($row[$i] ?? ''));
                }
            }

            $productName = strtoupper($data['product'] ?? '');
            if ($productName === '') {
                $progress(['processed' => $processed, 'total' => $processed, 'message' => "Prices row {$sheetRow}: Skipped (no product)"]);

                continue;
            }

            $product = $productsByName[$productName] ?? null;
            if (! $product) {
                $errors[] = ['row_number' => null, 'message' => "Prices row {$sheetRow}: Product '{$productName}' not found"];
                $progress(['processed' => $processed, 'total' => $processed, 'message' => "Prices row {$sheetRow}: Error — product '{$productName}' not found"]);

                continue;
            }

            $currencyCode = $this->normalizeCurrency($data['currency_code'] ?? 'USD');
            $plan = $data['plan'] ?? 'lifetime';
            $duration = ($data['duration'] ?? '') !== '' ? (int) $data['duration'] : null;
            $price = (float) ($data['price'] ?? 0);
            $discountPercent = (int) ($data['discount_percent'] ?? 0);

            try {
                $existing = ProductPrice::where('product_id', $product->id)
                    ->where('plan', $plan)
                    ->where('currency_code', $currencyCode)
                    ->where('duration', $duration)
                    ->first();

                if ($existing) {
                    $existing->update([
                        'price' => $price,
                        'discount_percent' => $discountPercent,
                        'is_active' => true,
                    ]);
                    $priceUpdated++;
                    $progress(['processed' => $processed, 'total' => $processed, 'message' => "Prices row {$sheetRow}: Updated price for '{$productName}' ({$plan})"]);
                } else {
                    ProductPrice::create([
                        'product_id' => $product->id,
                        'currency_code' => $currencyCode,
                        'plan' => $plan,
                        'duration' => $duration,
                        'price' => $price,
                        'discount_percent' => $discountPercent,
                        'is_active' => true,
                    ]);
                    $priceCreated++;
                    $progress(['processed' => $processed, 'total' => $processed, 'message' => "Prices row {$sheetRow}: Created price for '{$productName}' ({$plan})"]);
                }
            } catch (\Throwable $e) {
                $errors[] = ['row_number' => null, 'message' => "Prices row {$sheetRow}: {$e->getMessage()}"];
                $progress(['processed' => $processed, 'total' => $processed, 'message' => "Prices row {$sheetRow}: Error — {$e->getMessage()}"]);
            }
        }

        return [$priceCreated, $priceUpdated, $errors];
    }

    /**
     * @param  array<int, array<int, mixed>>  $rows
     * @param  array<string, Product>  $productsByName
     * @param  callable(array{processed:int,total:int,message:string}):void  $progress
     * @param  list<array{row_number:int|null,message:string}>  $errors
     * @return array{int, list<array{row_number:int|null,message:string}>}
     */
    private function importTypes(
        array $rows,
        array $productsByName,
        callable $progress,
        int $typeSynced,
        array $errors,
        int $rowOffset,
    ): array {
        if (count($rows) < 2) {
            return [$typeSynced, $errors];
        }

        $rawHeaders = array_shift($rows);
        $headers = array_map(fn ($h) => str_replace(' ', '_', strtolower(trim((string) $h))), $rawHeaders);

        $rows = array_values(array_filter($rows, function ($row) {
            return ! empty(array_filter(array_map('trim', array_map('strval', $row))));
        }));

        // Build lookup keyed by both product name AND course code so the sheet
        // can use either identifier (course codes are the common convention).
        $productLookup = [];
        foreach (Product::with('course')->get() as $p) {
            $productLookup[strtoupper(trim($p->name))] = $p;
            if ($p->course) {
                $productLookup[strtoupper(trim($p->course->code))] = $p;
            }
        }
        // Products imported in this same run (keyed by name) take precedence.
        $productLookup = array_merge($productLookup, $productsByName);

        $allTypes = ProductType::all()->keyBy(fn (ProductType $t) => strtolower(trim($t->name)));

        // Collect all type IDs (with sort_order) per product before syncing
        $typeMap = []; // PRODUCT_NAME => [type_id => sort_order]

        foreach ($rows as $rowIndex => $row) {
            $sheetRow = $rowIndex + 2;
            $processed = $rowOffset + $rowIndex + 1;

            $data = [];
            foreach ($headers as $i => $header) {
                if ($header !== '') {
                    $data[$header] = trim((string) ($row[$i] ?? ''));
                }
            }

            $productName = strtoupper($data['product'] ?? '');
            $typeName = strtolower($data['type'] ?? '');

            if ($productName === '' || $typeName === '') {
                $progress(['processed' => $processed, 'total' => $processed, 'message' => "Types row {$sheetRow}: Skipped (empty)"]);

                continue;
            }

            $product = $productLookup[$productName] ?? null;
            if (! $product) {
                $errors[] = ['row_number' => $sheetRow, 'message' => "Types row {$sheetRow}: Product '{$productName}' not found"];
                $progress(['processed' => $processed, 'total' => $processed, 'message' => "Types row {$sheetRow}: Error — product not found"]);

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
                    $progress(['processed' => $processed, 'total' => $processed, 'message' => "Types row {$sheetRow}: Auto-created product type '{$data['type']}'"]);
                } catch (\Throwable $e) {
                    $errors[] = ['row_number' => $sheetRow, 'message' => "Types row {$sheetRow}: Error creating product type '{$data['type']}' — {$e->getMessage()}"];
                    $progress(['processed' => $processed, 'total' => $processed, 'message' => "Types row {$sheetRow}: Error — {$e->getMessage()}"]);

                    continue;
                }
            }

            $rawSortOrder = $data['sort_order'] ?? '';
            $sortOrder = $rawSortOrder !== '' ? max(1, (int) $rawSortOrder) : ($rowIndex + 1);

            $typeMap[$productName][$type->id] = $sortOrder;
            $progress(['processed' => $processed, 'total' => $processed, 'message' => "Types row {$sheetRow}: Mapped '{$productName}' → '{$data['type']}' (order {$sortOrder})"]);
        }

        foreach ($typeMap as $productName => $typeIds) {
            $product = $productLookup[$productName] ?? null;
            if (! $product) {
                continue;
            }

            try {
                $syncData = collect($typeIds)
                    ->mapWithKeys(fn ($sortOrder, $id) => [$id => ['sort_order' => $sortOrder]])
                    ->all();
                $product->productTypes()->sync($syncData);
                $typeSynced += count($typeIds);
            } catch (\Throwable $e) {
                $errors[] = ['row_number' => null, 'message' => "Types sync for '{$productName}': {$e->getMessage()}"];
            }
        }

        return [$typeSynced, $errors];
    }

    private function parseDate(string $value): ?string
    {
        if ($value === '') {
            return null;
        }

        $formats = ['n/j/Y', 'n/j/y', 'Y-m-d', 'd/m/Y', 'm-d-Y'];
        foreach ($formats as $format) {
            try {
                return Carbon::createFromFormat($format, $value)->toDateString();
            } catch (\Throwable) {
            }
        }

        return null;
    }

    private function normalizeCurrency(string $code): string
    {
        return match ($code) {
            '$' => 'USD',
            '€' => 'EUR',
            '£' => 'GBP',
            '¥' => 'JPY',
            default => strtoupper($code) ?: 'USD',
        };
    }

    private function uniqueSlug(string $base): string
    {
        $slug = $base;
        $n = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }
}
