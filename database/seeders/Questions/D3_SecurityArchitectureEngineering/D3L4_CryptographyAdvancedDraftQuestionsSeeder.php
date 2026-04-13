<?php

namespace Database\Seeders\Questions\D3_SecurityArchitectureEngineering;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D3L4_CryptographyAdvancedDraftQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D3L4 Advanced Cryptography Draft Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // PKI Infrastructure (15 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'In a PKI hierarchy, the offline root CA is kept offline primarily to:',
                'options' => [
                    'Reduce operational costs',
                    'Minimize exposure to compromise',
                    'Improve certificate issuance speed',
                    'Simplify management',
                ],
                'correct_options' => ['Minimize exposure to compromise'],
                'justifications' => [
                    'Incorrect. Offline storage may increase operational complexity.',
                    'Correct! Keeping the root CA offline protects it from network-based attacks and limits exposure.',
                    'Incorrect. Offline CAs actually slow down operations.',
                    'Incorrect. Offline management is more complex.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'PKI Infrastructure',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['PKI Best Practices', 'Root CA Security'],
                    'tags' => ['pki', 'root-ca', 'offline-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A company discovers their intermediate CA certificate will expire in 30 days. The MOST critical consideration is:',
                'options' => [
                    'Renewing with the same key pair',
                    'Impact on all certificates signed by this CA',
                    'Cost of the new certificate',
                    'Updating documentation',
                ],
                'correct_options' => ['Impact on all certificates signed by this CA'],
                'justifications' => [
                    'Incorrect. Key pair reuse has security implications but isn\'t most critical.',
                    'Correct! All certificates signed by the expiring CA will need reissuance or will become invalid.',
                    'Incorrect. Cost is minor compared to operational impact.',
                    'Incorrect. Documentation is important but not critical.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'PKI Infrastructure',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Certificate Lifecycle', 'CA Management'],
                    'tags' => ['pki', 'certificate-expiration', 'ca-management'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Certificate pinning in mobile applications provides protection against:',
                'options' => [
                    'Expired certificates',
                    'Man-in-the-middle attacks using rogue CAs',
                    'Weak encryption algorithms',
                    'Certificate revocation',
                ],
                'correct_options' => ['Man-in-the-middle attacks using rogue CAs'],
                'justifications' => [
                    'Incorrect. Pinning doesn\'t address expiration.',
                    'Correct! Certificate pinning prevents MITM attacks by validating against known good certificates.',
                    'Incorrect. Algorithm strength is separate from pinning.',
                    'Incorrect. Pinning doesn\'t handle revocation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'PKI Infrastructure',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Certificate Pinning', 'Mobile Security'],
                    'tags' => ['certificate-pinning', 'mitm-protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'OCSP stapling improves on traditional OCSP by:',
                'options' => [
                    'Eliminating the need for CRLs',
                    'Reducing privacy concerns and latency',
                    'Providing stronger encryption',
                    'Extending certificate validity',
                ],
                'correct_options' => ['Reducing privacy concerns and latency'],
                'justifications' => [
                    'Incorrect. OCSP and CRLs serve similar purposes.',
                    'Correct! OCSP stapling has the server fetch OCSP responses, improving privacy and performance.',
                    'Incorrect. OCSP is about revocation, not encryption.',
                    'Incorrect. OCSP doesn\'t change certificate validity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'PKI Infrastructure',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['OCSP Stapling', 'Certificate Revocation'],
                    'tags' => ['ocsp-stapling', 'performance'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cross-certification between two PKI domains requires:',
                'options' => [
                    'Identical certificate policies',
                    'Trust establishment and policy mapping',
                    'Same root CA',
                    'Unified directory services',
                ],
                'correct_options' => ['Trust establishment and policy mapping'],
                'justifications' => [
                    'Incorrect. Policies can differ with proper mapping.',
                    'Correct! Cross-certification requires establishing trust relationships and mapping certificate policies.',
                    'Incorrect. Cross-certification is specifically for different PKI hierarchies.',
                    'Incorrect. Directory services can remain separate.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'PKI Infrastructure',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Cross-certification', 'PKI Trust Models'],
                    'tags' => ['cross-certification', 'pki-trust'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Certificate Transparency (CT) logs are designed to:',
                'options' => [
                    'Hide certificate issuance from competitors',
                    'Detect and prevent misissued certificates',
                    'Encrypt certificate contents',
                    'Replace traditional CAs',
                ],
                'correct_options' => ['Detect and prevent misissued certificates'],
                'justifications' => [
                    'Incorrect. CT logs are public and transparent.',
                    'Correct! CT logs create public, auditable records to detect unauthorized or misissued certificates.',
                    'Incorrect. CT logs contain certificate information, not encryption.',
                    'Incorrect. CT complements, not replaces, CAs.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'PKI Infrastructure',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Certificate Transparency', 'CT Logs'],
                    'tags' => ['certificate-transparency', 'ct-logs'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The PRIMARY purpose of certificate extensions marked as "critical" is to:',
                'options' => [
                    'Increase certificate security',
                    'Ensure rejection if not understood',
                    'Provide optional features',
                    'Improve performance',
                ],
                'correct_options' => ['Ensure rejection if not understood'],
                'justifications' => [
                    'Incorrect. Critical marking affects processing, not security level.',
                    'Correct! Critical extensions must be understood and processed, or the certificate must be rejected.',
                    'Incorrect. Critical extensions are mandatory, not optional.',
                    'Incorrect. Critical marking doesn\'t affect performance.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'PKI Infrastructure',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['X.509 Extensions', 'Certificate Standards'],
                    'tags' => ['certificate-extensions', 'critical-extensions'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A wildcard certificate (*.example.com) poses which security risk?',
                'options' => [
                    'Cannot be revoked',
                    'Compromise affects all subdomains',
                    'Incompatible with modern browsers',
                    'Requires multiple IP addresses',
                ],
                'correct_options' => ['Compromise affects all subdomains'],
                'justifications' => [
                    'Incorrect. Wildcards can be revoked like any certificate.',
                    'Correct! A compromised wildcard certificate can be used to impersonate any subdomain.',
                    'Incorrect. Modern browsers support wildcard certificates.',
                    'Incorrect. Wildcards don\'t have special IP requirements.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'PKI Infrastructure',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Wildcard Certificates', 'Certificate Security'],
                    'tags' => ['wildcard-certificates', 'subdomain-risk'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Hardware Security Modules (HSMs) in PKI environments are primarily used to:',
                'options' => [
                    'Speed up certificate issuance',
                    'Protect CA private keys',
                    'Store all certificates',
                    'Validate certificate requests',
                ],
                'correct_options' => ['Protect CA private keys'],
                'justifications' => [
                    'Incorrect. HSMs may actually slow operations due to security overhead.',
                    'Correct! HSMs provide hardware-based protection for CA private keys against theft or compromise.',
                    'Incorrect. Certificates are stored in directories, not HSMs.',
                    'Incorrect. Validation is a CA function, not HSM-specific.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'PKI Infrastructure',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['HSM', 'CA Key Protection'],
                    'tags' => ['hsm', 'key-protection'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Certificate Authority Authorization (CAA) DNS records allow domain owners to:',
                'options' => [
                    'Issue their own certificates',
                    'Specify which CAs can issue certificates',
                    'Revoke existing certificates',
                    'Encrypt DNS queries',
                ],
                'correct_options' => ['Specify which CAs can issue certificates'],
                'justifications' => [
                    'Incorrect. CAA doesn\'t enable self-issuance.',
                    'Correct! CAA records specify which CAs are authorized to issue certificates for a domain.',
                    'Incorrect. CAA prevents issuance, not revocation.',
                    'Incorrect. CAA is about authorization, not encryption.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'PKI Infrastructure',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['CAA Records', 'DNS Security'],
                    'tags' => ['caa', 'dns-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'In a mesh PKI trust model, scalability becomes an issue because:',
                'options' => [
                    'Root CA becomes overloaded',
                    'Number of trust relationships grows exponentially',
                    'Certificates expire too quickly',
                    'Directory services fail',
                ],
                'correct_options' => ['Number of trust relationships grows exponentially'],
                'justifications' => [
                    'Incorrect. Mesh models don\'t have a single root CA.',
                    'Correct! In mesh models, each CA must establish trust with every other CA, creating n(n-1)/2 relationships.',
                    'Incorrect. Expiration timing is independent of trust model.',
                    'Incorrect. Directory services scale independently.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'PKI Infrastructure',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['PKI Trust Models', 'Mesh Architecture'],
                    'tags' => ['mesh-pki', 'scalability'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Extended Validation (EV) certificates differ from Domain Validation (DV) certificates by:',
                'options' => [
                    'Using stronger encryption',
                    'Requiring extensive identity verification',
                    'Having longer validity periods',
                    'Supporting more domains',
                ],
                'correct_options' => ['Requiring extensive identity verification'],
                'justifications' => [
                    'Incorrect. Encryption strength is the same.',
                    'Correct! EV certificates require thorough verification of the organization\'s legal identity.',
                    'Incorrect. EV certificates often have similar or shorter validity.',
                    'Incorrect. Domain support is independent of validation type.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'PKI Infrastructure',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['EV Certificates', 'Certificate Types'],
                    'tags' => ['ev-certificates', 'validation-types'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The "key ceremony" for a root CA involves:',
                'options' => [
                    'Annual key rotation',
                    'Secure key generation with witnesses',
                    'Public key distribution',
                    'Certificate signing requests',
                ],
                'correct_options' => ['Secure key generation with witnesses'],
                'justifications' => [
                    'Incorrect. Key ceremonies are for initial generation, not rotation.',
                    'Correct! Key ceremonies involve witnessed, audited generation of root CA keys with strict controls.',
                    'Incorrect. Public keys are distributed after generation.',
                    'Incorrect. CSRs are routine operations, not ceremonies.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'PKI Infrastructure',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Key Ceremony', 'Root CA Security'],
                    'tags' => ['key-ceremony', 'root-ca'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Certificate pinning becomes problematic when:',
                'options' => [
                    'Certificates are rotated regularly',
                    'Multiple certificates exist',
                    'Using self-signed certificates',
                    'Network latency increases',
                ],
                'correct_options' => ['Certificates are rotated regularly'],
                'justifications' => [
                    'Correct! Regular certificate rotation requires updating pinned certificates in applications.',
                    'Incorrect. Multiple certificates can be pinned.',
                    'Incorrect. Pinning works with any certificate type.',
                    'Incorrect. Pinning doesn\'t affect network performance.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'PKI Infrastructure',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Certificate Pinning', 'Rotation Challenges'],
                    'tags' => ['pinning-challenges', 'certificate-rotation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A Registration Authority (RA) in PKI is responsible for:',
                'options' => [
                    'Issuing certificates',
                    'Verifying identity before certificate issuance',
                    'Managing the root CA',
                    'Distributing CRLs',
                ],
                'correct_options' => ['Verifying identity before certificate issuance'],
                'justifications' => [
                    'Incorrect. Certificate issuance is the CA\'s responsibility.',
                    'Correct! RAs verify identities and approve certificate requests before CA issuance.',
                    'Incorrect. Root CA management is separate from RA functions.',
                    'Incorrect. CRL distribution is typically a CA or repository function.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'PKI Infrastructure',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Registration Authority', 'PKI Components'],
                    'tags' => ['ra', 'pki-components'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Key Exchange Protocols (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Diffie-Hellman key exchange is vulnerable to man-in-the-middle attacks because:',
                'options' => [
                    'It uses weak encryption',
                    'It lacks authentication of parties',
                    'Keys are transmitted in plaintext',
                    'The algorithm has been broken',
                ],
                'correct_options' => ['It lacks authentication of parties'],
                'justifications' => [
                    'Incorrect. DH math is strong when properly implemented.',
                    'Correct! DH provides no authentication, allowing attackers to establish separate keys with each party.',
                    'Incorrect. DH never transmits private keys.',
                    'Incorrect. The DH algorithm remains secure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Key Exchange',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Diffie-Hellman', 'MITM Attacks'],
                    'tags' => ['diffie-hellman', 'mitm-vulnerability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Ephemeral Diffie-Hellman (DHE/ECDHE) provides perfect forward secrecy by:',
                'options' => [
                    'Using stronger encryption algorithms',
                    'Generating new keys for each session',
                    'Storing keys securely',
                    'Extending key lifetimes',
                ],
                'correct_options' => ['Generating new keys for each session'],
                'justifications' => [
                    'Incorrect. Algorithm strength is separate from forward secrecy.',
                    'Correct! Ephemeral DH generates new keys per session, ensuring past sessions remain secure.',
                    'Incorrect. Storage doesn\'t provide forward secrecy.',
                    'Incorrect. Extended lifetimes reduce forward secrecy.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Key Exchange',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Ephemeral DH', 'Perfect Forward Secrecy'],
                    'tags' => ['ecdhe', 'forward-secrecy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'ECDH provides equivalent security to traditional DH with:',
                'options' => [
                    'Larger key sizes',
                    'Smaller key sizes',
                    'More rounds of computation',
                    'Additional authentication',
                ],
                'correct_options' => ['Smaller key sizes'],
                'justifications' => [
                    'Incorrect. ECDH advantage is smaller keys.',
                    'Correct! Elliptic curve DH provides equivalent security with much smaller key sizes.',
                    'Incorrect. Computation rounds aren\'t the differentiator.',
                    'Incorrect. Neither provides inherent authentication.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Key Exchange',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['ECDH', 'Elliptic Curve Cryptography'],
                    'tags' => ['ecdh', 'key-size-efficiency'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The Station-to-Station (STS) protocol improves on basic Diffie-Hellman by adding:',
                'options' => [
                    'Quantum resistance',
                    'Digital signatures for authentication',
                    'Faster computation',
                    'Key compression',
                ],
                'correct_options' => ['Digital signatures for authentication'],
                'justifications' => [
                    'Incorrect. STS doesn\'t provide quantum resistance.',
                    'Correct! STS adds digital signatures to authenticate the DH exchange and prevent MITM.',
                    'Incorrect. STS adds overhead, not speed.',
                    'Incorrect. Key compression isn\'t part of STS.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Key Exchange',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Station-to-Station Protocol', 'Authenticated DH'],
                    'tags' => ['sts-protocol', 'authenticated-dh'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'RSA key exchange (as opposed to DH) has the disadvantage of:',
                'options' => [
                    'Requiring larger keys',
                    'No perfect forward secrecy',
                    'Slower encryption',
                    'Patent restrictions',
                ],
                'correct_options' => ['No perfect forward secrecy'],
                'justifications' => [
                    'Incorrect. Both require appropriately sized keys.',
                    'Correct! RSA key exchange uses the same key pair, so compromise affects all past sessions.',
                    'Incorrect. Speed depends on implementation and key size.',
                    'Incorrect. RSA patents have expired.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Key Exchange',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['RSA Key Exchange', 'Forward Secrecy'],
                    'tags' => ['rsa-exchange', 'pfs-limitation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The IKE (Internet Key Exchange) protocol in IPsec uses:',
                'options' => [
                    'Only symmetric cryptography',
                    'Diffie-Hellman with authentication',
                    'Pre-shared keys exclusively',
                    'Manual key distribution',
                ],
                'correct_options' => ['Diffie-Hellman with authentication'],
                'justifications' => [
                    'Incorrect. IKE uses both symmetric and asymmetric crypto.',
                    'Correct! IKE uses authenticated DH to establish secure IPsec security associations.',
                    'Incorrect. IKE supports multiple authentication methods.',
                    'Incorrect. IKE automates key exchange.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Key Exchange',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['IKE Protocol', 'IPsec'],
                    'tags' => ['ike', 'ipsec-key-exchange'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Quantum Key Distribution (QKD) provides security based on:',
                'options' => [
                    'Mathematical complexity',
                    'Laws of quantum physics',
                    'Large key sizes',
                    'Multiple encryption layers',
                ],
                'correct_options' => ['Laws of quantum physics'],
                'justifications' => [
                    'Incorrect. QKD security isn\'t based on computational difficulty.',
                    'Correct! QKD uses quantum mechanics principles where observation changes the quantum state.',
                    'Incorrect. Key size isn\'t the security basis.',
                    'Incorrect. QKD is about key distribution, not layering.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Key Exchange',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Quantum Key Distribution', 'Quantum Cryptography'],
                    'tags' => ['qkd', 'quantum-crypto'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Key agreement protocols differ from key exchange protocols in that:',
                'options' => [
                    'They use stronger encryption',
                    'Both parties contribute to key generation',
                    'They require pre-shared secrets',
                    'They only work with symmetric keys',
                ],
                'correct_options' => ['Both parties contribute to key generation'],
                'justifications' => [
                    'Incorrect. Encryption strength is independent of protocol type.',
                    'Correct! In key agreement, both parties contribute information to jointly derive the key.',
                    'Incorrect. Many key agreement protocols don\'t require pre-shared secrets.',
                    'Incorrect. Key agreement can establish various key types.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Key Exchange',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Key Agreement', 'Key Exchange'],
                    'tags' => ['key-agreement', 'protocol-differences'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The Noise Protocol Framework is designed to:',
                'options' => [
                    'Reduce cryptographic noise',
                    'Provide flexible authenticated key exchange patterns',
                    'Eliminate side-channel attacks',
                    'Compress encrypted data',
                ],
                'correct_options' => ['Provide flexible authenticated key exchange patterns'],
                'justifications' => [
                    'Incorrect. "Noise" is the protocol name, not about signal noise.',
                    'Correct! Noise provides a framework for creating various authenticated key exchange patterns.',
                    'Incorrect. Side-channel resistance isn\'t the primary goal.',
                    'Incorrect. Noise focuses on key exchange, not compression.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Key Exchange',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Noise Protocol', 'Modern Key Exchange'],
                    'tags' => ['noise-protocol', 'key-exchange-framework'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'MQV (Menezes-Qu-Vanstone) key agreement provides implicit authentication through:',
                'options' => [
                    'Digital certificates',
                    'Incorporating long-term keys in the exchange',
                    'Biometric verification',
                    'Challenge-response mechanisms',
                ],
                'correct_options' => ['Incorporating long-term keys in the exchange'],
                'justifications' => [
                    'Incorrect. MQV doesn\'t require certificates.',
                    'Correct! MQV combines ephemeral and static key pairs to provide implicit authentication.',
                    'Incorrect. Biometrics aren\'t part of MQV.',
                    'Incorrect. MQV doesn\'t use challenge-response.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Key Exchange',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['MQV Protocol', 'Authenticated Key Agreement'],
                    'tags' => ['mqv', 'implicit-authentication'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            // Digital Signatures and Certificates (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Digital signatures provide all of the following EXCEPT:',
                'options' => [
                    'Authentication of the signer',
                    'Confidentiality of the message',
                    'Non-repudiation',
                    'Integrity of the message',
                ],
                'correct_options' => ['Confidentiality of the message'],
                'justifications' => [
                    'Incorrect. Signatures authenticate the signer\'s identity.',
                    'Correct! Digital signatures don\'t encrypt messages; they only sign them.',
                    'Incorrect. Signatures provide non-repudiation.',
                    'Incorrect. Signatures detect any message modifications.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Digital Signatures',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Digital Signatures', 'Cryptographic Services'],
                    'tags' => ['digital-signatures', 'security-services'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'RSA signatures with PKCS#1 v1.5 padding are vulnerable to:',
                'options' => [
                    'Birthday attacks',
                    'Bleichenbacher\'s attack',
                    'Rainbow table attacks',
                    'Timing attacks',
                ],
                'correct_options' => ['Bleichenbacher\'s attack'],
                'justifications' => [
                    'Incorrect. Birthday attacks target hash collisions.',
                    'Correct! Bleichenbacher\'s attack exploits PKCS#1 v1.5 padding oracle vulnerabilities.',
                    'Incorrect. Rainbow tables attack password hashes.',
                    'Incorrect. While possible, this isn\'t the primary PKCS#1 v1.5 vulnerability.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Digital Signatures',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Bleichenbacher Attack', 'PKCS#1 Vulnerabilities'],
                    'tags' => ['padding-oracle', 'rsa-vulnerabilities'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'ECDSA signatures are preferred over RSA signatures for:',
                'options' => [
                    'Stronger security',
                    'Smaller signature sizes',
                    'Faster verification',
                    'Quantum resistance',
                ],
                'correct_options' => ['Smaller signature sizes'],
                'justifications' => [
                    'Incorrect. Security depends on key size, not algorithm.',
                    'Correct! ECDSA produces much smaller signatures than RSA for equivalent security.',
                    'Incorrect. Verification speed varies by implementation.',
                    'Incorrect. Neither RSA nor ECDSA is quantum-resistant.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Digital Signatures',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['ECDSA', 'Signature Algorithms'],
                    'tags' => ['ecdsa', 'signature-efficiency'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Code signing certificates differ from SSL certificates primarily in their:',
                'options' => [
                    'Encryption strength',
                    'Extended Key Usage (EKU) attributes',
                    'Validity period',
                    'Issuing process',
                ],
                'correct_options' => ['Extended Key Usage (EKU) attributes'],
                'justifications' => [
                    'Incorrect. Encryption strength is similar.',
                    'Correct! Code signing certificates have EKU for code signing, not server authentication.',
                    'Incorrect. Validity periods can be similar.',
                    'Incorrect. Issuance processes are comparable.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Digital Signatures',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Code Signing', 'Certificate Types'],
                    'tags' => ['code-signing', 'eku'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Timestamping in digital signatures is critical for:',
                'options' => [
                    'Synchronizing clocks',
                    'Proving when signing occurred',
                    'Encrypting the signature',
                    'Compressing signature size',
                ],
                'correct_options' => ['Proving when signing occurred'],
                'justifications' => [
                    'Incorrect. Timestamping doesn\'t synchronize systems.',
                    'Correct! Timestamps prove the signature existed at a specific time, crucial for validity.',
                    'Incorrect. Timestamps don\'t provide encryption.',
                    'Incorrect. Timestamps add data, not compress.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Digital Signatures',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Timestamping', 'Long-term Signatures'],
                    'tags' => ['timestamping', 'signature-validity'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Blind signatures are used in systems requiring:',
                'options' => [
                    'High performance',
                    'Signer privacy from content',
                    'Multiple signers',
                    'Signature compression',
                ],
                'correct_options' => ['Signer privacy from content'],
                'justifications' => [
                    'Incorrect. Blind signatures are computationally intensive.',
                    'Correct! Blind signatures allow signing without seeing the content, used in e-cash and voting.',
                    'Incorrect. Multiple signers use different schemes.',
                    'Incorrect. Blind signatures don\'t compress.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Digital Signatures',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Blind Signatures', 'Privacy Protocols'],
                    'tags' => ['blind-signatures', 'privacy'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'EdDSA (Edwards-curve Digital Signature Algorithm) advantages include:',
                'options' => [
                    'Resistance to side-channel attacks',
                    'Larger key sizes',
                    'Compatibility with RSA',
                    'Slower verification',
                ],
                'correct_options' => ['Resistance to side-channel attacks'],
                'justifications' => [
                    'Correct! EdDSA is designed to resist timing and other side-channel attacks.',
                    'Incorrect. EdDSA uses small keys like other ECC.',
                    'Incorrect. EdDSA is separate from RSA.',
                    'Incorrect. EdDSA is fast in both signing and verification.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Digital Signatures',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['EdDSA', 'Side-channel Resistance'],
                    'tags' => ['eddsa', 'side-channel-attacks'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Certificate signature algorithm migration (e.g., SHA-1 to SHA-256) requires:',
                'options' => [
                    'Only updating end-entity certificates',
                    'Reissuing the entire certificate chain',
                    'Changing domain names',
                    'New hardware deployment',
                ],
                'correct_options' => ['Reissuing the entire certificate chain'],
                'justifications' => [
                    'Incorrect. The entire chain must use strong algorithms.',
                    'Correct! All certificates in the chain must be reissued with the new algorithm.',
                    'Incorrect. Domain names remain unchanged.',
                    'Incorrect. Algorithm migration is software-based.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Digital Signatures',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Algorithm Migration', 'Certificate Chain'],
                    'tags' => ['algorithm-migration', 'sha-deprecation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Aggregate signatures allow:',
                'options' => [
                    'Faster individual verification',
                    'Combining multiple signatures into one',
                    'Larger signature sizes',
                    'Anonymous signing',
                ],
                'correct_options' => ['Combining multiple signatures into one'],
                'justifications' => [
                    'Incorrect. Aggregation is about space, not speed.',
                    'Correct! Aggregate signatures combine multiple signatures into a single compact signature.',
                    'Incorrect. Aggregation reduces total size.',
                    'Incorrect. Aggregation doesn\'t provide anonymity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Digital Signatures',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Aggregate Signatures', 'BLS Signatures'],
                    'tags' => ['aggregate-signatures', 'signature-compression'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The primary challenge with attribute certificates is:',
                'options' => [
                    'Large certificate sizes',
                    'Short validity periods requiring frequent updates',
                    'Incompatibility with PKI',
                    'Weak encryption',
                ],
                'correct_options' => ['Short validity periods requiring frequent updates'],
                'justifications' => [
                    'Incorrect. Attribute certificates are typically small.',
                    'Correct! Attribute certificates have short lifetimes as attributes change frequently.',
                    'Incorrect. They\'re designed to work with PKI.',
                    'Incorrect. They use standard cryptographic methods.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Digital Signatures',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Attribute Certificates', 'Authorization'],
                    'tags' => ['attribute-certificates', 'validity-management'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            // Post-Quantum Cryptography (8 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Post-quantum cryptography algorithms are designed to resist attacks from:',
                'options' => [
                    'Current supercomputers',
                    'Quantum computers using Shor\'s algorithm',
                    'Distributed computing networks',
                    'AI-based cryptanalysis',
                ],
                'correct_options' => ['Quantum computers using Shor\'s algorithm'],
                'justifications' => [
                    'Incorrect. Current systems already resist classical computers.',
                    'Correct! Post-quantum crypto resists quantum algorithms like Shor\'s that break RSA/ECC.',
                    'Incorrect. This is classical computing threat.',
                    'Incorrect. AI doesn\'t fundamentally change cryptographic security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Post-Quantum Crypto',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Post-Quantum Cryptography', 'Shor\'s Algorithm'],
                    'tags' => ['post-quantum', 'quantum-threats'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Lattice-based cryptography relies on the hardness of:',
                'options' => [
                    'Factoring large numbers',
                    'Finding short vectors in high-dimensional lattices',
                    'Discrete logarithm problem',
                    'Hash function collisions',
                ],
                'correct_options' => ['Finding short vectors in high-dimensional lattices'],
                'justifications' => [
                    'Incorrect. This is RSA\'s foundation.',
                    'Correct! Lattice problems like SVP and CVP are believed quantum-resistant.',
                    'Incorrect. This underlies DH/DSA/ECC.',
                    'Incorrect. Hash functions use different principles.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Post-Quantum Crypto',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Lattice Cryptography', 'SVP Problem'],
                    'tags' => ['lattice-crypto', 'quantum-resistant'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The main drawback of current post-quantum algorithms compared to RSA/ECC is:',
                'options' => [
                    'Weaker security',
                    'Larger key and signature sizes',
                    'Slower key generation',
                    'Patent restrictions',
                ],
                'correct_options' => ['Larger key and signature sizes'],
                'justifications' => [
                    'Incorrect. Security is comparable or stronger.',
                    'Correct! Most post-quantum algorithms require much larger keys and signatures than current methods.',
                    'Incorrect. Key generation varies by algorithm.',
                    'Incorrect. NIST candidates are patent-free.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Post-Quantum Crypto',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['PQC Comparison', 'NIST PQC'],
                    'tags' => ['pqc-challenges', 'key-sizes'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Hash-based signature schemes like XMSS are:',
                'options' => [
                    'Vulnerable to quantum attacks',
                    'Stateful and require careful state management',
                    'Smaller than ECDSA signatures',
                    'Suitable for high-volume signing',
                ],
                'correct_options' => ['Stateful and require careful state management'],
                'justifications' => [
                    'Incorrect. Hash-based signatures are quantum-resistant.',
                    'Correct! Stateful hash-based schemes must track used states to prevent security failures.',
                    'Incorrect. They\'re typically much larger.',
                    'Incorrect. State management makes them unsuitable for high volume.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Post-Quantum Crypto',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['XMSS', 'Hash-based Signatures'],
                    'tags' => ['hash-signatures', 'stateful-crypto'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Hybrid post-quantum approaches combine classical and post-quantum algorithms to:',
                'options' => [
                    'Double the key size',
                    'Provide security against both classical and quantum threats',
                    'Improve performance',
                    'Simplify implementation',
                ],
                'correct_options' => ['Provide security against both classical and quantum threats'],
                'justifications' => [
                    'Incorrect. Size increase is a consequence, not goal.',
                    'Correct! Hybrid approaches ensure security even if one algorithm is broken.',
                    'Incorrect. Hybrids typically reduce performance.',
                    'Incorrect. They increase complexity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Post-Quantum Crypto',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Hybrid PQC', 'Migration Strategy'],
                    'tags' => ['hybrid-crypto', 'pqc-migration'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Code-based cryptography like McEliece is based on:',
                'options' => [
                    'Error-correcting codes',
                    'Source code analysis',
                    'Program verification',
                    'Compiler optimization',
                ],
                'correct_options' => ['Error-correcting codes'],
                'justifications' => [
                    'Correct! Code-based crypto uses hard problems in error-correcting codes.',
                    'Incorrect. "Code" refers to error-correcting codes, not software.',
                    'Incorrect. Not related to program verification.',
                    'Incorrect. Not about compiler technology.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Post-Quantum Crypto',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['McEliece Cryptosystem', 'Code-based Crypto'],
                    'tags' => ['code-based-crypto', 'error-correcting-codes'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The "harvest now, decrypt later" threat means organizations should:',
                'options' => [
                    'Stop using encryption',
                    'Begin transitioning to post-quantum cryptography now',
                    'Increase current key sizes',
                    'Avoid long-term data storage',
                ],
                'correct_options' => ['Begin transitioning to post-quantum cryptography now'],
                'justifications' => [
                    'Incorrect. Encryption remains essential.',
                    'Correct! Data encrypted today may be decrypted by future quantum computers, requiring action now.',
                    'Incorrect. Classical key size increases don\'t help against quantum attacks.',
                    'Incorrect. Many organizations must retain data long-term.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Post-Quantum Crypto',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Harvest Now Decrypt Later', 'PQC Migration'],
                    'tags' => ['quantum-threats', 'migration-urgency'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'NIST\'s post-quantum cryptography standardization selected algorithms based on:',
                'options' => [
                    'Fastest performance only',
                    'Security and diversity of mathematical foundations',
                    'Smallest key sizes',
                    'Easiest implementation',
                ],
                'correct_options' => ['Security and diversity of mathematical foundations'],
                'justifications' => [
                    'Incorrect. Performance was one factor among many.',
                    'Correct! NIST selected algorithms with different mathematical bases to hedge against breakthroughs.',
                    'Incorrect. PQC algorithms generally have larger keys.',
                    'Incorrect. Security was prioritized over ease.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Post-Quantum Crypto',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['NIST PQC Competition', 'Algorithm Selection'],
                    'tags' => ['nist-pqc', 'standardization'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Homomorphic Encryption (7 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Fully Homomorphic Encryption (FHE) enables:',
                'options' => [
                    'Faster encryption operations',
                    'Computation on encrypted data without decryption',
                    'Smaller ciphertext sizes',
                    'Quantum-resistant encryption',
                ],
                'correct_options' => ['Computation on encrypted data without decryption'],
                'justifications' => [
                    'Incorrect. FHE is computationally intensive.',
                    'Correct! FHE allows arbitrary computations on encrypted data while maintaining confidentiality.',
                    'Incorrect. FHE produces large ciphertexts.',
                    'Incorrect. Quantum resistance isn\'t FHE\'s primary goal.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Homomorphic Encryption',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Fully Homomorphic Encryption', 'Encrypted Computation'],
                    'tags' => ['fhe', 'encrypted-computation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The main practical limitation of current FHE schemes is:',
                'options' => [
                    'Security vulnerabilities',
                    'Computational overhead and ciphertext expansion',
                    'Limited algorithm support',
                    'Key management complexity',
                ],
                'correct_options' => ['Computational overhead and ciphertext expansion'],
                'justifications' => [
                    'Incorrect. FHE schemes are cryptographically sound.',
                    'Correct! FHE operations are orders of magnitude slower with massive ciphertext growth.',
                    'Incorrect. FHE supports arbitrary computations.',
                    'Incorrect. Key management is similar to other schemes.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Homomorphic Encryption',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['FHE Limitations', 'Performance Challenges'],
                    'tags' => ['fhe-limitations', 'performance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Partially Homomorphic Encryption (PHE) schemes like RSA support:',
                'options' => [
                    'All mathematical operations',
                    'Either addition or multiplication, but not both',
                    'Only comparison operations',
                    'Boolean operations only',
                ],
                'correct_options' => ['Either addition or multiplication, but not both'],
                'justifications' => [
                    'Incorrect. That would be fully homomorphic.',
                    'Correct! PHE schemes support one operation type - RSA supports multiplication, Paillier supports addition.',
                    'Incorrect. Comparisons require more complex schemes.',
                    'Incorrect. Boolean operations need different approaches.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Homomorphic Encryption',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Partially Homomorphic Encryption', 'RSA Properties'],
                    'tags' => ['phe', 'homomorphic-properties'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Somewhat Homomorphic Encryption (SHE) differs from FHE by:',
                'options' => [
                    'Supporting fewer operations',
                    'Limited circuit depth before noise overwhelms',
                    'Requiring trusted setup',
                    'Using symmetric keys only',
                ],
                'correct_options' => ['Limited circuit depth before noise overwhelms'],
                'justifications' => [
                    'Incorrect. Both support arbitrary operations.',
                    'Correct! SHE can perform limited operations before noise makes decryption impossible.',
                    'Incorrect. Setup requirements vary by scheme.',
                    'Incorrect. Both use public key cryptography.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Homomorphic Encryption',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['Somewhat Homomorphic Encryption', 'Noise Management'],
                    'tags' => ['she', 'circuit-depth'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Practical applications of homomorphic encryption include:',
                'options' => [
                    'Real-time video streaming',
                    'Private cloud computing and analytics',
                    'High-frequency trading',
                    'Gaming applications',
                ],
                'correct_options' => ['Private cloud computing and analytics'],
                'justifications' => [
                    'Incorrect. Too computationally intensive for real-time.',
                    'Correct! HE enables cloud providers to process data without seeing it, ideal for privacy.',
                    'Incorrect. HE is too slow for HFT requirements.',
                    'Incorrect. Gaming needs low latency.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Homomorphic Encryption',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['HE Applications', 'Private Cloud Computing'],
                    'tags' => ['he-applications', 'cloud-privacy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Bootstrapping in FHE refers to:',
                'options' => [
                    'Initial key generation',
                    'Refreshing ciphertext to reduce noise',
                    'Loading encrypted programs',
                    'Establishing secure connections',
                ],
                'correct_options' => ['Refreshing ciphertext to reduce noise'],
                'justifications' => [
                    'Incorrect. Bootstrapping isn\'t about key generation.',
                    'Correct! Bootstrapping homomorphically evaluates decryption to refresh noisy ciphertexts.',
                    'Incorrect. Not related to program loading.',
                    'Incorrect. Not about network connections.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Homomorphic Encryption',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['FHE Bootstrapping', 'Noise Reduction'],
                    'tags' => ['bootstrapping', 'fhe-advanced'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The trade-off between homomorphic encryption and secure multi-party computation (MPC) is:',
                'options' => [
                    'HE requires no interaction, MPC needs communication',
                    'MPC is always faster',
                    'HE provides better security',
                    'MPC uses more storage',
                ],
                'correct_options' => ['HE requires no interaction, MPC needs communication'],
                'justifications' => [
                    'Correct! HE is non-interactive but slower, while MPC requires party interaction but can be faster.',
                    'Incorrect. Speed depends on the specific computation.',
                    'Incorrect. Both can provide strong security guarantees.',
                    'Incorrect. Storage requirements vary by protocol.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Homomorphic Encryption',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Cryptography Solutions',
                    'references' => ['HE vs MPC', 'Secure Computation'],
                    'tags' => ['he-mpc-comparison', 'tradeoffs'],
                    'estimated_time' => 120,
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

        $this->command->info('Successfully seeded '.count($questions).' D3L4 Advanced Cryptography draft questions.');
    }
}
