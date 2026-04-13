<?php

namespace Database\Seeders\Questions\D8_SoftwareDevelopmentSecurity;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D8L2_DevelopmentEnvironmentQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D8L2 Development Environment Questions (DevSecOps & Automation)...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // DevSecOps Pipeline Automation (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is "shift-left" security in DevSecOps?',
                'options' => [
                    'Moving security to production',
                    'Integrating security early in development lifecycle',
                    'Delaying security testing',
                    'Outsourcing security',
                ],
                'correct_options' => ['Integrating security early in development lifecycle'],
                'justifications' => [
                    'Incorrect. Shift-left moves security earlier.',
                    'Correct! Shift-left integrates security testing and controls early in the development process.',
                    'Incorrect. Opposite of shift-left.',
                    'Incorrect. About timing, not sourcing.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'DevSecOps Fundamentals',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Shift-Left', 'DevSecOps', 'Early Security'],
                    'tags' => ['shift-left', 'devsecops', 'early-integration'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security as Code implementation includes:',
                'options' => [
                    'Manual security reviews only',
                    'Codified security policies and automated enforcement',
                    'Removing all security controls',
                    'Paper-based policies',
                ],
                'correct_options' => ['Codified security policies and automated enforcement'],
                'justifications' => [
                    'Incorrect. Automation is key.',
                    'Correct! Security as Code means security policies are codified and automatically enforced.',
                    'Incorrect. Enhances controls.',
                    'Incorrect. Code-based, not paper.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security as Code',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Security as Code', 'Policy Automation', 'Codification'],
                    'tags' => ['security-as-code', 'automation', 'policy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Continuous security validation in CI/CD requires:',
                'options' => [
                    'Annual security audits',
                    'Automated security gates at each pipeline stage',
                    'Manual approval for all changes',
                    'Security team approval only',
                ],
                'correct_options' => ['Automated security gates at each pipeline stage'],
                'justifications' => [
                    'Incorrect. Too infrequent for CI/CD.',
                    'Correct! Continuous validation requires automated security gates throughout the pipeline.',
                    'Incorrect. Manual doesn\'t scale.',
                    'Incorrect. Automation enables continuous validation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'CI/CD Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['CI/CD Security', 'Security Gates', 'Continuous Validation'],
                    'tags' => ['cicd', 'security-gates', 'continuous-validation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'DAST integration in DevSecOps pipelines should:',
                'options' => [
                    'Run only in production',
                    'Execute against staging environments automatically',
                    'Replace all other testing',
                    'Run manually only',
                ],
                'correct_options' => ['Execute against staging environments automatically'],
                'justifications' => [
                    'Incorrect. Too risky for production.',
                    'Correct! DAST should automatically test staging environments in the pipeline.',
                    'Incorrect. Complements other testing.',
                    'Incorrect. Automation is essential.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'DAST Integration',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['DAST', 'Pipeline Integration', 'Staging Testing'],
                    'tags' => ['dast', 'pipeline', 'staging'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Infrastructure security scanning in DevSecOps includes:',
                'options' => [
                    'Code scanning only',
                    'IaC templates, container images, and runtime configurations',
                    'Network scanning only',
                    'Manual infrastructure review',
                ],
                'correct_options' => ['IaC templates, container images, and runtime configurations'],
                'justifications' => [
                    'Incorrect. Infrastructure beyond code.',
                    'Correct! DevSecOps scans IaC templates, containers, and runtime configs for security issues.',
                    'Incorrect. Comprehensive scanning needed.',
                    'Incorrect. Automation required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Infrastructure Scanning',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Infrastructure Scanning', 'IaC Security', 'Container Security'],
                    'tags' => ['infrastructure', 'scanning', 'iac'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Testing Automation (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'SAST false positive management requires:',
                'options' => [
                    'Ignoring all findings',
                    'Machine learning-based filtering and developer feedback loops',
                    'Manual review of every finding',
                    'Disabling SAST',
                ],
                'correct_options' => ['Machine learning-based filtering and developer feedback loops'],
                'justifications' => [
                    'Incorrect. Real issues exist.',
                    'Correct! ML-based filtering with developer feedback reduces false positives effectively.',
                    'Incorrect. Doesn\'t scale.',
                    'Incorrect. SAST provides value.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'SAST Optimization',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['SAST', 'False Positives', 'ML Filtering'],
                    'tags' => ['sast', 'false-positives', 'ml'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security regression testing automation ensures:',
                'options' => [
                    'New features only tested',
                    'Previously fixed vulnerabilities don\'t reappear',
                    'Performance testing only',
                    'Manual testing replaced',
                ],
                'correct_options' => ['Previously fixed vulnerabilities don\'t reappear'],
                'justifications' => [
                    'Incorrect. Tests existing security.',
                    'Correct! Security regression testing prevents reintroduction of fixed vulnerabilities.',
                    'Incorrect. Security, not performance.',
                    'Incorrect. Complements manual testing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Regression Testing',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Regression Testing', 'Security Testing', 'Automation'],
                    'tags' => ['regression', 'security-testing', 'automation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Fuzzing integration in DevSecOps provides:',
                'options' => [
                    'Code formatting only',
                    'Automated discovery of input validation vulnerabilities',
                    'Performance optimization',
                    'Documentation generation',
                ],
                'correct_options' => ['Automated discovery of input validation vulnerabilities'],
                'justifications' => [
                    'Incorrect. Not about formatting.',
                    'Correct! Fuzzing automatically discovers input validation and handling vulnerabilities.',
                    'Incorrect. Security, not performance.',
                    'Incorrect. Tests, not documents.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Fuzzing',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Fuzzing', 'Input Validation', 'Automated Testing'],
                    'tags' => ['fuzzing', 'input-validation', 'testing'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'API security testing automation should include:',
                'options' => [
                    'Manual testing only',
                    'Authentication, authorization, and input validation tests',
                    'UI testing only',
                    'Documentation review',
                ],
                'correct_options' => ['Authentication, authorization, and input validation tests'],
                'justifications' => [
                    'Incorrect. Automation needed.',
                    'Correct! API security testing must automate auth, authz, and input validation checks.',
                    'Incorrect. APIs have no UI.',
                    'Incorrect. Active testing required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'API Testing',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['API Security', 'Test Automation', 'Auth Testing'],
                    'tags' => ['api-testing', 'automation', 'security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Compliance as Code enables:',
                'options' => [
                    'Manual compliance checks',
                    'Automated compliance validation and reporting',
                    'Avoiding compliance',
                    'Annual audits only',
                ],
                'correct_options' => ['Automated compliance validation and reporting'],
                'justifications' => [
                    'Incorrect. Automation is key.',
                    'Correct! Compliance as Code automates compliance checks and generates reports.',
                    'Incorrect. Ensures compliance.',
                    'Incorrect. Continuous, not annual.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Compliance Automation',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Compliance as Code', 'Automation', 'Continuous Compliance'],
                    'tags' => ['compliance', 'automation', 'continuous'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Container and Microservices Security (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Container runtime security requires:',
                'options' => [
                    'Build-time scanning only',
                    'Continuous monitoring and anomaly detection',
                    'No security controls',
                    'Annual reviews',
                ],
                'correct_options' => ['Continuous monitoring and anomaly detection'],
                'justifications' => [
                    'Incorrect. Runtime differs from build.',
                    'Correct! Container runtime security needs continuous monitoring for anomalous behavior.',
                    'Incorrect. Runtime needs protection.',
                    'Incorrect. Too infrequent.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Container Runtime Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Container Security', 'Runtime Protection', 'Anomaly Detection'],
                    'tags' => ['containers', 'runtime', 'monitoring'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Microservices security pattern "circuit breaker" prevents:',
                'options' => [
                    'Code bugs',
                    'Cascading failures from compromised services',
                    'Network latency',
                    'Data storage',
                ],
                'correct_options' => ['Cascading failures from compromised services'],
                'justifications' => [
                    'Incorrect. Not about bugs.',
                    'Correct! Circuit breakers prevent cascading failures when services are compromised or fail.',
                    'Incorrect. About failure isolation.',
                    'Incorrect. Not storage related.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Microservices Patterns',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Circuit Breaker', 'Microservices', 'Failure Isolation'],
                    'tags' => ['circuit-breaker', 'microservices', 'resilience'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Service mesh security policies should be:',
                'options' => [
                    'Hardcoded in services',
                    'Declaratively defined and dynamically enforced',
                    'Manually configured',
                    'Optional',
                ],
                'correct_options' => ['Declaratively defined and dynamically enforced'],
                'justifications' => [
                    'Incorrect. Centralized management better.',
                    'Correct! Service mesh policies should be declarative and dynamically enforced.',
                    'Incorrect. Automation required.',
                    'Incorrect. Security mandatory.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Service Mesh Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Service Mesh', 'Declarative Security', 'Policy Enforcement'],
                    'tags' => ['service-mesh', 'declarative', 'policy'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Container orchestration security includes:',
                'options' => [
                    'Container scanning only',
                    'RBAC, network policies, and admission controllers',
                    'Performance monitoring only',
                    'Manual deployment',
                ],
                'correct_options' => ['RBAC, network policies, and admission controllers'],
                'justifications' => [
                    'Incorrect. Orchestration security is broader.',
                    'Correct! Orchestration security includes RBAC, network policies, and admission control.',
                    'Incorrect. Security, not just performance.',
                    'Incorrect. Automated orchestration.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Orchestration Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Container Orchestration', 'RBAC', 'Admission Control'],
                    'tags' => ['orchestration', 'rbac', 'admission-control'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Sidecar proxy security benefits include:',
                'options' => [
                    'Faster networking only',
                    'Transparent encryption and policy enforcement',
                    'Reduced container size',
                    'Simpler deployment',
                ],
                'correct_options' => ['Transparent encryption and policy enforcement'],
                'justifications' => [
                    'Incorrect. Security, not speed.',
                    'Correct! Sidecar proxies provide transparent encryption and security policy enforcement.',
                    'Incorrect. May increase size.',
                    'Incorrect. Adds complexity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Sidecar Proxy',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Sidecar Proxy', 'Transparent Security', 'Policy Enforcement'],
                    'tags' => ['sidecar-proxy', 'encryption', 'policy'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Advanced DevSecOps Practices (20 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'GitOps security implementation requires:',
                'options' => [
                    'Direct production access',
                    'Git as single source of truth with signed commits',
                    'Manual deployments',
                    'No version control',
                ],
                'correct_options' => ['Git as single source of truth with signed commits'],
                'justifications' => [
                    'Incorrect. GitOps eliminates direct access.',
                    'Correct! GitOps uses Git as the single source of truth with signed commits for security.',
                    'Incorrect. Automated deployments.',
                    'Incorrect. Git is fundamental.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'GitOps Security',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['GitOps', 'Signed Commits', 'Source of Truth'],
                    'tags' => ['gitops', 'signed-commits', 'security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Chaos engineering for security testing involves:',
                'options' => [
                    'Breaking production randomly',
                    'Controlled security failure injection to test resilience',
                    'Removing all security',
                    'Manual penetration testing only',
                ],
                'correct_options' => ['Controlled security failure injection to test resilience'],
                'justifications' => [
                    'Incorrect. Chaos is controlled.',
                    'Correct! Security chaos engineering uses controlled failure injection to test security resilience.',
                    'Incorrect. Tests security systems.',
                    'Incorrect. Automated and continuous.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Security Chaos Engineering',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Chaos Engineering', 'Security Testing', 'Resilience'],
                    'tags' => ['chaos-engineering', 'security-testing', 'resilience'],
                    'estimated_time' => 135,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Policy engines in DevSecOps (e.g., OPA) enable:',
                'options' => [
                    'Hardcoded policies only',
                    'Decoupled, reusable policy enforcement across stack',
                    'Slower deployments',
                    'Manual policy review',
                ],
                'correct_options' => ['Decoupled, reusable policy enforcement across stack'],
                'justifications' => [
                    'Incorrect. Policies are dynamic.',
                    'Correct! Policy engines like OPA enable decoupled, reusable policies across the technology stack.',
                    'Incorrect. Automates decisions.',
                    'Incorrect. Automated enforcement.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Policy Engines',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['OPA', 'Policy Engines', 'Decoupled Policies'],
                    'tags' => ['opa', 'policy-engines', 'automation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security observability in DevSecOps requires:',
                'options' => [
                    'Logs only',
                    'Correlated security telemetry from code to runtime',
                    'Metrics only',
                    'Manual monitoring',
                ],
                'correct_options' => ['Correlated security telemetry from code to runtime'],
                'justifications' => [
                    'Incorrect. More than logs needed.',
                    'Correct! Security observability requires correlated telemetry from development through runtime.',
                    'Incorrect. Comprehensive data needed.',
                    'Incorrect. Automation essential.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Security Observability',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Security Observability', 'Telemetry', 'Correlation'],
                    'tags' => ['observability', 'telemetry', 'correlation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Blue-green deployment security benefits include:',
                'options' => [
                    'Faster deployments only',
                    'Instant rollback capability for security incidents',
                    'Reduced infrastructure',
                    'Manual testing',
                ],
                'correct_options' => ['Instant rollback capability for security incidents'],
                'justifications' => [
                    'Incorrect. Security more than speed.',
                    'Correct! Blue-green deployments enable instant rollback when security issues are detected.',
                    'Incorrect. Requires duplicate infrastructure.',
                    'Incorrect. Automated validation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Deployment Strategies',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Blue-Green Deployment', 'Rollback', 'Security Incidents'],
                    'tags' => ['blue-green', 'deployment', 'rollback'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Feature flags for security enable:',
                'options' => [
                    'All features always on',
                    'Gradual security feature rollout and instant disable',
                    'Slower development',
                    'Code complexity only',
                ],
                'correct_options' => ['Gradual security feature rollout and instant disable'],
                'justifications' => [
                    'Incorrect. Selective enablement.',
                    'Correct! Feature flags allow gradual security feature rollout with instant disable capability.',
                    'Incorrect. Enables faster iteration.',
                    'Incorrect. Provides control benefits.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Feature Flags',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Feature Flags', 'Security Rollout', 'Kill Switch'],
                    'tags' => ['feature-flags', 'rollout', 'kill-switch'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Immutable infrastructure security advantages include:',
                'options' => [
                    'Easier patching',
                    'Reduced attack surface and configuration drift',
                    'Manual updates',
                    'Persistent changes',
                ],
                'correct_options' => ['Reduced attack surface and configuration drift'],
                'justifications' => [
                    'Incorrect. Replace, not patch.',
                    'Correct! Immutable infrastructure reduces attack surface and prevents configuration drift.',
                    'Incorrect. Automated replacement.',
                    'Incorrect. No persistence.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Immutable Infrastructure',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Immutable Infrastructure', 'Attack Surface', 'Configuration Drift'],
                    'tags' => ['immutable', 'infrastructure', 'security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security champions program in DevSecOps:',
                'options' => [
                    'Replaces security team',
                    'Embeds security advocates within development teams',
                    'Slows development',
                    'Creates silos',
                ],
                'correct_options' => ['Embeds security advocates within development teams'],
                'justifications' => [
                    'Incorrect. Augments security team.',
                    'Correct! Security champions embed security expertise directly within development teams.',
                    'Incorrect. Accelerates secure development.',
                    'Incorrect. Breaks down silos.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security Champions',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Security Champions', 'DevSecOps Culture', 'Embedded Security'],
                    'tags' => ['security-champions', 'culture', 'embedded-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Designing DevSecOps metrics should focus on:',
                'options' => [
                    'Number of scans only',
                    'Mean time to remediation and security debt reduction',
                    'Lines of code',
                    'Meeting count',
                ],
                'correct_options' => ['Mean time to remediation and security debt reduction'],
                'justifications' => [
                    'Incorrect. Quality over quantity.',
                    'Correct! Effective metrics focus on remediation speed and reducing security debt.',
                    'Incorrect. Code volume irrelevant.',
                    'Incorrect. Meetings don\'t measure security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'DevSecOps Metrics',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Security Metrics', 'MTTR', 'Security Debt'],
                    'tags' => ['metrics', 'mttr', 'security-debt'],
                    'estimated_time' => 135,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Creating a DevSecOps transformation roadmap prioritizes:',
                'options' => [
                    'Tool purchase first',
                    'Culture change, process automation, then tooling',
                    'Eliminating developers',
                    'Manual processes',
                ],
                'correct_options' => ['Culture change, process automation, then tooling'],
                'justifications' => [
                    'Incorrect. Tools without culture fail.',
                    'Correct! Successful transformation prioritizes culture, then processes, then tools.',
                    'Incorrect. Empowers developers.',
                    'Incorrect. Automation is key.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'DevSecOps Transformation',
                'metadata' => json_encode([
                    'domain' => 'Software Development Security',
                    'lesson' => 'DevSecOps Automation',
                    'references' => ['Transformation', 'Culture Change', 'Process Automation'],
                    'tags' => ['transformation', 'culture', 'roadmap'],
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

        $this->command->info('✓ Seeded 50 questions for D8L2 Development Environment');
    }
}
