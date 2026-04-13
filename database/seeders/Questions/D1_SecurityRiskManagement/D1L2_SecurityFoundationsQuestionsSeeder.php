<?php

namespace Database\Seeders\Questions\D1_SecurityRiskManagement;

use App\Models\Bloom;
use App\Models\DifficultyLevel;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L2_SecurityFoundationsQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D1L2 Security Foundations Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Five Pillars of Information Security - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following is **NOT** one of the five pillars of information security?',
                'options' => [
                    'Confidentiality',
                    'Integrity',
                    'Availability',
                    'Redundancy',
                ],
                'correct_options' => ['Redundancy'],
                'justifications' => [
                    'Incorrect. Confidentiality is one of the core pillars, ensuring information is accessible only to authorized individuals.',
                    'Incorrect. Integrity is a fundamental pillar, ensuring data accuracy and trustworthiness.',
                    'Incorrect. Availability is a key pillar, ensuring authorized users can access information when needed.',
                    'Correct! Redundancy is a method to achieve availability, not one of the five pillars. The five pillars are Confidentiality, Integrity, Availability, Authenticity, and Non-repudiation.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['CISSP Official Study Guide'],
                    'tags' => ['security-pillars', 'fundamentals'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // CIA Triad - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A healthcare organization implements encryption for patient records to prevent unauthorized disclosure. Which security pillar does this **PRIMARY** address?',
                'options' => [
                    'Availability',
                    'Integrity',
                    'Confidentiality',
                    'Non-repudiation',
                ],
                'correct_options' => ['Confidentiality'],
                'justifications' => [
                    'Incorrect. Availability ensures systems are accessible when needed, not about preventing disclosure.',
                    'Incorrect. While encryption can support integrity through digital signatures, preventing disclosure is primarily about confidentiality.',
                    'Correct! Encryption primarily addresses confidentiality by ensuring only authorized parties can read the information.',
                    'Incorrect. Non-repudiation proves the origin of data and prevents denial of actions, not preventing disclosure.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['NIST SP 800-53'],
                    'tags' => ['cia-triad', 'confidentiality', 'encryption'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authenticity - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Digital signatures primarily support which two pillars of information security?',
                'options' => [
                    'Confidentiality and Availability',
                    'Integrity and Authenticity',
                    'Availability and Non-repudiation',
                    'Confidentiality and Integrity',
                ],
                'correct_options' => ['Integrity and Authenticity'],
                'justifications' => [
                    'Incorrect. Digital signatures do not encrypt data (confidentiality) or ensure system uptime (availability).',
                    'Correct! Digital signatures verify data hasn\'t been altered (integrity) and confirm the sender\'s identity (authenticity).',
                    'Incorrect. While digital signatures support non-repudiation, they don\'t ensure availability.',
                    'Incorrect. Digital signatures don\'t provide confidentiality as they don\'t encrypt the message content.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['NIST SP 800-175B'],
                    'tags' => ['digital-signatures', 'authenticity', 'integrity'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Non-repudiation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'An e-commerce platform needs to ensure that customers cannot deny placing orders after confirmation. Which security mechanism would **BEST** provide this capability?',
                'options' => [
                    'SSL/TLS encryption',
                    'Multi-factor authentication',
                    'Digital signatures with timestamp',
                    'Session logging and monitoring',
                ],
                'correct_options' => ['Digital signatures with timestamp'],
                'justifications' => [
                    'Incorrect. SSL/TLS provides confidentiality in transit but doesn\'t prevent repudiation of transactions.',
                    'Incorrect. MFA strengthens authentication but doesn\'t provide proof of transaction commitment.',
                    'Correct! Digital signatures with timestamps provide non-repudiation by cryptographically proving who performed an action and when.',
                    'Incorrect. Logs can be altered or disputed; they don\'t provide cryptographic proof of action.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['NIST SP 800-32'],
                    'tags' => ['non-repudiation', 'digital-signatures', 'e-commerce'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // CIA Triad Balance - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A financial institution implements strong encryption requiring complex passwords and biometric authentication. Users complain about system slowness and lockouts. This scenario demonstrates a conflict between which security pillars?',
                'options' => [
                    'Confidentiality and Integrity',
                    'Integrity and Availability',
                    'Confidentiality and Availability',
                    'Authenticity and Non-repudiation',
                ],
                'correct_options' => ['Confidentiality and Availability'],
                'justifications' => [
                    'Incorrect. The scenario doesn\'t describe integrity measures conflicting with confidentiality.',
                    'Incorrect. The integrity pillar isn\'t the primary focus of the described security measures.',
                    'Correct! Strong encryption and authentication (confidentiality) are impacting system performance and access (availability).',
                    'Incorrect. The scenario doesn\'t involve proving identity or preventing denial of actions.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['CISSP CBK'],
                    'tags' => ['cia-triad', 'security-balance', 'trade-offs'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security vs Usability - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A government agency requires 20-character passwords changed monthly, smart card authentication, and 5-minute session timeouts. Staff productivity has decreased 40%. As CISO, what is the **MOST** appropriate response?',
                'options' => [
                    'Maintain current controls as security is paramount',
                    'Remove smart card requirement to improve usability',
                    'Conduct risk assessment to balance security and operational needs',
                    'Implement single sign-on to reduce authentication burden',
                ],
                'correct_options' => ['Conduct risk assessment to balance security and operational needs'],
                'justifications' => [
                    'Incorrect. Ignoring operational impact violates the principle of balancing security objectives with business needs.',
                    'Incorrect. Removing controls without analysis could expose the organization to unacceptable risks.',
                    'Correct! A risk assessment will identify which controls provide value versus operational impact, enabling informed decisions.',
                    'Incorrect. While SSO might help, implementing it without assessment might not address the root issues or maintain required security.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['NIST RMF', 'ISO 27001'],
                    'tags' => ['risk-management', 'security-balance', 'usability'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Defense in Depth - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'The security principle of "Defense in Depth" is **BEST** described as:',
                'options' => [
                    'Using the strongest available security control',
                    'Implementing multiple layers of security controls',
                    'Focusing security on the network perimeter',
                    'Encrypting all data at rest and in transit',
                ],
                'correct_options' => ['Implementing multiple layers of security controls'],
                'justifications' => [
                    'Incorrect. Defense in depth isn\'t about one strong control but multiple complementary controls.',
                    'Correct! Defense in depth implements multiple overlapping security controls so if one fails, others provide protection.',
                    'Incorrect. This describes perimeter security, which is insufficient in modern environments.',
                    'Incorrect. Encryption is important but represents only one layer in a defense in depth strategy.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['NIST SP 800-53'],
                    'tags' => ['defense-in-depth', 'security-principles'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Least Privilege - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A database administrator needs occasional access to production servers for emergency fixes. According to least privilege principle, which approach is **MOST** appropriate?',
                'options' => [
                    'Grant permanent administrative access for quick response',
                    'Require written approval for each access request',
                    'Implement just-in-time privileged access management',
                    'Provide read-only access with escalation procedures',
                ],
                'correct_options' => ['Implement just-in-time privileged access management'],
                'justifications' => [
                    'Incorrect. Permanent elevated access violates least privilege and increases insider threat risk.',
                    'Incorrect. Manual approval processes may delay critical fixes and don\'t enforce time limits.',
                    'Correct! Just-in-time access grants privileges only when needed and automatically revokes them, perfectly implementing least privilege.',
                    'Incorrect. Read-only access won\'t allow emergency fixes, defeating the business requirement.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['NIST SP 800-53 AC-6'],
                    'tags' => ['least-privilege', 'access-control', 'pam'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Separation of Duties - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A small startup with 5 employees needs to implement separation of duties for financial transactions. Which approach is **MOST** practical?',
                'options' => [
                    'Hire additional staff to ensure proper separation',
                    'Implement compensating controls like audit logs and reviews',
                    'Exempt small organizations from separation requirements',
                    'Outsource all financial operations to third parties',
                ],
                'correct_options' => ['Implement compensating controls like audit logs and reviews'],
                'justifications' => [
                    'Incorrect. Hiring staff solely for separation of duties isn\'t cost-effective for small organizations.',
                    'Correct! When full separation isn\'t feasible, compensating controls like detailed logging and regular reviews can mitigate risks.',
                    'Incorrect. Size doesn\'t exempt organizations from security principles; they must find appropriate implementations.',
                    'Incorrect. Outsourcing introduces new risks and doesn\'t eliminate the need for internal controls.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['COSO Framework', 'SOX Compliance'],
                    'tags' => ['separation-of-duties', 'compensating-controls', 'small-business'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Need to Know - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A military contractor implements both security clearance levels and need-to-know policies. An engineer with Top Secret clearance requests access to a Secret-level project outside their department. What should happen?',
                'options' => [
                    'Grant access due to higher clearance level',
                    'Deny access due to lack of need-to-know',
                    'Grant read-only access as a compromise',
                    'Escalate to security officer for exception',
                ],
                'correct_options' => ['Deny access due to lack of need-to-know'],
                'justifications' => [
                    'Incorrect. Higher clearance doesn\'t override need-to-know requirements; both must be satisfied.',
                    'Correct! Need-to-know is independent of clearance level. Without legitimate need, access must be denied regardless of clearance.',
                    'Incorrect. Partial access still violates need-to-know if there\'s no legitimate business requirement.',
                    'Incorrect. Clear policy violations shouldn\'t be escalated for exceptions without compelling justification.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['NISPOM', 'DoD 5220.22-M'],
                    'tags' => ['need-to-know', 'access-control', 'classification'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zero Trust - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which statement **BEST** describes the Zero Trust security model?',
                'options' => [
                    'Trust internal network traffic but verify external connections',
                    'Never trust, always verify regardless of source',
                    'Trust verified users for the duration of their session',
                    'Implement strong perimeter defenses to create trusted zones',
                ],
                'correct_options' => ['Never trust, always verify regardless of source'],
                'justifications' => [
                    'Incorrect. Zero Trust explicitly rejects the concept of trusted internal networks.',
                    'Correct! Zero Trust assumes no implicit trust and continuously verifies every transaction regardless of source.',
                    'Incorrect. Zero Trust requires continuous verification, not just initial authentication.',
                    'Incorrect. Zero Trust moves away from perimeter-based security to identity-based verification.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['NIST SP 800-207'],
                    'tags' => ['zero-trust', 'security-architecture', 'modern-security'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Fail Secure vs Fail Safe - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A biometric door lock at a data center loses power during a fire alarm. The door automatically unlocks. This is an example of:',
                'options' => [
                    'Fail secure design prioritizing safety',
                    'Fail safe design prioritizing human safety',
                    'Security control failure requiring backup power',
                    'Improper implementation of physical security',
                ],
                'correct_options' => ['Fail safe design prioritizing human safety'],
                'justifications' => [
                    'Incorrect. Fail secure would keep the door locked, which could trap people during emergencies.',
                    'Correct! Fail safe designs prioritize human safety over security, unlocking doors during emergencies to allow evacuation.',
                    'Incorrect. This is intentional design, not a failure. Life safety requirements override security in emergencies.',
                    'Incorrect. This is proper implementation following life safety codes that require emergency egress.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['NFPA 101', 'IBC Fire Codes'],
                    'tags' => ['fail-safe', 'fail-secure', 'physical-security', 'life-safety'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Privacy by Design - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A social media company is designing a new feature. Which approach **BEST** demonstrates Privacy by Design principles?',
                'options' => [
                    'Add privacy controls after the feature is built',
                    'Make all data private by default with user opt-in for sharing',
                    'Include privacy notice in terms of service',
                    'Encrypt data in transit between services',
                ],
                'correct_options' => ['Make all data private by default with user opt-in for sharing'],
                'justifications' => [
                    'Incorrect. Privacy by Design requires embedding privacy from the start, not as an afterthought.',
                    'Correct! Privacy by Design emphasizes privacy as the default setting, requiring explicit user consent for data sharing.',
                    'Incorrect. Legal notices alone don\'t constitute Privacy by Design; technical controls must be built in.',
                    'Incorrect. While encryption is good practice, Privacy by Design encompasses broader privacy principles beyond security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['GDPR Article 25', 'Privacy by Design Framework'],
                    'tags' => ['privacy-by-design', 'data-protection', 'gdpr'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Through Obscurity - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is "security through obscurity" considered a poor primary security strategy?',
                'options' => [
                    'It is too expensive to implement',
                    'It violates regulatory requirements',
                    'Discovery of the obscured information eliminates all protection',
                    'It requires constant maintenance and updates',
                ],
                'correct_options' => ['Discovery of the obscured information eliminates all protection'],
                'justifications' => [
                    'Incorrect. Obscurity is often cheap to implement, which makes it tempting but ineffective.',
                    'Incorrect. While not recommended, obscurity doesn\'t inherently violate regulations.',
                    'Correct! Once obscured information is discovered, all security is lost since it relies solely on secrecy rather than strong controls.',
                    'Incorrect. Obscurity typically requires little maintenance, but provides little real security.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Kerckhoffs\'s Principle'],
                    'tags' => ['security-through-obscurity', 'security-principles'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Open Design Principle - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Your organization is developing a proprietary encryption algorithm. The board insists on keeping it secret for competitive advantage. As CISO, how do you **BEST** address this situation?',
                'options' => [
                    'Support the board\'s decision to protect intellectual property',
                    'Propose publishing the algorithm for peer review while keeping implementation details secret',
                    'Recommend using established algorithms and focusing innovation on implementation',
                    'Suggest patenting the algorithm to protect it while allowing review',
                ],
                'correct_options' => ['Recommend using established algorithms and focusing innovation on implementation'],
                'justifications' => [
                    'Incorrect. Secret algorithms violate Kerckhoffs\'s principle and likely contain undiscovered vulnerabilities.',
                    'Incorrect. Even with publication, proprietary algorithms lack the extensive analysis of established standards.',
                    'Correct! Established algorithms have undergone extensive peer review. Innovation should focus on secure implementation rather than reinventing cryptography.',
                    'Incorrect. Patents require disclosure but don\'t guarantee security; cryptographic security requires extensive peer review over years.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Kerckhoffs\'s Principle', 'NIST Cryptographic Standards'],
                    'tags' => ['open-design', 'cryptography', 'security-principles'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Complete Mediation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A web application caches user permissions for 24 hours to improve performance. A user\'s access is revoked but they can still access resources. This violates which security principle?',
                'options' => [
                    'Least privilege',
                    'Separation of duties',
                    'Complete mediation',
                    'Fail secure',
                ],
                'correct_options' => ['Complete mediation'],
                'justifications' => [
                    'Incorrect. Least privilege relates to minimal necessary access, not verification frequency.',
                    'Incorrect. This scenario doesn\'t involve dividing critical functions between multiple people.',
                    'Correct! Complete mediation requires checking authorization for every access. Caching violates this by not rechecking permissions.',
                    'Incorrect. Fail secure relates to behavior during system failures, not normal operation.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Saltzer and Schroeder Design Principles'],
                    'tags' => ['complete-mediation', 'access-control', 'caching'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Psychological Acceptability - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Users consistently write down passwords and share smart cards to "help" colleagues. As security architect, which principle should guide your solution design?',
                'options' => [
                    'Implement stricter penalties for policy violations',
                    'Add more security training sessions',
                    'Redesign authentication to align with workflow',
                    'Deploy surveillance to catch violators',
                ],
                'correct_options' => ['Redesign authentication to align with workflow'],
                'justifications' => [
                    'Incorrect. Penalties don\'t address why users circumvent security; they may just hide it better.',
                    'Incorrect. If security interferes with work, training won\'t overcome the need to be productive.',
                    'Correct! Psychological acceptability principle states security must not interfere with legitimate work. Redesign is needed.',
                    'Incorrect. Surveillance treats symptoms not causes and may damage organizational trust.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Saltzer and Schroeder', 'Human Factors in Security'],
                    'tags' => ['psychological-acceptability', 'usability', 'human-factors'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Economy of Mechanism - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The principle of "economy of mechanism" in security design suggests:',
                'options' => [
                    'Using the cheapest security solutions available',
                    'Keeping security mechanisms as simple as possible',
                    'Minimizing the number of security controls',
                    'Sharing security mechanisms across systems',
                ],
                'correct_options' => ['Keeping security mechanisms as simple as possible'],
                'justifications' => [
                    'Incorrect. Economy refers to simplicity, not financial cost.',
                    'Correct! Simple mechanisms are easier to analyze, implement correctly, and maintain securely.',
                    'Incorrect. It\'s about simplicity of individual mechanisms, not reducing their quantity.',
                    'Incorrect. Sharing mechanisms may increase complexity and violate the principle.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Saltzer and Schroeder Design Principles'],
                    'tags' => ['economy-of-mechanism', 'security-design', 'simplicity'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Leveraging Existing Components - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'When implementing cryptographic functions, security professionals should:',
                'options' => [
                    'Create custom algorithms for better security',
                    'Use well-tested standard libraries',
                    'Modify existing algorithms for uniqueness',
                    'Develop in-house solutions for control',
                ],
                'correct_options' => ['Use well-tested standard libraries'],
                'justifications' => [
                    'Incorrect. Custom cryptography is extremely difficult and likely to have vulnerabilities.',
                    'Correct! Standard libraries have been extensively tested and reviewed by experts.',
                    'Incorrect. Modifying algorithms destroys their security properties and voids analysis.',
                    'Incorrect. In-house cryptography lacks the peer review necessary for security.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['NIST Cryptographic Guidelines'],
                    'tags' => ['cryptography', 'secure-coding', 'best-practices'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Weakest Link - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company has strong firewall rules, IDS/IPS, and encryption but suffers a breach through a phishing email. This **BEST** illustrates:',
                'options' => [
                    'Technical controls are ineffective against modern threats',
                    'Security is only as strong as its weakest link',
                    'Email security should be the top priority',
                    'User training eliminates security risks',
                ],
                'correct_options' => ['Security is only as strong as its weakest link'],
                'justifications' => [
                    'Incorrect. Technical controls are effective but must be part of comprehensive security including user awareness.',
                    'Correct! Despite strong technical controls, the human element was the weakest link that attackers exploited.',
                    'Incorrect. While email security is important, this illustrates a broader principle about comprehensive security.',
                    'Incorrect. Training reduces but cannot eliminate human susceptibility to sophisticated attacks.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['NIST Cybersecurity Framework'],
                    'tags' => ['weakest-link', 'human-factors', 'phishing'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Single Point of Failure - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A hospital relies on a single authentication server for all systems. What security concern does this **PRIMARILY** represent?',
                'options' => [
                    'Violation of least privilege',
                    'Single point of failure',
                    'Lack of defense in depth',
                    'Poor separation of duties',
                ],
                'correct_options' => ['Single point of failure'],
                'justifications' => [
                    'Incorrect. This scenario doesn\'t relate to access levels or permissions.',
                    'Correct! A single authentication server represents a critical single point of failure affecting all systems.',
                    'Incorrect. While related, the primary issue is the single point of failure in authentication.',
                    'Incorrect. This doesn\'t involve dividing responsibilities between different entities.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['NIST SP 800-53 CP-7'],
                    'tags' => ['single-point-of-failure', 'availability', 'resilience'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Work Factor - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In cryptography, "work factor" refers to:',
                'options' => [
                    'The effort required to implement encryption',
                    'The time and resources needed to break encryption',
                    'The processing overhead of encryption operations',
                    'The complexity of key management',
                ],
                'correct_options' => ['The time and resources needed to break encryption'],
                'justifications' => [
                    'Incorrect. Work factor measures attack difficulty, not implementation effort.',
                    'Correct! Work factor quantifies the computational effort an attacker needs to break the encryption.',
                    'Incorrect. This describes performance impact, not security work factor.',
                    'Incorrect. Key management complexity is separate from cryptographic work factor.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Applied Cryptography', 'NIST SP 800-57'],
                    'tags' => ['work-factor', 'cryptography', 'security-metrics'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Secure by Default - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A new cloud storage service launches with all files publicly readable unless users change settings. This violates which principle?',
                'options' => [
                    'Least privilege',
                    'Secure by default',
                    'Complete mediation',
                    'Separation of duties',
                ],
                'correct_options' => ['Secure by default'],
                'justifications' => [
                    'Incorrect. While related, least privilege focuses on minimal necessary access, not default configurations.',
                    'Correct! Secure by default requires systems to start in their most secure configuration, not open access.',
                    'Incorrect. Complete mediation relates to checking every access attempt, not default settings.',
                    'Incorrect. This doesn\'t involve dividing critical functions between entities.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['OWASP Secure Design', 'Privacy by Design'],
                    'tags' => ['secure-by-default', 'configuration', 'cloud-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Trust but Verify - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A partner organization provides security audit reports for their systems that connect to yours. Following "trust but verify," you should:',
                'options' => [
                    'Accept the reports as sufficient evidence',
                    'Require your own full security assessment',
                    'Review reports and perform targeted validation testing',
                    'Reject the connection until you can audit them',
                ],
                'correct_options' => ['Review reports and perform targeted validation testing'],
                'justifications' => [
                    'Incorrect. Accepting without verification violates the "verify" component.',
                    'Incorrect. Full reassessment ignores the "trust" component and may damage partnerships.',
                    'Correct! Trust but verify means accepting their work but validating critical areas affecting your security.',
                    'Incorrect. This shows no trust and could harm business relationships unnecessarily.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Third-Party Risk Management'],
                    'tags' => ['trust-but-verify', 'third-party-risk', 'partnerships'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Diversity of Defense - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Your organization uses the same firewall vendor across all locations. A zero-day vulnerability is discovered. Which principle would have **BEST** mitigated this risk?',
                'options' => [
                    'Defense in depth',
                    'Diversity of defense',
                    'Redundancy',
                    'Least common mechanism',
                ],
                'correct_options' => ['Diversity of defense'],
                'justifications' => [
                    'Incorrect. Defense in depth adds layers but doesn\'t address vendor concentration risk.',
                    'Correct! Diversity of defense uses different vendors/technologies to prevent single vulnerabilities affecting everything.',
                    'Incorrect. Redundancy provides availability but identical systems share the same vulnerabilities.',
                    'Incorrect. Least common mechanism minimizes sharing, not vendor diversity.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Defense in Depth Strategy'],
                    'tags' => ['diversity-of-defense', 'vendor-management', 'zero-day'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Accountability - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which security mechanism **BEST** supports the principle of accountability?',
                'options' => [
                    'Encryption',
                    'Audit logging',
                    'Access control lists',
                    'Intrusion detection systems',
                ],
                'correct_options' => ['Audit logging'],
                'justifications' => [
                    'Incorrect. Encryption provides confidentiality, not accountability.',
                    'Correct! Audit logs record who did what and when, enabling accountability for actions.',
                    'Incorrect. ACLs control access but don\'t track actual usage.',
                    'Incorrect. IDS detect attacks but don\'t provide user accountability.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['NIST SP 800-53 AU family'],
                    'tags' => ['accountability', 'audit-logging', 'monitoring'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Timely Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security team discovers a critical vulnerability on Friday afternoon. Following the principle of timely security response, they should:',
                'options' => [
                    'Wait until Monday for the full team',
                    'Implement a temporary mitigation immediately',
                    'Schedule patching for the next maintenance window',
                    'Notify management and await direction',
                ],
                'correct_options' => ['Implement a temporary mitigation immediately'],
                'justifications' => [
                    'Incorrect. Critical vulnerabilities require immediate action regardless of timing.',
                    'Correct! Timely response demands immediate mitigation even if temporary, with permanent fixes following.',
                    'Incorrect. Scheduled maintenance windows don\'t apply to critical security issues.',
                    'Incorrect. While notification is important, mitigation shouldn\'t wait for management decisions.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Incident Response Best Practices'],
                    'tags' => ['incident-response', 'vulnerability-management', 'timely-response'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Governance vs Management - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'The board of directors approves a new information security policy requiring encryption of customer data. The CISO implements technical controls. This scenario demonstrates:',
                'options' => [
                    'Security management directing governance',
                    'Governance setting direction for management',
                    'Operational security overriding strategic decisions',
                    'Technical implementation preceding policy',
                ],
                'correct_options' => ['Governance setting direction for management'],
                'justifications' => [
                    'Incorrect. Management implements governance decisions, not the reverse.',
                    'Correct! The board (governance) sets policy direction, which management (CISO) implements through controls.',
                    'Incorrect. This shows proper flow from strategic to operational, not override.',
                    'Incorrect. Policy preceded implementation in this scenario.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['ISO 27014', 'COBIT'],
                    'tags' => ['governance', 'management', 'organizational-structure'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk vs Threat vs Vulnerability - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'An unpatched web server (________) could be exploited by hackers (________) resulting in data breach (________).',
                'options' => [
                    'Threat, Vulnerability, Risk',
                    'Vulnerability, Threat, Risk',
                    'Risk, Threat, Vulnerability',
                    'Vulnerability, Risk, Threat',
                ],
                'correct_options' => ['Vulnerability, Threat, Risk'],
                'justifications' => [
                    'Incorrect. The unpatched server is a vulnerability not a threat.',
                    'Correct! Unpatched server = vulnerability, hackers = threat, potential breach = risk.',
                    'Incorrect. Risk is the potential impact, not the unpatched server.',
                    'Incorrect. Risk is the potential outcome, not the actor.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['NIST Risk Management Framework'],
                    'tags' => ['risk', 'threat', 'vulnerability', 'terminology'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Metrics - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A CISO reports "100% of systems patched within SLA" but breaches increased 50%. This **MOST** likely indicates:',
                'options' => [
                    'Patching is ineffective against modern threats',
                    'The metrics don\'t measure actual security outcomes',
                    'Attackers have moved to zero-day exploits',
                    'Additional security controls are needed',
                ],
                'correct_options' => ['The metrics don\'t measure actual security outcomes'],
                'justifications' => [
                    'Incorrect. Patching remains effective; the issue is measurement focus.',
                    'Correct! Compliance metrics (patching SLA) don\'t necessarily correlate with security effectiveness (preventing breaches).',
                    'Incorrect. While possible, the disconnect between metrics and outcomes is the primary issue.',
                    'Incorrect. The problem is measuring the wrong things, not necessarily missing controls.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Security Metrics Guide'],
                    'tags' => ['metrics', 'measurement', 'effectiveness'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Culture - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Employees regularly report suspicious emails without prompting. This **BEST** demonstrates:',
                'options' => [
                    'Effective security awareness training',
                    'Strong security culture',
                    'Compliance with security policies',
                    'Fear of security violations',
                ],
                'correct_options' => ['Strong security culture'],
                'justifications' => [
                    'Incorrect. Training may contribute but voluntary reporting indicates deeper cultural adoption.',
                    'Correct! Unprompted security-conscious behavior demonstrates embedded security culture beyond mere training.',
                    'Incorrect. This goes beyond compliance to proactive security participation.',
                    'Incorrect. Fear-based reporting would be reactive; this shows positive engagement.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Security Culture Framework'],
                    'tags' => ['security-culture', 'awareness', 'human-factors'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Shared Responsibility Model - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company using IaaS experiences a breach due to misconfigured security groups. According to the shared responsibility model, this is the responsibility of:',
                'options' => [
                    'The cloud provider exclusively',
                    'The customer exclusively',
                    'Both equally',
                    'Neither - it\'s a design flaw',
                ],
                'correct_options' => ['The customer exclusively'],
                'justifications' => [
                    'Incorrect. IaaS providers secure infrastructure but customers configure security groups.',
                    'Correct! In IaaS, customers are responsible for configuring security controls like security groups and network ACLs.',
                    'Incorrect. The shared model clearly delineates this as customer responsibility in IaaS.',
                    'Incorrect. Security group configuration is explicitly customer responsibility in IaaS.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['AWS Shared Responsibility Model', 'CSA Cloud Controls'],
                    'tags' => ['cloud-security', 'shared-responsibility', 'iaas'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Boundaries - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security boundary is **BEST** defined as:',
                'options' => [
                    'The physical perimeter of a facility',
                    'Where trust levels change requiring access control',
                    'The firewall between internal and external networks',
                    'The limit of security team responsibility',
                ],
                'correct_options' => ['Where trust levels change requiring access control'],
                'justifications' => [
                    'Incorrect. Security boundaries include but aren\'t limited to physical perimeters.',
                    'Correct! Security boundaries exist wherever trust levels change, requiring access controls and validation.',
                    'Incorrect. Firewalls are one type of boundary enforcement, not the definition.',
                    'Incorrect. This describes organizational boundaries, not security boundaries.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Security Architecture Principles'],
                    'tags' => ['security-boundaries', 'trust-zones', 'architecture'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Residual Risk - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'After implementing firewalls, IDS, and security training, a risk assessment shows remaining risk of data breach at $50,000 annual loss expectancy. Management should:',
                'options' => [
                    'Implement additional controls to eliminate risk',
                    'Accept the residual risk if within risk appetite',
                    'Transfer all remaining risk through insurance',
                    'Avoid the risk by discontinuing the activity',
                ],
                'correct_options' => ['Accept the residual risk if within risk appetite'],
                'justifications' => [
                    'Incorrect. Eliminating all risk is impossible and attempting it is not cost-effective.',
                    'Correct! Residual risk within organizational risk appetite should be formally accepted by management.',
                    'Incorrect. Insurance transfers some financial impact but doesn\'t eliminate operational risks.',
                    'Incorrect. Avoiding all activities with risk would prevent business operations.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['ISO 31000', 'NIST RMF'],
                    'tags' => ['residual-risk', 'risk-management', 'risk-acceptance'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security vs Privacy - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security and privacy are:',
                'options' => [
                    'The same concept with different names',
                    'Completely unrelated concepts',
                    'Related but distinct concepts',
                    'Privacy is a subset of security',
                ],
                'correct_options' => ['Related but distinct concepts'],
                'justifications' => [
                    'Incorrect. Security protects data while privacy governs appropriate use.',
                    'Incorrect. They overlap significantly in protecting personal information.',
                    'Correct! Security and privacy are related (both protect information) but distinct (security=protection, privacy=appropriate use).',
                    'Incorrect. Privacy has elements beyond security, including legal and ethical dimensions.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Privacy vs Security Frameworks'],
                    'tags' => ['privacy', 'security', 'concepts'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Information Classification - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The **PRIMARY** purpose of information classification is to:',
                'options' => [
                    'Comply with regulatory requirements',
                    'Determine appropriate protection levels',
                    'Identify data owners',
                    'Support data retention policies',
                ],
                'correct_options' => ['Determine appropriate protection levels'],
                'justifications' => [
                    'Incorrect. Compliance may require classification but isn\'t the primary purpose.',
                    'Correct! Classification primarily ensures information receives protection appropriate to its sensitivity and value.',
                    'Incorrect. Ownership is important but secondary to determining protection needs.',
                    'Incorrect. Retention is influenced by classification but isn\'t the main purpose.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Data Classification Standards'],
                    'tags' => ['data-classification', 'information-protection'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security States - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Data at rest encryption protects against different threats than data in transit encryption. This exemplifies:',
                'options' => [
                    'Defense in depth requiring multiple controls',
                    'Different data states require different protections',
                    'Encryption is insufficient as sole protection',
                    'Performance impacts of multiple encryption layers',
                ],
                'correct_options' => ['Different data states require different protections'],
                'justifications' => [
                    'Incorrect. While true, this specifically illustrates state-based protection needs.',
                    'Correct! Data faces different threats in different states (rest, transit, use) requiring state-appropriate controls.',
                    'Incorrect. The point is about state-specific threats, not encryption insufficiency.',
                    'Incorrect. This is about threat models, not performance considerations.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Data Protection Standards'],
                    'tags' => ['data-states', 'encryption', 'data-protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Awareness vs Training - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security awareness differs from security training in that awareness:',
                'options' => [
                    'Is more technical and detailed',
                    'Focuses on general security concepts for all users',
                    'Is required only for IT staff',
                    'Provides hands-on skill development',
                ],
                'correct_options' => ['Focuses on general security concepts for all users'],
                'justifications' => [
                    'Incorrect. Awareness is less technical than training.',
                    'Correct! Awareness provides general security knowledge for all, while training develops specific skills for roles.',
                    'Incorrect. Awareness is for everyone; training may be role-specific.',
                    'Incorrect. Hands-on skills are developed through training, not awareness.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['NIST SP 800-50'],
                    'tags' => ['security-awareness', 'training', 'education'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Compensating Controls - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A legacy system cannot support modern encryption. Management proposes network isolation and monitoring as alternatives. This approach:',
                'options' => [
                    'Violates security requirements and should be rejected',
                    'Represents acceptable compensating controls if risk-assessed',
                    'Requires immediate system replacement',
                    'Demonstrates security through obscurity',
                ],
                'correct_options' => ['Represents acceptable compensating controls if risk-assessed'],
                'justifications' => [
                    'Incorrect. Compensating controls can be acceptable when primary controls aren\'t feasible.',
                    'Correct! Compensating controls provide alternative protection when primary controls can\'t be implemented, if properly risk-assessed.',
                    'Incorrect. Business constraints may prevent immediate replacement; compensating controls bridge the gap.',
                    'Incorrect. Network isolation and monitoring are legitimate controls, not obscurity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['PCI DSS Compensating Controls'],
                    'tags' => ['compensating-controls', 'risk-management', 'legacy-systems'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Frameworks - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization wants to improve its security posture systematically. Which approach would be **MOST** effective?',
                'options' => [
                    'Implement all available security technologies',
                    'Copy another organization\'s security policies',
                    'Adopt a recognized security framework',
                    'Focus on the latest security threats',
                ],
                'correct_options' => ['Adopt a recognized security framework'],
                'justifications' => [
                    'Incorrect. Technology without strategy and process leads to ineffective security.',
                    'Incorrect. Each organization has unique risks requiring tailored approaches.',
                    'Correct! Frameworks like ISO 27001 or NIST provide structured, comprehensive approaches to security improvement.',
                    'Incorrect. Reactive threat focus neglects foundational security practices.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['ISO 27001', 'NIST Cybersecurity Framework'],
                    'tags' => ['security-frameworks', 'security-management', 'best-practices'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Insider Threat - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Statistics show insider threats cause more damage than external attacks. The **MOST** effective mitigation approach combines:',
                'options' => [
                    'Strong perimeter defenses and encryption',
                    'Background checks and security clearances',
                    'Technical controls and positive security culture',
                    'Monitoring and punitive measures',
                ],
                'correct_options' => ['Technical controls and positive security culture'],
                'justifications' => [
                    'Incorrect. Insiders are already past perimeter defenses and may have encryption keys.',
                    'Incorrect. Pre-employment screening doesn\'t address threats that develop over time.',
                    'Correct! Combining technical controls with positive culture addresses both prevention and detection while maintaining trust.',
                    'Incorrect. Pure monitoring and punishment creates adversarial relationships and may increase insider threats.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['CERT Insider Threat Guide'],
                    'tags' => ['insider-threat', 'security-culture', 'threat-mitigation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Business Alignment - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'The CEO wants to accelerate digital transformation while the CISO warns of increased cyber risks. The board should:',
                'options' => [
                    'Prioritize transformation and accept the risks',
                    'Delay transformation until risks are eliminated',
                    'Balance transformation pace with risk management maturity',
                    'Separate transformation from security concerns',
                ],
                'correct_options' => ['Balance transformation pace with risk management maturity'],
                'justifications' => [
                    'Incorrect. Accepting unmanaged risks threatens business sustainability.',
                    'Incorrect. Eliminating all risks is impossible and would prevent business progress.',
                    'Correct! Successful transformation requires balancing innovation pace with the organization\'s ability to manage associated risks.',
                    'Incorrect. Security must be integrated into transformation, not treated separately.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Digital Transformation Risk Management'],
                    'tags' => ['business-alignment', 'risk-management', 'digital-transformation'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Investment - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'When justifying security investments to executive management, the **MOST** effective approach is:',
                'options' => [
                    'Emphasize technical superiority of solutions',
                    'Present in terms of risk reduction and business value',
                    'Reference recent breaches at competitors',
                    'Mandate compliance requirements',
                ],
                'correct_options' => ['Present in terms of risk reduction and business value'],
                'justifications' => [
                    'Incorrect. Executives care about business impact, not technical details.',
                    'Correct! Executives understand risk and value. Frame security investments in business terms they relate to.',
                    'Incorrect. Fear-based approaches may backfire and seem manipulative.',
                    'Incorrect. Compliance alone rarely justifies investment; show broader business benefits.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Security ROI and Business Value'],
                    'tags' => ['security-investment', 'business-communication', 'risk-management'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Continuous Improvement - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'The Plan-Do-Check-Act (PDCA) cycle in information security represents:',
                'options' => [
                    'Incident response phases',
                    'Continuous improvement process',
                    'Risk assessment methodology',
                    'Security audit procedures',
                ],
                'correct_options' => ['Continuous improvement process'],
                'justifications' => [
                    'Incorrect. Incident response has different phases (preparation, identification, etc.).',
                    'Correct! PDCA is a continuous improvement cycle used in security management systems like ISO 27001.',
                    'Incorrect. Risk assessment has its own methodologies distinct from PDCA.',
                    'Incorrect. Audits are part of "Check" but PDCA encompasses more.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['ISO 27001', 'Deming Cycle'],
                    'tags' => ['pdca', 'continuous-improvement', 'management-systems'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Orchestration - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A SOC receives 10,000 alerts daily with 95% false positives. The **BEST** initial approach is:',
                'options' => [
                    'Hire more analysts to review all alerts',
                    'Ignore low-severity alerts to focus on critical ones',
                    'Implement security orchestration and automated response',
                    'Replace current security tools with newer versions',
                ],
                'correct_options' => ['Implement security orchestration and automated response'],
                'justifications' => [
                    'Incorrect. Human analysis of massive false positives is inefficient and leads to fatigue.',
                    'Incorrect. Attackers often hide in low-severity alerts; ignoring them creates blind spots.',
                    'Correct! Security orchestration automates triage and response to handle volume while focusing human analysis on true threats.',
                    'Incorrect. New tools without process improvement will likely produce similar alert volumes.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['SOAR Platforms', 'SOC Optimization'],
                    'tags' => ['security-operations', 'automation', 'alert-fatigue'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Threat Intelligence - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Threat intelligence is **MOST** valuable when it is:',
                'options' => [
                    'Highly technical and detailed',
                    'Sourced from government agencies',
                    'Actionable and relevant to your environment',
                    'Focused on zero-day vulnerabilities',
                ],
                'correct_options' => ['Actionable and relevant to your environment'],
                'justifications' => [
                    'Incorrect. Technical details without relevance provide no value to your security posture.',
                    'Incorrect. Source matters less than applicability to your specific risks and systems.',
                    'Correct! Intelligence must be actionable and relevant to your environment to improve security decisions.',
                    'Incorrect. Zero-days are important but most attacks use known vulnerabilities.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Threat Intelligence Platforms'],
                    'tags' => ['threat-intelligence', 'security-operations', 'risk-management'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Debt - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Your organization has accumulated significant "security debt" from rapid growth. As new CISO, your **FIRST** priority should be:',
                'options' => [
                    'Implement all missing security controls immediately',
                    'Document and prioritize risks for phased remediation',
                    'Request budget to eliminate all security gaps',
                    'Focus only on new initiatives with proper security',
                ],
                'correct_options' => ['Document and prioritize risks for phased remediation'],
                'justifications' => [
                    'Incorrect. Attempting everything at once will likely fail and disrupt business.',
                    'Correct! First understand and prioritize security debt, then create a realistic remediation roadmap balancing risk and business needs.',
                    'Incorrect. Budget without clear prioritization and planning wastes resources.',
                    'Incorrect. Ignoring existing debt while securing new initiatives leaves critical vulnerabilities.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Security Transformation Planning'],
                    'tags' => ['security-debt', 'risk-prioritization', 'security-strategy'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Vulnerability Management Lifecycle - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The vulnerability management lifecycle includes all of the following EXCEPT:',
                'options' => [
                    'Asset discovery and inventory',
                    'Vulnerability scanning and assessment',
                    'Penetration testing and exploitation',
                    'Remediation and verification',
                ],
                'correct_options' => ['Penetration testing and exploitation'],
                'justifications' => [
                    'Incorrect. Asset discovery is essential to know what needs scanning.',
                    'Incorrect. Scanning and assessment are core vulnerability management activities.',
                    'Correct! Penetration testing is a separate activity that validates controls, not part of routine vulnerability management.',
                    'Incorrect. Remediation and verification complete the vulnerability management cycle.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Vulnerability Management Programs'],
                    'tags' => ['vulnerability-management', 'security-operations', 'lifecycle'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Control Types - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security guard checking badges at the entrance is an example of which type of control?',
                'options' => [
                    'Technical preventive control',
                    'Administrative detective control',
                    'Physical preventive control',
                    'Compensating control',
                ],
                'correct_options' => ['Physical preventive control'],
                'justifications' => [
                    'Incorrect. Security guards are physical controls, not technical.',
                    'Incorrect. While administrative policies govern guards, the guard is a physical control.',
                    'Correct! Security guards are physical controls that prevent unauthorized access.',
                    'Incorrect. This is a primary control, not compensating for another control\'s absence.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Security Control Types'],
                    'tags' => ['control-types', 'physical-security', 'preventive-controls'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Deterrent Controls - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company displays "Security Cameras in Use" signs but has no actual cameras. This represents:',
                'options' => [
                    'Effective cost-saving security measure',
                    'Deterrent control with ethical concerns',
                    'Technical security control',
                    'Acceptable security through obscurity',
                ],
                'correct_options' => ['Deterrent control with ethical concerns'],
                'justifications' => [
                    'Incorrect. False deterrents provide minimal security and raise ethical/legal issues.',
                    'Correct! While signs are deterrent controls, false claims raise ethical issues and provide no actual security.',
                    'Incorrect. Signs without cameras are not technical controls.',
                    'Incorrect. This isn\'t obscurity and false deterrents are generally not acceptable.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Security Control Implementation'],
                    'tags' => ['deterrent-controls', 'ethics', 'security-controls'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Recovery Controls - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Backup systems are primarily classified as which type of security control?',
                'options' => [
                    'Preventive control',
                    'Detective control',
                    'Corrective control',
                    'Recovery control',
                ],
                'correct_options' => ['Recovery control'],
                'justifications' => [
                    'Incorrect. Backups don\'t prevent incidents from occurring.',
                    'Incorrect. Backups don\'t detect security events.',
                    'Incorrect. While related, backups specifically enable recovery rather than correction.',
                    'Correct! Backups are recovery controls that restore operations after an incident.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Business Continuity Planning'],
                    'tags' => ['recovery-controls', 'backup', 'control-types'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Control Effectiveness - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization has detective controls that identify 99% of incidents within 1 minute but corrective actions take 48 hours. This indicates:',
                'options' => [
                    'Excellent security posture due to high detection rate',
                    'Control imbalance requiring improved response capability',
                    'Acceptable performance meeting industry standards',
                    'Need for preventive controls to reduce incidents',
                ],
                'correct_options' => ['Control imbalance requiring improved response capability'],
                'justifications' => [
                    'Incorrect. Fast detection without timely response leaves long exposure windows.',
                    'Correct! The 48-hour response time negates the value of 1-minute detection, showing control imbalance.',
                    'Incorrect. This response time is unacceptable regardless of detection speed.',
                    'Incorrect. While prevention helps, the immediate issue is response capability.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Security Metrics and KPIs'],
                    'tags' => ['control-effectiveness', 'incident-response', 'metrics'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Administrative Controls - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following is an example of an administrative security control?',
                'options' => [
                    'Firewall rules',
                    'Security awareness training',
                    'Biometric scanners',
                    'Encryption algorithms',
                ],
                'correct_options' => ['Security awareness training'],
                'justifications' => [
                    'Incorrect. Firewall rules are technical controls.',
                    'Correct! Training is an administrative control using policies and procedures to improve security.',
                    'Incorrect. Biometric scanners are physical/technical controls.',
                    'Incorrect. Encryption is a technical control.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Security Control Categories'],
                    'tags' => ['administrative-controls', 'security-awareness', 'control-types'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Control Selection - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'When selecting security controls, the **MOST** important factor to consider is:',
                'options' => [
                    'Industry best practices',
                    'Cost of implementation',
                    'Risk reduction effectiveness',
                    'Ease of management',
                ],
                'correct_options' => ['Risk reduction effectiveness'],
                'justifications' => [
                    'Incorrect. Best practices provide guidance but must align with specific risks.',
                    'Incorrect. Cost is important but secondary to effectiveness in risk reduction.',
                    'Correct! Controls must effectively reduce identified risks; all other factors are secondary considerations.',
                    'Incorrect. Manageability matters but ineffective controls provide no value regardless of ease.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Risk-Based Control Selection'],
                    'tags' => ['control-selection', 'risk-management', 'decision-making'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Layered Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'An attacker bypasses the firewall through a VPN vulnerability but is stopped by endpoint detection. This demonstrates the value of:',
                'options' => [
                    'Replacing the vulnerable firewall',
                    'Layered security controls',
                    'Focusing on endpoint security',
                    'Regular vulnerability scanning',
                ],
                'correct_options' => ['Layered security controls'],
                'justifications' => [
                    'Incorrect. One failure doesn\'t mean replacement; layers provided protection.',
                    'Correct! Multiple security layers ensured that when one control failed, another prevented compromise.',
                    'Incorrect. This shows the value of multiple controls, not endpoint focus.',
                    'Incorrect. While important, this scenario specifically demonstrates defense in depth.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Defense in Depth Strategy'],
                    'tags' => ['layered-security', 'defense-in-depth', 'control-effectiveness'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Function vs Assurance - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A security product claims military-grade encryption but lacks independent certification. This highlights the distinction between:',
                'options' => [
                    'Technical and administrative controls',
                    'Security function and security assurance',
                    'Preventive and detective controls',
                    'Policy and implementation',
                ],
                'correct_options' => ['Security function and security assurance'],
                'justifications' => [
                    'Incorrect. This isn\'t about control categories.',
                    'Correct! Security function is what it claims to do; assurance is confidence it does it correctly, provided by certification.',
                    'Incorrect. This doesn\'t relate to control timing or purpose.',
                    'Incorrect. This is about verification of claims, not policy versus practice.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Common Criteria', 'Security Evaluation'],
                    'tags' => ['security-assurance', 'security-function', 'certification'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Due Diligence vs Due Care - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company researches security requirements before acquisition (________) and maintains security after purchase (________).',
                'options' => [
                    'Due care, Due diligence',
                    'Due diligence, Due care',
                    'Risk assessment, Risk management',
                    'Compliance, Governance',
                ],
                'correct_options' => ['Due diligence, Due care'],
                'justifications' => [
                    'Incorrect. The order is reversed; diligence is research, care is ongoing practice.',
                    'Correct! Due diligence is the research/investigation phase; due care is ongoing responsible management.',
                    'Incorrect. While related concepts, the question specifically asks about diligence and care.',
                    'Incorrect. These are different concepts from due diligence and due care.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Legal and Regulatory Compliance'],
                    'tags' => ['due-diligence', 'due-care', 'legal-concepts'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Posture - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization\'s security posture is **BEST** defined as:',
                'options' => [
                    'The number of security controls implemented',
                    'Overall cybersecurity strength and risk exposure',
                    'Compliance with security regulations',
                    'Investment in security technologies',
                ],
                'correct_options' => ['Overall cybersecurity strength and risk exposure'],
                'justifications' => [
                    'Incorrect. Quantity of controls doesn\'t equal effectiveness or appropriate coverage.',
                    'Correct! Security posture encompasses overall security strength, vulnerabilities, and risk exposure levels.',
                    'Incorrect. Compliance is one aspect but doesn\'t represent overall security posture.',
                    'Incorrect. Investment doesn\'t guarantee effective security posture.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Security Posture Assessment'],
                    'tags' => ['security-posture', 'risk-management', 'security-assessment'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Return on Security Investment - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Calculating Return on Security Investment (ROSI) is challenging because:',
                'options' => [
                    'Security tools are expensive',
                    'Benefits include prevented losses that are hard to quantify',
                    'Technical metrics are difficult to measure',
                    'Security doesn\'t generate revenue',
                ],
                'correct_options' => ['Benefits include prevented losses that are hard to quantify'],
                'justifications' => [
                    'Incorrect. Cost is known; the challenge is quantifying benefits.',
                    'Correct! ROSI is difficult because security prevents losses, and you can\'t easily measure what didn\'t happen.',
                    'Incorrect. Technical metrics can be measured; the challenge is financial impact.',
                    'Incorrect. While true, this explains why ROSI matters, not why it\'s hard to calculate.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Security Economics', 'ROSI Calculations'],
                    'tags' => ['rosi', 'security-metrics', 'business-value'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Incident vs Event - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The key difference between a security event and a security incident is:',
                'options' => [
                    'Events are logged, incidents are not',
                    'Incidents violate security policy, events may not',
                    'Events are external, incidents are internal',
                    'Incidents are technical, events are administrative',
                ],
                'correct_options' => ['Incidents violate security policy, events may not'],
                'justifications' => [
                    'Incorrect. Both events and incidents should be logged.',
                    'Correct! Events are any observable occurrence; incidents are events that violate policy or indicate compromise.',
                    'Incorrect. Both can originate internally or externally.',
                    'Incorrect. Both can be technical or administrative in nature.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['NIST Incident Response Guide'],
                    'tags' => ['incident', 'event', 'terminology', 'incident-response'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Assets vs Threats vs Vulnerabilities Relationship - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'In risk assessment, assets have ________, threats exploit ________, resulting in ________.',
                'options' => [
                    'Value, vulnerabilities, risk',
                    'Vulnerabilities, assets, threats',
                    'Threats, value, vulnerabilities',
                    'Risk, threats, value',
                ],
                'correct_options' => ['Value, vulnerabilities, risk'],
                'justifications' => [
                    'Correct! Assets have value, threats exploit vulnerabilities in those assets, resulting in risk.',
                    'Incorrect. This reverses the relationships between concepts.',
                    'Incorrect. Threats don\'t exploit value; they exploit vulnerabilities.',
                    'Incorrect. Risk is the result, not a property of assets.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Risk Assessment Fundamentals'],
                    'tags' => ['risk-assessment', 'assets', 'threats', 'vulnerabilities'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Security Program Maturity - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization has documented procedures but follows them inconsistently. Using a capability maturity model, this represents:',
                'options' => [
                    'Initial/ad hoc maturity',
                    'Repeatable/developing maturity',
                    'Defined/established maturity',
                    'Managed/predictable maturity',
                ],
                'correct_options' => ['Repeatable/developing maturity'],
                'justifications' => [
                    'Incorrect. Initial level has no documented procedures.',
                    'Correct! Repeatable level has documented procedures but inconsistent implementation and adherence.',
                    'Incorrect. Defined level shows consistent implementation of documented procedures.',
                    'Incorrect. Managed level includes metrics and continuous improvement.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Capability Maturity Models', 'CMMI'],
                    'tags' => ['maturity-model', 'security-program', 'assessment'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Ethics in Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'During authorized penetration testing, you discover evidence of illegal activity unrelated to the test scope. You should:',
                'options' => [
                    'Ignore it as outside the engagement scope',
                    'Report it to appropriate authorities immediately',
                    'Consult with legal counsel and client per agreement',
                    'Document it in the final penetration test report',
                ],
                'correct_options' => ['Consult with legal counsel and client per agreement'],
                'justifications' => [
                    'Incorrect. Security professionals have ethical obligations beyond contract scope.',
                    'Incorrect. Immediate reporting without consultation may violate agreements and attorney-client privilege.',
                    'Correct! Follow the agreement\'s terms for handling such discoveries, typically involving legal counsel and client notification.',
                    'Incorrect. This requires special handling beyond normal reporting procedures.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Professional Ethics', 'Penetration Testing Standards'],
                    'tags' => ['ethics', 'penetration-testing', 'legal-issues'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cognitive Bias in Security - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'After investing heavily in an ineffective security tool, management insists on continuing its use. As security architect, how do you address this sunk cost fallacy?',
                'options' => [
                    'Present data showing the tool\'s ineffectiveness',
                    'Propose gradual transition to avoid admitting failure',
                    'Frame replacement as evolution building on lessons learned',
                    'Implement compensating controls while keeping the tool',
                ],
                'correct_options' => ['Frame replacement as evolution building on lessons learned'],
                'justifications' => [
                    'Incorrect. Data alone rarely overcomes emotional investment in decisions.',
                    'Incorrect. This perpetuates the problem and wastes more resources.',
                    'Correct! Framing change as evolution rather than failure helps management save face while making necessary improvements.',
                    'Incorrect. This increases complexity and cost without addressing the root issue.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Cognitive Bias in Security', 'Change Management'],
                    'tags' => ['cognitive-bias', 'change-management', 'leadership'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // CIA Triad - Confidentiality Violation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following scenarios represents a violation of confidentiality?',
                'options' => [
                    'A hacker deletes important files from an organization\'s server.',
                    'An employee accidentally emails sensitive customer information to the wrong recipient.',
                    'A natural disaster destroys an organization\'s data center and backup systems.',
                    'A disgruntled employee modifies financial data to commit fraud.',
                ],
                'correct_options' => ['An employee accidentally emails sensitive customer information to the wrong recipient.'],
                'justifications' => [
                    'This scenario represents a violation of integrity and availability, but not confidentiality, as it involves unauthorized deletion of data.',
                    'Correct! This scenario represents a violation of confidentiality, as sensitive customer information is disclosed to an unauthorized party.',
                    'This scenario represents a violation of availability, as data is lost due to the disaster, but it does not involve unauthorized disclosure of information.',
                    'This scenario represents a violation of integrity, as data is intentionally altered, but it does not involve unauthorized disclosure of information.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['CIA Triad', 'Information Security Principles'],
                    'tags' => ['cia-triad', 'confidentiality', 'security-violations'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // DAD Triad - Opposite of CIA - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In information security, which concept is considered the opposite of CIA (Confidentiality, Integrity, Availability)?',
                'options' => [
                    'DAD (Disclosure, Alteration, Destruction)',
                    'MAD (Manipulation, Access, Disclosure)',
                    'AIC (Alteration, Intrusion, Corruption)',
                    'SAC (Sensitivity, Authenticity, Criticality)',
                ],
                'correct_options' => ['DAD (Disclosure, Alteration, Destruction)'],
                'justifications' => [
                    'Correct! This option correctly identifies the opposite concepts of CIA. Disclosure is the opposite of confidentiality, alteration is the opposite of integrity, and destruction is the opposite of availability.',
                    'This option does not accurately capture the opposites of CIA. While manipulation may relate to integrity, access and disclosure do not align well with the opposites of confidentiality, integrity, and availability.',
                    'This option uses terms that relate to security breaches but does not clearly represent the opposite concepts of CIA. Intrusion and corruption are not directly opposite to confidentiality, integrity, and availability.',
                    'This option uses terms related to information security but does not represent the opposites of CIA. Sensitivity, authenticity, and criticality are not opposite to confidentiality, integrity, and availability.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['CIA Triad', 'DAD Triad', 'Security Concepts'],
                    'tags' => ['cia-triad', 'dad-triad', 'security-opposites'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Public Health System Priority - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'An information system that processes real-time public health data and vaccination schedules for public consumption is MOST likely to place its highest priority on:',
                'options' => [
                    'Nonrepudiation',
                    'Confidentiality',
                    'Integrity',
                    'Availability',
                ],
                'correct_options' => ['Integrity'],
                'justifications' => [
                    'Nonrepudiation ensures that actions or transactions cannot be denied after they have occurred. While important, it is not the primary concern for a public health information system focused on disseminating real-time data.',
                    'Confidentiality ensures that information is accessible only to those authorized to have access. In the context of public health data meant for public consumption, confidentiality is less critical compared to integrity and availability.',
                    'Correct! Integrity ensures that information is accurate and trustworthy. For public health data and vaccination schedules, maintaining accurate and unaltered information is crucial to ensure the public receives reliable information. Any inaccuracies or tampering with the data could lead to misinformation and have severe public health consequences.',
                    'Availability ensures that information and resources are accessible when needed. While availability is crucial, the highest priority in this context would be ensuring the accuracy and reliability of the data being provided to the public.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['CIA Triad', 'Public Sector Security', 'Healthcare IT'],
                    'tags' => ['cia-triad', 'integrity', 'public-health', 'priority-analysis'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Confidentiality Threats - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following scenarios is LEAST likely to result in a violation of confidentiality?',
                'options' => [
                    'Human error',
                    'Lack of security audit',
                    'Oversight in security policy',
                    'Misconfigured firewall',
                ],
                'correct_options' => ['Lack of security audit'],
                'justifications' => [
                    'Human error is a common cause of confidentiality breaches. Examples include accidentally sharing sensitive information or falling for phishing attacks.',
                    'Correct! While a lack of security audits can lead to undetected vulnerabilities, it is not a direct action that breaches confidentiality. It creates an environment where breaches are more likely but does not directly cause them.',
                    'Oversights in security policy can lead to inadequate protection measures, potentially resulting in confidentiality breaches. This includes weak password policies or insufficient data access controls.',
                    'A misconfigured firewall can expose sensitive information to unauthorized access, leading to confidentiality breaches. It is a direct technical issue that can compromise data security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Confidentiality Threats', 'Security Controls'],
                    'tags' => ['confidentiality', 'threat-analysis', 'security-audit'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Integrity Protection - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following scenarios is LEAST likely to result in a violation of integrity?',
                'options' => [
                    'Human error',
                    'Malware',
                    'Encryption',
                    'Misconfiguration',
                ],
                'correct_options' => ['Encryption'],
                'justifications' => [
                    'Human error can result in accidental changes or deletions of data, directly affecting its integrity.',
                    'Malware can corrupt, alter, or delete data, leading to a violation of integrity.',
                    'Correct! Encryption is a security measure designed to protect data, ensuring its confidentiality and integrity. While encryption primarily focuses on confidentiality, it also plays a role in maintaining integrity by preventing unauthorized modifications.',
                    'Misconfiguration of systems or security settings can expose data to unauthorized access or changes, which can compromise data integrity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Data Integrity', 'Cryptography', 'Security Controls'],
                    'tags' => ['integrity', 'encryption', 'security-measures'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Availability Support - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following is LEAST likely to support system availability?',
                'options' => [
                    'Encryption',
                    'Web Application Firewall (WAF)',
                    'Uninterruptible Power Supply (UPS)',
                    'Reciprocal agreement',
                ],
                'correct_options' => ['Encryption'],
                'justifications' => [
                    'Correct! Encryption primarily focuses on ensuring data confidentiality and integrity. While it protects data from unauthorized access and tampering, it does not directly contribute to system availability.',
                    'A WAF helps protect web applications by filtering and monitoring HTTP traffic between a web application and the Internet, thus supporting availability by preventing attacks such as DDoS that could disrupt access to the system.',
                    'A UPS provides backup power to maintain system operations during power outages, directly supporting system availability.',
                    'A reciprocal agreement is a mutual arrangement between organizations to provide backup facilities or support in case of a disaster, ensuring business continuity and system availability.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Availability Controls', 'Business Continuity'],
                    'tags' => ['availability', 'encryption', 'business-continuity'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // CIA Priority Decision-Making - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When determining the priority for addressing confidentiality, integrity, and availability (CIA) issues, what should be the PRIMARY basis for decision-making?',
                'options' => [
                    'Results of a risk assessment',
                    'Available budget',
                    'Existing security controls',
                    'Preferences of the security manager',
                ],
                'correct_options' => ['Results of a risk assessment'],
                'justifications' => [
                    'Correct! The results of a risk assessment provide a thorough analysis of the potential threats, vulnerabilities, and impacts on the organization. This allows for an informed decision on which CIA issues to prioritize based on the severity and likelihood of risks.',
                    'While the budget is an important consideration, it should not be the primary basis for decision-making. Prioritizing based on budget alone can lead to inadequate security measures and increased risk exposure.',
                    'Existing security controls should be evaluated, but they are part of the risk assessment process. The primary basis should still be the risk assessment results, which will identify gaps in existing controls and areas needing improvement.',
                    'Decisions based on the preferences of the security manager are subjective and may not align with the actual risk profile and needs of the organization. Objective risk assessment results should guide decision-making.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Risk Assessment', 'CIA Prioritization', 'Decision Making'],
                    'tags' => ['cia-triad', 'risk-assessment', 'prioritization'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Types of Integrity - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following best describes the different types of integrity in information security?',
                'options' => [
                    'Data integrity, System integrity, Processing integrity',
                    'Data integrity, User integrity, Network integrity',
                    'System integrity, User integrity, Application integrity',
                    'Processing integrity, Network integrity, User integrity',
                ],
                'correct_options' => ['Data integrity, System integrity, Processing integrity'],
                'justifications' => [
                    'Correct! This option accurately describes the different types of integrity in information security. Data integrity ensures the accuracy and consistency of data. System integrity ensures the correct and reliable operation of a system. Processing integrity ensures that operations within a system are accurate, complete, and reliable.',
                    'While data integrity is a valid type, user integrity and network integrity are not commonly recognized categories of integrity in information security.',
                    'System integrity and application integrity are valid, but user integrity is not a commonly recognized category in the context of information security.',
                    'Processing integrity is valid, but network integrity and user integrity are not commonly recognized categories of integrity in information security.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Types of Integrity', 'Information Security Concepts'],
                    'tags' => ['integrity', 'data-integrity', 'system-integrity', 'processing-integrity'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Processing Integrity - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following types of integrity focuses on ensuring the correctness and reliability of operations within a system?',
                'options' => [
                    'Data Integrity',
                    'System Integrity',
                    'Processing Integrity',
                    'Information Integrity',
                ],
                'correct_options' => ['Processing Integrity'],
                'justifications' => [
                    'Data integrity ensures the accuracy and consistency of data over its lifecycle. It focuses on data being correct and unchanged during storage, processing, and retrieval but does not specifically address the operations within a system.',
                    'System integrity ensures that a system operates correctly and reliably, free from unauthorized manipulation or errors. It focuses on the overall functioning and stability of the system.',
                    'Correct! Processing integrity focuses on ensuring that system operations are accurate, complete, and performed in a timely manner. It addresses the correctness and reliability of operations within a system.',
                    'Information integrity encompasses data integrity but can also refer more broadly to the accuracy and consistency of information as it is processed and used. However, it does not specifically address the operations within a system.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Processing Integrity', 'System Operations'],
                    'tags' => ['processing-integrity', 'system-operations', 'reliability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Integrity Focus - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following types of integrity ensures that information is accurate and unaltered during storage, transmission, and processing?',
                'options' => [
                    'Data Integrity',
                    'System Integrity',
                    'Processing Integrity',
                    'Network Integrity',
                ],
                'correct_options' => ['Data Integrity'],
                'justifications' => [
                    'Correct! Data integrity focuses on ensuring that information remains accurate, consistent, and unaltered during storage, transmission, and processing. It is concerned with protecting data from unauthorized modifications and ensuring its reliability.',
                    'System integrity ensures that a system operates correctly and reliably, free from unauthorized manipulation or errors. It focuses on the overall functioning and stability of the system, rather than the accuracy of the data.',
                    'Processing integrity ensures that system operations are accurate, complete, and performed in a timely manner. It is more focused on the correctness and reliability of the operations within a system.',
                    'Network integrity ensures that the network operates correctly and data is transmitted without corruption. However, it does not encompass all aspects of ensuring information accuracy and unaltered status during storage and processing.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Data Integrity', 'Information Accuracy'],
                    'tags' => ['data-integrity', 'accuracy', 'consistency'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Data Authenticity - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Data authenticity addresses which of the following important aspects of security?',
                'options' => [
                    'Confidentiality',
                    'Trustworthiness',
                    'Resiliency',
                    'Non-repudiation',
                ],
                'correct_options' => ['Trustworthiness'],
                'justifications' => [
                    'Confidentiality ensures that data is accessible only to those authorized to access it. While important, it does not directly relate to the authenticity of data.',
                    'Correct! Data authenticity directly relates to the trustworthiness of data. It ensures that the data is genuine and has not been altered, providing assurance that the data is accurate and reliable.',
                    'Resiliency refers to the ability of a system to recover from failures or disruptions. While important, it is not directly related to the authenticity of data.',
                    'Non-repudiation ensures that an individual cannot deny the authenticity of their signature on a document or a sent message. While related, non-repudiation is more about accountability than ensuring the data is authentic.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Data Authenticity', 'Trustworthiness', 'Security Pillars'],
                    'tags' => ['authenticity', 'trustworthiness', 'data-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Non-repudiation Enforcement - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which of the following are part of the enforcement of non-repudiation?',
                'options' => [
                    'Monitoring and reporting',
                    'Hashing and encryption',
                    'Authentication and authorization',
                    'Logging and auditing',
                ],
                'correct_options' => ['Logging and auditing'],
                'justifications' => [
                    'Monitoring and reporting are important for security oversight and incident response but are not directly involved in enforcing non-repudiation.',
                    'While hashing and encryption are critical for ensuring data integrity and confidentiality, they do not alone provide the necessary mechanisms for non-repudiation.',
                    'Authentication ensures that the user is who they claim to be, and authorization determines what the user is allowed to do. However, while these are important for access control, they do not directly enforce non-repudiation.',
                    'Correct! Logging and auditing are essential for non-repudiation. They provide a record of actions and changes made, which can be used to verify that a specific individual performed a specific action, preventing denial of those actions.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Non-repudiation', 'Logging', 'Auditing'],
                    'tags' => ['non-repudiation', 'logging', 'auditing', 'accountability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // PUF Attributes - Hard (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'TechSecure Inc. is incorporating Physically Unclonable Functions (PUFs) into its new line of IoT devices to enhance security. The company needs to ensure that these PUFs create a unique identifier that cannot be replicated or cloned. Understanding the attributes of PUFs is crucial for their successful implementation. Which of the following is NOT an attribute of a Physically Unclonable Function (PUF)?',
                'options' => [
                    'Uniqueness',
                    'Tamper resistance',
                    'Deterministic response',
                    'No physical key storage',
                ],
                'correct_options' => ['Deterministic response'],
                'justifications' => [
                    'Incorrect. Uniqueness is a fundamental attribute of PUFs. Each PUF generates a unique identifier based on the physical properties of the device.',
                    'Incorrect. Tamper resistance is an important attribute of PUFs. The physical structure is difficult to duplicate or alter without detection.',
                    'Correct! PUFs are designed to produce responses based on unique physical characteristics, which can be influenced by environmental conditions. While generally reliable, their responses can vary slightly and are not always deterministic.',
                    'Incorrect. PUFs do not rely on storing a physical key. Instead, they generate a unique response based on their physical properties each time challenged.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Hardware Security', 'PUF Technology'],
                    'tags' => ['puf', 'physically-unclonable-function', 'hardware-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Silicon Root of Trust - Hard (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Your organization, TechSecure Inc., manufactures IoT devices and relies on many supply chain vendors for several components. You are concerned about potential supply chain risks, including counterfeit components and malicious firmware. Which of the following is the MOST proactive method to effectively mitigate these risks?',
                'options' => [
                    'Implement a Silicon Root of Trust',
                    'Increase the penalty for identified counterfeit components',
                    'Insist vendors use only trusted open-source code',
                    'Perform reverse engineering to identify counterfeit and malicious components',
                ],
                'correct_options' => ['Implement a Silicon Root of Trust'],
                'justifications' => [
                    'Correct! A Silicon Root of Trust is a hardware-based security measure that ensures the integrity and authenticity of the device from the hardware level. It can prevent counterfeit and malicious components from functioning properly, making it a proactive and effective method.',
                    'Incorrect. While penalties can act as a deterrent, this is a reactive measure rather than a proactive one. It addresses the issue after the fact.',
                    'Incorrect. Using trusted open-source code can reduce firmware risks but doesn\'t address counterfeit hardware components. Not all risks can be mitigated by open-source code alone.',
                    'Incorrect. Reverse engineering can help identify counterfeit components, but it is labor-intensive, time-consuming, and reactive rather than proactive.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Supply Chain Security', 'Hardware Root of Trust'],
                    'tags' => ['silicon-root-of-trust', 'supply-chain-security', 'iot-security'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Control Combinations - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Directive controls are MOST effective when combined with:',
                'options' => [
                    'Deterrent control',
                    'Compensating control',
                    'Detective control',
                    'Corrective control',
                ],
                'correct_options' => ['Deterrent control'],
                'justifications' => [
                    'Correct! Directive controls (policies, procedures, training) guide behavior by setting expectations. When paired with deterrent controls (disciplinary policies, warnings, surveillance notices), they create a powerful combination - the directive tells people what to do, while the deterrent provides consequences for non-compliance, strengthening adherence.',
                    'Incorrect. Compensating controls are alternatives used when primary controls aren\'t feasible. They don\'t specifically reinforce directive controls\' behavioral guidance.',
                    'Incorrect. Detective controls identify violations after they occur. While useful for monitoring compliance, they don\'t proactively strengthen the preventive nature of directive controls.',
                    'Incorrect. Corrective controls fix issues after incidents. They don\'t reinforce policy adherence before violations occur, making them less effective partners for directive controls.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Control Types', 'Defense in Depth', 'Security Architecture'],
                    'tags' => ['directive-controls', 'deterrent-controls', 'control-combinations', 'defense-in-depth'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                    'example_scenario' => 'Directive: "Do not plug in unauthorized USB devices" (policy) + Deterrent: "Violations may result in disciplinary action" (warning)',
                    'key_concept' => 'Directive controls set expectations while deterrent controls provide consequences, creating behavioral reinforcement',
                ]),
                'status' => 'draft',
            ],

            // Deterrent Controls Effectiveness - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'The likelihood of an attack being initiated against an enterprise is **BEST** reduced by which of the following control types?',
                'options' => [
                    'Preventive controls',
                    'Detective controls',
                    'Deterrent controls',
                    'Corrective controls',
                ],
                'correct_options' => ['Deterrent controls'],
                'justifications' => [
                    'Incorrect. Preventive controls stop attacks that are attempted but do not reduce the likelihood of attempts.',
                    'Incorrect. Detective controls identify attacks after they occur but do not discourage attackers from trying.',
                    'Correct! Deterrent controls specifically aim to discourage potential attackers from initiating attacks by making the target less appealing or increasing perceived consequences.',
                    'Incorrect. Corrective controls fix damage after an attack but do not influence attacker behavior beforehand.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'security-foundations',
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Security Foundations',
                    'references' => ['Security Control Types', 'Risk Management'],
                    'tags' => ['deterrent-controls', 'attack-prevention', 'control-effectiveness'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                    'example_scenario' => 'Warning banners, security awareness of consequences, visible security measures all deter attacks',
                    'key_concept' => 'Deterrent controls reduce attack likelihood by influencing attacker decision-making before attempts',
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
                $topicCode = $questionData['topic_code'] ?? 'security-foundations';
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

        $this->command->info("✅ Successfully seeded {$createdCount} of {$totalQuestions} Security Foundations questions");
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
