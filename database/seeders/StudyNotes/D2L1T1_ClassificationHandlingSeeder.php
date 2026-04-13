<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class D2L1T1_ClassificationHandlingSeeder extends Seeder
{
    /**
     * Domain 2, Lesson 1: Information and Asset Classification
     *
     * Run the database seeds for Domain 2 Lesson 1
     * Using content from adaptive-study-notes-information-asset-classification.json
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 2, Lesson 1: Information and Asset Classification...');

        // Load adaptive content
        $assetClassification = $this->loadAdaptiveContent('information-asset-classification');

        // Topics for Lesson 1
        $topics = [
            [
                'id' => 19,
                'lesson_id' => 7, // Assuming Domain 2 starts with lesson 7
                'name' => $assetClassification['studyNote']['title'] ?? 'Information and Asset Classification',
                'description' => $assetClassification['studyNote']['description'] ?? 'Understanding how to classify information and assets based on value and sensitivity',
                'order' => 1,
                'duration_minutes' => $assetClassification['studyNote']['estimatedTime']['intermediate'] ?? 60,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Study Notes for Topics
        $studyNotes = [
            [
                'id' => 19000,
                'studynoteable_type' => 'App\\Models\\Topic',
                'studynoteable_id' => 19,
                'title' => $assetClassification['studyNote']['title'] ?? 'Information and Asset Classification',
                'content' => $assetClassification['studyNote']['description'] ?? 'Study note for information and asset classification',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Process adaptive content
        $blocks = [];
        if (! empty($assetClassification['blocks'])) {
            foreach ($assetClassification['blocks'] as $index => $block) {
                $blocks[] = [
                    'id' => 1900 + $index + 1,
                    'studynoteable_type' => 'App\\Models\\Topic',
                    'studynoteable_id' => 19,
                    'title' => $block['title'],
                    'content' => json_encode($block['content'] ?? []),
                    'type' => $block['type'] ?? 'text',
                    'sort_order' => $block['sort_order'] ?? (($index + 1) * 100),
                    'metadata' => json_encode([
                        'difficulty_levels' => $block['difficulty_level'] ?? 'intermediate',
                        'is_checkpoint' => $block['is_checkpoint'] ?? false,
                    ]),
                    'difficulty_levels' => json_encode($block['difficulty_levels'] ?? ['intermediate']),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // Insert data
        try {
            DB::table('topics')->insertOrIgnore($topics);
            DB::table('study_notes')->insertOrIgnore($studyNotes);
            if (! empty($blocks)) {
                DB::table('blocks')->insertOrIgnore($blocks);
            }
            $this->command->info('✓ D2L1: Information and Asset Classification seeded successfully');
        } catch (\Exception $e) {
            $this->command->error('✗ Failed to seed D2L1: '.$e->getMessage());
        }
    }

    /**
     * Load adaptive study notes content from JSON file
     */
    private function loadAdaptiveContent(string $filename): array
    {
        $filePath = resource_path("js/data/adaptive-study-notes-{$filename}.json");

        if (! File::exists($filePath)) {
            $this->command->warn("File not found: {$filename}");

            return ['studyNote' => [], 'blocks' => []];
        }

        $jsonContent = File::get($filePath);
        $data = json_decode($jsonContent, true);

        if (! $data || ! isset($data['studyNote'])) {
            $this->command->warn("Invalid JSON structure in: {$filename}");

            return ['studyNote' => [], 'blocks' => []];
        }

        return $data;
    }
}
