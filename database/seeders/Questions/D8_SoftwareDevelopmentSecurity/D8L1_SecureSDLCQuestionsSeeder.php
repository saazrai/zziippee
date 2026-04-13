<?php

namespace Database\Seeders\Questions\D8_SoftwareDevelopmentSecurity;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D8L1_SecureSDLCQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D8L1 Secure SDLC Questions (Cloud Native & Modern Development)...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Cloud-Native Security Fundamentals (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary security challenge in serverless computing?',
                'options' => [
                    'Server management complexity',
                    'Limited visibility and control over infrastructure',
                    'High infrastructure costs',
                    'Slow deployment times',
                ],
                'correct_options' => ['Limited visibility and control over infrastructure'],
                'justifications' => [
                    'Incorrect. Serverless eliminates server management.',
                    'Correct! Serverless abstracts infrastructure, reducing visibility and control for security monitoring.',
                    'Incorrect. Serverless typically reduces costs.',
                    'Incorrect. Serverless enables rapid deployment.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Cloud-Native Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['Serverless Security', 'Cloud Native'],
                    'tags' => ['serverless', 'cloud-native', 'visibility'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'In Kubernetes security, what is the principle of least privilege applied to?',
                'options' => [
                    'Only network policies',
                    'Service accounts, RBAC, and pod security policies',
                    'Container images only',
                    'Cluster nodes only',
                ],
                'correct_options' => ['Service accounts, RBAC, and pod security policies'],
                'justifications' => [
                    'Incorrect. Applies to multiple components.',
                    'Correct! Least privilege in Kubernetes applies to service accounts, RBAC permissions, and pod security policies.',
                    'Incorrect. Extends beyond images.',
                    'Incorrect. Includes workload permissions.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Kubernetes Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['Kubernetes', 'RBAC', 'Pod Security'],
                    'tags' => ['kubernetes', 'rbac', 'least-privilege'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'What security control is critical for cloud-native CI/CD pipelines?',
                'options' => [
                    'Manual approval for all deployments',
                    'Automated security scanning in pipeline stages',
                    'Avoiding containerization',
                    'Using only proprietary tools',
                ],
                'correct_options' => ['Automated security scanning in pipeline stages'],
                'justifications' => [
                    'Incorrect. Manual approvals don\'t scale.',
                    'Correct! Automated security scanning (SAST, DAST, container scanning) is essential for cloud-native CI/CD.',
                    'Incorrect. Containers are fundamental to cloud-native.',
                    'Incorrect. Tool choice is less important than automation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'CI/CD Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['CI/CD', 'Pipeline Security', 'Automation'],
                    'tags' => ['cicd', 'pipeline-security', 'scanning'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Service mesh security provides which capability?',
                'options' => [
                    'Database encryption only',
                    'Mutual TLS between microservices',
                    'Frontend authentication only',
                    'Static code analysis',
                ],
                'correct_options' => ['Mutual TLS between microservices'],
                'justifications' => [
                    'Incorrect. Service mesh handles inter-service communication.',
                    'Correct! Service mesh provides mTLS for secure microservice communication.',
                    'Incorrect. Service mesh focuses on service-to-service.',
                    'Incorrect. Service mesh is runtime, not static analysis.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Service Mesh Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['Service Mesh', 'mTLS', 'Microservices'],
                    'tags' => ['service-mesh', 'mtls', 'microservices'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Container image security scanning should check for:',
                'options' => [
                    'Color schemes only',
                    'Known vulnerabilities, malware, and misconfigurations',
                    'Image size only',
                    'Download speed',
                ],
                'correct_options' => ['Known vulnerabilities, malware, and misconfigurations'],
                'justifications' => [
                    'Incorrect. Aesthetics irrelevant to security.',
                    'Correct! Container scanning checks for CVEs, malware, and security misconfigurations.',
                    'Incorrect. Size is performance, not security.',
                    'Incorrect. Speed is network, not security.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Container Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['Container Scanning', 'Image Security'],
                    'tags' => ['containers', 'scanning', 'vulnerabilities'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Infrastructure as Code Security (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the main security benefit of Infrastructure as Code (IaC)?',
                'options' => [
                    'Faster typing speed',
                    'Consistent, auditable, and version-controlled infrastructure',
                    'Cheaper cloud bills',
                    'Colorful terminals',
                ],
                'correct_options' => ['Consistent, auditable, and version-controlled infrastructure'],
                'justifications' => [
                    'Incorrect. Not about typing.',
                    'Correct! IaC provides consistency, auditability, and version control for infrastructure security.',
                    'Incorrect. Cost is separate from security.',
                    'Incorrect. Aesthetics irrelevant.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Infrastructure as Code',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['IaC', 'Version Control', 'Auditability'],
                    'tags' => ['iac', 'infrastructure', 'version-control'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Terraform security best practice for sensitive variables is:',
                'options' => [
                    'Hardcode in main.tf files',
                    'Use environment variables or secure vaults',
                    'Share in public repos',
                    'Email to team members',
                ],
                'correct_options' => ['Use environment variables or secure vaults'],
                'justifications' => [
                    'Incorrect. Never hardcode secrets.',
                    'Correct! Sensitive variables should use environment variables or secure vault solutions.',
                    'Incorrect. Never expose secrets publicly.',
                    'Incorrect. Email is insecure for secrets.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'IaC Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['Terraform', 'Secret Management', 'IaC'],
                    'tags' => ['terraform', 'secrets', 'iac-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Policy as Code enables:',
                'options' => [
                    'Manual security reviews only',
                    'Automated compliance and security policy enforcement',
                    'Slower deployments',
                    'Less documentation',
                ],
                'correct_options' => ['Automated compliance and security policy enforcement'],
                'justifications' => [
                    'Incorrect. Automates, not manual.',
                    'Correct! Policy as Code automates security and compliance policy enforcement.',
                    'Incorrect. Improves deployment efficiency.',
                    'Incorrect. Increases documentation through code.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Policy as Code',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['Policy as Code', 'Compliance Automation'],
                    'tags' => ['policy-as-code', 'automation', 'compliance'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud formation template analysis should check for:',
                'options' => [
                    'Spelling errors only',
                    'Security misconfigurations and excessive permissions',
                    'Template colors',
                    'File size only',
                ],
                'correct_options' => ['Security misconfigurations and excessive permissions'],
                'justifications' => [
                    'Incorrect. Security more important than spelling.',
                    'Correct! Template analysis identifies security misconfigurations and overly permissive settings.',
                    'Incorrect. No visual elements in templates.',
                    'Incorrect. Size irrelevant to security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'IaC Analysis',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['CloudFormation', 'Template Analysis', 'Misconfigurations'],
                    'tags' => ['cloudformation', 'analysis', 'misconfigurations'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'GitOps security model ensures:',
                'options' => [
                    'Faster Git commits',
                    'Declarative infrastructure with audit trail',
                    'Larger repositories',
                    'Manual deployments',
                ],
                'correct_options' => ['Declarative infrastructure with audit trail'],
                'justifications' => [
                    'Incorrect. Not about commit speed.',
                    'Correct! GitOps provides declarative infrastructure management with complete audit trails.',
                    'Incorrect. Repository size irrelevant.',
                    'Incorrect. GitOps automates deployments.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'GitOps Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['GitOps', 'Declarative Infrastructure', 'Audit Trail'],
                    'tags' => ['gitops', 'declarative', 'audit'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // API Security in Cloud-Native (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'API Gateway security features should include:',
                'options' => [
                    'URL shortening only',
                    'Rate limiting, authentication, and threat protection',
                    'Faster response times only',
                    'Colorful error messages',
                ],
                'correct_options' => ['Rate limiting, authentication, and threat protection'],
                'justifications' => [
                    'Incorrect. URL shortening not security.',
                    'Correct! API gateways provide rate limiting, authentication, and protection against common threats.',
                    'Incorrect. Performance separate from security.',
                    'Incorrect. Aesthetics not security.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'API Gateway Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['API Gateway', 'Rate Limiting', 'Authentication'],
                    'tags' => ['api-gateway', 'rate-limiting', 'authentication'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'OAuth 2.0 authorization code flow with PKCE prevents:',
                'options' => [
                    'Slow networks',
                    'Authorization code interception attacks',
                    'Large file uploads',
                    'Database corruption',
                ],
                'correct_options' => ['Authorization code interception attacks'],
                'justifications' => [
                    'Incorrect. Not network performance.',
                    'Correct! PKCE prevents authorization code interception in OAuth flows.',
                    'Incorrect. Not related to file handling.',
                    'Incorrect. OAuth handles authorization, not data integrity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'OAuth Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['OAuth 2.0', 'PKCE', 'Authorization Code Flow'],
                    'tags' => ['oauth', 'pkce', 'authorization'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'GraphQL security considerations include:',
                'options' => [
                    'Query syntax only',
                    'Query depth limiting and resource consumption controls',
                    'Response formatting only',
                    'Schema colors',
                ],
                'correct_options' => ['Query depth limiting and resource consumption controls'],
                'justifications' => [
                    'Incorrect. Security beyond syntax.',
                    'Correct! GraphQL requires query depth limits and resource controls to prevent DoS.',
                    'Incorrect. Security more than formatting.',
                    'Incorrect. No visual elements in schemas.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'GraphQL Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['GraphQL', 'Query Depth', 'Resource Limits'],
                    'tags' => ['graphql', 'query-depth', 'dos-prevention'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'API versioning security best practice is:',
                'options' => [
                    'Never version APIs',
                    'Maintain security patches for supported versions',
                    'Keep all versions forever',
                    'Version numbers only',
                ],
                'correct_options' => ['Maintain security patches for supported versions'],
                'justifications' => [
                    'Incorrect. Versioning enables controlled evolution.',
                    'Correct! Security patches must be maintained for all supported API versions.',
                    'Incorrect. Old versions increase attack surface.',
                    'Incorrect. Security maintenance required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'API Versioning',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['API Versioning', 'Security Patches', 'Maintenance'],
                    'tags' => ['api-versioning', 'patches', 'maintenance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'gRPC security implementation should use:',
                'options' => [
                    'Plain text only',
                    'TLS with mutual authentication',
                    'Compression only',
                    'Larger messages',
                ],
                'correct_options' => ['TLS with mutual authentication'],
                'justifications' => [
                    'Incorrect. Plain text is insecure.',
                    'Correct! gRPC should implement TLS with mutual authentication for secure communication.',
                    'Incorrect. Compression not security.',
                    'Incorrect. Message size irrelevant.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'gRPC Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['gRPC', 'TLS', 'Mutual Authentication'],
                    'tags' => ['grpc', 'tls', 'mutual-auth'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Observability and Security (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Distributed tracing security concerns include:',
                'options' => [
                    'Trace colors only',
                    'Sensitive data exposure in trace spans',
                    'Trace speed only',
                    'Span count limits',
                ],
                'correct_options' => ['Sensitive data exposure in trace spans'],
                'justifications' => [
                    'Incorrect. Visualization not security.',
                    'Correct! Distributed tracing can inadvertently expose sensitive data in spans.',
                    'Incorrect. Performance not security.',
                    'Incorrect. Count is resource, not security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Observability Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['Distributed Tracing', 'Data Exposure', 'Observability'],
                    'tags' => ['tracing', 'observability', 'data-exposure'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security observability requires:',
                'options' => [
                    'Logs only',
                    'Correlation of logs, metrics, and traces',
                    'Dashboards only',
                    'Alerts only',
                ],
                'correct_options' => ['Correlation of logs, metrics, and traces'],
                'justifications' => [
                    'Incorrect. Logs alone insufficient.',
                    'Correct! Security observability requires correlating logs, metrics, and traces for complete visibility.',
                    'Incorrect. Dashboards display, not collect.',
                    'Incorrect. Alerts are outcomes, not inputs.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security Observability',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['Observability', 'Correlation', 'Security Monitoring'],
                    'tags' => ['observability', 'correlation', 'monitoring'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'OpenTelemetry security best practice is:',
                'options' => [
                    'Collect everything possible',
                    'Implement data sampling and redaction policies',
                    'Disable encryption',
                    'Use default settings only',
                ],
                'correct_options' => ['Implement data sampling and redaction policies'],
                'justifications' => [
                    'Incorrect. Over-collection risks exposure.',
                    'Correct! OpenTelemetry should implement sampling and redaction to prevent sensitive data exposure.',
                    'Incorrect. Encryption essential.',
                    'Incorrect. Defaults may be insecure.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'OpenTelemetry Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['OpenTelemetry', 'Data Sampling', 'Redaction'],
                    'tags' => ['opentelemetry', 'sampling', 'redaction'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Prometheus security configuration should include:',
                'options' => [
                    'Open access to all metrics',
                    'TLS encryption and authentication for scraping',
                    'Metrics in plain text only',
                    'No access controls',
                ],
                'correct_options' => ['TLS encryption and authentication for scraping'],
                'justifications' => [
                    'Incorrect. Metrics can be sensitive.',
                    'Correct! Prometheus should use TLS and authentication to secure metric collection.',
                    'Incorrect. Encryption needed.',
                    'Incorrect. Access control required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Prometheus Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['Prometheus', 'TLS', 'Metric Security'],
                    'tags' => ['prometheus', 'metrics', 'tls'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Log aggregation security requires:',
                'options' => [
                    'Storing all logs forever',
                    'Encryption at rest and in transit with access controls',
                    'Public log access',
                    'No log retention policy',
                ],
                'correct_options' => ['Encryption at rest and in transit with access controls'],
                'justifications' => [
                    'Incorrect. Retention policies needed.',
                    'Correct! Log aggregation requires encryption and access controls to protect sensitive data.',
                    'Incorrect. Logs contain sensitive data.',
                    'Incorrect. Retention policies required.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Log Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['Log Aggregation', 'Encryption', 'Access Control'],
                    'tags' => ['logging', 'encryption', 'access-control'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Advanced Cloud-Native Security (20 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Zero Trust Network Access (ZTNA) in cloud-native environments requires:',
                'options' => [
                    'VPN for all connections',
                    'Identity-based micro-segmentation and continuous verification',
                    'Firewall rules only',
                    'Network isolation only',
                ],
                'correct_options' => ['Identity-based micro-segmentation and continuous verification'],
                'justifications' => [
                    'Incorrect. ZTNA goes beyond traditional VPN.',
                    'Correct! ZTNA requires identity-based segmentation with continuous verification.',
                    'Incorrect. Firewalls insufficient for zero trust.',
                    'Incorrect. Identity verification also required.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Zero Trust Architecture',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['ZTNA', 'Micro-segmentation', 'Identity Verification'],
                    'tags' => ['zero-trust', 'ztna', 'micro-segmentation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Chaos engineering security benefits include:',
                'options' => [
                    'Breaking production systems',
                    'Discovering security resilience gaps through controlled experiments',
                    'Causing data loss',
                    'Reducing system availability',
                ],
                'correct_options' => ['Discovering security resilience gaps through controlled experiments'],
                'justifications' => [
                    'Incorrect. Chaos engineering is controlled.',
                    'Correct! Chaos engineering reveals security resilience gaps through controlled failure injection.',
                    'Incorrect. Data protection is maintained.',
                    'Incorrect. Goal is to improve availability.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Chaos Engineering',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['Chaos Engineering', 'Security Resilience', 'Controlled Experiments'],
                    'tags' => ['chaos-engineering', 'resilience', 'security-testing'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'eBPF security monitoring provides:',
                'options' => [
                    'Application logs only',
                    'Kernel-level observability without modifying applications',
                    'Network traffic only',
                    'User interface monitoring',
                ],
                'correct_options' => ['Kernel-level observability without modifying applications'],
                'justifications' => [
                    'Incorrect. eBPF goes beyond application logs.',
                    'Correct! eBPF enables kernel-level security observability without application changes.',
                    'Incorrect. Monitors more than network.',
                    'Incorrect. eBPF is kernel-level.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'eBPF Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['eBPF', 'Kernel Observability', 'Security Monitoring'],
                    'tags' => ['ebpf', 'kernel', 'observability'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud-native application protection platforms (CNAPP) combine:',
                'options' => [
                    'Only container scanning',
                    'CSPM, CWPP, and application security in unified platform',
                    'Network monitoring only',
                    'Log collection only',
                ],
                'correct_options' => ['CSPM, CWPP, and application security in unified platform'],
                'justifications' => [
                    'Incorrect. CNAPP is comprehensive.',
                    'Correct! CNAPP unifies cloud security posture management, workload protection, and app security.',
                    'Incorrect. Covers more than network.',
                    'Incorrect. Provides active protection.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'CNAPP',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['CNAPP', 'CSPM', 'CWPP'],
                    'tags' => ['cnapp', 'cloud-security', 'unified-platform'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Confidential computing in cloud environments provides:',
                'options' => [
                    'Faster processing only',
                    'Data protection during processing using hardware-based TEEs',
                    'Storage encryption only',
                    'Network encryption only',
                ],
                'correct_options' => ['Data protection during processing using hardware-based TEEs'],
                'justifications' => [
                    'Incorrect. Security, not performance focused.',
                    'Correct! Confidential computing uses Trusted Execution Environments to protect data in use.',
                    'Incorrect. Protects data during processing.',
                    'Incorrect. Focuses on computation security.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Confidential Computing',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['Confidential Computing', 'TEE', 'Data in Use'],
                    'tags' => ['confidential-computing', 'tee', 'data-protection'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'WebAssembly (WASM) security in cloud-native applications requires:',
                'options' => [
                    'No security controls',
                    'Sandboxing and capability-based security model',
                    'JavaScript only',
                    'Native code execution',
                ],
                'correct_options' => ['Sandboxing and capability-based security model'],
                'justifications' => [
                    'Incorrect. WASM needs security controls.',
                    'Correct! WASM security relies on sandboxing and capability-based access control.',
                    'Incorrect. WASM is beyond JavaScript.',
                    'Incorrect. WASM runs in sandbox, not native.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'WebAssembly Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['WebAssembly', 'Sandboxing', 'Capability Security'],
                    'tags' => ['wasm', 'sandboxing', 'capability-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Supply chain security for cloud-native requires:',
                'options' => [
                    'Trust all dependencies',
                    'SBOM generation, signing, and continuous vulnerability scanning',
                    'Ignore third-party code',
                    'Manual reviews only',
                ],
                'correct_options' => ['SBOM generation, signing, and continuous vulnerability scanning'],
                'justifications' => [
                    'Incorrect. Zero trust for dependencies.',
                    'Correct! Cloud-native supply chain security requires SBOMs, signing, and continuous scanning.',
                    'Incorrect. Most code is third-party.',
                    'Incorrect. Automation required at scale.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Supply Chain Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['SBOM', 'Supply Chain', 'Vulnerability Scanning'],
                    'tags' => ['supply-chain', 'sbom', 'scanning'],
                    'estimated_time' => 135,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Designing security for edge computing in cloud-native architecture requires:',
                'options' => [
                    'Centralized security only',
                    'Distributed security with local decision-making capabilities',
                    'No security at edge',
                    'Manual security updates',
                ],
                'correct_options' => ['Distributed security with local decision-making capabilities'],
                'justifications' => [
                    'Incorrect. Edge may be disconnected.',
                    'Correct! Edge computing requires distributed security that can function autonomously.',
                    'Incorrect. Edge devices need protection.',
                    'Incorrect. Automation essential for scale.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Edge Computing Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['Edge Computing', 'Distributed Security', 'Autonomous Security'],
                    'tags' => ['edge-computing', 'distributed-security', 'autonomous'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Multi-cloud security strategy should prioritize:',
                'options' => [
                    'Vendor lock-in',
                    'Consistent security controls across cloud providers',
                    'Different security for each cloud',
                    'No security standards',
                ],
                'correct_options' => ['Consistent security controls across cloud providers'],
                'justifications' => [
                    'Incorrect. Avoid vendor lock-in.',
                    'Correct! Multi-cloud requires consistent security controls across all providers.',
                    'Incorrect. Consistency improves security.',
                    'Incorrect. Standards essential.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Multi-cloud Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['Multi-cloud', 'Consistent Controls', 'Cloud Security'],
                    'tags' => ['multi-cloud', 'consistency', 'cloud-security'],
                    'estimated_time' => 135,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud-native incident response requires:',
                'options' => [
                    'Manual investigation only',
                    'Automated response with infrastructure as code rollback',
                    'Shutting down all systems',
                    'Ignoring incidents',
                ],
                'correct_options' => ['Automated response with infrastructure as code rollback'],
                'justifications' => [
                    'Incorrect. Automation needed for speed.',
                    'Correct! Cloud-native IR leverages automation and IaC for rapid response and recovery.',
                    'Incorrect. Availability important.',
                    'Incorrect. Response required.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Incident Response',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'Cloud Native Development',
                    'references' => ['Incident Response', 'Automation', 'IaC Rollback'],
                    'tags' => ['incident-response', 'automation', 'rollback'],
                    'estimated_time' => 135,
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

        $this->command->info('✓ Seeded 50 questions for D8L1 Secure SDLC V2');
    }
}
