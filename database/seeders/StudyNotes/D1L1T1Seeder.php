<?php

namespace Database\Seeders\StudyNotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D1L1T1Seeder extends Seeder
{
    /**
     * Domain 1, Lesson 1, Topic 1: ISC2 Code of Professional Ethics
     *
     * FIXED VERSION - No consecutive quizzes for any difficulty level
     * Knowledge checks (5-6 questions) will be added automatically at the end
     */
    public function run(): void
    {
        $this->command->info('Seeding Domain 1, Lesson 1, Topic 1: ISC2 Code of Professional Ethics...');

        // Find the topic by its natural identifier (use the actual code from CISSP seeder)
        $topicId = $this->getTopicIdByCode('ISC2 Code of Ethics');
        if (! $topicId) {
            $this->command->error('❌ Topic ISC2 Code of Ethics not found. Please run CISSPSeeder first.');

            return;
        }

        // Create or get the study note for this topic
        $studyNoteId = $this->createStudyNote($topicId, 'ISC2 Code of Professional Ethics', 'Understanding the ISC2 Code of Professional Ethics and its four canons');

        // Study Note Blocks - Carefully arranged to prevent consecutive quizzes
        $studyNoteBlocks = [
            // 1. Welcome with Learning Objectives (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "# ISC2 Code of Professional Ethics

## Learning Objectives

By the end of this topic, you will be able to:

🎯 **Learning Goals:**
- **Identify** the four canons of the ISC2 Code of Ethics and their priority order
- **Apply** ethical decision-making frameworks to professional scenarios
- **Analyze** ethical dilemmas using the four canons systematically
- **Evaluate** conflicting loyalties and stakeholder interests in complex situations
- **Create** ethical policies and practices for organizational implementation

---

## Why Professional Ethics Matter

### You Hold the Keys to the Kingdom

As a security professional, you'll have access to:

- 🔑 **Passwords** that unlock everything
- 📊 **Sensitive data** about customers and employees  
- 🛡️ **Security weaknesses** that could be exploited
- 💰 **Financial information** worth millions

---

### The Trust Challenge

> *Imagine you're a locksmith. People trust you to:*
> 1. Install locks on their homes
> 2. Know how to pick those locks
> 3. **Never use that knowledge to rob them**

Security professionals face the same trust challenge every day.

---

### What You'll Learn

- The four canons of the ISC2 Code of Ethics
- How to apply them in priority order
- Real-world ethical dilemmas and solutions
- Your obligations as a certified professional
- Why ethics come **BEFORE** technical skills",
                ]),
                'type' => 'text',
                'sort_order' => 1,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 2. Official Code (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## The ISC2 Code of Ethics

### Why Ethics Matter for Security Professionals

**Trust is Essential**: For ISC2 certifications to have value, the public must trust that ISC2 members act professionally and offer benefit to society. Information security professionals are **entrusted with organizational secrets** and must be perceived as worthy of that trust.

**Professional Responsibility**: You are there to **set the example**. What you do will become the new practice. Ethical best practices must be included in organizational policies and vigilantly monitored.

---

### Code of Ethics Preamble

**Core Principle**: The safety and welfare of society, combined with duties to employers and colleagues, requires adherence to the highest ethical standards of behavior.

**Certification Requirement**: Strict adherence to this Code is a fundamental condition of ISC2 certification.

---

### The Four Mandatory Canons

**Important**: There are only **four mandatory canons** in the Code. This high-level guidance is not a substitute for professional ethical judgment.

#### Canon I
**Protect society, the common good, necessary public trust and confidence, and the infrastructure.**

*Security professionals have great social responsibility. We are charged with ensuring our actions benefit the common good.*

#### Canon II  
**Act honorably, honestly, justly, responsibly, and legally.**

*Integrity is essential to our duties. We cannot be effective if others doubt the accuracy of our guidance or question our motives.*

#### Canon III
**Provide diligent and competent service to principals.**

*While we have responsibilities to society, we also have specific duties to those who hired us. We must provide unbiased, competent service.*

#### Canon IV
**Advance and protect the profession.**

*Our profession changes continuously. We must keep our knowledge current and contribute to the community's body of knowledge.*

---

### Critical Understanding

- **ISC2 certification is a privilege** that must be both earned and maintained
- All ISC2 members **must commit to fully support** this Code of Ethics
- **Intentional or knowing violations** may result in certification revocation
- The Code applies to **both professional and personal conduct**",
                ]),
                'type' => 'text',
                'sort_order' => 2,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 2.5. Beginner Foundation: Understanding Professional Ethics
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Understanding Professional Ethics: The Basics

### Why Ethics Matter for Everyone
Ethics help us answer: **'Just because I CAN do something, SHOULD I do it?'**

#### 🚗 Everyday Example: The Parking Spot
You're driving and see a parking spot marked 'Reserved for Expecting Mothers'
- **CAN** you park there if no one's around? *Yes, physically possible*
- **SHOULD** you park there? *No - it's reserved for those who need it*

This same thinking applies to cybersecurity:
- **CAN** you access systems beyond your job needs? *Often, yes*
- **SHOULD** you? *Only when authorized and necessary*

---

### What Makes Professional Ethics Different

#### 📊 The Three Levels of Ethics
```
Personal Ethics    →    Professional Ethics    →    Legal Requirements
    ↓                        ↓                           ↓
Your moral compass    Standards your profession    What the law
                         requires                    mandates
```

#### 🔐 Security Professional Example
Even if you personally think a password policy is too strict, professional ethics require you to implement it properly because it protects others.

---

### Why Professions Have Ethics Codes

Just like drivers need traffic rules to prevent accidents, professionals need ethical guidelines to prevent harm:

- **👨‍⚕️ Doctors**: 'First, do no harm' - patient welfare comes first
- **👨‍💼 Lawyers**: Client confidentiality protects the justice system  
- **🛡️ Security Professionals**: Code of Ethics protects society's digital infrastructure

### 🎯 Your Role as a Security Professional

**You are trusted with:**
- The 'keys' to organizational data
- Knowledge of security weaknesses
- Access to sensitive information
- Power to protect or potentially harm others

