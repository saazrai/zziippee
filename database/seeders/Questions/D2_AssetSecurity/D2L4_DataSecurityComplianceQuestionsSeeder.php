<?php

namespace Database\Seeders\Questions\D2_AssetSecurity;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D2L4_DataSecurityComplianceQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D2L4 Data Security & Compliance Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Data Security Controls (15 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'A financial services company discovers that sensitive customer data is being stored in developer test environments. The MOST appropriate control is:',
                'options' => [
                    'Encrypt the test data',
                    'Implement data masking or synthetic test data',
                    'Restrict developer access',
                    'Monitor test environment usage',
                ],
                'correct_options' => ['Implement data masking or synthetic test data'],
                'justifications' => [
                    'Incorrect. Encryption doesn\'t address the root issue of production data in test.',
                    'Correct! Data masking or synthetic data eliminates the risk while maintaining testing capability.',
                    'Incorrect. Developers need access to test environments.',
                    'Incorrect. Monitoring doesn\'t prevent the exposure risk.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Data Security Controls',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Test Data Management', 'Data Masking'],
                    'tags' => ['test-data', 'data-masking'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A healthcare organization must protect patient data across multiple cloud providers. Which architectural approach provides the strongest security?',
                'options' => [
                    'Encrypt data at each cloud provider',
                    'Implement a centralized key management service',
                    'Use each cloud provider\'s native encryption',
                    'Store encryption keys with the data',
                ],
                'correct_options' => ['Implement a centralized key management service'],
                'justifications' => [
                    'Incorrect. Decentralized encryption complicates key management.',
                    'Correct! Centralized key management provides consistent control and prevents vendor lock-in.',
                    'Incorrect. Native services create dependencies and complicate portability.',
                    'Incorrect. Keys must be stored separately from encrypted data.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Data Security Controls',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Multi-cloud Security', 'Key Management'],
                    'tags' => ['multi-cloud', 'key-management'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Database activity monitoring (DAM) detected an administrator copying the entire customer database at 2 AM. The security team should first:',
                'options' => [
                    'Block the administrator\'s access immediately',
                    'Verify if this is authorized maintenance activity',
                    'Alert law enforcement',
                    'Initiate incident response procedures',
                ],
                'correct_options' => ['Verify if this is authorized maintenance activity'],
                'justifications' => [
                    'Incorrect. Blocking without verification could disrupt legitimate operations.',
                    'Correct! Many administrative tasks occur off-hours; verification prevents false positives.',
                    'Incorrect. Premature escalation without investigation.',
                    'Incorrect. Verification should precede full incident response.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Data Security Controls',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Database Monitoring', 'Incident Verification'],
                    'tags' => ['dam', 'incident-response'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A company implements tokenization for credit card processing. The token vault becomes unavailable. What is the business impact?',
                'options' => [
                    'Credit card data is exposed',
                    'New transactions cannot be processed',
                    'Historical transaction data is lost',
                    'PCI compliance is violated',
                ],
                'correct_options' => ['New transactions cannot be processed'],
                'justifications' => [
                    'Incorrect. Tokenization protects the actual card data.',
                    'Correct! Without the vault to create/retrieve tokens, new transactions fail but data remains protected.',
                    'Incorrect. Tokens exist in systems; only translation is affected.',
                    'Incorrect. Compliance isn\'t violated by temporary outages.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Data Security Controls',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Tokenization', 'Availability Impact'],
                    'tags' => ['tokenization', 'availability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Rights Management Services (RMS) for a document should be configured to:',
                'options' => [
                    'Encrypt documents at rest only',
                    'Control access even after distribution',
                    'Replace traditional access controls',
                    'Prevent all copying and printing',
                ],
                'correct_options' => ['Control access even after distribution'],
                'justifications' => [
                    'Incorrect. RMS provides persistent protection beyond storage.',
                    'Correct! RMS enables control over documents regardless of location or distribution.',
                    'Incorrect. RMS complements, not replaces, access controls.',
                    'Incorrect. RMS allows configurable restrictions based on business needs.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Data Security Controls',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Rights Management', 'Document Protection'],
                    'tags' => ['rms', 'document-control'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A security architect must choose between Hardware Security Modules (HSM) and software-based key management. HSMs are preferred when:',
                'options' => [
                    'Cost is the primary concern',
                    'Regulatory compliance requires hardware-based protection',
                    'Keys change frequently',
                    'Multiple applications need access',
                ],
                'correct_options' => ['Regulatory compliance requires hardware-based protection'],
                'justifications' => [
                    'Incorrect. HSMs are more expensive than software solutions.',
                    'Correct! Many regulations require or prefer hardware-based key protection for high-value keys.',
                    'Incorrect. HSMs handle key rotation well but aren\'t specifically better.',
                    'Incorrect. Both solutions can support multiple applications.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Data Security Controls',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['HSM', 'Key Management Architecture'],
                    'tags' => ['hsm', 'key-management'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Transparent Data Encryption (TDE) protects against which threat?',
                'options' => [
                    'Unauthorized database queries',
                    'Physical theft of storage media',
                    'SQL injection attacks',
                    'Privileged user abuse',
                ],
                'correct_options' => ['Physical theft of storage media'],
                'justifications' => [
                    'Incorrect. TDE doesn\'t control logical access.',
                    'Correct! TDE encrypts data files, protecting against physical theft of disks or backups.',
                    'Incorrect. TDE doesn\'t prevent injection attacks.',
                    'Incorrect. Authorized users can still access decrypted data.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Data Security Controls',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['TDE', 'Database Encryption'],
                    'tags' => ['tde', 'encryption-at-rest'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Application-level encryption is preferred over database encryption when:',
                'options' => [
                    'Performance is critical',
                    'End-to-end protection is required',
                    'Simplified key management is needed',
                    'Database administrators are trusted',
                ],
                'correct_options' => ['End-to-end protection is required'],
                'justifications' => [
                    'Incorrect. Application encryption typically has higher overhead.',
                    'Correct! Application encryption protects data throughout its journey, not just in the database.',
                    'Incorrect. Application encryption complicates key management.',
                    'Incorrect. This scenario suggests database encryption is sufficient.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Data Security Controls',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Application Encryption', 'End-to-End Security'],
                    'tags' => ['application-encryption', 'e2e-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data discovery tools are essential for compliance because they:',
                'options' => [
                    'Encrypt all discovered data',
                    'Identify and classify sensitive data locations',
                    'Delete redundant data automatically',
                    'Create data backups',
                ],
                'correct_options' => ['Identify and classify sensitive data locations'],
                'justifications' => [
                    'Incorrect. Discovery tools find data, not encrypt it.',
                    'Correct! Discovery tools scan systems to find and classify sensitive data for protection.',
                    'Incorrect. Deletion requires separate approval processes.',
                    'Incorrect. Discovery is about finding, not backing up.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Data Security Controls',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Data Discovery', 'Data Classification'],
                    'tags' => ['data-discovery', 'classification'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A cloud storage provider offers client-side encryption. This means:',
                'options' => [
                    'The provider manages all encryption keys',
                    'Data is encrypted before leaving the client',
                    'Encryption only occurs in the cloud',
                    'The client cannot access encrypted data',
                ],
                'correct_options' => ['Data is encrypted before leaving the client'],
                'justifications' => [
                    'Incorrect. Client-side means client manages keys.',
                    'Correct! Client-side encryption happens on the client device before transmission.',
                    'Incorrect. This describes server-side encryption.',
                    'Incorrect. Clients retain decryption capability.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Data Security Controls',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Client-side Encryption', 'Cloud Security'],
                    'tags' => ['client-encryption', 'cloud-storage'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Format-preserving encryption (FPE) is particularly useful for:',
                'options' => [
                    'Increasing encryption strength',
                    'Maintaining data structure in legacy systems',
                    'Reducing storage requirements',
                    'Improving encryption speed',
                ],
                'correct_options' => ['Maintaining data structure in legacy systems'],
                'justifications' => [
                    'Incorrect. FPE doesn\'t inherently increase strength.',
                    'Correct! FPE maintains format (e.g., SSN stays 9 digits), enabling legacy system compatibility.',
                    'Incorrect. FPE maintains size, doesn\'t reduce it.',
                    'Incorrect. FPE is typically slower than standard encryption.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Data Security Controls',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Format-Preserving Encryption', 'Legacy Integration'],
                    'tags' => ['fpe', 'legacy-systems'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Homomorphic encryption enables:',
                'options' => [
                    'Faster decryption processes',
                    'Computations on encrypted data',
                    'Smaller ciphertext sizes',
                    'Key-free encryption',
                ],
                'correct_options' => ['Computations on encrypted data'],
                'justifications' => [
                    'Incorrect. Homomorphic encryption is computationally intensive.',
                    'Correct! Homomorphic encryption allows processing encrypted data without decryption.',
                    'Incorrect. It typically increases ciphertext size.',
                    'Incorrect. Keys are still required.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Data Security Controls',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Homomorphic Encryption', 'Privacy-Preserving Computation'],
                    'tags' => ['homomorphic', 'advanced-encryption'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Zero-knowledge storage systems ensure:',
                'options' => [
                    'No data is stored',
                    'The service provider cannot access user data',
                    'Data is automatically deleted',
                    'Storage costs are zero',
                ],
                'correct_options' => ['The service provider cannot access user data'],
                'justifications' => [
                    'Incorrect. Data is stored but encrypted.',
                    'Correct! Zero-knowledge means the provider has no ability to decrypt stored data.',
                    'Incorrect. Deletion is separate from zero-knowledge.',
                    'Incorrect. This refers to privacy, not pricing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Data Security Controls',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Zero-Knowledge Architecture', 'Privacy by Design'],
                    'tags' => ['zero-knowledge', 'privacy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Secure multiparty computation (MPC) allows:',
                'options' => [
                    'Multiple parties to jointly compute without sharing inputs',
                    'Faster parallel processing',
                    'Reduced computational requirements',
                    'Simplified key management',
                ],
                'correct_options' => ['Multiple parties to jointly compute without sharing inputs'],
                'justifications' => [
                    'Correct! MPC enables collaborative computation while keeping individual inputs private.',
                    'Incorrect. MPC typically increases computational overhead.',
                    'Incorrect. MPC is computationally intensive.',
                    'Incorrect. MPC can complicate cryptographic operations.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Data Security Controls',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Secure MPC', 'Privacy-Preserving Analytics'],
                    'tags' => ['mpc', 'secure-computation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data sanitization verification after drive decommissioning should include:',
                'options' => [
                    'Visual inspection of the drive',
                    'Certificate of destruction from vendor',
                    'Attempting data recovery with forensic tools',
                    'Checking drive warranty status',
                ],
                'correct_options' => ['Attempting data recovery with forensic tools'],
                'justifications' => [
                    'Incorrect. Visual inspection cannot verify data removal.',
                    'Incorrect. Certificates provide documentation but not verification.',
                    'Correct! Forensic recovery attempts provide actual verification that data is unrecoverable.',
                    'Incorrect. Warranty is unrelated to sanitization.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Data Security Controls',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Data Sanitization', 'Verification Methods'],
                    'tags' => ['sanitization', 'verification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Encryption Methods & Key Management (12 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company using AES-256 encryption discovers their key derivation function uses 10 iterations. The primary risk is:',
                'options' => [
                    'Weak encryption algorithm',
                    'Susceptibility to brute force attacks',
                    'Invalid key generation',
                    'Compliance violations',
                ],
                'correct_options' => ['Susceptibility to brute force attacks'],
                'justifications' => [
                    'Incorrect. AES-256 is strong; the issue is key derivation.',
                    'Correct! Low iteration counts make rainbow table and brute force attacks feasible.',
                    'Incorrect. Keys are valid but weak.',
                    'Incorrect. May be true but not the primary technical risk.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Encryption Implementation',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Key Derivation', 'PBKDF2'],
                    'tags' => ['key-derivation', 'iterations'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Key escrow in enterprise environments is primarily implemented to:',
                'options' => [
                    'Improve encryption performance',
                    'Enable data recovery and legal compliance',
                    'Reduce key management complexity',
                    'Prevent unauthorized encryption',
                ],
                'correct_options' => ['Enable data recovery and legal compliance'],
                'justifications' => [
                    'Incorrect. Escrow doesn\'t affect performance.',
                    'Correct! Key escrow allows recovery when users leave and supports legal requests.',
                    'Incorrect. Escrow adds complexity.',
                    'Incorrect. Escrow is for recovery, not prevention.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Encryption Implementation',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Key Escrow', 'Enterprise Key Management'],
                    'tags' => ['key-escrow', 'recovery'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Split knowledge for encryption keys requires:',
                'options' => [
                    'Storing keys in multiple locations',
                    'Multiple people to reconstruct the complete key',
                    'Using different encryption algorithms',
                    'Rotating keys frequently',
                ],
                'correct_options' => ['Multiple people to reconstruct the complete key'],
                'justifications' => [
                    'Incorrect. Location diversity is different from split knowledge.',
                    'Correct! Split knowledge means no single person has the complete key.',
                    'Incorrect. Algorithm choice is unrelated.',
                    'Incorrect. Rotation frequency is a separate control.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Encryption Implementation',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Split Knowledge', 'Key Protection'],
                    'tags' => ['split-knowledge', 'key-control'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Perfect Forward Secrecy (PFS) in TLS ensures:',
                'options' => [
                    'All past communications remain secure if long-term keys are compromised',
                    'Future communications use stronger encryption',
                    'Keys are perfectly random',
                    'No replay attacks are possible',
                ],
                'correct_options' => ['All past communications remain secure if long-term keys are compromised'],
                'justifications' => [
                    'Correct! PFS uses ephemeral keys, so past sessions stay secure even if long-term keys are compromised.',
                    'Incorrect. PFS protects past, not future sessions.',
                    'Incorrect. PFS is about key independence, not randomness.',
                    'Incorrect. Replay protection is a separate mechanism.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Encryption Implementation',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Perfect Forward Secrecy', 'TLS Security'],
                    'tags' => ['pfs', 'tls-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cryptographic agility in system design means:',
                'options' => [
                    'Using the fastest encryption algorithms',
                    'Ability to change cryptographic algorithms without major changes',
                    'Supporting multiple simultaneous algorithms',
                    'Automatically selecting encryption methods',
                ],
                'correct_options' => ['Ability to change cryptographic algorithms without major changes'],
                'justifications' => [
                    'Incorrect. Speed is not the focus of agility.',
                    'Correct! Cryptographic agility allows algorithm updates as threats evolve.',
                    'Incorrect. This is compatibility, not agility.',
                    'Incorrect. Automatic selection is a different concept.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Encryption Implementation',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Cryptographic Agility', 'Future-proofing'],
                    'tags' => ['crypto-agility', 'design-principles'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A master key encrypted with a key encryption key (KEK) is an example of:',
                'options' => [
                    'Double encryption',
                    'Key wrapping',
                    'Key stretching',
                    'Key agreement',
                ],
                'correct_options' => ['Key wrapping'],
                'justifications' => [
                    'Incorrect. This isn\'t encrypting data twice.',
                    'Correct! Key wrapping protects keys during storage or transport using other keys.',
                    'Incorrect. Stretching extends key derivation time.',
                    'Incorrect. Agreement is for establishing shared secrets.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Encryption Implementation',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Key Wrapping', 'Key Hierarchy'],
                    'tags' => ['key-wrapping', 'kek'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Elliptic Curve Cryptography (ECC) provides equivalent security to RSA with:',
                'options' => [
                    'Larger key sizes',
                    'Smaller key sizes',
                    'Same key sizes',
                    'Variable key sizes',
                ],
                'correct_options' => ['Smaller key sizes'],
                'justifications' => [
                    'Incorrect. ECC\'s advantage is smaller keys.',
                    'Correct! ECC provides equivalent security with much smaller keys than RSA.',
                    'Incorrect. ECC keys are significantly smaller.',
                    'Incorrect. The relationship is consistent, not variable.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Encryption Implementation',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['ECC', 'Asymmetric Cryptography'],
                    'tags' => ['ecc', 'key-sizes'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Post-quantum cryptography addresses the threat of:',
                'options' => [
                    'Current supercomputers',
                    'Quantum computers breaking current algorithms',
                    'Increased key sizes',
                    'Faster classical computers',
                ],
                'correct_options' => ['Quantum computers breaking current algorithms'],
                'justifications' => [
                    'Incorrect. Current systems aren\'t the concern.',
                    'Correct! Quantum computers threaten RSA, ECC, and other current public-key algorithms.',
                    'Incorrect. It\'s about algorithm resistance, not just size.',
                    'Incorrect. Classical computing speed isn\'t the threat.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Encryption Implementation',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Post-Quantum Cryptography', 'Quantum Threats'],
                    'tags' => ['post-quantum', 'future-threats'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Key rotation should be triggered by all of the following EXCEPT:',
                'options' => [
                    'Suspected key compromise',
                    'Regular time intervals',
                    'System performance degradation',
                    'Cryptographic vulnerability discovery',
                ],
                'correct_options' => ['System performance degradation'],
                'justifications' => [
                    'Incorrect. Compromise requires immediate rotation.',
                    'Incorrect. Time-based rotation is standard practice.',
                    'Correct! Performance issues don\'t indicate cryptographic problems requiring rotation.',
                    'Incorrect. Algorithm vulnerabilities necessitate rotation.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Encryption Implementation',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Key Rotation', 'Key Lifecycle'],
                    'tags' => ['key-rotation', 'triggers'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Bring Your Own Key (BYOK) in cloud services allows customers to:',
                'options' => [
                    'Avoid encryption requirements',
                    'Maintain control over encryption keys',
                    'Use weaker encryption',
                    'Bypass cloud security',
                ],
                'correct_options' => ['Maintain control over encryption keys'],
                'justifications' => [
                    'Incorrect. BYOK enhances, not avoids, encryption.',
                    'Correct! BYOK lets customers generate and control their own encryption keys.',
                    'Incorrect. BYOK maintains strong encryption standards.',
                    'Incorrect. It works within cloud security frameworks.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Encryption Implementation',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['BYOK', 'Cloud Encryption'],
                    'tags' => ['byok', 'cloud-keys'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Key stretching algorithms like PBKDF2 protect against:',
                'options' => [
                    'Quantum attacks',
                    'Dictionary and brute force attacks',
                    'Side-channel attacks',
                    'Cryptanalysis',
                ],
                'correct_options' => ['Dictionary and brute force attacks'],
                'justifications' => [
                    'Incorrect. Stretching doesn\'t address quantum threats.',
                    'Correct! Key stretching makes each password guess computationally expensive.',
                    'Incorrect. Side-channels require different protections.',
                    'Incorrect. Stretching doesn\'t prevent mathematical attacks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Encryption Implementation',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Key Stretching', 'PBKDF2'],
                    'tags' => ['key-stretching', 'password-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Envelope encryption uses:',
                'options' => [
                    'Multiple layers of the same algorithm',
                    'Data encryption keys protected by key encryption keys',
                    'Physical envelopes for key distribution',
                    'Email encryption protocols',
                ],
                'correct_options' => ['Data encryption keys protected by key encryption keys'],
                'justifications' => [
                    'Incorrect. It\'s about key hierarchy, not layers.',
                    'Correct! Envelope encryption uses DEKs for data and KEKs to protect the DEKs.',
                    'Incorrect. The term is metaphorical, not physical.',
                    'Incorrect. Not related to email protocols.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Encryption Implementation',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Envelope Encryption', 'Key Hierarchy'],
                    'tags' => ['envelope-encryption', 'key-management'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Loss Prevention (DLP) (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'A DLP system alerts on a developer sending source code to their personal email. Investigation reveals they are working from home. The appropriate response is:',
                'options' => [
                    'Block all personal email access',
                    'Implement secure code repository access',
                    'Terminate the developer',
                    'Disable DLP alerts for developers',
                ],
                'correct_options' => ['Implement secure code repository access'],
                'justifications' => [
                    'Incorrect. This prevents legitimate remote work.',
                    'Correct! Providing secure alternatives addresses the business need while maintaining security.',
                    'Incorrect. Extreme response without understanding context.',
                    'Incorrect. This defeats the purpose of DLP.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Data Loss Prevention',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['DLP Response', 'Remote Work Security'],
                    'tags' => ['dlp-response', 'remote-work'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'DLP exact data matching (EDM) is most effective for protecting:',
                'options' => [
                    'General confidential documents',
                    'Structured data like customer databases',
                    'Source code files',
                    'Email communications',
                ],
                'correct_options' => ['Structured data like customer databases'],
                'justifications' => [
                    'Incorrect. EDM needs specific data patterns.',
                    'Correct! EDM works best with structured data where exact matches indicate data exfiltration.',
                    'Incorrect. Code varies too much for exact matching.',
                    'Incorrect. Email content is too variable.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Data Loss Prevention',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['DLP Techniques', 'Exact Data Matching'],
                    'tags' => ['dlp-edm', 'structured-data'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Machine learning-based DLP excels at:',
                'options' => [
                    'Zero false positives',
                    'Detecting new and evolving data patterns',
                    'Replacing rule-based systems entirely',
                    'Reducing computational requirements',
                ],
                'correct_options' => ['Detecting new and evolving data patterns'],
                'justifications' => [
                    'Incorrect. ML systems still have false positives.',
                    'Correct! ML can identify sensitive data patterns not explicitly defined in rules.',
                    'Incorrect. Hybrid approaches work best.',
                    'Incorrect. ML typically increases computational needs.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Data Loss Prevention',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['ML-based DLP', 'Pattern Detection'],
                    'tags' => ['machine-learning-dlp', 'pattern-detection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud Access Security Broker (CASB) DLP differs from traditional DLP by:',
                'options' => [
                    'Only monitoring email',
                    'Focusing on cloud application data flows',
                    'Requiring on-premises installation',
                    'Using weaker detection methods',
                ],
                'correct_options' => ['Focusing on cloud application data flows'],
                'justifications' => [
                    'Incorrect. CASB monitors all cloud data.',
                    'Correct! CASB DLP specializes in data moving to/from/between cloud services.',
                    'Incorrect. CASBs can be cloud-based.',
                    'Incorrect. CASBs use advanced detection methods.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Data Loss Prevention',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['CASB DLP', 'Cloud Security'],
                    'tags' => ['casb-dlp', 'cloud-monitoring'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'DLP fingerprinting technology:',
                'options' => [
                    'Requires exact copies of protected documents',
                    'Creates unique signatures of sensitive documents',
                    'Only works with image files',
                    'Stores full documents in the DLP system',
                ],
                'correct_options' => ['Creates unique signatures of sensitive documents'],
                'justifications' => [
                    'Incorrect. Fingerprinting detects partial matches.',
                    'Correct! Document fingerprinting creates signatures to identify even partial document leaks.',
                    'Incorrect. Works with any document type.',
                    'Incorrect. Only signatures are stored, not full documents.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Data Loss Prevention',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Document Fingerprinting', 'DLP Technology'],
                    'tags' => ['dlp-fingerprinting', 'document-protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Endpoint DLP agents should be configured to:',
                'options' => [
                    'Block all USB devices permanently',
                    'Monitor and control based on context and classification',
                    'Only log activities without blocking',
                    'Operate only when connected to corporate network',
                ],
                'correct_options' => ['Monitor and control based on context and classification'],
                'justifications' => [
                    'Incorrect. This impedes legitimate business use.',
                    'Correct! Context-aware controls balance security with usability.',
                    'Incorrect. Blocking capabilities are essential for protection.',
                    'Incorrect. Endpoints need protection especially when remote.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Data Loss Prevention',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Endpoint DLP', 'Context-Aware Security'],
                    'tags' => ['endpoint-dlp', 'context-aware'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'OCR capabilities in DLP systems enable:',
                'options' => [
                    'Faster processing of text files',
                    'Detection of sensitive data in images',
                    'Compression of scanned documents',
                    'Encryption of image files',
                ],
                'correct_options' => ['Detection of sensitive data in images'],
                'justifications' => [
                    'Incorrect. OCR converts images to text, doesn\'t speed up text processing.',
                    'Correct! OCR allows DLP to read text in images and screenshots for sensitive data.',
                    'Incorrect. OCR is for text recognition, not compression.',
                    'Incorrect. OCR doesn\'t provide encryption.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Data Loss Prevention',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['OCR in DLP', 'Image Analysis'],
                    'tags' => ['ocr-dlp', 'image-protection'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Network TAP (Test Access Point) deployment for DLP provides:',
                'options' => [
                    'Encrypted traffic analysis',
                    'Out-of-band traffic monitoring without impact',
                    'Automatic data blocking',
                    'Wireless network coverage',
                ],
                'correct_options' => ['Out-of-band traffic monitoring without impact'],
                'justifications' => [
                    'Incorrect. TAPs see traffic but can\'t decrypt without keys.',
                    'Correct! TAPs provide passive monitoring without affecting network performance.',
                    'Incorrect. TAPs are passive; blocking requires inline devices.',
                    'Incorrect. TAPs are for wired networks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Data Loss Prevention',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Network TAP', 'DLP Architecture'],
                    'tags' => ['network-tap', 'passive-monitoring'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'DLP policy exceptions should be:',
                'options' => [
                    'Avoided entirely',
                    'Documented with business justification and time limits',
                    'Granted permanently to senior staff',
                    'Implemented without documentation',
                ],
                'correct_options' => ['Documented with business justification and time limits'],
                'justifications' => [
                    'Incorrect. Some exceptions are business necessary.',
                    'Correct! Exceptions need justification, documentation, and periodic review.',
                    'Incorrect. Seniority doesn\'t justify permanent exceptions.',
                    'Incorrect. Documentation is essential for audit and review.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Data Loss Prevention',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['DLP Policy Management', 'Exception Handling'],
                    'tags' => ['dlp-exceptions', 'policy-management'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'DLP integration with SIEM systems enables:',
                'options' => [
                    'Replacement of DLP functionality',
                    'Correlation of data loss with other security events',
                    'Automatic encryption of sensitive data',
                    'Reduced false positives',
                ],
                'correct_options' => ['Correlation of data loss with other security events'],
                'justifications' => [
                    'Incorrect. SIEM complements, not replaces DLP.',
                    'Correct! SIEM correlation can identify coordinated attacks involving data exfiltration.',
                    'Incorrect. SIEM analyzes events, doesn\'t encrypt.',
                    'Incorrect. Integration doesn\'t inherently reduce false positives.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Data Loss Prevention',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['DLP-SIEM Integration', 'Security Correlation'],
                    'tags' => ['dlp-siem', 'event-correlation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Compliance Frameworks (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'A multinational company processing EU citizen data from US servers must comply with GDPR\'s:',
                'options' => [
                    'US privacy laws only',
                    'Extraterritorial provisions',
                    'Only if they have EU offices',
                    'Local state laws',
                ],
                'correct_options' => ['Extraterritorial provisions'],
                'justifications' => [
                    'Incorrect. GDPR applies regardless of company location.',
                    'Correct! GDPR\'s extraterritorial reach covers any processing of EU citizen data.',
                    'Incorrect. Physical presence isn\'t required for GDPR application.',
                    'Incorrect. GDPR supersedes local laws for EU data.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Regulatory Compliance',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['GDPR', 'Extraterritorial Application'],
                    'tags' => ['gdpr', 'extraterritorial'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Under SOX compliance, financial data retention destruction before the mandatory period results in:',
                'options' => [
                    'Warning letter only',
                    'Criminal penalties including imprisonment',
                    'Small financial fine',
                    'Requirement to recreate data',
                ],
                'correct_options' => ['Criminal penalties including imprisonment'],
                'justifications' => [
                    'Incorrect. SOX violations carry severe penalties.',
                    'Correct! SOX Section 802 specifies criminal penalties including up to 20 years imprisonment.',
                    'Incorrect. Penalties are severe, not minimal.',
                    'Incorrect. Recreation may be impossible; penalties still apply.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Regulatory Compliance',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['SOX Compliance', 'Data Retention Requirements'],
                    'tags' => ['sox', 'retention-penalties'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'PCI DSS network segmentation:',
                'options' => [
                    'Is mandatory for all merchants',
                    'Reduces audit scope when properly implemented',
                    'Eliminates all compliance requirements',
                    'Only applies to e-commerce',
                ],
                'correct_options' => ['Reduces audit scope when properly implemented'],
                'justifications' => [
                    'Incorrect. Segmentation is recommended but not mandatory.',
                    'Correct! Proper segmentation can significantly reduce the systems in scope for PCI audits.',
                    'Incorrect. Segmented CDE still requires compliance.',
                    'Incorrect. Applies to all card processing environments.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Regulatory Compliance',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['PCI DSS', 'Network Segmentation'],
                    'tags' => ['pci-dss', 'segmentation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'HIPAA\'s minimum necessary rule requires:',
                'options' => [
                    'Encryption of all health data',
                    'Access limited to minimum required for job function',
                    'Patient consent for all access',
                    'Annual access reviews only',
                ],
                'correct_options' => ['Access limited to minimum required for job function'],
                'justifications' => [
                    'Incorrect. Encryption is addressable, not required.',
                    'Correct! Staff should only access the minimum PHI necessary for their role.',
                    'Incorrect. Many legitimate uses don\'t require consent.',
                    'Incorrect. The rule applies to all access, not just reviews.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Regulatory Compliance',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['HIPAA', 'Minimum Necessary Rule'],
                    'tags' => ['hipaa', 'access-control'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy by Design\'s "Full Functionality" principle means:',
                'options' => [
                    'Maximum data collection',
                    'Privacy without sacrificing functionality',
                    'All features enabled by default',
                    'Complete system documentation',
                ],
                'correct_options' => ['Privacy without sacrificing functionality'],
                'justifications' => [
                    'Incorrect. This violates privacy principles.',
                    'Correct! It seeks win-win scenarios, not privacy vs. functionality trade-offs.',
                    'Incorrect. Default settings should be privacy-protective.',
                    'Incorrect. Documentation is separate from this principle.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Regulatory Compliance',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Privacy by Design', 'Design Principles'],
                    'tags' => ['privacy-by-design', 'full-functionality'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'ISO 27001 certification requires:',
                'options' => [
                    'Implementation of all ISO controls',
                    'Risk-based selection of applicable controls',
                    'Specific technology vendors',
                    'Cloud-only infrastructure',
                ],
                'correct_options' => ['Risk-based selection of applicable controls'],
                'justifications' => [
                    'Incorrect. Organizations select controls based on risk.',
                    'Correct! ISO 27001 uses risk assessment to determine which controls apply.',
                    'Incorrect. ISO is vendor-neutral.',
                    'Incorrect. Applies to any infrastructure type.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Regulatory Compliance',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['ISO 27001', 'Risk-Based Approach'],
                    'tags' => ['iso27001', 'risk-based-controls'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'CCPA\'s definition of "sale" of personal information includes:',
                'options' => [
                    'Only monetary transactions',
                    'Sharing for any valuable consideration',
                    'Internal company transfers',
                    'Encrypted data exchanges',
                ],
                'correct_options' => ['Sharing for any valuable consideration'],
                'justifications' => [
                    'Incorrect. CCPA\'s definition is broader than money.',
                    'Correct! CCPA defines sale as disclosure for valuable consideration, including non-monetary benefits.',
                    'Incorrect. Internal transfers aren\'t sales.',
                    'Incorrect. Encryption doesn\'t change the nature of sharing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Regulatory Compliance',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['CCPA', 'Definition of Sale'],
                    'tags' => ['ccpa', 'data-sale'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'NIST Cybersecurity Framework\'s five functions in order are:',
                'options' => [
                    'Identify, Protect, Detect, Respond, Recover',
                    'Prevent, Detect, Respond, Recover, Report',
                    'Assess, Implement, Monitor, Respond, Improve',
                    'Plan, Do, Check, Act, Review',
                ],
                'correct_options' => ['Identify, Protect, Detect, Respond, Recover'],
                'justifications' => [
                    'Correct! The NIST CSF core functions follow this specific sequence.',
                    'Incorrect. This mixes concepts from different frameworks.',
                    'Incorrect. Not the NIST CSF functions.',
                    'Incorrect. This resembles PDCA cycle, not NIST CSF.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Regulatory Compliance',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['NIST CSF', 'Core Functions'],
                    'tags' => ['nist-csf', 'framework-functions'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Safe Harbor provisions for data breach notification typically require:',
                'options' => [
                    'Any encryption regardless of key management',
                    'Encryption with proper key management',
                    'Password protection only',
                    'Physical security measures',
                ],
                'correct_options' => ['Encryption with proper key management'],
                'justifications' => [
                    'Incorrect. Compromised keys negate encryption benefits.',
                    'Correct! Safe Harbor requires encryption and keys not compromised with the data.',
                    'Incorrect. Passwords alone don\'t qualify.',
                    'Incorrect. Physical security doesn\'t provide Safe Harbor.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Regulatory Compliance',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Breach Notification', 'Safe Harbor'],
                    'tags' => ['safe-harbor', 'breach-notification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cross-border data transfer mechanisms under GDPR include all EXCEPT:',
                'options' => [
                    'Standard Contractual Clauses',
                    'Binding Corporate Rules',
                    'Informal agreements',
                    'Adequacy decisions',
                ],
                'correct_options' => ['Informal agreements'],
                'justifications' => [
                    'Incorrect. SCCs are approved transfer mechanisms.',
                    'Incorrect. BCRs are valid for intra-group transfers.',
                    'Correct! GDPR requires formal, approved mechanisms for transfers.',
                    'Incorrect. Adequacy decisions enable transfers.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Regulatory Compliance',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['GDPR', 'Cross-border Transfers'],
                    'tags' => ['gdpr-transfers', 'data-export'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Protection Technologies (8 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Database field-level encryption is most appropriate for:',
                'options' => [
                    'All database fields',
                    'Highly sensitive fields like SSN or credit cards',
                    'Primary key fields',
                    'Timestamp fields',
                ],
                'correct_options' => ['Highly sensitive fields like SSN or credit cards'],
                'justifications' => [
                    'Incorrect. This creates unnecessary overhead.',
                    'Correct! Field-level encryption targets specific sensitive data while maintaining performance.',
                    'Incorrect. Encrypting keys breaks referential integrity.',
                    'Incorrect. Timestamps aren\'t sensitive data.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Protection Technologies',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Field-level Encryption', 'Database Security'],
                    'tags' => ['field-encryption', 'database-protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Information Rights Management (IRM) differs from DLP by:',
                'options' => [
                    'Preventing initial access',
                    'Controlling usage after authorized access',
                    'Monitoring network traffic',
                    'Encrypting data at rest',
                ],
                'correct_options' => ['Controlling usage after authorized access'],
                'justifications' => [
                    'Incorrect. IRM controls post-access usage.',
                    'Correct! IRM controls what users can do with data after accessing it (print, copy, forward).',
                    'Incorrect. IRM focuses on document control, not network.',
                    'Incorrect. IRM provides persistent protection beyond storage.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Protection Technologies',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['IRM', 'Usage Control'],
                    'tags' => ['irm', 'usage-control'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Secure Enclaves (like Intel SGX) protect data by:',
                'options' => [
                    'Encrypting hard drives',
                    'Creating isolated execution environments in memory',
                    'Monitoring user behavior',
                    'Implementing firewalls',
                ],
                'correct_options' => ['Creating isolated execution environments in memory'],
                'justifications' => [
                    'Incorrect. Enclaves protect data in use, not at rest.',
                    'Correct! Secure enclaves create hardware-protected memory regions for sensitive computations.',
                    'Incorrect. Enclaves provide isolation, not monitoring.',
                    'Incorrect. Enclaves are memory protection, not network.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Protection Technologies',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Secure Enclaves', 'Hardware Security'],
                    'tags' => ['secure-enclaves', 'sgx'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy-preserving analytics using differential privacy:',
                'options' => [
                    'Removes all identifying information',
                    'Adds statistical noise to prevent individual identification',
                    'Encrypts all analytics data',
                    'Prevents any data analysis',
                ],
                'correct_options' => ['Adds statistical noise to prevent individual identification'],
                'justifications' => [
                    'Incorrect. Anonymization is different from differential privacy.',
                    'Correct! Differential privacy adds controlled noise to results while maintaining statistical utility.',
                    'Incorrect. It\'s about privacy in results, not encryption.',
                    'Incorrect. It enables privacy-preserving analysis.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Protection Technologies',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Differential Privacy', 'Privacy Analytics'],
                    'tags' => ['differential-privacy', 'analytics'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Confidential Computing protects:',
                'options' => [
                    'Data at rest only',
                    'Data in use within TEEs',
                    'Network communications',
                    'Backup systems',
                ],
                'correct_options' => ['Data in use within TEEs'],
                'justifications' => [
                    'Incorrect. This is traditional encryption scope.',
                    'Correct! Confidential Computing uses Trusted Execution Environments to protect data during processing.',
                    'Incorrect. This is data in transit protection.',
                    'Incorrect. Backups are data at rest.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Protection Technologies',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Confidential Computing', 'TEE'],
                    'tags' => ['confidential-computing', 'tee'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy-enhancing computation (PEC) techniques are critical for:',
                'options' => [
                    'Reducing storage costs',
                    'Multi-party data collaboration without sharing raw data',
                    'Improving network speed',
                    'Simplifying user interfaces',
                ],
                'correct_options' => ['Multi-party data collaboration without sharing raw data'],
                'justifications' => [
                    'Incorrect. PEC is about privacy, not cost.',
                    'Correct! PEC enables organizations to collaborate on data analysis without exposing underlying data.',
                    'Incorrect. PEC often adds computational overhead.',
                    'Incorrect. UI is unrelated to PEC.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Protection Technologies',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Privacy-Enhancing Computation', 'Data Collaboration'],
                    'tags' => ['pec', 'data-collaboration'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Blockchain for data integrity provides:',
                'options' => [
                    'Data encryption',
                    'Immutable audit trails',
                    'Access control',
                    'Data compression',
                ],
                'correct_options' => ['Immutable audit trails'],
                'justifications' => [
                    'Incorrect. Blockchain provides integrity, not confidentiality.',
                    'Correct! Blockchain creates tamper-evident records ideal for audit trails.',
                    'Incorrect. Access control requires additional layers.',
                    'Incorrect. Blockchain typically increases storage needs.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Protection Technologies',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Blockchain', 'Data Integrity'],
                    'tags' => ['blockchain', 'audit-trails'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Watermarking sensitive documents helps with:',
                'options' => [
                    'Preventing unauthorized access',
                    'Tracing leaks to specific recipients',
                    'Encrypting document contents',
                    'Compressing file sizes',
                ],
                'correct_options' => ['Tracing leaks to specific recipients'],
                'justifications' => [
                    'Incorrect. Watermarks don\'t prevent access.',
                    'Correct! Digital watermarks can identify the source of leaked documents.',
                    'Incorrect. Watermarking is for tracking, not encryption.',
                    'Incorrect. Watermarks typically add data.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Protection Technologies',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Digital Watermarking', 'Leak Detection'],
                    'tags' => ['watermarking', 'leak-tracing'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Regulatory Requirements (7 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'The "right to be forgotten" under GDPR has exceptions for:',
                'options' => [
                    'Any business need',
                    'Legal obligations and public interest',
                    'Technical difficulties',
                    'Cost considerations',
                ],
                'correct_options' => ['Legal obligations and public interest'],
                'justifications' => [
                    'Incorrect. Business needs don\'t override the right.',
                    'Correct! Legal requirements, freedom of expression, and public health can override erasure rights.',
                    'Incorrect. Technical challenges don\'t excuse compliance.',
                    'Incorrect. Cost doesn\'t exempt compliance.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Privacy Regulations',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['GDPR Article 17', 'Erasure Rights'],
                    'tags' => ['right-to-be-forgotten', 'gdpr-exceptions'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data localization laws typically require:',
                'options' => [
                    'English language interfaces',
                    'Data to be stored within specific geographic boundaries',
                    'Local currency pricing',
                    'Regional offices',
                ],
                'correct_options' => ['Data to be stored within specific geographic boundaries'],
                'justifications' => [
                    'Incorrect. Language is separate from data location.',
                    'Correct! Data localization mandates storage and sometimes processing within country borders.',
                    'Incorrect. Currency is a business decision.',
                    'Incorrect. Physical presence isn\'t always required.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Privacy Regulations',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Data Localization', 'Sovereignty Laws'],
                    'tags' => ['data-localization', 'sovereignty'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Schrems II decision invalidated Privacy Shield, requiring:',
                'options' => [
                    'Complete cessation of EU-US data transfers',
                    'Supplementary measures for data transfers',
                    'Moving all data to EU',
                    'Abandoning US operations',
                ],
                'correct_options' => ['Supplementary measures for data transfers'],
                'justifications' => [
                    'Incorrect. Transfers can continue with proper safeguards.',
                    'Correct! Organizations must implement additional safeguards beyond standard contractual clauses.',
                    'Incorrect. Transfers are possible with proper measures.',
                    'Incorrect. Business can continue with compliance measures.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Privacy Regulations',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Schrems II', 'EU-US Transfers'],
                    'tags' => ['schrems-ii', 'data-transfers'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Biometric data under BIPA (Biometric Information Privacy Act) requires:',
                'options' => [
                    'Federal registration',
                    'Written consent and retention schedules',
                    'FBI approval',
                    'Annual audits only',
                ],
                'correct_options' => ['Written consent and retention schedules'],
                'justifications' => [
                    'Incorrect. BIPA is state law without federal registration.',
                    'Correct! BIPA mandates written consent, disclosure of use, and retention/destruction schedules.',
                    'Incorrect. No FBI involvement required.',
                    'Incorrect. Requirements go beyond just audits.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Privacy Regulations',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['BIPA', 'Biometric Privacy'],
                    'tags' => ['bipa', 'biometric-data'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'PIPEDA\'s accountability principle requires Canadian organizations to:',
                'options' => [
                    'Use only Canadian service providers',
                    'Remain responsible for data under third-party control',
                    'Store all data in Canada',
                    'Obtain government approval for processing',
                ],
                'correct_options' => ['Remain responsible for data under third-party control'],
                'justifications' => [
                    'Incorrect. International providers are allowed.',
                    'Correct! Organizations stay accountable even when third parties process their data.',
                    'Incorrect. Cross-border transfers are permitted with safeguards.',
                    'Incorrect. No pre-approval required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Privacy Regulations',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['PIPEDA', 'Accountability Principle'],
                    'tags' => ['pipeda', 'third-party-accountability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'LGPD (Brazilian privacy law) differs from GDPR by:',
                'options' => [
                    'Not covering employee data',
                    'Including specific provisions for public sector',
                    'Having no penalty provisions',
                    'Applying only to tech companies',
                ],
                'correct_options' => ['Including specific provisions for public sector'],
                'justifications' => [
                    'Incorrect. LGPD covers employee data.',
                    'Correct! LGPD has detailed public sector data processing provisions unlike GDPR.',
                    'Incorrect. LGPD includes significant penalties.',
                    'Incorrect. LGPD applies across sectors.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Privacy Regulations',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['LGPD', 'Privacy Law Comparison'],
                    'tags' => ['lgpd', 'public-sector'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'APEC Privacy Framework emphasizes:',
                'options' => [
                    'Preventing all cross-border transfers',
                    'Balancing privacy with business needs',
                    'Mandatory encryption',
                    'Government data access',
                ],
                'correct_options' => ['Balancing privacy with business needs'],
                'justifications' => [
                    'Incorrect. APEC facilitates safe transfers.',
                    'Correct! APEC Framework balances information privacy with business and trade needs.',
                    'Incorrect. Encryption isn\'t mandated.',
                    'Incorrect. Focuses on business, not government access.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Privacy Regulations',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['APEC Privacy Framework', 'Cross-Border Privacy'],
                    'tags' => ['apec', 'privacy-framework'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            // Audit & Monitoring (6 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Continuous compliance monitoring differs from annual audits by:',
                'options' => [
                    'Being less thorough',
                    'Providing real-time visibility into compliance status',
                    'Requiring fewer resources',
                    'Focusing only on critical systems',
                ],
                'correct_options' => ['Providing real-time visibility into compliance status'],
                'justifications' => [
                    'Incorrect. Continuous monitoring can be more comprehensive.',
                    'Correct! Continuous monitoring identifies compliance issues as they occur, not annually.',
                    'Incorrect. It often requires more ongoing resources.',
                    'Incorrect. Should cover all in-scope systems.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Compliance Monitoring',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Continuous Monitoring', 'Compliance Automation'],
                    'tags' => ['continuous-monitoring', 'compliance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privileged user activity monitoring must balance:',
                'options' => [
                    'Cost and performance',
                    'Security requirements and privacy expectations',
                    'Storage and bandwidth',
                    'Automation and manual review',
                ],
                'correct_options' => ['Security requirements and privacy expectations'],
                'justifications' => [
                    'Incorrect. These are technical considerations.',
                    'Correct! Monitoring must protect assets while respecting legitimate privacy expectations.',
                    'Incorrect. Infrastructure concerns are secondary.',
                    'Incorrect. Method balance isn\'t the primary concern.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Compliance Monitoring',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Privileged User Monitoring', 'Privacy Balance'],
                    'tags' => ['user-monitoring', 'privacy-balance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Audit log integrity is best ensured through:',
                'options' => [
                    'Regular backups',
                    'Write-once storage with cryptographic hashing',
                    'Access restrictions',
                    'Log rotation',
                ],
                'correct_options' => ['Write-once storage with cryptographic hashing'],
                'justifications' => [
                    'Incorrect. Backups don\'t prevent tampering.',
                    'Correct! WORM storage and hash chains prevent and detect log tampering.',
                    'Incorrect. Access control helps but isn\'t sufficient.',
                    'Incorrect. Rotation is for management, not integrity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Compliance Monitoring',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Log Integrity', 'Audit Trails'],
                    'tags' => ['log-integrity', 'worm-storage'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy impact assessments (PIAs) should be conducted:',
                'options' => [
                    'After system deployment',
                    'Before processing new types of personal data',
                    'Only for customer data',
                    'Annually regardless of changes',
                ],
                'correct_options' => ['Before processing new types of personal data'],
                'justifications' => [
                    'Incorrect. PIAs should precede implementation.',
                    'Correct! PIAs identify privacy risks before new processing begins.',
                    'Incorrect. Employee and other data also need assessment.',
                    'Incorrect. PIAs are triggered by changes, not time.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Compliance Monitoring',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Privacy Impact Assessment', 'Risk Assessment'],
                    'tags' => ['pia', 'privacy-assessment'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Compliance automation tools reduce audit costs by:',
                'options' => [
                    'Eliminating the need for auditors',
                    'Providing continuous evidence collection',
                    'Reducing system complexity',
                    'Preventing all compliance failures',
                ],
                'correct_options' => ['Providing continuous evidence collection'],
                'justifications' => [
                    'Incorrect. Auditors still needed for validation and judgment.',
                    'Correct! Automation continuously gathers compliance evidence, reducing manual audit work.',
                    'Incorrect. May add complexity while improving compliance.',
                    'Incorrect. Reduces but doesn\'t eliminate failures.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Compliance Monitoring',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['Compliance Automation', 'Audit Efficiency'],
                    'tags' => ['automation', 'evidence-collection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Third-party audit reports like SOC 2 Type II are valuable because they:',
                'options' => [
                    'Guarantee security',
                    'Demonstrate controls operated effectively over time',
                    'Replace customer audits entirely',
                    'Are required by law',
                ],
                'correct_options' => ['Demonstrate controls operated effectively over time'],
                'justifications' => [
                    'Incorrect. Reports show controls, not guarantees.',
                    'Correct! Type II reports test control effectiveness over a period, not just design.',
                    'Incorrect. Customers may still audit for specific needs.',
                    'Incorrect. They\'re voluntary but valuable.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Compliance Monitoring',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Data Security & Compliance',
                    'references' => ['SOC 2', 'Third-party Assurance'],
                    'tags' => ['soc2', 'audit-reports'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Insert questions in batches
        $chunks = array_chunk($questions, 50);
        foreach ($chunks as $chunk) {
            Question::insert($chunk);
        }

        $this->command->info('Successfully seeded '.count($questions).' D2L4 Data Security & Compliance draft questions.');
    }
}
