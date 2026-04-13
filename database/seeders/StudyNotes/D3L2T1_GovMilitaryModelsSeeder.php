<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D3L2T1_GovMilitaryModelsSeeder extends Seeder
{
    /**
     * Domain 3, Lesson 2, Topic 1: Government and Military Security Models
     *
     * This seeder creates study notes for understanding government and military
     * security models including Bell-LaPadula, Biba, Clark-Wilson, and others.
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 3, Lesson 2, Topic 1: Government and Military Security Models...');

        // Find the topic by its natural identifier
        $topicId = $this->getTopicIdByCode('Bell LaPadula Model');
        if (! $topicId) {
            $this->command->error('❌ Topic Bell LaPadula Model not found. Please run CISSPSeeder first.');

            return;
        }

        // Create or get the study note for this topic
        $studyNoteId = $this->createStudyNote($topicId, 'Government and Military Security Models', 'Comprehensive study of formal security models used in government and military environments for maintaining confidentiality, integrity, and mandatory access control.');

        $timestamp = now();

        // Study Note Blocks
        $studyNoteBlocks = [
            // Introduction: Security Models Overview (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Understanding Security Models

### <� Why Security Models Matter

Security models provide **formal mathematical foundations** for security policies. They help us:
- **Prove** security properties mathematically
- **Enforce** consistent access control
- **Prevent** unauthorized information flow
- **Meet** regulatory requirements

### =� Model Categories

| **Category** | **Primary Focus** | **Key Models** |
|--------------|------------------|----------------|
| **Confidentiality Models** | Prevent unauthorized disclosure | Bell-LaPadula, Lattice-Based |
| **Integrity Models** | Prevent unauthorized modification | Biba, Clark-Wilson |
| **Conflict of Interest Models** | Prevent conflicts | Chinese Wall (Brewer-Nash) |
| **Non-interference Models** | Prevent covert channels | Goguen-Meseguer |

### = Key Concepts

**State Machine Models**: Systems transition between secure states
- Every state must be secure
- Every transition must maintain security
- Initial state must be secure

**Access Control Matrix**: Foundation for many models
- Subjects (users, processes)
- Objects (files, resources)
- Access rights (read, write, execute)

### � Quick Memory Device: **BBCC**
- **B**ell-LaPadula (Confidentiality)
- **B**iba (Integrity)
- **C**lark-Wilson (Commercial Integrity)
- **C**hinese Wall (Conflict of Interest)',
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 2: Bell-LaPadula Model - Simple Security (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Bell-LaPadula Model: Protecting Secrets

### = The Confidentiality Champion

Bell-LaPadula (BLP) is like a **one-way mirror** for information:
- You can see down (lower classifications)
- You can't see up (higher classifications)
- Information flows upward only

### =� Simple Analogy: The Library System

Imagine a library with 4 floors:
- **Floor 1**: Public books (Unclassified)
- **Floor 2**: Staff-only books (Confidential)
- **Floor 3**: Manager books (Secret)
- **Floor 4**: Executive books (Top Secret)

**Rules**:
- If you have Floor 3 access, you can read floors 1, 2, and 3
- You CANNOT read Floor 4 books
- You CANNOT leave Floor 3 books on Floor 1 or 2

### <� Two Golden Rules

**1. Simple Security Property (\"No Read Up\")**
- A subject cannot read data at a higher security level
- =A **Remember**: \"Can't read above your clearance\"

**2. Star Property (\"No Write Down\")**
- A subject cannot write data to a lower security level
-  **Remember**: \"Can't write below your clearance\"

### =� Real-World Example

**Military Document System**:
- Private (Secret clearance) can:
  -  Read: Unclassified, Confidential, Secret
  - L Read: Top Secret
  -  Write: Secret, Top Secret
  - L Write: Unclassified, Confidential",
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 3: Bell-LaPadula Model - Advanced Properties (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Bell-LaPadula: Complete Properties

### = The Three Properties

**1. Simple Security Property (ss-property)**
- Subject S can read object O only if:
  - clearance(S) e classification(O)
  - \"No read up\" rule

**2. Star Property (*-property)**
- Subject S can write to object O only if:
  - classification(O) e clearance(S)
  - \"No write down\" rule
  - Prevents information leakage

**3. Discretionary Security Property (ds-property)**
- Uses access control matrix
- Owner-defined permissions
- Works alongside mandatory controls

### <� Tranquility Principles

**Strong Tranquility**:
- Security labels NEVER change
- Most secure but inflexible

**Weak Tranquility**:
- Labels can change if security is maintained
- More practical for real systems

### � Bell-LaPadula Limitations

1. **Integrity not addressed** - Can corrupt data at same/higher levels
2. **Covert channels** - Timing and storage channels possible
3. **Over-classification** - Users tend to classify everything high
4. **Trusted subjects needed** - For legitimate downgrading

### =� Formal Notation

```
Simple Security: (s, o, read) is allowed iff f_s(s) e f_o(o)
*-Property: (s, o, write) is allowed iff f_o(o) e f_c(s)
Where:
- f_s(s) = subject's maximum security level
- f_c(s) = subject's current security level
- f_o(o) = object's security level
```",
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 4: Quiz - Bell-LaPadula Basics (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'A user with Secret clearance attempts to perform the following actions in a Bell-LaPadula system. Which action would be ALLOWED?',
                    'options' => [
                        'Read a Top Secret document',
                        'Write to an Unclassified file',
                        'Read a Confidential document',
                        'Copy Top Secret data to a Secret file',
                    ],
                    'correct_options' => ['Read a Confidential document'],
                    'justifications' => [
                        'Incorrect! This violates the Simple Security Property ("no read up"). Secret clearance cannot read Top Secret documents.',
                        'Incorrect! This violates the *-Property ("no write down"). Secret users cannot write to lower classification levels like Unclassified.',
                        'Correct! In Bell-LaPadula, the Simple Security Property allows reading at or below your clearance level. A Secret user can read Confidential (lower) documents.',
                        'Incorrect! This is impossible - you cannot copy data you cannot read. The Simple Security Property prevents reading Top Secret data in the first place.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 5: Biba Model - Simple Integrity (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Biba Model: Protecting Truth

### =� The Integrity Guardian

Biba is Bell-LaPadula's **opposite twin**:
- Bell-LaPadula protects secrets (confidentiality)
- Biba protects accuracy (integrity)
- Information flows downward only

### <� Simple Analogy: The Construction Site

Imagine a construction project with 4 levels:
- **Level 1**: Laborers (Low integrity)
- **Level 2**: Supervisors (Medium integrity)
- **Level 3**: Engineers (High integrity)
- **Level 4**: Architects (Critical integrity)

**Rules**:
- Architects can read anyone's reports (read down)
- Laborers cannot modify engineer plans (no write up)
- Bad data from laborers cannot corrupt architect designs

### <� Two Golden Rules (Opposite of Bell-LaPadula!)

**1. Simple Integrity Property (\"No Read Down\")**
- A subject cannot read data at a lower integrity level
- =� **Remember**: \"Don't read unreliable data\"

**2. Star Integrity Property (\"No Write Up\")**
- A subject cannot write data to a higher integrity level
-  **Remember**: \"Don't pollute clean data\"

### =� Real-World Example

**Financial System**:
- Data Entry Clerk (Low integrity) can:
  - L Modify: Executive financial reports
  -  Modify: Daily transaction logs
  - L Read: Unverified external data
  -  Read: Approved company policies

### = Biba vs Bell-LaPadula

| **Aspect** | **Bell-LaPadula** | **Biba** |
|------------|-------------------|----------|
| **Protects** | Confidentiality | Integrity |
| **Read Rule** | No read up | No read down |
| **Write Rule** | No write down | No write up |
| **Info Flow** | Upward only | Downward only |",
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 5,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 6: Biba Model - Advanced Properties (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Biba: Complete Integrity Properties

### = The Three Properties

**1. Simple Integrity Property**
- Subject S can read object O only if:
  - integrity(S) d integrity(O)
  - Prevents contamination from low-integrity data

**2. Star Integrity Property (*-integrity)**
- Subject S can write to object O only if:
  - integrity(S) e integrity(O)
  - Prevents corruption of high-integrity data

**3. Invocation Property**
- Subject S1 can invoke subject S2 only if:
  - integrity(S1) e integrity(S2)
  - Prevents low-integrity subjects from triggering high-integrity operations

### <� Biba Variations

**1. Low-Water-Mark Policy**
- Subject's integrity level can decrease
- If S reads lower integrity O, S's level drops to O's level
- Flexible but can lead to integrity degradation

**2. Ring Policy**
- Subjects can only call programs at same or lower integrity
- Prevents privilege escalation through programs

**3. Strict Integrity Policy**
- Fixed integrity levels (like original Biba)
- Most secure but least flexible

### � Biba Limitations

1. **Too restrictive** - Normal operations often need flexibility
2. **Confidentiality ignored** - Can leak secrets while maintaining integrity
3. **Downgrade problem** - Low-water-mark can degrade entire system
4. **Impractical for some systems** - Email, web browsing problematic

### =� Mathematical Notation

```
Simple Integrity: read(s,o) allowed iff i(s) d i(o)
*-Integrity: write(s,o) allowed iff i(s) e i(o)
Invocation: invoke(s1,s2) allowed iff i(s1) e i(s2)
Where i(x) = integrity level of x
```",
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 6,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 7: Quiz - Biba vs Bell-LaPadula (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'A system needs to prevent malware-infected files from corrupting clean system files while also ensuring classified data doesn\'t leak to unclassified systems. Which model combination would be MOST appropriate?',
                    'options' => [
                        'Bell-LaPadula only - it prevents all unauthorized access',
                        'Biba only - it prevents all data corruption',
                        'Both Bell-LaPadula and Biba together',
                        'Clark-Wilson - it handles both requirements',
                    ],
                    'correct_options' => ['Both Bell-LaPadula and Biba together'],
                    'justifications' => [
                        'Incorrect! Bell-LaPadula only protects confidentiality. It cannot prevent integrity violations from virus infections.',
                        'Incorrect! Biba only protects integrity. It cannot prevent unauthorized disclosure of classified information.',
                        'Correct! Bell-LaPadula protects confidentiality (prevents classified data leakage) while Biba protects integrity (prevents virus corruption). Both are needed for comprehensive protection.',
                        'Incorrect! Clark-Wilson focuses on integrity through well-formed transactions but doesn\'t address confidentiality requirements for classified data.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 7,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 8: Clark-Wilson Model (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Clark-Wilson: Commercial Integrity

### =� Real-World Integrity Model

Clark-Wilson addresses **commercial integrity** needs:
- Designed for business, not military
- Focuses on well-formed transactions
- Emphasizes separation of duties

### = Core Concepts

**1. Constrained Data Items (CDIs)**
- Data with integrity requirements
- Example: Account balances, inventory

**2. Unconstrained Data Items (UDIs)**
- Data without integrity requirements
- Example: User input, external data

**3. Transformation Procedures (TPs)**
- Programs that maintain integrity
- Example: Banking transaction program

**4. Integrity Verification Procedures (IVPs)**
- Verify CDIs remain in valid state
- Example: Audit balance checks

### =� The Two Types of Rules

**Certification Rules (C1-C5)**:
- **C1**: IVPs ensure all CDIs are valid
- **C2**: TPs maintain valid CDIs
- **C3**: Suitable separation of duties
- **C4**: TPs write to log
- **C5**: TPs validate UDIs

**Enforcement Rules (E1-E4)**:
- **E1**: Only certified TPs can modify CDIs
- **E2**: Users authorized for specific TP/CDI
- **E3**: Authenticate users
- **E4**: Authorization lists must be certified

### =� Banking Example

**Scenario**: Transfer $100 from Account A to Account B

**Clark-Wilson Implementation**:
1. **CDIs**: Account balances
2. **TP**: Transfer program that:
   - Debits A by $100
   - Credits B by $100
   - Logs transaction
   - Maintains sum of all accounts
3. **IVP**: Daily balance verification
4. **Separation**: 
   - Teller initiates
   - Manager approves
   - Auditor verifies

### <� Key Principles

**Well-Formed Transactions**:
- All operations must be complete
- No partial updates allowed
- Maintain consistency

**Separation of Duties**:
- Different people for different roles
- Prevents fraud and errors
- Enforces accountability',
                ]),
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'sort_order' => 8,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 9: Chinese Wall Model (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Chinese Wall (Brewer-Nash) Model

### <� Preventing Conflicts of Interest

Chinese Wall creates **dynamic security boundaries**:
- Access rights change based on previous access
- Prevents insider trading and conflicts
- Common in consulting, legal, financial services

### = Core Components

**1. Objects**
- Individual data items (files, records)

**2. Company Datasets**
- All objects belonging to one company
- Example: All Goldman Sachs data

**3. Conflict of Interest Classes**
- Groups of competing companies
- Example: {Bank of America, Wells Fargo, Chase}

### =� Access Rules

**Simple Security Rule**:
- Can access object only if:
  - Haven't accessed competitor's data, OR
  - Already accessed this company's data

**Star Property**:
- Can write only to:
  - Objects in same company dataset, OR
  - Objects in entirely different conflict class

### =� Consulting Firm Example

**Conflict Classes**:
1. Banks: {BofA, Wells Fargo, Chase}
2. Airlines: {United, Delta, American}
3. Tech: {Google, Microsoft, Apple}

**Consultant Actions**:
- Day 1: Accesses BofA data 
- Day 2: Tries Wells Fargo � L BLOCKED (same conflict class)
- Day 3: Accesses United data  (different conflict class)
- Day 4: Tries Delta � L BLOCKED
- Day 5: Accesses Google  (different conflict class)

### <� Key Characteristics

**Dynamic Separation**:
- Walls build over time
- Based on access history
- Cannot be reversed

**Aggregation Control**:
- Prevents combining competitor intel
- Protects against inference

**Sanitization Option**:
- Public/sanitized data accessible to all
- Allows some information sharing",
                ]),
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'sort_order' => 9,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 10: Quiz - Model Selection (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'A law firm needs to ensure lawyers cannot access competing clients\' confidential data, transactions are properly recorded with audit trails, and classified government contracts don\'t leak to commercial clients. Which combination of models would BEST address all requirements?',
                    'options' => [
                        'Bell-LaPadula and Biba only',
                        'Clark-Wilson and Chinese Wall only',
                        'Bell-LaPadula, Clark-Wilson, and Chinese Wall',
                        'Biba and Chinese Wall only',
                    ],
                    'correct_options' => ['Bell-LaPadula, Clark-Wilson, and Chinese Wall'],
                    'justifications' => [
                        'Incorrect! Bell-LaPadula and Biba address confidentiality and integrity but not conflicts of interest or transaction audit requirements.',
                        'Incorrect! Clark-Wilson and Chinese Wall handle transactions and conflicts but not classified data confidentiality requirements.',
                        'Correct! Chinese Wall prevents conflicts of interest, Clark-Wilson ensures transaction integrity with audit trails, and Bell-LaPadula protects classified data. All three are needed.',
                        'Incorrect! Biba and Chinese Wall don\'t address transaction audit trails or classified data confidentiality requirements.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 10,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 11: Other Models Overview (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Other Important Security Models

### = Lattice-Based Access Control

**Mathematical Foundation**:
- Based on lattice mathematics
- Defines least upper bound and greatest lower bound
- Used by Bell-LaPadula and Biba

**Example Lattice**:
```
      TS{A,B,C}
      /    |    \\
   TS{A,B} TS{A,C} TS{B,C}
     / \\    / \\    / \\
  TS{A} TS{B} TS{C}
        \\  |  /
          TS{}
```

### <� Non-Interference Model

**Goguen-Meseguer Model**:
- Prevents high-level actions from affecting low-level observations
- Addresses covert channel problem
- More restrictive than Bell-LaPadula

**Key Principle**: High-security users' actions should have no observable effect on low-security users' view

### <� Graham-Denning Model

**Rights Management**:
- How to securely create/delete objects and subjects
- Eight primitive protection rights:
  1. Create object
  2. Create subject
  3. Delete object
  4. Delete subject
  5. Read access right
  6. Grant access right
  7. Delete access right
  8. Transfer access right

### = Harrison-Ruzzo-Ullman (HRU)

**Decidability Focus**:
- Proves safety problem is undecidable
- Shows it's impossible to determine if a system is secure in general case
- Important for theoretical understanding

### =� Model Comparison Matrix

| **Model** | **Focus** | **Best For** | **Key Feature** |
|-----------|-----------|--------------|-----------------|
| **Bell-LaPadula** | Confidentiality | Military/Government | No read up, no write down |
| **Biba** | Integrity | Critical systems | No read down, no write up |
| **Clark-Wilson** | Commercial integrity | Business | Well-formed transactions |
| **Chinese Wall** | Conflict of interest | Consulting/Legal | Dynamic separation |
| **Lattice** | Mathematical security | Formal systems | Partial ordering |
| **Non-interference** | Covert channels | High-security | Information flow control |",
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 11,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 12: Model Implementation Challenges (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Real-World Implementation Challenges

### =� Common Implementation Issues

**1. Incompatible Models**
- Bell-LaPadula and Biba conflict
- Read/write restrictions oppose each other
- Solution: Separate systems or trusted subjects

**2. Covert Channels**
- **Storage channels**: Using file existence/size
- **Timing channels**: Using response times
- Hard to eliminate completely

**3. Trusted Subjects**
- Some subjects must violate model rules
- Example: Virus scanners, backup systems
- Increases attack surface

**4. Performance Impact**
- Constant permission checking
- Complex access decisions
- Label management overhead

### =� Practical Solutions

**Model Composition Strategies**:

1. **Separation**:
   - Different systems for different models
   - Air gaps between security domains

2. **Selective Application**:
   - Apply models to specific data types
   - Risk-based approach

3. **Trusted Computing Base**:
   - Minimize trusted components
   - Formal verification where possible

4. **Polyinstantiation**:
   - Multiple versions of data at different levels
   - Prevents inference attacks

### <� Modern Adaptations

**Cloud Environments**:
- Virtual separation instead of physical
- Dynamic resource allocation challenges
- Multi-tenancy considerations

**DevOps/Agile**:
- Continuous changes challenge static models
- Need for adaptive security
- Automated policy enforcement

**Zero Trust Architecture**:
- Assumes no implicit trust
- Continuous verification
- Micro-segmentation approach

### =� Decision Framework

When choosing security models:
1. **Identify primary concern**: Confidentiality vs Integrity
2. **Consider environment**: Military vs Commercial
3. **Evaluate constraints**: Performance, usability
4. **Plan for exceptions**: Trusted subjects, emergency access
5. **Test thoroughly**: Covert channels, edge cases',
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 12,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 13: Summary (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Summary: Government and Military Security Models

### <� Key Model Purposes

| **Model** | **Purpose** | **Remember** |
|-----------|-------------|--------------|
| **Bell-LaPadula** | Protect secrets | \"No read up, no write down\" |
| **Biba** | Protect integrity | \"No read down, no write up\" |
| **Clark-Wilson** | Business integrity | \"Well-formed transactions\" |
| **Chinese Wall** | Prevent conflicts | \"Dynamic boundaries\" |

### =� Quick Comparison

**Confidentiality vs Integrity**:
- Bell-LaPadula = CIA's **C**
- Biba = CIA's **I**
- Need both for complete protection

**Military vs Commercial**:
- Bell-LaPadula/Biba = Military/Government
- Clark-Wilson/Chinese Wall = Commercial/Business

### =� Memory Tricks

**\"BBCC\" Models**:
- **B**ell-LaPadula
- **B**iba
- **C**lark-Wilson
- **C**hinese Wall

**Direction Rules**:
- Bell-LaPadula: Information flows **UP** 
- Biba: Information flows **DOWN** 
- Chinese Wall: Walls go **UP** over time <�

**Property Names**:
- \"Simple\" = Read rules
- \"Star\" = Write rules
- Both models have both properties

### <� Common Exam Scenarios

1. **\"Prevent classified data leakage\"** � Bell-LaPadula
2. **\"Ensure data accuracy/reliability\"** � Biba
3. **\"Audit trails and separation of duties\"** � Clark-Wilson
4. **\"Consultant accessing competitor data\"** � Chinese Wall
5. **\"Both confidentiality and integrity\"** � Combine models

###  Final Checklist

- [ ] Can you explain the difference between Bell-LaPadula and Biba?
- [ ] Do you know which model protects what (C vs I)?
- [ ] Can you identify when to use each model?
- [ ] Do you understand why models sometimes conflict?
- [ ] Can you apply models to real-world scenarios?

**Remember**: These models provide theoretical foundations. Real systems often need combinations and adaptations!",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 13,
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

        $this->command->info(' Created '.count($studyNoteBlocks).' study note blocks for Government and Military Security Models');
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
                            'Understand the purpose and application of formal security models',
                            'Compare and contrast Bell-LaPadula and Biba models',
                            'Apply Clark-Wilson model to commercial scenarios',
                            'Identify when Chinese Wall model is appropriate',
                            'Select appropriate models for given security requirements',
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
                    'Understand the purpose and application of formal security models',
                    'Compare and contrast Bell-LaPadula and Biba models',
                    'Apply Clark-Wilson model to commercial scenarios',
                    'Identify when Chinese Wall model is appropriate',
                    'Select appropriate models for given security requirements',
                ],
            ], 'study_note_id'),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