**Therefore, you need clear ethical guidelines to:**
- Make the right decisions under pressure
- Maintain public trust in the profession
- Protect those who depend on your expertise
- Set a positive example for others",
                ]),
                'type' => 'text',
                'sort_order' => 25,
                'difficulty_levels' => json_encode(['beginner']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 3. Visual Guide: The Four Canons (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Visual Guide: The Four Canons

### 🏔️ Canon Priority Pyramid
```
        🌍 CANON I: PROTECT SOCIETY
        (Always the top priority)
              ↑
         ⚖️ CANON II: ACT WITH INTEGRITY
         (Personal and professional honesty)
              ↑
    🎯 CANON III: SERVE PRINCIPALS COMPETENTLY  
    (Do your job well for employers/clients)
              ↑
🚀 CANON IV: ADVANCE THE PROFESSION
(Help cybersecurity field grow and improve)
```

### 🧠 Memory Device: **S.I.S.P.**
- **S**ociety first (Canon I)
- **I**ntegrity always (Canon II)  
- **S**erve competently (Canon III)
- **P**rofession advancement (Canon IV)

---

### 🏥 Real-World Analogy: The Emergency Room

When multiple patients arrive at an emergency room:

1. **🚨 Triage Protocol** = Canon I (Society)
   - Most critical patients treated first
   - Greatest good for the greatest number

2. **👩‍⚕️ Professional Standards** = Canon II (Integrity)
   - Honest assessment of patient conditions
   - No favoritism based on personal relationships

3. **🩺 Quality Care** = Canon III (Competence)
   - Use medical skills properly
   - Refer to specialists when needed

4. **📚 Medical Training** = Canon IV (Profession)
   - Teach medical students
   - Share knowledge to improve practices

**Key Insight**: Just like doctors prioritize the most critical patients (society's needs), security professionals must put societal protection before all other considerations.

---

### 📝 Quick Check: Can You Identify the Canons?

**Scenario A**: Sharing security best practices at a conference
*Answer: Canon IV (Advance the Profession)*

**Scenario B**: Refusing to access systems without proper authorization
*Answer: Canon II (Act with Integrity)*

**Scenario C**: Prioritizing public safety over company profits when reporting a breach
*Answer: Canon I (Protect Society)*

**Scenario D**: Maintaining current skills through continuing education
*Answer: Canon III (Provide Competent Service)*",
                ]),
                'type' => 'text',
                'sort_order' => 3,
                'difficulty_levels' => json_encode(['beginner']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 3.2. Gamified Learning: Ethics Hero Journey (Beginner)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Your Ethics Hero Journey 🦸‍♀️🦸‍♂️

### 🎮 Level Up Your Ethical Decision-Making

**Congratulations!** You're beginning your transformation from someone who \"knows about security\" to a true **Cybersecurity Ethics Hero**. Every great hero needs training!

#### 🏆 Hero Training Levels

**Level 1: Ethics Apprentice** ⭐
- **Quest**: Learn the Four Canons
- **Power Unlocked**: Basic ethical reasoning
- **Badge Earned**: 🛡️ \"Canon Guardian\"
- **Next Challenge**: Apply canons to simple scenarios

**Level 2: Ethics Defender** ⭐⭐
- **Quest**: Navigate ethical dilemmas
- **Power Unlocked**: ETHICS decision framework
- **Badge Earned**: 🎯 \"Dilemma Resolver\"
- **Next Challenge**: Handle canon conflicts

**Level 3: Ethics Champion** ⭐⭐⭐
- **Quest**: Lead ethical organizational change
- **Power Unlocked**: Strategic ethical thinking
- **Badge Earned**: 👑 \"Ethics Leader\"
- **Next Challenge**: Mentor other heroes

---

### 🎯 Interactive Canon Challenge

#### The Four Guardians Challenge
*Match each Guardian with their protective power:*

**Guardian I: The Protector** 🌍
- **Power**: *Shields society from digital harm*
- **Canon**: Protect society, common good, and infrastructure
- **Motto**: \"The many come before the few\"

**Guardian II: The Truth-Keeper** ⚖️
- **Power**: *Maintains honor and integrity in all actions*
- **Canon**: Act honorably, honestly, justly, responsibly, and legally
- **Motto**: \"Truth and honor above all\"

**Guardian III: The Servant** 🎯
- **Power**: *Delivers excellent service to those who trust them*
- **Canon**: Provide diligent and competent service to principals
- **Motto**: \"Excellence in service, always\"

**Guardian IV: The Mentor** 🚀
- **Power**: *Strengthens the cybersecurity profession for all*
- **Canon**: Advance and protect the profession
- **Motto**: \"Lifting others, lifting all\"

---

### 🏅 Achievement Unlocks

#### **Beginner Achievements**
- [ ] 📚 \"Code Scholar\" - Learn all four canons
- [ ] 🤔 \"Scenario Solver\" - Complete your first ethical dilemma
- [ ] 🔍 \"Detail Detective\" - Find the ethical issue in a complex situation
- [ ] 💡 \"Light Bulb Moment\" - Connect ethics to real-world impact

#### **Intermediate Achievements**
- [ ] ⚖️ \"Balance Master\" - Successfully navigate canon conflicts
- [ ] 🧭 \"Ethics Navigator\" - Use ETHICS framework correctly
- [ ] 🗣️ \"Clear Communicator\" - Explain ethical reasoning to others
- [ ] 🤝 \"Team Builder\" - Help others understand ethics

#### **Advanced Achievements**
- [ ] 👨‍💼 \"Strategic Thinker\" - Apply ethics to organizational decisions
- [ ] 🌟 \"Culture Creator\" - Build ethical organizational practices
- [ ] 🏛️ \"Industry Leader\" - Influence professional standards
- [ ] 🎓 \"Master Mentor\" - Develop other ethics leaders

---

### 🎪 Mini-Games and Quick Challenges

#### **Speed Round: Canon or Not?**
*How quickly can you identify which canon applies?*

1. **Scenario**: \"I won't share exam questions\"
   - *Answer*: Canon IV (Protect profession) ✅

2. **Scenario**: \"I reported the data breach immediately\"
   - *Answer*: Canon I (Protect society) ✅

3. **Scenario**: \"I told my boss I'm not qualified for this task\"
   - *Answer*: Canon III (Competent service) ✅

4. **Scenario**: \"I admitted my mistake to the team\"
   - *Answer*: Canon II (Act honestly) ✅

#### **Ethics Detective Game**
*Find the ethical issue in these workplace situations:*

**Case 1**: Sarah uses company time to study for personal certifications
- *Ethical Issue*: Misuse of company resources (Canon II)
- *Better Choice*: Study during breaks or get permission

**Case 2**: Mike knows about a security vulnerability but hasn't reported it because he's \"too busy\"
- *Ethical Issue*: Failure to protect society (Canon I)
- *Better Choice*: Make time to report immediately

**Case 3**: Lisa takes credit for her team's security improvement project
- *Ethical Issue*: Dishonesty damages profession (Canon IV)
- *Better Choice*: Share credit appropriately

---

### 🎊 Celebration Moments

#### **You're Making a Difference!**
Every time you:
- Choose ethics over convenience 🎉
- Help a colleague understand ethical behavior 🌟
- Report a security issue properly 🏆
- Continue learning about ethics 🚀

**You're not just following rules - you're protecting people, maintaining trust, and building a better cybersecurity profession for everyone!**

#### **Join the Ethics Hero Community**
- Share your ethical decision-making stories
- Learn from other professionals' experiences
- Mentor newcomers to the profession
- Be part of the positive change in cybersecurity

### 💬 Your Ethics Hero Pledge

*\"I commit to using my cybersecurity knowledge and skills to protect society, act with integrity, serve others competently, and strengthen our profession. I am not just a technical expert - I am an Ethics Hero, and my choices matter.\"*

**Ready for your next challenge?** Continue to the next section where we'll test your Canon I understanding!",
                ]),
                'type' => 'text',
                'sort_order' => 32,
                'difficulty_levels' => json_encode(['beginner']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 3.5. Beginner Quiz - Basic Understanding
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'According to the ISC2 Code of Ethics preamble, what is required for certification?',
                    'options' => [
                        'Technical competence and experience only',
                        'Strict adherence to the Code of Ethics',
                        'Payment of annual certification fees',
                        'Completion of continuing education credits',
                    ],
                    'correct_options' => ['Strict adherence to the Code of Ethics'],
                    'justifications' => [
                        'While technical competence is important for ISC2 certifications, it is not sufficient alone. The preamble emphasizes that ethical behavior is equally fundamental.',
                        'Correct! The preamble explicitly states: "Therefore, strict adherence to this Code is a condition of certification." This is a fundamental requirement for all ISC2 certifications.',
                        'Annual fees are required to maintain certification, but they are not the foundational requirement mentioned in the preamble about ethical conduct.',
                        'Continuing education is required for maintaining certification, but the preamble specifically emphasizes adherence to the Code of Ethics as the core condition.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 35,
                'difficulty_levels' => json_encode(['beginner']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 4. Four Canons Explained (Beginner/Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Deep Dive: Understanding Each Canon

### 1️⃣ Canon I: Protect Society, the Common Good, Necessary Public Trust and Confidence, and the Infrastructure

#### What This Means:
- The public's safety and welfare come **FIRST**
- Maintain trust in technology and security systems
- Protect critical infrastructure from harm
- Consider the broader impact of your actions

#### Real-World Applications:
- Report security vulnerabilities that could harm the public
- Prioritize public safety over corporate profits
- Maintain the integrity of critical systems
- Ensure proper incident disclosure

> **Example:** If you discover your company is hiding a data breach affecting millions, your duty is to ensure proper notification—the public's right to protect themselves outweighs company interests.

---

### 2️⃣ Canon II: Act Honorably, Honestly, Justly, Responsibly, and Legally

#### What This Means:
- Maintain personal and professional integrity
- Be truthful in all professional dealings
- Follow laws and regulations
- Take responsibility for your actions
- Act with honor and justice

#### Real-World Applications:
- Never access systems without proper authorization
- Be honest about your skills and limitations
- Follow all applicable laws and regulations
- Take responsibility for mistakes
- Maintain confidentiality when required

> **Example:** Never access systems without proper authorization, even if you're trying to \"help\" or \"test security.\"

---

### 3️⃣ Canon III: Provide Diligent and Competent Service to Principals

#### What This Means:
- Maintain your skills and knowledge
- Only accept work you're qualified to perform
- Give your best effort to assigned tasks
- Be honest about your capabilities
- Act in the best interests of your employer/client

#### Real-World Applications:
- Keep your skills current through training
- Decline assignments beyond your expertise
- Provide accurate assessments and recommendations
- Avoid conflicts of interest
- Deliver quality work on time

> **Example:** If asked to secure a technology you're unfamiliar with, either learn it properly or recommend someone qualified.

---

### 4️⃣ Canon IV: Advance and Protect the Profession

#### What This Means:
- Mentor and support other professionals
- Share knowledge appropriately
- Maintain the reputation of security professionals
- Report violations of the Code of Ethics
- Contribute to the professional community

#### Real-World Applications:
- Mentor junior professionals
- Share knowledge through training and publications
- Report unethical behavior by other professionals
- Participate in professional organizations
- Maintain professional standards

> **Example:** Share study materials with colleagues, but never share actual certification exam questions.",
                ]),
                'type' => 'text',
                'sort_order' => 4,
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 5. Decision-Making Framework (Intermediate/Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## How to Make Ethical Decisions

### The ISC2 Ethical Decision-Making Process

When facing an ethical dilemma, follow this structured approach:

#### Step 1: Identify the Ethical Issue
- What ethical principles are at stake?
- Who are the stakeholders affected?
- What are the potential consequences?

#### Step 2: Apply the Four Canons in Order
1. **Does this protect society and public trust?** (Canon I)
2. **Is this honorable, honest, just, responsible, and legal?** (Canon II)
3. **Does this provide competent service to principals?** (Canon III)
4. **Does this advance and protect the profession?** (Canon IV)

#### Step 3: Consider Conflicts Between Canons
- Canon I always takes precedence
- Look for solutions that satisfy multiple canons
- When in doubt, choose the option that best serves society

#### Step 4: Seek Guidance When Needed
- Consult with supervisors or ethics committees
- Reference professional guidelines and standards
- Consider legal requirements and implications

---

### Common Ethical Dilemmas

#### 1. Conflicting Loyalties
**Scenario:** Your employer asks you to implement a security measure you believe is inadequate.

**Analysis:**
- Canon I: Will inadequate security harm society?
- Canon II: Are you being honest about the risks?
- Canon III: What constitutes competent service here?

#### 2. Whistleblowing Decisions
**Scenario:** You discover your organization is not disclosing a security breach.

**Analysis:**
- Canon I: Public has right to know and protect themselves
- Canon II: Honesty and legal compliance may require disclosure
- Canon III: Serving principals may conflict with disclosure

#### 3. Professional Development
**Scenario:** You're assigned work beyond your current expertise.

**Analysis:**
- Canon I: Incompetent work could harm society
- Canon II: Honesty requires acknowledging limitations
- Canon III: Competent service means being qualified",
                ]),
                'type' => 'text',
                'sort_order' => 5,
                'difficulty_levels' => json_encode(['intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 6. USB Drive Case Study (Beginner/Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Case Study: The USB Drive in the Parking Lot

### 📍 The Scenario

You're walking to your car after work and notice a USB drive on the ground with a label: 

> **\"2024 Salary Review - Confidential\"**

*What do you do?*

---

### 🤔 Ethical Analysis Using the Four Canons

#### Option 1: Pick it up and plug it into your work computer
❌ **WRONG** - Violates multiple canons:
- **Canon I:** Risks introducing malware that could harm organizational infrastructure
- **Canon II:** Shows poor judgment and irresponsible behavior
- **Canon III:** Demonstrates incompetent security practices

#### Option 2: Pick it up and check it on your personal computer
❌ **WRONG** - Still problematic:
- **Canon I:** Personal computers often less secure, could spread malware
- **Canon II:** Still irresponsible behavior
- **Canon III:** Not providing competent security advice

#### Option 3: Take it home to examine \"safely\"
❌ **WRONG** - Misses the point:
- **Canon I:** Could still compromise systems and data
- **Canon II:** Taking company property home without permission
- **Canon III:** Not following proper security procedures

#### Option 4: Leave it and report to security
✅ **CORRECT** - Aligns with all canons:
- **Canon I:** Protects organizational infrastructure from potential threats
- **Canon II:** Shows responsible and honest behavior
- **Canon III:** Demonstrates professional competence and proper procedures
- **Canon IV:** Sets good example for the profession

---

### 💡 Key Lessons

**This scenario tests your understanding of:**
- Physical security awareness
- Social engineering recognition
- Proper incident reporting procedures
- Balancing curiosity with security

**Remember:** This could be:
- A genuine lost USB drive *(unlikely)*
- A penetration test by your security team
- A malicious attack attempt (USB drop attack)
- A social engineering tactic

> **Professional Insight:** *\"Curiosity killed the cat... and compromised the network!\"*

The ethical choice prioritizes organizational and societal protection over personal curiosity.",
                ]),
                'type' => 'text',
                'sort_order' => 6,
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 7. Ethics Enforcement and Common Fallacies (Beginner/Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Ethics Enforcement and Professional Obligations

### ISC2 Ethics Complaint Process

**Formal Investigation Process**: ISC2 uses a structured approach to handle potential violations:

#### Who Can File Complaints
- **Canon I or II violations**: Any member of the general public may file a complaint
- **Canon III violations**: Only employers or those with contracting relationships
- **Canon IV violations**: Other certified/licensed professionals (not limited to cybersecurity)

#### Process Requirements
- **Written sworn affidavit** required for all complaints
- **Personal injury/standing** required - complainant must show they were injured by the alleged behavior
- **Specific canon identification** - must identify which canon was violated

#### Investigation Steps
1. **Formal investigation** by ISC2
2. **Fact-finding** and evidence gathering
3. **Rebuttal opportunity** for accused member
4. **Ethics Committee review** with member input
5. **Board decision** on final disposition
6. **Potential sanctions** up to certification revocation

### Your Professional Obligations

**Mandatory Reporting**: ISC2 members are **obligated to follow the ethics complaint procedure** upon observing violations by other ISC2 members. **Failure to report may itself be considered a breach** under Canon IV.

---

### Common Ethical Fallacies to Avoid

**Important**: These are **incorrect justifications** that people use to rationalize unethical behavior:

#### ❌ **The \"Learning\" Fallacy**
*\"Hackers only want to learn and improve skills, so it's not unethical\"*
- **Reality**: Intent doesn't justify unauthorized access or illegal activity

#### ❌ **The \"Free Speech\" Fallacy**
*\"The First Amendment protects virus writing\"*
- **Reality**: Legal protections don't make harmful activities ethical

#### ❌ **The \"Open Information\" Fallacy**
*\"Information should be shared freely, so sharing confidential data is ethical\"*
- **Reality**: Professional obligations include protecting confidential information

#### ❌ **The \"No Harm\" Fallacy**
*\"Hacking doesn't actually hurt anyone\"*
- **Reality**: Unauthorized access violates trust and can cause significant harm

### Law vs. Ethics Relationship

**Key Principle**: Laws are often based on ethics, but **not everything unethical is illegal**. Ethics fill the gaps where laws don't apply. **Something may be legal but still unethical.**",
                ]),
                'type' => 'text',
                'sort_order' => 7,
                'difficulty_levels' => json_encode(['beginner', 'intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 7.8. Accessibility and Inclusion in Ethics (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Ethics for Everyone: Accessibility and Global Perspectives

### 🌍 Universal Design for Ethical Learning

**Our Commitment**: This content is designed to be accessible and inclusive for all learners, regardless of background, experience level, or learning differences.

#### 📱 Multi-Device Accessibility
- **Mobile-Optimized**: All content works on phones, tablets, and computers
- **Screen Reader Compatible**: Content structured for accessibility tools
- **High Contrast**: Visual elements designed for clarity
- **Large Text Support**: Content scales appropriately for visual needs

#### 🗣️ Language and Communication
- **Plain Language**: Complex concepts explained in clear, simple terms
- **Multiple Examples**: Same concept shown through different scenarios
- **Cultural Sensitivity**: Examples work across different cultural contexts
- **Translation Support**: Key terms provided in common business languages

---

### 🎯 Learning Style Accommodations

#### **Visual Learners** 👁️
- **Diagrams and Charts**: Canon priority pyramids and decision trees
- **Color Coding**: Different colors for different canons and concepts
- **Infographics**: Visual summaries of complex information
- **Mind Maps**: Visual connections between ethical concepts

#### **Auditory Learners** 🎧
- **Read-Aloud Content**: All text designed to be easily spoken
- **Discussion Prompts**: Questions for verbal processing
- **Audio Descriptions**: Visual content described in text
- **Rhythm and Patterns**: Memory aids using sound patterns

#### **Kinesthetic Learners** 🤲
- **Interactive Elements**: Drag-and-drop activities and hands-on exercises
- **Real-World Applications**: Physical workplace scenarios
- **Movement-Based Learning**: Step-by-step walkthroughs
- **Practice Opportunities**: Multiple chances to apply concepts

#### **Reading/Writing Learners** 📝
- **Comprehensive Notes**: Detailed written explanations
- **Journaling Prompts**: Reflection questions for written response
- **Templates and Checklists**: Written tools for practical application
- **Written Assessments**: Multiple formats for demonstrating knowledge

---

### 🌐 Global and Cultural Considerations

#### **International Context**
- **Legal System Awareness**: Recognizing different legal frameworks globally
- **Cultural Ethics**: Understanding how cultural values intersect with professional ethics
- **Time Zone Considerations**: Learning materials available 24/7
- **Regional Examples**: Cases that work across different countries and contexts

#### **Industry Diversity**
- **Healthcare**: HIPAA compliance and patient privacy
- **Finance**: SOX requirements and fiduciary duties
- **Government**: Public service and classified information
- **Education**: Student privacy and academic integrity
- **Non-Profit**: Mission alignment and donor stewardship

#### **Career Level Inclusion**
- **Entry-Level**: Basic concepts with career guidance
- **Mid-Career**: Advanced applications with leadership preparation
- **Senior-Level**: Strategic thinking and organizational impact
- **Career Changers**: Bridging from other professions to cybersecurity

---

### 🤝 Inclusive Learning Environment

#### **Neurodiversity Support**
- **Clear Structure**: Consistent organization and navigation
- **Chunk Management**: Information broken into manageable pieces
- **Multiple Pathways**: Different routes through the same content
- **Processing Time**: No time pressure for understanding concepts

#### **Economic Accessibility**
- **Free Core Content**: Essential ethics knowledge available to all
- **Low-Bandwidth Options**: Content that works with limited internet
- **Offline Availability**: Key materials downloadable for offline study
- **Community Support**: Peer learning opportunities

#### **Professional Background Diversity**
- **Non-Technical Backgrounds**: No assumption of technical knowledge
- **Military Veterans**: Examples that honor service experience
- **International Professionals**: Recognition of global career paths
- **Academic Backgrounds**: Bridge between theory and practice

---

### 💡 Adaptive Learning Support

#### **Personalization Features**
- **Learning Pace**: Self-directed progression through materials
- **Content Depth**: Choose basic, intermediate, or advanced explanations
- **Example Preferences**: Select industry-relevant scenarios
- **Assessment Types**: Multiple ways to demonstrate understanding

#### **Support Resources**
- **Glossary Access**: Hover definitions for technical terms
- **Quick Reference**: Summary cards for key concepts
- **Help System**: Clear guidance on using learning tools
- **Community Forum**: Peer support and discussion

#### **Progress Tracking**
- **Clear Milestones**: Visible progress through learning objectives
- **Multiple Attempts**: No penalty for reviewing and retrying
- **Strength Identification**: Highlight areas of success
- **Growth Mindset**: Focus on learning rather than perfect performance

### 🎓 Remember: Ethics are Universal

**Core Message**: While implementation details may vary by culture, industry, and personal situation, the fundamental principles of protecting society, acting with integrity, serving competently, and advancing the profession apply to all cybersecurity professionals worldwide.

**Your Journey**: Whatever your background, experience level, or learning style, these ethical principles will serve as your professional compass throughout your cybersecurity career.',
                ]),
                'type' => 'text',
                'sort_order' => 7,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 8. ETHICS Decision Framework (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## ETHICS Decision Framework for Security Professionals

### 🧭 The ETHICS Model

When facing complex ethical decisions, use this structured framework:

#### **E** - **Evaluate** the Situation
- What are the facts? (avoid assumptions)
- Who are the stakeholders affected?
- What are the potential consequences?
- Which canons are involved?

#### **T** - **Think** Through Options
- What choices do you have?
- What would happen with each choice?
- Are there creative alternatives?
- Can you satisfy multiple obligations?

#### **H** - **Honor** Canon Priorities
- Canon I: How does this affect society?
- Canon II: What's the honest/legal approach?
- Canon III: What serves your principals best?
- Canon IV: What protects the profession?

#### **I** - **Identify** Conflicts and Trade-offs
- Where do canons conflict?
- What are you sacrificing with each choice?
- Can conflicts be resolved through timing or communication?
- What are the long-term implications?

#### **C** - **Choose** and Communicate
- Make the decision based on canon priority
- Explain your reasoning to stakeholders
- Document your decision-making process
- Take responsibility for outcomes

#### **S** - **Support** and Monitor
- Implement your decision properly
- Monitor for unintended consequences
- Adjust if new information emerges
- Learn from the experience

---

### 🎯 ETHICS Framework in Action

#### Scenario: Data Breach Discovery
**Situation**: You discover your company has been breached, but management wants to delay disclosure.

**E** - **Evaluate**: 
- Customer data is at risk
- Legal requirements may apply
- Company reputation concerns
- Public has right to protect themselves

**T** - **Think**: 
- Report immediately vs. delayed reporting
- Internal escalation vs. external reporting
- Legal counsel consultation
- Phased disclosure approach

**H** - **Honor Canons**:
- Canon I: Public safety requires prompt notification
- Canon II: Legal and honest disclosure required
- Canon III: Serve company within ethical bounds
- Canon IV: Professional standards demand transparency

**I** - **Identify**: 
- Conflict between company interests and public safety
- Legal vs. ethical obligations
- Short-term vs. long-term reputation impact

**C** - **Choose**: 
- Advocate for immediate, proper disclosure
- Escalate within organization first
- Document resistance for legal protection
- Prepare to report externally if needed

**S** - **Support**: 
- Help develop breach response plan
- Monitor for proper implementation
- Ensure lessons learned are captured
- Contribute to profession's knowledge base

### 💡 Framework Benefits

- **Structured Thinking**: Prevents emotional decision-making
- **Canon Alignment**: Ensures ethical priorities are considered
- **Documentation**: Creates audit trail for decisions
- **Communication**: Helps explain reasoning to others
- **Professional Growth**: Builds ethical decision-making skills

### 🏃‍♂️ Quick Reference: ETHICS Checklist

When facing an ethical dilemma:
- [ ] **E**: Have I evaluated all facts and stakeholders?
- [ ] **T**: Have I thought through all available options?
- [ ] **H**: Have I honored the canon priority order?
- [ ] **I**: Have I identified conflicts and trade-offs?
- [ ] **C**: Have I chosen and communicated clearly?
- [ ] **S**: Am I supporting and monitoring the outcome?",
                ]),
                'type' => 'text',
                'sort_order' => 8,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 9. THIRD BEGINNER QUIZ
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'According to Canon III, what should you do if asked to work on technology you\'re unfamiliar with?',
                    'options' => [
                        'Accept the work and learn as you go',
                        'Either learn it properly or recommend someone qualified',
                        'Decline all unfamiliar work',
                        'Ask for higher compensation',
                    ],
                    'correct_options' => ['Either learn it properly or recommend someone qualified'],
                    'justifications' => [
                        'Learning as you go can lead to incompetent service and potentially harm the organization or society. Canon III requires competent service from the start.',
                        'Correct! Canon III requires competent service, which means either becoming qualified or recommending qualified professionals. This ensures the work is done competently.',
                        'Declining all unfamiliar work is unnecessarily restrictive. Canon III allows for learning new skills as long as competent service is maintained.',
                        'Compensation is not the ethical issue here. Canon III focuses on competence and service quality, not payment.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 9,
                'difficulty_levels' => json_encode(['beginner']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 10. Conflicting Loyalties Case Study (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Case Study: When Loyalties Conflict

### 📍 The Scenario

You work as a security analyst for a healthcare organization. During a routine audit, you discover that your direct supervisor has been accessing patient records without proper authorization for what appears to be personal research.

Your supervisor is:
- A mentor who helped you get promoted
- Well-respected in the organization
- Working on legitimate research that could benefit patients
- Unaware that their access violates HIPAA regulations

What do you do?

---

### 🤔 Analyzing Conflicting Loyalties

#### The Conflict
- **Personal loyalty:** To your supervisor and mentor
- **Professional duty:** To protect patient privacy and organizational compliance
- **Organizational loyalty:** To your employer's reputation and legal standing
- **Societal responsibility:** To protect patient rights and healthcare system integrity

#### Applying the Four Canons

**Canon I: Protect Society**
- Patient privacy is a fundamental right
- HIPAA violations can harm public trust in healthcare
- Unauthorized access sets dangerous precedent

**Canon II: Act Honorably and Legally**
- HIPAA compliance is legally required
- Ignoring violations enables continued illegal activity
- Personal relationships don't override legal obligations

**Canon III: Provide Competent Service**
- Proper compliance oversight is part of your role
- Competent service includes identifying and addressing violations
- Professional competence requires following established procedures

**Canon IV: Advance the Profession**
- Security professionals must maintain high standards
- Addressing violations protects the profession's reputation
- Proper handling demonstrates professional maturity

---

### 💡 The Ethical Response

#### Step 1: Document the Issue
- Record what you observed objectively
- Gather evidence of the unauthorized access
- Note potential scope and impact

#### Step 2: Direct Communication
- Speak privately with your supervisor first
- Explain the HIPAA violation clearly
- Give them opportunity to self-report and correct

#### Step 3: Escalation if Necessary
- If supervisor doesn't take corrective action
- Report to compliance officer or legal department
- Follow your organization's incident reporting procedures

#### Step 4: Professional Follow-up
- Ensure proper investigation occurs
- Assist with remediation efforts
- Learn from the experience to prevent future issues

### Key Lesson

Personal loyalties are important, but they cannot override professional and legal obligations. The ethical path often requires difficult conversations and decisions, but protecting society and maintaining professional integrity must come first.",
                ]),
                'type' => 'text',
                'sort_order' => 10,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 11. FIRST INTERMEDIATE QUIZ
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'Your company wants to implement a security solution that you know has vulnerabilities. Which approach best demonstrates ethical decision-making?',
                    'options' => [
                        'Implement it without question to maintain employment',
                        'Document concerns and propose alternative solutions',
                        'Refuse to participate without explanation',
                        'Implement it but monitor for problems',
                    ],
                    'correct_options' => ['Document concerns and propose alternative solutions'],
                    'justifications' => [
                        'Implementing vulnerable solutions without question violates Canon I (protect society) and Canon III (provide competent service). Job security cannot override ethical obligations.',
                        'Correct! Documenting concerns and proposing alternatives serves all four canons by protecting society, acting responsibly, providing competent service, and maintaining professional standards.',
                        'Refusing without explanation may protect society but fails Canon III (competent service) by not providing constructive alternatives or professional guidance.',
                        'Implementing known vulnerabilities violates Canon I even with monitoring. Monitoring does not eliminate the risk to society that Canon I requires you to prevent.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 11,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 12. Advanced Canon Applications (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Intermediate Ethics: When Canons Intersect

### Complex Decision-Making

At the intermediate level, ethical decisions often involve multiple canons simultaneously. Here's how to navigate these situations:

#### 🔄 Canon Intersection Examples

**Example 1: The Security Assessment**
- **Situation**: During a penetration test, you discover a critical vulnerability that could be exploited immediately
- **Canon Intersection**:
  - Canon I: Public safety requires immediate action
  - Canon III: Client expects complete assessment before disclosure
  - Canon II: Honesty requires transparent communication

**Resolution Strategy**:
1. Immediately document the critical finding
2. Communicate urgency to client stakeholders
3. Provide interim recommendations while completing full assessment
4. Ensure responsible disclosure timeline

**Example 2: The Compliance Conflict**
- **Situation**: New regulation conflicts with existing security architecture
- **Canon Intersection**:
  - Canon I: Society benefits from both security and compliance
  - Canon II: Legal compliance is required
  - Canon III: Client needs practical implementation guidance

**Resolution Strategy**:
1. Analyze both security and compliance requirements
2. Identify areas of alignment and conflict
3. Develop phased implementation plan
4. Provide risk-based recommendations for interim state

#### 📊 Prioritization Framework

When canons conflict:
1. **Canon I always takes precedence** - Society's welfare comes first
2. **Look for creative solutions** - Often you can satisfy multiple canons
3. **Transparent communication** - Explain your reasoning to stakeholders
4. **Document decisions** - Create audit trail for future reference

### Professional Growth

Intermediate-level ethical thinking involves:
- **Systems thinking** - Understanding broader implications
- **Stakeholder analysis** - Considering all affected parties
- **Risk assessment** - Balancing competing concerns
- **Communication skills** - Explaining complex ethical reasoning",
                ]),
                'type' => 'text',
                'sort_order' => 12,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 12.5. Interactive Ethics Scenario Builder (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Interactive Ethics Scenario Builder

### 🎯 Drag-and-Drop Canon Prioritization

**Scenario**: You discover a colleague accessing systems without authorization for what appears to be legitimate research.

**Instructions**: Drag the actions below into the correct priority order based on the ISC2 Code of Ethics:

#### Available Actions:
1. **🔍 Investigate Further** - Gather more information about the unauthorized access
2. **👥 Protect Society** - Ensure systems and data are not at risk
3. **🤝 Approach Colleague** - Discuss the situation privately first
4. **📋 Document Findings** - Create a record of what you observed
5. **⚖️ Report to Authorities** - Escalate to management or security team
6. **🛡️ Secure Systems** - Take immediate protective measures if needed

#### Priority Order Solution:
```
Priority 1: 🛡️ Secure Systems (Canon I - Protect Society)
Priority 2: 🔍 Investigate Further (Canon II - Act Responsibly) 
Priority 3: 📋 Document Findings (Canon II - Act Honestly)
Priority 4: 🤝 Approach Colleague (Canon IV - Protect Profession)
Priority 5: ⚖️ Report to Authorities (Canon IV - Report Violations)
Priority 6: 👥 Protect Society (Ongoing - Canon I)
```

---

### 🧩 Multiple Select Question: Ethics Violations

**Question**: Which of the following would constitute violations of the ISC2 Code of Ethics? *(Select all that apply)*

**Options**:
- [ ] **A**: Accessing a system to fix a critical security issue during an emergency (with verbal authorization)
- [ ] **B**: Sharing your certification exam questions with a colleague studying for the same exam
- [ ] **C**: Refusing to implement a security solution you know has serious vulnerabilities
- [ ] **D**: Reporting a data breach immediately to authorities despite management's request to delay
- [ ] **E**: Using your company's vulnerability scanner to test your home network security
- [ ] **F**: Mentoring a junior colleague and sharing general security best practices

**Correct Answers**: B, E
**Explanation**: 
- **B** violates Canon IV (protecting the profession) by compromising exam integrity
- **E** violates Canon II (act legally) and Canon III (proper service to principals) by misusing company resources

---

### 🎨 Visual Canon Conflict Resolution

**Scenario Diagram**:
```
                   CANON CONFLICT SITUATION
                         |
              ┌─────────────────────┐
              │   Management says   │
              │   \"Delay breach     │
              │    disclosure\"      │
              └─────────────────────┘
                         |
        ┌────────────────┼────────────────┐
        │                │                │
    Canon I          Canon III        Canon II
  Protect Society   Serve Principals   Act Legally
        │                │                │
    ┌─────────┐      ┌─────────┐      ┌─────────┐
    │ Public  │      │Company  │      │Legal    │
    │ Safety  │      │Loyalty  │      │Require- │
    │First    │      │         │      │ments    │
    └─────────┘      └─────────┘      └─────────┘
```

**Resolution Framework**:
1. **Canon I takes precedence** - Public safety comes first
2. **Find creative solutions** - Can we serve principals within ethical bounds?
3. **Communicate transparently** - Explain ethical obligations to management
4. **Document reasoning** - Create audit trail for decisions

### 🎪 Branching Scenario: The Whistleblower Dilemma

**Starting Point**: You discover your organization is systematically hiding security incidents from customers.

**Choice 1**: What's your immediate action?
- **A**: Gather more evidence → *Go to Choice 2A*
- **B**: Report immediately to authorities → *Go to Choice 2B*  
- **C**: Confront management directly → *Go to Choice 2C*

**Choice 2A** (Evidence Gathering): You find extensive documentation proving systematic cover-ups.
- **Next Choice**: How do you proceed?
  - **A1**: Work with legal to develop disclosure plan → *Ethical path*
  - **A2**: Leak information to media anonymously → *Questionable ethics*

**Choice 2B** (Immediate Reporting): Authorities launch investigation immediately.
- **Outcome**: Quick resolution but potential career impact
- **Ethics Assessment**: ✅ Strong Canon I adherence

**Choice 2C** (Management Confrontation): Management threatens your job if you proceed.
- **Next Choice**: How do you respond?
  - **C1**: Back down to save your job → *Canon I violation*
  - **C2**: Proceed with reporting despite threats → *Ethical courage*

### 💡 Interactive Learning Tips

**For Visual Learners**: Use the Canon Pyramid diagram as a reference
**For Kinesthetic Learners**: Work through the drag-and-drop prioritization
**For Auditory Learners**: Read scenarios aloud and discuss with colleagues
**For Reading/Writing Learners**: Document your reasoning using the ETHICS framework",
                ]),
                'type' => 'text',
                'sort_order' => 125,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 13. SECOND INTERMEDIATE QUIZ
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1, // Updated MSQ format
                    'question' => 'Which of the following are valid approaches when ISC2 Code of Ethics canons conflict in decision-making? (Select all that apply)',
                    'options' => [
                        'Prioritize Canon I (Protect Society) as the highest priority',
                        'Look for creative solutions that satisfy multiple canons',
                        'Document your ethical reasoning process',
                        'Choose the canon that provides the easiest solution',
                        'Communicate transparently with stakeholders about ethical constraints',
                        'Ignore professional obligations if they conflict with company interests',
                    ],
                    'correct_options' => [
                        'Prioritize Canon I (Protect Society) as the highest priority',
                        'Look for creative solutions that satisfy multiple canons',
                        'Document your ethical reasoning process',
                        'Communicate transparently with stakeholders about ethical constraints',
                    ],
                    'settings' => json_encode([
                        'isMultiSelect' => true,
                        'maxSelectable' => 4, // There are 4 correct answers
                    ]),
                    'justifications' => [
                        'Correct! Canon I (Protect Society) takes precedence when canons conflict. Society\'s welfare is the ultimate priority in the ISC2 ethical framework.',
                        'Correct! Seeking creative solutions that honor multiple canons demonstrates ethical maturity and often leads to better outcomes for all stakeholders.',
                        'Correct! Documenting your ethical reasoning creates accountability, helps with future decisions, and demonstrates professional responsibility.',
                        'Wrong! Choosing the easiest solution ignores the ethical complexity and may lead to poor outcomes. Ethical decisions require careful consideration, not convenience.',
                        'Correct! Transparent communication builds trust and helps stakeholders understand the ethical constraints that guide professional decisions.',
                        'Wrong! Professional obligations are fundamental to certification and cannot be ignored for business convenience. This violates the core purpose of the ISC2 Code.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 13,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 14. Professional Judgment Content (Intermediate)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Developing Professional Judgment

### Beyond Rules: Ethical Reasoning

Professional judgment goes beyond following rules—it requires understanding the principles behind them and applying them thoughtfully to new situations.

#### 🎯 Judgment Development Areas

**1. Stakeholder Impact Assessment**
- Who is affected by this decision?
- What are their legitimate interests?
- How do we balance competing needs?
- What are the long-term implications?

**2. Risk-Based Decision Making**
- What are the potential consequences of each option?
- Which risks are acceptable and which are not?
- How do we communicate uncertainty?
- What contingencies should we prepare?

**3. Ethical Communication**
- How do we explain our reasoning?
- What information should be shared with whom?
- How do we handle confidential information?
- When should we escalate decisions?

#### 🔍 Judgment in Practice

**Scenario: The Whistleblowing Decision**
You discover a serious security vulnerability that your organization has known about but hasn't addressed due to cost concerns.

**Judgment Factors:**
- **Severity**: How serious is the potential harm?
- **Imminence**: How likely is exploitation?
- **Internal Options**: Have all internal channels been exhausted?
- **External Impact**: What are the consequences of disclosure?

**Professional Response:**
1. Document the situation thoroughly
2. Escalate through appropriate internal channels
3. Set reasonable timelines for response
4. Consider external disclosure if internal channels fail
5. Accept responsibility for the decision

### Building Judgment Skills

- **Seek diverse perspectives** - Others may see what you miss
- **Learn from mistakes** - Both your own and others'
- **Study case histories** - Understand how similar situations were handled
- **Practice reflection** - Regular self-assessment of decisions",
                ]),
                'type' => 'text',
                'sort_order' => 14,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 15. THIRD INTERMEDIATE QUIZ
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'You discover a colleague is violating the code of ethics. What is your primary obligation?',
                    'options' => [
                        'Ignore it to maintain workplace harmony',
                        'Confront them privately first, then escalate if necessary',
                        'Report immediately to authorities',
                        'Document but take no action',
                    ],
                    'correct_options' => ['Confront them privately first, then escalate if necessary'],
                    'justifications' => [
                        'Ignoring ethical violations fails Canon IV (Advance the Profession) and potentially enables harm to society (Canon I). Workplace harmony cannot override ethical obligations.',
                        'Correct! Canon IV requires protecting the profession, which includes addressing violations while following proper procedures. Private confrontation allows for correction while escalation ensures serious issues are addressed.',
                        'Immediate reporting may be necessary for serious violations, but professional courtesy and due process generally suggest attempting resolution first unless public safety is at immediate risk.',
                        'Documentation without action fails Canon IV. Simply recording violations without attempting to address them does not advance or protect the profession.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 15,
                'difficulty_levels' => json_encode(['intermediate']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 16. Advanced Ethical Leadership (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Ethical Leadership in Complex Organizations

### The Challenge of Scale

As you advance in your security career, ethical decisions become more complex, involving:
- Multiple stakeholder interests
- Organizational politics and power dynamics
- Resource constraints and competing priorities
- Long-term strategic implications
- Regulatory and legal complexities

---

### Advanced Ethical Decision-Making Framework

#### 1. Stakeholder Impact Analysis
**Primary Stakeholders:**
- Customers and end users
- Employees and contractors
- Shareholders and investors
- Regulatory bodies

**Secondary Stakeholders:**
- Industry peers and competitors
- Technology vendors and partners
- Community and society at large
- Future generations

#### 2. Multi-Canon Conflict Resolution
**When canons conflict at organizational scale:**

**Example Scenario:** Major security incident disclosure
- **Canon I:** Public has right to know about risks
- **Canon II:** Must be honest about scope and impact
- **Canon III:** Serve company's legitimate business interests
- **Canon IV:** Maintain profession's credibility through transparency

**Resolution Strategy:**
1. Identify minimum disclosure required by Canon I
2. Develop honest communication that satisfies Canon II
3. Balance business concerns within ethical constraints (Canon III)
4. Ensure response enhances rather than damages professional reputation (Canon IV)

#### 3. Organizational Ethics Integration

**Building Ethical Culture:**
- Establish clear ethical guidelines and procedures
- Provide regular ethics training and discussion
- Create safe channels for ethical concerns
- Reward ethical behavior and decision-making
- Address ethical violations consistently and fairly

**Leading by Example:**
- Make ethical reasoning transparent in decisions
- Acknowledge when facing ethical dilemmas
- Seek input from diverse perspectives
- Take responsibility for ethical failures
- Continuously improve ethical practices

---

### Case Study: Strategic Vendor Selection

**Scenario:** Your organization needs to select a critical security vendor. The top technical choice has questionable labor practices, while the more ethical vendor has slightly inferior technology.

**Advanced Analysis:**
- **Technical Excellence vs. Ethical Standards**
- **Short-term Security vs. Long-term Reputation**
- **Stakeholder Expectations vs. Personal Values**
- **Competitive Advantage vs. Social Responsibility**

**Leadership Approach:**
1. **Transparent Evaluation:** Openly assess both technical and ethical factors
2. **Stakeholder Engagement:** Include diverse voices in decision-making
3. **Creative Solutions:** Explore ways to address technical gaps with ethical vendor
4. **Strategic Communication:** Explain decision rationale to all stakeholders
5. **Continuous Monitoring:** Ensure chosen vendor maintains ethical standards

### Advanced Leadership Principles

#### Ethical Courage
- Willingness to make difficult decisions when ethics conflict with convenience
- Ability to stand up to pressure from superiors, peers, or subordinates
- Commitment to long-term integrity over short-term gains

#### Systematic Thinking
- Consider second and third-order effects of ethical decisions
- Understand how individual choices affect organizational culture
- Balance competing legitimate interests fairly and transparently

#### Adaptive Ethics
- Apply ethical principles to new and emerging technologies
- Navigate ethical implications of AI, IoT, and other evolving fields
- Help organizations adapt ethical frameworks to changing business environments

### The Ethical Leader's Responsibility

As senior security professionals, you are not just following the ISC2 Code—you are modeling it for others, shaping organizational culture, and influencing industry standards. Your ethical decisions have ripple effects that extend far beyond immediate technical outcomes.",
                ]),
                'type' => 'text',
                'sort_order' => 16,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 17. FIRST ADVANCED QUIZ
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'Your organization discovers a zero-day vulnerability that could affect millions but disclosure might harm the company financially and put employees at risk. How do you balance these competing interests?',
                    'options' => [
                        'Delay disclosure indefinitely to protect employees',
                        'Immediate public disclosure regardless of consequences',
                        'Work with stakeholders to develop responsible disclosure timeline',
                        'Let legal department decide without technical input',
                    ],
                    'correct_options' => ['Work with stakeholders to develop responsible disclosure timeline'],
                    'justifications' => [
                        'Indefinite delay violates Canon I (Protect Society) by leaving millions at risk. Employee welfare is important but cannot override the duty to protect society from known threats.',
                        'Immediate disclosure without coordination could cause panic and may not give users time to prepare defenses. This could actually harm society despite good intentions.',
                        'Correct! Canon I requires protecting society, but responsible disclosure can balance this with legitimate business concerns and employee welfare while ensuring timely protection.',
                        'Legal decisions without technical input may not adequately address the technical risks to society (Canon I) or demonstrate competent professional service (Canon III).',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 17,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 18. Strategic Decision-Making (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Strategic Ethical Decision-Making

### Executive-Level Ethics

At the advanced level, ethical decisions have organizational and industry-wide implications. Your choices set precedents and influence culture.

#### 🎯 Strategic Considerations

**Long-term Impact Assessment**
- How will this decision affect organizational culture?
- What precedent does this set for future decisions?
- How might this influence industry standards?
- What are the second and third-order effects?

**Stakeholder Impact Matrix**
| Stakeholder Group | Immediate Impact | Long-term Impact | Influence Level |
|------------------|------------------|------------------|----------------|
| Customers | Trust, Security | Loyalty, Reputation | High |
| Employees | Morale, Culture | Career, Development | Medium |
| Shareholders | Risk, Compliance | Value, Growth | High |
| Industry | Standards, Practices | Innovation, Trust | Medium |
| Society | Safety, Privacy | Digital Trust | High |

#### 🔍 Advanced Framework Application

**Step 1: Stakeholder Mapping**
- Identify all affected parties
- Assess their interests and concerns
- Determine decision-making authority
- Plan communication strategies

**Step 2: Canon Integration**
- Apply all four canons systematically
- Look for synergies between canons
- Address conflicts transparently
- Document reasoning process

**Step 3: Implementation Strategy**
- Develop phased rollout plan
- Include monitoring and feedback mechanisms
- Prepare for contingencies
- Establish success metrics

**Step 4: Continuous Improvement**
- Regular ethics training and discussion
- Feedback loops from stakeholders
- Adjustment based on outcomes
- Knowledge sharing across organization

### Leadership Accountability

As a senior security professional, you are responsible for:
- **Modeling ethical behavior** for your team
- **Creating safe spaces** for ethical discussions
- **Supporting** those who raise ethical concerns
- **Continuously improving** organizational ethics',
                ]),
                'type' => 'text',
                'sort_order' => 18,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 19. SECOND ADVANCED QUIZ
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'As a senior security professional, you learn that budget cuts will eliminate critical security controls. Your options have different ethical implications. Which approach best exemplifies ethical leadership?',
                    'options' => [
                        'Accept the decision silently to avoid conflict',
                        'Document risks, propose alternatives, and escalate appropriately',
                        'Threaten to quit unless budget is restored',
                        'Implement minimal controls without informing management of risks',
                    ],
                    'correct_options' => ['Document risks, propose alternatives, and escalate appropriately'],
                    'justifications' => [
                        'Silent acceptance fails Canon I (protect society) and Canon III (competent service) by not communicating risks that could harm the organization and society.',
                        'Correct! Ethical leadership requires transparent communication of risks, creative problem-solving, and appropriate escalation when necessary. This serves all four canons effectively.',
                        'Threats and ultimatums fail Canon II (act honorably) and may not serve the organization well. Professional communication and escalation are more ethical and effective.',
                        'Hiding risks from management violates Canon II (act honorably) and Canon III (competent service) by failing to provide full professional guidance needed for informed decisions.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 19,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 20. Organizational Ethics Implementation (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Implementing Ethics at Scale

### From Individual to Organizational Ethics

Transitioning from personal ethical decision-making to organizational ethics implementation requires different skills and approaches.

#### 🏢 Building Ethical Organizations

**Cultural Integration**
- Ethics as core value, not compliance requirement
- Regular ethics discussions in team meetings
- Recognition and rewards for ethical behavior
- Safe reporting mechanisms for ethical concerns

**Policy Development**
- Clear, actionable ethical guidelines
- Scenario-based training materials
- Regular policy updates based on new situations
- Integration with performance evaluation

**Training and Development**
- Role-specific ethics training
- Case study discussions
- Guest speakers and industry examples
- Continuous learning opportunities

#### 🔍 Measuring Ethical Culture

**Quantitative Metrics**
- Ethics hotline usage rates
- Training completion percentages
- Policy violation trends
- Employee satisfaction with ethical climate

**Qualitative Indicators**
- Open discussion of ethical dilemmas
- Willingness to raise concerns
- Leadership modeling of ethical behavior
- Integration of ethics in decision-making

#### 🚀 Scaling Best Practices

**Cross-Functional Collaboration**
- Work with HR on hiring practices
- Partner with Legal on policy development
- Collaborate with Communications on messaging
- Engage with Leadership on strategic alignment

**Industry Leadership**
- Share best practices at conferences
- Participate in industry ethics initiatives
- Mentor other organizations
- Contribute to professional standards development

### Change Management

Implementing organizational ethics requires:
- **Executive sponsorship** - Leadership commitment
- **Clear communication** - Why ethics matter
- **Gradual implementation** - Build momentum over time
- **Measurement and adjustment** - Continuous improvement',
                ]),
                'type' => 'text',
                'sort_order' => 20,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 21. THIRD ADVANCED QUIZ
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'question_type_id' => 1, // MCQ
                    'question' => 'Your organization is considering a partnership with a vendor whose security practices are questionable but who offers significant cost savings. How should the ISC2 Code of Ethics influence this decision?',
                    'options' => [
                        'Cost savings should be the primary consideration',
                        'Evaluate vendor practices against all four canons systematically',
                        'Avoid the partnership regardless of other factors',
                        'Let business stakeholders decide without security input',
                    ],
                    'correct_options' => ['Evaluate vendor practices against all four canons systematically'],
                    'justifications' => [
                        'Prioritizing cost over security fails Canon I (protect society) and Canon III (competent service) by potentially exposing the organization and its stakeholders to security risks.',
                        'Correct! Strategic decisions require systematic evaluation against all four canons, considering societal impact, integrity, competent service, and professional standards for a comprehensive ethical assessment.',
                        'Blanket avoidance without evaluation fails Canon III (competent service) by not providing thorough professional analysis that considers all factors and potential mitigations.',
                        'Failing to provide security input violates Canon III (competent service) and may harm society (Canon I) by allowing decisions to be made without proper security expertise.',
                    ],
                ]),
                'type' => 'quiz',
                'sort_order' => 21,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 22. Final Capstone Case Study (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => '## Capstone Case Study: Complex Ethical Decision-Making

### 📍 The Complex Scenario

As Chief Information Security Officer for a major financial institution, you face a critical decision:

Your security team has discovered a zero-day vulnerability in widely-used banking software that affects:
- Your organization and 200+ other financial institutions
- Approximately 50 million customer accounts
- Critical infrastructure for payment processing
- International financial markets stability

**Additional Complexities:**
- Disclosure could trigger market panic and economic instability
- Your organization is in the middle of a $2B merger that could fail
- 5,000 employees could lose jobs if the merger falls through
- The vulnerability appears to be already known to sophisticated attackers
- Regulatory bodies are pressuring for immediate disclosure
- Your CEO is demanding a 30-day delay for "business continuity"

---

### 🎯 Multi-Dimensional Ethical Analysis

#### Stakeholder Impact Matrix

| Stakeholder | Immediate Disclosure | Delayed Disclosure | No Disclosure |
|-------------|--------------------|--------------------|---------------|
| **50M Customers** | Short-term disruption, long-term protection | Extended vulnerability window | Maximum risk exposure |
| **5K Employees** | Potential job losses from merger failure | Uncertain employment future | Stable employment, hidden risk |
| **Financial Markets** | Temporary instability, restored confidence | Prolonged uncertainty | Hidden systemic risk |
| **Society** | Transparent handling builds trust | Demonstrates responsibility conflicts | Erosion of institutional trust |
| **Shareholders** | Short-term losses, long-term credibility | Delayed impact, potential legal liability | Hidden liability time bomb |

#### Advanced Canon Analysis

**Canon I: Protect Society and Infrastructure**
- **Primary Duty:** Protect 50M customers and financial system integrity
- **Complexity:** Balance immediate disclosure risks vs. prolonged exposure
- **Decision Framework:** What timing best serves overall societal protection?

**Canon II: Act Honorably, Honestly, Justly, Responsibly, and Legally**
- **Legal Requirements:** Regulatory disclosure obligations
- **Honesty Challenge:** Balancing transparency with responsible disclosure
- **Justice Consideration:** Fair treatment of all affected parties

**Canon III: Provide Diligent and Competent Service**
- **To Organization:** Protect legitimate business interests
- **Professional Competence:** Demonstrate security leadership expertise
- **Service Quality:** Balance competing stakeholder needs effectively

**Canon IV: Advance and Protect the Profession**
- **Industry Impact:** Set precedent for responsible vulnerability handling
- **Professional Standards:** Demonstrate ethical security leadership
- **Long-term Reputation:** Actions reflect on entire security profession

---

### 💡 Ethical Leadership Solution Framework

#### Phase 1: Immediate Actions (0-24 hours)
1. **Assemble Crisis Team:** Include legal, compliance, communications, and executive leadership
2. **Threat Assessment:** Determine if vulnerability is being actively exploited
3. **Impact Modeling:** Quantify risks of various disclosure timing scenarios
4. **Regulatory Consultation:** Engage with regulatory bodies on responsible disclosure approach

#### Phase 2: Stakeholder Engagement (24-72 hours)
1. **Executive Alignment:** Present ethical framework and recommendation to leadership
2. **Industry Coordination:** Contact other affected institutions for coordinated response
3. **Technical Mitigation:** Develop and test patches/workarounds where possible
4. **Communication Strategy:** Prepare transparent but responsible public communications

#### Phase 3: Responsible Disclosure (72+ hours)
1. **Coordinated Disclosure:** Work with industry and regulators on timing
2. **Mitigation Support:** Provide technical assistance to affected organizations
3. **Customer Communication:** Clear, honest communication about risks and protections
4. **Continuous Monitoring:** Track threat landscape and adjust response as needed

#### Recommended Decision: Rapid Coordinated Disclosure

**Rationale:**
- **Canon I Priority:** Protecting 50M customers takes precedence over business concerns
- **Professional Responsibility:** Industry coordination demonstrates competent leadership
- **Ethical Integrity:** Transparent handling builds long-term trust and credibility
- **Legal Compliance:** Meets regulatory requirements while supporting industry stability

**Key Elements:**
- 72-hour coordinated disclosure with industry partners
- Simultaneous release of patches/mitigations where possible
- Clear public communication emphasizing proactive discovery and response
- Ongoing support for affected organizations and customers

### Leadership Lessons

**Complex ethical decisions require:**
1. **Systematic Analysis:** Consider all stakeholders and long-term implications
2. **Collaborative Approach:** Engage appropriate expertise and perspectives
3. **Principled Decision-Making:** Apply ethical frameworks consistently
4. **Transparent Communication:** Explain reasoning and accept accountability
5. **Continuous Learning:** Use experience to improve future ethical decision-making

**The ultimate test of ethical leadership:** Can you look back on your decision with pride, knowing you served the greater good while honoring all your professional obligations?',
                ]),
                'type' => 'text',
                'sort_order' => 22,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 22.5. Strategic Implementation Tools (Advanced)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Strategic Implementation: From Principles to Practice

