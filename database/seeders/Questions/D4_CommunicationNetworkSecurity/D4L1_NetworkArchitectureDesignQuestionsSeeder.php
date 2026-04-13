<?php

namespace Database\Seeders\Questions\D4_CommunicationNetworkSecurity;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D4L1_NetworkArchitectureDesignQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D4L1 Network Architecture & Design Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // OSI Model - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which layer of the OSI model is responsible for routing packets between networks?',
                'options' => [
                    'Physical',
                    'Data Link',
                    'Network',
                    'Transport',
                ],
                'correct_options' => ['Network'],
                'justifications' => [
                    'Incorrect. Physical layer handles bit transmission.',
                    'Incorrect. Data Link handles frame switching.',
                    'Correct! Layer 3 (Network) handles routing and IP addressing.',
                    'Incorrect. Transport handles end-to-end communication.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'OSI TCP IP Models',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['OSI Model', 'Layer 3', 'Routing'],
                    'tags' => ['osi', 'network-layer'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // TCP/IP Model - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'In the TCP/IP model, which layer combines the OSI Session, Presentation, and Application layers?',
                'options' => [
                    'Network Interface',
                    'Internet',
                    'Transport',
                    'Application',
                ],
                'correct_options' => ['Application'],
                'justifications' => [
                    'Incorrect. Network Interface maps to Physical/Data Link.',
                    'Incorrect. Internet layer handles IP routing.',
                    'Incorrect. Transport handles TCP/UDP.',
                    'Correct! TCP/IP Application layer combines OSI layers 5-7.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'OSI TCP IP Models',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['TCP/IP Model', 'Layer Mapping', 'Application Layer'],
                    'tags' => ['tcp-ip', 'model-comparison'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IPv4 Addressing - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which IPv4 address range is reserved for private networks?',
                'options' => [
                    '192.168.0.0/16',
                    '224.0.0.0/4',
                    '169.254.0.0/16',
                    '127.0.0.0/8',
                ],
                'correct_options' => ['192.168.0.0/16'],
                'justifications' => [
                    'Correct! 192.168.0.0/16 is one of the private address ranges (RFC 1918).',
                    'Incorrect. This is the multicast range.',
                    'Incorrect. This is link-local (APIPA).',
                    'Incorrect. This is loopback.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'IPv4 IPv6',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['IPv4', 'Private Addressing', 'RFC 1918'],
                    'tags' => ['ipv4', 'private-addressing'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IPv6 Features - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security feature is built into IPv6 but was optional in IPv4?',
                'options' => [
                    'NAT',
                    'IPSec',
                    'DHCP',
                    'DNS',
                ],
                'correct_options' => ['IPSec'],
                'justifications' => [
                    'Incorrect. NAT is less necessary in IPv6.',
                    'Correct! IPSec is mandatory in IPv6 implementations but was optional in IPv4.',
                    'Incorrect. DHCP exists in both (DHCPv6).',
                    'Incorrect. DNS works with both protocols.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'IPv4 IPv6',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['IPv6', 'IPSec', 'Security Features'],
                    'tags' => ['ipv6', 'ipsec'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IPSec Components - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which IPSec protocol provides both authentication and encryption?',
                'options' => [
                    'AH only',
                    'ESP only',
                    'IKE only',
                    'ISAKMP only',
                ],
                'correct_options' => ['ESP only'],
                'justifications' => [
                    'Incorrect. AH provides authentication only, no encryption.',
                    'Correct! ESP (Encapsulating Security Payload) provides both authentication and encryption.',
                    'Incorrect. IKE is for key exchange.',
                    'Incorrect. ISAKMP is for SA establishment.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Protocols IPSec SSH TLS',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['IPSec', 'ESP', 'AH'],
                    'tags' => ['ipsec', 'protocols'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // TLS Versions - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which TLS version first removed support for weak ciphers like RC4?',
                'options' => [
                    'TLS 1.0',
                    'TLS 1.1',
                    'TLS 1.2',
                    'TLS 1.3',
                ],
                'correct_options' => ['TLS 1.3'],
                'justifications' => [
                    'Incorrect. TLS 1.0 still supported weak ciphers.',
                    'Incorrect. TLS 1.1 maintained backward compatibility.',
                    'Incorrect. TLS 1.2 deprecated but didn\'t remove RC4.',
                    'Correct! TLS 1.3 removed all legacy weak ciphers including RC4.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Secure Protocols IPSec SSH TLS',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['TLS 1.3', 'Cipher Suites', 'Security'],
                    'tags' => ['tls', 'encryption'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SSH Security - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'SSH primarily operates on which TCP port?',
                'options' => [
                    '21',
                    '22',
                    '23',
                    '25',
                ],
                'correct_options' => ['22'],
                'justifications' => [
                    'Incorrect. Port 21 is FTP.',
                    'Correct! SSH operates on TCP port 22 by default.',
                    'Incorrect. Port 23 is Telnet.',
                    'Incorrect. Port 25 is SMTP.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Secure Protocols IPSec SSH TLS',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['SSH', 'Port Numbers', 'TCP'],
                    'tags' => ['ssh', 'ports'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Multilayer Protocols - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security risk is introduced by protocol encapsulation?',
                'options' => [
                    'Increased bandwidth usage',
                    'Bypassing security controls',
                    'Slower performance',
                    'Hardware incompatibility',
                ],
                'correct_options' => ['Bypassing security controls'],
                'justifications' => [
                    'Incorrect. Bandwidth is operational, not security.',
                    'Correct! Encapsulation can hide malicious traffic and bypass security controls not designed for tunneled protocols.',
                    'Incorrect. Performance is not a security risk.',
                    'Incorrect. Compatibility is not security-related.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Multilayer Protocol Implications',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['Protocol Encapsulation', 'Tunneling', 'Security Bypass'],
                    'tags' => ['encapsulation', 'tunneling'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // VoIP Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which protocol secures VoIP signaling in SIP environments?',
                'options' => [
                    'SRTP',
                    'TLS',
                    'HTTPS',
                    'IPSec',
                ],
                'correct_options' => ['TLS'],
                'justifications' => [
                    'Incorrect. SRTP secures media streams, not signaling.',
                    'Correct! TLS secures SIP signaling, while SRTP secures the media.',
                    'Incorrect. HTTPS is for web traffic.',
                    'Incorrect. IPSec could work but TLS is standard for SIP.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Converged Protocols iSCSI VoIP',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['VoIP Security', 'SIP', 'TLS'],
                    'tags' => ['voip', 'sip-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // iSCSI Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary security concern with unencrypted iSCSI traffic?',
                'options' => [
                    'Performance degradation',
                    'Storage data exposure on network',
                    'Incompatibility with Ethernet',
                    'Increased latency',
                ],
                'correct_options' => ['Storage data exposure on network'],
                'justifications' => [
                    'Incorrect. Performance is not the security concern.',
                    'Correct! iSCSI transmits storage data over IP networks; without encryption, sensitive data is exposed.',
                    'Incorrect. iSCSI is designed for Ethernet.',
                    'Incorrect. Latency is performance, not security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Converged Protocols iSCSI VoIP',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['iSCSI', 'Storage Security', 'Encryption'],
                    'tags' => ['iscsi', 'storage-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100...
            // OSI Layer Functions - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which OSI layer handles error detection and correction for frames?',
                'options' => [
                    'Physical',
                    'Data Link',
                    'Network',
                    'Transport',
                ],
                'correct_options' => ['Data Link'],
                'justifications' => [
                    'Incorrect. Physical handles bits only.',
                    'Correct! Layer 2 (Data Link) provides error detection/correction for frames.',
                    'Incorrect. Network handles packets.',
                    'Incorrect. Transport handles segments.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'OSI TCP IP Models',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['OSI Model', 'Data Link Layer', 'Error Detection'],
                    'tags' => ['osi', 'data-link'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Transport Layer - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the main difference between TCP and UDP?',
                'options' => [
                    'TCP is faster than UDP',
                    'UDP provides connection-oriented service',
                    'TCP provides reliable delivery',
                    'UDP uses more bandwidth',
                ],
                'correct_options' => ['TCP provides reliable delivery'],
                'justifications' => [
                    'Incorrect. UDP is typically faster due to less overhead.',
                    'Incorrect. UDP is connectionless.',
                    'Correct! TCP ensures reliable, ordered delivery while UDP does not.',
                    'Incorrect. UDP has less overhead.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'OSI TCP IP Models',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['TCP', 'UDP', 'Transport Layer'],
                    'tags' => ['tcp', 'udp'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IPv6 Addressing - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How many bits are in an IPv6 address?',
                'options' => [
                    '32',
                    '64',
                    '128',
                    '256',
                ],
                'correct_options' => ['128'],
                'justifications' => [
                    'Incorrect. That\'s IPv4.',
                    'Incorrect. IPv6 uses 128 bits.',
                    'Correct! IPv6 addresses are 128 bits long, providing vastly more addresses than IPv4.',
                    'Incorrect. No IP version uses 256 bits.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'IPv4 IPv6',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['IPv6', 'Address Space', '128-bit'],
                    'tags' => ['ipv6', 'addressing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Multicast Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security challenge is unique to multicast communications?',
                'options' => [
                    'Bandwidth consumption',
                    'Group key management',
                    'Router configuration',
                    'Address allocation',
                ],
                'correct_options' => ['Group key management'],
                'justifications' => [
                    'Incorrect. Bandwidth is efficiency, not security.',
                    'Correct! Multicast requires secure key distribution to dynamic group members.',
                    'Incorrect. Configuration is operational.',
                    'Incorrect. Address allocation is administrative.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'IPv4 IPv6',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['Multicast', 'Group Key Management', 'Security'],
                    'tags' => ['multicast', 'key-management'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IPSec Modes - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'In which scenario would IPSec transport mode be preferred over tunnel mode?',
                'options' => [
                    'Site-to-site VPN',
                    'End-to-end host communication',
                    'NAT traversal',
                    'Gateway-to-gateway',
                ],
                'correct_options' => ['End-to-end host communication'],
                'justifications' => [
                    'Incorrect. Tunnel mode for site-to-site.',
                    'Correct! Transport mode is efficient for direct host-to-host communication.',
                    'Incorrect. NAT-T works with both but tunnel is common.',
                    'Incorrect. Gateway connections use tunnel mode.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Secure Protocols IPSec SSH TLS',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['IPSec Modes', 'Transport Mode', 'Tunnel Mode'],
                    'tags' => ['ipsec', 'modes'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Protocol Analysis - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a secure network architecture for a financial institution. Which protocol combination provides the **BEST** defense-in-depth?',
                'options' => [
                    'TLS for all traffic with single firewall',
                    'IPSec site-to-site, TLS for applications, SSH for management',
                    'VPN for everything',
                    'HTTPS only with IDS',
                ],
                'correct_options' => ['IPSec site-to-site, TLS for applications, SSH for management'],
                'justifications' => [
                    'Incorrect. Single protocol/control point is insufficient.',
                    'Correct! Layered protocols provide comprehensive protection: IPSec for network, TLS for apps, SSH for secure admin.',
                    'Incorrect. VPN alone doesn\'t secure all layers.',
                    'Incorrect. Limited protocol coverage.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Secure Protocols IPSec SSH TLS',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['Defense in Depth', 'Protocol Selection', 'Architecture'],
                    'tags' => ['architecture', 'protocol-design'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Continue with more questions...
        $additionalQuestions = [
            // SSH Key Management - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the recommended key length for SSH RSA keys?',
                'options' => [
                    '1024 bits',
                    '2048 bits minimum',
                    '512 bits',
                    '256 bits',
                ],
                'correct_options' => ['2048 bits minimum'],
                'justifications' => [
                    'Incorrect. 1024 bits is deprecated.',
                    'Correct! 2048 bits is the minimum recommended, with 4096 preferred for high security.',
                    'Incorrect. Far too weak.',
                    'Incorrect. Too small for RSA.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Protocols IPSec SSH TLS',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['SSH', 'Key Length', 'RSA'],
                    'tags' => ['ssh', 'cryptography'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Protocol Tunneling - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which security control is **MOST** effective against protocol tunneling attacks?',
                'options' => [
                    'Stateful firewall',
                    'Deep packet inspection',
                    'NAT',
                    'Access control lists',
                ],
                'correct_options' => ['Deep packet inspection'],
                'justifications' => [
                    'Incorrect. Stateful firewalls miss tunneled content.',
                    'Correct! DPI examines packet payloads to detect tunneled protocols.',
                    'Incorrect. NAT doesn\'t inspect content.',
                    'Incorrect. ACLs work on headers only.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Multilayer Protocol Implications',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['Protocol Tunneling', 'DPI', 'Security Controls'],
                    'tags' => ['tunneling', 'dpi'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // VoIP Eavesdropping - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What attack allows eavesdropping on unencrypted VoIP calls?',
                'options' => [
                    'SQL injection',
                    'VLAN hopping',
                    'Packet sniffing',
                    'Buffer overflow',
                ],
                'correct_options' => ['Packet sniffing'],
                'justifications' => [
                    'Incorrect. SQL injection targets databases.',
                    'Incorrect. VLAN hopping is network segmentation bypass.',
                    'Correct! Unencrypted VoIP transmits voice as clear data packets that can be captured and reconstructed.',
                    'Incorrect. Buffer overflow exploits memory.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Converged Protocols iSCSI VoIP',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['VoIP Security', 'Eavesdropping', 'Packet Capture'],
                    'tags' => ['voip', 'eavesdropping'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Compute Express Link - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary security concern with Compute Express Link (CXL)?',
                'options' => [
                    'Slow performance',
                    'Memory sharing between untrusted components',
                    'Power consumption',
                    'Cable length limitations',
                ],
                'correct_options' => ['Memory sharing between untrusted components'],
                'justifications' => [
                    'Incorrect. CXL is designed for high performance.',
                    'Correct! CXL enables memory sharing which could expose sensitive data across security boundaries.',
                    'Incorrect. Power is not a security concern.',
                    'Incorrect. Physical limitation, not security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Converged Protocols iSCSI VoIP',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['CXL', 'Memory Security', 'Hardware'],
                    'tags' => ['cxl', 'memory-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // OSI Security Services - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'At which OSI layer does SSL/TLS operate?',
                'options' => [
                    'Network',
                    'Transport',
                    'Session',
                    'Application',
                ],
                'correct_options' => ['Session'],
                'justifications' => [
                    'Incorrect. Network is Layer 3.',
                    'Incorrect. Common misconception; TLS sits above transport.',
                    'Correct! SSL/TLS operates at the Session layer (Layer 5), between Transport and Application.',
                    'Incorrect. Applications use TLS but it\'s not at Layer 7.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'OSI TCP IP Models',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['OSI Model', 'SSL/TLS', 'Session Layer'],
                    'tags' => ['osi', 'tls-layer'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IPv6 Security Features - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Evaluate IPv6 security. Which statement is **MOST** accurate?',
                'options' => [
                    'IPv6 eliminates all IPv4 security issues',
                    'IPv6 is inherently more secure than IPv4',
                    'IPv6 has different but comparable security challenges',
                    'IPv6 is less secure due to complexity',
                ],
                'correct_options' => ['IPv6 has different but comparable security challenges'],
                'justifications' => [
                    'Incorrect. IPv6 has its own security issues.',
                    'Incorrect. Not inherently more secure despite IPSec.',
                    'Correct! IPv6 addresses some IPv4 issues but introduces new challenges like neighbor discovery attacks.',
                    'Incorrect. Complexity alone doesn\'t determine security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'IPv4 IPv6',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['IPv6 Security', 'Protocol Comparison', 'Security Analysis'],
                    'tags' => ['ipv6', 'security-evaluation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // TLS Certificate Validation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does certificate pinning protect against?',
                'options' => [
                    'Expired certificates',
                    'Weak encryption',
                    'Rogue Certificate Authorities',
                    'Protocol downgrade',
                ],
                'correct_options' => ['Rogue Certificate Authorities'],
                'justifications' => [
                    'Incorrect. Pinning doesn\'t address expiration.',
                    'Incorrect. Pinning is about trust, not cipher strength.',
                    'Correct! Certificate pinning prevents acceptance of certificates from compromised or rogue CAs.',
                    'Incorrect. That\'s prevented by protocol negotiation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Protocols IPSec SSH TLS',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['Certificate Pinning', 'PKI', 'TLS Security'],
                    'tags' => ['certificate-pinning', 'pki'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Layer 2 Security - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which protocol operates at Layer 2 of the OSI model?',
                'options' => [
                    'IP',
                    'TCP',
                    'Ethernet',
                    'HTTP',
                ],
                'correct_options' => ['Ethernet'],
                'justifications' => [
                    'Incorrect. IP is Layer 3.',
                    'Incorrect. TCP is Layer 4.',
                    'Correct! Ethernet is a Layer 2 (Data Link) protocol.',
                    'Incorrect. HTTP is Layer 7.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'OSI TCP IP Models',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['OSI Model', 'Layer 2', 'Ethernet'],
                    'tags' => ['layer2', 'ethernet'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Anycast Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does anycast routing help with DDoS mitigation?',
                'options' => [
                    'Blocks all traffic',
                    'Distributes attack traffic across multiple locations',
                    'Encrypts traffic',
                    'Slows down connections',
                ],
                'correct_options' => ['Distributes attack traffic across multiple locations'],
                'justifications' => [
                    'Incorrect. Anycast doesn\'t block traffic.',
                    'Correct! Anycast routes traffic to nearest node, distributing DDoS attacks across multiple servers.',
                    'Incorrect. Anycast is routing, not encryption.',
                    'Incorrect. Anycast improves performance.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'IPv4 IPv6',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['Anycast', 'DDoS Mitigation', 'Routing'],
                    'tags' => ['anycast', 'ddos'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IPSec IKE - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the purpose of IKE in IPSec?',
                'options' => [
                    'Data encryption',
                    'Key exchange and SA establishment',
                    'Packet routing',
                    'Error correction',
                ],
                'correct_options' => ['Key exchange and SA establishment'],
                'justifications' => [
                    'Incorrect. ESP/AH handle encryption.',
                    'Correct! IKE (Internet Key Exchange) negotiates security associations and exchanges keys.',
                    'Incorrect. Routing is network layer.',
                    'Incorrect. Not IKE\'s function.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Secure Protocols IPSec SSH TLS',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['IKE', 'IPSec', 'Key Exchange'],
                    'tags' => ['ike', 'key-exchange'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Protocol Downgrade - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which TLS feature prevents protocol downgrade attacks?',
                'options' => [
                    'Certificate validation',
                    'Cipher suite negotiation',
                    'TLS_FALLBACK_SCSV',
                    'Session resumption',
                ],
                'correct_options' => ['TLS_FALLBACK_SCSV'],
                'justifications' => [
                    'Incorrect. Certificates don\'t prevent downgrades.',
                    'Incorrect. Cipher negotiation is within a version.',
                    'Correct! TLS_FALLBACK_SCSV prevents forced downgrade to older, vulnerable TLS versions.',
                    'Incorrect. Session resumption is for performance.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Secure Protocols IPSec SSH TLS',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['TLS Security', 'Downgrade Attacks', 'SCSV'],
                    'tags' => ['tls', 'downgrade-protection'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // VLAN Hopping - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can switch spoofing lead to VLAN hopping?',
                'options' => [
                    'By overwhelming the switch',
                    'By negotiating trunk mode with the switch',
                    'By sending malformed packets',
                    'By using broadcast storms',
                ],
                'correct_options' => ['By negotiating trunk mode with the switch'],
                'justifications' => [
                    'Incorrect. That\'s DoS, not VLAN hopping.',
                    'Correct! Switch spoofing uses DTP to negotiate trunk mode, gaining access to all VLANs.',
                    'Incorrect. Not related to VLAN hopping.',
                    'Incorrect. Broadcast storms are different attack.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Multilayer Protocol Implications',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['VLAN Security', 'Switch Spoofing', 'DTP'],
                    'tags' => ['vlan-hopping', 'switch-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // iSCSI Authentication - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which authentication method is recommended for iSCSI?',
                'options' => [
                    'No authentication',
                    'CHAP',
                    'PAP',
                    'NTLM',
                ],
                'correct_options' => ['CHAP'],
                'justifications' => [
                    'Incorrect. Authentication is critical for iSCSI.',
                    'Correct! CHAP (Challenge-Handshake Authentication Protocol) provides mutual authentication for iSCSI.',
                    'Incorrect. PAP sends passwords in clear text.',
                    'Incorrect. NTLM is for Windows authentication.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Converged Protocols iSCSI VoIP',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['iSCSI Security', 'CHAP', 'Authentication'],
                    'tags' => ['iscsi', 'authentication'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IPv4 Exhaustion - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What technology was developed to address IPv4 address exhaustion?',
                'options' => [
                    'DHCP',
                    'NAT',
                    'DNS',
                    'ARP',
                ],
                'correct_options' => ['NAT'],
                'justifications' => [
                    'Incorrect. DHCP manages allocation, doesn\'t create addresses.',
                    'Correct! NAT allows multiple devices to share a single public IP address.',
                    'Incorrect. DNS resolves names to addresses.',
                    'Incorrect. ARP maps IP to MAC addresses.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'IPv4 IPv6',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['NAT', 'IPv4 Exhaustion', 'Address Conservation'],
                    'tags' => ['nat', 'ipv4-exhaustion'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SSH Host Keys - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does SSH host key verification prevent?',
                'options' => [
                    'Password attacks',
                    'Man-in-the-middle attacks',
                    'Brute force attacks',
                    'Denial of service',
                ],
                'correct_options' => ['Man-in-the-middle attacks'],
                'justifications' => [
                    'Incorrect. Host keys don\'t affect password security.',
                    'Correct! Host key verification ensures you\'re connecting to the legitimate server, preventing MITM.',
                    'Incorrect. Rate limiting prevents brute force.',
                    'Incorrect. Host keys don\'t prevent DoS.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Protocols IPSec SSH TLS',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['SSH Security', 'Host Keys', 'MITM Prevention'],
                    'tags' => ['ssh', 'host-keys'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // QoS Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can QoS mechanisms be exploited for attacks?',
                'options' => [
                    'By encrypting priority traffic',
                    'By marking malicious traffic as high priority',
                    'By compressing packets',
                    'By using IPv6',
                ],
                'correct_options' => ['By marking malicious traffic as high priority'],
                'justifications' => [
                    'Incorrect. Encryption doesn\'t exploit QoS.',
                    'Correct! Attackers can mark malicious traffic with high priority to bypass rate limits or ensure delivery.',
                    'Incorrect. Compression is unrelated to QoS.',
                    'Incorrect. IPv6 doesn\'t exploit QoS.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Multilayer Protocol Implications',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['QoS Security', 'Traffic Marking', 'Priority Abuse'],
                    'tags' => ['qos', 'traffic-marking'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // VoIP DoS - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What type of DoS attack specifically targets VoIP systems?',
                'options' => [
                    'SYN flood',
                    'INVITE flood',
                    'Ping flood',
                    'Smurf attack',
                ],
                'correct_options' => ['INVITE flood'],
                'justifications' => [
                    'Incorrect. SYN flood is generic TCP attack.',
                    'Correct! INVITE flood targets SIP servers with excessive call initiation requests.',
                    'Incorrect. Ping flood is ICMP-based.',
                    'Incorrect. Smurf is amplification attack.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Converged Protocols iSCSI VoIP',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['VoIP Security', 'SIP Attacks', 'DoS'],
                    'tags' => ['voip', 'dos-attacks'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // TCP Three-Way Handshake - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the correct sequence for TCP three-way handshake?',
                'options' => [
                    'ACK, SYN, FIN',
                    'SYN, SYN-ACK, ACK',
                    'SYN, ACK, SYN',
                    'RST, SYN, ACK',
                ],
                'correct_options' => ['SYN, SYN-ACK, ACK'],
                'justifications' => [
                    'Incorrect. FIN is for connection termination.',
                    'Correct! Client sends SYN, server responds with SYN-ACK, client completes with ACK.',
                    'Incorrect. Wrong sequence.',
                    'Incorrect. RST is for connection reset.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'OSI TCP IP Models',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['TCP', 'Three-Way Handshake', 'Connection Establishment'],
                    'tags' => ['tcp', 'handshake'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IPv6 Privacy - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What privacy concern does IPv6 introduce with SLAAC?',
                'options' => [
                    'IP address shortage',
                    'Device tracking through MAC-based addresses',
                    'Slow performance',
                    'Incompatibility',
                ],
                'correct_options' => ['Device tracking through MAC-based addresses'],
                'justifications' => [
                    'Incorrect. IPv6 has abundant addresses.',
                    'Correct! SLAAC embeds MAC addresses in IPv6 addresses, enabling device tracking.',
                    'Incorrect. Performance is not affected.',
                    'Incorrect. Not a privacy issue.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'IPv4 IPv6',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['IPv6 Privacy', 'SLAAC', 'Privacy Extensions'],
                    'tags' => ['ipv6-privacy', 'slaac'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Perfect Forward Secrecy - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which protocol feature ensures Perfect Forward Secrecy?',
                'options' => [
                    'Static RSA key exchange',
                    'Ephemeral Diffie-Hellman',
                    'Pre-shared keys',
                    'Certificate pinning',
                ],
                'correct_options' => ['Ephemeral Diffie-Hellman'],
                'justifications' => [
                    'Incorrect. Static keys don\'t provide PFS.',
                    'Correct! Ephemeral DH generates unique session keys that aren\'t derived from long-term keys.',
                    'Incorrect. PSK doesn\'t provide PFS.',
                    'Incorrect. Pinning is about trust, not PFS.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Secure Protocols IPSec SSH TLS',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['PFS', 'Ephemeral Keys', 'Diffie-Hellman'],
                    'tags' => ['pfs', 'key-exchange'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // GRE Tunneling - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is a security limitation of GRE tunneling?',
                'options' => [
                    'Cannot carry IP traffic',
                    'No native encryption',
                    'Limited to IPv4',
                    'Requires special hardware',
                ],
                'correct_options' => ['No native encryption'],
                'justifications' => [
                    'Incorrect. GRE can encapsulate many protocols.',
                    'Correct! GRE provides encapsulation but no encryption; often combined with IPSec.',
                    'Incorrect. GRE works with IPv6.',
                    'Incorrect. GRE is software-based.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Multilayer Protocol Implications',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['GRE', 'Tunneling', 'Encryption'],
                    'tags' => ['gre', 'tunneling'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // InfiniBand Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What unique security feature does InfiniBand provide?',
                'options' => [
                    'Built-in firewall',
                    'Partition keys for isolation',
                    'Automatic encryption',
                    'Intrusion detection',
                ],
                'correct_options' => ['Partition keys for isolation'],
                'justifications' => [
                    'Incorrect. No built-in firewall.',
                    'Correct! InfiniBand uses partition keys (P_Keys) to create isolated virtual fabrics.',
                    'Incorrect. Encryption is optional.',
                    'Incorrect. No native IDS.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Converged Protocols iSCSI VoIP',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['InfiniBand', 'Partition Keys', 'Network Isolation'],
                    'tags' => ['infiniband', 'partition-keys'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Protocol Stack Attack - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a defense strategy against cross-layer protocol attacks. Which approach is **MOST** comprehensive?',
                'options' => [
                    'Single layer firewalling',
                    'Layer-specific controls with cross-layer correlation',
                    'Encryption everywhere',
                    'Protocol simplification',
                ],
                'correct_options' => ['Layer-specific controls with cross-layer correlation'],
                'justifications' => [
                    'Incorrect. Misses multi-layer attacks.',
                    'Correct! Combining layer-specific defenses with correlation detects sophisticated cross-layer attacks.',
                    'Incorrect. Encryption alone insufficient.',
                    'Incorrect. May not be feasible.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Multilayer Protocol Implications',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Architecture & Design',
                    'references' => ['Cross-Layer Attacks', 'Defense Strategy', 'Correlation'],
                    'tags' => ['cross-layer', 'defense-design'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Merge all questions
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

        $this->command->info('✓ D4L1 Network Architecture & Design Questions seeded successfully!');
    }
}
