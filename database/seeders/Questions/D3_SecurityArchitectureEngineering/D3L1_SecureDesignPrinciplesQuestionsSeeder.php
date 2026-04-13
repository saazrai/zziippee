<?php

namespace Database\Seeders\Questions\D3_SecurityArchitectureEngineering;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D3L1_SecureDesignPrinciplesQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D3L1 Secure Design Principles Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Least Privilege - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'The principle of least privilege states that users should have:',
                'options' => [
                    'Maximum permissions for flexibility',
                    'Only the minimum permissions necessary',
                    'No permissions by default',
                    'Administrative rights for efficiency',
                ],
                'correct_options' => ['Only the minimum permissions necessary'],
                'justifications' => [
                    'Incorrect. Maximum permissions violate the principle.',
                    'Correct! Least privilege means granting only the minimum access required to perform authorized tasks.',
                    'Incorrect. Users need some permissions to function.',
                    'Incorrect. Administrative rights should be limited to administrators.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Least Privilege',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Least Privilege', 'Access Control'],
                    'tags' => ['least-privilege', 'principles'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Secure Defaults - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which practice **BEST** implements secure defaults?',
                'options' => [
                    'Shipping systems with all features enabled',
                    'Disabling unnecessary services during installation',
                    'Allowing users to configure security later',
                    'Using default passwords for convenience',
                ],
                'correct_options' => ['Disabling unnecessary services during installation'],
                'justifications' => [
                    'Incorrect. Enabling all features increases attack surface.',
                    'Correct! Secure defaults mean systems start in the most secure state, with unnecessary services disabled.',
                    'Incorrect. Security should be enabled by default, not optional.',
                    'Incorrect. Default passwords are a major security vulnerability.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Secure Defaults',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Secure Defaults', 'Hardening'],
                    'tags' => ['secure-defaults', 'configuration'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Fail Securely - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'When a security system fails, it should:',
                'options' => [
                    'Allow all access to maintain availability',
                    'Default to denying access',
                    'Prompt users for credentials again',
                    'Switch to backup authentication',
                ],
                'correct_options' => ['Default to denying access'],
                'justifications' => [
                    'Incorrect. This creates a security vulnerability.',
                    'Correct! Failing securely means defaulting to a secure state (deny access) when errors occur.',
                    'Incorrect. The system has failed and cannot authenticate.',
                    'Incorrect. This assumes backup systems are available.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Fail Securely',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Fail-Safe', 'Error Handling'],
                    'tags' => ['fail-secure', 'error-handling'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Keep it Simple - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The "Keep it simple and small" principle helps security by:',
                'options' => [
                    'Making systems cheaper to build',
                    'Reducing potential vulnerabilities',
                    'Speeding up development time',
                    'Improving user satisfaction',
                ],
                'correct_options' => ['Reducing potential vulnerabilities'],
                'justifications' => [
                    'Incorrect. Cost reduction is a benefit but not the security purpose.',
                    'Correct! Simpler systems have fewer components that can fail or be exploited, reducing attack surface.',
                    'Incorrect. Development speed is not the security benefit.',
                    'Incorrect. User satisfaction is not the primary security concern.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Keep it Simple',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Simplicity', 'Attack Surface'],
                    'tags' => ['simplicity', 'design'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Threat Modeling - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'STRIDE threat modeling focuses on identifying threats related to:',
                'options' => [
                    'Network, Application, Data, Users, Processes, Hardware',
                    'Spoofing, Tampering, Repudiation, Information disclosure, DoS, Elevation',
                    'Strategic, Tactical, Risk, Infrastructure, Defense, Education',
                    'Systems, Technology, Resources, Implementation, Design, Engineering',
                ],
                'correct_options' => ['Spoofing, Tampering, Repudiation, Information disclosure, DoS, Elevation'],
                'justifications' => [
                    'Incorrect. These are system components, not STRIDE categories.',
                    'Correct! STRIDE stands for these six threat categories used in systematic threat modeling.',
                    'Incorrect. These are not STRIDE components.',
                    'Incorrect. These are general terms, not STRIDE categories.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['STRIDE', 'Threat Modeling'],
                    'tags' => ['stride', 'threat-modeling'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Defense in Depth - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Defense in depth is **BEST** described as:',
                'options' => [
                    'Using the strongest security control available',
                    'Implementing multiple layers of security controls',
                    'Focusing security on the network perimeter',
                    'Encrypting all data at rest',
                ],
                'correct_options' => ['Implementing multiple layers of security controls'],
                'justifications' => [
                    'Incorrect. Single controls can fail; layering is key.',
                    'Correct! Defense in depth uses multiple overlapping security controls so if one fails, others provide protection.',
                    'Incorrect. This is perimeter security, not defense in depth.',
                    'Incorrect. Encryption is one control, not a layered approach.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Defense in Depth',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Defense in Depth', 'Layered Security'],
                    'tags' => ['defense-in-depth', 'layering'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Segregation of Duties - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A bank requires two employees to open the vault. This is an example of:',
                'options' => [
                    'Least privilege',
                    'Defense in depth',
                    'Segregation of duties',
                    'Need to know',
                ],
                'correct_options' => ['Segregation of duties'],
                'justifications' => [
                    'Incorrect. This is about separating critical functions, not minimal access.',
                    'Incorrect. This is procedural separation, not layered controls.',
                    'Correct! Segregation of duties prevents single individuals from controlling critical processes alone.',
                    'Incorrect. Need to know relates to information access, not process control.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Segregation of Duties SoD',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Segregation of Duties', 'Dual Control'],
                    'tags' => ['sod', 'separation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zero Trust - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The core principle of Zero Trust architecture is:',
                'options' => [
                    'Trust internal networks completely',
                    'Never trust, always verify',
                    'Trust but audit later',
                    'Trust verified users indefinitely',
                ],
                'correct_options' => ['Never trust, always verify'],
                'justifications' => [
                    'Incorrect. Zero Trust assumes no network is trustworthy.',
                    'Correct! Zero Trust requires continuous verification regardless of location or previous authentication.',
                    'Incorrect. Verification must occur before access, not after.',
                    'Incorrect. Zero Trust requires ongoing verification.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Zero Trust',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Zero Trust', 'Modern Security'],
                    'tags' => ['zero-trust', 'architecture'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Trust but Verify - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => '"Trust but verify" differs from Zero Trust by:',
                'options' => [
                    'Not requiring any verification',
                    'Allowing initial trust with subsequent verification',
                    'Trusting all internal users',
                    'Verifying only external access',
                ],
                'correct_options' => ['Allowing initial trust with subsequent verification'],
                'justifications' => [
                    'Incorrect. Verification is still required.',
                    'Correct! Trust but verify grants initial access based on credentials, then monitors and verifies behavior.',
                    'Incorrect. All users require some level of verification.',
                    'Incorrect. Both internal and external access need verification.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Trust but Verify',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Trust Models', 'Verification'],
                    'tags' => ['trust-verify', 'models'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Privacy by Design - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy by Design requires privacy considerations to be:',
                'options' => [
                    'Added after system deployment',
                    'Embedded from the beginning',
                    'Optional based on regulations',
                    'Handled by legal teams only',
                ],
                'correct_options' => ['Embedded from the beginning'],
                'justifications' => [
                    'Incorrect. Privacy must be built-in, not bolted-on.',
                    'Correct! Privacy by Design embeds privacy protection throughout the entire system lifecycle from inception.',
                    'Incorrect. Privacy by Design is proactive, not reactive to regulations.',
                    'Incorrect. Privacy requires technical implementation, not just legal review.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Privacy by Design',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Privacy by Design', 'Data Protection'],
                    'tags' => ['privacy', 'design'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Least Privilege Implementation - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization discovers that developers have production database access "just in case." The **BEST** least privilege solution is:',
                'options' => [
                    'Remove all developer access immediately',
                    'Implement just-in-time privileged access',
                    'Create read-only accounts for developers',
                    'Maintain current access with logging',
                ],
                'correct_options' => ['Implement just-in-time privileged access'],
                'justifications' => [
                    'Incorrect. This may impact legitimate emergency needs.',
                    'Correct! JIT access grants temporary elevated privileges only when needed, with approval and time limits.',
                    'Incorrect. This doesn\'t address the "just in case" elevated access need.',
                    'Incorrect. Logging doesn\'t reduce excessive privileges.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Least Privilege',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['JIT Access', 'Privileged Access Management'],
                    'tags' => ['least-privilege', 'pam'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Threat Modeling Application - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When evaluating threat modeling approaches for a new fintech application, which method would be **MOST** appropriate?',
                'options' => [
                    'STRIDE for comprehensive threat categorization',
                    'PASTA for risk-centric business alignment',
                    'Attack trees for specific vulnerability paths',
                    'OCTAVE for organizational risk',
                ],
                'correct_options' => ['PASTA for risk-centric business alignment'],
                'justifications' => [
                    'Incorrect. STRIDE is good but less business-focused than needed for fintech.',
                    'Correct! PASTA (Process for Attack Simulation and Threat Analysis) aligns technical threats with business objectives, ideal for fintech.',
                    'Incorrect. Attack trees are too narrow for initial threat modeling.',
                    'Incorrect. OCTAVE focuses on organizational risk, not application-specific threats.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['PASTA', 'Threat Modeling Methods'],
                    'tags' => ['threat-modeling', 'methodology'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Defense in Depth Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a defense-in-depth strategy for protecting credit card data. The **MOST** comprehensive approach would include:',
                'options' => [
                    'Network segmentation, encryption, and monitoring',
                    'Encryption at rest and in transit only',
                    'Perimeter firewalls and intrusion detection',
                    'Physical, network, application, data, and administrative controls',
                ],
                'correct_options' => ['Physical, network, application, data, and administrative controls'],
                'justifications' => [
                    'Incorrect. This misses physical and administrative layers.',
                    'Incorrect. Encryption alone is insufficient defense in depth.',
                    'Incorrect. This only addresses network layer.',
                    'Correct! Comprehensive defense in depth requires controls at all layers: physical security, network segmentation, application security, data encryption, and administrative procedures.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Defense in Depth',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Layered Security', 'PCI DSS'],
                    'tags' => ['defense-in-depth', 'design'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zero Trust Implementation - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'A company transitioning to Zero Trust finds that legacy applications cannot support modern authentication. They should:',
                'options' => [
                    'Delay Zero Trust implementation',
                    'Replace all legacy applications immediately',
                    'Implement compensating controls and microsegmentation',
                    'Exempt legacy systems from Zero Trust',
                ],
                'correct_options' => ['Implement compensating controls and microsegmentation'],
                'justifications' => [
                    'Incorrect. This leaves the organization vulnerable.',
                    'Incorrect. Immediate replacement may be impractical and costly.',
                    'Correct! Microsegmentation and monitoring can isolate legacy systems while maintaining Zero Trust principles.',
                    'Incorrect. No system should be exempt from security architecture.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Zero Trust',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Zero Trust Migration', 'Legacy Systems'],
                    'tags' => ['zero-trust', 'implementation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Privacy by Design Implementation - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a privacy-preserving analytics system. Which combination **BEST** implements Privacy by Design?',
                'options' => [
                    'Anonymization and access logging',
                    'Differential privacy, data minimization, and purpose limitation',
                    'Encryption and user consent',
                    'Data masking and retention policies',
                ],
                'correct_options' => ['Differential privacy, data minimization, and purpose limitation'],
                'justifications' => [
                    'Incorrect. Anonymization can be reversed; logging isn\'t privacy-enhancing.',
                    'Correct! This combines mathematical privacy guarantees (differential privacy), minimal data collection, and strict usage controls - core Privacy by Design principles.',
                    'Incorrect. This addresses security and consent but not privacy by design principles.',
                    'Incorrect. This is partial but lacks comprehensive privacy protection.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Privacy by Design',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Differential Privacy', 'Privacy Engineering'],
                    'tags' => ['privacy', 'analytics'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100...
            // Secure Defaults Configuration - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A new web application should ship with which secure default configuration?',
                'options' => [
                    'All debugging features enabled for troubleshooting',
                    'HTTPS enforced and security headers configured',
                    'Open CORS policy for compatibility',
                    'Session timeout disabled for user convenience',
                ],
                'correct_options' => ['HTTPS enforced and security headers configured'],
                'justifications' => [
                    'Incorrect. Debug features should be disabled in production.',
                    'Correct! Secure defaults include enforced encryption and security headers like CSP, X-Frame-Options, etc.',
                    'Incorrect. Open CORS is a security vulnerability.',
                    'Incorrect. Sessions should timeout for security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Secure Defaults',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Web Security', 'Secure Configuration'],
                    'tags' => ['secure-defaults', 'web-security'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Fail Secure Examples - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A firewall experiencing a hardware failure should:',
                'options' => [
                    'Allow all traffic to maintain connectivity',
                    'Block all traffic until repaired',
                    'Switch to monitoring mode only',
                    'Randomly allow half the connections',
                ],
                'correct_options' => ['Block all traffic until repaired'],
                'justifications' => [
                    'Incorrect. This fails open, creating vulnerability.',
                    'Correct! Firewalls should fail closed (secure), blocking traffic when they cannot properly inspect it.',
                    'Incorrect. Monitoring without blocking isn\'t secure.',
                    'Incorrect. Random behavior is unpredictable and insecure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Fail Securely',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Fail-Safe Design', 'Firewall Security'],
                    'tags' => ['fail-secure', 'firewall'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Simplicity Benefits - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Complex security systems often fail because:',
                'options' => [
                    'They cost too much to maintain',
                    'Configuration errors increase with complexity',
                    'Users prefer simple systems',
                    'They require more training',
                ],
                'correct_options' => ['Configuration errors increase with complexity'],
                'justifications' => [
                    'Incorrect. Cost is a concern but not why they fail.',
                    'Correct! Complex systems have more potential misconfiguration points, leading to security gaps.',
                    'Incorrect. User preference doesn\'t cause security failures.',
                    'Incorrect. Training needs don\'t directly cause failures.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Keep it Simple',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Complexity', 'Security Failures'],
                    'tags' => ['simplicity', 'complexity'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // STRIDE Application - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Using STRIDE, a threat allowing an attacker to claim they didn\'t perform an action would be categorized as:',
                'options' => [
                    'Spoofing',
                    'Tampering',
                    'Repudiation',
                    'Information disclosure',
                ],
                'correct_options' => ['Repudiation'],
                'justifications' => [
                    'Incorrect. Spoofing is impersonating another identity.',
                    'Incorrect. Tampering is unauthorized modification.',
                    'Correct! Repudiation threats allow attackers to deny their actions due to insufficient logging or authentication.',
                    'Incorrect. Information disclosure is unauthorized access to data.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['STRIDE', 'Non-repudiation'],
                    'tags' => ['stride', 'repudiation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Defense in Depth Layers - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which defense in depth layer addresses insider threats **MOST** effectively?',
                'options' => [
                    'Perimeter firewalls',
                    'Network segmentation',
                    'Administrative controls and monitoring',
                    'Physical security',
                ],
                'correct_options' => ['Administrative controls and monitoring'],
                'justifications' => [
                    'Incorrect. Insiders are already past the perimeter.',
                    'Incorrect. Insiders may have legitimate network access.',
                    'Correct! Administrative controls like separation of duties, logging, and behavioral monitoring detect insider threats.',
                    'Incorrect. Insiders have legitimate physical access.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Defense in Depth',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Insider Threats', 'Administrative Controls'],
                    'tags' => ['defense-in-depth', 'insider-threats'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SoD Implementation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A software development team wants one person to code, test, and deploy. This violates SoD because:',
                'options' => [
                    'It\'s too much work for one person',
                    'It prevents detection of errors or malicious code',
                    'It violates union rules',
                    'It\'s not cost effective',
                ],
                'correct_options' => ['It prevents detection of errors or malicious code'],
                'justifications' => [
                    'Incorrect. Workload isn\'t the SoD concern.',
                    'Correct! SoD ensures multiple people review critical processes to catch mistakes or malicious actions.',
                    'Incorrect. SoD is about security, not labor rules.',
                    'Incorrect. Cost isn\'t the primary SoD driver.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Segregation of Duties SoD',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['SDLC Security', 'Code Review'],
                    'tags' => ['sod', 'sdlc'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zero Trust Components - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which component is **ESSENTIAL** for Zero Trust architecture?',
                'options' => [
                    'Cloud computing platform',
                    'Identity and access management',
                    'Virtual private network',
                    'Antivirus software',
                ],
                'correct_options' => ['Identity and access management'],
                'justifications' => [
                    'Incorrect. Zero Trust works on-premises or cloud.',
                    'Correct! Zero Trust centers on identity verification; robust IAM is essential for implementation.',
                    'Incorrect. VPNs assume network trust, contrary to Zero Trust.',
                    'Incorrect. Endpoint protection helps but isn\'t essential.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Zero Trust',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Zero Trust Components', 'IAM'],
                    'tags' => ['zero-trust', 'iam'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Trust Models Comparison - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization with limited security resources should choose between Zero Trust and Trust-but-Verify. The **BEST** decision factor is:',
                'options' => [
                    'Current infrastructure age',
                    'Risk tolerance and asset sensitivity',
                    'Number of remote workers',
                    'Industry best practices',
                ],
                'correct_options' => ['Risk tolerance and asset sensitivity'],
                'justifications' => [
                    'Incorrect. Both models can work with legacy systems.',
                    'Correct! High-value assets and low risk tolerance favor Zero Trust despite resource constraints; lower risk may allow Trust-but-Verify.',
                    'Incorrect. Both models support remote work.',
                    'Incorrect. Best practices should align with risk profile.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Trust but Verify',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Trust Models', 'Risk-Based Decisions'],
                    'tags' => ['trust-models', 'decision-making'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Privacy Engineering - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Evaluating privacy-enhancing technologies for healthcare data, which provides the **STRONGEST** privacy guarantee?',
                'options' => [
                    'K-anonymity with k=5',
                    'Homomorphic encryption',
                    'Tokenization',
                    'Data masking',
                ],
                'correct_options' => ['Homomorphic encryption'],
                'justifications' => [
                    'Incorrect. K-anonymity can be vulnerable to attribute disclosure.',
                    'Correct! Homomorphic encryption allows computation on encrypted data without decryption, providing strongest privacy.',
                    'Incorrect. Tokenization requires a token vault that could be compromised.',
                    'Incorrect. Masking may be reversible or pattern-revealing.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Privacy by Design',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Privacy Technologies', 'Healthcare Privacy'],
                    'tags' => ['privacy', 'healthcare'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Principle Integration - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a secure architecture for a government system processing classified data. Which principle combination is **MOST** critical?',
                'options' => [
                    'Least privilege, secure defaults, and fail securely',
                    'Defense in depth, least privilege, and segregation of duties',
                    'Zero trust, privacy by design, and simplicity',
                    'Trust but verify, threat modeling, and secure defaults',
                ],
                'correct_options' => ['Defense in depth, least privilege, and segregation of duties'],
                'justifications' => [
                    'Incorrect. Good but missing critical separation controls.',
                    'Correct! Classified systems need layered defenses, minimal access rights, and separated critical functions to prevent insider threats.',
                    'Incorrect. Privacy by design is less critical than separation for classified data.',
                    'Incorrect. Trust but verify is too permissive for classified systems.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Defense in Depth',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Classified Systems', 'Government Security'],
                    'tags' => ['classified', 'architecture'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Continue with remaining questions...
            // Least Privilege Automation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Automated privilege management systems help enforce least privilege by:',
                'options' => [
                    'Granting maximum permissions automatically',
                    'Removing permissions after time-based expiration',
                    'Copying permissions from similar users',
                    'Disabling all accounts periodically',
                ],
                'correct_options' => ['Removing permissions after time-based expiration'],
                'justifications' => [
                    'Incorrect. This violates least privilege.',
                    'Correct! Automated expiration ensures temporary elevated privileges don\'t become permanent.',
                    'Incorrect. This can lead to privilege creep.',
                    'Incorrect. This impacts availability unnecessarily.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Least Privilege',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['PAM', 'Automation'],
                    'tags' => ['least-privilege', 'automation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Secure Configuration - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Security hardening guides typically recommend:',
                'options' => [
                    'Enabling all features for testing',
                    'Disabling unnecessary services and ports',
                    'Using vendor default settings',
                    'Postponing security configuration',
                ],
                'correct_options' => ['Disabling unnecessary services and ports'],
                'justifications' => [
                    'Incorrect. This increases attack surface.',
                    'Correct! Hardening involves disabling unneeded services to reduce potential vulnerabilities.',
                    'Incorrect. Vendor defaults are often insecure.',
                    'Incorrect. Security should be configured immediately.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Secure Defaults',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Hardening', 'CIS Benchmarks'],
                    'tags' => ['hardening', 'configuration'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Error Handling - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'Secure error handling should:',
                'options' => [
                    'Display detailed error messages to users',
                    'Log detailed errors internally, show generic messages to users',
                    'Suppress all error messages',
                    'Email errors to administrators',
                ],
                'correct_options' => ['Log detailed errors internally, show generic messages to users'],
                'justifications' => [
                    'Incorrect. Detailed errors can reveal system information to attackers.',
                    'Correct! This balances security (no information disclosure) with debugging needs (internal logging).',
                    'Incorrect. Some error indication helps legitimate users.',
                    'Incorrect. Email can be intercepted and doesn\'t address user messaging.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Fail Securely',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Error Handling', 'Information Disclosure'],
                    'tags' => ['error-handling', 'secure-coding'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Complexity Metrics - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'When measuring system complexity for security assessment, which metric is **MOST** relevant?',
                'options' => [
                    'Lines of code',
                    'Number of external interfaces and dependencies',
                    'Development time',
                    'Number of features',
                ],
                'correct_options' => ['Number of external interfaces and dependencies'],
                'justifications' => [
                    'Incorrect. Code volume doesn\'t directly indicate security complexity.',
                    'Correct! External interfaces and dependencies represent attack surface and integration complexity, key security concerns.',
                    'Incorrect. Development time doesn\'t measure security complexity.',
                    'Incorrect. Features don\'t necessarily increase security complexity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Keep it Simple',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Complexity Metrics', 'Attack Surface'],
                    'tags' => ['complexity', 'metrics'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Threat Modeling Tools - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Microsoft\'s Threat Modeling Tool primarily uses which methodology?',
                'options' => [
                    'PASTA',
                    'STRIDE',
                    'DREAD',
                    'OCTAVE',
                ],
                'correct_options' => ['STRIDE'],
                'justifications' => [
                    'Incorrect. PASTA is a different methodology.',
                    'Correct! Microsoft\'s tool implements STRIDE methodology for systematic threat identification.',
                    'Incorrect. DREAD is a risk rating system, not the primary methodology.',
                    'Incorrect. OCTAVE is an organizational risk assessment method.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Threat Modeling',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Microsoft SDL', 'Threat Modeling Tools'],
                    'tags' => ['threat-modeling', 'tools'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Layered Network Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'In network defense-in-depth, DMZ placement represents which layer?',
                'options' => [
                    'Physical security',
                    'Perimeter security',
                    'Network segmentation',
                    'Host security',
                ],
                'correct_options' => ['Network segmentation'],
                'justifications' => [
                    'Incorrect. DMZ is logical, not physical.',
                    'Incorrect. DMZ is behind the perimeter.',
                    'Correct! DMZ is a network segmentation technique separating public-facing services from internal networks.',
                    'Incorrect. DMZ is network-level, not host-level.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Defense in Depth',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['DMZ', 'Network Segmentation'],
                    'tags' => ['defense-in-depth', 'dmz'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // SoD in Cloud - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Implementing segregation of duties in cloud environments is **MOST** challenging because:',
                'options' => [
                    'Cloud providers don\'t support it',
                    'Shared responsibility model creates ambiguity',
                    'Cloud is less secure',
                    'Automation eliminates human roles',
                ],
                'correct_options' => ['Shared responsibility model creates ambiguity'],
                'justifications' => [
                    'Incorrect. Major cloud providers support SoD.',
                    'Correct! The shared responsibility model can blur boundaries between customer and provider duties, complicating SoD implementation.',
                    'Incorrect. Cloud can be equally secure with proper controls.',
                    'Incorrect. Automation still requires human oversight and separation.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Segregation of Duties SoD',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Cloud Security', 'Shared Responsibility'],
                    'tags' => ['sod', 'cloud'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Zero Trust Maturity - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Evaluating Zero Trust maturity, which indicates the **HIGHEST** level?',
                'options' => [
                    'Network segmentation implemented',
                    'MFA required for all users',
                    'Continuous risk-based authentication with AI',
                    'VPN replaced with ZTNA',
                ],
                'correct_options' => ['Continuous risk-based authentication with AI'],
                'justifications' => [
                    'Incorrect. Segmentation is foundational, not advanced.',
                    'Incorrect. MFA is important but basic Zero Trust.',
                    'Correct! AI-driven continuous authentication that adapts to risk represents advanced Zero Trust maturity.',
                    'Incorrect. ZTNA is good but not the highest maturity indicator.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Zero Trust',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Zero Trust Maturity', 'CISA Model'],
                    'tags' => ['zero-trust', 'maturity'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Trust Verification Methods - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In a "trust but verify" model, verification typically includes:',
                'options' => [
                    'One-time authentication only',
                    'Continuous monitoring and anomaly detection',
                    'Annual security reviews',
                    'User self-attestation',
                ],
                'correct_options' => ['Continuous monitoring and anomaly detection'],
                'justifications' => [
                    'Incorrect. One-time checks are insufficient for ongoing trust.',
                    'Correct! Trust but verify requires continuous validation through monitoring and detecting abnormal behavior.',
                    'Incorrect. Annual reviews are too infrequent.',
                    'Incorrect. Self-attestation lacks independent verification.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Trust but Verify',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Continuous Monitoring', 'Anomaly Detection'],
                    'tags' => ['trust-verify', 'monitoring'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Privacy vs Security - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'When Privacy by Design conflicts with security monitoring needs, organizations should:',
                'options' => [
                    'Always prioritize security over privacy',
                    'Always prioritize privacy over security',
                    'Balance both through privacy-preserving monitoring techniques',
                    'Choose based on regulatory requirements only',
                ],
                'correct_options' => ['Balance both through privacy-preserving monitoring techniques'],
                'justifications' => [
                    'Incorrect. This violates privacy principles and regulations.',
                    'Incorrect. This could compromise necessary security.',
                    'Correct! Techniques like differential privacy and anonymized logging can meet both privacy and security needs.',
                    'Incorrect. Ethics and design principles matter beyond compliance.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Privacy by Design',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Secure Design Principles',
                    'references' => ['Privacy-Preserving Security', 'Ethical Design'],
                    'tags' => ['privacy', 'security-balance'],
                    'estimated_time' => 120,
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

        $this->command->info('✓ D3L1 Secure Design Principles Questions seeded successfully!');
    }
}
