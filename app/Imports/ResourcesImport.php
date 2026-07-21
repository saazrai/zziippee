<?php

namespace App\Imports;

use App\Models\Course;
use App\Models\Resource;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ResourcesImport implements ToModel, WithHeadingRow
{
    public int $createdCount = 0;

    public int $updatedCount = 0;

    public function model(array $row): ?Resource
    {
        $course = Course::where('code', $row['course_code'])->first();

        if ($course) {
            $resource = Resource::updateOrCreate(
                [
                    'name' => $row['name'],
                    'course_id' => $course->id,
                ],
                [
                    'path' => $row['path'],
                    'type' => $row['type'],
                    'size' => $row['size'],
                ]
            );

            if ($resource->wasRecentlyCreated) {
                $this->createdCount++;
            } else {
                $this->updatedCount++;
            }
        }

        return null;
    }
}
