<?php

namespace Database\Seeders\Questions\D5_IdentityAccessManagement;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D5L6_FederationSSOQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D5L6 Federation & SSO Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // SSO Basics - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does SSO stand for in identity management?',
                'options' => [
                    'Secure System Operation',
                    'Single Sign-On',
                    'Simple Security Option',
                    'System Security Officer',
                ],
                'correct_options' => ['Single Sign-On'],
                'justifications' => [
                    'Incorrect. Not the standard meaning.',
                    'Correct! SSO means Single Sign-On, allowing one login for multiple applications.',
                    'Incorrect. Not a recognized term.',
                    'Incorrect. That\'s a job title.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['SSO', 'Single Sign-On', 'Basic Concepts'],
                    'tags' => ['sso', 'basics'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Federation Purpose - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary purpose of identity federation?',
                'options' => [
                    'Create more passwords',
                    'Share identity across organizations',
                    'Slow down authentication',
                    'Increase complexity',
                ],
                'correct_options' => ['Share identity across organizations'],
                'justifications' => [
                    'Incorrect. Federation reduces passwords.',
                    'Correct! Federation allows organizations to share and trust identities.',
                    'Incorrect. Should improve efficiency.',
                    'Incorrect. Reduces user complexity.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Federation', 'Identity Sharing', 'Trust'],
                    'tags' => ['federation', 'identity-sharing'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IdP Role - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In a federated system, what does the Identity Provider (IdP) do?',
                'options' => [
                    'Hosts all applications',
                    'Authenticates users and provides assertions',
                    'Stores all data',
                    'Manages networks',
                ],
                'correct_options' => ['Authenticates users and provides assertions'],
                'justifications' => [
                    'Incorrect. Service Providers host apps.',
                    'Correct! IdP authenticates users and provides identity assertions to Service Providers.',
                    'Incorrect. Data can be distributed.',
                    'Incorrect. Not network management.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['IdP', 'Identity Provider', 'Assertions'],
                    'tags' => ['idp', 'identity-provider'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SAML Components - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What are the main components in SAML architecture?',
                'options' => [
                    'Browser and server only',
                    'Identity Provider, Service Provider, and User',
                    'Database and application',
                    'Network and firewall',
                ],
                'correct_options' => ['Identity Provider, Service Provider, and User'],
                'justifications' => [
                    'Incorrect. More components involved.',
                    'Correct! SAML involves IdP (authenticates), SP (provides service), and User.',
                    'Incorrect. Not SAML-specific.',
                    'Incorrect. Infrastructure, not SAML.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['SAML', 'SAML Components', 'Architecture'],
                    'tags' => ['saml', 'saml-architecture'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SSO Benefits - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is a primary security benefit of SSO?',
                'options' => [
                    'Users need more passwords',
                    'Reduces password fatigue and reuse',
                    'Makes systems slower',
                    'Increases attack surface',
                ],
                'correct_options' => ['Reduces password fatigue and reuse'],
                'justifications' => [
                    'Incorrect. SSO reduces passwords.',
                    'Correct! SSO reduces the number of passwords, decreasing fatigue and reuse.',
                    'Incorrect. Can improve performance.',
                    'Incorrect. Can reduce attack surface.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['SSO Benefits', 'Password Fatigue', 'Security Benefits'],
                    'tags' => ['sso-benefits', 'password-fatigue'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SAML vs OAuth - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'An enterprise needs SSO for web applications. When should they choose SAML over OAuth?',
                'options' => [
                    'For mobile apps only',
                    'For enterprise web SSO with rich assertions',
                    'For API authorization only',
                    'Never use SAML',
                ],
                'correct_options' => ['For enterprise web SSO with rich assertions'],
                'justifications' => [
                    'Incorrect. SAML less suited for mobile.',
                    'Correct! SAML excels at enterprise web SSO with detailed user attributes.',
                    'Incorrect. OAuth better for API auth.',
                    'Incorrect. SAML has valid use cases.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['SAML vs OAuth', 'Protocol Selection', 'Enterprise SSO'],
                    'tags' => ['saml-oauth', 'protocol-selection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // OpenID Connect - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does OpenID Connect add to OAuth 2.0?',
                'options' => [
                    'Faster performance',
                    'Identity layer with ID tokens',
                    'Better colors',
                    'Removes security',
                ],
                'correct_options' => ['Identity layer with ID tokens'],
                'justifications' => [
                    'Incorrect. Not about performance.',
                    'Correct! OIDC adds identity authentication on top of OAuth\'s authorization.',
                    'Incorrect. Not about UI.',
                    'Incorrect. Adds security features.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['OpenID Connect', 'OIDC', 'OAuth Extension'],
                    'tags' => ['oidc', 'oauth-extension'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Trust Establishment - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do organizations establish trust in federation?',
                'options' => [
                    'Verbal agreements only',
                    'Metadata exchange and certificate validation',
                    'No trust needed',
                    'Automatic trust',
                ],
                'correct_options' => ['Metadata exchange and certificate validation'],
                'justifications' => [
                    'Incorrect. Technical measures required.',
                    'Correct! Federation trust requires metadata exchange and cryptographic validation.',
                    'Incorrect. Trust is fundamental.',
                    'Incorrect. Trust must be configured.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Trust Establishment', 'Metadata Exchange', 'Certificates'],
                    'tags' => ['trust-establishment', 'metadata-exchange'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SP-Initiated vs IdP-Initiated - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the security advantage of SP-initiated SSO over IdP-initiated?',
                'options' => [
                    'Faster login',
                    'Prevents unsolicited authentication responses',
                    'Uses less bandwidth',
                    'No advantages',
                ],
                'correct_options' => ['Prevents unsolicited authentication responses'],
                'justifications' => [
                    'Incorrect. Speed similar.',
                    'Correct! SP-initiated prevents attackers from sending unsolicited SAML responses.',
                    'Incorrect. Bandwidth similar.',
                    'Incorrect. Security advantages exist.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['SP-Initiated', 'IdP-Initiated', 'SSO Flow'],
                    'tags' => ['sp-initiated', 'sso-flow'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Assertion Security - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why must SAML assertions be signed and encrypted?',
                'options' => [
                    'For faster processing',
                    'Prevent tampering and information disclosure',
                    'To use more CPU',
                    'Legal requirement only',
                ],
                'correct_options' => ['Prevent tampering and information disclosure'],
                'justifications' => [
                    'Incorrect. Security not speed.',
                    'Correct! Signing prevents tampering and encryption protects sensitive attributes.',
                    'Incorrect. Security is the goal.',
                    'Incorrect. Technical security need.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['SAML Security', 'Assertion Signing', 'Encryption'],
                    'tags' => ['saml-security', 'assertion-signing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Token Exchange - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'In OAuth token exchange, what prevents token replay attacks?',
                'options' => [
                    'Token color',
                    'Short token lifetime and one-time use',
                    'Long tokens',
                    'No prevention needed',
                ],
                'correct_options' => ['Short token lifetime and one-time use'],
                'justifications' => [
                    'Incorrect. Not a real attribute.',
                    'Correct! Limited lifetime and single-use tokens prevent replay attacks.',
                    'Incorrect. Longer tokens increase risk.',
                    'Incorrect. Replay prevention essential.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Token Exchange', 'Replay Prevention', 'Token Lifetime'],
                    'tags' => ['token-exchange', 'replay-prevention'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SSO Logout Challenges - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What makes Single Logout (SLO) challenging in federated systems?',
                'options' => [
                    'Login is easier',
                    'Coordinating logout across multiple independent systems',
                    'Users forget to logout',
                    'Logout is simple',
                ],
                'correct_options' => ['Coordinating logout across multiple independent systems'],
                'justifications' => [
                    'Incorrect. Not about login.',
                    'Correct! SLO must coordinate session termination across all federated services.',
                    'Incorrect. Technical challenge, not user.',
                    'Incorrect. SLO is complex.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Single Logout', 'SLO', 'Logout Coordination'],
                    'tags' => ['slo', 'logout-challenges'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Federation Metadata - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security information is typically included in SAML metadata?',
                'options' => [
                    'User passwords',
                    'Certificates and endpoints',
                    'Source code',
                    'Personal data',
                ],
                'correct_options' => ['Certificates and endpoints'],
                'justifications' => [
                    'Incorrect. Never share passwords.',
                    'Correct! Metadata contains public certificates and service endpoints for trust.',
                    'Incorrect. Not code-related.',
                    'Incorrect. Technical config only.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['SAML Metadata', 'Federation Config', 'Trust Setup'],
                    'tags' => ['saml-metadata', 'federation-config'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cross-Domain SSO - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary security concern with cross-domain SSO?',
                'options' => [
                    'Faster logins',
                    'Token leakage across security boundaries',
                    'Better user experience',
                    'Reduced costs',
                ],
                'correct_options' => ['Token leakage across security boundaries'],
                'justifications' => [
                    'Incorrect. Speed not a concern.',
                    'Correct! Cross-domain SSO risks exposing tokens across different security domains.',
                    'Incorrect. UX benefit, not concern.',
                    'Incorrect. Cost benefit, not concern.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Cross-Domain SSO', 'Token Leakage', 'Security Boundaries'],
                    'tags' => ['cross-domain', 'token-leakage'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Attribute Mapping - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should conflicting attribute definitions be handled in federation?',
                'options' => [
                    'Ignore conflicts',
                    'Attribute mapping and transformation rules',
                    'Use first value',
                    'Reject all attributes',
                ],
                'correct_options' => ['Attribute mapping and transformation rules'],
                'justifications' => [
                    'Incorrect. Conflicts need resolution.',
                    'Correct! Attribute mapping rules translate between different attribute definitions.',
                    'Incorrect. May lose important data.',
                    'Incorrect. Attributes needed for authorization.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Attribute Mapping', 'Federation Rules', 'Transformation'],
                    'tags' => ['attribute-mapping', 'transformation-rules'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Multi-Protocol Federation - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a federation hub supporting SAML, OAuth, and OIDC. What is the key architectural component?',
                'options' => [
                    'Single protocol only',
                    'Protocol translation with security context preservation',
                    'No translation needed',
                    'Manual configuration',
                ],
                'correct_options' => ['Protocol translation with security context preservation'],
                'justifications' => [
                    'Incorrect. Must support multiple.',
                    'Correct! Hub must translate between protocols while maintaining security context.',
                    'Incorrect. Protocols differ significantly.',
                    'Incorrect. Automation required at scale.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Federation Hub', 'Protocol Translation', 'Multi-Protocol'],
                    'tags' => ['federation-hub', 'protocol-translation'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // JWT Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What must be verified when receiving a JWT token?',
                'options' => [
                    'Token length only',
                    'Signature, expiration, and issuer',
                    'Color coding',
                    'Nothing needs verification',
                ],
                'correct_options' => ['Signature, expiration, and issuer'],
                'justifications' => [
                    'Incorrect. Content matters more.',
                    'Correct! Must verify signature authenticity, token hasn\'t expired, and trusted issuer.',
                    'Incorrect. Not a real attribute.',
                    'Incorrect. Verification critical.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['JWT', 'Token Verification', 'JWT Security'],
                    'tags' => ['jwt', 'token-verification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // OAuth Scopes - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do OAuth scopes enhance security in federated systems?',
                'options' => [
                    'Make tokens larger',
                    'Limit access to specific resources',
                    'Speed up authentication',
                    'Eliminate need for passwords',
                ],
                'correct_options' => ['Limit access to specific resources'],
                'justifications' => [
                    'Incorrect. Size isn\'t the goal.',
                    'Correct! Scopes implement least privilege by limiting token permissions.',
                    'Incorrect. Not about speed.',
                    'Incorrect. Authentication still needed.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['OAuth Scopes', 'Least Privilege', 'Resource Access'],
                    'tags' => ['oauth-scopes', 'least-privilege'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Federation Privacy - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can federation systems protect user privacy while sharing identity?',
                'options' => [
                    'Share all attributes always',
                    'Selective attribute disclosure with consent',
                    'Never share anything',
                    'Random attribute sharing',
                ],
                'correct_options' => ['Selective attribute disclosure with consent'],
                'justifications' => [
                    'Incorrect. Violates privacy principles.',
                    'Correct! Systems should share minimum attributes with user consent.',
                    'Incorrect. Some sharing needed for federation.',
                    'Incorrect. Must be controlled.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Privacy', 'Attribute Disclosure', 'User Consent'],
                    'tags' => ['federation-privacy', 'selective-disclosure'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SSO Session Management - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What happens to application sessions when the SSO session expires?',
                'options' => [
                    'Nothing changes',
                    'Depends on application session configuration',
                    'All sessions immediately end',
                    'System crashes',
                ],
                'correct_options' => ['Depends on application session configuration'],
                'justifications' => [
                    'Incorrect. SSO expiry has effects.',
                    'Correct! Applications may maintain independent sessions after SSO expires.',
                    'Incorrect. Apps may continue.',
                    'Incorrect. Graceful handling expected.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Session Management', 'SSO Expiry', 'App Sessions'],
                    'tags' => ['session-management', 'sso-expiry'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Redirect Validation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why must SSO systems validate redirect URLs?',
                'options' => [
                    'To improve speed',
                    'Prevent open redirect vulnerabilities',
                    'For better graphics',
                    'No validation needed',
                ],
                'correct_options' => ['Prevent open redirect vulnerabilities'],
                'justifications' => [
                    'Incorrect. Security not speed.',
                    'Correct! Unvalidated redirects can send users to malicious sites with valid tokens.',
                    'Incorrect. Not about appearance.',
                    'Incorrect. Validation critical.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Redirect Validation', 'Open Redirect', 'URL Security'],
                    'tags' => ['redirect-validation', 'open-redirect'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Social Login Risks - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What risk does social login federation introduce for enterprises?',
                'options' => [
                    'Too many colors',
                    'Dependency on external identity providers',
                    'Faster logins',
                    'Better security always',
                ],
                'correct_options' => ['Dependency on external identity providers'],
                'justifications' => [
                    'Incorrect. Not about UI.',
                    'Correct! Social login creates dependency on providers outside enterprise control.',
                    'Incorrect. Speed is benefit not risk.',
                    'Incorrect. May reduce security control.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Social Login', 'External IdP', 'Dependency Risk'],
                    'tags' => ['social-login', 'external-idp'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Token Binding - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does token binding prevent token export attacks in federation?',
                'options' => [
                    'Makes tokens colorful',
                    'Cryptographically binds tokens to TLS connection',
                    'Increases token size',
                    'Slows down authentication',
                ],
                'correct_options' => ['Cryptographically binds tokens to TLS connection'],
                'justifications' => [
                    'Incorrect. Not about appearance.',
                    'Correct! Token binding ties tokens to specific TLS connections preventing theft.',
                    'Incorrect. Size is side effect.',
                    'Incorrect. Security not speed.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Token Binding', 'Export Prevention', 'TLS Binding'],
                    'tags' => ['token-binding', 'export-prevention'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Hybrid Cloud Federation - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the key challenge in federating identities between on-premise and cloud systems?',
                'options' => [
                    'Network cables',
                    'Protocol compatibility and network security',
                    'Cloud is always faster',
                    'No challenges exist',
                ],
                'correct_options' => ['Protocol compatibility and network security'],
                'justifications' => [
                    'Incorrect. Physical layer not the issue.',
                    'Correct! Different protocols and firewall requirements complicate hybrid federation.',
                    'Incorrect. Not about speed.',
                    'Incorrect. Significant challenges exist.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Hybrid Federation', 'Cloud Integration', 'Protocol Bridge'],
                    'tags' => ['hybrid-federation', 'cloud-integration'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // B2B Federation Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a B2B federation supporting 1000+ partner organizations. What is the most critical scalability consideration?',
                'options' => [
                    'Logo size',
                    'Dynamic metadata and trust framework',
                    'Manual configuration for each',
                    'Single shared password',
                ],
                'correct_options' => ['Dynamic metadata and trust framework'],
                'justifications' => [
                    'Incorrect. Not relevant.',
                    'Correct! Dynamic metadata and automated trust establishment essential for scale.',
                    'Incorrect. Doesn\'t scale.',
                    'Incorrect. Severe security risk.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['B2B Federation', 'Scalability', 'Trust Framework'],
                    'tags' => ['b2b-federation', 'scalability'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100 total...

            // Service Provider Role - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the role of a Service Provider (SP) in SAML?',
                'options' => [
                    'Authenticates users',
                    'Provides the service users want to access',
                    'Stores all passwords',
                    'Manages the network',
                ],
                'correct_options' => ['Provides the service users want to access'],
                'justifications' => [
                    'Incorrect. That\'s the IdP role.',
                    'Correct! SP provides the application or service that users need to access.',
                    'Incorrect. IdP handles authentication.',
                    'Incorrect. Not network management.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Service Provider', 'SAML SP', 'SP Role'],
                    'tags' => ['service-provider', 'saml-sp'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication vs Authorization - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In OAuth, what is the difference between authentication and authorization?',
                'options' => [
                    'No difference',
                    'OAuth handles authorization, not authentication',
                    'OAuth only does authentication',
                    'They mean the same thing',
                ],
                'correct_options' => ['OAuth handles authorization, not authentication'],
                'justifications' => [
                    'Incorrect. Clear differences exist.',
                    'Correct! OAuth is for authorization (access to resources), not verifying identity.',
                    'Incorrect. OAuth is authorization-focused.',
                    'Incorrect. Different concepts.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['OAuth', 'Authorization', 'Auth vs Auth'],
                    'tags' => ['oauth', 'authorization'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Refresh Tokens - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the security purpose of OAuth refresh tokens?',
                'options' => [
                    'Make tokens prettier',
                    'Obtain new access tokens without re-authentication',
                    'Store user passwords',
                    'Slow down the system',
                ],
                'correct_options' => ['Obtain new access tokens without re-authentication'],
                'justifications' => [
                    'Incorrect. Not about appearance.',
                    'Correct! Refresh tokens allow getting new short-lived access tokens securely.',
                    'Incorrect. Tokens don\'t store passwords.',
                    'Incorrect. Improves user experience.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Refresh Tokens', 'OAuth Tokens', 'Token Renewal'],
                    'tags' => ['refresh-tokens', 'oauth-tokens'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Assertion Lifetime - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why should SAML assertions have short lifetimes?',
                'options' => [
                    'To save storage space',
                    'Limit exposure window if intercepted',
                    'Users like short things',
                    'No reason',
                ],
                'correct_options' => ['Limit exposure window if intercepted'],
                'justifications' => [
                    'Incorrect. Storage not the concern.',
                    'Correct! Short lifetimes reduce risk if assertions are intercepted or stolen.',
                    'Incorrect. User preference irrelevant.',
                    'Incorrect. Security reasons exist.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Assertion Lifetime', 'SAML Security', 'Time Windows'],
                    'tags' => ['assertion-lifetime', 'time-windows'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Identity Broker Pattern - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When should organizations implement an identity broker pattern?',
                'options' => [
                    'Single IdP only',
                    'Multiple IdPs with protocol translation needs',
                    'Never needed',
                    'For small systems',
                ],
                'correct_options' => ['Multiple IdPs with protocol translation needs'],
                'justifications' => [
                    'Incorrect. Broker not needed for single IdP.',
                    'Correct! Brokers handle multiple IdPs and translate between protocols.',
                    'Incorrect. Common enterprise pattern.',
                    'Incorrect. Usually for complex systems.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Identity Broker', 'Multi-IdP', 'Protocol Translation'],
                    'tags' => ['identity-broker', 'multi-idp'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // PKCE Implementation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does PKCE (Proof Key for Code Exchange) prevent in OAuth flows?',
                'options' => [
                    'Slow authentication',
                    'Authorization code interception',
                    'User errors',
                    'Network issues',
                ],
                'correct_options' => ['Authorization code interception'],
                'justifications' => [
                    'Incorrect. Not about speed.',
                    'Correct! PKCE prevents attackers from using intercepted authorization codes.',
                    'Incorrect. Technical protection.',
                    'Incorrect. Not network-related.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['PKCE', 'OAuth Security', 'Code Exchange'],
                    'tags' => ['pkce', 'oauth-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Consent Management - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should federated systems handle user consent for attribute sharing?',
                'options' => [
                    'Never ask for consent',
                    'Granular consent with user control',
                    'Share everything always',
                    'Consent not needed',
                ],
                'correct_options' => ['Granular consent with user control'],
                'justifications' => [
                    'Incorrect. Consent often required.',
                    'Correct! Users should control what attributes are shared with each SP.',
                    'Incorrect. Violates privacy.',
                    'Incorrect. Legal requirement in many jurisdictions.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Consent Management', 'Privacy', 'Attribute Control'],
                    'tags' => ['consent', 'privacy-control'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Home Realm Discovery - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is home realm discovery in federated authentication?',
                'options' => [
                    'Finding user\'s house',
                    'Determining which IdP to use for authentication',
                    'Network discovery',
                    'Password discovery',
                ],
                'correct_options' => ['Determining which IdP to use for authentication'],
                'justifications' => [
                    'Incorrect. Not physical location.',
                    'Correct! HRD identifies the correct IdP based on user identifier or selection.',
                    'Incorrect. Not network-related.',
                    'Incorrect. Not about passwords.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Home Realm Discovery', 'HRD', 'IdP Selection'],
                    'tags' => ['hrd', 'idp-selection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Claims Transformation - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why might claims transformation be necessary in federation?',
                'options' => [
                    'To make claims prettier',
                    'Different systems use different attribute formats',
                    'Claims never need changing',
                    'For entertainment',
                ],
                'correct_options' => ['Different systems use different attribute formats'],
                'justifications' => [
                    'Incorrect. Not about appearance.',
                    'Correct! Organizations may use different schemas requiring attribute transformation.',
                    'Incorrect. Often need transformation.',
                    'Incorrect. Serious business need.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Claims Transformation', 'Attribute Mapping', 'Schema Translation'],
                    'tags' => ['claims-transformation', 'schema-translation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Decentralized Identity Federation - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a decentralized identity federation system. What technology provides the trust anchor?',
                'options' => [
                    'Central database',
                    'Distributed ledger with verifiable credentials',
                    'Shared passwords',
                    'Email verification',
                ],
                'correct_options' => ['Distributed ledger with verifiable credentials'],
                'justifications' => [
                    'Incorrect. Centralized approach.',
                    'Correct! DLT provides decentralized trust with verifiable credentials for identity.',
                    'Incorrect. Insecure approach.',
                    'Incorrect. Not sufficient for decentralized trust.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'SSO Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Decentralized Identity', 'Verifiable Credentials', 'DLT'],
                    'tags' => ['decentralized-identity', 'verifiable-credentials'],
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
            $lessonCode = 'federation-sso'; // D5L6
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

        $this->command->info('✅ Successfully seeded '.count($finalQuestions).' D5L6 Federation & SSO questions');
    }
}
