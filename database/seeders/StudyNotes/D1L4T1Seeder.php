<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L4T1Seeder extends Seeder
{
    /**
     * Domain 1, Lesson 4, Topic 1: Cybercrimes and Data Breaches
     *
     * ENHANCED VERSION - 10/10 Quality Study Notes with Visual Learning
     * Comprehensive coverage of cybercrimes, data breach legal frameworks,
     * jurisdictional challenges, and organizational responsibilities
     * Progressive disclosure for beginner, intermediate, and advanced learners
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 4, Topic 1: Cybercrimes and Data Breaches...');

        // Find the topic by its natural identifier (topic code)
        $topicId = $this->getTopicIdByCode('Legal Regulatory Investigations');
        if (! $topicId) {
            $this->command->error('❌ Topic Legal Regulatory Investigations not found. Please run CISSPSeeder first.');

            return;
        }

        // Create or get the study note for this topic
        $studyNoteId = $this->createStudyNote($topicId, 'Cybercrimes and Data Breaches', 'Master the legal landscape of cybercrimes and data breaches, including jurisdictional challenges, criminal vs civil liability, and organizational responsibilities for protecting personal data.');

        // Study Note Blocks - Enhanced 10/10 content with visual learning, legal frameworks, and progressive disclosure
        $studyNoteBlocks = [
            // 1. Introduction with Learning Objectives (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "# Cybercrimes and Data Breaches: The Legal Landscape

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Learning Goals:**
- **Define** cybercrime and data breaches in legal contexts
- **Distinguish** between criminal and civil liability for data breaches
- **Analyze** jurisdictional challenges in cybercrime prosecution
- **Evaluate** organizational responsibilities for data protection
- **Apply** legal frameworks to real-world breach scenarios
- **Create** comprehensive breach response strategies that address legal requirements

---

## Why Cybercrimes and Data Breaches Matter Legally

⚖️ **The Legal Reality**: Data breaches aren't just technical incidents—they're legal events with serious consequences

### 🚨 **The Scale of the Problem**

**Global Impact Statistics:**
- 📊 **Cost**: Average data breach costs $4.88 million globally (2024)
- 📈 **Growth**: Cybercrime damages expected to reach $10.5 trillion annually by 2025
- ⏱️ **Time**: Average time to identify and contain a breach: 277 days
- 🌍 **Reach**: 95% of successful cyber attacks are due to human error

### 💰 **Real Financial and Legal Consequences**

**GDPR Fines (Examples)**:**
- 🏦 **Amazon**: €746 million (2021) - Privacy violations
- 💬 **WhatsApp**: €225 million (2021) - Transparency violations  
- ✈️ **British Airways**: €22 million (2020) - Data breach
- 🛒 **H&M**: €35 million (2020) - Employee surveillance

### 🎨 **Visual: The Cybercrime Legal Ecosystem**

```
                    🌍 GLOBAL CYBERCRIME LANDSCAPE
                              ↓
        ┌─────────────────────────────────────────────────┐
        │             LEGAL FRAMEWORKS                    │
        │  ⚖️ Criminal Law  │  📋 Civil Law  │  🌐 International │
        └─────────────────────────────────────────────────┘
                              ↓
        ┌─────────────────────────────────────────────────┐
        │               STAKEHOLDERS                      │
        │  👮 Law Enforcement │ 🏢 Organizations │ 👥 Victims │
        └─────────────────────────────────────────────────┘
                              ↓
        ┌─────────────────────────────────────────────────┐
        │                OUTCOMES                         │
        │  💰 Fines  │  ⛓️ Imprisonment  │  📉 Reputation │
        └─────────────────────────────────────────────────┘
```

---

## What Makes Cybercrime Different

### 🔍 **Traditional Crime vs. Cybercrime**

| Aspect | Traditional Crime | Cybercrime |
|--------|------------------|------------|
| **Location** | Physical, local | Virtual, global |
| **Evidence** | Physical traces | Digital forensics |
| **Jurisdiction** | Clear boundaries | Complex, overlapping |
| **Scale** | Limited scope | Massive, automated |
| **Investigation** | Local police | International cooperation |

### 🎭 **The Ashley Madison Case Study (2015)**

**What Happened:**
- 🔒 **Breach**: 30+ million user records compromised
- 💔 **Content**: Extramarital affair website data
- 📢 **Exposure**: Personal details published online
- 😢 **Impact**: Divorces, job losses, suicides

**Legal Lessons:**
1. **Privacy Expectations**: Users relied on promised confidentiality
2. **Real Harm**: Breach caused tangible personal and financial damage
3. **Criminal vs Civil**: Both criminal investigation and civil lawsuits
4. **Jurisdictional Complexity**: Users and servers across multiple countries

### 💡 **Key Insight: The Human Cost**

> \"Cybercrime isn't just about technology—it's about real people suffering real harm. Every breach represents violated trust, financial loss, and sometimes even loss of life.\"

---

## Modern Cybercrime Evolution

### 🏴‍☠️ **Ransomware: The New Kidnapping**

**Traditional Kidnapping** → **Modern Ransomware**
- 👥 **Target**: Loved ones → 💻 **Target**: Critical data
- 🏠 **Location**: Physical → ☁️ **Location**: Digital
- 💰 **Demand**: Cash ransom → 🪙 **Demand**: Cryptocurrency
- 📞 **Communication**: Phone calls → 💬 **Communication**: Dark web

#### **Double Extortion Evolution**

**Phase 1**: Encrypt data, demand ransom for decryption key
**Phase 2**: Steal data FIRST, then encrypt + threaten publication

```
    📊 ORIGINAL DATA
         ↓
    💾 EXFILTRATION (Phase 1)
         ↓
    🔒 ENCRYPTION (Phase 2)
         ↓
    💰 RANSOM DEMAND
    \"Pay or we publish your data\"
```

### 🏢 **Cybercrime as Business**

**Professional Criminal Organizations:**
- 📋 **Business Plans**: ROI calculations, market analysis
- 🎧 **Customer Service**: Help desks for ransom payments
- 💼 **Specialization**: Different roles (access brokers, encryptors, negotiators)
- 📊 **Quality Control**: Reputation management in criminal markets

---

## Real-World Impact Examples

### 🏥 **Healthcare Sector Impact**

**Case: Hollywood Presbyterian Medical Center (2016)**
- 🦠 **Attack**: Ransomware encrypted critical systems
- ⏰ **Duration**: 10 days of system downtime
- 🚑 **Impact**: Emergency room diversions, paper records
- 💰 **Cost**: $17,000 ransom + millions in recovery costs

### 🏫 **Education Sector Impact**

**Case: Baltimore County Public Schools (2020)**
- 📚 **Target**: School district with 115,000 students
- 📅 **Timing**: During COVID-19 remote learning
- 🎓 **Impact**: Disrupted online classes for thousands
- 🔄 **Response**: Rebuilt entire IT infrastructure

### 💳 **Financial Sector Impact**

**Case: Capital One (2019)**
- 👤 **Records**: 100 million customers affected
- 🛡️ **Cause**: Misconfigured web application firewall
- ⚖️ **Legal**: $190 million in fines and settlements
- 📈 **Consequence**: Regulatory scrutiny, compliance changes",
                ]),
                'type' => 'text',
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 2. Legal Definitions and Framework (Beginner/Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Legal Definitions and Frameworks

### ⚖️ **What is Cybercrime? Legal Perspectives**

#### **ISC2 Definition**:
> "An act that involves the use of information, information systems, or information technologies in ways that violate the laws that pertain to the system and the information in question."

#### **Key Legal Elements**:
1. **Intent**: Deliberate violation (not accidental)
2. **Method**: Uses information technology
3. **Violation**: Breaks applicable laws
4. **Harm**: Causes damage or unauthorized access

### 📋 **Types of Cybercrime**

#### **Category 1: Crimes Against Computers**
- **Computer Intrusion**: Unauthorized access to systems
- **Malware Distribution**: Viruses, trojans, ransomware
- **DDoS Attacks**: Disrupting services through overload
- **System Damage**: Deleting, modifying, or corrupting data

#### **Category 2: Crimes Using Computers**
- **Financial Fraud**: Credit card theft, online banking fraud
- **Identity Theft**: Stealing personal information for impersonation
- **Intellectual Property Theft**: Software piracy, trade secret theft
- **Cyberstalking**: Online harassment and threats

#### **Category 3: Crimes Where Computers are Evidence**
- **Drug Trafficking**: Communications about illegal transactions
- **Child Exploitation**: Storage of illegal content
- **Terrorism**: Planning and coordination communications
- **Money Laundering**: Digital financial records

### 🎨 **Visual: Cybercrime Classification Matrix**

```
                    COMPUTER ROLE IN CRIME
                           ↓
              TARGET  │  TOOL  │  EVIDENCE
              ────────┼───────┼──────────
    DIRECT    Hacking │ Fraud │ Forensics
    CRIME     DDoS    │ Theft │ Records
              ────────┼───────┼──────────
    INDIRECT  None    │ Comms │ Storage
    CRIME            │ Plan  │ Logs
```

### 📊 **Data Breach Legal Definition**

#### **What Constitutes a Data Breach?**

**Legal Elements:**
1. **Unauthorized Access**: Someone gained access without permission
2. **Personal Data**: Information that identifies individuals
3. **Acquisition**: Data was viewed, copied, or stolen
4. **Reasonable Belief**: Organization believes exposure occurred

#### **Breach vs. Incident**

| Aspect | Security Incident | Data Breach |
|--------|------------------|-------------|
| **Scope** | Any security event | Involves personal data |
| **Legal Requirement** | Internal response | Legal notification required |
| **Reporting** | Optional public disclosure | Mandatory reporting timelines |
| **Liability** | Limited legal exposure | Significant legal consequences |

### 🌍 **International Legal Frameworks**

#### **United States**
- **Federal**: CFAA (Computer Fraud and Abuse Act)
- **State**: Data breach notification laws (all 50 states)
- **Sector**: HIPAA, GLBA, SOX for specific industries

#### **European Union**
- **GDPR**: General Data Protection Regulation
- **NIS2**: Network and Information Security Directive
- **Cybercrime Directive**: Criminal law harmonization

#### **Other Key Jurisdictions**
- **Canada**: PIPEDA (Personal Information Protection)
- **Australia**: Privacy Act, Data Breach Notification
- **Japan**: Personal Information Protection Act
- **China**: Cybersecurity Law, Data Security Law

### 🔍 **Legal Standards for Organizational Responsibility**

#### **Duty of Care Standards**
1. **Reasonable Security**: Industry-standard protection measures
2. **Risk Assessment**: Regular evaluation of threats
3. **Employee Training**: Security awareness programs
4. **Incident Response**: Prepared breach response procedures
5. **Vendor Management**: Third-party security oversight

#### **Negligence vs. Reasonable Care**

**Negligence Indicators:**
- ❌ Ignoring known vulnerabilities
- ❌ No security policies or training
- ❌ Failure to update systems
- ❌ No incident response plan
- ❌ Inadequate access controls

**Reasonable Care Indicators:**
- ✅ Regular security assessments
- ✅ Employee security training
- ✅ Timely security updates
- ✅ Documented security procedures
- ✅ Appropriate access controls

### 📋 **Legal Liability Framework**

#### **Criminal Liability**
- **Who**: Individuals who committed crimes
- **Standard**: Beyond reasonable doubt
- **Consequences**: Fines, imprisonment
- **Examples**: Hacking, fraud, extortion

#### **Civil Liability**
- **Who**: Organizations and individuals
- **Standard**: Preponderance of evidence
- **Consequences**: Financial damages
- **Examples**: Negligent data protection

#### **Regulatory Liability**
- **Who**: Organizations in regulated industries
- **Standard**: Compliance requirements
- **Consequences**: Fines, sanctions, license revocation
- **Examples**: GDPR violations, HIPAA breaches

### 💼 **Practical Legal Considerations**

#### **For Organizations**:
1. **Know Your Obligations**: Understand applicable laws
2. **Document Everything**: Create audit trails
3. **Legal Counsel**: Maintain relationships with cyber law experts
4. **Insurance**: Consider cyber liability coverage
5. **Contracts**: Include data protection clauses

#### **For Security Professionals**:
1. **Legal Awareness**: Stay current on cyber law developments
2. **Compliance Integration**: Build legal requirements into security programs
3. **Evidence Preservation**: Understand digital forensics requirements
4. **Communication**: Work closely with legal teams
5. **Training**: Educate staff on legal implications',
                ]),
                'type' => 'text',
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 3. Jurisdictional Challenges and International Law (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Jurisdictional Challenges and International Law

### 🌍 **The Jurisdiction Problem**

#### **Why Jurisdiction Matters**
> \"A cybercrime that involves a server in Russia, data from the United States being exfiltrated to New Zealand might violate laws in one, two, or three countries.\"

### 🎨 **Visual: Multi-Jurisdictional Cybercrime Scenario**

```
    🇺🇸 VICTIM DATA               🇷🇺 ATTACK ORIGIN
    (United States)               (Russia)
           ↓                           ↓
    📊 Personal Data ──→ 🦹 Cybercriminal ──→ 💾 Data Storage
           │                           │              ↓
           │                           │         🇳🇿 NEW ZEALAND
           │                           │         (Final destination)
           ↓                           ↓
    Which laws apply? Which country prosecutes?
    US privacy law? Russian computer law? NZ receiving stolen property?
```

### ⚖️ **Legal Jurisdiction Principles**

#### **Territorial Jurisdiction**
- **Principle**: Laws apply within national borders
- **Challenge**: Internet crosses all borders
- **Example**: Crime committed in Country A affects victims in Country B

#### **Nationality Jurisdiction**
- **Principle**: Laws apply to citizens regardless of location
- **Challenge**: Multinational criminal organizations
- **Example**: US citizen commits cybercrime while in another country

#### **Effects Jurisdiction**
- **Principle**: Laws apply when effects are felt domestically
- **Challenge**: Determining where \"effects\" occur in cyberspace
- **Example**: DDoS attack from abroad affects domestic infrastructure

### 🌐 **International Cooperation Frameworks**

#### **Council of Europe Convention on Cybercrime (Budapest Convention)**

**Key Features:**
- 📋 **Harmonized Laws**: Common definitions of cybercrimes
- 🤝 **Mutual Assistance**: Cross-border investigation cooperation
- 🚀 **Rapid Response**: Fast procedures for evidence preservation
- 📡 **24/7 Network**: Continuous contact points for urgent requests

**Signatory Countries:** 68+ countries including US, EU, Japan, Australia

#### **United Nations Initiatives**

**UN Office on Drugs and Crime (UNODC):**
- 📚 **Capacity Building**: Training for developing countries
- 📊 **Research**: Global cybercrime statistics and trends
- 🤝 **Coordination**: International cooperation facilitation

### 🏢 **Challenges for Organizations**

#### **Multi-Jurisdictional Compliance**

**Scenario**: Global company with:
- 🏢 **Headquarters**: United States
- 💾 **Data Centers**: Ireland, Singapore
- 👥 **Employees**: 50+ countries
- 🛒 **Customers**: Worldwide

**Legal Challenges:**
1. **Which privacy laws apply?** (GDPR, CCPA, PIPEDA, etc.)
2. **Where to report breaches?** (Multiple notification requirements)
3. **Which courts have jurisdiction?** (Conflicting legal systems)
4. **How to preserve evidence?** (Different legal procedures)

#### **Practical Solutions**

**1. Legal Mapping Exercise**
```
Data Flow Analysis:
Personal Data → Processing Location → Legal Requirements
EU Citizens → Irish Data Center → GDPR compliance
US Residents → US Data Center → State breach laws
Global → Singapore Center → PDPA compliance
```

**2. Compliance Framework**
- 🌍 **Global Standard**: Apply highest protection level everywhere
- 📋 **Local Adaptation**: Meet specific regional requirements
- 🔄 **Regular Review**: Monitor changing legal landscape
- 🤝 **Legal Partnerships**: Local counsel in each jurisdiction

### 🕵️ **Investigation and Evidence Challenges**

#### **Digital Evidence Across Borders**

**Traditional Evidence:** Physical, stays in one location
**Digital Evidence:** Copied, transmitted, stored globally

**Key Challenges:**
1. **Preservation**: Evidence may be deleted before legal process
2. **Authentication**: Proving digital evidence hasn't been tampered
3. **Chain of Custody**: Maintaining evidence integrity across jurisdictions
4. **Legal Admissibility**: Different evidence rules in different countries

#### **Mutual Legal Assistance Treaties (MLATs)**

**Purpose**: Formal government-to-government cooperation
**Process**: 
1. 📋 **Request**: Formal diplomatic request for assistance
2. ⏱️ **Timeline**: Often takes months or years
3. 🔍 **Scope**: Limited to serious crimes
4. 📊 **Evidence**: Sharing of evidence for prosecution

**Limitations:**
- ⏰ **Speed**: Too slow for cybercrime investigation
- 🎯 **Scope**: Limited to certain types of crimes
- 🏛️ **Politics**: Affected by diplomatic relations
- 💰 **Cost**: Expensive and resource-intensive

### 🚨 **Emerging Legal Challenges**

#### **Cloud Computing Jurisdictional Issues**

**Scenario**: Company uses cloud services
- 📊 **Data**: Stored across multiple countries
- 🔄 **Processing**: Occurs in different jurisdictions
- 🛡️ **Backup**: Replicated globally
- 👥 **Access**: Administrators in various countries

**Legal Questions:**
1. Where is the data \"located\" legally?
2. Which country's laws govern data processing?
3. How to comply with data localization requirements?
4. Which courts can compel access to cloud data?

#### **Cryptocurrency and Anonymous Technologies**

**Challenges:**
- 🪙 **Cryptocurrency**: Harder to trace financial transactions
- 🌐 **Tor Networks**: Anonymous communication channels
- 🔒 **Encryption**: Difficulty accessing encrypted evidence
- 💾 **Blockchain**: Immutable but pseudonymous records

### 📋 **Best Practices for Organizations**

#### **Jurisdictional Risk Management**

**1. Legal Landscape Mapping**
- 📍 **Identify**: All jurisdictions where you operate
- 📚 **Catalog**: Applicable laws and regulations
- 🔄 **Monitor**: Changes in legal requirements
- 📊 **Assess**: Compliance gaps and risks

**2. Incident Response Planning**
- 🌍 **Multi-Jurisdictional**: Plan for cross-border incidents
- ⚖️ **Legal Notification**: Know requirements in each jurisdiction
- 🤝 **Local Counsel**: Relationships with lawyers globally
- 📞 **Government Relations**: Contacts with law enforcement

**3. Data Governance Strategy**
- 📊 **Data Mapping**: Know where data flows and resides
- 🔒 **Protection Standards**: Apply appropriate safeguards
- 📋 **Retention Policies**: Comply with varying requirements
- 🛂 **Transfer Mechanisms**: Use legal transfer tools (SCCs, BCRs)

#### **Technology Solutions**

**1. Geolocation Controls**
- 🌍 **Data Residency**: Keep data in specific countries
- 🚫 **Access Restrictions**: Block access from certain locations
- 📍 **Audit Trails**: Track data location and access

**2. Privacy by Design**
- 🔒 **Encryption**: Protect data regardless of location
- 🎭 **Anonymization**: Reduce privacy risks
- 🔧 **Technical Controls**: Automated compliance measures

### 💡 **Key Takeaway**

> \"In cyberspace, geography still matters for law. Organizations must navigate complex jurisdictional landscapes while criminals exploit legal gaps and borders. Success requires both legal expertise and technical solutions.\"",
                ]),
                'type' => 'text',
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 4. Criminal vs Civil Liability (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Criminal vs Civil Liability in Cybercrime

### ⚖️ **Understanding the Two Legal Systems**

### 🎨 **Visual: Legal System Comparison**

```
           CYBERCRIME INCIDENT
                   ↓
         ┌─────────────────────────┐
         │     LEGAL RESPONSE      │
         └─────────────────────────┘
                   ↓
    ┌──────────────────┬──────────────────┐
    │   CRIMINAL LAW   │    CIVIL LAW     │
    │                  │                  │
    │ 👮 Government    │ 👥 Private       │
    │    Prosecutes    │    Parties Sue   │
    │                  │                  │
    │ ⛓️ Imprisonment   │ 💰 Money         │
    │   + Fines        │   Damages        │
    │                  │                  │
    │ 🎯 Beyond        │ 📊 Preponderance │
    │   Reasonable     │   of Evidence    │
    │   Doubt          │                  │
    └──────────────────┴──────────────────┘
```

### 🚔 **Criminal Liability**

#### **Key Characteristics**
- **Prosecutor**: Government (state/federal)
- **Standard**: Beyond reasonable doubt (>95% certainty)
- **Purpose**: Punishment and deterrence
- **Consequences**: Imprisonment, fines, probation

#### **Criminal Cybercrime Examples**

**Computer Fraud and Abuse Act (CFAA) Violations:**
- 🔓 **Unauthorized Access**: Accessing computers without permission
- 💻 **Computer Damage**: Intentionally damaging computer systems
- 🕵️ **Information Theft**: Stealing data for personal gain
- 🚫 **Denial of Service**: Disrupting computer services

**Real Example: Kevin Mitnick Case**
- 👤 **Person**: Famous hacker Kevin Mitnick
- ⚖️ **Charges**: Computer fraud, wire fraud
- ⛓️ **Sentence**: 5 years in prison
- 📚 **Impact**: Became symbol of cybercrime prosecution

#### **Elements Required for Criminal Conviction**

**1. Actus Reus (Criminal Act)**
- Physical action that violates the law
- In cybercrime: keystrokes, code execution, data transmission

**2. Mens Rea (Criminal Intent)**
- Mental state showing intent to commit crime
- Levels: Negligence → Recklessness → Knowledge → Intent

**3. Causation**
- Direct link between action and harm
- Can be challenging in complex cyber attacks

**4. Harm**
- Actual damage or unauthorized access
- May include financial loss, privacy violation, system disruption

### 💼 **Civil Liability**

#### **Key Characteristics**
- **Plaintiff**: Private parties (individuals, companies)
- **Standard**: Preponderance of evidence (>50% likely)
- **Purpose**: Compensation for damages
- **Consequences**: Financial damages, injunctions

#### **Types of Civil Claims**

**1. Negligence**
- **Duty**: Organization had duty to protect data
- **Breach**: Failed to meet reasonable care standard
- **Causation**: Breach caused the harm
- **Damages**: Actual harm occurred

**2. Breach of Contract**
- **Privacy Policies**: Failure to protect as promised
- **Service Agreements**: Not meeting security commitments
- **Vendor Contracts**: Third-party security failures

**3. Statutory Violations**
- **Privacy Laws**: GDPR, CCPA violations
- **Industry Regulations**: HIPAA, SOX, PCI DSS
- **Consumer Protection**: Unfair trade practices

#### **Civil Damages Types**

**Compensatory Damages:**
- 💰 **Actual Losses**: Out-of-pocket expenses
- 📈 **Lost Profits**: Business revenue lost
- 🛡️ **Credit Monitoring**: Identity protection costs
- ⏰ **Time Costs**: Victim time spent on resolution

**Punitive Damages:**
- 🎯 **Purpose**: Punish egregious conduct
- 📊 **Standard**: Willful or reckless behavior
- 💸 **Amount**: Can be multiple times compensatory damages

### 📊 **Real-World Examples: Criminal vs Civil**

#### **Target Data Breach (2013)**

**Criminal Aspects:**
- 🕵️ **Investigation**: FBI investigation of foreign hackers
- ⚖️ **Charges**: Indictments against Russian and Ukrainian nationals
- 🌍 **Challenge**: Suspects outside US jurisdiction
- ❌ **Result**: No criminal convictions (suspects fled)

**Civil Aspects:**
- 👥 **Plaintiffs**: 41 million affected customers
- 💰 **Settlement**: $18.5 million class action settlement
- 🏦 **Bank Claims**: $39 million to financial institutions
- 📈 **Total Cost**: Over $200 million in breach-related expenses

#### **Equifax Data Breach (2017)**

**Criminal Aspects:**
- 🕵️ **Investigation**: Department of Justice investigation
- ⚖️ **Charges**: Four Chinese military members indicted
- 🌏 **Challenge**: Suspects in China, no extradition
- 📋 **Outcome**: Symbolic charges, no prison time

**Civil Aspects:**
- 👥 **Affected**: 147 million consumers
- 💰 **Settlement**: $700 million settlement fund
- 🏛️ **Regulatory**: $100 million CFPB fine
- 📊 **Total Cost**: Over $1.4 billion in total costs

### 🏢 **Organizational Liability Scenarios**

#### **Scenario 1: Employee Negligence**

**Situation**: Employee falls for phishing, causes data breach

**Criminal Liability:**
- ❌ **Organization**: Unlikely (no criminal intent)
- ❓ **Employee**: Possible (depending on circumstances)

**Civil Liability:**
- ✅ **Organization**: Likely (duty to train employees)
- 📋 **Claims**: Negligent hiring, training, supervision

#### **Scenario 2: Intentional Insider Threat**

**Situation**: Employee steals customer data for personal gain

**Criminal Liability:**
- ✅ **Employee**: Very likely (clear criminal intent)
- ❓ **Organization**: Possible (if willfully ignored signs)

**Civil Liability:**
- ✅ **Organization**: Likely (failure to prevent/detect)
- 📋 **Claims**: Negligent supervision, inadequate controls

#### **Scenario 3: Third-Party Vendor Breach**

**Situation**: Vendor with access to customer data gets breached

**Criminal Liability:**
- ❌ **Organization**: Unlikely (no direct criminal act)
- ✅ **Attacker**: Yes (if identified and prosecuted)

**Civil Liability:**
- ✅ **Organization**: Possible (negligent vendor oversight)
- 📋 **Claims**: Failure to ensure vendor security

### 🛡️ **Legal Risk Mitigation Strategies**

#### **Reducing Criminal Liability Risk**
1. **Clear Policies**: Document authorized vs unauthorized activities
2. **Access Controls**: Prevent unauthorized system access
3. **Monitoring**: Detect and investigate suspicious activities
4. **Cooperation**: Work with law enforcement when appropriate
5. **Legal Counsel**: Consult attorneys on potential criminal issues

#### **Reducing Civil Liability Risk**
1. **Reasonable Security**: Implement industry-standard protections
2. **Regular Assessments**: Demonstrate ongoing security efforts
3. **Documentation**: Maintain records of security measures
4. **Incident Response**: Rapid breach response and notification
5. **Insurance**: Cyber liability coverage for financial protection

### 📋 **Best Practices for Organizations**

#### **Legal Compliance Framework**
1. **Know the Laws**: Understand applicable criminal and civil laws
2. **Risk Assessment**: Evaluate potential legal exposure
3. **Policy Development**: Create clear security policies
4. **Training Programs**: Educate employees on legal requirements
5. **Legal Relationships**: Maintain relationships with specialized counsel

#### **Incident Response Legal Considerations**
1. **Evidence Preservation**: Maintain digital forensics capabilities
2. **Legal Notification**: Understand notification requirements
3. **Law Enforcement**: Know when and how to involve authorities
4. **Communication**: Control public statements during incidents
5. **Legal Privilege**: Protect attorney-client communications

### 💡 **Key Takeaway**

> "Organizations face both criminal and civil legal risks from cybercrime. While criminal prosecution focuses on punishment of perpetrators, civil liability focuses on compensation for victims. Effective cybersecurity programs must address both types of legal risk through comprehensive protection measures and rapid incident response."',
                ]),
                'type' => 'text',
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 5. Data Breach Notification Requirements (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Data Breach Notification Requirements

### 📢 **The Legal Duty to Notify**

### 🎨 **Visual: Breach Notification Ecosystem**

```
                    🚨 DATA BREACH OCCURS
                              ↓
                ┌─────────────────────────────┐
                │     NOTIFICATION DUTIES     │
                └─────────────────────────────┘
                              ↓
    ┌─────────────┬─────────────────┬─────────────┐
    │ INDIVIDUALS │   REGULATORS    │   OTHERS    │
    │             │                 │             │
    │ 📧 Direct   │ 🏛️ Government   │ 👮 Law      │
    │   Notice    │   Agencies      │   Enforcement│
    │             │                 │             │
    │ 📰 Public   │ 📊 Attorneys   │ 💳 Credit   │
    │   Notice    │   General       │   Bureaus   │
    │             │                 │             │
    │ ⏰ 72 Hours │ 🔔 Without     │ 📞 Business │
    │   (GDPR)    │   Undue Delay  │   Partners  │
    └─────────────┴─────────────────┴─────────────┘
```

### 🌍 **Global Notification Requirements Overview**

#### **European Union (GDPR)**
- ⏰ **Timeline**: 72 hours to supervisory authority
- 👥 **Individuals**: Without undue delay (if high risk)
- 📋 **Content**: Nature, categories, consequences, measures
- 💰 **Penalties**: Up to €20 million or 4% global revenue

#### **United States (State Laws)**
- 📍 **Coverage**: All 50 states have breach notification laws
- ⏰ **Timeline**: Varies (immediate to 90 days)
- 🎯 **Threshold**: Varies by state
- 📢 **Methods**: Direct notice, website, media

#### **Other Key Jurisdictions**
- 🇨🇦 **Canada**: PIPEDA - 72 hours, without unreasonable delay
- 🇦🇺 **Australia**: Privacy Act - As soon as practicable
- 🇯🇵 **Japan**: APPI - Without delay
- 🇨🇳 **China**: Cybersecurity Law - Immediate to authorities

### 📊 **Notification Requirements Matrix**

| Jurisdiction | Authority Timeline | Individual Timeline | Risk Threshold |
|--------------|------------------|-------------------|----------------|
| **EU (GDPR)** | 72 hours | Without undue delay | High risk |
| **California** | Without unreasonable delay | Without unreasonable delay | Likely harm |
| **New York** | Without unreasonable delay | Without unreasonable delay | Any breach |
| **Canada** | 72 hours | Without unreasonable delay | Real risk |
| **Australia** | As soon as practicable | As soon as practicable | Likely harm |

### 📋 **What Triggers Notification Requirements?**

#### **GDPR Risk Assessment**
**Must Notify Individuals if:**
- 🎯 **High Risk**: Likely to result in high risk to rights and freedoms
- 💳 **Financial Data**: Credit card numbers, bank accounts
- 🏥 **Health Data**: Medical records, health information
- 🆔 **Identity Data**: Social security numbers, ID documents
- 🔒 **Authentication**: Passwords, security credentials

#### **US State Law Variations**

**California (CCPA/SB-1386):**
- 🎯 **Trigger**: Unencrypted personal information
- 📊 **Threshold**: Reasonably believed to be acquired
- ⏰ **Timeline**: Without unreasonable delay

**Texas (Identity Theft Enforcement and Protection Act):**
- 🎯 **Trigger**: Sensitive personal information
- 📊 **Threshold**: Acquired by unauthorized person
- ⏰ **Timeline**: As quickly as possible

**New York (SHIELD Act):**
- 🎯 **Trigger**: Private information
- 📊 **Threshold**: Any unauthorized access
- ⏰ **Timeline**: Without unreasonable delay

### 📄 **Required Notification Content**

#### **GDPR Requirements**
**To Supervisory Authority:**
1. 📝 **Nature**: Description of personal data breach
2. 📊 **Categories**: Types and numbers of data subjects/records
3. 💼 **Contact**: Data Protection Officer contact details
4. 📈 **Consequences**: Likely consequences of breach
5. 🛡️ **Measures**: Measures taken/proposed to address breach

**To Individuals:**
1. 🎯 **Nature**: Description in clear, plain language
2. 💼 **Contact**: Data Protection Officer contact details
3. 📈 **Consequences**: Likely consequences of breach
4. 🛡️ **Measures**: Measures taken/proposed to address breach

#### **US Requirements (Typical)**
**To Individuals:**
1. 📅 **Date**: Date of breach discovery
2. 📊 **Types**: Types of personal information involved
3. 🛡️ **Actions**: Steps organization is taking
4. 📞 **Contact**: How to contact organization
5. 🔧 **Steps**: Steps individuals can take to protect themselves

### ⏰ **Timeline Challenges and Best Practices**

#### **The 72-Hour Challenge (GDPR)**

**Hour 0-24: Discovery and Assessment**
- 🔍 **Detection**: Incident identified
- 📊 **Assessment**: Initial scope evaluation
- 🚨 **Escalation**: Incident response team activation
- ⚖️ **Legal Review**: Preliminary legal assessment

**Hour 24-48: Investigation and Analysis**
- 🕵️ **Forensics**: Detailed investigation
- 📋 **Documentation**: Evidence collection
- 📊 **Impact Assessment**: Data subject impact analysis
- 🛡️ **Containment**: Breach containment measures

**Hour 48-72: Notification Preparation**
- 📝 **Report Drafting**: Notification content preparation
- ⚖️ **Legal Review**: Final legal assessment
- 📞 **Authority Contact**: Supervisory authority notification
- 📋 **Documentation**: Final incident documentation

#### **Common Timeline Mistakes**
1. ⏰ **Late Discovery**: Poor monitoring delays detection
2. 📊 **Scope Creep**: Investigation reveals larger breach
3. ⚖️ **Legal Delays**: Waiting for legal review
4. 🌍 **Multi-Jurisdiction**: Confusion about which laws apply
5. 📞 **Contact Issues**: Unable to reach authorities

### 🏢 **Industry-Specific Requirements**

#### **Healthcare (HIPAA)**
- ⏰ **Timeline**: 60 days to individuals, 60 days to HHS
- 📺 **Media**: If 500+ affected, notify media
- 📊 **Threshold**: Unsecured protected health information
- 📋 **Content**: Specific HIPAA-required elements

#### **Financial Services**
- 🏦 **GLBA**: Notify affected customers
- 💳 **PCI DSS**: Notify card brands within 72 hours
- 🏛️ **Regulators**: Various timelines by regulator
- 📊 **Threshold**: Varies by regulation

#### **Education (FERPA)**
- 👨‍🎓 **Students**: Notify affected students/parents
- 🏛️ **Department**: Notify Department of Education
- ⏰ **Timeline**: As soon as practicable
- 📋 **Content**: Educational record breach details

### 🛡️ **Breach Response Strategy**

#### **Pre-Breach Preparation**
1. 📋 **Response Plan**: Documented incident response procedures
2. ⚖️ **Legal Contacts**: Relationships with cyber law attorneys
3. 🌍 **Jurisdiction Mapping**: Know applicable laws
4. 📞 **Contact Lists**: Authority contact information
5. 📝 **Templates**: Pre-drafted notification templates

#### **Notification Decision Framework**
```
Breach Detected
      ↓
Is Personal Data Involved? → No → Internal incident only
      ↓ Yes
Risk Assessment
      ↓
High Risk to Individuals? → No → Authority notification only
      ↓ Yes                     (if required)
Individual Notification Required
      ↓
Prepare and Send Notifications
```

#### **Communication Strategy**
1. 🎯 **Audience Segmentation**: Different messages for different groups
2. 📞 **Channel Selection**: Email, mail, website, media
3. 🗣️ **Tone Management**: Apologetic but not admitting liability
4. 📊 **Information Control**: Accurate but not excessive detail
5. 🔄 **Follow-up**: Ongoing communication as investigation continues

### 📋 **Best Practices for Organizations**

#### **Notification Readiness**
1. 🗺️ **Legal Mapping**: Document all applicable notification requirements
2. 📝 **Template Library**: Pre-approved notification templates
3. 📞 **Contact Database**: Current contact information for all authorities
4. ⏰ **Timeline Tracking**: Systems to track notification deadlines
5. 🎯 **Risk Criteria**: Clear criteria for notification decisions

#### **Quality Assurance**
1. ✅ **Content Review**: Legal and technical accuracy
2. 🎯 **Audience Testing**: Clear, understandable language
3. 📊 **Compliance Check**: Meet all regulatory requirements
4. ⏰ **Timeline Verification**: Sent within required timeframes
5. 📋 **Documentation**: Maintain records of all notifications

### 💡 **Key Takeaway**

> \"Breach notification is not just a legal checkbox—it's a critical component of maintaining trust and regulatory compliance. Organizations must prepare for rapid, accurate, and legally compliant notifications across multiple jurisdictions while managing the business impact of public disclosure.\"",
                ]),
                'type' => 'text',
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'sort_order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 6. Knowledge Check: Cybercrime Legal Framework (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question' => 'A multinational company discovers that hackers in Country A accessed personal data of citizens from Country B, and the data was stored on servers in Country C. The company is headquartered in Country D. Under which jurisdiction(s) might this cybercrime fall?',
                    'options' => [
                        'Only Country A (where the hackers are located)',
                        'Only Country B (where the data subjects reside)',
                        'Only Country C (where the servers are located)',
                        'Potentially all four countries, depending on their respective laws and jurisdiction principles',
                    ],
                    'correct_options' => ['Potentially all four countries, depending on their respective laws and jurisdiction principles'],
                    'justifications' => [
                        'Wrong! Country A could claim nationality jurisdiction over its citizens who committed the attack.',
                        'Wrong! Country B could claim effects jurisdiction since the data subjects and victims are located there.',
                        'Wrong! Country C could claim territorial jurisdiction since the servers and actual intrusion occurred within its borders.',
                        'Correct! Cybercrime jurisdiction is complex and can involve multiple countries. Country A (nationality jurisdiction for attackers), Country B (effects jurisdiction for victims), Country C (territorial jurisdiction for server location), and Country D (headquarters jurisdiction) could all potentially claim jurisdiction depending on their laws, international agreements, and specific circumstances.',
                    ],
                    'difficulty_levels' => 'intermediate',
                    'bloom_level' => 'Analyze',
                ]),
                'type' => 'text',
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 7. Summary and Key Takeaways (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Summary: Mastering Cybercrimes and Data Breaches

### 🎯 **Core Legal Principles Mastered**

#### **1. Cybercrime Definition and Scope**
- Cybercrime involves using information technology to violate applicable laws
- Ranges from computer intrusion to financial fraud to using computers as evidence
- Real harm to real people, not just technical incidents

#### **2. Jurisdictional Complexity**
- Multiple countries can claim jurisdiction over a single cybercrime
- Territorial, nationality, and effects jurisdiction principles all apply
- International cooperation essential but challenging

#### **3. Criminal vs Civil Liability**
- Criminal: Government prosecution, beyond reasonable doubt, imprisonment/fines
- Civil: Private lawsuits, preponderance of evidence, financial damages
- Organizations face both types of risk simultaneously

#### **4. Legal Responsibilities**
- Organizations have duty of care to protect personal data
- Breach notification requirements vary by jurisdiction
- Reasonable security measures are legally expected

### 🚀 **Key Legal Frameworks**

#### **International**
- 🌍 **Budapest Convention**: Global cybercrime cooperation
- 🤝 **MLATs**: Mutual legal assistance treaties
- 🏛️ **UN Initiatives**: Capacity building and coordination

#### **Regional**
- 🇪🇺 **GDPR**: 72-hour notification, high penalties
- 🇺🇸 **State Laws**: 50 different breach notification requirements
- 🇨🇦 **PIPEDA**: Privacy breach reporting obligations

#### **Sector-Specific**
- 🏥 **HIPAA**: Healthcare breach notification
- 💳 **PCI DSS**: Payment card industry requirements
- 🏦 **Financial**: Banking and securities regulations

### 📊 **Critical Success Factors**

#### **Legal Preparedness**
- 🗺️ **Jurisdiction Mapping**: Know applicable laws everywhere you operate
- ⚖️ **Legal Relationships**: Strong partnerships with cyber law attorneys
- 📋 **Compliance Integration**: Build legal requirements into security programs

#### **Incident Response**
- ⏰ **Rapid Response**: Meet tight notification deadlines (72 hours for GDPR)
- 📞 **Multi-Channel Communication**: Authorities, individuals, media
- 📊 **Evidence Preservation**: Maintain digital forensics capabilities

#### **Risk Management**
- 🛡️ **Reasonable Security**: Implement industry-standard protections
- 📋 **Documentation**: Maintain records demonstrating due care
- 💰 **Insurance**: Cyber liability coverage for financial protection

### 🔧 **Your Legal Toolkit**

#### **Assessment Tools**
- Legal Risk Assessment Matrix
- Jurisdiction Mapping Template
- Breach Notification Requirements Checklist

#### **Response Tools**
- Incident Response Legal Procedures
- Notification Templates (by jurisdiction)
- Evidence Preservation Guidelines

#### **Prevention Tools**
- Legal Compliance Framework
- Risk Mitigation Strategies
- Employee Training Programs

### 📋 **Immediate Action Items**

#### **For Security Professionals**
1. **Map Legal Landscape**: Identify all applicable cybercrime and breach laws
2. **Build Legal Relationships**: Establish contacts with cyber law attorneys
3. **Review Incident Response**: Ensure legal requirements are integrated
4. **Train Your Team**: Educate staff on legal implications of security incidents

#### **For Organizations**
1. **Legal Risk Assessment**: Evaluate exposure to criminal and civil liability
2. **Compliance Program**: Implement comprehensive legal compliance framework
3. **Notification Procedures**: Prepare for rapid breach notification requirements
4. **Insurance Review**: Ensure adequate cyber liability coverage

### 💡 **Remember: Law and Technology Evolve Together**

#### **Staying Current**
- 📚 **Continuous Learning**: Legal landscape changes rapidly
- 🌍 **Global Awareness**: Monitor international legal developments
- 🤝 **Professional Networks**: Stay connected with legal and security communities
- 📊 **Regular Reviews**: Update policies and procedures annually

#### **The Human Element**
> "Behind every cybercrime statistic is a real person who suffered real harm. Our legal frameworks exist not just to punish criminals, but to protect victims and prevent future harm. As security professionals, we serve as guardians of both technical systems and human trust."

---

## 🎯 **Learning Objectives Achieved**

✅ **Define** cybercrime and data breaches in legal contexts  
✅ **Distinguish** between criminal and civil liability  
✅ **Analyze** jurisdictional challenges in cybercrime  
✅ **Evaluate** organizational responsibilities for data protection  
✅ **Apply** legal frameworks to real-world scenarios  
✅ **Create** comprehensive breach response strategies  

**You are now equipped to navigate the complex legal landscape of cybercrimes and data breaches!** ⚖️

### 🚀 **Next Steps**
- Study Topic 2: Licensing and Intellectual Property requirements
- Understand how IP law intersects with cybersecurity
- Learn about software licensing compliance challenges',
                ]),
                'type' => 'text',
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insert study note blocks
        foreach ($studyNoteBlocks as $block) {
            $this->createStudyNoteBlock($block);
        }

        $this->command->info('✅ Successfully created D1L4T1 study notes: Cybercrimes and Data Breaches with '.count($studyNoteBlocks).' content blocks');
    }

    /**
     * Get topic ID by its code (e.g., D1L4T1)
     */
    private function getTopicIdByCode(string $code): ?int
    {
        return DB::table('topics')->where('code', $code)->value('id');
    }

    /**
     * Create or update study note and return its ID
     */
    private function createStudyNote(int $topicId, string $title, string $description): string
    {
        $studyNoteData = [
            'topic_id' => $topicId,
            'title' => $title,
            'content' => json_encode([
                'description' => $description,
                'learning_objectives' => [
                    'Define cybercrime and data breaches in legal contexts',
                    'Distinguish between criminal and civil liability for data breaches',
                    'Analyze jurisdictional challenges in cybercrime prosecution',
                    'Evaluate organizational responsibilities for data protection',
                    'Apply legal frameworks to real-world breach scenarios',
                    'Create comprehensive breach response strategies that address legal requirements',
                ],
                'prerequisites' => [
                    'Understanding of basic cybersecurity concepts',
                    'Familiarity with organizational risk management',
                ],
                'difficulty_levels' => ['beginner', 'intermediate', 'advanced'],
            ]),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        // Check if study note already exists
        $existingStudyNote = DB::table('study_notes')
            ->where('topic_id', $topicId)
            ->first();

        if ($existingStudyNote) {
            // Update existing study note
            DB::table('study_notes')
                ->where('study_note_id', $existingStudyNote->study_note_id)
                ->update([
                    'title' => $studyNoteData['title'],
                    'content' => $studyNoteData['content'],
                    'updated_at' => now(),
                ]);

            $this->command->info('↻ Updated existing study note for D1L4T1');

            return $existingStudyNote->study_note_id;
        } else {
            // Create new study note
            $studyNoteId = DB::table('study_notes')->insertGetId($studyNoteData, 'study_note_id');
            $this->command->info('✓ Created new study note for D1L4T1');

            return $studyNoteId;
        }
    }

    /**
     * Create or update study note block
     */
    private function createStudyNoteBlock(array $blockData): void
    {
        // Check if block already exists (by study_note_id and sort_order)
        $existingBlock = DB::table('study_note_blocks')
            ->where('study_note_id', $blockData['study_note_id'])
            ->where('sort_order', $blockData['sort_order'])
            ->first();

        if ($existingBlock) {
            // Update existing block
            DB::table('study_note_blocks')
                ->where('id', $existingBlock->id)
                ->update([
                    'content' => $blockData['content'],
                    'type' => $blockData['type'],
                    'difficulty_levels' => $blockData['difficulty_levels'],
                    'updated_at' => now(),
                ]);
        } else {
            // Insert new block
            DB::table('study_note_blocks')->insert($blockData);
        }
    }
}
