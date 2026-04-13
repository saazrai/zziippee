<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class D4L3Seeder extends Seeder
{
    /**
     * Domain 4, Lesson 3: Network Performance and Monitoring
     *
     * Run the database seeds for Domain 4 Lesson 3
     * Using content from adaptive study notes: performance-metrics, traffic-flows
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 4, Lesson 3: Network Performance and Monitoring...');

        // Load adaptive content
        $performanceMetrics = $this->loadAdaptiveContent('performance-metrics');
        $trafficFlows = $this->loadAdaptiveContent('traffic-flows');

        // Topics for Lesson 3
        $topics = [
            [
                'id' => 43,
                'lesson_id' => 14, // Domain 4, Lesson 3
                'name' => $performanceMetrics['studyNote']['title'] ?? 'Network Performance Metrics',
                'description' => $performanceMetrics['studyNote']['description'] ?? 'Understanding network performance measurement and optimization',
                'order' => 1,
                'duration_minutes' => $performanceMetrics['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 44,
                'lesson_id' => 14,
                'name' => $trafficFlows['studyNote']['title'] ?? 'Network Traffic Analysis',
                'description' => $trafficFlows['studyNote']['description'] ?? 'Understanding network traffic flows and analysis techniques',
                'order' => 2,
                'duration_minutes' => $trafficFlows['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Study Notes for Topics
        $studyNotes = [
            [
                'id' => 43000,
                'topic_id' => 43,
                'title' => $performanceMetrics['studyNote']['title'] ?? 'Network Performance Metrics',
                'content' => $performanceMetrics['studyNote']['description'] ?? 'Study note for network performance metrics',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 44000,
                'topic_id' => 44,
                'title' => $trafficFlows['studyNote']['title'] ?? 'Network Traffic Analysis',
                'content' => $trafficFlows['studyNote']['description'] ?? 'Study note for network traffic analysis',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Process adaptive content files
        $blocks = [];
        $adaptiveFiles = [
            ['content' => $performanceMetrics, 'topicId' => 43, 'baseId' => 4300],
            ['content' => $trafficFlows, 'topicId' => 44, 'baseId' => 4400],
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
            $this->command->info('✓ D4L3: Network Performance and Monitoring seeded successfully');
        } catch (\Exception $e) {
            $this->command->error('✗ Failed to seed D4L3: '.$e->getMessage());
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
