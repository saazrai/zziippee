<?php

namespace Database\Seeders\Questions\D3_SecurityArchitectureEngineering;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D3L6_PhysicalSecurityScenariosDraftQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D3L6 Physical Security Scenarios Draft Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Environmental Controls (8 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'A data center experiences a cooling system failure. The temperature rises to 95°F (35°C). The FIRST action should be:',
                'options' => [
                    'Wait for repair technicians',
                    'Initiate orderly shutdown of non-critical systems',
                    'Open all doors for ventilation',
                    'Increase air conditioning in adjacent areas',
                ],
                'correct_options' => ['Initiate orderly shutdown of non-critical systems'],
                'justifications' => [
                    'Incorrect. Waiting risks equipment damage and data loss.',
                    'Correct! Reducing heat generation by shutting down non-critical systems prevents cascading failures.',
                    'Incorrect. This compromises physical security and may not effectively cool equipment.',
                    'Incorrect. Adjacent systems cannot compensate for data center cooling failure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Environmental Controls',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Environmental Monitoring', 'Incident Response'],
                    'tags' => ['hvac-failure', 'temperature-control'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Water detection sensors in a data center should be placed:',
                'options' => [
                    'Only near water pipes',
                    'At the lowest points and under raised floors',
                    'On the ceiling only',
                    'Outside the building',
                ],
                'correct_options' => ['At the lowest points and under raised floors'],
                'justifications' => [
                    'Incorrect. Water can come from multiple sources including HVAC condensation.',
                    'Correct! Water flows to lowest points and raised floors hide leaks, making these critical sensor locations.',
                    'Incorrect. Ceiling sensors miss floor-level water accumulation.',
                    'Incorrect. Interior detection is critical for rapid response.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Environmental Controls',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Water Detection', 'Data Center Design'],
                    'tags' => ['water-detection', 'sensor-placement'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'FM-200 fire suppression systems are preferred in data centers because they:',
                'options' => [
                    'Are the cheapest option',
                    'Leave no residue and are safe for equipment',
                    'Use water mist technology',
                    'Work slower than other systems',
                ],
                'correct_options' => ['Leave no residue and are safe for equipment'],
                'justifications' => [
                    'Incorrect. FM-200 systems are expensive but protect valuable equipment.',
                    'Correct! FM-200 (HFC-227ea) suppresses fire without damaging electronic equipment or leaving residue.',
                    'Incorrect. FM-200 is a clean agent gas, not water-based.',
                    'Incorrect. FM-200 acts quickly, typically within 10 seconds.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Environmental Controls',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Fire Suppression', 'Clean Agents'],
                    'tags' => ['fm-200', 'fire-suppression'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The recommended relative humidity range for a data center is:',
                'options' => [
                    '10-20%',
                    '45-55%',
                    '70-80%',
                    '0-10%',
                ],
                'correct_options' => ['45-55%'],
                'justifications' => [
                    'Incorrect. Too low causes static electricity buildup.',
                    'Correct! 45-55% prevents both static electricity (low humidity) and condensation (high humidity).',
                    'Incorrect. Too high risks condensation and corrosion.',
                    'Incorrect. Extremely low humidity creates dangerous static conditions.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Environmental Controls',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Environmental Standards', 'ASHRAE Guidelines'],
                    'tags' => ['humidity-control', 'environmental-standards'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'An organization detects electromagnetic interference (EMI) affecting their server room. The MOST likely source is:',
                'options' => [
                    'Fluorescent lighting',
                    'Elevator motors or heavy machinery',
                    'Coffee machines',
                    'Desktop computers',
                ],
                'correct_options' => ['Elevator motors or heavy machinery'],
                'justifications' => [
                    'Incorrect. Modern lighting has minimal EMI impact.',
                    'Correct! Large motors and industrial equipment generate significant EMI that can affect sensitive electronics.',
                    'Incorrect. Small appliances produce negligible EMI.',
                    'Incorrect. Computers are victims of EMI, not significant sources.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Environmental Controls',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['EMI/RFI Protection', 'Shielding'],
                    'tags' => ['emi', 'interference'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Positive pressure in a data center helps:',
                'options' => [
                    'Cool equipment faster',
                    'Prevent contaminants from entering',
                    'Reduce electricity costs',
                    'Increase humidity',
                ],
                'correct_options' => ['Prevent contaminants from entering'],
                'justifications' => [
                    'Incorrect. Pressure doesn\'t directly affect cooling.',
                    'Correct! Positive pressure ensures air flows outward, preventing dust and contaminants from entering.',
                    'Incorrect. Maintaining pressure requires energy.',
                    'Incorrect. Pressure and humidity are independent variables.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Environmental Controls',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['HVAC Design', 'Contamination Control'],
                    'tags' => ['positive-pressure', 'contamination-prevention'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Emergency Power Off (EPO) buttons in data centers should be:',
                'options' => [
                    'Hidden to prevent accidental activation',
                    'Clearly marked and protected by a cover',
                    'Accessible only to executives',
                    'Located outside the data center',
                ],
                'correct_options' => ['Clearly marked and protected by a cover'],
                'justifications' => [
                    'Incorrect. EPO must be findable in emergencies.',
                    'Correct! Clear marking ensures emergency access while covers prevent accidental activation.',
                    'Incorrect. Any authorized person may need emergency access.',
                    'Incorrect. EPO must be accessible from within the hazard area.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Environmental Controls',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Emergency Systems', 'Safety Controls'],
                    'tags' => ['epo', 'emergency-controls'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Uninterruptible Power Supply (UPS) runtime should be sized to:',
                'options' => [
                    'Run indefinitely',
                    'Allow graceful shutdown or generator startup',
                    'Power only network equipment',
                    'Last exactly 5 minutes',
                ],
                'correct_options' => ['Allow graceful shutdown or generator startup'],
                'justifications' => [
                    'Incorrect. Indefinite runtime is impractical and unnecessary.',
                    'Correct! UPS provides bridge power for orderly shutdown or until generators start (typically 10-30 minutes).',
                    'Incorrect. All critical systems need protection.',
                    'Incorrect. Runtime depends on specific requirements.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Environmental Controls',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Power Protection', 'UPS Sizing'],
                    'tags' => ['ups', 'power-protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Site Selection (6 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'When selecting a data center location, proximity to railways should be avoided primarily because of:',
                'options' => [
                    'Property values',
                    'Vibration and electromagnetic interference',
                    'Noise complaints',
                    'Zoning restrictions',
                ],
                'correct_options' => ['Vibration and electromagnetic interference'],
                'justifications' => [
                    'Incorrect. Cost is less important than operational impact.',
                    'Correct! Trains cause vibrations affecting equipment and electric railways generate significant EMI.',
                    'Incorrect. Data centers are typically isolated from residential areas.',
                    'Incorrect. Zoning can be addressed through permits.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Site Selection',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Site Selection Criteria', 'Environmental Hazards'],
                    'tags' => ['site-selection', 'railways'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The 100-year flood plain consideration for critical facilities means:',
                'options' => [
                    'Flooding will occur every 100 years',
                    '1% annual chance of flooding',
                    'Safe from all flooding',
                    'Insurance is not needed',
                ],
                'correct_options' => ['1% annual chance of flooding'],
                'justifications' => [
                    'Incorrect. It\'s a statistical probability, not a schedule.',
                    'Correct! 100-year flood plain indicates a 1% probability of flooding in any given year.',
                    'Incorrect. Floods exceeding 100-year levels can occur.',
                    'Incorrect. Insurance is critical for risk transfer.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Site Selection',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Flood Risk Assessment', 'Natural Disasters'],
                    'tags' => ['flood-plain', 'risk-assessment'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A company is evaluating sites for a new data center. Which factor presents the HIGHEST risk?',
                'options' => [
                    'Location is 2 miles from the airport',
                    'Site is in a seismically active zone',
                    'Nearest fire station is 10 minutes away',
                    'Public transportation is limited',
                ],
                'correct_options' => ['Site is in a seismically active zone'],
                'justifications' => [
                    'Incorrect. 2 miles provides adequate buffer from flight paths.',
                    'Correct! Seismic activity poses catastrophic risk to equipment and structure that\'s difficult to mitigate.',
                    'Incorrect. 10 minutes is reasonable; on-site suppression is primary defense.',
                    'Incorrect. Limited impact on operations.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Site Selection',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Natural Disaster Risk', 'Site Evaluation'],
                    'tags' => ['seismic-risk', 'site-evaluation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Critical facilities should maintain what minimum distance from hazardous material routes?',
                'options' => [
                    '100 feet',
                    '0.5 miles',
                    '1 mile',
                    'No requirement',
                ],
                'correct_options' => ['1 mile'],
                'justifications' => [
                    'Incorrect. Too close for chemical spill evacuation zones.',
                    'Incorrect. Insufficient for major hazmat incidents.',
                    'Correct! One mile provides adequate buffer for most hazmat incident evacuation zones.',
                    'Incorrect. Distance requirements exist for safety.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Site Selection',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Hazmat Considerations', 'Safety Distances'],
                    'tags' => ['hazmat', 'safety-distance'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Utility redundancy for critical sites should include:',
                'options' => [
                    'Single provider with backup generator',
                    'Dual feeds from different substations',
                    'Solar panels only',
                    'Portable generators',
                ],
                'correct_options' => ['Dual feeds from different substations'],
                'justifications' => [
                    'Incorrect. Single provider is a single point of failure.',
                    'Correct! Dual feeds from separate substations provide true redundancy against grid failures.',
                    'Incorrect. Solar is supplementary, not primary.',
                    'Incorrect. Portable units lack capacity and reliability.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Site Selection',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Utility Planning', 'Redundancy'],
                    'tags' => ['power-redundancy', 'utilities'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The BEST site visibility strategy for a secure facility is:',
                'options' => [
                    'Prominent signage to deter attackers',
                    'Obscurity with no identifying marks',
                    'Glass walls for transparency',
                    'Bright lighting and cameras',
                ],
                'correct_options' => ['Obscurity with no identifying marks'],
                'justifications' => [
                    'Incorrect. Signage attracts unwanted attention.',
                    'Correct! Obscurity reduces targeted attacks while maintaining operational security.',
                    'Incorrect. Glass walls compromise security.',
                    'Incorrect. Visibility should be balanced with discretion.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Site Selection',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Facility Hardening', 'Operational Security'],
                    'tags' => ['site-visibility', 'opsec'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // CPTED Principles (8 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Natural surveillance in CPTED is achieved through:',
                'options' => [
                    'Security cameras only',
                    'Design that maximizes visibility of people and areas',
                    'Hiring more guards',
                    'Installing motion sensors',
                ],
                'correct_options' => ['Design that maximizes visibility of people and areas'],
                'justifications' => [
                    'Incorrect. Cameras are mechanical, not natural surveillance.',
                    'Correct! Natural surveillance uses design elements like lighting, landscaping, and windows to increase visibility.',
                    'Incorrect. Guards are formal, not natural surveillance.',
                    'Incorrect. Sensors are technical controls.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'CPTED Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['CPTED', 'Natural Surveillance'],
                    'tags' => ['cpted', 'natural-surveillance'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Territorial reinforcement in CPTED includes:',
                'options' => [
                    'Armed guards at perimeter',
                    'Landscaping and pavement treatments defining property lines',
                    'Electric fences only',
                    'No-trespassing signs only',
                ],
                'correct_options' => ['Landscaping and pavement treatments defining property lines'],
                'justifications' => [
                    'Incorrect. Guards are active, not passive reinforcement.',
                    'Correct! Physical design elements that subtly define ownership create psychological boundaries.',
                    'Incorrect. Electric fences are aggressive, not reinforcement.',
                    'Incorrect. Signs alone don\'t create territorial definition.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'CPTED Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['CPTED', 'Territorial Reinforcement'],
                    'tags' => ['cpted', 'territorial-reinforcement'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The 3-foot, 6-foot, 8-foot rule in CPTED refers to:',
                'options' => [
                    'Camera mounting heights',
                    'Fence heights for different security levels',
                    'Safe distances from buildings',
                    'Lighting pole spacing',
                ],
                'correct_options' => ['Fence heights for different security levels'],
                'justifications' => [
                    'Incorrect. Camera heights vary by coverage needs.',
                    'Correct! 3-foot deters casual entry, 6-foot prevents easy climbing, 8-foot provides high security.',
                    'Incorrect. Building distances vary by threat.',
                    'Incorrect. Lighting spacing depends on illumination needs.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'CPTED Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Physical Barriers', 'Fence Standards'],
                    'tags' => ['cpted', 'fence-heights'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Natural access control directs people through:',
                'options' => [
                    'Security checkpoints only',
                    'Design elements like walkways, landscaping, and lighting',
                    'Verbal instructions',
                    'Electronic turnstiles',
                ],
                'correct_options' => ['Design elements like walkways, landscaping, and lighting'],
                'justifications' => [
                    'Incorrect. Checkpoints are formal controls.',
                    'Correct! Natural access control uses design to guide movement without obvious security measures.',
                    'Incorrect. Verbal direction requires staffing.',
                    'Incorrect. Turnstiles are mechanical controls.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'CPTED Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['CPTED', 'Natural Access Control'],
                    'tags' => ['cpted', 'access-control'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Activity support in CPTED encourages:',
                'options' => [
                    'Isolation of areas',
                    'Legitimate use of spaces to increase surveillance',
                    'Reduced lighting for privacy',
                    'Restricted access to all',
                ],
                'correct_options' => ['Legitimate use of spaces to increase surveillance'],
                'justifications' => [
                    'Incorrect. Isolation reduces natural surveillance.',
                    'Correct! Encouraging legitimate activities creates "eyes on the street" and natural guardianship.',
                    'Incorrect. Good lighting is essential for CPTED.',
                    'Incorrect. Appropriate access supports activity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'CPTED Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['CPTED', 'Activity Support'],
                    'tags' => ['cpted', 'activity-support'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Maintenance in CPTED is critical because:',
                'options' => [
                    'It provides jobs',
                    'Deterioration signals lack of ownership and control',
                    'It\'s required by law',
                    'It saves money',
                ],
                'correct_options' => ['Deterioration signals lack of ownership and control'],
                'justifications' => [
                    'Incorrect. Employment isn\'t a CPTED goal.',
                    'Correct! The "broken windows" theory shows that visible deterioration invites crime.',
                    'Incorrect. Legal requirements vary.',
                    'Incorrect. Cost isn\'t the primary CPTED concern.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'CPTED Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['CPTED', 'Maintenance', 'Broken Windows Theory'],
                    'tags' => ['cpted', 'maintenance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Hostile vegetation in CPTED refers to:',
                'options' => [
                    'Poisonous plants',
                    'Thorny plants under windows as natural barriers',
                    'Overgrown areas',
                    'Non-native species',
                ],
                'correct_options' => ['Thorny plants under windows as natural barriers'],
                'justifications' => [
                    'Incorrect. Poison isn\'t the goal.',
                    'Correct! Thorny or hostile plants create natural barriers that deter intrusion attempts.',
                    'Incorrect. Overgrowth reduces visibility.',
                    'Incorrect. Species origin isn\'t relevant.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'CPTED Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['CPTED', 'Natural Barriers'],
                    'tags' => ['cpted', 'hostile-vegetation'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The optimal height for trimming bushes near walkways according to CPTED is:',
                'options' => [
                    'Ground level',
                    '3 feet or less',
                    '6 feet',
                    'No trimming needed',
                ],
                'correct_options' => ['3 feet or less'],
                'justifications' => [
                    'Incorrect. Some vegetation is beneficial.',
                    'Correct! 3 feet maintains aesthetics while preventing hiding spots and maintaining visibility.',
                    'Incorrect. 6 feet creates concealment opportunities.',
                    'Incorrect. Untrimmed bushes block sightlines.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'CPTED Principles',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['CPTED', 'Landscaping Guidelines'],
                    'tags' => ['cpted', 'landscaping'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Visitor Management (4 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'A visitor badge system should include time-sensitive features such as:',
                'options' => [
                    'Permanent badges for frequent visitors',
                    'Color-changing or expiring badges',
                    'Paper badges only',
                    'No badges for executives\' guests',
                ],
                'correct_options' => ['Color-changing or expiring badges'],
                'justifications' => [
                    'Incorrect. Permanent badges compromise temporal control.',
                    'Correct! Time-sensitive badges visually indicate expired access, preventing badge reuse.',
                    'Incorrect. Paper lacks security features.',
                    'Incorrect. All visitors need identification.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Visitor Management',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Access Control', 'Visitor Management'],
                    'tags' => ['visitor-badges', 'temporal-controls'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Visitor escort requirements should be based on:',
                'options' => [
                    'Visitor\'s appearance',
                    'Area sensitivity and visitor clearance level',
                    'Time of day',
                    'Visitor company size',
                ],
                'correct_options' => ['Area sensitivity and visitor clearance level'],
                'justifications' => [
                    'Incorrect. Appearance is discriminatory and irrelevant.',
                    'Correct! Escort requirements should match the security level of areas accessed and visitor vetting.',
                    'Incorrect. Security needs don\'t change with time.',
                    'Incorrect. Company size doesn\'t determine trustworthiness.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Visitor Management',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Escort Policies', 'Risk-Based Access'],
                    'tags' => ['visitor-escort', 'access-control'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Pre-registration of visitors provides which primary security benefit?',
                'options' => [
                    'Faster entry process',
                    'Background verification opportunity',
                    'Reduced paperwork',
                    'Better parking allocation',
                ],
                'correct_options' => ['Background verification opportunity'],
                'justifications' => [
                    'Incorrect. Speed is a convenience, not security benefit.',
                    'Correct! Pre-registration allows time for background checks and watch list screening before arrival.',
                    'Incorrect. Paperwork reduction isn\'t security-related.',
                    'Incorrect. Parking is operational, not security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Visitor Management',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Visitor Screening', 'Pre-registration'],
                    'tags' => ['visitor-management', 'background-checks'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The MOST important visitor log information for incident investigation is:',
                'options' => [
                    'Visitor\'s favorite color',
                    'Entry/exit times and areas accessed',
                    'Vehicle make and model',
                    'Visitor\'s phone number',
                ],
                'correct_options' => ['Entry/exit times and areas accessed'],
                'justifications' => [
                    'Incorrect. Irrelevant personal information.',
                    'Correct! Time and location data enables correlation with incidents and establishes presence.',
                    'Incorrect. Vehicle info is secondary to presence data.',
                    'Incorrect. Contact info helps but isn\'t primary for investigation.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Visitor Management',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Visitor Logs', 'Incident Investigation'],
                    'tags' => ['visitor-tracking', 'incident-response'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Center Security (4 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Hot aisle/cold aisle configuration in data centers:',
                'options' => [
                    'Improves security monitoring',
                    'Optimizes cooling efficiency',
                    'Prevents unauthorized access',
                    'Reduces fire risk',
                ],
                'correct_options' => ['Optimizes cooling efficiency'],
                'justifications' => [
                    'Incorrect. Configuration doesn\'t affect monitoring.',
                    'Correct! Alternating hot and cold aisles prevents mixing of exhaust and intake air, improving cooling efficiency.',
                    'Incorrect. Access control is separate from cooling design.',
                    'Incorrect. Fire risk is unrelated to aisle configuration.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Data Center Security',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Data Center Design', 'Cooling Systems'],
                    'tags' => ['hot-aisle-cold-aisle', 'cooling-efficiency'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mantrap systems in data centers should be configured to:',
                'options' => [
                    'Allow multiple people for efficiency',
                    'Prevent piggybacking by controlling both doors',
                    'Stay open during business hours',
                    'Use the same badge for entry and exit',
                ],
                'correct_options' => ['Prevent piggybacking by controlling both doors'],
                'justifications' => [
                    'Incorrect. Single person rule prevents unauthorized access.',
                    'Correct! Mantraps ensure only one person enters at a time by interlocking door controls.',
                    'Incorrect. This defeats the purpose of access control.',
                    'Incorrect. Different credentials prevent pass-back attacks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Data Center Security',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Access Control', 'Mantraps'],
                    'tags' => ['mantrap', 'anti-piggybacking'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Raised floor systems in data centers require special security consideration for:',
                'options' => [
                    'Aesthetic purposes',
                    'Concealed access to cabling and potential hiding spaces',
                    'Easier cleaning',
                    'Better acoustics',
                ],
                'correct_options' => ['Concealed access to cabling and potential hiding spaces'],
                'justifications' => [
                    'Incorrect. Aesthetics aren\'t security concerns.',
                    'Correct! Under-floor spaces can hide unauthorized devices or provide concealed access to infrastructure.',
                    'Incorrect. Cleaning isn\'t a security issue.',
                    'Incorrect. Sound isn\'t a primary security concern.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Data Center Security',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Data Center Design', 'Physical Security Risks'],
                    'tags' => ['raised-floors', 'concealed-spaces'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Data center white space refers to:',
                'options' => [
                    'Empty documentation',
                    'Usable space for IT equipment',
                    'Parking areas',
                    'Break rooms',
                ],
                'correct_options' => ['Usable space for IT equipment'],
                'justifications' => [
                    'Incorrect. Not related to documentation.',
                    'Correct! White space is the usable floor space for IT equipment, critical for capacity planning.',
                    'Incorrect. Parking is not data center space.',
                    'Incorrect. Break rooms are not white space.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Data Center Security',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security',
                    'references' => ['Data Center Terminology', 'Capacity Planning'],
                    'tags' => ['white-space', 'data-center-planning'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        foreach ($questions as $questionData) {
            Question::create($questionData);
        }

        $this->command->info('Successfully seeded '.count($questions).' D3L6 Physical Security Scenarios draft questions.');
    }
}
