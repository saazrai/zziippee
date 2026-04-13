<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L5T2_ThreatModelingSeeder extends Seeder
{
    /**
     * Domain 1, Lesson 5, Topic 2: Threat Modeling
     *
     * This seeder creates study notes for systematic threat modeling concepts,
     * methodologies (STRIDE, PASTA, VAST), and implementation approaches.
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 5, Topic 2: Threat Modeling...');

        // Find the topic by its natural identifier
        $topicId = $this->getTopicIdByCode('Threat Modeling');
        if (! $topicId) {
            $this->command->error('❌ Topic Threat Modeling not found. Please run CISSPSeeder first.');

            return;
        }

        // Create or get the study note for this topic
        $studyNoteId = $this->createStudyNote($topicId, 'Threat Modeling', 'Master systematic threat modeling approaches including STRIDE, PASTA, VAST, and other methodologies to identify and mitigate security threats throughout the development lifecycle.');

        $timestamp = now();

        // Study Note Blocks
        $studyNoteBlocks = [
            // Introduction: Introduction & Learning Objectives (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "# Threat Modeling

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Learning Goals:**
- **Identify** threat modeling concepts and their importance in security design
- **Apply** structured threat modeling methodologies (STRIDE, PASTA, VAST)
- **Analyze** systems to identify potential threats and attack vectors
- **Evaluate** threat severity and prioritize mitigation efforts
- **Create** comprehensive threat models for various architectures

---

## Why Threat Modeling Matters

Threat modeling is the foundation of proactive security. It's the difference between:
- **Reactive Security**: Finding vulnerabilities after deployment
- **Proactive Security**: Preventing vulnerabilities by design

**Key Benefits**:
- 🔍 **Early Detection**: Find security issues in design phase (100x cheaper to fix)
- 📊 **Risk Prioritization**: Focus on threats that matter most
- 🛡️ **Defense in Depth**: Build layered security controls
- 💰 **Cost Savings**: Prevent expensive post-deployment fixes

---

### What You'll Learn

- Core threat modeling concepts and terminology
- Major threat modeling methodologies and when to use each
- Step-by-step threat modeling processes
- Integration with development lifecycles
- Common pitfalls and how to avoid them",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 2: Threat Modeling Fundamentals (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Understanding Threat Modeling Basics

### 🎯 What is Threat Modeling?

**Threat Modeling** is a structured approach to identifying, quantifying, and addressing security threats in applications, systems, or processes.

### 📊 Core Components

| **Component** | **Description** | **Example** |
|--------------|----------------|------------|
| **Assets** | What we're protecting | Customer data, API keys |
| **Threats** | What could go wrong | SQL injection, data theft |
| **Vulnerabilities** | Weaknesses that enable threats | Unvalidated input |
| **Countermeasures** | Controls to reduce risk | Input validation, encryption |
| **Attack Vectors** | How threats exploit vulnerabilities | Web forms, API endpoints |

### 🔄 The Threat Modeling Process

```
1. Define Scope
      ↓
2. Identify Assets
      ↓
3. Create Architecture Overview
      ↓
4. Decompose Application
      ↓
5. Identify Threats
      ↓
6. Document Threats
      ↓
7. Rate Threats
      ↓
8. Identify Countermeasures
```

### 💡 When to Threat Model

**Best Times**:
- **Design Phase**: Most effective, easiest to fix
- **Major Changes**: Architecture updates, new features
- **Regular Reviews**: Quarterly or annually
- **Incident Response**: After security events

**Too Late**:
- After code is in production
- During penetration testing
- After a breach occurs

### 🎪 Key Principles

1. **Think Like an Attacker**: What would you target?
2. **Be Systematic**: Cover all components
3. **Document Everything**: Future reference
4. **Iterate**: Threat models evolve
5. **Collaborate**: Include all stakeholders",
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 3: STRIDE Methodology (Beginner/Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## STRIDE: Microsoft's Threat Modeling Framework

### 🎯 What is STRIDE?

**STRIDE** is a mnemonic for six threat categories developed by Microsoft:

### 📋 The Six STRIDE Categories

| **Threat** | **Definition** | **Example** | **Countermeasure** |
|------------|---------------|-------------|-------------------|
| **S**poofing | Pretending to be someone/something else | Fake login page | Authentication |
| **T**ampering | Modifying data or code | SQL injection | Integrity checks |
| **R**epudiation | Denying actions performed | \"I didn't delete that\" | Audit logging |
| **I**nformation Disclosure | Exposing confidential data | Database dumps | Encryption |
| **D**enial of Service | Making system unavailable | DDoS attacks | Rate limiting |
| **E**levation of Privilege | Gaining unauthorized access | Privilege escalation | Authorization |

### 🔍 Applying STRIDE

**For Each Component, Ask**:
1. **Spoofing**: Can someone pretend to be this component?
2. **Tampering**: Can data flowing through be modified?
3. **Repudiation**: Can actions be denied?
4. **Info Disclosure**: Can information leak?
5. **DoS**: Can this be overwhelmed?
6. **Elevation**: Can privileges be escalated?

### 💡 STRIDE Mapping to Security Properties

| **STRIDE Threat** | **Violates** |
|------------------|--------------|
| Spoofing | Authentication |
| Tampering | Integrity |
| Repudiation | Non-repudiation |
| Information Disclosure | Confidentiality |
| Denial of Service | Availability |
| Elevation of Privilege | Authorization |

### 📊 STRIDE Example: Web Application

**Component**: User Login Form

| **Threat Type** | **Specific Threat** | **Mitigation** |
|----------------|-------------------|----------------|
| **Spoofing** | Fake login page (phishing) | SSL/TLS, certificate pinning |
| **Tampering** | Modify credentials in transit | HTTPS, integrity checks |
| **Repudiation** | Deny failed login attempts | Comprehensive audit logs |
| **Info Disclosure** | Password visible in logs | Don't log sensitive data |
| **DoS** | Brute force attempts | Account lockout, CAPTCHA |
| **Elevation** | SQL injection to admin | Parameterized queries |

### ✅ STRIDE Strengths
- Comprehensive coverage
- Easy to remember
- Well-documented
- Maps to security controls

### ❌ STRIDE Limitations
- Can be time-consuming
- May generate many false positives
- Technical focus (less business context)",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 4: Quiz - STRIDE Basics (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'A web application allows users to upload profile pictures. An attacker uploads a malicious script disguised as an image file, which later executes when other users view the profile. Using STRIDE, what is the PRIMARY threat category?',
                    'options' => [
                        'Spoofing - attacker pretends to be a legitimate user',
                        'Tampering - malicious code modifies the application',
                        'Information Disclosure - user data might be exposed',
                        'Elevation of Privilege - script gains unauthorized access',
                    ],
                    'correct_options' => ['Tampering - malicious code modifies the application'],
                    'explanation' => 'This is primarily a Tampering threat because the attacker is modifying the intended functionality of the application by injecting malicious code. While the attack might lead to elevation of privilege or information disclosure, the initial threat vector is tampering with the data (uploading malicious content instead of legitimate images). This demonstrates why understanding the primary threat category helps in selecting appropriate countermeasures like input validation and content security policies.',
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 5: PASTA Methodology (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## PASTA: Process for Attack Simulation and Threat Analysis

### 🍝 What is PASTA?

**PASTA** is a seven-stage risk-centric threat modeling methodology that focuses on:
- Business impact
- Compliance requirements
- Attack simulation

### 📊 The 7 Stages of PASTA

**Stage 1: Define Objectives**
- Business objectives
- Security requirements
- Compliance needs
- Risk appetite

**Stage 2: Define Technical Scope**
- Application boundaries
- Infrastructure dependencies
- Data flows
- Trust boundaries

**Stage 3: Application Decomposition**
- Detailed architecture
- Entry points
- Assets and data stores
- Trust levels

**Stage 4: Threat Analysis**
- Threat intelligence
- Attack scenarios
- Threat actors
- Known vulnerabilities

**Stage 5: Vulnerability & Weakness Analysis**
- Existing vulnerabilities
- Design weaknesses
- Control gaps
- Configuration issues

**Stage 6: Attack Modeling**
- Attack trees
- Attack scenarios
- Exploit feasibility
- Attack paths

**Stage 7: Risk & Impact Analysis**
- Business impact
- Risk scoring
- Countermeasure selection
- Residual risk

### 🎯 PASTA vs STRIDE

| **Aspect** | **PASTA** | **STRIDE** |
|------------|-----------|------------|
| **Focus** | Business risk | Technical threats |
| **Stages** | 7 detailed stages | 6 threat categories |
| **Approach** | Top-down | Component-based |
| **Output** | Risk-prioritized | Threat-categorized |
| **Best For** | Enterprise apps | Any application |

### 💼 PASTA in Practice

**Example: E-commerce Platform**

**Stage 1**: Protect payment data, ensure PCI compliance
**Stage 2**: Web app, payment gateway, database
**Stage 3**: Identify payment flow, data stores
**Stage 4**: Card skimming, account takeover threats
**Stage 5**: Weak session management found
**Stage 6**: Model account takeover attack path
**Stage 7**: High risk - implement MFA

### ✅ When to Use PASTA
- Business-critical applications
- Compliance-driven projects
- Risk-based security programs
- Mature security organizations',
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 5,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 6: VAST and Other Methodologies (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## VAST and Other Threat Modeling Approaches

### 🚀 VAST: Visual, Agile, and Simple Threat Modeling

**VAST** addresses scalability issues in threat modeling:

**Two Model Types**:
1. **Application Threat Models**: For developers
2. **Operational Threat Models**: For infrastructure

**Key Features**:
- Integrates with Agile/DevOps
- Visual flowcharts
- Automated where possible
- Scalable across enterprise

### 📋 Other Notable Methodologies

**1. OCTAVE (Operationally Critical Threat, Asset, and Vulnerability Evaluation)**
- Focus: Organizational risk
- Best for: Risk assessment
- Approach: Self-directed workshops

**2. TRIKE**
- Focus: Risk management
- Best for: Audit and compliance
- Approach: Requirements-based

**3. Attack Trees**
- Focus: Attack paths
- Best for: Specific threats
- Approach: Hierarchical decomposition

**4. LINDDUN (Privacy Threat Modeling)**
- **L**inking
- **I**dentifying
- **N**on-repudiation
- **D**etectability
- **D**isclosure of information
- **U**nawareness
- **N**on-compliance

### 🔄 Hybrid Approaches

**Combining Methodologies**:
- Use STRIDE for initial identification
- Apply PASTA for business context
- Implement VAST for scalability
- Add LINDDUN for privacy

### 📊 Methodology Comparison

| **Method** | **Strength** | **Weakness** | **Best Use Case** |
|------------|-------------|--------------|-------------------|
| **STRIDE** | Comprehensive | Time-intensive | New applications |
| **PASTA** | Business-focused | Complex process | Enterprise systems |
| **VAST** | Scalable | Requires tooling | Large organizations |
| **OCTAVE** | Organizational | Less technical | Risk assessments |
| **Attack Trees** | Visual | Narrow focus | Specific scenarios |

### 💡 Choosing the Right Methodology

**Consider**:
- Organization size
- Security maturity
- Development methodology
- Compliance requirements
- Available resources
- Timeline constraints',
                ]),
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'sort_order' => 6,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 7: Quiz - Methodology Selection (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'A large financial institution needs to implement threat modeling across 200+ applications in their Agile development environment. They have limited security resources and need automated support. Which methodology would be MOST appropriate?',
                    'options' => [
                        'STRIDE - comprehensive threat coverage',
                        'PASTA - business risk focus for financial sector',
                        'VAST - scalable and integrates with Agile',
                        'OCTAVE - organizational risk assessment',
                    ],
                    'correct_options' => ['VAST - scalable and integrates with Agile'],
                    'justifications' => [
                        'Incorrect! STRIDE is comprehensive but time-intensive. Applying it to 200+ applications would require significant resources that the organization doesn\'t have.',
                        'Incorrect! PASTA is a complex 7-stage process that would be difficult to scale across 200+ applications with limited security resources. It\'s too resource-intensive for this scenario.',
                        'Correct! VAST (Visual, Agile, and Simple Threat modeling) is specifically designed for scalability and Agile integration. It can be automated and scaled across many applications, making it ideal for organizations with limited resources.',
                        'Incorrect! OCTAVE focuses on organizational risk assessment rather than application-specific threat modeling. It\'s not designed for Agile integration or application-level threats.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 7,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 8: Threat Modeling Tools and Automation (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Threat Modeling Tools and Automation

### 🛠️ Popular Threat Modeling Tools

**1. Microsoft Threat Modeling Tool**
- Free, STRIDE-based
- DFD creation
- Automated threat generation
- Mitigation guidance

**2. OWASP Threat Dragon**
- Open source
- Web-based or desktop
- STRIDE/LINDDUN support
- CI/CD integration

**3. IriusRisk**
- Commercial platform
- Multiple methodologies
- API integration
- Compliance mapping

**4. ThreatModeler**
- Automated threat identification
- Cloud architecture support
- DevSecOps integration
- Compliance reporting

### 🤖 Automation in Threat Modeling

**Automated Capabilities**:
- Threat identification from diagrams
- Control recommendations
- Risk scoring
- Report generation
- Integration with ticketing

**What Can't Be Automated**:
- Business context understanding
- Custom threat scenarios
- Risk appetite decisions
- Architecture decisions

### 📊 Tool Selection Criteria

| **Criteria** | **Considerations** |
|--------------|-------------------|
| **Methodology Support** | STRIDE, PASTA, etc. |
| **Integration** | IDE, CI/CD, ticketing |
| **Scalability** | Number of models |
| **Collaboration** | Team features |
| **Reporting** | Compliance needs |
| **Cost** | Budget constraints |

### 🔄 Threat Modeling in CI/CD

**Integration Points**:
1. **Design Phase**: Architecture review
2. **Commit**: Threat model updates
3. **Build**: Automated scanning
4. **Test**: Security test generation
5. **Deploy**: Risk assessment
6. **Monitor**: Threat validation

### 💡 Automation Best Practices

**Do**:
- Start with templates
- Automate repetitive tasks
- Integrate with existing tools
- Maintain threat libraries
- Regular model updates

**Don't**:
- Rely solely on automation
- Skip human review
- Ignore business context
- Automate everything
- Use outdated models",
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 8,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 9: Advanced Threat Modeling Techniques (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Advanced Threat Modeling Techniques

### 🎯 Data Flow Diagram (DFD) Creation

**DFD Elements**:
- **External Entities**: Users, external systems (squares)
- **Processes**: Application components (circles)
- **Data Stores**: Databases, files (parallel lines)
- **Data Flows**: Communication paths (arrows)
- **Trust Boundaries**: Security perimeters (dotted lines)

**Trust Boundary Analysis**:
- Where data crosses trust levels
- Authentication/authorization points
- Network segmentation boundaries
- Process isolation boundaries

### 🔍 Attack Surface Analysis

**Components**:
1. **Entry Points**: APIs, UI, files, network
2. **Exit Points**: Responses, logs, reports
3. **Data Channels**: How data moves
4. **Trust Levels**: User roles, privileges

**Reducing Attack Surface**:
- Minimize entry points
- Disable unused features
- Implement least privilege
- Network segmentation
- Input validation

### 🌲 Attack Trees and Kill Chains

**Attack Tree Structure**:
```
Goal: Steal Credit Card Data
├── OR: Physical Access
│   ├── AND: Enter Building
│   │   ├── Tailgate Employee
│   │   └── Clone Access Card
│   └── Access Server Room
├── OR: Network Access
│   ├── Exploit Web App
│   └── Phish Employee
└── OR: Insider Threat
```

**Cyber Kill Chain Mapping**:
1. Reconnaissance
2. Weaponization
3. Delivery
4. Exploitation
5. Installation
6. Command & Control
7. Actions on Objectives

### 📈 Threat Intelligence Integration

**Sources**:
- MITRE ATT&CK Framework
- Threat feeds
- Industry reports
- Bug bounty findings
- Incident data

**Application**:
- Map threats to your architecture
- Prioritize based on actor capability
- Update models with new threats
- Validate controls effectiveness

### 🔐 Privacy Threat Modeling

**LINDDUN Application**:
- **Linkability**: Can actions be linked?
- **Identifiability**: Can users be identified?
- **Non-repudiation**: Can actions be denied?
- **Detectability**: Can existence be detected?
- **Disclosure**: Can data be exposed?
- **Unawareness**: Do users know processing?
- **Non-compliance**: Legal violations?

### 💼 Business Logic Threat Modeling

**Focus Areas**:
- Transaction flows
- State machines
- Business rules
- Workflow bypasses
- Race conditions

**Example Threats**:
- Order manipulation
- Price tampering
- Inventory attacks
- Reward abuse
- Refund fraud',
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 9,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 10: Quiz - Advanced Application (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'During threat modeling of a microservices architecture, you identify that service-to-service communication crosses multiple trust boundaries. Each service has its own database and API gateway. What is the MOST critical security control to implement?',
                    'options' => [
                        'Implement API rate limiting at each gateway',
                        'Establish mutual TLS (mTLS) between services',
                        'Deploy a web application firewall (WAF)',
                        'Enable comprehensive logging for all services',
                    ],
                    'correct_options' => ['Establish mutual TLS (mTLS) between services'],
                    'justifications' => [
                        'Incorrect! Rate limiting helps with DoS protection but doesn\'t address the fundamental trust and confidentiality issues when services communicate across trust boundaries.',
                        'Correct! Mutual TLS (mTLS) provides both encryption and mutual authentication, ensuring services can verify each other\'s identity and encrypt data in transit across trust boundaries.',
                        'Incorrect! WAF protects web applications from external threats but doesn\'t secure internal service-to-service communication across trust boundaries.',
                        'Incorrect! Comprehensive logging is important for monitoring and incident response but doesn\'t provide the authentication and encryption needed for secure communication across trust boundaries.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 10,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 11: Practical Implementation (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Implementing Threat Modeling in Practice

### 🏢 Case Study: E-Banking Application

**Context**: Online banking with mobile app, web portal, and API

**Step 1: Define Scope**
- Customer-facing banking services
- Internal admin portal
- Third-party payment integrations
- Mobile applications (iOS/Android)

**Step 2: Create DFD**
```
[Customer] --HTTPS--> [Web App] --API--> [App Server]
                          |                    |
                          v                    v
                    [Load Balancer]     [Database]
                                              |
[Mobile App] --API--> [API Gateway] ---------|
```

**Step 3: Apply STRIDE**

| **Component** | **Threat** | **Mitigation** |
|---------------|-----------|----------------|
| Web Login | Spoofing | MFA, anti-phishing |
| API Gateway | Tampering | Request signing |
| Database | Info Disclosure | Encryption at rest |
| Mobile App | Elevation | Certificate pinning |

**Step 4: Risk Rating**
- **Critical**: Account takeover, data breach
- **High**: Transaction tampering
- **Medium**: Service disruption
- **Low**: UI defacement

**Step 5: Mitigation Plan**
1. Implement strong authentication (MFA)
2. Deploy API security gateway
3. Encrypt all sensitive data
4. Regular security testing

### 📋 Common Pitfalls and Solutions

**Pitfall 1: Analysis Paralysis**
- Solution: Time-box activities
- Start with high-value assets
- Iterate and improve

**Pitfall 2: Too Technical**
- Solution: Include business context
- Map to business risks
- Speak stakeholder language

**Pitfall 3: One-Time Activity**
- Solution: Regular reviews
- Trigger on changes
- Living documentation

**Pitfall 4: Tool Dependence**
- Solution: Focus on process
- Tools support, not replace
- Human insight critical

### 🎯 Quick Wins

**For Beginners**:
- Start with one critical app
- Use simple STRIDE analysis
- Focus on top 10 threats
- Document findings

**For Intermediate**:
- Implement regular reviews
- Integrate with SDLC
- Build threat libraries
- Train developers

**For Advanced**:
- Automate where possible
- Custom methodologies
- Threat intelligence integration
- Metrics and KPIs',
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 11,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 12: Summary (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Summary: Threat Modeling

### 🎯 Key Takeaways

#### Core Concepts
- **Threat modeling** identifies security issues early in design
- **Structured approach** ensures comprehensive coverage
- **Business context** drives prioritization
- **Continuous process** adapts to changes

#### Major Methodologies
- **STRIDE**: Six categories, technical focus, comprehensive
- **PASTA**: Seven stages, risk-centric, business-aligned
- **VAST**: Scalable, Agile-friendly, automated
- **Others**: OCTAVE, TRIKE, Attack Trees, LINDDUN

#### Key Components
- **Assets**: What we're protecting
- **Threats**: What could go wrong
- **Vulnerabilities**: Weaknesses to exploit
- **Countermeasures**: Security controls
- **Risk**: Likelihood × Impact

### 📊 Methodology Selection Guide

| **If You Have...** | **Use...** | **Because...** |
|-------------------|------------|----------------|
| New application | STRIDE | Comprehensive coverage |
| Business focus | PASTA | Risk-based approach |
| Large scale | VAST | Automation support |
| Privacy concerns | LINDDUN | Privacy-specific |
| Specific threat | Attack Trees | Detailed analysis |

### 💡 Implementation Best Practices

**Process**:
1. Start early in design
2. Include all stakeholders
3. Document everything
4. Regular updates
5. Measure effectiveness

**Technical**:
- Create accurate DFDs
- Identify trust boundaries
- Consider all entry points
- Map to controls
- Validate assumptions

### 🚀 Maturity Progression

**Level 1 - Ad Hoc**:
- Informal reviews
- No documentation
- Reactive approach

**Level 2 - Defined**:
- Documented process
- Regular reviews
- Basic methodology

**Level 3 - Managed**:
- Integrated with SDLC
- Tool support
- Metrics tracking

**Level 4 - Optimized**:
- Automated analysis
- Threat intelligence
- Continuous improvement

### 🎪 Remember for CISSP

1. **Know the methodologies**: Strengths and use cases
2. **Understand the process**: Not just memorize steps
3. **Business alignment**: Technical controls serve business
4. **Defense in depth**: Layer your countermeasures
5. **Living document**: Threat models must evolve

### 🎯 Quick Reference

**STRIDE** = Spoofing, Tampering, Repudiation, Information Disclosure, Denial of Service, Elevation of Privilege

**PASTA** = Process for Attack Simulation and Threat Analysis (7 stages)

**VAST** = Visual, Agile, and Simple Threat modeling

**Remember**: The best threat model is one that's actually used and updated regularly!",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 12,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ];

        // Delete existing blocks for this study note
        DB::table('study_note_blocks')->where('study_note_id', $studyNoteId)->delete();

        // Insert new blocks
        foreach ($studyNoteBlocks as $block) {
            DB::table('study_note_blocks')->insert($block);
        }

        $this->command->info('✓ Created '.count($studyNoteBlocks).' study note blocks for Threat Modeling');
    }

    /**
     * Get topic ID by code
     */
    private function getTopicIdByCode(string $code): ?int
    {
        return DB::table('topics')->where('code', $code)->value('id');
    }

    /**
     * Create or update study note
     */
    private function createStudyNote(int $topicId, string $title, string $description): string
    {
        $existingId = DB::table('study_notes')
            ->where('studynoteable_type', 'App\\Models\\Topic')
            ->where('studynoteable_id', $topicId)
            ->value('id');

        if ($existingId) {
            DB::table('study_notes')
                ->where('study_note_id', $existingId)
                ->update([
                    'title' => $title,
                    'content' => json_encode([
                        'description' => $description,
                        'learning_objectives' => [
                            'Understand threat modeling concepts and methodologies',
                            'Apply structured threat modeling approaches (STRIDE, PASTA, VAST)',
                            'Create threat models for systems and applications',
                            'Integrate threat modeling into development processes',
                            'Select appropriate methodologies for different contexts',
                        ],
                    ]),
                    'updated_at' => now(),
                ]);

            return $existingId;
        }

        return DB::table('study_notes')->insertGetId([
            'studynoteable_type' => 'App\\Models\\Topic',
            'studynoteable_id' => $topicId,
            'title' => $title,
            'content' => json_encode([
                'description' => $description,
                'learning_objectives' => [
                    'Understand threat modeling concepts and methodologies',
                    'Apply structured threat modeling approaches (STRIDE, PASTA, VAST)',
                    'Create threat models for systems and applications',
                    'Integrate threat modeling into development processes',
                    'Select appropriate methodologies for different contexts',
                ],
            ], 'study_note_id'),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
