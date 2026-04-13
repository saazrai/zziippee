<?php

namespace Database\Seeders\Questions\D8_SoftwareDevelopmentSecurity;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D8L3_SecurityAssuranceQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D8L3 Security Assurance Questions (Mobile & AI/ML Security)...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Mobile Platform Security Fundamentals (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary security difference between iOS and Android app distribution?',
                'options' => [
                    'No difference exists',
                    'iOS requires app store review, Android allows sideloading',
                    'Android is more secure',
                    'iOS has no security',
                ],
                'correct_options' => ['iOS requires app store review, Android allows sideloading'],
                'justifications' => [
                    'Incorrect. Significant differences exist.',
                    'Correct! iOS enforces app store review while Android permits sideloading, affecting security models.',
                    'Incorrect. Different models, not absolute security.',
                    'Incorrect. iOS has strong security.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Mobile Platform Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['iOS Security', 'Android Security', 'App Distribution'],
                    'tags' => ['ios', 'android', 'app-distribution'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mobile app data protection at rest requires:',
                'options' => [
                    'Plain text storage',
                    'Hardware-backed encryption with secure key storage',
                    'Obfuscation only',
                    'No protection needed',
                ],
                'correct_options' => ['Hardware-backed encryption with secure key storage'],
                'justifications' => [
                    'Incorrect. Never store sensitive data in plain text.',
                    'Correct! Mobile apps should use hardware-backed encryption (iOS Keychain, Android Keystore).',
                    'Incorrect. Obfuscation is not encryption.',
                    'Incorrect. Data protection essential.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Mobile Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['Data Encryption', 'Keychain', 'Keystore'],
                    'tags' => ['encryption', 'keychain', 'keystore'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Certificate pinning in mobile apps prevents:',
                'options' => [
                    'App crashes',
                    'Man-in-the-middle attacks on TLS connections',
                    'Slow network speeds',
                    'Large app size',
                ],
                'correct_options' => ['Man-in-the-middle attacks on TLS connections'],
                'justifications' => [
                    'Incorrect. Not related to stability.',
                    'Correct! Certificate pinning prevents MITM attacks by validating specific certificates.',
                    'Incorrect. Security, not performance.',
                    'Incorrect. Minimal size impact.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Certificate Pinning',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['Certificate Pinning', 'MITM Prevention', 'TLS Security'],
                    'tags' => ['certificate-pinning', 'mitm', 'tls'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mobile app binary protection techniques include:',
                'options' => [
                    'Source code comments',
                    'Code obfuscation and anti-tampering measures',
                    'Larger icons',
                    'Faster loading',
                ],
                'correct_options' => ['Code obfuscation and anti-tampering measures'],
                'justifications' => [
                    'Incorrect. Comments removed in compilation.',
                    'Correct! Binary protection uses obfuscation and anti-tampering to resist reverse engineering.',
                    'Incorrect. Visual elements irrelevant.',
                    'Incorrect. May slow loading.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Binary Protection',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['Binary Protection', 'Obfuscation', 'Anti-tampering'],
                    'tags' => ['binary-protection', 'obfuscation', 'anti-tampering'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Jailbreak/root detection in mobile apps:',
                'options' => [
                    'Is foolproof security',
                    'Provides defense-in-depth but can be bypassed',
                    'Prevents all attacks',
                    'Is not needed',
                ],
                'correct_options' => ['Provides defense-in-depth but can be bypassed'],
                'justifications' => [
                    'Incorrect. Can be circumvented.',
                    'Correct! Jailbreak/root detection adds security layers but skilled attackers can bypass it.',
                    'Incorrect. Limited protection.',
                    'Incorrect. Useful security layer.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Jailbreak Detection',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['Jailbreak Detection', 'Root Detection', 'Defense in Depth'],
                    'tags' => ['jailbreak', 'root-detection', 'defense-in-depth'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Mobile Authentication and Authorization (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Mobile biometric authentication should:',
                'options' => [
                    'Store biometric data in app',
                    'Use platform APIs without storing biometric data',
                    'Share biometrics between apps',
                    'Disable fallback options',
                ],
                'correct_options' => ['Use platform APIs without storing biometric data'],
                'justifications' => [
                    'Incorrect. Never store biometric data.',
                    'Correct! Apps should use platform biometric APIs without accessing or storing raw biometric data.',
                    'Incorrect. Biometrics are isolated per app.',
                    'Incorrect. Fallbacks needed for accessibility.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Biometric Authentication',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['Biometrics', 'Platform APIs', 'Authentication'],
                    'tags' => ['biometrics', 'authentication', 'platform-apis'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'OAuth 2.0 in mobile apps should use:',
                'options' => [
                    'Implicit flow',
                    'Authorization code flow with PKCE',
                    'Password grant',
                    'Client credentials',
                ],
                'correct_options' => ['Authorization code flow with PKCE'],
                'justifications' => [
                    'Incorrect. Implicit flow deprecated for mobile.',
                    'Correct! Mobile apps should use authorization code flow with PKCE for OAuth 2.0.',
                    'Incorrect. Password grant is insecure.',
                    'Incorrect. For backend services only.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Mobile OAuth',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['OAuth 2.0', 'PKCE', 'Mobile Authentication'],
                    'tags' => ['oauth', 'pkce', 'mobile-auth'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mobile app session management requires:',
                'options' => [
                    'Permanent sessions',
                    'Secure token storage with timeout and renewal',
                    'Cookies only',
                    'No session control',
                ],
                'correct_options' => ['Secure token storage with timeout and renewal'],
                'justifications' => [
                    'Incorrect. Sessions should expire.',
                    'Correct! Mobile sessions need secure token storage with appropriate timeouts and renewal mechanisms.',
                    'Incorrect. Tokens preferred over cookies.',
                    'Incorrect. Session management critical.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Session Management',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['Session Management', 'Token Storage', 'Mobile Security'],
                    'tags' => ['sessions', 'tokens', 'timeout'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Multi-factor authentication in mobile apps:',
                'options' => [
                    'Is too complex for users',
                    'Should leverage device capabilities like biometrics',
                    'Requires hardware tokens',
                    'Is not necessary',
                ],
                'correct_options' => ['Should leverage device capabilities like biometrics'],
                'justifications' => [
                    'Incorrect. Can be user-friendly.',
                    'Correct! Mobile MFA should utilize built-in capabilities like biometrics for seamless security.',
                    'Incorrect. Software-based options available.',
                    'Incorrect. MFA significantly improves security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Mobile MFA',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['MFA', 'Mobile Capabilities', 'Biometrics'],
                    'tags' => ['mfa', 'multi-factor', 'biometrics'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'App Transport Security (ATS) on iOS enforces:',
                'options' => [
                    'Faster networking',
                    'HTTPS connections with modern TLS',
                    'App store approval',
                    'Smaller app size',
                ],
                'correct_options' => ['HTTPS connections with modern TLS'],
                'justifications' => [
                    'Incorrect. About security, not speed.',
                    'Correct! ATS enforces HTTPS with modern TLS versions and strong ciphers.',
                    'Incorrect. Technical requirement, not policy.',
                    'Incorrect. No size impact.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'iOS ATS',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['App Transport Security', 'iOS', 'HTTPS'],
                    'tags' => ['ats', 'ios', 'https'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Mobile API and Backend Security (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Mobile API security requires:',
                'options' => [
                    'Open endpoints',
                    'API keys, rate limiting, and certificate pinning',
                    'GET requests only',
                    'No authentication',
                ],
                'correct_options' => ['API keys, rate limiting, and certificate pinning'],
                'justifications' => [
                    'Incorrect. APIs need protection.',
                    'Correct! Mobile APIs need authentication, rate limiting, and certificate pinning for security.',
                    'Incorrect. Various HTTP methods needed.',
                    'Incorrect. Authentication essential.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Mobile API Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['API Security', 'Rate Limiting', 'Mobile Backend'],
                    'tags' => ['api-security', 'rate-limiting', 'backend'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mobile backend for frontend (BFF) pattern provides:',
                'options' => [
                    'Direct database access',
                    'Tailored API aggregation for mobile clients',
                    'Slower performance',
                    'Less security',
                ],
                'correct_options' => ['Tailored API aggregation for mobile clients'],
                'justifications' => [
                    'Incorrect. BFF abstracts backend services.',
                    'Correct! BFF pattern provides mobile-optimized API aggregation and security boundaries.',
                    'Incorrect. Can improve performance.',
                    'Incorrect. Adds security layer.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'BFF Pattern',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['BFF Pattern', 'API Aggregation', 'Mobile Architecture'],
                    'tags' => ['bff', 'backend-for-frontend', 'architecture'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Push notification security considerations include:',
                'options' => [
                    'Send all data in notifications',
                    'Use notification IDs with secure data fetch',
                    'No encryption needed',
                    'Store secrets in notifications',
                ],
                'correct_options' => ['Use notification IDs with secure data fetch'],
                'justifications' => [
                    'Incorrect. Notifications can be intercepted.',
                    'Correct! Send notification IDs only, fetch sensitive data securely when app opens.',
                    'Incorrect. Consider notification privacy.',
                    'Incorrect. Never include secrets.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Push Notification Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['Push Notifications', 'Data Privacy', 'Secure Fetch'],
                    'tags' => ['push-notifications', 'privacy', 'secure-fetch'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mobile app caching strategy should:',
                'options' => [
                    'Cache everything forever',
                    'Implement secure cache with encryption and expiration',
                    'Never cache data',
                    'Use public storage',
                ],
                'correct_options' => ['Implement secure cache with encryption and expiration'],
                'justifications' => [
                    'Incorrect. Stale and risky data.',
                    'Correct! Mobile caching should encrypt sensitive data and implement expiration policies.',
                    'Incorrect. Caching improves performance.',
                    'Incorrect. Use app-private storage.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Mobile Caching',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['Caching Strategy', 'Encryption', 'Data Expiration'],
                    'tags' => ['caching', 'encryption', 'expiration'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'GraphQL security in mobile apps requires:',
                'options' => [
                    'Unlimited query depth',
                    'Query complexity analysis and rate limiting',
                    'No authentication',
                    'All data exposure',
                ],
                'correct_options' => ['Query complexity analysis and rate limiting'],
                'justifications' => [
                    'Incorrect. Can cause DoS.',
                    'Correct! Mobile GraphQL APIs need query complexity limits and rate limiting for security.',
                    'Incorrect. Authentication essential.',
                    'Incorrect. Minimize data exposure.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Mobile GraphQL',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['GraphQL', 'Query Complexity', 'Mobile API'],
                    'tags' => ['graphql', 'query-complexity', 'api-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Advanced Mobile Security Topics (20 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Runtime Application Self-Protection (RASP) for mobile:',
                'options' => [
                    'Replaces all security',
                    'Detects and prevents attacks during app execution',
                    'Slows apps significantly',
                    'Is not effective',
                ],
                'correct_options' => ['Detects and prevents attacks during app execution'],
                'justifications' => [
                    'Incorrect. Complements other security.',
                    'Correct! Mobile RASP detects and prevents runtime attacks like tampering and debugging.',
                    'Incorrect. Minimal performance impact.',
                    'Incorrect. Effective defense layer.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Mobile RASP',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['RASP', 'Runtime Protection', 'Attack Prevention'],
                    'tags' => ['rasp', 'runtime-protection', 'mobile-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mobile app threat modeling should consider:',
                'options' => [
                    'Server threats only',
                    'Device, network, and backend attack vectors',
                    'UI design only',
                    'Performance only',
                ],
                'correct_options' => ['Device, network, and backend attack vectors'],
                'justifications' => [
                    'Incorrect. Mobile has unique threats.',
                    'Correct! Mobile threat modeling must consider device, network, and backend attack vectors.',
                    'Incorrect. Security beyond UI.',
                    'Incorrect. Security focus needed.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Mobile Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['Threat Modeling', 'Attack Vectors', 'Mobile Security'],
                    'tags' => ['threat-modeling', 'attack-vectors', 'mobile'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mobile app security testing automation includes:',
                'options' => [
                    'Manual testing only',
                    'SAST, DAST, and mobile-specific security tests',
                    'Performance testing only',
                    'UI testing only',
                ],
                'correct_options' => ['SAST, DAST, and mobile-specific security tests'],
                'justifications' => [
                    'Incorrect. Automation essential.',
                    'Correct! Mobile security testing combines SAST, DAST, and platform-specific security tests.',
                    'Incorrect. Security focus needed.',
                    'Incorrect. Beyond UI testing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Mobile Security Testing',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['Security Testing', 'Mobile SAST/DAST', 'Test Automation'],
                    'tags' => ['security-testing', 'sast', 'dast'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mobile Device Management (MDM) integration provides:',
                'options' => [
                    'Complete app security',
                    'Enterprise policy enforcement and app containerization',
                    'Faster app performance',
                    'Unlimited access',
                ],
                'correct_options' => ['Enterprise policy enforcement and app containerization'],
                'justifications' => [
                    'Incorrect. One layer of security.',
                    'Correct! MDM enables enterprise policy enforcement and secure app containerization.',
                    'Incorrect. May impact performance.',
                    'Incorrect. Restricts access.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'MDM Integration',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['MDM', 'Enterprise Security', 'App Containerization'],
                    'tags' => ['mdm', 'enterprise', 'containerization'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy-preserving analytics in mobile apps uses:',
                'options' => [
                    'Collect all user data',
                    'Differential privacy and on-device processing',
                    'No analytics',
                    'Server-side tracking only',
                ],
                'correct_options' => ['Differential privacy and on-device processing'],
                'justifications' => [
                    'Incorrect. Privacy violation.',
                    'Correct! Privacy-preserving analytics uses differential privacy and on-device processing.',
                    'Incorrect. Analytics provide insights.',
                    'Incorrect. Exposes user data.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Privacy Analytics',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['Differential Privacy', 'On-device Analytics', 'Privacy'],
                    'tags' => ['privacy', 'analytics', 'differential-privacy'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'WebView security in mobile apps requires:',
                'options' => [
                    'Enable all features',
                    'Disable JavaScript interface and validate URLs',
                    'No restrictions',
                    'Full web access',
                ],
                'correct_options' => ['Disable JavaScript interface and validate URLs'],
                'justifications' => [
                    'Incorrect. Limit attack surface.',
                    'Correct! WebView security requires disabling dangerous features and validating loaded content.',
                    'Incorrect. Restrictions needed.',
                    'Incorrect. Limit access scope.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'WebView Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['WebView', 'JavaScript Interface', 'URL Validation'],
                    'tags' => ['webview', 'javascript', 'url-validation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mobile app supply chain security requires:',
                'options' => [
                    'Trust all libraries',
                    'Dependency scanning and integrity verification',
                    'No third-party code',
                    'Manual review only',
                ],
                'correct_options' => ['Dependency scanning and integrity verification'],
                'justifications' => [
                    'Incorrect. Verify dependencies.',
                    'Correct! Mobile supply chain security needs automated dependency scanning and integrity checks.',
                    'Incorrect. Third-party code common.',
                    'Incorrect. Automation needed.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Supply Chain Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['Supply Chain', 'Dependency Scanning', 'Mobile Security'],
                    'tags' => ['supply-chain', 'dependencies', 'scanning'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Zero Trust architecture for mobile apps implements:',
                'options' => [
                    'Trust after login',
                    'Continuous verification of device, user, and app state',
                    'VPN only',
                    'No security',
                ],
                'correct_options' => ['Continuous verification of device, user, and app state'],
                'justifications' => [
                    'Incorrect. Zero trust means never trust.',
                    'Correct! Mobile zero trust continuously verifies device health, user identity, and app integrity.',
                    'Incorrect. Beyond network security.',
                    'Incorrect. Maximum security.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Mobile Zero Trust',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['Zero Trust', 'Continuous Verification', 'Mobile Architecture'],
                    'tags' => ['zero-trust', 'continuous-verification', 'architecture'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mobile app incident response requires:',
                'options' => [
                    'Server logs only',
                    'Remote app disable and forensic data collection',
                    'Ignore mobile incidents',
                    'Annual review',
                ],
                'correct_options' => ['Remote app disable and forensic data collection'],
                'justifications' => [
                    'Incorrect. Mobile-specific data needed.',
                    'Correct! Mobile IR includes remote app disable capabilities and mobile forensic data collection.',
                    'Incorrect. Mobile incidents critical.',
                    'Incorrect. Real-time response needed.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Mobile Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['Incident Response', 'Remote Disable', 'Mobile Forensics'],
                    'tags' => ['incident-response', 'forensics', 'remote-control'],
                    'estimated_time' => 135,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Designing secure mobile architecture for financial apps prioritizes:',
                'options' => [
                    'User convenience only',
                    'Multi-layered security with hardware-backed cryptography',
                    'Simple password only',
                    'No special requirements',
                ],
                'correct_options' => ['Multi-layered security with hardware-backed cryptography'],
                'justifications' => [
                    'Incorrect. Security is paramount.',
                    'Correct! Financial apps require multiple security layers including hardware-backed crypto.',
                    'Incorrect. Insufficient for financial.',
                    'Incorrect. Strict requirements exist.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Financial App Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Mobile App Security',
                    'references' => ['Financial Security', 'Hardware Crypto', 'Mobile Architecture'],
                    'tags' => ['financial', 'hardware-crypto', 'architecture'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Insert questions with topic associations
        foreach ($questions as $questionData) {
            $topicCode = $questionData['topic_code'];
            unset($questionData['topic_code']);

            $question = Question::create($questionData);

            // Associate with topic
            $topic = DB::table('topics')->where('code', $topicCode)->first();
            if ($topic) {
                DB::table('question_topic')->insert([
                    'question_id' => $question->id,
                    'topic_id' => $topic->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Add AI/ML Security questions (previously in D8L4)
        $aimlQuestions = [
            // AI/ML Security Fundamentals
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary security concern with training data in ML systems?',
                'options' => [
                    'Data is too small',
                    'Data poisoning and privacy leakage',
                    'Data is too structured',
                    'Data processing is slow',
                ],
                'correct_options' => ['Data poisoning and privacy leakage'],
                'justifications' => [
                    'Incorrect. Size varies by use case.',
                    'Correct! Training data can be poisoned to manipulate models and may leak private information.',
                    'Incorrect. Structure type varies.',
                    'Incorrect. Security, not performance issue.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'ML Data Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Security Assurance',
                    'references' => ['Data Poisoning', 'Privacy Leakage', 'ML Security'],
                    'tags' => ['data-poisoning', 'privacy', 'ml-security'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Adversarial examples in ML are:',
                'options' => [
                    'Training data samples',
                    'Specially crafted inputs to fool ML models',
                    'Model parameters',
                    'Performance metrics',
                ],
                'correct_options' => ['Specially crafted inputs to fool ML models'],
                'justifications' => [
                    'Incorrect. Not regular training data.',
                    'Correct! Adversarial examples are crafted inputs designed to cause misclassification.',
                    'Incorrect. They are inputs, not parameters.',
                    'Incorrect. They are attack vectors.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Adversarial ML',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Security Assurance',
                    'references' => ['Adversarial Examples', 'ML Attacks', 'Model Security'],
                    'tags' => ['adversarial-ml', 'attacks', 'misclassification'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Insert AI/ML questions
        foreach ($aimlQuestions as $questionData) {
            $topicCode = $questionData['topic_code'];
            unset($questionData['topic_code']);

            $question = Question::create($questionData);

            // Associate with topic
            $topic = DB::table('topics')->where('code', $topicCode)->first();
            if ($topic) {
                DB::table('question_topic')->insert([
                    'question_id' => $question->id,
                    'topic_id' => $topic->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $totalQuestions = count($questions) + count($aimlQuestions);
        $this->command->info('✓ Seeded '.$totalQuestions.' questions for D8L3 Security Assurance (including Mobile & AI/ML)');
    }
}
