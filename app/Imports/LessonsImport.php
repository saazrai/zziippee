<?php

namespace App\Imports;

use App\Models\Domain;
use App\Models\Lesson;
use App\Traits\SanitizesImportData;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class LessonsImport implements ToModel, WithHeadingRow
{
    use SanitizesImportData;
    public function model(array $row)
    {
        // Debug log the row structure
        Log::info('LessonsImport row structure', [
            'keys' => array_keys($row),
            'row' => $row,
        ]);

        // Sanitize the entire row to remove SQL-like content
        $row = $this->sanitizeRow($row, 'LessonsImport');

        // Skip empty rows - check if required keys exist first
        if (empty($row['name'] ?? null) || empty($row['code'] ?? null)) {
            Log::warning('LessonsImport: Skipping row - missing required fields', [
                'name' => $row['name'] ?? 'missing',
                'code' => $row['code'] ?? 'missing',
                'available_keys' => array_keys($row),
            ]);

            return null;
        }

        // Check if domain column exists
        if (! isset($row['domain']) || empty($row['domain'])) {
            Log::warning('LessonsImport: Missing domain column - cannot link lesson to domain', [
                'lesson_name' => $row['name'],
                'lesson_code' => $row['code'],
                'available_keys' => array_keys($row),
                'message' => 'Please add a "domain" column to your Lessons sheet with the domain name',
            ]);

            return null;
        }

        $domainName = trim($row['domain']);
        $lessonCode = trim($row['code']);
        $lessonName = trim($row['name']);

        // Log the exact values being used for queries
        Log::info('LessonsImport: Processing lesson', [
            'lesson_code' => $lessonCode,
            'lesson_name' => $lessonName,
            'domain_name' => $domainName,
            'code_length' => strlen($lessonCode),
            'domain_length' => strlen($domainName),
        ]);

        try {
            // Use whereRaw with parameter binding to avoid SQL injection
            $domain = Domain::whereRaw('LOWER(name) = LOWER(?)', [$domainName])->first();

            if ($domain) {
                // Check if lesson already exists with parameter binding
                $existingLesson = Lesson::whereRaw('LOWER(code) = LOWER(?)', [$lessonCode])
                    ->where('domain_id', $domain->id)
                    ->first();

                if ($existingLesson) {
                    // Update existing lesson
                    $existingLesson->update([
                        'name' => $lessonName,
                        'number' => $row['number'] ?? 1,
                        'slug' => Str::slug($lessonCode),
                    ]);
                    $lesson = $existingLesson;
                } else {
                    // Create new lesson
                    $lesson = Lesson::create([
                        'code' => $lessonCode,
                        'domain_id' => $domain->id,
                        'name' => $lessonName,
                        'number' => $row['number'] ?? 1,
                        'slug' => Str::slug($lessonCode),
                    ]);
                }

                Log::info('LessonsImport: Successfully created/updated lesson', [
                    'lesson_name' => $lessonName,
                    'lesson_code' => $lessonCode,
                    'domain_name' => $domainName,
                    'domain_id' => $domain->id,
                ]);

                return $lesson;
            } else {
                Log::warning('LessonsImport: Domain not found', [
                    'domain_name' => $domainName,
                    'lesson_name' => $lessonName,
                    'lesson_code' => $lessonCode,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('LessonsImport: Error processing lesson', [
                'lesson_code' => $lessonCode,
                'lesson_name' => $lessonName,
                'domain_name' => $domainName,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            throw $e; // Re-throw to ensure proper error handling
        }

        return null;
    }
}
