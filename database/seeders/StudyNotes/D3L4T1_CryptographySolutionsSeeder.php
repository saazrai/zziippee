<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D3L4T1_CryptographySolutionsSeeder extends Seeder
{
    /**
     * Domain 3, Lesson 4: Cryptography Solutions
     * Study Notes Seeder
     *
     * This seeder creates comprehensive study notes covering cryptography solutions:
     * - Cryptographic Foundations
     * - Modern Cryptographic Systems
     * - Key Management & Distribution
     * - PKI & Digital Trust
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 3, Lesson 4: Cryptography Solutions...');

        // Find the topic by code - Cryptography Solutions covers multiple topics
        // We'll use Cryptographic Methods as the primary topic for this comprehensive seeder
        $topicId = $this->getTopicIdByCode('Cryptographic Methods');
        if (! $topicId) {
            $this->command->error('❌ Topic Cryptographic Methods not found. Please run CISSPSeeder first.');

            return;
        }

        // Create study note for the topic
        $studyNoteId = $this->createStudyNote(
            $topicId,
            'Cryptography Solutions: From Foundations to Modern Systems',
            'Master cryptographic systems from fundamental algorithms to modern implementations, including key management, PKI infrastructure, and digital trust frameworks.'
        );

        $timestamp = now();

        // Study Note Blocks
        $studyNoteBlocks = [
            // Introduction: Cryptographic Foundations (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## 🔤 Cryptographic Foundations

### Basic Cryptography Concepts

**Cryptography** is the practice of securing information by transforming it into an unreadable format for unauthorized users.

### 🗝️ Core Cryptographic Goals

**1. Confidentiality** 🔒
- Ensures only authorized parties can read the data
- Achieved through encryption
- Example: Encrypting credit card numbers in transit

**2. Integrity** ✓
- Ensures data hasn't been altered
- Achieved through hashing and digital signatures
- Example: Detecting if a file has been tampered with

**3. Authentication** 🆔
- Verifies the identity of users or systems
- Achieved through passwords, certificates, biometrics
- Example: Logging into your bank account

**4. Non-repudiation** 📝
- Prevents denial of actions
- Achieved through digital signatures
- Example: Digitally signed contracts

### 🔀 Types of Cryptography

**1. Symmetric Encryption (Secret Key)**
```
Same key for encryption and decryption
┌─────────┐  Encrypt  ┌─────────┐  Decrypt  ┌─────────┐
│Plaintext│ ───Key──→ │Ciphertext│ ───Key──→ │Plaintext│
└─────────┘           └─────────┘           └─────────┘
```

**Characteristics:**
- Fast and efficient
- Key distribution challenge
- Examples: AES, 3DES, Blowfish

**2. Asymmetric Encryption (Public Key)**
```
Different keys for encryption and decryption
┌─────────┐  Public   ┌─────────┐  Private  ┌─────────┐
│Plaintext│ ──Key───→ │Ciphertext│ ──Key───→ │Plaintext│
└─────────┘           └─────────┘           └─────────┘
```

**Characteristics:**
- Slower but solves key distribution
- Public key can be shared openly
- Examples: RSA, ECC, DSA

**3. Hash Functions (One-Way)**
```
Fixed-size output from any input
┌─────────┐  Hash    ┌─────────┐
│  Input  │ ──────→  │  Hash   │
└─────────┘          └─────────┘
     ↓                    ↓
\\\"Hello World\\\"  →  \\\"7f83b1657ff1\\\"
```

**Characteristics:**
- Cannot reverse to get original
- Small change = completely different hash
- Examples: SHA-256, SHA-3, MD5 (deprecated)",
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Symmetric Cryptography Deep Dive (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## 🔐 Symmetric Cryptography

### Understanding Symmetric Encryption

**Real-World Analogy**: Think of symmetric encryption like a physical lock and key. The same key that locks the door also unlocks it.

### Common Symmetric Algorithms

**1. AES (Advanced Encryption Standard)** ⭐
- Current gold standard
- Key sizes: 128, 192, 256 bits
- Block cipher (processes fixed-size blocks)
- Used everywhere: WiFi, HTTPS, disk encryption

**2. 3DES (Triple DES)** 📦
- Legacy system (being phased out)
- Applies DES three times
- 168-bit key (effective 112-bit)
- Still used in financial systems

**3. Stream Ciphers** 🌊
- Encrypt bit by bit
- Examples: RC4 (deprecated), ChaCha20
- Good for real-time communications

### Symmetric Encryption Modes

**Block Cipher Modes** determine how to encrypt data larger than one block:

**1. ECB (Electronic Codebook)** ❌
- Each block encrypted independently
- **Never use**: Patterns remain visible

**2. CBC (Cipher Block Chaining)** ✓
- Each block XORed with previous
- Requires IV (Initialization Vector)
- Common for file encryption

**3. CTR (Counter Mode)** ✓
- Turns block cipher into stream cipher
- Parallelizable (fast)
- Used in high-speed networks

**4. GCM (Galois/Counter Mode)** ⭐
- Provides encryption + authentication
- Modern best practice
- Used in TLS 1.3

### Key Management Challenges

**The Key Distribution Problem:**
- How do you securely share the secret key?
- Options:
  - Pre-shared keys (doesn't scale)
  - Key exchange protocols (Diffie-Hellman)
  - Key distribution centers
  - Out-of-band exchange",
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Quiz - Symmetric Cryptography (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'An organization needs to encrypt large video files for storage. Which symmetric encryption mode would provide the best performance while maintaining security?',
                    'options' => [
                        'ECB mode because it processes blocks independently',
                        'CTR mode because it can be parallelized',
                        'CBC mode because it chains blocks together',
                        'OFB mode because it creates a keystream',
                    ],
                    'correct_options' => ['CTR mode because it can be parallelized'],
                    'justifications' => [
                        'Incorrect! ECB mode is insecure and reveals patterns in data. It should never be used for any serious encryption, especially not for large files.',
                        'Correct! CTR (Counter) mode can be parallelized, allowing multiple blocks to be encrypted simultaneously for better performance. It maintains security with unique counter values.',
                        'Incorrect! CBC mode cannot be parallelized for encryption (each block depends on the previous). It\'s slower for large files compared to CTR.',
                        'Incorrect! OFB mode converts block ciphers to stream ciphers but cannot be parallelized. It offers no performance advantage for large files.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Asymmetric Cryptography (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## 🔑 Asymmetric Cryptography

### Public Key Infrastructure Fundamentals

**The Key Pair Concept:**
```
Key Generation:
┌─────────────────┐
│ Key Generation  │
│   Algorithm     │
└────────┬────────┘
         │
    ┌────┴────┐
    ↓         ↓
Public Key  Private Key
(Share)     (Keep Secret)
```

### Major Asymmetric Algorithms

**1. RSA (Rivest-Shamir-Adleman)**
- Based on factoring large prime numbers
- Key sizes: 2048, 3072, 4096 bits
- Uses:
  - Encryption (small data)
  - Digital signatures
  - Key exchange

**2. Elliptic Curve Cryptography (ECC)**
- Based on elliptic curve mathematics
- Smaller keys, same security (256-bit ECC ≈ 3072-bit RSA)
- Uses:
  - Mobile devices (less power)
  - IoT devices
  - Modern protocols

**3. Diffie-Hellman (DH)**
- Key agreement protocol
- Allows secure key exchange over insecure channel
- Variants:
  - DHE (Ephemeral - new keys each session)
  - ECDH (Elliptic Curve DH)

### Practical Applications

**Digital Signatures Process:**
```
Signing:
Document → Hash → Encrypt with Private Key → Digital Signature

Verification:
Signature → Decrypt with Public Key → Compare with Document Hash
```

**Hybrid Cryptography:**
Most systems combine symmetric and asymmetric:
1. Generate random symmetric key
2. Encrypt data with symmetric key (fast)
3. Encrypt symmetric key with recipient's public key
4. Send both encrypted data and encrypted key

**Example: HTTPS/TLS**
- Server certificate contains public key
- Client generates session key
- Session key encrypted with server's public key
- All data encrypted with session key

### Performance Considerations

| Operation | RSA-2048 | AES-256 | Ratio |
|-----------|----------|---------|-------|
| Encrypt 1MB | 300ms | 5ms | 60x slower |
| Decrypt 1MB | 300ms | 5ms | 60x slower |
| Sign/Verify | 10ms | N/A | - |

**Best Practice**: Use asymmetric for key exchange, symmetric for bulk encryption",
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Hash Functions and Digital Signatures (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## #️⃣ Hash Functions & Digital Signatures

### Cryptographic Hash Functions

**Properties of Secure Hash Functions:**

1. **One-Way** (Pre-image Resistance)
   - Cannot find input from hash
   - H(x) = y, cannot find x from y

2. **Collision Resistant**
   - Hard to find two inputs with same hash
   - Cannot find x₁, x₂ where H(x₁) = H(x₂)

3. **Avalanche Effect**
   - Small input change → large output change
   - "Hello" → completely different hash than "Hello!"

### Current Hash Standards

**SHA-2 Family:**
- SHA-224 (224-bit output)
- SHA-256 (256-bit output) ⭐ Most common
- SHA-384 (384-bit output)
- SHA-512 (512-bit output)

**SHA-3 (Keccak):**
- Latest standard (2015)
- Different construction (sponge function)
- Same output sizes as SHA-2
- Quantum-resistant properties

**Deprecated Algorithms:**
- MD5 ❌ (Broken - collisions found)
- SHA-1 ❌ (Deprecated - theoretical attacks)

### Message Authentication Codes (MAC)

**HMAC (Hash-based MAC):**
```
HMAC = Hash(Key + Hash(Key + Message))
```
- Provides integrity AND authentication
- Uses any hash function (HMAC-SHA256)
- Prevents tampering and verifies sender

### Digital Signature Implementation

**Complete Digital Signature Process:**

```
SIGNING:
1. Create message hash
   Message → SHA-256 → Hash
   
2. Encrypt hash with private key
   Hash → RSA Private Key → Signature
   
3. Attach signature to message
   [Message] + [Signature] → Send

VERIFICATION:
1. Decrypt signature with public key
   Signature → RSA Public Key → Hash₁
   
2. Hash received message
   Message → SHA-256 → Hash₂
   
3. Compare hashes
   Hash₁ = Hash₂ ? Valid : Invalid
```

### Applications and Use Cases

**Code Signing:**
- Software publishers sign executables
- OS verifies before running
- Prevents malware distribution

**Document Signing:**
- Legal documents (DocuSign)
- Contracts and agreements
- Audit trails

**Blockchain:**
- Transaction integrity
- Block linking
- Proof of work',
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Quiz - Hash and Signatures (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A software company wants to ensure their application updates are authentic and haven\'t been tampered with. Which cryptographic solution best meets this requirement?',
                    'options' => [
                        'Encrypt the software with AES-256',
                        'Generate SHA-256 hashes of the software',
                        'Digitally sign the software with the company\'s private key',
                        'Use HMAC with a pre-shared key',
                    ],
                    'correct_options' => ['Digitally sign the software with the company\'s private key'],
                    'justifications' => [
                        'Incorrect! Symmetric encryption provides confidentiality, not authenticity. It doesn\'t prove who created the software or if it\'s been modified.',
                        'Incorrect! Hash values alone verify integrity but don\'t prove origin. Anyone could generate a hash of modified software.',
                        'Correct! Digital signatures provide both integrity and authentication. Users verify with the company\'s public key, ensuring legitimate origin and no tampering.',
                        'Incorrect! HMAC requires pre-shared secret keys between the company and every user, which doesn\'t scale for public software distribution.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Key Management (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## 🔑 Advanced Key Management

### Key Lifecycle Management

**Complete Key Lifecycle:**

```
1. Generation     → Create strong keys
2. Distribution   → Securely deliver to users
3. Storage        → Protect at rest
4. Usage          → Control access/operations
5. Rotation       → Regular key changes
6. Archival       → Retain for compliance
7. Destruction    → Secure disposal
```

### Key Generation Best Practices

**Entropy Requirements:**
- True random number generators (TRNG)
- Hardware security modules (HSM)
- Sufficient entropy pool
- NIST SP 800-90A compliance

**Key Strength Recommendations (2024):**
```
Symmetric Keys:
├─ AES: 256-bit minimum
├─ Legacy: 168-bit 3DES (phase out)
└─ Future: Prepare for post-quantum

Asymmetric Keys:
├─ RSA: 3072-bit minimum
├─ ECC: 384-bit minimum (P-384)
└─ Post-Quantum: CRYSTALS-Kyber
```

### Key Storage Solutions

**1. Hardware Security Modules (HSM)**
- FIPS 140-2 Level 3/4 certified
- Tamper-resistant hardware
- High-speed crypto operations
- Key never leaves HSM

**2. Key Management Systems (KMS)**
- Centralized key management
- Policy enforcement
- Audit trails
- Integration APIs

**3. Trusted Platform Module (TPM)**
- Chip-based security
- Stores keys and certificates
- Measured boot
- Device attestation

### Key Distribution Strategies

**Modern Key Exchange Protocols:**

**1. Diffie-Hellman Variants:**
```
ECDHE (Elliptic Curve DH Ephemeral):
- Perfect Forward Secrecy
- New keys each session
- TLS 1.3 standard
```

**2. Key Encapsulation Mechanisms (KEM):**
```
Post-Quantum Safe:
- CRYSTALS-Kyber (NIST selected)
- Classic McEliece
- NTRU
```

**3. Quantum Key Distribution (QKD):**
- Uses quantum mechanics
- Detects eavesdropping
- Limited distance
- Expensive but ultra-secure

### Key Escrow and Recovery

**Enterprise Key Recovery:**
```
┌─────────────┐
│   User      │──┐
└─────────────┘  │    ┌──────────────┐
                 ├───→│ Encryption   │
┌─────────────┐  │    │ Key Split    │
│   Admin     │──┘    └──────┬───────┘
└─────────────┘               │
        │                     ↓
        │              ┌──────────────┐
        └─────────────→│ Key Recovery │
                       │   Database   │
                       └──────────────┘
```

**Split Knowledge Implementation:**
- Key split into n shares
- Need k shares to reconstruct (k-of-n)
- Shamir's Secret Sharing
- No single point of failure",
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: PKI Architecture (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## 🏛️ Public Key Infrastructure (PKI)

### PKI Components and Architecture

**Complete PKI Ecosystem:**

```
┌─────────────────────────────────────────────────┐
│                Root CA                          │
│        (Offline, Air-gapped)                    │
└────────────────┬───────────────────────────────┘
                 │ Issues certificates to
        ┌────────┴────────┬──────────────┐
        ↓                 ↓              ↓
┌───────────────┐ ┌───────────────┐ ┌───────────────┐
│ Intermediate  │ │ Intermediate  │ │ Intermediate  │
│     CA 1      │ │     CA 2      │ │     CA 3      │
└───────┬───────┘ └───────┬───────┘ └───────┬───────┘
        │                 │                 │
        └────────┬────────┴────────┬────────┘
                 ↓                 ↓
         ┌──────────────┐  ┌──────────────┐
         │ End-Entity   │  │ End-Entity   │
         │ Certificates │  │ Certificates │
         └──────────────┘  └──────────────┘
```

### Certificate Lifecycle

**1. Certificate Request (CSR):**
```
Subject Info + Public Key → CSR → CA Validation → Certificate
```

**2. Certificate Contents:**
- Version (X.509 v3)
- Serial Number
- Signature Algorithm
- Issuer DN
- Validity Period
- Subject DN
- Public Key
- Extensions
  - Key Usage
  - Extended Key Usage
  - Subject Alternative Names
  - CRL Distribution Points

**3. Certificate Validation:**
```
1. Check signature (CA's public key)
2. Verify chain to trusted root
3. Check validity dates
4. Verify revocation status
5. Validate key usage
6. Check constraints
```

### Trust Models

**1. Hierarchical Trust (Traditional PKI)**
- Single root of trust
- Tree structure
- Clear authority
- Used by: Web PKI, Enterprise PKI

**2. Web of Trust (PGP Model)**
- Peer-to-peer trust
- No central authority
- Trust relationships
- Used by: PGP/GPG

**3. Bridge Trust Model**
- Connects separate PKIs
- Cross-certification
- Federation
- Used by: Government PKI

### Certificate Revocation

**Revocation Mechanisms:**

**1. Certificate Revocation List (CRL):**
- Periodic list publication
- Can be large
- Cached locally
- Delta CRLs for updates

**2. Online Certificate Status Protocol (OCSP):**
- Real-time checking
- Smaller bandwidth
- Privacy concerns
- OCSP stapling solution

**Revocation Reasons:**
- Key compromise
- CA compromise
- Affiliation change
- Superseded
- Cessation of operation
- Certificate hold

### Modern PKI Challenges

**Certificate Transparency (CT):**
- Public logs of certificates
- Detects rogue certificates
- Required for web browsers
- Merkle tree structure

**Certificate Pinning:**
- Applications expect specific certificates
- Prevents MITM attacks
- Complicates certificate rotation
- HTTP Public Key Pinning (HPKP)

**Short-Lived Certificates:**
- 90-day certificates (Let's Encrypt)
- Reduces revocation need
- Automation required
- DevOps integration",
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Quiz - PKI and Key Management (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'An organization\'s root CA private key was potentially compromised. What is the MOST critical immediate action?',
                    'options' => [
                        'Revoke all end-entity certificates and reissue them',
                        'Generate a new root CA key pair and certificate',
                        'Implement HSM for the root CA immediately',
                        'Revoke the root CA certificate and all certificates in its chain',
                    ],
                    'correct_options' => ['Revoke the root CA certificate and all certificates in its chain'],
                    'justifications' => [
                        'Incorrect! Reissuing end-entity certificates without revoking the compromised root leaves all existing certificates exploitable by the attacker.',
                        'Incorrect! Generating a new root key helps for future certificates but doesn\'t address the compromised certificates already in circulation.',
                        'Incorrect! HSM implementation is important for future protection but doesn\'t address the immediate crisis of a compromised root CA.',
                        'Correct! You must revoke the root certificate and ALL certificates in its chain immediately. This breaks the entire trust chain and prevents exploitation.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Introduction: Modern Cryptography and Future Trends (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## 🚀 Modern Cryptography & Future Trends

### Post-Quantum Cryptography

**The Quantum Threat:**
- Shor's algorithm breaks RSA/ECC
- Grover's algorithm weakens symmetric crypto
- Timeline: 10-20 years (or sooner)
- \"Harvest now, decrypt later\" attacks

**NIST Post-Quantum Standards (2024):**

**1. CRYSTALS-Kyber (Key Encapsulation)**
- Lattice-based cryptography
- Key sizes: 512, 768, 1024
- Replaces RSA/ECDH

**2. CRYSTALS-Dilithium (Digital Signatures)**
- Also lattice-based
- Signature sizes larger than RSA
- High security assurance

**3. FALCON (Digital Signatures)**
- Compact signatures
- Fast verification
- Good for constrained devices

**4. SPHINCS+ (Hash-based Signatures)**
- Stateless signatures
- Very conservative security
- Large signature size

### Homomorphic Encryption

**Computing on Encrypted Data:**
```
Encrypted(A) + Encrypted(B) = Encrypted(A+B)
Encrypted(A) × Encrypted(B) = Encrypted(A×B)
```

**Types:**
- **Partial**: One operation (addition OR multiplication)
- **Somewhat**: Limited operations
- **Fully (FHE)**: Unlimited operations

**Applications:**
- Cloud computing privacy
- Secure multi-party computation
- Privacy-preserving ML
- Encrypted databases

### Zero-Knowledge Proofs

**Prove Knowledge Without Revealing It:**

**Example - Age Verification:**
```
Prover: \"I'm over 21\"
Verifier: \"Prove it\"
Prover: [Zero-knowledge proof]
Verifier: \"Verified, but I don't know your actual age\"
```

**Types:**
- **Interactive**: Multiple rounds
- **Non-interactive (NIZK)**: Single proof
- **zk-SNARKs**: Succinct proofs
- **zk-STARKs**: Transparent setup

### Quantum Cryptography

**Quantum Key Distribution (QKD):**
- Uses quantum properties
- Detects eavesdropping
- BB84 protocol
- Commercial systems available

**Advantages:**
- Information-theoretic security
- Future-proof
- Eavesdropping detection

**Limitations:**
- Distance limited (~100km)
- Expensive equipment
- Low key rates
- Point-to-point only

### Cryptographic Agility

**Preparing for Algorithm Transitions:**

```yaml
Crypto-Agile Architecture:
  Design:
    - Abstract crypto interfaces
    - Pluggable algorithms
    - Version negotiation
    - Graceful degradation
  
  Implementation:
    - Algorithm inventory
    - Key length parameters
    - Update mechanisms
    - Backward compatibility
  
  Operations:
    - Algorithm monitoring
    - Deprecation planning
    - Migration strategies
    - Testing frameworks
```

**Best Practices:**
1. Don't hardcode algorithms
2. Support multiple algorithms
3. Plan for key size increases
4. Monitor cryptographic research
5. Test migration procedures",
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
                    'markdown' => "## 📚 Real-World Cryptographic Case Studies

### Case Study 1: The Heartbleed Vulnerability (2014)

**What Happened:**
- OpenSSL implementation flaw
- Allowed reading server memory
- Exposed private keys and data
- Affected 17% of secure web servers

**Cryptographic Lessons:**
- Implementation matters as much as algorithms
- Regular security audits essential
- Key rotation after incidents
- Perfect Forward Secrecy importance

**Response:**
```
Immediate Actions:
1. Patch OpenSSL
2. Revoke certificates
3. Generate new keys
4. Force password resets
5. Implement PFS
```

### Case Study 2: WhatsApp End-to-End Encryption

**Implementation:**
- Signal Protocol (Double Ratchet)
- Forward secrecy
- Future secrecy
- Deniable authentication

**Architecture:**
```
Initial Key Exchange:
├─ ECDH for shared secret
├─ X3DH for async messaging
└─ Prekeys on server

Message Encryption:
├─ AES-256 in CBC mode
├─ HMAC-SHA256 for integrity
├─ New keys each message
└─ Deleted after use
```

**Success Factors:**
- Transparent to users
- Automatic key management
- Default encryption
- Backup encryption

### Case Study 3: Estonian Digital Identity

**National PKI Implementation:**
- Every citizen has smart card
- Digital signatures legally binding
- 99% of services online
- Blockchain for integrity

**Components:**
- RSA-2048 authentication key
- RSA-2048 signing key
- Mobile-ID alternative
- Time-stamping service

**Results:**
- 98% adoption rate
- Saves 2% of GDP annually
- Enables digital voting
- Cross-border recognition

### Case Study 4: Let's Encrypt Revolution

**Disrupting Certificate Industry:**
- Free SSL/TLS certificates
- Automated issuance (ACME)
- 90-day validity
- Domain validation only

**Impact:**
- HTTPS adoption: 40% → 90%
- Automation culture
- DevOps integration
- Security democratization

**Technical Innovation:**
```
ACME Protocol:
1. Account creation
2. Domain validation
3. Certificate request
4. Challenge-response
5. Certificate issuance
6. Automated renewal
```

### Lessons Learned

**1. Cryptography is Hard**
- Use standard libraries
- Don't roll your own crypto
- Implementation vulnerabilities common
- Regular updates critical

**2. Usability Matters**
- Transparent encryption succeeds
- Automatic key management
- Secure defaults
- Clear failure modes

**3. Scale Requires Automation**
- Manual processes don't scale
- Automation enables adoption
- Standards drive interoperability
- Free/open solutions win

**4. Prepare for Change**
- Algorithms become obsolete
- Quantum computing coming
- Crypto-agility essential
- Migration planning critical",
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
                    'markdown' => "## Summary: Cryptography Solutions

### Key Takeaways

You've mastered the essential cryptographic solutions that protect our digital world, from fundamental algorithms to cutting-edge quantum-resistant systems.

#### 🎯 **Core Cryptographic Concepts**

**Symmetric Cryptography**
- Fast bulk encryption (AES-256)
- Key distribution challenges
- Block cipher modes (GCM preferred)
- Session key generation

**Asymmetric Cryptography**
- Public/private key pairs
- Digital signatures
- Key exchange protocols
- Hybrid cryptography benefits

**Hash Functions**
- One-way transformations
- Integrity verification
- SHA-256/SHA-3 standards
- HMAC for authentication

**Key Management**
- Complete lifecycle control
- HSM for critical keys
- Automated rotation
- Secure destruction

### 📋 **Cryptographic Decision Matrix**

| Requirement | Solution | Key Size | Example Use |
|------------|----------|----------|-------------|
| **Bulk Encryption** | AES-GCM | 256-bit | File/disk encryption |
| **Key Exchange** | ECDHE | 384-bit | TLS handshake |
| **Digital Signatures** | RSA/ECDSA | 3072/384 | Code signing |
| **Integrity Check** | SHA-256 | 256-bit | File verification |
| **Authentication** | HMAC-SHA256 | 256-bit | API security |
| **Future-Proof** | CRYSTALS-Kyber | 1024 | Post-quantum ready |

### 🚀 **Implementation Strategy**

**Immediate Actions:**
1. Inventory current cryptographic usage
2. Identify deprecated algorithms (MD5, SHA-1, DES)
3. Plan migration to modern standards
4. Implement crypto-agility

**Short-term Goals:**
1. Deploy HSM for critical keys
2. Automate certificate management
3. Implement Perfect Forward Secrecy
4. Enable Certificate Transparency

**Long-term Planning:**
1. Prepare post-quantum migration
2. Evaluate homomorphic encryption
3. Consider quantum key distribution
4. Build crypto-agile architecture

### 💡 **Remember**

> \"Cryptography is the cornerstone of information security, but it's not a silver bullet. Strong cryptography with poor implementation or key management is like a vault with an unlocked door.\"

**Your Cryptographic Principles:**
- Never implement cryptographic algorithms yourself
- Always use well-tested, standard libraries
- Plan for algorithm obsolescence
- Automate key and certificate management
- Monitor for vulnerabilities and updates
- Design systems to be crypto-agile

### 🔐 **The Future is Quantum-Safe**

The cryptographic landscape is evolving rapidly. Today's secure algorithms may be tomorrow's vulnerabilities. By understanding both current solutions and emerging technologies, you're prepared to:

- Protect today's data with proven algorithms
- Prepare for tomorrow's quantum threats
- Implement robust key management systems
- Build flexible, adaptable architectures
- Lead cryptographic transformation initiatives

Cryptography isn't just about mathematics and algorithms—it's about protecting what matters most in our interconnected world. Master these concepts, and you master the foundation of digital security.",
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

        $this->command->info('✓ D3L4 Cryptography Solutions seeding completed successfully!');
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
                    'Understand symmetric and asymmetric cryptography principles',
                    'Apply appropriate cryptographic algorithms to security requirements',
                    'Implement secure key management practices',
                    'Design and evaluate PKI architectures',
                    'Analyze modern cryptographic challenges and solutions',
                    'Prepare for post-quantum cryptography transition',
                ],
                'prerequisites' => [
                    'Basic understanding of information security',
                    'Familiarity with mathematical concepts',
                    'Knowledge of network protocols',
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
