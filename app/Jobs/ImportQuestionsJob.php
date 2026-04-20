<?php

namespace App\Jobs;

use App\Events\ImportProgress;
use App\Imports\QuestionsImport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ImportQuestionsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $filePath;

    protected $userId;

    protected $importId;

    public function __construct($filePath, $userId, $importId)
       {
         $this->filePath = $filePath;
         $this->userId = $userId;
         $this->importId = $importId;
        }

    public function handle(): void
       {
           try {
               $import = new QuestionsImport();
              Excel::import($import, Storage::path($this->filePath));

                   // Collect final stats from QuestionsImport
                  $created = $import->createdCount ?? 0;
                  $updated = $import->updatedCount ?? 0;
                  $errors = $import->errorCount ?? 0;
                  $errorMessages = array_slice($import->getErrors(), 0, 10);

                   // Clean up uploaded file
                  Storage::delete($this->filePath);

              } catch (\Exception $e) {
               Log::error('Questions import job failed', [
                   'error' => $e->getMessage(),
                   'trace' => $e->getTraceAsString(),
                  ]);

                  Storage::delete($this->filePath);

                  Cache::put('import.'.$this->importId, [
                      'status' => 'failed',
                      'progress' => 0,
                      'created' => 0,
                      'updated' => 0,
                      'errors' => 1,
                      'errorMessages' => [$e->getMessage()],
                  ], now()->addMinutes(10));

               throw $e;
              }

          $status = ($created ?? 0) > 0 || ($updated ?? 0) > 0 ? 'completed' : 'failed';
          $message = $status === 'completed'
              ? 'Import completed successfully! Created: '.$created.', Updated: '.$updated.', Errors: '.($errors ?? 0)
              : 'Import failed — no rows were created or updated.';

          // Update cache so polling fallback sees final state
          Cache::put('import.'.$this->importId, [
              'status' => $status,
              'progress' => $status === 'completed' ? 100 : 0,
              'created' => $created,
              'updated' => $updated,
              'errors' => $errors,
              'errorMessages' => $errorMessages,
          ], now()->addMinutes(10));

               // Broadcast final status (non-blocking - won't fail job)
             $this->broadcastEvent(new ImportProgress(
                 $this->userId,
                 $this->importId,
                  ($status === 'completed') ? (($errors ?? 0) > 0 ? 'completed_with_errors' : 'completed') : 'failed',
                 ($status === 'completed') ? 100 : 0,
                 $message,
               isset($created) ? [
                    'created' => $created,
                    'updated' => $updated,
                    'errors' => $errors,
                    'errorMessages' => array_slice($import->getErrors(), 0, 10),
                ] : ['errorMessages' => []],
             ));
        }

    /**
     * Broadcast an event, silently ignoring failures.
     */
   protected function broadcastEvent($event): void
       {
        try {
            broadcast($event);
          } catch (\Throwable $e) {
            Log::warning('Broadcast failed (import will continue)', [
                 'event' => get_class($event),
                 'error' => $e->getMessage(),
             ]);
          }
       }
}
