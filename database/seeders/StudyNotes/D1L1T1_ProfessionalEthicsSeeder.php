<?php

namespace Database\Seeders\StudyNotes;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L1T1_ProfessionalEthicsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D1L1T1 Professional Ethics Study Notes...');

        // Find the topic for Professional Ethics
        $topic = DB::table('topics')->where('code', 'ISC2 Code of Ethics')->first();

        if (! $topic) {
            $this->command->error('❌ Topic ISC2 Code of Ethics not found. Please run CISSPSeeder first.');

            return;
        }

        $timestamp = Carbon::now();

        // Create the main study note
        $studyNoteData = [
            'studynoteable_type' => 'App\\Models\\Topic',
            'studynoteable_id' => $topic->id,
            'title' => 'ISC2 Code of Professional Ethics',
            'content' => json_encode([
                'title' => 'ISC2 Code of Professional Ethics',
                'description' => 'Professional ethics foundations, ISC2 Code of Ethics, organizational ethics integration, and ethical decision-making frameworks for information security professionals.',
                'learning_objectives' => [
                    'Understand ISC2 Code of Ethics and its four canons',
                    'Apply ethical decision-making frameworks in professional contexts',
                    'Integrate organizational ethics with information security practices',
                    'Navigate ethical dilemmas in information security scenarios',
                    'Demonstrate professional conduct aligned with industry standards',
                ],
                'sections' => [
                    'introduction',
                    'isc2_code_ethics',
                    'ethical_frameworks',
                    'organizational_integration',
                    'professional_scenarios',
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
            $this->command->info('✅ Updated existing study note for ISC2 Code of Professional Ethics');
        } else {
            $studyNoteId = DB::table('study_notes')->insertGetId($studyNoteData, 'study_note_id');
            $this->command->info('✅ Created new study note for ISC2 Code of Professional Ethics');
        }
        $timestamp = now();

        // Study Note Blocks
        $studyNoteBlocks = [
            // Block 1: Introduction (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "# ISC2 Code of Professional Ethics

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Learning Goals:**
- Identify the four canons of the ISC2 Code of Ethics and their priority order
- Apply ethical decision-making frameworks to professional scenarios
- Analyze ethical dilemmas using the four canons systematically
- Evaluate conflicting loyalties and stakeholder interests in complex situations
- Create ethical policies and practices for organizational implementation

---

## Why Professional Ethics Matter

### You Hold the Keys to the Kingdom

As a security professional, you'll have access to:

- 🔑 Passwords that unlock everything
- 📊 Sensitive data about customers and employees
- 🛡️ Security weaknesses that could be exploited
- 💰 Financial information worth millions

---

### The Trust Challenge

> Imagine you're a locksmith. People trust you to:
> 1. Install locks on their homes
> 2. Know how to pick those locks
> 3. Never use that knowledge to rob them

Security professionals face the same trust challenge every day.

---

### What You'll Learn

- The four canons of the ISC2 Code of Ethics
- How to apply them in priority order
- Real-world ethical dilemmas and solutions
- Your obligations as a certified professional
- Why ethics come BEFORE technical skills",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 2: ISC2 Code of Ethics Foundation (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## ISC2 Code of Ethics

### Preamble

> The safety and welfare of society and the common good, duty to our principals, and to each other, requires that we adhere, and be seen to adhere, to the highest ethical standards of behavior.
>
> Therefore, strict adherence to this Code is a condition of certification.

### The Four Canons

> **Canon I:** Protect society, the common good, necessary public trust and confidence, and the infrastructure.
>
> **Canon II:** Act honorably, honestly, justly, responsibly, and legally.
>
> **Canon III:** Provide diligent and competent service to principals.
>
> **Canon IV:** Advance and protect the profession.

> ⚠️ **Important:** ISC2 members are obligated to follow the ethics complaint procedure upon observing any action by an ISC2 member that breaches the Code. Failure to do so may be considered a breach of the Code pursuant to Canon IV.

### Key Points to Remember:

1. **Mandatory Requirement**: Strict adherence is a condition of certification
2. **Scope**: Applies to ALL ISC2 certification holders (CISSP, SSCP, CCSP, etc.)
3. **Coverage**: Both professional AND personal conduct
4. **Enforcement**: Violations can result in certification revocation
5. **Reporting Obligation**: Must report observed violations by other members

### Common Exam Trap:

**Question**: "The ISC2 Code of Ethics applies to all information security professionals."
**Answer**: FALSE! It only applies to ISC2 certification holders.',
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 3: The Four Mandatory Canons (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## ISC2 Code of Ethics – Four Canons

> The **ISC2 Code of Ethics** establishes high standards of ethical behavior and professional conduct for certified members.
> **Adherence is mandatory. Violations can lead to disciplinary action, including revocation of certification.**

---

### 1. Protect Society, the Common Good, Necessary Public Trust and Confidence, and the Infrastructure

- Promote the **safety, privacy, and welfare** of society.
- Place ethical duty **above personal or organizational gain**.
- Avoid harm to the public or critical infrastructure.

> *This is the highest priority – think broad societal impact.*

---

### 2. Act Honorably, Honestly, Justly, Responsibly, and Legally

- Be **truthful and objective** in all professional matters.
- Respect all **laws, regulations, and organizational policies**.
- Avoid **deception, discrimination, or abusive conduct**.

> *Focuses on your personal and professional integrity.*

---

### 3. Provide Diligent and Competent Service to Principals

- Serve **employers, clients, and stakeholders** with care and professionalism.
- Maintain and improve competence **through continuous learning**.
- Disclose and manage **conflicts of interest** transparently.

> *Relates to your duty to your clients/employers.*

---

### 4. Advance and Protect the Profession

- **Mentor** and support fellow cybersecurity professionals.
- Uphold the **integrity, reputation, and credibility** of the profession.
- Avoid actions that harm **the profession, your certification, or ISC2**.

> *Concerned with the collective standing of the profession.*

---

### Exam Tip: Prioritization is KEY!

> If a conflict arises between canons:
> - Canon I takes precedence over II
> - Canon II over III
> - Canon III over IV
>
> *Example:* If an employer's request conflicts with public safety, **protecting society (Canon I)** must take priority over serving the employer (Canon III).",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 4: Quiz - Canon Fundamentals (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 4, // Drag and drop ordering
                    'question' => 'Arrange the ISC2 Code of Ethics Canons in their correct priority order from HIGHEST priority (1) to LOWEST priority (4):',
                    'options' => [
                        'Advance and protect the profession',
                        'Act honorably, honestly, justly, responsibly, and legally',
                        'Provide diligent and competent service to principals',
                        'Protect society, the common good, necessary public trust and confidence, and the infrastructure',
                    ],
                    'correct_options' => [
                        'Protect society, the common good, necessary public trust and confidence, and the infrastructure',
                        'Act honorably, honestly, justly, responsibly, and legally',
                        'Provide diligent and competent service to principals',
                        'Advance and protect the profession',
                    ],
                    'justifications' => [
                        'Incorrect! The ISC2 Code of Ethics Canons must be applied in this specific priority order. When conflicts arise between canons, the higher priority (lower number) takes precedence. Canon IV (Advance and protect the profession) has the LOWEST priority, not the highest.',
                        'Incorrect! The ISC2 Code of Ethics Canons must be applied in this specific priority order. When conflicts arise between canons, the higher priority (lower number) takes precedence. Canon II (Act honorably) has the second priority, not the highest.',
                        'Incorrect! The ISC2 Code of Ethics Canons must be applied in this specific priority order. When conflicts arise between canons, the higher priority (lower number) takes precedence. Canon III (Provide service) has the third priority, not the highest.',
                        'Correct! The ISC2 Code of Ethics Canons must be applied in this specific priority order. Canon I (Protect society) always comes first, followed by personal integrity (Canon II), service to employers/clients (Canon III), and finally advancing the profession (Canon IV). This hierarchy is frequently tested on the CISSP exam.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 5: Canon Priority & Application (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Canon Priority & Application

### The Hierarchy Rule

When canons conflict, **ALWAYS** follow this priority:
1. **Canon I** beats all others
2. **Canon II** beats III and IV
3. **Canon III** beats IV
4. **Canon IV** never overrides others

### Quick Application Examples:

**Scenario 1**: Your employer asks you to hide a data breach
- Canon I (Protect Society) - Report the breach ✅
- Canon III (Serve Principal) - Hide it ❌
- **Result**: Report the breach (Canon I wins)

**Scenario 2**: You lack skills for a critical security task
- Canon III says provide competent service
- **Result**: Either gain competence quickly OR recommend someone qualified

**Scenario 3**: Colleague using pirated software
- Canon II (Act Legally) - Address the issue ✅
- Canon IV (Protect Profession) - Also requires action ✅
- **Result**: Report internally, then escalate if needed

### Key Decision Framework:
1. Is it legal? (Canon II)
2. Does it protect society? (Canon I)
3. Can I do it competently? (Canon III)
4. Does it help the profession? (Canon IV)

**Remember**: Society > Integrity > Service > Profession',
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 5,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 6: Case Study - The Ford Pinto Scandal (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Case Study: The Ford Pinto Scandal

The Ford Pinto case is a classic example used in ethics and risk management education. It demonstrates how prioritizing cost savings over human life can lead to serious ethical and legal consequences.

---

### Background

- **Product**: Ford Pinto, a compact car released in the 1970s
- **Issue**: Fuel tank prone to rupture in low-speed rear-end collisions
- **Discovery**: Ford's internal crash tests showed the flaw before production
- **Fix Available**: A design change costing \$11 per vehicle could mitigate the risk
- **Decision**: Ford chose not to implement the fix, based on a cost-benefit analysis

---

### Cost-Benefit Analysis

| Incident | Unit Cost | Estimated Cases | Total Cost |
|----------|-----------|-----------------|------------|
| Burn Deaths | \$200,000 | 180 | \$36,000,000 |
| Serious Injuries | \$67,000 | 180 | \$12,060,000 |
| Burned Vehicles | \$700 | 2,100 | \$1,470,000 |
| **Total Cost of Liability** | | | **\$49,530,000** |

| Production Fix | Unit Cost | Vehicles Affected | Total Cost |
|----------------|-----------|-------------------|------------|
| \$11 Fuel Tank Fix | \$11 | 12.5 million | **\$137,500,000** |

---

### Risk Management Analysis

| Aspect | Ford's Approach | Risk Management Failure |
|--------|-----------------|------------------------|
| Risk Identification | Crash tests showed danger | ✅ |
| Risk Assessment | Focused on financial cost only | ❌ Ignored reputational, legal, ethical risks |
| Risk Response | Accepted risk as cheaper | ❌ Failed to mitigate or avoid the risk |
| Due Diligence | Performed calculations only | ❌ Ignored stakeholder impact |
| Due Care | Did not implement fix | ❌ Breach of ethical responsibility |

---

### Key Takeaways for CISSP

- **Ethics is not just legal compliance** – decisions must align with the public good
- **Risk must be evaluated holistically** – including legal, ethical, reputational dimensions
- **Stakeholder interests** (customers, society) should drive decision-making
- **Due care and diligence must be demonstrated** – especially when lives are at stake

---

### CISSP Canons Potentially Violated

- **Canon 1**: Protect society, the common good...
- **Canon 2**: Act honorably, honestly, justly, responsibly, and legally.",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 6,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 7: Quiz - Ethics Application (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'Which of the following is NOT true about the ISC2 Code of Ethics?',
                    'options' => [
                        'Adherence to the code is a condition of certification',
                        'Violation of the code may result in revocation of certification',
                        'The code applies to all information security professionals',
                        'There are only four mandatory canons in the code',
                    ],
                    'correct_options' => ['The code applies to all information security professionals'],
                    'justifications' => [
                        'Incorrect! Adherence to the code IS a condition of certification. The ISC2 Code of Ethics specifically states that strict adherence to this Code is a condition of certification for all ISC2 members.',
                        'Incorrect! Violation of the code MAY result in revocation of certification. ISC2 has disciplinary procedures in place to investigate violations and can revoke certifications for serious breaches.',
                        'Correct! The ISC2 Code of Ethics specifically applies to ISC2-certified members and associates (CISSP, SSCP, CCSP holders, etc.). It is NOT binding on all information security professionals in the industry – only those who are part of the ISC2 community.',
                        'Incorrect! There ARE only four mandatory canons in the code: (1) Protect society, (2) Act honorably, (3) Provide competent service, and (4) Advance the profession.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 7,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 8: Organizational Ethics Integration (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Organizational Ethics Integration

### ISC2 vs Organizational Codes

**Key Principle**: When conflicts arise between ISC2 Code and organizational policies, **ISC2 Code prevails**

### Common Conflicts and Resolutions:

1. **Reporting Violations**
   - Try internal resolution first
   - Document your efforts
   - Escalate externally if necessary
   - Whistleblower protections may apply

2. **Competence Boundaries**
   - Don't accept work beyond your skills
   - Either gain competence or decline
   - Recommend qualified alternatives
   - Document skill limitations

3. **Professional Obligations**
   - Confidentiality survives job changes
   - Can't take proprietary info to new employer
   - Must report discovered vulnerabilities
   - Cooperation with investigations required

### Documentation Is Key:

- Always document ethical concerns raised
- Keep records of escalation attempts
- Maintain evidence of compliance efforts

**Exam Focus**: ISC2 Code is supreme – organizational policies cannot override it",
                ]),
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'sort_order' => 8,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 9: Complex Ethical Scenarios (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Complex Ethical Scenarios

### Scenario 1: Zero-Day Discovery

**Situation**: You discover a zero-day affecting millions. Management wants to delay disclosure until after quarterly earnings.

**Canon Analysis**:
- Canon I: Protect society - requires prompt disclosure
- Canon II: Act legally - may have disclosure obligations
- Canon III: Serve employer - they want delay
- **Resolution**: Canon I wins - implement responsible disclosure

---

### Scenario 2: Weak Security for Government Access

**Situation**: Government requests backdoor in encryption. Your employer wants to comply for contract.

**Canon Analysis**:
- Canon I: Weakening encryption harms society
- Canon II: Legal request from government
- Canon III: Employer wants compliance
- **Resolution**: Canon I wins - refuse to weaken security

---

### Scenario 3: Audit Findings

**Situation**: During audit, you find your supervisor accessing systems without authorization.

**Canon Analysis**:
- Canon II: Act honestly - report violations
- Canon III: Serve employer - protect organization
- Canon IV: Protect profession - address misconduct
- **Resolution**: Report through proper channels (all canons align)

**Key Takeaway**: In complex scenarios, Canon I (Protect Society) is your North Star',
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 9,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 10: Quiz - Advanced Ethics (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'Michael, a certified ISC2 professional, discovers that several candidates at a local test center have been engaging in fraudulent activities during their exams. Despite the clear evidence, Michael decides not to report the fraud to ISC2 or any other authority. According to the ISC2 Code of Ethics, this inaction is a violation of which canon?',
                    'options' => [
                        'Protect society, the common good, necessary public trust and confidence, and the infrastructure',
                        'Act honorably, honestly, justly, responsibly, and legally',
                        'Provide diligent and competent service to principals',
                        'Advance and protect the profession',
                    ],
                    'correct_options' => ['Advance and protect the profession'],
                    'justifications' => [
                        'Incorrect! Canon I focuses on protecting society, public trust, and infrastructure. While exam fraud damages trust in certifications, the PRIMARY issue here is failing to protect the profession itself, not direct harm to society or infrastructure.',
                        'Incorrect! While Canon II (Act honorably and legally) might also apply, the PRIMARY violation is failing to protect the profession\'s integrity and reputation by not reporting the fraud.',
                        'Incorrect! Canon III relates to providing competent service to principals (employers/clients). This scenario doesn\'t involve Michael\'s service to any principal, but rather his obligation to the profession.',
                        'Correct! This is a violation of Canon IV - Advance and protect the profession. By failing to report exam fraud, Michael is allowing actions that damage the reputation and trustworthiness of ISC2 certifications. ISC2 members have an obligation to report violations they observe.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 10,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 11: Common CISSP Exam Scenarios (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Common CISSP Exam Scenarios

### Quick-Hit Scenarios & Answers:

**Data Breach Discovery**
- Found breach → Report it (Canon I)
- Management wants to hide → Still report (Canon I > III)
- Timing: Follow legal requirements and Canon I

**Competence Issues**
- Asked to do unfamiliar work → Learn it properly OR decline (Canon III)
- Time pressure → Competence still required
- Alternative: Recommend qualified person

**Colleague Violations**
- See unethical behavior → Address it (Canon IV)
- Approach: Private first, then escalate
- Document everything

**Vendor Ethics**
- Vendor offers bribe → Refuse and report (Canon II)
- Vendor has poor security → Address or change vendors (Canon I)
- Gifts policy → Follow stricter of ISC2 or company

**Post-Employment**
- Keep confidential info secret (Canon III continues)
- Can't poach clients/employees (Canon II)
- Can use general skills/knowledge

---

### Exam Elimination Strategy:

1. Eliminate options that violate Canon I
2. Remove anything illegal (Canon II)
3. Check for competence issues (Canon III)
4. Consider profession impact (Canon IV)

**Golden Rule**: When unsure, protecting society is always right!",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 11,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 12: Summary (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Summary: ISC2 Code of Ethics for CISSP

### Must Memorize for Exam:

1. **Preamble Key Phrase**: \"...highest ethical standards of behavior\"
2. **Four Canons in Order**:
   - I: Protect society, the common good, necessary public trust and confidence, and the infrastructure
   - II: Act honorably, honestly, justly, responsibly, and legally
   - III: Provide diligent and competent service to principals
   - IV: Advance and protect the profession
3. **Priority**: I > II > III > IV (Society always wins!)
4. **Scope**: ISC2 members only (not all InfoSec pros)
5. **Consequences**: Violation = certification revocation

---

### 5-Minute Review Checklist:

- [ ] Can you recite the four canons in order?
- [ ] Do you know which canon wins in conflicts?
- [ ] Remember: Code applies to ISC2 members only
- [ ] Society protection ALWAYS comes first
- [ ] Competence matters - don't exceed abilities

---

### Common Exam Traps:

- \"All InfoSec professionals\" → Wrong! ISC2 members only
- \"Employer comes first\" → Wrong! Society comes first
- \"Hide to protect company\" → Wrong! Disclosure required
- \"Learn on the job\" → Wrong! Need competence first

---

### Test-Taking Strategy:

1. Look for Canon I (society) - usually the right answer
2. Illegal = always wrong (Canon II)
3. Beyond skills = decline or get trained (Canon III)
4. Protect profession reputation (Canon IV)

**Final Tip**: Spend 30 minutes MAX on this topic. Focus on memorizing canon order and practicing 5-10 scenarios. The exam tests breadth, not philosophical depth!",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 12,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ];

        // Insert all blocks
        foreach ($studyNoteBlocks as $index => $block) {
            try {
                DB::table('study_note_blocks')->insert($block);
                $this->command->info('✓ Inserted block '.($index + 1).' of '.count($studyNoteBlocks));
            } catch (\Exception $e) {
                $this->command->error('✗ Failed to insert block '.($index + 1).': '.$e->getMessage());
            }
        }

        $this->command->info('✓ D1L1T1 Professional Ethics Study Notes seeding completed!');
    }
}
