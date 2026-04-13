<?php

namespace Database\Seeders\Questions\D6_SecurityAssessmentTesting;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D6L2_SecurityControlTestingQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D6L2 Security Control Testing Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Vulnerability Testing Basics - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the main goal of vulnerability testing?',
                'options' => [
                    'To crash systems',
                    'To identify security weaknesses',
                    'To slow down networks',
                    'To delete data',
                ],
                'correct_options' => ['To identify security weaknesses'],
                'justifications' => [
                    'Incorrect. Testing should not cause damage.',
                    'Correct! Vulnerability testing identifies weaknesses that could be exploited.',
                    'Incorrect. Performance impact should be minimal.',
                    'Incorrect. Testing should not destroy data.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Vulnerability Penetration Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Vulnerability Testing', 'Security Assessment', 'Testing Goals'],
                    'tags' => ['vulnerability-testing', 'basics'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Penetration Testing Phases - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the first phase of a penetration test?',
                'options' => [
                    'Exploitation',
                    'Reconnaissance',
                    'Reporting',
                    'Cleanup',
                ],
                'correct_options' => ['Reconnaissance'],
                'justifications' => [
                    'Incorrect. Exploitation comes after reconnaissance.',
                    'Correct! Reconnaissance involves gathering information about the target.',
                    'Incorrect. Reporting is the final phase.',
                    'Incorrect. Cleanup happens after testing.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Vulnerability Penetration Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Penetration Testing', 'Testing Phases', 'Reconnaissance'],
                    'tags' => ['pen-testing', 'phases'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Black Box vs White Box - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What distinguishes black box testing from white box testing?',
                'options' => [
                    'Color of the test equipment',
                    'Knowledge of system internals',
                    'Time of day for testing',
                    'Cost of the test',
                ],
                'correct_options' => ['Knowledge of system internals'],
                'justifications' => [
                    'Incorrect. Color is not relevant.',
                    'Correct! Black box testers have no internal knowledge, while white box testers do.',
                    'Incorrect. Timing doesn\'t define the type.',
                    'Incorrect. Cost varies by scope, not type.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Vulnerability Penetration Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Black Box Testing', 'White Box Testing', 'Testing Types'],
                    'tags' => ['black-box', 'white-box'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Code Review Focus - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What type of vulnerabilities does static code analysis best detect?',
                'options' => [
                    'Network latency issues',
                    'Buffer overflows and injection flaws',
                    'User interface problems',
                    'Hardware failures',
                ],
                'correct_options' => ['Buffer overflows and injection flaws'],
                'justifications' => [
                    'Incorrect. Code analysis doesn\'t measure network performance.',
                    'Correct! Static analysis excels at finding coding errors like buffer overflows.',
                    'Incorrect. UI issues need different testing.',
                    'Incorrect. Hardware issues are out of scope.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Code Application Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Static Code Analysis', 'Code Review', 'Vulnerability Detection'],
                    'tags' => ['code-review', 'static-analysis'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Breach Simulation Purpose - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do breach attack simulations differ from traditional penetration tests?',
                'options' => [
                    'They cost less money',
                    'They simulate real attacker tactics and persistence',
                    'They take less time',
                    'They require no skills',
                ],
                'correct_options' => ['They simulate real attacker tactics and persistence'],
                'justifications' => [
                    'Incorrect. Cost depends on scope.',
                    'Correct! Breach simulations mimic actual attacker behavior over time.',
                    'Incorrect. They often take longer.',
                    'Incorrect. They require advanced skills.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Vulnerability Penetration Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Breach Attack Simulation', 'Advanced Testing', 'Attacker Simulation'],
                    'tags' => ['breach-simulation', 'advanced-testing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Vulnerability Scanning Scope - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization wants to scan their e-commerce website. Which scan type is most appropriate during business hours?',
                'options' => [
                    'Aggressive scan with exploitation',
                    'Non-intrusive authenticated scan',
                    'Denial of service test',
                    'Physical security assessment',
                ],
                'correct_options' => ['Non-intrusive authenticated scan'],
                'justifications' => [
                    'Incorrect. Could disrupt business operations.',
                    'Correct! Authenticated scans provide thorough results without service disruption.',
                    'Incorrect. DoS testing would impact availability.',
                    'Incorrect. Not applicable to websites.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Vulnerability Penetration Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Vulnerability Scanning', 'Scan Types', 'Business Impact'],
                    'tags' => ['vulnerability-scanning', 'scan-types'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SAST vs DAST - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When would DAST (Dynamic Application Security Testing) be preferred over SAST?',
                'options' => [
                    'Testing source code quality',
                    'Finding runtime and configuration issues',
                    'Checking coding standards',
                    'Reviewing architecture',
                ],
                'correct_options' => ['Finding runtime and configuration issues'],
                'justifications' => [
                    'Incorrect. SAST is better for source code.',
                    'Correct! DAST finds issues that only appear during runtime.',
                    'Incorrect. SAST checks coding standards.',
                    'Incorrect. Neither directly reviews architecture.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Code Application Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['DAST', 'SAST', 'Application Testing'],
                    'tags' => ['dast', 'sast', 'app-testing'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Interface Testing Scenarios - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Testing an API interface reveals it accepts malformed JSON. What security control is missing?',
                'options' => [
                    'Encryption',
                    'Input validation',
                    'Load balancing',
                    'Caching',
                ],
                'correct_options' => ['Input validation'],
                'justifications' => [
                    'Incorrect. Encryption doesn\'t prevent malformed data.',
                    'Correct! Proper input validation would reject malformed JSON.',
                    'Incorrect. Load balancing is unrelated.',
                    'Incorrect. Caching doesn\'t validate input.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Code Application Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Interface Testing', 'Input Validation', 'API Security'],
                    'tags' => ['interface-testing', 'input-validation'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Log Review Findings - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security log review shows repeated failed logins followed by a successful login. What does this likely indicate?',
                'options' => [
                    'Normal user behavior',
                    'Possible brute force attack',
                    'System maintenance',
                    'Network congestion',
                ],
                'correct_options' => ['Possible brute force attack'],
                'justifications' => [
                    'Incorrect. Multiple failures are suspicious.',
                    'Correct! This pattern suggests password guessing attempts.',
                    'Incorrect. Maintenance doesn\'t cause login failures.',
                    'Incorrect. Network issues cause timeouts, not auth failures.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Operational Testing Compliance',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Log Analysis', 'Attack Patterns', 'Brute Force'],
                    'tags' => ['log-analysis', 'attack-detection'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Compliance Testing Scope - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'During PCI DSS compliance testing, which area requires the most rigorous validation?',
                'options' => [
                    'Office decorations',
                    'Cardholder data protection',
                    'Employee lunch schedules',
                    'Parking lot size',
                ],
                'correct_options' => ['Cardholder data protection'],
                'justifications' => [
                    'Incorrect. Not relevant to PCI DSS.',
                    'Correct! PCI DSS focuses primarily on protecting payment card data.',
                    'Incorrect. Not a compliance concern.',
                    'Incorrect. Physical security is secondary to data protection.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Operational Testing Compliance',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['PCI DSS', 'Compliance Testing', 'Data Protection'],
                    'tags' => ['pci-dss', 'compliance'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Synthetic Transaction Design - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Designing synthetic transactions for a banking application. Which transactions best validate security controls?',
                'options' => [
                    'Only balance inquiries',
                    'Login, transfer with validation, and logout sequences',
                    'Random button clicks',
                    'Only failed login attempts',
                ],
                'correct_options' => ['Login, transfer with validation, and logout sequences'],
                'justifications' => [
                    'Incorrect. Too limited in scope.',
                    'Correct! This sequence tests authentication, authorization, and session management.',
                    'Incorrect. Random actions don\'t test specific controls.',
                    'Incorrect. Doesn\'t test successful flows.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Code Application Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Synthetic Transactions', 'Security Validation', 'Test Design'],
                    'tags' => ['synthetic-transactions', 'test-design'],
                    'estimated_time' => 135,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Advanced Penetration Testing - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A penetration test reveals domain admin access through Kerberoasting. What should be the primary remediation?',
                'options' => [
                    'Disable Kerberos entirely',
                    'Implement service account password policies and monitoring',
                    'Remove all service accounts',
                    'Ignore as false positive',
                ],
                'correct_options' => ['Implement service account password policies and monitoring'],
                'justifications' => [
                    'Incorrect. Kerberos is essential for AD.',
                    'Correct! Strong passwords and monitoring prevent Kerberoasting attacks.',
                    'Incorrect. Service accounts are necessary.',
                    'Incorrect. Kerberoasting is a real threat.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Vulnerability Penetration Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Kerberoasting', 'Active Directory', 'Remediation'],
                    'tags' => ['kerberoasting', 'ad-security'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Control Effectiveness - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How would you measure the effectiveness of a WAF (Web Application Firewall) implementation?',
                'options' => [
                    'Count of rules configured',
                    'Reduction in successful application attacks',
                    'Size of the WAF device',
                    'Number of alerts generated',
                ],
                'correct_options' => ['Reduction in successful application attacks'],
                'justifications' => [
                    'Incorrect. Rule count doesn\'t indicate effectiveness.',
                    'Correct! Effectiveness is measured by actual attack prevention.',
                    'Incorrect. Physical size is irrelevant.',
                    'Incorrect. Many alerts might indicate poor tuning.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Operational Testing Compliance',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['WAF', 'Control Effectiveness', 'Metrics'],
                    'tags' => ['waf', 'effectiveness-measurement'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Integrated Testing Strategy - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a comprehensive security testing program for a DevSecOps pipeline. What\'s the optimal test integration sequence?',
                'options' => [
                    'All tests at the end only',
                    'SAST in IDE → SCA in build → DAST in staging → Pen test pre-production',
                    'Random testing whenever convenient',
                    'Only manual testing in production',
                ],
                'correct_options' => ['SAST in IDE → SCA in build → DAST in staging → Pen test pre-production'],
                'justifications' => [
                    'Incorrect. Late testing is expensive to fix.',
                    'Correct! This sequence shifts security left while adding appropriate tests at each stage.',
                    'Incorrect. Random testing misses vulnerabilities.',
                    'Incorrect. Production testing is risky and late.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Code Application Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['DevSecOps', 'Testing Pipeline', 'Shift Left'],
                    'tags' => ['devsecops', 'pipeline-security'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Misuse Case Development - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Creating misuse cases for a cryptocurrency exchange. Which scenario would reveal the most critical vulnerabilities?',
                'options' => [
                    'User forgets password',
                    'Attacker manipulates order matching engine via race conditions',
                    'Slow page loading',
                    'Typos in user interface',
                ],
                'correct_options' => ['Attacker manipulates order matching engine via race conditions'],
                'justifications' => [
                    'Incorrect. Normal user error, not misuse.',
                    'Correct! This targets the critical trading engine with financial impact.',
                    'Incorrect. Performance issue, not security.',
                    'Incorrect. Cosmetic issue only.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Vulnerability Penetration Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Misuse Cases', 'Cryptocurrency Security', 'Critical Systems'],
                    'tags' => ['misuse-cases', 'crypto-security'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Add more questions to reach 100 total
        $additionalQuestions = [
            // Gray Box Testing - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'In gray box testing, what advantage do testers have over black box testing?',
                'options' => [
                    'Complete source code access',
                    'Partial knowledge of system architecture',
                    'No time constraints',
                    'Unlimited budget',
                ],
                'correct_options' => ['Partial knowledge of system architecture'],
                'justifications' => [
                    'Incorrect. That would be white box testing.',
                    'Correct! Gray box testers have limited internal knowledge.',
                    'Incorrect. Time constraints still apply.',
                    'Incorrect. Budget is independent of test type.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Vulnerability Penetration Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Gray Box Testing', 'Testing Methodologies', 'Partial Knowledge'],
                    'tags' => ['gray-box', 'testing-methods'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IAST Benefits - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What unique capability does IAST (Interactive Application Security Testing) provide?',
                'options' => [
                    'Cheaper than other methods',
                    'Real-time vulnerability detection during runtime',
                    'No false positives ever',
                    'Works without application access',
                ],
                'correct_options' => ['Real-time vulnerability detection during runtime'],
                'justifications' => [
                    'Incorrect. Cost varies by implementation.',
                    'Correct! IAST monitors applications during execution for real-time detection.',
                    'Incorrect. No tool eliminates all false positives.',
                    'Incorrect. IAST requires application instrumentation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Code Application Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['IAST', 'Runtime Testing', 'Real-time Detection'],
                    'tags' => ['iast', 'runtime-testing'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Regression Testing - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'After fixing a SQL injection vulnerability, what type of testing ensures the fix doesn\'t introduce new issues?',
                'options' => [
                    'Load testing only',
                    'Security regression testing',
                    'User acceptance testing',
                    'Color contrast testing',
                ],
                'correct_options' => ['Security regression testing'],
                'justifications' => [
                    'Incorrect. Load testing checks performance.',
                    'Correct! Security regression testing verifies fixes don\'t create new vulnerabilities.',
                    'Incorrect. UAT focuses on functionality.',
                    'Incorrect. Not relevant to security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Operational Testing Compliance',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Regression Testing', 'Security Fixes', 'Quality Assurance'],
                    'tags' => ['regression-testing', 'security-qa'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Container Security Testing - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Designing security tests for Kubernetes deployments. Which testing approach provides most comprehensive coverage?',
                'options' => [
                    'Only scan container images',
                    'Image scanning + runtime monitoring + network policies + RBAC testing',
                    'Manual code review only',
                    'Rely on cloud provider security',
                ],
                'correct_options' => ['Image scanning + runtime monitoring + network policies + RBAC testing'],
                'justifications' => [
                    'Incorrect. Images are just one component.',
                    'Correct! Comprehensive testing covers all Kubernetes security layers.',
                    'Incorrect. Containers need specialized testing.',
                    'Incorrect. Shared responsibility requires customer testing.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Code Application Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Container Security', 'Kubernetes', 'Cloud Native Testing'],
                    'tags' => ['container-security', 'kubernetes'],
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
        $testingTopics = [
            'Vulnerability Scanning Techniques',
            'Penetration Testing Methodologies',
            'Code Review Best Practices',
            'Dynamic Analysis Tools',
            'Security Test Automation',
            'Compliance Validation Methods',
            'Attack Simulation Techniques',
            'Security Metrics and KPIs',
            'Test Data Management',
            'Security Testing in CI/CD',
        ];

        for ($i = 0; $i < $remainingCount; $i++) {
            $difficultyId = $this->calculateDifficulty($i, $remainingCount);
            $bloomId = $this->mapBloomLevel($difficultyId);
            $topicIndex = $i % count($testingTopics);
            $topic = $testingTopics[$topicIndex];

            $questions[] = $this->generateTestingQuestion(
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

        $this->command->info('✓ Seeded '.count($questions).' questions for D6L2 Security Control Testing');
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
            'Vulnerability Penetration Testing',
            'Code Application Testing',
            'Operational Testing Compliance',
        ];

        return $codes[$index % count($codes)];
    }

    private function generateTestingQuestion($typeId, $topic, $difficulty, $bloom, $topicCode)
    {
        $scenarios = [
            1 => [ // Remember
                'content' => "What is the primary purpose of {$topic}?",
                'correct' => 'To identify and validate security vulnerabilities',
                'distractors' => [
                    'To increase system complexity',
                    'To slow down development',
                    'To replace security teams',
                ],
            ],
            2 => [ // Understand
                'content' => "How does {$topic} contribute to security posture?",
                'correct' => 'By proactively identifying weaknesses before attackers',
                'distractors' => [
                    'By making systems slower',
                    'By adding more passwords',
                    'By limiting functionality',
                ],
            ],
            3 => [ // Apply
                'content' => "When implementing {$topic}, what should be prioritized?",
                'correct' => 'Risk-based approach focusing on critical assets',
                'distractors' => [
                    'Testing everything equally',
                    'Only testing new features',
                    'Avoiding all testing',
                ],
            ],
            4 => [ // Analyze
                'content' => "Analyzing results from {$topic} reveals multiple findings. How should they be prioritized?",
                'correct' => 'By exploitability and business impact',
                'distractors' => [
                    'Alphabetically by system name',
                    'By discovery date only',
                    'Random selection',
                ],
            ],
            5 => [ // Evaluate
                'content' => "Evaluating the effectiveness of {$topic} implementation shows gaps. What metric best indicates improvement needs?",
                'correct' => 'Time to detect and remediate critical vulnerabilities',
                'distractors' => [
                    'Number of tests performed',
                    'Size of testing team',
                    'Cost of tools used',
                ],
            ],
            6 => [ // Create
                'content' => "Design a {$topic} strategy for a global financial institution. What is the most critical success factor?",
                'correct' => 'Continuous testing integrated with risk management',
                'distractors' => [
                    'One-time annual testing',
                    'Testing only public systems',
                    'Outsourcing all testing',
                ],
            ],
        ];

        $scenario = $scenarios[$bloom];
        $options = array_merge([$scenario['correct']], $scenario['distractors']);
        shuffle($options);
        $correctIndex = array_search($scenario['correct'], $options);

        $justifications = array_map(function ($option) use ($scenario) {
            return $option === $scenario['correct']
                ? 'Correct! This is the best approach for effective security testing.'
                : 'Incorrect. This approach would not effectively address security concerns.';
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
                'lesson' => 'Security Control Testing',
                'references' => [$topic, 'Security Testing', 'Control Validation'],
                'tags' => [strtolower(str_replace(' ', '-', $topic)), 'security-testing'],
                'estimated_time' => 45 + ($difficulty * 15),
                'real_world_relevance' => 'high',
            ]),
            'status' => 'draft',
        ];
    }
}
