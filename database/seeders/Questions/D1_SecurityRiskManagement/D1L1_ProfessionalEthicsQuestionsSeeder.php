<?php

namespace Database\Seeders\Questions\D1_SecurityRiskManagement;

use App\Models\Bloom;
use App\Models\DifficultyLevel;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L1_ProfessionalEthicsQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D1L1 Professional Ethics Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // ISC2 Code of Ethics Canons - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'According to the ISC2 Code of Ethics, which canon takes precedence over all others?',
                'options' => [
                    'Provide diligent and competent service to principals',
                    'Protect society, the common good, necessary public trust and confidence, and the infrastructure',
                    'Act honorably, honestly, justly, responsibly, and legally',
                    'Advance and protect the profession',
                ],
                'correct_options' => ['Protect society, the common good, necessary public trust and confidence, and the infrastructure'],
                'justifications' => [
                    'Incorrect. While providing competent service is important, it is the third canon in priority.',
                    'Correct! The first canon of the ISC2 Code of Ethics prioritizes protecting society above all other considerations.',
                    'Incorrect. Acting honorably is the second canon, subordinate to protecting society.',
                    'Incorrect. Advancing the profession is the fourth and lowest priority canon.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['ISC2 Code of Ethics'],
                    'tags' => ['isc2', 'code-of-ethics', 'canons'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Canon Order - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the correct priority order of the ISC2 Code of Ethics canons?',
                'options' => [
                    'Society, Honor, Service, Profession',
                    'Honor, Society, Profession, Service',
                    'Service, Society, Honor, Profession',
                    'Society, Service, Honor, Profession',
                ],
                'correct_options' => ['Society, Honor, Service, Profession'],
                'justifications' => [
                    'Correct! The order is: 1) Protect society, 2) Act honorably, 3) Provide diligent service, 4) Advance the profession.',
                    'Incorrect. Honor is second, not first in priority.',
                    'Incorrect. Service is third, not first in the hierarchy.',
                    'Incorrect. Service comes after honor, not before it.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['ISC2 Code of Ethics'],
                    'tags' => ['isc2', 'canon-order', 'ethics-hierarchy'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethical Conflict - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security professional discovers their employer is collecting customer data beyond what is disclosed in the privacy policy. According to ISC2 ethics, they should:',
                'options' => [
                    'Immediately report to external authorities',
                    'First raise concerns internally through proper channels',
                    'Ignore it as it\'s a business decision',
                    'Quietly look for another job',
                ],
                'correct_options' => ['First raise concerns internally through proper channels'],
                'justifications' => [
                    'Incorrect. External reporting should follow internal escalation unless laws require immediate disclosure.',
                    'Correct! ISC2 ethics require acting honorably while providing diligent service. Internal channels should be tried first.',
                    'Incorrect. Protecting society and acting honorably require addressing privacy violations.',
                    'Incorrect. This violates the duty to protect society and act honorably.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['ISC2 Ethics Case Studies'],
                    'tags' => ['ethical-conflict', 'privacy', 'whistleblowing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Competence Requirements - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The ISC2 canon requiring "diligent and competent service" means professionals should:',
                'options' => [
                    'Only accept work they are qualified to perform',
                    'Always work overtime to meet deadlines',
                    'Never admit lack of knowledge',
                    'Prioritize speed over accuracy',
                ],
                'correct_options' => ['Only accept work they are qualified to perform'],
                'justifications' => [
                    'Correct! Competent service requires working within your capabilities and expertise.',
                    'Incorrect. Diligence means appropriate effort, not excessive hours.',
                    'Incorrect. Competence includes recognizing limitations and seeking help when needed.',
                    'Incorrect. Diligent service prioritizes quality and accuracy over speed.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['ISC2 Code of Ethics Commentary'],
                    'tags' => ['competence', 'service', 'professional-limits'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Advancing the Profession - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which action **BEST** demonstrates the ISC2 canon to "advance and protect the profession"?',
                'options' => [
                    'Keeping security knowledge secret to maintain job security',
                    'Mentoring junior professionals and sharing knowledge',
                    'Criticizing other security professionals publicly',
                    'Focusing solely on personal career advancement',
                ],
                'correct_options' => ['Mentoring junior professionals and sharing knowledge'],
                'justifications' => [
                    'Incorrect. Hoarding knowledge harms the profession\'s growth.',
                    'Correct! Mentoring and knowledge sharing advance the profession while maintaining ethical standards.',
                    'Incorrect. Public criticism damages the profession\'s reputation.',
                    'Incorrect. The canon requires advancing the profession, not just personal interests.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['ISC2 Professional Development'],
                    'tags' => ['professional-development', 'mentoring', 'knowledge-sharing'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Legal vs Ethical - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security professional is asked to implement monitoring that is legal but violates employee privacy expectations. This creates conflict between which ethical principles?',
                'options' => [
                    'Acting legally versus protecting society',
                    'Competent service versus advancing profession',
                    'Honor versus diligent service to employer',
                    'All canons align with legal monitoring',
                ],
                'correct_options' => ['Honor versus diligent service to employer'],
                'justifications' => [
                    'Incorrect. Legal actions can still harm society through privacy violations.',
                    'Incorrect. This situation doesn\'t involve competence or professional advancement.',
                    'Correct! Acting honorably (respecting privacy) conflicts with diligent service (following employer directives).',
                    'Incorrect. Legal compliance doesn\'t automatically ensure ethical compliance.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Ethics vs Law in Security'],
                    'tags' => ['legal-ethical-conflict', 'privacy', 'employee-monitoring'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Organizational Ethics Integration - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When an organization\'s code of ethics conflicts with ISC2\'s Code of Ethics, a certified professional should:',
                'options' => [
                    'Always follow the organization\'s code',
                    'Always follow ISC2\'s code',
                    'Follow ISC2\'s code as it takes precedence',
                    'Resign from the position immediately',
                ],
                'correct_options' => ['Follow ISC2\'s code as it takes precedence'],
                'justifications' => [
                    'Incorrect. ISC2 certification requires adherence to ISC2 ethics.',
                    'Incorrect. This is correct but doesn\'t explain why.',
                    'Correct! ISC2 certified professionals must follow ISC2\'s Code of Ethics, which takes precedence over organizational codes.',
                    'Incorrect. Resignation may be necessary eventually but isn\'t the immediate requirement.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['ISC2 Ethics Enforcement'],
                    'tags' => ['ethics-conflict', 'organizational-ethics', 'precedence'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Reporting Violations - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A colleague with ISC2 certification is knowingly implementing weak security to meet unrealistic deadlines. What is your **MOST** appropriate response?',
                'options' => [
                    'Report immediately to ISC2 Ethics Committee',
                    'Discuss concerns with the colleague first',
                    'Document the issue but take no action',
                    'Report to management and let them handle it',
                ],
                'correct_options' => ['Discuss concerns with the colleague first'],
                'justifications' => [
                    'Incorrect. Direct reporting should follow attempts at resolution.',
                    'Correct! Professional courtesy and the goal of protecting society suggest addressing concerns directly first.',
                    'Incorrect. Inaction violates the duty to protect society.',
                    'Incorrect. This may be needed but direct discussion should be attempted first.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['ISC2 Ethics Complaint Process'],
                    'tags' => ['ethics-violation', 'reporting', 'professional-courtesy'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Protecting Society - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The first ISC2 canon to "protect society" includes all of the following EXCEPT:',
                'options' => [
                    'Protecting critical infrastructure',
                    'Maintaining public trust',
                    'Maximizing corporate profits',
                    'Preserving public confidence',
                ],
                'correct_options' => ['Maximizing corporate profits'],
                'justifications' => [
                    'Incorrect. Infrastructure protection is explicitly mentioned in the canon.',
                    'Incorrect. Public trust is a key component of the first canon.',
                    'Correct! Profit maximization is not part of protecting society; it may even conflict with it.',
                    'Incorrect. Public confidence is specifically mentioned in the canon.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['ISC2 Code of Ethics Canon 1'],
                    'tags' => ['protect-society', 'canon-1', 'public-good'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Acting Honorably - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security audit reveals your friend\'s department has serious vulnerabilities. "Acting honorably" requires you to:',
                'options' => [
                    'Warn your friend before filing the report',
                    'Omit the findings to protect your friend',
                    'Report findings objectively without bias',
                    'Exaggerate findings to ensure action',
                ],
                'correct_options' => ['Report findings objectively without bias'],
                'justifications' => [
                    'Incorrect. Warning compromises integrity and audit independence.',
                    'Incorrect. Omitting findings violates honesty and responsibility.',
                    'Correct! Acting honorably means maintaining objectivity and integrity regardless of personal relationships.',
                    'Incorrect. Exaggeration violates the requirement for honesty.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Professional Integrity', 'Audit Ethics'],
                    'tags' => ['honor', 'integrity', 'objectivity', 'audit-ethics'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Disclosure Obligations - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'You discover a zero-day vulnerability in widely-used software. Your employer wants to sell it. According to ISC2 ethics, you should:',
                'options' => [
                    'Follow employer directives as part of diligent service',
                    'Advocate for responsible disclosure to protect society',
                    'Quit immediately to avoid ethical conflict',
                    'Anonymously leak the vulnerability',
                ],
                'correct_options' => ['Advocate for responsible disclosure to protect society'],
                'justifications' => [
                    'Incorrect. Diligent service doesn\'t override the duty to protect society.',
                    'Correct! The first canon (protect society) takes precedence. Advocate for responsible disclosure internally first.',
                    'Incorrect. Try to resolve ethically before considering resignation.',
                    'Incorrect. This violates acting honorably and responsibly.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Responsible Disclosure', 'Zero-Day Ethics'],
                    'tags' => ['zero-day', 'disclosure', 'ethical-conflict'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Continuous Professional Development - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'ISC2 requires certified professionals to maintain their competence through:',
                'options' => [
                    'Annual recertification exams',
                    'Continuing Professional Education (CPE) credits',
                    'Workplace experience only',
                    'No ongoing requirements after certification',
                ],
                'correct_options' => ['Continuing Professional Education (CPE) credits'],
                'justifications' => [
                    'Incorrect. ISC2 uses CPE credits, not annual exams.',
                    'Correct! ISC2 requires ongoing CPE credits to maintain certification and ensure continued competence.',
                    'Incorrect. Formal CPE credits are required beyond just experience.',
                    'Incorrect. Ongoing education is mandatory for maintaining certification.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['ISC2 CPE Requirements'],
                    'tags' => ['cpe', 'professional-development', 'certification-maintenance'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethics Enforcement - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What can happen if an ISC2 certified professional violates the Code of Ethics?',
                'options' => [
                    'Warning only with no serious consequences',
                    'Automatic criminal prosecution',
                    'Certification revocation after due process',
                    'Financial penalties only',
                ],
                'correct_options' => ['Certification revocation after due process'],
                'justifications' => [
                    'Incorrect. Serious violations can lead to certification revocation.',
                    'Incorrect. ISC2 doesn\'t have criminal prosecution authority.',
                    'Correct! ISC2 can revoke certification after investigation and due process for ethics violations.',
                    'Incorrect. ISC2\'s primary enforcement is certification status, not fines.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['ISC2 Ethics Enforcement Procedures'],
                    'tags' => ['ethics-enforcement', 'certification-revocation', 'due-process'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethical Decision Framework - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Your employer, a defense contractor, asks you to implement surveillance capabilities that could be misused by authoritarian regimes. Create an ethical decision framework prioritizing:',
                'options' => [
                    'Legal compliance, employer loyalty, personal values, societal impact',
                    'Societal impact, legal compliance, professional integrity, employer interests',
                    'Employer profits, legal compliance, reputation, efficiency',
                    'Personal career, company success, technical excellence, innovation',
                ],
                'correct_options' => ['Societal impact, legal compliance, professional integrity, employer interests'],
                'justifications' => [
                    'Incorrect. This prioritizes legal and employer interests over society.',
                    'Correct! This follows ISC2 canon priorities: society first, then legal/honest behavior, then professional integrity, with employer interests last.',
                    'Incorrect. This prioritizes profits over ethical considerations.',
                    'Incorrect. This ignores societal impact and ethical obligations.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Ethical Decision Making', 'Dual-Use Technology Ethics'],
                    'tags' => ['ethical-framework', 'decision-making', 'dual-use'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Conflicts of Interest - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'An ISC2 professional owns stock in a security vendor their company is evaluating. They should:',
                'options' => [
                    'Sell the stock immediately',
                    'Disclose the conflict and recuse themselves',
                    'Not mention it if the amount is small',
                    'Recommend against the vendor to avoid suspicion',
                ],
                'correct_options' => ['Disclose the conflict and recuse themselves'],
                'justifications' => [
                    'Incorrect. Disclosure and recusal are sufficient; selling isn\'t required.',
                    'Correct! Transparency through disclosure and avoiding the decision through recusal maintains integrity.',
                    'Incorrect. Any financial interest must be disclosed regardless of size.',
                    'Incorrect. This is dishonest and violates the vendor\'s fair consideration.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Conflict of Interest Policies'],
                    'tags' => ['conflict-of-interest', 'disclosure', 'integrity'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Duty to Report - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'You discover your company is intentionally shipping products with known security vulnerabilities to meet quarterly targets. After internal escalation fails, your ethical duty is to:',
                'options' => [
                    'Remain silent due to employer loyalty',
                    'Consider appropriate external disclosure',
                    'Sabotage the products to prevent harm',
                    'Immediately post on social media',
                ],
                'correct_options' => ['Consider appropriate external disclosure'],
                'justifications' => [
                    'Incorrect. Protecting society overrides employer loyalty when internal channels fail.',
                    'Correct! After exhausting internal channels, protecting society may require appropriate external disclosure (regulators, not media).',
                    'Incorrect. Sabotage is illegal and violates acting responsibly.',
                    'Incorrect. Social media isn\'t appropriate; regulatory or legal channels should be used.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Whistleblower Protections', 'Ethical Disclosure'],
                    'tags' => ['whistleblowing', 'public-safety', 'disclosure-duty'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Professional Boundaries - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A client asks you to perform a security assessment outside your area of expertise. According to ISC2 ethics, you should:',
                'options' => [
                    'Accept and learn on the job',
                    'Decline or partner with qualified professionals',
                    'Accept but charge less due to inexperience',
                    'Accept and outsource without telling client',
                ],
                'correct_options' => ['Decline or partner with qualified professionals'],
                'justifications' => [
                    'Incorrect. This violates competent service requirements.',
                    'Correct! Recognizing limitations and ensuring competent service through decline or partnership upholds ethics.',
                    'Incorrect. Lower fees don\'t compensate for lack of competence.',
                    'Incorrect. This is dishonest and violates client trust.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Professional Competence', 'Service Boundaries'],
                    'tags' => ['competence', 'professional-boundaries', 'limitations'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethical Leadership - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'As CISO, you discover the CEO has been accessing employee emails without authorization. Your response should balance which competing obligations?',
                'options' => [
                    'Employer loyalty vs legal compliance only',
                    'Job security vs doing the right thing',
                    'Protecting society, acting honorably, and providing diligent service',
                    'Technical accuracy vs business relationships',
                ],
                'correct_options' => ['Protecting society, acting honorably, and providing diligent service'],
                'justifications' => [
                    'Incorrect. This oversimplifies the ethical dimensions involved.',
                    'Incorrect. Personal interests shouldn\'t drive ethical decisions.',
                    'Correct! This situation requires balancing all ISC2 canons: protecting employee privacy (society), maintaining integrity (honor), while serving the organization (service).',
                    'Incorrect. This misses the core ethical obligations.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Executive Ethics', 'Privacy Rights'],
                    'tags' => ['ethical-leadership', 'executive-misconduct', 'privacy'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Global Ethics Considerations - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When working internationally, an ISC2 professional encounters local practices that conflict with the Code of Ethics. They should:',
                'options' => [
                    'Always follow local customs',
                    'Impose their own cultural values',
                    'Uphold ISC2 ethics while respecting cultural differences',
                    'Avoid international work entirely',
                ],
                'correct_options' => ['Uphold ISC2 ethics while respecting cultural differences'],
                'justifications' => [
                    'Incorrect. Local customs cannot override ethical obligations.',
                    'Incorrect. Cultural sensitivity is important while maintaining ethics.',
                    'Correct! ISC2 ethics must be maintained while showing appropriate cultural respect and finding ethical solutions.',
                    'Incorrect. Global work is valuable; ethics can be maintained internationally.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Global Ethics', 'Cultural Considerations'],
                    'tags' => ['global-ethics', 'cultural-sensitivity', 'international'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethics vs Profit - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Your security consulting firm can win a large contract by slightly exaggerating capabilities. This violates which specific ethical requirement?',
                'options' => [
                    'Only "advance the profession"',
                    'Only "provide diligent service"',
                    'Acting "honestly" in the second canon',
                    'No violation if capabilities are eventually developed',
                ],
                'correct_options' => ['Acting "honestly" in the second canon'],
                'justifications' => [
                    'Incorrect. It primarily violates honesty, not professional advancement.',
                    'Incorrect. The dishonesty is the primary violation.',
                    'Correct! Exaggerating capabilities directly violates the requirement to act "honestly" in the second canon.',
                    'Incorrect. Future development doesn\'t justify present dishonesty.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Business Ethics', 'Professional Honesty'],
                    'tags' => ['honesty', 'business-ethics', 'integrity'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Organizational Ethics Development - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When developing an organizational code of ethics to complement ISC2 standards, the **MOST** important consideration is:',
                'options' => [
                    'Making it longer than ISC2\'s code',
                    'Ensuring alignment without contradicting ISC2 principles',
                    'Focusing only on business-specific issues',
                    'Copying ISC2\'s code exactly',
                ],
                'correct_options' => ['Ensuring alignment without contradicting ISC2 principles'],
                'justifications' => [
                    'Incorrect. Length doesn\'t determine effectiveness.',
                    'Correct! Organizational codes should complement and align with ISC2 ethics without creating conflicts.',
                    'Incorrect. General ethical principles should also be included.',
                    'Incorrect. Organizations need specific guidance beyond ISC2\'s general principles.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Organizational Ethics Development'],
                    'tags' => ['organizational-ethics', 'code-development', 'alignment'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Vendor Relationships - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A vendor offers you expensive gifts after you recommended their product based on merit. Accepting the gifts would:',
                'options' => [
                    'Be fine since the decision was merit-based',
                    'Violate appearance of impropriety standards',
                    'Be acceptable if disclosed',
                    'Only be wrong if gifts came before the decision',
                ],
                'correct_options' => ['Violate appearance of impropriety standards'],
                'justifications' => [
                    'Incorrect. Post-decision gifts still create ethical issues.',
                    'Correct! Even post-decision gifts create appearance of impropriety and could influence future decisions.',
                    'Incorrect. Disclosure doesn\'t make inappropriate gifts acceptable.',
                    'Incorrect. Timing doesn\'t eliminate the ethical concerns.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Vendor Relations', 'Gift Policies'],
                    'tags' => ['vendor-ethics', 'gifts', 'impropriety'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Social Media Ethics - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'An ISC2 professional sharing security insights on social media should:',
                'options' => [
                    'Never discuss security topics publicly',
                    'Share everything to advance the profession',
                    'Balance knowledge sharing with responsible disclosure',
                    'Only share outdated information',
                ],
                'correct_options' => ['Balance knowledge sharing with responsible disclosure'],
                'justifications' => [
                    'Incorrect. Appropriate sharing advances the profession.',
                    'Incorrect. Some information could harm if shared irresponsibly.',
                    'Correct! Professionals should share knowledge to advance the profession while avoiding information that could be misused.',
                    'Incorrect. Current, relevant information can be shared responsibly.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Social Media Ethics', 'Responsible Disclosure'],
                    'tags' => ['social-media', 'knowledge-sharing', 'disclosure'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethics Training Design - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When designing ethics training for security staff, which approach would be **MOST** effective?',
                'options' => [
                    'Focus only on rules and punishments',
                    'Use real-world scenarios and ethical reasoning',
                    'Simply require reading the ethics code',
                    'Make it identical for all employee levels',
                ],
                'correct_options' => ['Use real-world scenarios and ethical reasoning'],
                'justifications' => [
                    'Incorrect. Fear-based training doesn\'t develop ethical judgment.',
                    'Correct! Scenario-based training with ethical reasoning develops practical judgment skills for real situations.',
                    'Incorrect. Passive reading doesn\'t ensure understanding or application.',
                    'Incorrect. Different roles face different ethical challenges.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Ethics Training Best Practices'],
                    'tags' => ['ethics-training', 'education', 'scenarios'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethical Culture - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'The ISC2 Code of Ethics applies to:',
                'options' => [
                    'Only CISSP holders',
                    'All ISC2 certificate holders',
                    'Only during work hours',
                    'Only in security-related activities',
                ],
                'correct_options' => ['All ISC2 certificate holders'],
                'justifications' => [
                    'Incorrect. It applies to all ISC2 certifications, not just CISSP.',
                    'Correct! The Code of Ethics applies to all ISC2 certificate holders regardless of specific certification.',
                    'Incorrect. Ethical obligations extend beyond work hours.',
                    'Incorrect. Ethics apply to all professional activities.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['ISC2 Code of Ethics Scope'],
                    'tags' => ['ethics-scope', 'applicability', 'certification'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Competing Priorities - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an ethical framework for a security professional facing pressure to implement mass surveillance for "national security" in a democratic society:',
                'options' => [
                    'Refuse all surveillance as unethical',
                    'Implement whatever government requires',
                    'Balance security needs with privacy rights through transparent oversight',
                    'Leave the country to avoid the dilemma',
                ],
                'correct_options' => ['Balance security needs with privacy rights through transparent oversight'],
                'justifications' => [
                    'Incorrect. Some surveillance may be legitimate with proper controls.',
                    'Incorrect. Blind compliance ignores duty to protect society\'s rights.',
                    'Correct! This framework balances legitimate security with protecting society through transparency and oversight mechanisms.',
                    'Incorrect. This avoids rather than addresses the ethical challenge.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Surveillance Ethics', 'Privacy vs Security'],
                    'tags' => ['surveillance', 'privacy-rights', 'ethical-framework'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Research Ethics - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security researcher discovers a critical vulnerability. Ethical handling requires:',
                'options' => [
                    'Immediate public disclosure',
                    'Selling to highest bidder',
                    'Coordinated disclosure with vendor',
                    'Keeping it secret indefinitely',
                ],
                'correct_options' => ['Coordinated disclosure with vendor'],
                'justifications' => [
                    'Incorrect. Immediate disclosure can harm users before patches are ready.',
                    'Incorrect. This violates protecting society and acting honorably.',
                    'Correct! Coordinated disclosure balances protecting society with responsible vendor notification.',
                    'Incorrect. This leaves society vulnerable indefinitely.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Responsible Disclosure', 'Vulnerability Ethics'],
                    'tags' => ['vulnerability-disclosure', 'research-ethics', 'coordination'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Forensics Ethics - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'During a forensic investigation, you find evidence of crimes unrelated to your scope. Your ethical obligation is to:',
                'options' => [
                    'Ignore anything outside scope',
                    'Follow legal and organizational procedures for such discoveries',
                    'Immediately call law enforcement',
                    'Delete it to stay within scope',
                ],
                'correct_options' => ['Follow legal and organizational procedures for such discoveries'],
                'justifications' => [
                    'Incorrect. Ignoring evidence of crimes may violate legal and ethical duties.',
                    'Correct! Following established procedures ensures legal compliance while maintaining investigation integrity.',
                    'Incorrect. Proper channels and procedures should be followed first.',
                    'Incorrect. Destroying evidence is illegal and unethical.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Digital Forensics Ethics', 'Legal Obligations'],
                    'tags' => ['forensics', 'evidence-handling', 'legal-ethics'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Client Confidentiality - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'After leaving a consulting engagement, you may:',
                'options' => [
                    'Share client vulnerabilities as case studies',
                    'Use specific knowledge to compete against them',
                    'Maintain confidentiality of client information',
                    'Sell client information to competitors',
                ],
                'correct_options' => ['Maintain confidentiality of client information'],
                'justifications' => [
                    'Incorrect. Client vulnerabilities remain confidential even for education.',
                    'Incorrect. Using client knowledge against them violates trust and ethics.',
                    'Correct! Professional ethics require maintaining client confidentiality even after engagement ends.',
                    'Incorrect. This severely violates professional ethics and likely laws.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Client Confidentiality', 'Professional Trust'],
                    'tags' => ['confidentiality', 'client-trust', 'post-engagement'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethics in AI/ML Security - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Your company\'s AI-based security system shows bias against certain ethnic groups. Your ethical response should prioritize:',
                'options' => [
                    'Hiding the bias to protect company reputation',
                    'Addressing bias as both security and societal issue',
                    'Claiming AI decisions are objective',
                    'Only fixing if legally required',
                ],
                'correct_options' => ['Addressing bias as both security and societal issue'],
                'justifications' => [
                    'Incorrect. Hiding bias violates honesty and harms society.',
                    'Correct! AI bias is both a security flaw and societal harm, requiring immediate ethical action.',
                    'Incorrect. This is dishonest; AI can perpetuate human biases.',
                    'Incorrect. Ethical obligations exceed legal minimums.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['AI Ethics', 'Algorithmic Bias'],
                    'tags' => ['ai-ethics', 'bias', 'algorithmic-fairness'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Sustainability Ethics - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When recommending security solutions, considering environmental impact relates to which ethical principle?',
                'options' => [
                    'It doesn\'t relate to security ethics',
                    'Protecting society includes environmental responsibility',
                    'Only cost-efficiency matters',
                    'Environmental concerns are beyond scope',
                ],
                'correct_options' => ['Protecting society includes environmental responsibility'],
                'justifications' => [
                    'Incorrect. Environmental protection is part of societal protection.',
                    'Correct! Protecting society (Canon 1) includes considering environmental sustainability of security solutions.',
                    'Incorrect. Ethics extend beyond pure financial considerations.',
                    'Incorrect. Holistic societal protection includes environmental factors.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Sustainable Security', 'Environmental Ethics'],
                    'tags' => ['sustainability', 'environmental-ethics', 'society'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Supply Chain Ethics - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'You discover a critical supplier uses unethical labor practices. Your security recommendation should:',
                'options' => [
                    'Ignore as it\'s not a security issue',
                    'Consider reputational and ethical risks in assessment',
                    'Only focus on technical capabilities',
                    'Report only if it affects product quality',
                ],
                'correct_options' => ['Consider reputational and ethical risks in assessment'],
                'justifications' => [
                    'Incorrect. Ethical issues can become security and business risks.',
                    'Correct! Ethical supply chain issues represent reputational, legal, and business continuity risks relevant to security.',
                    'Incorrect. Holistic security includes non-technical risk factors.',
                    'Incorrect. Ethical issues matter regardless of immediate quality impact.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Supply Chain Ethics', 'Third-Party Risk'],
                    'tags' => ['supply-chain', 'third-party-ethics', 'risk-assessment'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethics Committee Role - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization\'s security ethics committee should include:',
                'options' => [
                    'Only senior executives',
                    'Only security professionals',
                    'Diverse stakeholders including non-security staff',
                    'Only legal and compliance teams',
                ],
                'correct_options' => ['Diverse stakeholders including non-security staff'],
                'justifications' => [
                    'Incorrect. Broader perspectives improve ethical decision-making.',
                    'Incorrect. Non-security viewpoints provide valuable perspectives.',
                    'Correct! Diverse stakeholders ensure comprehensive ethical consideration and buy-in across the organization.',
                    'Incorrect. Ethics extends beyond just legal compliance.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Ethics Committee Structure'],
                    'tags' => ['ethics-committee', 'organizational-structure', 'diversity'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident Response Ethics - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'During incident response, you discover the breach was caused by executive negligence. Ethical reporting requires:',
                'options' => [
                    'Protecting executives by blaming technical failures',
                    'Accurate reporting regardless of political consequences',
                    'Vague reporting to avoid confrontation',
                    'Waiting for executives to self-report',
                ],
                'correct_options' => ['Accurate reporting regardless of political consequences'],
                'justifications' => [
                    'Incorrect. Dishonest reporting violates integrity and enables future incidents.',
                    'Correct! Acting honorably requires truthful reporting even when politically difficult.',
                    'Incorrect. Vague reporting prevents proper remediation and accountability.',
                    'Incorrect. Professional duty requires timely, accurate reporting.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Incident Reporting Ethics'],
                    'tags' => ['incident-response', 'reporting-ethics', 'integrity'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethics Documentation - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'ISC2 members must agree to the Code of Ethics:',
                'options' => [
                    'Only during initial certification',
                    'Upon certification and renewal',
                    'Only if asked by employers',
                    'It\'s optional for experienced professionals',
                ],
                'correct_options' => ['Upon certification and renewal'],
                'justifications' => [
                    'Incorrect. Ongoing agreement is required.',
                    'Correct! ISC2 members must agree to uphold the Code of Ethics initially and at each renewal.',
                    'Incorrect. The obligation is to ISC2, not employer-dependent.',
                    'Incorrect. All members regardless of experience must adhere.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['ISC2 Certification Requirements'],
                    'tags' => ['certification', 'ethics-agreement', 'renewal'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethical Mentoring - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When mentoring junior security professionals, ethical guidance should emphasize:',
                'options' => [
                    'Technical skills over ethical behavior',
                    'Career advancement techniques primarily',
                    'Both technical competence and ethical principles',
                    'Following orders without question',
                ],
                'correct_options' => ['Both technical competence and ethical principles'],
                'justifications' => [
                    'Incorrect. Ethics is as important as technical skills.',
                    'Incorrect. Career advancement without ethics harms the profession.',
                    'Correct! Effective mentoring develops both technical skills and strong ethical foundation for the profession.',
                    'Incorrect. Critical thinking and ethical judgment are essential.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Professional Mentoring'],
                    'tags' => ['mentoring', 'professional-development', 'ethics-education'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Crisis Ethics - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'During a major breach, the CEO orders you to downplay severity to protect stock price. Your response must balance:',
                'options' => [
                    'Job security against personal ethics',
                    'Legal requirements, public trust, professional integrity, and organizational pressures',
                    'Company loyalty against media pressure',
                    'Technical accuracy against business needs',
                ],
                'correct_options' => ['Legal requirements, public trust, professional integrity, and organizational pressures'],
                'justifications' => [
                    'Incorrect. Personal interests shouldn\'t drive ethical decisions.',
                    'Correct! This complex situation requires balancing legal disclosure requirements, duty to protect public trust, professional integrity, while managing organizational pressures appropriately.',
                    'Incorrect. This oversimplifies the stakeholders and obligations.',
                    'Incorrect. This misses legal and ethical dimensions.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Crisis Communications Ethics', 'Disclosure Requirements'],
                    'tags' => ['crisis-ethics', 'disclosure', 'stakeholder-balance'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Professional Integrity - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Maintaining professional integrity means:',
                'options' => [
                    'Never admitting mistakes',
                    'Always agreeing with management',
                    'Consistent ethical behavior even under pressure',
                    'Avoiding difficult decisions',
                ],
                'correct_options' => ['Consistent ethical behavior even under pressure'],
                'justifications' => [
                    'Incorrect. Integrity includes acknowledging and learning from mistakes.',
                    'Incorrect. Integrity may require respectful disagreement.',
                    'Correct! Professional integrity means maintaining ethical standards consistently, especially when challenged.',
                    'Incorrect. Integrity requires facing difficult decisions ethically.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Professional Integrity'],
                    'tags' => ['integrity', 'consistency', 'pressure'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethics Violation Consequences - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Besides certification revocation, ethics violations can result in:',
                'options' => [
                    'Only embarrassment',
                    'Legal liability and career damage',
                    'No significant consequences',
                    'Only employer discipline',
                ],
                'correct_options' => ['Legal liability and career damage'],
                'justifications' => [
                    'Incorrect. Consequences extend far beyond embarrassment.',
                    'Correct! Ethics violations can lead to legal action, career damage, and loss of professional reputation.',
                    'Incorrect. Ethics violations have serious professional consequences.',
                    'Incorrect. Consequences extend beyond current employment.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Ethics Violation Consequences'],
                    'tags' => ['consequences', 'liability', 'career-impact'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Emerging Technology Ethics - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'When implementing emerging technologies like quantum computing in security, ethical considerations should:',
                'options' => [
                    'Be deferred until technology matures',
                    'Focus only on technical capabilities',
                    'Include potential societal impacts from the start',
                    'Wait for regulatory guidance',
                ],
                'correct_options' => ['Include potential societal impacts from the start'],
                'justifications' => [
                    'Incorrect. Early ethical consideration prevents embedded problems.',
                    'Incorrect. Ethical implications are as important as technical ones.',
                    'Correct! Proactive ethical consideration of societal impacts ensures responsible development and deployment.',
                    'Incorrect. Ethics leadership shouldn\'t wait for regulations.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Emerging Technology Ethics'],
                    'tags' => ['quantum-computing', 'emerging-tech', 'societal-impact'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cultural Ethics Differences - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Working globally, you encounter a culture where gift-giving to officials is expected. Your approach should:',
                'options' => [
                    'Adopt local practices completely',
                    'Refuse all participation rigidly',
                    'Find ethical alternatives that respect culture',
                    'Report the country as corrupt',
                ],
                'correct_options' => ['Find ethical alternatives that respect culture'],
                'justifications' => [
                    'Incorrect. Local practices may violate ethics and laws.',
                    'Incorrect. Rigid refusal may damage necessary relationships.',
                    'Correct! Seek creative solutions like charitable donations that respect culture while maintaining ethics.',
                    'Incorrect. This is culturally insensitive and unprofessional.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Cross-Cultural Ethics'],
                    'tags' => ['cultural-differences', 'global-ethics', 'gift-giving'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Retirement Ethics - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Upon retiring from security work, an ISC2 professional\'s ethical obligations:',
                'options' => [
                    'End immediately',
                    'Continue as long as certification is maintained',
                    'Only apply to past work',
                    'Transfer to their successor',
                ],
                'correct_options' => ['Continue as long as certification is maintained'],
                'justifications' => [
                    'Incorrect. Obligations continue with certification.',
                    'Correct! Ethical obligations persist as long as ISC2 certification is maintained, regardless of active practice.',
                    'Incorrect. Ongoing obligations exist beyond past work.',
                    'Incorrect. Obligations are personal and non-transferable.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Certification Obligations'],
                    'tags' => ['retirement', 'ongoing-obligations', 'certification'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethics Program Metrics - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'The **BEST** measure of an effective security ethics program is:',
                'options' => [
                    'Number of ethics training hours completed',
                    'Absence of reported violations',
                    'Increased reporting and ethical consultation requests',
                    'Perfect compliance audit scores',
                ],
                'correct_options' => ['Increased reporting and ethical consultation requests'],
                'justifications' => [
                    'Incorrect. Hours don\'t measure effectiveness or behavior change.',
                    'Incorrect. No reports may indicate fear or unawareness, not ethical behavior.',
                    'Correct! Increased reporting and consultation indicate trust in the program and proactive ethical thinking.',
                    'Incorrect. Compliance doesn\'t equal ethical culture.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Ethics Program Metrics'],
                    'tags' => ['ethics-metrics', 'program-effectiveness', 'measurement'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethical Leadership Example - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security leader best demonstrates ethical leadership by:',
                'options' => [
                    'Never making mistakes',
                    'Taking credit for team successes',
                    'Admitting errors and showing improvement',
                    'Maintaining distance from the team',
                ],
                'correct_options' => ['Admitting errors and showing improvement'],
                'justifications' => [
                    'Incorrect. Perfection is impossible; handling mistakes ethically matters.',
                    'Incorrect. Ethical leaders share credit and acknowledge team contributions.',
                    'Correct! Admitting mistakes and demonstrating learning shows integrity and encourages ethical culture.',
                    'Incorrect. Ethical leadership requires engagement and accessibility.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Ethical Leadership'],
                    'tags' => ['leadership', 'integrity', 'role-modeling'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Future Ethics Challenges - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design ethical guidelines for security professionals dealing with AI systems that could make autonomous cyber-defense decisions:',
                'options' => [
                    'Prohibit all autonomous decision-making',
                    'Allow unlimited AI autonomy for efficiency',
                    'Require human oversight with clear accountability chains',
                    'Let AI vendors determine ethical boundaries',
                ],
                'correct_options' => ['Require human oversight with clear accountability chains'],
                'justifications' => [
                    'Incorrect. Some autonomous decisions may be beneficial with proper controls.',
                    'Incorrect. Unlimited autonomy removes human accountability and ethical oversight.',
                    'Correct! Human oversight ensures ethical accountability while leveraging AI benefits, maintaining the balance of efficiency and responsibility.',
                    'Incorrect. Security professionals must maintain ethical responsibility, not delegate to vendors.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['AI Ethics', 'Autonomous Systems'],
                    'tags' => ['ai-autonomy', 'future-ethics', 'accountability'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethical Whistleblowing - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'After exhausting internal channels, external disclosure of organizational wrongdoing should consider:',
                'options' => [
                    'Maximum personal benefit',
                    'Greatest damage to the organization',
                    'Appropriate authorities and public interest',
                    'Media impact and publicity',
                ],
                'correct_options' => ['Appropriate authorities and public interest'],
                'justifications' => [
                    'Incorrect. Personal benefit shouldn\'t drive ethical disclosure.',
                    'Incorrect. Goal is correcting wrongs, not causing damage.',
                    'Correct! External disclosure should go to appropriate authorities and be motivated by protecting public interest.',
                    'Incorrect. Sensationalism shouldn\'t guide ethical disclosure.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Whistleblowing Ethics', 'Public Interest'],
                    'tags' => ['whistleblowing', 'external-disclosure', 'public-interest'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Professional Boundaries Online - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'On professional social media, sharing security war stories should:',
                'options' => [
                    'Include all technical details for education',
                    'Name and shame poor security practices',
                    'Anonymize and focus on lessons learned',
                    'Avoid any mention of real incidents',
                ],
                'correct_options' => ['Anonymize and focus on lessons learned'],
                'justifications' => [
                    'Incorrect. Detailed information could enable attacks.',
                    'Incorrect. Public shaming violates professional courtesy and confidentiality.',
                    'Correct! Anonymized stories focusing on lessons advance the profession while maintaining confidentiality.',
                    'Incorrect. Appropriately sanitized stories provide valuable learning.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Social Media Professionalism'],
                    'tags' => ['social-media', 'confidentiality', 'education'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethics in Automation - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Implementing automated incident response that could terminate employee access requires ethical consideration of:',
                'options' => [
                    'Only technical accuracy',
                    'Speed of response only',
                    'Human impact and false positive consequences',
                    'Cost savings potential',
                ],
                'correct_options' => ['Human impact and false positive consequences'],
                'justifications' => [
                    'Incorrect. Human factors are as important as technical ones.',
                    'Incorrect. Speed without accuracy can harm innocent employees.',
                    'Correct! Automated decisions affecting people require careful consideration of errors and human impact.',
                    'Incorrect. Cost shouldn\'t override ethical human considerations.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Automation Ethics', 'Human Factors'],
                    'tags' => ['automation', 'human-impact', 'false-positives'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cross-Border Ethics - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When data protection laws conflict between countries, ethical practice requires:',
                'options' => [
                    'Following the least restrictive rules',
                    'Applying the most protective standards feasible',
                    'Choosing based on business convenience',
                    'Ignoring conflicts and hoping for the best',
                ],
                'correct_options' => ['Applying the most protective standards feasible'],
                'justifications' => [
                    'Incorrect. This provides minimum protection and may violate laws.',
                    'Correct! Applying the highest feasible protection standards demonstrates commitment to protecting society globally.',
                    'Incorrect. Convenience shouldn\'t drive ethical decisions.',
                    'Incorrect. Ignoring conflicts creates legal and ethical risks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Cross-Border Data Protection'],
                    'tags' => ['data-protection', 'international-law', 'privacy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Research Boundaries - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Ethical security research requires researchers to:',
                'options' => [
                    'Test any system that seems vulnerable',
                    'Only research with explicit written permission',
                    'Balance discovery value with potential harm',
                    'Publish all findings immediately',
                ],
                'correct_options' => ['Balance discovery value with potential harm'],
                'justifications' => [
                    'Incorrect. Unauthorized testing violates ethics and laws.',
                    'Incorrect. Some research like passive analysis may be ethical without permission.',
                    'Correct! Ethical research balances the value of discovery against potential harm, using responsible methods.',
                    'Incorrect. Responsible disclosure considers impact and remediation time.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Security Research Ethics'],
                    'tags' => ['security-research', 'responsible-disclosure', 'harm-prevention'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Professional Reputation - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Protecting the security profession\'s reputation requires:',
                'options' => [
                    'Hiding all security incidents',
                    'Exaggerating security threats for importance',
                    'Honest, professional conduct by all practitioners',
                    'Attacking other security professionals',
                ],
                'correct_options' => ['Honest, professional conduct by all practitioners'],
                'justifications' => [
                    'Incorrect. Transparency builds trust more than secrecy.',
                    'Incorrect. Exaggeration damages credibility and trust.',
                    'Correct! The profession\'s reputation depends on each member\'s honest, professional conduct.',
                    'Incorrect. Internal attacks damage the entire profession\'s standing.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Professional Reputation'],
                    'tags' => ['reputation', 'professionalism', 'conduct'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethical Decision Documentation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When making difficult ethical decisions, documentation should include:',
                'options' => [
                    'Only the final decision',
                    'Rationale, alternatives considered, and stakeholder impacts',
                    'Minimal details to avoid liability',
                    'Whatever makes the decision look best',
                ],
                'correct_options' => ['Rationale, alternatives considered, and stakeholder impacts'],
                'justifications' => [
                    'Incorrect. Context and reasoning are important for accountability.',
                    'Correct! Comprehensive documentation shows thoughtful ethical consideration and enables review and learning.',
                    'Incorrect. Transparency demonstrates ethical thinking better than minimal records.',
                    'Incorrect. Documentation should be honest, not self-serving.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Ethical Decision Documentation'],
                    'tags' => ['documentation', 'decision-making', 'accountability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethics in Innovation - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When developing innovative security solutions, ethical consideration should occur:',
                'options' => [
                    'After technical development completes',
                    'Only if regulations require it',
                    'Throughout the development lifecycle',
                    'Only during marketing phase',
                ],
                'correct_options' => ['Throughout the development lifecycle'],
                'justifications' => [
                    'Incorrect. Post-development ethics often comes too late.',
                    'Incorrect. Ethics transcends regulatory minimums.',
                    'Correct! Embedding ethical consideration throughout development ensures responsible innovation.',
                    'Incorrect. Marketing phase is too late for fundamental ethical design.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Ethics in Innovation'],
                    'tags' => ['innovation', 'development-lifecycle', 'ethical-design'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Personal vs Professional Ethics - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'When personal ethics conflict with professional requirements, ISC2 members should:',
                'options' => [
                    'Always follow personal beliefs',
                    'Ignore personal ethics at work',
                    'Seek alignment or consider role appropriateness',
                    'Keep them completely separate',
                ],
                'correct_options' => ['Seek alignment or consider role appropriateness'],
                'justifications' => [
                    'Incorrect. Professional obligations may sometimes take precedence.',
                    'Incorrect. Personal ethics inform professional judgment.',
                    'Correct! Seek ways to align both, or evaluate if the role fits your ethical framework.',
                    'Incorrect. Complete separation is neither possible nor desirable.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Personal vs Professional Ethics'],
                    'tags' => ['personal-ethics', 'professional-ethics', 'alignment'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethical Security Architecture - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design principles for an ethical security monitoring system in the workplace should prioritize:',
                'options' => [
                    'Maximum data collection for security',
                    'Complete employee privacy',
                    'Transparent, proportionate monitoring with clear policies',
                    'Secret monitoring for effectiveness',
                ],
                'correct_options' => ['Transparent, proportionate monitoring with clear policies'],
                'justifications' => [
                    'Incorrect. Maximum collection violates privacy and proportionality.',
                    'Incorrect. Some monitoring may be necessary and appropriate.',
                    'Correct! Ethical monitoring balances security needs with privacy through transparency, proportionality, and clear policies.',
                    'Incorrect. Secret monitoring violates trust and ethical principles.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Workplace Monitoring Ethics'],
                    'tags' => ['monitoring-ethics', 'privacy-balance', 'transparency'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethics Ambassadorship - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Every ISC2 certified professional serves as:',
                'options' => [
                    'A technical expert only',
                    'An ethics ambassador for the profession',
                    'A compliance officer',
                    'A security salesperson',
                ],
                'correct_options' => ['An ethics ambassador for the profession'],
                'justifications' => [
                    'Incorrect. The role extends beyond technical expertise.',
                    'Correct! Each certified professional represents and promotes ethical standards of the security profession.',
                    'Incorrect. Not all professionals have compliance roles.',
                    'Incorrect. Professional representation isn\'t about sales.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Professional Representation'],
                    'tags' => ['ambassadorship', 'professional-representation', 'ethics-promotion'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethical Risk Assessment - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Risk assessments should include ethical considerations such as:',
                'options' => [
                    'Only financial impacts',
                    'Only technical vulnerabilities',
                    'Reputational and societal impacts',
                    'Only regulatory compliance',
                ],
                'correct_options' => ['Reputational and societal impacts'],
                'justifications' => [
                    'Incorrect. Ethical risks extend beyond financial measures.',
                    'Incorrect. Technical focus misses ethical dimensions.',
                    'Correct! Comprehensive risk assessment includes reputational damage and broader societal impacts of security decisions.',
                    'Incorrect. Ethics extends beyond compliance requirements.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Ethical Risk Assessment'],
                    'tags' => ['risk-assessment', 'societal-impact', 'reputation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Long-term Ethical Thinking - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security decisions with long-term ethical implications should consider:',
                'options' => [
                    'Only immediate business needs',
                    'Current technology capabilities only',
                    'Future societal impacts and precedents set',
                    'Only current legal requirements',
                ],
                'correct_options' => ['Future societal impacts and precedents set'],
                'justifications' => [
                    'Incorrect. Short-term thinking can create long-term ethical problems.',
                    'Incorrect. Technology evolution requires forward-thinking ethics.',
                    'Correct! Ethical decisions should consider long-term societal impacts and the precedents they establish.',
                    'Incorrect. Legal requirements evolve; ethical thinking must be forward-looking.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Long-term Ethical Planning'],
                    'tags' => ['long-term-thinking', 'societal-impact', 'precedent'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethics Renewal - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'The ISC2 Code of Ethics requires periodic:',
                'options' => [
                    'Rewriting by members',
                    'Renewal of commitment',
                    'Payment of ethics fees',
                    'Voting on changes',
                ],
                'correct_options' => ['Renewal of commitment'],
                'justifications' => [
                    'Incorrect. Members don\'t rewrite the code.',
                    'Correct! Members must renew their commitment to the Code of Ethics with certification renewal.',
                    'Incorrect. There are no separate ethics fees.',
                    'Incorrect. Individual members don\'t vote on ethics changes.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Ethics Commitment Renewal'],
                    'tags' => ['renewal', 'commitment', 'certification'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethical Courage - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Ethical courage in security practice means:',
                'options' => [
                    'Never questioning authority',
                    'Always choosing the easiest path',
                    'Standing firm on ethical principles despite pressure',
                    'Avoiding all controversial decisions',
                ],
                'correct_options' => ['Standing firm on ethical principles despite pressure'],
                'justifications' => [
                    'Incorrect. Ethical courage may require respectful challenge of authority.',
                    'Incorrect. Ethical paths are often difficult.',
                    'Correct! Ethical courage means maintaining ethical standards even when facing pressure, criticism, or personal cost.',
                    'Incorrect. Avoiding decisions is not courageous.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Ethical Courage'],
                    'tags' => ['ethical-courage', 'integrity', 'pressure'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethics Legacy - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security professional\'s ethical legacy is **BEST** measured by:',
                'options' => [
                    'Number of certifications earned',
                    'Salary achieved',
                    'Positive impact on profession and society',
                    'Years of experience',
                ],
                'correct_options' => ['Positive impact on profession and society'],
                'justifications' => [
                    'Incorrect. Certifications don\'t measure ethical impact.',
                    'Incorrect. Financial success doesn\'t equal ethical legacy.',
                    'Correct! Ethical legacy is measured by positive contributions to the profession\'s standards and society\'s protection.',
                    'Incorrect. Time alone doesn\'t create ethical legacy.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Professional Legacy'],
                    'tags' => ['legacy', 'impact', 'contribution'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Moonlighting and Conflict of Interest - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A CISSP-certified security analyst works full-time for Company A and accepts a weekend consulting job for Company B, a direct competitor. This situation:',
                'options' => [
                    'Is acceptable if both companies are informed',
                    'Violates the ISC2 Code of Ethics due to conflict of interest',
                    'Is fine as long as work hours don\'t overlap',
                    'Only requires disclosure to the primary employer',
                ],
                'correct_options' => ['Violates the ISC2 Code of Ethics due to conflict of interest'],
                'justifications' => [
                    'Incorrect. Even with disclosure, working for direct competitors creates inherent conflicts.',
                    'Correct! Working for competing companies creates conflicts of interest that violate professional ethics and the duty to provide diligent service.',
                    'Incorrect. The issue is conflict of interest, not scheduling.',
                    'Incorrect. This situation requires avoiding the conflict entirely, not just disclosure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['ISC2 Code of Ethics', 'Conflict of Interest'],
                    'tags' => ['moonlighting', 'conflict-of-interest', 'professional-ethics'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // ISC2 Ethics vs Local Laws - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security professional in Country X is legally required to install government backdoors in encryption systems. The ISC2 Code of Ethics requires them to:',
                'options' => [
                    'Comply with local laws as ethics requires legal behavior',
                    'Refuse and risk legal consequences',
                    'Seek alternative solutions that balance legal requirements with protecting society',
                    'Immediately relocate to another country',
                ],
                'correct_options' => ['Seek alternative solutions that balance legal requirements with protecting society'],
                'justifications' => [
                    'Incorrect. Legal compliance doesn\'t override the duty to protect society.',
                    'Incorrect. Direct refusal may not be the most effective approach.',
                    'Correct! Professionals should explore legal alternatives like transparency reports, legal challenges, or technical solutions that minimize harm while addressing legal requirements.',
                    'Incorrect. Relocation avoids rather than addresses the ethical challenge.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Ethics vs Law', 'International Considerations'],
                    'tags' => ['legal-conflict', 'backdoors', 'ethics-vs-law'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Four Canons Prioritization - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security consultant discovers their client plans to use their security assessment to harm a competitor. According to the ISC2 canons, they should:',
                'options' => [
                    'Complete the work as contracted (diligent service)',
                    'Withdraw from the engagement (protect society)',
                    'Help the client within legal bounds (advance profession)',
                    'Report the client to authorities (act honorably)',
                ],
                'correct_options' => ['Withdraw from the engagement (protect society)'],
                'justifications' => [
                    'Incorrect. Diligent service doesn\'t include enabling harm to others.',
                    'Correct! Protecting society (Canon 1) takes precedence over service obligations when the work would cause harm.',
                    'Incorrect. Advancing the profession doesn\'t justify harmful actions.',
                    'Incorrect. Reporting may not be required; withdrawal prevents participation in harm.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['ISC2 Four Canons', 'Ethical Priorities'],
                    'tags' => ['four-canons', 'prioritization', 'ethical-conflict'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Organizational Ethics Policy - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization\'s information security code of ethics should:',
                'options' => [
                    'Replace industry standards like ISC2\'s Code',
                    'Complement professional codes without conflicting',
                    'Focus solely on legal compliance',
                    'Be optional for senior management',
                ],
                'correct_options' => ['Complement professional codes without conflicting'],
                'justifications' => [
                    'Incorrect. Organizational codes should align with, not replace, professional standards.',
                    'Correct! Organizational ethics codes should complement professional codes like ISC2\'s while addressing organization-specific needs.',
                    'Incorrect. Ethics extends beyond mere legal compliance.',
                    'Incorrect. Ethics codes must apply to all levels, especially leadership.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Organizational Ethics', 'Code Development'],
                    'tags' => ['organizational-code', 'ethics-alignment', 'policy'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Whistleblower Scenario - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security engineer discovers their company is selling customer data to foreign governments without consent. After internal reporting is ignored, the MOST ethical action is:',
                'options' => [
                    'Post details on social media immediately',
                    'Contact appropriate regulatory authorities',
                    'Remain silent to protect their job',
                    'Sell the information to journalists',
                ],
                'correct_options' => ['Contact appropriate regulatory authorities'],
                'justifications' => [
                    'Incorrect. Social media disclosure may cause unnecessary harm and legal issues.',
                    'Correct! After exhausting internal channels, reporting to appropriate authorities protects society while following proper channels.',
                    'Incorrect. Silence enables continued harm to customers and society.',
                    'Incorrect. Selling information violates ethical principles of acting honorably.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Whistleblowing', 'Regulatory Reporting'],
                    'tags' => ['whistleblower', 'data-privacy', 'regulatory-compliance'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // CPE Ethics Violation - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Falsely claiming CPE credits for maintaining ISC2 certification:',
                'options' => [
                    'Is acceptable if actual knowledge is maintained',
                    'Violates the Code of Ethics canon to act honorably',
                    'Is a minor administrative issue only',
                    'Only matters if discovered by ISC2',
                ],
                'correct_options' => ['Violates the Code of Ethics canon to act honorably'],
                'justifications' => [
                    'Incorrect. Honesty in certification maintenance is required regardless of knowledge.',
                    'Correct! Falsifying CPE credits directly violates the requirement to act honestly and honorably.',
                    'Incorrect. This is a serious ethical violation, not just administrative.',
                    'Incorrect. Ethical behavior is required regardless of detection.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['CPE Requirements', 'Professional Honesty'],
                    'tags' => ['cpe-ethics', 'certification', 'honesty'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Canon Priority Application - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Your employer asks you to certify a system as secure that you know has vulnerabilities. This creates a conflict between:',
                'options' => [
                    'Technical accuracy and business needs',
                    'Protecting society and providing diligent service',
                    'Personal opinion and professional judgment',
                    'Cost constraints and perfect security',
                ],
                'correct_options' => ['Protecting society and providing diligent service'],
                'justifications' => [
                    'Incorrect. This understates the ethical dimension.',
                    'Correct! This creates a direct conflict between Canon 1 (protect society from vulnerable systems) and Canon 3 (diligent service to employer).',
                    'Incorrect. This is about ethical duties, not opinions.',
                    'Incorrect. The issue is false certification, not resource constraints.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Canon Conflicts', 'False Certification'],
                    'tags' => ['canon-priority', 'false-certification', 'ethical-analysis'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethics Violation Reporting - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'You witness another ISC2 member sharing exam questions online. Your ethical obligation is to:',
                'options' => [
                    'Ignore it as it doesn\'t affect you directly',
                    'Confront them privately first',
                    'Report to ISC2 Ethics Committee',
                    'Share the information with other test takers',
                ],
                'correct_options' => ['Report to ISC2 Ethics Committee'],
                'justifications' => [
                    'Incorrect. Protecting the profession requires action against violations.',
                    'Incorrect. Exam security violations require official reporting.',
                    'Correct! Sharing exam content violates ethics and certification integrity, requiring report to ISC2.',
                    'Incorrect. This would compound the ethical violation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Ethics Reporting', 'Exam Security'],
                    'tags' => ['ethics-reporting', 'exam-integrity', 'professional-duty'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Organizational Culture - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'As CISO, you\'re asked to create an ethical culture that goes beyond compliance. The MOST effective approach is:',
                'options' => [
                    'Strict punishment for all violations',
                    'Regular mandatory ethics training only',
                    'Leadership modeling and open communication channels',
                    'Detailed rules covering every scenario',
                ],
                'correct_options' => ['Leadership modeling and open communication channels'],
                'justifications' => [
                    'Incorrect. Fear-based approaches suppress reporting and learning.',
                    'Incorrect. Training alone doesn\'t create culture.',
                    'Correct! Ethical culture requires visible leadership commitment and safe channels for raising concerns.',
                    'Incorrect. Over-regulation stifles judgment and adaptation.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Ethical Culture', 'Leadership Ethics'],
                    'tags' => ['ethical-culture', 'leadership', 'organizational-development'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Due Care vs Due Diligence - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In the context of professional ethics, "due care" refers to:',
                'options' => [
                    'Extensive documentation of all activities',
                    'Acting responsibly and with competence',
                    'Maximum possible security measures',
                    'Legal compliance only',
                ],
                'correct_options' => ['Acting responsibly and with competence'],
                'justifications' => [
                    'Incorrect. Documentation supports but doesn\'t define due care.',
                    'Correct! Due care means acting with the competence and responsibility expected of a security professional.',
                    'Incorrect. Due care requires reasonable, not maximum, measures.',
                    'Incorrect. Due care extends beyond legal minimums.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Due Care', 'Professional Responsibility'],
                    'tags' => ['due-care', 'professional-standards', 'competence'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // International Ethics - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'When working on international projects, ISC2 professionals must consider:',
                'options' => [
                    'Only the laws of their home country',
                    'The strictest applicable laws and ISC2 ethics',
                    'Local customs over professional ethics',
                    'Client preferences for applicable standards',
                ],
                'correct_options' => ['The strictest applicable laws and ISC2 ethics'],
                'justifications' => [
                    'Incorrect. International work requires broader compliance.',
                    'Correct! Professionals must comply with applicable laws while maintaining ISC2 ethical standards globally.',
                    'Incorrect. Professional ethics cannot be compromised for local customs.',
                    'Incorrect. Legal and ethical requirements aren\'t negotiable based on preference.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['International Ethics', 'Global Compliance'],
                    'tags' => ['international', 'global-ethics', 'compliance'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethics Training Effectiveness - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'The effectiveness of security ethics training is BEST measured by:',
                'options' => [
                    'Number of attendees and completion rates',
                    'Test scores on ethics policies',
                    'Changes in behavior and decision-making',
                    'Reduction in security incidents',
                ],
                'correct_options' => ['Changes in behavior and decision-making'],
                'justifications' => [
                    'Incorrect. Attendance doesn\'t indicate learning or application.',
                    'Incorrect. Knowledge doesn\'t guarantee ethical behavior.',
                    'Correct! Effective ethics training results in improved ethical decision-making and behavior changes.',
                    'Incorrect. Many factors affect incidents beyond ethics training.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Ethics Training', 'Effectiveness Measurement'],
                    'tags' => ['training-effectiveness', 'behavior-change', 'metrics'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Vendor Ethics - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A vendor offers you a free trip to attend their security conference. Accepting this:',
                'options' => [
                    'Is always unethical',
                    'Depends on organizational policy and disclosure',
                    'Is fine if you were already planning to attend',
                    'Is acceptable if under $100 value',
                ],
                'correct_options' => ['Depends on organizational policy and disclosure'],
                'justifications' => [
                    'Incorrect. Educational events may be acceptable with proper approval.',
                    'Correct! Vendor gifts must comply with organizational policies and be properly disclosed to avoid conflicts.',
                    'Incorrect. Prior intent doesn\'t eliminate potential conflict of interest.',
                    'Incorrect. Value limits vary by organization and situation.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Vendor Relations', 'Gift Policies'],
                    'tags' => ['vendor-ethics', 'gifts', 'disclosure'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethics Committee Structure - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'An effective security ethics committee should include representation from:',
                'options' => [
                    'Only C-level executives',
                    'Security team members only',
                    'Legal and HR departments only',
                    'Diverse organizational levels and departments',
                ],
                'correct_options' => ['Diverse organizational levels and departments'],
                'justifications' => [
                    'Incorrect. Ground-level perspectives are essential.',
                    'Incorrect. Broader organizational input improves decisions.',
                    'Incorrect. Technical and operational views are needed.',
                    'Correct! Diverse representation ensures comprehensive ethical consideration and organizational buy-in.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Ethics Committee', 'Organizational Structure'],
                    'tags' => ['ethics-committee', 'diversity', 'representation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethical Decision Framework - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an ethical decision framework for security professionals facing novel AI threats. The framework should prioritize:',
                'options' => [
                    'Technical capabilities, efficiency, cost-effectiveness',
                    'Societal impact, transparency, accountability, fairness',
                    'Competitive advantage, innovation, market leadership',
                    'Regulatory compliance, risk avoidance, documentation',
                ],
                'correct_options' => ['Societal impact, transparency, accountability, fairness'],
                'justifications' => [
                    'Incorrect. Technical focus misses ethical dimensions of AI.',
                    'Correct! AI security decisions must prioritize societal protection, transparent operations, clear accountability, and fairness to all affected parties.',
                    'Incorrect. Business goals don\'t address ethical obligations.',
                    'Incorrect. Compliance alone is insufficient for novel AI challenges.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['AI Ethics', 'Decision Frameworks'],
                    'tags' => ['ai-ethics', 'decision-framework', 'emerging-threats'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Professional Conduct Online - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'ISC2 professionals discussing security on public forums should:',
                'options' => [
                    'Share all knowledge to advance the profession',
                    'Never participate in public discussions',
                    'Balance knowledge sharing with responsible disclosure',
                    'Only discuss outdated technologies',
                ],
                'correct_options' => ['Balance knowledge sharing with responsible disclosure'],
                'justifications' => [
                    'Incorrect. Some information could enable attacks if shared publicly.',
                    'Incorrect. Public education advances the profession.',
                    'Correct! Professionals should share knowledge while avoiding information that could be misused.',
                    'Incorrect. Current knowledge can be shared responsibly.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Online Conduct', 'Knowledge Sharing'],
                    'tags' => ['online-ethics', 'forums', 'responsible-disclosure'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethics Violation Investigation - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'When investigating potential ethics violations by team members, the PRIMARY consideration should be:',
                'options' => [
                    'Protecting the organization\'s reputation',
                    'Maintaining team morale',
                    'Fair and objective fact-finding',
                    'Minimizing legal exposure',
                ],
                'correct_options' => ['Fair and objective fact-finding'],
                'justifications' => [
                    'Incorrect. Truth and fairness outweigh reputation concerns.',
                    'Incorrect. Morale doesn\'t justify compromising investigations.',
                    'Correct! Ethical investigations require objective, fair fact-finding regardless of other pressures.',
                    'Incorrect. Legal concerns are important but secondary to fair investigation.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ISC2 Organizational Ethics',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['Ethics Investigations', 'Fair Process'],
                    'tags' => ['investigation', 'objectivity', 'fairness'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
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
                $topicCode = $questionData['topic_code'] ?? 'ISC2 Organizational Ethics';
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

        $this->command->info("✅ Successfully seeded {$createdCount} of {$totalQuestions} Professional Ethics questions");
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
