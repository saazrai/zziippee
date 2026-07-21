<?php

namespace App\Imports;

use App\Models\Course;
use App\Models\Video;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class VideosImport implements ToModel, WithHeadingRow
{
    public int $createdCount = 0;

    public int $updatedCount = 0;

    public function model(array $row): ?Video
    {
        $course = Course::where('code', $row['course_code'])->first();
        $domain = $course ? $course->domains()->where('name', $row['domain'])->first() : null;
        $lesson = $domain ? $domain->lessons()->where('lessons.code', $row['lesson_code'])->first() : null;

        if ($lesson) {
            $video = Video::updateOrCreate(
                [
                    'title' => $row['title'],
                    'lesson_id' => $lesson->id,
                ],
                [
                    'path' => $row['path'],
                    'sort_order' => $row['sort_order'],
                    'duration' => $row['duration'],
                ]
            );

            if ($video->wasRecentlyCreated) {
                $this->createdCount++;
            } else {
                $this->updatedCount++;
            }
        }

        return null;
    }
}
