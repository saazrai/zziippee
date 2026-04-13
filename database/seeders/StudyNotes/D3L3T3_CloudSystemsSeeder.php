<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D3L3T3_CloudSystemsSeeder extends Seeder
{
    /**
     * Domain 3, Lesson 3, Topic: Cloud-based Systems Vulnerabilities
     * (Cloud-based systems SaaS/IaaS/PaaS, Virtualized systems, Distributed systems)
     *
     * This seeder creates study notes for cloud and virtualization vulnerabilities
     * following the topic-based structure required by the database schema.
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 3, Lesson 3: Cloud Systems Vulnerabilities...');

        // Find the topic by code
        $topicId = $this->getTopicIdByCode('Cloud Based Systems');
        if (! $topicId) {
            $this->command->error('❌ Topic Cloud Based Systems not found. Please run CISSPSeeder first.');

            return;
        }

        // Create study note
        $studyNoteId = $this->createStudyNote(
            $topicId,
            'Cloud & Virtualized Systems Vulnerabilities: SaaS, IaaS, PaaS, SASE & Virtualization',
            'Master vulnerability assessment and mitigation strategies for cloud service models, virtualized infrastructure, SASE architectures, and distributed computing environments.'
        );

        // Study Note Blocks
        $studyNoteBlocks = [
            // Introduction: Cloud Computing Architecture and Security Models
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
- **Understand** virtualization architecture and hypervisor vulnerabilities

☁️ **Cloud Security Goals:**
- **Assess** vulnerabilities specific to SaaS, IaaS, and PaaS environments
- **Analyze** multi-tenancy risks and isolation failures
- **Evaluate** cloud-specific attack vectors and mitigation strategies

🔒 **Advanced Security Goals:**
- **Design** secure hybrid and multi-cloud architectures
- **Implement** cloud security controls using CSA guidelines
- **Master** SASE principles and zero-trust cloud architectures

---

## Foundation: Cloud Computing and Service Models

### ☁️ What is Cloud Computing?

**NIST Definition (SP 800-145)**: A model for enabling ubiquitous, convenient, on-demand network access to a shared pool of configurable computing resources that can be rapidly provisioned and released with minimal management effort.

### 📊 Essential Cloud Characteristics

1. **On-demand self-service** - Provision resources automatically
2. **Broad network access** - Available over standard networks
3. **Resource pooling** - Multi-tenant resource sharing
4. **Rapid elasticity** - Scale up/down quickly
5. **Measured service** - Pay-per-use metering

### 🏗️ Cloud Service Models

#### Software as a Service (SaaS)
- **Customer manages**: User access and data
- **Provider manages**: Everything else
- **Examples**: Microsoft 365, Salesforce, Gmail
- **Key vulnerabilities**: Data breaches, account hijacking

#### Platform as a Service (PaaS)
- **Customer manages**: Applications and data
- **Provider manages**: Runtime, middleware, OS, infrastructure
- **Examples**: AWS Elastic Beanstalk, Azure App Service
- **Key vulnerabilities**: Insecure APIs, malicious insiders

#### Infrastructure as a Service (IaaS)
- **Customer manages**: OS, applications, data, runtime
- **Provider manages**: Virtualization, hardware, network
- **Examples**: AWS EC2, Azure VMs, Google Compute Engine
- **Key vulnerabilities**: VM escape, side-channel attacks

### 🚀 Deployment Models

1. **Public Cloud** - Available to general public
2. **Private Cloud** - Exclusive use by single organization
3. **Community Cloud** - Shared by specific community
4. **Hybrid Cloud** - Combination of two or more models

---',
                ]),
                'sort_order' => 1,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 2: Shared Responsibility Model and Cloud Vulnerabilities
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## The Shared Responsibility Model

### 🤝 Understanding Shared Responsibility

The shared responsibility model defines security obligations between cloud providers and customers. Understanding this model is **critical** for cloud security.

### 📊 Responsibility Matrix by Service Model

| Component | IaaS | PaaS | SaaS |
|-----------|------|------|------|
| **Data** | Customer | Customer | Customer |
| **Applications** | Customer | Customer | Provider |
| **Runtime** | Customer | Provider | Provider |
| **Middleware** | Customer | Provider | Provider |
| **Operating System** | Customer | Provider | Provider |
| **Virtualization** | Provider | Provider | Provider |
| **Hardware** | Provider | Provider | Provider |
| **Network** | Shared | Shared | Provider |
| **Physical Security** | Provider | Provider | Provider |

### ⚠️ Common Misconceptions

1. **\"The cloud provider handles all security\"** - FALSE
   - Customers always responsible for data and access
   - Security OF the cloud vs. Security IN the cloud

2. **\"Cloud is less secure than on-premises\"** - DEPENDS
   - Cloud providers often have better security resources
   - But misconfiguration is customer responsibility

3. **\"Compliance transfers to provider\"** - FALSE
   - Customer retains compliance obligations
   - Provider attestations support but don't replace

## Cloud-Specific Vulnerabilities

### 🎯 Top Cloud Security Threats (CSA Egregious 11)

1. **Data Breaches**
   - Multi-tenancy increases impact
   - Encryption key management critical
   - API security paramount

2. **Misconfiguration and Inadequate Change Control**
   - #1 cause of cloud breaches
   - Default settings often insecure
   - Infrastructure as Code (IaC) errors

3. **Lack of Cloud Security Architecture**
   - Lift-and-shift without security redesign
   - Perimeter-based security ineffective
   - Identity becomes new perimeter

4. **Insufficient Identity & Access Management**
   - Weak authentication mechanisms
   - Over-privileged service accounts
   - Poor secret management

5. **Account Hijacking**
   - Phishing cloud credentials
   - Session hijacking
   - Insider threats amplified

6. **Insecure Interfaces and APIs**
   - API keys exposed in code
   - No rate limiting
   - Weak authentication

7. **Denial of Service**
   - Resource exhaustion attacks
   - Economic denial of sustainability
   - Auto-scaling abuse

8. **Malicious Insiders**
   - Cloud admin privileges
   - Data exfiltration easier
   - Audit log tampering

9. **Abuse of Cloud Services**
   - Cryptomining
   - Command & control hosting
   - Phishing infrastructure

10. **Shared Technology Vulnerabilities**
    - Hypervisor exploits
    - Side-channel attacks
    - Container escapes

11. **CSP Data Loss**
    - Provider outages
    - Data deletion errors
    - Jurisdictional seizure

---",
                ]),
                'sort_order' => 2,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 3: Virtualization Vulnerabilities
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Virtualization and Hypervisor Vulnerabilities

### 🖥️ Virtualization Architecture

**Virtualization** abstracts physical hardware to create multiple virtual machines (VMs) that share resources.

### 📊 Hypervisor Types

#### Type 1 (Bare Metal)
- Runs directly on hardware
- Examples: VMware ESXi, Microsoft Hyper-V, Xen
- More secure, less attack surface
- Used in enterprise and cloud

#### Type 2 (Hosted)
- Runs on host OS
- Examples: VMware Workstation, VirtualBox
- Larger attack surface
- Used for development/testing

### 🎯 Key Virtualization Vulnerabilities

#### 1. VM Escape
**Definition**: Breaking out of VM to access hypervisor or other VMs

**Attack Vectors:**
- Hypervisor bugs
- Device driver vulnerabilities
- Shared resource exploitation

**Real Example**: Cloudburst (CVE-2009-1244)
- VMware vulnerability
- Display function exploit
- Guest to host code execution

**Mitigations:**
- Keep hypervisors patched
- Minimize VM tools installation
- Network segmentation between VMs

#### 2. Resource Contention & Side-Channel Attacks
**Types:**
- CPU cache timing attacks
- Memory deduplication attacks
- Network traffic analysis

**Spectre/Meltdown Impact:**
- Cross-VM data leakage
- Breaks fundamental isolation
- Performance vs. security trade-off

#### 3. Virtual Machine Sprawl
**Risks:**
- Untracked VMs
- Inconsistent patching
- Orphaned resources
- Compliance violations

**Controls:**
- VM lifecycle management
- Automated discovery
- Template management
- Regular audits

#### 4. Virtual Network Vulnerabilities
**Challenges:**
- Virtual switch misconfigurations
- VLAN hopping
- ARP spoofing in virtual networks
- East-west traffic visibility

**Solutions:**
- Micro-segmentation
- Virtual firewalls
- Network virtualization overlays
- Software-defined networking (SDN)

### 🛡️ Virtualization Security Best Practices

1. **Hypervisor Hardening**
   - Remove unnecessary services
   - Disable unused features
   - Implement least privilege
   - Regular security updates

2. **VM Isolation**
   - Network segmentation
   - Resource limits
   - Separate security zones
   - Encrypted VM storage

3. **Management Interface Security**
   - Strong authentication
   - Encrypted management traffic
   - Audit logging
   - Privileged access management

4. **Template Security**
   - Hardened base images
   - Regular updates
   - Configuration management
   - Vulnerability scanning

---',
                ]),
                'sort_order' => 3,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 4: Quiz - Cloud Models and Shared Responsibility
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'question_type_id' => 1, // MCQ
                'content' => json_encode([
                    'question' => 'In a PaaS environment, who is responsible for patching the operating system?',
                    'options' => [
                        'The customer is always responsible',
                        'The cloud service provider is responsible',
                        'It is a shared responsibility',
                        'The customer can choose who is responsible',
                    ],
                    'correct_options' => ['The cloud service provider is responsible'],
                    'justifications' => [
                        'Incorrect. In PaaS, the provider manages the OS.',
                        'Correct! In PaaS, the cloud provider manages the operating system, runtime, and middleware. The customer only manages applications and data.',
                        'Incorrect. OS management is clearly the provider\'s responsibility in PaaS.',
                        'Incorrect. The responsibility model is fixed for each service type.',
                    ],
                ]),
                'sort_order' => 4,
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 5: Container and Kubernetes Security
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Container and Kubernetes Security Vulnerabilities

### 📦 Container Architecture Risks

Containers share the host kernel, creating unique security challenges compared to VMs.

### 🎯 Container-Specific Vulnerabilities

#### 1. Container Escape
**Risk**: Breaking out of container to access host
**Causes:**
- Kernel vulnerabilities
- Misconfigured capabilities
- Privileged containers
- Mount namespace abuse

**Example**: RunC vulnerability (CVE-2019-5736)
- Container runtime exploit
- Overwrite host RunC binary
- Full host compromise

#### 2. Image Vulnerabilities
**Common Issues:**
- Vulnerable base images
- Embedded secrets
- Malicious images
- Supply chain attacks

**Image Scanning Best Practices:**
```dockerfile
# Bad Practice
FROM ubuntu:latest
RUN apt-get update && apt-get install -y curl
ENV API_KEY=hardcoded_secret

# Good Practice
FROM ubuntu:22.04@sha256:specific_hash
RUN apt-get update && apt-get install -y curl=specific_version
# Use secrets management, not ENV
```

#### 3. Orchestration Vulnerabilities (Kubernetes)

**Control Plane Risks:**
- API server exposure
- RBAC misconfigurations
- Secrets management
- Admission controller bypass

**Node Security Issues:**
- Kubelet API access
- Container runtime exploits
- Network policy gaps
- Pod security policies

**Real Attack Scenario:**
1. Compromise web app pod
2. Access Kubernetes API via service account
3. List secrets across namespaces
4. Escalate to cluster admin
5. Deploy cryptominer across cluster

### 🛡️ Container Security Best Practices

#### Image Security
- Scan images in CI/CD pipeline
- Use minimal base images (Alpine, Distroless)
- Sign images (Docker Content Trust)
- Private registry with access controls

#### Runtime Security
- Read-only root filesystems
- Drop unnecessary capabilities
- User namespaces
- SELinux/AppArmor profiles
- Network policies

#### Kubernetes Hardening
```yaml
# Pod Security Policy Example
apiVersion: policy/v1beta1
kind: PodSecurityPolicy
metadata:
  name: restricted
spec:
  privileged: false
  allowPrivilegeEscalation: false
  requiredDropCapabilities:
    - ALL
  volumes:
    - 'configMap'
    - 'emptyDir'
    - 'projected'
    - 'secret'
    - 'downwardAPI'
    - 'persistentVolumeClaim'
  runAsUser:
    rule: 'MustRunAsNonRoot'
  seLinux:
    rule: 'RunAsAny'
  fsGroup:
    rule: 'RunAsAny'
```

### 🔍 Container Threat Detection

1. **Behavioral Monitoring**
   - Unexpected process execution
   - Unusual network connections
   - File system modifications
   - Privilege escalation attempts

2. **Falco Rules Example:**
```yaml
- rule: Terminal shell in container
  desc: Detect shell spawned in container
  condition: >
    spawned_process and container and
    proc.name in (shell_binaries)
  output: >
    Shell spawned in container (user=%user.name
    container_id=%container.id image=%container.image.repository)
  priority: WARNING
```

---",
                ]),
                'sort_order' => 5,
                'difficulty_levels' => json_encode(['advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 6: SASE and Zero Trust Cloud Architecture
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## SASE and Zero Trust Cloud Architecture

### 🌐 Secure Access Service Edge (SASE)

**Definition**: Convergence of network and security services delivered from the cloud edge.

### 🏗️ SASE Components

1. **Software-Defined WAN (SD-WAN)**
   - Dynamic path selection
   - Application-aware routing
   - Encrypted tunnels
   - Quality of Service (QoS)

2. **Cloud Access Security Broker (CASB)**
   - Visibility into cloud usage
   - Data loss prevention
   - Threat protection
   - Compliance enforcement

3. **Zero Trust Network Access (ZTNA)**
   - Identity-based access
   - Micro-segmentation
   - Least privilege enforcement
   - Continuous verification

4. **Secure Web Gateway (SWG)**
   - URL filtering
   - Malware scanning
   - SSL/TLS inspection
   - Data loss prevention

5. **Firewall as a Service (FWaaS)**
   - Cloud-delivered firewall
   - Intrusion prevention
   - Advanced threat protection
   - Unified policy management

### 🎯 SASE Security Benefits

**Traditional Perimeter Problems:**
- Castle-and-moat obsolete
- Remote users bypass security
- Cloud traffic hairpinning
- Complexity and latency

**SASE Solutions:**
- Security follows users
- Direct-to-cloud connectivity
- Consistent policy enforcement
- Reduced attack surface

### 🔒 Zero Trust in Cloud Environments

#### Core Principles
1. **Never Trust, Always Verify**
   - No implicit trust
   - Continuous authentication
   - Risk-based access

2. **Least Privilege Access**
   - Just-in-time permissions
   - Attribute-based access
   - Regular access reviews

3. **Assume Breach**
   - Minimize blast radius
   - Micro-segmentation
   - Encryption everywhere

#### Implementation Strategy
```mermaid
graph TD
    A[User/Device] -->|Authenticate| B[Identity Provider]
    B -->|Token| C[Policy Engine]
    C -->|Evaluate| D{Access Decision}
    D -->|Allow| E[Resource Access]
    D -->|Deny| F[Block]
    E -->|Monitor| G[SIEM/Analytics]
```

### 🚨 SASE Implementation Challenges

1. **Vendor Lock-in**
   - Proprietary implementations
   - Migration complexity
   - Integration limitations

2. **Performance Concerns**
   - Latency introduction
   - Inspection overhead
   - Geographic coverage

3. **Cultural Change**
   - DevOps resistance
   - Legacy app compatibility
   - Training requirements

---',
                ]),
                'sort_order' => 6,
                'difficulty_levels' => json_encode(['advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 7: Quiz - Virtualization and Container Security
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'question_type_id' => 1, // MCQ
                'content' => json_encode([
                    'question' => 'What is the primary security advantage of Type 1 hypervisors over Type 2?',
                    'options' => [
                        'They are free and open source',
                        'They have a smaller attack surface',
                        'They support more guest operating systems',
                        'They provide better performance',
                    ],
                    'correct_options' => ['They have a smaller attack surface'],
                    'justifications' => [
                        'Incorrect. Licensing model doesn\'t determine security.',
                        'Correct! Type 1 hypervisors run directly on hardware without a host OS, providing a smaller attack surface and fewer vulnerabilities.',
                        'Incorrect. Guest OS support is not a security advantage.',
                        'Incorrect. While performance may be better, the question asks about security advantages.',
                    ],
                ]),
                'sort_order' => 7,
                'difficulty_levels' => json_encode(['intermediate']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 8: Cloud Security Controls and Mitigation
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Cloud Security Controls and Mitigation Strategies

### 🛡️ Defense in Depth for Cloud

Implement multiple layers of security controls to protect cloud resources.

### 📊 Cloud Security Control Categories

#### 1. Identity and Access Management (IAM)
**Key Controls:**
- Multi-factor authentication (MFA)
- Single sign-on (SSO)
- Privileged access management (PAM)
- Just-in-time access
- Service account governance

**Best Practices:**
```json
{
  "Version": "2012-10-17",
  "Statement": [{
    "Effect": "Allow",
    "Principal": {"AWS": "arn:aws:iam::123456789012:role/specific-role"},
    "Action": "s3:GetObject",
    "Resource": "arn:aws:s3:::my-bucket/specific-prefix/*",
    "Condition": {
      "IpAddress": {"aws:SourceIp": "203.0.113.0/24"},
      "StringEquals": {"s3:ExistingObjectTag/classification": "public"}
    }
  }]
}
```

#### 2. Data Protection
**Encryption Controls:**
- Encryption at rest (AES-256)
- Encryption in transit (TLS 1.3)
- Key management (HSM, KMS)
- Tokenization for sensitive data
- Format-preserving encryption

**Data Loss Prevention:**
- Content inspection
- Contextual analysis
- User behavior analytics
- Automated remediation

#### 3. Network Security
**Cloud-Native Controls:**
- Security groups (stateful firewall)
- Network ACLs (stateless firewall)
- VPC peering and transit gateways
- Private endpoints
- Web Application Firewall (WAF)

**Advanced Network Protection:**
```yaml
# Example: AWS Security Group
SecurityGroup:
  Type: AWS::EC2::SecurityGroup
  Properties:
    GroupDescription: Web tier security group
    VpcId: !Ref VPC
    SecurityGroupIngress:
      - IpProtocol: tcp
        FromPort: 443
        ToPort: 443
        SourceSecurityGroupId: !Ref ALBSecurityGroup
    SecurityGroupEgress:
      - IpProtocol: tcp
        FromPort: 3306
        ToPort: 3306
        DestinationSecurityGroupId: !Ref DBSecurityGroup
```

#### 4. Monitoring and Incident Response
**Essential Capabilities:**
- Cloud-native logging (CloudTrail, Flow Logs)
- SIEM integration
- Automated threat detection
- Incident response automation
- Forensics readiness

**Detection Use Cases:**
- Unusual API calls
- Geographic anomalies
- Privilege escalation
- Data exfiltration
- Resource abuse

### 🔄 Continuous Compliance

#### Compliance as Code
```yaml
# Example: Cloud Custodian Policy
policies:
  - name: encrypted-ebs-volumes
    resource: ebs
    filters:
      - Encrypted: false
    actions:
      - type: mark-for-op
        tag: compliance-status
        value: non-compliant
        op: terminate
        days: 7
```

#### Automated Remediation
1. **Policy Violations**
   - Auto-remediate misconfigurations
   - Notify responsible teams
   - Track exceptions

2. **Drift Detection**
   - Infrastructure as Code baseline
   - Continuous scanning
   - Automated rollback

### 🎯 Cloud Security Maturity Model

**Level 1: Basic**
- Manual security controls
- Reactive incident response
- Limited visibility

**Level 2: Managed**
- Some automation
- Basic monitoring
- Documented procedures

**Level 3: Defined**
- Policy as code
- Proactive threat hunting
- Integrated tooling

**Level 4: Optimized**
- Full automation
- Predictive analytics
- Continuous improvement

**Level 5: Innovative**
- AI/ML security
- Zero trust architecture
- Self-healing infrastructure

---',
                ]),
                'sort_order' => 8,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 9: Quiz - Cloud Security Controls
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'question_type_id' => 1, // MCQ
                'content' => json_encode([
                    'question' => 'Which of the following is the MOST effective control against VM escape attacks?',
                    'options' => [
                        'Installing antivirus on all VMs',
                        'Keeping the hypervisor patched and updated',
                        'Encrypting VM storage',
                        'Implementing network segmentation between VMs',
                    ],
                    'correct_options' => ['Keeping the hypervisor patched and updated'],
                    'justifications' => [
                        'Incorrect. Antivirus in VMs won\'t prevent hypervisor exploits.',
                        'Correct! VM escape attacks exploit hypervisor vulnerabilities. Keeping the hypervisor patched is the most direct and effective control.',
                        'Incorrect. Encryption protects data at rest but not against VM escape.',
                        'Incorrect. Network segmentation helps limit lateral movement but doesn\'t prevent VM escape.',
                    ],
                ]),
                'sort_order' => 9,
                'difficulty_levels' => json_encode(['intermediate']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 10: Summary and Best Practices
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Summary: Cloud & Virtualized Systems Security

### 🎯 Key Takeaways

#### Cloud Security Fundamentals
- **Shared Responsibility Model** is critical - know who secures what
- **Service Models** (IaaS/PaaS/SaaS) determine security boundaries
- **Multi-tenancy** introduces unique risks requiring strong isolation

#### Major Vulnerability Categories
1. **Configuration Issues** - #1 cause of cloud breaches
2. **Identity & Access** - Cloud identity is the new perimeter
3. **API Security** - Exposed APIs are prime attack vectors
4. **Data Protection** - Encryption keys need careful management

#### Virtualization Risks
- **VM Escape** - Breaking isolation between VMs
- **Side-Channel Attacks** - Exploiting shared resources
- **Virtual Sprawl** - Unmanaged VM proliferation
- **Management Interface** - Hypervisor admin access

#### Container Challenges
- **Shared Kernel** - Less isolation than VMs
- **Image Security** - Supply chain vulnerabilities
- **Orchestration** - Kubernetes misconfigurations
- **Runtime Protection** - Dynamic threat detection

### 🛡️ Essential Security Controls

#### Technical Controls
1. **Encryption Everywhere** - At rest, in transit, in use
2. **Micro-segmentation** - Limit blast radius
3. **SASE Architecture** - Security at the edge
4. **Zero Trust** - Never trust, always verify

#### Operational Controls
1. **Continuous Monitoring** - Real-time threat detection
2. **Automated Response** - Quick remediation
3. **Compliance as Code** - Policy automation
4. **DevSecOps Integration** - Shift security left

### 📚 CISSP Exam Focus Areas

**Remember These Concepts:**
- Shared responsibility model boundaries
- Hypervisor types and vulnerabilities
- Container vs. VM isolation differences
- SASE components and benefits
- Cloud-specific threats (CSA Egregious 11)

**Common Exam Scenarios:**
- Determining responsibility in cloud breaches
- Selecting appropriate controls for virtualization
- Identifying cloud-specific vulnerabilities
- Applying zero trust principles

### 🔄 Continuous Learning

Cloud security evolves rapidly. Stay current with:
- Cloud Security Alliance (CSA) guidance
- Provider security bulletins
- NIST cloud security publications
- Industry threat reports

**Remember**: In cloud security, yesterday's best practice may be today's vulnerability. Continuous learning and adaptation are essential!

---

### 🎓 You've Mastered Cloud & Virtualized Systems Security!

You now understand:
- Cloud service and deployment models
- Shared responsibility boundaries
- Virtualization and container vulnerabilities
- SASE and zero trust architectures
- Comprehensive mitigation strategies

Apply this knowledge to architect secure cloud solutions and ace your CISSP exam! 🚀",
                ]),
                'sort_order' => 10,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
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

        $this->command->info('✓ Cloud Systems Vulnerabilities seeding completed successfully!');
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
            'description' => $description,
            'content' => json_encode([
                'description' => $description,
                'learning_objectives' => [
                    'Define cloud service models and their security implications',
                    'Understand shared responsibility models',
                    'Identify virtualization and container vulnerabilities',
                    'Apply cloud security controls and best practices',
                    'Design secure cloud architectures using SASE and zero trust',
                ],
                'difficulty_levels' => ['beginner', 'intermediate', 'advanced'],
            ]),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        // Check if study note already exists
        $existingNote = DB::table('study_notes')
            ->where('studynoteable_type', 'App\\Models\\Topic')
            ->where('studynoteable_id', $topicId)
            ->first();

        if ($existingNote) {
            DB::table('study_notes')
                ->where('id', $existingNote->id)
                ->update($studyNoteData);

            return $existingNote->id;
        }

        return DB::table('study_notes')->insertGetId($studyNoteData, 'study_note_id');
    }
}
