<?php

namespace Database\Seeders\Questions\D1_SecurityRiskManagement;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L6_PersonnelSecurityQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D1L6 Personnel Security Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Background Screening - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Background checks for new employees should be conducted:',
                'options' => [
                    'Only for senior management',
                    'Before granting system access',
                    'After the probation period',
                    'Only if handling classified data',
                ],
                'correct_options' => ['Before granting system access'],
                'justifications' => [
                    'Incorrect. All employees with system access need appropriate screening.',
                    'Correct! Background checks should be completed before granting any system or facility access to minimize insider risk.',
                    'Incorrect. Waiting until after probation exposes the organization to unnecessary risk.',
                    'Incorrect. All positions with access to systems or data require appropriate screening.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Personnel Security Best Practices'],
                    'tags' => ['background-checks', 'pre-employment'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Separation of Duties - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The principle of separation of duties is **PRIMARILY** designed to:',
                'options' => [
                    'Reduce training costs',
                    'Prevent fraud and errors',
                    'Improve employee satisfaction',
                    'Increase productivity',
                ],
                'correct_options' => ['Prevent fraud and errors'],
                'justifications' => [
                    'Incorrect. Separation of duties typically increases training needs.',
                    'Correct! Separation of duties prevents any single person from completing critical tasks alone, reducing fraud and error risks.',
                    'Incorrect. It may actually complicate workflows for employees.',
                    'Incorrect. It often reduces efficiency in favor of security.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Separation of Duties', 'Internal Controls'],
                    'tags' => ['separation-of-duties', 'fraud-prevention'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Job Rotation - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Mandatory job rotation helps detect:',
                'options' => [
                    'Employee skill gaps',
                    'Fraudulent activities',
                    'System vulnerabilities',
                    'Training effectiveness',
                ],
                'correct_options' => ['Fraudulent activities'],
                'justifications' => [
                    'Incorrect. While it may reveal skill gaps, this isn\'t the security purpose.',
                    'Correct! Job rotation helps uncover fraudulent activities that require continuous presence to maintain.',
                    'Incorrect. Job rotation focuses on personnel security, not technical vulnerabilities.',
                    'Incorrect. Training assessment isn\'t the primary security goal.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Job Rotation', 'Fraud Detection'],
                    'tags' => ['job-rotation', 'fraud-detection'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Onboarding Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'During employee onboarding, which security measure should be prioritized **FIRST**?',
                'options' => [
                    'Providing maximum system access for productivity',
                    'Security awareness training and policy acknowledgment',
                    'Issuing the most powerful equipment',
                    'Granting administrative privileges',
                ],
                'correct_options' => ['Security awareness training and policy acknowledgment'],
                'justifications' => [
                    'Incorrect. Access should follow least privilege, not maximum privilege.',
                    'Correct! Security training and policy acknowledgment establish the security foundation before granting access.',
                    'Incorrect. Equipment should match role requirements, not maximize power.',
                    'Incorrect. Administrative privileges should only be granted when absolutely necessary.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Employee Onboarding', 'Security Training'],
                    'tags' => ['onboarding', 'security-awareness'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Termination Procedures - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When an employee with administrative access is terminated, the **FIRST** action should be:',
                'options' => [
                    'Conduct an exit interview',
                    'Immediately disable all accounts and access',
                    'Collect company equipment',
                    'Process final paycheck',
                ],
                'correct_options' => ['Immediately disable all accounts and access'],
                'justifications' => [
                    'Incorrect. Exit interviews are important but not the first priority.',
                    'Correct! Immediately disabling access prevents potential malicious actions or data theft by disgruntled employees.',
                    'Incorrect. Equipment collection follows access revocation.',
                    'Incorrect. Payroll processing is an HR concern, not the security priority.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Termination Procedures', 'Access Management'],
                    'tags' => ['termination', 'access-revocation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Third-Party Personnel - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Contractors requiring temporary access to systems should:',
                'options' => [
                    'Use employee credentials for simplicity',
                    'Have distinct accounts with time-limited access',
                    'Get permanent access to avoid repeated requests',
                    'Share generic contractor accounts',
                ],
                'correct_options' => ['Have distinct accounts with time-limited access'],
                'justifications' => [
                    'Incorrect. Sharing credentials violates accountability and audit requirements.',
                    'Correct! Distinct, time-limited accounts ensure proper access control and accountability for contractors.',
                    'Incorrect. Permanent access for temporary needs violates least privilege.',
                    'Incorrect. Shared accounts prevent individual accountability.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Third-Party Personnel',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Contractor Access', 'Third-Party Security'],
                    'tags' => ['contractors', 'temporary-access'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Insider Threat Indicators - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'An employee suddenly starts working unusual hours and accessing systems outside their normal duties. This behavior **MOST LIKELY** indicates:',
                'options' => [
                    'Increased dedication to work',
                    'Potential insider threat activity',
                    'Normal career development',
                    'Improved productivity',
                ],
                'correct_options' => ['Potential insider threat activity'],
                'justifications' => [
                    'Incorrect. Unusual access patterns are concerning, not commendable.',
                    'Correct! Sudden changes in behavior, especially accessing unauthorized systems, are key insider threat indicators.',
                    'Incorrect. Career development doesn\'t justify unauthorized access.',
                    'Incorrect. Productivity improvements don\'t require unusual system access.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Insider Threat', 'Behavioral Indicators'],
                    'tags' => ['insider-threat', 'behavioral-analysis'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Clearance - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security clearance levels are based on:',
                'options' => [
                    'Employee salary levels',
                    'Information sensitivity and need-to-know',
                    'Years of employment',
                    'Department size',
                ],
                'correct_options' => ['Information sensitivity and need-to-know'],
                'justifications' => [
                    'Incorrect. Salary doesn\'t determine clearance requirements.',
                    'Correct! Clearance levels match the sensitivity of information accessed and legitimate need-to-know.',
                    'Incorrect. Tenure doesn\'t automatically grant higher clearance.',
                    'Incorrect. Department size is irrelevant to individual clearance needs.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Security Clearance', 'Classification Levels'],
                    'tags' => ['security-clearance', 'need-to-know'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // NDA Requirements - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Non-disclosure agreements (NDAs) should be signed:',
                'options' => [
                    'Only by executives',
                    'Before accessing confidential information',
                    'After project completion',
                    'Only for external parties',
                ],
                'correct_options' => ['Before accessing confidential information'],
                'justifications' => [
                    'Incorrect. All personnel accessing confidential data need NDAs.',
                    'Correct! NDAs must be executed before granting access to confidential information to ensure legal protection.',
                    'Incorrect. NDAs are preventive, not retroactive measures.',
                    'Incorrect. Both internal employees and external parties may require NDAs.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Non-Disclosure Agreements', 'Confidentiality'],
                    'tags' => ['nda', 'confidentiality'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Training Frequency - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security awareness training should be conducted:',
                'options' => [
                    'Only during onboarding',
                    'Annually and when threats change',
                    'Every five years',
                    'Only after incidents occur',
                ],
                'correct_options' => ['Annually and when threats change'],
                'justifications' => [
                    'Incorrect. One-time training becomes outdated quickly.',
                    'Correct! Annual training with updates for emerging threats keeps security awareness current and relevant.',
                    'Incorrect. Five years is too long given the pace of threat evolution.',
                    'Incorrect. Reactive training after incidents is too late.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security Awareness',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Security Training', 'Awareness Programs'],
                    'tags' => ['security-training', 'awareness-frequency'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Privilege Creep - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'An employee who has changed roles multiple times has accumulated excessive access rights. This situation is called:',
                'options' => [
                    'Access inheritance',
                    'Privilege creep',
                    'Role expansion',
                    'Access evolution',
                ],
                'correct_options' => ['Privilege creep'],
                'justifications' => [
                    'Incorrect. This isn\'t a formal term for accumulated privileges.',
                    'Correct! Privilege creep occurs when users accumulate access rights over time without proper review and removal.',
                    'Incorrect. This suggests legitimate growth rather than a security issue.',
                    'Incorrect. This isn\'t the recognized term for this security problem.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Privilege Management', 'Access Reviews'],
                    'tags' => ['privilege-creep', 'access-management'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Hostile Work Environment - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A hostile work environment can increase security risks by:',
                'options' => [
                    'Improving security awareness',
                    'Creating motivated insider threats',
                    'Enhancing teamwork',
                    'Reducing system vulnerabilities',
                ],
                'correct_options' => ['Creating motivated insider threats'],
                'justifications' => [
                    'Incorrect. Hostile environments decrease security cooperation.',
                    'Correct! Hostile work environments can motivate disgruntled employees to become insider threats.',
                    'Incorrect. Hostile environments destroy teamwork.',
                    'Incorrect. Work environment doesn\'t directly affect technical vulnerabilities.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Workplace Security', 'Insider Threat'],
                    'tags' => ['hostile-environment', 'insider-motivation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Vendor Personnel Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When vendor personnel work on-site, the organization should:',
                'options' => [
                    'Trust the vendor\'s security screening completely',
                    'Require the same security standards as employees',
                    'Allow unrestricted access for efficiency',
                    'Avoid any security requirements',
                ],
                'correct_options' => ['Require the same security standards as employees'],
                'justifications' => [
                    'Incorrect. Trust but verify - organizations need their own standards met.',
                    'Correct! Vendor personnel should meet equivalent security standards to maintain consistent security posture.',
                    'Incorrect. This violates least privilege and increases risk.',
                    'Incorrect. Security requirements are essential regardless of employment status.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Third-Party Personnel',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Vendor Management', 'Third-Party Security'],
                    'tags' => ['vendor-personnel', 'security-standards'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Clean Desk Policy - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A clean desk policy **PRIMARILY** helps prevent:',
                'options' => [
                    'Computer viruses',
                    'Information disclosure through visual observation',
                    'Network attacks',
                    'Password cracking',
                ],
                'correct_options' => ['Information disclosure through visual observation'],
                'justifications' => [
                    'Incorrect. Clean desk policies don\'t affect malware.',
                    'Correct! Clean desk policies prevent unauthorized viewing of sensitive documents and information left on desks.',
                    'Incorrect. Physical desk security doesn\'t impact network attacks.',
                    'Incorrect. Password security is a separate concern.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Clean Desk Policy', 'Physical Security'],
                    'tags' => ['clean-desk', 'information-protection'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Social Engineering Training - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'The **MOST** effective defense against social engineering attacks is:',
                'options' => [
                    'Complex passwords',
                    'Employee security awareness training',
                    'Firewall rules',
                    'Encryption',
                ],
                'correct_options' => ['Employee security awareness training'],
                'justifications' => [
                    'Incorrect. Passwords don\'t prevent social engineering manipulation.',
                    'Correct! Training employees to recognize and respond to social engineering is the most effective defense.',
                    'Incorrect. Firewalls don\'t stop human manipulation.',
                    'Incorrect. Encryption doesn\'t prevent social engineering.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Security Awareness',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Social Engineering', 'Security Awareness'],
                    'tags' => ['social-engineering', 'training-effectiveness'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Mandatory Vacations - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Mandatory vacation policies serve a security purpose by:',
                'options' => [
                    'Reducing employee stress only',
                    'Allowing detection of fraudulent activities',
                    'Saving payroll costs',
                    'Improving morale exclusively',
                ],
                'correct_options' => ['Allowing detection of fraudulent activities'],
                'justifications' => [
                    'Incorrect. While stress reduction occurs, it\'s not the security purpose.',
                    'Correct! Mandatory vacations force job handovers that can reveal fraudulent activities requiring continuous presence.',
                    'Incorrect. Vacations don\'t save payroll costs.',
                    'Incorrect. The security purpose goes beyond morale.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Mandatory Vacation', 'Fraud Detection'],
                    'tags' => ['mandatory-vacation', 'fraud-control'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Exit Interview Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'During exit interviews, which security topic is **MOST** critical to address?',
                'options' => [
                    'Salary satisfaction',
                    'Continuing confidentiality obligations',
                    'Management feedback',
                    'Career plans',
                ],
                'correct_options' => ['Continuing confidentiality obligations'],
                'justifications' => [
                    'Incorrect. Salary discussions aren\'t security-related.',
                    'Correct! Reminding departing employees of ongoing confidentiality obligations is crucial for protecting information.',
                    'Incorrect. Management feedback is HR-focused, not security.',
                    'Incorrect. Future plans aren\'t a security concern.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Exit Procedures', 'Confidentiality'],
                    'tags' => ['exit-interview', 'confidentiality-obligations'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Remote Work Security - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Remote employees pose unique security challenges. The **MOST** significant risk is:',
                'options' => [
                    'Increased electricity costs',
                    'Uncontrolled physical environment',
                    'Reduced productivity',
                    'Time zone differences',
                ],
                'correct_options' => ['Uncontrolled physical environment'],
                'justifications' => [
                    'Incorrect. Electricity costs aren\'t a security risk.',
                    'Correct! Remote work environments lack physical security controls, increasing risks of unauthorized access and information exposure.',
                    'Incorrect. Productivity isn\'t primarily a security concern.',
                    'Incorrect. Time zones create coordination, not security issues.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Remote Work Security', 'Physical Security'],
                    'tags' => ['remote-work', 'physical-environment'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Culture - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'To build a strong security culture, leadership should **PRIMARILY** focus on:',
                'options' => [
                    'Punitive measures for violations',
                    'Leading by example and positive reinforcement',
                    'Technical controls only',
                    'Outsourcing security responsibilities',
                ],
                'correct_options' => ['Leading by example and positive reinforcement'],
                'justifications' => [
                    'Incorrect. Fear-based culture leads to hidden problems.',
                    'Correct! Leadership demonstrating security practices and rewarding good security behavior builds lasting culture.',
                    'Incorrect. Culture requires human elements beyond technical controls.',
                    'Incorrect. Security culture must be internal and organization-wide.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Security Awareness',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Security Culture', 'Leadership'],
                    'tags' => ['security-culture', 'leadership'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Phishing Simulation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'After conducting phishing simulation tests, employees who fail should:',
                'options' => [
                    'Be immediately terminated',
                    'Receive additional targeted training',
                    'Be publicly shamed',
                    'Have their access revoked',
                ],
                'correct_options' => ['Receive additional targeted training'],
                'justifications' => [
                    'Incorrect. Termination for training failures is excessive.',
                    'Correct! Failed phishing tests indicate training needs, not punitive action requirements.',
                    'Incorrect. Shaming destroys trust and security culture.',
                    'Incorrect. Access revocation is too severe for training purposes.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security Awareness',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Phishing Training', 'Security Education'],
                    'tags' => ['phishing-simulation', 'training-response'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Dual Control - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Dual control requires:',
                'options' => [
                    'Two people to complete a critical task',
                    'Duplicate systems for redundancy',
                    'Two-factor authentication',
                    'Double encryption',
                ],
                'correct_options' => ['Two people to complete a critical task'],
                'justifications' => [
                    'Correct! Dual control requires two authorized individuals to complete sensitive operations together.',
                    'Incorrect. This describes system redundancy, not dual control.',
                    'Incorrect. Two-factor authentication is an access control, not dual control.',
                    'Incorrect. This describes a technical control, not personnel control.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Dual Control', 'Security Controls'],
                    'tags' => ['dual-control', 'personnel-controls'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Reference Checks - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Employment reference checks are **MOST** valuable for:',
                'options' => [
                    'Verifying technical skills only',
                    'Confirming employment history and character',
                    'Determining salary requirements',
                    'Assessing physical fitness',
                ],
                'correct_options' => ['Confirming employment history and character'],
                'justifications' => [
                    'Incorrect. References provide more than technical verification.',
                    'Correct! Reference checks verify employment claims and provide character insights crucial for trust assessment.',
                    'Incorrect. Salary discussions aren\'t the security purpose of references.',
                    'Incorrect. Physical fitness isn\'t relevant to most security positions.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Background Verification', 'Reference Checks'],
                    'tags' => ['reference-checks', 'employment-verification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Collusion Prevention - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which control **BEST** prevents collusion between employees?',
                'options' => [
                    'Strong passwords',
                    'Mandatory vacations and job rotation',
                    'Biometric authentication',
                    'Encryption',
                ],
                'correct_options' => ['Mandatory vacations and job rotation'],
                'justifications' => [
                    'Incorrect. Passwords don\'t prevent employees from working together maliciously.',
                    'Correct! Forced absences and role changes disrupt collusive relationships and expose fraudulent schemes.',
                    'Incorrect. Biometrics verify identity but don\'t prevent collusion.',
                    'Incorrect. Encryption protects data but doesn\'t address human collusion.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Collusion Prevention', 'Anti-Fraud Controls'],
                    'tags' => ['collusion', 'fraud-prevention'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Metrics - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which metric **BEST** indicates the effectiveness of security awareness training?',
                'options' => [
                    'Number of training hours completed',
                    'Reduction in security incidents caused by human error',
                    'Training attendance rates',
                    'Quiz scores immediately after training',
                ],
                'correct_options' => ['Reduction in security incidents caused by human error'],
                'justifications' => [
                    'Incorrect. Hours completed don\'t measure behavior change.',
                    'Correct! Reduced human-error incidents directly demonstrates training effectiveness in practice.',
                    'Incorrect. Attendance doesn\'t guarantee learning or application.',
                    'Incorrect. Quiz scores show short-term retention, not behavioral change.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Security Awareness',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Training Metrics', 'Effectiveness Measurement'],
                    'tags' => ['training-metrics', 'effectiveness'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // BYOD Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'In a Bring Your Own Device (BYOD) program, the **PRIMARY** security concern is:',
                'options' => [
                    'Device cost',
                    'Mixing personal and corporate data',
                    'Device performance',
                    'User preference',
                ],
                'correct_options' => ['Mixing personal and corporate data'],
                'justifications' => [
                    'Incorrect. Cost is a financial, not security concern.',
                    'Correct! BYOD creates data commingling risks, making corporate data protection and privacy challenging.',
                    'Incorrect. Performance is a usability, not security issue.',
                    'Incorrect. Preferences don\'t pose security risks.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['BYOD Security', 'Mobile Device Management'],
                    'tags' => ['byod', 'data-separation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Privileged User Monitoring - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Enhanced monitoring of privileged users is justified because:',
                'options' => [
                    'They are less trustworthy',
                    'They have greater potential impact',
                    'They make more mistakes',
                    'They work longer hours',
                ],
                'correct_options' => ['They have greater potential impact'],
                'justifications' => [
                    'Incorrect. Trust levels vary by individual, not role.',
                    'Correct! Privileged users can cause more damage due to elevated access, justifying enhanced monitoring.',
                    'Incorrect. Privilege level doesn\'t correlate with error rates.',
                    'Incorrect. Work hours don\'t justify monitoring levels.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Privileged User Monitoring', 'Risk-Based Controls'],
                    'tags' => ['privileged-users', 'monitoring-justification'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Supply Chain Personnel - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When critical vendors have high employee turnover, the **MOST** appropriate risk mitigation is:',
                'options' => [
                    'Terminate the vendor relationship',
                    'Require notification of personnel changes affecting your account',
                    'Ignore it as vendor\'s internal matter',
                    'Demand they reduce turnover',
                ],
                'correct_options' => ['Require notification of personnel changes affecting your account'],
                'justifications' => [
                    'Incorrect. Termination may not be practical for critical vendors.',
                    'Correct! Notification requirements enable monitoring of access continuity and relationship management risks.',
                    'Incorrect. Vendor personnel changes affect your security posture.',
                    'Incorrect. You can\'t control vendor HR practices directly.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Third-Party Personnel',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Vendor Risk', 'Personnel Changes'],
                    'tags' => ['vendor-turnover', 'risk-mitigation'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Champions - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security champion programs embed security-aware employees in business units to:',
                'options' => [
                    'Replace the security team',
                    'Act as security liaisons and advocates',
                    'Monitor their colleagues',
                    'Reduce security team workload',
                ],
                'correct_options' => ['Act as security liaisons and advocates'],
                'justifications' => [
                    'Incorrect. Champions supplement but don\'t replace security professionals.',
                    'Correct! Security champions bridge security and business units, advocating for security in daily operations.',
                    'Incorrect. Champions promote security, not surveillance.',
                    'Incorrect. While they may help, workload reduction isn\'t the primary goal.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security Awareness',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Security Champions', 'Security Culture'],
                    'tags' => ['security-champions', 'security-advocacy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Workplace Violence - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Workplace violence prevention relates to information security because:',
                'options' => [
                    'It\'s unrelated to information security',
                    'Violent individuals may also commit cyber attacks',
                    'It improves morale only',
                    'It\'s a legal requirement',
                ],
                'correct_options' => ['Violent individuals may also commit cyber attacks'],
                'justifications' => [
                    'Incorrect. Workplace violence can lead to security breaches.',
                    'Correct! Individuals capable of physical violence may escalate to cyber attacks or sabotage as insider threats.',
                    'Incorrect. While morale matters, the security connection is more direct.',
                    'Incorrect. Legal requirements vary, but the security risk is universal.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Workplace Violence', 'Insider Threat'],
                    'tags' => ['workplace-violence', 'threat-correlation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Personnel File Security - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Personnel files containing background check results should be:',
                'options' => [
                    'Publicly accessible for transparency',
                    'Secured with need-to-know access',
                    'Destroyed immediately after hiring',
                    'Shared with all managers',
                ],
                'correct_options' => ['Secured with need-to-know access'],
                'justifications' => [
                    'Incorrect. Personnel files contain sensitive private information.',
                    'Correct! Personnel files must be protected with strict access controls limited to those with legitimate need.',
                    'Incorrect. Records must be retained for legal and security purposes.',
                    'Incorrect. Only specific authorized personnel should access these files.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Records Security', 'Privacy Protection'],
                    'tags' => ['personnel-files', 'access-control'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Contractor Offboarding - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which additional step is **MOST** important when offboarding contractors versus employees?',
                'options' => [
                    'Exit interview',
                    'Verifying return of all access tokens and equipment',
                    'Final payment',
                    'Performance review',
                ],
                'correct_options' => ['Verifying return of all access tokens and equipment'],
                'justifications' => [
                    'Incorrect. Exit interviews are less common for contractors.',
                    'Correct! Contractors may have less accountability, making physical access token and equipment return verification critical.',
                    'Incorrect. Payment is a contractual, not security matter.',
                    'Incorrect. Performance reviews are typically not done for contractors.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Third-Party Personnel',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Contractor Management', 'Offboarding'],
                    'tags' => ['contractor-offboarding', 'access-recovery'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Social Media Screening - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Using social media for pre-employment screening presents which **PRIMARY** risk?',
                'options' => [
                    'Technical complexity',
                    'Legal and discrimination concerns',
                    'Time consumption',
                    'Cost issues',
                ],
                'correct_options' => ['Legal and discrimination concerns'],
                'justifications' => [
                    'Incorrect. Social media screening is technically simple.',
                    'Correct! Social media screening can expose protected class information, creating discrimination liability.',
                    'Incorrect. While time-consuming, this isn\'t the primary risk.',
                    'Incorrect. Social media screening is typically low-cost.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Background Screening', 'Legal Risks'],
                    'tags' => ['social-media-screening', 'discrimination-risk'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Continuous Evaluation - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Continuous evaluation programs that monitor employee behavior for security risks must balance:',
                'options' => [
                    'Cost versus benefit only',
                    'Security needs with privacy rights and employee trust',
                    'Technology with process',
                    'Internal versus external threats',
                ],
                'correct_options' => ['Security needs with privacy rights and employee trust'],
                'justifications' => [
                    'Incorrect. The balance involves more than financial considerations.',
                    'Correct! Continuous monitoring must balance security benefits against privacy concerns and maintaining trust.',
                    'Incorrect. This is implementation detail, not the core balance.',
                    'Incorrect. This categorizes threats but doesn\'t address the monitoring dilemma.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Continuous Evaluation', 'Privacy Balance'],
                    'tags' => ['continuous-monitoring', 'privacy-balance'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Identity Verification - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'I-9 employment verification in the US **PRIMARILY** serves to:',
                'options' => [
                    'Verify security clearance',
                    'Confirm work authorization',
                    'Check criminal history',
                    'Validate technical skills',
                ],
                'correct_options' => ['Confirm work authorization'],
                'justifications' => [
                    'Incorrect. I-9 doesn\'t address security clearances.',
                    'Correct! I-9 verification confirms legal authorization to work in the United States.',
                    'Incorrect. Criminal history requires separate background checks.',
                    'Incorrect. I-9 doesn\'t assess skills or qualifications.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Employment Verification', 'I-9 Compliance'],
                    'tags' => ['i9-verification', 'work-authorization'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Psychological Safety - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Creating psychological safety where employees report security concerns without fear requires:',
                'options' => [
                    'Anonymous reporting only',
                    'Culture change with non-punitive response to honest mistakes',
                    'Financial incentives for reporting',
                    'Mandatory reporting policies',
                ],
                'correct_options' => ['Culture change with non-punitive response to honest mistakes'],
                'justifications' => [
                    'Incorrect. Anonymity helps but doesn\'t create comprehensive psychological safety.',
                    'Correct! True psychological safety requires cultural transformation where honest mistakes lead to learning, not punishment.',
                    'Incorrect. Financial incentives can create perverse motivations.',
                    'Incorrect. Mandates without culture change increase fear of punishment.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Security Awareness',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Psychological Safety', 'Security Culture'],
                    'tags' => ['psychological-safety', 'culture-change'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Tailgating Prevention - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The **MOST** effective control against tailgating is:',
                'options' => [
                    'Security cameras',
                    'Employee awareness and challenge culture',
                    'Faster door closers',
                    'Warning signs',
                ],
                'correct_options' => ['Employee awareness and challenge culture'],
                'justifications' => [
                    'Incorrect. Cameras record but don\'t prevent tailgating.',
                    'Correct! Employees trained to politely challenge unknown individuals provide active tailgating prevention.',
                    'Incorrect. Physical controls help but aren\'t most effective alone.',
                    'Incorrect. Signs are easily ignored by determined intruders.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Awareness',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Physical Security', 'Tailgating Prevention'],
                    'tags' => ['tailgating', 'security-culture'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Performance vs Security - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'An employee bypasses security controls to meet urgent deadlines. Management should:',
                'options' => [
                    'Reward the dedication to deadlines',
                    'Address both the behavior and systemic pressures',
                    'Ignore it if goals were met',
                    'Immediately terminate the employee',
                ],
                'correct_options' => ['Address both the behavior and systemic pressures'],
                'justifications' => [
                    'Incorrect. This reinforces dangerous security bypass behavior.',
                    'Correct! Address the violation while examining systemic issues that create pressure to bypass security.',
                    'Incorrect. Success doesn\'t justify security violations.',
                    'Incorrect. Termination without addressing root causes perpetuates the problem.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Security Culture', 'Behavioral Management'],
                    'tags' => ['security-bypass', 'systemic-issues'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Nepotism Risk - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Hiring family members in the same department creates which security risk?',
                'options' => [
                    'Language barriers',
                    'Potential for collusion',
                    'Skill gaps',
                    'Schedule conflicts',
                ],
                'correct_options' => ['Potential for collusion'],
                'justifications' => [
                    'Incorrect. Family members typically share languages.',
                    'Correct! Family relationships can facilitate collusion and make separation of duties ineffective.',
                    'Incorrect. Skills vary regardless of family relationships.',
                    'Incorrect. Scheduling isn\'t a security concern.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Nepotism', 'Collusion Risk'],
                    'tags' => ['nepotism', 'collusion-risk'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Executive Protection - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Executive protection programs include information security because:',
                'options' => [
                    'Executives have better computers',
                    'Executives are high-value targets for information theft',
                    'It\'s a status symbol',
                    'Executives travel more',
                ],
                'correct_options' => ['Executives are high-value targets for information theft'],
                'justifications' => [
                    'Incorrect. Equipment quality doesn\'t drive protection needs.',
                    'Correct! Executives possess valuable information and decision-making power, making them prime targets for espionage.',
                    'Incorrect. Protection addresses real risks, not status.',
                    'Incorrect. Travel increases some risks but isn\'t the core reason.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Executive Protection', 'Targeted Threats'],
                    'tags' => ['executive-protection', 'high-value-targets'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Termination Timing - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'High-risk terminations should ideally be conducted:',
                'options' => [
                    'On Monday mornings',
                    'At the end of the day, mid-week',
                    'During lunch hours',
                    'On Friday afternoons',
                ],
                'correct_options' => ['At the end of the day, mid-week'],
                'justifications' => [
                    'Incorrect. This gives the terminated employee all week to potentially cause harm.',
                    'Correct! End of day limits immediate access to colleagues, mid-week avoids weekend stewing and Monday confrontations.',
                    'Incorrect. Other employees\' absence complicates security procedures.',
                    'Incorrect. Weekend brooding can escalate emotions before Monday.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Termination Security', 'Risk Management'],
                    'tags' => ['termination-timing', 'risk-mitigation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Privacy vs Security Monitoring - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Implementing employee monitoring systems requires balancing security needs with privacy laws. The **BEST** approach is:',
                'options' => [
                    'Maximum monitoring within legal limits',
                    'Transparent, purpose-limited monitoring with employee input',
                    'Secret monitoring for better detection',
                    'No monitoring to avoid legal issues',
                ],
                'correct_options' => ['Transparent, purpose-limited monitoring with employee input'],
                'justifications' => [
                    'Incorrect. Legal compliance alone doesn\'t ensure ethical or effective monitoring.',
                    'Correct! Transparent, purpose-driven monitoring with stakeholder input balances security, privacy, and trust.',
                    'Incorrect. Secret monitoring destroys trust and may violate laws.',
                    'Incorrect. Some monitoring is necessary for security; complete absence creates blind spots.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Employee Monitoring', 'Privacy Laws'],
                    'tags' => ['monitoring-balance', 'privacy-security'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Access Recertification - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Periodic access recertification where managers review their employees\' access rights helps prevent:',
                'options' => [
                    'External attacks',
                    'Privilege accumulation',
                    'Malware infections',
                    'Social engineering',
                ],
                'correct_options' => ['Privilege accumulation'],
                'justifications' => [
                    'Incorrect. Recertification addresses internal access, not external threats.',
                    'Correct! Regular reviews identify and remove unnecessary access accumulated over time and role changes.',
                    'Incorrect. Access reviews don\'t prevent malware.',
                    'Incorrect. Social engineering exploits human psychology, not access rights.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Access Recertification', 'Privilege Management'],
                    'tags' => ['access-recertification', 'privilege-accumulation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Whistleblower Protection - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Strong whistleblower protections improve security by:',
                'options' => [
                    'Reducing employee satisfaction',
                    'Encouraging reporting of security violations',
                    'Increasing legal liability',
                    'Eliminating insider threats',
                ],
                'correct_options' => ['Encouraging reporting of security violations'],
                'justifications' => [
                    'Incorrect. Protection programs typically improve satisfaction through trust.',
                    'Correct! Whistleblower protections encourage employees to report security issues without fear of retaliation.',
                    'Incorrect. Proper programs reduce liability by addressing issues early.',
                    'Incorrect. They help detect but don\'t eliminate insider threats.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Security Awareness',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Whistleblower Protection', 'Security Reporting'],
                    'tags' => ['whistleblower', 'security-reporting'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Personnel Security Metrics - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'To measure personnel security program effectiveness, which metric combination provides the **MOST** comprehensive view?',
                'options' => [
                    'Only time to fill positions',
                    'Background check pass rates only',
                    'Time to detect insider incidents, training effectiveness, and security culture scores',
                    'Number of terminations only',
                ],
                'correct_options' => ['Time to detect insider incidents, training effectiveness, and security culture scores'],
                'justifications' => [
                    'Incorrect. Hiring speed doesn\'t measure security effectiveness.',
                    'Incorrect. Pass rates alone don\'t indicate program effectiveness.',
                    'Correct! This combination measures prevention (training), detection (incident discovery), and overall program health (culture).',
                    'Incorrect. Termination counts don\'t indicate whether security improved.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Employee Security',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Security Metrics', 'Program Effectiveness'],
                    'tags' => ['personnel-metrics', 'program-effectiveness'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Awareness Control Type - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which control category and control functionality type BEST describes security awareness training?',
                'options' => [
                    'Administrative/Preventive',
                    'Administrative/Detective',
                    'Technical/Corrective',
                    'Logical/Deterrent',
                ],
                'correct_options' => ['Administrative/Preventive'],
                'justifications' => [
                    'Correct! Security awareness training is an administrative control (involving policies, procedures, and training) and is preventive because it seeks to prevent security incidents by educating employees.',
                    'Incorrect. Training does not detect incidents but aims to prevent them through education.',
                    'Incorrect. Security awareness training is not a technical control (software/hardware) and is not corrective as it doesn\'t remedy issues but prevents them.',
                    'Incorrect. Logical controls typically refer to technical measures, and while training can deter, it is best classified as administrative/preventive.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Awareness Training',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Control Types', 'Security Awareness'],
                    'tags' => ['control-types', 'security-awareness', 'administrative-controls'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Awareness Effectiveness Indicator - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security manager is preparing a business case to implement a security awareness program and needs to justify the investment to senior management and the Board of Directors (BoD). Which of the following is the BEST indicator to determine the effectiveness of this program?',
                'options' => [
                    'Participant feedback at the end of the program',
                    'Tests measuring understanding of key security concepts',
                    'Observing trainees applying their learning in practice',
                    'Improvement in compliance rates',
                ],
                'correct_options' => ['Improvement in compliance rates'],
                'justifications' => [
                    'Incorrect. While feedback provides insights into perceived value, it doesn\'t indicate effectiveness in changing behaviors.',
                    'Incorrect. Tests measure understanding but don\'t necessarily translate to behavior change in the workplace.',
                    'Incorrect. While observing application is valuable, it\'s not as comprehensive as overall compliance improvement.',
                    'Correct! Improvement in compliance rates demonstrates that the awareness program has led to better adherence to security policies and procedures, reflecting positive behavior change and organizational culture improvement.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Security Awareness Training',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Training Effectiveness', 'Metrics'],
                    'tags' => ['training-effectiveness', 'compliance-metrics', 'roi'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Champions Role - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The company identifies potential security champions from each department, selecting individuals who have shown an interest in security and possess a good understanding of their department\'s workflows. They choose one champion from the software development team, one from the IT department, one from HR, and one from finance. Which of the following is the PRIMARY role of these security champions?',
                'options' => [
                    'Conducting regular security audits in their departments',
                    'Leading by example in following security policies and procedures',
                    'Developing and implementing new security policies',
                    'Providing advanced technical security training to staff',
                ],
                'correct_options' => ['Leading by example in following security policies and procedures'],
                'justifications' => [
                    'Incorrect. Security audits are typically conducted by dedicated security teams or internal auditors, not departmental champions.',
                    'Correct! The primary role of security champions is to lead by example, promoting and reinforcing security best practices within their departments to foster a culture of security awareness.',
                    'Incorrect. Policy development is generally the responsibility of the security team or management, not individual department champions.',
                    'Incorrect. Advanced technical training is typically delivered by specialized security trainers or external experts.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Awareness Training',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Security Champions', 'Security Culture'],
                    'tags' => ['security-champions', 'security-culture', 'leadership'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Gamification Purpose - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company is looking to enhance its security awareness program and is considering using gamification to improve the program. Which of the following is the PRIMARY reason for using gamification in a security awareness program?',
                'options' => [
                    'To improve the retention and application of security practices',
                    'To allow for tracking and rewarding employee progress',
                    'To make the training more entertaining',
                    'To create a competitive environment among employees',
                ],
                'correct_options' => ['To improve the retention and application of security practices'],
                'justifications' => [
                    'Correct! The primary reason for gamification is to improve retention and application of security practices through engaging, interactive learning experiences using game design elements.',
                    'Incorrect. While tracking and rewards are benefits of gamification, they are not the primary purpose.',
                    'Incorrect. Entertainment is a benefit but the primary purpose is to enhance learning effectiveness.',
                    'Incorrect. Competition can be a secondary effect, but the focus is on enhancing learning outcomes.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Awareness Training',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Gamification', 'Training Methods'],
                    'tags' => ['gamification', 'training-methods', 'engagement'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Training Content Review Triggers - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization has identified the importance of developing and regularly updating the curriculum and materials for security awareness training. To ensure effectiveness, these updates are conducted through a deliberate and structured process, rather than on an ad hoc basis. Which of the following is the LEAST likely reason to trigger a training content review?',
                'options' => [
                    'Introduction of new regulatory requirements',
                    'A significant security incident within the organization',
                    'Feedback from employees about the training program',
                    'The annual scheduled review of the training materials',
                ],
                'correct_options' => ['Feedback from employees about the training program'],
                'justifications' => [
                    'Incorrect. New regulatory requirements often necessitate updates to ensure compliance with latest laws and regulations.',
                    'Incorrect. Significant security incidents can highlight weaknesses and prompt reviews to address gaps.',
                    'Correct! While employee feedback is valuable, it may not always be a strong trigger for structured content review unless it indicates significant deficiencies. This makes it the least likely reason among the options.',
                    'Incorrect. Regularly scheduled reviews ensure training materials remain current and effective.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Awareness Training',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Training Management', 'Content Updates'],
                    'tags' => ['training-updates', 'content-review', 'triggers'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Training Effectiveness Factor - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'For training to be MOST effective, which of the following factors is crucial?',
                'options' => [
                    'The training content is tailored to the target audience',
                    'The training is provided to all employees',
                    'The training is delivered using the latest technology',
                    'The training sessions are scheduled frequently',
                ],
                'correct_options' => ['The training content is tailored to the target audience'],
                'justifications' => [
                    'Correct! Tailoring content to the target audience ensures material is relevant, engaging, and understandable, maximizing impact by addressing specific needs, roles, and responsibilities.',
                    'Incorrect. While important that all receive training, effectiveness is greatly enhanced when tailored to specific roles and needs.',
                    'Incorrect. Technology can enhance delivery but content relevance to the audience is more important than the medium.',
                    'Incorrect. Frequent sessions can reinforce learning, but effectiveness depends primarily on content relevance and customization.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Awareness Training',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Training Best Practices', 'Adult Learning'],
                    'tags' => ['training-effectiveness', 'audience-targeting', 'customization'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Awareness Primary Reason - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the PRIMARY reason for implementing security awareness programs across an organization?',
                'options' => [
                    'To reduce the risk of social engineering attacks',
                    'To comply with regulatory requirements',
                    'To ensure preparedness for potential disasters',
                    'To train staff to respond to potential incidents',
                ],
                'correct_options' => ['To reduce the risk of social engineering attacks'],
                'justifications' => [
                    'Correct! The primary reason is to reduce security risks, particularly social engineering attacks which target human vulnerabilities. Awareness programs create a security-conscious culture.',
                    'Incorrect. Compliance is often a driver but not the primary reason. The ultimate goal is to enhance security and reduce risks.',
                    'Incorrect. Disaster preparedness is typically addressed through separate business continuity and disaster recovery plans.',
                    'Incorrect. Training for incident response is important but part of the broader goal of creating security-conscious culture.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Awareness Training',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Security Awareness Programs', 'Human Factors'],
                    'tags' => ['security-awareness', 'social-engineering', 'program-objectives'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Program Effectiveness Measurement - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following is MOST important to determine the effectiveness of a security awareness program in an organization?',
                'options' => [
                    'A reduction in the number of security violations being reported',
                    'An increase in the number of security violations being reported',
                    'An increase in the post-program feedback score',
                    'An increase in the frequency of security awareness sessions conducted',
                ],
                'correct_options' => ['An increase in the number of security violations being reported'],
                'justifications' => [
                    'Incorrect. Reduction in reports could indicate violations are not being detected or reported, not necessarily fewer violations.',
                    'Correct! Increased reporting indicates employees are more aware of security policies and actively identifying/reporting issues, showing improved security awareness and vigilance.',
                    'Incorrect. Feedback scores indicate how well-received training was, not how well knowledge is applied in practice.',
                    'Incorrect. More frequent sessions don\'t necessarily equate to effective training. The key is impact on behavior and awareness.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Security Awareness Training',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Program Metrics', 'Effectiveness Measurement'],
                    'tags' => ['program-effectiveness', 'metrics', 'reporting-culture'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Phishing Attack Response - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Even after conducting regular security awareness training, an organization suffers a major phishing attack. This attack resulted in several employees inadvertently compromising sensitive information. What should the organization do next to enhance its security awareness program and prevent such incidents in the future?',
                'options' => [
                    'Incorporate phishing simulations into the training program',
                    'Make employees sign an acknowledgment after completing the training program',
                    'Conduct more frequent training sessions',
                    'Implement stricter disciplinary actions for employees who fall for phishing attacks',
                ],
                'correct_options' => ['Incorporate phishing simulations into the training program'],
                'justifications' => [
                    'Correct! Phishing simulations provide hands-on experience and help employees recognize and respond to phishing attempts in a safe environment, reinforcing training and making employees more vigilant.',
                    'Incorrect. Signing acknowledgments ensures completion but doesn\'t enhance ability to recognize phishing attacks. It\'s administrative rather than educational.',
                    'Incorrect. Increasing frequency can help but is not as targeted or effective as specific phishing simulations for the identified issue.',
                    'Incorrect. Stricter discipline may create fear culture and reduce incident reporting. It doesn\'t address the root cause - need for better training.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security Awareness Training',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Personnel Security',
                    'references' => ['Phishing Training', 'Security Simulations'],
                    'tags' => ['phishing-simulations', 'training-enhancement', 'incident-response'],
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
            $this->command->info("✅ Seeded {$createdCount} Personnel Security questions successfully!");

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Failed to seed questions: '.$e->getMessage());
            throw $e;
        }
    }
}
