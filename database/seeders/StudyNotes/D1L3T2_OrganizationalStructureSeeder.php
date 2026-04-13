<?php

namespace Database\Seeders\StudyNotes;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L3T2_OrganizationalStructureSeeder extends Seeder
{
    /**
     * Domain 1, Lesson 3, Topic 2: Organizational Processes and Security Governance
     * Study Notes Seeder
     *
     * This seeder creates study notes for understanding organizational processes
     * such as acquisitions, divestitures, and governance committees and their
     * impact on security governance and risk management.
     */
    public function run(): void
    {
        $this->command->info('Seeding study notes for Governance Alignment: Security Governance and Business Strategy...');

        // Find the topic for D1L2T1 (new structure)
        $topic = DB::table('topics')->where('code', 'Security Business Alignment')->first();

        if (! $topic) {
            $this->command->error('❌ Topic Security Business Alignment not found. Please run CISSPSeeder first.');

            return;
        }

        $timestamp = Carbon::now();

        // Create the main study note
        $studyNoteData = [
            'studynoteable_type' => 'App\\Models\\Topic',
            'studynoteable_id' => $topic->id,
            'title' => 'Organizational Processes and Security Governance',
            'content' => json_encode([
                'title' => 'Organizational Processes and Security Governance',
                'description' => 'Understanding how organizational processes such as acquisitions, divestitures, and governance committees impact security governance and risk management',
                'learning_objectives' => [
                    'Define organizational governance and its relationship to security',
                    'Analyze security implications of acquisitions, mergers, and divestitures',
                    'Evaluate the role of governance committees in security decision-making',
                    'Assess due diligence requirements for organizational changes',
                    'Apply security governance principles to organizational transformations',
                ],
                'sections' => [
                    'introduction',
                    'governance_committees',
                    'acquisitions_mergers',
                    'divestitures',
                    'third_party_security',
                    'governance_best_practices',
                    'summary',
                ],
            ]),
            'is_active' => true,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ];

        // Upsert the study note
        $existingStudyNote = DB::table('study_notes')
            ->where('studynoteable_type', 'App\\Models\\Topic')
            ->where('studynoteable_id', $topic->id)
            ->first();

        if ($existingStudyNote) {
            DB::table('study_notes')
                ->where('study_note_id', $existingStudyNote->study_note_id)
                ->update([
                    'title' => $studyNoteData['title'],
                    'content' => $studyNoteData['content'],
                    'updated_at' => $timestamp,
                ]);
            $studyNoteId = $existingStudyNote->study_note_id;
            $this->command->info('↻ Updated existing study note for D1L3T2');
        } else {
            $studyNoteId = DB::table('study_notes')->insertGetId($studyNoteData, 'study_note_id');
            $this->command->info('✓ Created new study note for D1L3T2');
        }

        // Create study note blocks for different sections
        $this->createStudyNoteBlocks($studyNoteId, $topic->id, $timestamp);

        $this->command->info('✓ Successfully seeded study notes for D1L3T2: Organizational Processes and Security Governance');
    }

