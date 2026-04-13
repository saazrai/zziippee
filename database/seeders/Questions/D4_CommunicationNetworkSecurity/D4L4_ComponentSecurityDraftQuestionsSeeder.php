<?php

namespace Database\Seeders\Questions\D4_CommunicationNetworkSecurity;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D4L4_ComponentSecurityDraftQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D4L4 Component Security Draft Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Zero Trust Components (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Zero Trust Network Access (ZTNA) differs from VPN by:',
                'options' => [
                    'Providing network-level access',
                    'Granting application-specific access based on identity',
                    'Using weaker encryption',
                    'Requiring no authentication',
                ],
                'correct_options' => ['Granting application-specific access based on identity'],
                'justifications' => [
                    'Incorrect. ZTNA provides application, not network access.',
                    'Correct! ZTNA grants access to specific applications after verifying identity and context.',
                    'Incorrect. ZTNA uses strong encryption.',
                    'Incorrect. ZTNA requires continuous authentication.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Zero Trust Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['ZTNA', 'Zero Trust'],
                    'tags' => ['ztna', 'zero-trust'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Policy Decision Points (PDP) in Zero Trust architecture:',
                'options' => [
                    'Execute security policies',
                    'Make access decisions based on policies and context',
                    'Store user passwords',
                    'Monitor network traffic',
                ],
                'correct_options' => ['Make access decisions based on policies and context'],
                'justifications' => [
                    'Incorrect. PEPs (Policy Enforcement Points) execute decisions.',
                    'Correct! PDPs evaluate policies against current context to make access decisions.',
                    'Incorrect. PDPs make decisions, not store credentials.',
                    'Incorrect. Monitoring is separate from decision-making.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Zero Trust Components',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['PDP', 'Policy Engine'],
                    'tags' => ['pdp', 'policy-decision'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Policy Enforcement Points (PEP) in Zero Trust:',
                'options' => [
                    'Create security policies',
                    'Enforce access decisions at the resource',
                    'Authenticate users only',
                    'Generate reports',
                ],
                'correct_options' => ['Enforce access decisions at the resource'],
                'justifications' => [
                    'Incorrect. Policy creation is administrative.',
                    'Correct! PEPs act as gatekeepers, enforcing PDP decisions at resource access points.',
                    'Incorrect. PEPs enforce comprehensive decisions.',
                    'Incorrect. Reporting is a separate function.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Zero Trust Components',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['PEP', 'Policy Enforcement'],
                    'tags' => ['pep', 'policy-enforcement'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Continuous verification in Zero Trust means:',
                'options' => [
                    'One-time authentication at login',
                    'Ongoing assessment of trust throughout the session',
                    'Daily password changes',
                    'Annual security reviews',
                ],
                'correct_options' => ['Ongoing assessment of trust throughout the session'],
                'justifications' => [
                    'Incorrect. Zero Trust requires continuous, not one-time verification.',
                    'Correct! Trust is continuously evaluated based on behavior, context, and risk.',
                    'Incorrect. Password rotation is separate from continuous verification.',
                    'Incorrect. Continuous means real-time, not annual.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Zero Trust Principles',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Continuous Verification', 'Trust Assessment'],
                    'tags' => ['continuous-verification', 'zero-trust'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Software-Defined Perimeter (SDP) creates:',
                'options' => [
                    'Physical network boundaries',
                    'Dynamic, encrypted micro-tunnels per session',
                    'Permanent VPN connections',
                    'Public access points',
                ],
                'correct_options' => ['Dynamic, encrypted micro-tunnels per session'],
                'justifications' => [
                    'Incorrect. SDP creates logical, not physical boundaries.',
                    'Correct! SDP establishes encrypted, application-specific tunnels after authentication.',
                    'Incorrect. SDP connections are dynamic and ephemeral.',
                    'Incorrect. SDP hides resources from public view.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'SDP Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['SDP', 'Dynamic Perimeter'],
                    'tags' => ['sdp', 'micro-tunnels'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Identity-based microsegmentation differs from network segmentation by:',
                'options' => [
                    'Using VLANs only',
                    'Applying policies based on workload identity',
                    'Requiring more switches',
                    'Providing less security',
                ],
                'correct_options' => ['Applying policies based on workload identity'],
                'justifications' => [
                    'Incorrect. Identity-based goes beyond network constructs.',
                    'Correct! Policies follow workload identity regardless of network location.',
                    'Incorrect. Software-defined, not hardware-dependent.',
                    'Incorrect. Provides more granular security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Microsegmentation',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Identity Microsegmentation', 'Workload Protection'],
                    'tags' => ['microsegmentation', 'identity-based'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Trust scoring in Zero Trust environments considers:',
                'options' => [
                    'Username only',
                    'Multiple factors including device, location, and behavior',
                    'Time of day only',
                    'Network speed',
                ],
                'correct_options' => ['Multiple factors including device, location, and behavior'],
                'justifications' => [
                    'Incorrect. Username alone is insufficient.',
                    'Correct! Trust scores aggregate multiple contextual factors for risk assessment.',
                    'Incorrect. Time is one factor among many.',
                    'Incorrect. Performance metrics aren\'t trust factors.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Trust Scoring',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Trust Scoring', 'Risk Assessment'],
                    'tags' => ['trust-score', 'risk-based'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Zero Trust proxy architecture intercepts:',
                'options' => [
                    'Only web traffic',
                    'All application traffic for inspection and policy enforcement',
                    'Email only',
                    'Nothing - it\'s transparent',
                ],
                'correct_options' => ['All application traffic for inspection and policy enforcement'],
                'justifications' => [
                    'Incorrect. Covers all applications, not just web.',
                    'Correct! Zero Trust proxies inspect all traffic to enforce granular policies.',
                    'Incorrect. All applications, not just email.',
                    'Incorrect. Active inspection is core to Zero Trust.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Zero Trust Proxy',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Zero Trust Proxy', 'Traffic Inspection'],
                    'tags' => ['zt-proxy', 'traffic-inspection'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Device trust in Zero Trust requires:',
                'options' => [
                    'Company-owned devices only',
                    'Device health attestation and compliance checks',
                    'No device checks',
                    'MAC address registration',
                ],
                'correct_options' => ['Device health attestation and compliance checks'],
                'justifications' => [
                    'Incorrect. BYOD can be supported with proper controls.',
                    'Correct! Devices must prove health status and compliance before access.',
                    'Incorrect. Device verification is essential.',
                    'Incorrect. MAC addresses are easily spoofed.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Device Trust',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Device Trust', 'Health Attestation'],
                    'tags' => ['device-trust', 'attestation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Lateral movement prevention in Zero Trust uses:',
                'options' => [
                    'Flat network design',
                    'Granular segmentation and least privilege access',
                    'Shared credentials',
                    'Open communication between all systems',
                ],
                'correct_options' => ['Granular segmentation and least privilege access'],
                'justifications' => [
                    'Incorrect. Flat networks enable lateral movement.',
                    'Correct! Microsegmentation and minimal access rights prevent attacker movement.',
                    'Incorrect. Shared credentials enable lateral movement.',
                    'Incorrect. Open communication facilitates attacks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Lateral Movement Prevention',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Lateral Movement', 'Attack Prevention'],
                    'tags' => ['lateral-movement', 'segmentation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Container Network Security (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Container runtime security should include:',
                'options' => [
                    'Running containers as root',
                    'Implementing security profiles like AppArmor/SELinux',
                    'Disabling all security features',
                    'Using privileged containers by default',
                ],
                'correct_options' => ['Implementing security profiles like AppArmor/SELinux'],
                'justifications' => [
                    'Incorrect. Root access increases risk.',
                    'Correct! Security profiles provide mandatory access control for containers.',
                    'Incorrect. Security features are essential.',
                    'Incorrect. Privileged containers should be avoided.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Container Runtime Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Container Security', 'Runtime Protection'],
                    'tags' => ['container-runtime', 'apparmor', 'selinux'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Pod Security Standards in Kubernetes define:',
                'options' => [
                    'Network speeds',
                    'Three policy levels: Privileged, Baseline, and Restricted',
                    'Storage quotas only',
                    'User interfaces',
                ],
                'correct_options' => ['Three policy levels: Privileged, Baseline, and Restricted'],
                'justifications' => [
                    'Incorrect. PSS addresses security, not performance.',
                    'Correct! PSS provides graduated security policies from permissive to highly restrictive.',
                    'Incorrect. PSS covers comprehensive security controls.',
                    'Incorrect. PSS is about security policies.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Kubernetes Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Pod Security Standards', 'K8s Security'],
                    'tags' => ['pss', 'kubernetes-security'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Container image scanning should occur:',
                'options' => [
                    'Only in production',
                    'Throughout CI/CD pipeline and runtime',
                    'Once per year',
                    'Never - containers are secure',
                ],
                'correct_options' => ['Throughout CI/CD pipeline and runtime'],
                'justifications' => [
                    'Incorrect. Scanning should start early in development.',
                    'Correct! Continuous scanning catches vulnerabilities at build, deploy, and runtime.',
                    'Incorrect. Continuous scanning is needed.',
                    'Incorrect. Containers can have vulnerabilities.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Container Scanning',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Image Scanning', 'Vulnerability Management'],
                    'tags' => ['container-scanning', 'cicd-security'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Sidecar containers in security context typically provide:',
                'options' => [
                    'Additional application features',
                    'Security functions like logging, monitoring, or encryption',
                    'User interfaces',
                    'Database connections',
                ],
                'correct_options' => ['Security functions like logging, monitoring, or encryption'],
                'justifications' => [
                    'Incorrect. Security sidecars focus on protection.',
                    'Correct! Security sidecars add security capabilities without modifying the main container.',
                    'Incorrect. UI is typically not a sidecar function.',
                    'Incorrect. Security, not data connectivity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Sidecar Pattern',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Sidecar Pattern', 'Container Architecture'],
                    'tags' => ['sidecar', 'container-patterns'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Admission controllers in Kubernetes can:',
                'options' => [
                    'Only log events',
                    'Modify or reject resource creation requests',
                    'Manage storage only',
                    'Control user interfaces',
                ],
                'correct_options' => ['Modify or reject resource creation requests'],
                'justifications' => [
                    'Incorrect. They actively intervene in resource creation.',
                    'Correct! Admission controllers intercept API requests to enforce policies before resource creation.',
                    'Incorrect. They handle all resource types.',
                    'Incorrect. They work at API level, not UI.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Admission Control',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Admission Controllers', 'Policy Enforcement'],
                    'tags' => ['admission-control', 'kubernetes'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Container breakout attacks are prevented by:',
                'options' => [
                    'Using latest base images only',
                    'Proper isolation, security profiles, and avoiding privileged mode',
                    'Network policies alone',
                    'Monitoring only',
                ],
                'correct_options' => ['Proper isolation, security profiles, and avoiding privileged mode'],
                'justifications' => [
                    'Incorrect. Base images don\'t prevent runtime attacks.',
                    'Correct! Multiple controls including proper isolation and restricted privileges prevent escapes.',
                    'Incorrect. Network policies don\'t prevent container escape.',
                    'Incorrect. Prevention requires active controls.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Container Isolation',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Container Breakout', 'Isolation Controls'],
                    'tags' => ['container-escape', 'isolation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Init containers in Kubernetes security are used for:',
                'options' => [
                    'Running the main application',
                    'Pre-flight security checks and setup before main containers',
                    'Logging only',
                    'User authentication only',
                ],
                'correct_options' => ['Pre-flight security checks and setup before main containers'],
                'justifications' => [
                    'Incorrect. Init containers run before main containers.',
                    'Correct! Init containers perform setup tasks like security validation before main container starts.',
                    'Incorrect. They can perform various security tasks.',
                    'Incorrect. Broader security functions possible.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Init Containers',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Init Containers', 'Security Setup'],
                    'tags' => ['init-containers', 'kubernetes'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Distroless container images improve security by:',
                'options' => [
                    'Including all possible tools',
                    'Removing everything except application runtime dependencies',
                    'Using older versions',
                    'Disabling all security',
                ],
                'correct_options' => ['Removing everything except application runtime dependencies'],
                'justifications' => [
                    'Incorrect. Distroless removes unnecessary tools.',
                    'Correct! Distroless images minimize attack surface by excluding OS packages, shells, and utilities.',
                    'Incorrect. Uses current, minimal components.',
                    'Incorrect. Enhances security through minimization.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Container Hardening',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Distroless Images', 'Container Minimization'],
                    'tags' => ['distroless', 'container-hardening'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Pod Security Policies (deprecated) are replaced by:',
                'options' => [
                    'Network Policies',
                    'Pod Security Standards and admission controllers',
                    'Nothing - no replacement',
                    'RBAC only',
                ],
                'correct_options' => ['Pod Security Standards and admission controllers'],
                'justifications' => [
                    'Incorrect. Network Policies serve different purpose.',
                    'Correct! PSS with admission controllers provide more flexible pod security enforcement.',
                    'Incorrect. PSP functionality is replaced.',
                    'Incorrect. RBAC alone doesn\'t replace PSP.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'Kubernetes Evolution',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['PSP Deprecation', 'PSS Migration'],
                    'tags' => ['psp', 'pss', 'kubernetes'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Falco runtime security tool detects:',
                'options' => [
                    'Build-time vulnerabilities only',
                    'Anomalous runtime behavior in containers',
                    'Network speed issues',
                    'Storage capacity',
                ],
                'correct_options' => ['Anomalous runtime behavior in containers'],
                'justifications' => [
                    'Incorrect. Falco monitors runtime, not build.',
                    'Correct! Falco uses kernel-level monitoring to detect suspicious runtime activities.',
                    'Incorrect. Falco focuses on security, not performance.',
                    'Incorrect. Security behavior, not capacity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Runtime Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Falco', 'Runtime Detection'],
                    'tags' => ['falco', 'runtime-security'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // API Security Components (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'API gateways provide security through:',
                'options' => [
                    'Direct backend exposure',
                    'Centralized authentication, rate limiting, and threat protection',
                    'Faster processing only',
                    'Database connections',
                ],
                'correct_options' => ['Centralized authentication, rate limiting, and threat protection'],
                'justifications' => [
                    'Incorrect. Gateways hide backend services.',
                    'Correct! API gateways centralize security controls including auth, throttling, and WAF capabilities.',
                    'Incorrect. Security is primary, not just performance.',
                    'Incorrect. Gateways broker API calls, not data.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'API Gateway Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['API Gateway', 'Centralized Security'],
                    'tags' => ['api-gateway', 'api-security'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'OAuth 2.0 authorization code flow with PKCE prevents:',
                'options' => [
                    'All attacks',
                    'Authorization code interception attacks',
                    'Password requirements',
                    'API versioning issues',
                ],
                'correct_options' => ['Authorization code interception attacks'],
                'justifications' => [
                    'Incorrect. No single measure prevents all attacks.',
                    'Correct! PKCE adds code verifier/challenge to prevent code interception in public clients.',
                    'Incorrect. OAuth handles authorization, not passwords.',
                    'Incorrect. PKCE addresses security, not versioning.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'OAuth Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['OAuth 2.0', 'PKCE'],
                    'tags' => ['oauth', 'pkce', 'authorization'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'API rate limiting prevents:',
                'options' => [
                    'Authentication bypass',
                    'Denial of service and resource exhaustion',
                    'SQL injection',
                    'Cross-site scripting',
                ],
                'correct_options' => ['Denial of service and resource exhaustion'],
                'justifications' => [
                    'Incorrect. Rate limiting doesn\'t affect authentication.',
                    'Correct! Rate limiting prevents abuse by restricting request frequency per client.',
                    'Incorrect. Input validation prevents injection.',
                    'Incorrect. Output encoding prevents XSS.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'API Protection',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Rate Limiting', 'DoS Prevention'],
                    'tags' => ['rate-limiting', 'api-protection'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'JWT (JSON Web Token) security best practice includes:',
                'options' => [
                    'Using none algorithm',
                    'Short expiration times and proper signature verification',
                    'Storing sensitive data in payload',
                    'Sharing signing keys publicly',
                ],
                'correct_options' => ['Short expiration times and proper signature verification'],
                'justifications' => [
                    'Incorrect. None algorithm is a security vulnerability.',
                    'Correct! Short-lived tokens and signature validation prevent token abuse.',
                    'Incorrect. JWT payloads are not encrypted by default.',
                    'Incorrect. Signing keys must be protected.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'JWT Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['JWT', 'Token Security'],
                    'tags' => ['jwt', 'token-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'GraphQL security considerations include:',
                'options' => [
                    'Unlimited query depth is safe',
                    'Query complexity analysis and depth limiting',
                    'No authentication needed',
                    'Exposing all data by default',
                ],
                'correct_options' => ['Query complexity analysis and depth limiting'],
                'justifications' => [
                    'Incorrect. Unlimited depth enables DoS attacks.',
                    'Correct! GraphQL requires query analysis to prevent resource-intensive nested queries.',
                    'Incorrect. Authentication is essential.',
                    'Incorrect. Field-level authorization is needed.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'GraphQL Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['GraphQL', 'Query Security'],
                    'tags' => ['graphql', 'api-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'API versioning security benefit is:',
                'options' => [
                    'No security impact',
                    'Allowing security fixes without breaking clients',
                    'Slower performance',
                    'Increased complexity only',
                ],
                'correct_options' => ['Allowing security fixes without breaking clients'],
                'justifications' => [
                    'Incorrect. Versioning has security implications.',
                    'Correct! Versioning enables security updates while maintaining backward compatibility.',
                    'Incorrect. Performance impact is minimal.',
                    'Incorrect. Security benefit outweighs complexity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'API Versioning',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['API Versioning', 'Backward Compatibility'],
                    'tags' => ['api-versioning', 'security-updates'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'CORS (Cross-Origin Resource Sharing) headers should:',
                'options' => [
                    'Always use wildcard (*) for simplicity',
                    'Specifically list allowed origins',
                    'Be disabled for security',
                    'Only allow same origin',
                ],
                'correct_options' => ['Specifically list allowed origins'],
                'justifications' => [
                    'Incorrect. Wildcards expose APIs to any origin.',
                    'Correct! Explicit origin lists prevent unauthorized cross-origin access.',
                    'Incorrect. CORS enables legitimate cross-origin needs.',
                    'Incorrect. Some cross-origin access is legitimate.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'CORS Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['CORS', 'Cross-Origin Security'],
                    'tags' => ['cors', 'cross-origin'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'API security testing should include:',
                'options' => [
                    'Only positive test cases',
                    'Fuzzing, authentication bypass attempts, and injection testing',
                    'Performance testing only',
                    'UI testing only',
                ],
                'correct_options' => ['Fuzzing, authentication bypass attempts, and injection testing'],
                'justifications' => [
                    'Incorrect. Negative testing finds vulnerabilities.',
                    'Correct! Comprehensive API testing includes fuzzing, auth testing, and injection attempts.',
                    'Incorrect. Security testing is distinct from performance.',
                    'Incorrect. APIs typically don\'t have UIs.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'API Testing',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['API Security Testing', 'Penetration Testing'],
                    'tags' => ['api-testing', 'security-testing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Webhook security requires:',
                'options' => [
                    'No validation needed',
                    'Signature verification and HTTPS endpoints',
                    'HTTP is sufficient',
                    'Public endpoints without authentication',
                ],
                'correct_options' => ['Signature verification and HTTPS endpoints'],
                'justifications' => [
                    'Incorrect. Webhooks need validation.',
                    'Correct! Webhooks require HMAC signatures to verify sender and HTTPS for transport security.',
                    'Incorrect. HTTPS is essential for webhooks.',
                    'Incorrect. Webhooks need authentication.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Webhook Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Webhooks', 'HMAC Verification'],
                    'tags' => ['webhook-security', 'hmac'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'API gateway circuit breaker pattern:',
                'options' => [
                    'Increases electrical safety',
                    'Prevents cascading failures by failing fast',
                    'Slows down all requests',
                    'Requires manual intervention',
                ],
                'correct_options' => ['Prevents cascading failures by failing fast'],
                'justifications' => [
                    'Incorrect. It\'s a software pattern, not electrical.',
                    'Correct! Circuit breakers detect failures and prevent repeated calls to failing services.',
                    'Incorrect. Only affects calls to unhealthy services.',
                    'Incorrect. Automatically manages service health.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Resilience Patterns',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Circuit Breaker', 'Fault Tolerance'],
                    'tags' => ['circuit-breaker', 'resilience'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Network Security Appliances (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Next-Generation Firewalls (NGFW) differ from traditional firewalls by:',
                'options' => [
                    'Operating at network layer only',
                    'Providing application awareness and deep packet inspection',
                    'Being slower',
                    'Using only port-based rules',
                ],
                'correct_options' => ['Providing application awareness and deep packet inspection'],
                'justifications' => [
                    'Incorrect. NGFWs inspect up to application layer.',
                    'Correct! NGFWs identify applications regardless of port and inspect application content.',
                    'Incorrect. Modern NGFWs maintain high performance.',
                    'Incorrect. NGFWs go beyond port-based filtering.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'NGFW',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['NGFW', 'Deep Packet Inspection'],
                    'tags' => ['ngfw', 'firewall-evolution'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Web Application Firewall (WAF) primary function is:',
                'options' => [
                    'Network layer filtering',
                    'Protecting web applications from common attacks',
                    'Load balancing only',
                    'Database protection',
                ],
                'correct_options' => ['Protecting web applications from common attacks'],
                'justifications' => [
                    'Incorrect. WAF operates at application layer.',
                    'Correct! WAF protects against OWASP Top 10 attacks like SQL injection and XSS.',
                    'Incorrect. Security is primary, not load balancing.',
                    'Incorrect. Protects web app, not database directly.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'WAF',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['WAF', 'Web Application Security'],
                    'tags' => ['waf', 'application-security'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'IPS (Intrusion Prevention System) inline deployment means:',
                'options' => [
                    'Passive monitoring only',
                    'Active blocking of detected threats',
                    'Logging without action',
                    'Offline analysis',
                ],
                'correct_options' => ['Active blocking of detected threats'],
                'justifications' => [
                    'Incorrect. Inline means active intervention.',
                    'Correct! Inline IPS sits in traffic path and blocks detected attacks in real-time.',
                    'Incorrect. IPS takes preventive action.',
                    'Incorrect. Inline is real-time, not offline.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'IPS',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['IPS', 'Inline Security'],
                    'tags' => ['ips', 'intrusion-prevention'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'SSL/TLS inspection devices face the challenge of:',
                'options' => [
                    'Too much encryption',
                    'Certificate pinning and privacy concerns',
                    'Slow networks',
                    'Lack of encrypted traffic',
                ],
                'correct_options' => ['Certificate pinning and privacy concerns'],
                'justifications' => [
                    'Incorrect. Inspection handles encrypted traffic.',
                    'Correct! Certificate pinning prevents inspection and decryption raises privacy issues.',
                    'Incorrect. Modern devices handle line-rate inspection.',
                    'Incorrect. Encrypted traffic is increasing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'SSL/TLS Inspection',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['SSL Inspection', 'Certificate Pinning'],
                    'tags' => ['ssl-inspection', 'privacy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'DDoS mitigation appliances use which technique:',
                'options' => [
                    'Blocking all traffic',
                    'Traffic scrubbing and rate limiting',
                    'Increasing bandwidth only',
                    'Shutting down services',
                ],
                'correct_options' => ['Traffic scrubbing and rate limiting'],
                'justifications' => [
                    'Incorrect. Must allow legitimate traffic.',
                    'Correct! DDoS mitigation filters malicious traffic while allowing legitimate requests.',
                    'Incorrect. Bandwidth alone doesn\'t stop DDoS.',
                    'Incorrect. Goal is maintaining availability.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'DDoS Protection',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['DDoS Mitigation', 'Traffic Scrubbing'],
                    'tags' => ['ddos', 'traffic-scrubbing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Network TAP (Test Access Point) provides:',
                'options' => [
                    'Active traffic filtering',
                    'Passive, out-of-band traffic copy',
                    'Traffic acceleration',
                    'Load balancing',
                ],
                'correct_options' => ['Passive, out-of-band traffic copy'],
                'justifications' => [
                    'Incorrect. TAPs are passive devices.',
                    'Correct! TAPs provide exact copy of network traffic without affecting the flow.',
                    'Incorrect. TAPs don\'t modify traffic.',
                    'Incorrect. TAPs copy, not balance traffic.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Network TAP',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Network TAP', 'Traffic Monitoring'],
                    'tags' => ['network-tap', 'monitoring'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Network packet brokers (NPB) function to:',
                'options' => [
                    'Generate network traffic',
                    'Aggregate, filter, and distribute traffic to security tools',
                    'Block malicious traffic',
                    'Encrypt all traffic',
                ],
                'correct_options' => ['Aggregate, filter, and distribute traffic to security tools'],
                'justifications' => [
                    'Incorrect. NPBs manage existing traffic.',
                    'Correct! NPBs optimize traffic distribution to multiple security and monitoring tools.',
                    'Incorrect. NPBs distribute traffic for analysis.',
                    'Incorrect. NPBs broker traffic, not encrypt.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Network Packet Broker',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['NPB', 'Traffic Distribution'],
                    'tags' => ['npb', 'packet-broker'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Hardware Security Module (HSM) network appliances:',
                'options' => [
                    'Filter network traffic',
                    'Provide cryptographic key management and operations',
                    'Balance server load',
                    'Monitor bandwidth',
                ],
                'correct_options' => ['Provide cryptographic key management and operations'],
                'justifications' => [
                    'Incorrect. HSMs handle cryptography, not filtering.',
                    'Correct! Network HSMs provide high-speed cryptographic operations and secure key storage.',
                    'Incorrect. HSMs focus on cryptography.',
                    'Incorrect. HSMs manage keys, not bandwidth.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'HSM',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['HSM', 'Cryptographic Appliances'],
                    'tags' => ['hsm', 'cryptography'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Email security gateways prevent:',
                'options' => [
                    'All email delivery',
                    'Phishing, malware, and spam',
                    'Legitimate emails only',
                    'Network attacks',
                ],
                'correct_options' => ['Phishing, malware, and spam'],
                'justifications' => [
                    'Incorrect. Must allow legitimate email.',
                    'Correct! Email gateways filter malicious content while allowing legitimate communication.',
                    'Incorrect. They block malicious emails.',
                    'Incorrect. Focused on email-borne threats.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Email Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Email Gateway', 'Anti-phishing'],
                    'tags' => ['email-security', 'anti-phishing'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Network sandboxing appliances:',
                'options' => [
                    'Block all unknown files',
                    'Execute suspicious files in isolated environment',
                    'Speed up file transfers',
                    'Compress network traffic',
                ],
                'correct_options' => ['Execute suspicious files in isolated environment'],
                'justifications' => [
                    'Incorrect. Sandboxes analyze, not just block.',
                    'Correct! Sandboxes detonate suspicious files safely to observe malicious behavior.',
                    'Incorrect. Security analysis may add latency.',
                    'Incorrect. Sandboxes analyze behavior, not compress.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Sandboxing',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Network Sandbox', 'Malware Analysis'],
                    'tags' => ['sandboxing', 'malware-analysis'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        foreach ($questions as $questionData) {
            Question::create($questionData);
        }

        $this->command->info('Successfully seeded '.count($questions).' D4L4 Component Security draft questions.');
    }
}
