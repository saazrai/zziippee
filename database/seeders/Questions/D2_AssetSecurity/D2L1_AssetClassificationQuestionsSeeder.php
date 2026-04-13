<?php

namespace Database\Seeders\Questions\D2_AssetSecurity;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D2L1_AssetClassificationQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D2L1 Asset Classification Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Government Classification Systems (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'A government contractor receives a document marked "NATO RESTRICTED". This classification level is equivalent to which US classification?',
                'options' => [
                    'Unclassified',
                    'For Official Use Only (FOUO)',
                    'Confidential',
                    'Secret',
                ],
                'correct_options' => ['For Official Use Only (FOUO)'],
                'justifications' => [
                    'Incorrect. NATO RESTRICTED is above unclassified.',
                    'Correct! NATO RESTRICTED is equivalent to FOUO/CUI, protecting information from public disclosure but below Confidential.',
                    'Incorrect. Confidential is equivalent to NATO CONFIDENTIAL.',
                    'Incorrect. Secret is equivalent to NATO SECRET.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['NATO Classification', 'International Equivalence'],
                    'tags' => ['nato', 'classification-equivalence'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The "Formerly Restricted Data" (FRD) classification category specifically relates to:',
                'options' => [
                    'Any previously classified information',
                    'Nuclear weapons design information removed from RD category',
                    'Expired confidential documents',
                    'Declassified military operations',
                ],
                'correct_options' => ['Nuclear weapons design information removed from RD category'],
                'justifications' => [
                    'Incorrect. FRD is specific to nuclear information.',
                    'Correct! FRD is nuclear weapons-related information jointly determined by DOE and DoD to be removed from Restricted Data category.',
                    'Incorrect. FRD is not about document expiration.',
                    'Incorrect. FRD specifically relates to nuclear information.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Atomic Energy Act', 'Special Categories'],
                    'tags' => ['frd', 'nuclear-classification'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A defense contractor must implement a system to handle Controlled Unclassified Information (CUI). The minimum requirement is:',
                'options' => [
                    'Air-gapped networks only',
                    'NIST SP 800-171 compliance',
                    'Top Secret clearance facility',
                    'FIPS 140-3 Level 4 HSMs',
                ],
                'correct_options' => ['NIST SP 800-171 compliance'],
                'justifications' => [
                    'Incorrect. Air-gapping is not required for CUI.',
                    'Correct! NIST SP 800-171 provides the security requirements for protecting CUI in non-federal systems.',
                    'Incorrect. CUI does not require cleared facilities.',
                    'Incorrect. This level of cryptographic protection exceeds CUI requirements.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['CUI Program', 'NIST SP 800-171'],
                    'tags' => ['cui', 'compliance-requirements'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Special Access Program (SAP) information requires which additional protection beyond Top Secret?',
                'options' => [
                    'Only password protection',
                    'Compartmentalization and need-to-know lists',
                    'Longer retention periods',
                    'Public key encryption',
                ],
                'correct_options' => ['Compartmentalization and need-to-know lists'],
                'justifications' => [
                    'Incorrect. SAP requires much more than passwords.',
                    'Correct! SAP information is compartmentalized with formal access lists beyond normal Top Secret requirements.',
                    'Incorrect. SAP doesn\'t change retention requirements.',
                    'Incorrect. Encryption type isn\'t what makes SAP special.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Special Access Programs', 'Compartmentalization'],
                    'tags' => ['sap', 'compartmented-information'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The "Sources and Methods" classification marking indicates:',
                'options' => [
                    'Scientific research data',
                    'Intelligence collection capabilities',
                    'Open source information',
                    'Historical archives',
                ],
                'correct_options' => ['Intelligence collection capabilities'],
                'justifications' => [
                    'Incorrect. This marking is for intelligence, not general research.',
                    'Correct! Sources and Methods protects information about intelligence gathering capabilities and human sources.',
                    'Incorrect. Open source doesn\'t need this protection.',
                    'Incorrect. Historical information uses different markings.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Intelligence Classifications', 'SCI Markings'],
                    'tags' => ['intelligence', 'sources-methods'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'When aggregating multiple Confidential documents, the resulting compilation may need to be classified as:',
                'options' => [
                    'Unclassified',
                    'Remain Confidential',
                    'Secret or higher',
                    'For Official Use Only',
                ],
                'correct_options' => ['Secret or higher'],
                'justifications' => [
                    'Incorrect. Aggregation increases, not decreases classification.',
                    'Incorrect. Combined information often reveals more than individual pieces.',
                    'Correct! Aggregation of lower-classified information can reveal patterns requiring higher classification.',
                    'Incorrect. FOUO is below Confidential.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Classification Aggregation', 'Compilation Effects'],
                    'tags' => ['aggregation', 'classification-elevation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The classification authority has determined information should be "NOFORN". This means:',
                'options' => [
                    'No foreign nationals regardless of clearance',
                    'No forensic analysis allowed',
                    'No formal review needed',
                    'No forwarding permitted',
                ],
                'correct_options' => ['No foreign nationals regardless of clearance'],
                'justifications' => [
                    'Correct! NOFORN (No Foreign Nationals) restricts access from all foreign nationals even with appropriate clearances.',
                    'Incorrect. NOFORN is about nationality, not analysis type.',
                    'Incorrect. NOFORN doesn\'t affect review requirements.',
                    'Incorrect. NOFORN is about foreign access, not distribution.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Dissemination Controls', 'NOFORN'],
                    'tags' => ['noforn', 'dissemination-markings'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Original Classification Authority (OCA) designation is required to:',
                'options' => [
                    'View classified information',
                    'Make initial classification decisions',
                    'Store classified materials',
                    'Destroy classified documents',
                ],
                'correct_options' => ['Make initial classification decisions'],
                'justifications' => [
                    'Incorrect. Viewing requires clearance, not OCA.',
                    'Correct! Only OCAs can make original determinations about what information requires classification.',
                    'Incorrect. Storage doesn\'t require OCA authority.',
                    'Incorrect. Destruction follows procedures, doesn\'t need OCA.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Classification Authority', 'OCA Responsibilities'],
                    'tags' => ['oca', 'classification-authority'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'COSMIC Top Secret is the highest classification level used by:',
                'options' => [
                    'United Nations',
                    'NATO',
                    'European Union',
                    'INTERPOL',
                ],
                'correct_options' => ['NATO'],
                'justifications' => [
                    'Incorrect. UN uses different classification schemes.',
                    'Correct! COSMIC Top Secret is NATO\'s highest classification level for alliance information.',
                    'Incorrect. EU uses EU Top Secret.',
                    'Incorrect. INTERPOL has its own classification system.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['NATO Classifications', 'COSMIC'],
                    'tags' => ['nato', 'cosmic-classification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Sensitive Compartmented Information Facilities (SCIFs) are required for:',
                'options' => [
                    'All classified information',
                    'SCI and SAP information',
                    'Confidential information only',
                    'Unclassified meetings',
                ],
                'correct_options' => ['SCI and SAP information'],
                'justifications' => [
                    'Incorrect. Not all classified info requires SCIFs.',
                    'Correct! SCIFs are specially constructed facilities required for handling SCI and SAP materials.',
                    'Incorrect. Confidential can be handled in less restrictive areas.',
                    'Incorrect. SCIFs are for highly classified information.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['SCIF Requirements', 'Physical Security'],
                    'tags' => ['scif', 'sci-facilities'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Commercial Classification Schemes (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'A financial services company classifies customer account numbers as "Restricted". A data analyst needs this data for fraud analysis. The BEST approach is:',
                'options' => [
                    'Grant temporary unrestricted access',
                    'Provide tokenized data for analysis',
                    'Downgrade classification for analytics',
                    'Deny access to maintain security',
                ],
                'correct_options' => ['Provide tokenized data for analysis'],
                'justifications' => [
                    'Incorrect. Unrestricted access violates classification requirements.',
                    'Correct! Tokenization allows analysis while maintaining data protection and classification requirements.',
                    'Incorrect. Classification shouldn\'t be changed for convenience.',
                    'Incorrect. This prevents legitimate business needs.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Commercial Classification', 'Data Tokenization'],
                    'tags' => ['restricted-data', 'tokenization'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A healthcare organization must classify patient diagnosis codes. Under their scheme, this would be:',
                'options' => [
                    'Public - codes are standardized',
                    'Internal - for staff use only',
                    'Confidential - linked to patient identity',
                    'Restricted - highest sensitivity',
                ],
                'correct_options' => ['Confidential - linked to patient identity'],
                'justifications' => [
                    'Incorrect. While codes are standard, patient linkage makes them sensitive.',
                    'Incorrect. This undervalues the sensitivity of health information.',
                    'Correct! Diagnosis codes linked to patients are PHI requiring Confidential classification.',
                    'Incorrect. Restricted is typically reserved for the most sensitive data like genetic information.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Healthcare Classification', 'PHI'],
                    'tags' => ['healthcare', 'phi-classification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A law firm\'s classification scheme includes "Attorney-Client Privileged". This classification primarily protects against:',
                'options' => [
                    'Unauthorized internal access',
                    'Legal discovery requirements',
                    'Data breaches',
                    'Regulatory audits',
                ],
                'correct_options' => ['Legal discovery requirements'],
                'justifications' => [
                    'Incorrect. While it limits access, the primary purpose is legal protection.',
                    'Correct! Attorney-client privilege classification protects communications from legal discovery and subpoenas.',
                    'Incorrect. All classified data needs breach protection.',
                    'Incorrect. Privilege doesn\'t prevent regulatory oversight.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Legal Classifications', 'Attorney-Client Privilege'],
                    'tags' => ['legal-privilege', 'discovery-protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A technology company classifies its source code. The classification should be based on:',
                'options' => [
                    'Lines of code count',
                    'Programming language used',
                    'Competitive advantage and IP value',
                    'Developer seniority level',
                ],
                'correct_options' => ['Competitive advantage and IP value'],
                'justifications' => [
                    'Incorrect. Code volume doesn\'t determine sensitivity.',
                    'Incorrect. Language choice doesn\'t affect classification.',
                    'Correct! Source code classification should reflect its business value and competitive advantage.',
                    'Incorrect. Developer level is irrelevant to code sensitivity.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['IP Classification', 'Source Code Protection'],
                    'tags' => ['source-code', 'ip-classification'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A retail company\'s customer purchase history should be classified considering:',
                'options' => [
                    'Only the total amount spent',
                    'Privacy laws and competitive intelligence value',
                    'Storage costs',
                    'Database performance',
                ],
                'correct_options' => ['Privacy laws and competitive intelligence value'],
                'justifications' => [
                    'Incorrect. Amount alone doesn\'t determine classification.',
                    'Correct! Purchase history has both privacy implications and competitive value requiring appropriate classification.',
                    'Incorrect. Technical costs don\'t drive classification.',
                    'Incorrect. Performance is a technical, not classification concern.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Customer Data Classification', 'Privacy Considerations'],
                    'tags' => ['customer-data', 'privacy-classification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A pharmaceutical company\'s drug formula would typically be classified as:',
                'options' => [
                    'Public after patent filing',
                    'Internal Use Only',
                    'Highly Restricted/Trade Secret',
                    'Confidential',
                ],
                'correct_options' => ['Highly Restricted/Trade Secret'],
                'justifications' => [
                    'Incorrect. Patents publish some info but not complete formulas.',
                    'Incorrect. This undervalues critical IP.',
                    'Correct! Drug formulas are crown jewels requiring highest commercial classification.',
                    'Incorrect. Confidential is insufficient for such valuable IP.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Trade Secret Classification', 'Pharmaceutical IP'],
                    'tags' => ['trade-secrets', 'pharmaceutical'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A company\'s Board meeting minutes discussing potential acquisitions should be classified as:',
                'options' => [
                    'Public after the meeting',
                    'Internal distribution',
                    'Highly Confidential with limited access',
                    'Unclassified',
                ],
                'correct_options' => ['Highly Confidential with limited access'],
                'justifications' => [
                    'Incorrect. M&A discussions must remain secret.',
                    'Incorrect. Too broad distribution for sensitive strategy.',
                    'Correct! M&A discussions require strict confidentiality to prevent insider trading and competitive harm.',
                    'Incorrect. Strategic discussions are always classified.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Board Materials', 'M&A Confidentiality'],
                    'tags' => ['board-minutes', 'merger-acquisition'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Employee salary information in a commercial organization is typically classified to prevent:',
                'options' => [
                    'Tax evasion',
                    'Internal morale issues and privacy violations',
                    'Regulatory fines',
                    'Accounting errors',
                ],
                'correct_options' => ['Internal morale issues and privacy violations'],
                'justifications' => [
                    'Incorrect. Classification doesn\'t relate to tax compliance.',
                    'Correct! Salary data is classified to protect employee privacy and prevent workplace disruption.',
                    'Incorrect. While regulations exist, this isn\'t the primary driver.',
                    'Incorrect. Classification doesn\'t prevent accounting mistakes.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['HR Data Classification', 'Employee Privacy'],
                    'tags' => ['salary-data', 'employee-privacy'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A company\'s incident response playbook should be classified as:',
                'options' => [
                    'Public for transparency',
                    'Restricted to security team only',
                    'Internal with need-to-know',
                    'Unclassified',
                ],
                'correct_options' => ['Restricted to security team only'],
                'justifications' => [
                    'Incorrect. Playbooks reveal security vulnerabilities.',
                    'Correct! IR playbooks contain sensitive response procedures that could be exploited if widely known.',
                    'Incorrect. Too broad access for sensitive security procedures.',
                    'Incorrect. Security procedures require classification.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Security Documentation', 'IR Playbooks'],
                    'tags' => ['incident-response', 'security-classification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A bank\'s anti-money laundering (AML) algorithms should be classified as:',
                'options' => [
                    'Public for regulatory compliance',
                    'Highly Restricted',
                    'Internal Use',
                    'Confidential shared with regulators',
                ],
                'correct_options' => ['Highly Restricted'],
                'justifications' => [
                    'Incorrect. Publishing would help criminals evade detection.',
                    'Correct! AML algorithms must be highly restricted to prevent criminals from learning detection methods.',
                    'Incorrect. Too broad access for such sensitive methods.',
                    'Incorrect. Even regulator sharing should be carefully controlled.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['AML Systems', 'Algorithm Protection'],
                    'tags' => ['aml', 'algorithm-classification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Classification Roles and Responsibilities (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'The Information Owner has delegated day-to-day classification decisions to a team lead. This person becomes the:',
                'options' => [
                    'Information Custodian',
                    'Classification Coordinator',
                    'Data Steward',
                    'Security Administrator',
                ],
                'correct_options' => ['Data Steward'],
                'justifications' => [
                    'Incorrect. Custodians implement technical controls, not classification decisions.',
                    'Incorrect. This is not a standard role title.',
                    'Correct! Data Stewards are delegated classification authority and make day-to-day decisions on behalf of owners.',
                    'Incorrect. Security administrators implement controls, not classification.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Data Stewardship', 'Delegated Authority'],
                    'tags' => ['data-steward', 'classification-roles'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A database administrator refuses to implement encryption because they disagree with the data classification. The correct response is:',
                'options' => [
                    'The DBA can override classification decisions',
                    'Escalate to enforce owner\'s classification requirements',
                    'Compromise on a lower classification',
                    'Let the DBA decide technical controls',
                ],
                'correct_options' => ['Escalate to enforce owner\'s classification requirements'],
                'justifications' => [
                    'Incorrect. DBAs are custodians who must follow classification requirements.',
                    'Correct! Classification decisions by owners must be enforced; custodians cannot override them.',
                    'Incorrect. Classification is not negotiable by implementers.',
                    'Incorrect. Custodians implement required controls, not determine them.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Role Boundaries', 'Classification Enforcement'],
                    'tags' => ['custodian-responsibilities', 'role-conflict'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'When a data owner leaves the organization, classification authority should:',
                'options' => [
                    'Automatically transfer to IT department',
                    'Transfer to designated successor or supervisor',
                    'Remain vacant until replacement hired',
                    'Default to public classification',
                ],
                'correct_options' => ['Transfer to designated successor or supervisor'],
                'justifications' => [
                    'Incorrect. IT provides technical support, not business ownership.',
                    'Correct! Ownership must transfer to ensure continuous classification authority and decision-making.',
                    'Incorrect. Vacant ownership creates security gaps.',
                    'Incorrect. Classification doesn\'t change with ownership.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Ownership Transfer', 'Succession Planning'],
                    'tags' => ['ownership-transfer', 'succession'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The classification review board discovers 30% of documents are overclassified. The PRIMARY concern is:',
                'options' => [
                    'Storage costs',
                    'Reduced operational efficiency and collaboration',
                    'Audit findings',
                    'User complaints',
                ],
                'correct_options' => ['Reduced operational efficiency and collaboration'],
                'justifications' => [
                    'Incorrect. Cost is secondary to operational impact.',
                    'Correct! Overclassification creates unnecessary barriers to legitimate business activities and collaboration.',
                    'Incorrect. While relevant, operational impact is primary.',
                    'Incorrect. User satisfaction is secondary to business impact.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Classification Review', 'Overclassification Impact'],
                    'tags' => ['overclassification', 'operational-efficiency'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A project team needs data from multiple owners with different classifications. Who determines the classification for the combined dataset?',
                'options' => [
                    'The project manager',
                    'The highest classification owner',
                    'All owners must agree on classification',
                    'IT security team',
                ],
                'correct_options' => ['All owners must agree on classification'],
                'justifications' => [
                    'Incorrect. Project managers don\'t have classification authority.',
                    'Incorrect. One owner cannot decide for others\' data.',
                    'Correct! When combining data from multiple owners, all must agree on appropriate classification for the aggregate.',
                    'Incorrect. Security implements but doesn\'t determine classification.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Multi-Owner Data', 'Classification Agreement'],
                    'tags' => ['data-aggregation', 'multiple-owners'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The data protection officer (DPO) role in classification is primarily to:',
                'options' => [
                    'Classify all personal data',
                    'Advise on privacy implications of classifications',
                    'Override business classifications',
                    'Approve all classification decisions',
                ],
                'correct_options' => ['Advise on privacy implications of classifications'],
                'justifications' => [
                    'Incorrect. DPOs advise but don\'t typically classify.',
                    'Correct! DPOs provide guidance on privacy laws and requirements affecting classification decisions.',
                    'Incorrect. DPOs advise but cannot override business decisions.',
                    'Incorrect. Approval remains with data owners.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['DPO Role', 'Privacy Advisory'],
                    'tags' => ['dpo', 'privacy-classification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'In a data classification RACI matrix, who is "Accountable" for classification decisions?',
                'options' => [
                    'Data custodian',
                    'Information owner',
                    'End users',
                    'Security team',
                ],
                'correct_options' => ['Information owner'],
                'justifications' => [
                    'Incorrect. Custodians are responsible for implementation.',
                    'Correct! Information owners are accountable for classification decisions and their consequences.',
                    'Incorrect. Users are informed, not accountable.',
                    'Incorrect. Security team consults and implements.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['RACI Matrix', 'Accountability'],
                    'tags' => ['raci', 'accountability'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A business unit claims they cannot afford controls for their Restricted data. The appropriate response is:',
                'options' => [
                    'Lower the classification to match budget',
                    'Waive control requirements',
                    'Accept risk or find alternative controls',
                    'Exempt the business unit',
                ],
                'correct_options' => ['Accept risk or find alternative controls'],
                'justifications' => [
                    'Incorrect. Budget doesn\'t determine data sensitivity.',
                    'Incorrect. Required controls cannot be waived for convenience.',
                    'Correct! The business must formally accept risk or implement compensating controls within budget.',
                    'Incorrect. No exemptions from classification requirements.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Risk Acceptance', 'Compensating Controls'],
                    'tags' => ['budget-constraints', 'risk-acceptance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The legal department insists all contracts be classified as "Legal Hold". This is:',
                'options' => [
                    'A valid classification level',
                    'A retention requirement, not classification',
                    'The same as Confidential',
                    'Higher than Restricted',
                ],
                'correct_options' => ['A retention requirement, not classification'],
                'justifications' => [
                    'Incorrect. Legal Hold is not a classification level.',
                    'Correct! Legal Hold is a retention directive preventing deletion, separate from sensitivity classification.',
                    'Incorrect. These are different concepts.',
                    'Incorrect. Legal Hold isn\'t a classification level.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Legal Hold', 'Retention vs Classification'],
                    'tags' => ['legal-hold', 'retention'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'During a merger, two companies have incompatible classification schemes. The FIRST step should be:',
                'options' => [
                    'Force adoption of acquirer\'s scheme',
                    'Create classification mapping/crosswalk',
                    'Declassify all information',
                    'Maintain separate schemes permanently',
                ],
                'correct_options' => ['Create classification mapping/crosswalk'],
                'justifications' => [
                    'Incorrect. Forcing change without analysis risks misclassification.',
                    'Correct! A mapping/crosswalk allows understanding equivalencies before harmonizing schemes.',
                    'Incorrect. Declassification would expose sensitive data.',
                    'Incorrect. Permanent separation hinders integration.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Ownership Accountability',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Merger Integration', 'Classification Harmonization'],
                    'tags' => ['merger', 'classification-mapping'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Labeling and Handling Requirements (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Electronic documents with classification banners embedded in headers/footers provide which advantage?',
                'options' => [
                    'Reduced file size',
                    'Persistent marking through copying/printing',
                    'Better search performance',
                    'Automatic encryption',
                ],
                'correct_options' => ['Persistent marking through copying/printing'],
                'justifications' => [
                    'Incorrect. Banners slightly increase file size.',
                    'Correct! Embedded banners ensure classification markings persist when documents are copied, printed, or excerpted.',
                    'Incorrect. Banners don\'t affect search capabilities.',
                    'Incorrect. Marking and encryption are separate controls.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Handling Requirements',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Electronic Labeling', 'Persistent Marking'],
                    'tags' => ['digital-marking', 'classification-banners'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A classified email with attachments requires marking on:',
                'options' => [
                    'Subject line only',
                    'Body only',
                    'Subject, body, and each attachment',
                    'First attachment only',
                ],
                'correct_options' => ['Subject, body, and each attachment'],
                'justifications' => [
                    'Incorrect. All components need marking.',
                    'Incorrect. Missing subject and attachment marking.',
                    'Correct! Every component must be individually marked to ensure proper handling if separated.',
                    'Incorrect. All attachments require individual marking.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Handling Requirements',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Email Classification', 'Attachment Marking'],
                    'tags' => ['email-marking', 'attachment-classification'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Portion marking within a document is required when:',
                'options' => [
                    'The document exceeds 10 pages',
                    'Different sections have different classifications',
                    'Multiple authors contributed',
                    'External distribution is planned',
                ],
                'correct_options' => ['Different sections have different classifications'],
                'justifications' => [
                    'Incorrect. Page count doesn\'t determine portion marking needs.',
                    'Correct! Portion marking identifies varying classification levels within a single document.',
                    'Incorrect. Authorship doesn\'t require portion marking.',
                    'Incorrect. Distribution doesn\'t trigger portion marking.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Handling Requirements',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Portion Marking', 'Mixed Classification'],
                    'tags' => ['portion-marking', 'document-sections'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Removable media containing classified data must have:',
                'options' => [
                    'Encryption only',
                    'Physical labels only',
                    'Both physical labels and encryption',
                    'Digital watermarks',
                ],
                'correct_options' => ['Both physical labels and encryption'],
                'justifications' => [
                    'Incorrect. Physical marking is also required.',
                    'Incorrect. Encryption is also required for classified data.',
                    'Correct! Removable media needs visible labels for handling and encryption for data protection.',
                    'Incorrect. Watermarks alone are insufficient.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Handling Requirements',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Media Labeling', 'Removable Media'],
                    'tags' => ['removable-media', 'physical-labels'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Color-coded classification labels (e.g., RED for Secret) provide:',
                'options' => [
                    'Legal compliance only',
                    'Instant visual recognition for proper handling',
                    'Encryption key identification',
                    'Access control lists',
                ],
                'correct_options' => ['Instant visual recognition for proper handling'],
                'justifications' => [
                    'Incorrect. Color coding goes beyond compliance to usability.',
                    'Correct! Color coding enables quick identification and reduces handling errors through visual cues.',
                    'Incorrect. Colors don\'t relate to encryption.',
                    'Incorrect. Colors indicate classification, not access lists.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Handling Requirements',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Visual Marking', 'Color Coding'],
                    'tags' => ['color-coding', 'visual-classification'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Dynamic classification marking that changes based on user clearance is called:',
                'options' => [
                    'Adaptive classification',
                    'Polyinstantiation',
                    'Role-based marking',
                    'Contextual labeling',
                ],
                'correct_options' => ['Polyinstantiation'],
                'justifications' => [
                    'Incorrect. This is not a standard term.',
                    'Correct! Polyinstantiation allows different classification views of same data based on user clearance level.',
                    'Incorrect. This describes access, not classification display.',
                    'Incorrect. This is not the correct technical term.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Handling Requirements',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Polyinstantiation', 'Dynamic Classification'],
                    'tags' => ['polyinstantiation', 'dynamic-marking'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Clean desk policy for classified materials requires:',
                'options' => [
                    'Locking away all papers nightly',
                    'Securing classified materials when unattended',
                    'Digital documents only',
                    'Shredding all documents daily',
                ],
                'correct_options' => ['Securing classified materials when unattended'],
                'justifications' => [
                    'Incorrect. Only classified materials need securing, not all papers.',
                    'Correct! Clean desk policy requires securing classified materials whenever work area is unattended.',
                    'Incorrect. Policy covers physical and digital materials.',
                    'Incorrect. Documents are secured, not destroyed daily.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Handling Requirements',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Clean Desk Policy', 'Physical Security'],
                    'tags' => ['clean-desk', 'physical-handling'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Classification metadata in file properties should include:',
                'options' => [
                    'Only the classification level',
                    'Level, date, authority, and declassification instructions',
                    'File size and type',
                    'Encryption algorithm used',
                ],
                'correct_options' => ['Level, date, authority, and declassification instructions'],
                'justifications' => [
                    'Incorrect. Complete metadata is required.',
                    'Correct! Proper metadata includes classification level, date classified, classification authority, and declassification guidance.',
                    'Incorrect. These are file properties, not classification metadata.',
                    'Incorrect. Encryption details are separate from classification.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'Handling Requirements',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Classification Metadata', 'File Properties'],
                    'tags' => ['metadata', 'classification-properties'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Transmittal documents for classified materials must specify:',
                'options' => [
                    'Sender name only',
                    'Receipient, classification, and handling instructions',
                    'Tracking number only',
                    'Delivery date',
                ],
                'correct_options' => ['Receipient, classification, and handling instructions'],
                'justifications' => [
                    'Incorrect. More information is required for classified transmittals.',
                    'Correct! Transmittal documents must identify authorized recipients, classification levels, and specific handling requirements.',
                    'Incorrect. Tracking alone is insufficient.',
                    'Incorrect. Date is less important than handling instructions.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Handling Requirements',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Transmittal Documents', 'Chain of Custody'],
                    'tags' => ['transmittal', 'document-handling'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Working papers containing classified extracts should be:',
                'options' => [
                    'Unmarked since they\'re temporary',
                    'Marked at the highest level of any extract',
                    'Marked as "Working Copy"',
                    'Destroyed immediately after use',
                ],
                'correct_options' => ['Marked at the highest level of any extract'],
                'justifications' => [
                    'Incorrect. All classified material requires marking.',
                    'Correct! Working papers must be marked at the highest classification level of any included content.',
                    'Incorrect. "Working Copy" doesn\'t indicate classification.',
                    'Incorrect. Proper marking is required regardless of retention.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Handling Requirements',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Working Papers', 'Extract Marking'],
                    'tags' => ['working-papers', 'extract-classification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Declassification and Reclassification (8 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Automatic declassification typically occurs after:',
                'options' => [
                    '10 years unless exempted',
                    '25 years unless exempted',
                    '50 years in all cases',
                    '5 years for all documents',
                ],
                'correct_options' => ['25 years unless exempted'],
                'justifications' => [
                    'Incorrect. 10 years is too short for automatic declassification.',
                    'Correct! Most classified information is automatically declassified after 25 years unless specifically exempted.',
                    'Incorrect. 50-year exemptions exist but aren\'t automatic.',
                    'Incorrect. 5 years is far too short.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Automatic Declassification', 'Time Limits'],
                    'tags' => ['declassification', 'automatic'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Mandatory declassification review (MDR) can be requested by:',
                'options' => [
                    'Classification authority only',
                    'Government employees only',
                    'Any person or organization',
                    'Original classifier only',
                ],
                'correct_options' => ['Any person or organization'],
                'justifications' => [
                    'Incorrect. MDR is broader than classification authorities.',
                    'Incorrect. Public can request MDR.',
                    'Correct! MDR allows any person or organization to request review of classified information for potential declassification.',
                    'Incorrect. Original classifiers don\'t control MDR.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['MDR Process', 'Public Requests'],
                    'tags' => ['mdr', 'declassification-review'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Reclassification of declassified information is:',
                'options' => [
                    'Always permitted',
                    'Prohibited except in exceptional circumstances',
                    'Common practice',
                    'Required annually',
                ],
                'correct_options' => ['Prohibited except in exceptional circumstances'],
                'justifications' => [
                    'Incorrect. Reclassification is heavily restricted.',
                    'Correct! Reclassification of properly declassified information is prohibited except in rare, exceptional circumstances.',
                    'Incorrect. Reclassification is extremely rare.',
                    'Incorrect. There\'s no annual requirement.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Reclassification', 'Exceptional Circumstances'],
                    'tags' => ['reclassification', 'restrictions'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Classification challenges in the commercial sector often stem from:',
                'options' => [
                    'Lack of clearances',
                    'No expiration requirements',
                    'Too many classification levels',
                    'Regulatory oversight',
                ],
                'correct_options' => ['No expiration requirements'],
                'justifications' => [
                    'Incorrect. Commercial classification doesn\'t use clearances.',
                    'Correct! Unlike government classification, commercial schemes often lack mandatory review and expiration, leading to over-retention.',
                    'Incorrect. Commercial schemes typically have fewer levels.',
                    'Incorrect. Commercial classification has less oversight.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Commercial Classification', 'Expiration Policies'],
                    'tags' => ['commercial', 'classification-challenges'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Downgrading classification requires:',
                'options' => [
                    'IT approval',
                    'Original classification authority approval',
                    'Automatic after one year',
                    'User request',
                ],
                'correct_options' => ['Original classification authority approval'],
                'justifications' => [
                    'Incorrect. IT doesn\'t control classification changes.',
                    'Correct! Only the original classification authority or designated successor can approve downgrading.',
                    'Incorrect. Downgrading isn\'t automatic.',
                    'Incorrect. Users cannot initiate classification changes.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Downgrading Authority', 'Classification Changes'],
                    'tags' => ['downgrading', 'authority'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Event-based declassification occurs when:',
                'options' => [
                    'A specific date is reached',
                    'A predetermined event happens',
                    'The classifier retires',
                    'Storage space is needed',
                ],
                'correct_options' => ['A predetermined event happens'],
                'justifications' => [
                    'Incorrect. Date-based is different from event-based.',
                    'Correct! Event-based declassification triggers when specific conditions are met (e.g., treaty signed, operation completed).',
                    'Incorrect. Personnel changes don\'t trigger declassification.',
                    'Incorrect. Storage needs don\'t determine classification.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Event-Based Declassification', 'Trigger Events'],
                    'tags' => ['event-based', 'declassification-triggers'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Systematic declassification review prioritizes documents based on:',
                'options' => [
                    'File size',
                    'Historical significance and public interest',
                    'Alphabetical order',
                    'Classification level only',
                ],
                'correct_options' => ['Historical significance and public interest'],
                'justifications' => [
                    'Incorrect. Size doesn\'t determine review priority.',
                    'Correct! Systematic review prioritizes documents with high historical value or public interest for declassification.',
                    'Incorrect. Order isn\'t based on alphabet.',
                    'Incorrect. Other factors beyond level are considered.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Systematic Review', 'Prioritization'],
                    'tags' => ['systematic-review', 'declassification-priority'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A declassification guide provides:',
                'options' => [
                    'Storage locations',
                    'Specific instructions for declassifying categories of information',
                    'Employee access lists',
                    'Encryption keys',
                ],
                'correct_options' => ['Specific instructions for declassifying categories of information'],
                'justifications' => [
                    'Incorrect. Guides address classification, not storage.',
                    'Correct! Declassification guides provide category-specific instructions for consistent declassification decisions.',
                    'Incorrect. Access lists are separate from declassification.',
                    'Incorrect. Encryption is separate from classification.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Declassification Guides', 'Category Instructions'],
                    'tags' => ['declassification-guide', 'instructions'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cross-Domain Solutions (7 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'A cross-domain solution (CDS) guard typically includes:',
                'options' => [
                    'Simple firewall rules',
                    'Content filtering, validation, and audit',
                    'Antivirus only',
                    'Network routing',
                ],
                'correct_options' => ['Content filtering, validation, and audit'],
                'justifications' => [
                    'Incorrect. CDS requires more than basic firewalling.',
                    'Correct! CDS guards inspect content, validate transfers, and maintain detailed audit trails for security domains.',
                    'Incorrect. Antivirus alone is insufficient.',
                    'Incorrect. Routing doesn\'t provide security controls.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Cross-Domain Solutions', 'CDS Guards'],
                    'tags' => ['cds', 'cross-domain-guard'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Unidirectional data flow in cross-domain transfers is enforced using:',
                'options' => [
                    'Software configuration',
                    'Data diodes (hardware-enforced one-way transfer)',
                    'Access control lists',
                    'Encryption',
                ],
                'correct_options' => ['Data diodes (hardware-enforced one-way transfer)'],
                'justifications' => [
                    'Incorrect. Software can be compromised or misconfigured.',
                    'Correct! Data diodes physically enforce one-way data flow, preventing any reverse communication.',
                    'Incorrect. ACLs don\'t prevent reverse flow.',
                    'Incorrect. Encryption doesn\'t control flow direction.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Data Diodes', 'Unidirectional Flow'],
                    'tags' => ['data-diodes', 'one-way-transfer'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'High-to-low transfers in cross-domain systems require:',
                'options' => [
                    'No special controls',
                    'Dirty word checking and content validation',
                    'Speed optimization',
                    'Compression only',
                ],
                'correct_options' => ['Dirty word checking and content validation'],
                'justifications' => [
                    'Incorrect. High-to-low transfers need careful control.',
                    'Correct! Transfers from high to low classification require content inspection to prevent inadvertent disclosure.',
                    'Incorrect. Security, not speed, is the priority.',
                    'Incorrect. Compression doesn\'t address classification.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['High-to-Low Transfer', 'Content Validation'],
                    'tags' => ['cross-domain', 'content-checking'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The "Trusted Downgrade" process in cross-domain systems:',
                'options' => [
                    'Automatically lowers all classifications',
                    'Requires human review for each transfer',
                    'Uses AI to determine classification',
                    'Bypasses security controls',
                ],
                'correct_options' => ['Requires human review for each transfer'],
                'justifications' => [
                    'Incorrect. No automatic downgrade exists.',
                    'Correct! Trusted downgrade requires authorized human review to verify appropriate classification reduction.',
                    'Incorrect. AI cannot make classification decisions.',
                    'Incorrect. Downgrades follow strict controls.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Trusted Downgrade', 'Human Review'],
                    'tags' => ['downgrade', 'human-review'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Multiple Independent Levels of Security (MILS) architecture provides:',
                'options' => [
                    'Single security domain',
                    'Separation of different classification levels on one system',
                    'Internet connectivity',
                    'Faster processing',
                ],
                'correct_options' => ['Separation of different classification levels on one system'],
                'justifications' => [
                    'Incorrect. MILS specifically handles multiple domains.',
                    'Correct! MILS allows a single system to process multiple classification levels through strong separation.',
                    'Incorrect. Internet connectivity isn\'t the purpose.',
                    'Incorrect. MILS prioritizes security over performance.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['MILS Architecture', 'Multi-Level Security'],
                    'tags' => ['mils', 'multi-level-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cross-domain solution certification requires evaluation against:',
                'options' => [
                    'Company policies only',
                    'Common Criteria and specific protection profiles',
                    'Industry best practices',
                    'Vendor recommendations',
                ],
                'correct_options' => ['Common Criteria and specific protection profiles'],
                'justifications' => [
                    'Incorrect. Government standards exceed company policies.',
                    'Correct! CDS must be evaluated against Common Criteria and specific protection profiles for certification.',
                    'Incorrect. Formal standards exceed best practices.',
                    'Incorrect. Vendor input doesn\'t determine certification.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 1, // Remember
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['CDS Certification', 'Common Criteria'],
                    'tags' => ['certification', 'common-criteria'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The primary risk of improperly configured cross-domain solutions is:',
                'options' => [
                    'Slow transfer speeds',
                    'Data spillage from high to low domains',
                    'High costs',
                    'User complaints',
                ],
                'correct_options' => ['Data spillage from high to low domains'],
                'justifications' => [
                    'Incorrect. Speed is not the primary concern.',
                    'Correct! Misconfigured CDS can result in classified data spillage to lower classification domains.',
                    'Incorrect. Cost is secondary to security risk.',
                    'Incorrect. User experience is not the main risk.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['CDS Risks', 'Data Spillage'],
                    'tags' => ['cds-risks', 'data-spillage'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // International Considerations (7 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'When sharing classified information with Five Eyes partners, you must verify:',
                'options' => [
                    'Language compatibility',
                    'Reciprocal sharing agreements and clearances',
                    'Time zone differences',
                    'Currency exchange rates',
                ],
                'correct_options' => ['Reciprocal sharing agreements and clearances'],
                'justifications' => [
                    'Incorrect. Language is handled separately from classification.',
                    'Correct! Five Eyes sharing requires verified agreements and equivalent clearances for personnel.',
                    'Incorrect. Time zones don\'t affect classification.',
                    'Incorrect. Financial aspects are unrelated.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Five Eyes', 'International Sharing'],
                    'tags' => ['five-eyes', 'international-sharing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The "Third Party Rule" in international classification means:',
                'options' => [
                    'Three countries must agree',
                    'Information cannot be shared beyond recipient without originator consent',
                    'Third parties handle classification',
                    'Three levels of review required',
                ],
                'correct_options' => ['Information cannot be shared beyond recipient without originator consent'],
                'justifications' => [
                    'Incorrect. Not about number of countries.',
                    'Correct! Third Party Rule requires originator\'s permission before recipient shares information further.',
                    'Incorrect. Classification remains with originator.',
                    'Incorrect. Not about review levels.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Third Party Rule', 'Originator Control'],
                    'tags' => ['third-party-rule', 'originator-control'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Foreign Government Information (FGI) markings must include:',
                'options' => [
                    'Translation to English only',
                    'Country of origin and classification level',
                    'Embassy contact information',
                    'Currency conversion',
                ],
                'correct_options' => ['Country of origin and classification level'],
                'justifications' => [
                    'Incorrect. Original markings may be retained.',
                    'Correct! FGI must clearly indicate the originating country and their classification marking.',
                    'Incorrect. Contact info isn\'t part of classification marking.',
                    'Incorrect. Financial data is irrelevant.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['FGI Marking', 'Country Identification'],
                    'tags' => ['fgi', 'foreign-marking'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'ATOMAL classification is used specifically for:',
                'options' => [
                    'All NATO information',
                    'NATO nuclear information',
                    'Atomic energy research',
                    'Military operations',
                ],
                'correct_options' => ['NATO nuclear information'],
                'justifications' => [
                    'Incorrect. ATOMAL is specific to nuclear information.',
                    'Correct! ATOMAL is NATO\'s special classification for nuclear weapons-related information.',
                    'Incorrect. ATOMAL is military, not civilian nuclear.',
                    'Incorrect. Only nuclear-related operations.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['ATOMAL', 'NATO Nuclear'],
                    'tags' => ['atomal', 'nato-nuclear'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Bilateral classification agreements typically specify:',
                'options' => [
                    'Trade terms only',
                    'Equivalent classification levels and handling procedures',
                    'Language requirements',
                    'Meeting schedules',
                ],
                'correct_options' => ['Equivalent classification levels and handling procedures'],
                'justifications' => [
                    'Incorrect. Classification agreements aren\'t about trade.',
                    'Correct! Bilateral agreements map classification equivalencies and establish mutual handling procedures.',
                    'Incorrect. Language is operational, not classification.',
                    'Incorrect. Scheduling is administrative.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Bilateral Agreements', 'Classification Mapping'],
                    'tags' => ['bilateral', 'classification-equivalence'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The Wassenaar Arrangement affects classification of:',
                'options' => [
                    'Financial data',
                    'Dual-use technologies and arms',
                    'Medical records',
                    'Agricultural information',
                ],
                'correct_options' => ['Dual-use technologies and arms'],
                'justifications' => [
                    'Incorrect. Wassenaar doesn\'t cover financial data.',
                    'Correct! Wassenaar Arrangement controls export of dual-use goods and technologies with military applications.',
                    'Incorrect. Medical data isn\'t covered.',
                    'Incorrect. Agriculture isn\'t in scope.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Wassenaar Arrangement', 'Export Controls'],
                    'tags' => ['wassenaar', 'dual-use', 'export-control'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'When declassifying information shared by allies, you must:',
                'options' => [
                    'Notify your management only',
                    'Obtain consent from the originating country',
                    'Wait 25 years automatically',
                    'Declassify immediately',
                ],
                'correct_options' => ['Obtain consent from the originating country'],
                'justifications' => [
                    'Incorrect. International obligations exceed internal notification.',
                    'Correct! Foreign-origin information requires originating country\'s consent for declassification.',
                    'Incorrect. Foreign information doesn\'t follow automatic rules.',
                    'Incorrect. Unilateral declassification violates agreements.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Foreign Declassification', 'Originator Consent'],
                    'tags' => ['foreign-information', 'declassification-consent'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Classification Errors and Remediation (7 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Upon discovering unmarked classified information, the FIRST action is:',
                'options' => [
                    'Delete it immediately',
                    'Mark it appropriately and report the incident',
                    'Ignore if no one noticed',
                    'Email it to security',
                ],
                'correct_options' => ['Mark it appropriately and report the incident'],
                'justifications' => [
                    'Incorrect. Deletion destroys evidence and may violate retention.',
                    'Correct! Immediately mark the information properly and report the classification incident through channels.',
                    'Incorrect. All classification errors must be addressed.',
                    'Incorrect. Emailing could spread the exposure.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 3, // Apply
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Classification Incidents', 'Immediate Actions'],
                    'tags' => ['unmarked-classified', 'incident-response'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A data spillage event requires immediate:',
                'options' => [
                    'System shutdown only',
                    'Containment, assessment, and notification',
                    'Password changes',
                    'Vacation for involved staff',
                ],
                'correct_options' => ['Containment, assessment, and notification'],
                'justifications' => [
                    'Incorrect. Shutdown alone doesn\'t address the spill.',
                    'Correct! Spillage response requires containing spread, assessing scope, and notifying appropriate authorities.',
                    'Incorrect. Passwords aren\'t the issue in spillage.',
                    'Incorrect. Staff are needed for response, not removal.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Data Spillage', 'Incident Response'],
                    'tags' => ['spillage', 'containment'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Derivative classification errors typically result from:',
                'options' => [
                    'System glitches',
                    'Misunderstanding source document markings',
                    'Intentional mismarking',
                    'Time constraints',
                ],
                'correct_options' => ['Misunderstanding source document markings'],
                'justifications' => [
                    'Incorrect. Systems don\'t determine classification.',
                    'Correct! Most derivative classification errors stem from misinterpreting or incorrectly applying source markings.',
                    'Incorrect. Errors are typically unintentional.',
                    'Incorrect. Time pressure doesn\'t excuse errors.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Derivative Classification', 'Common Errors'],
                    'tags' => ['derivative-classification', 'error-sources'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Sanctions for willful misclassification can include:',
                'options' => [
                    'Verbal warning only',
                    'Criminal prosecution and clearance revocation',
                    'Mandatory training',
                    'Desk relocation',
                ],
                'correct_options' => ['Criminal prosecution and clearance revocation'],
                'justifications' => [
                    'Incorrect. Willful violations have serious consequences.',
                    'Correct! Intentional misclassification can result in criminal charges and permanent loss of clearance.',
                    'Incorrect. Training is for unintentional errors.',
                    'Incorrect. Physical moves don\'t address violations.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Classification Violations', 'Legal Consequences'],
                    'tags' => ['willful-misclassification', 'sanctions'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Classification commingling occurs when:',
                'options' => [
                    'Multiple classifiers work together',
                    'Different classification levels mix in one system',
                    'Classifications expire',
                    'Documents are translated',
                ],
                'correct_options' => ['Different classification levels mix in one system'],
                'justifications' => [
                    'Incorrect. Collaboration doesn\'t equal commingling.',
                    'Correct! Commingling happens when multiple classification levels are improperly mixed in one system or document.',
                    'Incorrect. Expiration is a different issue.',
                    'Incorrect. Translation maintains classification.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Classification Commingling', 'System Separation'],
                    'tags' => ['commingling', 'mixed-levels'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The most effective way to prevent classification errors is:',
                'options' => [
                    'Automated classification tools only',
                    'Regular training and clear marking standards',
                    'Avoiding classification entirely',
                    'Classifying everything at highest level',
                ],
                'correct_options' => ['Regular training and clear marking standards'],
                'justifications' => [
                    'Incorrect. Automation helps but doesn\'t replace understanding.',
                    'Correct! Consistent training and clear standards prevent most classification errors before they occur.',
                    'Incorrect. Classification is necessary for protection.',
                    'Incorrect. Overclassification creates different problems.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Error Prevention', 'Training Programs'],
                    'tags' => ['prevention', 'training-standards'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Post-incident classification reviews should focus on:',
                'options' => [
                    'Blame assignment',
                    'Root cause and systemic improvements',
                    'Individual punishment',
                    'Incident concealment',
                ],
                'correct_options' => ['Root cause and systemic improvements'],
                'justifications' => [
                    'Incorrect. Blame doesn\'t prevent recurrence.',
                    'Correct! Reviews should identify root causes and implement systematic improvements to prevent recurrence.',
                    'Incorrect. Punishment without improvement is ineffective.',
                    'Incorrect. Transparency is essential for improvement.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Incident Review', 'Continuous Improvement'],
                    'tags' => ['post-incident', 'root-cause'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Physical Asset Classification (6 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'A server room housing systems processing Top Secret data requires:',
                'options' => [
                    'Standard commercial locks',
                    'SCIF-level physical controls',
                    'Badge access only',
                    'Video surveillance only',
                ],
                'correct_options' => ['SCIF-level physical controls'],
                'justifications' => [
                    'Incorrect. Commercial locks insufficient for Top Secret.',
                    'Correct! Top Secret processing requires SCIF-level physical security including special construction standards.',
                    'Incorrect. Badge access alone is insufficient.',
                    'Incorrect. Video is one control but not sufficient alone.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Physical Classification', 'SCIF Requirements'],
                    'tags' => ['physical-security', 'scif', 'top-secret'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Classified hardware disposal requires:',
                'options' => [
                    'Regular recycling',
                    'Physical destruction or degaussing per standards',
                    'Donation to charity',
                    'Simple formatting',
                ],
                'correct_options' => ['Physical destruction or degaussing per standards'],
                'justifications' => [
                    'Incorrect. Regular recycling exposes classified data.',
                    'Correct! Classified hardware requires approved destruction methods like shredding or degaussing to standards.',
                    'Incorrect. Donation would expose classified systems.',
                    'Incorrect. Formatting doesn\'t remove data permanently.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Hardware Disposal', 'Destruction Standards'],
                    'tags' => ['hardware-disposal', 'degaussing'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Laptop computers processing classified information require:',
                'options' => [
                    'No special handling',
                    'Classification marking and encryption',
                    'Personal use allowed',
                    'Home storage permitted',
                ],
                'correct_options' => ['Classification marking and encryption'],
                'justifications' => [
                    'Incorrect. Classified laptops need special controls.',
                    'Correct! Classified laptops must be marked for proper handling and encrypted to protect data.',
                    'Incorrect. No personal use on classified systems.',
                    'Incorrect. Home storage violates physical security.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Mobile Device Classification', 'Laptop Security'],
                    'tags' => ['laptop-classification', 'mobile-devices'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Network infrastructure supporting multiple classification levels should use:',
                'options' => [
                    'VLANs only',
                    'Physical separation or approved MLS solutions',
                    'Software firewalls',
                    'Cloud services',
                ],
                'correct_options' => ['Physical separation or approved MLS solutions'],
                'justifications' => [
                    'Incorrect. VLANs provide logical, not physical separation.',
                    'Correct! Multiple classifications require physical network separation or certified Multi-Level Security solutions.',
                    'Incorrect. Software firewalls insufficient for classification separation.',
                    'Incorrect. Cloud services complicate classification boundaries.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Network Classification', 'MLS Infrastructure'],
                    'tags' => ['network-separation', 'mls'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Classification stickers on hardware assets should be:',
                'options' => [
                    'Removable for flexibility',
                    'Tamper-evident and permanent',
                    'Hidden from view',
                    'Applied only to monitors',
                ],
                'correct_options' => ['Tamper-evident and permanent'],
                'justifications' => [
                    'Incorrect. Removable stickers could be switched maliciously.',
                    'Correct! Classification stickers must be tamper-evident and permanent to prevent unauthorized changes.',
                    'Incorrect. Markings must be visible for proper handling.',
                    'Incorrect. All classified hardware needs marking.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['Asset Marking', 'Tamper-Evidence'],
                    'tags' => ['physical-marking', 'tamper-evident'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'TEMPEST requirements for classified systems address:',
                'options' => [
                    'Temperature control',
                    'Electromagnetic emanations security',
                    'Storm protection',
                    'Temporary access',
                ],
                'correct_options' => ['Electromagnetic emanations security'],
                'justifications' => [
                    'Incorrect. TEMPEST isn\'t about temperature.',
                    'Correct! TEMPEST standards prevent classified information leakage through electromagnetic emanations.',
                    'Incorrect. Not related to weather.',
                    'Incorrect. Not about access control.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'Classification Handling',
                'metadata' => json_encode([
                    'domain' => 'Asset Security',
                    'lesson' => 'Asset Classification',
                    'references' => ['TEMPEST', 'Emanations Security'],
                    'tags' => ['tempest', 'electromagnetic-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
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
            $this->command->info("✅ Seeded {$createdCount} D2L1 Asset Classification draft questions successfully!");

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Failed to seed questions: '.$e->getMessage());
            throw $e;
        }
    }
}