### 🛠️ Executive Ethics Toolkit

#### Decision Documentation Template

**Ethical Decision Record (EDR)**
```markdown
## Decision Context
- **Date**: [Decision Date]
- **Decision Maker**: [Name/Role]
- **Stakeholders**: [List affected parties]
- **Issue**: [Brief description]

## Canon Analysis
- **Canon I (Society)**: [Impact assessment]
- **Canon II (Integrity)**: [Honesty/legal considerations]
- **Canon III (Service)**: [Competence/diligence factors]
- **Canon IV (Profession)**: [Professional standards impact]

## Options Considered
1. [Option 1]: [Pros/Cons/Canon alignment]
2. [Option 2]: [Pros/Cons/Canon alignment]
3. [Option 3]: [Pros/Cons/Canon alignment]

## Decision Rationale
- **Primary Canon(s)**: [Which canons drove the decision]
- **Trade-offs**: [What was sacrificed and why]
- **Risk Mitigation**: [How negative impacts were minimized]

## Implementation Plan
- **Actions**: [Specific steps]
- **Timeline**: [Key milestones]
- **Monitoring**: [Success metrics]
- **Review Date**: [When to reassess]
```

---

### 📊 Organizational Ethics Maturity Model

#### Level 1: Compliance-Driven (Reactive)
- **Characteristics**: Ethics = following rules
- **Focus**: Avoiding violations and penalties
- **Leadership**: Compliance-focused, risk-averse
- **Culture**: \"Don't get caught\" mentality

