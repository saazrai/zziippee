<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class D1L6Seeder extends Seeder
{
    /**
     * Domain 1, Lesson 6: Additional Security Management Topics
     *
     * Run the database seeds for Domain 1 Lesson 6
     * Using content from adaptive study notes: security-policy-development, business-continuity,
     * personnel-security, threat-modeling, supply-chain-risk, security-awareness-training
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 6: Additional Security Management Topics...');

        // Load adaptive content
        $policyDevelopment = $this->loadAdaptiveContent('security-policy-development');
        $businessContinuity = $this->loadAdaptiveContent('business-continuity');
        $personnelSecurity = $this->loadAdaptiveContent('personnel-security');
        $threatModeling = $this->loadAdaptiveContent('threat-modeling');
        $supplyChain = $this->loadAdaptiveContent('supply-chain-risk');
        $securityTraining = $this->loadAdaptiveContent('security-awareness-training');

        // Topics for Lesson 6
        $topics = [
            [
                'id' => 13,
                'lesson_id' => 6,
                'name' => $policyDevelopment['studyNote']['title'] ?? 'Security Policy Development',
                'description' => $policyDevelopment['studyNote']['description'] ?? 'Understanding security policy development and implementation',
                'order' => 1,
                'duration_minutes' => $policyDevelopment['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 14,
                'lesson_id' => 6,
                'name' => $businessContinuity['studyNote']['title'] ?? 'Business Continuity Planning',
                'description' => $businessContinuity['studyNote']['description'] ?? 'Understanding business continuity and disaster recovery planning',
                'order' => 2,
                'duration_minutes' => $businessContinuity['studyNote']['estimatedTime']['intermediate'] ?? 60,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 15,
                'lesson_id' => 6,
                'name' => $personnelSecurity['studyNote']['title'] ?? 'Personnel Security',
                'description' => $personnelSecurity['studyNote']['description'] ?? 'Understanding personnel security controls and procedures',
                'order' => 3,
                'duration_minutes' => $personnelSecurity['studyNote']['estimatedTime']['intermediate'] ?? 30,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 16,
                'lesson_id' => 6,
                'name' => $threatModeling['studyNote']['title'] ?? 'Threat Modeling',
                'description' => $threatModeling['studyNote']['description'] ?? 'Understanding threat modeling methodologies and frameworks',
                'order' => 4,
                'duration_minutes' => $threatModeling['studyNote']['estimatedTime']['intermediate'] ?? 45,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 17,
                'lesson_id' => 6,
                'name' => $supplyChain['studyNote']['title'] ?? 'Supply Chain Risk Management',
                'description' => $supplyChain['studyNote']['description'] ?? 'Understanding supply chain security and risk management',
                'order' => 5,
                'duration_minutes' => $supplyChain['studyNote']['estimatedTime']['intermediate'] ?? 30,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 18,
                'lesson_id' => 6,
                'name' => $securityTraining['studyNote']['title'] ?? 'Security Awareness Training',
                'description' => $securityTraining['studyNote']['description'] ?? 'Understanding security awareness and training programs',
                'order' => 6,
                'duration_minutes' => $securityTraining['studyNote']['estimatedTime']['intermediate'] ?? 30,
                'is_active' => true,
                'difficulty_levels' => 'intermediate',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Study Notes for Topics
        $studyNotes = [
            [
                'id' => 13000,
                'topic_id' => 13,
                'title' => $policyDevelopment['studyNote']['title'] ?? 'Security Policy Development',
                'content' => $policyDevelopment['studyNote']['description'] ?? 'Study note for security policy development',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 14000,
                'topic_id' => 14,
                'title' => $businessContinuity['studyNote']['title'] ?? 'Business Continuity Planning',
                'content' => $businessContinuity['studyNote']['description'] ?? 'Study note for business continuity planning',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 15000,
                'topic_id' => 15,
                'title' => $personnelSecurity['studyNote']['title'] ?? 'Personnel Security',
                'content' => $personnelSecurity['studyNote']['description'] ?? 'Study note for personnel security',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 16000,
                'topic_id' => 16,
                'title' => $threatModeling['studyNote']['title'] ?? 'Threat Modeling',
                'content' => $threatModeling['studyNote']['description'] ?? 'Study note for threat modeling',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 17000,
                'topic_id' => 17,
                'title' => $supplyChain['studyNote']['title'] ?? 'Supply Chain Risk Management',
                'content' => $supplyChain['studyNote']['description'] ?? 'Study note for supply chain risk management',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 18000,
                'topic_id' => 18,
                'title' => $securityTraining['studyNote']['title'] ?? 'Security Awareness Training',
                'content' => $securityTraining['studyNote']['description'] ?? 'Study note for security awareness training',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Process adaptive content files
        $blocks = [];
        $adaptiveFiles = [
            ['content' => $policyDevelopment, 'topicId' => 13, 'baseId' => 1300],
            ['content' => $businessContinuity, 'topicId' => 14, 'baseId' => 1400],
            ['content' => $personnelSecurity, 'topicId' => 15, 'baseId' => 1500],
            ['content' => $threatModeling, 'topicId' => 16, 'baseId' => 1600],
            ['content' => $supplyChain, 'topicId' => 17, 'baseId' => 1700],
            ['content' => $securityTraining, 'topicId' => 18, 'baseId' => 1800],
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
            $this->command->info('✓ D1L6: Additional Security Management Topics seeded successfully');
        } catch (\Exception $e) {
            $this->command->error('✗ Failed to seed D1L6: '.$e->getMessage());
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
