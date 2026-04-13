<?php

namespace Database\Seeders\Questions\D5_IdentityAccessManagement;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D5L2_IdentityManagementDraftQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D5L2 Identity Management Draft Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Identity Lifecycle Management (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Birthright provisioning in identity management provides:',
                'options' => [
                    'Manual access requests',
                    'Automatic access based on attributes like role and department',
                    'No access controls',
                    'Temporary access only',
                ],
                'correct_options' => ['Automatic access based on attributes like role and department'],
                'justifications' => [
                    'Incorrect. Birthright is automatic, not manual.',
                    'Correct! Birthright provisioning automatically grants access based on user attributes when they join.',
                    'Incorrect. Birthright implements controlled access.',
                    'Incorrect. Birthright provides baseline permanent access.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Identity Lifecycle',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Birthright Provisioning', 'Automated Access'],
                    'tags' => ['birthright', 'provisioning'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Joiner-Mover-Leaver (JML) processes must address:',
                'options' => [
                    'Only new employees',
                    'Complete identity lifecycle including role changes',
                    'Only departing employees',
                    'Manual processes only',
                ],
                'correct_options' => ['Complete identity lifecycle including role changes'],
                'justifications' => [
                    'Incorrect. JML covers all transitions.',
                    'Correct! JML processes handle new hires, role changes, and departures comprehensively.',
                    'Incorrect. Must handle all three scenarios.',
                    'Incorrect. Automation is critical for JML.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'JML Process',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['JML', 'Identity Lifecycle'],
                    'tags' => ['jml', 'lifecycle-management'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Orphaned accounts pose risks because they:',
                'options' => [
                    'Use too much storage',
                    'Provide unauthorized access paths',
                    'Slow down systems',
                    'Cost money',
                ],
                'correct_options' => ['Provide unauthorized access paths'],
                'justifications' => [
                    'Incorrect. Storage is minor concern.',
                    'Correct! Orphaned accounts of departed employees can be exploited for unauthorized access.',
                    'Incorrect. Performance impact is minimal.',
                    'Incorrect. Security risk outweighs cost.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Account Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Orphaned Accounts', 'Account Cleanup'],
                    'tags' => ['orphaned-accounts', 'deprovisioning'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Segregation of Duties (SoD) in identity management prevents:',
                'options' => [
                    'All access',
                    'Conflicting role assignments that enable fraud',
                    'Legitimate access',
                    'User productivity',
                ],
                'correct_options' => ['Conflicting role assignments that enable fraud'],
                'justifications' => [
                    'Incorrect. SoD allows appropriate access.',
                    'Correct! SoD prevents users from having conflicting roles like approver and requestor.',
                    'Incorrect. Legitimate access is permitted.',
                    'Incorrect. Balances security with productivity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Segregation of Duties',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['SoD', 'Conflict Prevention'],
                    'tags' => ['sod', 'role-conflicts'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Identity repositories should be:',
                'options' => [
                    'Duplicated across systems',
                    'Centralized with authoritative sources',
                    'Manually synchronized',
                    'Uncontrolled',
                ],
                'correct_options' => ['Centralized with authoritative sources'],
                'justifications' => [
                    'Incorrect. Duplication causes inconsistencies.',
                    'Correct! Centralized identity stores with defined authoritative sources ensure consistency.',
                    'Incorrect. Automation prevents errors.',
                    'Incorrect. Control is essential.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Identity Stores',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Identity Repository', 'Authoritative Source'],
                    'tags' => ['identity-store', 'centralization'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Automated deprovisioning should occur:',
                'options' => [
                    'Eventually',
                    'Immediately upon termination',
                    'After 90 days',
                    'Never',
                ],
                'correct_options' => ['Immediately upon termination'],
                'justifications' => [
                    'Incorrect. Delays create security windows.',
                    'Correct! Immediate deprovisioning prevents unauthorized access by terminated users.',
                    'Incorrect. 90 days is too long.',
                    'Incorrect. Deprovisioning is mandatory.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Deprovisioning',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Deprovisioning', 'Termination Process'],
                    'tags' => ['deprovisioning', 'termination'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Role mining in identity management helps:',
                'options' => [
                    'Create random roles',
                    'Discover actual access patterns for role design',
                    'Eliminate all roles',
                    'Slow down access',
                ],
                'correct_options' => ['Discover actual access patterns for role design'],
                'justifications' => [
                    'Incorrect. Role mining is analytical.',
                    'Correct! Role mining analyzes current access to design appropriate roles.',
                    'Incorrect. Improves role definitions.',
                    'Incorrect. Improves efficiency.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Role Mining',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Role Mining', 'Access Analysis'],
                    'tags' => ['role-mining', 'rbac-design'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Attestation in identity management requires:',
                'options' => [
                    'One-time setup',
                    'Periodic manager review of subordinate access',
                    'No documentation',
                    'Automatic approval',
                ],
                'correct_options' => ['Periodic manager review of subordinate access'],
                'justifications' => [
                    'Incorrect. Attestation is ongoing.',
                    'Correct! Managers must periodically review and certify their team\'s access is appropriate.',
                    'Incorrect. Documentation is required.',
                    'Incorrect. Requires active review.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Access Attestation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Attestation', 'Access Review'],
                    'tags' => ['attestation', 'certification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Synthetic identities in testing environments should:',
                'options' => [
                    'Use production data',
                    'Have isolated, non-production access',
                    'Access all systems',
                    'Never expire',
                ],
                'correct_options' => ['Have isolated, non-production access'],
                'justifications' => [
                    'Incorrect. Never use production data in test.',
                    'Correct! Synthetic identities should only access test environments with fake data.',
                    'Incorrect. Must be isolated from production.',
                    'Incorrect. Should have lifecycle management.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Test Identities',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Synthetic Identities', 'Test Environments'],
                    'tags' => ['synthetic-id', 'test-data'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Service account lifecycle management requires:',
                'options' => [
                    'No management needed',
                    'Owner assignment, rotation, and usage monitoring',
                    'Permanent passwords',
                    'Shared ownership',
                ],
                'correct_options' => ['Owner assignment, rotation, and usage monitoring'],
                'justifications' => [
                    'Incorrect. Service accounts need management.',
                    'Correct! Service accounts need clear ownership, credential rotation, and activity monitoring.',
                    'Incorrect. Credentials must rotate.',
                    'Incorrect. Single owner accountability.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Service Accounts',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Service Account Management', 'Non-Human Identities'],
                    'tags' => ['service-accounts', 'lifecycle'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Identity Governance and Administration (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Identity Governance and Administration (IGA) platforms provide:',
                'options' => [
                    'Only provisioning',
                    'Comprehensive lifecycle, compliance, and analytics',
                    'Authentication only',
                    'Password management only',
                ],
                'correct_options' => ['Comprehensive lifecycle, compliance, and analytics'],
                'justifications' => [
                    'Incorrect. IGA is comprehensive.',
                    'Correct! IGA platforms manage full lifecycle, ensure compliance, and provide identity analytics.',
                    'Incorrect. Authentication is separate.',
                    'Incorrect. Much broader than passwords.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'IGA Platform',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['IGA', 'Identity Governance'],
                    'tags' => ['iga', 'governance'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Access certification campaigns should:',
                'options' => [
                    'Run once',
                    'Execute quarterly or based on risk',
                    'Be optional',
                    'Auto-approve everything',
                ],
                'correct_options' => ['Execute quarterly or based on risk'],
                'justifications' => [
                    'Incorrect. Regular reviews needed.',
                    'Correct! Certification frequency should match risk level, typically quarterly for high-risk access.',
                    'Incorrect. Compliance requires certification.',
                    'Incorrect. Requires active review.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Access Certification',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Certification Campaigns', 'Periodic Review'],
                    'tags' => ['certification', 'access-review'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Role explosion in RBAC occurs when:',
                'options' => [
                    'Roles are well-designed',
                    'Too many granular roles are created',
                    'No roles exist',
                    'Roles are deleted',
                ],
                'correct_options' => ['Too many granular roles are created'],
                'justifications' => [
                    'Incorrect. Good design prevents explosion.',
                    'Correct! Role explosion happens when organizations create too many specific roles, making management difficult.',
                    'Incorrect. Explosion means too many.',
                    'Incorrect. Deletion reduces roles.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Role Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Role Explosion', 'RBAC Challenges'],
                    'tags' => ['role-explosion', 'rbac'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Entitlement management differs from role management by:',
                'options' => [
                    'Being the same thing',
                    'Managing fine-grained permissions vs. role collections',
                    'Being simpler',
                    'Not requiring governance',
                ],
                'correct_options' => ['Managing fine-grained permissions vs. role collections'],
                'justifications' => [
                    'Incorrect. They are different concepts.',
                    'Correct! Entitlements are specific permissions while roles are collections of entitlements.',
                    'Incorrect. Entitlements are more complex.',
                    'Incorrect. Both require governance.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Entitlement Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Entitlements', 'Fine-Grained Access'],
                    'tags' => ['entitlements', 'permissions'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Identity analytics detect:',
                'options' => [
                    'Normal behavior only',
                    'Anomalous access patterns and risky behavior',
                    'Password strength',
                    'Network speed',
                ],
                'correct_options' => ['Anomalous access patterns and risky behavior'],
                'justifications' => [
                    'Incorrect. Focus is on anomalies.',
                    'Correct! Identity analytics use ML to detect unusual access patterns indicating compromise.',
                    'Incorrect. Broader than password analysis.',
                    'Incorrect. Not performance monitoring.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Identity Analytics',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Identity Analytics', 'Anomaly Detection'],
                    'tags' => ['analytics', 'anomaly-detection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privileged account discovery finds:',
                'options' => [
                    'Regular user accounts',
                    'Unknown admin and service accounts',
                    'Deleted accounts',
                    'Guest accounts only',
                ],
                'correct_options' => ['Unknown admin and service accounts'],
                'justifications' => [
                    'Incorrect. Focuses on privileged accounts.',
                    'Correct! Discovery identifies unmanaged privileged accounts that pose security risks.',
                    'Incorrect. Finds active accounts.',
                    'Incorrect. All privileged types.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Privileged Discovery',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Account Discovery', 'Shadow Admin'],
                    'tags' => ['account-discovery', 'privileged'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Access request workflows should include:',
                'options' => [
                    'Auto-approval for all',
                    'Manager and data owner approval with justification',
                    'No approval needed',
                    'IT approval only',
                ],
                'correct_options' => ['Manager and data owner approval with justification'],
                'justifications' => [
                    'Incorrect. Approval is necessary.',
                    'Correct! Proper workflow includes manager approval and data owner consent with business justification.',
                    'Incorrect. Approval prevents unauthorized access.',
                    'Incorrect. Business approval needed too.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Access Workflows',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Access Request', 'Approval Workflow'],
                    'tags' => ['access-request', 'workflow'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Identity warehouse consolidates:',
                'options' => [
                    'Passwords only',
                    'Identity data from multiple sources for analytics',
                    'User photos',
                    'Network logs',
                ],
                'correct_options' => ['Identity data from multiple sources for analytics'],
                'justifications' => [
                    'Incorrect. Much broader than passwords.',
                    'Correct! Identity warehouses aggregate data from HR, IT, and apps for comprehensive analytics.',
                    'Incorrect. Photos are minimal part.',
                    'Incorrect. Identity-focused, not network.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Identity Warehouse',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Identity Warehouse', 'Data Aggregation'],
                    'tags' => ['identity-warehouse', 'data-consolidation'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Recertification exceptions should be:',
                'options' => [
                    'Ignored',
                    'Documented with compensating controls',
                    'Automatically approved',
                    'Never allowed',
                ],
                'correct_options' => ['Documented with compensating controls'],
                'justifications' => [
                    'Incorrect. Must be addressed.',
                    'Correct! Exceptions need documentation, business justification, and compensating controls.',
                    'Incorrect. Requires review.',
                    'Incorrect. Some exceptions are valid.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Exception Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Exception Handling', 'Compensating Controls'],
                    'tags' => ['exceptions', 'recertification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Shadow IT identity risks include:',
                'options' => [
                    'Better security',
                    'Unmanaged identities outside IT control',
                    'Cost savings',
                    'Improved compliance',
                ],
                'correct_options' => ['Unmanaged identities outside IT control'],
                'justifications' => [
                    'Incorrect. Shadow IT reduces security.',
                    'Correct! Shadow IT creates identities outside governance, lacking security controls.',
                    'Incorrect. Often costs more long-term.',
                    'Incorrect. Violates compliance.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Shadow IT',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Shadow IT', 'Unmanaged Identities'],
                    'tags' => ['shadow-it', 'governance-gaps'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Modern Identity Management Trends (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Self-sovereign identity (SSI) enables:',
                'options' => [
                    'Corporate control of identity',
                    'User-controlled portable digital identity',
                    'No identity verification',
                    'Centralized identity storage',
                ],
                'correct_options' => ['User-controlled portable digital identity'],
                'justifications' => [
                    'Incorrect. SSI gives control to users.',
                    'Correct! SSI lets users control their identity claims and share selectively.',
                    'Incorrect. Includes strong verification.',
                    'Incorrect. SSI is decentralized.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Self-Sovereign Identity',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['SSI', 'Decentralized Identity'],
                    'tags' => ['ssi', 'decentralized-id'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Verifiable credentials in digital identity:',
                'options' => [
                    'Cannot be verified',
                    'Allow cryptographic proof without revealing all data',
                    'Require central authority',
                    'Expose all attributes',
                ],
                'correct_options' => ['Allow cryptographic proof without revealing all data'],
                'justifications' => [
                    'Incorrect. Verification is the purpose.',
                    'Correct! Verifiable credentials enable selective disclosure with cryptographic proof.',
                    'Incorrect. Work in decentralized model.',
                    'Incorrect. Support selective disclosure.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Verifiable Credentials',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Verifiable Credentials', 'W3C Standards'],
                    'tags' => ['verifiable-credentials', 'selective-disclosure'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Identity proofing for digital onboarding requires:',
                'options' => [
                    'Username only',
                    'Document verification, liveness detection, and data validation',
                    'Email verification only',
                    'No verification',
                ],
                'correct_options' => ['Document verification, liveness detection, and data validation'],
                'justifications' => [
                    'Incorrect. Insufficient for identity proofing.',
                    'Correct! Modern identity proofing combines document checks, biometric liveness, and data verification.',
                    'Incorrect. Email alone is insufficient.',
                    'Incorrect. Proofing requires verification.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Identity Proofing',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Identity Proofing', 'Digital Onboarding'],
                    'tags' => ['identity-proofing', 'kyc'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy-preserving identity systems use:',
                'options' => [
                    'Full data exposure',
                    'Zero-knowledge proofs and minimal disclosure',
                    'No authentication',
                    'Centralized databases',
                ],
                'correct_options' => ['Zero-knowledge proofs and minimal disclosure'],
                'justifications' => [
                    'Incorrect. Privacy requires data protection.',
                    'Correct! Privacy-preserving systems prove claims without revealing underlying data.',
                    'Incorrect. Authentication still required.',
                    'Incorrect. Often use decentralized approach.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Privacy-Preserving Identity',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Zero-Knowledge Proofs', 'Privacy by Design'],
                    'tags' => ['privacy', 'zkp'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Machine identity management addresses:',
                'options' => [
                    'Human users only',
                    'IoT devices, containers, and service credentials',
                    'Physical machines only',
                    'Nothing new',
                ],
                'correct_options' => ['IoT devices, containers, and service credentials'],
                'justifications' => [
                    'Incorrect. Machines need identities too.',
                    'Correct! Machine identity covers all non-human entities needing authentication.',
                    'Incorrect. Includes virtual entities.',
                    'Incorrect. Growing critical area.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Machine Identity',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Machine Identity', 'Non-Human Entities'],
                    'tags' => ['machine-identity', 'iot-identity'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Identity orchestration platforms enable:',
                'options' => [
                    'Single identity provider only',
                    'Integration across multiple identity systems',
                    'Manual processes',
                    'Reduced functionality',
                ],
                'correct_options' => ['Integration across multiple identity systems'],
                'justifications' => [
                    'Incorrect. Orchestration connects multiple.',
                    'Correct! Orchestration platforms integrate various IdPs and protocols seamlessly.',
                    'Incorrect. Automates identity flows.',
                    'Incorrect. Enhances capabilities.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Identity Orchestration',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Identity Orchestration', 'Integration Platform'],
                    'tags' => ['orchestration', 'integration'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Dynamic group membership uses:',
                'options' => [
                    'Static member lists',
                    'Attribute-based rules for automatic membership',
                    'Manual addition only',
                    'No automation',
                ],
                'correct_options' => ['Attribute-based rules for automatic membership'],
                'justifications' => [
                    'Incorrect. Dynamic means changing.',
                    'Correct! Dynamic groups automatically update membership based on user attributes.',
                    'Incorrect. Automation is key feature.',
                    'Incorrect. Fully automated.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Dynamic Groups',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Dynamic Groups', 'Attribute-Based Membership'],
                    'tags' => ['dynamic-groups', 'automation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Identity threat detection and response (ITDR) focuses on:',
                'options' => [
                    'Network threats only',
                    'Identity-based attack patterns and compromised credentials',
                    'Physical security',
                    'Application bugs',
                ],
                'correct_options' => ['Identity-based attack patterns and compromised credentials'],
                'justifications' => [
                    'Incorrect. ITDR is identity-specific.',
                    'Correct! ITDR detects and responds to identity compromise and credential attacks.',
                    'Incorrect. Digital identity focus.',
                    'Incorrect. Identity threats, not bugs.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ITDR',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['ITDR', 'Identity Threats'],
                    'tags' => ['itdr', 'threat-detection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Identity fabric architecture provides:',
                'options' => [
                    'Single identity silo',
                    'Unified identity services across hybrid environments',
                    'Reduced security',
                    'Manual integration',
                ],
                'correct_options' => ['Unified identity services across hybrid environments'],
                'justifications' => [
                    'Incorrect. Fabric connects silos.',
                    'Correct! Identity fabric provides consistent identity services across cloud and on-premises.',
                    'Incorrect. Enhances security.',
                    'Incorrect. Automates integration.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Identity Fabric',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Identity Fabric', 'Hybrid Architecture'],
                    'tags' => ['identity-fabric', 'hybrid-identity'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Continuous compliance in identity management requires:',
                'options' => [
                    'Annual audits only',
                    'Real-time monitoring and automated remediation',
                    'No documentation',
                    'Manual checks',
                ],
                'correct_options' => ['Real-time monitoring and automated remediation'],
                'justifications' => [
                    'Incorrect. Continuous means ongoing.',
                    'Correct! Continuous compliance monitors violations in real-time and auto-remediates.',
                    'Incorrect. Documentation essential.',
                    'Incorrect. Automation required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Continuous Compliance',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Management',
                    'references' => ['Continuous Compliance', 'Real-time Monitoring'],
                    'tags' => ['continuous-compliance', 'automation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        foreach ($questions as $questionData) {
            Question::create($questionData);
        }

        $this->command->info('Successfully seeded '.count($questions).' D5L2 Identity Management draft questions.');
    }
}
