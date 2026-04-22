<?php

namespace App\Imports;

use App\Models\Lesson;
use App\Models\Topic;
use App\Traits\SanitizesImportData;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

/**
 * TopicsImport - Imports topics from Excel/CSV files
 * 
 * Expected columns in the Excel file:
 * - name (required): The name of the topic
 * - code (required): The unique code for the topic
 * - lesson (required): The lesson code this topic belongs to
 * - description (optional): Description of the topic
 * - instructional_guidance (optional): Detailed instructions for AI content generation
 * - sort_order (optional): Sort order for the topic (defaults to 0)
 * - number (optional): Alternative to sort_order, will be used if sort_order is not provided
 */
class TopicsImport implements ToModel, WithHeadingRow
{
    use SanitizesImportData;
    public function model(array $row)
    {
        // Debug log the row structure
        Log::info('TopicsImport row structure', [
            'keys' => array_keys($row),
            'row' => $row,
        ]);

        // Sanitize the entire row to remove SQL-like content
        $row = $this->sanitizeRow($row, 'TopicsImport');

        // Skip empty rows - check if required keys exist first
        if (empty($row['name'] ?? null) || empty($row['lesson'] ?? null) || empty($row['code'] ?? null)) {
            Log::warning('TopicsImport: Skipping row - missing required fields', [
                'name' => $row['name'] ?? 'missing',
                'lesson' => $row['lesson'] ?? 'missing',
                'code' => $row['code'] ?? 'missing',
                'available_keys' => array_keys($row),
            ]);

            return null;
        }

        // Match the lesson by code using parameter binding
        $lessonCode = trim($row['lesson']);
        $lesson = Lesson::whereRaw('LOWER(code) = LOWER(?)', [$lessonCode])->first();

        if (! $lesson) {
            Log::warning('TopicsImport: Lesson not found', [
                'lesson_code' => $lessonCode,
                'topic_name' => $row['name'],
                'topic_code' => $row['code'],
            ]);

            return null;
        }

        try {
            // Use name as unique identifier since the database has unique constraint on name
            $topic = Topic::updateOrCreate(
                [
                    'name' => $row['name'], // Use name as unique identifier to match DB constraint
                ],
                [
                    'code' => $row['code'],
                    'slug' => Str::slug($row['code'] ?? $row['name']),
                    'description' => $row['description'] ?? null,
                    'instructional_guidance' => $row['instructional_guidance'] ?? null,
                    'sort_order' => $row['sort_order'] ?? $row['number'] ?? 0,
                ]
            );

            // Link the topic to the lesson using the pivot relationship
            $lesson->topics()->syncWithoutDetaching([
                $topic->id => ['sort_order' => $row['number'] ?? null]
            ]);

            Log::info('TopicsImport: Successfully created/updated topic', [
                'topic_name' => $row['name'],
                'topic_code' => $row['code'],
                'topic_sort_order' => $row['sort_order'] ?? $row['number'] ?? 0,
                'has_instructional_guidance' => !empty($row['instructional_guidance']),
                'lesson_code' => $lessonCode,
                'lesson_id' => $lesson->id,
                'topic_id' => $topic->id,
            ]);

            return $topic;
        } catch (\Exception $e) {
            Log::error('TopicsImport: Failed to create/update topic', [
                'error' => $e->getMessage(),
                'topic_name' => $row['name'],
                'topic_code' => $row['code'],
                'lesson_code' => $lessonCode,
            ]);

            return null;
        }
    }
}
