<?php

namespace Database\Seeders\Questions\D1_SecurityRiskManagement;

use App\Models\Bloom;
use App\Models\DifficultyLevel;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L3_SecurityGovernanceQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D1L3 Security Governance Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Governance Alignment - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security governance is **PRIMARILY** concerned with:',
                'options' => [
                    'Implementing technical security controls',
                    'Aligning security with business objectives',
                    'Managing security incidents',
                    'Conducting security audits',
                ],
                'correct_options' => ['Aligning security with business objectives'],
                'justifications' => [
                    'Incorrect. Technical implementation is a management function, not governance.',
                    'Correct! Security governance ensures security functions align with and support business strategy, goals, and objectives.',
                    'Incorrect. Incident management is an operational activity, not a governance function.',
                    'Incorrect. While audits support governance, they are not its primary focus.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['ISO 27014', 'COBIT'],
                    'tags' => ['governance', 'business-alignment'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Due Care vs Due Diligence - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company performs security assessments before acquiring another firm. After acquisition, they maintain ongoing security monitoring. This demonstrates:',
                'options' => [
                    'Due diligence followed by due care',
                    'Due care followed by due diligence',
                    'Risk assessment followed by risk management',
                    'Compliance followed by governance',
                ],
                'correct_options' => ['Due diligence followed by due care'],
                'justifications' => [
                    'Correct! Due diligence is the investigation before decisions (pre-acquisition assessment), while due care is ongoing responsible management (post-acquisition monitoring).',
                    'Incorrect. The order is reversed - diligence comes before care.',
                    'Incorrect. While related concepts, the scenario specifically illustrates due diligence and due care.',
                    'Incorrect. These are different concepts from the legal standards of due diligence and due care.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Legal Standards', 'M&A Security'],
                    'tags' => ['due-care', 'due-diligence', 'legal-concepts'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Business Strategy Alignment - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A retail company is expanding into e-commerce. The CISO proposes significant security investments. How should this be positioned to executive management?',
                'options' => [
                    'As mandatory compliance requirements',
                    'As enabling secure business growth and customer trust',
                    'As protection against all cyber threats',
                    'As industry best practice implementation',
                ],
                'correct_options' => ['As enabling secure business growth and customer trust'],
                'justifications' => [
                    'Incorrect. Compliance alone rarely justifies investment without business value.',
                    'Correct! Aligning security with business objectives (growth, customer trust) demonstrates how security enables the e-commerce strategy.',
                    'Incorrect. Promising complete protection is unrealistic and focuses on threats rather than business value.',
                    'Incorrect. Best practices without business context don\'t resonate with executives.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Business-Aligned Security'],
                    'tags' => ['business-alignment', 'executive-communication', 'strategy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Organizational Roles - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'In security governance, the Board of Directors is **PRIMARILY** responsible for:',
                'options' => [
                    'Implementing security controls',
                    'Providing oversight and setting risk appetite',
                    'Managing daily security operations',
                    'Conducting security assessments',
                ],
                'correct_options' => ['Providing oversight and setting risk appetite'],
                'justifications' => [
                    'Incorrect. Implementation is a management responsibility, not board-level.',
                    'Correct! The board provides governance oversight, sets organizational risk appetite, and ensures accountability.',
                    'Incorrect. Daily operations are handled by security management and staff.',
                    'Incorrect. Assessments are operational activities, not board responsibilities.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Corporate Governance', 'Board Responsibilities'],
                    'tags' => ['board-governance', 'roles-responsibilities', 'oversight'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // RACI Matrix - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'In a RACI matrix for security policy approval, the CISO is "Responsible," the Board is "Accountable," Legal is "Consulted," and staff are "Informed." Who has ultimate authority?',
                'options' => [
                    'The CISO as the responsible party',
                    'The Board as the accountable party',
                    'Legal as the consulted party',
                    'All parties share equal authority',
                ],
                'correct_options' => ['The Board as the accountable party'],
                'justifications' => [
                    'Incorrect. Responsible means doing the work, not having final authority.',
                    'Correct! In RACI, "Accountable" means ultimate authority and decision-making power. Only one party can be accountable.',
                    'Incorrect. Consulted parties provide input but don\'t have decision authority.',
                    'Incorrect. RACI specifically designates one accountable party with final authority.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['RACI Matrix', 'Organizational Design'],
                    'tags' => ['raci-matrix', 'accountability', 'organizational-structure'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Control Frameworks - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A multinational corporation operates in the US (requiring SOX compliance), EU (GDPR), and processes credit cards (PCI DSS). Which framework would **BEST** help integrate these requirements?',
                'options' => [
                    'Implement each framework separately',
                    'Use ISO 27001 as an overarching framework',
                    'Focus only on the strictest requirement',
                    'Create a custom framework combining all three',
                ],
                'correct_options' => ['Use ISO 27001 as an overarching framework'],
                'justifications' => [
                    'Incorrect. Separate implementations create redundancy and gaps between frameworks.',
                    'Correct! ISO 27001 provides a comprehensive management system that can incorporate specific requirements from SOX, GDPR, and PCI DSS.',
                    'Incorrect. Each regulation has unique requirements that must be addressed.',
                    'Incorrect. Custom frameworks lack recognition and may miss critical controls.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['ISO 27001', 'Framework Integration'],
                    'tags' => ['frameworks', 'compliance', 'integration'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy Hierarchy - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which document type provides specific mandatory actions that must be taken to comply with policy?',
                'options' => [
                    'Guidelines',
                    'Standards',
                    'Procedures',
                    'Baselines',
                ],
                'correct_options' => ['Standards'],
                'justifications' => [
                    'Incorrect. Guidelines are recommended practices, not mandatory requirements.',
                    'Correct! Standards specify mandatory requirements that support policy implementation.',
                    'Incorrect. Procedures describe how to perform tasks, not what must be done.',
                    'Incorrect. Baselines are minimum security configurations, not policy requirements.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Hierarchy', 'Documentation Standards'],
                    'tags' => ['policy-hierarchy', 'standards', 'documentation'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy Development Process - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A new security policy has been written but employees continue following old practices. What is the **MOST** likely missing step?',
                'options' => [
                    'Executive approval of the policy',
                    'Technical implementation of controls',
                    'Communication and training on the policy',
                    'Punishment for non-compliance',
                ],
                'correct_options' => ['Communication and training on the policy'],
                'justifications' => [
                    'Incorrect. Approval is necessary but doesn\'t ensure adoption.',
                    'Incorrect. Technical controls support but don\'t replace policy awareness.',
                    'Correct! Effective policy implementation requires communication, training, and awareness to change behavior.',
                    'Incorrect. Punishment without awareness and training is ineffective and unfair.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Implementation', 'Change Management'],
                    'tags' => ['policy-implementation', 'training', 'awareness'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Governance Committee - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security steering committee has representatives from IT, Legal, HR, and Finance, but security initiatives still fail. What is the **MOST** critical missing element?',
                'options' => [
                    'Technical security expertise',
                    'Executive business leadership',
                    'External advisory members',
                    'Risk management representation',
                ],
                'correct_options' => ['Executive business leadership'],
                'justifications' => [
                    'Incorrect. Technical expertise without business authority cannot drive change.',
                    'Correct! Executive business leadership provides authority, resources, and strategic alignment necessary for initiative success.',
                    'Incorrect. External advisors add value but cannot provide internal authority.',
                    'Incorrect. Risk management is important but business leadership is critical for execution.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Governance Committees', 'Organizational Effectiveness'],
                    'tags' => ['steering-committee', 'leadership', 'governance-structure'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Merger & Acquisition Security - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Your company is acquiring a competitor with incompatible security frameworks. As CISO, what governance approach would you recommend for integration?',
                'options' => [
                    'Immediately enforce your company\'s framework on the acquired company',
                    'Maintain separate frameworks indefinitely',
                    'Develop a transition plan with risk-based prioritization',
                    'Adopt the acquired company\'s framework if more mature',
                ],
                'correct_options' => ['Develop a transition plan with risk-based prioritization'],
                'justifications' => [
                    'Incorrect. Immediate enforcement disrupts operations and may miss critical controls.',
                    'Incorrect. Separate frameworks create inefficiency and governance challenges.',
                    'Correct! A phased transition plan prioritizing high-risk areas allows systematic integration while maintaining security and operations.',
                    'Incorrect. Framework selection should be based on combined business needs, not just maturity.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['M&A Security', 'Integration Planning'],
                    'tags' => ['mergers-acquisitions', 'integration', 'governance-strategy'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Governance Metrics - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which metric would **BEST** demonstrate effective security governance to the board?',
                'options' => [
                    'Number of security incidents detected',
                    'Percentage of systems patched on time',
                    'Risk reduction aligned with business objectives',
                    'Security budget utilization rate',
                ],
                'correct_options' => ['Risk reduction aligned with business objectives'],
                'justifications' => [
                    'Incorrect. Incident counts don\'t show governance effectiveness or business impact.',
                    'Incorrect. Patching metrics are operational, not governance-level measures.',
                    'Correct! Demonstrating risk reduction tied to business objectives shows governance is effectively aligning security with business needs.',
                    'Incorrect. Budget utilization doesn\'t indicate effectiveness or value delivery.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Security Metrics', 'Board Reporting'],
                    'tags' => ['metrics', 'board-reporting', 'effectiveness'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy Lifecycle - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'How often should security policies typically be reviewed?',
                'options' => [
                    'Only when incidents occur',
                    'Annually or when significant changes occur',
                    'Every five years',
                    'Monthly',
                ],
                'correct_options' => ['Annually or when significant changes occur'],
                'justifications' => [
                    'Incorrect. Reactive review only after incidents misses proactive improvements.',
                    'Correct! Annual reviews ensure currency, with additional reviews triggered by significant business or threat changes.',
                    'Incorrect. Five years is too long given the pace of change in technology and threats.',
                    'Incorrect. Monthly reviews are excessive and impractical for policy-level documents.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Management', 'Best Practices'],
                    'tags' => ['policy-lifecycle', 'review-cycle', 'maintenance'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Governance vs Management - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'The security team implements a new firewall without board approval. The board questions this decision. This situation illustrates:',
                'options' => [
                    'Proper separation of governance and management',
                    'Governance overreach into operations',
                    'Management exceeding delegated authority',
                    'Effective security decision-making',
                ],
                'correct_options' => ['Proper separation of governance and management'],
                'justifications' => [
                    'Correct! Firewall implementation is a management decision within operational authority; the board provides oversight but shouldn\'t approve operational decisions.',
                    'Incorrect. Board questioning is appropriate oversight, not overreach.',
                    'Incorrect. Technical implementations are within management\'s delegated authority.',
                    'Incorrect. The situation shows governance-management tension, not effectiveness.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Governance vs Management', 'Authority Delegation'],
                    'tags' => ['governance-management', 'authority', 'separation-of-duties'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Exception Management - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A critical legacy system cannot meet the new password policy requirements. What governance process should be followed?',
                'options' => [
                    'Ignore the policy for this system',
                    'Immediately decommission the system',
                    'Document a risk-based exception with compensating controls',
                    'Change the policy to accommodate the system',
                ],
                'correct_options' => ['Document a risk-based exception with compensating controls'],
                'justifications' => [
                    'Incorrect. Ignoring policies undermines governance and compliance.',
                    'Incorrect. Business needs may require the system despite limitations.',
                    'Correct! Formal exception processes with risk assessment and compensating controls maintain governance while addressing business needs.',
                    'Incorrect. Weakening policies for exceptions compromises overall security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Exception Management', 'Risk-Based Decisions'],
                    'tags' => ['exception-handling', 'compensating-controls', 'risk-management'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Three Lines of Defense - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'In the "Three Lines of Defense" model, internal audit represents which line?',
                'options' => [
                    'First line - operational management',
                    'Second line - risk and compliance',
                    'Third line - independent assurance',
                    'Not part of the three lines model',
                ],
                'correct_options' => ['Third line - independent assurance'],
                'justifications' => [
                    'Incorrect. First line is operational management who own and manage risks.',
                    'Incorrect. Second line includes risk management and compliance functions.',
                    'Correct! Internal audit provides independent assurance as the third line of defense.',
                    'Incorrect. Internal audit is explicitly the third line in this model.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Three Lines of Defense', 'IIA Standards'],
                    'tags' => ['three-lines-defense', 'audit', 'assurance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Accountability vs Responsibility - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A data breach occurs due to an unpatched server. The system administrator failed to apply patches, but the CISO is held accountable. This demonstrates:',
                'options' => [
                    'Unfair blame assignment',
                    'The difference between accountability and responsibility',
                    'Poor organizational structure',
                    'Lack of clear roles',
                ],
                'correct_options' => ['The difference between accountability and responsibility'],
                'justifications' => [
                    'Incorrect. This reflects proper accountability structures in organizations.',
                    'Correct! Responsibility (doing the work) can be delegated, but accountability (answering for outcomes) remains with leadership.',
                    'Incorrect. This is standard organizational accountability structure.',
                    'Incorrect. The roles are clear; this shows proper accountability assignment.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Accountability Models', 'Leadership Responsibility'],
                    'tags' => ['accountability', 'responsibility', 'leadership'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Strategic vs Tactical - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'The board requests a 5-year security strategy while the CISO presents this year\'s project list. This disconnect indicates:',
                'options' => [
                    'The CISO is being practical and realistic',
                    'Misalignment between strategic and tactical planning',
                    'The board doesn\'t understand security',
                    'Appropriate separation of concerns',
                ],
                'correct_options' => ['Misalignment between strategic and tactical planning'],
                'justifications' => [
                    'Incorrect. Governance requires strategic vision beyond current projects.',
                    'Correct! The board seeks strategic direction while the CISO provides tactical execution, showing planning misalignment.',
                    'Incorrect. Strategic planning is an appropriate board concern.',
                    'Incorrect. This shows problematic disconnect, not proper separation.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Strategic Planning', 'Governance Maturity'],
                    'tags' => ['strategic-planning', 'tactical-execution', 'alignment'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy Enforcement - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Despite having comprehensive security policies, an audit reveals widespread non-compliance. The **MOST** effective response is:',
                'options' => [
                    'Rewrite the policies to match current practices',
                    'Implement strict penalties for violations',
                    'Analyze root causes and address systemic issues',
                    'Increase policy training frequency',
                ],
                'correct_options' => ['Analyze root causes and address systemic issues'],
                'justifications' => [
                    'Incorrect. Weakening policies to match bad practices undermines security.',
                    'Incorrect. Penalties without understanding why non-compliance occurs is ineffective.',
                    'Correct! Understanding why policies aren\'t followed (complexity, impracticality, lack of resources) enables effective solutions.',
                    'Incorrect. More training won\'t help if policies are impractical or unsupported.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Compliance', 'Root Cause Analysis'],
                    'tags' => ['policy-enforcement', 'compliance', 'root-cause-analysis'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Governance Maturity - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization has documented procedures, inconsistent implementation, no metrics, and reactive decision-making. Using a capability maturity model, what level are they and what should be the next focus?',
                'options' => [
                    'Level 1 - Focus on documentation',
                    'Level 2 - Focus on consistent implementation',
                    'Level 3 - Focus on optimization',
                    'Level 4 - Focus on innovation',
                ],
                'correct_options' => ['Level 2 - Focus on consistent implementation'],
                'justifications' => [
                    'Incorrect. They have documentation (beyond Level 1) but lack consistency.',
                    'Correct! Level 2 (Repeatable) has documentation but inconsistent implementation. Next focus should be achieving consistent, predictable execution.',
                    'Incorrect. They\'re not ready for optimization without consistent implementation.',
                    'Incorrect. Innovation requires mature, optimized processes they don\'t have.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Capability Maturity Models', 'CMMI'],
                    'tags' => ['maturity-model', 'capability-assessment', 'improvement'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Span of Control - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A CISO has 15 direct reports including SOC analysts, architects, and administrators. This situation likely indicates:',
                'options' => [
                    'Efficient organizational structure',
                    'Excessive span of control',
                    'Appropriate security coverage',
                    'Cost-effective management',
                ],
                'correct_options' => ['Excessive span of control'],
                'justifications' => [
                    'Incorrect. Too many direct reports reduces management effectiveness.',
                    'Correct! A span of control over 7-10 direct reports typically reduces effectiveness, especially with diverse functions.',
                    'Incorrect. Coverage doesn\'t justify ineffective management structure.',
                    'Incorrect. Ineffective management due to excessive span costs more than proper structure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Organizational Design', 'Management Theory'],
                    'tags' => ['span-of-control', 'organizational-structure', 'management'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy vs Procedure - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which statement **BEST** describes the difference between policies and procedures?',
                'options' => [
                    'Policies define "what" and "why"; procedures define "how"',
                    'Policies are optional; procedures are mandatory',
                    'Policies are technical; procedures are administrative',
                    'Policies change frequently; procedures are static',
                ],
                'correct_options' => ['Policies define "what" and "why"; procedures define "how"'],
                'justifications' => [
                    'Correct! Policies establish requirements and rationale while procedures provide step-by-step implementation instructions.',
                    'Incorrect. Both policies and procedures are typically mandatory.',
                    'Incorrect. Both can address technical and administrative topics.',
                    'Incorrect. Policies are typically more stable than procedures.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Hierarchy', 'Documentation Types'],
                    'tags' => ['policy', 'procedure', 'documentation'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Segregation of Duties in Governance - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'The same person serves as CISO and chairs the security audit committee. This violates which governance principle?',
                'options' => [
                    'Least privilege',
                    'Defense in depth',
                    'Segregation of duties',
                    'Due diligence',
                ],
                'correct_options' => ['Segregation of duties'],
                'justifications' => [
                    'Incorrect. This isn\'t about access levels but conflicting roles.',
                    'Incorrect. This is about role conflict, not layered security.',
                    'Correct! Having the CISO chair the audit committee creates conflict of interest, violating segregation of duties in governance.',
                    'Incorrect. This is about structural conflicts, not diligence in duties.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Governance Principles', 'Conflict of Interest'],
                    'tags' => ['segregation-of-duties', 'governance', 'conflict-of-interest'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Business Case Development - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When developing a business case for security investment, which element is **MOST** important for executive approval?',
                'options' => [
                    'Technical specifications of the solution',
                    'Vendor comparisons and pricing',
                    'Risk reduction and business value',
                    'Industry best practices alignment',
                ],
                'correct_options' => ['Risk reduction and business value'],
                'justifications' => [
                    'Incorrect. Executives focus on business outcomes, not technical details.',
                    'Incorrect. While important, this is secondary to business value.',
                    'Correct! Executives approve investments based on risk reduction and business value delivered, not technical merits.',
                    'Incorrect. Best practices support the case but don\'t drive executive decisions.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Business Case Development', 'Executive Communication'],
                    'tags' => ['business-case', 'risk-reduction', 'value-proposition'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Charter Authority - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security charter formally establishes:',
                'options' => [
                    'Technical security requirements',
                    'Authority, scope, and responsibilities',
                    'Incident response procedures',
                    'Security tool configurations',
                ],
                'correct_options' => ['Authority, scope, and responsibilities'],
                'justifications' => [
                    'Incorrect. Charters establish organizational authority, not technical requirements.',
                    'Correct! Security charters formally define the security function\'s authority, scope of responsibilities, and organizational position.',
                    'Incorrect. Procedures are operational documents, not charter content.',
                    'Incorrect. Technical configurations are not charter-level content.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Security Charter', 'Organizational Authority'],
                    'tags' => ['security-charter', 'authority', 'organizational-structure'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Governance During Crisis - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'During a major breach, the incident commander bypasses the change advisory board to implement emergency controls. This action:',
                'options' => [
                    'Violates governance and should be prohibited',
                    'Demonstrates appropriate crisis authority',
                    'Requires board pre-approval',
                    'Shows governance framework failure',
                ],
                'correct_options' => ['Demonstrates appropriate crisis authority'],
                'justifications' => [
                    'Incorrect. Emergency procedures should allow rapid response within defined parameters.',
                    'Correct! Well-designed governance includes emergency authority for crisis situations, with post-incident review and validation.',
                    'Incorrect. Pre-approval defeats the purpose of emergency authority.',
                    'Incorrect. This shows governance working correctly with emergency provisions.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Crisis Management', 'Emergency Authority'],
                    'tags' => ['crisis-management', 'emergency-authority', 'incident-response'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Continuous Improvement - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A governance review reveals policies are outdated, roles are unclear, and metrics are not actionable. Using PDCA cycle, what phase is needed?',
                'options' => [
                    'Plan - redesign the governance framework',
                    'Do - implement new controls',
                    'Check - audit compliance',
                    'Act - optimize processes',
                ],
                'correct_options' => ['Plan - redesign the governance framework'],
                'justifications' => [
                    'Correct! The findings indicate fundamental issues requiring planning phase to redesign governance elements.',
                    'Incorrect. Implementation (Do) requires a plan first.',
                    'Incorrect. Check phase already occurred (the review that found issues).',
                    'Incorrect. Act phase optimizes working processes; these need redesign first.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['PDCA Cycle', 'Continuous Improvement'],
                    'tags' => ['pdca', 'continuous-improvement', 'governance-review'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Stakeholder Management - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security initiatives consistently fail to get business unit support. This **MOST** likely indicates:',
                'options' => [
                    'Business units don\'t understand security',
                    'Insufficient stakeholder engagement in governance',
                    'Technical solutions are inadequate',
                    'Security team lacks authority',
                ],
                'correct_options' => ['Insufficient stakeholder engagement in governance'],
                'justifications' => [
                    'Incorrect. This blame-shifting doesn\'t address the governance issue.',
                    'Correct! Lack of stakeholder engagement in security governance leads to initiatives that don\'t address business needs or gain support.',
                    'Incorrect. Technical adequacy doesn\'t ensure business support.',
                    'Incorrect. Authority without engagement still fails to gain support.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Stakeholder Management', 'Governance Participation'],
                    'tags' => ['stakeholder-engagement', 'governance', 'business-alignment'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy Scope - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'An acceptable use policy should apply to:',
                'options' => [
                    'Only company employees',
                    'Only IT staff members',
                    'All users of company resources',
                    'Only remote workers',
                ],
                'correct_options' => ['All users of company resources'],
                'justifications' => [
                    'Incorrect. Contractors, vendors, and visitors also use company resources.',
                    'Incorrect. Acceptable use applies to all users, not just IT.',
                    'Correct! Acceptable use policies apply to anyone using company resources regardless of employment status.',
                    'Incorrect. On-site workers must also follow acceptable use policies.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Scope', 'Acceptable Use'],
                    'tags' => ['policy-scope', 'acceptable-use', 'coverage'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Governance Framework Selection - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'A global financial services firm needs to comply with SOX, Basel III, and various national regulations. They currently use COBIT. How should they approach framework integration?',
                'options' => [
                    'Replace COBIT with a financial-specific framework',
                    'Implement each regulation as a separate framework',
                    'Map all requirements to COBIT controls and address gaps',
                    'Create a proprietary framework combining all requirements',
                ],
                'correct_options' => ['Map all requirements to COBIT controls and address gaps'],
                'justifications' => [
                    'Incorrect. COBIT is comprehensive and changing frameworks disrupts established processes.',
                    'Incorrect. Multiple frameworks create redundancy and conflicts.',
                    'Correct! COBIT provides a solid foundation; mapping specific regulatory requirements to it and addressing gaps creates integrated compliance.',
                    'Incorrect. Proprietary frameworks lack external validation and increase maintenance burden.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['COBIT', 'Framework Integration', 'Regulatory Compliance'],
                    'tags' => ['framework-integration', 'compliance', 'cobit'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Appetite Communication - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'The board sets risk appetite as "medium" but operational teams don\'t know how to apply this. The **BEST** solution is:',
                'options' => [
                    'Let teams interpret based on experience',
                    'Change to numerical risk scores',
                    'Develop risk tolerance statements with specific examples',
                    'Centralize all risk decisions',
                ],
                'correct_options' => ['Develop risk tolerance statements with specific examples'],
                'justifications' => [
                    'Incorrect. Inconsistent interpretation defeats the purpose of setting appetite.',
                    'Incorrect. Numbers without context don\'t improve understanding.',
                    'Correct! Risk tolerance statements translate appetite into specific, actionable guidance with examples relevant to different business areas.',
                    'Incorrect. Centralizing decisions creates bottlenecks and prevents timely responses.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Risk Appetite', 'Risk Communication'],
                    'tags' => ['risk-appetite', 'risk-tolerance', 'communication'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy Compliance Monitoring - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which approach **BEST** ensures ongoing policy compliance?',
                'options' => [
                    'Annual policy acknowledgment by all staff',
                    'Automated monitoring with exception reporting',
                    'Quarterly compliance audits',
                    'Severe penalties for violations',
                ],
                'correct_options' => ['Automated monitoring with exception reporting'],
                'justifications' => [
                    'Incorrect. Acknowledgment doesn\'t ensure actual compliance.',
                    'Correct! Automated monitoring provides continuous compliance visibility with exception reports focusing attention on violations.',
                    'Incorrect. Quarterly audits leave gaps and are resource-intensive.',
                    'Incorrect. Penalties without monitoring don\'t prevent violations.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Compliance Monitoring', 'Automation'],
                    'tags' => ['compliance-monitoring', 'automation', 'policy-enforcement'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Governance Communication - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security governance decisions should be communicated to:',
                'options' => [
                    'Only senior management',
                    'Only the security team',
                    'All affected stakeholders',
                    'External auditors only',
                ],
                'correct_options' => ['All affected stakeholders'],
                'justifications' => [
                    'Incorrect. Governance affects more than just senior management.',
                    'Incorrect. Security governance impacts the entire organization.',
                    'Correct! Effective governance requires communicating decisions to all affected parties for proper implementation.',
                    'Incorrect. Internal stakeholders need communication for implementation.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Governance Communication', 'Stakeholder Management'],
                    'tags' => ['communication', 'stakeholders', 'governance'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Organizational Culture Impact - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company with a "move fast and break things" culture struggles with security governance. What approach would be **MOST** effective?',
                'options' => [
                    'Impose strict security controls to change the culture',
                    'Integrate security into agile processes as enabler',
                    'Accept higher risk due to culture',
                    'Separate security from development entirely',
                ],
                'correct_options' => ['Integrate security into agile processes as enabler'],
                'justifications' => [
                    'Incorrect. Fighting culture directly typically fails and creates resistance.',
                    'Correct! Integrating security as an enabler of fast, safe delivery aligns with culture while improving security.',
                    'Incorrect. Accepting unnecessary risk violates governance responsibilities.',
                    'Incorrect. Separation creates friction and bypasses, worsening security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['DevSecOps', 'Cultural Alignment'],
                    'tags' => ['organizational-culture', 'devsecops', 'agile-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Board Reporting Frequency - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'How often should the CISO typically report to the board on security governance matters?',
                'options' => [
                    'Only when incidents occur',
                    'Monthly',
                    'Quarterly or as significant events warrant',
                    'Annually',
                ],
                'correct_options' => ['Quarterly or as significant events warrant'],
                'justifications' => [
                    'Incorrect. Regular reporting maintains governance oversight beyond incidents.',
                    'Incorrect. Monthly is typically too frequent for board-level governance.',
                    'Correct! Quarterly provides regular governance updates with additional reporting for significant events or changes.',
                    'Incorrect. Annual reporting is insufficient for effective governance oversight.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Board Governance', 'Reporting Cycles'],
                    'tags' => ['board-reporting', 'governance-cycles', 'ciso-communication'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy Hierarchy Application - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'An employee asks if they can use personal cloud storage for work files. Where should they find this answer?',
                'options' => [
                    'Security policy document',
                    'Acceptable use standard',
                    'Data handling procedures',
                    'Security awareness training',
                ],
                'correct_options' => ['Acceptable use standard'],
                'justifications' => [
                    'Incorrect. Policies provide high-level direction, not specific use cases.',
                    'Correct! Standards provide specific requirements for acceptable use of technology, including personal cloud storage.',
                    'Incorrect. Procedures explain how to handle data, not what\'s acceptable.',
                    'Incorrect. Training explains policies but the authoritative source is the standard.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Hierarchy', 'Standards'],
                    'tags' => ['policy-hierarchy', 'standards', 'acceptable-use'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Governance Effectiveness Metrics - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which combination of metrics **BEST** indicates effective security governance?',
                'options' => [
                    'Low incident count and high patch compliance',
                    'Risk reduction trends and business objective achievement',
                    'Budget utilization and staff certifications',
                    'Audit findings and control implementation',
                ],
                'correct_options' => ['Risk reduction trends and business objective achievement'],
                'justifications' => [
                    'Incorrect. These are operational metrics, not governance effectiveness.',
                    'Correct! Governance effectiveness shows in risk reduction aligned with business objectives, demonstrating strategic value.',
                    'Incorrect. These are input metrics, not governance outcomes.',
                    'Incorrect. These show compliance activity, not governance effectiveness.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Governance Metrics', 'KPIs'],
                    'tags' => ['metrics', 'governance-effectiveness', 'kpis'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Centralized vs Decentralized - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A multinational corporation debates centralizing security governance versus regional autonomy. Which factors should **MOST** influence this decision?',
                'options' => [
                    'Cost efficiency and standardization benefits',
                    'Regional regulations and business operating models',
                    'Security team preferences and expertise',
                    'Industry best practices and peer approaches',
                ],
                'correct_options' => ['Regional regulations and business operating models'],
                'justifications' => [
                    'Incorrect. Cost and standardization are secondary to legal and business needs.',
                    'Correct! Regional regulations may require local governance while business models determine if centralization supports or hinders operations.',
                    'Incorrect. Team preferences shouldn\'t drive governance structure.',
                    'Incorrect. Each organization\'s unique context matters more than peer approaches.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Global Governance', 'Organizational Design'],
                    'tags' => ['centralization', 'global-governance', 'organizational-design'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy Exception Process - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A business unit requests a policy exception for a revenue-generating application. The appropriate process includes all EXCEPT:',
                'options' => [
                    'Risk assessment of the exception',
                    'Compensating controls identification',
                    'Automatic approval due to revenue impact',
                    'Time-bound exception period',
                ],
                'correct_options' => ['Automatic approval due to revenue impact'],
                'justifications' => [
                    'Incorrect. Risk assessment is essential for any exception.',
                    'Incorrect. Compensating controls are required to manage exception risks.',
                    'Correct! Revenue impact alone doesn\'t justify automatic approval; proper risk assessment is always required.',
                    'Incorrect. Exceptions should be time-limited and regularly reviewed.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Exception Management', 'Risk-Based Decisions'],
                    'tags' => ['policy-exceptions', 'risk-assessment', 'process'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Governance in Agile - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization adopting Agile development struggles with traditional security governance gates. The **BEST** adaptation would be:',
                'options' => [
                    'Eliminate governance gates for agility',
                    'Maintain all gates but accelerate reviews',
                    'Embed governance requirements into sprint activities',
                    'Conduct governance reviews post-release',
                ],
                'correct_options' => ['Embed governance requirements into sprint activities'],
                'justifications' => [
                    'Incorrect. Eliminating governance creates unacceptable risks.',
                    'Incorrect. Accelerated traditional gates still create bottlenecks.',
                    'Correct! Embedding governance into sprints maintains oversight while enabling agility through continuous compliance.',
                    'Incorrect. Post-release reviews are too late for effective governance.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Agile Governance', 'DevSecOps'],
                    'tags' => ['agile', 'governance-adaptation', 'continuous-compliance'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Shadow IT Governance - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Discovery of significant shadow IT usage indicates:',
                'options' => [
                    'Employees are violating security policies',
                    'IT governance is not meeting business needs',
                    'Security controls are ineffective',
                    'More enforcement is needed',
                ],
                'correct_options' => ['IT governance is not meeting business needs'],
                'justifications' => [
                    'Incorrect. Shadow IT often indicates unmet needs, not malicious violation.',
                    'Correct! Significant shadow IT typically indicates governance and IT services aren\'t meeting business needs for agility or functionality.',
                    'Incorrect. Controls may be working but driving business to alternatives.',
                    'Incorrect. Enforcement without addressing root causes increases shadow IT.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Shadow IT', 'Governance Effectiveness'],
                    'tags' => ['shadow-it', 'governance-failure', 'business-needs'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Governance vs Compliance - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The **PRIMARY** difference between governance and compliance is:',
                'options' => [
                    'Governance is strategic; compliance is tactical',
                    'Governance is optional; compliance is mandatory',
                    'Governance is internal; compliance is external',
                    'Governance is technical; compliance is legal',
                ],
                'correct_options' => ['Governance is strategic; compliance is tactical'],
                'justifications' => [
                    'Correct! Governance provides strategic direction and oversight while compliance ensures adherence to specific requirements.',
                    'Incorrect. Both are typically mandatory for proper organizational management.',
                    'Incorrect. Both have internal and external aspects.',
                    'Incorrect. Neither is exclusively technical or legal.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Governance vs Compliance', 'Strategic Management'],
                    'tags' => ['governance', 'compliance', 'strategic-tactical'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy Review Triggers - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which event would **NOT** typically trigger an immediate security policy review?',
                'options' => [
                    'Major security breach',
                    'Regulatory change',
                    'Scheduled quarterly review',
                    'Significant organizational restructuring',
                ],
                'correct_options' => ['Scheduled quarterly review'],
                'justifications' => [
                    'Incorrect. Breaches often reveal policy gaps requiring immediate review.',
                    'Incorrect. Regulatory changes require policy updates for compliance.',
                    'Correct! Scheduled reviews are routine, not immediate triggers. The others are events requiring urgent policy review.',
                    'Incorrect. Restructuring changes roles and responsibilities requiring policy updates.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Lifecycle', 'Review Triggers'],
                    'tags' => ['policy-review', 'triggers', 'lifecycle-management'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Information Security Governance - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Information security governance is a subset of:',
                'options' => [
                    'IT governance',
                    'Corporate governance',
                    'Risk management',
                    'Compliance management',
                ],
                'correct_options' => ['Corporate governance'],
                'justifications' => [
                    'Incorrect. Information security governance is broader than just IT.',
                    'Correct! Information security governance is a component of overall corporate governance.',
                    'Incorrect. Risk management is a tool used by governance, not its parent.',
                    'Incorrect. Compliance is an outcome of governance, not its parent.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Corporate Governance', 'ISO 27014'],
                    'tags' => ['corporate-governance', 'information-security', 'hierarchy'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // CISO Reporting Structure - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A CISO reports to the CIO who prioritizes IT efficiency over security. This structure:',
                'options' => [
                    'Is ideal for integrated security',
                    'Creates potential conflicts of interest',
                    'Ensures technical alignment',
                    'Follows best practices',
                ],
                'correct_options' => ['Creates potential conflicts of interest'],
                'justifications' => [
                    'Incorrect. This structure can compromise security independence.',
                    'Correct! When the CISO reports to someone with competing priorities (efficiency vs security), conflicts of interest can compromise security decisions.',
                    'Incorrect. Technical alignment doesn\'t outweigh independence needs.',
                    'Incorrect. Best practice suggests CISO independence from IT operations.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['CISO Reporting', 'Organizational Independence'],
                    'tags' => ['ciso-reporting', 'organizational-structure', 'independence'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Governance Documentation - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which document would typically have the longest review cycle?',
                'options' => [
                    'Security procedures',
                    'Security standards',
                    'Security policies',
                    'Security guidelines',
                ],
                'correct_options' => ['Security policies'],
                'justifications' => [
                    'Incorrect. Procedures change frequently with technology and processes.',
                    'Incorrect. Standards update more frequently than policies.',
                    'Correct! Policies are high-level and strategic, requiring less frequent updates than operational documents.',
                    'Incorrect. Guidelines are recommendations that may update frequently.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Documentation Hierarchy', 'Review Cycles'],
                    'tags' => ['documentation', 'review-cycles', 'policy-hierarchy'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Strategic Alignment Failure - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security investments consistently fail to deliver expected business value despite technical success. As a governance consultant, what fundamental change would you recommend?',
                'options' => [
                    'Increase security budget for better solutions',
                    'Replace the security leadership team',
                    'Restructure security governance to include business stakeholders in planning',
                    'Implement more rigorous project management',
                ],
                'correct_options' => ['Restructure security governance to include business stakeholders in planning'],
                'justifications' => [
                    'Incorrect. Budget increases without alignment won\'t improve value delivery.',
                    'Incorrect. Leadership change without structural change won\'t solve alignment issues.',
                    'Correct! Including business stakeholders in security governance ensures investments align with business needs and value definitions from the start.',
                    'Incorrect. Project management improves execution but doesn\'t fix strategic alignment.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Strategic Alignment', 'Value Delivery'],
                    'tags' => ['strategic-alignment', 'business-value', 'governance-restructuring'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Governance in Cloud - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Moving to cloud services changes security governance by:',
                'options' => [
                    'Eliminating governance responsibilities',
                    'Shifting from control ownership to control assurance',
                    'Reducing governance complexity',
                    'Transferring all risks to providers',
                ],
                'correct_options' => ['Shifting from control ownership to control assurance'],
                'justifications' => [
                    'Incorrect. Cloud increases governance complexity with shared responsibilities.',
                    'Correct! In cloud, governance shifts from owning and operating controls to ensuring providers maintain adequate controls.',
                    'Incorrect. Cloud governance is often more complex due to shared responsibility.',
                    'Incorrect. Organizations retain significant risks and governance responsibilities.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Cloud Governance', 'Shared Responsibility'],
                    'tags' => ['cloud-governance', 'control-assurance', 'shared-responsibility'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy Effectiveness - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security policies exist but incidents still occur from covered scenarios. This **MOST** likely indicates:',
                'options' => [
                    'Policies are too restrictive',
                    'Gap between policy and implementation',
                    'Policies need to be rewritten',
                    'Incidents are unavoidable',
                ],
                'correct_options' => ['Gap between policy and implementation'],
                'justifications' => [
                    'Incorrect. Restrictive policies would prevent activities, not allow incidents.',
                    'Correct! When policies address scenarios but incidents still occur, there\'s typically a gap in implementation, training, or enforcement.',
                    'Incorrect. The policies address the scenarios; the issue is execution.',
                    'Incorrect. Proper implementation of good policies prevents many incidents.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Implementation', 'Gap Analysis'],
                    'tags' => ['policy-effectiveness', 'implementation-gap', 'enforcement'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Governance ROI - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Demonstrating ROI for security governance improvements is challenging because:',
                'options' => [
                    'Governance doesn\'t provide measurable value',
                    'Benefits are primarily risk reduction and prevention',
                    'Costs are too high to justify',
                    'Technical metrics don\'t apply',
                ],
                'correct_options' => ['Benefits are primarily risk reduction and prevention'],
                'justifications' => [
                    'Incorrect. Governance provides value but it\'s hard to measure.',
                    'Correct! Governance ROI is difficult because benefits are often prevented losses and improved decision-making, which are hard to quantify.',
                    'Incorrect. Costs can be justified but benefits are hard to measure.',
                    'Incorrect. The issue is measuring prevention and soft benefits, not technical metrics.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Governance ROI', 'Value Measurement'],
                    'tags' => ['roi', 'governance-value', 'metrics'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Legal Hold Governance - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Legal notifies IT of a litigation hold. From a governance perspective, this requires:',
                'options' => [
                    'IT to decide what data to preserve',
                    'Immediate suspension of data retention policies',
                    'Coordination between legal, IT, and business units',
                    'Automatic backup of all systems',
                ],
                'correct_options' => ['Coordination between legal, IT, and business units'],
                'justifications' => [
                    'Incorrect. Legal determines scope; IT implements preservation.',
                    'Incorrect. Only specified data suspension, not all retention policies.',
                    'Correct! Legal holds require governance coordination between legal (scope), IT (implementation), and business (data identification).',
                    'Incorrect. Holds are targeted, not blanket backups.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Legal Hold', 'eDiscovery'],
                    'tags' => ['legal-hold', 'governance-coordination', 'litigation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Governance Maturity Assessment - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'The **PRIMARY** purpose of a governance maturity assessment is to:',
                'options' => [
                    'Compare against competitors',
                    'Identify improvement opportunities',
                    'Justify security budgets',
                    'Satisfy audit requirements',
                ],
                'correct_options' => ['Identify improvement opportunities'],
                'justifications' => [
                    'Incorrect. Competitor comparison is secondary to internal improvement.',
                    'Correct! Maturity assessments primarily identify gaps and opportunities for governance improvement.',
                    'Incorrect. Budget justification is a potential use, not primary purpose.',
                    'Incorrect. Assessments are for improvement, not compliance.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Maturity Models', 'Governance Assessment'],
                    'tags' => ['maturity-assessment', 'continuous-improvement', 'governance'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy Language - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security policies should be written using:',
                'options' => [
                    'Technical jargon for precision',
                    'Legal language for enforceability',
                    'Clear business language for understanding',
                    'Academic language for completeness',
                ],
                'correct_options' => ['Clear business language for understanding'],
                'justifications' => [
                    'Incorrect. Technical jargon reduces understanding for non-technical staff.',
                    'Incorrect. Overly legal language reduces comprehension and adoption.',
                    'Correct! Policies should use clear business language so all affected parties can understand and follow them.',
                    'Incorrect. Academic language creates barriers to understanding.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Writing', 'Communication Best Practices'],
                    'tags' => ['policy-language', 'communication', 'clarity'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Governance Integration - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Your organization has separate governance committees for IT, Risk, Security, and Compliance, leading to conflicting decisions. Design an integrated governance approach that would:',
                'options' => [
                    'Merge all committees into one large committee',
                    'Maintain separation but add a coordination layer',
                    'Create an executive governance council with subcommittee representation',
                    'Eliminate committees in favor of executive decisions',
                ],
                'correct_options' => ['Create an executive governance council with subcommittee representation'],
                'justifications' => [
                    'Incorrect. One large committee becomes unwieldy and loses specialized focus.',
                    'Incorrect. Coordination layers add bureaucracy without addressing root conflicts.',
                    'Correct! An executive council with subcommittee representation maintains specialization while ensuring integrated decision-making at the strategic level.',
                    'Incorrect. Eliminating committees removes valuable specialized expertise and stakeholder input.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Integrated Governance', 'Committee Structures'],
                    'tags' => ['governance-integration', 'committee-structure', 'organizational-design'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Business Continuity Governance - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Business continuity planning is falling under different departments\' responsibilities. From a governance perspective, this indicates:',
                'options' => [
                    'Efficient distribution of responsibilities',
                    'Lack of integrated governance framework',
                    'Appropriate specialization',
                    'Cost-effective approach',
                ],
                'correct_options' => ['Lack of integrated governance framework'],
                'justifications' => [
                    'Incorrect. Fragmented BC planning creates gaps and inconsistencies.',
                    'Correct! Business continuity requires integrated governance to ensure comprehensive, coordinated planning across the organization.',
                    'Incorrect. BC planning needs coordination, not just specialization.',
                    'Incorrect. Fragmented planning often costs more due to duplication and gaps.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Organizational Structure',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['BC Governance', 'Integrated Planning'],
                    'tags' => ['business-continuity', 'governance-framework', 'integration'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Outsourcing Governance - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'When outsourcing security operations, governance responsibility:',
                'options' => [
                    'Transfers to the service provider',
                    'Remains with the organization',
                    'Is shared based on contract terms',
                    'Depends on the service model',
                ],
                'correct_options' => ['Remains with the organization'],
                'justifications' => [
                    'Incorrect. Governance responsibility cannot be outsourced.',
                    'Correct! While operations can be outsourced, governance responsibility and accountability always remain with the organization.',
                    'Incorrect. Contracts define services, but governance responsibility isn\'t transferable.',
                    'Incorrect. Regardless of model, governance responsibility stays with the organization.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Outsourcing Governance', 'Third-Party Management'],
                    'tags' => ['outsourcing', 'governance-responsibility', 'accountability'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy Conflict Resolution - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Two approved policies have conflicting requirements discovered during implementation. The **BEST** resolution approach is:',
                'options' => [
                    'Follow the most restrictive requirement',
                    'Choose the most recently approved policy',
                    'Escalate to governance committee for resolution',
                    'Allow departments to choose which to follow',
                ],
                'correct_options' => ['Escalate to governance committee for resolution'],
                'justifications' => [
                    'Incorrect. Most restrictive may not align with business needs or intent.',
                    'Incorrect. Recency doesn\'t determine which policy should prevail.',
                    'Correct! Policy conflicts require governance-level resolution to maintain consistency and alignment with organizational objectives.',
                    'Incorrect. Allowing choice creates inconsistency and compliance issues.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Conflict Resolution', 'Governance Processes'],
                    'tags' => ['policy-conflict', 'resolution-process', 'governance-committee'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Governance Communication Strategy - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security governance decisions are made but not effectively implemented across the organization. Which communication strategy would be **MOST** effective?',
                'options' => [
                    'Email all decisions to all staff',
                    'Post decisions on the intranet',
                    'Cascade through management with accountability',
                    'Include in annual security training',
                ],
                'correct_options' => ['Cascade through management with accountability'],
                'justifications' => [
                    'Incorrect. Mass emails are often ignored and lack accountability.',
                    'Incorrect. Passive posting doesn\'t ensure understanding or implementation.',
                    'Correct! Cascading through management with clear accountability ensures decisions are communicated, understood, and implemented at each level.',
                    'Incorrect. Annual training is too infrequent for governance decisions.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Communication Strategy', 'Change Management'],
                    'tags' => ['communication-strategy', 'cascade-communication', 'accountability'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Information Security Governance Primary Goal - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the PRIMARY goal of information security governance?',
                'options' => [
                    'Ensuring compliance with regulations',
                    'Protecting the organization\'s assets',
                    'Managing security risks',
                    'Aligning security strategies with business objectives',
                ],
                'correct_options' => ['Aligning security strategies with business objectives'],
                'justifications' => [
                    'While compliance with regulations is important and a component of information security governance, it is not the primary goal. Governance encompasses a broader scope that includes but is not limited to regulatory compliance.',
                    'Protecting assets is a crucial aspect of information security, but it is a subset of the broader goals of governance. Governance involves strategic oversight and alignment with business objectives, which extends beyond just asset protection.',
                    'Managing security risks is a significant part of information security governance. However, the primary goal is broader and involves aligning security measures with the overall business strategy to ensure effective risk management.',
                    'The primary goal of information security governance is to align security strategies with business objectives. This ensures that security efforts support the overall goals and direction of the organization, providing a strategic framework for managing risks, compliance, and asset protection in a way that enhances business value.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['ISO 27014', 'Information Security Governance'],
                    'tags' => ['governance', 'business-alignment', 'strategic-planning'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Strategy Development - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'To develop an information security strategy, what must the information security manager do FIRST?',
                'options' => [
                    'Identify security requirements',
                    'Conduct a risk assessment',
                    'Implement an information security framework',
                    'Understand the business objectives',
                ],
                'correct_options' => ['Understand the business objectives'],
                'justifications' => [
                    'Identifying security requirements is essential but should be based on an understanding of the business objectives and risk assessment to ensure alignment with the organization\'s goals and context.',
                    'Conducting a risk assessment is crucial for identifying potential threats and vulnerabilities. However, understanding business objectives must come first to ensure that the risk assessment is aligned with the strategic goals of the organization.',
                    'Implementing an information security framework is a subsequent step that ensures structured and consistent security practices, but it cannot be done effectively without first understanding the business objectives and context.',
                    'Understanding the business objectives is the first and most critical step. It ensures that the information security strategy aligns with the overall goals and direction of the organization, enabling the security measures to support and enhance business operations.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Security Strategy Development', 'Business Alignment'],
                    'tags' => ['strategy-development', 'business-objectives', 'planning'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Information Security Governance Description - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following BEST describes information security governance?',
                'options' => [
                    'The process of ensuring compliance with security policies and regulations',
                    'The alignment of security strategies with business goals and objectives',
                    'The implementation of security controls and measures',
                    'The monitoring and auditing of security practices',
                ],
                'correct_options' => ['The alignment of security strategies with business goals and objectives'],
                'justifications' => [
                    'Ensuring compliance with security policies and regulations is a part of information security governance but does not fully encompass its scope. Governance involves more than just compliance.',
                    'This option best describes information security governance. It focuses on aligning security strategies with the overall business goals and objectives, ensuring that security measures support and enhance the organization\'s mission.',
                    'Implementing security controls and measures is an operational aspect of information security but does not capture the strategic and oversight elements of governance.',
                    'Monitoring and auditing are important components of a security program, ensuring that practices are followed and effective. However, they are part of the broader governance framework rather than defining it.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Information Security Governance', 'ISO 27014'],
                    'tags' => ['governance', 'business-alignment', 'definition'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Program Success Factor - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which factor is the most crucial for ensuring the success of an information security program in an organization?',
                'options' => [
                    'Comprehensive security policies',
                    'Advanced technical controls',
                    'Regular security training',
                    'Senior management commitment',
                ],
                'correct_options' => ['Senior management commitment'],
                'justifications' => [
                    'Comprehensive security policies provide a foundation and guidelines for security practices but alone are not sufficient to ensure the success of the program.',
                    'Advanced technical controls are important for protecting information assets but without support and commitment, their effectiveness can be limited.',
                    'Regular security training is essential for raising awareness and ensuring that employees understand security practices, but training alone cannot ensure the program\'s success.',
                    'Senior management commitment is the most crucial factor because it provides the necessary support, resources, and authority for implementing and maintaining an effective information security program. Without top-level commitment, other efforts may lack the necessary backing to be successful.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Management Support', 'Security Program Success'],
                    'tags' => ['management-commitment', 'success-factors', 'leadership'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Senior Management Support - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the BEST way to gain senior management support for implementing a security control framework in an organization?',
                'options' => [
                    'Highlighting compliance requirements',
                    'Demonstrating the potential impact of security breaches',
                    'Present the cost savings associated with the framework',
                    'Showing how the framework aligns with business objectives',
                ],
                'correct_options' => ['Showing how the framework aligns with business objectives'],
                'justifications' => [
                    'Compliance requirements are important and can motivate action, but they may not be the most compelling reason for senior management support, especially if compliance is already being met at a basic level.',
                    'Highlighting the risks and potential impacts of security breaches can be persuasive, but it often focuses on negative outcomes rather than positive strategic alignment.',
                    'Cost savings can be a strong motivator for management support. However, cost is often only one factor in decision-making and might not capture the full strategic value of a security control framework.',
                    'Aligning the security control framework with business objectives is the most compelling way to gain senior management support. It demonstrates how the framework can enhance and support the overall mission and goals of the organization, making it a strategic asset rather than just a cost or compliance issue.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Management Buy-in', 'Business Case Development'],
                    'tags' => ['management-support', 'business-alignment', 'communication'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Management Planning Approach - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the MOST effective approach for tackling security management planning?',
                'options' => [
                    'Implementing a security control framework',
                    'Adopting a bottom-up strategy',
                    'Using a top-down approach',
                    'Engaging third-party external experts',
                ],
                'correct_options' => ['Using a top-down approach'],
                'justifications' => [
                    'While implementing a security control framework is an important component of security management, it is not an approach to planning itself but rather a part of the execution phase.',
                    'A bottom-up strategy involves starting from the lower levels of an organization and working upwards. This approach can lack strategic alignment and may not have the necessary authority to drive significant changes.',
                    'A top-down approach is the most effective for security management planning because it ensures that security initiatives are aligned with the organization\'s strategic goals and have the necessary support from senior management. This approach facilitates comprehensive planning and resource allocation, ensuring that security efforts are consistent with the business objectives.',
                    'While engaging third-party external experts can provide valuable insights and expertise, it should complement the planning process rather than drive it. The primary planning should be internally driven to ensure alignment with organizational goals.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Security Planning', 'Management Approaches'],
                    'tags' => ['planning-approach', 'top-down', 'strategy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Mergers and Acquisitions Risk - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following is the GREATEST risk to address during mergers and acquisitions?',
                'options' => [
                    'Integration of IT systems',
                    'Cultural differences',
                    'Misaligned objectives',
                    'Employee retention',
                ],
                'correct_options' => ['Misaligned objectives'],
                'justifications' => [
                    'Integrating IT systems is a significant risk during mergers and acquisitions because it affects the continuity and functionality of operations. However, it can often be managed with detailed planning and technical expertise.',
                    'Cultural differences can lead to conflicts and misunderstandings, but they can be managed through effective change management strategies and efforts to align organizational cultures.',
                    'Misaligned objectives pose the greatest risk because they can undermine the entire merger or acquisition process. If the strategic goals and priorities of the merging organizations are not aligned, it can lead to conflicts, inefficiencies, and ultimately, failure to realize the intended benefits of the merger or acquisition.',
                    'Employee retention is important for maintaining productivity and continuity, but it is often a consequence of how well other factors, like cultural integration and aligned objectives, are managed.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['M&A Security', 'Strategic Alignment'],
                    'tags' => ['mergers-acquisitions', 'risk-management', 'strategic-alignment'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // FedRAMP Purpose - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following BEST describes the purpose of the Federal Risk and Authorization Management Program (FedRAMP)?',
                'options' => [
                    'To provide cybersecurity training for federal employees',
                    'To establish security controls for federal information systems',
                    'To standardize security assessments for cloud services used by federal agencies',
                    'To mandate the use of private cloud solutions for all federal agencies',
                ],
                'correct_options' => ['To standardize security assessments for cloud services used by federal agencies'],
                'justifications' => [
                    'While cybersecurity training is important, it is not the primary purpose of FedRAMP.',
                    'Establishing security controls is critical for federal information systems, but FedRAMP specifically focuses on cloud services.',
                    'This option accurately describes FedRAMP\'s purpose. FedRAMP provides a standardized approach to security assessment, authorization, and continuous monitoring for cloud products and services used by federal agencies, ensuring consistent security standards.',
                    'FedRAMP does not mandate the use of private cloud solutions. Instead, it provides a framework for assessing and authorizing cloud services, which can include public, private, and hybrid cloud solutions.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Governance Frameworks',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['FedRAMP', 'Cloud Security', 'Federal Standards'],
                    'tags' => ['fedramp', 'cloud-security', 'government-compliance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // COBIT Framework Description - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following best describes COBIT (Control Objectives for Information and Related Technologies)?',
                'options' => [
                    'Risk Management Framework (RMF)',
                    'Information Security Management Framework (ISMS)',
                    'Cybersecurity Framework (CSF)',
                    'Enterprise Governance of IT Framework (EGIT)',
                ],
                'correct_options' => ['Enterprise Governance of IT Framework (EGIT)'],
                'justifications' => [
                    'RMF is primarily focused on managing risks, especially in the context of information security. COBIT, however, is broader and encompasses governance and management of IT.',
                    'ISMS frameworks, like ISO/IEC 27001, focus specifically on managing information security. COBIT covers governance and management of the entire IT environment, not just information security.',
                    'CSF frameworks, such as the NIST Cybersecurity Framework, focus specifically on cybersecurity practices. COBIT is more comprehensive, addressing broader IT governance and management issues.',
                    'COBIT (Control Objectives for Information and Related Technologies) is best described as an Enterprise Governance of IT Framework. It provides a comprehensive framework for governance and management of enterprise IT, aligning IT strategy with business goals and ensuring effective management of IT resources.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Governance Frameworks',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['COBIT', 'IT Governance', 'Enterprise Architecture'],
                    'tags' => ['cobit', 'it-governance', 'framework'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SABSA Framework Purpose - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following best describes the purpose of the SABSA (Sherwood Applied Business Security Architecture) framework?',
                'options' => [
                    'To align an organization\'s security architecture with its business strategy',
                    'To provide technical guidance for implementing business security architecture',
                    'To perform threat modeling during system design',
                    'To establish guidelines for architecting security models',
                ],
                'correct_options' => ['To align an organization\'s security architecture with its business strategy'],
                'justifications' => [
                    'The primary purpose of the SABSA framework is to ensure that an organization\'s security architecture is aligned with its business strategy and objectives. This alignment helps in creating a security strategy that supports business goals and ensures that security measures are integrated into the business processes.',
                    'While SABSA does offer guidance, its primary focus is on alignment with business strategy rather than providing specific technical implementation details.',
                    'Threat modeling is a component of security architecture, but it is not the primary purpose of the SABSA framework. SABSA focuses on a broader alignment between security and business strategy.',
                    'SABSA does establish guidelines for security architecture, but its primary goal is the alignment of these models with business strategy, rather than just providing architectural guidelines.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Governance Frameworks',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['SABSA', 'Business Security Architecture', 'Strategic Alignment'],
                    'tags' => ['sabsa', 'business-architecture', 'security-strategy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // COBIT Primary Purpose - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following best describes the purpose of COBIT (Control Objectives for Information and Related Technologies)?',
                'options' => [
                    'To manage enterprise risk',
                    'To align IT with enterprise goals',
                    'To provide a framework for IT service management',
                    'To establish a standardized IT project management methodology',
                ],
                'correct_options' => ['To align IT with enterprise goals'],
                'justifications' => [
                    'While COBIT does help manage enterprise risk by providing control objectives and governance frameworks, its primary purpose is broader and involves alignment with business goals.',
                    'The primary purpose of COBIT is to align IT goals with enterprise objectives. COBIT provides a comprehensive framework that ensures IT investments and initiatives support and enhance business strategies and objectives, facilitating effective governance and management of enterprise IT.',
                    'While COBIT includes elements of IT service management, it is not solely focused on this area. ITIL is a more specific framework for IT service management.',
                    'COBIT is not focused on providing a standardized project management methodology. Frameworks like PMBOK or PRINCE2 are more specifically geared towards project management methodologies.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Governance Frameworks',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['COBIT', 'IT-Business Alignment', 'Enterprise Goals'],
                    'tags' => ['cobit', 'alignment', 'enterprise-it'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Due Care Legal Liability - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A lack of due care in information security can result in:',
                'options' => [
                    'Reduced system performance',
                    'Increased risk of legal liability',
                    'Reduced user satisfaction',
                    'Enhanced need for security audits',
                ],
                'correct_options' => ['Increased risk of legal liability'],
                'justifications' => [
                    'While poor information security practices can indirectly affect system performance (e.g., through malware or inefficient security measures), reduced performance is not a direct consequence of a lack of due care.',
                    'A lack of due care in information security can lead to breaches and failures to protect sensitive data, which can result in legal repercussions and liability for the organization. This is a direct and significant consequence of neglecting proper security measures.',
                    'Poor security practices can lead to security incidents that might affect user satisfaction, but this is more of an indirect consequence compared to legal liability.',
                    'While a lack of due care may highlight the need for more frequent security audits, the increased need for audits is more of a response to issues rather than a direct consequence of neglecting security.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Due Care and Due Diligence',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Due Care', 'Legal Liability', 'Negligence'],
                    'tags' => ['due-care', 'legal-liability', 'consequences'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Senior Management Due Care - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why must senior management demonstrate due care?',
                'options' => [
                    'To improve overall system performance',
                    'To enhance customer satisfaction',
                    'To reduce their legal liability',
                    'To eliminate regulatory risks',
                ],
                'correct_options' => ['To reduce their legal liability'],
                'justifications' => [
                    'While demonstrating due care can indirectly contribute to system performance by ensuring that security measures are properly implemented, this is not the primary reason.',
                    'Enhancing customer satisfaction can be an indirect benefit of demonstrating due care, as customers feel more secure and confident in the organization\'s systems. However, this is not the primary reason for demonstrating due care.',
                    'Demonstrating due care is essential for senior management to reduce legal liability. By ensuring that reasonable measures are taken to protect the organization\'s information assets, senior management can mitigate the risk of legal actions and penalties resulting from security breaches and non-compliance with regulations.',
                    'While demonstrating due care can help in managing regulatory risks by ensuring compliance with laws and regulations, it cannot completely eliminate these risks. The primary focus is on reducing legal liability.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Due Care and Due Diligence',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Management Responsibility', 'Due Care', 'Legal Obligations'],
                    'tags' => ['due-care', 'management-responsibility', 'liability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Demonstrating Due Care Definition - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Demonstrating due care means that the senior management has:',
                'options' => [
                    'Taken reasonable measures to protect the organization',
                    'Fulfilled all stakeholder needs',
                    'Mitigated all identified risks',
                    'Ensured maximum profitability for the organization',
                ],
                'correct_options' => ['Taken reasonable measures to protect the organization'],
                'justifications' => [
                    'Demonstrating due care means that senior management has implemented reasonable and appropriate measures to protect the organization\'s assets, ensuring that they have acted responsibly and diligently in managing risks and security.',
                    'While fulfilling stakeholder needs is important, demonstrating due care specifically relates to taking reasonable measures to protect the organization, not necessarily addressing every stakeholder need.',
                    'It is not always possible to mitigate all identified risks. Demonstrating due care involves taking reasonable steps to manage and reduce risks to an acceptable level, not necessarily eliminating all risks.',
                    'Ensuring maximum profitability is a broader business objective and does not directly relate to the concept of demonstrating due care, which is focused on protecting the organization through reasonable security measures.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Due Care and Due Diligence',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Due Care', 'Reasonable Measures', 'Management Duty'],
                    'tags' => ['due-care', 'definition', 'reasonable-measures'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Due Care Example - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following is an example of demonstrating due care?',
                'options' => [
                    'Performing regular security audits',
                    'Conducting a comprehensive risk assessment',
                    'Performing annual penetration testing',
                    'Updating security patches regularly',
                ],
                'correct_options' => ['Updating security patches regularly'],
                'justifications' => [
                    'This is more related to due diligence, which involves ongoing monitoring and evaluation of security measures and controls to ensure they are effective and up-to-date.',
                    'This is an example of due diligence, focusing on identifying and evaluating risks systematically to ensure that appropriate measures are in place to mitigate them.',
                    'This is a part of due diligence, as it involves regularly testing systems for vulnerabilities to ensure that they are secure and resilient against potential attacks.',
                    'This demonstrates due care, as it shows that the organization is taking proactive steps to protect its systems from known vulnerabilities and threats. Regularly applying security patches is a practical measure to maintain the security and integrity of IT systems.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Due Care and Due Diligence',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Due Care Examples', 'Patch Management', 'Proactive Security'],
                    'tags' => ['due-care', 'examples', 'patch-management'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Due Diligence Example - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following is an example of demonstrating due diligence?',
                'options' => [
                    'Implementing a new security framework',
                    'Conducting a qualitative risk analysis',
                    'Developing an incident response plan',
                    'Regularly updating security policies',
                ],
                'correct_options' => ['Regularly updating security policies'],
                'justifications' => [
                    'Implementing a new security framework is a strategic decision that involves setting up comprehensive security controls and measures. While important, it is more related to overall security governance rather than continuous monitoring and maintenance, which are key aspects of due diligence.',
                    'Conducting a qualitative risk analysis is a crucial aspect of due diligence. It involves identifying, assessing, and prioritizing risks to ensure that appropriate measures are taken to mitigate them. This process is part of ongoing risk management and demonstrates a proactive approach to security.',
                    'Developing an incident response plan is critical for preparing an organization to handle security incidents effectively. It is an example of due care rather than due diligence, as it involves planning and preparation.',
                    'Regularly updating security policies is an example of demonstrating due diligence. It ensures that the organization\'s security policies are kept current with evolving threats, regulatory requirements, and best practices. This ongoing effort reflects a proactive and continuous approach to maintaining security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Due Care and Due Diligence',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Due Diligence Examples', 'Policy Management', 'Continuous Improvement'],
                    'tags' => ['due-diligence', 'examples', 'policy-updates'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cloud Migration Critical Factor - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following is the MOST critical factor for an organization when migrating a business application to an external cloud (SaaS) provider?',
                'options' => [
                    'The vendor\'s market reputation and client feedback',
                    'A cost comparison between internal and external hosting options',
                    'The alignment of cloud services with the organization\'s strategic objectives',
                    'The cloud vendor\'s ability to meet the organization\'s security requirements',
                ],
                'correct_options' => ['The alignment of cloud services with the organization\'s strategic objectives'],
                'justifications' => [
                    'While reputation and feedback provide insights into reliability and service quality, they are secondary considerations. A reputable vendor might not meet specific organizational needs, such as compliance or security requirements.',
                    'Cost is a significant driver for cloud migration, as organizations often seek savings through pay-as-you-go models and reduced infrastructure burdens. However, focusing solely on cost without considering strategic alignment or security can lead to inefficiencies or risks.',
                    'Strategic alignment ensures that the migration supports business goals and delivers meaningful value. Without this, even secure and cost-effective solutions may fail to achieve desired outcomes, making this factor critical for long-term success.',
                    'Security is essential to protect sensitive data and comply with regulations. Failure to ensure robust security can result in breaches, legal consequences, and reputational damage, making this factor critical for risk mitigation.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Cloud Migration', 'SaaS Security', 'Strategic Alignment'],
                    'tags' => ['cloud-migration', 'saas', 'strategic-decision'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Policy High-Level Guidance - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following documents might contain the statement "Use organization-approved encryption protocols?"',
                'options' => [
                    'Security Policy',
                    'Security Standard',
                    'Security Procedures',
                    'Security Baseline',
                ],
                'correct_options' => ['Security Policy'],
                'justifications' => [
                    'A security policy provides high-level guidance and principles for the organization\'s approach to security. It sets the overall direction and expectations for security practices, including broad requirements such as the use of organization-approved encryption protocols.',
                    'A security standard defines specific, mandatory controls and technical requirements, such as which encryption protocols are approved for use. It provides detailed rules that must be followed to comply with the policy.',
                    'Security procedures provide detailed, step-by-step instructions on how to implement specific security controls. They would explain how to use the approved encryption protocols in practice but would not contain high-level statements.',
                    'A security baseline defines the minimum security controls required for systems and devices. It may reference the need to use approved encryption protocols but focuses on the minimum acceptable configurations rather than policy statements.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Security Documentation', 'Policy Hierarchy'],
                    'tags' => ['security-policy', 'documentation-types', 'high-level-guidance'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Standard Technical Requirements - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following documents might contain the statement \'Use Advanced Encryption System (AES) protocol with a minimum key length of 128 bits\'?',
                'options' => [
                    'Security Policy',
                    'Security Standard',
                    'Security Procedures',
                    'Security Baseline',
                ],
                'correct_options' => ['Security Standard'],
                'justifications' => [
                    'A security policy provides high-level guidance and principles for the organization\'s approach to security. It sets the overall direction and expectations for security practices but does not specify detailed technical requirements.',
                    'A security standard defines specific, mandatory controls and technical requirements, such as the use of Advanced Encryption System (AES) protocol with a minimum key length of 128 bits. It provides detailed rules that must be followed to comply with the policy.',
                    'Security procedures provide detailed, step-by-step instructions on how to implement specific security controls. They explain how to use the approved encryption protocols in practice but would not contain specific technical requirements.',
                    'A security baseline defines the minimum security controls required for systems and devices. While it may reference the need to use specific protocols like AES, it is more focused on the minimum acceptable configurations rather than detailed technical specifications.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Security Standards', 'Technical Requirements'],
                    'tags' => ['security-standard', 'technical-specifications', 'encryption'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Global Policy with Local Requirements - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'An enterprise is planning to expand its operations to multiple regions, each with different local laws. Which of the following approaches to corporate policy BEST supports this expansion?',
                'options' => [
                    'Implementing a single global policy without regional modifications',
                    'Creating separate policies for each region',
                    'Establishing a global policy with localized appendices',
                    'Adopting the most stringent local law as the global standard',
                ],
                'correct_options' => ['Establishing a global policy with localized appendices'],
                'justifications' => [
                    'This approach is not practical as it may fail to address specific legal and regulatory requirements in different regions, leading to potential non-compliance.',
                    'While this approach ensures compliance with local laws, it can lead to inconsistencies and difficulties in maintaining and enforcing policies across the organization.',
                    'This approach provides a unified global policy framework that maintains consistency across the organization while allowing for localized appendices to address specific regional legal and regulatory requirements. This ensures both global consistency and local compliance.',
                    'While adopting the most stringent local law ensures compliance, it may impose unnecessary restrictions on regions with less stringent laws, potentially impacting operational flexibility and efficiency.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Global Policy Management', 'Regulatory Compliance'],
                    'tags' => ['global-policy', 'localization', 'compliance-strategy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Firewall Replacement Documentation Impact - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization decides to replace its aging firewall with another vendor. Which of the following documents will change, and to what extent?',
                'options' => [
                    'Policy: no changes, Standard: minimum changes, Procedures: maximum changes',
                    'Policy: minimum changes, Standard: maximum changes, Procedures: no changes',
                    'Policy: maximum changes, Standard: no changes, Procedures: minimum changes',
                    'Policy: no changes, Standard: maximum changes, Procedures: minimum changes',
                ],
                'correct_options' => ['Policy: no changes, Standard: maximum changes, Procedures: minimum changes'],
                'justifications' => [
                    'Policies are high-level documents that outline the organization\'s overall security objectives and principles, and they typically do not change when specific technologies are updated. Standards define the specific requirements and configurations for technologies, and these would change significantly with a new firewall vendor. Procedures provide detailed, step-by-step instructions for implementing and managing technologies, and these would change the most to reflect the specific steps needed for the new firewall.',
                    'Policies would not need to change with a new firewall vendor as they are high-level and not technology-specific. Standards would undergo significant changes to specify the requirements and configurations for the new firewall. However, procedures must also change to provide the specific steps for managing the new firewall.',
                    'Policies do not typically need to change with a new firewall vendor, as they are high-level. Standards must change to define the specific configurations and requirements for the new firewall. Procedures would need to change significantly to outline the detailed steps for managing the new firewall.',
                    'This option correctly reflects that policies remain unchanged as they are high-level documents. Standards need maximum changes to specify the new firewall requirements and configurations. Procedures require significant changes to outline the detailed steps for managing and operating the new firewall.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Documentation Hierarchy', 'Change Management'],
                    'tags' => ['documentation-impact', 'technology-change', 'policy-hierarchy'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Flexible Policy Framework for Expansion - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'An enterprise is expanding to new regions, each with different local laws. Which of the following approaches to corporate policy BEST supports this expansion?',
                'options' => [
                    'Implementing a single, universal policy for all regions',
                    'Adopting a flexible policy framework adaptable to local laws',
                    'Enforcing the most stringent regional policy across all locations',
                    'Developing separate policies for each region independently',
                ],
                'correct_options' => ['Adopting a flexible policy framework adaptable to local laws'],
                'justifications' => [
                    'This approach may not adequately address the specific legal and regulatory requirements of each region, leading to potential non-compliance.',
                    'This approach provides a unified global policy framework while allowing for adaptations to meet specific regional legal and regulatory requirements. It ensures both global consistency and local compliance, making it the best approach for supporting expansion.',
                    'While this ensures compliance, it may impose unnecessary restrictions on regions with less stringent laws, potentially impacting operational flexibility and efficiency.',
                    'This approach ensures compliance with local laws but can lead to inconsistencies and difficulties in maintaining and enforcing policies across the organization.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Framework', 'Global Compliance'],
                    'tags' => ['flexible-policy', 'global-expansion', 'adaptability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Hybrid Policy Approach for Global Enterprise - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following would be the BEST approach for a global enterprise operating in several countries, each with its own regulatory requirements?',
                'options' => [
                    'Centralized Policy Approach',
                    'Decentralized Policy Approach',
                    'Hybrid Policy Approach',
                    'Uniform Policy Approach',
                ],
                'correct_options' => ['Hybrid Policy Approach'],
                'justifications' => [
                    'A centralized approach may ensure consistency but can struggle to address local regulatory requirements effectively. It may lead to non-compliance in specific regions due to lack of flexibility.',
                    'A decentralized approach allows each region to develop its policies, ensuring compliance with local regulations. However, this can lead to inconsistencies and inefficiencies across the organization.',
                    'A hybrid policy approach combines the benefits of both centralized and decentralized approaches. It establishes a global policy framework while allowing localized adaptations to meet specific regulatory requirements. This ensures consistency and compliance, making it the best approach for a global enterprise with varying local regulations.',
                    'A uniform policy approach applies the same policies across all regions, which might not adequately address specific local regulatory requirements. This can lead to compliance issues in regions with unique legal mandates.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Approaches', 'Global Governance'],
                    'tags' => ['hybrid-approach', 'global-enterprise', 'regulatory-compliance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IT-Driven Policy Concern - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'You are reviewing an organization\'s information security policy. Which of the following should be of GREATEST concern?',
                'options' => [
                    'The policy has not been updated in over a year',
                    'The policy is driven by IT department\'s objectives',
                    'The policy does not include procedures',
                    'The policy lacks a revision history',
                ],
                'correct_options' => ['The policy is driven by IT department\'s objectives'],
                'justifications' => [
                    'While policies should be reviewed annually, they do not necessarily need to be updated unless there are significant changes in the environment, such as new laws or regulations. Thus, this is not the greatest concern if the policy remains effective and compliant.',
                    'Business objectives should drive the information security policy, and the information security policy should, in turn, drive the selection of IT department objectives. A policy driven by IT objectives risks not being aligned with business goals, which can lead to inadequate protection of business interests and misalignment with organizational strategy. This misalignment can compromise the effectiveness of the security program and the organization\'s overall risk posture.',
                    'While procedures are important for implementing and complying with policies, not every policy requires a procedure. The absence of procedures in the policy document itself is not as critical if they are detailed in separate documents.',
                    'Although having a revision history is useful for tracking changes and understanding the evolution of the policy, its absence is a procedural issue and does not impact the policy\'s alignment with organizational goals or its effectiveness in addressing security concerns.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Alignment', 'Business-Driven Security'],
                    'tags' => ['policy-concerns', 'business-alignment', 'it-governance'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Procedures Definition - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following BEST describes security procedures?',
                'options' => [
                    'High-level security principles',
                    'Detailed security requirements',
                    'Sequential security actions',
                    'Minimum security controls',
                ],
                'correct_options' => ['Sequential security actions'],
                'justifications' => [
                    'High-level security principles are typically outlined in security policies, which provide overarching guidance and objectives but do not detail specific actions.',
                    'Detailed security requirements are usually found in security standards. Standards specify the technical and operational criteria that must be met but do not outline the exact steps to be taken.',
                    'Security procedures describe the exact steps and actions that need to be taken to implement security measures. They provide detailed, step-by-step instructions to ensure that security tasks are performed consistently and correctly.',
                    'Minimum security controls are typically specified in security baselines, which define the minimum acceptable level of security for systems and devices.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Security Procedures', 'Documentation Types'],
                    'tags' => ['procedures', 'sequential-actions', 'documentation'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy Approval Authority Risk - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization has recently developed a new security policy and is in the process of implementing it across the organization. Which of the following issues poses the HIGHEST potential risk?',
                'options' => [
                    'The policy lacks a corresponding standard document',
                    'The policy has not been communicated to the employees',
                    'The policy has been approved by the security administrator',
                    'The policy has been drafted by an external consultant',
                ],
                'correct_options' => ['The policy has been approved by the security administrator'],
                'justifications' => [
                    'While the absence of a standard document can delay the detailed implementation of the policy, it does not pose an immediate risk. The primary risk here is operational inefficiency rather than an immediate compliance or security issue.',
                    'Lack of communication to employees is indeed a significant risk. However, it assumes that the policy is already valid and approved at a higher level. Communication can be addressed relatively quickly once the policy is correctly approved.',
                    'The security administrator typically holds a staff-level position without the necessary management authority to approve the policy. Approval at this level means the policy lacks the required management endorsement and independent review. Without proper management approval, enforcing the policy can be problematic, leading to compliance and security issues. This is the highest potential risk as it questions the legitimacy and enforceability of the policy.',
                    'Having an external consultant draft the policy is not inherently risky if the policy is reviewed and customized by internal stakeholders. The real risk would lie in failing to review and adapt the policy to the organization\'s specific context, which can be mitigated with proper oversight.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Approval', 'Authority Levels'],
                    'tags' => ['policy-approval', 'authority', 'risk-assessment'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Standard Characteristics - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following is the BEST characteristic of a security standard? Standards must be:',
                'options' => [
                    'Unambiguous',
                    'Broad',
                    'Strategic',
                    'Flexible',
                ],
                'correct_options' => ['Unambiguous'],
                'justifications' => [
                    'Standards need to be clear and precise, leaving no room for interpretation. This ensures that everyone understands the exact requirements and how to implement them, promoting consistency and effectiveness in security measures.',
                    'While standards need to cover various aspects of security, being too broad can lead to ambiguity and lack of specific guidance.',
                    'Strategic aspects are typically covered in policies. Standards are more detailed and operational, specifying exact technical and procedural requirements.',
                    'While some flexibility can be useful, standards need to be specific and consistent to ensure that security controls are implemented correctly and uniformly across the organization.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Security Standards', 'Documentation Characteristics'],
                    'tags' => ['standards', 'characteristics', 'clarity'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy Exception Approval - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the PRIMARY condition under which an exception to a policy is approved?',
                'options' => [
                    'The risk is justified by the benefits',
                    'The employees are unable to follow the policy',
                    'The policy is difficult to enforce',
                    'The exception is for a temporary period',
                ],
                'correct_options' => ['The risk is justified by the benefits'],
                'justifications' => [
                    'This is the primary condition for approving an exception. A thorough risk assessment must demonstrate that the benefits of the exception outweigh the potential risks. This ensures that any deviation from the policy is justified and does not compromise the organization\'s security posture.',
                    'If employees are unable to follow the policy, the organization should provide additional training or support to ensure compliance, rather than granting an exception.',
                    'Difficulty in enforcement does not justify an exception. The organization should work on improving enforcement mechanisms rather than bypassing the policy.',
                    'While a temporary exception may be considered, it still needs to be justified through a risk assessment. The primary consideration is whether the risk is justified by the benefits, regardless of the duration.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Exceptions', 'Risk-Based Decisions'],
                    'tags' => ['policy-exceptions', 'risk-benefit', 'approval-criteria'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Baseline Purpose - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the primary purpose of establishing a security baseline in an organization?',
                'options' => [
                    'To enforce regulatory compliance requirements',
                    'To ensure uniform security measures across the organization',
                    'To provide a benchmark for measuring performance improvements',
                    'To facilitate the configuration management process',
                ],
                'correct_options' => ['To ensure uniform security measures across the organization'],
                'justifications' => [
                    'While security baselines can help in meeting regulatory requirements, this is not their primary purpose. The primary goal of a security baseline is broader and more operational.',
                    'The primary purpose of a security baseline is to ensure that consistent and uniform security measures are implemented across the organization. This helps in maintaining a standard level of security for all systems and reduces the risk of vulnerabilities due to inconsistent security practices.',
                    'While security baselines can be used to measure performance improvements, this is a secondary benefit. The main focus of a security baseline is to establish a consistent security posture.',
                    'Security baselines aid in the configuration management process by providing a reference point, but this is not their primary purpose. The main objective is to ensure consistent security measures.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Security Baselines', 'Configuration Standards'],
                    'tags' => ['baseline', 'uniformity', 'security-standards'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Good Policy Attributes - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following is NOT an attribute of good policies?',
                'options' => [
                    'Policies should be clear and easily understood by all affected parties',
                    'Policies should be an articulation of a well-defined information security strategy',
                    'Policies should be frequently changed to adapt to new threats',
                    'Policies should state only one general security mandate',
                ],
                'correct_options' => ['Policies should be frequently changed to adapt to new threats'],
                'justifications' => [
                    'Clarity and ease of understanding are essential attributes of good policies. They ensure that all affected parties can comprehend and follow the policy requirements effectively.',
                    'Good policies articulate a well-defined information security strategy, aligning with the organization\'s overall objectives and providing a clear framework for security measures.',
                    'While policies need to be reviewed regularly and updated as necessary, frequent changes can cause confusion and make it difficult for employees to stay compliant. A good policy should provide a stable framework and be updated thoughtfully to address significant changes in the threat landscape.',
                    'Effective policies often cover multiple aspects of security and provide comprehensive guidelines. Stating only one general security mandate would be insufficient to address the wide range of security concerns within an organization.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Attributes', 'Best Practices'],
                    'tags' => ['policy-attributes', 'stability', 'best-practices'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SLA Elements - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'You have been tasked with drafting a Service Level Agreement (SLA) for a cloud service provider. Which of the following statements is NOT considered an adequate element of an SLA?',
                'options' => [
                    'There will be excellent uptime for the duration of the service',
                    'Support requests will be acknowledged within one business day',
                    'Interruption lasting more than five seconds per period will result in failure',
                    'System performance will be monitored continuously',
                ],
                'correct_options' => ['There will be excellent uptime for the duration of the service'],
                'justifications' => [
                    'Correct! This statement is vague and lacks specific metrics. SLAs should include precise, measurable terms (e.g., 99.9% uptime) to clearly define expectations and standards.',
                    'Incorrect. This statement is specific and measurable, making it appropriate for an SLA. It clearly defines the expected response time for support requests.',
                    'Incorrect. This statement is specific and measurable, providing clear criteria for what constitutes a failure. It sets a precise threshold for service interruptions.',
                    'Incorrect. This statement is specific and indicates a commitment to continuous monitoring, which is a reasonable and measurable element of an SLA.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['SLA Best Practices', 'Service Management'],
                    'tags' => ['sla', 'service-level-agreement', 'metrics'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy vs Standard vs Procedure Changes - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization decides to replace its aging firewall with another vendor. Which of the following documents will change, and to what extent?',
                'options' => [
                    'Policy: no changes, Standard: major changes, Procedures: maximum changes',
                    'Policy: minimum changes, Standard: no changes, Procedures: no changes',
                    'Policy: major changes, Standard: no changes, Procedures: maximum changes',
                    'Policy: no changes, Standard: maximum changes, Procedures: no changes',
                ],
                'correct_options' => ['Policy: no changes, Standard: major changes, Procedures: maximum changes'],
                'justifications' => [
                    'Correct! Policies are high-level, strategic, and vendor-neutral (e.g., "All network traffic must be filtered"), so they remain unchanged. Standards specify configurations and settings that will change significantly for the new vendor. Procedures contain step-by-step instructions that change the most due to different interfaces, commands, and workflows.',
                    'Incorrect. While policies rarely change for vendor swaps, standards MUST change to reflect the new firewall\'s configuration requirements. Procedures will also need significant updates for the new interface and commands.',
                    'Incorrect. Policies are vendor-agnostic and strategic - they don\'t change for vendor swaps. Standards must be updated for the new firewall, not remain unchanged. Only the procedure assessment is accurate.',
                    'Incorrect. Policy and standard assessments are correct, but procedures will definitely change. New firewall means new interfaces, commands, and workflows - procedures always require updates when tools change.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Governance Alignment',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Hierarchy', 'Documentation Management', 'Change Management'],
                    'tags' => ['policy', 'standards', 'procedures', 'documentation-hierarchy', 'change-impact'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                    'key_distinctions' => [
                        'Policy: Strategic, high-level, vendor-neutral (what and why)',
                        'Standard: Specific requirements, configurations (what specifically)',
                        'Procedure: Step-by-step instructions (how exactly)',
                        'Guideline: Recommendations, best practices (suggestions)',
                    ],
                    'example_changes' => [
                        'Policy: "Filter all traffic" - no change',
                        'Standard: "Enable IPS, configure zones" - major changes',
                        'Procedure: "Click X, enter Y command" - complete rewrite',
                    ],
                ]),
                'status' => 'draft',
            ],

            // Policy Risk Assessment - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following issues represents the **HIGHEST** potential risk in an information security policy?',
                'options' => [
                    'The policy includes no revision history',
                    'The policy is approved by the security administrator',
                    'The policy has not been updated in more than one year',
                    'The policy does not include a procedure document',
                ],
                'correct_options' => ['The policy is approved by the security administrator'],
                'justifications' => [
                    'Incorrect. While revision history is important for tracking changes and accountability, its absence doesn\'t directly impact the policy\'s effectiveness or enforcement.',
                    'Correct! This represents the highest risk because policies must be approved by senior management/executives who have the authority to enforce them organization-wide. A security administrator lacks the organizational authority to mandate compliance.',
                    'Incorrect. While policies should be reviewed regularly, many foundational security policies remain valid for longer periods. The age alone doesn\'t make a policy ineffective if the content is still relevant.',
                    'Incorrect. Policies and procedures are separate documents. Policies state "what" must be done, while procedures detail "how." This separation is actually a best practice.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Policy Development',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Governance',
                    'references' => ['Policy Governance', 'Management Authority', 'Policy Lifecycle'],
                    'tags' => ['policy-approval', 'governance-risk', 'management-authority'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                    'key_concept' => 'Policies require senior management approval to have organizational authority and enforceability',
                ]),
                'status' => 'draft',
            ],
        ];

        // Process questions with proper error handling
        $createdCount = 0;
        $totalQuestions = count($questions);

        foreach ($questions as $index => $questionData) {
            try {
                // Extract topic code for pivot table
                $topicCode = $questionData['topic_code'] ?? 'security-governance';
                unset($questionData['topic_code']); // Remove before creating question

                // Convert numeric IDs to actual database IDs
                $questionData['difficulty_id'] = $this->getDifficultyId($questionData['difficulty_id']);
                $questionData['bloom_id'] = $this->getBloomId($questionData['bloom_id']);

                // Create the question
                $question = Question::create($questionData);

                // Link to topic via pivot table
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

                $createdCount++;

                // Progress indicator
                if ($createdCount % 10 === 0) {
                    $this->command->info("Progress: {$createdCount}/{$totalQuestions} questions created");
                }

            } catch (\Exception $e) {
                $this->command->error("Failed to create question at index {$index}: ".$e->getMessage());
            }
        }

        $this->command->info("✅ Successfully seeded {$createdCount} of {$totalQuestions} Security Governance questions");
        $this->command->info('Distribution summary:');
        $this->command->info('- Very Easy: 5 questions');
        $this->command->info('- Easy: 20 questions');
        $this->command->info('- Medium: 45 questions');
        $this->command->info('- Hard: 25 questions');
        $this->command->info('- Very Hard: 5 questions');
    }

    private function getDifficultyId(int $level): int
    {
        $difficulty = DifficultyLevel::where('difficulty_score', $level)->first();
        if (! $difficulty) {
            throw new \Exception("Difficulty level {$level} not found. Please run DifficultyLevelSeeder first.");
        }

        return $difficulty->id;
    }

    private function getBloomId(int $level): int
    {
        $bloom = Bloom::find($level); // Bloom IDs are sequential 1-6
        if (! $bloom) {
            throw new \Exception("Bloom level {$level} not found. Please run BloomSeeder first.");
        }

        return $bloom->id;
    }
}
