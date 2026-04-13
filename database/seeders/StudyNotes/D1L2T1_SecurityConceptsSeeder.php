<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L2T1_SecurityConceptsSeeder extends Seeder
{
    /**
     * Domain 1, Lesson 2, Topic 1: Five Pillars of Information Security
     *
     * Updated based on content planning document
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 2, Topic 1: Five Pillars of Information Security...');

        // Find the topic by its natural identifier (topic code)
        $topicId = $this->getTopicIdByCode('Five Pillars Information Security');
        if (! $topicId) {
            $this->command->error('❌ Topic Five Pillars Information Security not found. Please run CISSPSeeder first.');

            return;
        }

        // Create or get the study note for this topic
        $studyNoteId = $this->createStudyNote($topicId, 'Five Pillars of Information Security', 'Comprehensive study of the five fundamental security principles that form the foundation of all information security practices.');

        // Study Note Blocks
        $studyNoteBlocks = [
            // Introduction: CIA Triad and Extended Principles (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## CIA Triad and Extended Security Principles

### The Classic CIA Triad

#### 🔐 Confidentiality
**Definition:** Ensuring information is accessible only to authorized individuals

**Key Aspects:**
• Encryption
• Access controls
• Data classification
• Need-to-know basis

**Opposing Threat:** 
⚠️ **Disclosure** - Unauthorized access to sensitive information

---

#### 🛡️ Integrity
**Definition:** Ensuring data accuracy and preventing unauthorized modification

**Key Aspects:**
• Hashing
• Checksums
• Version control
• Change detection

**Opposing Threat:**
⚠️ **Alteration** - Unauthorized modification of data

---

#### 🔄 Availability
**Definition:** Ensuring authorized users can access resources when needed

**Key Aspects:**
• Redundancy
• Fault tolerance
• Business continuity
• Performance management

**Opposing Threat:**
⚠️ **Destruction/Denial** - Loss of access to critical resources

---

### Extended Security Principles

#### ✅ Authenticity
**Definition:** Verifying the genuine nature of users, data, or systems

**Implementation Examples:**
• Identity verification
• Certificate validation
• Source verification

---

#### 📝 Non-repudiation
**Definition:** Preventing denial of actions performed

**Implementation Examples:**
• Audit logs
• Timestamps
• Transaction records
• Legal frameworks

---

### 🔑 Key Relationships:
- **Confidentiality + Integrity** = Complete data protection
- **Availability + Security** = Balanced access control
- **All Three** = Comprehensive information security',
                ]),
                'type' => 'text',
                'sort_order' => 0,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 2: Quiz - Security Principles (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'Which of the following principles ensures that users cannot deny their actions in a system?',
                    'options' => [
                        'Confidentiality',
                        'Availability',
                        'Non-repudiation',
                        'Authenticity',
                    ],
                    'correct_options' => ['Non-repudiation'],
                    'justifications' => [
                        'Incorrect. Confidentiality ensures that information is accessible only to authorized individuals and protects data from unauthorized disclosure.',
                        'Incorrect. Availability ensures that authorized users can access resources and systems when needed, focusing on uptime and reliability.',
                        'Correct! Non-repudiation provides proof of the origin and integrity of data, ensuring users cannot deny performing an action after it has been completed.',
                        'Incorrect. Authenticity verifies that users, data, or systems are genuine and not counterfeit, but doesn\'t prevent denial of actions.',
                    ],
                ]),
                'sort_order' => 1,
                'difficulty_levels' => json_encode(['beginner']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 3: Quiz - CIA Triad (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A company\'s public website is taken offline by attackers for several hours. Which element of the CIA triad has been primarily violated?',
                    'options' => [
                        'Confidentiality',
                        'Integrity',
                        'Availability',
                        'Authenticity',
                    ],
                    'correct_options' => ['Availability'],
                    'justifications' => [
                        'Incorrect. Confidentiality relates to preventing unauthorized disclosure of information. The website being offline doesn\'t necessarily mean data was exposed.',
                        'Incorrect. Integrity ensures data accuracy and prevents unauthorized modification. Taking a site offline doesn\'t modify the data itself.',
                        'Correct! Availability ensures that authorized users can access resources when needed. A website being taken offline directly violates availability.',
                        'Incorrect. Authenticity is not part of the CIA triad. It relates to verifying the genuine nature of users or data.',
                    ],
                ]),
                'sort_order' => 2,
                'difficulty_levels' => json_encode(['beginner']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 4: Non-repudiation (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Non-repudiation: Preventing \"I Didn't Do It\"

### ⚖️ Legal & Technical Assurance
Non-repudiation provides proof that a specific action occurred and was performed by a specific individual, preventing later denial.

### Core Components:

**1. Comprehensive Logging**
- Detailed audit trails
- Transaction records
- User actions captured
- System events recorded

**2. Timestamps**
- Trusted time sources
- Sequence validation
- Event ordering
- Legal admissibility

**3. Third-Party Services**
- Notarization services
- Trusted witnesses
- External validation
- Legal frameworks

### Implementation Requirements:
- Strong authentication foundation
- Comprehensive audit trails
- Protected log storage
- Chain of custody procedures
- Tamper-evident mechanisms

### 🔍 Evidence Collection:
1. Capture all relevant actions
2. Record accurate timestamps
3. Protect logs from tampering
4. Maintain chain of custody

### Real-World Applications:
- Financial transactions
- Legal agreements
- Healthcare records
- Regulatory compliance
- Contract enforcement",
                ]),
                'type' => 'text',
                'sort_order' => 3,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 5: Quiz - Non-repudiation (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'Which combination of controls provides the best foundation for non-repudiation in a financial transaction system?',
                    'options' => [
                        'Strong passwords and encryption',
                        'Firewalls and intrusion detection',
                        'Comprehensive audit logs with timestamps and strong authentication',
                        'Data classification and access controls',
                    ],
                    'correct_options' => ['Comprehensive audit logs with timestamps and strong authentication'],
                    'justifications' => [
                        'Incorrect. While passwords and encryption protect data, they don\'t provide evidence of who performed specific actions.',
                        'Incorrect. Firewalls and IDS are network security controls that don\'t track individual user actions.',
                        'Correct! Audit logs capture what happened, timestamps prove when, and strong authentication establishes who performed the action - together providing non-repudiation.',
                        'Incorrect. These are important security controls but don\'t provide evidence to prevent users from denying their actions.',
                    ],
                ]),
                'sort_order' => 4,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 6: Types of Integrity (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Types of Integrity: Beyond Basic Data Protection

### 🔐 Three Critical Types of Integrity

#### 1. **Data Integrity**
Ensuring that data remains accurate, complete, and unaltered during storage, processing, and transmission.

**Key Components:**
- **Static Data Integrity**: Data at rest remains unchanged
- **Dynamic Data Integrity**: Data in transit/processing maintains accuracy
- **Referential Integrity**: Database relationships remain valid
- **Entity Integrity**: Primary key constraints are enforced

**Protection Mechanisms:**
- Cryptographic hashing (SHA-256, SHA-3)
- Digital signatures
- Message Authentication Codes (MAC)
- Cyclic Redundancy Checks (CRC)
- Database constraints and triggers

**Real-World Failures:**
- Database corruption from improper shutdowns
- Man-in-the-middle alterations during transmission
- Unauthorized modifications to configuration files
- Bit rot in long-term storage systems

#### 2. **System Integrity**
Ensuring that systems function as intended without unauthorized modifications to their configuration, software, or operational parameters.

**Key Components:**
- **Configuration Integrity**: System settings remain authorized
- **Software Integrity**: Code and binaries are unmodified
- **Boot Integrity**: Secure boot process from firmware up
- **Runtime Integrity**: Protection during execution

**Protection Mechanisms:**
- Trusted Platform Module (TPM)
- Secure Boot/Measured Boot
- Host-based Intrusion Prevention Systems (HIPS)
- File Integrity Monitoring (FIM)
- Code signing and verification
- Configuration Management Database (CMDB)

**Advanced Concepts:**
- **Attestation**: Proving system state to remote parties
- **Hardware Root of Trust**: Immutable hardware-based verification
- **Supply Chain Integrity**: Ensuring components aren't tampered before deployment

#### 3. **Processing Integrity**
Ensuring that data processing operations execute correctly, completely, and produce accurate results without errors or manipulation.

**Key Components:**
- **Transaction Integrity**: ACID properties maintained
- **Computational Integrity**: Calculations produce correct results
- **Workflow Integrity**: Business processes execute as designed
- **Time Integrity**: Operations occur in proper sequence

**Protection Mechanisms:**
- Transaction logs and rollback capabilities
- Dual control and separation of duties
- Process validation and verification
- Compensating controls
- Batch reconciliation
- Real-time monitoring and alerting

**Critical Considerations:**
- **Race Conditions**: When timing affects integrity
- **Atomicity Violations**: Partial transaction completion
- **Byzantine Failures**: Components producing incorrect results
- **State Consistency**: Maintaining valid system states

### 🎯 Advanced Integrity Concepts

#### **Integrity vs. Availability Trade-offs**
- Strict integrity checks may impact performance
- Real-time systems may sacrifice some integrity for speed
- Design decisions must balance both requirements

#### **Integrity in Distributed Systems**
- **Eventual Consistency**: Accepting temporary inconsistencies
- **Consensus Protocols**: Ensuring agreement across nodes
- **Blockchain**: Immutable distributed ledger integrity
- **CAP Theorem**: Consistency vs. Availability vs. Partition tolerance

#### **Integrity Measurement Techniques**
1. **Cryptographic Methods**
   - HMAC for message integrity
   - Merkle trees for efficient verification
   - Zero-knowledge proofs for privacy-preserving integrity

2. **Statistical Methods**
   - Anomaly detection for behavioral integrity
   - Benford's Law for financial data integrity
   - Statistical sampling for large datasets

3. **Formal Methods**
   - Mathematical proofs of correctness
   - Model checking for system integrity
   - Formal verification of critical systems

### 💡 CISSP Exam Focus
- Understand all three types of integrity
- Know when each type applies
- Recognize integrity violations in scenarios
- Select appropriate protection mechanisms
- Balance integrity with other security principles",
                ]),
                'type' => 'text',
                'sort_order' => 5,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 7: Quiz - Types of Integrity (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A financial institution discovers that their core banking system is producing incorrect interest calculations intermittently, though no data has been modified and the system configuration is unchanged. Which type of integrity has been compromised?',
                    'options' => [
                        'Data integrity',
                        'System integrity',
                        'Processing integrity',
                        'Configuration integrity',
                    ],
                    'correct_options' => ['Processing integrity'],
                    'justifications' => [
                        'Incorrect. Data integrity relates to the accuracy of stored data, but the question states no data has been modified.',
                        'Incorrect. System integrity concerns unauthorized changes to system configuration or software, which hasn\'t occurred here.',
                        'Correct! Processing integrity ensures that operations execute correctly and produce accurate results. Incorrect calculations indicate a processing integrity failure.',
                        'Incorrect. Configuration integrity is a subset of system integrity, and the question states configuration is unchanged.',
                    ],
                ]),
                'sort_order' => 6,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Block 8: Summary (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Summary: Security Foundations

### 🎯 Must Remember for CISSP:

**CIA Triad - The Foundation:**
1. **Confidentiality** = Preventing unauthorized disclosure
   - Encryption, access controls, classification
   - Opposing threat: Disclosure

2. **Integrity** = Preventing unauthorized modification
   - Hashing, checksums, version control
   - Opposing threat: Alteration

3. **Availability** = Ensuring authorized access when needed
   - Redundancy, fault tolerance, business continuity
   - Opposing threat: Destruction/Denial

**Extended Principles:**
- **Authenticity**: Verifying genuine nature
- **Non-repudiation**: Preventing denial of actions

### 🔑 Key Security Concepts:

**Non-repudiation**
- Comprehensive logging and timestamps
- Prevents \"I didn't do it\" claims
- Critical for legal/regulatory compliance
- Requires: strong authentication + protected audit trails

### 🎪 Common Exam Scenarios:
- \"Data exposed to unauthorized users\" → Confidentiality breach
- \"Data modified without permission\" → Integrity violation
- \"System offline during attack\" → Availability impact
- \"Can't deny sending email\" → Non-repudiation
- \"Proof of action needed\" → Audit logs with timestamps

### 💡 Remember:
- CIA Triad is fundamental to ALL security decisions
- Extended principles add legal and compliance dimensions
- Non-repudiation is critical for proving actions occurred

**Final Tip**: Domain 1 Lesson 2 focuses on core security principles. Authentication/authorization are in Domain 5, Privacy is in Domain 1 Lesson 4!",
                ]),
                'type' => 'text',
                'sort_order' => 7,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Delete existing blocks and insert new ones
        DB::table('study_note_blocks')->where('study_note_id', $studyNoteId)->delete();
        DB::table('study_note_blocks')->insert($studyNoteBlocks);

        $this->command->info('✅ Successfully seeded Five Pillars of Information Security Study Notes with '.count($studyNoteBlocks).' blocks.');
    }

    /**
     * Get topic ID by code
     */
    private function getTopicIdByCode(string $code): ?int
    {
        $topic = DB::table('topics')->where('code', $code)->first();

        return $topic ? $topic->id : null;
    }

    /**
     * Create or get study note
     */
    private function createStudyNote(int $topicId, string $title, string $description): string
    {
        $existingNote = DB::table('study_notes')
            ->where('studynoteable_type', 'App\\Models\\Topic')
            ->where('studynoteable_id', $topicId)
            ->first();

        if ($existingNote) {
            return $existingNote->id;
        }

        return DB::table('study_notes')->insertGetId([
            'studynoteable_type' => 'App\\Models\\Topic',
            'studynoteable_id' => $topicId,
            'title' => $title,
            'description' => $description,
            'content' => '', // Required field
            // 'level' removed - difficulty handled at block level
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ], 'study_note_id');
    }
}
