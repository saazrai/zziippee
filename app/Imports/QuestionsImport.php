<?php

namespace App\Imports;

use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuestionType;
use App\Models\Topic;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class QuestionsImport implements ToCollection, WithChunkReading, WithHeadingRow
{
    public $createdCount = 0;

    public $updatedCount = 0;

    public $errorCount = 0;

    public $errors = [];

    // Cache type code → id lookups to avoid repeated DB queries
    private array $typeCodeCache = [];

    public function collection(Collection $rows)
    {
        Log::info('QuestionsImport started', [
            'total_rows' => $rows->count(),
            'first_row_keys' => $rows->isNotEmpty() ? array_keys($rows->first()->toArray()) : [],
        ]);

        if ($rows->isEmpty()) {
            $this->addError(0, 'No data rows found in the file');

            return;
        }

        // Define the columns we actually need
        $requiredColumns = [
            'content', 'type_id', 'difficulty_id', 'bloom_id',
            'options', 'correct_options', 'justifications',
            'settings', 'topics', 'lesson_code', 'course_code', 'domain_code', 'is_free',
        ];

        foreach ($rows as $rowIndex => $row) {
            try {
                // Normalise XLS columns to internal field names before anything else
                $row = $this->normaliseRow($row);

                // Filter row to only include columns we care about
                $rowData = [];
                foreach ($requiredColumns as $column) {
                    $rowData[$column] = $row[$column] ?? null;
                }

                // Skip empty rows
                if (empty($rowData['content']) && empty($rowData['options'])) {
                    Log::info("Skipping empty row {$rowIndex}");

                    continue;
                }

                // Validate required fields
                if (empty($rowData['content'])) {
                    $this->addError($rowIndex, 'Content is required');

                    continue;
                }

                if (empty($rowData['type_id'])) {
                    $this->addError($rowIndex, 'Type ID is required');

                    continue;
                }

                if (empty($rowData['difficulty_id'])) {
                    $this->addError($rowIndex, 'Difficulty ID is required');

                    continue;
                }

                $typeId = trim($rowData['type_id']);
                $content = trim($rowData['content']);
                $difficultyId = trim($rowData['difficulty_id']);
                $bloomId = ! empty($rowData['bloom_id']) ? trim($rowData['bloom_id']) : null;

                // Decode JSON array strings from XLS cells
                $options = self::_decodeField($rowData['options']);
                if (empty($options)) {
                    $this->addError($rowIndex, 'Options are empty');

                    continue;
                }

                $correct_options = self::_decodeField($rowData['correct_options'] ?? '');
                if (empty($correct_options)) {
                    $this->addError($rowIndex, 'Correct options are empty');

                    continue;
                }

                // Justifications may be JSON array or empty
                $justifications = ! empty($rowData['justifications']) ? self::_decodeField($rowData['justifications']) : [];

                // Handle settings
                $settings = [];
                if (! empty($rowData['settings'])) {
                    if (is_string($rowData['settings'])) {
                        $settings = json_decode($rowData['settings'], true);
                        if (json_last_error() !== JSON_ERROR_NONE) {
                            Log::warning("Invalid JSON in settings for row {$rowIndex}: ".json_last_error_msg());
                            $settings = [];
                        }
                    } elseif (is_array($rowData['settings'])) {
                        $settings = $rowData['settings'];
                    }
                }

                $questionData = [
                    'type_id' => $typeId,
                    'options' => $options,
                    'correct_options' => $correct_options,
                    'justifications' => $justifications,
                    'difficulty_id' => $difficultyId,
                    'settings' => $settings,
                ];

                if ($bloomId) {
                    $questionData['bloom_id'] = $bloomId;
                }

                // is_free → status mapping
                if (! empty($rowData['is_free'])) {
                    $questionData['status'] = filter_var($rowData['is_free'], FILTER_VALIDATE_BOOLEAN) ? 'published' : 'draft';
                }

                $question = Question::updateOrCreate(
                    ['content' => $content],
                    $questionData
                );

                if ($question->wasRecentlyCreated) {
                    $this->createdCount++;
                } else {
                    $this->updatedCount++;
                }

                // Attach Question to Topics via topic codes
                if (! empty($rowData['topics'])) {
                    $topicCodes = array_map('trim', explode(',', $rowData['topics']));
                    $topicIds = [];
                    foreach ($topicCodes as $topicCode) {
                        if (! empty($topicCode)) {
                            $topic = Topic::where('code', $topicCode)->first();
                            if ($topic) {
                                $topicIds[] = $topic->id;
                            } else {
                                $this->addError($rowIndex, "Topic with code '{$topicCode}' not found");
                            }
                        }
                    }
                    if (! empty($topicIds)) {
                        $question->topics()->syncWithoutDetaching($topicIds);
                    }
                }

                // Handle lesson association via course_code + lesson_code
                if (! empty($rowData['course_code']) && ! empty($rowData['lesson_code'])) {
                    $courseCode = trim($rowData['course_code']);
                    $lessonCode = trim($rowData['lesson_code']);
                    $lesson = Lesson::where('code', $lessonCode)
                        ->whereHas('domain.course', fn ($q) => $q->where('code', $courseCode))
                        ->first();
                    if ($lesson) {
                        $lessonTopics = $lesson->topics()->pluck('topics.id')->toArray();
                        if (! empty($lessonTopics)) {
                            $question->topics()->syncWithoutDetaching($lessonTopics);
                        }
                    } else {
                        $this->addError($rowIndex, "Lesson '{$lessonCode}' in course '{$courseCode}' not found");
                    }
                } elseif (! empty($rowData['lesson_code'])) {
                    $lessonCode = trim($rowData['lesson_code']);
                    $lesson = Lesson::where('code', $lessonCode)->first();
                    if ($lesson) {
                        $lessonTopics = $lesson->topics()->pluck('topics.id')->toArray();
                        if (! empty($lessonTopics)) {
                            $question->topics()->syncWithoutDetaching($lessonTopics);
                        }
                    } else {
                        $this->addError($rowIndex, "Lesson with code '{$lessonCode}' not found");
                    }
                }

            } catch (\Exception $e) {
                $this->addError($rowIndex, 'Error processing row: '.$e->getMessage());
                Log::error("QuestionsImport error on row {$rowIndex}: ".$e->getMessage(), [
                    'exception' => $e,
                ]);
            }
        }

        Log::info('QuestionsImport completed', [
            'created' => $this->createdCount,
            'updated' => $this->updatedCount,
            'errors' => $this->errorCount,
        ]);
    }

    /**
     * Decode an XLS cell value: JSON array string → PHP array, fallback to newline-split.
     */
    private static function _decodeField(mixed $value): array
    {
        if (empty($value)) {
            return [];
        }

        $trimmed = trim((string) $value);

        // Try decoding JSON first (handles XLS cells like `["A","B","C"]`)
        $decoded = json_decode($trimmed, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return array_values(array_filter($decoded, fn ($v) => ! empty(trim((string) $v))));
        }

        // Try parsing Python-style single-quoted lists like `['A','B','C']`
        if (str_starts_with($trimmed, '[') && str_ends_with($trimmed, ']')) {
            $inner = substr($trimmed, 1, -1);
            preg_match_all("/['\"](.+?)['\"]/", $inner, $matches);
            if (!empty($matches[1])) {
                return array_values(array_filter($matches[1], fn ($v) => ! empty(trim($v))));
            }
        }

        // Fallback: split by newlines (plain text XLS cells)
        return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $trimmed))));
    }

    /**
     * Translate XLS column aliases to the internal field names the importer expects.
     *
     * XLS exports often use human-friendly names (type_code, correct_answer, difficulty)
     * while the importer works with FK-style names (type_id, correct_options, difficulty_id).
     */
    private function normaliseRow(mixed $row): mixed
    {
        // type_code (e.g. "MCQ") → type_id (integer FK)
        if (empty($row['type_id']) && ! empty($row['type_code'])) {
            $code = strtoupper(trim((string) $row['type_code']));
            if (! isset($this->typeCodeCache[$code])) {
                $qt = QuestionType::where('code', $code)->first();
                $this->typeCodeCache[$code] = $qt?->id;
            }
            $row['type_id'] = $this->typeCodeCache[$code];
        }

        // difficulty (integer) → difficulty_id
        if (empty($row['difficulty_id']) && isset($row['difficulty'])) {
            $row['difficulty_id'] = $row['difficulty'];
        }

        // correct_answer → correct_options
        if (empty($row['correct_options']) && ! empty($row['correct_answer'])) {
            $row['correct_options'] = $row['correct_answer'];
        }

        // explanation → justifications
        if (empty($row['justifications']) && ! empty($row['explanation'])) {
            $row['justifications'] = $row['explanation'];
        }

        return $row;
    }

    private function addError($rowIndex, $message)
    {
        $this->errorCount++;
        $this->errors[] = 'Row '.($rowIndex + 2).': '.$message;
        Log::warning('Import error on row '.($rowIndex + 2).': '.$message);
    }

    public function getErrors()
    {
        return $this->errors;
    }

    public function chunkSize(): int
    {
        return 100;
    }
}
