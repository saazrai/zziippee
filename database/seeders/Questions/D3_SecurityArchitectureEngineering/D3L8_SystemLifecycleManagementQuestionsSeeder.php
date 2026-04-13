<?php

namespace Database\Seeders\Questions\D3_SecurityArchitectureEngineering;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D3L8_SystemLifecycleManagementQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D3L8 System Lifecycle Management Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Stakeholder Needs - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security requirements should be gathered from:',
                'options' => [
                    'IT department only',
                    'All relevant stakeholders',
                    'Vendors only',
                    'Management only',
                ],
                'correct_options' => ['All relevant stakeholders'],
                'justifications' => [
                    'Incorrect. IT is one stakeholder among many.',
                    'Correct! Security requirements must consider business, legal, compliance, and technical stakeholder needs.',
                    'Incorrect. Vendors provide input but aren\'t sole source.',
                    'Incorrect. End users and technical staff input needed too.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Stakeholder Needs',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Requirements Gathering', 'Stakeholder Analysis', 'SDLC'],
                    'tags' => ['stakeholders', 'requirements'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Requirements Types - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Functional security requirements describe:',
                'options' => [
                    'What the system should do',
                    'How fast it should work',
                    'How much it should cost',
                    'When it should be delivered',
                ],
                'correct_options' => ['What the system should do'],
                'justifications' => [
                    'Correct! Functional requirements define security features and capabilities the system must provide.',
                    'Incorrect. Performance is non-functional.',
                    'Incorrect. Cost is a constraint, not requirement.',
                    'Incorrect. Schedule is project management.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Requirements Analysis',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Functional Requirements', 'Security Features', 'Requirements Types'],
                    'tags' => ['requirements', 'functional'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Non-functional Requirements - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security performance requirements are classified as:',
                'options' => [
                    'Functional requirements',
                    'Non-functional requirements',
                    'Optional features',
                    'User stories',
                ],
                'correct_options' => ['Non-functional requirements'],
                'justifications' => [
                    'Incorrect. Performance is quality attribute.',
                    'Correct! Non-functional requirements define quality attributes like performance, reliability, and usability.',
                    'Incorrect. Security performance is mandatory.',
                    'Incorrect. User stories describe functionality.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Requirements Analysis',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Non-functional Requirements', 'Quality Attributes', 'Performance'],
                    'tags' => ['requirements', 'non-functional'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Architecture - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security architecture should be designed:',
                'options' => [
                    'After coding is complete',
                    'During requirements and design phases',
                    'Only if problems occur',
                    'By vendors only',
                ],
                'correct_options' => ['During requirements and design phases'],
                'justifications' => [
                    'Incorrect. Too late to be effective.',
                    'Correct! Security architecture must be integrated early to avoid costly retrofitting.',
                    'Incorrect. Proactive, not reactive.',
                    'Incorrect. Organization owns architecture.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Architectural Design',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Security Architecture', 'Design Phase', 'Early Integration'],
                    'tags' => ['architecture', 'design-phase'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Threat Modeling Timing - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Threat modeling is **MOST** effective when performed:',
                'options' => [
                    'After deployment',
                    'During design phase',
                    'Only for critical systems',
                    'By external auditors only',
                ],
                'correct_options' => ['During design phase'],
                'justifications' => [
                    'Incorrect. Too late to influence design.',
                    'Correct! Design-phase threat modeling allows security to be built in rather than bolted on.',
                    'Incorrect. All systems benefit.',
                    'Incorrect. Development team should own.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Architectural Design',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Threat Modeling', 'Design Security', 'STRIDE'],
                    'tags' => ['threat-modeling', 'timing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Secure Coding - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Secure coding practices should include:',
                'options' => [
                    'Fast development only',
                    'Input validation and output encoding',
                    'Complex algorithms',
                    'Minimal documentation',
                ],
                'correct_options' => ['Input validation and output encoding'],
                'justifications' => [
                    'Incorrect. Speed without security is dangerous.',
                    'Correct! Validating input and encoding output prevents injection attacks and XSS.',
                    'Incorrect. Complexity increases vulnerabilities.',
                    'Incorrect. Documentation is essential.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Development Implementation',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Secure Coding', 'Input Validation', 'OWASP'],
                    'tags' => ['secure-coding', 'validation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Code Reviews - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security code reviews are **MOST** effective when:',
                'options' => [
                    'Done only at project end',
                    'Integrated into development process',
                    'Performed by developers only',
                    'Automated only',
                ],
                'correct_options' => ['Integrated into development process'],
                'justifications' => [
                    'Incorrect. Too late to fix efficiently.',
                    'Correct! Continuous reviews catch issues early when fixes are cheaper.',
                    'Incorrect. Independent review adds value.',
                    'Incorrect. Human review catches logic flaws.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Development Implementation',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Code Review', 'Peer Review', 'Security Testing'],
                    'tags' => ['code-review', 'process'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Integration Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'System integration introduces security risks through:',
                'options' => [
                    'Improved functionality',
                    'Interface vulnerabilities and trust boundaries',
                    'Better performance',
                    'Code reuse',
                ],
                'correct_options' => ['Interface vulnerabilities and trust boundaries'],
                'justifications' => [
                    'Incorrect. Functionality isn\'t a risk.',
                    'Correct! Integration points create new attack surfaces and trust relationship complexities.',
                    'Incorrect. Performance isn\'t inherently risky.',
                    'Incorrect. Reuse can improve security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'System Integration',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Integration Security', 'Interface Testing', 'Trust Boundaries'],
                    'tags' => ['integration', 'interfaces'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Testing Types - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Static Application Security Testing (SAST) analyzes:',
                'options' => [
                    'Running applications',
                    'Source code without execution',
                    'Network traffic',
                    'User behavior',
                ],
                'correct_options' => ['Source code without execution'],
                'justifications' => [
                    'Incorrect. That\'s dynamic testing.',
                    'Correct! SAST examines source code, bytecode, or binaries without running the application.',
                    'Incorrect. That\'s network analysis.',
                    'Incorrect. That\'s behavioral analysis.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Verification Validation',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['SAST', 'Static Analysis', 'Code Security'],
                    'tags' => ['sast', 'testing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Dynamic Testing - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'DAST (Dynamic Application Security Testing) is best for finding:',
                'options' => [
                    'Syntax errors',
                    'Runtime vulnerabilities',
                    'Code style issues',
                    'Documentation problems',
                ],
                'correct_options' => ['Runtime vulnerabilities'],
                'justifications' => [
                    'Incorrect. Compilers find syntax errors.',
                    'Correct! DAST finds vulnerabilities that only appear during execution like authentication bypasses.',
                    'Incorrect. Style is static analysis.',
                    'Incorrect. Not DAST\'s purpose.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Verification Validation',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['DAST', 'Dynamic Testing', 'Runtime Security'],
                    'tags' => ['dast', 'runtime-testing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Deployment Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Secure deployment requires:',
                'options' => [
                    'Quick installation only',
                    'Hardened configurations and secure defaults',
                    'Minimal testing',
                    'Open access for troubleshooting',
                ],
                'correct_options' => ['Hardened configurations and secure defaults'],
                'justifications' => [
                    'Incorrect. Security over speed.',
                    'Correct! Production deployments must use security baselines and remove unnecessary services.',
                    'Incorrect. Thorough testing required.',
                    'Incorrect. Access must be controlled.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Transition Deployment',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Secure Deployment', 'Hardening', 'Production Security'],
                    'tags' => ['deployment', 'hardening'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Change Management - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security change management ensures:',
                'options' => [
                    'Fast changes',
                    'Assessed and approved modifications',
                    'No changes allowed',
                    'Developer-only approval',
                ],
                'correct_options' => ['Assessed and approved modifications'],
                'justifications' => [
                    'Incorrect. Control over speed.',
                    'Correct! Changes must be evaluated for security impact and approved before implementation.',
                    'Incorrect. Changes are necessary.',
                    'Incorrect. Multiple stakeholders involved.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Operations Maintenance',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Change Management', 'Change Control', 'Security Impact'],
                    'tags' => ['change-management', 'control'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Patch Management - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security patches should be:',
                'options' => [
                    'Applied immediately to all systems',
                    'Tested then deployed based on criticality',
                    'Avoided to maintain stability',
                    'Applied annually',
                ],
                'correct_options' => ['Tested then deployed based on criticality'],
                'justifications' => [
                    'Incorrect. Testing prevents breaking systems.',
                    'Correct! Patches need testing but critical vulnerabilities require rapid deployment.',
                    'Incorrect. Leaves vulnerabilities exposed.',
                    'Incorrect. Too infrequent for security.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Operations Maintenance',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Patch Management', 'Vulnerability Management', 'Updates'],
                    'tags' => ['patches', 'updates'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Secure Disposal - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'System retirement must include:',
                'options' => [
                    'Simply powering off systems',
                    'Data sanitization and license recovery',
                    'Donating equipment as-is',
                    'Archiving everything forever',
                ],
                'correct_options' => ['Data sanitization and license recovery'],
                'justifications' => [
                    'Incorrect. Data remains on media.',
                    'Correct! Proper retirement includes secure data destruction and software license management.',
                    'Incorrect. Data exposure risk.',
                    'Incorrect. Retention has limits.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Retirement Disposal',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Secure Disposal', 'Data Sanitization', 'Decommissioning'],
                    'tags' => ['disposal', 'sanitization'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SDLC Models - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Agile development improves security through:',
                'options' => [
                    'Avoiding documentation',
                    'Iterative security testing and feedback',
                    'Skipping planning phases',
                    'Reducing team size',
                ],
                'correct_options' => ['Iterative security testing and feedback'],
                'justifications' => [
                    'Incorrect. Documentation remains important.',
                    'Correct! Agile\'s short iterations enable continuous security integration and rapid issue resolution.',
                    'Incorrect. Planning still required.',
                    'Incorrect. Team size varies.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Development Implementation',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Agile Security', 'DevSecOps', 'Iterative Development'],
                    'tags' => ['agile', 'sdlc'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security by Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a secure SDLC for a financial application. The **MOST** comprehensive approach includes:',
                'options' => [
                    'Security testing at the end only',
                    'Security requirements, threat modeling, secure coding, and continuous testing',
                    'Relying on vendor security',
                    'Firewall protection only',
                ],
                'correct_options' => ['Security requirements, threat modeling, secure coding, and continuous testing'],
                'justifications' => [
                    'Incorrect. Too late and limited.',
                    'Correct! Comprehensive security requires integration throughout SDLC phases with continuous validation.',
                    'Incorrect. Organization owns security.',
                    'Incorrect. Application security needs more.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Architectural Design',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Secure SDLC', 'Financial Security', 'Comprehensive Design'],
                    'tags' => ['sdlc-design', 'financial'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100...
            // Requirements Traceability - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security requirements traceability ensures:',
                'options' => [
                    'Fast development',
                    'Requirements are implemented and tested',
                    'Lower costs',
                    'Fewer meetings',
                ],
                'correct_options' => ['Requirements are implemented and tested'],
                'justifications' => [
                    'Incorrect. Traceability adds rigor.',
                    'Correct! Traceability tracks requirements from definition through implementation and testing.',
                    'Incorrect. May increase initial costs.',
                    'Incorrect. Not about meeting reduction.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Requirements Analysis',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Requirements Traceability', 'Verification', 'Compliance'],
                    'tags' => ['traceability', 'requirements'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Misuse Cases - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Misuse cases in requirements analysis help identify:',
                'options' => [
                    'Normal system usage',
                    'Potential attack scenarios',
                    'Performance requirements',
                    'User preferences',
                ],
                'correct_options' => ['Potential attack scenarios'],
                'justifications' => [
                    'Incorrect. Use cases cover normal usage.',
                    'Correct! Misuse cases document how attackers might abuse system functionality.',
                    'Incorrect. Not performance-related.',
                    'Incorrect. Not about preferences.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Requirements Analysis',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Misuse Cases', 'Abuse Cases', 'Attack Scenarios'],
                    'tags' => ['misuse-cases', 'analysis'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Patterns - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security design patterns provide:',
                'options' => [
                    'Exact code to copy',
                    'Reusable solutions to common problems',
                    'Performance optimization',
                    'User interface designs',
                ],
                'correct_options' => ['Reusable solutions to common problems'],
                'justifications' => [
                    'Incorrect. Patterns are templates, not code.',
                    'Correct! Security patterns offer proven solutions to recurring security challenges.',
                    'Incorrect. Focus is security, not performance.',
                    'Incorrect. Security patterns, not UI.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Architectural Design',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Design Patterns', 'Security Patterns', 'Architecture'],
                    'tags' => ['patterns', 'reusable'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // DevSecOps - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'DevSecOps integrates security by:',
                'options' => [
                    'Adding security team to DevOps',
                    'Automating security throughout CI/CD pipeline',
                    'Slowing down releases',
                    'Removing operations team',
                ],
                'correct_options' => ['Automating security throughout CI/CD pipeline'],
                'justifications' => [
                    'Incorrect. More than team addition.',
                    'Correct! DevSecOps embeds automated security testing and controls in continuous integration/deployment.',
                    'Incorrect. Aims to maintain velocity.',
                    'Incorrect. Operations remains crucial.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Development Implementation',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['DevSecOps', 'CI/CD Security', 'Automation'],
                    'tags' => ['devsecops', 'automation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // API Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'API integration security requires:',
                'options' => [
                    'Open access for ease',
                    'Authentication, authorization, and rate limiting',
                    'Network firewall only',
                    'HTTPS only',
                ],
                'correct_options' => ['Authentication, authorization, and rate limiting'],
                'justifications' => [
                    'Incorrect. APIs need protection.',
                    'Correct! APIs require identity verification, access control, and abuse prevention through rate limits.',
                    'Incorrect. Application-layer security needed.',
                    'Incorrect. Transport security insufficient alone.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'System Integration',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['API Security', 'OAuth', 'Rate Limiting'],
                    'tags' => ['api-security', 'integration'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Metrics - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Effective security metrics during operations should measure:',
                'options' => [
                    'Lines of code only',
                    'Risk reduction and control effectiveness',
                    'Developer happiness',
                    'Budget spending only',
                ],
                'correct_options' => ['Risk reduction and control effectiveness'],
                'justifications' => [
                    'Incorrect. Code volume irrelevant.',
                    'Correct! Metrics must show how security controls reduce risk and their operational effectiveness.',
                    'Incorrect. Not a security metric.',
                    'Incorrect. Budget doesn\'t indicate security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Operations Maintenance',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Security Metrics', 'KPIs', 'Risk Measurement'],
                    'tags' => ['metrics', 'effectiveness'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Configuration Management - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security configuration management prevents:',
                'options' => [
                    'All changes',
                    'Configuration drift and unauthorized changes',
                    'System updates',
                    'Documentation',
                ],
                'correct_options' => ['Configuration drift and unauthorized changes'],
                'justifications' => [
                    'Incorrect. Manages, not prevents changes.',
                    'Correct! Configuration management maintains secure baselines and detects unauthorized modifications.',
                    'Incorrect. Updates are managed, not prevented.',
                    'Incorrect. Enhances documentation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Operations Maintenance',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Configuration Management', 'Baseline Security', 'Change Control'],
                    'tags' => ['configuration', 'drift'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Compliance Validation - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security compliance validation should occur:',
                'options' => [
                    'Only during audits',
                    'Continuously throughout lifecycle',
                    'At project start only',
                    'Never - it slows development',
                ],
                'correct_options' => ['Continuously throughout lifecycle'],
                'justifications' => [
                    'Incorrect. Too infrequent.',
                    'Correct! Continuous compliance ensures requirements are met throughout system life.',
                    'Incorrect. Requirements may change.',
                    'Incorrect. Compliance is mandatory.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Verification Validation',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Compliance Validation', 'Continuous Compliance', 'Audit'],
                    'tags' => ['compliance', 'validation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Blue-Green Deployment - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Blue-green deployments enhance security by:',
                'options' => [
                    'Using two colors',
                    'Enabling rapid rollback if issues detected',
                    'Doubling infrastructure costs',
                    'Avoiding testing',
                ],
                'correct_options' => ['Enabling rapid rollback if issues detected'],
                'justifications' => [
                    'Incorrect. Colors are just labels.',
                    'Correct! Parallel environments allow instant rollback if security issues emerge post-deployment.',
                    'Incorrect. Cost is a tradeoff, not benefit.',
                    'Incorrect. Testing still required.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Transition Deployment',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Blue-Green Deployment', 'Rollback', 'Zero Downtime'],
                    'tags' => ['deployment', 'blue-green'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Retention - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'System retirement data retention is determined by:',
                'options' => [
                    'IT preferences',
                    'Legal and regulatory requirements',
                    'Storage costs only',
                    'Random selection',
                ],
                'correct_options' => ['Legal and regulatory requirements'],
                'justifications' => [
                    'Incorrect. Legal requirements override preferences.',
                    'Correct! Data retention periods are mandated by laws, regulations, and business needs.',
                    'Incorrect. Compliance overrides cost.',
                    'Incorrect. Must follow requirements.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Retirement Disposal',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Data Retention', 'Legal Requirements', 'Compliance'],
                    'tags' => ['retention', 'compliance'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Lifecycle Integration - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a comprehensive security integration strategy for a healthcare system lifecycle. The **OPTIMAL** approach prioritizes:',
                'options' => [
                    'Speed of development only',
                    'Privacy by design, continuous compliance, and secure decommissioning',
                    'Minimal documentation',
                    'Vendor management only',
                ],
                'correct_options' => ['Privacy by design, continuous compliance, and secure decommissioning'],
                'justifications' => [
                    'Incorrect. Healthcare requires careful security.',
                    'Correct! Healthcare systems need privacy from inception, ongoing HIPAA compliance, and secure data disposal.',
                    'Incorrect. Documentation critical for healthcare.',
                    'Incorrect. Internal security equally important.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Stakeholder Needs',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Healthcare Security', 'HIPAA', 'Lifecycle Security'],
                    'tags' => ['healthcare', 'integration'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Continue adding more questions...
        $additionalQuestions = [
            // Waterfall vs Agile - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Waterfall methodology is preferred for security when:',
                'options' => [
                    'Requirements change frequently',
                    'Fixed requirements with regulatory compliance',
                    'Rapid prototyping needed',
                    'User feedback is continuous',
                ],
                'correct_options' => ['Fixed requirements with regulatory compliance'],
                'justifications' => [
                    'Incorrect. Agile handles change better.',
                    'Correct! Waterfall\'s structured phases work well for stable requirements with compliance needs.',
                    'Incorrect. Agile supports prototyping.',
                    'Incorrect. Agile enables continuous feedback.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Development Implementation',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['SDLC Models', 'Waterfall', 'Compliance'],
                    'tags' => ['waterfall', 'methodology'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Sprint Planning - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security user stories in Agile sprints should:',
                'options' => [
                    'Be handled in separate security sprints',
                    'Integrate with feature development stories',
                    'Wait until final sprint',
                    'Be optional based on time',
                ],
                'correct_options' => ['Integrate with feature development stories'],
                'justifications' => [
                    'Incorrect. Separating security delays integration.',
                    'Correct! Security stories alongside features ensure security is built in, not bolted on.',
                    'Incorrect. Too late for effective security.',
                    'Incorrect. Security is never optional.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Development Implementation',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Agile Security', 'User Stories', 'Sprint Planning'],
                    'tags' => ['agile', 'sprint-planning'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Architecture Review - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security architecture reviews should examine:',
                'options' => [
                    'Code syntax only',
                    'Design patterns and threat models',
                    'User interface design',
                    'Marketing requirements',
                ],
                'correct_options' => ['Design patterns and threat models'],
                'justifications' => [
                    'Incorrect. Architecture is higher-level than code.',
                    'Correct! Architecture reviews evaluate design decisions and their security implications.',
                    'Incorrect. UI is separate from security architecture.',
                    'Incorrect. Marketing isn\'t architectural concern.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Architectural Design',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Architecture Review', 'Design Patterns', 'Threat Models'],
                    'tags' => ['architecture-review', 'design'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Test Automation - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Automated security testing in CI/CD pipelines should:',
                'options' => [
                    'Replace all manual testing',
                    'Complement manual security reviews',
                    'Run only nightly',
                    'Focus on performance only',
                ],
                'correct_options' => ['Complement manual security reviews'],
                'justifications' => [
                    'Incorrect. Manual testing finds logic/design flaws.',
                    'Correct! Automation handles repetitive tests while humans evaluate complex security logic.',
                    'Incorrect. Should run on every commit.',
                    'Incorrect. Must test security, not just performance.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Verification Validation',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Test Automation', 'CI/CD', 'Security Testing'],
                    'tags' => ['automation', 'ci-cd'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Container Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Container image security requires:',
                'options' => [
                    'Using latest tags always',
                    'Scanning for vulnerabilities before deployment',
                    'Root access in containers',
                    'Shared registries only',
                ],
                'correct_options' => ['Scanning for vulnerabilities before deployment'],
                'justifications' => [
                    'Incorrect. Latest tags are unpredictable.',
                    'Correct! Container scanning identifies vulnerable dependencies before production use.',
                    'Incorrect. Containers should run non-root.',
                    'Incorrect. Private registries more secure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Development Implementation',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Container Security', 'Image Scanning', 'DevSecOps'],
                    'tags' => ['containers', 'scanning'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Infrastructure as Code - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Infrastructure as Code (IaC) security best practices include:',
                'options' => [
                    'Manual configuration for flexibility',
                    'Policy-as-code and automated compliance checks',
                    'Avoiding version control',
                    'Direct production changes',
                ],
                'correct_options' => ['Policy-as-code and automated compliance checks'],
                'justifications' => [
                    'Incorrect. Manual config leads to drift.',
                    'Correct! IaC enables consistent security policies enforced through automated validation.',
                    'Incorrect. Version control is essential.',
                    'Incorrect. Changes through code, not direct.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Transition Deployment',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['IaC', 'Policy as Code', 'Compliance Automation'],
                    'tags' => ['iac', 'policy-as-code'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Monitoring Integration - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security monitoring during operations should:',
                'options' => [
                    'Focus on network traffic only',
                    'Integrate application, system, and network logs',
                    'Alert on everything',
                    'Run weekly reports only',
                ],
                'correct_options' => ['Integrate application, system, and network logs'],
                'justifications' => [
                    'Incorrect. Application logs reveal attacks too.',
                    'Correct! Comprehensive monitoring correlates events across all layers for complete visibility.',
                    'Incorrect. Alert fatigue reduces effectiveness.',
                    'Incorrect. Real-time monitoring needed.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Operations Maintenance',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Security Monitoring', 'Log Integration', 'SIEM'],
                    'tags' => ['monitoring', 'logging'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Response Planning - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Incident response procedures should be developed:',
                'options' => [
                    'After an incident occurs',
                    'During system design and updated regularly',
                    'By external consultants only',
                    'For critical systems only',
                ],
                'correct_options' => ['During system design and updated regularly'],
                'justifications' => [
                    'Incorrect. Too late for effective response.',
                    'Correct! Proactive planning ensures rapid, effective response when incidents occur.',
                    'Incorrect. Internal knowledge crucial.',
                    'Incorrect. All systems need response plans.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Operations Maintenance',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Incident Response', 'IR Planning', 'Preparedness'],
                    'tags' => ['incident-response', 'planning'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Decommissioning Process - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'System decommissioning checklist must include:',
                'options' => [
                    'Hardware disposal only',
                    'Data migration, sanitization, and access revocation',
                    'Simple shutdown',
                    'Archive creation only',
                ],
                'correct_options' => ['Data migration, sanitization, and access revocation'],
                'justifications' => [
                    'Incorrect. Data and access equally important.',
                    'Correct! Complete decommissioning addresses data, hardware, access, and documentation.',
                    'Incorrect. Leaves data and access exposed.',
                    'Incorrect. More steps required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Retirement Disposal',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Decommissioning', 'Data Migration', 'Access Management'],
                    'tags' => ['decommissioning', 'checklist'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Stakeholder Communication - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security status should be communicated to stakeholders:',
                'options' => [
                    'Only when breaches occur',
                    'Regularly with appropriate detail levels',
                    'In technical jargon only',
                    'Annually only',
                ],
                'correct_options' => ['Regularly with appropriate detail levels'],
                'justifications' => [
                    'Incorrect. Proactive communication builds trust.',
                    'Correct! Regular updates tailored to audience ensure informed decision-making.',
                    'Incorrect. Must be understandable.',
                    'Incorrect. Too infrequent.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Stakeholder Needs',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Stakeholder Communication', 'Reporting', 'Transparency'],
                    'tags' => ['communication', 'stakeholders'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Supply Chain Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Third-party component security requires:',
                'options' => [
                    'Trust without verification',
                    'SBOM tracking and vulnerability monitoring',
                    'Avoiding third-party code',
                    'Legal contracts only',
                ],
                'correct_options' => ['SBOM tracking and vulnerability monitoring'],
                'justifications' => [
                    'Incorrect. Trust but verify principle.',
                    'Correct! Software Bill of Materials tracks components and enables vulnerability management.',
                    'Incorrect. Third-party code often necessary.',
                    'Incorrect. Technical controls needed too.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'System Integration',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Supply Chain Security', 'SBOM', 'Third-party Risk'],
                    'tags' => ['supply-chain', 'sbom'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Performance vs Security - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'When security controls impact performance:',
                'options' => [
                    'Always disable security',
                    'Optimize security implementation',
                    'Ignore performance issues',
                    'Use security only in test',
                ],
                'correct_options' => ['Optimize security implementation'],
                'justifications' => [
                    'Incorrect. Security is non-negotiable.',
                    'Correct! Balance through efficient implementation, caching, and architectural improvements.',
                    'Incorrect. Performance matters for availability.',
                    'Incorrect. Production needs security most.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Architectural Design',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Performance', 'Security Optimization', 'Trade-offs'],
                    'tags' => ['performance', 'optimization'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zero Trust Architecture - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Zero Trust principles in system design require:',
                'options' => [
                    'Trusting internal networks',
                    'Continuous verification and least privilege',
                    'Perimeter security only',
                    'VPN for all access',
                ],
                'correct_options' => ['Continuous verification and least privilege'],
                'justifications' => [
                    'Incorrect. Zero Trust assumes no implicit trust.',
                    'Correct! Zero Trust continuously verifies every transaction with minimal necessary access.',
                    'Incorrect. Perimeter insufficient.',
                    'Incorrect. VPN alone doesn\'t provide Zero Trust.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Architectural Design',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Zero Trust', 'Continuous Verification', 'Least Privilege'],
                    'tags' => ['zero-trust', 'architecture'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Technical Debt - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security technical debt should be:',
                'options' => [
                    'Ignored if systems work',
                    'Tracked and prioritized for remediation',
                    'Accepted permanently',
                    'Fixed only after breaches',
                ],
                'correct_options' => ['Tracked and prioritized for remediation'],
                'justifications' => [
                    'Incorrect. Debt accumulates risk.',
                    'Correct! Security debt must be catalogued and addressed based on risk prioritization.',
                    'Incorrect. Debt should be reduced.',
                    'Incorrect. Proactive approach needed.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Operations Maintenance',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Technical Debt', 'Risk Management', 'Prioritization'],
                    'tags' => ['technical-debt', 'remediation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Secure Defaults - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Secure by default means:',
                'options' => [
                    'Users must enable security',
                    'Security features enabled out-of-box',
                    'Complex configuration required',
                    'Security is optional',
                ],
                'correct_options' => ['Security features enabled out-of-box'],
                'justifications' => [
                    'Incorrect. Users often skip security.',
                    'Correct! Systems ship with security features active, requiring opt-out rather than opt-in.',
                    'Incorrect. Should be simple and automatic.',
                    'Incorrect. Security must be default.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Transition Deployment',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Secure Defaults', 'Security Configuration', 'Hardening'],
                    'tags' => ['secure-defaults', 'configuration'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Privacy Requirements - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy by design in system lifecycle requires:',
                'options' => [
                    'Adding privacy after development',
                    'Embedding privacy throughout all phases',
                    'Legal review only',
                    'User consent forms only',
                ],
                'correct_options' => ['Embedding privacy throughout all phases'],
                'justifications' => [
                    'Incorrect. Too late and costly.',
                    'Correct! Privacy considerations must be integral from requirements through disposal.',
                    'Incorrect. Technical implementation needed.',
                    'Incorrect. Consent is one aspect only.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Requirements Analysis',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Privacy by Design', 'Data Protection', 'GDPR'],
                    'tags' => ['privacy', 'design'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Lessons Learned - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Post-implementation reviews should:',
                'options' => [
                    'Focus on blame assignment',
                    'Document improvements for future projects',
                    'Be skipped if successful',
                    'Only cover failures',
                ],
                'correct_options' => ['Document improvements for future projects'],
                'justifications' => [
                    'Incorrect. Blame prevents learning.',
                    'Correct! Reviews capture both successes and failures to improve future implementations.',
                    'Incorrect. Success has lessons too.',
                    'Incorrect. Must learn from successes.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Operations Maintenance',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Lessons Learned', 'Continuous Improvement', 'Post-mortem'],
                    'tags' => ['lessons-learned', 'review'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Secure Documentation - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'System documentation should:',
                'options' => [
                    'Include all passwords and keys',
                    'Balance detail with security considerations',
                    'Be avoided for security',
                    'Only exist in developers\' heads',
                ],
                'correct_options' => ['Balance detail with security considerations'],
                'justifications' => [
                    'Incorrect. Never document secrets.',
                    'Correct! Documentation must be useful without exposing sensitive security details.',
                    'Incorrect. Documentation is essential.',
                    'Incorrect. Written documentation required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Operations Maintenance',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Documentation', 'Information Security', 'Knowledge Management'],
                    'tags' => ['documentation', 'security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Compliance Automation - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Evaluate automated compliance checking effectiveness. The **BEST** approach:',
                'options' => [
                    'Replaces all manual audits',
                    'Provides continuous baseline with periodic deep audits',
                    'Only runs annually',
                    'Focuses on documentation only',
                ],
                'correct_options' => ['Provides continuous baseline with periodic deep audits'],
                'justifications' => [
                    'Incorrect. Human judgment still needed.',
                    'Correct! Automation handles routine checks while humans evaluate complex compliance requirements.',
                    'Incorrect. Continuous checking more effective.',
                    'Incorrect. Must verify implementation.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Verification Validation',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'System Lifecycle Management',
                    'references' => ['Compliance Automation', 'Continuous Compliance', 'Audit'],
                    'tags' => ['compliance', 'automation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Add the additional questions to the main array
        $questions = array_merge($questions, $additionalQuestions);

        // Process each question
        DB::transaction(function () use ($questions) {
            foreach ($questions as $index => $questionData) {
                try {
                    // Extract topic code before creating question
                    $topicCode = $questionData['topic_code'];
                    unset($questionData['topic_code']);

                    // Create the question
                    $question = Question::create($questionData);

                    // Link to topic using topic code
                    $topic = DB::table('topics')->where('code', $topicCode)->first();
                    if ($topic) {
                        DB::table('question_topic')->insert([
                            'question_id' => $question->id,
                            'topic_id' => $topic->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        $this->command->warn("Topic not found for code: {$topicCode}");
                    }

                } catch (\Exception $e) {
                    $this->command->error("Error creating question at index {$index}: ".$e->getMessage());
                }
            }
        });

        $this->command->info('✓ D3L8 System Lifecycle Management Questions seeded successfully!');
    }
}
