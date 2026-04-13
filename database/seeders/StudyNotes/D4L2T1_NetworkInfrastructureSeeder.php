<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D4L2T1_NetworkInfrastructureSeeder extends Seeder
{
    /**
     * Domain 4, Lesson 2: Network Infrastructure
     * Study Notes Seeder
     * 
     * This seeder creates comprehensive study notes covering:
     * - Topic 1: Performance & Monitoring
     * - Topic 2: Network Segmentation
     * - Topic 3: Modern Infrastructure
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 4, Lesson 2: Network Infrastructure...');
        
        // Find the lesson
        $lessonId = $this->getLessonIdByCode('network-infrastructure');
        if (!$lessonId) {
            $this->command->error('❌ Lesson network-infrastructure not found. Please run CISSPSeeder first.');
            return;
        }
        
        // Create study note for the lesson
        $studyNoteId = $this->createStudyNoteForLesson(
            $lessonId,
            'Network Infrastructure: Performance, Segmentation, and Modern Technologies',
            'Master network infrastructure concepts from performance monitoring and traffic analysis to advanced segmentation strategies and modern software-defined architectures.'
        );
        
        $timestamp = now();
        
        // Study Note Blocks
        $studyNoteBlocks = [
            // Introduction: Transport Architecture Fundamentals (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 🏗️ Transport Architecture & Topology

### Network Topologies

**Physical Topologies**:

**1. Star Topology** ⭐
```
    [Switch]
   /   |   \\
PC1   PC2   PC3
```
- Central point of failure
- Easy to manage
- Most common in LANs

**2. Mesh Topology** 🕸️
```
PC1 --- PC2
 |  \\ /  |
 |   X   |
 |  / \\  |
PC3 --- PC4
```
- High redundancy
- Complex to manage
- Used in WANs

**3. Ring Topology** 🔄
- Data travels in one direction
- Single point of failure
- Legacy (Token Ring)

**4. Bus Topology** 📊
- Single cable backbone
- Obsolete in modern networks
- Security: Easy to tap

### Transport Architecture Components

**Data Plane** 📦
- Forwards user traffic
- High-speed packet processing
- Examples: Switch ASICs, router forwarding

**Control Plane** 🎮
- Makes routing decisions
- Manages the data plane
- Examples: OSPF, BGP, spanning tree

**Management Plane** 🛠️
- Configuration and monitoring
- Out-of-band preferred
- Examples: SNMP, SSH, web UI

### Switching Methods

**Store-and-Forward** 📥📤
- Receives entire frame
- Checks for errors
- Higher latency, more reliable
- Security: Can inspect full packets

**Cut-Through** ✂️
- Forwards after destination MAC
- Lower latency
- Cannot check for errors
- Security: Limited inspection

### Traffic Flows

**North-South Traffic** ⬆️⬇️
- Client to server
- Crosses security boundaries
- Traditional perimeter focus
- Examples: Internet access, user to datacenter

**East-West Traffic** ⬅️➡️
- Server to server
- Within datacenter
- Microsegmentation focus
- Examples: App to database, microservices"
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Performance Metrics (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 📊 Network Performance Metrics

### Key Performance Indicators

**1. Bandwidth** 🚀
- Maximum data transfer capacity
- Measured in Mbps/Gbps
- Not the same as speed
- Example: 1 Gbps Ethernet

**2. Throughput** 📈
- Actual data transfer rate
- Always less than bandwidth
- Affected by:
  - Protocol overhead
  - Congestion
  - Errors

**3. Latency** ⏱️
- Time for data to travel A→B
- Components:
  - Propagation delay
  - Processing delay
  - Queuing delay
- Measured in milliseconds (ms)

**4. Jitter** 〰️
- Variation in latency
- Critical for:
  - VoIP (< 30ms)
  - Video streaming
  - Real-time applications

**5. Packet Loss** 📉
- Percentage of dropped packets
- Causes:
  - Congestion
  - Errors
  - QoS policies
- Acceptable: < 1% for most apps

**6. Signal-to-Noise Ratio (SNR)** 📡
- Signal strength vs. interference
- Measured in dB
- Higher = better quality
- Critical for wireless

### Performance Baselines

**Establishing Baselines**:
```
Normal Operation Metrics:
├─ Peak hours: 80% utilization
├─ Off-hours: 20% utilization
├─ Average latency: 10ms
└─ Packet loss: 0.1%
```

**Detecting Anomalies**:
- Sudden bandwidth spikes
- Unusual traffic patterns
- Latency increases
- New protocols/ports

### Quality of Service (QoS)

**Traffic Classification**:
1. **Voice**: Highest priority
2. **Video**: High priority
3. **Business Apps**: Medium priority
4. **Web/Email**: Normal priority
5. **Backup**: Low priority

**QoS Mechanisms**:
- **Policing**: Drop excess traffic
- **Shaping**: Buffer excess traffic
- **Queuing**: Prioritize packets
- **Marking**: Tag packets (DSCP)"
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Quiz - Performance Basics (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A network administrator notices that VoIP calls are experiencing poor quality with choppy audio. Which performance metric should they investigate FIRST?',
                    'options' => [
                        'Bandwidth utilization',
                        'Jitter',
                        'Signal-to-noise ratio',
                        'Throughput'
                    ],
                    'correct_options' => ['Jitter'],
                    'explanation' => 'Jitter (variation in latency) is the most critical metric for VoIP quality. High jitter causes packets to arrive out of order or too late, resulting in choppy audio. While bandwidth and throughput are important, VoIP requires relatively little bandwidth but is very sensitive to jitter.'
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Network Monitoring (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 🔍 Network Monitoring & Management

### Network Observability

**Three Pillars of Observability**:

**1. Metrics** 📊
- Quantitative measurements
- Time-series data
- Examples: CPU, bandwidth, latency
- Tools: Prometheus, Grafana

**2. Logs** 📝
- Event records
- Detailed troubleshooting
- Examples: Syslog, application logs
- Tools: ELK stack, Splunk

**3. Traces** 🔗
- Request flow tracking
- Distributed system debugging
- Examples: API calls, microservices
- Tools: Jaeger, Zipkin

### Monitoring Techniques

**Active Monitoring**:
- Synthetic transactions
- Probe packets
- Advantages: Predictable, controllable
- Disadvantages: Additional traffic

**Passive Monitoring**:
- Traffic observation
- Flow analysis
- Advantages: No extra traffic
- Disadvantages: Privacy concerns

### Flow Analysis

**NetFlow/IPFIX Components**:
```
[Router] → [Collector] → [Analyzer] → [Reports]
   ↓
Flow Records:
- Source/Dest IP
- Source/Dest Port
- Protocol
- Bytes/Packets
- Start/End Time
```

**Security Applications**:
- DDoS detection
- Data exfiltration
- Lateral movement
- Baseline violations

### SNMP (Simple Network Management Protocol)

**Versions**:
- **SNMPv1/v2c**: Community strings (weak)
- **SNMPv3**: Encryption + authentication ✓

**Components**:
- **MIB**: Management Information Base
- **OID**: Object Identifier
- **Trap**: Unsolicited alert
- **Poll**: Requested data

### Capacity Management

**Planning Process**:
1. Current utilization analysis
2. Growth trend projection
3. Business requirement mapping
4. Upgrade scheduling

**80/20 Rule**: Alarm at 80% sustained utilization

### Fault Detection & Handling

**Detection Methods**:
- Threshold monitoring
- Anomaly detection
- Correlation analysis
- Predictive analytics

**Automated Response**:
```python
if (link_down):
    enable_backup_link()
    notify_admin()
    log_incident()
    update_routing()
```"
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Network Segmentation (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 🔐 Network Segmentation Strategies

### Physical Segmentation

**Air-Gapped Networks** 🌬️
```
[Classified Network]     [Corporate Network]
    No Connection              Internet
     Standalone              Connected
```
- Complete physical isolation
- Highest security level
- Challenges:
  - Data transfer (sneakernet)
  - Maintenance
  - User convenience

**Out-of-Band Management** 🎛️
```
Production Network          Management Network
[Servers] ←→ [Users]       [Console] ←→ [Admins]
     ↓                           ↓
[Data Traffic]              [Control Traffic]
```
- Separate physical infrastructure
- Protects against compromise
- Critical for incident response

**In-Band vs Out-of-Band**:
| Aspect | In-Band | Out-of-Band |
|--------|---------|--------------|
| Cost | Lower | Higher |
| Security | Lower | Higher |
| Complexity | Simple | Complex |
| Availability | Shared fate | Independent |

### Logical Segmentation

**VLANs (Virtual LANs)** 🏷️
```
Physical Switch
├─ VLAN 10: Finance (Ports 1-8)
├─ VLAN 20: HR (Ports 9-16)
└─ VLAN 30: Guest (Ports 17-24)
```

**VLAN Security**:
- **802.1Q Tagging**: Can be spoofed
- **VLAN Hopping**: Double tagging attack
- **Private VLANs**: Isolated, community, promiscuous

**VPN Types** 🔒

**1. Site-to-Site VPN**:
```
Office A [Firewall] ←IPSec→ [Firewall] Office B
```

**2. Remote Access VPN**:
```
Laptop → [VPN Client] → Internet → [VPN Server] → Corporate
```

**3. SSL/TLS VPN**:
- Browser-based
- No client software
- Limited functionality

### Virtual Routing and Forwarding (VRF)

**Concept**: Multiple routing tables on one device
```
Physical Router
├─ VRF-A: Customer 1 Routes
├─ VRF-B: Customer 2 Routes
└─ VRF-C: Management Routes
```

**Benefits**:
- Traffic isolation
- Overlapping IP support
- Multi-tenancy
- Simplified management

### Network Segmentation Design

**Security Zones**:
```
Internet → DMZ → Internal → Restricted
  Low      Med     High      Critical
```

**Segmentation Principles**:
1. **Least Privilege**: Minimum required access
2. **Defense in Depth**: Multiple barriers
3. **Containment**: Limit breach impact
4. **Monitoring**: Visibility between segments"
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Quiz - Segmentation (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'An organization needs to manage network devices during a security incident when the production network is compromised. Which segmentation approach is MOST appropriate?',
                    'options' => [
                        'Configure VLANs for device management',
                        'Implement out-of-band management network',
                        'Use VPN for secure management access',
                        'Deploy private VLANs for isolation'
                    ],
                    'correct_options' => ['Implement out-of-band management network'],
                    'explanation' => 'Out-of-band management provides a completely separate physical network path for managing devices, ensuring access even when the production network is compromised. VLANs, VPNs, and private VLANs all rely on the production network infrastructure and could be affected during an incident.'
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Micro-segmentation & Zero Trust (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 🔬 Micro-segmentation & Zero Trust

### Micro-segmentation Architecture

**Traditional vs Micro-segmentation**:
```
Traditional:                 Micro-segmentation:
┌─────────────────┐         ┌─┬─┬─┬─┬─┬─┬─┬─┐
│                 │         │A│B│C│D│E│F│G│H│
│  Flat Network   │   →     ├─┼─┼─┼─┼─┼─┼─┼─┤
│                 │         │I│J│K│L│M│N│O│P│
└─────────────────┘         └─┴─┴─┴─┴─┴─┴─┴─┘
One Security Zone           Individual Security Zones
```

### Implementation Technologies

**1. Network Overlays/Encapsulation**
- **VXLAN**: Virtual Extensible LAN
- **NVGRE**: Network Virtualization using GRE
- **STT**: Stateless Transport Tunneling

**VXLAN Example**:
```
VM1 → VTEP → [VXLAN Header + Original Frame] → Network → VTEP → VM2
     Encap                                              Decap
```

**2. Distributed Firewalls**
```
Traditional:                Distributed:
   [FW]                    [µFW] [µFW] [µFW]
    ↓                        ↓     ↓     ↓
[Servers]                  [VM1] [VM2] [VM3]
```

**3. Software-Defined Perimeter (SDP)**
- Dynamic secure tunnels
- Identity-based access
- Invisible infrastructure
- Per-session security

### Zero Trust Network Architecture

**Core Principles**:
1. **Never Trust**: No implicit trust
2. **Always Verify**: Continuous validation
3. **Least Privilege**: Minimal access
4. **Assume Breach**: Design for compromise

**Implementation Components**:

**Policy Engine**:
```
Inputs:
├─ User Identity
├─ Device Health
├─ Location
├─ Time of Day
├─ Resource Sensitivity
└─ Threat Intelligence
      ↓
  [Decision]
      ↓
Allow/Deny + Conditions
```

**Policy Enforcement Points (PEP)**:
- Network switches
- Load balancers
- Proxies
- Host agents

### Advanced Segmentation Techniques

**Identity-Based Segmentation**:
```
User: Alice@Finance
Device: Managed Laptop
Access: Finance Apps Only
```

**Application-Based Segmentation**:
```
App: Payroll System
Allowed: HR Users, Finance Admins
Blocked: All Others
```

**Dynamic Segmentation**:
```python
if threat_level == "high":
    restrict_access("critical_systems")
    increase_monitoring()
    require_mfa_everywhere()
```

### Security Benefits

**Lateral Movement Prevention**:
- Attacker compromises one system
- Cannot move to adjacent systems
- Each hop requires new authentication

**Blast Radius Reduction**:
- Breach limited to single segment
- No network-wide compromise
- Faster incident response

**Compliance Enhancement**:
- PCI: Isolate payment systems
- HIPAA: Protect medical records
- Data residency enforcement"
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Modern Infrastructure Technologies (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 🚀 Modern Infrastructure Technologies

### Software Defined Networks (SDN)

**Architecture Layers**:
```
Application Layer
├─ Network Apps
├─ Business Logic
└─ APIs
    ↓ Northbound API
Control Layer
├─ SDN Controller
├─ Network OS
└─ Topology View
    ↓ Southbound API (OpenFlow)
Infrastructure Layer
├─ Switches
├─ Routers
└─ Virtual Switches
```

**Key Concepts**:
- **Centralized Control**: Single brain for network
- **Programmability**: APIs for automation
- **Abstraction**: Separate control from forwarding
- **Dynamic**: Real-time changes

**Security Advantages**:
- Rapid policy updates
- Consistent enforcement
- Automated response
- Granular control

**Security Challenges**:
- Controller = single point of failure
- DDoS on control plane
- API vulnerabilities
- Southbound protocol attacks

### Network Functions Virtualization (NFV)

**Traditional vs NFV**:
```
Traditional:              NFV:
[Hardware Firewall]  →   [Virtual Firewall on x86]
[Hardware LB]       →   [Virtual Load Balancer]
[Hardware Router]   →   [Virtual Router]
```

**Benefits**:
- Rapid deployment
- Elastic scaling
- Cost reduction
- Service chaining

### Virtual Private Cloud (VPC)

**VPC Components**:
```
VPC (10.0.0.0/16)
├─ Public Subnet (10.0.1.0/24)
│  ├─ Internet Gateway
│  └─ NAT Gateway
├─ Private Subnet (10.0.2.0/24)
│  └─ Application Servers
└─ Database Subnet (10.0.3.0/24)
   └─ RDS Instances
```

**Security Features**:
- **Security Groups**: Stateful firewall
- **NACLs**: Stateless subnet firewall
- **Flow Logs**: Traffic monitoring
- **VPC Peering**: Secure interconnection

### Edge Networks & CDN

**Edge Computing Architecture**:
```
Users → Edge Locations → Regional Centers → Core DC
         (Compute)        (Aggregate)       (Central)
```

**CDN Security Features**:
- DDoS protection
- WAF at edge
- SSL/TLS termination
- Geo-blocking
- Bot mitigation

**Edge Security Challenges**:
- Physical security
- Limited resources
- Distributed attack surface
- Synchronization

### SD-WAN (Software-Defined WAN)

**Architecture**:
```
Branch Office          Cloud
    ↓                   ↓
[SD-WAN Edge] ←→ [SD-WAN Controller]
    ↓                   ↓
Multiple Links      Centralized Policy
(MPLS/Internet)
```

**Security Integration**:
- Built-in encryption
- Segmentation
- Cloud security integration
- Zero-trust network access

### Infrastructure as Code (IaC)

**Security Benefits**:
```yaml
# Consistent Security Configuration
security_group:
  name: web_sg
  rules:
    - port: 443
      protocol: tcp
      source: 0.0.0.0/0
    - port: 22
      protocol: tcp
      source: admin_ip
```

- Version control
- Peer review
- Automated testing
- Compliance as code"
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Quiz - Modern Infrastructure (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'An SDN deployment experiences a failure of the centralized controller. What is the MOST likely impact on the network?',
                    'options' => [
                        'All network traffic immediately stops',
                        'Existing flows continue but new flows cannot be established',
                        'The network switches to a backup routing protocol',
                        'Performance degrades but all flows continue normally'
                    ],
                    'correct_options' => ['Existing flows continue but new flows cannot be established'],
                    'explanation' => 'In SDN, when the controller fails, switches typically continue forwarding existing flows based on their current flow tables, but cannot establish new flows that require controller decisions. This is because the data plane (forwarding) is separate from the control plane (decision making). Switches don\'t automatically fail over to traditional routing protocols.'
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Introduction: Real-World Infrastructure Case Studies (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 📚 Real-World Infrastructure Case Studies

### Case Study 1: Zero Trust Migration

**Company**: Global Financial Services
**Challenge**: Perimeter-based security failing

**Implementation Phases**:

**Phase 1: Identity Foundation**
- Deployed strong authentication
- Implemented device trust
- Created identity governance

**Phase 2: Micro-segmentation**
- Segmented by application
- East-west traffic inspection
- Workload identity

**Phase 3: Continuous Verification**
- Risk-based access
- Behavioral analytics
- Automated response

**Results**:
- 90% reduction in lateral movement
- 75% faster incident response
- 60% reduction in security tools

### Case Study 2: SDN Security Transformation

**Company**: Large Healthcare Network
**Challenge**: Static security policies, slow changes

**Solution Architecture**:
```
SDN Controller
├─ Policy Engine
├─ Threat Intelligence Feed
└─ Orchestration Layer
    ↓
Programmable Infrastructure
```

**Dynamic Security Policies**:
- Patient data isolation
- Automated quarantine
- Real-time threat response
- Compliance enforcement

**Outcomes**:
- Policy changes: Days → Minutes
- 100% network visibility
- HIPAA compliance automated
- Zero patient data breaches

### Case Study 3: Edge Computing Security

**Company**: Retail Chain (5000 stores)
**Challenge**: Secure edge computing at scale

**Architecture**:
```
Store Level:
├─ Edge Compute
├─ Local Security
└─ Telemetry
    ↓
Regional:
├─ Aggregation
├─ Analysis
└─ Response
    ↓
Central:
├─ Orchestration
├─ Intelligence
└─ Compliance
```

**Security Implementation**:
- Hardware-based attestation
- Automated patching
- Isolated workloads
- Centralized monitoring

### Case Study 4: Multi-Cloud Network Security

**Company**: SaaS Provider
**Challenge**: Consistent security across clouds

**Solution Components**:
- Cloud-native security groups
- Transit gateway architecture
- Unified policy management
- Multi-cloud SIEM

**Lessons Learned**:
1. Abstraction layers critical
2. Automation mandatory
3. Skills gap real
4. Cost optimization needed

### Key Implementation Insights

**Common Success Factors**:
- Executive sponsorship
- Phased approach
- Skills development
- Vendor partnerships

**Common Pitfalls**:
- Underestimating complexity
- Ignoring legacy systems
- Poor change management
- Insufficient monitoring

**ROI Metrics**:
- Incident reduction: 70-90%
- Operational efficiency: 50-75%
- Compliance automation: 80%
- Time to deploy: 10x faster"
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
                    'markdown' => "## Summary: Network Infrastructure

### Key Takeaways

You've mastered critical network infrastructure concepts from traditional architectures to cutting-edge software-defined solutions. These skills enable you to design, monitor, and secure modern network infrastructures at any scale.

#### 🎯 **Core Competencies Achieved**

**Performance & Monitoring**
- Transport architecture understanding
- Traffic flow analysis (north-south, east-west)
- Performance metrics mastery
- Network observability implementation

**Segmentation Strategies**
- Physical isolation techniques
- VLAN and VPN configuration
- Micro-segmentation deployment
- Zero trust architecture

**Modern Infrastructure**
- SDN principles and security
- NFV implementation
- VPC design and protection
- Edge computing security

### 📋 **Infrastructure Security Matrix**

| Technology | Primary Benefit | Security Focus | Complexity |
|------------|----------------|----------------|------------|
| **Physical Segmentation** | Maximum isolation | Air gaps, out-of-band | High |
| **VLANs/VPNs** | Logical separation | Proper configuration | Medium |
| **Micro-segmentation** | Granular control | Policy management | High |
| **SDN** | Programmability | Controller security | High |
| **VPC** | Cloud isolation | Cloud-native controls | Medium |
| **Edge/CDN** | Performance | Distributed security | Medium |

### 🚀 **Implementation Roadmap**

**Immediate Priorities**:
1. Establish performance baselines
2. Implement basic segmentation
3. Deploy monitoring tools
4. Document traffic flows

**Short-term Goals**:
1. Design micro-segmentation strategy
2. Evaluate SDN solutions
3. Implement zero trust pilot
4. Enhance monitoring capabilities

**Long-term Vision**:
1. Full zero trust architecture
2. Automated security response
3. Cloud-native security
4. AI-driven operations

### 💡 **Remember**

> \"Modern network infrastructure is not just about connectivity—it's about creating secure, observable, and adaptable foundations that enable business while protecting assets.\"

The evolution from static, perimeter-based networks to dynamic, software-defined infrastructures represents both opportunity and challenge. Master these concepts to build networks that are:

- **Resilient**: Multiple layers of protection
- **Agile**: Rapid response to threats
- **Observable**: Complete visibility
- **Scalable**: Growth without compromise

**Your Infrastructure Security Principles**:
- Segment everything possible
- Monitor all traffic flows
- Automate security policies
- Plan for zero trust
- Embrace modern architectures

The future of networking is software-defined, micro-segmented, and zero-trust. By mastering these infrastructure concepts, you're prepared to architect and secure the networks of tomorrow while protecting the assets of today."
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
        
        $this->command->info("✓ D4L2 Network Infrastructure seeding completed successfully!");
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
                    'Master transport architectures and network topologies',
                    'Analyze network traffic flows and performance metrics',
                    'Implement comprehensive network monitoring solutions',
                    'Design physical and logical network segmentation',
                    'Deploy micro-segmentation and zero trust architectures',
                    'Evaluate and implement modern SDN/NFV solutions'
                ],
                'prerequisites' => [
                    'Understanding of network fundamentals',
                    'Knowledge of OSI and TCP/IP models',
                    'Basic routing and switching concepts'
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