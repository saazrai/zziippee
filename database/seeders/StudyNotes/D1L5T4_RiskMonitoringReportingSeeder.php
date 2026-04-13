<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L5T4_RiskMonitoringReportingSeeder extends Seeder
{
    /**
     * Domain 1, Lesson 5, Topic 4: Risk Monitoring & Reporting
     *
     * This seeder creates study notes for continuous risk monitoring, measurement,
     * reporting (internal/external), and continuous improvement including risk maturity modeling.
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 5, Topic 4: Risk Monitoring & Reporting...');

        // Find the topic by its natural identifier
        $topicId = $this->getTopicIdByCode('Risk Monitoring Reporting');
        if (! $topicId) {
            $this->command->error('❌ Topic Risk Monitoring Reporting not found. Please run CISSPSeeder first.');

            return;
        }

        // Create or get the study note for this topic
        $studyNoteId = $this->createStudyNote($topicId, 'Risk Monitoring & Reporting', 'Master continuous risk monitoring, measurement techniques, internal and external reporting, and risk maturity modeling for organizational advancement.');

        $timestamp = now();

        // Study Note Blocks
        $studyNoteBlocks = [
            // Introduction: Introduction & Learning Objectives (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "# Risk Monitoring & Reporting

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Learning Goals:**
- **Implement** continuous risk monitoring and measurement programs
- **Develop** effective internal and external risk reporting
- **Establish** continuous improvement processes for risk management
- **Apply** risk maturity modeling for organizational advancement
- **Create** risk dashboards and key risk indicators (KRIs)

---

## Why Risk Monitoring & Reporting Matters

Risk management isn't a one-time activity—it's a continuous journey. Without proper monitoring and reporting:
- 🎯 **Blind Spots**: New risks emerge undetected
- 📊 **Stale Data**: Decisions based on outdated information
- 🚨 **Missed Trends**: Patterns go unnoticed until crisis
- 💼 **No Accountability**: Risk ownership becomes unclear

**Effective monitoring and reporting enables**:
- Real-time risk visibility
- Data-driven decision making
- Proactive risk management
- Demonstrated due diligence
- Continuous improvement

---

### What You'll Learn

- Continuous monitoring strategies and technologies
- Key Risk Indicators (KRIs) and metrics
- Internal vs external reporting requirements
- Risk communication techniques
- Risk maturity models and improvement strategies",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 2: Continuous Monitoring Fundamentals (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Understanding Continuous Risk Monitoring

### 🎯 What is Continuous Monitoring?

**Continuous Monitoring** is the ongoing observation and analysis of:
- Risk levels
- Control effectiveness
- Threat landscape changes
- Compliance status
- Security posture

### 📊 Monitoring vs Assessment

| **Aspect** | **Periodic Assessment** | **Continuous Monitoring** |
|-----------|------------------------|--------------------------|
| **Frequency** | Quarterly/Annual | Real-time/Daily |
| **Scope** | Comprehensive | Focused indicators |
| **Cost** | High per assessment | Lower ongoing cost |
| **Detection** | Point-in-time | Trend analysis |
| **Response** | Delayed | Immediate |

### 🔍 What to Monitor

**Risk Categories**:
1. **Strategic Risks**: Business direction changes
2. **Operational Risks**: Process failures
3. **Financial Risks**: Market/credit exposure
4. **Compliance Risks**: Regulatory changes
5. **Technology Risks**: System vulnerabilities
6. **Reputational Risks**: Brand damage

### 📈 Key Risk Indicators (KRIs)

**What are KRIs?**
- Metrics that signal increasing risk exposure
- Early warning system for risk managers
- Forward-looking (vs KPIs which are backward-looking)

**Examples of KRIs**:
| **Risk Area** | **KRI Example** | **Threshold** |
|--------------|----------------|---------------|
| Cybersecurity | Failed login attempts | >100/hour |
| Financial | Days sales outstanding | >60 days |
| Operational | System downtime | >99.9% uptime |
| Compliance | Policy exceptions | >5% |
| Vendor | Critical vendor dependencies | >3 vendors |

### 🎪 Monitoring Frequency

**Real-time**: Security events, system availability
**Daily**: Vulnerability scans, access reviews
**Weekly**: Incident trends, patch status
**Monthly**: Risk scores, compliance metrics
**Quarterly**: Risk appetite alignment
**Annually**: Risk strategy review',
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 3: Risk Measurement Techniques (Beginner/Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Risk Measurement and Metrics

### 📊 Types of Risk Metrics

**1. Exposure Metrics**
- Number of critical vulnerabilities
- Value at risk (VaR)
- Maximum probable loss
- Threat exposure levels

**2. Control Metrics**
- Control effectiveness rate
- Control failure frequency
- Time to detect
- Time to respond

**3. Performance Metrics**
- Risk mitigation progress
- Incident reduction rate
- Cost of risk
- Risk-adjusted returns

### 🎯 Developing Effective KRIs

**SMART Criteria for KRIs**:
- **S**pecific: Clear what's measured
- **M**easurable: Quantifiable data
- **A**chievable: Realistic targets
- **R**elevant: Tied to actual risks
- **T**ime-bound: Defined period

### 📈 Risk Scoring Methods

**1. Simple Scoring**
```
Risk Score = Likelihood × Impact
Example: 4 (High) × 5 (Critical) = 20
```

**2. Weighted Scoring**
```
Risk Score = (L × 0.3) + (I × 0.5) + (V × 0.2)
Where: L=Likelihood, I=Impact, V=Velocity
```

**3. Factor Analysis**
- Multiple factors considered
- Statistical correlation
- Predictive modeling

### 🔍 Measurement Tools

| **Tool Type** | **Purpose** | **Examples** |
|--------------|------------|------------|
| **SIEM** | Security events | Splunk, QRadar |
| **GRC** | Risk management | Archer, MetricStream |
| **Vulnerability** | Technical risks | Qualys, Tenable |
| **Business Intelligence** | Risk analytics | Tableau, Power BI |

### 💡 Common Measurement Challenges

**Challenge 1: Data Quality**
- Solution: Data validation rules
- Automated collection
- Regular audits

**Challenge 2: Too Many Metrics**
- Solution: Focus on critical few
- Executive dashboard
- Tiered reporting

**Challenge 3: Lagging Indicators**
- Solution: Balance with leading indicators
- Predictive analytics
- Trend analysis",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 4: Quiz - KRI Development (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'Which of the following would be the MOST effective Key Risk Indicator (KRI) for monitoring the risk of a data breach through phishing attacks?',
                    'options' => [
                        'Number of security awareness training sessions conducted',
                        'Percentage of emails marked as spam by filters',
                        'Click rate on simulated phishing emails',
                        'Number of reported phishing attempts by users',
                    ],
                    'correct_options' => ['Click rate on simulated phishing emails'],
                    'explanation' => 'Click rate on simulated phishing emails is a leading indicator that directly measures user susceptibility to phishing attacks. It predicts future risk by showing how likely employees are to fall for real phishing attempts. Training sessions (lagging indicator) show effort but not effectiveness. Spam filter rates and reported attempts are useful but don\'t measure actual vulnerability. The click rate provides actionable data for targeted training and risk reduction.',
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 5: Internal Risk Reporting (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Internal Risk Reporting

### 📋 Reporting Framework

**Three Lines Model** (formerly Three Lines of Defense):
1. **First Line**: Operational management (owns risk)
2. **Second Line**: Risk management (oversees risk)
3. **Third Line**: Internal audit (assures risk)

### 🎯 Audience-Based Reporting

**Board of Directors**
- Strategic risk overview
- Risk appetite alignment
- Major risk movements
- Quarterly frequency
- Visual dashboards

**Executive Management**
- Operational risk details
- Risk mitigation progress
- Resource requirements
- Monthly updates
- Action-oriented

**Risk Committee**
- Deep dive analysis
- Emerging risks
- Control effectiveness
- Bi-weekly/Monthly
- Technical details

**Operational Teams**
- Specific risk areas
- Daily/Weekly metrics
- Actionable items
- Real-time alerts

### 📊 Risk Report Components

**Executive Risk Dashboard**:
```
┌─────────────────────────────────────┐
│ Overall Risk Score: 7.2/10 (↑0.3)   │
├─────────────────────────────────────┤
│ Top 5 Risks:                        │
│ 1. Cyber Attack        [████] 9.1   │
│ 2. Data Breach         [███░] 7.8   │
│ 3. Compliance Failure  [███░] 6.5   │
│ 4. System Outage       [██░░] 5.2   │
│ 5. Vendor Failure      [██░░] 4.9   │
├─────────────────────────────────────┤
│ Risk Appetite Status: ⚠️ EXCEEDED    │
│ Open Risk Items: 23 (↑5)           │
│ Overdue Mitigations: 7             │
└─────────────────────────────────────┘
```

### 🔄 Reporting Best Practices

**DO**:
- Use visuals (charts, heat maps)
- Include trends, not just snapshots
- Provide context and benchmarks
- Focus on decision-making
- Include risk velocity

**DON'T**:
- Information overload
- Technical jargon for executives
- Only report bad news
- Hide uncertainties
- Delay critical updates

### 💡 Risk Communication Techniques

**1. Heat Maps**
- Visual risk prioritization
- Easy pattern recognition
- Comparative analysis

**2. Trend Analysis**
- Risk movement over time
- Predictive insights
- Early warning signals

**3. Risk Appetite Gauges**
- Current vs acceptable
- Clear thresholds
- Action triggers

**4. Storytelling**
- Scenario-based
- Business impact focus
- Memorable messages",
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 5,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 6: External Risk Reporting (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## External Risk Reporting

### 🌐 External Stakeholders

**1. Regulators**
- Compliance reports
- Incident notifications
- Risk assessments
- Audit findings

**2. Investors/Shareholders**
- Annual reports (10-K)
- Quarterly updates
- Material risk disclosures
- ESG reporting

**3. Customers**
- Privacy notices
- Security posture
- Incident notifications
- Service availability

**4. Partners/Vendors**
- Risk attestations
- Security certifications
- SLA compliance
- Audit reports

### 📋 Regulatory Reporting Requirements

| **Regulation** | **Report Type** | **Frequency** | **Key Content** |
|---------------|----------------|---------------|-----------------|
| **SOX** | Internal controls | Annual | Control effectiveness |
| **GDPR** | Breach notification | 72 hours | Personal data impact |
| **BASEL III** | Risk exposure | Quarterly | Capital adequacy |
| **HIPAA** | Security assessment | Annual | PHI protection |
| **PCI DSS** | Compliance attestation | Annual | Card data security |

### 🔒 External Reporting Considerations

**Legal Obligations**:
- Materiality thresholds
- Disclosure timelines
- Privileged information
- Forward-looking statements

**Reputation Management**:
- Transparency balance
- Competitive sensitivity
- Crisis communication
- Stakeholder confidence

### 📊 Public Disclosure Frameworks

**1. SEC Cybersecurity Rules**
- Material incident disclosure (8-K)
- Risk management processes (10-K)
- Board oversight description
- Management expertise

**2. ESG Reporting**
- Environmental risks
- Social responsibility
- Governance structure
- Sustainability metrics

**3. Industry Standards**
- ISO 27001 certification
- SOC 2 reports
- NIST compliance
- Industry benchmarks

### 💡 External Reporting Best Practices

**Accuracy**:
- Fact-checked data
- Legal review
- Consistent messaging
- Audit trail

**Timeliness**:
- Meet deadlines
- Rapid incident disclosure
- Regular updates
- Proactive communication

**Transparency**:
- Clear language
- Honest assessment
- Improvement plans
- Contact information',
                ]),
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'sort_order' => 6,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 7: Quiz - Reporting Requirements (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'A publicly traded company experiences a ransomware attack that encrypts customer data but doesn\'t exfiltrate it. The incident is contained within 6 hours with minimal business impact. Under typical regulatory requirements, which reporting obligation is MOST critical?',
                    'options' => [
                        'Immediate press release to maintain transparency',
                        'GDPR 72-hour notification if EU data was affected',
                        'SEC 8-K filing within 4 business days if material',
                        'Annual 10-K update in the next reporting cycle',
                    ],
                    'correct_options' => ['SEC 8-K filing within 4 business days if material'],
                    'justifications' => [
                        'Incorrect! Press releases are optional and should follow, not replace, required regulatory filings. SEC disclosure takes priority for public companies.',
                        'Incorrect! GDPR 72-hour notification applies only if there\'s a "high risk to rights and freedoms." With encryption and no exfiltration, this might not be triggered.',
                        'Correct! SEC requirements mandate filing an 8-K within 4 business days for material cybersecurity incidents. Ransomware affecting customer data could be material to investors.',
                        'Incorrect! 10-K updates are annual reports. Material cybersecurity incidents require immediate 8-K filing, not waiting for the annual report cycle.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 7,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 8: Continuous Improvement Processes (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Continuous Risk Improvement

### 🔄 Improvement Methodologies

**Plan-Do-Check-Act (PDCA)**:
1. **Plan**: Identify improvements
2. **Do**: Implement changes
3. **Check**: Measure results
4. **Act**: Standardize successes

**Six Sigma DMAIC**:
- **D**efine: Problem statement
- **M**easure: Current performance
- **A**nalyze: Root causes
- **I**mprove: Implement solutions
- **C**ontrol: Sustain gains

### 📈 Risk Maturity Models

**Level 1 - Initial**:
- Ad hoc processes
- Reactive approach
- Limited documentation
- Individual heroics

**Level 2 - Repeatable**:
- Basic processes defined
- Some consistency
- Regular assessments
- Department level

**Level 3 - Defined**:
- Standardized processes
- Organization-wide
- Documented procedures
- Regular training

**Level 4 - Managed**:
- Quantitative metrics
- Predictive capabilities
- Automated monitoring
- Continuous improvement

**Level 5 - Optimizing**:
- Innovation focus
- Industry leadership
- Adaptive processes
- Risk-driven culture

### 🎯 Maturity Assessment

**Assessment Dimensions**:
1. **Strategy**: Risk alignment with business
2. **Process**: Standardization and efficiency
3. **Technology**: Automation and tools
4. **People**: Skills and culture
5. **Governance**: Oversight and accountability

**Maturity Scoring Example**:
```
Strategy:    [████░] 4.2/5
Process:     [███░░] 3.1/5
Technology:  [███░░] 3.5/5
People:      [██░░░] 2.8/5
Governance:  [████░] 3.9/5
─────────────────────────
Overall:     [███░░] 3.5/5
```

### 💡 Improvement Initiatives

**Quick Wins** (0-3 months):
- Automate manual reports
- Standardize risk templates
- Implement dashboards
- Quick training sessions

**Medium-term** (3-12 months):
- Integrate risk systems
- Develop KRI library
- Enhance risk culture
- Process optimization

**Long-term** (12+ months):
- Predictive analytics
- AI/ML implementation
- Enterprise integration
- Cultural transformation

### 📊 Measuring Improvement

**Improvement KPIs**:
- Time to identify risks: ↓40%
- Risk assessment cycle time: ↓50%
- Automated vs manual: 80/20
- Risk culture survey: ↑25%
- Repeat findings: ↓60%',
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 8,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 9: Advanced Monitoring Technologies (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Advanced Risk Monitoring Technologies

### 🤖 Artificial Intelligence in Risk Monitoring

**Machine Learning Applications**:
1. **Anomaly Detection**
   - Behavioral analysis
   - Pattern recognition
   - Outlier identification
   - Predictive alerts

2. **Natural Language Processing**
   - Threat intelligence parsing
   - Regulatory change monitoring
   - Sentiment analysis
   - Document analysis

3. **Predictive Analytics**
   - Risk forecasting
   - Trend extrapolation
   - Scenario modeling
   - Early warning systems

### 📊 Real-time Risk Dashboards

**Modern Dashboard Features**:
- Live data feeds
- Drill-down capabilities
- Mobile responsive
- Role-based views
- Alert integration

**Dashboard Architecture**:
```
Data Sources → ETL → Data Lake → Analytics → Visualization
     ↓           ↓        ↓          ↓            ↓
   APIs      Transform  Store    Process      Present
```

### 🔗 Integrated Risk Platforms

**GRC Platform Capabilities**:
- Unified risk repository
- Workflow automation
- Compliance mapping
- Audit management
- Vendor risk integration

**Integration Points**:
- ERP systems
- Security tools
- Compliance databases
- Threat feeds
- Business applications

### 💡 Automation Opportunities

**What to Automate**:
1. **Data Collection**
   - Log aggregation
   - Metric gathering
   - Status updates

2. **Analysis**
   - Risk calculations
   - Trend identification
   - Threshold monitoring

3. **Reporting**
   - Dashboard updates
   - Alert generation
   - Report distribution

4. **Response**
   - Ticket creation
   - Escalation
   - Initial remediation

### 🚀 Future Trends

**Emerging Technologies**:
- Quantum computing impact
- Blockchain for audit trails
- IoT risk monitoring
- 5G enabled sensors
- Edge computing analytics

**Advanced Techniques**:
- Digital twins for risk modeling
- Augmented reality dashboards
- Voice-activated reporting
- Automated risk narratives
- Cognitive risk advisors',
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 9,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 10: Quiz - Maturity Assessment (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'An organization\'s risk monitoring shows: automated data collection (90%), manual risk assessments, quarterly reporting cycles, and reactive incident response. Using a standard maturity model, what level best describes their risk management maturity?',
                    'options' => [
                        'Level 1 (Initial) - Mostly ad hoc processes',
                        'Level 2 (Repeatable) - Basic processes with some automation',
                        'Level 3 (Defined) - Standardized but not optimized',
                        'Level 4 (Managed) - Quantitative and predictive',
                    ],
                    'correct_options' => ['Level 2 (Repeatable) - Basic processes with some automation'],
                    'justifications' => [
                        'Incorrect! Level 1 is ad-hoc with no established processes. This organization has repeatable processes and high automation in data collection.',
                        'Correct! Level 2 maturity is shown by: manual risk assessments, quarterly (not continuous) reporting, and reactive incident response despite 90% automated data collection.',
                        'Incorrect! Level 3 requires standardized processes across ALL areas. Manual assessments and quarterly reporting indicate they haven\'t reached this level.',
                        'Incorrect! Level 4 requires predictive capabilities and continuous monitoring. Their reactive approach and quarterly cycles clearly indicate lower maturity.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 10,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 11: Practical Implementation (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Implementing Risk Monitoring & Reporting

### 🏢 Case Study: Financial Services Firm

**Challenge**: Manual quarterly risk reports, delayed threat detection, inconsistent metrics

### 📋 Implementation Roadmap

**Phase 1: Foundation (Months 1-3)**
- Define KRIs for each risk category
- Standardize risk taxonomy
- Select reporting tools
- Create basic dashboards

**Deliverables**:
- KRI library (50 indicators)
- Risk dashboard prototype
- Reporting templates
- Tool selection matrix

**Phase 2: Automation (Months 4-6)**
- Integrate data sources
- Automate data collection
- Build real-time dashboards
- Implement alerting

**Achievements**:
- 80% automated collection
- Daily risk updates
- Executive dashboard live
- Alert response <1 hour

**Phase 3: Enhancement (Months 7-9)**
- Add predictive analytics
- Enhance visualizations
- Mobile capabilities
- Advanced reporting

**Results**:
- Risk detection: 5 days → 4 hours
- Report generation: 2 weeks → real-time
- False positives: reduced 60%
- Risk visibility: increased 300%

### 📊 Sample KRI Implementation

**Cybersecurity KRIs**:
```
1. Patch Lag Time
   Target: <30 days
   Current: 45 days ⚠️
   Trend: Improving ↗️

2. Phishing Click Rate  
   Target: <5%
   Current: 3.2% ✅
   Trend: Stable →

3. Privileged Access
   Target: <50 accounts
   Current: 67 accounts ⚠️
   Trend: Increasing ↗️
```

### 💡 Lessons Learned

**What Worked**:
1. Executive sponsorship critical
2. Start simple, iterate fast
3. Focus on actionable metrics
4. Automate everything possible
5. Train users continuously

**Challenges Overcome**:
- Data quality issues → validation rules
- Too many metrics → focused on top 20
- Resistance to change → show quick wins
- Technical complexity → phased approach

### 🎯 Success Factors

**People**:
- Risk champions in each department
- Regular training sessions
- Clear accountability
- Reward risk transparency

**Process**:
- Documented procedures
- Regular review cycles
- Escalation paths
- Continuous improvement

**Technology**:
- Integrated platforms
- Automated workflows
- Mobile accessibility
- Scalable architecture',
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
                    'markdown' => "## Summary: Risk Monitoring & Reporting

### 🎯 Key Takeaways

#### Continuous Monitoring
- **Real-time visibility** beats periodic assessments
- **Automated collection** reduces manual effort
- **Key Risk Indicators (KRIs)** provide early warning
- **Trend analysis** reveals patterns
- **Proactive response** prevents escalation

#### Risk Measurement
- **Quantitative metrics** enable comparison
- **SMART KRIs** drive action
- **Multiple perspectives** provide context
- **Leading indicators** predict future
- **Balanced scorecards** show full picture

#### Internal Reporting
- **Audience-specific** content and format
- **Visual dashboards** improve comprehension
- **Actionable insights** drive decisions
- **Regular cadence** maintains awareness
- **Clear escalation** ensures response

#### External Reporting
- **Regulatory compliance** is mandatory
- **Stakeholder needs** vary widely
- **Transparency** builds trust
- **Timeliness** is critical
- **Accuracy** prevents liability

#### Continuous Improvement
- **Maturity models** guide progression
- **PDCA cycle** drives improvement
- **Technology** enables scale
- **Culture** sustains progress
- **Metrics** prove value

### 📊 Quick Reference: Reporting Framework

| **Audience** | **Frequency** | **Focus** | **Format** |
|-------------|--------------|-----------|------------|
| Board | Quarterly | Strategic risks | Dashboard |
| Executives | Monthly | Operational risks | Detailed reports |
| Risk Committee | Bi-weekly | All risks | Technical analysis |
| Operations | Daily | Specific risks | Alerts & metrics |
| Regulators | As required | Compliance | Formal reports |

### 💡 Implementation Checklist

**Phase 1 - Foundation**:
- [ ] Define risk taxonomy
- [ ] Identify key stakeholders
- [ ] Select initial KRIs
- [ ] Create basic templates
- [ ] Establish baselines

**Phase 2 - Build**:
- [ ] Implement monitoring tools
- [ ] Automate data collection
- [ ] Create dashboards
- [ ] Train users
- [ ] Launch pilot

**Phase 3 - Optimize**:
- [ ] Add predictive analytics
- [ ] Enhance automation
- [ ] Integrate systems
- [ ] Measure maturity
- [ ] Continuous improvement

### 🚀 Maturity Journey

**Where to Start**:
1. Assess current state
2. Define target maturity
3. Identify quick wins
4. Build incrementally
5. Measure progress

**Common Pitfalls**:
- Too many metrics
- Poor data quality
- Lack of automation
- No executive support
- Static reporting

### 🎪 Remember for CISSP

1. **Continuous > Periodic**: Modern risk management is real-time
2. **KRIs vs KPIs**: KRIs are forward-looking, KPIs backward
3. **Three Lines Model**: Understand reporting lines
4. **Regulatory Requirements**: Know major reporting obligations
5. **Maturity Models**: Guide organizational advancement

### 🎯 Final Wisdom

Effective risk monitoring and reporting transforms risk management from a compliance exercise into a strategic advantage. The goal is to:
- **See** risks before they materialize
- **Measure** what matters most
- **Communicate** clearly to all stakeholders
- **Improve** continuously
- **Demonstrate** value to the business

Remember: You can't manage what you can't measure, and you can't measure what you don't monitor!",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 12,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ];

        // Delete existing blocks for this study note
        DB::table('study_note_blocks')->where('study_note_id', $studyNoteId)->delete();

        // Insert new blocks
        foreach ($studyNoteBlocks as $block) {
            DB::table('study_note_blocks')->insert($block);
        }

        $this->command->info('✓ Created '.count($studyNoteBlocks).' study note blocks for Risk Monitoring & Reporting');
    }

    /**
     * Get topic ID by code
     */
    private function getTopicIdByCode(string $code): ?int
    {
        return DB::table('topics')->where('code', $code)->value('id');
    }

    /**
     * Create or update study note
     */
    private function createStudyNote(int $topicId, string $title, string $description): string
    {
        $existingId = DB::table('study_notes')
            ->where('studynoteable_type', 'App\\Models\\Topic')
            ->where('studynoteable_id', $topicId)
            ->value('id');

        if ($existingId) {
            DB::table('study_notes')
                ->where('study_note_id', $existingId)
                ->update([
                    'title' => $title,
                    'content' => json_encode([
                        'description' => $description,
                        'learning_objectives' => [
                            'Implement continuous risk monitoring and measurement programs',
                            'Develop effective internal and external risk reporting',
                            'Establish continuous improvement processes for risk management',
                            'Apply risk maturity modeling for organizational advancement',
                            'Create risk dashboards and key risk indicators (KRIs)',
                        ],
                    ]),
                    'updated_at' => now(),
                ]);

            return $existingId;
        }

        return DB::table('study_notes')->insertGetId([
            'studynoteable_type' => 'App\\Models\\Topic',
            'studynoteable_id' => $topicId,
            'title' => $title,
            'content' => json_encode([
                'description' => $description,
                'learning_objectives' => [
                    'Implement continuous risk monitoring and measurement programs',
                    'Develop effective internal and external risk reporting',
                    'Establish continuous improvement processes for risk management',
                    'Apply risk maturity modeling for organizational advancement',
                    'Create risk dashboards and key risk indicators (KRIs)',
                ],
            ], 'study_note_id'),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
