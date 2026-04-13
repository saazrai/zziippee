<?php

namespace Database\Seeders\Questions\D3_SecurityArchitectureEngineering;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Question;
use App\Models\QuestionType;
use App\Models\DifficultyLevel;
use App\Models\Bloom;

class D3L3_CloudArchitectureDraftQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D3L3 Cloud Architecture Draft Questions...');
        
        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (!$mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');
            return;
        }
        
        $questions = [
            // Cloud Architecture Security (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'In a multi-tenant cloud environment, the MOST critical security control for preventing cross-tenant data access is:',
                'options' => [
                    'Network firewalls',
                    'Hypervisor isolation and secure multi-tenancy',
                    'Strong passwords',
                    'Regular backups'
                ],
                'correct_options' => ['Hypervisor isolation and secure multi-tenancy'],
                'justifications' => [
                    'Incorrect. Firewalls help but don\'t address the core multi-tenancy risk.',
                    'Correct! Hypervisor-level isolation is fundamental to preventing tenant boundary violations.',
                    'Incorrect. Passwords don\'t prevent architectural vulnerabilities.',
                    'Incorrect. Backups don\'t prevent access violations.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Cloud Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Multi-tenancy Security', 'Hypervisor Isolation'],
                    'tags' => ['multi-tenancy', 'hypervisor-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud Service Provider (CSP) lock-in risk is BEST mitigated through:',
                'options' => [
                    'Using only one CSP for consistency',
                    'Architecting with portable technologies and APIs',
                    'Avoiding cloud services entirely',
                    'Negotiating long-term contracts'
                ],
                'correct_options' => ['Architecting with portable technologies and APIs'],
                'justifications' => [
                    'Incorrect. Single provider increases lock-in risk.',
                    'Correct! Portable architectures using standard APIs enable migration between providers.',
                    'Incorrect. This eliminates cloud benefits.',
                    'Incorrect. Long contracts increase lock-in.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Cloud Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Cloud Portability', 'Vendor Lock-in'],
                    'tags' => ['vendor-lock-in', 'cloud-portability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The shared responsibility model in IaaS means the customer is responsible for:',
                'options' => [
                    'Physical security of data centers',
                    'Operating system patching and application security',
                    'Hypervisor security',
                    'Network infrastructure'
                ],
                'correct_options' => ['Operating system patching and application security'],
                'justifications' => [
                    'Incorrect. Physical security is the provider\'s responsibility.',
                    'Correct! In IaaS, customers manage OS, applications, and data security.',
                    'Incorrect. Hypervisor is managed by the provider.',
                    'Incorrect. Core network infrastructure is provider-managed.'
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Cloud Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Shared Responsibility Model', 'IaaS Security'],
                    'tags' => ['shared-responsibility', 'iaas'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud Access Security Brokers (CASBs) provide visibility and control by:',
                'options' => [
                    'Replacing cloud provider security',
                    'Sitting between users and cloud services',
                    'Eliminating the need for encryption',
                    'Providing physical security'
                ],
                'correct_options' => ['Sitting between users and cloud services'],
                'justifications' => [
                    'Incorrect. CASBs complement, not replace, provider security.',
                    'Correct! CASBs act as security policy enforcement points between users and cloud services.',
                    'Incorrect. CASBs often add encryption capabilities.',
                    'Incorrect. CASBs are logical, not physical controls.'
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Cloud Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['CASB Architecture', 'Cloud Security'],
                    'tags' => ['casb', 'cloud-security-architecture'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Metadata leakage in cloud storage services can reveal:',
                'options' => [
                    'Only file names',
                    'Access patterns, relationships, and user behavior',
                    'Nothing of security value',
                    'Only file sizes'
                ],
                'correct_options' => ['Access patterns, relationships, and user behavior'],
                'justifications' => [
                    'Incorrect. Metadata includes much more information.',
                    'Correct! Metadata can reveal sensitive patterns even when content is encrypted.',
                    'Incorrect. Metadata has significant security implications.',
                    'Incorrect. Metadata encompasses many attributes.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Cloud Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Metadata Leakage', 'Cloud Storage Security'],
                    'tags' => ['metadata-leakage', 'cloud-storage'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Serverless computing (FaaS) introduces which unique security challenge?',
                'options' => [
                    'Server hardening requirements',
                    'Event-injection attacks and function runtime vulnerabilities',
                    'Physical access control',
                    'Operating system patching'
                ],
                'correct_options' => ['Event-injection attacks and function runtime vulnerabilities'],
                'justifications' => [
                    'Incorrect. Serverless abstracts away servers.',
                    'Correct! Serverless functions can be vulnerable to malicious event data and runtime attacks.',
                    'Incorrect. Physical access isn\'t a serverless concern.',
                    'Incorrect. OS patching is handled by the provider.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Cloud Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Serverless Security', 'Function as a Service'],
                    'tags' => ['serverless', 'event-injection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud workload protection platforms (CWPP) differ from traditional endpoint protection by:',
                'options' => [
                    'Using weaker security controls',
                    'Focusing on dynamic, ephemeral workloads',
                    'Only protecting Windows systems',
                    'Requiring no updates'
                ],
                'correct_options' => ['Focusing on dynamic, ephemeral workloads'],
                'justifications' => [
                    'Incorrect. CWPPs provide specialized, not weaker, protection.',
                    'Correct! CWPPs are designed for cloud-native workloads that scale dynamically.',
                    'Incorrect. CWPPs protect diverse cloud workloads.',
                    'Incorrect. CWPPs require regular updates.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Cloud Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['CWPP', 'Cloud Workload Security'],
                    'tags' => ['cwpp', 'workload-protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'In a cloud-native architecture, the "blast radius" of a security incident is limited by:',
                'options' => [
                    'Using a single large database',
                    'Microservices isolation and segmentation',
                    'Centralizing all authentication',
                    'Avoiding automation'
                ],
                'correct_options' => ['Microservices isolation and segmentation'],
                'justifications' => [
                    'Incorrect. Monolithic databases increase blast radius.',
                    'Correct! Microservices architecture limits breach impact through isolation.',
                    'Incorrect. Centralization creates single points of failure.',
                    'Incorrect. Automation helps contain incidents.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Cloud Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Blast Radius', 'Microservices Security'],
                    'tags' => ['blast-radius', 'microservices'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud Security Posture Management (CSPM) tools primarily help with:',
                'options' => [
                    'Data encryption',
                    'Misconfiguration detection and compliance monitoring',
                    'Application development',
                    'Cost optimization only'
                ],
                'correct_options' => ['Misconfiguration detection and compliance monitoring'],
                'justifications' => [
                    'Incorrect. CSPM focuses on configuration, not encryption.',
                    'Correct! CSPM continuously monitors cloud configurations for security risks and compliance.',
                    'Incorrect. CSPM is for security monitoring, not development.',
                    'Incorrect. While it may help costs, security is the primary focus.'
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Cloud Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['CSPM', 'Cloud Configuration'],
                    'tags' => ['cspm', 'misconfiguration'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            {
                'type_id' => $mcqType->id,
                'content' => 'The "confused deputy" problem in cloud environments occurs when:',
                'options' => [
                    'Users forget their passwords',
                    'A service with elevated privileges is tricked into misusing them',
                    'Network connectivity fails',
                    'Encryption keys are lost'
                ],
                'correct_options' => ['A service with elevated privileges is tricked into misusing them'],
                'justifications' => [
                    'Incorrect. This is an authentication issue, not confused deputy.',
                    'Correct! Confused deputy occurs when a privileged service is manipulated to access resources on behalf of an attacker.',
                    'Incorrect. Network issues are availability problems.',
                    'Incorrect. Key loss is a key management issue.'
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Cloud Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Confused Deputy', 'Cloud IAM'],
                    'tags' => ['confused-deputy', 'privilege-escalation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            // Container Security (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Container escape vulnerabilities are MOST effectively prevented by:',
                'options' => [
                    'Using the latest container images',
                    'Runtime security and kernel hardening',
                    'Network segmentation only',
                    'Avoiding containers entirely'
                ],
                'correct_options' => ['Runtime security and kernel hardening'],
                'justifications' => [
                    'Incorrect. Image currency doesn\'t prevent runtime escapes.',
                    'Correct! Runtime protection and kernel security features like SELinux/AppArmor prevent container escapes.',
                    'Incorrect. Network segmentation doesn\'t prevent local escapes.',
                    'Incorrect. This eliminates container benefits.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Containerization',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Container Escape', 'Runtime Security'],
                    'tags' => ['container-escape', 'runtime-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Container image signing provides:',
                'options' => [
                    'Encryption of container contents',
                    'Verification of image integrity and source',
                    'Automatic vulnerability patching',
                    'Network isolation'
                ],
                'correct_options' => ['Verification of image integrity and source'],
                'justifications' => [
                    'Incorrect. Signing provides authenticity, not confidentiality.',
                    'Correct! Image signing ensures the container hasn\'t been tampered with and comes from a trusted source.',
                    'Incorrect. Signing doesn\'t patch vulnerabilities.',
                    'Incorrect. Signing is about trust, not isolation.'
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Containerization',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Container Signing', 'Image Security'],
                    'tags' => ['image-signing', 'container-trust'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The principle of least privilege in Kubernetes is implemented through:',
                'options' => [
                    'Running all pods as root',
                    'Role-Based Access Control (RBAC) and Pod Security Policies',
                    'Using a single service account',
                    'Disabling all security features'
                ],
                'correct_options' => ['Role-Based Access Control (RBAC) and Pod Security Policies'],
                'justifications' => [
                    'Incorrect. Root access violates least privilege.',
                    'Correct! RBAC and PSPs enforce granular permissions for users and pods.',
                    'Incorrect. Single service account provides no granularity.',
                    'Incorrect. This eliminates security entirely.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Containerization',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Kubernetes RBAC', 'Pod Security'],
                    'tags' => ['kubernetes', 'least-privilege'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Container registries should be protected with:',
                'options' => [
                    'Public access for convenience',
                    'Authentication, vulnerability scanning, and access controls',
                    'Firewall rules only',
                    'Physical security only'
                ],
                'correct_options' => ['Authentication, vulnerability scanning, and access controls'],
                'justifications' => [
                    'Incorrect. Public access exposes sensitive images.',
                    'Correct! Registries need authentication, scanning for vulnerabilities, and granular access control.',
                    'Incorrect. Firewalls alone are insufficient.',
                    'Incorrect. Container registries are typically cloud-based.'
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Containerization',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Container Registry', 'Registry Security'],
                    'tags' => ['container-registry', 'access-control'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Sidecar containers in a service mesh architecture are used for:',
                'options' => [
                    'Additional application logic',
                    'Security functions like mTLS and policy enforcement',
                    'Database connections only',
                    'User interface rendering'
                ],
                'correct_options' => ['Security functions like mTLS and policy enforcement'],
                'justifications' => [
                    'Incorrect. Sidecars handle infrastructure concerns, not business logic.',
                    'Correct! Sidecar proxies provide security features transparently to applications.',
                    'Incorrect. Sidecars handle more than just database connections.',
                    'Incorrect. UI is not a sidecar function.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Containerization',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Service Mesh', 'Sidecar Pattern'],
                    'tags' => ['service-mesh', 'sidecar-proxy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Container drift occurs when:',
                'options' => [
                    'Containers move between hosts',
                    'Running containers diverge from their original image',
                    'Network latency increases',
                    'Storage fills up'
                ],
                'correct_options' => ['Running containers diverge from their original image'],
                'justifications' => [
                    'Incorrect. Host movement is orchestration, not drift.',
                    'Correct! Drift happens when runtime changes make containers differ from their immutable image.',
                    'Incorrect. Latency is a performance issue.',
                    'Incorrect. Storage is a capacity issue.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Containerization',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Container Drift', 'Immutability'],
                    'tags' => ['container-drift', 'immutable-infrastructure'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Admission controllers in Kubernetes can enforce:',
                'options' => [
                    'Network routing rules',
                    'Security policies before objects are created',
                    'Storage quotas only',
                    'User authentication only'
                ],
                'correct_options' => ['Security policies before objects are created'],
                'justifications' => [
                    'Incorrect. Network routing is handled by other components.',
                    'Correct! Admission controllers validate and mutate objects before they\'re persisted.',
                    'Incorrect. They enforce many policies beyond quotas.',
                    'Incorrect. Authentication happens before admission control.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Containerization',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Admission Controllers', 'Kubernetes Security'],
                    'tags' => ['admission-control', 'policy-enforcement'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Container secrets management best practice is to:',
                'options' => [
                    'Embed secrets in container images',
                    'Use external secret management services',
                    'Store secrets in environment variables only',
                    'Share secrets between all containers'
                ],
                'correct_options' => ['Use external secret management services'],
                'justifications' => [
                    'Incorrect. Embedded secrets are exposed to anyone with image access.',
                    'Correct! External services like Vault provide secure, auditable secret management.',
                    'Incorrect. Environment variables can be exposed in logs and process listings.',
                    'Incorrect. Secrets should be scoped to least privilege.'
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Containerization',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Secrets Management', 'Container Security'],
                    'tags' => ['secrets-management', 'container-secrets'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Container network policies should follow the principle of:',
                'options' => [
                    'Allow all traffic by default',
                    'Zero trust with explicit allow rules',
                    'Block all internal traffic',
                    'Trust all container traffic'
                ],
                'correct_options' => ['Zero trust with explicit allow rules'],
                'justifications' => [
                    'Incorrect. Default allow violates security principles.',
                    'Correct! Zero trust means denying all traffic except explicitly allowed connections.',
                    'Incorrect. Some internal traffic is necessary for operation.',
                    'Incorrect. Container traffic shouldn\'t be implicitly trusted.'
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Containerization',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Network Policies', 'Zero Trust'],
                    'tags' => ['network-policies', 'zero-trust'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Runtime application self-protection (RASP) in containers provides:',
                'options' => [
                    'Only static code analysis',
                    'Real-time attack detection and prevention within the application',
                    'Network firewall capabilities',
                    'Container orchestration'
                ],
                'correct_options' => ['Real-time attack detection and prevention within the application'],
                'justifications' => [
                    'Incorrect. RASP operates at runtime, not statically.',
                    'Correct! RASP embeds security within applications to detect and block attacks in real-time.',
                    'Incorrect. RASP focuses on application-layer, not network.',
                    'Incorrect. RASP is security, not orchestration.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Containerization',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['RASP', 'Runtime Protection'],
                    'tags' => ['rasp', 'runtime-protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            // Microservices Security (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'API gateway security in microservices architecture should include:',
                'options' => [
                    'Pass-through authentication only',
                    'Rate limiting, authentication, and threat protection',
                    'Load balancing only',
                    'No security controls'
                ],
                'correct_options' => ['Rate limiting, authentication, and threat protection'],
                'justifications' => [
                    'Incorrect. Gateways should actively enforce security.',
                    'Correct! API gateways are critical security enforcement points requiring comprehensive controls.',
                    'Incorrect. Security is as important as load balancing.',
                    'Incorrect. Gateways are ideal security control points.'
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Microservices',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['API Gateway Security', 'Microservices'],
                    'tags' => ['api-gateway', 'microservices-security'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Service-to-service authentication in microservices is BEST implemented using:',
                'options' => [
                    'Shared API keys',
                    'Mutual TLS (mTLS) with certificate rotation',
                    'Username/password for each service',
                    'No authentication between services'
                ],
                'correct_options' => ['Mutual TLS (mTLS) with certificate rotation'],
                'justifications' => [
                    'Incorrect. Shared keys create security risks.',
                    'Correct! mTLS provides strong mutual authentication with automated certificate management.',
                    'Incorrect. Password management doesn\'t scale.',
                    'Incorrect. Internal authentication is critical.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Microservices',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['mTLS', 'Service Authentication'],
                    'tags' => ['mtls', 'service-authentication'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Circuit breakers in microservices help prevent:',
                'options' => [
                    'Unauthorized access',
                    'Cascading failures and resource exhaustion',
                    'Data encryption',
                    'Code injection'
                ],
                'correct_options' => ['Cascading failures and resource exhaustion'],
                'justifications' => [
                    'Incorrect. Circuit breakers handle availability, not access control.',
                    'Correct! Circuit breakers prevent failed services from overwhelming the system.',
                    'Incorrect. Encryption is a separate concern.',
                    'Incorrect. Input validation prevents injection.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Microservices',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Circuit Breaker Pattern', 'Resilience'],
                    'tags' => ['circuit-breaker', 'resilience'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Distributed tracing in microservices is essential for:',
                'options' => [
                    'Code compilation',
                    'Security incident investigation and performance analysis',
                    'Database design',
                    'User interface design'
                ],
                'correct_options' => ['Security incident investigation and performance analysis'],
                'justifications' => [
                    'Incorrect. Tracing is runtime, not compile-time.',
                    'Correct! Distributed tracing helps track requests across services for security and performance.',
                    'Incorrect. Tracing doesn\'t design databases.',
                    'Incorrect. UI is not related to tracing.'
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Microservices',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Distributed Tracing', 'Observability'],
                    'tags' => ['distributed-tracing', 'observability'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The "bulkhead" pattern in microservices security refers to:',
                'options' => [
                    'Waterproofing servers',
                    'Isolating resources to prevent total system failure',
                    'Bulk data processing',
                    'Physical security barriers'
                ],
                'correct_options' => ['Isolating resources to prevent total system failure'],
                'justifications' => [
                    'Incorrect. It\'s a metaphor, not literal.',
                    'Correct! Like ship bulkheads, this pattern isolates failures to prevent system-wide impact.',
                    'Incorrect. Not about data volume.',
                    'Incorrect. It\'s a logical, not physical pattern.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Microservices',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Bulkhead Pattern', 'Fault Isolation'],
                    'tags' => ['bulkhead-pattern', 'fault-isolation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Service mesh security features typically include all EXCEPT:',
                'options' => [
                    'Automatic mTLS between services',
                    'Fine-grained access policies',
                    'Source code vulnerability scanning',
                    'Traffic encryption and authentication'
                ],
                'correct_options' => ['Source code vulnerability scanning'],
                'justifications' => [
                    'Incorrect. mTLS is a core service mesh feature.',
                    'Incorrect. Policy enforcement is fundamental to service mesh.',
                    'Correct! Service mesh handles runtime security, not static code analysis.',
                    'Incorrect. Traffic security is a primary function.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Microservices',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Service Mesh', 'Runtime Security'],
                    'tags' => ['service-mesh', 'features'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Microservices authentication tokens should be:',
                'options' => [
                    'Long-lived for convenience',
                    'Short-lived with automatic renewal',
                    'Shared across all services',
                    'Stored in source code'
                ],
                'correct_options' => ['Short-lived with automatic renewal'],
                'justifications' => [
                    'Incorrect. Long-lived tokens increase breach impact.',
                    'Correct! Short-lived tokens limit exposure while automatic renewal maintains usability.',
                    'Incorrect. Token sharing violates least privilege.',
                    'Incorrect. Source code storage exposes secrets.'
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Microservices',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Token Management', 'Authentication'],
                    'tags' => ['token-lifecycle', 'authentication'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Chaos engineering in microservices helps identify:',
                'options' => [
                    'Only performance issues',
                    'Security vulnerabilities through controlled failure injection',
                    'User interface problems',
                    'Documentation gaps'
                ],
                'correct_options' => ['Security vulnerabilities through controlled failure injection'],
                'justifications' => [
                    'Incorrect. Chaos engineering reveals various issues.',
                    'Correct! Controlled failures expose security weaknesses in error handling and failover.',
                    'Incorrect. UI testing is separate from chaos engineering.',
                    'Incorrect. Documentation isn\'t the focus.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Microservices',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Chaos Engineering', 'Security Testing'],
                    'tags' => ['chaos-engineering', 'security-testing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'API versioning in microservices is important for security because it:',
                'options' => [
                    'Makes APIs faster',
                    'Enables deprecation of insecure endpoints',
                    'Reduces storage needs',
                    'Eliminates the need for authentication'
                ],
                'correct_options' => ['Enables deprecation of insecure endpoints'],
                'justifications' => [
                    'Incorrect. Versioning doesn\'t inherently improve performance.',
                    'Correct! Versioning allows gradual migration away from vulnerable or outdated APIs.',
                    'Incorrect. Versioning typically increases storage.',
                    'Incorrect. Authentication remains necessary.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Microservices',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['API Versioning', 'Deprecation Strategy'],
                    'tags' => ['api-versioning', 'deprecation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Saga pattern implementation in microservices must consider:',
                'options' => [
                    'Only happy path scenarios',
                    'Compensating transactions for security rollbacks',
                    'Single database transactions',
                    'Synchronous communication only'
                ],
                'correct_options' => ['Compensating transactions for security rollbacks'],
                'justifications' => [
                    'Incorrect. Security must consider failure scenarios.',
                    'Correct! Sagas need compensating transactions to undo partially completed operations securely.',
                    'Incorrect. Sagas span multiple services and databases.',
                    'Incorrect. Sagas often use asynchronous messaging.'
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Microservices',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Saga Pattern', 'Distributed Transactions'],
                    'tags' => ['saga-pattern', 'compensation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            // Zero Trust Architecture (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Zero Trust Architecture fundamentally assumes:',
                'options' => [
                    'Internal networks are secure',
                    'No implicit trust based on network location',
                    'Perimeter security is sufficient',
                    'Users are always trustworthy'
                ],
                'correct_options' => ['No implicit trust based on network location'],
                'justifications' => [
                    'Incorrect. Zero Trust assumes no network is secure.',
                    'Correct! Zero Trust eliminates trust based on network location, requiring continuous verification.',
                    'Incorrect. Zero Trust moves beyond perimeter-only security.',
                    'Incorrect. Zero Trust continuously verifies all users.'
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Zero Trust',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Zero Trust Architecture', 'NIST SP 800-207'],
                    'tags' => ['zero-trust', 'architecture-principles'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Microsegmentation in Zero Trust differs from traditional segmentation by:',
                'options' => [
                    'Using larger network segments',
                    'Creating granular, identity-based segments',
                    'Relying on physical separation',
                    'Eliminating all network controls'
                ],
                'correct_options' => ['Creating granular, identity-based segments'],
                'justifications' => [
                    'Incorrect. Microsegmentation creates smaller, not larger segments.',
                    'Correct! Microsegmentation uses identity and context for fine-grained access control.',
                    'Incorrect. It\'s logical, not physical segmentation.',
                    'Incorrect. It enhances, not eliminates controls.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Zero Trust',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Microsegmentation', 'Zero Trust Networks'],
                    'tags' => ['microsegmentation', 'identity-based'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Policy Decision Points (PDPs) in Zero Trust architecture:',
                'options' => [
                    'Only check user passwords',
                    'Evaluate multiple context factors for access decisions',
                    'Grant permanent access rights',
                    'Operate independently of Policy Enforcement Points'
                ],
                'correct_options' => ['Evaluate multiple context factors for access decisions'],
                'justifications' => [
                    'Incorrect. PDPs consider many factors beyond passwords.',
                    'Correct! PDPs analyze user identity, device health, location, and more for decisions.',
                    'Incorrect. Zero Trust uses dynamic, not permanent access.',
                    'Incorrect. PDPs work closely with PEPs.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Zero Trust',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Policy Decision Points', 'Zero Trust Components'],
                    'tags' => ['pdp', 'access-decisions'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            },

            [
                'type_id' => $mcqType->id,
                'content' => 'Continuous verification in Zero Trust means:',
                'options' => [
                    'One-time authentication at login',
                    'Ongoing assessment of trust throughout the session',
                    'Annual security reviews',
                    'Trusting users after initial verification'
                ],
                'correct_options' => ['Ongoing assessment of trust throughout the session'],
                'justifications' => [
                    'Incorrect. One-time checks violate Zero Trust principles.',
                    'Correct! Trust is continuously evaluated based on changing conditions and behaviors.',
                    'Incorrect. Annual reviews are too infrequent.',
                    'Incorrect. Zero Trust never assumes ongoing trust.'
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Zero Trust',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Continuous Verification', 'Dynamic Trust'],
                    'tags' => ['continuous-verification', 'dynamic-trust'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            },

            [
                'type_id' => $mcqType->id,
                'content' => 'Software-Defined Perimeter (SDP) implements Zero Trust by:',
                'options' => [
                    'Creating static VPN tunnels',
                    'Establishing dynamic, encrypted micro-tunnels per session',
                    'Removing all network boundaries',
                    'Using traditional firewalls'
                ],
                'correct_options' => ['Establishing dynamic, encrypted micro-tunnels per session'],
                'justifications' => [
                    'Incorrect. Static tunnels don\'t align with Zero Trust dynamism.',
                    'Correct! SDP creates ephemeral, encrypted connections based on verified identity.',
                    'Incorrect. SDP creates logical boundaries.',
                    'Incorrect. SDP replaces traditional perimeter approaches.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Zero Trust',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Software-Defined Perimeter', 'Dynamic Connectivity'],
                    'tags' => ['sdp', 'micro-tunnels'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            },

            [
                'type_id' => $mcqType->id,
                'content' => 'Device trust in Zero Trust architecture is established through:',
                'options' => [
                    'MAC address filtering',
                    'Device attestation, health checks, and compliance validation',
                    'Physical location only',
                    'User assertion of device ownership'
                ],
                'correct_options' => ['Device attestation, health checks, and compliance validation'],
                'justifications' => [
                    'Incorrect. MAC addresses are easily spoofed.',
                    'Correct! Comprehensive device validation ensures only trusted, compliant devices access resources.',
                    'Incorrect. Location alone doesn\'t establish trust.',
                    'Incorrect. User claims aren\'t sufficient verification.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Zero Trust',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Device Trust', 'Endpoint Validation'],
                    'tags' => ['device-trust', 'attestation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            },

            [
                'type_id' => $mcqType->id,
                'content' => 'The Policy Engine in Zero Trust architecture must:',
                'options' => [
                    'Make static access decisions',
                    'Incorporate real-time threat intelligence and context',
                    'Trust all internal requests',
                    'Operate without logging'
                ],
                'correct_options' => ['Incorporate real-time threat intelligence and context'],
                'justifications' => [
                    'Incorrect. Decisions must be dynamic.',
                    'Correct! Policy engines use current threat data and context for informed decisions.',
                    'Incorrect. No requests are implicitly trusted.',
                    'Incorrect. Comprehensive logging is essential.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Zero Trust',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Policy Engine', 'Threat Intelligence'],
                    'tags' => ['policy-engine', 'threat-intelligence'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            },

            [
                'type_id' => $mcqType->id,
                'content' => 'Lateral movement prevention in Zero Trust is achieved through:',
                'options' => [
                    'Strong perimeter defenses',
                    'Microsegmentation and continuous authorization',
                    'Antivirus software only',
                    'Network address translation'
                ],
                'correct_options' => ['Microsegmentation and continuous authorization'],
                'justifications' => [
                    'Incorrect. Perimeter defenses don\'t prevent internal movement.',
                    'Correct! Fine-grained segmentation and ongoing authorization checks prevent lateral spread.',
                    'Incorrect. AV alone doesn\'t prevent movement.',
                    'Incorrect. NAT doesn\'t prevent lateral movement.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Zero Trust',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Lateral Movement', 'Microsegmentation'],
                    'tags' => ['lateral-movement', 'prevention'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            },

            [
                'type_id' => $mcqType->id,
                'content' => 'Zero Trust Network Access (ZTNA) differs from VPN by:',
                'options' => [
                    'Providing network-level access',
                    'Granting application-specific access without network exposure',
                    'Requiring no authentication',
                    'Using weaker encryption'
                ],
                'correct_options' => ['Granting application-specific access without network exposure'],
                'justifications' => [
                    'Incorrect. ZTNA provides application, not network access.',
                    'Correct! ZTNA grants access to specific applications without exposing the network.',
                    'Incorrect. ZTNA requires strong authentication.',
                    'Incorrect. ZTNA uses strong encryption.'
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Zero Trust',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['ZTNA', 'VPN Comparison'],
                    'tags' => ['ztna', 'application-access'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            },

            [
                'type_id' => $mcqType->id,
                'content' => 'Identity and Access Management (IAM) in Zero Trust must support:',
                'options' => [
                    'Password-only authentication',
                    'Risk-based adaptive authentication',
                    'Annual password changes',
                    'Shared accounts for efficiency'
                ],
                'correct_options' => ['Risk-based adaptive authentication'],
                'justifications' => [
                    'Incorrect. Multi-factor authentication is essential.',
                    'Correct! Adaptive authentication adjusts requirements based on risk context.',
                    'Incorrect. This is outdated password policy.',
                    'Incorrect. Shared accounts violate Zero Trust principles.'
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Zero Trust',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Zero Trust IAM', 'Adaptive Authentication'],
                    'tags' => ['iam', 'adaptive-authentication'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ]
        ];

        // Insert questions in batches
        $chunks = array_chunk($questions, 50);
        foreach ($chunks as $chunk) {
            Question::insert($chunk);
        }
        
        $this->command->info('Successfully seeded ' . count($questions) . ' D3L3 Cloud Architecture draft questions.');
    }
}