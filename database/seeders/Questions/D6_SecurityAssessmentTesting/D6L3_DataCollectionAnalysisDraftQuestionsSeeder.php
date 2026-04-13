<?php

namespace Database\Seeders\Questions\D6_SecurityAssessmentTesting;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D6L3_DataCollectionAnalysisDraftQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D6L3 Data Collection & Analysis Draft Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Modern Security Analytics (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security Information and Event Management (SIEM) correlation rules:',
                'options' => [
                    'Store logs only',
                    'Identify patterns across multiple data sources',
                    'Delete old logs',
                    'Compress data',
                ],
                'correct_options' => ['Identify patterns across multiple data sources'],
                'justifications' => [
                    'Incorrect. SIEM analyzes, not just stores.',
                    'Correct! SIEM correlation rules detect security incidents by analyzing patterns across diverse sources.',
                    'Incorrect. SIEM retains logs for analysis.',
                    'Incorrect. Compression is secondary to analysis.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'SIEM Analytics',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['SIEM', 'Correlation Rules'],
                    'tags' => ['siem', 'correlation', 'analytics'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Extended Detection and Response (XDR) platforms provide:',
                'options' => [
                    'Endpoint data only',
                    'Unified telemetry across endpoints, network, and cloud',
                    'Manual log review',
                    'Compliance reports only',
                ],
                'correct_options' => ['Unified telemetry across endpoints, network, and cloud'],
                'justifications' => [
                    'Incorrect. XDR extends beyond endpoints.',
                    'Correct! XDR unifies security telemetry from multiple sources for comprehensive threat detection.',
                    'Incorrect. XDR automates analysis.',
                    'Incorrect. XDR focuses on threat detection.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'XDR Analytics',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['XDR', 'Unified Analytics'],
                    'tags' => ['xdr', 'telemetry', 'unified'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'User and Entity Behavior Analytics (UEBA) detects:',
                'options' => [
                    'Known signatures only',
                    'Anomalous behavior patterns using machine learning',
                    'Network speeds',
                    'Patch levels',
                ],
                'correct_options' => ['Anomalous behavior patterns using machine learning'],
                'justifications' => [
                    'Incorrect. UEBA finds unknown threats.',
                    'Correct! UEBA uses ML to identify abnormal user and entity behaviors indicating threats.',
                    'Incorrect. UEBA analyzes behavior, not performance.',
                    'Incorrect. UEBA focuses on behavior analytics.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'UEBA',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['UEBA', 'Behavioral Analytics'],
                    'tags' => ['ueba', 'machine-learning', 'behavior'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security data lakes differ from traditional SIEM by:',
                'options' => [
                    'Storing less data',
                    'Enabling flexible schemas and big data analytics',
                    'Being more expensive',
                    'Requiring predefined schemas',
                ],
                'correct_options' => ['Enabling flexible schemas and big data analytics'],
                'justifications' => [
                    'Incorrect. Data lakes store more data.',
                    'Correct! Security data lakes allow schema-on-read and advanced analytics on massive datasets.',
                    'Incorrect. Often more cost-effective at scale.',
                    'Incorrect. Data lakes use flexible schemas.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Security Data Lakes',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Data Lakes', 'Big Data Security'],
                    'tags' => ['data-lake', 'big-data', 'analytics'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Threat hunting platforms leverage:',
                'options' => [
                    'Automated alerts only',
                    'Human expertise with data analytics tools',
                    'Compliance checklists',
                    'Vulnerability scanners',
                ],
                'correct_options' => ['Human expertise with data analytics tools'],
                'justifications' => [
                    'Incorrect. Threat hunting is proactive.',
                    'Correct! Threat hunting combines human intuition with powerful data analytics capabilities.',
                    'Incorrect. Hunting seeks unknown threats.',
                    'Incorrect. Hunting analyzes behaviors, not just vulnerabilities.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Threat Hunting Analytics',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Threat Hunting', 'Data Analytics'],
                    'tags' => ['threat-hunting', 'analytics', 'proactive'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud-native security analytics must handle:',
                'options' => [
                    'Static infrastructure only',
                    'Ephemeral resources and auto-scaling environments',
                    'On-premise logs only',
                    'Fixed IP addresses',
                ],
                'correct_options' => ['Ephemeral resources and auto-scaling environments'],
                'justifications' => [
                    'Incorrect. Cloud infrastructure is dynamic.',
                    'Correct! Cloud analytics must track constantly changing resources and elastic scaling.',
                    'Incorrect. Must handle cloud-native logs.',
                    'Incorrect. Cloud uses dynamic addressing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Cloud Security Analytics',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Cloud Analytics', 'Dynamic Infrastructure'],
                    'tags' => ['cloud', 'analytics', 'ephemeral'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security orchestration automation and response (SOAR) enables:',
                'options' => [
                    'Manual incident handling only',
                    'Automated playbook execution for incident response',
                    'Log storage only',
                    'Compliance reporting only',
                ],
                'correct_options' => ['Automated playbook execution for incident response'],
                'justifications' => [
                    'Incorrect. SOAR automates response.',
                    'Correct! SOAR platforms automate incident response through predefined playbooks.',
                    'Incorrect. SOAR focuses on response automation.',
                    'Incorrect. SOAR is for incident response.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'SOAR',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['SOAR', 'Automated Response'],
                    'tags' => ['soar', 'automation', 'playbooks'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Machine learning in security analytics helps:',
                'options' => [
                    'Replace security analysts',
                    'Identify complex patterns humans might miss',
                    'Eliminate all false positives',
                    'Reduce data collection',
                ],
                'correct_options' => ['Identify complex patterns humans might miss'],
                'justifications' => [
                    'Incorrect. ML augments human analysts.',
                    'Correct! ML excels at finding subtle patterns in massive datasets that humans cannot process.',
                    'Incorrect. ML can also generate false positives.',
                    'Incorrect. ML requires more data, not less.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ML Security Analytics',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Machine Learning', 'Pattern Recognition'],
                    'tags' => ['ml', 'analytics', 'patterns'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Deception technology generates analytics by:',
                'options' => [
                    'Blocking attacks',
                    'Capturing attacker behavior in decoy environments',
                    'Encrypting data',
                    'Compressing logs',
                ],
                'correct_options' => ['Capturing attacker behavior in decoy environments'],
                'justifications' => [
                    'Incorrect. Deception observes, not blocks.',
                    'Correct! Deception technology uses honeypots/decoys to study attacker techniques safely.',
                    'Incorrect. Deception is about misdirection.',
                    'Incorrect. Focus is attacker intelligence.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Deception Analytics',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Deception Technology', 'Honeypots'],
                    'tags' => ['deception', 'honeypot', 'analytics'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Network traffic analysis (NTA) for security focuses on:',
                'options' => [
                    'Bandwidth optimization',
                    'Detecting malicious patterns in network flows',
                    'Increasing network speed',
                    'Routing efficiency',
                ],
                'correct_options' => ['Detecting malicious patterns in network flows'],
                'justifications' => [
                    'Incorrect. NTA for security, not performance.',
                    'Correct! Security NTA identifies threats through abnormal network communication patterns.',
                    'Incorrect. Security, not performance focus.',
                    'Incorrect. Analyzes security, not routing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Network Traffic Analysis',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['NTA', 'Network Analytics'],
                    'tags' => ['nta', 'network', 'traffic-analysis'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Collection Techniques (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Endpoint detection and response (EDR) telemetry includes:',
                'options' => [
                    'Network traffic only',
                    'Process execution, file operations, and registry changes',
                    'User passwords',
                    'Screen captures only',
                ],
                'correct_options' => ['Process execution, file operations, and registry changes'],
                'justifications' => [
                    'Incorrect. EDR focuses on endpoint activity.',
                    'Correct! EDR collects comprehensive endpoint telemetry including processes, files, and system changes.',
                    'Incorrect. EDR doesn\'t collect passwords.',
                    'Incorrect. EDR collects system-level data.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'EDR Telemetry',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['EDR', 'Endpoint Telemetry'],
                    'tags' => ['edr', 'telemetry', 'endpoint'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud workload protection platform (CWPP) data collection covers:',
                'options' => [
                    'On-premise servers only',
                    'Container runtime, serverless functions, and cloud VM activity',
                    'Network perimeter only',
                    'User workstations',
                ],
                'correct_options' => ['Container runtime, serverless functions, and cloud VM activity'],
                'justifications' => [
                    'Incorrect. CWPP is cloud-focused.',
                    'Correct! CWPP collects security data from all cloud workload types including containers and serverless.',
                    'Incorrect. Cloud has no traditional perimeter.',
                    'Incorrect. CWPP focuses on cloud workloads.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'CWPP Data Collection',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['CWPP', 'Cloud Workload Security'],
                    'tags' => ['cwpp', 'cloud', 'workload'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'API security monitoring requires collecting:',
                'options' => [
                    'UI interactions',
                    'API calls, parameters, and response patterns',
                    'Database queries only',
                    'File system logs',
                ],
                'correct_options' => ['API calls, parameters, and response patterns'],
                'justifications' => [
                    'Incorrect. APIs typically have no UI.',
                    'Correct! API monitoring tracks all API requests, parameters passed, and response behaviors.',
                    'Incorrect. Must monitor API layer.',
                    'Incorrect. APIs are application-level.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'API Monitoring',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['API Security', 'API Monitoring'],
                    'tags' => ['api', 'monitoring', 'collection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Container security monitoring data includes:',
                'options' => [
                    'Host OS logs only',
                    'Image vulnerabilities, runtime behavior, and orchestrator events',
                    'Network traffic only',
                    'Source code',
                ],
                'correct_options' => ['Image vulnerabilities, runtime behavior, and orchestrator events'],
                'justifications' => [
                    'Incorrect. Containers need specific monitoring.',
                    'Correct! Container monitoring covers image scans, runtime activity, and Kubernetes events.',
                    'Incorrect. Must monitor container-specific data.',
                    'Incorrect. Runtime monitoring, not source code.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Container Monitoring',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Container Security', 'Runtime Monitoring'],
                    'tags' => ['container', 'monitoring', 'kubernetes'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Zero Trust architectures require collecting:',
                'options' => [
                    'Perimeter logs only',
                    'Every transaction with full context',
                    'Annual assessments',
                    'User passwords',
                ],
                'correct_options' => ['Every transaction with full context'],
                'justifications' => [
                    'Incorrect. Zero Trust has no perimeter.',
                    'Correct! Zero Trust requires collecting detailed context for every access request and transaction.',
                    'Incorrect. Zero Trust needs continuous data.',
                    'Incorrect. Context, not passwords.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Zero Trust Data',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Zero Trust', 'Contextual Data'],
                    'tags' => ['zero-trust', 'context', 'collection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'IoT device security monitoring challenges include:',
                'options' => [
                    'Too few devices',
                    'Limited computing resources and diverse protocols',
                    'Excessive security features',
                    'Standardized interfaces',
                ],
                'correct_options' => ['Limited computing resources and diverse protocols'],
                'justifications' => [
                    'Incorrect. IoT means many devices.',
                    'Correct! IoT devices have constrained resources and use various proprietary protocols.',
                    'Incorrect. IoT often lacks security features.',
                    'Incorrect. IoT uses diverse interfaces.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'IoT Monitoring',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['IoT Security', 'Device Monitoring'],
                    'tags' => ['iot', 'monitoring', 'constraints'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud access security broker (CASB) data collection provides:',
                'options' => [
                    'On-premise visibility only',
                    'Shadow IT discovery and cloud application usage',
                    'Network speeds',
                    'Hardware inventory',
                ],
                'correct_options' => ['Shadow IT discovery and cloud application usage'],
                'justifications' => [
                    'Incorrect. CASB focuses on cloud.',
                    'Correct! CASB discovers unauthorized cloud apps and monitors sanctioned cloud usage.',
                    'Incorrect. Security, not performance focus.',
                    'Incorrect. CASB monitors cloud services.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'CASB Data',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['CASB', 'Shadow IT'],
                    'tags' => ['casb', 'shadow-it', 'cloud'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security data normalization is important for:',
                'options' => [
                    'Reducing storage costs',
                    'Enabling correlation across diverse data sources',
                    'Improving network speed',
                    'Simplifying passwords',
                ],
                'correct_options' => ['Enabling correlation across diverse data sources'],
                'justifications' => [
                    'Incorrect. Normalization may increase storage.',
                    'Correct! Normalization standardizes data formats to enable cross-source correlation.',
                    'Incorrect. Data processing, not network.',
                    'Incorrect. Unrelated to authentication.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Data Normalization',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Data Normalization', 'Log Standards'],
                    'tags' => ['normalization', 'correlation', 'standards'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Packet capture (PCAP) analysis for security focuses on:',
                'options' => [
                    'Network optimization',
                    'Malware communication and data exfiltration',
                    'Bandwidth measurement',
                    'Cable testing',
                ],
                'correct_options' => ['Malware communication and data exfiltration'],
                'justifications' => [
                    'Incorrect. Security, not performance focus.',
                    'Correct! Security PCAP analysis identifies malicious traffic patterns and stolen data.',
                    'Incorrect. Performance is secondary.',
                    'Incorrect. PCAP is logical, not physical.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'PCAP Analysis',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Packet Capture', 'Network Forensics'],
                    'tags' => ['pcap', 'packet-analysis', 'forensics'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Distributed tracing in microservices helps security by:',
                'options' => [
                    'Speeding up services',
                    'Tracking requests across multiple services for anomalies',
                    'Reducing costs',
                    'Simplifying architecture',
                ],
                'correct_options' => ['Tracking requests across multiple services for anomalies'],
                'justifications' => [
                    'Incorrect. Performance is side benefit.',
                    'Correct! Distributed tracing follows requests through microservices to detect security anomalies.',
                    'Incorrect. May increase costs.',
                    'Incorrect. Adds complexity for visibility.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Distributed Tracing',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Distributed Tracing', 'Microservices Security'],
                    'tags' => ['tracing', 'microservices', 'observability'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Advanced Analysis and Reporting (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Threat intelligence integration with security analytics enables:',
                'options' => [
                    'Faster networks',
                    'Context enrichment for security events',
                    'Reduced logging',
                    'Simpler reports',
                ],
                'correct_options' => ['Context enrichment for security events'],
                'justifications' => [
                    'Incorrect. Not performance related.',
                    'Correct! Threat intel provides context about attackers, IOCs, and TTPs for better analysis.',
                    'Incorrect. May require more logging.',
                    'Incorrect. Adds complexity but value.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Threat Intel Integration',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Threat Intelligence', 'Context Enrichment'],
                    'tags' => ['threat-intel', 'enrichment', 'context'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security metrics that matter focus on:',
                'options' => [
                    'Volume of alerts generated',
                    'Risk reduction and time to detect/respond',
                    'Number of tools deployed',
                    'Lines of code scanned',
                ],
                'correct_options' => ['Risk reduction and time to detect/respond'],
                'justifications' => [
                    'Incorrect. Quality over quantity.',
                    'Correct! Effective metrics measure actual security improvement and response effectiveness.',
                    'Incorrect. Tools don\'t equal security.',
                    'Incorrect. Coverage doesn\'t ensure quality.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Security Metrics',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Security Metrics', 'KPIs'],
                    'tags' => ['metrics', 'kpi', 'measurement'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Executive security dashboards should emphasize:',
                'options' => [
                    'Technical details',
                    'Business risk and security posture trends',
                    'Log file counts',
                    'Firewall rules',
                ],
                'correct_options' => ['Business risk and security posture trends'],
                'justifications' => [
                    'Incorrect. Executives need business context.',
                    'Correct! Executive dashboards translate security data into business risk and trend insights.',
                    'Incorrect. Too technical for executives.',
                    'Incorrect. Operational, not executive level.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Executive Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Executive Dashboards', 'Risk Communication'],
                    'tags' => ['reporting', 'executive', 'dashboard'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Attack path analysis reveals:',
                'options' => [
                    'Network topology only',
                    'Potential routes attackers could take to critical assets',
                    'User behavior',
                    'Patch levels',
                ],
                'correct_options' => ['Potential routes attackers could take to critical assets'],
                'justifications' => [
                    'Incorrect. Includes logical paths too.',
                    'Correct! Attack path analysis maps potential attack chains from entry to critical targets.',
                    'Incorrect. Focuses on attack routes.',
                    'Incorrect. Analyzes paths, not just vulnerabilities.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Attack Path Analysis',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Attack Path', 'Kill Chain Analysis'],
                    'tags' => ['attack-path', 'analysis', 'visualization'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security data visualization best practices include:',
                'options' => [
                    'Complex 3D graphics',
                    'Clear, actionable insights aligned to audience',
                    'Maximum data density',
                    'Technical jargon',
                ],
                'correct_options' => ['Clear, actionable insights aligned to audience'],
                'justifications' => [
                    'Incorrect. Clarity over complexity.',
                    'Correct! Effective visualization presents clear, actionable information appropriate for the audience.',
                    'Incorrect. Clarity over density.',
                    'Incorrect. Adjust language to audience.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Data Visualization',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Data Visualization', 'Dashboard Design'],
                    'tags' => ['visualization', 'dashboards', 'reporting'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Forensic timeline analysis helps establish:',
                'options' => [
                    'Future predictions',
                    'Sequence of events during security incidents',
                    'Network performance',
                    'User preferences',
                ],
                'correct_options' => ['Sequence of events during security incidents'],
                'justifications' => [
                    'Incorrect. Forensics analyzes past events.',
                    'Correct! Timeline analysis reconstructs the chronological sequence of incident activities.',
                    'Incorrect. Security, not performance focus.',
                    'Incorrect. Analyzes actions, not preferences.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Timeline Analysis',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Forensic Timeline', 'Incident Reconstruction'],
                    'tags' => ['forensics', 'timeline', 'analysis'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Predictive security analytics uses:',
                'options' => [
                    'Historical data only',
                    'Machine learning to forecast potential security incidents',
                    'Manual predictions',
                    'Compliance checklists',
                ],
                'correct_options' => ['Machine learning to forecast potential security incidents'],
                'justifications' => [
                    'Incorrect. Combines historical with ML.',
                    'Correct! Predictive analytics uses ML models to identify likely future security events.',
                    'Incorrect. Automated ML predictions.',
                    'Incorrect. Predictive, not compliance focused.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Predictive Analytics',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Predictive Analytics', 'ML Forecasting'],
                    'tags' => ['predictive', 'ml', 'forecasting'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Continuous security monitoring differs from periodic assessments by:',
                'options' => [
                    'Being less thorough',
                    'Providing real-time visibility into security posture',
                    'Costing less',
                    'Finding fewer issues',
                ],
                'correct_options' => ['Providing real-time visibility into security posture'],
                'justifications' => [
                    'Incorrect. Can be equally thorough.',
                    'Correct! Continuous monitoring provides ongoing, real-time security status versus point-in-time.',
                    'Incorrect. May cost more initially.',
                    'Incorrect. Often finds more issues faster.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Continuous Monitoring',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Continuous Monitoring', 'Real-Time Security'],
                    'tags' => ['continuous', 'monitoring', 'real-time'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Risk quantification in security reporting involves:',
                'options' => [
                    'Subjective opinions only',
                    'Translating technical risks into business impact',
                    'Technical metrics only',
                    'Ignoring likelihood',
                ],
                'correct_options' => ['Translating technical risks into business impact'],
                'justifications' => [
                    'Incorrect. Quantification needs objective data.',
                    'Correct! Risk quantification converts security issues into measurable business impact.',
                    'Incorrect. Must include business context.',
                    'Incorrect. Likelihood is key component.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Risk Quantification',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Risk Quantification', 'Business Impact'],
                    'tags' => ['risk', 'quantification', 'business-impact'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Security analytics maturity progression typically follows:',
                'options' => [
                    'Random implementation',
                    'Reactive logging to predictive analytics',
                    'Predictive to reactive',
                    'No standard progression',
                ],
                'correct_options' => ['Reactive logging to predictive analytics'],
                'justifications' => [
                    'Incorrect. Maturity follows patterns.',
                    'Correct! Organizations typically evolve from basic logging through correlation to predictive capabilities.',
                    'Incorrect. Progresses toward predictive.',
                    'Incorrect. Common maturity patterns exist.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Analytics Maturity',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Analytics Maturity', 'Security Evolution'],
                    'tags' => ['maturity', 'analytics', 'evolution'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Emerging Trends and Technologies (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Quantum computing impact on security analytics includes:',
                'options' => [
                    'No impact',
                    'Breaking current encryption and enabling new analysis methods',
                    'Slower processing',
                    'Simplified algorithms',
                ],
                'correct_options' => ['Breaking current encryption and enabling new analysis methods'],
                'justifications' => [
                    'Incorrect. Quantum has major impact.',
                    'Correct! Quantum computing threatens current crypto but enables powerful new analytics.',
                    'Incorrect. Quantum is exponentially faster.',
                    'Incorrect. Quantum algorithms are complex.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Quantum Analytics',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Quantum Computing', 'Post-Quantum Security'],
                    'tags' => ['quantum', 'future', 'cryptography'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Homomorphic encryption enables:',
                'options' => [
                    'Faster processing',
                    'Analysis of encrypted data without decryption',
                    'Weaker encryption',
                    'Data compression',
                ],
                'correct_options' => ['Analysis of encrypted data without decryption'],
                'justifications' => [
                    'Incorrect. Currently slower than plaintext.',
                    'Correct! Homomorphic encryption allows computation on encrypted data while maintaining privacy.',
                    'Incorrect. Provides strong encryption.',
                    'Incorrect. About privacy, not compression.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Homomorphic Encryption',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Homomorphic Encryption', 'Privacy-Preserving Analytics'],
                    'tags' => ['homomorphic', 'encryption', 'privacy'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Federated learning for security analytics allows:',
                'options' => [
                    'Centralized data collection',
                    'Model training without sharing raw data',
                    'Faster networks',
                    'Reduced security',
                ],
                'correct_options' => ['Model training without sharing raw data'],
                'justifications' => [
                    'Incorrect. Federated avoids centralization.',
                    'Correct! Federated learning trains ML models across distributed data without centralizing it.',
                    'Incorrect. About privacy, not speed.',
                    'Incorrect. Enhances privacy and security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Federated Learning',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Federated Learning', 'Distributed ML'],
                    'tags' => ['federated-learning', 'ml', 'privacy'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Graph analytics for security helps identify:',
                'options' => [
                    'Network speeds',
                    'Complex relationships and attack paths',
                    'Storage capacity',
                    'Color preferences',
                ],
                'correct_options' => ['Complex relationships and attack paths'],
                'justifications' => [
                    'Incorrect. Not performance focused.',
                    'Correct! Graph analytics reveals hidden relationships and potential attack paths in data.',
                    'Incorrect. Analyzes relationships, not storage.',
                    'Incorrect. Security, not UI analytics.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Graph Analytics',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Graph Analytics', 'Relationship Analysis'],
                    'tags' => ['graph', 'analytics', 'relationships'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Natural language processing (NLP) in security analytics enables:',
                'options' => [
                    'Faster typing',
                    'Analysis of unstructured security data and reports',
                    'Network optimization',
                    'Code compilation',
                ],
                'correct_options' => ['Analysis of unstructured security data and reports'],
                'justifications' => [
                    'Incorrect. NLP analyzes text, not typing.',
                    'Correct! NLP processes security reports, threat intelligence, and logs in natural language.',
                    'Incorrect. Text analysis, not networking.',
                    'Incorrect. Analyzes human language, not code.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'NLP Security Analytics',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['NLP', 'Text Analytics'],
                    'tags' => ['nlp', 'text-analysis', 'unstructured-data'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Explainable AI (XAI) in security analytics provides:',
                'options' => [
                    'Black box decisions',
                    'Transparent reasoning for security decisions',
                    'Faster processing only',
                    'Reduced accuracy',
                ],
                'correct_options' => ['Transparent reasoning for security decisions'],
                'justifications' => [
                    'Incorrect. XAI opposes black box.',
                    'Correct! XAI makes AI security decisions understandable and auditable by humans.',
                    'Incorrect. Focus is transparency, not speed.',
                    'Incorrect. Maintains accuracy with explainability.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Explainable AI',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['XAI', 'AI Transparency'],
                    'tags' => ['xai', 'explainable', 'transparency'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy-enhancing technologies (PETs) in analytics include:',
                'options' => [
                    'Data deletion only',
                    'Differential privacy and secure multi-party computation',
                    'Weaker encryption',
                    'Public data sharing',
                ],
                'correct_options' => ['Differential privacy and secure multi-party computation'],
                'justifications' => [
                    'Incorrect. PETs enable analysis, not deletion.',
                    'Correct! PETs like differential privacy allow analytics while preserving individual privacy.',
                    'Incorrect. PETs enhance security.',
                    'Incorrect. PETs protect privacy.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Privacy-Enhancing Tech',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['PETs', 'Privacy Analytics'],
                    'tags' => ['pets', 'privacy', 'differential-privacy'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Streaming analytics for security processes data:',
                'options' => [
                    'In daily batches',
                    'In real-time as it arrives',
                    'Monthly',
                    'Annually',
                ],
                'correct_options' => ['In real-time as it arrives'],
                'justifications' => [
                    'Incorrect. Streaming is continuous.',
                    'Correct! Streaming analytics processes security events in real-time for immediate detection.',
                    'Incorrect. Too slow for streaming.',
                    'Incorrect. Streaming is real-time.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Streaming Analytics',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Stream Processing', 'Real-Time Analytics'],
                    'tags' => ['streaming', 'real-time', 'analytics'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Edge computing security analytics benefits include:',
                'options' => [
                    'Centralized processing only',
                    'Reduced latency and local threat detection',
                    'Increased bandwidth usage',
                    'Simplified architecture',
                ],
                'correct_options' => ['Reduced latency and local threat detection'],
                'justifications' => [
                    'Incorrect. Edge is distributed.',
                    'Correct! Edge analytics processes security data locally for faster detection and response.',
                    'Incorrect. Reduces bandwidth needs.',
                    'Incorrect. Adds architectural complexity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Edge Analytics',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Edge Computing', 'Distributed Analytics'],
                    'tags' => ['edge', 'distributed', 'analytics'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Automated remediation based on analytics requires:',
                'options' => [
                    'Manual approval for every action',
                    'Confidence thresholds and rollback capabilities',
                    'No human oversight',
                    'Disabling all controls',
                ],
                'correct_options' => ['Confidence thresholds and rollback capabilities'],
                'justifications' => [
                    'Incorrect. Automation reduces manual steps.',
                    'Correct! Automated remediation needs confidence levels and ability to undo actions if needed.',
                    'Incorrect. Human oversight still important.',
                    'Incorrect. Remediation enforces controls.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Automated Remediation',
                'metadata' => json_encode([
                    'domain' => 'Security Assessment and Testing',
                    'lesson' => 'Data Collection & Analysis',
                    'references' => ['Automated Response', 'SOAR'],
                    'tags' => ['automation', 'remediation', 'soar'],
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

        $this->command->info('Successfully seeded '.count($questions).' D6L3 Data Collection & Analysis draft questions');
    }
}
