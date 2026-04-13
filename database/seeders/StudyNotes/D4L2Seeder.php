<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class D4L2Seeder extends Seeder
{
    /**
     * Domain 4, Lesson 2: Network Security and Segmentation
     *
     * Run the database seeds for Domain 4 Lesson 2
     * Using content from adaptive study notes: secure-protocols, multilayer-protocols,
     * converged-protocols, transport-architecture, physical-segmentation, logical-segmentation,
     * micro-segmentation
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 4, Lesson 2: Network Security and Segmentation...');

        // Load adaptive content
        $secureProtocols = $this->loadAdaptiveContent('secure-protocols');
        $multilayerProtocols = $this->loadAdaptiveContent('multilayer-protocols');
        $convergedProtocols = $this->loadAdaptiveContent('converged-protocols');
        $transportArch = $this->loadAdaptiveContent('transport-architecture');
        $physicalSeg = $this->loadAdaptiveContent('physical-segmentation');
        $logicalSeg = $this->loadAdaptiveContent('logical-segmentation');
        $microSeg = $this->loadAdaptiveContent('micro-segmentation');

        // Topics for Lesson 2
        $topics = [
            [
                'id' => 36,
                'lesson_id' => 13, // Domain 4, Lesson 2
                'name' => $secureProtocols['studyNote']['title'] ?? 'Secure Network Protocols',
                'description' => $secureProtocols['studyNote']['description'] ?? 'Understanding secure communication protocols and implementations',
                'order' => 1,
                'duration_minutes' => $secureProtocols['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 37,
                'lesson_id' => 13,
                'name' => $multilayerProtocols['studyNote']['title'] ?? 'Multilayer Protocols',
                'description' => $multilayerProtocols['studyNote']['description'] ?? 'Understanding multilayer protocol implementations and security',
                'order' => 2,
                'duration_minutes' => $multilayerProtocols['studyNote']['estimatedTime']['intermediate'] ?? 30,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 38,
                'lesson_id' => 13,
                'name' => $convergedProtocols['studyNote']['title'] ?? 'Converged Protocols',
                'description' => $convergedProtocols['studyNote']['description'] ?? 'Understanding converged network protocols and voice/data integration',
                'order' => 3,
                'duration_minutes' => $convergedProtocols['studyNote']['estimatedTime']['intermediate'] ?? 30,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 39,
                'lesson_id' => 13,
                'name' => $transportArch['studyNote']['title'] ?? 'Transport Architecture',
                'description' => $transportArch['studyNote']['description'] ?? 'Understanding transport layer architecture and protocols',
                'order' => 4,
                'duration_minutes' => $transportArch['studyNote']['estimatedTime']['intermediate'] ?? 30,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 40,
                'lesson_id' => 13,
                'name' => $physicalSeg['studyNote']['title'] ?? 'Physical Network Segmentation',
                'description' => $physicalSeg['studyNote']['description'] ?? 'Understanding physical network segmentation techniques',
                'order' => 5,
                'duration_minutes' => $physicalSeg['studyNote']['estimatedTime']['intermediate'] ?? 30,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 41,
                'lesson_id' => 13,
                'name' => $logicalSeg['studyNote']['title'] ?? 'Logical Network Segmentation',
                'description' => $logicalSeg['studyNote']['description'] ?? 'Understanding logical network segmentation with VLANs and subnets',
                'order' => 6,
                'duration_minutes' => $logicalSeg['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 42,
                'lesson_id' => 13,
                'name' => $microSeg['studyNote']['title'] ?? 'Micro-Segmentation',
                'description' => $microSeg['studyNote']['description'] ?? 'Understanding micro-segmentation and zero-trust architectures',
                'order' => 7,
                'duration_minutes' => $microSeg['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'advanced',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Study Notes for Topics
        $studyNotes = [
            [
                'id' => 36000,
                'topic_id' => 36,
                'title' => $secureProtocols['studyNote']['title'] ?? 'Secure Network Protocols',
                'content' => $secureProtocols['studyNote']['description'] ?? 'Study note for secure network protocols',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 37000,
                'topic_id' => 37,
                'title' => $multilayerProtocols['studyNote']['title'] ?? 'Multilayer Protocols',
                'content' => $multilayerProtocols['studyNote']['description'] ?? 'Study note for multilayer protocols',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 38000,
                'topic_id' => 38,
                'title' => $convergedProtocols['studyNote']['title'] ?? 'Converged Protocols',
                'content' => $convergedProtocols['studyNote']['description'] ?? 'Study note for converged protocols',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 39000,
                'topic_id' => 39,
                'title' => $transportArch['studyNote']['title'] ?? 'Transport Architecture',
                'content' => $transportArch['studyNote']['description'] ?? 'Study note for transport architecture',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 40000,
                'topic_id' => 40,
                'title' => $physicalSeg['studyNote']['title'] ?? 'Physical Network Segmentation',
                'content' => $physicalSeg['studyNote']['description'] ?? 'Study note for physical network segmentation',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 41000,
                'topic_id' => 41,
                'title' => $logicalSeg['studyNote']['title'] ?? 'Logical Network Segmentation',
                'content' => $logicalSeg['studyNote']['description'] ?? 'Study note for logical network segmentation',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 42000,
                'topic_id' => 42,
                'title' => $microSeg['studyNote']['title'] ?? 'Micro-Segmentation',
                'content' => $microSeg['studyNote']['description'] ?? 'Study note for micro-segmentation',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Process adaptive content files
        $blocks = [];
        $adaptiveFiles = [
            ['content' => $secureProtocols, 'topicId' => 36, 'baseId' => 3600],
            ['content' => $multilayerProtocols, 'topicId' => 37, 'baseId' => 3700],
            ['content' => $convergedProtocols, 'topicId' => 38, 'baseId' => 3800],
            ['content' => $transportArch, 'topicId' => 39, 'baseId' => 3900],
            ['content' => $physicalSeg, 'topicId' => 40, 'baseId' => 4000],
            ['content' => $logicalSeg, 'topicId' => 41, 'baseId' => 4100],
            ['content' => $microSeg, 'topicId' => 42, 'baseId' => 4200],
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
            $this->command->info('✓ D4L2: Network Security and Segmentation seeded successfully');
        } catch (\Exception $e) {
            $this->command->error('✗ Failed to seed D4L2: '.$e->getMessage());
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
