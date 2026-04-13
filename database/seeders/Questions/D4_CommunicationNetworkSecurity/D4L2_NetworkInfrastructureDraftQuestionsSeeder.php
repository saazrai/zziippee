<?php

namespace Database\Seeders\Questions\D4_CommunicationNetworkSecurity;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D4L2_NetworkInfrastructureDraftQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D4L2 Network Infrastructure Draft Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Cloud Networking Infrastructure (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'In cloud networking, a Virtual Private Cloud (VPC) provides:',
                'options' => [
                    'Public internet access only',
                    'Logically isolated network within the cloud',
                    'Physical server isolation',
                    'Unlimited bandwidth',
                ],
                'correct_options' => ['Logically isolated network within the cloud'],
                'justifications' => [
                    'Incorrect. VPCs support both private and public connectivity.',
                    'Correct! VPC creates a logically isolated section where you can launch resources in a virtual network.',
                    'Incorrect. VPCs provide logical, not physical isolation.',
                    'Incorrect. Bandwidth is limited by service quotas.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Cloud Networking',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['VPC', 'Cloud Isolation'],
                    'tags' => ['vpc', 'cloud-networking'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Network Access Control Lists (NACLs) in cloud infrastructure operate at:',
                'options' => [
                    'Instance level with stateful rules',
                    'Subnet level with stateless rules',
                    'Application layer only',
                    'VPC level with stateful rules',
                ],
                'correct_options' => ['Subnet level with stateless rules'],
                'justifications' => [
                    'Incorrect. This describes security groups, not NACLs.',
                    'Correct! NACLs are stateless firewall rules applied at the subnet boundary.',
                    'Incorrect. NACLs operate at network layer (Layer 3/4).',
                    'Incorrect. NACLs apply to subnets and are stateless.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Cloud Networking',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['NACLs', 'Subnet Security'],
                    'tags' => ['nacl', 'subnet-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Availability zones in cloud infrastructure provide:',
                'options' => [
                    'Different pricing tiers',
                    'Physically separate locations within a region',
                    'Virtual separation only',
                    'Different service offerings',
                ],
                'correct_options' => ['Physically separate locations within a region'],
                'justifications' => [
                    'Incorrect. Pricing is typically regional, not by AZ.',
                    'Correct! AZs are distinct physical locations with independent power and networking.',
                    'Incorrect. AZs have physical separation for fault isolation.',
                    'Incorrect. Same services are available across AZs.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Cloud Infrastructure',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Availability Zones', 'Fault Tolerance'],
                    'tags' => ['availability-zones', 'resilience'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'PrivateLink/Private Endpoint services enable:',
                'options' => [
                    'Public internet access to services',
                    'Private connectivity to services without internet exposure',
                    'Faster internet speeds',
                    'Free data transfer',
                ],
                'correct_options' => ['Private connectivity to services without internet exposure'],
                'justifications' => [
                    'Incorrect. PrivateLink avoids public internet.',
                    'Correct! PrivateLink provides private connectivity to services through the provider\'s backbone.',
                    'Incorrect. Speed improvement is a side benefit, not primary purpose.',
                    'Incorrect. PrivateLink services have associated costs.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Private Connectivity',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['PrivateLink', 'Private Endpoints'],
                    'tags' => ['privatelink', 'private-connectivity'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud load balancers with cross-zone load balancing enabled:',
                'options' => [
                    'Only route to instances in one zone',
                    'Distribute traffic evenly across all zones',
                    'Increase costs significantly',
                    'Require manual configuration',
                ],
                'correct_options' => ['Distribute traffic evenly across all zones'],
                'justifications' => [
                    'Incorrect. Cross-zone specifically enables multi-zone distribution.',
                    'Correct! Cross-zone load balancing distributes traffic evenly across all healthy instances in all enabled AZs.',
                    'Incorrect. Cost impact is minimal compared to benefits.',
                    'Incorrect. Usually a simple enable/disable setting.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Load Balancing',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Load Balancing', 'Cross-Zone'],
                    'tags' => ['load-balancer', 'cross-zone'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Network flow logs in cloud environments capture:',
                'options' => [
                    'Application data content',
                    'IP traffic metadata for network interfaces',
                    'User passwords',
                    'Database queries',
                ],
                'correct_options' => ['IP traffic metadata for network interfaces'],
                'justifications' => [
                    'Incorrect. Flow logs capture metadata, not payload.',
                    'Correct! Flow logs record source/destination IPs, ports, protocol, packets, and bytes.',
                    'Incorrect. Flow logs don\'t capture application data.',
                    'Incorrect. Database queries are application-level.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Network Monitoring',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Flow Logs', 'Network Monitoring'],
                    'tags' => ['flow-logs', 'monitoring'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Global Accelerator services in cloud platforms provide:',
                'options' => [
                    'Local caching only',
                    'Anycast IP addresses for global traffic routing',
                    'Database acceleration',
                    'Storage optimization',
                ],
                'correct_options' => ['Anycast IP addresses for global traffic routing'],
                'justifications' => [
                    'Incorrect. Global Accelerator is about routing, not caching.',
                    'Correct! Global Accelerator uses anycast IPs to route users to optimal endpoints via the provider\'s global network.',
                    'Incorrect. It accelerates network traffic, not databases.',
                    'Incorrect. Storage is unrelated to Global Accelerator.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Global Infrastructure',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Global Accelerator', 'Anycast'],
                    'tags' => ['global-accelerator', 'anycast'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud NAT gateways primary security function is:',
                'options' => [
                    'Encrypting traffic',
                    'Allowing outbound internet access while blocking inbound',
                    'Load balancing',
                    'Content filtering',
                ],
                'correct_options' => ['Allowing outbound internet access while blocking inbound'],
                'justifications' => [
                    'Incorrect. NAT doesn\'t encrypt, only translates addresses.',
                    'Correct! NAT gateways enable instances to reach the internet while preventing internet-initiated connections.',
                    'Incorrect. NAT provides connectivity, not load balancing.',
                    'Incorrect. NAT doesn\'t inspect content.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'NAT Services',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['NAT Gateway', 'Outbound Security'],
                    'tags' => ['nat-gateway', 'outbound-access'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Service endpoints in cloud networking optimize traffic by:',
                'options' => [
                    'Routing through the internet',
                    'Using the cloud provider\'s backbone network',
                    'Compressing data',
                    'Caching responses',
                ],
                'correct_options' => ['Using the cloud provider\'s backbone network'],
                'justifications' => [
                    'Incorrect. Service endpoints avoid internet routing.',
                    'Correct! Service endpoints route traffic through the provider\'s private backbone for better performance and security.',
                    'Incorrect. Endpoints affect routing, not compression.',
                    'Incorrect. Caching is a separate service.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Service Endpoints',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Service Endpoints', 'Private Routing'],
                    'tags' => ['service-endpoints', 'backbone-routing'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Placement groups in cloud computing ensure:',
                'options' => [
                    'Geographic distribution',
                    'Specific instance placement strategies for performance or resilience',
                    'Cost optimization only',
                    'Automatic scaling',
                ],
                'correct_options' => ['Specific instance placement strategies for performance or resilience'],
                'justifications' => [
                    'Incorrect. Placement groups work within a single AZ or region.',
                    'Correct! Placement groups control instance placement - clustered for low latency or spread for fault tolerance.',
                    'Incorrect. Placement affects performance/resilience, not cost.',
                    'Incorrect. Scaling is handled by other services.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Instance Placement',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Placement Groups', 'Instance Strategy'],
                    'tags' => ['placement-groups', 'performance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Hybrid Network Infrastructure (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'AWS Direct Connect or Azure ExpressRoute bypass the public internet to provide:',
                'options' => [
                    'Free connectivity',
                    'Dedicated network connection with predictable bandwidth',
                    'Wireless connections',
                    'Automatic failover',
                ],
                'correct_options' => ['Dedicated network connection with predictable bandwidth'],
                'justifications' => [
                    'Incorrect. These are premium paid services.',
                    'Correct! Direct connections provide dedicated, private network connectivity with consistent performance.',
                    'Incorrect. These are wired connections.',
                    'Incorrect. Failover requires additional configuration.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Hybrid Connectivity',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Direct Connect', 'ExpressRoute'],
                    'tags' => ['direct-connect', 'hybrid-network'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Virtual WAN services in cloud platforms provide:',
                'options' => [
                    'Physical WAN replacement',
                    'Unified hub for connecting branches, users, and clouds',
                    'Internet replacement',
                    'LAN services only',
                ],
                'correct_options' => ['Unified hub for connecting branches, users, and clouds'],
                'justifications' => [
                    'Incorrect. Virtual WAN complements physical infrastructure.',
                    'Correct! Virtual WAN creates a unified connectivity hub for hybrid and multi-site networks.',
                    'Incorrect. Uses internet as transport but doesn\'t replace it.',
                    'Incorrect. Virtual WAN is for wide area, not local networking.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Virtual WAN',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Virtual WAN', 'Hybrid Architecture'],
                    'tags' => ['virtual-wan', 'hybrid-connectivity'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'BGP (Border Gateway Protocol) in hybrid cloud is used for:',
                'options' => [
                    'Email routing',
                    'Dynamic route advertisement between on-premises and cloud',
                    'DNS resolution',
                    'User authentication',
                ],
                'correct_options' => ['Dynamic route advertisement between on-premises and cloud'],
                'justifications' => [
                    'Incorrect. BGP routes network traffic, not email.',
                    'Correct! BGP enables dynamic routing between customer networks and cloud providers.',
                    'Incorrect. DNS uses different protocols.',
                    'Incorrect. BGP is for routing, not authentication.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Routing Protocols',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['BGP', 'Dynamic Routing'],
                    'tags' => ['bgp', 'routing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'SD-WAN technology improves hybrid connectivity by:',
                'options' => [
                    'Replacing all physical connections',
                    'Intelligently routing traffic across multiple links',
                    'Providing free bandwidth',
                    'Eliminating security needs',
                ],
                'correct_options' => ['Intelligently routing traffic across multiple links'],
                'justifications' => [
                    'Incorrect. SD-WAN overlays on physical connections.',
                    'Correct! SD-WAN dynamically selects best paths based on application needs and link quality.',
                    'Incorrect. SD-WAN is software; bandwidth has costs.',
                    'Incorrect. SD-WAN includes security but doesn\'t eliminate needs.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'SD-WAN',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['SD-WAN', 'Intelligent Routing'],
                    'tags' => ['sd-wan', 'hybrid-network'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Hybrid cloud DNS resolution challenges are best addressed with:',
                'options' => [
                    'Public DNS only',
                    'Split-horizon DNS and conditional forwarding',
                    'Hosts files',
                    'Single DNS server',
                ],
                'correct_options' => ['Split-horizon DNS and conditional forwarding'],
                'justifications' => [
                    'Incorrect. Public DNS can\'t resolve private resources.',
                    'Correct! Split-horizon DNS provides different answers based on query source, with forwarding between zones.',
                    'Incorrect. Hosts files don\'t scale.',
                    'Incorrect. Single server can\'t handle hybrid complexity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Hybrid DNS',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Split-Horizon DNS', 'Conditional Forwarding'],
                    'tags' => ['dns', 'hybrid-resolution'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Network Virtual Appliances (NVAs) in cloud environments:',
                'options' => [
                    'Replace all cloud-native services',
                    'Provide specialized network functions as VMs',
                    'Only work on-premises',
                    'Eliminate security risks',
                ],
                'correct_options' => ['Provide specialized network functions as VMs'],
                'justifications' => [
                    'Incorrect. NVAs complement cloud-native services.',
                    'Correct! NVAs run network functions (firewall, WAN optimization) as virtual machines in the cloud.',
                    'Incorrect. NVAs are specifically for cloud deployment.',
                    'Incorrect. NVAs manage but don\'t eliminate risks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Network Appliances',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['NVAs', 'Virtual Appliances'],
                    'tags' => ['nva', 'virtual-appliances'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Colocation facilities in hybrid infrastructure provide:',
                'options' => [
                    'Free cloud services',
                    'Neutral meeting point for multiple cloud and network providers',
                    'Residential internet',
                    'Wireless only connections',
                ],
                'correct_options' => ['Neutral meeting point for multiple cloud and network providers'],
                'justifications' => [
                    'Incorrect. Colocation provides space and connectivity, not services.',
                    'Correct! Colocation facilities offer neutral ground where multiple providers interconnect.',
                    'Incorrect. Colocation serves enterprise, not residential needs.',
                    'Incorrect. Primarily high-speed wired connections.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Colocation',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Colocation', 'Interconnection'],
                    'tags' => ['colocation', 'interconnect'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'MPLS circuits in hybrid networks provide:',
                'options' => [
                    'Internet connectivity only',
                    'Private, SLA-backed connectivity between sites',
                    'Free bandwidth',
                    'Wireless backup',
                ],
                'correct_options' => ['Private, SLA-backed connectivity between sites'],
                'justifications' => [
                    'Incorrect. MPLS is private, not internet connectivity.',
                    'Correct! MPLS provides private connections with guaranteed performance SLAs.',
                    'Incorrect. MPLS is a premium service with costs.',
                    'Incorrect. MPLS is wired; wireless would be separate.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'MPLS Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['MPLS', 'Private Circuits'],
                    'tags' => ['mpls', 'private-network'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Hybrid connectivity redundancy best practice includes:',
                'options' => [
                    'Single high-bandwidth connection',
                    'Multiple diverse paths using different providers and technologies',
                    'Identical backup circuits',
                    'Relying on cloud provider redundancy',
                ],
                'correct_options' => ['Multiple diverse paths using different providers and technologies'],
                'justifications' => [
                    'Incorrect. Single connection is a single point of failure.',
                    'Correct! True redundancy requires diversity in providers, paths, and technologies.',
                    'Incorrect. Identical circuits may share failure modes.',
                    'Incorrect. Customer must ensure end-to-end redundancy.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Redundancy Planning',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Network Redundancy', 'Diversity'],
                    'tags' => ['redundancy', 'resilience'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Edge computing in hybrid infrastructure places compute resources:',
                'options' => [
                    'Only in central data centers',
                    'Close to data sources and users',
                    'In the cloud only',
                    'On employee laptops',
                ],
                'correct_options' => ['Close to data sources and users'],
                'justifications' => [
                    'Incorrect. Edge is opposite of centralized.',
                    'Correct! Edge computing processes data near its source to reduce latency and bandwidth.',
                    'Incorrect. Edge extends beyond cloud to local sites.',
                    'Incorrect. Edge uses dedicated infrastructure.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Edge Computing',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Edge Computing', 'Distributed Architecture'],
                    'tags' => ['edge-computing', 'distributed'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IoT and OT Infrastructure (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'IoT network segmentation is critical because:',
                'options' => [
                    'IoT devices are expensive',
                    'Many IoT devices have weak security and can\'t be easily patched',
                    'IoT traffic is high bandwidth',
                    'Regulations require it',
                ],
                'correct_options' => ['Many IoT devices have weak security and can\'t be easily patched'],
                'justifications' => [
                    'Incorrect. Cost isn\'t the security driver.',
                    'Correct! IoT devices often have hardcoded credentials and no update mechanisms, requiring isolation.',
                    'Incorrect. Most IoT traffic is low bandwidth.',
                    'Incorrect. Segmentation is best practice, not always regulated.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'IoT Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['IoT Segmentation', 'Device Security'],
                    'tags' => ['iot', 'segmentation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'MQTT protocol in IoT environments operates on:',
                'options' => [
                    'HTTP/HTTPS',
                    'Publish/subscribe messaging model',
                    'Direct database connections',
                    'Email protocols',
                ],
                'correct_options' => ['Publish/subscribe messaging model'],
                'justifications' => [
                    'Incorrect. MQTT is a distinct protocol from HTTP.',
                    'Correct! MQTT uses pub/sub model ideal for IoT\'s many-to-many communication patterns.',
                    'Incorrect. MQTT is a messaging protocol.',
                    'Incorrect. MQTT is purpose-built for IoT.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'IoT Protocols',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['MQTT', 'IoT Communication'],
                    'tags' => ['mqtt', 'iot-protocols'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'OT (Operational Technology) networks differ from IT networks in prioritizing:',
                'options' => [
                    'Data confidentiality above all',
                    'Availability and safety over confidentiality',
                    'User authentication',
                    'Cloud connectivity',
                ],
                'correct_options' => ['Availability and safety over confidentiality'],
                'justifications' => [
                    'Incorrect. OT prioritizes availability over confidentiality.',
                    'Correct! OT systems must maintain continuous operation and safety, with confidentiality secondary.',
                    'Incorrect. Many OT systems have minimal authentication.',
                    'Incorrect. Many OT systems are air-gapped.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'OT Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['OT Security', 'IT/OT Convergence'],
                    'tags' => ['ot-security', 'availability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The Purdue Model for ICS/SCADA networks defines:',
                'options' => [
                    'Cloud architecture',
                    'Hierarchical zones from enterprise to physical processes',
                    'Wireless standards',
                    'Encryption requirements',
                ],
                'correct_options' => ['Hierarchical zones from enterprise to physical processes'],
                'justifications' => [
                    'Incorrect. Purdue Model predates cloud.',
                    'Correct! The Purdue Model defines layers from business systems down to physical control devices.',
                    'Incorrect. Model is about zones, not wireless.',
                    'Incorrect. Model defines zones, not encryption.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'ICS/SCADA',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Purdue Model', 'ICS Architecture'],
                    'tags' => ['purdue-model', 'ics-scada'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data diodes in OT environments provide:',
                'options' => [
                    'Two-way communication',
                    'Hardware-enforced one-way data flow',
                    'Encryption services',
                    'User authentication',
                ],
                'correct_options' => ['Hardware-enforced one-way data flow'],
                'justifications' => [
                    'Incorrect. Data diodes physically prevent reverse flow.',
                    'Correct! Data diodes use hardware (often optical) to ensure data flows in only one direction.',
                    'Incorrect. Diodes control direction, not encryption.',
                    'Incorrect. Diodes don\'t authenticate, just control flow.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'OT Security Controls',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Data Diodes', 'Unidirectional Gateways'],
                    'tags' => ['data-diode', 'ot-security'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'IoT gateway devices serve to:',
                'options' => [
                    'Replace IoT devices',
                    'Aggregate, translate, and secure IoT device communications',
                    'Provide internet to devices',
                    'Store IoT data permanently',
                ],
                'correct_options' => ['Aggregate, translate, and secure IoT device communications'],
                'justifications' => [
                    'Incorrect. Gateways complement, not replace devices.',
                    'Correct! IoT gateways collect data from multiple devices, translate protocols, and add security.',
                    'Incorrect. Gateways broker communication, not just provide connectivity.',
                    'Incorrect. Gateways typically forward data, not store it.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'IoT Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['IoT Gateways', 'Edge Architecture'],
                    'tags' => ['iot-gateway', 'edge-device'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'LoRaWAN technology for IoT provides:',
                'options' => [
                    'High bandwidth connectivity',
                    'Long-range, low-power communication',
                    'Video streaming capability',
                    'Direct internet access',
                ],
                'correct_options' => ['Long-range, low-power communication'],
                'justifications' => [
                    'Incorrect. LoRaWAN is low bandwidth.',
                    'Correct! LoRaWAN enables kilometers-range communication with years-long battery life.',
                    'Incorrect. Bandwidth too low for video.',
                    'Incorrect. Requires gateways for internet access.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'IoT Connectivity',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['LoRaWAN', 'LPWAN'],
                    'tags' => ['lorawan', 'lpwan'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Industrial DMZ (iDMZ) in OT environments:',
                'options' => [
                    'Connects OT directly to internet',
                    'Provides controlled data exchange between IT and OT',
                    'Eliminates security risks',
                    'Speeds up production',
                ],
                'correct_options' => ['Provides controlled data exchange between IT and OT'],
                'justifications' => [
                    'Incorrect. iDMZ prevents direct internet exposure.',
                    'Correct! iDMZ creates a secure boundary for necessary IT/OT data exchange.',
                    'Incorrect. iDMZ manages but doesn\'t eliminate risks.',
                    'Incorrect. Security, not speed, is the goal.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'IT/OT Integration',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Industrial DMZ', 'IT/OT Security'],
                    'tags' => ['idmz', 'it-ot-convergence'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Time-sensitive networking (TSN) in industrial networks ensures:',
                'options' => [
                    'Faster internet speeds',
                    'Deterministic, real-time communication',
                    'Better encryption',
                    'Cloud connectivity',
                ],
                'correct_options' => ['Deterministic, real-time communication'],
                'justifications' => [
                    'Incorrect. TSN is about timing, not speed.',
                    'Correct! TSN guarantees message delivery within specific time bounds for industrial control.',
                    'Incorrect. TSN focuses on timing, not security.',
                    'Incorrect. TSN is for local real-time needs.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Industrial Networking',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['TSN', 'Real-time Networks'],
                    'tags' => ['tsn', 'real-time'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'NB-IoT (Narrowband IoT) cellular technology is optimized for:',
                'options' => [
                    'High-speed data transfer',
                    'Low-power, infrequent small data transmissions',
                    'Voice calls',
                    'Video surveillance',
                ],
                'correct_options' => ['Low-power, infrequent small data transmissions'],
                'justifications' => [
                    'Incorrect. NB-IoT is narrowband, low speed.',
                    'Correct! NB-IoT is designed for battery-powered sensors sending small amounts of data.',
                    'Incorrect. NB-IoT doesn\'t support voice.',
                    'Incorrect. Bandwidth too limited for video.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Cellular IoT',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['NB-IoT', 'Cellular IoT'],
                    'tags' => ['nb-iot', 'cellular-iot'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Container and Microservices Networking (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Container network namespaces provide:',
                'options' => [
                    'Physical network isolation',
                    'Logical network isolation at the kernel level',
                    'Faster networking',
                    'Automatic security',
                ],
                'correct_options' => ['Logical network isolation at the kernel level'],
                'justifications' => [
                    'Incorrect. Namespaces are logical, not physical.',
                    'Correct! Network namespaces create isolated network stacks for containers at the Linux kernel level.',
                    'Incorrect. Isolation may add slight overhead.',
                    'Incorrect. Namespaces enable but don\'t automatically configure security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Container Networking',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Network Namespaces', 'Container Isolation'],
                    'tags' => ['containers', 'namespaces'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Kubernetes network policies enforce:',
                'options' => [
                    'Container resource limits',
                    'Layer 3/4 segmentation between pods',
                    'Application-level security',
                    'Data encryption',
                ],
                'correct_options' => ['Layer 3/4 segmentation between pods'],
                'justifications' => [
                    'Incorrect. Resource limits are separate from network policies.',
                    'Correct! Network policies control traffic flow between pods using L3/L4 rules.',
                    'Incorrect. Policies work at network, not application layer.',
                    'Incorrect. Policies control access, not encryption.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Kubernetes Networking',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Network Policies', 'Pod Security'],
                    'tags' => ['kubernetes', 'network-policies'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Service mesh sidecar proxies intercept:',
                'options' => [
                    'Only incoming traffic',
                    'All container network traffic transparently',
                    'Database queries only',
                    'File system calls',
                ],
                'correct_options' => ['All container network traffic transparently'],
                'justifications' => [
                    'Incorrect. Sidecars handle both directions.',
                    'Correct! Sidecar proxies transparently intercept all inbound and outbound network traffic.',
                    'Incorrect. They handle all network traffic, not just database.',
                    'Incorrect. Sidecars work at network level.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Service Mesh',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Service Mesh', 'Sidecar Pattern'],
                    'tags' => ['service-mesh', 'sidecar-proxy'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'CNI (Container Network Interface) in Kubernetes:',
                'options' => [
                    'Manages container storage',
                    'Standardizes how containers join networks',
                    'Provides user authentication',
                    'Schedules containers',
                ],
                'correct_options' => ['Standardizes how containers join networks'],
                'justifications' => [
                    'Incorrect. CSI handles storage, not CNI.',
                    'Correct! CNI provides a standard interface for configuring container network connectivity.',
                    'Incorrect. Authentication is handled by other components.',
                    'Incorrect. Scheduling is the scheduler\'s job.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Container Standards',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['CNI', 'Container Networking'],
                    'tags' => ['cni', 'container-standards'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Overlay networks in container environments:',
                'options' => [
                    'Replace physical networks',
                    'Create virtual networks spanning multiple hosts',
                    'Only work locally',
                    'Require special hardware',
                ],
                'correct_options' => ['Create virtual networks spanning multiple hosts'],
                'justifications' => [
                    'Incorrect. Overlays run on top of physical networks.',
                    'Correct! Overlay networks enable containers on different hosts to communicate as if on the same network.',
                    'Incorrect. Overlays specifically enable multi-host networking.',
                    'Incorrect. Overlays use standard networking hardware.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Overlay Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Overlay Networks', 'VXLAN'],
                    'tags' => ['overlay-network', 'vxlan'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mutual TLS (mTLS) in microservices provides:',
                'options' => [
                    'One-way server authentication',
                    'Bidirectional authentication and encryption',
                    'Load balancing',
                    'Service discovery',
                ],
                'correct_options' => ['Bidirectional authentication and encryption'],
                'justifications' => [
                    'Incorrect. mTLS authenticates both parties.',
                    'Correct! mTLS ensures both client and server authenticate each other and encrypt communications.',
                    'Incorrect. mTLS is security, not load balancing.',
                    'Incorrect. Service discovery is separate from mTLS.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Microservices Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['mTLS', 'Service Authentication'],
                    'tags' => ['mtls', 'microservices-security'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Ingress controllers in Kubernetes handle:',
                'options' => [
                    'Pod scheduling',
                    'External traffic routing to services',
                    'Container image building',
                    'Database connections',
                ],
                'correct_options' => ['External traffic routing to services'],
                'justifications' => [
                    'Incorrect. Scheduling is handled by the scheduler.',
                    'Correct! Ingress controllers manage external access to services, typically HTTP/HTTPS.',
                    'Incorrect. Image building is a CI/CD function.',
                    'Incorrect. Database connections are application-level.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Kubernetes Ingress',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Ingress Controllers', 'External Access'],
                    'tags' => ['ingress', 'kubernetes'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Calico and Cilium are examples of:',
                'options' => [
                    'Container registries',
                    'Container network plugins with security features',
                    'Orchestration platforms',
                    'Monitoring tools',
                ],
                'correct_options' => ['Container network plugins with security features'],
                'justifications' => [
                    'Incorrect. These are networking, not storage solutions.',
                    'Correct! Both are CNI plugins that provide networking and network policy enforcement.',
                    'Incorrect. They plug into orchestrators, not replace them.',
                    'Incorrect. Primary function is networking, not monitoring.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Container Network Plugins',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Calico', 'Cilium', 'CNI Plugins'],
                    'tags' => ['calico', 'cilium', 'cni'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'East-west traffic security in microservices is best handled by:',
                'options' => [
                    'Perimeter firewalls only',
                    'Service mesh with mTLS and policies',
                    'Network switches',
                    'Load balancers',
                ],
                'correct_options' => ['Service mesh with mTLS and policies'],
                'justifications' => [
                    'Incorrect. Perimeter security doesn\'t protect internal traffic.',
                    'Correct! Service mesh provides identity-based security for service-to-service communication.',
                    'Incorrect. Switches operate at lower layers.',
                    'Incorrect. Load balancers distribute, not secure traffic.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Microservices Traffic',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['East-West Traffic', 'Service Mesh Security'],
                    'tags' => ['east-west', 'service-mesh'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Container escape attacks can be mitigated by:',
                'options' => [
                    'Using latest container images only',
                    'Runtime security and proper isolation configurations',
                    'Faster processors',
                    'More memory',
                ],
                'correct_options' => ['Runtime security and proper isolation configurations'],
                'justifications' => [
                    'Incorrect. Image currency doesn\'t prevent runtime attacks.',
                    'Correct! Runtime protection, SELinux/AppArmor, and proper configurations prevent container escapes.',
                    'Incorrect. Processing power doesn\'t affect security.',
                    'Incorrect. Memory amount doesn\'t prevent escapes.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Container Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Infrastructure',
                    'references' => ['Container Escape', 'Runtime Security'],
                    'tags' => ['container-escape', 'runtime-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        foreach ($questions as $questionData) {
            Question::create($questionData);
        }

        $this->command->info('Successfully seeded '.count($questions).' D4L2 Network Infrastructure draft questions.');
    }
}
