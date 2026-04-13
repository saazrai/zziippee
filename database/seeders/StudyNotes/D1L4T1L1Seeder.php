<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class D1L4Seeder extends Seeder
{
    /**
     * Domain 1, Lesson 4: Legal, Regulatory, and Compliance Issues
     *
     * Run the database seeds for Domain 1 Lesson 4
     * Using content from adaptive study notes: cybercrimes-data-breaches, licensing-ip,
     * import-export-controls, transborder-data-flow, privacy-regulations, compliance-requirements
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 4: Legal, Regulatory, and Compliance Issues...');

        // Load multiple adaptive content files for this comprehensive lesson
        $cybercrimes = $this->loadAdaptiveContent('cybercrimes-data-breaches');
        $licensing = $this->loadAdaptiveContent('licensing-ip');
        $importExport = $this->loadAdaptiveContent('import-export-controls');
        $transborder = $this->loadAdaptiveContent('transborder-data-flow');
        $privacy = $this->loadAdaptiveContent('privacy-regulations');
        $compliance = $this->loadAdaptiveContent('compliance-requirements');

        // Topics for Lesson 4
        $topics = [
            [
                'id' => 5,
                'lesson_id' => 4,
                'name' => $cybercrimes['studyNote']['title'] ?? 'Cybercrimes and Data Breaches',
                'description' => $cybercrimes['studyNote']['description'] ?? 'Understanding cybercrime laws and data breach regulations',
                'order' => 1,
                'duration_minutes' => $cybercrimes['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'lesson_id' => 4,
                'name' => $licensing['studyNote']['title'] ?? 'Licensing and Intellectual Property',
                'description' => $licensing['studyNote']['description'] ?? 'Understanding software licensing and IP protection',
                'order' => 2,
                'duration_minutes' => $licensing['studyNote']['estimatedTime']['intermediate'] ?? 30,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7,
                'lesson_id' => 4,
                'name' => $importExport['studyNote']['title'] ?? 'Import/Export Controls',
                'description' => $importExport['studyNote']['description'] ?? 'Understanding cryptography import/export regulations',
                'order' => 3,
                'duration_minutes' => $importExport['studyNote']['estimatedTime']['intermediate'] ?? 30,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 8,
                'lesson_id' => 4,
                'name' => $transborder['studyNote']['title'] ?? 'Transborder Data Flow',
                'description' => $transborder['studyNote']['description'] ?? 'Understanding international data transfer regulations',
                'order' => 4,
                'duration_minutes' => $transborder['studyNote']['estimatedTime']['intermediate'] ?? 30,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 9,
                'lesson_id' => 4,
                'name' => $privacy['studyNote']['title'] ?? 'Privacy Regulations',
                'description' => $privacy['studyNote']['description'] ?? 'Understanding privacy laws and regulations like GDPR',
                'order' => 5,
                'duration_minutes' => $privacy['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 10,
                'lesson_id' => 4,
                'name' => $compliance['studyNote']['title'] ?? 'Compliance Requirements',
                'description' => $compliance['studyNote']['description'] ?? 'Understanding industry compliance frameworks',
                'order' => 6,
                'duration_minutes' => $compliance['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Study Notes for Topics
        $studyNotes = [
            [
                'id' => 5000,
                'topic_id' => 5,
                'title' => $cybercrimes['studyNote']['title'] ?? 'Cybercrimes and Data Breaches',
                'content' => $cybercrimes['studyNote']['description'] ?? 'Study note for cybercrimes and data breaches',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6000,
                'topic_id' => 6,
                'title' => $licensing['studyNote']['title'] ?? 'Licensing and Intellectual Property',
                'content' => $licensing['studyNote']['description'] ?? 'Study note for licensing and IP',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7000,
                'topic_id' => 7,
                'title' => $importExport['studyNote']['title'] ?? 'Import/Export Controls',
                'content' => $importExport['studyNote']['description'] ?? 'Study note for import/export controls',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 8000,
                'topic_id' => 8,
                'title' => $transborder['studyNote']['title'] ?? 'Transborder Data Flow',
                'content' => $transborder['studyNote']['description'] ?? 'Study note for transborder data flow',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 9000,
                'topic_id' => 9,
                'title' => $privacy['studyNote']['title'] ?? 'Privacy Regulations',
                'content' => $privacy['studyNote']['description'] ?? 'Study note for privacy regulations',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 10000,
                'topic_id' => 10,
                'title' => $compliance['studyNote']['title'] ?? 'Compliance Requirements',
                'content' => $compliance['studyNote']['description'] ?? 'Study note for compliance requirements',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Process all adaptive content files
        $blocks = [];
        $adaptiveFiles = [
            ['content' => $cybercrimes, 'topicId' => 5, 'baseId' => 500],
            ['content' => $licensing, 'topicId' => 6, 'baseId' => 600],
            ['content' => $importExport, 'topicId' => 7, 'baseId' => 700],
            ['content' => $transborder, 'topicId' => 8, 'baseId' => 800],
            ['content' => $privacy, 'topicId' => 9, 'baseId' => 900],
            ['content' => $compliance, 'topicId' => 10, 'baseId' => 1000],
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
            $this->command->info('✓ D1L4: Legal, Regulatory, and Compliance Issues seeded successfully');
        } catch (\Exception $e) {
            $this->command->error('✗ Failed to seed D1L4: '.$e->getMessage());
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
