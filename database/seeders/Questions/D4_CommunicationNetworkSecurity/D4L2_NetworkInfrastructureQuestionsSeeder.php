<?php

namespace Database\Seeders\Questions\D4_CommunicationNetworkSecurity;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D4L2_NetworkInfrastructureQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D4L2 Network Infrastructure Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Network Topology - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which network topology provides the highest fault tolerance?',
                'options' => [
                    'Bus',
                    'Star',
                    'Ring',
                    'Mesh',
                ],
                'correct_options' => ['Mesh'],
                'justifications' => [
                    'Incorrect. Bus has single point of failure.',
                    'Incorrect. Star fails if central hub fails.',
                    'Incorrect. Ring fails if any node fails.',
                    'Correct! Mesh topology provides multiple paths between nodes for redundancy.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Transport Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Network Topology', 'Mesh', 'Fault Tolerance'],
                    'tags' => ['topology', 'redundancy'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Control Plane - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary function of the control plane in network architecture?',
                'options' => [
                    'Forward user data',
                    'Make routing decisions',
                    'Provide power to devices',
                    'Store configuration files',
                ],
                'correct_options' => ['Make routing decisions'],
                'justifications' => [
                    'Incorrect. Data plane forwards user data.',
                    'Correct! Control plane handles routing protocols and makes forwarding decisions.',
                    'Incorrect. Power is physical infrastructure.',
                    'Incorrect. Management plane handles configuration.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Transport Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Control Plane', 'Routing', 'Network Architecture'],
                    'tags' => ['control-plane', 'routing'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Traffic Flows - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In modern data centers, what type of traffic flow has increased significantly?',
                'options' => [
                    'North-South only',
                    'East-West',
                    'Diagonal',
                    'Vertical only',
                ],
                'correct_options' => ['East-West'],
                'justifications' => [
                    'Incorrect. North-South is traditional client-server.',
                    'Correct! East-West traffic between servers has increased due to microservices and distributed apps.',
                    'Incorrect. Not a standard traffic flow term.',
                    'Incorrect. Not a standard designation.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Traffic Flows',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Traffic Flows', 'East-West', 'Data Center'],
                    'tags' => ['traffic-flows', 'east-west'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Network Performance - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which metric measures the variation in packet arrival times?',
                'options' => [
                    'Bandwidth',
                    'Latency',
                    'Jitter',
                    'Throughput',
                ],
                'correct_options' => ['Jitter'],
                'justifications' => [
                    'Incorrect. Bandwidth is capacity.',
                    'Incorrect. Latency is delay.',
                    'Correct! Jitter measures the variation in packet delay, critical for real-time applications.',
                    'Incorrect. Throughput is actual data transfer rate.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Network Performance Metrics',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Network Metrics', 'Jitter', 'QoS'],
                    'tags' => ['jitter', 'performance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Network Observability - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What distinguishes network observability from traditional monitoring?',
                'options' => [
                    'Lower cost',
                    'Understanding why events occur, not just what happened',
                    'Faster alerts',
                    'Less data collection',
                ],
                'correct_options' => ['Understanding why events occur, not just what happened'],
                'justifications' => [
                    'Incorrect. Cost varies by implementation.',
                    'Correct! Observability provides context and correlation to understand root causes.',
                    'Incorrect. Alert speed is similar.',
                    'Incorrect. Often requires more data.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Network Monitoring Management',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Network Observability', 'Monitoring', 'Root Cause Analysis'],
                    'tags' => ['observability', 'monitoring'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Physical Segmentation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the most secure form of network segmentation?',
                'options' => [
                    'VLANs',
                    'Firewalls',
                    'Air-gapping',
                    'ACLs',
                ],
                'correct_options' => ['Air-gapping'],
                'justifications' => [
                    'Incorrect. VLANs are logical separation.',
                    'Incorrect. Firewalls filter but maintain connectivity.',
                    'Correct! Air-gapping physically isolates networks with no connection, preventing all network attacks.',
                    'Incorrect. ACLs are logical controls.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Physical Segmentation',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Air-gapping', 'Physical Security', 'Network Isolation'],
                    'tags' => ['air-gap', 'segmentation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // VLAN Security - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the default VLAN (VLAN 1) security concern?',
                'options' => [
                    'Too slow',
                    'Cannot be changed on many devices',
                    'Uses too much bandwidth',
                    'Incompatible with IPv6',
                ],
                'correct_options' => ['Cannot be changed on many devices'],
                'justifications' => [
                    'Incorrect. Performance is not the issue.',
                    'Correct! Many devices cannot change VLAN 1, making it a known target for attacks.',
                    'Incorrect. Bandwidth usage is normal.',
                    'Incorrect. VLANs work with IPv6.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Logical Segmentation VLANs VPNs',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['VLAN Security', 'Default VLAN', 'Best Practices'],
                    'tags' => ['vlan', 'default-vlan'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Micro-segmentation - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does micro-segmentation differ from traditional network segmentation?',
                'options' => [
                    'Uses smaller cables',
                    'Creates granular, workload-level security zones',
                    'Requires less hardware',
                    'Only works with IPv6',
                ],
                'correct_options' => ['Creates granular, workload-level security zones'],
                'justifications' => [
                    'Incorrect. Not about physical size.',
                    'Correct! Micro-segmentation creates security policies at individual workload level, not just network zones.',
                    'Incorrect. Often requires more resources.',
                    'Incorrect. Works with any IP version.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Micro segmentation',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Micro-segmentation', 'Zero Trust', 'Workload Security'],
                    'tags' => ['micro-segmentation', 'zero-trust'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SDN Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary security concern with SDN architecture?',
                'options' => [
                    'Slower performance',
                    'Centralized control plane as single point of failure',
                    'Higher cost',
                    'IPv4 incompatibility',
                ],
                'correct_options' => ['Centralized control plane as single point of failure'],
                'justifications' => [
                    'Incorrect. SDN can improve performance.',
                    'Correct! SDN\'s centralized controller becomes a critical target; compromise affects entire network.',
                    'Incorrect. Cost varies by implementation.',
                    'Incorrect. SDN works with IPv4.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'SDN NFV',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['SDN Security', 'Control Plane', 'Single Point of Failure'],
                    'tags' => ['sdn', 'control-plane'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // VPC Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security feature is unique to Virtual Private Clouds?',
                'options' => [
                    'Physical isolation',
                    'Logical isolation with cloud-native security controls',
                    'No internet access',
                    'Unlimited bandwidth',
                ],
                'correct_options' => ['Logical isolation with cloud-native security controls'],
                'justifications' => [
                    'Incorrect. VPCs are logically isolated.',
                    'Correct! VPCs provide logical isolation with integrated security groups, NACLs, and cloud-native controls.',
                    'Incorrect. VPCs can have internet access.',
                    'Incorrect. Bandwidth has limits.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'VPC Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['VPC', 'Cloud Security', 'Network Isolation'],
                    'tags' => ['vpc', 'cloud-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Edge Network Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary security challenge at network edge locations?',
                'options' => [
                    'Too much bandwidth',
                    'Limited security resources and visibility',
                    'Faster speeds',
                    'IPv6 requirement',
                ],
                'correct_options' => ['Limited security resources and visibility'],
                'justifications' => [
                    'Incorrect. Bandwidth is not the security issue.',
                    'Correct! Edge locations often lack full security stacks and centralized visibility.',
                    'Incorrect. Speed is not a security challenge.',
                    'Incorrect. IPv6 is not required.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Edge Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Edge Security', 'Edge Computing', 'Distributed Security'],
                    'tags' => ['edge-networks', 'security-challenges'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // CDN Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do CDNs help with DDoS protection?',
                'options' => [
                    'Block all traffic',
                    'Absorb and distribute attack traffic across global infrastructure',
                    'Slow down connections',
                    'Encrypt all data',
                ],
                'correct_options' => ['Absorb and distribute attack traffic across global infrastructure'],
                'justifications' => [
                    'Incorrect. CDNs don\'t block legitimate traffic.',
                    'Correct! CDNs use massive distributed infrastructure to absorb DDoS attacks.',
                    'Incorrect. CDNs improve performance.',
                    'Incorrect. Encryption is separate feature.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'CDNs',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['CDN Security', 'DDoS Protection', 'Distributed Infrastructure'],
                    'tags' => ['cdn', 'ddos-protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100...
            // Cut-through vs Store-and-Forward - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the security advantage of store-and-forward switching?',
                'options' => [
                    'Faster processing',
                    'Error checking before forwarding',
                    'Less memory usage',
                    'Higher bandwidth',
                ],
                'correct_options' => ['Error checking before forwarding'],
                'justifications' => [
                    'Incorrect. Store-and-forward is slower.',
                    'Correct! Store-and-forward checks entire frame for errors before forwarding, preventing corrupted data.',
                    'Incorrect. Uses more memory.',
                    'Incorrect. Bandwidth is not affected.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Transport Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Switching Methods', 'Store-and-Forward', 'Error Detection'],
                    'tags' => ['switching', 'store-forward'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Management Plane Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which protocol should be used for secure management plane access?',
                'options' => [
                    'Telnet',
                    'HTTP',
                    'SSH',
                    'FTP',
                ],
                'correct_options' => ['SSH'],
                'justifications' => [
                    'Incorrect. Telnet is unencrypted.',
                    'Incorrect. HTTP is unencrypted.',
                    'Correct! SSH provides encrypted management access for network devices.',
                    'Incorrect. FTP is for file transfer, not management.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Transport Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Management Plane', 'SSH', 'Secure Access'],
                    'tags' => ['management-plane', 'ssh'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Traffic Analysis - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is east-west traffic harder to monitor than north-south?',
                'options' => [
                    'It moves faster',
                    'Traditional perimeter security doesn\'t inspect internal traffic',
                    'It uses different protocols',
                    'It\'s encrypted by default',
                ],
                'correct_options' => ['Traditional perimeter security doesn\'t inspect internal traffic'],
                'justifications' => [
                    'Incorrect. Speed is similar.',
                    'Correct! Perimeter controls miss lateral movement between internal systems.',
                    'Incorrect. Uses same protocols.',
                    'Incorrect. Not encrypted by default.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Traffic Flows',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Traffic Analysis', 'East-West Traffic', 'Internal Security'],
                    'tags' => ['traffic-analysis', 'lateral-movement'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SNR Security - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can signal-to-noise ratio indicate a security issue?',
                'options' => [
                    'High SNR means encryption',
                    'Sudden SNR drops may indicate jamming attacks',
                    'Low SNR improves security',
                    'SNR doesn\'t relate to security',
                ],
                'correct_options' => ['Sudden SNR drops may indicate jamming attacks'],
                'justifications' => [
                    'Incorrect. SNR doesn\'t indicate encryption.',
                    'Correct! Sudden SNR degradation can indicate interference or jamming attacks on wireless networks.',
                    'Incorrect. Low SNR degrades communication.',
                    'Incorrect. SNR changes can indicate attacks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Network Performance Metrics',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Signal-to-Noise Ratio', 'Jamming', 'Wireless Security'],
                    'tags' => ['snr', 'jamming'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Traffic Shaping Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can traffic shaping be used as a security control?',
                'options' => [
                    'Encrypt all traffic',
                    'Rate limit potential DDoS traffic',
                    'Block all traffic',
                    'Increase bandwidth',
                ],
                'correct_options' => ['Rate limit potential DDoS traffic'],
                'justifications' => [
                    'Incorrect. Shaping doesn\'t encrypt.',
                    'Correct! Traffic shaping can limit the impact of volumetric attacks by controlling traffic rates.',
                    'Incorrect. Shaping controls rate, not access.',
                    'Incorrect. Shaping limits, doesn\'t increase.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Network Monitoring Management',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Traffic Shaping', 'Rate Limiting', 'DDoS Mitigation'],
                    'tags' => ['traffic-shaping', 'rate-limiting'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Out-of-Band Management - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary security benefit of out-of-band management?',
                'options' => [
                    'Faster configuration',
                    'Isolated from production network attacks',
                    'Uses less bandwidth',
                    'Cheaper to implement',
                ],
                'correct_options' => ['Isolated from production network attacks'],
                'justifications' => [
                    'Incorrect. Speed is not the benefit.',
                    'Correct! OOB management uses separate network, protecting management access from production network compromises.',
                    'Incorrect. Bandwidth is separate concern.',
                    'Incorrect. Often more expensive.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Physical Segmentation',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Out-of-Band Management', 'Network Isolation', 'Management Security'],
                    'tags' => ['oob-management', 'isolation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // VLAN Tagging - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the IEEE standard for VLAN tagging?',
                'options' => [
                    '802.1Q',
                    '802.11',
                    '802.3',
                    '802.1X',
                ],
                'correct_options' => ['802.1Q'],
                'justifications' => [
                    'Correct! 802.1Q defines VLAN tagging for Ethernet frames.',
                    'Incorrect. 802.11 is for wireless.',
                    'Incorrect. 802.3 is for Ethernet.',
                    'Incorrect. 802.1X is for port authentication.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Logical Segmentation VLANs VPNs',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['VLAN Tagging', '802.1Q', 'IEEE Standards'],
                    'tags' => ['vlan', '802.1q'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // VRF Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does Virtual Routing and Forwarding (VRF) enhance security?',
                'options' => [
                    'Encrypts all routes',
                    'Creates separate routing tables for isolation',
                    'Increases routing speed',
                    'Reduces configuration',
                ],
                'correct_options' => ['Creates separate routing tables for isolation'],
                'justifications' => [
                    'Incorrect. VRF doesn\'t encrypt.',
                    'Correct! VRF creates multiple virtual routers with separate routing tables, isolating traffic paths.',
                    'Incorrect. Not about speed.',
                    'Incorrect. Increases complexity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Logical Segmentation VLANs VPNs',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['VRF', 'Routing Isolation', 'Virtual Routing'],
                    'tags' => ['vrf', 'routing-isolation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zero Trust Micro-segmentation - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a micro-segmentation strategy for a hospital network. Which approach provides **BEST** security?',
                'options' => [
                    'Segment by department only',
                    'Identity-based segmentation with medical device isolation',
                    'Single flat network with firewalls',
                    'VLAN per floor',
                ],
                'correct_options' => ['Identity-based segmentation with medical device isolation'],
                'justifications' => [
                    'Incorrect. Too coarse for healthcare.',
                    'Correct! Combines user identity policies with dedicated segments for vulnerable medical devices.',
                    'Incorrect. Insufficient segmentation.',
                    'Incorrect. Physical layout != security zones.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Micro segmentation',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Healthcare Security', 'Micro-segmentation', 'Medical Device Security'],
                    'tags' => ['healthcare', 'micro-segmentation'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // NFV Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What unique security challenge does Network Functions Virtualization introduce?',
                'options' => [
                    'Hardware failures',
                    'VM escape attacks on virtualized network functions',
                    'Power consumption',
                    'License management',
                ],
                'correct_options' => ['VM escape attacks on virtualized network functions'],
                'justifications' => [
                    'Incorrect. Hardware exists in traditional networks.',
                    'Correct! NFV runs network functions as VMs, introducing hypervisor attack surface.',
                    'Incorrect. Not a security issue.',
                    'Incorrect. Administrative, not security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'SDN NFV',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['NFV Security', 'VM Escape', 'Virtualization'],
                    'tags' => ['nfv', 'vm-escape'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SD-WAN Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security feature is typically built into SD-WAN solutions?',
                'options' => [
                    'Physical locks',
                    'End-to-end encryption between sites',
                    'Biometric authentication',
                    'Air-gapping',
                ],
                'correct_options' => ['End-to-end encryption between sites'],
                'justifications' => [
                    'Incorrect. SD-WAN is software-defined.',
                    'Correct! SD-WAN typically includes automatic IPSec tunnel creation between sites.',
                    'Incorrect. Not typical SD-WAN feature.',
                    'Incorrect. SD-WAN connects sites.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'SDN NFV',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['SD-WAN', 'Encryption', 'Site-to-Site'],
                    'tags' => ['sd-wan', 'encryption'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // VPC Peering - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security consideration is important for VPC peering?',
                'options' => [
                    'Bandwidth limitations',
                    'Transitive trust relationships',
                    'Color coding',
                    'Physical distance',
                ],
                'correct_options' => ['Transitive trust relationships'],
                'justifications' => [
                    'Incorrect. Performance, not security.',
                    'Correct! VPC peering isn\'t transitive; each connection must be explicitly configured and secured.',
                    'Incorrect. Not relevant.',
                    'Incorrect. VPCs are logical.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'VPC Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['VPC Peering', 'Trust Relationships', 'Cloud Networking'],
                    'tags' => ['vpc-peering', 'trust'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Edge Computing Security - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Evaluate edge computing security strategies. Which is **MOST** effective?',
                'options' => [
                    'Centralize all security functions',
                    'Distributed security with autonomous edge protection',
                    'Rely on physical security only',
                    'Process everything in the cloud',
                ],
                'correct_options' => ['Distributed security with autonomous edge protection'],
                'justifications' => [
                    'Incorrect. Edge may lose connectivity.',
                    'Correct! Edge locations need autonomous security that can function without constant central control.',
                    'Incorrect. Insufficient for cyber threats.',
                    'Incorrect. Defeats edge purpose.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Edge Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Edge Security', 'Distributed Protection', 'Autonomous Security'],
                    'tags' => ['edge-computing', 'distributed-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // CDN Cache Poisoning - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can CDN cache poisoning attacks be prevented?',
                'options' => [
                    'Disable caching',
                    'Strict cache key validation and origin authentication',
                    'Use smaller caches',
                    'Cache everything',
                ],
                'correct_options' => ['Strict cache key validation and origin authentication'],
                'justifications' => [
                    'Incorrect. Defeats CDN purpose.',
                    'Correct! Validating cache keys and authenticating origin servers prevents malicious content caching.',
                    'Incorrect. Size doesn\'t prevent poisoning.',
                    'Incorrect. Increases attack surface.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'CDNs',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['CDN Security', 'Cache Poisoning', 'Origin Authentication'],
                    'tags' => ['cdn', 'cache-poisoning'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Network Topology Security - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which topology is most vulnerable to eavesdropping?',
                'options' => [
                    'Star',
                    'Bus',
                    'Ring',
                    'Mesh',
                ],
                'correct_options' => ['Bus'],
                'justifications' => [
                    'Incorrect. Central switch provides some isolation.',
                    'Correct! Bus topology shares medium; all stations see all traffic.',
                    'Incorrect. Point-to-point connections.',
                    'Incorrect. Direct connections limit exposure.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Transport Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Network Topology', 'Eavesdropping', 'Bus Topology'],
                    'tags' => ['topology', 'eavesdropping'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Latency vs Security - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does security inspection affect network latency?',
                'options' => [
                    'No impact',
                    'Adds processing delay for deep inspection',
                    'Reduces latency',
                    'Only affects bandwidth',
                ],
                'correct_options' => ['Adds processing delay for deep inspection'],
                'justifications' => [
                    'Incorrect. Security processing takes time.',
                    'Correct! Deep packet inspection, IDS/IPS, and content filtering add processing latency.',
                    'Incorrect. Security adds delay.',
                    'Incorrect. Affects both latency and throughput.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Network Performance Metrics',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Latency', 'Security Trade-offs', 'Performance Impact'],
                    'tags' => ['latency', 'performance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Fault Tolerance - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which network design principle supports both availability and security?',
                'options' => [
                    'Single point of failure',
                    'Redundant paths with diverse routing',
                    'Minimal connections',
                    'Centralized control',
                ],
                'correct_options' => ['Redundant paths with diverse routing'],
                'justifications' => [
                    'Incorrect. Reduces both availability and security.',
                    'Correct! Redundancy maintains availability while diverse paths prevent single compromise points.',
                    'Incorrect. Limits failover options.',
                    'Incorrect. Creates critical target.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Network Monitoring Management',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Fault Tolerance', 'Redundancy', 'Diverse Routing'],
                    'tags' => ['fault-tolerance', 'redundancy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Private VLAN - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security benefit do Private VLANs provide?',
                'options' => [
                    'Faster switching',
                    'Isolation between hosts on same VLAN',
                    'Better encryption',
                    'Simpler configuration',
                ],
                'correct_options' => ['Isolation between hosts on same VLAN'],
                'justifications' => [
                    'Incorrect. Not about performance.',
                    'Correct! Private VLANs prevent direct host-to-host communication within the same VLAN.',
                    'Incorrect. PVLANs don\'t encrypt.',
                    'Incorrect. More complex configuration.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Logical Segmentation VLANs VPNs',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Private VLAN', 'Host Isolation', 'Layer 2 Security'],
                    'tags' => ['pvlan', 'isolation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Network Overlay Security - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the main security consideration for network overlays like VXLAN?',
                'options' => [
                    'Physical security',
                    'Visibility into encapsulated traffic',
                    'Cable management',
                    'Power requirements',
                ],
                'correct_options' => ['Visibility into encapsulated traffic'],
                'justifications' => [
                    'Incorrect. Overlays are logical.',
                    'Correct! Traditional security tools may not inspect VXLAN-encapsulated traffic without proper configuration.',
                    'Incorrect. Not relevant to overlays.',
                    'Incorrect. No impact on power.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Micro segmentation',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['VXLAN', 'Network Overlays', 'Traffic Visibility'],
                    'tags' => ['vxlan', 'overlay-networks'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // API Security in SDN - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is critical for securing SDN northbound APIs?',
                'options' => [
                    'Physical locks',
                    'Strong authentication and encrypted communications',
                    'Slower speeds',
                    'Proprietary protocols',
                ],
                'correct_options' => ['Strong authentication and encrypted communications'],
                'justifications' => [
                    'Incorrect. APIs are logical interfaces.',
                    'Correct! Northbound APIs control the SDN; compromise means network-wide impact.',
                    'Incorrect. Speed not related to security.',
                    'Incorrect. Standards-based is better.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'SDN NFV',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['SDN APIs', 'Northbound Interface', 'API Security'],
                    'tags' => ['sdn', 'api-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // VPC Security Groups - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do VPC security groups differ from traditional firewalls?',
                'options' => [
                    'They\'re hardware-based',
                    'Stateful and applied at instance level',
                    'They only block inbound traffic',
                    'They\'re slower',
                ],
                'correct_options' => ['Stateful and applied at instance level'],
                'justifications' => [
                    'Incorrect. Security groups are software-defined.',
                    'Correct! Security groups are stateful rules applied directly to cloud instances.',
                    'Incorrect. Control both directions.',
                    'Incorrect. Often faster due to distribution.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'VPC Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Security Groups', 'Cloud Firewalls', 'Stateful Rules'],
                    'tags' => ['security-groups', 'vpc'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Peering Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security measure is essential for BGP peering?',
                'options' => [
                    'Open access',
                    'MD5 authentication and prefix filtering',
                    'Faster routers',
                    'Unlimited routes',
                ],
                'correct_options' => ['MD5 authentication and prefix filtering'],
                'justifications' => [
                    'Incorrect. BGP needs protection.',
                    'Correct! MD5 authenticates peers while prefix filtering prevents route injection attacks.',
                    'Incorrect. Speed not security measure.',
                    'Incorrect. Route limits prevent attacks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Edge Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['BGP Security', 'Peering', 'Route Filtering'],
                    'tags' => ['bgp', 'peering'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // CDN Origin Protection - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should origin servers be protected when using a CDN?',
                'options' => [
                    'Make them publicly accessible',
                    'Restrict access to CDN IP ranges only',
                    'Turn off security',
                    'Use weaker passwords',
                ],
                'correct_options' => ['Restrict access to CDN IP ranges only'],
                'justifications' => [
                    'Incorrect. Bypasses CDN protection.',
                    'Correct! Origin servers should only accept connections from known CDN edge servers.',
                    'Incorrect. Security still needed.',
                    'Incorrect. Reduces security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'CDNs',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['CDN Security', 'Origin Protection', 'Access Control'],
                    'tags' => ['cdn', 'origin-protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Infrastructure Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a secure network infrastructure for a global financial institution. Which combination provides **OPTIMAL** security?',
                'options' => [
                    'Single data center with good firewall',
                    'Multi-region VPCs with micro-segmentation, SDN, and edge DDoS protection',
                    'All traffic through one ISP',
                    'Public cloud only',
                ],
                'correct_options' => ['Multi-region VPCs with micro-segmentation, SDN, and edge DDoS protection'],
                'justifications' => [
                    'Incorrect. Single point of failure.',
                    'Correct! Combines geographic distribution, granular segmentation, programmable security, and edge protection.',
                    'Incorrect. ISP becomes critical failure point.',
                    'Incorrect. May not meet regulatory requirements.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Transport Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Infrastructure Design', 'Financial Services', 'Defense in Depth'],
                    'tags' => ['design', 'financial-security'],
                    'estimated_time' => 150,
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

        $this->command->info('✓ D4L2 Network Infrastructure Questions seeded successfully!');
    }
}
