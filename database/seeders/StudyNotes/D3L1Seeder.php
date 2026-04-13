<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class D3L1Seeder extends Seeder
{
    /**
     * Domain 3, Lesson 1: Security Architecture Fundamentals
     *
     * Run the database seeds for Domain 3 Lesson 1
     * Using content from adaptive study notes: secure-design-principles, security-models,
     * security-engineering-controls, is-security-capabilities
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 3, Lesson 1: Security Architecture Fundamentals...');

        // Load adaptive content
        $secureDesign = $this->loadAdaptiveContent('secure-design-principles');
        $securityModels = $this->loadAdaptiveContent('security-models');
        $engineeringControls = $this->loadAdaptiveContent('security-engineering-controls');
        $securityCapabilities = $this->loadAdaptiveContent('is-security-capabilities');

        // Topics for Lesson 1
        $topics = [
            [
                'id' => 24,
                'lesson_id' => 9, // Domain 3, Lesson 1
                'name' => $secureDesign['studyNote']['title'] ?? 'Secure Design Principles',
                'description' => $secureDesign['studyNote']['description'] ?? 'Understanding fundamental secure design principles',
                'order' => 1,
                'duration_minutes' => $secureDesign['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 25,
                'lesson_id' => 9,
                'name' => $securityModels['studyNote']['title'] ?? 'Security Models',
                'description' => $securityModels['studyNote']['description'] ?? 'Understanding various security models and frameworks',
                'order' => 2,
                'duration_minutes' => $securityModels['studyNote']['estimatedTime']['intermediate'] ?? 60,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 26,
                'lesson_id' => 9,
                'name' => $engineeringControls['studyNote']['title'] ?? 'Security Engineering Controls',
                'description' => $engineeringControls['studyNote']['description'] ?? 'Understanding security engineering controls and their implementation',
                'order' => 3,
                'duration_minutes' => $engineeringControls['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 27,
                'lesson_id' => 9,
                'name' => $securityCapabilities['studyNote']['title'] ?? 'Information Systems Security Capabilities',
                'description' => $securityCapabilities['studyNote']['description'] ?? 'Understanding IS security capabilities and assessment',
                'order' => 4,
                'duration_minutes' => $securityCapabilities['studyNote']['estimatedTime']['intermediate'] ?? 30,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Study Notes for Topics
        $studyNotes = [
            [
                'id' => 24000,
                'topic_id' => 24,
                'title' => $secureDesign['studyNote']['title'] ?? 'Secure Design Principles',
                'content' => $secureDesign['studyNote']['description'] ?? 'Study note for secure design principles',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 25000,
                'topic_id' => 25,
                'title' => $securityModels['studyNote']['title'] ?? 'Security Models',
                'content' => $securityModels['studyNote']['description'] ?? 'Study note for security models',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 26000,
                'topic_id' => 26,
                'title' => $engineeringControls['studyNote']['title'] ?? 'Security Engineering Controls',
                'content' => $engineeringControls['studyNote']['description'] ?? 'Study note for security engineering controls',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 27000,
                'topic_id' => 27,
                'title' => $securityCapabilities['studyNote']['title'] ?? 'Information Systems Security Capabilities',
                'content' => $securityCapabilities['studyNote']['description'] ?? 'Study note for IS security capabilities',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Process adaptive content files
        $blocks = [];
        $adaptiveFiles = [
            ['content' => $secureDesign, 'topicId' => 24, 'baseId' => 2400],
            ['content' => $securityModels, 'topicId' => 25, 'baseId' => 2500],
            ['content' => $engineeringControls, 'topicId' => 26, 'baseId' => 2600],
            ['content' => $securityCapabilities, 'topicId' => 27, 'baseId' => 2700],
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
            $this->command->info('✓ D3L1: Security Architecture Fundamentals seeded successfully');
        } catch (\Exception $e) {
            $this->command->error('✗ Failed to seed D3L1: '.$e->getMessage());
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
