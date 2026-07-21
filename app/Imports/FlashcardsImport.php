<?php

namespace App\Imports;

use App\Models\Course;
use App\Models\Flashcard;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class FlashcardsImport implements ToModel, WithHeadingRow
{
    public int $createdCount = 0;

    public int $updatedCount = 0;

    public function model(array $row): ?Flashcard
    {
        $course = Course::where('code', $row['course_code'])->first();
        $domain = $course ? $course->domains()->where('name', $row['domain'])->first() : null;
        $lesson = $domain ? $domain->lessons()->where('lessons.code', $row['lesson_code'])->first() : null;

        if ($lesson) {
            $flashcard = Flashcard::updateOrCreate(
                [
                    'question' => $row['question'],
                    'lesson_id' => $lesson->id,
                ],
                [
                    'answer' => $row['answer'],
                ]
            );

            if ($flashcard->wasRecentlyCreated) {
                $this->createdCount++;
            } else {
                $this->updatedCount++;
            }
        }

        return null;
    }
}
