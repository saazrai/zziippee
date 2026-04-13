<?php

namespace Database\Seeders\StudyNotes;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L3T3_PolicyDevelopmentSeeder extends Seeder
{
    /**
     * Domain 1, Lesson 3, Topic 3: Organizational Roles and Responsibilities
     * Study Notes Seeder
     *
     * This seeder creates study notes for understanding organizational hierarchy,
     * roles, and responsibilities that impact security governance implementation
     * and effectiveness.
     */
    public function run(): void
    {
        $this->command->info('Seeding study notes for Organizational Structure: Organizational Security Structure and Frameworks...');

        // Find the topic for D1L2T2 (new structure)
        $topic = DB::table('topics')->where('code', 'Policy Development')->first();

        if (! $topic) {
            $this->command->error('❌ Topic Policy Development not found. Please run CISSPSeeder first.');

            return;
        }

        $timestamp = Carbon::now();

        // Create the main study note
        $studyNoteData = [
            'studynoteable_type' => 'App\\Models\\Topic',
            'studynoteable_id' => $topic->id,
            'title' => 'Organizational Roles and Responsibilities',
            'content' => json_encode([
                'title' => 'Organizational Roles and Responsibilities',
                'description' => 'Understanding the hierarchy, roles, and responsibilities within organizations that impact security governance implementation and effectiveness',
                'learning_objectives' => [
                    'Identify key organizational roles and their security responsibilities',
                    'Understand the importance of reporting structures in security governance',
                    'Analyze the relationship between different organizational roles',
                    'Evaluate the effectiveness of different organizational structures for security',
                ],
                'sections' => [
                    'introduction',
                    'senior_management',
                    'security_manager',
                    'configuration_management',
                    'security_personnel',
                    'it_administrators',
                    'end_users',
                    'organizational_structure_analysis',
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
            $this->command->info('↻ Updated existing study note for D1L3T3');
        } else {
            $studyNoteId = DB::table('study_notes')->insertGetId($studyNoteData, 'study_note_id');
            $this->command->info('✓ Created new study note for D1L3T3');
        }

        // Create study note blocks for different sections
        $this->createStudyNoteBlocks($studyNoteId, $topic->id, $timestamp);

        $this->command->info('✓ Successfully seeded study notes for D1L3T3: Organizational Roles and Responsibilities');
    }

    private function createStudyNoteBlocks($studyNoteId, $topicId, $timestamp)
    {
        $blocks = [
            // Introduction Block
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Organizational Roles and Responsibilities\n\nAn organization's hierarchy is often determined by the goals of the organization or the industry in which it operates. This structure can significantly impact how security governance is created and implemented, or even how security functions are performed.\n\nEvery organization has its own unique structure, and while it's impossible to include all possible structures, understanding the key roles pertaining to security encountered in many organizations is essential for effective security governance.\n\n### Why Organizational Structure Matters for Security\n\n🏗️ **Structure Impact**: The way an organization is structured directly affects:\n- Security decision-making authority\n- Resource allocation for security initiatives\n- Communication flow for security matters\n- Implementation effectiveness of security policies\n- Response time to security incidents\n\n### Key Principle: Reporting Hierarchy Importance\n\n📊 **Authority Indicator**: The reporting structure of security roles serves as a direct indicator of how much importance an organization places on security. Higher reporting levels typically translate to:\n- Greater decision-making authority\n- Better resource allocation\n- Faster incident response\n- More effective policy implementation",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Senior Management Block
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Senior Management Roles\n\n**Definition**: The upper strata of the organization - the officers and executives who have the authority to dictate policy and obligate the organization.\n\n### Key Senior Management Roles\n\n#### 👔 Executive Leadership\n- **President/CEO (Chief Executive Officer)**: Ultimate organizational authority\n- **COO (Chief Operating Officer)**: Day-to-day operations oversight\n- **CIO (Chief Information Officer)**: Information technology strategy\n- **CSO (Chief Security Officer)**: Dedicated security leadership\n- **CFO (Chief Financial Officer)**: Financial oversight and budgeting\n\n### Critical Characteristics\n\n#### 📋 **Authority and Accountability**\n- **Policy Authority**: Power to create binding organizational policies\n- **Resource Control**: Authority to allocate budgets and personnel\n- **Legal Responsibility**: Direct legal or financial responsibilities according to statute or regulation\n- **Strategic Direction**: Ability to set organizational priorities and direction\n\n#### 🎯 **Security Governance Role**\n- **Policy Approval**: Final authority on security policies and procedures\n- **Resource Allocation**: Determining security budgets and staffing levels\n- **Risk Acceptance**: Making decisions about acceptable risk levels\n- **Incident Oversight**: Providing leadership during major security incidents",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Security Manager Block
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Security Manager/Security Officer/Security Director\n\n**Definition**: Often the senior security person within an organization, responsible for overall security program management and coordination.\n\n### The Critical Importance of Reporting Structure\n\n#### 📈 **High-Impact Reporting**\n**Security manager reporting directly to CEO:**\n- ✅ Demonstrates high organizational security priority\n- ✅ Provides direct access to executive decision-making\n- ✅ Enables rapid response to security issues\n- ✅ Ensures adequate resource allocation\n\n#### 📉 **Low-Impact Reporting**\n**Security manager reporting through multiple layers:**\n- ❌ Suggests security is not a strategic priority\n- ❌ Creates communication delays\n- ❌ Reduces decision-making authority\n- ❌ May limit resource availability\n\n### Core Responsibilities\n\n#### 🎯 **Strategic Functions**\n- **Advisory Role**: Advising senior management on security matters\n- **Policy Development**: Assisting in drafting security policies and procedures\n- **Strategic Planning**: Developing long-term security strategies\n- **Risk Management**: Identifying and managing organizational security risks\n\n### Industry Best Practice: Independence from IT\n\n#### ⚠️ **Conflict of Interest Prevention**\n**Why security should NOT report to IT:**\n- **Independence**: Security needs to provide objective oversight of IT operations\n- **Conflicting Priorities**: IT may prioritize functionality over security\n- **Audit Requirements**: Security must be able to audit IT practices independently\n- **Resource Competition**: Prevents conflicts over budget and personnel allocation",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Configuration Management Block
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Configuration Management Board (CMB)\n\n**Also Known As**: Configuration Control Board (CCB)\n\n### Dual Process Structure\n\nThe configuration management process involves two distinct but related steps:\n\n#### 🎯 **Management Phase**\n- **What**: Deciding what changes to make\n- **Why**: Understanding the business justification\n- **When**: Determining timing and scheduling\n- **Decision-Making**: Strategic planning and approval\n\n#### 🔧 **Control Phase**\n- **Implementation**: Taking steps to implement changes correctly\n- **Execution**: Carrying out the approved changes\n- **Verification**: Ensuring changes are implemented as planned\n- **Documentation**: Recording what was actually done\n\n### Security's Role in Configuration Management\n\n#### 🛡️ **Security Participation**\n- **Risk Assessment**: Evaluating security implications of changes\n- **Policy Compliance**: Ensuring changes meet security requirements\n- **Approval Authority**: Providing security sign-off for changes\n- **Monitoring**: Overseeing implementation for security compliance",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Security Personnel Block
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Security Personnel\n\n**Definition**: The security professionals within the organization who perform day-to-day security processes and activities.\n\n### Types of Security Personnel\n\n#### 🔐 **IT Security Professionals**\n- **Security Analysts**: Monitor, investigate, and respond to security events\n- **Security Administrators**: Configure and maintain security systems\n- **Incident Responders**: Specialized in handling security incidents\n- **Security Architects**: Design security solutions and systems\n\n#### 🏢 **Non-IT Security Disciplines**\n- **Physical Security**: Protecting physical assets and facilities\n- **Personnel Security**: Background investigations and access control\n- **Information Security**: Protecting information assets\n- **Operational Security**: Securing business operations and processes\n\n### Core Responsibilities\n\n#### 🎯 **Primary Functions**\n- **Process Execution**: Performing established security processes\n- **Activity Implementation**: Carrying out security activities and procedures\n- **Monitoring**: Continuous monitoring of security systems and events\n- **Documentation**: Maintaining security records and reports",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'sort_order' => 5,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // IT Administrators Block
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## IT Administrators and Technicians\n\n**Definition**: IT personnel who have security duties as part of their broader technical responsibilities.\n\n### Role Categories\n\n#### 💻 **System Administrators**\n- **Server Management**: Secure configuration and maintenance of servers\n- **Operating Systems**: Implementing security controls in OS environments\n- **Access Control**: Managing user accounts and permissions\n- **Patch Management**: Applying security updates and patches\n\n#### 🌐 **Network Administrators/Engineers**\n- **Network Security**: Configuring firewalls, VPNs, and network controls\n- **Traffic Monitoring**: Monitoring network traffic for anomalies\n- **Infrastructure Security**: Securing network infrastructure components\n- **Incident Detection**: Identifying potential network-based threats\n\n### Security Responsibilities\n\n#### 🔧 **Technical Implementation**\n- **Secure Configuration**: Implementing security baselines and standards\n- **Security Controls**: Deploying and maintaining technical security controls\n- **Monitoring**: Watching for signs of security issues in their areas\n- **Documentation**: Maintaining records of security-related activities",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'sort_order' => 6,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // End Users Block
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## End Users\n\n**Definition**: Employees, contractors, and other personnel who operate within the IT environment on a regular basis.\n\n### Security Responsibilities\n\n#### 📋 **Primary Obligations**\nWhile users don't have specific security duties per se, they are required to:\n- **Secure Operation**: Operate systems in a secure fashion\n- **Policy Compliance**: Follow organizational security policies and procedures\n- **Incident Reporting**: Report potential security incidents and suspicious activities\n- **Training Participation**: Complete required security awareness training\n\n#### 📝 **Formal Agreements**\n**Why Formal Agreements Matter:**\n- ✅ **Clear Expectations**: Users understand their security responsibilities\n- ✅ **Legal Foundation**: Provides basis for enforcement actions\n- ✅ **Accountability**: Creates personal accountability for security compliance\n- ✅ **Risk Reduction**: Reduces organizational risk through user commitment\n\n### Security Detection Role\n\n#### 👀 **Human Intrusion Detection**\nUsers can serve as a \"rudimentary form of intrusion detection\" through:\n\n**What Users Can Detect:**\n- **Unusual System Behavior**: Slow performance, unexpected pop-ups, strange messages\n- **Social Engineering Attempts**: Suspicious phone calls, emails, or requests\n- **Physical Security Issues**: Tailgating, unauthorized personnel, unlocked workstations\n- **Data Anomalies**: Missing files, unexpected file changes, unusual access patterns",
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 7,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Checkpoint Block
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'question' => 'Which reporting structure demonstrates the highest organizational commitment to security?',
                    'options' => [
                        'Security manager reporting to IT director',
                        'Security manager reporting directly to CEO',
                        'Security manager reporting to facilities manager',
                        'Security manager reporting through multiple management layers',
                    ],
                    'correct_options' => ['Security manager reporting directly to CEO'],
                    'justifications' => [
                        'Wrong! Reporting to IT director can create conflicts of interest and positions security as a technical function rather than a business priority.',
                        'Correct! Direct reporting to the CEO demonstrates that security is viewed as a strategic organizational priority with appropriate executive authority and influence.',
                        'Wrong! Reporting to facilities manager severely limits security authority and indicates security is not viewed as a strategic priority.',
                        'Wrong! Multiple management layers dilute security authority and slow decision-making in critical situations.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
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
                    'markdown' => "## Summary: Organizational Roles and Responsibilities\n\n### Key Takeaways\n\n#### 🎯 **Critical Success Factors**\n\n**1. Reporting Structure Matters**\n- Security manager reporting level indicates organizational security priority\n- Higher reporting levels provide greater authority and influence\n- Direct executive reporting enables faster decision-making and resource allocation\n\n**2. Role Clarity is Essential**\n- Clear definition of security responsibilities for all organizational levels\n- Appropriate separation of duties between security and IT functions\n- Well-defined accountability mechanisms and escalation procedures\n\n**3. Cross-Functional Coordination**\n- Security effectiveness requires coordination across multiple organizational roles\n- Configuration management boards provide critical change control oversight\n- Users serve as extended security detection and compliance network\n\n**4. Independence with Collaboration**\n- Security should maintain independence from IT for objective oversight\n- Collaborative relationships essential for effective security implementation\n- Balance needed between security requirements and business objectives\n\n#### 📋 **Role Summary Matrix**\n\n| Role | Primary Responsibility | Key Security Function |\n|------|----------------------|---------------------|\n| **Senior Management** | Policy & Resource Authority | Strategic direction and accountability |\n| **Security Manager** | Security Program Leadership | Day-to-day security management and advisory |\n| **Configuration Board** | Change Management | Oversight of system and process changes |\n| **Security Personnel** | Security Operations | Implementation of security processes |\n| **IT Administrators** | Technical Implementation | Secure system configuration and monitoring |\n| **End Users** | Secure System Use | Compliance and incident detection |",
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

        $this->command->info('✓ Created '.count($blocks).' study note blocks for D1L3T3');
    }
}
