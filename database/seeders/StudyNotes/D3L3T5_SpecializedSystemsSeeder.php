<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D3L3T5_SpecializedSystemsSeeder extends Seeder
{
    /**
     * Domain 3, Lesson 5, Topic 4: Edge, Embedded & IoT Systems Vulnerabilities
     * (Edge computing systems, Embedded systems, IoT devices)
     *
     * Enhanced version covering vulnerability assessment and mitigation
     * for edge computing, embedded devices, and Internet of Things ecosystems.
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 3, Lesson 3: Specialized Systems Vulnerabilities...');

        // Find the topic by code - Specialized Systems covers Embedded, IoT, Edge, and ICS
        // We'll use IoT-Systems as the primary topic for this comprehensive seeder
        $topicId = $this->getTopicIdByCode('IoT Systems');
        if (! $topicId) {
            $this->command->error('❌ Topic IoT Systems not found. Please run CISSPSeeder first.');

            return;
        }

        // Create study note
        $studyNoteId = $this->createStudyNote(
            $topicId,
            'Edge, Embedded & IoT Systems Vulnerabilities: Distributed Computing Security',
            'Master vulnerability assessment and mitigation strategies for edge computing infrastructure, embedded device security, and Internet of Things ecosystem protection.'
        );

        // Study Note Blocks
        $studyNoteBlocks = [
            // Introduction: Introduction to Edge, Embedded & IoT Architectures
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '# Edge, Embedded & IoT Systems Vulnerabilities

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Foundational Goals:**
- **Define** edge computing architectures and their distributed security challenges
- **Identify** embedded system constraints and their security implications
- **Understand** IoT ecosystem components and interconnection vulnerabilities

🌐 **Edge Computing Goals:**
- **Assess** edge infrastructure vulnerabilities and distributed attack surfaces
- **Analyze** edge-to-cloud communication security and data sovereignty
- **Evaluate** latency-sensitive security controls and real-time protection

🔧 **Embedded Systems Goals:**
- **Assess** hardware security vulnerabilities and physical attack vectors
- **Analyze** firmware security and update mechanisms
- **Design** secure embedded architectures with resource constraints

📱 **IoT Ecosystem Goals:**
- **Assess** device-level vulnerabilities and communication protocols
- **Evaluate** IoT platform security and device management systems
- **Create** comprehensive IoT security frameworks and lifecycle management

---

## Edge, Embedded & IoT Computing Landscape

### 🌐 Computing Paradigm Evolution

**Traditional Computing Model:**
```
┌─────────────┐    ┌─────────────┐    ┌─────────────┐
│   Device    │───►│    Cloud    │◄───│   Device    │
│  (Client)   │    │(Processing) │    │  (Client)   │
│             │    │             │    │             │
└─────────────┘    └─────────────┘    └─────────────┘
```

**Modern Edge-Enabled Architecture:**
```
┌─────────────┐    ┌─────────────┐    ┌─────────────┐
│   IoT       │───►│    Edge     │───►│    Cloud    │
│  Devices    │    │ Computing   │    │ Data Center │
│             │    │             │    │             │
├─────────────┤    ├─────────────┤    ├─────────────┤
│ Embedded    │    │ Local       │    │ Global      │
│ Processors  │    │ Processing  │    │ Analytics   │
│ Sensors     │    │ Storage     │    │ AI/ML       │
│ Actuators   │    │ Caching     │    │ Archiving   │
└─────────────┘    └─────────────┘    └─────────────┘
```

### 📊 Architecture Comparison and Security Implications

| Aspect | Cloud Computing | Edge Computing | Embedded Systems | IoT Devices |
|--------|----------------|----------------|------------------|-------------|
| **Processing** | Centralized | Distributed | Local/Dedicated | Limited/Specialized |
| **Connectivity** | High bandwidth | Variable bandwidth | Often offline | Intermittent/Low power |
| **Update Mechanism** | Real-time | Batch/Scheduled | Manual/Rare | OTA/Managed |
| **Attack Surface** | Network-focused | Multi-point | Physical+Digital | Device+Protocol |
| **Security Model** | Perimeter-based | Zero-trust | Hardware-rooted | Device+Platform |
| **Data Sensitivity** | Centralized risk | Distributed risk | Local risk | Aggregate risk |

### 🚨 Unique Security Challenge Categories

**1. Physical Access and Tampering:**
- **Device accessibility**: Many devices deployed in unsecured locations
- **Hardware attacks**: Direct access to circuits, memory, and communications
- **Supply chain security**: Manufacturing and distribution vulnerabilities
- **Environmental exposure**: Weather, power, and physical damage risks

**2. Resource Constraints:**
- **Limited processing power**: Insufficient resources for complex security algorithms
- **Memory limitations**: Restricted space for security software and data
- **Power constraints**: Battery life vs. security overhead trade-offs
- **Cost pressures**: Security features vs. manufacturing cost optimization

**3. Scale and Management Complexity:**
- **Massive deployment**: Millions of devices with diverse configurations
- **Heterogeneous ecosystems**: Multiple vendors, protocols, and standards
- **Lifecycle management**: Long deployment cycles with infrequent updates
- **Legacy integration**: Mixing old and new systems with varying security capabilities

### 💡 Key Security Principles for Distributed Computing

**Defense in Depth for Distributed Systems:**
- **Device-level security**: Hardware security modules, secure boot
- **Communication security**: Encrypted protocols, certificate management
- **Platform security**: Edge orchestration, device management
- **Data security**: Encryption at rest and in transit, privacy protection

**Zero Trust for IoT:**
- **Device identity**: Cryptographic device identification and authentication
- **Least privilege**: Minimal access rights for each device and service
- **Continuous verification**: Ongoing device health and security monitoring
- **Micro-segmentation**: Network isolation for device categories and functions

---',
                ]),
                'sort_order' => 1,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 2: Edge Computing Security Vulnerabilities
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Edge Computing Infrastructure Vulnerabilities

### 🌐 Edge Computing Architecture and Attack Surface

**Edge Computing Stack:**
```
┌─────────────────────────────────────────────────────────┐
│                 Edge Applications                       │ ← Application vulnerabilities
├─────────────────────────────────────────────────────────┤
│              Edge Orchestration                         │ ← Management vulnerabilities
├─────────────────────────────────────────────────────────┤
│            Edge Computing Platform                      │ ← Platform vulnerabilities
├─────────────────────────────────────────────────────────┤
│         Edge Infrastructure (Compute/Storage)           │ ← Infrastructure vulnerabilities
├─────────────────────────────────────────────────────────┤
│               Network Connectivity                      │ ← Communication vulnerabilities
└─────────────────────────────────────────────────────────┘
```

### 🎯 Critical Edge Computing Vulnerabilities

#### 1. **Distributed Infrastructure Vulnerabilities**

**Edge Node Security Issues:**
- **Physical security**: Edge nodes in unsecured locations vulnerable to tampering
- **Resource constraints**: Limited security capabilities compared to data centers
- **Local access risks**: Privileged access to edge infrastructure
- **Environmental threats**: Power failures, environmental damage affecting security

**Edge-to-Cloud Communication:**
- **Network segmentation**: Insecure connections between edge and cloud environments
- **Data sovereignty**: Cross-border data transfer and regulatory compliance
- **Latency attacks**: Exploiting real-time requirements to bypass security controls
- **Protocol vulnerabilities**: Weaknesses in edge-specific communication protocols

#### 2. **Edge Orchestration and Management Vulnerabilities**

**Kubernetes at the Edge:**
- **Cluster federation**: Security challenges in multi-cluster edge deployments
- **Resource scheduling**: Security implications of constrained resource allocation
- **Network policies**: Complex networking in distributed edge environments
- **Certificate management**: PKI challenges across geographically distributed nodes

**Edge Device Management:**
- **Device enrollment**: Insecure device onboarding and provisioning
- **Configuration management**: Drift and inconsistencies across edge locations
- **Update deployment**: Challenges in coordinating updates across distributed infrastructure
- **Monitoring gaps**: Limited visibility into distributed edge operations

#### 3. **Application-Level Edge Vulnerabilities**

**Edge Application Security:**
- **API security**: Exposing APIs at edge locations with limited security controls
- **Data residency**: Sensitive data processing at less secure edge locations
- **Local storage**: Data persistence on edge devices with limited encryption
- **Application isolation**: Multi-tenancy security in edge environments

**Real-Time Processing Vulnerabilities:**
- **Time-sensitive operations**: Security controls that cannot introduce latency
- **Stream processing**: Vulnerabilities in real-time data processing pipelines
- **Event correlation**: Security event analysis across distributed edge nodes
- **Failover security**: Maintaining security during edge node failures

### 🛡️ Edge Computing Security Architecture

#### **Edge Security Framework**

**Multi-Layer Edge Security:**
```
┌─────────────────────────────────────────────────────────┐
│            Cloud Security Controls                      │
├─────────────────────────────────────────────────────────┤
│              Edge Gateway Security                      │ ← Network security
├─────────────────────────────────────────────────────────┤
│               Edge Node Security                        │ ← Platform security
├─────────────────────────────────────────────────────────┤
│             Edge Device Security                        │ ← Device security
└─────────────────────────────────────────────────────────┘
```

**Edge Identity and Access Management:**
- **Device certificates**: PKI-based device authentication and encryption
- **Service mesh**: mTLS for secure service-to-service communication
- **API gateways**: Centralized authentication and authorization at edge
- **Zero trust networking**: Continuous verification of all edge communications

#### **Edge Data Protection**

**Data Classification and Handling:**
- **Data sovereignty**: Keeping sensitive data within geographic boundaries
- **Edge encryption**: Strong encryption for data at rest and in transit
- **Data minimization**: Processing only necessary data at edge locations
- **Secure deletion**: Proper data sanitization when edge storage is recycled

**Privacy-Preserving Edge Computing:**
- **Federated learning**: Training ML models without centralizing data
- **Differential privacy**: Adding noise to protect individual privacy
- **Homomorphic encryption**: Computing on encrypted data at edge
- **Secure multi-party computation**: Collaborative computing without data sharing

### 🔧 Edge Computing Security Implementation

#### **Edge Infrastructure Hardening**

**Secure Edge Deployment:**
```yaml
# Edge Node Security Configuration
apiVersion: v1
kind: ConfigMap
metadata:
  name: edge-security-config
data:
  security-policy: |
    edge:
      encryption:
        data_at_rest: AES-256
        data_in_transit: TLS-1.3
      authentication:
        device_certificates: required
        mutual_tls: enabled
      monitoring:
        security_events: enabled
        anomaly_detection: enabled
      network:
        segmentation: enabled
        firewall: enabled
```

**Edge Network Security:**
- **VPN tunnels**: Secure connectivity between edge and cloud
- **Network segmentation**: Isolating edge networks from corporate networks
- **Intrusion detection**: Monitoring for suspicious network activity
- **DDoS protection**: Protecting edge infrastructure from denial of service

#### **Edge Application Security**

**Secure Edge Development:**
- **Container security**: Securing containerized applications at edge
- **API security**: Rate limiting, authentication, and encryption for edge APIs
- **Code signing**: Ensuring integrity of edge application deployments
- **Runtime protection**: Monitoring and protecting running edge applications

**Edge DevSecOps:**
- **Security scanning**: Automated security testing of edge applications
- **Policy as code**: Enforcing security policies through automation
- **Continuous monitoring**: Real-time security monitoring of edge deployments
- **Incident response**: Coordinated response for edge security incidents

### 💡 Edge Computing Security Best Practices

**Design Principles:**
- **Assume breach**: Design edge systems assuming they will be compromised
- **Minimize attack surface**: Reduce unnecessary services and interfaces
- **Defense in depth**: Multiple layers of security controls
- **Fail secure**: Ensure systems fail to a secure state

**Operational Security:**
- **Regular updates**: Coordinated patching across distributed edge infrastructure
- **Security monitoring**: Centralized monitoring with edge-local analysis
- **Incident response**: Rapid response capabilities for edge security events
- **Compliance**: Meeting regulatory requirements across edge deployments

---',
                ]),
                'sort_order' => 2,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 3: Embedded Systems Security Vulnerabilities
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Embedded Systems Security Vulnerabilities

### 🔧 Embedded Systems Architecture and Constraints

**Embedded System Components:**
```
┌─────────────────────────────────────────────────────────┐
│              Application Software                       │ ← Software vulnerabilities
├─────────────────────────────────────────────────────────┤
│              Operating System/RTOS                      │ ← OS vulnerabilities
├─────────────────────────────────────────────────────────┤
│                 Firmware/BIOS                          │ ← Firmware vulnerabilities
├─────────────────────────────────────────────────────────┤
│               Hardware Platform                         │ ← Hardware vulnerabilities
├─────────────────────────────────────────────────────────┤
│            Physical Interfaces                          │ ← Physical access
└─────────────────────────────────────────────────────────┘
```

### 🎯 Critical Embedded System Vulnerabilities

#### 1. **Hardware-Level Vulnerabilities**

**Physical Security Weaknesses:**
- **Side-channel attacks**: Power analysis, electromagnetic radiation, timing attacks
- **Fault injection**: Voltage glitching, clock manipulation, laser attacks
- **Hardware trojans**: Malicious circuits inserted during manufacturing
- **Physical tampering**: Chip decapping, wire probing, memory extraction

**Hardware Design Flaws:**
- **Debug interfaces**: JTAG, UART, and other debug ports left accessible
- **Secure boot bypass**: Vulnerabilities in hardware root of trust
- **Memory protection**: Insufficient memory management unit (MMU) protections
- **Cryptographic implementations**: Weak or flawed hardware crypto modules

#### 2. **Firmware and Software Vulnerabilities**

**Firmware Security Issues:**
- **Insecure boot process**: Lack of verified boot chain from hardware to OS
- **Firmware updates**: Unencrypted, unsigned, or poorly authenticated updates
- **Default credentials**: Hard-coded passwords and default authentication
- **Buffer overflows**: Memory corruption in firmware and embedded software

**Real-Time Operating System (RTOS) Vulnerabilities:**
- **Task isolation**: Insufficient separation between tasks and processes
- **Interrupt handling**: Vulnerabilities in interrupt service routines
- **Memory management**: Weak memory protection and privilege separation
- **Network stack**: Vulnerabilities in embedded TCP/IP implementations

#### 3. **Communication and Interface Vulnerabilities**

**Wireless Communication Security:**
- **Protocol vulnerabilities**: Weaknesses in WiFi, Bluetooth, Zigbee, LoRaWAN
- **Key management**: Poor cryptographic key generation and management
- **Eavesdropping**: Unencrypted or weakly encrypted communications
- **Replay attacks**: Lack of proper message freshness and nonce handling

**Wired Interface Security:**
- **Serial interfaces**: Unsecured UART, SPI, I2C communications
- **USB vulnerabilities**: USB device spoofing and malicious payloads
- **Ethernet security**: Unencrypted network communications
- **CAN bus attacks**: Automotive and industrial control system vulnerabilities

### 🛡️ Embedded Systems Security Architecture

#### **Hardware Security Foundation**

**Hardware Security Modules (HSM):**
- **Root of trust**: Hardware-based security anchor
- **Secure key storage**: Tamper-resistant cryptographic key protection
- **Hardware random number generation**: True random number generators
- **Authenticated boot**: Hardware-verified boot process

**Trusted Execution Environments (TEE):**
```
┌─────────────────────────────────────────────────────────┐
│              Normal World                               │
│        (General OS and Applications)                    │
├─────────────────────────────────────────────────────────┤
│               Secure World                              │
│         (Trusted Applications)                          │
├─────────────────────────────────────────────────────────┤
│            Hardware Security                            │
│        (TrustZone, Secure Elements)                     │
└─────────────────────────────────────────────────────────┘
```

#### **Secure Software Development**

**Secure Coding for Embedded Systems:**
- **Memory safety**: Bounds checking, stack protection, heap protection
- **Input validation**: Comprehensive validation of all inputs
- **Error handling**: Secure error handling without information disclosure
- **Cryptographic implementation**: Proper use of cryptographic libraries

**Embedded Security Testing:**
- **Static analysis**: Code analysis for security vulnerabilities
- **Dynamic testing**: Runtime analysis and penetration testing
- **Hardware testing**: Physical security testing and side-channel analysis
- **Fuzzing**: Input fuzzing for protocol and interface testing

### 🔧 Embedded Systems Security Implementation

#### **Secure Boot and Update Mechanisms**

**Verified Boot Process:**
```
Hardware Root of Trust
         ↓
   Bootloader Verification
         ↓
    Kernel Verification
         ↓
  Application Verification
         ↓
    Runtime Protection
```

**Secure Update Framework:**
- **Signed updates**: Digital signatures for firmware integrity
- **Encrypted channels**: Secure delivery of updates
- **Rollback protection**: Preventing downgrade to vulnerable versions
- **Atomic updates**: All-or-nothing update mechanisms

#### **Runtime Security Controls**

**Memory Protection:**
- **Stack canaries**: Detection of stack buffer overflows
- **Address space layout randomization (ASLR)**: Memory layout randomization
- **Data execution prevention (DEP)**: Preventing code execution from data
- **Control flow integrity (CFI)**: Protecting program control flow

**Embedded Monitoring and Response:**
- **Intrusion detection**: Monitoring for abnormal system behavior
- **Fail-safe mechanisms**: Secure system shutdown on security violations
- **Audit logging**: Security event logging within resource constraints
- **Remote attestation**: Verifying system integrity from external systems

### 💡 Embedded Systems Security Best Practices

**Security by Design:**
- **Threat modeling**: Systematic analysis of embedded system threats
- **Minimal attack surface**: Removing unnecessary features and interfaces
- **Defense in depth**: Multiple layers of security controls
- **Secure defaults**: Shipping with secure default configurations

**Lifecycle Security:**
- **Secure manufacturing**: Supply chain security and secure production
- **Field deployment**: Secure device provisioning and configuration
- **Operational security**: Ongoing monitoring and maintenance
- **End-of-life**: Secure decommissioning and data sanitization

**Resource-Constrained Security:**
- **Lightweight cryptography**: Efficient cryptographic algorithms for embedded systems
- **Power-aware security**: Balancing security and power consumption
- **Performance optimization**: Minimizing security overhead
- **Scalable security**: Security solutions that work across device capabilities

---',
                ]),
                'sort_order' => 3,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 4: Internet of Things (IoT) Ecosystem Vulnerabilities
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Internet of Things (IoT) Ecosystem Vulnerabilities

### 📱 IoT Ecosystem Architecture and Attack Surface

**Complete IoT Architecture:**
```
┌─────────────────────────────────────────────────────────┐
│              Cloud Analytics & AI                       │ ← Cloud vulnerabilities
├─────────────────────────────────────────────────────────┤
│               IoT Platform & APIs                       │ ← Platform vulnerabilities
├─────────────────────────────────────────────────────────┤
│              Connectivity Layer                         │ ← Protocol vulnerabilities
├─────────────────────────────────────────────────────────┤
│            Gateways & Edge Processing                   │ ← Gateway vulnerabilities
├─────────────────────────────────────────────────────────┤
│                IoT Devices                              │ ← Device vulnerabilities
└─────────────────────────────────────────────────────────┘
```

### 🎯 Critical IoT Ecosystem Vulnerabilities

#### 1. **Device-Level IoT Vulnerabilities**

**IoT Device Security Weaknesses:**
- **Weak authentication**: Default passwords, shared credentials across devices
- **Insecure communication**: Unencrypted data transmission
- **Insecure software/firmware**: Vulnerable operating systems and applications
- **Insufficient logging**: Poor audit trail for security events

**IoT Device Management Issues:**
- **Insecure default settings**: Shipping with insecure default configurations
- **Lack of update mechanisms**: No secure method for firmware updates
- **Use of insecure components**: Third-party components with known vulnerabilities
- **Physical security**: Devices deployed in unsecured environments

#### 2. **Communication Protocol Vulnerabilities**

**IoT Protocol Security Issues:**
- **MQTT vulnerabilities**: Message queuing protocol security weaknesses
- **CoAP attacks**: Constrained Application Protocol security flaws
- **Zigbee security**: Mesh networking protocol vulnerabilities
- **LoRaWAN weaknesses**: Low-power wide-area network security issues

**Wireless Communication Risks:**
- **WiFi security**: WPA/WPA2 vulnerabilities and misconfigurations
- **Bluetooth attacks**: Classic and Low Energy Bluetooth security flaws
- **Cellular security**: 4G/5G security vulnerabilities
- **Satellite communication**: VSAT and satellite internet security risks

#### 3. **IoT Platform and Cloud Vulnerabilities**

**IoT Platform Security Issues:**
- **Insecure APIs**: Vulnerable application programming interfaces
- **Poor access control**: Inadequate authentication and authorization
- **Data storage**: Insecure cloud storage of IoT data
- **Third-party integrations**: Security risks from external service integrations

**IoT Data Security:**
- **Data privacy**: Personal and sensitive data exposure
- **Data integrity**: Ensuring IoT data hasn't been tampered with
- **Data retention**: Inappropriate storage and retention of IoT data
- **Cross-border data**: International data transfer and sovereignty issues

### 🛡️ IoT Security Architecture Framework

#### **Device Security Foundation**

**IoT Device Identity and Trust:**
```
Device Certificate
       ↓
Device Authentication
       ↓
Platform Registration
       ↓
Secure Communication
       ↓
Data Protection
```

**IoT Security Controls:**
- **Hardware security**: Secure elements and trusted platform modules
- **Secure boot**: Verified boot process from hardware to application
- **Device attestation**: Cryptographic proof of device integrity
- **Secure communication**: End-to-end encryption and authentication

#### **IoT Network Security**

**Network Segmentation for IoT:**
- **Device segmentation**: Isolating IoT devices from corporate networks
- **Protocol filtering**: Allowing only necessary communication protocols
- **Traffic monitoring**: Deep packet inspection for IoT communications
- **Anomaly detection**: Identifying unusual IoT device behavior

**IoT Gateway Security:**
- **Protocol translation**: Secure bridging between IoT and enterprise protocols
- **Local processing**: Edge analytics with privacy protection
- **Device management**: Secure provisioning and configuration of IoT devices
- **Security aggregation**: Collecting and forwarding security events

### 🔧 IoT Security Implementation

#### **Secure IoT Development Lifecycle**

**IoT Security by Design:**
```python
# Secure IoT Device Configuration Example
import ssl
import hashlib
import cryptography
from cryptography.hazmat.primitives import hashes
from cryptography.hazmat.primitives.asymmetric import rsa
from cryptography.hazmat.primitives.serialization import Encoding, PublicFormat

class SecureIoTDevice:
    def __init__(self, device_id, private_key):
        self.device_id = device_id
        self.private_key = private_key
        self.session_key = None
        
    def authenticate_to_platform(self, platform_url):
        # Device certificate-based authentication
        context = ssl.create_default_context(ssl.Purpose.SERVER_AUTH)
        context.load_cert_chain('device_cert.pem', 'device_key.pem')
        
        # Establish secure connection
        with socket.create_connection((platform_url, 8883)) as sock:
            with context.wrap_socket(sock, server_hostname=platform_url) as ssock:
                # Send device identity and capabilities
                device_info = {
                    'device_id': self.device_id,
                    'capabilities': ['temperature', 'humidity'],
                    'security_version': '1.2'
                }
                ssock.send(json.dumps(device_info).encode())
                
    def secure_sensor_reading(self, sensor_data):
        # Add timestamp and device signature
        timestamp = int(time.time())
        message = str(sensor_data) + ':' + str(timestamp) + ':' + str(self.device_id)
        signature = self.private_key.sign(
            message.encode(),
            padding.PSS(
                mgf=padding.MGF1(hashes.SHA256()),
                salt_length=padding.PSS.MAX_LENGTH
            ),
            hashes.SHA256()
        )
        
        return {
            'data': sensor_data,
            'timestamp': timestamp,
            'device_id': self.device_id,
            'signature': signature.hex()
        }
```

#### **IoT Platform Security**

**Secure IoT Platform Architecture:**
- **API security**: OAuth 2.0, rate limiting, input validation
- **Device management**: Secure device onboarding and lifecycle management
- **Data processing**: Secure analytics and machine learning pipelines
- **Integration security**: Secure third-party service integrations

**IoT Monitoring and Analytics:**
- **Security dashboards**: Real-time visibility into IoT security posture
- **Threat intelligence**: Integration with external threat feeds
- **Behavioral analytics**: Machine learning for anomaly detection
- **Incident response**: Automated response to IoT security events

### 🔍 IoT Security Assessment and Testing

#### **IoT Penetration Testing**

**Device-Level Testing:**
- **Firmware analysis**: Reverse engineering and vulnerability analysis
- **Hardware testing**: Side-channel attacks and physical tampering
- **Protocol testing**: Communication protocol security assessment
- **Radio frequency testing**: Wireless communication security testing

**Platform-Level Testing:**
- **API testing**: REST API security assessment
- **Web application testing**: IoT dashboard and portal security
- **Cloud security**: Infrastructure and data security assessment
- **Integration testing**: Third-party service security evaluation

#### **IoT Security Compliance**

**Regulatory Requirements:**
- **GDPR compliance**: Privacy protection for IoT data
- **Sector-specific regulations**: Healthcare (HIPAA), automotive, industrial
- **Cybersecurity frameworks**: NIST, ISO 27001, IEC 62443
- **Regional regulations**: Country-specific IoT security requirements

### 💡 IoT Security Best Practices

**OWASP IoT Top 10:**
```
1. Weak, Guessable, or Hardcoded Passwords
2. Insecure Network Services
3. Insecure Ecosystem Interfaces
4. Lack of Secure Update Mechanism
5. Use of Insecure or Outdated Components
6. Insufficient Privacy Protection
7. Insecure Data Transfer and Storage
8. Lack of Device Management
9. Insecure Default Settings
10. Lack of Physical Hardening
```

**IoT Security Framework:**
- **Security by design**: Building security into IoT from the beginning
- **Lifecycle security**: Security throughout device and platform lifecycle
- **Privacy by design**: Protecting user privacy in IoT deployments
- **Continuous monitoring**: Ongoing security monitoring and improvement

**Operational IoT Security:**
- **Asset inventory**: Maintaining accurate inventory of IoT devices
- **Patch management**: Coordinated updating of IoT devices and platforms
- **Incident response**: Rapid response to IoT security incidents
- **Security awareness**: Training for IoT security best practices

---",
                ]),
                'sort_order' => 4,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 5: Integration and Distributed Systems Security Summary
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Edge, Embedded & IoT Security Integration

### 🔗 Cross-System Vulnerability Patterns

#### **Common Attack Scenarios Across Distributed Systems**

**Scenario 1: IoT-to-Edge-to-Cloud Compromise**
```
1. IoT Device Compromise → Weak Authentication
   ↓
2. Lateral Movement → Edge Gateway Access
   ↓
3. Edge Infrastructure → Cloud Platform Access
   ↓
4. Data Exfiltration → Enterprise Network
   ↓
5. Advanced Persistent Threat → Long-term Access
```

**Scenario 2: Supply Chain Attack Vector**
```
1. Manufacturing Compromise → Hardware Trojans
   ↓
2. Firmware Backdoors → Embedded System Access
   ↓
3. Update Mechanism Abuse → Widespread Deployment
   ↓
4. Network Propagation → Cross-device Infections
   ↓
5. Ecosystem Compromise → Platform and Cloud Access
```

#### **Shared Vulnerability Categories**

**Physical Security Challenges:**
- **Uncontrolled environments**: Devices deployed in accessible locations
- **Tamper resistance**: Limited physical protection capabilities
- **Environmental exposure**: Weather, power, and physical damage risks
- **Supply chain integrity**: Manufacturing and distribution security

**Resource and Scale Constraints:**
- **Processing limitations**: Insufficient resources for complex security
- **Memory constraints**: Limited space for security mechanisms
- **Power limitations**: Battery life vs. security trade-offs
- **Cost pressures**: Security features vs. economic constraints

### 🛡️ Unified Security Architecture for Distributed Systems

#### **Defense in Depth for Distributed Computing**

**Layer 1: Device and Hardware Security**
```
Hardware Security Modules → Secure Boot → Trusted Execution
        ↓                      ↓              ↓
   Root of Trust         Verified Chain    Isolation
```

**Layer 2: Communication and Protocol Security**
```
Device Authentication → Encrypted Transport → Message Integrity
         ↓                       ↓                    ↓
    Certificate-based          TLS/DTLS           Digital Signatures
```

**Layer 3: Platform and Infrastructure Security**
```
Edge Security → Gateway Security → Cloud Security
      ↓               ↓                 ↓
 Local Processing  Protocol Bridge   Global Analytics
```

**Layer 4: Data and Application Security**
```
Data Classification → Privacy Protection → Access Control
         ↓                    ↓                 ↓
   Sensitivity Labels    Anonymization        RBAC/ABAC
```

#### **Zero Trust Implementation for Distributed Systems**

**Identity-Centric Security:**
- **Device identity**: Cryptographic device certificates and attestation
- **User identity**: Strong authentication across all access points
- **Service identity**: Secure service-to-service authentication
- **Data identity**: Classification and protection based on sensitivity

**Policy-Driven Access:**
- **Device policies**: Granular control over device capabilities and access
- **Communication policies**: Network micro-segmentation and traffic filtering
- **Data policies**: Privacy and protection policies for data processing
- **Platform policies**: Governance for edge and cloud resource access

### 🔧 Comprehensive Security Framework Implementation

#### **Integrated Security Monitoring**

**Multi-Layer Visibility:**
```
┌─────────────────────────────────────────────────────────┐
│              Global Security Operations                 │
├─────────────────────────────────────────────────────────┤
│  Cloud SOC │ Edge Monitoring │ Device Telemetry │ SIEM │
├─────────────────────────────────────────────────────────┤
│              Security Event Correlation                 │
├─────────────────────────────────────────────────────────┤
│         Edge, Embedded, and IoT Environments            │
└─────────────────────────────────────────────────────────┘
```

**Distributed Threat Detection:**
- **Edge analytics**: Local threat detection and response
- **Device monitoring**: Hardware and software integrity monitoring
- **Communication analysis**: Protocol and traffic anomaly detection
- **Cloud correlation**: Global threat intelligence and pattern analysis

#### **Automated Security Management**

**DevSecOps for Distributed Systems:**
- **Secure development**: Security testing throughout development lifecycle
- **Automated deployment**: Secure configuration management and deployment
- **Continuous monitoring**: Real-time security monitoring and alerting
- **Incident response**: Coordinated response across distributed infrastructure

**Security Orchestration:**
- **Policy management**: Centralized policy definition and distribution
- **Update coordination**: Synchronized security updates across systems
- **Compliance automation**: Automated compliance monitoring and reporting
- **Risk management**: Continuous risk assessment and mitigation

### 📊 Security Maturity for Distributed Systems

#### **Maturity Assessment Framework**

**Level 1: Basic Security (Reactive)**
- ✅ Basic device authentication and encryption
- ✅ Manual security monitoring and incident response
- ✅ Periodic security assessments and updates
- ✅ Basic compliance with regulatory requirements

**Level 2: Managed Security (Proactive)**
- ✅ Automated security monitoring and alerting
- ✅ Coordinated patch management across systems
- ✅ Security orchestration and policy automation
- ✅ Regular penetration testing and vulnerability assessment

**Level 3: Advanced Security (Predictive)**
- ✅ AI/ML-powered threat detection and response
- ✅ Behavioral analytics and anomaly detection
- ✅ Automated security remediation and self-healing
- ✅ Advanced threat hunting and intelligence integration

**Level 4: Optimized Security (Adaptive)**
- ✅ Predictive security and threat prevention
- ✅ Autonomous security decision making
- ✅ Self-adaptive security policies and controls
- ✅ Continuous security optimization and improvement

### 🎯 Summary: Edge, Embedded & IoT Security

**Key Takeaways:**

**Edge Computing Security:**
- ✅ Secure distributed infrastructure with limited physical security
- ✅ Implement zero trust networking for edge communications
- ✅ Balance real-time requirements with security controls
- ✅ Coordinate security across edge-to-cloud architecture

**Embedded Systems Security:**
- ✅ Build security into hardware and firmware from design phase
- ✅ Implement secure boot and verified update mechanisms
- ✅ Address physical security and side-channel attack risks
- ✅ Optimize security for resource-constrained environments

**IoT Ecosystem Security:**
- ✅ Secure entire IoT lifecycle from device to platform
- ✅ Implement device identity and authentication frameworks
- ✅ Address privacy and data protection across IoT deployments
- ✅ Monitor and respond to threats across massive device deployments

**Integrated Security:**
- ✅ Design comprehensive security for distributed computing environments
- ✅ Implement defense in depth across all system layers
- ✅ Coordinate security policies and incident response
- ✅ Balance security with performance and cost constraints

**Next Steps**: This understanding of edge, embedded, and IoT security prepares you for specialized and critical systems security, where these technologies are deployed in high-stakes environments with additional safety and reliability requirements.

---',
                ]),
                'sort_order' => 5,
                'difficulty_levels' => json_encode(['advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insert study note blocks
        foreach ($studyNoteBlocks as $index => $block) {
            try {
                DB::table('study_note_blocks')->insert($block);
                $this->command->info('✓ Inserted block '.($index + 1));
            } catch (\Exception $e) {
                $this->command->error('❌ Failed to insert block '.($index + 1).': '.$e->getMessage());
            }
        }

        $this->command->info('✓ D3L5T4 Edge, Embedded & IoT Systems Vulnerabilities seeding completed successfully!');
    }

    /**
     * Get topic ID by code
     */
    private function getTopicIdByCode(string $code): ?int
    {
        return DB::table('topics')->where('code', $code)->value('id');
    }

    /**
     * Create study note and return ID
     */
    private function createStudyNote(int $topicId, string $title, string $description): string
    {
        $studyNoteData = [
            'studynoteable_type' => 'App\\Models\\Topic',
            'studynoteable_id' => $topicId,
            'title' => $title,
            'content' => json_encode([
                'description' => $description,
                'learning_objectives' => [
                    'Assess edge computing infrastructure vulnerabilities and distributed security challenges',
                    'Evaluate embedded system hardware and firmware security risks',
                    'Analyze IoT device vulnerabilities and ecosystem security threats',
                    'Design integrated security architectures for distributed computing environments',
                    'Implement zero trust principles across edge, embedded, and IoT systems',
                    'Create comprehensive monitoring and response strategies for distributed systems',
                ],
                'prerequisites' => [
                    'Understanding of traditional infrastructure security',
                    'Knowledge of network security fundamentals',
                    'Familiarity with hardware security concepts',
                    'Basic understanding of cryptographic principles',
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
