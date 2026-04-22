<?php

namespace App\Imports;

use App\Models\DiagnosticDomain;
use App\Models\DiagnosticItem;
use App\Models\DiagnosticTopic;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DiagnosticsImport implements ToCollection, WithHeadingRow
{
    public $createdCount = 0;

    public $updatedCount = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Check if essential columns are present and not empty
            if (empty($row['content']) || empty($row['options']) || empty($row['correct_options'])) {
                Log::warning('Skipping row due to missing essential data.', ['row' => $row->toArray()]);

                continue;
            }

            // Handle domain and topic
            $domain = null;
            $topic = null;

            if (! empty($row['domain'])) {
                $domain = DiagnosticDomain::firstOrCreate(
                    ['name' => trim($row['domain'])],
                    ['description' => '']
                );
            }

            if (! empty($row['topic'])) {
                $topic = DiagnosticTopic::firstOrCreate(
                    [
                        'name' => trim($row['topic']),
                        'domain_id' => $domain ? $domain->id : null,
                    ],
                    ['description' => '']
                );
            }

            // Handle options - split by newline as default
            $options_input = $row['options'];
            $options_array = [];

            if (is_string($options_input)) {
                // Split by newline, trim, and filter empty lines
                $options_array = array_values(array_filter(array_map('trim', preg_split('/[\r\n]+/', $options_input))));
                // Fallback for array-like strings if needed, but prioritize paragraph splitting
                // We can add specific logic here based on type_id if certain types use a different format
            } elseif (is_array($options_input)) {
                $options_array = $options_input; // Should not happen often from Excel
            } else {
                Log::warning('Options input is not a string or array, converting to string.', ['options_input' => $options_input]);
                $options_array = [(string) $options_input];
            }

            // Sanitize each option string
            $sanitized_options = array_map(function ($option) {
                if (is_string($option)) {
                    // Ensure valid UTF-8 and remove control characters
                    $option = mb_convert_encoding($option, 'UTF-8', 'UTF-8');
                    $option = preg_replace('/[[:cntrl:]]/u', '', $option); // Remove control characters

                    return $option; // Keep leading/trailing space if intentional after trim before split
                }

                return $option;
            }, $options_array);
            // After sanitization, trim again before saving to ensure no leading/trailing whitespace is saved
            $sanitized_options = array_map('trim', $sanitized_options);

            // Handle justifications - split by newline, sanitize each
            $justifications_input = $row['justifications_field'] ?? '';
            $justifications_array = [];

            if (is_string($justifications_input)) {
                // Split by newline, trim, and filter empty lines
                $justifications_array = array_values(array_filter(array_map('trim', preg_split('/[\r\n]+/', $justifications_input))));
            } elseif (is_array($justifications_input)) {
                $justifications_array = $justifications_input; // Should not happen often from Excel
            } else {
                Log::warning('Justifications input is not a string or array, converting to string.', ['justifications_input' => $justifications_input]);
                $justifications_array = [(string) $justifications_input];
            }

            // Sanitize each justification string
            $sanitized_justifications = array_map(function ($justification) {
                if (is_string($justification)) {
                    $justification = mb_convert_encoding($justification, 'UTF-8', 'UTF-8');
                    $justification = preg_replace('/[[:cntrl:]]/u', '', $justification); // Remove control characters

                    return $justification; // Keep leading/trailing space if intentional
                }

                return $justification;
            }, $justifications_array);
            // Trim again before saving
            $sanitized_justifications = array_map('trim', $sanitized_justifications);

            // Handle correct option - split by newline, can be single or multiple
            $correct_options_input = $row['correct_options'] ?? null;
            $correct_options_array = [];

            if (is_string($correct_options_input)) {
                // Split by newline, trim, and filter empty lines
                $correct_options_array = array_values(array_filter(array_map('trim', preg_split('/[\r\n]+/', $correct_options_input))));
                // Fallback for array-like strings or specific type handling could be added here
            } elseif (is_array($correct_options_input)) {
                $correct_options_array = $correct_options_input; // Should not happen often from Excel
            } else {
                Log::warning('Correct option input is not a string or array, converting to string.', ['correct_options_input' => $correct_options_input]);
                $correct_options_array = [(string) $correct_options_input];
            }

            // Sanitize each correct option string
            $sanitized_correct_options = array_map(function ($option) {
                if (is_string($option)) {
                    $option = mb_convert_encoding($option, 'UTF-8', 'UTF-8');
                    $option = preg_replace('/[[:cntrl:]]/u', '', $option); // Remove control characters

                    return $option; // Keep leading/trailing space if intentional
                }

                return $option;
            }, $correct_options_array);
            // Trim again before saving
            $sanitized_correct_options = array_map('trim', $sanitized_correct_options);

            // Create or update DiagnosticItem
            $item = DiagnosticItem::updateOrCreate(
                ['content' => trim($row['content'])], // Use trimmed question as unique key
                [
                    'topic_id' => $topic ? $topic->id : 1, // Default to topic_id 1 if not found
                    'type_id' => $row['type_id'] ?? 1, // Default type_id if missing
                    'dimension' => trim($row['dimension'] ?? 'Technical'), // Default dimension
                    'options' => $sanitized_options, // Assign the parsed and sanitized array
                    'correct_options' => $sanitized_correct_options, // Assign the parsed and sanitized array
                    'justification' => $sanitized_justifications, // Assign the parsed and sanitized array
                    'difficulty_id' => $row['difficulty_id'] ?? 1, // Default difficulty_id
                    'bloom_id' => $row['bloom_id'] ?? 1, // Default bloom_id
                    'irt_a' => $row['irt_a'] ?? 0, // Default IRT values
                    'irt_b' => $row['irt_b'] ?? 0,
                    'irt_c' => $row['irt_c'] ?? 0,
                    'status' => trim($row['status'] ?? 'published'), // Default status
                ]
            );

            if ($item->wasRecentlyCreated) {
                $this->createdCount++;
            } else {
                $this->updatedCount++;
            }

            // Commenting out lesson, topic, and course logic for now
            /*
            // Attach Question to Lesson
            if (!empty($row['course_code']) && !empty($row['lesson_code'])) {
                $lesson = Lesson::where('code', $row['lesson_code'])
                    ->whereHas('domain.course', function ($query) use ($row) {
                        $query->where('code', $row['course_code']);
                    })
                    ->first();

                if ($lesson) {
                    $lesson->questions()->syncWithoutDetaching([$item->id]);
                }
            }

            // Attach Topics if available
            if (!empty($row['topics'])) {
                $topicNames = array_map('trim', explode(',', $row['topics']));
                $topicIds = [];

                foreach ($topicNames as $topicName) {
                    if (!empty($topicName)) {
                        // This part might need adjustment based on how Topics relate to DiagnosticTopics
                        // Assuming a different Topic model for this commented out section
                        // $topic = Topic::firstOrCreate(['name' => $topicName]);
                        // $topicIds[] = $topic->id;
                    }
                }

                // Sync topics (detach old ones and attach new ones)
                // $item->topics()->sync($topicIds);
            }
            */
        }
        Log::info('Diagnostic items import finished.', ['created' => $this->createdCount, 'updated' => $this->updatedCount]);
    }
}
