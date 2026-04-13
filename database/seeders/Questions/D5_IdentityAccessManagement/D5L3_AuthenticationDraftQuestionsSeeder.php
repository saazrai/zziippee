<?php

namespace Database\Seeders\Questions\D5_IdentityAccessManagement;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D5L3_AuthenticationDraftQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D5L3 Authentication Draft Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Modern Authentication Methods (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'FIDO2 authentication eliminates passwords through:',
                'options' => [
                    'Weaker security',
                    'Public key cryptography with local biometric unlock',
                    'Shared secrets',
                    'No authentication',
                ],
                'correct_options' => ['Public key cryptography with local biometric unlock'],
                'justifications' => [
                    'Incorrect. FIDO2 strengthens security.',
                    'Correct! FIDO2 uses public/private keys with local biometric or PIN verification.',
                    'Incorrect. No shared secrets in FIDO2.',
                    'Incorrect. Strong authentication without passwords.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'FIDO2 Authentication',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['FIDO2', 'WebAuthn'],
                    'tags' => ['fido2', 'passwordless'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'WebAuthn standard enables:',
                'options' => [
                    'Password-based login only',
                    'Browser-based passwordless authentication',
                    'Weaker authentication',
                    'Server-side key storage',
                ],
                'correct_options' => ['Browser-based passwordless authentication'],
                'justifications' => [
                    'Incorrect. WebAuthn replaces passwords.',
                    'Correct! WebAuthn allows browsers to use authenticators for passwordless login.',
                    'Incorrect. Significantly stronger authentication.',
                    'Incorrect. Keys stored on client device.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'WebAuthn',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['WebAuthn', 'W3C Standard'],
                    'tags' => ['webauthn', 'browser-auth'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Behavioral biometrics authenticate based on:',
                'options' => [
                    'Physical appearance',
                    'Keystroke dynamics and mouse movements',
                    'Password strength',
                    'Network location',
                ],
                'correct_options' => ['Keystroke dynamics and mouse movements'],
                'justifications' => [
                    'Incorrect. That\'s physical biometrics.',
                    'Correct! Behavioral biometrics analyze how users type and move mouse for continuous authentication.',
                    'Incorrect. Not password-based.',
                    'Incorrect. Location is contextual, not behavioral.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Behavioral Biometrics',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Behavioral Biometrics', 'Continuous Auth'],
                    'tags' => ['behavioral-biometrics', 'continuous-auth'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Push notification authentication provides security through:',
                'options' => [
                    'SMS codes',
                    'Out-of-band verification with cryptographic binding',
                    'Email links',
                    'No verification',
                ],
                'correct_options' => ['Out-of-band verification with cryptographic binding'],
                'justifications' => [
                    'Incorrect. Push is more secure than SMS.',
                    'Correct! Push notifications use separate channel with device-specific crypto keys.',
                    'Incorrect. Email less secure than push.',
                    'Incorrect. Provides strong verification.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Push Authentication',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Push Auth', 'Out-of-Band'],
                    'tags' => ['push-auth', 'oob-verification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Adaptive MFA adjusts requirements based on:',
                'options' => [
                    'User preference',
                    'Risk signals like location and device trust',
                    'Time of day only',
                    'Nothing - always the same',
                ],
                'correct_options' => ['Risk signals like location and device trust'],
                'justifications' => [
                    'Incorrect. Based on risk, not preference.',
                    'Correct! Adaptive MFA evaluates context to require appropriate authentication strength.',
                    'Incorrect. Multiple risk factors considered.',
                    'Incorrect. Adaptive means changing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Adaptive MFA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Adaptive MFA', 'Risk-Based Auth'],
                    'tags' => ['adaptive-mfa', 'risk-based'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Voice biometrics security depends on:',
                'options' => [
                    'Volume level',
                    'Voiceprint uniqueness and liveness detection',
                    'Language spoken',
                    'Recording quality only',
                ],
                'correct_options' => ['Voiceprint uniqueness and liveness detection'],
                'justifications' => [
                    'Incorrect. Volume irrelevant to identity.',
                    'Correct! Voice biometrics analyze unique voice characteristics and detect recordings.',
                    'Incorrect. Works across languages.',
                    'Incorrect. Security more than quality.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Voice Biometrics',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Voice Biometrics', 'Liveness Detection'],
                    'tags' => ['voice-biometrics', 'anti-spoofing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Certificate-based authentication provides:',
                'options' => [
                    'Password replacement',
                    'Mutual authentication with non-repudiation',
                    'Weaker security',
                    'Anonymous access',
                ],
                'correct_options' => ['Mutual authentication with non-repudiation'],
                'justifications' => [
                    'Incorrect. More than just password replacement.',
                    'Correct! Certificates enable two-way authentication and cryptographic proof of identity.',
                    'Incorrect. Very strong authentication.',
                    'Incorrect. Strong identity binding.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Certificate Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['PKI', 'Certificate-Based Auth'],
                    'tags' => ['certificates', 'pki-auth'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Passkeys differ from passwords by:',
                'options' => [
                    'Being text-based',
                    'Using device-bound cryptographic keys',
                    'Requiring memorization',
                    'Server storage',
                ],
                'correct_options' => ['Using device-bound cryptographic keys'],
                'justifications' => [
                    'Incorrect. Passkeys are cryptographic.',
                    'Correct! Passkeys are FIDO credentials stored securely on user devices.',
                    'Incorrect. No memorization needed.',
                    'Incorrect. Only public key on server.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Passkeys',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Passkeys', 'FIDO Alliance'],
                    'tags' => ['passkeys', 'passwordless'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Magic links for authentication:',
                'options' => [
                    'Use permanent URLs',
                    'Provide time-limited, single-use access tokens',
                    'Replace all authentication',
                    'Work offline',
                ],
                'correct_options' => ['Provide time-limited, single-use access tokens'],
                'justifications' => [
                    'Incorrect. Links expire for security.',
                    'Correct! Magic links email temporary URLs that grant one-time access.',
                    'Incorrect. One of several auth methods.',
                    'Incorrect. Require email delivery.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Magic Links',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Magic Links', 'Email Auth'],
                    'tags' => ['magic-links', 'passwordless'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Hardware security keys prevent phishing by:',
                'options' => [
                    'User education',
                    'Origin binding and cryptographic challenge-response',
                    'Complex passwords',
                    'SMS codes',
                ],
                'correct_options' => ['Origin binding and cryptographic challenge-response'],
                'justifications' => [
                    'Incorrect. Technical control, not training.',
                    'Correct! Hardware keys verify site origin and use crypto protocols immune to phishing.',
                    'Incorrect. Passwords still phishable.',
                    'Incorrect. SMS can be phished.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Hardware Keys',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Security Keys', 'Anti-Phishing'],
                    'tags' => ['hardware-keys', 'phishing-resistant'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Protocols and Standards (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'OAuth 2.0 provides:',
                'options' => [
                    'Authentication protocol',
                    'Delegated authorization framework',
                    'Encryption standard',
                    'Password management',
                ],
                'correct_options' => ['Delegated authorization framework'],
                'justifications' => [
                    'Incorrect. OAuth is for authorization.',
                    'Correct! OAuth 2.0 enables third-party access delegation without sharing credentials.',
                    'Incorrect. Not an encryption standard.',
                    'Incorrect. Doesn\'t manage passwords.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'OAuth 2.0',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['OAuth 2.0', 'Authorization Framework'],
                    'tags' => ['oauth2', 'authorization'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'OpenID Connect (OIDC) adds to OAuth 2.0:',
                'options' => [
                    'Encryption',
                    'Identity layer with ID tokens',
                    'Faster performance',
                    'Password storage',
                ],
                'correct_options' => ['Identity layer with ID tokens'],
                'justifications' => [
                    'Incorrect. Not about encryption.',
                    'Correct! OIDC adds authentication and identity information on top of OAuth 2.0.',
                    'Incorrect. Not about performance.',
                    'Incorrect. Uses external identity providers.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'OpenID Connect',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['OIDC', 'Identity Layer'],
                    'tags' => ['oidc', 'authentication'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'SAML assertions contain:',
                'options' => [
                    'Passwords',
                    'Authenticated user attributes and statements',
                    'Encryption keys',
                    'Network addresses only',
                ],
                'correct_options' => ['Authenticated user attributes and statements'],
                'justifications' => [
                    'Incorrect. SAML doesn\'t transmit passwords.',
                    'Correct! SAML assertions contain identity claims and authentication statements.',
                    'Incorrect. Contains identity data, not keys.',
                    'Incorrect. Much richer identity data.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'SAML',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['SAML', 'Assertions'],
                    'tags' => ['saml', 'assertions'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Kerberos authentication prevents replay attacks through:',
                'options' => [
                    'Strong passwords',
                    'Time-stamped tickets with limited lifetime',
                    'User training',
                    'Network isolation',
                ],
                'correct_options' => ['Time-stamped tickets with limited lifetime'],
                'justifications' => [
                    'Incorrect. Passwords don\'t prevent replay.',
                    'Correct! Kerberos tickets include timestamps and expire quickly to prevent replay.',
                    'Incorrect. Technical control needed.',
                    'Incorrect. Works across networks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Kerberos',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Kerberos', 'Replay Prevention'],
                    'tags' => ['kerberos', 'replay-attacks'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'RADIUS protocol is commonly used for:',
                'options' => [
                    'Web authentication only',
                    'Network access authentication and accounting',
                    'File encryption',
                    'Password storage',
                ],
                'correct_options' => ['Network access authentication and accounting'],
                'justifications' => [
                    'Incorrect. Broader than web.',
                    'Correct! RADIUS provides AAA services for network access like VPN and Wi-Fi.',
                    'Incorrect. Authentication protocol.',
                    'Incorrect. Doesn\'t store passwords.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'RADIUS',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['RADIUS', 'AAA Protocol'],
                    'tags' => ['radius', 'aaa'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'LDAP authentication vulnerability includes:',
                'options' => [
                    'Too secure',
                    'Clear text transmission without LDAPS',
                    'No directory support',
                    'Automatic encryption',
                ],
                'correct_options' => ['Clear text transmission without LDAPS'],
                'justifications' => [
                    'Incorrect. Has security concerns.',
                    'Correct! Basic LDAP transmits credentials in clear text; LDAPS adds TLS encryption.',
                    'Incorrect. LDAP is directory protocol.',
                    'Incorrect. Requires LDAPS for encryption.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'LDAP Security',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['LDAP', 'LDAPS'],
                    'tags' => ['ldap', 'directory-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'TACACS+ advantage over RADIUS is:',
                'options' => [
                    'Faster processing',
                    'Separates authentication, authorization, and accounting',
                    'Uses UDP',
                    'No encryption',
                ],
                'correct_options' => ['Separates authentication, authorization, and accounting'],
                'justifications' => [
                    'Incorrect. Not about speed.',
                    'Correct! TACACS+ allows granular control by separating AAA functions.',
                    'Incorrect. TACACS+ uses TCP.',
                    'Incorrect. TACACS+ encrypts entire payload.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'TACACS+',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['TACACS+', 'AAA Separation'],
                    'tags' => ['tacacs+', 'aaa'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'EAP (Extensible Authentication Protocol) enables:',
                'options' => [
                    'Single authentication method',
                    'Multiple authentication methods over wireless/PPP',
                    'Password storage',
                    'Network routing',
                ],
                'correct_options' => ['Multiple authentication methods over wireless/PPP'],
                'justifications' => [
                    'Incorrect. EAP is extensible framework.',
                    'Correct! EAP provides framework for various auth methods in network access.',
                    'Incorrect. Framework, not storage.',
                    'Incorrect. Authentication, not routing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'EAP',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['EAP', 'Extensible Framework'],
                    'tags' => ['eap', 'wireless-auth'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => '802.1X port-based authentication:',
                'options' => [
                    'Allows all traffic',
                    'Requires authentication before network access',
                    'Only works on wireless',
                    'Uses passwords only',
                ],
                'correct_options' => ['Requires authentication before network access'],
                'justifications' => [
                    'Incorrect. Blocks until authenticated.',
                    'Correct! 802.1X blocks network access until successful authentication.',
                    'Incorrect. Works on wired and wireless.',
                    'Incorrect. Supports various auth methods.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => '802.1X',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['802.1X', 'Port Security'],
                    'tags' => ['802.1x', 'port-auth'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'PAP (Password Authentication Protocol) weakness is:',
                'options' => [
                    'Too complex',
                    'Transmits passwords in cleartext',
                    'Requires certificates',
                    'Too secure',
                ],
                'correct_options' => ['Transmits passwords in cleartext'],
                'justifications' => [
                    'Incorrect. PAP is very simple.',
                    'Correct! PAP sends passwords unencrypted, making it highly insecure.',
                    'Incorrect. Simple password protocol.',
                    'Incorrect. Least secure option.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'PAP',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['PAP', 'Legacy Protocols'],
                    'tags' => ['pap', 'insecure-protocols'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Security and Best Practices (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Account lockout policies should balance:',
                'options' => [
                    'Maximum lockouts',
                    'Security and availability/DoS prevention',
                    'User convenience only',
                    'No lockouts',
                ],
                'correct_options' => ['Security and availability/DoS prevention'],
                'justifications' => [
                    'Incorrect. Can cause DoS.',
                    'Correct! Lockouts must prevent attacks while avoiding self-inflicted DoS.',
                    'Incorrect. Security is critical.',
                    'Incorrect. Some lockout needed.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Account Lockout',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Lockout Policy', 'DoS Prevention'],
                    'tags' => ['account-lockout', 'dos-prevention'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Credential stuffing attacks exploit:',
                'options' => [
                    'Strong passwords',
                    'Password reuse across sites',
                    'MFA',
                    'Certificate authentication',
                ],
                'correct_options' => ['Password reuse across sites'],
                'justifications' => [
                    'Incorrect. Target of attack, not exploit.',
                    'Correct! Credential stuffing uses breached passwords to access other sites where users reused them.',
                    'Incorrect. MFA prevents stuffing.',
                    'Incorrect. Certificates immune to stuffing.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Credential Stuffing',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Credential Stuffing', 'Password Reuse'],
                    'tags' => ['credential-stuffing', 'password-reuse'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Session fixation attacks are prevented by:',
                'options' => [
                    'Keeping same session ID',
                    'Regenerating session ID after authentication',
                    'Longer sessions',
                    'No sessions',
                ],
                'correct_options' => ['Regenerating session ID after authentication'],
                'justifications' => [
                    'Incorrect. Enables fixation.',
                    'Correct! New session IDs after login prevent attacker-controlled sessions.',
                    'Incorrect. Duration irrelevant.',
                    'Incorrect. Sessions needed for state.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Session Security',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Session Fixation', 'Session Management'],
                    'tags' => ['session-fixation', 'session-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Authentication rate limiting prevents:',
                'options' => [
                    'Legitimate logins',
                    'Brute force and credential stuffing attacks',
                    'Strong authentication',
                    'Account creation',
                ],
                'correct_options' => ['Brute force and credential stuffing attacks'],
                'justifications' => [
                    'Incorrect. Allows legitimate at reasonable rate.',
                    'Correct! Rate limiting slows automated attacks making them impractical.',
                    'Incorrect. Complements authentication.',
                    'Incorrect. Can apply to any action.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Rate Limiting',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Rate Limiting', 'Brute Force Protection'],
                    'tags' => ['rate-limiting', 'brute-force'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Passwordless recovery methods should:',
                'options' => [
                    'Use security questions',
                    'Employ multi-factor verification',
                    'Email passwords',
                    'Disable the account',
                ],
                'correct_options' => ['Employ multi-factor verification'],
                'justifications' => [
                    'Incorrect. Security questions are weak.',
                    'Correct! Recovery should use multiple factors like email + SMS + knowledge.',
                    'Incorrect. Never email passwords.',
                    'Incorrect. Recovery should restore access.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Account Recovery',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Account Recovery', 'Secure Recovery'],
                    'tags' => ['recovery', 'account-recovery'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Authentication logging should capture:',
                'options' => [
                    'Passwords',
                    'Success/failure with context but not credentials',
                    'Nothing for privacy',
                    'User personal data',
                ],
                'correct_options' => ['Success/failure with context but not credentials'],
                'justifications' => [
                    'Incorrect. Never log passwords.',
                    'Correct! Log outcomes, timestamps, and context without sensitive credentials.',
                    'Incorrect. Logging essential for security.',
                    'Incorrect. Minimize personal data.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Authentication Logging',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Security Logging', 'Audit Trails'],
                    'tags' => ['logging', 'audit'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Step-up authentication triggers when:',
                'options' => [
                    'Every login',
                    'Accessing sensitive resources or high-risk actions',
                    'User requests it',
                    'Never',
                ],
                'correct_options' => ['Accessing sensitive resources or high-risk actions'],
                'justifications' => [
                    'Incorrect. Only when risk increases.',
                    'Correct! Step-up auth requires additional verification for sensitive operations.',
                    'Incorrect. Risk-triggered, not user choice.',
                    'Incorrect. Important security control.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Step-up Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Step-up Authentication', 'Progressive Auth'],
                    'tags' => ['step-up-auth', 'progressive'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Device fingerprinting for authentication uses:',
                'options' => [
                    'User photos',
                    'Browser characteristics and hardware attributes',
                    'Passwords only',
                    'Network speed',
                ],
                'correct_options' => ['Browser characteristics and hardware attributes'],
                'justifications' => [
                    'Incorrect. Not visual identification.',
                    'Correct! Device fingerprinting combines browser, OS, hardware details for identification.',
                    'Incorrect. Device-based, not password.',
                    'Incorrect. Not performance metric.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Device Fingerprinting',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Device Fingerprinting', 'Risk Signals'],
                    'tags' => ['fingerprinting', 'device-id'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Authentication bypass vulnerabilities often result from:',
                'options' => [
                    'Strong authentication',
                    'Logic flaws and missing validation',
                    'Good coding',
                    'Proper testing',
                ],
                'correct_options' => ['Logic flaws and missing validation'],
                'justifications' => [
                    'Incorrect. Result from weak implementation.',
                    'Correct! Bypass occurs when logic flaws allow skipping authentication checks.',
                    'Incorrect. Poor coding causes bypasses.',
                    'Incorrect. Insufficient testing misses flaws.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Auth Bypass',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Authentication Bypass', 'Logic Flaws'],
                    'tags' => ['auth-bypass', 'vulnerabilities'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mutual authentication ensures:',
                'options' => [
                    'One-way verification',
                    'Both parties verify each other\'s identity',
                    'Faster authentication',
                    'No authentication needed',
                ],
                'correct_options' => ['Both parties verify each other\'s identity'],
                'justifications' => [
                    'Incorrect. Mutual means bidirectional.',
                    'Correct! Mutual auth prevents server impersonation by verifying both client and server.',
                    'Incorrect. May be slower but more secure.',
                    'Incorrect. Requires double authentication.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Mutual Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authentication Strategy',
                    'references' => ['Mutual Authentication', 'Two-Way Auth'],
                    'tags' => ['mutual-auth', 'bidirectional'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        foreach ($questions as $questionData) {
            Question::create($questionData);
        }

        $this->command->info('Successfully seeded '.count($questions).' D5L3 Authentication draft questions.');
    }
}
