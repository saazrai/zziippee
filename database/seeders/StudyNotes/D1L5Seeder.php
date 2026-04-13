<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class D1L5Seeder extends Seeder
{
    /**
     * Domain 1, Lesson 5: Investigation Types and Risk Management
     *
     * Run the database seeds for Domain 1 Lesson 5
     * Using content from adaptive study notes: investigation-types, risk-management
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 5: Investigation Types and Risk Management...');

        // Load adaptive content
        $investigationTypes = $this->loadAdaptiveContent('investigation-types');
        $riskManagement = $this->loadAdaptiveContent('risk-management');

        // Topics for Lesson 5
        $topics = [
            [
                'id' => 11,
                'lesson_id' => 5,
                'name' => $investigationTypes['studyNote']['title'] ?? 'Investigation Types',
                'description' => $investigationTypes['studyNote']['description'] ?? 'Understanding different types of security investigations',
                'order' => 1,
                'duration_minutes' => $investigationTypes['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 12,
                'lesson_id' => 5,
                'name' => $riskManagement['studyNote']['title'] ?? 'Risk Management',
                'description' => $riskManagement['studyNote']['description'] ?? 'Understanding risk management frameworks and methodologies',
                'order' => 2,
                'duration_minutes' => $riskManagement['studyNote']['estimatedTime']['intermediate'] ?? 60,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Study Notes for Topics
        $studyNotes = [
            [
                'id' => 11000,
                'topic_id' => 11,
                'title' => $investigationTypes['studyNote']['title'] ?? 'Investigation Types',
                'content' => $investigationTypes['studyNote']['description'] ?? 'Study note for investigation types',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 12000,
                'topic_id' => 12,
                'title' => $riskManagement['studyNote']['title'] ?? 'Risk Management',
                'content' => $riskManagement['studyNote']['description'] ?? 'Study note for risk management',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Process adaptive content files
        $blocks = [];
        $adaptiveFiles = [
            ['content' => $investigationTypes, 'topicId' => 11, 'baseId' => 1100],
            ['content' => $riskManagement, 'topicId' => 12, 'baseId' => 1200],
        ];

        foreach ($adaptiveFiles as $file) {
            if (! empty($file['content']['blocks'])) {
                foreach ($file['content']['blocks'] as $index => $block) {
                    $blocks[] = [
                        'id' => $file['baseId'] + $index + 1,
                        'topic_id' => $file['topicId'],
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
        }

        // Insert data
        try {
            DB::table('topics')->insertOrIgnore($topics);
            DB::table('study_notes')->insertOrIgnore($studyNotes);
            if (! empty($blocks)) {
                DB::table('blocks')->insertOrIgnore($blocks);
            }
            $this->command->info('✓ D1L5: Investigation Types and Risk Management seeded successfully');
        } catch (\Exception $e) {
            $this->command->error('✗ Failed to seed D1L5: '.$e->getMessage());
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
