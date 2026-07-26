<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ImportProductsJob;
use App\Models\ProductImportRun;
use App\Services\GoogleSheetsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductImportController extends Controller
{
    public function syncFromSheets(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'sheet_name' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $sheetName = $request->input('sheet_name') ?: 'Products';

        try {
            $googleSheets = app(GoogleSheetsService::class);
            $spreadsheetId = $googleSheets->findSpreadsheetByName($sheetName);

            $productRows = $googleSheets->readTab($spreadsheetId, 'Products');
            $priceRows = $googleSheets->readTab($spreadsheetId, 'Prices');
            $typeRows = $googleSheets->readTab($spreadsheetId, 'Types');

            if (empty($productRows) && empty($priceRows) && empty($typeRows)) {
                return response()->json([
                    'message' => 'No data found. Ensure the sheet has "Products", "Prices", and/or "Types" tabs with header and data rows.',
                ], 422);
            }

            if (count($productRows) <= 1 && count($priceRows) <= 1 && count($typeRows) <= 1) {
                return response()->json([
                    'message' => '"Products", "Prices", and "Types" tabs all contain only headers — no data rows found.',
                ], 422);
            }

            $spreadsheet = new Spreadsheet;

            $productsSheet = $spreadsheet->getActiveSheet();
            $productsSheet->setTitle('Products');
            if (! empty($productRows)) {
                $productsSheet->fromArray($productRows, null, 'A1');
            }

            $pricesSheet = $spreadsheet->createSheet();
            $pricesSheet->setTitle('Prices');
            if (! empty($priceRows)) {
                $pricesSheet->fromArray($priceRows, null, 'A1');
            }

            $typesSheet = $spreadsheet->createSheet();
            $typesSheet->setTitle('Types');
            if (! empty($typeRows)) {
                $typesSheet->fromArray($typeRows, null, 'A1');
            }

            $importId = (string) Str::uuid();
            $storedPath = 'imports/products/'.$importId.'.xlsx';

            Storage::makeDirectory('imports/products');
            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save(Storage::path($storedPath));
            $spreadsheet->disconnectWorksheets();
        } catch (\RuntimeException $e) {
            \Log::error('Product sheet import error: '.$e->getMessage(), ['exception' => $e]);

            return response()->json(['message' => 'Import failed due to a runtime error.'], 422);
        } catch (\Throwable $e) {
            \Log::error('Product sheet import error: '.$e->getMessage(), ['exception' => $e]);

            return response()->json(['message' => 'Failed to read from Google Sheets.'], 422);
        }

        $totalRows = max(0, count($productRows) - 1) + max(0, count($priceRows) - 1) + max(0, count($typeRows) - 1);

        try {
            ProductImportRun::create([
                'id' => $importId,
                'user_id' => $request->user()->id,
                'status' => 'queued',
                'progress' => 0,
                'total_rows' => $totalRows,
                'original_filename' => $sheetName.' (Google Sheets)',
                'stored_path' => $storedPath,
                'message' => 'Import queued.',
            ]);

            ImportProductsJob::dispatch($importId);
        } catch (\Throwable $e) {
            Storage::delete($storedPath);
            throw $e;
        }

        return response()->json([
            'importId' => $importId,
            'message' => 'Product import from Google Sheets queued.',
        ]);
    }

    public function status(Request $request, string $importId): JsonResponse
    {
        $run = ProductImportRun::with(['errors' => fn ($q) => $q->orderBy('id')->limit(25)])
            ->where('user_id', $request->user()->id)
            ->find($importId);

        if (! $run) {
            return response()->json(['status' => 'not_found'], 404);
        }

        return response()->json([
            'importId' => $run->id,
            'status' => $run->status,
            'progress' => $run->progress,
            'message' => $run->message,
            'data' => [
                'created' => $run->created_count,
                'updated' => $run->updated_count,
                'price_created' => $run->price_created_count,
                'price_updated' => $run->price_updated_count,
                'type_synced' => $run->type_synced_count,
                'processed' => $run->processed_rows,
                'total' => $run->total_rows,
                'errors' => $run->error_count,
                'errorMessages' => $run->errors->pluck('message')->all(),
            ],
        ]);
    }

    public function stream(Request $request, string $importId): StreamedResponse
    {
        return response()->stream(function () use ($request, $importId): void {
            if (function_exists('set_time_limit')) {
                @set_time_limit(0);
            }
            @ini_set('output_buffering', 'off');
            @ini_set('zlib.output_compression', '0');
            while (ob_get_level() > 0) {
                ob_end_flush();
            }
            ob_implicit_flush(true);

            for ($i = 0; $i < 300; $i++) {
                $run = ProductImportRun::with(['errors' => fn ($q) => $q->orderBy('id')->limit(25)])
                    ->where('user_id', $request->user()->id)
                    ->find($importId);

                if (! $run) {
                    break;
                }

                echo "event: progress\n";
                echo 'data: '.json_encode([
                    'importId' => $run->id,
                    'status' => $run->status,
                    'progress' => $run->progress,
                    'message' => $run->message,
                    'data' => [
                        'created' => $run->created_count,
                        'updated' => $run->updated_count,
                        'price_created' => $run->price_created_count,
                        'price_updated' => $run->price_updated_count,
                        'processed' => $run->processed_rows,
                        'total' => $run->total_rows,
                        'errors' => $run->error_count,
                        'errorMessages' => $run->errors->pluck('message')->all(),
                    ],
                ])."\n\n";
                flush();

                if (in_array($run->status, ['completed', 'failed'], true)) {
                    break;
                }
                sleep(1);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream; charset=utf-8',
            'Cache-Control' => 'no-cache, no-transform',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}
