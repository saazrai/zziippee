<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D3L2T1Seeder extends Seeder
{
    /**
     * Domain 3, Lesson 2, Topic 1: Information Flow Security Models
     * (Bell-LaPadula and Biba Models with Subject-Object Foundation)
     *
     * Enhanced version covering fundamental subject-object concepts,
     * Bell-LaPadula confidentiality model, and Biba integrity model
     * with progressive disclosure for all learning levels.
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 3, Lesson 2, Topic 1: Information Flow Security Models...');

        // Find the topic by code
        $topicId = $this->getTopicIdByCode('Information-Flow-Security-Models');
        if (! $topicId) {
            $this->command->error('❌ Topic Information-Flow-Security-Models not found. Please run CISSPSeeder first.');

            return;
        }

        // Create study note
        $studyNoteId = $this->createStudyNote(
            $topicId,
            'Information Flow Security Models: Bell-LaPadula & Biba',
            'Master the fundamental concepts of subjects and objects, then explore Bell-LaPadula confidentiality model and Biba integrity model for controlling information flow in secure systems.'
        );

        // Study Note Blocks
        $studyNoteBlocks = [
            // Block 1: Foundation - Subjects and Objects
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "# Information Flow Security Models

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Foundation Goals:**
- **Define** subjects and objects in security model contexts
- **Identify** the types of access operations between subjects and objects
- **Understand** why subject-object relationships are fundamental to all security models

🔒 **Bell-LaPadula Goals:**
- **Apply** the Simple Security Property (no read up) and Star Property (no write down)
- **Analyze** multi-level security scenarios and confidentiality protection
- **Evaluate** Bell-LaPadula limitations and appropriate use cases

🛡️ **Biba Model Goals:**
- **Apply** integrity properties (no read down, no write up) for data protection
- **Compare** confidentiality vs. integrity approaches to security
- **Create** comprehensive security strategies combining both models

---

## Foundation: Subjects and Objects in Security Models

Before we can understand any security model, we must first understand the basic building blocks that all security models use:

### 🎯 Core Definitions

**Subject**: An **active entity** that requests access to resources
- **Users** (people logging into systems)
- **Processes** (programs running on behalf of users)  
- **Applications** (software executing operations)
- **Services** (system daemons, background processes)

**Object**: A **passive entity** that contains or receives information
- **Files** (documents, databases, executables)
- **Directories** (folders containing files)
- **Memory segments** (RAM allocated to processes)
- **Network resources** (printers, shared drives)
- **Database records** (individual data entries)

### 🔄 The Subject-Object Relationship

```
SUBJECT  ──────► OBJECT
(Active)   Access   (Passive)
  |       Request     |
  |                   |
  ▼                   ▼
 User      ───►      File
Process    ───►    Database  
Program    ───►     Memory
```

**Key Insight**: Every security decision comes down to: *Should this subject be allowed to perform this operation on this object?*

### 📋 Types of Access Operations

When a subject interacts with an object, they perform specific operations:

- **Read** (r): Subject retrieves information from object
- **Write** (w): Subject modifies or stores information in object  
- **Execute** (x): Subject runs object as a program
- **Create**: Subject creates a new object
- **Delete**: Subject removes an object
- **Append**: Subject adds information without reading existing content

### 💡 Real-World Example

**Scenario**: Employee accessing company financial data

- **Subject**: Employee (Sarah, Finance Analyst)
- **Object**: Financial spreadsheet (Q4_Budget.xlsx)
- **Operation**: Read
- **Security Question**: Should Sarah be allowed to read Q4_Budget.xlsx?

**How Security Models Answer This:**
- **Bell-LaPadula**: Check Sarah's clearance level vs. file classification level
- **Biba**: Check if Sarah's integrity level allows her to read from file's integrity level
- **Access Control**: Check if Sarah has explicit permissions for this file

This foundation makes it clear that security models are really about **governing the relationships** between active entities (subjects) and passive resources (objects).

---",
                ]),
                'sort_order' => 1,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 2: Bell-LaPadula Model Introduction
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Bell-LaPadula Model: Protecting Confidentiality

### 🏛️ Background and Purpose

The **Bell-LaPadula Model** was developed in the 1970s for the U.S. Department of Defense to protect **classified information**. It's designed to prevent unauthorized **disclosure** of sensitive data.

**Primary Goal**: **Confidentiality Protection**
- Ensure information doesn't flow from high security levels to low security levels
- Prevent unauthorized reading of classified information
- Control information disclosure in multi-level security environments

### 🏷️ Security Labels and Levels

Bell-LaPadula uses **security labels** assigned to both subjects and objects:

**Classification Levels** (from lowest to highest):
1. **Unclassified** (U)
2. **Confidential** (C)  
3. **Secret** (S)
4. **Top Secret** (TS)

**Example Assignments:**
- **Subject**: Colonel Smith has **Secret** clearance
- **Object**: Mission_Plan.doc is classified **Top Secret**
- **Question**: Can Colonel Smith read Mission_Plan.doc?

### 🔒 The Two Fundamental Properties

Bell-LaPadula has **two main rules** that control all subject-object interactions:

#### 1. Simple Security Property (\"No Read Up\")
- A subject **cannot read** an object at a **higher security level**
- **Formula**: Subject can read Object only if: Subject_Level ≥ Object_Level

**Examples:**
- ✅ **Secret** user can read **Confidential** files
- ✅ **Top Secret** user can read **Secret** files  
- ❌ **Confidential** user **cannot** read **Secret** files

#### 2. Star Property (★-property) (\"No Write Down\")
- A subject **cannot write** to an object at a **lower security level**
- **Formula**: Subject can write to Object only if: Subject_Level ≤ Object_Level

**Examples:**
- ✅ **Confidential** user can write to **Secret** files
- ✅ **Secret** user can write to **Top Secret** files
- ❌ **Secret** user **cannot** write to **Confidential** files

### 🎯 Why These Rules Matter

**\"No Read Up\"** prevents:
- Lower-clearance users from accessing higher-classified information
- Information disclosure beyond authorized levels

**\"No Write Down\"** prevents:
- High-clearance users from accidentally leaking classified info to lower levels
- Information flowing from secure to less secure environments

### 📊 Visual: Bell-LaPadula Information Flow

```
    TOP SECRET    ┌─────────────┐
                  │   TS Data   │ ← Only TS users can read
                  └─────────────┘
                        ▲ 
                   Write Up OK
                        │
    SECRET        ┌─────────────┐  
                  │   S Data    │ ← TS and S users can read
                  └─────────────┘
                        ▲
                   Write Up OK  
                        │
    CONFIDENTIAL  ┌─────────────┐
                  │   C Data    │ ← TS, S, and C users can read
                  └─────────────┘

❌ Reading up blocked    ✅ Writing up allowed
❌ Writing down blocked  ✅ Reading down allowed
```

---",
                ]),
                'sort_order' => 2,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 3: Bell-LaPadula Advanced Concepts
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Bell-LaPadula: Advanced Concepts and Applications

### 🔐 Discretionary Security Property

Beyond the mandatory access controls, Bell-LaPadula also includes:

**Discretionary Security Property**: Traditional access control based on identity
- Users can grant/revoke access permissions for objects they own
- Works **in addition to** the mandatory security levels
- **Both** discretionary permissions **AND** security levels must allow access

**Example**: 
- Sarah (Secret clearance) wants to read Budget.doc (Confidential classification)
- ✅ Security levels: Secret ≥ Confidential (allowed)
- ❌ Discretionary: Sarah not on Budget.doc access list (denied)
- **Result**: Access denied (both conditions must be met)

### 🏢 Multi-Level Security (MLS) Implementation

Bell-LaPadula enables **Multi-Level Security** systems:

**MLS Environment Characteristics:**
- Multiple security levels coexist on the same system
- Users with different clearances work simultaneously
- Information automatically controlled by security labels
- No user intervention required for enforcement

**Real-World MLS Examples:**
- Government classified networks
- Military command and control systems
- Intelligence analysis platforms
- Healthcare systems with different privacy levels

### 🚨 Covert Channels and Limitations

**Bell-LaPadula Limitations:**

1. **Covert Channels**: Hidden communication paths not controlled by the model
   - **Storage channels**: Using shared resources to signal information
   - **Timing channels**: Using timing variations to communicate
   - **Example**: High user varies CPU usage to signal binary data to low user

2. **Integrity Concerns**: Bell-LaPadula doesn't protect data integrity
   - Low-integrity users can write to high-security files
   - No protection against data corruption or malicious modification

3. **Availability Issues**: No mechanisms to ensure system availability
   - DoS attacks not addressed by the model
   - System performance not considered

### 🎯 When to Use Bell-LaPadula

**Ideal Scenarios:**
- ✅ Government/military environments with classified data
- ✅ Multi-level security requirements
- ✅ Strong confidentiality needs
- ✅ Hierarchical information classification

**Not Suitable For:**
- ❌ Commercial environments focused on integrity
- ❌ Systems requiring high availability guarantees  
- ❌ Dynamic security requirements
- ❌ Collaborative environments needing flexible sharing

### 💡 Bell-LaPadula in Practice

**Government Classification Example:**
```
User Clearances:          File Classifications:
- General (Top Secret)     - Battle_Plan.doc (Top Secret)
- Colonel (Secret)         - Unit_Status.doc (Secret)  
- Captain (Confidential)   - Supply_List.doc (Confidential)
- Civilian (Unclassified)  - Public_Info.doc (Unclassified)

Access Matrix:
General:   ✅ ✅ ✅ ✅  (can read all)
Colonel:   ❌ ✅ ✅ ✅  (cannot read Top Secret)
Captain:   ❌ ❌ ✅ ✅  (cannot read Secret or above)
Civilian:  ❌ ❌ ❌ ✅  (only Unclassified)
```

**Key Insight**: Bell-LaPadula creates a **one-way information flow** from low to high security levels, ensuring that classified information cannot leak to unauthorized users.

---",
                ]),
                'sort_order' => 3,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 4: Biba Model Introduction
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Biba Model: Protecting Data Integrity

### 🛡️ Background and Purpose

The **Biba Model** was developed to address Bell-LaPadula's major weakness: **lack of integrity protection**. While Bell-LaPadula prevents unauthorized disclosure, it doesn't prevent data corruption.

**Primary Goal**: **Integrity Protection**
- Ensure information doesn't flow from low integrity to high integrity
- Prevent unauthorized modification of trusted data
- Protect against data corruption and malicious tampering

### 🏷️ Integrity Labels and Levels

Biba uses **integrity labels** assigned to both subjects and objects:

**Integrity Levels** (from lowest to highest):
1. **Untrusted** (Low Integrity)
2. **Questionable** (Medium-Low Integrity)
3. **Reliable** (Medium-High Integrity)  
4. **Trusted** (High Integrity)

**Example Assignments:**
- **Subject**: Database Administrator has **Trusted** integrity level
- **Object**: Financial_Records.db has **Trusted** integrity level
- **Subject**: Guest User has **Untrusted** integrity level

### 🔒 The Two Fundamental Integrity Properties

Biba has **two main rules** that are the \"opposite\" of Bell-LaPadula:

#### 1. Simple Integrity Property (\"No Read Down\")
- A subject **cannot read** an object at a **lower integrity level**
- **Formula**: Subject can read Object only if: Subject_Level ≤ Object_Level

**Examples:**
- ✅ **Trusted** user can read **Trusted** files
- ✅ **Reliable** user can read **Trusted** files
- ❌ **Trusted** user **cannot** read **Untrusted** files

#### 2. Star Integrity Property (\"No Write Up\")  
- A subject **cannot write** to an object at a **higher integrity level**
- **Formula**: Subject can write to Object only if: Subject_Level ≥ Object_Level

**Examples:**
- ✅ **Trusted** user can write to **Reliable** files
- ✅ **Reliable** user can write to **Questionable** files
- ❌ **Untrusted** user **cannot** write to **Trusted** files

### 🎯 Why These Rules Matter

**\"No Read Down\"** prevents:
- Trusted processes from being contaminated by untrusted data
- High-integrity users from accessing potentially corrupted information

**\"No Write Up\"** prevents:
- Low-integrity users from corrupting high-integrity data
- Untrusted processes from modifying critical system files

### 📊 Visual: Biba Information Flow (Opposite of Bell-LaPadula)

```
    TRUSTED       ┌─────────────┐
                  │ Trusted Data│ ← Only Trusted users can write
                  └─────────────┘
                        │ 
                   Read Down OK
                        ▼
    RELIABLE      ┌─────────────┐  
                  │Reliable Data│ ← Trusted and Reliable can write
                  └─────────────┘
                        │
                   Read Down OK  
                        ▼
    UNTRUSTED     ┌─────────────┐
                  │Untrusted Data│ ← All users can write here
                  └─────────────┘

✅ Reading down allowed    ❌ Reading up blocked
✅ Writing down allowed    ❌ Writing up blocked
```

**Key Insight**: Biba is \"Bell-LaPadula upside down\" - it controls integrity instead of confidentiality.

---",
                ]),
                'sort_order' => 4,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 5: Biba Advanced Concepts and Applications
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Biba Model: Advanced Concepts and Real-World Applications

### 🔄 Invocation Property

Beyond read/write controls, Biba includes the **Invocation Property**:

**Invocation Property**: Controls when subjects can invoke (call/execute) other subjects
- A subject **cannot invoke** a subject at a **higher integrity level**
- **Formula**: Subject₁ can invoke Subject₂ only if: Subject₁_Level ≥ Subject₂_Level

**Why This Matters:**
- Prevents low-integrity processes from corrupting high-integrity processes
- Protects trusted services from being compromised by untrusted callers
- Essential for maintaining system integrity in complex environments

**Example:**
- ❌ Untrusted web browser cannot invoke trusted database service
- ✅ Trusted system process can invoke reliable backup service

### 🏢 Commercial vs. Military Security Models

**Biba Model Focus**: **Commercial/Business Environments**

| Aspect | Bell-LaPadula (Military) | Biba (Commercial) |
|--------|-------------------------|-------------------|
| **Primary Concern** | Confidentiality | Integrity |
| **Information Flow** | Low → High OK | High → Low OK |
| **Main Threat** | Data disclosure | Data corruption |
| **Typical Use** | Classified systems | Financial/business systems |
| **Read Rule** | No read up | No read down |
| **Write Rule** | No write down | No write up |

### 🏦 Real-World Biba Applications

**Financial Systems:**
- **Trusted**: Core banking database, audit logs
- **Reliable**: Customer account systems, transaction processors  
- **Questionable**: Customer service applications
- **Untrusted**: Public web interfaces, marketing systems

**Software Development:**
- **Trusted**: Production code repository, release builds
- **Reliable**: Testing environments, code review systems
- **Questionable**: Development environments, personal workspaces
- **Untrusted**: External tools, third-party integrations

**Healthcare Systems:**
- **Trusted**: Master patient records, treatment databases
- **Reliable**: Clinical systems, diagnostic equipment
- **Questionable**: Administrative systems, scheduling
- **Untrusted**: Patient portals, marketing systems

### ⚖️ Integrity vs. Confidentiality Trade-offs

**The Fundamental Tension:**
```
Bell-LaPadula: Information flows UP (low → high secrecy)
     Biba:     Information flows DOWN (high → low integrity)

Problem: You cannot satisfy both models simultaneously!
```

**Practical Implications:**
- Most systems need **both** confidentiality and integrity protection
- Must choose which is more important for specific use cases
- Often requires **hybrid approaches** or **separate domains**

### 🚨 Biba Limitations

1. **Confidentiality Gaps**: Biba doesn't prevent information disclosure
   - High-integrity users can read from low-integrity sources
   - Sensitive data may leak to less secure areas

2. **Availability Concerns**: No mechanisms for ensuring system availability
   - DoS attacks not addressed
   - Performance degradation not prevented

3. **Practical Complexity**: Strict integrity levels can impede business operations
   - Users may need to access varied integrity sources
   - Real-world data doesn't always fit neat integrity categories

### 💡 Biba Best Practices

**Successful Implementation Strategies:**

1. **Careful Level Design**: Define integrity levels based on business risk
2. **Controlled Downgrade**: Implement trusted processes for necessary level changes  
3. **Hybrid Approaches**: Combine with other security mechanisms
4. **Regular Review**: Adjust integrity assignments based on operational experience

**Example Implementation:**
```
Financial Trading System:
- Trusted:    Real-time market data feeds
- Reliable:   Trading algorithms, order management
- Questionable: Market analysis tools, reporting systems
- Untrusted:  External news feeds, social media monitoring

Rule: Trading decisions can only use Reliable or Trusted data sources
```

**Key Insight**: Biba Model is essential for protecting data integrity in commercial environments where data corruption is a primary threat, but it must be carefully balanced with operational requirements.

---",
                ]),
                'sort_order' => 5,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 6: Comparing Bell-LaPadula and Biba
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Comparing Bell-LaPadula and Biba Models

### 🔄 The Fundamental Relationship

Bell-LaPadula and Biba are **mathematical duals** of each other:

```
Bell-LaPadula (Confidentiality):    Biba (Integrity):
- No read up                        - No read down  
- No write down                     - No write up
- Information flows UP              - Information flows DOWN
- Protects against disclosure       - Protects against corruption
```

### 📊 Side-by-Side Comparison

| Characteristic | Bell-LaPadula | Biba |
|---------------|---------------|------|
| **Security Goal** | Confidentiality | Integrity |
| **Primary Threat** | Unauthorized disclosure | Data corruption |
| **Information Flow** | Low security → High security | High integrity → Low integrity |
| **Read Policy** | Can read same/lower levels | Can read same/higher levels |
| **Write Policy** | Can write same/higher levels | Can write same/lower levels |
| **Typical Environment** | Military, Government | Commercial, Business |
| **Main Use Case** | Classified information | Financial/business data |
| **Covert Channels** | Vulnerable to timing/storage | Vulnerable to timing/storage |

### 🎯 Choosing the Right Model

**Use Bell-LaPadula When:**
- ✅ Confidentiality is the primary concern
- ✅ Information classification is hierarchical
- ✅ Unauthorized disclosure has severe consequences
- ✅ Military or government environment
- ✅ Need to protect classified information

**Use Biba When:**
- ✅ Data integrity is the primary concern  
- ✅ Data corruption could cause business damage
- ✅ Need to protect against unauthorized modifications
- ✅ Commercial or business environment
- ✅ Financial or critical operational data

### 🤝 Combining Both Models

**The Challenge**: Bell-LaPadula and Biba are **mathematically incompatible**
- Bell-LaPadula allows writing UP, Biba forbids it
- Biba allows reading DOWN, Bell-LaPadula forbids it
- Cannot simultaneously satisfy both sets of rules

**Solution Approaches:**

#### 1. **Separate Domains**
- Use Bell-LaPadula for confidentiality-critical data
- Use Biba for integrity-critical data  
- Keep domains physically or logically separated

#### 2. **Hybrid Models** 
- **Lipner Model**: Combines both using separate integrity and confidentiality labels
- **Composite Models**: Apply different rules to different data types

#### 3. **Context-Dependent Selection**
- Choose model based on specific system requirements
- Apply Bell-LaPadula during confidential operations
- Apply Biba during integrity-critical operations

### 💡 Real-World Example: Banking System

**Scenario**: Online banking system needs both confidentiality and integrity

**Bell-LaPadula Application** (Customer Privacy):
```
- Top Secret:    Customer SSNs, account numbers
- Secret:        Transaction histories, balances  
- Confidential:  Customer contact information
- Unclassified:  Public bank information

Rule: Customer service reps (Confidential) cannot access 
      customer SSNs (Top Secret)
```

**Biba Application** (Data Integrity):
```
- Trusted:       Core account database, audit logs
- Reliable:      Transaction processing, ATM systems
- Questionable:  Customer service applications
- Untrusted:     Public website, marketing systems

Rule: Public website (Untrusted) cannot modify 
      core account data (Trusted)
```

**Implementation Strategy**:
- **Separate systems**: Use Bell-LaPadula for customer data storage, Biba for transaction processing
- **API boundaries**: Controlled interfaces between confidentiality and integrity domains
- **Audit trails**: Log all cross-domain operations for compliance

### 🎯 Key Takeaways

1. **Complementary Goals**: Bell-LaPadula and Biba address different aspects of the CIA triad
2. **Environment Matters**: Choose based on primary threats and organizational needs  
3. **Cannot Combine Directly**: Mathematical incompatibility requires creative solutions
4. **Real Systems Need Both**: Most environments require both confidentiality and integrity protection
5. **Design Carefully**: Consider information flow requirements before selecting approach

**Bottom Line**: Understanding both models and their relationship is essential for designing comprehensive security architectures that protect both confidentiality and integrity.

---',
                ]),
                'sort_order' => 6,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 7: Summary and Next Steps
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Summary: Information Flow Security Models

### 🎯 Key Concepts Mastered

**Foundation Concepts:**
- ✅ **Subjects and Objects**: Active entities (subjects) requesting access to passive resources (objects)
- ✅ **Access Operations**: Read, write, execute, create, delete operations between subjects and objects
- ✅ **Security Models Purpose**: Governing relationships and information flow between subjects and objects

**Bell-LaPadula Model (Confidentiality):**
- ✅ **Simple Security Property**: "No read up" - subjects cannot read higher classification objects
- ✅ **Star Property**: "No write down" - subjects cannot write to lower classification objects  
- ✅ **Information Flow**: Low security → High security (preventing disclosure)
- ✅ **Use Cases**: Military, government, classified information protection

**Biba Model (Integrity):**
- ✅ **Simple Integrity Property**: "No read down" - subjects cannot read lower integrity objects
- ✅ **Star Integrity Property**: "No write up" - subjects cannot write to higher integrity objects
- ✅ **Information Flow**: High integrity → Low integrity (preventing corruption)
- ✅ **Use Cases**: Commercial, business, financial data protection

### 🔄 Model Relationships

**Mathematical Duality:**
- Bell-LaPadula and Biba are **opposite** approaches to information flow control
- Both use mandatory access control with security/integrity labels
- Cannot be combined directly due to conflicting rules
- Require separate domains or hybrid approaches for comprehensive protection

### 🎓 Preparation for Advanced Topics

**Next in D3L2:**
- **Topic 2**: Commercial Security Models (Clark-Wilson, Chinese Wall)
- **Topic 3**: Additional Models (Graham-Denning, HRU, Noninterference)

**Foundation for Future Learning:**
- Understanding subject-object relationships applies to **all** security models
- Bell-LaPadula principles appear in **multilevel secure systems**
- Biba concepts essential for **commercial security architectures**
- Information flow control fundamental to **modern security design**

### 💡 Practical Applications

**Security Architecture Design:**
- Use these models as **design patterns** for access control systems
- Consider **information flow requirements** when designing system boundaries
- Apply **principle of least privilege** through appropriate security/integrity levels
- Design **separation of duties** using different integrity domains

**Risk Assessment:**
- Identify **confidentiality risks** → Consider Bell-LaPadula approach
- Identify **integrity risks** → Consider Biba approach  
- Assess **information flow patterns** in existing systems
- Evaluate **compatibility** between security models and business needs

**CISSP Exam Focus:**
- Know the **rules and properties** of each model by heart
- Understand **when to apply** each model
- Recognize **limitations and trade-offs** of each approach
- Be able to **compare and contrast** the models

---

🎯 **You now have a solid foundation in information flow security models. Ready to explore commercial security models that address different organizational needs and threat scenarios!**',
                ]),
                'sort_order' => 7,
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

        $this->command->info('✓ D3L2T1 Information Flow Security Models seeding completed successfully!');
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
            'topic_id' => $topicId,
            'title' => $title,
            'content' => json_encode([
                'description' => $description,
                'learning_objectives' => [
                    'Define subjects and objects in security model contexts',
                    'Apply Bell-LaPadula Simple Security Property and Star Property',
                    'Apply Biba Simple Integrity Property and Star Integrity Property',
                    'Compare confidentiality vs. integrity protection approaches',
                    'Analyze when to use Bell-LaPadula vs. Biba models',
                    'Evaluate limitations and trade-offs of information flow models',
                ],
                'prerequisites' => [
                    'Understanding of basic access control concepts',
                    'Knowledge of CIA triad (Confidentiality, Integrity, Availability)',
                    'Familiarity with security classification concepts',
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
