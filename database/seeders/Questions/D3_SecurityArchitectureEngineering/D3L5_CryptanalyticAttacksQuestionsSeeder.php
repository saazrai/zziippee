<?php

namespace Database\Seeders\Questions\D3_SecurityArchitectureEngineering;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D3L5_CryptanalyticAttacksQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D3L5 Cryptanalytic Attacks Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Brute Force - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'A brute force attack against encryption involves:',
                'options' => [
                    'Using social engineering',
                    'Trying every possible key',
                    'Exploiting software bugs',
                    'Network scanning',
                ],
                'correct_options' => ['Trying every possible key'],
                'justifications' => [
                    'Incorrect. Social engineering targets people, not crypto.',
                    'Correct! Brute force systematically tries all possible keys until finding the correct one.',
                    'Incorrect. This is vulnerability exploitation.',
                    'Incorrect. Network scanning is reconnaissance.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Brute Force Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Brute Force', 'Exhaustive Search', 'Key Space'],
                    'tags' => ['brute-force', 'cryptanalysis'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ciphertext Only - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'In a ciphertext-only attack, the attacker has access to:',
                'options' => [
                    'Only encrypted messages',
                    'Plaintext and ciphertext pairs',
                    'The encryption algorithm',
                    'The encryption key',
                ],
                'correct_options' => ['Only encrypted messages'],
                'justifications' => [
                    'Correct! Ciphertext-only attacks work with just the encrypted data, no plaintext available.',
                    'Incorrect. This describes known-plaintext attacks.',
                    'Incorrect. Algorithm knowledge is assumed in Kerckhoffs\' principle.',
                    'Incorrect. Having the key means no attack is needed.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Ciphertext Only Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Ciphertext-Only', 'Cryptanalysis Types', 'Attack Models'],
                    'tags' => ['ciphertext-only', 'attack-types'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Known Plaintext - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Known-plaintext attacks are effective against:',
                'options' => [
                    'One-time pads',
                    'Weak ciphers with predictable patterns',
                    'Hash functions',
                    'Digital signatures',
                ],
                'correct_options' => ['Weak ciphers with predictable patterns'],
                'justifications' => [
                    'Incorrect. OTP is immune to known-plaintext attacks.',
                    'Correct! Weak ciphers may reveal patterns when plaintext-ciphertext pairs are analyzed.',
                    'Incorrect. Hash functions are one-way.',
                    'Incorrect. Signatures use different cryptographic properties.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Known Plaintext Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Known-Plaintext', 'Pattern Analysis', 'Cipher Weakness'],
                    'tags' => ['known-plaintext', 'patterns'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Frequency Analysis - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Frequency analysis is **MOST** effective against:',
                'options' => [
                    'AES encryption',
                    'Simple substitution ciphers',
                    'One-time pads',
                    'Hash functions',
                ],
                'correct_options' => ['Simple substitution ciphers'],
                'justifications' => [
                    'Incorrect. AES resists frequency analysis.',
                    'Correct! Substitution ciphers preserve letter frequency patterns, making them vulnerable to statistical analysis.',
                    'Incorrect. OTP has perfect secrecy.',
                    'Incorrect. Hashes don\'t preserve frequency patterns.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Frequency Analysis',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Frequency Analysis', 'Statistical Attacks', 'Classical Ciphers'],
                    'tags' => ['frequency-analysis', 'statistics'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Chosen Ciphertext - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Chosen-ciphertext attacks require the attacker to:',
                'options' => [
                    'Only observe encrypted traffic',
                    'Submit ciphertexts and observe decryptions',
                    'Know the encryption key',
                    'Control the network',
                ],
                'correct_options' => ['Submit ciphertexts and observe decryptions'],
                'justifications' => [
                    'Incorrect. This is passive observation only.',
                    'Correct! Attackers choose ciphertexts to decrypt, learning about the cryptosystem from results.',
                    'Incorrect. Key knowledge eliminates need for attacks.',
                    'Incorrect. Network control isn\'t specifically required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Chosen Ciphertext Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Chosen-Ciphertext', 'Adaptive Attacks', 'Oracle Attacks'],
                    'tags' => ['chosen-ciphertext', 'active-attacks'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Implementation Attacks - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Implementation attacks target:',
                'options' => [
                    'Mathematical weaknesses in algorithms',
                    'How cryptography is coded and deployed',
                    'User passwords',
                    'Network protocols only',
                ],
                'correct_options' => ['How cryptography is coded and deployed'],
                'justifications' => [
                    'Incorrect. This describes algorithmic attacks.',
                    'Correct! Implementation attacks exploit flaws in how crypto is programmed, not the math itself.',
                    'Incorrect. Password attacks are different.',
                    'Incorrect. Implementation includes but isn\'t limited to protocols.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Implementation Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Implementation Flaws', 'Coding Errors', 'Deployment Issues'],
                    'tags' => ['implementation', 'vulnerabilities'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Side Channel - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Side-channel attacks can extract secrets by measuring:',
                'options' => [
                    'Only network traffic',
                    'Power consumption, timing, or electromagnetic emissions',
                    'User behavior only',
                    'File sizes only',
                ],
                'correct_options' => ['Power consumption, timing, or electromagnetic emissions'],
                'justifications' => [
                    'Incorrect. Side channels go beyond network observation.',
                    'Correct! Physical emanations during crypto operations can leak information about keys or data.',
                    'Incorrect. User behavior is social engineering.',
                    'Incorrect. File size is metadata, not side channel.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Side Channel Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Side Channels', 'Power Analysis', 'TEMPEST'],
                    'tags' => ['side-channel', 'physical-attacks'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Fault Injection - Hard (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Fault injection attacks against smart cards might use:',
                'options' => [
                    'Social engineering',
                    'Voltage glitches or laser pulses',
                    'Password guessing',
                    'Network sniffing',
                ],
                'correct_options' => ['Voltage glitches or laser pulses'],
                'justifications' => [
                    'Incorrect. This targets humans, not hardware.',
                    'Correct! Physical faults can cause computation errors revealing cryptographic secrets.',
                    'Incorrect. Not a fault injection technique.',
                    'Incorrect. Network observation isn\'t fault injection.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Fault Injection Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Fault Injection', 'Hardware Attacks', 'Smart Card Security'],
                    'tags' => ['fault-injection', 'hardware'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Timing Attacks - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Timing attacks exploit:',
                'options' => [
                    'Clock synchronization errors',
                    'Variations in execution time based on secret data',
                    'Time zone differences',
                    'Timestamp forgery',
                ],
                'correct_options' => ['Variations in execution time based on secret data'],
                'justifications' => [
                    'Incorrect. Not about clock sync.',
                    'Correct! Different inputs cause measurable timing differences that can reveal secret keys.',
                    'Incorrect. Time zones aren\'t cryptographic.',
                    'Incorrect. Timestamp issues are different attacks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Timing Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Timing Analysis', 'Cache Timing', 'Constant Time'],
                    'tags' => ['timing-attacks', 'side-channel'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // MITM - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Man-in-the-middle attacks on key exchange can be prevented by:',
                'options' => [
                    'Using faster networks',
                    'Authenticating the communicating parties',
                    'Using smaller keys',
                    'Avoiding encryption',
                ],
                'correct_options' => ['Authenticating the communicating parties'],
                'justifications' => [
                    'Incorrect. Speed doesn\'t prevent MITM.',
                    'Correct! Authentication ensures you\'re exchanging keys with the intended party, not an attacker.',
                    'Incorrect. Key size doesn\'t affect MITM.',
                    'Incorrect. This makes things worse.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'MITM Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['MITM', 'Key Exchange', 'Authentication'],
                    'tags' => ['mitm', 'key-exchange'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Pass the Hash - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Pass-the-hash attacks are successful because:',
                'options' => [
                    'Passwords are weak',
                    'Authentication protocols accept hashes directly',
                    'Networks are slow',
                    'Encryption is broken',
                ],
                'correct_options' => ['Authentication protocols accept hashes directly'],
                'justifications' => [
                    'Incorrect. Hash strength is irrelevant if protocol accepts it.',
                    'Correct! Some protocols authenticate using password hashes without requiring the plaintext password.',
                    'Incorrect. Network speed doesn\'t matter.',
                    'Incorrect. Encryption isn\'t involved.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Pass the Hash Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Pass-the-Hash', 'NTLM', 'Authentication Protocols'],
                    'tags' => ['pass-the-hash', 'authentication'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Kerberos Attacks - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Golden ticket attacks in Kerberos exploit:',
                'options' => [
                    'Weak user passwords',
                    'Compromised domain controller keys',
                    'Network timeouts',
                    'DNS poisoning',
                ],
                'correct_options' => ['Compromised domain controller keys'],
                'justifications' => [
                    'Incorrect. Golden tickets bypass password checks.',
                    'Correct! With the KRBTGT hash, attackers can forge any Kerberos ticket, gaining domain-wide access.',
                    'Incorrect. Timing isn\'t the vulnerability.',
                    'Incorrect. DNS isn\'t directly involved.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Kerberos Exploitation',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Golden Ticket', 'Kerberos Security', 'KRBTGT'],
                    'tags' => ['kerberos', 'golden-ticket'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ransomware - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Ransomware typically uses which cryptographic approach?',
                'options' => [
                    'Weak encryption for easy recovery',
                    'Hybrid encryption with asymmetric and symmetric',
                    'No encryption, just file deletion',
                    'Hash functions only',
                ],
                'correct_options' => ['Hybrid encryption with asymmetric and symmetric'],
                'justifications' => [
                    'Incorrect. Strong encryption prevents recovery without payment.',
                    'Correct! Ransomware uses symmetric crypto for speed and asymmetric to protect the symmetric keys.',
                    'Incorrect. Encryption is core to ransomware.',
                    'Incorrect. Hashes can\'t encrypt files.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Ransomware Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Ransomware', 'Hybrid Encryption', 'Crypto-malware'],
                    'tags' => ['ransomware', 'malware'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Attack Complexity - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When evaluating cryptographic strength, which attack requires the **LEAST** attacker capability?',
                'options' => [
                    'Differential fault analysis',
                    'Ciphertext-only attack',
                    'Chosen-plaintext attack',
                    'Power analysis attack',
                ],
                'correct_options' => ['Ciphertext-only attack'],
                'justifications' => [
                    'Incorrect. Requires physical access and equipment.',
                    'Correct! Ciphertext-only requires just intercepted encrypted data, the most realistic scenario.',
                    'Incorrect. Requires ability to encrypt chosen data.',
                    'Incorrect. Requires physical access and equipment.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Ciphertext Only Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Attack Models', 'Threat Assessment', 'Capability Requirements'],
                    'tags' => ['attack-models', 'evaluation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Defense Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design defenses against side-channel attacks. The **MOST** comprehensive approach includes:',
                'options' => [
                    'Faster processors only',
                    'Constant-time algorithms, power analysis resistance, and physical shielding',
                    'Network firewalls',
                    'Stronger passwords',
                ],
                'correct_options' => ['Constant-time algorithms, power analysis resistance, and physical shielding'],
                'justifications' => [
                    'Incorrect. Speed doesn\'t prevent side channels.',
                    'Correct! Complete defense requires algorithmic (constant-time), electrical (power smoothing), and physical (EM shielding) countermeasures.',
                    'Incorrect. Network security doesn\'t address physical emanations.',
                    'Incorrect. Passwords don\'t affect side channels.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Side Channel Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Side Channel Defense', 'Countermeasures', 'Secure Implementation'],
                    'tags' => ['defense', 'side-channel'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100...
            // Key Length vs Brute Force - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Doubling the key length of a symmetric cipher increases brute force difficulty by:',
                'options' => [
                    'Double',
                    '2^n times (where n is added bits)',
                    'Four times',
                    'No change',
                ],
                'correct_options' => ['2^n times (where n is added bits)'],
                'justifications' => [
                    'Incorrect. Cryptographic strength grows exponentially.',
                    'Correct! Each additional bit doubles the keyspace, so n bits multiply difficulty by 2^n.',
                    'Incorrect. This underestimates exponential growth.',
                    'Incorrect. Longer keys significantly increase difficulty.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Brute Force Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Key Length', 'Exponential Growth', 'Brute Force Resistance'],
                    'tags' => ['key-length', 'brute-force'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Rainbow Tables - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Rainbow table attacks are defeated by:',
                'options' => [
                    'Longer passwords only',
                    'Adding salt to password hashes',
                    'Using weaker hash functions',
                    'Encrypting the hash',
                ],
                'correct_options' => ['Adding salt to password hashes'],
                'justifications' => [
                    'Incorrect. Tables can include long passwords.',
                    'Correct! Salts make each hash unique, preventing precomputed rainbow table attacks.',
                    'Incorrect. Weaker hashes are more vulnerable.',
                    'Incorrect. This doesn\'t make sense cryptographically.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Implementation Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Rainbow Tables', 'Password Hashing', 'Salt'],
                    'tags' => ['rainbow-tables', 'passwords'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Differential Cryptanalysis - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Differential cryptanalysis analyzes:',
                'options' => [
                    'Time differences in operations',
                    'How input differences affect output differences',
                    'Power consumption patterns',
                    'Network traffic patterns',
                ],
                'correct_options' => ['How input differences affect output differences'],
                'justifications' => [
                    'Incorrect. This describes timing attacks.',
                    'Correct! Differential cryptanalysis studies how XOR differences in plaintexts propagate through encryption.',
                    'Incorrect. This is power analysis.',
                    'Incorrect. This is traffic analysis.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Known Plaintext Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Differential Cryptanalysis', 'Block Cipher Analysis', 'Biham-Shamir'],
                    'tags' => ['differential', 'cryptanalysis'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Birthday Attack - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Birthday attacks against hash functions exploit:',
                'options' => [
                    'Weak passwords',
                    'Probability of collisions in limited space',
                    'Implementation bugs',
                    'Network vulnerabilities',
                ],
                'correct_options' => ['Probability of collisions in limited space'],
                'justifications' => [
                    'Incorrect. Not about password strength.',
                    'Correct! Birthday paradox means collisions are likely with far fewer attempts than full keyspace.',
                    'Incorrect. This is mathematical, not implementation.',
                    'Incorrect. Birthday attacks are cryptographic.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Brute Force Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Birthday Attack', 'Hash Collisions', 'Birthday Paradox'],
                    'tags' => ['birthday-attack', 'hash'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Padding Oracle - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Padding oracle attacks exploit:',
                'options' => [
                    'Weak padding passwords',
                    'Error messages revealing padding validity',
                    'Extra space in files',
                    'Memory padding',
                ],
                'correct_options' => ['Error messages revealing padding validity'],
                'justifications' => [
                    'Incorrect. Not about passwords.',
                    'Correct! Different error messages for padding vs decryption failures leak information enabling decryption.',
                    'Incorrect. Not about file storage.',
                    'Incorrect. Not about memory alignment.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Chosen Ciphertext Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Padding Oracle', 'CBC Mode', 'Error Messages'],
                    'tags' => ['padding-oracle', 'cbc'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cache Timing - Hard (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Cache timing attacks can recover AES keys by:',
                'options' => [
                    'Breaking AES mathematics',
                    'Measuring memory access patterns',
                    'Guessing passwords',
                    'Intercepting network traffic',
                ],
                'correct_options' => ['Measuring memory access patterns'],
                'justifications' => [
                    'Incorrect. AES math remains secure.',
                    'Correct! Cache hits/misses during table lookups create timing variations revealing key bits.',
                    'Incorrect. Not about passwords.',
                    'Incorrect. Attack targets local computation.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Timing Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Cache Timing', 'AES Tables', 'Microarchitectural Attacks'],
                    'tags' => ['cache-timing', 'aes'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // DPA vs SPA - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Differential Power Analysis (DPA) differs from Simple Power Analysis (SPA) by:',
                'options' => [
                    'Requiring more expensive equipment',
                    'Using statistical analysis of multiple operations',
                    'Being less accurate',
                    'Only working on smart cards',
                ],
                'correct_options' => ['Using statistical analysis of multiple operations'],
                'justifications' => [
                    'Incorrect. Equipment needs are similar.',
                    'Correct! DPA uses statistics across many operations to extract signals SPA cannot detect in single traces.',
                    'Incorrect. DPA is more powerful than SPA.',
                    'Incorrect. Both work on various devices.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Side Channel Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['DPA', 'SPA', 'Power Analysis'],
                    'tags' => ['dpa', 'power-analysis'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Glitch Attacks - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Clock glitch attacks cause security failures by:',
                'options' => [
                    'Slowing down the system',
                    'Causing instructions to execute incorrectly',
                    'Increasing power consumption',
                    'Breaking the clock',
                ],
                'correct_options' => ['Causing instructions to execute incorrectly'],
                'justifications' => [
                    'Incorrect. Glitches are brief disruptions.',
                    'Correct! Momentary clock glitches can skip security checks or corrupt cryptographic operations.',
                    'Incorrect. Power is a side effect, not the goal.',
                    'Incorrect. Clock remains functional.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Fault Injection Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Clock Glitching', 'Fault Injection', 'Hardware Security'],
                    'tags' => ['glitch', 'fault-injection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Downgrade Attacks - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Protocol downgrade attacks force systems to:',
                'options' => [
                    'Use newer protocols',
                    'Use weaker cryptographic options',
                    'Upgrade their software',
                    'Increase key sizes',
                ],
                'correct_options' => ['Use weaker cryptographic options'],
                'justifications' => [
                    'Incorrect. Downgrades go to older/weaker versions.',
                    'Correct! Attackers force negotiation of older, vulnerable protocol versions or weak cipher suites.',
                    'Incorrect. This would be an upgrade attack.',
                    'Incorrect. Downgrades reduce security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'MITM Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Downgrade Attacks', 'Protocol Negotiation', 'SSL Stripping'],
                    'tags' => ['downgrade', 'protocols'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Silver Ticket - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Silver ticket attacks in Kerberos differ from golden tickets by:',
                'options' => [
                    'Being more powerful',
                    'Targeting specific services rather than domain-wide access',
                    'Requiring no hashes',
                    'Being easier to detect',
                ],
                'correct_options' => ['Targeting specific services rather than domain-wide access'],
                'justifications' => [
                    'Incorrect. Silver tickets have limited scope.',
                    'Correct! Silver tickets forge service tickets for specific resources using service account hashes.',
                    'Incorrect. Service account hash is required.',
                    'Incorrect. Both are difficult to detect.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Kerberos Exploitation',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Silver Ticket', 'Service Tickets', 'Kerberos Attacks'],
                    'tags' => ['silver-ticket', 'kerberos'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ransomware Evolution - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Modern ransomware has evolved to include data exfiltration because:',
                'options' => [
                    'Encryption is too slow',
                    'Backups reduce encryption-only effectiveness',
                    'Networks are faster',
                    'Crypto is weaker',
                ],
                'correct_options' => ['Backups reduce encryption-only effectiveness'],
                'justifications' => [
                    'Incorrect. Encryption speed has improved.',
                    'Correct! With good backups, victims can restore without paying, so attackers now threaten data exposure.',
                    'Incorrect. Not the primary driver.',
                    'Incorrect. Crypto remains strong.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Ransomware Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Double Extortion', 'Ransomware Evolution', 'Data Breach'],
                    'tags' => ['ransomware', 'evolution'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Combined Attack Strategy - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an attack strategy against a poorly implemented crypto system. The **MOST** effective approach would:',
                'options' => [
                    'Only use brute force',
                    'Combine implementation flaws, side channels, and protocol weaknesses',
                    'Focus solely on mathematical attacks',
                    'Wait for quantum computers',
                ],
                'correct_options' => ['Combine implementation flaws, side channels, and protocol weaknesses'],
                'justifications' => [
                    'Incorrect. Brute force is often impractical.',
                    'Correct! Real attacks exploit multiple weaknesses: bad randomness, timing leaks, protocol flaws, etc., in combination.',
                    'Incorrect. Math attacks rarely succeed alone.',
                    'Incorrect. Current systems are vulnerable now.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Implementation Attacks',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptanalytic Attacks',
                    'references' => ['Combined Attacks', 'Attack Strategies', 'Vulnerability Chains'],
                    'tags' => ['combined-attacks', 'strategy'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Process each question
        DB::transaction(function () use ($questions) {
            foreach ($questions as $index => $questionData) {
                try {
                    // Extract topic code before creating question
                    $topicCode = $questionData['topic_code'];
                    unset($questionData['topic_code']);

                    // Create the question
                    $question = Question::create($questionData);

                    // Link to topic using topic code
                    $topic = DB::table('topics')->where('code', $topicCode)->first();
                    if ($topic) {
                        DB::table('question_topic')->insert([
                            'question_id' => $question->id,
                            'topic_id' => $topic->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        $this->command->warn("Topic not found for code: {$topicCode}");
                    }

                } catch (\Exception $e) {
                    $this->command->error("Error creating question at index {$index}: ".$e->getMessage());
                }
            }
        });

        $this->command->info('✓ D3L5 Cryptanalytic Attacks Questions seeded successfully!');
    }
}
