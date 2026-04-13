<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D3L5T1_CryptanalyticAttacksSeeder extends Seeder
{
    /**
     * Domain 3, Lesson 5: Cryptanalytic Attacks
     * Study Notes Seeder
     *
     * This seeder creates comprehensive study notes covering cryptanalytic attacks:
     * - Classical Cryptanalysis Techniques
     * - Implementation Attacks
     * - Protocol & Network Attacks
     * - Defense Strategies
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 3, Lesson 5: Cryptanalytic Attacks...');

        // Find the topic by code - Cryptanalytic Attacks covers multiple attack types
        // We'll use Brute-Force-Attacks as the primary topic for this comprehensive seeder
        $topicId = $this->getTopicIdByCode('Brute Force Attacks');
        if (! $topicId) {
            $this->command->error('❌ Topic Brute Force Attacks not found. Please run CISSPSeeder first.');

            return;
        }

        // Create study note for the topic
        $studyNoteId = $this->createStudyNote(
            $topicId,
            'Cryptanalytic Attacks: Understanding and Defending Against Cryptographic Attacks',
            'Master the techniques used to attack cryptographic systems, from classical cryptanalysis to modern side-channel attacks, and learn how to defend against them.'
        );

        $timestamp = now();

        // Study Note Blocks
        $studyNoteBlocks = [
            // Introduction: Classical Cryptanalysis (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## 🔍 Classical Cryptanalysis Techniques

### Understanding Cryptanalysis

**Cryptanalysis** is the science of breaking cryptographic systems. Think of it as solving puzzles where the puzzle is encrypted data and the solution is the original message or key.

### Basic Attack Categories

**1. Ciphertext-Only Attack** 📄
- Attacker has: Only encrypted messages
- Goal: Decrypt messages or find the key
- Difficulty: Hardest type of attack
- Example: Intercepting encrypted emails

**2. Known-Plaintext Attack** 📄➕📝
- Attacker has: Some plaintext-ciphertext pairs
- Goal: Find the key to decrypt other messages
- Example: Knowing standard email headers

**3. Chosen-Plaintext Attack** 🎯📝
- Attacker can: Encrypt any chosen messages
- Goal: Determine the key
- Example: Access to an encryption oracle

**4. Chosen-Ciphertext Attack** 🎯📄
- Attacker can: Decrypt chosen ciphertexts
- Goal: Find the key or decrypt other messages
- Example: Padding oracle attacks

### Classical Breaking Techniques

**Frequency Analysis** 📊
```
English Letter Frequency:
E: 12.7%  T: 9.1%   A: 8.2%
O: 7.5%   I: 7.0%   N: 6.7%

In simple substitution: 
Most common ciphertext letter = likely 'E'
```

**Brute Force** 💪
- Try all possible keys
- Time depends on key space:
  - DES (56-bit): Hours to days
  - AES-128: Billions of years
  - AES-256: Heat death of universe

**Dictionary Attacks** 📚
- Try common passwords/passphrases
- Effective against human-chosen keys
- Rainbow tables for hash lookups

**Pattern Recognition** 🔍
- Repeated patterns suggest repeated plaintext
- ECB mode vulnerability
- Helps identify cipher type",
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Modern Cryptanalysis (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## 💻 Modern Cryptanalysis Methods

### Mathematical Attacks

**Differential Cryptanalysis** 
- Analyzes how input differences affect output
- Effective against DES (reduced rounds)
- Led to design of AES S-boxes

**Linear Cryptanalysis**
- Finds linear approximations of cipher
- Statistical attack requiring many samples
- Another influence on AES design

### Hash Function Attacks

**Birthday Attack** 🎂
```
Birthday Paradox:
- 23 people = 50% chance of shared birthday
- For n-bit hash: 2^(n/2) attempts for collision

MD5 (128-bit): 2^64 attempts
SHA-256: 2^128 attempts
```

**Collision Attacks**
- Find two different inputs with same hash
- MD5: Collisions in seconds
- SHA-1: Theoretical attacks exist
- SHA-256/3: Still secure

**Length Extension Attacks**
- Append data to hash without knowing original
- Affects MD5, SHA-1, SHA-256
- Prevented by HMAC construction

### Real-World Attack Examples

**WEP Cracking (Wi-Fi)**
- Weak IV usage in RC4
- Statistical attack
- Crackable in minutes

**DES Cracking**
- 56-bit key too small
- Deep Crack machine (1998): 56 hours
- Modern GPUs: Hours

**MD5 Certificates**
- Rogue CA certificate (2008)
- Exploited MD5 collisions
- Led to deprecation in browsers',
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Quiz - Classical Attacks (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'An attacker has intercepted several encrypted messages and noticed that the pattern "XYZABC" appears frequently. Which attack technique would be most useful?',
                    'options' => [
                        'Brute force attack',
                        'Frequency analysis and pattern recognition',
                        'Birthday attack',
                        'Side-channel attack',
                    ],
                    'correct_options' => ['Birthday attack'],
                    'explanation' => 'Frequency analysis and pattern recognition are most useful here. The repeated pattern suggests this might be a common word or phrase (like "THE" or standard headers), which can help break substitution ciphers or identify cipher modes vulnerable to pattern leakage like ECB.',
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Implementation Attacks (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## 🔧 Implementation Attacks

### Side-Channel Attacks

**What Are Side Channels?**
Physical information leakage during cryptographic operations:
- Power consumption
- Electromagnetic radiation
- Timing variations
- Acoustic emissions
- Cache behavior

### Power Analysis Attacks

**Simple Power Analysis (SPA)**
```
RSA Key Operation Detection:
Square: ━━━━ (low power)
Multiply: ▔▔▔▔ (high power)
Pattern reveals secret key bits!
```

**Differential Power Analysis (DPA)**
- Statistical analysis of power traces
- Can extract AES keys
- Requires many measurements
- Very effective against smart cards

### Timing Attacks

**Concept**: Operations take different time based on data

**Classic Example - Password Check:**
```python
# VULNERABLE CODE
def check_password(input, correct):
    for i in range(len(correct)):
        if input[i] != correct[i]:
            return False  # Returns early!
    return True

# Attack: Measure time to find each character
```

**RSA Timing Attack:**
- Modular exponentiation timing varies
- Reveals private key bits
- Remote attacks possible
- Mitigated by constant-time implementations

### Cache Attacks

**How They Work:**
- Shared CPU cache between processes
- Cache hits/misses have different timing
- Can leak cryptographic keys

**Types:**
- **Flush+Reload**: Evict and monitor cache lines
- **Prime+Probe**: Fill cache and measure evictions
- **Evict+Time**: Measure victim's execution time

**Vulnerable Implementations:**
- Table-based AES
- RSA with non-constant time
- Any data-dependent memory access

### Fault Injection Attacks

**Inducing Errors:**
- Voltage glitching
- Clock glitching
- Electromagnetic pulses
- Laser fault injection
- Temperature extremes

**Differential Fault Analysis (DFA):**
```
1. Get correct ciphertext
2. Inject fault during encryption
3. Get faulty ciphertext
4. Analyze differences → Extract key
```

**Real Example - RSA-CRT:**
- Fault during Chinese Remainder Theorem
- Single fault can reveal private key
- Devastating against smart cards",
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Protocol Attacks (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## 🌐 Protocol and Network Attacks

### Man-in-the-Middle (MITM) Attacks

**Attack Scenario:**
```
Alice ←────[Attacker]────→ Bob
  ↓                           ↓
Thinks talking to Bob    Thinks talking to Alice
```

**Common MITM Vectors:**
- ARP spoofing
- DNS hijacking
- BGP hijacking
- Rogue access points
- Certificate substitution

### Downgrade Attacks

**POODLE Attack (2014)**
- Forces downgrade to SSL 3.0
- Exploits padding oracle
- Extracts session cookies

**FREAK Attack (2015)**
- Forces export-grade crypto
- 512-bit RSA keys
- Factorizable in hours

**Prevention:**
```
TLS Configuration:
- Disable old protocols
- Remove weak ciphers
- Use strict transport security
- Implement certificate pinning
```

### Replay Attacks

**Attack Method:**
1. Capture valid message/transaction
2. Replay it later
3. System processes it again

**Example - Authentication:**
```
1. User → Server: {username, password}
2. Attacker captures message
3. Later: Attacker → Server: {same message}
4. Attacker gains access!
```

**Defenses:**
- Timestamps
- Nonces (number used once)
- Sequence numbers
- Challenge-response

### Padding Oracle Attacks

**How It Works:**
```
1. Submit ciphertext with modified padding
2. Server responds differently for:
   - Valid padding → Decryption successful
   - Invalid padding → Error message
3. Use responses to decrypt byte-by-byte
```

**Vulnerable Protocols:**
- SSL/TLS (before fixes)
- XML Encryption
- Some JWT implementations

**Real-World Impact:**
- BEAST, CRIME, BREACH attacks
- Lucky Thirteen
- Zombie POODLE

### Protocol Implementation Flaws

**Heartbleed (2014)**
```c
// Simplified vulnerable code
memcpy(response, request, request_length);
// No bounds checking!
```
- Read server memory
- Leaked private keys
- Affected 17% of web

**Backdoors and Weak Defaults**
- Dual_EC_DRBG (NSA backdoor)
- Debian OpenSSL (2008)
- Default passwords
- Hardcoded keys',
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Quiz - Implementation Attacks (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A security researcher notices that authentication to a system takes 100ms for invalid usernames but 150ms for valid usernames with wrong passwords. What type of attack does this enable?',
                    'options' => [
                        'Frequency analysis attack',
                        'Birthday attack',
                        'Timing attack for username enumeration',
                        'Differential power analysis',
                    ],
                    'correct_options' => ['Timing attack for username enumeration'],
                    'explanation' => 'This is a timing attack that enables username enumeration. The different response times reveal whether a username exists in the system, allowing attackers to identify valid usernames before attempting password attacks. This is a common implementation flaw where error handling paths have different execution times.',
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Advanced Attacks (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## 🚀 Advanced Cryptanalytic Attacks

### Quantum Cryptanalysis

**Shor's Algorithm**
- Factors large integers efficiently
- Breaks RSA, DSA, ECDSA
- Requires large quantum computer
- Timeline: 10-20 years?

**Grover's Algorithm**
- Searches unsorted databases
- Reduces symmetric key strength by half
- AES-128 → 64-bit effective security
- AES-256 → 128-bit effective security

**Impact Assessment:**
```
Algorithm     Classical    Quantum    Status
─────────────────────────────────────────
RSA-2048      Safe         Broken     Migrate
ECC-P256      Safe         Broken     Migrate  
AES-128       Safe         Weakened   Consider AES-256
SHA-256       Safe         Weakened   Still acceptable
```

### Algebraic Attacks

**Concept**: Express cipher as system of equations

**XSL Attack on AES:**
- Theoretical algebraic attack
- Represents AES as equations
- Complexity still debated
- No practical threat yet

**Cube Attacks:**
- Targets stream ciphers
- Finds linear equations
- Successful on reduced Trivium
- Full versions still safe

### Related-Key Attacks

**Attack Model:**
- Attacker knows relationship between keys
- K₂ = K₁ ⊕ Δ (known difference)
- Not realistic for most scenarios
- Important for hash functions

**AES-256 Vulnerability:**
- Related-key attack exists
- 2⁹⁹.⁵ complexity
- Still impractical
- AES-128 not affected

### Biclique Attacks

**Most Effective on Full AES:**
- AES-128: 2¹²⁶.¹ operations
- AES-192: 2¹⁸⁹.⁷ operations  
- AES-256: 2²⁵⁴.⁴ operations
- Marginal improvement over brute force
- No practical threat

### Advanced Implementation Attacks

**Rowhammer (2014)**
```
Physical RAM Attack:
1. Repeatedly access memory rows
2. Cause bit flips in adjacent rows
3. Flip bits in:
   - Page tables → Privilege escalation
   - Cryptographic keys → Key modification
   - Public keys → Signature forgery
```

**Spectre/Meltdown (2018)**
- CPU speculative execution flaws
- Leak data across security boundaries
- Can extract crypto keys
- Requires microcode/OS patches

**TEMPEST Attacks**
- Electromagnetic emanations
- Reconstruct display content
- Extract crypto operations
- Requires proximity or equipment

### AI/ML in Cryptanalysis

**Deep Learning Applications:**
- Pattern recognition in ciphertexts
- Side-channel analysis
- Password cracking
- Protocol fuzzing

**Current Limitations:**
- Works on weak/flawed crypto
- Cannot break strong primitives
- Useful for implementation attacks
- Enhances traditional techniques",
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Defense Strategies (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## 🛡️ Defense Strategies Against Cryptanalytic Attacks

### Algorithmic Defenses

**Design Principles:**
```
1. Conservative Security Margins
   - Extra rounds beyond attacks
   - Larger keys than needed
   - Multiple security properties

2. Avalanche Effect
   - Small input change → Large output change
   - Prevents differential analysis

3. No Weak Keys
   - All keys equally strong
   - No related-key weaknesses

4. Resistance Metrics
   - Linear cryptanalysis
   - Differential cryptanalysis
   - Algebraic attacks
```

### Implementation Defenses

**Constant-Time Programming:**
```c
// VULNERABLE
if (password[i] != input[i])
    return false;

// SECURE
differences |= password[i] ^ input[i];
return (differences == 0);
```

**Side-Channel Countermeasures:**

**1. Masking**
```
Instead of computing: AES(key, data)
Compute: AES(key ⊕ mask₁, data ⊕ mask₂)
Then unmask result
```

**2. Blinding**
- RSA: Multiply by r^e before decryption
- ECC: Add random point
- Remove blinding after operation

**3. Power Analysis Defense**
- Add random delays
- Dummy operations
- Power line filtering
- Shielding

### Protocol-Level Defenses

**Authenticated Encryption:**
- Always use AEAD modes
- GCM, ChaCha20-Poly1305
- Encrypt-then-MAC
- Verify before decrypting

**Perfect Forward Secrecy:**
```
Traditional:
- Long-term keys for everything
- Compromise = all past data exposed

PFS:
- Ephemeral keys per session
- Past sessions remain secure
- Implement DHE or ECDHE
```

**Anti-Replay Mechanisms:**
- Session tokens
- Timestamps with drift tolerance
- Nonce tracking
- Sequence numbers

### Cryptographic Agility

**Design for Change:**
```yaml
System Architecture:
  Algorithms:
    primary: AES-256-GCM
    fallback: ChaCha20-Poly1305
    future: Post-quantum ready
  
  Keys:
    rotation: Automated
    length: Parameterized
    storage: HSM-backed
  
  Protocols:
    current: TLS 1.3
    minimum: TLS 1.2
    deprecated: Auto-disable
```

### Quantum-Resistant Migration

**Hybrid Approach:**
```
Current + Post-Quantum:
1. Classical signature (RSA/ECDSA)
2. AND Post-quantum signature (Dilithium)
3. Both must verify
4. Secure against both threats
```

**Migration Timeline:**
- Now: Inventory cryptographic usage
- 2024-2025: Test post-quantum algorithms
- 2025-2027: Deploy hybrid systems
- 2027-2030: Complete migration
- 2030+: Quantum-only systems

### Security Testing

**Cryptographic Validation:**
- FIPS 140-3 certification
- Common Criteria evaluation
- Formal verification
- Third-party audits

**Implementation Testing:**
```
Test Categories:
├─ Known Answer Tests (KAT)
├─ Monte Carlo Tests
├─ Side-Channel Analysis
├─ Fault Injection Testing
├─ Timing Analysis
├─ Power Analysis
└─ Cache Timing Tests
```

### Incident Response

**When Attacks Succeed:**
1. **Immediate**: Revoke compromised keys
2. **Short-term**: Patch vulnerabilities
3. **Medium-term**: Rotate all keys
4. **Long-term**: Redesign if needed

**Learning from Failures:**
- Post-mortem analysis
- Update threat model
- Improve monitoring
- Share lessons learned',
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Quiz - Advanced Defenses (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'An organization is implementing defenses against side-channel attacks on their cryptographic smart cards. Which combination provides the most comprehensive protection?',
                    'options' => [
                        'Use longer keys and stronger algorithms',
                        'Implement masking, add random delays, and use constant-time algorithms',
                        'Encrypt all data twice with different algorithms',
                        'Store keys in encrypted form and decrypt only when needed',
                    ],
                    'correct_options' => ['Implement masking, add random delays, and use constant-time algorithms'],
                    'justifications' => [
                        'Incorrect! Longer keys and stronger algorithms don\'t protect against side-channel attacks. The physical leakage occurs regardless of cryptographic strength.',
                        'Correct! This combination provides comprehensive protection: masking randomizes values, delays disrupt timing, and constant-time algorithms prevent timing leaks.',
                        'Incorrect! Double encryption doesn\'t address physical side-channel leakage. Power consumption patterns would still reveal information.',
                        'Incorrect! Encrypting stored keys doesn\'t prevent side-channel attacks during key usage when the device is actively performing cryptographic operations.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Real-World Case Studies (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## 📚 Real-World Cryptanalytic Attacks

### Case Study 1: Breaking Enigma (WWII)

**The Challenge:**
- German military cipher machine
- 158 quintillion possible settings
- Changed daily

**The Attacks:**
- Known plaintext: Weather reports, standard phrases
- Operator mistakes: Repeated message keys
- Captured machines and codebooks
- Early computer (Bombe) for automation

**Lessons Learned:**
- Human factors often weakest link
- Patterns in plaintext help attacks
- Automation crucial for scale
- Never underestimate adversaries

### Case Study 2: Wi-Fi Security Evolution

**WEP (1997-2004)**
- 40/104-bit keys
- Weak IV usage in RC4
- Cracked in minutes
- Statistical attack on key stream

**WPA (2004-2006)**
- Temporal keys (TKIP)
- Still used RC4
- Dictionary attacks on PSK
- Better but not perfect

**WPA2 (2006-2018)**
- AES encryption
- CCMP protocol
- KRACK attack (2017)
- Still secure with patches

**WPA3 (2018-Present)**
- Simultaneous Authentication of Equals
- Forward secrecy
- Protection against offline attacks
- Dragonblood vulnerabilities patched

### Case Study 3: RSA-155 Factorization (1999)

**The Challenge:**
- 512-bit RSA key
- Standard at the time
- Considered secure

**The Attack:**
- Distributed computing
- 8000 MIPS-years
- 7 months calendar time
- Quadratic sieve algorithm

**Impact:**
- 512-bit RSA deprecated
- Move to 1024-bit minimum
- Now 2048-bit standard
- Highlighted key length importance

### Case Study 4: SHA-1 Collision (2017)

**SHAttered Attack:**
- First practical SHA-1 collision
- 9 quintillion computations
- $110,000 of cloud compute
- Two PDFs, same hash

**Technical Details:**
```
Input A: PDF with background X
Input B: PDF with background Y
SHA-1(A) = SHA-1(B) = same hash!
```

**Consequences:**
- Browsers reject SHA-1 certificates
- Git moved to hardened SHA-1
- Industry migration to SHA-256
- Proved theoretical attacks matter

### Case Study 5: Meltdown/Spectre (2018)

**The Vulnerabilities:**
- CPU speculative execution
- Side-channel leakage
- Affects most processors
- Breaks isolation boundaries

**Attack Impact:**
- Read kernel memory from userspace
- Extract passwords, keys
- JavaScript exploitation possible
- Cloud provider concerns

**Mitigation Chaos:**
- Operating system patches
- Microcode updates
- Performance impacts (5-30%)
- Ongoing variants discovered

### Key Takeaways

**1. Attacks Always Improve**
- Theoretical → Practical over time
- Computing power increases
- New techniques discovered
- Collaboration accelerates breaks

**2. Implementation Matters Most**
- Strong algorithms fail with weak implementation
- Side-channels everywhere
- Human factors critical
- Default settings crucial

**3. Defense in Depth Essential**
- No single protection sufficient
- Layer different defenses
- Plan for algorithm failure
- Monitor for anomalies

**4. Crypto-Agility Required**
- Algorithms become obsolete
- Quick migration capability
- Backward compatibility challenges
- Future-proofing impossible',
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Final Summary (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Summary: Cryptanalytic Attacks

### Key Takeaways

You've explored the dark art of cryptanalysis—understanding how cryptographic systems fail and how to defend against attacks. Remember: knowing how systems break makes you better at building unbreakable systems.

#### 🎯 **Attack Categories at a Glance**

**Classical Attacks**
- Frequency analysis for simple ciphers
- Brute force when key space is small
- Pattern recognition reveals structure
- Mathematical analysis breaks weak algorithms

**Implementation Attacks**
- Side-channels leak through physics
- Timing attacks exploit non-constant operations
- Power analysis reads electromagnetic signatures
- Fault injection causes revealing errors

**Protocol Attacks**
- Man-in-the-middle intercepts communications
- Downgrade attacks force weak crypto
- Replay attacks reuse valid messages
- Padding oracles decrypt byte by byte

### 📋 **Defense Strategy Matrix**

| Attack Type | Primary Defense | Secondary Defense | Monitoring |
|------------|-----------------|-------------------|------------|
| **Brute Force** | Large key space | Rate limiting | Failed attempts |
| **Side-Channel** | Constant-time code | Hardware countermeasures | Power anomalies |
| **Protocol** | Authenticated encryption | Perfect forward secrecy | Traffic patterns |
| **Implementation** | Security testing | Code review | Crash reports |
| **Quantum** | Post-quantum migration | Hybrid systems | Algorithm inventory |

### 🚀 **Action Plan for Security**

**Immediate Actions:**
1. Audit current cryptographic implementations
2. Identify timing-vulnerable code
3. Check for deprecated algorithms
4. Review protocol configurations

**Short-term Improvements:**
1. Implement constant-time operations
2. Add authentication to encryption
3. Enable perfect forward secrecy
4. Deploy monitoring systems

**Long-term Strategy:**
1. Build crypto-agility into architecture
2. Plan post-quantum migration
3. Regular security assessments
4. Incident response procedures

### 💡 **Remember**

> \"In cryptography, we trust math but verify implementation. The strongest algorithm fails if one timing leak reveals the key.\"

**Core Principles:**
- **Assume Breach**: Design assuming some crypto will fail
- **Layer Defenses**: No single point of failure
- **Monitor Everything**: Attacks leave traces
- **Stay Current**: Threats evolve rapidly
- **Test Continuously**: Find flaws before attackers

### 🛡️ **Building Resilient Systems**

The goal isn't perfect security—it's raising the cost of attack above the value of success. By understanding how attacks work, you can:

- Choose appropriate algorithms
- Implement them correctly
- Detect attack attempts
- Respond effectively
- Evolve with threats

**Your Cryptanalysis Principles:**
- Think like an attacker to defend better
- Implementation quality equals algorithm strength
- Side-channels are everywhere
- Protocols can undermine primitives
- Agility beats prediction

Cryptanalysis teaches humility—every system can fail. But with knowledge, vigilance, and proper defenses, you can build systems that withstand real-world attacks. The key is not preventing all attacks, but making them impractical, detectable, and recoverable.",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ];

        // Insert all blocks
        foreach ($studyNoteBlocks as $index => $block) {
            try {
                DB::table('study_note_blocks')->insert($block);
            } catch (\Exception $e) {
                $this->command->error('❌ Failed to insert block '.($index + 1).': '.$e->getMessage());
            }
        }

        $this->command->info('✓ D3L5 Cryptanalytic Attacks seeding completed successfully!');
    }

    /**
     * Get lesson ID by code
     */
    private function getTopicIdByCode(string $code): ?int
    {
        return DB::table('topics')->where('code', $code)->value('id');
    }

    /**
     * Create study note for a topic and return ID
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
                    'Identify and explain various cryptanalytic attack methods',
                    'Analyze classical and modern cryptanalysis techniques',
                    'Understand implementation vulnerabilities and side-channel attacks',
                    'Evaluate protocol-level weaknesses and attack vectors',
                    'Design defenses against known cryptographic attacks',
                    'Create comprehensive security strategies for cryptographic systems',
                ],
                'prerequisites' => [
                    'Understanding of basic cryptographic concepts',
                    'Familiarity with encryption algorithms',
                    'Knowledge of security protocols',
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
