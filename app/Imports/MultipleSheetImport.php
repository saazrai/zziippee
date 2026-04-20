<?php

namespace App\Imports;

use App\Traits\SanitizesImportData;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeImport;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Validators\Failure;

class MultipleSheetImport implements SkipsOnFailure, WithMultipleSheets, WithEvents
{
    use SkipsFailures;

    public $courseCount = 0;

    public $domainCount = 0;

    public $lessonCount = 0;

    public $topicCount = 0;

    public function sheets(): array
    {
        Log::info('MultipleSheetImport: Starting import process');

        return [
            'Courses' => new CoursesImportWithLogging($this),
            'Domains' => new DomainsImportWithLogging($this),
            'Lessons' => new LessonsImportWithLogging($this),
            'Topics' => new TopicsImportWithLogging($this),
        ];
    }

    public function registerEvents(): array
    {
        return [
            BeforeImport::class => function (BeforeImport $event) {
                Log::info('MultipleSheetImport: Beginning import transaction');
            },
            AfterImport::class => function (AfterImport $event) {
                Log::info('MultipleSheetImport: Import completed successfully', [
                    'courses' => $this->courseCount,
                    'domains' => $this->domainCount,
                    'lessons' => $this->lessonCount,
                    'topics' => $this->topicCount,
                ]);
            },
        ];
    }

    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            Log::error('Import failure', [
                'row' => $failure->row(),
                'attribute' => $failure->attribute(),
                'errors' => $failure->errors(),
                'values' => $failure->values(),
            ]);
        }
    }
}

class CoursesImportWithLogging extends CoursesImport implements SkipsOnFailure
{
    use SkipsFailures;

    private $parent;

    public function __construct($parent)
    {
        $this->parent = $parent;
    }

    public function model(array $row)
    {
        Log::info('CoursesImport: Processing row', ['row' => $row]);

        $result = parent::model($row);
        if ($result) {
            $this->parent->courseCount++;
            Log::info('CoursesImport: Created/Updated course', ['code' => $row['code'] ?? 'unknown']);
        }

        return $result;
    }

    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            Log::error('CoursesImport failure', [
                'row' => $failure->row(),
                'attribute' => $failure->attribute(),
                'errors' => $failure->errors(),
                'values' => $failure->values(),
            ]);
        }
    }
}

class DomainsImportWithLogging extends DomainsImport implements SkipsOnFailure
{
    use SkipsFailures;

    private $parent;

    public function __construct($parent)
    {
        $this->parent = $parent;
    }

    public function model(array $row)
    {
        Log::info('DomainsImport: Processing row', ['row' => $row, 'keys' => array_keys($row)]);

        // Check if the course exists before trying to create domain
        $courseIdentifier = $row['course_code'] ?? null;

        if (! $courseIdentifier) {
            Log::error('DomainsImport: Missing course_code column', [
                'available_keys' => array_keys($row),
                'row' => $row,
            ]);

            return null;
        }

        $course = \App\Models\Course::where('code', $courseIdentifier)->first()
                 ?? \App\Models\Course::where('name', $courseIdentifier)->first();

        if (! $course) {
            Log::warning('DomainsImport: Course not found', ['course' => $courseIdentifier, 'domain_name' => $row['name'] ?? 'unknown']);

            return null;
        }

        $result = parent::model($row);
        if ($result !== null) {
            $this->parent->domainCount++;
            Log::info('DomainsImport: Created/Updated domain', ['name' => $row['name'] ?? 'unknown', 'course' => $courseIdentifier]);
        }

        return $result;
    }

    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            Log::error('DomainsImport failure', [
                'row' => $failure->row(),
                'attribute' => $failure->attribute(),
                'errors' => $failure->errors(),
                'values' => $failure->values(),
            ]);
        }
    }
}

class LessonsImportWithLogging extends LessonsImport implements SkipsOnFailure
{
    use SkipsFailures;
    use SanitizesImportData;

    private $parent;

    public function __construct($parent)
    {
        $this->parent = $parent;
    }

