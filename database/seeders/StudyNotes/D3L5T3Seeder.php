<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D3L5T3Seeder extends Seeder
{
    /**
     * Domain 3, Lesson 5, Topic 3: Cloud & Virtualized Systems Vulnerabilities
     * (Cloud-based systems SaaS/IaaS/PaaS, Virtualized systems, Distributed systems)
     *
     * Enhanced version covering vulnerability assessment and mitigation
     * for cloud and virtualized computing environments.
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 3, Lesson 5, Topic 3: Cloud & Virtualized Systems Vulnerabilities...');

        // Find the topic by code
        $topicId = $this->getTopicIdByCode('Cloud-Virtualized-Systems-Vulnerabilities');
        if (! $topicId) {
            $this->command->error('❌ Topic Cloud-Virtualized-Systems-Vulnerabilities not found. Please run CISSPSeeder first.');

            return;
        }

        // Create study note
        $studyNoteId = $this->createStudyNote(
            $topicId,
            'Cloud & Virtualized Systems Vulnerabilities: SaaS, IaaS, PaaS & Virtualization',
            'Master vulnerability assessment and mitigation strategies for cloud service models, virtualized infrastructure, and distributed computing environments.'
        );

        // Study Note Blocks
        $studyNoteBlocks = [
            // Block 1: Cloud Computing Architecture and Security Models
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '# Cloud & Virtualized Systems Vulnerabilities

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Foundational Goals:**
- **Define** cloud service models and their security implications
- **Identify** shared responsibility models across different cloud services
- **Understand** virtualization technologies and their security boundaries

☁️ **Cloud Service Goals:**
- **Assess** SaaS application vulnerabilities and multi-tenancy risks
- **Evaluate** IaaS infrastructure security and hypervisor vulnerabilities
- **Analyze** PaaS platform risks and development environment security

🖥️ **Virtualization Goals:**
- **Assess** hypervisor vulnerabilities and VM escape techniques
- **Evaluate** virtual network security and isolation mechanisms
- **Design** secure virtualized infrastructure architectures

🌐 **Distributed Systems Goals:**
- **Analyze** distributed system consensus vulnerabilities
- **Evaluate** network partition and Byzantine fault tolerance
- **Create** resilient distributed security architectures

---

## Cloud Computing Security Architecture

### ☁️ Cloud Service Models and Security Boundaries

**Cloud Service Stack:**
```
┌─────────────────────────────────────────────┐
│                   SaaS                      │ ← Application Layer
│           (Software as a Service)           │   User Data & Config
├─────────────────────────────────────────────┤
│                   PaaS                      │ ← Platform Layer
│          (Platform as a Service)            │   Runtime & Middleware
├─────────────────────────────────────────────┤
│                   IaaS                      │ ← Infrastructure Layer
│        (Infrastructure as a Service)        │   VMs, Storage, Network
├─────────────────────────────────────────────┤
│              Physical Infrastructure        │ ← Hardware Layer
│            (Cloud Provider Managed)         │   Servers, Datacenters
└─────────────────────────────────────────────┘
```

### 🔐 Shared Responsibility Model

**Security Responsibility Distribution:**

| Component | IaaS | PaaS | SaaS |
|-----------|------|------|------|
| **Data** | Customer | Customer | Shared |
| **Applications** | Customer | Customer | Provider |
| **Runtime** | Customer | Provider | Provider |
| **Middleware** | Customer | Provider | Provider |
| **Operating System** | Customer | Provider | Provider |
| **Virtualization** | Provider | Provider | Provider |
| **Servers** | Provider | Provider | Provider |
| **Storage** | Provider | Provider | Provider |
| **Networking** | Shared | Provider | Provider |
| **Physical Security** | Provider | Provider | Provider |

### 🚨 Cloud-Specific Threat Landscape

**Cloud-Native Attack Vectors:**
- **Multi-tenancy exploitation**: Attacking shared infrastructure
- **API abuse**: Exploiting cloud service APIs
- **Identity federation attacks**: Compromising federated identities
- **Data residency violations**: Unauthorized data location access
- **Service dependencies**: Attacking cloud service supply chain

**Common Cloud Misconfigurations:**
```
Storage Misconfigurations:
├─ Public S3 buckets with sensitive data
├─ Unencrypted databases and storage
├─ Overly permissive access policies
└─ Missing backup encryption

Identity Misconfigurations:
├─ Overprivileged IAM roles
├─ Hardcoded credentials in code
├─ Weak multi-factor authentication
└─ Missing identity governance

Network Misconfigurations:
├─ Open security groups/firewalls
├─ Unencrypted communication channels
├─ Missing network segmentation
└─ Exposed management interfaces
```

### 💡 Cloud Security Principles

**Defense in Depth for Cloud:**
- **Identity as the perimeter**: Strong identity and access management
- **Assume breach**: Design for compromised cloud resources
- **Least privilege**: Minimal necessary cloud permissions
- **Continuous monitoring**: Real-time cloud security monitoring
- **Infrastructure as code**: Consistent, auditable deployments

---',
                ]),
                'sort_order' => 1,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 2: SaaS Vulnerabilities
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Software as a Service (SaaS) Vulnerabilities

### 🖥️ SaaS Architecture and Attack Surface

**SaaS Security Model:**
```
┌─────────────────────────────────────────────┐
│              User Interface                 │ ← Web/Mobile Apps
├─────────────────────────────────────────────┤
│          Application Services               │ ← Business Logic
├─────────────────────────────────────────────┤
│           Multi-Tenant Database             │ ← Shared Data Layer
├─────────────────────────────────────────────┤
│        SaaS Platform Infrastructure         │ ← Provider Managed
└─────────────────────────────────────────────┘
```

### 🎯 SaaS-Specific Vulnerabilities

#### 1. **Multi-Tenancy Security Issues**

**Tenant Isolation Failures:**
- **Data leakage between tenants**: Accessing other customers' data
- **Privilege escalation**: Gaining administrative access to other tenants
- **Resource contention**: DoS attacks affecting other tenants
- **Cross-tenant scripting**: XSS attacks crossing tenant boundaries

**Common Multi-Tenancy Vulnerabilities:**
```
Database-Level Isolation Failures:
1. Missing tenant ID in database queries
2. SQL injection bypassing tenant filters
3. Shared database connections with elevated privileges
4. Backup and restore operations exposing cross-tenant data

Application-Level Isolation Failures:
1. Session fixation across tenants
2. Caching systems exposing cross-tenant data
3. Logging systems mixing tenant information
4. Search functionality returning cross-tenant results
```

#### 2. **SaaS Application Vulnerabilities**

**Authentication and Authorization:**
- **Weak authentication mechanisms**: Poor password policies, missing MFA
- **Authorization bypass**: Accessing unauthorized SaaS features or data
- **Session management issues**: Session fixation, hijacking, timeout problems
- **Identity federation vulnerabilities**: SAML/OAuth implementation flaws

**Data Security Issues:**
- **Data at rest vulnerabilities**: Unencrypted customer data storage
- **Data in transit vulnerabilities**: Unencrypted communication channels
- **Data backup security**: Insecure backup storage and access
- **Data retention violations**: Improper data deletion and retention

#### 3. **SaaS Integration Vulnerabilities**

**API Security Weaknesses:**
- **API authentication bypass**: Weak or missing API authentication
- **Rate limiting bypass**: Overwhelming SaaS APIs with requests
- **API versioning issues**: Security regressions in API versions
- **Third-party integration risks**: Insecure connections to external services

**SSO and Federation Vulnerabilities:**
- **SAML injection attacks**: Manipulating SAML assertions
- **OAuth token abuse**: Stolen or misused OAuth tokens
- **Identity provider compromise**: Attacks on federated identity systems
- **Attribute manipulation**: Modifying user attributes in identity assertions

### 🛡️ SaaS Security Architecture

#### **Customer Security Controls**

**Identity and Access Management:**
- **Strong authentication**: Multi-factor authentication implementation
- **Role-based access control**: Proper user role assignment and management
- **Regular access reviews**: Periodic review of user access and permissions
- **Identity governance**: Automated user lifecycle management

**Data Protection:**
- **Data classification**: Categorizing data based on sensitivity
- **Encryption key management**: Customer-managed encryption keys where possible
- **Data loss prevention**: Monitoring and preventing data exfiltration
- **Backup verification**: Ensuring secure backup and recovery processes

#### **Monitoring and Compliance**

**SaaS Security Monitoring:**
```
User Activity Monitoring:
├─ Login patterns and anomalies
├─ Data access and modification tracking
├─ Administrative action logging
└─ Integration and API usage monitoring

Security Event Correlation:
├─ Failed authentication attempts
├─ Unusual data export activities
├─ Privilege escalation attempts
└─ Cross-tenant access violations
```

**Compliance and Audit:**
- **Compliance frameworks**: SOC 2, ISO 27001, GDPR compliance verification
- **Audit logging**: Comprehensive logging of user and system activities
- **Data residency**: Ensuring data storage in appropriate geographic locations
- **Right to audit**: Exercising audit rights with SaaS providers

### 🔧 SaaS Security Implementation

#### **Vendor Security Assessment**

**Due Diligence Framework:**
- **Security certifications**: Verification of relevant security certifications
- **Penetration testing**: Results of independent security testing
- **Incident response**: Provider's incident response capabilities and history
- **Data protection**: Provider's data protection and privacy practices

**Contract Security Requirements:**
- **Security SLAs**: Specific security service level agreements
- **Data ownership**: Clear data ownership and control provisions
- **Breach notification**: Requirements for security incident notification
- **Right to audit**: Provisions for security audits and assessments

#### **Security Configuration Management**

**SaaS Hardening:**
- **Security settings**: Optimal configuration of security settings
- **User permissions**: Regular review and optimization of user permissions
- **Integration security**: Secure configuration of third-party integrations
- **Backup and recovery**: Verification of backup and recovery processes

**Change Management:**
- **Configuration changes**: Tracking and approving security configuration changes
- **Update management**: Managing SaaS application updates and patches
- **Integration changes**: Controlling changes to third-party integrations
- **User access changes**: Formal processes for user access modifications

### 💡 SaaS Security Best Practices

**Risk Management:**
- **Data inventory**: Comprehensive inventory of data stored in SaaS applications
- **Risk assessment**: Regular assessment of SaaS-related security risks
- **Business continuity**: Planning for SaaS service disruptions
- **Exit strategy**: Secure data extraction and migration planning

**Operational Security:**
- **User training**: Security awareness training for SaaS users
- **Incident response**: Procedures for responding to SaaS security incidents
- **Regular reviews**: Periodic review of SaaS security posture
- **Vendor management**: Ongoing security oversight of SaaS providers

---",
                ]),
                'sort_order' => 2,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 3: IaaS and PaaS Vulnerabilities
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Infrastructure and Platform as a Service Vulnerabilities

### 🏗️ IaaS Security Architecture

**IaaS Components and Attack Surface:**
```
┌─────────────────────────────────────────────┐
│            Customer Applications            │ ← Customer Managed
├─────────────────────────────────────────────┤
│           Customer Operating Systems        │ ← Customer Managed
├─────────────────────────────────────────────┤
│              Virtual Machines               │ ← Provider Infrastructure
├─────────────────────────────────────────────┤
│                Hypervisor                   │ ← Provider Managed
├─────────────────────────────────────────────┤
│           Physical Infrastructure           │ ← Provider Managed
└─────────────────────────────────────────────┘
```

### 🎯 IaaS-Specific Vulnerabilities

#### 1. **Hypervisor and Virtualization Vulnerabilities**

**VM Escape Attacks:**
- **Hypervisor vulnerabilities**: Exploiting bugs in VMware, Hyper-V, KVM
- **Guest-to-host escape**: Breaking out of virtual machine isolation
- **Side-channel attacks**: Information leakage through shared resources
- **VM sprawl**: Unmanaged virtual machines creating security risks

**Common Hypervisor Attack Vectors:**
```
VM Escape Techniques:
1. Buffer overflow in hypervisor code
2. Privilege escalation in guest OS
3. Hardware vulnerability exploitation
4. Virtual device driver exploitation

Side-Channel Attacks:
1. Cache timing attacks (Meltdown/Spectre)
2. Memory deduplication attacks
3. Network timing analysis
4. Power consumption analysis
```

#### 2. **Cloud Infrastructure Misconfigurations**

**Network Security Misconfigurations:**
- **Open security groups**: Exposing services to the internet unnecessarily
- **Missing network segmentation**: Lack of proper network isolation
- **Unencrypted communications**: Missing encryption for sensitive communications
- **DNS vulnerabilities**: DNS hijacking and spoofing attacks

**Storage Security Issues:**
- **Unencrypted storage**: Data stored without encryption
- **Public storage buckets**: Accidentally exposed cloud storage
- **Weak access controls**: Overly permissive storage access policies
- **Snapshot security**: Unencrypted or publicly accessible snapshots

#### 3. **Identity and Access Management Vulnerabilities**

**IAM Misconfigurations:**
- **Overprivileged roles**: Users and services with excessive permissions
- **Missing MFA**: Lack of multi-factor authentication for privileged accounts
- **Hardcoded credentials**: API keys and passwords in code or configuration
- **Cross-account trust issues**: Insecure cross-account access policies

### 🔧 PaaS Security Architecture

**PaaS Components and Responsibilities:**
```
┌─────────────────────────────────────────────┐
│              Applications & Data            │ ← Customer Managed
├─────────────────────────────────────────────┤
│               Runtime Environment           │ ← Provider Managed
├─────────────────────────────────────────────┤
│              Middleware Services            │ ← Provider Managed
├─────────────────────────────────────────────┤
│               Operating System              │ ← Provider Managed
├─────────────────────────────────────────────┤
│           Infrastructure Layer              │ ← Provider Managed
└─────────────────────────────────────────────┘
```

### 🎯 PaaS-Specific Vulnerabilities

#### 1. **Platform Runtime Vulnerabilities**

**Runtime Environment Issues:**
- **Container runtime vulnerabilities**: Docker, containerd security flaws
- **Language runtime vulnerabilities**: Java, .NET, Node.js security issues
- **Platform service vulnerabilities**: Database, messaging, caching service flaws
- **Shared library vulnerabilities**: Common libraries with security issues

**Development Environment Security:**
- **Code repository security**: Exposed source code or credentials
- **CI/CD pipeline vulnerabilities**: Build and deployment system compromise
- **Development tool vulnerabilities**: IDE and development tool security flaws
- **Testing environment exposure**: Accidentally exposed testing environments

#### 2. **PaaS Service Integration Vulnerabilities**

**Service-to-Service Communication:**
- **API gateway vulnerabilities**: Weak authentication and authorization
- **Message queue security**: Unencrypted or unauthenticated messaging
- **Database connection security**: Weak database connection security
- **Third-party service integration**: Insecure connections to external services

### 🛡️ IaaS/PaaS Security Implementation

#### **Infrastructure Security Controls**

**Network Security:**
```yaml
# Example AWS Security Group Configuration
SecurityGroup:
  Type: AWS::EC2::SecurityGroup
  Properties:
    GroupDescription: Web server security group
    SecurityGroupIngress:
      - IpProtocol: tcp
        FromPort: 443
        ToPort: 443
        CidrIp: 0.0.0.0/0  # HTTPS from anywhere
      - IpProtocol: tcp
        FromPort: 22
        ToPort: 22
        SourceSecurityGroupId: !Ref BastionSecurityGroup  # SSH only from bastion
    SecurityGroupEgress:
      - IpProtocol: tcp
        FromPort: 443
        ToPort: 443
        CidrIp: 0.0.0.0/0  # HTTPS to anywhere
```

**Storage Security:**
- **Encryption at rest**: Encrypting all stored data using customer-managed keys
- **Encryption in transit**: TLS encryption for all data transmissions
- **Access logging**: Comprehensive logging of storage access
- **Backup encryption**: Encrypted backups with secure key management

#### **Identity and Access Management**

**IAM Best Practices:**
- **Principle of least privilege**: Minimal necessary permissions for all identities
- **Role-based access control**: Use roles instead of user-based permissions
- **Regular access reviews**: Periodic review and cleanup of access permissions
- **Multi-factor authentication**: MFA for all privileged accounts

**Cloud Security Monitoring:**
```
Infrastructure Monitoring:
├─ CloudTrail/Activity logs for API calls
├─ VPC Flow Logs for network traffic
├─ GuardDuty/Security Center for threat detection
└─ Config/Policy monitoring for compliance

Application Monitoring:
├─ Application performance monitoring
├─ Error and exception tracking
├─ Security event logging
└─ User activity monitoring
```

### 💡 Cloud Security Framework Implementation

#### **Cloud Security Posture Management (CSPM)**

**Continuous Compliance Monitoring:**
- **Configuration drift detection**: Identifying changes from security baselines
- **Policy enforcement**: Automated enforcement of security policies
- **Risk scoring**: Continuous risk assessment of cloud resources
- **Remediation automation**: Automated fixing of common security issues

**Security Baseline Management:**
- **Infrastructure as code**: Version-controlled infrastructure definitions
- **Security templates**: Standardized secure configuration templates
- **Compliance frameworks**: CIS Benchmarks, AWS Security Best Practices
- **Regular audits**: Automated and manual security assessments

#### **Incident Response for Cloud Environments**

**Cloud-Specific Incident Response:**
- **Rapid isolation**: Quickly isolating compromised cloud resources
- **Forensic analysis**: Analyzing cloud logs and artifacts
- **Recovery procedures**: Restoring services from secure backups
- **Lessons learned**: Improving cloud security based on incidents

**Multi-Cloud Considerations:**
- **Cross-cloud visibility**: Monitoring across multiple cloud providers
- **Consistent policies**: Applying consistent security policies across clouds
- **Identity federation**: Unified identity management across cloud platforms
- **Data sovereignty**: Managing data location and sovereignty requirements

---',
                ]),
                'sort_order' => 3,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 4: Virtualized Systems Vulnerabilities
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Virtualized Systems Vulnerabilities

### 🖥️ Virtualization Technology Architecture

**Virtualization Stack Components:**
```
┌─────────────────────────────────────────────┐
│              Guest OS & Apps                │ ← Virtual Machines
├─────────────────────────────────────────────┤
│               Virtual Hardware              │ ← Virtualized Components
├─────────────────────────────────────────────┤
│           Hypervisor (Type 1/2)             │ ← Virtualization Layer
├─────────────────────────────────────────────┤
│            Host Operating System            │ ← Physical Host (Type 2)
├─────────────────────────────────────────────┤
│            Physical Hardware                │ ← Server Infrastructure
└─────────────────────────────────────────────┘
```

### 🎯 Virtualization-Specific Vulnerabilities

#### 1. **Hypervisor Security Vulnerabilities**

**Type 1 Hypervisor Vulnerabilities (Bare Metal):**
- **Hypervisor kernel exploits**: Direct attacks on VMware ESXi, Citrix XenServer
- **Management interface vulnerabilities**: vCenter, XenCenter security flaws
- **VM communication channels**: Exploiting VM-to-hypervisor communication
- **Hardware abstraction layer**: Attacks on virtualized hardware interfaces

**Type 2 Hypervisor Vulnerabilities (Hosted):**
- **Host OS dependency**: Vulnerabilities inherited from underlying OS
- **VMware Workstation/VirtualBox**: Desktop virtualization security issues
- **Shared resources**: Resource contention and isolation failures
- **Host-guest integration**: VMware Tools, VirtualBox Additions vulnerabilities

#### 2. **Virtual Machine Escape Techniques**

**Common VM Escape Methods:**
```
Direct Hypervisor Exploitation:
1. Buffer overflow in hypervisor code
2. Input validation bypass in VM management
3. Privilege escalation in hypervisor services
4. Memory corruption in virtual device drivers

Indirect Escape Techniques:
1. Shared clipboard exploitation
2. Shared folder vulnerabilities
3. Virtual networking stack attacks
4. VM snapshot manipulation
```

**Hardware-Assisted Virtualization Attacks:**
- **Intel VT-x/AMD-V exploits**: Attacking hardware virtualization features
- **IOMMU bypass**: Circumventing input-output memory management
- **SMEP/SMAP bypass**: Supervisor mode execution/access prevention bypass
- **Nested virtualization**: Attacks on virtualization within virtualization

#### 3. **Virtual Network Security Issues**

**Virtual Switch Vulnerabilities:**
- **VLAN hopping**: Moving between virtual LANs improperly
- **MAC flooding**: Overwhelming virtual switch MAC address tables
- **ARP spoofing**: Address resolution protocol attacks in virtual networks
- **Virtual switch configuration**: Misconfigured virtual networking

**Virtual Network Isolation Failures:**
- **Cross-VM network communication**: Unintended communication between VMs
- **Virtual firewall bypass**: Circumventing virtual network security controls
- **Network monitoring gaps**: Lack of visibility into virtual network traffic
- **East-west traffic**: Unmonitored internal VM-to-VM communication

### 🛡️ Virtualization Security Architecture

#### **Hypervisor Hardening**

**Security Configuration:**
```bash
# VMware ESXi Hardening Examples
# Disable unnecessary services
esxcli system settings advanced set -o /Net/GuestIPHack -i 0
esxcli system settings advanced set -o /Mem/ShareForceSalting -i 2

# Configure VM isolation
vim-cmd vmsvc/getallvms
vim-cmd vmsvc/get.config <vmid>

# Network security settings
esxcli network vswitch standard policy security set -v vSwitch0 \
  --allow-promiscuous false --allow-mac-change false --allow-forged-transmits false
```

**VM Security Policies:**
- **Resource allocation limits**: CPU, memory, disk, and network limits
- **VM isolation settings**: Preventing VM-to-VM information leakage
- **Device access controls**: Restricting VM access to host devices
- **VM encryption**: Encrypting virtual machine files and memory

#### **Virtual Infrastructure Monitoring**

**Hypervisor Monitoring:**
- **Performance monitoring**: CPU, memory, storage, and network utilization
- **Security event logging**: Comprehensive logging of security-related events
- **Configuration monitoring**: Tracking changes to hypervisor configuration
- **Vulnerability scanning**: Regular scanning for hypervisor vulnerabilities

**VM Lifecycle Management:**
- **VM provisioning**: Secure VM creation and deployment processes
- **VM patching**: Coordinated patching of guest operating systems
- **VM retirement**: Secure deletion and disposal of virtual machines
- **VM backup and recovery**: Encrypted backup and secure recovery processes

### 🔧 Advanced Virtualization Security

#### **Micro-Segmentation and Zero Trust**

**Virtual Network Segmentation:**
```
Traditional Network Segmentation:
┌─────────┐    ┌─────────┐    ┌─────────┐
│  VLAN 1 │────│  VLAN 2 │────│  VLAN 3 │
└─────────┘    └─────────┘    └─────────┘

Micro-Segmentation:
┌───┐ ┌───┐ ┌───┐ ┌───┐ ┌───┐ ┌───┐
│VM1│ │VM2│ │VM3│ │VM4│ │VM5│ │VM6│
└─┬─┘ └─┬─┘ └─┬─┘ └─┬─┘ └─┬─┘ └─┬─┘
  └─────┴─────┴─────┴─────┴─────┘
        Individual VM Policies
```

**Software-Defined Security:**
- **Distributed firewall**: VM-level firewall policies
- **Virtual private networks**: Secure communication between VMs
- **Identity-based policies**: Access control based on VM identity
- **Behavioral analysis**: Monitoring VM behavior for anomalies

#### **Container-Based Virtualization Security**

**Container vs. VM Security:**
| Aspect | Virtual Machines | Containers |
|--------|------------------|------------|
| **Isolation** | Hardware-level | Process-level |
| **Attack Surface** | Hypervisor | Container runtime |
| **Resource Overhead** | High | Low |
| **Security Boundary** | Strong | Weaker |
| **Patch Management** | Guest OS patches | Host OS patches |

**Container Security Controls:**
- **Container runtime security**: Securing Docker, containerd, CRI-O
- **Image security scanning**: Vulnerability scanning of container images
- **Runtime monitoring**: Monitoring container behavior at runtime
- **Network policies**: Kubernetes NetworkPolicies for container communication

### 💡 Virtualization Security Best Practices

**Design Principles:**
- **Defense in depth**: Multiple layers of security controls
- **Least privilege**: Minimal permissions for all virtualization components
- **Secure by default**: Secure default configurations for all VMs
- **Regular updates**: Keeping hypervisors and guest systems updated

**Operational Security:**
- **Change management**: Formal processes for virtualization changes
- **Incident response**: Procedures for responding to virtualization incidents
- **Disaster recovery**: Secure backup and recovery for virtual infrastructure
- **Capacity planning**: Ensuring adequate resources for security controls

**Compliance and Audit:**
- **Virtualization governance**: Policies and procedures for virtual infrastructure
- **Audit logging**: Comprehensive logging for compliance and forensics
- **Regular assessments**: Periodic security assessments of virtual infrastructure
- **Vendor management**: Security oversight of virtualization technology providers

---",
                ]),
                'sort_order' => 4,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 5: Distributed Systems Vulnerabilities
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Distributed Systems Vulnerabilities

### 🌐 Distributed Systems Architecture

**Distributed System Components:**
```
┌─────────┐    ┌─────────┐    ┌─────────┐
│  Node A │◄──►│  Node B │◄──►│  Node C │
│         │    │         │    │         │
│ Service │    │ Service │    │ Service │
│ Storage │    │ Storage │    │ Storage │
└─────────┘    └─────────┘    └─────────┘
     ▲              ▲              ▲
     │              │              │
┌─────────────────────────────────────────┐
│         Distributed Coordination        │
│      (Consensus, Load Balancing)        │
└─────────────────────────────────────────┘
```

### 🎯 Distributed Systems Security Challenges

#### 1. **Consensus and Coordination Vulnerabilities**

**Byzantine Fault Tolerance Issues:**
- **Byzantine generals problem**: Achieving consensus with malicious nodes
- **51% attacks**: Controlling majority of nodes to manipulate consensus
- **Nothing-at-stake attacks**: Validators voting on multiple chains
- **Long-range attacks**: Rewriting history from early blocks/states

**Consensus Algorithm Vulnerabilities:**
```
Proof of Work (PoW):
├─ 51% attacks on network hashrate
├─ Selfish mining strategies
├─ Eclipse attacks on node connections
└─ Mining pool centralization

Proof of Stake (PoS):
├─ Nothing-at-stake problem
├─ Grinding attacks on randomness
├─ Validator centralization
└─ Slashing condition exploitation

Practical Byzantine Fault Tolerance (pBFT):
├─ View change attacks
├─ Message flooding attacks
├─ Primary node compromise
└─ Network partition exploitation
```

#### 2. **Network Partition and Split-Brain Vulnerabilities**

**CAP Theorem Security Implications:**
- **Consistency vs. Availability**: Security trade-offs during network partitions
- **Partition tolerance**: Maintaining security during network splits
- **Split-brain scenarios**: Multiple nodes believing they are authoritative
- **Data consistency**: Ensuring security policies remain consistent

**Distributed Denial of Service (DDoS):**
- **Amplification attacks**: Using distributed systems to amplify attack traffic
- **Resource exhaustion**: Overwhelming distributed system resources
- **Cascade failures**: Failures propagating through distributed systems
- **Sybil attacks**: Creating multiple fake identities to disrupt consensus

#### 3. **Inter-Node Communication Security**

**Message Passing Vulnerabilities:**
- **Message interception**: Eavesdropping on inter-node communication
- **Message tampering**: Modifying messages between nodes
- **Message replay**: Replaying old messages to cause state confusion
- **Message ordering**: Exploiting message delivery order dependencies

**Authentication and Authorization:**
- **Node identity verification**: Ensuring nodes are authentic
- **Message authentication**: Verifying message integrity and source
- **Authorization decisions**: Distributed authorization across nodes
- **Key distribution**: Secure distribution of cryptographic keys

### 🛡️ Distributed Systems Security Architecture

#### **Secure Communication Protocols**

**Inter-Node Communication Security:**
```
TLS/mTLS Implementation:
┌─────────┐    encrypted    ┌─────────┐
│  Node A │◄─────────────►│  Node B │
│   Cert  │   + mutual     │   Cert  │
│   Auth  │   authentication│   Auth  │
└─────────┘                └─────────┘

Gossip Protocol Security:
┌─────────┐    signed      ┌─────────┐
│  Node A │◄─────────────►│  Node B │
│  signs  │   messages     │verifies │
│  msgs   │                │ signs   │
└─────────┘                └─────────┘
```

**Message Security Patterns:**
- **Message signing**: Digital signatures for message authenticity
- **Message encryption**: Encrypting sensitive inter-node communications
- **Nonce management**: Preventing replay attacks with unique nonces
- **Timestamp validation**: Ensuring message freshness and ordering

#### **Distributed Authentication and Authorization**

**Identity Management:**
- **Distributed identity**: Managing identities across multiple nodes
- **Certificate authority**: Distributed PKI for node certificates
- **Identity federation**: Connecting distributed identity systems
- **Revocation management**: Handling compromised node identities

**Access Control:**
- **Distributed RBAC**: Role-based access control across nodes
- **Capability-based security**: Fine-grained permissions for distributed operations
- **Multi-party authorization**: Requiring multiple nodes for sensitive operations
- **Policy synchronization**: Keeping access policies consistent across nodes

### 🔧 Distributed Security Implementation

#### **Blockchain and Distributed Ledger Security**

**Cryptographic Security:**
```python
# Example: Secure Block Creation
import hashlib
import json
from typing import Dict, List

class SecureBlock:
    def __init__(self, transactions: List[Dict], previous_hash: str, nonce: int = 0):
        self.timestamp = time.time()
        self.transactions = transactions
        self.previous_hash = previous_hash
        self.nonce = nonce
        self.hash = self.calculate_hash()
    
    def calculate_hash(self) -> str:
        block_data = {
            'timestamp': self.timestamp,
            'transactions': self.transactions,
            'previous_hash': self.previous_hash,
            'nonce': self.nonce
        }
        block_string = json.dumps(block_data, sort_keys=True)
        return hashlib.sha256(block_string.encode()).hexdigest()
    
    def mine_block(self, difficulty: int):
        target = '0' * difficulty
        while self.hash[:difficulty] != target:
            self.nonce += 1
            self.hash = self.calculate_hash()
        print(f'Block mined: {self.hash}')
```

**Smart Contract Security:**
- **Contract auditing**: Security review of smart contract code
- **Formal verification**: Mathematical proof of contract correctness
- **Access control**: Proper permission management in contracts
- **Reentrancy protection**: Preventing recursive call attacks

#### **Microservices Security in Distributed Systems**

**Service Mesh Security:**
- **Mutual TLS**: Automatic mTLS between all services
- **Traffic policies**: Fine-grained traffic control and routing
- **Security policies**: Distributed enforcement of security policies
- **Observability**: Comprehensive monitoring of service interactions

**Distributed Tracing Security:**
- **Trace correlation**: Securely correlating requests across services
- **Sensitive data handling**: Preventing sensitive data in traces
- **Access control**: Controlling access to distributed tracing data
- **Audit trails**: Comprehensive audit trails across distributed services

### 💡 Distributed Systems Security Best Practices

#### **Resilience and Fault Tolerance**

**Security-First Design:**
- **Fail securely**: Ensuring security failures don't compromise the system
- **Graceful degradation**: Maintaining security during partial system failures
- **Circuit breakers**: Preventing cascade failures in security systems
- **Bulkhead isolation**: Isolating failures to prevent system-wide impact

**Disaster Recovery:**
- **Distributed backups**: Secure backup strategies for distributed data
- **Byzantine recovery**: Recovering from malicious node compromise
- **State synchronization**: Securely synchronizing state after recovery
- **Network partition recovery**: Restoring security after network splits

#### **Monitoring and Incident Response**

**Distributed Security Monitoring:**
```
Global Security View:
┌─────────────────────────────────────────┐
│         Security Operations Center      │
├─────────────────────────────────────────┤
│  Node A  │  Node B  │  Node C  │ ...    │
│ Metrics  │ Metrics  │ Metrics  │        │
│  Logs    │  Logs    │  Logs    │        │
│ Alerts   │ Alerts   │ Alerts   │        │
└─────────────────────────────────────────┘
```

**Incident Response:**
- **Distributed forensics**: Analyzing security incidents across nodes
- **Coordinated response**: Responding to incidents affecting multiple nodes
- **Isolation procedures**: Isolating compromised nodes from the network
- **Recovery coordination**: Coordinating recovery across distributed systems

### 🎯 Summary: Cloud and Distributed Security

**Key Takeaways:**

**Cloud Security:**
- ✅ Understand shared responsibility models for each service type
- ✅ Implement proper identity and access management across cloud services
- ✅ Monitor and audit all cloud resource configurations and changes

**Virtualization Security:**
- ✅ Secure hypervisors and prevent VM escape attacks
- ✅ Implement proper network segmentation and isolation
- ✅ Monitor virtual infrastructure for security anomalies

**Distributed Systems Security:**
- ✅ Design for Byzantine fault tolerance and consensus security
- ✅ Implement secure inter-node communication and authentication
- ✅ Plan for network partitions and system-wide security incidents

**Integrated Approach:**
- ✅ Apply defense-in-depth across all cloud and distributed components
- ✅ Implement comprehensive monitoring and incident response
- ✅ Maintain security consistency across distributed infrastructure

**Next Steps**: This foundation in cloud and distributed systems security prepares you for understanding edge, embedded, and IoT systems, where these distributed principles meet resource-constrained environments.

---",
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

        $this->command->info('✓ D3L5T3 Cloud & Virtualized Systems Vulnerabilities seeding completed successfully!');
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
            'topic_id' => $topicId,
            'title' => $title,
            'content' => json_encode([
                'description' => $description,
                'learning_objectives' => [
                    'Assess cloud service model vulnerabilities (SaaS, IaaS, PaaS)',
                    'Evaluate virtualization security risks and hypervisor vulnerabilities',
                    'Analyze distributed system consensus and coordination vulnerabilities',
                    'Design secure cloud and virtualized infrastructure architectures',
                    'Implement shared responsibility model security controls',
                    'Create comprehensive monitoring for distributed systems',
                ],
                'prerequisites' => [
                    'Understanding of cloud computing fundamentals',
                    'Knowledge of virtualization technologies',
                    'Familiarity with distributed systems concepts',
                    'Basic understanding of network security principles',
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
