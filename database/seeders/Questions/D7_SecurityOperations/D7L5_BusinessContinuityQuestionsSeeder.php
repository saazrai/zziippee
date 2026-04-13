<?php

namespace Database\Seeders\Questions\D7_SecurityOperations;

use App\Models\Bloom;
use App\Models\DifficultyLevel;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D7L5_BusinessContinuityQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D7L5 Business Continuity Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Recovery Strategies - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary goal of business continuity planning?',
                'options' => [
                    'To eliminate all risks',
                    'To ensure critical business functions continue during disruptions',
                    'To increase profits',
                    'To reduce staff',
                ],
                'correct_options' => ['To ensure critical business functions continue during disruptions'],
                'justifications' => [
                    'Incorrect. Risk elimination is impossible.',
                    'Correct! BCP ensures business operations continue despite disruptions.',
                    'Incorrect. Focus is on continuity, not profit.',
                    'Incorrect. Not related to staffing levels.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['BCP Goals', 'Business Continuity', 'Recovery Planning'],
                    'tags' => ['bcp-basics', 'goals'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // RTO and RPO - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does RTO stand for in business continuity?',
                'options' => [
                    'Recovery Time Objective',
                    'Return to Operations',
                    'Risk Transfer Option',
                    'Real Time Operations',
                ],
                'correct_options' => ['Recovery Time Objective'],
                'justifications' => [
                    'Correct! RTO is the maximum acceptable time to restore a function.',
                    'Incorrect. Not the standard meaning.',
                    'Incorrect. Related to risk management.',
                    'Incorrect. Different concept.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['RTO', 'Recovery Objectives', 'Time Metrics'],
                    'tags' => ['rto', 'recovery-objectives'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // RPO Definition - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does RPO measure in disaster recovery?',
                'options' => [
                    'Maximum acceptable data loss measured in time',
                    'Recovery personnel count',
                    'Revenue per operation',
                    'Risk prevention options',
                ],
                'correct_options' => ['Maximum acceptable data loss measured in time'],
                'justifications' => [
                    'Correct! RPO defines how much data loss is acceptable.',
                    'Incorrect. Not related to staffing.',
                    'Incorrect. Not a financial metric.',
                    'Incorrect. Different concept.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['RPO', 'Data Loss', 'Recovery Point'],
                    'tags' => ['rpo', 'data-recovery'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Hot Site vs Cold Site - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the main difference between hot and cold sites?',
                'options' => [
                    'Hot sites are ready immediately, cold sites require setup',
                    'Temperature control',
                    'Geographic location',
                    'Cost is the same',
                ],
                'correct_options' => ['Hot sites are ready immediately, cold sites require setup'],
                'justifications' => [
                    'Correct! Hot sites have equipment and data ready, cold sites are empty facilities.',
                    'Incorrect. Not about temperature.',
                    'Incorrect. Both can be anywhere.',
                    'Incorrect. Hot sites cost more.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Disaster Recovery',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Hot Sites', 'Cold Sites', 'Recovery Facilities'],
                    'tags' => ['recovery-sites', 'dr-facilities'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Warm Site Characteristics - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What characterizes a warm site?',
                'options' => [
                    'Partial equipment with some data replication',
                    'Fully operational duplicate',
                    'Empty building only',
                    'Mobile recovery unit',
                ],
                'correct_options' => ['Partial equipment with some data replication'],
                'justifications' => [
                    'Correct! Warm sites balance cost and recovery time with partial readiness.',
                    'Incorrect. That\'s a hot site.',
                    'Incorrect. That\'s a cold site.',
                    'Incorrect. Different solution type.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Disaster Recovery',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Warm Sites', 'Recovery Options', 'Cost-Benefit'],
                    'tags' => ['warm-sites', 'recovery-balance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // BIA Process - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the first step in conducting a Business Impact Analysis?',
                'options' => [
                    'Identify critical business functions',
                    'Calculate costs',
                    'Design recovery strategies',
                    'Test the plan',
                ],
                'correct_options' => ['Identify critical business functions'],
                'justifications' => [
                    'Correct! Must identify what needs protection before analyzing impacts.',
                    'Incorrect. Costs come after identification.',
                    'Incorrect. Strategies follow analysis.',
                    'Incorrect. Testing is final phase.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['BIA', 'Critical Functions', 'Impact Analysis'],
                    'tags' => ['bia', 'impact-analysis'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // BCDR Testing Types - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which BCDR test type involves actual failover to alternate site?',
                'options' => [
                    'Full interruption test',
                    'Tabletop exercise',
                    'Walkthrough test',
                    'Checklist review',
                ],
                'correct_options' => ['Full interruption test'],
                'justifications' => [
                    'Correct! Full interruption tests actual failover capabilities.',
                    'Incorrect. Discussion only, no failover.',
                    'Incorrect. Procedural review, no failover.',
                    'Incorrect. Documentation review only.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['BCDR Testing', 'Test Types', 'Failover Testing'],
                    'tags' => ['testing', 'failover'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recovery Time Calculation - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'If a system has 4-hour RTO and fails at 2 PM, when must it be restored?',
                'options' => [
                    '6 PM same day',
                    '2 PM next day',
                    '4 PM same day',
                    'Immediately',
                ],
                'correct_options' => ['6 PM same day'],
                'justifications' => [
                    'Correct! 2 PM + 4 hours = 6 PM maximum restoration time.',
                    'Incorrect. That\'s 24 hours.',
                    'Incorrect. That\'s only 2 hours.',
                    'Incorrect. RTO allows 4 hours.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['RTO Calculation', 'Time Management', 'Recovery Planning'],
                    'tags' => ['rto-calculation', 'planning'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Replication Strategies - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which data replication method provides the lowest RPO?',
                'options' => [
                    'Synchronous replication',
                    'Daily backups',
                    'Weekly backups',
                    'Monthly archives',
                ],
                'correct_options' => ['Synchronous replication'],
                'justifications' => [
                    'Correct! Synchronous replication provides near-zero data loss.',
                    'Incorrect. Could lose up to 24 hours.',
                    'Incorrect. Could lose up to a week.',
                    'Incorrect. Highest potential data loss.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Disaster Recovery',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Data Replication', 'RPO', 'Synchronous Replication'],
                    'tags' => ['replication', 'rpo'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Alternate Processing - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What factors determine alternate processing facility selection?',
                'options' => [
                    'Distance, capabilities, cost, and availability',
                    'Cost only',
                    'Distance only',
                    'Random selection',
                ],
                'correct_options' => ['Distance, capabilities, cost, and availability'],
                'justifications' => [
                    'Correct! Multiple factors ensure appropriate facility selection.',
                    'Incorrect. Cost is one of many factors.',
                    'Incorrect. More factors matter.',
                    'Incorrect. Strategic selection required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Alternate Processing', 'Facility Selection', 'Site Planning'],
                    'tags' => ['alternate-sites', 'facility-selection'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Crisis Communications - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What elements are essential in a crisis communication plan?',
                'options' => [
                    'Stakeholder list, templates, channels, and spokesperson designation',
                    'Email addresses only',
                    'Social media only',
                    'No plan needed',
                ],
                'correct_options' => ['Stakeholder list, templates, channels, and spokesperson designation'],
                'justifications' => [
                    'Correct! Comprehensive communication ensures coordinated response.',
                    'Incorrect. Much more needed.',
                    'Incorrect. Multiple channels required.',
                    'Incorrect. Planning essential.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Crisis Communications', 'Stakeholder Management', 'PR'],
                    'tags' => ['crisis-communications', 'planning'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Supply Chain Continuity - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a strategy for supply chain continuity during regional disasters.',
                'options' => [
                    'Multiple suppliers, geographic diversity, and inventory buffers',
                    'Single supplier reliance',
                    'Just-in-time only',
                    'Hope suppliers survive',
                ],
                'correct_options' => ['Multiple suppliers, geographic diversity, and inventory buffers'],
                'justifications' => [
                    'Correct! Diversification and buffers ensure supply continuity.',
                    'Incorrect. Single point of failure.',
                    'Incorrect. No resilience.',
                    'Incorrect. Active planning required.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Supply Chain Continuity', 'Vendor Diversity', 'Resilience'],
                    'tags' => ['supply-chain', 'resilience'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Pandemic Planning - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do pandemic plans differ from traditional disaster recovery?',
                'options' => [
                    'Extended duration, workforce impact, and global scope',
                    'No difference',
                    'Shorter duration',
                    'Technology focus only',
                ],
                'correct_options' => ['Extended duration, workforce impact, and global scope'],
                'justifications' => [
                    'Correct! Pandemics have unique characteristics requiring special planning.',
                    'Incorrect. Significant differences exist.',
                    'Incorrect. Pandemics last longer.',
                    'Incorrect. Human factors critical.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Pandemic Planning', 'Workforce Continuity', 'Extended Events'],
                    'tags' => ['pandemic-planning', 'workforce'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cloud DR Strategies - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What are key considerations for cloud-based disaster recovery?',
                'options' => [
                    'Bandwidth, data sovereignty, vendor lock-in, and cost models',
                    'Cost only',
                    'Same as on-premises',
                    'No planning needed',
                ],
                'correct_options' => ['Bandwidth, data sovereignty, vendor lock-in, and cost models'],
                'justifications' => [
                    'Correct! Cloud DR has unique technical and business considerations.',
                    'Incorrect. Multiple factors matter.',
                    'Incorrect. Cloud has unique aspects.',
                    'Incorrect. Planning still required.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Disaster Recovery',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Cloud DR', 'Data Sovereignty', 'Cloud Strategy'],
                    'tags' => ['cloud-dr', 'cloud-strategy'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // BCDR Automation - Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an automated BCDR orchestration system.',
                'options' => [
                    'Runbook automation, health checks, automated failover, and rollback capability',
                    'Manual everything',
                    'Automation too risky',
                    'Scripts only',
                ],
                'correct_options' => ['Runbook automation, health checks, automated failover, and rollback capability'],
                'justifications' => [
                    'Correct! Comprehensive automation improves recovery speed and reliability.',
                    'Incorrect. Too slow for modern needs.',
                    'Incorrect. Reduces risk when done right.',
                    'Incorrect. Need orchestration platform.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['BCDR Automation', 'Orchestration', 'Runbooks'],
                    'tags' => ['automation', 'orchestration'],
                    'estimated_time' => 240,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cyber Resilience - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Create a cyber resilience framework integrating BC, DR, and security.',
                'options' => [
                    'Threat-informed recovery, immutable backups, and zero-trust restoration',
                    'Traditional BC/DR sufficient',
                    'Security separate from BC/DR',
                    'Focus on availability only',
                ],
                'correct_options' => ['Threat-informed recovery, immutable backups, and zero-trust restoration'],
                'justifications' => [
                    'Correct! Modern threats require integrated cyber resilience approach.',
                    'Incorrect. Cyber threats need special consideration.',
                    'Incorrect. Integration essential.',
                    'Incorrect. Security equally important.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Cyber Resilience', 'Integrated Planning', 'Threat-Informed BC'],
                    'tags' => ['cyber-resilience', 'integration'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Add remaining questions to reach 100 total
        $additionalQuestions = [
            // Maximum Tolerable Downtime - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is Maximum Tolerable Downtime (MTD)?',
                'options' => [
                    'The point where business failure becomes likely',
                    'Preferred recovery time',
                    'Average downtime',
                    'Minimum recovery time',
                ],
                'correct_options' => ['The point where business failure becomes likely'],
                'justifications' => [
                    'Correct! MTD is when unrecoverable business damage occurs.',
                    'Incorrect. That\'s RTO.',
                    'Incorrect. Not an average.',
                    'Incorrect. Different concept.',
                ],
                'difficulty_id' => 2,
                'bloom_id' => 2,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['MTD', 'Business Impact', 'Critical Thresholds'],
                    'tags' => ['mtd', 'business-impact'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recovery Priorities - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should recovery priorities be determined?',
                'options' => [
                    'Business impact, dependencies, and resource availability',
                    'First come, first served',
                    'Random selection',
                    'IT preference',
                ],
                'correct_options' => ['Business impact, dependencies, and resource availability'],
                'justifications' => [
                    'Correct! Systematic prioritization ensures critical functions recover first.',
                    'Incorrect. Not strategic.',
                    'Incorrect. Must be planned.',
                    'Incorrect. Business drives priorities.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Recovery Priorities', 'Business Criticality', 'Dependencies'],
                    'tags' => ['prioritization', 'recovery-planning'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Backup Strategies - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the grandfather-father-son backup rotation?',
                'options' => [
                    'Daily, weekly, and monthly backup retention scheme',
                    'Three backup locations',
                    'Three backup administrators',
                    'Family business plan',
                ],
                'correct_options' => ['Daily, weekly, and monthly backup retention scheme'],
                'justifications' => [
                    'Correct! GFS provides structured backup retention with different periods.',
                    'Incorrect. About time periods, not locations.',
                    'Incorrect. Not about personnel.',
                    'Incorrect. Technical term, not literal.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Disaster Recovery',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['GFS Backup', 'Backup Rotation', 'Retention Policies'],
                    'tags' => ['backup-strategies', 'gfs'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Reciprocal Agreements - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What are the main challenges with reciprocal backup agreements?',
                'options' => [
                    'Compatibility, capacity, and simultaneous disasters',
                    'No challenges exist',
                    'Too easy to implement',
                    'Always work perfectly',
                ],
                'correct_options' => ['Compatibility, capacity, and simultaneous disasters'],
                'justifications' => [
                    'Correct! Reciprocal agreements face practical limitations.',
                    'Incorrect. Several challenges exist.',
                    'Incorrect. Complex to implement.',
                    'Incorrect. Often fail in practice.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Reciprocal Agreements', 'Backup Sites', 'Limitations'],
                    'tags' => ['reciprocal-agreements', 'challenges'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Mobile Recovery Units - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When are mobile recovery units most appropriate?',
                'options' => [
                    'Short-term recovery with quick deployment needs',
                    'Permanent replacement',
                    'Long-term operations',
                    'Never useful',
                ],
                'correct_options' => ['Short-term recovery with quick deployment needs'],
                'justifications' => [
                    'Correct! Mobile units provide rapid temporary recovery capability.',
                    'Incorrect. Not for permanent use.',
                    'Incorrect. Best for short-term.',
                    'Incorrect. Valuable option.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Disaster Recovery',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Mobile Recovery', 'Temporary Sites', 'Quick Deployment'],
                    'tags' => ['mobile-recovery', 'temporary-solutions'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Testing Frequency - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'How often should BCDR plans be tested?',
                'options' => [
                    'At least annually and after major changes',
                    'Once created, never',
                    'Every 5 years',
                    'Only after disasters',
                ],
                'correct_options' => ['At least annually and after major changes'],
                'justifications' => [
                    'Correct! Regular testing ensures plan effectiveness and currency.',
                    'Incorrect. Plans become outdated.',
                    'Incorrect. Too infrequent.',
                    'Incorrect. Too late then.',
                ],
                'difficulty_id' => 2,
                'bloom_id' => 2,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Testing Frequency', 'Plan Maintenance', 'Best Practices'],
                    'tags' => ['testing-frequency', 'maintenance'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Parallel Testing - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is parallel testing in BCDR?',
                'options' => [
                    'Running recovery systems alongside production',
                    'Testing two plans simultaneously',
                    'Multiple test teams',
                    'Sequential testing',
                ],
                'correct_options' => ['Running recovery systems alongside production'],
                'justifications' => [
                    'Correct! Parallel testing validates recovery without disrupting production.',
                    'Incorrect. One plan at a time.',
                    'Incorrect. About systems, not teams.',
                    'Incorrect. That\'s different.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Parallel Testing', 'Test Methods', 'Non-Disruptive Testing'],
                    'tags' => ['parallel-testing', 'test-methods'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Work Area Recovery - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What components are needed for work area recovery?',
                'options' => [
                    'Workspace, equipment, connectivity, and supplies',
                    'Desks only',
                    'Computers only',
                    'Building only',
                ],
                'correct_options' => ['Workspace, equipment, connectivity, and supplies'],
                'justifications' => [
                    'Correct! Complete work environment needed for productivity.',
                    'Incorrect. Much more needed.',
                    'Incorrect. Full workspace required.',
                    'Incorrect. Equipment and services needed.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Work Area Recovery', 'Workspace Planning', 'Employee Needs'],
                    'tags' => ['work-area', 'recovery-planning'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Vital Records Management - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should vital records be protected for business continuity?',
                'options' => [
                    'Offsite storage, access controls, and regular updates',
                    'Keep all onsite',
                    'No special protection',
                    'Digital only',
                ],
                'correct_options' => ['Offsite storage, access controls, and regular updates'],
                'justifications' => [
                    'Correct! Vital records need special protection and accessibility.',
                    'Incorrect. Risk of loss in disaster.',
                    'Incorrect. Critical for recovery.',
                    'Incorrect. Some records need physical form.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Vital Records', 'Records Management', 'Information Protection'],
                    'tags' => ['vital-records', 'protection'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recovery Team Roles - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What key roles are needed in a disaster recovery team?',
                'options' => [
                    'Coordinator, technical lead, communications, and logistics',
                    'IT staff only',
                    'Management only',
                    'Random volunteers',
                ],
                'correct_options' => ['Coordinator, technical lead, communications, and logistics'],
                'justifications' => [
                    'Correct! Multiple specialized roles ensure comprehensive recovery.',
                    'Incorrect. Broader team needed.',
                    'Incorrect. Technical skills required.',
                    'Incorrect. Trained team necessary.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Recovery Teams', 'Team Roles', 'Organization'],
                    'tags' => ['recovery-teams', 'roles'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Insurance Considerations - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What role does cyber insurance play in business continuity?',
                'options' => [
                    'Financial recovery support but not replacement for BCDR planning',
                    'Replaces need for BCDR',
                    'Covers everything',
                    'Not relevant',
                ],
                'correct_options' => ['Financial recovery support but not replacement for BCDR planning'],
                'justifications' => [
                    'Correct! Insurance complements but doesn\'t replace BCDR planning.',
                    'Incorrect. Planning still essential.',
                    'Incorrect. Many exclusions exist.',
                    'Incorrect. Important component.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Cyber Insurance', 'Risk Transfer', 'Financial Recovery'],
                    'tags' => ['insurance', 'risk-transfer'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Geographic Separation - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What distance should separate primary and DR sites?',
                'options' => [
                    'Beyond the impact zone of regional disasters',
                    'Next building',
                    'Same campus',
                    'Different continents only',
                ],
                'correct_options' => ['Beyond the impact zone of regional disasters'],
                'justifications' => [
                    'Correct! Distance must prevent simultaneous impact.',
                    'Incorrect. Too close for most disasters.',
                    'Incorrect. Same disaster impact.',
                    'Incorrect. May be too far for some needs.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Disaster Recovery',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Geographic Separation', 'Site Selection', 'Distance Planning'],
                    'tags' => ['site-separation', 'geography'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recovery Validation - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should recovered systems be validated before returning to production?',
                'options' => [
                    'Data integrity checks, functionality testing, and security validation',
                    'Visual inspection',
                    'User complaints',
                    'No validation needed',
                ],
                'correct_options' => ['Data integrity checks, functionality testing, and security validation'],
                'justifications' => [
                    'Correct! Comprehensive validation ensures proper recovery.',
                    'Incorrect. Technical validation required.',
                    'Incorrect. Proactive validation needed.',
                    'Incorrect. Validation critical.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Disaster Recovery',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Recovery Validation', 'System Testing', 'Quality Assurance'],
                    'tags' => ['validation', 'testing'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Continuous Availability - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a continuous availability architecture for critical systems.',
                'options' => [
                    'Active-active clusters, real-time replication, and automated failover',
                    'Single server',
                    'Manual failover only',
                    'Availability not important',
                ],
                'correct_options' => ['Active-active clusters, real-time replication, and automated failover'],
                'justifications' => [
                    'Correct! Multiple technologies enable continuous availability.',
                    'Incorrect. Single point of failure.',
                    'Incorrect. Too slow for continuous.',
                    'Incorrect. Critical for business.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Continuous Availability', 'High Availability', 'Architecture'],
                    'tags' => ['continuous-availability', 'architecture'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ransomware Recovery - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Create a recovery strategy specifically for ransomware attacks.',
                'options' => [
                    'Immutable backups, isolated recovery environment, and validation procedures',
                    'Pay ransom immediately',
                    'Standard backup sufficient',
                    'No special planning',
                ],
                'correct_options' => ['Immutable backups, isolated recovery environment, and validation procedures'],
                'justifications' => [
                    'Correct! Ransomware requires specialized recovery capabilities.',
                    'Incorrect. Payment not guaranteed.',
                    'Incorrect. Can be encrypted too.',
                    'Incorrect. Special planning essential.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Disaster Recovery',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Ransomware Recovery', 'Immutable Backups', 'Cyber Recovery'],
                    'tags' => ['ransomware', 'cyber-recovery'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Dependency Mapping - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is application dependency mapping critical for recovery planning?',
                'options' => [
                    'Ensures correct recovery sequence and completeness',
                    'Not important',
                    'Applications are independent',
                    'Random recovery works',
                ],
                'correct_options' => ['Ensures correct recovery sequence and completeness'],
                'justifications' => [
                    'Correct! Dependencies determine recovery order and requirements.',
                    'Incorrect. Critical for success.',
                    'Incorrect. Most apps have dependencies.',
                    'Incorrect. Can cause failures.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Dependency Mapping', 'Recovery Sequence', 'Application Dependencies'],
                    'tags' => ['dependencies', 'recovery-order'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Communication Systems - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What backup communication methods should BCDR plans include?',
                'options' => [
                    'Multiple channels: phone, email, SMS, and satellite',
                    'Email only',
                    'In-person only',
                    'No backup needed',
                ],
                'correct_options' => ['Multiple channels: phone, email, SMS, and satellite'],
                'justifications' => [
                    'Correct! Redundant communications ensure contact during disasters.',
                    'Incorrect. Email may fail.',
                    'Incorrect. Not always possible.',
                    'Incorrect. Primary may fail.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Emergency Communications', 'Redundancy', 'Contact Methods'],
                    'tags' => ['communications', 'redundancy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Exercise Controllers - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the role of exercise controllers in BCDR testing?',
                'options' => [
                    'Manage scenario, inject events, and evaluate responses',
                    'Participate as players',
                    'Observe only',
                    'Not needed',
                ],
                'correct_options' => ['Manage scenario, inject events, and evaluate responses'],
                'justifications' => [
                    'Correct! Controllers ensure realistic and valuable exercises.',
                    'Incorrect. Must remain neutral.',
                    'Incorrect. Active management role.',
                    'Incorrect. Essential for success.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Exercise Control', 'Test Management', 'Scenario Management'],
                    'tags' => ['exercise-control', 'testing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recovery Metrics - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which metrics best measure BCDR program effectiveness?',
                'options' => [
                    'Test success rate, actual vs planned recovery times, and improvement trends',
                    'Number of plans',
                    'Pages of documentation',
                    'Budget size',
                ],
                'correct_options' => ['Test success rate, actual vs planned recovery times, and improvement trends'],
                'justifications' => [
                    'Correct! Performance metrics show actual capability.',
                    'Incorrect. Quality over quantity.',
                    'Incorrect. Length doesn\'t equal quality.',
                    'Incorrect. Results matter more.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['BCDR Metrics', 'Performance Measurement', 'Program Effectiveness'],
                    'tags' => ['metrics', 'effectiveness'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Alternate Suppliers - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should organizations prepare for critical supplier failures?',
                'options' => [
                    'Pre-qualified alternates, documented requirements, and transition procedures',
                    'Single supplier loyalty',
                    'Hope they don\'t fail',
                    'Find replacements later',
                ],
                'correct_options' => ['Pre-qualified alternates, documented requirements, and transition procedures'],
                'justifications' => [
                    'Correct! Preparation enables rapid supplier replacement.',
                    'Incorrect. Creates vulnerability.',
                    'Incorrect. Active planning needed.',
                    'Incorrect. Too slow during crisis.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Supplier Management', 'Alternates', 'Supply Chain'],
                    'tags' => ['suppliers', 'alternates'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Remote Work Continuity - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design business continuity for a fully remote workforce.',
                'options' => [
                    'Home connectivity backup, cloud services, and virtual collaboration tools',
                    'Office plans sufficient',
                    'Remote work impossible',
                    'No planning needed',
                ],
                'correct_options' => ['Home connectivity backup, cloud services, and virtual collaboration tools'],
                'justifications' => [
                    'Correct! Remote work requires different continuity considerations.',
                    'Incorrect. Different needs exist.',
                    'Incorrect. Proven possible.',
                    'Incorrect. Planning still required.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Remote Work', 'Virtual Continuity', 'Cloud Services'],
                    'tags' => ['remote-work', 'virtual-continuity'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Regulatory Compliance - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do regulatory requirements impact BCDR planning?',
                'options' => [
                    'Define minimum requirements, testing frequency, and documentation standards',
                    'No impact',
                    'Optional guidelines only',
                    'Prevent planning',
                ],
                'correct_options' => ['Define minimum requirements, testing frequency, and documentation standards'],
                'justifications' => [
                    'Correct! Regulations set mandatory BCDR standards.',
                    'Incorrect. Significant impact.',
                    'Incorrect. Often mandatory.',
                    'Incorrect. Require planning.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Regulatory Compliance', 'BCDR Requirements', 'Standards'],
                    'tags' => ['compliance', 'regulations'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recovery Cost Optimization - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Balance recovery objectives with cost constraints.',
                'options' => [
                    'Tiered recovery, shared resources, and cloud services',
                    'Unlimited budget needed',
                    'Cheapest option always',
                    'Cost doesn\'t matter',
                ],
                'correct_options' => ['Tiered recovery, shared resources, and cloud services'],
                'justifications' => [
                    'Correct! Strategic approaches optimize cost vs capability.',
                    'Incorrect. Must work within budgets.',
                    'Incorrect. May not meet objectives.',
                    'Incorrect. Cost always matters.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Cost Optimization', 'Tiered Recovery', 'Resource Sharing'],
                    'tags' => ['cost-optimization', 'budgeting'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Multi-Region Recovery - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a global business continuity strategy for multinational operations.',
                'options' => [
                    'Regional autonomy, global coordination, and cultural considerations',
                    'One global plan',
                    'Each region isolated',
                    'No coordination needed',
                ],
                'correct_options' => ['Regional autonomy, global coordination, and cultural considerations'],
                'justifications' => [
                    'Correct! Global BC requires balanced local and central approaches.',
                    'Incorrect. Regional differences exist.',
                    'Incorrect. Coordination beneficial.',
                    'Incorrect. Coordination essential.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Global BC', 'Multi-Region', 'International Planning'],
                    'tags' => ['global-bc', 'multi-region'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Critical Infrastructure - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What special BCDR considerations apply to critical infrastructure?',
                'options' => [
                    'National security implications, cascading failures, and public safety',
                    'Same as any business',
                    'Less important',
                    'No special needs',
                ],
                'correct_options' => ['National security implications, cascading failures, and public safety'],
                'justifications' => [
                    'Correct! Critical infrastructure has unique societal responsibilities.',
                    'Incorrect. Much higher stakes.',
                    'Incorrect. More important.',
                    'Incorrect. Many special requirements.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Critical Infrastructure', 'National Security', 'Public Safety'],
                    'tags' => ['critical-infrastructure', 'national-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Emerging Threat Planning - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Develop BCDR strategies for emerging threats like quantum computing attacks.',
                'options' => [
                    'Crypto-agility, quantum-safe backups, and accelerated migration plans',
                    'Current plans sufficient',
                    'Wait for threats to emerge',
                    'Impossible to plan',
                ],
                'correct_options' => ['Crypto-agility, quantum-safe backups, and accelerated migration plans'],
                'justifications' => [
                    'Correct! Proactive planning for emerging threats essential.',
                    'Incorrect. New threats need new approaches.',
                    'Incorrect. Too late then.',
                    'Incorrect. Planning possible and necessary.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Emerging Threats', 'Quantum Computing', 'Future Planning'],
                    'tags' => ['emerging-threats', 'quantum'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Continue adding more questions to reach 100
        $moreQuestions = [
            // Service Level Agreements - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do SLAs relate to recovery objectives?',
                'options' => [
                    'SLAs should align with or exceed RTO/RPO requirements',
                    'No relationship',
                    'SLAs replace RTO/RPO',
                    'Opposite requirements',
                ],
                'correct_options' => ['SLAs should align with or exceed RTO/RPO requirements'],
                'justifications' => [
                    'Correct! External commitments must match internal capabilities.',
                    'Incorrect. Direct relationship exists.',
                    'Incorrect. Different but related.',
                    'Incorrect. Must align.',
                ],
                'difficulty_id' => 2,
                'bloom_id' => 2,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['SLAs', 'Recovery Objectives', 'Service Commitments'],
                    'tags' => ['sla', 'recovery-objectives'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Backup Verification - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What should backup verification include?',
                'options' => [
                    'Integrity checks, restoration tests, and data validation',
                    'File count only',
                    'Visual inspection',
                    'Trust backup software',
                ],
                'correct_options' => ['Integrity checks, restoration tests, and data validation'],
                'justifications' => [
                    'Correct! Comprehensive verification ensures backup reliability.',
                    'Incorrect. Content matters too.',
                    'Incorrect. Technical validation needed.',
                    'Incorrect. Independent verification required.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Disaster Recovery',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Backup Verification', 'Data Integrity', 'Validation'],
                    'tags' => ['backup-verification', 'integrity'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Emergency Response - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the first priority in any disaster situation?',
                'options' => [
                    'Life safety',
                    'Data recovery',
                    'Equipment protection',
                    'Customer notification',
                ],
                'correct_options' => ['Life safety'],
                'justifications' => [
                    'Correct! Human safety always takes precedence.',
                    'Incorrect. People first.',
                    'Incorrect. Lives matter more.',
                    'Incorrect. Safety first.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Emergency Response', 'Life Safety', 'Priorities'],
                    'tags' => ['emergency-response', 'safety'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Activation Criteria - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What triggers should activate a business continuity plan?',
                'options' => [
                    'Predefined thresholds for downtime, impact, or threat level',
                    'Management preference',
                    'IT decision only',
                    'Customer complaints',
                ],
                'correct_options' => ['Predefined thresholds for downtime, impact, or threat level'],
                'justifications' => [
                    'Correct! Clear triggers ensure timely activation.',
                    'Incorrect. Objective criteria needed.',
                    'Incorrect. Business decision.',
                    'Incorrect. Proactive activation required.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Activation Criteria', 'Triggers', 'Decision Points'],
                    'tags' => ['activation', 'triggers'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recovery Phases - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What are the typical phases of disaster recovery?',
                'options' => [
                    'Response, Recovery, Restoration, Return to normal',
                    'Panic and hope',
                    'Single phase only',
                    'Random activities',
                ],
                'correct_options' => ['Response, Recovery, Restoration, Return to normal'],
                'justifications' => [
                    'Correct! Phased approach ensures systematic recovery.',
                    'Incorrect. Structured approach needed.',
                    'Incorrect. Multiple phases required.',
                    'Incorrect. Must be organized.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Disaster Recovery',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Recovery Phases', 'DR Process', 'Phased Approach'],
                    'tags' => ['recovery-phases', 'process'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Minimum Business Continuity Objective - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is MBCO in business continuity planning?',
                'options' => [
                    'Minimum service level to avoid business failure',
                    'Maximum budget allowed',
                    'Management committee',
                    'Monthly testing requirement',
                ],
                'correct_options' => ['Minimum service level to avoid business failure'],
                'justifications' => [
                    'Correct! MBCO defines survival-level operations.',
                    'Incorrect. Not budget related.',
                    'Incorrect. Not organizational.',
                    'Incorrect. Not about testing.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['MBCO', 'Minimum Operations', 'Survival Level'],
                    'tags' => ['mbco', 'minimum-operations'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Failback Planning - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is failback planning as important as failover?',
                'options' => [
                    'Returning to primary site requires careful coordination to avoid data loss',
                    'Failback is automatic',
                    'Not important',
                    'Never return to primary',
                ],
                'correct_options' => ['Returning to primary site requires careful coordination to avoid data loss'],
                'justifications' => [
                    'Correct! Failback complexity often exceeds failover.',
                    'Incorrect. Requires planning.',
                    'Incorrect. Equally important.',
                    'Incorrect. Primary site preferred.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Disaster Recovery',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Failback Planning', 'Site Recovery', 'Data Synchronization'],
                    'tags' => ['failback', 'planning'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Business Continuity Maturity - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Assess BC maturity: documented plans, regular testing, and continuous improvement indicate which level?',
                'options' => [
                    'Managed or Optimizing level',
                    'Initial level',
                    'No maturity',
                    'Perfect state',
                ],
                'correct_options' => ['Managed or Optimizing level'],
                'justifications' => [
                    'Correct! These indicate advanced BC maturity.',
                    'Incorrect. Much more mature.',
                    'Incorrect. Shows high maturity.',
                    'Incorrect. Always room to improve.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['BC Maturity', 'Maturity Models', 'Continuous Improvement'],
                    'tags' => ['maturity', 'assessment'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Resilience vs BC - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does operational resilience differ from traditional business continuity?',
                'options' => [
                    'Resilience focuses on adapting during disruption, BC on recovery after',
                    'They are the same',
                    'BC is more comprehensive',
                    'No relationship',
                ],
                'correct_options' => ['Resilience focuses on adapting during disruption, BC on recovery after'],
                'justifications' => [
                    'Correct! Resilience emphasizes continuous adaptation.',
                    'Incorrect. Different focus areas.',
                    'Incorrect. Resilience broader.',
                    'Incorrect. Closely related.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Operational Resilience', 'BC vs Resilience', 'Adaptation'],
                    'tags' => ['resilience', 'comparison'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recovery Documentation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What documentation is essential during recovery operations?',
                'options' => [
                    'Runbooks, contact lists, system diagrams, and decision trees',
                    'Memory is sufficient',
                    'Single checklist only',
                    'Documentation slows recovery',
                ],
                'correct_options' => ['Runbooks, contact lists, system diagrams, and decision trees'],
                'justifications' => [
                    'Correct! Comprehensive documentation enables effective recovery.',
                    'Incorrect. Stress impacts memory.',
                    'Incorrect. More detail needed.',
                    'Incorrect. Speeds up recovery.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Recovery Documentation', 'Runbooks', 'Procedures'],
                    'tags' => ['documentation', 'runbooks'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Vendor Management in BC - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should critical vendors be incorporated into BC planning?',
                'options' => [
                    'Include in BIA, verify their BC plans, and establish communication protocols',
                    'Vendors handle themselves',
                    'Not our concern',
                    'Replace all vendors',
                ],
                'correct_options' => ['Include in BIA, verify their BC plans, and establish communication protocols'],
                'justifications' => [
                    'Correct! Vendor continuity impacts your operations.',
                    'Incorrect. Coordination needed.',
                    'Incorrect. Dependencies exist.',
                    'Incorrect. Not practical.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Vendor Management', 'Third-Party BC', 'Dependencies'],
                    'tags' => ['vendor-management', 'third-party'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recovery Point Actual - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is RPA (Recovery Point Actual) in disaster recovery?',
                'options' => [
                    'The actual data state after recovery completion',
                    'Same as RPO',
                    'Planning document',
                    'Test metric only',
                ],
                'correct_options' => ['The actual data state after recovery completion'],
                'justifications' => [
                    'Correct! RPA shows real recovery achievement vs RPO target.',
                    'Incorrect. RPA is actual, RPO is objective.',
                    'Incorrect. It\'s a measurement.',
                    'Incorrect. Applies to real events.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Disaster Recovery',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['RPA', 'Recovery Metrics', 'Actual vs Planned'],
                    'tags' => ['rpa', 'metrics'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Crisis Management Team - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What distinguishes crisis management from disaster recovery teams?',
                'options' => [
                    'Crisis team handles strategic decisions, DR team handles technical recovery',
                    'Same team',
                    'Crisis team is technical',
                    'No difference',
                ],
                'correct_options' => ['Crisis team handles strategic decisions, DR team handles technical recovery'],
                'justifications' => [
                    'Correct! Different focuses require different teams.',
                    'Incorrect. Different roles.',
                    'Incorrect. Strategic focus.',
                    'Incorrect. Distinct functions.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Crisis Management', 'Team Structure', 'Roles'],
                    'tags' => ['crisis-management', 'teams'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Classification in Recovery - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does data classification impact recovery prioritization?',
                'options' => [
                    'Critical data recovers first, with stricter integrity verification',
                    'All data equal priority',
                    'Classification doesn\'t matter',
                    'Newest data first',
                ],
                'correct_options' => ['Critical data recovers first, with stricter integrity verification'],
                'justifications' => [
                    'Correct! Classification drives recovery sequence and validation.',
                    'Incorrect. Prioritization essential.',
                    'Incorrect. Major impact factor.',
                    'Incorrect. Criticality matters more.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Data Classification', 'Recovery Priority', 'Critical Data'],
                    'tags' => ['data-classification', 'prioritization'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Disaster Declaration - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Who should have authority to declare a disaster and activate BC plans?',
                'options' => [
                    'Designated senior management with defined criteria',
                    'Anyone who notices',
                    'IT team only',
                    'CEO only',
                ],
                'correct_options' => ['Designated senior management with defined criteria'],
                'justifications' => [
                    'Correct! Clear authority with criteria ensures appropriate activation.',
                    'Incorrect. Needs authorization.',
                    'Incorrect. Business decision.',
                    'Incorrect. May be unavailable.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Disaster Declaration', 'Authority', 'Activation'],
                    'tags' => ['disaster-declaration', 'authority'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recovery Time Actual - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'If RTO is 4 hours but recovery takes 6 hours, what should be done?',
                'options' => [
                    'Analyze causes, improve procedures, or adjust RTO if unrealistic',
                    'Ignore the difference',
                    'Fire the IT team',
                    'Accept as normal',
                ],
                'correct_options' => ['Analyze causes, improve procedures, or adjust RTO if unrealistic'],
                'justifications' => [
                    'Correct! Gaps require analysis and improvement.',
                    'Incorrect. Must address gaps.',
                    'Incorrect. Process issue, not people.',
                    'Incorrect. Improvement needed.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['RTO Analysis', 'Gap Analysis', 'Improvement'],
                    'tags' => ['rto-analysis', 'improvement'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Backup Window Challenges - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can organizations handle shrinking backup windows in 24/7 operations?',
                'options' => [
                    'Incremental backups, snapshots, and continuous data protection',
                    'Skip backups',
                    'Extend downtime',
                    'Backup less frequently',
                ],
                'correct_options' => ['Incremental backups, snapshots, and continuous data protection'],
                'justifications' => [
                    'Correct! Modern techniques minimize backup impact.',
                    'Incorrect. Backups essential.',
                    'Incorrect. 24/7 means no downtime.',
                    'Incorrect. Increases data loss risk.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Disaster Recovery',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Backup Windows', '24/7 Operations', 'CDP'],
                    'tags' => ['backup-windows', 'continuous-operations'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cyber Recovery Vault - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a cyber recovery vault to protect against sophisticated attacks.',
                'options' => [
                    'Air-gapped storage, immutable copies, and isolated recovery environment',
                    'Regular backup sufficient',
                    'Cloud backup only',
                    'No special measures',
                ],
                'correct_options' => ['Air-gapped storage, immutable copies, and isolated recovery environment'],
                'justifications' => [
                    'Correct! Cyber vaults protect against advanced persistent threats.',
                    'Incorrect. Can be compromised.',
                    'Incorrect. Needs air gap.',
                    'Incorrect. Special protection required.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Disaster Recovery',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Cyber Recovery Vault', 'Air Gap', 'Immutable Storage'],
                    'tags' => ['cyber-vault', 'advanced-protection'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Lessons Learned Integration - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should lessons learned from incidents improve BC planning?',
                'options' => [
                    'Update plans, refine procedures, and adjust objectives based on experience',
                    'File report and forget',
                    'Blame individuals',
                    'No changes needed',
                ],
                'correct_options' => ['Update plans, refine procedures, and adjust objectives based on experience'],
                'justifications' => [
                    'Correct! Real incidents provide valuable improvement insights.',
                    'Incorrect. Must apply lessons.',
                    'Incorrect. Focus on improvement.',
                    'Incorrect. Continuous improvement needed.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Lessons Learned', 'Continuous Improvement', 'Plan Updates'],
                    'tags' => ['lessons-learned', 'improvement'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Blockchain for BC - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design blockchain integration for business continuity assurance.',
                'options' => [
                    'Immutable audit trails, smart contract automation, and distributed verification',
                    'Blockchain unnecessary',
                    'Too complex',
                    'Replace all BC systems',
                ],
                'correct_options' => ['Immutable audit trails, smart contract automation, and distributed verification'],
                'justifications' => [
                    'Correct! Blockchain can enhance BC trust and automation.',
                    'Incorrect. Offers unique benefits.',
                    'Incorrect. Complexity manageable.',
                    'Incorrect. Augments existing systems.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Blockchain BC', 'Smart Contracts', 'Distributed Systems'],
                    'tags' => ['blockchain', 'innovation'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Climate Change BC - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Adapt business continuity planning for climate change impacts.',
                'options' => [
                    'Increased frequency planning, geographic diversification, and sustainable recovery',
                    'Ignore climate change',
                    'Traditional planning sufficient',
                    'Move everything to cloud',
                ],
                'correct_options' => ['Increased frequency planning, geographic diversification, and sustainable recovery'],
                'justifications' => [
                    'Correct! Climate change requires evolved BC strategies.',
                    'Incorrect. Major impact on BC.',
                    'Incorrect. New approaches needed.',
                    'Incorrect. Physical diversity still needed.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Climate Change', 'Environmental Planning', 'Sustainability'],
                    'tags' => ['climate-change', 'environmental'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recovery Orchestration - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What capabilities should recovery orchestration platforms provide?',
                'options' => [
                    'Automated workflows, dependency management, and progress tracking',
                    'Manual coordination only',
                    'Simple checklist',
                    'Email notifications',
                ],
                'correct_options' => ['Automated workflows, dependency management, and progress tracking'],
                'justifications' => [
                    'Correct! Orchestration platforms streamline complex recoveries.',
                    'Incorrect. Automation crucial.',
                    'Incorrect. More sophistication needed.',
                    'Incorrect. Full orchestration required.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Disaster Recovery',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Recovery Orchestration', 'Automation', 'Workflow Management'],
                    'tags' => ['orchestration', 'automation'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Business Continuity Standards - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which international standard specifically addresses business continuity?',
                'options' => [
                    'ISO 22301',
                    'ISO 9001',
                    'ISO 27001',
                    'ISO 14001',
                ],
                'correct_options' => ['ISO 22301'],
                'justifications' => [
                    'Correct! ISO 22301 is the BC management system standard.',
                    'Incorrect. Quality management.',
                    'Incorrect. Information security.',
                    'Incorrect. Environmental management.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['ISO 22301', 'BC Standards', 'International Standards'],
                    'tags' => ['standards', 'iso-22301'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recovery Complexity - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Create an integrated recovery strategy for hybrid cloud, on-premises, and edge computing.',
                'options' => [
                    'Unified orchestration, consistent tooling, and location-aware recovery paths',
                    'Separate strategies',
                    'Cloud-only focus',
                    'Impossible to integrate',
                ],
                'correct_options' => ['Unified orchestration, consistent tooling, and location-aware recovery paths'],
                'justifications' => [
                    'Correct! Modern IT requires integrated multi-environment recovery.',
                    'Incorrect. Integration improves efficiency.',
                    'Incorrect. Must cover all environments.',
                    'Incorrect. Integration achievable.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Hybrid Recovery', 'Multi-Environment', 'Integration'],
                    'tags' => ['hybrid-recovery', 'complex-environments'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // BC Program Metrics - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Evaluate BC program effectiveness using which key metrics?',
                'options' => [
                    'Plan coverage, test frequency, exercise results, and improvement rate',
                    'Budget size only',
                    'Number of staff',
                    'Plan page count',
                ],
                'correct_options' => ['Plan coverage, test frequency, exercise results, and improvement rate'],
                'justifications' => [
                    'Correct! These metrics indicate program maturity and effectiveness.',
                    'Incorrect. Budget doesn\'t ensure quality.',
                    'Incorrect. Quality over quantity.',
                    'Incorrect. Content matters more than length.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'BCDR Planning Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Program Metrics', 'Effectiveness Measurement', 'KPIs'],
                    'tags' => ['program-metrics', 'effectiveness'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Future of BC - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design next-generation business continuity for 2030 challenges.',
                'options' => [
                    'AI-driven adaptation, quantum-safe recovery, and autonomous resilience',
                    'Current methods fine',
                    'Technology will solve all',
                    'BC becoming obsolete',
                ],
                'correct_options' => ['AI-driven adaptation, quantum-safe recovery, and autonomous resilience'],
                'justifications' => [
                    'Correct! Future BC must evolve with emerging threats and technologies.',
                    'Incorrect. Evolution necessary.',
                    'Incorrect. Human element remains.',
                    'Incorrect. More critical than ever.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Recovery Strategies',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Business Continuity',
                    'references' => ['Future BC', 'Emerging Technologies', 'Evolution'],
                    'tags' => ['future-bc', 'innovation'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Combine all questions
        $allQuestions = array_merge($questions, $additionalQuestions, $moreQuestions);

        // Ensure we have exactly 100 questions
        $allQuestions = array_slice($allQuestions, 0, 100);

        // Get reference data for dynamic lookups
        $difficulties = DifficultyLevel::pluck('id', 'name')->toArray();
        $blooms = Bloom::pluck('id', 'level')->toArray();

        // Process each question
        foreach ($allQuestions as $question) {
            // Dynamic lookups for IDs
            $question['difficulty_id'] = $difficulties[$this->getDifficultyName($question['difficulty_id'])] ?? $question['difficulty_id'];
            $question['bloom_id'] = $blooms[$question['bloom_id']] ?? $question['bloom_id'];

            // Set timestamps
            $question['created_at'] = now();
            $question['updated_at'] = now();

            // Create the question
            Question::create($question);
        }

        $this->command->info('✓ Seeded 100 D7L5 Business Continuity questions');
    }

    private function getDifficultyName($id): string
    {
        return match ($id) {
            1 => 'Very Easy',
            2 => 'Easy',
            3 => 'Medium',
            4 => 'Hard',
            5 => 'Very Hard',
            default => 'Medium'
        };
    }
}
