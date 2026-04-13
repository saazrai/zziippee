<?php

namespace Database\Seeders\Questions\D4_CommunicationNetworkSecurity;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D4L5_SecureCommunicationsDraftQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D4L5 Secure Communications Draft Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Encrypted Communications (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'End-to-end encryption (E2EE) ensures that:',
                'options' => [
                    'Service providers can read messages',
                    'Only the communicating parties can read messages',
                    'Messages are faster',
                    'No encryption is needed',
                ],
                'correct_options' => ['Only the communicating parties can read messages'],
                'justifications' => [
                    'Incorrect. E2EE prevents provider access.',
                    'Correct! E2EE ensures only sender and recipient can decrypt messages, not intermediaries.',
                    'Incorrect. E2EE may add slight overhead.',
                    'Incorrect. E2EE is about maximum encryption.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'E2E Encryption',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['E2EE', 'Message Security'],
                    'tags' => ['e2ee', 'encryption'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Signal Protocol provides forward secrecy through:',
                'options' => [
                    'Using the same key forever',
                    'Ephemeral key agreement for each message',
                    'No key management',
                    'Storing all keys permanently',
                ],
                'correct_options' => ['Ephemeral key agreement for each message'],
                'justifications' => [
                    'Incorrect. Same key would compromise all messages.',
                    'Correct! Signal uses ephemeral keys that are deleted after use, protecting past messages.',
                    'Incorrect. Signal has sophisticated key management.',
                    'Incorrect. Keys are deleted for forward secrecy.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Signal Protocol',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Signal Protocol', 'Forward Secrecy'],
                    'tags' => ['signal-protocol', 'forward-secrecy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Perfect Forward Secrecy (PFS) in TLS:',
                'options' => [
                    'Uses RSA key exchange',
                    'Generates unique session keys using ephemeral Diffie-Hellman',
                    'Reuses the same session key',
                    'Requires no key exchange',
                ],
                'correct_options' => ['Generates unique session keys using ephemeral Diffie-Hellman'],
                'justifications' => [
                    'Incorrect. RSA doesn\'t provide PFS.',
                    'Correct! PFS uses ephemeral DH/ECDH to ensure session keys can\'t be recovered later.',
                    'Incorrect. PFS requires unique keys per session.',
                    'Incorrect. Key exchange is essential for PFS.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Perfect Forward Secrecy',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['PFS', 'TLS Security'],
                    'tags' => ['pfs', 'tls', 'key-exchange'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Double Ratchet Algorithm provides:',
                'options' => [
                    'Slower encryption',
                    'Forward secrecy and break-in recovery',
                    'No security benefits',
                    'Static key management',
                ],
                'correct_options' => ['Forward secrecy and break-in recovery'],
                'justifications' => [
                    'Incorrect. Performance impact is minimal.',
                    'Correct! Double Ratchet provides both forward secrecy and future secrecy (break-in recovery).',
                    'Incorrect. It\'s a sophisticated security mechanism.',
                    'Incorrect. Keys constantly evolve (ratchet forward).',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Double Ratchet',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Double Ratchet', 'Signal Protocol'],
                    'tags' => ['double-ratchet', 'key-evolution'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'ZRTP for VoIP security provides:',
                'options' => [
                    'No encryption',
                    'Key agreement with voice authentication',
                    'Video compression',
                    'Call routing only',
                ],
                'correct_options' => ['Key agreement with voice authentication'],
                'justifications' => [
                    'Incorrect. ZRTP provides encryption.',
                    'Correct! ZRTP uses DH key exchange with SAS voice verification to prevent MITM.',
                    'Incorrect. ZRTP is security, not compression.',
                    'Incorrect. ZRTP handles security, not routing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'VoIP Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['ZRTP', 'VoIP Encryption'],
                    'tags' => ['zrtp', 'voip-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'SRTP (Secure RTP) protects:',
                'options' => [
                    'Only signaling traffic',
                    'Real-time media streams',
                    'Email messages',
                    'Web traffic',
                ],
                'correct_options' => ['Real-time media streams'],
                'justifications' => [
                    'Incorrect. SRTP protects media, not signaling.',
                    'Correct! SRTP encrypts and authenticates RTP media streams (audio/video).',
                    'Incorrect. SRTP is for real-time media.',
                    'Incorrect. SRTP is specific to RTP streams.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Media Encryption',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['SRTP', 'Media Security'],
                    'tags' => ['srtp', 'media-encryption'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'WebRTC security includes mandatory:',
                'options' => [
                    'No security requirements',
                    'DTLS for DataChannel and SRTP for media',
                    'HTTP only',
                    'Proprietary encryption',
                ],
                'correct_options' => ['DTLS for DataChannel and SRTP for media'],
                'justifications' => [
                    'Incorrect. WebRTC mandates encryption.',
                    'Correct! WebRTC requires DTLS for data channels and SRTP for audio/video streams.',
                    'Incorrect. WebRTC uses secure protocols.',
                    'Incorrect. Uses standard protocols.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'WebRTC Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['WebRTC', 'Mandatory Encryption'],
                    'tags' => ['webrtc', 'mandatory-encryption'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Matrix protocol for decentralized communication uses:',
                'options' => [
                    'Centralized servers only',
                    'Federated architecture with E2EE using Olm/Megolm',
                    'No encryption',
                    'Blockchain for all messages',
                ],
                'correct_options' => ['Federated architecture with E2EE using Olm/Megolm'],
                'justifications' => [
                    'Incorrect. Matrix is decentralized/federated.',
                    'Correct! Matrix federates across servers and uses Olm (1:1) and Megolm (group) for E2EE.',
                    'Incorrect. Matrix supports strong encryption.',
                    'Incorrect. Uses federation, not blockchain.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Decentralized Messaging',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Matrix Protocol', 'Federated E2EE'],
                    'tags' => ['matrix', 'federated-messaging'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Off-the-Record (OTR) messaging provides:',
                'options' => [
                    'Message logging',
                    'Deniable authentication and forward secrecy',
                    'Permanent message storage',
                    'No encryption',
                ],
                'correct_options' => ['Deniable authentication and forward secrecy'],
                'justifications' => [
                    'Incorrect. OTR prevents logging by design.',
                    'Correct! OTR provides encryption, authentication, deniability, and forward secrecy.',
                    'Incorrect. OTR messages are ephemeral.',
                    'Incorrect. OTR is an encryption protocol.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'OTR Messaging',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['OTR', 'Deniable Authentication'],
                    'tags' => ['otr', 'deniability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'MLS (Message Layer Security) protocol advantage is:',
                'options' => [
                    'Only works for two parties',
                    'Efficient group messaging with forward secrecy',
                    'No key management',
                    'Requires central server',
                ],
                'correct_options' => ['Efficient group messaging with forward secrecy'],
                'justifications' => [
                    'Incorrect. MLS is designed for groups.',
                    'Correct! MLS efficiently handles large groups while maintaining security properties.',
                    'Incorrect. MLS has sophisticated group key management.',
                    'Incorrect. Works with federated systems.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'MLS Protocol',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['MLS', 'Group Messaging'],
                    'tags' => ['mls', 'group-encryption'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Quantum-Safe Communications (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Post-quantum cryptography is necessary because:',
                'options' => [
                    'Current encryption is broken',
                    'Quantum computers will break RSA and ECC',
                    'It\'s faster than current methods',
                    'Quantum computers exist everywhere',
                ],
                'correct_options' => ['Quantum computers will break RSA and ECC'],
                'justifications' => [
                    'Incorrect. Current encryption works today.',
                    'Correct! Future quantum computers will break current public key cryptography using Shor\'s algorithm.',
                    'Incorrect. PQC is often slower/larger.',
                    'Incorrect. Large quantum computers are future threat.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Post-Quantum Crypto',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['PQC', 'Quantum Threat'],
                    'tags' => ['pqc', 'quantum-threat'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'NIST PQC standardization selected algorithms based on:',
                'options' => [
                    'Speed only',
                    'Lattice, hash, and code-based cryptography',
                    'Quantum entanglement',
                    'Classical RSA improvements',
                ],
                'correct_options' => ['Lattice, hash, and code-based cryptography'],
                'justifications' => [
                    'Incorrect. Security and practicality were key.',
                    'Correct! NIST selected diverse mathematical approaches resistant to quantum attacks.',
                    'Incorrect. PQC uses classical computers.',
                    'Incorrect. RSA is vulnerable to quantum attacks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'NIST PQC',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['NIST PQC', 'Algorithm Selection'],
                    'tags' => ['nist-pqc', 'standardization'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Hybrid post-quantum approach combines:',
                'options' => [
                    'Only quantum algorithms',
                    'Classical and post-quantum algorithms',
                    'No encryption',
                    'Weaker encryption',
                ],
                'correct_options' => ['Classical and post-quantum algorithms'],
                'justifications' => [
                    'Incorrect. Hybrid uses both types.',
                    'Correct! Hybrid approach uses both classical (RSA/ECC) and PQC for transition safety.',
                    'Incorrect. Hybrid increases encryption.',
                    'Incorrect. Hybrid strengthens security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Hybrid PQC',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Hybrid Cryptography', 'PQC Migration'],
                    'tags' => ['hybrid-pqc', 'migration'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Quantum Key Distribution (QKD) provides:',
                'options' => [
                    'Faster key exchange',
                    'Information-theoretically secure key distribution',
                    'Wireless communication',
                    'Data compression',
                ],
                'correct_options' => ['Information-theoretically secure key distribution'],
                'justifications' => [
                    'Incorrect. QKD is about security, not speed.',
                    'Correct! QKD uses quantum physics to detect eavesdropping and ensure secure keys.',
                    'Incorrect. Typically uses fiber optics.',
                    'Incorrect. QKD distributes keys, not data.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'QKD',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['QKD', 'Quantum Security'],
                    'tags' => ['qkd', 'quantum-distribution'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'CRYSTALS-Kyber is a:',
                'options' => [
                    'Symmetric encryption algorithm',
                    'Post-quantum key encapsulation mechanism',
                    'Hash function',
                    'Classical signature scheme',
                ],
                'correct_options' => ['Post-quantum key encapsulation mechanism'],
                'justifications' => [
                    'Incorrect. Kyber is for key exchange.',
                    'Correct! Kyber is a lattice-based KEM selected by NIST for post-quantum key establishment.',
                    'Incorrect. Kyber is not a hash function.',
                    'Incorrect. Kyber is post-quantum, not classical.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'CRYSTALS-Kyber',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['CRYSTALS-Kyber', 'Lattice Cryptography'],
                    'tags' => ['kyber', 'lattice-crypto'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Store-now-decrypt-later attacks motivate:',
                'options' => [
                    'Immediate cessation of encryption',
                    'Early adoption of post-quantum cryptography',
                    'Using weaker encryption',
                    'Avoiding digital communications',
                ],
                'correct_options' => ['Early adoption of post-quantum cryptography'],
                'justifications' => [
                    'Incorrect. Encryption remains essential.',
                    'Correct! Adversaries storing encrypted data now for future quantum decryption drives PQC urgency.',
                    'Incorrect. Stronger encryption is needed.',
                    'Incorrect. Digital communication is essential.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Harvest Now Decrypt Later',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['HNDL Attack', 'PQC Urgency'],
                    'tags' => ['harvest-now', 'pqc-adoption'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'CRYSTALS-Dilithium provides:',
                'options' => [
                    'Key exchange',
                    'Post-quantum digital signatures',
                    'Symmetric encryption',
                    'Random number generation',
                ],
                'correct_options' => ['Post-quantum digital signatures'],
                'justifications' => [
                    'Incorrect. Dilithium is for signatures.',
                    'Correct! Dilithium is a lattice-based signature scheme selected by NIST for PQC.',
                    'Incorrect. It\'s an asymmetric signature scheme.',
                    'Incorrect. Dilithium creates signatures.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'CRYSTALS-Dilithium',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['CRYSTALS-Dilithium', 'PQ Signatures'],
                    'tags' => ['dilithium', 'pq-signatures'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Quantum-safe VPNs are implementing:',
                'options' => [
                    'Quantum tunneling',
                    'Post-quantum algorithms in IKE/IPsec',
                    'No changes needed',
                    'Weaker encryption',
                ],
                'correct_options' => ['Post-quantum algorithms in IKE/IPsec'],
                'justifications' => [
                    'Incorrect. Uses classical networks with PQ crypto.',
                    'Correct! Quantum-safe VPNs integrate PQC algorithms into key exchange protocols.',
                    'Incorrect. Current VPNs vulnerable to quantum.',
                    'Incorrect. PQC strengthens encryption.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Quantum-Safe VPN',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['PQ VPN', 'IPsec Evolution'],
                    'tags' => ['quantum-safe-vpn', 'pq-ipsec'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Crypto-agility in communications means:',
                'options' => [
                    'Using one algorithm forever',
                    'Ability to quickly change cryptographic algorithms',
                    'Slower encryption',
                    'No encryption updates',
                ],
                'correct_options' => ['Ability to quickly change cryptographic algorithms'],
                'justifications' => [
                    'Incorrect. Agility means adaptability.',
                    'Correct! Crypto-agility enables rapid algorithm updates as threats evolve.',
                    'Incorrect. About flexibility, not speed.',
                    'Incorrect. Agility enables updates.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Crypto-Agility',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Crypto-Agility', 'Algorithm Migration'],
                    'tags' => ['crypto-agility', 'flexibility'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'PQC migration challenges include:',
                'options' => [
                    'Algorithms are too simple',
                    'Larger key sizes and computational requirements',
                    'No implementation available',
                    'Quantum computers required',
                ],
                'correct_options' => ['Larger key sizes and computational requirements'],
                'justifications' => [
                    'Incorrect. PQC algorithms are complex.',
                    'Correct! PQC typically requires larger keys and more computation than RSA/ECC.',
                    'Incorrect. Implementations are available.',
                    'Incorrect. PQC runs on classical computers.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'PQC Challenges',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['PQC Migration', 'Implementation Challenges'],
                    'tags' => ['pqc-migration', 'challenges'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Secure Collaboration Platforms (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Zero-knowledge architecture in collaboration platforms means:',
                'options' => [
                    'No features available',
                    'Service provider cannot access user data',
                    'Users know nothing',
                    'No encryption used',
                ],
                'correct_options' => ['Service provider cannot access user data'],
                'justifications' => [
                    'Incorrect. Full features with privacy.',
                    'Correct! Zero-knowledge means even the provider cannot decrypt user data.',
                    'Incorrect. Refers to provider knowledge.',
                    'Incorrect. Requires strong encryption.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Zero-Knowledge',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Zero-Knowledge Architecture', 'Privacy'],
                    'tags' => ['zero-knowledge', 'privacy'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Secure file sharing in enterprise requires:',
                'options' => [
                    'Email attachments only',
                    'Encrypted storage and controlled access links',
                    'Public file servers',
                    'No access controls',
                ],
                'correct_options' => ['Encrypted storage and controlled access links'],
                'justifications' => [
                    'Incorrect. Email has size and security limits.',
                    'Correct! Enterprise file sharing needs encryption at rest and granular access controls.',
                    'Incorrect. Public servers lack security.',
                    'Incorrect. Access control is essential.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'File Sharing Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Secure File Sharing', 'Access Controls'],
                    'tags' => ['file-sharing', 'enterprise-security'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'DLP in collaboration platforms prevents:',
                'options' => [
                    'All file sharing',
                    'Unauthorized sharing of sensitive data',
                    'Legitimate collaboration',
                    'User productivity',
                ],
                'correct_options' => ['Unauthorized sharing of sensitive data'],
                'justifications' => [
                    'Incorrect. DLP allows approved sharing.',
                    'Correct! DLP policies prevent sensitive data from being shared inappropriately.',
                    'Incorrect. Enables secure collaboration.',
                    'Incorrect. Balances security with usability.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'DLP Integration',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['DLP', 'Collaboration Security'],
                    'tags' => ['dlp', 'data-protection'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Ephemeral messaging in business context provides:',
                'options' => [
                    'Permanent record keeping',
                    'Automatic message deletion after set time',
                    'No security benefits',
                    'Slower communication',
                ],
                'correct_options' => ['Automatic message deletion after set time'],
                'justifications' => [
                    'Incorrect. Ephemeral means temporary.',
                    'Correct! Ephemeral messaging automatically deletes messages to limit data retention.',
                    'Incorrect. Reduces data exposure risk.',
                    'Incorrect. Speed is unaffected.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Ephemeral Messaging',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Ephemeral Messages', 'Data Retention'],
                    'tags' => ['ephemeral', 'auto-deletion'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Guest access in collaboration platforms should:',
                'options' => [
                    'Have full permissions',
                    'Be time-limited with minimal necessary access',
                    'Never be allowed',
                    'Bypass authentication',
                ],
                'correct_options' => ['Be time-limited with minimal necessary access'],
                'justifications' => [
                    'Incorrect. Guests need restricted access.',
                    'Correct! Guest access should expire and follow least privilege principle.',
                    'Incorrect. Business often requires guest collaboration.',
                    'Incorrect. Guests still need authentication.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Guest Access',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Guest Management', 'Least Privilege'],
                    'tags' => ['guest-access', 'access-control'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Screen sharing security risks include:',
                'options' => [
                    'No risks exist',
                    'Unintended information disclosure',
                    'Improved security',
                    'Automatic encryption',
                ],
                'correct_options' => ['Unintended information disclosure'],
                'justifications' => [
                    'Incorrect. Screen sharing has risks.',
                    'Correct! Screen sharing can expose notifications, other windows, or sensitive data.',
                    'Incorrect. Increases exposure risk.',
                    'Incorrect. Content visibility is the risk.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Screen Sharing Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Screen Sharing', 'Information Leakage'],
                    'tags' => ['screen-sharing', 'data-exposure'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Virtual background technology in video calls:',
                'options' => [
                    'Always improves security',
                    'Can leak information through ML processing',
                    'Requires no processing',
                    'Eliminates all privacy concerns',
                ],
                'correct_options' => ['Can leak information through ML processing'],
                'justifications' => [
                    'Incorrect. Has potential security implications.',
                    'Correct! Background removal AI might process sensitive visual data or have edge artifacts.',
                    'Incorrect. Requires significant processing.',
                    'Incorrect. May introduce new concerns.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Video Privacy',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Virtual Backgrounds', 'ML Privacy'],
                    'tags' => ['virtual-background', 'privacy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Compliance recording in collaboration platforms must:',
                'options' => [
                    'Record everything secretly',
                    'Include consent mechanisms and secure storage',
                    'Be unencrypted',
                    'Keep recordings forever',
                ],
                'correct_options' => ['Include consent mechanisms and secure storage'],
                'justifications' => [
                    'Incorrect. Requires notification and consent.',
                    'Correct! Compliance recording needs consent, encryption, and retention policies.',
                    'Incorrect. Must be encrypted.',
                    'Incorrect. Follows retention policies.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Compliance Recording',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Compliance', 'Recording Security'],
                    'tags' => ['compliance-recording', 'consent'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Breakout rooms in virtual meetings require:',
                'options' => [
                    'No additional security',
                    'Isolated encryption keys and access controls',
                    'Shared credentials',
                    'Open access',
                ],
                'correct_options' => ['Isolated encryption keys and access controls'],
                'justifications' => [
                    'Incorrect. Breakout rooms need isolation.',
                    'Correct! Each breakout room should have separate encryption and controlled membership.',
                    'Incorrect. Defeats room isolation.',
                    'Incorrect. Access must be controlled.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Meeting Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Breakout Rooms', 'Meeting Isolation'],
                    'tags' => ['breakout-rooms', 'meeting-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Collaboration platform audit logs should:',
                'options' => [
                    'Be optional',
                    'Include immutable records of all security events',
                    'Be user-editable',
                    'Only log errors',
                ],
                'correct_options' => ['Include immutable records of all security events'],
                'justifications' => [
                    'Incorrect. Audit logs are essential.',
                    'Correct! Audit logs must be tamper-proof and comprehensive for security and compliance.',
                    'Incorrect. Must be immutable.',
                    'Incorrect. Need comprehensive logging.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Audit Logging',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Audit Logs', 'Immutability'],
                    'tags' => ['audit-logs', 'compliance'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Remote Access Security (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Secure remote desktop protocols should use:',
                'options' => [
                    'VNC without encryption',
                    'RDP with Network Level Authentication and TLS',
                    'Telnet access',
                    'Open ports without authentication',
                ],
                'correct_options' => ['RDP with Network Level Authentication and TLS'],
                'justifications' => [
                    'Incorrect. Unencrypted VNC is insecure.',
                    'Correct! RDP with NLA requires authentication before session establishment and TLS encrypts.',
                    'Incorrect. Telnet is unencrypted.',
                    'Incorrect. Authentication is mandatory.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Remote Desktop Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['RDP Security', 'NLA'],
                    'tags' => ['rdp', 'remote-desktop'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privileged Access Management (PAM) for remote access includes:',
                'options' => [
                    'Shared passwords',
                    'Session recording and just-in-time access',
                    'Permanent elevated privileges',
                    'No monitoring',
                ],
                'correct_options' => ['Session recording and just-in-time access'],
                'justifications' => [
                    'Incorrect. PAM eliminates password sharing.',
                    'Correct! PAM provides temporary access with full session monitoring and recording.',
                    'Incorrect. PAM uses temporary elevation.',
                    'Incorrect. Monitoring is core to PAM.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'PAM',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['PAM', 'Just-in-Time Access'],
                    'tags' => ['pam', 'privileged-access'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Jump servers (bastion hosts) provide:',
                'options' => [
                    'Direct access to all systems',
                    'Controlled access point with logging',
                    'Bypassed security',
                    'Anonymous access',
                ],
                'correct_options' => ['Controlled access point with logging'],
                'justifications' => [
                    'Incorrect. Jump servers control and limit access.',
                    'Correct! Jump servers act as hardened gateways with comprehensive logging.',
                    'Incorrect. They enhance security.',
                    'Incorrect. Require strong authentication.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Jump Servers',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Jump Server', 'Bastion Host'],
                    'tags' => ['jump-server', 'bastion'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'SSH key management best practices include:',
                'options' => [
                    'Sharing private keys',
                    'Key rotation and certificate-based authentication',
                    'Password-less keys',
                    'Permanent keys',
                ],
                'correct_options' => ['Key rotation and certificate-based authentication'],
                'justifications' => [
                    'Incorrect. Private keys must never be shared.',
                    'Correct! Regular rotation and certificates provide better control than static keys.',
                    'Incorrect. Keys should have passphrases.',
                    'Incorrect. Keys should be rotated.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'SSH Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['SSH Keys', 'Certificate Auth'],
                    'tags' => ['ssh', 'key-management'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Remote access VPN split tunneling:',
                'options' => [
                    'Always improves security',
                    'Can bypass security controls for internet traffic',
                    'Is required for VPN',
                    'Prevents all attacks',
                ],
                'correct_options' => ['Can bypass security controls for internet traffic'],
                'justifications' => [
                    'Incorrect. Split tunneling can reduce security.',
                    'Correct! Split tunneling allows direct internet access, bypassing corporate security controls.',
                    'Incorrect. Full tunnel is more secure.',
                    'Incorrect. May increase attack surface.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'VPN Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Split Tunneling', 'VPN Security'],
                    'tags' => ['split-tunneling', 'vpn'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Browser-based remote access security advantage is:',
                'options' => [
                    'No security needed',
                    'No client software reduces endpoint risks',
                    'Faster than native clients',
                    'Works without encryption',
                ],
                'correct_options' => ['No client software reduces endpoint risks'],
                'justifications' => [
                    'Incorrect. Still needs strong security.',
                    'Correct! Browser-based access eliminates client software vulnerabilities and persistence.',
                    'Incorrect. May be slower than native.',
                    'Incorrect. Must use HTTPS/TLS.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Clientless Access',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Browser-Based Access', 'Clientless VPN'],
                    'tags' => ['clientless', 'browser-access'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Remote access session timeout should:',
                'options' => [
                    'Never disconnect users',
                    'Balance security with usability',
                    'Be as short as possible',
                    'Not exist',
                ],
                'correct_options' => ['Balance security with usability'],
                'justifications' => [
                    'Incorrect. Timeouts prevent unauthorized access.',
                    'Correct! Timeouts must be short enough for security but long enough for productivity.',
                    'Incorrect. Too short disrupts work.',
                    'Incorrect. Timeouts are essential.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Session Management',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Session Timeout', 'Access Control'],
                    'tags' => ['session-timeout', 'remote-access'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Geofencing for remote access:',
                'options' => [
                    'Blocks all international access',
                    'Restricts access based on geographic location',
                    'Improves connection speed',
                    'Is always accurate',
                ],
                'correct_options' => ['Restricts access based on geographic location'],
                'justifications' => [
                    'Incorrect. Can be configured per policy.',
                    'Correct! Geofencing allows or blocks access based on user location for security.',
                    'Incorrect. About security, not speed.',
                    'Incorrect. Can be bypassed with VPNs.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Geofencing',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Geofencing', 'Location-Based Access'],
                    'tags' => ['geofencing', 'location-control'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Remote desktop clipboard isolation prevents:',
                'options' => [
                    'All copy-paste operations',
                    'Data exfiltration through clipboard',
                    'Legitimate data transfer',
                    'Screen viewing',
                ],
                'correct_options' => ['Data exfiltration through clipboard'],
                'justifications' => [
                    'Incorrect. Can be configured selectively.',
                    'Correct! Clipboard isolation prevents unauthorized data transfer between systems.',
                    'Incorrect. Can allow approved transfers.',
                    'Incorrect. Clipboard is separate from display.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Data Isolation',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Clipboard Isolation', 'Data Exfiltration'],
                    'tags' => ['clipboard-isolation', 'data-protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Out-of-band authentication for remote access uses:',
                'options' => [
                    'Same channel as primary access',
                    'Separate communication channel for verification',
                    'No authentication',
                    'Weaker authentication',
                ],
                'correct_options' => ['Separate communication channel for verification'],
                'justifications' => [
                    'Incorrect. Out-of-band means different channel.',
                    'Correct! OOB auth uses phone, SMS, or app on different channel for additional verification.',
                    'Incorrect. Adds authentication layer.',
                    'Incorrect. Strengthens authentication.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'OOB Authentication',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Out-of-Band Auth', 'Multi-Factor'],
                    'tags' => ['oob-auth', 'mfa'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        foreach ($questions as $questionData) {
            Question::create($questionData);
        }

        $this->command->info('Successfully seeded '.count($questions).' D4L5 Secure Communications draft questions.');
    }
}
