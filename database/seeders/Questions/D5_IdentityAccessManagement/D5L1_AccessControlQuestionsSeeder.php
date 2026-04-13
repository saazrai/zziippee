<?php

namespace Database\Seeders\Questions\D5_IdentityAccessManagement;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D5L1_AccessControlQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D5L1 Access Control Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Physical Access Control - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What type of physical access control uses human body characteristics for identification?',
                'options' => [
                    'Smart cards',
                    'PIN codes',
                    'Biometric scanners',
                    'Proximity badges',
                ],
                'correct_options' => ['Biometric scanners'],
                'justifications' => [
                    'Incorrect. Smart cards are token-based.',
                    'Incorrect. PINs are knowledge-based.',
                    'Correct! Biometric scanners use physical characteristics like fingerprints or retina.',
                    'Incorrect. Badges are possession-based.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Biometrics', 'Physical Access', 'Authentication'],
                    'tags' => ['biometrics', 'physical-access'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Factors - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which authentication factor category does a password belong to?',
                'options' => [
                    'Something you are',
                    'Something you have',
                    'Something you know',
                    'Something you do',
                ],
                'correct_options' => ['Something you know'],
                'justifications' => [
                    'Incorrect. This refers to biometrics.',
                    'Incorrect. This refers to tokens or cards.',
                    'Correct! Passwords are knowledge-based authentication factors.',
                    'Incorrect. This refers to behavioral biometrics.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Authentication Factors', 'Passwords', 'Knowledge-based'],
                    'tags' => ['authentication-factors', 'passwords'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Mantrap Purpose - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary security purpose of a mantrap?',
                'options' => [
                    'Fire safety',
                    'Prevent tailgating',
                    'Improve traffic flow',
                    'Emergency evacuation',
                ],
                'correct_options' => ['Prevent tailgating'],
                'justifications' => [
                    'Incorrect. Fire safety is not the primary purpose.',
                    'Correct! Mantraps prevent unauthorized individuals from following authorized users.',
                    'Incorrect. Traffic flow is a side benefit.',
                    'Incorrect. Mantraps can hinder evacuation.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Mantrap', 'Tailgating', 'Physical Security'],
                    'tags' => ['mantrap', 'anti-tailgating'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Smart Card Technology - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What advantage do smart cards have over magnetic stripe cards?',
                'options' => [
                    'Lower cost',
                    'Embedded processor for cryptographic operations',
                    'Longer range reading',
                    'No battery required',
                ],
                'correct_options' => ['Embedded processor for cryptographic operations'],
                'justifications' => [
                    'Incorrect. Smart cards cost more.',
                    'Correct! Smart cards contain processors that can perform encryption and authentication.',
                    'Incorrect. Smart cards require close proximity.',
                    'Incorrect. Both types don\'t need batteries.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Smart Cards', 'Cryptographic Operations', 'Token Authentication'],
                    'tags' => ['smart-cards', 'cryptographic-tokens'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Certificate Authentication - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does a digital certificate primarily provide in logical access control?',
                'options' => [
                    'Password storage',
                    'Identity verification through PKI',
                    'Network speed improvement',
                    'Virus protection',
                ],
                'correct_options' => ['Identity verification through PKI'],
                'justifications' => [
                    'Incorrect. Certificates don\'t store passwords.',
                    'Correct! Digital certificates verify identity using Public Key Infrastructure.',
                    'Incorrect. Certificates don\'t affect speed.',
                    'Incorrect. Certificates aren\'t antivirus.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Digital Certificates', 'PKI', 'Identity Verification'],
                    'tags' => ['certificates', 'pki'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Multi-factor Authentication - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A system requires a fingerprint scan and a smart card. What type of authentication is this?',
                'options' => [
                    'Single-factor authentication',
                    'Two-factor authentication',
                    'Three-factor authentication',
                    'Risk-based authentication',
                ],
                'correct_options' => ['Two-factor authentication'],
                'justifications' => [
                    'Incorrect. Multiple factors are used.',
                    'Correct! This uses something you are (fingerprint) and something you have (smart card).',
                    'Incorrect. Only two factor types are used.',
                    'Incorrect. This is deterministic, not risk-based.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Multi-factor Authentication', '2FA', 'Authentication Factors'],
                    'tags' => ['mfa', 'two-factor'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Badge Cloning Prevention - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can organizations prevent badge cloning attacks on proximity card systems?',
                'options' => [
                    'Use longer card numbers',
                    'Implement encrypted smart cards',
                    'Change cards monthly',
                    'Use brighter card colors',
                ],
                'correct_options' => ['Implement encrypted smart cards'],
                'justifications' => [
                    'Incorrect. Number length doesn\'t prevent cloning.',
                    'Correct! Encrypted smart cards use cryptographic protocols resistant to cloning.',
                    'Incorrect. Frequency doesn\'t prevent cloning.',
                    'Incorrect. Color is irrelevant to cloning.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Badge Cloning', 'Smart Card Security', 'Encryption'],
                    'tags' => ['badge-cloning', 'smart-card-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Federated Identity - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'In federated identity management, what role does the Identity Provider (IdP) serve?',
                'options' => [
                    'Hosts all applications',
                    'Authenticates users and provides assertions',
                    'Stores all user data',
                    'Monitors network traffic',
                ],
                'correct_options' => ['Authenticates users and provides assertions'],
                'justifications' => [
                    'Incorrect. Applications can be distributed.',
                    'Correct! IdP authenticates users and provides security assertions to service providers.',
                    'Incorrect. Data can be distributed.',
                    'Incorrect. IdP focuses on identity, not traffic.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Federated Identity', 'IdP', 'SAML'],
                    'tags' => ['federation', 'idp'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Biometric Errors - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which biometric system error rate should be minimized for high-security environments?',
                'options' => [
                    'False Acceptance Rate (FAR)',
                    'False Rejection Rate (FRR)',
                    'Crossover Error Rate (CER)',
                    'Enrollment Failure Rate',
                ],
                'correct_options' => ['False Acceptance Rate (FAR)'],
                'justifications' => [
                    'Correct! FAR represents unauthorized access, critical in high-security environments.',
                    'Incorrect. FRR affects convenience, not security.',
                    'Incorrect. CER is a balance point metric.',
                    'Incorrect. This affects usability, not security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Biometric Errors', 'FAR', 'Security Metrics'],
                    'tags' => ['biometric-errors', 'far'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Token Management - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why should hardware tokens be preferred over SMS for two-factor authentication?',
                'options' => [
                    'Hardware tokens are cheaper',
                    'SMS can be intercepted through SIM swapping',
                    'Hardware tokens work internationally',
                    'SMS requires internet connection',
                ],
                'correct_options' => ['SMS can be intercepted through SIM swapping'],
                'justifications' => [
                    'Incorrect. Hardware tokens cost more.',
                    'Correct! SMS is vulnerable to SIM swapping and interception attacks.',
                    'Incorrect. Both can work internationally.',
                    'Incorrect. SMS uses cellular, not internet.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Hardware Tokens', 'SMS Security', 'SIM Swapping'],
                    'tags' => ['hardware-tokens', 'sim-swapping'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Passphrase Security - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why are passphrases often more secure than complex passwords?',
                'options' => [
                    'They use special characters',
                    'They are shorter',
                    'They have higher entropy through length',
                    'They are randomly generated',
                ],
                'correct_options' => ['They have higher entropy through length'],
                'justifications' => [
                    'Incorrect. Special characters aren\'t required.',
                    'Incorrect. Passphrases are typically longer.',
                    'Correct! Longer passphrases provide more entropy than short complex passwords.',
                    'Incorrect. Passphrases can be memorable phrases.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Passphrases', 'Entropy', 'Password Security'],
                    'tags' => ['passphrases', 'entropy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Physical Security Layers - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'In defense-in-depth for physical security, what is the correct order from outermost to innermost?',
                'options' => [
                    'Building, perimeter, data center, server',
                    'Perimeter, building, data center, server rack',
                    'Server, data center, building, perimeter',
                    'Data center, server, building, perimeter',
                ],
                'correct_options' => ['Perimeter, building, data center, server rack'],
                'justifications' => [
                    'Incorrect. Perimeter comes before building.',
                    'Correct! Security layers progress from perimeter fence to building to data center to rack.',
                    'Incorrect. This is reversed.',
                    'Incorrect. Wrong order.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Defense in Depth', 'Physical Layers', 'Security Zones'],
                    'tags' => ['defense-in-depth', 'physical-layers'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Credential Management - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What risk does credential stuffing attacks exploit?',
                'options' => [
                    'Weak encryption',
                    'Password reuse across sites',
                    'Short passwords',
                    'Lack of firewalls',
                ],
                'correct_options' => ['Password reuse across sites'],
                'justifications' => [
                    'Incorrect. Not about encryption.',
                    'Correct! Credential stuffing uses breached credentials on other sites where users reused passwords.',
                    'Incorrect. Length isn\'t the issue.',
                    'Incorrect. Firewalls don\'t prevent this.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Credential Stuffing', 'Password Reuse', 'Account Takeover'],
                    'tags' => ['credential-stuffing', 'password-reuse'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Biometric Template Security - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should biometric templates be stored to prevent compromise if the database is breached?',
                'options' => [
                    'In plaintext for fast matching',
                    'Using reversible encryption',
                    'As one-way cryptographic hashes',
                    'On users\' devices only',
                ],
                'correct_options' => ['As one-way cryptographic hashes'],
                'justifications' => [
                    'Incorrect. Plaintext is vulnerable.',
                    'Incorrect. Reversible allows recreation.',
                    'Correct! One-way hashes prevent recreation of biometric data while allowing matching.',
                    'Incorrect. Central storage often needed.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Biometric Storage', 'Template Security', 'Cryptographic Hashing'],
                    'tags' => ['biometric-templates', 'secure-storage'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zero Trust Access - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'In a zero trust architecture, how should access decisions be made?',
                'options' => [
                    'Trust internal network connections',
                    'Continuous verification based on context',
                    'One-time authentication at login',
                    'IP address whitelisting',
                ],
                'correct_options' => ['Continuous verification based on context'],
                'justifications' => [
                    'Incorrect. Zero trust means no implicit trust.',
                    'Correct! Zero trust continuously verifies based on user, device, location, and behavior.',
                    'Incorrect. Continuous verification required.',
                    'Incorrect. IPs can be spoofed or compromised.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Zero Trust', 'Continuous Verification', 'Context-based Access'],
                    'tags' => ['zero-trust', 'continuous-verification'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Integrated Access Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an access control system for a high-security facility. Which combination provides the strongest security?',
                'options' => [
                    'Biometrics only at all entry points',
                    'Mantrap with biometrics, smart card, and weight verification',
                    'Multiple badge readers in sequence',
                    'Security guards at all doors',
                ],
                'correct_options' => ['Mantrap with biometrics, smart card, and weight verification'],
                'justifications' => [
                    'Incorrect. Single factor, even biometric.',
                    'Correct! Combines anti-tailgating (mantrap), multi-factor auth, and anomaly detection (weight).',
                    'Incorrect. Same factor repeated.',
                    'Incorrect. Humans can be social engineered.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Integrated Security', 'Multi-layer Access', 'High Security Design'],
                    'tags' => ['integrated-access', 'high-security'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // PIN Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security measure prevents PIN observation at ATMs?',
                'options' => [
                    'Longer PINs',
                    'Privacy shields and randomized keypads',
                    'Frequent PIN changes',
                    'Complex PIN requirements',
                ],
                'correct_options' => ['Privacy shields and randomized keypads'],
                'justifications' => [
                    'Incorrect. Length doesn\'t prevent observation.',
                    'Correct! Physical shields block view and random layouts prevent pattern observation.',
                    'Incorrect. Changes don\'t stop observation.',
                    'Incorrect. Complexity doesn\'t prevent viewing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['PIN Security', 'Shoulder Surfing', 'ATM Security'],
                    'tags' => ['pin-security', 'shoulder-surfing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Certificate Lifecycle - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When should a digital certificate be revoked?',
                'options' => [
                    'At its expiration date',
                    'When the private key is compromised',
                    'After each use',
                    'During routine maintenance',
                ],
                'correct_options' => ['When the private key is compromised'],
                'justifications' => [
                    'Incorrect. Expiration is automatic.',
                    'Correct! Compromised private keys require immediate certificate revocation.',
                    'Incorrect. Certificates are reusable.',
                    'Incorrect. Maintenance doesn\'t require revocation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Certificate Revocation', 'PKI', 'Key Compromise'],
                    'tags' => ['certificate-revocation', 'key-compromise'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Smart Card Protocols - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which protocol enables secure communication between smart cards and readers?',
                'options' => [
                    'HTTP',
                    'Secure Channel Protocol',
                    'FTP',
                    'SMTP',
                ],
                'correct_options' => ['Secure Channel Protocol'],
                'justifications' => [
                    'Incorrect. HTTP is for web.',
                    'Correct! Secure Channel Protocol provides encrypted communication for smart cards.',
                    'Incorrect. FTP is file transfer.',
                    'Incorrect. SMTP is email.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Smart Card Protocols', 'Secure Channel', 'Card Security'],
                    'tags' => ['smart-card-protocols', 'secure-channel'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Behavioral Biometrics - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do behavioral biometrics differ from physiological biometrics?',
                'options' => [
                    'They are more accurate',
                    'They measure actions rather than physical traits',
                    'They require special hardware',
                    'They cannot be spoofed',
                ],
                'correct_options' => ['They measure actions rather than physical traits'],
                'justifications' => [
                    'Incorrect. Often less accurate.',
                    'Correct! Behavioral biometrics analyze patterns like typing rhythm or gait.',
                    'Incorrect. Often use standard hardware.',
                    'Incorrect. Can be mimicked with effort.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Behavioral Biometrics', 'Keystroke Dynamics', 'Gait Analysis'],
                    'tags' => ['behavioral-biometrics', 'typing-patterns'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Access Control Lists - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'In logical access control, what is the primary purpose of an Access Control List (ACL)?',
                'options' => [
                    'User authentication',
                    'Define permissions for resources',
                    'Password storage',
                    'Network routing',
                ],
                'correct_options' => ['Define permissions for resources'],
                'justifications' => [
                    'Incorrect. ACLs assume authenticated users.',
                    'Correct! ACLs specify which users/groups can access resources and how.',
                    'Incorrect. ACLs don\'t store passwords.',
                    'Incorrect. That\'s routing tables.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['ACL', 'Permissions', 'Resource Access'],
                    'tags' => ['acl', 'permissions'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Token Binding - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does token binding prevent token replay attacks?',
                'options' => [
                    'Encrypts the token',
                    'Cryptographically binds token to TLS connection',
                    'Uses shorter token lifetime',
                    'Requires user reauthentication',
                ],
                'correct_options' => ['Cryptographically binds token to TLS connection'],
                'justifications' => [
                    'Incorrect. Encryption alone doesn\'t prevent replay.',
                    'Correct! Token binding ties the token to specific TLS connection, preventing reuse.',
                    'Incorrect. Time windows still allow replay.',
                    'Incorrect. Doesn\'t address token theft.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Token Binding', 'Replay Attacks', 'TLS Security'],
                    'tags' => ['token-binding', 'replay-prevention'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Physical Bypass Techniques - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which physical security control is most resistant to lock bumping attacks?',
                'options' => [
                    'Pin tumbler locks',
                    'Electronic locks with audit trails',
                    'Padlocks',
                    'Warded locks',
                ],
                'correct_options' => ['Electronic locks with audit trails'],
                'justifications' => [
                    'Incorrect. Pin tumbler vulnerable to bumping.',
                    'Correct! Electronic locks aren\'t mechanical and provide audit trails of access attempts.',
                    'Incorrect. Most padlocks use pin tumblers.',
                    'Incorrect. Warded locks are easily bypassed.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Lock Bumping', 'Electronic Locks', 'Physical Bypass'],
                    'tags' => ['lock-bumping', 'electronic-locks'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Adaptive Authentication - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What factors should adaptive authentication systems consider when adjusting security requirements?',
                'options' => [
                    'Only time of day',
                    'User location, device, behavior patterns, and transaction risk',
                    'Password complexity only',
                    'Network speed',
                ],
                'correct_options' => ['User location, device, behavior patterns, and transaction risk'],
                'justifications' => [
                    'Incorrect. Too limited.',
                    'Correct! Adaptive auth analyzes multiple contextual factors to adjust security dynamically.',
                    'Incorrect. That\'s static authentication.',
                    'Incorrect. Performance, not security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Adaptive Authentication', 'Risk-based Auth', 'Contextual Security'],
                    'tags' => ['adaptive-auth', 'risk-based'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Convergence Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a converged physical and logical access control system. What is the most critical integration point?',
                'options' => [
                    'Using same badge design',
                    'Unified identity store with real-time provisioning',
                    'Common vendor for all systems',
                    'Identical login screens',
                ],
                'correct_options' => ['Unified identity store with real-time provisioning'],
                'justifications' => [
                    'Incorrect. Cosmetic similarity.',
                    'Correct! Unified identity ensures consistent access rights across physical and logical systems.',
                    'Incorrect. Interoperability more important.',
                    'Incorrect. UI consistency is minor.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Converged Access', 'Identity Integration', 'PACS'],
                    'tags' => ['converged-access', 'pacs-integration'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100 total...

            // Badge Reader Types - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which badge reader type requires physical contact with the reader?',
                'options' => [
                    'Proximity reader',
                    'Magnetic stripe reader',
                    'Bluetooth reader',
                    'Facial recognition',
                ],
                'correct_options' => ['Magnetic stripe reader'],
                'justifications' => [
                    'Incorrect. Proximity works without contact.',
                    'Correct! Magnetic stripe readers require swiping the card through the reader.',
                    'Incorrect. Bluetooth is wireless.',
                    'Incorrect. Facial recognition is contactless.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Badge Readers', 'Magnetic Stripe', 'Contact Readers'],
                    'tags' => ['badge-readers', 'magnetic-stripe'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Password Policy - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary purpose of password history requirements?',
                'options' => [
                    'Reduce storage needs',
                    'Prevent password reuse',
                    'Simplify authentication',
                    'Speed up login',
                ],
                'correct_options' => ['Prevent password reuse'],
                'justifications' => [
                    'Incorrect. History increases storage.',
                    'Correct! Password history prevents users from reusing recent passwords.',
                    'Incorrect. Adds complexity.',
                    'Incorrect. No impact on speed.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Password Policy', 'Password History', 'Reuse Prevention'],
                    'tags' => ['password-history', 'password-policy'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Turnstile Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Full-height turnstiles provide better security than waist-height turnstiles because they:',
                'options' => [
                    'Are more expensive',
                    'Prevent climbing over',
                    'Process people faster',
                    'Look more intimidating',
                ],
                'correct_options' => ['Prevent climbing over'],
                'justifications' => [
                    'Incorrect. Cost doesn\'t equal security.',
                    'Correct! Full-height turnstiles create a physical barrier preventing bypass by climbing.',
                    'Incorrect. Usually slower processing.',
                    'Incorrect. Deterrence is secondary.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Turnstiles', 'Physical Barriers', 'Access Control'],
                    'tags' => ['turnstiles', 'physical-barriers'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // TOTP Security - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Time-based One-Time Passwords (TOTP) prevent replay attacks through:',
                'options' => [
                    'Strong encryption',
                    'Time-limited validity windows',
                    'User certificates',
                    'Network isolation',
                ],
                'correct_options' => ['Time-limited validity windows'],
                'justifications' => [
                    'Incorrect. Not about encryption strength.',
                    'Correct! TOTP codes expire after short time windows (usually 30 seconds).',
                    'Incorrect. TOTP doesn\'t use certificates.',
                    'Incorrect. Works across networks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['TOTP', 'OTP', 'Time-based Security'],
                    'tags' => ['totp', 'replay-prevention'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Iris Recognition - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is iris recognition considered more reliable than fingerprint scanning?',
                'options' => [
                    'Iris patterns are larger',
                    'Iris patterns don\'t change with age or injury',
                    'Iris scanners are cheaper',
                    'Everyone has irises',
                ],
                'correct_options' => ['Iris patterns don\'t change with age or injury'],
                'justifications' => [
                    'Incorrect. Size isn\'t the factor.',
                    'Correct! Iris patterns remain stable throughout life unlike fingerprints which can be damaged.',
                    'Incorrect. Iris scanners cost more.',
                    'Incorrect. Fingerprints also universal.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Iris Recognition', 'Biometric Stability', 'Fingerprint Comparison'],
                    'tags' => ['iris-recognition', 'biometric-reliability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Session Management - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which session management control prevents session hijacking after user inactivity?',
                'options' => [
                    'Strong passwords',
                    'Session timeout with re-authentication',
                    'Antivirus software',
                    'File encryption',
                ],
                'correct_options' => ['Session timeout with re-authentication'],
                'justifications' => [
                    'Incorrect. Passwords don\'t protect active sessions.',
                    'Correct! Timeouts terminate inactive sessions, requiring fresh authentication.',
                    'Incorrect. Antivirus doesn\'t manage sessions.',
                    'Incorrect. File encryption unrelated.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Session Management', 'Session Timeout', 'Hijacking Prevention'],
                    'tags' => ['session-timeout', 'session-hijacking'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Proximity Card Frequency - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Most proximity cards operate at which frequency for building access?',
                'options' => [
                    '125 kHz or 13.56 MHz',
                    '2.4 GHz',
                    '5 GHz',
                    '900 MHz',
                ],
                'correct_options' => ['125 kHz or 13.56 MHz'],
                'justifications' => [
                    'Correct! Low frequency (125 kHz) and high frequency (13.56 MHz) are standard for proximity cards.',
                    'Incorrect. That\'s Wi-Fi/Bluetooth frequency.',
                    'Incorrect. That\'s Wi-Fi frequency.',
                    'Incorrect. That\'s cellular frequency.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Proximity Cards', 'RFID Frequency', 'Access Cards'],
                    'tags' => ['proximity-cards', 'rfid-frequency'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Certificate Pinning - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does certificate pinning enhance security in mobile applications?',
                'options' => [
                    'Speeds up connections',
                    'Prevents man-in-the-middle attacks using rogue certificates',
                    'Reduces battery usage',
                    'Simplifies development',
                ],
                'correct_options' => ['Prevents man-in-the-middle attacks using rogue certificates'],
                'justifications' => [
                    'Incorrect. May slightly slow initial setup.',
                    'Correct! Pinning validates specific certificates, preventing MITM with valid but rogue certs.',
                    'Incorrect. No battery impact.',
                    'Incorrect. Adds complexity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Certificate Pinning', 'MITM Prevention', 'Mobile Security'],
                    'tags' => ['cert-pinning', 'mitm-prevention'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Duress Codes - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the purpose of a duress code in access control systems?',
                'options' => [
                    'Faster entry',
                    'Silent alarm when forced entry',
                    'Password reset',
                    'Guest access',
                ],
                'correct_options' => ['Silent alarm when forced entry'],
                'justifications' => [
                    'Incorrect. Not about speed.',
                    'Correct! Duress codes grant access while secretly alerting security of coercion.',
                    'Incorrect. Not for password management.',
                    'Incorrect. Not for guests.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Duress Codes', 'Coercion', 'Silent Alarms'],
                    'tags' => ['duress-codes', 'coercion-detection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Voice Recognition Challenges - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What environmental factor most affects voice recognition accuracy?',
                'options' => [
                    'Temperature',
                    'Background noise',
                    'Humidity',
                    'Light levels',
                ],
                'correct_options' => ['Background noise'],
                'justifications' => [
                    'Incorrect. Temperature minimal impact.',
                    'Correct! Background noise interferes with voice pattern recognition and matching.',
                    'Incorrect. Humidity doesn\'t affect audio.',
                    'Incorrect. Voice is audio-based.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Voice Recognition', 'Environmental Factors', 'Biometric Challenges'],
                    'tags' => ['voice-recognition', 'environmental-factors'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Kerberos Tickets - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'In Kerberos authentication, what prevents ticket replay attacks?',
                'options' => [
                    'Ticket encryption only',
                    'Timestamps and ticket lifetime',
                    'User passwords',
                    'Firewall rules',
                ],
                'correct_options' => ['Timestamps and ticket lifetime'],
                'justifications' => [
                    'Incorrect. Encryption doesn\'t prevent replay.',
                    'Correct! Kerberos uses timestamps and limited ticket lifetime to prevent replay attacks.',
                    'Incorrect. Tickets replace password use.',
                    'Incorrect. Network rules don\'t prevent replay.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Kerberos', 'Ticket Lifetime', 'Replay Prevention'],
                    'tags' => ['kerberos', 'ticket-replay'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Piggybacking Prevention - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do optical turnstiles detect and prevent piggybacking?',
                'options' => [
                    'Weight sensors',
                    'Infrared beam arrays',
                    'Facial recognition',
                    'Sound detection',
                ],
                'correct_options' => ['Infrared beam arrays'],
                'justifications' => [
                    'Incorrect. Optical turnstiles don\'t use weight.',
                    'Correct! Multiple infrared beams detect when more than one person attempts passage.',
                    'Incorrect. Not standard in turnstiles.',
                    'Incorrect. Not reliable for detection.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Optical Turnstiles', 'Piggybacking', 'Infrared Detection'],
                    'tags' => ['optical-turnstiles', 'anti-piggybacking'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Passwordless Authentication - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which passwordless authentication method provides the strongest security?',
                'options' => [
                    'SMS magic links',
                    'FIDO2 with biometric verification',
                    'Email OTP',
                    'Security questions',
                ],
                'correct_options' => ['FIDO2 with biometric verification'],
                'justifications' => [
                    'Incorrect. SMS vulnerable to interception.',
                    'Correct! FIDO2 uses public key crypto with local biometric verification, no shared secrets.',
                    'Incorrect. Email can be compromised.',
                    'Incorrect. Not truly passwordless.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['FIDO2', 'Passwordless', 'WebAuthn'],
                    'tags' => ['fido2', 'passwordless'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Multi-modal Biometrics - Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a multi-modal biometric system for maximum security. Which combination is most effective?',
                'options' => [
                    'Two fingerprints from same hand',
                    'Iris scan with facial recognition and voice',
                    'Multiple facial angles',
                    'Left and right hand geometry',
                ],
                'correct_options' => ['Iris scan with facial recognition and voice'],
                'justifications' => [
                    'Incorrect. Same modality, similar vulnerabilities.',
                    'Correct! Combines different biometric types (eye, face, voice) for layered security.',
                    'Incorrect. Still single modality.',
                    'Incorrect. Too similar, both hand-based.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Physical Logical Access Control',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Access Control',
                    'references' => ['Multi-modal Biometrics', 'Layered Security', 'Biometric Fusion'],
                    'tags' => ['multimodal-biometrics', 'biometric-fusion'],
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
            $lessonCode = 'access-control'; // D5L1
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

        $this->command->info('✅ Successfully seeded '.count($finalQuestions).' D5L1 Access Control questions');
    }
}
