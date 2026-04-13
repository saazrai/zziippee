<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class D3L3Seeder extends Seeder
{
    /**
     * Domain 3, Lesson 3: Physical Security and System Lifecycle
     *
     * Run the database seeds for Domain 3 Lesson 3
     * Using content from adaptive study notes: site-facility-design, facility-security-controls,
     * system-lifecycle
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 3, Lesson 3: Physical Security and System Lifecycle...');

        // Load adaptive content
        $siteFacility = $this->loadAdaptiveContent('site-facility-design');
        $facilitySecurity = $this->loadAdaptiveContent('facility-security-controls');
        $systemLifecycle = $this->loadAdaptiveContent('system-lifecycle');

        // Topics for Lesson 3
        $topics = [
            [
                'id' => 31,
                'lesson_id' => 11, // Domain 3, Lesson 3
                'name' => $siteFacility['studyNote']['title'] ?? 'Site and Facility Design',
                'description' => $siteFacility['studyNote']['description'] ?? 'Understanding secure site and facility design principles',
                'order' => 1,
                'duration_minutes' => $siteFacility['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 32,
                'lesson_id' => 11,
                'name' => $facilitySecurity['studyNote']['title'] ?? 'Facility Security Controls',
                'description' => $facilitySecurity['studyNote']['description'] ?? 'Understanding physical and environmental security controls',
                'order' => 2,
                'duration_minutes' => $facilitySecurity['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 33,
                'lesson_id' => 11,
                'name' => $systemLifecycle['studyNote']['title'] ?? 'System Development Lifecycle',
                'description' => $systemLifecycle['studyNote']['description'] ?? 'Understanding secure system development lifecycle methodologies',
                'order' => 3,
                'duration_minutes' => $systemLifecycle['studyNote']['estimatedTime']['intermediate'] ?? 60,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Study Notes for Topics
        $studyNotes = [
            [
                'id' => 31000,
                'topic_id' => 31,
                'title' => $siteFacility['studyNote']['title'] ?? 'Site and Facility Design',
                'content' => $siteFacility['studyNote']['description'] ?? 'Study note for site and facility design',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 32000,
                'topic_id' => 32,
                'title' => $facilitySecurity['studyNote']['title'] ?? 'Facility Security Controls',
                'content' => $facilitySecurity['studyNote']['description'] ?? 'Study note for facility security controls',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 33000,
                'topic_id' => 33,
                'title' => $systemLifecycle['studyNote']['title'] ?? 'System Development Lifecycle',
                'content' => $systemLifecycle['studyNote']['description'] ?? 'Study note for system development lifecycle',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Process adaptive content files
        $blocks = [];
        $adaptiveFiles = [
            ['content' => $siteFacility, 'topicId' => 31, 'baseId' => 3100],
            ['content' => $facilitySecurity, 'topicId' => 32, 'baseId' => 3200],
            ['content' => $systemLifecycle, 'topicId' => 33, 'baseId' => 3300],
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
            $this->command->info('✓ D3L3: Physical Security and System Lifecycle seeded successfully');
        } catch (\Exception $e) {
            $this->command->error('✗ Failed to seed D3L3: '.$e->getMessage());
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
