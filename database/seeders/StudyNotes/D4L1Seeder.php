<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class D4L1Seeder extends Seeder
{
    /**
     * Domain 4, Lesson 1: Network Fundamentals and Models
     *
     * Run the database seeds for Domain 4 Lesson 1
     * Using content from adaptive study notes: osi-tcpip-models, ip-protocols
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 4, Lesson 1: Network Fundamentals and Models...');

        // Load adaptive content
        $osiTcpip = $this->loadAdaptiveContent('osi-tcpip-models');
        $ipProtocols = $this->loadAdaptiveContent('ip-protocols');

        // Topics for Lesson 1
        $topics = [
            [
                'id' => 34,
                'lesson_id' => 12, // Domain 4, Lesson 1
                'name' => $osiTcpip['studyNote']['title'] ?? 'OSI and TCP/IP Models',
                'description' => $osiTcpip['studyNote']['description'] ?? 'Understanding the OSI reference model and TCP/IP protocol suite',
                'order' => 1,
                'duration_minutes' => $osiTcpip['studyNote']['estimatedTime']['intermediate'] ?? 60,
                'is_active' => true,
                'difficulty_levels' => 'beginner',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 35,
                'lesson_id' => 12,
                'name' => $ipProtocols['studyNote']['title'] ?? 'IP Protocols and Addressing',
                'description' => $ipProtocols['studyNote']['description'] ?? 'Understanding IP protocols, addressing, and routing concepts',
                'order' => 2,
                'duration_minutes' => $ipProtocols['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'beginner',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Study Notes for Topics
        $studyNotes = [
            [
                'id' => 34000,
                'topic_id' => 34,
                'title' => $osiTcpip['studyNote']['title'] ?? 'OSI and TCP/IP Models',
                'content' => $osiTcpip['studyNote']['description'] ?? 'Study note for OSI and TCP/IP models',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 35000,
                'topic_id' => 35,
                'title' => $ipProtocols['studyNote']['title'] ?? 'IP Protocols and Addressing',
                'content' => $ipProtocols['studyNote']['description'] ?? 'Study note for IP protocols and addressing',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Process adaptive content files
        $blocks = [];
        $adaptiveFiles = [
            ['content' => $osiTcpip, 'topicId' => 34, 'baseId' => 3400],
            ['content' => $ipProtocols, 'topicId' => 35, 'baseId' => 3500],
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
                            'difficulty_levels' => $block['difficulty_level'] ?? 'beginner',
                            'is_checkpoint' => $block['is_checkpoint'] ?? false,
                        ]),
                        'difficulty_levels' => json_encode($block['difficulty_levels'] ?? ['beginner']),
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
            $this->command->info('✓ D4L1: Network Fundamentals and Models seeded successfully');
        } catch (\Exception $e) {
            $this->command->error('✗ Failed to seed D4L1: '.$e->getMessage());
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
