<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Jobs\ImportProductTypesJob;
use App\Models\ProductTypeImportRun;
use App\Services\GoogleSheetsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductTypeImportController extends Controller
{
    public function syncFromSheets(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'sheet_name' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $sheetName = $request->input('sheet_name') ?: 'Product Types';

        try {
            $googleSheets = app(GoogleSheetsService::class);
            $spreadsheetId = $googleSheets->findSpreadsheetByName($sheetName);

            $rows = $googleSheets->readTab($spreadsheetId, 'Product Types');
            if (empty($rows)) {
                $rows = $googleSheets->readTab($spreadsheetId, 'Types');
            }

            if (empty($rows)) {
                return response()->json([
                    'message' => 'No data found in the "Product Types" or "Types" tab. Ensure the sheet has valid header and data rows.',
                ], 422);
            }

            $spreadsheet = new Spreadsheet;
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Product Types');
            $sheet->fromArray($rows, null, 'A1');

            $importId = (string) Str::uuid();
            $storedPath = 'imports/product_types/'.$importId.'.xlsx';

            Storage::makeDirectory('imports/product_types');
            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save(Storage::path($storedPath));
            $spreadsheet->disconnectWorksheets();
        } catch (\RuntimeException $e) {
            \Log::error('Import error: '.$e->getMessage(), ['exception' => $e]);

            return response()->json(['message' => 'Import failed due to a runtime error.'], 422);
        } catch (\Throwable $e) {
            \Log::error('Import error: '.$e->getMessage(), ['exception' => $e]);

            return response()->json(['message' => 'Failed to read from Google Sheets.'], 422);
        }

        try {
            ProductTypeImportRun::create([
                'id' => $importId,
                'user_id' => $request->user()->id,
                'status' => 'queued',
                'progress' => 0,
                'total_rows' => max(0, count($rows) - 1),
                'original_filename' => $sheetName.' (Google Sheets)',
                'stored_path' => $storedPath,
                'message' => 'Import queued.',
            ]);

            ImportProductTypesJob::dispatch($importId);
        } catch (\Throwable $e) {
            Storage::delete($storedPath);
            throw $e;
        }

        return response()->json([
            'importId' => $importId,
            'message' => 'Product Types import from Google Sheets queued.',
        ]);
    }

    public function status(Request $request, string $importId): JsonResponse
    {
        $run = ProductTypeImportRun::with(['errors' => fn ($q) => $q->orderBy('id')->limit(25)])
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
                $run = ProductTypeImportRun::with(['errors' => fn ($q) => $q->orderBy('id')->limit(25)])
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
