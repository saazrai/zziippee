<?php

namespace Database\Seeders\Questions\D4_CommunicationNetworkSecurity;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D4L1_NetworkArchitectureDraftQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D4L1 Network Architecture Draft Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // SDN Architecture (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'In Software-Defined Networking (SDN), the separation of control and data planes provides which primary security benefit?',
                'options' => [
                    'Faster packet forwarding',
                    'Centralized security policy enforcement',
                    'Reduced hardware costs',
                    'Improved network speed',
                ],
                'correct_options' => ['Centralized security policy enforcement'],
                'justifications' => [
                    'Incorrect. Speed is a performance benefit, not security.',
                    'Correct! Centralized control enables consistent security policy application across the entire network.',
                    'Incorrect. Cost reduction is economic, not security.',
                    'Incorrect. Speed improvement is performance-related.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'SDN Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['SDN Security', 'Control Plane'],
                    'tags' => ['sdn', 'control-plane'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'An attacker compromises an SDN controller. The MOST significant risk is:',
                'options' => [
                    'Loss of one network switch',
                    'Complete network control and visibility',
                    'Slower network performance',
                    'Increased latency',
                ],
                'correct_options' => ['Complete network control and visibility'],
                'justifications' => [
                    'Incorrect. SDN controller compromise affects entire network.',
                    'Correct! A compromised SDN controller can manipulate all network flows and access all traffic.',
                    'Incorrect. Performance is secondary to security impact.',
                    'Incorrect. Latency is a minor concern compared to total compromise.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'SDN Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['SDN Controller Security', 'Attack Vectors'],
                    'tags' => ['sdn', 'controller-compromise'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'OpenFlow protocol in SDN environments should be secured using:',
                'options' => [
                    'MAC address filtering',
                    'TLS encryption between controller and switches',
                    'VLAN segmentation only',
                    'Port security',
                ],
                'correct_options' => ['TLS encryption between controller and switches'],
                'justifications' => [
                    'Incorrect. MAC filtering doesn\'t protect control communications.',
                    'Correct! TLS encryption protects the critical control channel from eavesdropping and manipulation.',
                    'Incorrect. VLANs don\'t secure the control protocol.',
                    'Incorrect. Port security doesn\'t protect protocol communications.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'SDN Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['OpenFlow Security', 'TLS Implementation'],
                    'tags' => ['openflow', 'tls', 'sdn-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The northbound API in SDN architecture connects:',
                'options' => [
                    'Switches to controllers',
                    'Controllers to applications',
                    'Switches to switches',
                    'Users to network',
                ],
                'correct_options' => ['Controllers to applications'],
                'justifications' => [
                    'Incorrect. This describes the southbound API.',
                    'Correct! Northbound APIs allow applications to request network services from the controller.',
                    'Incorrect. This is data plane communication.',
                    'Incorrect. Users don\'t directly interface with SDN APIs.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'SDN Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['SDN APIs', 'Northbound Interface'],
                    'tags' => ['sdn', 'northbound-api'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'SDN flow tables should be protected against:',
                'options' => [
                    'Legitimate traffic only',
                    'Flow table exhaustion attacks',
                    'Normal operations',
                    'Authorized changes',
                ],
                'correct_options' => ['Flow table exhaustion attacks'],
                'justifications' => [
                    'Incorrect. Protection is needed against malicious traffic.',
                    'Correct! Attackers can flood controllers with new flows to exhaust table space and cause DoS.',
                    'Incorrect. Normal operations should be allowed.',
                    'Incorrect. Authorized changes are necessary.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'SDN Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Flow Table Security', 'DoS Protection'],
                    'tags' => ['sdn', 'flow-table', 'dos'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Network slicing in SDN allows:',
                'options' => [
                    'Physical network division',
                    'Logical isolation of traffic for different tenants',
                    'Faster routing only',
                    'Hardware replacement',
                ],
                'correct_options' => ['Logical isolation of traffic for different tenants'],
                'justifications' => [
                    'Incorrect. Slicing is logical, not physical.',
                    'Correct! Network slicing creates isolated virtual networks on shared physical infrastructure.',
                    'Incorrect. Slicing is about isolation, not speed.',
                    'Incorrect. Slicing uses existing hardware.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'SDN Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Network Slicing', 'Multi-tenancy'],
                    'tags' => ['sdn', 'network-slicing'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'In-band vs out-of-band SDN control channels differ in:',
                'options' => [
                    'Speed only',
                    'Security isolation and failure resilience',
                    'Cost only',
                    'User experience',
                ],
                'correct_options' => ['Security isolation and failure resilience'],
                'justifications' => [
                    'Incorrect. Speed is not the primary difference.',
                    'Correct! Out-of-band provides better security isolation and survives data plane failures.',
                    'Incorrect. Cost is secondary to architectural differences.',
                    'Incorrect. Users don\'t directly experience control channels.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'SDN Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Control Channel Design', 'In-band vs Out-of-band'],
                    'tags' => ['sdn', 'control-channel'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'SDN controller clustering provides:',
                'options' => [
                    'Faster individual processing',
                    'High availability and load distribution',
                    'Reduced licensing costs',
                    'Simpler configuration',
                ],
                'correct_options' => ['High availability and load distribution'],
                'justifications' => [
                    'Incorrect. Clustering adds overhead to individual operations.',
                    'Correct! Multiple controllers prevent single points of failure and share processing load.',
                    'Incorrect. Clustering typically increases licensing costs.',
                    'Incorrect. Clustering adds configuration complexity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'SDN Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Controller Clustering', 'High Availability'],
                    'tags' => ['sdn', 'clustering', 'high-availability'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'East-west traffic in SDN data centers refers to:',
                'options' => [
                    'Internet-bound traffic',
                    'Server-to-server communication within the data center',
                    'User access traffic',
                    'Control plane traffic',
                ],
                'correct_options' => ['Server-to-server communication within the data center'],
                'justifications' => [
                    'Incorrect. Internet traffic is north-south.',
                    'Correct! East-west traffic is lateral movement between servers, often the majority in modern DCs.',
                    'Incorrect. User access is typically north-south.',
                    'Incorrect. Control traffic has its own classification.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'SDN Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Traffic Patterns', 'Data Center Design'],
                    'tags' => ['sdn', 'east-west-traffic'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'SDN-based microsegmentation improves security by:',
                'options' => [
                    'Increasing network speed',
                    'Creating granular security zones without physical changes',
                    'Reducing hardware requirements',
                    'Simplifying user access',
                ],
                'correct_options' => ['Creating granular security zones without physical changes'],
                'justifications' => [
                    'Incorrect. Microsegmentation may reduce speed due to inspection.',
                    'Correct! SDN enables dynamic, granular segmentation down to individual workloads without rewiring.',
                    'Incorrect. May require more capable hardware.',
                    'Incorrect. Microsegmentation typically complicates access.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'SDN Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Microsegmentation', 'Zero Trust'],
                    'tags' => ['sdn', 'microsegmentation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Network Design Patterns (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'The spine-leaf architecture in modern data centers provides:',
                'options' => [
                    'Hierarchical traffic flow',
                    'Predictable latency and no oversubscription',
                    'Cost savings only',
                    'Simplified cabling',
                ],
                'correct_options' => ['Predictable latency and no oversubscription'],
                'justifications' => [
                    'Incorrect. Spine-leaf is non-hierarchical.',
                    'Correct! Every leaf connects to every spine, providing consistent hop count and full bandwidth.',
                    'Incorrect. Spine-leaf often costs more than traditional designs.',
                    'Incorrect. Cabling is actually more complex.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Network Design Patterns',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Spine-Leaf Architecture', 'Data Center Design'],
                    'tags' => ['spine-leaf', 'architecture'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A three-tier network architecture typically consists of:',
                'options' => [
                    'Internet, DMZ, Internal',
                    'Core, Distribution, Access layers',
                    'Physical, Logical, Virtual',
                    'Bronze, Silver, Gold',
                ],
                'correct_options' => ['Core, Distribution, Access layers'],
                'justifications' => [
                    'Incorrect. These are security zones, not network tiers.',
                    'Correct! Traditional three-tier includes core (backbone), distribution (aggregation), and access (edge) layers.',
                    'Incorrect. These are implementation types, not tiers.',
                    'Incorrect. These might be service levels, not architecture.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Network Design Patterns',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Three-Tier Architecture', 'Network Layers'],
                    'tags' => ['three-tier', 'network-layers'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Collapsed core architecture is appropriate when:',
                'options' => [
                    'Maximum redundancy is required',
                    'Small to medium networks need cost-effective design',
                    'Geographic distribution is wide',
                    'Security is the only concern',
                ],
                'correct_options' => ['Small to medium networks need cost-effective design'],
                'justifications' => [
                    'Incorrect. Collapsed core reduces redundancy.',
                    'Correct! Combining core and distribution layers reduces cost and complexity for smaller networks.',
                    'Incorrect. Geographic distribution needs full hierarchy.',
                    'Incorrect. Security requires defense in depth.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Network Design Patterns',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Collapsed Core', 'Network Sizing'],
                    'tags' => ['collapsed-core', 'architecture'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Hub-and-spoke network topology creates which security concern?',
                'options' => [
                    'Too many connection points',
                    'Central hub as single point of failure',
                    'Excessive redundancy',
                    'Complex routing',
                ],
                'correct_options' => ['Central hub as single point of failure'],
                'justifications' => [
                    'Incorrect. Hub-and-spoke minimizes connections.',
                    'Correct! All traffic flows through the hub, making it a critical failure and bottleneck point.',
                    'Incorrect. Hub-and-spoke has minimal redundancy.',
                    'Incorrect. Routing is simplified in hub-and-spoke.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Network Design Patterns',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Network Topologies', 'Hub-and-Spoke'],
                    'tags' => ['hub-and-spoke', 'topology'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mesh network topology provides maximum resilience through:',
                'options' => [
                    'Single optimal paths',
                    'Multiple redundant paths between nodes',
                    'Centralized control',
                    'Simplified management',
                ],
                'correct_options' => ['Multiple redundant paths between nodes'],
                'justifications' => [
                    'Incorrect. Mesh provides multiple paths.',
                    'Correct! Full or partial mesh creates multiple paths, eliminating single points of failure.',
                    'Incorrect. Mesh is typically decentralized.',
                    'Incorrect. Mesh complexity makes management harder.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Network Design Patterns',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Mesh Topology', 'Redundancy'],
                    'tags' => ['mesh-network', 'redundancy'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Network function virtualization (NFV) differs from SDN by:',
                'options' => [
                    'Focusing on control plane separation',
                    'Virtualizing network services instead of control',
                    'Requiring special hardware',
                    'Operating at Layer 2 only',
                ],
                'correct_options' => ['Virtualizing network services instead of control'],
                'justifications' => [
                    'Incorrect. Control plane separation is SDN\'s focus.',
                    'Correct! NFV virtualizes network functions (firewall, load balancer) while SDN separates control/data.',
                    'Incorrect. NFV uses commodity hardware.',
                    'Incorrect. NFV operates at multiple layers.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Network Design Patterns',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['NFV', 'SDN Comparison'],
                    'tags' => ['nfv', 'virtualization'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Service chaining in network architecture refers to:',
                'options' => [
                    'Linking multiple ISPs',
                    'Directing traffic through a sequence of security services',
                    'Connecting chain stores',
                    'Backup link configuration',
                ],
                'correct_options' => ['Directing traffic through a sequence of security services'],
                'justifications' => [
                    'Incorrect. ISP connections are multihoming.',
                    'Correct! Service chaining routes traffic through ordered services (firewall → IPS → proxy).',
                    'Incorrect. Not related to retail networks.',
                    'Incorrect. This describes redundancy, not chaining.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Network Design Patterns',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Service Chaining', 'Traffic Flow'],
                    'tags' => ['service-chaining', 'traffic-flow'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'North-south traffic optimization in data centers focuses on:',
                'options' => [
                    'Server-to-server communication',
                    'Client-to-server and internet-bound traffic',
                    'Storage replication',
                    'Management traffic',
                ],
                'correct_options' => ['Client-to-server and internet-bound traffic'],
                'justifications' => [
                    'Incorrect. This is east-west traffic.',
                    'Correct! North-south traffic enters/exits the data center, requiring perimeter security and bandwidth management.',
                    'Incorrect. Storage replication is typically east-west.',
                    'Incorrect. Management traffic is separate.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Network Design Patterns',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Traffic Patterns', 'North-South Traffic'],
                    'tags' => ['north-south-traffic', 'data-center'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Micro-perimeters in zero trust architecture are implemented using:',
                'options' => [
                    'Physical firewalls only',
                    'Software-defined segmentation around individual workloads',
                    'Traditional VLANs',
                    'Air gaps',
                ],
                'correct_options' => ['Software-defined segmentation around individual workloads'],
                'justifications' => [
                    'Incorrect. Physical firewalls can\'t scale to workload level.',
                    'Correct! Micro-perimeters use software to create security boundaries around each application or workload.',
                    'Incorrect. VLANs are too coarse for micro-segmentation.',
                    'Incorrect. Air gaps prevent all communication.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Network Design Patterns',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Zero Trust', 'Micro-perimeters'],
                    'tags' => ['zero-trust', 'micro-perimeters'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'SASE (Secure Access Service Edge) architecture combines:',
                'options' => [
                    'Multiple ISP connections',
                    'Network and security services delivered from the cloud edge',
                    'Traditional firewall and VPN',
                    'Only WAN optimization',
                ],
                'correct_options' => ['Network and security services delivered from the cloud edge'],
                'justifications' => [
                    'Incorrect. SASE is more than connectivity.',
                    'Correct! SASE converges SD-WAN, CASB, FWaaS, and ZTNA as cloud services.',
                    'Incorrect. SASE replaces traditional approaches.',
                    'Incorrect. SASE includes comprehensive security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Network Design Patterns',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['SASE', 'Cloud Security'],
                    'tags' => ['sase', 'cloud-edge'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Secure Architecture Principles (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Defense in depth network architecture implements:',
                'options' => [
                    'Single strong perimeter',
                    'Multiple layers of complementary controls',
                    'Deepest firewall rules',
                    'Maximum network depth',
                ],
                'correct_options' => ['Multiple layers of complementary controls'],
                'justifications' => [
                    'Incorrect. Single perimeter is opposite of defense in depth.',
                    'Correct! Defense in depth uses multiple, overlapping security controls at different layers.',
                    'Incorrect. Not about rule depth.',
                    'Incorrect. Not about physical network depth.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Secure Architecture Principles',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Defense in Depth', 'Layered Security'],
                    'tags' => ['defense-in-depth', 'layered-security'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Network segmentation based on data classification ensures:',
                'options' => [
                    'Faster network speeds',
                    'Appropriate security controls for data sensitivity',
                    'Simplified management',
                    'Reduced hardware costs',
                ],
                'correct_options' => ['Appropriate security controls for data sensitivity'],
                'justifications' => [
                    'Incorrect. Segmentation may reduce speed.',
                    'Correct! Different data classifications require different security levels, enforced through segmentation.',
                    'Incorrect. Segmentation increases complexity.',
                    'Incorrect. May require more hardware.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Architecture Principles',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Data Classification', 'Network Segmentation'],
                    'tags' => ['segmentation', 'data-classification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The principle of least privilege in network architecture means:',
                'options' => [
                    'Minimum network speed',
                    'Users and systems have only necessary network access',
                    'Fewest network devices',
                    'Lowest cost design',
                ],
                'correct_options' => ['Users and systems have only necessary network access'],
                'justifications' => [
                    'Incorrect. Not about performance.',
                    'Correct! Network access should be restricted to only what\'s required for legitimate functions.',
                    'Incorrect. Not about device count.',
                    'Incorrect. Security, not cost, drives this principle.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Secure Architecture Principles',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Least Privilege', 'Access Control'],
                    'tags' => ['least-privilege', 'access-control'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Fail-safe network designs ensure that during failure:',
                'options' => [
                    'All traffic is allowed',
                    'Systems default to a secure state',
                    'Performance is maintained',
                    'Users notice no change',
                ],
                'correct_options' => ['Systems default to a secure state'],
                'justifications' => [
                    'Incorrect. Fail-safe should deny, not allow.',
                    'Correct! Fail-safe means failures result in denied access rather than inappropriate access.',
                    'Incorrect. Security over performance in failure.',
                    'Incorrect. Users will notice security-first failures.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Architecture Principles',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Fail-Safe Design', 'Secure Defaults'],
                    'tags' => ['fail-safe', 'secure-defaults'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Complete mediation in network security requires:',
                'options' => [
                    'Checking access once at login',
                    'Validating every access request',
                    'Mediating disputes',
                    'Central authentication only',
                ],
                'correct_options' => ['Validating every access request'],
                'justifications' => [
                    'Incorrect. One-time checks can be bypassed.',
                    'Correct! Every access attempt must be checked against security policy, not just initial access.',
                    'Incorrect. Not about dispute resolution.',
                    'Incorrect. Authentication alone isn\'t sufficient.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Secure Architecture Principles',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Complete Mediation', 'Access Validation'],
                    'tags' => ['complete-mediation', 'access-control'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Separation of duties in network administration prevents:',
                'options' => [
                    'Efficient operations',
                    'Single person having complete control',
                    'Team collaboration',
                    'Documentation requirements',
                ],
                'correct_options' => ['Single person having complete control'],
                'justifications' => [
                    'Incorrect. SoD may reduce efficiency for security.',
                    'Correct! Separation of duties prevents any individual from compromising security alone.',
                    'Incorrect. SoD requires collaboration.',
                    'Incorrect. Documentation supports but isn\'t prevented.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Secure Architecture Principles',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Separation of Duties', 'Administrative Security'],
                    'tags' => ['separation-of-duties', 'admin-security'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Network diversity for resilience includes:',
                'options' => [
                    'Using same vendor for consistency',
                    'Multiple paths, providers, and technologies',
                    'Standardizing on one protocol',
                    'Centralizing all services',
                ],
                'correct_options' => ['Multiple paths, providers, and technologies'],
                'justifications' => [
                    'Incorrect. Single vendor creates common vulnerabilities.',
                    'Correct! Diversity in routing, carriers, and technologies prevents single points of failure.',
                    'Incorrect. Protocol diversity improves resilience.',
                    'Incorrect. Centralization reduces resilience.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Architecture Principles',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Network Diversity', 'Resilience'],
                    'tags' => ['diversity', 'resilience'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Bastion hosts in network architecture serve as:',
                'options' => [
                    'Backup servers',
                    'Hardened gateways exposed to untrusted networks',
                    'Load balancers',
                    'Development servers',
                ],
                'correct_options' => ['Hardened gateways exposed to untrusted networks'],
                'justifications' => [
                    'Incorrect. Bastions are security, not backup devices.',
                    'Correct! Bastion hosts are specially hardened systems that safely handle external connections.',
                    'Incorrect. Load balancing is different from security gateway.',
                    'Incorrect. Development servers should never be exposed.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Secure Architecture Principles',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Bastion Hosts', 'DMZ Design'],
                    'tags' => ['bastion-host', 'dmz'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Screened subnet architecture (DMZ) provides:',
                'options' => [
                    'Direct internet access to internal systems',
                    'Isolated network segment between trusted and untrusted',
                    'Faster connectivity',
                    'Cost savings',
                ],
                'correct_options' => ['Isolated network segment between trusted and untrusted'],
                'justifications' => [
                    'Incorrect. DMZ prevents direct access.',
                    'Correct! DMZ creates a controlled buffer zone for semi-trusted services between internal and external networks.',
                    'Incorrect. DMZ adds latency through inspection.',
                    'Incorrect. DMZ requires additional infrastructure.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Secure Architecture Principles',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['DMZ', 'Screened Subnet'],
                    'tags' => ['dmz', 'screened-subnet'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Implicit deny in network security means:',
                'options' => [
                    'Denying known bad traffic',
                    'Block everything not explicitly allowed',
                    'Implicit trust of internal users',
                    'Denying access without logging',
                ],
                'correct_options' => ['Block everything not explicitly allowed'],
                'justifications' => [
                    'Incorrect. This is blacklisting, not implicit deny.',
                    'Correct! Implicit deny blocks all traffic except what is specifically permitted by rules.',
                    'Incorrect. Implicit deny doesn\'t trust anyone by default.',
                    'Incorrect. Logging is separate from deny policy.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Secure Architecture Principles',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Implicit Deny', 'Firewall Rules'],
                    'tags' => ['implicit-deny', 'firewall-policy'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Hybrid and Multi-cloud Networking (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'In hybrid cloud networking, the greatest security challenge is:',
                'options' => [
                    'Cloud provider costs',
                    'Consistent security policy enforcement across environments',
                    'Internet bandwidth',
                    'User training',
                ],
                'correct_options' => ['Consistent security policy enforcement across environments'],
                'justifications' => [
                    'Incorrect. Cost is financial, not security.',
                    'Correct! Different platforms have different controls, making consistent policy enforcement complex.',
                    'Incorrect. Bandwidth is performance, not security.',
                    'Incorrect. Training is important but not the greatest challenge.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Hybrid Cloud Networking',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Hybrid Cloud', 'Policy Consistency'],
                    'tags' => ['hybrid-cloud', 'policy-enforcement'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Multi-cloud network connectivity should prioritize:',
                'options' => [
                    'Direct internet connections',
                    'Private interconnects and encrypted tunnels',
                    'Single cloud provider',
                    'Public endpoints only',
                ],
                'correct_options' => ['Private interconnects and encrypted tunnels'],
                'justifications' => [
                    'Incorrect. Internet exposes traffic to threats.',
                    'Correct! Private connections and encryption protect data in transit between cloud providers.',
                    'Incorrect. Multi-cloud means multiple providers.',
                    'Incorrect. Public endpoints increase attack surface.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Multi-cloud Networking',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Multi-cloud Security', 'Private Interconnects'],
                    'tags' => ['multi-cloud', 'interconnects'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud-native security tools differ from traditional tools by:',
                'options' => [
                    'Lower cost only',
                    'API-driven and auto-scaling capabilities',
                    'Physical appliance requirements',
                    'Manual configuration only',
                ],
                'correct_options' => ['API-driven and auto-scaling capabilities'],
                'justifications' => [
                    'Incorrect. Cost varies; not the key differentiator.',
                    'Correct! Cloud-native tools use APIs for automation and scale dynamically with workloads.',
                    'Incorrect. Cloud-native tools are software-based.',
                    'Incorrect. Cloud-native emphasizes automation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Cloud-Native Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Cloud-Native Tools', 'API Integration'],
                    'tags' => ['cloud-native', 'automation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Transit gateway in cloud architecture provides:',
                'options' => [
                    'Internet access only',
                    'Centralized connectivity hub for VPCs and on-premises',
                    'Storage services',
                    'User authentication',
                ],
                'correct_options' => ['Centralized connectivity hub for VPCs and on-premises'],
                'justifications' => [
                    'Incorrect. Transit gateway handles all connectivity types.',
                    'Correct! Transit gateway acts as a central router connecting multiple VPCs and hybrid connections.',
                    'Incorrect. Storage is separate service.',
                    'Incorrect. Authentication is identity service.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Cloud Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Transit Gateway', 'VPC Connectivity'],
                    'tags' => ['transit-gateway', 'vpc'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Virtual private cloud (VPC) peering connections require:',
                'options' => [
                    'Internet gateway',
                    'Non-overlapping IP ranges',
                    'Same region only',
                    'Public IP addresses',
                ],
                'correct_options' => ['Non-overlapping IP ranges'],
                'justifications' => [
                    'Incorrect. Peering uses private connectivity.',
                    'Correct! VPC peering fails if IP ranges overlap, as routing becomes ambiguous.',
                    'Incorrect. Cross-region peering is supported.',
                    'Incorrect. Peering uses private IPs.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'VPC Networking',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['VPC Peering', 'IP Planning'],
                    'tags' => ['vpc-peering', 'ip-planning'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud access security broker (CASB) deployment in proxy mode:',
                'options' => [
                    'Requires endpoint agents',
                    'Intercepts traffic between users and cloud services',
                    'Only monitors API calls',
                    'Works offline',
                ],
                'correct_options' => ['Intercepts traffic between users and cloud services'],
                'justifications' => [
                    'Incorrect. Proxy mode doesn\'t need agents.',
                    'Correct! Proxy CASB sits inline to inspect and control cloud traffic in real-time.',
                    'Incorrect. Proxy mode handles all traffic, not just APIs.',
                    'Incorrect. Proxy requires active connection.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'CASB Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['CASB', 'Proxy Mode'],
                    'tags' => ['casb', 'proxy-architecture'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Direct cloud interconnects (ExpressRoute, Direct Connect) provide:',
                'options' => [
                    'Free bandwidth',
                    'Dedicated private network connections',
                    'Faster than light communication',
                    'Automatic failover',
                ],
                'correct_options' => ['Dedicated private network connections'],
                'justifications' => [
                    'Incorrect. Direct connects have significant costs.',
                    'Correct! These services provide dedicated, private network paths bypassing the public internet.',
                    'Incorrect. Still bound by physics.',
                    'Incorrect. Failover requires configuration.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Cloud Connectivity',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Direct Connect', 'Private Links'],
                    'tags' => ['direct-connect', 'private-connectivity'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Service mesh architecture in microservices provides:',
                'options' => [
                    'Database connections',
                    'Service-to-service communication security and observability',
                    'User interfaces',
                    'Data storage',
                ],
                'correct_options' => ['Service-to-service communication security and observability'],
                'justifications' => [
                    'Incorrect. Service mesh handles communication, not data.',
                    'Correct! Service mesh adds security, routing, and monitoring to microservice communications.',
                    'Incorrect. UI is separate from service mesh.',
                    'Incorrect. Storage is not service mesh function.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Microservices Networking',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Service Mesh', 'Microservices Security'],
                    'tags' => ['service-mesh', 'microservices'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Egress charges in cloud networking refer to:',
                'options' => [
                    'Incoming data costs',
                    'Data transfer out of the cloud provider',
                    'Storage fees',
                    'Compute costs',
                ],
                'correct_options' => ['Data transfer out of the cloud provider'],
                'justifications' => [
                    'Incorrect. Ingress (incoming) is typically free.',
                    'Correct! Cloud providers charge for data leaving their networks, called egress charges.',
                    'Incorrect. Storage has separate pricing.',
                    'Incorrect. Compute is billed differently.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Cloud Networking Costs',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Cloud Costs', 'Egress Pricing'],
                    'tags' => ['egress-charges', 'cloud-costs'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Multi-region cloud deployments require special attention to:',
                'options' => [
                    'Color schemes',
                    'Data residency and latency requirements',
                    'Single points of failure',
                    'Local weather',
                ],
                'correct_options' => ['Data residency and latency requirements'],
                'justifications' => [
                    'Incorrect. Aesthetics are irrelevant.',
                    'Correct! Different regions have different laws and network latency affects performance.',
                    'Incorrect. Multi-region reduces single points.',
                    'Incorrect. Cloud abstracts from weather concerns.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Multi-Region Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture Design',
                    'references' => ['Multi-Region', 'Data Residency'],
                    'tags' => ['multi-region', 'data-residency'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        foreach ($questions as $questionData) {
            Question::create($questionData);
        }

        $this->command->info('Successfully seeded '.count($questions).' D4L1 Network Architecture draft questions.');
    }
}
