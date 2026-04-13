<?php

namespace Database\Seeders\Questions\D1_SecurityRiskManagement;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L4_LegalComplianceQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D1L4 Legal, Regulatory, and Compliance Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // GDPR Basics - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Under GDPR, what is the maximum administrative fine for the most serious infringements?',
                'options' => [
                    '€10 million or 2% of annual global turnover',
                    '€20 million or 4% of annual global turnover',
                    '€50 million or 10% of annual global turnover',
                    '€5 million or 1% of annual global turnover',
                ],
                'correct_options' => ['€20 million or 4% of annual global turnover'],
                'justifications' => [
                    'Incorrect. This is the fine for less serious infringements under GDPR.',
                    'Correct! GDPR Article 83 specifies maximum fines of €20 million or 4% of annual global turnover, whichever is higher, for the most serious violations.',
                    'Incorrect. GDPR fines do not reach this level.',
                    'Incorrect. This amount is too low for GDPR maximum fines.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['GDPR Article 83'],
                    'tags' => ['gdpr', 'privacy', 'fines', 'compliance'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Subject Rights - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following is **NOT** a data subject right under GDPR?',
                'options' => [
                    'Right to erasure (right to be forgotten)',
                    'Right to data portability',
                    'Right to sell personal data',
                    'Right to rectification',
                ],
                'correct_options' => ['Right to sell personal data'],
                'justifications' => [
                    'Incorrect. The right to erasure is a fundamental GDPR right allowing individuals to request deletion of their data.',
                    'Incorrect. Data portability allows individuals to receive their data in a structured format.',
                    'Correct! GDPR does not grant individuals the right to sell their personal data. It focuses on protection, not commercialization.',
                    'Incorrect. The right to rectification allows correction of inaccurate personal data.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['GDPR Chapter 3'],
                    'tags' => ['gdpr', 'data-subject-rights', 'privacy'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Transborder Data Flow - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A US company wants to transfer EU citizen data from its German office to its US headquarters. Under GDPR, which mechanism would be **MOST** appropriate?',
                'options' => [
                    'Standard Contractual Clauses (SCCs)',
                    'Informal email agreement',
                    'Verbal consent from the data controller',
                    'No mechanism needed for intra-company transfers',
                ],
                'correct_options' => ['Standard Contractual Clauses (SCCs)'],
                'justifications' => [
                    'Correct! Standard Contractual Clauses are a common GDPR-compliant mechanism for transferring personal data outside the EU.',
                    'Incorrect. Informal agreements do not meet GDPR requirements for international data transfers.',
                    'Incorrect. Verbal consent is insufficient for establishing appropriate safeguards under GDPR.',
                    'Incorrect. GDPR requires appropriate safeguards even for intra-company transfers outside the EU.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['GDPR Chapter 5', 'Schrems II'],
                    'tags' => ['transborder-data-flow', 'gdpr', 'international-transfers'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // CCPA vs GDPR - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A multinational corporation operates in both California and the EU. How do CCPA and GDPR differ in their approach to consumer/data subject rights?',
                'options' => [
                    'CCPA focuses on the right to sell data, while GDPR prohibits it',
                    'GDPR requires explicit consent for all processing, while CCPA uses opt-out',
                    'CCPA applies only to online businesses, while GDPR covers all businesses',
                    'There are no significant differences in rights granted',
                ],
                'correct_options' => ['GDPR requires explicit consent for all processing, while CCPA uses opt-out'],
                'justifications' => [
                    'Incorrect. CCPA gives consumers the right to opt-out of the sale of their data, not the right to sell it themselves.',
                    'Correct! GDPR generally requires opt-in consent for data processing, while CCPA allows businesses to sell data unless consumers opt-out.',
                    'Incorrect. CCPA applies to businesses meeting specific thresholds regardless of online/offline status.',
                    'Incorrect. There are significant differences in approach, scope, and implementation between the two regulations.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['CCPA', 'GDPR', 'Privacy Law Comparison'],
                    'tags' => ['ccpa', 'gdpr', 'privacy-comparison'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cybercrimes - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Under the Computer Fraud and Abuse Act (CFAA), which of the following actions would **MOST LIKELY** constitute a federal crime?',
                'options' => [
                    'Using a VPN to access geo-restricted content',
                    'Accessing a computer system without authorization',
                    'Sharing passwords with family members',
                    'Using ad-blocking software',
                ],
                'correct_options' => ['Accessing a computer system without authorization'],
                'justifications' => [
                    'Incorrect. While potentially violating terms of service, VPN use alone is not a CFAA violation.',
                    'Correct! The CFAA specifically criminalizes unauthorized access to computer systems, making this a federal offense.',
                    'Incorrect. Password sharing within families is not addressed by CFAA, though it may violate service terms.',
                    'Incorrect. Ad-blocking software use is not criminalized under CFAA.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Computer Fraud and Abuse Act', '18 U.S.C. § 1030'],
                    'tags' => ['cfaa', 'cybercrime', 'unauthorized-access'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Investigation Types - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company discovers an employee has been stealing customer credit card data. The company wants to terminate the employee and recover damages. What type of investigation should they **PRIMARILY** pursue?',
                'options' => [
                    'Criminal investigation only',
                    'Administrative investigation followed by civil action',
                    'Regulatory investigation',
                    'Industry standards investigation',
                ],
                'correct_options' => ['Administrative investigation followed by civil action'],
                'justifications' => [
                    'Incorrect. While criminal charges may be appropriate, the company needs an administrative investigation for termination.',
                    'Correct! An administrative investigation supports employment actions, while civil action allows recovery of damages.',
                    'Incorrect. Regulatory investigations are conducted by government agencies, not the company itself.',
                    'Incorrect. Industry standards investigations assess compliance, not employee misconduct.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Investigation Types', 'Employment Law'],
                    'tags' => ['investigations', 'employee-misconduct', 'legal-action'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Intellectual Property - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which type of intellectual property protection would be **MOST** appropriate for protecting a company\'s proprietary algorithm?',
                'options' => [
                    'Trademark',
                    'Copyright',
                    'Patent',
                    'Service mark',
                ],
                'correct_options' => ['Patent'],
                'justifications' => [
                    'Incorrect. Trademarks protect brand names and logos, not algorithms.',
                    'Incorrect. While copyright protects code expression, it doesn\'t protect the underlying algorithm concept.',
                    'Correct! Patents can protect novel algorithms and methods, providing exclusive rights to the invention.',
                    'Incorrect. Service marks identify services, similar to trademarks for goods.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'IP Trade Controls',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Intellectual Property Law', 'USPTO'],
                    'tags' => ['intellectual-property', 'patents', 'algorithms'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Export Controls - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A US software company wants to export encryption software with 256-bit AES to a subsidiary in China. What regulatory framework **MUST** they consider?',
                'options' => [
                    'Only Chinese import regulations',
                    'Export Administration Regulations (EAR)',
                    'GDPR data transfer rules',
                    'PCI DSS compliance',
                ],
                'correct_options' => ['Export Administration Regulations (EAR)'],
                'justifications' => [
                    'Incorrect. US export controls must be considered before Chinese import rules.',
                    'Correct! The EAR controls export of encryption technology from the US and requires review for strong encryption.',
                    'Incorrect. GDPR governs personal data transfers, not encryption software exports.',
                    'Incorrect. PCI DSS is for payment card security, not export controls.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'IP Trade Controls',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['EAR', 'Wassenaar Arrangement'],
                    'tags' => ['export-controls', 'encryption', 'ear'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Privacy by Design - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A healthcare startup is designing a new patient data management system. To comply with privacy regulations, which principle should guide their **INITIAL** design decisions?',
                'options' => [
                    'Add privacy controls after the system is built',
                    'Privacy by Design with data minimization',
                    'Collect all possible data for future use',
                    'Focus on functionality first, privacy second',
                ],
                'correct_options' => ['Privacy by Design with data minimization'],
                'justifications' => [
                    'Incorrect. Retrofitting privacy controls is less effective and more costly than building them in from the start.',
                    'Correct! Privacy by Design principles, including data minimization, should guide initial architecture decisions for regulatory compliance.',
                    'Incorrect. Collecting unnecessary data violates data minimization principles and increases compliance risk.',
                    'Incorrect. Modern privacy regulations require privacy considerations from the outset, not as an afterthought.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Privacy by Design', 'GDPR Article 25'],
                    'tags' => ['privacy-by-design', 'data-minimization', 'healthcare'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Breach Notification - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company operating in multiple jurisdictions discovers a data breach affecting customers in the EU, California, and New York. What is the **MOST** restrictive breach notification timeline they must follow?',
                'options' => [
                    'GDPR: 72 hours to supervisory authority',
                    'CCPA: 30 days to affected individuals',
                    'NY SHIELD Act: as soon as possible',
                    'All have the same 72-hour requirement',
                ],
                'correct_options' => ['GDPR: 72 hours to supervisory authority'],
                'justifications' => [
                    'Correct! GDPR requires notification to supervisory authorities within 72 hours of awareness, the most restrictive timeline among these regulations.',
                    'Incorrect. CCPA requires notification "without unreasonable delay," not specifically 30 days.',
                    'Incorrect. While NY SHIELD requires prompt notification, GDPR\'s 72-hour requirement is more specific and restrictive.',
                    'Incorrect. These regulations have different notification timelines and requirements.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['GDPR Article 33', 'CCPA', 'NY SHIELD Act'],
                    'tags' => ['breach-notification', 'multi-jurisdiction', 'compliance'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Software Licensing - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company wants to use open-source software with a GPL v3 license in their proprietary commercial product. What is the **PRIMARY** legal implication?',
                'options' => [
                    'They can use it without any obligations',
                    'They must make their entire product open source',
                    'They only need to provide attribution',
                    'They cannot use GPL software commercially',
                ],
                'correct_options' => ['They must make their entire product open source'],
                'justifications' => [
                    'Incorrect. GPL v3 has strong copyleft provisions requiring specific obligations.',
                    'Correct! GPL v3\'s copyleft clause requires derivative works to be released under the same license, effectively making the product open source.',
                    'Incorrect. GPL requires much more than attribution - it requires source code disclosure.',
                    'Incorrect. GPL software can be used commercially, but with open source obligations.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'IP Trade Controls',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['GPL v3', 'Open Source Licensing'],
                    'tags' => ['software-licensing', 'gpl', 'open-source'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cross-Border Privacy - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A global financial institution must comply with GDPR, PIPL (China), and LGPD (Brazil). When designing a unified privacy framework, which approach would be **MOST** effective?',
                'options' => [
                    'Implement the least restrictive requirements',
                    'Create separate systems for each jurisdiction',
                    'Adopt the highest common denominator approach',
                    'Focus only on the largest market\'s requirements',
                ],
                'correct_options' => ['Adopt the highest common denominator approach'],
                'justifications' => [
                    'Incorrect. This would result in non-compliance in stricter jurisdictions.',
                    'Incorrect. Separate systems are inefficient and difficult to maintain consistently.',
                    'Correct! Implementing the strictest requirements from each regulation ensures compliance across all jurisdictions while maintaining operational efficiency.',
                    'Incorrect. This would leave the organization non-compliant in other markets.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['GDPR', 'PIPL', 'LGPD', 'Global Privacy'],
                    'tags' => ['cross-border-privacy', 'global-compliance', 'privacy-framework'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // E-Discovery - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'During litigation, opposing counsel requests all emails related to a project. The legal hold was issued 6 months ago. What is the **MOST** important consideration?',
                'options' => [
                    'Only provide emails from the last 30 days',
                    'Ensure all data under legal hold has been preserved',
                    'Delete sensitive information before providing',
                    'Claim the data is too difficult to retrieve',
                ],
                'correct_options' => ['Ensure all data under legal hold has been preserved'],
                'justifications' => [
                    'Incorrect. Legal hold requires preservation of all relevant data, not just recent items.',
                    'Correct! The critical requirement is that all data subject to the legal hold has been properly preserved and can be produced.',
                    'Incorrect. Spoliation of evidence by deleting data can result in severe legal sanctions.',
                    'Incorrect. Difficulty of retrieval is not a valid defense for failing to produce discoverable information.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['FRCP', 'E-Discovery', 'Legal Hold'],
                    'tags' => ['e-discovery', 'legal-hold', 'litigation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // PIPL Requirements - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A multinational company processes Chinese citizens\' personal information outside of China. Under PIPL, what is **REQUIRED** before transferring this data internationally?',
                'options' => [
                    'Only consent from data subjects',
                    'Security assessment and one of the approved mechanisms',
                    'Notification to Chinese authorities only',
                    'No special requirements for multinational companies',
                ],
                'correct_options' => ['Security assessment and one of the approved mechanisms'],
                'justifications' => [
                    'Incorrect. PIPL requires more than just consent for international transfers.',
                    'Correct! PIPL requires a security assessment plus either CAC security certification, contractual provisions, or other approved mechanisms.',
                    'Incorrect. Notification alone is insufficient; approved transfer mechanisms are required.',
                    'Incorrect. PIPL applies to all organizations processing Chinese citizens\' data, regardless of company type.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['PIPL', 'China Data Protection'],
                    'tags' => ['pipl', 'china', 'data-transfers'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Contractual Requirements - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A cloud service provider\'s contract includes a limitation of liability clause capping damages at the annual contract value. From a security perspective, this **PRIMARILY** represents:',
                'options' => [
                    'Acceptable risk transfer',
                    'Risk that may exceed the cap for major breaches',
                    'Complete protection for the customer',
                    'Invalid contractual provision',
                ],
                'correct_options' => ['Risk that may exceed the cap for major breaches'],
                'justifications' => [
                    'Incorrect. The risk transfer may be insufficient for significant security incidents.',
                    'Correct! Major breaches can result in damages far exceeding annual contract values, leaving residual risk with the customer.',
                    'Incorrect. Liability caps provide limited, not complete, protection.',
                    'Incorrect. Liability limitations are generally valid but may not cover gross negligence.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Contract Law', 'Risk Management'],
                    'tags' => ['contracts', 'liability', 'risk-transfer'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Trade Secret Protection - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'An employee with access to trade secrets is leaving to join a competitor. Which legal mechanism would **BEST** protect the company\'s interests?',
                'options' => [
                    'Copyright registration',
                    'Non-disclosure and non-compete agreements',
                    'Patent application',
                    'Trademark filing',
                ],
                'correct_options' => ['Non-disclosure and non-compete agreements'],
                'justifications' => [
                    'Incorrect. Copyright doesn\'t protect trade secrets or prevent disclosure.',
                    'Correct! NDAs prevent disclosure of trade secrets while non-competes (where enforceable) prevent immediate competition.',
                    'Incorrect. Patents require public disclosure, defeating trade secret protection.',
                    'Incorrect. Trademarks protect brands, not confidential information.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'IP Trade Controls',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Trade Secret Law', 'Employment Agreements'],
                    'tags' => ['trade-secrets', 'nda', 'non-compete'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Regulatory Compliance Strategy - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'A fintech startup operating globally needs to design a compliance program covering PCI DSS, SOX, GDPR, and various national financial regulations. What approach would **BEST** balance compliance, cost, and operational efficiency?',
                'options' => [
                    'Implement each regulation\'s requirements separately',
                    'Create an integrated GRC framework with common controls',
                    'Outsource all compliance to third parties',
                    'Focus on the most punitive regulation only',
                ],
                'correct_options' => ['Create an integrated GRC framework with common controls'],
                'justifications' => [
                    'Incorrect. Separate implementations create redundancy and inefficiency.',
                    'Correct! An integrated GRC framework identifies common controls across regulations, reducing duplication while ensuring comprehensive compliance.',
                    'Incorrect. Core compliance responsibilities cannot be fully outsourced, and this doesn\'t address integration.',
                    'Incorrect. This leaves the organization non-compliant with other applicable regulations.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['GRC Frameworks', 'Regulatory Compliance'],
                    'tags' => ['grc', 'compliance-strategy', 'integrated-controls'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // POPIA Compliance - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company expanding into South Africa must comply with POPIA. How does POPIA\'s approach to direct marketing differ from GDPR?',
                'options' => [
                    'POPIA prohibits all direct marketing',
                    'POPIA requires opt-in for all direct marketing',
                    'POPIA allows opt-out approach for existing customers',
                    'POPIA has no direct marketing provisions',
                ],
                'correct_options' => ['POPIA allows opt-out approach for existing customers'],
                'justifications' => [
                    'Incorrect. POPIA permits direct marketing with appropriate consent mechanisms.',
                    'Incorrect. POPIA is less strict than GDPR for existing customer relationships.',
                    'Correct! Unlike GDPR\'s strict opt-in requirement, POPIA allows an opt-out approach for direct marketing to existing customers.',
                    'Incorrect. POPIA specifically addresses direct marketing in Section 69.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['POPIA', 'South African Privacy Law'],
                    'tags' => ['popia', 'direct-marketing', 'privacy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Criminal vs Civil - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security breach results in theft of customer data that is later used for identity theft. The affected customers want to sue the company. This would be what type of legal action?',
                'options' => [
                    'Criminal prosecution',
                    'Civil litigation',
                    'Administrative proceeding',
                    'Regulatory enforcement',
                ],
                'correct_options' => ['Civil litigation'],
                'justifications' => [
                    'Incorrect. Criminal prosecution is brought by the government, not private parties.',
                    'Correct! Customers suing for damages from a data breach is civil litigation between private parties.',
                    'Incorrect. Administrative proceedings are internal organizational actions.',
                    'Incorrect. Regulatory enforcement is conducted by government agencies, not customers.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Legal Systems', 'Civil Law'],
                    'tags' => ['civil-litigation', 'legal-action', 'data-breach'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Industry Standards - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A healthcare technology company must comply with both HIPAA and ISO 27001. How should they **BEST** approach implementing these requirements?',
                'options' => [
                    'Implement HIPAA first, then ISO 27001',
                    'Map common controls between both standards',
                    'Choose one standard to follow',
                    'Keep the implementations completely separate',
                ],
                'correct_options' => ['Map common controls between both standards'],
                'justifications' => [
                    'Incorrect. Sequential implementation misses opportunities for efficiency.',
                    'Correct! Mapping common controls allows efficient implementation of both standards while avoiding duplication of effort.',
                    'Incorrect. Both may be required - HIPAA by law and ISO 27001 by business needs.',
                    'Incorrect. Separate implementations create unnecessary redundancy and complexity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['HIPAA', 'ISO 27001', 'Compliance Mapping'],
                    'tags' => ['hipaa', 'iso27001', 'compliance-mapping'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Wassenaar Arrangement - Hard (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security company develops a new intrusion detection tool that uses advanced cryptanalysis. Under the Wassenaar Arrangement, this tool would **MOST LIKELY** be classified as:',
                'options' => [
                    'Unrestricted technology',
                    'Dual-use technology requiring export controls',
                    'Military technology banned from export',
                    'Consumer software exempt from controls',
                ],
                'correct_options' => ['Dual-use technology requiring export controls'],
                'justifications' => [
                    'Incorrect. Cryptanalysis tools are specifically controlled under Wassenaar.',
                    'Correct! The Wassenaar Arrangement classifies cryptanalysis tools as dual-use items subject to export controls.',
                    'Incorrect. It\'s dual-use, not purely military technology.',
                    'Incorrect. Security tools with cryptanalysis capabilities are not exempt.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'IP Trade Controls',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Wassenaar Arrangement', 'Export Controls'],
                    'tags' => ['wassenaar', 'export-controls', 'dual-use'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Right to be Forgotten - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A social media platform receives a "right to be forgotten" request under GDPR. The user\'s posts contain important historical information about public events. How should the platform **BEST** respond?',
                'options' => [
                    'Delete all content immediately',
                    'Refuse the request entirely',
                    'Balance erasure with freedom of expression and public interest',
                    'Only delete personal identifiers',
                ],
                'correct_options' => ['Balance erasure with freedom of expression and public interest'],
                'justifications' => [
                    'Incorrect. GDPR Article 17 includes exemptions that must be considered.',
                    'Incorrect. Valid erasure requests cannot be refused without justification.',
                    'Correct! GDPR requires balancing the right to erasure against freedom of expression and public interest in historical information.',
                    'Incorrect. This partial approach may not satisfy either the request or the exemptions.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['GDPR Article 17', 'Right to Erasure'],
                    'tags' => ['right-to-be-forgotten', 'gdpr', 'balancing-test'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Chain of Custody - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'During a forensic investigation, maintaining chain of custody is **CRITICAL** because:',
                'options' => [
                    'It speeds up the investigation process',
                    'It ensures evidence admissibility in court',
                    'It reduces storage costs',
                    'It simplifies evidence handling',
                ],
                'correct_options' => ['It ensures evidence admissibility in court'],
                'justifications' => [
                    'Incorrect. Chain of custody requirements often slow down the process due to documentation needs.',
                    'Correct! Proper chain of custody documentation is essential for evidence to be admissible in legal proceedings.',
                    'Incorrect. Chain of custody has no impact on storage costs.',
                    'Incorrect. Chain of custody actually complicates handling due to strict documentation requirements.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Digital Forensics', 'Evidence Law'],
                    'tags' => ['chain-of-custody', 'forensics', 'evidence'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // PCI DSS Scope - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company processes credit cards only through a third-party payment processor\'s iframe on their website. The company claims they are out of PCI DSS scope. This assessment is:',
                'options' => [
                    'Correct - no card data touches their systems',
                    'Incorrect - they still need SAQ A compliance',
                    'Correct - the processor handles all compliance',
                    'Incorrect - they need full PCI DSS Level 1',
                ],
                'correct_options' => ['Incorrect - they still need SAQ A compliance'],
                'justifications' => [
                    'Incorrect. Even with outsourced processing, merchants retain some compliance obligations.',
                    'Correct! Merchants using compliant third-party processors still must complete SAQ A and maintain basic security controls.',
                    'Incorrect. PCI DSS compliance cannot be fully outsourced; merchants retain responsibilities.',
                    'Incorrect. SAQ A is appropriate for this scenario, not full Level 1 compliance.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['PCI DSS', 'SAQ A'],
                    'tags' => ['pci-dss', 'compliance-scope', 'third-party'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // DMCA Safe Harbor - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A video hosting platform receives a DMCA takedown notice. To maintain safe harbor protection, they must:',
                'options' => [
                    'Investigate if the claim is valid before acting',
                    'Expeditiously remove the content upon proper notice',
                    'Contact the uploader for permission first',
                    'Only remove content after court order',
                ],
                'correct_options' => ['Expeditiously remove the content upon proper notice'],
                'justifications' => [
                    'Incorrect. Platforms must act on proper notices without investigating validity to maintain safe harbor.',
                    'Correct! DMCA safe harbor requires expeditious removal upon receiving proper takedown notice, without evaluating the claim\'s merit.',
                    'Incorrect. Contacting the uploader first could jeopardize safe harbor protection.',
                    'Incorrect. Waiting for court orders defeats the purpose of the DMCA notice system.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'IP Trade Controls',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['DMCA', '17 USC 512'],
                    'tags' => ['dmca', 'safe-harbor', 'copyright'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SOX Compliance - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Under Sarbanes-Oxley (SOX), which IT controls are **MOST** critical for compliance?',
                'options' => [
                    'Network perimeter security only',
                    'Financial system access controls and audit trails',
                    'Email encryption',
                    'Biometric authentication',
                ],
                'correct_options' => ['Financial system access controls and audit trails'],
                'justifications' => [
                    'Incorrect. SOX focuses on financial reporting controls, not just perimeter security.',
                    'Correct! SOX requires strong controls over financial systems including access management and comprehensive audit trails for financial data.',
                    'Incorrect. While email security is important, it\'s not a primary SOX requirement.',
                    'Incorrect. SOX doesn\'t mandate specific authentication methods like biometrics.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Sarbanes-Oxley Act', 'PCAOB'],
                    'tags' => ['sox', 'financial-controls', 'audit-trails'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Anonymization vs Pseudonymization - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A research organization wants to share medical data for studies while complying with GDPR. They are considering anonymization versus pseudonymization. Which statement is **MOST** accurate?',
                'options' => [
                    'Both techniques remove all GDPR obligations',
                    'Anonymized data falls outside GDPR scope, pseudonymized does not',
                    'Pseudonymization provides stronger protection than anonymization',
                    'GDPR treats both techniques identically',
                ],
                'correct_options' => ['Anonymized data falls outside GDPR scope, pseudonymized does not'],
                'justifications' => [
                    'Incorrect. Only properly anonymized data removes GDPR obligations.',
                    'Correct! Truly anonymized data where re-identification is impossible falls outside GDPR, while pseudonymized data remains personal data under GDPR.',
                    'Incorrect. Anonymization is stronger as it prevents any re-identification.',
                    'Incorrect. GDPR treats these techniques very differently in terms of applicable requirements.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['GDPR Recital 26', 'Article 29 WP Opinion'],
                    'tags' => ['anonymization', 'pseudonymization', 'gdpr'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Breach Response Coordination - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A multinational experiences a breach affecting EU, US, and Asia-Pacific customers. Different regions have conflicting requirements for public disclosure timing. The legal team should **FIRST**:',
                'options' => [
                    'Disclose immediately to all regions',
                    'Create a coordinated disclosure strategy balancing all requirements',
                    'Only notify the strictest jurisdiction',
                    'Wait for full investigation before any disclosure',
                ],
                'correct_options' => ['Create a coordinated disclosure strategy balancing all requirements'],
                'justifications' => [
                    'Incorrect. Premature disclosure might violate some jurisdictions\' requirements for accurate information.',
                    'Correct! A coordinated strategy ensures compliance with all applicable laws while maintaining consistent messaging and meeting various timing requirements.',
                    'Incorrect. This leaves the organization non-compliant in other jurisdictions.',
                    'Incorrect. Waiting could violate strict notification deadlines like GDPR\'s 72 hours.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Breach Notification Laws', 'Crisis Management'],
                    'tags' => ['breach-response', 'multi-jurisdiction', 'coordination'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // California Privacy Rights - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does the California Privacy Rights Act (CPRA) enhance the original CCPA?',
                'options' => [
                    'It removes the right to opt-out',
                    'It adds sensitive personal information category and new rights',
                    'It reduces business obligations',
                    'It only applies to online businesses',
                ],
                'correct_options' => ['It adds sensitive personal information category and new rights'],
                'justifications' => [
                    'Incorrect. CPRA strengthens, not weakens, consumer rights.',
                    'Correct! CPRA creates a new category for sensitive personal information with additional protections and adds rights like correction and limiting use.',
                    'Incorrect. CPRA increases business obligations with new requirements.',
                    'Incorrect. Like CCPA, CPRA applies to businesses meeting thresholds regardless of online/offline status.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['CPRA', 'California Privacy Law'],
                    'tags' => ['cpra', 'ccpa', 'california-privacy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Regulatory Investigation Response - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Your company receives a Civil Investigative Demand (CID) from the FTC regarding data security practices. The **BEST** initial response is to:',
                'options' => [
                    'Immediately provide all requested documents',
                    'Refuse to comply citing trade secrets',
                    'Engage counsel and assess the scope while preserving documents',
                    'Delete any incriminating information',
                ],
                'correct_options' => ['Engage counsel and assess the scope while preserving documents'],
                'justifications' => [
                    'Incorrect. Hasty responses without legal review can waive privileges or provide unnecessary information.',
                    'Incorrect. CIDs are legally enforceable; refusal requires valid legal grounds.',
                    'Correct! Engaging counsel ensures proper response while document preservation prevents spoliation claims.',
                    'Incorrect. Destroying evidence after receiving a CID is criminal obstruction of justice.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['FTC Act', 'Regulatory Investigations'],
                    'tags' => ['ftc', 'cid', 'regulatory-response'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // LGPD vs GDPR - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company compliant with GDPR is expanding to Brazil. Which aspect of LGPD requires **ADDITIONAL** consideration beyond GDPR compliance?',
                'options' => [
                    'Data subject rights are weaker',
                    'No data protection officer requirement',
                    'Legitimate interest basis differences and local representative requirement',
                    'LGPD is identical to GDPR',
                ],
                'correct_options' => ['Legitimate interest basis differences and local representative requirement'],
                'justifications' => [
                    'Incorrect. LGPD provides similar strong data subject rights as GDPR.',
                    'Incorrect. LGPD requires a DPO (Encarregado) similar to GDPR.',
                    'Correct! LGPD has different legitimate interest requirements and mandates a local representative for foreign companies, unlike GDPR.',
                    'Incorrect. While similar, LGPD has distinct requirements and interpretations.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['LGPD', 'Brazilian Privacy Law'],
                    'tags' => ['lgpd', 'brazil', 'privacy-comparison'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Copyright Fair Use - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security training company wants to use screenshots of malware interfaces in their commercial training materials. Under copyright law, this would **MOST LIKELY** be considered:',
                'options' => [
                    'Clear copyright infringement',
                    'Fair use for educational purposes',
                    'Requiring explicit permission from malware authors',
                    'Public domain usage',
                ],
                'correct_options' => ['Fair use for educational purposes'],
                'justifications' => [
                    'Incorrect. Educational use, especially for security training, often qualifies for fair use.',
                    'Correct! Using malware screenshots for security education likely qualifies as fair use, considering purpose, nature, amount, and market effect.',
                    'Incorrect. Malware authors rarely assert copyright, and fair use wouldn\'t require permission.',
                    'Incorrect. Malware interfaces aren\'t automatically public domain.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'IP Trade Controls',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Copyright Act', 'Fair Use Doctrine'],
                    'tags' => ['copyright', 'fair-use', 'education'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Attorney-Client Privilege - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'During an internal security investigation, the IT team discovers evidence of potential criminal activity and shares it with in-house counsel. This communication is:',
                'options' => [
                    'Not privileged because IT staff aren\'t attorneys',
                    'Potentially privileged if seeking legal advice',
                    'Always discoverable in litigation',
                    'Protected only if external counsel is involved',
                ],
                'correct_options' => ['Potentially privileged if seeking legal advice'],
                'justifications' => [
                    'Incorrect. Non-attorneys can have privileged communications when seeking legal advice from counsel.',
                    'Correct! Communications with in-house counsel seeking legal advice about discovered evidence can be protected by attorney-client privilege.',
                    'Incorrect. Properly established privilege protects against discovery, with limited exceptions.',
                    'Incorrect. Attorney-client privilege applies to in-house counsel communications too.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Attorney-Client Privilege', 'Legal Professional Privilege'],
                    'tags' => ['privilege', 'legal-advice', 'investigations'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Biometric Privacy - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company wants to implement facial recognition for building access in Illinois. Under the Biometric Information Privacy Act (BIPA), they must:',
                'options' => [
                    'Only notify employees it\'s being used',
                    'Obtain written consent and establish retention policies',
                    'Register with the state biometric database',
                    'Nothing special - BIPA doesn\'t apply to employers',
                ],
                'correct_options' => ['Obtain written consent and establish retention policies'],
                'justifications' => [
                    'Incorrect. BIPA requires more than just notification.',
                    'Correct! BIPA mandates written informed consent, published retention schedules, and destruction guidelines for biometric data.',
                    'Incorrect. BIPA doesn\'t require state registration.',
                    'Incorrect. BIPA applies to all private entities, including employers, collecting biometric data.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['BIPA', 'Illinois Privacy Law'],
                    'tags' => ['bipa', 'biometric-privacy', 'facial-recognition'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cloud Act - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A European company stores data in Azure (US-based provider) with servers in Germany. US law enforcement issues a warrant for this data under the CLOUD Act. What is the **MOST LIKELY** outcome?',
                'options' => [
                    'Microsoft cannot access EU-located data',
                    'Microsoft must comply unless qualifying for statutory exceptions',
                    'GDPR completely blocks such requests',
                    'The warrant is invalid for foreign-located data',
                ],
                'correct_options' => ['Microsoft must comply unless qualifying for statutory exceptions'],
                'justifications' => [
                    'Incorrect. The CLOUD Act requires US providers to produce data within their control regardless of location.',
                    'Correct! Under the CLOUD Act, US providers must comply with warrants for data they control, but can challenge based on comity analysis and conflicts of law.',
                    'Incorrect. GDPR doesn\'t override US legal obligations on US companies.',
                    'Incorrect. The CLOUD Act specifically addresses foreign-located data controlled by US providers.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['CLOUD Act', 'International Data Access'],
                    'tags' => ['cloud-act', 'cross-border', 'law-enforcement'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // DPA Selection - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A US company with no EU presence collects data from EU citizens through its website. Which Data Protection Authority (DPA) has jurisdiction for GDPR complaints?',
                'options' => [
                    'No DPA has jurisdiction over US companies',
                    'Any EU member state DPA where affected individuals reside',
                    'Only the Irish DPA as it handles most tech companies',
                    'The company must designate a lead DPA',
                ],
                'correct_options' => ['Any EU member state DPA where affected individuals reside'],
                'justifications' => [
                    'Incorrect. GDPR has extraterritorial reach covering foreign companies processing EU data.',
                    'Correct! Without an EU establishment, any DPA where affected data subjects reside can take enforcement action under GDPR.',
                    'Incorrect. Ireland\'s prominence is due to many tech companies being established there, not a general rule.',
                    'Incorrect. Only companies with EU establishments benefit from one-stop-shop lead DPA designation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['GDPR Article 56', 'DPA Jurisdiction'],
                    'tags' => ['gdpr', 'dpa', 'jurisdiction'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Regulatory Arbitrage - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'A startup wants to minimize regulatory burden while offering financial services globally. They consider incorporating in jurisdiction A, processing data in jurisdiction B, and serving customers in jurisdiction C. This strategy\'s **PRIMARY** risk is:',
                'options' => [
                    'Reduced operational costs',
                    'Enforcement actions from multiple regulators claiming jurisdiction',
                    'Simplified compliance requirements',
                    'Clear regulatory framework',
                ],
                'correct_options' => ['Enforcement actions from multiple regulators claiming jurisdiction'],
                'justifications' => [
                    'Incorrect. Complex structures often increase operational costs.',
                    'Correct! Regulatory arbitrage can trigger enforcement from multiple jurisdictions, each claiming authority based on different nexus points.',
                    'Incorrect. This structure complicates rather than simplifies compliance.',
                    'Incorrect. Multiple jurisdictions create overlapping and potentially conflicting requirements.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Regulatory Arbitrage', 'Jurisdictional Risk'],
                    'tags' => ['regulatory-arbitrage', 'jurisdiction', 'compliance-strategy'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Localization - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Russia\'s data localization law requires personal data of Russian citizens to be stored in Russia. For a global company, the **MOST** compliant and efficient approach is:',
                'options' => [
                    'Ignore the requirement if no physical presence in Russia',
                    'Store all global data in Russia',
                    'Implement data residency with primary storage in Russia and synchronized copies elsewhere',
                    'Block all Russian users',
                ],
                'correct_options' => ['Implement data residency with primary storage in Russia and synchronized copies elsewhere'],
                'justifications' => [
                    'Incorrect. Russia enforces data localization even against foreign companies serving Russian citizens.',
                    'Incorrect. This unnecessarily subjects all data to Russian jurisdiction.',
                    'Correct! Primary storage in Russia satisfies localization requirements while synchronized copies enable global operations.',
                    'Incorrect. This eliminates a market rather than achieving compliance.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Russian Federal Law 242-FZ', 'Data Localization'],
                    'tags' => ['data-localization', 'russia', 'data-residency'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // NIS2 Directive - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Under the EU\'s NIS2 Directive, which entities face **EXPANDED** cybersecurity obligations compared to the original NIS Directive?',
                'options' => [
                    'Only critical infrastructure operators',
                    'Only digital service providers',
                    'Medium and large entities in essential and important sectors',
                    'Only government agencies',
                ],
                'correct_options' => ['Medium and large entities in essential and important sectors'],
                'justifications' => [
                    'Incorrect. NIS2 significantly expands beyond traditional critical infrastructure.',
                    'Incorrect. NIS2 covers many more sectors than just digital services.',
                    'Correct! NIS2 expands scope to include medium and large entities across many essential and important sectors, not just critical operators.',
                    'Incorrect. NIS2 primarily targets private sector entities, not government agencies.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['NIS2 Directive', 'EU Cybersecurity'],
                    'tags' => ['nis2', 'eu-cybersecurity', 'compliance-scope'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Privacy Shield Invalidation - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'After the Schrems II decision invalidated Privacy Shield, companies relying on it for EU-US data transfers had to:',
                'options' => [
                    'Stop all data transfers immediately',
                    'Implement alternative transfer mechanisms like SCCs',
                    'Continue using Privacy Shield during grace period',
                    'Move all processing to the EU',
                ],
                'correct_options' => ['Implement alternative transfer mechanisms like SCCs'],
                'justifications' => [
                    'Incorrect. Alternative legal mechanisms could enable continued transfers.',
                    'Correct! Companies had to implement alternative mechanisms such as Standard Contractual Clauses with supplementary measures.',
                    'Incorrect. The invalidation was immediate with no grace period.',
                    'Incorrect. While an option, this wasn\'t required if alternative mechanisms were implemented.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Schrems II', 'Privacy Shield'],
                    'tags' => ['privacy-shield', 'schrems-ii', 'data-transfers'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Whistleblower Protections - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'An employee reports GDPR violations to the supervisory authority after internal reporting was ignored. Under EU whistleblower protections, the employer:',
                'options' => [
                    'Can terminate the employee for bypassing internal procedures',
                    'Cannot retaliate if the report was made in good faith',
                    'Must prove the employee acted maliciously',
                    'Can reduce the employee\'s responsibilities',
                ],
                'correct_options' => ['Cannot retaliate if the report was made in good faith'],
                'justifications' => [
                    'Incorrect. Whistleblower protections specifically prohibit retaliation for good faith reports.',
                    'Correct! EU Whistleblower Directive protects employees reporting breaches in good faith from any form of retaliation.',
                    'Incorrect. The burden is on the employer to show any adverse action wasn\'t retaliatory.',
                    'Incorrect. Any adverse change in conditions could constitute prohibited retaliation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['EU Whistleblower Directive', 'Employment Protection'],
                    'tags' => ['whistleblower', 'retaliation', 'gdpr-reporting'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // AI Act Compliance - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company develops an AI system for credit scoring. Under the EU AI Act, this system would be classified as:',
                'options' => [
                    'Minimal risk requiring no special measures',
                    'Limited risk requiring transparency',
                    'High risk requiring conformity assessment',
                    'Unacceptable risk and prohibited',
                ],
                'correct_options' => ['High risk requiring conformity assessment'],
                'justifications' => [
                    'Incorrect. Credit scoring significantly impacts individuals\' rights and opportunities.',
                    'Incorrect. The impact goes beyond limited risk categories.',
                    'Correct! AI systems used for creditworthiness assessment are explicitly listed as high-risk, requiring conformity assessment and ongoing compliance.',
                    'Incorrect. Credit scoring AI isn\'t prohibited but is heavily regulated as high-risk.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['EU AI Act', 'AI Regulation'],
                    'tags' => ['ai-act', 'credit-scoring', 'high-risk-ai'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Sanctions Compliance - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A software company discovers a customer on the OFAC sanctions list after they\'ve been using the service for months. The company should **IMMEDIATELY**:',
                'options' => [
                    'Continue service but monitor closely',
                    'Freeze the account and report to OFAC',
                    'Quietly terminate the service',
                    'Transfer the account to a non-US subsidiary',
                ],
                'correct_options' => ['Freeze the account and report to OFAC'],
                'justifications' => [
                    'Incorrect. Continuing service to sanctioned parties violates US law.',
                    'Correct! OFAC regulations require immediately freezing assets and filing a blocking report within 10 days.',
                    'Incorrect. Termination without reporting violates reporting obligations.',
                    'Incorrect. This constitutes sanctions evasion and is illegal.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'IP Trade Controls',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['OFAC Regulations', 'Sanctions Compliance'],
                    'tags' => ['ofac', 'sanctions', 'compliance-response'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Privacy Impact Assessment - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Under GDPR, a Data Protection Impact Assessment (DPIA) is **REQUIRED** when:',
                'options' => [
                    'Processing any personal data',
                    'Processing is likely to result in high risk to individuals',
                    'Using any new technology',
                    'Collecting employee data',
                ],
                'correct_options' => ['Processing is likely to result in high risk to individuals'],
                'justifications' => [
                    'Incorrect. Not all personal data processing requires a DPIA.',
                    'Correct! GDPR Article 35 mandates DPIAs when processing is likely to result in high risk to rights and freedoms.',
                    'Incorrect. New technology alone doesn\'t trigger DPIA requirements without high risk.',
                    'Incorrect. Standard employee data processing typically doesn\'t require a DPIA.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['GDPR Article 35', 'DPIA Guidelines'],
                    'tags' => ['dpia', 'gdpr', 'risk-assessment'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Consent Requirements - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A mobile app presents a single "Accept All" button for cookies, data collection, and marketing. Under GDPR, this consent mechanism is:',
                'options' => [
                    'Valid if clearly labeled',
                    'Invalid due to lack of granular choices',
                    'Valid if users can later withdraw consent',
                    'Invalid only for marketing consent',
                ],
                'correct_options' => ['Invalid due to lack of granular choices'],
                'justifications' => [
                    'Incorrect. Clear labeling doesn\'t overcome the requirement for specific consent.',
                    'Correct! GDPR requires granular consent options for different purposes; bundled consent is invalid.',
                    'Incorrect. The ability to withdraw doesn\'t validate improperly obtained consent.',
                    'Incorrect. The bundling invalidates consent for all purposes, not just marketing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['GDPR Article 7', 'EDPB Consent Guidelines'],
                    'tags' => ['consent', 'gdpr', 'granular-consent'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Digital Services Act - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Under the EU Digital Services Act (DSA), "Very Large Online Platforms" with over 45 million EU users must:',
                'options' => [
                    'Only remove illegal content when notified',
                    'Conduct systemic risk assessments and external audits',
                    'Share all user data with EU authorities',
                    'Block access from non-EU countries',
                ],
                'correct_options' => ['Conduct systemic risk assessments and external audits'],
                'justifications' => [
                    'Incorrect. VLOPs have proactive obligations beyond notice-and-takedown.',
                    'Correct! The DSA requires VLOPs to conduct annual systemic risk assessments and independent external audits.',
                    'Incorrect. DSA doesn\'t require blanket data sharing with authorities.',
                    'Incorrect. DSA doesn\'t mandate geographic access restrictions.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Digital Services Act', 'Platform Regulation'],
                    'tags' => ['dsa', 'vlop', 'platform-compliance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Regulatory Sandboxes - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A fintech startup wants to test innovative payment services that don\'t clearly fit existing regulations. The **BEST** approach for managing regulatory risk is:',
                'options' => [
                    'Launch first and seek forgiveness later',
                    'Apply for participation in a regulatory sandbox program',
                    'Operate from a jurisdiction with no regulations',
                    'Claim the innovation exempts them from compliance',
                ],
                'correct_options' => ['Apply for participation in a regulatory sandbox program'],
                'justifications' => [
                    'Incorrect. This approach risks significant penalties and enforcement actions.',
                    'Correct! Regulatory sandboxes allow controlled testing of innovations with regulatory guidance and limited liability.',
                    'Incorrect. Most jurisdictions have applicable regulations, and this doesn\'t address the primary market.',
                    'Incorrect. Innovation doesn\'t exempt companies from regulatory compliance.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Regulatory Sandboxes', 'Fintech Regulation'],
                    'tags' => ['regulatory-sandbox', 'fintech', 'innovation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Legal Privilege Waiver - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'During a security incident, the CISO shares the law firm\'s incident analysis report with cyber insurance carriers and a key customer under NDA. This action:',
                'options' => [
                    'Maintains privilege due to NDAs',
                    'Likely waives privilege through voluntary disclosure to third parties',
                    'Extends privilege to insurance carriers',
                    'Only waives privilege for the customer',
                ],
                'correct_options' => ['Likely waives privilege through voluntary disclosure to third parties'],
                'justifications' => [
                    'Incorrect. NDAs protect confidentiality but don\'t preserve legal privilege.',
                    'Correct! Voluntary disclosure to third parties, even under NDA, typically waives attorney-client privilege for the disclosed materials.',
                    'Incorrect. Insurance carriers are third parties; sharing doesn\'t extend privilege.',
                    'Incorrect. Privilege waiver generally applies to all disclosed content, not selectively.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Attorney-Client Privilege', 'Waiver Doctrine'],
                    'tags' => ['privilege-waiver', 'incident-response', 'legal-strategy'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Records Retention - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company\'s data retention policy conflicts with a new legal hold notice. Which takes precedence?',
                'options' => [
                    'The retention policy as it was established first',
                    'The legal hold notice overrides retention policies',
                    'Whichever has the shorter retention period',
                    'The IT department decides case by case',
                ],
                'correct_options' => ['The legal hold notice overrides retention policies'],
                'justifications' => [
                    'Incorrect. Legal obligations supersede internal policies.',
                    'Correct! Legal hold notices override standard retention policies to preserve potential evidence.',
                    'Incorrect. Legal holds require preservation regardless of time periods.',
                    'Incorrect. Legal holds are mandatory, not discretionary.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Records Management', 'Legal Hold'],
                    'tags' => ['retention-policy', 'legal-hold', 'precedence'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // BCRs vs SCCs - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A multinational corporation is evaluating Binding Corporate Rules (BCRs) versus Standard Contractual Clauses (SCCs) for intra-group data transfers. BCRs would be **MOST** advantageous when:',
                'options' => [
                    'Only occasional transfers occur',
                    'The company has few entities',
                    'Frequent complex transfers occur across many entities',
                    'Quick implementation is needed',
                ],
                'correct_options' => ['Frequent complex transfers occur across many entities'],
                'justifications' => [
                    'Incorrect. BCRs involve significant investment unsuitable for occasional transfers.',
                    'Incorrect. BCRs are most valuable for companies with many entities.',
                    'Correct! BCRs provide flexibility for frequent, complex intra-group transfers across multiple entities, justifying the implementation effort.',
                    'Incorrect. BCR approval typically takes 6-18 months versus quick SCC implementation.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['BCRs', 'SCCs', 'GDPR Chapter 5'],
                    'tags' => ['bcrs', 'sccs', 'data-transfer-mechanisms'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Forensic Readiness - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'To ensure forensic readiness for potential legal proceedings, an organization should **PRIMARILY** focus on:',
                'options' => [
                    'Purchasing expensive forensic tools',
                    'Training all staff in forensic procedures',
                    'Establishing evidence preservation procedures and audit logging',
                    'Hiring external forensic experts',
                ],
                'correct_options' => ['Establishing evidence preservation procedures and audit logging'],
                'justifications' => [
                    'Incorrect. Tools are less important than procedures and data availability.',
                    'Incorrect. Specialized training for all staff is unnecessary and impractical.',
                    'Correct! Proper evidence preservation procedures and comprehensive audit logging are fundamental to forensic readiness.',
                    'Incorrect. External experts can\'t help without properly preserved evidence.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['ISO 27043', 'Forensic Readiness'],
                    'tags' => ['forensic-readiness', 'evidence-preservation', 'audit-logging'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Extraterritorial Reach - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which privacy regulation is known for having the broadest extraterritorial reach?',
                'options' => [
                    'CCPA',
                    'GDPR',
                    'PIPEDA',
                    'HIPAA',
                ],
                'correct_options' => ['GDPR'],
                'justifications' => [
                    'Incorrect. CCPA primarily affects businesses with California connections.',
                    'Correct! GDPR applies to any organization processing EU residents\' data, regardless of the organization\'s location.',
                    'Incorrect. PIPEDA is Canadian law with limited extraterritorial application.',
                    'Incorrect. HIPAA applies to US healthcare entities and their business associates.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['GDPR Article 3', 'Territorial Scope'],
                    'tags' => ['gdpr', 'extraterritorial', 'jurisdiction'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Regulatory Technical Standards - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'The European Banking Authority mandates Strong Customer Authentication (SCA) under PSD2. A payment provider claims their biometric-only authentication meets SCA requirements. This claim is:',
                'options' => [
                    'Valid - biometrics are inherently strong',
                    'Invalid - SCA requires two independent factors',
                    'Valid - if the biometric is sufficiently sophisticated',
                    'Invalid - only passwords meet SCA requirements',
                ],
                'correct_options' => ['Invalid - SCA requires two independent factors'],
                'justifications' => [
                    'Incorrect. Single factor authentication, even biometric, doesn\'t meet SCA.',
                    'Correct! SCA requires at least two independent factors from: knowledge (something you know), possession (something you have), or inherence (something you are).',
                    'Incorrect. Sophistication doesn\'t overcome the two-factor requirement.',
                    'Incorrect. SCA accepts various factor types, not just passwords.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['PSD2', 'RTS on SCA', 'EBA Guidelines'],
                    'tags' => ['psd2', 'sca', 'authentication-requirements'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Compliance by Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'A global platform must architect a system complying with GDPR\'s right to erasure, CCPA\'s "do not sell," and various data localization laws while maintaining performance. The **MOST** effective architectural approach is:',
                'options' => [
                    'Centralized database with regional filters',
                    'Federated architecture with policy-driven data governance',
                    'Separate systems for each jurisdiction',
                    'Blockchain-based immutable storage',
                ],
                'correct_options' => ['Federated architecture with policy-driven data governance'],
                'justifications' => [
                    'Incorrect. Centralized storage complicates localization compliance and selective erasure.',
                    'Correct! Federated architecture with policy engines can dynamically apply jurisdiction-specific rules while maintaining unified operations.',
                    'Incorrect. Separate systems create operational complexity and data inconsistency.',
                    'Incorrect. Immutable storage fundamentally conflicts with erasure requirements.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Privacy Engineering', 'System Architecture'],
                    'tags' => ['compliance-architecture', 'privacy-engineering', 'system-design'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Regulatory Compliance Drivers - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What are the primary drivers for regulatory compliance requirements in an organization?',
                'options' => [
                    'Ethical and financial requirements',
                    'Geographic location and industry sector',
                    'Geographic location and market share',
                    'Customer expectations and contractual obligations',
                ],
                'correct_options' => ['Geographic location and industry sector'],
                'justifications' => [
                    'While ethical and financial considerations are important, they are not the primary drivers for regulatory compliance. Regulatory requirements are often imposed by external authorities based on specific criteria.',
                    'The primary drivers for regulatory compliance are the geographic location of the organization and the industry sector in which it operates. Different regions have different laws and regulations, and various industry sectors have specific regulatory requirements that organizations must comply with to operate legally and ethically.',
                    'Market share does not typically drive regulatory compliance. Regulatory requirements are based on geographic location and industry sector, regardless of the organization\'s market share.',
                    'While customer expectations and contractual obligations can influence an organization\'s practices, they are not the primary drivers for regulatory compliance. Compliance requirements are typically mandated by external regulatory bodies based on location and industry.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Regulatory Compliance', 'Jurisdictional Requirements'],
                    'tags' => ['compliance-drivers', 'regulations', 'jurisdiction'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Patent Protection for Algorithms - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Your company has developed a unique software algorithm that significantly improves data processing speeds. You want to ensure this innovation is protected from being copied or used by competitors. Which type of Intellectual Property (IP) protection is MOST appropriate to secure your rights?',
                'options' => [
                    'Trademark',
                    'Patent',
                    'Trade Secret',
                    'Copyright',
                ],
                'correct_options' => ['Patent'],
                'justifications' => [
                    'Trademarks protect brand names, logos, and other identifiers of the source of goods or services. They do not protect algorithms or technical innovations.',
                    'Patents provide protection for new, useful, and non-obvious inventions, including algorithms and software processes. By obtaining a patent, you can secure exclusive rights to the algorithm, preventing others from making, using, or selling the patented invention without permission.',
                    'Trade secrets protect information that is not generally known and that a business keeps confidential to gain an advantage over competitors. While this is an option, it requires maintaining the secrecy of the algorithm, which can be challenging.',
                    'Copyright protects original works of authorship, such as literary and artistic works, including software code. However, it does not protect the functional aspects of the software, such as algorithms or processes.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'IP Compliance Contractual',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Patent Law', 'Intellectual Property Protection'],
                    'tags' => ['patents', 'algorithms', 'ip-protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IP Types Matching - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Match the following types of intellectual property (IP) with their definitions: Patent, Copyright, Trademark, Trade Secret',
                'options' => [
                    'Patent: Protection for confidential business information; Copyright: Protection for inventions; Trademark: Protection for original works; Trade Secret: Protection for symbols and names',
                    'Patent: Protection for inventions, granting exclusive rights to the inventor; Copyright: Protection for original works of authorship; Trademark: Protection for symbols, names, and slogans; Trade Secret: Protection for confidential business information',
                    'Patent: Protection for original works; Copyright: Protection for symbols and names; Trademark: Protection for inventions; Trade Secret: Protection for business methods',
                    'Patent: Protection for symbols and names; Copyright: Protection for confidential information; Trademark: Protection for inventions; Trade Secret: Protection for original works',
                ],
                'correct_options' => ['Patent: Protection for inventions, granting exclusive rights to the inventor; Copyright: Protection for original works of authorship; Trademark: Protection for symbols, names, and slogans; Trade Secret: Protection for confidential business information'],
                'justifications' => [
                    'Incorrect. This incorrectly matches all four types of intellectual property with the wrong definitions.',
                    'Correct! Patent protects inventions granting exclusive rights; Copyright protects original works of authorship; Trademark protects symbols, names, and slogans used to identify goods or services; Trade Secret protects confidential business information that provides a competitive edge.',
                    'Incorrect. This mismatches patents with original works and trademarks with inventions, among other errors.',
                    'Incorrect. This completely misaligns all intellectual property types with incorrect definitions.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'IP Compliance Contractual',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Intellectual Property Types', 'IP Definitions'],
                    'tags' => ['ip-types', 'definitions', 'matching'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // MikeRoweSoft Trademark Case - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Mike Rowe, a Canadian teenager, started a small web design business and registered the domain name MikeRoweSoft.com. The name was a pun on his own name, making it sound similar to Microsoft. In response, Microsoft sent a cease-and-desist letter to Mike Rowe, demanding that he give up the domain name. Microsoft is concerned about a potential violation of which type of intellectual property right?',
                'options' => [
                    'Patent infringement',
                    'Copyright infringement',
                    'Trademark infringement',
                    'Trade secret violation',
                ],
                'correct_options' => ['Trademark infringement'],
                'justifications' => [
                    'Patents protect inventions and processes. The issue here is not about an invention but about the use of a name similar to an established brand.',
                    'Copyrights protect original works of authorship, such as literary, musical, and artistic works. This case does not involve the copying of such works.',
                    'Trademarks protect brand names, logos, and other identifiers that distinguish goods or services. Microsoft is concerned that the domain name MikeRoweSoft.com could cause confusion among consumers, making them believe it is associated with Microsoft. This is a classic example of potential trademark infringement.',
                    'Trade secrets protect confidential business information. This case does not involve the unauthorized use of confidential information.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'IP Compliance Contractual',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Trademark Law', 'Domain Name Disputes', 'Microsoft v. MikeRoweSoft'],
                    'tags' => ['trademark-infringement', 'domain-disputes', 'case-study'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Automatic Copyright Protection - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In which type of intellectual property (IP), protection is automatically granted upon creation?',
                'options' => [
                    'Copyright',
                    'Patent',
                    'Trademark',
                    'Trade Secret',
                ],
                'correct_options' => ['Copyright'],
                'justifications' => [
                    'Copyright protection is automatically granted to original works upon their creation, without the need for registration or other formalities. This includes literary, artistic, musical, and other creative works.',
                    'Patents require a formal application and examination process to grant protection for inventions.',
                    'Trademarks require registration to protect distinctive signs, logos, and symbols used in commerce.',
                    'Trade secrets require reasonable steps to maintain secrecy and do not receive automatic protection.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'IP Compliance Contractual',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Copyright Law', 'Automatic Protection'],
                    'tags' => ['copyright', 'automatic-protection', 'ip-basics'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Copyright Protection Scope - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Jennifer has written a book on environmental sustainability. Her lawyer informed her that copyright is granted automatically upon creation. However, her lawyer advises her to register the copyright for additional legal benefits. Copyright protection is designed to safeguard which of the following?',
                'options' => [
                    'The expression of the ideas in the book',
                    'The physical copy of the book',
                    'The digital copy of the book',
                    'The accuracy of the book content',
                ],
                'correct_options' => ['The expression of the ideas in the book'],
                'justifications' => [
                    'Copyright protection is designed to safeguard the specific expression of ideas. This includes the way the ideas are articulated and presented in the book, protecting Jennifer\'s original written content from unauthorized copying or use.',
                    'While the physical book can be protected as a physical asset, copyright itself protects the content rather than the physical manifestation. The physical copy can be protected through other means, such as physical security or insurance.',
                    'Similar to the physical copy, copyright protection extends to the content of the digital copy, not the digital file itself. The digital file can be protected through digital rights management (DRM) and other technical measures.',
                    'Copyright does not protect the accuracy or truthfulness of the content. It only protects the original expression of the content.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'IP Compliance Contractual',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Copyright Law', 'Expression vs Ideas'],
                    'tags' => ['copyright-scope', 'expression-protection', 'ideas'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // EULA Understanding - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Your organization has purchased software from a company and signed an End-User License Agreement (EULA). What does this agreement typically mean for the end users?',
                'options' => [
                    'End users have the right to use the software',
                    'End users gain ownership of the intellectual property (IP)',
                    'End users acquired a share in the company',
                    'End users are indemnified against any claims of software misuse',
                ],
                'correct_options' => ['End users have the right to use the software'],
                'justifications' => [
                    'An End-User License Agreement (EULA) typically grants the end users the right to use the software according to the terms and conditions specified in the agreement. It does not transfer ownership of the software or the intellectual property.',
                    'This statement is incorrect. A EULA does not transfer ownership of the software or its intellectual property to the end users. It only provides a license to use the software.',
                    'This statement is incorrect. Signing a EULA does not involve acquiring shares or any ownership interest in the software company.',
                    'While some EULAs may include indemnification clauses, the primary purpose of a EULA is to define the terms of use for the software. Indemnification against claims of misuse is not a typical feature of all EULAs.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'IP Compliance Contractual',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Software Licensing', 'EULA', 'License Agreements'],
                    'tags' => ['eula', 'software-licensing', 'user-rights'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Trade Secret Duration - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'For how long can an organization claim ownership of a trade secret?',
                'options' => [
                    'As long as the trade secret remains confidential',
                    '20 years, renewable indefinitely',
                    '20 years, with no option for renewal',
                    'Forever after one-time registration',
                ],
                'correct_options' => ['As long as the trade secret remains confidential'],
                'justifications' => [
                    'Trade secrets are protected for as long as they remain confidential and provide a competitive advantage. There is no time limit on this protection, but it requires the organization to take reasonable steps to maintain the secrecy of the information.',
                    'This is incorrect as it pertains to patents. Trade secrets do not have a fixed term and are not renewable.',
                    'This is incorrect as it pertains to patents. Trade secrets are not limited to a 20-year period and do not follow this model.',
                    'Trade secrets do not require registration and are not protected through registration. Their protection depends on maintaining their confidentiality.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'IP Compliance Contractual',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Trade Secret Law', 'IP Duration'],
                    'tags' => ['trade-secrets', 'ip-duration', 'confidentiality'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Trademark Duration - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'For how long can an organization claim ownership of a trademark?',
                'options' => [
                    'As long as the trademark remains in use',
                    '20 years, renewable indefinitely',
                    '20 years, with no option for renewal',
                    'Forever after one-time registration',
                ],
                'correct_options' => ['As long as the trademark remains in use'],
                'justifications' => [
                    'Trademarks can be maintained indefinitely as long as they are actively used in commerce and the necessary renewal fees and documentation are submitted within required intervals.',
                    'This statement is incorrect as it pertains to patents, not trademarks. Patents typically last for 20 years and can be subject to specific renewal processes, but trademarks are not governed by this rule.',
                    'This is incorrect. Trademarks are not limited to a 20-year period and can be renewed indefinitely as long as they are in use.',
                    'This statement is incorrect. While trademarks can last indefinitely, they require regular renewal and must continue to be used in commerce to retain protection.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'IP Compliance Contractual',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Trademark Law', 'IP Duration'],
                    'tags' => ['trademarks', 'ip-duration', 'renewal'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Trade Secret Protection Controls - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following is NOT an appropriate control to protect trade secrets?',
                'options' => [
                    'Non-disclosure agreements (NDAs)',
                    'Registration',
                    'Need to know',
                    'Encryption',
                ],
                'correct_options' => ['Registration'],
                'justifications' => [
                    'NDAs are commonly used to protect trade secrets by legally binding individuals to confidentiality regarding proprietary information.',
                    'Trade secrets are not protected through registration. Registration is typically used for intellectual property protection like patents or trademarks. Trade secrets rely on confidentiality and do not require formal registration.',
                    'Implementing a need-to-know policy is an effective way to protect trade secrets by ensuring that only authorized individuals have access to sensitive information.',
                    'Encryption is an appropriate control to protect trade secrets by securing the data and making it unreadable to unauthorized users.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'IP Compliance Contractual',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Trade Secret Protection', 'Security Controls'],
                    'tags' => ['trade-secret-controls', 'protection-methods', 'registration'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // GDPR Right to be Forgotten - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following statements accurately describes the Right to be Forgotten under the GDPR?',
                'options' => [
                    'The data subject can demand the immediate deletion of their personal data by the data controller without any conditions',
                    'The data subject has the right to obtain from the data controller the erasure of personal data concerning them without undue delay, under certain conditions',
                    'The data subject can request the deletion of their personal data, and the data controller must comply only if the data is inaccurate',
                    'The data subject\'s request for erasure of their personal data must always be approved by a supervisory authority before the data controller can act on it',
                ],
                'correct_options' => ['The data subject has the right to obtain from the data controller the erasure of personal data concerning them without undue delay, under certain conditions'],
                'justifications' => [
                    'This statement is not accurate. The Right to be Forgotten under GDPR is not unconditional and is subject to specific conditions.',
                    'This statement accurately describes the Right to be Forgotten. The right allows data subjects to request the erasure of their personal data under specific conditions, such as when the data is no longer necessary for the purpose it was collected, if the data subject withdraws consent, or if the data has been unlawfully processed.',
                    'This statement is incorrect because the Right to be Forgotten encompasses more conditions than just the inaccuracy of data. Other conditions include the data no longer being necessary for the purposes for which it was collected, the data subject withdrawing consent, and the data being processed unlawfully.',
                    'This statement is incorrect. The data controller does not require the approval of a supervisory authority to act on a data subject\'s request for erasure. The data controller must comply with the request under the specified conditions without needing external approval.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['GDPR Article 17', 'Right to Erasure'],
                    'tags' => ['gdpr', 'right-to-be-forgotten', 'data-erasure'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // GDPR Data Portability - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following best defines the Right to Data Portability under the GDPR?',
                'options' => [
                    'The right to alter personal data in a commonly utilized format',
                    'The right to transmit personal data to another controller without obstruction',
                    'The right to erase personal data held by any data processor',
                    'The right to extract personal data in an open-access format',
                ],
                'correct_options' => ['The right to transmit personal data to another controller without obstruction'],
                'justifications' => [
                    'This statement is incorrect. The Right to Data Portability does not pertain to altering data but to transferring it.',
                    'This statement accurately defines the Right to Data Portability. Under the GDPR, data subjects have the right to receive their personal data in a structured, commonly used, and machine-readable format and to transmit that data to another controller without hindrance from the original controller.',
                    'This statement describes the Right to Erasure or Right to be Forgotten, not the Right to Data Portability.',
                    'While this statement is close, it does not fully capture the essence of data portability, which includes the right to transfer the data to another controller.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['GDPR Article 20', 'Data Portability'],
                    'tags' => ['gdpr', 'data-portability', 'data-transfer'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // GDPR Core Principles - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following is NOT a core GDPR principle regarding the use of personal data?',
                'options' => [
                    'Lawfulness, Fairness, and Transparency',
                    'Data Minimization',
                    'Purpose Limitation',
                    'Data Portability',
                ],
                'correct_options' => ['Data Portability'],
                'justifications' => [
                    'This is a core GDPR principle that ensures personal data is processed lawfully, fairly, and in a transparent manner in relation to the data subject.',
                    'This is a core GDPR principle that ensures personal data is adequate, relevant, and limited to what is necessary in relation to the purposes for which they are processed.',
                    'This is a core GDPR principle that ensures personal data is collected for specified, explicit, and legitimate purposes and not further processed in a manner that is incompatible with those purposes.',
                    'While data portability is a right under the GDPR, it is not considered a core principle. The core principles focus on the broader guidelines and restrictions on the processing of personal data, whereas data portability is a specific right provided to data subjects.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['GDPR Article 5', 'Core Principles'],
                    'tags' => ['gdpr', 'core-principles', 'data-protection'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Administrative Investigation for Policy Violations - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'An employee at ABC Corporation has been reported for violating the company\'s internal policies. The management needs to conduct an investigation to examine these violations and determine the appropriate course of action. Which type of investigation is specifically designed to examine violations of an organization\'s policies?',
                'options' => [
                    'Criminal Investigation',
                    'Civil Investigation',
                    'Regulatory Investigation',
                    'Administrative Investigation',
                ],
                'correct_options' => ['Administrative Investigation'],
                'justifications' => [
                    'A criminal investigation involves probing into potential violations of criminal law. This is not suitable for internal policy violations unless the actions are illegal.',
                    'A civil investigation typically pertains to disputes between individuals or organizations regarding legal rights and obligations, often involving lawsuits. This is not directly related to internal policy violations.',
                    'A regulatory investigation is conducted to ensure compliance with laws and regulations imposed by government bodies. Internal policy violations do not generally fall under this category unless they also violate regulatory requirements.',
                    'An administrative investigation is specifically designed to examine violations of an organization\'s internal policies and procedures. It involves reviewing the conduct of employees and determining if there has been a breach of company policies, making it the most appropriate type for this situation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Administrative Investigations', 'Internal Policy Compliance'],
                    'tags' => ['administrative-investigation', 'policy-violations', 'internal-investigations'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Civil Investigation for Patent Violations - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Tech Innovations Inc., has discovered that one of its competitors may be infringing on one of its patented technologies. To address this potential patent violation, the company needs to determine the most appropriate type of investigation to pursue. Which type of investigation is most suitable for examining a patent violation?',
                'options' => [
                    'Criminal Investigation',
                    'Civil Investigation',
                    'Regulatory Investigation',
                    'Administrative Investigation',
                ],
                'correct_options' => ['Civil Investigation'],
                'justifications' => [
                    'A criminal investigation involves examining potential violations of criminal law. Patent infringements are generally civil matters and do not fall under criminal jurisdiction unless there is evidence of criminal activity, such as fraud or counterfeiting.',
                    'A civil investigation is the most appropriate type for examining patent violations. Patent infringement cases typically involve legal disputes over intellectual property rights, which are resolved through civil litigation to determine liability and seek remedies such as damages or injunctions.',
                    'A regulatory investigation pertains to ensuring compliance with government regulations and laws. Patent infringements do not typically involve regulatory bodies unless there are specific industry regulations related to patents.',
                    'An administrative investigation deals with internal matters within an organization, such as policy violations. Patent infringement by an external competitor would not be addressed through an administrative investigation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'IP Compliance Contractual',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Patent Law', 'Civil Investigations', 'IP Litigation'],
                    'tags' => ['civil-investigation', 'patent-infringement', 'intellectual-property'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Criminal Investigation for Trade Secret Theft - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A manufacturing company, Precision Components Inc., has discovered that an employee has allegedly stolen a trade secret and shared it with a competitor. The management needs to conduct an investigation to uncover the truth and determine the appropriate course of action. What is the MOST suitable type of investigation for this situation?',
                'options' => [
                    'Criminal Investigation',
                    'Civil Investigation',
                    'Regulatory Investigation',
                    'Administrative Investigation',
                ],
                'correct_options' => ['Criminal Investigation'],
                'justifications' => [
                    'Stealing and sharing trade secrets can be considered a criminal offense under laws such as the Economic Espionage Act in the United States. This type of investigation would involve law enforcement and could lead to criminal charges against the employee and potentially the competitor.',
                    'A civil investigation could also be appropriate if the company wishes to pursue damages or an injunction against the employee and the competitor. However, it typically follows or is parallel to a criminal investigation in such serious matters.',
                    'Regulatory investigations are typically concerned with compliance with specific industry regulations and laws. While regulatory bodies may be interested in the case, they are not the primary avenue for addressing theft of trade secrets.',
                    'An administrative investigation would be conducted internally to determine if company policies were violated and to decide on disciplinary actions. However, given the serious nature of trade secret theft, an administrative investigation alone would not be sufficient.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'IP Compliance Contractual',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Economic Espionage Act', 'Trade Secret Protection', 'Criminal Investigations'],
                    'tags' => ['criminal-investigation', 'trade-secret-theft', 'economic-espionage'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // PCI DSS Industry-Standard Investigation - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'An investigation into violations of PCI DSS (Payment Card Industry Data Security Standard) is MOST likely to be performed as:',
                'options' => [
                    'Regulatory Investigation',
                    'Criminal Investigation',
                    'Civil Investigation',
                    'Industry-standard Investigation',
                ],
                'correct_options' => ['Industry-standard Investigation'],
                'justifications' => [
                    'Although PCI DSS is not a law, investigations into its violations are often treated similarly to regulatory investigations because they are based on contractual obligations. These investigations can lead to fines or sanctions if non-compliance is found.',
                    'PCI DSS violations are typically not handled as criminal investigations unless there is evidence of illegal activities such as fraud or theft involved.',
                    'Civil investigations usually involve disputes between parties over rights and obligations, which is not the primary focus of PCI DSS compliance checks.',
                    'PCI DSS is an industry standard that mandates compliance through contractual obligations. Investigations are conducted by independent third parties to ensure adherence to these standards, similar to how regulatory investigations are performed.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['PCI DSS', 'Industry Standards', 'Compliance Investigations'],
                    'tags' => ['pci-dss', 'industry-standard-investigation', 'compliance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Breach Regulatory Investigation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company has experienced a data breach that exposed customer information, primarily due to insufficient security controls. To address the incident and determine the necessary actions, which type of investigation is MOST appropriate?',
                'options' => [
                    'Regulatory investigation',
                    'Criminal investigation',
                    'Civil investigation',
                    'Administrative investigation',
                ],
                'correct_options' => ['Regulatory investigation'],
                'justifications' => [
                    'A regulatory investigation is appropriate for addressing compliance with laws and regulations regarding data protection and privacy. Given the data breach exposed customer information, it is likely subject to regulatory scrutiny to ensure the company meets required standards and to determine any penalties or corrective actions.',
                    'A criminal investigation would be appropriate if there were indications of criminal activities, such as hacking or data theft. However, if the breach was primarily due to insufficient security controls rather than criminal activity, a criminal investigation may not be the primary focus.',
                    'A civil investigation might be appropriate if there were legal disputes between parties, such as customers suing the company for damages resulting from the data breach. However, this type of investigation typically follows after regulatory and internal investigations.',
                    'An administrative investigation would involve an internal review of policies, procedures, and employee actions related to the breach. While important for internal corrective actions, it may not address external regulatory requirements and compliance issues.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Data Breach Response', 'Regulatory Compliance', 'Privacy Laws'],
                    'tags' => ['regulatory-investigation', 'data-breach', 'privacy-compliance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Collection Consent Regulatory Investigation - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company has been accused of failing to obtain proper consent for data collection and processing from its customers. What type of investigation is MOST appropriate for this situation, who will initiate it, and what is the potential punishment?',
                'options' => [
                    'Criminal Investigation, initiated by law enforcement agencies, with potential imprisonment',
                    'Civil Investigation, initiated by affected individuals or groups, with potential financial compensation',
                    'Regulatory Investigation, initiated by regulatory agencies, with potential fines and sanctions',
                    'Administrative Investigation, initiated by the company\'s leadership, with potential internal disciplinary actions',
                ],
                'correct_options' => ['Regulatory Investigation, initiated by regulatory agencies, with potential fines and sanctions'],
                'justifications' => [
                    'While data protection violations can sometimes lead to criminal charges, the primary response to failing to obtain proper consent for data collection is usually handled through regulatory or civil channels rather than criminal prosecution.',
                    'Affected individuals or groups may initiate civil lawsuits for compensation if their data privacy rights have been violated. However, this type of investigation focuses more on seeking damages rather than enforcing regulatory compliance.',
                    'Regulatory agencies, such as the Data Protection Authorities (DPAs) under the General Data Protection Regulation (GDPR) in Europe, are responsible for ensuring compliance with data protection laws. They initiate regulatory investigations and can impose fines and sanctions for non-compliance, making this the most appropriate response for failing to obtain proper consent for data collection.',
                    'An internal administrative investigation might address company policy violations, but it does not address the legal and regulatory implications of data privacy breaches.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['GDPR', 'Data Protection Authorities', 'Consent Requirements'],
                    'tags' => ['regulatory-investigation', 'data-consent', 'gdpr-enforcement'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Insider Trading Criminal Investigation - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Insider trading occurs when individuals buy or sell stocks based on non-public, material information. What type of investigation is MOST appropriate, who will initiate it, and what is the potential punishment?',
                'options' => [
                    'Criminal Investigation, initiated by law enforcement agencies, with potential imprisonment and fines',
                    'Civil Investigation, initiated by affected investors, with potential financial compensation',
                    'Regulatory Investigation, initiated by regulatory bodies, with potential fines and sanctions',
                    'Administrative Investigation, initiated by the company\'s internal compliance team, with potential employment termination',
                ],
                'correct_options' => ['Criminal Investigation, initiated by law enforcement agencies, with potential imprisonment and fines'],
                'justifications' => [
                    'Insider trading is a serious offense that violates securities laws. It often results in criminal investigations led by law enforcement agencies, such as the FBI in the United States. The potential punishments for those found guilty include imprisonment and significant fines.',
                    'Affected investors may file civil lawsuits seeking compensation for damages resulting from insider trading. However, this is usually secondary to the criminal and regulatory actions taken by the authorities.',
                    'Regulatory bodies such as the Securities and Exchange Commission (SEC) in the United States typically initiate investigations into insider trading. They can impose fines and sanctions on individuals and entities involved in insider trading. However, regulatory investigations are often conducted in parallel with criminal investigations.',
                    'While a company\'s internal compliance team may conduct an administrative investigation to determine if insider trading occurred within the organization, the potential punishments are limited to employment termination and do not address the legal ramifications.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulatory, and Compliance',
                    'references' => ['Securities Laws', 'SEC Enforcement', 'Insider Trading Regulations'],
                    'tags' => ['criminal-investigation', 'insider-trading', 'securities-fraud'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Investigation Outcomes Mapping - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following options correctly matches the typical punishments/outcomes for these investigation types: Criminal → Civil → Regulatory → Administrative (in that order)?',
                'options' => [
                    'Prison sentence → Financial penalty → Disciplinary action → Financial restitution',
                    'Prison sentence → Financial restitution → Financial penalty → Disciplinary action',
                    'Financial restitution → Disciplinary action → Prison sentence → Financial penalty',
                    'Disciplinary action → Financial penalty → Prison sentence → Financial restitution',
                ],
                'correct_options' => ['Prison sentence → Financial restitution → Financial penalty → Disciplinary action'],
                'justifications' => [
                    'Incorrect. This incorrectly maps the outcomes. Financial penalties are typically associated with regulatory investigations (not civil), and financial restitution is associated with civil investigations (not administrative). The correct order should be: Criminal (prison), Civil (restitution), Regulatory (fines), Administrative (discipline).',
                    'Correct! This properly matches each investigation type with its typical outcome: Criminal investigations can result in prison sentences (criminal penalties), Civil investigations lead to financial restitution (compensation to victims), Regulatory investigations impose financial penalties (fines for non-compliance), and Administrative investigations result in disciplinary actions (employment consequences).',
                    'Incorrect. This completely reverses the typical outcomes. Financial restitution is a civil remedy, not a criminal one. Prison sentences result from criminal investigations, not regulatory ones. The mapping shows a fundamental misunderstanding of legal proceedings.',
                    'Incorrect. This starts with administrative outcomes (disciplinary action) when the question asks for criminal first. It also misplaces all other outcomes, showing confusion about the different legal frameworks and their consequences.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulations, Investigations and Compliance',
                    'subdomain' => 'Types of Investigations',
                    'references' => ['Investigation Types', 'Legal Outcomes', 'Compliance Enforcement'],
                    'tags' => ['investigations', 'criminal', 'civil', 'regulatory', 'administrative', 'legal-outcomes'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                    'exam_importance' => 'high',
                    'prerequisite_knowledge' => ['Four types of investigations', 'Legal frameworks', 'Compliance basics'],
                    'related_concepts' => ['Due process', 'Legal jurisdiction', 'Burden of proof', 'Evidence handling'],
                    'key_points' => [
                        'Criminal: Government vs Individual → Prison/Criminal penalties',
                        'Civil: Individual vs Individual → Financial compensation',
                        'Regulatory: Agency vs Organization → Fines/Sanctions',
                        'Administrative: Internal/Employment → Job-related consequences',
                    ],
                    'common_mistakes' => [
                        'Confusing civil restitution with regulatory fines',
                        'Thinking administrative can lead to prison',
                        'Mixing up civil and criminal procedures',
                    ],
                ]),
                'status' => 'draft',
            ],

            // GDPR/HIPAA Jurisdiction - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'An EU citizen is traveling in the United States and requires medical attention. During the visit, a U.S.-based hospital collects the individual\'s personal and medical data for treatment purposes. Which of the following statements is TRUE regarding the hospital\'s data protection obligations?',
                'options' => [
                    'The U.S. hospital must comply with the EU GDPR because the patient is an EU citizen.',
                    'The U.S. hospital must adhere to both GDPR and HIPAA due to the dual nature of the data (EU citizenship and medical information).',
                    'The U.S. hospital must comply with HIPAA, not GDPR, as the data processing occurs in the U.S. for domestic healthcare purposes.',
                    'The U.S. hospital can share the data with third parties without consent since the patient is a foreign national.',
                ],
                'correct_options' => ['The U.S. hospital must comply with HIPAA, not GDPR, as the data processing occurs in the U.S. for domestic healthcare purposes.'],
                'justifications' => [
                    'Incorrect. GDPR does not automatically apply to U.S.-based organizations solely because the data belongs to an EU citizen. GDPR\'s territorial scope requires either processing within the EU or targeting EU residents with goods/services, neither of which applies to emergency medical care in the U.S.',
                    'Incorrect. While HIPAA governs medical data in the U.S., GDPR does not apply to data processed domestically in the U.S. for local healthcare services, even if the individual is an EU citizen. The hospital only needs to comply with HIPAA.',
                    'Correct! HIPAA governs healthcare data protection within the U.S., and since the data processing occurs locally for healthcare purposes without targeting EU residents or monitoring their behavior, GDPR does not apply. The citizenship of the patient is irrelevant to GDPR\'s territorial scope.',
                    'Incorrect and illegal. HIPAA strictly prohibits sharing patient data without consent or legal justification, regardless of the patient\'s nationality. Foreign nationals have the same privacy rights under HIPAA as U.S. citizens when receiving healthcare in the U.S.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Privacy Data Protection',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulations, Investigations and Compliance',
                    'subdomain' => 'Data Protection Laws',
                    'references' => ['GDPR Article 3', 'HIPAA Privacy Rule', 'Territorial Scope'],
                    'tags' => ['gdpr', 'hipaa', 'jurisdiction', 'healthcare', 'data-protection'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                    'exam_importance' => 'high',
                    'prerequisite_knowledge' => ['GDPR territorial scope', 'HIPAA covered entities', 'Data protection principles'],
                    'key_concepts' => [
                        'GDPR applies based on location of processing or targeting, not citizenship',
                        'HIPAA applies to all healthcare data processed by U.S. covered entities',
                        'Patient nationality does not affect privacy rights under HIPAA',
                    ],
                    'common_misconceptions' => [
                        'GDPR follows EU citizens globally',
                        'Foreign nationals have fewer privacy rights',
                        'Multiple laws always apply to cross-border scenarios',
                    ],
                ]),
                'status' => 'draft',
            ],

            // Trade Secret Criminal Investigation - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A disgruntled employee at a technology firm illegally downloads trade secrets and shares them with a competitor. The incident is discovered during routine security monitoring, and the company has evidence of unauthorized access and data exfiltration. What type of investigation is MOST appropriate, who will initiate it, and what is the potential punishment?',
                'options' => [
                    'Criminal Investigation, initiated by law enforcement agencies, with potential imprisonment and fines',
                    'Civil Investigation, initiated by affected investors, with potential financial compensation',
                    'Regulatory Investigation, initiated by regulatory bodies, with potential fines and sanctions',
                    'Administrative Investigation, initiated by the company\'s compliance team, with potential employment termination',
                ],
                'correct_options' => ['Criminal Investigation, initiated by law enforcement agencies, with potential imprisonment and fines'],
                'justifications' => [
                    'Correct! Stealing trade secrets and sharing them with competitors constitutes a criminal offense under laws like the Economic Espionage Act (18 U.S.C. §§ 1831-1839) in the U.S. and similar laws globally. Law enforcement agencies (FBI, police) would investigate, and convictions can result in significant prison sentences (up to 10-15 years) and substantial fines.',
                    'Incorrect. While civil suits may follow (company suing the employee and/or competitor for damages), investors don\'t initiate investigations. Civil actions seek monetary compensation but cannot result in imprisonment. The criminal nature of trade secret theft takes precedence.',
                    'Incorrect. Regulatory investigations apply when there are violations of specific regulations overseen by agencies (SEC, FTC, etc.). Trade secret theft is primarily a criminal matter unless it also involves regulated data or securities fraud.',
                    'Incorrect. While the company will likely conduct an internal investigation and terminate the employee, administrative investigations cannot address the criminal aspects or pursue legal prosecution. They\'re limited to employment-related consequences.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Legal Regulatory Investigations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Legal, Regulations, Investigations and Compliance',
                    'subdomain' => 'Intellectual Property Protection',
                    'references' => ['Economic Espionage Act', 'Trade Secret Theft', 'Criminal Investigations'],
                    'tags' => ['trade-secrets', 'criminal-investigation', 'intellectual-property', 'data-theft'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                    'exam_importance' => 'high',
                    'prerequisite_knowledge' => ['Types of investigations', 'Trade secret law', 'IP protection'],
                    'investigation_flow' => [
                        '1. Internal discovery and evidence preservation',
                        '2. Report to law enforcement',
                        '3. Criminal investigation by FBI/police',
                        '4. Potential parallel civil litigation',
                        '5. Internal administrative actions',
                    ],
                    'related_laws' => [
                        'U.S.: Economic Espionage Act, Defend Trade Secrets Act',
                        'EU: Trade Secrets Directive',
                        'International: TRIPS Agreement',
                    ],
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
            $this->command->info("✅ Seeded {$createdCount} Legal, Regulatory, and Compliance questions successfully!");

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Failed to seed questions: '.$e->getMessage());
            throw $e;
        }
    }
}
