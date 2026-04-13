<?php

namespace Database\Seeders\Questions\D3_SecurityArchitectureEngineering;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D3L6_PhysicalSecurityDesignQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D3L6 Physical Security Design Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Facility Location - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'When selecting a site for a data center, which factor should be **AVOIDED**?',
                'options' => [
                    'Proximity to emergency services',
                    'Location in a flood plain',
                    'Access to multiple power grids',
                    'Distance from major highways',
                ],
                'correct_options' => ['Location in a flood plain'],
                'justifications' => [
                    'Incorrect. Emergency services proximity is beneficial.',
                    'Correct! Flood plains pose significant risk to facility availability and should be avoided.',
                    'Incorrect. Multiple power sources improve resilience.',
                    'Incorrect. Some highway distance can reduce accident risks.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Site Selection', 'Environmental Risks', 'Data Center Design'],
                    'tags' => ['site-selection', 'environmental'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Crime Prevention Through Environmental Design - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'CPTED (Crime Prevention Through Environmental Design) includes:',
                'options' => [
                    'Installing more cameras only',
                    'Natural surveillance, access control, and territorial reinforcement',
                    'Hiring more guards',
                    'Building higher walls',
                ],
                'correct_options' => ['Natural surveillance, access control, and territorial reinforcement'],
                'justifications' => [
                    'Incorrect. CPTED is more comprehensive than cameras.',
                    'Correct! CPTED uses environmental design to naturally deter crime through visibility, access control, and clear boundaries.',
                    'Incorrect. CPTED focuses on design, not personnel.',
                    'Incorrect. Walls alone don\'t embody CPTED principles.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['CPTED', 'Environmental Design', 'Natural Surveillance'],
                    'tags' => ['cpted', 'design-principles'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Natural Surveillance - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Natural surveillance in facility design is achieved through:',
                'options' => [
                    'Security cameras only',
                    'Clear sight lines and proper lighting',
                    'Motion sensors',
                    'Guard patrols',
                ],
                'correct_options' => ['Clear sight lines and proper lighting'],
                'justifications' => [
                    'Incorrect. Cameras are mechanical, not natural surveillance.',
                    'Correct! Natural surveillance uses design elements like windows, lighting, and landscaping to increase visibility.',
                    'Incorrect. Sensors are technical controls.',
                    'Incorrect. Guards are administrative controls.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Natural Surveillance', 'Visibility', 'Lighting Design'],
                    'tags' => ['natural-surveillance', 'visibility'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Standoff Distance - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Standoff distance in physical security refers to:',
                'options' => [
                    'Distance between security guards',
                    'Space between a facility and potential vehicle bombs',
                    'Camera focal length',
                    'Employee parking distance',
                ],
                'correct_options' => ['Space between a facility and potential vehicle bombs'],
                'justifications' => [
                    'Incorrect. Not about guard positioning.',
                    'Correct! Standoff distance keeps potential vehicle-borne threats far enough away to minimize blast damage.',
                    'Incorrect. This is a camera specification.',
                    'Incorrect. Parking is a separate consideration.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Standoff Distance', 'Blast Mitigation', 'Perimeter Security'],
                    'tags' => ['standoff-distance', 'blast-protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Layered Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A facility with proper defense in depth would have security controls at:',
                'options' => [
                    'The front door only',
                    'Property line, building perimeter, and internal zones',
                    'The server room only',
                    'Random locations',
                ],
                'correct_options' => ['Property line, building perimeter, and internal zones'],
                'justifications' => [
                    'Incorrect. Single point security is inadequate.',
                    'Correct! Layered physical security creates multiple barriers an intruder must defeat.',
                    'Incorrect. Protects assets but not comprehensively.',
                    'Incorrect. Security should be systematically layered.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Defense in Depth', 'Layered Security', 'Security Zones'],
                    'tags' => ['defense-in-depth', 'layers'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Natural Access Control - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Natural access control uses design elements to:',
                'options' => [
                    'Replace all security guards',
                    'Guide people to proper entrances and away from restricted areas',
                    'Eliminate the need for badges',
                    'Prevent all unauthorized access',
                ],
                'correct_options' => ['Guide people to proper entrances and away from restricted areas'],
                'justifications' => [
                    'Incorrect. Design complements but doesn\'t replace guards.',
                    'Correct! Landscaping, paths, and architectural features naturally channel movement to controlled points.',
                    'Incorrect. Credentials are still needed.',
                    'Incorrect. Design guides but doesn\'t prevent determined intruders.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Natural Access Control', 'Wayfinding', 'Design Psychology'],
                    'tags' => ['access-control', 'natural-design'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Territorial Reinforcement - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Territorial reinforcement in CPTED creates:',
                'options' => [
                    'Physical barriers only',
                    'Clear ownership and legitimate user presence',
                    'Armed guard posts',
                    'Surveillance systems',
                ],
                'correct_options' => ['Clear ownership and legitimate user presence'],
                'justifications' => [
                    'Incorrect. It\'s about psychological boundaries too.',
                    'Correct! Design elements that show space is owned and cared for deter intruders psychologically.',
                    'Incorrect. Not about force projection.',
                    'Incorrect. Surveillance is a separate CPTED element.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Territorial Reinforcement', 'Ownership Cues', 'Psychological Deterrence'],
                    'tags' => ['territorial', 'cpted'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Site Selection Criteria - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'When evaluating sites for a critical facility, which combination provides **OPTIMAL** security?',
                'options' => [
                    'Urban center with shared building',
                    'Remote location with single access road',
                    'Suburban area with multiple access routes and nearby emergency services',
                    'Underground bunker in mountains',
                ],
                'correct_options' => ['Suburban area with multiple access routes and nearby emergency services'],
                'justifications' => [
                    'Incorrect. Shared buildings increase risk.',
                    'Incorrect. Single access creates vulnerability.',
                    'Correct! Balance of accessibility, emergency response, and controlled access provides optimal security.',
                    'Incorrect. Too isolated for business operations.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Site Selection', 'Risk Balance', 'Critical Infrastructure'],
                    'tags' => ['site-selection', 'optimization'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Blast Mitigation - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Progressive collapse in building design is prevented through:',
                'options' => [
                    'Thicker windows only',
                    'Redundant load paths and structural hardening',
                    'More security guards',
                    'Better locks',
                ],
                'correct_options' => ['Redundant load paths and structural hardening'],
                'justifications' => [
                    'Incorrect. Windows don\'t prevent structural collapse.',
                    'Correct! Multiple load-bearing paths ensure localized damage doesn\'t cause total building failure.',
                    'Incorrect. Guards can\'t prevent structural failure.',
                    'Incorrect. Locks don\'t address blast effects.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Progressive Collapse', 'Structural Security', 'Blast Design'],
                    'tags' => ['blast-mitigation', 'structural'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Zones - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When designing security zones, the **MOST** secure approach places:',
                'options' => [
                    'All assets in one highly secure area',
                    'Critical assets at the core with decreasing security outward',
                    'Random distribution for unpredictability',
                    'Critical assets near exits for quick removal',
                ],
                'correct_options' => ['Critical assets at the core with decreasing security outward'],
                'justifications' => [
                    'Incorrect. Creates single point of failure.',
                    'Correct! Concentric security zones force attackers through multiple barriers to reach critical assets.',
                    'Incorrect. Random placement hinders security.',
                    'Incorrect. This increases vulnerability.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Security Zones', 'Concentric Security', 'Asset Placement'],
                    'tags' => ['security-zones', 'design'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Mantrap Design - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A properly designed mantrap prevents:',
                'options' => [
                    'Fire evacuation',
                    'Piggybacking and tailgating',
                    'Badge reading',
                    'Emergency exit',
                ],
                'correct_options' => ['Piggybacking and tailgating'],
                'justifications' => [
                    'Incorrect. Emergency egress must be maintained.',
                    'Correct! Mantraps ensure only one authenticated person enters at a time.',
                    'Incorrect. Badge readers are part of mantrap systems.',
                    'Incorrect. Emergency exits must function.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Mantrap', 'Access Control', 'Piggybacking'],
                    'tags' => ['mantrap', 'access-control'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Window Security - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security film on windows primarily provides:',
                'options' => [
                    'Privacy only',
                    'Shatter resistance and delayed entry',
                    'Bulletproof protection',
                    'UV protection only',
                ],
                'correct_options' => ['Shatter resistance and delayed entry'],
                'justifications' => [
                    'Incorrect. Security film does more than privacy.',
                    'Correct! Film holds shattered glass together, delaying forced entry attempts.',
                    'Incorrect. Film doesn\'t stop bullets.',
                    'Incorrect. UV protection is secondary.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Window Security', 'Security Film', 'Delay Tactics'],
                    'tags' => ['windows', 'physical-barriers'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Landscaping Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security-conscious landscaping should include:',
                'options' => [
                    'Dense shrubs near windows',
                    'Low plantings that don\'t provide concealment',
                    'Trees close to buildings',
                    'Decorative boulders near entries',
                ],
                'correct_options' => ['Low plantings that don\'t provide concealment'],
                'justifications' => [
                    'Incorrect. Dense shrubs hide intruders.',
                    'Correct! Low maintenance plantings maintain visibility while beautifying the property.',
                    'Incorrect. Trees can aid climbing to upper floors.',
                    'Incorrect. Boulders can be used for ramming attacks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Security Landscaping', 'Natural Surveillance', 'CPTED'],
                    'tags' => ['landscaping', 'visibility'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Integrated Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a secure facility incorporating all CPTED principles. The **MOST** comprehensive approach would:',
                'options' => [
                    'Focus only on technology solutions',
                    'Integrate natural design, mechanical systems, and operational procedures',
                    'Rely primarily on guard force',
                    'Use only physical barriers',
                ],
                'correct_options' => ['Integrate natural design, mechanical systems, and operational procedures'],
                'justifications' => [
                    'Incorrect. Technology alone is insufficient.',
                    'Correct! Effective design combines environmental psychology, technology, and human factors for comprehensive security.',
                    'Incorrect. Guards are expensive and fallible.',
                    'Incorrect. Barriers alone create fortress mentality.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Integrated Security Design', 'CPTED', 'Holistic Security'],
                    'tags' => ['integrated-design', 'comprehensive'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100...
            // Lighting Design - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security lighting should provide:',
                'options' => [
                    'Blinding brightness everywhere',
                    'Even illumination without dark shadows',
                    'Minimal lighting to save energy',
                    'Strobe effects for confusion',
                ],
                'correct_options' => ['Even illumination without dark shadows'],
                'justifications' => [
                    'Incorrect. Glare can blind security cameras and guards.',
                    'Correct! Even lighting eliminates hiding spots while maintaining visibility.',
                    'Incorrect. Security trumps minor energy savings.',
                    'Incorrect. Strobes disorient legitimate users too.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Security Lighting', 'Illumination Standards', 'Visibility'],
                    'tags' => ['lighting', 'visibility'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Perimeter Barriers - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The 3-4-5 rule for fencing refers to:',
                'options' => [
                    'Fence post spacing',
                    '3 feet deep, 4 feet inside property, 5 feet high',
                    '3 strands, 4 inches apart, 5 feet high',
                    'Climbing difficulty ratings',
                ],
                'correct_options' => ['3 feet deep, 4 feet inside property, 5 feet high'],
                'justifications' => [
                    'Incorrect. Not about post spacing.',
                    'Correct! This prevents tunneling (3\'), establishes legal boundary (4\'), and deters casual intrusion (5\').',
                    'Incorrect. Not about wire strands.',
                    'Incorrect. Not a rating system.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Perimeter Security', 'Fencing Standards', '3-4-5 Rule'],
                    'tags' => ['perimeter', 'fencing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Vehicle Barriers - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Bollards at facility entrances are designed to:',
                'options' => [
                    'Direct pedestrian traffic only',
                    'Stop vehicle-borne attacks',
                    'Support security cameras',
                    'Mark property lines',
                ],
                'correct_options' => ['Stop vehicle-borne attacks'],
                'justifications' => [
                    'Incorrect. Primary purpose is vehicle stopping.',
                    'Correct! Properly rated bollards can stop vehicles traveling at high speed.',
                    'Incorrect. Not their primary purpose.',
                    'Incorrect. They serve active security, not marking.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Vehicle Barriers', 'Anti-ram', 'Bollards'],
                    'tags' => ['vehicle-barriers', 'anti-ram'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Building Setback - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Minimum standoff distance for blast protection is determined by:',
                'options' => [
                    'Property size only',
                    'Threat level and acceptable damage',
                    'Local building codes only',
                    'Parking requirements',
                ],
                'correct_options' => ['Threat level and acceptable damage'],
                'justifications' => [
                    'Incorrect. Property size is a constraint, not determinant.',
                    'Correct! Distance calculations balance expected threat size against acceptable structural damage.',
                    'Incorrect. Security needs may exceed code minimums.',
                    'Incorrect. Parking is secondary to security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Standoff Calculations', 'Blast Analysis', 'Risk Assessment'],
                    'tags' => ['standoff', 'blast-analysis'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Loading Dock Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Loading docks present security challenges because they:',
                'options' => [
                    'Are always locked',
                    'Require large openings and vehicle access',
                    'Have no lights',
                    'Face public streets',
                ],
                'correct_options' => ['Require large openings and vehicle access'],
                'justifications' => [
                    'Incorrect. They must open for deliveries.',
                    'Correct! Large doors and vehicle access create vulnerabilities requiring special controls.',
                    'Incorrect. Docks should be well-lit.',
                    'Incorrect. Many docks are in secured areas.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Loading Dock Security', 'Vehicle Access', 'Cargo Security'],
                    'tags' => ['loading-dock', 'access-control'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Sally Port - Hard (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A sally port for vehicle inspection should include:',
                'options' => [
                    'Single gate only',
                    'Two interlocking gates that cannot open simultaneously',
                    'Open inspection area',
                    'Public access',
                ],
                'correct_options' => ['Two interlocking gates that cannot open simultaneously'],
                'justifications' => [
                    'Incorrect. Single gate allows straight-through access.',
                    'Correct! Interlocked gates trap vehicles for inspection before entering secure area.',
                    'Incorrect. Enclosed area provides control.',
                    'Incorrect. Sally ports control access.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Sally Port', 'Vehicle Inspection', 'Access Control'],
                    'tags' => ['sally-port', 'vehicle-control'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Emergency Egress - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Balancing security with life safety requires emergency exits that:',
                'options' => [
                    'Are always locked from both sides',
                    'Allow exit only with alarmed delayed egress',
                    'Require badge access to exit',
                    'Can be disabled during emergencies',
                ],
                'correct_options' => ['Allow exit only with alarmed delayed egress'],
                'justifications' => [
                    'Incorrect. Violates fire codes.',
                    'Correct! Delayed egress allows emergency exit while alerting security and providing brief delay.',
                    'Incorrect. Free egress required by code.',
                    'Incorrect. Must always function.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Life Safety', 'Emergency Egress', 'Code Compliance'],
                    'tags' => ['emergency-egress', 'life-safety'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Lobby Design - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A secure lobby design incorporates:',
                'options' => [
                    'Multiple uncontrolled entrances',
                    'Reception desk with clear sightlines to all entrances',
                    'Hidden waiting areas',
                    'Direct elevator access',
                ],
                'correct_options' => ['Reception desk with clear sightlines to all entrances'],
                'justifications' => [
                    'Incorrect. Multiple entrances reduce control.',
                    'Correct! Positioned reception provides natural surveillance of all lobby activity.',
                    'Incorrect. Hidden areas create vulnerabilities.',
                    'Incorrect. Elevators should require authorization.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Lobby Security', 'Reception Design', 'Access Control'],
                    'tags' => ['lobby', 'reception'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Roof Access - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Roof access doors should be:',
                'options' => [
                    'Left unlocked for maintenance',
                    'Secured and alarmed',
                    'Removed entirely',
                    'Propped open for ventilation',
                ],
                'correct_options' => ['Secured and alarmed'],
                'justifications' => [
                    'Incorrect. Creates unauthorized access path.',
                    'Correct! Roof access is a common intrusion point requiring strong controls.',
                    'Incorrect. Maintenance and emergency access needed.',
                    'Incorrect. Major security vulnerability.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Roof Security', 'Access Points', 'Alarms'],
                    'tags' => ['roof-access', 'doors'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Mail Screening - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Mail screening facilities should be located:',
                'options' => [
                    'In the main lobby',
                    'Away from critical areas with separate ventilation',
                    'In the executive suite',
                    'In the basement',
                ],
                'correct_options' => ['Away from critical areas with separate ventilation'],
                'justifications' => [
                    'Incorrect. Exposes lobby to mail threats.',
                    'Correct! Isolation and separate HVAC contains potential chemical/biological threats.',
                    'Incorrect. Puts executives at risk.',
                    'Incorrect. Location less important than isolation.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Mail Screening', 'CBRN Protection', 'Facility Layout'],
                    'tags' => ['mail-screening', 'cbrn'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Design Integration - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Create a facility design for a financial data center. The **OPTIMAL** approach prioritizes:',
                'options' => [
                    'Maximum barriers regardless of operations',
                    'Balanced security, operations, and regulatory compliance',
                    'Minimal security for cost savings',
                    'Underground placement only',
                ],
                'correct_options' => ['Balanced security, operations, and regulatory compliance'],
                'justifications' => [
                    'Incorrect. Over-security impedes business.',
                    'Correct! Financial facilities must balance high security with operational efficiency and strict compliance requirements.',
                    'Incorrect. Inadequate for financial data.',
                    'Incorrect. Not always feasible or optimal.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Data Center Design', 'Financial Security', 'Compliance'],
                    'tags' => ['data-center', 'design-integration'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Continue with remaining questions...
            // Clear Zone - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'A clear zone around a perimeter fence should be:',
                'options' => [
                    'Filled with decorative plants',
                    'At least 20 feet on both sides',
                    'Used for parking',
                    'Covered with trees',
                ],
                'correct_options' => ['At least 20 feet on both sides'],
                'justifications' => [
                    'Incorrect. Plants provide concealment.',
                    'Correct! Clear zones provide visibility and prevent hiding near the perimeter.',
                    'Incorrect. Vehicles near fence aid intrusion.',
                    'Incorrect. Trees block visibility and aid climbing.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Clear Zone', 'Perimeter Security', 'Visibility'],
                    'tags' => ['clear-zone', 'perimeter'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Activity Support - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Activity support in CPTED encourages:',
                'options' => [
                    'Isolation of all areas',
                    'Legitimate use of spaces to increase natural surveillance',
                    'Closing all public spaces',
                    'Removing all amenities',
                ],
                'correct_options' => ['Legitimate use of spaces to increase natural surveillance'],
                'justifications' => [
                    'Incorrect. Isolation reduces natural surveillance.',
                    'Correct! Encouraging appropriate activities brings legitimate users who provide surveillance.',
                    'Incorrect. Controlled public use enhances security.',
                    'Incorrect. Amenities attract legitimate users.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Activity Support', 'CPTED', 'Natural Surveillance'],
                    'tags' => ['activity-support', 'cpted'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Target Hardening - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Target hardening makes facilities:',
                'options' => [
                    'More attractive to attackers',
                    'Less attractive targets by increasing effort required',
                    'Completely impenetrable',
                    'More expensive only',
                ],
                'correct_options' => ['Less attractive targets by increasing effort required'],
                'justifications' => [
                    'Incorrect. Hardening deters attackers.',
                    'Correct! Visible security measures increase perceived difficulty, encouraging attackers to choose easier targets.',
                    'Incorrect. No facility is impenetrable.',
                    'Incorrect. Cost is secondary to deterrence.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Target Hardening', 'Deterrence', 'Security Psychology'],
                    'tags' => ['target-hardening', 'deterrence'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Image and Maintenance - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The "broken windows theory" in security suggests:',
                'options' => [
                    'Windows should be unbreakable',
                    'Poor maintenance invites crime',
                    'All windows should be removed',
                    'Broken windows improve ventilation',
                ],
                'correct_options' => ['Poor maintenance invites crime'],
                'justifications' => [
                    'Incorrect. Theory is about maintenance, not materials.',
                    'Correct! Visible neglect signals lack of control, encouraging criminal activity.',
                    'Incorrect. Not about removing features.',
                    'Incorrect. Theory addresses crime, not ventilation.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Facility Design Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Design',
                    'references' => ['Broken Windows', 'Maintenance', 'Crime Prevention'],
                    'tags' => ['maintenance', 'crime-prevention'],
                    'estimated_time' => 60,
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

        $this->command->info('✓ D3L6 Physical Security Design Questions seeded successfully!');
    }
}
