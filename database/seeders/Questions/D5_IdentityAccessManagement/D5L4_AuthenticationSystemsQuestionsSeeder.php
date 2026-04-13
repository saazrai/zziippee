<?php

namespace Database\Seeders\Questions\D5_IdentityAccessManagement;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D5L4_AuthenticationSystemsQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D5L4 Authentication Systems Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Session Management Basics - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the purpose of session timeout in authentication systems?',
                'options' => [
                    'Improve system speed',
                    'Prevent unauthorized access from idle sessions',
                    'Save disk space',
                    'Reduce network traffic',
                ],
                'correct_options' => ['Prevent unauthorized access from idle sessions'],
                'justifications' => [
                    'Incorrect. Timeouts don\'t affect speed.',
                    'Correct! Session timeouts protect against unauthorized access when users leave sessions unattended.',
                    'Incorrect. Sessions use minimal space.',
                    'Incorrect. Not about network usage.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Session Management', 'Timeout', 'Idle Sessions'],
                    'tags' => ['session-timeout', 'idle-protection'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Screensaver Security - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why do security policies require password-protected screensavers?',
                'options' => [
                    'To save electricity',
                    'To protect unattended workstations',
                    'To display company logos',
                    'To improve performance',
                ],
                'correct_options' => ['To protect unattended workstations'],
                'justifications' => [
                    'Incorrect. Power saving is secondary.',
                    'Correct! Password-protected screensavers prevent unauthorized access to unattended systems.',
                    'Incorrect. Branding isn\'t security.',
                    'Incorrect. No performance benefit.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Screensavers', 'Workstation Security', 'Password Lock'],
                    'tags' => ['screensaver-security', 'workstation-lock'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Architecture - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In a centralized authentication system, where are user credentials stored?',
                'options' => [
                    'On each user workstation',
                    'In a central authentication server',
                    'In the cloud only',
                    'On paper in a safe',
                ],
                'correct_options' => ['In a central authentication server'],
                'justifications' => [
                    'Incorrect. That\'s distributed authentication.',
                    'Correct! Centralized systems store all credentials in a central server or directory.',
                    'Incorrect. Can be on-premises too.',
                    'Incorrect. Not digital authentication.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Centralized Auth', 'Authentication Architecture', 'Credential Storage'],
                    'tags' => ['centralized-auth', 'architecture'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Session Hijacking Prevention - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security measure helps prevent session hijacking?',
                'options' => [
                    'Longer passwords',
                    'Session ID regeneration',
                    'Colorful login pages',
                    'Slower network speeds',
                ],
                'correct_options' => ['Session ID regeneration'],
                'justifications' => [
                    'Incorrect. Passwords don\'t protect active sessions.',
                    'Correct! Regenerating session IDs prevents attackers from using stolen session tokens.',
                    'Incorrect. Aesthetics don\'t affect security.',
                    'Incorrect. Speed doesn\'t prevent hijacking.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Session Hijacking', 'Session ID', 'Regeneration'],
                    'tags' => ['session-hijacking', 'session-security'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Protocols - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which authentication protocol is commonly used for Windows domain authentication?',
                'options' => [
                    'RADIUS',
                    'Kerberos',
                    'SMTP',
                    'FTP',
                ],
                'correct_options' => ['Kerberos'],
                'justifications' => [
                    'Incorrect. RADIUS is for network access.',
                    'Correct! Kerberos is the default authentication protocol for Windows domains.',
                    'Incorrect. SMTP is for email.',
                    'Incorrect. FTP is for file transfer.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Kerberos', 'Windows Authentication', 'Domain Auth'],
                    'tags' => ['kerberos', 'windows-auth'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Session Persistence - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A mobile banking app needs to balance security with usability. How should it handle session persistence?',
                'options' => [
                    'Never save sessions',
                    'Risk-based session duration with device trust',
                    'Permanent sessions for convenience',
                    'Random session lengths',
                ],
                'correct_options' => ['Risk-based session duration with device trust'],
                'justifications' => [
                    'Incorrect. Too inconvenient for users.',
                    'Correct! Trusted devices can have longer sessions while maintaining security.',
                    'Incorrect. Security risk.',
                    'Incorrect. Unpredictable user experience.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Session Persistence', 'Mobile Security', 'Risk-Based Sessions'],
                    'tags' => ['session-persistence', 'mobile-banking'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Re-authentication Requirements - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When should an authentication system require re-authentication?',
                'options' => [
                    'Every mouse click',
                    'Before high-risk transactions',
                    'Never during a session',
                    'Only on Fridays',
                ],
                'correct_options' => ['Before high-risk transactions'],
                'justifications' => [
                    'Incorrect. Too disruptive.',
                    'Correct! Re-authentication for sensitive operations adds security without constant interruption.',
                    'Incorrect. Some operations need fresh authentication.',
                    'Incorrect. Not time-based.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Re-authentication', 'Transaction Security', 'Step-up Auth'],
                    'tags' => ['re-authentication', 'transaction-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Distributed Authentication - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do distributed authentication systems maintain consistency?',
                'options' => [
                    'They don\'t need consistency',
                    'Synchronization and replication protocols',
                    'Manual updates only',
                    'Single point of truth',
                ],
                'correct_options' => ['Synchronization and replication protocols'],
                'justifications' => [
                    'Incorrect. Consistency is critical.',
                    'Correct! Distributed systems use protocols to sync authentication data across nodes.',
                    'Incorrect. Automation required for scale.',
                    'Incorrect. That\'s centralized, not distributed.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Distributed Auth', 'Synchronization', 'Replication'],
                    'tags' => ['distributed-auth', 'synchronization'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Caching - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security risk does authentication caching introduce?',
                'options' => [
                    'Slower logins',
                    'Stale authentication decisions',
                    'Better security',
                    'Reduced functionality',
                ],
                'correct_options' => ['Stale authentication decisions'],
                'justifications' => [
                    'Incorrect. Caching speeds up authentication.',
                    'Correct! Cached credentials may not reflect current access rights or revocations.',
                    'Incorrect. Caching can reduce security.',
                    'Incorrect. Functionality unchanged.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Auth Caching', 'Stale Data', 'Cache Security'],
                    'tags' => ['auth-caching', 'stale-auth'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Session Fixation - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do session fixation attacks work?',
                'options' => [
                    'Breaking encryption',
                    'Attacker sets victim\'s session ID before authentication',
                    'Guessing passwords',
                    'Network sniffing only',
                ],
                'correct_options' => ['Attacker sets victim\'s session ID before authentication'],
                'justifications' => [
                    'Incorrect. Not about encryption.',
                    'Correct! Attackers preset session IDs then wait for victims to authenticate.',
                    'Incorrect. Not password-based.',
                    'Incorrect. More sophisticated than sniffing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Session Fixation', 'Attack Vector', 'Session Security'],
                    'tags' => ['session-fixation', 'attack-prevention'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Flow Analysis - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is it important to implement secure authentication flow sequencing?',
                'options' => [
                    'Faster processing',
                    'Prevent authentication bypass vulnerabilities',
                    'Prettier interfaces',
                    'Simpler code',
                ],
                'correct_options' => ['Prevent authentication bypass vulnerabilities'],
                'justifications' => [
                    'Incorrect. Not about speed.',
                    'Correct! Proper sequencing ensures all security checks occur in correct order.',
                    'Incorrect. Not about aesthetics.',
                    'Incorrect. May be more complex.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Auth Flow', 'Sequence Security', 'Bypass Prevention'],
                    'tags' => ['auth-flow', 'sequence-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Offline Authentication - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can authentication systems securely support offline access?',
                'options' => [
                    'Store passwords locally',
                    'Cached cryptographic tokens with expiration',
                    'Disable authentication offline',
                    'Trust all offline access',
                ],
                'correct_options' => ['Cached cryptographic tokens with expiration'],
                'justifications' => [
                    'Incorrect. Password storage is risky.',
                    'Correct! Time-limited cryptographic tokens allow secure offline authentication.',
                    'Incorrect. May need offline access.',
                    'Incorrect. No authentication is insecure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Offline Auth', 'Token Caching', 'Cryptographic Tokens'],
                    'tags' => ['offline-auth', 'token-caching'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Mutual Authentication - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'When is mutual authentication most critical?',
                'options' => [
                    'Reading public websites',
                    'Machine-to-machine communications',
                    'Watching videos',
                    'Browsing social media',
                ],
                'correct_options' => ['Machine-to-machine communications'],
                'justifications' => [
                    'Incorrect. Public content doesn\'t need it.',
                    'Correct! M2M communications need both parties to verify each other\'s identity.',
                    'Incorrect. One-way authentication sufficient.',
                    'Incorrect. User authentication enough.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Mutual Auth', 'M2M Security', 'Bidirectional Auth'],
                    'tags' => ['mutual-auth', 'm2m-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Bypass Testing - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should authentication systems be tested for bypass vulnerabilities?',
                'options' => [
                    'Only test happy path',
                    'Attempt direct access to protected resources',
                    'Trust developer testing',
                    'No testing needed',
                ],
                'correct_options' => ['Attempt direct access to protected resources'],
                'justifications' => [
                    'Incorrect. Must test failure scenarios.',
                    'Correct! Testing should verify resources cannot be accessed without proper authentication.',
                    'Incorrect. Independent testing needed.',
                    'Incorrect. Testing is critical.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Auth Testing', 'Bypass Testing', 'Security Validation'],
                    'tags' => ['auth-testing', 'bypass-prevention'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Session Management Architecture - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the most secure session management architecture for high-security applications?',
                'options' => [
                    'Client-side session storage only',
                    'Server-side sessions with secure token references',
                    'No sessions - authenticate every request',
                    'Permanent sessions',
                ],
                'correct_options' => ['Server-side sessions with secure token references'],
                'justifications' => [
                    'Incorrect. Client storage can be tampered.',
                    'Correct! Server-side storage with secure tokens prevents client-side manipulation.',
                    'Incorrect. Poor user experience.',
                    'Incorrect. Security risk.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Session Architecture', 'Server-side Sessions', 'Token Security'],
                    'tags' => ['session-architecture', 'server-side-sessions'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // High Availability Auth Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an authentication system for a global e-commerce platform requiring 99.99% uptime. What is the most critical design element?',
                'options' => [
                    'Single powerful server',
                    'Geographically distributed with session replication',
                    'Manual failover procedures',
                    'Scheduled downtime windows',
                ],
                'correct_options' => ['Geographically distributed with session replication'],
                'justifications' => [
                    'Incorrect. Single point of failure.',
                    'Correct! Geographic distribution with replication ensures availability during regional failures.',
                    'Incorrect. Too slow for 99.99% uptime.',
                    'Incorrect. Violates uptime requirement.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['High Availability', 'Geographic Distribution', 'Session Replication'],
                    'tags' => ['high-availability', 'distributed-auth'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Device Fingerprinting - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does device fingerprinting enhance authentication security?',
                'options' => [
                    'Replaces passwords',
                    'Adds device recognition to risk scoring',
                    'Slows down hackers',
                    'Improves network speed',
                ],
                'correct_options' => ['Adds device recognition to risk scoring'],
                'justifications' => [
                    'Incorrect. Supplements, not replaces.',
                    'Correct! Device fingerprinting helps identify suspicious login attempts from new devices.',
                    'Incorrect. Not about speed reduction.',
                    'Incorrect. No performance impact.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Device Fingerprinting', 'Risk Scoring', 'Device Recognition'],
                    'tags' => ['device-fingerprinting', 'risk-scoring'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Session Cookie Security - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which cookie attributes are essential for secure session management?',
                'options' => [
                    'Color and size',
                    'HttpOnly, Secure, and SameSite',
                    'Name only',
                    'Expiration date only',
                ],
                'correct_options' => ['HttpOnly, Secure, and SameSite'],
                'justifications' => [
                    'Incorrect. Not real attributes.',
                    'Correct! These attributes prevent XSS, ensure HTTPS, and prevent CSRF attacks.',
                    'Incorrect. Security attributes needed.',
                    'Incorrect. Multiple attributes required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Cookie Security', 'HttpOnly', 'Secure Flag', 'SameSite'],
                    'tags' => ['cookie-security', 'session-cookies'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication State Machine - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why implement authentication as a formal state machine?',
                'options' => [
                    'Makes code prettier',
                    'Prevents invalid state transitions and security gaps',
                    'Reduces memory usage',
                    'Simplifies user interface',
                ],
                'correct_options' => ['Prevents invalid state transitions and security gaps'],
                'justifications' => [
                    'Incorrect. Not about aesthetics.',
                    'Correct! State machines ensure authentication follows valid paths preventing bypass.',
                    'Incorrect. May use more memory.',
                    'Incorrect. Backend implementation.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['State Machine', 'Auth States', 'Transition Security'],
                    'tags' => ['state-machine', 'auth-states'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Concurrent Session Control - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why might an organization limit concurrent sessions per user?',
                'options' => [
                    'Save bandwidth',
                    'Prevent credential sharing',
                    'Reduce server load',
                    'Improve user experience',
                ],
                'correct_options' => ['Prevent credential sharing'],
                'justifications' => [
                    'Incorrect. Minimal bandwidth impact.',
                    'Correct! Limiting concurrent sessions prevents users from sharing credentials.',
                    'Incorrect. Modern servers handle many sessions.',
                    'Incorrect. May frustrate legitimate users.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Concurrent Sessions', 'Credential Sharing', 'Session Limits'],
                    'tags' => ['concurrent-sessions', 'credential-sharing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Event Logging - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What authentication events must be logged for security compliance?',
                'options' => [
                    'Successful logins only',
                    'All authentication attempts with outcomes',
                    'Failed attempts only',
                    'No logging needed',
                ],
                'correct_options' => ['All authentication attempts with outcomes'],
                'justifications' => [
                    'Incorrect. Failed attempts reveal attacks.',
                    'Correct! Both successful and failed attempts provide complete security picture.',
                    'Incorrect. Success tracking needed too.',
                    'Incorrect. Logging required for compliance.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Auth Logging', 'Compliance', 'Audit Trail'],
                    'tags' => ['auth-logging', 'compliance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Account Lockout Strategy - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What risk does aggressive account lockout policy create?',
                'options' => [
                    'Stronger security',
                    'Denial of service attacks',
                    'Better performance',
                    'Happier users',
                ],
                'correct_options' => ['Denial of service attacks'],
                'justifications' => [
                    'Incorrect. Can be counterproductive.',
                    'Correct! Attackers can intentionally lock out legitimate users.',
                    'Incorrect. No performance benefit.',
                    'Incorrect. Frustrates legitimate users.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Account Lockout', 'DoS Risk', 'Lockout Policy'],
                    'tags' => ['account-lockout', 'dos-risk'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Performance - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should authentication systems balance security with performance?',
                'options' => [
                    'Always prioritize speed',
                    'Adaptive complexity based on risk',
                    'Maximum security always',
                    'No balance needed',
                ],
                'correct_options' => ['Adaptive complexity based on risk'],
                'justifications' => [
                    'Incorrect. Security sometimes more important.',
                    'Correct! Higher risk scenarios warrant more complex authentication despite performance cost.',
                    'Incorrect. May harm usability.',
                    'Incorrect. Balance is critical.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Performance Balance', 'Adaptive Security', 'Risk-Based Performance'],
                    'tags' => ['auth-performance', 'adaptive-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cross-Domain Authentication - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary challenge in cross-domain authentication?',
                'options' => [
                    'Network speed',
                    'Trust establishment between domains',
                    'User training',
                    'Color schemes',
                ],
                'correct_options' => ['Trust establishment between domains'],
                'justifications' => [
                    'Incorrect. Technical issue, not primary.',
                    'Correct! Different security domains must establish mutual trust for authentication.',
                    'Incorrect. Technical, not user issue.',
                    'Incorrect. Not relevant.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Cross-Domain Auth', 'Trust Establishment', 'Domain Security'],
                    'tags' => ['cross-domain', 'trust-establishment'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Microservices Authentication - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design authentication for a microservices architecture with 100+ services. What pattern provides the best security?',
                'options' => [
                    'Each service handles its own authentication',
                    'Service mesh with mutual TLS and centralized identity',
                    'Shared database for all services',
                    'No authentication between services',
                ],
                'correct_options' => ['Service mesh with mutual TLS and centralized identity'],
                'justifications' => [
                    'Incorrect. Creates inconsistency and complexity.',
                    'Correct! Service mesh provides consistent mTLS authentication with central identity management.',
                    'Incorrect. Creates coupling and bottleneck.',
                    'Incorrect. Zero trust requires authentication.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Microservices Auth', 'Service Mesh', 'mTLS'],
                    'tags' => ['microservices', 'service-mesh'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100 total...

            // Authentication Factors Storage - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Where should biometric templates be stored in an authentication system?',
                'options' => [
                    'Plain text files',
                    'Encrypted secure storage',
                    'User\'s social media',
                    'Public directories',
                ],
                'correct_options' => ['Encrypted secure storage'],
                'justifications' => [
                    'Incorrect. Biometrics need protection.',
                    'Correct! Biometric data must be encrypted and securely stored.',
                    'Incorrect. Never on social media.',
                    'Incorrect. Must be protected.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Biometric Storage', 'Encryption', 'Secure Storage'],
                    'tags' => ['biometric-storage', 'encryption'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Password Reset Security - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security risk exists in password reset via email?',
                'options' => [
                    'Email is too fast',
                    'Email account compromise allows password reset',
                    'Emails are colorful',
                    'No risk exists',
                ],
                'correct_options' => ['Email account compromise allows password reset'],
                'justifications' => [
                    'Incorrect. Speed isn\'t the issue.',
                    'Correct! Compromised email allows attacker to reset passwords.',
                    'Incorrect. Aesthetics irrelevant.',
                    'Incorrect. Significant risks exist.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Password Reset', 'Email Security', 'Account Recovery'],
                    'tags' => ['password-reset', 'email-risk'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Remember Me Functionality - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should "Remember Me" functionality be implemented securely?',
                'options' => [
                    'Store password in cookie',
                    'Long-lived token with device binding',
                    'Never implement it',
                    'Permanent authentication',
                ],
                'correct_options' => ['Long-lived token with device binding'],
                'justifications' => [
                    'Incorrect. Never store passwords.',
                    'Correct! Secure tokens bound to device provide convenience with security.',
                    'Incorrect. Users expect this feature.',
                    'Incorrect. Too risky.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Remember Me', 'Persistent Auth', 'Device Binding'],
                    'tags' => ['remember-me', 'persistent-auth'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // CAPTCHA Integration - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When should CAPTCHA be added to authentication systems?',
                'options' => [
                    'Every login attempt',
                    'After multiple failed attempts',
                    'Never use CAPTCHA',
                    'Random times',
                ],
                'correct_options' => ['After multiple failed attempts'],
                'justifications' => [
                    'Incorrect. Frustrates legitimate users.',
                    'Correct! CAPTCHA after failures prevents automated attacks while minimizing user impact.',
                    'Incorrect. Useful against bots.',
                    'Incorrect. Unpredictable UX.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['CAPTCHA', 'Bot Prevention', 'Failed Attempts'],
                    'tags' => ['captcha', 'bot-prevention'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Time-based Security - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why do authentication systems use time synchronization?',
                'options' => [
                    'To display clocks',
                    'For time-based tokens and replay prevention',
                    'To schedule meetings',
                    'To save electricity',
                ],
                'correct_options' => ['For time-based tokens and replay prevention'],
                'justifications' => [
                    'Incorrect. Not about display.',
                    'Correct! Time sync enables TOTP and prevents replay attacks using timestamps.',
                    'Incorrect. Not calendar function.',
                    'Incorrect. No power relationship.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Time Sync', 'TOTP', 'Replay Prevention'],
                    'tags' => ['time-sync', 'totp-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Emergency Access System - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should emergency override authentication be implemented?',
                'options' => [
                    'Bypass all security',
                    'Dual control with audit logging',
                    'Single master password',
                    'No emergency access',
                ],
                'correct_options' => ['Dual control with audit logging'],
                'justifications' => [
                    'Incorrect. Maintains some security.',
                    'Correct! Emergency access needs multiple approvers and complete audit trail.',
                    'Incorrect. Single point of failure.',
                    'Incorrect. Emergencies require access.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Emergency Access', 'Dual Control', 'Break Glass'],
                    'tags' => ['emergency-access', 'dual-control'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Protocol Downgrade - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can authentication systems prevent protocol downgrade attacks?',
                'options' => [
                    'Support all protocols',
                    'Enforce minimum protocol versions',
                    'Use oldest protocols',
                    'Ignore protocol versions',
                ],
                'correct_options' => ['Enforce minimum protocol versions'],
                'justifications' => [
                    'Incorrect. Old protocols have vulnerabilities.',
                    'Correct! Enforcing minimum versions prevents attackers from forcing weak protocols.',
                    'Incorrect. Oldest are least secure.',
                    'Incorrect. Version control is critical.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Protocol Downgrade', 'Version Enforcement', 'Attack Prevention'],
                    'tags' => ['protocol-downgrade', 'version-control'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Distributed Session Management - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the biggest challenge in distributed session management?',
                'options' => [
                    'Session colors',
                    'Consistency across nodes',
                    'Faster processors',
                    'Smaller databases',
                ],
                'correct_options' => ['Consistency across nodes'],
                'justifications' => [
                    'Incorrect. Not relevant.',
                    'Correct! Maintaining session consistency across distributed systems is complex.',
                    'Incorrect. Processing power not the issue.',
                    'Incorrect. Size not primary concern.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Distributed Sessions', 'Consistency', 'CAP Theorem'],
                    'tags' => ['distributed-sessions', 'consistency'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication API Security - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should authentication APIs protect against timing attacks?',
                'options' => [
                    'Variable response times',
                    'Constant-time comparison algorithms',
                    'Faster servers',
                    'No protection needed',
                ],
                'correct_options' => ['Constant-time comparison algorithms'],
                'justifications' => [
                    'Incorrect. Makes timing attacks easier.',
                    'Correct! Constant-time operations prevent attackers from inferring information from timing.',
                    'Incorrect. Speed doesn\'t prevent attacks.',
                    'Incorrect. Timing attacks are real threats.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Timing Attacks', 'Constant Time', 'API Security'],
                    'tags' => ['timing-attacks', 'constant-time'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zero-Knowledge Proof Auth - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an authentication system using zero-knowledge proofs. What is the primary advantage?',
                'options' => [
                    'Faster authentication',
                    'Server never learns the password',
                    'Simpler implementation',
                    'Lower costs',
                ],
                'correct_options' => ['Server never learns the password'],
                'justifications' => [
                    'Incorrect. Often slower.',
                    'Correct! Zero-knowledge proofs allow authentication without revealing secrets.',
                    'Incorrect. More complex.',
                    'Incorrect. Implementation costs higher.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Authentication Systems Implementation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Systems',
                    'references' => ['Zero-Knowledge Proofs', 'ZKP', 'Advanced Auth'],
                    'tags' => ['zkp', 'zero-knowledge'],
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
            $lessonCode = 'authentication-systems'; // D5L4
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

        $this->command->info('✅ Successfully seeded '.count($finalQuestions).' D5L4 Authentication Systems questions');
    }
}
