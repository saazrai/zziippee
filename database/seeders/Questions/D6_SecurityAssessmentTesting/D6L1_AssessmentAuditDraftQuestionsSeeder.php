<?php

namespace Database\Seeders\Questions\D6_SecurityAssessmentTesting;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D6L1_AssessmentAuditDraftQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D6L1 Assessment & Audit Draft Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Cloud Security Assessments (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'When conducting a cloud security assessment, shared responsibility models require:',
                'options' => [
                    'Customer assesses everything',
                    'Provider assesses everything',
                    'Clear delineation of assessment scope between customer and provider',
                    'No assessments needed',
                ],
                'correct_options' => ['Clear delineation of assessment scope between customer and provider'],
                'justifications' => [
                    'Incorrect. Customers cannot assess provider infrastructure.',
                    'Incorrect. Providers don\'t assess customer applications/data.',
                    'Correct! Cloud assessments must clearly define what the customer vs provider is responsible for assessing.',
                    'Incorrect. Both parties must conduct assessments.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Cloud Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Cloud Security Assessment', 'Shared Responsibility'],
                    'tags' => ['cloud', 'assessment', 'shared-responsibility'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud-native security assessment tools differ from traditional tools by:',
                'options' => [
                    'Being less effective',
                    'Using APIs and automation for dynamic environments',
                    'Requiring physical access',
                    'Only working offline',
                ],
                'correct_options' => ['Using APIs and automation for dynamic environments'],
                'justifications' => [
                    'Incorrect. Cloud-native tools are often more effective.',
                    'Correct! Cloud-native tools leverage APIs, automation, and understand ephemeral resources.',
                    'Incorrect. Cloud tools work remotely via APIs.',
                    'Incorrect. Cloud tools require online connectivity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Cloud-Native Tools',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Cloud-Native Security', 'Assessment Tools'],
                    'tags' => ['cloud-native', 'tools', 'automation'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Container security assessments must include:',
                'options' => [
                    'Only the host OS',
                    'Image scanning, runtime protection, and orchestrator security',
                    'Network security only',
                    'Application code only',
                ],
                'correct_options' => ['Image scanning, runtime protection, and orchestrator security'],
                'justifications' => [
                    'Incorrect. Containers require more than host assessment.',
                    'Correct! Container assessments cover images, runtime behavior, and orchestration platform security.',
                    'Incorrect. Must assess container-specific risks.',
                    'Incorrect. Containers have infrastructure concerns too.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Container Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Container Security', 'Kubernetes Assessment'],
                    'tags' => ['containers', 'kubernetes', 'docker'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Serverless architecture assessments focus on:',
                'options' => [
                    'Server hardening',
                    'Function permissions, event triggers, and data flow',
                    'Physical security',
                    'Network perimeters',
                ],
                'correct_options' => ['Function permissions, event triggers, and data flow'],
                'justifications' => [
                    'Incorrect. No servers to harden in serverless.',
                    'Correct! Serverless assessments examine function permissions, trigger security, and data handling.',
                    'Incorrect. No physical infrastructure to assess.',
                    'Incorrect. Serverless has no traditional perimeter.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Serverless Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Serverless Security', 'Function Assessment'],
                    'tags' => ['serverless', 'faas', 'lambda'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Multi-cloud security assessments require:',
                'options' => [
                    'Single tool for all clouds',
                    'Understanding each provider\'s unique controls and APIs',
                    'Ignoring provider differences',
                    'Manual assessment only',
                ],
                'correct_options' => ['Understanding each provider\'s unique controls and APIs'],
                'justifications' => [
                    'Incorrect. Each cloud has unique features.',
                    'Correct! Multi-cloud assessments must account for each provider\'s specific security controls and APIs.',
                    'Incorrect. Provider differences are critical.',
                    'Incorrect. Automation is essential for scale.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Multi-Cloud Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Multi-Cloud Security', 'Cross-Cloud Assessment'],
                    'tags' => ['multi-cloud', 'hybrid', 'assessment'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Infrastructure as Code (IaC) security assessments involve:',
                'options' => [
                    'Runtime testing only',
                    'Static analysis of templates before deployment',
                    'Manual review only',
                    'Ignoring configuration files',
                ],
                'correct_options' => ['Static analysis of templates before deployment'],
                'justifications' => [
                    'Incorrect. IaC can be tested before runtime.',
                    'Correct! IaC assessments use static analysis to find misconfigurations before deployment.',
                    'Incorrect. Automated analysis is more effective.',
                    'Incorrect. Configuration files are the focus.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'IaC Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Infrastructure as Code', 'Template Security'],
                    'tags' => ['iac', 'terraform', 'cloudformation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud Security Posture Management (CSPM) provides:',
                'options' => [
                    'One-time assessments',
                    'Continuous compliance monitoring and remediation',
                    'Physical security only',
                    'Network monitoring only',
                ],
                'correct_options' => ['Continuous compliance monitoring and remediation'],
                'justifications' => [
                    'Incorrect. CSPM is continuous.',
                    'Correct! CSPM continuously monitors cloud configurations for compliance and security issues.',
                    'Incorrect. CSPM focuses on cloud configurations.',
                    'Incorrect. CSPM covers all cloud security aspects.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'CSPM',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Cloud Security Posture', 'Continuous Monitoring'],
                    'tags' => ['cspm', 'compliance', 'monitoring'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'API security assessments must test for:',
                'options' => [
                    'UI vulnerabilities only',
                    'Authentication, authorization, rate limiting, and input validation',
                    'Network speed',
                    'Database performance',
                ],
                'correct_options' => ['Authentication, authorization, rate limiting, and input validation'],
                'justifications' => [
                    'Incorrect. APIs have no UI to test.',
                    'Correct! API assessments cover auth, rate limits, input validation, and business logic.',
                    'Incorrect. Performance is separate from security.',
                    'Incorrect. Focus is on API security, not DB performance.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'API Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['API Security Testing', 'REST Security'],
                    'tags' => ['api', 'rest', 'security-testing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Zero Trust architecture assessments verify:',
                'options' => [
                    'Perimeter security only',
                    'Never trust, always verify implementation',
                    'Network segmentation only',
                    'User passwords only',
                ],
                'correct_options' => ['Never trust, always verify implementation'],
                'justifications' => [
                    'Incorrect. Zero Trust eliminates perimeter focus.',
                    'Correct! Zero Trust assessments verify continuous verification of all resources and identities.',
                    'Incorrect. Zero Trust is more than segmentation.',
                    'Incorrect. Covers all authentication and authorization.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Zero Trust Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Zero Trust Architecture', 'Identity-Based Security'],
                    'tags' => ['zero-trust', 'architecture', 'assessment'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Edge computing security assessments address:',
                'options' => [
                    'Central data center only',
                    'Distributed processing, data locality, and device security',
                    'Cloud security only',
                    'Network core only',
                ],
                'correct_options' => ['Distributed processing, data locality, and device security'],
                'justifications' => [
                    'Incorrect. Edge computing is distributed.',
                    'Correct! Edge assessments cover distributed processing risks, data residency, and edge device security.',
                    'Incorrect. Edge extends beyond cloud.',
                    'Incorrect. Edge focuses on network periphery.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Edge Computing Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Edge Computing', 'IoT Security'],
                    'tags' => ['edge', 'iot', 'distributed'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // DevSecOps and Automation (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'DevSecOps security assessments integrate testing by:',
                'options' => [
                    'Running tests after deployment',
                    'Shifting security left in the development pipeline',
                    'Eliminating security testing',
                    'Manual testing only',
                ],
                'correct_options' => ['Shifting security left in the development pipeline'],
                'justifications' => [
                    'Incorrect. DevSecOps tests before deployment.',
                    'Correct! DevSecOps integrates security testing early and continuously in the development pipeline.',
                    'Incorrect. DevSecOps increases security testing.',
                    'Incorrect. DevSecOps emphasizes automation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'DevSecOps Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['DevSecOps', 'Shift Left Security'],
                    'tags' => ['devsecops', 'ci-cd', 'automation'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Continuous security validation differs from periodic assessments by:',
                'options' => [
                    'Being less thorough',
                    'Providing real-time risk visibility',
                    'Costing more',
                    'Requiring more staff',
                ],
                'correct_options' => ['Providing real-time risk visibility'],
                'justifications' => [
                    'Incorrect. Can be equally thorough.',
                    'Correct! Continuous validation provides ongoing, real-time visibility into security posture.',
                    'Incorrect. Often more cost-effective long-term.',
                    'Incorrect. Automation reduces staff needs.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Continuous Validation',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Continuous Security', 'Real-Time Assessment'],
                    'tags' => ['continuous', 'validation', 'real-time'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security assessment automation benefits include:',
                'options' => [
                    'Eliminating human expertise needs',
                    'Consistency, speed, and scalability',
                    'Perfect security',
                    'No false positives',
                ],
                'correct_options' => ['Consistency, speed, and scalability'],
                'justifications' => [
                    'Incorrect. Human expertise still needed for context.',
                    'Correct! Automation provides consistent testing, faster results, and ability to scale.',
                    'Incorrect. No solution provides perfect security.',
                    'Incorrect. Automation can produce false positives.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Assessment Automation',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Security Automation', 'Tool Benefits'],
                    'tags' => ['automation', 'efficiency', 'scalability'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Breach and Attack Simulation (BAS) platforms:',
                'options' => [
                    'Replace penetration testing',
                    'Continuously simulate attacks to validate controls',
                    'Only test networks',
                    'Require manual operation',
                ],
                'correct_options' => ['Continuously simulate attacks to validate controls'],
                'justifications' => [
                    'Incorrect. BAS complements but doesn\'t replace pen testing.',
                    'Correct! BAS platforms continuously simulate various attacks to test control effectiveness.',
                    'Incorrect. BAS tests multiple attack vectors.',
                    'Incorrect. BAS platforms are automated.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'BAS Platforms',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Breach Simulation', 'Attack Simulation'],
                    'tags' => ['bas', 'simulation', 'validation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security orchestration in assessments enables:',
                'options' => [
                    'Manual testing only',
                    'Automated workflow coordination across multiple tools',
                    'Slower testing',
                    'Single tool usage',
                ],
                'correct_options' => ['Automated workflow coordination across multiple tools'],
                'justifications' => [
                    'Incorrect. Orchestration automates processes.',
                    'Correct! Security orchestration coordinates automated workflows across multiple assessment tools.',
                    'Incorrect. Orchestration speeds up testing.',
                    'Incorrect. Orchestration integrates multiple tools.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security Orchestration',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['SOAR', 'Workflow Automation'],
                    'tags' => ['orchestration', 'soar', 'workflow'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Machine learning in security assessments helps:',
                'options' => [
                    'Replace all manual testing',
                    'Identify patterns and anomalies humans might miss',
                    'Guarantee no vulnerabilities',
                    'Eliminate false positives',
                ],
                'correct_options' => ['Identify patterns and anomalies humans might miss'],
                'justifications' => [
                    'Incorrect. ML augments, not replaces human testing.',
                    'Correct! ML identifies complex patterns and anomalies that manual analysis might overlook.',
                    'Incorrect. No technique guarantees complete security.',
                    'Incorrect. ML can also produce false positives.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ML in Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Machine Learning', 'AI Security'],
                    'tags' => ['ml', 'ai', 'pattern-recognition'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Purple team assessments combine:',
                'options' => [
                    'Only offensive testing',
                    'Red team attacks with blue team defense collaboration',
                    'Only defensive testing',
                    'Automated tools only',
                ],
                'correct_options' => ['Red team attacks with blue team defense collaboration'],
                'justifications' => [
                    'Incorrect. Purple teams include defense.',
                    'Correct! Purple teams combine red team (offensive) and blue team (defensive) collaboration.',
                    'Incorrect. Purple teams include offense.',
                    'Incorrect. Purple teams use manual techniques too.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Purple Team',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Purple Team', 'Collaborative Testing'],
                    'tags' => ['purple-team', 'red-team', 'blue-team'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Threat-informed defense assessments use:',
                'options' => [
                    'Generic vulnerability scans',
                    'Real-world threat intelligence to guide testing',
                    'Compliance checklists only',
                    'Random testing',
                ],
                'correct_options' => ['Real-world threat intelligence to guide testing'],
                'justifications' => [
                    'Incorrect. Goes beyond generic scanning.',
                    'Correct! Threat-informed assessments use actual threat actor TTPs to guide testing priorities.',
                    'Incorrect. Focuses on threats, not just compliance.',
                    'Incorrect. Testing is targeted, not random.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Threat-Informed Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Threat Intelligence', 'MITRE ATT&CK'],
                    'tags' => ['threat-informed', 'intelligence', 'ttp'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security Control Validation platforms differ from vulnerability scanners by:',
                'options' => [
                    'Finding more vulnerabilities',
                    'Testing if security controls actually block attacks',
                    'Being slower',
                    'Requiring more permissions',
                ],
                'correct_options' => ['Testing if security controls actually block attacks'],
                'justifications' => [
                    'Incorrect. Focus is control effectiveness, not vulnerability discovery.',
                    'Correct! Control validation tests whether security controls actually prevent/detect attacks.',
                    'Incorrect. Can be faster for specific tests.',
                    'Incorrect. Permission needs vary by test.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Control Validation',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Security Control Validation', 'Effectiveness Testing'],
                    'tags' => ['control-validation', 'effectiveness', 'testing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Automated security assessment challenges include:',
                'options' => [
                    'Too much accuracy',
                    'Context understanding and business logic flaws',
                    'Being too slow',
                    'Finding too few issues',
                ],
                'correct_options' => ['Context understanding and business logic flaws'],
                'justifications' => [
                    'Incorrect. Accuracy can vary.',
                    'Correct! Automated tools struggle with context-dependent issues and business logic flaws.',
                    'Incorrect. Automation is typically faster.',
                    'Incorrect. Often find many issues, including false positives.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Automation Challenges',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Automation Limitations', 'Manual Testing Needs'],
                    'tags' => ['automation', 'limitations', 'context'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Compliance and Regulatory Assessments (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy impact assessments (PIAs) for GDPR must:',
                'options' => [
                    'Only document data types',
                    'Assess risks to individual rights and freedoms',
                    'Focus on technical controls only',
                    'Be done annually',
                ],
                'correct_options' => ['Assess risks to individual rights and freedoms'],
                'justifications' => [
                    'Incorrect. PIAs are comprehensive assessments.',
                    'Correct! GDPR PIAs must assess processing risks to individuals\' rights and freedoms.',
                    'Incorrect. Must include organizational measures.',
                    'Incorrect. Required when high risk processing changes.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Privacy Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['GDPR PIA', 'Privacy Assessment'],
                    'tags' => ['privacy', 'gdpr', 'pia'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Supply chain security assessments evaluate:',
                'options' => [
                    'Only direct vendors',
                    'Third-party risks throughout the supply chain',
                    'Internal systems only',
                    'Pricing models',
                ],
                'correct_options' => ['Third-party risks throughout the supply chain'],
                'justifications' => [
                    'Incorrect. Must assess sub-suppliers too.',
                    'Correct! Supply chain assessments evaluate risks from all third parties in the chain.',
                    'Incorrect. Focus is on external dependencies.',
                    'Incorrect. Security, not financial assessment.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Supply Chain Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Supply Chain Security', 'Third-Party Risk'],
                    'tags' => ['supply-chain', 'third-party', 'vendor'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'SOC 2 Type II assessments differ from Type I by:',
                'options' => [
                    'Being less detailed',
                    'Testing operating effectiveness over time',
                    'Only reviewing policies',
                    'Taking less time',
                ],
                'correct_options' => ['Testing operating effectiveness over time'],
                'justifications' => [
                    'Incorrect. Type II is more comprehensive.',
                    'Correct! Type II tests control operating effectiveness over a period (usually 6-12 months).',
                    'Incorrect. Type II includes testing implementation.',
                    'Incorrect. Type II takes longer due to observation period.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'SOC 2 Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['SOC 2', 'Type II Audit'],
                    'tags' => ['soc2', 'compliance', 'audit'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Continuous compliance monitoring requires:',
                'options' => [
                    'Annual audits only',
                    'Real-time control effectiveness tracking',
                    'Manual reviews',
                    'Periodic snapshots',
                ],
                'correct_options' => ['Real-time control effectiveness tracking'],
                'justifications' => [
                    'Incorrect. Continuous means ongoing, not annual.',
                    'Correct! Continuous compliance monitors control effectiveness in real-time or near real-time.',
                    'Incorrect. Automation is key for continuous monitoring.',
                    'Incorrect. Continuous means ongoing, not periodic.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Continuous Compliance',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Continuous Monitoring', 'Compliance Automation'],
                    'tags' => ['continuous', 'compliance', 'monitoring'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'AI system security assessments must include:',
                'options' => [
                    'Only traditional security testing',
                    'Adversarial ML attacks and bias testing',
                    'Performance testing only',
                    'User interface testing',
                ],
                'correct_options' => ['Adversarial ML attacks and bias testing'],
                'justifications' => [
                    'Incorrect. AI systems have unique risks.',
                    'Correct! AI assessments must test for adversarial attacks, model poisoning, and bias.',
                    'Incorrect. Security goes beyond performance.',
                    'Incorrect. AI models may not have traditional UIs.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'AI Security Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['AI Security', 'ML Attacks', 'Bias Testing'],
                    'tags' => ['ai', 'ml', 'adversarial'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Blockchain security assessments focus on:',
                'options' => [
                    'Database security only',
                    'Smart contract vulnerabilities and consensus mechanisms',
                    'Network speed',
                    'User interfaces',
                ],
                'correct_options' => ['Smart contract vulnerabilities and consensus mechanisms'],
                'justifications' => [
                    'Incorrect. Blockchain is not a traditional database.',
                    'Correct! Blockchain assessments examine smart contract code and consensus algorithm security.',
                    'Incorrect. Performance is separate from security.',
                    'Incorrect. Core blockchain security is backend-focused.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Blockchain Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Blockchain Security', 'Smart Contract Audit'],
                    'tags' => ['blockchain', 'smart-contracts', 'consensus'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Quantum computing impact on security assessments includes:',
                'options' => [
                    'No changes needed',
                    'Evaluating crypto-agility and post-quantum readiness',
                    'Faster scanning only',
                    'Reduced encryption needs',
                ],
                'correct_options' => ['Evaluating crypto-agility and post-quantum readiness'],
                'justifications' => [
                    'Incorrect. Quantum computing requires major changes.',
                    'Correct! Assessments must evaluate ability to migrate to post-quantum cryptography.',
                    'Incorrect. Impact is on cryptography, not just speed.',
                    'Incorrect. Encryption needs increase, not decrease.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Quantum Readiness',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Post-Quantum Crypto', 'Crypto-Agility'],
                    'tags' => ['quantum', 'cryptography', 'future'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'IoT security assessments must address:',
                'options' => [
                    'Only device security',
                    'Device, communication, cloud, and lifecycle security',
                    'Network security only',
                    'Application security only',
                ],
                'correct_options' => ['Device, communication, cloud, and lifecycle security'],
                'justifications' => [
                    'Incorrect. IoT involves entire ecosystem.',
                    'Correct! IoT assessments cover devices, protocols, backend systems, and update mechanisms.',
                    'Incorrect. Must assess all IoT components.',
                    'Incorrect. IoT includes hardware and infrastructure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'IoT Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['IoT Security', 'Device Assessment'],
                    'tags' => ['iot', 'embedded', 'lifecycle'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => '5G network security assessments include:',
                'options' => [
                    'Traditional network testing only',
                    'Network slicing, edge computing, and virtualization security',
                    'Radio frequency testing only',
                    'SIM card security only',
                ],
                'correct_options' => ['Network slicing, edge computing, and virtualization security'],
                'justifications' => [
                    'Incorrect. 5G has unique architectures.',
                    'Correct! 5G assessments cover network slicing isolation, MEC security, and NFV risks.',
                    'Incorrect. 5G security goes beyond radio layer.',
                    'Incorrect. 5G uses more than traditional SIMs.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => '5G Security Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['5G Security', 'Network Slicing', 'MEC'],
                    'tags' => ['5g', 'telecom', 'edge'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security assessment metrics should focus on:',
                'options' => [
                    'Number of vulnerabilities only',
                    'Risk reduction and control effectiveness',
                    'Time to complete',
                    'Cost of testing',
                ],
                'correct_options' => ['Risk reduction and control effectiveness'],
                'justifications' => [
                    'Incorrect. Quality matters more than quantity.',
                    'Correct! Effective metrics measure actual risk reduction and control effectiveness, not just findings.',
                    'Incorrect. Speed is secondary to effectiveness.',
                    'Incorrect. Value delivered matters more than cost.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Assessment Metrics',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Security Metrics', 'KPIs', 'Effectiveness'],
                    'tags' => ['metrics', 'kpi', 'effectiveness'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Advanced Assessment Techniques (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Threat hunting differs from vulnerability assessment by:',
                'options' => [
                    'Using automated tools only',
                    'Proactively seeking hidden threats',
                    'Following compliance checklists',
                    'Being less technical',
                ],
                'correct_options' => ['Proactively seeking hidden threats'],
                'justifications' => [
                    'Incorrect. Threat hunting uses manual techniques too.',
                    'Correct! Threat hunting proactively searches for threats that evade existing controls.',
                    'Incorrect. Threat hunting is threat-focused, not compliance.',
                    'Incorrect. Threat hunting requires deep technical skills.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Threat Hunting',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Threat Hunting', 'Proactive Security'],
                    'tags' => ['threat-hunting', 'proactive', 'advanced'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Adversary emulation assessments:',
                'options' => [
                    'Use random attack techniques',
                    'Mimic specific threat actor behaviors',
                    'Only scan for vulnerabilities',
                    'Focus on compliance',
                ],
                'correct_options' => ['Mimic specific threat actor behaviors'],
                'justifications' => [
                    'Incorrect. Emulation is targeted, not random.',
                    'Correct! Adversary emulation replicates specific threat actors\' TTPs to test defenses.',
                    'Incorrect. Goes beyond scanning to active exploitation.',
                    'Incorrect. Focus is on real threats, not compliance.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Adversary Emulation',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Adversary Emulation', 'Threat Actor TTPs'],
                    'tags' => ['adversary', 'emulation', 'ttp'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Assumed breach assessments start with:',
                'options' => [
                    'Perimeter testing',
                    'Assuming attackers are already inside',
                    'Password audits',
                    'Firewall reviews',
                ],
                'correct_options' => ['Assuming attackers are already inside'],
                'justifications' => [
                    'Incorrect. Assumes perimeter is already breached.',
                    'Correct! Assumed breach testing starts with attackers already having internal access.',
                    'Incorrect. Assumes initial compromise occurred.',
                    'Incorrect. Focuses on post-breach activities.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Assumed Breach',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Assumed Breach', 'Post-Compromise Testing'],
                    'tags' => ['assumed-breach', 'internal', 'lateral-movement'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cyber range assessments provide:',
                'options' => [
                    'Production testing only',
                    'Safe environment for destructive testing',
                    'Compliance checking',
                    'User training only',
                ],
                'correct_options' => ['Safe environment for destructive testing'],
                'justifications' => [
                    'Incorrect. Cyber ranges are isolated from production.',
                    'Correct! Cyber ranges provide safe environments for testing attacks that would harm production.',
                    'Incorrect. Focus is on security testing, not compliance.',
                    'Incorrect. Used for testing, though can support training.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Cyber Range',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Cyber Range', 'Isolated Testing'],
                    'tags' => ['cyber-range', 'simulation', 'testing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Attack surface management involves:',
                'options' => [
                    'Internal assets only',
                    'Continuous discovery and monitoring of all exposed assets',
                    'Annual reviews',
                    'Known assets only',
                ],
                'correct_options' => ['Continuous discovery and monitoring of all exposed assets'],
                'justifications' => [
                    'Incorrect. Includes external-facing assets.',
                    'Correct! ASM continuously discovers and monitors all internet-exposed assets and services.',
                    'Incorrect. Attack surface changes constantly.',
                    'Incorrect. Must discover unknown/shadow IT assets.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Attack Surface Management',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['ASM', 'External Attack Surface'],
                    'tags' => ['asm', 'attack-surface', 'discovery'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Tabletop exercises differ from technical assessments by:',
                'options' => [
                    'Being more technical',
                    'Testing processes and decision-making',
                    'Finding more vulnerabilities',
                    'Requiring more tools',
                ],
                'correct_options' => ['Testing processes and decision-making'],
                'justifications' => [
                    'Incorrect. Tabletops are less technical.',
                    'Correct! Tabletop exercises test incident response processes and team decision-making.',
                    'Incorrect. Focus on process, not vulnerabilities.',
                    'Incorrect. Tabletops are discussion-based.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Tabletop Exercises',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Tabletop Exercise', 'Process Testing'],
                    'tags' => ['tabletop', 'process', 'incident-response'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Digital twin security assessments enable:',
                'options' => [
                    'Physical testing only',
                    'Risk-free testing on virtual replicas',
                    'Faster production changes',
                    'Compliance verification only',
                ],
                'correct_options' => ['Risk-free testing on virtual replicas'],
                'justifications' => [
                    'Incorrect. Digital twins are virtual.',
                    'Correct! Digital twins allow security testing on exact virtual replicas without production risk.',
                    'Incorrect. For testing, not production changes.',
                    'Incorrect. Used for various security tests.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Digital Twin',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Digital Twin', 'Virtual Testing'],
                    'tags' => ['digital-twin', 'simulation', 'virtual'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Chaos engineering for security involves:',
                'options' => [
                    'Creating random problems',
                    'Controlled failure injection to test resilience',
                    'Breaking production systems',
                    'Disorganized testing',
                ],
                'correct_options' => ['Controlled failure injection to test resilience'],
                'justifications' => [
                    'Incorrect. Chaos engineering is controlled, not random.',
                    'Correct! Chaos engineering uses controlled experiments to test system security resilience.',
                    'Incorrect. Uses safe methods to avoid damage.',
                    'Incorrect. Highly organized and scientific approach.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Chaos Engineering',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Chaos Engineering', 'Resilience Testing'],
                    'tags' => ['chaos-engineering', 'resilience', 'failure-injection'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security assessment false positive management requires:',
                'options' => [
                    'Ignoring all alerts',
                    'Context-aware filtering and tuning',
                    'Accepting all findings',
                    'Manual review only',
                ],
                'correct_options' => ['Context-aware filtering and tuning'],
                'justifications' => [
                    'Incorrect. Must investigate potential issues.',
                    'Correct! Effective false positive management uses context and tuning to reduce noise.',
                    'Incorrect. Must validate findings.',
                    'Incorrect. Automation helps manage volume.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'False Positive Management',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['False Positives', 'Alert Tuning'],
                    'tags' => ['false-positive', 'tuning', 'noise-reduction'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security assessment program maturity is measured by:',
                'options' => [
                    'Number of tools used',
                    'Coverage, automation, and risk reduction effectiveness',
                    'Budget size',
                    'Team size',
                ],
                'correct_options' => ['Coverage, automation, and risk reduction effectiveness'],
                'justifications' => [
                    'Incorrect. Tool quantity doesn\'t equal maturity.',
                    'Correct! Mature programs have comprehensive coverage, automation, and demonstrate risk reduction.',
                    'Incorrect. Budget doesn\'t guarantee effectiveness.',
                    'Incorrect. Team size doesn\'t ensure maturity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Assessment Maturity',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Maturity Model', 'Program Assessment'],
                    'tags' => ['maturity', 'program', 'effectiveness'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Emerging Technologies and Future Trends (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Extended Detection and Response (XDR) assessments cover:',
                'options' => [
                    'Network only',
                    'Unified visibility across endpoints, network, and cloud',
                    'Endpoint only',
                    'Manual processes',
                ],
                'correct_options' => ['Unified visibility across endpoints, network, and cloud'],
                'justifications' => [
                    'Incorrect. XDR extends beyond network.',
                    'Correct! XDR assessments verify unified threat detection across all security layers.',
                    'Incorrect. XDR includes but extends beyond endpoints.',
                    'Incorrect. XDR emphasizes automation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'XDR Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['XDR', 'Extended Detection'],
                    'tags' => ['xdr', 'detection', 'response'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security assessment of microservices requires:',
                'options' => [
                    'Monolithic testing approach',
                    'Service-by-service and inter-service communication testing',
                    'Database testing only',
                    'UI testing only',
                ],
                'correct_options' => ['Service-by-service and inter-service communication testing'],
                'justifications' => [
                    'Incorrect. Microservices need distributed testing.',
                    'Correct! Microservices require testing individual services and their interactions.',
                    'Incorrect. Must test all service layers.',
                    'Incorrect. Microservices often have no UI.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Microservices Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Microservices Security', 'Service Mesh'],
                    'tags' => ['microservices', 'distributed', 'api'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Ransomware readiness assessments evaluate:',
                'options' => [
                    'Antivirus only',
                    'Prevention, detection, response, and recovery capabilities',
                    'Backup systems only',
                    'Network security only',
                ],
                'correct_options' => ['Prevention, detection, response, and recovery capabilities'],
                'justifications' => [
                    'Incorrect. Ransomware defense requires multiple layers.',
                    'Correct! Ransomware assessments test full kill chain defense and recovery abilities.',
                    'Incorrect. Backups are one component of many.',
                    'Incorrect. Ransomware uses multiple attack vectors.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Ransomware Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Ransomware Defense', 'Recovery Testing'],
                    'tags' => ['ransomware', 'resilience', 'recovery'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Software Bill of Materials (SBOM) assessments identify:',
                'options' => [
                    'Hardware components',
                    'All software components and their vulnerabilities',
                    'User licenses',
                    'Network topology',
                ],
                'correct_options' => ['All software components and their vulnerabilities'],
                'justifications' => [
                    'Incorrect. SBOM is for software, not hardware.',
                    'Correct! SBOM assessments inventory all software components to identify supply chain risks.',
                    'Incorrect. SBOM focuses on components, not licensing.',
                    'Incorrect. SBOM is software inventory, not network.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'SBOM Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['SBOM', 'Supply Chain Security'],
                    'tags' => ['sbom', 'supply-chain', 'components'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy-preserving assessment techniques include:',
                'options' => [
                    'Full data access required',
                    'Differential privacy and homomorphic encryption',
                    'No assessment possible',
                    'Unencrypted data analysis',
                ],
                'correct_options' => ['Differential privacy and homomorphic encryption'],
                'justifications' => [
                    'Incorrect. Privacy-preserving methods avoid full access.',
                    'Correct! These techniques allow security assessment while preserving data privacy.',
                    'Incorrect. Assessment is possible with privacy.',
                    'Incorrect. Data remains encrypted during analysis.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Privacy-Preserving Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Privacy-Preserving Techniques', 'Homomorphic Encryption'],
                    'tags' => ['privacy', 'encryption', 'differential-privacy'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Secure Access Service Edge (SASE) assessments evaluate:',
                'options' => [
                    'On-premise security only',
                    'Converged network and security services delivered from cloud',
                    'Physical security',
                    'Traditional VPN only',
                ],
                'correct_options' => ['Converged network and security services delivered from cloud'],
                'justifications' => [
                    'Incorrect. SASE is cloud-delivered.',
                    'Correct! SASE assessments evaluate integrated cloud-delivered network and security services.',
                    'Incorrect. SASE is logical, not physical.',
                    'Incorrect. SASE replaces traditional VPN approaches.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'SASE Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['SASE', 'Cloud Security'],
                    'tags' => ['sase', 'cloud', 'convergence'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Operational Technology (OT) security assessments differ by:',
                'options' => [
                    'Using same IT methods',
                    'Prioritizing availability and safety over confidentiality',
                    'Ignoring physical processes',
                    'Focusing on data only',
                ],
                'correct_options' => ['Prioritizing availability and safety over confidentiality'],
                'justifications' => [
                    'Incorrect. OT requires specialized methods.',
                    'Correct! OT assessments prioritize operational availability and safety over traditional CIA.',
                    'Incorrect. Physical processes are central to OT.',
                    'Incorrect. OT focuses on physical world impact.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'OT Assessment',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['OT Security', 'ICS Assessment'],
                    'tags' => ['ot', 'ics', 'industrial'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Confidential computing assessments verify:',
                'options' => [
                    'Data at rest encryption only',
                    'Protection of data during processing in memory',
                    'Network encryption only',
                    'Storage encryption only',
                ],
                'correct_options' => ['Protection of data during processing in memory'],
                'justifications' => [
                    'Incorrect. Goes beyond data at rest.',
                    'Correct! Confidential computing protects data while being processed in CPU/memory.',
                    'Incorrect. Focuses on compute, not just network.',
                    'Incorrect. Protects data in use, not just storage.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Confidential Computing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Confidential Computing', 'TEE'],
                    'tags' => ['confidential-computing', 'tee', 'memory-encryption'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Deception technology assessments test:',
                'options' => [
                    'User awareness only',
                    'Decoy effectiveness in detecting and misdirecting attackers',
                    'Network performance',
                    'Compliance requirements',
                ],
                'correct_options' => ['Decoy effectiveness in detecting and misdirecting attackers'],
                'justifications' => [
                    'Incorrect. Tests technical deception systems.',
                    'Correct! Deception assessments verify honeypots/decoys detect and mislead attackers effectively.',
                    'Incorrect. Focus is security, not performance.',
                    'Incorrect. Deception is for detection, not compliance.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Deception Technology',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Deception Technology', 'Honeypots'],
                    'tags' => ['deception', 'honeypot', 'decoy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Assessment automation orchestration platforms should:',
                'options' => [
                    'Replace all security staff',
                    'Coordinate tools while maintaining human oversight',
                    'Run without configuration',
                    'Focus on single tools',
                ],
                'correct_options' => ['Coordinate tools while maintaining human oversight'],
                'justifications' => [
                    'Incorrect. Automation augments human expertise.',
                    'Correct! Orchestration platforms coordinate multiple tools while humans provide oversight and context.',
                    'Incorrect. Requires careful configuration.',
                    'Incorrect. Value is in multi-tool coordination.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Assessment Orchestration',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Assessment & Audit Strategies',
                    'references' => ['Security Orchestration', 'SOAR'],
                    'tags' => ['orchestration', 'automation', 'soar'],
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

        $this->command->info('Successfully seeded '.count($questions).' D6L1 Assessment & Audit draft questions');
    }
}
