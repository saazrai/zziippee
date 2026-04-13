<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class D3L2Seeder extends Seeder
{
    /**
     * Domain 3, Lesson 2: Cryptography and Vulnerabilities
     *
     * Run the database seeds for Domain 3 Lesson 2
     * Using content from adaptive study notes: architecture-vulnerabilities, cryptographic-solutions,
     * cryptanalytic-attacks
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 3, Lesson 2: Cryptography and Vulnerabilities...');

        // Load adaptive content
        $archVulnerabilities = $this->loadAdaptiveContent('architecture-vulnerabilities');
        $cryptoSolutions = $this->loadAdaptiveContent('cryptographic-solutions');
        $cryptoAttacks = $this->loadAdaptiveContent('cryptanalytic-attacks');

        // Topics for Lesson 2
        $topics = [
            [
                'id' => 28,
                'lesson_id' => 10, // Domain 3, Lesson 2
                'name' => $archVulnerabilities['studyNote']['title'] ?? 'Architecture Vulnerabilities',
                'description' => $archVulnerabilities['studyNote']['description'] ?? 'Understanding common architecture vulnerabilities and mitigations',
                'order' => 1,
                'duration_minutes' => $archVulnerabilities['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 29,
                'lesson_id' => 10,
                'name' => $cryptoSolutions['studyNote']['title'] ?? 'Cryptographic Solutions',
                'description' => $cryptoSolutions['studyNote']['description'] ?? 'Understanding cryptographic algorithms and their applications',
                'order' => 2,
                'duration_minutes' => $cryptoSolutions['studyNote']['estimatedTime']['intermediate'] ?? 75,
                'is_active' => true,
                'difficulty_levels' => 'advanced',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 30,
                'lesson_id' => 10,
                'name' => $cryptoAttacks['studyNote']['title'] ?? 'Cryptanalytic Attacks',
                'description' => $cryptoAttacks['studyNote']['description'] ?? 'Understanding various cryptanalytic attack methods',
                'order' => 3,
                'duration_minutes' => $cryptoAttacks['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'advanced',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Study Notes for Topics
        $studyNotes = [
            [
                'id' => 28000,
                'topic_id' => 28,
                'title' => $archVulnerabilities['studyNote']['title'] ?? 'Architecture Vulnerabilities',
                'content' => $archVulnerabilities['studyNote']['description'] ?? 'Study note for architecture vulnerabilities',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 29000,
                'topic_id' => 29,
                'title' => $cryptoSolutions['studyNote']['title'] ?? 'Cryptographic Solutions',
                'content' => $cryptoSolutions['studyNote']['description'] ?? 'Study note for cryptographic solutions',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 30000,
                'topic_id' => 30,
                'title' => $cryptoAttacks['studyNote']['title'] ?? 'Cryptanalytic Attacks',
                'content' => $cryptoAttacks['studyNote']['description'] ?? 'Study note for cryptanalytic attacks',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Process adaptive content files
        $blocks = [];
        $adaptiveFiles = [
            ['content' => $archVulnerabilities, 'topicId' => 28, 'baseId' => 2800],
            ['content' => $cryptoSolutions, 'topicId' => 29, 'baseId' => 2900],
            ['content' => $cryptoAttacks, 'topicId' => 30, 'baseId' => 3000],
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
            $this->command->info('✓ D3L2: Cryptography and Vulnerabilities seeded successfully');
        } catch (\Exception $e) {
            $this->command->error('✗ Failed to seed D3L2: '.$e->getMessage());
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
