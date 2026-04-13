<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class D2L2T1Seeder extends Seeder
{
    /**
     * Domain 2, Lesson 2: Asset Management and Data Lifecycle
     *
     * Run the database seeds for Domain 2 Lesson 2
     * Using content from adaptive study notes: secure-provisioning-assets, data-lifecycle-management,
     * asset-retention-eol, data-security-controls-compliance
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 2, Lesson 2: Asset Management and Data Lifecycle...');

        // Load adaptive content
        $secureProvisioning = $this->loadAdaptiveContent('secure-provisioning-assets');
        $dataLifecycle = $this->loadAdaptiveContent('data-lifecycle-management');
        $assetRetention = $this->loadAdaptiveContent('asset-retention-eol');
        $dataSecurityControls = $this->loadAdaptiveContent('data-security-controls-compliance');

        // Topics for Lesson 2
        $topics = [
            [
                'id' => 20,
                'lesson_id' => 8, // Domain 2, Lesson 2
                'name' => $secureProvisioning['studyNote']['title'] ?? 'Secure Asset Provisioning',
                'description' => $secureProvisioning['studyNote']['description'] ?? 'Understanding secure provisioning and deprovisioning of assets',
                'order' => 1,
                'duration_minutes' => $secureProvisioning['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 21,
                'lesson_id' => 8,
                'name' => $dataLifecycle['studyNote']['title'] ?? 'Data Lifecycle Management',
                'description' => $dataLifecycle['studyNote']['description'] ?? 'Understanding data lifecycle from creation to disposal',
                'order' => 2,
                'duration_minutes' => $dataLifecycle['studyNote']['estimatedTime']['intermediate'] ?? 60,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 22,
                'lesson_id' => 8,
                'name' => $assetRetention['studyNote']['title'] ?? 'Asset Retention and End-of-Life',
                'description' => $assetRetention['studyNote']['description'] ?? 'Understanding asset retention policies and end-of-life management',
                'order' => 3,
                'duration_minutes' => $assetRetention['studyNote']['estimatedTime']['intermediate'] ?? 30,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 23,
                'lesson_id' => 8,
                'name' => $dataSecurityControls['studyNote']['title'] ?? 'Data Security Controls and Compliance',
                'description' => $dataSecurityControls['studyNote']['description'] ?? 'Understanding data security controls and compliance requirements',
                'order' => 4,
                'duration_minutes' => $dataSecurityControls['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Study Notes for Topics
        $studyNotes = [
            [
                'id' => 20000,
                'topic_id' => 20,
                'title' => $secureProvisioning['studyNote']['title'] ?? 'Secure Asset Provisioning',
                'content' => $secureProvisioning['studyNote']['description'] ?? 'Study note for secure asset provisioning',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 21000,
                'topic_id' => 21,
                'title' => $dataLifecycle['studyNote']['title'] ?? 'Data Lifecycle Management',
                'content' => $dataLifecycle['studyNote']['description'] ?? 'Study note for data lifecycle management',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 22000,
                'topic_id' => 22,
                'title' => $assetRetention['studyNote']['title'] ?? 'Asset Retention and End-of-Life',
                'content' => $assetRetention['studyNote']['description'] ?? 'Study note for asset retention and end-of-life',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 23000,
                'topic_id' => 23,
                'title' => $dataSecurityControls['studyNote']['title'] ?? 'Data Security Controls and Compliance',
                'content' => $dataSecurityControls['studyNote']['description'] ?? 'Study note for data security controls and compliance',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Process adaptive content files
        $blocks = [];
        $adaptiveFiles = [
            ['content' => $secureProvisioning, 'topicId' => 20, 'baseId' => 2000],
            ['content' => $dataLifecycle, 'topicId' => 21, 'baseId' => 2100],
            ['content' => $assetRetention, 'topicId' => 22, 'baseId' => 2200],
            ['content' => $dataSecurityControls, 'topicId' => 23, 'baseId' => 2300],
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
            $this->command->info('✓ D2L2: Asset Management and Data Lifecycle seeded successfully');
        } catch (\Exception $e) {
            $this->command->error('✗ Failed to seed D2L2: '.$e->getMessage());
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
