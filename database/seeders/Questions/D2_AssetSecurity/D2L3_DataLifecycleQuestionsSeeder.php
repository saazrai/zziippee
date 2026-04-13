<?php

namespace Database\Seeders\Questions\D2_AssetSecurity;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D2L3_DataLifecycleQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D2L3 Data Lifecycle Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Lifecycle Phases (15 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Data creation phase security controls should include validation to prevent:',
                'options' => [
                    'Fast data entry',
                    'Injection attacks and malformed data',
                    'User productivity',
                    'System performance',
                ],
                'correct_options' => ['Injection attacks and malformed data'],
                'justifications' => [
                    'Incorrect. Speed is not a security concern.',
                    'Correct! Input validation at creation prevents injection attacks and ensures data integrity from the start.',
                    'Incorrect. Security enhances, not prevents, productive use.',
                    'Incorrect. Performance is secondary to security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Input Validation', 'Secure Creation'],
                    'tags' => ['data-creation', 'injection-prevention'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'During the data storage phase, classification determines:',
                'options' => [
                    'File naming conventions',
                    'Encryption requirements and access controls',
                    'Storage device color',
                    'Backup frequency only',
                ],
                'correct_options' => ['Encryption requirements and access controls'],
                'justifications' => [
                    'Incorrect. Naming is organizational, not security.',
                    'Correct! Classification drives storage security requirements including encryption strength and access restrictions.',
                    'Incorrect. Physical appearance is irrelevant.',
                    'Incorrect. Classification affects multiple controls, not just backups.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Storage Security', 'Classification Impact'],
                    'tags' => ['data-storage', 'classification-controls'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The data use phase presents unique risks because:',
                'options' => [
                    'Data is encrypted',
                    'Data must be decrypted and exposed in memory',
                    'Users are authenticated',
                    'Systems are monitored',
                ],
                'correct_options' => ['Data must be decrypted and exposed in memory'],
                'justifications' => [
                    'Incorrect. Encryption protects data at rest.',
                    'Correct! During use, data must be decrypted and processed in cleartext, creating exposure risks.',
                    'Incorrect. Authentication helps but doesn\'t eliminate use risks.',
                    'Incorrect. Monitoring detects but doesn\'t prevent exposure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Data in Use', 'Memory Exposure'],
                    'tags' => ['data-use', 'decryption-risk'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data sharing phase controls must ensure:',
                'options' => [
                    'Maximum distribution',
                    'Recipient authorization and secure transmission',
                    'Public accessibility',
                    'Minimal documentation',
                ],
                'correct_options' => ['Recipient authorization and secure transmission'],
                'justifications' => [
                    'Incorrect. Controlled distribution is the goal.',
                    'Correct! Sharing requires verifying recipient authorization and using secure transmission methods.',
                    'Incorrect. Most data requires controlled access.',
                    'Incorrect. Sharing needs audit trails.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Secure Sharing', 'Authorization'],
                    'tags' => ['data-sharing', 'secure-transmission'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The archive phase of data lifecycle requires balancing:',
                'options' => [
                    'Speed versus cost',
                    'Long-term preservation with periodic access needs',
                    'Color versus monochrome',
                    'Local versus remote',
                ],
                'correct_options' => ['Long-term preservation with periodic access needs'],
                'justifications' => [
                    'Incorrect. These are secondary considerations.',
                    'Correct! Archival must preserve data integrity long-term while enabling compliant access when needed.',
                    'Incorrect. Display format is irrelevant to archival.',
                    'Incorrect. Location is less important than preservation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Data Archival', 'Long-term Storage'],
                    'tags' => ['archive-phase', 'preservation-access'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Secure data destruction methods must be chosen based on:',
                'options' => [
                    'Media type and data sensitivity',
                    'Day of the week',
                    'Original creation date',
                    'File size only',
                ],
                'correct_options' => ['Media type and data sensitivity'],
                'justifications' => [
                    'Correct! Destruction method depends on storage media (HDD, SSD, paper) and data classification level.',
                    'Incorrect. Timing doesn\'t determine method.',
                    'Incorrect. Age doesn\'t affect destruction requirements.',
                    'Incorrect. Size doesn\'t determine security needs.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Secure Destruction', 'Media Sanitization'],
                    'tags' => ['data-destruction', 'media-type'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data transformation between lifecycle phases requires:',
                'options' => [
                    'No special considerations',
                    'Re-validation and classification review',
                    'Automatic downgrade',
                    'User preference settings',
                ],
                'correct_options' => ['Re-validation and classification review'],
                'justifications' => [
                    'Incorrect. Phase transitions need careful management.',
                    'Correct! Moving between phases requires validating data integrity and reviewing classification appropriateness.',
                    'Incorrect. Classification shouldn\'t automatically change.',
                    'Incorrect. Security requirements aren\'t user preferences.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Phase Transitions', 'Classification Review'],
                    'tags' => ['phase-transformation', 'revalidation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Metadata throughout the data lifecycle should:',
                'options' => [
                    'Be deleted to save space',
                    'Track creation, modifications, and access history',
                    'Remain static',
                    'Be publicly accessible',
                ],
                'correct_options' => ['Track creation, modifications, and access history'],
                'justifications' => [
                    'Incorrect. Metadata is essential for governance.',
                    'Correct! Metadata provides crucial audit trail throughout the data lifecycle for security and compliance.',
                    'Incorrect. Metadata evolves with the data.',
                    'Incorrect. Metadata often contains sensitive information.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Metadata Management', 'Audit Trails'],
                    'tags' => ['metadata', 'lifecycle-tracking'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The MOST overlooked phase in data lifecycle management is often:',
                'options' => [
                    'Creation',
                    'Storage',
                    'Disposal',
                    'Use',
                ],
                'correct_options' => ['Disposal'],
                'justifications' => [
                    'Incorrect. Creation gets attention for quality.',
                    'Incorrect. Storage has obvious ongoing costs.',
                    'Correct! Disposal is frequently overlooked, leading to data hoarding and increased breach risk.',
                    'Incorrect. Use phase has clear business focus.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Disposal Neglect', 'Lifecycle Gaps'],
                    'tags' => ['disposal-phase', 'overlooked-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Automated lifecycle management tools provide the GREATEST benefit in:',
                'options' => [
                    'Eliminating human oversight',
                    'Consistent policy enforcement',
                    'Reducing storage costs only',
                    'Impressing auditors',
                ],
                'correct_options' => ['Consistent policy enforcement'],
                'justifications' => [
                    'Incorrect. Human oversight remains necessary.',
                    'Correct! Automation ensures lifecycle policies are consistently applied without human error or oversight gaps.',
                    'Incorrect. Benefits extend beyond cost.',
                    'Incorrect. Compliance, not impression, is the goal.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Lifecycle Automation', 'Policy Enforcement'],
                    'tags' => ['automation', 'consistent-enforcement'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data lifecycle policies should be reviewed and updated:',
                'options' => [
                    'Never - set once and forget',
                    'When regulations or business needs change',
                    'Every 10 years',
                    'Only after breaches',
                ],
                'correct_options' => ['When regulations or business needs change'],
                'justifications' => [
                    'Incorrect. Policies need maintenance.',
                    'Correct! Lifecycle policies must evolve with changing regulations, threats, and business requirements.',
                    'Incorrect. Ten years is far too long.',
                    'Incorrect. Proactive updates prevent breaches.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Policy Review', 'Change Triggers'],
                    'tags' => ['policy-update', 'regulatory-changes'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The relationship between data lifecycle and data classification is:',
                'options' => [
                    'Independent - they don\'t interact',
                    'Classification drives lifecycle security requirements',
                    'Lifecycle determines classification',
                    'They are the same thing',
                ],
                'correct_options' => ['Classification drives lifecycle security requirements'],
                'justifications' => [
                    'Incorrect. They are closely integrated.',
                    'Correct! Data classification determines security controls required at each lifecycle phase.',
                    'Incorrect. Classification is independent of lifecycle phase.',
                    'Incorrect. They are related but distinct concepts.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Classification Integration', 'Lifecycle Security'],
                    'tags' => ['classification-lifecycle', 'integration'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Emergency data recovery affects lifecycle management by:',
                'options' => [
                    'Resetting all retention timers',
                    'Potentially bypassing normal access controls',
                    'Automatically declassifying data',
                    'Extending lifecycle indefinitely',
                ],
                'correct_options' => ['Potentially bypassing normal access controls'],
                'justifications' => [
                    'Incorrect. Recovery doesn\'t change retention requirements.',
                    'Correct! Emergency recovery may require temporary control bypasses that must be managed and reverted.',
                    'Incorrect. Classification doesn\'t change with recovery.',
                    'Incorrect. Lifecycle policies still apply post-recovery.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Emergency Recovery', 'Control Bypass'],
                    'tags' => ['emergency-recovery', 'control-exceptions'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud data lifecycle management differs from on-premises because:',
                'options' => [
                    'Cloud data doesn\'t have a lifecycle',
                    'Shared responsibility and limited disposal verification',
                    'All controls are provider-managed',
                    'No differences exist',
                ],
                'correct_options' => ['Shared responsibility and limited disposal verification'],
                'justifications' => [
                    'Incorrect. Cloud data follows lifecycle principles.',
                    'Correct! Cloud introduces shared responsibility models and challenges in verifying complete data disposal.',
                    'Incorrect. Customers retain many responsibilities.',
                    'Incorrect. Significant differences exist.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Cloud Lifecycle', 'Shared Responsibility'],
                    'tags' => ['cloud-lifecycle', 'disposal-verification'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data lifecycle stages in big data environments are complicated by:',
                'options' => [
                    'Smaller data volumes',
                    'Multiple copies and derived datasets',
                    'Simpler processing',
                    'Fewer stakeholders',
                ],
                'correct_options' => ['Multiple copies and derived datasets'],
                'justifications' => [
                    'Incorrect. Big data means larger volumes.',
                    'Correct! Big data creates multiple copies and derivatives, complicating lifecycle tracking and disposal.',
                    'Incorrect. Processing is more complex.',
                    'Incorrect. More stakeholders are typically involved.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Big Data Lifecycle', 'Data Proliferation'],
                    'tags' => ['big-data', 'lifecycle-complexity'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Retention & Disposal (12 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Data retention periods should be determined by:',
                'options' => [
                    'Storage capacity only',
                    'Legal, regulatory, and business requirements',
                    'IT department preferences',
                    'Industry averages',
                ],
                'correct_options' => ['Legal, regulatory, and business requirements'],
                'justifications' => [
                    'Incorrect. Capacity is a constraint, not a driver.',
                    'Correct! Retention periods must satisfy legal/regulatory minimums and business needs while minimizing risk.',
                    'Incorrect. IT implements but doesn\'t determine requirements.',
                    'Incorrect. Each organization has unique requirements.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Retention Requirements', 'Policy Drivers'],
                    'tags' => ['retention-periods', 'requirements-based'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Conflicting retention requirements (e.g., privacy law says delete, financial law says retain) should be resolved by:',
                'options' => [
                    'Following the shorter period',
                    'Following the longer period with access restrictions',
                    'Ignoring both',
                    'Choosing randomly',
                ],
                'correct_options' => ['Following the longer period with access restrictions'],
                'justifications' => [
                    'Incorrect. This violates the retention requirement.',
                    'Correct! Retain for the longer period but implement privacy controls like access restrictions or anonymization.',
                    'Incorrect. Both requirements must be addressed.',
                    'Incorrect. Systematic resolution is required.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Conflicting Requirements', 'Privacy Controls'],
                    'tags' => ['retention-conflicts', 'access-restrictions'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Crypto-shredding (destroying encryption keys) is MOST effective for:',
                'options' => [
                    'Paper documents',
                    'Cloud-stored encrypted data',
                    'Unencrypted local files',
                    'Hardware disposal',
                ],
                'correct_options' => ['Cloud-stored encrypted data'],
                'justifications' => [
                    'Incorrect. Paper requires physical destruction.',
                    'Correct! Crypto-shredding is ideal for cloud data where physical destruction is impossible.',
                    'Incorrect. Unencrypted data needs different methods.',
                    'Incorrect. Hardware needs physical destruction.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Crypto-shredding', 'Cloud Disposal'],
                    'tags' => ['crypto-shredding', 'key-destruction'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Legal hold notifications override normal retention schedules to:',
                'options' => [
                    'Reduce storage costs',
                    'Preserve potential evidence',
                    'Improve system performance',
                    'Simplify data management',
                ],
                'correct_options' => ['Preserve potential evidence'],
                'justifications' => [
                    'Incorrect. Legal holds increase costs.',
                    'Correct! Legal holds suspend normal disposal to preserve data that may be evidence in litigation.',
                    'Incorrect. Performance may degrade with retained data.',
                    'Incorrect. Legal holds complicate management.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Legal Hold', 'Evidence Preservation'],
                    'tags' => ['legal-hold', 'litigation-preservation'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data disposal verification for SSDs requires different approaches because:',
                'options' => [
                    'SSDs are more expensive',
                    'Wear leveling and over-provisioning hide data',
                    'SSDs don\'t store sensitive data',
                    'Traditional methods work fine',
                ],
                'correct_options' => ['Wear leveling and over-provisioning hide data'],
                'justifications' => [
                    'Incorrect. Cost doesn\'t affect disposal methods.',
                    'Correct! SSD wear leveling and over-provisioning can leave data in unmapped areas traditional wiping misses.',
                    'Incorrect. SSDs store all types of data.',
                    'Incorrect. Traditional methods are insufficient for SSDs.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['SSD Sanitization', 'Wear Leveling'],
                    'tags' => ['ssd-disposal', 'wear-leveling'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The "right to be forgotten" under GDPR affects retention by:',
                'options' => [
                    'Extending all retention periods',
                    'Requiring deletion upon valid request',
                    'Prohibiting any data retention',
                    'Only affecting paper records',
                ],
                'correct_options' => ['Requiring deletion upon valid request'],
                'justifications' => [
                    'Incorrect. It requires earlier deletion.',
                    'Correct! Valid erasure requests override standard retention unless legal obligations exist.',
                    'Incorrect. Legitimate retention is still allowed.',
                    'Incorrect. Applies to all personal data formats.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Right to Erasure', 'GDPR Article 17'],
                    'tags' => ['right-to-be-forgotten', 'gdpr-erasure'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Degaussing is ineffective for destroying data on:',
                'options' => [
                    'Traditional hard drives',
                    'Magnetic tape',
                    'Solid state drives',
                    'Floppy disks',
                ],
                'correct_options' => ['Solid state drives'],
                'justifications' => [
                    'Incorrect. Degaussing works on magnetic HDDs.',
                    'Incorrect. Magnetic tape is degaussable.',
                    'Correct! SSDs use flash memory unaffected by magnetic fields, making degaussing useless.',
                    'Incorrect. Floppy disks are magnetic media.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Degaussing Limits', 'SSD Technology'],
                    'tags' => ['degaussing', 'ssd-immunity'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Certificate of destruction should be retained for:',
                'options' => [
                    'No retention needed',
                    'Length of data sensitivity plus audit period',
                    '30 days only',
                    'Until next audit',
                ],
                'correct_options' => ['Length of data sensitivity plus audit period'],
                'justifications' => [
                    'Incorrect. Certificates provide crucial evidence.',
                    'Correct! Destruction certificates must be retained to prove compliance through the data\'s sensitive period plus audits.',
                    'Incorrect. 30 days is too short for compliance.',
                    'Incorrect. Multiple audit cycles may require evidence.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Destruction Certificates', 'Retention Evidence'],
                    'tags' => ['certificate-retention', 'compliance-proof'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Backup data retention often differs from primary data because:',
                'options' => [
                    'Backups are less important',
                    'Disaster recovery needs exceed business retention',
                    'Backups don\'t contain real data',
                    'Regulations don\'t apply to backups',
                ],
                'correct_options' => ['Disaster recovery needs exceed business retention'],
                'justifications' => [
                    'Incorrect. Backups are critical for recovery.',
                    'Correct! DR requirements often necessitate keeping backups longer than primary data business retention.',
                    'Incorrect. Backups contain complete data copies.',
                    'Incorrect. All data copies must comply with regulations.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Backup Retention', 'DR Requirements'],
                    'tags' => ['backup-retention', 'disaster-recovery'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Defensible disposal programs require documentation of:',
                'options' => [
                    'Storage cost savings only',
                    'Disposal policies, procedures, and execution records',
                    'Employee satisfaction',
                    'Future disposal plans',
                ],
                'correct_options' => ['Disposal policies, procedures, and execution records'],
                'justifications' => [
                    'Incorrect. Cost is secondary to compliance.',
                    'Correct! Defensible disposal requires documented policies, procedures, and proof of proper execution.',
                    'Incorrect. Satisfaction is irrelevant to compliance.',
                    'Incorrect. Historical records matter more than plans.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Defensible Disposal', 'Documentation Requirements'],
                    'tags' => ['defensible-disposal', 'documentation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Selective retention (keeping some records from a category) creates risks of:',
                'options' => [
                    'Reduced storage costs',
                    'Spoliation claims in litigation',
                    'Better organization',
                    'Improved performance',
                ],
                'correct_options' => ['Spoliation claims in litigation'],
                'justifications' => [
                    'Incorrect. This is a benefit, not a risk.',
                    'Correct! Selective retention can appear as deliberate destruction of unfavorable evidence (spoliation).',
                    'Incorrect. Organization might improve but risk exists.',
                    'Incorrect. Performance isn\'t the primary risk.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Selective Retention', 'Spoliation Risk'],
                    'tags' => ['selective-retention', 'spoliation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Retention schedule exceptions should be:',
                'options' => [
                    'Freely granted to anyone',
                    'Documented with business justification',
                    'Never allowed',
                    'Decided by individual employees',
                ],
                'correct_options' => ['Documented with business justification'],
                'justifications' => [
                    'Incorrect. Exceptions need control.',
                    'Correct! Valid exceptions require documentation and business justification for audit and compliance.',
                    'Incorrect. Some exceptions are legitimate.',
                    'Incorrect. Exceptions need formal approval.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Retention Exceptions', 'Exception Management'],
                    'tags' => ['schedule-exceptions', 'justification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data States & Protection (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Data at rest encryption key management BEST practice is:',
                'options' => [
                    'Store keys with the encrypted data',
                    'Use separate key management systems',
                    'Share keys via email',
                    'Use the same key for everything',
                ],
                'correct_options' => ['Use separate key management systems'],
                'justifications' => [
                    'Incorrect. This defeats encryption purpose.',
                    'Correct! Keys must be managed separately from encrypted data using dedicated key management systems.',
                    'Incorrect. Email is insecure for key distribution.',
                    'Incorrect. Unique keys limit breach impact.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Key Management', 'Data at Rest'],
                    'tags' => ['encryption-keys', 'key-separation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data in transit protection must consider:',
                'options' => [
                    'Only external network transmissions',
                    'Both internal and external network paths',
                    'Only wireless connections',
                    'Only internet traffic',
                ],
                'correct_options' => ['Both internal and external network paths'],
                'justifications' => [
                    'Incorrect. Internal networks need protection too.',
                    'Correct! Data in transit protection must cover all network paths as internal networks can be compromised.',
                    'Incorrect. Wired connections also need protection.',
                    'Incorrect. All network types require protection.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Data in Transit', 'Network Protection'],
                    'tags' => ['data-in-transit', 'network-paths'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Homomorphic encryption addresses data in use challenges by:',
                'options' => [
                    'Encrypting faster',
                    'Allowing computation on encrypted data',
                    'Using quantum resistance',
                    'Reducing key size',
                ],
                'correct_options' => ['Allowing computation on encrypted data'],
                'justifications' => [
                    'Incorrect. Speed isn\'t the primary feature.',
                    'Correct! Homomorphic encryption enables processing without decrypting, protecting data in use.',
                    'Incorrect. Quantum resistance is different.',
                    'Incorrect. Key size isn\'t the innovation.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Homomorphic Encryption', 'Data in Use'],
                    'tags' => ['homomorphic', 'encrypted-computation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Hardware Security Modules (HSMs) protect data by:',
                'options' => [
                    'Storing all data internally',
                    'Providing tamper-resistant key operations',
                    'Replacing encryption',
                    'Eliminating key management',
                ],
                'correct_options' => ['Providing tamper-resistant key operations'],
                'justifications' => [
                    'Incorrect. HSMs manage keys, not bulk data.',
                    'Correct! HSMs provide hardware-based protection for cryptographic operations and key storage.',
                    'Incorrect. HSMs enhance, not replace encryption.',
                    'Incorrect. HSMs are key management tools.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['HSM', 'Hardware Protection'],
                    'tags' => ['hsm', 'key-protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'End-to-end encryption differs from point-to-point encryption in that:',
                'options' => [
                    'It\'s faster',
                    'Only endpoints can decrypt, not intermediaries',
                    'It uses weaker algorithms',
                    'It doesn\'t protect data at rest',
                ],
                'correct_options' => ['Only endpoints can decrypt, not intermediaries'],
                'justifications' => [
                    'Incorrect. Speed isn\'t the differentiator.',
                    'Correct! E2E encryption ensures only communicating endpoints can decrypt, not intermediate systems.',
                    'Incorrect. Algorithm strength is independent.',
                    'Incorrect. E2E can include at-rest protection.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['E2E Encryption', 'Encryption Types'],
                    'tags' => ['end-to-end', 'encryption-comparison'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Tokenization best suits protecting:',
                'options' => [
                    'Large video files',
                    'Structured data like credit cards',
                    'Source code',
                    'System logs',
                ],
                'correct_options' => ['Structured data like credit cards'],
                'justifications' => [
                    'Incorrect. Tokenization is inefficient for large files.',
                    'Correct! Tokenization excels at protecting structured data by replacing it with non-sensitive tokens.',
                    'Incorrect. Source code needs different protection.',
                    'Incorrect. Logs need integrity, not tokenization.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Tokenization', 'Use Cases'],
                    'tags' => ['tokenization', 'structured-data'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Format-preserving encryption (FPE) maintains:',
                'options' => [
                    'Original file size only',
                    'Data structure and format',
                    'Processing speed',
                    'Compression ratio',
                ],
                'correct_options' => ['Data structure and format'],
                'justifications' => [
                    'Incorrect. FPE preserves more than size.',
                    'Correct! FPE maintains original data format and structure, enabling use in legacy systems.',
                    'Incorrect. Speed isn\'t preserved.',
                    'Incorrect. Compression is unrelated.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Format-Preserving Encryption', 'Legacy Compatibility'],
                    'tags' => ['fpe', 'format-preservation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Secure enclaves protect data in use by:',
                'options' => [
                    'Faster processing',
                    'Isolated execution environments',
                    'Better compression',
                    'Network isolation only',
                ],
                'correct_options' => ['Isolated execution environments'],
                'justifications' => [
                    'Incorrect. Performance isn\'t the goal.',
                    'Correct! Secure enclaves provide hardware-isolated environments for processing sensitive data.',
                    'Incorrect. Compression is unrelated.',
                    'Incorrect. Enclaves isolate processing, not just networks.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Secure Enclaves', 'TEE'],
                    'tags' => ['secure-enclaves', 'data-in-use'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Database encryption choices between column-level and full-database encryption depend on:',
                'options' => [
                    'Database vendor only',
                    'Granularity needs and performance impact',
                    'Storage costs',
                    'Administrator preference',
                ],
                'correct_options' => ['Granularity needs and performance impact'],
                'justifications' => [
                    'Incorrect. Requirements drive choice, not vendor.',
                    'Correct! Column-level provides granular protection but impacts performance more than full-database encryption.',
                    'Incorrect. Storage impact is minimal.',
                    'Incorrect. Security needs determine approach.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Database Encryption', 'Encryption Granularity'],
                    'tags' => ['database-encryption', 'granularity-tradeoffs'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Split knowledge for encryption keys means:',
                'options' => [
                    'Using weak keys',
                    'No single person knows the complete key',
                    'Sharing keys publicly',
                    'Using multiple algorithms',
                ],
                'correct_options' => ['No single person knows the complete key'],
                'justifications' => [
                    'Incorrect. Key strength remains important.',
                    'Correct! Split knowledge ensures no individual has complete key access, requiring collusion for compromise.',
                    'Incorrect. Keys must remain secret.',
                    'Incorrect. It\'s about key parts, not algorithms.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Split Knowledge', 'Key Management'],
                    'tags' => ['split-knowledge', 'key-control'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Privacy & Minimization (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Data minimization principle requires collecting:',
                'options' => [
                    'All available data for future use',
                    'Only data necessary for stated purpose',
                    'Extra data for analytics',
                    'Duplicate data for backup',
                ],
                'correct_options' => ['Only data necessary for stated purpose'],
                'justifications' => [
                    'Incorrect. This violates minimization.',
                    'Correct! Data minimization mandates collecting only what\'s necessary for the specified purpose.',
                    'Incorrect. Analytics don\'t justify excess collection.',
                    'Incorrect. Backups duplicate necessary data only.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Data Minimization', 'Privacy Principles'],
                    'tags' => ['minimization', 'purpose-limitation'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy by Design implementation starts:',
                'options' => [
                    'After deployment',
                    'During system conceptualization',
                    'When problems occur',
                    'During audits',
                ],
                'correct_options' => ['During system conceptualization'],
                'justifications' => [
                    'Incorrect. Too late for embedded privacy.',
                    'Correct! Privacy by Design requires incorporating privacy from the earliest system conception stage.',
                    'Incorrect. Reactive approach violates the principle.',
                    'Incorrect. Audits verify, not implement.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Privacy by Design', 'Early Integration'],
                    'tags' => ['privacy-by-design', 'early-implementation'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Purpose limitation means personal data:',
                'options' => [
                    'Has no restrictions',
                    'Cannot be used beyond original collection purpose',
                    'Must serve multiple purposes',
                    'Expires after one use',
                ],
                'correct_options' => ['Cannot be used beyond original collection purpose'],
                'justifications' => [
                    'Incorrect. Purpose creates restrictions.',
                    'Correct! Purpose limitation restricts data use to the purposes disclosed at collection.',
                    'Incorrect. Single purpose is often required.',
                    'Incorrect. Reuse for stated purpose is allowed.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Purpose Limitation', 'Use Restrictions'],
                    'tags' => ['purpose-limitation', 'data-use'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Anonymization differs from pseudonymization in that anonymized data:',
                'options' => [
                    'Can be easily re-identified',
                    'Cannot be re-identified even with additional information',
                    'Uses fake names',
                    'Requires encryption',
                ],
                'correct_options' => ['Cannot be re-identified even with additional information'],
                'justifications' => [
                    'Incorrect. This describes pseudonymization.',
                    'Correct! True anonymization is irreversible, preventing re-identification even with additional data.',
                    'Incorrect. Both might use replacement values.',
                    'Incorrect. Encryption is separate from anonymization.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Anonymization', 'Pseudonymization'],
                    'tags' => ['anonymization', 're-identification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Differential privacy protects individuals by:',
                'options' => [
                    'Removing all personal data',
                    'Adding statistical noise to query results',
                    'Encrypting everything',
                    'Limiting database size',
                ],
                'correct_options' => ['Adding statistical noise to query results'],
                'justifications' => [
                    'Incorrect. Data remains but is protected.',
                    'Correct! Differential privacy adds controlled noise to prevent individual identification from queries.',
                    'Incorrect. It\'s a statistical, not cryptographic method.',
                    'Incorrect. Size doesn\'t provide privacy.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Differential Privacy', 'Statistical Protection'],
                    'tags' => ['differential-privacy', 'statistical-noise'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy impact assessments (PIAs) should be conducted:',
                'options' => [
                    'Only for large projects',
                    'When processing personal data in new ways',
                    'After deployment',
                    'Only if required by law',
                ],
                'correct_options' => ['When processing personal data in new ways'],
                'justifications' => [
                    'Incorrect. Size doesn\'t determine privacy impact.',
                    'Correct! PIAs identify privacy risks when introducing new personal data processing.',
                    'Incorrect. PIAs must precede implementation.',
                    'Incorrect. Best practice exceeds legal minimums.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Privacy Impact Assessment', 'Risk Identification'],
                    'tags' => ['pia', 'privacy-assessment'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data portability rights enable individuals to:',
                'options' => [
                    'Delete all their data',
                    'Receive and transfer their data between services',
                    'Modify any data',
                    'Access company secrets',
                ],
                'correct_options' => ['Receive and transfer their data between services'],
                'justifications' => [
                    'Incorrect. Portability differs from erasure.',
                    'Correct! Data portability allows individuals to obtain and reuse their personal data across services.',
                    'Incorrect. Portability is about transfer, not modification.',
                    'Incorrect. Only personal data is portable.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Data Portability', 'GDPR Article 20'],
                    'tags' => ['data-portability', 'transfer-rights'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Consent fatigue in privacy notices results in:',
                'options' => [
                    'Better privacy protection',
                    'Users accepting without reading',
                    'Increased awareness',
                    'Regulatory compliance',
                ],
                'correct_options' => ['Users accepting without reading'],
                'justifications' => [
                    'Incorrect. Fatigue reduces protection effectiveness.',
                    'Correct! Consent fatigue leads to automatic acceptance without understanding privacy implications.',
                    'Incorrect. Fatigue reduces awareness.',
                    'Incorrect. Meaningless consent doesn\'t ensure compliance.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Consent Fatigue', 'User Behavior'],
                    'tags' => ['consent-fatigue', 'privacy-notices'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy-preserving analytics can be achieved through:',
                'options' => [
                    'Collecting more detailed data',
                    'Federated learning and secure multi-party computation',
                    'Centralizing all data',
                    'Removing all analytics',
                ],
                'correct_options' => ['Federated learning and secure multi-party computation'],
                'justifications' => [
                    'Incorrect. More data reduces privacy.',
                    'Correct! These techniques enable analytics while keeping data distributed and encrypted.',
                    'Incorrect. Centralization increases privacy risks.',
                    'Incorrect. Analytics can be privacy-preserving.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Privacy-Preserving Analytics', 'Federated Learning'],
                    'tags' => ['privacy-analytics', 'federated-learning'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Legitimate interest as a legal basis for processing requires:',
                'options' => [
                    'No documentation',
                    'Balancing test against individual rights',
                    'Government approval',
                    'Public notification only',
                ],
                'correct_options' => ['Balancing test against individual rights'],
                'justifications' => [
                    'Incorrect. Legitimate interest needs justification.',
                    'Correct! Organizations must balance their interests against potential impact on individual rights.',
                    'Incorrect. No approval required but assessment needed.',
                    'Incorrect. Assessment and documentation required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Legitimate Interest', 'Balancing Test'],
                    'tags' => ['legitimate-interest', 'legal-basis'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Quality & Integrity (8 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Data integrity throughout the lifecycle requires:',
                'options' => [
                    'Read-only access for everyone',
                    'Checksums, access controls, and audit logs',
                    'Daily backups only',
                    'Encryption only',
                ],
                'correct_options' => ['Checksums, access controls, and audit logs'],
                'justifications' => [
                    'Incorrect. Some users need write access.',
                    'Correct! Integrity requires technical controls (checksums), preventive controls (access), and detective controls (logs).',
                    'Incorrect. Backups don\'t ensure integrity.',
                    'Incorrect. Encryption provides confidentiality, not integrity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Data Integrity', 'Integrity Controls'],
                    'tags' => ['data-integrity', 'lifecycle-controls'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Master Data Management (MDM) addresses data quality by:',
                'options' => [
                    'Creating multiple data copies',
                    'Establishing single authoritative source',
                    'Allowing everyone to edit',
                    'Removing all duplicates',
                ],
                'correct_options' => ['Establishing single authoritative source'],
                'justifications' => [
                    'Incorrect. MDM reduces, not increases copies.',
                    'Correct! MDM creates a single authoritative source for critical data to ensure consistency.',
                    'Incorrect. MDM restricts editing to maintain quality.',
                    'Incorrect. Some duplication may be necessary.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Master Data Management', 'Data Authority'],
                    'tags' => ['mdm', 'authoritative-source'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data validation should occur:',
                'options' => [
                    'Only at data entry',
                    'At multiple lifecycle points',
                    'Only before disposal',
                    'Never - trust users',
                ],
                'correct_options' => ['At multiple lifecycle points'],
                'justifications' => [
                    'Incorrect. Validation needed throughout lifecycle.',
                    'Correct! Data validation at entry, processing, and transfer points ensures ongoing quality.',
                    'Incorrect. Too late to ensure quality.',
                    'Incorrect. User errors require validation.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Data Validation', 'Quality Checkpoints'],
                    'tags' => ['validation', 'quality-control'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Blockchain technology can enhance data lifecycle integrity through:',
                'options' => [
                    'Faster processing',
                    'Immutable audit trails',
                    'Reduced storage needs',
                    'Simplified deletion',
                ],
                'correct_options' => ['Immutable audit trails'],
                'justifications' => [
                    'Incorrect. Blockchain often slower than traditional databases.',
                    'Correct! Blockchain\'s immutable ledger provides tamper-evident audit trails throughout data lifecycle.',
                    'Incorrect. Blockchain increases storage requirements.',
                    'Incorrect. Immutability complicates deletion.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Blockchain', 'Immutable Audit'],
                    'tags' => ['blockchain', 'audit-integrity'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data quality dimensions include all EXCEPT:',
                'options' => [
                    'Accuracy',
                    'Completeness',
                    'Color scheme',
                    'Timeliness',
                ],
                'correct_options' => ['Color scheme'],
                'justifications' => [
                    'Incorrect. Accuracy is a key quality dimension.',
                    'Incorrect. Completeness ensures all required data exists.',
                    'Correct! Color scheme is presentation, not a data quality dimension.',
                    'Incorrect. Timeliness ensures data is current.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Data Quality Dimensions', 'Quality Metrics'],
                    'tags' => ['data-quality', 'dimensions'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data lineage tracking provides:',
                'options' => [
                    'Performance metrics only',
                    'Origin and transformation history',
                    'Storage locations only',
                    'User preferences',
                ],
                'correct_options' => ['Origin and transformation history'],
                'justifications' => [
                    'Incorrect. Lineage is about data flow, not performance.',
                    'Correct! Data lineage tracks data origin, movements, and transformations throughout its lifecycle.',
                    'Incorrect. Lineage includes more than location.',
                    'Incorrect. Preferences aren\'t part of lineage.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Data Lineage', 'Transformation Tracking'],
                    'tags' => ['data-lineage', 'transformation-history'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Referential integrity in databases ensures:',
                'options' => [
                    'Faster queries',
                    'Valid relationships between data',
                    'Smaller file sizes',
                    'Automatic backups',
                ],
                'correct_options' => ['Valid relationships between data'],
                'justifications' => [
                    'Incorrect. Integrity may slow some operations.',
                    'Correct! Referential integrity ensures relationships between data remain valid and consistent.',
                    'Incorrect. Size is unrelated to integrity.',
                    'Incorrect. Backups are separate from integrity.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Referential Integrity', 'Database Constraints'],
                    'tags' => ['referential-integrity', 'data-relationships'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data cleansing activities should be:',
                'options' => [
                    'Avoided to preserve originality',
                    'Documented with before/after states',
                    'Done without tracking',
                    'Performed by anyone',
                ],
                'correct_options' => ['Documented with before/after states'],
                'justifications' => [
                    'Incorrect. Cleansing improves quality.',
                    'Correct! Data cleansing must be documented to maintain audit trails and enable rollback if needed.',
                    'Incorrect. Tracking is essential for integrity.',
                    'Incorrect. Cleansing needs authorization and expertise.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Data Cleansing', 'Audit Documentation'],
                    'tags' => ['data-cleansing', 'documentation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Legal & Compliance (8 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'E-discovery obligations require organizations to:',
                'options' => [
                    'Delete all old emails',
                    'Preserve and produce relevant electronic evidence',
                    'Print all electronic documents',
                    'Disable email systems',
                ],
                'correct_options' => ['Preserve and produce relevant electronic evidence'],
                'justifications' => [
                    'Incorrect. Deletion violates preservation duties.',
                    'Correct! E-discovery requires preserving and producing electronically stored information relevant to litigation.',
                    'Incorrect. Electronic format is usually required.',
                    'Incorrect. Business must continue during litigation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['E-discovery', 'Legal Obligations'],
                    'tags' => ['e-discovery', 'evidence-preservation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Litigation hold notices must be:',
                'options' => [
                    'Kept confidential from IT',
                    'Immediately communicated to all custodians',
                    'Ignored if inconvenient',
                    'Applied only to paper documents',
                ],
                'correct_options' => ['Immediately communicated to all custodians'],
                'justifications' => [
                    'Incorrect. IT must know to preserve data.',
                    'Correct! Legal holds must be promptly communicated to all data custodians to prevent destruction.',
                    'Incorrect. Legal holds are mandatory.',
                    'Incorrect. Holds apply to all relevant information.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Litigation Hold', 'Custodian Notice'],
                    'tags' => ['litigation-hold', 'communication'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Chain of custody for digital evidence requires documenting:',
                'options' => [
                    'Storage costs only',
                    'Every access and transfer',
                    'Original creator only',
                    'Final recipient only',
                ],
                'correct_options' => ['Every access and transfer'],
                'justifications' => [
                    'Incorrect. Costs are irrelevant to custody.',
                    'Correct! Chain of custody must document every person who accessed or transferred the evidence.',
                    'Incorrect. Full chain needed, not just origin.',
                    'Incorrect. Complete history required.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Chain of Custody', 'Digital Evidence'],
                    'tags' => ['chain-of-custody', 'evidence-handling'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Regulatory compliance for data lifecycle typically requires:',
                'options' => [
                    'Following single regulation',
                    'Mapping multiple overlapping requirements',
                    'Ignoring conflicts',
                    'Choosing easiest standard',
                ],
                'correct_options' => ['Mapping multiple overlapping requirements'],
                'justifications' => [
                    'Incorrect. Multiple regulations often apply.',
                    'Correct! Organizations must map and comply with all applicable regulations, resolving conflicts appropriately.',
                    'Incorrect. Conflicts must be resolved.',
                    'Incorrect. All applicable standards must be met.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Regulatory Mapping', 'Compliance Matrix'],
                    'tags' => ['regulatory-compliance', 'requirements-mapping'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data breach notification timelines are typically:',
                'options' => [
                    'Whenever convenient',
                    '72 hours or less for many regulations',
                    'One year',
                    'Never required',
                ],
                'correct_options' => ['72 hours or less for many regulations'],
                'justifications' => [
                    'Incorrect. Strict timelines exist.',
                    'Correct! Many regulations like GDPR require notification within 72 hours of awareness.',
                    'Incorrect. Far too long for compliance.',
                    'Incorrect. Notification is legally required.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Breach Notification', 'Timeline Requirements'],
                    'tags' => ['breach-notification', '72-hour-rule'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy regulations generally grant data subjects all rights EXCEPT:',
                'options' => [
                    'Access to their data',
                    'Correction of errors',
                    'Unlimited compensation',
                    'Deletion requests',
                ],
                'correct_options' => ['Unlimited compensation'],
                'justifications' => [
                    'Incorrect. Access is a fundamental right.',
                    'Incorrect. Correction rights are standard.',
                    'Correct! While regulations provide rights, they don\'t guarantee unlimited compensation.',
                    'Incorrect. Deletion/erasure is a key right.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Data Subject Rights', 'Privacy Regulations'],
                    'tags' => ['subject-rights', 'compensation-limits'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Records management programs must balance:',
                'options' => [
                    'Cost versus color',
                    'Compliance requirements versus business needs',
                    'Speed versus font size',
                    'Location versus weather',
                ],
                'correct_options' => ['Compliance requirements versus business needs'],
                'justifications' => [
                    'Incorrect. Color is irrelevant to records management.',
                    'Correct! Programs must meet legal requirements while supporting business operations efficiently.',
                    'Incorrect. Font size isn\'t a records concern.',
                    'Incorrect. Weather doesn\'t affect records programs.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Records Management', 'Compliance Balance'],
                    'tags' => ['records-management', 'compliance-balance'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Regulatory audits of data lifecycle practices typically examine:',
                'options' => [
                    'Office decorations',
                    'Policies, procedures, and evidence of execution',
                    'Employee satisfaction',
                    'Profitability only',
                ],
                'correct_options' => ['Policies, procedures, and evidence of execution'],
                'justifications' => [
                    'Incorrect. Decorations are irrelevant to compliance.',
                    'Correct! Audits verify documented policies exist and evidence shows they\'re properly executed.',
                    'Incorrect. Satisfaction doesn\'t indicate compliance.',
                    'Incorrect. Compliance, not profit, is the focus.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Retention Disposal',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Regulatory Audits', 'Compliance Evidence'],
                    'tags' => ['audit-focus', 'compliance-documentation'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cross-Border Transfers (7 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Standard Contractual Clauses (SCCs) for international data transfers:',
                'options' => [
                    'Are optional guidelines',
                    'Provide pre-approved transfer mechanism',
                    'Replace all local laws',
                    'Only apply to email',
                ],
                'correct_options' => ['Provide pre-approved transfer mechanism'],
                'justifications' => [
                    'Incorrect. SCCs are binding contracts.',
                    'Correct! SCCs are pre-approved by regulators as valid mechanisms for international transfers.',
                    'Incorrect. Local laws still apply.',
                    'Incorrect. SCCs cover all personal data types.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Standard Contractual Clauses', 'Transfer Mechanisms'],
                    'tags' => ['sccs', 'international-transfer'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Adequacy decisions for data transfers mean:',
                'options' => [
                    'The country has identical laws',
                    'The country provides equivalent protection',
                    'No protection exists',
                    'Transfers are prohibited',
                ],
                'correct_options' => ['The country provides equivalent protection'],
                'justifications' => [
                    'Incorrect. Laws can differ if protection equivalent.',
                    'Correct! Adequacy decisions recognize that a country provides essentially equivalent data protection.',
                    'Incorrect. Adequacy confirms protection exists.',
                    'Incorrect. Adequacy enables transfers.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Adequacy Decisions', 'Equivalent Protection'],
                    'tags' => ['adequacy', 'data-protection-equivalence'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data localization laws require:',
                'options' => [
                    'English translation',
                    'Data to remain within specific geographic boundaries',
                    'Local employees only',
                    'Paper copies',
                ],
                'correct_options' => ['Data to remain within specific geographic boundaries'],
                'justifications' => [
                    'Incorrect. Language isn\'t the requirement.',
                    'Correct! Data localization mandates that certain data must be stored and processed within specific countries.',
                    'Incorrect. Employee location is separate.',
                    'Incorrect. Format doesn\'t matter for localization.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Data Localization', 'Geographic Requirements'],
                    'tags' => ['data-localization', 'geographic-boundaries'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Binding Corporate Rules (BCRs) allow:',
                'options' => [
                    'Ignoring all regulations',
                    'Intra-group international transfers',
                    'Public data sharing',
                    'Avoiding audits',
                ],
                'correct_options' => ['Intra-group international transfers'],
                'justifications' => [
                    'Incorrect. BCRs must comply with regulations.',
                    'Correct! BCRs enable multinational companies to transfer data between their entities globally.',
                    'Incorrect. BCRs are for internal transfers.',
                    'Incorrect. BCRs require regular audits.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Binding Corporate Rules', 'Intra-group Transfers'],
                    'tags' => ['bcrs', 'multinational-transfers'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data sovereignty conflicts arise when:',
                'options' => [
                    'Countries have similar laws',
                    'Multiple jurisdictions claim authority over data',
                    'Data is encrypted',
                    'Companies merge',
                ],
                'correct_options' => ['Multiple jurisdictions claim authority over data'],
                'justifications' => [
                    'Incorrect. Similar laws reduce conflicts.',
                    'Correct! Sovereignty conflicts occur when multiple countries assert legal authority over the same data.',
                    'Incorrect. Encryption doesn\'t affect sovereignty.',
                    'Incorrect. Mergers are business, not sovereignty issues.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Data Sovereignty', 'Jurisdictional Conflicts'],
                    'tags' => ['data-sovereignty', 'jurisdiction-conflicts'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy Shield invalidation (Schrems II) highlighted concerns about:',
                'options' => [
                    'EU data protection',
                    'US government surveillance',
                    'Asian regulations',
                    'African laws',
                ],
                'correct_options' => ['US government surveillance'],
                'justifications' => [
                    'Incorrect. EU protection was deemed adequate.',
                    'Correct! Schrems II invalidated Privacy Shield due to US surveillance laws lacking adequate protections.',
                    'Incorrect. Case focused on EU-US transfers.',
                    'Incorrect. Not relevant to the decision.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Schrems II', 'Privacy Shield'],
                    'tags' => ['privacy-shield', 'surveillance-concerns'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Transfer impact assessments (TIAs) evaluate:',
                'options' => [
                    'Network speed only',
                    'Legal risks of international transfers',
                    'Translation quality',
                    'Time zone differences',
                ],
                'correct_options' => ['Legal risks of international transfers'],
                'justifications' => [
                    'Incorrect. Technical performance isn\'t TIA focus.',
                    'Correct! TIAs assess legal risks and protections needed for international data transfers.',
                    'Incorrect. Language isn\'t the assessment focus.',
                    'Incorrect. Time zones don\'t affect transfer legality.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Transfer Impact Assessment', 'Risk Evaluation'],
                    'tags' => ['tia', 'transfer-risks'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // DLP & Prevention (5 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Data Loss Prevention (DLP) solutions detect sensitive data using:',
                'options' => [
                    'File size only',
                    'Pattern matching and content analysis',
                    'User complaints',
                    'Random sampling',
                ],
                'correct_options' => ['Pattern matching and content analysis'],
                'justifications' => [
                    'Incorrect. Size doesn\'t indicate sensitivity.',
                    'Correct! DLP uses regex patterns, keywords, and content analysis to identify sensitive data.',
                    'Incorrect. DLP is proactive, not reactive.',
                    'Incorrect. DLP needs comprehensive scanning.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['DLP Technology', 'Content Detection'],
                    'tags' => ['dlp', 'pattern-matching'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'DLP policy violations should trigger:',
                'options' => [
                    'Immediate termination',
                    'Graduated response based on severity',
                    'No action',
                    'Public shaming',
                ],
                'correct_options' => ['Graduated response based on severity'],
                'justifications' => [
                    'Incorrect. Not all violations warrant termination.',
                    'Correct! DLP responses should be proportional to violation severity, from warnings to blocking.',
                    'Incorrect. Violations require response.',
                    'Incorrect. This violates privacy and professionalism.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['DLP Response', 'Incident Handling'],
                    'tags' => ['dlp-violations', 'graduated-response'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Network-based DLP is LEAST effective at detecting:',
                'options' => [
                    'Email attachments',
                    'Encrypted traffic',
                    'HTTP uploads',
                    'FTP transfers',
                ],
                'correct_options' => ['Encrypted traffic'],
                'justifications' => [
                    'Incorrect. Email can be inspected.',
                    'Correct! Network DLP cannot inspect encrypted traffic without decryption capabilities.',
                    'Incorrect. HTTP traffic is easily inspected.',
                    'Incorrect. FTP can be monitored.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Network DLP', 'Encryption Limits'],
                    'tags' => ['network-dlp', 'encrypted-traffic'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Endpoint DLP agents provide advantage over network DLP by:',
                'options' => [
                    'Using less resources',
                    'Seeing data before encryption',
                    'Being invisible to users',
                    'Working without policies',
                ],
                'correct_options' => ['Seeing data before encryption'],
                'justifications' => [
                    'Incorrect. Agents use system resources.',
                    'Correct! Endpoint DLP can inspect data before it\'s encrypted for transmission.',
                    'Incorrect. Users often know agents are present.',
                    'Incorrect. All DLP requires policies.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['Endpoint DLP', 'Pre-encryption Access'],
                    'tags' => ['endpoint-dlp', 'encryption-visibility'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'DLP tuning requires balancing:',
                'options' => [
                    'Cost versus color',
                    'Detection accuracy versus false positives',
                    'Speed versus size',
                    'Age versus location',
                ],
                'correct_options' => ['Detection accuracy versus false positives'],
                'justifications' => [
                    'Incorrect. These factors are irrelevant.',
                    'Correct! DLP tuning must balance catching violations against disrupting legitimate business.',
                    'Incorrect. These aren\'t tuning considerations.',
                    'Incorrect. These don\'t affect DLP tuning.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Lifecycle Stages',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Lifecycle',
                    'references' => ['DLP Tuning', 'False Positive Balance'],
                    'tags' => ['dlp-tuning', 'accuracy-balance'],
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
            $this->command->info("✅ Seeded {$createdCount} D2L3 Data Lifecycle draft questions successfully!");

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Failed to seed questions: '.$e->getMessage());
            throw $e;
        }
    }
}
