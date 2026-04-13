<?php

namespace Database\Seeders\Questions\D6_SecurityAssessmentTesting;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D6L2_SecurityControlTestingDraftQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D6L2 Security Control Testing Draft Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Modern Vulnerability Testing (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Container vulnerability scanning must include:',
                'options' => [
                    'Host OS scanning only',
                    'Base images, layers, runtime, and orchestrator vulnerabilities',
                    'Application code only',
                    'Network scanning only',
                ],
                'correct_options' => ['Base images, layers, runtime, and orchestrator vulnerabilities'],
                'justifications' => [
                    'Incorrect. Containers require more than host scanning.',
                    'Correct! Container scanning covers base images, added layers, runtime configs, and orchestrator.',
                    'Incorrect. Must scan container infrastructure too.',
                    'Incorrect. Containers have unique vulnerabilities.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Container Vulnerability Scanning',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Container Security', 'Image Scanning'],
                    'tags' => ['containers', 'vulnerability', 'scanning'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud-native application security testing (CNAST) focuses on:',
                'options' => [
                    'Traditional web app testing only',
                    'Microservices, APIs, containers, and serverless functions',
                    'Database testing only',
                    'Network perimeter testing',
                ],
                'correct_options' => ['Microservices, APIs, containers, and serverless functions'],
                'justifications' => [
                    'Incorrect. Cloud-native apps differ from traditional.',
                    'Correct! CNAST tests cloud-native components including microservices, APIs, and serverless.',
                    'Incorrect. Must test all cloud-native layers.',
                    'Incorrect. Cloud-native has no traditional perimeter.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'CNAST',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Cloud-Native Testing', 'CNAST'],
                    'tags' => ['cloud-native', 'cnast', 'testing'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'API security testing tools should validate:',
                'options' => [
                    'UI elements',
                    'Authentication, authorization, input validation, and rate limiting',
                    'Database schemas',
                    'Network latency',
                ],
                'correct_options' => ['Authentication, authorization, input validation, and rate limiting'],
                'justifications' => [
                    'Incorrect. APIs typically have no UI.',
                    'Correct! API testing must verify auth mechanisms, access controls, input handling, and rate limits.',
                    'Incorrect. Focus on API layer, not database.',
                    'Incorrect. Security, not performance testing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'API Security Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['API Testing', 'OWASP API Top 10'],
                    'tags' => ['api', 'testing', 'security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Infrastructure as Code (IaC) security scanning detects:',
                'options' => [
                    'Runtime vulnerabilities only',
                    'Misconfigurations before deployment',
                    'Network traffic patterns',
                    'User behavior',
                ],
                'correct_options' => ['Misconfigurations before deployment'],
                'justifications' => [
                    'Incorrect. IaC scanning is pre-deployment.',
                    'Correct! IaC scanners detect security misconfigurations in templates before infrastructure deployment.',
                    'Incorrect. IaC defines infrastructure, not traffic.',
                    'Incorrect. IaC is infrastructure, not user-focused.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'IaC Security Scanning',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['IaC Security', 'Policy as Code'],
                    'tags' => ['iac', 'scanning', 'terraform'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Runtime Application Self-Protection (RASP) differs from WAF by:',
                'options' => [
                    'Operating at network level',
                    'Running inside the application with context awareness',
                    'Being less accurate',
                    'Requiring more resources',
                ],
                'correct_options' => ['Running inside the application with context awareness'],
                'justifications' => [
                    'Incorrect. RASP operates at application level.',
                    'Correct! RASP runs within applications, understanding context and code execution paths.',
                    'Incorrect. RASP is typically more accurate due to context.',
                    'Incorrect. Resource usage varies by implementation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'RASP Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['RASP', 'Runtime Protection'],
                    'tags' => ['rasp', 'runtime', 'protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Software Composition Analysis (SCA) identifies:',
                'options' => [
                    'Custom code vulnerabilities',
                    'Third-party component vulnerabilities and licenses',
                    'Network vulnerabilities',
                    'User access issues',
                ],
                'correct_options' => ['Third-party component vulnerabilities and licenses'],
                'justifications' => [
                    'Incorrect. SCA focuses on dependencies, not custom code.',
                    'Correct! SCA identifies vulnerabilities in third-party libraries and license compliance issues.',
                    'Incorrect. SCA analyzes code dependencies.',
                    'Incorrect. SCA is code-focused, not access control.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'SCA',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Software Composition Analysis', 'Dependency Scanning'],
                    'tags' => ['sca', 'dependencies', 'third-party'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Interactive Application Security Testing (IAST) combines:',
                'options' => [
                    'Manual testing only',
                    'SAST and DAST capabilities during runtime',
                    'Network scanning only',
                    'Static analysis only',
                ],
                'correct_options' => ['SAST and DAST capabilities during runtime'],
                'justifications' => [
                    'Incorrect. IAST is automated testing.',
                    'Correct! IAST combines static and dynamic analysis by instrumenting running applications.',
                    'Incorrect. IAST focuses on applications.',
                    'Incorrect. IAST includes runtime analysis.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'IAST',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['IAST', 'Interactive Testing'],
                    'tags' => ['iast', 'testing', 'hybrid'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mobile application security testing must address:',
                'options' => [
                    'Web vulnerabilities only',
                    'Platform-specific risks, local storage, and API communications',
                    'Network security only',
                    'Server-side only',
                ],
                'correct_options' => ['Platform-specific risks, local storage, and API communications'],
                'justifications' => [
                    'Incorrect. Mobile apps have unique vulnerabilities.',
                    'Correct! Mobile testing covers platform risks (iOS/Android), insecure storage, and API security.',
                    'Incorrect. Must test entire mobile app.',
                    'Incorrect. Client-side testing is crucial.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Mobile App Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Mobile Security', 'OWASP Mobile'],
                    'tags' => ['mobile', 'app-security', 'testing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'GraphQL security testing differs from REST API testing by:',
                'options' => [
                    'Being simpler',
                    'Requiring query depth and complexity analysis',
                    'Using same techniques',
                    'Focusing on URLs only',
                ],
                'correct_options' => ['Requiring query depth and complexity analysis'],
                'justifications' => [
                    'Incorrect. GraphQL testing is often more complex.',
                    'Correct! GraphQL testing must analyze query depth, complexity, and potential DoS through nested queries.',
                    'Incorrect. GraphQL has unique security considerations.',
                    'Incorrect. GraphQL uses queries, not just URLs.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'GraphQL Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['GraphQL Security', 'Query Analysis'],
                    'tags' => ['graphql', 'api', 'testing'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Fuzzing effectiveness is improved by:',
                'options' => [
                    'Random input only',
                    'Coverage-guided and grammar-based techniques',
                    'Manual input creation',
                    'Static values only',
                ],
                'correct_options' => ['Coverage-guided and grammar-based techniques'],
                'justifications' => [
                    'Incorrect. Smart fuzzing outperforms random.',
                    'Correct! Modern fuzzing uses code coverage feedback and input grammars for better results.',
                    'Incorrect. Automated fuzzing is more effective.',
                    'Incorrect. Dynamic input generation finds more bugs.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Advanced Fuzzing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Fuzzing', 'AFL', 'LibFuzzer'],
                    'tags' => ['fuzzing', 'testing', 'coverage-guided'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Advanced Penetration Testing (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Red team operations differ from penetration testing by:',
                'options' => [
                    'Using fewer techniques',
                    'Emulating real adversary behavior over extended periods',
                    'Only testing networks',
                    'Being less stealthy',
                ],
                'correct_options' => ['Emulating real adversary behavior over extended periods'],
                'justifications' => [
                    'Incorrect. Red teams use more varied techniques.',
                    'Correct! Red teams simulate real attackers with long-term campaigns and multiple attack vectors.',
                    'Incorrect. Red teams test physical, social, and cyber.',
                    'Incorrect. Red teams emphasize stealth.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Red Team Operations',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Red Team', 'Adversary Simulation'],
                    'tags' => ['red-team', 'adversary', 'simulation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Physical security testing in penetration tests includes:',
                'options' => [
                    'Only checking locks',
                    'Tailgating, lock picking, badge cloning, and social engineering',
                    'Network testing only',
                    'Documentation review',
                ],
                'correct_options' => ['Tailgating, lock picking, badge cloning, and social engineering'],
                'justifications' => [
                    'Incorrect. Physical testing is comprehensive.',
                    'Correct! Physical pen testing includes various techniques to bypass physical security controls.',
                    'Incorrect. Physical testing is separate from network.',
                    'Incorrect. Involves active testing, not just review.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Physical Penetration Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Physical Security Testing', 'Social Engineering'],
                    'tags' => ['physical', 'penetration', 'social-engineering'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud penetration testing requires:',
                'options' => [
                    'No special permissions',
                    'Provider authorization and scope limitations understanding',
                    'Physical access to data centers',
                    'Breaking terms of service',
                ],
                'correct_options' => ['Provider authorization and scope limitations understanding'],
                'justifications' => [
                    'Incorrect. Cloud testing needs provider approval.',
                    'Correct! Cloud pen testing requires provider authorization and understanding of shared responsibility.',
                    'Incorrect. Cloud testing is remote.',
                    'Incorrect. Must follow provider terms.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Cloud Penetration Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Cloud Pen Testing', 'Provider Policies'],
                    'tags' => ['cloud', 'penetration', 'authorization'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Advanced persistent threat (APT) simulation involves:',
                'options' => [
                    'Quick vulnerability scans',
                    'Long-term, stealthy, multi-stage attack campaigns',
                    'Automated testing only',
                    'Single attack vector',
                ],
                'correct_options' => ['Long-term, stealthy, multi-stage attack campaigns'],
                'justifications' => [
                    'Incorrect. APT simulation is prolonged.',
                    'Correct! APT simulation mimics sophisticated attackers with patient, multi-stage campaigns.',
                    'Incorrect. Requires manual techniques.',
                    'Incorrect. APTs use multiple vectors.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'APT Simulation',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['APT Simulation', 'Advanced Threats'],
                    'tags' => ['apt', 'simulation', 'advanced'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Purple team exercises optimize security by:',
                'options' => [
                    'Replacing red teams',
                    'Collaborative attack and defense improvement',
                    'Focusing on compliance',
                    'Automated scanning only',
                ],
                'correct_options' => ['Collaborative attack and defense improvement'],
                'justifications' => [
                    'Incorrect. Purple teams complement, not replace.',
                    'Correct! Purple teams enable red and blue teams to collaborate for mutual improvement.',
                    'Incorrect. Focus is security improvement.',
                    'Incorrect. Involves manual collaboration.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Purple Team Exercises',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Purple Team', 'Collaborative Security'],
                    'tags' => ['purple-team', 'collaboration', 'improvement'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Wireless penetration testing must evaluate:',
                'options' => [
                    'Signal strength only',
                    'Encryption, authentication, and client-side attacks',
                    'Network speed',
                    'Coverage area only',
                ],
                'correct_options' => ['Encryption, authentication, and client-side attacks'],
                'justifications' => [
                    'Incorrect. Security testing goes beyond signal.',
                    'Correct! Wireless testing examines encryption strength, auth mechanisms, and client vulnerabilities.',
                    'Incorrect. Performance isn\'t security testing.',
                    'Incorrect. Coverage is operational, not security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Wireless Penetration Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Wireless Security', 'WiFi Testing'],
                    'tags' => ['wireless', 'wifi', 'penetration'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'IoT/OT penetration testing challenges include:',
                'options' => [
                    'Standard protocols only',
                    'Safety risks, proprietary protocols, and limited testing windows',
                    'Unlimited testing time',
                    'No special considerations',
                ],
                'correct_options' => ['Safety risks, proprietary protocols, and limited testing windows'],
                'justifications' => [
                    'Incorrect. IoT/OT uses many proprietary protocols.',
                    'Correct! IoT/OT testing must consider physical safety, custom protocols, and operational constraints.',
                    'Incorrect. Production systems have strict windows.',
                    'Incorrect. IoT/OT requires special care.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'IoT/OT Penetration Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['IoT Security', 'OT Testing'],
                    'tags' => ['iot', 'ot', 'industrial'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Social engineering testing effectiveness depends on:',
                'options' => [
                    'Technical skills only',
                    'Understanding human psychology and organizational culture',
                    'Network access',
                    'Automated tools',
                ],
                'correct_options' => ['Understanding human psychology and organizational culture'],
                'justifications' => [
                    'Incorrect. Social engineering is people-focused.',
                    'Correct! Effective social engineering requires understanding human behavior and organizational dynamics.',
                    'Incorrect. Often done without network access.',
                    'Incorrect. Primarily manual, human interaction.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Social Engineering Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Social Engineering', 'Human Factors'],
                    'tags' => ['social-engineering', 'human', 'psychology'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Exploit development in penetration testing requires:',
                'options' => [
                    'Using public exploits only',
                    'Custom code development for specific vulnerabilities',
                    'Automated scanning',
                    'Documentation only',
                ],
                'correct_options' => ['Custom code development for specific vulnerabilities'],
                'justifications' => [
                    'Incorrect. Custom exploits often needed.',
                    'Correct! Advanced pen testing often requires developing custom exploits for discovered vulnerabilities.',
                    'Incorrect. Exploit dev is manual coding.',
                    'Incorrect. Requires actual code development.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Exploit Development',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Exploit Development', 'Custom Exploits'],
                    'tags' => ['exploit-dev', 'coding', 'advanced'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Post-exploitation activities in penetration testing focus on:',
                'options' => [
                    'Initial access only',
                    'Persistence, privilege escalation, and lateral movement',
                    'Reporting only',
                    'Cleanup only',
                ],
                'correct_options' => ['Persistence, privilege escalation, and lateral movement'],
                'justifications' => [
                    'Incorrect. Post-exploitation follows initial access.',
                    'Correct! Post-exploitation demonstrates impact through persistence, escalation, and movement.',
                    'Incorrect. Active testing phase.',
                    'Incorrect. Cleanup comes after testing.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Post-Exploitation',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Post-Exploitation', 'Lateral Movement'],
                    'tags' => ['post-exploitation', 'persistence', 'lateral-movement'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Code and Application Testing (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Secure code review differs from SAST by:',
                'options' => [
                    'Being fully automated',
                    'Requiring human analysis for business logic',
                    'Finding fewer issues',
                    'Taking less time',
                ],
                'correct_options' => ['Requiring human analysis for business logic'],
                'justifications' => [
                    'Incorrect. Code review involves manual analysis.',
                    'Correct! Manual code review identifies business logic flaws that automated tools miss.',
                    'Incorrect. Can find different types of issues.',
                    'Incorrect. Manual review takes more time.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Secure Code Review',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Code Review', 'Manual Analysis'],
                    'tags' => ['code-review', 'manual', 'business-logic'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'DevSecOps pipeline security testing includes:',
                'options' => [
                    'Annual security reviews',
                    'Automated security gates at each pipeline stage',
                    'Manual testing only',
                    'Production testing only',
                ],
                'correct_options' => ['Automated security gates at each pipeline stage'],
                'justifications' => [
                    'Incorrect. DevSecOps is continuous.',
                    'Correct! DevSecOps integrates automated security testing at every pipeline stage.',
                    'Incorrect. Automation is key to DevSecOps.',
                    'Incorrect. Testing starts in development.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'DevSecOps Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['DevSecOps', 'Pipeline Security'],
                    'tags' => ['devsecops', 'pipeline', 'automation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Binary analysis for security testing involves:',
                'options' => [
                    'Source code review',
                    'Reverse engineering compiled code for vulnerabilities',
                    'Documentation review',
                    'Network analysis',
                ],
                'correct_options' => ['Reverse engineering compiled code for vulnerabilities'],
                'justifications' => [
                    'Incorrect. Binary analysis works without source.',
                    'Correct! Binary analysis reverse engineers compiled applications to find security flaws.',
                    'Incorrect. Analyzes executable code.',
                    'Incorrect. Focuses on application binaries.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Binary Analysis',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Binary Analysis', 'Reverse Engineering'],
                    'tags' => ['binary', 'reverse-engineering', 'analysis'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Threat modeling during development helps:',
                'options' => [
                    'Fix bugs after deployment',
                    'Identify security issues during design phase',
                    'Improve performance',
                    'Document features',
                ],
                'correct_options' => ['Identify security issues during design phase'],
                'justifications' => [
                    'Incorrect. Threat modeling is proactive.',
                    'Correct! Threat modeling identifies potential security issues early in the design phase.',
                    'Incorrect. Focus is security, not performance.',
                    'Incorrect. Documents threats, not features.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Threat Modeling', 'STRIDE', 'PASTA'],
                    'tags' => ['threat-modeling', 'design', 'proactive'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security testing in CI/CD pipelines should:',
                'options' => [
                    'Run monthly',
                    'Execute on every code commit',
                    'Only run in production',
                    'Be manual only',
                ],
                'correct_options' => ['Execute on every code commit'],
                'justifications' => [
                    'Incorrect. CI/CD requires continuous testing.',
                    'Correct! Security tests should run automatically with every code commit in CI/CD.',
                    'Incorrect. Testing starts in development.',
                    'Incorrect. Automation is essential for CI/CD.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'CI/CD Security',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['CI/CD Security', 'Continuous Testing'],
                    'tags' => ['ci-cd', 'continuous', 'automation'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security regression testing ensures:',
                'options' => [
                    'New features work',
                    'Previously fixed vulnerabilities don\'t reappear',
                    'Performance improvements',
                    'Code compiles',
                ],
                'correct_options' => ['Previously fixed vulnerabilities don\'t reappear'],
                'justifications' => [
                    'Incorrect. That\'s functional testing.',
                    'Correct! Security regression testing verifies that fixed vulnerabilities stay fixed.',
                    'Incorrect. Performance is separate concern.',
                    'Incorrect. Compilation is basic CI/CD.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Regression Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Regression Testing', 'Security Testing'],
                    'tags' => ['regression', 'testing', 'vulnerabilities'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security unit testing focuses on:',
                'options' => [
                    'UI testing',
                    'Security controls at the function/method level',
                    'System integration',
                    'User acceptance',
                ],
                'correct_options' => ['Security controls at the function/method level'],
                'justifications' => [
                    'Incorrect. Unit tests are code-level.',
                    'Correct! Security unit tests verify individual functions handle security requirements correctly.',
                    'Incorrect. Unit tests are isolated.',
                    'Incorrect. Unit tests are technical.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security Unit Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Unit Testing', 'Security Tests'],
                    'tags' => ['unit-testing', 'security', 'code'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security test automation challenges include:',
                'options' => [
                    'Too few tools available',
                    'Business logic and context-dependent vulnerabilities',
                    'Tests run too fast',
                    'Finding too few issues',
                ],
                'correct_options' => ['Business logic and context-dependent vulnerabilities'],
                'justifications' => [
                    'Incorrect. Many tools exist.',
                    'Correct! Automated tools struggle with business logic flaws requiring human understanding.',
                    'Incorrect. Speed is a benefit.',
                    'Incorrect. Often find many issues, including false positives.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Test Automation Challenges',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Test Automation', 'Limitations'],
                    'tags' => ['automation', 'challenges', 'business-logic'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mutation testing for security validates:',
                'options' => [
                    'Code performance',
                    'Security test effectiveness by introducing vulnerabilities',
                    'User interface',
                    'Documentation accuracy',
                ],
                'correct_options' => ['Security test effectiveness by introducing vulnerabilities'],
                'justifications' => [
                    'Incorrect. Not performance focused.',
                    'Correct! Mutation testing intentionally introduces flaws to verify security tests detect them.',
                    'Incorrect. Backend testing technique.',
                    'Incorrect. Tests code, not documentation.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Mutation Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Mutation Testing', 'Test Effectiveness'],
                    'tags' => ['mutation-testing', 'effectiveness', 'validation'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Behavioral-driven security testing incorporates:',
                'options' => [
                    'Technical specifications only',
                    'Security requirements into user behavior scenarios',
                    'Performance metrics',
                    'Code coverage only',
                ],
                'correct_options' => ['Security requirements into user behavior scenarios'],
                'justifications' => [
                    'Incorrect. BDD includes business behavior.',
                    'Correct! BDD security testing expresses security requirements as user behavior scenarios.',
                    'Incorrect. Focus is functionality and security.',
                    'Incorrect. BDD is behavior, not coverage focused.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'BDD Security Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['BDD', 'Security Testing'],
                    'tags' => ['bdd', 'behavior', 'testing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational and Compliance Testing (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security control effectiveness testing measures:',
                'options' => [
                    'Control existence only',
                    'Whether controls actually prevent/detect attacks',
                    'Documentation quality',
                    'Cost of controls',
                ],
                'correct_options' => ['Whether controls actually prevent/detect attacks'],
                'justifications' => [
                    'Incorrect. Existence doesn\'t guarantee effectiveness.',
                    'Correct! Effectiveness testing validates controls actually work against real threats.',
                    'Incorrect. Tests actual control function.',
                    'Incorrect. Effectiveness, not cost analysis.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Control Effectiveness',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Control Testing', 'Effectiveness'],
                    'tags' => ['control-effectiveness', 'validation', 'testing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Breach and attack simulation (BAS) validates:',
                'options' => [
                    'Theoretical vulnerabilities',
                    'Security control response to simulated attacks',
                    'Network speed',
                    'User productivity',
                ],
                'correct_options' => ['Security control response to simulated attacks'],
                'justifications' => [
                    'Incorrect. BAS tests actual controls.',
                    'Correct! BAS continuously simulates attacks to validate security control effectiveness.',
                    'Incorrect. Security, not performance focus.',
                    'Incorrect. Tests security, not productivity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'BAS',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Breach Simulation', 'Attack Simulation'],
                    'tags' => ['bas', 'simulation', 'validation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security metrics from testing should focus on:',
                'options' => [
                    'Number of tests run',
                    'Risk reduction and control improvement',
                    'Time spent testing',
                    'Tool count',
                ],
                'correct_options' => ['Risk reduction and control improvement'],
                'justifications' => [
                    'Incorrect. Quality over quantity.',
                    'Correct! Meaningful metrics show how testing reduces risk and improves security posture.',
                    'Incorrect. Time doesn\'t indicate value.',
                    'Incorrect. Tools don\'t equal effectiveness.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Security Metrics',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Security Metrics', 'KPIs'],
                    'tags' => ['metrics', 'measurement', 'effectiveness'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Compliance testing differs from security testing by:',
                'options' => [
                    'Being more thorough',
                    'Focusing on regulatory requirements rather than all risks',
                    'Finding more vulnerabilities',
                    'Taking less time',
                ],
                'correct_options' => ['Focusing on regulatory requirements rather than all risks'],
                'justifications' => [
                    'Incorrect. May be less comprehensive.',
                    'Correct! Compliance testing verifies specific regulatory requirements, not all security risks.',
                    'Incorrect. May miss non-compliance vulnerabilities.',
                    'Incorrect. Can be time-consuming.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Compliance Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Compliance Testing', 'Regulatory Requirements'],
                    'tags' => ['compliance', 'regulatory', 'testing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security posture validation requires:',
                'options' => [
                    'Policy review only',
                    'Active testing of controls against current threats',
                    'Documentation updates',
                    'Annual assessments',
                ],
                'correct_options' => ['Active testing of controls against current threats'],
                'justifications' => [
                    'Incorrect. Must test actual controls.',
                    'Correct! Posture validation actively tests if controls work against current threat landscape.',
                    'Incorrect. Requires active testing.',
                    'Incorrect. Should be continuous.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Posture Validation',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Security Posture', 'Validation Testing'],
                    'tags' => ['posture', 'validation', 'testing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Disaster recovery testing for security includes:',
                'options' => [
                    'Backup verification only',
                    'Security control restoration and breach detection during recovery',
                    'Performance testing',
                    'Documentation review',
                ],
                'correct_options' => ['Security control restoration and breach detection during recovery'],
                'justifications' => [
                    'Incorrect. DR security is comprehensive.',
                    'Correct! DR testing must verify security controls work after recovery and detect breaches.',
                    'Incorrect. Security, not performance focus.',
                    'Incorrect. Requires actual testing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'DR Security Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Disaster Recovery', 'Security Testing'],
                    'tags' => ['dr', 'recovery', 'security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Insider threat testing scenarios include:',
                'options' => [
                    'External attacks only',
                    'Privileged user abuse and data exfiltration attempts',
                    'Network scanning',
                    'Physical security only',
                ],
                'correct_options' => ['Privileged user abuse and data exfiltration attempts'],
                'justifications' => [
                    'Incorrect. Insider threats are internal.',
                    'Correct! Insider threat testing simulates malicious insider activities like privilege abuse.',
                    'Incorrect. Insiders have internal access.',
                    'Incorrect. Includes logical access abuse.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Insider Threat Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Insider Threat', 'Privilege Abuse'],
                    'tags' => ['insider-threat', 'testing', 'privilege'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security testing in production environments requires:',
                'options' => [
                    'No special precautions',
                    'Careful scoping and safety controls to prevent disruption',
                    'Full exploitation testing',
                    'Disabling all controls',
                ],
                'correct_options' => ['Careful scoping and safety controls to prevent disruption'],
                'justifications' => [
                    'Incorrect. Production needs extra care.',
                    'Correct! Production testing requires careful planning to avoid business disruption.',
                    'Incorrect. Limited testing in production.',
                    'Incorrect. Never disable production controls.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Production Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Production Testing', 'Safe Testing'],
                    'tags' => ['production', 'testing', 'safety'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Third-party security testing verification involves:',
                'options' => [
                    'Trusting vendor claims',
                    'Independent validation of vendor security testing',
                    'Skipping vendor testing',
                    'Cost analysis only',
                ],
                'correct_options' => ['Independent validation of vendor security testing'],
                'justifications' => [
                    'Incorrect. Trust but verify approach needed.',
                    'Correct! Organizations should independently validate third-party security testing claims.',
                    'Incorrect. Vendors are part of attack surface.',
                    'Incorrect. Security, not cost focus.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Third-Party Testing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Third-Party Risk', 'Vendor Testing'],
                    'tags' => ['third-party', 'vendor', 'validation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security testing documentation should include:',
                'options' => [
                    'Test count only',
                    'Methodology, findings, risk ratings, and remediation guidance',
                    'Pass/fail status only',
                    'Tool output only',
                ],
                'correct_options' => ['Methodology, findings, risk ratings, and remediation guidance'],
                'justifications' => [
                    'Incorrect. Documentation needs detail.',
                    'Correct! Complete documentation includes methodology, detailed findings, risk analysis, and fixes.',
                    'Incorrect. Need detailed findings.',
                    'Incorrect. Raw output needs interpretation.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Test Documentation',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Security Control Testing',
                    'references' => ['Test Documentation', 'Reporting'],
                    'tags' => ['documentation', 'reporting', 'findings'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Insert questions
        foreach ($questions as $questionData) {
            Question::create($questionData);
        }

        $this->command->info('Successfully seeded '.count($questions).' D6L2 Security Control Testing draft questions');
    }
}
