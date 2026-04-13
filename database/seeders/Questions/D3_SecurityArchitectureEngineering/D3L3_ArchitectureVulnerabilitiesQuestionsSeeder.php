<?php

namespace Database\Seeders\Questions\D3_SecurityArchitectureEngineering;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D3L3_ArchitectureVulnerabilitiesQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D3L3 Architecture Vulnerabilities Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // IS Security Capabilities - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Trusted Platform Module (TPM) primarily provides:',
                'options' => [
                    'Network security',
                    'Hardware-based cryptographic functions',
                    'Virus protection',
                    'User authentication only',
                ],
                'correct_options' => ['Hardware-based cryptographic functions'],
                'justifications' => [
                    'Incorrect. TPM is not for network security.',
                    'Correct! TPM is a hardware chip that provides secure cryptographic functions and key storage.',
                    'Incorrect. TPM doesn\'t provide antivirus capabilities.',
                    'Incorrect. TPM does more than just authentication.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'IS Security Capabilities',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['TPM', 'Hardware Security'],
                    'tags' => ['tpm', 'hardware-security'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Memory Protection - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Address Space Layout Randomization (ASLR) protects against:',
                'options' => [
                    'Password attacks',
                    'Memory-based exploits',
                    'Network scanning',
                    'Malware signatures',
                ],
                'correct_options' => ['Memory-based exploits'],
                'justifications' => [
                    'Incorrect. ASLR doesn\'t protect passwords.',
                    'Correct! ASLR randomizes memory addresses to make buffer overflow and similar exploits harder.',
                    'Incorrect. ASLR is not related to network security.',
                    'Incorrect. ASLR doesn\'t deal with malware detection.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'IS Security Capabilities',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['ASLR', 'Memory Protection'],
                    'tags' => ['aslr', 'memory-security'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Client-Based Systems - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The **PRIMARY** security vulnerability of client-based systems is:',
                'options' => [
                    'Limited processing power',
                    'Direct user interaction and control',
                    'Network bandwidth',
                    'Storage capacity',
                ],
                'correct_options' => ['Direct user interaction and control'],
                'justifications' => [
                    'Incorrect. Processing power is not a security vulnerability.',
                    'Correct! Users can install malware, disable security, or fall for social engineering on client systems.',
                    'Incorrect. Bandwidth is a performance issue, not security.',
                    'Incorrect. Storage is not the primary security concern.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Client Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Endpoint Security', 'Client Vulnerabilities'],
                    'tags' => ['client-systems', 'endpoints'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Server-Based Systems - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Server systems are **MOST** vulnerable to:',
                'options' => [
                    'Physical theft',
                    'Service exploitation and DoS attacks',
                    'Screen capture malware',
                    'Bluetooth attacks',
                ],
                'correct_options' => ['Service exploitation and DoS attacks'],
                'justifications' => [
                    'Incorrect. Servers are usually in secure data centers.',
                    'Correct! Servers run multiple services that can be exploited and are targets for availability attacks.',
                    'Incorrect. Servers typically don\'t have screens.',
                    'Incorrect. Servers rarely have Bluetooth enabled.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Server Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Server Security', 'Service Hardening'],
                    'tags' => ['server-systems', 'services'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Database Systems - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'SQL injection attacks primarily exploit:',
                'options' => [
                    'Network vulnerabilities',
                    'Improper input validation',
                    'Weak passwords',
                    'Unencrypted connections',
                ],
                'correct_options' => ['Improper input validation'],
                'justifications' => [
                    'Incorrect. SQL injection is an application-layer attack.',
                    'Correct! SQL injection occurs when user input is not properly validated before being used in database queries.',
                    'Incorrect. Password strength doesn\'t prevent SQL injection.',
                    'Incorrect. Encryption doesn\'t prevent injection attacks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Database Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['SQL Injection', 'Database Security'],
                    'tags' => ['database', 'sql-injection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // HPC Systems - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'High-Performance Computing (HPC) systems face unique security challenges due to:',
                'options' => [
                    'Slow processing speeds',
                    'Multiple users sharing resources',
                    'Limited memory',
                    'Single-threaded operations',
                ],
                'correct_options' => ['Multiple users sharing resources'],
                'justifications' => [
                    'Incorrect. HPC systems are designed for speed.',
                    'Correct! HPC systems have multi-tenancy issues where users share compute nodes, creating isolation challenges.',
                    'Incorrect. HPC systems have extensive memory.',
                    'Incorrect. HPC systems are highly parallel.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'HPC Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['HPC Security', 'Multi-tenancy'],
                    'tags' => ['hpc', 'shared-resources'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Distributed Systems - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The Byzantine Generals Problem in distributed systems refers to:',
                'options' => [
                    'Network latency issues',
                    'Reaching consensus with potentially faulty nodes',
                    'Data encryption challenges',
                    'User authentication problems',
                ],
                'correct_options' => ['Reaching consensus with potentially faulty nodes'],
                'justifications' => [
                    'Incorrect. This is about consensus, not latency.',
                    'Correct! The Byzantine Generals Problem deals with reaching agreement when some nodes may be faulty or malicious.',
                    'Incorrect. This is not about encryption.',
                    'Incorrect. This is about distributed consensus, not authentication.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Distributed Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Byzantine Fault Tolerance', 'Distributed Consensus'],
                    'tags' => ['distributed-systems', 'consensus'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Virtualized Systems - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'VM escape attacks attempt to:',
                'options' => [
                    'Delete virtual machines',
                    'Break out of VM to access hypervisor',
                    'Slow down VM performance',
                    'Corrupt VM snapshots',
                ],
                'correct_options' => ['Break out of VM to access hypervisor'],
                'justifications' => [
                    'Incorrect. Escape is about breaking isolation, not deletion.',
                    'Correct! VM escape attacks try to break out of the virtual machine isolation to access the hypervisor or other VMs.',
                    'Incorrect. This is a DoS attack, not escape.',
                    'Incorrect. This is data corruption, not escape.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Virtualized Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['VM Escape', 'Hypervisor Security'],
                    'tags' => ['virtualization', 'vm-escape'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cloud-Based Systems - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Multi-tenancy in cloud environments creates risk through:',
                'options' => [
                    'Increased costs',
                    'Shared underlying infrastructure',
                    'Slower network speeds',
                    'Limited storage options',
                ],
                'correct_options' => ['Shared underlying infrastructure'],
                'justifications' => [
                    'Incorrect. Cost is not a security risk.',
                    'Correct! Multi-tenancy means multiple customers share the same physical resources, creating potential data leakage risks.',
                    'Incorrect. Speed is performance, not security.',
                    'Incorrect. Storage options don\'t create multi-tenancy risks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Cloud Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Multi-tenancy', 'Cloud Isolation'],
                    'tags' => ['cloud', 'multi-tenancy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Shared Responsibility Model - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In IaaS cloud model, the customer is responsible for:',
                'options' => [
                    'Physical security of data centers',
                    'Operating system and application security',
                    'Hypervisor security',
                    'Network infrastructure hardware',
                ],
                'correct_options' => ['Operating system and application security'],
                'justifications' => [
                    'Incorrect. Physical security is the provider\'s responsibility.',
                    'Correct! In IaaS, customers manage OS, applications, and data while providers handle infrastructure.',
                    'Incorrect. Hypervisor is managed by the provider.',
                    'Incorrect. Physical network hardware is provider-managed.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Shared Responsibility Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Shared Responsibility', 'IaaS Security'],
                    'tags' => ['cloud', 'shared-responsibility'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SASE - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'SASE (Secure Access Service Edge) combines which security functions?',
                'options' => [
                    'Firewall and antivirus only',
                    'Network security and Zero Trust access',
                    'Email and web filtering only',
                    'VPN and proxy services only',
                ],
                'correct_options' => ['Network security and Zero Trust access'],
                'justifications' => [
                    'Incorrect. SASE is more comprehensive.',
                    'Correct! SASE converges network security (CASB, FWaaS, SWG) with Zero Trust network access.',
                    'Incorrect. SASE includes but isn\'t limited to these.',
                    'Incorrect. SASE is broader than just connectivity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Secure Access Service Edge',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['SASE', 'Cloud Security'],
                    'tags' => ['sase', 'edge-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Containerization - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Container escape vulnerabilities primarily exploit:',
                'options' => [
                    'Network misconfigurations',
                    'Kernel vulnerabilities and misconfigurations',
                    'Application bugs',
                    'User passwords',
                ],
                'correct_options' => ['Kernel vulnerabilities and misconfigurations'],
                'justifications' => [
                    'Incorrect. Network issues don\'t cause container escape.',
                    'Correct! Containers share the host kernel, so kernel vulnerabilities can lead to container escape.',
                    'Incorrect. Application bugs stay within the container.',
                    'Incorrect. Passwords don\'t enable container escape.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Containerization',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Container Security', 'Docker'],
                    'tags' => ['containers', 'escape'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Microservices - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'The **MOST** significant security challenge in microservices architecture is:',
                'options' => [
                    'Single point of failure',
                    'Managing secure communication between services',
                    'Limited scalability',
                    'Centralized logging',
                ],
                'correct_options' => ['Managing secure communication between services'],
                'justifications' => [
                    'Incorrect. Microservices reduce single points of failure.',
                    'Correct! Each service-to-service communication needs authentication, encryption, and authorization, creating complexity.',
                    'Incorrect. Microservices improve scalability.',
                    'Incorrect. Logging can be centralized or distributed.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Microservices',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Microservices Security', 'Service Mesh'],
                    'tags' => ['microservices', 'api-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Serverless - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Serverless functions are vulnerable to:',
                'options' => [
                    'Buffer overflows only',
                    'Event injection and function timeouts',
                    'Physical attacks',
                    'BIOS corruption',
                ],
                'correct_options' => ['Event injection and function timeouts'],
                'justifications' => [
                    'Incorrect. Modern runtimes protect against buffer overflows.',
                    'Correct! Serverless functions can be exploited through malicious event data and DoS via timeout exhaustion.',
                    'Incorrect. Serverless abstracts physical infrastructure.',
                    'Incorrect. BIOS is not accessible in serverless.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Serverless',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Serverless Security', 'Function as a Service'],
                    'tags' => ['serverless', 'faas'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Embedded Systems - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Embedded systems are particularly vulnerable because they:',
                'options' => [
                    'Use too much power',
                    'Often lack update mechanisms',
                    'Are too small',
                    'Connect to the internet',
                ],
                'correct_options' => ['Often lack update mechanisms'],
                'justifications' => [
                    'Incorrect. Power consumption isn\'t a security issue.',
                    'Correct! Many embedded systems cannot be easily updated, leaving vulnerabilities unpatched indefinitely.',
                    'Incorrect. Physical size doesn\'t determine vulnerability.',
                    'Incorrect. Not all embedded systems are networked.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Embedded Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Embedded Security', 'Firmware Updates'],
                    'tags' => ['embedded', 'patching'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IoT Systems - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'The **PRIMARY** security concern with IoT devices is:',
                'options' => [
                    'High cost',
                    'Default credentials and weak security',
                    'Large size',
                    'Complex interfaces',
                ],
                'correct_options' => ['Default credentials and weak security'],
                'justifications' => [
                    'Incorrect. Cost is not a security concern.',
                    'Correct! Many IoT devices ship with default passwords and minimal security features.',
                    'Incorrect. IoT devices are typically small.',
                    'Incorrect. IoT interfaces are usually simple.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'IoT Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['IoT Security', 'Default Credentials'],
                    'tags' => ['iot', 'default-passwords'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Edge Computing - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Edge computing introduces security challenges by:',
                'options' => [
                    'Centralizing all processing',
                    'Distributing attack surface to network edge',
                    'Eliminating network connectivity',
                    'Reducing data volume',
                ],
                'correct_options' => ['Distributing attack surface to network edge'],
                'justifications' => [
                    'Incorrect. Edge computing decentralizes processing.',
                    'Correct! Edge computing places compute resources at network edges, expanding the attack surface beyond data centers.',
                    'Incorrect. Edge devices need network connectivity.',
                    'Incorrect. Data volume isn\'t a security challenge.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Edge Computing Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Edge Computing', 'Distributed Security'],
                    'tags' => ['edge-computing', 'attack-surface'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // ICS Systems - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Industrial Control Systems (ICS) prioritize which aspect over traditional IT security?',
                'options' => [
                    'Confidentiality',
                    'Availability and safety',
                    'Data encryption',
                    'User authentication',
                ],
                'correct_options' => ['Availability and safety'],
                'justifications' => [
                    'Incorrect. ICS prioritizes availability over confidentiality.',
                    'Correct! ICS must maintain continuous operation and human safety, making availability paramount.',
                    'Incorrect. Encryption can impact real-time performance.',
                    'Incorrect. Authentication is important but not primary.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ICS Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['ICS Security', 'OT vs IT'],
                    'tags' => ['ics', 'availability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // TPM Implementation - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When evaluating TPM implementation for secure boot, the **MOST** critical consideration is:',
                'options' => [
                    'TPM chip speed',
                    'Establishing and maintaining chain of trust',
                    'TPM manufacturer',
                    'Operating system compatibility',
                ],
                'correct_options' => ['Establishing and maintaining chain of trust'],
                'justifications' => [
                    'Incorrect. Speed is not critical for boot security.',
                    'Correct! Secure boot requires an unbroken chain of trust from hardware through bootloader to OS.',
                    'Incorrect. Standards ensure interoperability.',
                    'Incorrect. Compatibility is important but not most critical.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'IS Security Capabilities',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Secure Boot', 'Chain of Trust'],
                    'tags' => ['tpm', 'secure-boot'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Database Inference - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a defense against database inference attacks. The **MOST** comprehensive approach includes:',
                'options' => [
                    'Encrypting all data',
                    'Limiting query results only',
                    'Polyinstantiation, query limits, and noise injection',
                    'Access control lists only',
                ],
                'correct_options' => ['Polyinstantiation, query limits, and noise injection'],
                'justifications' => [
                    'Incorrect. Encryption doesn\'t prevent inference.',
                    'Incorrect. Query limits alone are insufficient.',
                    'Correct! Combining polyinstantiation (different views), query restrictions, and statistical noise provides layered inference protection.',
                    'Incorrect. ACLs don\'t prevent inference attacks.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Database Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Inference Attacks', 'Database Privacy'],
                    'tags' => ['database', 'inference'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100...
            // Hardware Security Module - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Hardware Security Modules (HSMs) differ from TPMs by:',
                'options' => [
                    'Being software-based',
                    'Providing higher performance and capacity',
                    'Costing less',
                    'Having fewer features',
                ],
                'correct_options' => ['Providing higher performance and capacity'],
                'justifications' => [
                    'Incorrect. HSMs are hardware devices.',
                    'Correct! HSMs are dedicated crypto devices with higher performance than TPM chips.',
                    'Incorrect. HSMs are significantly more expensive.',
                    'Incorrect. HSMs have more extensive features.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'IS Security Capabilities',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['HSM', 'Cryptographic Hardware'],
                    'tags' => ['hsm', 'crypto-hardware'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Client-Side Attacks - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Cross-site scripting (XSS) attacks primarily target:',
                'options' => [
                    'Web servers',
                    'Client browsers',
                    'Databases',
                    'Network routers',
                ],
                'correct_options' => ['Client browsers'],
                'justifications' => [
                    'Incorrect. XSS executes in the client, not server.',
                    'Correct! XSS injects malicious scripts that execute in victims\' browsers.',
                    'Incorrect. XSS doesn\'t directly attack databases.',
                    'Incorrect. XSS is an application-layer attack.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Client Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['XSS', 'Web Security'],
                    'tags' => ['xss', 'client-attacks'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Server Hardening - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Server hardening should include:',
                'options' => [
                    'Installing all available software',
                    'Removing unnecessary services',
                    'Enabling all ports',
                    'Using default configurations',
                ],
                'correct_options' => ['Removing unnecessary services'],
                'justifications' => [
                    'Incorrect. This increases attack surface.',
                    'Correct! Removing unnecessary services reduces potential vulnerabilities.',
                    'Incorrect. Only required ports should be open.',
                    'Incorrect. Defaults are often insecure.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Server Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Server Hardening', 'Baselines'],
                    'tags' => ['hardening', 'servers'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // NoSQL Injection - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'NoSQL databases are vulnerable to injection attacks through:',
                'options' => [
                    'SQL queries only',
                    'JSON/JavaScript object manipulation',
                    'Network protocols',
                    'File system access',
                ],
                'correct_options' => ['JSON/JavaScript object manipulation'],
                'justifications' => [
                    'Incorrect. NoSQL doesn\'t use SQL.',
                    'Correct! NoSQL injection occurs through manipulation of JSON queries or JavaScript functions.',
                    'Incorrect. This isn\'t specific to NoSQL.',
                    'Incorrect. File system isn\'t the injection vector.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Database Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['NoSQL Injection', 'MongoDB Security'],
                    'tags' => ['nosql', 'injection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // HPC Job Isolation - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'In HPC environments, job isolation is **MOST** effectively achieved through:',
                'options' => [
                    'User passwords',
                    'Container technologies and job schedulers',
                    'Physical separation',
                    'Time-based access',
                ],
                'correct_options' => ['Container technologies and job schedulers'],
                'justifications' => [
                    'Incorrect. Passwords don\'t provide job isolation.',
                    'Correct! Containers provide resource isolation while job schedulers enforce boundaries between user workloads.',
                    'Incorrect. Physical separation defeats HPC purpose.',
                    'Incorrect. Time-sharing doesn\'t ensure isolation.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'HPC Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['HPC Isolation', 'Job Scheduling'],
                    'tags' => ['hpc', 'isolation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // CAP Theorem - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'According to CAP theorem, distributed systems must choose between:',
                'options' => [
                    'Cost, Performance, Security',
                    'Consistency, Availability, Partition tolerance (choose 2)',
                    'Confidentiality, Integrity, Availability',
                    'Speed, Storage, Network',
                ],
                'correct_options' => ['Consistency, Availability, Partition tolerance (choose 2)'],
                'justifications' => [
                    'Incorrect. These aren\'t CAP theorem elements.',
                    'Correct! CAP theorem states distributed systems can guarantee only 2 of: Consistency, Availability, Partition tolerance.',
                    'Incorrect. This is the CIA triad, not CAP.',
                    'Incorrect. These are resources, not CAP.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Distributed Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['CAP Theorem', 'Distributed Systems Theory'],
                    'tags' => ['cap-theorem', 'distributed'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Hypervisor Types - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Type 1 hypervisors are considered more secure because they:',
                'options' => [
                    'Run on top of an OS',
                    'Run directly on hardware',
                    'Are free software',
                    'Use less memory',
                ],
                'correct_options' => ['Run directly on hardware'],
                'justifications' => [
                    'Incorrect. This describes Type 2 hypervisors.',
                    'Correct! Type 1 (bare-metal) hypervisors have less attack surface by running directly on hardware.',
                    'Incorrect. Cost model doesn\'t determine type.',
                    'Incorrect. Memory usage varies by implementation.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Virtualized Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Hypervisor Types', 'Virtualization'],
                    'tags' => ['hypervisor', 'type-1'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cloud Service Models - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In SaaS model, the cloud provider is responsible for:',
                'options' => [
                    'Only physical infrastructure',
                    'Everything including application security',
                    'Only the network',
                    'Nothing - customer handles all',
                ],
                'correct_options' => ['Everything including application security'],
                'justifications' => [
                    'Incorrect. SaaS providers manage much more.',
                    'Correct! In SaaS, providers manage infrastructure, platform, and application layers.',
                    'Incorrect. Providers manage the full stack.',
                    'Incorrect. SaaS has extensive provider responsibility.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Cloud Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['SaaS Security', 'Service Models'],
                    'tags' => ['saas', 'cloud-models'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // PaaS Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'The shared responsibility boundary in PaaS is **MOST** complex because:',
                'options' => [
                    'Hardware is shared',
                    'Application and platform layers intersect',
                    'Networks are virtual',
                    'Storage is distributed',
                ],
                'correct_options' => ['Application and platform layers intersect'],
                'justifications' => [
                    'Incorrect. Hardware sharing exists in all models.',
                    'Correct! PaaS creates ambiguity where platform features meet application code, complicating security ownership.',
                    'Incorrect. Virtual networks exist in IaaS too.',
                    'Incorrect. Storage distribution is not PaaS-specific.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Shared Responsibility Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['PaaS Security', 'Responsibility Boundaries'],
                    'tags' => ['paas', 'shared-responsibility'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SASE Architecture - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When evaluating SASE solutions, the **PRIMARY** architectural benefit is:',
                'options' => [
                    'Lower costs only',
                    'Converged security at cloud edge',
                    'Faster internet speeds',
                    'Simplified passwords',
                ],
                'correct_options' => ['Converged security at cloud edge'],
                'justifications' => [
                    'Incorrect. Cost is a benefit but not primary.',
                    'Correct! SASE converges networking and security services at the cloud edge, providing consistent security regardless of user location.',
                    'Incorrect. SASE may add latency for security.',
                    'Incorrect. SASE doesn\'t simplify authentication.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Secure Access Service Edge',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['SASE Architecture', 'Edge Security'],
                    'tags' => ['sase', 'architecture'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Container Orchestration - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Kubernetes security is complex due to:',
                'options' => [
                    'Single node architecture',
                    'Multiple abstraction layers and APIs',
                    'Lack of features',
                    'Simple networking',
                ],
                'correct_options' => ['Multiple abstraction layers and APIs'],
                'justifications' => [
                    'Incorrect. Kubernetes is distributed.',
                    'Correct! Kubernetes has pods, services, ingress, RBAC, and multiple APIs creating a complex attack surface.',
                    'Incorrect. Kubernetes is feature-rich.',
                    'Incorrect. Kubernetes networking is complex.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Containerization',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Kubernetes Security', 'Container Orchestration'],
                    'tags' => ['kubernetes', 'orchestration'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Service Mesh Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Service mesh provides microservices security through:',
                'options' => [
                    'Firewall rules only',
                    'mTLS and policy enforcement at proxy level',
                    'Application code changes',
                    'Database encryption',
                ],
                'correct_options' => ['mTLS and policy enforcement at proxy level'],
                'justifications' => [
                    'Incorrect. Service mesh does more than firewalling.',
                    'Correct! Service mesh sidecars provide mutual TLS and enforce policies transparently to applications.',
                    'Incorrect. Service mesh works without app changes.',
                    'Incorrect. This isn\'t service mesh functionality.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Microservices',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Service Mesh', 'Istio'],
                    'tags' => ['service-mesh', 'mtls'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Serverless Cold Start - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Cold start vulnerabilities in serverless can be exploited for:',
                'options' => [
                    'Data theft only',
                    'Timing attacks and resource exhaustion',
                    'Network scanning',
                    'Password cracking',
                ],
                'correct_options' => ['Timing attacks and resource exhaustion'],
                'justifications' => [
                    'Incorrect. Cold starts aren\'t specifically for data theft.',
                    'Correct! Attackers can force cold starts to exhaust resources or use timing differences to infer information.',
                    'Incorrect. Not related to network scanning.',
                    'Incorrect. Unrelated to password attacks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Serverless',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Cold Start Attacks', 'Serverless DoS'],
                    'tags' => ['serverless', 'cold-start'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Firmware Security - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'For critical embedded systems, the **BEST** firmware protection combines:',
                'options' => [
                    'Encryption only',
                    'Secure boot, signed updates, and hardware root of trust',
                    'Access control lists',
                    'Network firewalls',
                ],
                'correct_options' => ['Secure boot, signed updates, and hardware root of trust'],
                'justifications' => [
                    'Incorrect. Encryption alone is insufficient.',
                    'Correct! This combination ensures firmware integrity from boot through updates with hardware-based trust anchor.',
                    'Incorrect. ACLs don\'t protect firmware.',
                    'Incorrect. Firewalls don\'t protect firmware integrity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Embedded Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Firmware Security', 'Hardware Root of Trust'],
                    'tags' => ['firmware', 'embedded-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IoT Botnet - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'IoT devices are attractive botnet targets because:',
                'options' => [
                    'They have powerful processors',
                    'Poor security and always-on connectivity',
                    'Large storage capacity',
                    'Complex user interfaces',
                ],
                'correct_options' => ['Poor security and always-on connectivity'],
                'justifications' => [
                    'Incorrect. IoT processors are typically weak.',
                    'Correct! Weak security combined with persistent internet connectivity makes IoT devices ideal botnet nodes.',
                    'Incorrect. IoT devices have minimal storage.',
                    'Incorrect. IoT interfaces are usually simple.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'IoT Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['IoT Botnets', 'Mirai'],
                    'tags' => ['iot', 'botnets'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Edge Security Architecture - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a security architecture for edge computing in smart cities. The **MOST** critical components include:',
                'options' => [
                    'Central firewall only',
                    'Distributed security, local processing, and privacy-preserving analytics',
                    'Cloud-only processing',
                    'Manual monitoring',
                ],
                'correct_options' => ['Distributed security, local processing, and privacy-preserving analytics'],
                'justifications' => [
                    'Incorrect. Centralized approach doesn\'t scale.',
                    'Correct! Edge computing needs distributed security at each node, local data processing to reduce exposure, and privacy-preserving techniques for city-wide analytics.',
                    'Incorrect. This defeats edge computing purpose.',
                    'Incorrect. Manual approaches don\'t scale.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Edge Computing Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Smart City Security', 'Edge Architecture'],
                    'tags' => ['edge', 'smart-cities'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SCADA Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'SCADA systems require air-gapping because:',
                'options' => [
                    'They are too old',
                    'Critical infrastructure needs isolation from internet threats',
                    'They don\'t support passwords',
                    'Regulations require it',
                ],
                'correct_options' => ['Critical infrastructure needs isolation from internet threats'],
                'justifications' => [
                    'Incorrect. Age isn\'t the primary reason.',
                    'Correct! SCADA controls critical infrastructure where compromise could cause physical damage or safety issues.',
                    'Incorrect. Modern SCADA supports authentication.',
                    'Incorrect. Air-gapping is a security decision.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ICS Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['SCADA Security', 'Air-Gapping'],
                    'tags' => ['scada', 'ics'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // CASB Functionality - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A Cloud Access Security Broker (CASB) provides visibility and control for:',
                'options' => [
                    'On-premises applications only',
                    'Cloud service usage and data movement',
                    'Network hardware performance',
                    'Physical security systems',
                ],
                'correct_options' => ['Cloud service usage and data movement'],
                'justifications' => [
                    'Incorrect. CASB focuses on cloud, not on-premises.',
                    'Correct! CASB provides visibility into cloud app usage, data protection, threat protection, and compliance.',
                    'Incorrect. CASB is not for hardware monitoring.',
                    'Incorrect. CASB handles logical, not physical security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Cloud Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['CASB', 'Cloud Security'],
                    'tags' => ['casb', 'cloud-security', 'visibility'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // CASB Deployment Models - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which CASB deployment mode provides the MOST comprehensive coverage for sanctioned and unsanctioned cloud apps?',
                'options' => [
                    'API-only mode',
                    'Inline proxy mode',
                    'Log collection mode',
                    'Agent-based mode',
                ],
                'correct_options' => ['Inline proxy mode'],
                'justifications' => [
                    'Incorrect. API mode only works with sanctioned apps that provide APIs.',
                    'Correct! Inline proxy mode can intercept all cloud traffic, providing coverage for both sanctioned and shadow IT.',
                    'Incorrect. Log collection provides after-the-fact visibility only.',
                    'Incorrect. Agent-based requires endpoint deployment and may miss unmanaged devices.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Cloud Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['CASB Deployment', 'Proxy Architecture'],
                    'tags' => ['casb', 'deployment-models', 'proxy'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Shadow IT Detection - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'CASB solutions detect shadow IT primarily through:',
                'options' => [
                    'User surveys',
                    'Traffic analysis and API discovery',
                    'Physical audits',
                    'Vendor contracts',
                ],
                'correct_options' => ['Traffic analysis and API discovery'],
                'justifications' => [
                    'Incorrect. Surveys miss unknown or unreported usage.',
                    'Correct! CASB analyzes network traffic and discovers API calls to identify unauthorized cloud services.',
                    'Incorrect. Physical audits don\'t reveal cloud usage.',
                    'Incorrect. Shadow IT by definition bypasses official contracts.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Cloud Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['Shadow IT', 'CASB Discovery'],
                    'tags' => ['casb', 'shadow-it', 'discovery'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // CASB Data Protection - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When implementing CASB for data protection, the MOST effective approach combines:',
                'options' => [
                    'Blocking all cloud access',
                    'DLP policies with encryption and tokenization',
                    'Read-only permissions for everyone',
                    'Manual review of all uploads',
                ],
                'correct_options' => ['DLP policies with encryption and tokenization'],
                'justifications' => [
                    'Incorrect. Blocking everything defeats business purpose.',
                    'Correct! Combining DLP to detect sensitive data with encryption/tokenization provides comprehensive protection.',
                    'Incorrect. This severely limits productivity.',
                    'Incorrect. Manual review doesn\'t scale and creates bottlenecks.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Cloud Based Systems',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Architecture Vulnerabilities',
                    'references' => ['CASB DLP', 'Data Protection'],
                    'tags' => ['casb', 'dlp', 'encryption', 'tokenization'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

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

        $this->command->info('✓ D3L3 Architecture Vulnerabilities Questions seeded successfully!');
    }
}
