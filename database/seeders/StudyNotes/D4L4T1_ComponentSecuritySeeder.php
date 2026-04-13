<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D4L4T1_ComponentSecuritySeeder extends Seeder
{
    /**
     * Domain 4, Lesson 4: Component Security
     * Study Notes Seeder
     * 
     * This seeder creates comprehensive study notes covering:
     * - Topic 1: Infrastructure & Endpoints
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 4, Lesson 4: Component Security...');
        
        // Find the lesson
        $lessonId = $this->getLessonIdByCode('component-security');
        if (!$lessonId) {
            $this->command->error('❌ Lesson component-security not found. Please run CISSPSeeder first.');
            return;
        }
        
        // Create study note for the lesson
        $studyNoteId = $this->createStudyNoteForLesson(
            $lessonId,
            'Component Security: Infrastructure and Endpoint Protection',
            'Master the security of network components from infrastructure operations to endpoint protection, including physical security, access control systems, and transmission media protection.'
        );
        
        $timestamp = now();
        
        // Study Note Blocks
        $studyNoteBlocks = [
            // Introduction: Infrastructure Operations (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 🏗️ Infrastructure Operations

### Power Infrastructure

**Redundant Power Systems** ⚡:

**1. Uninterruptible Power Supply (UPS)**
```
Utility Power → [UPS] → Critical Equipment
                  ↓
              Battery Bank
```
- **Types**: Standby, Line-interactive, Online
- **Runtime**: Typically 5-30 minutes
- **Purpose**: Bridge to generator power

**2. Generator Systems** 🔌
- **Automatic Transfer Switch (ATS)**: Switches to generator
- **Fuel Requirements**: 24-72 hour supply
- **Testing**: Monthly load tests required
- **Startup Time**: 10-60 seconds

**3. Dual Power Feeds** 🔀
```
Utility A → [ATS] → PDU A → Server PSU 1
                             ↕
Utility B → [ATS] → PDU B → Server PSU 2
```

**4. Power Distribution Units (PDUs)**
- **Metered PDUs**: Monitor power usage
- **Switched PDUs**: Remote outlet control
- **Monitored PDUs**: Environmental sensors
- **Intelligent PDUs**: Network management

### Warranty and Support Management

**Service Level Agreements (SLAs)** 📋:

| Level | Response Time | Resolution | Cost |
|-------|--------------|------------|------|
| Critical | 1-2 hours | 4 hours | $$$$$ |
| High | 4 hours | 8 hours | $$$$ |
| Medium | 8 hours | 24 hours | $$$ |
| Low | 24 hours | 72 hours | $$ |

**Support Considerations**:
1. **24x7 Support**: For critical infrastructure
2. **On-site Spares**: Reduce downtime
3. **Remote Hands**: Data center support
4. **Escalation Paths**: Clear procedures

### Maintenance Windows

**Planning Considerations**:
- Business impact assessment
- Redundancy verification
- Rollback procedures
- Communication plans

**Maintenance Types**:
```
Emergency → Immediate action required
Urgent → Within 24-48 hours
Scheduled → Planned weeks ahead
Routine → Regular intervals
```

### Environmental Monitoring

**Critical Metrics**:
- **Temperature**: 64-81°F (18-27°C)
- **Humidity**: 40-60% RH
- **Airflow**: Hot/cold aisle separation
- **Water Detection**: Under raised floors

**DCIM (Data Center Infrastructure Management)**:
- Real-time monitoring
- Capacity planning
- Energy efficiency
- Asset tracking"
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Network Access Control (NAC) (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 🚪 Network Access Control (NAC) Systems

### NAC Fundamentals

**What NAC Does**:
1. **Identify** - Who/what is connecting?
2. **Authenticate** - Verify identity
3. **Assess** - Check device health
4. **Authorize** - Grant appropriate access
5. **Monitor** - Continuous compliance

### NAC Architecture

**Components**:
```
[Endpoint] → [NAC Gateway] → [Policy Server] → [Network Access]
     ↓              ↓               ↓
Device Info    Enforcement    Decision Engine
```

**Deployment Models**:

**1. In-line NAC** (Physical):
```
Endpoint → NAC Appliance → Switch → Network
```
- Pros: Complete control
- Cons: Single point of failure

**2. Out-of-band NAC**:
```
Endpoint → Switch → Network
             ↓
        NAC Server
```
- Pros: No inline failure point
- Cons: Requires switch support

**3. Agent-based NAC**:
- Persistent agents on devices
- Deep visibility
- Pre-connect assessment
- Offline enforcement

**4. Agentless NAC**:
- Network scanning
- Limited visibility
- No pre-connect check
- Good for IoT/BYOD

### NAC Policies

**Device Compliance Checks**:
- ✓ Antivirus installed and updated
- ✓ OS patches current
- ✓ Firewall enabled
- ✓ Disk encryption active
- ✓ Unauthorized software absent

**Access Levels**:
```
Guest → Internet Only
Employee → Corporate Resources
Contractor → Limited Access
Admin → Full Access
Quarantine → Remediation VLAN
```

### Virtual NAC Solutions

**Software-Defined NAC**:
- Cloud-based policy management
- API integration
- Dynamic microsegmentation
- Container/VM awareness

**Integration Points**:
- Active Directory/LDAP
- MDM solutions
- SIEM platforms
- Vulnerability scanners
- Asset management

### NAC Best Practices

**1. Phased Deployment**:
- Monitor mode first
- Gradual enforcement
- Department by department
- Learn before blocking

**2. Guest Access**:
- Self-registration portal
- Time-limited access
- Bandwidth restrictions
- Isolated network segment

**3. BYOD Handling**:
- Device registration
- Certificate provisioning
- Compliance scanning
- Selective access"
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Quiz - Infrastructure/NAC (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A company\'s data center experiences a utility power failure. Which component should activate FIRST to maintain continuous operations?',
                    'options' => [
                        'Diesel generator system',
                        'Uninterruptible Power Supply (UPS)',
                        'Automatic Transfer Switch',
                        'Secondary utility feed'
                    ],
                    'correct_options' => ['Uninterruptible Power Supply (UPS)'],
                    'explanation' => 'The UPS should activate first, providing immediate battery power to critical equipment. This gives time for the generator to start (typically 10-60 seconds) and the Automatic Transfer Switch to switch power sources. The UPS bridges the gap between utility failure and generator availability.'
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Transmission Media Security (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 📡 Transmission Media Security

### Physical Media Types

**Copper Cabling** 🔌:

**1. Twisted Pair**
- **UTP (Unshielded)**: Most common, susceptible to EMI
- **STP (Shielded)**: Better protection, harder to work with
- **Categories**: Cat5e (1Gbps), Cat6 (10Gbps), Cat6a, Cat7, Cat8

**Security Concerns**:
- Easy to tap
- Electromagnetic emanations
- Crosstalk between pairs
- Distance limitations (100m)

**2. Coaxial Cable**
- Broadband applications
- Better shielding than UTP
- Still tappable
- Legacy technology

### Fiber Optic Security 🌟

**Advantages**:
- No electromagnetic emissions
- Difficult to tap undetected
- Long distance capability
- High bandwidth

**Types**:
- **Single-mode**: Long distance (up to 100km)
- **Multi-mode**: Shorter distance (up to 2km)

**Tapping Detection**:
```
Normal: Light in = Light out
Tapped: Light in > Light out (loss detected)
```

**Fiber Security Measures**:
1. **Alarmed Carriers**: Detect physical intrusion
2. **Dark Fiber Monitoring**: Unused strands for detection
3. **Encryption**: Protect data in transit
4. **Physical Protection**: Armored cables

### Signal Propagation Security

**Attenuation** 📉:
- Signal weakening over distance
- Requires repeaters/amplifiers
- Each adds vulnerability

**Interference Types**:
- **EMI**: Electromagnetic interference
- **RFI**: Radio frequency interference
- **Crosstalk**: Signal bleeding
- **Alien Crosstalk**: Between cables

**TEMPEST Considerations** 🛡️:
- Electromagnetic emanations
- Can be intercepted remotely
- Shielding requirements:
  - Faraday cages
  - Shielded rooms
  - Special cables
  - Distance requirements

### Physical Protection

**Cable Pathways**:
```
Plenum Spaces → Fire-rated cables required
Conduits → Physical protection
Cable Trays → Organized routing
Direct Burial → Armored cables
```

**Security Measures**:
1. **Locked Cabinets**: Prevent unauthorized access
2. **Tamper-Evident Seals**: Detect intrusion
3. **CCTV Coverage**: Monitor cable runs
4. **Intrusion Detection**: Fiber tapping alerts

### Wireless Transmission

**RF Propagation**:
- **Free Space Path Loss**: Signal weakening
- **Multipath**: Signal reflections
- **Absorption**: Water, walls, trees
- **Fresnel Zone**: Clear path requirement

**Security Implications**:
- Signals extend beyond premises
- Directional antennas limit spread
- Power control reduces range
- Physical barriers help

### Protected Distribution Systems (PDS)

**NSTISSI 7003 Standards**:
- **Hardened Carrier**: Locked conduits
- **Alarmed Carrier**: Intrusion detection
- **Continuously Viewed**: 24/7 monitoring
- **Controlled Space**: Physical security

**Implementation**:
```
Data Center A ←─[Encrypted]─[PDS]─[Encrypted]─→ Data Center B
                     ↓
               Alarmed Conduit
```"
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Endpoint Security (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 💻 Endpoint Security

### Host-Based Security Architecture

**Defense-in-Depth Layers**:
```
Application Layer
    ↓
Host-Based Controls
    ↓
Operating System
    ↓
Hardware Security
```

### Core Endpoint Protection

**1. Host-Based Firewall** 🔥
- Inbound/outbound rules
- Application control
- Network location awareness
- Stealth mode options

**Windows Firewall Example**:
```powershell
# Block inbound except established
netsh advfirewall set allprofiles firewallpolicy 
  blockinbound,allowoutbound
```

**2. Antivirus/Anti-malware** 🦠
- **Signature-based**: Known threats
- **Heuristic**: Behavioral analysis
- **Machine Learning**: Pattern detection
- **Cloud-assisted**: Real-time updates

**3. Host Intrusion Prevention (HIPS)** 🛡️
- System call monitoring
- Registry protection
- File integrity monitoring
- Process behavior analysis

### Endpoint Detection & Response (EDR)

**Capabilities**:
1. **Continuous Monitoring**: Real-time visibility
2. **Threat Detection**: Advanced analytics
3. **Investigation**: Forensic capabilities
4. **Response**: Automated remediation

**EDR Data Collection**:
```
Process Creation → File System → Network → Registry
       ↓              ↓            ↓         ↓
    [Central EDR Platform for Analysis]
```

**Key Features**:
- Process genealogy
- Lateral movement detection
- Threat hunting tools
- Rollback capabilities

### Application Control

**Whitelisting Approaches**:
1. **Path-based**: Allowed directories
2. **Hash-based**: Known good files
3. **Certificate-based**: Signed software
4. **Publisher-based**: Trusted vendors

**Implementation Strategy**:
```
Audit Mode → Analyze → Create Policies → Enforce
    ↓           ↓            ↓              ↓
 30 days    Review logs  Exceptions    Go live
```

### Device Control

**USB Security** 🔌:
- Block all removable media
- Read-only access
- Encrypted devices only
- Specific device IDs allowed

**BitLocker/FileVault**:
- Full disk encryption
- TPM integration
- Pre-boot authentication
- Recovery key management

### Patch Management

**Endpoint Patching**:
```
[WSUS/SCCM] → [Distribution Points] → [Endpoints]
      ↓                ↓                   ↓
  Approvals      Scheduling          Reporting
```

**Patch Categories**:
- **Critical**: Immediate deployment
- **Security**: Within 30 days
- **Updates**: Monthly cycle
- **Feature**: Controlled rollout

### Mobile Device Management (MDM)

**Policy Enforcement**:
- Device encryption required
- Screen lock mandatory
- App whitelisting/blacklisting
- Remote wipe capability

**Containerization**:
```
Personal Apps | Work Container
    Isolated  |   Encrypted
              |   Managed
              |   Wipeable
```

### Zero Trust Endpoint

**Continuous Verification**:
1. Device identity
2. Health attestation
3. User authentication
4. Location verification
5. Behavior analysis

**Trust Score Calculation**:
```
Patch Level + Compliance + Location + Time = Access Level
    (0-10)      (0-10)      (0-10)   (0-10)   (0-40)
```"
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Quiz - Transmission/Endpoint (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'An organization needs to connect two data centers with the HIGHEST security requirements. Which transmission media provides the best protection against'options' => [
                        'Shielded twisted pair (STP) cable with encryption',
                        'Coaxial cable in locked conduit',
                        'Single-mode fiber optic cable with intrusion detection',
                        'Wireless link with WPA3 encryption'
                    ],
                    'correct_options' => ['Single-mode fiber optic cable with intrusion detection'],
                    'explanation' => 'Single-mode fiber optic cable with intrusion detection provides the best protection. Fiber doesn\'t emit electromagnetic signals (preventing remote interception), and intrusion detection can alert to physical tapping attempts. While all options could use encryption, fiber\'s inherent properties make it the most secure transmission medium.'
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Advanced Component Security (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 🔒 Advanced Component Security

### Hardware Security Modules (HSM)

**Types and Use Cases**:
```
Network HSM ←→ PCIe HSM ←→ USB HSM ←→ Cloud HSM
     ↓            ↓           ↓          ↓
High Volume   Server      Developer   Scalable
```

**Capabilities**:
- Key generation and storage
- Cryptographic operations
- Hardware random number generation
- Tamper-resistant hardware
- FIPS 140-2 Level 3/4

**Integration**:
```java
// HSM Key Operations
KeyStore ks = KeyStore.getInstance("PKCS11");
ks.load(null, pin);
Key key = ks.getKey("master-key", null);
```

### Trusted Platform Module (TPM)

**TPM 2.0 Features**:
1. **Measured Boot**: Record boot process
2. **Attestation**: Prove system state
3. **Sealed Storage**: Bind to platform state
4. **Key Generation**: Hardware-based RNG

**TPM Use Cases**:
- BitLocker key storage
- Virtual smart cards
- Certificate storage
- Platform attestation

### Supply Chain Security

**Hardware Verification**:
```
Manufacturer → Distributor → VAR → Enterprise
      ↓            ↓          ↓        ↓
   Signed      Verified    Tested   Deployed
```

**Counterfeit Detection**:
- Visual inspection
- Electrical testing
- X-ray analysis
- Firmware verification
- Performance benchmarking

**Bill of Materials (BOM)**:
- Component tracking
- Version control
- Vulnerability tracking
- Supplier verification

### Advanced NAC Integration

**Context-Aware Access**:
```python
def calculate_access_level(device, user, location, time):
    risk_score = 0
    
    # Device trust
    if not device.is_managed:
        risk_score += 30
    if device.patch_age > 30:
        risk_score += 20
        
    # User behavior
    if user.location != user.normal_location:
        risk_score += 15
    if not business_hours(time):
        risk_score += 10
        
    # Dynamic access
    if risk_score > 50:
        return "DENY"
    elif risk_score > 30:
        return "LIMITED"
    else:
        return "FULL"
```

### Microsegmentation for Endpoints

**Software-Defined Perimeter**:
```
User Device → [SDP Controller] → [SDP Gateway] → Resources
      ↓              ↓                 ↓
  Identity      Policy Engine    Encrypted Tunnel
```

**Implementation Strategies**:
1. **Agent-based**: Host firewall rules
2. **Network-based**: SDN enforcement
3. **Proxy-based**: Application gateways
4. **Hybrid**: Multiple enforcement points

### Advanced Threat Protection

**Behavioral Analytics**:
- Process injection detection
- Lateral movement identification
- Data exfiltration patterns
- Privilege escalation attempts

**Deception Technology**:
```
Real Endpoints ←→ Decoy Endpoints
      ↓                ↓
Normal Traffic    Honeytokens
                  Alert on Access
```

### Quantum-Safe Endpoints

**Post-Quantum Readiness**:
1. **Crypto-agility**: Easy algorithm updates
2. **Hybrid modes**: Classical + quantum-safe
3. **Key size considerations**: Larger keys
4. **Performance impact**: Plan for overhead

### Compliance Automation

**Continuous Compliance**:
```yaml
compliance_check:
  schedule: "*/15 * * * *"  # Every 15 minutes
  checks:
    - encryption_enabled
    - patches_current
    - antivirus_active
    - firewall_configured
  actions:
    fail: quarantine_device
    pass: update_attestation
```

### Performance vs Security

**Optimization Strategies**:
- Hardware acceleration
- Selective scanning
- Risk-based inspection
- Caching decisions
- Asynchronous processing

**Metrics to Monitor**:
- CPU utilization
- Memory usage
- Network latency
- Disk I/O
- User experience scores"
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Infrastructure Resilience (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 🏗️ Infrastructure Resilience and Security

### Advanced Power Management

**Data Center Tiers** (Uptime Institute):

| Tier | Availability | Downtime/Year | Redundancy |
|------|-------------|---------------|------------|
| I | 99.671% | 28.8 hours | N |
| II | 99.741% | 22 hours | N+1 |
| III | 99.982% | 1.6 hours | N+1, Concurrent |
| IV | 99.995% | 26 minutes | 2N+1, Fault Tolerant |

**Power Security Considerations**:
1. **EPO (Emergency Power Off)**: Physical security required
2. **Generator Security**: Fuel theft prevention
3. **UPS Batteries**: Environmental monitoring
4. **Power Monitoring**: Anomaly detection

### Environmental Threats

**Advanced Monitoring**:
```
DCIM Platform
├── Power Analytics
├── Thermal Mapping
├── Airflow Modeling
└── Predictive Maintenance
```

**Water Detection Systems**:
- Rope sensors under floors
- Spot detectors at risk points
- Automatic valve shutoffs
- Integration with BMS

### Out-of-Band Management

**Architecture**:
```
Production Network          Management Network
[Servers/Network] ←────X────→ [Console Servers]
                               [KVM over IP]
                               [Lights-Out Mgmt]
                                      ↓
                               [Jump Servers]
                                      ↓
                               [Admin Access]
```

**Security Features**:
- Separate authentication
- Encrypted connections
- Audit logging
- Access recording
- Two-person control

### Component Authentication

**IEEE 802.1AR (Secure Device Identity)**:
- Manufacturer installed certificates
- Immutable device identity
- Chain of trust
- Automated provisioning

**Device Fingerprinting**:
```python
def create_device_fingerprint(device):
    return hash(
        device.mac_address +
        device.manufacturer +
        device.model +
        device.firmware_version +
        device.dhcp_fingerprint
    )
```

### Advanced Media Protection

**Quantum Key Distribution (QKD)**:
- Photon-based key exchange
- Detects eavesdropping
- Future-proof security
- Distance limitations

**RF Shielding Effectiveness**:
```
Frequency   Material    Attenuation
1 GHz       Copper mesh   60 dB
2.4 GHz     Aluminum      80 dB
5 GHz       Conductive paint 40 dB
```

### Virtualized Security Components

**NFV Security Functions**:
- Virtual firewalls
- Virtual IPS/IDS
- Virtual load balancers
- Virtual HSMs

**Container Security**:
```yaml
security_context:
  runAsNonRoot: true
  readOnlyRootFilesystem: true
  capabilities:
    drop:
      - ALL
  seccompProfile:
    type: RuntimeDefault
```

### Automation and Orchestration

**Infrastructure as Code Security**:
```terraform
resource "aws_security_group" "endpoint" {
  name = "endpoint-security"
  
  ingress {
    from_port   = 443
    to_port     = 443
    protocol    = "tcp"
    cidr_blocks = ["10.0.0.0/8"]
  }
  
  egress {
    from_port   = 0
    to_port     = 0
    protocol    = "-1"
    cidr_blocks = ["0.0.0.0/0"]
  }
  
  tags = {
    Compliance = "PCI-DSS"
    AutoPatch  = "true"
  }
}
```

### Predictive Maintenance

**ML-Based Failure Prediction**:
- Power supply degradation
- Disk failure patterns
- Network port errors
- Temperature trends

**Proactive Replacement**:
- MTBF calculations
- Wear leveling monitoring
- Performance degradation
- Error rate thresholds"
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Quiz - Advanced Security (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A financial institution is implementing microsegmentation for their endpoints. Which approach pro'options' => [
                        'Network-based SDN enforcement at switches',
                        'Host-based firewall rules with EDR integration',
                        'Proxy-based application gateways',
                        'VLAN segmentation with ACLs'
                    ],
                    'correct_options' => ['Host-based firewall rules with EDR integration']  'VLAN segmentation with ACLs'
                    ],
                    'correct_options' => ['Host-based firewall rules with EDR integration'],
                    'explanation' => 'Host-based firewall rules with EDR integration provide the most granular control with minimal performance impact. This approach enforces policies directly on the endpoint, can make decisions based on process-level information, and integrates with EDR for behavioral analysis. SDN and proxy approaches add latency, while VLANs lack the granularity needed for true microsegmentation.'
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
                    'markdown' => "## 💼 Real-World Component Security Implementations

### Case Study 1: Global Bank Infrastructure

**Challenge**: 5000 branches, 100k endpoints, zero downtime requirement

**Power Infrastructure**:
```
Dual Utility Feeds → 2N UPS Systems → N+1 Generators
                           ↓
                    Critical Systems
                           ↓
                  99.999% Availability
```

**Implementation Details**:
- Tier IV data centers
- 72-hour fuel reserves
- Automated transfer systems
- Real-time power analytics

**Endpoint Strategy**:
- Zero-trust architecture
- TPM-based attestation
- Continuous compliance monitoring
- Automated quarantine

**Results**:
- Zero power-related outages (3 years)
- 94% reduction in endpoint incidents
- 60% faster incident response
- $2M annual savings

### Case Study 2: Healthcare NAC Deployment

**Challenge**: 12 hospitals, medical devices, HIPAA compliance

**Phased Approach**:
```
Phase 1: Discovery (60 days)
├── Inventory all devices
├── Classify by type
└── Map access patterns

Phase 2: Policy Design (30 days)
├── Define device profiles
├── Create access policies
└── Test in lab

Phase 3: Deployment (120 days)
├── Monitor-only mode
├── Gradual enforcement
└── Full production
```

**Medical Device Handling**:
- Agentless profiling
- Vendor-specific rules
- Isolated VLANs
- Strict change control

**Outcomes**:
- 100% device visibility achieved
- 87% reduction in unauthorized devices
- Zero impact on medical operations
- Full HIPAA compliance maintained

### Case Study 3: Manufacturing Endpoint Security

**Challenge**: 20k endpoints, air-gapped networks, legacy systems

**Hybrid Architecture**:
```
IT Network          OT Network
[Modern EDR]       [Specialized ICS Security]
     ↓                    ↓
[Standard Policies] [Custom Controls]
     ↓                    ↓
[Cloud Management] [Local Management]
```

**Legacy System Protection**:
- Application whitelisting
- Network isolation
- Compensating controls
- Virtual patching

**Results**:
- 99% reduction in malware incidents
- Legacy systems protected without updates
- Maintained production availability
- Passed industry audits

### Case Study 4: Retail Chain Transmission Security

**Challenge**: 2000 stores, public networks, PCI compliance

**Multi-Layer Approach**:
1. **Physical**: Locked network closets
2. **Transmission**: IPSec over Internet
3. **Monitoring**: 24/7 SOC
4. **Response**: Automated isolation

**Store Architecture**:
```
POS Systems → [Store Firewall] → [Encrypted Tunnel] → Data Center
                    ↓
              Local Backup Link
```

**Security Measures**:
- All traffic encrypted
- Certificate-based authentication
- Automatic failover
- Centralized monitoring

**Achievements**:
- PCI DSS compliance
- 99.9% network availability
- 50% reduction in breaches
- Simplified management

### Lessons Learned

**Common Success Factors**:
✅ Executive sponsorship
✅ Phased deployment
✅ Extensive testing
✅ User communication
✅ Continuous monitoring

**Common Pitfalls**:
❌ Big bang deployments
❌ Insufficient testing
❌ Ignoring legacy systems
❌ Poor documentation
❌ Alert fatigue

### Implementation Best Practices

**1. Start with Visibility**:
- Complete asset inventory
- Traffic flow analysis
- Current state assessment
- Gap identification

**2. Design for Failure**:
- Redundancy at every layer
- Graceful degradation
- Automated failover
- Regular testing

**3. Security by Default**:
- Least privilege
- Default deny
- Encryption everywhere
- Continuous validation

**4. Operational Excellence**:
- Automation first
- Clear procedures
- Regular training
- Metrics-driven

### ROI Metrics

**Quantifiable Benefits**:
- Incident reduction: 70-90%
- Downtime reduction: 80-95%
- Compliance costs: -40%
- Operational efficiency: +50%

**Qualitative Benefits**:
- Improved visibility
- Better compliance posture
- Enhanced reputation
- Increased agility"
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
                    'markdown' => "## Summary: Component Security

### Key Takeaways

You've mastered the critical aspects of securing network components, from infrastructure operations to endpoint protection. These skills enable you to build resilient, secure networks that protect against both physical and logical threats.

#### 🎯 **Core Competencies Achieved**

**Infrastructure Operations**
- Power redundancy design and management
- Environmental monitoring and control
- Warranty and support optimization
- Maintenance window planning

**Access Control Systems**
- NAC architecture and deployment
- Physical and virtual solutions
- Policy design and enforcement
- Integration with security ecosystem

**Transmission Security**
- Physical media protection
- Signal propagation security
- Fiber optic advantages
- TEMPEST considerations

**Endpoint Protection**
- Host-based security controls
- EDR implementation
- Device compliance enforcement
- Zero-trust endpoint strategies

### 📋 **Component Security Quick Reference**

| Component | Primary Risks | Key Controls | Priority |
|-----------|--------------|--------------|----------|
| **Power Systems** | Outage, Surge | UPS, Generator, Dual feeds | Critical |
| **NAC** | Unauthorized access | 802.1X, Compliance checks | High |
| **Transmission** | Interception, Tapping | Encryption, Fiber, PDS | High |
| **Endpoints** | Malware, Data loss | EDR, Encryption, Patches | Critical |

### 🚀 **Implementation Roadmap**

**Immediate Actions**:
1. Audit power infrastructure
2. Implement basic NAC
3. Secure transmission paths
4. Deploy endpoint protection

**Short-term Goals**:
1. Achieve power redundancy
2. Full NAC deployment
3. Fiber migration plan
4. EDR across all endpoints

**Long-term Strategy**:
1. Tier III/IV infrastructure
2. Zero-trust architecture
3. Quantum-safe transmission
4. AI-powered endpoint security

### 💡 **Critical Security Principles**

**Infrastructure**:
- No single point of failure
- Defense in depth
- Regular testing
- Proactive maintenance

**Access Control**:
- Trust but verify
- Continuous compliance
- Least privilege
- Dynamic authorization

**Transmission**:
- Encrypt everything
- Physical protection
- Monitor for anomalies
- Plan for interception

**Endpoints**:
- Assume compromise
- Layer defenses
- Automate response
- User awareness

### 🔍 **Emerging Considerations**

**Technology Trends**:
- Lithium battery systems
- 5G infrastructure
- Quantum networking
- AI-driven security

**Threat Evolution**:
- Supply chain attacks
- Firmware implants
- Side-channel attacks
- AI-powered malware

### 📚 **Your Component Security Toolkit**

✅ **Assessment**: Infrastructure audits, NAC discovery, media survey, endpoint inventory
✅ **Protection**: Redundancy, access control, encryption, hardening
✅ **Detection**: Monitoring, analytics, behavioral analysis, anomaly detection
✅ **Response**: Failover, isolation, remediation, recovery
✅ **Recovery**: Backup power, alternate paths, reimaging, restoration

**Remember**: Every component in your network is both an asset to protect and a potential vulnerability to exploit. Success requires:

- **Comprehensive visibility** into all components
- **Layered defenses** at every level
- **Continuous monitoring** and improvement
- **Resilient design** for availability
- **Security-first** mindset

By mastering component security, you ensure that your network's foundation remains solid, your access controls stay effective, your transmissions remain confidential, and your endpoints resist compromise.

The strength of your network security is determined by how well you protect each component. You now have the knowledge to secure them all."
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
        
        $this->command->info("✓ D4L4 Component Security seeding completed successfully!");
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
                    'Design and maintain resilient infrastructure operations',
                    'Implement comprehensive Network Access Control systems',
                    'Secure physical transmission media and signals',
                    'Deploy effective endpoint protection strategies',
                    'Integrate component security into defense-in-depth',
                    'Balance security requirements with operational needs'
                ],
                'prerequisites' => [
                    'Understanding of network architecture',
                    'Basic knowledge of access control concepts',
                    'Familiarity with endpoint security'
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