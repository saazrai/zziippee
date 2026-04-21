<?php

namespace App\Http\Controllers\Admin;

use App\Jobs\ImportQuestionsJob;
use App\Models\QuestionImportRun;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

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
            $storedFilename = sprintf('%s.%s', $importId, $extension);
            $filePath = 'imports/'.$storedFilename;
            $estimatedRows = $this->estimateTotalRows($file->path(), $extension);

            $file->storeAs('imports', $storedFilename);

            QuestionImportRun::create([
                'id' => $importId,
                'user_id' => $request->user()->id,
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
            'data' => [
                'created' => $run->created_count,
                'updated' => $run->updated_count,
                'skipped' => $run->skipped_count,
                'processed' => $run->processed_rows,
                'total' => $run->total_rows,
                'errors' => $run->error_count,
                'errorMessages' => $run->errors->pluck('message')->all(),
            ],
        ]);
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

    /**
     * Convert exception to a user-friendly message.
     */
    private function getUserFriendlyErrorMessage(\Exception $e): string
    {

        if (str_contains(strtolower($e->getMessage()), 'connection refused')) {
            return 'Database connection failed. Please try again later.';
        }

        return 'Import failed. Please check logs and try again.';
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
}
