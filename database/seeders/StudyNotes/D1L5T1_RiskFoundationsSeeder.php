<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L5T1_RiskFoundationsSeeder extends Seeder
{
    /**
     * Domain 1, Lesson 5, Topic 1: Risk Foundations
     *
     * This seeder creates study notes for fundamental risk management concepts,
     * frameworks (ISO, NIST, COBIT, SABSA, PCI), and threat/vulnerability identification.
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 5, Topic 1: Risk Foundations...');

        // Find the topic by its natural identifier
        $topicId = $this->getTopicIdByCode('Risk Foundations');
        if (! $topicId) {
            $this->command->error('❌ Topic Risk Foundations not found. Please run CISSPSeeder first.');

            return;
        }

        // Create or get the study note for this topic
        $studyNoteId = $this->createStudyNote($topicId, 'Risk Foundations', 'Master fundamental risk management principles, major risk frameworks, and systematic threat and vulnerability identification.');

        $timestamp = now();

        // Study Note Blocks
        $studyNoteBlocks = [
            // Introduction: Introduction & Learning Objectives (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "# Risk Foundations

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Learning Goals:**
- **Identify** fundamental risk management principles and terminology
- **Apply** major risk frameworks (ISO, NIST, COBIT, SABSA, PCI) appropriately
- **Analyze** threats and vulnerabilities using systematic approaches
- **Evaluate** risk management programs for effectiveness and maturity
- **Create** risk management foundations aligned with organizational needs

---

## Why Risk Management Matters

Risk management is the cornerstone of information security. Without understanding risk, we cannot:
- **Prioritize** security investments effectively
- **Justify** security controls to management
- **Balance** security needs with business objectives
- **Measure** the effectiveness of our security program

---

### What You'll Learn

- Core risk management concepts and terminology
- Major risk frameworks and their applications
- Systematic threat and vulnerability identification
- Risk calculation and prioritization methods",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 2: Risk Fundamentals (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Understanding Risk Basics

### 🎯 What is Risk?

**Risk = Threat × Vulnerability × Impact**

Think of risk like the chance of your house being robbed:
- **Threat**: Burglars in your neighborhood
- **Vulnerability**: Unlocked doors or windows
- **Impact**: Value of what could be stolen
- **Risk**: The likelihood and consequences combined

### 📊 Key Risk Terms

| **Term** | **Definition** | **Example** |
|----------|---------------|-------------|
| **Asset** | Something of value | Customer database |
| **Threat** | Potential danger to asset | Hacker, fire, employee error |
| **Vulnerability** | Weakness that can be exploited | Unpatched software |
| **Risk** | Potential for loss | Data breach resulting in fines |
| **Control** | Measure to reduce risk | Firewall, training, policy |
| **Residual Risk** | Risk remaining after controls | Accepted risk level |

### 🎲 Risk Components

**1. Likelihood (Probability)**
- How often might this happen?
- Scale: Rare → Unlikely → Possible → Likely → Almost Certain

**2. Impact (Consequence)**
- How bad would it be?
- Scale: Negligible → Minor → Moderate → Major → Catastrophic

**3. Risk Level**
- Likelihood × Impact = Risk Level
- Used to prioritize which risks to address first

### 🚦 Risk Responses

**The Four T's**:
1. **Treat** (Mitigate): Reduce the risk with controls
2. **Transfer**: Insurance or outsourcing
3. **Tolerate** (Accept): Live with the risk
4. **Terminate** (Avoid): Stop the risky activity

### 💡 Simple Risk Example

**Scenario**: Employee laptops with customer data

**Risk Analysis**:
- Asset: Customer data on laptops
- Threat: Laptop theft
- Vulnerability: Unencrypted hard drives
- Likelihood: High (laptops are portable)
- Impact: High (data breach, fines)
- Risk Level: High × High = Critical

**Response Options**:
- Treat: Encrypt all laptop drives
- Transfer: Cyber insurance
- Tolerate: Accept small residual risk
- Terminate: Don't allow data on laptops",
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 3: Risk Management Process (Beginner/Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## The Risk Management Process

### 🔄 Risk Management Lifecycle

```
1. Risk Identification
        ↓
2. Risk Assessment
        ↓
3. Risk Treatment
        ↓
4. Risk Monitoring
        ↓
    (Continuous)
```

### 1️⃣ Risk Identification

**Methods to Find Risks**:
- **Asset-based**: What assets → What threatens them?
- **Threat-based**: What threats exist → What could they impact?
- **Vulnerability-based**: What weaknesses → How could they be exploited?
- **Scenario-based**: What could go wrong → How would it happen?

**Common Techniques**:
- Brainstorming sessions
- Checklists and catalogs
- Historical incident analysis
- Threat intelligence feeds
- Vulnerability assessments

### 2️⃣ Risk Assessment

**Qualitative Assessment** (Descriptive):
- Uses words: High, Medium, Low
- Faster and easier
- Good for initial assessments
- Example: "High likelihood, Medium impact"

**Quantitative Assessment** (Numeric):
- Uses numbers and formulas
- More precise but complex
- Requires good data
- Example: "$2.5M potential loss, 15% probability"

**Key Formulas**:
- **SLE** (Single Loss Expectancy) = Asset Value × Exposure Factor
- **ARO** (Annual Rate of Occurrence) = How often per year
- **ALE** (Annual Loss Expectancy) = SLE × ARO

### 3️⃣ Risk Treatment

**Control Selection Factors**:
- Cost vs. benefit
- Technical feasibility
- User impact
- Regulatory requirements
- Organizational culture

**Control Categories**:
- **Preventive**: Stop bad things
- **Detective**: Find bad things
- **Corrective**: Fix bad things
- **Deterrent**: Discourage bad things
- **Compensating**: Alternative protection

### 4️⃣ Risk Monitoring

**Continuous Activities**:
- Track risk levels
- Monitor control effectiveness
- Identify new risks
- Update assessments
- Report to management',
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 4: Quiz - Risk Basics (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'A company identifies that their web server could be compromised by hackers exploiting an unpatched vulnerability, potentially exposing customer credit card data. In this scenario, what is the vulnerability?',
                    'options' => [
                        'The web server',
                        'The hackers',
                        'The unpatched software',
                        'The credit card data',
                    ],
                    'correct_options' => ['The unpatched software'],
                    'justifications' => [
                        'Incorrect! The web server is the ASSET being protected, not the vulnerability. Assets are the things we want to protect from harm.',
                        'Incorrect! The hackers are the THREAT, not the vulnerability. Threats are the potential danger sources that could exploit vulnerabilities.',
                        'Correct! The vulnerability is the weakness that can be exploited - in this case, the unpatched software. Vulnerabilities are the flaws or weaknesses in systems that threats can exploit.',
                        'Incorrect! The credit card data represents what creates the IMPACT if the vulnerability is exploited. It\'s the valuable information we\'re trying to protect.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 5: ISO 31000 Framework (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## ISO 31000: Risk Management Standard

### 🌐 ISO 31000 Overview

**Purpose**: International standard providing principles and guidelines for effective risk management

**Key Features**:
- Applicable to any organization
- Not specific to information security
- Focuses on integrating risk into decisions
- Emphasizes continuous improvement

### 🎯 ISO 31000 Principles

**Risk Management Should Be**:
1. **Integrated**: Part of all activities
2. **Structured**: Systematic approach
3. **Customized**: Tailored to context
4. **Inclusive**: Involve stakeholders
5. **Dynamic**: Respond to changes
6. **Best Information**: Use available data
7. **Human Factors**: Consider human behavior
8. **Continual Improvement**: Learn and adapt

### 🔄 ISO 31000 Process

```
Communication & Consultation ←→ Monitoring & Review
                ↓
        1. Scope, Context, Criteria
                ↓
        2. Risk Assessment
            • Identification
            • Analysis  
            • Evaluation
                ↓
        3. Risk Treatment
                ↓
        4. Recording & Reporting
```

### 📊 Risk Assessment Detail

**Risk Identification**:
- Find risks that might affect objectives
- Consider internal and external sources
- Include emerging risks

**Risk Analysis**:
- Understand nature of risk
- Determine likelihood and impact
- Consider existing controls
- Analyze uncertainties

**Risk Evaluation**:
- Compare against risk criteria
- Prioritize for treatment
- Consider risk tolerance
- Make treatment decisions

### 💡 ISO 31000 vs ISO 27005

| **Aspect** | **ISO 31000** | **ISO 27005** |
|------------|---------------|---------------|
| **Scope** | All risks | Information security risks |
| **Industry** | Any | IT/Security focused |
| **Detail** | High-level principles | Specific techniques |
| **Companion** | Standalone | Part of ISO 27000 family |',
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 5,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 6: NIST Risk Management Framework (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## NIST Risk Management Framework (RMF)

### 🏛️ NIST RMF Overview

**Purpose**: Structured process for integrating security and risk management into system development lifecycle

**Key Documents**:
- NIST SP 800-37: RMF Guide
- NIST SP 800-39: Managing Risk
- NIST SP 800-30: Risk Assessment
- NIST SP 800-53: Security Controls

### 🔄 The 7-Step RMF Process

**1. Prepare** (Step 0)
- Organization-wide preparation
- Establish risk management roles
- Develop risk management strategy

**2. Categorize**
- Determine information types
- Identify impact levels (Low/Moderate/High)
- Document system boundary

**3. Select**
- Choose baseline controls
- Tailor controls to system
- Document control selection

**4. Implement**
- Deploy security controls
- Document implementation
- Ensure proper configuration

**5. Assess**
- Test control effectiveness
- Identify deficiencies
- Document assessment results

**6. Authorize**
- Make risk-based decision
- Accept residual risk
- Grant Authorization to Operate (ATO)

**7. Monitor**
- Continuous monitoring
- Report security status
- Manage changes

### 📊 FIPS 199 Impact Levels

**Confidentiality, Integrity, Availability**:
- **Low**: Limited adverse effect
- **Moderate**: Serious adverse effect
- **High**: Severe or catastrophic effect

**System Categorization** = Highest of (C, I, A)

### 🛡️ Control Families (NIST SP 800-53)

**20 Control Families**:
- AC: Access Control
- AT: Awareness and Training
- AU: Audit and Accountability
- CA: Assessment and Authorization
- CM: Configuration Management
- CP: Contingency Planning
- IA: Identification and Authentication
- IR: Incident Response
- MA: Maintenance
- MP: Media Protection
- PE: Physical Protection
- PL: Planning
- PS: Personnel Security
- PT: PII Processing
- RA: Risk Assessment
- SA: System Acquisition
- SC: System Communications
- SI: System Information Integrity
- SR: Supply Chain
- PM: Program Management',
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 6,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 7: Quiz - Framework Selection (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'A US federal agency needs to implement a risk management program for a new information system processing citizen data. Which framework would be MOST appropriate?',
                    'options' => [
                        'ISO 31000 - it\'s the international standard',
                        'NIST RMF - designed for federal systems',
                        'COBIT - focuses on IT governance',
                        'PCI DSS - handles sensitive data',
                    ],
                    'correct_options' => ['NIST RMF - designed for federal systems'],
                    'justifications' => [
                        'Incorrect! While ISO 31000 is an excellent international standard for general risk management, US federal agencies are required to use NIST RMF under FISMA regulations.',
                        'Correct! NIST RMF is specifically designed for US federal information systems and is required by FISMA. It provides the specific controls and processes required for federal compliance.',
                        'Incorrect! COBIT focuses on IT governance and management rather than security risk management. It\'s not designed for federal compliance requirements.',
                        'Incorrect! PCI DSS is specific to payment card data protection, not general federal information systems. It wouldn\'t meet FISMA requirements.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 7,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 8: Other Major Frameworks (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Other Major Risk Frameworks

### 🎯 COBIT (Control Objectives for IT)

**Purpose**: IT governance and management framework

**COBIT 2019 Components**:
- **Governance Objectives**: EDM (Evaluate, Direct, Monitor)
- **Management Objectives**: APO, BAI, DSS, MEA domains
- **40 Governance/Management Objectives**
- **Design Factors**: Customize to organization

**Risk Focus**:
- APO12: Manage Risk
- EDM03: Ensure Risk Optimization
- Integrates with ISO 31000, COSO

### 🏗️ SABSA (Sherwood Applied Business Security Architecture)

**Purpose**: Risk-driven enterprise security architecture

**SABSA Layers** (What, Why, How, Who, Where, When):
1. **Contextual**: Business requirements
2. **Conceptual**: Security principles
3. **Logical**: Security services
4. **Physical**: Security mechanisms
5. **Component**: Products and tools
6. **Operational**: Processes and procedures

**Risk Integration**:
- Business-driven risk assessment
- Risk-based control selection
- Architecture risk analysis
- Through-life risk management

### 💳 PCI DSS Risk Approach

**Purpose**: Protect payment card data

**Risk-Based Requirements**:
- **Customized Approach** (v4.0): Risk-based validation
- **Targeted Risk Analysis**: For specific requirements
- **Risk Assessment**: Annual requirement (12.2)

**PCI Risk Elements**:
- Asset identification (card data flows)
- Threat and vulnerability assessment
- Risk analysis and prioritization
- Risk treatment through DSS requirements

### 🔄 OCTAVE (Operationally Critical Threat, Asset, and Vulnerability Evaluation)

**OCTAVE Variants**:
- **OCTAVE**: Original for large organizations
- **OCTAVE-S**: Streamlined for small organizations  
- **OCTAVE Allegro**: Simplified, focused approach

**OCTAVE Allegro Process**:
1. Establish risk measurement criteria
2. Develop information asset profile
3. Identify information asset containers
4. Identify areas of concern
5. Identify threat scenarios
6. Identify risks
7. Analyze risks
8. Select mitigation approach

### 📊 Framework Comparison

| **Framework** | **Best For** | **Strength** | **Consideration** |
|--------------|-------------|--------------|-------------------|
| **ISO 31000** | General risk | Flexible, universal | Not security-specific |
| **NIST RMF** | Federal/Regulated | Comprehensive controls | Complex, US-focused |
| **COBIT** | IT governance | Business alignment | Broad scope |
| **SABSA** | Architecture | Holistic approach | Requires expertise |
| **PCI DSS** | Card data | Prescriptive | Limited scope |
| **OCTAVE** | Self-assessment | Practical | Resource intensive |',
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 8,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 9: Threat and Vulnerability Identification (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Systematic Threat & Vulnerability Identification

### 🎯 Threat Identification Methods

**1. Threat Modeling Frameworks**
- **STRIDE**: Spoofing, Tampering, Repudiation, Info disclosure, DoS, Elevation
- **PASTA**: Process for Attack Simulation and Threat Analysis
- **MITRE ATT&CK**: Adversary tactics and techniques
- **Kill Chain**: Reconnaissance → Weaponization → Delivery → Exploitation → Installation → C2 → Actions

**2. Threat Intelligence Sources**
- **Open Source** (OSINT): Public feeds, forums, social media
- **Commercial**: Paid threat intel services
- **Government**: CERTs, ISACs, FBI/CISA alerts
- **Industry**: Peer sharing, industry groups
- **Internal**: Logs, incidents, honeypots

**3. Threat Categorization**
- **Natural**: Floods, earthquakes, fires
- **Human Intentional**: Hackers, insiders, terrorists
- **Human Unintentional**: Errors, accidents
- **Environmental**: Power failures, pollution
- **Technical**: Hardware/software failures

### 🔍 Vulnerability Identification

**Vulnerability Discovery Methods**:

**1. Technical Testing**
- **Vulnerability Scanning**: Automated tools (Nessus, Qualys)
- **Penetration Testing**: Manual exploitation attempts
- **Code Review**: Static/dynamic analysis
- **Configuration Review**: Baseline comparisons

**2. Process Review**
- **Gap Analysis**: Compare to standards
- **Compliance Audits**: Regulatory requirements
- **Process Walkthroughs**: Identify weaknesses
- **Control Testing**: Effectiveness validation

**3. Information Gathering**
- **Vendor Advisories**: Patches and bulletins
- **CVE Database**: Known vulnerabilities
- **Bug Bounty**: Crowdsourced discovery
- **Research**: Academic and industry

### 🔗 Threat-Vulnerability Pairing

**Matching Process**:
1. List identified threats
2. List discovered vulnerabilities
3. Determine exploitability
4. Assess likelihood
5. Calculate risk level

**Example Pairings**:
| **Threat** | **Vulnerability** | **Likelihood** | **Impact** |
|------------|------------------|----------------|------------|
| External hacker | Unpatched servers | High | High |
| Malicious insider | Excessive privileges | Medium | Very High |
| Ransomware | No offline backups | High | Critical |
| Physical theft | Unencrypted laptops | Medium | High |

### 📊 Advanced Identification Techniques

**Attack Surface Analysis**:
- Network attack surface
- Software attack surface
- Physical attack surface
- Social engineering surface

**Threat Hunting**:
- Hypothesis-driven investigation
- IoC (Indicators of Compromise) search
- Behavioral analysis
- Anomaly detection

**Crown Jewel Analysis**:
1. Identify critical assets
2. Map dependencies
3. Analyze attack paths
4. Prioritize protection',
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 9,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 10: Quiz - Threat-Vulnerability Analysis (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'During a risk assessment, you identify that your organization\'s customer database could be accessed by a malicious insider due to shared administrative credentials. Using STRIDE threat modeling, which threat category does this PRIMARILY represent?',
                    'options' => [
                        'Spoofing - fake identity used',
                        'Tampering - data could be modified',
                        'Information Disclosure - unauthorized access',
                        'Elevation of Privilege - gaining admin rights',
                    ],
                    'correct_options' => ['Elevation of Privilege - gaining admin rights'],
                    'justifications' => [
                        'Incorrect! While shared credentials could enable spoofing, the PRIMARY threat is that regular users can gain administrative access they shouldn\'t have.',
                        'Incorrect! Tampering refers to unauthorized modification of data. While possible after gaining admin access, it\'s a secondary concern, not the primary threat.',
                        'Incorrect! Information Disclosure could occur, but it\'s a result of the privilege elevation, not the primary threat. The main issue is unauthorized admin access.',
                        'Correct! This primarily represents Elevation of Privilege because users are gaining administrative access they shouldn\'t have through shared credentials. The shared credentials allow users to elevate their privileges beyond their authorized level.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 10,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 11: Practical Application (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Applying Risk Foundations

### 🏢 Case Study: Small Business Risk Assessment

**Scenario**: 50-person marketing firm handling client data

**Step 1: Context Setting**
- Business objectives: Grow 20%, maintain client trust
- Risk appetite: Low for client data loss
- Constraints: Limited IT budget

**Step 2: Asset Identification**
- Client contact databases
- Marketing campaign materials
- Financial records
- Employee laptops
- Office network infrastructure

**Step 3: Threat Identification**
- Ransomware (High - trending threat)
- Laptop theft (Medium - mobile workforce)
- Insider threat (Low - small team, high trust)
- Power outage (Medium - older building)

**Step 4: Vulnerability Assessment**
- No backup testing (Critical)
- Unencrypted laptops (High)
- Shared passwords (High)
- No UPS systems (Medium)

**Step 5: Risk Analysis**
| **Risk** | **Likelihood** | **Impact** | **Level** |
|----------|---------------|------------|-----------|
| Ransomware + No backups | High | Critical | Critical |
| Laptop theft + No encryption | Medium | High | High |
| Insider + Shared passwords | Low | High | Medium |
| Power loss + No UPS | Medium | Medium | Medium |

**Step 6: Treatment Plan**
1. **Critical**: Implement and test backups (Treat)
2. **High**: Deploy laptop encryption (Treat)
3. **Medium**: Password manager deployment (Treat)
4. **Medium**: Consider UPS for servers (Accept/Monitor)

### 📈 Measuring Success

**Key Risk Indicators (KRIs)**:
- % of systems with current patches
- Days since last backup test
- % of laptops encrypted
- Number of shared accounts
- Mean time to detect threats

**Risk Metrics Dashboard**:
- Risk heat map trends
- Control effectiveness scores
- Open risk items aging
- Risk treatment progress
- Residual risk levels

### 🎯 Quick Wins

**For Beginners**:
- Start with a simple risk register
- Use qualitative assessment first
- Focus on obvious high risks
- Document decisions

**For Intermediate**:
- Implement a framework
- Automate where possible
- Build risk culture
- Regular risk reviews

**For Advanced**:
- Integrate with business planning
- Use predictive analytics
- Continuous risk monitoring
- Board-level reporting',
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
                    'markdown' => "## Summary: Risk Foundations

### 🎯 Key Takeaways

#### Core Concepts
- **Risk = Threat × Vulnerability × Impact**
- **Four T's**: Treat, Transfer, Tolerate, Terminate
- **Two Approaches**: Qualitative (descriptive) vs Quantitative (numeric)
- **Continuous Process**: Identify → Assess → Treat → Monitor

#### Major Frameworks
- **ISO 31000**: Universal risk management principles
- **NIST RMF**: 7-step process for federal systems
- **COBIT**: IT governance with risk focus
- **SABSA**: Architecture-driven risk approach
- **OCTAVE**: Self-directed risk assessment

#### Threat & Vulnerability Identification
- **STRIDE**: Categorize threats systematically
- **MITRE ATT&CK**: Understand adversary behavior
- **Multiple Sources**: Technical, human, environmental
- **Continuous Discovery**: Threats and vulnerabilities evolve

### 📊 Framework Selection Guide

| **If You Are...** | **Consider...** | **Because...** |
|-------------------|-----------------|----------------|
| US Federal Agency | NIST RMF | Required by FISMA |
| Global Enterprise | ISO 31000 + 27005 | International recognition |
| IT-Focused | COBIT | Governance integration |
| Architecture-Driven | SABSA | Holistic approach |
| Processing Cards | PCI DSS | Compliance requirement |
| Self-Assessing | OCTAVE | Practical methodology |

### 💡 Risk Management Maturity

**Level 1 - Ad Hoc**:
- Reactive approach
- Informal processes
- Limited documentation

**Level 2 - Developing**:
- Basic risk register
- Some standard processes
- Periodic assessments

**Level 3 - Defined**:
- Formal framework adopted
- Regular assessments
- Risk-aware culture

**Level 4 - Managed**:
- Quantitative metrics
- Integrated with business
- Continuous monitoring

**Level 5 - Optimized**:
- Predictive analytics
- Risk-based decisions
- Continuous improvement

### 🚀 Next Steps

**For Beginners**:
- Learn one framework well
- Practice risk identification
- Build a simple risk register

**For Intermediate**:
- Compare frameworks
- Implement formal processes
- Develop risk metrics

**For Advanced**:
- Integrate frameworks
- Automate risk management
- Drive risk culture

### 🎪 Remember for CISSP

1. **Know the frameworks**: Strengths and use cases
2. **Understand the process**: Not just memorize steps
3. **Think business**: Risk management enables business
4. **Be practical**: Perfect is enemy of good
5. **Stay current**: Threats and frameworks evolve

Risk management is not about eliminating all risks - it's about making informed decisions that balance security needs with business objectives.",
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

        $this->command->info('✓ Created '.count($studyNoteBlocks).' study note blocks for Risk Foundations');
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
                            'Understand fundamental risk management principles and terminology',
                            'Apply major risk frameworks (ISO, NIST, COBIT, SABSA, PCI) appropriately',
                            'Identify threats and vulnerabilities systematically',
                            'Establish risk management foundations for organizations',
                            'Select appropriate risk frameworks based on organizational needs',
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
                    'Understand fundamental risk management principles and terminology',
                    'Apply major risk frameworks (ISO, NIST, COBIT, SABSA, PCI) appropriately',
                    'Identify threats and vulnerabilities systematically',
                    'Establish risk management foundations for organizations',
                    'Select appropriate risk frameworks based on organizational needs',
                ],
            ], 'study_note_id'),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
