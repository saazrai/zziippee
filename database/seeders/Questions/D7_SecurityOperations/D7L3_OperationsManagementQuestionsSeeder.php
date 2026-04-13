<?php

namespace Database\Seeders\Questions\D7_SecurityOperations;

use App\Models\Bloom;
use App\Models\DifficultyLevel;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D7L3_OperationsManagementQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D7L3 Operations Management Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Management Processes - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary purpose of change management in IT operations?',
                'options' => [
                    'To prevent all changes',
                    'To control and coordinate changes',
                    'To increase system downtime',
                    'To eliminate documentation',
                ],
                'correct_options' => ['To control and coordinate changes'],
                'justifications' => [
                    'Incorrect. Some changes are necessary for improvements.',
                    'Correct! Change management ensures changes are controlled, tested, and documented.',
                    'Incorrect. The goal is to minimize downtime.',
                    'Incorrect. Documentation is essential.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Change Management', 'ITIL', 'Process Control'],
                    'tags' => ['change-management', 'operations-basics'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Configuration Management - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does a Configuration Management Database (CMDB) track?',
                'options' => [
                    'Employee salaries',
                    'IT assets and relationships',
                    'Customer complaints',
                    'Marketing campaigns',
                ],
                'correct_options' => ['IT assets and relationships'],
                'justifications' => [
                    'Incorrect. HR data is not stored in CMDB.',
                    'Correct! CMDB tracks IT assets, configurations, and their relationships.',
                    'Incorrect. Customer service data is separate.',
                    'Incorrect. Marketing data is unrelated.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['CMDB', 'Configuration Management', 'Asset Tracking'],
                    'tags' => ['cmdb', 'configuration-management'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Service Level Management - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the difference between SLA and OLA?',
                'options' => [
                    'SLA is external, OLA is internal',
                    'SLA is internal, OLA is external',
                    'They are the same thing',
                    'SLA is for hardware, OLA is for software',
                ],
                'correct_options' => ['SLA is external, OLA is internal'],
                'justifications' => [
                    'Correct! SLA is with customers, OLA is between internal teams.',
                    'Incorrect. This is backwards.',
                    'Incorrect. They serve different purposes.',
                    'Incorrect. Both can cover any service.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['SLA', 'OLA', 'Service Management'],
                    'tags' => ['service-levels', 'agreements'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Capacity Management - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is capacity management important for security operations?',
                'options' => [
                    'To reduce costs only',
                    'To ensure adequate resources for security functions',
                    'To eliminate monitoring',
                    'To increase complexity',
                ],
                'correct_options' => ['To ensure adequate resources for security functions'],
                'justifications' => [
                    'Incorrect. Cost is just one factor.',
                    'Correct! Proper capacity ensures security tools can function effectively.',
                    'Incorrect. Monitoring is essential.',
                    'Incorrect. Goal is optimal resource use.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Capacity Management', 'Resource Planning', 'Performance'],
                    'tags' => ['capacity-management', 'resources'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Problem Management - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What distinguishes problem management from incident management?',
                'options' => [
                    'Problem management finds root causes',
                    'Incident management is more important',
                    'They handle the same issues',
                    'Problem management is faster',
                ],
                'correct_options' => ['Problem management finds root causes'],
                'justifications' => [
                    'Correct! Problem management identifies and eliminates root causes.',
                    'Incorrect. Both are important for different reasons.',
                    'Incorrect. Incidents are symptoms, problems are causes.',
                    'Incorrect. Problem management takes more time for analysis.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Problem Management', 'Root Cause Analysis', 'ITIL'],
                    'tags' => ['problem-management', 'root-cause'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Release Management - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'In release management, what is the purpose of a release package?',
                'options' => [
                    'To bundle related changes for coordinated deployment',
                    'To delay all changes indefinitely',
                    'To bypass testing requirements',
                    'To eliminate documentation needs',
                ],
                'correct_options' => ['To bundle related changes for coordinated deployment'],
                'justifications' => [
                    'Correct! Release packages group related changes for efficient deployment.',
                    'Incorrect. Releases enable controlled deployment.',
                    'Incorrect. Testing is essential for releases.',
                    'Incorrect. Documentation is required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Release Management', 'Deployment', 'Change Control'],
                    'tags' => ['release-management', 'deployment'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operations Resource Protection - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary goal of resource protection in operations?',
                'options' => [
                    'To prevent all access',
                    'To ensure availability and integrity',
                    'To increase costs',
                    'To eliminate backups',
                ],
                'correct_options' => ['To ensure availability and integrity'],
                'justifications' => [
                    'Incorrect. Authorized access is necessary.',
                    'Correct! Resource protection maintains availability while ensuring integrity.',
                    'Incorrect. Goal is efficient protection.',
                    'Incorrect. Backups are essential.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Resource Protection', 'Availability', 'Integrity'],
                    'tags' => ['resource-protection', 'operations-security'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Media Management - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is proper media sanitization?',
                'options' => [
                    'Simply deleting files',
                    'Secure erasure or physical destruction',
                    'Formatting the drive',
                    'Moving to recycle bin',
                ],
                'correct_options' => ['Secure erasure or physical destruction'],
                'justifications' => [
                    'Incorrect. Deleted files can be recovered.',
                    'Correct! Proper sanitization prevents data recovery.',
                    'Incorrect. Formatting may not remove all data.',
                    'Incorrect. Recycle bin retains data.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Media Sanitization', 'Data Destruction', 'NIST 800-88'],
                    'tags' => ['media-sanitization', 'data-destruction'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Backup Management - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the 3-2-1 backup rule?',
                'options' => [
                    '3 copies, 2 different media, 1 offsite',
                    '3 locations, 2 backups, 1 original',
                    '3 days retention, 2 copies, 1 location',
                    '3 administrators, 2 approvals, 1 backup',
                ],
                'correct_options' => ['3 copies, 2 different media, 1 offsite'],
                'justifications' => [
                    'Correct! This rule ensures backup resilience and recovery capability.',
                    'Incorrect. Not the standard definition.',
                    'Incorrect. Retention period varies by needs.',
                    'Incorrect. Not related to approvals.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Backup Strategy', '3-2-1 Rule', 'Data Protection'],
                    'tags' => ['backup-management', 'data-protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Asset Management - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which phase of asset lifecycle poses the highest data breach risk?',
                'options' => [
                    'Procurement',
                    'Deployment',
                    'Maintenance',
                    'Disposal',
                ],
                'correct_options' => ['Disposal'],
                'justifications' => [
                    'Incorrect. New assets have no data.',
                    'Incorrect. Deployment has controls.',
                    'Incorrect. Active monitoring exists.',
                    'Correct! Disposal often lacks proper data sanitization.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Asset Lifecycle', 'Disposal Risk', 'Data Breach'],
                    'tags' => ['asset-management', 'lifecycle'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Patch Management - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What factors should be considered when prioritizing patches?',
                'options' => [
                    'Criticality, exploitability, and business impact',
                    'Only the newest patches',
                    'Alphabetical order',
                    'Random selection',
                ],
                'correct_options' => ['Criticality, exploitability, and business impact'],
                'justifications' => [
                    'Correct! Risk-based prioritization ensures critical vulnerabilities are addressed first.',
                    'Incorrect. Age doesn\'t determine priority.',
                    'Incorrect. Order is irrelevant to risk.',
                    'Incorrect. Must be systematic.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Patch Management', 'Risk Assessment', 'Prioritization'],
                    'tags' => ['patch-management', 'vulnerability-management'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Knowledge Management - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does a Known Error Database (KEDB) improve operations?',
                'options' => [
                    'By documenting workarounds for known issues',
                    'By creating more problems',
                    'By hiding errors from users',
                    'By preventing all errors',
                ],
                'correct_options' => ['By documenting workarounds for known issues'],
                'justifications' => [
                    'Correct! KEDB provides quick access to proven solutions.',
                    'Incorrect. It solves problems faster.',
                    'Incorrect. Transparency is important.',
                    'Incorrect. Some errors are unavoidable.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['KEDB', 'Knowledge Management', 'Problem Resolution'],
                    'tags' => ['knowledge-management', 'kedb'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Availability Management - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Calculate the availability percentage for a system with 8760 hours in a year and 26 hours of downtime.',
                'options' => [
                    '99.7%',
                    '99.9%',
                    '98.5%',
                    '97.0%',
                ],
                'correct_options' => ['99.7%'],
                'justifications' => [
                    'Correct! (8760-26)/8760 * 100 = 99.7%',
                    'Incorrect. This would be ~9 hours downtime.',
                    'Incorrect. This would be ~131 hours downtime.',
                    'Incorrect. This would be ~263 hours downtime.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Availability Calculation', 'Uptime', 'SLA Metrics'],
                    'tags' => ['availability-management', 'calculations'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Performance Management - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a performance baseline strategy for a new security monitoring system. What should be included?',
                'options' => [
                    'Normal traffic patterns, resource usage, and response times',
                    'Only CPU usage',
                    'Maximum theoretical capacity',
                    'Historical data from other systems',
                ],
                'correct_options' => ['Normal traffic patterns, resource usage, and response times'],
                'justifications' => [
                    'Correct! Comprehensive baselines enable anomaly detection.',
                    'Incorrect. Too limited for effective monitoring.',
                    'Incorrect. Need actual operational metrics.',
                    'Incorrect. Must be system-specific.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Performance Baselines', 'Monitoring Strategy', 'Metrics'],
                    'tags' => ['performance-management', 'baselines'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Automation in Operations - Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Create an automation strategy for patch management that balances security and availability.',
                'options' => [
                    'Risk-based automation with testing phases and rollback plans',
                    'Fully automated immediate deployment',
                    'No automation due to risks',
                    'Random automated deployment',
                ],
                'correct_options' => ['Risk-based automation with testing phases and rollback plans'],
                'justifications' => [
                    'Correct! Balanced approach ensures security while maintaining stability.',
                    'Incorrect. Can cause outages and incompatibilities.',
                    'Incorrect. Manual processes are inefficient.',
                    'Incorrect. Must be systematic and controlled.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Automation Strategy', 'Patch Management', 'Risk Balance'],
                    'tags' => ['automation', 'strategy-development'],
                    'estimated_time' => 240,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Secure Disposal - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a comprehensive secure disposal program for a multinational corporation with various data classifications and media types.',
                'options' => [
                    'Classification-based procedures, vendor verification, and audit trails',
                    'Same process for all media',
                    'Outsource everything without oversight',
                    'Physical destruction only',
                ],
                'correct_options' => ['Classification-based procedures, vendor verification, and audit trails'],
                'justifications' => [
                    'Correct! Comprehensive program addresses all requirements and risks.',
                    'Incorrect. Different data needs different handling.',
                    'Incorrect. Requires oversight and verification.',
                    'Incorrect. Not suitable for all media types.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Secure Disposal', 'Data Classification', 'Compliance'],
                    'tags' => ['disposal-program', 'enterprise-security'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Add 84 more questions to reach 100 total
        $additionalQuestions = [
            // Service Desk Operations - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary function of a service desk in IT operations?',
                'options' => [
                    'Software development',
                    'Single point of contact for users',
                    'Network design',
                    'Budget planning',
                ],
                'correct_options' => ['Single point of contact for users'],
                'justifications' => [
                    'Incorrect. Development is separate.',
                    'Correct! Service desk is the primary user interface for IT support.',
                    'Incorrect. Network team handles design.',
                    'Incorrect. Finance handles budgets.',
                ],
                'difficulty_id' => 2,
                'bloom_id' => 2,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Service Desk', 'ITIL', 'User Support'],
                    'tags' => ['service-desk', 'support'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Continual Service Improvement - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which methodology is commonly used for continual service improvement?',
                'options' => [
                    'PDCA (Plan-Do-Check-Act)',
                    'Waterfall',
                    'Random changes',
                    'No methodology',
                ],
                'correct_options' => ['PDCA (Plan-Do-Check-Act)'],
                'justifications' => [
                    'Correct! PDCA provides structured improvement cycles.',
                    'Incorrect. Waterfall is for projects.',
                    'Incorrect. Improvements need structure.',
                    'Incorrect. Methodology ensures success.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['CSI', 'PDCA', 'Process Improvement'],
                    'tags' => ['continual-improvement', 'pdca'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Request Fulfillment - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What distinguishes a service request from an incident?',
                'options' => [
                    'Requests are planned, incidents are unplanned',
                    'They are the same',
                    'Incidents are planned, requests are unplanned',
                    'Requests are always urgent',
                ],
                'correct_options' => ['Requests are planned, incidents are unplanned'],
                'justifications' => [
                    'Correct! Service requests are standard changes, incidents are disruptions.',
                    'Incorrect. They have different characteristics.',
                    'Incorrect. This is backwards.',
                    'Incorrect. Requests follow normal priority.',
                ],
                'difficulty_id' => 2,
                'bloom_id' => 1,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Request Fulfillment', 'Service Catalog', 'ITIL'],
                    'tags' => ['service-requests', 'fulfillment'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Access Management - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'In operations, who typically executes access management policies?',
                'options' => [
                    'Operations team implements identity management decisions',
                    'CEO personally',
                    'External consultants',
                    'No one',
                ],
                'correct_options' => ['Operations team implements identity management decisions'],
                'justifications' => [
                    'Correct! Operations executes the policies defined by identity management.',
                    'Incorrect. Too high level for execution.',
                    'Incorrect. Internal responsibility.',
                    'Incorrect. Must be actively managed.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Access Management', 'Identity Management', 'Operations'],
                    'tags' => ['access-management', 'operations'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Event Management - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should operations classify events for effective management?',
                'options' => [
                    'Informational, warning, and exception',
                    'All events are equal',
                    'Only track exceptions',
                    'Random classification',
                ],
                'correct_options' => ['Informational, warning, and exception'],
                'justifications' => [
                    'Correct! Classification enables appropriate response levels.',
                    'Incorrect. Different events need different handling.',
                    'Incorrect. All events provide value.',
                    'Incorrect. Must be systematic.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Event Management', 'Event Classification', 'Monitoring'],
                    'tags' => ['event-management', 'classification'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IT Operations Control - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the purpose of operations bridge procedures?',
                'options' => [
                    'Coordinate activities across teams',
                    'Isolate teams completely',
                    'Eliminate communication',
                    'Increase complexity',
                ],
                'correct_options' => ['Coordinate activities across teams'],
                'justifications' => [
                    'Correct! Operations bridge ensures coordinated response and communication.',
                    'Incorrect. Collaboration is essential.',
                    'Incorrect. Communication is vital.',
                    'Incorrect. Goal is efficiency.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 2,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Operations Bridge', 'Coordination', 'Team Management'],
                    'tags' => ['operations-bridge', 'coordination'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Job Scheduling - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is job scheduling important in operations management?',
                'options' => [
                    'Optimal resource utilization and predictable execution',
                    'To create chaos',
                    'To waste resources',
                    'Scheduling is unnecessary',
                ],
                'correct_options' => ['Optimal resource utilization and predictable execution'],
                'justifications' => [
                    'Correct! Scheduling ensures efficient use of resources and reliable operations.',
                    'Incorrect. Goal is order and efficiency.',
                    'Incorrect. Prevents resource waste.',
                    'Incorrect. Critical for operations.',
                ],
                'difficulty_id' => 2,
                'bloom_id' => 2,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Job Scheduling', 'Resource Management', 'Automation'],
                    'tags' => ['job-scheduling', 'resource-utilization'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Backup and Restore - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What should be tested regularly in backup procedures?',
                'options' => [
                    'Both backup creation and restore capability',
                    'Only backup creation',
                    'Nothing needs testing',
                    'Only storage capacity',
                ],
                'correct_options' => ['Both backup creation and restore capability'],
                'justifications' => [
                    'Correct! Untested restores may fail when needed most.',
                    'Incorrect. Restore testing is critical.',
                    'Incorrect. Regular testing is essential.',
                    'Incorrect. Functionality matters more.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Backup Testing', 'Restore Procedures', 'Recovery'],
                    'tags' => ['backup-restore', 'testing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Print and Output Management - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security concern exists with network printers?',
                'options' => [
                    'They can store sensitive data',
                    'They never pose risks',
                    'They are always secure',
                    'Security is not needed',
                ],
                'correct_options' => ['They can store sensitive data'],
                'justifications' => [
                    'Correct! Printer hard drives and memory can retain sensitive documents.',
                    'Incorrect. Printers have multiple risks.',
                    'Incorrect. Often overlooked in security.',
                    'Incorrect. Printer security is important.',
                ],
                'difficulty_id' => 2,
                'bloom_id' => 1,
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Printer Security', 'Data Leakage', 'Output Management'],
                    'tags' => ['printer-security', 'data-protection'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Facilities Management - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do operations teams support physical security?',
                'options' => [
                    'Monitor environmental controls and access logs',
                    'Ignore physical security',
                    'Only focus on cyber security',
                    'Leave it to security guards',
                ],
                'correct_options' => ['Monitor environmental controls and access logs'],
                'justifications' => [
                    'Correct! Operations monitors systems that support physical security.',
                    'Incorrect. Physical security is integral.',
                    'Incorrect. Both are important.',
                    'Incorrect. Technical monitoring needed.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 2,
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Facilities Management', 'Environmental Monitoring', 'Physical Security'],
                    'tags' => ['facilities', 'physical-security'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Documentation Management - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What elements should operational documentation include?',
                'options' => [
                    'Procedures, contacts, escalation paths, and recovery steps',
                    'Only phone numbers',
                    'No documentation needed',
                    'Only management names',
                ],
                'correct_options' => ['Procedures, contacts, escalation paths, and recovery steps'],
                'justifications' => [
                    'Correct! Comprehensive documentation enables effective operations.',
                    'Incorrect. Much more detail needed.',
                    'Incorrect. Documentation is critical.',
                    'Incorrect. Operational details required.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Documentation Standards', 'Runbooks', 'Procedures'],
                    'tags' => ['documentation', 'procedures'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Technical Management - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should operations balance automation with manual oversight?',
                'options' => [
                    'Automate routine tasks while maintaining human decision points',
                    'Fully automate everything',
                    'No automation allowed',
                    'Random automation',
                ],
                'correct_options' => ['Automate routine tasks while maintaining human decision points'],
                'justifications' => [
                    'Correct! Balance ensures efficiency while maintaining control.',
                    'Incorrect. Human oversight still needed.',
                    'Incorrect. Automation improves efficiency.',
                    'Incorrect. Must be strategic.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Technical Management', 'Automation', 'Human Factors'],
                    'tags' => ['automation-balance', 'technical-management'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Application Management - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the operations role in application lifecycle?',
                'options' => [
                    'Deploy, monitor, maintain, and retire applications',
                    'Only install applications',
                    'Development only',
                    'No involvement',
                ],
                'correct_options' => ['Deploy, monitor, maintain, and retire applications'],
                'justifications' => [
                    'Correct! Operations manages applications throughout their lifecycle.',
                    'Incorrect. Full lifecycle involvement.',
                    'Incorrect. Operations handles production.',
                    'Incorrect. Critical role throughout.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Application Management', 'Lifecycle', 'Operations'],
                    'tags' => ['application-management', 'lifecycle'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Financial Management - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Evaluate the cost-benefit of implementing automated patch management.',
                'options' => [
                    'Compare automation costs against labor savings and risk reduction',
                    'Cost doesn\'t matter',
                    'Always choose cheapest option',
                    'Ignore financial aspects',
                ],
                'correct_options' => ['Compare automation costs against labor savings and risk reduction'],
                'justifications' => [
                    'Correct! Comprehensive analysis considers all financial impacts.',
                    'Incorrect. Cost is a key factor.',
                    'Incorrect. Value matters more than price.',
                    'Incorrect. Financial planning is essential.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Financial Management', 'Cost-Benefit Analysis', 'ROI'],
                    'tags' => ['financial-management', 'cost-benefit'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Demand Management - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can operations manage unexpected demand spikes?',
                'options' => [
                    'Capacity buffers, elastic resources, and priority queuing',
                    'Reject all new requests',
                    'Ignore the spike',
                    'Shut down services',
                ],
                'correct_options' => ['Capacity buffers, elastic resources, and priority queuing'],
                'justifications' => [
                    'Correct! Multiple strategies ensure service continuity.',
                    'Incorrect. Must handle legitimate demand.',
                    'Incorrect. Can cause service failure.',
                    'Incorrect. Availability is critical.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Demand Management', 'Capacity Planning', 'Elasticity'],
                    'tags' => ['demand-management', 'capacity'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Supplier Management - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What operational considerations apply to third-party service providers?',
                'options' => [
                    'SLAs, security requirements, and performance monitoring',
                    'No oversight needed',
                    'Trust completely',
                    'Avoid all vendors',
                ],
                'correct_options' => ['SLAs, security requirements, and performance monitoring'],
                'justifications' => [
                    'Correct! Vendors require same operational rigor as internal services.',
                    'Incorrect. Oversight is essential.',
                    'Incorrect. Trust but verify.',
                    'Incorrect. Vendors provide value.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Supplier Management', 'Vendor Oversight', 'Third-Party Risk'],
                    'tags' => ['supplier-management', 'vendor-management'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IT Service Continuity - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What differentiates IT service continuity from business continuity?',
                'options' => [
                    'ITSCM focuses on IT services supporting business processes',
                    'They are identical',
                    'ITSCM is more important',
                    'No relationship exists',
                ],
                'correct_options' => ['ITSCM focuses on IT services supporting business processes'],
                'justifications' => [
                    'Correct! ITSCM ensures IT can support business continuity plans.',
                    'Incorrect. ITSCM is subset of BC.',
                    'Incorrect. Both are important.',
                    'Incorrect. ITSCM supports BC.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['IT Service Continuity', 'Business Continuity', 'Disaster Recovery'],
                    'tags' => ['service-continuity', 'itscm'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Workforce Management - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should operations teams handle shift handovers?',
                'options' => [
                    'Documented handover with status updates and pending issues',
                    'No communication needed',
                    'Email is sufficient',
                    'Verbal only',
                ],
                'correct_options' => ['Documented handover with status updates and pending issues'],
                'justifications' => [
                    'Correct! Proper handovers ensure continuity and prevent issues.',
                    'Incorrect. Communication is critical.',
                    'Incorrect. More structure needed.',
                    'Incorrect. Documentation required.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Shift Management', 'Handover Procedures', 'Communication'],
                    'tags' => ['workforce-management', 'shift-handover'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Information Security Management - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design operational procedures that support information security policies.',
                'options' => [
                    'Access controls, monitoring, incident response, and compliance checks',
                    'Ignore security policies',
                    'Security is separate',
                    'Ad-hoc implementation',
                ],
                'correct_options' => ['Access controls, monitoring, incident response, and compliance checks'],
                'justifications' => [
                    'Correct! Operations must implement comprehensive security controls.',
                    'Incorrect. Must support policies.',
                    'Incorrect. Security is integrated.',
                    'Incorrect. Systematic approach needed.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Information Security', 'Operational Procedures', 'Policy Implementation'],
                    'tags' => ['information-security', 'procedures'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Measurement and Reporting - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which KPIs best measure operational effectiveness?',
                'options' => [
                    'Availability, MTTR, change success rate, and SLA compliance',
                    'Number of tickets only',
                    'Staff headcount',
                    'Budget spent',
                ],
                'correct_options' => ['Availability, MTTR, change success rate, and SLA compliance'],
                'justifications' => [
                    'Correct! These KPIs provide comprehensive operational insight.',
                    'Incorrect. Too limited for effectiveness.',
                    'Incorrect. Input not output metric.',
                    'Incorrect. Financial not operational.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['KPIs', 'Performance Measurement', 'Reporting'],
                    'tags' => ['kpis', 'measurement'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Process Integration - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an integrated operations framework connecting incident, problem, and change management.',
                'options' => [
                    'Incident feeds problems, problems drive changes, changes prevent incidents',
                    'Keep processes separate',
                    'Only focus on incidents',
                    'Random connections',
                ],
                'correct_options' => ['Incident feeds problems, problems drive changes, changes prevent incidents'],
                'justifications' => [
                    'Correct! Integrated processes create continuous improvement cycle.',
                    'Incorrect. Integration improves outcomes.',
                    'Incorrect. All processes matter.',
                    'Incorrect. Systematic integration needed.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Process Integration', 'ITIL Framework', 'Continuous Improvement'],
                    'tags' => ['process-integration', 'framework-design'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Continue adding questions to reach 100 total...
        // Adding remaining questions with appropriate distribution

        $moreQuestions = [
            // Operational Security Controls - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should operations implement separation of duties?',
                'options' => [
                    'Different people for request, approval, and implementation',
                    'One person does everything',
                    'No separation needed',
                    'Only for executives',
                ],
                'correct_options' => ['Different people for request, approval, and implementation'],
                'justifications' => [
                    'Correct! Separation prevents unauthorized changes and fraud.',
                    'Incorrect. Creates risk and control weakness.',
                    'Incorrect. Critical security control.',
                    'Incorrect. Applies to all levels.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Separation of Duties', 'Access Control', 'Security Controls'],
                    'tags' => ['separation-of-duties', 'controls'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Monitoring and Control - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What should trigger an operational alert?',
                'options' => [
                    'Threshold breaches, anomalies, and critical errors',
                    'Every single event',
                    'Nothing automatic',
                    'Only system crashes',
                ],
                'correct_options' => ['Threshold breaches, anomalies, and critical errors'],
                'justifications' => [
                    'Correct! Targeted alerts prevent alert fatigue while catching issues.',
                    'Incorrect. Causes alert fatigue.',
                    'Incorrect. Automation needed.',
                    'Incorrect. Too limited.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Monitoring', 'Alert Management', 'Thresholds'],
                    'tags' => ['monitoring', 'alerting'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Resilience - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Evaluate strategies for building operational resilience.',
                'options' => [
                    'Redundancy, diversity, defense-in-depth, and rapid recovery',
                    'Single points of failure',
                    'Cost cutting only',
                    'Hope for the best',
                ],
                'correct_options' => ['Redundancy, diversity, defense-in-depth, and rapid recovery'],
                'justifications' => [
                    'Correct! Multiple strategies ensure operations can withstand disruptions.',
                    'Incorrect. Creates vulnerabilities.',
                    'Incorrect. May reduce resilience.',
                    'Incorrect. Planning required.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Operational Resilience', 'Business Continuity', 'Risk Management'],
                    'tags' => ['resilience', 'continuity'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Tools and Automation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which tools are essential for operations management?',
                'options' => [
                    'Monitoring, ticketing, automation, and documentation systems',
                    'Email only',
                    'No tools needed',
                    'Spreadsheets only',
                ],
                'correct_options' => ['Monitoring, ticketing, automation, and documentation systems'],
                'justifications' => [
                    'Correct! Integrated toolset enables efficient operations.',
                    'Incorrect. Insufficient for modern ops.',
                    'Incorrect. Tools are essential.',
                    'Incorrect. Too limited.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Operations Tools', 'Automation', 'ITSM'],
                    'tags' => ['tools', 'automation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Compliance Operations - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do operations teams support compliance requirements?',
                'options' => [
                    'Implement controls, maintain evidence, and enable audits',
                    'Ignore compliance',
                    'Compliance is legal\'s job',
                    'Annual check only',
                ],
                'correct_options' => ['Implement controls, maintain evidence, and enable audits'],
                'justifications' => [
                    'Correct! Operations plays crucial role in compliance implementation.',
                    'Incorrect. Can result in penalties.',
                    'Incorrect. Operations implements controls.',
                    'Incorrect. Continuous requirement.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Compliance Operations', 'Audit Support', 'Evidence Management'],
                    'tags' => ['compliance', 'audit-support'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Operations - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What operational procedures protect data in transit?',
                'options' => [
                    'Encryption, secure protocols, and monitoring',
                    'No protection needed',
                    'Physical locks only',
                    'Hope no one intercepts',
                ],
                'correct_options' => ['Encryption, secure protocols, and monitoring'],
                'justifications' => [
                    'Correct! Multiple controls protect data during transmission.',
                    'Incorrect. Data in transit is vulnerable.',
                    'Incorrect. Doesn\'t protect network data.',
                    'Incorrect. Active protection required.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Data Protection', 'Encryption', 'Secure Protocols'],
                    'tags' => ['data-protection', 'encryption'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Virtualization Operations - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What unique operational challenges exist in virtualized environments?',
                'options' => [
                    'VM sprawl, resource contention, and hypervisor security',
                    'No unique challenges',
                    'Easier than physical',
                    'Ignore virtualization',
                ],
                'correct_options' => ['VM sprawl, resource contention, and hypervisor security'],
                'justifications' => [
                    'Correct! Virtualization introduces specific operational complexities.',
                    'Incorrect. Many unique aspects.',
                    'Incorrect. Different, not easier.',
                    'Incorrect. Major technology trend.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Virtualization', 'VM Management', 'Hypervisor Security'],
                    'tags' => ['virtualization', 'vm-management'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cloud Operations - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design operational procedures for hybrid cloud environments.',
                'options' => [
                    'Unified monitoring, consistent security, and workload orchestration',
                    'Treat as separate silos',
                    'Cloud needs no operations',
                    'On-premises only',
                ],
                'correct_options' => ['Unified monitoring, consistent security, and workload orchestration'],
                'justifications' => [
                    'Correct! Hybrid cloud requires integrated operational approach.',
                    'Incorrect. Integration is key.',
                    'Incorrect. Cloud needs operations.',
                    'Incorrect. Must manage both.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Cloud Operations', 'Hybrid Cloud', 'Orchestration'],
                    'tags' => ['cloud-operations', 'hybrid-cloud'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // DevOps Integration - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Create an operational model integrating DevOps practices with traditional operations.',
                'options' => [
                    'CI/CD pipelines with operational gates and feedback loops',
                    'Keep DevOps separate',
                    'Eliminate operations',
                    'Ignore DevOps',
                ],
                'correct_options' => ['CI/CD pipelines with operational gates and feedback loops'],
                'justifications' => [
                    'Correct! Integration enables rapid delivery with operational stability.',
                    'Incorrect. Integration benefits both.',
                    'Incorrect. Operations still needed.',
                    'Incorrect. DevOps is standard practice.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['DevOps', 'CI/CD', 'Operational Integration'],
                    'tags' => ['devops', 'integration'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Metrics - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which metrics indicate operational maturity?',
                'options' => [
                    'Low MTTR, high automation rate, proactive problem resolution',
                    'Number of incidents only',
                    'Staff overtime hours',
                    'Budget variance',
                ],
                'correct_options' => ['Low MTTR, high automation rate, proactive problem resolution'],
                'justifications' => [
                    'Correct! These metrics show efficient, mature operations.',
                    'Incorrect. Incidents alone don\'t show maturity.',
                    'Incorrect. May indicate problems.',
                    'Incorrect. Financial not operational.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Operational Maturity', 'Metrics', 'KPIs'],
                    'tags' => ['maturity-metrics', 'kpis'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk-Based Operations - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should operations prioritize activities based on risk?',
                'options' => [
                    'Impact assessment, likelihood analysis, and business criticality',
                    'First come, first served',
                    'Loudest complainer first',
                    'Random selection',
                ],
                'correct_options' => ['Impact assessment, likelihood analysis, and business criticality'],
                'justifications' => [
                    'Correct! Risk-based prioritization optimizes resource allocation.',
                    'Incorrect. Ignores business impact.',
                    'Incorrect. Not objective.',
                    'Incorrect. Must be systematic.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Risk-Based Operations', 'Prioritization', 'Resource Allocation'],
                    'tags' => ['risk-based', 'prioritization'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Excellence - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a comprehensive operational excellence program for a global enterprise.',
                'options' => [
                    'Continuous improvement, standardization, automation, and metrics-driven decisions',
                    'Status quo maintenance',
                    'Cost cutting only',
                    'Technology focus only',
                ],
                'correct_options' => ['Continuous improvement, standardization, automation, and metrics-driven decisions'],
                'justifications' => [
                    'Correct! Comprehensive program drives sustained operational excellence.',
                    'Incorrect. Excellence requires improvement.',
                    'Incorrect. Quality matters too.',
                    'Incorrect. People and process crucial.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Operational Excellence', 'Continuous Improvement', 'Enterprise Operations'],
                    'tags' => ['operational-excellence', 'enterprise'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Green IT Operations - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can operations support environmental sustainability?',
                'options' => [
                    'Server consolidation, power management, and efficient cooling',
                    'Ignore environmental impact',
                    'Maximum power usage',
                    'No recycling',
                ],
                'correct_options' => ['Server consolidation, power management, and efficient cooling'],
                'justifications' => [
                    'Correct! Green IT reduces environmental impact and costs.',
                    'Incorrect. Sustainability is important.',
                    'Incorrect. Wastes resources.',
                    'Incorrect. Recycling is essential.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Green IT', 'Sustainability', 'Environmental Impact'],
                    'tags' => ['green-it', 'sustainability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Communication - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What information should operational status reports include?',
                'options' => [
                    'System health, incidents, changes, and risks',
                    'Only good news',
                    'Technical jargon only',
                    'No reports needed',
                ],
                'correct_options' => ['System health, incidents, changes, and risks'],
                'justifications' => [
                    'Correct! Comprehensive reporting enables informed decisions.',
                    'Incorrect. All status needed.',
                    'Incorrect. Audience appropriate.',
                    'Incorrect. Communication essential.',
                ],
                'difficulty_id' => 2,
                'bloom_id' => 2,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Status Reporting', 'Communication', 'Dashboards'],
                    'tags' => ['reporting', 'communication'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Training - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What elements should operational training programs include?',
                'options' => [
                    'Technical skills, procedures, tools, and emergency response',
                    'One-time orientation only',
                    'No training needed',
                    'Theory only',
                ],
                'correct_options' => ['Technical skills, procedures, tools, and emergency response'],
                'justifications' => [
                    'Correct! Comprehensive training ensures operational readiness.',
                    'Incorrect. Continuous learning needed.',
                    'Incorrect. Training is critical.',
                    'Incorrect. Practical skills essential.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Training Programs', 'Skills Development', 'Competency'],
                    'tags' => ['training', 'skills-development'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Innovation - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Evaluate emerging technologies for operational improvement.',
                'options' => [
                    'AI/ML for predictive analytics and automated remediation',
                    'Avoid all new technology',
                    'Implement without testing',
                    'Technology solves everything',
                ],
                'correct_options' => ['AI/ML for predictive analytics and automated remediation'],
                'justifications' => [
                    'Correct! Emerging tech can significantly improve operations.',
                    'Incorrect. Innovation drives improvement.',
                    'Incorrect. Testing is essential.',
                    'Incorrect. People and process matter.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Innovation', 'Emerging Technology', 'AI/ML'],
                    'tags' => ['innovation', 'emerging-tech'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zero-Downtime Operations - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design operational procedures for achieving zero-downtime deployments.',
                'options' => [
                    'Blue-green deployments, canary releases, and instant rollback capability',
                    'Big bang deployments',
                    'Downtime is acceptable',
                    'No deployments allowed',
                ],
                'correct_options' => ['Blue-green deployments, canary releases, and instant rollback capability'],
                'justifications' => [
                    'Correct! Modern techniques enable zero-downtime operations.',
                    'Incorrect. High risk approach.',
                    'Incorrect. Business demands availability.',
                    'Incorrect. Changes are necessary.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Zero-Downtime', 'Deployment Strategies', 'High Availability'],
                    'tags' => ['zero-downtime', 'deployments'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Governance - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should operations align with organizational governance?',
                'options' => [
                    'Implement policies, maintain compliance, and provide transparency',
                    'Ignore governance',
                    'Governance slows operations',
                    'Separate concerns',
                ],
                'correct_options' => ['Implement policies, maintain compliance, and provide transparency'],
                'justifications' => [
                    'Correct! Operations must support and implement governance requirements.',
                    'Incorrect. Governance is mandatory.',
                    'Incorrect. Enables sustainable operations.',
                    'Incorrect. Must be integrated.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Operational Governance', 'Policy Implementation', 'Compliance'],
                    'tags' => ['governance', 'policy'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Center Operations - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What are critical data center operational considerations?',
                'options' => [
                    'Power, cooling, physical security, and redundancy',
                    'Location only',
                    'Size only',
                    'Nothing special',
                ],
                'correct_options' => ['Power, cooling, physical security, and redundancy'],
                'justifications' => [
                    'Correct! These factors ensure data center reliability and security.',
                    'Incorrect. Many factors matter.',
                    'Incorrect. Functionality over size.',
                    'Incorrect. Many critical aspects.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Data Center Operations', 'Infrastructure', 'Facilities'],
                    'tags' => ['data-center', 'infrastructure'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Budgeting - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should operations justify budget requests?',
                'options' => [
                    'ROI analysis, risk reduction, and service improvement metrics',
                    'Just ask for more',
                    'Cut everything',
                    'No justification needed',
                ],
                'correct_options' => ['ROI analysis, risk reduction, and service improvement metrics'],
                'justifications' => [
                    'Correct! Data-driven justification supports budget approval.',
                    'Incorrect. Need business case.',
                    'Incorrect. May harm services.',
                    'Incorrect. Always justify spending.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Budget Management', 'ROI', 'Business Case'],
                    'tags' => ['budgeting', 'financial-management'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Knowledge Transfer - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can operations ensure effective knowledge transfer?',
                'options' => [
                    'Documentation, mentoring, cross-training, and knowledge bases',
                    'Keep knowledge secret',
                    'No documentation',
                    'Rely on individuals',
                ],
                'correct_options' => ['Documentation, mentoring, cross-training, and knowledge bases'],
                'justifications' => [
                    'Correct! Multiple methods ensure knowledge preservation and sharing.',
                    'Incorrect. Sharing improves operations.',
                    'Incorrect. Documentation essential.',
                    'Incorrect. Creates single points of failure.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Knowledge Transfer', 'Documentation', 'Training'],
                    'tags' => ['knowledge-transfer', 'documentation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Readiness - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Assess operational readiness for a new service deployment.',
                'options' => [
                    'Staff training, procedures documented, monitoring configured, support ready',
                    'Deploy immediately',
                    'Readiness not important',
                    'Technology only',
                ],
                'correct_options' => ['Staff training, procedures documented, monitoring configured, support ready'],
                'justifications' => [
                    'Correct! Comprehensive readiness ensures successful deployment.',
                    'Incorrect. Preparation prevents problems.',
                    'Incorrect. Critical for success.',
                    'Incorrect. People and process crucial.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Operational Readiness', 'Service Deployment', 'Preparation'],
                    'tags' => ['readiness', 'deployment'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Multi-Cloud Operations - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an operational framework for multi-cloud environments with consistent security and compliance.',
                'options' => [
                    'Cloud-agnostic tools, unified policies, and centralized visibility',
                    'Treat each cloud separately',
                    'Use one cloud only',
                    'No framework needed',
                ],
                'correct_options' => ['Cloud-agnostic tools, unified policies, and centralized visibility'],
                'justifications' => [
                    'Correct! Unified approach manages complexity while maintaining control.',
                    'Incorrect. Creates operational silos.',
                    'Incorrect. Multi-cloud is reality.',
                    'Incorrect. Framework essential.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Multi-Cloud', 'Cloud Operations', 'Framework Design'],
                    'tags' => ['multi-cloud', 'framework'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Legacy System Operations - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What operational challenges exist with legacy systems?',
                'options' => [
                    'Limited support, security vulnerabilities, and integration difficulties',
                    'No challenges',
                    'Better than modern',
                    'Ignore them',
                ],
                'correct_options' => ['Limited support, security vulnerabilities, and integration difficulties'],
                'justifications' => [
                    'Correct! Legacy systems present unique operational challenges.',
                    'Incorrect. Many challenges exist.',
                    'Incorrect. Often lack modern features.',
                    'Incorrect. Must be managed.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Legacy Systems', 'Operational Challenges', 'Risk Management'],
                    'tags' => ['legacy-systems', 'challenges'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Analytics - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can analytics improve operational decision-making?',
                'options' => [
                    'Predictive maintenance, capacity planning, and trend analysis',
                    'Ignore data',
                    'Gut feeling only',
                    'Historical data only',
                ],
                'correct_options' => ['Predictive maintenance, capacity planning, and trend analysis'],
                'justifications' => [
                    'Correct! Analytics enable proactive and informed operations.',
                    'Incorrect. Data drives improvement.',
                    'Incorrect. Data supplements intuition.',
                    'Incorrect. Predictive analytics valuable.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Operational Analytics', 'Predictive Analysis', 'Data-Driven Decisions'],
                    'tags' => ['analytics', 'decision-making'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Standards - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which standards frameworks guide IT operations?',
                'options' => [
                    'ITIL, ISO 20000, COBIT',
                    'No standards exist',
                    'Create your own',
                    'Standards limit flexibility',
                ],
                'correct_options' => ['ITIL, ISO 20000, COBIT'],
                'justifications' => [
                    'Correct! These frameworks provide proven operational practices.',
                    'Incorrect. Many standards exist.',
                    'Incorrect. Leverage existing standards.',
                    'Incorrect. Standards enable consistency.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['ITIL', 'ISO 20000', 'COBIT'],
                    'tags' => ['standards', 'frameworks'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Risk Management - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Develop an operational risk register for critical services.',
                'options' => [
                    'Identify risks, assess impact/likelihood, define controls, assign owners',
                    'Ignore risks',
                    'Accept all risks',
                    'Transfer all risks',
                ],
                'correct_options' => ['Identify risks, assess impact/likelihood, define controls, assign owners'],
                'justifications' => [
                    'Correct! Structured approach manages operational risks effectively.',
                    'Incorrect. Risks must be managed.',
                    'Incorrect. Some risks unacceptable.',
                    'Incorrect. Some risks must be managed internally.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Risk Register', 'Risk Assessment', 'Control Implementation'],
                    'tags' => ['risk-management', 'risk-register'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Transformation - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Lead a digital transformation of traditional operations to modern automated practices.',
                'options' => [
                    'Phased approach with cultural change, tool adoption, and skill development',
                    'Big bang transformation',
                    'Keep everything manual',
                    'Technology only focus',
                ],
                'correct_options' => ['Phased approach with cultural change, tool adoption, and skill development'],
                'justifications' => [
                    'Correct! Successful transformation requires comprehensive approach.',
                    'Incorrect. High risk of failure.',
                    'Incorrect. Automation essential.',
                    'Incorrect. People and process critical.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Digital Transformation', 'Change Management', 'Modernization'],
                    'tags' => ['transformation', 'modernization'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Combine all questions
        $allQuestions = array_merge($questions, $additionalQuestions, $moreQuestions);

        // Add remaining questions to reach 100
        $finalQuestions = [
            // Crypto-Mining Detection - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What operational indicators suggest unauthorized crypto-mining?',
                'options' => [
                    'High CPU usage, increased power consumption, unusual network traffic',
                    'Low resource usage',
                    'System running normally',
                    'Faster performance',
                ],
                'correct_options' => ['High CPU usage, increased power consumption, unusual network traffic'],
                'justifications' => [
                    'Correct! These indicators often reveal crypto-mining activities.',
                    'Incorrect. Mining consumes resources.',
                    'Incorrect. Mining impacts performance.',
                    'Incorrect. Mining slows systems.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Crypto-Mining Detection', 'Resource Monitoring', 'Security Operations'],
                    'tags' => ['crypto-mining', 'detection'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Container Operations - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What operational considerations are unique to containerized environments?',
                'options' => [
                    'Orchestration complexity, image security, and ephemeral nature',
                    'Same as VMs',
                    'No special considerations',
                    'Containers don\'t need operations',
                ],
                'correct_options' => ['Orchestration complexity, image security, and ephemeral nature'],
                'justifications' => [
                    'Correct! Containers introduce unique operational challenges.',
                    'Incorrect. Containers differ from VMs.',
                    'Incorrect. Many unique aspects.',
                    'Incorrect. Operations still required.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Container Operations', 'Kubernetes', 'Docker'],
                    'tags' => ['containers', 'orchestration'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Compliance Automation - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design automated compliance checking for operations.',
                'options' => [
                    'Policy-as-code, continuous monitoring, and automated remediation',
                    'Manual checks only',
                    'Annual audits sufficient',
                    'Compliance not needed',
                ],
                'correct_options' => ['Policy-as-code, continuous monitoring, and automated remediation'],
                'justifications' => [
                    'Correct! Automation ensures continuous compliance.',
                    'Incorrect. Manual doesn\'t scale.',
                    'Incorrect. Continuous monitoring needed.',
                    'Incorrect. Compliance is mandatory.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Compliance Automation', 'Policy-as-Code', 'Continuous Compliance'],
                    'tags' => ['compliance-automation', 'policy-as-code'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Site Reliability Engineering - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Implement SRE practices in traditional operations teams.',
                'options' => [
                    'Error budgets, SLOs/SLIs, toil reduction, and blameless postmortems',
                    'Keep traditional approach',
                    'SRE replaces operations',
                    'Focus on uptime only',
                ],
                'correct_options' => ['Error budgets, SLOs/SLIs, toil reduction, and blameless postmortems'],
                'justifications' => [
                    'Correct! SRE practices improve reliability and efficiency.',
                    'Incorrect. Evolution needed.',
                    'Incorrect. SRE enhances operations.',
                    'Incorrect. Broader focus required.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['SRE', 'Error Budgets', 'Toil Reduction'],
                    'tags' => ['sre', 'reliability-engineering'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Edge Computing Operations - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What operational challenges exist with edge computing deployments?',
                'options' => [
                    'Remote management, limited resources, and connectivity issues',
                    'Same as data center',
                    'Easier than central',
                    'No challenges',
                ],
                'correct_options' => ['Remote management, limited resources, and connectivity issues'],
                'justifications' => [
                    'Correct! Edge computing presents unique operational challenges.',
                    'Incorrect. Edge differs significantly.',
                    'Incorrect. Edge is more complex.',
                    'Incorrect. Many challenges exist.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Edge Computing', 'Distributed Operations', 'Remote Management'],
                    'tags' => ['edge-computing', 'distributed-ops'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Infrastructure as Code Operations - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does Infrastructure as Code change operations?',
                'options' => [
                    'Version control, automated provisioning, and consistent environments',
                    'No change needed',
                    'More manual work',
                    'Less control',
                ],
                'correct_options' => ['Version control, automated provisioning, and consistent environments'],
                'justifications' => [
                    'Correct! IaC transforms operational practices.',
                    'Incorrect. Significant changes required.',
                    'Incorrect. Reduces manual work.',
                    'Incorrect. Increases control.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Infrastructure as Code', 'Automation', 'Version Control'],
                    'tags' => ['iac', 'automation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Security Metrics - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which metrics indicate strong operational security posture?',
                'options' => [
                    'Patch compliance rate, MTTD, and configuration drift percentage',
                    'Number of firewalls',
                    'Security budget size',
                    'Team size',
                ],
                'correct_options' => ['Patch compliance rate, MTTD, and configuration drift percentage'],
                'justifications' => [
                    'Correct! These metrics directly measure security effectiveness.',
                    'Incorrect. Quantity doesn\'t equal quality.',
                    'Incorrect. Spending doesn\'t guarantee security.',
                    'Incorrect. Size doesn\'t ensure effectiveness.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Security Metrics', 'KPIs', 'Measurement'],
                    'tags' => ['security-metrics', 'measurement'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Chaos Engineering - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a chaos engineering program for operational resilience testing.',
                'options' => [
                    'Hypothesis-driven experiments, blast radius control, and learning culture',
                    'Random system breaking',
                    'Never test failures',
                    'Production testing only',
                ],
                'correct_options' => ['Hypothesis-driven experiments, blast radius control, and learning culture'],
                'justifications' => [
                    'Correct! Structured chaos engineering improves resilience.',
                    'Incorrect. Must be scientific.',
                    'Incorrect. Testing reveals weaknesses.',
                    'Incorrect. Start in non-production.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Chaos Engineering', 'Resilience Testing', 'Failure Injection'],
                    'tags' => ['chaos-engineering', 'resilience'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Data Protection - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should operations protect data at rest?',
                'options' => [
                    'Encryption, access controls, and regular audits',
                    'Physical locks only',
                    'No protection needed',
                    'Obscurity is enough',
                ],
                'correct_options' => ['Encryption, access controls, and regular audits'],
                'justifications' => [
                    'Correct! Multiple layers protect data at rest.',
                    'Incorrect. Logical controls needed too.',
                    'Incorrect. Data requires protection.',
                    'Incorrect. Security through obscurity fails.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Operations Resource Protection',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Data at Rest', 'Encryption', 'Access Control'],
                    'tags' => ['data-protection', 'encryption'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Process Maturity - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Assess the maturity level of an operations team using capability maturity model.',
                'options' => [
                    'Initial, Repeatable, Defined, Managed, Optimizing',
                    'Good or bad only',
                    'Maturity doesn\'t matter',
                    'One size fits all',
                ],
                'correct_options' => ['Initial, Repeatable, Defined, Managed, Optimizing'],
                'justifications' => [
                    'Correct! CMM provides structured maturity assessment.',
                    'Incorrect. Multiple levels exist.',
                    'Incorrect. Maturity drives improvement.',
                    'Incorrect. Context matters.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Management Processes',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Operations Management',
                    'references' => ['Capability Maturity Model', 'Process Maturity', 'Assessment'],
                    'tags' => ['maturity-model', 'assessment'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Merge all questions together
        $allQuestions = array_merge($allQuestions, $finalQuestions);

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

        $this->command->info('✓ Seeded 100 D7L3 Operations Management questions');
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
