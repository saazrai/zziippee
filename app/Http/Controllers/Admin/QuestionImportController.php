<?php

namespace App\Http\Controllers\Admin;

use App\Jobs\ImportQuestionsJob;
use App\Models\Course;
use App\Models\Objective;
use App\Models\QuestionImportRun;
use App\Models\Topic;
use App\Services\GoogleSheetsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Symfony\Component\HttpFoundation\StreamedResponse;

class QuestionImportController
{
    /**
     * Handle async file upload and dispatch background import job.
     */
    public function importAsync(Request $request): JsonResponse
    {
        $validated = $this->validateFileStructure($request);

        if ($validated->fails()) {
            return response()->json(['errors' => $validated->errors()], 422);
        }

        try {
            $importId = (string) Str::uuid();
            $file = $request->file('file');
            $extension = strtolower($file->getClientOriginalExtension());

            if ($extension === 'xlsx') {
                try {
                    $this->validateXlsxSafety($file->path());
                } catch (\Exception $e) {
                    Log::warning('XLSX safety check failed', ['error' => $e->getMessage()]);

                    return response()->json(['message' => $e->getMessage()], 422);
                }
            }

            $storedFilename = sprintf('%s.%s', $importId, $extension);
            $filePath = 'imports/'.$storedFilename;
            $estimatedRows = $this->estimateTotalRows($file->path(), $extension);

            $file->storeAs('imports', $storedFilename);

            QuestionImportRun::create([
                'id' => $importId,
                'user_id' => $request->user()->id,
                'course_id' => $request->input('course_id'),
                'status' => 'queued',
                'progress' => 0,
                'total_rows' => $estimatedRows,
                'original_filename' => $file->getClientOriginalName(),
                'stored_path' => $filePath,
                'file_extension' => $extension,
                'message' => 'Import queued for processing.',
            ]);

            ImportQuestionsJob::dispatch($importId);

            return response()->json([
                'importId' => $importId,
                'message' => 'Import queued for processing.',
            ]);
        } catch (\Exception $e) {
            Log::error('Question import async failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'message' => $this->getUserFriendlyErrorMessage($e),
            ], 500);
        }
    }

    /**
     * Sync questions from a Google Sheet.
     */
    public function syncFromSheets(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'spreadsheet_name' => ['nullable', 'string', 'max:255'],
            'sheet_name' => ['nullable', 'string', 'max:255'],
            'course_id' => ['nullable', 'integer'],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $spreadsheetName = $request->input('spreadsheet_name') ?: 'Questions';
        $sheetNameInput = $request->input('sheet_name');

        try {
            $googleSheets = app(GoogleSheetsService::class);
            $spreadsheetId = $googleSheets->findSpreadsheetByName($spreadsheetName);

            // Enforce prerequisite: do not allow MCQs sync without Domains, Objectives, Topics, and Concepts imported first (if available in sheet)
            $course = null;
            if ($request->filled('course_id')) {
                $course = Course::find($request->input('course_id'));
            }
            if (! $course && $spreadsheetName !== 'Questions') {
                $course = Course::where('code', trim((string) $spreadsheetName))->first();
            }

            if ($course) {
                $allTabs = [];
                try {
                    $allTabs = $googleSheets->getTabNames($spreadsheetId);
                } catch (\Throwable $e) {
                    $allTabs = [];
                }

                $dbDomainCount = $course->domains()->count();
                $dbObjectiveCount = Objective::whereHas('domain', fn ($q) => $q->where('course_id', $course->id))->count();
                $courseTopicIds = Topic::where(function ($q) use ($course) {
                    $q->whereHas('objective.domain', fn ($d) => $d->where('course_id', $course->id))
                        ->orWhereHas('lessons', fn ($l) => $l->where('course_id', $course->id));
                })->pluck('id');
                $dbTopicCount = $courseTopicIds->count();
                // Each Concepts sheet row represents one topic↔concept mapping, not one unique
                // concept — the same concept can legitimately be shared across multiple topics
                // (and courses). Count topic_concept mappings, not distinct Concept rows, or this
                // check falsely reports "missing" concepts whenever sharing is working as intended.
                $dbConceptCount = DB::table('topic_concept')->whereIn('topic_id', $courseTopicIds)->count();

                $missingPrereqs = [];
                $curriculumChecks = [
                    'Domains' => $dbDomainCount,
                    'Objectives' => $dbObjectiveCount,
                    'Topics' => $dbTopicCount,
                    'Concepts' => $dbConceptCount,
                ];

                foreach ($curriculumChecks as $tabLabel => $dbCount) {
                    $matchedTab = null;
                    foreach ($allTabs as $tName) {
                        if (strcasecmp(trim((string) $tName), $tabLabel) === 0) {
                            $matchedTab = $tName;
                            break;
                        }
                    }

                    if ($matchedTab !== null) {
                        try {
                            $rows = $googleSheets->readTab($spreadsheetId, $matchedTab);
                            $sheetCount = ! empty($rows) ? max(0, count($rows) - 1) : 0;
                            if ($sheetCount > 0 && $dbCount < $sheetCount) {
                                $missingPrereqs[] = "{$tabLabel} ({$dbCount}/{$sheetCount} in DB)";
                            }
                        } catch (\Throwable $e) {
                            // ignore tab read error during check
                        }
                    }
                }

                if (! empty($missingPrereqs)) {
                    return response()->json([
                        'message' => 'Cannot sync MCQs: Please import curriculum hierarchy first. The following curriculum sheets have pending items not yet synced to the database: '.implode(', ', $missingPrereqs),
                    ], 422);
                }
            }

            // Automatically detect all question sheets if not explicitly provided or requested as ALL/AUTO
            if (empty($sheetNameInput) || strcasecmp(trim((string) $sheetNameInput), 'ALL') === 0 || strcasecmp(trim((string) $sheetNameInput), 'AUTO') === 0) {
                $allTabs = [];
                try {
                    $allTabs = $googleSheets->getTabNames($spreadsheetId);
                } catch (\Throwable $e) {
                    $allTabs = [];
                }
                $detected = [];
                foreach ($allTabs as $tName) {
                    $firstRow = $googleSheets->readTab($spreadsheetId, $tName);
                    if (! empty($firstRow) && count($firstRow) > 1 && GoogleSheetsService::isQuestionTab($tName, $firstRow[0] ?? [])) {
                        $detected[] = $tName;
                    }
                }
                $tabNames = ! empty($detected) ? $detected : (empty($sheetNameInput) ? ['MCQs'] : array_values(array_filter(array_map('trim', explode(',', $sheetNameInput)))));
            } else {
                $tabNames = array_values(array_filter(array_map('trim', explode(',', $sheetNameInput))));
            }

            // Read each tab and align columns by header name — tabs are not guaranteed
            // to share the same column layout (e.g. one tab has an extra leading
            // column, or columns in a different order), so merging by position would
            // silently misalign every column for any tab after the first.
            $loadedTabs = [];
            $tabsData = [];
            foreach ($tabNames as $tabName) {
                $tabRows = $googleSheets->readTab($spreadsheetId, $tabName);

                if (empty($tabRows)) {
                    return response()->json(['message' => 'No data found in the Google Sheet "'.$tabName.'" in spreadsheet "'.$spreadsheetName.'".'], 422);
                }

                if (count($tabRows) <= 1) {
                    return response()->json(['message' => 'The sheet "'.$tabName.'" in "'.$spreadsheetName.'" has no question rows — only a header was found. Check the tab name or add data below the header row.'], 422);
                }

                $loadedTabs[] = $tabName;
                $tabsData[] = $tabRows;
            }

            $mergedRows = $this->mergeTabsByColumnName($tabsData);

            if (empty($mergedRows) || count($mergedRows) <= 1) {
                return response()->json(['message' => 'No question rows found across the sheets ('.implode(', ', $tabNames).') in spreadsheet "'.$spreadsheetName.'".'], 422);
            }

            $totalRows = count($mergedRows) - 1;
            $sheetLabel = implode(', ', $loadedTabs);

            $spreadsheet = new Spreadsheet;
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('questions');
            $sheet->fromArray($mergedRows, null, 'A1');

            $importId = (string) Str::uuid();
            $storedPath = 'imports/'.$importId.'.xlsx';

            Storage::makeDirectory('imports');
            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save(Storage::path($storedPath));
            $spreadsheet->disconnectWorksheets();
        } catch (\RuntimeException $e) {
            \Log::error('Question sheet import error: '.$e->getMessage(), ['exception' => $e]);

            return response()->json(['message' => 'Import failed due to a runtime error.'], 422);
        } catch (\Throwable $e) {
            \Log::error('Question sheet import error: '.$e->getMessage(), ['exception' => $e]);

            return response()->json(['message' => 'Failed to read from Google Sheets.'], 422);
        }

        try {
            QuestionImportRun::create([
                'id' => $importId,
                'user_id' => $request->user()->id,
                'course_id' => $request->input('course_id'),
                'status' => 'queued',
                'progress' => 0,
                'total_rows' => $totalRows,
                'original_filename' => $spreadsheetName.' (Google Sheets → '.$sheetLabel.')',
                'stored_path' => $storedPath,
                'file_extension' => 'xlsx',
                'message' => 'Import queued from Google Sheets.',
            ]);

            ImportQuestionsJob::dispatch($importId);
        } catch (\Throwable $e) {
            Storage::delete($storedPath);
            throw $e;
        }

        return response()->json([
            'importId' => $importId,
            'message' => 'Questions import from Google Sheets queued.',
        ]);
    }

    /**
     * Get the status of an import by ID (for polling fallback).
     */
    public function status(Request $request, string $importId): JsonResponse
    {
        $run = QuestionImportRun::with(['errors' => fn ($query) => $query->orderBy('id')->limit(25)])
            ->where('user_id', $request->user()->id)
            ->find($importId);

        if (! $run) {
            return response()->json([
                'importId' => $importId,
                'status' => 'not_found',
            ], 404);
        }

        // Recovery path: queued jobs that never start are likely missing queue workers.
        if (
            $run->status === 'queued' &&
            $run->created_at &&
            $run->created_at->lt(now()->subMinutes(2))
        ) {
            $run->update([
                'status' => 'failed',
                'message' => 'Import remained queued for too long. Ensure queue workers are running and retry.',
                'completed_at' => $run->completed_at ?? now(),
            ]);
            $run->refresh();
        }

        // Recovery path: if processing is stale and all rows are processed, finalize state.
        if (
            $run->status === 'processing' &&
            $run->total_rows > 0 &&
            $run->processed_rows >= $run->total_rows &&
            $run->updated_at &&
            $run->updated_at->lt(now()->subSeconds(15))
        ) {
            $run->update([
                'status' => $run->error_count > 0 ? 'completed_with_errors' : 'completed',
                'progress' => 100,
                'message' => $run->error_count > 0
                    ? 'Import finalized after processing all rows with errors.'
                    : 'Import finalized after processing all rows.',
                'completed_at' => $run->completed_at ?? now(),
            ]);
            $run->refresh();
        }

        return response()->json([
            'importId' => $importId,
            'status' => $run->status,
            'progress' => $run->progress,
            'message' => $run->message ?? '',
            'data' => $this->buildImportData($run),
        ]);
    }

    /**
     * Stream import status updates via SSE for real-time progress.
     */
    public function stream(Request $request, string $importId): StreamedResponse
    {
        $run = QuestionImportRun::where('user_id', $request->user()->id)->find($importId);

        if (! $run) {
            return response()->stream(function (): void {
                echo "event: error\n";
                echo 'data: '.json_encode([
                    'importId' => null,
                    'status' => 'not_found',
                    'message' => 'Import run not found.',
                ])."\n\n";
                flush();
            }, 404, [
                'Content-Type' => 'text/event-stream; charset=utf-8',
                'Cache-Control' => 'no-cache',
                'Connection' => 'keep-alive',
                'X-Accel-Buffering' => 'no',
            ]);
        }

        return response()->stream(function () use ($importId): void {
            if (function_exists('set_time_limit')) {
                @set_time_limit(0);
            }
            @ini_set('max_execution_time', '0');
            @ini_set('zlib.output_compression', '0');
            @ini_set('output_buffering', 'off');
            @ini_set('implicit_flush', '1');
            ignore_user_abort(true);

            while (ob_get_level() > 0) {
                ob_end_flush();
            }
            ob_implicit_flush(true);

            $isTerminal = static fn (string $status): bool => in_array($status, [
                'completed',
                'completed_with_errors',
                'failed',
            ], true);

            $maxTicks = 600;
            for ($tick = 0; $tick < $maxTicks; $tick++) {
                if (connection_aborted()) {
                    break;
                }

                $run = QuestionImportRun::with(['errors' => fn ($query) => $query->orderBy('id')->limit(25)])->find($importId);
                if (! $run) {
                    break;
                }

                $payload = [
                    'importId' => $run->id,
                    'status' => $run->status,
                    'progress' => $run->progress,
                    'message' => $run->message ?? '',
                    'data' => $this->buildImportData($run),
                ];

                echo "event: progress\n";
                echo 'data: '.json_encode($payload)."\n\n";
                flush();

                if ($isTerminal($run->status)) {
                    break;
                }

                if ($tick % 10 === 0) {
                    echo "event: heartbeat\n";
                    echo 'data: {"ok":true}'."\n\n";
                    flush();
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

    /**
     * Merge multiple sheet tabs' rows into a single row set, aligning columns by
     * header name rather than position. Each tab keeps its own header/column
     * order; the merged header is the union of all tabs' column names in
     * first-seen order, and each row is remapped into that shared layout.
     *
     * @param  array<int, array<int, array<int, mixed>>>  $tabsData  each entry is [header, ...dataRows] for one tab
     * @return array<int, array<int, mixed>>
     */
    private function mergeTabsByColumnName(array $tabsData): array
    {
        $masterHeader = [];
        $masterIndexByName = [];

        foreach ($tabsData as $tabRows) {
            foreach ($tabRows[0] as $cell) {
                $name = trim((string) $cell);
                if ($name === '' || isset($masterIndexByName[$name])) {
                    continue;
                }
                $masterIndexByName[$name] = count($masterHeader);
                $masterHeader[] = $name;
            }
        }

        $merged = [$masterHeader];

        foreach ($tabsData as $tabRows) {
            $tabColumnIndexByName = [];
            foreach ($tabRows[0] as $i => $cell) {
                $name = trim((string) $cell);
                if ($name !== '' && ! isset($tabColumnIndexByName[$name])) {
                    $tabColumnIndexByName[$name] = $i;
                }
            }

            foreach (array_slice($tabRows, 1) as $row) {
                $mergedRow = array_fill(0, count($masterHeader), '');
                foreach ($tabColumnIndexByName as $name => $tabColIdx) {
                    $mergedRow[$masterIndexByName[$name]] = $row[$tabColIdx] ?? '';
                }
                $merged[] = $mergedRow;
            }
        }

        return $merged;
    }

    /**
     * Validate uploaded file structure.
     */
    private function validateFileStructure(Request $request): \Illuminate\Validation\Validator
    {
        return Validator::make($request->all(), [
            'file' => [
                'required',
                'file',
                'max:10240', // 10 MB
                'mimes:xls,xlsx,csv',
            ],
        ]);
    }

    private function getUserFriendlyErrorMessage(\Exception $e): string
    {

        if (str_contains(strtolower($e->getMessage()), 'connection refused')) {
            return 'Database connection failed. Please try again later.';
        }

        return 'Import failed. Please check logs and try again.';
    }

    private function validateXlsxSafety(string $path): void
    {
        $zip = new \ZipArchive;
        if ($zip->open($path) === true) {
            $totalSize = 0;
            $fileCount = $zip->numFiles;

            if ($fileCount > 1000) {
                $zip->close();
                throw new \RuntimeException('Too many files inside the archive (potential zip bomb).');
            }

            for ($i = 0; $i < $fileCount; $i++) {
                $stat = $zip->statIndex($i);
                if ($stat) {
                    $totalSize += $stat['size'];
                }
            }
            $zip->close();

            if ($totalSize > 50 * 1024 * 1024) { // 50MB limit
                throw new \RuntimeException('Uncompressed size of the archive exceeds the safety limit (potential zip bomb).');
            }
        }
    }

    private function estimateTotalRows(string $path, string $extension): int
    {
        try {
            if ($extension === 'csv') {
                $lineCount = 0;
                $handle = fopen($path, 'rb');
                if (! $handle) {
                    return 0;
                }

                while (fgetcsv($handle) !== false) {
                    $lineCount++;
                }
                fclose($handle);

                return max(0, $lineCount - 1);
            }

            $worksheetInfo = IOFactory::createReaderForFile($path)->listWorksheetInfo($path);
            $rows = $worksheetInfo[0]['totalRows'] ?? 0;

            return max(0, (int) $rows - 1);
        } catch (\Throwable $exception) {
            Log::warning('Unable to estimate import row count.', [
                'message' => $exception->getMessage(),
            ]);

            return 0;
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function buildImportData(QuestionImportRun $run): array
    {
        return [
            'created' => $run->created_count,
            'updated' => $run->updated_count,
            'skipped' => $run->skipped_count,
            'notReady' => $run->not_ready_count,
            'processed' => $run->processed_rows,
            'total' => $run->total_rows,
            'errors' => $run->error_count,
            'errorMessages' => $run->errors->pluck('message')->all(),
        ];
    }
}
