<?php

namespace App\Services\Inventory;

use App\Enums\WorksheetType;
use App\Jobs\ImportCurriculumJob;
use App\Jobs\ImportQuestionsJob;
use App\Models\CurriculumImportRun;
use App\Models\QuestionImportRun;
use App\Models\User;
use App\Models\Worksheet;
use App\Services\GoogleSheetsService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class WorksheetImportService
{
    public function __construct(
        protected GoogleSheetsService $googleSheets
    ) {}

    public function import(Worksheet $worksheet, User $user): string
    {
        $worksheet->loadMissing('course.catalogCourse');

        $course = $worksheet->course;
        if (! $course || ! $course->catalog_course_id || ! $course->catalogCourse) {
            throw new InvalidArgumentException('Inventory course is not linked to a catalog course.');
        }

        $catalogCourse = $course->catalogCourse;
        $importId = (string) Str::uuid();

        if ($worksheet->type === WorksheetType::Ontology) {
            $storedPath = 'google-sheets:'.$course->spreadsheet_id.':'.$worksheet->title;

            CurriculumImportRun::create([
                'id' => $importId,
                'user_id' => $user->id,
                'course_id' => $catalogCourse->id,
                'delete_missing' => false,
                'status' => 'queued',
                'progress' => 0,
                'total_rows' => $worksheet->row_count ?: 100,
                'original_filename' => $worksheet->title.' (Google Sheets)',
                'stored_path' => $storedPath,
                'file_extension' => 'xlsx',
                'message' => 'Import queued from Google Sheets.',
            ]);

            ImportCurriculumJob::dispatch($importId);

            return $importId;
        }

        if ($worksheet->type === WorksheetType::Question) {
            $rows = $this->googleSheets->readTab($course->spreadsheet_id, $worksheet->title);
            if (empty($rows) || count($rows) <= 1) {
                throw new InvalidArgumentException("Worksheet '{$worksheet->title}' has no data rows to import.");
            }

            $totalRows = count($rows) - 1;

            $storedPath = 'imports/'.$importId.'.xlsx';
            Storage::makeDirectory('imports');

            $spreadsheet = new Spreadsheet;
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('questions');
            $sheet->fromArray($rows, null, 'A1');

            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save(Storage::path($storedPath));
            $spreadsheet->disconnectWorksheets();

            QuestionImportRun::create([
                'id' => $importId,
                'user_id' => $user->id,
                'course_id' => $catalogCourse->id,
                'status' => 'queued',
                'progress' => 0,
                'total_rows' => $totalRows,
                'original_filename' => $worksheet->title,
                'stored_path' => $storedPath,
                'file_extension' => 'xlsx',
                'message' => 'Import queued for processing.',
            ]);

            ImportQuestionsJob::dispatch($importId);

            return $importId;
        }

        throw new InvalidArgumentException('Unsupported worksheet type for import.');
    }
}
