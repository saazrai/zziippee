<?php

namespace Database\Seeders\Questions\D3_SecurityArchitectureEngineering;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D3L4_CryptographySolutionsQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D3L4 Cryptography Solutions Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Symmetric Cryptography - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Symmetric encryption uses:',
                'options' => [
                    'Different keys for encryption and decryption',
                    'The same key for encryption and decryption',
                    'No keys at all',
                    'Public keys only',
                ],
                'correct_options' => ['The same key for encryption and decryption'],
                'justifications' => [
                    'Incorrect. This describes asymmetric encryption.',
                    'Correct! Symmetric encryption uses a single shared secret key for both encryption and decryption.',
                    'Incorrect. Encryption requires keys.',
                    'Incorrect. Public keys are used in asymmetric encryption.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Cryptographic Methods',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Symmetric Encryption', 'AES', 'DES'],
                    'tags' => ['symmetric', 'encryption'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Asymmetric Cryptography - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'In asymmetric cryptography, the public key is used to:',
                'options' => [
                    'Decrypt messages and verify signatures',
                    'Encrypt messages and verify signatures',
                    'Generate new key pairs',
                    'Store passwords',
                ],
                'correct_options' => ['Encrypt messages and verify signatures'],
                'justifications' => [
                    'Incorrect. Private key decrypts and signs.',
                    'Correct! Public key encrypts messages (that private key decrypts) and verifies signatures (that private key creates).',
                    'Incorrect. Key generation is a separate process.',
                    'Incorrect. Keys aren\'t for password storage.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Cryptographic Methods',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Asymmetric Encryption', 'RSA', 'Public Key'],
                    'tags' => ['asymmetric', 'public-key'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Elliptic Curve - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Elliptic Curve Cryptography (ECC) provides the same security as RSA with:',
                'options' => [
                    'Larger key sizes',
                    'Smaller key sizes',
                    'No keys required',
                    'Identical key sizes',
                ],
                'correct_options' => ['Smaller key sizes'],
                'justifications' => [
                    'Incorrect. ECC advantage is smaller keys.',
                    'Correct! ECC provides equivalent security to RSA with much smaller key sizes, improving performance.',
                    'Incorrect. ECC still requires keys.',
                    'Incorrect. ECC keys are significantly smaller.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Cryptographic Methods',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['ECC', 'Elliptic Curves', 'Key Size'],
                    'tags' => ['ecc', 'elliptic-curve'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Quantum Cryptography - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Quantum cryptography\'s main advantage is:',
                'options' => [
                    'Faster encryption speed',
                    'Detection of eavesdropping attempts',
                    'Smaller storage requirements',
                    'Compatibility with legacy systems',
                ],
                'correct_options' => ['Detection of eavesdropping attempts'],
                'justifications' => [
                    'Incorrect. Speed isn\'t the primary advantage.',
                    'Correct! Quantum mechanics principles allow detection of any observation/eavesdropping on the communication.',
                    'Incorrect. Storage isn\'t the main benefit.',
                    'Incorrect. Quantum systems aren\'t legacy-compatible.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Cryptographic Methods',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Quantum Cryptography', 'QKD', 'Quantum Security'],
                    'tags' => ['quantum', 'cryptography'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Key Generation - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Cryptographic key generation requires:',
                'options' => [
                    'User-selected passwords',
                    'High-quality random number generation',
                    'Sequential numbering',
                    'Dictionary words',
                ],
                'correct_options' => ['High-quality random number generation'],
                'justifications' => [
                    'Incorrect. User selections are predictable.',
                    'Correct! Strong cryptographic keys require high-entropy random number generators.',
                    'Incorrect. Sequential numbers are predictable.',
                    'Incorrect. Dictionary words are weak keys.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Crypto Lifecycle',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Key Generation', 'RNG', 'Entropy'],
                    'tags' => ['key-generation', 'rng'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Algorithm Selection - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When selecting a cryptographic algorithm, the **PRIMARY** consideration should be:',
                'options' => [
                    'Processing speed',
                    'Proven security and standards compliance',
                    'Ease of implementation',
                    'Popularity',
                ],
                'correct_options' => ['Proven security and standards compliance'],
                'justifications' => [
                    'Incorrect. Speed is secondary to security.',
                    'Correct! Algorithms should be well-studied, standardized (like NIST-approved), and proven secure.',
                    'Incorrect. Easy implementation may compromise security.',
                    'Incorrect. Popular doesn\'t mean secure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Crypto Lifecycle',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Algorithm Selection', 'NIST Standards', 'Crypto Agility'],
                    'tags' => ['algorithm-selection', 'standards'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Key Storage - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'The **MOST** secure method for storing cryptographic keys is:',
                'options' => [
                    'Plain text files with access control',
                    'Hardware Security Module (HSM)',
                    'Encrypted database',
                    'Source code constants',
                ],
                'correct_options' => ['Hardware Security Module (HSM)'],
                'justifications' => [
                    'Incorrect. Plain text is vulnerable even with access control.',
                    'Correct! HSMs provide tamper-resistant hardware protection for key storage and cryptographic operations.',
                    'Incorrect. Databases can be compromised.',
                    'Incorrect. Hard-coded keys are a serious vulnerability.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Key Management',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Key Storage', 'HSM', 'Key Protection'],
                    'tags' => ['key-storage', 'hsm'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Key Distribution - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The key distribution problem in symmetric cryptography is **BEST** solved by:',
                'options' => [
                    'Sending keys via email',
                    'Using asymmetric cryptography for key exchange',
                    'Posting keys on a website',
                    'Using the same key forever',
                ],
                'correct_options' => ['Using asymmetric cryptography for key exchange'],
                'justifications' => [
                    'Incorrect. Email is insecure for key distribution.',
                    'Correct! Asymmetric crypto (like Diffie-Hellman or RSA) can securely exchange symmetric keys.',
                    'Incorrect. Public posting compromises keys.',
                    'Incorrect. Keys should be rotated regularly.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Key Management',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Key Distribution', 'Diffie-Hellman', 'Key Exchange'],
                    'tags' => ['key-distribution', 'key-exchange'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Digital Signatures - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Digital signatures provide:',
                'options' => [
                    'Confidentiality only',
                    'Authentication and non-repudiation',
                    'Encryption only',
                    'Compression',
                ],
                'correct_options' => ['Authentication and non-repudiation'],
                'justifications' => [
                    'Incorrect. Signatures don\'t provide confidentiality.',
                    'Correct! Digital signatures authenticate the sender and prevent them from denying they sent the message.',
                    'Incorrect. Signatures don\'t encrypt data.',
                    'Incorrect. Signatures don\'t compress data.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Digital Signatures Certificates',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Digital Signatures', 'Non-repudiation', 'Authentication'],
                    'tags' => ['digital-signatures', 'non-repudiation'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Certificate Validation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When validating a digital certificate, you must check:',
                'options' => [
                    'Only the expiration date',
                    'Validity period, revocation status, and trust chain',
                    'Only the issuer name',
                    'File size only',
                ],
                'correct_options' => ['Validity period, revocation status, and trust chain'],
                'justifications' => [
                    'Incorrect. Multiple checks are required.',
                    'Correct! Complete validation includes checking dates, CRL/OCSP for revocation, and verifying the entire certificate chain.',
                    'Incorrect. Issuer alone isn\'t sufficient.',
                    'Incorrect. File size is irrelevant.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Digital Signatures Certificates',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Certificate Validation', 'CRL', 'OCSP'],
                    'tags' => ['certificates', 'validation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // PKI Components - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A Public Key Infrastructure (PKI) must include:',
                'options' => [
                    'Only a Certificate Authority',
                    'CA, Registration Authority, and certificate repository',
                    'Only digital certificates',
                    'Just a web server',
                ],
                'correct_options' => ['CA, Registration Authority, and certificate repository'],
                'justifications' => [
                    'Incorrect. PKI requires multiple components.',
                    'Correct! PKI needs CA to issue certs, RA to verify identities, and repository to store/distribute certificates.',
                    'Incorrect. Infrastructure is needed to manage certificates.',
                    'Incorrect. Web servers use PKI but aren\'t PKI.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'PKI Quantum',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['PKI Components', 'CA', 'RA'],
                    'tags' => ['pki', 'infrastructure'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Quantum Key Distribution - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Quantum Key Distribution (QKD) protocols like BB84 use:',
                'options' => [
                    'Classical bits only',
                    'Quantum states of photons',
                    'Radio waves',
                    'Magnetic fields',
                ],
                'correct_options' => ['Quantum states of photons'],
                'justifications' => [
                    'Incorrect. QKD uses quantum properties.',
                    'Correct! QKD uses quantum states (like photon polarization) to securely distribute keys.',
                    'Incorrect. Radio waves are classical.',
                    'Incorrect. Not the basis for QKD.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'PKI Quantum',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['QKD', 'BB84', 'Quantum Communication'],
                    'tags' => ['qkd', 'quantum'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Algorithm Comparison - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'For a new IoT device with limited processing power, which cryptographic approach is **MOST** suitable?',
                'options' => [
                    'RSA-4096',
                    'Elliptic Curve Cryptography',
                    'Triple-DES',
                    'Quantum cryptography',
                ],
                'correct_options' => ['Elliptic Curve Cryptography'],
                'justifications' => [
                    'Incorrect. RSA-4096 is computationally intensive.',
                    'Correct! ECC provides strong security with smaller keys and lower computational requirements, ideal for IoT.',
                    'Incorrect. 3DES is outdated and less efficient.',
                    'Incorrect. Quantum crypto requires specialized hardware.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Cryptographic Methods',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['IoT Cryptography', 'Resource Constraints', 'ECC'],
                    'tags' => ['iot', 'algorithm-selection'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Key Lifecycle Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a key management system for a global organization. The **MOST** comprehensive approach includes:',
                'options' => [
                    'Single master key for everything',
                    'Hierarchical key structure with automated rotation and escrow',
                    'User-generated keys only',
                    'No key management needed with quantum',
                ],
                'correct_options' => ['Hierarchical key structure with automated rotation and escrow'],
                'justifications' => [
                    'Incorrect. Single key creates single point of failure.',
                    'Correct! Hierarchical keys allow granular control, automated rotation ensures freshness, and escrow enables recovery.',
                    'Incorrect. User keys lack central control.',
                    'Incorrect. Even quantum systems need key management.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Crypto Lifecycle',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Key Hierarchy', 'Key Rotation', 'Key Escrow'],
                    'tags' => ['key-management', 'design'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100...
            // Symmetric Algorithm Types - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'AES (Advanced Encryption Standard) is a:',
                'options' => [
                    'Stream cipher',
                    'Block cipher',
                    'Hash function',
                    'Digital signature',
                ],
                'correct_options' => ['Block cipher'],
                'justifications' => [
                    'Incorrect. AES processes fixed-size blocks.',
                    'Correct! AES is a block cipher that encrypts data in 128-bit blocks.',
                    'Incorrect. AES provides encryption, not hashing.',
                    'Incorrect. AES is for encryption, not signatures.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Cryptographic Methods',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['AES', 'Block Ciphers', 'Symmetric Crypto'],
                    'tags' => ['aes', 'block-cipher'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Stream vs Block - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Stream ciphers are preferred over block ciphers when:',
                'options' => [
                    'Encrypting large files',
                    'Real-time communication with no buffering',
                    'Storing data at rest',
                    'Creating digital signatures',
                ],
                'correct_options' => ['Real-time communication with no buffering'],
                'justifications' => [
                    'Incorrect. Block ciphers work well for files.',
                    'Correct! Stream ciphers encrypt bit-by-bit, ideal for real-time data without waiting for full blocks.',
                    'Incorrect. Block ciphers are fine for storage.',
                    'Incorrect. Neither creates signatures.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Cryptographic Methods',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Stream Ciphers', 'Real-time Encryption', 'RC4'],
                    'tags' => ['stream-cipher', 'real-time'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // RSA Key Size - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Current minimum recommended RSA key size for long-term security is:',
                'options' => [
                    '512 bits',
                    '1024 bits',
                    '2048 bits',
                    '256 bits',
                ],
                'correct_options' => ['2048 bits'],
                'justifications' => [
                    'Incorrect. 512-bit is easily broken.',
                    'Incorrect. 1024-bit is deprecated.',
                    'Correct! 2048-bit RSA is the current minimum for long-term security (NIST recommendation).',
                    'Incorrect. 256-bit is too small for RSA.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Cryptographic Methods',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['RSA Key Size', 'NIST Guidelines', 'Key Length'],
                    'tags' => ['rsa', 'key-size'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Post-Quantum - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Post-quantum cryptography is needed because quantum computers can:',
                'options' => [
                    'Break all encryption instantly',
                    'Efficiently solve integer factorization and discrete log problems',
                    'Decrypt without keys',
                    'Bypass network security',
                ],
                'correct_options' => ['Efficiently solve integer factorization and discrete log problems'],
                'justifications' => [
                    'Incorrect. Only certain algorithms are vulnerable.',
                    'Correct! Shor\'s algorithm on quantum computers can break RSA and ECC by solving these hard problems.',
                    'Incorrect. Keys are still required.',
                    'Incorrect. Network security is separate.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Cryptographic Methods',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Post-Quantum', 'Shor\'s Algorithm', 'Quantum Threats'],
                    'tags' => ['post-quantum', 'quantum-computing'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Key Stretching - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Key stretching techniques like PBKDF2 are used to:',
                'options' => [
                    'Make keys longer',
                    'Slow down brute force attacks',
                    'Compress key storage',
                    'Speed up encryption',
                ],
                'correct_options' => ['Slow down brute force attacks'],
                'justifications' => [
                    'Incorrect. Key length isn\'t changed.',
                    'Correct! Key stretching adds computational work, making each brute force attempt much slower.',
                    'Incorrect. It doesn\'t compress keys.',
                    'Incorrect. It intentionally slows things down.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Crypto Lifecycle',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Key Stretching', 'PBKDF2', 'Password Security'],
                    'tags' => ['key-stretching', 'pbkdf2'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Crypto Agility - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Crypto agility in system design means:',
                'options' => [
                    'Using the fastest algorithms',
                    'Ability to quickly change cryptographic algorithms',
                    'Only using agile development',
                    'Avoiding cryptography',
                ],
                'correct_options' => ['Ability to quickly change cryptographic algorithms'],
                'justifications' => [
                    'Incorrect. Speed isn\'t the focus.',
                    'Correct! Crypto agility allows systems to adapt when algorithms are broken or deprecated.',
                    'Incorrect. Not about development methodology.',
                    'Incorrect. It\'s about flexible crypto use.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Crypto Lifecycle',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Crypto Agility', 'Algorithm Migration', 'Future-Proofing'],
                    'tags' => ['crypto-agility', 'flexibility'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Key Rotation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Cryptographic key rotation should be performed:',
                'options' => [
                    'Only when keys are compromised',
                    'On a regular schedule based on risk',
                    'Never - keys should be permanent',
                    'Only for symmetric keys',
                ],
                'correct_options' => ['On a regular schedule based on risk'],
                'justifications' => [
                    'Incorrect. Proactive rotation prevents undetected compromise.',
                    'Correct! Regular rotation limits exposure window and should be based on data sensitivity and threat model.',
                    'Incorrect. Permanent keys accumulate risk.',
                    'Incorrect. All keys benefit from rotation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Key Management',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Key Rotation', 'Key Lifecycle', 'Best Practices'],
                    'tags' => ['key-rotation', 'lifecycle'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Split Knowledge - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Split knowledge for cryptographic keys means:',
                'options' => [
                    'Teaching multiple people about crypto',
                    'No single person has the complete key',
                    'Using different algorithms',
                    'Splitting files into pieces',
                ],
                'correct_options' => ['No single person has the complete key'],
                'justifications' => [
                    'Incorrect. Not about education.',
                    'Correct! Split knowledge divides key components among multiple custodians for security.',
                    'Incorrect. Not about algorithm diversity.',
                    'Incorrect. It\'s about key separation, not files.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Key Management',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Split Knowledge', 'Key Custody', 'Dual Control'],
                    'tags' => ['split-knowledge', 'key-custody'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // M of N Control - Hard (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A cryptographic system requiring "3 of 5" key shares implements:',
                'options' => [
                    'Triple encryption',
                    'Shamir\'s Secret Sharing',
                    'Five-factor authentication',
                    'Key multiplication',
                ],
                'correct_options' => ['Shamir\'s Secret Sharing'],
                'justifications' => [
                    'Incorrect. Not about encryption layers.',
                    'Correct! Shamir\'s Secret Sharing allows M-of-N threshold schemes where M shares reconstruct the secret.',
                    'Incorrect. Not about authentication factors.',
                    'Incorrect. Mathematical operation is polynomial interpolation.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Key Management',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Secret Sharing', 'Threshold Cryptography', 'Shamir'],
                    'tags' => ['secret-sharing', 'threshold'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Code Signing - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Code signing certificates are used to:',
                'options' => [
                    'Encrypt source code',
                    'Verify software authenticity and integrity',
                    'Compile programs',
                    'Hide code from competitors',
                ],
                'correct_options' => ['Verify software authenticity and integrity'],
                'justifications' => [
                    'Incorrect. Code signing doesn\'t encrypt.',
                    'Correct! Code signing proves who created the software and that it hasn\'t been tampered with.',
                    'Incorrect. Signing is post-compilation.',
                    'Incorrect. Signed code is still readable.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Digital Signatures Certificates',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Code Signing', 'Software Integrity', 'Authenticode'],
                    'tags' => ['code-signing', 'integrity'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Certificate Pinning - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Certificate pinning protects against:',
                'options' => [
                    'Expired certificates',
                    'Compromised Certificate Authorities',
                    'Slow connections',
                    'Large key sizes',
                ],
                'correct_options' => ['Compromised Certificate Authorities'],
                'justifications' => [
                    'Incorrect. Pinning doesn\'t address expiration.',
                    'Correct! Pinning only accepts specific certificates, protecting against rogue CAs issuing fake certs.',
                    'Incorrect. Performance isn\'t affected.',
                    'Incorrect. Key size is unrelated.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Digital Signatures Certificates',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Certificate Pinning', 'MITM Protection', 'Mobile Security'],
                    'tags' => ['cert-pinning', 'mitm'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // X.509 Structure - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'X.509 certificates contain:',
                'options' => [
                    'Only the public key',
                    'Public key, identity, and CA signature',
                    'Private keys',
                    'Passwords',
                ],
                'correct_options' => ['Public key, identity, and CA signature'],
                'justifications' => [
                    'Incorrect. Certificates contain more information.',
                    'Correct! X.509 includes subject identity, public key, validity period, and CA\'s digital signature.',
                    'Incorrect. Private keys must never be in certificates.',
                    'Incorrect. Certificates don\'t contain passwords.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Digital Signatures Certificates',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['X.509', 'Certificate Structure', 'PKI Standards'],
                    'tags' => ['x509', 'certificates'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Root CA Compromise - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'If a root CA\'s private key is compromised, the **BEST** response is:',
                'options' => [
                    'Change the CA password',
                    'Revoke all certificates and rebuild the entire PKI',
                    'Issue a CRL',
                    'Update firewall rules',
                ],
                'correct_options' => ['Revoke all certificates and rebuild the entire PKI'],
                'justifications' => [
                    'Incorrect. Password change doesn\'t address key compromise.',
                    'Correct! Root CA compromise undermines entire trust chain, requiring complete PKI rebuild.',
                    'Incorrect. CRL is insufficient for root compromise.',
                    'Incorrect. Firewalls don\'t address certificate trust.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'PKI Quantum',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Root CA Security', 'PKI Disaster Recovery', 'Trust Chain'],
                    'tags' => ['root-ca', 'compromise'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Quantum Resistance - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'NIST-approved post-quantum algorithms include:',
                'options' => [
                    'RSA and AES',
                    'Lattice-based and hash-based signatures',
                    'DES and 3DES',
                    'MD5 and SHA-1',
                ],
                'correct_options' => ['Lattice-based and hash-based signatures'],
                'justifications' => [
                    'Incorrect. RSA is vulnerable to quantum attacks.',
                    'Correct! NIST selected lattice-based encryption and hash-based signatures as quantum-resistant.',
                    'Incorrect. These are outdated and quantum-vulnerable.',
                    'Incorrect. These are broken hash functions.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'PKI Quantum',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['NIST PQC', 'Lattice Cryptography', 'Quantum Resistance'],
                    'tags' => ['post-quantum', 'nist'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Hybrid Cryptography Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a cryptographic system for secure messaging. The **OPTIMAL** approach combines:',
                'options' => [
                    'Only symmetric encryption',
                    'Only asymmetric encryption',
                    'Asymmetric for key exchange, symmetric for data, signatures for authentication',
                    'Quantum cryptography only',
                ],
                'correct_options' => ['Asymmetric for key exchange, symmetric for data, signatures for authentication'],
                'justifications' => [
                    'Incorrect. Key distribution problem remains.',
                    'Incorrect. Too slow for message data.',
                    'Correct! This hybrid approach uses each technology\'s strengths: asymmetric solves key distribution, symmetric provides speed, signatures ensure authenticity.',
                    'Incorrect. Quantum isn\'t practical for general use.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Cryptographic Methods',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Hybrid Cryptography', 'System Design', 'Secure Messaging'],
                    'tags' => ['hybrid-crypto', 'design'],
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

        $this->command->info('✓ D3L4 Cryptography Solutions Questions seeded successfully!');
    }
}
