<?php

namespace Database\Seeders\Questions\D4_CommunicationNetworkSecurity;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D4L5_SecureCommunicationsQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D4L5 Secure Communications Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // VoIP Security - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What protocol is commonly used for voice communication in VoIP systems?',
                'options' => [
                    'HTTP',
                    'FTP',
                    'SIP',
                    'SMTP',
                ],
                'correct_options' => ['SIP'],
                'justifications' => [
                    'Incorrect. HTTP is for web traffic.',
                    'Incorrect. FTP is for file transfer.',
                    'Correct! SIP (Session Initiation Protocol) is the standard for VoIP signaling.',
                    'Incorrect. SMTP is for email.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Secure Voice Video Collaboration',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['VoIP', 'SIP', 'Voice Security'],
                    'tags' => ['voip', 'sip-protocol'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Remote Access - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which protocol provides secure remote command-line access to systems?',
                'options' => [
                    'Telnet',
                    'SSH',
                    'RDP',
                    'VNC',
                ],
                'correct_options' => ['SSH'],
                'justifications' => [
                    'Incorrect. Telnet is unencrypted and insecure.',
                    'Correct! SSH provides encrypted remote command-line access.',
                    'Incorrect. RDP is for graphical remote desktop.',
                    'Incorrect. VNC is for remote desktop control.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Secure Remote Access',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['SSH', 'Remote Access', 'Secure Shell'],
                    'tags' => ['ssh', 'remote-access'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Video Conferencing - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security risk is specific to video conferencing systems?',
                'options' => [
                    'Unauthorized room access ("Zoom bombing")',
                    'SQL injection',
                    'Buffer overflow',
                    'Cross-site scripting',
                ],
                'correct_options' => ['Unauthorized room access ("Zoom bombing")'],
                'justifications' => [
                    'Correct! Unauthorized access to video conferences is a specific risk.',
                    'Incorrect. SQL injection targets databases.',
                    'Incorrect. Buffer overflow is a memory attack.',
                    'Incorrect. XSS is a web application attack.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Secure Voice Video Collaboration',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Video Conferencing', 'Zoom', 'Access Control'],
                    'tags' => ['video-conferencing', 'zoom-bombing'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Satellite Communications - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is a primary security concern with satellite communications?',
                'options' => [
                    'Physical cable tapping',
                    'Signal interception',
                    'MAC address spoofing',
                    'ARP poisoning',
                ],
                'correct_options' => ['Signal interception'],
                'justifications' => [
                    'Incorrect. Satellites use wireless signals.',
                    'Correct! Satellite signals can be intercepted over wide areas.',
                    'Incorrect. MAC spoofing is a LAN attack.',
                    'Incorrect. ARP poisoning is a LAN attack.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Secure Data Communications',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Satellite', 'Signal Interception', 'Wireless Security'],
                    'tags' => ['satellite', 'signal-interception'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Third-Party Access - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What should be required before granting network access to third-party support personnel?',
                'options' => [
                    'Verbal approval only',
                    'Non-disclosure agreement',
                    'Payment in advance',
                    'Company badge',
                ],
                'correct_options' => ['Non-disclosure agreement'],
                'justifications' => [
                    'Incorrect. Written agreements are needed.',
                    'Correct! NDAs protect confidential information exposed during support.',
                    'Incorrect. Payment terms are separate from security.',
                    'Incorrect. Badges alone don\'t ensure security.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Secure Third Party Connectivity',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Third Party', 'NDA', 'Vendor Access'],
                    'tags' => ['third-party', 'nda'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // VoIP Encryption - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which protocol provides encryption for VoIP media streams?',
                'options' => [
                    'SIP',
                    'RTP',
                    'SRTP',
                    'H.323',
                ],
                'correct_options' => ['SRTP'],
                'justifications' => [
                    'Incorrect. SIP handles signaling, not media encryption.',
                    'Incorrect. RTP is unencrypted.',
                    'Correct! SRTP (Secure RTP) encrypts voice/video streams.',
                    'Incorrect. H.323 is a signaling protocol.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Voice Video Collaboration',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['SRTP', 'VoIP Encryption', 'Media Security'],
                    'tags' => ['srtp', 'voip-encryption'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Remote Access VPN - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the best practice for securing administrative remote access?',
                'options' => [
                    'Use standard user VPN',
                    'Implement jump server with MFA',
                    'Allow direct RDP from internet',
                    'Use shared administrative account',
                ],
                'correct_options' => ['Implement jump server with MFA'],
                'justifications' => [
                    'Incorrect. Admin access needs stronger controls.',
                    'Correct! Jump servers provide isolation and MFA adds authentication strength.',
                    'Incorrect. Direct internet exposure is risky.',
                    'Incorrect. Shared accounts prevent accountability.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Remote Access',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Jump Server', 'MFA', 'Administrative Access'],
                    'tags' => ['jump-server', 'admin-access'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Backhaul Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should organizations secure backhaul network connections?',
                'options' => [
                    'Rely on physical security only',
                    'Implement IPSec tunnels',
                    'Use unencrypted links',
                    'Trust the carrier security',
                ],
                'correct_options' => ['Implement IPSec tunnels'],
                'justifications' => [
                    'Incorrect. Encryption is also needed.',
                    'Correct! IPSec provides authentication and encryption for backhaul links.',
                    'Incorrect. Encryption is essential.',
                    'Incorrect. Defense in depth requires own controls.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Data Communications',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Backhaul', 'IPSec', 'Link Encryption'],
                    'tags' => ['backhaul', 'ipsec-tunnels'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Vendor Management - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What control ensures secure third-party remote support sessions?',
                'options' => [
                    'Permanent VPN access',
                    'Session recording and monitoring',
                    'Unlimited access hours',
                    'Vendor-controlled accounts',
                ],
                'correct_options' => ['Session recording and monitoring'],
                'justifications' => [
                    'Incorrect. Time-limited access is better.',
                    'Correct! Recording provides audit trail and monitoring enables real-time oversight.',
                    'Incorrect. Access should be time-limited.',
                    'Incorrect. Organization should control accounts.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Third Party Connectivity',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Session Recording', 'Vendor Access', 'Monitoring'],
                    'tags' => ['session-recording', 'vendor-monitoring'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // UC Security Architecture - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'In unified communications architecture, why should voice and data VLANs be separated?',
                'options' => [
                    'To reduce cable requirements',
                    'To isolate voice traffic and apply QoS',
                    'To increase bandwidth',
                    'To simplify management',
                ],
                'correct_options' => ['To isolate voice traffic and apply QoS'],
                'justifications' => [
                    'Incorrect. Same cables can carry both VLANs.',
                    'Correct! Separation enables security isolation and quality of service policies.',
                    'Incorrect. VLANs don\'t increase bandwidth.',
                    'Incorrect. Separation adds complexity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Secure Voice Video Collaboration',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Voice VLAN', 'QoS', 'UC Architecture'],
                    'tags' => ['voice-vlan', 'uc-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zero Trust Remote Access - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does zero trust architecture change traditional remote access design?',
                'options' => [
                    'Eliminates need for authentication',
                    'Verifies every connection regardless of location',
                    'Trusts all internal connections',
                    'Requires hardware tokens only',
                ],
                'correct_options' => ['Verifies every connection regardless of location'],
                'justifications' => [
                    'Incorrect. Zero trust increases authentication.',
                    'Correct! Zero trust treats all connections as untrusted, requiring continuous verification.',
                    'Incorrect. Zero trust eliminates implicit trust.',
                    'Incorrect. Multiple factors beyond hardware.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Secure Remote Access',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Zero Trust', 'Remote Access', 'Continuous Verification'],
                    'tags' => ['zero-trust', 'continuous-verification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Satellite Link Analysis - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What makes satellite communications vulnerable to replay attacks?',
                'options' => [
                    'High bandwidth',
                    'Long propagation delays',
                    'Digital encoding',
                    'Ground station design',
                ],
                'correct_options' => ['Long propagation delays'],
                'justifications' => [
                    'Incorrect. Bandwidth doesn\'t affect replay attacks.',
                    'Correct! Long delays make time-based anti-replay mechanisms challenging.',
                    'Incorrect. Encoding type doesn\'t enable replay.',
                    'Incorrect. Vulnerability is in the transmission.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Secure Data Communications',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Satellite Delay', 'Replay Attacks', 'Propagation'],
                    'tags' => ['satellite-vulnerability', 'replay-attacks'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Supply Chain Risk - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What risk does using third-party telecom providers introduce?',
                'options' => [
                    'Increased costs only',
                    'Potential data interception and modification',
                    'Slower connection speeds',
                    'Complex billing',
                ],
                'correct_options' => ['Potential data interception and modification'],
                'justifications' => [
                    'Incorrect. Cost is not a security risk.',
                    'Correct! Third parties could potentially access or modify data in transit.',
                    'Incorrect. Speed is performance, not security.',
                    'Incorrect. Billing is administrative.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Secure Third Party Connectivity',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Telecom Security', 'Data Interception', 'Third Party Risk'],
                    'tags' => ['telecom-risk', 'data-interception'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // WebRTC Security - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How would you evaluate the security of a WebRTC implementation for enterprise video conferencing?',
                'options' => [
                    'Check if it uses HTTPS only',
                    'Assess DTLS-SRTP implementation and STUN/TURN server security',
                    'Verify camera permissions',
                    'Test bandwidth usage',
                ],
                'correct_options' => ['Assess DTLS-SRTP implementation and STUN/TURN server security'],
                'justifications' => [
                    'Incorrect. HTTPS is just one component.',
                    'Correct! DTLS-SRTP secures media streams and STUN/TURN servers handle NAT traversal securely.',
                    'Incorrect. Permissions are basic requirement.',
                    'Incorrect. Bandwidth is not security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Secure Voice Video Collaboration',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['WebRTC', 'DTLS-SRTP', 'STUN/TURN'],
                    'tags' => ['webrtc', 'dtls-srtp'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // PAM Evaluation - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What criteria should be used to evaluate a Privileged Access Management solution for remote administration?',
                'options' => [
                    'Cost and vendor reputation only',
                    'Session recording, credential vaulting, and just-in-time access',
                    'Network bandwidth requirements',
                    'User interface design',
                ],
                'correct_options' => ['Session recording, credential vaulting, and just-in-time access'],
                'justifications' => [
                    'Incorrect. Technical capabilities are critical.',
                    'Correct! These features provide accountability, credential protection, and least privilege.',
                    'Incorrect. Bandwidth is secondary concern.',
                    'Incorrect. UI is less important than security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Secure Remote Access',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['PAM', 'Credential Vaulting', 'JIT Access'],
                    'tags' => ['pam', 'privileged-access'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // MPLS Security Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a secure architecture for MPLS-based backhaul connecting multiple branch offices. What is the most critical security consideration?',
                'options' => [
                    'MPLS inherent security is sufficient',
                    'Implement CE-to-CE IPSec over MPLS',
                    'Use provider-managed firewalls only',
                    'Rely on physical circuit security',
                ],
                'correct_options' => ['Implement CE-to-CE IPSec over MPLS'],
                'justifications' => [
                    'Incorrect. MPLS provides separation, not encryption.',
                    'Correct! Customer Edge to Customer Edge IPSec ensures end-to-end encryption independent of provider.',
                    'Incorrect. Customer should control security.',
                    'Incorrect. Logical security needed too.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Secure Data Communications',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['MPLS Security', 'CE-to-CE IPSec', 'Backhaul Design'],
                    'tags' => ['mpls', 'ce-to-ce-ipsec'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Collaboration Platform Integration - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When integrating Microsoft Teams with enterprise systems, which security control is most important?',
                'options' => [
                    'Enable all features by default',
                    'Configure conditional access policies',
                    'Allow guest access globally',
                    'Disable audit logging',
                ],
                'correct_options' => ['Configure conditional access policies'],
                'justifications' => [
                    'Incorrect. Features should be selectively enabled.',
                    'Correct! Conditional access enforces context-aware security policies.',
                    'Incorrect. Guest access needs careful control.',
                    'Incorrect. Audit logging is essential.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Voice Video Collaboration',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Teams Security', 'Conditional Access', 'Collaboration'],
                    'tags' => ['teams', 'conditional-access'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Remote Desktop Gateway - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary security benefit of using Remote Desktop Gateway?',
                'options' => [
                    'Faster connection speeds',
                    'Eliminates need for RDP encryption',
                    'Provides HTTPS tunnel for RDP traffic',
                    'Reduces licensing costs',
                ],
                'correct_options' => ['Provides HTTPS tunnel for RDP traffic'],
                'justifications' => [
                    'Incorrect. Speed is not the benefit.',
                    'Incorrect. RDP encryption still needed.',
                    'Correct! RD Gateway encapsulates RDP in HTTPS, adding a security layer.',
                    'Incorrect. Licensing is not security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Remote Access',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['RD Gateway', 'HTTPS Tunnel', 'RDP Security'],
                    'tags' => ['rd-gateway', 'rdp-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Low Earth Orbit Security - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do LEO satellite constellations like Starlink present different security challenges than traditional geostationary satellites?',
                'options' => [
                    'They are completely secure',
                    'Frequent handoffs increase attack surface',
                    'They use stronger encryption',
                    'Ground stations are unnecessary',
                ],
                'correct_options' => ['Frequent handoffs increase attack surface'],
                'justifications' => [
                    'Incorrect. No system is completely secure.',
                    'Correct! Frequent satellite handoffs create more opportunities for attacks.',
                    'Incorrect. Encryption depends on implementation.',
                    'Incorrect. Ground stations still required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Secure Data Communications',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['LEO Satellites', 'Starlink', 'Handoff Security'],
                    'tags' => ['leo-satellites', 'handoff-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Carrier Security Assessment - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What should be included in a security assessment of a telecommunications carrier?',
                'options' => [
                    'Price comparison only',
                    'SOC 2 reports and security certifications',
                    'Marketing materials review',
                    'Executive backgrounds',
                ],
                'correct_options' => ['SOC 2 reports and security certifications'],
                'justifications' => [
                    'Incorrect. Price doesn\'t indicate security.',
                    'Correct! SOC 2 and certifications provide third-party validation of security controls.',
                    'Incorrect. Marketing doesn\'t prove security.',
                    'Incorrect. Focus on technical controls.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Secure Third Party Connectivity',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['SOC 2', 'Carrier Assessment', 'Security Certification'],
                    'tags' => ['soc2', 'carrier-assessment'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zoom E2EE - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What limitation exists when enabling end-to-end encryption in Zoom meetings?',
                'options' => [
                    'Video quality decreases',
                    'Cloud recording becomes unavailable',
                    'Meetings are limited to 10 participants',
                    'Screen sharing is disabled',
                ],
                'correct_options' => ['Cloud recording becomes unavailable'],
                'justifications' => [
                    'Incorrect. E2EE doesn\'t affect quality.',
                    'Correct! E2EE prevents Zoom from decrypting and recording in the cloud.',
                    'Incorrect. Participant limits are higher.',
                    'Incorrect. Screen sharing still works.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Voice Video Collaboration',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Zoom E2EE', 'Cloud Recording', 'Encryption Trade-offs'],
                    'tags' => ['zoom-e2ee', 'cloud-recording'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SASE Architecture - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should organizations evaluate SASE solutions for secure remote access?',
                'options' => [
                    'Focus only on VPN replacement',
                    'Assess integration of ZTNA, CASB, and SWG capabilities',
                    'Consider bandwidth costs alone',
                    'Require on-premises deployment',
                ],
                'correct_options' => ['Assess integration of ZTNA, CASB, and SWG capabilities'],
                'justifications' => [
                    'Incorrect. SASE is more than VPN.',
                    'Correct! SASE combines Zero Trust Network Access, Cloud Access Security Broker, and Secure Web Gateway.',
                    'Incorrect. Security capabilities are key.',
                    'Incorrect. SASE is cloud-delivered.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Secure Remote Access',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['SASE', 'ZTNA', 'CASB', 'SWG'],
                    'tags' => ['sase', 'cloud-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // 5G Network Slicing - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does 5G network slicing impact security for enterprise data communications?',
                'options' => [
                    'No security impact',
                    'Creates isolated virtual networks with different security profiles',
                    'Reduces encryption requirements',
                    'Eliminates need for VPNs',
                ],
                'correct_options' => ['Creates isolated virtual networks with different security profiles'],
                'justifications' => [
                    'Incorrect. Significant security implications.',
                    'Correct! Network slicing enables customized security per virtual network slice.',
                    'Incorrect. Encryption still critical.',
                    'Incorrect. VPNs provide additional security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Secure Data Communications',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['5G Security', 'Network Slicing', 'Virtual Networks'],
                    'tags' => ['5g-slicing', 'virtual-networks'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Vendor Privileged Access - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the most effective control for managing vendor privileged access to critical infrastructure?',
                'options' => [
                    'Permanent vendor accounts with strong passwords',
                    'Vendor-managed VPN with logging',
                    'Just-in-time access with approval workflow',
                    'Quarterly access reviews',
                ],
                'correct_options' => ['Just-in-time access with approval workflow'],
                'justifications' => [
                    'Incorrect. Permanent access increases risk.',
                    'Incorrect. Organization should manage access.',
                    'Correct! JIT access minimizes exposure with controlled, temporary elevation.',
                    'Incorrect. Reviews are reactive, not preventive.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Secure Third Party Connectivity',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['JIT Access', 'Vendor PAM', 'Approval Workflow'],
                    'tags' => ['jit-access', 'vendor-pam'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100 total...

            // SIP Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which attack specifically targets SIP-based VoIP systems?',
                'options' => [
                    'SQL injection',
                    'INVITE flooding',
                    'Path traversal',
                    'Buffer overflow',
                ],
                'correct_options' => ['INVITE flooding'],
                'justifications' => [
                    'Incorrect. SQL injection targets databases.',
                    'Correct! INVITE flooding is a SIP-specific DoS attack.',
                    'Incorrect. Path traversal is file system attack.',
                    'Incorrect. Generic memory attack.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Voice Video Collaboration',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['SIP Attacks', 'INVITE Flooding', 'VoIP DoS'],
                    'tags' => ['sip-attacks', 'invite-flooding'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Bastion Host Design - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why should bastion hosts be deployed in a DMZ for remote access?',
                'options' => [
                    'To improve connection speed',
                    'To provide network isolation and monitoring point',
                    'To reduce hardware costs',
                    'To simplify user access',
                ],
                'correct_options' => ['To provide network isolation and monitoring point'],
                'justifications' => [
                    'Incorrect. Location doesn\'t affect speed.',
                    'Correct! DMZ placement isolates the bastion and enables monitoring of all access.',
                    'Incorrect. May increase costs.',
                    'Incorrect. Adds complexity for security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Secure Remote Access',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Bastion Host', 'DMZ', 'Network Isolation'],
                    'tags' => ['bastion-host', 'dmz-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Quantum-Safe Communications - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should organizations prepare satellite communications for post-quantum cryptography?',
                'options' => [
                    'Wait for quantum computers to exist',
                    'Implement crypto-agile systems now',
                    'Increase current key sizes only',
                    'Rely on physical security',
                ],
                'correct_options' => ['Implement crypto-agile systems now'],
                'justifications' => [
                    'Incorrect. Preparation needed before threat.',
                    'Correct! Crypto-agility allows algorithm updates without infrastructure changes.',
                    'Incorrect. Quantum attacks break current algorithms.',
                    'Incorrect. Encryption still necessary.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Secure Data Communications',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Post-Quantum', 'Crypto-Agility', 'Satellite Security'],
                    'tags' => ['post-quantum', 'crypto-agility'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Hardware Vendor Access - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security measure should be implemented for hardware vendor diagnostic access?',
                'options' => [
                    'Allow permanent backdoor access',
                    'Disable all remote diagnostics',
                    'Use vendor-initiated outbound connections',
                    'Grant unrestricted inbound access',
                ],
                'correct_options' => ['Use vendor-initiated outbound connections'],
                'justifications' => [
                    'Incorrect. Backdoors are security risks.',
                    'Incorrect. Diagnostics may be necessary.',
                    'Correct! Outbound connections from inside the network are more controllable.',
                    'Incorrect. Inbound access is riskier.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Third Party Connectivity',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Vendor Diagnostics', 'Outbound Connections', 'Hardware Support'],
                    'tags' => ['vendor-diagnostics', 'outbound-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Emergency Communications - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'During a security incident, why might organizations use out-of-band communication channels?',
                'options' => [
                    'They are faster',
                    'Primary channels may be compromised',
                    'They are cheaper',
                    'Regulations require it',
                ],
                'correct_options' => ['Primary channels may be compromised'],
                'justifications' => [
                    'Incorrect. Speed isn\'t the main factor.',
                    'Correct! Attackers may monitor or control primary communication channels.',
                    'Incorrect. Cost isn\'t the driver.',
                    'Incorrect. It\'s a security decision.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Secure Voice Video Collaboration',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Out-of-Band', 'Incident Response', 'Emergency Comms'],
                    'tags' => ['out-of-band', 'incident-comms'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // VDI Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is a key security advantage of Virtual Desktop Infrastructure for remote access?',
                'options' => [
                    'Users work faster',
                    'Data remains in the data center',
                    'Less expensive than laptops',
                    'No security updates needed',
                ],
                'correct_options' => ['Data remains in the data center'],
                'justifications' => [
                    'Incorrect. Performance varies.',
                    'Correct! VDI keeps data centralized, reducing endpoint data exposure.',
                    'Incorrect. Cost depends on scale.',
                    'Incorrect. VDI still needs updates.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Remote Access',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['VDI Security', 'Data Centralization', 'Remote Desktop'],
                    'tags' => ['vdi', 'data-centralization'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Microwave Links - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What weather condition most affects microwave communication links?',
                'options' => [
                    'Wind',
                    'Rain',
                    'Snow',
                    'Temperature',
                ],
                'correct_options' => ['Rain'],
                'justifications' => [
                    'Incorrect. Wind affects antennas, not signal.',
                    'Correct! Rain causes signal attenuation in microwave frequencies.',
                    'Incorrect. Snow has less impact than rain.',
                    'Incorrect. Temperature has minimal effect.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Secure Data Communications',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Microwave Links', 'Rain Fade', 'Signal Attenuation'],
                    'tags' => ['microwave', 'rain-fade'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Managed Service Provider - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary security concern with Managed Service Provider access?',
                'options' => [
                    'High costs',
                    'Single point of compromise for multiple clients',
                    'Slow response times',
                    'Complex contracts',
                ],
                'correct_options' => ['Single point of compromise for multiple clients'],
                'justifications' => [
                    'Incorrect. Cost isn\'t security concern.',
                    'Correct! MSP compromise can affect all their clients (supply chain attack).',
                    'Incorrect. Performance issue, not security.',
                    'Incorrect. Legal issue, not security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Secure Third Party Connectivity',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['MSP Security', 'Supply Chain', 'Multi-Client Risk'],
                    'tags' => ['msp-security', 'supply-chain'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Unified Communications Encryption - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When evaluating UC platform encryption, what should be verified beyond TLS for signaling?',
                'options' => [
                    'GUI responsiveness',
                    'Media encryption and key exchange protocols',
                    'Number of supported codecs',
                    'Maximum concurrent users',
                ],
                'correct_options' => ['Media encryption and key exchange protocols'],
                'justifications' => [
                    'Incorrect. UI is not security.',
                    'Correct! Media streams need separate encryption (SRTP) with secure key exchange (DTLS-SRTP).',
                    'Incorrect. Codecs are functionality.',
                    'Incorrect. Capacity is not encryption.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Secure Voice Video Collaboration',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['UC Encryption', 'Media Security', 'Key Exchange'],
                    'tags' => ['uc-encryption', 'media-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cloud Access Service Broker - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does CASB enhance security for remote users accessing cloud services?',
                'options' => [
                    'Blocks all cloud access',
                    'Provides visibility and control between users and cloud services',
                    'Increases internet bandwidth',
                    'Replaces cloud authentication',
                ],
                'correct_options' => ['Provides visibility and control between users and cloud services'],
                'justifications' => [
                    'Incorrect. CASB enables secure access.',
                    'Correct! CASB acts as security control point with DLP, access control, and threat protection.',
                    'Incorrect. CASB may impact performance.',
                    'Incorrect. CASB integrates with authentication.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Secure Remote Access',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['CASB', 'Cloud Security', 'Access Control'],
                    'tags' => ['casb', 'cloud-access'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Inter-satellite Links - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What unique security challenge do inter-satellite laser links present?',
                'options' => [
                    'Power consumption',
                    'Difficulty in detecting interception',
                    'Slow data rates',
                    'High latency',
                ],
                'correct_options' => ['Difficulty in detecting interception'],
                'justifications' => [
                    'Incorrect. Power is operational concern.',
                    'Correct! Laser intercept in space is hard to detect unlike RF monitoring.',
                    'Incorrect. Laser links are high-speed.',
                    'Incorrect. Latency is distance-based.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Secure Data Communications',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Inter-satellite', 'Laser Links', 'Space Security'],
                    'tags' => ['satellite-laser', 'space-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Escrow Access - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should organizations handle security for software escrow agent access?',
                'options' => [
                    'Grant permanent read access',
                    'Implement triggered access with dual control',
                    'Allow vendor to manage access',
                    'Provide source code copies',
                ],
                'correct_options' => ['Implement triggered access with dual control'],
                'justifications' => [
                    'Incorrect. Access should be conditional.',
                    'Correct! Escrow access requires specific triggers and multiple approvals for security.',
                    'Incorrect. Independence required.',
                    'Incorrect. Defeats escrow purpose.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Secure Third Party Connectivity',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Software Escrow', 'Dual Control', 'Triggered Access'],
                    'tags' => ['escrow-security', 'dual-control'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // HD Voice Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security consideration is specific to HD voice implementations?',
                'options' => [
                    'Lower bandwidth usage',
                    'Increased codec complexity may hide malware',
                    'Simpler encryption',
                    'Reduced call quality',
                ],
                'correct_options' => ['Increased codec complexity may hide malware'],
                'justifications' => [
                    'Incorrect. HD voice uses more bandwidth.',
                    'Correct! Complex codecs provide more places to hide malicious payloads.',
                    'Incorrect. Encryption complexity unchanged.',
                    'Incorrect. HD improves quality.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Voice Video Collaboration',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['HD Voice', 'Codec Security', 'Voice Malware'],
                    'tags' => ['hd-voice', 'codec-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Split Tunneling - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why do security teams often prohibit split tunneling on VPN connections?',
                'options' => [
                    'It uses more bandwidth',
                    'It bypasses corporate security controls',
                    'It\'s too complex to configure',
                    'It slows down connections',
                ],
                'correct_options' => ['It bypasses corporate security controls'],
                'justifications' => [
                    'Incorrect. Split tunneling saves bandwidth.',
                    'Correct! Split tunneling allows direct internet access, bypassing corporate security stack.',
                    'Incorrect. Configuration is straightforward.',
                    'Incorrect. It typically improves performance.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Secure Remote Access',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Split Tunneling', 'VPN Security', 'Security Bypass'],
                    'tags' => ['split-tunneling', 'vpn-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Submarine Cables - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary method for securing submarine cable communications?',
                'options' => [
                    'Physical guards along cable',
                    'Encryption at terminal stations',
                    'Waterproof enclosures',
                    'Frequent cable replacement',
                ],
                'correct_options' => ['Encryption at terminal stations'],
                'justifications' => [
                    'Incorrect. Impractical for ocean cables.',
                    'Correct! End-to-end encryption at cable landing stations protects data.',
                    'Incorrect. Cables are already waterproof.',
                    'Incorrect. Cables last decades.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Data Communications',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Submarine Cables', 'Terminal Encryption', 'Undersea Security'],
                    'tags' => ['submarine-cables', 'terminal-encryption'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // API Gateway Security - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do API gateways enhance security for third-party service integration?',
                'options' => [
                    'By increasing API speed',
                    'Through centralized authentication and rate limiting',
                    'By reducing server costs',
                    'Through data compression',
                ],
                'correct_options' => ['Through centralized authentication and rate limiting'],
                'justifications' => [
                    'Incorrect. Speed is not security.',
                    'Correct! API gateways provide single point for auth, rate limits, and security policies.',
                    'Incorrect. Cost is not security.',
                    'Incorrect. Compression is not security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Secure Third Party Connectivity',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['API Gateway', 'Rate Limiting', 'Centralized Auth'],
                    'tags' => ['api-gateway', 'rate-limiting'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // WebRTC TURN Server - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security risk must be considered when deploying TURN servers for WebRTC?',
                'options' => [
                    'High CPU usage',
                    'Potential for traffic amplification attacks',
                    'Complex configuration',
                    'Browser compatibility',
                ],
                'correct_options' => ['Potential for traffic amplification attacks'],
                'justifications' => [
                    'Incorrect. Performance, not security.',
                    'Correct! TURN servers can be abused for DDoS amplification if not properly secured.',
                    'Incorrect. Complexity alone isn\'t risk.',
                    'Incorrect. Compatibility is functionality.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Secure Voice Video Collaboration',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['TURN Server', 'DDoS Amplification', 'WebRTC Security'],
                    'tags' => ['turn-server', 'ddos-amplification'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Remote Browser Isolation - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does Remote Browser Isolation enhance security for remote workers?',
                'options' => [
                    'Faster browsing speeds',
                    'Executes web content in isolated container away from endpoint',
                    'Reduces bandwidth usage',
                    'Simplifies browser updates',
                ],
                'correct_options' => ['Executes web content in isolated container away from endpoint'],
                'justifications' => [
                    'Incorrect. May reduce speed.',
                    'Correct! RBI isolates potentially malicious web content from user devices.',
                    'Incorrect. May increase bandwidth.',
                    'Incorrect. Updates still needed.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Secure Remote Access',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['RBI', 'Browser Isolation', 'Container Security'],
                    'tags' => ['rbi', 'browser-isolation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Edge Computing Security - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a secure architecture for edge computing nodes processing sensitive data. What is the most critical security control?',
                'options' => [
                    'High-bandwidth connections to cloud',
                    'Hardware-based trusted execution environments',
                    'Regular software updates only',
                    'Centralized management console',
                ],
                'correct_options' => ['Hardware-based trusted execution environments'],
                'justifications' => [
                    'Incorrect. Bandwidth is not security.',
                    'Correct! TEEs provide hardware-isolated secure processing for sensitive data at the edge.',
                    'Incorrect. Updates alone insufficient.',
                    'Incorrect. Management is one aspect.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Secure Data Communications',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Edge Computing', 'TEE', 'Hardware Security'],
                    'tags' => ['edge-security', 'tee'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zero Trust Service Mesh - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a zero trust service mesh for microservices communication. Which component provides the strongest security guarantee?',
                'options' => [
                    'Network segmentation alone',
                    'mTLS with certificate-per-service identity',
                    'API gateway authentication',
                    'Container isolation',
                ],
                'correct_options' => ['mTLS with certificate-per-service identity'],
                'justifications' => [
                    'Incorrect. Segmentation is one layer.',
                    'Correct! Service-specific certificates with mTLS provide cryptographic service identity and encryption.',
                    'Incorrect. Gateway is perimeter only.',
                    'Incorrect. Containers can be compromised.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Secure Third Party Connectivity',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Secure Communications',
                    'references' => ['Service Mesh', 'mTLS', 'Zero Trust'],
                    'tags' => ['service-mesh', 'mtls'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Shuffle questions while maintaining difficulty distribution
        $difficultyGroups = [];
        foreach ($questions as $question) {
            $difficultyGroups[$question['difficulty_id']][] = $question;
        }

        $finalQuestions = [];
        $distributions = [
            1 => 5,   // Very Easy (5%)
            2 => 20,  // Easy (20%)
            3 => 45,  // Medium (45%)
            4 => 25,  // Hard (25%)
            5 => 5,    // Very Hard (5%)
        ];

        foreach ($distributions as $difficulty => $count) {
            if (isset($difficultyGroups[$difficulty])) {
                shuffle($difficultyGroups[$difficulty]);
                $finalQuestions = array_merge(
                    $finalQuestions,
                    array_slice($difficultyGroups[$difficulty], 0, $count)
                );
            }
        }

        // Insert questions
        foreach ($finalQuestions as $index => $questionData) {
            // Get topic ID
            $lessonCode = 'secure-communications'; // D4L5
            $topicId = DB::table('topics')
                ->where('code', $questionData['topic_code'])
                ->whereHas('lesson', function ($query) use ($lessonCode) {
                    $query->where('code', $lessonCode);
                })
                ->value('id');

            if (! $topicId) {
                $this->command->warn("Topic not found: {$questionData['topic_code']} in lesson {$lessonCode}");

                continue;
            }

            unset($questionData['topic_code']);

            try {
                // Create question
                $question = Question::create(array_merge($questionData, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));

                // Attach to topic
                DB::table('question_topic')->insert([
                    'question_id' => $question->id,
                    'topic_id' => $topicId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if (($index + 1) % 10 === 0) {
                    $this->command->info('  Processed '.($index + 1).' questions...');
                }
            } catch (\Exception $e) {
                $this->command->error('Failed to create question: '.$e->getMessage());
                $this->command->warn('Question content: '.$questionData['content']);
            }
        }

        $this->command->info('✅ Successfully seeded '.count($finalQuestions).' D4L5 Secure Communications questions');
    }
}
