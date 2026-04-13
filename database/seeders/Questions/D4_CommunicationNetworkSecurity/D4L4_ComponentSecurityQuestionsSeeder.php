<?php

namespace Database\Seeders\Questions\D4_CommunicationNetworkSecurity;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D4L4_ComponentSecurityQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D4L4 Component Security Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Infrastructure Redundancy - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does redundant power supply in network infrastructure provide?',
                'options' => [
                    'Faster processing',
                    'Continued operation during power failure',
                    'Lower costs',
                    'Better security',
                ],
                'correct_options' => ['Continued operation during power failure'],
                'justifications' => [
                    'Incorrect. Power redundancy doesn\'t affect speed.',
                    'Correct! Redundant power supplies ensure equipment continues operating if one power source fails.',
                    'Incorrect. Redundancy increases costs.',
                    'Incorrect. Availability, not security feature.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Infrastructure Operation',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Power Redundancy', 'Infrastructure', 'Availability'],
                    'tags' => ['redundant-power', 'availability'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // NAC Purpose - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary purpose of Network Access Control (NAC)?',
                'options' => [
                    'Increase network speed',
                    'Control device access to network resources',
                    'Encrypt all traffic',
                    'Monitor bandwidth usage',
                ],
                'correct_options' => ['Control device access to network resources'],
                'justifications' => [
                    'Incorrect. NAC is about access control.',
                    'Correct! NAC enforces policies about which devices can access the network.',
                    'Incorrect. NAC controls access, not encryption.',
                    'Incorrect. Bandwidth monitoring is separate.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'NAC Systems',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['NAC', 'Access Control', 'Device Authentication'],
                    'tags' => ['nac', 'access-control'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Transmission Media - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which transmission medium is most resistant to electromagnetic interference?',
                'options' => [
                    'Coaxial cable',
                    'Unshielded twisted pair',
                    'Fiber optic cable',
                    'Wireless',
                ],
                'correct_options' => ['Fiber optic cable'],
                'justifications' => [
                    'Incorrect. Coax has some shielding but not immune.',
                    'Incorrect. UTP is susceptible to EMI.',
                    'Correct! Fiber optic uses light, making it immune to electromagnetic interference.',
                    'Incorrect. Wireless is very susceptible to EMI.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Transmission Media Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Fiber Optic', 'EMI', 'Transmission Media'],
                    'tags' => ['fiber-optic', 'emi-resistance'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Endpoint Security - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is a key component of endpoint security?',
                'options' => [
                    'Network switches',
                    'Host-based firewall',
                    'Core routers',
                    'WAN links',
                ],
                'correct_options' => ['Host-based firewall'],
                'justifications' => [
                    'Incorrect. Switches are network infrastructure.',
                    'Correct! Host-based firewalls protect individual endpoints from network threats.',
                    'Incorrect. Routers are network devices.',
                    'Incorrect. WAN links are connections.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Endpoint Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Endpoint Security', 'Host Firewall', 'Endpoint Protection'],
                    'tags' => ['endpoint', 'host-firewall'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // NAC Components - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which component performs device health checks in NAC?',
                'options' => [
                    'DHCP server',
                    'Policy server/engine',
                    'DNS server',
                    'File server',
                ],
                'correct_options' => ['Policy server/engine'],
                'justifications' => [
                    'Incorrect. DHCP assigns addresses.',
                    'Correct! NAC policy server evaluates device compliance with security policies.',
                    'Incorrect. DNS resolves names.',
                    'Incorrect. File servers store data.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'NAC Systems',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['NAC Architecture', 'Policy Server', 'Health Checks'],
                    'tags' => ['nac', 'policy-server'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cable Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can physical security of network cables be enhanced?',
                'options' => [
                    'Use wireless only',
                    'Run cables through secured conduits',
                    'Use longer cables',
                    'Paint cables red',
                ],
                'correct_options' => ['Run cables through secured conduits'],
                'justifications' => [
                    'Incorrect. Wireless has its own vulnerabilities.',
                    'Correct! Secured conduits protect cables from tampering and unauthorized taps.',
                    'Incorrect. Length doesn\'t improve security.',
                    'Incorrect. Color doesn\'t affect security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Transmission Media Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Cable Security', 'Physical Protection', 'Conduits'],
                    'tags' => ['cable-security', 'physical-protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Endpoint Detection - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What distinguishes EDR from traditional antivirus?',
                'options' => [
                    'Faster scanning',
                    'Behavioral analysis and threat hunting capabilities',
                    'Lower cost',
                    'Smaller installation size',
                ],
                'correct_options' => ['Behavioral analysis and threat hunting capabilities'],
                'justifications' => [
                    'Incorrect. Speed isn\'t the key difference.',
                    'Correct! EDR provides continuous monitoring, behavioral analysis, and active threat hunting.',
                    'Incorrect. EDR is typically more expensive.',
                    'Incorrect. EDR requires more resources.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Endpoint Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['EDR', 'Behavioral Analysis', 'Threat Hunting'],
                    'tags' => ['edr', 'behavioral-analysis'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Warranty Security - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is vendor support important for infrastructure security?',
                'options' => [
                    'Lower prices',
                    'Security patches and firmware updates',
                    'Faster equipment',
                    'Better colors',
                ],
                'correct_options' => ['Security patches and firmware updates'],
                'justifications' => [
                    'Incorrect. Price not related to security.',
                    'Correct! Vendor support ensures continued security updates for vulnerabilities.',
                    'Incorrect. Speed not related to support.',
                    'Incorrect. Aesthetics not security-related.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Infrastructure Operation',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Vendor Support', 'Security Updates', 'Patch Management'],
                    'tags' => ['vendor-support', 'patches'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Virtual NAC - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What advantage does virtual NAC have over physical NAC appliances?',
                'options' => [
                    'No advantages',
                    'Scalability and cloud integration',
                    'Physical security',
                    'No network required',
                ],
                'correct_options' => ['Scalability and cloud integration'],
                'justifications' => [
                    'Incorrect. Virtual NAC has several advantages.',
                    'Correct! Virtual NAC scales dynamically and integrates with cloud environments.',
                    'Incorrect. Physical appliances have physical security.',
                    'Incorrect. Still requires network connectivity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'NAC Systems',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Virtual NAC', 'Cloud Integration', 'Scalability'],
                    'tags' => ['virtual-nac', 'cloud'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Fiber Tapping - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can fiber optic cables be protected against tapping?',
                'options' => [
                    'Use copper instead',
                    'Monitor for light loss and physical intrusion',
                    'Paint the fiber',
                    'Use wireless',
                ],
                'correct_options' => ['Monitor for light loss and physical intrusion'],
                'justifications' => [
                    'Incorrect. Copper easier to tap.',
                    'Correct! Fiber tapping causes measurable light loss; monitoring detects intrusion attempts.',
                    'Incorrect. Paint doesn\'t prevent tapping.',
                    'Incorrect. Wireless has other vulnerabilities.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Transmission Media Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Fiber Tapping', 'Intrusion Detection', 'Light Loss Monitoring'],
                    'tags' => ['fiber-security', 'tapping-detection'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100...
            // UPS Security - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary security benefit of UPS systems?',
                'options' => [
                    'Faster processing',
                    'Availability during power outages',
                    'Data encryption',
                    'User authentication',
                ],
                'correct_options' => ['Availability during power outages'],
                'justifications' => [
                    'Incorrect. UPS doesn\'t affect processing speed.',
                    'Correct! UPS maintains system availability during power failures, preventing security monitoring gaps.',
                    'Incorrect. UPS doesn\'t encrypt data.',
                    'Incorrect. UPS doesn\'t handle authentication.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Infrastructure Operation',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['UPS', 'Power Continuity', 'Availability'],
                    'tags' => ['ups', 'availability'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // 802.1X Authentication - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What role does 802.1X play in NAC implementation?',
                'options' => [
                    'Provides DHCP services',
                    'Port-based network access control',
                    'DNS resolution',
                    'File sharing',
                ],
                'correct_options' => ['Port-based network access control'],
                'justifications' => [
                    'Incorrect. DHCP is separate service.',
                    'Correct! 802.1X provides port-based authentication for network access control.',
                    'Incorrect. DNS is name resolution.',
                    'Incorrect. Not related to file sharing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'NAC Systems',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['802.1X', 'Port Security', 'Authentication'],
                    'tags' => ['802.1x', 'port-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Copper Cable Vulnerabilities - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What makes copper cables vulnerable to eavesdropping?',
                'options' => [
                    'High cost',
                    'Electromagnetic emanations',
                    'Heavy weight',
                    'Slow speed',
                ],
                'correct_options' => ['Electromagnetic emanations'],
                'justifications' => [
                    'Incorrect. Cost not related to eavesdropping.',
                    'Correct! Copper cables emit electromagnetic signals that can be intercepted.',
                    'Incorrect. Weight not security-related.',
                    'Incorrect. Speed not related to eavesdropping.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Transmission Media Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Copper Cable', 'Electromagnetic Emanation', 'Eavesdropping'],
                    'tags' => ['copper-cable', 'emanations'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Endpoint Compliance - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does endpoint compliance checking verify?',
                'options' => [
                    'User happiness',
                    'Security policy adherence',
                    'Network speed',
                    'Hardware color',
                ],
                'correct_options' => ['Security policy adherence'],
                'justifications' => [
                    'Incorrect. Not measurable by compliance tools.',
                    'Correct! Compliance checking verifies endpoints meet security requirements like patches, AV status.',
                    'Incorrect. Performance not compliance issue.',
                    'Incorrect. Cosmetic, not security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Endpoint Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Endpoint Compliance', 'Policy Checking', 'Security Posture'],
                    'tags' => ['compliance', 'policy-adherence'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Generator Testing - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why must backup generators be tested regularly?',
                'options' => [
                    'To waste fuel',
                    'Ensure operational readiness',
                    'Make noise',
                    'Increase costs',
                ],
                'correct_options' => ['Ensure operational readiness'],
                'justifications' => [
                    'Incorrect. Testing uses fuel purposefully.',
                    'Correct! Regular testing ensures generators will function when needed for continuity.',
                    'Incorrect. Noise is byproduct, not purpose.',
                    'Incorrect. Testing prevents costly failures.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Infrastructure Operation',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Generator Testing', 'Operational Readiness', 'Maintenance'],
                    'tags' => ['generator', 'testing'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // NAC Quarantine - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What happens to non-compliant devices in NAC quarantine networks?',
                'options' => [
                    'Full network access',
                    'Limited access for remediation',
                    'Immediate disconnection',
                    'Permanent ban',
                ],
                'correct_options' => ['Limited access for remediation'],
                'justifications' => [
                    'Incorrect. Would defeat NAC purpose.',
                    'Correct! Quarantine networks provide restricted access to update/remediation resources.',
                    'Incorrect. Allows no remediation path.',
                    'Incorrect. Too restrictive for temporary issues.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'NAC Systems',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['NAC Quarantine', 'Remediation', 'Restricted Access'],
                    'tags' => ['nac-quarantine', 'remediation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Signal Propagation Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does signal propagation quality affect security?',
                'options' => [
                    'No security impact',
                    'Poor quality can indicate interference or attacks',
                    'Better quality means less security',
                    'Quality only affects speed',
                ],
                'correct_options' => ['Poor quality can indicate interference or attacks'],
                'justifications' => [
                    'Incorrect. Quality changes can indicate attacks.',
                    'Correct! Degraded signal quality may indicate jamming, interference, or man-in-the-middle attempts.',
                    'Incorrect. Quality and security are separate.',
                    'Incorrect. Can indicate security issues.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Transmission Media Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Signal Quality', 'Interference Detection', 'Attack Indicators'],
                    'tags' => ['signal-quality', 'interference'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Host-Based IPS - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What advantage does HIPS have over network IPS?',
                'options' => [
                    'Monitors all network traffic',
                    'Protects against local attacks and encrypted traffic',
                    'Lower cost',
                    'No installation required',
                ],
                'correct_options' => ['Protects against local attacks and encrypted traffic'],
                'justifications' => [
                    'Incorrect. HIPS monitors host, not network.',
                    'Correct! HIPS can detect local exploits and see decrypted traffic at the endpoint.',
                    'Incorrect. Requires per-host licensing.',
                    'Incorrect. Must be installed on each host.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Endpoint Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['HIPS', 'Local Attacks', 'Encrypted Traffic'],
                    'tags' => ['hips', 'endpoint-ips'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Infrastructure Lifecycle - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What happens when network equipment reaches end-of-life?',
                'options' => [
                    'It runs faster',
                    'No more security updates',
                    'Automatic replacement',
                    'Extended warranty',
                ],
                'correct_options' => ['No more security updates'],
                'justifications' => [
                    'Incorrect. Performance doesn\'t improve.',
                    'Correct! EOL equipment no longer receives security patches, creating vulnerabilities.',
                    'Incorrect. Manual replacement required.',
                    'Incorrect. Warranty typically expires.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Infrastructure Operation',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['End-of-Life', 'Security Updates', 'Equipment Lifecycle'],
                    'tags' => ['eol', 'lifecycle'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Agent vs Agentless NAC - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When should agentless NAC be preferred over agent-based?',
                'options' => [
                    'Always prefer agentless',
                    'IoT and unmanaged devices',
                    'High-security environments',
                    'Never use agentless',
                ],
                'correct_options' => ['IoT and unmanaged devices'],
                'justifications' => [
                    'Incorrect. Each has use cases.',
                    'Correct! Agentless NAC works for devices that can\'t run agents like IoT, printers.',
                    'Incorrect. Agent-based provides deeper control.',
                    'Incorrect. Agentless has valid uses.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'NAC Systems',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Agentless NAC', 'IoT Security', 'Device Types'],
                    'tags' => ['agentless-nac', 'iot'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // TEMPEST - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does TEMPEST protection address?',
                'options' => [
                    'Weather protection',
                    'Electromagnetic emanation security',
                    'Temperature control',
                    'Storm damage',
                ],
                'correct_options' => ['Electromagnetic emanation security'],
                'justifications' => [
                    'Incorrect. Not weather-related.',
                    'Correct! TEMPEST standards protect against information leakage through electromagnetic emanations.',
                    'Incorrect. Not temperature-related.',
                    'Incorrect. Not about storms.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Transmission Media Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['TEMPEST', 'Emanation Security', 'Information Leakage'],
                    'tags' => ['tempest', 'emanation-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Application Control - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security control prevents unauthorized software execution on endpoints?',
                'options' => [
                    'Antivirus only',
                    'Application whitelisting',
                    'Disk encryption',
                    'Network firewall',
                ],
                'correct_options' => ['Application whitelisting'],
                'justifications' => [
                    'Incorrect. AV is reactive, not preventive.',
                    'Correct! Application whitelisting only allows approved software to execute.',
                    'Incorrect. Protects data at rest.',
                    'Incorrect. Network control, not application.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Endpoint Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Application Control', 'Whitelisting', 'Execution Prevention'],
                    'tags' => ['app-control', 'whitelisting'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Dual Power Feeds - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the benefit of dual power feeds from different substations?',
                'options' => [
                    'Lower cost',
                    'Protection against regional power failures',
                    'Faster electricity',
                    'Better voltage',
                ],
                'correct_options' => ['Protection against regional power failures'],
                'justifications' => [
                    'Incorrect. Dual feeds cost more.',
                    'Correct! Different substations provide redundancy against localized power grid failures.',
                    'Incorrect. Speed not affected.',
                    'Incorrect. Voltage is standardized.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Infrastructure Operation',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Dual Power', 'Substation Diversity', 'Power Redundancy'],
                    'tags' => ['dual-power', 'redundancy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // NAC Integration - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should NAC integrate with existing security infrastructure?',
                'options' => [
                    'Replace all security tools',
                    'Interface with SIEM, directory services, and MDM',
                    'Operate independently',
                    'Disable other controls',
                ],
                'correct_options' => ['Interface with SIEM, directory services, and MDM'],
                'justifications' => [
                    'Incorrect. NAC complements existing tools.',
                    'Correct! NAC should integrate with SIEM for logging, directories for identity, MDM for mobile.',
                    'Incorrect. Integration provides better security.',
                    'Incorrect. Layered security needed.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'NAC Systems',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['NAC Integration', 'SIEM', 'Security Architecture'],
                    'tags' => ['nac-integration', 'siem'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cable Shielding Types - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does STP (Shielded Twisted Pair) protect against that UTP does not?',
                'options' => [
                    'Physical damage',
                    'Electromagnetic interference',
                    'Water damage',
                    'Stretching',
                ],
                'correct_options' => ['Electromagnetic interference'],
                'justifications' => [
                    'Incorrect. Both have similar physical properties.',
                    'Correct! STP includes shielding that reduces EMI susceptibility.',
                    'Incorrect. Neither is waterproof.',
                    'Incorrect. Shielding doesn\'t prevent stretching.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Transmission Media Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['STP', 'Cable Shielding', 'EMI Protection'],
                    'tags' => ['stp', 'shielding'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Endpoint Forensics - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What capability does endpoint forensics provide that network forensics cannot?',
                'options' => [
                    'Packet capture',
                    'Deleted file recovery and memory analysis',
                    'Traffic flow analysis',
                    'Bandwidth monitoring',
                ],
                'correct_options' => ['Deleted file recovery and memory analysis'],
                'justifications' => [
                    'Incorrect. Network forensics captures packets.',
                    'Correct! Endpoint forensics can recover deleted files and analyze system memory.',
                    'Incorrect. Network forensics specialty.',
                    'Incorrect. Network monitoring function.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Endpoint Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Endpoint Forensics', 'Memory Analysis', 'File Recovery'],
                    'tags' => ['forensics', 'endpoint-analysis'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Environmental Monitoring - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What should be monitored in equipment rooms besides temperature?',
                'options' => [
                    'Paint color',
                    'Humidity levels',
                    'Number of cables',
                    'Equipment age',
                ],
                'correct_options' => ['Humidity levels'],
                'justifications' => [
                    'Incorrect. Cosmetic, not operational.',
                    'Correct! Humidity affects equipment reliability and can cause failures.',
                    'Incorrect. Cable count not environmental.',
                    'Incorrect. Age tracked differently.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Infrastructure Operation',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Environmental Monitoring', 'Humidity', 'Equipment Rooms'],
                    'tags' => ['environmental', 'humidity'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // BYOD NAC - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What NAC challenge is unique to BYOD environments?',
                'options' => [
                    'Network speed',
                    'Device diversity and ownership',
                    'Cable management',
                    'Power consumption',
                ],
                'correct_options' => ['Device diversity and ownership'],
                'justifications' => [
                    'Incorrect. Speed not BYOD-specific.',
                    'Correct! BYOD brings varied devices and ownership complicates policy enforcement.',
                    'Incorrect. BYOD typically wireless.',
                    'Incorrect. Not BYOD-specific issue.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'NAC Systems',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['BYOD', 'NAC Challenges', 'Device Management'],
                    'tags' => ['byod', 'nac-challenges'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Fiber Bend Radius - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is minimum bend radius important for fiber optic security?',
                'options' => [
                    'Aesthetics',
                    'Prevents signal loss that could indicate tampering',
                    'Saves space',
                    'Reduces cost',
                ],
                'correct_options' => ['Prevents signal loss that could indicate tampering'],
                'justifications' => [
                    'Incorrect. Not about appearance.',
                    'Correct! Excessive bending causes measurable signal loss, tight bends might indicate tap attempts.',
                    'Incorrect. Safety, not space saving.',
                    'Incorrect. Proper installation costs more.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Transmission Media Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Fiber Optic', 'Bend Radius', 'Signal Loss'],
                    'tags' => ['fiber', 'bend-radius'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zero Trust Endpoints - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an endpoint security architecture for zero trust. Which combination is **MOST** comprehensive?',
                'options' => [
                    'Antivirus only',
                    'EDR, device trust scoring, continuous compliance, and micro-segmentation',
                    'Firewall only',
                    'VPN for all devices',
                ],
                'correct_options' => ['EDR, device trust scoring, continuous compliance, and micro-segmentation'],
                'justifications' => [
                    'Incorrect. Insufficient for zero trust.',
                    'Correct! Combines detection, trust evaluation, policy enforcement, and network isolation.',
                    'Incorrect. Single control insufficient.',
                    'Incorrect. VPN alone doesn\'t provide zero trust.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Endpoint Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Zero Trust', 'Endpoint Architecture', 'Comprehensive Security'],
                    'tags' => ['zero-trust', 'endpoint-architecture'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions for variety...
            // Smart PDU Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security feature do smart PDUs provide over traditional PDUs?',
                'options' => [
                    'More outlets',
                    'Remote monitoring and access control',
                    'Higher voltage',
                    'Colorful displays',
                ],
                'correct_options' => ['Remote monitoring and access control'],
                'justifications' => [
                    'Incorrect. Outlet count varies.',
                    'Correct! Smart PDUs enable remote power monitoring and per-outlet access control.',
                    'Incorrect. Voltage is standardized.',
                    'Incorrect. Display not security feature.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Infrastructure Operation',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Smart PDU', 'Remote Monitoring', 'Power Management'],
                    'tags' => ['smart-pdu', 'monitoring'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // NAC Guest Access - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should NAC handle guest network access?',
                'options' => [
                    'Block all guests',
                    'Isolated network with time-limited credentials',
                    'Full network access',
                    'No authentication required',
                ],
                'correct_options' => ['Isolated network with time-limited credentials'],
                'justifications' => [
                    'Incorrect. Guests often need access.',
                    'Correct! Guest isolation with temporary access balances security and usability.',
                    'Incorrect. Guests shouldn\'t have full access.',
                    'Incorrect. Authentication still required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'NAC Systems',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Guest Access', 'Network Isolation', 'Temporary Credentials'],
                    'tags' => ['guest-access', 'nac'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Media Converter Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security consideration applies to fiber-to-copper media converters?',
                'options' => [
                    'Speed increase',
                    'New attack surface between media types',
                    'Cost reduction',
                    'Signal amplification',
                ],
                'correct_options' => ['New attack surface between media types'],
                'justifications' => [
                    'Incorrect. Speed depends on weakest link.',
                    'Correct! Media converters can be targeted to intercept or modify traffic between media types.',
                    'Incorrect. Converters add cost.',
                    'Incorrect. Conversion, not amplification.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Transmission Media Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Media Converters', 'Attack Surface', 'Fiber-to-Copper'],
                    'tags' => ['media-converter', 'attack-surface'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Container Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What endpoint security challenge do containers present?',
                'options' => [
                    'Too slow',
                    'Ephemeral nature and shared kernel',
                    'Large size',
                    'Hardware requirements',
                ],
                'correct_options' => ['Ephemeral nature and shared kernel'],
                'justifications' => [
                    'Incorrect. Containers are lightweight.',
                    'Correct! Short-lived containers and shared kernel complicate traditional endpoint security.',
                    'Incorrect. Containers are smaller than VMs.',
                    'Incorrect. Lower requirements than VMs.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Endpoint Security',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Component Security',
                    'references' => ['Container Security', 'Ephemeral Workloads', 'Shared Kernel'],
                    'tags' => ['containers', 'endpoint-challenges'],
                    'estimated_time' => 120,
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

        $this->command->info('✓ D4L4 Component Security Questions seeded successfully!');
    }
}
