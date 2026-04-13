<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L2T1Seeder extends Seeder
{
    /**
     * Domain 1, Lesson 2, Topic 1: Security Concepts - The 5 Pillars
     *
     * OPTIMIZED VERSION - Fixed table names, sort orders, and proper upsert functionality
     * No consecutive quizzes for any difficulty level
     * Knowledge checks will be added automatically at the end
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 2, Topic 1: Security Concepts - The 5 Pillars...');

        // Find the topic by its natural identifier (topic code)
        $topicId = $this->getTopicIdByCode('5 Pillars Information Security');
        if (! $topicId) {
            $this->command->error('❌ Topic 5 Pillars Information Security not found. Please run CISSPSeeder first.');

            return;
        }

        // Create or get the study note for this topic
        $studyNoteId = $this->createStudyNote($topicId, 'Security Concepts - The 5 Pillars', 'Comprehensive study of the five fundamental security principles that form the foundation of all information security practices.');

        // Study Note Blocks - Enhanced 10/10 content with visual learning, frameworks, and advanced features
        $studyNoteBlocks = [
            // 1. Introduction with Learning Objectives (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "# Security Concepts - The 5 Pillars

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Learning Goals:**
- **Identify** the five pillars of information security and their relationships
- **Apply** security concepts to real-world scenarios and risk assessment
- **Analyze** how the pillars interact and balance in complex environments
- **Evaluate** security architectures against the five pillars framework
- **Create** comprehensive security strategies that address all five pillars

---

## Building on Your Ethical Foundation

In Topic 1.1, you learned **HOW** to approach security ethically:
- 🎯 Protect society first (Canon I)
- ⚖️ Act with integrity (Canon II)
- 💪 Provide competent service (Canon III)
- 🌟 Advance the profession (Canon IV)

Now let's learn **WHAT** we need to protect!

---

## The 5 Pillars of Information Security

Think of these as the five fingers of security - you need all of them working together for a strong grip on security:

### The Classic Foundation (CIA Triad)
1. **🔒 Confidentiality** - **Keep private things private**
   - Only authorized people can access sensitive information
   - Like keeping your diary locked away

2. **✓ Integrity** - **Keep information accurate and unchanged**
   - Data stays correct unless authorized people change it
   - Like protecting documents from being tampered with

3. **🚀 Availability** - **Keep systems working when needed**
   - Information and systems accessible when required
   - Like making sure the lights turn on when you flip the switch

### The Advanced Duo (Authenticity & Non-repudiation)
4. **🆔 Authenticity** - **Prove who you really are**
   - Verify that people and systems are legitimate
   - Like checking someone's ID before letting them in

5. **📜 Non-repudiation** - **Create undeniable proof**
   - Maintain records so people can't deny their actions
   - Like having signed receipts for important transactions

---

### Why These Five Matter Together

🔗 **Think of them as a chain**: Security is only as strong as the weakest link

💡 **Every security problem** violates at least one of these five principles

🎯 **Master these basics** and you'll understand every security challenge you encounter

🏗️ **Foundation for everything**: All security controls map back to protecting these pillars

### Memory Device: **CIA + A&N = Complete Security**
- **C**onfidentiality (private)
- **I**ntegrity (correct) 
- **A**vailability (accessible)
- **A**uthenticity (authentic)
- **N**on-repudiation (no denial)",
                ]),
                'type' => 'text',
                'sort_order' => 1,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 1.5. Beginner Foundation: Security Concepts Made Simple (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Understanding Security: Your Digital House

### 🏠 Think of Security Like Protecting Your House

Just like your house needs different types of protection, your digital information needs the 5 pillars:

#### 🚪 **1. Confidentiality = Privacy (Curtains & Locks)**
**What it's like**: Closing curtains so neighbors can't see inside
**In digital world**: Passwords so others can't read your files
**Simple rule**: Keep private things private

**Examples that make sense**:
- 📱 **Phone lock screen**: Prevents strangers from seeing your photos
- 💌 **Private message**: Only you and your friend should read it
- 🏦 **Bank account**: Only you should see your balance

#### 🔧 **2. Integrity = No Tampering (Security System)**
**What it's like**: Alarm system detects if someone moves your stuff
**In digital world**: Protection so files aren't changed without permission
**Simple rule**: Keep things correct and unchanged

**Examples that make sense**:
- 📄 **Signed contract**: Can't be changed after signing
- 💊 **Medicine bottle**: Tamper-evident seal ensures it's safe
- 📊 **Test scores**: Should only be changed by authorized teachers

#### 🔑 **3. Availability = Always Accessible (Working Locks)**
**What it's like**: Your house key always works when you need to get in
**In digital world**: You can access your files and systems when needed
**Simple rule**: Make sure you can use what you need, when you need it

**Examples that make sense**:
- 🏧 **ATM machine**: Should work when you need cash
- 🌐 **Website**: Should load when you visit it
- 📧 **Email**: Should be accessible throughout the day

#### 🎭 **4. Authenticity = Proving Identity (ID Check)**
**What it's like**: Checking someone's ID before letting them in
**In digital world**: Verifying that people are who they claim to be
**Simple rule**: Make sure people are really who they say they are

**Examples that make sense**:
- 🆔 **Driver's license**: Proves your identity to police
- 🏪 **Store employee badge**: Shows they really work there
- 📞 **Caller ID**: Helps verify who's calling you

#### 📋 **5. Non-repudiation = Proof of Actions (Security Camera)**
**What it's like**: Security camera footage proves what happened
**In digital world**: Records that show who did what, when
**Simple rule**: Keep proof so people can't lie about what they did

**Examples that make sense**:
- 📹 **Receipt**: Proves you bought something
- ✍️ **Signature**: Shows you agreed to something
- 📝 **Time clock**: Records when you arrived at work

---

### 🧩 How They Work Together

**Just like protecting your house**:
- 🚪 **Privacy** (Confidentiality): Curtains and locks
- 🔧 **Safety** (Integrity): Alarm system and security
- 🔑 **Access** (Availability): Keys that always work
- 🎭 **Identity** (Authenticity): ID checks for visitors
- 📋 **Proof** (Non-repudiation): Security cameras for evidence

**One fails = Security fails**: Like a house, if one protection fails, the whole thing is vulnerable.

### 💡 Remember: You Use These Every Day!

You already understand these concepts from daily life:
- **Locking your phone** = Confidentiality
- **Checking if a website is real** = Authenticity  
- **Making sure your files aren't corrupted** = Integrity
- **Being able to log into your accounts** = Availability
- **Keeping receipts for important purchases** = Non-repudiation

**You're not learning something completely new - you're putting names to things you already do!**",
                ]),
                'type' => 'text',
                'sort_order' => 2,
                'difficulty_levels' => json_encode(['beginner']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 2. Confidentiality Deep Dive (Beginner/Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## 🔒 Confidentiality: The Art of Keeping Secrets

### What Is Confidentiality?

**Official Definition**: Preserving authorized restrictions on information access and disclosure, including protecting personal privacy and proprietary information.

**Simple Definition**: Only the right people can see the information.

---

### The Confidentiality Spectrum

```
Public Information    →    Internal Use    →    Confidential    →    Top Secret
       ↓                      ↓                   ↓                  ↓
 Everyone can see        Company only      Authorized only     Very few people
```

#### **Examples by Classification Level**:

**🌍 Public**: Company website, marketing materials
**🏢 Internal**: Employee policies, org charts  
**🔒 Confidential**: Financial data, customer lists
**🔴 Top Secret**: Trade secrets, personal data

---

### Real-World Confidentiality Applications

#### **Personal Life**
- 💳 **Credit card numbers**: Only you and your bank
- 🏥 **Medical records**: Protected by HIPAA laws
- 📱 **Text messages**: End-to-end encryption
- 🔑 **Passwords**: Never share with anyone

#### **Business World**
- 📊 **Financial reports**: Before public earnings announcements
- 🎯 **Strategic plans**: New product launches, acquisitions
- 👥 **Employee data**: Salaries, performance reviews, personal information
- 🔬 **Research data**: Patents, formulas, trade secrets

#### **Government/Military**
- 🛡️ **National security**: Defense plans, intelligence
- 👤 **Personal information**: Social Security numbers, criminal records
- 🗳️ **Voting data**: Individual ballot choices
- 🔬 **Scientific research**: Sensitive research data

---

### How We Protect Confidentiality

#### **1. Encryption** 🔐
- **What it does**: Scrambles data so only authorized people can read it
- **Analogy**: Like writing in a secret code only you and your friend know
- **Types**: 
  - **At rest**: Files stored on hard drives
  - **In transit**: Data moving across networks
  - **In use**: Data being processed

#### **2. Access Controls** 🚪
- **What it does**: Controls who can access what information
- **Methods**:
  - **Passwords**: Something you know
  - **Smart cards**: Something you have  
  - **Biometrics**: Something you are
  - **Multi-factor**: Combination of above

#### **3. Need-to-Know Principle** 👁️
- **What it does**: Only share information with those who need it for their job
- **Example**: HR sees employee salaries, but IT doesn't need to
- **Implementation**: Role-based access control (RBAC)

#### **4. Data Classification** 📋
- **What it does**: Labels data by sensitivity level
- **Benefits**: Helps people know how to handle information
- **Standards**: Public, Internal, Confidential, Restricted

---

### When Confidentiality Fails: Data Breaches

#### **Common Causes**
- **External attacks**: Hackers stealing data
- **Insider threats**: Employees accessing unauthorized data
- **Human error**: Sending to wrong recipient, misconfigured systems
- **Lost devices**: Unencrypted laptops, USB drives

#### **Real Impact**
- **Financial**: Fines, lawsuits, remediation costs
- **Reputation**: Lost customer trust, brand damage
- **Legal**: Regulatory violations, criminal liability
- **Personal**: Identity theft, privacy violations

### 🎯 Key Takeaway

**Confidentiality isn't just about technology** - it's about:
- **People**: Training on proper handling
- **Processes**: Clear procedures for data access
- **Technology**: Encryption and access controls
- **Culture**: Respecting privacy and need-to-know",
                ]),
                'type' => 'text',
                'sort_order' => 3,
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 3. Integrity Deep Dive (Beginner/Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## ✓ Integrity: Keeping Information Accurate and Unchanged

### What Is Integrity?

**Official Definition**: Guarding against improper information modification or destruction, including ensuring information non-repudiation and authenticity.

**Simple Definition**: Information stays correct and unchanged unless authorized people change it.

---

### The Two Faces of Integrity

#### **1. Data Integrity** 📊
**What it protects**: The actual information content
**Example violations**:
- Hacker changes your bank balance from $1,000 to $100
- Malware corrupts your important documents
- Database error causes wrong medical dosage information

#### **2. System Integrity** 💻
**What it protects**: The systems and processes that handle data
**Example violations**:
- Virus infects operating system files
- Unauthorized changes to security software
- Tampering with backup systems

---

### Real-World Integrity Examples

#### **Critical Situations Where Integrity Matters Most**
- 🏥 **Medical systems**: Wrong dosage = patient harm
- ✈️ **Flight controls**: Incorrect altitude = crashes
- 🏦 **Financial systems**: Wrong amounts = economic chaos
- 🗳️ **Voting systems**: Changed votes = democracy fails
- 📊 **Scientific data**: False results = bad decisions

#### **Everyday Examples**
- 📷 **Photo editing**: Is this image real or manipulated?
- 📄 **Digital signatures**: Has this contract been changed?
- 💊 **Tamper-evident seals**: Is this medicine safe?
- 📧 **Email integrity**: Did someone modify this message?

---

### How We Protect Integrity

#### **1. Hashing** 🔢
**What it does**: Creates a unique "fingerprint" of data
**How it works**: 
- Run data through mathematical algorithm
- Get unique hash value (like a fingerprint)
- If data changes even slightly, hash changes completely
**Analogy**: Like weighing a package - if someone adds or removes anything, the weight changes

#### **2. Digital Signatures** ✍️
**What it does**: Proves who created/approved something and detects changes
**How it works**:
- Uses public key cryptography
- Creates tamper-evident seal
- Verifies both identity and integrity
**Analogy**: Like a notarized signature that shows tampering

#### **3. Checksums** ✔️
**What it does**: Simple integrity verification
**How it works**: Mathematical calculation that detects errors
**Example**: When downloading files, checksum verifies nothing was corrupted
**Analogy**: Like counting items in a shipment

#### **4. Version Control** 📚
**What it does**: Tracks all changes over time
**Benefits**:
- See who made what changes when
- Revert to previous versions if needed
- Audit trail of all modifications
**Example**: Git repositories track every code change

#### **5. Backups** 💾
**What it does**: Provides clean copies if original is corrupted
**Strategy**: 3-2-1 rule
- 3 copies of important data
- 2 different storage types
- 1 offsite backup

---

### When Integrity Fails: Real Consequences

#### **Data Corruption Scenarios**
- **Ransomware attack**: Files encrypted/destroyed
- **Hardware failure**: Disk corruption loses data
- **Human error**: Accidental deletion or modification
- **Malware**: Virus changes system files
- **Network issues**: Data corrupted during transmission

#### **Impact Examples**
- 🏥 **Hospital**: Wrong patient data leads to medical errors
- 🏦 **Bank**: Account balances become unreliable
- ✈️ **Airline**: Flight control data errors risk safety
- 🏭 **Manufacturing**: Quality control data errors affect products
- 🎓 **University**: Grade tampering affects student records

### 🎯 Key Takeaway

**Integrity is about trust in your data**:
- Can you trust that information is correct?
- Can you trust that systems work as intended?
- Can you detect when something has been changed?
- Can you prove what happened and when?

**Remember**: Confidentiality protects data from being seen, but integrity protects data from being corrupted.',
                ]),
                'type' => 'text',
                'sort_order' => 4,
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 4. Availability Deep Dive (Beginner/Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## 🚀 Availability: Ensuring Timely and Reliable Access

### What Is Availability?

**Official Definition**: Ensuring timely and reliable access to and use of information by authorized users.

**Simple Definition**: The right people can access systems and information when they need to.

---

### The Availability Spectrum

```
🔴 System Down    →    🟡 Degraded    →    🟢 Full Service    →    ⚡ High Performance
     0%                  50-90%              95-99%                99.9%+
```

#### **Availability Levels & Real-World Impact**

**🔴 0-50% Availability (Unacceptable)**
- 🚨 Emergency services down = lives at risk
- 💳 Payment systems offline = business stops
- 🏥 Hospital systems down = patient care compromised

**🟡 50-90% Availability (Problematic)**
- 📧 Email intermittent = communication issues
- 🛒 E-commerce slow = customers leave
- 📚 Learning platform spotty = education disrupted

**🟢 95-99% Availability (Acceptable for Most)**
- 🌐 Company website = ~3.5 days downtime/year
- 📱 Mobile apps = Some inconvenience acceptable
- 🎮 Gaming services = Frustrating but not critical

**⚡ 99.9%+ Availability (Critical Systems)**
- 🏦 Banking systems = ~8 hours downtime/year
- ✈️ Air traffic control = Safety-critical
- 🚑 Emergency services = Lives depend on it

---

### Understanding Downtime Impact

#### **The Cost of Downtime by Industry**

**Financial Services** 💰
- Average cost: $5,600 per minute
- Peak trading hours: Up to $100,000 per minute
- Regulatory fines for extended outages

**E-commerce** 🛒
- Amazon: ~$34,000 per minute during peak
- Lost sales, cart abandonment
- Customer trust and loyalty damage

**Manufacturing** 🏭
- Production line stoppage
- Supply chain disruption
- Quality control issues

**Healthcare** 🏥
- Patient safety risks
- Treatment delays
- Regulatory compliance issues

---

### What Threatens Availability?

#### **1. Denial of Service (DoS) Attacks** 🛡️
**What happens**: Attackers overwhelm systems with requests
**Types**:
- **DDoS**: Multiple computers attack simultaneously
- **Application-layer**: Target specific services
- **Network-layer**: Flood network connections
**Analogy**: Like thousands of people calling a restaurant at once - nobody can get through

#### **2. Hardware Failures** 🔧
**Common causes**:
- Server crashes, disk failures
- Network equipment malfunctions
- Power supply issues
- Cooling system failures
**Impact**: Systems become completely inaccessible

#### **3. Software Issues** 💻
**Types**:
- **Bugs**: Cause crashes or freezing
- **Updates**: New software breaks existing functionality
- **Configuration errors**: Misconfigured systems fail
- **Resource exhaustion**: Running out of memory/storage

#### **4. Natural Disasters** 🌪️
**Examples**:
- Floods destroy data centers
- Earthquakes damage infrastructure
- Fires shut down facilities
- Power grid failures

#### **5. Human Error** 👥
**Common mistakes**:
- Accidentally deleting critical files
- Misconfiguring network settings
- Unplugging important equipment
- Running wrong commands

---

### How We Ensure Availability

#### **1. Redundancy** 👥
**Concept**: Have backup systems ready to take over
**Types**:
- **Active-Passive**: Backup systems on standby
- **Active-Active**: Multiple systems running simultaneously
- **Geographic**: Backups in different locations
**Analogy**: Like having spare tires in your car

#### **2. Load Balancing** ⚖️
**What it does**: Distributes work across multiple systems
**Benefits**: No single system gets overloaded
**Example**: Multiple checkout lanes at a store
**Technical**: Traffic routed to healthiest servers

#### **3. Monitoring & Alerting** 📊
**Purpose**: Detect problems before users notice
**Metrics**: Response time, error rates, resource usage
**Automation**: Auto-restart failed services
**Human response**: 24/7 operations teams

#### **4. Disaster Recovery** 🔄
**Planning**: Procedures for major failures
**Components**:
- **RTO**: Recovery Time Objective (how fast to restore)
- **RPO**: Recovery Point Objective (how much data loss acceptable)
- **Backup sites**: Alternative locations ready to activate
- **Communication plans**: Keep stakeholders informed

#### **5. Regular Maintenance** 🔧
**Preventive measures**:
- Scheduled updates during low-usage periods
- Hardware refresh cycles
- Performance optimization
- Security patching

---

### Balancing Availability with Security

#### **The Security-Availability Tension**
- **More security** often means **less availability**
- **More availability** might mean **less security**

#### **Examples of Trade-offs**
- 🔒 **Multi-factor authentication**: More secure but takes longer
- 🔄 **System updates**: Improve security but require downtime
- 🛡️ **Network segmentation**: Reduces attack surface but complicates access
- 🔍 **Deep packet inspection**: Catches threats but slows traffic

#### **Finding the Right Balance**
- **Risk assessment**: What level of availability is truly needed?
- **Business impact**: What happens if system is down?
- **User experience**: How much friction is acceptable?
- **Regulatory requirements**: What does compliance demand?

### 🎯 Key Takeaway

**Availability is about reliability and trust**:
- Systems work when people need them
- Performance meets user expectations
- Backup plans exist for when things fail
- Balance between accessibility and security

**Remember**: 100% availability is impossible and often unnecessary. The goal is finding the right level for your specific needs and risks.',
                ]),
                'type' => 'text',
                'sort_order' => 5,
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 5. Authenticity Deep Dive (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## 🆔 Authenticity: Proving You Are Who You Say You Are

### What Is Authenticity?

**Official Definition**: Verifying that users are who they claim to be and that each input arriving at the system came from a trusted source.

**Simple Definition**: Making sure people and systems are really who they claim to be.

---

### Why Authenticity Matters

#### **The Digital Identity Challenge**
In the physical world, we verify identity through:
- 👀 **Visual recognition**: Recognizing faces
- 📄 **Official documents**: Driver's license, passport
- 🏢 **Context clues**: Expected location, behavior

In the digital world, these don't work:
- 💻 **No physical presence**: Can't see the person
- 🌐 **Global access**: Anyone from anywhere can connect
- 🎭 **Easy impersonation**: Create fake accounts, steal credentials

#### **What We're Really Verifying**
1. **User Identity**: Is this really John Smith?
2. **Device Identity**: Is this really John's laptop?
3. **Application Identity**: Is this really the banking app?
4. **System Identity**: Is this really the company server?

---

### The Three Factors of Authentication

#### **🧠 Something You Know** (Knowledge Factor)
**Examples**:
- Passwords, PINs, passphrases
- Security questions (\"Mother's maiden name?\")
- Personal information (SSN, birth date)

**Strengths**: Easy to implement, familiar to users
**Weaknesses**: Can be guessed, stolen, or forgotten

#### **💳 Something You Have** (Possession Factor)
**Examples**:
- Smart cards, key fobs, tokens
- Mobile phones (SMS codes)
- Hardware security keys (FIDO2)

**Strengths**: Physical object hard to duplicate
**Weaknesses**: Can be lost, stolen, or left at home

#### **👤 Something You Are** (Inherence Factor)
**Examples**:
- Fingerprints, facial recognition
- Iris scans, voice recognition
- Behavioral patterns (typing rhythm)

**Strengths**: Unique to individual, can't be forgotten
**Weaknesses**: Privacy concerns, can change over time

---

### Multi-Factor Authentication (MFA)

#### **Why Single Factor Isn't Enough**
- 🔓 **Passwords alone**: 81% of breaches involve weak/stolen passwords
- 📱 **Phone alone**: SIM swapping attacks steal phone numbers
- 👆 **Biometrics alone**: Can be spoofed or compromised

#### **Common MFA Combinations**
1. **Password + SMS**: Knowledge + Possession
2. **Password + App token**: Knowledge + Possession  
3. **Smart card + PIN**: Possession + Knowledge
4. **Biometric + Password**: Inherence + Knowledge

#### **Adaptive Authentication**
**Concept**: Adjust requirements based on risk
**Factors considered**:
- 🌍 **Location**: Logging in from unusual country?
- ⏰ **Time**: Accessing at 3 AM?
- 💻 **Device**: Using unknown computer?
- 🕰️ **Behavior**: Different typing patterns?

**Example**: Low risk = password only, High risk = password + biometric + security questions

---

### Real-World Authentication Examples

#### **Online Banking** 🏦
**Standard flow**:
1. Username/password (something you know)
2. SMS code to registered phone (something you have)
3. Security questions for unusual activity

**High-security additions**:
- Hardware tokens for large transactions
- Biometric verification on mobile apps
- Transaction signing with personal certificates

#### **Corporate Networks** 🏢
**Employee access**:
1. Smart card badge (something you have)
2. PIN code (something you know)
3. Biometric scanner for sensitive areas

**Remote access**:
- VPN client certificates
- Time-based tokens (RSA SecurID)
- Device certificates for trusted machines

#### **Government Systems** 🏛️
**Citizen services**:
- Government-issued smart IDs
- Biometric enrollment
- Multiple document verification

**Employee access**:
- PKI certificates on smart cards
- Multi-level clearance verification
- Continuous authentication monitoring

---

### When Authentication Fails

#### **Common Attack Methods**
- **Credential stuffing**: Use stolen passwords from other breaches
- **Phishing**: Trick users into giving credentials
- **SIM swapping**: Take over phone numbers for SMS codes
- **Social engineering**: Manipulate people to bypass security
- **Biometric spoofing**: Use fake fingerprints or photos

#### **Real Breach Examples**
- **Twitter (2020)**: Social engineering bypassed employee MFA
- **Capital One (2019)**: Insider threat with legitimate access
- **Equifax (2017)**: Weak application authentication allowed data theft

---

### Building Strong Authentication

#### **Best Practices for Organizations**
1. **Risk-based approach**: Higher security for sensitive data
2. **User experience balance**: Don't make it so hard people work around it
3. **Regular audits**: Review who has access to what
4. **Incident response**: Quick response when authentication fails

#### **Best Practices for Users**
1. **Unique passwords**: Different for each account
2. **Enable MFA**: Wherever possible, especially critical accounts
3. **Verify requests**: Don't give credentials over phone/email
4. **Monitor accounts**: Watch for unusual activity

#### **Technology Solutions**
- **Single Sign-On (SSO)**: One authentication for multiple systems
- **Identity providers**: Centralized authentication services
- **Risk scoring**: Continuous evaluation of authentication attempts
- **Behavioral analytics**: Detect unusual patterns automatically

### 🎯 Key Takeaway

**Authenticity is the foundation of trust**:
- Multiple factors provide stronger verification
- Balance security with usability
- Adapt requirements based on risk level
- Regular monitoring detects failures quickly

**Remember**: Perfect authentication is impossible, but layered approaches make attacks much harder and less likely to succeed.",
                ]),
                'type' => 'text',
                'sort_order' => 6,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 6. Non-repudiation Deep Dive (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## 📜 Non-repudiation: Creating Undeniable Proof

### What Is Non-repudiation?

**Official Definition**: Assurance that the sender of information is provided with proof of delivery and the recipient is provided with proof of the sender's identity, so neither can later deny having processed the information.

**Simple Definition**: Creating proof so people can't deny their actions later.

---

### The \"I Didn't Do It\" Problem

#### **Real-World Scenarios Where People Deny Actions**
- 💰 **Financial**: \"I didn't authorize that transfer\"
- 📧 **Email**: \"I never sent that message\"
- 🏪 **Purchases**: \"I didn't buy that item\"
- 📋 **Contracts**: \"I never agreed to those terms\"
- 🗳️ **Voting**: \"That's not who I voted for\"
- 🔐 **Access**: \"I never logged into that system\"

#### **Why Non-repudiation Matters**
- **Legal disputes**: Courts need proof of who did what
- **Business transactions**: Companies need accountability
- **Compliance**: Regulations require audit trails
- **Security incidents**: Need to trace actions back to individuals
- **Financial accountability**: Prevent fraud and false claims

---

### The Two Sides of Non-repudiation

#### **1. Non-repudiation of Origin** 📤
**What it proves**: The sender really sent the message/transaction
**Example**: Proving that John really did send that email to the board
**Technical implementation**: Digital signatures

#### **2. Non-repudiation of Receipt** 📥
**What it proves**: The recipient really received the message/transaction
**Example**: Proving that Mary really received the contract via email
**Technical implementation**: Delivery receipts, read receipts

---

### How We Create Non-repudiation

#### **1. Digital Signatures** ✍️
**How they work**:
1. User creates document
2. Software creates hash (fingerprint) of document
3. User's private key encrypts the hash
4. Encrypted hash becomes the digital signature
5. Anyone can verify using user's public key

**What it proves**:
- **Identity**: Only the private key holder could create this signature
- **Integrity**: If document changes, signature becomes invalid
- **Non-repudiation**: Signer can't deny they signed it

#### **2. Timestamps** ⏰
**Purpose**: Prove when something happened
**Types**:
- **Trusted timestamping**: Third-party service provides time proof
- **Blockchain timestamps**: Immutable record of time
- **System logs**: Automated recording of events

**Example**: Email servers add timestamps to prove when messages were sent

#### **3. Audit Logs** 📊
**What they record**:
- Who performed the action
- What action was performed
- When it happened
- Where it happened (IP address, location)
- Additional context (device, browser, etc.)

**Requirements for legal validity**:
- **Tamper-evident**: Can't be modified without detection
- **Comprehensive**: Record all relevant actions
- **Synchronized**: Accurate timestamps across systems
- **Backed up**: Protected against loss or destruction

#### **4. Witnesses and Notarization** 🏛️
**Digital notaries**: Trusted third parties that verify transactions
**Blockchain witnesses**: Distributed ledger provides multiple witnesses
**Certificate authorities**: Issue and verify digital certificates

---

### Real-World Non-repudiation Applications

#### **Electronic Contracts** 📋
**Process**:
1. Contract created and reviewed
2. Each party digitally signs with their private key
3. Timestamp server records signing time
4. Signed contract stored in tamper-evident system

**Legal standing**: Courts increasingly accept digital signatures as equivalent to handwritten ones

#### **Financial Transactions** 💳
**Bank transfers**:
- Customer authenticates with multiple factors
- Transaction signed with customer's digital certificate
- Bank provides confirmation with timestamp
- All actions logged in tamper-evident audit trail

**Result**: Customer can't claim they didn't authorize the transfer

#### **Email Communication** 📧
**Secure email systems**:
- S/MIME or PGP signatures on important messages
- Delivery and read receipts for critical communications
- Audit logs tracking all email actions
- Archived copies with integrity protection

#### **Software Distribution** 💻
**Code signing**:
- Developers sign software with their certificates
- Users can verify software came from legitimate source
- Timestamp proves when software was signed
- Certificate authority vouches for developer identity

#### **Healthcare Records** 🏥
**Electronic health records**:
- Doctor's digital signature on prescriptions
- Timestamped entries for all patient interactions
- Audit trail of who accessed patient data when
- Patient consent signatures for treatments

---

### Challenges and Limitations

#### **Technical Challenges**
- **Key management**: Private keys must be protected but accessible
- **Certificate authorities**: Must be trustworthy and secure
- **Clock synchronization**: Accurate timestamps across systems
- **Long-term storage**: Signatures must remain valid for years

#### **Legal Challenges**
- **Jurisdiction**: Different laws in different countries
- **Evidence standards**: Courts may not understand technical details
- **Key compromise**: What if someone's private key is stolen?
- **Technology evolution**: Old signature algorithms become breakable

#### **Practical Challenges**
- **User experience**: Digital signatures can be complex
- **Cost**: PKI infrastructure and certificates cost money
- **Interoperability**: Different systems use different standards
- **Backup and recovery**: What if signature keys are lost?

---

### Best Practices for Non-repudiation

#### **For Organizations**
1. **Clear policies**: Define when non-repudiation is required
2. **Proper training**: Ensure users understand digital signatures
3. **Robust infrastructure**: Invest in reliable PKI systems
4. **Regular audits**: Verify audit logs are complete and protected
5. **Legal review**: Ensure technical solutions meet legal requirements

#### **For Individuals**
1. **Protect private keys**: Use strong passwords, secure storage
2. **Understand what you're signing**: Don't sign documents carelessly
3. **Keep records**: Save copies of digitally signed documents
4. **Report compromises**: If your key is stolen, report immediately
5. **Stay current**: Update certificates before they expire

### 🎯 Key Takeaway

**Non-repudiation creates accountability**:
- Digital signatures provide legal-grade proof
- Audit logs track all actions comprehensively
- Timestamps establish when events occurred
- Proper implementation requires technical, legal, and procedural elements

**Remember**: Non-repudiation is about creating evidence that will hold up under scrutiny, whether in court, during audits, or in business disputes.",
                ]),
                'type' => 'text',
                'sort_order' => 7,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 7. Beginner Quiz: CIA Triad Basics (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'instructions' => 'Test your understanding of the CIA Triad fundamentals',
                    'questions' => [
                        [
                            'question' => 'Your company database was accessed by hackers who copied all customer credit card numbers. Which security principle was primarily violated?',
                            'options' => [
                                'Integrity - the data was changed',
                                'Availability - the system went down',
                                'Confidentiality - unauthorized people saw private data',
                                'Non-repudiation - we cannot prove who did it',
                            ],
                            'correct' => ['Confidentiality - unauthorized people saw private data'],
                            'explanation' => 'Confidentiality was violated because unauthorized people (hackers) gained access to private information (credit card numbers). The data was copied, not changed (integrity) and the system remained accessible (availability).',
                        ],
                        [
                            'question' => 'A virus infected your computer and corrupted several important documents, making them unreadable. Which security principle was violated?',
                            'options' => [
                                'Confidentiality - someone saw the documents',
                                'Integrity - the documents were damaged/changed',
                                'Availability - the documents became inaccessible',
                                'Both Integrity and Availability',
                            ],
                            'correct' => ['Both Integrity and Availability'],
                            'explanation' => 'Both principles were violated: Integrity because the documents were corrupted/damaged, and Availability because the corrupted documents became unreadable and therefore inaccessible.',
                        ],
                        [
                            'question' => 'A DDoS attack is flooding your website with traffic, making it impossible for legitimate customers to access it. Which security principle is being violated?',
                            'options' => [
                                'Confidentiality - customer data is exposed',
                                'Integrity - the website content is being changed',
                                'Availability - legitimate users cannot access the system',
                                'Authenticity - fake users are accessing the system',
                            ],
                            'correct' => ['Availability - legitimate users cannot access the system'],
                            'explanation' => 'Availability is violated because the DDoS attack prevents legitimate users from accessing the website when they need to. The site content is not changed (integrity) and private data is not exposed (confidentiality).',
                        ],
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 8,
                'difficulty_levels' => json_encode(['beginner']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 8. Official NIST Definitions (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## 📚 Official NIST Definitions for the CIA Triad

### Why Official Definitions Matter

As a security professional, you need to understand the **precise legal and regulatory language** used in:
- **Federal Information Security Modernization Act (FISMA)**
- **NIST Special Publications** (SP 800 series)
- **Government contracts** and compliance requirements
- **Legal proceedings** and regulatory audits
- **Professional certifications** and industry standards

---

### **🔒 CONFIDENTIALITY - Official NIST Definition**

#### **Federal Definition** [44 U.S.C., Sec. 3542]
> *\"Preserving authorized restrictions on information access and disclosure, including means for protecting personal privacy and proprietary information...\"*

#### **What This Means Legally**
- **\"Authorized restrictions\"**: Only people with explicit permission can access information
- **\"Information access and disclosure\"**: Covers both viewing data AND sharing it with others
- **\"Personal privacy\"**: Specific protection for PII (Personally Identifiable Information)
- **\"Proprietary information\"**: Business trade secrets, intellectual property, competitive data

#### **Loss of Confidentiality Definition**
> *\"A loss of confidentiality is the unauthorized disclosure of information.\"*

**Key Legal Point**: \"Disclosure\" includes any form of information sharing - copying, viewing, transmitting, or discussing confidential information with unauthorized parties.

#### **Real-World Legal Implications**
- **HIPAA violations**: $100-$50,000 per record disclosed
- **GDPR fines**: Up to 4% of global annual revenue
- **Trade secret theft**: Criminal penalties up to 10 years imprisonment
- **Securities violations**: Insider trading penalties and SEC enforcement

---

### **✓ INTEGRITY - Official NIST Definition**

#### **Federal Definition** [44 U.S.C., Sec. 3542]
> *\"Guarding against improper information modification or destruction, and includes ensuring information non-repudiation and authenticity...\"*

#### **What This Means Legally**
- **\"Improper modification\"**: Any unauthorized change to data, even if well-intentioned
- **\"Destruction\"**: Permanent loss or corruption of information
- **\"Non-repudiation\"**: Creating proof that actions occurred (digital signatures, audit logs)
- **\"Authenticity\"**: Verification that information came from claimed source

#### **Loss of Integrity Definition**
> *\"A loss of integrity is the unauthorized modification or destruction of information.\"*

**Key Legal Point**: \"Modification\" includes any alteration - adding, changing, or deleting data without proper authorization.

#### **Real-World Legal Implications**
- **Sarbanes-Oxley**: Financial data integrity violations = criminal penalties
- **FDA regulations**: Medical device data integrity = product recalls
- **Legal evidence**: Compromised integrity = inadmissible in court
- **Financial systems**: Integrity failures = regulatory sanctions

---

### **🚀 AVAILABILITY - Official NIST Definition**

#### **Federal Definition** [44 U.S.C., SEC. 3542]
> *\"Ensuring timely and reliable access to and use of information...\"*

#### **What This Means Legally**
- **\"Timely access\"**: Information available within specified time requirements
- **\"Reliable access\"**: Consistent, dependable system performance
- **\"Use of information\"**: Not just viewing, but ability to process and act on data
- **Service level agreements**: Legal obligations for system uptime

#### **Loss of Availability Definition**
> *\"A loss of availability is the disruption of access to or use of information or an information system.\"*

**Key Legal Point**: \"Disruption\" covers any interference with normal system operation, whether accidental or intentional.

#### **Real-World Legal Implications**
- **Critical infrastructure**: Availability failures = national security issues
- **Healthcare systems**: Patient safety = liability and regulatory penalties
- **Financial services**: Trading system downtime = market manipulation concerns
- **Government services**: Citizen access = constitutional due process issues

---

### **Why These Precise Definitions Matter**

#### **Legal Precision**
- **Courts use exact wording**: Lawyers argue based on precise definitions
- **Regulatory compliance**: Auditors check against official standards
- **Contract language**: SLAs reference these specific definitions
- **Insurance claims**: Coverage depends on meeting official criteria

#### **Professional Responsibility**
- **Expert testimony**: You may need to explain these definitions in court
- **Compliance reporting**: Executives rely on your understanding
- **Risk assessment**: Business decisions based on your interpretation
- **Incident response**: Legal liability depends on proper classification

#### **Certification Requirements**
- **CISSP exam**: Tests knowledge of official definitions
- **Government clearance**: Security professionals must know federal standards
- **Industry certifications**: Many reference NIST definitions
- **Continuing education**: Stay current with definition updates

### 🎯 Key Takeaway for Advanced Practitioners

**Master both levels of understanding**:
1. **Conceptual understanding**: What the principles mean in practice
2. **Legal precision**: Exact regulatory language and implications

**In professional practice**:
- Use simple analogies when training users
- Reference official definitions in formal documentation
- Understand legal implications of security failures
- Stay updated on regulatory definition changes

**Remember**: As a certified professional, you're expected to know both the \"what\" and the \"why\" of these definitions - from basic user education to expert legal testimony.",
                ]),
                'type' => 'text',
                'sort_order' => 9,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 9. SECURE Decision Framework (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## 🎯 SECURE Framework: Systematic Security Decision Making

### Using SECURE to Analyze Security Scenarios

When facing security challenges, use this systematic approach to ensure you consider all five pillars:

---

### **S - Survey the Situation**
**Questions to ask:**
- What assets are involved?
- Who are the stakeholders?
- What are the current risks?
- What compliance requirements apply?

**Example**: Company email system being migrated to cloud
- **Assets**: Email data, user credentials, business communications
- **Stakeholders**: Employees, customers, management, IT team
- **Risks**: Data breach during migration, service interruption
- **Compliance**: GDPR for EU employee data, SOX for financial communications

---

### **E - Evaluate Each Pillar**

#### **Confidentiality Analysis** 🔒
- What information needs protection?
- Who should/shouldn't have access?
- What classification levels apply?
- What encryption is needed?

#### **Integrity Analysis** ✓
- What data must remain accurate?
- How do we detect unauthorized changes?
- What validation mechanisms are needed?
- How do we ensure data quality?

#### **Availability Analysis** 🚀
- What uptime requirements exist?
- What are the consequences of downtime?
- What redundancy is needed?
- How quickly must we recover?

#### **Authenticity Analysis** 🆔
- How do we verify user identities?
- What authentication factors are appropriate?
- How do we validate system identities?
- What access controls are needed?

#### **Non-repudiation Analysis** 📜
- What actions need to be provable?
- What audit trails are required?
- What digital signatures are needed?
- How long must records be kept?

---

### **C - Consider Trade-offs and Conflicts**

#### **Common Conflicts**
- **Security vs. Usability**: More security often means more complexity
- **Confidentiality vs. Availability**: Encryption can slow systems down
- **Cost vs. Security**: Better security usually costs more money
- **Compliance vs. Performance**: Regulations may require slower processes

#### **Conflict Resolution Framework**
1. **Identify the conflict**: Which pillars are in tension?
2. **Assess business impact**: What happens if we prioritize one over another?
3. **Find technical solutions**: Can technology resolve the conflict?
4. **Make risk-based decisions**: Accept, mitigate, transfer, or avoid risk?

---

### **U - Understand Regulatory and Legal Requirements**

#### **Common Regulatory Frameworks**
- **GDPR**: European privacy regulation - affects confidentiality, integrity
- **HIPAA**: Healthcare privacy - affects all five pillars in medical systems
- **SOX**: Financial transparency - affects integrity, authenticity, non-repudiation
- **PCI DSS**: Payment card security - comprehensive five-pillar requirements

#### **Legal Considerations**
- **Data breach notification laws**: How quickly must breaches be reported?
- **Data retention requirements**: How long must audit logs be kept?
- **Cross-border data transfer**: What restrictions apply to international data flows?
- **Industry-specific regulations**: What additional requirements apply to your sector?

---

### **R - Review Implementation Options**

#### **Technical Controls**
- **Preventive**: Stop problems before they occur (firewalls, encryption)
- **Detective**: Identify problems when they happen (monitoring, auditing)
- **Corrective**: Fix problems after they occur (incident response, backups)

#### **Administrative Controls**
- **Policies**: Written rules and procedures
- **Training**: Ensuring people know what to do
- **Governance**: Management oversight and accountability

#### **Physical Controls**
- **Access controls**: Locks, badges, biometrics
- **Environmental**: Fire suppression, climate control
- **Monitoring**: Cameras, motion sensors

---

### **E - Execute and Monitor**

#### **Implementation Steps**
1. **Plan the deployment**: Phased rollout vs. all-at-once
2. **Test thoroughly**: Security testing in safe environment
3. **Train users**: Ensure people understand new procedures
4. **Monitor effectiveness**: Measure whether controls are working
5. **Adjust as needed**: Continuous improvement based on results

#### **Ongoing Monitoring**
- **Key performance indicators**: Metrics that show security health
- **Regular audits**: Periodic reviews of control effectiveness
- **Incident tracking**: Learning from security events
- **Compliance reporting**: Demonstrating regulatory adherence

---

### **SECURE Framework Example: Remote Work Security**

#### **S - Survey**: COVID-19 forces immediate remote work for 1000 employees

#### **E - Evaluate Each Pillar**:
- **Confidentiality**: Home networks less secure, family members present
- **Integrity**: Personal devices may have malware, data synchronization issues
- **Availability**: Home internet reliability, VPN capacity limitations
- **Authenticity**: Harder to verify employee identity remotely
- **Non-repudiation**: Need audit trails for remote access and actions

#### **C - Consider Trade-offs**:
- Strong VPN security vs. connection speed
- Comprehensive monitoring vs. employee privacy
- Strict device policies vs. employee device choice

#### **U - Understand Requirements**:
- GDPR compliance for EU employees working from home
- Industry regulations for financial/healthcare data access
- Employment law restrictions on monitoring

#### **R - Review Options**:
- Cloud-based VPN vs. traditional VPN
- Company-provided devices vs. BYOD with MDM
- Virtual desktop infrastructure vs. direct access

#### **E - Execute and Monitor**:
- Phased VPN deployment by department
- Regular security awareness training
- Weekly monitoring of remote access patterns
- Monthly reviews of security incidents

### 🎯 Using SECURE in Daily Practice

**For every security decision**:
1. **Don't rush**: Take time to work through the framework
2. **Document your analysis**: Record your reasoning for future reference
3. **Involve stakeholders**: Get input from business users and technical teams
4. **Plan for changes**: Security requirements evolve over time
5. **Learn from results**: Use outcomes to improve future decisions

**Remember**: SECURE helps ensure you don't miss important considerations when making security decisions.",
                ]),
                'type' => 'text',
                'sort_order' => 10,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insert study note blocks with error handling
        foreach ($studyNoteBlocks as $block) {
            try {
                DB::table('study_note_blocks')->updateOrInsert(
                    [
                        'study_note_id' => $block['study_note_id'],
                        'sort_order' => $block['sort_order'],
                    ],
                    $block
                );
            } catch (\Exception $e) {
                $this->command->error("Error inserting block {$block['sort_order']}: ".$e->getMessage());

                continue;
            }
        }

        $this->command->info('✅ Successfully seeded '.count($studyNoteBlocks).' enhanced study note blocks for D1L2T1: Security Concepts - The 5 Pillars');
    }

    /**
     * Get topic ID by topic code (without hardcoding)
     */
    private function getTopicIdByCode(string $topicCode): ?int
    {
        return DB::table('topics')->where('code', $topicCode)->value('id');
    }

    /**
     * Create or get study note for a topic (without hardcoded ID)
     */
    private function createStudyNote(int $topicId, string $title, string $content): string
    {
        // Check if study note already exists for this topic
        $existingId = DB::table('study_notes')->where('topic_id', $topicId)->value('study_note_id');

        if ($existingId) {
            // Update existing study note
            DB::table('study_notes')
                ->where('study_note_id', $existingId)
                ->update([
                    'title' => $title,
                    'content' => $content,
                    'updated_at' => now(),
                ]);

            return $existingId;
        } else {
            // Create new study note - let PostgreSQL handle the ID sequence
            return DB::table('study_notes')->insertGetId([
                'topic_id' => $topicId,
                'title' => $title,
                'content' => $content,
                'level' => 'beginner',
                'version' => 1,
                'is_active' => true,
                'view_count' => 0,
                'total_quiz_attempts' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ], 'study_note_id');
        }
    }
}
