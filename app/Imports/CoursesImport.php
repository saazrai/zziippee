<?php

namespace App\Imports;

use App\Models\Course;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CoursesImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Skip empty rows
        if (empty($row['name']) || empty($row['code'])) {
            return null;
        }

        // Check if course already exists
        $existingCourse = Course::where('code', $row['code'])->first();

        // Generate a unique slug
        $baseSlug = Str::slug($row['code']);
        $slug = $baseSlug;

        // If updating existing course, keep its slug unless it conflicts
        if ($existingCourse) {
            $slug = $existingCourse->slug;
        } else {
            // For new courses, ensure slug is unique
            $counter = 1;
            while (Course::where('slug', $slug)->where('code', '!=', $row['code'])->exists()) {
                $slug = $baseSlug.'-'.$counter;
                $counter++;
            }
        }

        return Course::updateOrCreate(
            ['code' => $row['code']], // Use code as unique identifier
            [
                'name' => $row['name'],
                'vendor_id' => $row['vendor_id'] ?? null,
                'level_id' => $row['level_id'] ?? null,
                'slug' => $slug,
                'short_description' => $row['short_description'] ?? '',
                'description' => $row['description'] ?? '',
                'logo' => $row['logo'] ?? null,
                'is_active' => true,
            ]
        );
    }
}
