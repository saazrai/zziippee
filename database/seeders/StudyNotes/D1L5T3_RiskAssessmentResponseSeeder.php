<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L5T3_RiskAssessmentResponseSeeder extends Seeder
{
    /**
     * Domain 1, Lesson 5, Topic 3: Risk Assessment & Response
     *
     * This seeder creates study notes for risk analysis, assessment methodologies,
     * response strategies, control implementation, and control assessments.
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 5, Topic 3: Risk Assessment & Response...');

        // Find the topic by its natural identifier
        $topicId = $this->getTopicIdByCode('Risk Assessment Response');
        if (! $topicId) {
            $this->command->error('❌ Topic Risk Assessment Response not found. Please run CISSPSeeder first.');

            return;
        }

        // Create or get the study note for this topic
        $studyNoteId = $this->createStudyNote($topicId, 'Risk Assessment & Response', 'Master comprehensive risk analysis, assessment methodologies, response strategies, and control implementation for effective organizational risk management.');

        $timestamp = now();

        // Study Note Blocks
        $studyNoteBlocks = [
            // Introduction: Introduction & Learning Objectives (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "# Risk Assessment & Response

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Learning Goals:**
- **Conduct** comprehensive risk analysis and assessment
- **Apply** qualitative and quantitative assessment methodologies
- **Develop** appropriate risk response and treatment strategies
- **Select** and implement preventive, detective, and corrective controls
- **Perform** effective control assessments for security and privacy

---

## Why Risk Assessment & Response Matters

Risk assessment transforms abstract threats into actionable decisions. It's the bridge between:
- **Knowing** risks exist → **Quantifying** their impact
- **Understanding** vulnerabilities → **Prioritizing** responses
- **Identifying** controls → **Implementing** solutions

Without proper assessment and response, organizations are:
- 🎯 **Shooting in the dark**: Wasting resources on wrong risks
- 💸 **Overspending**: Implementing unnecessary controls
- 🚨 **Underprotected**: Missing critical vulnerabilities

---

### What You'll Learn

- Qualitative vs quantitative risk assessment techniques
- Risk response strategies (Accept, Avoid, Transfer, Mitigate)
- Control types and their proper application
- Control assessment methodologies
- Cybersecurity insurance considerations",
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 2: Risk Assessment Fundamentals (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Understanding Risk Assessment Basics

### 🎯 What is Risk Assessment?

**Risk Assessment** is the process of identifying, analyzing, and evaluating risks to determine their potential impact and likelihood.

### 📊 Risk Assessment Components

| **Component** | **Description** | **Example** |
|--------------|----------------|------------|
| **Risk Identification** | Finding potential risks | Data breach, system failure |
| **Risk Analysis** | Understanding risk characteristics | How likely? How bad? |
| **Risk Evaluation** | Comparing against criteria | Above/below tolerance? |
| **Risk Prioritization** | Ranking by importance | Critical → Low priority |

### 🔍 Risk Assessment Approaches

**1. Qualitative Assessment**
- Uses descriptive scales (High, Medium, Low)
- Based on expert judgment
- Faster and easier
- Good for initial assessments

**Example Scale**:
| **Likelihood** | **Description** |
|---------------|-----------------|
| Very High (5) | Almost certain to occur |
| High (4) | Likely to occur |
| Medium (3) | Possible to occur |
| Low (2) | Unlikely to occur |
| Very Low (1) | Rare occurrence |

**2. Quantitative Assessment**
- Uses numeric values and calculations
- Based on data and statistics
- More precise but complex
- Requires good historical data

**Key Formulas**:
- **SLE** (Single Loss Expectancy) = Asset Value × Exposure Factor
- **ARO** (Annual Rate of Occurrence) = Expected frequency per year
- **ALE** (Annual Loss Expectancy) = SLE × ARO

### 💡 Simple Risk Matrix

```
Impact →     Low    Medium    High    Critical
Likelihood ↓
Very High    Med    High     Crit     Crit
High         Low    Med      High     Crit
Medium       Low    Med      Med      High
Low          Low    Low      Med      High
Very Low     Low    Low      Low      Med
```

### 🎪 Risk Appetite vs Risk Tolerance

- **Risk Appetite**: Amount of risk organization seeks
- **Risk Tolerance**: Amount of risk organization can handle
- **Risk Capacity**: Maximum risk organization can bear

**Example**: 
- Appetite: \"We'll accept moderate risk for innovation\"
- Tolerance: \"We can handle up to $1M loss\"
- Capacity: \"$5M loss would bankrupt us\"",
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 3: Qualitative Risk Assessment (Beginner/Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Qualitative Risk Assessment in Detail

### 📋 Qualitative Assessment Process

**Step 1: Asset Identification**
- Information assets
- Physical assets
- Personnel
- Services
- Reputation

**Step 2: Threat Identification**
- Natural disasters
- Human threats (intentional/unintentional)
- Technical failures
- Environmental factors

**Step 3: Vulnerability Assessment**
- Missing patches
- Weak configurations
- Process gaps
- Training deficiencies

**Step 4: Risk Determination**
- Likelihood rating
- Impact rating
- Risk level calculation

### 🎯 Risk Scenarios

**Scenario Development**:
```
Asset + Threat + Vulnerability = Risk Scenario

Example:
Customer Database + Hacker + Unpatched SQL Server = Data Breach Risk
```

### 📊 Impact Categories

| **Category** | **Low** | **Medium** | **High** | **Critical** |
|-------------|---------|------------|----------|--------------|
| **Financial** | <$10K | $10K-$100K | $100K-$1M | >$1M |
| **Reputation** | Minor | Local news | National news | International |
| **Operations** | <1 hour | 1-8 hours | 1-3 days | >3 days |
| **Legal** | Warning | Fine | Lawsuit | Criminal |
| **Safety** | First aid | Medical | Hospitalization | Loss of life |

### 🔍 Qualitative Techniques

**1. Delphi Method**
- Anonymous expert opinions
- Multiple rounds
- Consensus building
- Reduces bias

**2. Brainstorming**
- Group ideation
- No criticism during
- Build on ideas
- Document everything

**3. SWOT Analysis**
- Strengths
- Weaknesses
- Opportunities
- Threats

**4. Checklist Method**
- Pre-defined risks
- Industry standards
- Compliance requirements
- Historical data

### ✅ Advantages
- Quick to perform
- Easy to understand
- No complex math
- Good for communication
- Flexible approach

### ❌ Disadvantages
- Subjective
- Inconsistent
- Hard to compare
- No cost-benefit
- Depends on expertise',
                ]),
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 4: Quiz - Qualitative Assessment (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'During a qualitative risk assessment, you identify a risk with "High" likelihood and "Critical" impact. The organization\'s risk appetite is "Moderate" for operational risks. What should be your PRIMARY recommendation?',
                    'options' => [
                        'Accept the risk since qualitative assessments are subjective',
                        'Transfer the risk through insurance coverage',
                        'Implement controls to reduce likelihood or impact',
                        'Conduct a quantitative assessment for more precision',
                    ],
                    'correct_options' => ['Implement controls to reduce likelihood or impact'],
                    'justifications' => [
                        'Incorrect! Accepting a risk with Critical impact contradicts the organization\'s Moderate risk appetite. High/Critical risks must be treated, not accepted.',
                        'Incorrect! While insurance (transfer) might be part of the solution, it doesn\'t address the root cause of the risk. It only transfers financial impact.',
                        'Correct! A risk with High likelihood and Critical impact exceeds the organization\'s Moderate risk appetite and requires treatment. Implementing controls to reduce either likelihood or impact is the primary response.',
                        'Incorrect! Switching to quantitative assessment delays necessary action. The qualitative assessment already shows the risk exceeds appetite and needs immediate treatment.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['beginner']),
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 5: Quantitative Risk Assessment (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Quantitative Risk Assessment

### 📊 Quantitative Fundamentals

**Key Concepts**:
- Uses numerical values
- Based on statistical data
- Provides monetary impact
- Enables cost-benefit analysis

### 🧮 Essential Calculations

**Single Loss Expectancy (SLE)**
```
SLE = Asset Value (AV) × Exposure Factor (EF)

Example:
Server worth $50,000
Flood would destroy 60% of value
SLE = $50,000 × 0.6 = $30,000
```

**Annual Rate of Occurrence (ARO)**
```
ARO = Number of times event expected per year

Example:
Historical data shows flooding every 25 years
ARO = 1/25 = 0.04
```

**Annual Loss Expectancy (ALE)**
```
ALE = SLE × ARO

Example:
ALE = $30,000 × 0.04 = $1,200/year
```

### 💰 Cost-Benefit Analysis

**Control Cost Justification**:
```
If ALE without control = $50,000
And ALE with control = $5,000
Then Annual benefit = $45,000

If control costs $30,000/year:
ROI = ($45,000 - $30,000) / $30,000 = 50%
```

### 📈 Probability Distributions

**Common Distributions**:
1. **Normal (Bell Curve)**: Most events
2. **Poisson**: Rare events
3. **Binomial**: Success/failure
4. **Exponential**: Time between events

### 🎲 Monte Carlo Simulation

**Process**:
1. Define variable ranges
2. Generate random scenarios
3. Calculate outcomes
4. Analyze distribution
5. Determine confidence levels

**Example Output**:
- 95% confidence: Loss < $500K
- 50% confidence: Loss < $200K
- 5% confidence: Loss < $50K

### 📊 Quantitative vs Qualitative

| **Aspect** | **Qualitative** | **Quantitative** |
|-----------|----------------|------------------|
| **Output** | High/Med/Low | Dollar amounts |
| **Time** | Quick | Time-intensive |
| **Data** | Expert opinion | Historical data |
| **Accuracy** | Subjective | Objective |
| **Use Case** | Initial assessment | Budget decisions |',
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 5,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 6: Risk Response Strategies (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => "## Risk Response Strategies

### 🎯 The Four Primary Responses

**1. Risk Avoidance (Terminate)**
- Eliminate the risk entirely
- Stop the risky activity
- Choose alternative approach

*Example*: Don't collect SSNs if not needed

**2. Risk Mitigation (Treat)**
- Reduce likelihood or impact
- Implement security controls
- Most common response

*Example*: Install firewall to reduce intrusion risk

**3. Risk Transfer (Transfer)**
- Shift risk to third party
- Insurance, outsourcing
- Contractual agreements

*Example*: Cyber insurance for breach costs

**4. Risk Acceptance (Tolerate)**
- Acknowledge and accept
- Within risk appetite
- Document decision

*Example*: Accept risk of minor website defacement

### 🔄 Advanced Response Strategies

**Risk Sharing**
- Distribute among multiple parties
- Joint ventures
- Industry consortiums

**Risk Enhancement** (Positive Risk)
- Increase positive risk exposure
- Pursue opportunities
- Strategic initiatives

**Risk Exploitation**
- Ensure positive risks occur
- Maximize opportunities
- Competitive advantage

### 💼 Cybersecurity Insurance

**Coverage Types**:
- First-party losses (your costs)
- Third-party liability (lawsuits)
- Business interruption
- Cyber extortion
- Data restoration

**Key Considerations**:
- Coverage limits
- Deductibles
- Exclusions
- Incident response requirements
- Security requirements

**Common Exclusions**:
- War and terrorism
- Intentional acts
- Prior known issues
- Failure to patch
- Regulatory fines

### 📋 Response Selection Criteria

| **Factor** | **Consideration** |
|-----------|------------------|
| **Cost** | Response cost vs risk cost |
| **Effectiveness** | Risk reduction achieved |
| **Feasibility** | Technical possibility |
| **Time** | Implementation timeline |
| **Side Effects** | Unintended consequences |
| **Compliance** | Regulatory requirements |

### 🎯 Residual Risk

**Definition**: Risk remaining after treatment

**Calculation**:
```
Inherent Risk - Control Effectiveness = Residual Risk
```

**Management**:
- Must be within tolerance
- Requires formal acceptance
- Monitor continuously
- Re-assess periodically",
                ]),
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'sort_order' => 6,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 7: Quiz - Risk Response (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'A financial services company calculates that a potential data breach has an ALE of $2 million. They can implement controls costing $500,000 annually that would reduce the ALE to $300,000. Alternatively, they can purchase cyber insurance for $400,000 annually that covers up to $5 million in breach costs. What is the BEST risk response strategy?',
                    'options' => [
                        'Accept the risk since insurance is available',
                        'Implement controls only for better risk reduction',
                        'Purchase insurance only as it\'s cheaper',
                        'Implement controls AND purchase insurance for residual risk',
                    ],
                    'correct_options' => ['Implement controls AND purchase insurance for residual risk'],
                    'justifications' => [
                        'Incorrect! Accepting a $2M annual risk when cost-effective mitigation is available would be negligent, especially for a regulated financial services company.',
                        'Incorrect! While controls provide excellent ROI ($1.7M reduction for $500K), insurance for residual risk adds important protection against catastrophic losses.',
                        'Incorrect! Insurance alone doesn\'t reduce the actual risk likelihood or impact, it only transfers financial consequences. Controls are needed to reduce risk.',
                        'Correct! The best strategy combines mitigation and transfer. Controls reduce ALE by $1.7M for $500K, and insurance covers the residual $300K risk plus catastrophic protection. This layered approach provides comprehensive protection.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['intermediate']),
                'sort_order' => 7,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 8: Control Types and Implementation (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Control Types and Implementation

### 🛡️ Control Categories by Function

**1. Preventive Controls**
- Stop incidents before they occur
- Examples: Access controls, encryption, firewalls
- Most cost-effective

**2. Detective Controls**
- Identify incidents when they occur
- Examples: IDS, logging, monitoring
- Enable response

**3. Corrective Controls**
- Fix problems after detection
- Examples: Patching, incident response, backup restoration
- Minimize damage

**4. Deterrent Controls**
- Discourage threats
- Examples: Security cameras, warning banners
- Psychological impact

**5. Compensating Controls**
- Alternative when primary unavailable
- Examples: Manual processes, additional monitoring
- Temporary or permanent

**6. Recovery Controls**
- Restore to normal operations
- Examples: Backups, DR sites, redundancy
- Business continuity

### 📊 Control Types by Nature

| **Type** | **Examples** | **Characteristics** |
|----------|-------------|-------------------|
| **Technical** | Firewall, IDS, encryption | Automated, consistent |
| **Administrative** | Policies, training, audits | People-dependent |
| **Physical** | Locks, guards, fences | Tangible barriers |

### 🔄 Defense in Depth

**Layered Security Model**:
```
Layer 1: Policies (Administrative)
Layer 2: Physical Security
Layer 3: Perimeter (Network)
Layer 4: Network (Internal)
Layer 5: Host (Endpoint)
Layer 6: Application
Layer 7: Data
```

### 💡 Control Selection Matrix

| **Risk Level** | **Preventive** | **Detective** | **Corrective** |
|---------------|---------------|--------------|----------------|
| **Critical** | Mandatory | Mandatory | Mandatory |
| **High** | Mandatory | Mandatory | Recommended |
| **Medium** | Recommended | Mandatory | Optional |
| **Low** | Optional | Recommended | Optional |

### 🎯 Control Effectiveness Metrics

**Key Performance Indicators (KPIs)**:
- Control failure rate
- Incident detection time
- False positive rate
- Coverage percentage
- Cost per incident prevented

**Measurement Methods**:
1. Control testing
2. Penetration testing
3. Audit findings
4. Incident analysis
5. Metrics dashboards

### 📈 Control Optimization

**Factors to Consider**:
- Risk reduction achieved
- Total cost of ownership
- Operational impact
- User experience
- Maintenance requirements
- Integration complexity',
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 8,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 9: Control Assessment (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Control Assessment Methodologies

### 🔍 Control Assessment Overview

**Purpose**:
- Verify control implementation
- Measure control effectiveness
- Identify control gaps
- Ensure continuous improvement

### 📋 Assessment Types

**1. Design Assessment**
- Reviews control architecture
- Checks alignment with objectives
- Validates control selection
- Paper-based review

**2. Implementation Assessment**
- Confirms controls are deployed
- Verifies configuration
- Checks operational status
- Technical validation

**3. Operating Effectiveness**
- Tests control performance
- Measures actual risk reduction
- Validates over time period
- Evidence-based

### 🎯 Assessment Methodologies

**NIST SP 800-53A Approach**:
1. **Examine**: Review documentation
2. **Interview**: Talk to personnel
3. **Test**: Technical verification

**ISO 27001 Approach**:
- Management review
- Internal audit
- External audit
- Continuous monitoring

**COBIT Assessment**:
- Maturity levels (0-5)
- Process capability
- Control objectives
- Metrics and measures

### 📊 Control Testing Methods

| **Method** | **Description** | **When to Use** |
|-----------|---------------|----------------|
| **Inquiry** | Ask control operators | Initial understanding |
| **Observation** | Watch control operation | Verify procedures |
| **Inspection** | Review evidence | Audit trail validation |
| **Re-performance** | Repeat control steps | Highest assurance |

### 🔄 Continuous Control Monitoring

**Automated Monitoring**:
- Real-time dashboards
- Exception reporting
- Trend analysis
- Predictive analytics

**Key Metrics**:
```
Control Effectiveness = (Risks Mitigated / Total Risks) × 100
Control Efficiency = Risk Reduction / Control Cost
Control Coverage = Protected Assets / Total Assets
```

### 📈 Control Maturity Model

**Level 0 - Non-existent**: No controls
**Level 1 - Initial**: Ad hoc controls
**Level 2 - Repeatable**: Documented controls
**Level 3 - Defined**: Standardized controls
**Level 4 - Managed**: Measured controls
**Level 5 - Optimized**: Continuous improvement

### 💡 Assessment Reporting

**Report Components**:
- Executive summary
- Scope and methodology
- Findings and observations
- Risk ratings
- Recommendations
- Management response',
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 9,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 10: Quiz - Control Assessment (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'quiz',
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'During a control assessment, you discover that a critical preventive control (data encryption) is properly designed but only implemented on 60% of databases due to performance concerns. The remaining 40% contain equally sensitive data. What is the MOST appropriate assessment conclusion?',
                    'options' => [
                        'Control is effective since majority is protected',
                        'Control is partially effective; note the exception',
                        'Control is ineffective due to incomplete implementation',
                        'Control is effective with compensating measures needed',
                    ],
                    'correct_options' => ['Control is ineffective due to incomplete implementation'],
                    'justifications' => [
                        'Incorrect! A control protecting only 60% of sensitive data cannot be considered effective. The 40% gap represents unacceptable exposure for critical assets.',
                        'Incorrect! "Partially effective" understates the severity. Critical preventive controls must be consistently applied to all applicable assets to be effective.',
                        'Correct! A critical preventive control must be consistently applied across all applicable assets. Having 40% of sensitive databases unencrypted represents a significant control failure requiring immediate remediation.',
                        'Incorrect! Compensating measures don\'t make an incomplete control effective. The control itself must be fully implemented or formally excepted through risk acceptance.',
                    ],
                ]),
                'difficulty_levels' => json_encode(['advanced']),
                'sort_order' => 10,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],

            // Block 11: Practical Application (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'type' => 'text',
                'content' => json_encode([
                    'markdown' => '## Putting It All Together: Case Study

### 🏢 Scenario: Healthcare Provider Risk Assessment

**Context**: Regional hospital with 500 beds, electronic health records (EHR), and telemedicine services

### 📋 Step 1: Risk Identification

**Critical Assets**:
- Patient health records (EHR)
- Medical devices (IoT)
- Billing systems
- Telemedicine platform

**Key Threats**:
- Ransomware attacks
- Medical device compromise
- Insider threats
- Third-party breaches

### 📊 Step 2: Risk Assessment

**Quantitative Analysis Example**:
```
Ransomware Attack on EHR:
- Asset Value: $50M (records + operations)
- Exposure Factor: 80% (encryption impact)
- SLE = $50M × 0.8 = $40M
- ARO = 0.3 (industry average)
- ALE = $40M × 0.3 = $12M/year
```

**Qualitative Assessment Matrix**:
| **Risk** | **Likelihood** | **Impact** | **Level** |
|----------|---------------|-----------|-----------|
| Ransomware | High | Critical | Critical |
| Device hack | Medium | High | High |
| Insider theft | Low | High | Medium |
| Vendor breach | Medium | Medium | Medium |

### 🛡️ Step 3: Risk Response

**Ransomware (Critical Risk)**:
- **Avoid**: Air-gap critical systems
- **Mitigate**: EDR, backups, training
- **Transfer**: Cyber insurance
- **Accept**: Small residual risk

**Control Implementation**:
1. **Preventive**: Application whitelisting, email filtering
2. **Detective**: EDR, SIEM, anomaly detection
3. **Corrective**: Incident response team, backup restoration
4. **Recovery**: Offline backups, DR site

### 📈 Step 4: Control Assessment

**Testing Schedule**:
- Monthly: Backup restoration tests
- Quarterly: Phishing simulations
- Annually: Full DR exercise
- Continuous: Security monitoring

**Success Metrics**:
- 99.9% system availability
- <1 hour detection time
- <4 hour recovery time
- 95% staff training completion

### 💡 Lessons Learned

**What Worked**:
- Layered controls reduced single points of failure
- Quantitative analysis justified budget
- Regular testing improved response
- Insurance covered residual risk

**Challenges**:
- Medical device patching limitations
- Balancing security with patient care
- Third-party risk management
- Legacy system vulnerabilities

### 🎯 Key Takeaways

1. **Combine Methods**: Use both qualitative and quantitative
2. **Layer Controls**: No single control is perfect
3. **Test Regularly**: Assumptions need validation
4. **Document Everything**: For compliance and learning
5. **Iterate**: Risk landscape changes constantly',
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
                    'markdown' => "## Summary: Risk Assessment & Response

### 🎯 Key Takeaways

#### Risk Assessment Fundamentals
- **Two Approaches**: Qualitative (descriptive) and Quantitative (numeric)
- **Risk Formula**: Risk = Likelihood × Impact
- **Purpose**: Transform threats into actionable decisions
- **Output**: Prioritized risks with treatment recommendations

#### Qualitative Assessment
- **Scale**: High, Medium, Low ratings
- **Benefits**: Quick, easy to communicate
- **Methods**: Risk matrices, Delphi, SWOT
- **Best For**: Initial assessments, communication

#### Quantitative Assessment
- **Formulas**: SLE = AV × EF, ALE = SLE × ARO
- **Benefits**: Cost-benefit analysis, precise
- **Methods**: Statistical analysis, Monte Carlo
- **Best For**: Budget justification, insurance

#### Risk Response Strategies
- **Avoid**: Eliminate the risk activity
- **Mitigate**: Reduce likelihood or impact
- **Transfer**: Insurance or outsourcing
- **Accept**: Within risk tolerance

#### Control Implementation
- **Types by Function**: Preventive, Detective, Corrective, Deterrent, Compensating, Recovery
- **Types by Nature**: Technical, Administrative, Physical
- **Defense in Depth**: Layered security approach
- **Selection**: Based on risk level and cost-benefit

### 📊 Quick Reference Guide

| **Risk Level** | **Response** | **Control Priority** |
|---------------|-------------|-------------------|
| Critical | Mandatory treatment | All control types |
| High | Required treatment | Preventive + Detective |
| Medium | Recommended treatment | Risk-based selection |
| Low | Optional treatment | Cost-justified only |

### 💡 Best Practices

**Assessment**:
1. Start qualitative, refine with quantitative
2. Include all stakeholders
3. Document assumptions
4. Review regularly
5. Use multiple techniques

**Response**:
1. Align with risk appetite
2. Consider all four strategies
3. Layer controls
4. Monitor effectiveness
5. Adjust as needed

### 🚀 Maturity Progression

**Level 1 - Reactive**:
- Ad hoc assessments
- Incident-driven

**Level 2 - Proactive**:
- Regular assessments
- Basic methodology

**Level 3 - Managed**:
- Formal process
- Metrics tracking

**Level 4 - Optimized**:
- Continuous assessment
- Predictive analytics

### 🎪 Remember for CISSP

1. **Know both methods**: Qualitative and quantitative uses
2. **Memorize formulas**: SLE, ARO, ALE calculations
3. **Understand responses**: When to avoid, mitigate, transfer, accept
4. **Control types**: Match controls to risks appropriately
5. **Business focus**: Risk management serves business objectives

### 🎯 Final Thoughts

Risk assessment and response is not about eliminating all risks—it's about making informed decisions that balance security needs with business objectives. The goal is to:
- **Know** your risks (assessment)
- **Prioritize** what matters (evaluation)
- **Respond** appropriately (treatment)
- **Monitor** effectiveness (assessment)
- **Improve** continuously (maturity)

Remember: Perfect security is impossible; appropriate security is achievable!",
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

        $this->command->info('✓ Created '.count($studyNoteBlocks).' study note blocks for Risk Assessment & Response');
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
                            'Conduct comprehensive risk analysis and assessment',
                            'Develop appropriate risk response and treatment strategies',
                            'Select and implement preventive, detective, and corrective controls',
                            'Perform effective control assessments for security and privacy',
                            'Apply both qualitative and quantitative risk assessment methods',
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
                    'Conduct comprehensive risk analysis and assessment',
                    'Develop appropriate risk response and treatment strategies',
                    'Select and implement preventive, detective, and corrective controls',
                    'Perform effective control assessments for security and privacy',
                    'Apply both qualitative and quantitative risk assessment methods',
                ],
            ], 'study_note_id'),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
