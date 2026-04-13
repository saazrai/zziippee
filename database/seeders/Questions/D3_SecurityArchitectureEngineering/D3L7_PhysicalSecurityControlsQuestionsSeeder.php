<?php

namespace Database\Seeders\Questions\D3_SecurityArchitectureEngineering;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D3L7_PhysicalSecurityControlsQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D3L7 Physical Security Controls Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Wiring Closets/IDFs - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Wiring closets (IDFs) should be:',
                'options' => [
                    'Left open for easy maintenance',
                    'Locked with access logging',
                    'Located in public areas',
                    'Combined with janitorial storage',
                ],
                'correct_options' => ['Locked with access logging'],
                'justifications' => [
                    'Incorrect. Open access invites tampering.',
                    'Correct! IDFs contain critical network infrastructure requiring controlled and monitored access.',
                    'Incorrect. Should be in secure locations.',
                    'Incorrect. Must be dedicated secure spaces.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Wiring Closets IDFs',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['IDF Security', 'Network Infrastructure', 'Access Control'],
                    'tags' => ['idf', 'wiring-closets'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Server Room Security - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Server rooms require which environmental control?',
                'options' => [
                    'Windows for natural light',
                    'Temperature and humidity monitoring',
                    'Carpeted floors',
                    'Wood paneling',
                ],
                'correct_options' => ['Temperature and humidity monitoring'],
                'justifications' => [
                    'Incorrect. Windows are security risks.',
                    'Correct! Servers require precise environmental conditions to prevent equipment failure.',
                    'Incorrect. Raised floors are preferred.',
                    'Incorrect. Fire hazard and inappropriate.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Server Rooms Data Centers',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Server Room', 'Environmental Controls', 'Temperature'],
                    'tags' => ['server-room', 'environmental'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Center Access - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Data center access should use:',
                'options' => [
                    'Single-factor authentication',
                    'Multi-factor authentication with biometrics',
                    'Physical keys only',
                    'Honor system',
                ],
                'correct_options' => ['Multi-factor authentication with biometrics'],
                'justifications' => [
                    'Incorrect. Insufficient for critical areas.',
                    'Correct! Critical facilities require strong authentication combining something you have, know, and are.',
                    'Incorrect. Keys can be copied or lost.',
                    'Incorrect. Completely inadequate.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Server Rooms Data Centers',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Data Center Access', 'Multi-factor', 'Biometrics'],
                    'tags' => ['data-center', 'access-control'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Media Storage - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Backup media storage facilities should be:',
                'options' => [
                    'In the same room as servers',
                    'Geographically separated with fire suppression',
                    'In employee offices',
                    'In the basement',
                ],
                'correct_options' => ['Geographically separated with fire suppression'],
                'justifications' => [
                    'Incorrect. Same incident affects both.',
                    'Correct! Geographic separation protects against site disasters, fire suppression protects media.',
                    'Incorrect. Lacks environmental controls.',
                    'Incorrect. Flooding risk and access issues.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Media Storage Security',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Media Storage', 'Backup Security', 'Geographic Separation'],
                    'tags' => ['media-storage', 'backups'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Evidence Storage - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Digital evidence storage requires:',
                'options' => [
                    'Regular employee access',
                    'Chain of custody controls and environmental protection',
                    'Open shelving',
                    'Periodic disposal',
                ],
                'correct_options' => ['Chain of custody controls and environmental protection'],
                'justifications' => [
                    'Incorrect. Limited access preserves integrity.',
                    'Correct! Evidence requires documented custody chain and protection from magnetic fields, static, etc.',
                    'Incorrect. Must be secured.',
                    'Incorrect. Retention requirements vary.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Evidence Storage Security',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Evidence Storage', 'Chain of Custody', 'Forensics'],
                    'tags' => ['evidence', 'chain-of-custody'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Work Area Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Clean desk policies in restricted work areas:',
                'options' => [
                    'Are optional guidelines',
                    'Prevent unauthorized information exposure',
                    'Slow productivity',
                    'Only apply to executives',
                ],
                'correct_options' => ['Prevent unauthorized information exposure'],
                'justifications' => [
                    'Incorrect. Should be mandatory in secure areas.',
                    'Correct! Clean desk policies prevent visual hacking and unauthorized access to sensitive information.',
                    'Incorrect. Security benefit outweighs minor inconvenience.',
                    'Incorrect. Apply to all handling sensitive data.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Work Area Security',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Clean Desk Policy', 'Visual Hacking', 'Information Protection'],
                    'tags' => ['clean-desk', 'work-area'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // HVAC Security - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'HVAC systems in secure facilities need protection because:',
                'options' => [
                    'They are expensive',
                    'They can be used to introduce contaminants',
                    'They make noise',
                    'They use electricity',
                ],
                'correct_options' => ['They can be used to introduce contaminants'],
                'justifications' => [
                    'Incorrect. Cost isn\'t the security concern.',
                    'Correct! HVAC systems can be attack vectors for chemical/biological agents or surveillance devices.',
                    'Incorrect. Noise isn\'t a security issue.',
                    'Incorrect. Power usage isn\'t the concern.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Utilities HVAC Security',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['HVAC Security', 'CBRN Protection', 'Air Quality'],
                    'tags' => ['hvac', 'utilities'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Environmental Threats - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Natural disasters that facilities must consider include:',
                'options' => [
                    'Only earthquakes',
                    'Floods, earthquakes, hurricanes based on location',
                    'None if insurance is adequate',
                    'Only tornadoes',
                ],
                'correct_options' => ['Floods, earthquakes, hurricanes based on location'],
                'justifications' => [
                    'Incorrect. Many natural threats exist.',
                    'Correct! Facility protection must address all regional natural disaster risks.',
                    'Incorrect. Insurance doesn\'t prevent disasters.',
                    'Incorrect. Multiple threats must be considered.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Environmental Issues',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Natural Disasters', 'Environmental Threats', 'Risk Assessment'],
                    'tags' => ['environmental', 'disasters'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Fire Detection - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Data centers typically use which fire detection method?',
                'options' => [
                    'Smoke detectors only',
                    'VESDA (Very Early Smoke Detection Apparatus)',
                    'Heat detectors only',
                    'Manual pull stations only',
                ],
                'correct_options' => ['VESDA (Very Early Smoke Detection Apparatus)'],
                'justifications' => [
                    'Incorrect. Standard smoke detectors react too slowly.',
                    'Correct! VESDA detects microscopic combustion particles before visible smoke, crucial for protecting equipment.',
                    'Incorrect. Heat detection is too late for electronics.',
                    'Incorrect. Manual detection is supplementary.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Fire Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Fire Detection', 'VESDA', 'Early Warning'],
                    'tags' => ['fire-detection', 'vesda'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Fire Suppression - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Server rooms should use which fire suppression system?',
                'options' => [
                    'Water sprinklers',
                    'Clean agent gas systems',
                    'Fire extinguishers only',
                    'Foam systems',
                ],
                'correct_options' => ['Clean agent gas systems'],
                'justifications' => [
                    'Incorrect. Water damages electronics.',
                    'Correct! Clean agents (FM-200, Novec) suppress fire without damaging equipment.',
                    'Incorrect. Insufficient for room protection.',
                    'Incorrect. Foam damages electronics.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Fire Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Fire Suppression', 'Clean Agents', 'FM-200'],
                    'tags' => ['fire-suppression', 'clean-agent'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Power Redundancy - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Critical facilities implement power redundancy through:',
                'options' => [
                    'Single power feed',
                    'Dual power feeds, UPS, and generators',
                    'Battery backup only',
                    'Solar panels only',
                ],
                'correct_options' => ['Dual power feeds, UPS, and generators'],
                'justifications' => [
                    'Incorrect. Single point of failure.',
                    'Correct! Multiple power sources, battery bridge (UPS), and long-term generation ensure continuity.',
                    'Incorrect. Batteries have limited duration.',
                    'Incorrect. Solar is weather-dependent.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Power Security',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Power Redundancy', 'UPS', 'Generators'],
                    'tags' => ['power', 'redundancy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // UPS Systems - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'UPS runtime calculations must consider:',
                'options' => [
                    'Maximum possible load only',
                    'Critical load and generator start time',
                    'Battery age only',
                    'Vendor specifications only',
                ],
                'correct_options' => ['Critical load and generator start time'],
                'justifications' => [
                    'Incorrect. Should size for actual critical load.',
                    'Correct! UPS must bridge power loss until generators start and stabilize, based on actual critical load.',
                    'Incorrect. Age is one factor among many.',
                    'Incorrect. Must calculate based on actual requirements.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Power Security',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['UPS Sizing', 'Runtime Calculation', 'Critical Load'],
                    'tags' => ['ups', 'power-calculation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Raised Floors - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Raised floors in data centers provide:',
                'options' => [
                    'Better aesthetics only',
                    'Cable management and cooling distribution',
                    'Storage space',
                    'Sound dampening only',
                ],
                'correct_options' => ['Cable management and cooling distribution'],
                'justifications' => [
                    'Incorrect. Function over form.',
                    'Correct! Raised floors allow organized cabling and underfloor cooling distribution for equipment.',
                    'Incorrect. Not for general storage.',
                    'Incorrect. Primary purpose is infrastructure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Server Rooms Data Centers',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Raised Floors', 'Cable Management', 'Cooling'],
                    'tags' => ['raised-floor', 'infrastructure'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Water Detection - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Water detection systems in data centers should be placed:',
                'options' => [
                    'Only at room entrances',
                    'Under raised floors and near HVAC units',
                    'On the ceiling only',
                    'Outside the building',
                ],
                'correct_options' => ['Under raised floors and near HVAC units'],
                'justifications' => [
                    'Incorrect. Water can enter from multiple points.',
                    'Correct! These locations are most likely for leaks from cooling systems or pipe failures.',
                    'Incorrect. Water damage typically starts low.',
                    'Incorrect. Internal detection is critical.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Environmental Issues',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Water Detection', 'Leak Detection', 'Environmental Monitoring'],
                    'tags' => ['water-detection', 'monitoring'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Integrated Environmental - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an environmental monitoring system for a data center. The **MOST** comprehensive approach includes:',
                'options' => [
                    'Temperature monitoring only',
                    'Temperature, humidity, water, smoke, power with automated responses',
                    'Manual daily checks',
                    'Vendor default settings',
                ],
                'correct_options' => ['Temperature, humidity, water, smoke, power with automated responses'],
                'justifications' => [
                    'Incorrect. Multiple environmental factors matter.',
                    'Correct! Comprehensive monitoring with automated responses prevents cascading failures and enables rapid response.',
                    'Incorrect. Too slow for critical environments.',
                    'Incorrect. Must customize for specific needs.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Environmental Issues',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Environmental Monitoring', 'DCIM', 'Automation'],
                    'tags' => ['environmental', 'monitoring-system'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100...
            // IDF Best Practices - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'IDF rooms should maintain:',
                'options' => [
                    'Public access for convenience',
                    'Restricted access with environmental controls',
                    'Open doors for ventilation',
                    'Shared space with offices',
                ],
                'correct_options' => ['Restricted access with environmental controls'],
                'justifications' => [
                    'Incorrect. Creates security vulnerability.',
                    'Correct! Network equipment requires access control and proper temperature/humidity.',
                    'Incorrect. Compromises security and climate control.',
                    'Incorrect. Should be dedicated space.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Wiring Closets IDFs',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['IDF Standards', 'Network Security', 'Environmental Control'],
                    'tags' => ['idf', 'best-practices'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Hot/Cold Aisles - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Hot aisle/cold aisle configuration in data centers:',
                'options' => [
                    'Is for aesthetics only',
                    'Optimizes cooling efficiency',
                    'Increases fire risk',
                    'Wastes space',
                ],
                'correct_options' => ['Optimizes cooling efficiency'],
                'justifications' => [
                    'Incorrect. It\'s functional, not aesthetic.',
                    'Correct! Alternating hot/cold aisles prevents mixing of exhaust and intake air, improving cooling efficiency.',
                    'Incorrect. Doesn\'t affect fire risk.',
                    'Incorrect. Space usage is similar.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Server Rooms Data Centers',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Hot/Cold Aisles', 'Cooling Efficiency', 'Airflow Management'],
                    'tags' => ['cooling', 'efficiency'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Tape Storage Environment - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Magnetic tape storage requires:',
                'options' => [
                    'High temperature for preservation',
                    'Controlled temperature and humidity',
                    'Exposure to sunlight',
                    'Frequent handling',
                ],
                'correct_options' => ['Controlled temperature and humidity'],
                'justifications' => [
                    'Incorrect. Heat degrades magnetic media.',
                    'Correct! Tapes require specific environmental conditions to prevent degradation and data loss.',
                    'Incorrect. UV light damages media.',
                    'Incorrect. Handling increases wear.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Media Storage Security',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Tape Storage', 'Environmental Requirements', 'Media Preservation'],
                    'tags' => ['tape-storage', 'environmental'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Evidence Room Requirements - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Digital forensics evidence rooms must prevent:',
                'options' => [
                    'All access',
                    'Electromagnetic interference and static discharge',
                    'Temperature variations only',
                    'Visual inspection',
                ],
                'correct_options' => ['Electromagnetic interference and static discharge'],
                'justifications' => [
                    'Incorrect. Authorized access is necessary.',
                    'Correct! EMI and ESD can corrupt digital evidence, requiring Faraday cages and anti-static measures.',
                    'Incorrect. Multiple environmental factors matter.',
                    'Incorrect. Visual inspection may be required.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Evidence Storage Security',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Evidence Integrity', 'EMI Protection', 'ESD Prevention'],
                    'tags' => ['evidence', 'emi-protection'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Screen Privacy - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy screens in work areas prevent:',
                'options' => [
                    'Computer viruses',
                    'Visual hacking/shoulder surfing',
                    'Network attacks',
                    'Keyboard logging',
                ],
                'correct_options' => ['Visual hacking/shoulder surfing'],
                'justifications' => [
                    'Incorrect. Not malware protection.',
                    'Correct! Privacy screens limit viewing angles to prevent unauthorized viewing of sensitive information.',
                    'Incorrect. Physical screen doesn\'t affect network.',
                    'Incorrect. Doesn\'t prevent keystroke capture.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Work Area Security',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Privacy Screens', 'Visual Hacking', 'Shoulder Surfing'],
                    'tags' => ['privacy-screen', 'visual-security'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // HVAC Filtration - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'HEPA filtration in secure facility HVAC systems provides:',
                'options' => [
                    'Energy savings only',
                    'Protection against biological and particulate threats',
                    'Noise reduction',
                    'Humidity control',
                ],
                'correct_options' => ['Protection against biological and particulate threats'],
                'justifications' => [
                    'Incorrect. HEPA filters increase energy use.',
                    'Correct! HEPA filters remove 99.97% of particles, protecting against biological agents and contaminants.',
                    'Incorrect. Not designed for acoustics.',
                    'Incorrect. Filtration doesn\'t control humidity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Utilities HVAC Security',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['HEPA Filtration', 'CBRN Protection', 'Air Quality'],
                    'tags' => ['hepa', 'filtration'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Seismic Bracing - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Equipment racks in earthquake-prone areas require:',
                'options' => [
                    'Wheels for easy movement',
                    'Seismic bracing and anchoring',
                    'Lightweight construction',
                    'Top-heavy configuration',
                ],
                'correct_options' => ['Seismic bracing and anchoring'],
                'justifications' => [
                    'Incorrect. Movement during earthquakes is dangerous.',
                    'Correct! Proper bracing prevents equipment from tipping or sliding during seismic events.',
                    'Incorrect. Sturdy construction needed.',
                    'Incorrect. Low center of gravity is safer.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Environmental Issues',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Seismic Protection', 'Equipment Anchoring', 'Earthquake Safety'],
                    'tags' => ['seismic', 'earthquake'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Fire Classes - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Class C fires involve:',
                'options' => [
                    'Wood and paper',
                    'Flammable liquids',
                    'Electrical equipment',
                    'Cooking oils',
                ],
                'correct_options' => ['Electrical equipment'],
                'justifications' => [
                    'Incorrect. Class A fires.',
                    'Incorrect. Class B fires.',
                    'Correct! Class C fires involve energized electrical equipment requiring special suppression methods.',
                    'Incorrect. Class K fires.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Fire Safety',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Fire Classes', 'Electrical Fires', 'Fire Types'],
                    'tags' => ['fire-classes', 'electrical'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // EPO Button - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Emergency Power Off (EPO) buttons should be:',
                'options' => [
                    'Hidden for security',
                    'Clearly marked with protective covers',
                    'Activated automatically',
                    'Removed from modern facilities',
                ],
                'correct_options' => ['Clearly marked with protective covers'],
                'justifications' => [
                    'Incorrect. Must be accessible in emergencies.',
                    'Correct! EPO must be findable in emergency but protected against accidental activation.',
                    'Incorrect. Requires human decision.',
                    'Incorrect. Still required by code.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Power Security',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['EPO', 'Emergency Shutdown', 'Safety Systems'],
                    'tags' => ['epo', 'emergency-power'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Generator Testing - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Backup generators should be tested:',
                'options' => [
                    'Only during power failures',
                    'Monthly under load conditions',
                    'Annually',
                    'Never - to preserve fuel',
                ],
                'correct_options' => ['Monthly under load conditions'],
                'justifications' => [
                    'Incorrect. Too late to discover problems.',
                    'Correct! Regular testing under actual load conditions ensures reliability when needed.',
                    'Incorrect. Too infrequent for critical systems.',
                    'Incorrect. Untested equipment fails.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Power Security',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Generator Testing', 'Maintenance', 'Reliability'],
                    'tags' => ['generator', 'testing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Multi-Zone Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a physical security zone model for a financial services data center. The **OPTIMAL** approach uses:',
                'options' => [
                    'Single perimeter defense',
                    'Concentric zones with increasing security toward core assets',
                    'Random security placement',
                    'Public access throughout',
                ],
                'correct_options' => ['Concentric zones with increasing security toward core assets'],
                'justifications' => [
                    'Incorrect. Single layer insufficient.',
                    'Correct! Multiple zones (public, controlled, restricted, critical) provide defense in depth with appropriate controls at each layer.',
                    'Incorrect. Systematic approach required.',
                    'Incorrect. Violates security principles.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Work Area Security',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Physical Security Controls',
                    'references' => ['Security Zones', 'Defense in Depth', 'Physical Architecture'],
                    'tags' => ['zone-design', 'architecture'],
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

        $this->command->info('✓ D3L7 Physical Security Controls Questions seeded successfully!');
    }
}
