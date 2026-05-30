<?php

namespace App\Http\Controllers\Admin\Catalog;

use App\Imports\ConceptsImport;
use App\Jobs\ImportConceptsJob;
use App\Models\ConceptImportRun;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ConceptImportController
{
     /**
      * Handle async file upload and dispatch background import job.
      */
    public function importAsync(Request $request, int $courseId): JsonResponse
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

              ConceptImportRun::create([
                   'id' => $importId,
                   'user_id' => $request->user()->id,
                   'course_id' => $courseId,
                   'status' => 'queued',
                   'progress' => 0,
                   'total_rows' => $estimatedRows,
                   'original_filename' => $file->getClientOriginalName(),
                   'stored_path' => $filePath,
                   'file_extension' => $extension,
                   'message' => 'Import queued for processing.',
               ]);

              ImportConceptsJob::dispatch($importId);

              return response()->json([
                   'importId' => $importId,
                   'message' => 'Import queued for processing.',
               ]);
          } catch (\Exception $e) {
              Log::error('Concept import async failed', [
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
         $run = ConceptImportRun::with(['errors' => fn ($query) => $query->orderBy('id')->limit(25)])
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
              'data' => $this->buildImportData($run),
          ]);
      }

      /**
       * Stream import status updates via SSE for real-time progress.
       */
    public function stream(Request $request, string $importId): StreamedResponse
     {
         $run = ConceptImportRun::where('user_id', $request->user()->id)->find($importId);

         if (! $run) {
              return response()->stream(function (): void {
                  echo "event: error\n";
                  echo 'data: '.json_encode([
                       'importId' => null,
                       'status' => 'not_found',
                       'message' => 'Import run not found.',
                   ])."\\n\\n";
                  flush();
              }, 404, [
                  'Content-Type' => 'text/event-stream',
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
                  ob_endFlush();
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

                  $run = ConceptImportRun::with(['errors' => fn ($query) => $query->orderBy('id')->limit(25)])->find($importId);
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
                  echo 'data: '.json_encode($payload)."\\n\\n";
                  flush();

                  if ($isTerminal($run->status)) {
                      break;
                  }

                  if ($tick % 10 === 0) {
                      echo "event: heartbeat\n";
                      echo 'data: {"ok":true}'."\\n\\n";
                      flush();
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

    private function buildImportData(ConceptImportRun $run): array
     {
         return [
              'created' => $run->created_count,
              'updated' => $run->updated_count,
              'processed' => $run->processed_rows,
              'total' => $run->total_rows,
              'errors' => $run->error_count,
              'errorMessages' => $run->errors->pluck('message')->all(),
          ];
      }
}
