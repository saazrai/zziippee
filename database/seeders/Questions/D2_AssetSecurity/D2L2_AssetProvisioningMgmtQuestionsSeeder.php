<?php

namespace Database\Seeders\Questions\D2_AssetSecurity;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D2L2_AssetProvisioningMgmtQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D2L2 Asset Provisioning & Management Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Data Ownership Roles (15 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'A healthcare system\'s Chief Medical Officer determines that patient genomic data should be classified as "Highly Restricted". The database team argues this will impact performance. Who has final authority?',
                'options' => [
                    'Database administrator as technical expert',
                    'Chief Medical Officer as data owner',
                    'IT Director as system owner',
                    'Compliance officer as regulatory expert',
                ],
                'correct_options' => ['Chief Medical Officer as data owner'],
                'justifications' => [
                    'Incorrect. Technical teams implement but don\'t determine classification.',
                    'Correct! As the designated data owner, the CMO has final authority over classification regardless of technical impacts.',
                    'Incorrect. System owners support data owners\' decisions.',
                    'Incorrect. Compliance advises but doesn\'t override owner authority.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Data Ownership', 'Classification Authority'],
                    'tags' => ['data-owner', 'authority-conflict'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'During a cloud migration, the data custodian discovers that the cloud provider\'s encryption doesn\'t meet the data owner\'s requirements. The custodian should:',
                'options' => [
                    'Proceed with migration using available encryption',
                    'Halt migration and escalate to data owner',
                    'Change the classification to match capabilities',
                    'Implement their own encryption solution',
                ],
                'correct_options' => ['Halt migration and escalate to data owner'],
                'justifications' => [
                    'Incorrect. Custodians cannot compromise owner requirements.',
                    'Correct! Custodians must escalate when they cannot meet owner-specified requirements.',
                    'Incorrect. Custodians cannot modify classifications.',
                    'Incorrect. This requires owner approval for the alternative approach.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Custodian Responsibilities', 'Escalation'],
                    'tags' => ['data-custodian', 'cloud-migration'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A data steward notices that marketing is using customer data in ways not originally approved by the data owner. The steward\'s responsibility is to:',
                'options' => [
                    'Approve the new use if it seems reasonable',
                    'Block access and notify the data owner',
                    'Document the new use for audit purposes',
                    'Request marketing to self-regulate',
                ],
                'correct_options' => ['Block access and notify the data owner'],
                'justifications' => [
                    'Incorrect. Stewards enforce, not expand, approved uses.',
                    'Correct! Data stewards must enforce owner-defined usage policies and escalate violations.',
                    'Incorrect. Documentation without action enables misuse.',
                    'Incorrect. Enforcement is the steward\'s responsibility.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Data Steward Role', 'Usage Enforcement'],
                    'tags' => ['data-steward', 'usage-violation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Under GDPR, a company using a cloud analytics service would be the data _____ while the cloud service would be the data _____:',
                'options' => [
                    'processor, controller',
                    'controller, processor',
                    'owner, custodian',
                    'custodian, owner',
                ],
                'correct_options' => ['controller, processor'],
                'justifications' => [
                    'Incorrect. These roles are reversed.',
                    'Correct! The company determines processing purposes (controller) while the cloud service processes on their behalf (processor).',
                    'Incorrect. These are different role frameworks.',
                    'Incorrect. Custodian/owner isn\'t the GDPR model.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['GDPR Roles', 'Controller vs Processor'],
                    'tags' => ['gdpr', 'controller-processor'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'When a data owner delegates classification decisions to multiple data stewards, conflicts between steward decisions should be:',
                'options' => [
                    'Resolved by IT department',
                    'Decided by majority vote',
                    'Escalated to the data owner',
                    'Left to the most senior steward',
                ],
                'correct_options' => ['Escalated to the data owner'],
                'justifications' => [
                    'Incorrect. IT doesn\'t have classification authority.',
                    'Incorrect. Classification isn\'t a democratic process.',
                    'Correct! Only data owners can resolve classification conflicts between their delegates.',
                    'Incorrect. Seniority doesn\'t override owner authority.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Delegation Conflicts', 'Owner Authority'],
                    'tags' => ['steward-conflicts', 'escalation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A business unit head (data owner) is leaving the company in 2 weeks. The handover process must include:',
                'options' => [
                    'Automatic transfer to their assistant',
                    'Formal documentation of all owned data assets and successor designation',
                    'Deletion of their access immediately',
                    'IT taking temporary ownership',
                ],
                'correct_options' => ['Formal documentation of all owned data assets and successor designation'],
                'justifications' => [
                    'Incorrect. Assistants may not have appropriate authority.',
                    'Correct! Proper handover requires documenting all data assets and formally designating qualified successors.',
                    'Incorrect. This leaves ownership vacant during transition.',
                    'Incorrect. IT provides technical, not business ownership.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Ownership Transition', 'Succession Planning'],
                    'tags' => ['ownership-handover', 'succession'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'In a joint venture, Company A provides customer data and Company B provides analytics capabilities. Data ownership:',
                'options' => [
                    'Transfers to Company B as processor',
                    'Remains with Company A',
                    'Becomes jointly shared',
                    'Transfers to the joint venture entity',
                ],
                'correct_options' => ['Remains with Company A'],
                'justifications' => [
                    'Incorrect. Processing doesn\'t transfer ownership.',
                    'Correct! Data ownership remains with the original company unless explicitly transferred through legal agreements.',
                    'Incorrect. Joint processing doesn\'t create joint ownership.',
                    'Incorrect. Requires explicit legal transfer.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Joint Ventures', 'Ownership Retention'],
                    'tags' => ['joint-venture', 'ownership-clarity'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A data custodian implements additional security controls beyond what the data owner specified. This is:',
                'options' => [
                    'Commendable proactive security',
                    'Exceeding authority without approval',
                    'Required due diligence',
                    'Industry best practice',
                ],
                'correct_options' => ['Exceeding authority without approval'],
                'justifications' => [
                    'Incorrect. Custodians need approval for changes.',
                    'Correct! Custodians must implement exactly what owners specify; additional controls require owner approval.',
                    'Incorrect. Due diligence follows owner requirements.',
                    'Incorrect. Best practices don\'t override owner authority.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Custodian Authority', 'Scope Limits'],
                    'tags' => ['custodian-scope', 'authority-limits'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The primary difference between a data controller and data processor under privacy regulations is:',
                'options' => [
                    'Technical capabilities',
                    'Decision-making authority over data use',
                    'Physical location',
                    'Company size',
                ],
                'correct_options' => ['Decision-making authority over data use'],
                'justifications' => [
                    'Incorrect. Both can have similar technical capabilities.',
                    'Correct! Controllers determine the purposes and means of processing, while processors act on controller instructions.',
                    'Incorrect. Location doesn\'t determine role.',
                    'Incorrect. Size is irrelevant to role determination.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Privacy Roles', 'Decision Authority'],
                    'tags' => ['controller-processor', 'decision-making'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A system administrator discovers they have been designated as data owner for logs they manage. This designation is:',
                'options' => [
                    'Appropriate given their technical knowledge',
                    'Inappropriate as they lack business context',
                    'Standard practice for technical data',
                    'Efficient role combination',
                ],
                'correct_options' => ['Inappropriate as they lack business context'],
                'justifications' => [
                    'Incorrect. Technical knowledge doesn\'t equal business ownership.',
                    'Correct! Data owners need business context to make value and risk decisions; technical staff are typically custodians.',
                    'Incorrect. Technical data still needs business ownership.',
                    'Incorrect. This creates conflicts of interest.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Role Separation', 'Owner Qualifications'],
                    'tags' => ['inappropriate-ownership', 'role-conflict'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data ownership in a subsidiary company typically:',
                'options' => [
                    'Automatically transfers to parent company',
                    'Remains with subsidiary unless legally transferred',
                    'Is shared equally',
                    'Depends on IT infrastructure',
                ],
                'correct_options' => ['Remains with subsidiary unless legally transferred'],
                'justifications' => [
                    'Incorrect. Ownership doesn\'t automatically transfer.',
                    'Correct! Subsidiaries retain data ownership as separate legal entities unless explicitly transferred.',
                    'Incorrect. Ownership isn\'t automatically shared.',
                    'Incorrect. Infrastructure doesn\'t determine ownership.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Subsidiary Ownership', 'Legal Entities'],
                    'tags' => ['subsidiary', 'ownership-boundaries'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'When outsourcing data processing, the organization\'s legal liability:',
                'options' => [
                    'Transfers entirely to the processor',
                    'Remains with the organization',
                    'Is eliminated through contracts',
                    'Becomes the insurance company\'s problem',
                ],
                'correct_options' => ['Remains with the organization'],
                'justifications' => [
                    'Incorrect. Liability cannot be fully transferred.',
                    'Correct! Organizations remain liable for their data even when processed by third parties.',
                    'Incorrect. Contracts can share but not eliminate liability.',
                    'Incorrect. Insurance covers losses but not liability.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Outsourcing Liability', 'Retained Responsibility'],
                    'tags' => ['outsourcing', 'liability-retention'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A data owner wants to grant their executive assistant full ownership rights during a vacation. This is:',
                'options' => [
                    'Acceptable for business continuity',
                    'Inappropriate without proper authority validation',
                    'Standard delegation practice',
                    'Efficient management',
                ],
                'correct_options' => ['Inappropriate without proper authority validation'],
                'justifications' => [
                    'Incorrect. Continuity needs proper delegation, not informal handoffs.',
                    'Correct! Ownership delegation requires formal processes and verification that delegates have appropriate authority.',
                    'Incorrect. This exceeds standard delegation practices.',
                    'Incorrect. Proper governance is more important than efficiency.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Delegation Authority', 'Temporary Transfer'],
                    'tags' => ['delegation', 'authority-validation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'In a data breach, the data processor\'s primary obligation is to:',
                'options' => [
                    'Notify affected individuals directly',
                    'Notify the data controller immediately',
                    'Contact media outlets',
                    'Fix the vulnerability first',
                ],
                'correct_options' => ['Notify the data controller immediately'],
                'justifications' => [
                    'Incorrect. Controllers handle individual notifications.',
                    'Correct! Processors must immediately notify controllers who then manage breach response and notifications.',
                    'Incorrect. Media contact is controller\'s decision.',
                    'Incorrect. Notification is the immediate priority.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Breach Notification', 'Processor Obligations'],
                    'tags' => ['data-breach', 'processor-duties'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cross-functional data ownership conflicts are BEST resolved through:',
                'options' => [
                    'IT department arbitration',
                    'Executive governance committee',
                    'First-come-first-served basis',
                    'Joint ownership agreements',
                ],
                'correct_options' => ['Executive governance committee'],
                'justifications' => [
                    'Incorrect. IT lacks business authority for ownership decisions.',
                    'Correct! Executive governance committees have the authority and perspective to resolve cross-functional ownership disputes.',
                    'Incorrect. Timing doesn\'t determine ownership rights.',
                    'Incorrect. Joint ownership often creates more conflicts.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Governance Committees', 'Conflict Resolution'],
                    'tags' => ['ownership-conflicts', 'governance'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // RACI Matrices (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'In an asset management RACI matrix, only one person/role can be:',
                'options' => [
                    'Responsible',
                    'Accountable',
                    'Consulted',
                    'Informed',
                ],
                'correct_options' => ['Accountable'],
                'justifications' => [
                    'Incorrect. Multiple people can share responsibility.',
                    'Correct! Only one person/role can be accountable (the "A") to ensure clear ownership and decision authority.',
                    'Incorrect. Many stakeholders can be consulted.',
                    'Incorrect. Many people can be informed.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['RACI Matrix', 'Accountability Principle'],
                    'tags' => ['raci', 'single-accountability'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'For data classification decisions, the RACI matrix would typically show the data owner as:',
                'options' => [
                    'Responsible only',
                    'Accountable and possibly Responsible',
                    'Consulted only',
                    'Informed only',
                ],
                'correct_options' => ['Accountable and possibly Responsible'],
                'justifications' => [
                    'Incorrect. Owners must be accountable, not just responsible.',
                    'Correct! Data owners are accountable for classification decisions and may also be responsible for making them.',
                    'Incorrect. Owners decide, not just advise.',
                    'Incorrect. Owners are decision makers, not observers.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['RACI Application', 'Owner Roles'],
                    'tags' => ['raci', 'data-owner-role'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A RACI matrix shows IT Security as "C" (Consulted) for asset provisioning. This means IT Security:',
                'options' => [
                    'Makes the final decision',
                    'Provides input before decisions',
                    'Is notified after decisions',
                    'Implements the decision',
                ],
                'correct_options' => ['Provides input before decisions'],
                'justifications' => [
                    'Incorrect. Consulted means advisory, not decision-making.',
                    'Correct! Being Consulted means providing input and expertise before decisions are made.',
                    'Incorrect. That would be Informed, not Consulted.',
                    'Incorrect. Implementation is Responsible, not Consulted.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['RACI Roles', 'Consulted Definition'],
                    'tags' => ['raci', 'consulted-role'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'When creating a RACI matrix for asset disposal, external auditors would typically be marked as:',
                'options' => [
                    'Accountable',
                    'Responsible',
                    'Consulted',
                    'Informed',
                ],
                'correct_options' => ['Informed'],
                'justifications' => [
                    'Incorrect. External auditors don\'t own internal processes.',
                    'Incorrect. They don\'t execute disposal activities.',
                    'Incorrect. Consultation implies input before action.',
                    'Correct! External auditors need to be informed of disposal activities for compliance verification.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['RACI for Auditors', 'External Stakeholders'],
                    'tags' => ['raci', 'auditor-role'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A RACI matrix with multiple "A"s (Accountable) for the same activity indicates:',
                'options' => [
                    'Strong governance',
                    'Shared responsibility',
                    'Design flaw requiring correction',
                    'Efficient management',
                ],
                'correct_options' => ['Design flaw requiring correction'],
                'justifications' => [
                    'Incorrect. Multiple accountables weakens governance.',
                    'Incorrect. Responsibility can be shared, accountability cannot.',
                    'Correct! Having multiple Accountables violates RACI principles and creates confusion about final authority.',
                    'Incorrect. This creates inefficiency and conflict.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['RACI Principles', 'Single Accountability'],
                    'tags' => ['raci-flaw', 'multiple-accountable'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The "RASCI" variant of RACI adds which role?',
                'options' => [
                    'Supervisor',
                    'Support',
                    'Security',
                    'Stakeholder',
                ],
                'correct_options' => ['Support'],
                'justifications' => [
                    'Incorrect. Supervisor is not the added role.',
                    'Correct! RASCI adds "Support" to distinguish those who provide resources from those doing the work.',
                    'Incorrect. Security is not the standard addition.',
                    'Incorrect. Stakeholders are covered by other roles.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['RASCI Model', 'Support Role'],
                    'tags' => ['rasci', 'support-role'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'In asset lifecycle management, the CFO is "Accountable" for asset valuation while the accounting team is "Responsible". If valuations are consistently wrong, primary accountability lies with:',
                'options' => [
                    'The accounting team for poor execution',
                    'The CFO for inadequate oversight',
                    'Both equally',
                    'External auditors',
                ],
                'correct_options' => ['The CFO for inadequate oversight'],
                'justifications' => [
                    'Incorrect. Responsible parties execute but don\'t own outcomes.',
                    'Correct! The Accountable party (CFO) owns the outcome regardless of who performs the work.',
                    'Incorrect. Accountability is singular, not shared.',
                    'Incorrect. Auditors verify but don\'t own the process.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Accountability Ownership', 'RACI Responsibility'],
                    'tags' => ['accountability', 'outcome-ownership'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Legal counsel in an asset management RACI should be "Consulted" rather than "Responsible" because:',
                'options' => [
                    'Lawyers are too expensive',
                    'They provide expertise but don\'t execute operations',
                    'Legal review slows processes',
                    'They lack technical knowledge',
                ],
                'correct_options' => ['They provide expertise but don\'t execute operations'],
                'justifications' => [
                    'Incorrect. Cost doesn\'t determine RACI placement.',
                    'Correct! Legal provides expert input (Consulted) but doesn\'t execute operational asset management (Responsible).',
                    'Incorrect. Process speed doesn\'t determine roles.',
                    'Incorrect. Technical knowledge isn\'t the differentiator.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['RACI Role Assignment', 'Advisory vs Execution'],
                    'tags' => ['raci', 'legal-counsel-role'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A RACI chart for emergency asset recovery shows no one assigned as "Accountable". The primary risk is:',
                'options' => [
                    'Slow response time',
                    'No clear decision authority during crisis',
                    'Documentation gaps',
                    'Training deficiencies',
                ],
                'correct_options' => ['No clear decision authority during crisis'],
                'justifications' => [
                    'Incorrect. Speed is affected but not the primary risk.',
                    'Correct! Without clear accountability, critical decisions lack authority during emergency recovery.',
                    'Incorrect. Documentation is secondary to decision authority.',
                    'Incorrect. Training doesn\'t address accountability gaps.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Emergency RACI', 'Crisis Authority'],
                    'tags' => ['raci-gap', 'emergency-recovery'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'When implementing automated asset provisioning, the RACI matrix should:',
                'options' => [
                    'Eliminate human roles',
                    'Maintain human accountability with system responsibility',
                    'Make the system accountable',
                    'Only include IT roles',
                ],
                'correct_options' => ['Maintain human accountability with system responsibility'],
                'justifications' => [
                    'Incorrect. Automation doesn\'t eliminate human oversight.',
                    'Correct! Humans remain accountable while automated systems can be responsible for execution.',
                    'Incorrect. Systems cannot be accountable in RACI.',
                    'Incorrect. Business stakeholders remain involved.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Automated RACI', 'Human Accountability'],
                    'tags' => ['automation', 'raci-accountability'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Asset Inventory Management (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'An effective asset inventory system must track all of the following EXCEPT:',
                'options' => [
                    'Asset location and ownership',
                    'Employee opinions about assets',
                    'Asset value and classification',
                    'Maintenance and lifecycle status',
                ],
                'correct_options' => ['Employee opinions about assets'],
                'justifications' => [
                    'Incorrect. Location and ownership are essential tracking elements.',
                    'Correct! Employee opinions are subjective and not required inventory data.',
                    'Incorrect. Value and classification drive protection requirements.',
                    'Incorrect. Lifecycle tracking ensures timely updates and disposal.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Asset Inventory', 'Required Elements'],
                    'tags' => ['inventory-requirements', 'tracking-elements'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Auto-discovery tools for asset inventory are LEAST effective at finding:',
                'options' => [
                    'Network-connected devices',
                    'Air-gapped systems and offline media',
                    'Virtual machines',
                    'Cloud instances',
                ],
                'correct_options' => ['Air-gapped systems and offline media'],
                'justifications' => [
                    'Incorrect. Network devices are easily discovered.',
                    'Correct! Auto-discovery requires network connectivity; air-gapped and offline assets need manual inventory.',
                    'Incorrect. VMs are discoverable through hypervisor APIs.',
                    'Incorrect. Cloud APIs enable discovery.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Auto-Discovery Limits', 'Manual Inventory'],
                    'tags' => ['auto-discovery', 'air-gapped-assets'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Shadow IT assets pose inventory challenges primarily because:',
                'options' => [
                    'They are too expensive',
                    'They bypass official procurement and inventory processes',
                    'They use old technology',
                    'They are cloud-based',
                ],
                'correct_options' => ['They bypass official procurement and inventory processes'],
                'justifications' => [
                    'Incorrect. Cost isn\'t the inventory challenge.',
                    'Correct! Shadow IT circumvents official channels, making assets invisible to standard inventory processes.',
                    'Incorrect. Technology age isn\'t the issue.',
                    'Incorrect. Cloud can be inventoried if known.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Shadow IT', 'Inventory Gaps'],
                    'tags' => ['shadow-it', 'inventory-challenges'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Asset tagging standards should include unique identifiers that:',
                'options' => [
                    'Change with each inventory cycle',
                    'Remain persistent throughout asset lifecycle',
                    'Match employee ID numbers',
                    'Are reused after disposal',
                ],
                'correct_options' => ['Remain persistent throughout asset lifecycle'],
                'justifications' => [
                    'Incorrect. Changing IDs breaks historical tracking.',
                    'Correct! Persistent unique identifiers enable lifecycle tracking and historical analysis.',
                    'Incorrect. Assets outlive employee assignments.',
                    'Incorrect. Reusing IDs creates confusion and audit issues.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Asset Tagging', 'Unique Identifiers'],
                    'tags' => ['asset-tagging', 'persistent-ids'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Configuration Management Database (CMDB) relationship mapping is critical for:',
                'options' => [
                    'Reducing storage costs',
                    'Understanding asset dependencies and impact analysis',
                    'Improving network speed',
                    'Employee satisfaction',
                ],
                'correct_options' => ['Understanding asset dependencies and impact analysis'],
                'justifications' => [
                    'Incorrect. CMDB isn\'t about storage optimization.',
                    'Correct! CMDB relationships reveal dependencies critical for change impact analysis and incident response.',
                    'Incorrect. Performance isn\'t the primary benefit.',
                    'Incorrect. CMDB is for technical management, not HR.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['CMDB', 'Relationship Mapping'],
                    'tags' => ['cmdb', 'dependency-mapping'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Software asset inventory must track licenses to:',
                'options' => [
                    'Impress auditors',
                    'Ensure compliance and avoid legal penalties',
                    'Reduce software functionality',
                    'Limit user access',
                ],
                'correct_options' => ['Ensure compliance and avoid legal penalties'],
                'justifications' => [
                    'Incorrect. Compliance, not impression, is the goal.',
                    'Correct! License tracking ensures legal compliance and avoids significant penalties for over-deployment.',
                    'Incorrect. Licenses don\'t affect functionality.',
                    'Incorrect. Access control is separate from licensing.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Software Licensing', 'Compliance Tracking'],
                    'tags' => ['software-inventory', 'license-compliance'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The "Five W\'s" of asset inventory include all EXCEPT:',
                'options' => [
                    'What (asset description)',
                    'Where (location)',
                    'Whether (conditional status)',
                    'Who (owner/custodian)',
                ],
                'correct_options' => ['Whether (conditional status)'],
                'justifications' => [
                    'Incorrect. What identifies the asset.',
                    'Incorrect. Where tracks location.',
                    'Correct! "Whether" is not part of the standard Five W\'s (What, Where, When, Who, Why).',
                    'Incorrect. Who tracks responsibility.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Inventory Fundamentals', 'Five Ws'],
                    'tags' => ['inventory-basics', 'five-ws'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Continuous asset inventory validation is BEST achieved through:',
                'options' => [
                    'Annual physical counts only',
                    'Automated scanning with periodic physical verification',
                    'Employee self-reporting',
                    'Vendor attestations',
                ],
                'correct_options' => ['Automated scanning with periodic physical verification'],
                'justifications' => [
                    'Incorrect. Annual counts miss interim changes.',
                    'Correct! Combining automated discovery with physical checks provides continuous accuracy.',
                    'Incorrect. Self-reporting is unreliable and incomplete.',
                    'Incorrect. Vendors only know their own assets.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Continuous Inventory', 'Validation Methods'],
                    'tags' => ['continuous-validation', 'inventory-accuracy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mobile device inventory challenges include all EXCEPT:',
                'options' => [
                    'Devices moving between networks',
                    'Personal vs corporate ownership',
                    'Static IP addresses',
                    'Multiple form factors',
                ],
                'correct_options' => ['Static IP addresses'],
                'justifications' => [
                    'Incorrect. Mobility creates tracking challenges.',
                    'Incorrect. BYOD complicates inventory boundaries.',
                    'Correct! Mobile devices typically use dynamic, not static IPs, which is actually a challenge.',
                    'Incorrect. Diverse devices complicate standardization.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Mobile Device Inventory', 'BYOD Challenges'],
                    'tags' => ['mobile-inventory', 'byod'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Asset inventory reconciliation between multiple systems should:',
                'options' => [
                    'Always trust the newest system',
                    'Identify and investigate discrepancies',
                    'Average the different counts',
                    'Use the highest count for safety',
                ],
                'correct_options' => ['Identify and investigate discrepancies'],
                'justifications' => [
                    'Incorrect. Newer doesn\'t mean more accurate.',
                    'Correct! Discrepancies indicate inventory gaps requiring investigation and resolution.',
                    'Incorrect. Averaging hides real issues.',
                    'Incorrect. Higher counts may include disposed assets.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Inventory Reconciliation', 'Discrepancy Analysis'],
                    'tags' => ['reconciliation', 'discrepancy-management'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Asset Lifecycle (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'The asset lifecycle phase with the HIGHEST security risk is typically:',
                'options' => [
                    'Procurement',
                    'Deployment',
                    'Maintenance',
                    'Disposal',
                ],
                'correct_options' => ['Disposal'],
                'justifications' => [
                    'Incorrect. Procurement has supply chain but not data risks.',
                    'Incorrect. Deployment has configuration risks but controls exist.',
                    'Incorrect. Maintenance has steady-state controls.',
                    'Correct! Disposal phase risks data exposure through improper sanitization or physical device loss.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Asset Lifecycle', 'Disposal Risks'],
                    'tags' => ['lifecycle-phases', 'disposal-risk'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Technology refresh cycles should be based primarily on:',
                'options' => [
                    'Fixed time periods',
                    'Risk assessment and business needs',
                    'Vendor sales cycles',
                    'Budget availability',
                ],
                'correct_options' => ['Risk assessment and business needs'],
                'justifications' => [
                    'Incorrect. Arbitrary timeframes ignore actual needs.',
                    'Correct! Refresh cycles should align with security risks, support status, and business requirements.',
                    'Incorrect. Vendor interests don\'t align with organization needs.',
                    'Incorrect. Budget is a constraint, not a driver.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Technology Refresh', 'Risk-Based Planning'],
                    'tags' => ['refresh-cycles', 'risk-based'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Asset lifecycle "sweating" (extending use beyond recommended) creates risks of:',
                'options' => [
                    'Improved ROI only',
                    'Unpatched vulnerabilities and compliance issues',
                    'Employee satisfaction',
                    'Reduced maintenance costs',
                ],
                'correct_options' => ['Unpatched vulnerabilities and compliance issues'],
                'justifications' => [
                    'Incorrect. ROI improves but risks increase.',
                    'Correct! Extended use often means unsupported systems with unpatched vulnerabilities and compliance gaps.',
                    'Incorrect. Old equipment frustrates users.',
                    'Incorrect. Maintenance costs typically increase.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Asset Sweating', 'Extended Use Risks'],
                    'tags' => ['lifecycle-extension', 'vulnerability-risk'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Leased asset end-of-term requirements typically include:',
                'options' => [
                    'Simply returning the equipment',
                    'Data sanitization certification before return',
                    'Purchasing the equipment',
                    'Destroying the equipment',
                ],
                'correct_options' => ['Data sanitization certification before return'],
                'justifications' => [
                    'Incorrect. Data must be removed before return.',
                    'Correct! Leased assets must be sanitized with certification to prevent data exposure.',
                    'Incorrect. Purchase is optional, not required.',
                    'Incorrect. Destruction violates lease terms.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Lease Management', 'Data Sanitization'],
                    'tags' => ['leased-assets', 'end-of-term'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Premature asset disposal might be triggered by:',
                'options' => [
                    'Reaching depreciation schedule',
                    'Critical security vulnerabilities with no patches',
                    'New model availability',
                    'Warranty expiration',
                ],
                'correct_options' => ['Critical security vulnerabilities with no patches'],
                'justifications' => [
                    'Incorrect. Depreciation is accounting, not operational.',
                    'Correct! Unpatched critical vulnerabilities may necessitate early disposal to protect the organization.',
                    'Incorrect. New models alone don\'t require disposal.',
                    'Incorrect. Assets work beyond warranty.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Premature Disposal', 'Security Triggers'],
                    'tags' => ['early-disposal', 'vulnerability-driven'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Asset redeployment between business units requires:',
                'options' => [
                    'Physical movement only',
                    'Complete sanitization and reconfiguration',
                    'Management approval only',
                    'No special procedures',
                ],
                'correct_options' => ['Complete sanitization and reconfiguration'],
                'justifications' => [
                    'Incorrect. Data and configuration must be addressed.',
                    'Correct! Redeployment requires removing previous data and configuring for new requirements.',
                    'Incorrect. Technical procedures are also required.',
                    'Incorrect. Redeployment has security requirements.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Asset Redeployment', 'Sanitization'],
                    'tags' => ['redeployment', 'reconfiguration'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The "bathtub curve" in asset reliability indicates:',
                'options' => [
                    'Constant failure rate',
                    'High early and late-life failures',
                    'Improving reliability over time',
                    'Random failure patterns',
                ],
                'correct_options' => ['High early and late-life failures'],
                'justifications' => [
                    'Incorrect. The curve shows varying rates.',
                    'Correct! The bathtub curve shows high failure rates early (infant mortality) and late (wear-out) with stability between.',
                    'Incorrect. Reliability degrades in late life.',
                    'Incorrect. The pattern is predictable, not random.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Bathtub Curve', 'Reliability Patterns'],
                    'tags' => ['reliability', 'failure-patterns'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mean Time Between Failures (MTBF) data is MOST useful for:',
                'options' => [
                    'Determining asset color schemes',
                    'Planning preventive maintenance and replacements',
                    'Setting access permissions',
                    'Calculating depreciation',
                ],
                'correct_options' => ['Planning preventive maintenance and replacements'],
                'justifications' => [
                    'Incorrect. MTBF is about reliability, not aesthetics.',
                    'Correct! MTBF data helps predict failures and plan maintenance schedules and replacement timing.',
                    'Incorrect. Access control is unrelated to failure rates.',
                    'Incorrect. Depreciation is financial, not operational.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['MTBF', 'Maintenance Planning'],
                    'tags' => ['mtbf', 'preventive-maintenance'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Software asset lifecycle differs from hardware because:',
                'options' => [
                    'Software doesn\'t degrade physically',
                    'Software is always cheaper',
                    'Software doesn\'t need updates',
                    'Software has no disposal phase',
                ],
                'correct_options' => ['Software doesn\'t degrade physically'],
                'justifications' => [
                    'Correct! Software doesn\'t wear out but becomes obsolete or unsupported, unlike physical hardware degradation.',
                    'Incorrect. Enterprise software can be very expensive.',
                    'Incorrect. Software requires constant updates.',
                    'Incorrect. Software licenses need proper termination.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Software Lifecycle', 'Hardware Comparison'],
                    'tags' => ['software-lifecycle', 'degradation-patterns'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Lifecycle cost analysis should include all EXCEPT:',
                'options' => [
                    'Acquisition costs',
                    'Operational expenses',
                    'Disposal costs',
                    'Competitor pricing',
                ],
                'correct_options' => ['Competitor pricing'],
                'justifications' => [
                    'Incorrect. Purchase price is part of TCO.',
                    'Incorrect. Operating costs are major TCO component.',
                    'Incorrect. Disposal costs complete the lifecycle.',
                    'Correct! Competitor pricing is market intelligence, not part of your asset\'s lifecycle costs.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['TCO Analysis', 'Lifecycle Costing'],
                    'tags' => ['tco', 'lifecycle-costs'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Third-Party Management (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Before sharing classified data with a third-party processor, the FIRST requirement is:',
                'options' => [
                    'Technical capability assessment',
                    'Due diligence and contractual agreements',
                    'Lower pricing than competitors',
                    'Latest technology platform',
                ],
                'correct_options' => ['Due diligence and contractual agreements'],
                'justifications' => [
                    'Incorrect. Legal framework comes before technical assessment.',
                    'Correct! Due diligence verifies security capability and contracts establish legal obligations before sharing.',
                    'Incorrect. Security trumps cost considerations.',
                    'Incorrect. Technology age is less important than security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Third-Party Due Diligence', 'Contractual Security'],
                    'tags' => ['third-party', 'due-diligence'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Right to audit clauses in third-party contracts should specify:',
                'options' => [
                    'Unlimited access at any time',
                    'Reasonable notice and scope parameters',
                    'Annual audits only',
                    'No audit rights to protect vendor IP',
                ],
                'correct_options' => ['Reasonable notice and scope parameters'],
                'justifications' => [
                    'Incorrect. Unlimited access is unrealistic and disruptive.',
                    'Correct! Audit rights need balance between oversight needs and operational practicality.',
                    'Incorrect. Incident-driven audits may be needed.',
                    'Incorrect. Audit rights are essential for security assurance.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Audit Rights', 'Contract Terms'],
                    'tags' => ['audit-clauses', 'third-party-contracts'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Fourth-party risk (your vendor\'s vendors) is BEST managed through:',
                'options' => [
                    'Ignoring as not your responsibility',
                    'Contractual flow-down requirements',
                    'Direct contracts with all parties',
                    'Avoiding vendors with subcontractors',
                ],
                'correct_options' => ['Contractual flow-down requirements'],
                'justifications' => [
                    'Incorrect. Fourth-party risk affects your security.',
                    'Correct! Flow-down clauses require vendors to impose similar security requirements on their subcontractors.',
                    'Incorrect. Direct relationships aren\'t scalable.',
                    'Incorrect. Most vendors use subcontractors.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Fourth-Party Risk', 'Flow-Down Clauses'],
                    'tags' => ['fourth-party', 'supply-chain'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Service Level Agreement (SLA) metrics for data security should include:',
                'options' => [
                    'Uptime percentage only',
                    'Incident response time and breach notification',
                    'Cost per transaction',
                    'Customer satisfaction scores',
                ],
                'correct_options' => ['Incident response time and breach notification'],
                'justifications' => [
                    'Incorrect. Availability doesn\'t address security.',
                    'Correct! Security SLAs must specify incident response times and breach notification requirements.',
                    'Incorrect. Cost metrics don\'t measure security.',
                    'Incorrect. Satisfaction doesn\'t equal security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Security SLAs', 'Performance Metrics'],
                    'tags' => ['sla', 'security-metrics'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Vendor lock-in risk is BEST mitigated through:',
                'options' => [
                    'Using only open-source solutions',
                    'Data portability and exit clauses',
                    'Long-term contracts',
                    'Avoiding cloud services',
                ],
                'correct_options' => ['Data portability and exit clauses'],
                'justifications' => [
                    'Incorrect. Open source still has migration challenges.',
                    'Correct! Ensuring data portability and clear exit procedures prevents vendor lock-in.',
                    'Incorrect. Long contracts increase lock-in.',
                    'Incorrect. All platforms have lock-in potential.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Vendor Lock-in', 'Exit Strategy'],
                    'tags' => ['vendor-lock-in', 'portability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Third-party security assessments should be conducted:',
                'options' => [
                    'Only at contract signing',
                    'Continuously throughout the relationship',
                    'When problems occur',
                    'Never - trust vendor attestations',
                ],
                'correct_options' => ['Continuously throughout the relationship'],
                'justifications' => [
                    'Incorrect. Security posture changes over time.',
                    'Correct! Continuous assessment ensures ongoing security as threats and capabilities evolve.',
                    'Incorrect. Reactive assessment is too late.',
                    'Incorrect. Trust but verify is essential.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Continuous Assessment', 'Vendor Monitoring'],
                    'tags' => ['third-party-assessment', 'continuous-monitoring'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data residency requirements in vendor contracts address:',
                'options' => [
                    'Vendor office locations',
                    'Geographic restrictions on data storage and processing',
                    'Employee citizenship',
                    'Time zone preferences',
                ],
                'correct_options' => ['Geographic restrictions on data storage and processing'],
                'justifications' => [
                    'Incorrect. Office location doesn\'t determine data location.',
                    'Correct! Data residency clauses specify allowed geographic locations for data storage and processing.',
                    'Incorrect. Employee location is separate from data location.',
                    'Incorrect. Time zones don\'t affect residency requirements.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Data Residency', 'Geographic Restrictions'],
                    'tags' => ['data-residency', 'geographic-controls'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Liability caps in vendor contracts should be:',
                'options' => [
                    'Unlimited for all breaches',
                    'Proportional to risk and contract value',
                    'Capped at $1 for all issues',
                    'Excluded entirely',
                ],
                'correct_options' => ['Proportional to risk and contract value'],
                'justifications' => [
                    'Incorrect. Unlimited liability is rarely accepted.',
                    'Correct! Liability caps should reflect the actual risk and value of services provided.',
                    'Incorrect. Nominal caps provide no real protection.',
                    'Incorrect. Some liability coverage is necessary.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Liability Management', 'Risk Proportion'],
                    'tags' => ['liability-caps', 'risk-based-contracts'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Vendor bankruptcy poses data risks primarily through:',
                'options' => [
                    'Immediate data deletion',
                    'Loss of control during asset liquidation',
                    'Automatic public disclosure',
                    'Transfer to competitors',
                ],
                'correct_options' => ['Loss of control during asset liquidation'],
                'justifications' => [
                    'Incorrect. Data isn\'t automatically deleted.',
                    'Correct! Bankruptcy proceedings may result in data assets being sold or transferred without client control.',
                    'Incorrect. Bankruptcy doesn\'t mandate disclosure.',
                    'Incorrect. Competitors aren\'t automatic recipients.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Vendor Bankruptcy', 'Data Control'],
                    'tags' => ['bankruptcy-risk', 'asset-liquidation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Multi-vendor environments require special attention to:',
                'options' => [
                    'Vendor competition only',
                    'Integration security and responsibility boundaries',
                    'Cost optimization only',
                    'Vendor social events',
                ],
                'correct_options' => ['Integration security and responsibility boundaries'],
                'justifications' => [
                    'Incorrect. Competition is less important than integration.',
                    'Correct! Multi-vendor environments create security gaps at integration points and unclear responsibilities.',
                    'Incorrect. Security trumps cost optimization.',
                    'Incorrect. Social aspects are irrelevant to security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Multi-Vendor Management', 'Integration Security'],
                    'tags' => ['multi-vendor', 'integration-risks'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Asset Valuation (8 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'The MOST important factor in information asset valuation is:',
                'options' => [
                    'Storage cost',
                    'Business impact if compromised',
                    'File size',
                    'Creation date',
                ],
                'correct_options' => ['Business impact if compromised'],
                'justifications' => [
                    'Incorrect. Storage is a minor cost component.',
                    'Correct! Asset value derives from business impact of loss, disclosure, or unavailability.',
                    'Incorrect. Size doesn\'t correlate with value.',
                    'Incorrect. Age doesn\'t determine current value.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Asset Valuation', 'Business Impact'],
                    'tags' => ['valuation', 'business-impact'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Intellectual property valuation methods include all EXCEPT:',
                'options' => [
                    'Cost approach (development costs)',
                    'Market approach (comparable sales)',
                    'Weight approach (physical mass)',
                    'Income approach (future earnings)',
                ],
                'correct_options' => ['Weight approach (physical mass)'],
                'justifications' => [
                    'Incorrect. Cost approach is a standard method.',
                    'Incorrect. Market comparison is valid.',
                    'Correct! Physical weight is irrelevant to intellectual property valuation.',
                    'Incorrect. Income approach is common for IP.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['IP Valuation', 'Valuation Methods'],
                    'tags' => ['intellectual-property', 'valuation-methods'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Customer data asset value should consider:',
                'options' => [
                    'Only direct revenue generation',
                    'Regulatory fines and reputation damage',
                    'Storage costs only',
                    'Number of records only',
                ],
                'correct_options' => ['Regulatory fines and reputation damage'],
                'justifications' => [
                    'Incorrect. Indirect costs often exceed direct revenue.',
                    'Correct! Customer data value includes breach costs like regulatory fines and reputation damage.',
                    'Incorrect. Storage is minimal compared to breach costs.',
                    'Incorrect. Record count doesn\'t capture full impact.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Data Valuation', 'Breach Costs'],
                    'tags' => ['customer-data', 'breach-impact'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Depreciation affects information asset:',
                'options' => [
                    'Security classification',
                    'Financial reporting only',
                    'Access permissions',
                    'Encryption requirements',
                ],
                'correct_options' => ['Financial reporting only'],
                'justifications' => [
                    'Incorrect. Classification is based on sensitivity, not accounting.',
                    'Correct! Depreciation is an accounting concept that doesn\'t affect security requirements.',
                    'Incorrect. Access is based on need, not depreciation.',
                    'Incorrect. Encryption needs don\'t change with depreciation.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Depreciation', 'Security vs Accounting'],
                    'tags' => ['depreciation', 'financial-reporting'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The "data as an asset" model requires:',
                'options' => [
                    'Treating all data equally',
                    'Formal valuation and lifecycle management',
                    'Unlimited retention',
                    'Public disclosure',
                ],
                'correct_options' => ['Formal valuation and lifecycle management'],
                'justifications' => [
                    'Incorrect. Data has varying values requiring different treatment.',
                    'Correct! Treating data as an asset requires formal valuation processes and lifecycle management.',
                    'Incorrect. Assets require disposal when value expires.',
                    'Incorrect. Asset status doesn\'t mandate disclosure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Data as Asset', 'Asset Management'],
                    'tags' => ['data-asset-model', 'lifecycle-management'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Trade secret valuation differs from patent valuation because:',
                'options' => [
                    'Trade secrets have no value',
                    'Trade secrets have indefinite protection if maintained',
                    'Patents are always more valuable',
                    'Trade secrets require publication',
                ],
                'correct_options' => ['Trade secrets have indefinite protection if maintained'],
                'justifications' => [
                    'Incorrect. Trade secrets can be extremely valuable.',
                    'Correct! Unlike patents with fixed terms, trade secrets can maintain value indefinitely if properly protected.',
                    'Incorrect. Value depends on the specific IP.',
                    'Incorrect. Publication destroys trade secret status.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Trade Secret Valuation', 'IP Comparison'],
                    'tags' => ['trade-secrets', 'patent-comparison'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Asset value calculations for insurance purposes should:',
                'options' => [
                    'Minimize values to reduce premiums',
                    'Include replacement and business interruption costs',
                    'Only cover hardware costs',
                    'Exclude intangible assets',
                ],
                'correct_options' => ['Include replacement and business interruption costs'],
                'justifications' => [
                    'Incorrect. Underinsurance creates coverage gaps.',
                    'Correct! Insurance valuation must include full replacement costs plus business interruption impacts.',
                    'Incorrect. Data and software costs often exceed hardware.',
                    'Incorrect. Intangible assets need coverage too.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Insurance Valuation', 'Coverage Planning'],
                    'tags' => ['insurance', 'asset-valuation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Dynamic asset valuation adjusts values based on:',
                'options' => [
                    'Fixed annual schedules',
                    'Changing threats and business context',
                    'Storage location only',
                    'Original purchase price',
                ],
                'correct_options' => ['Changing threats and business context'],
                'justifications' => [
                    'Incorrect. Fixed schedules miss contextual changes.',
                    'Correct! Dynamic valuation reflects changing threat landscapes and evolving business importance.',
                    'Incorrect. Location is one factor among many.',
                    'Incorrect. Purchase price becomes irrelevant over time.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Dynamic Valuation', 'Context-Based Value'],
                    'tags' => ['dynamic-valuation', 'threat-context'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Provisioning/Deprovisioning (7 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Zero-touch provisioning in secure environments requires:',
                'options' => [
                    'No security controls',
                    'Pre-configured security templates and attestation',
                    'Manual configuration only',
                    'Vendor default settings',
                ],
                'correct_options' => ['Pre-configured security templates and attestation'],
                'justifications' => [
                    'Incorrect. Zero-touch needs more, not less security.',
                    'Correct! Automated provisioning requires secure templates and device attestation to maintain security.',
                    'Incorrect. Zero-touch means automation, not manual.',
                    'Incorrect. Vendor defaults are rarely secure.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Zero-Touch Provisioning', 'Secure Automation'],
                    'tags' => ['zero-touch', 'automated-provisioning'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Emergency asset provisioning procedures should:',
                'options' => [
                    'Bypass all security controls',
                    'Follow expedited approval with compensating controls',
                    'Wait for normal approval',
                    'Use any available asset',
                ],
                'correct_options' => ['Follow expedited approval with compensating controls'],
                'justifications' => [
                    'Incorrect. Security remains critical in emergencies.',
                    'Correct! Emergency provisioning needs speed but requires expedited approvals and compensating controls.',
                    'Incorrect. Emergencies require faster response.',
                    'Incorrect. Uncontrolled assets create security risks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Emergency Provisioning', 'Compensating Controls'],
                    'tags' => ['emergency-procedures', 'expedited-approval'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Deprovisioning verification should confirm:',
                'options' => [
                    'Physical possession only',
                    'Complete data removal and access revocation',
                    'Asset age',
                    'Depreciation status',
                ],
                'correct_options' => ['Complete data removal and access revocation'],
                'justifications' => [
                    'Incorrect. Physical possession doesn\'t ensure data removal.',
                    'Correct! Deprovisioning must verify both data sanitization and all access rights are revoked.',
                    'Incorrect. Age doesn\'t confirm secure disposal.',
                    'Incorrect. Accounting status doesn\'t ensure security.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Deprovisioning Verification', 'Access Revocation'],
                    'tags' => ['deprovisioning', 'verification-steps'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Certificate of sanitization for deprovisioned assets should include:',
                'options' => [
                    'Asset color and size',
                    'Method used, verification results, and responsible party',
                    'Original purchase price',
                    'Future disposal plans',
                ],
                'correct_options' => ['Method used, verification results, and responsible party'],
                'justifications' => [
                    'Incorrect. Physical attributes are irrelevant.',
                    'Correct! Certificates must document sanitization method, verification of effectiveness, and accountability.',
                    'Incorrect. Historical cost doesn\'t matter.',
                    'Incorrect. Certificate covers completed actions.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Sanitization Certificates', 'Documentation'],
                    'tags' => ['certificate-sanitization', 'documentation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Temporary asset provisioning (contractors, consultants) requires:',
                'options' => [
                    'Permanent access rights',
                    'Time-bound access with automatic expiration',
                    'No special considerations',
                    'Same as employee provisioning',
                ],
                'correct_options' => ['Time-bound access with automatic expiration'],
                'justifications' => [
                    'Incorrect. Temporary needs require temporary access.',
                    'Correct! Temporary provisioning must include automatic expiration to prevent orphaned access.',
                    'Incorrect. Temporary access needs special controls.',
                    'Incorrect. Temporary requires additional restrictions.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Temporary Provisioning', 'Time-Bound Access'],
                    'tags' => ['temporary-access', 'automatic-expiration'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Bulk deprovisioning (e.g., office closure) risks include:',
                'options' => [
                    'Too much documentation',
                    'Missed assets and incomplete sanitization',
                    'Excessive verification',
                    'Over-communication',
                ],
                'correct_options' => ['Missed assets and incomplete sanitization'],
                'justifications' => [
                    'Incorrect. Documentation is necessary, not excessive.',
                    'Correct! Bulk deprovisioning risks missing assets or rushing sanitization procedures.',
                    'Incorrect. Verification prevents security incidents.',
                    'Incorrect. Communication ensures completeness.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Bulk Deprovisioning', 'Risk Management'],
                    'tags' => ['bulk-deprovisioning', 'closure-risks'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Just-in-time (JIT) provisioning security benefits include:',
                'options' => [
                    'Permanent elevated access',
                    'Reduced attack surface through minimal standing privileges',
                    'Simplified audit trails',
                    'Lower costs only',
                ],
                'correct_options' => ['Reduced attack surface through minimal standing privileges'],
                'justifications' => [
                    'Incorrect. JIT provides temporary, not permanent access.',
                    'Correct! JIT provisioning minimizes standing privileges, reducing the attack surface.',
                    'Incorrect. JIT actually creates more detailed audit trails.',
                    'Incorrect. Security, not cost, is the primary benefit.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['JIT Provisioning', 'Privilege Minimization'],
                    'tags' => ['jit-provisioning', 'minimal-privileges'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Change Management (5 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Asset configuration changes without change management create risks of:',
                'options' => [
                    'Improved performance',
                    'Untracked vulnerabilities and compliance gaps',
                    'Cost savings',
                    'User satisfaction',
                ],
                'correct_options' => ['Untracked vulnerabilities and compliance gaps'],
                'justifications' => [
                    'Incorrect. Uncontrolled changes often degrade performance.',
                    'Correct! Bypassing change management creates untracked configurations that may introduce vulnerabilities.',
                    'Incorrect. Proper process prevents costly incidents.',
                    'Incorrect. Uncontrolled changes typically frustrate users.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Change Management', 'Configuration Control'],
                    'tags' => ['change-management', 'configuration-risks'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Change Advisory Board (CAB) review of asset changes should focus on:',
                'options' => [
                    'Technical details only',
                    'Security impact and risk assessment',
                    'Cost reduction only',
                    'Vendor preferences',
                ],
                'correct_options' => ['Security impact and risk assessment'],
                'justifications' => [
                    'Incorrect. Business and security impacts matter too.',
                    'Correct! CAB must assess security implications and risks of proposed asset changes.',
                    'Incorrect. Security trumps cost considerations.',
                    'Incorrect. Vendor input is secondary to risk.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Change Advisory Board', 'Risk Assessment'],
                    'tags' => ['cab', 'change-review'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Standard changes to assets (pre-approved, low-risk) still require:',
                'options' => [
                    'Full CAB review each time',
                    'Documentation and automated validation',
                    'No controls or tracking',
                    'Executive approval',
                ],
                'correct_options' => ['Documentation and automated validation'],
                'justifications' => [
                    'Incorrect. Standard changes have pre-approval.',
                    'Correct! Even standard changes need documentation and validation to ensure compliance.',
                    'Incorrect. All changes need tracking.',
                    'Incorrect. Standard changes delegate approval.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Standard Changes', 'Change Documentation'],
                    'tags' => ['standard-changes', 'documentation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Configuration drift in assets occurs when:',
                'options' => [
                    'Assets age normally',
                    'Actual configuration diverges from documented baseline',
                    'Assets are moved physically',
                    'Depreciation is calculated',
                ],
                'correct_options' => ['Actual configuration diverges from documented baseline'],
                'justifications' => [
                    'Incorrect. Age doesn\'t equal drift.',
                    'Correct! Configuration drift happens when actual settings deviate from approved baselines.',
                    'Incorrect. Physical location isn\'t configuration.',
                    'Incorrect. Accounting doesn\'t affect configuration.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Configuration Drift', 'Baseline Management'],
                    'tags' => ['configuration-drift', 'baseline-deviation'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Post-implementation review of asset changes should verify:',
                'options' => [
                    'Only technical success',
                    'Security controls effectiveness and no new vulnerabilities',
                    'User happiness only',
                    'Cost savings only',
                ],
                'correct_options' => ['Security controls effectiveness and no new vulnerabilities'],
                'justifications' => [
                    'Incorrect. Security validation is also critical.',
                    'Correct! Post-implementation must verify security controls work and no new vulnerabilities were introduced.',
                    'Incorrect. Security is more important than satisfaction.',
                    'Incorrect. Security trumps cost considerations.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Inventory Control',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Provisioning & Management',
                    'references' => ['Post-Implementation Review', 'Security Validation'],
                    'tags' => ['post-implementation', 'security-verification'],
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
            $this->command->info("✅ Seeded {$createdCount} D2L2 Asset Provisioning & Management draft questions successfully!");

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Failed to seed questions: '.$e->getMessage());
            throw $e;
        }
    }
}