    private function createStudyNoteBlocks($studyNoteId, $topicId, $timestamp)
    {
        $blocks = [
            // Introduction Block
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Organizational Governance and Security\n\n### Learning Objectives\n\nBy the end of this topic, you will be able to:\n\n🎯 **Learning Goals:**\n- **Define** organizational governance and its relationship to security\n- **Analyze** security implications of acquisitions, mergers, and divestitures\n- **Evaluate** the role of governance committees in security decision-making\n- **Assess** due diligence requirements for organizational changes\n- **Apply** security governance principles to organizational transformations\n\n---\n\n**Definition**: Governance is the process of running an organization - defining how decisions are made, by whom, and how they are implemented throughout the organization.\n\n### Why Governance Matters for Security\n\n🏢 **Organizational Impact**: Governance varies significantly by organization:\n- **Small Private Business**: Simplistic process with owner making all decisions\n- **Large Corporation**: Complex decision-making involving board of directors, stakeholders, regulations, and legislative requirements\n- **Nonprofit Organizations**: Often required to have governance committees\n\n### The Security-Governance Connection\n\n#### 🎯 **Bidirectional Relationship**\n- **Security supports business goals**: Security decisions must enhance and support business objectives\n- **Business decisions affect security**: Organizational changes create security implications\n- **Governance defines security authority**: Who makes security decisions and how they're implemented\n\n#### 📋 **Governance Determinants**\n- **Organizational structure**: Hierarchy and reporting relationships\n- **Goals and objectives**: Business mission and strategic direction\n- **Nature and industry**: Specific business type and sector requirements\n- **Jurisdictional requirements**: Laws and regulations in operating locations\n\n### Legal and Regulatory Framework\n\n#### ⚖️ **Compliance Requirements**\n**Governance processes are often defined by:**\n- Laws and regulations in operating jurisdictions\n- Industry-specific standards and requirements\n- Jurisdictions where organization has interests or assets\n- Requirements from business partnerships and relationships\n\n**These requirements can impose stringent standards for:**\n- Internal operations and oversight (\"minding one's own business\")\n- How governance itself is carried out, monitored, and managed\n- Information security functions related to inside information misuse\n- Privacy and data protection requirements\n- Safety and operational security measures",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Beginner Quiz Block
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'question' => 'What is the primary purpose of organizational governance?',
                    'options' => [
                        'To maximize profits and reduce operational costs',
                        'To define how decisions are made, by whom, and how they are implemented',
                        'To ensure compliance with all industry regulations',
                        'To manage day-to-day operational activities',
                    ],
                    'correct_options' => ['To define how decisions are made, by whom, and how they are implemented'],
                    'justifications' => [
                        'Wrong! While profitability is important, governance is about decision-making frameworks, not just financial goals.',
                        'Correct! Governance is the process that defines how decisions are made, by whom, and how they are implemented throughout the organization. It establishes the framework for organizational decision-making and authority.',
                        'Wrong! Compliance is an outcome of good governance, but governance encompasses broader decision-making frameworks beyond just regulatory compliance.',
                        'Wrong! Day-to-day operations are managed through operational processes, while governance provides the framework for strategic decision-making.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Governance Committees Block
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Governance Committees in Security\n\n### Purpose and Function\n\n#### 🏛️ **Decision-Making Structure**\n**Governance committees determine:**\n- How decisions are made within the organization\n- Who has authority to make different types of decisions\n- What processes must be followed for various decision categories\n- How decisions are implemented and monitored\n\n#### 📊 **Committee Responsibilities**\n**For Nonprofit Organizations (Required):**\n- Recruit and select board members\n- Determine whether the board is performing optimally\n- Assess individual member performance\n- Establish governance policies and procedures\n\n**For Corporate Organizations (Best Practice):**\n- Establish decision-making frameworks\n- Define authority levels and delegation\n- Monitor governance effectiveness\n- Ensure compliance with regulations\n\n### Security Governance Committee Functions\n\n#### 🛡️ **Security Decision Authority**\n- **Policy Approval**: Final authority on security policies and standards\n- **Resource Allocation**: Determining security budgets and staffing\n- **Risk Acceptance**: Making decisions about acceptable risk levels\n- **Incident Oversight**: Providing leadership during major security events\n\n#### 🔄 **Ongoing Responsibilities**\n- **Performance Monitoring**: Regular assessment of security program effectiveness\n- **Compliance Oversight**: Ensuring adherence to security requirements\n- **Strategic Alignment**: Maintaining alignment between security and business objectives\n- **Change Approval**: Authorizing significant security program changes",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Acquisitions and Mergers Block
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Security Implications of Acquisitions and Mergers\n\n### Acquisition Security Challenges\n\n#### 🏢 **Inherent Risks**\n**When an organization acquires another business unit:**\n- **Regulatory Expansion**: New laws and regulations from acquired business may affect parent company\n- **Policy Conflicts**: Current policies and practices may differ and need merging\n- **Security Vulnerabilities**: New vulnerabilities may be introduced to corporate network\n- **Legacy System Issues**: Inherited systems may lack proper security controls\n\n#### ⚠️ **Common Acquisition Problems**\n- **Inadequate Due Diligence**: Insufficient security assessment before acquisition\n- **Legacy Security Debt**: Acquired organizations often lack effective information security\n- **Configuration Management Issues**: Poor systems configuration in acquired entities\n- **Risk Assessment Gaps**: Decisions made without detailed security risk evaluation\n\n### Real-World Case Study: Marriott-Starwood\n\n#### 📊 **The Incident**\n**2018-2020 Marriott Data Breaches:**\n- **Scope**: Hundreds of millions of customer records compromised\n- **Data Types**: Credit card numbers, passport numbers, personal data\n- **Root Cause**: Starwood reservation system compromised in 2014\n- **Acquisition**: Marriott acquired Starwood in 2016, inheriting the breach\n\n#### 🎯 **Key Lessons Learned**\n- **Due Diligence Failure**: Marriott didn't perform proper information security assessment\n- **Inherited Risk**: Security vulnerabilities transfer with acquisitions\n- **Reputation Impact**: Acquiring company bears responsibility for inherited problems\n- **Compliance Exposure**: New regulatory requirements may apply retroactively",
                ]),
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Divestitures Block
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Security Considerations in Divestitures\n\n### Divestiture Definition and Scope\n\n#### 📤 **What is Divestiture?**\n**When an organization decides to:**\n- Sell off a subsidiary or business unit\n- Cede operations for a business process\n- Spin off part of the organization\n- Discontinue certain business lines\n\n#### 🔍 **Critical Security Assessment**\n**Key questions to address:**\n- What property exists and requires security control?\n- What data is included in the divestiture?\n- What systems and infrastructure are being transferred?\n- What security obligations transfer with the assets?\n\n### Data and Asset Security\n\n#### 💾 **Data Handling Requirements**\n**Data Assessment:**\n- **Data Classification**: Identify all data types and sensitivity levels\n- **Data Location**: Map where data resides across systems and storage\n- **Data Dependencies**: Understand data relationships and dependencies\n- **Retention Requirements**: Determine what data must be retained vs. transferred\n\n**Data Sanitization:**\n- **Media Removal**: Physical removal of storage devices\n- **Media Destruction**: Secure destruction when sanitization insufficient\n- **Data Remnant Prevention**: Ensuring no recoverable data remains\n- **Verification**: Confirming successful data removal\n\n### Personnel Security in Divestitures\n\n#### 📋 **Exit Interview Components**\n**Security Debriefing Process:**\n- **Nondisclosure Agreement Review**: Confirming ongoing confidentiality obligations\n- **Proprietary Information**: Ensuring understanding of information protection requirements\n- **System Access**: Verifying all access has been properly terminated\n- **Physical Assets**: Accounting for all company property and materials\n- **Continuing Obligations**: Reviewing any binding contracts that survive employment",
                ]),
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'sort_order' => 5,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Third-Party Security Block
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Third-Party Security in Organizational Processes\n\n### Acquisition Security Assessment\n\n#### 🔍 **Vendor Security Evaluation**\n**Acquisitions don't relate exclusively to hardware and software:**\n- **Outsourcing arrangements**: External service providers\n- **Supplier contracts**: Hardware and software vendors\n- **Consultant engagements**: Professional services\n- **Cloud service providers**: SaaS, PaaS, IaaS solutions\n\n#### 📊 **Third-Party Assessment Methods**\n\n**1. On-Site Assessment**\n- **Personnel Interviews**: Direct discussion with key security staff\n- **Facility Tours**: Physical security and operational observation\n- **Process Observation**: Witnessing actual operating procedures\n- **Documentation Review**: Examining policies and procedures on-site\n\n**2. Document Exchange and Review**\n- **Assessment Methodologies**: How they evaluate security\n- **Review Processes**: Formal procedures for security analysis\n- **Exchange Mechanisms**: Secure methods for sharing sensitive information\n- **Quality Assurance**: Validation of assessment accuracy and completeness\n\n**3. Process/Policy Review**\n- **Security Policies**: Comprehensive policy documentation\n- **Procedures and Processes**: Detailed operational procedures\n- **Incident Documentation**: Historical security incidents and responses\n- **Compliance Evidence**: Proof of regulatory and standard compliance\n\n**4. Third-Party Audit**\n- **Independent Auditors**: AICPA-defined independent assessment\n- **SOC Reports**: System and Organization Controls documentation\n- **Unbiased Review**: Objective evaluation of security infrastructure\n- **Standardized Assessment**: Consistent evaluation criteria",
                ]),
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'sort_order' => 6,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Checkpoint Block
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'question' => 'What is the primary lesson learned from the Marriott-Starwood data breach case regarding acquisitions?',
                    'options' => [
                        'Cloud systems are inherently less secure than on-premises',
                        'Hotel reservation systems should not store sensitive data',
                        'Proper security due diligence is essential before acquisitions',
                        'Data breaches are inevitable in large organizations',
                    ],
                    'correct_options' => ['Proper security due diligence is essential before acquisitions'],
                    'justifications' => [
                        'Wrong! The issue wasn\'t cloud vs on-premises technology, but inadequate security assessment during the acquisition process.',
                        'Wrong! Hotel systems legitimately need to store customer data for reservations - the issue was security protection, not data storage.',
                        'Correct! The Marriott case demonstrated the importance of proper security due diligence, as they inherited a compromised system from Starwood without adequate security assessment during acquisition.',
                        'Wrong! Data breaches are not inevitable - they can be prevented through proper security practices and due diligence.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'sort_order' => 7,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Governance Best Practices Block
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Implementing Effective Security Governance\n\n### Organizational Change Management\n\n#### 🔄 **Change Control Integration**\n**Security governance must address:**\n- **Change Management Processes**: How organizational changes are evaluated and approved\n- **Security Impact Assessment**: Evaluating security implications of proposed changes\n- **Risk Assessment Integration**: Including security risks in change decisions\n- **Stakeholder Communication**: Ensuring security concerns reach decision-makers\n\n#### 📊 **Data Classification Integration**\n**Governance and Data Protection:**\n- **Classification Standards**: Establishing organization-wide data classification\n- **Handling Requirements**: Defining protection requirements for each classification\n- **Access Controls**: Implementing appropriate access based on classification\n- **Lifecycle Management**: Managing data security throughout its lifecycle\n\n### Stakeholder Management\n\n#### 👥 **Key Stakeholders**\n**Internal Stakeholders:**\n- **Executive Leadership**: C-suite and senior management\n- **Board of Directors**: Governance oversight and strategic direction\n- **Business Unit Leaders**: Operational decision-makers\n- **IT Leadership**: Technology strategy and implementation\n- **Security Team**: Security expertise and operational knowledge\n\n**External Stakeholders:**\n- **Regulators**: Compliance and oversight authorities\n- **Investors**: Financial stakeholders and risk concerns\n- **Customers**: Service quality and data protection expectations\n- **Partners**: Joint venture and collaboration security requirements",
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 8,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Summary Block
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Summary: Organizational Processes and Security Governance\n\n### Key Takeaways\n\n#### 🎯 **Critical Success Factors**\n\n**1. Governance-Security Integration**\n- Organizational governance defines how security decisions are made and implemented\n- Security must support business goals while business decisions affect security\n- Governance committees provide essential oversight and decision-making authority\n\n**2. Due Diligence in Organizational Changes**\n- Acquisitions and mergers require comprehensive security assessment\n- Inadequate due diligence can lead to inherited vulnerabilities and compliance issues\n- The Marriott-Starwood case demonstrates the long-term impact of poor security assessment\n\n**3. Divestiture Security Management**\n- Asset and data sanitization are critical during divestitures\n- Exit interviews and personnel transitions require careful security management\n- Media destruction is preferred over sanitization for sensitive data\n\n**4. Third-Party Security Excellence**\n- Vendor security assessment must be comprehensive and ongoing\n- Multiple assessment methods provide different perspectives on security posture\n- Service level agreements must include specific security requirements\n\n#### 📋 **Organizational Process Security Matrix**\n\n| Process Type | Primary Security Concerns | Key Controls |\n|--------------|---------------------------|-------------|\n| **Acquisitions** | Inherited vulnerabilities, regulatory expansion | Due diligence, security assessment, integration planning |\n| **Mergers** | Policy conflicts, system integration | Governance alignment, harmonized security standards |\n| **Divestitures** | Data leakage, asset sanitization | Exit interviews, media destruction, access termination |\n| **Third-Party Relationships** | Vendor security, ongoing monitoring | Assessment methods, SLAs, continuous monitoring |\n\n#### 🔄 **Continuous Improvement Principles**\n\n**Governance Maturity Development:**\n- Regular assessment of governance effectiveness\n- Stakeholder feedback integration\n- Process optimization based on lessons learned\n- Technology enhancement for governance efficiency\n\n**Risk Management Integration:**\n- Security risk consideration in all organizational decisions\n- Comprehensive impact assessment for major changes\n- Proactive identification and mitigation of emerging risks\n- Balanced approach considering security, business, and compliance requirements\n\n### Final Principles\n\n🏗️ **Governance Foundation**: Effective security governance requires clear decision-making processes and authority structures\n\n🔍 **Due Diligence Imperative**: Thorough security assessment is essential for all organizational changes and third-party relationships\n\n📊 **Continuous Monitoring**: Ongoing assessment and improvement of governance processes ensures long-term effectiveness\n\n⚖️ **Stakeholder Balance**: Successful governance balances the needs and requirements of all relevant stakeholders",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 9,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ];

        // Delete existing blocks for this study note
        DB::table('study_note_blocks')->where('study_note_id', $studyNoteId)->delete();

        // Insert new blocks
        foreach ($blocks as $block) {
            DB::table('study_note_blocks')->insert($block);
        }

        $this->command->info('✓ Created '.count($blocks).' study note blocks for D1L3T2');
    }
}
