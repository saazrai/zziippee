<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L3T5Seeder extends Seeder
{
    /**
     * Domain 1, Lesson 3, Topic 5: Due Care and Due Diligence
     *
     * ENHANCED VERSION - 10/10 Quality Study Notes with Visual Learning
     * Comprehensive coverage of due care/due diligence concepts, legal implications,
     * practical applications, and control theory integration
     * Progressive disclosure for beginner, intermediate, and advanced learners
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 3, Topic 5: Due Care and Due Diligence...');

        // Find the topic by its natural identifier (topic code)
        $topicId = $this->getTopicIdByCode('Due-Care-Diligence');
        if (! $topicId) {
            $this->command->error('❌ Topic Due-Care-Diligence not found. Please run CISSPSeeder first.');

            return;
        }

        // Create or get the study note for this topic
        $studyNoteId = $this->createStudyNote($topicId, 'Due Care and Due Diligence', 'Master the fundamental legal and operational concepts of due care and due diligence in information security, including planning, implementation, monitoring, and legal liability protection.');

        // Study Note Blocks - Enhanced 10/10 content with visual learning, practical applications, and legal context
        $studyNoteBlocks = [
            // 1. Introduction with Learning Objectives (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "# Due Care and Due Diligence

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Learning Goals:**
- **Define** due care and due diligence with clear distinctions between the concepts
- **Explain** the legal and business importance of demonstrating due care and due diligence
- **Apply** due care and due diligence principles to real-world security scenarios
- **Analyze** how control theory relates to due care and due diligence implementation
- **Evaluate** organizational practices to determine adequacy of due care and due diligence
- **Design** comprehensive due care and due diligence programs for organizations

---

## Why Due Care and Due Diligence Matter

🏛️ **Think of due care and due diligence as the legal foundation of security:**

Just like a building needs proper permits and inspections, security programs need **due care** and **due diligence** to:
- ✅ **Protect against legal liability** when incidents occur
- 📋 **Demonstrate reasonable behavior** to regulators and courts
- 🛡️ **Reduce organizational risk** through proper planning and execution
- 👥 **Show senior management accountability** for security decisions

### 🎨 **Visual: The Security Responsibility Foundation**

```
                    🏛️ LEGAL PROTECTION
                         ↑
                   🛡️ RISK REDUCTION
                         ↑
              ┌─────────────────────────┐
              │      DUE DILIGENCE      │ ← 👁️ Monitor & Detect
              │    \"Knowing what to do\"  │   📊 Oversight & Control
              └─────────────────────────┘   🔄 Plan Adjustment
                         ↑
              ┌─────────────────────────┐
              │       DUE CARE          │ ← ⚡ Action & Implementation
              │   \"Doing the right thing\" │   🔧 Proper Execution
              └─────────────────────────┘   📋 Following Plans
                         ↑
                  🏗️ FOUNDATIONAL PLANNING
```

---

## The Essential Distinction

### 🧠 **Memory Device: \"Plan vs. Do\"**

**📋 Due Diligence = PLANNING**
- \"What **should** be done?\"
- Creating policies, procedures, standards
- Establishing oversight and monitoring
- Adjusting plans when conditions change

**⚡ Due Care = DOING**
- \"What **is** being done?\"
- Following established procedures
- Implementing security controls
- Taking proper actions at the right time

### 💡 **Simple Example**
- **Due Diligence**: Writing a backup policy and monitoring procedure
- **Due Care**: Actually performing daily backups according to the policy

---

## Coming Up Next

We'll explore:
- 📚 **Legal definitions** and business implications
- 🔄 **Control theory** and feedback loops
- 🛡️ **Practical applications** in security management
- ⚖️ **Legal protection** and liability reduction
- 🎯 **Implementation strategies** for organizations

Let's build your expertise in these fundamental security governance concepts! 🚀",
                ]),
                'type' => 'text',
                'sort_order' => 1,
                'is_optional' => false,
            ],

            // 2. Core Definitions and Legal Framework (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Core Definitions and Legal Framework

### 📚 **Official Legal Definitions**

#### **🛡️ Due Care**
> **\"The effort made by a prudent party to avoid harm to another party while maintaining the other party's expectations.\"**

**Key Components:**
- 📋 **All reasonable and prudent actions** to plan and carry out responsibilities
- 🔄 **Complete lifecycle coverage** from conception to end-of-life disposal
- ⚡ **Proper execution** of established plans and procedures
- 🎯 **Meeting stakeholder expectations** while avoiding harm

#### **👁️ Due Diligence**
> **\"All reasonable and prudent actions to monitor, control, manage, and redirect plans and actions.\"**

**Key Components:**
- 📊 **Continuous monitoring** of security systems and environment
- 🔍 **Environmental awareness** for new risks and threats
- 🔄 **Plan adjustment** when conditions change
- 📈 **Oversight and control** of ongoing activities

### 🎨 **Visual: The Due Care/Due Diligence Cycle**

```
        🔄 CONTINUOUS IMPROVEMENT CYCLE
                      ↑
    📊 DUE DILIGENCE       📋 DUE DILIGENCE
    Monitor & Detect  ←→   Plan & Establish
    \"Are we doing it?\"      \"What should we do?\"
            ↓                    ↓
       📈 Measure          🎯 Standards
       🚨 Alert            📋 Policies
       🔄 Adjust           🛠️ Procedures
            ↓                    ↓
         ⚡ DUE CARE
         Implement & Execute
         \"Actually doing it\"
```

### ⚖️ **Legal and Business Importance**

#### **🏛️ Why Courts and Regulators Care**
1. **📊 Demonstrates Competence**: Shows management takes security seriously
2. **⚖️ Reduces Liability**: Helps disprove negligence in case of incidents
3. **🎯 Industry Standard**: Establishes \"reasonable person\" behavior
4. **📈 Business Continuity**: Protects organizational interests and assets

#### **💰 Financial Protection Benefits**
- 🛡️ **Reduced legal liability** in case of security incidents
- 📉 **Lower insurance premiums** for demonstrable security practices
- 🤝 **Customer confidence** through visible security governance
- 📊 **Regulatory compliance** reducing fine and penalty risks

### 🎯 **The \"Prudent Person\" Standard**

#### **🤔 What Makes Actions \"Reasonable and Prudent\"?**

**✅ Prudent Actions:**
- Similar to what **peers with equivalent experience, education, and authority** would do
- Based on **industry best practices** and established standards
- Consider **available resources** and organizational context
- Include **documented justification** for decisions made

**❌ Imprudent Actions:**
- **Reckless disregard** for established safety or security procedures
- **Ignoring known risks** without proper mitigation
- **Acting on hunches** without logical justification
- **Failing to plan** for foreseeable contingencies

### 📋 **Real-World Examples**

#### **🏥 Healthcare Organization Example**
**Due Diligence:**
- Establish HIPAA compliance policies
- Create data breach response procedures
- Monitor access logs regularly
- Update policies when regulations change

**Due Care:**
- Train staff on HIPAA requirements
- Implement access controls properly
- Respond to security alerts promptly
- Follow incident response procedures

#### **🏢 Corporate Environment Example**
**Due Diligence:**
- Develop vendor security assessment program
- Create employee background check procedures
- Establish continuous monitoring systems
- Review and update security policies annually

**Due Care:**
- Actually perform vendor security assessments
- Conduct background checks before hiring
- Monitor security systems daily
- Follow established procedures consistently

### ⚠️ **What's NOT Enough Anymore**

**❌ Insufficient Due Diligence (According to Recent Court Cases):**
- Simply **publishing policies** without monitoring compliance
- **One-time assessments** without ongoing oversight
- **Checkbox compliance** without measuring effectiveness
- **Ignoring alerts** from security systems

**✅ Required for Adequate Due Diligence:**
- **Documented monitoring** and enforcement capabilities
- **Active oversight** of policy compliance
- **Regular assessment** and improvement of security measures
- **Responsive adjustment** when threats or conditions change",
                ]),
                'type' => 'text',
                'sort_order' => 2,
                'is_optional' => false,
            ],

            // 3. Control Theory and Cybernetics (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Control Theory and Cybernetics Integration

### 🔄 **Control Loops: The Technical Foundation**

Due care and due diligence are deeply rooted in **control theory (cybernetics)** - the science of control and communication in systems.

### 🎨 **Visual: Control Loop Architecture**

```
🎯 HIGHER-LEVEL CONTROL LOOP
├── 📊 Receives measurements from lower loops
├── 🎛️ Sends commands to lower loops  
└── 👁️ Monitors overall system state
         ↓ Commands
         ↑ Status Reports
┌─────────────────────────────────────┐
│        MAIN CONTROL LOOP            │
│                                     │
│  📊 FEEDBACK LOOP                   │
│  ├── Measure current state          │
│  ├── Compare to desired state       │
│  └── Report to higher level         │
│           ↓                         │
│  🧠 LOGIC/DECISION MODEL            │ ← DUE CARE
│  ├── Analyze current conditions     │   (Taking Actions)
│  ├── Determine required actions     │
│  └── Execute control commands       │
│           ↓                         │
│  🔄 SYSTEM BEING CONTROLLED         │
│  ├── Receive control inputs         │
│  ├── Change state as directed       │
│  └── Provide status feedback        │ ← DUE DILIGENCE
└─────────────────────────────────────┘   (Monitoring)
```

### 🧠 **Three Essential Elements of Every Control Loop**

#### **1. 📊 Feedback Loop - Measurement**
**Purpose**: Measures current system state and directs changes
**Due Diligence Role**: 
- Monitor current security posture
- Detect deviations from desired state
- Track effectiveness of security controls
- Report status to management

**Examples:**
- Security monitoring systems measuring network traffic
- Vulnerability scanners assessing system security
- Compliance audits measuring policy adherence
- Risk assessments evaluating threat landscape

#### **2. 🧠 Logic/Decision Model - Action**
**Purpose**: Determines actions based on current and past system states  
**Due Care Role**:
- Execute appropriate security responses
- Implement corrective actions
- Follow established procedures
- Take prudent action based on available information

**Examples:**
- Incident response team acting on security alerts
- IT staff applying security patches promptly
- Management approving security budget allocations
- Employees following security policies

#### **3. 🔗 Higher-Level Control Integration**
**Purpose**: Connects with oversight systems for strategic direction
**Both Due Care and Due Diligence**:
- Receive strategic direction from senior management
- Report security status to executive level
- Coordinate with other organizational control systems
- Align with business objectives and risk tolerance

### 🎯 **Practical Control Loop Implementation**

#### **🚨 Security Incident Response Control Loop**

```
📊 DETECTION (Due Diligence)
├── 🔍 Monitor security events
├── 🚨 Identify potential incidents  
├── 📈 Measure incident severity
└── 📊 Report to incident response team
         ↓
🧠 RESPONSE LOGIC (Due Care)
├── 🎯 Classify incident type
├── 📋 Follow response procedures
├── ⚡ Execute containment actions
└── 🔧 Implement recovery steps
         ↓
🔄 SYSTEM ADJUSTMENT
├── 🛠️ Apply security fixes
├── 🔒 Strengthen controls
├── 📚 Update procedures
└── 📊 Measure effectiveness
         ↑___________________|
```

#### **📋 Policy Management Control Loop**

```
📊 MONITORING (Due Diligence)
├── 👁️ Track policy compliance
├── 📈 Measure control effectiveness
├── 🌍 Monitor environmental changes
└── 📊 Report compliance status
         ↓
🧠 MANAGEMENT DECISIONS (Due Care)
├── 📝 Update policies as needed
├── 🎓 Provide additional training
├── 🔧 Improve control implementations
└── ⚖️ Enforce policy violations
         ↓
🔄 ORGANIZATIONAL BEHAVIOR
├── 👥 Employee actions improve
├── 🛡️ Security posture strengthens
├── 📊 Compliance metrics improve
└── 🎯 Risk levels decrease
         ↑___________________|
```

### ⚖️ **Management Responsibility Integration**

### 💡 **Key Insight: "You Cannot Manage What You Do Not Measure"**

This business school principle directly connects to due care and due diligence:

**📊 Measurement (Due Diligence):**
- Establish metrics for security performance
- Monitor key risk indicators
- Track control effectiveness
- Assess environmental changes

**🎛️ Management (Due Care):**
- Act on measurement results
- Allocate resources appropriately
- Implement necessary changes
- Hold people accountable

### 🎯 **Why Control Theory Matters for Security**

#### **🔍 Root Cause Analysis**
> "Many information security compromises happen because of management decisions rather than being technically outsmarted by attackers."

**Common Management Failures:**
- 📊 **Inadequate identification** of security control needs
- 👁️ **Insufficient monitoring** of security assessments
- 📋 **Poor requirements definition** for security functionality
- 🔒 **Inadequate implementation** of data protection requirements

#### **🛡️ Security Control Categories Affected**

**📊 Systems and Information Integrity:**
- **Risk**: Failures to identify security control needs
- **Control Solution**: Due diligence in threat assessment and monitoring

**🔒 Confidentiality and Privacy:**
- **Risk**: Ignoring data protection legal and ethical requirements  
- **Control Solution**: Due care in implementing privacy controls

**✅ Non-repudiation and Authenticity:**
- **Risk**: Failing to incorporate functional requirements into business logic
- **Control Solution**: Due care in requirements analysis and implementation

### 🎨 **Integration Example: Email Security Control Loop**

```
🎯 BUSINESS REQUIREMENT
"Protect sensitive email communications"
         ↓
📊 DUE DILIGENCE ACTIVITIES
├── 🔍 Monitor email security threats
├── 📈 Assess encryption effectiveness  
├── 👥 Track user compliance with email policies
└── 📊 Report security status to management
         ↓
🧠 DUE CARE ACTIVITIES  
├── 🔒 Implement email encryption
├── 🎓 Train users on secure email practices
├── 🛠️ Configure email security gateways
└── 📋 Enforce email security policies
         ↓
🔄 SYSTEM FEEDBACK
├── 📉 Reduced email-based security incidents
├── 📈 Improved compliance measurements
├── 🎯 Enhanced threat detection capabilities
└── 💼 Greater business confidence in email security
```

This control theory foundation ensures that due care and due diligence work together systematically to create robust, self-improving security programs.',
                ]),
                'type' => 'text',
                'sort_order' => 3,
                'is_optional' => false,
                'target_audience' => 'intermediate,advanced',
            ],

            // 4. Practical Applications and Implementation (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Practical Applications and Implementation

### 🛠️ **Real-World Due Diligence Activities**

Due diligence creates the **foundation** for security through planning, monitoring, and oversight.

#### **📋 Vendor and Supply Chain Due Diligence**

**🔍 Before Using Off-Site Storage Vendors:**
```
📊 SECURITY GOVERNANCE REVIEW
├── 📋 Review vendor's security policies
├── 🏆 Verify certifications (ISO 27001, SOC 2)
├── 🔐 Assess access control procedures
└── 📈 Evaluate incident response capabilities

🔍 SECURITY AUDIT ACTIVITIES  
├── 🏢 On-site security assessment
├── 👥 Interview vendor security personnel
├── 🛠️ Test technical security controls
└── 📊 Compare to organizational standards

📋 ONGOING MONITORING REQUIREMENTS
├── 📈 Regular security status reports
├── 🚨 Incident notification procedures
├── 🔄 Annual security reassessments
└── 📊 Performance metrics tracking
```

**🎯 Goal**: Ensure vendor security ≥ your organizational security standards

#### **👥 Personnel Security Due Diligence**

**📋 Before Granting Data Access:**
```
🔍 BACKGROUND VERIFICATION
├── 🎓 Education and certification verification
├── 💼 Employment history validation
├── 🏛️ Criminal background checks
└── 📞 Professional reference checks

📊 ONGOING PERSONNEL ASSURANCE
├── 📅 Periodic background re-verification
├── 🎓 Continuous training and awareness
├── 👁️ Behavior monitoring and reporting
└── 🔄 Access review and validation
```

#### **🔄 Operational Security Due Diligence**

**📊 Continuous Monitoring Framework:**
```
👁️ SECURITY POSTURE MONITORING
├── 🚨 Real-time security event monitoring
├── 📈 Key performance indicator tracking
├── 🔍 Vulnerability assessment programs
└── 📊 Risk assessment updates

🔄 ENVIRONMENTAL AWARENESS
├── 🌍 Threat intelligence monitoring
├── 📰 Industry security trend analysis  
├── ⚖️ Regulatory requirement changes
└── 🏢 Business environment evolution

📋 PLAN ADJUSTMENT PROCESSES
├── 🔄 Policy and procedure updates
├── 🎯 Control effectiveness improvements
├── 📊 Resource allocation adjustments
└── 🎓 Training program modifications
```

### ⚡ **Real-World Due Care Activities**

Due care **implements** the plans and procedures established through due diligence.

#### **🛡️ Daily Security Operations Due Care**

**📅 Routine Security Activities:**
```
🔧 CONTROL IMPLEMENTATION
├── 💻 Apply security patches promptly
├── 🔐 Configure systems per security standards
├── 🚨 Respond to security alerts immediately
└── 📋 Follow incident response procedures

👥 PERSONNEL RESPONSIBILITIES  
├── 🎓 Complete required security training
├── 📋 Follow established security policies
├── 🚨 Report security incidents promptly
└── 🔐 Use security tools properly

📊 MANAGEMENT OVERSIGHT
├── 📈 Review security metrics regularly
├── 💰 Allocate security resources appropriately
├── ⚖️ Enforce policy compliance
└── 🎯 Make risk-based security decisions
```

#### **📋 Compliance and Documentation Due Care**

**📚 Maintaining Proper Records:**
```
📊 ACTIVITY DOCUMENTATION
├── 📝 Log all security-related activities
├── 📋 Maintain incident response records
├── 🎓 Document training completion
└── 📈 Track metric and KPI data

⚖️ COMPLIANCE DEMONSTRATION
├── 📊 Prepare audit evidence
├── 📋 Maintain policy compliance records
├── 🔍 Support regulatory examinations
└── 📈 Report security status to stakeholders
```

### 🎯 **Modern Legal Requirements**

#### **⚠️ What's Changed: Beyond Policy Publication**

**❌ Previously Acceptable (No Longer Sufficient):**
- 📋 Publishing security policies
- 📊 Annual compliance assessments
- 🎓 Basic security awareness training
- 📝 Documenting procedures

**✅ Currently Required for Legal Protection:**
- 👁️ **Active monitoring** of policy compliance
- 📊 **Continuous assessment** of control effectiveness
- 🚨 **Prompt response** to security alerts and incidents
- 🔄 **Regular updates** based on changing conditions

#### **📊 Evidence-Based Due Diligence**

**Courts and Regulators Now Expect:**
```
📈 MEASURABLE OUTCOMES
├── 📊 Security metrics that demonstrate improvement
├── 🎯 Key performance indicators with targets
├── 📉 Trend analysis showing risk reduction
└── 💰 Cost-benefit analysis of security investments

👁️ ACTIVE OVERSIGHT
├── 🔍 Regular monitoring reports with analysis
├── 🚨 Documented response to security events
├── 🔄 Evidence of plan adjustments based on findings
└── 📋 Management review and approval records

🎯 CONTINUOUS IMPROVEMENT
├── 📊 Lessons learned from incidents
├── 🔄 Process improvements implemented
├── 🎓 Enhanced training based on gaps identified
└── 📈 Demonstrable security posture enhancement
```

### 🏢 **Organizational Implementation Strategy**

#### **🎯 Senior Management Due Care and Due Diligence**

**👑 Executive Responsibilities:**
```
📋 DUE DILIGENCE (Strategic Planning)
├── 🎯 Establish security governance framework
├── 💰 Allocate appropriate security resources
├── 📊 Monitor organizational security posture
└── 🔄 Adjust strategy based on threat landscape

⚡ DUE CARE (Strategic Execution)
├── 🎯 Make risk-informed security decisions
├── 👥 Hold management accountable for security
├── 📊 Review security metrics regularly
└── 💼 Demonstrate security leadership
```

#### **🛠️ Operational Team Due Care and Due Diligence**

**👨‍💻 Technical Team Responsibilities:**
```
📊 DUE DILIGENCE (Operational Monitoring)
├── 👁️ Monitor security systems continuously
├── 📈 Track security control effectiveness
├── 🔍 Identify new threats and vulnerabilities
└── 📊 Report status to management

⚡ DUE CARE (Operational Execution)
├── 🔧 Implement security controls properly
├── 🚨 Respond to incidents promptly
├── 📋 Follow established procedures
└── 🎓 Maintain security skills and knowledge
```

### 💡 **Success Factors for Implementation**

#### **🎯 Key Elements for Effective Due Care and Due Diligence**

1. **📋 Clear Documentation**
   - Well-defined policies and procedures
   - Explicit roles and responsibilities
   - Documented decision-making processes

2. **👁️ Active Monitoring**
   - Real-time security monitoring systems
   - Regular compliance assessments
   - Continuous environmental scanning

3. **⚡ Prompt Response**
   - Rapid incident response capabilities
   - Quick adaptation to new threats
   - Timely implementation of improvements

4. **📊 Measurable Outcomes**
   - Security metrics and KPIs
   - Regular reporting and analysis
   - Demonstrable improvement over time

5. **🔄 Continuous Improvement**
   - Regular review and update cycles
   - Integration of lessons learned
   - Adaptation to changing conditions

### 🚨 **Common Implementation Pitfalls**

#### **❌ Avoiding These Mistakes**

**📋 Documentation Without Action:**
- Creating policies but not enforcing them
- Monitoring systems but ignoring alerts
- Planning improvements but not implementing them

**🎯 Checkbox Mentality:**
- Focusing on compliance rather than security outcomes
- Meeting minimum requirements without considering effectiveness
- One-time activities without ongoing maintenance

**👥 Responsibility Gaps:**
- Unclear accountability for security activities
- Inadequate communication between teams
- Missing executive oversight and support",
                ]),
                'type' => 'text',
                'sort_order' => 4,
                'is_optional' => false,
            ],

            // 5. Legal Protection and Liability Management (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Legal Protection and Liability Management

### ⚖️ **Why Legal Protection Matters**

In today's business environment, **prudence is mandatory**. Due care and due diligence are your primary defenses against negligence claims when security incidents occur.

### 🎨 **Visual: Legal Protection Framework**

```
🏛️ LEGAL PROTECTION HIERARCHY

📊 INCIDENT OCCURS
├── 🔍 Investigation begins
├── ⚖️ Legal analysis of organizational response
└── 💰 Liability determination
         ↓
❓ KEY LEGAL QUESTIONS
├── \"Did the organization know what to do?\" → Due Diligence
├── \"Did the organization actually do it?\" → Due Care  
├── \"Were actions reasonable and prudent?\" → Standard of Care
└── \"Was there proper oversight and monitoring?\" → Ongoing Diligence
         ↓
✅ ADEQUATE → 🛡️ REDUCED LIABILITY
❌ INADEQUATE → 💸 INCREASED LIABILITY
```

### 📊 **The \"Negligence Test\" Framework**

When incidents occur, courts evaluate organizational behavior using four key criteria:

#### **1. 📋 Duty of Care**
**Question**: \"Did the organization have a responsibility to protect the affected parties?\"

**Evidence of Duty:**
- 🏢 **Fiduciary relationships** with customers, employees, partners
- ⚖️ **Regulatory requirements** (HIPAA, PCI DSS, SOX)
- 🤝 **Contractual obligations** for data protection
- 🏛️ **Professional standards** (ISC2 Code of Ethics)

#### **2. 🚨 Breach of Duty**
**Question**: \"Did the organization fail to meet their duty of care?\"

**Evidence of Breach:**
- 📋 **Missing policies** or procedures for known risks
- 👁️ **Inadequate monitoring** of security systems
- ⚡ **Slow response** to known threats or incidents
- 🔄 **Failure to update** controls for new risks

#### **3. 🎯 Causation**
**Question**: \"Did the breach of duty directly cause the harm?\"

**Causation Analysis:**
- 🔗 **Direct connection** between inadequate controls and incident
- 📊 **Evidence** that proper controls would have prevented harm
- ⏰ **Timeline analysis** of organizational actions vs. incident

#### **4. 💰 Damages**
**Question**: \"Was there actual harm or loss?\"

**Types of Damages:**
- 💸 **Direct financial losses** (theft, fraud, business interruption)
- 👥 **Reputation damage** and customer loss
- ⚖️ **Regulatory fines** and penalties
- 💼 **Legal and remediation costs**

### 🛡️ **How Due Care and Due Diligence Provide Protection**

#### **📊 Demonstrating Due Diligence**

**✅ Strong Legal Defense:**
```
📋 PLANNING EVIDENCE
├── 📚 Comprehensive security policies
├── 🎯 Risk assessment documentation
├── 📊 Regular security reviews and updates
└── 🔄 Adaptation to changing threats

👁️ MONITORING EVIDENCE  
├── 🚨 Active security monitoring systems
├── 📈 Regular compliance assessments
├── 🔍 Vulnerability management programs
└── 📊 Environmental threat tracking

🎯 OVERSIGHT EVIDENCE
├── 👑 Management review and approval
├── 📈 Security metrics and KPI tracking
├── 🔄 Regular policy and procedure updates
└── 💰 Appropriate resource allocation
```

#### **⚡ Demonstrating Due Care**

**✅ Strong Legal Defense:**
```
🔧 IMPLEMENTATION EVIDENCE
├── 🛠️ Proper security control deployment
├── 🎓 Employee training and awareness
├── 📋 Consistent procedure following
└── 🔐 Appropriate access controls

🚨 RESPONSE EVIDENCE
├── ⚡ Prompt incident response
├── 📊 Proper notification procedures
├── 🔧 Effective containment and recovery
└── 📚 Documentation of actions taken

📊 IMPROVEMENT EVIDENCE
├── 🔄 Lessons learned integration
├── 📈 Control effectiveness enhancement
├── 🎓 Additional training implementation
└── 🛠️ Process improvement deployment
```

### 💼 **Senior Management Liability Protection**

#### **👑 Executive Responsibility**

> \"Senior management must show due care and due diligence to reduce their culpability and liability when a loss occurs.\"

**🎯 Key Executive Actions for Liability Protection:**

```
📋 STRATEGIC DUE DILIGENCE
├── 🎯 Establish clear security governance
├── 💰 Allocate adequate security resources
├── 📊 Monitor organizational security posture
└── 🔄 Adapt strategy based on risk changes

⚡ OPERATIONAL DUE CARE
├── 🎯 Make informed security decisions
├── 👥 Hold teams accountable for security
├── 📊 Review security reports regularly
└── 💼 Demonstrate visible security leadership
```

#### **📊 Board-Level Responsibilities**

**🏛️ Board Due Diligence:**
- 📋 **Oversight** of security strategy and resource allocation
- 📊 **Monitoring** of organizational security performance
- 🎯 **Governance** of risk management and compliance
- 💰 **Fiduciary responsibility** for stakeholder protection

**⚡ Board Due Care:**
- 🎯 **Active participation** in security governance
- 📊 **Regular review** of security metrics and incidents
- 💰 **Appropriate funding** for security initiatives
- 👥 **Accountability** for security leadership performance

### 📊 **Documentation and Evidence Requirements**

#### **📋 Essential Documentation for Legal Protection**

**🎯 Policy and Planning Documents:**
```
📚 GOVERNANCE DOCUMENTATION
├── 📋 Security policies and standards
├── 🎯 Risk management procedures
├── 📊 Incident response plans
└── 🔄 Business continuity procedures

📈 MONITORING DOCUMENTATION
├── 🚨 Security monitoring procedures
├── 📊 Compliance assessment results
├── 🔍 Vulnerability assessment reports
└── 📈 Risk assessment updates
```

**⚡ Implementation and Response Records:**
```
🔧 OPERATIONAL RECORDS
├── 📋 Training completion records
├── 🛠️ Control implementation evidence
├── 🚨 Incident response logs
└── 📊 Compliance demonstration records

📈 IMPROVEMENT DOCUMENTATION
├── 🔄 Lessons learned reports
├── 📊 Process improvement implementations
├── 🎓 Enhanced training deployments
└── 🛠️ Control effectiveness enhancements
```

### 🎯 **Practical Legal Protection Strategies**

#### **🛡️ Building Your Legal Defense**

**1. 📊 Establish Clear Standards**
   - Document what \"reasonable and prudent\" means for your organization
   - Reference industry standards and best practices
   - Create measurable criteria for security performance

**2. 👁️ Demonstrate Active Monitoring**
   - Implement comprehensive security monitoring
   - Document regular review and analysis activities
   - Show prompt response to identified issues

**3. ⚡ Evidence Proper Response**
   - Maintain detailed incident response records
   - Document decision-making processes and rationale
   - Show continuous improvement based on lessons learned

**4. 🔄 Show Continuous Improvement**
   - Document regular updates to policies and procedures
   - Evidence adaptation to new threats and technologies
   - Demonstrate increasing security effectiveness over time

### ⚠️ **High-Risk Legal Scenarios**

#### **🚨 Situations Requiring Extra Due Care and Due Diligence**

**🏥 Healthcare Organizations:**
- HIPAA compliance and patient data protection
- Medical device security and patient safety
- Breach notification and regulatory reporting

**🏦 Financial Services:**
- Customer financial data protection
- Regulatory compliance (SOX, GLBA, PCI DSS)
- Fraud prevention and detection

**🏛️ Government Contractors:**
- Federal security requirements (NIST, FedRAMP)
- Classified information protection
- Supply chain security

**🌍 International Operations:**
- GDPR and privacy regulation compliance
- Cross-border data transfer protections
- Multi-jurisdictional legal requirements

### 💡 **Key Takeaways for Legal Protection**

1. **📊 Documentation is Critical** - \"If it's not documented, it didn't happen\"
2. **⚡ Actions Must Match Policies** - Implementation must align with planning
3. **👁️ Monitoring Must Be Active** - Passive compliance is no longer sufficient
4. **🔄 Improvement Must Be Continuous** - Adapt to changing threats and requirements
5. **👑 Management Must Be Engaged** - Executive oversight and accountability are essential",
                ]),
                'type' => 'text',
                'sort_order' => 5,
                'is_optional' => false,
            ],

            // 6. Quiz - Due Care and Due Diligence Knowledge Check (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'type' => 'quiz',
                    'questions' => [
                        [
                            'question' => 'What is the fundamental difference between due care and due diligence?',
                            'options' => [
                                'Due care is planning; due diligence is implementation',
                                'Due diligence is planning and monitoring; due care is implementation and execution',
                                'Due care is for technical staff; due diligence is for management',
                                'Due care and due diligence are the same concept',
                            ],
                            'correct' => 1,
                            'explanation' => 'Due diligence involves knowing what should be done and planning for it, including monitoring and oversight. Due care involves doing the right action at the right time - actually implementing and executing the plans.',
                        ],
                        [
                            'question' => 'In control theory, where are due care and due diligence primarily found within control loops?',
                            'options' => [
                                'Due care in feedback loops; due diligence in decision models',
                                'Due care in decision models; due diligence in feedback loops',
                                'Both are found only in the decision models',
                                'Both are found only in the feedback loops',
                            ],
                            'correct' => 1,
                            'explanation' => 'Due care is found in the logic/decision model (taking action), while due diligence is performed through feedback loops that measure current state and track effectiveness.',
                        ],
                        [
                            'question' => 'According to recent legal developments, what is no longer sufficient to demonstrate adequate due diligence?',
                            'options' => [
                                'Publishing security policies without active monitoring and enforcement',
                                'Conducting annual security assessments',
                                'Providing employee security training',
                                'Implementing technical security controls',
                            ],
                            'correct' => 0,
                            'explanation' => 'Courts and regulators now require organizations to have documented and active monitoring and enforcement capabilities, not just published policies. Simply having policies without ensuring compliance is insufficient.',
                        ],
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 6,
                'is_optional' => false,
            ],

            // 7. Advanced Implementation Strategies (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Advanced Implementation Strategies

### 🚀 **Enterprise-Scale Due Care and Due Diligence Programs**

For large organizations, implementing due care and due diligence requires sophisticated coordination across multiple business units, geographic regions, and regulatory environments.

### 🎯 **Multi-Layered Governance Architecture**

#### **🏛️ Strategic Level (Board and C-Suite)**
```
👑 EXECUTIVE DUE DILIGENCE
├── 🎯 Set organizational risk tolerance
├── 💰 Allocate security resources strategically
├── 📊 Monitor enterprise-wide security posture
└── 🔄 Adapt strategy based on business changes

⚡ EXECUTIVE DUE CARE
├── 🎯 Make risk-informed investment decisions
├── 👥 Ensure accountability at all levels
├── 📊 Review security performance regularly
└── 💼 Demonstrate visible security leadership
```

#### **📊 Operational Level (Departments and Business Units)**
```
👁️ OPERATIONAL DUE DILIGENCE
├── 📈 Monitor unit-specific security metrics
├── 🔍 Assess local threat landscapes
├── 📋 Track compliance with corporate policies
└── 🔄 Update procedures based on local needs

⚡ OPERATIONAL DUE CARE
├── 🛠️ Implement security controls properly
├── 🎓 Train staff on security procedures
├── 🚨 Respond to incidents promptly
└── 📊 Report status to enterprise level
```

#### **🔧 Technical Level (IT and Security Teams)**
```
🔍 TECHNICAL DUE DILIGENCE
├── 👁️ Monitor security systems continuously
├── 📊 Assess control effectiveness
├── 🔍 Identify technical vulnerabilities
└── 📈 Track security tool performance

⚡ TECHNICAL DUE CARE
├── 🛠️ Configure systems securely
├── 🔧 Apply patches and updates promptly
├── 🚨 Investigate and respond to alerts
└── 📋 Maintain accurate documentation
```

### 🌍 **Global Organization Considerations**

#### **🗺️ Multi-Jurisdictional Compliance**

**🏛️ Regulatory Complexity Management:**
```
📋 REGULATORY DUE DILIGENCE
├── 🔍 Monitor regulatory changes globally
├── 📊 Assess impact on organizational operations
├── ⚖️ Map requirements to existing controls
└── 🔄 Update programs based on new requirements

⚡ COMPLIANCE DUE CARE
├── 🛠️ Implement region-specific controls
├── 📊 Report to multiple regulatory bodies
├── 🎓 Train staff on local requirements
└── 📋 Maintain jurisdiction-specific documentation
```

**🌐 Cultural and Language Considerations:**
- 🗣️ **Multilingual policies** and training materials
- 🏛️ **Cultural sensitivity** in security awareness programs
- 📊 **Local metrics** that align with corporate standards
- 🤝 **Regional partnerships** for threat intelligence

### 🤖 **Technology-Enabled Due Care and Due Diligence**

#### **📊 Automated Monitoring and Reporting**

**🚀 Advanced Monitoring Systems:**
```
🤖 AI-POWERED DUE DILIGENCE
├── 🧠 Machine learning threat detection
├── 📊 Automated compliance monitoring
├── 📈 Predictive risk analytics
└── 🔍 Anomaly detection and alerting

⚡ AUTOMATED DUE CARE RESPONSES
├── 🛡️ Automated incident containment
├── 🔧 Self-healing security controls
├── 📋 Automated documentation generation
└── 📊 Real-time reporting to management
```

#### **🔄 Integrated Risk Management Platforms**

**📊 Enterprise Risk Management Integration:**
```
🎯 UNIFIED GOVERNANCE
├── 📊 Single pane of glass for risk visibility
├── 🔄 Integrated workflow management
├── 📈 Consolidated reporting across domains
└── 🎯 Aligned risk and security metrics

⚡ COORDINATED RESPONSE
├── 🚨 Cross-functional incident response
├── 🔗 Automated escalation procedures
├── 📊 Unified communication platforms
└── 📋 Integrated documentation systems
```

### 🎓 **Organizational Capability Development**

#### **👥 Building Due Care and Due Diligence Culture**

**🏢 Cultural Transformation Strategies:**
```
🎯 AWARENESS AND EDUCATION
├── 📚 Executive education on legal responsibilities
├── 🎓 Manager training on oversight requirements
├── 👥 Employee awareness of their role
└── 🏆 Recognition programs for good practices

⚡ BEHAVIOR REINFORCEMENT
├── 📊 Performance metrics that include security
├── 💰 Incentive structures aligned with security
├── ⚖️ Accountability mechanisms at all levels
└── 🔄 Continuous feedback and improvement
```

#### **🎯 Competency-Based Training Programs**

**📚 Skill Development Framework:**
```
👑 EXECUTIVE COMPETENCIES
├── 🎯 Strategic risk management
├── ⚖️ Legal and regulatory awareness
├── 💰 Security investment decision-making
└── 👥 Security governance leadership

📊 MANAGEMENT COMPETENCIES
├── 👁️ Security monitoring and oversight
├── 📈 Performance measurement and analysis
├── 🔄 Process improvement and adaptation
└── 👥 Team accountability and development

🛠️ TECHNICAL COMPETENCIES
├── 🔧 Security control implementation
├── 🚨 Incident detection and response
├── 📊 Security tool operation and maintenance
└── 📋 Documentation and reporting
```

### 📊 **Metrics and Measurement Programs**

#### **🎯 Key Performance Indicators for Due Care and Due Diligence**

**📈 Due Diligence Metrics:**
```
👁️ MONITORING EFFECTIVENESS
├── 📊 Security event detection rate
├── ⏰ Time to threat identification
├── 📈 False positive/negative rates
└── 🎯 Coverage of security monitoring

🔄 PLANNING AND ADAPTATION
├── 📋 Policy update frequency and timeliness
├── 🎯 Risk assessment accuracy and completeness
├── 📊 Threat intelligence integration effectiveness
└── 🔄 Strategic alignment with business changes
```

**⚡ Due Care Metrics:**
```
🛠️ IMPLEMENTATION QUALITY
├── 📊 Control implementation completeness
├── 🎯 Security procedure compliance rate
├── ⏰ Incident response time and effectiveness
└── 🎓 Training completion and competency

📈 OUTCOME EFFECTIVENESS
├── 📉 Security incident frequency and impact
├── 🎯 Control effectiveness measurements
├── 📊 Compliance audit results
└── 💰 Return on security investment
```

### 🔮 **Future-Proofing Due Care and Due Diligence**

#### **🌟 Emerging Challenges and Adaptations**

**🤖 Artificial Intelligence and Machine Learning:**
- 🧠 **Automated decision-making** oversight and accountability
- 🎯 **AI bias detection** and mitigation programs
- 📊 **Explainable AI** for security decisions
- ⚖️ **AI ethics** integration with security governance

**☁️ Cloud and Hybrid Environments:**
- 🌐 **Shared responsibility** model implementation
- 📊 **Multi-cloud governance** and oversight
- 🔐 **Dynamic resource protection** strategies
- 📈 **Cloud-native security** monitoring

**🌍 Remote and Distributed Workforce:**
- 👥 **Distributed team** security accountability
- 🔐 **Zero-trust architecture** implementation
- 📱 **Mobile device** management and oversight
- 🏠 **Home office** security standards

### 💡 **Best Practices for Advanced Implementation**

#### **🎯 Success Factors for Large-Scale Programs**

1. **🏛️ Strong Governance Foundation**
   - Clear roles and responsibilities at all levels
   - Integrated decision-making processes
   - Consistent communication and reporting

2. **📊 Technology-Enabled Efficiency**
   - Automated monitoring and reporting systems
   - Integrated risk management platforms
   - Self-service capabilities where appropriate

3. **👥 Cultural Integration**
   - Security as everyone's responsibility
   - Accountability mechanisms at all levels
   - Continuous learning and improvement mindset

4. **🔄 Adaptive Capability**
   - Rapid response to changing conditions
   - Flexible processes that scale with growth
   - Future-ready architecture and systems

5. **📈 Continuous Measurement**
   - Comprehensive metrics and KPIs
   - Regular assessment and improvement
   - Evidence-based decision making

The key to advanced implementation is creating systems that enable due care and due diligence to become embedded in organizational DNA rather than separate compliance activities.",
                ]),
                'type' => 'text',
                'sort_order' => 7,
                'is_optional' => true,
                'target_audience' => 'advanced',
            ],

            // 8. Summary and Next Steps (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Summary and Next Steps

### 🎯 **What You've Mastered**

Congratulations! You now understand the fundamental legal and operational concepts of due care and due diligence, and how they form the foundation of defensible security programs.

### 📚 **Core Knowledge Gained**

#### **🧠 Conceptual Understanding**
- ✅ **Clear distinction** between due care (doing) and due diligence (planning/monitoring)
- ✅ **Legal framework** for reasonable and prudent behavior standards  
- ✅ **Control theory integration** showing how due care and due diligence work in system feedback loops
- ✅ **Modern requirements** that go beyond simple policy publication

#### **⚖️ Legal and Business Context**
- ✅ **Liability protection** through demonstrable due care and due diligence
- ✅ **Negligence defense** using the four-part legal test framework
- ✅ **Senior management accountability** and executive responsibility
- ✅ **Evidence requirements** for legal and regulatory compliance

#### **🛠️ Practical Applications**
- ✅ **Vendor assessment** due diligence processes
- ✅ **Personnel security** due care and due diligence activities
- ✅ **Operational security** monitoring and response procedures
- ✅ **Incident management** that demonstrates proper care and oversight

### 🎨 **Your Due Care/Due Diligence Toolkit**

You can now:
- 🔍 **Assess organizational practices** to identify due care and due diligence gaps
- 📋 **Design comprehensive programs** that provide legal protection
- 👁️ **Implement monitoring systems** that demonstrate active oversight  
- ⚡ **Execute proper responses** that show reasonable and prudent behavior
- 📊 **Measure effectiveness** and demonstrate continuous improvement

### 🚀 **Immediate Next Steps**

#### **📋 For Your Current Organization**
1. **🔍 Conduct Due Care/Due Diligence Assessment**
   - Review current policies and their enforcement
   - Assess monitoring and oversight capabilities
   - Identify gaps in documentation and evidence
   - Evaluate response procedures and accountability

2. **📊 Establish Measurement Framework**
   - Define metrics for due care activities
   - Create monitoring systems for due diligence
   - Implement reporting to demonstrate oversight
   - Track improvement over time

3. **👥 Build Organizational Capability**
   - Train management on legal responsibilities
   - Educate staff on their due care obligations
   - Create accountability mechanisms
   - Establish continuous improvement processes

#### **📈 For Your Career Development**
1. **🎓 Deepen Legal Knowledge**
   - Study relevant laws and regulations for your industry
   - Understand negligence law and liability concepts
   - Learn about executive accountability requirements
   - Research case studies of due care/due diligence failures

2. **🛠️ Gain Practical Experience**
   - Volunteer for compliance and audit activities
   - Participate in incident response exercises
   - Support policy development and review processes
   - Lead monitoring and oversight improvements

3. **📊 Develop Evidence and Documentation Skills**
   - Learn to create audit-ready documentation
   - Practice explaining due care/due diligence to non-technical audiences
   - Develop skills in metrics and measurement
   - Build expertise in legal and regulatory reporting

### 🎯 **Long-Term Career Application**

```
📚 FOUNDATION (You are here!)
├── ✅ Understand legal concepts and definitions
├── ✅ Know the distinction between due care and due diligence
└── ✅ Grasp basic implementation principles
         ↓
🛠️ PRACTITIONER (Next 6-12 months)
├── 🎯 Lead due care/due diligence assessments
├── 📊 Design monitoring and oversight programs
└── 👥 Train others on legal responsibilities
         ↓
🏆 EXPERT (1-3 years)
├── 🏗️ Architect enterprise-scale programs
├── ⚖️ Advise leadership on legal strategy
└── 📈 Optimize organizational effectiveness
         ↓
🌟 THOUGHT LEADER (3+ years)
├── 🌍 Influence industry best practices
├── 📝 Publish on due care/due diligence topics
└── 🚀 Drive organizational and industry innovation
```

### 💡 **Remember These Key Principles**

1. **📋 Documentation is Your Defense** - \"If it's not documented, it didn't happen\"
2. **⚡ Actions Must Match Words** - Policies without implementation provide no protection
3. **👁️ Monitoring Proves Diligence** - Active oversight demonstrates reasonable behavior
4. **🔄 Improvement Shows Commitment** - Continuous enhancement proves ongoing care
5. **👑 Leadership Sets the Tone** - Executive engagement is essential for legal protection

### 🌟 **Due Care and Due Diligence in Context**

These concepts are foundational to all security activities:
- 🛡️ **Risk Management** - Due diligence identifies risks; due care mitigates them
- 📋 **Compliance** - Due diligence plans compliance; due care implements it
- 🚨 **Incident Response** - Due diligence prepares; due care executes
- 👥 **Security Awareness** - Due diligence designs training; due care delivers it
- 🔧 **Technology Implementation** - Due diligence selects tools; due care operates them

### 🎉 **Congratulations!**

You now possess fundamental knowledge that will serve as the foundation for all your security management activities. Due care and due diligence aren't just legal concepts - they're the operational framework that makes security programs effective and defensible.

**Remember**: In security, it's not enough to do the right thing - you must be able to prove you did the right thing. Due care and due diligence provide that proof.

---

### 📖 **Additional Resources**

- ⚖️ **Legal References**: Negligence law and corporate liability
- 🏛️ **Regulatory Guidance**: Industry-specific due care requirements  
- 📚 **Professional Standards**: ISC2, ISACA, and other professional bodies
- 🎓 **Case Studies**: Legal cases involving due care and due diligence
- 📊 **Best Practices**: Industry frameworks for implementation

**Keep learning, keep documenting, and keep improving!** 🚀",
                ]),
                'type' => 'text',
                'sort_order' => 8,
                'is_optional' => false,
            ],
        ];

        // Insert study note blocks
        foreach ($studyNoteBlocks as $block) {
            DB::table('study_note_blocks')->upsert(
                $block,
                ['study_note_id', 'sort_order'],
                ['content', 'type', 'is_optional', 'target_audience']
            );
        }

        $this->command->info('✅ Successfully seeded study notes for D1L3T5: Due Care and Due Diligence');
    }

    /**
     * Helper method to get topic ID by code
     */
    private function getTopicIdByCode(string $code): ?int
    {
        return DB::table('topics')->where('code', $code)->value('id');
    }

    /**
     * Helper method to create or get study note
     */
    private function createStudyNote(int $topicId, string $title, string $description): string
    {
        return DB::table('study_notes')->upsert([
            'topic_id' => $topicId,
            'title' => $title,
            'description' => $description,
            'status' => 'published',
            'created_at' => now(),
            'updated_at' => now(),
        ], ['topic_id'], ['title', 'description', 'updated_at'])[0];
    }
}
