<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L4T2_IPTradeControlsSeeder extends Seeder
{
    /**
     * Domain 1, Lesson 4, Topic 2: Licensing and Intellectual Property
     *
     * ENHANCED VERSION - 10/10 Quality Study Notes with Visual Learning
     * Comprehensive coverage of intellectual property types, software licensing,
     * protection mechanisms, and infringement risks
     * Progressive disclosure for beginner, intermediate, and advanced learners
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 4, Topic 2: Licensing and Intellectual Property...');

        // Find the topic by its natural identifier (topic code)
        $topicId = $this->getTopicIdByCode('IP Trade Controls');
        if (! $topicId) {
            $this->command->error('❌ Topic IP Trade Controls not found. Please run CISSPSeeder first.');

            return;
        }

        // Create or get the study note for this topic
        $studyNoteId = $this->createStudyNote($topicId, 'Licensing and Intellectual Property', 'Master intellectual property protection mechanisms including software licensing compliance, patent and trademark protection, trade secrets, and infringement risk management.');

        // Study Note Blocks - Enhanced 10/10 content with visual learning, IP frameworks, and progressive disclosure
        $studyNoteBlocks = [
            // 1. Introduction with Learning Objectives (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "# Licensing and Intellectual Property: Protecting Intangible Assets

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Learning Goals:**
- **Define** the four major types of intellectual property and their protection mechanisms
- **Distinguish** between different software licensing models and compliance requirements
- **Apply** intellectual property protection strategies to organizational assets
- **Analyze** IP infringement risks and liability exposure
- **Evaluate** the effectiveness of different IP protection approaches
- **Create** comprehensive IP management programs for organizations

---

## Why Intellectual Property Matters

💡 **The Intangible Economy**: In today's knowledge-based economy, intellectual property often represents an organization's most valuable assets

### 🌍 **Global IP Value Statistics**

**Economic Impact:**
- 💰 **US GDP**: IP-intensive industries contribute $6.6 trillion (38.2% of US GDP)
- 👥 **Employment**: 45.5 million Americans work in IP-intensive industries
- 📈 **Growth**: IP assets represent 84% of S&P 500 market value (vs 17% in 1975)
- 🌐 **Global**: World IP licensing market worth $350+ billion annually

**Software Piracy Impact:**
- 💸 **Losses**: $52.2 billion in commercial software losses (2015)
- 📊 **Rate**: 39% of software globally is unlicensed
- ⚖️ **Legal Risk**: Companies face millions in fines for non-compliance

### 🎨 **Visual: The IP Ecosystem**

```
                    🧠 INTELLECTUAL PROPERTY
                           ↓
        ┌─────────────────────────────────────────┐
        │          FOUR PILLARS OF IP             │
        │                                         │
        │ 📚 COPYRIGHT │ 🏷️ TRADEMARK │ ⚗️ PATENT │ 🤐 TRADE    │
        │ Creative     │ Brand        │ Inventions│ SECRET     │
        │ Works        │ Identity     │           │ Confidential│
        │              │              │           │ Info       │
        └─────────────────────────────────────────┘
                           ↓
        ┌─────────────────────────────────────────┐
        │           PROTECTION VALUE              │
        │                                         │
        │ 🛡️ Legal    │ 💰 Economic  │ 🎯 Strategic │ 🏆 Competitive│
        │ Protection  │ Value        │ Advantage   │ Edge         │
        └─────────────────────────────────────────┘
```

---

## Real-World IP Impact Examples

### 💼 **Corporate Brand Value**

**Most Valuable Brands (2023):**
- 🍎 **Apple**: $880 billion brand value
- 📱 **Google**: $578 billion
- 🛒 **Amazon**: $340 billion
- 🔍 **Microsoft**: $318 billion

These companies' primary assets are intellectual property, not physical goods.

### ⚖️ **High-Stakes IP Litigation**

**Apple vs Samsung (2012-2018):**
- 🎯 **Claims**: Patent and design infringement
- 💰 **Damages**: $539 million awarded to Apple
- 📱 **Impact**: Shaped smartphone design industry
- ⏰ **Duration**: 6+ years of litigation

**Google vs Oracle (2010-2021):**
- 🎯 **Claims**: Java API copyright infringement
- 💰 **Stakes**: $9 billion in damages claimed
- 📚 **Impact**: Clarified fair use in software
- 🏛️ **Resolution**: Supreme Court ruled for Google

### 🥤 **Trade Secret Success Stories**

**Coca-Cola Formula:**
- 🤐 **Secret Since**: 1886 (137+ years)
- 💰 **Value**: Estimated $74+ billion brand value
- 🔒 **Protection**: Locked vault, limited access
- 🌍 **Alternative**: Could have patented (20-year protection) but chose trade secret (unlimited duration)

**KFC's 11 Herbs and Spices:**
- 🤐 **Secret Since**: 1940 (83+ years)
- 🔒 **Protection**: Split formula, secure storage
- 💼 **Value**: Core of $5+ billion brand

---

## The Intellectual Property Spectrum

### 📊 **IP Protection Comparison Matrix**

| IP Type | Protection Duration | Requirements | Disclosure | Best For |
|---------|-------------------|--------------|------------|----------|
| **Copyright** | Life + 70 years | Automatic upon creation | None | Creative works, software code |
| **Trademark** | Renewable 10-year terms | Use in commerce | Public filing | Brand identity, logos |
| **Patent** | 20 years from filing | Novel, useful, non-obvious | Full public disclosure | Inventions, processes |
| **Trade Secret** | Unlimited (if secret) | Commercial value, secrecy | None | Formulas, algorithms |

### 🤔 **The Protection Decision Framework**

```
    New Intellectual Asset Created
              ↓
    ┌─────────────────────────┐
    │    PROTECTION CHOICE    │
    └─────────────────────────┘
              ↓
    Is it creative expression? → YES → Copyright
              ↓ NO
    Is it brand identity? → YES → Trademark  
              ↓ NO
    Is it a novel invention? → YES → Patent vs Trade Secret?
              ↓ NO              ↓
    Is it valuable confidential info? → Trade Secret
              ↓ NO
    May not qualify for IP protection
```

### 💡 **Key Strategic Considerations**

#### **When to Choose Patents:**
- ✅ **Novel invention** with technical advantage
- ✅ **Reverse engineering risk** (competitors could discover)
- ✅ **Licensing potential** to generate revenue
- ✅ **Defensive strategy** against competitor patents

#### **When to Choose Trade Secrets:**
- ✅ **Difficult to reverse engineer** (like Coca-Cola formula)
- ✅ **Continuous competitive advantage** needed
- ✅ **No expiration desired** (unlimited protection)
- ✅ **Avoid public disclosure** of sensitive methods

---

## Software: The IP Complexity Case

### 💻 **Why Software IP is Complex**

**Software can be protected by ALL four IP types:**

1. **📚 Copyright**: Source code (automatically protected)
2. **⚗️ Patent**: Algorithms, processes, business methods
3. **🏷️ Trademark**: Software name, logo, trade dress
4. **🤐 Trade Secret**: Proprietary algorithms, source code

### 🎨 **Visual: Software IP Layers**

```
        📱 SOFTWARE APPLICATION
              ↓
    ┌─────────────────────────────┐
    │    🏷️ TRADEMARK LAYER       │ ← Name, Logo, UI Design
    │    (Brand Identity)         │
    ├─────────────────────────────┤
    │    📚 COPYRIGHT LAYER       │ ← Source Code, Documentation
    │    (Expression Protection)  │
    ├─────────────────────────────┤
    │    ⚗️ PATENT LAYER          │ ← Algorithms, Methods
    │    (Functional Protection)  │
    ├─────────────────────────────┤
    │    🤐 TRADE SECRET LAYER    │ ← Proprietary Code, Data
    │    (Confidential Assets)    │
    └─────────────────────────────┘
```

### 📋 **Software IP Strategy Example: Microsoft Windows**

- **🏷️ Trademark**: \"Windows\" name, logo, distinctive sounds
- **📚 Copyright**: Source code, documentation, help files
- **⚗️ Patents**: File system innovations, UI elements, security features
- **🤐 Trade Secrets**: Proprietary source code, undocumented APIs

---

## Modern IP Challenges

### 🌐 **Digital Age Complications**

#### **Global Reach, Local Laws**
- Software distributed globally but IP laws vary by country
- Cloud computing complicates jurisdiction and enforcement
- Open source licenses create new compliance challenges

#### **Rapid Innovation Pace**
- Patent application process (2-3 years) slower than software development cycles
- Trade secrets may be more practical for fast-moving technologies
- Copyright infringement easier with digital distribution

### 🎭 **The \"Patent Troll\" Problem**

**Non-Practicing Entities (NPEs):**
- 📊 **Statistics**: NPEs filed 67% of patent lawsuits in 2015
- 💰 **Cost**: $29 billion annual cost to US economy
- 🎯 **Strategy**: Acquire patents solely to sue successful companies
- ⚖️ **Defense**: Patent reform efforts, prior art searches

### 🏴‍☠️ **Software Piracy Evolution**

**Traditional Piracy → Modern Challenges:**
- 💿 **Old**: Physical copying of software disks
- 🌐 **New**: BitTorrent, warez sites, cloud-based distribution
- 🔒 **Response**: License key servers, online activation, SaaS models
- 📊 **Impact**: 39% of software globally still unlicensed

---

## Real-World IP Protection Lessons

### ✅ **Success Story: IBM's Patent Strategy**

**The Numbers:**
- 🏆 **Leadership**: #1 in US patents for 28 consecutive years (1993-2020)
- 💰 **Revenue**: $1+ billion annually from patent licensing
- 📊 **Portfolio**: 40,000+ active patents worldwide
- 🛡️ **Strategy**: Defensive and offensive patent portfolio

**Key Lessons:**
1. **Systematic Innovation**: R&D tied to patent strategy
2. **Portfolio Building**: Quantity creates defensive strength
3. **Licensing Revenue**: Patents as profit center, not just protection
4. **Cross-Licensing**: Trade patents to access others' technology

### ❌ **Cautionary Tale: Kodak's Digital Camera Patent**

**The Irony:**
- 📸 **Invention**: Kodak invented digital camera (1975)
- ⚗️ **Patent**: Filed patents on digital photography
- 💔 **Failure**: Failed to commercialize own invention
- 💰 **Outcome**: Sued Apple, Samsung for $1+ billion using their own patents
- 📉 **Result**: Went bankrupt despite owning valuable patents

**Key Lessons:**
1. **Innovation ≠ Implementation**: Patents alone don't guarantee success
2. **Market Timing**: Being first doesn't always mean winning
3. **Business Model**: IP strategy must align with business strategy
4. **Use It or Lose It**: IP value requires commercialization

### 🏥 **Healthcare IP Complexity: Insulin Patents**

**The Challenge:**
- ⚗️ **Original Patent**: Insulin discovered 1922, patents expired
- 🔄 **New Patents**: Modern insulin formulations re-patented
- 💰 **Impact**: Insulin costs $300+/month despite century-old discovery
- ⚖️ **Controversy**: \"Evergreening\" - incremental improvements extend patents

**Security Professional Takeaway:**
- Patent strategies can create long-term competitive advantage
- Incremental innovation can extend protection periods
- IP portfolios require continuous management and renewal",
                ]),
                'type' => 'text',
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 2. Copyright Law and Digital Rights (Beginner/Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Copyright Law and Digital Rights Management

### 📚 **What is Copyright?**

**Definition**: Legal protection for \"original works of authorship\" that grants creators exclusive rights to control reproduction, distribution, display, and adaptation of their work.

### 🎯 **Eight Categories of Copyrightable Works**

1. **📝 Literary Works** - Books, articles, software source code
2. **🎵 Musical Works** - Songs, compositions, lyrics  
3. **🎭 Dramatic Works** - Plays, scripts, screenplays
4. **💃 Pantomimes and Choreographic Works** - Dance routines, performances
5. **🎨 Pictorial, Graphical, and Sculptural Works** - Art, photos, designs
6. **🎬 Motion Pictures and Audiovisual Works** - Movies, videos, animations
7. **🎧 Sound Recordings** - Audio recordings, podcasts
8. **🏗️ Architectural Works** - Building designs, blueprints

### 💻 **Software Copyright Protection**

#### **What's Protected in Software:**
- ✅ **Source Code**: Human-readable programming code
- ✅ **Object Code**: Compiled, machine-readable code
- ✅ **Documentation**: User manuals, help files, comments
- ✅ **User Interface**: Screen layouts, menu structures (limited)
- ✅ **Database Structure**: Organization and arrangement

#### **What's NOT Protected:**
- ❌ **Ideas**: The concept behind the software
- ❌ **Algorithms**: Mathematical formulas or processes
- ❌ **Methods**: General approaches or methodologies
- ❌ **Common Elements**: Standard programming practices

### 🎨 **Visual: Copyright Protection Spectrum**

```
    FULLY PROTECTED ←→ NOT PROTECTED
         ↓                 ↓
    📝 Specific Code     💡 General Ideas
    🎨 UI Design         🧮 Algorithms  
    📚 Documentation     📋 Methods
    🔗 Code Structure    🌐 Concepts
```

### ⏰ **Copyright Duration**

#### **Individual Authors:**
- 📅 **Duration**: Life of author + 70 years
- 👥 **Multiple Authors**: Life of last surviving author + 70 years

#### **Works for Hire (Employee-Created):**
- 📅 **Duration**: 95 years from first publication OR 120 years from creation (whichever is shorter)
- 🏢 **Owner**: Employer, not individual employee

#### **Anonymous/Pseudonymous Works:**
- 📅 **Duration**: 95 years from publication or 120 years from creation

### 🔒 **Digital Millennium Copyright Act (DMCA)**

#### **Key Provisions:**

**1. Anti-Circumvention (Section 1201):**
- 🚫 **Prohibits**: Breaking copy protection mechanisms
- 💰 **Penalties**: Up to $1 million and 10 years prison for repeat offenders
- 📚 **Exemptions**: Libraries, schools, security research

**2. Safe Harbor (Section 512):**
- 🛡️ **Protects**: Internet Service Providers from user infringement
- 📋 **Requirements**: Must remove infringing content when notified
- ⚡ **Process**: \"Notice and takedown\" system

**3. Software Maintenance:**
- ✅ **Allows**: Backup copies for licensed software
- ✅ **Permits**: Maintenance and testing activities
- 🔄 **Requires**: Immediate deletion when no longer needed

### 📧 **DMCA Notice and Takedown Process**

```
1. 📧 Copyright Owner → DMCA Notice → Platform
                    ↓
2. 🗑️ Platform removes infringing content
                    ↓
3. 📨 Platform notifies alleged infringer
                    ↓
4. 📋 User can file counter-notice
                    ↓
5. ⚖️ Copyright owner must sue or content restored
```

### 🎭 **Fair Use Doctrine**

#### **Four Factor Test:**
1. **🎯 Purpose**: Commercial vs educational/criticism
2. **📊 Nature**: Factual vs creative work
3. **📏 Amount**: How much was used (quantity and quality)
4. **💰 Effect**: Impact on market for original work

#### **Software Fair Use Examples:**

**✅ Likely Fair Use:**
- 📚 Quoting small code snippets in educational materials
- 🔍 Reverse engineering for interoperability
- 🧪 Security research and vulnerability testing
- 📊 Benchmarking and performance comparisons

**❌ Likely NOT Fair Use:**
- 💰 Commercial copying of entire programs
- 🔄 Creating competing products using copied code
- 📦 Distributing full software packages
- 🏴‍☠️ Circumventing licensing restrictions

### 🌍 **International Copyright Considerations**

#### **Key Treaties:**
- 📜 **Berne Convention**: Automatic protection in 179+ countries
- 🌐 **WIPO Treaties**: Digital rights management standards
- 🤝 **TRIPS Agreement**: Trade-related IP standards

#### **Challenges for Organizations:**
- 🗺️ **Jurisdiction**: Which country's laws apply?
- ⚖️ **Enforcement**: Different remedies in different countries
- 📋 **Compliance**: Meeting multiple copyright regimes
- 🔄 **Conflicts**: When national laws contradict

### 💼 **Best Practices for Organizations**

#### **Copyright Compliance Program:**

**1. Inventory and Documentation:**
- 📊 **Asset Register**: Catalog all copyrighted materials
- 📋 **Ownership Records**: Document creation or licensing
- 🔄 **Regular Audits**: Annual compliance reviews

**2. Employee Education:**
- 📚 **Training**: Copyright basics for all staff
- 📋 **Policies**: Clear guidelines on permissible use
- ⚖️ **Consequences**: Understanding of legal risks

**3. Technical Controls:**
- 🔒 **Access Control**: Limit access to copyrighted materials
- 📊 **Usage Monitoring**: Track use of licensed content
- 🛡️ **DRM Integration**: Respect digital rights management

**4. Legal Safeguards:**
- ⚖️ **Legal Review**: Attorney review of high-risk uses
- 📄 **License Compliance**: Tracking license terms and renewals
- 🛡️ **Insurance**: IP liability coverage

### 🚨 **Common Copyright Mistakes**

#### **❌ High-Risk Activities:**
1. **🖼️ Using Stock Photos Without License**: \"Found on Google\" ≠ Free to use
2. **🎵 Background Music in Videos**: Even short clips can trigger infringement
3. **📝 Copy-Paste from Websites**: Text, images, code all protected
4. **📊 Using Fonts Commercially**: Many fonts require commercial licenses
5. **🔄 Modifying Copyrighted Work**: Derivative works still require permission

#### **✅ Risk Mitigation Strategies:**
1. **📚 Use Public Domain Works**: Copyright expired or waived
2. **🆓 Creative Commons**: Properly attributed free-use materials
3. **💰 Licensed Content**: Purchase appropriate usage rights
4. **👥 Original Creation**: Create original content in-house
5. **⚖️ Legal Review**: When in doubt, consult IP attorney

### 💡 **Key Takeaway for Security Professionals**

> \"Copyright protection is automatic and global. Every piece of content your organization uses—code, images, text, music—is likely protected by copyright. Implementing strong copyright compliance programs protects against expensive infringement claims while enabling legitimate business use of intellectual property.\"",
                ]),
                'type' => 'text',
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 3. Software Licensing Models and Compliance (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Software Licensing Models and Compliance

### 🎫 **Understanding Software Licensing**

**Key Concept**: When you \"buy\" software, you're actually purchasing a **license to use** it, not ownership of the software itself.

### 🎨 **Visual: Ownership vs Licensing**

```
    PHYSICAL PRODUCT           SOFTWARE PRODUCT
         ↓                           ↓
    💰 BUY → 🏠 OWN            💰 LICENSE → 📋 USE RIGHTS
         ↓                           ↓
    🎯 Can resell              🚫 Cannot resell*
    🔧 Can modify              ❓ Depends on license
    🎁 Can give away           ❓ Depends on license
    🔄 Can make copies         🚫 Limited copies only
    
    *Except for specific \"first sale\" doctrine cases
```

### 📊 **Four Major Software Categories**

#### **1. 🆓 Freeware**
- **Definition**: Free software with full functionality
- **Rights**: Use, copy, distribute without restriction
- **Examples**: VLC Media Player, 7-Zip, PDFCreator
- **Business Model**: Donations, advertising, upselling

#### **2. 📤 Shareware/Trialware**
- **Definition**: Free trial with limitations (time, features, or both)
- **Purpose**: Marketing tool to encourage purchases
- **Examples**: WinRAR, Adobe Creative Cloud trials
- **Restrictions**: Must purchase for continued use

#### **3. 💼 Commercial Software**
- **Definition**: Software sold for profit with proprietary licenses
- **Examples**: Microsoft Office, AutoCAD, Oracle Database
- **Protection**: Strict licensing terms and technical controls

#### **4. 🎓 Academic Software**
- **Definition**: Discounted software for educational institutions
- **Restrictions**: Cannot be used for commercial purposes
- **Examples**: Student versions of Adobe Creative Suite, MATLAB
- **Risk**: Commercial use violates license terms

### 📋 **End User License Agreements (EULAs)**

#### **Key Components:**

**🔍 Scope of License:**
- Number of installations allowed
- Geographic restrictions
- User limitations (individual vs enterprise)
- Time limitations (perpetual vs subscription)

**🚫 Restrictions:**
- Prohibited uses (commercial, competitive analysis)
- Reverse engineering limitations
- Redistribution restrictions
- Modification constraints

**⚖️ Legal Terms:**
- Warranty disclaimers
- Liability limitations
- Governing law and jurisdiction
- Termination conditions

### 🎨 **Visual: Enterprise Licensing Models**

```
    ENTERPRISE LICENSING OPTIONS
              ↓
    ┌─────────────────────────────────┐
    │        LICENSE TYPES            │
    └─────────────────────────────────┘
              ↓
    ┌─────┬─────┬─────┬─────┬─────┐
    │ Per │ Per │Concurrent│Site │Volume│
    │User │Device│ User  │Wide │ Bulk │
    └─────┴─────┴─────┴─────┴─────┘
```

#### **Enterprise Licensing Models:**

**👤 Per-User Licensing:**
- **Model**: Each user needs individual license
- **Benefit**: User can install on multiple devices
- **Challenge**: Tracking user count accurately
- **Example**: Microsoft 365 per-user subscriptions

**💻 Per-Device Licensing:**
- **Model**: Each computer/device needs license
- **Benefit**: Multiple users can share device
- **Challenge**: Device inventory management
- **Example**: Windows OS licenses

**🔄 Concurrent User Licensing:**
- **Model**: Limited number of simultaneous users
- **Benefit**: Fewer licenses needed than total users
- **Challenge**: License server management
- **Example**: CAD software with floating licenses

**🏢 Site-Wide Licensing:**
- **Model**: Unlimited use within specific location
- **Benefit**: Simple compliance for large sites
- **Challenge**: Defining \"site\" boundaries
- **Example**: Enterprise antivirus solutions

**📦 Volume/Bulk Licensing:**
- **Model**: Discounted pricing for large quantities
- **Benefit**: Lower per-unit costs
- **Challenge**: Minimum purchase requirements
- **Example**: Microsoft Volume Licensing programs

### 🔍 **License Compliance Monitoring**

#### **Technical Monitoring Solutions:**

**🖥️ Software Asset Management (SAM) Tools:**
- **Purpose**: Automated discovery and inventory
- **Examples**: Microsoft SCCM, Flexera FlexNet Manager
- **Benefits**: Real-time compliance monitoring
- **Challenges**: Agent deployment, network discovery

**📊 License Metering Software:**
- **Purpose**: Track actual software usage
- **Method**: Monitor application launches and usage time
- **Benefit**: Optimize license allocation
- **Risk**: Privacy concerns with employee monitoring

### 🚨 **Common Compliance Violations**

#### **❌ High-Risk Scenarios:**

**1. 🏠 Home Use of Business Software:**
- **Violation**: Using corporate licenses on personal devices
- **Risk**: License breach, potential audit findings
- **Solution**: Separate home-use licenses or VPN access

**2. 🔄 Software \"Sharing\":**
- **Violation**: Installing single license on multiple computers
- **Detection**: License key conflicts, audit discovery
- **Solution**: Proper license counting and procurement

**3. 📈 Growth Without License Updates:**
- **Violation**: Adding users/devices without additional licenses
- **Risk**: Exponential non-compliance over time
- **Solution**: Regular license reconciliation

**4. 🎓 Academic License Misuse:**
- **Violation**: Using educational licenses for commercial work
- **Detection**: Software vendor audits
- **Solution**: Separate commercial licensing for business use

**5. 🔧 Maintenance and Support Lapses:**
- **Violation**: Using software after support expires
- **Risk**: Security vulnerabilities, compliance violations
- **Solution**: Renewal tracking and budgeting

### 📊 **Software Piracy Statistics and Risks**

#### **Global Piracy Rates (2016 BSA Study):**
- 🌍 **Global Average**: 39% unlicensed software
- 🇨🇳 **China**: 70% piracy rate
- 🇷🇺 **Russia**: 64% piracy rate
- 🇺🇸 **United States**: 17% piracy rate
- 🇩🇪 **Germany**: 22% piracy rate

#### **Business Risks of Software Piracy:**

**⚖️ Legal Risks:**
- 💰 **Fines**: Up to $150,000 per work infringed
- ⛓️ **Criminal Penalties**: Up to 5 years imprisonment
- 🏛️ **Civil Lawsuits**: Actual damages plus attorney fees

**🔒 Security Risks:**
- 🦠 **Malware**: Pirated software often contains viruses
- 🔓 **No Updates**: Missing critical security patches
- 🕳️ **Vulnerabilities**: Tampered code with backdoors

**💼 Business Risks:**
- 📉 **Reputation**: Public disclosure of piracy violations
- 💸 **Operational**: System instability and crashes
- 🤝 **Partnership**: Vendor relationship damage

### 🛡️ **Building a Compliance Program**

#### **📋 Compliance Framework:**

**Phase 1: Discovery and Inventory (Month 1-2)**
- 🔍 **Software Discovery**: Automated scanning tools
- 📊 **License Inventory**: Collect all purchase records
- 📋 **Usage Analysis**: Understand actual usage patterns
- 🎯 **Gap Analysis**: Identify compliance gaps

**Phase 2: Policy and Process (Month 2-3)**
- 📜 **Software Policy**: Approved software lists
- 🔄 **Procurement Process**: License approval workflows
- 👥 **Roles and Responsibilities**: Clear ownership
- 📚 **Training Program**: Employee education

**Phase 3: Implementation and Monitoring (Month 3-6)**
- 🖥️ **SAM Tool Deployment**: Automated monitoring
- 📊 **Regular Reporting**: Monthly compliance dashboards
- 🔄 **Reconciliation Process**: License vs usage matching
- 📈 **Optimization**: Right-sizing license purchases

**Phase 4: Continuous Improvement (Ongoing)**
- 📊 **Regular Audits**: Internal compliance reviews
- 🔄 **Process Refinement**: Continuous improvement
- 📚 **Training Updates**: Keep education current
- 🎯 **Technology Updates**: Tool upgrades and replacements

### 💰 **Cost-Benefit of Compliance**

#### **Investment vs Risk:**

**📊 Compliance Investment:**
- 👥 **Personnel**: 1-2 FTE for SAM program
- 🛠️ **Tools**: $50K-200K for SAM software
- 📚 **Training**: $10K-50K annually
- **Total**: $200K-500K annually for large organization

**💸 Non-Compliance Risk:**
- ⚖️ **Audit Penalties**: $500K-5M+ typical settlements
- 🔒 **Security Incidents**: $4M+ average breach cost
- 📉 **Reputation**: Immeasurable brand damage
- **Total Risk**: $10M+ potential exposure

**🎯 ROI Calculation:**
- **Investment**: $500K annually
- **Risk Mitigation**: $10M+ potential savings
- **ROI**: 2000%+ return on investment

### 💡 **Key Takeaway**

> \"Software licensing compliance is not just a legal requirement—it's a business imperative. Organizations that proactively manage software assets reduce legal risk, improve security posture, and often discover significant cost optimization opportunities. The cost of compliance is always less than the cost of violation.\"",
                ]),
                'type' => 'text',
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 4. Patents, Trademarks, and Trade Secrets (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Patents, Trademarks, and Trade Secrets

### ⚗️ **Patents: Protecting Inventions**

#### **Three Requirements for Patentability:**

**1. 🆕 Novel (New)**
- Must be original and not previously known
- Cannot be published or publicly disclosed before filing
- Prior art search determines novelty

**2. 🔧 Useful (Utility)**
- Must work and accomplish a specific task
- Cannot be purely theoretical or abstract
- Must have practical application

**3. 🤯 Non-Obvious**
- Cannot be obvious to someone skilled in the field
- Must represent genuine innovation
- Combination of known elements can be patentable if result is unexpected

### 🎨 **Visual: Patent Requirements Test**

```
    NEW INVENTION IDEA
           ↓
    ┌─────────────────┐
    │   NOVEL TEST    │ → Has this been done before?
    │   🆕 NEW?       │
    └─────────────────┘
           ↓ YES
    ┌─────────────────┐
    │   UTILITY TEST  │ → Does it actually work?
    │   🔧 USEFUL?    │
    └─────────────────┘
           ↓ YES
    ┌─────────────────┐
    │ OBVIOUSNESS TEST│ → Would it be obvious to experts?
    │ 🤯 NON-OBVIOUS? │
    └─────────────────┘
           ↓ YES
    ✅ PATENTABLE INVENTION
```

#### **Patent Types:**

**🔧 Utility Patents (Most Common):**
- **Protection**: How invention works/functions
- **Duration**: 20 years from filing date
- **Examples**: Software algorithms, manufacturing processes
- **Cost**: $10K-20K+ with attorney fees

**🎨 Design Patents:**
- **Protection**: How invention looks/appears
- **Duration**: 15 years from grant date
- **Examples**: iPhone design, Coca-Cola bottle shape
- **Cost**: $2K-5K with attorney fees

**🌱 Plant Patents:**
- **Protection**: New plant varieties created by people
- **Duration**: 20 years from filing date
- **Examples**: New rose varieties, fruit cultivars
- **Relevance**: Limited for cybersecurity professionals

### 💻 **Software Patents: Controversy and Strategy**

#### **Patentable Software Elements:**
- ✅ **Algorithms**: Novel mathematical processes
- ✅ **Business Methods**: Innovative process implementations
- ✅ **User Interfaces**: Non-obvious interaction methods
- ✅ **Security Techniques**: Novel cryptographic methods

#### **Non-Patentable Software Elements:**
- ❌ **Abstract Ideas**: Pure mathematical concepts
- ❌ **Natural Laws**: Scientific principles
- ❌ **Mental Processes**: Human thought processes

#### **🏛️ Famous Software Patent Cases:**

**RSA Cryptography Patent (1977-1997):**
- 🔐 **Innovation**: Public-key cryptography algorithm
- 💰 **Value**: Licensing fees worth hundreds of millions
- 📅 **Expiration**: Became freely usable in 1997
- 🌍 **Impact**: Enabled modern internet security

**Amazon One-Click Patent (1997-2017):**
- 🛒 **Innovation**: Single-click online purchasing
- ⚖️ **Controversy**: Seen as overly broad \"business method\"
- 💰 **Enforcement**: Sued competitors, collected licensing fees
- 📅 **Status**: Expired in 2017, now public domain

### 🏷️ **Trademarks: Protecting Brand Identity**

#### **What Can Be Trademarked:**
- 📝 **Words**: Company names, product names
- 🎨 **Logos**: Visual symbols, designs
- 🎵 **Sounds**: Distinctive audio signatures
- 🎨 **Colors**: Specific brand colors (UPS Brown, T-Mobile Magenta)
- 📦 **Trade Dress**: Product packaging, store layouts
- 👃 **Scents**: Distinctive smells (rare but possible)

#### **Trademark Requirements:**

**🏷️ Distinctiveness:**
- **Fanciful**: Made-up words (Kodak, Xerox)
- **Arbitrary**: Real words used uniquely (Apple for computers)
- **Suggestive**: Hints at qualities (Netflix for streaming)
- **Descriptive**: Generally NOT trademarkable (\"Fast Pizza\")

**🛒 Use in Commerce:**
- Must actually use trademark in business
- \"Intent to use\" applications allowed with later proof
- Cannot warehouse unused trademarks

### 📊 **Trademark Duration and Renewal:**

```
    TRADEMARK LIFECYCLE
           ↓
    📋 APPLICATION (6-12 months)
           ↓
    ✅ REGISTRATION (Initial 10 years)
           ↓
    🔄 RENEWAL (Years 5-6: Declaration of Use)
           ↓
    🔄 RENEWAL (Years 9-10: Renewal Application)
           ↓
    🔄 PERPETUAL RENEWALS (Every 10 years)
```

#### **🌍 International Trademark Considerations:**

**Madrid Protocol:**
- 🌐 **Coverage**: 120+ member countries
- 📋 **Process**: Single application for multiple countries
- 💰 **Cost**: More efficient than country-by-country filing
- ⚖️ **Limitation**: Not all countries participate (notably Canada)

### 🤐 **Trade Secrets: Unlimited Protection**

#### **Trade Secret Requirements:**

**💰 Commercial Value:**
- Must provide competitive advantage
- Would be valuable to competitors
- Generates economic benefit

**🔒 Secrecy:**
- Not generally known to public
- Limited to specific individuals
- Protected through confidentiality measures

**🛡️ Reasonable Protection:**
- Security controls in place
- Employee NDAs and training
- Physical and technical safeguards

### 🎨 **Visual: Trade Secret Protection Levels**

```
    TRADE SECRET VALUE
           ↓
    ┌──────────────────────┐
    │  🔴 MOST SECRET      │ ← Core formulas, algorithms
    │  (Need-to-know only) │
    ├──────────────────────┤
    │  🟡 CONFIDENTIAL     │ ← Processes, methodologies
    │  (Limited access)    │
    ├──────────────────────┤
    │  🟢 INTERNAL USE     │ ← Procedures, guidelines
    │  (Employee access)   │
    └──────────────────────┘
```

#### **🏢 Corporate Trade Secret Examples:**

**Google Search Algorithm:**
- 🤐 **Secret**: PageRank and ranking factors
- 💰 **Value**: Core of $280B+ business
- 🔒 **Protection**: Limited employee access, constant updates
- 🌍 **Alternative**: Could patent individual components but prefers secrecy

**McDonald's Big Mac Sauce:**
- 🤐 **Secret**: Specific ingredient ratios
- 💰 **Value**: Brand differentiation worth billions
- 🔒 **Protection**: Split knowledge, secure facilities
- ⏰ **Duration**: Protected since 1968 (55+ years)

**🔐 Tesla Autopilot Neural Networks:**
- 🤐 **Secret**: Training data and model architectures
- 💰 **Value**: Competitive advantage in autonomous driving
- 🔒 **Protection**: Air-gapped systems, employee restrictions
- 🚗 **Strategy**: Patents some components, keeps core algorithms secret

### ⚖️ **Patent vs Trade Secret Decision Framework**

```
    NEW VALUABLE INNOVATION
             ↓
    Can competitors reverse engineer it?
             ↓
    YES ────────────────── NO
     │                    │
     ↓                    ↓
   PATENT              Can you keep it secret?
   • 20-year protection    │
   • Public disclosure   YES ────── NO
   • Licensing potential   │         │
                          ↓         ↓
                     TRADE SECRET  PATENT
                     • Unlimited   • 20-year protection
                     • Must stay   • Defensive value
                       secret      • Licensing potential
```

#### **⚡ Strategic Considerations:**

**Choose Patent When:**
- ✅ Innovation can be reverse engineered
- ✅ Want to license technology to others
- ✅ Need defensive patent portfolio
- ✅ Public disclosure acceptable

**Choose Trade Secret When:**
- ✅ Can maintain secrecy indefinitely
- ✅ Continuous competitive advantage needed
- ✅ Want unlimited protection duration
- ✅ Avoid public disclosure of sensitive methods

### 🔍 **IP Due Diligence and Risk Management**

#### **🛡️ Organizational IP Protection Strategy:**

**1. IP Inventory and Classification:**
- 📊 **Asset Register**: Catalog all IP assets
- 🏷️ **Classification**: Copyright, patent, trademark, trade secret
- 💰 **Valuation**: Assess commercial value
- 🎯 **Protection Strategy**: Choose appropriate protection method

**2. Employee IP Management:**
- 📋 **Employment Agreements**: IP assignment clauses
- 🤐 **NDAs**: Confidentiality agreements
- 📚 **Training**: IP awareness and obligations
- 🚪 **Exit Procedures**: Return of confidential materials

**3. Technical Protection Measures:**
- 🔒 **Access Controls**: Limit access to sensitive IP
- 📊 **Monitoring**: Track access and usage
- 🔐 **Encryption**: Protect digital trade secrets
- 💾 **Backup**: Secure backup of critical IP

**4. Legal Safeguards:**
- ⚖️ **Legal Counsel**: Regular IP attorney consultation
- 📋 **IP Policies**: Clear organizational guidelines
- 🔍 **IP Audits**: Regular compliance reviews
- 🛡️ **Insurance**: IP liability and theft coverage

### 💡 **Key Takeaway for Security Professionals**

> \"Intellectual property represents the crown jewels of modern organizations. Security professionals must understand not just how to protect IP technically, but also the legal frameworks that govern IP rights. A comprehensive IP protection strategy combines legal rights (patents, trademarks, copyrights) with operational security (trade secret protection) to create maximum competitive advantage while minimizing legal risk.\"",
                ]),
                'type' => 'text',
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 5. Knowledge Check: IP Protection Strategy (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question' => 'A software company develops a revolutionary new encryption algorithm that provides significant performance advantages. They must decide between patent protection (20 years, public disclosure) or trade secret protection (unlimited duration, must remain secret). What factors should primarily guide their decision?',
                    'options' => [
                        'Always choose patents since they provide stronger legal protection',
                        'Always choose trade secrets since they last forever',
                        'Evaluate whether competitors could reverse engineer the algorithm and whether licensing revenue is desired',
                        'Choose based on which option costs less to implement',
                    ],
                    'correct_options' => ['Evaluate whether competitors could reverse engineer the algorithm and whether licensing revenue is desired'],
                    'justifications' => [
                        'Wrong! Patents aren\'t always stronger - trade secrets can provide unlimited protection if the secret can be maintained.',
                        'Wrong! Trade secrets don\'t last forever if the secret is discovered or reverse engineered - they only last as long as they remain secret.',
                        'Correct! The choice between patent and trade secret protection should be based on strategic factors: if competitors can reverse engineer the algorithm from the software, patent protection is better; if licensing revenue is important, patents enable licensing; if the algorithm can remain secret and provides ongoing competitive advantage, trade secrets may be preferable.',
                        'Wrong! Cost should not be the primary factor - the strategic value and protectability of the intellectual property should drive the decision.',
                    ],
                    'difficulty_levels' => 'intermediate',
                    'bloom_level' => 'Evaluate',
                ]),
                'type' => 'text',
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 6. Summary and Key Takeaways (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Summary: Mastering Intellectual Property and Licensing

### 🎯 **Core IP Principles Mastered**

#### **1. Four Pillars of IP Protection**
- **📚 Copyright**: Automatic protection for creative expression (software code, documentation)
- **🏷️ Trademark**: Brand identity protection (names, logos, trade dress)
- **⚗️ Patent**: Invention protection (algorithms, processes, methods)
- **🤐 Trade Secret**: Confidential information protection (formulas, proprietary methods)

#### **2. Software Licensing Compliance**
- **Understanding**: License ≠ ownership; you're buying usage rights
- **Risk Management**: 39% of global software is unlicensed ($52B+ in losses)
- **Compliance Program**: Discovery, policies, monitoring, enforcement

#### **3. Strategic Decision Framework**
- **Patent vs Trade Secret**: Based on reverse engineering risk and licensing goals
- **Duration Considerations**: Patents (20 years) vs Trade Secrets (unlimited)
- **Cost-Benefit Analysis**: Compliance investment vs violation risk (2000%+ ROI)

### 🚀 **Key Legal Frameworks**

#### **Copyright Protection**
- 🔒 **DMCA**: Anti-circumvention and safe harbor provisions
- 📅 **Duration**: Life + 70 years (individual) or 95 years (corporate)
- 🎭 **Fair Use**: Four-factor test for permissible use
- 🌍 **International**: Berne Convention provides global protection

#### **Patent System**
- 📋 **Requirements**: Novel, useful, non-obvious
- ⏰ **Duration**: 20 years from filing date
- 🏛️ **Types**: Utility (function), design (appearance), plant (new species)
- 🦹 **Patent Trolls**: NPEs filing 67% of patent lawsuits

#### **Trademark Protection**
- 🔄 **Renewal**: 10-year terms, renewable indefinitely
- 🌐 **Madrid Protocol**: International registration system
- 🏷️ **Distinctiveness**: Fanciful > Arbitrary > Suggestive > Descriptive

### 📊 **Critical Success Factors**

#### **Organizational Level**
- 📊 **IP Inventory**: Comprehensive asset cataloging and classification
- 🛡️ **Protection Strategy**: Appropriate protection method for each asset
- 📋 **Policy Framework**: Clear guidelines and employee training
- ⚖️ **Legal Support**: Qualified IP counsel relationships

#### **Technical Level**
- 🔒 **Access Controls**: Limit access to sensitive IP
- 📊 **Usage Monitoring**: Track software license compliance
- 🔐 **Data Protection**: Secure storage and transmission of trade secrets
- 💾 **Backup Strategy**: Protect critical IP assets

#### **Compliance Level**
- 🔍 **Regular Audits**: Internal and vendor compliance reviews
- 📊 **SAM Tools**: Software Asset Management implementation
- 📚 **Training Programs**: Employee IP awareness and obligations
- 🛡️ **Insurance Coverage**: IP liability and theft protection

### 🔧 **Your IP Management Toolkit**

#### **Assessment Tools**
- IP Asset Inventory Template
- Software License Compliance Checklist
- Trade Secret Classification Matrix
- Patent vs Trade Secret Decision Framework

#### **Implementation Tools**
- Software Asset Management (SAM) Solutions
- Employee IP Training Programs
- Confidentiality Agreement Templates
- IP Policy Development Guidelines

#### **Monitoring Tools**
- License Compliance Dashboards
- IP Infringement Monitoring Services
- Employee Access Logging Systems
- Vendor Audit Preparation Checklists

### 📋 **Immediate Action Items**

#### **For Security Professionals**
1. **📊 Conduct IP Inventory**: Identify all organizational IP assets
2. **🔍 Assess License Compliance**: Review software licensing status
3. **📚 Develop IP Policies**: Create clear IP protection guidelines
4. **👥 Train Staff**: Educate employees on IP obligations and risks

#### **For Organizations**
1. **⚖️ Legal Review**: Assess IP protection adequacy with counsel
2. **🛠️ Implement SAM Tools**: Deploy software asset management systems
3. **🔒 Enhance Trade Secret Protection**: Improve confidential information security
4. **📋 Create Response Plans**: Prepare for IP infringement incidents

### 💡 **Remember: IP is Strategic, Not Just Legal**

#### **Business Value Creation**
- 💰 **Revenue Generation**: License valuable IP to others
- 🛡️ **Competitive Advantage**: Protect market differentiation
- 📈 **Company Valuation**: IP often represents majority of company value
- 🎯 **Strategic Partnerships**: IP portfolio enables collaborations

#### **Risk Management**
- ⚖️ **Legal Protection**: Reduce infringement liability
- 🔒 **Security Enhancement**: Protect crown jewel assets
- 💰 **Cost Optimization**: Right-size software licensing
- 📉 **Reputation Protection**: Avoid public IP violations

### 🌟 **The Modern IP Landscape**

> \"In the knowledge economy, intellectual property is often an organization's most valuable asset. Security professionals must think beyond technical protection to understand the legal frameworks that govern IP rights. Successful IP management combines legal strategy, technical controls, and organizational discipline to create sustainable competitive advantage while managing complex regulatory requirements.\"

---

## 🎯 **Learning Objectives Achieved**

✅ **Define** the four major types of intellectual property and their protection mechanisms  
✅ **Distinguish** between software licensing models and compliance requirements  
✅ **Apply** IP protection strategies to organizational assets  
✅ **Analyze** IP infringement risks and liability exposure  
✅ **Evaluate** effectiveness of different IP protection approaches  
✅ **Create** comprehensive IP management programs  

**You are now equipped to protect and manage intellectual property assets effectively!** 🏆

### 🚀 **Next Steps**
- Study Topic 3: Import/Export Controls
- Understand cryptography export regulations
- Learn about international compliance challenges",
                ]),
                'type' => 'text',
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insert study note blocks
        foreach ($studyNoteBlocks as $block) {
            $this->createStudyNoteBlock($block);
        }

        $this->command->info('✅ Successfully created D1L4T2 study notes: Licensing and Intellectual Property with '.count($studyNoteBlocks).' content blocks');
    }

    /**
     * Get topic ID by its code (e.g., D1L4T2)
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
            'studynoteable_type' => 'App\\Models\\Topic',
            'studynoteable_id' => $topicId,
            'title' => $title,
            'content' => json_encode([
                'description' => $description,
                'learning_objectives' => [
                    'Define the four major types of intellectual property and their protection mechanisms',
                    'Distinguish between different software licensing models and compliance requirements',
                    'Apply intellectual property protection strategies to organizational assets',
                    'Analyze IP infringement risks and liability exposure',
                    'Evaluate the effectiveness of different IP protection approaches',
                    'Create comprehensive IP management programs for organizations',
                ],
                'prerequisites' => [
                    'Understanding of basic legal concepts',
                    'Familiarity with software and technology operations',
                ],
                'difficulty_levels' => ['beginner', 'intermediate', 'advanced'],
            ]),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        // Check if study note already exists
        $existingStudyNote = DB::table('study_notes')
            ->where('studynoteable_type', 'App\\Models\\Topic')
            ->where('studynoteable_id', $topicId)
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

            $this->command->info('↻ Updated existing study note for D1L4T2');

            return $existingStudyNote->study_note_id;
        } else {
            // Create new study note
            $studyNoteId = DB::table('study_notes')->insertGetId($studyNoteData, 'study_note_id');
            $this->command->info('✓ Created new study note for D1L4T2');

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
