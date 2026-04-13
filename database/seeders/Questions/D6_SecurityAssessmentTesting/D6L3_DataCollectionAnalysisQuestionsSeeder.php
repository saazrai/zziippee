<?php

namespace Database\Seeders\Questions\D6_SecurityAssessmentTesting;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D6L3_DataCollectionAnalysisQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D6L3 Data Collection & Analysis Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Security Metrics Basics - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the purpose of collecting security metrics?',
                'options' => [
                    'To create more paperwork',
                    'To measure and improve security effectiveness',
                    'To slow down operations',
                    'To increase costs',
                ],
                'correct_options' => ['To measure and improve security effectiveness'],
                'justifications' => [
                    'Incorrect. Metrics should provide value, not bureaucracy.',
                    'Correct! Security metrics help measure effectiveness and guide improvements.',
                    'Incorrect. Good metrics improve efficiency.',
                    'Incorrect. Metrics should optimize spending.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Security Process Data Collection',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Security Metrics', 'Data Collection', 'Effectiveness Measurement'],
                    'tags' => ['metrics', 'data-collection'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Management Reporting - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What should management security reports primarily focus on?',
                'options' => [
                    'Technical jargon and details',
                    'Business impact and risk levels',
                    'Individual IP addresses',
                    'Code snippets',
                ],
                'correct_options' => ['Business impact and risk levels'],
                'justifications' => [
                    'Incorrect. Management needs business context.',
                    'Correct! Management reports should emphasize business impact and risk.',
                    'Incorrect. Too technical for management.',
                    'Incorrect. Not appropriate for executives.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Test Output Analysis Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Management Reporting', 'Executive Communication', 'Risk Reporting'],
                    'tags' => ['management-reporting', 'communication'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Technical Reporting Elements - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What information is essential in technical security reports?',
                'options' => [
                    'Marketing messages',
                    'Detailed findings with evidence and remediation steps',
                    'Personal opinions',
                    'Unrelated statistics',
                ],
                'correct_options' => ['Detailed findings with evidence and remediation steps'],
                'justifications' => [
                    'Incorrect. Technical reports need facts, not marketing.',
                    'Correct! Technical reports require detailed findings, evidence, and actionable remediation.',
                    'Incorrect. Reports should be objective.',
                    'Incorrect. All data should be relevant.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Test Output Analysis Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Technical Reporting', 'Documentation', 'Remediation Guidance'],
                    'tags' => ['technical-reporting', 'documentation'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Finding Classification - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should security findings be classified in reports?',
                'options' => [
                    'By alphabetical order',
                    'By severity and business impact',
                    'By discovery date only',
                    'By tester preference',
                ],
                'correct_options' => ['By severity and business impact'],
                'justifications' => [
                    'Incorrect. Alphabetical order ignores priority.',
                    'Correct! Findings should be classified by severity and impact for proper prioritization.',
                    'Incorrect. Date is less important than severity.',
                    'Incorrect. Classification needs objective criteria.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Test Output Analysis Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Finding Classification', 'Severity Rating', 'Impact Assessment'],
                    'tags' => ['finding-classification', 'severity'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Remediation Tracking - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the most important aspect of remediation tracking?',
                'options' => [
                    'Counting total vulnerabilities',
                    'Monitoring time to fix by severity',
                    'Blaming responsible parties',
                    'Creating complex spreadsheets',
                ],
                'correct_options' => ['Monitoring time to fix by severity'],
                'justifications' => [
                    'Incorrect. Count alone doesn\'t show progress.',
                    'Correct! Tracking remediation time by severity ensures critical issues are addressed quickly.',
                    'Incorrect. Focus should be on fixing, not blaming.',
                    'Incorrect. Simplicity aids tracking.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Process Data Collection',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Remediation Tracking', 'Metrics', 'Time to Fix'],
                    'tags' => ['remediation-tracking', 'metrics'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Analysis Techniques - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security logs show login failures spike every Monday at 9 AM. What analysis technique would best identify the cause?',
                'options' => [
                    'Random sampling',
                    'Correlation analysis with business processes',
                    'Ignoring the pattern',
                    'Deleting the logs',
                ],
                'correct_options' => ['Correlation analysis with business processes'],
                'justifications' => [
                    'Incorrect. Pattern analysis needs systematic approach.',
                    'Correct! Correlating with business processes can reveal legitimate causes or attacks.',
                    'Incorrect. Patterns indicate potential issues.',
                    'Incorrect. Logs are valuable for analysis.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Test Output Analysis Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Data Analysis', 'Pattern Recognition', 'Correlation'],
                    'tags' => ['data-analysis', 'correlation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // KPI Selection - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which KPI best measures the effectiveness of vulnerability management?',
                'options' => [
                    'Number of scanners purchased',
                    'Mean time to patch critical vulnerabilities',
                    'Total storage used',
                    'Number of meetings held',
                ],
                'correct_options' => ['Mean time to patch critical vulnerabilities'],
                'justifications' => [
                    'Incorrect. Tool count doesn\'t equal effectiveness.',
                    'Correct! Time to patch critical vulnerabilities directly measures program effectiveness.',
                    'Incorrect. Storage is not a security metric.',
                    'Incorrect. Meetings don\'t indicate results.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security Process Data Collection',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['KPI Selection', 'Vulnerability Management', 'Metrics'],
                    'tags' => ['kpi', 'vulnerability-management'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Report Audience Customization - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should security findings be presented to software developers versus executives?',
                'options' => [
                    'Same format for everyone',
                    'Developers: technical details; Executives: business impact',
                    'Only verbal communication',
                    'Hide all details from both',
                ],
                'correct_options' => ['Developers: technical details; Executives: business impact'],
                'justifications' => [
                    'Incorrect. Different audiences have different needs.',
                    'Correct! Tailor communication to audience needs and expertise.',
                    'Incorrect. Written documentation is essential.',
                    'Incorrect. Transparency builds trust.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Test Output Analysis Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Report Customization', 'Audience Analysis', 'Communication'],
                    'tags' => ['reporting', 'audience-awareness'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Trend Analysis - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Vulnerability scan data shows increasing critical findings despite patching efforts. What should be analyzed?',
                'options' => [
                    'Scanner color settings',
                    'Root cause of new vulnerability introduction',
                    'Employee lunch preferences',
                    'Office temperature',
                ],
                'correct_options' => ['Root cause of new vulnerability introduction'],
                'justifications' => [
                    'Incorrect. Cosmetic settings are irrelevant.',
                    'Correct! Understanding why new vulnerabilities appear helps address the source.',
                    'Incorrect. Unrelated to security.',
                    'Incorrect. Environmental factors don\'t create vulnerabilities.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Security Process Data Collection',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Trend Analysis', 'Root Cause Analysis', 'Vulnerability Trends'],
                    'tags' => ['trend-analysis', 'root-cause'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Quality Assessment - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security metrics show 0% incidents for six months. What concern should this raise?',
                'options' => [
                    'Perfect security achieved',
                    'Possible detection or reporting failures',
                    'Time to reduce security budget',
                    'Celebrate immediately',
                ],
                'correct_options' => ['Possible detection or reporting failures'],
                'justifications' => [
                    'Incorrect. Perfect security is unrealistic.',
                    'Correct! Zero incidents likely indicates detection or reporting problems.',
                    'Incorrect. This suggests increased vigilance needed.',
                    'Incorrect. Investigate before celebrating.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Security Process Data Collection',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Data Quality', 'Metric Validation', 'Detection Effectiveness'],
                    'tags' => ['data-quality', 'metric-validation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Scoring Methods - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'When combining CVSS scores with business context for risk scoring, what additional factor is most critical?',
                'options' => [
                    'Color of the vulnerability report',
                    'Asset criticality and data sensitivity',
                    'Day of the week discovered',
                    'Vulnerability name length',
                ],
                'correct_options' => ['Asset criticality and data sensitivity'],
                'justifications' => [
                    'Incorrect. Aesthetics don\'t affect risk.',
                    'Correct! Business context requires understanding asset importance and data sensitivity.',
                    'Incorrect. Discovery timing doesn\'t change risk.',
                    'Incorrect. Name length is irrelevant.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Test Output Analysis Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Risk Scoring', 'CVSS', 'Business Context'],
                    'tags' => ['risk-scoring', 'cvss'],
                    'estimated_time' => 135,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Metrics Program Evaluation - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How would you evaluate if a security metrics program is providing value?',
                'options' => [
                    'Count how many metrics exist',
                    'Assess if metrics drive security improvements and decisions',
                    'Check if reports are colorful',
                    'Measure report page count',
                ],
                'correct_options' => ['Assess if metrics drive security improvements and decisions'],
                'justifications' => [
                    'Incorrect. Quantity doesn\'t equal quality.',
                    'Correct! Valuable metrics lead to actionable improvements and informed decisions.',
                    'Incorrect. Presentation style is secondary.',
                    'Incorrect. Length doesn\'t indicate value.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Security Process Data Collection',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Metrics Program', 'Value Assessment', 'Program Evaluation'],
                    'tags' => ['metrics-evaluation', 'program-value'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Automated vs Manual Analysis - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'For analyzing security testing results from 10,000 endpoints, what approach is most effective?',
                'options' => [
                    'Manual review of each result',
                    'Automated analysis with manual validation of anomalies',
                    'Ignore most results',
                    'Random sampling only',
                ],
                'correct_options' => ['Automated analysis with manual validation of anomalies'],
                'justifications' => [
                    'Incorrect. Manual review of 10,000 endpoints is impractical.',
                    'Correct! Automation handles volume while manual review ensures accuracy for anomalies.',
                    'Incorrect. All results need consideration.',
                    'Incorrect. Sampling might miss critical issues.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Test Output Analysis Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Automated Analysis', 'Scale', 'Manual Validation'],
                    'tags' => ['automation', 'scale-analysis'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Dashboard Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Designing a security dashboard for a CISO. Which metrics combination provides the best strategic view?',
                'options' => [
                    'Only technical vulnerability counts',
                    'Risk trends, compliance status, incident response times, and security investment ROI',
                    'Individual firewall rule counts',
                    'Employee badge colors',
                ],
                'correct_options' => ['Risk trends, compliance status, incident response times, and security investment ROI'],
                'justifications' => [
                    'Incorrect. Too tactical for CISO level.',
                    'Correct! This combination provides strategic oversight of security posture and performance.',
                    'Incorrect. Too granular for executive view.',
                    'Incorrect. Not security-relevant.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Security Process Data Collection',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Dashboard Design', 'CISO Metrics', 'Strategic View'],
                    'tags' => ['dashboard-design', 'executive-metrics'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Predictive Analytics - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Creating a predictive model for security incidents. Which data combination would be most valuable?',
                'options' => [
                    'Only past incident counts',
                    'Threat intelligence, vulnerability trends, asset changes, and user behavior analytics',
                    'Weather forecasts only',
                    'Stock market prices',
                ],
                'correct_options' => ['Threat intelligence, vulnerability trends, asset changes, and user behavior analytics'],
                'justifications' => [
                    'Incorrect. Historical data alone misses emerging threats.',
                    'Correct! This combination enables prediction of likely attack vectors and targets.',
                    'Incorrect. Weather rarely affects security.',
                    'Incorrect. Market data is unrelated.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Test Output Analysis Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Predictive Analytics', 'Threat Modeling', 'Data Science'],
                    'tags' => ['predictive-analytics', 'threat-prediction'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Add more questions to reach 100 total
        $additionalQuestions = [
            // Data Retention Policies - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How long should security testing results be retained?',
                'options' => [
                    'Forever in all cases',
                    'Based on regulatory and business requirements',
                    'Delete immediately',
                    'One day only',
                ],
                'correct_options' => ['Based on regulatory and business requirements'],
                'justifications' => [
                    'Incorrect. Infinite retention is impractical.',
                    'Correct! Retention should align with compliance and business needs.',
                    'Incorrect. Results needed for trending and compliance.',
                    'Incorrect. Too short for any useful purpose.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security Process Data Collection',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Data Retention', 'Compliance', 'Policy'],
                    'tags' => ['data-retention', 'compliance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // False Positive Management - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security scans generate 80% false positives. What\'s the best approach?',
                'options' => [
                    'Ignore all findings',
                    'Tune scanning tools and create baseline exceptions',
                    'Stop scanning',
                    'Manually verify everything',
                ],
                'correct_options' => ['Tune scanning tools and create baseline exceptions'],
                'justifications' => [
                    'Incorrect. Real issues would be missed.',
                    'Correct! Tool tuning and baselines reduce false positives while maintaining coverage.',
                    'Incorrect. Scanning is necessary.',
                    'Incorrect. Not scalable with high false positive rate.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Test Output Analysis Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['False Positives', 'Tool Tuning', 'Baseline Management'],
                    'tags' => ['false-positives', 'tool-tuning'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Compliance Reporting Requirements - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'For SOC 2 Type II reporting, what evidence collection is most critical?',
                'options' => [
                    'One-time control screenshots',
                    'Continuous control effectiveness over the audit period',
                    'Management opinions only',
                    'Future plans',
                ],
                'correct_options' => ['Continuous control effectiveness over the audit period'],
                'justifications' => [
                    'Incorrect. Type II requires ongoing evidence.',
                    'Correct! SOC 2 Type II requires demonstrating controls operated effectively over time.',
                    'Incorrect. Objective evidence required.',
                    'Incorrect. Historical operation is key.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Security Process Data Collection',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['SOC 2', 'Compliance Reporting', 'Evidence Collection'],
                    'tags' => ['soc2', 'compliance-evidence'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Machine Learning for Analysis - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Implementing ML for security data analysis. What\'s the biggest challenge to address?',
                'options' => [
                    'Choosing algorithm colors',
                    'Training data quality and adversarial manipulation',
                    'Making reports longer',
                    'Using more buzzwords',
                ],
                'correct_options' => ['Training data quality and adversarial manipulation'],
                'justifications' => [
                    'Incorrect. Visualization is minor concern.',
                    'Correct! ML models require quality data and protection against adversarial inputs.',
                    'Incorrect. Conciseness is preferred.',
                    'Incorrect. Technical accuracy matters more.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Test Output Analysis Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Machine Learning', 'Security Analytics', 'AI Security'],
                    'tags' => ['ml-security', 'advanced-analytics'],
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
        $analysisTopics = [
            'Security Metric Selection',
            'Data Visualization Techniques',
            'Report Writing Best Practices',
            'Trend Analysis Methods',
            'Risk Quantification',
            'Compliance Mapping',
            'Executive Communication',
            'Data Quality Assurance',
            'Automated Reporting',
            'Predictive Analytics',
        ];

        for ($i = 0; $i < $remainingCount; $i++) {
            $difficultyId = $this->calculateDifficulty($i, $remainingCount);
            $bloomId = $this->mapBloomLevel($difficultyId);
            $topicIndex = $i % count($analysisTopics);
            $topic = $analysisTopics[$topicIndex];

            $questions[] = $this->generateAnalysisQuestion(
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

        $this->command->info('✓ Seeded '.count($questions).' questions for D6L3 Data Collection & Analysis');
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
            'Security Process Data Collection',
            'Test Output Analysis Reporting',
        ];

        return $codes[$index % count($codes)];
    }

    private function generateAnalysisQuestion($typeId, $topic, $difficulty, $bloom, $topicCode)
    {
        $scenarios = [
            1 => [ // Remember
                'content' => "What is the primary objective of {$topic}?",
                'correct' => 'To provide actionable insights for security improvement',
                'distractors' => [
                    'To create more work',
                    'To confuse stakeholders',
                    'To avoid responsibility',
                ],
            ],
            2 => [ // Understand
                'content' => "How does {$topic} support security decision-making?",
                'correct' => 'By providing data-driven insights and evidence',
                'distractors' => [
                    'By making random suggestions',
                    'By hiding problems',
                    'By complicating processes',
                ],
            ],
            3 => [ // Apply
                'content' => "When implementing {$topic}, what should be the first consideration?",
                'correct' => 'Stakeholder needs and decision requirements',
                'distractors' => [
                    'Tool vendor preferences',
                    'Maximum complexity',
                    'Avoiding all measurement',
                ],
            ],
            4 => [ // Analyze
                'content' => "Analysis using {$topic} reveals conflicting data. What\'s the best approach?",
                'correct' => 'Investigate data sources and validate accuracy',
                'distractors' => [
                    'Choose the most convenient data',
                    'Ignore all findings',
                    'Make up new data',
                ],
            ],
            5 => [ // Evaluate
                'content' => "Evaluating {$topic} effectiveness shows diminishing returns. What action is appropriate?",
                'correct' => 'Optimize focus on high-value metrics and eliminate redundancy',
                'distractors' => [
                    'Double the current efforts',
                    'Stop all analysis',
                    'Ignore the evaluation',
                ],
            ],
            6 => [ // Create
                'content' => "Design a {$topic} framework for a global organization. What is the critical success factor?",
                'correct' => 'Scalability with local context consideration',
                'distractors' => [
                    'One-size-fits-all approach',
                    'Ignoring regional differences',
                    'Maximum complexity',
                ],
            ],
        ];

        $scenario = $scenarios[$bloom];
        $options = array_merge([$scenario['correct']], $scenario['distractors']);
        shuffle($options);
        $correctIndex = array_search($scenario['correct'], $options);

        $justifications = array_map(function ($option) use ($scenario) {
            return $option === $scenario['correct']
                ? 'Correct! This approach ensures effective data collection and analysis.'
                : 'Incorrect. This would not support effective security analysis.';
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
                'domain' => 'Security Assessment and Testing',
                'lesson' => 'Data Collection & Analysis',
                'references' => [$topic, 'Security Analysis', 'Data Management'],
                'tags' => [strtolower(str_replace(' ', '-', $topic)), 'data-analysis'],
                'estimated_time' => 45 + ($difficulty * 15),
                'real_world_relevance' => 'high',
            ]),
            'status' => 'draft',
        ];
    }
}
