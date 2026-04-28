<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CISSPSeeder extends Seeder
{
    /**
     * CISSP Complete Seeder - Updated Structure with DOMAIN_*_FINAL_STRUCTURE.md
     *
     * This seeder creates the complete CISSP course structure using:
     * - Natural unique identifiers (code, slug)
     * - Dynamic foreign key lookups
     * - Proper upsert strategies
     * - No hardcoded primary keys
     * - Updated domain structures based on DOMAIN_*_FINAL_STRUCTURE.md files
     * - Title Case topic codes (no hyphens)
     * - Text format for exam_refs and objectives
     *
     * Domain Structure Summary:
     * - Domain 1: 7 lessons (from 12)
     * - Domain 2: 4 lessons (from 6)
     * - Domain 3: 8 lessons (from 10)
     * - Domain 4: 5 lessons (from 3)
     * - Domain 5: 6 lessons (no change)
     * - Domain 6: 3 lessons (from 5)
     * - Domain 7: 6 lessons (from 15)
     * - Domain 8: 3 lessons (from 5)
     */
    protected $lessonIds = [];

    public function run(): void
    {
        $this->command->info('Seeding complete CISSP course structure...');

        // 1. Course — must attach to the same row as CourseSeeder (`code` = CISSP (2024)) so products
        //    and LibraryController::courseOutlineForProduct() see lessons/topics.
        //    Legacy installs may only have CISSP-2024 or the old (2024) name; resolve in that order.
        $courseData = [
            'name' => 'Certified Information Systems Security Professional (2024)',
            'code' => 'CISSP-2024',
            'slug' => 'cissp-2024',
            'description' => 'The Certified Information Systems Security Professional (CISSP) is the most globally recognized certification in the information security market. CISSP validates an information security professional\'s deep technical and managerial knowledge and experience to effectively design, engineer, and manage the overall security posture of an organization.',
            'vendor_id' => 1,
            'course_level_id' => 5,
        ];

        $courseId = DB::table('courses')->where('code', 'CISSP (2024)')->value('id')
            ?? DB::table('courses')->where('code', 'CISSP')->value('id')
            ?? DB::table('courses')->where('code', 'CISSP-2024')->value('id')
            ?? DB::table('courses')->where('name', $courseData['name'])->value('id');

        if ($courseId) {
            // Enrich canonical CISSP course from CourseSeeder without changing code/slug consumers rely on.
            $canonical = DB::table('courses')->where('id', $courseId)->first();
            $updates = [
                'description' => $courseData['description'],
                'updated_at' => now(),
            ];
            if ($canonical && (int) ($canonical->vendor_id ?? 0) === 0) {
                $updates['vendor_id'] = $courseData['vendor_id'];
            }
            if ($canonical && (int) ($canonical->course_level_id ?? 0) === 0) {
                $updates['course_level_id'] = $courseData['course_level_id'];
            }
            DB::table('courses')->where('id', $courseId)->update($updates);
            $this->command->info('  ✓ Using existing CISSP course id '.$courseId.' (code: '.($canonical->code ?? '?').')');
        } else {
            $courseId = DB::table('courses')->insertGetId(array_merge($courseData, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
            $this->command->info("  ✓ Created course: {$courseData['name']}");
        }

        // 2. Domains - Use course_id + number as natural composite key
        $domains = [
            ['number' => 1, 'name' => 'Security and Risk Management', 'weight' => 16],
            ['number' => 2, 'name' => 'Asset Security', 'weight' => 10],
            ['number' => 3, 'name' => 'Security Architecture and Engineering', 'weight' => 13],
            ['number' => 4, 'name' => 'Communication and Network Security', 'weight' => 13],
            ['number' => 5, 'name' => 'Identity and Access Management', 'weight' => 12],
            ['number' => 6, 'name' => 'Security Assessment and Testing', 'weight' => 12],
            ['number' => 7, 'name' => 'Security Operations', 'weight' => 13],
            ['number' => 8, 'name' => 'Software Development Security', 'weight' => 10],
        ];

        $domainIds = [];
        foreach ($domains as $domain) {
            $domainId = DB::table('domains')
                ->where('course_id', $courseId)
                ->where('number', $domain['number'])
                ->value('id');

            if (! $domainId) {
                $domainId = DB::table('domains')->insertGetId([
                    'course_id' => $courseId,
                    'number' => $domain['number'],
                    'name' => $domain['name'],
                    'slug' => Str::slug($domain['name']),
                    'description' => "Domain {$domain['number']}",
                    'weight_percentage' => $domain['weight'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $domainIds[$domain['number']] = $domainId;
            $this->command->info("  ✓ Domain {$domain['number']}: {$domain['name']}");
        }

        // 3. All Lessons - Use domain_id + code as natural composite key
        $lessons = [
            // Domain 1: Security and Risk Management (7 lessons)
            ['domain' => 1, 'code' => 'professional-ethics', 'name' => 'Professional Ethics'],
            ['domain' => 1, 'code' => 'security-foundations', 'name' => 'Security Foundations'],
            ['domain' => 1, 'code' => 'security-governance', 'name' => 'Security Governance'],
            ['domain' => 1, 'code' => 'legal-regulatory-compliance', 'name' => 'Legal, Regulatory & Compliance'],
            ['domain' => 1, 'code' => 'risk-management', 'name' => 'Risk Management'],
            ['domain' => 1, 'code' => 'business-continuity', 'name' => 'Business Continuity'],
            ['domain' => 1, 'code' => 'personnel-security', 'name' => 'Personnel Security'],

            // Domain 2: Asset Security (4 lessons)
            ['domain' => 2, 'code' => 'asset-classification', 'name' => 'Asset Classification'],
            ['domain' => 2, 'code' => 'asset-provisioning-management', 'name' => 'Asset Provisioning & Management'],
            ['domain' => 2, 'code' => 'data-lifecycle', 'name' => 'Data Lifecycle'],
            ['domain' => 2, 'code' => 'data-security-compliance', 'name' => 'Data Security & Compliance'],

            // Domain 3: Security Architecture and Engineering (8 lessons)
            ['domain' => 3, 'code' => 'secure-design-principles', 'name' => 'Secure Design Principles'],
            ['domain' => 3, 'code' => 'security-models-controls', 'name' => 'Security Models & Controls'],
            ['domain' => 3, 'code' => 'architecture-vulnerabilities', 'name' => 'Security Architecture Vulnerabilities'],
            ['domain' => 3, 'code' => 'cryptography-solutions', 'name' => 'Cryptography Solutions'],
            ['domain' => 3, 'code' => 'cryptanalytic-attacks', 'name' => 'Cryptanalytic Attacks'],
            ['domain' => 3, 'code' => 'physical-security-design', 'name' => 'Physical Security Design'],
            ['domain' => 3, 'code' => 'physical-security-controls', 'name' => 'Physical Security Controls'],
            ['domain' => 3, 'code' => 'system-lifecycle-management', 'name' => 'System Lifecycle Management'],

            // Domain 4: Communication and Network Security (5 lessons)
            ['domain' => 4, 'code' => 'network-architecture-design', 'name' => 'Network Architecture & Design'],
            ['domain' => 4, 'code' => 'network-infrastructure', 'name' => 'Network Infrastructure'],
            ['domain' => 4, 'code' => 'network-technologies', 'name' => 'Network Technologies'],
            ['domain' => 4, 'code' => 'component-security', 'name' => 'Component Security'],
            ['domain' => 4, 'code' => 'secure-communications', 'name' => 'Secure Communications'],

            // Domain 5: Identity and Access Management (6 lessons)
            ['domain' => 5, 'code' => 'access-control', 'name' => 'Access Control'],
            ['domain' => 5, 'code' => 'identity-provisioning', 'name' => 'Identity Provisioning Lifecycle'],
            ['domain' => 5, 'code' => 'authentication-strategy', 'name' => 'Authentication Strategy'],
            ['domain' => 5, 'code' => 'authentication-systems', 'name' => 'Authentication Systems'],
            ['domain' => 5, 'code' => 'authorization-mechanisms', 'name' => 'Authorization Mechanisms'],
            ['domain' => 5, 'code' => 'federation-sso', 'name' => 'Federation & SSO'],

            // Domain 6: Security Assessment and Testing (3 lessons)
            ['domain' => 6, 'code' => 'assessment-audit-strategies', 'name' => 'Assessment & Audit Strategies'],
            ['domain' => 6, 'code' => 'security-control-testing', 'name' => 'Security Control Testing'],
            ['domain' => 6, 'code' => 'data-collection-analysis', 'name' => 'Data Collection & Analysis'],

            // Domain 7: Security Operations (6 lessons)
            ['domain' => 7, 'code' => 'investigations-forensics', 'name' => 'Investigations & Forensics'],
            ['domain' => 7, 'code' => 'monitoring-detection', 'name' => 'Monitoring & Detection'],
            ['domain' => 7, 'code' => 'operations-management', 'name' => 'Operations Management'],
            ['domain' => 7, 'code' => 'incident-management', 'name' => 'Incident Management'],
            ['domain' => 7, 'code' => 'business-continuity', 'name' => 'Business Continuity'],
            ['domain' => 7, 'code' => 'physical-personnel-security', 'name' => 'Physical & Personnel Security'],

            // Domain 8: Software Development Security (3 lessons)
            ['domain' => 8, 'code' => 'secure-sdlc', 'name' => 'Secure SDLC'],
            ['domain' => 8, 'code' => 'development-environment', 'name' => 'Development Environment'],
            ['domain' => 8, 'code' => 'security-assurance', 'name' => 'Security Assurance'],
        ];

        $this->lessonIds = [];
        foreach ($lessons as $lesson) {
            $domainId = $domainIds[$lesson['domain']];
            $lessonId = DB::table('lessons')
                ->where('domain_id', $domainId)
                ->where('code', $lesson['code'])
                ->value('id');

            if (! $lessonId) {
                $lessonId = DB::table('lessons')->insertGetId([
                    'domain_id' => $domainId,
                    'name' => $lesson['name'],
                    'code' => $lesson['code'],
                    'slug' => $lesson['code'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                // Update existing lesson
                DB::table('lessons')->where('id', $lessonId)->update([
                    'name' => $lesson['name'],
                    'updated_at' => now(),
                ]);
            }

            $this->lessonIds[$lesson['code']] = $lessonId;
        }
        $this->command->info('  ✓ Created/updated '.count($lessons).' lessons across all domains');

        // 4. All Topics - Starting with Domain 1
        $this->createDomain1Topics($this->lessonIds);
        $this->createDomain2Topics($this->lessonIds);
        $this->createDomain3Topics($this->lessonIds);
        $this->createDomain4Topics($this->lessonIds);
        $this->createDomain5Topics($this->lessonIds);
        $this->createDomain6Topics($this->lessonIds);
        $this->createDomain7Topics($this->lessonIds);
        $this->createDomain8Topics($this->lessonIds);
    }

    private function createDomain1Topics($lessonIds)
    {
        $topics = [
            // Lesson 1: Professional Ethics
            [
                'code' => 'ISC2 Code of Ethics',
                'name' => 'ISC2 Code of Professional Ethics',
                'lesson_code' => 'professional-ethics',
                'exam_refs' => '- 1.1 Understand, adhere to, and promote professional ethics',
                'objectives' => "- Understand and adhere to the (ISC)² Code of Professional Ethics\n- Apply the four mandatory canons: Protect society, act honorably, provide diligent service, advance the profession\n- Recognize ethical dilemmas in information security\n- Make decisions that align with professional ethical standards",
            ],
            [
                'code' => 'Organizational Code of Ethics',
                'name' => 'Organizational Code of Ethics',
                'lesson_code' => 'professional-ethics',
                'exam_refs' => '- 1.1 Understand, adhere to, and promote professional ethics',
                'objectives' => "- Understand organizational codes of ethics and their purpose\n- Align security practices with organizational ethical standards\n- Identify conflicts between personal, professional, and organizational ethics\n- Support ethical behavior within the organization",
            ],

            // Lesson 2: Security Foundations
            [
                'code' => '5 Pillars Information Security',
                'name' => 'The 5 Pillars of Information Security',
                'lesson_code' => 'security-foundations',
                'exam_refs' => '- 1.2 Understand and apply security concepts',
                'objectives' => "- Define and apply the CIA triad (Confidentiality, Integrity, Availability)\n- Understand authenticity and its role in security\n- Implement nonrepudiation mechanisms\n- Balance security objectives based on business needs\n- Apply the five pillars to security architecture decisions",
            ],
            [
                'code' => 'CIA Triad',
                'name' => 'Confidentiality, Integrity, and Availability (CIA)',
                'lesson_code' => 'security-foundations',
                'exam_refs' => '- 1.2 Understand and apply security concepts',
                'objectives' => "- Define confidentiality and its protection mechanisms\n- Understand integrity and how to ensure data accuracy\n- Implement availability controls and redundancy\n- Balance CIA requirements based on business needs\n- Apply CIA principles to security architecture",
            ],
            [
                'code' => 'Privacy',
                'name' => 'Privacy Principles and Protection',
                'lesson_code' => 'security-foundations',
                'exam_refs' => '- 1.2 Understand and apply security concepts',
                'objectives' => "- Understand privacy principles and requirements\n- Implement privacy protection controls\n- Balance privacy with security needs\n- Apply privacy by design principles\n- Ensure compliance with privacy regulations",
            ],

            // Lesson 3: Security Governance
            [
                'code' => 'Security Business Alignment',
                'name' => 'Security-Business Alignment',
                'lesson_code' => 'security-governance',
                'exam_refs' => '- 1.3.1 Alignment of the security function to business strategy, goals, mission, and objectives',
                'objectives' => "- Align security function with business strategy\n- Translate business goals into security objectives\n- Ensure security supports organizational mission\n- Measure security effectiveness against business outcomes\n- Communicate security value to stakeholders",
            ],
            [
                'code' => 'Organizational Structure',
                'name' => 'Organizational Processes and Structures',
                'lesson_code' => 'security-governance',
                'exam_refs' => "- 1.3.2 Organizational processes (e.g., acquisitions, divestitures, mergers, governance committees)\n- 1.3.3 Organizational roles and responsibilities\n- 1.3.8 Security control frameworks (e.g., ISO, NIST, Control Objectives for Information Technologies)",
                'objectives' => "- Understand organizational processes impact on security\n- Define security roles and responsibilities\n- Implement security governance structures\n- Apply security control frameworks\n- Manage security through organizational changes",
            ],
            [
                'code' => 'Policy Development',
                'name' => 'Policy Development and Implementation',
                'lesson_code' => 'security-governance',
                'exam_refs' => '- 1.6 Develop, document, and implement security policy, standards, procedures, and guidelines',
                'objectives' => "- Develop comprehensive security policies\n- Create standards that implement policies\n- Write clear procedures and guidelines\n- Ensure policy alignment with regulations\n- Implement policy management lifecycle",
            ],

            // Lesson 4: Legal, Regulatory & Compliance
            [
                'code' => 'Legal Regulatory Investigations',
                'name' => 'Legal, Regulatory, and Investigation Requirements',
                'lesson_code' => 'legal-regulatory-compliance',
                'exam_refs' => "- 1.4 Understand legal, regulatory, and compliance issues that pertain to information security in a holistic context\n- 1.4.1 Cybercrimes and data breaches\n- 1.4.2 Licensing and intellectual property (e.g., trademark, copyright, patents) requirements\n- 1.4.3 Import/export controls\n- 1.4.4 Transborder data flow\n- 1.5 Understand requirements for investigation types (i.e., administrative, criminal, civil, regulatory, industry standards)",
                'objectives' => "- Understand cybercrime laws and breach notification requirements\n- Apply intellectual property protections\n- Implement import/export controls\n- Manage transborder data flow requirements\n- Support various investigation types",
            ],
            [
                'code' => 'Privacy Data Protection',
                'name' => 'Privacy and Data Protection Laws',
                'lesson_code' => 'legal-regulatory-compliance',
                'exam_refs' => '- 1.4.5 Privacy and data protection laws and regulations (e.g., General Data Protection Regulation (GDPR), Personal Information Protection and Electronic Documents Act (PIPEDA))',
                'objectives' => "- Understand global privacy regulations (GDPR, PIPEDA, etc.)\n- Implement data protection controls\n- Ensure privacy compliance\n- Manage data subject rights\n- Conduct privacy impact assessments",
            ],
            [
                'code' => 'IP Trade Controls',
                'name' => 'Intellectual Property and Trade Controls',
                'lesson_code' => 'legal-regulatory-compliance',
                'exam_refs' => "- 1.4.2 Licensing and intellectual property requirements\n- 1.4.3 Import/export controls",
                'objectives' => "- Protect intellectual property assets\n- Implement software licensing compliance\n- Understand export control regulations\n- Manage technology transfer restrictions\n- Ensure trade compliance",
            ],

            // Lesson 5: Risk Management
            [
                'code' => 'Risk Foundations',
                'name' => 'Risk Management Foundations',
                'lesson_code' => 'risk-management',
                'exam_refs' => "- 1.9 Understand and apply risk management concepts\n- 1.9.1 Identify threats and vulnerabilities\n- 1.9.2 Risk assessment/analysis (quantitative, qualitative, hybrid)",
                'objectives' => "- Understand risk management principles\n- Identify and assess threats and vulnerabilities\n- Conduct quantitative and qualitative risk analysis\n- Apply hybrid risk assessment methods\n- Establish risk management framework",
            ],
            [
                'code' => 'Threat Modeling',
                'name' => 'Threat Modeling and Analysis',
                'lesson_code' => 'risk-management',
                'exam_refs' => '- 1.10 Understand and apply threat modeling concepts and methodologies',
                'objectives' => "- Apply threat modeling methodologies (STRIDE, PASTA, etc.)\n- Identify attack vectors and threat actors\n- Analyze threat scenarios\n- Prioritize threats based on risk\n- Integrate threat modeling into SDLC",
            ],
            [
                'code' => 'Risk Assessment Response',
                'name' => 'Risk Assessment and Response',
                'lesson_code' => 'risk-management',
                'exam_refs' => "- 1.9.3 Risk response (avoid, mitigate, transfer, accept)\n- 1.9.4 Countermeasure selection and implementation\n- 1.9.5 Applicable types of controls (e.g., preventive, detective, corrective, deterrent, compensating, technical, administrative, physical)",
                'objectives' => "- Apply risk response strategies\n- Select appropriate countermeasures\n- Implement various control types\n- Balance risk mitigation with business needs\n- Monitor control effectiveness",
            ],
            [
                'code' => 'Risk Monitoring Reporting',
                'name' => 'Risk Monitoring and Reporting',
                'lesson_code' => 'risk-management',
                'exam_refs' => "- 1.9.6 Control assessment\n- 1.9.7 Monitoring and measurement\n- 1.9.8 Reporting\n- 1.9.9 Continuous improvement (e.g., Risk maturity model)",
                'objectives' => "- Assess control effectiveness\n- Monitor risk indicators\n- Develop risk reporting mechanisms\n- Implement continuous improvement\n- Apply risk maturity models",
            ],

            // Lesson 6: Business Continuity
            [
                'code' => 'BCP Strategy',
                'name' => 'Business Continuity Planning Strategy',
                'lesson_code' => 'business-continuity',
                'exam_refs' => "- 1.7 Identify, analyze, assess, prioritize, and implement Business Continuity (BC) requirements\n- 1.7.1 Develop and document the scope and the plan",
                'objectives' => "- Develop BC planning strategy\n- Define BC scope and objectives\n- Create comprehensive BC documentation\n- Align BC with business requirements\n- Establish BC governance structure",
            ],
            [
                'code' => 'Business Impact Analysis',
                'name' => 'Business Impact Analysis',
                'lesson_code' => 'business-continuity',
                'exam_refs' => '- 1.7.2 Conduct Business Impact Analysis (BIA)',
                'objectives' => "- Conduct comprehensive BIA\n- Identify critical business functions\n- Determine recovery time objectives (RTO)\n- Establish recovery point objectives (RPO)\n- Prioritize recovery requirements",
            ],

            // Lesson 7: Personnel Security
            [
                'code' => 'Personnel Security Policies',
                'name' => 'Personnel Security Policies and Procedures',
                'lesson_code' => 'personnel-security',
                'exam_refs' => "- 1.8 Contribute to and enforce personnel security policies and procedures\n- 1.8.1 Candidate screening and hiring\n- 1.8.2 Employment agreements and policies\n- 1.8.3 Onboarding, transfers, and termination processes\n- 1.8.4 Vendor, consultant, and contractor agreements and controls\n- 1.8.5 Compliance policy requirements\n- 1.8.6 Privacy policy requirements",
                'objectives' => "- Implement personnel screening processes\n- Develop employment agreements\n- Manage onboarding and termination\n- Control third-party access\n- Ensure compliance with policies",
            ],
            [
                'code' => 'Security Awareness Program',
                'name' => 'Security Awareness and Training Program',
                'lesson_code' => 'personnel-security',
                'exam_refs' => '- 1.12 Establish and maintain a security awareness, education, and training program',
                'objectives' => "- Develop security awareness programs\n- Create role-based training\n- Measure training effectiveness\n- Maintain ongoing education\n- Foster security culture",
            ],
            [
                'code' => 'Supply Chain Risk Management',
                'name' => 'Supply Chain Risk Management',
                'lesson_code' => 'personnel-security',
                'exam_refs' => "- 1.11 Apply supply chain risk management (SCRM) concepts\n- 1.11.1 Risks associated with hardware, software, and services\n- 1.11.2 Third-party assessment and monitoring\n- 1.11.3 Minimum security requirements\n- 1.11.4 Service level agreements",
                'objectives' => "- Assess supply chain risks\n- Monitor third-party security\n- Establish minimum security requirements\n- Manage service level agreements\n- Implement vendor risk management",
            ],
        ];

        $this->createTopics($topics);
    }

    private function createDomain2Topics($lessonIds)
    {
        $topics = [
            // Lesson 1: Asset Classification
            [
                'code' => 'Classification and Handling',
                'name' => 'Data Classification and Asset Handling',
                'lesson_code' => 'asset-classification',
                'exam_refs' => "- 2.1.1 Data classification\n- 2.1.2 Asset Classification\n- 2.2 Establish information and asset handling requirements",
                'objectives' => "- Classify data based on sensitivity and criticality\n- Establish asset classification schemes\n- Define handling requirements for each classification level\n- Implement labeling and marking standards\n- Ensure proper asset handling procedures",
            ],

            // Lesson 2: Asset Provisioning & Management
            [
                'code' => 'Ownership and Accountability',
                'name' => 'Asset Ownership and Data Roles',
                'lesson_code' => 'asset-provisioning-management',
                'exam_refs' => "- 2.3.1 Information and asset ownership\n- 2.4.1 Data roles (i.e., owners, controllers, custodians, processors, users/subjects)",
                'objectives' => "- Define asset ownership responsibilities\n- Establish data governance roles\n- Implement accountability frameworks\n- Manage data controller obligations\n- Ensure custodian responsibilities",
            ],
            [
                'code' => 'Inventory and Control',
                'name' => 'Asset Inventory and Management',
                'lesson_code' => 'asset-provisioning-management',
                'exam_refs' => "- 2.3.2 Asset inventory (e.g., tangible, intangible)\n- 2.3.3 Asset management",
                'objectives' => "- Maintain comprehensive asset inventories\n- Track tangible and intangible assets\n- Implement asset management systems\n- Monitor asset lifecycle\n- Ensure asset accountability",
            ],

            // Lesson 3: Data Lifecycle
            [
                'code' => 'Lifecycle Stages',
                'name' => 'Data Lifecycle Management',
                'lesson_code' => 'data-lifecycle',
                'exam_refs' => "- 2.4.2 Data collection\n- 2.4.3 Data location\n- 2.4.4 Data maintenance\n- 2.4.5 Data retention",
                'objectives' => "- Manage data collection processes\n- Track data location and movement\n- Implement data maintenance procedures\n- Establish retention policies\n- Ensure lifecycle compliance",
            ],
            [
                'code' => 'Retention and Disposal',
                'name' => 'Data Retention and Secure Disposal',
                'lesson_code' => 'data-lifecycle',
                'exam_refs' => "- 2.4.6 Data remanence\n- 2.4.7 Data destruction\n- 2.5 Ensure appropriate asset retention (e.g., End of Life (EOL), End of Support)",
                'objectives' => "- Address data remanence risks\n- Implement secure destruction methods\n- Manage end-of-life processes\n- Ensure compliant disposal\n- Verify destruction completion",
            ],

            // Lesson 4: Data Security & Compliance
            [
                'code' => 'Data Protection Methods',
                'name' => 'Data States and Protection Technologies',
                'lesson_code' => 'data-security-compliance',
                'exam_refs' => "- 2.6.1 Data states (e.g., in use, in transit, at rest)\n- 2.6.4 Data protection methods (e.g., Digital Rights Management (DRM), Data Loss Prevention (DLP), Cloud Access Security Broker (CASB))",
                'objectives' => "- Protect data in all states\n- Implement DRM solutions\n- Deploy DLP controls\n- Configure CASB technologies\n- Ensure comprehensive protection",
            ],
            [
                'code' => 'Control Scoping and Standards',
                'name' => 'Security Control Selection and Compliance',
                'lesson_code' => 'data-security-compliance',
                'exam_refs' => "- 2.6.2 Scoping and tailoring\n- 2.6.3 Standards selection",
                'objectives' => "- Scope security controls appropriately\n- Tailor controls to requirements\n- Select applicable standards\n- Ensure compliance alignment\n- Implement control frameworks",
            ],
        ];

        $this->createTopics($topics);
    }

    private function createDomain3Topics($lessonIds)
    {
        $topics = [
            // Lesson 1: Secure Design Principles
            [
                'code' => 'Foundational Principles',
                'name' => 'Core Security Design Principles',
                'lesson_code' => 'secure-design-principles',
                'exam_refs' => "- 3.1.2 Least privilege\n- 3.1.4 Secure defaults\n- 3.1.5 Fail securely\n- 3.1.7 Keep it simple and small",
                'objectives' => "- Apply least privilege principles\n- Implement secure default configurations\n- Design fail-secure mechanisms\n- Follow simplicity in design\n- Minimize attack surface",
            ],
            [
                'code' => 'Strategic Controls',
                'name' => 'Strategic Security Design Controls',
                'lesson_code' => 'secure-design-principles',
                'exam_refs' => "- 3.1.1 Threat modeling\n- 3.1.3 Defense in depth\n- 3.1.6 Segregation of Duties (SoD)",
                'objectives' => "- Conduct threat modeling\n- Implement defense in depth\n- Apply segregation of duties\n- Layer security controls\n- Design resilient architectures",
            ],
            [
                'code' => 'Modern Trust and Privacy',
                'name' => 'Zero Trust and Privacy by Design',
                'lesson_code' => 'secure-design-principles',
                'exam_refs' => "- 3.1.8 Zero trust\n- 3.1.9 Trust but verify\n- 3.1.10 Privacy by design",
                'objectives' => "- Implement zero trust architecture\n- Apply trust but verify principles\n- Integrate privacy by design\n- Minimize trust assumptions\n- Ensure privacy compliance",
            ],

            // Lesson 2: Security Models & Controls
            [
                'code' => 'Government Military Models',
                'name' => 'Government and Military Security Models',
                'lesson_code' => 'security-models-controls',
                'exam_refs' => "- 3.2.1 Bell-LaPadula\n- 3.2.1 Biba\n- 3.2.1 Star Model",
                'objectives' => "- Understand Bell-LaPadula confidentiality model\n- Apply Biba integrity model\n- Implement Star Model properties\n- Compare model strengths\n- Select appropriate models",
            ],
            [
                'code' => 'Commercial Security Models',
                'name' => 'Commercial and Access Control Models',
                'lesson_code' => 'security-models-controls',
                'exam_refs' => "- 3.2.1 Clark-Wilson\n- 3.2.1 Brewer-Nash\n- 3.2.1 Graham-Denning",
                'objectives' => "- Apply Clark-Wilson integrity model\n- Implement Brewer-Nash (Chinese Wall)\n- Use Graham-Denning access matrix\n- Address conflict of interest\n- Ensure commercial integrity",
            ],
            [
                'code' => 'Control Selection',
                'name' => 'Security Control Selection and Mapping',
                'lesson_code' => 'security-models-controls',
                'exam_refs' => '- 3.3.1 Select controls based upon systems security requirements',
                'objectives' => "- Select appropriate security controls\n- Map controls to requirements\n- Choose preventive/detective/corrective controls\n- Balance control effectiveness\n- Ensure comprehensive coverage",
            ],

            // Lesson 3: Security Architecture Vulnerabilities
            [
                'code' => 'Information System Capabilities',
                'name' => 'Information System Security Capabilities',
                'lesson_code' => 'architecture-vulnerabilities',
                'exam_refs' => '- 3.4.1 Understand security capabilities of Information Systems',
                'objectives' => "- Understand memory protection mechanisms\n- Implement TPM capabilities\n- Apply encryption/decryption\n- Utilize hardware security features\n- Leverage system security capabilities",
            ],
            [
                'code' => 'Enterprise Platforms',
                'name' => 'Enterprise Platform Vulnerabilities',
                'lesson_code' => 'architecture-vulnerabilities',
                'exam_refs' => "- 3.5.1 Client-based systems\n- 3.5.2 Server-based systems\n- 3.5.3 Database systems\n- 3.5.13 High-Performance Computing systems\n- 3.5.7 Distributed systems",
                'objectives' => "- Secure client systems\n- Protect server platforms\n- Harden database systems\n- Secure HPC environments\n- Protect distributed architectures",
            ],
            [
                'code' => 'Cloud Systems',
                'name' => 'Cloud and Virtualized System Security',
                'lesson_code' => 'architecture-vulnerabilities',
                'exam_refs' => "- 3.5.15 Virtualized systems\n- 3.5.6 Cloud-based systems\n- 3.1.10 Shared-Responsibility Model\n- 3.1.11 Secure access service edge",
                'objectives' => "- Secure virtualized environments\n- Implement cloud security\n- Apply shared responsibility model\n- Deploy SASE solutions\n- Manage cloud risks",
            ],
            [
                'code' => 'Application Architectures',
                'name' => 'Modern Application Architecture Security',
                'lesson_code' => 'architecture-vulnerabilities',
                'exam_refs' => "- 3.5.10 Containerization\n- 3.5.9 Microservices\n- 3.5.11 Serverless",
                'objectives' => "- Secure container deployments\n- Protect microservices architectures\n- Implement serverless security\n- Manage API security\n- Address modern architecture risks",
            ],
            [
                'code' => 'Specialized Systems',
                'name' => 'Specialized System Security',
                'lesson_code' => 'architecture-vulnerabilities',
                'exam_refs' => "- 3.5.12 Embedded systems\n- 3.5.8 Internet of Things (IoT)\n- 3.5.14 Edge computing systems\n- 3.5.5 Industrial Control Systems (ICS)",
                'objectives' => "- Secure embedded devices\n- Protect IoT ecosystems\n- Implement edge security\n- Secure ICS/SCADA systems\n- Address specialized risks",
            ],

            // Lesson 4: Cryptography Solutions
            [
                'code' => 'Crypto Foundations',
                'name' => 'Cryptographic Foundations',
                'lesson_code' => 'cryptography-solutions',
                'exam_refs' => '- 3.6 Select and determine cryptographic solutions',
                'objectives' => "- Understand cryptographic principles\n- Select appropriate algorithms\n- Implement cryptographic controls\n- Apply cryptographic standards\n- Ensure proper implementation",
            ],
            [
                'code' => 'Modern Crypto Algorithms',
                'name' => 'Modern Cryptographic Methods',
                'lesson_code' => 'cryptography-solutions',
                'exam_refs' => '- 3.6.2 Cryptographic methods (e.g., symmetric, asymmetric, elliptic curves, quantum)',
                'objectives' => "- Implement symmetric cryptography\n- Deploy asymmetric systems\n- Utilize elliptic curve cryptography\n- Prepare for quantum cryptography\n- Select appropriate methods",
            ],
            [
                'code' => 'Key Management',
                'name' => 'Cryptographic Key Management',
                'lesson_code' => 'cryptography-solutions',
                'exam_refs' => "- 3.6.1 Cryptographic life cycle\n- 3.6.4 Key management practices",
                'objectives' => "- Manage key lifecycle\n- Implement key generation\n- Ensure secure key storage\n- Control key distribution\n- Execute key destruction",
            ],
            [
                'code' => 'PKI Digital Trust',
                'name' => 'PKI and Digital Trust Systems',
                'lesson_code' => 'cryptography-solutions',
                'exam_refs' => "- 3.6.5 Digital signatures and digital certificates\n- 3.6.3 Public key infrastructure (PKI)",
                'objectives' => "- Deploy PKI infrastructure\n- Manage digital certificates\n- Implement digital signatures\n- Establish trust relationships\n- Manage certificate lifecycle",
            ],

            // Lesson 5: Cryptanalytic Attacks
            [
                'code' => 'Classical Attacks',
                'name' => 'Classical Cryptanalytic Attacks',
                'lesson_code' => 'cryptanalytic-attacks',
                'exam_refs' => "- 3.7.1 Brute force\n- 3.7.2 Ciphertext only\n- 3.7.3 Known plaintext\n- 3.7.4 Frequency analysis\n- 3.7.5 Chosen ciphertext",
                'objectives' => "- Understand brute force attacks\n- Defend against ciphertext attacks\n- Mitigate known plaintext risks\n- Counter frequency analysis\n- Prevent chosen ciphertext attacks",
            ],
            [
                'code' => 'Implementation Attacks',
                'name' => 'Implementation and Side-Channel Attacks',
                'lesson_code' => 'cryptanalytic-attacks',
                'exam_refs' => "- 3.7.6 Implementation attacks\n- 3.7.7 Side-channel\n- 3.7.8 Fault injection\n- 3.7.9 Timing",
                'objectives' => "- Identify implementation weaknesses\n- Prevent side-channel attacks\n- Defend against fault injection\n- Mitigate timing attacks\n- Secure implementations",
            ],
            [
                'code' => 'Protocol Network Attacks',
                'name' => 'Protocol and Network Cryptographic Attacks',
                'lesson_code' => 'cryptanalytic-attacks',
                'exam_refs' => "- 3.7.10 Man-in-the-Middle (MITM)\n- 3.7.11 Pass the hash\n- 3.7.12 Kerberos exploitation\n- 3.7.13 Ransomware",
                'objectives' => "- Prevent MITM attacks\n- Defend against pass the hash\n- Secure Kerberos implementations\n- Protect against ransomware\n- Implement protocol security",
            ],

            // Lesson 6: Physical Security Design
            [
                'code' => 'Site Facility Design',
                'name' => 'Site and Facility Security Design',
                'lesson_code' => 'physical-security-design',
                'exam_refs' => '- 3.8.1 Apply security principles to site and facility design',
                'objectives' => "- Apply CPTED principles\n- Design secure perimeters\n- Implement layered physical security\n- Plan secure facility layouts\n- Integrate physical and logical security",
            ],

            // Lesson 7: Physical Security Controls
            [
                'code' => 'Facility Security Zones',
                'name' => 'Facility Security Zones and Controls',
                'lesson_code' => 'physical-security-controls',
                'exam_refs' => "- 3.9.1 Wiring closets/intermediate distribution facilities\n- 3.9.2 Server rooms/data centers\n- 3.9.3 Media storage facilities\n- 3.9.4 Evidence storage\n- 3.9.5 Restricted and work area security",
                'objectives' => "- Secure wiring closets\n- Protect data centers\n- Control media storage\n- Manage evidence storage\n- Implement area restrictions",
            ],
            [
                'code' => 'Environmental Controls',
                'name' => 'Environmental and Infrastructure Controls',
                'lesson_code' => 'physical-security-controls',
                'exam_refs' => "- 3.9.6 Utilities and HVAC\n- 3.9.7 Environmental issues\n- 3.9.8 Fire prevention, detection, and suppression\n- 3.9.9 Power",
                'objectives' => "- Manage HVAC systems\n- Address environmental threats\n- Implement fire protection\n- Ensure power redundancy\n- Monitor environmental conditions",
            ],

            // Lesson 8: System Lifecycle Management
            [
                'code' => 'Information System Lifecycle',
                'name' => 'Complete System Lifecycle Management',
                'lesson_code' => 'system-lifecycle-management',
                'exam_refs' => "- 3.10.1 Stakeholders needs and requirements\n- 3.10.2 Requirements analysis\n- 3.10.3 Architectural design\n- 3.10.4 Development/implementation\n- 3.10.5 Integration\n- 3.10.6 Verification and validation\n- 3.10.7 Transition/deployment\n- 3.10.8 Operations and maintenance\n- 3.10.9 Retirement/disposal",
                'objectives' => "- Gather stakeholder requirements\n- Analyze security requirements\n- Design secure architectures\n- Implement security controls\n- Manage system transitions",
            ],
        ];

        $this->createTopics($topics);
    }

    private function createDomain4Topics($lessonIds)
    {
        $topics = [
            // Lesson 1: Network Architecture & Design
            [
                'code' => 'Network Models',
                'name' => 'OSI and TCP/IP Network Models',
                'lesson_code' => 'network-architecture-design',
                'exam_refs' => '- 4.1.1 OSI and TCP/IP models',
                'objectives' => "- Understand OSI seven-layer model\n- Apply TCP/IP protocol stack\n- Map protocols to layers\n- Identify layer vulnerabilities\n- Implement layer-specific controls",
            ],
            [
                'code' => 'Network Protocols',
                'name' => 'Network Protocol Security',
                'lesson_code' => 'network-architecture-design',
                'exam_refs' => "- 4.1.2 IPv4 and IPv6 protocols\n- 4.1.3 Secure protocols (IPSec, SSH, TLS)\n- 4.1.4 Multilayer protocol implications\n- 4.1.5 Converged protocols (iSCSI, VoIP)",
                'objectives' => "- Implement IPv4 and IPv6 security\n- Deploy secure protocols\n- Address multilayer implications\n- Secure converged protocols\n- Manage protocol vulnerabilities",
            ],

            // Lesson 2: Network Infrastructure
            [
                'code' => 'Performance Monitoring',
                'name' => 'Network Performance and Monitoring',
                'lesson_code' => 'network-infrastructure',
                'exam_refs' => "- 4.1.6 Transport architecture and topology\n- 4.1.8 Traffic flows (north-south, east-west)\n- 4.1.7 Performance metrics\n- 4.1.18 Network monitoring and management",
                'objectives' => "- Design secure network topologies\n- Monitor traffic flows\n- Measure performance metrics\n- Implement network monitoring\n- Manage network security",
            ],
            [
                'code' => 'Network Segmentation',
                'name' => 'Network Segmentation Strategies',
                'lesson_code' => 'network-infrastructure',
                'exam_refs' => "- 4.1.9 Physical segmentation\n- 4.1.10 Logical segmentation (VLANs, VPNs)\n- 4.1.11 Micro-segmentation and zero trust networking",
                'objectives' => "- Implement physical segmentation\n- Deploy VLANs and VPNs\n- Apply micro-segmentation\n- Design zero trust networks\n- Enforce segmentation policies",
            ],
            [
                'code' => 'Modern Infrastructure',
                'name' => 'Modern Network Infrastructure',
                'lesson_code' => 'network-infrastructure',
                'exam_refs' => "- 4.1.16 Software Defined Networks (SDN/NFV)\n- 4.1.17 Virtual Private Cloud (VPC) security\n- 4.1.12 Edge networks and peering\n- 4.1.15 Content Distribution Networks (CDN)",
                'objectives' => "- Secure SDN implementations\n- Protect VPC environments\n- Implement edge security\n- Secure CDN deployments\n- Manage virtual infrastructure",
            ],

            // Lesson 3: Network Technologies
            [
                'code' => 'Wireless Mobile',
                'name' => 'Wireless and Mobile Network Security',
                'lesson_code' => 'network-technologies',
                'exam_refs' => "- 4.1.13 Wireless networks\n- 4.1.14 Cellular/mobile networks",
                'objectives' => "- Secure Wi-Fi deployments\n- Protect Bluetooth connections\n- Implement cellular security\n- Manage mobile device risks\n- Deploy wireless controls",
            ],

            // Lesson 4: Component Security
            [
                'code' => 'Infrastructure Endpoints',
                'name' => 'Infrastructure and Endpoint Security',
                'lesson_code' => 'component-security',
                'exam_refs' => "- 4.2.1 Infrastructure operation and redundancy\n- 4.2.2 Network Access Control (NAC) systems\n- 4.2.3 Transmission media security\n- 4.2.4 Endpoint security",
                'objectives' => "- Ensure infrastructure redundancy\n- Deploy NAC systems\n- Secure transmission media\n- Implement endpoint protection\n- Manage component security",
            ],

            // Lesson 5: Secure Communications
            [
                'code' => 'Communication Channels',
                'name' => 'Secure Communication Channel Implementation',
                'lesson_code' => 'secure-communications',
                'exam_refs' => "- 4.3.1 Voice, video, and collaboration security\n- 4.3.2 Secure remote access\n- 4.3.3 Data communications\n- 4.3.4 Third-party connectivity security",
                'objectives' => "- Secure voice communications\n- Protect video conferencing\n- Implement secure remote access\n- Secure data communications\n- Manage third-party connections",
            ],
        ];

        $this->createTopics($topics);
    }

    private function createDomain5Topics($lessonIds)
    {
        $topics = [
            // Lesson 1: Access Control
            [
                'code' => 'Physical Logical Access',
                'name' => 'Physical and Logical Access Control',
                'lesson_code' => 'access-control',
                'exam_refs' => "- 5.1.1 Information\n- 5.1.2 Systems\n- 5.1.3 Devices\n- 5.1.4 Facilities\n- 5.1.5 Applications\n- 5.1.6 Services",
                'objectives' => "- Control information access\n- Secure system access\n- Protect device access\n- Implement facility controls\n- Manage application access",
            ],

            // Lesson 2: Identity Provisioning Lifecycle
            [
                'code' => 'Identity Establishment Roles',
                'name' => 'Identity Establishment and Role Management',
                'lesson_code' => 'identity-provisioning',
                'exam_refs' => "- 5.2.4 Registration, proofing, establishment of identity\n- 5.2.1 Groups and Roles\n- 5.5.3 Role definition and transition",
                'objectives' => "- Establish identity proofing\n- Manage groups and roles\n- Handle role transitions\n- Implement RBAC\n- Ensure identity verification",
            ],
            [
                'code' => 'Account Lifecycle',
                'name' => 'Account Lifecycle Management',
                'lesson_code' => 'identity-provisioning',
                'exam_refs' => "- 5.5.1 Account access review\n- 5.5.2 Provisioning and deprovisioning\n- 5.5.4 Privilege escalation\n- 5.5.5 Service accounts management",
                'objectives' => "- Conduct access reviews\n- Manage provisioning processes\n- Control privilege escalation\n- Secure service accounts\n- Implement lifecycle controls",
            ],

            // Lesson 3: Authentication Strategy
            [
                'code' => 'AAA Framework',
                'name' => 'Authentication, Authorization, and Accounting',
                'lesson_code' => 'authentication-strategy',
                'exam_refs' => '- 5.2.2 Authentication, Authorization and Accounting (AAA)',
                'objectives' => "- Implement AAA framework\n- Deploy multi-factor authentication\n- Enable passwordless authentication\n- Manage authentication policies\n- Monitor authentication events",
            ],
            [
                'code' => 'Identity Strategy Management',
                'name' => 'Identity Strategy and Credential Management',
                'lesson_code' => 'authentication-strategy',
                'exam_refs' => "- 5.2.3 Session management\n- 5.2.6 Credential management systems\n- 5.2.8 Just-In-Time",
                'objectives' => "- Manage user sessions\n- Deploy credential vaults\n- Implement just-in-time access\n- Secure credential storage\n- Control session lifecycle",
            ],

            // Lesson 4: Authentication Systems
            [
                'code' => 'Authentication Implementation',
                'name' => 'Authentication System Implementation',
                'lesson_code' => 'authentication-systems',
                'exam_refs' => '- 5.6 Implement authentication systems',
                'objectives' => "- Deploy authentication protocols\n- Implement biometric systems\n- Configure token-based auth\n- Integrate authentication services\n- Ensure authentication security",
            ],

            // Lesson 5: Authorization Mechanisms
            [
                'code' => 'Access Control Models',
                'name' => 'Access Control Models and Enforcement',
                'lesson_code' => 'authorization-mechanisms',
                'exam_refs' => "- 5.4.1 Role-based access control (RBAC)\n- 5.4.2 Rule based access control\n- 5.4.3 Mandatory access control (MAC)\n- 5.4.4 Discretionary access control (DAC)\n- 5.4.5 Attribute-based access control (ABAC)\n- 5.4.6 Risk based access control\n- 5.4.7 Access policy enforcement",
                'objectives' => "- Implement RBAC systems\n- Deploy rule-based controls\n- Configure MAC policies\n- Manage DAC permissions\n- Apply ABAC frameworks",
            ],

            // Lesson 6: Federation & SSO
            [
                'code' => 'SSO Federation',
                'name' => 'Single Sign-On and Federation',
                'lesson_code' => 'federation-sso',
                'exam_refs' => "- 5.2.7 Single sign-on (SSO)\n- 5.2.5 Federated Identity Management (FIM)\n- 5.3.1 On-premise\n- 5.3.2 Cloud\n- 5.3.3 Hybrid",
                'objectives' => "- Implement SSO solutions\n- Deploy federation protocols\n- Manage on-premise federation\n- Secure cloud federation\n- Integrate hybrid architectures",
            ],
        ];

        $this->createTopics($topics);
    }

    private function createDomain6Topics($lessonIds)
    {
        $topics = [
            // Lesson 1: Assessment & Audit Strategies
            [
                'code' => 'Strategy Design Audit',
                'name' => 'Assessment Strategy Design and Audit Implementation',
                'lesson_code' => 'assessment-audit-strategies',
                'exam_refs' => "- 6.1.1 Design - Internal\n- 6.1.2 Design - External\n- 6.1.3 Design - Third-party\n- 6.1.4 Design - Location\n- 6.5.1 Audit - Internal\n- 6.5.2 Audit - External\n- 6.5.3 Audit - Third-party\n- 6.5.4 Audit - Location",
                'objectives' => "- Design assessment strategies\n- Plan internal audits\n- Coordinate external assessments\n- Manage third-party audits\n- Address location-specific requirements",
            ],

            // Lesson 2: Security Control Testing
            [
                'code' => 'Vulnerability Penetration Testing',
                'name' => 'Vulnerability Assessment and Penetration Testing',
                'lesson_code' => 'security-control-testing',
                'exam_refs' => "- 6.2.1 Vulnerability assessment\n- 6.2.2 Penetration testing\n- 6.2.9 Breach attack simulations",
                'objectives' => "- Conduct vulnerability assessments\n- Perform penetration testing\n- Execute red/blue/purple teams\n- Run breach simulations\n- Analyze attack vectors",
            ],
            [
                'code' => 'Code Application Testing',
                'name' => 'Code Review and Application Testing',
                'lesson_code' => 'security-control-testing',
                'exam_refs' => "- 6.2.5 Code review and testing\n- 6.2.6 Misuse case testing\n- 6.2.7 Coverage analysis\n- 6.2.8 Interface testing",
                'objectives' => "- Perform code reviews\n- Test misuse cases\n- Analyze code coverage\n- Test interfaces and APIs\n- Identify vulnerabilities",
            ],
            [
                'code' => 'Operational Testing Compliance',
                'name' => 'Operational Testing and Compliance Checks',
                'lesson_code' => 'security-control-testing',
                'exam_refs' => "- 6.2.3 Log reviews\n- 6.2.4 Synthetic transactions/benchmarks\n- 6.2.10 Compliance checks",
                'objectives' => "- Review security logs\n- Run synthetic transactions\n- Perform compliance testing\n- Benchmark security controls\n- Validate operational security",
            ],

            // Lesson 3: Data Collection & Analysis
            [
                'code' => 'Security Process Data',
                'name' => 'Security Process Data Collection',
                'lesson_code' => 'data-collection-analysis',
                'exam_refs' => "- 6.3.1 Account management\n- 6.3.2 Management review and approval\n- 6.3.3 Key performance and risk indicators\n- 6.3.4 Backup verification data\n- 6.3.5 Training and awareness\n- 6.3.6 Disaster Recovery and Business Continuity",
                'objectives' => "- Collect account management data\n- Track management approvals\n- Monitor KPIs and KRIs\n- Verify backup integrity\n- Measure training effectiveness",
            ],
            [
                'code' => 'Test Output Analysis',
                'name' => 'Test Output Analysis and Reporting',
                'lesson_code' => 'data-collection-analysis',
                'exam_refs' => "- 6.4.1 Remediation\n- 6.4.2 Exception handling\n- 6.4.3 Ethical disclosure",
                'objectives' => "- Analyze test results\n- Plan remediation activities\n- Handle security exceptions\n- Implement ethical disclosure\n- Generate security reports",
            ],
        ];

        $this->createTopics($topics);
    }

    private function createDomain7Topics($lessonIds)
    {
        $topics = [
            // Lesson 1: Investigations & Forensics
            [
                'code' => 'Digital Investigations',
                'name' => 'Digital Forensics and Investigations',
                'lesson_code' => 'investigations-forensics',
                'exam_refs' => "- 7.1.1 Evidence collection and handling\n- 7.1.2 Reporting and documentation\n- 7.1.3 Investigative techniques\n- 7.1.4 Digital forensics tools, tactics, and procedures\n- 7.1.5 Artifacts",
                'objectives' => "- Collect digital evidence\n- Maintain chain of custody\n- Apply forensic techniques\n- Use forensic tools\n- Analyze digital artifacts",
            ],

            // Lesson 2: Monitoring & Detection
            [
                'code' => 'Threat Detection Prevention',
                'name' => 'Threat Detection and Prevention Systems',
                'lesson_code' => 'monitoring-detection',
                'exam_refs' => "- 7.2.1 Intrusion detection and prevention\n- 7.7.1 Firewalls\n- 7.7.2 IDS and IPS\n- 7.7.3 Whitelisting/blacklisting\n- 7.7.5 Sandboxing\n- 7.7.6 Honeypots/honeynets\n- 7.7.7 Anti-malware\n- 7.7.8 Machine learning and AI based tools\n- 7.7.4 Third-party provided security services",
                'objectives' => "- Deploy IDS/IPS systems\n- Configure firewalls\n- Implement whitelisting\n- Use sandboxing techniques\n- Deploy deception technologies",
            ],
            [
                'code' => 'Data Collection Analysis',
                'name' => 'Security Data Collection and Analysis',
                'lesson_code' => 'monitoring-detection',
                'exam_refs' => "- 7.2.5 Log management\n- 7.2.2 Security Information and Event Management (SIEM)\n- 7.2.7 User and Entity Behavior Analytics (UEBA)\n- 7.2.6 Threat intelligence\n- 7.2.4 Egress monitoring\n- 7.2.3 Continuous monitoring and tuning",
                'objectives' => "- Manage security logs\n- Deploy SIEM solutions\n- Implement UEBA\n- Utilize threat intelligence\n- Monitor data exfiltration",
            ],

            // Lesson 3: Operations Management
            [
                'code' => 'Management Processes',
                'name' => 'Security Operations Management Processes',
                'lesson_code' => 'operations-management',
                'exam_refs' => "- 7.3 Perform Configuration Management\n- 7.8 Implement and support patch and vulnerability management\n- 7.9 Understand and participate in change management processes",
                'objectives' => "- Implement configuration management\n- Manage patches and vulnerabilities\n- Follow change management\n- Automate operations\n- Maintain baselines",
            ],
            [
                'code' => 'Operations Resource Protection',
                'name' => 'Operational Security and Resource Protection',
                'lesson_code' => 'operations-management',
                'exam_refs' => "- 7.4.1 Need-to-know/least privilege\n- 7.4.2 Separation of Duties\n- 7.4.3 Privileged account management\n- 7.4.4 Job rotation\n- 7.4.5 Service-level agreements\n- 7.5.1 Media management\n- 7.5.2 Media protection techniques\n- 7.5.3 Data at rest/data in transit",
                'objectives' => "- Apply least privilege\n- Implement separation of duties\n- Manage privileged accounts\n- Rotate job responsibilities\n- Protect media and data",
            ],

            // Lesson 4: Incident Management
            [
                'code' => 'Incident Response',
                'name' => 'Incident Response Lifecycle',
                'lesson_code' => 'incident-management',
                'exam_refs' => "- 7.6.1 Detection\n- 7.6.2 Response\n- 7.6.3 Mitigation\n- 7.6.4 Reporting\n- 7.6.5 Recovery\n- 7.6.6 Remediation\n- 7.6.7 Lessons learned",
                'objectives' => "- Detect security incidents\n- Execute response procedures\n- Mitigate incident impact\n- Report to stakeholders\n- Recover operations",
            ],

            // Lesson 5: Business Continuity
            [
                'code' => 'Recovery Strategies',
                'name' => 'Business Continuity Recovery Strategies',
                'lesson_code' => 'business-continuity',
                'exam_refs' => "- 7.10.1 Backup storage strategies\n- 7.10.2 Recovery site strategies\n- 7.10.3 Multiple processing sites\n- 7.10.4 System resilience, HA, QoS, and fault tolerance",
                'objectives' => "- Design backup strategies\n- Select recovery sites\n- Implement high availability\n- Ensure fault tolerance\n- Maintain system resilience",
            ],
            [
                'code' => 'Disaster Recovery',
                'name' => 'Disaster Recovery Processes',
                'lesson_code' => 'business-continuity',
                'exam_refs' => "- 7.11.1 Response\n- 7.11.2 Personnel\n- 7.11.3 Communications\n- 7.11.4 Assessment\n- 7.11.5 Restoration\n- 7.11.6 Training and awareness\n- 7.11.7 Lessons learned",
                'objectives' => "- Execute DR response\n- Manage DR personnel\n- Maintain communications\n- Assess damage\n- Restore operations",
            ],
            [
                'code' => 'BCDR Planning Testing',
                'name' => 'BC/DR Planning and Testing',
                'lesson_code' => 'business-continuity',
                'exam_refs' => "- 7.13 Participate in Business Continuity planning\n- 7.12.1 Read-through/tabletop\n- 7.12.2 Walkthrough\n- 7.12.3 Simulation\n- 7.12.4 Parallel\n- 7.12.5 Full interruption\n- 7.12.6 Communications",
                'objectives' => "- Develop BC/DR plans\n- Conduct tabletop exercises\n- Run simulations\n- Test recovery procedures\n- Validate communications",
            ],

            // Lesson 6: Physical & Personnel Security
            [
                'code' => 'Physical Security',
                'name' => 'Physical Security Controls',
                'lesson_code' => 'physical-personnel-security',
                'exam_refs' => "- 7.14.1 Perimeter security controls\n- 7.14.2 Internal security controls",
                'objectives' => "- Implement perimeter security\n- Deploy internal controls\n- Monitor physical access\n- Secure facilities\n- Integrate physical/logical security",
            ],
            [
                'code' => 'Personnel Safety',
                'name' => 'Personnel Safety and Security',
                'lesson_code' => 'physical-personnel-security',
                'exam_refs' => "- 7.15.1 Travel\n- 7.15.2 Security training and awareness\n- 7.15.3 Emergency management\n- 7.15.4 Duress",
                'objectives' => "- Ensure travel security\n- Deliver security training\n- Manage emergencies\n- Handle duress situations\n- Protect personnel safety",
            ],
        ];

        $this->createTopics($topics);
    }

    private function createDomain8Topics($lessonIds)
    {
        $topics = [
            // Lesson 1: Secure SDLC
            [
                'code' => 'SDLC Security Integration',
                'name' => 'Security Integration in SDLC',
                'lesson_code' => 'secure-sdlc',
                'exam_refs' => "- 8.1.1 Development methodologies\n- 8.1.2 Maturity models\n- 8.1.3 Operation and maintenance\n- 8.1.4 Change management\n- 8.1.5 Integrated Product Team",
                'objectives' => "- Integrate security in Agile/DevOps\n- Apply maturity models\n- Secure operations phase\n- Manage secure changes\n- Coordinate security teams",
            ],

            // Lesson 2: Development Environment
            [
                'code' => 'Development Environment Security',
                'name' => 'Secure Development Environment',
                'lesson_code' => 'development-environment',
                'exam_refs' => "- 8.2.1 Programming languages\n- 8.2.2 Libraries\n- 8.2.3 Tool sets\n- 8.2.4 Integrated Development Environment\n- 8.2.5 Runtime\n- 8.2.6 CI/CD\n- 8.2.7 Software configuration management\n- 8.2.8 Code repositories",
                'objectives' => "- Secure programming languages\n- Manage library vulnerabilities\n- Protect development tools\n- Secure CI/CD pipelines\n- Control code repositories",
            ],

            // Lesson 3: Security Assurance
            [
                'code' => 'Secure Coding Vulnerabilities',
                'name' => 'Secure Coding and Vulnerability Management',
                'lesson_code' => 'security-assurance',
                'exam_refs' => "- 8.5.1 Security weaknesses and vulnerabilities at the source-code level\n- 8.5.2 Security of application programming interfaces\n- 8.5.3 Secure coding practices\n- 8.5.4 Software-defined security",
                'objectives' => "- Identify code vulnerabilities\n- Secure APIs\n- Apply secure coding standards\n- Implement software-defined security\n- Prevent common weaknesses",
            ],
            [
                'code' => 'Security Effectiveness Assessment',
                'name' => 'Security Assessment and Testing',
                'lesson_code' => 'security-assurance',
                'exam_refs' => "- 8.3.1 Auditing and logging of changes\n- 8.3.2 Risk analysis and mitigation\n- 8.2.9 Application security testing",
                'objectives' => "- Audit code changes\n- Analyze security risks\n- Perform SAST/DAST\n- Conduct IAST testing\n- Implement SCA",
            ],
            [
                'code' => 'Acquired Software Security',
                'name' => 'Third-Party and Acquired Software Security',
                'lesson_code' => 'security-assurance',
                'exam_refs' => "- 8.4.1 Commercial-off-the-shelf (COTS)\n- 8.4.2 Open source\n- 8.4.3 Third-party\n- 8.4.4 Managed services\n- 8.4.5 Cloud services",
                'objectives' => "- Assess COTS security\n- Manage open source risks\n- Evaluate third-party software\n- Secure managed services\n- Validate cloud services",
            ],
        ];

        $this->createTopics($topics);
    }

    private function createTopics($topics)
    {
        $sortOrder = 1;
        foreach ($topics as $topic) {
            $lessonId = $this->lessonIds[$topic['lesson_code']] ?? null;

            if (! $lessonId) {
                $this->command->warn("  ! Lesson not found for topic: {$topic['code']}");

                continue;
            }

            // Resolve domain_id from the lesson (zziippee stores domain_id directly on topics)
            $domainId = DB::table('lessons')->where('id', $lessonId)->value('domain_id');

            if (! $domainId) {
                $this->command->warn("  ! domain_id not found for lesson_id: {$lessonId}");

                continue;
            }

            // Check if topic exists
            $existingTopic = DB::table('topics')
                ->where('code', $topic['code'])
                ->first();

            if ($existingTopic) {
                DB::table('topics')
                    ->where('id', $existingTopic->id)
                    ->update([
                        'domain_id' => $domainId,
                        'lesson_id' => $lessonId,
                        'name' => $topic['name'],
                        'slug' => Str::slug($topic['code']),
                        'exam_refs' => $topic['exam_refs'] ?? null,
                        'objectives' => $topic['objectives'] ?? null,
                        'order' => $sortOrder++,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('topics')->insertGetId([
                    'domain_id' => $domainId,
                    'lesson_id' => $lessonId,
                    'code' => $topic['code'],
                    'name' => $topic['name'],
                    'slug' => Str::slug($topic['code']),
                    'exam_refs' => $topic['exam_refs'] ?? null,
                    'objectives' => $topic['objectives'] ?? null,
                    'order' => $sortOrder++,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->command->info('  ✓ Processed '.count($topics).' topics');
    }
}
