<?php

namespace Database\Seeders\Questions\D5_IdentityAccessManagement;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D5L4_ModernAuthSystemsDraftQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D5L4 Modern Auth Systems Draft Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Zero Trust Authentication Architecture (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Zero Trust authentication requires:',
                'options' => [
                    'One-time verification at login',
                    'Continuous verification of every transaction',
                    'No authentication',
                    'Trust after first login',
                ],
                'correct_options' => ['Continuous verification of every transaction'],
                'justifications' => [
                    'Incorrect. Zero Trust requires ongoing verification.',
                    'Correct! Zero Trust continuously verifies identity and context for every transaction.',
                    'Incorrect. Authentication is central to Zero Trust.',
                    'Incorrect. Zero Trust never assumes trust.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Zero Trust Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Zero Trust Architecture', 'Continuous Verification'],
                    'tags' => ['zero-trust', 'continuous-auth'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Policy engines in Zero Trust authentication make decisions based on:',
                'options' => [
                    'Username only',
                    'Identity, device, location, behavior, and risk signals',
                    'Time of day only',
                    'Network segment',
                ],
                'correct_options' => ['Identity, device, location, behavior, and risk signals'],
                'justifications' => [
                    'Incorrect. Multiple factors required.',
                    'Correct! Policy engines evaluate multiple contextual signals for adaptive authentication.',
                    'Incorrect. Time is just one factor.',
                    'Incorrect. Network location alone insufficient.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Policy Engines',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Policy Engines', 'Adaptive Authentication'],
                    'tags' => ['policy-engine', 'risk-based'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Device trust in modern authentication validates:',
                'options' => [
                    'User identity only',
                    'Device health, compliance, and management status',
                    'Network connection',
                    'Application version',
                ],
                'correct_options' => ['Device health, compliance, and management status'],
                'justifications' => [
                    'Incorrect. Device trust focuses on device attributes.',
                    'Correct! Device trust verifies patch level, antivirus status, MDM enrollment, and compliance.',
                    'Incorrect. Network is separate from device trust.',
                    'Incorrect. Application trust is different.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Device Trust',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Device Trust', 'Endpoint Compliance'],
                    'tags' => ['device-trust', 'compliance'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Conditional access policies enforce:',
                'options' => [
                    'Static rules only',
                    'Dynamic requirements based on risk and context',
                    'Password complexity',
                    'Network segmentation',
                ],
                'correct_options' => ['Dynamic requirements based on risk and context'],
                'justifications' => [
                    'Incorrect. Conditional access is dynamic.',
                    'Correct! Conditional access adapts authentication requirements based on real-time risk assessment.',
                    'Incorrect. That\'s basic password policy.',
                    'Incorrect. Network control is separate.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Conditional Access',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Conditional Access', 'Risk-Based Auth'],
                    'tags' => ['conditional-access', 'adaptive'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Risk-based authentication increases requirements when:',
                'options' => [
                    'User is recognized',
                    'Anomalous behavior or high-risk indicators detected',
                    'During business hours',
                    'Using corporate network',
                ],
                'correct_options' => ['Anomalous behavior or high-risk indicators detected'],
                'justifications' => [
                    'Incorrect. Recognition typically reduces requirements.',
                    'Correct! Risk-based auth escalates requirements for unusual locations, devices, or behaviors.',
                    'Incorrect. Business hours are typically lower risk.',
                    'Incorrect. Corporate network usually trusted more.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk-Based Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Risk-Based Authentication', 'Anomaly Detection'],
                    'tags' => ['risk-based', 'anomaly-detection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Step-up authentication is triggered when:',
                'options' => [
                    'User logs out',
                    'Accessing sensitive resources or high-value transactions',
                    'Normal login',
                    'Reading email',
                ],
                'correct_options' => ['Accessing sensitive resources or high-value transactions'],
                'justifications' => [
                    'Incorrect. Logout doesn\'t require authentication.',
                    'Correct! Step-up auth requires additional verification for sensitive operations.',
                    'Incorrect. Normal login uses base authentication.',
                    'Incorrect. Email typically doesn\'t require step-up.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Step-Up Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Step-Up Authentication', 'Progressive Auth'],
                    'tags' => ['step-up-auth', 'progressive'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Context-aware authentication evaluates:',
                'options' => [
                    'Password strength only',
                    'Multiple environmental and behavioral factors',
                    'Username format',
                    'Application type only',
                ],
                'correct_options' => ['Multiple environmental and behavioral factors'],
                'justifications' => [
                    'Incorrect. Context goes beyond passwords.',
                    'Correct! Context includes location, time, device, network, behavior patterns, and more.',
                    'Incorrect. Username format isn\'t contextual.',
                    'Incorrect. Application is just one context factor.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Context-Aware Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Context-Aware Security', 'Environmental Factors'],
                    'tags' => ['context-aware', 'environmental'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Continuous authentication monitors:',
                'options' => [
                    'Initial login only',
                    'User behavior throughout the session',
                    'Password changes',
                    'Network speed',
                ],
                'correct_options' => ['User behavior throughout the session'],
                'justifications' => [
                    'Incorrect. Continuous means ongoing monitoring.',
                    'Correct! Continuous auth monitors typing patterns, mouse movements, and usage throughout session.',
                    'Incorrect. That\'s account management.',
                    'Incorrect. Network performance isn\'t authentication.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Continuous Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Continuous Authentication', 'Session Monitoring'],
                    'tags' => ['continuous-auth', 'behavioral'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Passwordless authentication in enterprise environments often combines:',
                'options' => [
                    'No security measures',
                    'Biometrics with cryptographic keys',
                    'Username only',
                    'Simple PIN codes',
                ],
                'correct_options' => ['Biometrics with cryptographic keys'],
                'justifications' => [
                    'Incorrect. Passwordless doesn\'t mean no security.',
                    'Correct! Enterprise passwordless combines biometric verification with FIDO2/WebAuthn cryptographic keys.',
                    'Incorrect. Username alone isn\'t authentication.',
                    'Incorrect. PINs alone are weak for enterprise.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Passwordless Enterprise',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Passwordless', 'Enterprise Authentication'],
                    'tags' => ['passwordless', 'enterprise'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Decentralized identity systems use:',
                'options' => [
                    'Central identity providers',
                    'Blockchain and verifiable credentials',
                    'Password databases',
                    'Single servers',
                ],
                'correct_options' => ['Blockchain and verifiable credentials'],
                'justifications' => [
                    'Incorrect. Decentralized avoids central providers.',
                    'Correct! Decentralized identity uses blockchain for self-sovereign identity and verifiable credentials.',
                    'Incorrect. Moves away from centralized passwords.',
                    'Incorrect. Distributed, not single server.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Decentralized Identity',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Decentralized Identity', 'Self-Sovereign Identity'],
                    'tags' => ['decentralized', 'blockchain'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cloud-Native Authentication Systems (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud-native authentication systems primarily use:',
                'options' => [
                    'LDAP and Active Directory',
                    'Token-based and API-driven authentication',
                    'Local password files',
                    'VPN certificates only',
                ],
                'correct_options' => ['Token-based and API-driven authentication'],
                'justifications' => [
                    'Incorrect. Legacy systems, not cloud-native.',
                    'Correct! Cloud-native auth uses JWT tokens, OAuth, and API-based authentication flows.',
                    'Incorrect. Not scalable for cloud.',
                    'Incorrect. VPNs are network, not application auth.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Cloud-Native Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Cloud-Native', 'Token-Based Auth'],
                    'tags' => ['cloud-native', 'tokens'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Service mesh authentication provides:',
                'options' => [
                    'User authentication only',
                    'Mutual TLS between microservices',
                    'Database passwords',
                    'File system permissions',
                ],
                'correct_options' => ['Mutual TLS between microservices'],
                'justifications' => [
                    'Incorrect. Service mesh handles service-to-service.',
                    'Correct! Service meshes like Istio provide automatic mTLS for inter-service authentication.',
                    'Incorrect. Not related to service mesh.',
                    'Incorrect. Service mesh is network layer.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Service Mesh Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Service Mesh', 'mTLS', 'Istio'],
                    'tags' => ['service-mesh', 'mtls'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Identity-aware proxies (IAP) provide:',
                'options' => [
                    'Network firewall rules',
                    'Application-level authentication without VPN',
                    'Storage encryption',
                    'Code compilation',
                ],
                'correct_options' => ['Application-level authentication without VPN'],
                'justifications' => [
                    'Incorrect. IAP works at application layer.',
                    'Correct! IAP enables secure access to applications without VPN by verifying identity at proxy.',
                    'Incorrect. Not related to storage.',
                    'Incorrect. Not related to development.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Identity-Aware Proxy',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['IAP', 'BeyondCorp', 'Zero Trust Access'],
                    'tags' => ['iap', 'beyondcorp'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Workload identity in cloud platforms enables:',
                'options' => [
                    'Human user login',
                    'Applications to authenticate without storing credentials',
                    'Password rotation',
                    'Network routing',
                ],
                'correct_options' => ['Applications to authenticate without storing credentials'],
                'justifications' => [
                    'Incorrect. Workload identity is for applications.',
                    'Correct! Workload identity provides automatic credential management for cloud workloads.',
                    'Incorrect. Eliminates need for password rotation.',
                    'Incorrect. Authentication, not networking.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Workload Identity',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Workload Identity', 'Managed Service Identity'],
                    'tags' => ['workload-identity', 'cloud'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Kubernetes authentication typically uses:',
                'options' => [
                    'SSH keys only',
                    'Service accounts and RBAC',
                    'Local passwords',
                    'FTP credentials',
                ],
                'correct_options' => ['Service accounts and RBAC'],
                'justifications' => [
                    'Incorrect. K8s uses more sophisticated auth.',
                    'Correct! Kubernetes uses service accounts for pods and RBAC for authorization.',
                    'Incorrect. Not suitable for K8s scale.',
                    'Incorrect. FTP not used in K8s.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Kubernetes Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Kubernetes', 'Service Accounts', 'K8s RBAC'],
                    'tags' => ['kubernetes', 'container-auth'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Certificate-based authentication in modern systems provides:',
                'options' => [
                    'Password replacement only',
                    'Strong cryptographic identity with automatic rotation',
                    'Weak security',
                    'Manual management only',
                ],
                'correct_options' => ['Strong cryptographic identity with automatic rotation'],
                'justifications' => [
                    'Incorrect. Certificates do more than replace passwords.',
                    'Correct! Modern cert-based auth includes strong crypto and automated lifecycle management.',
                    'Incorrect. Certificates provide strong security.',
                    'Incorrect. Modern systems automate cert management.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Certificate Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['PKI', 'Certificate Authentication', 'Cert Manager'],
                    'tags' => ['certificates', 'pki'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'API authentication best practices include:',
                'options' => [
                    'Embedding credentials in code',
                    'Using API keys with scoped permissions and rotation',
                    'No authentication for APIs',
                    'Shared passwords for all APIs',
                ],
                'correct_options' => ['Using API keys with scoped permissions and rotation'],
                'justifications' => [
                    'Incorrect. Never embed credentials.',
                    'Correct! API keys should have minimal scope, regular rotation, and secure storage.',
                    'Incorrect. All APIs need authentication.',
                    'Incorrect. Each API needs unique credentials.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'API Authentication',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['API Security', 'API Keys', 'OAuth for APIs'],
                    'tags' => ['api-auth', 'api-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Short-lived tokens in modern auth systems:',
                'options' => [
                    'Never expire',
                    'Reduce exposure window if compromised',
                    'Are less secure',
                    'Require manual renewal',
                ],
                'correct_options' => ['Reduce exposure window if compromised'],
                'justifications' => [
                    'Incorrect. Short-lived means they expire quickly.',
                    'Correct! Short-lived tokens limit damage from compromise by expiring quickly.',
                    'Incorrect. They increase security.',
                    'Incorrect. Usually auto-renewed via refresh tokens.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Token Lifecycle',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Short-Lived Tokens', 'Token Security'],
                    'tags' => ['tokens', 'security'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Secrets management platforms provide:',
                'options' => [
                    'Password sharing via email',
                    'Centralized, encrypted storage with audit trails',
                    'Plain text storage',
                    'No access control',
                ],
                'correct_options' => ['Centralized, encrypted storage with audit trails'],
                'justifications' => [
                    'Incorrect. Never share secrets via email.',
                    'Correct! Secrets managers like Vault provide encrypted storage, access control, and auditing.',
                    'Incorrect. Always encrypted storage.',
                    'Incorrect. Strong access control required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secrets Management',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['HashiCorp Vault', 'Secrets Management', 'Key Management'],
                    'tags' => ['secrets', 'vault'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Just-in-time (JIT) access provides:',
                'options' => [
                    'Permanent elevated privileges',
                    'Temporary access granted only when needed',
                    'No access control',
                    'Slower authentication',
                ],
                'correct_options' => ['Temporary access granted only when needed'],
                'justifications' => [
                    'Incorrect. JIT avoids permanent elevation.',
                    'Correct! JIT access grants privileges temporarily based on immediate need with automatic revocation.',
                    'Incorrect. JIT enhances access control.',
                    'Incorrect. Speed isn\'t the primary concern.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'JIT Access',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Just-In-Time Access', 'Privileged Access'],
                    'tags' => ['jit', 'privileged-access'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authentication Analytics and Intelligence (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'User and Entity Behavior Analytics (UEBA) for authentication detects:',
                'options' => [
                    'Password strength',
                    'Anomalous login patterns and behaviors',
                    'Network speed',
                    'Application bugs',
                ],
                'correct_options' => ['Anomalous login patterns and behaviors'],
                'justifications' => [
                    'Incorrect. UEBA focuses on behavior, not passwords.',
                    'Correct! UEBA uses ML to detect unusual authentication patterns indicating compromise.',
                    'Incorrect. Not related to network performance.',
                    'Incorrect. UEBA is for security, not bugs.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'UEBA',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['UEBA', 'Behavioral Analytics', 'ML Security'],
                    'tags' => ['ueba', 'analytics'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Machine learning in authentication systems can:',
                'options' => [
                    'Replace all security controls',
                    'Identify patterns indicating account compromise',
                    'Eliminate need for passwords',
                    'Guarantee 100% accuracy',
                ],
                'correct_options' => ['Identify patterns indicating account compromise'],
                'justifications' => [
                    'Incorrect. ML augments, not replaces controls.',
                    'Correct! ML analyzes login patterns, typing behavior, and access patterns to detect anomalies.',
                    'Incorrect. ML enhances but doesn\'t eliminate auth methods.',
                    'Incorrect. No system is 100% accurate.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ML Authentication',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Machine Learning', 'AI Security', 'Pattern Recognition'],
                    'tags' => ['ml', 'ai-auth'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Impossible travel detection identifies:',
                'options' => [
                    'VPN usage',
                    'Logins from geographically impossible locations',
                    'Slow network connections',
                    'Password changes',
                ],
                'correct_options' => ['Logins from geographically impossible locations'],
                'justifications' => [
                    'Incorrect. VPN can trigger but isn\'t the focus.',
                    'Correct! Detects when logins occur from locations too far apart in too short a time.',
                    'Incorrect. Not about connection speed.',
                    'Incorrect. Not related to password management.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Impossible Travel',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Impossible Travel', 'Geo-Analytics', 'Fraud Detection'],
                    'tags' => ['impossible-travel', 'geo-detection'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Authentication session monitoring should track:',
                'options' => [
                    'Only login time',
                    'Continuous activity patterns and anomalies',
                    'Screen brightness',
                    'Battery level',
                ],
                'correct_options' => ['Continuous activity patterns and anomalies'],
                'justifications' => [
                    'Incorrect. Need continuous monitoring.',
                    'Correct! Monitor mouse patterns, typing rhythm, navigation behavior throughout session.',
                    'Incorrect. Not security relevant.',
                    'Incorrect. Not authentication related.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Session Monitoring',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Session Security', 'Continuous Monitoring'],
                    'tags' => ['session-monitoring', 'continuous'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Authentication threat intelligence involves:',
                'options' => [
                    'Ignoring external threats',
                    'Integrating compromised credential databases',
                    'Only internal logs',
                    'Manual review only',
                ],
                'correct_options' => ['Integrating compromised credential databases'],
                'justifications' => [
                    'Incorrect. External threats are critical.',
                    'Correct! Threat intel includes checking credentials against breach databases and threat feeds.',
                    'Incorrect. External sources essential.',
                    'Incorrect. Automation required for scale.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Threat Intelligence',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Threat Intelligence', 'Breach Detection', 'Have I Been Pwned'],
                    'tags' => ['threat-intel', 'breach-detection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Peer group analysis in authentication:',
                'options' => [
                    'Compares user salaries',
                    'Identifies access patterns outside normal peer behavior',
                    'Groups by age',
                    'Assigns same passwords',
                ],
                'correct_options' => ['Identifies access patterns outside normal peer behavior'],
                'justifications' => [
                    'Incorrect. Not about compensation.',
                    'Correct! Peer analysis detects when users access resources unusual for their role group.',
                    'Incorrect. Age isn\'t relevant for auth.',
                    'Incorrect. Never share passwords.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Peer Analysis',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Peer Group Analysis', 'Behavioral Baselines'],
                    'tags' => ['peer-analysis', 'behavioral'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Authentication orchestration platforms enable:',
                'options' => [
                    'Single authentication method only',
                    'Dynamic selection of authentication methods based on risk',
                    'Password storage',
                    'Network configuration',
                ],
                'correct_options' => ['Dynamic selection of authentication methods based on risk'],
                'justifications' => [
                    'Incorrect. Orchestration manages multiple methods.',
                    'Correct! Orchestration platforms dynamically choose auth methods based on context and risk.',
                    'Incorrect. That\'s password management.',
                    'Incorrect. Not related to networking.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Auth Orchestration',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Authentication Orchestration', 'Adaptive Auth'],
                    'tags' => ['orchestration', 'adaptive'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Passive authentication techniques include:',
                'options' => [
                    'Requiring password entry',
                    'Analyzing device fingerprints and behavioral patterns',
                    'Asking security questions',
                    'SMS verification',
                ],
                'correct_options' => ['Analyzing device fingerprints and behavioral patterns'],
                'justifications' => [
                    'Incorrect. Passwords are active authentication.',
                    'Correct! Passive auth uses background signals without user interaction.',
                    'Incorrect. Questions require user action.',
                    'Incorrect. SMS requires user interaction.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Passive Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Passive Authentication', 'Silent Auth'],
                    'tags' => ['passive-auth', 'frictionless'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Authentication fatigue can be reduced by:',
                'options' => [
                    'Requiring more frequent logins',
                    'Implementing risk-based adaptive authentication',
                    'Adding more authentication factors',
                    'Disabling all authentication',
                ],
                'correct_options' => ['Implementing risk-based adaptive authentication'],
                'justifications' => [
                    'Incorrect. More logins increase fatigue.',
                    'Correct! Adaptive auth reduces unnecessary authentication challenges for low-risk scenarios.',
                    'Incorrect. More factors increase fatigue.',
                    'Incorrect. Security still required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Auth Fatigue',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Authentication Fatigue', 'User Experience'],
                    'tags' => ['auth-fatigue', 'ux'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy-preserving authentication achieves:',
                'options' => [
                    'No authentication',
                    'Verification without revealing unnecessary identity details',
                    'Complete anonymity always',
                    'Slower authentication',
                ],
                'correct_options' => ['Verification without revealing unnecessary identity details'],
                'justifications' => [
                    'Incorrect. Still provides authentication.',
                    'Correct! Privacy-preserving auth proves identity attributes without revealing full identity.',
                    'Incorrect. May need accountability.',
                    'Incorrect. Speed not primary concern.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Privacy Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Modern Auth Systems',
                    'references' => ['Privacy-Preserving Auth', 'Zero-Knowledge Proofs'],
                    'tags' => ['privacy', 'zkp'],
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

        $this->command->info('Successfully seeded '.count($questions).' D5L4 Modern Auth Systems draft questions');
    }
}
