<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D3L1T1_SecureDesignPrinciplesSeeder extends Seeder
{
    /**
     * Domain 3, Lesson 1: Secure Design Principles
     * Study Notes Seeder
     *
     * This seeder creates comprehensive study notes covering all secure design principles:
     * - Foundational Principles: Least privilege, Secure defaults, Fail securely, Keep it simple
     * - Strategic Controls: Threat modeling, Defense in depth, Segregation of Duties
     * - Modern Trust & Privacy: Zero trust, Trust but verify, Privacy by design
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 3, Lesson 1: Secure Design Principles...');

        // Find the lesson
        $lessonId = $this->getLessonIdByCode('secure-design-principles');
        if (! $lessonId) {
            $this->command->error('❌ Lesson secure-design-principles not found. Please run CISSPSeeder first.');

            return;
        }

        // Create study note for the lesson
        $studyNoteId = $this->createStudyNoteForLesson(
            $lessonId,
            'Secure Design Principles: Building Security Into Systems',
            'Master the fundamental principles of secure system design, from foundational concepts like least privilege to modern approaches like zero trust and privacy by design.'
        );

        $timestamp = now();

        // Study Note Blocks
        $studyNoteBlocks = [
            // Introduction: Foundational Principles Overview (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 🏗️ Foundational Principles

These four principles form the cornerstone of secure system design:

### 1. Least Privilege 🔐

**The Principle**: Give users and processes only the minimum access they need to do their job - nothing more.

**Real-World Analogy**: Think of it like hotel keycards. Your card opens your room, maybe the gym and pool, but not other guest rooms or the manager's office. You have the least privilege needed for your stay.

**Why It Matters**: 
- Limits damage if an account is compromised
- Reduces accidental errors
- Makes auditing easier

**Example**:
```
❌ BAD: Giving all developers admin access \"just in case\"
✅ GOOD: Developers get read/write to their code, read-only to others
```

### 2. Secure Defaults 🛡️

**The Principle**: Systems should be secure \"out of the box\" without requiring configuration.

**Real-World Analogy**: A new smartphone comes with the screen lock enabled by default. You have to actively choose to disable it.

**Why It Matters**:
- Many users never change defaults
- Reduces configuration errors
- Ensures baseline security

**Example**:
```
❌ BAD: New database installs with blank admin password
✅ GOOD: Forces password creation during setup
```

### 3. Fail Securely 🚫

**The Principle**: When systems fail, they should fail \"closed\" (deny access) not \"open\" (allow access).

**Real-World Analogy**: If a building's electronic locks lose power, they stay locked rather than opening.

**Why It Matters**:
- Prevents security bypasses during failures
- Maintains confidentiality during errors
- Reduces exploitation opportunities

### 4. Keep It Simple and Small 📦

**The Principle**: Simple systems have fewer bugs and are easier to secure.

**Real-World Analogy**: A basic padlock is more reliable than a complex electronic lock with many features that could fail.

**Why It Matters**:
- Fewer components = fewer vulnerabilities
- Easier to understand and audit
- Lower maintenance burden",
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Quiz - Foundational Principles (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A company gives all employees administrator access to their workstations to avoid helpdesk calls. Which secure design principle does this violate?',
                    'options' => [
                        'Secure defaults',
                        'Least privilege',
                        'Fail securely',
                        'Defense in depth',
                    ],
                    'correct_options' => ['Least privilege'],
                    'explanation' => 'This violates the principle of least privilege. Employees should only have the access rights necessary for their job functions. Administrator access should be reserved for IT staff who actually need it. Giving everyone admin rights increases the risk of malware, accidental system changes, and insider threats.',
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Strategic Controls (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 🎯 Strategic Controls

Moving beyond individual security measures, these principles guide how we design comprehensive security strategies:

### 5. Threat Modeling 🎭

**The Principle**: Systematically identify and evaluate potential threats before building systems.

**The Process**:
```
1. Identify Assets → What are we protecting?
2. Identify Threats → Who might attack and how?
3. Identify Vulnerabilities → Where are we weak?
4. Assess Risk → What's the likelihood and impact?
5. Mitigate → How do we reduce the risk?
```

**Common Threat Modeling Frameworks**:
- **STRIDE**: Spoofing, Tampering, Repudiation, Information disclosure, DoS, Elevation of privilege
- **PASTA**: Process for Attack Simulation and Threat Analysis
- **OCTAVE**: Operationally Critical Threat, Asset, and Vulnerability Evaluation

**Real Application**: Before building an e-commerce site, model threats like:
- Payment card theft
- Customer data breach
- Inventory manipulation
- DDoS attacks

### 6. Defense in Depth 🏰

**The Principle**: Layer multiple security controls so if one fails, others still protect.

**The Castle Analogy**:
```
Castle Security:          System Security:
├─ Moat                  ├─ Firewall
├─ Outer wall            ├─ IDS/IPS
├─ Inner wall            ├─ Network segmentation
├─ Guards                ├─ Access controls
├─ Keep                  ├─ Encryption
└─ Treasure vault        └─ Data classification
```

**Implementation Layers**:
1. **Perimeter**: Firewalls, DMZ
2. **Network**: Segmentation, IDS/IPS
3. **Host**: Hardening, antivirus
4. **Application**: Input validation, authentication
5. **Data**: Encryption, access controls

### 7. Segregation of Duties (SoD) 👥

**The Principle**: Critical tasks should require multiple people to complete, preventing fraud and errors.

**Classic Example**: In financial systems:
- Person A: Creates purchase order
- Person B: Approves purchase order
- Person C: Processes payment
- Person D: Reconciles accounts

**IT Implementation**:
- **Code Development**: Developer writes, different person reviews, third deploys
- **Access Management**: One requests, another approves, third audits
- **Backup/Restore**: Different people for backup creation and restore testing

**Benefits**:
- Prevents single person from committing fraud
- Catches errors through multiple reviews
- Creates accountability trail",
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Strategic Controls Deep Dive (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 🔄 Implementing Strategic Controls

### Threat Modeling in Practice

**STRIDE Analysis Example - Online Banking System**:

| Threat Type | Example | Mitigation |
|------------|---------|------------|
| **Spoofing** | Fake bank website | SSL certificates, HSTS |
| **Tampering** | Modify transaction data | Digital signatures, integrity checks |
| **Repudiation** | Deny making transfer | Audit logs, transaction confirmations |
| **Information Disclosure** | Steal account numbers | Encryption, access controls |
| **Denial of Service** | Flood login page | Rate limiting, CDN |
| **Elevation of Privilege** | User becomes admin | Proper authorization, least privilege |

### Defense in Depth - Practical Layers

**Protecting Credit Card Data**:
```
Layer 1: Network Security
├─ Firewall rules restricting access
├─ Network segmentation (PCI DSS zones)
└─ Intrusion detection systems

Layer 2: Application Security
├─ Input validation (prevent SQLi)
├─ Strong authentication (MFA)
└─ Session management

Layer 3: Data Security
├─ Encryption at rest (AES-256)
├─ Encryption in transit (TLS 1.3)
└─ Tokenization of card numbers

Layer 4: Physical Security
├─ Locked server rooms
├─ Security cameras
└─ Access logs
```

### SoD Implementation Challenges

**Small Organization Solutions**:
- **Compensating Controls**: If you can't separate duties, add monitoring
- **Temporal Separation**: Same person, different times, with mandatory waiting periods
- **External Review**: Use third parties for critical validations
- **Automated Controls**: Use systems to enforce separations

**Example - Small IT Team**:
```
Developer makes change → Automated testing → Peer review required →
Manager approval → Automated deployment → Audit log review
```",
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Quiz - Strategic Controls (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A financial company implements the following: firewall at perimeter, IPS on network, antivirus on endpoints, and encryption for sensitive data. Which principle is being demonstrated?',
                    'options' => [
                        'Least privilege',
                        'Defense in depth',
                        'Segregation of duties',
                        'Fail securely',
                    ],
                    'correct_options' => ['Defense in depth'],
                    'justifications' => [
                        'Incorrect! Least privilege refers to minimal access rights. This scenario describes multiple security layers, not access control.',
                        'Correct! This demonstrates defense in depth by implementing multiple layers of security controls. If one layer fails, others continue to provide protection.',
                        'Incorrect! Segregation of duties separates critical functions between different people. This scenario is about layered technical controls.',
                        'Incorrect! Fail securely means defaulting to a secure state on failure. This scenario demonstrates multiple active layers, not failure handling.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Modern Trust & Privacy (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => '## 🚀 Modern Trust & Privacy Paradigms

As threats evolve and regulatory requirements increase, new design principles have emerged:

### 8. Zero Trust Architecture 🔒

**The Principle**: "Never trust, always verify" - no implicit trust based on network location or previous authentication.

**Traditional vs Zero Trust**:
```
Traditional Perimeter Model:       Zero Trust Model:
┌─────────────────────────┐       ┌─────────────────────────┐
│   Corporate Network     │       │   No Trust Boundary     │
│  ┌─────────────────┐    │       │ ┌─────────────────┐    │
│  │ Trusted Inside  │    │       │ │ Verify Everything│    │
│  │ - Employees     │    │       │ │ - All Users     │    │
│  │ - Systems       │    │       │ │ - All Devices   │    │
│  │ - Applications  │    │       │ │ - All Access    │    │
│  └─────────────────┘    │       │ └─────────────────┘    │
│   Firewall = Trust      │       │  Continuous Verification │
└─────────────────────────┘       └─────────────────────────┘
```

**Zero Trust Implementation Components**:

1. **Identity Verification**
   - Multi-factor authentication (always)
   - Continuous authentication
   - Risk-based authentication

2. **Device Trust**
   - Device health checks
   - Compliance validation
   - Managed device requirements

3. **Least Privilege Access**
   - Just-in-time access
   - Just-enough access
   - Time-bound permissions

4. **Micro-segmentation**
   - Application-level segmentation
   - East-west traffic inspection
   - Encrypted micro-tunnels

5. **Continuous Monitoring**
   - Real-time threat detection
   - Behavioral analytics
   - Automated response

**Implementation Strategy**:
```yaml
Phase 1: Identity-Centric
- Implement strong authentication
- Deploy identity governance
- Establish user risk scoring

Phase 2: Device Security
- Deploy endpoint detection
- Implement device compliance
- Establish device trust levels

Phase 3: Network Transformation
- Implement micro-segmentation
- Deploy SASE/ZTNA
- Remove implicit trust rules

Phase 4: Data-Centric Security
- Classify all data
- Implement data loss prevention
- Deploy rights management
```

### 9. Trust But Verify 🤝

**The Principle**: Grant initial trust based on credentials but continuously verify behavior and compliance.

**Key Difference from Zero Trust**:
- Zero Trust: No initial trust, verify before granting access
- Trust But Verify: Grant provisional access, monitor and verify continuously

**Implementation Components**:
- **Initial Trust**: Based on strong authentication
- **Continuous Verification**: Behavior monitoring, compliance checks
- **Adaptive Response**: Adjust access based on risk signals

**Use Cases**:
- Partners with established relationships
- Managed service providers
- Long-term contractors
- Federation scenarios

### 10. Privacy by Design 🛡️

**The Principle**: Privacy protection should be embedded into systems from the start, not added later.

**Seven Foundational Principles**:

1. **Proactive not Reactive**
   - Anticipate privacy issues
   - Prevent rather than remediate

2. **Privacy as Default**
   - Maximum privacy without user action
   - Opt-in for data sharing

3. **Full Functionality**
   - Win-win, not zero-sum
   - Both privacy AND functionality

4. **End-to-End Security**
   - Secure throughout lifecycle
   - Secure destruction

5. **Visibility and Transparency**
   - All stakeholders assured
   - Subject to verification

6. **Respect for User Privacy**
   - User interests paramount
   - Strong privacy defaults

7. **Privacy Embedded**
   - Not bolted on
   - Essential component

**Implementation Framework**:
```
Design Phase:
├─ Privacy Impact Assessment
├─ Data minimization strategy
├─ Purpose limitation definition
└─ Consent mechanisms design

Development Phase:
├─ Privacy-preserving algorithms
├─ Anonymization techniques
├─ Encryption implementation
└─ Access control integration

Deployment Phase:
├─ Privacy notices
├─ Consent collection
├─ Data subject rights
└─ Audit mechanisms
```',
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Modern Principles Deep Dive (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 🔧 Advanced Implementation Strategies

### Zero Trust Maturity Model

**Level 1: Traditional**
- Perimeter-based security
- VPN for remote access
- Static firewall rules

**Level 2: Advanced**
- Some identity verification
- Basic device health checks
- Initial micro-segmentation

**Level 3: Optimal**
- Continuous verification
- Dynamic policy enforcement
- Full micro-segmentation
- Risk-based access

### Privacy Engineering Techniques

**Data Minimization Strategies**:
```python
# Pseudocode for privacy-preserving analytics
def collect_usage_data(user_action):
    # Don't collect
    # ❌ user_id, timestamp, ip_address, action, browser
    
    # Do collect
    # ✅ hashed_user_segment, date_bucket, action_category
    
    data = {
        'segment': hash(user.demographic_group),
        'period': round_to_hour(timestamp),
        'category': generalize_action(action)
    }
    return data
```

**Differential Privacy Implementation**:
- Add statistical noise to queries
- Preserve trends while protecting individuals
- Mathematical privacy guarantees

**Homomorphic Encryption Use Cases**:
- Compute on encrypted data
- Cloud processing without exposure
- Privacy-preserving machine learning

### Architectural Trade-offs

**Zero Trust vs Performance**:
| Aspect | Impact | Mitigation |
|--------|--------|------------|
| Latency | +50-200ms per request | Edge authentication, caching |
| Throughput | -10-20% | Hardware acceleration |
| Complexity | High | Automation, orchestration |
| Cost | +30-50% | Phased implementation |

**Privacy vs Functionality Matrix**:

```
High Privacy, High Functionality (Win-Win):
├─ Anonymous analytics with differential privacy
├─ Secure multi-party computation
├─ Privacy-preserving personalization
└─ Federated learning

High Privacy, Low Functionality (Trade-off):
├─ Tor browser (slow)
├─ Air-gapped systems (inconvenient)
├─ Manual consent for everything
└─ No personalization

Low Privacy, High Functionality (Avoid):
├─ Track everything approaches
├─ Unlimited data retention
├─ No user control
└─ Surveillance capitalism
```

### Integration Patterns

**Combining All Principles**:
```yaml
System Design:
  Foundation:
    - Least Privilege (RBAC + ABAC)
    - Secure Defaults (hardened baseline)
    - Fail Securely (deny by default)
    - Keep it Simple (minimal attack surface)
  
  Strategy:
    - Threat Modeling (continuous)
    - Defense in Depth (7 layers minimum)
    - Segregation of Duties (automated enforcement)
  
  Modern:
    - Zero Trust (BeyondCorp model)
    - Privacy by Design (GDPR compliant)
    - Trust but Verify (partner federation)
```",
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Quiz - Modern Principles (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'An organization is designing a new customer data platform. They implement: data collection only for stated purposes, encryption by default, automatic data deletion after 90 days, and user access to their own data. Which principle is primarily being demonstrated?',
                    'options' => [
                        'Zero trust architecture',
                        'Defense in depth',
                        'Privacy by design',
                        'Trust but verify',
                    ],
                    'correct_options' => ['Privacy by design'],
                    'justifications' => [
                        'Incorrect! Zero trust assumes no implicit trust and verifies everything. This scenario focuses on privacy controls, not trust verification.',
                        'Incorrect! Defense in depth uses multiple security layers. While encryption is mentioned, the focus is on privacy principles, not layered defense.',
                        'Correct! This demonstrates Privacy by Design: purpose limitation, privacy as default (encryption), data minimization (90-day deletion), and transparency (user access).',
                        'Incorrect! Trust but verify involves initial trust with subsequent verification. This scenario is about built-in privacy protections, not trust relationships.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Real-World Case Studies (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## 📚 Real-World Case Studies

### Case Study 1: The Equifax Breach (2017)

**What Happened**: Attackers exploited an unpatched vulnerability to access 147 million records.

**Design Principles Violated**:
- ❌ **Least Privilege**: Web server had access to all customer data
- ❌ **Defense in Depth**: Single vulnerability gave complete access
- ❌ **Secure Defaults**: Default credentials remained unchanged
- ❌ **Keep it Simple**: Complex, poorly documented system

**How Proper Design Would Have Helped**:
```
With Least Privilege:
- Web server → Limited API → Specific data only
- Breach impact: Thousands, not millions

With Defense in Depth:
- WAF → Would detect exploit attempts
- Network segmentation → Limit lateral movement
- Encryption → Protect data even if accessed

With Secure Defaults:
- Forced password changes
- Automatic patching enabled
- Minimal services exposed
```

### Case Study 2: Google's BeyondCorp (Zero Trust Success)

**Challenge**: Protect corporate resources without traditional VPN

**Implementation**:
- Every request authenticated and authorized
- Device trust verification
- Context-aware access
- No internal vs external network distinction

**Results**:
- ✅ Improved security posture
- ✅ Better user experience
- ✅ Reduced infrastructure complexity
- ✅ COVID-ready (already remote-capable)

### Case Study 3: GDPR and Privacy by Design

**Organization**: Major European Bank

**Requirements**: GDPR compliance for customer data

**Implementation**:
```yaml
Privacy by Design Approach:
  Data Collection:
    - Purpose limitation enforced
    - Consent management system
    - Data minimization rules
  
  Storage:
    - Encryption at rest (default)
    - Automatic retention policies
    - Pseudonymization where possible
  
  Access:
    - Customer data portability
    - Right to erasure automated
    - Transparency dashboard
  
  Results:
    - €0 GDPR fines
    - Increased customer trust
    - Competitive advantage
    - Reduced data storage costs
```

### Lessons Learned

1. **Principles Work Together**: Equifax failed multiple principles; Google succeeded by combining many
2. **Proactive Beats Reactive**: Building security in is cheaper than fixing later
3. **Compliance Can Drive Good Design**: GDPR forced better privacy practices
4. **User Experience Matters**: Zero Trust can actually improve usability",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Implementation Checklist (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => '## ✅ Implementation Checklist

### Quick Reference - Applying All 10 Principles

**For System Architects**:
- [ ] Conduct threat modeling before design
- [ ] Document security assumptions
- [ ] Design for least privilege from start
- [ ] Plan defense in depth layers
- [ ] Include privacy impact assessment
- [ ] Define SoD requirements
- [ ] Consider zero trust architecture
- [ ] Set secure defaults
- [ ] Design for secure failure modes
- [ ] Minimize complexity

**For Developers**:
- [ ] Implement input validation (defense in depth)
- [ ] Use principle of least privilege for service accounts
- [ ] Set secure defaults in code
- [ ] Handle errors securely (fail closed)
- [ ] Keep code simple and readable
- [ ] Separate duties in deployment pipeline
- [ ] Build privacy controls into data handling
- [ ] Never trust user input (zero trust)

**For Security Teams**:
- [ ] Validate threat models
- [ ] Test defense in depth layers
- [ ] Audit privilege assignments
- [ ] Verify secure defaults
- [ ] Test failure scenarios
- [ ] Review SoD implementations
- [ ] Assess privacy controls
- [ ] Monitor zero trust policies

### Common Implementation Patterns

**Pattern 1: API Security**
```yaml
Principles Applied:
  - Least Privilege: Scoped API keys
  - Secure Defaults: TLS required, rate limits on
  - Fail Securely: Invalid requests return 403, not 500
  - Defense in Depth: WAF + API Gateway + App validation
  - Zero Trust: Every request authenticated
```

**Pattern 2: Database Access**
```yaml
Principles Applied:
  - Least Privilege: Read-only for reports, write for apps
  - SoD: Different roles for backup, restore, admin
  - Defense in Depth: Network isolation + encryption + auditing
  - Privacy by Design: Column-level encryption for PII
  - Keep it Simple: Standard roles, not custom permissions
```

**Pattern 3: Cloud Migration**
```yaml
Principles Applied:
  - Zero Trust: No trust of cloud network
  - Secure Defaults: Use cloud provider baselines
  - Threat Modeling: Cloud-specific threat analysis
  - Privacy by Design: Data residency controls
  - Defense in Depth: Cloud + app + data security
```',
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Final Summary (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'block_type' => 'content',
                'content' => json_encode([
                    'markdown' => "## Summary: Secure Design Principles

### Key Takeaways

You've learned the 10 fundamental secure design principles that form the foundation of robust security architecture. These principles work together to create systems that are secure by design, not by accident.

#### 🎯 **The 10 Principles At a Glance**

**Foundational (Build Security In)**
1. **Least Privilege**: Minimum necessary access
2. **Secure Defaults**: Safe without configuration  
3. **Fail Securely**: Deny access on failure
4. **Keep it Simple**: Complexity breeds vulnerabilities

**Strategic (Layer Your Defenses)**
5. **Threat Modeling**: Know your enemies
6. **Defense in Depth**: Multiple protective layers
7. **Segregation of Duties**: Require collaboration for critical tasks

**Modern (Evolve with Threats)**
8. **Zero Trust**: Verify everything, trust nothing
9. **Trust but Verify**: Monitor trusted entities
10. **Privacy by Design**: Build in privacy from the start

### 📋 **Principles Application Matrix**

| Scenario | Primary Principles | Implementation |
|----------|-------------------|----------------|
| **New App Development** | Threat Modeling, Secure Defaults, Privacy by Design | Start with security requirements |
| **Cloud Migration** | Zero Trust, Defense in Depth, Least Privilege | Assume breach, verify everything |
| **Compliance Project** | Privacy by Design, SoD, Secure Defaults | Embed controls throughout |
| **Incident Response** | Fail Securely, Defense in Depth, Least Privilege | Limit damage, maintain security |
| **Architecture Review** | All 10 Principles | Holistic security assessment |

### 🚀 **Moving Forward**

**Immediate Actions**:
- Review one system against all 10 principles
- Identify the most violated principle in your organization
- Create a remediation plan for critical gaps

**Long-term Application**:
- Embed principles in design standards
- Train all architects and developers
- Make security architecture reviews mandatory
- Measure compliance with principles

**Professional Development**:
- Deep dive into zero trust architectures
- Study privacy engineering techniques
- Learn threat modeling methodologies
- Practice defense in depth design

### 💡 **Remember**

> \"Security is not a product, but a process. These principles guide that process from concept to implementation to operation. Master them, and you master the art of secure design.\"

The journey to secure systems begins with understanding these principles. The destination is achieved by applying them consistently, comprehensively, and cleverly to every system you design, build, or manage.

**Your Security Design Mantra**:
- Start with threat modeling
- Build with least privilege
- Layer with defense in depth
- Evolve with zero trust
- Always respect privacy

These principles aren't just theory - they're your practical toolkit for building systems that can withstand the threats of today and adapt to the challenges of tomorrow.",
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

        $this->command->info('✓ D3L1 Secure Design Principles seeding completed successfully!');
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
                    'Identify and explain all 10 secure design principles',
                    'Apply foundational principles (least privilege, secure defaults, fail securely, keep it simple)',
                    'Implement strategic controls (threat modeling, defense in depth, segregation of duties)',
                    'Design systems using modern approaches (zero trust, trust but verify, privacy by design)',
                    'Analyze existing systems for design principle violations',
                    'Create comprehensive security architectures incorporating all principles',
                ],
                'prerequisites' => [
                    'Basic understanding of information security concepts',
                    'Familiarity with system architecture',
                    'Knowledge of common security threats',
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
