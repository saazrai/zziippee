<?php

namespace App\Http\Controllers\Admin\Catalog;

use App\Http\Controllers\Controller;
use App\Jobs\ImportCurriculumJob;
use App\Models\Course;
use App\Models\CurriculumImportRun;
use App\Services\GoogleSheetsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CurriculumImportController extends Controller
{
    public function importAsync(Request $request, Course $course): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'file' => ['required', 'file', 'mimes:xls,xlsx', 'max:10240'],
            'delete_missing' => ['nullable', 'boolean'],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $importId = (string) Str::uuid();
        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $storedFilename = sprintf('%s.%s', $importId, $ext);
        $filePath = 'imports/curriculum/'.$storedFilename;
        $file->storeAs('imports/curriculum', $storedFilename);

        CurriculumImportRun::create([
            'id' => $importId,
            'user_id' => $request->user()->id,
            'course_id' => $course->id,
            'delete_missing' => $request->boolean('delete_missing', false),
            'status' => 'queued',
            'progress' => 0,
            'total_rows' => 400,
            'original_filename' => $file->getClientOriginalName(),
            'stored_path' => $filePath,
            'file_extension' => $ext,
            'message' => 'Import queued.',
        ]);

        ImportCurriculumJob::dispatch($importId);

        return response()->json([
            'importId' => $importId,
            'message' => 'Curriculum import queued.',
        ]);
    }

    public function syncFromSheets(Request $request, Course $course): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'sheet_name' => ['nullable', 'string', 'max:255'],
            'delete_missing' => ['nullable', 'boolean'],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $sheetName = $request->input('sheet_name') ?: $course->code;

        try {
            $googleSheets = app(GoogleSheetsService::class);
            $spreadsheetId = $googleSheets->findSpreadsheetByName($sheetName);

            $tabNames = ['Domains', 'Objectives', 'Lessons', 'Topics', 'Concepts'];
            $spreadsheet = new Spreadsheet;
            $firstSheet = true;

            foreach ($tabNames as $tabName) {
                $rows = $googleSheets->readTab($spreadsheetId, $tabName);
                if (empty($rows)) {
                    continue;
                }
                if ($firstSheet) {
                    $sheet = $spreadsheet->getActiveSheet();
                    $sheet->setTitle($tabName);
                    $firstSheet = false;
                } else {
                    $sheet = new Worksheet($spreadsheet, $tabName);
                    $spreadsheet->addSheet($sheet);
                }
                $this->fillSheetAsStrings($sheet, $rows);
            }

            if ($firstSheet) {
                return response()->json(['message' => 'No data found in the Google Sheets document. Ensure it has at least a Domains tab with data.'], 422);
            }

            $importId = (string) Str::uuid();
            $storedPath = 'imports/curriculum/'.$importId.'.xlsx';

            Storage::makeDirectory('imports/curriculum');
            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save(Storage::path($storedPath));
            $spreadsheet->disconnectWorksheets();
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Failed to read from Google Sheets: '.$e->getMessage()], 422);
        }

        try {
            CurriculumImportRun::create([
                'id' => $importId,
                'user_id' => $request->user()->id,
                'course_id' => $course->id,
                'delete_missing' => $request->boolean('delete_missing', false),
                'status' => 'queued',
                'progress' => 0,
                'total_rows' => 400,
                'original_filename' => $sheetName.' (Google Sheets)',
                'stored_path' => $storedPath,
                'file_extension' => 'xlsx',
                'message' => 'Import queued.',
            ]);

            ImportCurriculumJob::dispatch($importId);
        } catch (\Throwable $e) {
            Storage::delete($storedPath);
            throw $e;
        }

        return response()->json([
            'importId' => $importId,
            'message' => 'Curriculum import from Google Sheets queued.',
        ]);
    }

    /**
     * Global sync: read from a shared "Curriculum" spreadsheet and import for a specific course.
     */
    public function syncFromSheetsGlobal(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'sheet_name' => ['nullable', 'string', 'max:255'],
            'course_name' => ['nullable', 'string', 'max:255'],
            'course_id' => ['nullable', 'integer', 'exists:courses,id'],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $sheetName = $request->input('sheet_name') ?: 'Curriculum';
        $courseName = $request->input('course_name');

        $totalRows = 0;

        try {
            $googleSheets = app(GoogleSheetsService::class);
            $spreadsheetId = $googleSheets->findSpreadsheetByName($sheetName);

            $tabNames = ['Domains', 'Objectives', 'Lessons', 'Topics', 'Concepts'];
            $spreadsheet = new Spreadsheet;
            $firstSheet = true;

            foreach ($tabNames as $tabName) {
                $rows = $googleSheets->readTab($spreadsheetId, $tabName);
                if (empty($rows)) {
                    continue;
                }
                $totalRows += max(0, count($rows) - 1);
                if ($firstSheet) {
                    $sheet = $spreadsheet->getActiveSheet();
                    $sheet->setTitle($tabName);
                    $firstSheet = false;
                } else {
                    $sheet = new Worksheet($spreadsheet, $tabName);
                    $spreadsheet->addSheet($sheet);
                }
                $this->fillSheetAsStrings($sheet, $rows);
            }

            if ($firstSheet) {
                return response()->json(['message' => 'No data found in the Google Sheets document. Ensure it has at least a Domains tab with data.'], 422);
            }

            $importId = (string) Str::uuid();
            $storedPath = 'imports/curriculum/'.$importId.'.xlsx';

            Storage::makeDirectory('imports/curriculum');
            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save(Storage::path($storedPath));
            $spreadsheet->disconnectWorksheets();
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Failed to read from Google Sheets: '.$e->getMessage()], 422);
        }

        try {
            if ($request->filled('course_id')) {
                $course = Course::where('is_active', true)->find($request->input('course_id'));
            } else {
                $course = Course::where('is_active', true)
                    ->where(function ($q) use ($courseName) {
                        $q->where('code', 'like', '%'.$courseName.'%')
                            ->orWhere('name', 'like', '%'.$courseName.'%')
                            ->orWhere('id', $courseName);
                    })
                    ->first();
            }

            if (! $course) {
                return response()->json(['message' => 'No active course found. Select a course before syncing curriculum.'], 422);
            }

            CurriculumImportRun::create([
                'id' => $importId,
                'user_id' => $request->user()->id,
                'course_id' => $course->id,
                'delete_missing' => false,
                'status' => 'queued',
                'progress' => 0,
                'total_rows' => $totalRows,
                'original_filename' => $sheetName.' (Google Sheets)',
                'stored_path' => $storedPath,
                'file_extension' => 'xlsx',
                'message' => 'Import queued.',
            ]);

            ImportCurriculumJob::dispatch($importId);
        } catch (\Throwable $e) {
            Storage::delete($storedPath);
            throw $e;
        }

        return response()->json([
            'importId' => $importId,
            'message' => 'Curriculum import from Google Sheets queued.',
        ]);
    }

    public function statusGlobal(Request $request, string $importId): JsonResponse
    {
        $run = CurriculumImportRun::with(['errors' => fn ($query) => $query->orderBy('id')->limit(25)])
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
                'deleted' => $run->deleted_count,
                'processed' => $run->processed_rows,
                'total' => $run->total_rows,
                'errors' => $run->error_count,
                'errorMessages' => $run->errors->pluck('message')->all(),
            ],
        ]);
    }

    public function streamGlobal(Request $request, string $importId): StreamedResponse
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

            for ($i = 0; $i < 600; $i++) {
                $run = CurriculumImportRun::with(['errors' => fn ($q) => $q->orderBy('id')->limit(25)])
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
                        'deleted' => $run->deleted_count,
                        'processed' => $run->processed_rows,
                        'total' => $run->total_rows,
                        'errors' => $run->error_count,
                        'errorMessages' => $run->errors->pluck('message')->all(),
                    ],
                ]).'\\n\\n';
                flush();

                if (in_array($run->status, ['completed', 'failed'], true)) {
                    break;
                }
                sleep(1);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache, no-transform',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    public function status(Request $request, Course $course, string $importId): JsonResponse
    {
        $run = CurriculumImportRun::with(['errors' => fn ($query) => $query->orderBy('id')->limit(25)])
            ->where('user_id', $request->user()->id)
            ->where('course_id', $course->id)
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
                'deleted' => $run->deleted_count,
                'processed' => $run->processed_rows,
                'total' => $run->total_rows,
                'errors' => $run->error_count,
                'errorMessages' => $run->errors->pluck('message')->all(),
            ],
        ]);
    }

    public function stream(Request $request, Course $course, string $importId): StreamedResponse
    {
        return response()->stream(function () use ($request, $course, $importId): void {
            if (function_exists('set_time_limit')) {
                @set_time_limit(0);
            }
            @ini_set('output_buffering', 'off');
            @ini_set('zlib.output_compression', '0');
            while (ob_get_level() > 0) {
                ob_end_flush();
            }
            ob_implicit_flush(true);

            for ($i = 0; $i < 600; $i++) {
                $run = CurriculumImportRun::with(['errors' => fn ($q) => $q->orderBy('id')->limit(25)])
                    ->where('user_id', $request->user()->id)
                    ->where('course_id', $course->id)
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
                        'deleted' => $run->deleted_count,
                        'processed' => $run->processed_rows,
                        'total' => $run->total_rows,
                        'errors' => $run->error_count,
                        'errorMessages' => $run->errors->pluck('message')->all(),
                    ],
                ]).'\\n\\n';
                flush();

                if (in_array($run->status, ['completed', 'failed'], true)) {
                    break;
                }
                sleep(1);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache, no-transform',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    /** @param array<int, array<int, mixed>> $rows */
    private function fillSheetAsStrings(Worksheet $sheet, array $rows): void
    {
        foreach ($rows as $rowIdx => $rowData) {
            foreach ($rowData as $colIdx => $value) {
                if ($value === null || $value === '') {
                    continue;
                }
                $col = Coordinate::stringFromColumnIndex($colIdx + 1);
                $sheet->setCellValueExplicit($col.($rowIdx + 1), (string) $value, DataType::TYPE_STRING);
            }
        }
    }
}