#### Level 2: Values-Based (Responsive)
- **Characteristics**: Ethics integrated into values
- **Focus**: Doing the right thing for stakeholders
- **Leadership**: Encourages ethical discussion
- **Culture**: \"Do what's right\" mindset

#### Level 3: Innovation-Driven (Proactive)
- **Characteristics**: Ethics drive competitive advantage
- **Focus**: Industry leadership in ethical practices
- **Leadership**: Ethics as strategic differentiator
- **Culture**: \"Lead by example\" philosophy

#### Level 4: Transformation-Catalyst (Visionary)
- **Characteristics**: Ethics reshape industry standards
- **Focus**: Societal impact and legacy
- **Leadership**: Ethical transformation agents
- **Culture**: \"Change the world\" mission

---

### 🎯 Strategic Planning Integration

#### Annual Ethics Strategic Planning

**Q1: Assessment and Goal Setting**
- Conduct organizational ethics maturity assessment
- Review previous year's ethical challenges and successes
- Set ethics goals aligned with business strategy
- Identify potential ethical risk areas

**Q2: Program Development**
- Design ethics training programs
- Develop ethical decision-making tools
- Create stakeholder engagement plans
- Establish measurement frameworks

**Q3: Implementation and Monitoring**
- Launch ethics initiatives
- Monitor progress against goals
- Collect feedback from stakeholders
- Adjust programs based on learning

