<?php

namespace App\Http\Controllers\Admin;

use App\Jobs\ImportQuestionsJob;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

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
            $filePath = 'imports/' . $importId . '.xlsx';

            // Store the uploaded file
            $request->file('file')->storeAs('imports', $importId . '.xlsx');

            // Set initial state in cache for polling
            Cache::put('import.'.$importId, [
                'status' => 'processing',
                'progress' => 0,
                'created' => 0,
                'updated' => 0,
                'errors' => 0,
                'errorMessages' => [],
            ], now()->addMinutes(10));

            // Dispatch async job
            ImportQuestionsJob::dispatch(
                $filePath,
                $request->user()->id,
                $importId
            );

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
    public function status(string $importId): JsonResponse
    {
        $state = Cache::get('import.'.$importId);

        if (! $state) {
            return response()->json([
                'importId' => $importId,
                'status' => 'not_found',
            ], 404);
        }

        // Check job queue for processing state
        if (($state['status'] ?? '') === 'processing') {
            // If job has been processing > 10 min, mark as failed
            return response()->json([
                'importId' => $importId,
                'status' => 'processing',
                'progress' => $state['progress'] ?? 0,
                'data' => [
                    'created' => $state['created'] ?? 0,
                    'updated' => $state['updated'] ?? 0,
                    'errors' => $state['errors'] ?? 0,
                    'errorMessages' => $state['errorMessages'] ?? [],
                ],
            ]);
        }

        return response()->json([
            'importId' => $importId,
            'status' => $state['status'] ?? 'completed',
            'progress' => $state['progress'] ?? 100,
            'data' => [
                'created' => $state['created'] ?? 0,
                'updated' => $state['updated'] ?? 0,
                'errors' => $state['errors'] ?? 0,
                'errorMessages' => $state['errorMessages'] ?? [],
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

        return $e->getMessage();
    }
}
