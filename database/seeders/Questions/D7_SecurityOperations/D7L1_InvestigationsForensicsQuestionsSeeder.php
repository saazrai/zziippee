<?php

namespace Database\Seeders\Questions\D7_SecurityOperations;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D7L1_InvestigationsForensicsQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D7L1 Investigations & Forensics Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Evidence Collection Basics - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary goal of digital evidence collection?',
                'options' => [
                    'To delete suspicious files',
                    'To preserve evidence integrity',
                    'To modify system logs',
                    'To improve system performance',
                ],
                'correct_options' => ['To preserve evidence integrity'],
                'justifications' => [
                    'Incorrect. Evidence must never be deleted.',
                    'Correct! Preserving evidence integrity ensures it remains admissible in legal proceedings.',
                    'Incorrect. Logs must remain unmodified.',
                    'Incorrect. Performance is not the goal.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['Evidence Collection', 'Digital Forensics', 'Evidence Integrity'],
                    'tags' => ['evidence-collection', 'forensics-basics'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Chain of Custody - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does chain of custody document?',
                'options' => [
                    'System performance metrics',
                    'Evidence handling history',
                    'Network topology',
                    'User preferences',
                ],
                'correct_options' => ['Evidence handling history'],
                'justifications' => [
                    'Incorrect. Performance is unrelated to custody.',
                    'Correct! Chain of custody documents who handled evidence and when.',
                    'Incorrect. Network diagrams are separate.',
                    'Incorrect. User preferences are irrelevant.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['Chain of Custody', 'Evidence Handling', 'Legal Requirements'],
                    'tags' => ['chain-of-custody', 'evidence-handling'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Forensic Imaging - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why create a forensic image instead of examining the original drive?',
                'options' => [
                    'Original drives are too slow',
                    'To preserve original evidence',
                    'Images are smaller',
                    'Legal requirement in all cases',
                ],
                'correct_options' => ['To preserve original evidence'],
                'justifications' => [
                    'Incorrect. Speed is not the primary reason.',
                    'Correct! Working on images preserves the original evidence unchanged.',
                    'Incorrect. Images are typically the same size.',
                    'Incorrect. Best practice, not always legally required.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['Forensic Imaging', 'Evidence Preservation', 'Best Practices'],
                    'tags' => ['forensic-imaging', 'preservation'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Write Blockers - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the purpose of a write blocker in forensic investigations?',
                'options' => [
                    'To speed up data transfer',
                    'To prevent evidence modification',
                    'To encrypt the drive',
                    'To compress files',
                ],
                'correct_options' => ['To prevent evidence modification'],
                'justifications' => [
                    'Incorrect. Write blockers may slow transfers.',
                    'Correct! Write blockers prevent any writes to the evidence drive.',
                    'Incorrect. They don\'t provide encryption.',
                    'Incorrect. No compression functionality.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['Write Blockers', 'Evidence Protection', 'Forensic Tools'],
                    'tags' => ['write-blockers', 'evidence-protection'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Mobile Device Forensics - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What unique challenge do mobile devices present for forensic investigation?',
                'options' => [
                    'They have no storage',
                    'Encryption and remote wipe capabilities',
                    'They cannot store evidence',
                    'They are always offline',
                ],
                'correct_options' => ['Encryption and remote wipe capabilities'],
                'justifications' => [
                    'Incorrect. Mobile devices have significant storage.',
                    'Correct! Mobile devices can be encrypted and remotely wiped, destroying evidence.',
                    'Incorrect. They store substantial evidence.',
                    'Incorrect. Most are frequently online.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['Mobile Forensics', 'Device Artifacts', 'Encryption Challenges'],
                    'tags' => ['mobile-forensics', 'encryption'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Order of Volatility - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Following the order of volatility, which evidence should be collected first?',
                'options' => [
                    'Hard drive contents',
                    'RAM contents',
                    'Backup tapes',
                    'Printed documents',
                ],
                'correct_options' => ['RAM contents'],
                'justifications' => [
                    'Incorrect. Hard drives are less volatile.',
                    'Correct! RAM is most volatile and should be collected first.',
                    'Incorrect. Backups are stable.',
                    'Incorrect. Paper is least volatile.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['Order of Volatility', 'Evidence Collection', 'Memory Forensics'],
                    'tags' => ['volatility', 'memory-forensics'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Network Forensics - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security incident involves data exfiltration. Which network artifact would best show the amount of data stolen?',
                'options' => [
                    'ARP cache',
                    'NetFlow records',
                    'DHCP leases',
                    'DNS cache',
                ],
                'correct_options' => ['NetFlow records'],
                'justifications' => [
                    'Incorrect. ARP shows MAC addresses only.',
                    'Correct! NetFlow records show traffic volume and can quantify data transfer.',
                    'Incorrect. DHCP shows IP assignments.',
                    'Incorrect. DNS shows name resolutions.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['Network Forensics', 'NetFlow', 'Data Exfiltration'],
                    'tags' => ['network-forensics', 'netflow'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Legal Considerations - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Before conducting forensics on an employee\'s workstation, what must be verified?',
                'options' => [
                    'System performance',
                    'Legal authority and policy compliance',
                    'Available disk space',
                    'Network speed',
                ],
                'correct_options' => ['Legal authority and policy compliance'],
                'justifications' => [
                    'Incorrect. Performance is not a legal concern.',
                    'Correct! Legal authority and policy compliance must be verified before investigation.',
                    'Incorrect. Technical detail, not legal requirement.',
                    'Incorrect. Network speed is irrelevant.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['Legal Authority', 'Privacy', 'Investigation Policy'],
                    'tags' => ['legal-compliance', 'privacy'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Timeline Analysis - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Timeline analysis reveals file modifications at 3 AM when no employees work. What does this suggest?',
                'options' => [
                    'Normal system maintenance',
                    'Potential unauthorized access',
                    'Time zone configuration error',
                    'Daylight saving time',
                ],
                'correct_options' => ['Potential unauthorized access'],
                'justifications' => [
                    'Incorrect. Maintenance should be documented.',
                    'Correct! Unusual timing suggests potential unauthorized access or malicious activity.',
                    'Incorrect. Would show consistent offset.',
                    'Incorrect. DST changes are predictable.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['Timeline Analysis', 'Anomaly Detection', 'Forensic Analysis'],
                    'tags' => ['timeline-analysis', 'anomalies'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Anti-Forensics Detection - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What indicates potential anti-forensics techniques were used?',
                'options' => [
                    'Large number of files',
                    'Wiped slack space and altered timestamps',
                    'Organized folder structure',
                    'Regular backups',
                ],
                'correct_options' => ['Wiped slack space and altered timestamps'],
                'justifications' => [
                    'Incorrect. File count is normal.',
                    'Correct! Wiped slack space and timestamp manipulation indicate anti-forensics.',
                    'Incorrect. Organization is good practice.',
                    'Incorrect. Backups are recommended.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['Anti-Forensics', 'Evidence Tampering', 'Detection Techniques'],
                    'tags' => ['anti-forensics', 'tampering'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cloud Forensics Challenges - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary challenge when conducting forensics on cloud services?',
                'options' => [
                    'Cloud services have no logs',
                    'Shared responsibility and multi-tenancy',
                    'Cloud data cannot be imaged',
                    'Internet connectivity',
                ],
                'correct_options' => ['Shared responsibility and multi-tenancy'],
                'justifications' => [
                    'Incorrect. Cloud services generate extensive logs.',
                    'Correct! Shared responsibility and multi-tenancy complicate evidence collection and isolation.',
                    'Incorrect. Cloud data can be exported/imaged.',
                    'Incorrect. Connectivity is rarely the main issue.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['Cloud Forensics', 'Multi-tenancy', 'Shared Responsibility'],
                    'tags' => ['cloud-forensics', 'challenges'],
                    'estimated_time' => 135,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Memory Analysis - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Memory analysis reveals encrypted command and control traffic. What technique would best identify the malware?',
                'options' => [
                    'Reboot the system',
                    'Process injection and hollowing analysis',
                    'Delete suspicious files',
                    'Update antivirus signatures',
                ],
                'correct_options' => ['Process injection and hollowing analysis'],
                'justifications' => [
                    'Incorrect. Rebooting loses memory evidence.',
                    'Correct! Analyzing process injection can reveal hidden malware despite encryption.',
                    'Incorrect. Deletion destroys evidence.',
                    'Incorrect. May not detect advanced malware.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['Memory Analysis', 'Malware Forensics', 'Process Injection'],
                    'tags' => ['memory-analysis', 'malware'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Report Writing - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is most critical when writing a forensic investigation report for court?',
                'options' => [
                    'Technical jargon usage',
                    'Objective facts with supporting evidence',
                    'Personal opinions',
                    'Speculation about motives',
                ],
                'correct_options' => ['Objective facts with supporting evidence'],
                'justifications' => [
                    'Incorrect. Reports should be understandable.',
                    'Correct! Court reports must present objective facts with clear supporting evidence.',
                    'Incorrect. Opinions can be challenged.',
                    'Incorrect. Speculation is inappropriate.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['Report Writing', 'Legal Documentation', 'Court Testimony'],
                    'tags' => ['reporting', 'legal-documentation'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Forensic Tool Validation - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Designing a forensic tool validation process for court admissibility. What is most essential?',
                'options' => [
                    'Using expensive tools',
                    'Documented testing with known datasets and error rates',
                    'Vendor certifications only',
                    'Speed of processing',
                ],
                'correct_options' => ['Documented testing with known datasets and error rates'],
                'justifications' => [
                    'Incorrect. Cost doesn\'t ensure admissibility.',
                    'Correct! Courts require documented validation with known datasets and error rates (Daubert standard).',
                    'Incorrect. Independent validation needed.',
                    'Incorrect. Accuracy trumps speed.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['Tool Validation', 'Daubert Standard', 'Court Admissibility'],
                    'tags' => ['tool-validation', 'legal-standards'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Advanced Persistent Threat Forensics - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Creating a forensic strategy for APT investigation across 1000 endpoints. What approach maximizes detection?',
                'options' => [
                    'Image every system completely',
                    'Targeted collection based on IoCs and behavioral analysis',
                    'Random sampling only',
                    'Wait for next attack',
                ],
                'correct_options' => ['Targeted collection based on IoCs and behavioral analysis'],
                'justifications' => [
                    'Incorrect. Full imaging of 1000 systems is impractical.',
                    'Correct! IoC-based targeted collection with behavioral analysis scales effectively for APT detection.',
                    'Incorrect. May miss APT artifacts.',
                    'Incorrect. Passive approach allows persistence.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['APT Investigation', 'Enterprise Forensics', 'Threat Hunting'],
                    'tags' => ['apt-forensics', 'enterprise-scale'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Add more questions to reach 100 total
        $additionalQuestions = [
            // Forensic Acquisition Methods - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When would a logical acquisition be preferred over a physical acquisition?',
                'options' => [
                    'When deleted data recovery is critical',
                    'When only active files are needed quickly',
                    'For encrypted drives',
                    'For damaged media',
                ],
                'correct_options' => ['When only active files are needed quickly'],
                'justifications' => [
                    'Incorrect. Physical acquisition better for deleted data.',
                    'Correct! Logical acquisition is faster when only active files are needed.',
                    'Incorrect. Physical may be needed for full analysis.',
                    'Incorrect. Physical often required for damaged media.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['Acquisition Methods', 'Logical vs Physical', 'Forensic Imaging'],
                    'tags' => ['acquisition-methods', 'imaging'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Hash Verification - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why are hash values critical in digital forensics?',
                'options' => [
                    'They compress evidence files',
                    'They verify evidence integrity',
                    'They encrypt sensitive data',
                    'They speed up analysis',
                ],
                'correct_options' => ['They verify evidence integrity'],
                'justifications' => [
                    'Incorrect. Hashes don\'t compress data.',
                    'Correct! Hash values verify that evidence hasn\'t been altered.',
                    'Incorrect. Hashes aren\'t encryption.',
                    'Incorrect. No performance benefit.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['Hash Verification', 'Evidence Integrity', 'MD5 SHA256'],
                    'tags' => ['hashing', 'integrity'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Live Forensics - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'During live forensics on a production server, what risk must be carefully managed?',
                'options' => [
                    'Disk space usage',
                    'Service disruption and evidence contamination',
                    'Network bandwidth',
                    'CPU temperature',
                ],
                'correct_options' => ['Service disruption and evidence contamination'],
                'justifications' => [
                    'Incorrect. Minor concern compared to others.',
                    'Correct! Live forensics risks disrupting services and contaminating evidence.',
                    'Incorrect. Usually minimal impact.',
                    'Incorrect. Not a primary concern.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['Live Forensics', 'Production Systems', 'Risk Management'],
                    'tags' => ['live-forensics', 'production-risk'],
                    'estimated_time' => 135,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IoT Forensics - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What makes IoT device forensics particularly challenging?',
                'options' => [
                    'IoT devices have standard interfaces',
                    'Proprietary systems and limited storage',
                    'Abundant documentation',
                    'Standardized forensic tools',
                ],
                'correct_options' => ['Proprietary systems and limited storage'],
                'justifications' => [
                    'Incorrect. IoT interfaces vary widely.',
                    'Correct! Proprietary systems and limited storage make IoT forensics challenging.',
                    'Incorrect. Documentation often lacking.',
                    'Incorrect. Few standardized IoT forensic tools.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Digital Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Investigations & Forensics',
                    'references' => ['IoT Forensics', 'Device Artifacts', 'Challenges'],
                    'tags' => ['iot-forensics', 'emerging-tech'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Merge additional questions
        $questions = array_merge($questions, $additionalQuestions);

        // Generate remaining questions to reach 100
        $remainingCount = 100 - count($questions);
        $forensicsTopics = [
            'Evidence Collection Procedures',
            'Digital Forensics Tools',
            'Mobile Device Analysis',
            'Network Traffic Analysis',
            'Malware Forensics',
            'Cloud Investigation',
            'Memory Forensics',
            'Timeline Reconstruction',
            'Legal Compliance',
            'Forensic Reporting',
        ];

        for ($i = 0; $i < $remainingCount; $i++) {
            $difficultyId = $this->calculateDifficulty($i, $remainingCount);
            $bloomId = $this->mapBloomLevel($difficultyId);
            $topicIndex = $i % count($forensicsTopics);
            $topic = $forensicsTopics[$topicIndex];

            $questions[] = $this->generateForensicsQuestion(
                $mcqType->id,
                $topic,
                $difficultyId,
                $bloomId,
                'Digital Investigations'
            );
        }

        // Insert questions with topic associations
        foreach ($questions as $questionData) {
            $topicCode = $questionData['topic_code'];
            unset($questionData['topic_code']);

            $question = Question::create($questionData);

            // Associate with topic
            $topic = DB::table('topics')->where('code', $topicCode)->first();
            if ($topic) {
                DB::table('question_topic')->insert([
                    'question_id' => $question->id,
                    'topic_id' => $topic->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->command->info('✓ Seeded '.count($questions).' questions for D7L1 Investigations & Forensics');
    }

    private function calculateDifficulty($index, $total)
    {
        $percentage = ($index / $total) * 100;

        if ($percentage < 5) {
            return 1;
        }   // Very Easy: 5%
        if ($percentage < 25) {
            return 2;
        }  // Easy: 20%
        if ($percentage < 70) {
            return 3;
        }  // Medium: 45%
        if ($percentage < 95) {
            return 4;
        }  // Hard: 25%

        return 5;                        // Very Hard: 5%
    }

    private function mapBloomLevel($difficulty)
    {
        $mapping = [
            1 => rand(1, 2), // Very Easy: Remember/Understand
            2 => rand(1, 3), // Easy: Remember/Understand/Apply
            3 => rand(2, 4), // Medium: Understand/Apply/Analyze
            4 => rand(3, 5), // Hard: Apply/Analyze/Evaluate
            5 => rand(5, 6),  // Very Hard: Evaluate/Create
        ];

        return $mapping[$difficulty];
    }

    private function generateForensicsQuestion($typeId, $topic, $difficulty, $bloom, $topicCode)
    {
        $scenarios = [
            1 => [ // Remember
                'content' => "What is the primary purpose of {$topic} in forensic investigations?",
                'correct' => 'To collect and preserve evidence for analysis',
                'distractors' => [
                    'To delete unnecessary files',
                    'To improve system performance',
                    'To modify system configurations',
                ],
            ],
            2 => [ // Understand
                'content' => "How does {$topic} support forensic investigations?",
                'correct' => 'By providing reliable evidence collection and analysis methods',
                'distractors' => [
                    'By speeding up the computer',
                    'By removing viruses',
                    'By updating software',
                ],
            ],
            3 => [ // Apply
                'content' => "When implementing {$topic}, what should be the first priority?",
                'correct' => 'Maintaining evidence integrity and chain of custody',
                'distractors' => [
                    'Completing the task quickly',
                    'Using the newest tools',
                    'Minimizing costs',
                ],
            ],
            4 => [ // Analyze
                'content' => "Analysis using {$topic} reveals conflicting timestamps. What\'s the most likely cause?",
                'correct' => 'Time zone differences or system clock manipulation',
                'distractors' => [
                    'Hardware failure',
                    'User error',
                    'Network latency',
                ],
            ],
            5 => [ // Evaluate
                'content' => "Evaluating {$topic} effectiveness for a multinational investigation. What\'s the key consideration?",
                'correct' => 'Legal jurisdiction and cross-border data transfer regulations',
                'distractors' => [
                    'Tool color schemes',
                    'Office locations',
                    'Team size',
                ],
            ],
            6 => [ // Create
                'content' => "Design a {$topic} framework for a financial institution. What\'s the critical success factor?",
                'correct' => 'Regulatory compliance with evidence admissibility standards',
                'distractors' => [
                    'Using the most expensive tools',
                    'Hiring the largest team',
                    'Fastest processing time',
                ],
            ],
        ];

        $scenario = $scenarios[$bloom];
        $options = array_merge([$scenario['correct']], $scenario['distractors']);
        shuffle($options);

        $justifications = array_map(function ($option) use ($scenario) {
            return $option === $scenario['correct']
                ? 'Correct! This is essential for effective forensic investigations.'
                : "Incorrect. This doesn't address the core forensic requirements.";
        }, $options);

        return [
            'type_id' => $typeId,
            'content' => $scenario['content'],
            'options' => $options,
            'correct_options' => [$scenario['correct']],
            'justifications' => $justifications,
            'difficulty_id' => $difficulty,
            'bloom_id' => $bloom,
            'topic_code' => $topicCode,
            'metadata' => json_encode([
                'domain' => 'Security Operations',
                'lesson' => 'Investigations & Forensics',
                'references' => [$topic, 'Digital Forensics', 'Investigation Procedures'],
                'tags' => [strtolower(str_replace(' ', '-', $topic)), 'forensics'],
                'estimated_time' => 45 + ($difficulty * 15),
                'real_world_relevance' => 'high',
            ]),
            'status' => 'draft',
        ];
    }
}
