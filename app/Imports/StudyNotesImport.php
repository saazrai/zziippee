<?php

namespace App\Imports;

use App\Models\Course;
use App\Models\StudyNote;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudyNotesImport implements ToModel, WithHeadingRow
{
    public int $createdCount = 0;

    public int $updatedCount = 0;

    public function model(array $row): ?StudyNote
    {
        $course = Course::where('code', $row['course_code'])->first();
        $domain = $course ? $course->domains()->where('name', $row['domain'])->first() : null;
        $lesson = $domain ? $domain->lessons()->where('lessons.code', $row['lesson_code'])->first() : null;

        if ($lesson) {
            $studyNote = StudyNote::updateOrCreate(
                [
                    'title' => $row['title'],
                    'lesson_id' => $lesson->id,
                ],
                [
                    'content' => $row['content'],
                    'sort_order' => $row['sort_order'],
                ]
            );

            if ($studyNote->wasRecentlyCreated) {
                $this->createdCount++;
            } else {
                $this->updatedCount++;
            }
        }

        return null;
    }
}
