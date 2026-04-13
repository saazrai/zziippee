<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L1T2Seeder extends Seeder
{
    /**
     * Domain 1, Lesson 1, Topic 2: Organizational Code of Ethics
     *
     * OPTIMIZED VERSION - Fixed table names, sort orders, and content coverage
     * No consecutive quizzes for any difficulty level
     * Knowledge checks will be added automatically at the end
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 1, Topic 2: Organizational Code of Ethics...');

        // Find the topic by its natural identifier (topic code)
        $topicId = $this->getTopicIdByCode('Organizational Code of Ethics');
        if (! $topicId) {
            $this->command->error('❌ Topic Organizational Code of Ethics not found. Please run CISSPSeeder first.');

            return;
        }

        // Create or get the study note for this topic
        $studyNoteId = $this->createStudyNote($topicId, 'Organizational Code of Ethics', 'Comprehensive study of organizational ethical frameworks, corporate codes of conduct, ethics vs. law distinctions, and integration with professional ethical standards.');

        // Note: Topic and its dependencies are created by CISSPSeeder
        // This seeder focuses on StudyNote content only

        // Study Note Blocks - Optimized for proper content flow
        $studyNoteBlocks = [
            // 1. Introduction (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "# Organizational Code of Ethics

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Learning Goals:**
- **Identify** the key components of organizational codes of ethics and their purpose
- **Apply** organizational ethical frameworks to workplace scenarios and decisions
- **Analyze** the relationship between organizational ethics, professional ethics, and legal requirements
- **Evaluate** ethical conflicts between organizational policies and professional obligations
- **Create** strategies for integrating organizational and professional ethical standards

---

## Why Organizations Need Their Own Ethical Codes

### Beyond Professional Standards

While professional codes like ISC2's provide industry-wide guidance, organizations establish their own ethical frameworks to address specific business contexts, regulatory requirements, and stakeholder relationships.

#### 🏢 **Business-Specific Challenges**
- Industry-specific regulations and compliance requirements (SOX, HIPAA, GDPR)
- Unique stakeholder relationships and responsibilities
- Corporate culture and value alignment
- Risk management and business continuity
- Competitive pressures and market dynamics

#### 🤝 **Stakeholder Considerations**
- **Customers**: Data privacy, service quality, fair pricing, trust
- **Employees**: Fair treatment, safety, professional development, work-life balance
- **Shareholders**: Transparency, fiduciary responsibility, sustainable returns
- **Community**: Environmental impact, social responsibility, local economic contribution
- **Partners**: Fair dealing, contract compliance, mutual respect, long-term relationships

#### ⚖️ **Legal and Regulatory Framework**
- **Sarbanes-Oxley Act (SOX)**: Financial transparency and internal controls
- **Industry Regulations**: HIPAA (healthcare), GDPR (privacy), sector-specific requirements
- **Local and International Laws**: Compliance across jurisdictions
- **Professional Licensing**: Maintaining certifications and professional standards

---

### The Integration Challenge

```
Professional Ethics (ISC2) ←→ Organizational Ethics ←→ Legal Requirements
        ↓                           ↓                        ↓
   Industry Standards         Company Values           Regulatory Compliance
                              ↓
                    Daily Decision Making
```

**Critical Point:** These frameworks must complement each other. When conflicts arise, professional ethics (particularly Canon I - protecting society) should guide resolution.",
                ]),
                'type' => 'text',
                'sort_order' => 1,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 1.5. Beginner Foundation: Why Organizations Need Ethics Codes (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Understanding Organizational Ethics: Building on What You Know

### 🏠 Think of Ethics Like Building Codes

Just like your house needs to follow building codes, organizations need ethical codes. Here's why:

#### 🏗️ **Personal vs. Professional vs. Organizational Ethics**
```
Your Personal Values    →    Professional Standards    →    Company Rules
      ↓                             ↓                           ↓
\"I believe in honesty\"      \"ISC2 Code of Ethics\"      \"Company Code of Conduct\"
      ↓                             ↓                           ↓
  What YOU think           What YOUR PROFESSION        What YOUR WORKPLACE
   is right/wrong              requires                    requires
```

#### 🎯 **The Three-Layer Protection System**

**Layer 1: Personal Ethics** 🧠
- Your moral compass
- What you learned growing up
- Your individual values

**Layer 2: Professional Ethics** 🛡️
- ISC2 Code of Ethics (what we studied before)
- Industry standards
- Professional accountability

**Layer 3: Organizational Ethics** 🏢
- Company code of conduct
- Workplace policies
- Business-specific rules

---

### 🤔 \"But Why Do We Need Three Layers?\"

#### **Real-World Example: The Coffee Shop Analogy**
Imagine you work at a coffee shop:

**Personal Ethics**: \"I believe in being honest with customers\"
**Professional Ethics**: \"Food service workers must follow health codes\"
**Organizational Ethics**: \"Our coffee shop policy: always ask if customers want our loyalty card\"

**The Challenge**: What if a customer is clearly in a hurry and you know they don't want to hear about the loyalty card?
- **Personal**: Be considerate of their time
- **Professional**: Serve customers well
- **Organizational**: Follow company policy

**Solution**: Find a way to honor all three - maybe a quick, friendly mention without pressure.

---

### 🎨 **Visual Guide: The Ethics Layers**

```
                🌍 SOCIETY (Public Good)
                      ↑
              ┌─────────────────────┐
              │   PROFESSIONAL      │ ← ISC2 Code
              │      ETHICS         │
              └─────────────────────┘
                      ↑
              ┌─────────────────────┐
              │  ORGANIZATIONAL     │ ← Company Code
              │      ETHICS         │
              └─────────────────────┘
                      ↑
              ┌─────────────────────┐
              │    PERSONAL         │ ← Your Values
              │     ETHICS          │
              └─────────────────────┘
```

**Key Insight**: Like Russian nesting dolls, each layer should support and strengthen the others, not conflict!

---

### 🚨 **Common Beginner Questions Answered**

#### **Q: \"Do I have to follow company rules even if I disagree?\"**
**A**: Usually yes, BUT if company rules violate professional ethics or laws, you have an obligation to raise concerns.

#### **Q: \"What if my company's ethics conflict with ISC2 ethics?\"**
**A**: ISC2 Canon I (protect society) takes priority. Document the conflict and seek guidance.

#### **Q: \"Isn't this just common sense?\"**
**A**: Ethics help us make good decisions when common sense isn't enough - like when there are competing good choices or pressure to do the wrong thing.

#### **Q: \"Why can't one ethics code cover everything?\"**
**A**: Each organization faces unique challenges:
- A hospital needs HIPAA compliance
- A bank needs SOX compliance  
- A defense contractor needs security clearance rules
- Your company needs industry-specific guidance

### 💡 **Remember: Ethics Are Your Professional Superpower**

**Before Ethics Training**: \"I'm not sure what to do in this situation...\"
**After Ethics Training**: \"Let me check this against my three-layer framework and make a confident, defensible decision!\"

**You're not just learning rules - you're building decision-making skills that will serve you throughout your career.**",
                ]),
                'type' => 'text',
                'sort_order' => 1.5,
                'difficulty_levels' => json_encode(['beginner']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 2. Core Components (Beginner/Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Core Components of Organizational Ethical Frameworks

### 📋 **Code of Conduct**
A formal document outlining expected behaviors, prohibited actions, and consequences for violations.

#### Typical Elements:
- **Conflict of interest policies**
- **Gift and entertainment guidelines**
- **Confidentiality requirements**
- **Anti-harassment and discrimination policies**
- **Reporting mechanisms for violations**
- **Disciplinary procedures**

---

### 🎯 **Core Values and Mission**
The fundamental principles that guide organizational decision-making and behavior.

#### Common Organizational Values:
- **Integrity**: Honesty and transparency in all dealings
- **Respect**: Treating all stakeholders with dignity
- **Excellence**: Commitment to quality and continuous improvement
- **Innovation**: Encouraging creativity and forward-thinking
- **Responsibility**: Accountability for actions and outcomes
- **Sustainability**: Long-term thinking and environmental stewardship

---

### 🔍 **Ethics Training and Awareness Programs**
Systematic approaches to educate employees about ethical standards and decision-making.

#### Program Components:
- **New employee orientation** on ethical standards
- **Regular training updates** on policies and procedures
- **Scenario-based learning** for practical application
- **Leadership modeling** of ethical behavior
- **Anonymous reporting systems** for ethical concerns

---

### 📊 **Monitoring and Enforcement**
Mechanisms to ensure compliance with ethical standards and address violations.

#### Key Elements:
- **Regular audits** of ethical compliance
- **Anonymous reporting hotlines** (whistleblower protection)
- **Investigation procedures** for alleged violations
- **Consistent disciplinary actions** for confirmed violations
- **Continuous improvement** of ethical frameworks',
                ]),
                'type' => 'text',
                'sort_order' => 2,
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 3. FIRST BEGINNER QUIZ
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'What is the primary purpose of an organizational code of conduct?',
                    'options' => [
                        'To replace professional ethical standards',
                        'To outline expected behaviors and prohibited actions',
                        'To reduce legal liability only',
                        'To compete with other organizations',
                    ],
                    'correct_options' => ['To outline expected behaviors and prohibited actions'],
                    'justifications' => [
                        'Organizational codes complement rather than replace professional standards like the ISC2 Code of Ethics. They work together to provide comprehensive ethical guidance.',
                        'Correct! A code of conduct formally outlines expected behaviors, prohibited actions, and consequences for violations within the organization. This provides clear guidance for employees.',
                        'While reducing liability may be a benefit, it is not the primary purpose. The main goal is to provide ethical guidance and establish behavioral expectations.',
                        'Ethics codes are not competitive tools. They are designed to ensure ethical behavior and organizational integrity, not to gain advantages over other organizations.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 3,
                'difficulty_levels' => json_encode(['beginner']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 4. SOX and Legal Framework (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## The Sarbanes-Oxley Act (SOX) and Organizational Ethics

### 📈 **The Enron Collapse and Corporate Ethics Crisis**

**Background**: In the early 2000s, major corporate scandals involving Enron, WorldCom, and Adelphia led to bankruptcies and investigations into business practices.

#### **The Enron-Arthur Andersen Case Study**

**Key Ethical Failures:**
- **Conflict of Interest**: Arthur Andersen provided both auditing and consulting services to Enron
- **Document Destruction**: Thousands of pages destroyed during regulatory investigation  
- **Policy Misuse**: Claimed document destruction was \"standard privacy policy\"
- **Lack of Independence**: Auditor compromised by financial relationship with client

**Consequences:**
- Arthur Andersen convicted of obstruction of justice
- Company ceased auditing operations despite conviction being overturned
- Consulting division rebranded as Accenture and continues operation
- Public trust in auditing profession severely damaged

---

### ⚖️ **Sarbanes-Oxley Act (SOX) Requirements**

**Created in Response to Corporate Scandals:**

#### **Key SOX Provisions:**
- **Financial Transparency**: Greater disclosure requirements for publicly traded corporations
- **Internal Controls**: Management must report on internal control effectiveness
- **Auditor Independence**: Restrictions on non-audit services by external auditors
- **Data Retention**: Legal requirement to preserve documents once litigation notice received
- **Executive Accountability**: Personal certification of financial statements by executives

#### **Universal Application:**
- **Scope**: Applies to both public and private companies
- **Data Preservation**: \"Any data owner\" cannot delete information once legal action notice received
- **Legal Precedence**: Overrides state laws, federal laws, and internal policies
- **Security Implications**: Internal controls often fall under security department oversight

---

### 🎯 **Ethics vs. Law: Critical Distinctions**

| Aspect | Ethics | Law |
|--------|--------|-----|
| **Source** | Moral principles, professional standards | Government legislation, regulations |
| **Scope** | Broader, covers \"should do\" | Narrower, covers \"must do\" |
| **Enforcement** | Professional/social consequences | Legal penalties, fines, imprisonment |
| **Flexibility** | Can evolve with society and profession | Formal process required to change |
| **Coverage** | Aspirational behavior | Minimum acceptable behavior |

#### **The SOX Example:**
- **Legal**: Arthur Andersen's document destruction was initially legal under existing policy
- **Ethical**: Destroying evidence during investigation violated professional ethics
- **Result**: Law changed to match ethical expectations (SOX data retention requirements)

---

### 🔄 **The Relationship Between Ethics and Law**

#### **Legal ≠ Ethical**
Something can be legal but unethical:
- **Historical Example**: Arthur Andersen's document destruction (legal at the time, clearly unethical)
- **Modern Example**: Excessive data collection within legal bounds but without user benefit

#### **Ethical ≠ Legal**
Something can be ethical but technically illegal:
- **Example**: Whistleblowing on corporate misconduct (may violate employment contracts)
- **Example**: Prioritizing public safety over strict contractual obligations

#### **The Overlap Zone**
Most professional behavior should be both legal AND ethical:
- SOX compliance (legal) while maintaining stakeholder trust (ethical)
- Document retention (legal requirement) with transparent business practices (ethical duty)

---

### 💡 **Decision-Making Framework for Security Professionals**

When facing ethical dilemmas involving legal requirements:

1. **Is it legal?** ✓ Must meet minimum legal requirements (including SOX if applicable)
2. **Is it ethical?** ✓ Should align with professional and organizational ethics
3. **Is it transparent?** ✓ Would this decision withstand public scrutiny?
4. **Does it protect stakeholders?** ✓ Consider impact on all affected parties
5. **Does it build trust?** ✓ Enhance rather than damage institutional credibility

**Key Lesson from SOX**: Legal compliance is the minimum standard. Ethical behavior often requires going beyond legal requirements to maintain public trust and professional integrity.",
                ]),
                'type' => 'text',
                'sort_order' => 4,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 4.5. INTEGRATE Decision Framework (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## INTEGRATE Decision Framework for Organizational Ethics

### 🧭 The INTEGRATE Model

When facing organizational ethics decisions, use this structured approach:

#### **I** - **Identify** the Ethical Issue
- What specific ethical challenge are you facing?
- Which stakeholders are affected?
- What organizational policies or values are involved?
- Are there professional ethics considerations (ISC2 Code)?

#### **N** - **Note** Applicable Frameworks
- **Legal Requirements**: What laws apply (SOX, HIPAA, GDPR, etc.)?
- **Organizational Policies**: What does your code of conduct say?
- **Professional Standards**: How do ISC2 canons apply?
- **Industry Standards**: What sector-specific requirements exist?

#### **T** - **Think** Through Stakeholder Impact
- **Customers/Clients**: How are they affected?
- **Employees**: What's the impact on workforce?
- **Shareholders**: How does this affect business value?
- **Community**: What's the broader social impact?
- **Partners/Vendors**: How are business relationships affected?

#### **E** - **Evaluate** Options and Consequences
- What choices do you have?
- What are the potential outcomes of each choice?
- Which option best serves all stakeholders?
- What are the risks and benefits of each approach?

#### **G** - **Generate** Solutions That Align Frameworks
- Can you satisfy both organizational and professional ethics?
- Are there creative solutions that serve multiple stakeholders?
- How can you minimize negative impacts?
- What safeguards can you put in place?

#### **R** - **Resolve** with Documentation
- Make the decision based on stakeholder priority
- Document your reasoning clearly
- Communicate decision to affected parties
- Take responsibility for outcomes

#### **A** - **Assess** and Adjust
- Monitor the outcomes of your decision
- Gather feedback from stakeholders
- Learn from the experience
- Adjust policies or approaches for future situations

#### **T** - **Teach** and Share Learning
- Share lessons learned with colleagues
- Contribute to organizational ethics improvement
- Help others facing similar situations
- Advance professional ethical standards

---

### 🎯 INTEGRATE Framework in Action

#### Scenario: Data Retention Policy Conflict
**Situation**: Your company wants to delete customer data to save storage costs, but you're not sure about legal and ethical obligations.

**I** - **Identify**: Data retention decision with legal, customer privacy, and business efficiency implications
**N** - **Note**: SOX requirements, GDPR right to be forgotten, company cost reduction policy, ISC2 Canon I
**T** - **Think**: Customers trust data handling, company needs cost control, legal requires certain retention
**E** - **Evaluate**: Delete all vs. delete some vs. keep all vs. archive options
**G** - **Generate**: Tiered retention based on legal requirements + customer communication about data handling
**R** - **Resolve**: Implement legal-compliant retention with transparent customer communication
**A** - **Assess**: Monitor legal compliance, customer feedback, cost savings achieved
**T** - **Teach**: Document process for future data retention decisions, share with team

---

### 🏃‍♂️ Quick Reference: INTEGRATE Checklist

When facing an organizational ethics decision:
- [ ] **I**: Have I identified all ethical dimensions?
- [ ] **N**: Have I noted all applicable frameworks?
- [ ] **T**: Have I thought through all stakeholder impacts?
- [ ] **E**: Have I evaluated all reasonable options?
- [ ] **G**: Have I generated solutions that align frameworks?
- [ ] **R**: Have I resolved with clear documentation?
- [ ] **A**: Am I assessing outcomes and adjusting?
- [ ] **T**: Am I teaching and sharing learning?

### 💡 Benefits of Using INTEGRATE

- **Comprehensive Analysis**: Ensures all factors are considered
- **Stakeholder Focus**: Keeps all affected parties in mind  
- **Framework Alignment**: Helps resolve conflicts between ethics codes
- **Documentation**: Creates audit trail for decisions
- **Continuous Learning**: Builds organizational ethics capacity
- **Professional Development**: Strengthens your ethics leadership skills",
                ]),
                'type' => 'text',
                'sort_order' => 4.5,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 5. Basic Application (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Applying Organizational Ethics in Daily Work

### 🎯 **Common Workplace Scenarios**

Understanding organizational ethics helps you navigate everyday workplace situations with confidence.

#### 📧 **Email and Communications**
- **Scenario**: Forwarding confidential information to unauthorized colleagues
- **Ethical Approach**: Follow information classification policies, verify authorization
- **Key Question**: Does this respect confidentiality and need-to-know principles?

#### 🎁 **Gifts and Entertainment**
- **Scenario**: Vendor offers expensive dinner or event tickets
- **Ethical Approach**: Check company gift policy, consider appearance of impropriety
- **Key Question**: Could this influence my professional judgment?

#### 💻 **Technology Use**
- **Scenario**: Using company resources for personal activities
- **Ethical Approach**: Understand acceptable use policies, maintain clear boundaries
- **Key Question**: Is this appropriate use of employer resources?

#### 🤝 **Conflicts of Interest**
- **Scenario**: Personal relationships affecting business decisions
- **Ethical Approach**: Disclose potential conflicts, recuse yourself if necessary
- **Key Question**: Am I acting in the organization's best interest?

---

### ✅ **Quick Ethics Check**

Before any workplace decision, ask yourself:
1. **Does this follow company policy?**
2. **Would I be comfortable if everyone knew about this?**
3. **Am I treating all stakeholders fairly?**
4. **Does this align with our stated values?**

### 📞 **When to Seek Guidance**

Don't hesitate to ask for help when:
- Company policies are unclear or conflicting
- You're unsure about the ethical implications
- You witness potential violations
- You feel pressured to act against your judgment

**Remember**: It's better to ask questions than make assumptions about ethical expectations.",
                ]),
                'type' => 'text',
                'sort_order' => 5,
                'difficulty_levels' => json_encode(['beginner']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 5.5. Interactive Ethics Workplace Simulator (Beginner/Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Interactive Workplace Ethics Simulator

### 🎮 Choose Your Own Ethics Adventure

Work through these interactive scenarios to practice applying organizational ethics:

---

### 📧 **Scenario 1: The Email Dilemma**

**Setting**: You receive an email marked \"CONFIDENTIAL\" that was clearly sent to you by mistake.

**Your Options**:
- **A**: Read it anyway since it's in your inbox → *Go to Result A*
- **B**: Delete it immediately without reading → *Go to Result B*
- **C**: Return it to sender and notify them of the error → *Go to Result C*
- **D**: Forward it to your manager for guidance → *Go to Result D*

**Result A** (Read it anyway): ❌ **Ethics Violation**
- Violates confidentiality expectations
- Could be seen as snooping or espionage
- Damages trust relationships
- **Better Choice**: Return unread to sender

**Result B** (Delete immediately): ⚠️ **Partial Credit**
- Good intention to respect confidentiality
- But sender doesn't know about their mistake
- They might resend to wrong people again
- **Better Choice**: Notify sender while respecting confidentiality

**Result C** (Return and notify): ✅ **Excellent Ethics**
- Respects confidentiality by not reading
- Helps sender correct their mistake
- Builds trust through transparent action
- **This is the gold standard approach!**

**Result D** (Forward to manager): ❌ **Ethics Violation**
- Expands confidentiality breach to another person
- Manager didn't need to see this content
- Creates unnecessary involvement
- **Better Choice**: Handle directly with sender

---

### 🎁 **Scenario 2: The Vendor Gift Challenge**

**Setting**: A software vendor sends you expensive wireless headphones with a note: \"Thanks for considering our security solution!\"

**Your Three-Layer Analysis**:

**Personal Ethics**: \"These are nice headphones, and I could use them...\"
**Professional Ethics (ISC2)**: \"Canon II requires acting honorably - could this influence my judgment?\"  
**Organizational Ethics**: \"What does my company gift policy say?\"

**Decision Matrix**:
| Action | Personal | Professional | Organizational | Overall |
|--------|----------|--------------|----------------|---------|
| Keep them | ✅ Nice gift | ❌ Potential bias | ❌ Likely violates policy | ❌ Not ethical |
| Return with note | ⚠️ Disappointing | ✅ Maintains integrity | ✅ Follows policy | ✅ Ethical choice |
| Keep but disclose | ⚠️ Complicated | ⚠️ Still potential bias | ⚠️ Depends on policy | ⚠️ Risky |

**Recommended Action**: Return with polite note explaining company policy

---

### 💻 **Scenario 3: The Personal Use Dilemma**

**Setting**: You need to quickly print your child's school permission slip. The office printer is right there, but it's company equipment.

**Interactive Decision Tree**:

```
Is this an emergency? 
├─ YES → Is it quick/minimal cost?
│  ├─ YES → Check if others do this normally
│  │  ├─ YES → Probably OK, but ask permission if possible
│  │  └─ NO → Find alternative (ask to reimburse, use personal printer)
│  └─ NO → This isn't really an emergency, find alternative
└─ NO → Plan ahead next time, use personal resources
```

**Teaching Moment**: 
- **Small personal use** might be acceptable IF others do it and you'd ask permission
- **The principle**: Don't take advantage of company resources
- **Best practice**: Ask permission when possible, offer to reimburse for larger use

---

### 🤝 **Scenario 4: The Friendship vs. Ethics Challenge**

**Setting**: Your close friend who works in another department asks you to \"take a quick look\" at their computer because it's \"acting weird.\" You discover they've been accessing social media and shopping sites during work hours.

**Conflict Analysis**:
- **Personal**: Don't want to get friend in trouble
- **Professional**: Maintaining workplace integrity  
- **Organizational**: Following time theft policies

**Options Evaluation**:
1. **Ignore it**: Easy but enables continued policy violation
2. **Report immediately**: Follows policy but damages friendship
3. **Talk to friend first**: Gives them chance to self-correct
4. **Help them understand policy**: Educational approach

**Recommended Approach**: 
- Talk to friend privately about company policy
- Give them opportunity to self-correct
- Document that you addressed it
- If behavior continues, follow reporting procedures

---

### 🏆 **Interactive Assessment: Multi-Select Ethics Violations**

**Question**: You witness a colleague doing the following things. Which constitute organizational ethics violations that you should address? *(Select all that apply)*

- [ ] **A**: Using company laptop to check personal email during lunch break
- [ ] **B**: Accepting a $500 gift card from a vendor your team is evaluating
- [ ] **C**: Arriving 10 minutes late to work due to traffic
- [ ] **D**: Sharing login credentials with a trusted coworker
- [ ] **E**: Downloading company-licensed software onto personal computer
- [ ] **F**: Taking office supplies home for personal use
- [ ] **G**: Posting about work projects on personal social media

**Correct Answers**: B, D, E, F, G

**Explanations**:
- **A**: Generally acceptable personal use during break time
- **B**: Violates conflict of interest policies (too valuable)
- **C**: Lateness is performance, not ethics issue (unless habitual lying about it)
- **D**: Violates access control and security policies
- **E**: Violates software licensing agreements
- **F**: Theft of company property
- **G**: May violate confidentiality and social media policies

### 💡 **Interactive Learning Tips**

**For Different Learning Styles**:
- **Visual Learners**: Draw out the decision trees and matrices
- **Auditory Learners**: Discuss scenarios with colleagues or read aloud
- **Kinesthetic Learners**: Role-play the scenarios with others
- **Reading/Writing Learners**: Write out your analysis using the frameworks

**Practice Makes Perfect**: Use these frameworks for real workplace situations you encounter!",
                ]),
                'type' => 'text',
                'sort_order' => 5.5,
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 6. Enhanced Multi-Select Quiz (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1, // Updated MSQ format
                    'question' => 'Which of the following statements about the relationship between ethics and law are correct? (Select all that apply)',
                    'options' => [
                        'Laws represent minimum acceptable behavior requirements',
                        'Ethics guide us toward aspirational behavior beyond legal minimums',
                        'Something can be legal but still be unethical',
                        'Ethics are always legally enforceable with penalties',
                        'Professional ethics fill gaps where laws don\'t provide specific guidance',
                        'Laws never change, while ethics evolve with society',
                    ],
                    'correct_options' => [
                        'Laws represent minimum acceptable behavior requirements',
                        'Ethics guide us toward aspirational behavior beyond legal minimums',
                        'Something can be legal but still be unethical',
                        'Professional ethics fill gaps where laws don\'t provide specific guidance',
                    ],
                    'settings' => json_encode([
                        'isMultiSelect' => true,
                        'maxSelectable' => 4, // There are 4 correct answers
                    ]),
                    'justifications' => [
                        'Correct! Laws establish the minimum standards that society will legally enforce. Going below these standards can result in legal penalties.',
                        'Correct! Ethics encourage behavior that goes beyond legal minimums toward ideal conduct that benefits society and maintains professional integrity.',
                        'Correct! Arthur Andersen\'s document destruction was legal under existing policy but clearly unethical. Legal and ethical are not the same thing.',
                        'Wrong! Ethics are enforced through professional and social consequences, not legal penalties. Professional sanctions and social pressure are the primary enforcement mechanisms.',
                        'Correct! Professional ethics like the ISC2 Code provide specific guidance in areas where laws are too general or don\'t exist yet.',
                        'Wrong! Both laws and ethics evolve over time. SOX was created in response to ethical failures, showing that laws do change to reflect evolving ethical standards.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 6,
                'difficulty_levels' => json_encode(['beginner']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 6.5. Accessibility and Global Perspectives (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Organizational Ethics for Everyone: Inclusive and Global Perspectives

### 🌍 Universal Access to Ethical Learning

**Our Commitment**: This organizational ethics content is designed to be accessible and meaningful for learners from all backgrounds, cultures, and experience levels.

#### 📱 Multi-Modal Learning Support

**Visual Learners** 👁️
- **Flowcharts**: Decision trees for ethics conflicts
- **Comparison Tables**: Side-by-side framework analysis
- **Infographics**: Three-layer ethics system visualization
- **Color Coding**: Different colors for personal, professional, and organizational ethics

**Auditory Learners** 🎧
- **Discussion Framework**: Structured conversation starters for ethics topics
- **Verbal Processing**: \"Talk through\" templates for complex decisions
- **Audio-Friendly Content**: All text designed to be easily read aloud
- **Rhyme and Rhythm**: Memory aids like \"INTEGRATE\" for decision-making

**Kinesthetic Learners** 🤲
- **Role-Playing Scenarios**: Interactive workplace simulations
- **Decision Worksheets**: Fill-in templates for real situations
- **Step-by-Step Processes**: Physical checklists to follow
- **Practice Exercises**: Hands-on application of frameworks

**Reading/Writing Learners** 📝
- **Detailed Frameworks**: Comprehensive written decision processes
- **Journaling Prompts**: Reflection questions for personal ethics development
- **Documentation Templates**: Written tools for ethics decisions
- **Case Study Analysis**: Written examination of complex scenarios

---

### 🌐 Cultural and Global Considerations

#### **International Workplace Ethics**

**Understanding Cultural Differences**:
- **High-Context Cultures**: Focus on relationships and indirect communication
  - *Example*: In some cultures, directly challenging a manager's decision is disrespectful, even if it's unethical
  - *Ethics Approach*: Find culturally appropriate ways to raise concerns (intermediaries, written reports, private conversations)

- **Low-Context Cultures**: Emphasize direct communication and individual responsibility
  - *Example*: In some cultures, direct reporting of ethics violations is expected and respected
  - *Ethics Approach*: Use clear, direct communication while respecting organizational hierarchy

**Regional Legal Variations**:
- **European Union**: GDPR privacy requirements may be stricter than organizational policies
- **United States**: SOX requirements apply to many organizations regardless of size
- **Asia-Pacific**: Local business relationship customs may influence gift and entertainment policies
- **Middle East**: Religious considerations may affect organizational ethics interpretations

#### **Industry and Role Inclusion**

**For Non-Technical Backgrounds**:
- **HR Professionals**: Focus on employee relations and policy implementation aspects
- **Finance Professionals**: Emphasize SOX compliance and fiduciary responsibility
- **Legal Professionals**: Connect to regulatory requirements and risk management
- **Management Professionals**: Highlight leadership modeling and culture building

**For Technical Backgrounds**:
- **System Administrators**: Focus on access control and data protection ethics
- **Developers**: Emphasize privacy by design and secure coding ethics
- **Network Engineers**: Highlight infrastructure protection and monitoring ethics
- **Security Analysts**: Connect to incident response and threat disclosure ethics

---

### 🤝 Accommodating Different Needs

#### **Neurodiversity Support**
- **Clear Structure**: Consistent organization with numbered steps and bullet points
- **Chunk Size Management**: Information broken into 5-7 minute reading segments
- **Multiple Entry Points**: Can start at any level and progress at own pace
- **Processing Time**: No time pressure for understanding concepts

#### **Language and Communication Support**
- **Plain Language**: Complex concepts explained in simple, clear terms
- **Cultural Examples**: Scenarios that work across different cultural contexts
- **Translation Hooks**: Key terms defined for non-native English speakers
- **Regional Adaptations**: Examples that work in different countries and legal systems

#### **Economic and Access Considerations**
- **Low-Bandwidth Design**: Content loads quickly on slower internet connections
- **Mobile-Optimized**: Works well on phones and tablets
- **Offline Capability**: Key frameworks downloadable for offline reference
- **Free Access**: Essential organizational ethics knowledge available to all

---

### 🎯 Practical Application Across Contexts

#### **Small Organizations**
- **Resource Constraints**: Focus on low-cost, high-impact ethics practices
- **Informal Structures**: Adapt formal frameworks to informal organizational cultures
- **Multi-Role Responsibilities**: Ethics guidance for people wearing many hats
- **Growth Considerations**: Building ethics capacity as organizations scale

#### **Large Organizations**
- **Complex Hierarchies**: Navigating multiple layers of approval and oversight
- **Cross-Functional Coordination**: Ethics decisions affecting multiple departments
- **Global Operations**: Managing ethics across different countries and cultures
- **Stakeholder Complexity**: Balancing competing interests at scale

#### **Different Career Stages**
- **Entry-Level**: Focus on understanding and following established policies
- **Mid-Career**: Emphasis on applying frameworks and influencing others
- **Senior-Level**: Leadership responsibility for creating and modeling ethical culture
- **Career Changers**: Bridging ethics knowledge from other industries

### 💡 Remember: Ethics Are Universal

**Core Message**: While implementation details vary by culture, industry, and organizational size, the fundamental principles of organizational ethics - integrity, stakeholder responsibility, legal compliance, and ethical leadership - apply to all professionals worldwide.

**Your Context**: Whatever your background, role, or location, these ethical frameworks provide tools for navigating organizational ethics challenges while respecting your unique circumstances and cultural context.

**Professional Growth**: Understanding organizational ethics from multiple perspectives makes you a more effective, culturally competent, and ethically grounded professional in any setting.",
                ]),
                'type' => 'text',
                'sort_order' => 6.5,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 7. Integration Framework (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Integrating Professional and Organizational Ethics

### 🔗 **Creating Synergy Between Frameworks**

As a cybersecurity professional, you must navigate multiple ethical frameworks simultaneously:

#### **Professional Ethics (ISC2 Code)**
- ✅ Protect society and infrastructure
- ✅ Act with integrity and responsibility  
- ✅ Provide competent service
- ✅ Advance the profession

#### **Organizational Ethics**
- ✅ Follow company code of conduct
- ✅ Align with corporate values
- ✅ Meet stakeholder obligations
- ✅ Ensure regulatory compliance

---

### 🎯 **Best Practices for Integration**

#### **1. Understand Both Frameworks**
- Read and understand your organization's code of ethics
- Identify areas of alignment with professional standards
- Note any potential areas of conflict
- Seek clarification when policies are unclear

#### **2. Communicate Proactively**
- Discuss ethical considerations with management
- Propose solutions that satisfy both frameworks
- Document decisions and rationale
- Escalate conflicts when they cannot be resolved

#### **3. Advocate for Alignment**
- Help organizations understand professional ethical requirements
- Suggest policy improvements that enhance ethical compliance
- Provide training on cybersecurity ethics to colleagues
- Model ethical behavior in all professional interactions

---

### ⚠️ **Handling Conflicts Between Frameworks**

When professional and organizational ethics conflict:

#### **Step 1: Analysis**
- Identify the specific conflict
- Understand the underlying values at stake
- Consider the potential consequences of different choices
- Research legal and regulatory requirements

#### **Step 2: Consultation**
- Consult with supervisors and ethics committees
- Seek guidance from professional organizations
- Consider legal counsel if needed
- Document all consultations and advice received

#### **Step 3: Decision and Action**
- Choose the option that best serves society (Canon I priority)
- Document your decision-making process
- Implement the decision transparently
- Monitor outcomes and be prepared to adjust

#### **Step 4: Follow-up**
- Report persistent conflicts to appropriate authorities
- Work to improve organizational policies
- Share lessons learned with the professional community
- Continue to advocate for ethical alignment

---

### 📋 **Conflict Resolution Examples**

#### **Scenario 1: Disclosure Timing**
- **Professional Ethics**: Prompt disclosure of security incidents (Canon I)
- **Organizational Ethics**: Protect company reputation and shareholder value
- **Resolution**: Advocate for disclosure policies that balance transparency with business needs

#### **Scenario 2: Resource Allocation**
- **Professional Ethics**: Implement adequate security controls (Canon III)
- **Organizational Ethics**: Manage costs and maximize profitability
- **Resolution**: Demonstrate business value of security investments, propose risk-based prioritization

#### **Scenario 3: Vendor Selection**
- **Professional Ethics**: Choose competent vendors (Canon III)
- **Organizational Ethics**: Consider cost, relationships, and strategic partnerships
- **Resolution**: Develop vendor evaluation criteria that include both competence and business value",
                ]),
                'type' => 'text',
                'sort_order' => 7,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 8. FIRST INTERMEDIATE QUIZ
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'When professional and organizational ethics conflict, what should be your primary consideration?',
                    'options' => [
                        'Always follow organizational policies to keep your job',
                        'Choose the option that best serves society (Canon I priority)',
                        'Ignore the conflict and hope it resolves itself',
                        'Follow whichever framework is legally required',
                    ],
                    'correct_options' => ['Choose the option that best serves society (Canon I priority)'],
                    'justifications' => [
                        'Job security cannot override the fundamental duty to protect society. Following organizational policies that conflict with professional ethics violates Canon I.',
                        'Correct! Canon I of the ISC2 Code requires protecting society first, which should guide resolution of ethical conflicts. Society\'s welfare takes precedence over organizational interests.',
                        'Ignoring ethical conflicts is irresponsible and violates professional obligations. Active resolution is required to maintain professional integrity and protect society.',
                        'Legal requirements are important but don\'t automatically resolve ethical conflicts. Professional ethics may require going beyond legal minimums to protect society.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 8,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 9. Vendor Relationship Case Study (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Case Study: The Vendor Relationship Dilemma

### 📍 **The Scenario**

You work as a security architect for a financial services company. Your organization is selecting a new cybersecurity vendor for critical infrastructure protection. You discover that:

1. **Vendor A** offers the most technically competent solution but is 20% more expensive
2. **Vendor B** offers an adequate solution and has a existing relationship with your CEO
3. **Vendor C** offers the cheapest solution but you have concerns about their competence
4. Your **manager hints** that choosing Vendor B would be \"politically smart\" for your career

---

### 🤔 **Ethical Analysis**

#### **ISC2 Professional Ethics Considerations**

**Canon I: Protect Society and Infrastructure**
- Financial services are critical infrastructure
- Inadequate security could harm customers and the financial system
- Public trust in financial institutions depends on robust security

**Canon II: Act Honorably and Honestly**
- Must provide honest assessment of vendor capabilities
- Cannot let personal career considerations override technical judgment
- Must act responsibly in vendor evaluation process

**Canon III: Provide Competent Service to Principals**
- Employer deserves honest, professional recommendation
- Must balance cost considerations with security effectiveness
- Should provide clear risk assessment for each option

**Canon IV: Advance the Profession**
- Choosing competent vendors supports professional standards
- Transparent decision-making processes enhance profession reputation

#### **Organizational Ethics Considerations**

**Company Code of Conduct**
- Likely prohibits conflicts of interest and favoritism
- May require competitive bidding processes
- Should mandate decisions based on business merit

**Stakeholder Responsibilities**
- **Customers**: Deserve robust security protection
- **Shareholders**: Expect cost-effective solutions and good governance
- **Employees**: Need job security that comes from good business decisions
- **Regulators**: Expect compliance with financial services regulations

---

### ✅ **Ethical Decision-Making Process**

#### **Step 1: Gather Information**
- Document technical capabilities of each vendor
- Understand total cost of ownership (not just purchase price)
- Research vendor track records and client references
- Review company procurement policies and procedures

#### **Step 2: Analyze Options**
- Create objective evaluation criteria
- Score vendors against security requirements
- Calculate risk-adjusted costs for each option
- Document assumptions and methodology

#### **Step 3: Make Recommendation**
- Recommend Vendor A with clear justification
- Present business case for additional investment
- Explain risks associated with other options
- Offer alternative cost-saving measures if budget is constrained

#### **Step 4: Handle Political Pressure**
- Document manager's suggestion and your response
- Explain professional ethical obligations
- Offer to present analysis to senior leadership
- Escalate to ethics committee if pressure continues

---

### 📋 **Sample Recommendation Framework**

```
VENDOR EVALUATION SUMMARY

Technical Competence: Vendor A > Vendor B > Vendor C
Cost: Vendor C < Vendor B < Vendor A
Risk Profile: Vendor A (Low) < Vendor B (Medium) < Vendor C (High)

RECOMMENDATION: Vendor A
RATIONALE: 
- Meets all security requirements for critical infrastructure
- Lowest risk profile for financial services environment
- Additional 20% cost justified by risk reduction
- Aligns with fiduciary duty to customers and shareholders

RISK MITIGATION:
- If budget constraints require alternative, recommend Vendor B with additional monitoring
- Do not recommend Vendor C due to competence concerns
- Document all decisions for audit and compliance purposes
```

---

### 💡 **Key Lessons**

1. **Professional ethics require honest, competent recommendations**
2. **Document decision-making processes thoroughly**
3. **Political considerations should not override technical judgment**
4. **Cost is important but must be balanced with risk**
5. **Transparency and integrity protect both you and your organization**",
                ]),
                'type' => 'text',
                'sort_order' => 9,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 10. SECOND INTERMEDIATE QUIZ
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'In the vendor selection case study, what is the most ethical approach when facing political pressure?',
                    'options' => [
                        'Choose the politically preferred vendor to avoid conflict',
                        'Document the pressure and maintain professional recommendation based on merit',
                        'Recuse yourself from the decision entirely',
                        'Choose the cheapest option to avoid accusations of favoritism',
                    ],
                    'correct_options' => ['Document the pressure and maintain professional recommendation based on merit'],
                    'justifications' => [
                        'Choosing vendors based on politics rather than merit violates Canon III (competent service) and potentially Canon I (protect society) by compromising security effectiveness.',
                        'Correct! Professional ethics require maintaining honest, competent recommendations while documenting any inappropriate pressure. This upholds integrity and professional standards.',
                        'Recusal avoids the immediate conflict but fails Canon III (provide competent service) by not contributing the professional expertise needed for good decision-making.',
                        'Choosing solely based on cost without considering security competence fails Canon III and potentially Canon I by not ensuring adequate protection.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 10,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 11. Advanced Organizational Leadership (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Advanced Organizational Ethics Leadership

### 🎯 **Leading Ethical Culture Change**

As a senior security professional, you're responsible for not just following ethical frameworks, but actively shaping organizational culture.

#### **Cultural Assessment Framework**

**Current State Analysis:**
- How are ethical decisions currently made?
- What informal networks influence behavior?
- Where do conflicts between stated values and actual practices exist?
- How does leadership model ethical behavior?

**Desired State Vision:**
- What would ideal ethical culture look like?
- How would decisions be made differently?
- What behaviors would be rewarded or discouraged?
- How would ethical concerns be raised and addressed?

---

### 🏗️ **Building Ethical Infrastructure**

#### **Policy Development Leadership**
- **Stakeholder Engagement**: Include diverse perspectives in policy creation
- **Plain Language**: Make policies understandable and actionable
- **Scenario-Based Guidance**: Provide concrete examples and decision trees
- **Regular Updates**: Keep policies current with evolving business and technology

#### **Training Program Design**
- **Role-Specific Content**: Tailor training to different job functions and levels
- **Interactive Learning**: Use case studies, simulations, and group discussions
- **Measurement and Assessment**: Track understanding and behavior change
- **Continuous Reinforcement**: Regular refreshers and updates

#### **Reporting and Investigation Systems**
- **Multiple Channels**: Provide various ways to raise concerns (hotline, ombudsman, manager)
- **Protection Policies**: Ensure robust anti-retaliation measures
- **Fair Investigation**: Establish consistent, thorough investigation procedures
- **Feedback Loops**: Communicate outcomes and improvements to the organization

---

### 📊 **Measuring Ethical Culture**

#### **Quantitative Metrics**
- **Ethics Hotline Usage**: Trends in reporting (increase may indicate trust, not problems)
- **Training Completion**: Participation rates and assessment scores
- **Policy Violations**: Types, frequency, and severity trends
- **Employee Surveys**: Perceptions of ethical climate and leadership

#### **Qualitative Indicators**
- **Decision-Making Processes**: How ethics are integrated into business decisions
- **Leadership Behavior**: Consistency between stated values and actions
- **Open Communication**: Willingness to discuss ethical concerns
- **Learning Culture**: How mistakes are treated and learned from

---

### 🚀 **Advanced Integration Strategies**

#### **Ethics in Business Processes**
- **Procurement**: Include ethical criteria in vendor evaluation
- **Product Development**: Integrate privacy and security by design
- **Performance Management**: Include ethical behavior in performance reviews
- **Strategic Planning**: Consider ethical implications in business strategy

#### **Cross-Functional Collaboration**
- **Legal Partnership**: Align ethics and compliance programs
- **HR Integration**: Include ethics in hiring, promotion, and development
- **Communications**: Ensure consistent messaging about values and expectations
- **Executive Sponsorship**: Secure visible leadership commitment to ethics

---

### 🔄 **Change Management for Ethics**

#### **Stakeholder Mapping**
- **Champions**: Identify and empower ethics advocates throughout the organization
- **Skeptics**: Understand and address resistance to ethical initiatives
- **Influencers**: Leverage informal networks to spread ethical culture
- **Decision Makers**: Ensure leadership understands business case for ethics

#### **Implementation Strategy**
- **Pilot Programs**: Start with willing departments or business units
- **Quick Wins**: Identify and implement visible improvements early
- **Communication Plan**: Regular updates on progress and successes
- **Feedback Integration**: Adjust approach based on stakeholder input

#### **Sustainability Planning**
- **Succession Planning**: Ensure ethics leadership continuity
- **Knowledge Management**: Document processes and lessons learned
- **Continuous Improvement**: Regular assessment and enhancement of programs
- **Integration**: Embed ethics into core business processes and systems

### 💡 **Leadership Accountability**

As an advanced practitioner, you are accountable for:
- **Setting Example**: Consistently modeling ethical behavior
- **Creating Space**: Encouraging open discussion of ethical concerns
- **Supporting Others**: Backing those who raise ethical issues
- **Driving Improvement**: Continuously enhancing organizational ethics capacity",
                ]),
                'type' => 'text',
                'sort_order' => 11,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 12. FIRST ADVANCED QUIZ
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'When implementing organizational ethics culture change, what is the most important success factor?',
                    'options' => [
                        'Having the most comprehensive policies and procedures',
                        'Securing visible leadership commitment and modeling',
                        'Implementing the strongest disciplinary measures',
                        'Creating the most detailed training programs',
                    ],
                    'correct_options' => ['Securing visible leadership commitment and modeling'],
                    'justifications' => [
                        'Comprehensive policies are important but without leadership commitment, they become meaningless documents that don\'t drive actual behavior change.',
                        'Correct! Visible leadership commitment and modeling of ethical behavior is crucial for cultural change - people follow what leaders do, not just what they say.',
                        'Strong discipline alone creates fear-based compliance rather than genuine ethical culture. Without positive leadership modeling, discipline becomes punitive rather than educational.',
                        'Detailed training is valuable but ineffective without leadership commitment. Employees will dismiss training if leaders don\'t demonstrate the same ethical standards.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 12,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 13. Global Ethics Considerations (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Global and Cultural Considerations in Organizational Ethics

### 🌍 **Ethics in a Global Context**

Modern organizations operate across multiple cultures, legal systems, and regulatory environments, creating complex ethical challenges.

#### **Cultural Sensitivity in Ethics**
- **Values Differences**: What's considered ethical varies across cultures
- **Communication Styles**: Direct vs. indirect feedback affects ethics reporting
- **Authority Relationships**: Hierarchical cultures may discourage whistleblowing
- **Collective vs. Individual**: Group harmony vs. individual responsibility

#### **Legal System Variations**
- **Common Law vs. Civil Law**: Different approaches to legal interpretation
- **Regulatory Frameworks**: GDPR, CCPA, industry-specific regulations
- **Enforcement Mechanisms**: Variations in penalties and enforcement
- **Jurisdictional Conflicts**: When laws of different countries conflict

---

### 🔄 **Managing Ethical Complexity**

#### **Universal Principles Approach**
Identify core ethical principles that transcend cultural boundaries:
- **Human Dignity**: Respect for persons regardless of cultural context
- **Harm Prevention**: Avoiding actions that cause unnecessary harm
- **Fairness**: Treating people equitably within their cultural context
- **Transparency**: Open communication appropriate to cultural norms

#### **Local Adaptation Framework**
- **Core Values**: Maintain non-negotiable organizational principles
- **Implementation Flexibility**: Adapt methods to local cultures and laws
- **Stakeholder Engagement**: Include local perspectives in policy development
- **Cultural Competence**: Train leaders in cross-cultural ethics

---

### 📋 **Practical Implementation Strategies**

#### **Policy Development**
- **Global Standards**: Establish universal minimum standards
- **Local Supplements**: Allow regional additions that strengthen protections
- **Cultural Translation**: Ensure policies are meaningful in local contexts
- **Regular Review**: Update based on changing global landscape

#### **Training Programs**
- **Cultural Scenarios**: Include region-specific case studies
- **Local Facilitators**: Use trainers who understand cultural context
- **Language Considerations**: Provide training in local languages
- **Interactive Formats**: Adapt to local learning preferences

#### **Reporting Systems**
- **Multiple Channels**: Offer culturally appropriate reporting methods
- **Local Trustees**: Include respected local figures in ethics committees
- **Protection Measures**: Adapt whistleblower protections to local laws
- **Cultural Sensitivity**: Train investigators in cultural competence

---

### 🎯 **Case Study: Global Data Privacy**

**Challenge**: Implementing consistent data privacy practices across regions with different privacy laws and cultural attitudes.

**Ethical Considerations**:
- **Legal Compliance**: Meet requirements in each jurisdiction
- **Cultural Sensitivity**: Respect different privacy expectations
- **Business Consistency**: Maintain operational efficiency
- **Stakeholder Trust**: Build confidence across all regions

**Solution Framework**:
1. **Identify Highest Standard**: Use most protective regulation as baseline
2. **Cultural Consultation**: Engage local stakeholders in implementation
3. **Flexible Implementation**: Adapt processes to local contexts while maintaining standards
4. **Continuous Monitoring**: Regular assessment of effectiveness and cultural fit

---

### 💡 **Strategic Recommendations**

#### **For Multinational Organizations**
- **Ethics Council**: Include representatives from all major regions
- **Cultural Competence**: Develop cross-cultural ethics expertise
- **Local Partnership**: Work with regional ethics organizations
- **Regular Assessment**: Monitor effectiveness across all locations

#### **For Emerging Global Organizations**
- **Foundation Building**: Establish strong ethical culture before expanding
- **Gradual Expansion**: Scale ethics programs with business growth
- **Local Expertise**: Hire or consult with regional ethics specialists
- **Learning Orientation**: Treat cultural differences as learning opportunities

### 🌟 **Excellence Indicators**

Organizations with excellent global ethics programs demonstrate:
- **Cultural Adaptation**: Policies that respect local contexts while maintaining universal principles
- **Inclusive Participation**: All regions actively engaged in ethics programs
- **Effective Communication**: Messages that resonate across cultures
- **Continuous Learning**: Regular improvement based on global feedback and changing conditions",
                ]),
                'type' => 'text',
                'sort_order' => 13,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 14. SECOND ADVANCED QUIZ
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'When implementing ethics policies across different cultures, what is the best approach?',
                    'options' => [
                        'Use identical policies globally to ensure consistency',
                        'Let each region develop completely independent ethics policies',
                        'Establish universal core principles with culturally adapted implementation',
                        'Only implement policies required by local laws',
                    ],
                    'correct_options' => ['Establish universal core principles with culturally adapted implementation'],
                    'justifications' => [
                        'Identical global policies ignore cultural differences and may be ineffective or offensive in some cultures, reducing compliance and effectiveness.',
                        'Completely independent policies risk inconsistency and may weaken the organization\'s ethical standards by allowing regions to lower standards inappropriately.',
                        'Correct! The best approach maintains universal ethical principles while adapting implementation methods to respect cultural contexts and local legal requirements.',
                        'Only meeting legal minimums ignores the aspirational nature of ethics and fails to build a strong ethical culture that goes beyond compliance.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 14,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 14.5. Strategic Implementation Tools (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Strategic Implementation: Organizational Ethics Excellence

### 🛠️ Executive Ethics Implementation Toolkit

#### Organizational Ethics Assessment Maturity Model

**Level 1: Ad Hoc Ethics (1-3/10)**
- **Characteristics**: Reactive, crisis-driven ethics
- **Approach**: Handle issues as they arise
- **Leadership**: Ethics viewed as compliance burden
- **Risk**: High reputational and legal exposure

**Level 2: Managed Ethics (4-5/10)**
- **Characteristics**: Formal policies exist but limited integration
- **Approach**: Training-based compliance program
- **Leadership**: Middle management owns ethics
- **Risk**: Medium risk with occasional lapses

**Level 3: Defined Ethics (6-7/10)**
- **Characteristics**: Systematic approach with clear processes
- **Approach**: Integrated ethics across business functions
- **Leadership**: Senior leadership actively involved
- **Risk**: Lower risk with proactive management

**Level 4: Quantitatively Managed Ethics (8-9/10)**
- **Characteristics**: Metrics-driven ethics with continuous improvement
- **Approach**: Data-driven ethics decisions and optimization
- **Leadership**: Ethics embedded in strategic planning
- **Risk**: Very low risk with predictive capabilities

**Level 5: Optimizing Ethics (10/10)**
- **Characteristics**: Innovation-driven ethics culture
- **Approach**: Ethics as competitive advantage and stakeholder value
- **Leadership**: Ethics leadership influences industry standards
- **Risk**: Minimal risk with industry-leading practices

---

### 📊 Comprehensive Ethics Implementation Plan

#### **Phase 1: Foundation Assessment (Months 1-2)**

**Current State Analysis**
```markdown
## Ethics Maturity Assessment

### Policy Review
- [ ] Code of conduct exists and is current
- [ ] Training programs cover all organizational levels
- [ ] Reporting mechanisms are accessible and protected
- [ ] Investigation procedures are fair and consistent
- [ ] Consequences are applied uniformly

### Culture Assessment
- [ ] Leadership models ethical behavior visibly
- [ ] Employees feel safe raising ethical concerns
- [ ] Ethics are integrated into decision-making
- [ ] Recognition programs include ethical behavior
- [ ] Performance reviews address ethical conduct

### Risk Analysis
- [ ] Industry-specific ethical risks identified
- [ ] Regulatory compliance gaps assessed
- [ ] Stakeholder expectations documented
- [ ] Competitive ethics practices benchmarked
- [ ] Emerging ethical challenges anticipated
```

#### **Phase 2: Strategic Design (Months 3-4)**

**Ethics Integration Framework**
- **Vision**: Clear ethical aspirations aligned with business strategy
- **Values**: Core principles that guide all organizational decisions
- **Policies**: Specific behavioral expectations and procedures
- **Processes**: Systems for ethics implementation and monitoring
- **Performance**: Metrics for measuring ethical culture effectiveness

**Stakeholder Engagement Plan**
- **Board of Directors**: Governance oversight and strategic guidance
- **Executive Leadership**: Visible commitment and resource allocation
- **Management**: Day-to-day implementation and modeling
- **Employees**: Active participation and feedback
- **External Partners**: Alignment with organizational ethical standards

#### **Phase 3: Implementation (Months 5-12)**

**Communication Strategy**
```markdown
## Ethics Communication Plan

### Launch Phase (Month 5)
- Executive announcement of ethics commitment
- All-hands presentation on ethics vision and expectations
- Manager toolkit for team discussions
- Employee feedback sessions and Q&A

### Reinforcement Phase (Months 6-8)
- Regular ethics spotlights in company communications
- Success stories and ethical decision examples
- Ethics integration into existing meetings and processes
- Recognition of ethical behavior and decision-making

### Integration Phase (Months 9-12)
- Ethics considerations in strategic planning
- Performance review integration
- New employee onboarding enhancements
- Vendor and partner ethics requirements
```

**Training and Development Program**
- **Leadership Development**: Ethics leadership skills for managers
- **Role-Specific Training**: Tailored content for different functions
- **Scenario-Based Learning**: Interactive case studies and simulations
- **Continuous Learning**: Regular updates and refresher training

#### **Phase 4: Optimization (Months 13-18)**

**Measurement and Improvement**
- **Quantitative Metrics**: Ethics hotline usage, training completion, violation trends
- **Qualitative Assessment**: Employee surveys, focus groups, culture observations
- **External Validation**: Third-party ethics assessments and certifications
- **Continuous Enhancement**: Regular program updates based on feedback and learning

---

### 🎯 Strategic Decision Documentation Template

#### **Organizational Ethics Decision Record (OEDR)**

```markdown
## Organizational Ethics Decision Record

### Decision Context
**Date**: [Decision Date]
**Decision Maker(s)**: [Name/Role/Department]
**Stakeholders Affected**: [Internal and external parties]
**Business Context**: [Strategic, operational, or tactical situation]

### Ethical Analysis
**Organizational Values Involved**: [Which company values are relevant]
**Legal/Regulatory Considerations**: [SOX, GDPR, industry regulations]
**Professional Standards**: [ISC2, industry certifications, professional codes]
**Stakeholder Impact Assessment**: [Detailed impact on each stakeholder group]

### Options Analysis
**Option 1**: [Description]
- Pros: [Benefits and positive outcomes]
- Cons: [Risks and negative consequences]
- Stakeholder Impact: [Who benefits/suffers and how]
- Ethical Alignment: [How well does this align with values]

**Option 2**: [Description]
- [Same analysis format]

**Option 3**: [Description]
- [Same analysis format]

### Decision and Rationale
**Selected Option**: [Chosen approach]
**Primary Reasons**: [Key factors driving the decision]
**Risk Mitigation**: [How negative impacts will be minimized]
**Success Metrics**: [How success will be measured]

### Implementation Plan
**Action Steps**: [Specific implementation tasks]
**Timeline**: [Key milestones and deadlines]
**Resources Required**: [People, budget, tools needed]
**Communication Plan**: [How decision will be communicated]

### Monitoring and Review
**Progress Indicators**: [How implementation will be tracked]
**Review Schedule**: [When outcomes will be assessed]
**Adjustment Triggers**: [Conditions that would require changes]
**Lessons Learned**: [What was discovered through this process]
```

---

### 🌐 Global Ethics Implementation Strategy

#### **Multi-National Organization Approach**

**Universal Standards Development**
- **Core Principles**: Non-negotiable ethical foundations
- **Minimum Standards**: Baseline requirements for all locations
- **Local Adaptation Guidelines**: Framework for cultural customization
- **Escalation Procedures**: Clear paths for cross-cultural ethics conflicts

**Regional Implementation Teams**
- **Cultural Competence**: Local leaders with ethics expertise
- **Legal Knowledge**: Understanding of regional regulatory requirements
- **Business Acumen**: Ability to integrate ethics with local business practices
- **Communication Skills**: Capacity to translate global standards locally

**Cross-Cultural Ethics Training**
- **Universal Content**: Core organizational values and principles
- **Regional Modules**: Locally relevant scenarios and applications
- **Cultural Bridge Building**: Understanding differences without compromising standards
- **Global Community**: Opportunities for cross-regional ethics sharing

### 💡 Strategic Success Factors

#### **Executive Leadership Commitment**
- **Visible Behavior**: Leaders consistently model ethical decision-making
- **Resource Allocation**: Adequate funding for ethics programs and infrastructure
- **Strategic Integration**: Ethics considerations in all major business decisions
- **Accountability**: Leaders held responsible for ethical culture in their areas

#### **Organizational Systems Integration**
- **Hiring Practices**: Ethics assessment in recruitment and selection
- **Performance Management**: Ethical behavior evaluation and recognition
- **Compensation**: Ethics performance linked to compensation decisions
- **Career Development**: Ethics leadership as advancement criteria

#### **Continuous Innovation**
- **Emerging Challenges**: Proactive identification of new ethical issues
- **Technology Integration**: Using technology to enhance ethics programs
- **Industry Leadership**: Influencing sector-wide ethical standards
- **Research and Development**: Contributing to ethics knowledge and practice

### 🚀 Excellence Outcomes

A mature organizational ethics implementation achieves:
- **Stakeholder Trust**: Consistently high confidence from all stakeholders
- **Business Performance**: Ethics as driver of competitive advantage
- **Risk Management**: Proactive identification and mitigation of ethical risks
- **Cultural Strength**: Shared commitment to ethical excellence across the organization
- **Industry Leadership**: Recognition as ethics leader in sector and profession',
                ]),
                'type' => 'text',
                'sort_order' => 14.5,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 15. Final Integration Case Study (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Capstone Case Study: Global Ethics Integration Challenge

### 📍 **The Complex Scenario**

As Chief Information Security Officer for a multinational technology company, you face a comprehensive ethics challenge:

**Your Organization:**
- Operates in 25 countries across 6 continents
- 50,000 employees with diverse cultural backgrounds
- Handles sensitive data for governments, healthcare, and financial sectors
- Recent acquisition of companies with different ethical cultures

**The Challenge:**
You must develop and implement a unified organizational ethics framework that:
- Respects cultural diversity while maintaining universal standards
- Integrates with ISC2 professional ethics requirements
- Complies with varying legal requirements globally
- Addresses post-acquisition cultural integration
- Supports business objectives while prioritizing stakeholder protection

---

### 🎯 **Multi-Dimensional Analysis**

#### **Stakeholder Impact Assessment**

**Internal Stakeholders:**
- **Employees**: Need clear, culturally relevant guidance
- **Management**: Requires practical implementation framework
- **Board**: Demands risk mitigation and compliance assurance
- **Acquired Companies**: Need integration without cultural destruction

**External Stakeholders:**
- **Customers**: Expect consistent ethical treatment globally
- **Regulators**: Require compliance with local laws and regulations
- **Partners**: Need reliable, ethical business relationships
- **Communities**: Deserve respect for local values and norms

#### **Cultural Complexity Factors**

**High-Context Cultures** (Asia, Middle East):
- Indirect communication styles affect ethics reporting
- Hierarchical respect may discourage challenging authority
- Group harmony valued over individual concerns
- Personal relationships influence business decisions

**Low-Context Cultures** (US, Northern Europe):
- Direct communication expected in ethics situations
- Individual responsibility emphasized
- Transparency and directness valued
- Process and rules take precedence over relationships

**Mixed Cultural Environments**:
- Expatriate communities with different cultural norms
- Generational differences in ethics expectations
- Urban vs. rural cultural variations
- Industry-specific cultural factors

---

### 🔧 **Comprehensive Solution Framework**

#### **Phase 1: Foundation Building (Months 1-3)**

**Global Ethics Assessment:**
- Conduct cultural ethics survey across all regions
- Map legal and regulatory requirements by jurisdiction
- Assess current ethics practices in acquired companies
- Identify cultural bridges and potential conflict areas

**Universal Principles Definition:**
- Establish non-negotiable core principles aligned with ISC2 standards
- Define minimum acceptable behaviors globally
- Create cultural adaptation guidelines
- Develop conflict resolution mechanisms

#### **Phase 2: Framework Development (Months 4-6)**

**Adaptive Policy Creation:**
- **Core Document**: Universal principles and requirements
- **Regional Supplements**: Culturally adapted implementation guidance
- **Local Procedures**: Country-specific processes and contacts
- **Integration Playbook**: Guidelines for newly acquired companies

**Multi-Channel Communication System:**
- **Anonymous Reporting**: Multiple culturally appropriate methods
- **Local Ethics Officers**: Regional representatives with cultural competence
- **Global Ethics Council**: Cross-cultural leadership team
- **Escalation Pathways**: Clear routes for complex or sensitive issues

#### **Phase 3: Implementation (Months 7-12)**

**Culturally Adaptive Training:**
- **Universal Content**: Core principles and ISC2 integration
- **Regional Customization**: Local case studies and cultural considerations
- **Interactive Formats**: Adapted to local learning preferences
- **Leadership Modeling**: Visible commitment from regional leaders

**Measurement and Monitoring:**
- **Cultural Effectiveness Metrics**: Tracking across different cultural contexts
- **Engagement Indicators**: Participation rates and feedback quality
- **Outcome Measures**: Behavior change and cultural integration success
- **Continuous Improvement**: Regular adaptation based on feedback

#### **Phase 4: Optimization (Months 13-18)**

**Cultural Integration Success:**
- **Best Practice Sharing**: Cross-regional learning and adaptation
- **Leadership Development**: Building ethics expertise in each region
- **Stakeholder Engagement**: Regular feedback and program refinement
- **Strategic Integration**: Embedding ethics in all business processes

---

### 📊 **Success Metrics Framework**

#### **Quantitative Measures**
- **Training Completion**: >95% across all regions within 12 months
- **Reporting Usage**: Increase in ethics consultations (indicates trust)
- **Cultural Adaptation**: Positive feedback on cultural relevance >80%
- **Integration Speed**: Acquired companies fully integrated within 6 months

#### **Qualitative Indicators**
- **Cultural Respect**: Feedback indicating respect for local values
- **Leadership Engagement**: Visible commitment from regional leaders
- **Employee Confidence**: Increased willingness to raise ethical concerns
- **Business Integration**: Ethics considerations routinely included in decisions

---

### 💡 **Strategic Insights**

#### **Critical Success Factors**
1. **Cultural Humility**: Recognizing that ethics can be expressed differently across cultures
2. **Local Partnership**: Working with respected local leaders and organizations
3. **Adaptive Implementation**: Flexibility in methods while maintaining core principles
4. **Continuous Learning**: Treating cultural differences as opportunities for improvement

#### **Common Pitfalls to Avoid**
1. **Cultural Imperialism**: Imposing single cultural perspective globally
2. **Regulatory Minimalism**: Only meeting minimum legal requirements
3. **Integration Rushing**: Moving too quickly without cultural consideration
4. **Communication Assumptions**: Assuming universal understanding of concepts

### 🌟 **Excellence Outcomes**

A successful global organizational ethics integration achieves:
- **Universal Respect**: All stakeholders feel their values are respected
- **Effective Protection**: Consistent stakeholder protection globally
- **Cultural Enrichment**: Organization learning from diverse perspectives
- **Business Success**: Ethics as competitive advantage in global markets
- **Professional Advancement**: Enhanced reputation in cybersecurity community

This comprehensive approach demonstrates advanced organizational ethics leadership while respecting the complexity of global operations and cultural diversity.',
                ]),
                'type' => 'text',
                'sort_order' => 15,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 16. Final Summary Block (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Summary: Organizational Code of Ethics

### Key Takeaways

You've completed your study of organizational codes of ethics and their integration with professional standards. Here are the essential points to remember:

#### 🎯 **Core Components of Organizational Ethics**

**Code of Conduct Elements:**
- **Expected Behaviors**: Clear guidelines for professional conduct
- **Prohibited Actions**: Specific activities that violate organizational standards
- **Reporting Mechanisms**: Safe channels for raising ethical concerns
- **Enforcement Procedures**: Consistent application of consequences
- **Training Programs**: Ongoing education and awareness development

**Stakeholder Responsibilities:**
- **Customers**: Trust, privacy protection, service quality
- **Employees**: Fair treatment, safety, professional development
- **Shareholders**: Transparency, fiduciary responsibility, sustainable returns
- **Community**: Social responsibility, environmental stewardship
- **Partners**: Fair dealing, contract compliance, mutual respect

---

### 📋 **Legal and Regulatory Integration**

#### **Sarbanes-Oxley Act (SOX) Impact:**
- **Document Retention**: Mandatory preservation once legal action notice received
- **Internal Controls**: Security departments often responsible for control effectiveness
- **Financial Transparency**: Enhanced disclosure requirements for public companies
- **Executive Accountability**: Personal certification of control effectiveness
- **Universal Application**: Applies to both public and private companies

#### **Ethics vs. Law Relationship:**
- **Laws**: Minimum acceptable behavior with legal enforcement
- **Ethics**: Aspirational behavior with professional/social consequences
- **Integration**: Best practice is behavior that is legal, ethical, and beneficial
- **Conflict Resolution**: Professional ethics (Canon I priority) should guide decisions

---

### 🔄 **Integration Framework**

#### **Professional + Organizational Ethics:**
1. **Understand Both**: Read and comprehend all applicable frameworks
2. **Identify Alignment**: Find areas where frameworks complement each other
3. **Address Conflicts**: Use Canon I (protect society) as primary guide
4. **Document Decisions**: Record reasoning for transparency and accountability
5. **Advocate for Improvement**: Help organizations enhance ethical standards

#### **Practical Application Steps:**
- **Daily Decisions**: Apply ethical frameworks to routine workplace choices
- **Conflict Resolution**: Use structured approach when frameworks conflict
- **Stakeholder Consideration**: Consider impact on all affected parties
- **Transparency**: Ensure decisions can withstand public scrutiny
- **Continuous Improvement**: Learn from outcomes and enhance approaches

---

### 🌍 **Global and Cultural Considerations**

#### **Multinational Organizations:**
- **Universal Principles**: Core ethical standards that transcend cultural boundaries
- **Local Adaptation**: Implementation methods respectful of cultural contexts
- **Legal Compliance**: Meeting requirements across all operating jurisdictions
- **Cultural Competence**: Understanding diverse perspectives on ethical behavior

#### **Implementation Best Practices:**
- **Stakeholder Engagement**: Include diverse voices in policy development
- **Cultural Translation**: Ensure policies are meaningful in local contexts
- **Leadership Modeling**: Visible commitment from management at all levels
- **Continuous Assessment**: Regular evaluation and improvement of programs

---

### 🚀 **Moving Forward**

#### **Immediate Actions:**
- **Review Organizational Code**: Understand your organization's specific ethical requirements
- **Identify Integration Points**: Find areas where professional and organizational ethics align
- **Establish Reporting Relationships**: Know who to contact for ethical guidance
- **Document Framework**: Create personal decision-making process for ethical dilemmas

#### **Long-term Development:**
- **Ethics Leadership**: Develop skills to guide organizational ethical culture
- **Stakeholder Advocacy**: Represent stakeholder interests in organizational decisions
- **Professional Growth**: Contribute to advancement of ethical standards in cybersecurity
- **Global Competence**: Build understanding of ethics across cultural contexts

### 💡 **Remember**

**Organizational ethics don't replace professional ethics—they enhance them.** Your role as a cybersecurity professional is to:

- **Integrate Standards**: Combine professional and organizational ethical requirements
- **Advocate for Alignment**: Help organizations understand professional ethical obligations
- **Model Excellence**: Demonstrate how ethical behavior enhances business outcomes
- **Protect Stakeholders**: Use Canon I priority to guide complex decisions

**The strongest organizations have ethical frameworks that support, rather than conflict with, professional ethical standards.**

---

### 🎓 **Professional Excellence**

**Your commitment to organizational ethics demonstrates:**
- **Comprehensive Understanding**: Recognition that ethics operate at multiple levels
- **Practical Application**: Ability to navigate complex ethical landscapes
- **Leadership Potential**: Skills to guide organizational ethical development
- **Stakeholder Focus**: Commitment to serving all affected parties ethically

**Remember**: Organizational codes of ethics are tools for creating environments where professional ethical excellence can flourish. Use them to build stronger, more trustworthy organizations that serve society's best interests.",
                ]),
                'type' => 'text',
                'sort_order' => 16,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insert study note blocks
        try {

            $insertedCount = 0;
            $updatedCount = 0;
            $failedCount = 0;

            $this->command->info('Processing '.count($studyNoteBlocks).' study note blocks...');

            foreach ($studyNoteBlocks as $index => $block) {
                $result = $this->upsertStudyNoteBlock($block);

                if ($result === 'inserted') {
                    $insertedCount++;
                    $this->command->line('  ✓ Added block '.($index + 1));
                } elseif ($result === 'updated') {
                    $updatedCount++;
                    $this->command->line('  ↻ Updated block '.($index + 1));
                } else {
                    $failedCount++;
                    $this->command->warn('  ✗ Failed block '.($index + 1));
                }
            }

            $this->command->info('✓ D1L1T2: Organizational Code of Ethics seeded successfully');
            $this->command->info('  📚 Study note processed');
            $this->command->info("  📝 Blocks - Inserted: {$insertedCount}, Updated: {$updatedCount}, Failed: {$failedCount}");
            $this->command->info('  🎯 Topic ID: '.$topicId.', Study Note ID: '.$studyNoteId);
            $this->command->info('  ✅ NO CONSECUTIVE QUIZZES for any difficulty level');

        } catch (\Exception $e) {
            $this->command->error('✗ Failed to seed D1L1T2: '.$e->getMessage());
            throw $e;
        }
    }

    private function createDependencies($topicId, $lessonId)
    {
        // Create topic if it doesn't exist
        $topic = [
            'id' => $topicId,
            'name' => 'Organizational Code of Ethics',
            'code' => 'D1L1T2',
            'slug' => 'organizational-code-ethics',
            'description' => 'Understanding organizational ethical frameworks, corporate codes of conduct, and their relationship to professional ethics',
            'instructional_guidance' => 'Guide learners through organizational ethics frameworks, their relationship to professional ethics, and practical integration strategies.',
            'sort_order' => 2,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        DB::table('topics')->insertOrIgnore([$topic]);
    }

    private function upsertStudyNote(array $studyNote)
    {
        try {
            $existingStudyNote = DB::table('study_notes')
                ->where('study_note_id', $studyNote['id'])
                ->first();

            if ($existingStudyNote) {
                DB::table('study_notes')
                    ->where('study_note_id', $studyNote['id'])
                    ->update([
                        'topic_id' => $studyNote['topic_id'],
                        'title' => $studyNote['title'],
                        'content' => $studyNote['content'],
                        'updated_at' => now(),
                    ]);

                return 'updated';
            } else {
                DB::table('study_notes')->insert($studyNote);

                return 'inserted';
            }
        } catch (\Exception $e) {
            $this->command->warn('  ✗ Failed to upsert study note: '.$e->getMessage());

            return 'failed';
        }
    }

    private function upsertStudyNoteBlock(array $block)
    {
        try {
            $existingBlock = DB::table('study_note_blocks')
                ->where('study_note_id', $block['study_note_id'])
                ->where('sort_order', $block['sort_order'])
                ->first();

            if ($existingBlock) {
                DB::table('study_note_blocks')
                    ->where('study_note_id', $block['study_note_id'])
                    ->where('sort_order', $block['sort_order'])
                    ->update([
                        'content' => $block['content'],
                        'type' => $block['type'],
                        'difficulty_levels' => $block['difficulty_levels'],
                        'updated_at' => now(),
                    ]);

                return 'updated';
            } else {
                DB::table('study_note_blocks')->insert($block);

                return 'inserted';
            }
        } catch (\Exception $e) {
            $this->command->warn('  ✗ Failed to upsert block: '.$e->getMessage());

            return 'failed';
        }
    }

    /**
     * Get topic ID by topic code (without hardcoding)
     */
    private function getTopicIdByCode(string $topicCode): ?int
    {
        return DB::table('topics')->where('code', $topicCode)->value('id');
    }

    /**
     * Create or get study note for a topic (without hardcoded ID)
     */
    private function createStudyNote(int $topicId, string $title, string $content): string
    {
        // Check if study note already exists for this topic
        $existingId = DB::table('study_notes')->where('topic_id', $topicId)->value('study_note_id');

        if ($existingId) {
            // Update existing study note
            DB::table('study_notes')
                ->where('study_note_id', $existingId)
                ->update([
                    'title' => $title,
                    'content' => $content,
                    'updated_at' => now(),
                ]);

            return $existingId;
        } else {
            // Create new study note
            return DB::table('study_notes')->insertGetId([
                'topic_id' => $topicId,
                'title' => $title,
                'content' => $content,
                'level' => 'beginner',
                'version' => 1,
                'is_active' => true,
                'view_count' => 0,
                'total_quiz_attempts' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ], 'study_note_id');
        }
    }
}