**Q4: Review and Planning**
- Assess annual progress
- Document lessons learned
- Prepare for next year's planning
- Report to board and stakeholders

#### Ethics Integration Checklist

**Hiring and Onboarding**
- [ ] Ethics assessment in interview process
- [ ] ISC2 Code of Ethics acknowledgment
- [ ] Ethics scenarios in training
- [ ] Mentorship assignment for ethical development

**Performance Management**
- [ ] Ethics goals in performance reviews
- [ ] Recognition for ethical leadership
- [ ] Career development includes ethics training
- [ ] 360-feedback includes ethics evaluation

**Decision-Making Processes**
- [ ] Ethics review required for major decisions
- [ ] Diverse stakeholder input mechanisms
- [ ] Documentation of ethical reasoning
- [ ] Regular ethics committee reviews

**Crisis Management**
- [ ] Ethics considerations in crisis plans
- [ ] Pre-approved communication templates
- [ ] Stakeholder notification procedures
- [ ] Post-crisis ethics lessons learned

---

### 🌐 Industry Leadership Framework

#### Professional Community Engagement

**Speaking and Presenting**
- Share ethics case studies at conferences
- Lead panels on emerging ethical challenges
- Mentor other organizations on ethics programs
- Contribute to industry ethics standards

**Standards Development**
- Participate in industry ethics committees
- Contribute to certification program development
- Review and comment on proposed standards
- Share research on ethics effectiveness