    public function model(array $row)
    {
        // Sanitize the entire row to remove SQL-like content
        $cleanedRow = $this->sanitizeRow($row, 'LessonsImportWithLogging');
        
        Log::info('LessonsImport: Processing row', [
            'raw_row' => $row, 
            'cleaned_row' => $cleanedRow,
            'keys' => array_keys($row)
        ]);

        // Check if required keys exist
        if (! isset($cleanedRow['domain']) || empty($cleanedRow['domain'])) {
            Log::error('LessonsImport: Missing domain column', [
                'available_keys' => array_keys($cleanedRow),
                'row' => $cleanedRow,
                'lesson_name' => $cleanedRow['name'] ?? 'unknown',
                'lesson_code' => $cleanedRow['code'] ?? 'unknown',
                'message' => 'Please add a "domain" column to your Lessons sheet',
            ]);

            return null;
        }

        // Check if the domain exists before trying to create lesson
        $domainName = trim($cleanedRow['domain']);
        
        try {
            $domain = \App\Models\Domain::where('name', $domainName)->first();

            if (! $domain) {
                Log::warning('LessonsImport: Domain not found', [
                    'domain' => $domainName,
                    'lesson_name' => $cleanedRow['name'] ?? 'unknown',
                    'lesson_code' => $cleanedRow['code'] ?? 'unknown',
                ]);

                return null;
            }

            // Pass the cleaned row to parent
            $result = parent::model($cleanedRow);
            if ($result !== null) {
                $this->parent->lessonCount++;
                Log::info('LessonsImport: Created/Updated lesson', [
                    'code' => $cleanedRow['code'] ?? 'unknown',
                    'domain' => $domainName,
                ]);
            }

            return $result;
        } catch (\Exception $e) {
            Log::error('LessonsImport: Database error', [
                'error' => $e->getMessage(),
                'domain' => $domainName,
                'lesson_code' => $cleanedRow['code'] ?? 'unknown',
                'sql_state' => $e->getCode(),
            ]);
            
            // Don't re-throw, return null to skip this row
            return null;
        }
    }

    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            Log::error('LessonsImport failure', [
                'row' => $failure->row(),
                'attribute' => $failure->attribute(),
                'errors' => $failure->errors(),
                'values' => $failure->values(),
            ]);
        }
    }
}

class TopicsImportWithLogging extends TopicsImport implements SkipsOnFailure
{
    use SkipsFailures;
    use SanitizesImportData;

    private $parent;

    public function __construct($parent)
    {
        $this->parent = $parent;
    }

    public function model(array $row)
    {
        // Sanitize the entire row to remove SQL-like content
        $row = $this->sanitizeRow($row, 'TopicsImportWithLogging');
        
        Log::info('TopicsImport: Processing row', ['row' => $row, 'keys' => array_keys($row)]);

        // Check if required keys exist
        if (! isset($row['lesson']) || empty($row['lesson'])) {
            Log::error('TopicsImport: Missing lesson column', [
                'available_keys' => array_keys($row),
                'row' => $row,
                'topic_name' => $row['name'] ?? 'unknown',
                'topic_code' => $row['code'] ?? 'unknown',
                'message' => 'Lesson column is required to link topics to lessons',
            ]);

            return null;
        }

        // Check if the lesson exists before trying to create topic
        $lessonCode = trim($row['lesson']);
        $lesson = \App\Models\Lesson::whereRaw('LOWER(code) = LOWER(?)', [$lessonCode])->first();

        if (! $lesson) {
            Log::warning('TopicsImport: Lesson not found', [
                'lesson' => $lessonCode,
                'topic_name' => $row['name'] ?? 'unknown',
                'topic_code' => $row['code'] ?? 'unknown',
            ]);

            return null;
        }

        $result = parent::model($row);
        if ($result !== null) {
            $this->parent->topicCount++;
            Log::info('TopicsImport: Created/Updated topic', [
                'code' => $row['code'] ?? 'unknown',
                'lesson' => $lessonCode,
                'topic_name' => $row['name'] ?? 'unknown',
            ]);
        }

        return $result;
    }

    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            Log::error('TopicsImport failure', [
                'row' => $failure->row(),
                'attribute' => $failure->attribute(),
                'errors' => $failure->errors(),
                'values' => $failure->values(),
            ]);
        }
    }
}
