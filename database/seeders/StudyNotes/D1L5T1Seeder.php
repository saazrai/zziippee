<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L5T1Seeder extends Seeder
{
    /**
     * Domain 1, Lesson 5, Topic 1: Investigation Types
     *
     * Progressive disclosure covering administrative, criminal, civil, regulatory, and industry standards investigations
     * All quiz blocks use proper justifications and correct_options format
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 5, Topic 1: Investigation Types...');

        // Find topic by code
        $topicId = $this->getTopicIdByCode('Legal Regulatory Investigations');
        if (! $topicId) {
            $this->command->error('❌ Topic Legal Regulatory Investigations not found. Please run CISSPSeeder first.');

            return;
        }

        // Create study note
        $studyNoteId = $this->createStudyNote($topicId, 'Investigation Types in Cybersecurity', 'Comprehensive study of investigation types organizations may conduct after cyber incidents: administrative, criminal, civil, regulatory, and industry standards.');

        $studyNoteBlocks = [
            // 1. Introduction with Learning Objectives (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '# Investigation Types in Cybersecurity

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Learning Goals:**
- **Identify** the five main types of investigations and their unique characteristics
- **Apply** appropriate investigation types based on incident nature and organizational needs
- **Analyze** the relationship between different investigation types and their legal implications
- **Evaluate** when to escalate from internal investigations to external legal proceedings
- **Create** investigation decision frameworks that ensure regulatory compliance and legal protection

---

## Why Investigation Types Matter

### When Bad Things Happen

🚨 **Every cyber incident needs investigation** - but not all investigations are the same!

Think of it like responding to a car accident:
- **Fender bender in parking lot** → Internal incident report (Administrative)
- **Hit and run with injuries** → Police report required (Criminal) 
- **Lawsuit for damages** → Insurance investigation (Civil)
- **Commercial driver violation** → DOT investigation (Regulatory)
- **Following safety protocols** → Industry standards compliance check

### The Investigation Escalation Path

```
Internal Incident → Administrative Investigation
       ↓
   Criminal Activity Discovered?
       ↓
Criminal Investigation (+ possible Civil/Regulatory)
```

**Critical Point:** What starts as internal investigation can escalate quickly when criminal activity is discovered!',
                ]),
                'type' => 'text',
                'sort_order' => 1,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 2. The Five Investigation Types Overview (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## The Five Main Investigation Types

### Overview Framework

🏢 **Administrative (Internal)** - Keep it in-house
- **Who**: Internal teams, HR, Security
- **Purpose**: Policy violations, employee misconduct
- **Result**: Employment actions (warnings, termination)
- **Control**: Organization decides process and outcome

⚖️ **Civil** - Sue for damages
- **Who**: Lawyers, courts (no prosecutor)
- **Purpose**: Financial restitution for damages
- **Result**: Money damages, injunctions
- **Standard**: Preponderance of evidence (51%+)

🏛️ **Criminal** - Government prosecution
- **Who**: Law enforcement, prosecutors, courts
- **Purpose**: Punishment for law violations
- **Result**: Fines, imprisonment, criminal record
- **Standard**: Beyond reasonable doubt (95%+)

📋 **Regulatory** - Compliance enforcement
- **Who**: Government regulatory agencies
- **Purpose**: Ensure compliance with regulations
- **Result**: Fines, license revocation, corrective actions
- **Standard**: Administrative burden (lower than criminal)

🏆 **Industry Standards** - Professional best practices
- **Who**: Industry bodies, certification organizations
- **Purpose**: Maintain professional standards
- **Result**: Certification actions, reputation impact
- **Standard**: Professional practice guidelines

---

### Key Relationships

**Burden of Proof Hierarchy** (Highest to Lowest):
1. **Criminal** → Beyond reasonable doubt
2. **Civil** → Preponderance of evidence  
3. **Regulatory** → Administrative standard
4. **Administrative** → Company policy compliance
5. **Industry Standards** → Professional guidelines

**Investigation Flow Pattern:**
```
Administrative → Regulatory → Civil → Criminal
   (Internal)     (Compliance)  (Damages)  (Prosecution)
```',
                ]),
                'type' => 'text',
                'sort_order' => 2,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 3. Beginner Quiz: Basic Investigation Types
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'Which investigation type is conducted entirely within the organization using internal policies and procedures?',
                    'options' => [
                        'Criminal investigation',
                        'Administrative investigation',
                        'Civil investigation',
                        'Regulatory investigation',
                    ],
                    'correct_options' => ['Administrative investigation'],
                    'justifications' => [
                        'Wrong! Criminal investigations are conducted by law enforcement agencies outside the organization.',
                        'Correct! Administrative investigations are conducted entirely within the organization using internal policies and procedures. They are internal functions that the organization controls completely.',
                        'Wrong! Civil investigations involve courts and legal proceedings outside the organization.',
                        'Wrong! Regulatory investigations are conducted by government regulatory agencies, not internally.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 3,
                'difficulty_levels' => json_encode(['beginner']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 4. Administrative Investigation Deep Dive (Beginner/Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Administrative (Internal) Investigations

### 🏢 Starting Point for Most Incidents

**Definition**: Investigation conducted entirely within the organization as an internal function.

#### When Used
- **Policy violations** by employees
- **Insider incidents** (malicious or accidental)
- **Data usage anomalies** 
- **Suspected employee misconduct**
- **Internal security breaches**

#### Key Characteristics
✅ **Organization controls the process** - Follow own policies and procedures
✅ **Internal resources only** - Security teams, HR, management  
✅ **Employment-focused outcomes** - Warnings, training, termination
✅ **Confidential handling** - Keep sensitive matters internal when possible

#### Real-World Example: The Data Hoarder

**Scenario**: Network monitoring detects unusual data usage:
- Normal users: Few hundred MB of work data
- Suspicious user: 2 TB of stored data (policy violation)

**Investigation Process**:
1. **Interview manager** → No special permission granted
2. **Examine stored data** → Movies and games (intellectual property theft)
3. **Legal consultation** → Criminal activity discovered
4. **Escalation required** → Must notify law enforcement

**Critical Escalation Point**: When criminal activity is discovered, organization **may lose the option** to keep it internal!

#### Legal Considerations
- ⚖️ **Follow applicable laws** even for internal investigations
- 🚨 **Mandatory reporting** for certain crimes (varies by jurisdiction)
- 📋 **Documentation standards** in case of later escalation
- 🔒 **Evidence preservation** following proper procedures

#### Common Administrative Actions
- **Warning letters** and formal reprimands
- **Additional training** requirements
- **Access restrictions** and monitoring
- **Performance improvement plans**
- **Termination** of employment
- **Policy updates** to prevent future incidents',
                ]),
                'type' => 'text',
                'sort_order' => 4,
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 5. Intermediate Quiz: Administrative Investigation Scenarios
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'An employee is found storing 2 TB of copyrighted movies on company servers. During the administrative investigation, what should happen when intellectual property theft is discovered?',
                    'options' => [
                        'Continue with internal administrative procedures only',
                        'Terminate the employee and close the investigation',
                        'Must escalate to law enforcement due to criminal activity',
                        'Handle it as a civil matter between the company and employee',
                    ],
                    'correct_options' => ['Must escalate to law enforcement due to criminal activity'],
                    'justifications' => [
                        'Wrong! Once criminal activity (intellectual property theft) is discovered, the organization may be legally required to report it and cannot keep it purely internal.',
                        'Wrong! While termination might occur, discovering criminal activity typically requires reporting to law enforcement - the organization cannot simply close the investigation.',
                        'Correct! When intellectual property theft is discovered during an administrative investigation, it constitutes criminal activity that must be reported to law enforcement in most jurisdictions. The organization loses the option to handle it purely internally.',
                        'Wrong! While civil action might also be possible, intellectual property theft is a criminal matter that must be reported to law enforcement authorities.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 5,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 6. Civil Investigation Deep Dive (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Civil Investigations

### ⚖️ Seeking Financial Restitution

**Definition**: Investigation intended to support a lawsuit where one party sues another for damages.

#### Key Differences from Criminal
- **No prosecutor** → Victim organization vs. offending party
- **Financial focus** → Seeking monetary damages, not punishment
- **Lower burden of proof** → Preponderance of evidence (51%+)
- **Victim bears costs** → Legal fees, court costs (until potential recovery)

#### When Civil Investigations Apply
- **Data breach damages** → Lost business, reputation harm
- **Contract violations** → Breach of service agreements
- **Intellectual property theft** → Commercial damages
- **Business interruption** → Operational losses from attacks
- **Third-party liability** → Vendor/partner negligence

#### Evidence Considerations

**Advantages for Organizations**:
✅ **Broader evidence rules** → More liberal than criminal proceedings
✅ **No warrant requirements** → Can monitor own environment freely
✅ **Victim rights** → Not constrained by law enforcement limitations
✅ **Parallel proceedings** → Can use criminal evidence in civil case

**Documentation Requirements**:
- **Same rigor as criminal** → Court will decide outcome
- **Detailed damage calculations** → Financial impact assessment
- **Causation proof** → Link attacker actions to specific damages
- **Mitigation efforts** → Steps taken to minimize harm

#### Real-World Scenario: The Competitor Attack

**Situation**: Company discovers competitor accessed trade secrets
1. **Criminal case** → Government prosecutes for computer fraud
2. **Civil case** → Company sues for trade secret theft damages
3. **Evidence sharing** → Criminal evidence supports civil claims
4. **Different outcomes** → Criminal: fines/jail, Civil: monetary damages

#### Financial Considerations
- 💰 **Upfront costs** → Attorney fees, expert witnesses, court costs
- ⚖️ **Cost recovery risk** → Winning party may recover costs (jurisdiction dependent)
- 📊 **Damage calculation** → Must prove actual financial harm
- ⏱️ **Time investment** → Lengthy legal proceedings

#### Strategic Decision Framework
1. **Assess damages** → Are losses significant enough to justify costs?
2. **Evaluate evidence** → Is case strong enough to win?
3. **Consider defendant** → Can they pay if you win?
4. **Resource allocation** → Do you have time and budget for litigation?',
                ]),
                'type' => 'text',
                'sort_order' => 6,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 7. Criminal Investigation Deep Dive (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Criminal Investigations

### 🏛️ Government Prosecution for Legal Violations

**Definition**: Investigation conducted by law enforcement when crimes are committed, seeking punishment through the legal system.

#### Highest Standards and Strictest Process
- **Burden of proof**: Beyond reasonable doubt (95%+ certainty)
- **Government resources**: Prosecutors, law enforcement, courts
- **Serious consequences**: Fines, imprisonment, criminal record
- **Constitutional protections**: Rights of the accused

#### When Organizations Must Involve Law Enforcement

**Mandatory Reporting Situations** (varies by jurisdiction):
- **Intellectual property theft** involving significant value
- **Computer fraud** and unauthorized access
- **Data breaches** with criminal intent
- **Financial fraud** and embezzlement
- **Threats and extortion** (ransomware)

#### Law Enforcement Authority and Limitations

**What Law Enforcement Can Do**:
✅ **Subpoenas** → Require production of evidence and records
✅ **Search warrants** → Enter premises to collect specified evidence
✅ **Employee interviews** → Question staff under formal process
✅ **Digital forensics** → Analyze systems with proper authority

**Law Enforcement Limitations**:
❌ **Constitutional constraints** → 4th Amendment protections
❌ **Warrant requirements** → Cannot search without probable cause
❌ **Evidence exclusion rules** → Improperly obtained evidence inadmissible
❌ **Jurisdictional limits** → May not have authority in all cases

#### Organization's Role and Obligations

**Cooperation Opportunities**:
- **Voluntary assistance** → Provide information when requested
- **Technical expertise** → Help investigators understand systems
- **Evidence preservation** → Maintain data integrity
- **Victim impact** → Document damages and business impact

**Compliance Requirements**:
- ⚖️ **Full compliance** with subpoenas and warrants
- 🚫 **No interference** with investigation
- 📋 **Complete honesty** → Obstruction of justice is additional crime
- 🔒 **Evidence preservation** → Maintain chain of custody

#### Strategic Considerations for Organizations

**Benefits of Cooperation**:
- **Faster resolution** → Efficient investigation process
- **Better outcomes** → Prosecutors appreciate cooperation
- **Information access** → Learn more about attack methods
- **Deterrent effect** → Send message to other potential attackers

**Risks and Challenges**:
- **Loss of control** → Law enforcement leads investigation
- **Public exposure** → Criminal proceedings are public record
- **Business disruption** → Evidence seizure, employee interviews
- **Reputation impact** → Association with criminal activity

#### Multi-Track Investigation Strategy

**Parallel Proceedings Example**:
```
Cyber Attack Incident
        ↓
┌─────────────────┬─────────────────┬─────────────────┐
│   Criminal      │     Civil       │   Regulatory    │
│ (Government)    │ (Victim sues)   │ (Compliance)    │
│                 │                 │                 │
│ • Prosecution   │ • Damages       │ • Fines         │
│ • Jail time     │ • Restitution   │ • Corrective    │
│ • Criminal      │ • Injunctions   │   action        │
│   record        │                 │ • Monitoring    │
└─────────────────┴─────────────────┴─────────────────┘
```

**Evidence Sharing**: Criminal evidence can often support civil and regulatory proceedings",
                ]),
                'type' => 'text',
                'sort_order' => 7,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 8. Advanced Quiz: Investigation Type Selection
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A healthcare organization discovers that an employee accessed patient records without authorization and sold the information to identity thieves. Which investigation types would likely be involved? (Select the MOST comprehensive answer)',
                    'options' => [
                        'Administrative investigation only, since it involves an employee',
                        'Criminal investigation only, since selling PHI is a crime',
                        'Administrative, criminal, regulatory, and potentially civil investigations',
                        'Regulatory investigation only, since healthcare is highly regulated',
                    ],
                    'correct_options' => ['Administrative, criminal, regulatory, and potentially civil investigations'],
                    'justifications' => [
                        'Wrong! While administrative action would be taken, the criminal nature of selling PHI and regulatory violations (HIPAA) require multiple investigation types.',
                        'Wrong! While criminal investigation is required, healthcare organizations face regulatory obligations (HIPAA violations) and potential civil liability to affected patients.',
                        'Correct! This scenario involves multiple investigation types: Administrative (employee misconduct), Criminal (selling PHI is illegal), Regulatory (HIPAA violations), and potentially Civil (patients may sue for damages). Healthcare data theft typically triggers comprehensive multi-track investigations.',
                        'Wrong! While regulatory investigation (HIPAA) is required, the criminal sale of PHI and employee misconduct require additional investigation types.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 8,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 9. Regulatory Investigation Deep Dive (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Regulatory Investigations

### 📋 Ensuring Compliance with Government Regulations

**Definition**: Investigations conducted by or on behalf of regulatory bodies to ensure compliance with specific industry regulations.

#### Unique Characteristics of Regulatory Investigations
- **Force of law** without full criminal process
- **Lower threshold for access** → No warrants typically needed
- **Administrative law judges** → Separate court system
- **Specialized prosecutors** → Regulatory enforcement officials
- **Industry-specific focus** → Deep expertise in sector regulations

#### Common Regulatory Bodies and Their Focus

**Healthcare (HIPAA)**:
- **HHS Office for Civil Rights** → Privacy and security violations
- **Data breach investigations** → Required notification and response
- **Business associate compliance** → Third-party vendor oversight

**Financial Services**:
- **SEC** → Securities fraud, insider trading
- **OCC** → Banking operations and cybersecurity
- **FINRA** → Broker-dealer compliance

**Privacy Regulations**:
- **GDPR** → European data protection
- **CCPA** → California consumer privacy
- **State privacy laws** → Emerging regulations

**Industry-Specific**:
- **NERC CIP** → Electric utility cybersecurity
- **FAA** → Aviation systems security
- **FCC** → Telecommunications data protection

#### Investigation Triggers

**Automatic Triggers**:
- **Data breach notifications** → Regulatory review required
- **Incident reports** → Mandatory regulatory filing
- **Whistleblower complaints** → Employee or third-party reports
- **Audit findings** → Regular compliance examinations

**Proactive Investigations**:
- **Industry-wide reviews** → Response to emerging threats
- **Risk-based examinations** → High-risk organization targeting
- **Technology assessments** → New system deployments
- **Complaint investigations** → Consumer or patient complaints

#### Regulatory Investigation Process

**Phase 1: Initial Assessment**
1. **Notification review** → Evaluate breach reports
2. **Preliminary inquiry** → Determine investigation scope
3. **Information requests** → Document production orders
4. **Resource allocation** → Assign investigation team

**Phase 2: Formal Investigation**
1. **Document analysis** → Review policies, procedures, logs
2. **On-site examinations** → Facility and system inspections
3. **Interviews** → Staff, management, third parties
4. **Technical assessments** → Security control evaluations

**Phase 3: Findings and Resolution**
1. **Draft findings** → Preliminary violation determinations
2. **Organization response** → Opportunity to address findings
3. **Final determination** → Formal violation findings
4. **Enforcement action** → Penalties and corrective measures

#### Regulatory Powers and Penalties

**Information Gathering Powers**:
✅ **Administrative subpoenas** → Compel document production
✅ **On-site access** → Examine facilities and systems
✅ **Staff interviews** → Question employees under oath
✅ **Third-party inquiries** → Investigate vendors and partners

**Enforcement Actions**:
- 💰 **Civil monetary penalties** → Fines based on violation severity
- 📋 **Corrective action orders** → Required security improvements
- 🔒 **Consent agreements** → Negotiated compliance plans
- 📊 **Enhanced monitoring** → Increased regulatory oversight
- ⚖️ **License actions** → Suspension or revocation of operating authority

#### Strategic Response Considerations

**Cooperation Benefits**:
- **Reduced penalties** → Credit for cooperation and self-disclosure
- **Faster resolution** → Avoid prolonged investigation
- **Relationship building** → Positive regulator interactions
- **Industry reputation** → Demonstrate commitment to compliance

**Legal Strategy**:
- **Legal counsel involvement** → Regulatory specialists required
- **Privilege considerations** → Attorney-client protection limits
- **Document management** → Organized response to information requests
- **Communication strategy** → Consistent messaging to regulators

#### Real-World Example: Healthcare Data Breach

**Incident**: Hospital system suffers ransomware attack affecting 100,000 patient records

**Regulatory Investigation Timeline**:
- **Day 1**: Incident discovery
- **Day 3**: HIPAA breach notification to HHS
- **Day 30**: HHS OCR investigation opens
- **Month 2-6**: Document production and analysis
- **Month 6-9**: On-site examination and interviews
- **Month 12**: OCR findings and penalty assessment
- **Resolution**: $2M penalty + 3-year compliance monitoring',
                ]),
                'type' => 'text',
                'sort_order' => 9,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 10. Industry Standards Deep Dive (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Industry Standards Investigations

### 🏆 Professional Excellence and Best Practice Compliance

**Definition**: Investigations conducted according to industry-established standards and best practices to ensure professional quality and consistency.

#### Key Industry Investigation Standards

**ASIS/ANSI Investigations Standard INV.1-2015**:
- **Scope**: Executive-level investigation management
- **Focus**: Strategic oversight and quality assurance
- **Application**: Corporate security investigation programs

**Council of Inspectors General Quality Standards**:
- **Government focus**: Federal agency investigations
- **Quality frameworks**: Systematic investigation management
- **Integrity emphasis**: Ethical investigation conduct

**American Bar Association Prosecutorial Standards**:
- **Legal profession**: Attorney investigation ethics
- **Due process**: Fair investigation procedures
- **Evidence standards**: Professional evidence handling

**ISO 27043 - Incident Investigation Principles**:
- **International standard**: IT security incident investigation
- **Process framework**: Systematic investigation methodology
- **Technical focus**: Digital evidence and forensics

#### Industry Standards vs. Regulatory Requirements

**Industry Standards**:
- ✅ **Voluntary adoption** → Choose to follow best practices
- ✅ **Professional development** → Enhance investigation quality
- ✅ **Reputation benefits** → Demonstrate industry leadership
- ✅ **Risk management** → Reduce investigation errors

**Regulatory Requirements**:
- ⚖️ **Mandatory compliance** → Required by law
- ⚖️ **Legal consequences** → Penalties for non-compliance
- ⚖️ **Enforcement actions** → Government oversight
- ⚖️ **Industry-specific** → Tailored to regulated sectors

#### Professional Investigation Framework

**Phase 1: Planning and Preparation**
- **Scope definition** → Clear investigation boundaries
- **Resource allocation** → Skilled investigator assignment
- **Methodology selection** → Appropriate investigation approach
- **Quality standards** → Professional practice requirements

**Phase 2: Evidence Collection and Analysis**
- **Chain of custody** → Proper evidence handling
- **Documentation standards** → Comprehensive record keeping
- **Technical competency** → Qualified investigator skills
- **Objective analysis** → Unbiased evidence evaluation

**Phase 3: Reporting and Communication**
- **Professional reporting** → Clear, accurate findings
- **Stakeholder communication** → Appropriate disclosure
- **Recommendations** → Actionable improvement suggestions
- **Follow-up planning** → Implementation monitoring

#### Benefits of Industry Standards Compliance

**Quality Assurance**:
- **Consistent methodology** → Reliable investigation processes
- **Professional competency** → Qualified investigator standards
- **Error reduction** → Systematic quality controls
- **Peer validation** → Industry recognition

**Legal Protection**:
- **Due diligence defense** → Following recognized standards
- **Professional liability** → Reduced exposure to claims
- **Court acceptance** → Standards-based evidence credibility
- **Regulatory alignment** → Meeting compliance expectations

**Business Value**:
- **Client confidence** → Professional service delivery
- **Competitive advantage** → Industry-leading practices
- **Risk mitigation** → Reduced investigation failures
- **Continuous improvement** → Learning from industry developments

#### Integration with Other Investigation Types

**Administrative Investigations**:
- Apply industry standards for internal investigations
- Ensure professional quality even for internal matters
- Prepare for potential escalation to external proceedings

**Civil Proceedings**:
- Industry-standard evidence collection supports litigation
- Professional investigation methodology enhances credibility
- Standards compliance demonstrates due diligence

**Criminal Cases**:
- Industry standards complement law enforcement procedures
- Professional investigation supports prosecutorial efforts
- Standards ensure evidence integrity and admissibility

**Regulatory Compliance**:
- Industry standards often exceed regulatory minimums
- Professional practices demonstrate commitment to excellence
- Standards provide framework for regulatory compliance

#### Choosing Applicable Standards

**Consider These Factors**:
- **Geographic jurisdiction** → Local vs. international standards
- **Industry sector** → Healthcare, finance, technology-specific standards
- **Investigation type** → Criminal, civil, administrative focus
- **Organizational maturity** → Current capability and resources
- **Risk profile** → High-stakes vs. routine investigations

**Common Selection Criteria**:
1. **Regulatory alignment** → Standards that support compliance
2. **Professional recognition** → Industry-accepted standards
3. **Resource requirements** → Feasible implementation
4. **Quality benefits** → Measurable improvement opportunities
5. **Integration potential** → Compatibility with existing processes',
                ]),
                'type' => 'text',
                'sort_order' => 10,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 11. Advanced Quiz: Burden of Proof Comparison
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'Rank the following investigation types from HIGHEST to LOWEST burden of proof required:',
                    'options' => [
                        'Criminal → Civil → Regulatory → Administrative',
                        'Administrative → Regulatory → Civil → Criminal',
                        'Civil → Criminal → Administrative → Regulatory',
                        'Regulatory → Criminal → Civil → Administrative',
                    ],
                    'correct_options' => ['Criminal → Civil → Regulatory → Administrative'],
                    'justifications' => [
                        'Correct! Criminal investigations require the highest burden of proof ("beyond reasonable doubt") because conviction can lead to loss of freedom. Civil uses "preponderance of evidence" (51%+), regulatory uses administrative standards (lower than civil), and administrative follows company policy standards (lowest).',
                        'Wrong! This reverses the actual hierarchy. Criminal investigations have the highest burden of proof, not administrative.',
                        'Wrong! Civil investigations do not have a higher burden of proof than criminal investigations. Criminal requires "beyond reasonable doubt" while civil requires only "preponderance of evidence."',
                        'Wrong! Regulatory investigations do not have the highest burden of proof. Criminal investigations require "beyond reasonable doubt," which is the highest standard.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 11,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 12. Comprehensive Decision Framework (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Investigation Type Decision Framework

### 🎯 Strategic Investigation Planning

#### Decision Tree for Investigation Type Selection

```
Cyber Incident Occurs
        ↓
┌─── Is there potential criminal activity? ────┐
│ YES                                    NO    │
│  ↓                                     ↓     │
│ Must notify law enforcement?          Internal │
│ ┌─ YES → Criminal Investigation       handling │
│ └─ NO → Consult legal counsel         only?   │
│                                        ↓     │
│                          ┌─── YES → Administrative
│                          └─── NO → Consider other types
└─────────────────────────────────────────────┘
        ↓
Are we in a regulated industry?
        ↓
┌─── YES → Regulatory Investigation likely required
└─── NO → Continue assessment
        ↓
Do we want to sue for damages?
        ↓
┌─── YES → Civil Investigation preparation
└─── NO → Administrative may be sufficient
        ↓
Should we follow industry standards?
        ↓
Always recommended for professional quality
```

#### Multi-Factor Assessment Matrix

**Factor 1: Incident Severity**
- **High Impact**: Multiple investigation types likely
- **Medium Impact**: Primary + secondary investigation types
- **Low Impact**: Administrative may be sufficient

**Factor 2: Legal Requirements**
- **Mandatory reporting laws**: Criminal/regulatory required
- **Contractual obligations**: Civil implications
- **Industry regulations**: Regulatory investigation needed

**Factor 3: Organizational Goals**
- **Deterrence**: Criminal prosecution preferred
- **Financial recovery**: Civil litigation focus
- **Compliance**: Regulatory cooperation
- **Internal discipline**: Administrative sufficient

**Factor 4: Resource Availability**
- **Legal budget**: Civil litigation costs
- **Time constraints**: Criminal investigations take longest
- **Internal capacity**: Administrative investigation capability
- **Expert needs**: Industry standards compliance

#### Common Investigation Combinations

**Scenario 1: Employee Data Theft**
```
Administrative → Criminal → Civil
• Internal discipline
• Law enforcement prosecution  
• Sue for damages/injunction
```

**Scenario 2: Vendor Security Breach**
```
Regulatory → Civil → Industry Standards
• Compliance investigation
• Contract breach lawsuit
• Professional best practices review
```

**Scenario 3: Ransomware Attack**
```
Criminal → Regulatory → Administrative
• FBI investigation
• Compliance review (if regulated)
• Internal response assessment
```

#### Strategic Timing Considerations

**Parallel vs. Sequential Investigations**:
- **Parallel**: Faster resolution, resource intensive
- **Sequential**: Organized approach, may delay some outcomes
- **Hybrid**: Start critical investigations immediately, add others

**Evidence Preservation Priority**:
1. **Criminal investigation** → Highest evidence standards
2. **Civil litigation** → Court-admissible evidence
3. **Regulatory compliance** → Documentation requirements
4. **Administrative action** → Internal policy compliance

#### Cost-Benefit Analysis Framework

**Investigation Costs**:
- **Legal fees**: External counsel and experts
- **Internal resources**: Staff time and system costs
- **Business disruption**: Operational impact
- **Opportunity costs**: Delayed other initiatives

**Potential Benefits**:
- **Criminal**: Deterrence, justice, law enforcement relationship
- **Civil**: Financial recovery, injunctive relief
- **Regulatory**: Compliance, reduced penalties, regulator relationship
- **Administrative**: Employee discipline, policy improvement

#### Professional Recommendations

**Always Consider**:
1. **Legal counsel consultation** before major decisions
2. **Multiple investigation types** for significant incidents  
3. **Evidence preservation** to maximum standards
4. **Industry standards compliance** for quality assurance
5. **Stakeholder communication** throughout process

**Best Practice Principles**:
- 🎯 **Start broad, narrow as needed** → Can always scale back
- ⚖️ **Preserve options** → Don't foreclose investigation types early
- 📋 **Document decisions** → Rationale for investigation approach
- 🤝 **Coordinate investigations** → Avoid conflicts between types
- 🔄 **Review and adapt** → Adjust approach as facts develop

### Key Takeaways

🏢 **Administrative**: Internal control and employee discipline
⚖️ **Civil**: Financial recovery and damage remediation  
🏛️ **Criminal**: Legal justice and deterrence
📋 **Regulatory**: Compliance and industry oversight
🏆 **Industry Standards**: Professional excellence and best practices

**Remember**: Multiple investigation types often apply to significant incidents. Plan comprehensively, execute systematically, and maintain flexibility as situations evolve.",
                ]),
                'type' => 'text',
                'sort_order' => 12,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 13. Final Comprehensive Quiz (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'Which of the following statements about investigation types is MOST accurate regarding evidence and burden of proof?',
                    'options' => [
                        'Civil investigations have broader evidence rules than criminal investigations, and regulatory investigations require warrants like criminal cases',
                        'Criminal investigations have the highest burden of proof, while civil investigations allow broader evidence with lower burden of proof',
                        'Administrative investigations follow the same evidence rules as criminal investigations since they can escalate to criminal cases',
                        'Regulatory investigations always have the same burden of proof as criminal investigations since they have the force of law',
                    ],
                    'correct_options' => ['Criminal investigations have the highest burden of proof, while civil investigations allow broader evidence with lower burden of proof'],
                    'justifications' => [
                        'Wrong! While civil investigations do have broader evidence rules, regulatory investigations typically do NOT require warrants - they have lower threshold for access than criminal investigations.',
                        'Correct! Criminal investigations require "beyond reasonable doubt" (highest burden), while civil investigations use "preponderance of evidence" (51%+) and allow more liberal evidence rules. Civil cases have broader evidence admissibility but lower burden of proof than criminal cases.',
                        'Wrong! Administrative investigations follow company policies, not criminal evidence rules. The potential for escalation doesn\'t mean they must start with criminal investigation standards.',
                        'Wrong! While regulatory investigations have the force of law, they typically require a lower burden of proof than criminal investigations - more like administrative standards than "beyond reasonable doubt."',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 13,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insert blocks with error handling
        $this->insertStudyNoteBlocks($studyNoteBlocks);
    }

    /**
     * Get topic ID by code
     */
    private function getTopicIdByCode(string $code): ?int
    {
        $topic = DB::table('topics')->where('code', $code)->first();

        return $topic ? $topic->id : null;
    }

    /**
     * Create or get study note
     */
    private function createStudyNote(int $topicId, string $title, string $description): string
    {
        $studyNote = DB::table('study_notes')
            ->where('topic_id', $topicId)
            ->where('title', $title)
            ->first();

        if ($studyNote) {
            $this->command->info("📖 Study note '{$title}' already exists.");

            return $studyNote->study_note_id;
        }

        $studyNoteId = DB::table('study_notes')->insertGetId([
            'topic_id' => $topicId,
            'title' => $title,
            'description' => $description,
            'content' => $description, // Add content field to satisfy NOT NULL constraint
            'created_at' => now(),
            'updated_at' => now(),
        ], 'study_note_id');

        $this->command->info("📖 Created study note: {$title}");

        return $studyNoteId;
    }

    /**
     * Insert study note blocks with error handling
     */
    private function insertStudyNoteBlocks(array $blocks): void
    {
        foreach ($blocks as $block) {
            try {
                // Check if block already exists
                $existingBlock = DB::table('study_note_blocks')
                    ->where('study_note_id', $block['study_note_id'])
                    ->where('sort_order', $block['sort_order'])
                    ->first();

                if (! $existingBlock) {
                    DB::table('study_note_blocks')->insert($block);
                    $this->command->info("📝 Added block {$block['sort_order']} ({$block['type']})");
                } else {
                    $this->command->info("📝 Block {$block['sort_order']} already exists, skipping.");
                }
            } catch (\Exception $e) {
                $this->command->error("❌ Error inserting block {$block['sort_order']}: ".$e->getMessage());
            }
        }
    }
}