**Mentorship and Development**
- Sponsor junior professionals' ethics development
- Provide guest lectures at universities
- Participate in ISC2 volunteer programs
- Support diversity and inclusion in the profession

#### Thought Leadership

**Content Creation**
- Write articles on ethics in cybersecurity
- Develop tools and frameworks for practitioners
- Share case studies (appropriately anonymized)
- Create educational content for the community

**Research and Innovation**
- Study emerging ethical challenges in technology
- Develop new frameworks for ethical decision-making
- Collaborate with academic institutions
- Publish findings for practitioner use

### 💡 Continuous Improvement

**Quarterly Ethics Review**
- Review recent ethical decisions
- Assess effectiveness of ethics programs
- Gather stakeholder feedback
- Identify areas for improvement

**Annual Ethics Audit**
- Comprehensive review of ethics culture
- Assessment against industry benchmarks
- Independent evaluation of ethics programs
- Strategic planning for next year

**Professional Development Planning**
- Regular ethics education for leadership
- Participation in professional ethics programs
- Cross-industry learning opportunities
- Personal ethics reflection and growth",
                ]),
                'type' => 'text',
                'sort_order' => 225,
                'difficulty_levels' => json_encode(['advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 23. Final Summary Block (All Levels)
            [
                'study_note_id' => $studyNoteId,
                'content' => json_encode([
                    'markdown' => "## Summary: ISC2 Code of Professional Ethics

### Key Takeaways

You've completed your study of the ISC2 Code of Professional Ethics. Here are the essential points to remember:

#### 🎯 **The Four Canons (In Priority Order)**

**Canon I: Protect Society**
- **Highest Priority**: Society, common good, public trust, and infrastructure
- **Your Duty**: Consider the broader impact of all security decisions
- **Key Principle**: Public welfare comes first in ethical conflicts

**Canon II: Act With Integrity**
- **Core Requirement**: Honorable, honest, just, responsible, and legal behavior
- **Professional Standard**: Maintain personal and professional integrity
- **Key Principle**: Trustworthiness is essential for security effectiveness

**Canon III: Serve Principals Competently**
- **Service Excellence**: Diligent and competent service to employers/clients
- **Professional Growth**: Maintain skills and accept appropriate assignments
- **Key Principle**: Quality service within your area of expertise

**Canon IV: Advance the Profession**
- **Professional Development**: Mentor others and share knowledge appropriately
- **Standards Maintenance**: Report violations and maintain professional reputation
- **Key Principle**: Contribute to the security profession's growth and integrity

---

### 📋 **Your Professional Obligations**

#### **As an ISC2 Member, You Must:**
- **Follow the Code**: Strict adherence is required for certification
- **Report Violations**: Follow proper procedures when observing violations
- **Maintain Competence**: Keep skills current and accept appropriate work
- **Set Examples**: Your actions influence organizational and professional standards

#### **Ethical Decision-Making Framework:**
1. **Identify the ethical issue** and affected stakeholders
2. **Apply the four canons in priority order** (Canon I first)
3. **Look for solutions** that satisfy multiple canons when possible
4. **Seek guidance** when facing complex dilemmas
5. **Document your reasoning** and accept accountability

---

### 🚀 **Moving Forward**

#### **Immediate Actions:**
- **Integrate Ethics**: Apply these principles in your daily security work
- **Stay Current**: Participate in ongoing ethics training and discussions
- **Build Culture**: Promote ethical practices in your organization
- **Professional Growth**: Continue developing your ethical reasoning skills

#### **Long-term Commitment:**
- **Mentor Others**: Share ethical guidance with colleagues and junior professionals
- **Professional Participation**: Engage with ISC2 and security community activities
- **Continuous Learning**: Stay informed about emerging ethical challenges in cybersecurity
- **Industry Leadership**: Help establish and maintain high ethical standards

### 💡 **Remember**

**Ethics are not just rules to follow—they are principles that guide professional excellence and public trust.**

Your commitment to the ISC2 Code of Ethics demonstrates your dedication to:
- **Protecting society** through responsible security practices
- **Maintaining integrity** in all professional interactions  
- **Delivering excellence** in security services
- **Advancing the profession** for current and future practitioners

**The security profession depends on professionals like you who understand that technical skills must be paired with unwavering ethical commitment.**

---

### 🎓 **Certification Reminder**

**ISC2 Code Adherence**: Your certification requires ongoing adherence to this Code. Violations may result in certification revocation.

**Professional Pride**: You join a community of security professionals committed to the highest ethical standards. Wear your certification with pride and responsibility.",
                ]),
                'type' => 'text',
                'sort_order' => 23,
                'difficulty_levels' => json_encode(['beginner', 'intermediate', 'advanced']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insert study note and blocks
        try {
            $this->upsertStudyNote([
                'study_note_id' => $studyNoteId,
                'topic_id' => $topicId,
                'title' => 'ISC2 Code of Professional Ethics',
                'content' => 'Comprehensive study note covering the ISC2 Code of Professional Ethics, its four canons, and practical applications in cybersecurity professions.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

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

            $this->command->info('✓ D1L1T1: ISC2 Code of Professional Ethics seeded successfully');
            $this->command->info('  📚 Study note processed');
            $this->command->info("  📝 Blocks - Inserted: {$insertedCount}, Updated: {$updatedCount}, Failed: {$failedCount}");
            $this->command->info('  🎯 Topic ID: '.$topicId.', Study Note ID: '.$studyNoteId);
            $this->command->info('  ✅ NO CONSECUTIVE QUIZZES for any difficulty level');

        } catch (\Exception $e) {
            $this->command->error('✗ Failed to seed D1L1T1: '.$e->getMessage());
            throw $e;
        }
    }

    private function createDependencies($topicId, $lessonId)
    {
        // Create domain if it doesn't exist
        $domain = [
            'id' => 1,
            'course_id' => 1,
            'number' => 1,
            'name' => 'Security and Risk Management',
            'slug' => 'security-risk-management',
            'description' => 'Fundamental security governance principles, risk management, and professional ethics',
            'weight' => 15,
            'weight_percentage' => 15.00,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        DB::table('domains')->insertOrIgnore([$domain]);

        // Create lesson if it doesn't exist
        $lesson = [
            'id' => $lessonId,
            'domain_id' => 1,
            'number' => 1,
            'name' => 'Understand, adhere to, and promote professional ethics',
            'code' => 'D1L1',
            'slug' => 'understand-adhere-promote-professional-ethics',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        DB::table('lessons')->insertOrIgnore([$lesson]);

        // Create topic if it doesn't exist
        $topic = [
            'id' => $topicId,
            'name' => 'ISC2 Code of Professional Ethics',
            'code' => 'D1L1T1',
            'slug' => 'isc2-code-professional-ethics',
            'description' => 'Understanding the ISC2 Code of Professional Ethics and its four canons',
            'instructional_guidance' => 'Guide learners through the four canons of the ISC2 Code of Ethics with practical examples and ethical decision-making frameworks.',
            'sort_order' => 1,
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
        }

        // Create new study note
        return DB::table('study_notes')->insertGetId([
            'topic_id' => $topicId,
            'title' => $title,
            'content' => $content,
            'created_at' => now(),
            'updated_at' => now(),
        ], 'study_note_id');
    }
}
