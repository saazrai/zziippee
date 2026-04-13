<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L7T1_BusinessImpactAnalysisSeeder extends Seeder
{
    /**
     * Domain 1, Lesson 7, Topic 1: Business Continuity Requirements & BIA
     *
     * Progressive disclosure covering BIA fundamentals, timing metrics, and implementation
     * All quiz blocks use proper justifications and correct_options format
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 7, Topic 1: Business Continuity Requirements...');

        // Find topic by code
        $topicId = $this->getTopicIdByCode('Business Impact Analysis Dependencies');
        if (! $topicId) {
            $this->command->error('❌ Topic Business Impact Analysis Dependencies not found. Please run CISSPSeeder first.');

            return;
        }

        // Create study note
        $studyNoteId = $this->createStudyNote($topicId, 'Business Continuity Requirements & BIA', 'Comprehensive study of business impact analysis, continuity planning, and critical timing metrics including MTD/MAD, RPO, RTO, and WRT.');

        $studyNoteBlocks = [
            // 1. Introduction with Learning Objectives (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '# Business Continuity Requirements & BIA

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Learning Goals:**
- **Identify** the core components of Business Impact Analysis (BIA) and continuity planning
- **Apply** timing metrics (MTD/MAD, RPO, RTO, WRT) to real business scenarios
- **Analyze** the relationship between business requirements and technical recovery solutions
- **Evaluate** business continuity strategies based on cost, risk, and operational impact
- **Create** comprehensive BIA frameworks that align technical capabilities with business needs

---

## Why Business Continuity Matters

### The Reality of Business Disruption

🚨 **Every organization WILL experience disruptions:**
- Natural disasters (hurricanes, earthquakes, floods)
- Technology failures (system crashes, cyberattacks)
- Human factors (pandemics, key personnel loss)
- Supply chain issues (vendor failures, transportation disruptions)

### The Cost of Unpreparedness

**Without proper planning:**
- ❌ Revenue loss during downtime
- ❌ Customer defection to competitors
- ❌ Regulatory penalties and legal liability
- ❌ Data loss and operational chaos
- ❌ Reputation damage and market confidence loss

**With effective BC planning:**
- ✅ Rapid recovery and minimal business impact
- ✅ Competitive advantage during industry disruptions
- ✅ Regulatory compliance and stakeholder confidence
- ✅ Controlled costs and predictable recovery processes

---

## Business Continuity vs. Disaster Recovery

### Understanding the Scope

**🏢 Business Continuity (BC)**
- **Strategic focus**: Keep business operations running
- **Scope**: People, processes, facilities, suppliers, customers
- **Timeline**: Before, during, and after disruptions
- **Goal**: Minimize business impact and maintain competitiveness

**💻 Disaster Recovery (DR)**
- **Technical focus**: Restore IT systems and data
- **Scope**: Servers, networks, databases, applications
- **Timeline**: After disruption occurs
- **Goal**: Restore technical capabilities to support business

**Key Relationship**: DR enables BC, but BC encompasses much more than just technology recovery!

---

## The Foundation: Business Impact Analysis (BIA)

### 📊 What is BIA?

**Definition**: Systematic process to identify critical business functions, assess the impact of disruptions, and determine recovery priorities and requirements.

#### BIA Core Components

**1. Critical Function Identification**
- What business processes are essential?
- Which systems support critical functions?
- Who are the key personnel required?
- What are the dependencies and relationships?

**2. Impact Assessment**
- Financial impact over time
- Operational impact measurement
- Regulatory and legal consequences
- Reputation and customer impact

**3. Recovery Requirements**
- How quickly must we recover?
- How much data loss is acceptable?
- What resources are needed?
- What are the minimum service levels?

### The BIA Process Flow

```
Business Function Analysis → Impact Assessment → Recovery Requirements → Continuity Strategy
        ↓                          ↓                    ↓                     ↓
   Critical processes        Time-based impacts    Technical requirements   Implementation plan
```',
                ]),
                'type' => 'text',
                'sort_order' => 1,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 2. The Four Critical Timing Metrics (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## The Four Critical Timing Metrics

### 🕐 Understanding Business Continuity Time Windows

Business continuity planning revolves around four critical timing metrics that define recovery requirements and drive solution design.

---

### 1. 🚨 MTD/MAD - Maximum Tolerable Downtime

**Definition**: The maximum amount of time that a mission or business process can be disrupted without causing significant or unacceptable harm to the organization.

**Also Known As**:
- **Maximum Allowable Downtime (MAD)**
- **Maximum Tolerable Downtime (MTD)**
- **Maximum Allowable Outage (MAO)**

#### Key Characteristics

**Business-Driven Metric**
- Set by **senior management** based on business impact
- Considers **financial, operational, and strategic** consequences
- Varies by **business function criticality**
- **Industry-specific** considerations (e.g., financial trading vs. retail)

**Real-World Examples**:
- **Financial trading**: 2-4 hours before major market impact
- **E-commerce**: 4-8 hours before significant revenue loss
- **Manufacturing**: 8-24 hours depending on production cycles
- **Government services**: 24-72 hours based on public impact

---

### 2. ⏰ RTO - Recovery Time Objective

**Definition**: The target time set for recovering from any interruption - the goal for restoring availability of critical functional capabilities.

#### Key Points

**Critical Relationship**: RTO **MUST** be less than MTD/MAD
- **Buffer zone**: Provides safety margin before unacceptable impact
- **Planning target**: Drives technology and process design
- **Cost driver**: Shorter RTO = higher investment required

**Important Note**: \"Recovery\" means **restoring critical capabilities**, not returning to full normal operations!

#### RTO Examples by Industry

| Industry | Critical Function | Typical RTO |
|----------|-------------------|-------------|
| **Banking** | Core banking systems | 2-4 hours |
| **E-commerce** | Website/payment processing | 1-2 hours |
| **Healthcare** | Patient records system | 4-8 hours |
| **Manufacturing** | Production control systems | 8-12 hours |

---

### 3. 💾 RPO - Recovery Point Objective

**Definition**: A measure of how much data the organization can lose before experiencing unacceptable disruption to business operations.

#### Understanding RPO

**Time-Based Measurement**
- **NOT storage amounts** (GB/TB) but **time intervals**
- Measured from **last good backup** to **disruption event**
- Set by **senior management** based on business requirements
- Drives **backup frequency** and **replication strategies**

**Business Impact Focus**
- How much work can we afford to lose?
- What's the cost of recreating lost data?
- Are there regulatory requirements for data protection?
- What's the customer impact of data loss?

#### RPO Examples by Business Type

| Business Type | Data Criticality | Typical RPO |
|---------------|------------------|-------------|
| **Financial trading** | Transaction data | Near-zero (seconds) |
| **E-commerce** | Order/inventory data | 15 minutes - 1 hour |
| **CRM systems** | Customer interactions | 2-4 hours |
| **Document management** | File changes | 4-24 hours |

---

### 4. ⚡ WRT - Work Recovery Time

**Definition**: The period during which restored systems are used to process the backlog of transactions that accumulated during the outage.

#### Understanding WRT

**Post-Recovery Processing**
- **After systems are restored** but before normal operations
- **Processing backlog** from RPO window
- **Clearing queued transactions** and pending work
- **Stabilizing operations** before resuming normal service

**Business Considerations**
- Additional staff may be needed for backlog processing
- Extended hours or overtime requirements
- Customer communication about processing delays
- System performance impact during catch-up period

---

### The Disaster Recovery Timeline

```
Stage 1: Business as Usual → Stage 2: Disaster Occurs → Stage 3: Recovery → Stage 4: Resume Production
     ↑                           ↑                         ↑                  ↑
Normal operations          Disruption event           RTO target         WRT completion
                              ↑←── RPO ──→↑             ↑←── WRT ──→↑
                              ↑←────── MTD/MAD ────────→↑
```

**Key Relationships**:
- **RPO**: How much data we can lose
- **RTO**: How quickly we restore critical functions  
- **WRT**: How long to process the backlog
- **MTD/MAD**: Absolute limit before unacceptable impact",
                ]),
                'type' => 'text',
                'sort_order' => 2,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 3. Beginner Quiz: Basic Timing Concepts
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'What is the key relationship between RTO (Recovery Time Objective) and MTD/MAD (Maximum Tolerable Downtime)?',
                    'options' => [
                        'RTO should be equal to MTD/MAD for optimal planning',
                        'RTO must be less than MTD/MAD to provide a safety buffer',
                        'RTO can be longer than MTD/MAD if technically necessary',
                        'RTO and MTD/MAD are independent and unrelated metrics',
                    ],
                    'correct_options' => ['RTO must be less than MTD/MAD to provide a safety buffer'],
                    'justifications' => [
                        'Wrong! RTO and MTD/MAD being equal provides no safety margin and risks exceeding the maximum tolerable downtime.',
                        'Correct! RTO must necessarily be less than MTD/MAD to provide a buffer zone. This ensures recovery occurs before reaching the point of unacceptable business impact.',
                        'Wrong! If RTO exceeds MTD/MAD, the organization will suffer unacceptable harm before recovery is achieved.',
                        'Wrong! RTO and MTD/MAD are directly related - RTO is the recovery target that must be achieved before reaching the MTD/MAD limit.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 3,
                'difficulty_levels' => json_encode(['beginner']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 4. Business Impact Analysis Deep Dive (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Business Impact Analysis (BIA) Deep Dive

### 🎯 BIA Methodology Framework

#### Phase 1: Business Function Analysis

**Critical Function Identification**
- **Revenue-generating processes**: Sales, billing, customer service
- **Regulatory-required functions**: Compliance reporting, audit trails
- **Safety-critical operations**: Emergency systems, life support
- **Reputation-critical services**: Customer-facing systems, public communications

**Dependency Mapping**
- **Technology dependencies**: Systems, networks, databases
- **People dependencies**: Key personnel, specialized skills
- **Facility dependencies**: Physical locations, equipment
- **Supplier dependencies**: External services, supply chain

#### Phase 2: Impact Assessment Methods

**📊 Quantitative Impact Analysis**

**Financial Impact Categories**:
- **Direct revenue loss**: Lost sales during downtime
- **Recovery costs**: Emergency resources, overtime, contractors  
- **Regulatory fines**: Compliance violations, penalties
- **Customer compensation**: SLA credits, refunds, discounts

**Time-Based Impact Calculation**:
```
Hour 1-4: $50,000/hour (immediate revenue loss)
Hour 4-8: $75,000/hour (customer escalation, expedited recovery costs)
Hour 8-24: $100,000/hour (regulatory risk, media attention)
Day 2+: $150,000/hour (customer defection, reputation damage)
```

**📈 Qualitative Impact Assessment**

**Operational Impact Levels**:
- **Level 1**: Minor inconvenience, workarounds available
- **Level 2**: Moderate disruption, reduced service quality
- **Level 3**: Significant impact, critical functions affected
- **Level 4**: Severe disruption, business operations compromised

**Reputation and Stakeholder Impact**:
- **Customer satisfaction** and loyalty effects
- **Market confidence** and competitive position
- **Regulatory scrutiny** and compliance standing
- **Employee morale** and organizational stability

#### Phase 3: Recovery Requirements Definition

**🎯 Setting Business-Driven Targets**

**MTD/MAD Determination Process**:
1. **Assess cumulative impact** over time
2. **Identify breaking point** where harm becomes unacceptable
3. **Consider stakeholder tolerance** for disruption
4. **Factor in competitive** and market dynamics

**RTO Target Setting**:
1. **Start with MTD/MAD** as maximum limit
2. **Apply safety buffer** (typically 25-50% of MTD)
3. **Consider technical feasibility** and costs
4. **Balance investment** with risk tolerance

**RPO Requirements Analysis**:
1. **Assess data criticality** and business impact
2. **Evaluate recreation costs** for lost data
3. **Consider regulatory** and legal requirements
4. **Factor in customer** and operational impact

### Real-World BIA Example: E-commerce Company

#### Business Function: Online Sales Platform

**Critical Dependencies**:
- **Web servers**: Customer-facing website
- **Database servers**: Product catalog, inventory, orders
- **Payment processing**: Credit card systems, fraud detection
- **Inventory management**: Stock levels, fulfillment systems

**Impact Analysis**:
- **Revenue rate**: $25,000/hour during peak, $10,000/hour average
- **Customer tolerance**: 30 minutes before cart abandonment increases
- **Regulatory requirements**: PCI compliance for payment data
- **Competitive pressure**: Customers switch to competitors within 2 hours

**Recovery Requirements**:
- **MTD**: 6 hours (before significant customer defection)
- **RTO**: 2 hours (provides safety buffer and minimizes impact)
- **RPO**: 15 minutes (acceptable order loss, recreation feasible)
- **WRT**: 3 hours (process accumulated orders and inventory updates)

**BIA-Driven Solution Design**:
- **Hot standby** systems for 2-hour RTO requirement
- **15-minute replication** schedule for RPO compliance
- **Automated failover** to minimize manual intervention
- **Dedicated recovery team** for rapid response',
                ]),
                'type' => 'text',
                'sort_order' => 4,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 5. Intermediate Quiz: BIA Application
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A financial trading firm experiences $500,000/hour in direct losses during system downtime, plus escalating reputation damage. Their current backup system has an 8-hour recovery capability. If they set MTD at 4 hours, what should drive their RTO target?',
                    'options' => [
                        'Set RTO at 4 hours to match the MTD limit',
                        'Set RTO at 2-3 hours to provide safety buffer before MTD',
                        'Set RTO at 8 hours based on current technical capability',
                        'Set RTO at 1 hour to minimize any financial loss',
                    ],
                    'correct_options' => ['Set RTO at 2-3 hours to provide safety buffer before MTD'],
                    'justifications' => [
                        'Wrong! Setting RTO equal to MTD provides no safety margin and risks exceeding the maximum tolerable downtime.',
                        'Correct! RTO should be 25-50% less than MTD to provide a safety buffer. With MTD at 4 hours, an RTO of 2-3 hours ensures recovery before unacceptable impact while being realistic.',
                        'Wrong! Current technical capability (8 hours) exceeds MTD (4 hours), meaning the system needs upgrading to meet business requirements.',
                        'Wrong! While 1 hour minimizes loss, it may be technically unrealistic and extremely expensive. RTO should balance business needs with technical feasibility and cost.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 5,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 6. Cost-Benefit Analysis Framework (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Cost-Benefit Analysis for BC Requirements

### 💰 The Economics of Business Continuity

#### Understanding the Cost-Benefit Relationship

**The Recovery Time Paradox**:
> "The quicker we define when operations are to be resumed, the higher the cost of the BCDR solution we will have to implement."

**Cost Escalation Pattern**:
```
Near-Zero RTO: $$$$$$ (Real-time replication, hot sites)
1-2 Hour RTO: $$$$   (Warm sites, automated recovery)
4-8 Hour RTO: $$$    (Cold sites, manual processes)
24+ Hour RTO: $$     (Backup/restore, basic recovery)
```

#### 📊 Investment Decision Framework

**Total Cost of Downtime (TCD) Analysis**

**Direct Costs**:
- **Revenue loss**: Immediate sales/transaction impact
- **Productivity loss**: Employee time during disruption
- **Recovery expenses**: Emergency resources, overtime
- **Customer compensation**: SLA penalties, credits, refunds

**Indirect Costs**:
- **Customer defection**: Long-term revenue impact
- **Reputation damage**: Market confidence, competitive position
- **Regulatory fines**: Compliance violations, legal costs
- **Opportunity costs**: Missed business opportunities, delayed projects

**BC Investment Categories**

**Preventive Measures** (Reduce likelihood):
- **Redundant systems**: Multiple servers, network paths
- **Environmental controls**: UPS, HVAC, fire suppression
- **Maintenance programs**: Proactive system care
- **Training and awareness**: Staff preparedness

**Detective Measures** (Early warning):
- **Monitoring systems**: 24/7 system health monitoring
- **Alerting mechanisms**: Automated incident notifications
- **Testing programs**: Regular DR exercises
- **Audit and review**: Continuous improvement processes

**Corrective Measures** (Recovery capability):
- **Backup systems**: Data protection and restoration
- **Alternative sites**: Hot, warm, cold recovery facilities
- **Communication systems**: Emergency notification, coordination
- **Recovery teams**: Trained personnel, defined procedures

### 🎯 ROI Calculation for BC Investments

#### BC Investment ROI Formula

```
ROI = (TCD Avoided - BC Investment Cost) / BC Investment Cost × 100

Where:
TCD Avoided = (Probability of Disruption × Impact Without BC) - (Probability × Impact With BC)
```

#### Example ROI Calculation: E-commerce Platform

**Scenario**: Online retailer considering hot-site investment

**Current State (Cold Recovery)**:
- **RTO**: 24 hours
- **Annual downtime**: 48 hours (based on historical data)
- **Revenue impact**: $50,000/hour
- **Annual impact**: 48 × $50,000 = $2,400,000

**Proposed State (Hot Site)**:
- **RTO**: 2 hours  
- **Annual downtime**: 8 hours (improved recovery)
- **Revenue impact**: $50,000/hour (same rate)
- **Annual impact**: 8 × $50,000 = $400,000
- **Hot site cost**: $500,000/year

**ROI Calculation**:
```
TCD Avoided = $2,400,000 - $400,000 = $2,000,000
BC Investment = $500,000
ROI = ($2,000,000 - $500,000) / $500,000 × 100 = 300%
```

### 🏭 Industry-Specific Considerations

#### Financial Services

**Unique Requirements**:
- **Regulatory mandates**: Specific RTO/RPO requirements
- **Market impact**: Trading losses, competitive disadvantage
- **Customer expectations**: 24/7 availability assumptions
- **Systemic risk**: Industry-wide stability considerations

**Typical Targets**:
- **Critical trading systems**: MTD 2-4 hours, RTO 30 minutes
- **Customer banking**: MTD 8 hours, RTO 2 hours
- **Back-office systems**: MTD 24 hours, RTO 8 hours

#### Healthcare

**Life-Critical Considerations**:
- **Patient safety**: Life support, emergency systems
- **Regulatory compliance**: HIPAA, patient care standards
- **Care continuity**: Ongoing treatment requirements
- **Emergency response**: Disaster coordination capabilities

**Typical Targets**:
- **Life support systems**: MTD 30 minutes, RTO 5 minutes
- **Patient records**: MTD 4 hours, RTO 1 hour
- **Administrative systems**: MTD 24 hours, RTO 8 hours

#### Manufacturing

**Production Impact Focus**:
- **Supply chain coordination**: JIT manufacturing dependencies
- **Equipment integration**: Automated systems, robotics
- **Quality control**: Process consistency, product standards
- **Customer commitments**: Delivery schedules, contracts

**Typical Targets**:
- **Production control**: MTD 8 hours, RTO 2 hours
- **Quality systems**: MTD 24 hours, RTO 8 hours
- **Administrative functions**: MTD 72 hours, RTO 24 hours

### 📈 Optimization Strategies

#### Tiered Recovery Approach

**Tier 1: Mission-Critical (Immediate Recovery)**
- **RTO**: < 1 hour
- **Technology**: Real-time replication, hot sites
- **Cost**: Highest investment
- **Examples**: Core banking, life support systems

**Tier 2: Business-Critical (Rapid Recovery)**
- **RTO**: 1-4 hours
- **Technology**: Near real-time replication, warm sites
- **Cost**: Moderate investment
- **Examples**: Customer-facing systems, order processing

**Tier 3: Important (Standard Recovery)**
- **RTO**: 4-24 hours
- **Technology**: Regular backups, cold sites
- **Cost**: Lower investment
- **Examples**: Reporting systems, administrative functions

**Benefits of Tiered Approach**:
- **Optimized investment**: Focus expensive solutions on critical systems
- **Risk-based allocation**: Match protection level to business impact
- **Scalable architecture**: Add/modify tiers as business changes
- **Clear priorities**: Guide recovery sequence during actual events',
                ]),
                'type' => 'text',
                'sort_order' => 6,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 7. Advanced Quiz: Cost-Benefit Analysis
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A manufacturing company experiences $75,000/hour in downtime costs. They can implement Solution A (4-hour RTO, $200,000 annual cost) or Solution B (1-hour RTO, $600,000 annual cost). If they historically experience 20 hours of downtime annually, which solution provides better ROI?',
                    'options' => [
                        'Solution A provides better ROI due to lower investment cost',
                        'Solution B provides better ROI despite higher cost due to greater downtime reduction',
                        'Both solutions provide equivalent ROI',
                        'Neither solution is cost-effective compared to accepting the risk',
                    ],
                    'correct_options' => ['Solution A provides better ROI due to lower investment cost'],
                    'justifications' => [
                        'Correct! Solution A: Annual loss = 20 hrs × $75,000 = $1.5M. With 4-hr RTO (assuming 80% reduction), loss = $300,000. ROI = ($1.2M - $200K)/$200K = 500%. Solution B: With 1-hr RTO (95% reduction), loss = $75,000. ROI = ($1.425M - $600K)/$600K = 137.5%. Solution A has higher ROI.',
                        'Wrong! While Solution B reduces more downtime, the ROI calculation shows Solution A provides better return on investment due to the much lower cost relative to benefit gained.',
                        'Wrong! The ROI calculations are significantly different between the two solutions.',
                        'Wrong! Both solutions show positive ROI compared to accepting the full $1.5M annual loss from 20 hours of downtime.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 7,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 8. Advanced Implementation Strategies (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Advanced Implementation Strategies

### 🚀 Strategic BC Requirements Management

#### Senior Management's Critical Role

**Strategic Decision Authority**
- **Set MTD/MAD**: Based on business impact tolerance
- **Approve RTO targets**: Balance cost with business requirements
- **Define RPO limits**: Determine acceptable data loss levels
- **Resource allocation**: Approve BC investment levels

**Key Management Considerations**
- **Business expertise**: Deep understanding of operational requirements
- **Risk tolerance**: Organizational appetite for disruption impact
- **Competitive positioning**: Industry standards and customer expectations
- **Financial constraints**: Available budget and ROI requirements

#### 📋 Requirements Prioritization Framework

**Multi-Criteria Decision Matrix**

| Business Function | Revenue Impact | Regulatory Risk | Customer Impact | Competitive Risk | Priority Score |
|-------------------|----------------|-----------------|-----------------|------------------|----------------|
| **Core Banking** | 10 | 9 | 10 | 9 | **38 (Critical)** |
| **Mobile App** | 8 | 3 | 9 | 8 | **28 (High)** |
| **Reporting** | 3 | 6 | 2 | 3 | **14 (Medium)** |
| **HR Systems** | 2 | 4 | 3 | 2 | **11 (Low)** |

**Scoring Criteria (1-10 scale)**:
- **Revenue Impact**: Direct financial loss per hour
- **Regulatory Risk**: Compliance violations and penalties
- **Customer Impact**: Service disruption and satisfaction
- **Competitive Risk**: Market position and advantage loss

#### 🎯 Dynamic Requirements Management

**Business Change Triggers**
- **New product launches**: Additional critical systems
- **Market expansion**: Different regulatory environments
- **Merger/acquisition**: Integrated system dependencies
- **Technology upgrades**: Changed recovery capabilities

**Continuous Assessment Process**
```
Quarterly: Review MTD/RTO alignment with business changes
Semi-Annual: Assess cost-benefit of current BC investments
Annual: Comprehensive BIA update and requirement validation
Triggered: Major business or technology changes
```

### 🌐 Multi-Site Recovery Strategies

#### Geographic Distribution Approaches

**Single-Site Strategy**
- **Pros**: Lower cost, simplified management
- **Cons**: Geographic concentration risk
- **Best for**: Small organizations, limited budget

**Multi-Regional Strategy**
- **Pros**: Geographic diversity, regulatory compliance
- **Cons**: Higher complexity, increased cost
- **Best for**: Large enterprises, global operations

**Cloud-Hybrid Strategy**
- **Pros**: Scalability, cost efficiency, rapid deployment
- **Cons**: Internet dependency, data sovereignty
- **Best for**: Modern architectures, dynamic requirements

#### Recovery Site Classifications

**🔥 Hot Sites (Near-Zero RTO)**
- **Configuration**: Fully operational duplicate environment
- **Data**: Real-time or near real-time synchronization
- **Staffing**: Can be fully operational within minutes
- **Cost**: Highest investment, 70-100% of primary site cost
- **Use cases**: Mission-critical systems, financial trading

**🌡️ Warm Sites (1-12 Hour RTO)**
- **Configuration**: Partially configured with key infrastructure
- **Data**: Regular synchronization (hourly to daily)
- **Staffing**: Requires setup and configuration time
- **Cost**: Moderate investment, 30-70% of primary site cost
- **Use cases**: Important business systems, customer services

**❄️ Cold Sites (12+ Hour RTO)**
- **Configuration**: Empty facility with basic infrastructure
- **Data**: Backup restore required
- **Staffing**: Significant setup and recovery time required
- **Cost**: Lowest investment, 10-30% of primary site cost
- **Use cases**: Non-critical systems, administrative functions

### 📊 Advanced Metrics and Monitoring

#### BC Performance Indicators

**Recovery Performance Metrics**
- **Actual RTO vs. Target**: Recovery time achievement rates
- **Actual RPO vs. Target**: Data loss minimization effectiveness
- **Recovery Success Rate**: Percentage of successful recoveries
- **False Positive Rate**: Unnecessary recovery activations

**Business Impact Metrics**
- **Revenue Protection**: Prevented loss during disruptions
- **Customer Retention**: Service continuity impact on loyalty
- **Regulatory Compliance**: Adherence to mandated requirements
- **Market Competitive Position**: Relative industry performance

#### Predictive BC Analytics

**Trend Analysis**
- **Failure patterns**: Identify recurring system vulnerabilities
- **Seasonal impacts**: Anticipate high-risk periods
- **Capacity planning**: Predict future BC requirements
- **Technology evolution**: Assess emerging solution capabilities

**Risk Correlation Models**
- **Supplier dependencies**: Supply chain resilience assessment
- **Technology interdependencies**: Cascade failure analysis
- **Geographic risk factors**: Natural disaster and regional risk
- **Economic indicators**: Business cycle impact on BC requirements

### 🔄 Continuous Improvement Framework

#### BC Maturity Evolution

**Level 1: Reactive (Ad Hoc)**
- Basic backup and recovery procedures
- Manual processes and limited documentation
- Recovery testing on ad hoc basis

**Level 2: Managed (Documented)**
- Formal BC policies and procedures
- Regular backup schedules and defined RTOs
- Annual recovery testing and training

**Level 3: Integrated (Strategic)**
- BC integrated with business planning
- Automated recovery processes where feasible
- Quarterly testing and continuous improvement

**Level 4: Optimized (Predictive)**
- Predictive analytics and proactive risk management
- Self-healing systems and adaptive recovery
- Real-time performance monitoring and optimization

#### Learning and Adaptation Process

**Post-Incident Review Process**
1. **Immediate assessment**: What worked, what didn't?
2. **Root cause analysis**: Why did problems occur?
3. **Improvement identification**: How can we do better?
4. **Implementation planning**: When and how to make changes?
5. **Validation testing**: Confirm improvements are effective

**Industry Learning Integration**
- **Benchmark studies**: Compare against industry standards
- **Best practice adoption**: Implement proven approaches
- **Technology evaluation**: Assess emerging BC solutions
- **Regulatory tracking**: Stay current with compliance requirements

**Key Success Factors**:
- 🎯 **Business-driven requirements**: Senior management sets targets based on business needs
- 💰 **Cost-effective solutions**: Balance investment with risk reduction
- 🔄 **Continuous improvement**: Regular testing, assessment, and enhancement
- 🤝 **Stakeholder engagement**: Involve all affected parties in BC planning
- 📊 **Measurable objectives**: Clear metrics for BC performance and effectiveness",
                ]),
                'type' => 'text',
                'sort_order' => 8,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 9. Advanced Quiz: Strategic Implementation
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A global financial services company needs to balance BC requirements across multiple regions with different regulatory requirements and risk profiles. Which approach would best optimize their BC strategy?',
                    'options' => [
                        'Implement identical BC solutions across all regions for consistency',
                        'Use tiered recovery approach with region-specific MTD/RTO targets based on local business impact and regulatory requirements',
                        'Focus BC investments only on the highest-revenue regions',
                        'Centralize all BC capabilities in the most stable geographic region',
                    ],
                    'correct_options' => ['Use tiered recovery approach with region-specific MTD/RTO targets based on local business impact and regulatory requirements'],
                    'justifications' => [
                        'Wrong! Identical solutions ignore legitimate differences in business criticality, regulatory requirements, and risk profiles across regions.',
                        'Correct! Tiered approach allows optimization of BC investments based on regional business impact, local regulatory requirements, and risk profiles while maintaining appropriate corporate governance and standards.',
                        'Wrong! Focusing only on high-revenue regions ignores regulatory requirements and operational dependencies that may exist in other regions.',
                        'Wrong! Centralization creates geographic concentration risk and may violate regulatory requirements for data sovereignty and local operational capability.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 9,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 10. Summary and Integration (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Summary: Business Continuity Requirements Mastery

### 🎯 Key Takeaways

#### The Four Critical Metrics

```
MTD/MAD: Maximum time before unacceptable harm (Business limit)
   ↓
RTO: Recovery target time (Must be < MTD/MAD)
   ↓
RPO: Acceptable data loss time window (Data protection)
   ↓
WRT: Backlog processing time (Return to normal)
```

#### Essential Relationships

**🔗 Strategic Alignment**
- **Business drives requirements**: Senior management sets MTD/MAD based on business impact
- **Technology enables recovery**: RTO/RPO targets drive solution design
- **Cost balances risk**: Investment must be justified by risk reduction

**⏰ Time Dependencies**
- **RTO < MTD/MAD**: Recovery must complete before unacceptable impact
- **RPO frequency drives backup**: More frequent backups = shorter RPO
- **WRT planning essential**: Factor in post-recovery processing time

### 🏆 Implementation Excellence

#### BIA Best Practices

**1. Comprehensive Assessment**
- ✅ Identify all critical business functions and dependencies
- ✅ Quantify financial, operational, and reputational impacts
- ✅ Set realistic MTD/MAD based on actual business tolerance
- ✅ Define RTO/RPO targets with appropriate safety margins

**2. Cost-Effective Solutions**
- ✅ Use tiered approach based on business criticality
- ✅ Balance investment with risk reduction benefits
- ✅ Consider industry standards and regulatory requirements
- ✅ Plan for scalability and future business changes

**3. Continuous Management**
- ✅ Regular testing and validation of recovery capabilities
- ✅ Update requirements as business conditions change
- ✅ Monitor actual performance against targets
- ✅ Continuous improvement based on lessons learned

### 📊 Decision Framework Checklist

#### For Each Critical Business Function:

**Business Impact Analysis**
- [ ] Identify revenue and operational impacts over time
- [ ] Assess regulatory and compliance consequences
- [ ] Evaluate customer and market reputation effects
- [ ] Determine competitive and strategic implications

**Requirements Definition**
- [ ] Set MTD/MAD based on cumulative impact assessment
- [ ] Define RTO with safety buffer (typically 25-50% of MTD)
- [ ] Establish RPO based on data criticality and recreation cost
- [ ] Plan for WRT based on expected transaction backlog

**Solution Design**
- [ ] Select recovery approach (hot/warm/cold) based on RTO
- [ ] Design backup/replication strategy for RPO compliance
- [ ] Plan resource allocation for recovery and WRT processing
- [ ] Validate cost-benefit justification for proposed investment

### 🚀 Moving Forward

#### Immediate Actions
1. **Conduct BIA** for critical business functions
2. **Set business-driven** MTD/MAD and RTO/RPO targets
3. **Assess current capabilities** against requirements
4. **Prioritize investments** based on business impact and ROI

#### Long-term Success
- **Integrate BC planning** with business strategy development
- **Build organizational BC culture** and awareness
- **Leverage technology advances** for cost-effective solutions
- **Maintain competitive advantage** through superior resilience

### Remember: BC Excellence Formula

> **Effective BC = Business-Driven Requirements + Cost-Effective Solutions + Continuous Improvement**

The goal is **sustainable business resilience** that enables competitive advantage while optimizing investment and managing risk effectively.

**Key Success Metrics**:
- ✅ **RTO Achievement**: Actual recovery times meet or exceed targets
- ✅ **RPO Compliance**: Data loss stays within acceptable limits  
- ✅ **Cost Optimization**: BC investment delivers measurable ROI
- ✅ **Business Enablement**: BC capabilities support business growth and change',
                ]),
                'type' => 'text',
                'sort_order' => 10,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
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
            ->where('studynoteable_type', 'App\\Models\\Topic')
            ->where('studynoteable_id', $topicId)
            ->where('title', $title)
            ->first();

        if ($studyNote) {
            $this->command->info("📖 Study note '{$title}' already exists.");

            return $studyNote->study_note_id;
        }

        $studyNoteId = DB::table('study_notes')->insertGetId([
            'studynoteable_type' => 'App\\Models\\Topic',
            'studynoteable_id' => $topicId,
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
