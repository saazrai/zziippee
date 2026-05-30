<?php

namespace App\Imports;

use App\Models\Concept;
use App\Models\Topic;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;

class ConceptsImport implements ToModel, WithChunkReading, WithHeadingRow, WithBatchInserts
{
    public $createdCount = 0;
    public $updatedCount = 0;
    public $errorCount = 0;
    public $processedRows = 0;

    protected $progressCallback = null;

    public function __construct(?callable $progressCallback = null)
    {
         $this->progressCallback = $progressCallback;
    }

    public function chunkSize(): int
    {
         return 100;
    }

    public function batchSize(): int
    {
         return 100;
    }

    public function model(array $row): ?array
    {
         $this->processedRows++;

         $name = trim($row['name'] ?? '');
         if (! $name) {
              $this->errorCount++;
              ($this->progressCallback)([
                   'errors' => [['row_number' => $this->processedRows, 'message' => 'Row '.$this->processedRows.': name is required.']],
                   'processed_rows' => $this->processedRows,
                   'created_count' => $this->createdCount,
                   'updated_count' => $this->updatedCount,
                   'error_count' => $this->errorCount,
                   'message' => 'Processing import rows.',
              ]);
              return null;
         }

         $topic = null;
         if (! empty($row['topic_code'])) {
              $topic = Topic::where('code', trim($row['topic_code']))->first();
         } elseif (! empty($row['topic'])) {
              $topic = Topic::where('name', trim($row['topic']))->first();
         }

         if (! $topic) {
              $this->errorCount++;
              ($this->progressCallback)([
                   'errors' => [['row_number' => $this->processedRows, 'message' => 'Row '.$this->processedRows.': Topic "'.($row['topic_code'] ?? $row['topic'] ?? '').'" not found.']],
                   'processed_rows' => $this->processedRows,
                   'created_count' => $this->createdCount,
                   'updated_count' => $this->updatedCount,
                   'error_count' => $this->errorCount,
                   'message' => 'Processing import rows.',
              ]);
              return null;
         }

         $data = [
              'topic_id' => $topic->id,
              'name' => $name,
              'canonical_concept' => trim($row['canonical_concept'] ?? ''),
              'is_active' => ! empty($row['is_active']) && filter_var($row['is_active'], FILTER_VALIDATE_BOOLEAN),
         ];

         if (! empty($row['code'])) {
              $data['code'] = trim($row['code']);
         }

         $concept = Concept::updateOrCreate(
              ['topic_id' => $topic->id, 'name' => $name],
              $data
         );

         if ($concept->wasRecentlyCreated) {
              $this->createdCount++;
         } else {
              $this->updatedCount++;
         }

         ($this->progressCallback)([
              'processed_rows' => $this->processedRows,
              'created_count' => $this->createdCount,
              'updated_count' => $this->updatedCount,
              'error_count' => $this->errorCount,
              'message' => 'Processing import rows.',
         ]);

         return null;
    }

    public function finalMessage(): string
    {
         $msg = $this->createdCount.' created, '.$this->updatedCount.' updated';
         if ($this->errorCount > 0) {
              $msg .= ', '.$this->errorCount.' errors';
         }

         return $msg;
    }
}
