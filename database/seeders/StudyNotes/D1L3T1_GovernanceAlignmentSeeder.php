<?php

namespace Database\Seeders\StudyNotes;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L3T1_GovernanceAlignmentSeeder extends Seeder
{
    /**
     * Domain 1, Lesson 3, Topic 1: Governance Alignment
     * Study Notes Seeder with enhanced Due Care & Due Diligence content
     *
     * This seeder creates study notes for understanding security governance
     * alignment with business strategy, including comprehensive Due Care &
     * Due Diligence examples using firewall lifecycle management.
     */
    public function run(): void
    {
        $this->command->info('Seeding study notes for Governance Alignment: Security Governance and Business Strategy...');

        // Find the topic for Governance Alignment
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
            'title' => 'Security Governance Alignment with Business Strategy',
            'content' => json_encode([
                'title' => 'Security Governance Alignment with Business Strategy',
                'description' => 'Understanding how to align security governance with business strategy, goals, mission, and objectives while implementing due care and due diligence',
                'learning_objectives' => [
                    'Align security function to business strategy and objectives',
                    'Implement due care and due diligence in security governance',
                    'Evaluate governance frameworks and their business alignment',
                    'Apply strategic planning to security initiatives',
                    'Demonstrate security value to executive leadership',
                ],
                'sections' => [
                    'introduction',
                    'business_alignment',
                    'due_care_diligence_beginner',
                    'governance_frameworks',
                    'due_care_diligence_intermediate',
                    'metrics_measurement',
                    'strategic_planning',
                    'due_care_diligence_advanced',
                    'board_engagement',
                    'case_studies',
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
            $this->command->info('↻ Updated existing study note for Governance Alignment');
        } else {
            $studyNoteId = DB::table('study_notes')->insertGetId($studyNoteData, 'study_note_id');
            $this->command->info('✓ Created new study note for Governance Alignment');
        }

        // Create study note blocks
        $this->createStudyNoteBlocks($studyNoteId, $topic->id, $timestamp);

        $this->command->info('✓ Successfully seeded study notes for Governance Alignment with Due Care & Due Diligence content');
    }

    private function createStudyNoteBlocks($studyNoteId, $topicId, $timestamp)
    {
        $blocks = [
            // Introduction: Business Strategy Alignment (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Business Strategy Alignment

### Understanding Business Objectives

🎯 **What Drives Your Organization?**
Before aligning security, you must understand:
- **Mission**: Why does the organization exist?
- **Vision**: Where is it going?
- **Values**: What principles guide decisions?
- **Goals**: What specific outcomes are targeted?

### Security as Business Enabler

🚀 **From Cost Center to Value Creator**
Security alignment transforms security from:
- ❌ **Blocker**: \"Security says no\"
- ✅ **Enabler**: \"Security helps us do this safely\"

**Examples of Alignment:**
- **E-commerce company**: Security enables customer trust → more sales
- **Healthcare provider**: Compliance enables new services → more patients
- **Financial institution**: Strong security enables digital innovation → competitive advantage

### Common Misalignments

⚠️ **Warning Signs of Poor Alignment:**
- Security projects can't show business value
- Business units bypass security processes
- Security metrics don't relate to business outcomes
- Executive leadership views security as purely technical",
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 2: Due Care & Due Diligence - Foundational (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## 🛡️ Due Care vs. Due Diligence

| **Aspect** | **Due Care** | **Due Diligence** |
|------------|--------------|-------------------|
| **Definition** | Acting responsibly to protect assets and prevent harm — doing what is right and reasonable. | Investigating and researching before decisions to identify and assess risks — knowing what is right and reasonable. |
| **Nature** | Operational, ongoing, and reactive — involves implementing safeguards. | Proactive, investigative, and analytical — focuses on discovering risks and facts. |
| **Focus** | Applying controls based on known risks and responsibilities. | Gathering information to understand potential risks and liabilities. |
| **Analogy** | Driving safely by following traffic rules. | Researching a car's safety and checking for recalls before purchase. |
| **Key Activities** | - Implementing controls<br>- Patching systems<br>- Employee training<br>- Following policies<br>- Responding to incidents | - Risk assessments<br>- Pen testing<br>- Vendor vetting<br>- Compliance audits<br>- Background checks |
| **Timing** | Continuous; part of daily operations. | Point-in-time or periodic; typically before major decisions or engagements. |
| **\"The Rule\"** | Based on the \"Prudent Man Rule\" — what a reasonable person would do. | Implies thorough and responsible investigation. |

### 💡 Key Understanding

**Memory Trick**: Care = Action, Diligence = Documentation

### 🔥 Firewall Lifecycle Example

**Acquisition Phase:**
- 🛡️ **Due Diligence**: Research vendors, compare features, check certifications
- ✅ **Due Care**: Purchase appropriate firewall based on research

**Implementation Phase:**
- 🛡️ **Due Diligence**: Review best practices, create implementation plan
- ✅ **Due Care**: Configure firewall according to security standards

**Operation Phase:**
- ✅ **Due Care**: Monitor alerts, apply patches, update rules
- 🛡️ **Due Diligence**: Regular audits, compliance checks, documentation

**Decommissioning Phase:**
- ✅ **Due Care**: Securely wipe configurations, destroy sensitive data
- 🛡️ **Due Diligence**: Document disposal method, obtain destruction certificates

### ⚖️ Why Both Matter

**Legal Protection Requires Both:**
- Due Care alone: \"Trust me, I did it\" ❌
- Due Diligence alone: \"I have papers but did I actually do it?\" ❌
- Both together: \"I did it right and can prove it\" ✅

**Real Impact Example**: 
Small business has customer data stolen
- Had antivirus installed (due care) ✅
- No documentation of updates or testing (no due diligence) ❌
- Result: Cannot prove reasonable security measures in court, face higher penalties",
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 3: Quiz - Governance Basics (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question' => 'A company installs antivirus software on all computers but never documents when it was installed or updated. What are they missing?',
                    'options' => [
                        'Due care - they need better antivirus software',
                        'Due diligence - they need documentation of their actions',
                        'Business alignment - antivirus doesn\'t support business goals',
                        'Risk management - they haven\'t identified the real threats',
                    ],
                    'correct_options' => ['Due diligence - they need documentation of their actions'],
                    'justifications' => [
                        'Wrong! They have demonstrated due care by installing antivirus. The issue is lack of documentation.',
                        'Correct! Installing antivirus shows due care (doing the right thing), but without documentation they lack due diligence (proving they did it).',
                        'Wrong! Antivirus directly supports business by protecting assets. The issue is documentation.',
                        'Wrong! They\'ve identified malware as a threat and implemented controls. They just haven\'t documented it.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 4: Due Care & Due Diligence - Legal Framework (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Due Care & Due Diligence - Legal Framework

### Legal Standards and Precedents

⚖️ **The Reasonable Person Standard**
Courts ask: \"What would a reasonable person in your position have done?\"
- Industry standards define \"reasonable\" (ISO 27001, NIST)
- Peer comparisons matter (what do similar companies do?)
- Cost-benefit analysis is considered

### Industry-Specific Requirements

**Healthcare (HIPAA)**
- Due Care: Implement required safeguards (encryption, access controls)
- Due Diligence: Conduct risk assessments, maintain audit logs

**Financial Services (SOX/GLBA)**
- Due Care: Internal controls, segregation of duties
- Due Diligence: Control testing documentation, audit trails

**Retail (PCI-DSS)**
- Due Care: Network segmentation, encryption
- Due Diligence: Quarterly scans, annual assessments

---

### 🔥 Firewall Lifecycle: Complete Technical View

| **Lifecycle Stage** | **Due Care Actions** | **Due Diligence Documentation** |
|---------------------|---------------------|----------------------------------|
| **Planning & Selection** | • Analyze security requirements<br>• Evaluate vendor options<br>• Assess compatibility | • Document requirements analysis<br>• Record vendor evaluations<br>• Keep decision rationale |
| **Procurement** | • Verify vendor certifications<br>• Negotiate security terms<br>• Ensure secure delivery | • Maintain vendor agreements<br>• Archive certification copies<br>• Document approval chain |
| **Deployment** | • Follow hardening guides<br>• Implement least privilege<br>• Test configurations | • Record all configurations<br>• Document test results<br>• Create as-built documentation |
| **Operation** | • Monitor continuously<br>• Apply security patches<br>• Update rule sets | • Maintain monitoring logs<br>• Track all changes<br>• Keep incident records |
| **Auditing** | • Conduct regular reviews<br>• Fix identified issues<br>• Verify effectiveness | • Create audit reports<br>• Document remediation<br>• Track improvements |
| **Decommissioning** | • Wipe configurations<br>• Destroy sensitive data<br>• Dispose properly | • Get destruction certificates<br>• Document disposal method<br>• Archive final configs |

### Case Law Examples

**FTC v. Wyndham Hotels (2015)**
- Failed Due Care: No firewalls between properties, stored card data in clear text
- Failed Due Diligence: No security assessments for years
- Result: $10M settlement + 20 years of audits

**Key Lesson**: Having some security measures isn't enough - you must implement reasonable controls AND document your security program.",
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 5: Governance Frameworks (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Governance Frameworks

### COBIT for Governance

🏗️ **Control Objectives for Information Technology (COBIT)**
- **Purpose**: Aligns IT with business objectives
- **Components**: 
  - Governance objectives
  - Management objectives
  - Enablers and principles
- **Benefits**: 
  - Clear accountability
  - Measurable outcomes
  - Business value focus

### ISO 27014: Governance of Information Security

📊 **International Standard for Security Governance**
Key principles:
1. **Establish** information security throughout the organization
2. **Adopt** a risk-based approach
3. **Set** the direction of investment decisions
4. **Ensure** conformance with internal and external requirements
5. **Foster** a security-positive environment
6. **Review** performance in relation to business outcomes

### Framework Selection Criteria

🎯 **Choosing the Right Framework**
Consider:
- **Industry requirements**: What do regulators expect?
- **Organizational maturity**: Can you implement it?
- **Business model**: Does it fit your operations?
- **Resources available**: Do you have the expertise?

### Due Care/Diligence in Frameworks

All frameworks require both:
- **Due Care**: Implementing the controls
- **Due Diligence**: Documenting compliance',
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 5,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 6: Metrics & Measurement (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Metrics & Measurement

### Key Performance Indicators (KPIs)

📈 **Security KPIs Aligned to Business**
- **Operational**: System uptime, incident response time
- **Financial**: Cost per incident, ROI on security investments
- **Compliance**: Audit findings, regulatory violations
- **Strategic**: Risk reduction, competitive advantage

### Key Risk Indicators (KRIs)

⚠️ **Early Warning Signals**
- **Technical**: Unpatched systems, failed logins
- **Process**: Policy exceptions, training completion
- **External**: Threat intelligence, industry breaches
- **Business**: Third-party risks, M&A activity

### Balanced Scorecard Approach

🎯 **Four Perspectives**:
1. **Financial**: Security ROI and cost optimization
2. **Customer**: Trust and satisfaction metrics
3. **Internal Process**: Efficiency and effectiveness
4. **Learning & Growth**: Team capabilities and innovation

### Reporting to Leadership

📊 **Executive Communication**
- Use business language, not technical jargon
- Focus on risk and business impact
- Provide trends, not just snapshots
- Include actionable recommendations

### Measuring Due Care Effectiveness

✅ **Due Care Metrics**:
- Control implementation rate
- Vulnerability remediation time
- Security training completion
- Incident response performance

📋 **Due Diligence Metrics**:
- Documentation completeness
- Audit trail availability
- Policy review frequency
- Evidence retention compliance',
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 6,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 7: Quiz - Framework Application (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question' => 'A financial services company implements all controls required by SOX but fails to maintain testing documentation. During an audit, they cannot prove the controls were operating effectively. What is the primary governance failure?',
                    'options' => [
                        'They selected the wrong governance framework',
                        'They failed to implement adequate controls',
                        'They demonstrated due care but not due diligence',
                        'They didn\'t align security with business objectives',
                    ],
                    'correct_options' => ['They demonstrated due care but not due diligence'],
                    'justifications' => [
                        'Wrong! SOX is appropriate for financial services. The framework choice was correct.',
                        'Wrong! They implemented all required controls. The implementation was complete.',
                        'Correct! Implementing controls shows due care, but without testing documentation they lack due diligence and cannot prove the controls worked.',
                        'Wrong! SOX compliance directly supports business objectives in financial services.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 7,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 8: Due Care & Due Diligence - Executive Level (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Due Care & Due Diligence - Executive Level

### Director & Officer Liability

⚖️ **Personal Liability for Security Failures**

**Caremark Doctrine** (In re Caremark, 1996)
- Directors must ensure adequate information and reporting systems
- \"Sustained or systematic failure\" to exercise oversight = breach of duty
- Personal liability for losses resulting from compliance failures

**Modern Applications**:
- Yahoo: Directors sued for inadequate breach response
- Equifax: Executives faced personal liability claims
- Target: Board scrutinized for security oversight

### Demonstrating Due Care to Boards & Regulators

**Board-Level Evidence**:
- Regular security briefings with documented attendance
- Board-approved security strategy and risk appetite
- Evidence of security consideration in major decisions
- Third-party assessments and management responses

---

### 🔥 Firewall Lifecycle: Strategic Board Perspective

| **Strategic Question** | **Due Care Evidence** | **Due Diligence Documentation** |
|------------------------|----------------------|----------------------------------|
| **Investment Decision**<br>\"Is firewall investment aligned with risk?\" | • Risk-based selection process<br>• Business case with ROI<br>• Vendor risk assessment | • Board approval minutes<br>• Risk assessment reports<br>• Strategic alignment docs |
| **Operational Oversight**<br>\"How do we know it's effective?\" | • 24/7 SOC monitoring<br>• Regular penetration testing<br>• Incident response capability | • Monthly board metrics<br>• Audit committee reports<br>• Third-party attestations |
| **Compliance Assurance**<br>\"What's our regulatory exposure?\" | • Compliance program<br>• Regular assessments<br>• Remediation processes | • Compliance certificates<br>• Audit trails for regulators<br>• Legal opinion letters |
| **M&A Considerations**<br>\"What's the security debt?\" | • Due diligence process<br>• Integration planning<br>• Risk quantification | • DD findings reports<br>• Integration roadmaps<br>• Board risk briefings |

### M&A Security Due Diligence

**Acquisition Assessment Framework**:
1. **Technical Due Diligence**
   - Current security posture evaluation
   - Vulnerability assessment results
   - Architecture and design review
   
2. **Compliance Due Diligence**
   - Regulatory compliance status
   - Outstanding violations or fines
   - Audit findings and remediation
   
3. **Financial Due Diligence**
   - Security debt quantification
   - Breach liability assessment
   - Insurance coverage evaluation

**Real Example**: Verizon-Yahoo Deal
- Initial price: $4.83 billion
- Post-breach discovery: Reduced by $350 million
- Lesson: Inadequate due diligence = massive financial impact

### International Standards

**Cross-Border Considerations**:
- **EU**: GDPR requires demonstrable accountability
- **US**: Sector-specific with increasing personal liability
- **APAC**: Varying maturity but converging on accountability
- **Global**: Trend toward board-level security responsibility

**Key Principle**: Due care and diligence requirements follow the strictest applicable standard",
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 8,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 9: Strategic Planning (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Strategic Planning

### Security Strategy Development

🎯 **Creating Business-Aligned Security Strategy**

**Strategic Components**:
1. **Vision**: Where security will take the organization
2. **Mission**: How security enables business success
3. **Objectives**: Specific, measurable security goals
4. **Initiatives**: Programs to achieve objectives
5. **Metrics**: How success will be measured

### Roadmap Creation

📍 **Multi-Year Security Roadmap**
- **Year 1**: Foundation (governance, basic controls)
- **Year 2**: Maturation (advanced controls, automation)
- **Year 3**: Optimization (AI/ML, zero trust)
- **Ongoing**: Continuous improvement

**Roadmap Considerations**:
- Business growth plans
- Technology transformation
- Regulatory changes
- Threat landscape evolution

### Resource Allocation

💰 **Strategic Investment Planning**
- **People**: Skills and headcount planning
- **Process**: Methodology and framework investment
- **Technology**: Tool and platform decisions
- **Partners**: Outsourcing and managed services

### Due Care in Strategic Decisions

**Strategic Due Care Examples**:
- Considering security in all business initiatives
- Allocating appropriate resources to security
- Planning for emerging threats and technologies
- Building security into digital transformation

**Documentation Requirements**:
- Strategic planning documents
- Board presentation materials
- Budget approvals and justifications
- Progress tracking and reporting',
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 9,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 10: Board Engagement (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Board Engagement

### Presenting to Executives

🎯 **Effective Board Communication**

**Structure for Security Presentations**:
1. **Executive Summary** (1 slide)
   - Current state, key risks, recommendations
2. **Risk Dashboard** (2-3 slides)
   - Heat map, trends, peer comparison
3. **Initiatives Update** (2-3 slides)
   - Progress, challenges, resource needs
4. **Financial Impact** (1-2 slides)
   - Costs, savings, risk reduction value
5. **Recommendations** (1 slide)
   - Specific asks with business justification

**Communication Best Practices**:
- Lead with business impact, not technology
- Use analogies directors understand
- Provide context with industry benchmarks
- Always include time for questions

### Risk Appetite Discussions

⚖️ **Facilitating Risk Decisions**
- Define risk in business terms
- Present risk/reward trade-offs
- Provide decision frameworks
- Document risk acceptance

### Cyber Insurance and Due Care

🛡️ **Insurance as Risk Transfer**
- Insurers require evidence of due care
- Premiums reflect security maturity
- Coverage depends on controls
- Claims require due diligence documentation

### Director Responsibilities

📋 **Board Oversight Duties**:
1. **Duty of Care**: Make informed decisions
2. **Duty of Loyalty**: Act in company's interest
3. **Business Judgment Rule**: Protection if acting reasonably
4. **Oversight Obligation**: Ensure monitoring systems exist

**Red Flags for Directors**:
- No regular security updates
- Missing security metrics
- Unaddressed audit findings
- Lack of incident response plan",
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 10,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 11: Quiz - Strategic Governance (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question' => 'Following a major breach at a competitor, your board asks whether the company could face similar issues. You know several critical vulnerabilities exist but patches are delayed due to budget constraints. What is the most appropriate response considering due care and director liability?',
                    'options' => [
                        'Assure the board that your security is better than the competitor\'s',
                        'Explain that patches are planned for next quarter when budget allows',
                        'Present the vulnerabilities, associated risks, and options for the board to consider',
                        'Suggest purchasing cyber insurance to transfer the risk',
                    ],
                    'correct_options' => ['Present the vulnerabilities, associated risks, and options for the board to consider'],
                    'justifications' => [
                        'Wrong! This would be misleading the board and could result in personal liability if a breach occurs.',
                        'Wrong! Acknowledging delays without presenting options fails to enable informed board decision-making.',
                        'Correct! Full disclosure with options enables the board to make informed decisions, satisfying due care obligations and protecting against liability claims.',
                        'Wrong! Insurance is one option but presenting it as the only solution fails to address the underlying due care obligation.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 11,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 12: Case Studies (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Case Studies: Due Care & Due Diligence in Action

### Beginner Case: Small Business Ransomware

💼 **Basic Due Care & Due Diligence Example**
- **What Happened**: Local accounting firm hit with ransomware, lost client tax records
- **Due Care Failure**: 
  - No regular backups configured
  - Antivirus software installed but never updated
  - No employee security training
- **Due Diligence Failure**: 
  - No documentation of security measures
  - No testing of backup restoration
  - No record of software updates
- **Simple Lesson**: It's not enough to have security tools - you must maintain them (due care) AND document that you did (due diligence)

---

### Intermediate Case: Equifax Breach (2017)

⚖️ **Regulatory Penalties for Negligence**
- **What Happened**: 147 million records exposed via unpatched vulnerability
- **Due Care Failures**:
  - Known critical patch not applied for months
  - Expired certificates blocked security scanning
  - Inadequate network segmentation
- **Due Diligence Failures**:
  - No comprehensive asset inventory
  - Incomplete vulnerability scanning records
  - Poor documentation of security decisions
- **Penalties**: $700M+ in fines, executive departures, ongoing oversight
- **Key Lesson**: Having a patch process isn't enough - you must execute and document

---

### Advanced Case: Caremark Doctrine & Cyber

🏛️ **Board Liability for Security Oversight**

**In re Caremark (1996) - Original Case**:
- Healthcare company failed to prevent Medicare fraud
- Court ruled directors liable for lack of oversight systems
- Established duty to implement monitoring and reporting

**Modern Application - Yahoo Breaches**:
- **Situation**: 3 billion accounts compromised (2013-2014)
- **Board Failures**:
  - No board-level security committee
  - Inadequate breach reporting to board
  - Delayed disclosure decisions
- **Consequences**:
  - Shareholder derivative lawsuits
  - SEC charges against company
  - $350M reduction in sale price to Verizon
  - Personal liability claims against directors

**Marchand v. Barnhill (2019) - Blue Bell Ice Cream**:
- Expanded Caremark to include oversight of \"mission critical\" risks
- For many companies, cybersecurity is now \"mission critical\"
- Boards must ensure monitoring systems for critical risks

**Key Takeaways for Directors**:
1. Ensure regular board-level security reporting
2. Document security discussions in minutes
3. Act on red flags and expert recommendations
4. Verify management representations independently

---

### Industry Best Practices

✅ **What Leading Organizations Do**:
- **Regular Board Engagement**: Quarterly security updates minimum
- **Independent Validation**: Third-party assessments annually
- **Clear Documentation**: Decision rationale and risk acceptance
- **Continuous Improvement**: Lessons learned and implemented
- **Proactive Stance**: Anticipating threats, not just reacting",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 12,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 13: Summary (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Summary: Governance Alignment & Due Care/Due Diligence

### 🎯 Key Takeaways

#### Governance Alignment
- **Security must enable business**, not hinder it
- **Alignment creates value** beyond just protection
- **Metrics must connect** to business outcomes
- **Communication is critical** at all levels

#### Due Care & Due Diligence
- **Due Care = Doing the right things** (implementing controls)
- **Due Diligence = Proving you did them** (documentation)
- **Both are required** for legal defensibility
- **They work together**, not separately

---

### 📊 Governance Alignment Checklist

#### For Beginners:
- [ ] Understand your organization's mission and goals
- [ ] Identify how security supports those goals
- [ ] Implement basic security controls (due care)
- [ ] Document what you've done (due diligence)
- [ ] Communicate value in business terms

#### For Intermediate Practitioners:
- [ ] Select appropriate governance framework
- [ ] Develop KPIs tied to business objectives
- [ ] Implement comprehensive controls with documentation
- [ ] Build relationships with business stakeholders
- [ ] Create regular reporting mechanisms

#### For Advanced/Executive Level:
- [ ] Establish board-level security governance
- [ ] Integrate security into strategic planning
- [ ] Ensure director oversight obligations are met
- [ ] Build security into M&A processes
- [ ] Prepare for regulatory scrutiny

---

### 🔥 The Firewall Example Revisited

Throughout this topic, we used firewall lifecycle management to illustrate due care and due diligence at every level:

- **Beginners** learned the basic concept: Do it right, document it
- **Intermediate** practitioners saw the full technical lifecycle
- **Advanced** executives understood board-level implications

This same pattern applies to ALL security controls and governance decisions.

---

### 💡 Final Wisdom

**For CISSP Exam Success**:
1. **Know the definitions**: Due care vs. due diligence
2. **Understand the legal implications**: Negligence and liability
3. **Apply to scenarios**: What would reasonable security look like?
4. **Consider all stakeholders**: Technical, business, and legal

**For Real-World Application**:
1. **Start with business objectives** - always
2. **Implement thoughtfully** - due care
3. **Document thoroughly** - due diligence
4. **Communicate effectively** - in business language
5. **Improve continuously** - learn from incidents

**Remember**: Governance alignment isn't a one-time activity - it's an ongoing process of ensuring security enables business success while managing risk appropriately.",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 13,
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

        $this->command->info('✓ Created '.count($blocks).' study note blocks with comprehensive Due Care & Due Diligence content');
    }
}
