<?php

namespace Database\Seeders\Questions\D1_SecurityRiskManagement;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L7_BusinessContinuityQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D1L7 Business Continuity Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // BCP vs DRP - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'The **PRIMARY** difference between Business Continuity Planning (BCP) and Disaster Recovery Planning (DRP) is:',
                'options' => [
                    'BCP is IT-focused, DRP is business-focused',
                    'BCP is business-focused, DRP is IT-focused',
                    'They are the same thing',
                    'BCP is for natural disasters, DRP is for cyber attacks',
                ],
                'correct_options' => ['BCP is business-focused, DRP is IT-focused'],
                'justifications' => [
                    'Incorrect. This reverses the focus of each plan type.',
                    'Correct! BCP focuses on maintaining critical business functions, while DRP focuses on recovering IT systems and data.',
                    'Incorrect. While related, they have distinct scopes and objectives.',
                    'Incorrect. Both address various types of disruptions, not specific incident types.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['ISO 22301', 'NIST SP 800-34'],
                    'tags' => ['bcp', 'drp', 'definitions'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // RTO Definition - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Recovery Time Objective (RTO) defines:',
                'options' => [
                    'How much data can be lost',
                    'Maximum acceptable downtime',
                    'Time to create backups',
                    'Cost of recovery',
                ],
                'correct_options' => ['Maximum acceptable downtime'],
                'justifications' => [
                    'Incorrect. Data loss tolerance is defined by RPO, not RTO.',
                    'Correct! RTO specifies the maximum time a system can be down before causing unacceptable business impact.',
                    'Incorrect. Backup time is a separate operational metric.',
                    'Incorrect. RTO is time-based, not cost-based.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Business Continuity Metrics'],
                    'tags' => ['rto', 'recovery-metrics'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // RPO vs RTO - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A system has an RPO of 4 hours and RTO of 8 hours. After a failure at 2:00 PM, what is the latest acceptable restoration time and maximum data loss?',
                'options' => [
                    'Restore by 6:00 PM, lose up to 4 hours of data',
                    'Restore by 10:00 PM, lose up to 4 hours of data',
                    'Restore by 10:00 PM, lose up to 8 hours of data',
                    'Restore by 6:00 PM, lose up to 8 hours of data',
                ],
                'correct_options' => ['Restore by 10:00 PM, lose up to 4 hours of data'],
                'justifications' => [
                    'Incorrect. 6:00 PM is only 4 hours, but RTO allows 8 hours.',
                    'Correct! RTO of 8 hours means restore by 10:00 PM, and RPO of 4 hours limits data loss to 4 hours.',
                    'Incorrect. RPO is 4 hours, not 8 hours for data loss.',
                    'Incorrect. This confuses RTO and RPO values.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Recovery Objectives'],
                    'tags' => ['rpo', 'rto', 'recovery-planning'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // BIA Purpose - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The **PRIMARY** purpose of a Business Impact Analysis (BIA) is to:',
                'options' => [
                    'Test disaster recovery procedures',
                    'Identify critical business functions and their dependencies',
                    'Calculate insurance premiums',
                    'Design technical architecture',
                ],
                'correct_options' => ['Identify critical business functions and their dependencies'],
                'justifications' => [
                    'Incorrect. Testing comes after planning, which follows BIA.',
                    'Correct! BIA identifies which business functions are critical and what resources they depend on for prioritized recovery.',
                    'Incorrect. While BIA informs insurance decisions, it\'s not the primary purpose.',
                    'Incorrect. Technical design follows business requirements identified in BIA.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Business Impact Analysis', 'ISO 22317'],
                    'tags' => ['bia', 'critical-functions'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Critical Functions - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When identifying critical business functions, which factor is **MOST** important?',
                'options' => [
                    'Number of employees in the department',
                    'Revenue impact and regulatory requirements',
                    'Age of the systems used',
                    'Location of the function',
                ],
                'correct_options' => ['Revenue impact and regulatory requirements'],
                'justifications' => [
                    'Incorrect. Employee count doesn\'t determine criticality.',
                    'Correct! Functions that significantly impact revenue or have regulatory obligations are typically most critical.',
                    'Incorrect. System age doesn\'t determine business criticality.',
                    'Incorrect. Location may affect risk but not inherent criticality.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Critical Function Analysis'],
                    'tags' => ['critical-functions', 'prioritization'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // MTBF vs MTTR - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Mean Time Between Failures (MTBF) and Mean Time To Repair (MTTR) are used together to:',
                'options' => [
                    'Calculate system availability',
                    'Determine backup frequency',
                    'Set password policies',
                    'Design network topology',
                ],
                'correct_options' => ['Calculate system availability'],
                'justifications' => [
                    'Correct! Availability = MTBF / (MTBF + MTTR), showing the percentage of time a system is operational.',
                    'Incorrect. Backup frequency depends on RPO, not MTBF/MTTR.',
                    'Incorrect. These metrics don\'t relate to password policies.',
                    'Incorrect. Network design uses different criteria.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Availability Calculations', 'Reliability Engineering'],
                    'tags' => ['mtbf', 'mttr', 'availability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Hot Site - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'A hot site is characterized by:',
                'options' => [
                    'No equipment, just empty space',
                    'Equipment installed but no current data',
                    'Fully equipped with near real-time data',
                    'Shared with other organizations',
                ],
                'correct_options' => ['Fully equipped with near real-time data'],
                'justifications' => [
                    'Incorrect. This describes a cold site.',
                    'Incorrect. This describes a warm site.',
                    'Correct! Hot sites are fully operational with current data, enabling rapid failover.',
                    'Incorrect. While hot sites can be shared, this isn\'t their defining characteristic.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Recovery Site Types'],
                    'tags' => ['hot-site', 'recovery-facilities'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Site Selection - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'When selecting an alternate recovery site location, which factor is **MOST** critical?',
                'options' => [
                    'Lowest cost location',
                    'Same city for convenience',
                    'Different geographic risk zone',
                    'Closest possible distance',
                ],
                'correct_options' => ['Different geographic risk zone'],
                'justifications' => [
                    'Incorrect. Cost is important but not the most critical factor.',
                    'Incorrect. Same city risks both sites being affected by the same disaster.',
                    'Correct! Different risk zones ensure the alternate site won\'t be affected by the same regional disaster.',
                    'Incorrect. Too close risks shared vulnerabilities to regional events.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Site Selection Criteria'],
                    'tags' => ['site-selection', 'geographic-diversity'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Testing Types - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which BCP test type involves actual failover to alternate systems?',
                'options' => [
                    'Tabletop exercise',
                    'Walkthrough test',
                    'Full interruption test',
                    'Simulation test',
                ],
                'correct_options' => ['Full interruption test'],
                'justifications' => [
                    'Incorrect. Tabletop exercises are discussion-based without actual failover.',
                    'Incorrect. Walkthroughs review procedures without executing them.',
                    'Correct! Full interruption tests actually fail over to alternate systems, providing the most realistic validation.',
                    'Incorrect. Simulations mimic scenarios without actual system failover.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['BCP Testing Methods'],
                    'tags' => ['bcp-testing', 'full-interruption'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Supply Chain Dependencies - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A critical supplier\'s facility is destroyed. Your BCP should include:',
                'options' => [
                    'Waiting for the supplier to recover',
                    'Pre-identified alternate suppliers',
                    'Building the capability in-house immediately',
                    'Accepting the business loss',
                ],
                'correct_options' => ['Pre-identified alternate suppliers'],
                'justifications' => [
                    'Incorrect. Waiting violates recovery time objectives.',
                    'Correct! BCP should identify alternate suppliers in advance to enable rapid switching during disruptions.',
                    'Incorrect. Building capabilities during a crisis is too slow.',
                    'Incorrect. BCP aims to maintain operations, not accept losses.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Supply Chain Continuity'],
                    'tags' => ['supply-chain', 'alternate-suppliers'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Maximum Tolerable Downtime - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'If a business function has a Maximum Tolerable Downtime (MTD) of 24 hours and recovery takes 30 hours, the result is:',
                'options' => [
                    'Acceptable with overtime work',
                    'Potential business failure',
                    'Minor inconvenience',
                    'Normal operations',
                ],
                'correct_options' => ['Potential business failure'],
                'justifications' => [
                    'Incorrect. Overtime cannot compensate for exceeding MTD.',
                    'Correct! Exceeding MTD means the business may not survive the disruption, indicating potential failure.',
                    'Incorrect. Exceeding MTD has severe consequences.',
                    'Incorrect. This represents a critical failure, not normal operations.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Maximum Tolerable Downtime'],
                    'tags' => ['mtd', 'business-survival'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Pandemic Planning - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Pandemic planning differs from traditional disaster recovery because:',
                'options' => [
                    'Technology is unaffected',
                    'Staff availability is the primary concern',
                    'It only lasts a few days',
                    'Location doesn\'t matter',
                ],
                'correct_options' => ['Staff availability is the primary concern'],
                'justifications' => [
                    'Incorrect. Technology requires staff to operate and maintain.',
                    'Correct! Pandemics primarily impact human resources while leaving infrastructure intact, requiring different strategies.',
                    'Incorrect. Pandemics can last months or years.',
                    'Incorrect. Location matters for infection control and access restrictions.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Pandemic Planning', 'COVID-19 Lessons'],
                    'tags' => ['pandemic-planning', 'staff-availability'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recovery Priorities - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'During recovery operations, which should be restored **FIRST**?',
                'options' => [
                    'Most expensive systems',
                    'Newest systems',
                    'Systems supporting critical business functions',
                    'Executive preference systems',
                ],
                'correct_options' => ['Systems supporting critical business functions'],
                'justifications' => [
                    'Incorrect. Cost doesn\'t determine recovery priority.',
                    'Incorrect. Age doesn\'t indicate business criticality.',
                    'Correct! Recovery prioritizes systems supporting critical business functions identified in the BIA.',
                    'Incorrect. Executive preference shouldn\'t override business criticality.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Recovery Prioritization'],
                    'tags' => ['recovery-priorities', 'critical-systems'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Communication Plan - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A crisis communication plan should include all of the following **EXCEPT**:',
                'options' => [
                    'Pre-drafted template messages',
                    'Multiple contact methods for key personnel',
                    'Detailed technical root cause analysis',
                    'Stakeholder notification priorities',
                ],
                'correct_options' => ['Detailed technical root cause analysis'],
                'justifications' => [
                    'Incorrect. Templates enable rapid, consistent communication.',
                    'Incorrect. Redundant contact methods ensure message delivery.',
                    'Correct! Root cause analysis comes later; crisis communication focuses on immediate notification and updates.',
                    'Incorrect. Prioritized notifications ensure critical stakeholders are informed first.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Crisis Communication'],
                    'tags' => ['crisis-communication', 'stakeholder-notification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Vital Records - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Vital records in business continuity are:',
                'options' => [
                    'All company documents',
                    'Records essential for business recovery and legal compliance',
                    'Only financial records',
                    'Employee personal files',
                ],
                'correct_options' => ['Records essential for business recovery and legal compliance'],
                'justifications' => [
                    'Incorrect. Not all documents are vital for recovery.',
                    'Correct! Vital records are those essential for resuming operations and meeting legal obligations.',
                    'Incorrect. Vital records include more than just financial documents.',
                    'Incorrect. Personal files aren\'t typically vital for business recovery.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Vital Records Management'],
                    'tags' => ['vital-records', 'document-recovery'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Reciprocal Agreements - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Reciprocal agreements between organizations for disaster recovery are often ineffective because:',
                'options' => [
                    'They are too expensive',
                    'Both organizations might be affected simultaneously',
                    'They are illegal',
                    'Technology is always incompatible',
                ],
                'correct_options' => ['Both organizations might be affected simultaneously'],
                'justifications' => [
                    'Incorrect. Reciprocal agreements are typically low-cost.',
                    'Correct! Geographic proximity often means both organizations face the same regional disasters, making the agreement useless.',
                    'Incorrect. Reciprocal agreements are legal and common.',
                    'Incorrect. Technology compatibility can be planned for.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Reciprocal Agreements', 'Recovery Strategies'],
                    'tags' => ['reciprocal-agreements', 'recovery-limitations'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Work Area Recovery - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'After IT systems are recovered, business operations fail to resume. The **MOST LIKELY** missing element is:',
                'options' => [
                    'Faster computers',
                    'Work area recovery for staff',
                    'Better documentation',
                    'Executive approval',
                ],
                'correct_options' => ['Work area recovery for staff'],
                'justifications' => [
                    'Incorrect. System speed isn\'t the issue if operations can\'t resume.',
                    'Correct! IT recovery without workspace for staff to use the systems prevents business resumption.',
                    'Incorrect. Documentation helps but staff need physical workspace.',
                    'Incorrect. Approval should precede recovery, not follow it.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Work Area Recovery'],
                    'tags' => ['work-area-recovery', 'business-resumption'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Single Points of Failure - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'During BIA, a single point of failure is discovered in a critical process. The **BEST** response is:',
                'options' => [
                    'Accept the risk',
                    'Document it and continue',
                    'Implement redundancy or alternative processes',
                    'Transfer the risk through insurance',
                ],
                'correct_options' => ['Implement redundancy or alternative processes'],
                'justifications' => [
                    'Incorrect. Single points of failure in critical processes are typically unacceptable risks.',
                    'Incorrect. Documentation without action leaves vulnerability unaddressed.',
                    'Correct! Critical processes require redundancy or alternatives to eliminate single points of failure.',
                    'Incorrect. Insurance addresses financial impact but not operational continuity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Single Points of Failure', 'Redundancy Planning'],
                    'tags' => ['spof', 'redundancy'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // BCP Maintenance - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Business Continuity Plans should be updated:',
                'options' => [
                    'Every 5 years',
                    'Only after disasters',
                    'When significant business changes occur',
                    'Never - they should be stable',
                ],
                'correct_options' => ['When significant business changes occur'],
                'justifications' => [
                    'Incorrect. Five years is too long; businesses change more frequently.',
                    'Incorrect. Post-disaster is too late; plans need proactive updates.',
                    'Correct! BCP must be updated when business processes, systems, or dependencies change significantly.',
                    'Incorrect. Static plans become obsolete as businesses evolve.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['BCP Maintenance', 'Plan Updates'],
                    'tags' => ['bcp-maintenance', 'plan-updates'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Crisis Management Team - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'When forming a crisis management team, the **MOST** critical success factor is:',
                'options' => [
                    'Including only senior executives',
                    'Clear roles and decision-making authority',
                    'Large team size for coverage',
                    'Technical expertise only',
                ],
                'correct_options' => ['Clear roles and decision-making authority'],
                'justifications' => [
                    'Incorrect. Effective teams need operational and technical members too.',
                    'Correct! Clear roles and pre-established decision authority enable rapid, coordinated response during crises.',
                    'Incorrect. Large teams can hinder quick decision-making.',
                    'Incorrect. Crisis management requires business and communication skills too.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Crisis Management', 'Team Formation'],
                    'tags' => ['crisis-management', 'team-authority'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Alternate Processing - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Manual workarounds as an alternate processing method are **BEST** suited for:',
                'options' => [
                    'High-volume transaction processing',
                    'Complex calculations',
                    'Short-term, low-volume critical operations',
                    'All business processes',
                ],
                'correct_options' => ['Short-term, low-volume critical operations'],
                'justifications' => [
                    'Incorrect. Manual processing cannot handle high volumes effectively.',
                    'Incorrect. Complex calculations are error-prone when done manually.',
                    'Correct! Manual workarounds are practical only for short-duration, low-volume critical processes.',
                    'Incorrect. Many processes cannot be effectively performed manually.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Alternate Processing', 'Manual Workarounds'],
                    'tags' => ['manual-workarounds', 'alternate-processing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recovery Strategies Cost - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'When comparing recovery strategies, the relationship between speed of recovery and cost is typically:',
                'options' => [
                    'Inverse - faster recovery costs less',
                    'Direct - faster recovery costs more',
                    'No relationship',
                    'Random variation',
                ],
                'correct_options' => ['Direct - faster recovery costs more'],
                'justifications' => [
                    'Incorrect. Faster recovery requires more resources and redundancy.',
                    'Correct! Faster recovery (hot sites, real-time replication) requires greater investment than slower options.',
                    'Incorrect. There\'s a strong correlation between speed and cost.',
                    'Incorrect. The relationship follows predictable patterns.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Recovery Strategy Costs', 'Cost-Benefit Analysis'],
                    'tags' => ['recovery-cost', 'speed-cost-relationship'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Exercising Plans - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The **PRIMARY** benefit of regular BCP exercises is:',
                'options' => [
                    'Meeting audit requirements',
                    'Identifying gaps and improving the plan',
                    'Keeping employees busy',
                    'Justifying BCP budget',
                ],
                'correct_options' => ['Identifying gaps and improving the plan'],
                'justifications' => [
                    'Incorrect. While exercises support audits, this isn\'t the primary benefit.',
                    'Correct! Exercises reveal plan weaknesses, outdated information, and training needs for improvement.',
                    'Incorrect. Exercises have specific objectives beyond occupying time.',
                    'Incorrect. Budget justification is a secondary benefit.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['BCP Exercises', 'Continuous Improvement'],
                    'tags' => ['bcp-exercises', 'plan-improvement'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cloud and BCP - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud services impact BCP planning by:',
                'options' => [
                    'Eliminating the need for BCP',
                    'Shifting some risks to providers while creating new dependencies',
                    'Making recovery impossible',
                    'Only reducing costs',
                ],
                'correct_options' => ['Shifting some risks to providers while creating new dependencies'],
                'justifications' => [
                    'Incorrect. Cloud services still require BCP for access, data, and provider failures.',
                    'Correct! Cloud providers handle infrastructure recovery but create dependencies on provider availability and internet access.',
                    'Incorrect. Cloud can enhance recovery options when properly planned.',
                    'Incorrect. Cloud impacts go beyond cost to fundamentally change risk profiles.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Cloud BCP', 'Shared Responsibility'],
                    'tags' => ['cloud-bcp', 'risk-shifting'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Service Level Agreements - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'SLAs with critical vendors should include:',
                'options' => [
                    'Lowest price guarantees',
                    'Recovery time commitments aligned with your RTO',
                    'Unlimited liability',
                    'Exclusive service rights',
                ],
                'correct_options' => ['Recovery time commitments aligned with your RTO'],
                'justifications' => [
                    'Incorrect. Price is less important than meeting recovery objectives.',
                    'Correct! Vendor SLAs must support your recovery time objectives or they become the bottleneck.',
                    'Incorrect. Unlimited liability is typically unavailable and impractical.',
                    'Incorrect. Exclusivity doesn\'t ensure continuity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['SLA Management', 'Vendor Continuity'],
                    'tags' => ['sla', 'vendor-rto'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Activation Criteria - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'BCP activation criteria should be:',
                'options' => [
                    'Vague to allow flexibility',
                    'Based solely on management discretion',
                    'Clear, measurable, and scenario-based',
                    'Activated only in total disasters',
                ],
                'correct_options' => ['Clear, measurable, and scenario-based'],
                'justifications' => [
                    'Incorrect. Vague criteria delay critical decisions during crises.',
                    'Incorrect. Subjective criteria cause delays and inconsistency.',
                    'Correct! Clear, measurable criteria enable rapid, consistent activation decisions during stressful events.',
                    'Incorrect. Partial disruptions may also require BCP activation.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['BCP Activation', 'Decision Criteria'],
                    'tags' => ['activation-criteria', 'decision-making'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Lessons Learned - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'After a real disaster recovery, the **MOST** important action is:',
                'options' => [
                    'Celebrating successful recovery',
                    'Conducting a lessons learned review',
                    'Updating documentation',
                    'Calculating costs',
                ],
                'correct_options' => ['Conducting a lessons learned review'],
                'justifications' => [
                    'Incorrect. While morale is important, learning takes priority.',
                    'Correct! Lessons learned reviews capture what worked and what didn\'t for plan improvement.',
                    'Incorrect. Documentation updates should follow the lessons learned.',
                    'Incorrect. Cost analysis is important but secondary to improvement.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Post-Incident Review', 'Continuous Improvement'],
                    'tags' => ['lessons-learned', 'improvement'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Resource Requirements - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When calculating resource requirements for recovery, which factor is **MOST** often underestimated?',
                'options' => [
                    'Hardware costs',
                    'Software licenses',
                    'Human resource availability and stress',
                    'Facility space',
                ],
                'correct_options' => ['Human resource availability and stress'],
                'justifications' => [
                    'Incorrect. Hardware costs are typically well-documented.',
                    'Incorrect. Software licensing is usually clearly defined.',
                    'Correct! Human factors like staff exhaustion, family obligations, and psychological stress during extended recovery are frequently underestimated.',
                    'Incorrect. Facility requirements are usually calculated accurately.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Resource Planning', 'Human Factors'],
                    'tags' => ['resource-planning', 'human-factors'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recovery Point Objective - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'An RPO of zero means:',
                'options' => [
                    'No recovery is needed',
                    'No data loss is acceptable',
                    'Instant recovery is required',
                    'Recovery is optional',
                ],
                'correct_options' => ['No data loss is acceptable'],
                'justifications' => [
                    'Incorrect. Zero RPO means recovery is critical with no data loss.',
                    'Correct! Zero RPO requires continuous data protection with no acceptable data loss.',
                    'Incorrect. This describes RTO, not RPO.',
                    'Incorrect. Zero RPO indicates maximum criticality.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Recovery Point Objective', 'Data Protection'],
                    'tags' => ['rpo', 'zero-data-loss'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Interdependencies - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'System A depends on System B, which depends on System C. If System C fails:',
                'options' => [
                    'Only System C is affected',
                    'Systems B and C fail, A continues',
                    'All three systems fail due to cascading dependencies',
                    'Random failures occur',
                ],
                'correct_options' => ['All three systems fail due to cascading dependencies'],
                'justifications' => [
                    'Incorrect. Dependencies create cascading effects.',
                    'Incorrect. B cannot function without C, so A also fails.',
                    'Correct! Cascading dependencies mean C\'s failure propagates through B to A, failing all systems.',
                    'Incorrect. Dependency failures follow predictable patterns.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['System Dependencies', 'Cascade Failures'],
                    'tags' => ['dependencies', 'cascade-failure'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Mobile Recovery Units - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Mobile recovery units (trailers with computing equipment) are **BEST** suited for:',
                'options' => [
                    'Permanent operations',
                    'Organizations in hurricane zones',
                    'Localized facility disasters with intact infrastructure',
                    'International operations',
                ],
                'correct_options' => ['Localized facility disasters with intact infrastructure'],
                'justifications' => [
                    'Incorrect. Mobile units are temporary solutions.',
                    'Incorrect. Hurricanes affect regional infrastructure mobile units require.',
                    'Correct! Mobile units work best when the facility is damaged but area infrastructure (power, network) remains functional.',
                    'Incorrect. International deployment of mobile units is logistically challenging.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Mobile Recovery', 'Recovery Options'],
                    'tags' => ['mobile-recovery', 'facility-disasters'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recovery Time Actual - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'If Recovery Time Actual (RTA) consistently exceeds RTO during tests, the organization should:',
                'options' => [
                    'Increase the RTO to match reality',
                    'Ignore it since tests aren\'t real disasters',
                    'Improve recovery capabilities or accept higher risk',
                    'Stop testing to avoid bad results',
                ],
                'correct_options' => ['Improve recovery capabilities or accept higher risk'],
                'justifications' => [
                    'Incorrect. RTO is based on business needs, not technical capabilities.',
                    'Incorrect. Test results predict real disaster performance.',
                    'Correct! Either invest in faster recovery capabilities or formally accept the risk of business impact from longer outages.',
                    'Incorrect. This leaves the organization unprepared for real disasters.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Recovery Testing', 'Risk Acceptance'],
                    'tags' => ['rta', 'recovery-capability'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Business Process Analysis - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'During BIA, you discover that a "non-critical" process feeds data to multiple critical processes. This process should be:',
                'options' => [
                    'Kept as non-critical since it\'s not customer-facing',
                    'Reclassified as critical due to dependencies',
                    'Eliminated to reduce complexity',
                    'Outsourced to reduce risk',
                ],
                'correct_options' => ['Reclassified as critical due to dependencies'],
                'justifications' => [
                    'Incorrect. Criticality includes supporting critical processes.',
                    'Correct! Processes that critical functions depend on inherit criticality and must be reclassified.',
                    'Incorrect. Elimination would break critical processes.',
                    'Incorrect. Outsourcing doesn\'t reduce criticality.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Process Analysis', 'Dependency Mapping'],
                    'tags' => ['process-criticality', 'dependency-analysis'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Emergency Operations Center - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'An Emergency Operations Center (EOC) should be located:',
                'options' => [
                    'In the main data center for quick access',
                    'At corporate headquarters',
                    'Away from primary facilities but accessible',
                    'In the CEO\'s office',
                ],
                'correct_options' => ['Away from primary facilities but accessible'],
                'justifications' => [
                    'Incorrect. Same location risks EOC being affected by facility disasters.',
                    'Incorrect. Headquarters may be impacted by the same event.',
                    'Correct! EOC should be geographically separated to avoid common disasters but accessible to key personnel.',
                    'Incorrect. EOC needs dedicated space with appropriate equipment.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Emergency Operations', 'EOC Planning'],
                    'tags' => ['eoc', 'facility-planning'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Insurance Considerations - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Cyber insurance in BCP context is **BEST** viewed as:',
                'options' => [
                    'Complete risk transfer solution',
                    'Replacement for recovery planning',
                    'Financial support complementing operational recovery',
                    'Primary recovery strategy',
                ],
                'correct_options' => ['Financial support complementing operational recovery'],
                'justifications' => [
                    'Incorrect. Insurance has exclusions and doesn\'t restore operations.',
                    'Incorrect. Insurance provides money, not operational capability.',
                    'Correct! Insurance helps with financial recovery but must complement operational BCP to restore business functions.',
                    'Incorrect. Insurance is supplementary, not primary for continuity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Cyber Insurance', 'Risk Financing'],
                    'tags' => ['insurance', 'financial-recovery'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Continuity vs Availability - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'High availability (HA) differs from business continuity in that HA:',
                'options' => [
                    'Costs more than BC',
                    'Prevents outages while BC manages recovery',
                    'Is only for critical systems',
                    'Requires hot sites',
                ],
                'correct_options' => ['Prevents outages while BC manages recovery'],
                'justifications' => [
                    'Incorrect. Cost varies based on implementation.',
                    'Correct! HA focuses on preventing downtime through redundancy, while BC plans for recovery when prevention fails.',
                    'Incorrect. Both HA and BC can apply to any system.',
                    'Incorrect. HA typically uses local redundancy, not distant sites.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['High Availability', 'BC vs HA'],
                    'tags' => ['high-availability', 'continuity-comparison'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Stakeholder Management - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'During a disaster, stakeholder communication should prioritize:',
                'options' => [
                    'Media and public first',
                    'Affected parties based on impact and legal requirements',
                    'Shareholders only',
                    'Government agencies exclusively',
                ],
                'correct_options' => ['Affected parties based on impact and legal requirements'],
                'justifications' => [
                    'Incorrect. Media is important but not first priority.',
                    'Correct! Communication prioritizes those directly affected and regulatory requirements, then other stakeholders.',
                    'Incorrect. Multiple stakeholder groups need information.',
                    'Incorrect. Private organizations have broader communication needs.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Crisis Communication', 'Stakeholder Management'],
                    'tags' => ['stakeholder-communication', 'priority-management'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Plan Integration - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Integrating BCP with incident response, crisis management, and disaster recovery requires:',
                'options' => [
                    'Separate teams for each plan',
                    'Unified command structure with clear escalation triggers',
                    'Sequential activation only',
                    'Independent operation of each plan',
                ],
                'correct_options' => ['Unified command structure with clear escalation triggers'],
                'justifications' => [
                    'Incorrect. Separate teams create coordination problems.',
                    'Correct! Integrated plans need unified command and clear triggers for escalating from incident to crisis to business continuity.',
                    'Incorrect. Plans may need simultaneous activation.',
                    'Incorrect. Plans must coordinate for effective response.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Plan Integration', 'Unified Response'],
                    'tags' => ['plan-integration', 'unified-command'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Backup Strategies - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The 3-2-1 backup rule states:',
                'options' => [
                    '3 backups, 2 weeks retention, 1 test monthly',
                    '3 copies, 2 different media types, 1 offsite',
                    '3 sites, 2 hot, 1 cold',
                    '3 tests, 2 partial, 1 full',
                ],
                'correct_options' => ['3 copies, 2 different media types, 1 offsite'],
                'justifications' => [
                    'Incorrect. This isn\'t the 3-2-1 rule.',
                    'Correct! The 3-2-1 rule requires 3 total copies, on 2 different media types, with 1 copy offsite.',
                    'Incorrect. This describes site strategies, not backup.',
                    'Incorrect. This might be a testing strategy but not 3-2-1.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Backup Strategies', '3-2-1 Rule'],
                    'tags' => ['backup-rule', '3-2-1'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Regulatory Requirements - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Financial services firms must consider which **UNIQUE** BCP requirement?',
                'options' => [
                    'Data backup only',
                    'Regulatory reporting continuity during disasters',
                    'Employee safety only',
                    'Cost reduction',
                ],
                'correct_options' => ['Regulatory reporting continuity during disasters'],
                'justifications' => [
                    'Incorrect. All industries need data backup.',
                    'Correct! Financial services have unique regulatory reporting requirements that must continue even during disasters.',
                    'Incorrect. Employee safety is universal, not unique.',
                    'Incorrect. Cost isn\'t a unique regulatory requirement.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Financial Services BCP', 'Regulatory Requirements'],
                    'tags' => ['regulatory-continuity', 'financial-services'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Return to Normal - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'The phase of returning from alternate sites to primary operations is called:',
                'options' => [
                    'Recovery',
                    'Restoration',
                    'Reconstitution',
                    'Resumption',
                ],
                'correct_options' => ['Reconstitution'],
                'justifications' => [
                    'Incorrect. Recovery is moving to alternate operations.',
                    'Incorrect. Restoration typically refers to data and system recovery.',
                    'Correct! Reconstitution is the phase of returning to normal operations at the primary site.',
                    'Incorrect. Resumption is continuing business, not returning to primary site.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Recovery Phases', 'Reconstitution'],
                    'tags' => ['reconstitution', 'recovery-phases'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Succession Planning - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Emergency succession planning ensures:',
                'options' => [
                    'Promotions during disasters',
                    'Predetermined authority when key personnel are unavailable',
                    'Salary increases',
                    'Retirement planning',
                ],
                'correct_options' => ['Predetermined authority when key personnel are unavailable'],
                'justifications' => [
                    'Incorrect. It\'s about authority, not career advancement.',
                    'Correct! Succession planning establishes who has decision authority when primary personnel are unavailable during crises.',
                    'Incorrect. Financial matters aren\'t the focus.',
                    'Incorrect. Emergency succession differs from retirement succession.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Succession Planning', 'Authority Delegation'],
                    'tags' => ['succession-planning', 'authority-delegation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Continuous Improvement - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Creating a culture of continuous BCP improvement requires:',
                'options' => [
                    'Annual reviews only',
                    'Embedding BCP thinking into change management and operations',
                    'Hiring more BCP staff',
                    'Expensive technology',
                ],
                'correct_options' => ['Embedding BCP thinking into change management and operations'],
                'justifications' => [
                    'Incorrect. Annual reviews alone don\'t create continuous improvement.',
                    'Correct! Continuous improvement requires BCP considerations in daily operations and all changes, not just periodic reviews.',
                    'Incorrect. More staff without culture change has limited impact.',
                    'Incorrect. Technology supports but doesn\'t create culture.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['Continuous Improvement', 'BCP Culture'],
                    'tags' => ['continuous-improvement', 'bcp-culture'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // RTO Action Requirements - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A business has defined the Recovery Time Objective (RTO) for its critical system as 60 minutes. What action does this specification primarily require the organization to take?',
                'options' => [
                    'Take backup every 60 minutes',
                    'Recover the system within 60 minutes',
                    'Repair the system within 60 minutes',
                    'Monitor the system every 60 minutes',
                ],
                'correct_options' => ['Recover the system within 60 minutes'],
                'justifications' => [
                    'This action is more relevant to the Recovery Point Objective (RPO), which deals with the amount of data loss that is acceptable.',
                    'The Recovery Time Objective (RTO) specifies the maximum acceptable amount of time to restore a system after a disruption. If the RTO is 60 minutes, the organization must ensure that the system can be recovered and operational within that timeframe to meet business continuity requirements.',
                    'While repairing the system is part of the recovery process, the RTO specifically focuses on the overall recovery and restoration of the system to operational status, not just repairs.',
                    'Monitoring the system is an important activity, but it does not directly address the requirement specified by the RTO.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['RTO Requirements', 'Recovery Planning'],
                    'tags' => ['rto', 'recovery-requirements', 'operational-recovery'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // RPO Action Requirements - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'If a business defines its RPO (Recovery Point Objective) as 30 minutes, which action does this specification primarily require?',
                'options' => [
                    'Take backup every 30 minutes',
                    'Recover the system within 30 minutes',
                    'Repair the system within 30 minutes',
                    'Monitor the system every 30 minutes',
                ],
                'correct_options' => ['Take backup every 30 minutes'],
                'justifications' => [
                    'The Recovery Point Objective (RPO) specifies the maximum acceptable amount of data loss measured in time. If the RPO is 30 minutes, it means the organization must ensure that data backups are taken at least every 30 minutes to minimize data loss in the event of a failure.',
                    'This action is related to the Recovery Time Objective (RTO), which specifies the maximum acceptable downtime after a disruption.',
                    'This action does not directly relate to either RPO or RTO but to the maintenance and repair times of systems.',
                    'Monitoring the system is an important practice, but it does not directly address the requirement specified by the RPO.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['RPO Requirements', 'Backup Strategy'],
                    'tags' => ['rpo', 'backup-requirements', 'data-protection'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // RPO Measurement Units - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which units are typically used to measure RPO (Recovery Point Objective)?',
                'options' => [
                    'Storage amount',
                    'Units of time',
                    'Number of transactions',
                    'Number of users',
                ],
                'correct_options' => ['Units of time'],
                'justifications' => [
                    'Storage amount measures data volume, which is not the standard unit for RPO.',
                    'RPO is a measure of the maximum acceptable amount of data loss measured in time. It indicates the point in time to which data must be recovered following a disruption. Therefore, it is typically expressed in units of time, such as minutes, hours, or days.',
                    'While the number of transactions could be indirectly related to data loss, it is not the standard unit for measuring RPO.',
                    'The number of users is not relevant to the measurement of RPO, as RPO focuses on the time frame for acceptable data loss.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['RPO Measurement', 'BCP Metrics'],
                    'tags' => ['rpo', 'measurement-units', 'time-based-metrics'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // BIA Primary Purpose - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company is conducting a Business Impact Analysis (BIA) to enhance its disaster recovery planning. The PRIMARY purpose of the BIA is to determine:',
                'options' => [
                    'Priority of restoration',
                    'Residual risk',
                    'Total cost of ownership',
                    'Single loss expectancy',
                ],
                'correct_options' => ['Priority of restoration'],
                'justifications' => [
                    'The primary purpose of a Business Impact Analysis (BIA) is to identify and prioritize critical business functions and processes. This helps in determining the order in which these functions should be restored after a disruption to minimize impact on the business.',
                    'Residual risk refers to the remaining risk after controls have been applied. This is more relevant to risk management than the primary focus of a BIA.',
                    'Total cost of ownership (TCO) pertains to the comprehensive costs associated with acquiring and operating an asset or system. While cost considerations may be part of the BIA, they are not its primary purpose.',
                    'Single loss expectancy (SLE) is a metric used in risk assessment to estimate the potential loss from a single event. It is not the primary focus of a BIA, which aims to evaluate the impact of disruptions on business operations.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['BIA Purpose', 'Recovery Prioritization'],
                    'tags' => ['bia', 'restoration-priority', 'critical-functions'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // BIA Timing - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'When is Business Impact Analysis (BIA) typically conducted?',
                'options' => [
                    'After Business Continuity Planning (BCP)',
                    'Before Business Continuity Planning (BCP)',
                    'After Disaster Recovery Planning (DRP)',
                    'During Business Continuity Planning (BCP)',
                ],
                'correct_options' => ['Before Business Continuity Planning (BCP)'],
                'justifications' => [
                    'Conducting a BIA after BCP would be counterproductive because the BIA is essential for identifying critical business functions and prioritizing them for the BCP.',
                    'The BIA is conducted before the BCP because it identifies and prioritizes critical business functions, the impact of their disruption, and helps in defining recovery strategies. The information gathered from the BIA is crucial for developing an effective BCP.',
                    'The BIA is typically conducted before both the BCP and DRP. The DRP is a component of the BCP and is based on the priorities and critical functions identified in the BIA.',
                    'While the BIA informs the BCP, it is considered a preliminary step that must be completed before the actual BCP process begins. The BIA provides the necessary information to create a comprehensive BCP.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['BIA Process', 'BCP Development'],
                    'tags' => ['bia-timing', 'bcp-sequence', 'planning-process'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // RPO/RTO Determination Authority - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'In the process of conducting a Business Impact Analysis (BIA), it is crucial to determine the appropriate Recovery Point Objective (RPO) and Recovery Time Objective (RTO) for the organization\'s critical systems. Who is the most suitable person or team to determine these objectives?',
                'options' => [
                    'IT department',
                    'Senior management',
                    'BCP coordinator',
                    'Process owners',
                ],
                'correct_options' => ['Process owners'],
                'justifications' => [
                    'While the IT department plays a significant role in implementing and managing the technical aspects of RPO and RTO, they may not have the comprehensive business perspective needed to set these objectives.',
                    'Senior management provides strategic direction and oversight, but they may not have the detailed understanding of specific processes required to accurately determine RPO and RTO.',
                    'The BCP coordinator facilitates the business continuity planning process, but they rely on input from various stakeholders to determine accurate RPO and RTO.',
                    'Process owners have the most detailed understanding of their specific business processes, including the impact of disruptions and the requirements for recovery. They are best positioned to determine the appropriate RPO and RTO for their critical systems in collaboration with other stakeholders.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['BIA Stakeholders', 'RPO/RTO Determination'],
                    'tags' => ['process-owners', 'rpo-rto-authority', 'stakeholder-roles'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // RTO Definition Scenario - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following defines \'How long can it take for our system to recover after we were notified of a business disruption?\'',
                'options' => [
                    'Recovery time objective (RTO)',
                    'Maximum tolerable downtime (MTD)',
                    'Recovery point objective (RPO)',
                    'Maximum tolerable period of disruption (MTPD)',
                ],
                'correct_options' => ['Recovery time objective (RTO)'],
                'justifications' => [
                    'The Recovery Time Objective (RTO) specifies the maximum acceptable amount of time that a system or process can be down after a disruption before it must be restored to avoid unacceptable consequences. It directly answers the question of how long it can take for the system to recover after being notified of a business disruption.',
                    'Maximum Tolerable Downtime (MTD) refers to the total amount of time that a business process can be inoperative before the organization\'s survival is at risk. It encompasses both the RTO and the time required to initiate the recovery process.',
                    'Recovery Point Objective (RPO) defines the maximum acceptable amount of data loss measured in time. It focuses on data recovery and backup intervals rather than the time it takes to recover the system.',
                    'Maximum Tolerable Period of Disruption (MTPD) is another term for MTD and represents the total time an organization can sustain a disruption before it threatens the organization\'s viability. It includes both the RTO and other recovery-related timeframes.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['RTO Definition', 'Recovery Metrics'],
                    'tags' => ['rto-definition', 'recovery-timeframe', 'system-recovery'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // RPO Data Loss Scenario - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization is assessing its disaster recovery capabilities and needs to understand the potential data loss in the event of a primary database corruption. Which of the following metrics could include the statement, \'If the primary database is corrupted by an incident, the organization might lose 30 seconds of data at the recovery site\'?',
                'options' => [
                    'Recovery Time Objective (RTO)',
                    'Maximum Tolerable Downtime (MTD)',
                    'Mean Time to Repair (MTTR)',
                    'Recovery Point Objective (RPO)',
                ],
                'correct_options' => ['Recovery Point Objective (RPO)'],
                'justifications' => [
                    'The Recovery Time Objective (RTO) specifies the maximum acceptable amount of time to restore a system or process after a disruption. It focuses on how quickly the system must be recovered, not on data loss.',
                    'Maximum Tolerable Downtime (MTD) refers to the total amount of time a business process can be inoperative before the organization\'s survival is at risk. It encompasses both RTO and the time required to initiate the recovery process but does not directly address data loss.',
                    'Mean Time to Repair (MTTR) measures the average time taken to repair a failed component or system. It focuses on the repair time, not on potential data loss.',
                    'The Recovery Point Objective (RPO) defines the maximum acceptable amount of data loss measured in time. It directly addresses the potential data loss in the event of an incident, making it the relevant metric for the given statement about losing 30 seconds of data.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Business Impact Analysis Dependencies',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Business Continuity Planning',
                    'references' => ['RPO Application', 'Data Loss Metrics'],
                    'tags' => ['rpo-scenario', 'data-loss', 'database-recovery'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        $createdCount = 0;
        DB::beginTransaction();

        try {
            foreach ($questions as $index => $questionData) {
                // Extract topic code for pivot table
                $topicCode = $questionData['topic_code'] ?? null;
                unset($questionData['topic_code']); // Remove before creating question

                // Create the question
                $question = Question::create($questionData);

                // Link to topic via pivot table if topic code provided
                if ($topicCode) {
                    $topic = DB::table('topics')->where('code', $topicCode)->first();
                    if ($topic) {
                        DB::table('question_topic')->insert([
                            'question_id' => $question->id,
                            'topic_id' => $topic->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        $this->command->warn("Topic not found: {$topicCode} for question index {$index}");
                    }
                }

                $createdCount++;
            }

            DB::commit();
            $this->command->info("✅ Seeded {$createdCount} Business Continuity Planning questions successfully!");

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Failed to seed questions: '.$e->getMessage());
            throw $e;
        }
    }
}
