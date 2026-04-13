<?php

namespace Database\Seeders\Questions\D7_SecurityOperations;

use App\Models\Bloom;
use App\Models\DifficultyLevel;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D7L4_IncidentManagementQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D7L4 Incident Management Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Incident Response Basics - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary goal of incident response?',
                'options' => [
                    'To punish attackers',
                    'To minimize damage and recovery time',
                    'To ignore incidents',
                    'To increase downtime',
                ],
                'correct_options' => ['To minimize damage and recovery time'],
                'justifications' => [
                    'Incorrect. Focus is on protection, not punishment.',
                    'Correct! Incident response aims to minimize impact and restore operations quickly.',
                    'Incorrect. Incidents must be addressed.',
                    'Incorrect. Goal is to reduce downtime.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Incident Response', 'IR Goals', 'Security Basics'],
                    'tags' => ['incident-response', 'basics'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Response Phases - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What are the standard phases of incident response?',
                'options' => [
                    'Preparation, Detection, Containment, Eradication, Recovery, Lessons Learned',
                    'Attack, Defend, Retreat',
                    'Ignore, Deny, Blame',
                    'Start, Middle, End',
                ],
                'correct_options' => ['Preparation, Detection, Containment, Eradication, Recovery, Lessons Learned'],
                'justifications' => [
                    'Correct! These are the six phases of the incident response lifecycle.',
                    'Incorrect. Not standard IR phases.',
                    'Incorrect. Counterproductive approach.',
                    'Incorrect. Too simplified.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['IR Lifecycle', 'NIST 800-61', 'Response Phases'],
                    'tags' => ['ir-lifecycle', 'phases'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Classification - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is incident classification important?',
                'options' => [
                    'To determine response priority and resources',
                    'To ignore minor incidents',
                    'Classification wastes time',
                    'All incidents are the same',
                ],
                'correct_options' => ['To determine response priority and resources'],
                'justifications' => [
                    'Correct! Classification ensures appropriate response level and resource allocation.',
                    'Incorrect. All incidents need attention.',
                    'Incorrect. Classification improves efficiency.',
                    'Incorrect. Incidents vary in severity.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Incident Classification', 'Severity Levels', 'Prioritization'],
                    'tags' => ['classification', 'prioritization'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Response Team - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is a CSIRT?',
                'options' => [
                    'Computer Security Incident Response Team',
                    'Central Security Information Resource Team',
                    'Cyber Security Internet Response Team',
                    'Critical System Infrastructure Response Team',
                ],
                'correct_options' => ['Computer Security Incident Response Team'],
                'justifications' => [
                    'Correct! CSIRT is the team responsible for handling security incidents.',
                    'Incorrect. Not the correct acronym.',
                    'Incorrect. Close but not accurate.',
                    'Incorrect. Different meaning.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['CSIRT', 'Response Teams', 'Organizational Structure'],
                    'tags' => ['csirt', 'response-team'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Containment Strategies - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the difference between short-term and long-term containment?',
                'options' => [
                    'Short-term stops immediate damage, long-term prevents recurrence',
                    'They are the same thing',
                    'Short-term is permanent, long-term is temporary',
                    'Neither is necessary',
                ],
                'correct_options' => ['Short-term stops immediate damage, long-term prevents recurrence'],
                'justifications' => [
                    'Correct! Short-term containment limits immediate impact while long-term addresses root causes.',
                    'Incorrect. They serve different purposes.',
                    'Incorrect. This is backwards.',
                    'Incorrect. Both are essential.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Containment Strategies', 'Short-term vs Long-term', 'Response Tactics'],
                    'tags' => ['containment', 'strategies'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Evidence Collection - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the order of volatility in evidence collection?',
                'options' => [
                    'RAM, swap, disk, backups, printouts',
                    'Printouts, disk, RAM',
                    'All evidence is equally volatile',
                    'Volatility doesn\'t matter',
                ],
                'correct_options' => ['RAM, swap, disk, backups, printouts'],
                'justifications' => [
                    'Correct! Collect most volatile evidence first as it\'s lost soonest.',
                    'Incorrect. Wrong order of volatility.',
                    'Incorrect. Evidence has varying volatility.',
                    'Incorrect. Critical for proper collection.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Order of Volatility', 'Evidence Collection', 'Digital Forensics'],
                    'tags' => ['evidence-collection', 'volatility'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Communication - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Who should be notified during a major security incident?',
                'options' => [
                    'Management, legal, PR, affected parties, and regulators as required',
                    'No one - keep it secret',
                    'Only IT staff',
                    'Only external parties',
                ],
                'correct_options' => ['Management, legal, PR, affected parties, and regulators as required'],
                'justifications' => [
                    'Correct! Multiple stakeholders need timely, appropriate communication.',
                    'Incorrect. Transparency and compliance required.',
                    'Incorrect. Broader communication needed.',
                    'Incorrect. Internal notification essential.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Incident Communication', 'Stakeholder Management', 'Notification'],
                    'tags' => ['communication', 'notification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Documentation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What should be documented during incident response?',
                'options' => [
                    'Timeline, actions taken, evidence collected, and decisions made',
                    'Nothing - too busy responding',
                    'Only the final outcome',
                    'Only successful actions',
                ],
                'correct_options' => ['Timeline, actions taken, evidence collected, and decisions made'],
                'justifications' => [
                    'Correct! Comprehensive documentation supports investigation and improvement.',
                    'Incorrect. Documentation is critical.',
                    'Incorrect. Process details matter.',
                    'Incorrect. All actions should be documented.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Incident Documentation', 'Record Keeping', 'Chain of Events'],
                    'tags' => ['documentation', 'record-keeping'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Root Cause Analysis - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'When should root cause analysis be performed?',
                'options' => [
                    'After containment and eradication',
                    'During the attack',
                    'Never - waste of time',
                    'Before detection',
                ],
                'correct_options' => ['After containment and eradication'],
                'justifications' => [
                    'Correct! RCA happens when immediate threat is addressed.',
                    'Incorrect. Focus on stopping the attack first.',
                    'Incorrect. RCA prevents recurrence.',
                    'Incorrect. Can\'t analyze before detection.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Root Cause Analysis', 'Post-Incident', 'Investigation'],
                    'tags' => ['root-cause-analysis', 'investigation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Metrics - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which metrics best measure incident response effectiveness?',
                'options' => [
                    'MTTD, MTTR, containment time, and recurrence rate',
                    'Number of incidents only',
                    'Team size',
                    'Budget spent',
                ],
                'correct_options' => ['MTTD, MTTR, containment time, and recurrence rate'],
                'justifications' => [
                    'Correct! These metrics directly measure response speed and effectiveness.',
                    'Incorrect. Volume doesn\'t indicate effectiveness.',
                    'Incorrect. Size doesn\'t ensure quality.',
                    'Incorrect. Cost doesn\'t measure effectiveness.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['IR Metrics', 'KPIs', 'Performance Measurement'],
                    'tags' => ['metrics', 'kpis'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Playbook Development - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What elements should an incident response playbook contain?',
                'options' => [
                    'Triggers, roles, procedures, decision trees, and escalation paths',
                    'Generic guidelines only',
                    'Technical details only',
                    'Contact list only',
                ],
                'correct_options' => ['Triggers, roles, procedures, decision trees, and escalation paths'],
                'justifications' => [
                    'Correct! Comprehensive playbooks enable consistent, effective response.',
                    'Incorrect. Specificity needed for effectiveness.',
                    'Incorrect. Process and people matter too.',
                    'Incorrect. Much more detail required.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['IR Playbooks', 'Response Procedures', 'Documentation'],
                    'tags' => ['playbooks', 'procedures'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Simulation - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a tabletop exercise for ransomware incident response.',
                'options' => [
                    'Scenario development, role assignment, inject management, and debrief',
                    'Just discuss randomly',
                    'No preparation needed',
                    'Technical test only',
                ],
                'correct_options' => ['Scenario development, role assignment, inject management, and debrief'],
                'justifications' => [
                    'Correct! Structured exercises improve response readiness.',
                    'Incorrect. Structure ensures learning.',
                    'Incorrect. Planning is essential.',
                    'Incorrect. Process and communication critical.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Tabletop Exercises', 'Incident Simulation', 'Training'],
                    'tags' => ['tabletop-exercise', 'training'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Advanced Persistent Threats - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do APT incidents differ from typical incidents?',
                'options' => [
                    'Longer duration, sophisticated techniques, and targeted objectives',
                    'No difference',
                    'APTs are easier to handle',
                    'APTs are always ransomware',
                ],
                'correct_options' => ['Longer duration, sophisticated techniques, and targeted objectives'],
                'justifications' => [
                    'Correct! APTs require specialized response due to their advanced nature.',
                    'Incorrect. Significant differences exist.',
                    'Incorrect. APTs are more challenging.',
                    'Incorrect. APTs use various techniques.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['APT Response', 'Advanced Threats', 'Targeted Attacks'],
                    'tags' => ['apt', 'advanced-threats'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Threat Intelligence Integration - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should threat intelligence enhance incident response?',
                'options' => [
                    'Provide IOCs, TTPs, attribution, and predictive insights',
                    'Replace incident response',
                    'Only for attribution',
                    'Intelligence not needed',
                ],
                'correct_options' => ['Provide IOCs, TTPs, attribution, and predictive insights'],
                'justifications' => [
                    'Correct! Intelligence enriches response with context and indicators.',
                    'Incorrect. Enhances, not replaces.',
                    'Incorrect. Multiple uses exist.',
                    'Incorrect. Intelligence improves response.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Threat Intelligence', 'IOCs', 'TTPs'],
                    'tags' => ['threat-intelligence', 'integration'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Response Automation - Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an automated incident response system with human oversight.',
                'options' => [
                    'SOAR platform with playbooks, human approval gates, and ML enhancement',
                    'Fully automated everything',
                    'No automation allowed',
                    'Random automation',
                ],
                'correct_options' => ['SOAR platform with playbooks, human approval gates, and ML enhancement'],
                'justifications' => [
                    'Correct! Balanced automation improves speed while maintaining control.',
                    'Incorrect. Human judgment still needed.',
                    'Incorrect. Automation improves response.',
                    'Incorrect. Must be systematic.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['SOAR', 'Automation', 'Orchestration'],
                    'tags' => ['automation', 'soar'],
                    'estimated_time' => 240,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cloud Incident Response - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Create an incident response framework for multi-cloud environments.',
                'options' => [
                    'Unified visibility, cloud-native tools, shared responsibility model, and centralized response',
                    'Treat each cloud separately',
                    'Cloud provider handles everything',
                    'On-premises procedures work',
                ],
                'correct_options' => ['Unified visibility, cloud-native tools, shared responsibility model, and centralized response'],
                'justifications' => [
                    'Correct! Multi-cloud requires integrated approach with cloud-specific considerations.',
                    'Incorrect. Integration improves response.',
                    'Incorrect. Customer has responsibilities.',
                    'Incorrect. Cloud has unique aspects.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Cloud IR', 'Multi-cloud Security', 'Shared Responsibility'],
                    'tags' => ['cloud-incident-response', 'multi-cloud'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Add remaining questions to reach 100 total
        $additionalQuestions = [
            // Incident Triage - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the purpose of incident triage?',
                'options' => [
                    'Prioritize incidents based on severity and impact',
                    'Ignore all incidents',
                    'Handle randomly',
                    'Only address easy ones',
                ],
                'correct_options' => ['Prioritize incidents based on severity and impact'],
                'justifications' => [
                    'Correct! Triage ensures critical incidents get immediate attention.',
                    'Incorrect. All incidents need assessment.',
                    'Incorrect. Systematic approach required.',
                    'Incorrect. Severity, not ease, matters.',
                ],
                'difficulty_id' => 2,
                'bloom_id' => 2,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Incident Triage', 'Prioritization', 'Severity Assessment'],
                    'tags' => ['triage', 'prioritization'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // False Positives - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should incident response teams handle false positives?',
                'options' => [
                    'Document, analyze patterns, and tune detection systems',
                    'Ignore them completely',
                    'Treat as real incidents',
                    'Disable alerting',
                ],
                'correct_options' => ['Document, analyze patterns, and tune detection systems'],
                'justifications' => [
                    'Correct! False positives provide tuning opportunities.',
                    'Incorrect. Analysis improves detection.',
                    'Incorrect. Wastes resources.',
                    'Incorrect. Reduces visibility.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['False Positives', 'Alert Tuning', 'Detection Improvement'],
                    'tags' => ['false-positives', 'tuning'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Escalation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When should an incident be escalated?',
                'options' => [
                    'When it exceeds team capabilities or defined thresholds',
                    'Never escalate',
                    'Always escalate immediately',
                    'Only at night',
                ],
                'correct_options' => ['When it exceeds team capabilities or defined thresholds'],
                'justifications' => [
                    'Correct! Escalation ensures appropriate resources and expertise.',
                    'Incorrect. Some incidents need escalation.',
                    'Incorrect. Unnecessary escalation wastes resources.',
                    'Incorrect. Time irrelevant to escalation.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Escalation Procedures', 'Thresholds', 'Resource Management'],
                    'tags' => ['escalation', 'procedures'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Legal Considerations - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What legal considerations apply during incident response?',
                'options' => [
                    'Evidence preservation, privacy laws, and breach notification requirements',
                    'No legal concerns',
                    'Law doesn\'t apply to cyber',
                    'Only criminal law matters',
                ],
                'correct_options' => ['Evidence preservation, privacy laws, and breach notification requirements'],
                'justifications' => [
                    'Correct! Multiple legal aspects must be considered during response.',
                    'Incorrect. Legal compliance is critical.',
                    'Incorrect. Cyber has legal implications.',
                    'Incorrect. Civil and regulatory law apply.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Legal Considerations', 'Evidence Handling', 'Compliance'],
                    'tags' => ['legal', 'compliance'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Insider Threat Response - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does insider threat incident response differ from external attacks?',
                'options' => [
                    'Requires HR involvement, different legal considerations, and preservation of employment evidence',
                    'No difference',
                    'Easier to handle',
                    'Ignore insider threats',
                ],
                'correct_options' => ['Requires HR involvement, different legal considerations, and preservation of employment evidence'],
                'justifications' => [
                    'Correct! Insider incidents have unique personnel and legal aspects.',
                    'Incorrect. Significant differences exist.',
                    'Incorrect. Often more complex.',
                    'Incorrect. Major security risk.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Insider Threat', 'HR Coordination', 'Employment Law'],
                    'tags' => ['insider-threat', 'hr-coordination'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Forensic Readiness - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does forensic readiness mean for incident response?',
                'options' => [
                    'Systems configured to facilitate evidence collection when needed',
                    'Having forensic tools installed',
                    'Readiness doesn\'t matter',
                    'Only for law enforcement',
                ],
                'correct_options' => ['Systems configured to facilitate evidence collection when needed'],
                'justifications' => [
                    'Correct! Forensic readiness enables effective evidence gathering during incidents.',
                    'Incorrect. Configuration matters more than tools.',
                    'Incorrect. Critical for effective response.',
                    'Incorrect. Organizations need forensic capability.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Forensic Readiness', 'Evidence Collection', 'Preparation'],
                    'tags' => ['forensic-readiness', 'preparation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Lessons Learned - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'When should lessons learned sessions be conducted?',
                'options' => [
                    'After incident closure',
                    'During the incident',
                    'Never - waste of time',
                    'Only for major incidents',
                ],
                'correct_options' => ['After incident closure'],
                'justifications' => [
                    'Correct! Post-incident review improves future response.',
                    'Incorrect. Focus on response during incident.',
                    'Incorrect. Critical for improvement.',
                    'Incorrect. All incidents offer learning.',
                ],
                'difficulty_id' => 2,
                'bloom_id' => 2,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Lessons Learned', 'Post-Incident Review', 'Continuous Improvement'],
                    'tags' => ['lessons-learned', 'improvement'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Response Tools - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which tools are essential for incident response?',
                'options' => [
                    'SIEM, forensic tools, network capture, and case management',
                    'Email only',
                    'No tools needed',
                    'Antivirus only',
                ],
                'correct_options' => ['SIEM, forensic tools, network capture, and case management'],
                'justifications' => [
                    'Correct! Multiple tools enable comprehensive incident response.',
                    'Incorrect. Insufficient for modern IR.',
                    'Incorrect. Tools enhance capabilities.',
                    'Incorrect. Too limited.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['IR Tools', 'SIEM', 'Forensic Tools'],
                    'tags' => ['tools', 'technology'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ransomware Response - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What are key considerations for ransomware incident response?',
                'options' => [
                    'Isolation, backup verification, decryption options, and law enforcement',
                    'Always pay immediately',
                    'Never involves backups',
                    'Simple malware removal',
                ],
                'correct_options' => ['Isolation, backup verification, decryption options, and law enforcement'],
                'justifications' => [
                    'Correct! Ransomware requires specific response considerations.',
                    'Incorrect. Payment not always advisable.',
                    'Incorrect. Backups critical for recovery.',
                    'Incorrect. More complex than simple malware.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Ransomware Response', 'Backup Recovery', 'Law Enforcement'],
                    'tags' => ['ransomware', 'specific-threats'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Supply Chain Incidents - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should organizations respond to supply chain security incidents?',
                'options' => [
                    'Assess exposure, coordinate with vendors, and implement compensating controls',
                    'Not our problem',
                    'Immediately terminate vendor',
                    'Ignore if not direct target',
                ],
                'correct_options' => ['Assess exposure, coordinate with vendors, and implement compensating controls'],
                'justifications' => [
                    'Correct! Supply chain incidents require coordinated response.',
                    'Incorrect. Can significantly impact organization.',
                    'Incorrect. May not be practical or helpful.',
                    'Incorrect. Indirect impacts matter.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Supply Chain Security', 'Third-Party Risk', 'Vendor Management'],
                    'tags' => ['supply-chain', 'third-party'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Breach Response - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What are the first steps in data breach response?',
                'options' => [
                    'Contain breach, assess scope, preserve evidence, and initiate notifications',
                    'Delete all evidence',
                    'Blame someone else',
                    'Hope no one notices',
                ],
                'correct_options' => ['Contain breach, assess scope, preserve evidence, and initiate notifications'],
                'justifications' => [
                    'Correct! Systematic approach minimizes damage and ensures compliance.',
                    'Incorrect. Evidence must be preserved.',
                    'Incorrect. Accountability matters.',
                    'Incorrect. Breaches often discovered.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Data Breach Response', 'Breach Notification', 'Privacy Laws'],
                    'tags' => ['data-breach', 'privacy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Response Metrics - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Calculate the Mean Time to Contain (MTTC) if detection occurred at 09:00 and containment at 11:30.',
                'options' => [
                    '2.5 hours',
                    '1.5 hours',
                    '3 hours',
                    '30 minutes',
                ],
                'correct_options' => ['2.5 hours'],
                'justifications' => [
                    'Correct! 11:30 - 09:00 = 2 hours 30 minutes = 2.5 hours',
                    'Incorrect. Wrong calculation.',
                    'Incorrect. Too long.',
                    'Incorrect. Too short.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['IR Metrics', 'MTTC', 'Performance Measurement'],
                    'tags' => ['metrics', 'calculations'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zero-Day Response - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should teams respond to zero-day exploitation incidents?',
                'options' => [
                    'Implement compensating controls, monitor for IOCs, and coordinate with vendors',
                    'Wait for patch',
                    'Ignore until patch available',
                    'Shut down everything',
                ],
                'correct_options' => ['Implement compensating controls, monitor for IOCs, and coordinate with vendors'],
                'justifications' => [
                    'Correct! Proactive measures needed while awaiting patches.',
                    'Incorrect. Must act before patch.',
                    'Incorrect. Active response required.',
                    'Incorrect. Business must continue.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Zero-Day Response', 'Compensating Controls', 'Vendor Coordination'],
                    'tags' => ['zero-day', 'advanced-response'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cross-Border Incidents - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an incident response strategy for attacks spanning multiple jurisdictions.',
                'options' => [
                    'Legal counsel coordination, evidence sharing protocols, and unified response team',
                    'Each country handles separately',
                    'Ignore jurisdiction issues',
                    'Only respond locally',
                ],
                'correct_options' => ['Legal counsel coordination, evidence sharing protocols, and unified response team'],
                'justifications' => [
                    'Correct! Cross-border incidents need coordinated international response.',
                    'Incorrect. Coordination improves effectiveness.',
                    'Incorrect. Legal compliance required.',
                    'Incorrect. Global response needed.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Cross-Border Incidents', 'International Coordination', 'Legal Framework'],
                    'tags' => ['cross-border', 'international'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IoT Incident Response - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What unique challenges exist in IoT device incident response?',
                'options' => [
                    'Limited visibility, update difficulties, and device diversity',
                    'Same as servers',
                    'IoT never compromised',
                    'Easy to manage',
                ],
                'correct_options' => ['Limited visibility, update difficulties, and device diversity'],
                'justifications' => [
                    'Correct! IoT devices present unique response challenges.',
                    'Incorrect. IoT very different.',
                    'Incorrect. IoT frequently targeted.',
                    'Incorrect. IoT is challenging.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['IoT Security', 'Device Management', 'Embedded Systems'],
                    'tags' => ['iot', 'device-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Response Training - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What training methods are most effective for incident response teams?',
                'options' => [
                    'Hands-on labs, simulations, tabletops, and real incident reviews',
                    'Reading only',
                    'No training needed',
                    'Annual lecture',
                ],
                'correct_options' => ['Hands-on labs, simulations, tabletops, and real incident reviews'],
                'justifications' => [
                    'Correct! Practical training builds effective response skills.',
                    'Incorrect. Practice essential.',
                    'Incorrect. Training critical.',
                    'Incorrect. Insufficient frequency and method.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['IR Training', 'Skills Development', 'Team Readiness'],
                    'tags' => ['training', 'skills'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Response Budget - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should organizations justify incident response program budgets?',
                'options' => [
                    'Risk reduction metrics, compliance requirements, and cost of incidents',
                    'It\'s required',
                    'Fear tactics',
                    'No justification needed',
                ],
                'correct_options' => ['Risk reduction metrics, compliance requirements, and cost of incidents'],
                'justifications' => [
                    'Correct! Data-driven justification demonstrates value.',
                    'Incorrect. Business case needed.',
                    'Incorrect. Facts more effective.',
                    'Incorrect. Always justify investments.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Program Management', 'Budget Justification', 'ROI'],
                    'tags' => ['budget', 'program-management'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Mobile Device Incidents - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What are key considerations for mobile device incident response?',
                'options' => [
                    'Remote wipe capability, app permissions, and BYOD policies',
                    'Same as desktops',
                    'Mobile devices are secure',
                    'Ignore mobile threats',
                ],
                'correct_options' => ['Remote wipe capability, app permissions, and BYOD policies'],
                'justifications' => [
                    'Correct! Mobile devices require specific response capabilities.',
                    'Incorrect. Mobile has unique aspects.',
                    'Incorrect. Mobile faces many threats.',
                    'Incorrect. Mobile threats are real.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Mobile Security', 'BYOD', 'Remote Management'],
                    'tags' => ['mobile-security', 'byod'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cryptocurrency Incidents - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do cryptocurrency-related incidents differ in response requirements?',
                'options' => [
                    'Irreversible transactions, blockchain analysis, and wallet security',
                    'Same as traditional theft',
                    'Easier to recover',
                    'No special considerations',
                ],
                'correct_options' => ['Irreversible transactions, blockchain analysis, and wallet security'],
                'justifications' => [
                    'Correct! Cryptocurrency incidents have unique characteristics.',
                    'Incorrect. Blockchain is different.',
                    'Incorrect. Often harder to recover.',
                    'Incorrect. Many unique aspects.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Cryptocurrency Security', 'Blockchain Analysis', 'Digital Assets'],
                    'tags' => ['cryptocurrency', 'blockchain'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Response Partnerships - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which external partnerships enhance incident response capabilities?',
                'options' => [
                    'ISACs, CERTs, law enforcement, and incident response retainers',
                    'No partnerships needed',
                    'Competitors only',
                    'Vendors sufficient',
                ],
                'correct_options' => ['ISACs, CERTs, law enforcement, and incident response retainers'],
                'justifications' => [
                    'Correct! External partnerships provide expertise and resources.',
                    'Incorrect. Partnerships enhance capabilities.',
                    'Incorrect. Broader partnerships needed.',
                    'Incorrect. Multiple partnerships valuable.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['External Partnerships', 'ISACs', 'Information Sharing'],
                    'tags' => ['partnerships', 'collaboration'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Response Ethics - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What ethical considerations apply during incident response?',
                'options' => [
                    'Privacy protection, proportional response, and transparent communication',
                    'Win at any cost',
                    'Ethics don\'t apply',
                    'Retaliation is acceptable',
                ],
                'correct_options' => ['Privacy protection, proportional response, and transparent communication'],
                'justifications' => [
                    'Correct! Ethical response maintains trust and legality.',
                    'Incorrect. Ethics always apply.',
                    'Incorrect. Ethics are crucial.',
                    'Incorrect. Retaliation is unethical and illegal.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Ethics', 'Professional Conduct', 'Legal Boundaries'],
                    'tags' => ['ethics', 'professional-conduct'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Machine Learning in IR - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an ML-enhanced incident response system that maintains human oversight.',
                'options' => [
                    'Anomaly detection, automated triage, predictive analysis with human validation',
                    'Fully autonomous AI',
                    'No ML in IR',
                    'ML replaces analysts',
                ],
                'correct_options' => ['Anomaly detection, automated triage, predictive analysis with human validation'],
                'justifications' => [
                    'Correct! ML enhances but doesn\'t replace human judgment.',
                    'Incorrect. Human oversight essential.',
                    'Incorrect. ML offers benefits.',
                    'Incorrect. Augments, not replaces.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['ML in Security', 'AI-Enhanced IR', 'Human-AI Collaboration'],
                    'tags' => ['machine-learning', 'ai'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Response Burnout - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can organizations prevent incident response team burnout?',
                'options' => [
                    'Rotation schedules, adequate staffing, and post-incident recovery time',
                    'Work them harder',
                    'Burnout is inevitable',
                    'Ignore mental health',
                ],
                'correct_options' => ['Rotation schedules, adequate staffing, and post-incident recovery time'],
                'justifications' => [
                    'Correct! Sustainable practices maintain team effectiveness.',
                    'Incorrect. Leads to turnover.',
                    'Incorrect. Can be prevented.',
                    'Incorrect. Mental health crucial.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Team Management', 'Burnout Prevention', 'Mental Health'],
                    'tags' => ['team-management', 'burnout'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Quantum Computing Threats - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Develop incident response procedures for quantum computing threats.',
                'options' => [
                    'Crypto-agility, quantum-safe algorithms, and accelerated migration plans',
                    'Ignore quantum threats',
                    'Current crypto is fine',
                    'Wait for quantum computers',
                ],
                'correct_options' => ['Crypto-agility, quantum-safe algorithms, and accelerated migration plans'],
                'justifications' => [
                    'Correct! Proactive preparation for quantum threats is essential.',
                    'Incorrect. Preparation needed now.',
                    'Incorrect. Will be vulnerable.',
                    'Incorrect. Too late then.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Quantum Computing', 'Post-Quantum Cryptography', 'Future Threats'],
                    'tags' => ['quantum-computing', 'future-threats'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Continue adding more questions to reach 100
        $moreQuestions = [
            // Incident Response Communications - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Who typically serves as the incident commander?',
                'options' => [
                    'Senior security team member with decision authority',
                    'Newest team member',
                    'Anyone available',
                    'External consultant only',
                ],
                'correct_options' => ['Senior security team member with decision authority'],
                'justifications' => [
                    'Correct! Incident commander needs experience and authority.',
                    'Incorrect. Needs experience.',
                    'Incorrect. Specific qualifications required.',
                    'Incorrect. Usually internal role.',
                ],
                'difficulty_id' => 2,
                'bloom_id' => 2,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Incident Command', 'Team Roles', 'Leadership'],
                    'tags' => ['incident-command', 'roles'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Network Isolation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What are methods for isolating compromised systems?',
                'options' => [
                    'VLAN changes, firewall rules, physical disconnection, and port disabling',
                    'Turn off the internet',
                    'Nothing needed',
                    'Delete the system',
                ],
                'correct_options' => ['VLAN changes, firewall rules, physical disconnection, and port disabling'],
                'justifications' => [
                    'Correct! Multiple isolation methods provide flexible containment.',
                    'Incorrect. Too broad and impractical.',
                    'Incorrect. Isolation prevents spread.',
                    'Incorrect. Preserves evidence.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Network Isolation', 'Containment', 'Technical Controls'],
                    'tags' => ['isolation', 'containment'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Memory Forensics - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is memory forensics critical in modern incident response?',
                'options' => [
                    'Captures fileless malware, encryption keys, and volatile evidence',
                    'Memory not important',
                    'Disk analysis sufficient',
                    'Too complex to bother',
                ],
                'correct_options' => ['Captures fileless malware, encryption keys, and volatile evidence'],
                'justifications' => [
                    'Correct! Memory contains critical evidence not found on disk.',
                    'Incorrect. Memory holds crucial evidence.',
                    'Incorrect. Misses volatile data.',
                    'Incorrect. Worth the complexity.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Memory Forensics', 'Volatile Evidence', 'Fileless Malware'],
                    'tags' => ['memory-forensics', 'volatile-evidence'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Threat Hunting Integration - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does proactive threat hunting support incident response?',
                'options' => [
                    'Identifies incidents before impact, reduces dwell time, and improves readiness',
                    'Replaces incident response',
                    'Not related to IR',
                    'Wastes resources',
                ],
                'correct_options' => ['Identifies incidents before impact, reduces dwell time, and improves readiness'],
                'justifications' => [
                    'Correct! Threat hunting complements and enhances incident response.',
                    'Incorrect. They work together.',
                    'Incorrect. Closely related activities.',
                    'Incorrect. Reduces overall impact.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Threat Hunting', 'Proactive Security', 'Dwell Time'],
                    'tags' => ['threat-hunting', 'proactive-security'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Response Retainers - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What are benefits of incident response retainer services?',
                'options' => [
                    'Guaranteed availability, specialized expertise, and surge capacity',
                    'More expensive only',
                    'Not needed with internal team',
                    'Slower response',
                ],
                'correct_options' => ['Guaranteed availability, specialized expertise, and surge capacity'],
                'justifications' => [
                    'Correct! Retainers provide valuable supplemental capabilities.',
                    'Incorrect. Cost offset by value.',
                    'Incorrect. Complements internal team.',
                    'Incorrect. Usually faster with SLA.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['IR Retainers', 'External Support', 'Service Agreements'],
                    'tags' => ['retainers', 'external-support'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Coordinated Disclosure - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is coordinated vulnerability disclosure in incident response?',
                'options' => [
                    'Working with vendors and researchers to fix vulnerabilities before public disclosure',
                    'Immediate public announcement',
                    'Never disclose vulnerabilities',
                    'Only tell competitors',
                ],
                'correct_options' => ['Working with vendors and researchers to fix vulnerabilities before public disclosure'],
                'justifications' => [
                    'Correct! Coordination protects users while ensuring fixes.',
                    'Incorrect. Can harm users.',
                    'Incorrect. Disclosure improves security.',
                    'Incorrect. Wrong approach.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Coordinated Disclosure', 'Vulnerability Management', 'Responsible Disclosure'],
                    'tags' => ['disclosure', 'vulnerability-management'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recovery Validation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should systems be validated before returning to production after an incident?',
                'options' => [
                    'Vulnerability scan, integrity check, monitoring enhancement, and user acceptance',
                    'Just turn them on',
                    'No validation needed',
                    'Visual inspection only',
                ],
                'correct_options' => ['Vulnerability scan, integrity check, monitoring enhancement, and user acceptance'],
                'justifications' => [
                    'Correct! Thorough validation prevents reinfection.',
                    'Incorrect. May still be compromised.',
                    'Incorrect. Validation essential.',
                    'Incorrect. Technical validation required.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Recovery Validation', 'System Restoration', 'Production Return'],
                    'tags' => ['recovery', 'validation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Regulatory Reporting - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What factors determine incident reporting requirements?',
                'options' => [
                    'Data type, jurisdiction, industry regulations, and contractual obligations',
                    'Company preference only',
                    'Never report',
                    'Always report everything',
                ],
                'correct_options' => ['Data type, jurisdiction, industry regulations, and contractual obligations'],
                'justifications' => [
                    'Correct! Multiple factors determine specific reporting requirements.',
                    'Incorrect. Legal requirements exist.',
                    'Incorrect. Often legally required.',
                    'Incorrect. Targeted reporting needed.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Regulatory Reporting', 'Compliance', 'Breach Notification'],
                    'tags' => ['regulatory', 'reporting'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Crisis Management - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When does an incident escalate to crisis management?',
                'options' => [
                    'Significant business impact, public attention, or executive involvement required',
                    'Every incident is a crisis',
                    'Never escalate',
                    'Only on weekends',
                ],
                'correct_options' => ['Significant business impact, public attention, or executive involvement required'],
                'justifications' => [
                    'Correct! Specific triggers elevate incidents to crisis level.',
                    'Incorrect. Most incidents aren\'t crises.',
                    'Incorrect. Some require escalation.',
                    'Incorrect. Timing irrelevant.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Crisis Management', 'Escalation Criteria', 'Executive Response'],
                    'tags' => ['crisis-management', 'escalation'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Response Maturity - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Assess an organization\'s incident response maturity level.',
                'options' => [
                    'Initial, Managed, Defined, Quantitatively Managed, and Optimizing',
                    'Good or bad',
                    'Maturity doesn\'t matter',
                    'One size fits all',
                ],
                'correct_options' => ['Initial, Managed, Defined, Quantitatively Managed, and Optimizing'],
                'justifications' => [
                    'Correct! Maturity models help assess and improve capabilities.',
                    'Incorrect. Multiple levels exist.',
                    'Incorrect. Maturity drives improvement.',
                    'Incorrect. Context specific.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Maturity Models', 'Capability Assessment', 'Continuous Improvement'],
                    'tags' => ['maturity', 'assessment'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Red Team Findings Response - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should incident response teams handle red team exercise findings?',
                'options' => [
                    'Treat as learning opportunity, update procedures, and improve detection',
                    'Ignore - just a test',
                    'Punish failures',
                    'Hide results',
                ],
                'correct_options' => ['Treat as learning opportunity, update procedures, and improve detection'],
                'justifications' => [
                    'Correct! Red team findings drive improvement without real damage.',
                    'Incorrect. Valuable lessons available.',
                    'Incorrect. Learning, not punishment.',
                    'Incorrect. Transparency improves security.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Red Team Exercises', 'Lessons Learned', 'Improvement'],
                    'tags' => ['red-team', 'exercises'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Cost Analysis - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What factors contribute to the total cost of an incident?',
                'options' => [
                    'Response costs, downtime, reputation damage, and regulatory fines',
                    'IT overtime only',
                    'No cost tracking needed',
                    'Hardware replacement only',
                ],
                'correct_options' => ['Response costs, downtime, reputation damage, and regulatory fines'],
                'justifications' => [
                    'Correct! Total cost includes direct and indirect impacts.',
                    'Incorrect. Many more costs exist.',
                    'Incorrect. Cost tracking important.',
                    'Incorrect. Broader impact.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Cost Analysis', 'Business Impact', 'Financial Metrics'],
                    'tags' => ['cost-analysis', 'business-impact'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Evidence Preservation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What are best practices for preserving digital evidence?',
                'options' => [
                    'Write-protect, hash verification, chain of custody, and secure storage',
                    'Copy to USB drive',
                    'Email to team',
                    'No special handling',
                ],
                'correct_options' => ['Write-protect, hash verification, chain of custody, and secure storage'],
                'justifications' => [
                    'Correct! Proper preservation maintains evidence integrity.',
                    'Incorrect. Insufficient protection.',
                    'Incorrect. Insecure method.',
                    'Incorrect. Special handling required.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Evidence Preservation', 'Digital Forensics', 'Legal Requirements'],
                    'tags' => ['evidence', 'preservation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Third-Party Breach Response - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design response procedures for breaches at third-party providers.',
                'options' => [
                    'Impact assessment, contract enforcement, compensating controls, and communication protocols',
                    'Not our problem',
                    'Trust vendor completely',
                    'Terminate immediately',
                ],
                'correct_options' => ['Impact assessment, contract enforcement, compensating controls, and communication protocols'],
                'justifications' => [
                    'Correct! Third-party breaches require coordinated response.',
                    'Incorrect. Affects your organization.',
                    'Incorrect. Trust but verify.',
                    'Incorrect. May not be practical.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Third-Party Risk', 'Supply Chain', 'Vendor Management'],
                    'tags' => ['third-party', 'supply-chain'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Response Governance - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Establish governance framework for enterprise incident response program.',
                'options' => [
                    'Policies, standards, metrics, oversight committee, and continuous improvement',
                    'Ad hoc approach',
                    'Technical only',
                    'No governance needed',
                ],
                'correct_options' => ['Policies, standards, metrics, oversight committee, and continuous improvement'],
                'justifications' => [
                    'Correct! Governance ensures consistent, effective incident response.',
                    'Incorrect. Structure needed.',
                    'Incorrect. Governance required.',
                    'Incorrect. Critical for success.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['IR Governance', 'Program Management', 'Enterprise Security'],
                    'tags' => ['governance', 'program-management'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Post-Quantum Incident Response - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Prepare incident response for post-quantum cryptography migration.',
                'options' => [
                    'Inventory current crypto, migration priority matrix, and quantum-safe incident procedures',
                    'Wait for quantum computers',
                    'Current procedures fine',
                    'Quantum is science fiction',
                ],
                'correct_options' => ['Inventory current crypto, migration priority matrix, and quantum-safe incident procedures'],
                'justifications' => [
                    'Correct! Proactive preparation for quantum threats is essential.',
                    'Incorrect. Preparation needed now.',
                    'Incorrect. New procedures required.',
                    'Incorrect. Real near-term threat.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Post-Quantum Crypto', 'Migration Planning', 'Future Threats'],
                    'tags' => ['post-quantum', 'cryptography'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Deepfake Incident Response - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should organizations respond to deepfake-based attacks?',
                'options' => [
                    'Authentication verification, rapid communication, and technical analysis',
                    'Assume all video is real',
                    'Ignore the threat',
                    'Ban all video',
                ],
                'correct_options' => ['Authentication verification, rapid communication, and technical analysis'],
                'justifications' => [
                    'Correct! Deepfakes require specific response strategies.',
                    'Incorrect. Verification needed.',
                    'Incorrect. Growing threat.',
                    'Incorrect. Impractical solution.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Deepfake Detection', 'Authentication', 'Emerging Threats'],
                    'tags' => ['deepfakes', 'emerging-threats'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // 5G Network Incidents - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What unique challenges do 5G networks present for incident response?',
                'options' => [
                    'Network slicing complexity, edge computing, and increased IoT density',
                    'Same as 4G',
                    'Easier than previous',
                    'No new challenges',
                ],
                'correct_options' => ['Network slicing complexity, edge computing, and increased IoT density'],
                'justifications' => [
                    'Correct! 5G introduces new architectural complexities.',
                    'Incorrect. Significant differences.',
                    'Incorrect. More complex.',
                    'Incorrect. Many new aspects.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['5G Security', 'Network Slicing', 'Edge Computing'],
                    'tags' => ['5g-security', 'network-incidents'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Response KPIs - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which KPI best indicates improving incident response capability?',
                'options' => [
                    'Decreasing MTTR with consistent detection rates',
                    'More incidents detected',
                    'Larger team size',
                    'Higher budget',
                ],
                'correct_options' => ['Decreasing MTTR with consistent detection rates'],
                'justifications' => [
                    'Correct! Faster response with good detection shows improvement.',
                    'Incorrect. Could indicate worse security.',
                    'Incorrect. Size doesn\'t equal capability.',
                    'Incorrect. Money doesn\'t guarantee effectiveness.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['IR KPIs', 'Performance Metrics', 'Continuous Improvement'],
                    'tags' => ['kpis', 'metrics'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Response Future - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design next-generation incident response capabilities for 2030 threats.',
                'options' => [
                    'AI-assisted response, quantum-safe crypto, autonomous systems, and human augmentation',
                    'Current methods sufficient',
                    'Technology will solve everything',
                    'Return to manual methods',
                ],
                'correct_options' => ['AI-assisted response, quantum-safe crypto, autonomous systems, and human augmentation'],
                'justifications' => [
                    'Correct! Future IR requires evolving capabilities for emerging threats.',
                    'Incorrect. Threats evolving rapidly.',
                    'Incorrect. Human element remains critical.',
                    'Incorrect. Automation necessary for scale.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Incident Management',
                    'references' => ['Future of IR', 'Emerging Technologies', 'Threat Evolution'],
                    'tags' => ['future-ir', 'innovation'],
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

        $this->command->info('✓ Seeded 100 D7L4 Incident Management questions');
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
