<?php

namespace Database\Seeders\Questions\D5_IdentityAccessManagement;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D5L6_FederationDraftQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D5L6 Federation Draft Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Modern Federation Protocols (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'SAML 2.0 assertions are typically:',
                'options' => [
                    'Plain text messages',
                    'XML-based and digitally signed',
                    'Binary files',
                    'Database records',
                ],
                'correct_options' => ['XML-based and digitally signed'],
                'justifications' => [
                    'Incorrect. SAML uses structured format.',
                    'Correct! SAML assertions are XML documents with digital signatures for integrity.',
                    'Incorrect. SAML uses XML format.',
                    'Incorrect. Transmitted as messages, not stored.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'SAML Protocol',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['SAML 2.0', 'XML Assertions'],
                    'tags' => ['saml', 'assertions'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'OpenID Connect adds to OAuth 2.0:',
                'options' => [
                    'File storage',
                    'Identity layer with ID tokens',
                    'Network protocols',
                    'Database features',
                ],
                'correct_options' => ['Identity layer with ID tokens'],
                'justifications' => [
                    'Incorrect. Not related to storage.',
                    'Correct! OIDC adds identity authentication on top of OAuth 2.0 authorization.',
                    'Incorrect. Both are application layer.',
                    'Incorrect. Not database related.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'OpenID Connect',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['OIDC', 'OAuth 2.0', 'ID Tokens'],
                    'tags' => ['oidc', 'oauth'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'WS-Federation is commonly used in:',
                'options' => [
                    'Mobile applications',
                    'Microsoft enterprise environments',
                    'IoT devices',
                    'Gaming systems',
                ],
                'correct_options' => ['Microsoft enterprise environments'],
                'justifications' => [
                    'Incorrect. Mobile typically uses OAuth/OIDC.',
                    'Correct! WS-Fed is prevalent in Microsoft AD FS and enterprise Windows environments.',
                    'Incorrect. IoT uses lighter protocols.',
                    'Incorrect. Not common in gaming.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'WS-Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['WS-Federation', 'AD FS', 'Microsoft'],
                    'tags' => ['ws-fed', 'microsoft'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Federation metadata contains:',
                'options' => [
                    'User passwords',
                    'Service endpoints and certificates',
                    'Application source code',
                    'Network configurations',
                ],
                'correct_options' => ['Service endpoints and certificates'],
                'justifications' => [
                    'Incorrect. Never contains passwords.',
                    'Correct! Metadata includes IdP/SP endpoints, certificates, and supported bindings.',
                    'Incorrect. Not related to code.',
                    'Incorrect. Application layer metadata.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Federation Metadata',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Federation Metadata', 'SAML Metadata'],
                    'tags' => ['metadata', 'configuration'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cross-domain SSO requires:',
                'options' => [
                    'Shared passwords',
                    'Trust relationships between domains',
                    'Same network',
                    'Identical applications',
                ],
                'correct_options' => ['Trust relationships between domains'],
                'justifications' => [
                    'Incorrect. SSO avoids password sharing.',
                    'Correct! Cross-domain SSO requires established trust and protocol agreements.',
                    'Incorrect. Works across networks.',
                    'Incorrect. Different apps can participate.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Cross-Domain SSO',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Cross-Domain', 'Trust Relationships'],
                    'tags' => ['cross-domain', 'trust'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Identity provider discovery helps users:',
                'options' => [
                    'Create passwords',
                    'Find their organization\'s IdP for login',
                    'Install software',
                    'Configure networks',
                ],
                'correct_options' => ['Find their organization\'s IdP for login'],
                'justifications' => [
                    'Incorrect. Not about password creation.',
                    'Correct! Discovery mechanisms help route users to their home IdP in multi-IdP environments.',
                    'Incorrect. Not about software installation.',
                    'Incorrect. Not network configuration.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'IdP Discovery',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['IdP Discovery', 'Home Realm Discovery'],
                    'tags' => ['discovery', 'routing'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Federated logout ensures:',
                'options' => [
                    'Only local session termination',
                    'Session termination across all federated services',
                    'Password reset',
                    'Account deletion',
                ],
                'correct_options' => ['Session termination across all federated services'],
                'justifications' => [
                    'Incorrect. Must handle all sessions.',
                    'Correct! Federated logout terminates sessions at IdP and all connected SPs.',
                    'Incorrect. Logout doesn\'t reset passwords.',
                    'Incorrect. Sessions, not accounts.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Federated Logout',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Single Logout', 'SLO', 'Session Management'],
                    'tags' => ['logout', 'slo'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Attribute mapping in federation:',
                'options' => [
                    'Converts passwords',
                    'Translates user attributes between systems',
                    'Maps network addresses',
                    'Creates databases',
                ],
                'correct_options' => ['Translates user attributes between systems'],
                'justifications' => [
                    'Incorrect. Not password related.',
                    'Correct! Attribute mapping translates attributes like email to mail or department codes.',
                    'Incorrect. Not network mapping.',
                    'Incorrect. Maps existing data.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Attribute Mapping',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Attribute Mapping', 'Claims Transformation'],
                    'tags' => ['attributes', 'mapping'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Protocol translation in federation gateways enables:',
                'options' => [
                    'Language translation',
                    'SAML to OIDC conversion and vice versa',
                    'Network protocol changes',
                    'Database migrations',
                ],
                'correct_options' => ['SAML to OIDC conversion and vice versa'],
                'justifications' => [
                    'Incorrect. Not about human languages.',
                    'Correct! Federation gateways translate between different SSO protocols for interoperability.',
                    'Incorrect. Application layer translation.',
                    'Incorrect. Not database related.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Protocol Translation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Protocol Gateway', 'Federation Bridge'],
                    'tags' => ['translation', 'interoperability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'JWT tokens in modern federation are preferred because they are:',
                'options' => [
                    'Larger than XML',
                    'Self-contained and stateless',
                    'Encrypted by default',
                    'Database dependent',
                ],
                'correct_options' => ['Self-contained and stateless'],
                'justifications' => [
                    'Incorrect. JWTs are more compact.',
                    'Correct! JWTs contain all necessary information and don\'t require server-side sessions.',
                    'Incorrect. JWTs are signed, encryption optional.',
                    'Incorrect. JWTs are self-contained.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'JWT Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['JWT', 'Stateless Tokens'],
                    'tags' => ['jwt', 'tokens'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Enterprise Federation (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'B2B federation enables:',
                'options' => [
                    'Consumer shopping',
                    'Partner organizations to share resources securely',
                    'Internal access only',
                    'Public websites',
                ],
                'correct_options' => ['Partner organizations to share resources securely'],
                'justifications' => [
                    'Incorrect. That\'s B2C.',
                    'Correct! B2B federation allows business partners to access resources using their home credentials.',
                    'Incorrect. B2B is external.',
                    'Incorrect. B2B is for partners.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'B2B Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['B2B', 'Partner Federation'],
                    'tags' => ['b2b', 'partners'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Identity provider proxy chains pose risks of:',
                'options' => [
                    'Faster authentication',
                    'Attribute loss and trust dilution',
                    'Better security',
                    'Simpler configuration',
                ],
                'correct_options' => ['Attribute loss and trust dilution'],
                'justifications' => [
                    'Incorrect. Chains add latency.',
                    'Correct! Each proxy hop can lose attributes and weakens the trust chain.',
                    'Incorrect. More complexity means more risk.',
                    'Incorrect. Chains increase complexity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'IdP Proxy',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['IdP Proxy', 'Trust Chains'],
                    'tags' => ['proxy', 'trust-chain'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Federated identity lifecycle management requires:',
                'options' => [
                    'Only local account management',
                    'Coordination between home and federated systems',
                    'No management',
                    'Manual processes only',
                ],
                'correct_options' => ['Coordination between home and federated systems'],
                'justifications' => [
                    'Incorrect. Must handle federated accounts.',
                    'Correct! Changes at home IdP must propagate to federated services appropriately.',
                    'Incorrect. Management is critical.',
                    'Incorrect. Automation needed for scale.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Fed Lifecycle',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Federated Lifecycle', 'Account Synchronization'],
                    'tags' => ['lifecycle', 'synchronization'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Multi-protocol federation hubs provide:',
                'options' => [
                    'Single protocol support',
                    'Translation between SAML, OIDC, and WS-Fed',
                    'Database services',
                    'File storage',
                ],
                'correct_options' => ['Translation between SAML, OIDC, and WS-Fed'],
                'justifications' => [
                    'Incorrect. Multi means multiple protocols.',
                    'Correct! Federation hubs translate between different SSO protocols for maximum compatibility.',
                    'Incorrect. Not database focused.',
                    'Incorrect. Not storage focused.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Federation Hub',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Federation Hub', 'Multi-Protocol'],
                    'tags' => ['hub', 'multi-protocol'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Assurance levels in federation indicate:',
                'options' => [
                    'Network speed',
                    'Strength of identity verification',
                    'Password length',
                    'Session duration',
                ],
                'correct_options' => ['Strength of identity verification'],
                'justifications' => [
                    'Incorrect. Not performance related.',
                    'Correct! Assurance levels (LOA) indicate how strongly the identity was verified.',
                    'Incorrect. Broader than passwords.',
                    'Incorrect. Not about session length.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Assurance Levels',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Level of Assurance', 'Identity Proofing'],
                    'tags' => ['loa', 'assurance'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Federation trust frameworks establish:',
                'options' => [
                    'Network connections',
                    'Common rules and standards for participants',
                    'Database schemas',
                    'Application code',
                ],
                'correct_options' => ['Common rules and standards for participants'],
                'justifications' => [
                    'Incorrect. Not about networking.',
                    'Correct! Trust frameworks define policies, standards, and requirements for federation members.',
                    'Incorrect. Not database related.',
                    'Incorrect. Policies, not code.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Trust Framework',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Trust Framework', 'Federation Standards'],
                    'tags' => ['trust-framework', 'standards'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Consent management in federation ensures:',
                'options' => [
                    'Automatic data sharing',
                    'User control over attribute release',
                    'No data sharing',
                    'Password sharing',
                ],
                'correct_options' => ['User control over attribute release'],
                'justifications' => [
                    'Incorrect. Requires user consent.',
                    'Correct! Users must consent to sharing specific attributes with service providers.',
                    'Incorrect. Controlled sharing allowed.',
                    'Incorrect. Never share passwords.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Consent Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['User Consent', 'Attribute Release'],
                    'tags' => ['consent', 'privacy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Federation session management must handle:',
                'options' => [
                    'Only IdP sessions',
                    'Both IdP and SP sessions coordinately',
                    'No sessions',
                    'Database sessions',
                ],
                'correct_options' => ['Both IdP and SP sessions coordinately'],
                'justifications' => [
                    'Incorrect. Must manage both sides.',
                    'Correct! Federation requires coordinating sessions at identity provider and service providers.',
                    'Incorrect. Sessions are essential.',
                    'Incorrect. Web sessions, not database.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Session Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Session Management', 'SSO Sessions'],
                    'tags' => ['sessions', 'coordination'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Account linking in federation:',
                'options' => [
                    'Shares passwords between accounts',
                    'Associates multiple identities to one user',
                    'Deletes old accounts',
                    'Creates duplicate accounts',
                ],
                'correct_options' => ['Associates multiple identities to one user'],
                'justifications' => [
                    'Incorrect. Never shares passwords.',
                    'Correct! Account linking connects identities from different providers to the same user.',
                    'Incorrect. Preserves accounts.',
                    'Incorrect. Prevents duplicates.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Account Linking',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Account Linking', 'Identity Correlation'],
                    'tags' => ['linking', 'correlation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Federation monitoring should track:',
                'options' => [
                    'CPU usage only',
                    'Authentication flows and attribute exchanges',
                    'Disk space',
                    'Network bandwidth only',
                ],
                'correct_options' => ['Authentication flows and attribute exchanges'],
                'justifications' => [
                    'Incorrect. Need application metrics.',
                    'Correct! Monitor login success/failure, attribute release, and protocol errors.',
                    'Incorrect. Not primary concern.',
                    'Incorrect. Application layer monitoring.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Federation Monitoring',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Federation Monitoring', 'SSO Analytics'],
                    'tags' => ['monitoring', 'analytics'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Advanced Federation Concepts (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Blockchain-based federated identity provides:',
                'options' => [
                    'Centralized control',
                    'Decentralized identity verification',
                    'Faster processing',
                    'Anonymous access only',
                ],
                'correct_options' => ['Decentralized identity verification'],
                'justifications' => [
                    'Incorrect. Blockchain is decentralized.',
                    'Correct! Blockchain enables self-sovereign identity without central authorities.',
                    'Incorrect. Often slower than centralized.',
                    'Incorrect. Can be pseudonymous or verified.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Blockchain Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Blockchain Identity', 'DID', 'Verifiable Credentials'],
                    'tags' => ['blockchain', 'decentralized'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Zero-knowledge proofs in federation enable:',
                'options' => [
                    'Sharing all user data',
                    'Proving attributes without revealing values',
                    'No authentication',
                    'Password sharing',
                ],
                'correct_options' => ['Proving attributes without revealing values'],
                'justifications' => [
                    'Incorrect. ZKP minimizes data sharing.',
                    'Correct! ZKP can prove age > 18 without revealing actual birthdate.',
                    'Incorrect. Still provides authentication.',
                    'Incorrect. Eliminates password sharing.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ZKP Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Zero-Knowledge Proofs', 'Privacy-Preserving'],
                    'tags' => ['zkp', 'privacy'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Federated machine identities require:',
                'options' => [
                    'Human intervention',
                    'Automated certificate and key management',
                    'Passwords',
                    'Manual configuration',
                ],
                'correct_options' => ['Automated certificate and key management'],
                'justifications' => [
                    'Incorrect. Must be automated for scale.',
                    'Correct! Machine identities use certificates/keys that must be automatically managed.',
                    'Incorrect. Machines use certificates/keys.',
                    'Incorrect. Automation required.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Machine Identity',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Machine Identity', 'Certificate Management'],
                    'tags' => ['machine-identity', 'automation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy-preserving federation techniques include:',
                'options' => [
                    'Broadcasting all attributes',
                    'Selective disclosure and minimal attributes',
                    'No federation',
                    'Public user profiles',
                ],
                'correct_options' => ['Selective disclosure and minimal attributes'],
                'justifications' => [
                    'Incorrect. Violates privacy.',
                    'Correct! Privacy-preserving federation shares only necessary attributes with user consent.',
                    'Incorrect. Can federate privately.',
                    'Incorrect. Opposite of privacy-preserving.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Privacy Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Privacy-Preserving Federation', 'Selective Disclosure'],
                    'tags' => ['privacy', 'selective-disclosure'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Federation in zero trust architectures:',
                'options' => [
                    'Trusts all federated identities',
                    'Continuously verifies federated identities',
                    'Blocks all federation',
                    'Uses passwords only',
                ],
                'correct_options' => ['Continuously verifies federated identities'],
                'justifications' => [
                    'Incorrect. Zero trust never assumes trust.',
                    'Correct! Zero trust treats federated identities with continuous verification like any identity.',
                    'Incorrect. Federation supported with verification.',
                    'Incorrect. Uses modern authentication.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Zero Trust Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Zero Trust', 'Federated Zero Trust'],
                    'tags' => ['zero-trust', 'continuous-verification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Dynamic federation allows:',
                'options' => [
                    'Static trust relationships only',
                    'On-demand trust establishment between organizations',
                    'No federation',
                    'Manual configuration only',
                ],
                'correct_options' => ['On-demand trust establishment between organizations'],
                'justifications' => [
                    'Incorrect. Dynamic means flexible.',
                    'Correct! Dynamic federation establishes trust relationships automatically based on policies.',
                    'Incorrect. Enables federation.',
                    'Incorrect. Automation is key.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Dynamic Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Dynamic Federation', 'On-Demand Trust'],
                    'tags' => ['dynamic', 'on-demand'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Credential service providers (CSPs) in federation:',
                'options' => [
                    'Store passwords',
                    'Issue and verify digital credentials',
                    'Provide network services',
                    'Manage databases',
                ],
                'correct_options' => ['Issue and verify digital credentials'],
                'justifications' => [
                    'Incorrect. Modern CSPs avoid passwords.',
                    'Correct! CSPs issue verifiable credentials that can be used across federated systems.',
                    'Incorrect. Identity services, not network.',
                    'Incorrect. Credential focus, not database.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Credential Service',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['CSP', 'Digital Credentials'],
                    'tags' => ['csp', 'credentials'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Federation security best practices include:',
                'options' => [
                    'Trusting all assertions',
                    'Validating signatures and checking token expiration',
                    'Disabling encryption',
                    'Sharing private keys',
                ],
                'correct_options' => ['Validating signatures and checking token expiration'],
                'justifications' => [
                    'Incorrect. Must validate assertions.',
                    'Correct! Always verify signatures, check expiration, and validate issuer trustworthiness.',
                    'Incorrect. Encryption often required.',
                    'Incorrect. Never share private keys.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Federation Security',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Federation Security', 'Best Practices'],
                    'tags' => ['security', 'validation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Federated authorization differs from federated authentication by:',
                'options' => [
                    'No difference',
                    'Determining what users can do versus who they are',
                    'Being less secure',
                    'Not requiring trust',
                ],
                'correct_options' => ['Determining what users can do versus who they are'],
                'justifications' => [
                    'Incorrect. Significant differences.',
                    'Correct! Authentication verifies identity; authorization determines access rights across federated systems.',
                    'Incorrect. Both can be equally secure.',
                    'Incorrect. Both require trust.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Fed AuthN vs AuthZ',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['Federated Authorization', 'AuthN vs AuthZ'],
                    'tags' => ['authorization', 'authentication'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'API federation patterns enable:',
                'options' => [
                    'Database replication',
                    'Secure API access across organizational boundaries',
                    'File sharing',
                    'Network configuration',
                ],
                'correct_options' => ['Secure API access across organizational boundaries'],
                'justifications' => [
                    'Incorrect. Not about data replication.',
                    'Correct! API federation allows partners to securely access APIs using federated tokens.',
                    'Incorrect. API access, not file sharing.',
                    'Incorrect. Application layer concern.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'API Federation',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Federation & SSO',
                    'references' => ['API Federation', 'OAuth Federation'],
                    'tags' => ['api', 'cross-org'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Insert questions
        foreach ($questions as $questionData) {
            Question::create($questionData);
        }

        $this->command->info('Successfully seeded '.count($questions).' D5L6 Federation draft questions');
    }
}
