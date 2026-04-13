<?php

namespace Database\Seeders\Questions\D7_SecurityOperations;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D7L2_MonitoringDetectionQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D7L2 Monitoring & Detection Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // SOC Basics - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary function of a Security Operations Center (SOC)?',
                'options' => [
                    'Software development',
                    'Monitor and respond to security events',
                    'Marketing analysis',
                    'Hardware repair',
                ],
                'correct_options' => ['Monitor and respond to security events'],
                'justifications' => [
                    'Incorrect. SOCs focus on security, not development.',
                    'Correct! SOCs continuously monitor and respond to security events and incidents.',
                    'Incorrect. Marketing is unrelated to SOC.',
                    'Incorrect. Hardware repair is IT support.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Threat Detection Prevention',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['SOC', 'Security Monitoring', 'Incident Response'],
                    'tags' => ['soc', 'monitoring-basics'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IDS vs IPS - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the key difference between IDS and IPS?',
                'options' => [
                    'IDS is faster than IPS',
                    'IDS detects while IPS prevents',
                    'IDS is more expensive',
                    'They are the same',
                ],
                'correct_options' => ['IDS detects while IPS prevents'],
                'justifications' => [
                    'Incorrect. Speed depends on implementation.',
                    'Correct! IDS detects and alerts, while IPS actively blocks threats.',
                    'Incorrect. Cost varies by vendor.',
                    'Incorrect. They have different functions.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Threat Detection Prevention',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['IDS', 'IPS', 'Detection vs Prevention'],
                    'tags' => ['ids', 'ips'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SIEM Purpose - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary benefit of a SIEM system?',
                'options' => [
                    'Replaces all other security tools',
                    'Centralizes and correlates security events',
                    'Eliminates false positives',
                    'Reduces network speed',
                ],
                'correct_options' => ['Centralizes and correlates security events'],
                'justifications' => [
                    'Incorrect. SIEM complements other tools.',
                    'Correct! SIEM centralizes logs and correlates events to identify threats.',
                    'Incorrect. SIEM can generate false positives.',
                    'Incorrect. SIEM should not impact speed significantly.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Data Collection Analysis',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['SIEM', 'Log Correlation', 'Event Management'],
                    'tags' => ['siem', 'correlation'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Log Management - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is centralized log management important for security?',
                'options' => [
                    'Saves disk space',
                    'Enables correlation and analysis',
                    'Logs look prettier',
                    'Reduces CPU usage',
                ],
                'correct_options' => ['Enables correlation and analysis'],
                'justifications' => [
                    'Incorrect. May actually use more space.',
                    'Correct! Centralized logs enable correlation across systems to detect attacks.',
                    'Incorrect. Aesthetics are irrelevant.',
                    'Incorrect. May increase CPU usage.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Data Collection Analysis',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['Log Management', 'Centralization', 'Analysis'],
                    'tags' => ['log-management', 'centralization'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Firewall Types - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What capability distinguishes next-generation firewalls from traditional firewalls?',
                'options' => [
                    'Packet filtering only',
                    'Application awareness and deep packet inspection',
                    'Lower cost',
                    'Simpler configuration',
                ],
                'correct_options' => ['Application awareness and deep packet inspection'],
                'justifications' => [
                    'Incorrect. Traditional firewalls do packet filtering.',
                    'Correct! NGFWs add application awareness and deep packet inspection capabilities.',
                    'Incorrect. NGFWs typically cost more.',
                    'Incorrect. NGFWs are more complex.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Threat Detection Prevention',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['NGFW', 'Deep Packet Inspection', 'Application Control'],
                    'tags' => ['ngfw', 'firewall-types'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Whitelisting vs Blacklisting - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company with stable software requirements wants maximum security. Should they use whitelisting or blacklisting?',
                'options' => [
                    'Blacklisting for flexibility',
                    'Whitelisting for security',
                    'Neither approach',
                    'Both equally',
                ],
                'correct_options' => ['Whitelisting for security'],
                'justifications' => [
                    'Incorrect. Blacklisting is less secure.',
                    'Correct! Whitelisting provides maximum security by only allowing approved items.',
                    'Incorrect. One approach is needed.',
                    'Incorrect. They have different security levels.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Threat Detection Prevention',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['Whitelisting', 'Application Control', 'Security Policy'],
                    'tags' => ['whitelisting', 'access-control'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Honeypot Implementation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security team deploys a honeypot. What is its primary purpose?',
                'options' => [
                    'Increase network speed',
                    'Attract and study attackers',
                    'Replace firewalls',
                    'Store sensitive data',
                ],
                'correct_options' => ['Attract and study attackers'],
                'justifications' => [
                    'Incorrect. Honeypots don\'t affect speed.',
                    'Correct! Honeypots attract attackers to study their methods and tools.',
                    'Incorrect. Honeypots complement, not replace.',
                    'Incorrect. Never store real sensitive data.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Threat Detection Prevention',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['Honeypots', 'Deception Technology', 'Threat Intelligence'],
                    'tags' => ['honeypot', 'deception'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Event Correlation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'SIEM shows failed logins from multiple IPs followed by a successful VPN connection. What does this indicate?',
                'options' => [
                    'Normal user behavior',
                    'Possible credential stuffing attack',
                    'System maintenance',
                    'Network congestion',
                ],
                'correct_options' => ['Possible credential stuffing attack'],
                'justifications' => [
                    'Incorrect. Multiple IPs suggest abnormal behavior.',
                    'Correct! This pattern suggests credential stuffing followed by successful compromise.',
                    'Incorrect. Maintenance wouldn\'t show this pattern.',
                    'Incorrect. Not a network issue.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Data Collection Analysis',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['Event Correlation', 'Attack Patterns', 'SIEM Analysis'],
                    'tags' => ['correlation', 'attack-detection'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Continuous Monitoring - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Analysis shows security alerts spike during business hours. What should be investigated?',
                'options' => [
                    'Employee work schedules',
                    'Correlation with legitimate business activity',
                    'Office lighting',
                    'Cafeteria menu',
                ],
                'correct_options' => ['Correlation with legitimate business activity'],
                'justifications' => [
                    'Incorrect. Schedules alone don\'t explain alerts.',
                    'Correct! Investigate if alerts correlate with normal business activity to reduce false positives.',
                    'Incorrect. Lighting is unrelated.',
                    'Incorrect. Food choices don\'t affect security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Data Collection Analysis',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['Continuous Monitoring', 'Alert Analysis', 'False Positives'],
                    'tags' => ['continuous-monitoring', 'alert-tuning'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Egress Monitoring - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Egress monitoring detects large data transfers to an unknown cloud service at 2 AM. What\'s the primary concern?',
                'options' => [
                    'Bandwidth usage',
                    'Data exfiltration',
                    'Cloud costs',
                    'Network latency',
                ],
                'correct_options' => ['Data exfiltration'],
                'justifications' => [
                    'Incorrect. Bandwidth is secondary concern.',
                    'Correct! Unusual large transfers to unknown services suggest data exfiltration.',
                    'Incorrect. Cost is not the security concern.',
                    'Incorrect. Latency is a performance issue.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Data Collection Analysis',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['Egress Monitoring', 'Data Exfiltration', 'DLP'],
                    'tags' => ['egress-monitoring', 'data-loss'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Machine Learning Detection - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'ML-based security tools show high false positive rates initially. What\'s the most likely cause?',
                'options' => [
                    'ML doesn\'t work for security',
                    'Insufficient training data and tuning',
                    'Hardware limitations',
                    'Network too fast',
                ],
                'correct_options' => ['Insufficient training data and tuning'],
                'justifications' => [
                    'Incorrect. ML can be effective when properly implemented.',
                    'Correct! ML models need sufficient training data and tuning for the specific environment.',
                    'Incorrect. Not typically a hardware issue.',
                    'Incorrect. Network speed is beneficial.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Threat Detection Prevention',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['Machine Learning', 'AI Security', 'Model Training'],
                    'tags' => ['ml-security', 'ai-detection'],
                    'estimated_time' => 135,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Advanced Threat Detection - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which combination of technologies best detects advanced persistent threats?',
                'options' => [
                    'Antivirus only',
                    'Behavioral analysis, threat intelligence, and endpoint detection',
                    'Firewall rules only',
                    'Password policies',
                ],
                'correct_options' => ['Behavioral analysis, threat intelligence, and endpoint detection'],
                'justifications' => [
                    'Incorrect. AV alone misses advanced threats.',
                    'Correct! This combination provides comprehensive APT detection capabilities.',
                    'Incorrect. Firewalls miss internal movement.',
                    'Incorrect. Passwords don\'t detect threats.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Threat Detection Prevention',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['APT Detection', 'Advanced Threats', 'EDR'],
                    'tags' => ['apt-detection', 'advanced-threats'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SOC Metrics - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which metric best indicates SOC effectiveness?',
                'options' => [
                    'Number of alerts generated',
                    'Mean time to detect and respond',
                    'Number of analysts',
                    'Size of log storage',
                ],
                'correct_options' => ['Mean time to detect and respond'],
                'justifications' => [
                    'Incorrect. Alert volume doesn\'t indicate effectiveness.',
                    'Correct! MTTD and MTTR directly measure SOC performance in threat handling.',
                    'Incorrect. Team size doesn\'t guarantee effectiveness.',
                    'Incorrect. Storage is infrastructure, not effectiveness.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Threat Detection Prevention',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['SOC Metrics', 'MTTD', 'MTTR'],
                    'tags' => ['soc-metrics', 'effectiveness'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Threat Hunting Strategy - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Designing a threat hunting program for a global enterprise. What\'s the most critical success factor?',
                'options' => [
                    'Expensive tools only',
                    'Hypothesis-driven approach with skilled analysts',
                    'Automated scanning only',
                    'Waiting for alerts',
                ],
                'correct_options' => ['Hypothesis-driven approach with skilled analysts'],
                'justifications' => [
                    'Incorrect. Tools alone don\'t ensure success.',
                    'Correct! Threat hunting requires hypotheses about threats and skilled analysts to investigate.',
                    'Incorrect. Hunting goes beyond automated scanning.',
                    'Incorrect. Hunting is proactive, not reactive.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Threat Detection Prevention',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['Threat Hunting', 'Proactive Security', 'Hunt Teams'],
                    'tags' => ['threat-hunting', 'proactive-defense'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zero Trust Monitoring - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Creating monitoring strategy for zero trust architecture. Which approach provides best visibility?',
                'options' => [
                    'Perimeter monitoring only',
                    'Continuous verification at every transaction',
                    'Annual reviews',
                    'Trust after first login',
                ],
                'correct_options' => ['Continuous verification at every transaction'],
                'justifications' => [
                    'Incorrect. Zero trust has no perimeter.',
                    'Correct! Zero trust requires continuous verification of every transaction and access.',
                    'Incorrect. Too infrequent for zero trust.',
                    'Incorrect. Violates zero trust principles.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Data Collection Analysis',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['Zero Trust', 'Continuous Verification', 'Modern Architecture'],
                    'tags' => ['zero-trust', 'continuous-monitoring'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Add more questions to reach 100 total
        $additionalQuestions = [
            // Packet Capture Analysis - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When should full packet capture be used instead of NetFlow?',
                'options' => [
                    'For all traffic always',
                    'When detailed payload analysis is required',
                    'Never use packet capture',
                    'Only for email traffic',
                ],
                'correct_options' => ['When detailed payload analysis is required'],
                'justifications' => [
                    'Incorrect. Full capture requires massive storage.',
                    'Correct! Full packet capture is needed when payload inspection is required.',
                    'Incorrect. Packet capture has valid uses.',
                    'Incorrect. Not protocol-specific.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Data Collection Analysis',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['Packet Capture', 'Network Analysis', 'Deep Inspection'],
                    'tags' => ['packet-capture', 'network-analysis'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Sandboxing Benefits - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary benefit of sandboxing suspicious files?',
                'options' => [
                    'Makes files run faster',
                    'Safe detonation and behavior analysis',
                    'Compresses file size',
                    'Improves file quality',
                ],
                'correct_options' => ['Safe detonation and behavior analysis'],
                'justifications' => [
                    'Incorrect. Performance not the goal.',
                    'Correct! Sandboxing allows safe execution to observe malicious behavior.',
                    'Incorrect. No compression involved.',
                    'Incorrect. Quality unchanged.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Threat Detection Prevention',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['Sandboxing', 'Malware Analysis', 'Behavioral Detection'],
                    'tags' => ['sandboxing', 'malware-analysis'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Third-Party Monitoring - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should third-party security service providers be monitored?',
                'options' => [
                    'Trust them completely',
                    'SLA compliance and independent validation',
                    'Never use third parties',
                    'Monitor once per year',
                ],
                'correct_options' => ['SLA compliance and independent validation'],
                'justifications' => [
                    'Incorrect. Trust but verify principle applies.',
                    'Correct! Monitor SLA compliance and independently validate security controls.',
                    'Incorrect. Third parties can add value.',
                    'Incorrect. Continuous monitoring needed.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Threat Detection Prevention',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['Third-Party Risk', 'Vendor Management', 'SLA Monitoring'],
                    'tags' => ['third-party', 'vendor-management'],
                    'estimated_time' => 135,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Detection Engineering - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Designing detection rules for a new attack technique. What methodology ensures effectiveness?',
                'options' => [
                    'Copy rules from internet',
                    'Threat modeling, testing, and continuous refinement',
                    'Maximum alerts for everything',
                    'Static rules forever',
                ],
                'correct_options' => ['Threat modeling, testing, and continuous refinement'],
                'justifications' => [
                    'Incorrect. Generic rules miss environment-specific threats.',
                    'Correct! Effective detection requires threat modeling, testing, and continuous improvement.',
                    'Incorrect. Causes alert fatigue.',
                    'Incorrect. Threats evolve constantly.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Threat Detection Prevention',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Monitoring & Detection',
                    'references' => ['Detection Engineering', 'Rule Development', 'Threat Modeling'],
                    'tags' => ['detection-engineering', 'rule-creation'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Merge additional questions
        $questions = array_merge($questions, $additionalQuestions);

        // Generate remaining questions to reach 100
        $remainingCount = 100 - count($questions);
        $monitoringTopics = [
            'Security Event Monitoring',
            'Network Traffic Analysis',
            'Endpoint Detection Response',
            'Log Management Strategy',
            'Threat Intelligence Integration',
            'Alert Tuning Optimization',
            'Incident Detection Methods',
            'Security Analytics',
            'Behavioral Analysis',
            'Real-time Monitoring',
        ];

        for ($i = 0; $i < $remainingCount; $i++) {
            $difficultyId = $this->calculateDifficulty($i, $remainingCount);
            $bloomId = $this->mapBloomLevel($difficultyId);
            $topicIndex = $i % count($monitoringTopics);
            $topic = $monitoringTopics[$topicIndex];

            $questions[] = $this->generateMonitoringQuestion(
                $mcqType->id,
                $topic,
                $difficultyId,
                $bloomId,
                $this->getTopicCode($topicIndex)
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

        $this->command->info('✓ Seeded '.count($questions).' questions for D7L2 Monitoring & Detection');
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

    private function getTopicCode($index)
    {
        $codes = [
            'Threat Detection Prevention',
            'Data Collection Analysis',
        ];

        return $codes[$index % count($codes)];
    }

    private function generateMonitoringQuestion($typeId, $topic, $difficulty, $bloom, $topicCode)
    {
        $scenarios = [
            1 => [ // Remember
                'content' => "What is the primary purpose of {$topic}?",
                'correct' => 'To identify and respond to security threats in real-time',
                'distractors' => [
                    'To slow down the network',
                    'To delete all logs',
                    'To replace firewalls',
                ],
            ],
            2 => [ // Understand
                'content' => "How does {$topic} improve security posture?",
                'correct' => 'By providing visibility into threats and enabling rapid response',
                'distractors' => [
                    'By blocking all traffic',
                    'By removing all users',
                    'By disabling systems',
                ],
            ],
            3 => [ // Apply
                'content' => "When implementing {$topic}, what should be prioritized?",
                'correct' => 'Critical assets and high-risk areas',
                'distractors' => [
                    'Least important systems',
                    'Oldest equipment first',
                    'Random selection',
                ],
            ],
            4 => [ // Analyze
                'content' => "Analysis of {$topic} shows increasing false positives. What\'s the best response?",
                'correct' => 'Tune detection rules based on environmental baseline',
                'distractors' => [
                    'Disable all alerts',
                    'Ignore the problem',
                    'Buy more tools',
                ],
            ],
            5 => [ // Evaluate
                'content' => "Evaluating {$topic} effectiveness reveals gaps. Which metric best identifies improvement areas?",
                'correct' => 'Detection coverage and time to detect',
                'distractors' => [
                    'Number of coffee breaks',
                    'Monitor size',
                    'Desk arrangement',
                ],
            ],
            6 => [ // Create
                'content' => "Design a {$topic} strategy for a financial institution. What\'s the critical requirement?",
                'correct' => 'Regulatory compliance with real-time fraud detection',
                'distractors' => [
                    'Cheapest solution only',
                    'Most complex setup',
                    'Fewest alerts possible',
                ],
            ],
        ];

        $scenario = $scenarios[$bloom];
        $options = array_merge([$scenario['correct']], $scenario['distractors']);
        shuffle($options);

        $justifications = array_map(function ($option) use ($scenario) {
            return $option === $scenario['correct']
                ? 'Correct! This is essential for effective security monitoring.'
                : "Incorrect. This doesn't support effective monitoring and detection.";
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
                'lesson' => 'Monitoring & Detection',
                'references' => [$topic, 'Security Monitoring', 'Threat Detection'],
                'tags' => [strtolower(str_replace(' ', '-', $topic)), 'monitoring'],
                'estimated_time' => 45 + ($difficulty * 15),
                'real_world_relevance' => 'high',
            ]),
            'status' => 'draft',
        ];
    }
}
