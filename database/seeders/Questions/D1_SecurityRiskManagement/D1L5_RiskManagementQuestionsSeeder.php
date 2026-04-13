<?php

namespace Database\Seeders\Questions\D1_SecurityRiskManagement;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L5_RiskManagementQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D1L5 Risk Management Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Risk Definitions - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'In risk management, the formula for calculating risk is:',
                'options' => [
                    'Risk = Threat + Vulnerability',
                    'Risk = Impact ÷ Probability',
                    'Risk = Probability × Impact',
                    'Risk = Asset × Threat',
                ],
                'correct_options' => ['Risk = Probability × Impact'],
                'justifications' => [
                    'Incorrect. This adds components rather than calculating risk magnitude.',
                    'Incorrect. Division would reduce risk as probability increases, which is illogical.',
                    'Correct! Risk is calculated by multiplying the probability (likelihood) of an event by its potential impact.',
                    'Incorrect. This formula doesn\'t account for likelihood of occurrence.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Risk Foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['ISO 31000', 'NIST SP 800-30'],
                    'tags' => ['risk-calculation', 'fundamentals'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Components - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following is **NOT** a component of risk?',
                'options' => [
                    'Threat',
                    'Vulnerability',
                    'Control',
                    'Asset',
                ],
                'correct_options' => ['Control'],
                'justifications' => [
                    'Incorrect. Threats are sources of danger that can exploit vulnerabilities.',
                    'Incorrect. Vulnerabilities are weaknesses that can be exploited.',
                    'Correct! Controls are measures to reduce risk, not components of risk itself. Risk components are threat, vulnerability, and asset.',
                    'Incorrect. Assets are what we\'re trying to protect and are central to risk.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Risk Foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Management Fundamentals'],
                    'tags' => ['risk-components', 'terminology'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Appetite vs Tolerance - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization states: "We accept up to $1M in annual losses from cyber incidents." This statement represents:',
                'options' => [
                    'Risk avoidance',
                    'Risk appetite',
                    'Risk assessment',
                    'Risk mitigation',
                ],
                'correct_options' => ['Risk appetite'],
                'justifications' => [
                    'Incorrect. Risk avoidance means not engaging in risky activities at all.',
                    'Correct! Risk appetite is the amount of risk an organization is willing to accept in pursuit of its objectives.',
                    'Incorrect. Risk assessment is the process of identifying and analyzing risks.',
                    'Incorrect. Risk mitigation involves taking actions to reduce risk.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['ISO 31000', 'Risk Appetite Frameworks'],
                    'tags' => ['risk-appetite', 'risk-tolerance'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Threat Modeling - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A development team is using STRIDE threat modeling. The "R" in STRIDE stands for:',
                'options' => [
                    'Risk',
                    'Repudiation',
                    'Reconnaissance',
                    'Remediation',
                ],
                'correct_options' => ['Repudiation'],
                'justifications' => [
                    'Incorrect. STRIDE doesn\'t include Risk as a threat category.',
                    'Correct! In STRIDE, R stands for Repudiation - the ability to deny performing an action.',
                    'Incorrect. Reconnaissance is not part of the STRIDE model.',
                    'Incorrect. Remediation is a response, not a threat type.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Microsoft STRIDE', 'Threat Modeling'],
                    'tags' => ['stride', 'threat-modeling'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Assessment Types - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security team assigns dollar values to assets and calculates potential losses in monetary terms. This approach represents:',
                'options' => [
                    'Qualitative risk assessment',
                    'Quantitative risk assessment',
                    'Hybrid risk assessment',
                    'Threat assessment',
                ],
                'correct_options' => ['Quantitative risk assessment'],
                'justifications' => [
                    'Incorrect. Qualitative assessments use descriptive scales like high/medium/low.',
                    'Correct! Quantitative risk assessment uses numerical and monetary values to calculate risk.',
                    'Incorrect. This is purely quantitative, not a hybrid approach.',
                    'Incorrect. Threat assessment focuses on threats, not monetary impact.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['NIST SP 800-30', 'Risk Assessment Methods'],
                    'tags' => ['quantitative-risk', 'risk-assessment'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // ALE Calculation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A server worth $10,000 has a 25% chance of failing each year. The Annual Loss Expectancy (ALE) is:',
                'options' => [
                    '$250',
                    '$2,500',
                    '$10,000',
                    '$40,000',
                ],
                'correct_options' => ['$2,500'],
                'justifications' => [
                    'Incorrect. This would be 2.5% probability, not 25%.',
                    'Correct! ALE = SLE × ARO = $10,000 × 0.25 = $2,500 per year.',
                    'Incorrect. This is the Single Loss Expectancy, not annualized.',
                    'Incorrect. This incorrectly multiplies instead of using probability.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Quantitative Risk Analysis'],
                    'tags' => ['ale', 'quantitative-analysis'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Response Options - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company decides to purchase cyber insurance to cover potential data breach costs. This risk response strategy is:',
                'options' => [
                    'Risk avoidance',
                    'Risk mitigation',
                    'Risk transfer',
                    'Risk acceptance',
                ],
                'correct_options' => ['Risk transfer'],
                'justifications' => [
                    'Incorrect. Avoidance would mean not engaging in activities that could lead to breaches.',
                    'Incorrect. Mitigation would involve implementing controls to reduce breach likelihood or impact.',
                    'Correct! Insurance transfers financial risk to another party (the insurer).',
                    'Incorrect. Acceptance would mean bearing the risk without insurance.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Response Strategies'],
                    'tags' => ['risk-transfer', 'insurance'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Avoidance - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following scenarios **BEST** illustrates risk avoidance?',
                'options' => [
                    'Purchasing an insurance policy for a valuable asset',
                    'Taking no action against the risk',
                    'Implementing the most cost-effective control',
                    'Eliminating the activity or process that creates the risk',
                ],
                'correct_options' => ['Eliminating the activity or process that creates the risk'],
                'justifications' => [
                    'Incorrect. Insurance is risk transfer, not avoidance - the risk still exists but financial impact is transferred.',
                    'Incorrect. Taking no action is risk acceptance, not avoidance.',
                    'Incorrect. Implementing controls is risk mitigation, which reduces but does not eliminate the risk.',
                    'Correct! Risk avoidance means completely eliminating the risk by not engaging in the activity that creates it.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Response Strategies', 'ISO 31000'],
                    'tags' => ['risk-avoidance', 'risk-response', 'risk-strategies'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                    'example_scenario' => 'Not storing credit card data to avoid PCI compliance risk is risk avoidance',
                ]),
                'status' => 'draft',
            ],

            // Residual Risk - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'After implementing firewalls, IDS, and security training, some risk remains. This remaining risk is called:',
                'options' => [
                    'Inherent risk',
                    'Control risk',
                    'Residual risk',
                    'Secondary risk',
                ],
                'correct_options' => ['Residual risk'],
                'justifications' => [
                    'Incorrect. Inherent risk exists before any controls are applied.',
                    'Incorrect. Control risk is the risk that controls will fail.',
                    'Correct! Residual risk is the risk remaining after controls have been implemented.',
                    'Incorrect. Secondary risk arises from risk response actions.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Management Concepts'],
                    'tags' => ['residual-risk', 'risk-types'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Register - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A risk register should **PRIMARILY** be used to:',
                'options' => [
                    'Calculate insurance premiums',
                    'Track identified risks and their treatment plans',
                    'Store security incident details',
                    'Document security policies',
                ],
                'correct_options' => ['Track identified risks and their treatment plans'],
                'justifications' => [
                    'Incorrect. Insurance calculations use risk data but aren\'t the register\'s primary purpose.',
                    'Correct! A risk register documents identified risks, their analysis, and planned responses.',
                    'Incorrect. Incident details belong in an incident log, not risk register.',
                    'Incorrect. Policies are documented separately from the risk register.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Monitoring Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['ISO 31000', 'Risk Documentation'],
                    'tags' => ['risk-register', 'risk-tracking'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // KRI vs KPI - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization tracks "Number of unpatched critical vulnerabilities." This metric is **BEST** classified as:',
                'options' => [
                    'Key Performance Indicator (KPI)',
                    'Key Risk Indicator (KRI)',
                    'Key Control Indicator (KCI)',
                    'Service Level Agreement (SLA)',
                ],
                'correct_options' => ['Key Risk Indicator (KRI)'],
                'justifications' => [
                    'Incorrect. KPIs measure performance achievement, not risk levels.',
                    'Correct! This is a KRI as it indicates the level of risk exposure from unpatched vulnerabilities.',
                    'Incorrect. KCIs measure control effectiveness, not risk exposure.',
                    'Incorrect. SLAs define service expectations, not risk metrics.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Risk Monitoring Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Metrics', 'KRI Framework'],
                    'tags' => ['kri', 'risk-metrics'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Threat Intelligence - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which type of threat intelligence would be **MOST** useful for executive decision-making?',
                'options' => [
                    'Tactical intelligence with IOCs',
                    'Strategic intelligence on threat trends',
                    'Technical intelligence with malware signatures',
                    'Operational intelligence on TTPs',
                ],
                'correct_options' => ['Strategic intelligence on threat trends'],
                'justifications' => [
                    'Incorrect. IOCs are too technical for executive decision-making.',
                    'Correct! Strategic intelligence provides high-level trends and threats suitable for executive strategic decisions.',
                    'Incorrect. Malware signatures are too detailed for executive use.',
                    'Incorrect. TTPs are more suitable for security operations teams.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Threat Intelligence', 'Strategic Planning'],
                    'tags' => ['threat-intelligence', 'strategic-planning'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Heat Map - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'On a risk heat map, a risk appears in the red zone (high impact, high probability). The **MOST** appropriate response is typically:',
                'options' => [
                    'Accept the risk as business necessity',
                    'Transfer the risk through insurance only',
                    'Implement immediate mitigation controls',
                    'Monitor the risk quarterly',
                ],
                'correct_options' => ['Implement immediate mitigation controls'],
                'justifications' => [
                    'Incorrect. High impact/high probability risks are usually unacceptable.',
                    'Incorrect. Insurance alone is insufficient for critical risks.',
                    'Correct! Red zone risks require immediate action to reduce either probability or impact.',
                    'Incorrect. High/high risks need immediate action, not just monitoring.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Heat Maps', 'Risk Prioritization'],
                    'tags' => ['risk-heat-map', 'risk-prioritization'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Supply Chain Risk - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A critical vendor experiences a security breach. Under supply chain risk management, the **FIRST** action should be:',
                'options' => [
                    'Terminate the vendor contract immediately',
                    'Assess impact on your organization\'s data and operations',
                    'Notify your cyber insurance carrier',
                    'Implement additional controls on your side',
                ],
                'correct_options' => ['Assess impact on your organization\'s data and operations'],
                'justifications' => [
                    'Incorrect. Immediate termination may worsen the situation and violate contracts.',
                    'Correct! First assess the impact to understand what data/systems are affected and plan appropriate response.',
                    'Incorrect. Insurance notification comes after understanding the impact.',
                    'Incorrect. Controls should be based on the impact assessment, not implemented blindly.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Supply Chain Risk Management',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Supply Chain Risk', 'Third-Party Risk'],
                    'tags' => ['supply-chain', 'vendor-risk'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Aggregation - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Multiple low-probability risks when combined create a much higher overall risk. This phenomenon is called:',
                'options' => [
                    'Risk multiplication',
                    'Risk aggregation',
                    'Risk cascade',
                    'Risk amplification',
                ],
                'correct_options' => ['Risk aggregation'],
                'justifications' => [
                    'Incorrect. Multiplication implies a mathematical operation, not the concept.',
                    'Correct! Risk aggregation occurs when multiple small risks combine to create significant cumulative risk.',
                    'Incorrect. Cascade refers to risks triggering other risks sequentially.',
                    'Incorrect. Amplification suggests increasing a single risk, not combining multiple.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Aggregation', 'Cumulative Risk'],
                    'tags' => ['risk-aggregation', 'cumulative-risk'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Threat Modeling Approaches - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'For a new cloud-native application, which threat modeling approach would be **MOST** appropriate?',
                'options' => [
                    'OCTAVE focused on organizational risk',
                    'PASTA incorporating business objectives',
                    'Attack trees for specific vulnerabilities',
                    'DREAD for ranking threats',
                ],
                'correct_options' => ['PASTA incorporating business objectives'],
                'justifications' => [
                    'Incorrect. OCTAVE is better for organizational assessments, not application design.',
                    'Correct! PASTA (Process for Attack Simulation and Threat Analysis) aligns technical threats with business objectives, ideal for new applications.',
                    'Incorrect. Attack trees are useful but don\'t provide comprehensive methodology.',
                    'Incorrect. DREAD is deprecated and focuses on ranking, not identification.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['PASTA', 'Threat Modeling Methods'],
                    'tags' => ['pasta', 'threat-modeling', 'cloud-native'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Velocity - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A ransomware attack can encrypt systems in minutes, while data exfiltration might take weeks to impact the business. This time-to-impact difference represents:',
                'options' => [
                    'Risk tolerance',
                    'Risk velocity',
                    'Risk duration',
                    'Risk frequency',
                ],
                'correct_options' => ['Risk velocity'],
                'justifications' => [
                    'Incorrect. Tolerance is about acceptable risk levels, not speed of impact.',
                    'Correct! Risk velocity measures how quickly a risk event impacts the organization after occurring.',
                    'Incorrect. Duration refers to how long the impact lasts, not speed of onset.',
                    'Incorrect. Frequency is how often a risk occurs, not its speed.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Velocity', 'Dynamic Risk Assessment'],
                    'tags' => ['risk-velocity', 'risk-dynamics'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Monte Carlo Simulation - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A CISO uses Monte Carlo simulation for risk analysis. This technique is **MOST** valuable for:',
                'options' => [
                    'Calculating exact risk values',
                    'Modeling uncertainty and probability distributions',
                    'Eliminating qualitative assessments',
                    'Replacing expert judgment',
                ],
                'correct_options' => ['Modeling uncertainty and probability distributions'],
                'justifications' => [
                    'Incorrect. Monte Carlo provides ranges and probabilities, not exact values.',
                    'Correct! Monte Carlo simulation models complex scenarios with multiple variables and uncertainties to show probability distributions.',
                    'Incorrect. It complements but doesn\'t eliminate qualitative methods.',
                    'Incorrect. Expert judgment is still needed to define parameters and interpret results.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Monte Carlo Analysis', 'Quantitative Risk'],
                    'tags' => ['monte-carlo', 'simulation', 'quantitative'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Bow-Tie Analysis - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'In bow-tie risk analysis, the left side of the diagram represents:',
                'options' => [
                    'Consequences and impacts',
                    'Preventive controls and causes',
                    'Recovery controls',
                    'Risk acceptance criteria',
                ],
                'correct_options' => ['Preventive controls and causes'],
                'justifications' => [
                    'Incorrect. Consequences appear on the right side of the bow-tie.',
                    'Correct! The left side shows potential causes and preventive controls that could stop the risk event.',
                    'Incorrect. Recovery controls appear on the right with consequences.',
                    'Incorrect. Acceptance criteria aren\'t part of the bow-tie structure.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Bow-Tie Analysis', 'Risk Visualization'],
                    'tags' => ['bow-tie', 'risk-analysis'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Scenario Planning - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company develops multiple "what-if" scenarios for potential cyber attacks. This risk management technique is **MOST** useful for:',
                'options' => [
                    'Calculating precise risk values',
                    'Preparing for high-uncertainty situations',
                    'Replacing formal risk assessments',
                    'Determining insurance premiums',
                ],
                'correct_options' => ['Preparing for high-uncertainty situations'],
                'justifications' => [
                    'Incorrect. Scenario planning deals with possibilities, not precise calculations.',
                    'Correct! Scenario planning helps organizations prepare for various possible futures, especially useful for high-uncertainty risks.',
                    'Incorrect. It complements but doesn\'t replace formal assessments.',
                    'Incorrect. Insurance uses actuarial data, not scenario planning.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Scenario Planning', 'Strategic Risk Management'],
                    'tags' => ['scenario-planning', 'uncertainty'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Control Effectiveness - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A control reduces the likelihood of a risk from 80% to 20%. The control effectiveness is:',
                'options' => [
                    '20%',
                    '60%',
                    '75%',
                    '80%',
                ],
                'correct_options' => ['75%'],
                'justifications' => [
                    'Incorrect. This is the residual risk, not effectiveness.',
                    'Incorrect. This is the absolute reduction, not the percentage effectiveness.',
                    'Correct! Control effectiveness = (80-20)/80 = 60/80 = 75% reduction in risk.',
                    'Incorrect. This is the original risk level.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Control Effectiveness', 'Risk Metrics'],
                    'tags' => ['control-effectiveness', 'risk-reduction'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Third-Party Risk - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When assessing third-party risk, which factor is **MOST** critical to evaluate?',
                'options' => [
                    'The vendor\'s revenue size',
                    'The vendor\'s access to your sensitive data',
                    'The vendor\'s years in business',
                    'The vendor\'s client list',
                ],
                'correct_options' => ['The vendor\'s access to your sensitive data'],
                'justifications' => [
                    'Incorrect. Revenue doesn\'t directly correlate with security risk.',
                    'Correct! The level of access to sensitive data determines the potential impact of a vendor compromise.',
                    'Incorrect. Longevity doesn\'t guarantee security.',
                    'Incorrect. Other clients don\'t determine your risk exposure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Supply Chain Risk Management',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Third-Party Risk', 'Vendor Assessment'],
                    'tags' => ['third-party-risk', 'vendor-management'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Correlation - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization discovers that their backup systems use the same cloud provider as their primary systems. This represents:',
                'options' => [
                    'Risk diversification',
                    'Risk correlation',
                    'Risk mitigation',
                    'Risk avoidance',
                ],
                'correct_options' => ['Risk correlation'],
                'justifications' => [
                    'Incorrect. This is the opposite - it concentrates risk.',
                    'Correct! Risk correlation occurs when multiple risks share common dependencies, potentially failing together.',
                    'Incorrect. This actually increases risk rather than mitigating it.',
                    'Incorrect. The risk is still present and concentrated.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Correlation', 'Systemic Risk'],
                    'tags' => ['risk-correlation', 'dependency-risk'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Emerging Risk - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Quantum computing threatens current encryption. This is classified as what type of risk?',
                'options' => [
                    'Current operational risk',
                    'Emerging strategic risk',
                    'Residual risk',
                    'Inherent risk',
                ],
                'correct_options' => ['Emerging strategic risk'],
                'justifications' => [
                    'Incorrect. Quantum computing isn\'t yet operationally viable for breaking encryption.',
                    'Correct! This is an emerging risk that could strategically impact cryptographic security in the future.',
                    'Incorrect. Residual risk remains after controls; this is a future threat.',
                    'Incorrect. Inherent risk exists now; quantum threat is emerging.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Risk Monitoring Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Emerging Risks', 'Quantum Computing'],
                    'tags' => ['emerging-risk', 'quantum-computing'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Communication - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When presenting cyber risk to the board of directors, the **MOST** effective approach is:',
                'options' => [
                    'Technical details of all vulnerabilities',
                    'Business impact and financial exposure',
                    'Detailed attack methodologies',
                    'Security tool specifications',
                ],
                'correct_options' => ['Business impact and financial exposure'],
                'justifications' => [
                    'Incorrect. Technical details are too granular for board-level discussions.',
                    'Correct! Boards need to understand risk in business and financial terms to make strategic decisions.',
                    'Incorrect. Attack methods are too technical for board oversight.',
                    'Incorrect. Tool specifications are operational, not strategic.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Monitoring Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Communication', 'Board Reporting'],
                    'tags' => ['risk-communication', 'board-reporting'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // FAIR Model - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'In the FAIR (Factor Analysis of Information Risk) model, "Contact Frequency" refers to:',
                'options' => [
                    'How often security teams meet',
                    'How often threat agents attempt to act',
                    'How often risks are reviewed',
                    'How often controls are tested',
                ],
                'correct_options' => ['How often threat agents attempt to act'],
                'justifications' => [
                    'Incorrect. FAIR doesn\'t measure organizational meetings.',
                    'Correct! In FAIR, Contact Frequency measures how often threat agents come into contact with assets.',
                    'Incorrect. Risk review frequency isn\'t part of FAIR taxonomy.',
                    'Incorrect. Control testing isn\'t measured as Contact Frequency.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['FAIR Model', 'Risk Quantification'],
                    'tags' => ['fair-model', 'contact-frequency'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk vs Issue - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The **PRIMARY** difference between a risk and an issue is:',
                'options' => [
                    'Risks are external, issues are internal',
                    'Risks are potential, issues have occurred',
                    'Risks are technical, issues are business',
                    'Risks are documented, issues are not',
                ],
                'correct_options' => ['Risks are potential, issues have occurred'],
                'justifications' => [
                    'Incorrect. Both risks and issues can be internal or external.',
                    'Correct! Risks are potential future events, while issues are current problems that have materialized.',
                    'Incorrect. Both can be technical or business-related.',
                    'Incorrect. Both should be properly documented.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk vs Issue Management'],
                    'tags' => ['risk-issue', 'definitions'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Threat Landscape - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization\'s threat landscape has changed due to remote work adoption. The **MOST** important risk management response is:',
                'options' => [
                    'Prohibit all remote work',
                    'Reassess risks and update controls',
                    'Increase insurance coverage',
                    'Maintain existing controls',
                ],
                'correct_options' => ['Reassess risks and update controls'],
                'justifications' => [
                    'Incorrect. This is often impractical and doesn\'t address the new reality.',
                    'Correct! Changed threat landscapes require reassessment of risks and updating controls to address new vulnerabilities.',
                    'Incorrect. Insurance alone doesn\'t address the changed risk profile.',
                    'Incorrect. Existing controls may be inadequate for the new environment.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Threat Landscape', 'Remote Work Security'],
                    'tags' => ['threat-landscape', 'remote-work'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Capacity - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Risk capacity differs from risk appetite in that capacity represents:',
                'options' => [
                    'Willingness to take risk',
                    'Maximum risk the organization can absorb',
                    'Current risk exposure',
                    'Risk tolerance levels',
                ],
                'correct_options' => ['Maximum risk the organization can absorb'],
                'justifications' => [
                    'Incorrect. Willingness is appetite, not capacity.',
                    'Correct! Risk capacity is the maximum risk an organization can absorb without threatening its survival.',
                    'Incorrect. Current exposure is risk profile, not capacity.',
                    'Incorrect. Tolerance is the variation from appetite, not capacity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Risk Foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Capacity', 'Risk Framework'],
                    'tags' => ['risk-capacity', 'risk-appetite'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cyber Kill Chain - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'According to the Cyber Kill Chain, preventing adversaries at which stage is **MOST** cost-effective?',
                'options' => [
                    'Actions on Objectives',
                    'Reconnaissance',
                    'Command and Control',
                    'Exploitation',
                ],
                'correct_options' => ['Reconnaissance'],
                'justifications' => [
                    'Incorrect. This is the final stage where damage is done - most expensive to stop.',
                    'Correct! Stopping adversaries during reconnaissance is most cost-effective as they haven\'t penetrated defenses yet.',
                    'Incorrect. C2 means they\'re already inside - more costly to remediate.',
                    'Incorrect. Exploitation means initial compromise has occurred.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Cyber Kill Chain', 'Threat Prevention'],
                    'tags' => ['kill-chain', 'cost-effectiveness'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Treatment Plan - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A risk treatment plan should include all of the following **EXCEPT**:',
                'options' => [
                    'Implementation timeline',
                    'Resource requirements',
                    'Success metrics',
                    'Competitor risk analysis',
                ],
                'correct_options' => ['Competitor risk analysis'],
                'justifications' => [
                    'Incorrect. Timeline is essential for planning and tracking.',
                    'Incorrect. Resource requirements ensure feasibility.',
                    'Incorrect. Success metrics measure effectiveness.',
                    'Correct! Competitor analysis isn\'t part of internal risk treatment planning.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Treatment', 'Risk Planning'],
                    'tags' => ['risk-treatment', 'planning'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Supply Chain Mapping - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company discovers its critical vendor subcontracts to a firm in a high-risk country. This highlights the importance of:',
                'options' => [
                    'First-tier vendor assessment only',
                    'Comprehensive supply chain mapping',
                    'Avoiding all international vendors',
                    'Cyber insurance coverage',
                ],
                'correct_options' => ['Comprehensive supply chain mapping'],
                'justifications' => [
                    'Incorrect. First-tier only assessment misses sub-contractor risks.',
                    'Correct! Comprehensive supply chain mapping reveals nth-tier dependencies and hidden risks.',
                    'Incorrect. This is often impractical and may not eliminate risk.',
                    'Incorrect. Insurance doesn\'t address the underlying supply chain risk.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Supply Chain Risk Management',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Supply Chain Mapping', 'Fourth-Party Risk'],
                    'tags' => ['supply-chain', 'fourth-party-risk'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Black Swan Events - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'For "black swan" cyber events (extremely rare but catastrophic), the **MOST** appropriate risk strategy is:',
                'options' => [
                    'Detailed quantitative analysis',
                    'Ignore due to low probability',
                    'Resilience and response planning',
                    'Transfer all risk through insurance',
                ],
                'correct_options' => ['Resilience and response planning'],
                'justifications' => [
                    'Incorrect. Quantitative analysis struggles with rare events lacking historical data.',
                    'Incorrect. Low probability doesn\'t justify ignoring catastrophic impact.',
                    'Correct! For black swan events, building resilience and response capabilities is more effective than prediction.',
                    'Incorrect. Insurance may not cover true black swan events or be insufficient.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Black Swan Theory', 'Catastrophic Risk'],
                    'tags' => ['black-swan', 'resilience'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Interdependencies - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A data center failure would impact multiple business services. This type of risk relationship is called:',
                'options' => [
                    'Risk correlation',
                    'Common mode failure',
                    'Risk cascading',
                    'Risk divergence',
                ],
                'correct_options' => ['Common mode failure'],
                'justifications' => [
                    'Incorrect. Correlation implies risks move together, not single point failure.',
                    'Correct! Common mode failure occurs when one component failure affects multiple dependent systems.',
                    'Incorrect. Cascading implies sequential failures, not simultaneous.',
                    'Incorrect. Divergence isn\'t a recognized risk relationship term.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Dependencies', 'Common Mode Failure'],
                    'tags' => ['common-mode-failure', 'dependencies'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Culture - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'To improve risk culture, an organization should **PRIMARILY** focus on:',
                'options' => [
                    'Punishing all risk-taking behavior',
                    'Tone at the top and accountability',
                    'Detailed risk policies only',
                    'Outsourcing risk management',
                ],
                'correct_options' => ['Tone at the top and accountability'],
                'justifications' => [
                    'Incorrect. This creates fear and hidden risks, not healthy culture.',
                    'Correct! Leadership commitment and clear accountability are fundamental to positive risk culture.',
                    'Incorrect. Policies without leadership support and accountability are ineffective.',
                    'Incorrect. Risk culture must be internal; it can\'t be outsourced.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Monitoring Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Culture', 'Organizational Behavior'],
                    'tags' => ['risk-culture', 'tone-at-top'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Threat Actor Motivation - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Understanding threat actor motivation is **MOST** important for:',
                'options' => [
                    'Calculating insurance premiums',
                    'Predicting likely targets and methods',
                    'Compliance reporting',
                    'Budget allocation',
                ],
                'correct_options' => ['Predicting likely targets and methods'],
                'justifications' => [
                    'Incorrect. Insurance uses actuarial data, not threat motivations.',
                    'Correct! Understanding motivations helps predict what assets they\'ll target and methods they\'ll use.',
                    'Incorrect. Compliance focuses on requirements, not threat actors.',
                    'Incorrect. Budgets consider multiple factors beyond motivations.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Threat Actor Analysis', 'Threat Intelligence'],
                    'tags' => ['threat-actors', 'motivation'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Management Goal - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'The primary goal of risk management is to:',
                'options' => [
                    'Eliminate all risks',
                    'Reduce risk to an acceptable level',
                    'Transfer all risks to insurance',
                    'Ignore risks below a certain threshold',
                ],
                'correct_options' => ['Reduce risk to an acceptable level'],
                'justifications' => [
                    'Incorrect. Complete risk elimination is impossible and impractical.',
                    'Correct! Risk management aims to reduce risks to levels acceptable to the organization.',
                    'Incorrect. Not all risks can or should be transferred.',
                    'Incorrect. All risks should be considered, even if accepted.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Risk Foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Management Fundamentals'],
                    'tags' => ['risk-management-goals', 'fundamentals'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Assessment First Step - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the first step in the risk assessment process?',
                'options' => [
                    'Calculate risk values',
                    'Identify assets',
                    'Implement controls',
                    'Purchase insurance',
                ],
                'correct_options' => ['Identify assets'],
                'justifications' => [
                    'Incorrect. Cannot calculate risk without knowing what to protect.',
                    'Correct! Asset identification is the first step - you must know what you\'re protecting.',
                    'Incorrect. Controls come after risk assessment.',
                    'Incorrect. Insurance is a risk treatment option, not an assessment step.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Assessment Process'],
                    'tags' => ['risk-assessment', 'process'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Components Relationship - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which statement best describes the relationship between vulnerability, threat, and risk?',
                'options' => [
                    'Risk exists when a threat can exploit a vulnerability',
                    'Vulnerabilities create threats which become risks',
                    'Threats and vulnerabilities are the same as risks',
                    'Risk is unrelated to threats and vulnerabilities',
                ],
                'correct_options' => ['Risk exists when a threat can exploit a vulnerability'],
                'justifications' => [
                    'Correct! Risk materializes when threats can exploit vulnerabilities in assets.',
                    'Incorrect. Vulnerabilities don\'t create threats; they exist independently.',
                    'Incorrect. They are components of risk, not risk itself.',
                    'Incorrect. Risk is directly related to both threats and vulnerabilities.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Components'],
                    'tags' => ['risk-components', 'relationships'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // OCTAVE Framework - Medium (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'The OCTAVE risk assessment methodology focuses primarily on:',
                'options' => [
                    'Technical vulnerabilities only',
                    'Operational and organizational risk',
                    'Financial risk calculation',
                    'Compliance requirements',
                ],
                'correct_options' => ['Operational and organizational risk'],
                'justifications' => [
                    'Incorrect. OCTAVE is broader than just technical aspects.',
                    'Correct! OCTAVE (Operationally Critical Threat, Asset, and Vulnerability Evaluation) focuses on organizational risk.',
                    'Incorrect. OCTAVE is qualitative, not financial.',
                    'Incorrect. It\'s risk-focused, not compliance-focused.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['OCTAVE Methodology'],
                    'tags' => ['octave', 'risk-frameworks'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // ISO 31000 Framework - Medium (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'ISO 31000 is best described as:',
                'options' => [
                    'A technical security standard',
                    'A general risk management framework',
                    'A compliance checklist',
                    'A vulnerability assessment tool',
                ],
                'correct_options' => ['A general risk management framework'],
                'justifications' => [
                    'Incorrect. ISO 31000 is not specific to technical security.',
                    'Correct! ISO 31000 provides principles and guidelines for risk management across all domains.',
                    'Incorrect. It\'s a framework, not a compliance checklist.',
                    'Incorrect. It\'s a management framework, not a technical tool.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['ISO 31000'],
                    'tags' => ['iso-31000', 'frameworks'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // NIST RMF Framework - Medium (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'NIST SP 800-37 (Risk Management Framework) was specifically designed for:',
                'options' => [
                    'International corporations',
                    'Federal information systems',
                    'Healthcare organizations',
                    'Financial institutions',
                ],
                'correct_options' => ['Federal information systems'],
                'justifications' => [
                    'Incorrect. While applicable broadly, it was designed for federal use.',
                    'Correct! NIST RMF was specifically created for U.S. federal information systems.',
                    'Incorrect. Healthcare has specific frameworks like HIPAA.',
                    'Incorrect. Financial institutions have specific regulations.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['NIST SP 800-37', 'RMF'],
                    'tags' => ['nist-rmf', 'federal-systems'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Transfer Example - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Purchasing cyber insurance is an example of which risk response strategy?',
                'options' => [
                    'Risk mitigation',
                    'Risk avoidance',
                    'Risk transfer',
                    'Risk acceptance',
                ],
                'correct_options' => ['Risk transfer'],
                'justifications' => [
                    'Incorrect. Mitigation reduces risk through controls.',
                    'Incorrect. Avoidance means not engaging in risky activity.',
                    'Correct! Insurance transfers financial risk to another party.',
                    'Incorrect. Acceptance means bearing the risk yourself.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Response Strategies'],
                    'tags' => ['risk-transfer', 'insurance'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Avoidance Decision - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company decides not to implement online banking due to security concerns. This represents:',
                'options' => [
                    'Risk mitigation',
                    'Risk transfer',
                    'Risk avoidance',
                    'Risk acceptance',
                ],
                'correct_options' => ['Risk avoidance'],
                'justifications' => [
                    'Incorrect. Mitigation would implement controls, not avoid the service.',
                    'Incorrect. Transfer would shift risk, not eliminate the activity.',
                    'Correct! Risk avoidance eliminates risk by not engaging in the risky activity.',
                    'Incorrect. Acceptance would proceed despite the risk.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Response Strategies'],
                    'tags' => ['risk-avoidance', 'decision-making'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Inherent vs Residual Risk - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The difference between inherent risk and residual risk is:',
                'options' => [
                    'Inherent risk is after controls, residual is before',
                    'Inherent risk is before controls, residual is after',
                    'They are the same thing',
                    'Inherent risk is external, residual is internal',
                ],
                'correct_options' => ['Inherent risk is before controls, residual is after'],
                'justifications' => [
                    'Incorrect. This reverses the definitions.',
                    'Correct! Inherent risk exists before controls; residual risk remains after controls.',
                    'Incorrect. They represent different stages of risk.',
                    'Incorrect. Both can be internal or external.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Types'],
                    'tags' => ['inherent-risk', 'residual-risk'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Register Contents - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'A Risk Register should contain all of the following EXCEPT:',
                'options' => [
                    'Risk description',
                    'Risk owner',
                    'Employee salaries',
                    'Mitigation strategies',
                ],
                'correct_options' => ['Employee salaries'],
                'justifications' => [
                    'Incorrect. Risk description is essential.',
                    'Incorrect. Risk ownership is crucial for accountability.',
                    'Correct! Employee salaries are not relevant to risk documentation.',
                    'Incorrect. Mitigation strategies are key components.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Risk Monitoring Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Register'],
                    'tags' => ['risk-register', 'documentation'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Deterrent Control Example - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following is an example of a deterrent control?',
                'options' => [
                    'Firewall rules',
                    'Security cameras with visible signage',
                    'Encryption',
                    'Intrusion detection system',
                ],
                'correct_options' => ['Security cameras with visible signage'],
                'justifications' => [
                    'Incorrect. Firewalls are preventive controls.',
                    'Correct! Visible security cameras deter potential attackers from attempting malicious acts.',
                    'Incorrect. Encryption is a preventive control.',
                    'Incorrect. IDS is a detective control.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Security Controls'],
                    'tags' => ['deterrent-controls', 'control-types'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Directive Control Function - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does a directive control work?',
                'options' => [
                    'By detecting violations after they occur',
                    'By guiding behavior through policies and procedures',
                    'By preventing access to resources',
                    'By fixing problems after detection',
                ],
                'correct_options' => ['By guiding behavior through policies and procedures'],
                'justifications' => [
                    'Incorrect. Detection is a detective control function.',
                    'Correct! Directive controls guide behavior through policies, procedures, and training.',
                    'Incorrect. Prevention is a preventive control function.',
                    'Incorrect. Fixing problems is a corrective control function.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Control Types'],
                    'tags' => ['directive-controls', 'control-functions'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Compensating Control Purpose - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the purpose of a compensating control?',
                'options' => [
                    'To enhance existing controls',
                    'To replace a primary control that cannot be implemented',
                    'To detect control failures',
                    'To punish security violations',
                ],
                'correct_options' => ['To replace a primary control that cannot be implemented'],
                'justifications' => [
                    'Incorrect. Enhancement is not compensation.',
                    'Correct! Compensating controls provide alternative protection when primary controls are not feasible.',
                    'Incorrect. Detection is a different control function.',
                    'Incorrect. Punishment is not a control purpose.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Compensating Controls'],
                    'tags' => ['compensating-controls', 'control-alternatives'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Residual Risk After Controls - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A system has an inherent risk of HIGH. After implementing security controls, the risk is reduced to MEDIUM. The MEDIUM risk represents:',
                'options' => [
                    'Transferred risk',
                    'Inherent risk',
                    'Residual risk',
                    'Secondary risk',
                ],
                'correct_options' => ['Residual risk'],
                'justifications' => [
                    'Incorrect. The risk wasn\'t transferred to another party.',
                    'Incorrect. Inherent risk was HIGH before controls.',
                    'Correct! Residual risk is what remains after implementing controls (MEDIUM in this case).',
                    'Incorrect. Secondary risks arise from risk treatments.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Residual Risk'],
                    'tags' => ['residual-risk', 'risk-reduction'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // ALE Calculation Example - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A data center fire would cause $500,000 in damages and has a 10% chance of occurring annually. What is the ALE (Annual Loss Expectancy)?',
                'options' => [
                    '$5,000',
                    '$50,000',
                    '$500,000',
                    '$5,000,000',
                ],
                'correct_options' => ['$50,000'],
                'justifications' => [
                    'Incorrect. Calculation error: this would be 1% probability.',
                    'Correct! ALE = SLE × ARO = $500,000 × 0.10 = $50,000.',
                    'Incorrect. This is the SLE (Single Loss Expectancy), not ALE.',
                    'Incorrect. This multiplies by 10 instead of 0.10.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Quantitative Risk Analysis'],
                    'tags' => ['ale-calculation', 'quantitative-risk'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SLE Calculation - Hard (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'An asset worth $10,000 would suffer 25% damage in a flood. What is the Single Loss Expectancy (SLE)?',
                'options' => [
                    '$250',
                    '$2,500',
                    '$7,500',
                    '$10,000',
                ],
                'correct_options' => ['$2,500'],
                'justifications' => [
                    'Incorrect. This would be 2.5% damage.',
                    'Correct! SLE = Asset Value × Exposure Factor = $10,000 × 0.25 = $2,500.',
                    'Incorrect. This is the remaining value, not the loss.',
                    'Incorrect. This assumes total loss (100% exposure factor).',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Quantitative Risk Analysis', 'SLE'],
                    'tags' => ['sle-calculation', 'exposure-factor'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Monte Carlo Application - Hard (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Monte Carlo simulation in risk assessment is used to:',
                'options' => [
                    'Calculate exact risk values',
                    'Model multiple scenarios with probability distributions',
                    'Eliminate uncertainty',
                    'Replace risk assessments',
                ],
                'correct_options' => ['Model multiple scenarios with probability distributions'],
                'justifications' => [
                    'Incorrect. Monte Carlo provides ranges, not exact values.',
                    'Correct! Monte Carlo runs thousands of scenarios to model probability distributions of outcomes.',
                    'Incorrect. It models uncertainty, doesn\'t eliminate it.',
                    'Incorrect. It\'s a tool within risk assessment, not a replacement.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Monte Carlo Simulation'],
                    'tags' => ['monte-carlo', 'risk-modeling'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Appetite vs Tolerance Statement - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which statement about risk appetite and risk tolerance is CORRECT?',
                'options' => [
                    'Risk appetite is the maximum risk; tolerance is what we accept',
                    'Risk appetite is what we accept; tolerance is the variation we allow',
                    'They mean the same thing',
                    'Risk tolerance is always higher than risk appetite',
                ],
                'correct_options' => ['Risk appetite is what we accept; tolerance is the variation we allow'],
                'justifications' => [
                    'Incorrect. This confuses appetite with capacity.',
                    'Correct! Risk appetite is the amount of risk willing to accept; tolerance is acceptable variation from appetite.',
                    'Incorrect. They are related but distinct concepts.',
                    'Incorrect. Tolerance is variation around appetite, not necessarily higher.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Risk Foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Appetite and Tolerance'],
                    'tags' => ['risk-appetite', 'risk-tolerance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Management Process Order - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The objective risk management goal is to ensure risk is:',
                'options' => [
                    'Completely eliminated',
                    'Reduced to an acceptable level',
                    'Transferred to third parties',
                    'Ignored if minor',
                ],
                'correct_options' => ['Reduced to an acceptable level'],
                'justifications' => [
                    'Incorrect. Complete elimination is unrealistic and often impossible.',
                    'Correct! The goal is to reduce risk to levels the organization can accept based on risk appetite.',
                    'Incorrect. Not all risks can or should be transferred.',
                    'Incorrect. Even minor risks should be documented and monitored.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Management Objectives'],
                    'tags' => ['risk-objectives', 'acceptable-risk'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Assessment Initial Step - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'The initial step of a comprehensive risk assessment involves:',
                'options' => [
                    'Calculating risk scores',
                    'Identifying and valuing assets',
                    'Selecting controls',
                    'Reporting to management',
                ],
                'correct_options' => ['Identifying and valuing assets'],
                'justifications' => [
                    'Incorrect. Cannot calculate without knowing what assets to assess.',
                    'Correct! You must first identify what needs protection and its value before assessing risks.',
                    'Incorrect. Control selection comes after risk assessment.',
                    'Incorrect. Reporting follows the assessment process.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Assessment Steps'],
                    'tags' => ['risk-assessment', 'asset-identification'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Elements Relationship - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Select the correct relationship among risk elements:',
                'options' => [
                    'Risk = Threat × Vulnerability × Asset Value',
                    'Risk = Threat + Vulnerability + Impact',
                    'Risk = Asset - Controls',
                    'Risk = Vulnerability ÷ Threat',
                ],
                'correct_options' => ['Risk = Threat × Vulnerability × Asset Value'],
                'justifications' => [
                    'Correct! Risk exists when threats can exploit vulnerabilities in valuable assets.',
                    'Incorrect. Risk is multiplicative, not additive.',
                    'Incorrect. This doesn\'t capture the threat-vulnerability relationship.',
                    'Incorrect. Division doesn\'t represent the proper relationship.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Formula'],
                    'tags' => ['risk-formula', 'risk-elements'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // OCTAVE Focus - Medium (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'The OCTAVE risk assessment framework focuses on operational risk from an:',
                'options' => [
                    'Technical perspective only',
                    'Organizational perspective',
                    'Financial perspective',
                    'Regulatory perspective',
                ],
                'correct_options' => ['Organizational perspective'],
                'justifications' => [
                    'Incorrect. OCTAVE considers more than technical aspects.',
                    'Correct! OCTAVE takes an organizational view of operational risk and security practices.',
                    'Incorrect. It\'s not primarily financial-focused.',
                    'Incorrect. It\'s risk-focused, not compliance-focused.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['OCTAVE Framework'],
                    'tags' => ['octave', 'organizational-risk'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // ISO 31000 Recognition - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'ISO 31000 is internationally recognized as a framework for:',
                'options' => [
                    'Information security management',
                    'Risk management across all domains',
                    'Quality management',
                    'Environmental management',
                ],
                'correct_options' => ['Risk management across all domains'],
                'justifications' => [
                    'Incorrect. That\'s ISO 27001/27002.',
                    'Correct! ISO 31000 is a comprehensive risk management standard applicable to any domain.',
                    'Incorrect. That\'s ISO 9001.',
                    'Incorrect. That\'s ISO 14001.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['ISO Standards'],
                    'tags' => ['iso-31000', 'standards'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Avoidance Example - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization decides not to process credit cards to avoid PCI compliance requirements. This is:',
                'options' => [
                    'Risk mitigation',
                    'Risk avoidance',
                    'Risk transfer',
                    'Risk acceptance',
                ],
                'correct_options' => ['Risk avoidance'],
                'justifications' => [
                    'Incorrect. Mitigation would involve implementing PCI controls.',
                    'Correct! By not processing cards, they avoid the associated risks entirely.',
                    'Incorrect. They\'re not shifting the risk to another party.',
                    'Incorrect. They\'re not accepting the risk of non-compliance.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Avoidance'],
                    'tags' => ['risk-avoidance', 'pci-compliance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Transfer Method - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Cyber insurance is an example of risk:',
                'options' => [
                    'Elimination',
                    'Transfer',
                    'Reduction',
                    'Avoidance',
                ],
                'correct_options' => ['Transfer'],
                'justifications' => [
                    'Incorrect. Insurance doesn\'t eliminate the risk.',
                    'Correct! Insurance transfers financial consequences to the insurer.',
                    'Incorrect. Insurance doesn\'t reduce the likelihood or impact.',
                    'Incorrect. The activity still occurs with insurance.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Transfer'],
                    'tags' => ['cyber-insurance', 'risk-transfer'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Inherent and Residual Risk Difference - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What distinguishes inherent risk from residual risk?',
                'options' => [
                    'Inherent risk considers controls; residual does not',
                    'Inherent risk is before controls; residual is after controls',
                    'They are identical concepts',
                    'Residual risk is always higher',
                ],
                'correct_options' => ['Inherent risk is before controls; residual is after controls'],
                'justifications' => [
                    'Incorrect. This is backward.',
                    'Correct! Inherent risk exists naturally; residual remains after control implementation.',
                    'Incorrect. They represent different risk states.',
                    'Incorrect. Controls should reduce risk, making residual lower.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk States'],
                    'tags' => ['inherent-risk', 'residual-risk'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Register Elements - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Essential elements that should be documented in a Risk Register include:',
                'options' => [
                    'Risk ID, description, owner, and treatment plan',
                    'Only high-priority risks',
                    'Technical details only',
                    'Historical risks only',
                ],
                'correct_options' => ['Risk ID, description, owner, and treatment plan'],
                'justifications' => [
                    'Correct! These are core elements for tracking and managing risks effectively.',
                    'Incorrect. All identified risks should be registered.',
                    'Incorrect. Business context is also important.',
                    'Incorrect. Current and emerging risks must be included.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Risk Monitoring Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Register Components'],
                    'tags' => ['risk-register', 'risk-documentation'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Deterrent Control Identification - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following is a deterrent control?',
                'options' => [
                    'Data encryption',
                    'Warning banners',
                    'Access logs',
                    'Backup systems',
                ],
                'correct_options' => ['Warning banners'],
                'justifications' => [
                    'Incorrect. Encryption is preventive.',
                    'Correct! Warning banners deter by informing of consequences.',
                    'Incorrect. Logs are detective controls.',
                    'Incorrect. Backups are corrective/recovery controls.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Control Types'],
                    'tags' => ['deterrent-controls', 'warning-banners'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Directive Control Working - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Directive controls work primarily by:',
                'options' => [
                    'Physically preventing actions',
                    'Guiding desired behaviors',
                    'Detecting violations',
                    'Punishing non-compliance',
                ],
                'correct_options' => ['Guiding desired behaviors'],
                'justifications' => [
                    'Incorrect. That\'s preventive control.',
                    'Correct! Directive controls guide through policies, procedures, and training.',
                    'Incorrect. That\'s detective control.',
                    'Incorrect. That\'s not a primary control function.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Directive Controls'],
                    'tags' => ['directive-controls', 'behavior-guidance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Compensating Control Scenario - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A legacy system cannot support multi-factor authentication. Implementing additional monitoring and restricted network access is a:',
                'options' => [
                    'Primary control',
                    'Compensating control',
                    'Corrective control',
                    'Preventive control',
                ],
                'correct_options' => ['Compensating control'],
                'justifications' => [
                    'Incorrect. MFA would be the primary control.',
                    'Correct! These controls compensate for the inability to implement MFA.',
                    'Incorrect. They\'re not correcting after an incident.',
                    'Incorrect. They\'re alternatives, not the primary prevention.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Compensating Controls'],
                    'tags' => ['compensating-controls', 'legacy-systems'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Residual Risk Level - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'After implementing controls, a risk level drops from Critical to Low. The organization should:',
                'options' => [
                    'Remove all controls since risk is now low',
                    'Accept and monitor the residual risk',
                    'Implement more controls to eliminate it',
                    'Transfer the remaining risk',
                ],
                'correct_options' => ['Accept and monitor the residual risk'],
                'justifications' => [
                    'Incorrect. Removing controls would restore high risk.',
                    'Correct! Low residual risk is typically accepted with ongoing monitoring.',
                    'Incorrect. Over-control is costly and may be unnecessary.',
                    'Incorrect. Low risks are usually retained, not transferred.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Residual Risk Management'],
                    'tags' => ['residual-risk', 'risk-acceptance'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // ALE Calculation Practice - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A data breach would cost $200,000 and has a 5% annual probability. The Annual Loss Expectancy is:',
                'options' => [
                    '$1,000',
                    '$10,000',
                    '$40,000',
                    '$200,000',
                ],
                'correct_options' => ['$10,000'],
                'justifications' => [
                    'Incorrect. Calculation error.',
                    'Correct! ALE = SLE × ARO = $200,000 × 0.05 = $10,000.',
                    'Incorrect. This would be 20% probability.',
                    'Incorrect. This is the SLE, not considering probability.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['ALE Calculations'],
                    'tags' => ['ale', 'risk-calculations'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Exposure Factor Calculation - Hard (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'If an asset valued at $50,000 has an SLE of $15,000 for a specific threat, the Exposure Factor is:',
                'options' => [
                    '15%',
                    '30%',
                    '50%',
                    '70%',
                ],
                'correct_options' => ['30%'],
                'justifications' => [
                    'Incorrect. Calculation: 15,000/50,000 = 0.30.',
                    'Correct! EF = SLE/AV = $15,000/$50,000 = 0.30 or 30%.',
                    'Incorrect. This would be $25,000 loss.',
                    'Incorrect. This would be $35,000 loss.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Exposure Factor'],
                    'tags' => ['exposure-factor', 'calculations'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Monte Carlo Purpose - Hard (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Monte Carlo simulation is valuable for risk analysis because it:',
                'options' => [
                    'Guarantees accurate predictions',
                    'Models uncertainty through multiple scenarios',
                    'Eliminates the need for expert input',
                    'Provides single-point estimates',
                ],
                'correct_options' => ['Models uncertainty through multiple scenarios'],
                'justifications' => [
                    'Incorrect. No method guarantees accuracy.',
                    'Correct! Monte Carlo runs many scenarios to show outcome probability distributions.',
                    'Incorrect. Expert input is still needed for parameters.',
                    'Incorrect. It provides ranges and distributions.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Monte Carlo Analysis'],
                    'tags' => ['monte-carlo', 'uncertainty-modeling'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Appetite and Tolerance - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization sets risk appetite at $1M annual loss. Risk tolerance allows 20% deviation. Acceptable risk range is:',
                'options' => [
                    '$0 - $1M',
                    '$800K - $1M',
                    '$800K - $1.2M',
                    '$1M - $1.2M',
                ],
                'correct_options' => ['$800K - $1.2M'],
                'justifications' => [
                    'Incorrect. This ignores tolerance band.',
                    'Incorrect. This only shows lower tolerance.',
                    'Correct! $1M ± 20% = $800K to $1.2M acceptable range.',
                    'Incorrect. This only shows upper tolerance.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Appetite Framework'],
                    'tags' => ['risk-appetite', 'tolerance-calculation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Monitoring Frequency - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'The frequency of risk monitoring should be based **PRIMARILY** on:',
                'options' => [
                    'Annual calendar cycles',
                    'Risk velocity and volatility',
                    'Regulatory requirements only',
                    'Industry standards',
                ],
                'correct_options' => ['Risk velocity and volatility'],
                'justifications' => [
                    'Incorrect. Calendar cycles don\'t reflect risk dynamics.',
                    'Correct! Fast-moving and volatile risks require more frequent monitoring than stable risks.',
                    'Incorrect. Regulations set minimums but shouldn\'t be the only factor.',
                    'Incorrect. Standards provide guidance but should be tailored to specific risks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Monitoring Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Monitoring', 'Dynamic Risk Management'],
                    'tags' => ['risk-monitoring', 'frequency'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Vendor Concentration Risk - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization finds that 60% of its critical services depend on a single cloud provider. This represents:',
                'options' => [
                    'Operational efficiency',
                    'Vendor concentration risk',
                    'Cost optimization',
                    'Technical standardization',
                ],
                'correct_options' => ['Vendor concentration risk'],
                'justifications' => [
                    'Incorrect. While possibly efficient, this creates dangerous dependency.',
                    'Correct! High dependence on a single vendor creates concentration risk if that vendor fails.',
                    'Incorrect. Cost benefits don\'t offset the concentration risk.',
                    'Incorrect. Standardization benefits don\'t justify excessive concentration.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Supply Chain Risk Management',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Concentration Risk', 'Vendor Management'],
                    'tags' => ['concentration-risk', 'cloud-dependency'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk-Based Decision Making - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'When implementing a risk-based decision framework, the **MOST** critical success factor is:',
                'options' => [
                    'Perfect risk quantification',
                    'Eliminating all uncertainties',
                    'Integrating risk considerations into business processes',
                    'Automated risk scoring',
                ],
                'correct_options' => ['Integrating risk considerations into business processes'],
                'justifications' => [
                    'Incorrect. Perfect quantification is impossible and not required.',
                    'Incorrect. Uncertainty is inherent in risk; it can\'t be eliminated.',
                    'Correct! Success requires embedding risk thinking into everyday business decisions and processes.',
                    'Incorrect. Automation helps but isn\'t the critical success factor.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk-Based Decision Making', 'ERM'],
                    'tags' => ['decision-framework', 'risk-integration'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // MITRE ATT&CK - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'The MITRE ATT&CK framework is **MOST** useful for:',
                'options' => [
                    'Calculating risk scores',
                    'Understanding adversary tactics and techniques',
                    'Compliance mapping',
                    'Vulnerability scanning',
                ],
                'correct_options' => ['Understanding adversary tactics and techniques'],
                'justifications' => [
                    'Incorrect. ATT&CK describes behaviors, not risk calculations.',
                    'Correct! MITRE ATT&CK catalogs real-world adversary tactics, techniques, and procedures (TTPs).',
                    'Incorrect. It\'s for threat modeling, not compliance.',
                    'Incorrect. It describes attack methods, not system vulnerabilities.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['MITRE ATT&CK', 'Threat Framework'],
                    'tags' => ['mitre-attack', 'threat-framework'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Threat Model Recognition - Medium (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'In the context of cybersecurity, which of the following is NOT a recognized threat model?',
                'options' => [
                    'ATASM',
                    'PASTA',
                    'DREAD',
                    'FedRAMP',
                ],
                'correct_options' => ['FedRAMP'],
                'justifications' => [
                    'Incorrect. ATASM (Architecture, Threats, Attack Surfaces, and Mitigations) is a recognized threat modeling approach.',
                    'Incorrect. PASTA (Process for Attack Simulation and Threat Analysis) is a recognized threat modeling methodology.',
                    'Incorrect. DREAD (Damage, Reproducibility, Exploitability, Affected Users, and Discoverability) is a recognized threat modeling technique.',
                    'Correct! FedRAMP (Federal Risk and Authorization Management Program) is a government compliance program for cloud services, not a threat model.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Threat Modeling Methodologies'],
                    'tags' => ['threat-models', 'atasm', 'pasta', 'dread', 'fedramp'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // STRIDE Components - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following is not a component of the STRIDE threat model?',
                'options' => [
                    'Disclosure',
                    'Spoofing',
                    'Repudiation',
                    'Tampering',
                ],
                'correct_options' => ['Disclosure'],
                'justifications' => [
                    'Correct! STRIDE includes "Information Disclosure" as a full term, not just "Disclosure". The components are Spoofing, Tampering, Repudiation, Information Disclosure, Denial of Service, and Elevation of Privilege.',
                    'Incorrect. Spoofing is the "S" in STRIDE threat model.',
                    'Incorrect. Repudiation is the "R" in STRIDE threat model.',
                    'Incorrect. Tampering is the "T" in STRIDE threat model.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['STRIDE Threat Model'],
                    'tags' => ['stride', 'threat-components'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Dynamic Risk Assessment - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Unlike traditional periodic assessments, continuous risk assessment provides:',
                'options' => [
                    'Lower costs',
                    'Less frequent reporting',
                    'Real-time risk visibility',
                    'Reduced compliance burden',
                ],
                'correct_options' => ['Real-time risk visibility'],
                'justifications' => [
                    'Incorrect. Continuous assessment typically costs more than periodic.',
                    'Incorrect. It actually increases reporting frequency.',
                    'Correct! Continuous assessment provides real-time visibility into changing risk levels.',
                    'Incorrect. Compliance requirements remain the same.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Risk Monitoring Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Continuous Risk Assessment', 'Real-time Risk'],
                    'tags' => ['continuous-assessment', 'real-time'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Aggregation Tools - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When multiple business units report risks differently, the **BEST** approach is to:',
                'options' => [
                    'Let each unit maintain their own system',
                    'Implement a common risk taxonomy',
                    'Only track the largest risks',
                    'Outsource risk aggregation',
                ],
                'correct_options' => ['Implement a common risk taxonomy'],
                'justifications' => [
                    'Incorrect. Different systems prevent enterprise risk visibility.',
                    'Correct! A common taxonomy enables consistent risk aggregation and comparison across units.',
                    'Incorrect. This misses important cumulative risks.',
                    'Incorrect. Risk aggregation requires internal context.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Monitoring Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Taxonomy', 'Risk Aggregation'],
                    'tags' => ['risk-taxonomy', 'standardization'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cyber Risk Quantification - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A CISO needs to justify a $5M security investment. The **MOST** defensible approach is:',
                'options' => [
                    'Industry benchmark spending',
                    'Risk reduction value analysis',
                    'Vendor recommendations',
                    'Compliance requirements',
                ],
                'correct_options' => ['Risk reduction value analysis'],
                'justifications' => [
                    'Incorrect. Benchmarks don\'t reflect your specific risk profile.',
                    'Correct! Demonstrating how the investment reduces risk in monetary terms provides clear business justification.',
                    'Incorrect. Vendors have inherent bias in recommendations.',
                    'Incorrect. Compliance alone rarely justifies large investments.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Quantification', 'ROI Analysis'],
                    'tags' => ['risk-quantification', 'investment-justification'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Threat Hunting vs Threat Modeling - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The **PRIMARY** difference between threat hunting and threat modeling is:',
                'options' => [
                    'Hunting is reactive, modeling is proactive',
                    'Hunting is proactive searching, modeling is theoretical analysis',
                    'Hunting uses tools, modeling uses frameworks',
                    'There is no difference',
                ],
                'correct_options' => ['Hunting is proactive searching, modeling is theoretical analysis'],
                'justifications' => [
                    'Incorrect. Hunting is actually proactive, not reactive.',
                    'Correct! Threat hunting proactively searches for active threats, while modeling theoretically analyzes potential threats.',
                    'Incorrect. Both can use tools and frameworks.',
                    'Incorrect. They are distinct activities with different objectives.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Threat Hunting', 'Threat Modeling'],
                    'tags' => ['threat-hunting', 'comparison'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Supply Chain Resilience - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'To build supply chain resilience against cyber risks, the **MOST** effective strategy is:',
                'options' => [
                    'Single vendor relationships for accountability',
                    'Lowest cost vendor selection',
                    'Diversification and redundancy',
                    'Avoiding all third parties',
                ],
                'correct_options' => ['Diversification and redundancy'],
                'justifications' => [
                    'Incorrect. Single vendor creates single point of failure.',
                    'Incorrect. Low cost often means low security investment.',
                    'Correct! Diversification and redundancy prevent single points of failure in the supply chain.',
                    'Incorrect. Modern business requires third-party relationships.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Supply Chain Risk Management',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Supply Chain Resilience', 'Vendor Diversification'],
                    'tags' => ['supply-chain-resilience', 'diversification'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Threshold - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A risk exceeds the established threshold. The **FIRST** action should be:',
                'options' => [
                    'Immediately implement controls',
                    'Escalate to appropriate management',
                    'Update the risk threshold',
                    'Accept the risk',
                ],
                'correct_options' => ['Escalate to appropriate management'],
                'justifications' => [
                    'Incorrect. Control implementation requires management decision first.',
                    'Correct! Risks exceeding thresholds require management attention for decision-making.',
                    'Incorrect. Thresholds shouldn\'t be changed to accommodate risks.',
                    'Incorrect. Acceptance requires proper authority when thresholds are exceeded.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Monitoring Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Thresholds', 'Risk Escalation'],
                    'tags' => ['risk-threshold', 'escalation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Systemic Risk - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Multiple organizations using the same security vendor experience simultaneous breaches through a supply chain attack. This illustrates:',
                'options' => [
                    'Individual organizational risk',
                    'Systemic risk',
                    'Residual risk',
                    'Transferred risk',
                ],
                'correct_options' => ['Systemic risk'],
                'justifications' => [
                    'Incorrect. This affects multiple organizations, not individual.',
                    'Correct! Systemic risk affects entire systems or markets through shared dependencies.',
                    'Incorrect. This is active exploitation, not leftover risk.',
                    'Incorrect. Risk wasn\'t transferred; it was shared unknowingly.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Supply Chain Risk Management',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Systemic Risk', 'Supply Chain Attacks'],
                    'tags' => ['systemic-risk', 'supply-chain-attack'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Ownership - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Risk ownership should be assigned to:',
                'options' => [
                    'The IT security team always',
                    'The person who can manage and accept the risk',
                    'The most junior team member',
                    'External consultants',
                ],
                'correct_options' => ['The person who can manage and accept the risk'],
                'justifications' => [
                    'Incorrect. Business risks should be owned by business leaders, not IT.',
                    'Correct! Risk owners must have authority to make decisions about risk treatment and acceptance.',
                    'Incorrect. Risk ownership requires appropriate authority.',
                    'Incorrect. Risk ownership must remain internal to the organization.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Risk Foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Ownership', 'Risk Governance'],
                    'tags' => ['risk-ownership', 'governance'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Operational Risk - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A misconfigured firewall rule causes a service outage. This is an example of:',
                'options' => [
                    'Strategic risk',
                    'Operational risk',
                    'Reputational risk',
                    'Financial risk',
                ],
                'correct_options' => ['Operational risk'],
                'justifications' => [
                    'Incorrect. Strategic risks relate to business strategy decisions.',
                    'Correct! Operational risks arise from failed internal processes, people, or systems.',
                    'Incorrect. While reputation may be affected, the root cause is operational.',
                    'Incorrect. Financial impact may result, but the risk type is operational.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Operational Risk', 'Risk Categories'],
                    'tags' => ['operational-risk', 'misconfiguration'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Reporting Metrics - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'For board-level risk reporting, which metric provides the **BEST** business context?',
                'options' => [
                    'Number of vulnerabilities patched',
                    'Value at Risk (VaR) from cyber threats',
                    'Security tool uptime percentage',
                    'Count of security incidents',
                ],
                'correct_options' => ['Value at Risk (VaR) from cyber threats'],
                'justifications' => [
                    'Incorrect. Technical metrics lack business context for boards.',
                    'Correct! VaR translates cyber risk into potential financial impact, meaningful for board decisions.',
                    'Incorrect. Operational metrics don\'t convey business risk.',
                    'Incorrect. Incident counts lack context about business impact.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Risk Monitoring Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Metrics', 'Board Reporting'],
                    'tags' => ['value-at-risk', 'board-metrics'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Emerging Technology Risk - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'When assessing risks of adopting emerging technologies like AI/ML in security operations, the **MOST** important consideration is:',
                'options' => [
                    'Complete risk elimination before adoption',
                    'Waiting for industry standards',
                    'Balancing innovation benefits with controllable risks',
                    'Avoiding the technology entirely',
                ],
                'correct_options' => ['Balancing innovation benefits with controllable risks'],
                'justifications' => [
                    'Incorrect. Emerging tech always carries some risk; elimination is impossible.',
                    'Incorrect. Waiting for standards means missing competitive advantages.',
                    'Correct! Successful adoption requires balancing innovation benefits against risks with appropriate controls.',
                    'Incorrect. Avoidance may result in competitive disadvantage.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Emerging Technology Risk', 'Innovation Risk'],
                    'tags' => ['emerging-tech', 'ai-ml-risk'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Compensating Controls - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When a primary control cannot be implemented, compensating controls should:',
                'options' => [
                    'Provide equivalent risk reduction',
                    'Be less expensive than primary controls',
                    'Be temporary solutions only',
                    'Exceed primary control effectiveness',
                ],
                'correct_options' => ['Provide equivalent risk reduction'],
                'justifications' => [
                    'Correct! Compensating controls must provide similar risk reduction as the primary control they replace.',
                    'Incorrect. Cost isn\'t the primary factor; effectiveness is.',
                    'Incorrect. Compensating controls can be permanent solutions.',
                    'Incorrect. They need to be equivalent, not necessarily exceed.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Compensating Controls', 'Risk Mitigation'],
                    'tags' => ['compensating-controls', 'risk-mitigation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Communication Failure - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Technical teams report "critical vulnerabilities" while executives hear "everything is critical." This communication failure **MOST LIKELY** results from:',
                'options' => [
                    'Executive ignorance',
                    'Lack of risk contextualization',
                    'Technical team incompetence',
                    'Too few meetings',
                ],
                'correct_options' => ['Lack of risk contextualization'],
                'justifications' => [
                    'Incorrect. This assumes fault rather than communication issues.',
                    'Correct! Without business context and prioritization, all technical risks seem equally critical.',
                    'Incorrect. This is a communication issue, not competence.',
                    'Incorrect. Meeting frequency doesn\'t solve contextualization.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Risk Monitoring Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Communication', 'Stakeholder Management'],
                    'tags' => ['risk-communication', 'contextualization'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Fourth-Party Risk - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Fourth-party risk refers to:',
                'options' => [
                    'Risks from your direct vendors',
                    'Risks from your vendors\' vendors',
                    'Internal employee risks',
                    'Customer-related risks',
                ],
                'correct_options' => ['Risks from your vendors\' vendors'],
                'justifications' => [
                    'Incorrect. Direct vendors are third-party risks.',
                    'Correct! Fourth-party risks come from your vendors\' subcontractors and suppliers.',
                    'Incorrect. Employees are first-party (internal) risks.',
                    'Incorrect. Customers aren\'t typically categorized in party risk models.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Supply Chain Risk Management',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Fourth-Party Risk', 'Supply Chain'],
                    'tags' => ['fourth-party', 'definitions'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Treatment Effectiveness - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Six months after implementing risk treatments, the residual risk is higher than expected. The **BEST** next step is:',
                'options' => [
                    'Accept the higher risk',
                    'Implement more controls immediately',
                    'Analyze why treatments were less effective',
                    'Change the risk measurement method',
                ],
                'correct_options' => ['Analyze why treatments were less effective'],
                'justifications' => [
                    'Incorrect. Acceptance should follow analysis, not precede it.',
                    'Incorrect. More controls without understanding the problem wastes resources.',
                    'Correct! Understanding why treatments underperformed enables effective adjustments.',
                    'Incorrect. Changing measurement to show lower risk doesn\'t address the actual risk.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Risk Monitoring Reporting',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Control Effectiveness', 'Risk Monitoring'],
                    'tags' => ['treatment-effectiveness', 'residual-risk'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zero Day Risk - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'For zero-day vulnerability risks, the **MOST** effective strategy is:',
                'options' => [
                    'Patch management',
                    'Defense in depth',
                    'Vulnerability scanning',
                    'Penetration testing',
                ],
                'correct_options' => ['Defense in depth'],
                'justifications' => [
                    'Incorrect. No patches exist for zero-days by definition.',
                    'Correct! Multiple layers of defense can mitigate unknown vulnerabilities even without specific patches.',
                    'Incorrect. Scanners can\'t detect unknown vulnerabilities.',
                    'Incorrect. Pen testing might miss zero-days.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Zero-Day Risk', 'Defense in Depth'],
                    'tags' => ['zero-day', 'defense-strategies'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Geopolitical Risk - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A multinational company faces increasing cyber risks due to geopolitical tensions. The **MOST** appropriate risk strategy involves:',
                'options' => [
                    'Withdrawing from affected regions',
                    'Ignoring political factors in risk assessment',
                    'Developing region-specific resilience plans',
                    'Relying solely on cyber insurance',
                ],
                'correct_options' => ['Developing region-specific resilience plans'],
                'justifications' => [
                    'Incorrect. Withdrawal may not be feasible and doesn\'t address global connectivity.',
                    'Incorrect. Geopolitical factors significantly impact cyber risk.',
                    'Correct! Region-specific resilience plans address varying threat landscapes while maintaining operations.',
                    'Incorrect. Insurance may exclude acts of war or state-sponsored attacks.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Geopolitical Risk', 'Cyber Warfare'],
                    'tags' => ['geopolitical-risk', 'resilience-planning'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Materiality - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In risk management, "materiality" refers to:',
                'options' => [
                    'Physical security concerns',
                    'Risks significant enough to influence decisions',
                    'Material assets only',
                    'Compliance requirements',
                ],
                'correct_options' => ['Risks significant enough to influence decisions'],
                'justifications' => [
                    'Incorrect. Materiality isn\'t limited to physical aspects.',
                    'Correct! Material risks are those significant enough to influence stakeholder decisions or organizational objectives.',
                    'Incorrect. Materiality applies to all risk types, not just physical assets.',
                    'Incorrect. While related, materiality is broader than compliance.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Risk Foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Risk Materiality', 'Risk Significance'],
                    'tags' => ['materiality', 'risk-significance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Insider Threat Risk - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Insider threat risks are particularly challenging because:',
                'options' => [
                    'Insiders already have legitimate access',
                    'Technical controls don\'t work',
                    'They\'re always malicious',
                    'They can\'t be prevented',
                ],
                'correct_options' => ['Insiders already have legitimate access'],
                'justifications' => [
                    'Correct! Insiders have authorized access, making detection of misuse more difficult than external threats.',
                    'Incorrect. Technical controls can help but need different configuration.',
                    'Incorrect. Many insider incidents are accidental, not malicious.',
                    'Incorrect. They can be mitigated through various controls.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Insider Threat', 'Access Risk'],
                    'tags' => ['insider-threat', 'access-control'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Convergence - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Physical security breaches leading to cyber compromises exemplify the need for:',
                'options' => [
                    'Separate risk assessments',
                    'Converged risk management',
                    'Cyber-only focus',
                    'Physical-only focus',
                ],
                'correct_options' => ['Converged risk management'],
                'justifications' => [
                    'Incorrect. Separation misses the interconnections between domains.',
                    'Correct! Converged risk management addresses the interconnections between physical and cyber risks.',
                    'Incorrect. This ignores physical attack vectors to cyber assets.',
                    'Incorrect. This ignores cyber implications of physical access.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Risk Assessment Response',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management',
                    'references' => ['Converged Risk', 'Physical-Cyber Security'],
                    'tags' => ['risk-convergence', 'physical-cyber'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // STRIDE Threat Model Mapping - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following options correctly maps each STRIDE threat category to the security property it violates?',
                'options' => [
                    'S→Authentication, T→Integrity, R→Non-repudiation, I→Confidentiality, D→Availability, E→Authorization',
                    'S→Authentication, T→Availability, R→Non-repudiation, I→Authorization, D→Confidentiality, E→Integrity',
                    'S→Authentication, T→Non-repudiation, R→Integrity, I→Confidentiality, D→Availability, E→Authorization',
                    'S→Authentication, T→Confidentiality, R→Non-repudiation, I→Authorization, D→Integrity, E→Availability',
                ],
                'correct_options' => ['S→Authentication, T→Integrity, R→Non-repudiation, I→Confidentiality, D→Availability, E→Authorization'],
                'justifications' => [
                    'Correct! This maps each STRIDE threat to its corresponding security property: Spoofing violates Authentication (pretending to be someone else), Tampering violates Integrity (modifying data), Repudiation violates Non-repudiation (denying actions), Information Disclosure violates Confidentiality (exposing secrets), Denial of Service violates Availability (preventing access), and Elevation of Privilege violates Authorization (gaining unauthorized permissions).',
                    'Incorrect. This mapping confuses several categories. Tampering affects Integrity (not Availability), Information Disclosure affects Confidentiality (not Authorization), Denial of Service affects Availability (not Confidentiality), and Elevation of Privilege affects Authorization (not Integrity).',
                    'Incorrect. This swaps Tampering and Repudiation. Tampering is about modifying data (Integrity), while Repudiation is about denying actions (Non-repudiation). The rest of the mapping becomes incorrect as a result.',
                    'Incorrect. This incorrectly maps multiple categories. Tampering affects Integrity (not Confidentiality), Information Disclosure affects Confidentiality (not Authorization), and Denial of Service affects Availability (not Integrity).',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Risk Management Concepts',
                    'subdomain' => 'Threat Modeling',
                    'references' => ['STRIDE Model', 'Security Properties', 'Threat Categories'],
                    'tags' => ['stride', 'threat-modeling', 'security-properties', 'mapping'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                    'exam_importance' => 'high',
                    'prerequisite_knowledge' => ['STRIDE acronym', 'Security properties (CIA + AAA)'],
                    'related_concepts' => ['CIA Triad', 'AAA Services', 'Threat Modeling'],
                    'mnemonic' => 'STRIDE maps to security properties in order: Auth, Integrity, Non-rep, Confid, Avail, Authz',
                ]),
                'status' => 'draft',
            ],
        ];

        $createdCount = 0;
        DB::beginTransaction();

        try {
            foreach ($questions as $index => $questionData) {
                // Extract topic code for pivot table
                $topicCode = $questionData['topic_code'] ?? null;
                unset($questionData['topic_code']); // Remove before creating question

                // Create the question
                $question = Question::create($questionData);

                // Link to topic via pivot table if topic code provided
                if ($topicCode) {
                    $topic = DB::table('topics')->where('code', $topicCode)->first();
                    if ($topic) {
                        DB::table('question_topic')->insert([
                            'question_id' => $question->id,
                            'topic_id' => $topic->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        $this->command->warn("Topic not found: {$topicCode} for question index {$index}");
                    }
                }

                $createdCount++;
            }

            DB::commit();
            $this->command->info("✅ Seeded {$createdCount} Risk Management questions successfully!");

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Failed to seed questions: '.$e->getMessage());
            throw $e;
        }
    }
}
