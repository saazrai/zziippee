<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L6T1_SecurityPolicyDevelopmentSeeder extends Seeder
{
    /**
     * Domain 1, Lesson 6, Topic 1: Security Policy, Standards, Procedures, and Guidelines Development
     *
     * Progressive disclosure covering policy hierarchy, development processes, and implementation
     * All quiz blocks use proper justifications and correct_options format
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 6, Topic 1: Security Policy Development...');

        // Find topic by code
        $topicId = $this->getTopicIdByCode('Policy Development');
        if (! $topicId) {
            $this->command->error('❌ Topic Policy Development not found. Please run CISSPSeeder first.');

            return;
        }

        // Create study note
        $studyNoteId = $this->createStudyNote($topicId, 'Security Policy, Standards, Procedures & Guidelines', 'Comprehensive study of developing, documenting, and implementing the security governance hierarchy from high-level policies to operational guidelines.');

        $studyNoteBlocks = [
            // 1. Introduction with Learning Objectives (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '# Security Policy, Standards, Procedures & Guidelines

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Learning Goals:**
- **Identify** the four-tier governance hierarchy and their distinct purposes
- **Apply** policy development principles to create effective organizational governance
- **Analyze** the relationship between strategy, policies, standards, and operational procedures
- **Evaluate** policy effectiveness and compliance mechanisms
- **Create** comprehensive security governance frameworks aligned with business strategy

---

## Why Security Governance Documents Matter

### The Foundation of Security Programs

🏗️ **Think of it like building a house:**
- **Policies** = Building blueprints (high-level design)
- **Standards** = Building codes (specific requirements)
- **Procedures** = Construction instructions (step-by-step tasks)
- **Guidelines** = Helpful tips (best practices and advice)

### The Governance Challenge

**Without clear governance documents:**
- ❌ Inconsistent security decisions
- ❌ Compliance failures and audit issues
- ❌ Confusion about security responsibilities
- ❌ Difficulty enforcing security requirements
- ❌ No clear authority for security actions

**With proper governance hierarchy:**
- ✅ Clear authority and decision-making structure
- ✅ Consistent security implementation
- ✅ Measurable compliance and audit trails
- ✅ Scalable security program growth
- ✅ Business-aligned security strategy

---

## The Four-Tier Governance Hierarchy

```
┌─────────────────────────────────────────────────┐
│                   POLICIES                      │ ← Strategic
│     High-level management intent & direction    │   (What)
├─────────────────────────────────────────────────┤
│                  STANDARDS                      │ ← Tactical  
│    Specific requirements & compliance criteria  │   (How Well)
├─────────────────────────────────────────────────┤
│                 PROCEDURES                      │ ← Operational
│      Step-by-step task instructions            │   (How To)
├─────────────────────────────────────────────────┤
│                 GUIDELINES                      │ ← Advisory
│    Best practices, tips, and recommendations    │   (Helpful Info)
└─────────────────────────────────────────────────┘
```

**Key Principle**: Each level supports and implements the level above it!',
                ]),
                'type' => 'text',
                'sort_order' => 1,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 2. Policies Deep Dive (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Policies: The Strategic Foundation

### 📋 What Are Security Policies?

**Definition**: High-level statements of management intent, expectations, and direction that guide organizational behavior and decision-making.

#### Key Characteristics of Effective Policies

**🎯 Strategic Alignment**
- Must directly support business strategy and objectives
- Traceable to organizational risk management goals
- Aligned with regulatory and compliance requirements
- Reflect senior management commitment to security

**📝 Content Attributes**
- **Brief and focused**: Rarely more than a few sentences
- **Single mandate**: Each policy addresses one general security requirement
- **Technology-agnostic**: High-level enough to remain stable over time
- **Clear authority**: Unambiguous management direction

#### Examples of Policy Statements

**Good Policy Example** (Access Control):
> *"Information resources shall be controlled in a manner that effectively precludes unauthorized access."*

**Why This Works:**
- ✅ Clear management intent
- ✅ Technology-agnostic 
- ✅ Measurable outcome focus
- ✅ Brief and unambiguous

**Poor Policy Example**:
> *"All employees must use passwords with at least 8 characters including uppercase, lowercase, numbers, and symbols, changed every 90 days, stored in approved password managers, and never shared with colleagues or written down."*

**Why This Fails:**
- ❌ Too detailed (this is a standard, not policy)
- ❌ Technology-specific requirements
- ❌ Operational procedures mixed in
- ❌ Will become outdated quickly

### Policy Development Process

#### 1. Strategic Foundation
```
Business Strategy → Security Strategy → Security Policies
```

**Critical Success Factor**: Policies must be directly traceable to strategy elements. If not, either the strategy is incomplete or the policy is incorrect.

#### 2. Management Alignment
- **Board and senior management validation** required
- **Formal approval process** with documented authority
- **Risk acceptance** for any policy exceptions
- **Regular review cycles** to ensure continued relevance

#### 3. Policy Attributes Framework

**Scope and Audience**
- **Enterprise-wide** vs. **domain-specific** policies
- **Clear applicability** (who must comply)
- **Exception processes** with formal risk acceptance
- **Sub-policies** for unique situations (e.g., classified work)

**Content Standards**
- **One mandate per policy** - avoid combining multiple requirements
- **Clear, understandable language** for all affected parties
- **Stable over time** - policies should not change frequently
- **Rarely more than 2 dozen policies** needed for most organizations

### Common Policy Development Mistakes

❌ **Creating policies before strategy** - leads to misaligned governance
❌ **Including standards and procedures** in policy documents
❌ **Making policies too detailed** - causes frequent updates
❌ **Ad hoc policy creation** - responds to problems rather than strategy
❌ **Lengthy, complex documents** - reduces compliance and understanding',
                ]),
                'type' => 'text',
                'sort_order' => 2,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 3. Beginner Quiz: Policy Fundamentals
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'Which characteristic is most important for an effective security policy statement?',
                    'options' => [
                        'Contains detailed technical implementation requirements',
                        'Brief, high-level statement of management intent and direction',
                        'Includes specific step-by-step procedures for compliance',
                        'Provides comprehensive guidelines and best practices',
                    ],
                    'correct_options' => ['Brief, high-level statement of management intent and direction'],
                    'justifications' => [
                        'Wrong! Technical implementation requirements belong in standards, not policies. Policies should be technology-agnostic and strategic.',
                        'Correct! Effective policies are brief, high-level statements that capture management intent and direction. They should be strategic, not tactical or operational.',
                        'Wrong! Step-by-step procedures belong in procedure documents, not policies. Policies provide direction, not implementation details.',
                        'Wrong! Guidelines and best practices are separate documents. Policies should focus on management mandates and direction.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 3,
                'difficulty_levels' => json_encode(['beginner']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 4. Standards Deep Dive (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Standards: The Compliance Criteria

### ⚖️ What Are Security Standards?

**Definition**: Specific criteria used to determine whether procedures, processes, or systems meet policy requirements. Standards set measurable boundaries and compliance baselines.

#### The Role of Standards in Governance

**🔗 Policy Implementation Bridge**
- **Interpret policies** into specific, measurable requirements
- **Set security baselines** for different risk levels
- **Provide audit criteria** for compliance measurement
- **Enable consistent implementation** across the organization

**📊 Measurable Compliance**
- Standards must be **unambiguous** - clear pass/fail criteria
- Provide **sufficient parameters** for compliance determination
- Set **allowable limits** on processes, people, and technologies
- Support **risk-based** implementation (different standards for different security domains)

#### Examples of Standards

**Password Standard** (Medium/Low Security Domains):
> *"Passwords shall be composed of no fewer than eight characters consisting of a mixture of upper- and lower-case letters and at least one number and one punctuation mark."*

**Password Standard** (High Security Domains):
> *"Passwords shall be no fewer than 12 characters with complexity requirements including uppercase, lowercase, numbers, and symbols, changed every 60 days, with 24-password history to prevent reuse."*

**Why Multiple Standards Work:**
- ✅ **Risk-appropriate** security controls
- ✅ **Measurable compliance** criteria
- ✅ **Scalable implementation** across security domains
- ✅ **Cost-effective** resource allocation

### Standards Development Principles

#### 1. Ownership and Authority
- **Information Security Manager** must own standards
- **Clear approval processes** for standards creation and modification
- **Version control** and change management
- **Regular review cycles** to address technology changes

#### 2. Content Requirements

**Precision and Clarity**
- **Unambiguous language** - no room for interpretation
- **Specific scope and audience** - who must comply
- **Measurable criteria** - objective compliance determination
- **Consistent format** across all standards

**Risk-Based Approach**
- **Multiple standards per policy** based on security domains
- **Graduated requirements** for different risk levels
- **Technology evolution** considerations
- **Business impact** balance with security requirements

#### 3. Implementation Considerations

**Standards as Management Tools**
- **"Law to the constitution of policy"** - standards implement policy intent
- **Basis for audits** and compliance assessments
- **Criteria for risk evaluation** and acceptance decisions
- **Foundation for procedures** and operational guidelines

**Exception Management**
- **Formal exception processes** for unattainable standards
- **Risk assessment** and mitigation controls
- **Management approval** for exceptions
- **Regular review** of exceptions and mitigation effectiveness

### Standards vs. Other Documents

| Document Type | Purpose | Example |
|---------------|---------|---------|
| **Policy** | Management intent | "Access shall be controlled" |
| **Standard** | Compliance criteria | "Passwords: 8+ chars, complexity required" |
| **Procedure** | Implementation steps | "Step 1: Open password tool..." |
| **Guideline** | Helpful advice | "Consider using password managers" |

### Common Standards Development Errors

❌ **Too restrictive** - unnecessarily limiting procedural options
❌ **Ambiguous criteria** - unclear compliance requirements  
❌ **Technology-specific** - becomes outdated quickly
❌ **One-size-fits-all** - ignoring risk-based approach
❌ **No exception process** - creates compliance bottlenecks',
                ]),
                'type' => 'text',
                'sort_order' => 4,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 5. Intermediate Quiz: Standards Application
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A company has a policy stating \"Data shall be protected according to its classification level.\" Which would be an appropriate standard to support this policy?',
                    'options' => [
                        'All data must be encrypted using AES-256 encryption',
                        'Confidential data requires encryption at rest and in transit; Internal data requires access controls; Public data requires integrity protection',
                        'Employees should follow best practices for data protection',
                        'Data protection procedures must be documented and followed',
                    ],
                    'correct_options' => ['Confidential data requires encryption at rest and in transit; Internal data requires access controls; Public data requires integrity protection'],
                    'justifications' => [
                        'Wrong! This is too restrictive and doesn\'t account for different classification levels. Not all data needs the same level of protection.',
                        'Correct! This standard provides specific, measurable criteria that vary by classification level, supporting the risk-based approach required by the policy.',
                        'Wrong! This is too vague and unmeasurable. \"Best practices\" doesn\'t provide specific compliance criteria that standards require.',
                        'Wrong! This describes a procedural requirement, not specific protection criteria. Standards must set measurable compliance boundaries.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 5,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 6. Procedures and Guidelines Overview (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Procedures and Guidelines: Operational Implementation

### 🔧 Procedures: Step-by-Step Operations

**Definition**: Detailed, unambiguous instructions that include all necessary steps to accomplish specific tasks and achieve standards compliance.

#### Procedure Characteristics

**📋 Operational Focus**
- **Responsibility of operations** (including security operations)
- **Specific task instructions** with clear outcomes
- **Step-by-step guidance** for consistent execution
- **Error handling** for unexpected results

**🎯 Language Precision**
- **"Must" and "shall"** = Mandatory actions
- **"Should"** = Preferred but not mandatory actions  
- **"May" and "can"** = Discretionary actions
- **Minimize discretionary tasks** to maintain clarity

**Example: Password Reset Procedure**
```
1. User must verify identity using two authentication factors
2. Administrator shall access password management system
3. New temporary password must be generated automatically
4. User shall change password upon first login
5. If verification fails, escalate to security team
```

### 📖 Guidelines: Helpful Recommendations

**Definition**: General advice and recommendations that provide direction for achieving compliance with standards and policies. Guidelines are non-mandatory.

#### Guideline Content
- **Clarification** of policies and standards
- **Background information** and context
- **Dependencies** and relationships
- **Suggestions and examples** for implementation
- **Tools and resources** that can be helpful

**Example: Password Guidelines**
- Consider using password managers for complex passwords
- Passphrases with personal meaning may be easier to remember
- Avoid using personal information in passwords
- Enable multi-factor authentication when available
- Report suspected password compromises immediately

### The Operational Hierarchy

```
GOVERNANCE LEVEL    │ OPERATIONAL LEVEL
                    │
Policies ────────────┼─────→ Guidelines
    ↓               │          (advice)
Standards ──────────┼─────→ Procedures  
    (criteria)      │       (instructions)
```

**Key Relationships:**
- **Procedures implement standards** - provide "how to" meet requirements
- **Guidelines support policies** - offer advice for strategic alignment
- **Cross-references** enable easy navigation between documents
- **Version control** ensures consistency across all levels

### Document Management Best Practices

#### 📚 Accessibility and Maintenance
- **Centralized repository** (intranet, document management system)
- **Role-based access** to appropriate audience
- **Search functionality** for quick reference
- **Regular review cycles** for currency and accuracy
- **Change management** with approval workflows

#### 🔗 Cross-Referencing Structure
- **Policies reference** strategic objectives
- **Standards reference** supporting policies  
- **Procedures reference** applicable standards
- **Guidelines reference** relevant policies and standards

#### 📊 Compliance Integration
- **Audit trail** from strategy through implementation
- **Compliance measurement** at each governance level
- **Exception tracking** and risk management
- **Performance metrics** for governance effectiveness',
                ]),
                'type' => 'text',
                'sort_order' => 6,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 7. Advanced Quiz: Governance Hierarchy Integration
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'An organization discovers that their detailed security \"policies\" are frequently updated, contain specific technical requirements, and include step-by-step instructions. What governance structure problem does this indicate?',
                    'options' => [
                        'Policies are too restrictive and need more flexibility',
                        'Documents labeled as \"policies\" actually contain standards and procedures mixed together',
                        'The organization needs more comprehensive policy coverage',
                        'Policy approval processes are too slow for technical changes',
                    ],
                    'correct_options' => ['Documents labeled as \"policies\" actually contain standards and procedures mixed together'],
                    'justifications' => [
                        'Wrong! The issue isn\'t policy restrictiveness but document classification. True policies should be stable and high-level.',
                        'Correct! True policies should be brief, high-level, and stable. Frequent updates and technical details indicate these documents mix policies (strategic), standards (criteria), and procedures (steps) inappropriately.',
                        'Wrong! The problem isn\'t coverage but proper document hierarchy. Mixing governance levels creates confusion and maintenance problems.',
                        'Wrong! Policies shouldn\'t require frequent updates for technical changes. Technical details belong in standards and procedures, not policies.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 7,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 8. Strategy-Policy Alignment (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Strategy-to-Implementation Alignment

### 🎯 The Strategic Foundation

#### Strategy-Policy Traceability

**Critical Success Principle**: Policies must be directly traceable to strategy elements.

```
Business Strategy
      ↓
Security Strategy  
      ↓
Security Policies ← Must support strategic objectives
      ↓
Standards ← Implement policy requirements
      ↓  
Procedures ← Execute standards compliance
      ↓
Guidelines ← Support effective execution
```

**Traceability Test**: If a policy cannot be traced to a strategy element, either:
- The strategy is incomplete, OR
- The policy is incorrect/unnecessary

#### Strategic Alignment Process

**1. Strategy Analysis**
- **Business objectives** identification
- **Risk tolerance** assessment  
- **Regulatory requirements** mapping
- **Technology landscape** evaluation
- **Resource constraints** consideration

**2. Policy Development**
- **Direct strategy support** - each policy advances strategic goals
- **Risk-based priorities** - address highest-impact areas first
- **Regulatory alignment** - ensure compliance requirements are met
- **Stakeholder needs** - consider all affected parties

**3. Implementation Planning**
- **Resource allocation** for standards development
- **Timeline coordination** with business initiatives  
- **Change management** for organizational adoption
- **Measurement criteria** for success evaluation

### Real-World Example: ISO 27001 Compliance Strategy

**Scenario**: Organization adopts 3-year ISO 27001 compliance strategy

#### Strategic Approach
```
Year 1: Foundation Policies (Governance, Risk, Assets)
Year 2: Operational Policies (Access, Crypto, Operations)  
Year 3: Advanced Policies (Continuity, Supplier, Incident)
```

**Policy Development Considerations**:
- **14 ISO domains** require ~24 specific policies for large institutions
- **Risk-based standards** vary by security domain classification
- **Business unit variations** based on activities and regulations
- **Resource allocation** follows strategic priorities

#### Policy-to-Standards Cascade

**Access Control Policy Example**:
- **Policy**: "Access to information resources shall be controlled based on business requirements and risk assessment"
- **High-Security Standard**: Multi-factor authentication, privileged access management, regular access reviews
- **Medium-Security Standard**: Strong passwords, role-based access, quarterly reviews
- **Low-Security Standard**: Basic authentication, group-based access, annual reviews

### Exception Management Framework

#### 📋 When Policies Cannot Be Met

**Exception Process Requirements**:
- **Formal documentation** of exception request
- **Risk assessment** of non-compliance impact
- **Mitigation controls** to reduce risk
- **Management approval** at appropriate level
- **Regular review** of exception validity

**Exception Governance Structure**:
```
Policy Exception Request
         ↓
Risk Assessment & Mitigation Plan
         ↓  
Security Manager Review
         ↓
Senior Management Approval
         ↓
Documented Risk Acceptance
         ↓
Regular Exception Review
```

#### 🚨 Exception Red Flags
- **Frequent exceptions** to same policy (policy may be unrealistic)
- **Permanent exceptions** without review (risk acceptance decay)
- **Undocumented exceptions** (governance failure)
- **Exceptions without mitigation** (unmanaged risk)

### Policy Evolution and Maintenance

#### 📊 Policy Lifecycle Management

**Creation Phase**
- Strategy alignment verification
- Stakeholder consultation  
- Legal and regulatory review
- Management approval process

**Implementation Phase**
- Communication and training
- Supporting standards development
- Procedure creation
- Compliance measurement setup

**Maintenance Phase**
- Regular policy review cycles
- Strategy alignment verification
- Effectiveness measurement
- Update and revision process

**Retirement Phase**
- Obsolete policy identification
- Replacement policy development
- Stakeholder notification
- Archive and documentation',
                ]),
                'type' => 'text',
                'sort_order' => 8,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 9. Advanced Quiz: Strategic Alignment
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'An organization\'s security strategy emphasizes \"risk-based security controls aligned with business value.\" However, their policies require the same security standards for all data regardless of classification. What strategic alignment problem exists?',
                    'options' => [
                        'The strategy is too vague and needs more specific direction',
                        'Policies contradict the risk-based strategy by mandating uniform controls',
                        'The organization needs additional policies to cover all risk scenarios',
                        'Standards should be developed before policies to ensure alignment',
                    ],
                    'correct_options' => ['Policies contradict the risk-based strategy by mandating uniform controls'],
                    'justifications' => [
                        'Wrong! The strategy is clear about risk-based approaches. The problem is policy implementation that contradicts this strategic direction.',
                        'Correct! The strategy calls for risk-based controls, but policies requiring uniform security regardless of classification directly contradict this approach. Policies must support risk-based differentiation.',
                        'Wrong! More policies won\'t solve the contradiction. The existing policies need to be aligned with the risk-based strategic approach.',
                        'Wrong! Policies provide strategic direction that standards implement. The sequence is correct, but the policy content contradicts the strategy.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 9,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 10. Implementation Best Practices (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Implementation Best Practices

### 🏗️ Building Effective Governance Programs

#### Governance Maturity Evolution

**Level 1: Ad Hoc (Reactive)**
- Policies created in response to problems
- Inconsistent and contradictory documents
- No strategic alignment
- "Dusty volumes in stock rooms"

**Level 2: Organized (Systematic)**
- Document hierarchy established
- Consistent format and approval processes
- Basic strategy-policy alignment
- Regular review cycles

**Level 3: Integrated (Strategic)**
- Full traceability from strategy to implementation
- Risk-based policy differentiation
- Exception management processes
- Measurable compliance and effectiveness

**Level 4: Optimized (Adaptive)**
- Continuous improvement processes
- Predictive policy adjustments
- Automated compliance monitoring
- Business-driven policy evolution

### 📋 Document Management Framework

#### Centralized Repository Requirements

**Technical Infrastructure**
- **Version control** with change tracking
- **Role-based access** for appropriate audiences
- **Search functionality** across all document types
- **Cross-reference linking** between related documents
- **Mobile accessibility** for operational staff

**Governance Infrastructure**
- **Approval workflows** for document changes
- **Review scheduling** and notification systems
- **Exception tracking** and management
- **Compliance reporting** and metrics
- **Audit trail** maintenance

#### Content Standards

**Format Consistency**
- **Document templates** for each governance level
- **Naming conventions** for easy identification
- **Numbering systems** for version control
- **Cross-reference standards** for document linking
- **Metadata requirements** for searchability

**Language Standards**
- **Terminology dictionary** for consistent terms
- **Writing style guide** for clarity
- **Approval authority** definitions
- **Legal review** requirements
- **Translation processes** for global organizations

### 🚀 Implementation Strategies

#### Phased Rollout Approach

**Phase 1: Foundation**
- Establish document hierarchy and ownership
- Create core governance policies (5-7 essential policies)
- Implement document management system
- Train key stakeholders on governance structure

**Phase 2: Standards Development**
- Risk-based standards for core policies
- Exception management processes
- Initial compliance measurement
- Operational procedure development

**Phase 3: Full Implementation**
- Complete policy suite development
- Comprehensive standards coverage
- Automated compliance monitoring
- Continuous improvement processes

#### Change Management Considerations

**Stakeholder Engagement**
- **Executive sponsorship** for governance program
- **Business unit alignment** with operational needs
- **User training** on new governance structure
- **Feedback mechanisms** for continuous improvement

**Communication Strategy**
- **Awareness campaigns** for policy launches
- **Training programs** for affected staff
- **Help desk support** for governance questions
- **Success story sharing** to build adoption

### 📊 Effectiveness Measurement

#### Policy Compliance Metrics

**Quantitative Measures**
- **Compliance percentage** by policy area
- **Exception frequency** and resolution time
- **Audit finding trends** over time
- **Training completion** rates
- **Document access** patterns

**Qualitative Measures**
- **Stakeholder satisfaction** with governance clarity
- **Ease of compliance** from user perspective
- **Business alignment** with strategic objectives
- **Risk reduction** effectiveness
- **Operational efficiency** improvements

#### Continuous Improvement Process

**Regular Assessment Cycle**
```
Quarterly: Compliance metrics review
Semi-Annual: Policy effectiveness assessment  
Annual: Strategy alignment verification
Bi-Annual: Complete governance program review
```

**Improvement Triggers**
- **Compliance trend analysis** identifies problem areas
- **Stakeholder feedback** reveals usability issues
- **Business strategy changes** require policy updates
- **Technology evolution** impacts implementation feasibility
- **Regulatory changes** mandate governance updates

### 🎯 Success Factors

#### Critical Success Elements

**Leadership Commitment**
- **Visible executive support** for governance program
- **Resource allocation** for implementation and maintenance
- **Accountability systems** for compliance
- **Recognition programs** for governance excellence

**Cultural Integration**
- **Governance awareness** throughout organization
- **Compliance as core value** not just requirement
- **Continuous learning** mindset for improvement
- **Risk-based thinking** in daily operations

**Technical Excellence**
- **User-friendly systems** for document access
- **Automated compliance** monitoring where possible
- **Integration** with business processes
- **Scalable architecture** for organizational growth

### Common Implementation Pitfalls

❌ **Big-bang approach** - overwhelming users with too much change
❌ **Governance isolation** - developing policies without operational input
❌ **Over-documentation** - creating more documents than necessary
❌ **Under-communication** - failing to explain governance value
❌ **Static mindset** - treating governance as "set and forget"
❌ **Compliance focus only** - ignoring business value and efficiency',
                ]),
                'type' => 'text',
                'sort_order' => 10,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 11. Final Comprehensive Quiz (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1,
                    'question' => 'A mature organization wants to optimize their security governance. They have well-established policies and standards, but struggle with consistent implementation and compliance measurement. Which approach would most effectively address these challenges?',
                    'options' => [
                        'Rewrite all policies to include more specific implementation requirements',
                        'Develop comprehensive procedures and guidelines with integrated compliance measurement',
                        'Eliminate standards and rely on policies with detailed implementation guidance',
                        'Create separate governance documents for each business unit',
                    ],
                    'correct_options' => ['Develop comprehensive procedures and guidelines with integrated compliance measurement'],
                    'justifications' => [
                        'Wrong! Adding implementation details to policies violates governance hierarchy principles and makes policies less strategic and more difficult to maintain.',
                        'Correct! The organization has good strategic governance (policies/standards) but needs operational implementation support (procedures) and measurement systems. This maintains proper hierarchy while addressing implementation gaps.',
                        'Wrong! Eliminating standards removes the measurable compliance criteria needed between strategic policies and operational procedures.',
                        'Wrong! Separate governance documents create inconsistency and complexity. The issue is implementation support, not organizational differentiation.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 11,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 12. Summary and Integration (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Summary: Building Effective Security Governance

### 🎯 Key Takeaways

#### The Four-Tier Hierarchy
```
POLICIES    → Strategic Direction (\"What\" - Management Intent)
STANDARDS   → Compliance Criteria (\"How Well\" - Measurable Requirements)  
PROCEDURES  → Implementation Steps (\"How To\" - Operational Instructions)
GUIDELINES  → Advisory Support (\"Helpful Info\" - Best Practices)
```

#### Essential Success Principles

**1. Strategic Alignment**
- 📋 Policies must be traceable to business strategy
- 🎯 Each governance level supports the level above
- ⚖️ Risk-based approach with appropriate differentiation
- 🔄 Regular alignment verification and updates

**2. Appropriate Content**
- **Policies**: Brief, high-level, stable management direction
- **Standards**: Specific, measurable compliance criteria  
- **Procedures**: Detailed, unambiguous operational steps
- **Guidelines**: Helpful advice and recommendations

**3. Effective Management**
- 👥 Clear ownership and accountability at each level
- 📊 Formal approval and change management processes
- 🚨 Exception management with risk acceptance
- 📈 Regular review and continuous improvement

### 🔧 Implementation Checklist

#### Foundation Elements
- [ ] Business strategy clearly defined and documented
- [ ] Security strategy aligned with business objectives  
- [ ] Document hierarchy and ownership established
- [ ] Approval processes and authorities defined

#### Content Development
- [ ] ~24 policies maximum for comprehensive coverage
- [ ] Risk-based standards for different security domains
- [ ] Operational procedures for standards compliance
- [ ] Supporting guidelines for effective implementation

#### Management Systems
- [ ] Centralized repository with role-based access
- [ ] Version control and change management
- [ ] Cross-reference linking between documents
- [ ] Exception tracking and risk management

#### Measurement and Improvement
- [ ] Compliance metrics and monitoring
- [ ] Regular effectiveness assessment
- [ ] Stakeholder feedback mechanisms
- [ ] Continuous improvement processes

### 🚀 Moving Forward

#### Immediate Actions
1. **Assess current governance maturity** using the four-level model
2. **Identify gaps** between strategy and policy alignment
3. **Prioritize improvements** based on risk and business impact
4. **Develop implementation plan** with phased approach

#### Long-term Success
- **Build governance culture** throughout organization
- **Integrate with business processes** for natural compliance
- **Leverage technology** for efficiency and consistency
- **Maintain strategic focus** while supporting operational needs

### Remember: Governance Excellence

**Effective security governance is not about having the most documents - it's about having the RIGHT documents that clearly guide organizational behavior toward strategic security objectives.**

🏆 **Best-in-class organizations** typically achieve this with:
- Clear hierarchy and relationships
- Appropriate content at each level
- Strong management processes
- Continuous alignment and improvement

The goal is **sustainable security governance** that enables business success while managing risk effectively.",
                ]),
                'type' => 'text',
                'sort_order' => 12,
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
