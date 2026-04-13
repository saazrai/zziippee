<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D4L3T1_NetworkTechnologiesSeeder extends Seeder
{
    /**
     * Domain 4, Lesson 3: Network Technologies
     * Study Notes Seeder
     * 
     * This seeder creates comprehensive study notes covering:
     * - Topic 1: Wireless & Mobile Technologies
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 4, Lesson 3: Network Technologies...');
        
        // Find the lesson
        $lessonId = $this->getLessonIdByCode('network-technologies');
        if (!$lessonId) {
            $this->command->error('❌ Lesson network-technologies not found. Please run CISSPSeeder first.');
            return;
        }
        
        // Create study note for the lesson
        $studyNoteId = $this->createStudyNoteForLesson(
            $lessonId,
            'Network Technologies: Wireless, Mobile, and Emerging Networks',
            'Master wireless and mobile network security, from traditional Wi-Fi to cutting-edge 5G and IoT technologies, including their unique vulnerabilities and protection strategies.'
        );
        
        $timestamp = now();
        
        // Study Note Blocks
        $studyNoteBlocks = [
            // Introduction: Wireless Fundamentals (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 📡 Wireless Network Fundamentals

### Radio Frequency Basics

**Electromagnetic Spectrum**:
```
Low Frequency                    High Frequency
←─────────────────────────────────────────→
AM Radio | FM | TV | WiFi | Cellular | Satellite
```

**Key RF Concepts**:
- **Frequency**: How often waves repeat (Hz)
- **Wavelength**: Distance between wave peaks
- **Amplitude**: Signal strength
- **Modulation**: How data is encoded

### Wi-Fi Standards Evolution

**802.11 Standards Timeline**:
| Standard | Year | Frequency | Max Speed | Range |
|----------|------|-----------|-----------|-------|
| 802.11 | 1997 | 2.4 GHz | 2 Mbps | 100m |
| 802.11b | 1999 | 2.4 GHz | 11 Mbps | 100m |
| 802.11g | 2003 | 2.4 GHz | 54 Mbps | 100m |
| 802.11n | 2009 | 2.4/5 GHz | 600 Mbps | 250m |
| 802.11ac | 2014 | 5 GHz | 6.9 Gbps | 100m |
| 802.11ax (Wi-Fi 6) | 2019 | 2.4/5/6 GHz | 9.6 Gbps | 100m |
| 802.11ax-2021 (Wi-Fi 6E) | 2021 | 6 GHz | 9.6 Gbps | 100m |

### Wireless Channels & Interference

**2.4 GHz Band** (Most Crowded):
- 14 channels total (11 in US)
- Only 3 non-overlapping: 1, 6, 11
- Interference from: Bluetooth, microwaves, cordless phones

**5 GHz Band** (Less Crowded):
- 24 non-overlapping channels
- Less interference
- Shorter range than 2.4 GHz

**6 GHz Band** (Wi-Fi 6E):
- 59 additional channels
- No legacy device interference
- Requires new hardware

### Basic Wireless Security Concepts

**Authentication**: Who are you?
- Open (none)
- Pre-shared key (PSK)
- Enterprise (802.1X)

**Encryption**: Protecting data
- WEP (broken, never use)
- WPA (deprecated)
- WPA2 (minimum standard)
- WPA3 (current best)

**Integrity**: Data not modified
- MIC (Message Integrity Check)
- CCMP (Counter Mode CBC-MAC Protocol)"
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Wi-Fi Security Evolution (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 🔐 Wi-Fi Security Standards

### WEP (Wired Equivalent Privacy) ⚠️ NEVER USE

**Why WEP Failed**:
- 40/104-bit keys too short
- IV (Initialization Vector) reuse
- No user authentication
- Cracked in minutes with modern tools

**Attack**: Collect ~40,000 packets → Crack key

### WPA (Wi-Fi Protected Access) ⚠️ DEPRECATED

**Improvements over WEP**:
- TKIP (Temporal Key Integrity Protocol)
- Per-packet key mixing
- Message integrity check
- 802.1X support

**Vulnerabilities**:
- TKIP weaknesses
- Vulnerable to KRACK attack
- Should not be used

### WPA2 (802.11i) ✓ MINIMUM STANDARD

**Key Features**:
- **AES-CCMP** encryption (mandatory)
- **Pre-shared Key (PSK)** or **Enterprise (802.1X)**
- **4-way handshake** for key exchange
- **PMF** (Protected Management Frames) optional

**WPA2-Personal (PSK)**:
```
Passphrase → PMK → PTK → Encryption Keys
   (8-63 chars)  (256-bit)  (Per-session)
```

**WPA2-Enterprise**:
```
User → 802.1X → RADIUS → Authentication
         (EAP)            (Backend)
```

### WPA3 (Latest Standard) ✓ RECOMMENDED

**Major Improvements**:
1. **SAE (Simultaneous Authentication of Equals)**
   - Replaces PSK
   - Resistant to offline attacks
   - Forward secrecy

2. **192-bit Security Suite** (Enterprise)
   - Stronger encryption
   - Government-grade security

3. **Enhanced Open (OWE)**
   - Encryption without passwords
   - For public hotspots

4. **Easy Connect (DPP)**
   - QR code device provisioning
   - IoT-friendly

**WPA3 vs WPA2**:
| Feature | WPA2 | WPA3 |
|---------|------|------|
| Key Exchange | 4-way handshake | SAE |
| Offline Attack | Vulnerable | Resistant |
| Forward Secrecy | No | Yes |
| Open Networks | No encryption | OWE |
| Management Frames | Optional protection | Mandatory |"
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Quiz - Wireless Basics (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A small business is setting up a new Wi-Fi network. Which security standard should they implement as a MINIMUM to ensure adequate protection?',
                    'options' => [
                        'WEP with a strong password',
                        'WPA with AES encryption',
                        'WPA2 with AES-CCMP',
                        'Open network with MAC filtering'
                    ],
                    'correct_options' => ['WPA2 with AES-CCMP'],
                    'explanation' => 'WPA2 with AES-CCMP is the minimum acceptable security standard for Wi-Fi networks. WEP is completely broken and can be cracked in minutes. WPA has known vulnerabilities. Open networks with MAC filtering provide no real security as MAC addresses can be easily spoofed.'
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Enterprise Wireless Security (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 🏢 Enterprise Wireless Security

### 802.1X Authentication Framework

**Components**:
```
[Supplicant] ←→ [Authenticator] ←→ [Authentication Server]
(Client Device)    (Access Point)      (RADIUS Server)
```

**Process Flow**:
1. Client associates with AP
2. AP blocks all traffic except 802.1X
3. Client sends credentials via EAP
4. RADIUS server validates
5. Success: AP allows traffic
6. Failure: Connection rejected

### EAP (Extensible Authentication Protocol) Methods

**EAP-TLS** (Most Secure):
- Client and server certificates
- Mutual authentication
- No passwords
- Complex to deploy

**EAP-TTLS**:
- Server certificate only
- Client uses password
- Creates TLS tunnel first
- Good balance

**PEAP (Protected EAP)**:
- Similar to EAP-TTLS
- Microsoft developed
- Wide support
- Server cert + password

**EAP-FAST**:
- Cisco proprietary
- Uses PACs instead of certificates
- Faster than certificate methods

### Wireless Controller Architecture

**Centralized Management**:
```
         [Wireless Controller]
              /    |    \\
           AP1    AP2    AP3
           /|\\    /|\\    /|\\
         Clients Clients Clients
```

**Benefits**:
- Single point of configuration
- Consistent security policies
- Roaming support
- RF management
- Rogue AP detection

### Advanced Wireless Security Features

**Wireless IPS/IDS**:
- Rogue AP detection
- Evil twin detection
- Deauthentication attack prevention
- RF jamming detection

**Guest Network Isolation**:
```
Corporate VLAN ←→ [Firewall] ←→ Guest VLAN
                      ↓
                   Internet
```

**Location Services**:
- Asset tracking
- Contact tracing
- Unauthorized device detection
- Heat mapping

### Certificate Management for Wireless

**Certificate Hierarchy**:
```
Root CA
  └── Intermediate CA
        └── RADIUS Server Cert
        └── Client Certificates
```

**Best Practices**:
- Separate CA for wireless
- Short certificate lifetimes
- Certificate pinning on clients
- OCSP for revocation checking"
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Wireless Attacks & Defenses (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## ⚔️ Wireless Attacks and Countermeasures

### Common Wireless Attacks

**1. Rogue Access Points** 🎭
- Unauthorized APs on network
- Often employee-installed
- May bridge to corporate network
- **Defense**: Regular scanning, NAC

**2. Evil Twin** 👿
- Fake AP mimicking legitimate
- Same SSID, stronger signal
- Captures credentials
- **Defense**: Certificate validation, WPA3

**3. Deauthentication Attacks** 🚫
- Spoofed deauth frames
- Forces client reconnection
- Enables other attacks
- **Defense**: 802.11w (PMF)

**4. WPS Attacks** 🔓
- Brute force PIN (only 11,000 tries)
- Reaver tool automates
- **Defense**: Disable WPS completely

**5. KRACK (Key Reinstallation Attack)** 🔑
- Exploits 4-way handshake
- Forces key reuse
- Affects WPA2
- **Defense**: Patch clients/APs, use WPA3

### Wireless Reconnaissance

**Passive Scanning**:
```bash
# Monitor mode captures without transmitting
airodump-ng wlan0mon
```

**Information Gathered**:
- SSIDs (including hidden)
- MAC addresses
- Encryption types
- Channel usage
- Client associations

**Active Scanning**:
- Sends probe requests
- Faster but detectable
- May trigger IDS alerts

### Advanced Attack Techniques

**Pixie Dust Attack** (WPS):
- Exploits weak random number generation
- Some routers vulnerable out-of-box
- Crack in seconds

**Fragmentation Attacks**:
- Inject packets into WEP/WPA
- Bypass access controls
- ARP injection common

**Karma/MANA Attacks**:
- Responds to any probe request
- Auto-associates clients
- Harvests credentials

### Defensive Strategies

**1. Network Segmentation**:
```
Wireless Clients → DMZ → Firewall → Corporate
                           ↓
                     Strict Rules
```

**2. Wireless Intrusion Prevention**:
- Deploy sensors throughout facility
- Monitor for attack signatures
- Automatic containment
- Alert on anomalies

**3. Client Hardening**:
- Disable auto-connect
- Forget unused networks
- VPN on public Wi-Fi
- Certificate pinning

**4. Physical Security**:
- Lock down network closets
- Monitor for unauthorized devices
- Regular facility walks
- Tamper-evident seals"
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Quiz - Enterprise Wireless (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'An enterprise is experiencing issues with employees connecting personal devices to unauthorized access points. Which solution would BEST address this security concern?''options' => [
                        'Implement MAC address filtering on all access points',
                        'Deploy 802.1X with EAP-TLS using device certificates',
                        'Increase WPA2 password complexity requirements',
                        'Enable WPS for easier approved device connection'
                    ],
                    'correct_options' => ['Deploy 802.1X with EAP-TLS using device certificates'],
                    'explanation' => '802.1X with EAP-TLS using device certificates provides the strongest authentication and ensures only authorized devices with valid certificates can connect. MAC filtering is easily bypassed, password complexity doesn\'t prevent rogue APs, and WPS introduces vulnerabilities.'
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Mobile Network Security (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 📱 Mobile Network Security

### Cellular Network Evolution

**Generations Overview**:
| Gen | Technology | Speed | Key Features |
|-----|------------|-------|--------------|
| 1G | Analog | 2.4 Kbps | Voice only, no encryption |
| 2G | GSM/CDMA | 64 Kbps | Digital, basic encryption |
| 3G | UMTS/CDMA2000 | 2 Mbps | Mobile internet |
| 4G | LTE | 100 Mbps | All-IP network |
| 5G | NR | 10 Gbps | Network slicing, edge computing |

### Mobile Network Architecture

**4G/LTE Components**:
```
[UE] ← → [eNodeB] ← → [EPC] ← → [Internet]
User      Base      Evolved
Equipment Station   Packet Core
```

**EPC Elements**:
- **MME**: Mobility Management Entity
- **SGW**: Serving Gateway
- **PGW**: Packet Data Network Gateway
- **HSS**: Home Subscriber Server

### Mobile Security Protocols

**Authentication & Key Agreement (AKA)**:
1. IMSI/TMSI identification
2. Challenge-response authentication
3. Cipher key (CK) generation
4. Integrity key (IK) generation

**Encryption Algorithms**:
- **KASUMI**: 3G encryption (128-bit)
- **SNOW 3G**: Stream cipher
- **AES**: 4G/5G standard
- **ZUC**: Chinese 4G algorithm

### Mobile Vulnerabilities

**IMSI Catchers (Stingray)** 📡:
- Fake base station
- Forces downgrade to 2G
- Captures IMSI/location
- Can intercept calls/texts

**SS7/Diameter Exploits**:
- Legacy signaling protocols
- Enable tracking/interception
- Global reach
- Difficult to patch

**Baseband Vulnerabilities**:
- Separate processor for radio
- Often outdated firmware
- Direct memory access
- Hard to monitor

### 5G Security Enhancements

**Improved Features**:
1. **SUPI/SUCI**: Encrypted identifiers
2. **256-bit Keys**: Stronger crypto
3. **Network Slicing**: Isolated virtual networks
4. **SEPP**: Security Edge Protection Proxy

**New Challenges**:
- Increased attack surface
- Edge computing risks
- Supply chain concerns
- Virtualization security

### Mobile Device Management (MDM)

**Enterprise Controls**:
```
MDM Server → Policy → Mobile Devices
                ↓
        - App whitelist
        - Encryption required
        - Remote wipe
        - Compliance checking
```

**Container Solutions**:
- Work/Personal separation
- Encrypted work partition
- Selective wipe capability
- App wrapping

### Zero Trust for Mobile

**Continuous Verification**:
- Device health attestation
- Location-based access
- Behavioral analytics
- Risk scoring

**Micro-VPN**:
- Per-app VPN tunnels
- No full device VPN
- Granular control
- Reduced attack surface"
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: IoT and Emerging Networks (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 🔌 IoT and Emerging Network Technologies

### IoT Network Architectures

**Three-Layer Model**:
```
Perception Layer (Sensors/Actuators)
        ↓
Network Layer (Gateways/Communication)
        ↓
Application Layer (Cloud/Processing)
```

**Edge Computing Model**:
```
IoT Devices → Edge Gateway → Fog Node → Cloud
             (Local Processing) (Regional) (Central)
```

### Low-Power Wide Area Networks (LPWAN)

**LoRaWAN** (Long Range WAN):
- Range: 2-15 km
- Battery: 10+ years
- Security: AES-128
- Use: Smart cities, agriculture

**NB-IoT** (Narrowband IoT):
- Cellular-based
- Licensed spectrum
- Carrier-grade security
- Use: Smart meters, tracking

**Sigfox**:
- Ultra-narrow band
- 140 messages/day limit
- Basic security
- Use: Simple sensors

### IoT Communication Protocols

**MQTT** (Message Queuing Telemetry Transport):
```
Publisher → Broker → Subscriber
         (Topics)
```
- Lightweight
- Pub/sub model
- QoS levels
- TLS optional

**CoAP** (Constrained Application Protocol):
- REST for IoT
- UDP-based
- DTLS security
- Request/response

**6LoWPAN**:
- IPv6 over low-power networks
- Header compression
- Mesh networking
- IPSec compatible

### IoT Security Challenges

**Device Constraints**:
- Limited processing power
- Minimal memory
- Battery constraints
- No UI for config

**Common Vulnerabilities**:
1. **Default Credentials** 🔓
2. **No Update Mechanism** 🚫
3. **Unencrypted Communications** 📡
4. **Physical Access** 🔧

**Mirai Botnet Example**:
- Exploited default passwords
- 600,000 infected devices
- 1.2 Tbps DDoS attacks
- Ongoing threat

### Industrial IoT (IIoT) Security

**IT/OT Convergence**:
```
IT Network ←→ DMZ ←→ OT Network
(Business)  (Gateway)  (Operations)
```

**Unique Requirements**:
- Real-time operations
- Safety critical
- Long lifecycles (20+ years)
- Legacy protocols

**Security Standards**:
- **IEC 62443**: Industrial security
- **NIST 800-82**: ICS security guide
- **ISA-95**: Enterprise-control integration

### Emerging Technologies

**Blockchain for IoT**:
- Decentralized trust
- Tamper-proof logs
- Smart contracts
- High overhead concern

**AI/ML at the Edge**:
- Anomaly detection
- Predictive maintenance
- Local decision making
- Privacy preservation

**Quantum-Safe IoT**:
- Post-quantum cryptography
- Lightweight algorithms
- Future-proofing
- Migration planning

### IoT Security Best Practices

**Device Security**:
1. Change default credentials
2. Enable encryption
3. Regular updates
4. Secure boot
5. Hardware security modules

**Network Security**:
1. Segment IoT networks
2. Monitor anomalies
3. Gateway security
4. Protocol filtering
5. Zero trust principles

**Data Security**:
1. Encrypt at rest
2. Encrypt in transit
3. Minimize collection
4. Local processing
5. Privacy by design"
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Quiz - Mobile/IoT Security (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A smart city deployment uses thousands of IoT sensors with 10-year battery life requirements. Which communication technolog'options' => [
                        'Wi-Fi 6 with WPA3 Enterprise',
                        'Bluetooth Low Energy with pairing',
                        'LoRaWAN with AES-128 encryption',
                        '5G with network slicing'
                    ],
                    'correct_options' => ['LoRaWAN with AES-128 encryption']work slicing'
                    ],
                    'correct_options' => ['LoRaWAN with AES-128 encryption'],
                    'explanation' => 'LoRaWAN with AES-128 encryption is most appropriate for this scenario. It provides long range (up to 15km), extremely low power consumption enabling 10+ year battery life, and built-in AES-128 encryption. Wi-Fi and 5G consume too much power, while Bluetooth lacks the range needed for city-wide deployment.'
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Real-World Implementations (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 💼 Real-World Network Technology Implementations

### Case Study 1: Hospital Wireless Transformation

**Challenge**: Legacy infrastructure, medical device integration, HIPAA compliance

**Solution Architecture**:
```
Medical Devices → Segmented IoT VLAN
Staff Devices → 802.1X Enterprise VLAN
Guest Devices → Isolated Guest Network
```

**Implementation**:
1. **Phase 1**: Infrastructure upgrade to Wi-Fi 6
2. **Phase 2**: 802.1X deployment with NAC
3. **Phase 3**: Medical device onboarding
4. **Phase 4**: Legacy system migration

**Security Measures**:
- Certificate-based authentication
- Network segmentation by device type
- Continuous monitoring
- Automated quarantine

**Results**:
- 100% encrypted wireless traffic
- Zero patient data breaches
- 50% reduction in IT tickets
- Improved clinician mobility

### Case Study 2: 5G Smart Factory

**Challenge**: Real-time automation, massive sensor deployment, ultra-reliability

**Private 5G Implementation**:
- Dedicated spectrum
- Edge computing nodes
- Network slicing for QoS
- Zero-trust architecture

**Network Slices**:
1. **Critical Control**: 1ms latency, 99.999% uptime
2. **Sensor Data**: Best effort, massive scale
3. **Video Analytics**: High bandwidth, edge processing
4. **Office IT**: Standard enterprise policies

**Outcomes**:
- 30% productivity increase
- Predictive maintenance enabled
- Real-time quality control
- Flexible production lines

### Case Study 3: Retail IoT Security

**Challenge**: 50,000 stores, diverse IoT devices, PCI compliance

**Threat Landscape**:
- Point-of-sale malware
- IoT botnets
- Data exfiltration
- Physical tampering

**Security Architecture**:
```
IoT Devices → Secure Gateway → Regional DC → Cloud
           ↓               ↓              ↓
     Local Rules    Threat Intel    Analytics
```

**Key Technologies**:
- LoRaWAN for sensors
- LTE backup connectivity
- Edge security gateways
- Behavioral analytics

**Lessons Learned**:
1. Default passwords = immediate compromise
2. Segmentation critical for containment
3. Visibility into all devices essential
4. Update mechanisms must be built-in

### Case Study 4: Municipal Wi-Fi Security

**Challenge**: City-wide coverage, public safety integration, citizen privacy

**Hybrid Architecture**:
- Public Wi-Fi (limited bandwidth)
- Public Safety Network (priority)
- IoT sensor network (dedicated)
- Municipal operations (secured)

**Security Implementation**:
- Captive portal with terms
- Traffic isolation
- DDoS protection
- Content filtering

**Privacy Protections**:
- No deep packet inspection
- Anonymized analytics
- Data retention limits
- Transparency reports

### Implementation Best Practices

**Planning Phase**:
✓ Comprehensive site survey
✓ Capacity planning
✓ Security architecture review
✓ Compliance requirements

**Deployment Phase**:
✓ Staged rollout
✓ Pilot testing
✓ User training
✓ Monitoring setup

**Operational Phase**:
✓ Regular security assessments
✓ Firmware updates
✓ Performance optimization
✓ Incident response procedures

### Lessons from the Field

**Common Mistakes**:
❌ Underestimating IoT scale
❌ Ignoring legacy systems
❌ Weak change control
❌ No monitoring strategy

**Success Factors**:
✅ Executive sponsorship
✅ Phased approach
✅ User education
✅ Continuous improvement"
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
                    'markdown' => "## Summary: Network Technologies

### Key Takeaways

You've mastered the complex landscape of wireless, mobile, and emerging network technologies. From securing traditional Wi-Fi to protecting next-generation IoT deployments, you now understand the unique challenges and solutions for diverse network environments.

#### 🎯 **Core Competencies Achieved**

**Wireless Security**
- Wi-Fi standards evolution (WEP → WPA → WPA2 → WPA3)
- Enterprise authentication with 802.1X and EAP
- Wireless attacks and countermeasures
- Controller-based architectures

**Mobile Technologies**
- Cellular network generations (2G → 5G)
- Mobile security protocols and vulnerabilities
- IMSI catchers and signaling exploits
- Enterprise mobility management

**Emerging Networks**
- IoT architectures and protocols
- LPWAN technologies (LoRaWAN, NB-IoT)
- Edge computing security
- Industrial IoT considerations

### 📋 **Technology Security Matrix**

| Technology | Primary Risks | Key Defenses | Complexity |
|------------|--------------|--------------|------------|
| **Wi-Fi** | Eavesdropping, Rogue APs | WPA3, 802.1X, WIPS | Medium |
| **Cellular** | IMSI catchers, SS7 | 5G SUCI, VPN | High |
| **IoT** | Default creds, No updates | Segmentation, Gateway security | High |
| **LPWAN** | Limited crypto, Physical | AES-128, Monitoring | Medium |
| **Bluetooth** | Short range exploits | Pairing controls, Updates | Low |

### 🚀 **Implementation Roadmap**

**Immediate Actions**:
1. Audit current wireless security standards
2. Disable WPS and upgrade to WPA3
3. Implement 802.1X for enterprise
4. Segment IoT devices immediately

**Short-term Goals**:
1. Deploy wireless IPS/IDS
2. Implement certificate-based auth
3. Create IoT device inventory
4. Establish mobile device policy

**Long-term Strategy**:
1. Zero-trust wireless architecture
2. Private 5G evaluation
3. Edge computing security
4. Quantum-safe planning

### 💡 **Critical Security Principles**

**For Wireless Networks**:
- Always use the latest security standard available
- Enterprise environments require 802.1X
- Monitor for rogues and evil twins
- Physical security matters

**For Mobile Networks**:
- Assume cellular is interceptable
- Use VPN for sensitive data
- Implement MDM for enterprise
- Plan for 5G transition

**For IoT/Emerging**:
- Security by design, not afterthought
- Assume devices will be compromised
- Segment and monitor everything
- Plan for 20-year lifecycles

### 🔍 **Future Considerations**

**Emerging Threats**:
- AI-powered wireless attacks
- Quantum computing impact
- Supply chain compromises
- Nation-state targeting

**Technology Trends**:
- Wi-Fi 7 (802.11be) development
- 6G research beginning
- Satellite IoT networks
- Convergence acceleration

### 📚 **Your Network Technology Security Toolkit**

✅ **Assessment**: Regular wireless surveys and IoT discovery
✅ **Protection**: Latest standards, strong authentication, encryption
✅ **Detection**: WIPS, anomaly detection, behavioral analysis
✅ **Response**: Automated containment, forensics capability
✅ **Recovery**: Backup connectivity, incident procedures

Remember: The expansion of wireless and IoT technologies exponentially increases attack surface. Every new connected device is a potential entry point. Success requires continuous vigilance, regular updates, and a security-first mindset.

By mastering these network technologies, you're equipped to:
- Secure any wireless environment
- Protect mobile communications
- Enable IoT innovation safely
- Build resilient network architectures

The future is wireless, mobile, and connected. You now have the knowledge to make it secure."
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
                $this->command->error("❌ Failed to insert block " . ($index + 1) . ": " . $e->getMessage());
            }
        }
        
        $this->command->info("✓ D4L3 Network Technologies seeding completed successfully!");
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
                    'Master wireless network security standards and protocols',
                    'Implement enterprise wireless authentication and encryption',
                    'Analyze mobile network architectures and vulnerabilities',
                    'Secure IoT and emerging network technologies',
                    'Design comprehensive wireless security architectures',
                    'Respond to wireless-specific threats and attacks'
                ],
                'prerequisites' => [
                    'Understanding of basic networking concepts',
                    'Knowledge of authentication and encryption',
                    'Familiarity with network protocols'
                ],
                'difficulty_levels' => ['beginner', 'intermediate', 'advanced']
            ]),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        
        return DB::table('study_notes')->insertGetId($studyNoteData, 'study_note_id');
    }
}