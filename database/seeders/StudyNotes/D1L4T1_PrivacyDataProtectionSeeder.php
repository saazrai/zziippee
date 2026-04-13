<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L4T1_PrivacyDataProtectionSeeder extends Seeder
{
    /**
     * Domain 1, Lesson 4, Topic 1: Privacy & Data Protection
     *
     * This seeder creates study notes for understanding privacy regulations
     * (GDPR, CCPA, PIPL, POPIA) and transborder data flow requirements.
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 4, Topic 1: Privacy & Data Protection...');

        // Find the topic by its natural identifier
        $topicId = $this->getTopicIdByCode('Privacy Data Protection');
        if (! $topicId) {
            $this->command->error('❌ Topic Privacy Data Protection not found. Please run CISSPSeeder first.');

            return;
        }

        // Create or get the study note for this topic
        $studyNoteId = $this->createStudyNote($topicId, 'Privacy & Data Protection', 'Comprehensive study of global privacy regulations including GDPR, CCPA, PIPL, POPIA and transborder data flow requirements.');

        $timestamp = now();

        // Study Note Blocks
        $studyNoteBlocks = [
            // Introduction: Introduction & Learning Objectives (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "# Privacy & Data Protection

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Learning Goals:**
- **Identify** major privacy regulations (GDPR, CCPA, PIPL, POPIA) and their key requirements
- **Apply** privacy principles to organizational data handling practices
- **Analyze** transborder data flow challenges and compliance requirements
- **Evaluate** privacy programs for regulatory compliance and effectiveness
- **Create** privacy-by-design implementations for global organizations

---

## Why Privacy & Data Protection Matters

In our interconnected digital world, data flows across borders in milliseconds. Organizations must navigate a complex web of privacy regulations while maintaining business operations. A single privacy breach can result in:
- **Fines up to 4% of global annual revenue** (GDPR)
- **Loss of customer trust** and reputation damage
- **Criminal liability** for executives in some jurisdictions
- **Operational disruption** from regulatory enforcement

---

### What You'll Learn

- Major global privacy regulations and their requirements
- Privacy principles and rights across jurisdictions
- Transborder data flow mechanisms and restrictions
- Privacy program implementation strategies",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 2: Privacy Fundamentals (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Understanding Privacy Basics

### 🔐 What is Privacy?

> **\"Privacy is the rights and obligations of individuals and organizations with respect to the collection, use, retention, disclosure, and disposal of personal information.\"**  
> — *Generally Accepted Privacy Principles (GAPP)*

### 🔍 Key Elements Explained:
- **Collection**: How personal data is obtained (e.g., web forms, cookies)
- **Use**: Purpose for which the data is processed (e.g., analytics, service delivery)
- **Retention**: How long the data is kept and why
- **Disclosure**: Who receives access to the data (e.g., partners, regulators)
- **Disposal**: Secure destruction of data when no longer needed

📌 This definition forms the basis for privacy laws like **GDPR**, **CCPA**, and **PIPL**, and should guide all stages of the data lifecycle.

### 📊 Personal Data vs Personal Information

| **Term** | **Definition** | **Examples** |
|----------|---------------|--------------|
| **Personal Data** | Any information relating to an identified or identifiable person | Name, email, IP address, location data |
| **Sensitive Personal Data** | Special categories requiring extra protection | Health data, biometrics, religious beliefs |
| **Anonymous Data** | Cannot be linked back to an individual | Aggregated statistics, properly anonymized datasets |

### 🌍 Why Global Privacy Laws Exist

**The Privacy Evolution**:
1. **1970s-1980s**: First data protection laws (Sweden, Germany)
2. **1995**: EU Data Protection Directive
3. **2016**: GDPR adopted (enforced 2018)
4. **2018-Present**: Global privacy law explosion

**Key Drivers**:
- 📱 **Digital transformation**: Everything is data
- 🌐 **Globalization**: Data crosses borders instantly
- 🚨 **Major breaches**: Facebook, Equifax, Marriott
- 👥 **Consumer awareness**: People demand control

### 💡 Core Privacy Principles

**The Universal Privacy Principles**:
1. **Lawfulness**: Process data legally
2. **Fairness**: No deceptive practices
3. **Transparency**: Tell people what you're doing
4. **Purpose Limitation**: Use data only for stated purposes
5. **Data Minimization**: Collect only what you need
6. **Accuracy**: Keep data correct and updated
7. **Storage Limitation**: Don't keep data forever
8. **Security**: Protect data appropriately
9. **Accountability**: Prove you're doing it right",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 3: GDPR Overview (Beginner/Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## GDPR: The Gold Standard

### 🇪🇺 General Data Protection Regulation

**Scope**: Applies to:
- Companies in the EU
- Companies offering goods/services to EU residents
- Companies monitoring EU residents' behavior

## 📜 Data Subject Rights under GDPR

GDPR grants individuals (\"data subjects\") a set of enforceable rights to protect their personal data and control how it's used by organizations.

---

| **Right** | **Description** | **Example** |
|-----------|------------------|-------------|
| **1. Right to Access** | Individuals can request a copy of their personal data held by a controller, including how and why it's processed. | A user asks a social media platform to provide a full copy of their profile and activity history. |
| **2. Right to Rectification** | Individuals can request correction of inaccurate or incomplete data. | A customer updates their incorrect mailing address in an e-commerce account. |
| **3. Right to Erasure** (*Right to be Forgotten*) | Individuals can request deletion of their data when it's no longer needed or processed unlawfully. | A former employee asks a company to delete their old job application and resume. |
| **4. Right to Restrict Processing** | Individuals can ask to temporarily block processing of their data (e.g., during a dispute). | A bank freezes data use while investigating a customer complaint about inaccuracy. |
| **5. Right to Data Portability** | Individuals can receive their personal data in a structured, machine-readable format and transfer it to another service. | A fitness app user downloads their workout history and uploads it to another app. |
| **6. Right to Object** | Individuals can object to processing based on legitimate interest or direct marketing. | A user unsubscribes from targeted ads and requests their profile no longer be used for marketing. |
| **7. Rights related to Automated Decision-Making and Profiling** | Individuals have the right to request human intervention in decisions made solely by automated systems. | A loan applicant asks a bank to manually review a credit denial generated by an algorithm. |

---

### 🔐 Key Notes:
- Controllers must respond **within 1 month** (extendable to 3 months in complex cases).
- Requests are typically free, but charges may apply for excessive or repetitive requests.
- Rights are not absolute — they can be limited under legal or regulatory conditions.

### 📋 Legal Bases for Processing

You MUST have one of these to process data:
1. **Consent**: Freely given, specific, informed
2. **Contract**: Necessary for contract performance
3. **Legal Obligation**: Required by law
4. **Vital Interests**: Life or death situations
5. **Public Task**: Official authority
6. **Legitimate Interests**: Balanced against rights

### 🚨 GDPR Penalties

**Two Tiers of Fines**:
- **Tier 1**: Up to €10 million or 2% of global revenue
  - Violations of child consent rules
  - Processing without proper legal basis
  - Failure to conduct DPIAs

- **Tier 2**: Up to €20 million or 4% of global revenue
  - Violations of privacy principles
  - Infringement of individual rights
  - Unauthorized international transfers

### 🛡️ Key GDPR Requirements

**Must-Haves**:
- **Privacy by Design**: Build privacy in from the start
- **Data Protection Officer (DPO)**: Required for some organizations
- **Privacy Impact Assessments**: For high-risk processing
- **Breach Notification**: 72 hours to authorities
- **Records of Processing**: Document everything",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 4: Quiz - GDPR Basics (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'A company processes customer data based on "legitimate interests" but has not conducted a balancing test. Under GDPR, what is the PRIMARY risk?',
                    'options' => [
                        'The processing may be unlawful without proper balancing',
                        'They need explicit consent instead',
                        'Legitimate interests cannot be used for customer data',
                        'They must appoint a DPO first',
                    ],
                    'correct_options' => ['The processing may be unlawful without proper balancing'],
                    'justifications' => [
                        'Correct! GDPR requires organizations using legitimate interests as a legal basis to conduct a Legitimate Interests Assessment (LIA) that balances their interests against the rights and freedoms of data subjects. Without this balancing test, the processing may be unlawful.',
                        'Incorrect! Consent is not required if legitimate interests apply properly. Legitimate interests is a separate legal basis from consent under GDPR Article 6.',
                        'Incorrect! Legitimate interests CAN be used for customer data with proper assessment. It\'s one of the six legal bases under GDPR Article 6.',
                        'Incorrect! Appointing a DPO is required only in specific circumstances (e.g., large-scale processing of special category data). It\'s not related to the legitimate interests legal basis.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 5: Quiz - Privacy Principles (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 2, // Multi-select
                    'question' => 'Which of the following are core privacy principles found in most global privacy laws? (Select all that apply)',
                    'options' => [
                        'Purpose Limitation - Use data only for stated purposes',
                        'Profit Maximization - Generate revenue from personal data',
                        'Data Minimization - Collect only what is necessary',
                        'Transparency - Inform individuals about data processing',
                        'Storage Expansion - Keep data indefinitely for future use',
                    ],
                    'correct_options' => [
                        'Purpose Limitation - Use data only for stated purposes',
                        'Data Minimization - Collect only what is necessary',
                        'Transparency - Inform individuals about data processing',
                    ],
                    'justifications' => [
                        'Correct! Purpose Limitation is a fundamental privacy principle requiring organizations to use personal data only for the specific purposes disclosed to the data subject.',
                        'Incorrect! Profit Maximization is not a privacy principle. In fact, privacy laws often restrict how organizations can monetize personal data.',
                        'Correct! Data Minimization requires collecting only the minimum personal data necessary to achieve the stated purpose, reducing privacy risks.',
                        'Correct! Transparency is essential - organizations must clearly inform individuals about what data is collected, how it\'s used, and with whom it\'s shared.',
                        'Incorrect! Storage Expansion contradicts the Storage Limitation principle, which requires deleting data when it\'s no longer needed for the original purpose.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 5,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 6: CCPA and US Privacy Laws (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## CCPA & US Privacy Landscape

### 🇺🇸 California Consumer Privacy Act (CCPA/CPRA)

**Scope**: Applies to businesses that:
- Have $25M+ annual revenue, OR
- Buy/sell personal info of 50,000+ consumers, OR
- Derive 50%+ revenue from selling personal info
- AND do business in California

### 📊 CCPA vs GDPR Key Differences

| **Aspect** | **GDPR** | **CCPA** |
|------------|----------|----------|
| **Scope** | All personal data | Personal information (broader) |
| **Rights** | 8 comprehensive rights | 5 consumer rights |
| **Consent** | Required for processing | Required only for sale |
| **Penalties** | Up to 4% global revenue | $2,500-$7,500 per violation |
| **Private Right** | No | Yes (for breaches) |

### 🔑 CCPA Consumer Rights

1. **Right to Know**: What data is collected, used, shared
2. **Right to Delete**: Remove personal information
3. **Right to Opt-Out**: Stop sale of personal info
4. **Right to Non-Discrimination**: Equal service/pricing
5. **Right to Correct** (CPRA): Fix inaccurate info

### 🗺️ US State Privacy Laws

**The Patchwork Problem**:
- **Virginia (VCDPA)**: Effective 2023
- **Colorado (CPA)**: Effective 2023
- **Connecticut (CTDPA)**: Effective 2023
- **Utah (UCPA)**: Effective 2023
- **10+ more states**: Laws pending

**Common Elements**:
- Consumer rights (access, deletion, opt-out)
- Data minimization requirements
- Purpose limitation
- Security obligations
- No private right of action (except CCPA)

### 💰 CCPA Unique Features

**"Do Not Sell My Personal Information"**:
- Mandatory homepage link
- Opt-out for adults, opt-in for minors
- "Sale" includes sharing for valuable consideration

**Financial Incentives**:
- Allowed to offer different prices/services
- Must be reasonably related to data value
- Cannot be discriminatory

**CPRA Additions** (2023):
- Sensitive Personal Information category
- Right to limit use
- Automated decision-making rights
- California Privacy Protection Agency',
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 6,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 7: PIPL and POPIA (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## PIPL & POPIA: Emerging Powers

### 🇨🇳 China's Personal Information Protection Law (PIPL)

**Scope**: Applies to:
- Processing within China
- Processing abroad of China residents' data
- Extraterritorial reach like GDPR

**Key Requirements**:
- **Consent**: Default legal basis (limited exceptions)
- **Data Localization**: Critical data must stay in China
- **Cross-border Transfer**: Security assessment required
- **DPO Requirement**: For large processors
- **Penalties**: Up to 5% revenue or 50M yuan

**Unique PIPL Features**:
- **Separate Consent**: For sensitive data, transfers, sharing
- **Automated Decision Rights**: Transparency and opt-out
- **State Exemption**: National security, public interest
- **Social Credit Impact**: Violations affect business reputation

### 🇿🇦 South Africa's POPIA

**Protection of Personal Information Act**:
- Effective July 2021
- Similar to GDPR but with local nuances
- Applies to manual and automated processing

**POPIA's 8 Conditions**:
1. **Accountability**: Ensure compliance
2. **Processing Limitation**: Lawful, adequate, relevant
3. **Purpose Specification**: Defined, explicit, lawful
4. **Further Processing**: Compatible with original
5. **Information Quality**: Accurate, complete
6. **Openness**: Transparency requirements
7. **Security Safeguards**: Appropriate measures
8. **Data Subject Participation**: Access and correction

**POPIA Unique Aspects**:
- **Information Officer**: Mandatory (like DPO)
- **Direct Marketing**: Opt-in required
- **Transborder**: Adequate protection needed
- **Special Personal Info**: Broader than GDPR

### 🌐 Global Privacy Comparison

| **Law** | **Jurisdiction** | **Max Fine** | **Key Feature** |
|---------|-----------------|--------------|-----------------|
| **GDPR** | EU/EEA | 4% revenue | Comprehensive rights |
| **CCPA** | California | $7,500/violation | Do not sell |
| **PIPL** | China | 5% revenue | Data localization |
| **POPIA** | South Africa | 10M Rand | Information Officer |
| **LGPD** | Brazil | 2% revenue | Similar to GDPR |
| **PIPEDA** | Canada | $100K CAD | Reasonable purpose |",
                ]),
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'sort_order' => 14,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 7: Quiz - Global Privacy Laws (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'A multinational company collects data from EU residents, processes it in the US, and stores it in China. Which privacy laws MUST they comply with?',
                    'options' => [
                        'Only GDPR since they collect from EU residents',
                        'GDPR and CCPA if they have California customers',
                        'GDPR, PIPL, and potentially CCPA',
                        'Only the law where data is stored (PIPL)',
                    ],
                    'correct_options' => ['GDPR, PIPL, and potentially CCPA'],
                    'justifications' => [
                        'Incorrect! Only GDPR is not enough. The company also stores data in China, triggering PIPL requirements, and may have California customers triggering CCPA.',
                        'Incorrect! This is partially correct but incomplete. While GDPR and CCPA may apply, the company also stores data in China which triggers PIPL requirements.',
                        'Correct! This company must comply with GDPR (collecting from EU residents), PIPL (storing data in China), and potentially CCPA if they meet the thresholds for California. Modern privacy laws have extraterritorial reach.',
                        'Incorrect! You cannot comply with only the law where data is stored. Privacy laws apply based on where you collect data and where data subjects reside, not just storage location.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 14,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 8: Transborder Data Flows (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Transborder Data Flow Mechanisms

### 🌍 The Challenge of Global Data Transfers

**Why It's Complex**:
- Data travels at light speed
- Laws are tied to geography
- Countries have different privacy standards
- Business needs global data flow

### 🇪🇺 GDPR Transfer Mechanisms

**Adequacy Decisions** (Best option):
- EU Commission deems country adequate
- Current: UK, Switzerland, Japan, Canada (partial), etc.
- Process: 2-4 years typically
- Benefit: No additional safeguards needed

**Standard Contractual Clauses (SCCs)**:
- Pre-approved contract terms
- New SCCs (2021) after Schrems II
- Must conduct Transfer Impact Assessment
- Supplementary measures may be required

**Binding Corporate Rules (BCRs)**:
- For intra-group transfers
- Expensive and time-consuming (18-24 months)
- Regulatory approval required
- Best for large multinationals

**Other Mechanisms**:
- Consent (not recommended for employees/regular transfers)
- Contract necessity (narrow interpretation)
- Vital interests (emergencies only)
- Public interest (very limited)

### ⚖️ Schrems II Impact

**The Decision** (July 2020):
- Invalidated Privacy Shield
- SCCs still valid BUT...
- Must assess destination country laws
- May need additional safeguards

**Transfer Impact Assessment (TIA)**:
1. Identify transfers and data types
2. Assess destination country laws
3. Evaluate access by public authorities
4. Implement supplementary measures
5. Document everything

**Supplementary Measures**:
- **Technical**: Encryption, pseudonymization
- **Contractual**: Enhanced obligations
- **Organizational**: Access controls, policies

### 🔐 Data Localization Trends

**Countries Requiring Local Storage**:
- **Russia**: Personal data of Russian citizens
- **China**: Critical information infrastructure data
- **India**: Certain financial and payment data
- **Indonesia**: Public service data

**Business Impact**:
- Increased infrastructure costs
- Compliance complexity
- Performance considerations
- Data segregation challenges

### 📋 Best Practices for Transfers

**The Transfer Checklist**:
- [ ] Map all international data flows
- [ ] Identify legal basis for each transfer
- [ ] Implement appropriate safeguards
- [ ] Conduct and document TIAs
- [ ] Monitor regulatory changes
- [ ] Review transfers regularly
- [ ] Maintain transfer records",
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 14,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 9: Privacy Program Implementation (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Building a Global Privacy Program

### 🏗️ Privacy by Design Implementation

**The 7 Foundational Principles**:
1. **Proactive not Reactive**: Prevent, don't remedy
2. **Privacy as Default**: Maximum privacy automatically
3. **Full Functionality**: No false trade-offs
4. **End-to-End Security**: Lifecycle protection
5. **Visibility/Transparency**: Trust but verify
6. **Respect for User Privacy**: User-centric
7. **Privacy Embedded**: Into design and architecture

### 📊 Privacy Governance Structure

```
Board of Directors
       ↓
Privacy Steering Committee
       ↓
Chief Privacy Officer (CPO)
       ↓
┌─────────────┬───────────────┬────────────────┐
│   Regional  │   Functional  │   Technical    │
│   Privacy   │   Privacy     │   Privacy      │
│   Leads     │   Champions   │   Engineers    │
└─────────────┴───────────────┴────────────────┘
```

### 🔄 Privacy Operations Framework

**Core Components**:

**1. Privacy Impact Assessments (PIAs/DPIAs)**
- When: New processing, high risk
- What: Systematic risk evaluation
- Output: Risk mitigation measures
- Review: Annually or when changes occur

**2. Records of Processing Activities (RoPA)**
- What: Inventory of all processing
- Details: Purpose, categories, retention, transfers
- Format: Searchable, maintainable
- Access: Available for regulators

**3. Vendor Management**
- Due diligence on processors
- Data Processing Agreements (DPAs)
- Ongoing monitoring
- Audit rights

**4. Breach Response**
- Detection mechanisms
- Assessment procedures
- Notification workflows
- Remediation tracking

### 📈 Privacy Metrics & KPIs

**Operational Metrics**:
- PIA completion rate
- Training compliance %
- Consent rates
- Opt-out rates
- Breach response time

**Strategic Metrics**:
- Privacy maturity score
- Regulatory findings
- Privacy investment ROI
- Customer trust scores

### 🌐 Multi-Jurisdictional Compliance

**The Highest Common Denominator Approach**:
1. Map all applicable laws
2. Identify strictest requirements
3. Build to highest standard
4. Add local variations as needed

**Regional Privacy Hubs**:
- Americas: Handle CCPA, LGPD, PIPEDA
- EMEA: Handle GDPR, UK GDPR, Swiss
- APAC: Handle PIPL, PIPEDA, APPI",
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 14,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 10: IP Address as Personal Data (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## IP Address as Personal Data
                    
### 🔍 Core Concept

The classification of an **IP address** as *personal data* (or Personally Identifiable Information - PII) is crucial in data privacy law. While an IP does not directly reveal a person's name, it increasingly acts as a key **online identifier**—its legal treatment depends on **context** and the ability to **link it to an individual**.

### 🌍 Global Legal Treatment

| **Jurisdiction** | **IP = Personal Data?** | **Notes** |
|-----------------|------------------------|-----------|
| **EU (GDPR)** | ✅ Yes | Especially if combined with other data |
| **California (CCPA)** | ✅ Yes | Listed as personal information |
| **China (PIPL)** | ✅ Yes | Treated as online personal identifier |

### ✅ Why the \"Yes\" (Generally Recognized as Personal Data)

- **Online Identifier**: IP addresses identify devices connected to the internet  
- **Linkability**: Even dynamic IPs, when combined with other data (e.g., cookies, ISP logs), can identify a person  
- **Behavioral Tracking**: IPs are widely used in profiling and user tracking  
- **Legal Precedents**: Multiple jurisdictions and court rulings treat them as personal data

---

## 🎓 Implications for Advanced Learners

### 🔹 Data Minimization
Only collect and store IP addresses **when necessary** for a clear, documented purpose.

### 🔹 Lawful Basis for Processing
Always justify IP address collection with a **valid legal basis** (e.g., consent, contract, legitimate interest).

### 🔹 Security Measures
Apply **encryption, access controls**, and monitoring to protect IPs like other PII.

### 🔹 Transparency & User Rights
Update **privacy notices** to disclose IP collection and support rights like **access, correction, erasure**.

### 🔹 Anonymization vs. Pseudonymization
- **Anonymized IPs**: Cannot be re-identified → *out of scope* of privacy laws
- **Pseudonymized IPs**: Still linkable (e.g., via lookup table) → *still regulated* as personal data

---

## ⚖️ Final Thought: Context is King

While IP addresses are **generally considered personal data**, their **legal treatment varies** based on:
- Purpose of collection
- Ability to link with other data
- Use in profiling, tracking, or network routing

> A static IP logged for behavior tracking raises **higher privacy risk** than a transient IP used for routing and discarded.",
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 14,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 11: Quiz - Privacy Program (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'Following Schrems II, a company transfers data from the EU to the US using new SCCs. Their Transfer Impact Assessment shows potential government access risks. What is the MOST appropriate supplementary measure?',
                    'options' => [
                        'Switch to consent as the transfer mechanism',
                        'Implement end-to-end encryption with key management in the EU',
                        'Add contractual clauses prohibiting government access',
                        'Move all processing back to the EU',
                    ],
                    'correct_options' => ['Implement end-to-end encryption with key management in the EU'],
                    'justifications' => [
                        'Incorrect! Getting consent from all data subjects is not appropriate for systematic transfers to third countries. GDPR requires appropriate safeguards beyond consent for such transfers.',
                        'Correct! Technical supplementary measures like end-to-end encryption with keys managed in the EU can effectively prevent unauthorized access, even by government authorities. This is recognized by the EDPB as an effective supplementary measure.',
                        'Incorrect! Contractual clauses cannot override local laws. If the third country\'s government can legally compel data access, contracts cannot prevent this.',
                        'Incorrect! Moving all processing back to the EU may not be feasible and doesn\'t address the core requirement of protecting data in transit and at rest when legitimate business needs require international operations.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 14,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 12: Emerging Privacy Trends (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Emerging Privacy Trends & Future

### 🔮 Privacy in the Age of AI

**New Challenges**:
- **AI Training Data**: Consent for ML purposes?
- **Automated Decisions**: Explainability requirements
- **Synthetic Data**: Privacy implications
- **Behavioral Analytics**: Inference risks

**Regulatory Response**:
- EU AI Act: Risk-based approach
- GDPR Article 22: Automated decision rights
- Sector-specific AI guidelines emerging

### 🌐 Global Privacy Convergence

**Common Themes Emerging**:
1. **Individual Rights**: Access, deletion, portability
2. **Transparency**: Clear notice requirements
3. **Security**: Appropriate technical measures
4. **Accountability**: Demonstrate compliance
5. **Cross-border**: Restriction mechanisms

**Divergence Points**:
- Consent requirements
- Legitimate interests
- Government access
- Enforcement approaches

### 💡 Privacy Tech Solutions

**Privacy Enhancing Technologies (PETs)**:
- **Differential Privacy**: Add statistical noise
- **Homomorphic Encryption**: Compute on encrypted data
- **Secure Multi-party Computation**: Joint processing
- **Federated Learning**: Train models locally
- **Zero-Knowledge Proofs**: Verify without revealing

### 📱 Future Privacy Challenges

**What's Coming**:
1. **Metaverse Privacy**: Virtual world data
2. **IoT Explosion**: Billions of new sensors
3. **Biometric Expansion**: Beyond fingerprints
4. **Quantum Computing**: Breaking current encryption
5. **Brain-Computer Interfaces**: Ultimate privacy frontier

### 🎯 Preparing for the Future

**Strategic Recommendations**:
- Build flexible privacy programs
- Invest in privacy technology
- Develop privacy expertise
- Foster privacy culture
- Plan for regulatory change

**The Privacy Professional's Role**:
- Bridge between legal and technical
- Translate requirements to controls
- Balance business and privacy needs
- Drive privacy innovation
- Build stakeholder trust",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 14,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 13: Summary (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Summary: Privacy & Data Protection

### 🎯 Key Takeaways

#### Privacy Fundamentals
- **Privacy is a fundamental right** in many jurisdictions
- **Personal data** includes any information about identifiable individuals
- **Core principles** are consistent globally: lawfulness, fairness, transparency
- **Privacy by design** embeds protection from the start

#### Major Privacy Laws
- **GDPR** 🇪🇺: Gold standard with 8 individual rights, 4% revenue fines
- **CCPA** 🇺🇸: Do not sell, private right of action for breaches
- **PIPL** 🇨🇳: Consent-focused, data localization requirements
- **POPIA** 🇿🇦: Information Officer requirement, broad coverage

#### Transborder Data Flows
- **Multiple mechanisms** exist: adequacy, SCCs, BCRs
- **Schrems II** requires transfer impact assessments
- **Data localization** trending in many countries
- **Supplementary measures** often needed

### 📊 Privacy Compliance Framework

| **Component** | **Purpose** | **Key Output** |
|---------------|-------------|----------------|
| **Privacy Notices** | Transparency | Informed individuals |
| **Lawful Basis** | Legal compliance | Processing justification |
| **PIAs/DPIAs** | Risk management | Mitigation measures |
| **RoPA** | Accountability | Processing inventory |
| **DPAs** | Vendor management | Protected transfers |
| **Training** | Awareness | Privacy culture |

### 💡 Remember for CISSP

**Privacy vs Security**:
- Privacy = Right to control personal information
- Security = Protecting information (including privacy)
- Security enables privacy but they're not the same

**Key Concepts**:
1. **Extraterritorial reach**: Laws follow the data and people
2. **Accountability principle**: Prove compliance, not just claim it
3. **Privacy is contextual**: What's acceptable varies by situation
4. **Technology neutral**: Laws apply regardless of tech used

### 🚀 Action Items

**For Beginners**:
- Learn the core privacy principles
- Understand your organization's privacy notices
- Know the individual rights in your jurisdiction

**For Intermediate**:
- Master the major privacy laws
- Understand transfer mechanisms
- Build privacy assessment skills

**For Advanced**:
- Design global privacy programs
- Implement privacy engineering solutions
- Navigate complex multi-jurisdictional requirements

### 🎪 Final Thought

Privacy protection is not a destination but a journey. As technology evolves and new laws emerge, privacy professionals must continuously adapt. The key is building flexible, principle-based programs that can evolve with the changing landscape while maintaining trust with stakeholders.",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 14,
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

        $this->command->info('✓ Created '.count($studyNoteBlocks).' study note blocks for Privacy & Data Protection');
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
                            'Understand major privacy regulations (GDPR, CCPA, PIPL, POPIA) and their requirements',
                            'Navigate transborder data flow requirements and mechanisms',
                            'Implement privacy-by-design principles in organizational practices',
                            'Manage cross-border data transfer compliance',
                            'Build comprehensive privacy programs for global organizations',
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
                    'Understand major privacy regulations (GDPR, CCPA, PIPL, POPIA) and their requirements',
                    'Navigate transborder data flow requirements and mechanisms',
                    'Implement privacy-by-design principles in organizational practices',
                    'Manage cross-border data transfer compliance',
                    'Build comprehensive privacy programs for global organizations',
                ],
            ], 'study_note_id'),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
