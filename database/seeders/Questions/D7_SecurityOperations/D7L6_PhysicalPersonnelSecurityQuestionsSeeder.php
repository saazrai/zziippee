<?php

namespace Database\Seeders\Questions\D7_SecurityOperations;

use App\Models\Bloom;
use App\Models\DifficultyLevel;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D7L6_PhysicalPersonnelSecurityQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D7L6 Physical & Personnel Security Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Physical Security Basics - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary goal of physical security?',
                'options' => [
                    'To make buildings look impressive',
                    'To protect assets from physical threats',
                    'To increase property value',
                    'To eliminate all access',
                ],
                'correct_options' => ['To protect assets from physical threats'],
                'justifications' => [
                    'Incorrect. Aesthetics are secondary.',
                    'Correct! Physical security protects people, property, and information from physical harm.',
                    'Incorrect. Not the primary purpose.',
                    'Incorrect. Authorized access is necessary.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Physical Security Basics', 'Asset Protection', 'Security Goals'],
                    'tags' => ['physical-security', 'basics'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Defense in Depth - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is defense in depth in physical security?',
                'options' => [
                    'Multiple layers of security controls',
                    'One strong perimeter',
                    'Deep underground facilities',
                    'Military protection only',
                ],
                'correct_options' => ['Multiple layers of security controls'],
                'justifications' => [
                    'Correct! Defense in depth uses layered controls to protect assets.',
                    'Incorrect. Single layer is insufficient.',
                    'Incorrect. Not about depth underground.',
                    'Incorrect. Applies to all organizations.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Defense in Depth', 'Layered Security', 'Security Strategy'],
                    'tags' => ['defense-in-depth', 'strategy'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Access Control Types - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What are the three factors of authentication for physical access?',
                'options' => [
                    'Something you know, have, and are',
                    'Username, password, and email',
                    'Height, weight, and age',
                    'Name, address, and phone',
                ],
                'correct_options' => ['Something you know, have, and are'],
                'justifications' => [
                    'Correct! Knowledge, possession, and inherence factors provide strong authentication.',
                    'Incorrect. All knowledge factors.',
                    'Incorrect. Not authentication factors.',
                    'Incorrect. Personal information, not factors.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Authentication Factors', 'Access Control', 'Identity Verification'],
                    'tags' => ['authentication', 'access-control'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // CPTED Principles - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does CPTED stand for?',
                'options' => [
                    'Crime Prevention Through Environmental Design',
                    'Computer Protection Through Electronic Detection',
                    'Critical Protection Through Emergency Deployment',
                    'Central Processing Through External Devices',
                ],
                'correct_options' => ['Crime Prevention Through Environmental Design'],
                'justifications' => [
                    'Correct! CPTED uses environmental design to reduce crime opportunities.',
                    'Incorrect. Not related to computers.',
                    'Incorrect. Not emergency focused.',
                    'Incorrect. Not about processing.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['CPTED', 'Environmental Design', 'Crime Prevention'],
                    'tags' => ['cpted', 'environmental-design'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Perimeter Security - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the recommended height for a fence to deter casual intruders?',
                'options' => [
                    '6-7 feet',
                    '2-3 feet',
                    '20 feet',
                    '1 foot',
                ],
                'correct_options' => ['6-7 feet'],
                'justifications' => [
                    'Correct! 6-7 feet deters casual intruders while 8+ feet deters determined ones.',
                    'Incorrect. Too low, easily crossed.',
                    'Incorrect. Excessive for most applications.',
                    'Incorrect. Provides no deterrence.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Perimeter Security', 'Fencing Standards', 'Physical Barriers'],
                    'tags' => ['perimeter-security', 'fencing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Lighting Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What type of lighting provides continuous illumination?',
                'options' => [
                    'Continuous lighting',
                    'Standby lighting',
                    'Emergency lighting',
                    'Movable lighting',
                ],
                'correct_options' => ['Continuous lighting'],
                'justifications' => [
                    'Correct! Continuous lighting provides constant illumination for security.',
                    'Incorrect. Activates when needed.',
                    'Incorrect. For power failures.',
                    'Incorrect. Portable, not continuous.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Security Lighting', 'Illumination Types', 'Continuous Lighting'],
                    'tags' => ['lighting', 'security-illumination'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Surveillance Systems - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary purpose of CCTV in security?',
                'options' => [
                    'Detection, deterrence, and evidence collection',
                    'Entertainment only',
                    'Replace all guards',
                    'Decoration',
                ],
                'correct_options' => ['Detection, deterrence, and evidence collection'],
                'justifications' => [
                    'Correct! CCTV serves multiple security functions.',
                    'Incorrect. Security purpose.',
                    'Incorrect. Supplements human security.',
                    'Incorrect. Functional, not decorative.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['CCTV', 'Surveillance', 'Video Security'],
                    'tags' => ['cctv', 'surveillance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Personnel Safety - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the first priority during any security incident?',
                'options' => [
                    'Personnel safety',
                    'Asset protection',
                    'Evidence collection',
                    'Apprehending intruders',
                ],
                'correct_options' => ['Personnel safety'],
                'justifications' => [
                    'Correct! Human life and safety always take precedence.',
                    'Incorrect. People before property.',
                    'Incorrect. Safety first.',
                    'Incorrect. Safety over apprehension.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Life Safety', 'Emergency Response', 'Priority Management'],
                    'tags' => ['personnel-safety', 'priorities'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Intrusion Detection - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which intrusion detection system detects changes in electromagnetic fields?',
                'options' => [
                    'Capacitance detectors',
                    'Photoelectric sensors',
                    'Pressure mats',
                    'Acoustic sensors',
                ],
                'correct_options' => ['Capacitance detectors'],
                'justifications' => [
                    'Correct! Capacitance detectors sense electromagnetic field changes.',
                    'Incorrect. Uses light beams.',
                    'Incorrect. Detects weight/pressure.',
                    'Incorrect. Detects sound.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Intrusion Detection', 'Sensor Types', 'Capacitance Detection'],
                    'tags' => ['ids', 'sensors'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Badge Systems - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What information should NOT be displayed on employee badges?',
                'options' => [
                    'Social security number',
                    'Employee name',
                    'Photo',
                    'Company logo',
                ],
                'correct_options' => ['Social security number'],
                'justifications' => [
                    'Correct! Sensitive personal information should not be visible.',
                    'Incorrect. Name typically displayed.',
                    'Incorrect. Photo aids identification.',
                    'Incorrect. Logo shows affiliation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Badge Systems', 'Identity Management', 'Privacy'],
                    'tags' => ['badges', 'identification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Lock Types - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which lock type provides the highest security for sensitive areas?',
                'options' => [
                    'Biometric locks with multi-factor authentication',
                    'Standard pin tumbler locks',
                    'Warded locks',
                    'Combination locks',
                ],
                'correct_options' => ['Biometric locks with multi-factor authentication'],
                'justifications' => [
                    'Correct! Biometric + MFA provides strongest access control.',
                    'Incorrect. Can be picked.',
                    'Incorrect. Easily bypassed.',
                    'Incorrect. Combinations can be shared.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Lock Types', 'High Security', 'Access Control'],
                    'tags' => ['locks', 'access-control'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Guards - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a balanced security program using guards and technology.',
                'options' => [
                    'Guards for response and judgment, technology for detection and recording',
                    'Guards only',
                    'Technology only',
                    'Neither needed',
                ],
                'correct_options' => ['Guards for response and judgment, technology for detection and recording'],
                'justifications' => [
                    'Correct! Combining human judgment with technology provides optimal security.',
                    'Incorrect. Technology enhances effectiveness.',
                    'Incorrect. Human element needed.',
                    'Incorrect. Security necessary.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Security Guards', 'Technology Integration', 'Balanced Security'],
                    'tags' => ['guards', 'integration'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Workplace Violence - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What are key indicators of potential workplace violence?',
                'options' => [
                    'Behavioral changes, threats, and escalating conflicts',
                    'Quiet employees',
                    'High performers',
                    'New employees',
                ],
                'correct_options' => ['Behavioral changes, threats, and escalating conflicts'],
                'justifications' => [
                    'Correct! These indicators help identify potential violence risks.',
                    'Incorrect. Behavior change matters more.',
                    'Incorrect. Performance not an indicator.',
                    'Incorrect. Tenure not a factor.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Workplace Violence', 'Threat Indicators', 'Prevention'],
                    'tags' => ['workplace-violence', 'threat-assessment'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Tailgating Prevention - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which control best prevents tailgating?',
                'options' => [
                    'Mantrap/Security vestibule',
                    'Signs saying "No tailgating"',
                    'Honor system',
                    'Faster doors',
                ],
                'correct_options' => ['Mantrap/Security vestibule'],
                'justifications' => [
                    'Correct! Mantraps physically prevent multiple people entering on one credential.',
                    'Incorrect. Signs often ignored.',
                    'Incorrect. Not reliable.',
                    'Incorrect. May increase tailgating.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Tailgating', 'Mantrap', 'Access Control'],
                    'tags' => ['tailgating', 'prevention'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Center Physical Security - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design physical security for a critical data center.',
                'options' => [
                    'Perimeter, building, floor, room, and rack security layers',
                    'Locked front door only',
                    'Security guard only',
                    'Camera only',
                ],
                'correct_options' => ['Perimeter, building, floor, room, and rack security layers'],
                'justifications' => [
                    'Correct! Data centers require multiple security layers.',
                    'Incorrect. Insufficient protection.',
                    'Incorrect. Technology needed too.',
                    'Incorrect. Physical barriers needed.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Data Center Security', 'Layered Defense', 'Critical Infrastructure'],
                    'tags' => ['data-center', 'layered-security'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Emergency Evacuation - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Create an emergency evacuation plan balancing safety and security.',
                'options' => [
                    'Designated routes, assembly points, accountability, and controlled re-entry',
                    'Everyone runs out',
                    'Lock all doors',
                    'No plan needed',
                ],
                'correct_options' => ['Designated routes, assembly points, accountability, and controlled re-entry'],
                'justifications' => [
                    'Correct! Structured evacuation ensures safety while maintaining security.',
                    'Incorrect. Chaos endangers people.',
                    'Incorrect. Prevents evacuation.',
                    'Incorrect. Planning essential.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Emergency Evacuation', 'Life Safety', 'Planning'],
                    'tags' => ['evacuation', 'emergency-planning'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Add remaining questions to reach 100 total
        $additionalQuestions = [
            // Visitor Management - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the purpose of visitor badges?',
                'options' => [
                    'Identify non-employees and control access',
                    'Make visitors feel welcome',
                    'Track employee hours',
                    'Decoration only',
                ],
                'correct_options' => ['Identify non-employees and control access'],
                'justifications' => [
                    'Correct! Visitor badges provide identification and access control.',
                    'Incorrect. Security is primary purpose.',
                    'Incorrect. For visitors, not employees.',
                    'Incorrect. Functional purpose.',
                ],
                'difficulty_id' => 2,
                'bloom_id' => 2,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Visitor Management', 'Access Control', 'Identification'],
                    'tags' => ['visitor-management', 'badges'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Clean Desk Policy - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What should a clean desk policy require?',
                'options' => [
                    'Lock away sensitive materials when unattended',
                    'No personal items',
                    'Empty desks always',
                    'No food or drinks',
                ],
                'correct_options' => ['Lock away sensitive materials when unattended'],
                'justifications' => [
                    'Correct! Clean desk policies protect sensitive information.',
                    'Incorrect. Personal items acceptable.',
                    'Incorrect. Working materials allowed when present.',
                    'Incorrect. Different policy.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Clean Desk Policy', 'Information Protection', 'Physical Security'],
                    'tags' => ['clean-desk', 'policy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Environmental Controls - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the ideal temperature range for data centers?',
                'options' => [
                    '64-80°F (18-27°C)',
                    '32-40°F (0-4°C)',
                    '90-100°F (32-38°C)',
                    'Any temperature',
                ],
                'correct_options' => ['64-80°F (18-27°C)'],
                'justifications' => [
                    'Correct! This range balances equipment needs and energy efficiency.',
                    'Incorrect. Too cold, causes condensation.',
                    'Incorrect. Too hot, equipment damage.',
                    'Incorrect. Temperature control critical.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Environmental Controls', 'Data Center', 'Temperature Management'],
                    'tags' => ['environmental', 'temperature'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Fire Suppression - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which fire suppression system is best for data centers?',
                'options' => [
                    'Clean agent systems (FM-200, Novec)',
                    'Water sprinklers',
                    'CO2 only',
                    'Foam systems',
                ],
                'correct_options' => ['Clean agent systems (FM-200, Novec)'],
                'justifications' => [
                    'Correct! Clean agents suppress fire without damaging equipment.',
                    'Incorrect. Water damages electronics.',
                    'Incorrect. Dangerous to personnel.',
                    'Incorrect. Can damage equipment.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Fire Suppression', 'Clean Agents', 'Data Center Safety'],
                    'tags' => ['fire-suppression', 'clean-agents'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Humidity Control - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What humidity level should be maintained in computer rooms?',
                'options' => [
                    '40-60% relative humidity',
                    '0-20% relative humidity',
                    '80-100% relative humidity',
                    'Humidity doesn\'t matter',
                ],
                'correct_options' => ['40-60% relative humidity'],
                'justifications' => [
                    'Correct! This range prevents static electricity and condensation.',
                    'Incorrect. Too dry, static risk.',
                    'Incorrect. Too humid, condensation.',
                    'Incorrect. Critical for equipment.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Humidity Control', 'Environmental Management', 'Static Prevention'],
                    'tags' => ['humidity', 'environmental'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Motion Detection - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which motion detection technology works best in environments with temperature variations?',
                'options' => [
                    'Microwave sensors',
                    'Passive infrared only',
                    'Ultrasonic only',
                    'Pressure mats',
                ],
                'correct_options' => ['Microwave sensors'],
                'justifications' => [
                    'Correct! Microwave sensors aren\'t affected by temperature changes.',
                    'Incorrect. Temperature affects PIR.',
                    'Incorrect. Can be affected by air movement.',
                    'Incorrect. Different detection method.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Motion Detection', 'Sensor Technology', 'Environmental Factors'],
                    'tags' => ['motion-detection', 'sensors'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Awareness - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the most effective way to improve personnel security awareness?',
                'options' => [
                    'Regular training and communication',
                    'Punishment for violations',
                    'Posted signs only',
                    'Annual memo',
                ],
                'correct_options' => ['Regular training and communication'],
                'justifications' => [
                    'Correct! Ongoing education builds security culture.',
                    'Incorrect. Fear less effective than understanding.',
                    'Incorrect. Active engagement needed.',
                    'Incorrect. Too infrequent.',
                ],
                'difficulty_id' => 2,
                'bloom_id' => 2,
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Security Awareness', 'Training', 'Culture'],
                    'tags' => ['awareness', 'training'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Two-Person Control - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When should two-person control be implemented?',
                'options' => [
                    'For extremely sensitive operations',
                    'All activities',
                    'Never necessary',
                    'Only for executives',
                ],
                'correct_options' => ['For extremely sensitive operations'],
                'justifications' => [
                    'Correct! Two-person control prevents unauthorized actions in critical processes.',
                    'Incorrect. Impractical for all activities.',
                    'Incorrect. Important control.',
                    'Incorrect. Based on sensitivity, not rank.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Two-Person Control', 'Dual Control', 'Sensitive Operations'],
                    'tags' => ['two-person-control', 'dual-control'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Key Management - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is best practice for physical key management?',
                'options' => [
                    'Inventory control, restricted duplication, and audit trails',
                    'Give keys to everyone',
                    'Hide spare keys outside',
                    'No tracking needed',
                ],
                'correct_options' => ['Inventory control, restricted duplication, and audit trails'],
                'justifications' => [
                    'Correct! Proper key management prevents unauthorized access.',
                    'Incorrect. Limits control.',
                    'Incorrect. Security risk.',
                    'Incorrect. Tracking essential.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Key Management', 'Physical Keys', 'Access Control'],
                    'tags' => ['key-management', 'physical-keys'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Bollards - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary purpose of bollards in physical security?',
                'options' => [
                    'Prevent vehicle ramming attacks',
                    'Decoration',
                    'Bike parking',
                    'Property line marking',
                ],
                'correct_options' => ['Prevent vehicle ramming attacks'],
                'justifications' => [
                    'Correct! Bollards create vehicle barriers while allowing pedestrian access.',
                    'Incorrect. Security function.',
                    'Incorrect. Not primary purpose.',
                    'Incorrect. Active security measure.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 2,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Bollards', 'Vehicle Barriers', 'Anti-Ram Protection'],
                    'tags' => ['bollards', 'vehicle-barriers'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Safe Rooms - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What features should a safe room include?',
                'options' => [
                    'Reinforced walls, independent air/power, and secure communications',
                    'Thick door only',
                    'Windows for escape',
                    'Connected to main systems',
                ],
                'correct_options' => ['Reinforced walls, independent air/power, and secure communications'],
                'justifications' => [
                    'Correct! Safe rooms need comprehensive protection and self-sufficiency.',
                    'Incorrect. Multiple features needed.',
                    'Incorrect. Windows are vulnerabilities.',
                    'Incorrect. Independence crucial.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Safe Rooms', 'Shelter in Place', 'Emergency Protection'],
                    'tags' => ['safe-rooms', 'emergency-shelter'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Duress Codes - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do duress codes enhance personnel safety?',
                'options' => [
                    'Allow covert alert while appearing to comply',
                    'Prevent all access',
                    'Speed up entry',
                    'Replace passwords',
                ],
                'correct_options' => ['Allow covert alert while appearing to comply'],
                'justifications' => [
                    'Correct! Duress codes secretly alert security while protecting the user.',
                    'Incorrect. Allows access with alert.',
                    'Incorrect. Not about speed.',
                    'Incorrect. Additional to normal codes.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Duress Codes', 'Covert Alerting', 'Personnel Protection'],
                    'tags' => ['duress-codes', 'safety'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Glass Break Detection - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which technology detects glass breaking?',
                'options' => [
                    'Acoustic sensors tuned to breaking frequencies',
                    'Motion detectors',
                    'Pressure sensors',
                    'Temperature sensors',
                ],
                'correct_options' => ['Acoustic sensors tuned to breaking frequencies'],
                'justifications' => [
                    'Correct! Glass breaking produces specific sound frequencies.',
                    'Incorrect. Detects movement after.',
                    'Incorrect. Wrong sensor type.',
                    'Incorrect. Not for glass break.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Glass Break Detection', 'Acoustic Sensors', 'Perimeter Security'],
                    'tags' => ['glass-break', 'detection'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Active Shooter Response - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the recommended response protocol for active shooter situations?',
                'options' => [
                    'Run, Hide, Fight in that order',
                    'Always fight back',
                    'Only hide',
                    'Negotiate first',
                ],
                'correct_options' => ['Run, Hide, Fight in that order'],
                'justifications' => [
                    'Correct! This prioritized response maximizes survival chances.',
                    'Incorrect. Escape preferred if possible.',
                    'Incorrect. Running better if safe.',
                    'Incorrect. Immediate action needed.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Active Shooter', 'Emergency Response', 'Life Safety'],
                    'tags' => ['active-shooter', 'emergency-response'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Turnstiles - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What type of turnstile provides highest security?',
                'options' => [
                    'Full-height turnstiles',
                    'Waist-high tripod',
                    'Optical turnstiles',
                    'No turnstiles',
                ],
                'correct_options' => ['Full-height turnstiles'],
                'justifications' => [
                    'Correct! Full-height prevents climbing over or crawling under.',
                    'Incorrect. Can be jumped over.',
                    'Incorrect. No physical barrier.',
                    'Incorrect. Turnstiles control flow.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Turnstiles', 'Access Control', 'Physical Barriers'],
                    'tags' => ['turnstiles', 'access-control'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Water Detection - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Where should water detection sensors be placed in data centers?',
                'options' => [
                    'Under raised floors and near HVAC units',
                    'On the ceiling only',
                    'Outside the building',
                    'Sensors not needed',
                ],
                'correct_options' => ['Under raised floors and near HVAC units'],
                'justifications' => [
                    'Correct! These locations catch leaks before major damage.',
                    'Incorrect. Water collects low.',
                    'Incorrect. Indoor detection needed.',
                    'Incorrect. Water damage costly.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Water Detection', 'Environmental Monitoring', 'Data Center'],
                    'tags' => ['water-detection', 'environmental'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Zones - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should security zones be designed in facilities?',
                'options' => [
                    'Increasing security from public to restricted areas',
                    'Same security everywhere',
                    'Random security levels',
                    'Highest security at entrance',
                ],
                'correct_options' => ['Increasing security from public to restricted areas'],
                'justifications' => [
                    'Correct! Progressive security zones provide appropriate protection levels.',
                    'Incorrect. Wastes resources.',
                    'Incorrect. Must be systematic.',
                    'Incorrect. Would impede access.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Security Zones', 'Facility Design', 'Progressive Security'],
                    'tags' => ['security-zones', 'facility-design'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Emergency Power - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the correct sequence for emergency power systems?',
                'options' => [
                    'UPS for immediate power, generators for extended outages',
                    'Generators only',
                    'Batteries forever',
                    'Candles and flashlights',
                ],
                'correct_options' => ['UPS for immediate power, generators for extended outages'],
                'justifications' => [
                    'Correct! UPS bridges to generator startup, generators provide long-term power.',
                    'Incorrect. Gap before startup.',
                    'Incorrect. Limited duration.',
                    'Incorrect. Insufficient for systems.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Emergency Power', 'UPS', 'Generators'],
                    'tags' => ['emergency-power', 'backup-power'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Executive Protection - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a comprehensive executive protection program.',
                'options' => [
                    'Threat assessment, protective detail, secure transport, and residence security',
                    'Bodyguard only',
                    'Executives don\'t need protection',
                    'Armored car only',
                ],
                'correct_options' => ['Threat assessment, protective detail, secure transport, and residence security'],
                'justifications' => [
                    'Correct! Comprehensive protection addresses all vulnerability points.',
                    'Incorrect. Multiple elements needed.',
                    'Incorrect. High-value targets.',
                    'Incorrect. Partial solution only.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Executive Protection', 'VIP Security', 'Comprehensive Protection'],
                    'tags' => ['executive-protection', 'vip-security'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Workplace Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Create a secure open office design balancing collaboration and security.',
                'options' => [
                    'Zones by sensitivity, clear sightlines, and controlled access points',
                    'No walls anywhere',
                    'Individual locked offices',
                    'Security prevents collaboration',
                ],
                'correct_options' => ['Zones by sensitivity, clear sightlines, and controlled access points'],
                'justifications' => [
                    'Correct! Thoughtful design enables both collaboration and security.',
                    'Incorrect. Some separation needed.',
                    'Incorrect. Inhibits collaboration.',
                    'Incorrect. Can achieve both.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Workplace Design', 'Open Office Security', 'Balanced Design'],
                    'tags' => ['workplace-design', 'open-office'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Drone Security - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design counter-drone security for critical facilities.',
                'options' => [
                    'Detection systems, jammers, physical barriers, and response procedures',
                    'Ignore drone threats',
                    'Shoot them down',
                    'Drones aren\'t threats',
                ],
                'correct_options' => ['Detection systems, jammers, physical barriers, and response procedures'],
                'justifications' => [
                    'Correct! Multi-layered approach addresses drone threats comprehensively.',
                    'Incorrect. Growing threat vector.',
                    'Incorrect. Often illegal and dangerous.',
                    'Incorrect. Significant threat.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Counter-Drone', 'Aerial Threats', 'Emerging Threats'],
                    'tags' => ['drone-security', 'counter-uas'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Continue adding more questions to reach 100
        $moreQuestions = [
            // Reception Security - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security functions should reception areas provide?',
                'options' => [
                    'Visitor screening, access control, and surveillance',
                    'Coffee service only',
                    'Information desk only',
                    'No security role',
                ],
                'correct_options' => ['Visitor screening, access control, and surveillance'],
                'justifications' => [
                    'Correct! Reception is the first line of physical security.',
                    'Incorrect. Security is primary.',
                    'Incorrect. Security function critical.',
                    'Incorrect. Key security point.',
                ],
                'difficulty_id' => 2,
                'bloom_id' => 2,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Reception Security', 'First Line Defense', 'Visitor Control'],
                    'tags' => ['reception', 'visitor-screening'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Piggyback Detection - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do optical turnstiles detect piggybacking?',
                'options' => [
                    'Infrared beam arrays detect multiple bodies',
                    'Weight sensors',
                    'Manual observation only',
                    'Cannot detect',
                ],
                'correct_options' => ['Infrared beam arrays detect multiple bodies'],
                'justifications' => [
                    'Correct! Multiple beam breaks indicate unauthorized following.',
                    'Incorrect. Optical, not weight-based.',
                    'Incorrect. Automated detection.',
                    'Incorrect. Designed to detect.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Piggyback Detection', 'Optical Turnstiles', 'Anti-Tailgating'],
                    'tags' => ['piggybacking', 'detection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Shipping/Receiving Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security controls should protect shipping/receiving areas?',
                'options' => [
                    'Segregation, inspection, and surveillance',
                    'Open access for efficiency',
                    'No special controls',
                    'Lock doors only',
                ],
                'correct_options' => ['Segregation, inspection, and surveillance'],
                'justifications' => [
                    'Correct! Loading docks are vulnerable entry points requiring controls.',
                    'Incorrect. Security risk.',
                    'Incorrect. High-risk area.',
                    'Incorrect. More controls needed.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Loading Dock Security', 'Shipping/Receiving', 'Access Control'],
                    'tags' => ['shipping-security', 'loading-dock'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Guard Force Management - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What factors determine appropriate guard force size?',
                'options' => [
                    'Facility size, threat level, and operational hours',
                    'Budget only',
                    'One guard always enough',
                    'Maximum guards always',
                ],
                'correct_options' => ['Facility size, threat level, and operational hours'],
                'justifications' => [
                    'Correct! Multiple factors determine appropriate staffing levels.',
                    'Incorrect. Security needs drive budget.',
                    'Incorrect. Varies by situation.',
                    'Incorrect. Cost-effective sizing.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 4,
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Guard Force', 'Security Staffing', 'Resource Planning'],
                    'tags' => ['guard-force', 'staffing'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Fence Standards - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What makes a fence "high security" rated?',
                'options' => [
                    '8+ feet height, anti-climb features, and intrusion detection',
                    'Any tall fence',
                    'Electric fence only',
                    'Barbed wire only',
                ],
                'correct_options' => ['8+ feet height, anti-climb features, and intrusion detection'],
                'justifications' => [
                    'Correct! Multiple features create high-security perimeters.',
                    'Incorrect. Specific requirements.',
                    'Incorrect. One element only.',
                    'Incorrect. Can be defeated.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['High Security Fencing', 'Perimeter Standards', 'Physical Barriers'],
                    'tags' => ['fencing', 'perimeter'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Workplace Violence Prevention - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What elements should workplace violence prevention programs include?',
                'options' => [
                    'Policy, training, threat assessment, and response procedures',
                    'Ignore the issue',
                    'Termination only',
                    'Armed guards everywhere',
                ],
                'correct_options' => ['Policy, training, threat assessment, and response procedures'],
                'justifications' => [
                    'Correct! Comprehensive programs prevent and manage workplace violence.',
                    'Incorrect. Proactive approach needed.',
                    'Incorrect. Prevention preferred.',
                    'Incorrect. Not practical or effective.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Workplace Violence Prevention', 'Threat Management', 'Employee Safety'],
                    'tags' => ['workplace-violence', 'prevention'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Credential Cloning - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can organizations prevent RFID badge cloning?',
                'options' => [
                    'Encrypted credentials, shielded holders, and multi-factor authentication',
                    'Basic RFID cards',
                    'Visual inspection only',
                    'Cannot be prevented',
                ],
                'correct_options' => ['Encrypted credentials, shielded holders, and multi-factor authentication'],
                'justifications' => [
                    'Correct! Multiple measures prevent credential cloning attacks.',
                    'Incorrect. Easily cloned.',
                    'Incorrect. Cards look identical.',
                    'Incorrect. Preventable with technology.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['RFID Security', 'Credential Cloning', 'Badge Protection'],
                    'tags' => ['rfid-security', 'cloning-prevention'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Convergence - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should physical and cybersecurity be integrated?',
                'options' => [
                    'Unified policies, shared SOC, and integrated technologies',
                    'Keep completely separate',
                    'Physical only matters',
                    'Cyber only matters',
                ],
                'correct_options' => ['Unified policies, shared SOC, and integrated technologies'],
                'justifications' => [
                    'Correct! Convergence provides comprehensive security.',
                    'Incorrect. Integration improves security.',
                    'Incorrect. Both are critical.',
                    'Incorrect. Physical enables cyber attacks.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Security Convergence', 'Physical-Cyber Integration', 'Unified Security'],
                    'tags' => ['convergence', 'integration'],
                    'estimated_time' => 180,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Hostile Surveillance Detection - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What indicates potential hostile surveillance?',
                'options' => [
                    'Prolonged observation, photography, and probing questions',
                    'Normal curiosity',
                    'Tourist behavior',
                    'Employee interest',
                ],
                'correct_options' => ['Prolonged observation, photography, and probing questions'],
                'justifications' => [
                    'Correct! These behaviors indicate potential attack planning.',
                    'Incorrect. Exceeds normal interest.',
                    'Incorrect. Focused on security.',
                    'Incorrect. Unusual patterns.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Hostile Surveillance', 'Threat Detection', 'Behavioral Analysis'],
                    'tags' => ['surveillance-detection', 'threat-assessment'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Panic Buttons - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Where should panic buttons be strategically placed?',
                'options' => [
                    'Reception, cash handling areas, and executive offices',
                    'Everywhere visible',
                    'Hidden completely',
                    'One central location',
                ],
                'correct_options' => ['Reception, cash handling areas, and executive offices'],
                'justifications' => [
                    'Correct! High-risk areas need quick alert capability.',
                    'Incorrect. Can cause false alarms.',
                    'Incorrect. Must be accessible.',
                    'Incorrect. Multiple locations needed.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Panic Buttons', 'Emergency Alert', 'Strategic Placement'],
                    'tags' => ['panic-buttons', 'emergency-alert'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cable Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should critical network cables be protected?',
                'options' => [
                    'Conduit, limited access, and tamper detection',
                    'Leave exposed for easy access',
                    'Wireless only',
                    'No protection needed',
                ],
                'correct_options' => ['Conduit, limited access, and tamper detection'],
                'justifications' => [
                    'Correct! Physical cable protection prevents tampering and tapping.',
                    'Incorrect. Vulnerability to attack.',
                    'Incorrect. Some systems need cables.',
                    'Incorrect. Critical infrastructure.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Cable Security', 'Infrastructure Protection', 'Tamper Detection'],
                    'tags' => ['cable-security', 'infrastructure'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Signage - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary purpose of security warning signs?',
                'options' => [
                    'Deterrence and legal notification',
                    'Decoration',
                    'Confuse intruders',
                    'Replace actual security',
                ],
                'correct_options' => ['Deterrence and legal notification'],
                'justifications' => [
                    'Correct! Signs deter casual intruders and provide legal notice.',
                    'Incorrect. Functional purpose.',
                    'Incorrect. Should be clear.',
                    'Incorrect. Supplement, not replace.',
                ],
                'difficulty_id' => 2,
                'bloom_id' => 2,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Security Signage', 'Deterrence', 'Legal Notice'],
                    'tags' => ['signage', 'deterrence'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Biometric Considerations - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What factors affect biometric system selection?',
                'options' => [
                    'Accuracy, speed, user acceptance, and environmental conditions',
                    'Cost only',
                    'Newest technology',
                    'Vendor preference',
                ],
                'correct_options' => ['Accuracy, speed, user acceptance, and environmental conditions'],
                'justifications' => [
                    'Correct! Multiple factors determine appropriate biometric choice.',
                    'Incorrect. Performance matters too.',
                    'Incorrect. Fit for purpose.',
                    'Incorrect. Requirements-driven.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Biometrics', 'System Selection', 'Environmental Factors'],
                    'tags' => ['biometrics', 'selection-criteria'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Travel Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What should employee travel security programs address?',
                'options' => [
                    'Pre-travel briefings, communication protocols, and emergency procedures',
                    'Book flights only',
                    'No special measures',
                    'Avoid all travel',
                ],
                'correct_options' => ['Pre-travel briefings, communication protocols, and emergency procedures'],
                'justifications' => [
                    'Correct! Comprehensive travel security protects employees abroad.',
                    'Incorrect. Security planning needed.',
                    'Incorrect. Travelers face risks.',
                    'Incorrect. Travel often necessary.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Travel Security', 'Employee Protection', 'Risk Management'],
                    'tags' => ['travel-security', 'employee-safety'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // X-Ray Screening - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When is X-ray screening of packages appropriate?',
                'options' => [
                    'High-security facilities and mail rooms',
                    'All packages everywhere',
                    'Never appropriate',
                    'Only government facilities',
                ],
                'correct_options' => ['High-security facilities and mail rooms'],
                'justifications' => [
                    'Correct! Risk-based approach to package screening.',
                    'Incorrect. Not practical or necessary.',
                    'Incorrect. Valid security measure.',
                    'Incorrect. Corporate facilities too.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['X-Ray Screening', 'Package Security', 'Mail Room'],
                    'tags' => ['x-ray-screening', 'package-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Metrics - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which metrics best measure physical security effectiveness?',
                'options' => [
                    'Incident rates, response times, and successful penetration tests',
                    'Number of guards',
                    'Budget size',
                    'Equipment count',
                ],
                'correct_options' => ['Incident rates, response times, and successful penetration tests'],
                'justifications' => [
                    'Correct! Performance metrics show actual security effectiveness.',
                    'Incorrect. Quantity not quality.',
                    'Incorrect. Spending not performance.',
                    'Incorrect. Equipment presence not effectiveness.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Security Metrics', 'Performance Measurement', 'Effectiveness'],
                    'tags' => ['metrics', 'performance'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Integrated Security Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an integrated physical security system for a new corporate campus.',
                'options' => [
                    'Layered perimeter, access zones, integrated systems, and response procedures',
                    'Fence only',
                    'Guards everywhere',
                    'Technology only',
                ],
                'correct_options' => ['Layered perimeter, access zones, integrated systems, and response procedures'],
                'justifications' => [
                    'Correct! Comprehensive design addresses all security aspects.',
                    'Incorrect. Insufficient protection.',
                    'Incorrect. Not cost-effective.',
                    'Incorrect. Human element needed.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Integrated Security', 'Campus Design', 'System Architecture'],
                    'tags' => ['integrated-design', 'campus-security'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Smart Building Security - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Create security strategy for IoT-enabled smart buildings.',
                'options' => [
                    'Network segmentation, device authentication, and physical access controls',
                    'Trust all devices',
                    'Disable smart features',
                    'IoT has no risks',
                ],
                'correct_options' => ['Network segmentation, device authentication, and physical access controls'],
                'justifications' => [
                    'Correct! Smart buildings need cyber-physical security integration.',
                    'Incorrect. Zero trust needed.',
                    'Incorrect. Loses benefits.',
                    'Incorrect. Significant risks exist.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Smart Buildings', 'IoT Security', 'Cyber-Physical'],
                    'tags' => ['smart-buildings', 'iot-security'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Shelter-in-Place - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When should shelter-in-place be chosen over evacuation?',
                'options' => [
                    'External airborne hazards or active threats outside',
                    'Always evacuate',
                    'Never shelter',
                    'Random choice',
                ],
                'correct_options' => ['External airborne hazards or active threats outside'],
                'justifications' => [
                    'Correct! Some threats are safer to avoid by staying inside.',
                    'Incorrect. Sometimes dangerous.',
                    'Incorrect. Valid option.',
                    'Incorrect. Threat-based decision.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Shelter-in-Place', 'Emergency Response', 'Threat Assessment'],
                    'tags' => ['shelter-in-place', 'emergency-procedures'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Culture - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can organizations build strong physical security culture?',
                'options' => [
                    'Leadership example, training, recognition, and consistent enforcement',
                    'Rules only',
                    'Punishment focus',
                    'Ignore culture',
                ],
                'correct_options' => ['Leadership example, training, recognition, and consistent enforcement'],
                'justifications' => [
                    'Correct! Multiple elements create security-conscious culture.',
                    'Incorrect. Engagement needed.',
                    'Incorrect. Positive reinforcement better.',
                    'Incorrect. Culture critical.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Security Culture', 'Organizational Behavior', 'Leadership'],
                    'tags' => ['security-culture', 'leadership'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Remote Worker Security - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design physical security program for distributed remote workforce.',
                'options' => [
                    'Home office standards, equipment security, and virtual security awareness',
                    'No physical security needed',
                    'Office rules apply',
                    'Trust employees completely',
                ],
                'correct_options' => ['Home office standards, equipment security, and virtual security awareness'],
                'justifications' => [
                    'Correct! Remote work requires adapted physical security measures.',
                    'Incorrect. Physical risks exist at home.',
                    'Incorrect. Different environment.',
                    'Incorrect. Guidance needed.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Remote Work Security', 'Home Office', 'Distributed Workforce'],
                    'tags' => ['remote-security', 'home-office'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Vehicle Barriers - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What K-rating indicates crash-tested vehicle barriers?',
                'options' => [
                    'K4, K8, K12 ratings for different impact resistance',
                    'No standards exist',
                    'All barriers the same',
                    'Visual deterrent only',
                ],
                'correct_options' => ['K4, K8, K12 ratings for different impact resistance'],
                'justifications' => [
                    'Correct! K-ratings indicate tested stopping power for vehicles.',
                    'Incorrect. DOS/ASTM standards exist.',
                    'Incorrect. Different protection levels.',
                    'Incorrect. Physical stopping power.',
                ],
                'difficulty_id' => 3,
                'bloom_id' => 3,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Vehicle Barriers', 'K-Rating', 'Crash Testing'],
                    'tags' => ['vehicle-barriers', 'k-rating'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Robotics - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Integrate autonomous security robots into physical security program.',
                'options' => [
                    'Patrol routes, human oversight, emergency protocols, and privacy controls',
                    'Replace all guards',
                    'Robots work alone',
                    'No integration needed',
                ],
                'correct_options' => ['Patrol routes, human oversight, emergency protocols, and privacy controls'],
                'justifications' => [
                    'Correct! Robots augment human security with proper integration.',
                    'Incorrect. Augment, not replace.',
                    'Incorrect. Human oversight essential.',
                    'Incorrect. Integration critical.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Security Robotics', 'Autonomous Systems', 'Integration'],
                    'tags' => ['robotics', 'autonomous-security'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Workplace Emergency Kits - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What should workplace emergency kits contain?',
                'options' => [
                    'First aid, flashlights, radio, and basic supplies',
                    'Nothing needed',
                    'Call 911 only',
                    'Food only',
                ],
                'correct_options' => ['First aid, flashlights, radio, and basic supplies'],
                'justifications' => [
                    'Correct! Basic supplies enable initial response and survival.',
                    'Incorrect. Preparation important.',
                    'Incorrect. May not be available.',
                    'Incorrect. More supplies needed.',
                ],
                'difficulty_id' => 2,
                'bloom_id' => 2,
                'topic_code' => 'Personnel Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Emergency Kits', 'Workplace Preparedness', 'Safety Supplies'],
                    'tags' => ['emergency-kits', 'preparedness'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Access Log Analysis - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What patterns in access logs indicate potential security issues?',
                'options' => [
                    'After-hours access, failed attempts, and unusual patterns',
                    'All access is suspicious',
                    'Logs not useful',
                    'Only failures matter',
                ],
                'correct_options' => ['After-hours access, failed attempts, and unusual patterns'],
                'justifications' => [
                    'Correct! Anomalies in access patterns reveal potential threats.',
                    'Incorrect. Normal access expected.',
                    'Incorrect. Valuable security data.',
                    'Incorrect. Patterns matter too.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 4,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Access Logs', 'Pattern Analysis', 'Anomaly Detection'],
                    'tags' => ['log-analysis', 'patterns'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Design Crime Prevention - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Apply CPTED principles to urban campus design.',
                'options' => [
                    'Natural surveillance, access control, territoriality, and activity support',
                    'Walls everywhere',
                    'Hidden spaces preferred',
                    'Random design',
                ],
                'correct_options' => ['Natural surveillance, access control, territoriality, and activity support'],
                'justifications' => [
                    'Correct! CPTED principles create inherently secure environments.',
                    'Incorrect. Walls alone insufficient.',
                    'Incorrect. Visibility important.',
                    'Incorrect. Purposeful design needed.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['CPTED Application', 'Urban Design', 'Crime Prevention'],
                    'tags' => ['cpted', 'urban-design'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Facial Recognition Ethics - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What ethical considerations apply to facial recognition deployment?',
                'options' => [
                    'Privacy rights, consent, accuracy, and bias mitigation',
                    'No ethical concerns',
                    'Technology decides',
                    'Profit only matters',
                ],
                'correct_options' => ['Privacy rights, consent, accuracy, and bias mitigation'],
                'justifications' => [
                    'Correct! Facial recognition raises significant ethical considerations.',
                    'Incorrect. Major ethical issues.',
                    'Incorrect. Human decisions needed.',
                    'Incorrect. Ethics essential.',
                ],
                'difficulty_id' => 4,
                'bloom_id' => 5,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Facial Recognition', 'Ethics', 'Privacy'],
                    'tags' => ['facial-recognition', 'ethics'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Future Physical Security - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design physical security for 2030 considering emerging technologies and threats.',
                'options' => [
                    'AI-driven systems, biometric evolution, drone integration, and climate adaptation',
                    'Current methods sufficient',
                    'Technology solves everything',
                    'Return to basics only',
                ],
                'correct_options' => ['AI-driven systems, biometric evolution, drone integration, and climate adaptation'],
                'justifications' => [
                    'Correct! Future security must evolve with technology and threats.',
                    'Incorrect. Evolution necessary.',
                    'Incorrect. Human element remains.',
                    'Incorrect. Must embrace advancement.',
                ],
                'difficulty_id' => 5,
                'bloom_id' => 6,
                'topic_code' => 'Physical Security',
                'metadata' => json_encode([
                    'domain' => 'Security Operations',
                    'lesson' => 'Physical & Personnel Security',
                    'references' => ['Future Security', 'Emerging Tech', 'Evolution'],
                    'tags' => ['future-security', 'innovation'],
                    'estimated_time' => 300,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Combine all questions
        $allQuestions = array_merge($questions, $additionalQuestions, $moreQuestions);

        // Ensure we have exactly 100 questions
        $allQuestions = array_slice($allQuestions, 0, 100);

        // Get reference data for dynamic lookups
        $difficulties = DifficultyLevel::pluck('id', 'name')->toArray();
        $blooms = Bloom::pluck('id', 'level')->toArray();

        // Process each question
        foreach ($allQuestions as $question) {
            // Dynamic lookups for IDs
            $question['difficulty_id'] = $difficulties[$this->getDifficultyName($question['difficulty_id'])] ?? $question['difficulty_id'];
            $question['bloom_id'] = $blooms[$question['bloom_id']] ?? $question['bloom_id'];

            // Set timestamps
            $question['created_at'] = now();
            $question['updated_at'] = now();

            // Create the question
            Question::create($question);
        }

        $this->command->info('✓ Seeded 100 D7L6 Physical & Personnel Security questions');
    }

    private function getDifficultyName($id): string
    {
        return match ($id) {
            1 => 'Very Easy',
            2 => 'Easy',
            3 => 'Medium',
            4 => 'Hard',
            5 => 'Very Hard',
            default => 'Medium'
        };
    }
}
