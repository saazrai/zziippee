<?php

namespace Database\Seeders\Questions\D5_IdentityAccessManagement;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D5L1_AccessControlDraftQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D5L1 Access Control Draft Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Physical Access Control Systems (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Modern physical access control systems using mobile credentials provide:',
                'options' => [
                    'Weaker security than cards',
                    'Dynamic credentials with encryption and remote management',
                    'No audit trail',
                    'Anonymous access',
                ],
                'correct_options' => ['Dynamic credentials with encryption and remote management'],
                'justifications' => [
                    'Incorrect. Mobile credentials can be more secure.',
                    'Correct! Mobile credentials use encryption, can be remotely revoked, and support dynamic updates.',
                    'Incorrect. Mobile systems provide detailed audit trails.',
                    'Incorrect. Mobile credentials are tied to identity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Physical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Mobile Credentials', 'PACS'],
                    'tags' => ['mobile-credentials', 'physical-access'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Anti-passback in physical access control prevents:',
                'options' => [
                    'Legitimate entry',
                    'Sharing credentials for unauthorized re-entry',
                    'Emergency exits',
                    'Visitor access',
                ],
                'correct_options' => ['Sharing credentials for unauthorized re-entry'],
                'justifications' => [
                    'Incorrect. Allows legitimate sequential access.',
                    'Correct! Anti-passback ensures a credential must exit before re-entering, preventing sharing.',
                    'Incorrect. Emergency exits remain functional.',
                    'Incorrect. Visitors can have anti-passback rules.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Anti-Passback',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Anti-Passback', 'Credential Sharing'],
                    'tags' => ['anti-passback', 'access-control'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Biometric physical access systems must address:',
                'options' => [
                    'Only accuracy',
                    'Privacy, template security, and liveness detection',
                    'Speed only',
                    'Cost only',
                ],
                'correct_options' => ['Privacy, template security, and liveness detection'],
                'justifications' => [
                    'Incorrect. Multiple factors beyond accuracy.',
                    'Correct! Biometric systems need privacy protection, secure template storage, and anti-spoofing.',
                    'Incorrect. Security is more important than speed.',
                    'Incorrect. Security trumps cost considerations.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Biometric Access',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Biometrics', 'Liveness Detection'],
                    'tags' => ['biometrics', 'physical-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Occupancy tracking in modern access control enables:',
                'options' => [
                    'Privacy violations only',
                    'Emergency mustering and space utilization',
                    'Slower evacuation',
                    'No business value',
                ],
                'correct_options' => ['Emergency mustering and space utilization'],
                'justifications' => [
                    'Incorrect. Can be implemented with privacy protection.',
                    'Correct! Occupancy data helps emergency response and optimizes space usage.',
                    'Incorrect. Improves evacuation efficiency.',
                    'Incorrect. Provides significant operational value.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Occupancy Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Occupancy Tracking', 'Emergency Response'],
                    'tags' => ['occupancy', 'mustering'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Convergence of physical and logical access control provides:',
                'options' => [
                    'Increased complexity only',
                    'Unified identity management and correlated security',
                    'Weaker security',
                    'Separate systems',
                ],
                'correct_options' => ['Unified identity management and correlated security'],
                'justifications' => [
                    'Incorrect. Convergence can simplify management.',
                    'Correct! Convergence enables single identity, correlated alerts, and comprehensive security.',
                    'Incorrect. Properly implemented convergence strengthens security.',
                    'Incorrect. Convergence integrates systems.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Converged Access',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Converged Security', 'PACS/LACS'],
                    'tags' => ['convergence', 'unified-access'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Visitor management systems integrated with access control should:',
                'options' => [
                    'Grant unlimited access',
                    'Provide time-bound, escorted access with photo capture',
                    'Skip registration',
                    'Use permanent badges',
                ],
                'correct_options' => ['Provide time-bound, escorted access with photo capture'],
                'justifications' => [
                    'Incorrect. Visitors need restricted access.',
                    'Correct! Modern VMS provides temporary access, escort requirements, and identity verification.',
                    'Incorrect. Registration is essential for security.',
                    'Incorrect. Visitor badges must be temporary.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Visitor Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['VMS', 'Visitor Security'],
                    'tags' => ['visitor-management', 'temporary-access'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Tailgating detection systems use:',
                'options' => [
                    'Honor system only',
                    'Video analytics and sensor fusion',
                    'Manual monitoring only',
                    'Badge readers only',
                ],
                'correct_options' => ['Video analytics and sensor fusion'],
                'justifications' => [
                    'Incorrect. Technical controls are needed.',
                    'Correct! Modern systems combine video analytics, optical sensors, and weight detection.',
                    'Incorrect. Automation improves detection.',
                    'Incorrect. Badge readers can\'t detect tailgating.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Tailgating Prevention',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Tailgating Detection', 'Sensor Fusion'],
                    'tags' => ['tailgating', 'piggybacking'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Duress codes in access control systems:',
                'options' => [
                    'Deny access',
                    'Grant access while silently alerting security',
                    'Lock down the facility',
                    'Disable all access',
                ],
                'correct_options' => ['Grant access while silently alerting security'],
                'justifications' => [
                    'Incorrect. Denial could escalate danger.',
                    'Correct! Duress codes appear to work normally while triggering silent alarms.',
                    'Incorrect. Could trap people in danger.',
                    'Incorrect. Must appear to function normally.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Duress Codes',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Duress Codes', 'Emergency Response'],
                    'tags' => ['duress', 'coercion'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Global entry/exit systems track:',
                'options' => [
                    'Entry only',
                    'Both entry and exit for accurate occupancy',
                    'Exit only',
                    'Neither entry nor exit',
                ],
                'correct_options' => ['Both entry and exit for accurate occupancy'],
                'justifications' => [
                    'Incorrect. Exit tracking is equally important.',
                    'Correct! Tracking both movements provides accurate occupancy for safety and security.',
                    'Incorrect. Entry tracking is essential.',
                    'Incorrect. Both must be tracked.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Entry/Exit Tracking',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Global Entry/Exit', 'Occupancy Tracking'],
                    'tags' => ['entry-exit', 'tracking'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Two-person integrity (TPI) access control requires:',
                'options' => [
                    'One authorized person',
                    'Two authorized persons to be present simultaneously',
                    'Sequential access',
                    'Manager approval only',
                ],
                'correct_options' => ['Two authorized persons to be present simultaneously'],
                'justifications' => [
                    'Incorrect. TPI requires two people.',
                    'Correct! TPI ensures no single person can access sensitive areas alone.',
                    'Incorrect. Must be simultaneous presence.',
                    'Incorrect. Physical presence of two is required.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Two-Person Integrity',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['TPI', 'Dual Control'],
                    'tags' => ['two-person', 'dual-control'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Logical Access Control Evolution (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Passwordless authentication achieves security through:',
                'options' => [
                    'No authentication',
                    'Cryptographic keys and biometrics instead of passwords',
                    'Weaker security',
                    'Username only',
                ],
                'correct_options' => ['Cryptographic keys and biometrics instead of passwords'],
                'justifications' => [
                    'Incorrect. Authentication is still required.',
                    'Correct! Passwordless uses FIDO2 keys, biometrics, or device credentials for stronger security.',
                    'Incorrect. Passwordless improves security.',
                    'Incorrect. Still requires strong authentication.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Passwordless Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Passwordless', 'FIDO2'],
                    'tags' => ['passwordless', 'modern-auth'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Continuous authentication monitors:',
                'options' => [
                    'Login only',
                    'User behavior throughout the session',
                    'Logout only',
                    'Nothing after login',
                ],
                'correct_options' => ['User behavior throughout the session'],
                'justifications' => [
                    'Incorrect. Goes beyond initial authentication.',
                    'Correct! Continuous auth monitors typing patterns, mouse movements, and behavior for anomalies.',
                    'Incorrect. Monitors entire session.',
                    'Incorrect. Continuous means ongoing monitoring.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Continuous Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Continuous Authentication', 'Behavioral Analytics'],
                    'tags' => ['continuous-auth', 'behavioral'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Risk-based authentication adjusts:',
                'options' => [
                    'Nothing',
                    'Authentication requirements based on context',
                    'User passwords',
                    'Network speed',
                ],
                'correct_options' => ['Authentication requirements based on context'],
                'justifications' => [
                    'Incorrect. RBA is dynamic.',
                    'Correct! RBA requires stronger authentication for high-risk contexts (new device, location).',
                    'Incorrect. Adjusts requirements, not passwords.',
                    'Incorrect. About security, not performance.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Risk-Based Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['RBA', 'Adaptive Authentication'],
                    'tags' => ['risk-based', 'adaptive-auth'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Just-In-Time (JIT) access provides:',
                'options' => [
                    'Permanent elevated privileges',
                    'Temporary access when needed with automatic revocation',
                    'No access control',
                    'Delayed access',
                ],
                'correct_options' => ['Temporary access when needed with automatic revocation'],
                'justifications' => [
                    'Incorrect. JIT eliminates standing privileges.',
                    'Correct! JIT grants access only when needed for specific duration then auto-revokes.',
                    'Incorrect. JIT is sophisticated access control.',
                    'Incorrect. JIT provides immediate temporary access.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'JIT Access',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Just-In-Time Access', 'Zero Standing Privileges'],
                    'tags' => ['jit-access', 'temporary-privileges'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Context-aware access control considers:',
                'options' => [
                    'Username only',
                    'Device, location, time, and behavior patterns',
                    'Password strength only',
                    'Nothing beyond credentials',
                ],
                'correct_options' => ['Device, location, time, and behavior patterns'],
                'justifications' => [
                    'Incorrect. Context goes beyond identity.',
                    'Correct! Context-aware systems evaluate multiple environmental factors for access decisions.',
                    'Incorrect. Passwords are one small factor.',
                    'Incorrect. Context is the key differentiator.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Context-Aware Access',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Context-Aware Security', 'Environmental Factors'],
                    'tags' => ['context-aware', 'adaptive-access'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Device trust in modern access control requires:',
                'options' => [
                    'Any device access',
                    'Device health attestation and compliance verification',
                    'No device checks',
                    'MAC address only',
                ],
                'correct_options' => ['Device health attestation and compliance verification'],
                'justifications' => [
                    'Incorrect. Untrusted devices pose risks.',
                    'Correct! Device trust verifies patch level, security software, and configuration compliance.',
                    'Incorrect. Device verification is essential.',
                    'Incorrect. MAC addresses are easily spoofed.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Device Trust',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Device Trust', 'Endpoint Compliance'],
                    'tags' => ['device-trust', 'compliance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Attribute-Based Access Control (ABAC) decisions use:',
                'options' => [
                    'Roles only',
                    'Multiple attributes of subject, resource, and environment',
                    'Time only',
                    'Single attribute',
                ],
                'correct_options' => ['Multiple attributes of subject, resource, and environment'],
                'justifications' => [
                    'Incorrect. ABAC goes beyond roles.',
                    'Correct! ABAC evaluates multiple attributes like clearance, project, location, and classification.',
                    'Incorrect. Time is one of many attributes.',
                    'Incorrect. ABAC uses multiple attributes.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ABAC',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['ABAC', 'Attribute-Based Control'],
                    'tags' => ['abac', 'attribute-based'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Policy-Based Access Control (PBAC) enables:',
                'options' => [
                    'Static permissions only',
                    'Dynamic access decisions based on centralized policies',
                    'No flexibility',
                    'User-defined access',
                ],
                'correct_options' => ['Dynamic access decisions based on centralized policies'],
                'justifications' => [
                    'Incorrect. PBAC is dynamic.',
                    'Correct! PBAC uses policy engines to make real-time decisions based on current context.',
                    'Incorrect. PBAC provides maximum flexibility.',
                    'Incorrect. Policies are centrally managed.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'PBAC',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['PBAC', 'Policy Engine'],
                    'tags' => ['pbac', 'policy-based'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Decentralized identity using blockchain provides:',
                'options' => [
                    'Central control',
                    'User-controlled identity without central authority',
                    'Weaker security',
                    'No verification',
                ],
                'correct_options' => ['User-controlled identity without central authority'],
                'justifications' => [
                    'Incorrect. Decentralized means no central control.',
                    'Correct! Blockchain-based identity gives users control over their identity claims and verification.',
                    'Incorrect. Can provide strong cryptographic security.',
                    'Incorrect. Enables cryptographic verification.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Decentralized Identity',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['DID', 'Blockchain Identity'],
                    'tags' => ['decentralized-id', 'blockchain'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Zero Standing Privileges (ZSP) requires:',
                'options' => [
                    'Some permanent admin accounts',
                    'All privileges granted temporarily on-demand',
                    'No access control',
                    'Permanent user privileges',
                ],
                'correct_options' => ['All privileges granted temporarily on-demand'],
                'justifications' => [
                    'Incorrect. ZSP eliminates all standing privileges.',
                    'Correct! ZSP means no permanent elevated privileges - all are granted JIT and revoked.',
                    'Incorrect. ZSP is strict access control.',
                    'Incorrect. Users have no standing privileges.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Zero Standing Privileges',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['ZSP', 'Privilege Management'],
                    'tags' => ['zsp', 'zero-standing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Access Control in Cloud and Hybrid Environments (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud IAM policies should follow:',
                'options' => [
                    'Maximum permissions for flexibility',
                    'Principle of least privilege with explicit denies',
                    'No restrictions',
                    'User-managed permissions',
                ],
                'correct_options' => ['Principle of least privilege with explicit denies'],
                'justifications' => [
                    'Incorrect. Minimum necessary permissions.',
                    'Correct! Cloud IAM should grant minimal required permissions and explicitly deny dangerous actions.',
                    'Incorrect. Restrictions are essential.',
                    'Incorrect. Centrally managed policies.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Cloud IAM',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Cloud IAM', 'Least Privilege'],
                    'tags' => ['cloud-iam', 'least-privilege'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Service accounts in cloud environments should:',
                'options' => [
                    'Use interactive login',
                    'Have minimal scoped permissions with key rotation',
                    'Share credentials',
                    'Have admin access',
                ],
                'correct_options' => ['Have minimal scoped permissions with key rotation'],
                'justifications' => [
                    'Incorrect. Service accounts are non-interactive.',
                    'Correct! Service accounts need minimal permissions for their function with regular key rotation.',
                    'Incorrect. Each service needs unique credentials.',
                    'Incorrect. Only required permissions.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Service Accounts',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Service Accounts', 'Cloud Security'],
                    'tags' => ['service-accounts', 'cloud-iam'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cross-account access in cloud requires:',
                'options' => [
                    'Shared passwords',
                    'Trust relationships with assumed roles',
                    'Open access',
                    'VPN only',
                ],
                'correct_options' => ['Trust relationships with assumed roles'],
                'justifications' => [
                    'Incorrect. Never share passwords.',
                    'Correct! Cross-account access uses trust policies and temporary role assumption.',
                    'Incorrect. Must be controlled access.',
                    'Incorrect. Uses IAM, not network controls.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Cross-Account Access',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Cross-Account', 'AssumeRole'],
                    'tags' => ['cross-account', 'role-assumption'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Hybrid cloud access control challenges include:',
                'options' => [
                    'Too simple to manage',
                    'Inconsistent identity providers and policy languages',
                    'No security needed',
                    'Automatic integration',
                ],
                'correct_options' => ['Inconsistent identity providers and policy languages'],
                'justifications' => [
                    'Incorrect. Hybrid environments are complex.',
                    'Correct! Different platforms use different IAM systems requiring federation and translation.',
                    'Incorrect. Security is critical in hybrid.',
                    'Incorrect. Integration requires significant effort.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Hybrid Cloud IAM',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Hybrid Cloud', 'IAM Challenges'],
                    'tags' => ['hybrid-cloud', 'iam-integration'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud permission boundaries are used to:',
                'options' => [
                    'Grant additional permissions',
                    'Define maximum permissions a user can grant',
                    'Remove all restrictions',
                    'Speed up access',
                ],
                'correct_options' => ['Define maximum permissions a user can grant'],
                'justifications' => [
                    'Incorrect. Boundaries limit, not grant.',
                    'Correct! Permission boundaries set the maximum permissions that can be delegated.',
                    'Incorrect. Boundaries add restrictions.',
                    'Incorrect. About security, not performance.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Permission Boundaries',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Permission Boundaries', 'Delegation Control'],
                    'tags' => ['permission-boundaries', 'delegation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud resource tags for access control enable:',
                'options' => [
                    'Decoration only',
                    'Attribute-based access control policies',
                    'Faster processing',
                    'No security value',
                ],
                'correct_options' => ['Attribute-based access control policies'],
                'justifications' => [
                    'Incorrect. Tags have functional purpose.',
                    'Correct! Tags enable ABAC policies based on resource attributes like environment or project.',
                    'Incorrect. Tags don\'t affect speed.',
                    'Incorrect. Tags enable granular security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Tag-Based Access',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Resource Tags', 'ABAC in Cloud'],
                    'tags' => ['tagging', 'abac-cloud'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Workload identity in cloud native applications:',
                'options' => [
                    'Uses hardcoded credentials',
                    'Provides automatic credential injection and rotation',
                    'Requires manual management',
                    'Has no authentication',
                ],
                'correct_options' => ['Provides automatic credential injection and rotation'],
                'justifications' => [
                    'Incorrect. Workload identity eliminates hardcoding.',
                    'Correct! Workload identity automatically provides and rotates credentials for applications.',
                    'Incorrect. Automation is the key benefit.',
                    'Incorrect. Provides strong authentication.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Workload Identity',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Workload Identity', 'Pod Identity'],
                    'tags' => ['workload-identity', 'cloud-native'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud IAM condition keys allow:',
                'options' => [
                    'Unconditional access',
                    'Context-based policy evaluation',
                    'Faster access',
                    'No restrictions',
                ],
                'correct_options' => ['Context-based policy evaluation'],
                'justifications' => [
                    'Incorrect. Conditions add restrictions.',
                    'Correct! Condition keys enable policies based on IP, time, MFA status, and other context.',
                    'Incorrect. May add evaluation overhead.',
                    'Incorrect. Conditions restrict access.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'IAM Conditions',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['IAM Conditions', 'Contextual Policies'],
                    'tags' => ['iam-conditions', 'context-based'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Temporary security credentials in cloud provide:',
                'options' => [
                    'Permanent access',
                    'Time-limited access with automatic expiration',
                    'Weaker security',
                    'No audit trail',
                ],
                'correct_options' => ['Time-limited access with automatic expiration'],
                'justifications' => [
                    'Incorrect. Temporary by definition.',
                    'Correct! Temporary credentials expire automatically, reducing risk of compromise.',
                    'Incorrect. More secure than permanent credentials.',
                    'Incorrect. Fully auditable.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Temporary Credentials',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['STS', 'Temporary Credentials'],
                    'tags' => ['temporary-creds', 'sts'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'External ID in cloud cross-account access prevents:',
                'options' => [
                    'All access',
                    'Confused deputy attacks',
                    'Legitimate access',
                    'Monitoring',
                ],
                'correct_options' => ['Confused deputy attacks'],
                'justifications' => [
                    'Incorrect. Allows controlled access.',
                    'Correct! External ID ensures the assuming service is acting on behalf of the correct customer.',
                    'Incorrect. Enables secure legitimate access.',
                    'Incorrect. Enhances security monitoring.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'External ID',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['External ID', 'Confused Deputy'],
                    'tags' => ['external-id', 'cross-account-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        foreach ($questions as $questionData) {
            Question::create($questionData);
        }

        $this->command->info('Successfully seeded '.count($questions).' D5L1 Access Control draft questions.');
    }
}
