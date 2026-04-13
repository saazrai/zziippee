<?php

namespace Database\Seeders\Questions\D4_CommunicationNetworkSecurity;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D4L3_NetworkTechnologiesDraftQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D4L3 Network Technologies Draft Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Emerging Wireless Standards (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Wi-Fi 6 (802.11ax) improves security through:',
                'options' => [
                    'WEP encryption',
                    'WPA3 and Enhanced Open (OWE)',
                    'No encryption',
                    'WPS only',
                ],
                'correct_options' => ['WPA3 and Enhanced Open (OWE)'],
                'justifications' => [
                    'Incorrect. WEP is obsolete and insecure.',
                    'Correct! Wi-Fi 6 mandates WPA3 support and introduces OWE for open networks.',
                    'Incorrect. Wi-Fi 6 enhances, not removes encryption.',
                    'Incorrect. WPS is discouraged due to vulnerabilities.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Wireless Standards',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Wi-Fi 6', 'WPA3', 'OWE'],
                    'tags' => ['wifi-6', 'wpa3', 'wireless-security'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Wi-Fi 6E extends Wi-Fi 6 by adding:',
                'options' => [
                    'Faster processors',
                    '6 GHz frequency band',
                    'Longer range only',
                    'Lower power consumption only',
                ],
                'correct_options' => ['6 GHz frequency band'],
                'justifications' => [
                    'Incorrect. Processors are device-specific.',
                    'Correct! Wi-Fi 6E adds the 6 GHz band, providing more channels and less interference.',
                    'Incorrect. 6 GHz has shorter range than 2.4 GHz.',
                    'Incorrect. Power efficiency is Wi-Fi 6 feature, not 6E specific.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Wireless Standards',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Wi-Fi 6E', '6 GHz Band'],
                    'tags' => ['wifi-6e', '6ghz', 'wireless'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'WPA3-Enterprise provides which enhancement over WPA2-Enterprise?',
                'options' => [
                    'Weaker encryption for speed',
                    '192-bit security suite and protection against dictionary attacks',
                    'No server certificate required',
                    'Simplified configuration only',
                ],
                'correct_options' => ['192-bit security suite and protection against dictionary attacks'],
                'justifications' => [
                    'Incorrect. WPA3 strengthens, not weakens encryption.',
                    'Correct! WPA3-Enterprise offers 192-bit encryption and eliminates offline dictionary attacks.',
                    'Incorrect. Server certificates are still required.',
                    'Incorrect. Configuration complexity is similar.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Wireless Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['WPA3-Enterprise', '192-bit Security'],
                    'tags' => ['wpa3-enterprise', 'wireless-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'OFDMA (Orthogonal Frequency Division Multiple Access) in Wi-Fi 6 enables:',
                'options' => [
                    'Single device faster speeds',
                    'Multiple devices to share channels simultaneously',
                    'Longer range',
                    'Better encryption',
                ],
                'correct_options' => ['Multiple devices to share channels simultaneously'],
                'justifications' => [
                    'Incorrect. OFDMA improves multi-device efficiency.',
                    'Correct! OFDMA allows subdividing channels so multiple devices can transmit simultaneously.',
                    'Incorrect. OFDMA affects efficiency, not range.',
                    'Incorrect. OFDMA is about channel access, not encryption.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Wireless Technologies',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['OFDMA', 'Wi-Fi 6 Efficiency'],
                    'tags' => ['ofdma', 'wifi-6', 'channel-sharing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Target Wake Time (TWT) in Wi-Fi 6 primarily benefits:',
                'options' => [
                    'Gaming devices',
                    'IoT devices with battery constraints',
                    'Servers',
                    'Wired connections',
                ],
                'correct_options' => ['IoT devices with battery constraints'],
                'justifications' => [
                    'Incorrect. Gaming needs constant connectivity.',
                    'Correct! TWT allows devices to schedule wake times, dramatically improving battery life.',
                    'Incorrect. Servers typically have constant power.',
                    'Incorrect. TWT is a wireless feature.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Wireless Power Management',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Target Wake Time', 'Power Efficiency'],
                    'tags' => ['twt', 'wifi-6', 'power-management'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Simultaneous Authentication of Equals (SAE) in WPA3 replaces:',
                'options' => [
                    'RADIUS authentication',
                    'Pre-shared key (PSK) authentication',
                    'Certificate-based authentication',
                    'No authentication',
                ],
                'correct_options' => ['Pre-shared key (PSK) authentication'],
                'justifications' => [
                    'Incorrect. RADIUS is still used in Enterprise.',
                    'Correct! SAE replaces PSK, providing protection against offline dictionary attacks.',
                    'Incorrect. Certificates are still used in Enterprise.',
                    'Incorrect. SAE is an authentication method.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Wireless Authentication',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['SAE', 'WPA3-Personal'],
                    'tags' => ['sae', 'wpa3', 'authentication'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'BSS Coloring in Wi-Fi 6 helps with:',
                'options' => [
                    'Visual identification of networks',
                    'Reducing interference from neighboring networks',
                    'Improving encryption',
                    'Network naming',
                ],
                'correct_options' => ['Reducing interference from neighboring networks'],
                'justifications' => [
                    'Incorrect. Coloring is not visual.',
                    'Correct! BSS Coloring marks frames to identify and ignore interference from other networks.',
                    'Incorrect. Coloring addresses interference, not security.',
                    'Incorrect. SSIDs handle network naming.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Wireless Efficiency',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['BSS Coloring', 'Interference Mitigation'],
                    'tags' => ['bss-coloring', 'wifi-6', 'interference'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'MU-MIMO in modern wireless standards allows:',
                'options' => [
                    'Single user faster speeds',
                    'Multiple users to receive data simultaneously',
                    'Better encryption',
                    'Longer range',
                ],
                'correct_options' => ['Multiple users to receive data simultaneously'],
                'justifications' => [
                    'Incorrect. MU is Multi-User, not single.',
                    'Correct! MU-MIMO enables access points to communicate with multiple devices concurrently.',
                    'Incorrect. MIMO affects transmission, not encryption.',
                    'Incorrect. MIMO improves capacity, not necessarily range.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'MIMO Technology',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['MU-MIMO', 'Multi-User Technology'],
                    'tags' => ['mu-mimo', 'wireless-capacity'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => '802.11ac Wave 2 introduced which security-relevant feature?',
                'options' => [
                    'WPA3 support',
                    'MU-MIMO for better network efficiency',
                    'New encryption algorithm',
                    'Biometric authentication',
                ],
                'correct_options' => ['MU-MIMO for better network efficiency'],
                'justifications' => [
                    'Incorrect. WPA3 came with Wi-Fi 6.',
                    'Correct! Wave 2 introduced downlink MU-MIMO, improving network efficiency and reducing congestion.',
                    'Incorrect. Encryption remained WPA2.',
                    'Incorrect. Authentication methods unchanged.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'Wireless Evolution',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['802.11ac Wave 2', 'MU-MIMO'],
                    'tags' => ['80211ac', 'wave-2', 'mu-mimo'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Protected Management Frames (PMF) in 802.11w prevent:',
                'options' => [
                    'Data interception',
                    'Deauthentication and disassociation attacks',
                    'Password cracking',
                    'Signal interference',
                ],
                'correct_options' => ['Deauthentication and disassociation attacks'],
                'justifications' => [
                    'Incorrect. PMF protects management, not data frames.',
                    'Correct! PMF cryptographically protects management frames against spoofing attacks.',
                    'Incorrect. PMF doesn\'t affect authentication methods.',
                    'Incorrect. PMF is security, not signal protection.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Wireless Frame Protection',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['PMF', '802.11w', 'Management Frame Protection'],
                    'tags' => ['pmf', '80211w', 'frame-protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // 5G Security (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => '5G network slicing enables:',
                'options' => [
                    'Physical network division',
                    'Virtual networks with different security and performance profiles',
                    'Faster speeds only',
                    'Voice calls only',
                ],
                'correct_options' => ['Virtual networks with different security and performance profiles'],
                'justifications' => [
                    'Incorrect. Slicing is logical, not physical.',
                    'Correct! Network slicing creates isolated virtual networks tailored to specific use cases.',
                    'Incorrect. Slicing provides isolation beyond just speed.',
                    'Incorrect. Slices can support various services.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => '5G Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['5G Network Slicing', 'Virtual Networks'],
                    'tags' => ['5g', 'network-slicing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => '5G security improvements over 4G include:',
                'options' => [
                    'Weaker encryption for speed',
                    'IMSI encryption and enhanced authentication',
                    'No authentication required',
                    'Single factor authentication',
                ],
                'correct_options' => ['IMSI encryption and enhanced authentication'],
                'justifications' => [
                    'Incorrect. 5G strengthens encryption.',
                    'Correct! 5G encrypts IMSI to prevent tracking and uses enhanced AKA protocol.',
                    'Incorrect. 5G requires stronger authentication.',
                    'Incorrect. 5G supports multi-factor authentication.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => '5G Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['5G Security', 'IMSI Encryption'],
                    'tags' => ['5g-security', 'imsi-encryption'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'SUPI (Subscription Permanent Identifier) in 5G is protected by:',
                'options' => [
                    'Broadcasting in clear text',
                    'SUCI (Subscription Concealed Identifier)',
                    'No protection needed',
                    'MAC address filtering',
                ],
                'correct_options' => ['SUCI (Subscription Concealed Identifier)'],
                'justifications' => [
                    'Incorrect. SUPI is never broadcast in clear.',
                    'Correct! SUCI conceals SUPI using public key cryptography to prevent tracking.',
                    'Incorrect. SUPI protection is mandatory.',
                    'Incorrect. MAC filtering is unrelated to SUPI.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => '5G Privacy',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['SUPI/SUCI', '5G Privacy'],
                    'tags' => ['supi', 'suci', '5g-privacy'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Edge computing in 5G networks places compute resources:',
                'options' => [
                    'Only in central data centers',
                    'At the network edge near users',
                    'In satellites',
                    'On user devices only',
                ],
                'correct_options' => ['At the network edge near users'],
                'justifications' => [
                    'Incorrect. Edge is opposite of centralized.',
                    'Correct! Edge computing in 5G reduces latency by processing data close to users.',
                    'Incorrect. Satellites add latency.',
                    'Incorrect. Edge uses network infrastructure.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => '5G Edge Computing',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['MEC', 'Edge Computing'],
                    'tags' => ['5g-edge', 'mec'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => '5G Service Based Architecture (SBA) uses which protocol for internal communication?',
                'options' => [
                    'SS7',
                    'HTTP/2 with TLS',
                    'Telnet',
                    'FTP',
                ],
                'correct_options' => ['HTTP/2 with TLS'],
                'justifications' => [
                    'Incorrect. SS7 is legacy 2G/3G.',
                    'Correct! 5G SBA uses RESTful APIs over HTTP/2 with mandatory TLS encryption.',
                    'Incorrect. Telnet is insecure.',
                    'Incorrect. FTP is for file transfer.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => '5G Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['5G SBA', 'Service Based Architecture'],
                    'tags' => ['5g-sba', 'http2'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Non-standalone (NSA) 5G deployment means:',
                'options' => [
                    'Complete 5G infrastructure',
                    '5G radio with 4G core network',
                    'No core network needed',
                    '5G for voice only',
                ],
                'correct_options' => ['5G radio with 4G core network'],
                'justifications' => [
                    'Incorrect. NSA uses existing 4G infrastructure.',
                    'Correct! NSA 5G uses 5G New Radio but relies on 4G EPC core, limiting security improvements.',
                    'Incorrect. Core network is essential.',
                    'Incorrect. NSA supports data services.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => '5G Deployment',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['NSA 5G', '5G Deployment Models'],
                    'tags' => ['nsa-5g', '5g-deployment'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'URLLC (Ultra-Reliable Low-Latency Communication) in 5G is designed for:',
                'options' => [
                    'Video streaming',
                    'Critical applications like autonomous vehicles',
                    'Social media',
                    'Email services',
                ],
                'correct_options' => ['Critical applications like autonomous vehicles'],
                'justifications' => [
                    'Incorrect. Video uses eMBB slice.',
                    'Correct! URLLC provides <1ms latency and 99.999% reliability for critical applications.',
                    'Incorrect. Social media doesn\'t need URLLC.',
                    'Incorrect. Email is delay-tolerant.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => '5G Use Cases',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['URLLC', '5G Applications'],
                    'tags' => ['urllc', '5g-applications'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => '5G security architecture introduces SEPP (Security Edge Protection Proxy) for:',
                'options' => [
                    'User authentication',
                    'Inter-operator network security',
                    'Device management',
                    'Billing only',
                ],
                'correct_options' => ['Inter-operator network security'],
                'justifications' => [
                    'Incorrect. SEPP handles network interconnection.',
                    'Correct! SEPP provides secure interconnection between different operator networks.',
                    'Incorrect. Device management uses other functions.',
                    'Incorrect. SEPP is security, not billing focused.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => '5G Security Architecture',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['SEPP', '5G Interconnection Security'],
                    'tags' => ['sepp', '5g-interconnect'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Network Function Virtualization (NFV) in 5G enables:',
                'options' => [
                    'Physical appliances only',
                    'Software-based network functions on commodity hardware',
                    'Slower processing',
                    'Manual configuration only',
                ],
                'correct_options' => ['Software-based network functions on commodity hardware'],
                'justifications' => [
                    'Incorrect. NFV replaces physical appliances.',
                    'Correct! NFV allows network functions to run as software on standard servers.',
                    'Incorrect. NFV can improve performance through scaling.',
                    'Incorrect. NFV enables automation.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => '5G NFV',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['NFV', '5G Virtualization'],
                    'tags' => ['nfv', '5g-virtualization'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Zero Trust principles in 5G networks require:',
                'options' => [
                    'Trusting all internal traffic',
                    'Continuous verification of all connections',
                    'No security controls',
                    'Perimeter security only',
                ],
                'correct_options' => ['Continuous verification of all connections'],
                'justifications' => [
                    'Incorrect. Zero Trust trusts nothing by default.',
                    'Correct! Zero Trust in 5G requires continuous authentication and authorization for all communications.',
                    'Incorrect. Zero Trust maximizes security controls.',
                    'Incorrect. Zero Trust goes beyond perimeter.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => '5G Zero Trust',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Zero Trust', '5G Security'],
                    'tags' => ['zero-trust', '5g-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IoT Protocols and Security (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'CoAP (Constrained Application Protocol) is designed for:',
                'options' => [
                    'High-bandwidth applications',
                    'Resource-constrained IoT devices',
                    'Video streaming',
                    'Database queries',
                ],
                'correct_options' => ['Resource-constrained IoT devices'],
                'justifications' => [
                    'Incorrect. CoAP is for low-bandwidth scenarios.',
                    'Correct! CoAP is a lightweight protocol designed for constrained devices and networks.',
                    'Incorrect. CoAP can\'t handle video bandwidth.',
                    'Incorrect. CoAP is for IoT messaging.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'IoT Protocols',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['CoAP', 'IoT Protocols'],
                    'tags' => ['coap', 'iot-protocols'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'DTLS (Datagram TLS) provides security for:',
                'options' => [
                    'TCP connections only',
                    'UDP-based protocols like CoAP',
                    'Physical layer',
                    'Application data only',
                ],
                'correct_options' => ['UDP-based protocols like CoAP'],
                'justifications' => [
                    'Incorrect. Regular TLS handles TCP.',
                    'Correct! DTLS adapts TLS for datagram protocols, providing security for UDP communications.',
                    'Incorrect. DTLS works at transport layer.',
                    'Incorrect. DTLS secures entire communication.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'IoT Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['DTLS', 'UDP Security'],
                    'tags' => ['dtls', 'udp-security'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Zigbee 3.0 security improvements include:',
                'options' => [
                    'No encryption',
                    'Mandatory AES-128 encryption and secure commissioning',
                    'WEP encryption',
                    'Optional security only',
                ],
                'correct_options' => ['Mandatory AES-128 encryption and secure commissioning'],
                'justifications' => [
                    'Incorrect. Zigbee 3.0 mandates encryption.',
                    'Correct! Zigbee 3.0 requires AES-128 encryption and includes secure device commissioning.',
                    'Incorrect. WEP is Wi-Fi, not Zigbee.',
                    'Incorrect. Security is mandatory in Zigbee 3.0.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'IoT Security Standards',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Zigbee 3.0', 'IoT Encryption'],
                    'tags' => ['zigbee', 'iot-security'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Thread protocol for IoT focuses on:',
                'options' => [
                    'Maximum speed',
                    'IPv6-based mesh networking with security',
                    'Proprietary protocols',
                    'Cloud connectivity only',
                ],
                'correct_options' => ['IPv6-based mesh networking with security'],
                'justifications' => [
                    'Incorrect. Thread prioritizes reliability over speed.',
                    'Correct! Thread provides secure, self-healing mesh networks using IPv6.',
                    'Incorrect. Thread is an open standard.',
                    'Incorrect. Thread works locally and with cloud.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'IoT Mesh Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Thread Protocol', 'IPv6 IoT'],
                    'tags' => ['thread', 'mesh-networking'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'MQTT-SN (MQTT for Sensor Networks) differs from MQTT by:',
                'options' => [
                    'Using TCP instead of UDP',
                    'Supporting non-TCP transports and shorter messages',
                    'Requiring more bandwidth',
                    'No security features',
                ],
                'correct_options' => ['Supporting non-TCP transports and shorter messages'],
                'justifications' => [
                    'Incorrect. MQTT uses TCP; MQTT-SN supports UDP.',
                    'Correct! MQTT-SN optimizes for sensor networks with UDP support and compact messages.',
                    'Incorrect. MQTT-SN reduces bandwidth usage.',
                    'Incorrect. MQTT-SN includes security features.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'IoT Messaging',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['MQTT-SN', 'Sensor Networks'],
                    'tags' => ['mqtt-sn', 'sensor-networks'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'BLE (Bluetooth Low Energy) mesh networking provides:',
                'options' => [
                    'Star topology only',
                    'Many-to-many device communication',
                    'Higher power consumption',
                    'Internet requirement',
                ],
                'correct_options' => ['Many-to-many device communication'],
                'justifications' => [
                    'Incorrect. BLE mesh enables mesh topology.',
                    'Correct! BLE mesh allows devices to relay messages, creating large-scale networks.',
                    'Incorrect. BLE mesh maintains low power.',
                    'Incorrect. BLE mesh works without internet.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'BLE Technology',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['BLE Mesh', 'Bluetooth Technology'],
                    'tags' => ['ble-mesh', 'bluetooth'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'LwM2M (Lightweight M2M) protocol provides:',
                'options' => [
                    'Heavy data transfers',
                    'Device management for constrained IoT devices',
                    'Video streaming',
                    'Social networking',
                ],
                'correct_options' => ['Device management for constrained IoT devices'],
                'justifications' => [
                    'Incorrect. LwM2M is lightweight by design.',
                    'Correct! LwM2M enables remote device management, firmware updates, and monitoring for IoT.',
                    'Incorrect. Not designed for video bandwidth.',
                    'Incorrect. LwM2M is for device management.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'IoT Management',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['LwM2M', 'Device Management'],
                    'tags' => ['lwm2m', 'iot-management'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => '6LoWPAN enables:',
                'options' => [
                    'IPv4 over Bluetooth only',
                    'IPv6 over low-power wireless networks',
                    'Faster speeds',
                    'Cloud storage',
                ],
                'correct_options' => ['IPv6 over low-power wireless networks'],
                'justifications' => [
                    'Incorrect. 6LoWPAN is for IPv6, not IPv4.',
                    'Correct! 6LoWPAN compresses IPv6 headers for efficient use over 802.15.4 networks.',
                    'Incorrect. Focus is efficiency, not speed.',
                    'Incorrect. 6LoWPAN is a network protocol.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'IoT Networking',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['6LoWPAN', 'IPv6 IoT'],
                    'tags' => ['6lowpan', 'ipv6-iot'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Matter (formerly Project CHIP) standard aims to:',
                'options' => [
                    'Replace all IoT protocols',
                    'Provide interoperability between different IoT ecosystems',
                    'Eliminate security',
                    'Increase complexity',
                ],
                'correct_options' => ['Provide interoperability between different IoT ecosystems'],
                'justifications' => [
                    'Incorrect. Matter works with existing protocols.',
                    'Correct! Matter creates a unifying standard for smart home devices across platforms.',
                    'Incorrect. Matter includes strong security requirements.',
                    'Incorrect. Matter aims to simplify IoT.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'IoT Standards',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Matter Standard', 'IoT Interoperability'],
                    'tags' => ['matter', 'iot-standards'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'LoRaWAN security uses:',
                'options' => [
                    'No encryption',
                    'Dual-layer AES encryption with unique keys',
                    'Single shared key for all devices',
                    'WEP encryption',
                ],
                'correct_options' => ['Dual-layer AES encryption with unique keys'],
                'justifications' => [
                    'Incorrect. LoRaWAN mandates encryption.',
                    'Correct! LoRaWAN uses network and application layer encryption with device-specific keys.',
                    'Incorrect. Each device has unique keys.',
                    'Incorrect. LoRaWAN uses AES, not WEP.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'LPWAN Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['LoRaWAN Security', 'AES Encryption'],
                    'tags' => ['lorawan-security', 'aes'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Satellite and Alternative Networks (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'LEO (Low Earth Orbit) satellite constellations like Starlink provide:',
                'options' => [
                    'Higher latency than GEO satellites',
                    'Lower latency due to proximity to Earth',
                    'Free internet service',
                    'Underwater connectivity',
                ],
                'correct_options' => ['Lower latency due to proximity to Earth'],
                'justifications' => [
                    'Incorrect. LEO has much lower latency.',
                    'Correct! LEO satellites orbit 550-1200km vs 35,786km for GEO, reducing latency to 20-40ms.',
                    'Incorrect. LEO services have subscription costs.',
                    'Incorrect. Satellites don\'t work underwater.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Satellite Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['LEO Satellites', 'Satellite Internet'],
                    'tags' => ['leo', 'satellite-internet'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Satellite communication security challenges include:',
                'options' => [
                    'Too much encryption',
                    'Wide beam coverage enabling eavesdropping',
                    'Underground interference',
                    'Too many ground stations',
                ],
                'correct_options' => ['Wide beam coverage enabling eavesdropping'],
                'justifications' => [
                    'Incorrect. More encryption would help.',
                    'Correct! Satellite beams cover large areas, making signals accessible to anyone with receiving equipment.',
                    'Incorrect. Underground doesn\'t affect satellites.',
                    'Incorrect. More ground stations improve service.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Satellite Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Satellite Security', 'Beam Coverage'],
                    'tags' => ['satellite-security', 'eavesdropping'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Inter-satellite links (ISL) in modern constellations:',
                'options' => [
                    'Require ground station for every hop',
                    'Enable direct satellite-to-satellite communication',
                    'Increase latency',
                    'Use underwater cables',
                ],
                'correct_options' => ['Enable direct satellite-to-satellite communication'],
                'justifications' => [
                    'Incorrect. ISL avoids ground stations.',
                    'Correct! ISL allows satellites to relay data directly, reducing ground infrastructure needs.',
                    'Incorrect. ISL can reduce latency by optimal routing.',
                    'Incorrect. ISL uses laser or radio links in space.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Satellite Technology',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Inter-Satellite Links', 'Satellite Mesh'],
                    'tags' => ['isl', 'satellite-mesh'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mesh networking protocols like B.A.T.M.A.N. are designed for:',
                'options' => [
                    'Centralized control',
                    'Decentralized, self-organizing networks',
                    'Satellite communications only',
                    'Wired networks only',
                ],
                'correct_options' => ['Decentralized, self-organizing networks'],
                'justifications' => [
                    'Incorrect. Mesh networks are decentralized.',
                    'Correct! B.A.T.M.A.N. enables nodes to automatically form and maintain mesh networks.',
                    'Incorrect. Works with various connection types.',
                    'Incorrect. Primarily for wireless mesh.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Mesh Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['B.A.T.M.A.N.', 'Mesh Protocols'],
                    'tags' => ['batman', 'mesh-networking'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'VSAT (Very Small Aperture Terminal) networks typically use:',
                'options' => [
                    'Large 10-meter dishes',
                    'Small dishes under 3 meters for two-way communication',
                    'No dishes required',
                    'Underground cables',
                ],
                'correct_options' => ['Small dishes under 3 meters for two-way communication'],
                'justifications' => [
                    'Incorrect. VSAT specifically means small aperture.',
                    'Correct! VSAT uses small dish antennas (0.75-3m) for bidirectional satellite communication.',
                    'Incorrect. Dish antennas are essential.',
                    'Incorrect. VSAT is satellite technology.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'VSAT Technology',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['VSAT', 'Satellite Terminals'],
                    'tags' => ['vsat', 'satellite-terminals'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'High-Altitude Platform Systems (HAPS) operate at:',
                'options' => [
                    'Ground level',
                    'Stratosphere (20km altitude)',
                    'Low Earth orbit',
                    'Deep space',
                ],
                'correct_options' => ['Stratosphere (20km altitude)'],
                'justifications' => [
                    'Incorrect. HAPS are airborne platforms.',
                    'Correct! HAPS use balloons or aircraft at ~20km to provide regional connectivity.',
                    'Incorrect. HAPS operate below satellite altitudes.',
                    'Incorrect. HAPS stay in Earth\'s atmosphere.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Alternative Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['HAPS', 'Stratospheric Platforms'],
                    'tags' => ['haps', 'alternative-networks'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Delay Tolerant Networking (DTN) is essential for:',
                'options' => [
                    'Low-latency gaming',
                    'Interplanetary internet and challenged networks',
                    'Real-time video',
                    'High-frequency trading',
                ],
                'correct_options' => ['Interplanetary internet and challenged networks'],
                'justifications' => [
                    'Incorrect. DTN accepts high delays.',
                    'Correct! DTN handles networks with long delays and intermittent connectivity.',
                    'Incorrect. Real-time needs low latency.',
                    'Incorrect. Trading requires minimal latency.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'DTN Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['DTN', 'Challenged Networks'],
                    'tags' => ['dtn', 'delay-tolerant'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Li-Fi (Light Fidelity) technology uses:',
                'options' => [
                    'Radio waves',
                    'Visible light for data transmission',
                    'Sound waves',
                    'Magnetic fields',
                ],
                'correct_options' => ['Visible light for data transmission'],
                'justifications' => [
                    'Incorrect. Li-Fi uses light, not radio.',
                    'Correct! Li-Fi modulates LED light to transmit data at very high speeds.',
                    'Incorrect. Light, not sound.',
                    'Incorrect. Light-based communication.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Alternative Technologies',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Li-Fi', 'VLC'],
                    'tags' => ['li-fi', 'vlc'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'White space networking utilizes:',
                'options' => [
                    'Blank paper',
                    'Unused TV broadcast frequencies',
                    'Empty buildings',
                    'Cloud storage',
                ],
                'correct_options' => ['Unused TV broadcast frequencies'],
                'justifications' => [
                    'Incorrect. Not physical white space.',
                    'Correct! White space networks use vacant TV channels for long-range wireless broadband.',
                    'Incorrect. Refers to radio spectrum.',
                    'Incorrect. Spectrum, not storage.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Spectrum Technologies',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['White Space', 'TV White Space'],
                    'tags' => ['white-space', 'spectrum'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Quantum communication networks promise:',
                'options' => [
                    'Faster than light communication',
                    'Unconditionally secure key distribution',
                    'Infinite bandwidth',
                    'No infrastructure needed',
                ],
                'correct_options' => ['Unconditionally secure key distribution'],
                'justifications' => [
                    'Incorrect. Still bound by physics.',
                    'Correct! Quantum key distribution provides information-theoretically secure key exchange.',
                    'Incorrect. Bandwidth is limited.',
                    'Incorrect. Requires specialized infrastructure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Quantum Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Quantum Networks', 'QKD'],
                    'tags' => ['quantum', 'qkd'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        foreach ($questions as $questionData) {
            Question::create($questionData);
        }

        $this->command->info('Successfully seeded '.count($questions).' D4L3 Network Technologies draft questions.');
    }
}
