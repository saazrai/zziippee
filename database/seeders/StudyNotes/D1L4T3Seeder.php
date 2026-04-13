<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L4T3Seeder extends Seeder
{
    /**
     * Domain 1, Lesson 4, Topic 3: Import/Export Controls
     *
     * ENHANCED VERSION - 10/10 Quality Study Notes with Visual Learning
     * Comprehensive coverage of international trade controls, encryption regulations,
     * dual-use technology restrictions, and compliance requirements
     * Progressive disclosure for beginner, intermediate, and advanced learners
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 4, Topic 3: Import/Export Controls...');

        // Find the topic by its natural identifier (topic code)
        $topicId = $this->getTopicIdByCode('IP Trade Controls');
        if (! $topicId) {
            $this->command->error('❌ Topic IP Trade Controls not found. Please run CISSPSeeder first.');

            return;
        }

        // Create or get the study note for this topic
        $studyNoteId = $this->createStudyNote($topicId, 'Import/Export Controls and Transborder Data Flow', 'Understand international trade regulations, dual-use technology controls, and cross-border data transfer challenges affecting global cybersecurity operations.');

        // Study Note Blocks - Enhanced 10/10 content with visual learning, regulatory frameworks, and progressive disclosure
        $studyNoteBlocks = [
            // 1. Introduction with Learning Objectives (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '# Import/Export Controls and Transborder Data Flow: Managing Global Technology and Data Movement

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Learning Goals:**
- **Understand** why import/export controls exist and their security purposes
- **Explain** dual-use technologies and their control implications
- **Describe** key international agreements like the Wassenaar Arrangement
- **Analyze** transborder data flow challenges and sovereignty issues
- **Evaluate** data residency, localization, and embassy concepts
- **Apply** compliance strategies for global technology and data operations

---

## Why Import/Export Controls and Data Flow Matter

🌍 **The Global Security and Privacy Imperative**: Technology and data can serve both beneficial and harmful purposes

### 🚨 **The Dual Challenge**

**Technology Export Controls:**
- 🛡️ **National Security**: Prevent sensitive technology from reaching adversaries
- ⚔️ **Dual-Use Concerns**: Control technologies with both civilian and military applications
- 🏭 **Economic Protection**: Safeguard strategic technological advantages
- 🌐 **International Stability**: Maintain global security balance

**Data Flow Challenges:**
- 🔒 **Data Sovereignty**: Countries want control over data within their borders
- 👥 **Privacy Protection**: Different national privacy standards and requirements
- ⚖️ **Legal Conflicts**: Varying laws about data ownership and usage
- 🌍 **Cross-Border Compliance**: Meeting multiple jurisdictional requirements

### 📊 **Scale of the Challenge**

**Global Impact:**
- 💰 **Technology Trade**: Trillions in annual global technology commerce
- 📱 **Controlled Technologies**: Thousands of dual-use items requiring oversight
- 🌏 **Data Movement**: Massive daily cross-border data transfers
- 🏛️ **Regulatory Complexity**: Hundreds of national and international frameworks

### 🎨 **Visual: Global Technology and Data Control Ecosystem**

```
                    🌍 GLOBAL TECHNOLOGY & DATA MOVEMENT
                                    ↓
        ┌─────────────────────────────────────────────────────────┐
        │              CONTROL FRAMEWORKS                         │
        │                                                         │
        │ 🔄 DUAL-USE TECH │ 📊 DATA FLOW │ 🛡️ SECURITY │ ⚖️ LEGAL │
        │ Export Controls  │ Sovereignty   │ Frameworks  │ Compliance│
        └─────────────────────────────────────────────────────────┘
                                    ↓
        ┌─────────────────────────────────────────────────────────┐
        │                   KEY CHALLENGES                        │
        │                                                         │
        │ 🔒 Technology    │ 📡 Data       │ 🏛️ Jurisdiction │ 👥 Privacy │
        │ Proliferation    │ Localization  │ Conflicts     │ Rights    │
        └─────────────────────────────────────────────────────────┘
```

---

## Understanding Dual-Use Technologies

### 🔄 **What Are Dual-Use Technologies?**

**Definition**: Technologies, equipment, or materials that can be used for both civilian (beneficial) and military (potentially harmful) purposes.

**🎯 Key Examples:**

**Encryption Technology:**
- 👥 **Civilian Use**: Secure online banking, private messaging, e-commerce
- ⚔️ **Military Use**: Protecting military communications, hiding terrorist activities

**High-Performance Computers:**
- 👥 **Civilian Use**: Weather forecasting, medical research, financial modeling
- ⚔️ **Military Use**: Nuclear weapons simulation, missile guidance systems

**Navigation Systems (GPS):**
- 👥 **Civilian Use**: Maps, rideshare apps, shipping logistics
- ⚔️ **Military Use**: Precision-guided weapons, military positioning

**Certain Chemicals:**
- 👥 **Civilian Use**: Industrial processes, medical treatments, agriculture
- ⚔️ **Military Use**: Chemical weapons, explosive manufacturing

### 🌍 **Why International Agreements Matter**

**The Wassenaar Arrangement - What and Why:**

**What It Is:**
- 🤝 **Multilateral Agreement**: International export control regime
- 🎯 **Focus**: Conventional arms and dual-use goods and technologies
- 🌐 **Scope**: Coordinates export controls among member countries

**Why It Exists:**
- ⚖️ **Balance of Power**: Prevent dangerous military buildups
- 🛡️ **Regional Stability**: Maintain international security
- 🔄 **Shared Responsibility**: Coordinate among allied nations
- 📋 **Transparency**: Share information about controlled transfers

### 📱 **Real-World Dual-Use Examples**

**COVID-19 Contact Tracing:**
- 👥 **Beneficial Use**: Track disease spread, protect public health
- 👁️ **Concerning Use**: Mass surveillance, citizen tracking (Indonesia example)

**Smartphone Technology:**
- 👥 **Civilian Use**: Communication, productivity, entertainment
- ⚔️ **Security Risk**: Encryption capabilities restricted in some countries

**Blockchain and Cryptocurrency:**
- 👥 **Civilian Use**: Financial innovation, digital transactions
- 🚫 **Restricted Use**: Sanctions evasion, anonymous transactions

---',
                    'visual_elements' => [
                        'type' => 'image',
                        'title' => 'Global Export Control Framework',
                        'description' => 'Shows the relationship between control frameworks, stakeholders, and outcomes',
                    ],
                    'learning_level' => 'all',
                    'estimated_time' => '8 minutes',
                ]),
                'type' => 'text',
                'sort_order' => 1,
            ],

            // 2. Transborder Data Flow Fundamentals - Intermediate
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Transborder Data Flow: The Challenge of Moving Data Across Borders

### 📡 **What is Transborder Data Flow?**

**Definition:** The electronic transfer of data across political boundaries, such as between countries or jurisdictions.

**Why It Matters:**
- 🌐 **Global Business**: Companies operate across multiple countries
- ☁️ **Cloud Computing**: Data storage and processing may occur anywhere
- 📱 **Digital Services**: Apps and platforms serve international users
- 🔄 **Real-Time Operations**: Modern business requires instant data access

### 🚨 **Key Challenges in Cross-Border Data Movement**

**Legal Conflicts:**
- 👥 **Data Ownership**: Who legally owns the data?
- ⚖️ **Jurisdiction**: Which country's laws apply?
- 🔒 **Usage Rights**: How can the data be used?
- 📋 **Compliance**: Meeting multiple legal requirements simultaneously

**Privacy and Security Concerns:**
- 🛡️ **Protection Standards**: Different countries have varying privacy laws
- 🔐 **Security Requirements**: Technical safeguards may differ by jurisdiction
- 👁️ **Government Access**: Some countries require data access for law enforcement
- 📊 **Data Classification**: Sensitive data may be treated differently

### 🌍 **Core Concepts in Data Sovereignty**

**Data Sovereignty:**
- 🏛️ **Definition**: The concept that data is subject to the laws of the country where it's located
- 🎯 **Purpose**: Countries want control over data within their borders
- ⚖️ **Impact**: Affects where companies can store and process data

**Data Residency:**
- 📍 **Definition**: The physical location where data is stored
- 🏢 **Requirements**: Some countries mandate local data storage
- 💾 **Infrastructure**: May require local data centers and servers

**Data Localization:**
- 🚫 **Definition**: Laws requiring certain data to remain within national borders
- 📋 **Examples**: Personal data, financial records, government information
- 🌐 **Impact**: Limits global data processing and cloud services

**Data Embassy:**
- 🏛️ **Concept**: Treating data centers like diplomatic missions
- 🔒 **Protection**: Data stored in embassies follows home country laws
- 🌟 **Innovation**: Emerging approach to balance sovereignty and business needs

### 📊 **Real-World Examples**

**GDPR and US Data Transfers:**
- 🇪🇺 **Challenge**: EU data cannot freely move to US due to different privacy standards
- 📋 **Requirements**: Organizations must implement additional safeguards
- 💰 **Impact**: Compliance costs and operational complexity
- 🤝 **Solutions**: Privacy frameworks and adequacy decisions

**Russia's Data Localization Law:**
- 🇷🇺 **Requirement**: Personal data of Russian citizens must be stored in Russia
- 🏢 **Impact**: Foreign companies must build local infrastructure
- 💸 **Consequences**: Significant compliance costs for global platforms

**China's Cybersecurity Law:**
- 🇨🇳 **Requirement**: Critical information infrastructure data must stay in China
- 🔒 **Scope**: Affects telecommunications, energy, transportation sectors
- 🌐 **Global Impact**: Multinational companies must restructure data flows

### 💼 **Business Impact Scenarios**

**Global Company Data Consolidation:**
- 🎯 **Goal**: Centralize all employee data in one location
- 🚫 **Challenge**: EU subsidiaries data cannot freely move to US headquarters
- 📋 **Requirements**: Must implement high security and privacy standards
- 💰 **Cost**: Additional compliance infrastructure and legal review

**Cloud Service Restrictions:**
- ☁️ **Service**: Global cloud platform serving multiple countries
- 🔒 **Challenge**: Different data residency requirements per country
- 🌐 **Solution**: Multiple regional data centers with localized compliance
- ⚖️ **Complexity**: Managing different legal frameworks simultaneously

### 🎨 **Visual: Transborder Data Flow Challenges**

```
                    📡 GLOBAL DATA MOVEMENT
                            ↓
        ┌─────────────────────────────────────────────────────┐
        │                DATA CHALLENGES                      │
        │                                                     │
        │ 🏛️ Sovereignty │ 📍 Residency │ 🚫 Localization │ 🔒 Privacy │
        │ National      │ Physical     │ Legal         │ Protection │
        │ Control       │ Location     │ Restrictions  │ Standards  │
        └─────────────────────────────────────────────────────┘
                            ↓
        ┌─────────────────────────────────────────────────────┐
        │               BUSINESS IMPACTS                      │
        │                                                     │
        │ 💰 Compliance │ 🏢 Infrastructure │ ⚖️ Legal    │ 🌐 Operations │
        │ Costs        │ Requirements     │ Complexity  │ Restrictions │
        └─────────────────────────────────────────────────────┘
```

---",
                    'visual_elements' => [
                        'type' => 'image',
                        'title' => 'Transborder Data Flow Challenges',
                        'description' => 'Key concepts and challenges in cross-border data movement',
                    ],
                    'learning_level' => 'intermediate',
                    'estimated_time' => '12 minutes',
                ]),
                'type' => 'text',
                'sort_order' => 2,
            ],

            // 3. Technology Export Controls - High Level Understanding - Intermediate
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Understanding Technology Export Controls

### 🏛️ **What Export Controls Are and Why They Matter**

**Purpose:** Prevent sensitive technologies from reaching adversaries while allowing legitimate commerce

**Key Principle:** Balance economic benefits of trade with national security concerns

### 🌐 **Three Main U.S. Export Control Frameworks**

**Export Administration Regulations (EAR):**
- 🏛️ **Agency**: Department of Commerce
- 🎯 **Focus**: Dual-use technologies (civilian and military applications)
- 📋 **Philosophy**: Generally permitted unless specifically controlled

**International Traffic in Arms Regulations (ITAR):**
- 🏛️ **Agency**: Department of State
- 🎯 **Focus**: Military and defense-specific items
- 📋 **Philosophy**: Generally prohibited unless specifically authorized

**Office of Foreign Assets Control (OFAC):**
- 🏛️ **Agency**: Department of Treasury
- 🎯 **Focus**: Economic sanctions and embargoes
- 📋 **Philosophy**: Broad restrictions on specific countries/entities

### 🔍 **How Export Controls Work in Practice**

**Classification Process:**
1. **🔍 Identify**: What technology/product are you exporting?
2. **📋 Classify**: Which control list does it fall under?
3. **🌍 Destination**: Where is it going and who will receive it?
4. **📝 Authorization**: Do you need a license or does an exception apply?

**Key Considerations for Cybersecurity Professionals:**
- 🔐 **Encryption Software**: Often controlled due to security implications
- 💻 **Security Tools**: Cyber forensics and penetration testing tools may be restricted
- 🌐 **Cloud Services**: Data processing location affects compliance requirements
- 🤝 **International Collaboration**: Sharing security technologies across borders

### 📱 **Common Technology Examples**

**Controlled Technologies:**
- 🔒 **Strong Encryption**: Above certain key lengths or capabilities
- 🛡️ **Cybersecurity Tools**: Intrusion detection, forensics software
- 💻 **High-Performance Computing**: Advanced processors and systems
- 📡 **Network Equipment**: Certain telecommunications hardware

**Why These Are Controlled:**
- 🛡️ **Dual-Use Nature**: Can protect both citizens and adversaries
- ⚔️ **Military Applications**: Same technology used in weapons systems
- 🕵️ **Intelligence Concerns**: Could help hostile actors evade detection
- 🌍 **Strategic Advantage**: Maintaining technological superiority

---',
                    'visual_elements' => [
                        'type' => 'image',
                        'title' => 'EAR Classification and Control Process',
                        'description' => 'Decision tree for EAR compliance determination',
                    ],
                    'learning_level' => 'intermediate',
                    'estimated_time' => '12 minutes',
                ]),
                'type' => 'text',
                'sort_order' => 3,
            ],

            // 4. International Traffic in Arms Regulations (ITAR) - Advanced
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## International Traffic in Arms Regulations (ITAR): Military Technology Controls

### ⚔️ **ITAR Overview and Purpose**

**Administered by:** Directorate of Defense Trade Controls (DDTC), U.S. Department of State

**Primary Mission:** Control export of defense articles, services, and related technical data

### 📋 **United States Munitions List (USML)**

**ITAR controls items on the USML in 21 categories:**

```
                    ⚔️ UNITED STATES MUNITIONS LIST
                              ↓
    ┌─────────────────────────────────────────────────────┐
    │                21 CATEGORIES                        │
    │                                                     │
    │ I    🔫 Firearms      │ II   🏹 Guns/Armament  │ III  🎯 Ammunition    │
    │ IV   🚁 Launch Vehicles│ V    🛡️ Explosives     │ VI   🚢 Naval Ships   │
    │ VII  ✈️ Aircraft      │ VIII 🚁 Aircraft       │ IX   🛰️ Military      │
    │ X    🚀 Protective     │ XI   🎖️ Military       │ XII  🔬 Fire Control  │
    │ XIII 💎 Materials     │ XIV  🎭 Toxics        │ XV   🛰️ Spacecraft    │
    │ XVI  📡 Nuclear       │ XVII 📋 Classified     │ XVIII 👁️ Imaging     │
    │ XIX  🛡️ Gas Turbine   │ XX   🚁 Submersibles   │ XXI  🎯 Miscellaneous │
    └─────────────────────────────────────────────────────┘
```

### 🔄 **ITAR vs. EAR: Key Differences**

**📊 Comparison Framework:**

| **Aspect** | **ITAR** | **EAR** |
|------------|-----------|---------|
| **Agency** | 🏛️ State Department | 🏛️ Commerce Department |
| **Focus** | ⚔️ Military/Defense Articles | 🔄 Dual-Use Items |
| **List** | 📋 USML (21 categories) | 📋 CCL (10 categories) |
| **Presumption** | 🚫 Denied unless authorized | ✅ Approved unless controlled |
| **Registration** | ✅ Required for manufacturers | ❌ Not required |
| **Fees** | 💰 $2,250 registration fee | 💰 License application fees only |
| **Penalties** | ⚖️ Up to $1M + 20 years prison | ⚖️ Up to $300K civil penalty |

### 🏢 **ITAR Registration Requirements**

**Who Must Register:**
- ✅ **Manufacturers**: Companies that produce USML items
- ✅ **Exporters**: Entities that export defense articles/services
- ✅ **Brokers**: Intermediaries in defense trade transactions

**💰 Registration Costs:**
- 🏭 **Manufacturing**: $2,250 annually
- 🚢 **Export Only**: $2,250 annually  
- 🤝 **Brokering**: $2,250 annually

### 📝 **ITAR Licensing Process**

**🎯 License Types:**

1. **DSP-5**: Permanent export of defense articles
2. **DSP-73**: Temporary export for demonstration/testing
3. **DSP-85**: Permanent export of unclassified technical data
4. **DSP-94**: Manufacturing license agreements

**⏱️ Processing Timeline:**
- 📅 **Standard Review**: 60 days
- 🔬 **Congressional Notification**: Additional 15-30 days for major systems
- 🚨 **Expedited Processing**: Available for urgent requests

### 🌍 **ITAR Country Policies**

**Country Classification System:**

```
🌐 ITAR COUNTRY DESIGNATIONS

Green Light Countries 🟢
├── 🇦🇺 Australia    ├── 🇨🇦 Canada       ├── 🇩🇰 Denmark
├── 🇫🇮 Finland      ├── 🇫🇷 France       ├── 🇩🇪 Germany
├── 🇬🇷 Greece       ├── 🇮🇹 Italy        ├── 🇱🇺 Luxembourg
├── 🇳🇱 Netherlands  ├── 🇳🇴 Norway       ├── 🇵🇹 Portugal
├── 🇪🇸 Spain        ├── 🇸🇪 Sweden       ├── 🇬🇧 United Kingdom
└── (Most favorable treatment)

Yellow Light Countries 🟡
├── Most NATO allies and major partners
├── Enhanced review but generally approved
└── Case-by-case licensing decisions

Red Light Countries 🔴
├── 🇨🇳 China        ├── 🇮🇷 Iran         ├── 🇰🇵 North Korea
├── 🇷🇺 Russia       ├── 🇻🇪 Venezuela    ├── 🇨🇺 Cuba
└── (Presumption of denial)
```

### 🚨 **Common ITAR Violations**

**Major Violation Categories:**

1. **❌ Unregistered Activity**: Operating without required ITAR registration
2. **📋 Technical Data**: Unauthorized sharing of controlled technical data  
3. **🤝 Services**: Providing defense services without proper authorization
4. **🌐 Deemed Exports**: Foreign national access without license
5. **📝 Documentation**: Inadequate compliance procedures and records

### 💼 **ITAR Compliance Best Practices**

**🏢 Organizational Requirements:**

1. **📊 Registration**: Maintain current ITAR registration status
2. **👥 Personnel**: Background check and training programs
3. **🔒 Access Control**: Restrict foreign national access to controlled data
4. **📋 Procedures**: Written compliance policies and procedures
5. **🎓 Training**: Regular employee education on ITAR requirements
6. **📝 Documentation**: Comprehensive record-keeping systems

### ⚖️ **Recent ITAR Enforcement Actions**

**Major Cases (2020-2024):**

**Aerojet Rocketdyne (2021):**
- 💸 **Settlement**: $9 million
- 🚫 **Violation**: Unauthorized technical data transfers
- 📋 **Remediation**: Enhanced compliance program

**ITT Corporation (2020):**
- 💸 **Settlement**: $50 million  
- 🌐 **Violation**: Night vision technology exports to China
- ⚖️ **Impact**: Multiple year compliance monitoring

---',
                    'visual_elements' => [
                        'type' => 'text',
                        'title' => 'ITAR vs EAR Regulatory Frameworks',
                        'description' => 'Side-by-side comparison of key regulatory differences',
                    ],
                    'learning_level' => 'advanced',
                    'estimated_time' => '15 minutes',
                ]),
                'type' => 'text',
                'sort_order' => 4,
            ],

            // 5. Encryption Controls and OFAC Sanctions - Expert
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Encryption Controls and OFAC Sanctions: Specialized Regulatory Frameworks

### 🔐 **Encryption Export Controls Under EAR**

**Why Encryption is Controlled:**
- 🛡️ **National Security**: Cryptography protects sensitive communications
- ⚔️ **Military Applications**: Strong encryption supports defense operations  
- 👥 **Law Enforcement**: Balance security needs with investigative access
- 🌍 **Proliferation Concerns**: Prevent unauthorized access by adversaries

### 📋 **Encryption Classifications**

**Key ECCN Categories for Encryption:**

```
                    🔐 ENCRYPTION CONTROL MATRIX
                              ↓
    ┌─────────────────────────────────────────────────────┐
    │              ECCN CLASSIFICATIONS                   │
    │                                                     │
    │ 5A002  │ 5D002  │ 5E002  │ 5A004  │ 5D991  │ 5E991 │
    │ Crypto │ Crypto │ Crypto │ Access │ Limited│ Limited│
    │ Equip. │ Software│ Tech.  │ Control│ Crypto │ Crypto │
    │        │        │        │ Equip. │ Software│ Tech.  │
    └─────────────────────────────────────────────────────┘
                              ↓
    ┌─────────────────────────────────────────────────────┐
    │                CONTROL LEVELS                       │
    │                                                     │
    │ 🔴 License Required │ 🟡 License Exception │ 🟢 No License │
    │ Strong encryption   │ Mass market/TSU     │ Public domain │
    │ Military-grade     │ Retail availability  │ Academic use  │
    └─────────────────────────────────────────────────────┘
```

### 🎯 **License Exceptions for Encryption**

**Major License Exceptions:**

**🛒 ENC (Encryption Commodities and Software):**
- **Purpose**: Mass market and certain other encryption items
- **Requirements**: Self-classification, notification, and reporting
- **Examples**: SSL/TLS, VPN software, mobile device encryption

**🎓 TSU (Technology and Software-Unrestricted):**
- **Purpose**: Educational institutions and open-source projects
- **Requirements**: Notification to BIS and NSA
- **Examples**: Academic cryptographic research, open-source libraries

**📱 CTP (Consumer Technology Products):**
- **Purpose**: Consumer electronics with encryption
- **Requirements**: Product registration and periodic reporting
- **Examples**: Smartphones, tablets, gaming consoles

### 🏪 **Mass Market and Retail Software Categories**

**Historical Context:**
- **Cold War Era**: Virtually impossible to export encryption technology
- **Industry Lobbying**: Software industry campaign for competitive parity
- **Policy Evolution**: Presidential directive to revise Commerce Department regulations

**Current Mass Market Review Process:**

```
                    🏪 MASS MARKET ENCRYPTION REVIEW
                               ↓
        ┌─────────────────────────────────────────────────┐
        │              SUBMISSION PROCESS                 │
        │                                                 │
        │ 📋 Submit     │ 🔍 Review    │ ✅ Approval │ 🌍 Export    │
        │ Product      │ Process     │ Decision   │ Freedom     │
        │ Details      │ (30 days)   │            │             │
        └─────────────────────────────────────────────────┘
                               ↓
        ┌─────────────────────────────────────────────────┐
        │                  REALITY CHECK                  │
        │                                                 │
        │ ⏱️ **Legislated**: 30-day maximum review time   │
        │ 🐌 **Practice**: Government agencies often      │
        │    exceed deadlines                            │
        │ ⚖️ **Options**: Wait or take legal action       │
        └─────────────────────────────────────────────────┘
```

**Retail vs. Mass Market Classifications:**
- **📦 Retail Software**: Commercial off-the-shelf products
- **🏪 Mass Market**: Widely available consumer products
- **🔄 Streamlined Process**: Faster approval for standardized encryption
- **📊 Competitive Advantage**: Enables U.S. software industry growth

### 🌐 **Deemed Export Considerations**

**🚨 Critical Issue**: Foreign nationals' access to controlled encryption technology

**Deemed Export Occurs When:**
- 🏢 **Workplace Access**: Foreign nationals view controlled source code
- 🎓 **University Research**: International students access cryptographic research
- 🤝 **Collaboration**: Joint development with foreign entities
- 🌍 **Remote Work**: Foreign contractors access controlled systems

### 💰 **OFAC Sanctions: Economic Control Framework**

**Office of Foreign Assets Control (OFAC)** - U.S. Department of Treasury

**🎯 Primary Mission**: Administer and enforce economic sanctions programs

### 📋 **OFAC Sanctions Programs**

**Major Active Programs:**

```
                    💰 OFAC SANCTIONS LANDSCAPE
                              ↓
    ┌─────────────────────────────────────────────────────┐
    │              SANCTIONS PROGRAMS                     │
    │                                                     │
    │ 🇮🇷 Iran    │ 🇰🇵 North    │ 🇷🇺 Russia   │ 🇨🇺 Cuba     │
    │ (JCPOA)     │ Korea        │ (Ukraine)    │ (Embargo)   │
    │             │ (Weapons)    │              │             │
    │                                                     │
    │ 🇨🇳 China   │ 🇲🇲 Myanmar  │ 🇸🇾 Syria    │ 🇻🇪 Venezuela│
    │ (Military)  │ (Coup)      │ (Civil War)  │ (Maduro)   │
    │             │             │              │             │
    │                                                     │
    │ 🏴‍☠️ Counter- │ 🚫 Specially │ 🌍 Global   │ 👥 Individual│
    │ Terrorism   │ Designated   │ Magnitsky   │ Sanctions  │
    │             │ Nationals    │             │             │
    └─────────────────────────────────────────────────────┘
```

### 🔍 **OFAC Compliance Requirements**

**🏢 For Organizations:**

1. **🕵️ Screening**: Check all parties against OFAC lists
   - 📋 **SDN List**: Specially Designated Nationals
   - 🚫 **Consolidated List**: All OFAC sanctions
   - 🔄 **Real-time**: Updates multiple times per week

2. **🚫 Blocking**: Freeze assets of designated persons
   - 💰 **Asset Freeze**: Immediately freeze all US-connected assets
   - 📋 **Reporting**: Report blocked transactions to OFAC within 10 days
   - 🔒 **No Dealing**: Prohibited from conducting any business

3. **📝 Recordkeeping**: Maintain detailed compliance documentation
   - ⏱️ **Retention**: 5 years minimum for all records
   - 📊 **Audit Trail**: Complete transaction documentation
   - 🎓 **Training**: Employee education and awareness programs

### ⚖️ **OFAC Enforcement and Penalties**

**📊 Penalty Structure:**

**Civil Penalties (2024):**
- 💰 **Maximum**: $368,136 per violation or 2x transaction value
- 📈 **Typical Range**: $10,000 - $10,000,000
- 🎯 **Factors**: Willfulness, cooperation, compliance program quality

**Criminal Penalties:**
- ⛓️ **Individual**: Up to 30 years imprisonment + $5,000,000 fine
- 🏢 **Corporate**: Up to $20,000,000 fine per violation

### 📊 **Recent Major OFAC Settlements**

**Notable Cases (2020-2024):**

**Standard Chartered Bank (2021):**
- 💸 **Settlement**: $18 million
- 🚫 **Violation**: Sanctions evasion related to Iran
- 📋 **Remediation**: Enhanced compliance monitoring

**Bittrex (2022):**
- 💸 **Settlement**: $24 million
- 🌐 **Violation**: Serving sanctioned jurisdictions through cryptocurrency platform
- ⚖️ **Impact**: First major crypto exchange OFAC settlement

### 🌍 **Secondary Sanctions Risk**

**🚨 Growing Concern**: Non-US entities face US sanctions for dealing with sanctioned parties

**Key Areas:**
- 🏦 **Banking**: Correspondent banking relationships
- 🛢️ **Energy**: Oil and gas transactions with sanctioned entities
- 💻 **Technology**: Software and hardware exports to restricted parties
- 🚢 **Shipping**: Vessel sanctions and maritime enforcement

### 🎯 **Best Practices for Import/Export Control Compliance**

**🏢 Comprehensive Compliance Framework:**

1. **📋 Classification**: Properly classify all products and technology
2. **🕵️ Screening**: Implement automated denied party screening
3. **📝 Licensing**: Obtain required licenses before transactions
4. **🎓 Training**: Regular employee education programs
5. **📊 Auditing**: Periodic compliance reviews and assessments
6. **🤝 Legal**: Engage qualified export control counsel
7. **🔄 Updates**: Monitor regulatory changes and enforcement trends

---",
                    'visual_elements' => [
                        'type' => 'text',
                        'title' => 'Export Control Risk Assessment Matrix',
                        'description' => 'Framework for assessing export control compliance risks',
                    ],
                    'learning_level' => 'expert',
                    'estimated_time' => '18 minutes',
                ]),
                'type' => 'text',
                'sort_order' => 5,
            ],

            // 6. Knowledge Check - All Levels
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## 🧠 Knowledge Check: Import/Export Controls and Transborder Data Flow

### Quick Assessment

Test your understanding of technology controls and data flow concepts:

**🎯 Question 1**: What are dual-use technologies and why are they controlled?

<details>
<summary>Click to reveal answer</summary>

**Answer:** Dual-use technologies can be used for both civilian (beneficial) and military (potentially harmful) purposes.

**Examples:**
- **Encryption**: Protects both online banking and terrorist communications
- **High-performance computers**: Used for weather forecasting and weapons simulation
- **GPS systems**: Enable navigation apps and precision-guided weapons

**Why controlled:** To prevent sensitive capabilities from reaching adversaries while allowing legitimate commerce.
</details>

---

**🎯 Question 2**: What is transborder data flow and why does it create challenges?

<details>
<summary>Click to reveal answer</summary>

**Answer:** Electronic transfer of data across political boundaries between countries or jurisdictions.

**Challenges:**
- **Legal conflicts**: Different laws about data ownership and usage
- **Privacy standards**: Varying protection requirements by country
- **Sovereignty**: Countries want control over data within their borders
- **Compliance**: Meeting multiple jurisdictional requirements simultaneously
</details>

---

**🎯 Question 3**: What is the difference between data residency, data sovereignty, and data localization?

<details>
<summary>Click to reveal answer</summary>

**Answer:** 
- **Data Residency**: Physical location where data is stored
- **Data Sovereignty**: Concept that data is subject to laws of the country where it's located
- **Data Localization**: Laws requiring certain data to remain within national borders

**Example:** A company may store EU citizen data in Germany (residency) under German/EU laws (sovereignty) because EU law requires it stays in the EU (localization).
</details>

---

### 🎓 Progressive Learning Path

**👶 Beginner Focus:**
- Understand what dual-use technologies are and why they matter
- Learn basic concepts of data sovereignty and residency
- Recognize when cross-border data transfers might be restricted

**🎯 Intermediate Focus:** 
- Explain the purpose of international agreements like Wassenaar
- Understand how transborder data flow affects global business
- Apply basic compliance considerations for technology exports

**🚀 Advanced Focus:**
- Analyze complex scenarios involving both technology exports and data flows
- Evaluate compliance strategies for multinational organizations
- Balance business needs with regulatory requirements across jurisdictions

---",
                    'visual_elements' => [
                        'type' => 'interactive_quiz',
                        'title' => 'Export Control Knowledge Assessment',
                        'description' => 'Self-assessment questions with detailed explanations',
                    ],
                    'learning_level' => 'all',
                    'estimated_time' => '10 minutes',
                ]),
                'type' => 'text',
                'sort_order' => 6,
            ],

            // 7. Summary and Key Takeaways - All Levels
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## 📚 Summary: Import/Export Controls and Transborder Data Flow Mastery

### 🎯 Key Learning Outcomes Achieved

By completing this topic, you have mastered:

✅ **Dual-Use Technology Understanding**
- What dual-use technologies are and why they require control
- Examples of technologies with both civilian and military applications
- The balance between legitimate commerce and security concerns

✅ **Export Control Framework Knowledge**
- The purpose and scope of international agreements like Wassenaar
- High-level understanding of U.S. export control regimes (EAR, ITAR, OFAC)
- How export controls affect cybersecurity professionals and organizations

✅ **Transborder Data Flow Concepts**
- Data sovereignty, residency, and localization principles
- Challenges in moving data across political boundaries
- Real-world examples of data flow restrictions (GDPR, Russia, China)

✅ **Global Compliance Awareness**
- How technology exports and data flows create legal complexities
- Business impact of international regulatory requirements
- Strategic considerations for multinational organizations

---

### 🎨 **Visual: Global Technology and Data Mastery Framework**

```
                    🏆 GLOBAL COMPLIANCE MASTERY
                              ↓
        ┌─────────────────────────────────────────────────┐
        │               CORE COMPETENCIES                 │
        │                                                 │
        │ 🔄 Dual-Use   │ 📡 Data Flow │ 🌍 Global    │ ⚖️ Compliance │
        │ Technology    │ Management  │ Awareness    │ Strategy     │
        └─────────────────────────────────────────────────┘
                              ↓
        ┌─────────────────────────────────────────────────┐
        │              PRACTICAL APPLICATIONS             │
        │                                                 │
        │ 🔐 Technology │ 🌐 Data      │ 🏢 Business  │ 🛡️ Risk       │
        │ Controls     │ Sovereignty  │ Operations   │ Management   │
        └─────────────────────────────────────────────────┘
```

---

### 💡 **Strategic Takeaways for CISSP Professionals**

**🎯 Technology Architecture Decisions:**
- Consider export control implications when selecting security tools
- Understand data residency requirements for cloud architecture choices
- Balance security needs with regulatory compliance across jurisdictions

**🏢 Organizational Risk Management:**
- Export controls and data flows create overlapping compliance challenges
- International operations require careful legal and technical planning
- Regular assessment of technology and data transfer practices is essential

**🌍 Global Business Enablement:**
- Understanding these concepts enables better international business support
- Proper compliance facilitates legitimate cross-border operations
- Knowledge of restrictions helps avoid costly violations and delays

---

### 📈 **Continuing Your Learning Journey**

**🎓 Next Steps:**
1. **Stay Informed**: Monitor changes in international trade and data regulations
2. **Practical Application**: Consider these factors in organizational planning
3. **Professional Development**: Develop expertise in international compliance
4. **Cross-Functional Collaboration**: Work with legal and business teams

**📚 Key Concepts to Remember:**
- Dual-use technologies serve both beneficial and harmful purposes
- Data crossing borders creates jurisdictional complexity
- International agreements exist to balance security and commerce
- Compliance requires understanding both technology and data implications

**🎯 Career Relevance:**
- Essential knowledge for roles involving international operations
- Important for cloud architecture and security tool selection decisions
- Valuable for understanding global regulatory landscape

---

### 🏁 **Mastery Checkpoint**

You have successfully completed **Domain 1, Lesson 4, Topic 3: Import/Export Controls and Transborder Data Flow**

**📊 Your Achievement:**
- ✅ Understanding of dual-use technology concepts and controls
- ✅ Knowledge of transborder data flow challenges and solutions
- ✅ Awareness of international compliance requirements
- ✅ Strategic insight into global technology and data management

**🎯 Ready for:** Advanced international compliance scenarios, global architecture decisions, and cross-border risk management challenges

---

**Next Topic:** Continue to **D1L4T4: Privacy Regulations** to explore data protection frameworks that complement these international trade and data flow concepts.

---',
                    'visual_elements' => [
                        'type' => 'text',
                        'title' => 'Export Control Mastery Achievement',
                        'description' => 'Summary of key competencies and practical applications achieved',
                    ],
                    'learning_level' => 'all',
                    'estimated_time' => '8 minutes',
                ]),
                'type' => 'text',
                'sort_order' => 7,
            ],
        ];

        // Create study note blocks with enhanced error handling
        foreach ($studyNoteBlocks as $blockData) {
            $this->createStudyNoteBlock($blockData, 'D1L4T3');
        }

        $this->command->info('✅ Successfully seeded Domain 1, Lesson 4, Topic 3: Import/Export Controls');
    }

    /**
     * Find topic ID by topic code
     */
    private function getTopicIdByCode(string $code): ?int
    {
        return DB::table('topics')->where('code', $code)->value('id');
    }

    /**
     * Create or get study note for topic with intelligent upsert
     */
    private function createStudyNote(int $topicId, string $title, string $description): string
    {
        $existingStudyNote = DB::table('study_notes')
            ->where('topic_id', $topicId)
            ->first();

        if ($existingStudyNote) {
            // Update existing study note
            DB::table('study_notes')
                ->where('study_note_id', $existingStudyNote->study_note_id)
                ->update([
                    'title' => $title,
                    'description' => $description,
                    'is_active' => true,
                    'updated_at' => now(),
                ]);

            return $existingStudyNote->study_note_id;
        }

        // Create new study note
        return DB::table('study_notes')->insertGetId([
            'topic_id' => $topicId,
            'title' => $title,
            'description' => $description,
            'content' => '', // Required field, will be populated by blocks
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ], 'study_note_id');
    }

    /**
     * Create study note block with intelligent upsert and enhanced error handling
     */
    private function createStudyNoteBlock(array $blockData, string $topicCode): void
    {
        try {
            $existingBlock = DB::table('study_note_blocks')
                ->where('study_note_id', $blockData['study_note_id'])
                ->where('sort_order', $blockData['sort_order'])
                ->first();

            $blockData['created_at'] = now();
            $blockData['updated_at'] = now();

            if ($existingBlock) {
                // Update existing block
                DB::table('study_note_blocks')
                    ->where('id', $existingBlock->id)
                    ->update($blockData);

                $this->command->info("  ↻ Updated block {$blockData['sort_order']} for {$topicCode}");
            } else {
                // Create new block
                DB::table('study_note_blocks')->insert($blockData);
                $this->command->info("  ✓ Created block {$blockData['sort_order']} for {$topicCode}");
            }
        } catch (\Exception $e) {
            $this->command->error("  ✗ Failed to create/update block {$blockData['sort_order']} for {$topicCode}: {$e->getMessage()}");
            throw $e;
        }
    }
}
