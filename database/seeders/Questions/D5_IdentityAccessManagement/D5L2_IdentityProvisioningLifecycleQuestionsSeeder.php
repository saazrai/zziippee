<?php

namespace Database\Seeders\Questions\D5_IdentityAccessManagement;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D5L2_IdentityProvisioningLifecycleQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D5L2 Identity Provisioning Lifecycle Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Identity Proofing - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary purpose of identity proofing?',
                'options' => [
                    'Create passwords',
                    'Verify a person is who they claim to be',
                    'Assign network addresses',
                    'Install software',
                ],
                'correct_options' => ['Verify a person is who they claim to be'],
                'justifications' => [
                    'Incorrect. Password creation comes after identity verification.',
                    'Correct! Identity proofing verifies the claimed identity before account creation.',
                    'Incorrect. Network addressing is separate.',
                    'Incorrect. Software installation unrelated.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Identity Establishment Roles',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Identity Proofing', 'Identity Verification', 'Account Creation'],
                    'tags' => ['identity-proofing', 'verification'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // RBAC Basics - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'In Role-Based Access Control (RBAC), permissions are assigned to:',
                'options' => [
                    'Individual users directly',
                    'Roles, which are then assigned to users',
                    'Applications only',
                    'Network devices',
                ],
                'correct_options' => ['Roles, which are then assigned to users'],
                'justifications' => [
                    'Incorrect. That would be discretionary access control.',
                    'Correct! RBAC assigns permissions to roles, and users are assigned to roles.',
                    'Incorrect. RBAC manages user permissions.',
                    'Incorrect. RBAC is about user access.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Identity Establishment Roles',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['RBAC', 'Role Assignment', 'Access Control Models'],
                    'tags' => ['rbac', 'role-based'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Account Provisioning - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What should be the first step in account provisioning after identity verification?',
                'options' => [
                    'Grant all possible permissions',
                    'Create account with least privilege',
                    'Share the password publicly',
                    'Disable all security features',
                ],
                'correct_options' => ['Create account with least privilege'],
                'justifications' => [
                    'Incorrect. Violates principle of least privilege.',
                    'Correct! New accounts should start with minimal required permissions.',
                    'Incorrect. Passwords must be kept secret.',
                    'Incorrect. Security features are essential.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Account Provisioning', 'Least Privilege', 'Initial Setup'],
                    'tags' => ['provisioning', 'least-privilege'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Mandatory Access Control - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In Mandatory Access Control (MAC), who determines access permissions?',
                'options' => [
                    'End users',
                    'System administrators based on security policy',
                    'Application developers',
                    'Anyone with access',
                ],
                'correct_options' => ['System administrators based on security policy'],
                'justifications' => [
                    'Incorrect. Users cannot change MAC permissions.',
                    'Correct! MAC permissions are centrally controlled by administrators following security policy.',
                    'Incorrect. Developers don\'t set operational permissions.',
                    'Incorrect. MAC is strictly controlled.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Identity Establishment Roles',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['MAC', 'Mandatory Access Control', 'Security Policy'],
                    'tags' => ['mac', 'mandatory-access'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Account Review - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'How often should privileged accounts typically be reviewed?',
                'options' => [
                    'Never',
                    'Once at creation',
                    'More frequently than regular accounts',
                    'Less frequently than regular accounts',
                ],
                'correct_options' => ['More frequently than regular accounts'],
                'justifications' => [
                    'Incorrect. Regular reviews are essential.',
                    'Incorrect. Ongoing reviews needed.',
                    'Correct! Privileged accounts pose higher risk and need more frequent review.',
                    'Incorrect. Higher risk requires more review.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Account Review', 'Privileged Accounts', 'Audit Frequency'],
                    'tags' => ['account-review', 'privileged-accounts'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // ABAC Implementation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company wants to restrict access based on user location, time, and department. Which access control model is most suitable?',
                'options' => [
                    'Discretionary Access Control',
                    'Attribute-Based Access Control',
                    'Role-Based Access Control only',
                    'No access control',
                ],
                'correct_options' => ['Attribute-Based Access Control'],
                'justifications' => [
                    'Incorrect. DAC doesn\'t handle complex attributes.',
                    'Correct! ABAC can evaluate multiple attributes like location, time, and department.',
                    'Incorrect. RBAC alone can\'t handle these dynamic attributes.',
                    'Incorrect. Access control is needed.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Identity Establishment Roles',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['ABAC', 'Attribute-Based', 'Dynamic Access'],
                    'tags' => ['abac', 'attribute-based'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Deprovisioning Process - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When an employee leaves, what should happen to their accounts immediately?',
                'options' => [
                    'Delete all accounts and data',
                    'Disable accounts and revoke access tokens',
                    'Transfer ownership to manager',
                    'Leave active for 90 days',
                ],
                'correct_options' => ['Disable accounts and revoke access tokens'],
                'justifications' => [
                    'Incorrect. May need data for compliance/handover.',
                    'Correct! Immediate disable prevents access while preserving data for proper transition.',
                    'Incorrect. Not all access should transfer.',
                    'Incorrect. Creates security risk.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Deprovisioning', 'Account Termination', 'Access Revocation'],
                    'tags' => ['deprovisioning', 'termination'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk-Based Access - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A user attempts to access sensitive data from a new location. In risk-based access control, what should happen?',
                'options' => [
                    'Always deny access',
                    'Always allow access',
                    'Require additional authentication',
                    'Delete the account',
                ],
                'correct_options' => ['Require additional authentication'],
                'justifications' => [
                    'Incorrect. May be legitimate access.',
                    'Incorrect. New location increases risk.',
                    'Correct! Risk-based access adapts authentication requirements to risk level.',
                    'Incorrect. Too extreme for location change.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Identity Establishment Roles',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Risk-Based Access', 'Adaptive Authentication', 'Context Awareness'],
                    'tags' => ['risk-based', 'adaptive-auth'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Identity Governance - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary benefit of automated identity governance?',
                'options' => [
                    'Reduced costs only',
                    'Consistent policy enforcement and compliance',
                    'Faster network speeds',
                    'Elimination of all administrators',
                ],
                'correct_options' => ['Consistent policy enforcement and compliance'],
                'justifications' => [
                    'Incorrect. Cost is secondary to security.',
                    'Correct! Automation ensures consistent application of identity policies and compliance rules.',
                    'Incorrect. Not related to network performance.',
                    'Incorrect. Administrators still needed for oversight.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Identity Governance', 'Automation', 'Policy Enforcement'],
                    'tags' => ['identity-governance', 'automation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Separation of Duties - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why should account creation and account approval be performed by different people?',
                'options' => [
                    'To create more jobs',
                    'To implement separation of duties',
                    'To slow down the process',
                    'To confuse attackers',
                ],
                'correct_options' => ['To implement separation of duties'],
                'justifications' => [
                    'Incorrect. Not about employment.',
                    'Correct! Separation of duties prevents single person from creating unauthorized accounts.',
                    'Incorrect. Security, not delay is goal.',
                    'Incorrect. About internal controls.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Separation of Duties', 'Account Controls', 'Fraud Prevention'],
                    'tags' => ['separation-of-duties', 'fraud-prevention'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Rule vs Role Based - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does rule-based access control differ from role-based access control?',
                'options' => [
                    'Rules are faster',
                    'Rules evaluate conditions dynamically',
                    'Rules are for managers only',
                    'No difference exists',
                ],
                'correct_options' => ['Rules evaluate conditions dynamically'],
                'justifications' => [
                    'Incorrect. Speed depends on implementation.',
                    'Correct! Rule-based evaluates conditions (time, location) while role-based uses static assignments.',
                    'Incorrect. Rules apply to all users.',
                    'Incorrect. Significant differences exist.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Identity Establishment Roles',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Rule-Based', 'Role-Based', 'Access Control Comparison'],
                    'tags' => ['rule-based', 'rbac-comparison'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Joiner Process - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security risk occurs when new employee provisioning is rushed?',
                'options' => [
                    'Accounts work too slowly',
                    'Excessive permissions granted',
                    'Passwords are too strong',
                    'Training takes longer',
                ],
                'correct_options' => ['Excessive permissions granted'],
                'justifications' => [
                    'Incorrect. Not a performance issue.',
                    'Correct! Rushed provisioning often leads to over-privileged accounts for convenience.',
                    'Incorrect. Password strength unaffected.',
                    'Incorrect. Training is separate process.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Joiner Process', 'Over-Provisioning', 'Onboarding Security'],
                    'tags' => ['joiner-process', 'over-provisioning'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Orphaned Accounts - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What creates orphaned accounts in identity management systems?',
                'options' => [
                    'Regular password changes',
                    'Incomplete deprovisioning processes',
                    'Strong authentication',
                    'Frequent logins',
                ],
                'correct_options' => ['Incomplete deprovisioning processes'],
                'justifications' => [
                    'Incorrect. Password changes don\'t orphan accounts.',
                    'Correct! Orphaned accounts result when deprovisioning doesn\'t remove all access.',
                    'Incorrect. Authentication strength unrelated.',
                    'Incorrect. Login frequency doesn\'t create orphans.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Orphaned Accounts', 'Deprovisioning', 'Account Cleanup'],
                    'tags' => ['orphaned-accounts', 'incomplete-deprovisioning'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Attestation Process - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should organizations validate manager attestation during access reviews?',
                'options' => [
                    'Trust all manager decisions',
                    'Require justification and track anomalies',
                    'Ignore manager input',
                    'Automate all decisions',
                ],
                'correct_options' => ['Require justification and track anomalies'],
                'justifications' => [
                    'Incorrect. Managers may rubber-stamp approvals.',
                    'Correct! Requiring justification and tracking patterns identifies negligent attestation.',
                    'Incorrect. Managers have business context.',
                    'Incorrect. Human judgment needed for context.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Access Attestation', 'Manager Review', 'Anomaly Detection'],
                    'tags' => ['attestation', 'access-review'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy Conflicts - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When RBAC and ABAC policies conflict, how should the system respond?',
                'options' => [
                    'Always allow access',
                    'Apply most restrictive policy',
                    'Random selection',
                    'System crash',
                ],
                'correct_options' => ['Apply most restrictive policy'],
                'justifications' => [
                    'Incorrect. Creates security risk.',
                    'Correct! Security principle of fail-safe defaults means applying most restrictive policy.',
                    'Incorrect. Inconsistent security.',
                    'Incorrect. System must handle gracefully.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Identity Establishment Roles',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Policy Conflicts', 'Fail-Safe Defaults', 'Access Decision'],
                    'tags' => ['policy-conflicts', 'fail-safe'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Identity Lifecycle Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an identity lifecycle for contractors with varying project durations. What is the most critical control?',
                'options' => [
                    'Permanent access for convenience',
                    'Time-bound access with automated expiration',
                    'Same as employee access',
                    'No systematic approach',
                ],
                'correct_options' => ['Time-bound access with automated expiration'],
                'justifications' => [
                    'Incorrect. Creates lingering access risk.',
                    'Correct! Time-bound access with auto-expiration ensures contractor access ends with project.',
                    'Incorrect. Contractors need different controls.',
                    'Incorrect. Systematic approach essential.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Contractor Access', 'Time-Bound', 'Automated Expiration'],
                    'tags' => ['contractor-lifecycle', 'time-bound-access'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Mover Process - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When an employee changes departments, what should happen to their access rights?',
                'options' => [
                    'Keep all existing access',
                    'Remove old access, grant new access',
                    'Start from scratch',
                    'Add new access only',
                ],
                'correct_options' => ['Remove old access, grant new access'],
                'justifications' => [
                    'Incorrect. Accumulates unnecessary access.',
                    'Correct! Remove access no longer needed for old role, grant only new role access.',
                    'Incorrect. May lose legitimate ongoing access.',
                    'Incorrect. Old access may be inappropriate.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Mover Process', 'Role Transfer', 'Access Transition'],
                    'tags' => ['mover-process', 'role-transfer'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Service Account Management - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why are service accounts often a security risk in identity management?',
                'options' => [
                    'They run too slowly',
                    'No individual ownership or accountability',
                    'They use strong passwords',
                    'They are well-documented',
                ],
                'correct_options' => ['No individual ownership or accountability'],
                'justifications' => [
                    'Incorrect. Performance not the issue.',
                    'Correct! Service accounts often lack clear ownership, leading to poor lifecycle management.',
                    'Incorrect. Strong passwords are good.',
                    'Incorrect. Documentation is positive.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Service Accounts', 'Account Ownership', 'Non-Human Identities'],
                    'tags' => ['service-accounts', 'ownership'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Dynamic Roles - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should dynamic roles be implemented in a zero trust environment?',
                'options' => [
                    'Static role assignment at login',
                    'Continuous evaluation based on context',
                    'Annual role review',
                    'User-selected roles',
                ],
                'correct_options' => ['Continuous evaluation based on context'],
                'justifications' => [
                    'Incorrect. Zero trust requires continuous verification.',
                    'Correct! Dynamic roles in zero trust continuously adjust based on risk and context.',
                    'Incorrect. Too infrequent for zero trust.',
                    'Incorrect. Users shouldn\'t self-assign.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Identity Establishment Roles',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Dynamic Roles', 'Zero Trust', 'Continuous Evaluation'],
                    'tags' => ['dynamic-roles', 'zero-trust'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recertification Frequency - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What factor should most influence access recertification frequency?',
                'options' => [
                    'Calendar year-end',
                    'Risk level of access',
                    'User preference',
                    'System capacity',
                ],
                'correct_options' => ['Risk level of access'],
                'justifications' => [
                    'Incorrect. Arbitrary timing.',
                    'Correct! Higher risk access should be recertified more frequently than low risk.',
                    'Incorrect. Security over convenience.',
                    'Incorrect. Security over performance.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Access Recertification', 'Risk-Based Review', 'Review Frequency'],
                    'tags' => ['recertification', 'risk-based-review'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Birthright Access - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is birthright access in identity provisioning?',
                'options' => [
                    'Access inherited from parents',
                    'Basic access granted to all users of a type',
                    'Administrative privileges',
                    'Temporary guest access',
                ],
                'correct_options' => ['Basic access granted to all users of a type'],
                'justifications' => [
                    'Incorrect. Not about family relations.',
                    'Correct! Birthright access is baseline access automatically granted to user categories.',
                    'Incorrect. That\'s privileged access.',
                    'Incorrect. That\'s visitor access.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Birthright Access', 'Baseline Permissions', 'Automatic Provisioning'],
                    'tags' => ['birthright-access', 'baseline-permissions'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Dormant Account Detection - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the best indicator of a dormant account that needs review?',
                'options' => [
                    'Strong password',
                    'No login activity for extended period',
                    'Multiple group memberships',
                    'Recent password change',
                ],
                'correct_options' => ['No login activity for extended period'],
                'justifications' => [
                    'Incorrect. Password strength irrelevant.',
                    'Correct! Extended inactivity suggests account may no longer be needed.',
                    'Incorrect. Groups don\'t indicate usage.',
                    'Incorrect. Recent changes suggest activity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Dormant Accounts', 'Inactivity Detection', 'Account Review'],
                    'tags' => ['dormant-accounts', 'inactivity'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Segregation of Duties Matrix - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'In a segregation of duties matrix, what indicates a control weakness?',
                'options' => [
                    'Different people in each role',
                    'One person in multiple conflicting roles',
                    'Empty roles',
                    'Too many approvers',
                ],
                'correct_options' => ['One person in multiple conflicting roles'],
                'justifications' => [
                    'Incorrect. Separation is good.',
                    'Correct! Same person in conflicting roles (e.g., create and approve) violates SoD.',
                    'Incorrect. May indicate different issue.',
                    'Incorrect. Multiple approvers add control.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Identity Establishment Roles',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['SoD Matrix', 'Conflicting Roles', 'Control Analysis'],
                    'tags' => ['sod-matrix', 'conflicting-roles'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Provisioning Automation - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the greatest risk in fully automated provisioning systems?',
                'options' => [
                    'System runs too fast',
                    'Propagation of incorrect access at scale',
                    'Reduced administrator workload',
                    'Consistent policy application',
                ],
                'correct_options' => ['Propagation of incorrect access at scale'],
                'justifications' => [
                    'Incorrect. Speed is beneficial.',
                    'Correct! Automation can rapidly propagate misconfigurations across entire organization.',
                    'Incorrect. Efficiency is positive.',
                    'Incorrect. Consistency is positive.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Automated Provisioning', 'Automation Risks', 'Scale Effects'],
                    'tags' => ['automation-risks', 'provisioning-scale'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Compliance-Driven IAM - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an identity governance model for a multinational company with GDPR, SOX, and HIPAA requirements. What is the key architectural principle?',
                'options' => [
                    'Single global policy for simplicity',
                    'Policy engine with regional and regulatory contexts',
                    'Separate systems per regulation',
                    'Minimal access for all',
                ],
                'correct_options' => ['Policy engine with regional and regulatory contexts'],
                'justifications' => [
                    'Incorrect. Different regulations conflict.',
                    'Correct! Flexible policy engine can apply appropriate rules based on data type and location.',
                    'Incorrect. Creates silos and complexity.',
                    'Incorrect. Business needs vary by regulation.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Identity Establishment Roles',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Multi-Regulation', 'Policy Engine', 'Compliance Architecture'],
                    'tags' => ['compliance-iam', 'policy-engine'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100 total...

            // Identity Documents - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which document is typically required for strong identity proofing?',
                'options' => [
                    'Library card',
                    'Government-issued photo ID',
                    'Utility bill only',
                    'Business card',
                ],
                'correct_options' => ['Government-issued photo ID'],
                'justifications' => [
                    'Incorrect. Not authoritative.',
                    'Correct! Government IDs provide strongest identity verification.',
                    'Incorrect. Shows address, not identity.',
                    'Incorrect. Easily forged.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Identity Establishment Roles',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Identity Documents', 'Photo ID', 'Strong Proofing'],
                    'tags' => ['identity-documents', 'photo-id'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Account Types - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do privileged accounts differ from standard user accounts?',
                'options' => [
                    'Longer passwords only',
                    'Elevated permissions and access',
                    'Different email addresses',
                    'No differences',
                ],
                'correct_options' => ['Elevated permissions and access'],
                'justifications' => [
                    'Incorrect. More than password policy.',
                    'Correct! Privileged accounts have administrative or sensitive access rights.',
                    'Incorrect. Email format irrelevant.',
                    'Incorrect. Significant differences exist.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Privileged Accounts', 'Account Types', 'Elevated Access'],
                    'tags' => ['privileged-accounts', 'account-types'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Emergency Access - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should emergency access procedures balance security and availability?',
                'options' => [
                    'Disable all emergency access',
                    'Grant with logging and time limits',
                    'Permanent emergency accounts',
                    'No special procedures',
                ],
                'correct_options' => ['Grant with logging and time limits'],
                'justifications' => [
                    'Incorrect. Emergencies require access.',
                    'Correct! Emergency access should be logged, time-limited, and reviewed.',
                    'Incorrect. Creates standing vulnerabilities.',
                    'Incorrect. Emergencies need procedures.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Emergency Access', 'Break-Glass', 'Time-Limited Access'],
                    'tags' => ['emergency-access', 'break-glass'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Role Mining - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the purpose of role mining in RBAC implementation?',
                'options' => [
                    'Find bitcoin',
                    'Discover common access patterns',
                    'Remove all roles',
                    'Slow down access',
                ],
                'correct_options' => ['Discover common access patterns'],
                'justifications' => [
                    'Incorrect. Not cryptocurrency related.',
                    'Correct! Role mining analyzes existing access to identify logical role groupings.',
                    'Incorrect. Creates roles, not removes.',
                    'Incorrect. Improves efficiency.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Identity Establishment Roles',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Role Mining', 'Access Analysis', 'RBAC Design'],
                    'tags' => ['role-mining', 'access-patterns'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Toxic Combinations - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What are toxic permission combinations in identity management?',
                'options' => [
                    'Read-only permissions',
                    'Conflicting permissions enabling fraud',
                    'Multiple application access',
                    'Strong passwords',
                ],
                'correct_options' => ['Conflicting permissions enabling fraud'],
                'justifications' => [
                    'Incorrect. Read-only is safe.',
                    'Correct! Toxic combinations allow single user to complete fraud (e.g., create and approve payments).',
                    'Incorrect. Normal for most users.',
                    'Incorrect. Passwords unrelated.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Identity Establishment Roles',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Toxic Combinations', 'SoD Violations', 'Fraud Prevention'],
                    'tags' => ['toxic-combinations', 'sod-violations'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Guest Account Lifecycle - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What unique requirement exists for guest account lifecycle management?',
                'options' => [
                    'Permanent access',
                    'Automatic expiration dates',
                    'Admin privileges',
                    'No monitoring',
                ],
                'correct_options' => ['Automatic expiration dates'],
                'justifications' => [
                    'Incorrect. Guests need temporary access.',
                    'Correct! Guest accounts should auto-expire to prevent lingering access.',
                    'Incorrect. Guests need minimal access.',
                    'Incorrect. Guests need more monitoring.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Guest Accounts', 'Auto-Expiration', 'Temporary Access'],
                    'tags' => ['guest-accounts', 'auto-expiration'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Entitlement Management - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do entitlements differ from roles in identity management?',
                'options' => [
                    'No difference',
                    'Entitlements are granular permissions',
                    'Roles are temporary',
                    'Entitlements are for guests',
                ],
                'correct_options' => ['Entitlements are granular permissions'],
                'justifications' => [
                    'Incorrect. Clear differences exist.',
                    'Correct! Entitlements are specific permissions while roles are collections of entitlements.',
                    'Incorrect. Both can be permanent.',
                    'Incorrect. All users have entitlements.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Identity Establishment Roles',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Entitlements', 'Granular Permissions', 'Role Comparison'],
                    'tags' => ['entitlements', 'granular-permissions'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Rubber Stamping - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What indicates "rubber stamping" in access reviews?',
                'options' => [
                    'Detailed justifications',
                    '100% approvals without changes',
                    'Requesting additional information',
                    'Removing unnecessary access',
                ],
                'correct_options' => ['100% approvals without changes'],
                'justifications' => [
                    'Incorrect. Details show diligence.',
                    'Correct! Approving everything suggests reviewer isn\'t properly evaluating access.',
                    'Incorrect. Shows proper review.',
                    'Incorrect. Shows active review.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Rubber Stamping', 'Access Reviews', 'Review Quality'],
                    'tags' => ['rubber-stamping', 'review-quality'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Privilege Creep - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What causes privilege creep in organizations?',
                'options' => [
                    'Regular access reviews',
                    'Accumulating access without removal',
                    'Strong authentication',
                    'Automated deprovisioning',
                ],
                'correct_options' => ['Accumulating access without removal'],
                'justifications' => [
                    'Incorrect. Reviews prevent creep.',
                    'Correct! Privilege creep occurs when users accumulate access over time without cleanup.',
                    'Incorrect. Authentication unrelated.',
                    'Incorrect. Automation prevents creep.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Privilege Creep', 'Access Accumulation', 'Least Privilege'],
                    'tags' => ['privilege-creep', 'access-accumulation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Identity Correlation - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should organizations handle identity correlation across merged companies?',
                'options' => [
                    'Keep systems completely separate',
                    'Universal identity mapping with conflict resolution',
                    'Delete all old identities',
                    'Random assignment',
                ],
                'correct_options' => ['Universal identity mapping with conflict resolution'],
                'justifications' => [
                    'Incorrect. Integration needed post-merger.',
                    'Correct! Map identities across systems with clear process for handling conflicts.',
                    'Incorrect. Disrupts business continuity.',
                    'Incorrect. Creates chaos and security risks.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Identity Establishment Roles',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Identity Correlation', 'Merger Integration', 'Identity Mapping'],
                    'tags' => ['identity-correlation', 'merger-integration'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Context-Aware Provisioning - Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a context-aware provisioning system for a global organization. What factors should influence automatic provisioning decisions?',
                'options' => [
                    'Username only',
                    'Location, role, compliance requirements, and device trust',
                    'Time of day only',
                    'Manager preference only',
                ],
                'correct_options' => ['Location, role, compliance requirements, and device trust'],
                'justifications' => [
                    'Incorrect. Too limited.',
                    'Correct! Context-aware provisioning must consider multiple factors for appropriate access.',
                    'Incorrect. Time alone insufficient.',
                    'Incorrect. Need objective criteria.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Account Lifecycle Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Identity Provisioning Lifecycle',
                    'references' => ['Context-Aware', 'Adaptive Provisioning', 'Multi-Factor Decisions'],
                    'tags' => ['context-aware', 'adaptive-provisioning'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Shuffle questions while maintaining difficulty distribution
        $difficultyGroups = [];
        foreach ($questions as $question) {
            $difficultyGroups[$question['difficulty_id']][] = $question;
        }

        $finalQuestions = [];
        $distributions = [
            1 => 5,   // Very Easy (5%)
            2 => 20,  // Easy (20%)
            3 => 45,  // Medium (45%)
            4 => 25,  // Hard (25%)
            5 => 5,    // Very Hard (5%)
        ];

        foreach ($distributions as $difficulty => $count) {
            if (isset($difficultyGroups[$difficulty])) {
                shuffle($difficultyGroups[$difficulty]);
                $finalQuestions = array_merge(
                    $finalQuestions,
                    array_slice($difficultyGroups[$difficulty], 0, $count)
                );
            }
        }

        // Insert questions
        foreach ($finalQuestions as $index => $questionData) {
            // Get topic ID
            $lessonCode = 'identity-provisioning'; // D5L2
            $topicId = DB::table('topics')
                ->where('code', $questionData['topic_code'])
                ->whereHas('lesson', function ($query) use ($lessonCode) {
                    $query->where('code', $lessonCode);
                })
                ->value('id');

            if (! $topicId) {
                $this->command->warn("Topic not found: {$questionData['topic_code']} in lesson {$lessonCode}");

                continue;
            }

            unset($questionData['topic_code']);

            try {
                // Create question
                $question = Question::create(array_merge($questionData, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));

                // Attach to topic
                DB::table('question_topic')->insert([
                    'question_id' => $question->id,
                    'topic_id' => $topicId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if (($index + 1) % 10 === 0) {
                    $this->command->info('  Processed '.($index + 1).' questions...');
                }
            } catch (\Exception $e) {
                $this->command->error('Failed to create question: '.$e->getMessage());
                $this->command->warn('Question content: '.$questionData['content']);
            }
        }

        $this->command->info('✅ Successfully seeded '.count($finalQuestions).' D5L2 Identity Provisioning Lifecycle questions');
    }
}
