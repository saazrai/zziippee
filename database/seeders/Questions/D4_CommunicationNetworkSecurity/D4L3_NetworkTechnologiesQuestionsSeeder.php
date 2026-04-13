<?php

namespace Database\Seeders\Questions\D4_CommunicationNetworkSecurity;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D4L3_NetworkTechnologiesQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D4L3 Network Technologies Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Wireless Security Basics - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which wireless security protocol should NOT be used due to known vulnerabilities?',
                'options' => [
                    'WPA3',
                    'WPA2',
                    'WEP',
                    'EAP',
                ],
                'correct_options' => ['WEP'],
                'justifications' => [
                    'Incorrect. WPA3 is the latest and most secure.',
                    'Incorrect. WPA2 is still secure with proper configuration.',
                    'Correct! WEP has been broken and should never be used.',
                    'Incorrect. EAP is an authentication framework.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['WEP', 'Wireless Security', 'Deprecated Protocols'],
                    'tags' => ['wep', 'wireless-security'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Bluetooth Security - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the security process of establishing trust between Bluetooth devices called?',
                'options' => [
                    'Authentication',
                    'Pairing',
                    'Encryption',
                    'Hashing',
                ],
                'correct_options' => ['Pairing'],
                'justifications' => [
                    'Incorrect. Authentication happens after pairing.',
                    'Correct! Pairing establishes initial trust and exchanges security keys.',
                    'Incorrect. Encryption protects data after pairing.',
                    'Incorrect. Hashing is not the process name.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Bluetooth', 'Pairing', 'Device Trust'],
                    'tags' => ['bluetooth', 'pairing'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Wi-Fi Security - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security improvement does WPA3 provide over WPA2?',
                'options' => [
                    'Faster speeds',
                    'Forward secrecy and protection against offline attacks',
                    'Smaller key sizes',
                    'No passwords needed',
                ],
                'correct_options' => ['Forward secrecy and protection against offline attacks'],
                'justifications' => [
                    'Incorrect. Speed is not the improvement.',
                    'Correct! WPA3 adds SAE (Simultaneous Authentication of Equals) preventing offline dictionary attacks.',
                    'Incorrect. WPA3 uses larger keys.',
                    'Incorrect. Passwords still required.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['WPA3', 'SAE', 'Forward Secrecy'],
                    'tags' => ['wpa3', 'wifi-security'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zigbee Security - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is a primary security concern with Zigbee networks?',
                'options' => [
                    'High power consumption',
                    'Limited range preventing eavesdropping',
                    'Weak encryption in older versions',
                    'Too much bandwidth usage',
                ],
                'correct_options' => ['Weak encryption in older versions'],
                'justifications' => [
                    'Incorrect. Zigbee is low power.',
                    'Incorrect. Limited range doesn\'t prevent attacks.',
                    'Correct! Older Zigbee versions used weak encryption and had key management issues.',
                    'Incorrect. Zigbee is low bandwidth.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Zigbee', 'IoT Security', 'Encryption Weaknesses'],
                    'tags' => ['zigbee', 'iot-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Satellite Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What unique security challenge do satellite communications face?',
                'options' => [
                    'Too fast transmission',
                    'Signal interception over wide geographic area',
                    'Underground interference',
                    'Limited frequency options',
                ],
                'correct_options' => ['Signal interception over wide geographic area'],
                'justifications' => [
                    'Incorrect. Speed is not the security issue.',
                    'Correct! Satellite signals cover large areas, making interception easier than terrestrial links.',
                    'Incorrect. Satellites are in space.',
                    'Incorrect. Frequency limitation is regulatory, not security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Satellite Communications', 'Signal Interception', 'Coverage Area'],
                    'tags' => ['satellite', 'interception'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // 5G Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What new security feature does 5G introduce compared to 4G?',
                'options' => [
                    'Slower speeds for security',
                    'Network slicing with isolated virtual networks',
                    'Removal of encryption',
                    'Single authentication method',
                ],
                'correct_options' => ['Network slicing with isolated virtual networks'],
                'justifications' => [
                    'Incorrect. 5G is faster.',
                    'Correct! 5G network slicing creates isolated virtual networks for different use cases with separate security.',
                    'Incorrect. 5G enhances encryption.',
                    'Incorrect. 5G supports multiple authentication methods.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Cellular Mobile Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['5G Security', 'Network Slicing', 'Virtual Networks'],
                    'tags' => ['5g', 'network-slicing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IMSI Catcher - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do IMSI catchers compromise mobile network security?',
                'options' => [
                    'Physical device theft',
                    'Impersonating legitimate cell towers',
                    'Jamming signals',
                    'Overheating phones',
                ],
                'correct_options' => ['Impersonating legitimate cell towers'],
                'justifications' => [
                    'Incorrect. IMSI catchers are network attacks.',
                    'Correct! IMSI catchers act as fake base stations to intercept mobile communications and track devices.',
                    'Incorrect. That\'s denial of service.',
                    'Incorrect. Not related to IMSI catching.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Cellular Mobile Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['IMSI Catcher', 'Stingray', 'Mobile Security'],
                    'tags' => ['imsi-catcher', 'mobile-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100...
            // Wireless Authentication - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does WPA2-Enterprise use for authentication?',
                'options' => [
                    'Pre-shared keys only',
                    '802.1X with RADIUS',
                    'MAC address filtering',
                    'WEP keys',
                ],
                'correct_options' => ['802.1X with RADIUS'],
                'justifications' => [
                    'Incorrect. That\'s WPA2-Personal.',
                    'Correct! WPA2-Enterprise uses 802.1X authentication with RADIUS servers for individual user credentials.',
                    'Incorrect. MAC filtering is weak control.',
                    'Incorrect. WEP is deprecated.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['WPA2-Enterprise', '802.1X', 'RADIUS'],
                    'tags' => ['wpa2-enterprise', '802.1x'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Bluetooth Vulnerabilities - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What attack exploits Bluetooth device discovery?',
                'options' => [
                    'SQL injection',
                    'Bluejacking',
                    'DNS poisoning',
                    'ARP spoofing',
                ],
                'correct_options' => ['Bluejacking'],
                'justifications' => [
                    'Incorrect. Database attack.',
                    'Correct! Bluejacking sends unsolicited messages to discoverable Bluetooth devices.',
                    'Incorrect. DNS attack.',
                    'Incorrect. Layer 2 network attack.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Bluejacking', 'Bluetooth Attacks', 'Device Discovery'],
                    'tags' => ['bluejacking', 'bluetooth-attacks'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Wi-Fi Protected Setup - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is WPS (Wi-Fi Protected Setup) considered insecure?',
                'options' => [
                    'Uses strong encryption',
                    'PIN can be brute-forced offline',
                    'Requires physical access',
                    'Too complex to use',
                ],
                'correct_options' => ['PIN can be brute-forced offline'],
                'justifications' => [
                    'Incorrect. Encryption isn\'t the issue.',
                    'Correct! WPS PIN has design flaw allowing offline brute force attacks in hours.',
                    'Incorrect. Can be attacked remotely.',
                    'Incorrect. WPS is designed for simplicity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['WPS', 'Brute Force', 'Design Flaws'],
                    'tags' => ['wps', 'vulnerabilities'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Satellite Jamming - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What makes satellite communications vulnerable to jamming?',
                'options' => [
                    'Strong signals',
                    'Weak signal strength at Earth\'s surface',
                    'Digital encoding',
                    'High frequency',
                ],
                'correct_options' => ['Weak signal strength at Earth\'s surface'],
                'justifications' => [
                    'Incorrect. Signals are weak at ground level.',
                    'Correct! Satellite signals travel far and arrive weak, making them easy to overpower with jamming.',
                    'Incorrect. Encoding doesn\'t affect jamming.',
                    'Incorrect. Frequency isn\'t the vulnerability.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Satellite Jamming', 'Signal Strength', 'RF Attacks'],
                    'tags' => ['satellite', 'jamming'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // 4G LTE Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What authentication improvement did 4G LTE introduce?',
                'options' => [
                    'No authentication',
                    'Mutual authentication between device and network',
                    'Password only',
                    'MAC address filtering',
                ],
                'correct_options' => ['Mutual authentication between device and network'],
                'justifications' => [
                    'Incorrect. 4G requires authentication.',
                    'Correct! 4G LTE implements AKA (Authentication and Key Agreement) for mutual authentication.',
                    'Incorrect. Uses SIM-based authentication.',
                    'Incorrect. Not used in cellular networks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Cellular Mobile Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['4G LTE', 'AKA', 'Mutual Authentication'],
                    'tags' => ['4g-lte', 'authentication'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // 5G Privacy - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does 5G address the IMSI privacy issue from earlier generations?',
                'options' => [
                    'Removes IMSI',
                    'Encrypts IMSI during initial connection',
                    'Uses MAC addresses instead',
                    'Broadcasts IMSI openly',
                ],
                'correct_options' => ['Encrypts IMSI during initial connection'],
                'justifications' => [
                    'Incorrect. IMSI still needed for identification.',
                    'Correct! 5G uses SUPI/SUCI where subscriber identity is encrypted even during initial attach.',
                    'Incorrect. MAC addresses not used for cellular identity.',
                    'Incorrect. That would worsen privacy.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Cellular Mobile Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['5G Privacy', 'SUPI/SUCI', 'IMSI Encryption'],
                    'tags' => ['5g-privacy', 'imsi-protection'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Evil Twin Attack - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What type of attack involves creating a fake Wi-Fi access point with a legitimate name?',
                'options' => [
                    'DOS attack',
                    'Evil twin',
                    'Packet injection',
                    'War driving',
                ],
                'correct_options' => ['Evil twin'],
                'justifications' => [
                    'Incorrect. DoS disrupts service.',
                    'Correct! Evil twin attacks create fake APs mimicking legitimate ones to steal credentials.',
                    'Incorrect. Different attack type.',
                    'Incorrect. War driving is reconnaissance.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Evil Twin', 'Rogue AP', 'Wi-Fi Attacks'],
                    'tags' => ['evil-twin', 'rogue-ap'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // KRACK Attack - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What vulnerability does the KRACK attack exploit?',
                'options' => [
                    'Weak passwords',
                    'WPA2 4-way handshake',
                    'DHCP protocol',
                    'DNS resolution',
                ],
                'correct_options' => ['WPA2 4-way handshake'],
                'justifications' => [
                    'Incorrect. KRACK works regardless of password strength.',
                    'Correct! KRACK exploits key reinstallation in WPA2\'s 4-way handshake process.',
                    'Incorrect. Not related to DHCP.',
                    'Incorrect. Not DNS-related.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['KRACK', 'WPA2 Vulnerabilities', 'Key Reinstallation'],
                    'tags' => ['krack', 'wpa2-vulnerabilities'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Bluetooth Range - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the typical range of Class 2 Bluetooth devices?',
                'options' => [
                    '1 meter',
                    '10 meters',
                    '100 meters',
                    '1000 meters',
                ],
                'correct_options' => ['10 meters'],
                'justifications' => [
                    'Incorrect. Too short for Class 2.',
                    'Correct! Class 2 Bluetooth devices have approximately 10-meter range.',
                    'Incorrect. That\'s Class 1 range.',
                    'Incorrect. Beyond Bluetooth capabilities.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Bluetooth Classes', 'Range', 'Class 2'],
                    'tags' => ['bluetooth', 'range'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zigbee Mesh - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does Zigbee\'s mesh topology affect security?',
                'options' => [
                    'Decreases attack surface',
                    'Multiple paths complicate key management',
                    'Prevents all attacks',
                    'Requires no security',
                ],
                'correct_options' => ['Multiple paths complicate key management'],
                'justifications' => [
                    'Incorrect. More nodes increase attack surface.',
                    'Correct! Mesh topology with multiple paths makes secure key distribution and management complex.',
                    'Incorrect. No topology prevents all attacks.',
                    'Incorrect. Security still required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Zigbee Mesh', 'Key Management', 'Topology Security'],
                    'tags' => ['zigbee', 'mesh-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Satellite Encryption - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is end-to-end encryption critical for satellite communications?',
                'options' => [
                    'Satellites are slow',
                    'Wide beam coverage allows easy interception',
                    'Encryption is not needed',
                    'Ground stations are secure',
                ],
                'correct_options' => ['Wide beam coverage allows easy interception'],
                'justifications' => [
                    'Incorrect. Speed not related to encryption need.',
                    'Correct! Satellite beams cover large areas, making signals accessible to anyone with receiving equipment.',
                    'Incorrect. Encryption is essential.',
                    'Incorrect. Signals vulnerable in transit.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Satellite Encryption', 'Beam Coverage', 'Signal Interception'],
                    'tags' => ['satellite', 'encryption'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Femtocell Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security risk do femtocells introduce to mobile networks?',
                'options' => [
                    'Stronger signals',
                    'Untrusted backhaul through user internet',
                    'Better encryption',
                    'Reduced coverage',
                ],
                'correct_options' => ['Untrusted backhaul through user internet'],
                'justifications' => [
                    'Incorrect. Signal strength not a risk.',
                    'Correct! Femtocells connect to carrier networks through user\'s internet, creating trust boundary issues.',
                    'Incorrect. Same encryption as macro cells.',
                    'Incorrect. Coverage not a security risk.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Cellular Mobile Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Femtocell', 'Backhaul Security', 'Trust Boundaries'],
                    'tags' => ['femtocell', 'mobile-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // WPA3 SAE - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does WPA3\'s SAE prevent offline dictionary attacks?',
                'options' => [
                    'Uses longer passwords',
                    'Implements forward secrecy in handshake',
                    'Blocks all connections',
                    'Requires certificates',
                ],
                'correct_options' => ['Implements forward secrecy in handshake'],
                'justifications' => [
                    'Incorrect. Password length independent of SAE.',
                    'Correct! SAE creates unique session keys that can\'t be derived from captured handshakes.',
                    'Incorrect. Connections still allowed.',
                    'Incorrect. WPA3-Personal doesn\'t require certificates.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['WPA3 SAE', 'Forward Secrecy', 'Dictionary Attack Prevention'],
                    'tags' => ['wpa3-sae', 'forward-secrecy'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // NFC Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What limits NFC eavesdropping attacks?',
                'options' => [
                    'Strong encryption only',
                    'Very short range (few centimeters)',
                    'High frequency',
                    'Slow speed',
                ],
                'correct_options' => ['Very short range (few centimeters)'],
                'justifications' => [
                    'Incorrect. Range is primary limitation.',
                    'Correct! NFC\'s centimeter-range makes eavesdropping require very close proximity.',
                    'Incorrect. Frequency doesn\'t prevent eavesdropping.',
                    'Incorrect. Speed not related to eavesdropping.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['NFC Security', 'Range Limitations', 'Eavesdropping'],
                    'tags' => ['nfc', 'range-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // LoRaWAN Security - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security feature does LoRaWAN use for IoT devices?',
                'options' => [
                    'No security',
                    'Dual-key system for network and application',
                    'WEP encryption',
                    'Physical locks',
                ],
                'correct_options' => ['Dual-key system for network and application'],
                'justifications' => [
                    'Incorrect. LoRaWAN includes security.',
                    'Correct! LoRaWAN uses separate network and application session keys for layered security.',
                    'Incorrect. WEP not used in LoRaWAN.',
                    'Incorrect. Software security measure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['LoRaWAN', 'Dual-Key', 'IoT Security'],
                    'tags' => ['lorawan', 'iot-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // 5G Edge Computing - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does 5G edge computing affect security architecture?',
                'options' => [
                    'Centralizes all security',
                    'Distributes security functions closer to users',
                    'Eliminates security needs',
                    'Uses only physical security',
                ],
                'correct_options' => ['Distributes security functions closer to users'],
                'justifications' => [
                    'Incorrect. Edge computing decentralizes.',
                    'Correct! 5G MEC (Multi-access Edge Computing) pushes security functions to network edge for lower latency.',
                    'Incorrect. Security still essential.',
                    'Incorrect. Requires comprehensive security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Cellular Mobile Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['5G Edge Computing', 'MEC', 'Distributed Security'],
                    'tags' => ['5g-edge', 'mec-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Wireless IDS - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What can a Wireless IDS detect that a wired IDS cannot?',
                'options' => [
                    'SQL injection',
                    'Rogue access points',
                    'Port scans',
                    'Malware',
                ],
                'correct_options' => ['Rogue access points'],
                'justifications' => [
                    'Incorrect. Both can detect application attacks.',
                    'Correct! WIDS monitors RF spectrum to detect unauthorized wireless devices.',
                    'Incorrect. Both detect port scans.',
                    'Incorrect. Both can detect malware.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['WIDS', 'Rogue AP Detection', 'RF Monitoring'],
                    'tags' => ['wids', 'rogue-detection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Bluetooth LE Privacy - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does Bluetooth LE address device tracking concerns?',
                'options' => [
                    'Uses static addresses',
                    'Implements MAC address randomization',
                    'Broadcasts device name',
                    'Requires registration',
                ],
                'correct_options' => ['Implements MAC address randomization'],
                'justifications' => [
                    'Incorrect. Static addresses enable tracking.',
                    'Correct! BLE uses random, changing MAC addresses to prevent device tracking.',
                    'Incorrect. Name broadcast is optional.',
                    'Incorrect. No registration required.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Bluetooth LE', 'Privacy', 'MAC Randomization'],
                    'tags' => ['ble-privacy', 'mac-randomization'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Satellite Latency - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why do geostationary satellites have high latency?',
                'options' => [
                    'Slow processors',
                    'Distance of 36,000 km from Earth',
                    'Bad weather',
                    'Old technology',
                ],
                'correct_options' => ['Distance of 36,000 km from Earth'],
                'justifications' => [
                    'Incorrect. Processing speed not the issue.',
                    'Correct! Signal must travel 36,000 km up and back, causing ~250ms delay.',
                    'Incorrect. Weather affects signal quality, not latency.',
                    'Incorrect. Physics, not technology age.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Satellite Communications', 'Latency', 'Geostationary Orbit'],
                    'tags' => ['satellite', 'latency'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SIM Swapping - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What type of attack does SIM swapping enable?',
                'options' => [
                    'Network jamming',
                    'Account takeover through SMS 2FA bypass',
                    'Tower impersonation',
                    'Frequency hopping',
                ],
                'correct_options' => ['Account takeover through SMS 2FA bypass'],
                'justifications' => [
                    'Incorrect. Not a jamming attack.',
                    'Correct! SIM swapping transfers victim\'s number to attacker, intercepting SMS-based 2FA codes.',
                    'Incorrect. Not tower-related.',
                    'Incorrect. Not frequency-related.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Cellular Mobile Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['SIM Swapping', '2FA Bypass', 'Account Takeover'],
                    'tags' => ['sim-swapping', '2fa-bypass'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Wi-Fi 6 Security - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security enhancement does Wi-Fi 6 (802.11ax) require?',
                'options' => [
                    'WEP support',
                    'WPA3 as mandatory',
                    'Open networks only',
                    'Reduced encryption',
                ],
                'correct_options' => ['WPA3 as mandatory'],
                'justifications' => [
                    'Incorrect. WEP is obsolete.',
                    'Correct! Wi-Fi 6 certification requires WPA3 support, improving baseline security.',
                    'Incorrect. Supports all security modes.',
                    'Incorrect. Enhances encryption.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Wi-Fi 6', '802.11ax', 'WPA3 Requirement'],
                    'tags' => ['wifi6', 'wpa3-mandatory'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Baseband Attacks - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a defense strategy against baseband processor attacks on mobile devices. Which approach is **MOST** comprehensive?',
                'options' => [
                    'Antivirus software only',
                    'Baseband isolation with IOMMU, firmware signing, and runtime monitoring',
                    'Disable cellular connectivity',
                    'Use Wi-Fi only',
                ],
                'correct_options' => ['Baseband isolation with IOMMU, firmware signing, and runtime monitoring'],
                'justifications' => [
                    'Incorrect. AV can\'t protect baseband.',
                    'Correct! Combines hardware isolation, authenticated firmware, and behavioral monitoring for defense-in-depth.',
                    'Incorrect. Impractical for mobile devices.',
                    'Incorrect. Doesn\'t address the vulnerability.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Cellular Mobile Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['Baseband Security', 'IOMMU', 'Firmware Protection'],
                    'tags' => ['baseband', 'defense-strategy'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions for variety...
            // WPA2 TKIP vs AES - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which encryption should be used with WPA2 for maximum security?',
                'options' => [
                    'TKIP',
                    'AES-CCMP',
                    'WEP',
                    'RC4',
                ],
                'correct_options' => ['AES-CCMP'],
                'justifications' => [
                    'Incorrect. TKIP is legacy and weaker.',
                    'Correct! AES-CCMP is the strongest encryption option for WPA2.',
                    'Incorrect. WEP is broken.',
                    'Incorrect. RC4 has vulnerabilities.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['WPA2', 'AES-CCMP', 'Encryption Selection'],
                    'tags' => ['wpa2', 'aes-ccmp'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // LEO Satellite Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What advantage do LEO satellite constellations provide for security?',
                'options' => [
                    'Higher altitude',
                    'Path diversity and redundancy',
                    'Slower speeds',
                    'Single point of control',
                ],
                'correct_options' => ['Path diversity and redundancy'],
                'justifications' => [
                    'Incorrect. LEO is lower altitude.',
                    'Correct! Multiple satellites provide alternate paths if one is compromised or jammed.',
                    'Incorrect. LEO has lower latency.',
                    'Incorrect. Distributed control.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Wireless Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['LEO Satellites', 'Path Diversity', 'Constellation Security'],
                    'tags' => ['leo-satellite', 'redundancy'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // 5G Network Slicing Security - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Evaluate 5G network slicing security. What is the **MOST** critical consideration?',
                'options' => [
                    'Slice naming conventions',
                    'Inter-slice isolation and resource guarantees',
                    'Slice colors',
                    'Maximum slice count',
                ],
                'correct_options' => ['Inter-slice isolation and resource guarantees'],
                'justifications' => [
                    'Incorrect. Names don\'t affect security.',
                    'Correct! Ensuring slices are truly isolated prevents cross-slice attacks and ensures QoS.',
                    'Incorrect. Cosmetic feature.',
                    'Incorrect. Count less important than isolation.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Cellular Mobile Networks',
                'metadata' => json_encode([
                    'domain' => 'Communication and Network Security',
                    'lesson' => 'Network Technologies',
                    'references' => ['5G Network Slicing', 'Slice Isolation', 'Security Architecture'],
                    'tags' => ['5g-slicing', 'isolation'],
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

        $this->command->info('✓ D4L3 Network Technologies Questions seeded successfully!');
    }
}
