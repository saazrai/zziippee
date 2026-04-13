<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D4L1T1_NetworkArchitectureSeeder extends Seeder
{
    /**
     * Domain 4, Lesson 1: Network Architecture & Design
     * Study Notes Seeder
     *
     * This seeder creates comprehensive study notes covering:
     * - Topic 1: Network Models (OSI and TCP/IP)
     * - Topic 2: Network Protocols (IPv4/IPv6, Secure protocols, Multilayer, Converged)
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 4, Lesson 1: Network Architecture & Design...');

        // Find the lesson
        $lessonId = $this->getLessonIdByCode('network-architecture-design');
        if (! $lessonId) {
            $this->command->error('❌ Lesson network-architecture-design not found. Please run CISSPSeeder first.');

            return;
        }

        // Create study note for the lesson
        $studyNoteId = $this->createStudyNoteForLesson(
            $lessonId,
            'Network Architecture & Design: Models and Protocols',
            'Master the fundamental network models and protocols that form the foundation of secure network communications, from OSI and TCP/IP models to modern secure and converged protocols.'
        );

        $timestamp = now();

        // Study Note Blocks
        $studyNoteBlocks = [
            // Introduction: OSI Model Fundamentals (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => '## 📚 The OSI Reference Model

### Understanding the Seven Layers

The **Open Systems Interconnection (OSI)** model divides network communications into seven distinct layers, each with specific responsibilities:

### Layer 7: Application 📱
**Function**: User interface and network services
- **Examples**: HTTP/HTTPS, FTP, SMTP, DNS
- **Security Focus**: Application firewalls, input validation
- **Attacks**: SQL injection, XSS, buffer overflows

### Layer 6: Presentation 🎨
**Function**: Data formatting, encryption, compression
- **Examples**: SSL/TLS, JPEG, GIF, ASCII
- **Security Focus**: Encryption standards, data formats
- **Attacks**: SSL stripping, format string attacks

### Layer 5: Session 🔄
**Function**: Dialog control, session management
- **Examples**: NetBIOS, SQL sessions, RPC
- **Security Focus**: Session hijacking prevention
- **Attacks**: Session hijacking, man-in-the-middle

### Layer 4: Transport 🚚
**Function**: Reliable data transfer, error recovery
- **Examples**: TCP, UDP, SPX
- **Security Focus**: Port security, protocol filtering
- **Attacks**: SYN flooding, port scanning

### Layer 3: Network 🌐
**Function**: Routing, logical addressing
- **Examples**: IP, ICMP, OSPF, BGP
- **Security Focus**: Router ACLs, IPSec
- **Attacks**: IP spoofing, routing attacks

### Layer 2: Data Link 🔗
**Function**: Frame formatting, error detection
- **Examples**: Ethernet, Wi-Fi, PPP
- **Security Focus**: Switch security, VLANs
- **Attacks**: ARP spoofing, MAC flooding

### Layer 1: Physical ⚡
**Function**: Bit transmission, hardware
- **Examples**: Cables, hubs, repeaters
- **Security Focus**: Physical access control
- **Attacks**: Tapping, jamming, theft

### 🧠 Memory Aid: "Please Do Not Throw Sausage Pizza Away"
Physical → Data Link → Network → Transport → Session → Presentation → Application',
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: TCP/IP Model (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => '## 🌍 The TCP/IP Model

### Four-Layer Architecture

The **TCP/IP model** is the practical implementation used on the Internet:

### Layer 4: Application Layer 
**Combines OSI Layers**: 5, 6, 7
- **Protocols**: HTTP/HTTPS, FTP, SSH, DNS, SMTP
- **Security**: Application gateways, proxies
- **Real-world**: Web browsers, email clients

### Layer 3: Transport Layer
**Equivalent to OSI Layer**: 4
- **Protocols**: TCP (reliable), UDP (fast)
- **Security**: Stateful firewalls, port filtering
- **TCP Features**: 
  - Connection-oriented
  - Error checking
  - Flow control
  - Sequencing
- **UDP Features**:
  - Connectionless
  - No error checking
  - Faster for real-time apps

### Layer 2: Internet Layer
**Equivalent to OSI Layer**: 3
- **Protocols**: IP (v4/v6), ICMP, ARP, IGMP
- **Security**: Packet filtering, IPSec
- **Functions**: Routing, addressing, fragmentation

### Layer 1: Network Access Layer
**Combines OSI Layers**: 1, 2
- **Protocols**: Ethernet, Wi-Fi, PPP
- **Security**: Physical security, MAC filtering
- **Hardware**: NICs, switches, cables

### 📊 OSI vs TCP/IP Comparison

| OSI Layer | TCP/IP Layer | Key Protocols |
|-----------|--------------|---------------|
| Application (7) | Application | HTTP, FTP, SMTP |
| Presentation (6) | Application | SSL/TLS, JPEG |
| Session (5) | Application | NetBIOS, SQL |
| Transport (4) | Transport | TCP, UDP |
| Network (3) | Internet | IP, ICMP, OSPF |
| Data Link (2) | Network Access | Ethernet, Wi-Fi |
| Physical (1) | Network Access | Cables, Signals |

### Why Two Models?
- **OSI**: Theoretical framework, detailed layer separation
- **TCP/IP**: Practical implementation, actually used
- **Both needed**: OSI for understanding, TCP/IP for implementation',
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Quiz - Network Models (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A security analyst notices unusual ARP traffic on the network. At which OSI layer should they focus their investigation?',
                    'options' => [
                        'Layer 3 (Network)',
                        'Layer 2 (Data Link)',
                        'Layer 4 (Transport)',
                        'Layer 1 (Physical)',
                    ],
                    'correct_options' => ['Layer 2 (Data Link)'],
                    'explanation' => 'ARP (Address Resolution Protocol) operates at Layer 2 (Data Link) of the OSI model. It maps IP addresses to MAC addresses, which are Layer 2 addresses. ARP spoofing attacks occur at this layer.',
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: IPv4 and IPv6 Protocols (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => '## 🌐 Internet Protocol Fundamentals

### IPv4 Architecture

**Address Structure**: 32-bit addresses (4 octets)
- Format: `192.168.1.1`
- Total addresses: ~4.3 billion
- Classes: A, B, C, D (multicast), E (reserved)

**IPv4 Header Fields** (Security Relevant):
- **TTL**: Prevents routing loops, used in traceroute
- **Protocol**: Identifies upper layer (TCP=6, UDP=17)
- **Source/Destination**: Can be spoofed
- **Options**: Often filtered for security

**Private Address Ranges** (RFC 1918):
- Class A: `10.0.0.0/8`
- Class B: `172.16.0.0/12`
- Class C: `192.168.0.0/16`

### IPv6 Evolution

**Address Structure**: 128-bit addresses
- Format: `2001:0db8:85a3:0000:0000:8a2e:0370:7334`
- Shortened: `2001:db8:85a3::8a2e:370:7334`
- Total addresses: 340 undecillion

**IPv6 Security Improvements**:
1. **IPSec Mandatory** (was optional in IPv4)
2. **No Broadcast** - Multicast and anycast only
3. **Simplified Header** - Better performance
4. **Address Autoconfiguration** - But privacy concerns

**IPv6 Address Types**:
- **Unicast**: One-to-one (most common)
- **Multicast**: One-to-many (ff00::/8)
- **Anycast**: One-to-nearest (same address on multiple nodes)

### 🔒 Security Considerations

**IPv4 Vulnerabilities**:
- IP spoofing relatively easy
- Fragmentation attacks
- Limited IPSec deployment
- NAT hiding internal structure

**IPv6 Security Challenges**:
- Larger attack surface (address scanning harder but not impossible)
- Neighbor Discovery Protocol attacks
- Transition mechanism vulnerabilities
- Extension header attacks

**Dual-Stack Risks**:
- Managing two protocols
- IPv6 tunneling bypassing IPv4 security
- Misconfiguration exposures
- Forgotten IPv6 implementations',
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Secure Protocols (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => '## 🔐 Secure Network Protocols

### IPSec (Internet Protocol Security)

**Components**:
1. **AH (Authentication Header)**
   - Integrity and authentication
   - No encryption
   - Protects entire packet

2. **ESP (Encapsulating Security Payload)**
   - Encryption + authentication
   - Most commonly used
   - Protects payload only

**IPSec Modes**:
- **Transport Mode**: Host-to-host, encrypts payload
- **Tunnel Mode**: Gateway-to-gateway, encrypts entire packet

**IKE (Internet Key Exchange)**:
- Phase 1: Establish secure channel
- Phase 2: Negotiate IPSec parameters

### SSH (Secure Shell)

**Version**: Always use SSH-2 (SSH-1 is broken)

**Key Features**:
- Replaces insecure protocols (Telnet, rlogin)
- Public key authentication
- Port forwarding capabilities
- SFTP/SCP file transfer

**SSH Architecture**:
```
Client → [Encryption] → [Authentication] → [Channel] → Server
```

### TLS/SSL Evolution

**History**:
- SSL 1.0: Never released
- SSL 2.0: Deprecated (serious flaws)
- SSL 3.0: Deprecated (POODLE attack)
- TLS 1.0: Deprecated
- TLS 1.1: Deprecated
- TLS 1.2: Minimum acceptable
- TLS 1.3: Current best practice

**TLS 1.3 Improvements**:
- Removed weak ciphers
- Faster handshake (1-RTT)
- Perfect forward secrecy mandatory
- Encrypted SNI support

### Protocol Selection Guide

| Use Case | Recommended Protocol | Avoid |
|----------|---------------------|-------|
| VPN | IPSec or WireGuard | PPTP |
| Remote Admin | SSH | Telnet, rlogin |
| Web Traffic | TLS 1.3 | SSL, TLS < 1.2 |
| Email | SMTPS, IMAPS | Plain SMTP/IMAP |
| File Transfer | SFTP, FTPS | FTP |',
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Quiz - Secure Protocols (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'An organization needs to establish a site-to-site VPN between two offices. Which IPSec configuration would be most appropriate?',
                    'options' => [
                        'AH in transport mode',
                        'ESP in transport mode',
                        'AH in tunnel mode',
                        'ESP in tunnel mode',
                    ],
                    'correct_options' => ['ESP in tunnel mode'],
                    'explanation' => 'ESP in tunnel mode is most appropriate for site-to-site VPNs. Tunnel mode encrypts the entire original packet and creates a new IP header, providing confidentiality for internal addressing. ESP provides both encryption and authentication, while AH only provides authentication.',
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Multilayer Protocols (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => '## 🔄 Multilayer Protocol Implications

### Understanding Protocol Interactions

**Encapsulation Process**:
```
Application Data
    ↓ [Add TCP Header]
TCP Segment
    ↓ [Add IP Header]
IP Packet
    ↓ [Add Ethernet Header]
Ethernet Frame
    ↓ [Physical Transmission]
Bits on Wire
```

### Security at Multiple Layers

**Defense in Depth Example**:
1. **Application Layer**: Input validation, authentication
2. **Transport Layer**: TLS encryption
3. **Network Layer**: IPSec tunnel
4. **Data Link Layer**: 802.1X authentication
5. **Physical Layer**: Encrypted fiber

### Cross-Layer Attacks

**VLAN Hopping**:
- Exploits: Layer 2 (switch) misconfigurations
- Impact: Layer 3 (routing) bypass
- Defense: Proper trunk configuration

**DNS Cache Poisoning**:
- Exploits: Layer 7 (DNS) + Layer 4 (UDP)
- Impact: All layers (traffic redirection)
- Defense: DNSSEC, DNS over HTTPS

**SSL/TLS Stripping**:
- Exploits: Layer 5-7 downgrade
- Impact: Loss of encryption
- Defense: HSTS, certificate pinning

### Protocol Tunneling Risks

**Common Tunneling Scenarios**:
- IPv6 over IPv4 (6to4, Teredo)
- VPN protocols (IPSec, SSL)
- Application tunnels (SSH, HTTP)

**Security Implications**:
- Bypasses network controls
- Hidden traffic patterns
- Increased attack surface
- Performance overhead

**Mitigation Strategies**:
1. Deep packet inspection
2. Protocol-aware firewalls
3. Tunnel termination points
4. Traffic analysis tools',
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Converged Protocols (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => '## 🔀 Converged Network Protocols

### VoIP (Voice over Internet Protocol)

**Key Protocols**:
- **SIP** (Session Initiation Protocol): Call setup/teardown
- **RTP** (Real-time Transport Protocol): Voice data
- **SRTP** (Secure RTP): Encrypted voice
- **H.323**: Legacy VoIP protocol suite

**Security Challenges**:
1. **Eavesdropping**: Unencrypted RTP streams
2. **Toll Fraud**: Unauthorized long-distance calls
3. **DoS Attacks**: Flooding SIP servers
4. **SPIT**: Spam over Internet Telephony

**Best Practices**:
- Separate voice VLAN
- Encrypt signaling (TLS) and media (SRTP)
- Rate limiting
- Strong authentication

### iSCSI (Internet Small Computer Systems Interface)

**Architecture**:
```
Initiator (Client) ←→ [TCP/IP Network] ←→ Target (Storage)
```

**Security Requirements**:
- **Authentication**: CHAP or mutual CHAP
- **Encryption**: IPSec for data protection
- **Isolation**: Dedicated storage network
- **Access Control**: LUN masking, zoning

**Vulnerabilities**:
- Man-in-the-middle attacks
- Session hijacking
- Data exposure in transit
- Unauthorized storage access

### InfiniBand over Ethernet (RoCE)

**Use Case**: High-performance computing, data centers

**Security Considerations**:
- Low latency vs. security trade-offs
- Limited built-in security features
- Requires physical network isolation
- RDMA security implications

### Compute Express Link (CXL)

**Purpose**: High-speed CPU-to-device interconnect

**Security Features**:
- IDE (Integrity and Data Encryption)
- Component authentication
- Secure device discovery

### Convergence Security Principles

1. **Quality of Service (QoS)**:
   - Prioritize critical traffic
   - Prevent resource starvation
   - Implement rate limiting

2. **Segmentation**:
   - Separate converged traffic types
   - Use VLANs or physical separation
   - Implement access controls

3. **Monitoring**:
   - Protocol-aware inspection
   - Anomaly detection
   - Performance metrics

4. **Encryption**:
   - End-to-end where possible
   - Protocol-specific security features
   - Key management considerations',
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Quiz - Advanced Protocols (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A company is implementing iSCSI for their storage area network. What is the MOST critical security control to implement?',
                    'options' => [
                        'Enable jumbo frames for performance',
                        'Implement mutual CHAP authentication and IPSec encryption',
                        'Use multipathing for redundancy',
                        'Configure QoS for storage traffic',
                    ],
                    'correct_options' => ['Implement mutual CHAP authentication and IPSec encryption'],
                    'explanation' => 'Mutual CHAP authentication and IPSec encryption are the most critical security controls for iSCSI. Without these, storage traffic is vulnerable to eavesdropping and unauthorized access. While jumbo frames, multipathing, and QoS improve performance and availability, they don\'t address the fundamental security risks of transmitting storage protocols over IP networks.',
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Real-World Applications (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 💼 Real-World Protocol Applications

### Case Study 1: Securing a Global Enterprise

**Challenge**: Multinational corporation with 50 offices worldwide

**Solution Architecture**:
```
HQ Data Center
    ├── IPSec Site-to-Site VPNs (Branch Offices)
    ├── SSL VPN (Remote Workers)
    ├── MPLS (Major Offices)
    └── SD-WAN Overlay (Cloud Integration)
```

**Protocol Decisions**:
- **IPSec**: For permanent site connections
- **TLS 1.3**: All web applications
- **SSH**: Administrative access only
- **SRTP**: Encrypted VoIP between sites

### Case Study 2: Zero Trust Migration

**Before**: Flat network with perimeter firewall

**After**: Microsegmented architecture
- Every connection authenticated (802.1X)
- All traffic encrypted (TLS/IPSec)
- Protocol-aware security policies
- Continuous verification

**Lessons Learned**:
- Start with inventory of all protocols
- Phase migration by criticality
- Monitor for shadow IT protocols
- Train staff on new access methods

### Case Study 3: IPv6 Deployment

**Dual-Stack Challenges**:
1. IPv6 enabled by default (surprise!)
2. IPv4 security rules didn't apply
3. Tunneling protocols bypassed controls
4. Address planning complexity

**Security Implementation**:
- Parallel firewall rules (IPv4 and IPv6)
- DHCPv6 with authentication
- Router Advertisement Guard
- IPv6 address scanning detection

### Protocol Security Checklist

✅ **Assessment Phase**:
- [ ] Inventory all protocols in use
- [ ] Map protocols to business functions
- [ ] Identify insecure protocols
- [ ] Assess encryption capabilities

✅ **Implementation Phase**:
- [ ] Deploy secure alternatives
- [ ] Configure encryption options
- [ ] Implement authentication
- [ ] Enable logging and monitoring

✅ **Operational Phase**:
- [ ] Regular vulnerability scanning
- [ ] Protocol version monitoring
- [ ] Certificate management
- [ ] Incident response procedures",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Summary (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## Summary: Network Architecture & Design

### Key Takeaways

You've mastered the fundamental network models and protocols that form the backbone of secure network communications. From the theoretical OSI model to practical protocol implementations, you now understand where and how to apply security controls.

#### 🎯 **Core Concepts Mastered**

**Network Models**
- OSI seven-layer model for conceptual understanding
- TCP/IP four-layer model for practical implementation
- Security implications at each layer
- Cross-layer attack vectors

**Protocol Fundamentals**
- IPv4 limitations and security challenges
- IPv6 improvements and new risks
- Transition and dual-stack considerations
- Address space and routing security

**Secure Communications**
- Modern encryption protocols (IPSec, SSH, TLS)
- Protocol selection for different use cases
- Version-specific vulnerabilities
- Configuration best practices

**Advanced Integration**
- Multilayer protocol interactions
- Converged network challenges
- Protocol tunneling implications
- Performance vs. security trade-offs

### 📋 **Protocol Security Quick Reference**

| Layer | Attacks | Defenses |
|-------|---------|----------|
| Application | Injection, XSS | Input validation, WAF |
| Transport | SYN flood, hijacking | Stateful firewall, TLS |
| Network | Spoofing, routing | IPSec, ACLs |
| Data Link | ARP poisoning, VLAN hop | Port security, 802.1X |
| Physical | Tapping, theft | Encryption, access control |

### 🚀 **Implementation Priorities**

**Immediate Actions**:
1. Inventory current protocol usage
2. Identify and eliminate insecure protocols
3. Enable encryption where available
4. Implement protocol-specific security features

**Short-term Goals**:
1. Deploy IPSec for site-to-site connections
2. Migrate to TLS 1.3 for all web traffic
3. Implement SSH key-based authentication
4. Plan IPv6 security architecture

**Long-term Strategy**:
1. Achieve protocol convergence securely
2. Implement zero-trust architecture
3. Automate protocol compliance monitoring
4. Prepare for quantum-safe protocols

### 💡 **Remember**

> \"Security is only as strong as the weakest protocol in your network. Understanding how protocols interact across layers is essential for building truly secure architectures.\"

The network models aren't just diagrams—they're your roadmap for implementing defense in depth. Every layer presents opportunities for both attacks and defenses. Master the protocols, understand their interactions, and you'll be equipped to design and secure any network architecture.

**Your Network Security Mantra**:
- Know your protocols
- Encrypt everything possible
- Authenticate at every layer
- Monitor all communications
- Plan for protocol evolution",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ];

        // Insert all blocks
        foreach ($studyNoteBlocks as $index => $block) {
            try {
                DB::table('study_note_blocks')->insert($block);
            } catch (\Exception $e) {
                $this->command->error('❌ Failed to insert block '.($index + 1).': '.$e->getMessage());
            }
        }

        $this->command->info('✓ D4L1 Network Architecture & Design seeding completed successfully!');
    }

    /**
     * Get lesson ID by code
     */
    private function getLessonIdByCode(string $code): ?int
    {
        return DB::table('lessons')->where('code', $code)->value('id');
    }

    /**
     * Create study note for a lesson and return ID
     */
    private function createStudyNoteForLesson(int $lessonId, string $title, string $description): int
    {
        $studyNoteData = [
            'studynoteable_type' => 'App\\Models\\Lesson',
            'studynoteable_id' => $lessonId,
            'title' => $title,
            'content' => json_encode([
                'description' => $description,
                'learning_objectives' => [
                    'Understand the OSI and TCP/IP network models',
                    'Compare and contrast IPv4 and IPv6 protocols',
                    'Implement secure network protocols appropriately',
                    'Analyze multilayer protocol security implications',
                    'Evaluate converged protocol architectures',
                    'Design secure networks using layered models',
                ],
                'prerequisites' => [
                    'Basic networking knowledge',
                    'Understanding of TCP/IP communications',
                    'Familiarity with common protocols',
                ],
                'difficulty_levels' => ['beginner', 'intermediate', 'advanced'],
            ]),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        return DB::table('study_notes')->insertGetId($studyNoteData, 'study_note_id');
    }
}
