<?php

namespace App\Imports;

use App\Models\Course;
use App\Models\Domain;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DomainsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Debug log the row structure
        Log::info('DomainsImport row structure', [
            'keys' => array_keys($row),
            'row' => $row,
        ]);

        // Skip empty rows - use course_code to match Excel structure
        if (empty($row['name'] ?? null) || empty($row['course_code'] ?? null)) {
            Log::warning('DomainsImport: Skipping row - missing required fields', [
                'name' => $row['name'] ?? 'missing',
                'course_code' => $row['course_code'] ?? 'missing',
                'available_keys' => array_keys($row),
            ]);

            return null;
        }

        // Try to find course by code first, then by name
        $courseIdentifier = $row['course_code'];
        $course = Course::where('code', $courseIdentifier)->first()
                 ?? Course::where('name', $courseIdentifier)->first();

        if ($course) {
            // Create or update domain with direct course relationship
            $domain = Domain::updateOrCreate(
                [
                    'name' => $row['name'],
                    'course_id' => $course->id,
                ],
                [
                    'number' => $row['number'] ?? 1,
                    'slug' => Str::slug($row['name']),
                    'description' => $row['description'] ?? null,
                    'weight' => $row['weight'] ?? null,
                ]
            );

            Log::info('DomainsImport: Successfully created/updated domain', [
                'domain_name' => $row['name'],
                'course_code' => $courseIdentifier,
                'course_id' => $course->id,
            ]);

            return $domain;
        } else {
            Log::warning('DomainsImport: Course not found', [
                'course_identifier' => $courseIdentifier,
                'domain_name' => $row['name'],
            ]);
        }

        return null;
    }
}
