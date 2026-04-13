<?php

namespace Database\Seeders\Questions\D5_IdentityAccessManagement;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D5L3_AuthenticationStrategyQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D5L3 Authentication Strategy Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // AAA Model - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does AAA stand for in security?',
                'options' => [
                    'Access, Audit, Alert',
                    'Authentication, Authorization, Accounting',
                    'Allow, Approve, Analyze',
                    'Application, Architecture, Assessment',
                ],
                'correct_options' => ['Authentication, Authorization, Accounting'],
                'justifications' => [
                    'Incorrect. Not the standard AAA model.',
                    'Correct! AAA represents Authentication, Authorization, and Accounting.',
                    'Incorrect. Not the security model.',
                    'Incorrect. Not related to AAA.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['AAA Model', 'Security Framework', 'Access Control'],
                    'tags' => ['aaa', 'security-model'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Factors - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which authentication factor is "something you are"?',
                'options' => [
                    'Password',
                    'Smart card',
                    'Fingerprint',
                    'PIN code',
                ],
                'correct_options' => ['Fingerprint'],
                'justifications' => [
                    'Incorrect. Password is something you know.',
                    'Incorrect. Smart card is something you have.',
                    'Correct! Biometrics like fingerprints are something you are.',
                    'Incorrect. PIN is something you know.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Authentication Factors', 'Biometrics', 'Something You Are'],
                    'tags' => ['auth-factors', 'biometrics'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Multi-factor Benefits - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is multi-factor authentication more secure than single-factor?',
                'options' => [
                    'It\'s faster to use',
                    'Compromise requires multiple factor types',
                    'It\'s cheaper to implement',
                    'Users prefer it',
                ],
                'correct_options' => ['Compromise requires multiple factor types'],
                'justifications' => [
                    'Incorrect. MFA often slower.',
                    'Correct! Attackers must compromise multiple different factor types.',
                    'Incorrect. MFA costs more.',
                    'Incorrect. Users often find it less convenient.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Multi-factor Authentication', 'MFA Benefits', 'Security Layers'],
                    'tags' => ['mfa', 'security-benefits'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Device Authentication - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does device authentication enhance security?',
                'options' => [
                    'Replaces user authentication',
                    'Adds device identity to access decisions',
                    'Speeds up login process',
                    'Reduces password requirements',
                ],
                'correct_options' => ['Adds device identity to access decisions'],
                'justifications' => [
                    'Incorrect. Complements, not replaces.',
                    'Correct! Device authentication ensures access from trusted/managed devices.',
                    'Incorrect. May slow authentication.',
                    'Incorrect. Password policies remain.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Device Authentication', 'Machine Identity', 'Trust Factors'],
                    'tags' => ['device-auth', 'machine-identity'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Accounting Purpose - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary purpose of accounting in AAA?',
                'options' => [
                    'Financial tracking',
                    'Resource usage and audit trails',
                    'Password management',
                    'Network speed monitoring',
                ],
                'correct_options' => ['Resource usage and audit trails'],
                'justifications' => [
                    'Incorrect. Not financial accounting.',
                    'Correct! Accounting tracks who did what, when, and from where.',
                    'Incorrect. That\'s authentication.',
                    'Incorrect. Performance, not accounting.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Accounting', 'Audit Trails', 'Resource Tracking'],
                    'tags' => ['accounting', 'audit-trails'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Directory Services - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization wants centralized authentication for 10,000 users. Which solution is most appropriate?',
                'options' => [
                    'Local accounts on each system',
                    'LDAP or Active Directory',
                    'Spreadsheet with passwords',
                    'Paper-based system',
                ],
                'correct_options' => ['LDAP or Active Directory'],
                'justifications' => [
                    'Incorrect. Doesn\'t scale well.',
                    'Correct! Directory services like LDAP/AD provide scalable centralized authentication.',
                    'Incorrect. Insecure and unmanageable.',
                    'Incorrect. Impractical for this scale.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Identity Strategy Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Directory Services', 'LDAP', 'Active Directory'],
                    'tags' => ['directory-services', 'centralized-auth'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Privileged Account Management - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should organizations manage service account passwords?',
                'options' => [
                    'Never change them',
                    'Use PAM solution with rotation',
                    'Share among administrators',
                    'Store in text files',
                ],
                'correct_options' => ['Use PAM solution with rotation'],
                'justifications' => [
                    'Incorrect. Creates vulnerability.',
                    'Correct! PAM solutions automate password rotation and secure storage.',
                    'Incorrect. Violates accountability.',
                    'Incorrect. Highly insecure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Identity Strategy Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['PAM', 'Service Accounts', 'Password Rotation'],
                    'tags' => ['pam', 'service-accounts'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Third-party Integration - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company needs to authenticate partner users without creating internal accounts. What approach should they use?',
                'options' => [
                    'Create accounts for all partners',
                    'Federation with partner IdP',
                    'Shared generic accounts',
                    'No authentication required',
                ],
                'correct_options' => ['Federation with partner IdP'],
                'justifications' => [
                    'Incorrect. Creates management overhead.',
                    'Correct! Federation allows partner authentication without local accounts.',
                    'Incorrect. Violates accountability.',
                    'Incorrect. Security risk.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Identity Strategy Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Federation', 'Partner Access', 'IdP Integration'],
                    'tags' => ['federation', 'partner-auth'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Behavioral Authentication - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which authentication factor represents "something you do"?',
                'options' => [
                    'Password complexity',
                    'Typing rhythm patterns',
                    'Security token',
                    'Retina scan',
                ],
                'correct_options' => ['Typing rhythm patterns'],
                'justifications' => [
                    'Incorrect. That\'s something you know.',
                    'Correct! Behavioral biometrics like typing patterns are something you do.',
                    'Incorrect. That\'s something you have.',
                    'Incorrect. That\'s something you are.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Behavioral Biometrics', 'Typing Patterns', 'Authentication Factors'],
                    'tags' => ['behavioral-auth', 'typing-patterns'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Strength - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is SMS-based 2FA considered weaker than app-based authenticators?',
                'options' => [
                    'SMS is slower',
                    'SIM swapping and interception risks',
                    'Apps are free',
                    'SMS costs money',
                ],
                'correct_options' => ['SIM swapping and interception risks'],
                'justifications' => [
                    'Incorrect. Speed isn\'t the security issue.',
                    'Correct! SMS can be intercepted or redirected through SIM swapping attacks.',
                    'Incorrect. Cost isn\'t the security factor.',
                    'Incorrect. Cost doesn\'t affect security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['SMS 2FA', 'SIM Swapping', 'Authentication Security'],
                    'tags' => ['sms-2fa', 'sim-swapping'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Identity Lifecycle Integration - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do identity management systems integrate with HR systems?',
                'options' => [
                    'They don\'t integrate',
                    'Automated provisioning based on HR events',
                    'Manual data entry only',
                    'HR manages all passwords',
                ],
                'correct_options' => ['Automated provisioning based on HR events'],
                'justifications' => [
                    'Incorrect. Integration is common.',
                    'Correct! IDM systems automate account lifecycle based on HR status changes.',
                    'Incorrect. Automation is key benefit.',
                    'Incorrect. IT manages authentication.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Identity Strategy Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['HR Integration', 'Automated Provisioning', 'Identity Lifecycle'],
                    'tags' => ['hr-integration', 'automated-provisioning'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Context - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What factors should influence authentication strength requirements?',
                'options' => [
                    'User preference only',
                    'Resource sensitivity and access context',
                    'Time of day only',
                    'Network speed',
                ],
                'correct_options' => ['Resource sensitivity and access context'],
                'justifications' => [
                    'Incorrect. Security over preference.',
                    'Correct! Higher value resources and risky contexts require stronger authentication.',
                    'Incorrect. Time is one factor among many.',
                    'Incorrect. Performance doesn\'t determine security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Adaptive Authentication', 'Risk-Based Auth', 'Context Factors'],
                    'tags' => ['adaptive-auth', 'risk-based'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Credential Management Strategy - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What risk does password manager adoption help mitigate?',
                'options' => [
                    'Slow typing',
                    'Password reuse and weak passwords',
                    'High bandwidth usage',
                    'Expensive licenses',
                ],
                'correct_options' => ['Password reuse and weak passwords'],
                'justifications' => [
                    'Incorrect. Not about typing speed.',
                    'Correct! Password managers enable unique, strong passwords for each service.',
                    'Incorrect. Minimal bandwidth impact.',
                    'Incorrect. Many free options exist.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Identity Strategy Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Password Managers', 'Password Reuse', 'Credential Security'],
                    'tags' => ['password-managers', 'credential-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Protocol Selection - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should organizations choose between SAML, OAuth, and OpenID Connect?',
                'options' => [
                    'Always use the newest',
                    'Evaluate use case: enterprise SSO vs API access vs identity',
                    'Pick randomly',
                    'Use all three always',
                ],
                'correct_options' => ['Evaluate use case: enterprise SSO vs API access vs identity'],
                'justifications' => [
                    'Incorrect. Newer isn\'t always better.',
                    'Correct! SAML for enterprise SSO, OAuth for authorization, OIDC for authentication.',
                    'Incorrect. Each has specific strengths.',
                    'Incorrect. Adds unnecessary complexity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Identity Strategy Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['SAML', 'OAuth', 'OpenID Connect', 'Protocol Selection'],
                    'tags' => ['protocol-selection', 'sso-protocols'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zero Trust Authentication - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'In zero trust architecture, when should authentication occur?',
                'options' => [
                    'Once at network perimeter',
                    'Continuously for every resource access',
                    'Daily at login',
                    'Never - trust all internal',
                ],
                'correct_options' => ['Continuously for every resource access'],
                'justifications' => [
                    'Incorrect. No perimeter in zero trust.',
                    'Correct! Zero trust requires continuous verification for each resource access.',
                    'Incorrect. Too infrequent for zero trust.',
                    'Incorrect. Opposite of zero trust.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Zero Trust', 'Continuous Authentication', 'Never Trust'],
                    'tags' => ['zero-trust', 'continuous-auth'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Integrated IAM Architecture - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an authentication strategy for a company with cloud, on-premise, and partner access needs. What is the key architectural component?',
                'options' => [
                    'Separate systems for each',
                    'Identity broker with protocol translation',
                    'Password synchronization only',
                    'No integration needed',
                ],
                'correct_options' => ['Identity broker with protocol translation'],
                'justifications' => [
                    'Incorrect. Creates silos and poor UX.',
                    'Correct! Identity broker provides unified authentication across different protocols and systems.',
                    'Incorrect. Doesn\'t address all needs.',
                    'Incorrect. Integration essential for security and UX.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Identity Strategy Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Identity Broker', 'Protocol Translation', 'Hybrid Architecture'],
                    'tags' => ['identity-broker', 'hybrid-auth'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Machine-to-Machine Auth - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should API authentication differ from user authentication?',
                'options' => [
                    'No difference needed',
                    'API keys or OAuth client credentials',
                    'Username and password',
                    'No authentication for APIs',
                ],
                'correct_options' => ['API keys or OAuth client credentials'],
                'justifications' => [
                    'Incorrect. Different requirements exist.',
                    'Correct! APIs need non-interactive authentication like API keys or OAuth client credentials.',
                    'Incorrect. Not suitable for automated systems.',
                    'Incorrect. APIs need authentication.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['API Authentication', 'OAuth', 'Client Credentials'],
                    'tags' => ['api-auth', 'machine-auth'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Bypass Prevention - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What common coding error enables authentication bypass?',
                'options' => [
                    'Strong passwords',
                    'Improper session validation',
                    'Using HTTPS',
                    'Long timeouts',
                ],
                'correct_options' => ['Improper session validation'],
                'justifications' => [
                    'Incorrect. Strong passwords help security.',
                    'Correct! Poor session validation can allow attackers to bypass authentication.',
                    'Incorrect. HTTPS improves security.',
                    'Incorrect. Timeout length is separate issue.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Auth Bypass', 'Session Security', 'Validation Errors'],
                    'tags' => ['auth-bypass', 'session-validation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IdP High Availability - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the most critical consideration for Identity Provider availability?',
                'options' => [
                    'Colorful login page',
                    'Geographic redundancy and failover',
                    'Complex passwords only',
                    'Single data center',
                ],
                'correct_options' => ['Geographic redundancy and failover'],
                'justifications' => [
                    'Incorrect. Aesthetics don\'t affect availability.',
                    'Correct! IdP failure blocks all authentication, requiring geo-redundancy.',
                    'Incorrect. Password policy doesn\'t ensure availability.',
                    'Incorrect. Single point of failure.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Identity Strategy Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['IdP Availability', 'Geographic Redundancy', 'Failover'],
                    'tags' => ['idp-availability', 'redundancy'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Audit Trail Requirements - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What information must authentication audit logs contain?',
                'options' => [
                    'Passwords used',
                    'Who, what, when, where, and result',
                    'User\'s favorite color',
                    'Network speed only',
                ],
                'correct_options' => ['Who, what, when, where, and result'],
                'justifications' => [
                    'Incorrect. Never log passwords.',
                    'Correct! Audit logs need user identity, action, timestamp, location, and success/failure.',
                    'Incorrect. Not relevant to security.',
                    'Incorrect. Insufficient for audit.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Audit Logs', 'Accounting', 'Log Requirements'],
                    'tags' => ['audit-logs', 'accounting'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Passwordless Strategy - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When implementing passwordless authentication, what is the primary security consideration?',
                'options' => [
                    'Users might forget devices',
                    'Account recovery without passwords',
                    'Faster login times',
                    'Reduced help desk calls',
                ],
                'correct_options' => ['Account recovery without passwords'],
                'justifications' => [
                    'Incorrect. Convenience issue, not primary security.',
                    'Correct! Must securely handle account recovery when passwords aren\'t fallback option.',
                    'Incorrect. Performance benefit, not security.',
                    'Incorrect. Operational benefit, not security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Passwordless', 'Account Recovery', 'FIDO2'],
                    'tags' => ['passwordless', 'account-recovery'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Biometric Strategy - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why should biometrics be combined with other factors rather than used alone?',
                'options' => [
                    'Biometrics are perfect',
                    'Cannot be changed if compromised',
                    'Too expensive alone',
                    'Users dislike them',
                ],
                'correct_options' => ['Cannot be changed if compromised'],
                'justifications' => [
                    'Incorrect. Biometrics have limitations.',
                    'Correct! Unlike passwords, biometrics cannot be changed if stolen or compromised.',
                    'Incorrect. Cost isn\'t primary concern.',
                    'Incorrect. Acceptance is growing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Biometric Limitations', 'Multi-factor', 'Compromise Recovery'],
                    'tags' => ['biometric-limits', 'mfa-strategy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Biometric CER - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'In biometric authentication systems, what does the Crossover Error Rate (CER) represent?',
                'options' => [
                    'The rate at which biometric sensors fail',
                    'The point where False Accept Rate equals False Reject Rate',
                    'The speed of biometric processing',
                    'The cost of implementing biometrics',
                ],
                'correct_options' => ['The point where False Accept Rate equals False Reject Rate'],
                'justifications' => [
                    'Incorrect. CER is not about hardware failure rates.',
                    'Correct! CER is the point where FAR (False Accept Rate) and FRR (False Reject Rate) are equal, indicating optimal balance.',
                    'Incorrect. CER measures accuracy, not processing speed.',
                    'Incorrect. CER is a performance metric, not a cost metric.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Biometric Authentication', 'CER', 'FAR/FRR', 'Biometric Accuracy'],
                    'tags' => ['biometrics', 'cer', 'far-frr'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Biometric CER Perfect System - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the theoretical value of the Crossover Error Rate (CER) in a perfectly accurate biometric authentication system?',
                'options' => [
                    '0%',
                    '50%',
                    '100%',
                    'It cannot be determined',
                ],
                'correct_options' => ['0%'],
                'justifications' => [
                    'Correct! In a perfectly accurate system, both FAR and FRR would be 0%, making CER (where FAR=FRR) also 0%.',
                    'Incorrect. 50% CER would indicate a very poor biometric system with high error rates.',
                    'Incorrect. 100% CER is impossible as it would mean FAR and FRR both equal 100%.',
                    'Incorrect. CER can be determined mathematically; in a perfect system it would be 0%.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Biometric Accuracy', 'CER Theory', 'Perfect Authentication Systems'],
                    'tags' => ['biometrics', 'cer-theory', 'perfect-system', 'far-frr'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                    'key_concept' => 'CER is where FAR equals FRR. In an ideal system with FAR=0% and FRR=0%, CER would be 0%',
                ]),
                'status' => 'draft',
            ],

            // Federation Trust - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the most critical security consideration when establishing federation trust?',
                'options' => [
                    'Logo compatibility',
                    'Identity assertion validation and encryption',
                    'Similar business hours',
                    'Same authentication methods',
                ],
                'correct_options' => ['Identity assertion validation and encryption'],
                'justifications' => [
                    'Incorrect. Cosmetic concern only.',
                    'Correct! Must validate assertions are genuine and encrypted to prevent tampering.',
                    'Incorrect. Technical systems work 24/7.',
                    'Incorrect. Federation bridges different methods.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Identity Strategy Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Federation Trust', 'Assertion Security', 'SAML Security'],
                    'tags' => ['federation-trust', 'assertion-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Adaptive MFA Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an adaptive MFA system for a global bank. Which factors should trigger increased authentication requirements?',
                'options' => [
                    'Every transaction regardless',
                    'Transaction value, location anomaly, device trust, and behavior patterns',
                    'Time of day only',
                    'Customer preference',
                ],
                'correct_options' => ['Transaction value, location anomaly, device trust, and behavior patterns'],
                'justifications' => [
                    'Incorrect. Poor user experience.',
                    'Correct! Risk-based authentication adapts to multiple contextual risk factors.',
                    'Incorrect. Too limited for banking.',
                    'Incorrect. Security over preference.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Adaptive MFA', 'Risk Scoring', 'Banking Security'],
                    'tags' => ['adaptive-mfa', 'risk-based-auth'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100 total...

            // Location Factor - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Location-based authentication is an example of which factor category?',
                'options' => [
                    'Something you know',
                    'Something you have',
                    'Something you are',
                    'Somewhere you are',
                ],
                'correct_options' => ['Somewhere you are'],
                'justifications' => [
                    'Incorrect. Location isn\'t knowledge.',
                    'Incorrect. Location isn\'t possession.',
                    'Incorrect. Location isn\'t biometric.',
                    'Correct! Location represents "somewhere you are" as a contextual factor.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Location Factor', 'Contextual Authentication', 'Somewhere You Are'],
                    'tags' => ['location-auth', 'contextual-factors'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // RADIUS Purpose - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is RADIUS primarily used for in authentication?',
                'options' => [
                    'Web authentication only',
                    'Network access authentication',
                    'File encryption',
                    'Password storage',
                ],
                'correct_options' => ['Network access authentication'],
                'justifications' => [
                    'Incorrect. Broader than just web.',
                    'Correct! RADIUS provides centralized network access authentication.',
                    'Incorrect. Not for encryption.',
                    'Incorrect. Not a password store.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['RADIUS', 'Network Authentication', 'AAA Protocol'],
                    'tags' => ['radius', 'network-auth'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Step-up Authentication - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When should step-up authentication be required?',
                'options' => [
                    'Every login',
                    'When accessing higher-risk resources',
                    'Never',
                    'Only on Mondays',
                ],
                'correct_options' => ['When accessing higher-risk resources'],
                'justifications' => [
                    'Incorrect. Unnecessary for all access.',
                    'Correct! Step-up auth adds security for sensitive operations after initial login.',
                    'Incorrect. Sometimes necessary.',
                    'Incorrect. Not time-based.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Step-up Authentication', 'Progressive Auth', 'Risk-Based'],
                    'tags' => ['step-up-auth', 'progressive-auth'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Fatigue - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can organizations balance security with authentication fatigue?',
                'options' => [
                    'Remove all authentication',
                    'Risk-based adaptive authentication',
                    'Authenticate once yearly',
                    'Use only passwords',
                ],
                'correct_options' => ['Risk-based adaptive authentication'],
                'justifications' => [
                    'Incorrect. Eliminates security.',
                    'Correct! Adaptive auth reduces prompts for low-risk activities while securing high-risk.',
                    'Incorrect. Too infrequent.',
                    'Incorrect. Weak security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Identity Strategy Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Auth Fatigue', 'User Experience', 'Adaptive Auth'],
                    'tags' => ['auth-fatigue', 'ux-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Certificate-based Auth - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What advantage does certificate-based authentication provide over passwords?',
                'options' => [
                    'Easier to remember',
                    'Cryptographic non-repudiation',
                    'Cheaper to implement',
                    'Users prefer it',
                ],
                'correct_options' => ['Cryptographic non-repudiation'],
                'justifications' => [
                    'Incorrect. Certificates aren\'t memorized.',
                    'Correct! Certificates provide cryptographic proof of identity and non-repudiation.',
                    'Incorrect. PKI is expensive.',
                    'Incorrect. Often less convenient.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Certificate Auth', 'PKI', 'Non-repudiation'],
                    'tags' => ['certificate-auth', 'non-repudiation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Chaining - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'In authentication chaining, how should the system handle partial failures?',
                'options' => [
                    'Allow access anyway',
                    'Fail closed - deny access',
                    'Try again indefinitely',
                    'Skip failed methods',
                ],
                'correct_options' => ['Fail closed - deny access'],
                'justifications' => [
                    'Incorrect. Security risk.',
                    'Correct! Authentication chains should fail closed - any failure denies access.',
                    'Incorrect. Enables brute force.',
                    'Incorrect. Weakens security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Auth Chaining', 'Fail Closed', 'Chain Security'],
                    'tags' => ['auth-chaining', 'fail-closed'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Social Authentication - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary risk of using social media authentication for enterprise applications?',
                'options' => [
                    'Too many colors',
                    'Loss of control over authentication',
                    'Faster logins',
                    'Better passwords',
                ],
                'correct_options' => ['Loss of control over authentication'],
                'justifications' => [
                    'Incorrect. Aesthetic issue only.',
                    'Correct! Social auth delegates control to external providers outside enterprise control.',
                    'Incorrect. Speed is benefit, not risk.',
                    'Incorrect. Bypasses enterprise passwords.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Identity Strategy Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Social Auth', 'Third-party Risk', 'Enterprise Control'],
                    'tags' => ['social-auth', 'third-party-risk'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Token Lifetime - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What determines appropriate authentication token lifetime?',
                'options' => [
                    'Always 24 hours',
                    'Risk level and user activity patterns',
                    'User preference',
                    'Never expire',
                ],
                'correct_options' => ['Risk level and user activity patterns'],
                'justifications' => [
                    'Incorrect. One size doesn\'t fit all.',
                    'Correct! Token lifetime should balance security risk with user experience.',
                    'Incorrect. Security over convenience.',
                    'Incorrect. Creates permanent vulnerability.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Token Lifetime', 'Session Management', 'Risk Balance'],
                    'tags' => ['token-lifetime', 'session-management'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Continuous Authentication - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does continuous authentication differ from traditional session-based authentication?',
                'options' => [
                    'No initial login required',
                    'Constantly evaluates user behavior and context',
                    'Only works offline',
                    'Requires more passwords',
                ],
                'correct_options' => ['Constantly evaluates user behavior and context'],
                'justifications' => [
                    'Incorrect. Initial authentication still needed.',
                    'Correct! Continuous auth monitors behavior throughout session for anomalies.',
                    'Incorrect. Requires active monitoring.',
                    'Incorrect. Often passwordless.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'AAA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Continuous Auth', 'Behavioral Analysis', 'Zero Trust'],
                    'tags' => ['continuous-auth', 'behavioral-analysis'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Decentralized Identity - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a decentralized identity system for a consortium of companies. What is the most critical technical requirement?',
                'options' => [
                    'Central password database',
                    'Distributed ledger with cryptographic proofs',
                    'Shared admin account',
                    'Email-based authentication',
                ],
                'correct_options' => ['Distributed ledger with cryptographic proofs'],
                'justifications' => [
                    'Incorrect. Centralized defeats purpose.',
                    'Correct! Decentralized identity requires distributed trust with cryptographic verification.',
                    'Incorrect. Violates security principles.',
                    'Incorrect. Too centralized and weak.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Identity Strategy Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Decentralized Identity', 'DID', 'Blockchain Identity'],
                    'tags' => ['decentralized-id', 'did'],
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
            $lessonCode = 'authentication-strategy'; // D5L3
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

        $this->command->info('✅ Successfully seeded '.count($finalQuestions).' D5L3 Authentication Strategy questions');
    }
}
