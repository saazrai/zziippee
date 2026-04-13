# CISSP Question Generation Guide

This guide provides a standardized format and best practices for creating high-quality questions for the CISSP course seeders. Adhering to this format ensures consistency, accuracy, and pedagogical value.

## CISSP Domain Structure and Weightings

The CISSP exam covers eight domains with specific weightings (from CISSPSeeder):

1. **Domain 1: Security and Risk Management** (16%)
   - L1: Professional Ethics (`professional-ethics`)
   - L2: Security Foundations (`security-foundations`)
   - L3: Security Governance (`security-governance`)
   - L4: Legal, Regulatory, and Compliance (`legal-compliance`)
   - L5: Risk Management (`risk-management`)
   - L6: Personnel Security (`personnel-security`)
   - L7: Business Continuity Planning (`business-continuity`)

2. **Domain 2: Asset Security** (10%)
   - L1: Asset Classification (`asset-classification`)
   - L2: Asset Provisioning & Mgmt (`asset-provisioning-mgmt`)
   - L3: Data Lifecycle (`data-lifecycle`)
   - L4: Data Security & Compliance (`data-security-compliance`)

3. **Domain 3: Security Architecture and Engineering** (13%)
   - L1: Secure Design Principles (`secure-design-principles`)
   - L2: Security Models & Controls (`security-models-controls`)
   - L3: Security Architecture Vulnerabilities (`architecture-vulnerabilities`)
   - L4: Cryptography Solutions (`cryptography-solutions`)
   - L5: Cryptanalytic Attacks (`cryptanalytic-attacks`)
   - L6: Physical Security Design (`physical-security-design`)
   - L7: Physical Security Controls (`physical-security-controls`)
   - L8: System Lifecycle Management (`system-lifecycle-management`)

4. **Domain 4: Communication and Network Security** (13%)
   - L1: Network Architecture & Design (`network-architecture-design`)
   - L2: Network Infrastructure (`network-infrastructure`)
   - L3: Network Technologies (`network-technologies`)
   - L4: Component Security (`component-security`)
   - L5: Secure Communications (`secure-communications`)

5. **Domain 5: Identity and Access Management** (12%)
   - L1: Access Control (`access-control`)
   - L2: Identity Provisioning Lifecycle (`identity-provisioning`)
   - L3: Authentication Strategy (`authentication-strategy`)
   - L4: Authentication Systems (`authentication-systems`)
   - L5: Authorization Mechanisms (`authorization-mechanisms`)
   - L6: Federation & SSO (`federation-sso`)

6. **Domain 6: Security Assessment and Testing** (12%)
   - L1: Assessment & Audit Strategies (`assessment-audit-strategies`)
   - L2: Security Control Testing (`security-control-testing`)
   - L3: Data Collection & Analysis (`data-collection-analysis`)

7. **Domain 7: Security Operations** (13%)
   - L1: Investigations & Forensics (`investigations-forensics`)
   - L2: Monitoring & Detection (`monitoring-detection`)
   - L3: Operations Management (`operations-management`)
   - L4: Incident Management (`incident-management`)
   - L5: Business Continuity (`business-continuity`)
   - L6: Physical & Personnel Security (`physical-personnel-security`)

8. **Domain 8: Software Development Security** (10%)
   - L1: Secure SDLC (`secure-sdlc`)
   - L2: Software Security Controls (`software-security-controls`)
   - L3: Assessment & Testing (`assessment-testing`)
   - L4: Software Deployment (`software-deployment`)

## Topics by Lesson

Each lesson contains multiple topics. Questions should be created for each topic, with approximately 5-10 questions per topic. Key topics include:

### Domain 1 Examples:
- **Professional Ethics**: ISC2 & Organizational Ethics
- **Security Foundations**: Five Pillars of Information Security
- **Security Governance**: Governance Alignment, Organizational Structure, Policy Development
- **Legal Compliance**: Privacy & Data Protection, Legal/Regulatory & Investigations, IP & Trade Controls
- **Risk Management**: Risk Foundations, Threat Modeling, Risk Assessment & Response, Risk Monitoring & Reporting, Supply Chain Risk Management
- **Personnel Security**: Employee Security, Third-Party Personnel, Security Awareness
- **Business Continuity**: Business Impact Analysis & Dependencies

### Domain 3 Examples:
- **Secure Design Principles**: Least Privilege, Secure Defaults, Fail Securely, Keep it Simple, Defense in Depth, Segregation of Duties, Zero Trust, Trust but Verify, Privacy by Design
- **Security Models**: Bell-LaPadula, Biba, Clark-Wilson, Brewer-Nash, Graham-Denning/HRU
- **Architecture Vulnerabilities**: Client-based, Server-based, Database, Cloud-based, Containerization, Microservices, IoT, ICS Systems

The complete topic list with codes is available in CISSPSeeder.php

## Question Structure

Each question should be a JSON object with the following fields. All fields are mandatory unless otherwise specified.

```json
{
    "type_id": 1,
    "content": "What is the primary purpose of a firewall in a network?",
    "options": [
        "To encrypt all network traffic",
        "To prevent unauthorized access to a network",
        "To speed up network performance",
        "To store user credentials securely"
    ],
    "correct_options": ["To prevent unauthorized access to a network"],
    "justifications": [
        "Incorrect. While encryption is a security measure, it is not the primary purpose of a firewall. Firewalls primarily control traffic flow.",
        "Correct! The main function of a firewall is to filter incoming and outgoing network traffic, blocking unauthorized access and protecting internal systems.",
        "Incorrect. Firewalls can sometimes introduce minor latency due to packet inspection, but their purpose is security, not performance enhancement.",
        "Incorrect. Firewalls do not store user credentials. That function is typically handled by identity management systems or secure databases."
    ],
    "difficulty_id": 2,
    "bloom_id": 2,
    "topic_code": "network-components",
    "metadata": {
        "domain": "Communication and Network Security",
        "lesson": "Network Infrastructure",
        "references": ["NIST SP 800-41r1"],
        "tags": ["firewall", "network-security"],
        "estimated_time": 60
    },
    "status": "draft"
}
```

### Field Definitions

*   `type_id`: (Integer) The ID representing the question type.
    *   `1`: Multiple Choice Question (MCQ) - CISSP only uses single-answer MCQs
*   `content`: (String) The question text. Use Markdown for formatting, especially for highlighting key terms like `**MOST**`, `**BEST**`, or `**LEAST**`.
*   `options`: (Array of Strings) The list of possible answers for the user to choose from (typically 4 options).
*   `correct_options`: (Array of Strings) The correct answer. For CISSP, this will always be an array with exactly one element.
*   `justifications`: (Array of Strings) An array of explanations, one for each option, detailing why it is correct or incorrect. The order of justifications must match the order of options.
*   `difficulty_id`: (Integer) A value from 1 to 5 representing the difficulty of the question.
    *   `1`: Very Easy
    *   `2`: Easy
    *   `3`: Medium
    *   `4`: Hard
    *   `5`: Very Hard
*   `bloom_id`: (Integer) A value from 1 to 6 representing the level of Bloom's Taxonomy the question targets.
    *   `1`: Remember - Recall facts and basic concepts
    *   `2`: Understand - Explain ideas or concepts
    *   `3`: Apply - Use information in new situations
    *   `4`: Analyze - Draw connections among ideas
    *   `5`: Evaluate - Justify a stand or decision
    *   `6`: Create - Produce new or original work
*   `topic_code`: (String) The topic code from CISSPSeeder (e.g., "network-components"). Used to link question to topic via pivot table.
*   `metadata`: (Object) Additional metadata stored in JSONB column:
    *   `domain`: (String) The CISSP domain name
    *   `lesson`: (String) The lesson name
    *   `references`: (Array) Source materials and standards
    *   `tags`: (Array) Searchable tags for categorization
    *   `estimated_time`: (Integer) Estimated time to answer in seconds
*   `status`: (String) **REQUIRED** - The review status of the question. **ALL new questions MUST be set to 'draft'** for manual review.
    *   `'draft'`: Question pending review (DEFAULT for all new questions)
    *   `'published'`: Question approved and active

## CISSP CAT Exam Question Generation Principles

The CISSP exam utilizes a Computerized Adaptive Testing (CAT) format, which means questions dynamically adjust based on performance. To effectively prepare candidates for this, questions should go beyond simple recall and focus on critical thinking and real-world application.

1.  **Focus on Managerial and Application-Based Questions**: The CISSP exam tests your ability to apply security concepts in real-world situations and "think like a manager." Questions should require candidates to consider risk management, business impact, and strategic implications rather than just technical details or memorized facts.

2.  **Scenario-Based Questions**: Many effective CISSP questions are scenario-based. Present a realistic situation and ask for the "BEST" or "MOST appropriate" course of action. Often, multiple options may seem correct, but only one is optimal from a managerial or risk-management perspective.

3.  **Plausible Distractors**: Incorrect answer choices (distractors) should be believable and reflect common misconceptions, less optimal solutions, or valid but not "best" actions. Avoid obviously wrong answers.

4.  **Avoid Absolutes**: Be cautious with words like "always," "never," "all," or "none." In complex security scenarios, such absolute terms often make an answer incorrect.

5.  **Align with CISSP CBK**: Ensure all questions strictly align with the eight domains of the CISSP Common Body of Knowledge (CBK) and their respective weightings. Questions should test concepts within these defined areas.

6.  **Explanation of "Best Answer" Thinking**: For your own understanding and for the `justifications` provided, clearly articulate *why* the chosen answer is the "best" and why other options, even if partially correct, are not optimal in the given context. This reinforces the critical thinking required for the exam.

## Best Practices for Question Writing

1.  **Clarity and Conciseness**: The question should be unambiguous and easy to understand. Avoid overly complex or convoluted wording.
2.  **Plausible Distractors**: Incorrect options (distractors) should be plausible but clearly incorrect. Avoid trick questions or options that are obviously wrong.
3.  **Focus on Concepts**: Questions should test understanding of concepts, not just memorization of facts.
4.  **Use Keywords**: Use keywords like `MOST`, `BEST`, `LEAST`, `PRIMARY`, and `NOT` to help the user identify the key aspect of the question.
5.  **Comprehensive Justifications**: The justifications are a key learning tool. They should clearly explain the correct answer and why the distractors are incorrect.
6.  **Consistent Formatting**: Adhere strictly to the JSON format provided above.
7.  **Answer Format**: CISSP uses single-answer multiple choice questions only. Each question has exactly one correct answer.
8.  **Scenario-Based Questions**: Frame questions in practical, real-world scenarios when testing higher Bloom's levels (3-5). Include role-based perspectives (CISO, auditor, engineer) and industry contexts.
9.  **Draft Status**: **ALL new questions MUST have `status: 'draft'`** to ensure manual review before publishing. Never set status to 'published' when creating new questions.



## Enhanced Guidelines

### Justification Best Practices

Structure your justifications to maximize learning value:
- **For correct answers**: Start with "Correct!" followed by an explanation of why this is right and reinforce the key concept
- **For incorrect answers**: Start with "Incorrect." followed by what makes it wrong and provide the correct concept explanation
- **Address common misconceptions**: Use incorrect options to address typical misunderstandings in the field
- **Acknowledge partial truths**: When an option is partially correct, explain why it's incomplete or not the best answer

Example:
```json
"justifications": [
    "Correct! The principle of least privilege minimizes the attack surface by ensuring users only have access to what they absolutely need for their role.",
    "Incorrect. While encryption protects data, it doesn't address the access control issue. The question asks about access rights, not data protection.",
    "Incorrect. This is a common misconception. Default deny is important, but it's a different principle than least privilege.",
    "Incorrect. This describes defense in depth, not least privilege. While both are important, they serve different security objectives."
]
```

### Content Guidelines

- **Avoid absolute terms** unless specifically testing them (use "typically", "generally", "often" instead of "always", "never")
- **Include current standards**: Reference current versions when applicable (e.g., "According to ISO 27001:2022")
- **Acronym handling**: Define acronyms on first use in each question or provide the full term
- **Global perspective**: Use internationally recognized examples and avoid region-specific references unless testing regional differences
- **Negative questions**: When using "NOT" questions, ensure they test important exceptions or distinctions

### Difficulty Level Mapping

Use this guide to assign appropriate difficulty levels:
- **Level 1 (Very Easy)**: Direct recall, basic definitions, single-concept questions
- **Level 2 (Easy)**: Basic understanding, simple applications, straightforward scenarios
- **Level 3 (Medium)**: Complex scenarios, integration of multiple concepts, typical real-world situations
- **Level 4 (Hard)**: Analysis of trade-offs, cross-domain integration, advanced applications
- **Level 5 (Very Hard)**: Expert judgment required, edge cases, conflicting priorities, complex multi-factor decisions

### Cross-Domain Considerations

- **Integrated scenarios**: Many real-world situations involve multiple CISSP domains
- **Tag secondary domains**: When a question significantly touches other domains, note this in your planning
- **Holistic thinking**: Encourage students to think across domain boundaries

### Quality Checklist

Before finalizing each question, ensure:
- [ ] All options are approximately the same length (avoid length clues)
- [ ] No grammatical clues point to the correct answer
- [ ] Distractors represent realistic choices a professional might consider
- [ ] The question tests one primary concept clearly
- [ ] Language is professional yet accessible
- [ ] Question provides educational value beyond just testing

### Metadata Recommendations

Consider tracking these additional fields for question management:
```json
{
    "references": ["ISO 27001:2022 Section 5.1", "NIST SP 800-53"],
    "tags": ["governance", "risk-management", "compliance"],
    "estimated_time": 90,  // seconds
    "prerequisite_topics": ["risk-assessment", "security-controls"],
    "real_world_relevance": "high"
}
```

### Accessibility Considerations

- **Clear language**: Avoid idioms, colloquialisms, or culture-specific references
- **Consistent structure**: Use parallel construction in options
- **Screen reader friendly**: Ensure questions and options make sense when read sequentially
- **International audience**: Consider non-native English speakers in your word choices

### Common Pitfalls to Avoid

- ❌ "All of the above" or "None of the above" as options
- ❌ Overlapping options where multiple could be technically correct without clear distinction
- ❌ Trivia that doesn't relate to practical security application
- ❌ Questions that become outdated quickly (specific version numbers unless critical, current events, prices)
- ❌ Options that are obviously wrong or nonsensical
- ❌ Trick questions that rely on careful reading rather than knowledge

## Question Distribution Guidelines

### Bloom's Taxonomy Distribution (Recommended for CISSP)

| Bloom's Level | Percentage | Count (per 100) | Focus |
|---------------|------------|-----------------|--------|
| Level 1 (Remember) | 10-15% | 10-15 questions | Basic definitions, terminology |
| Level 2 (Understand) | 20-25% | 20-25 questions | Concept comprehension |
| Level 3 (Apply) | 25-30% | 25-30 questions | Practical application |
| Level 4 (Analyze) | 20-25% | 20-25 questions | Scenario analysis |
| Level 5 (Evaluate) | 10-15% | 10-15 questions | Judgment and assessment |
| Level 6 (Create) | 0-5% | 0-5 questions | Design and synthesis |

**Rationale**: CISSP emphasizes practical application and analysis of security concepts. Pure memorization is minimal, while creation/synthesis is rarely tested directly.

### Difficulty Level Distribution

| Difficulty Level | Percentage | Count (per 100) | Purpose |
|-----------------|------------|-----------------|----------|
| Very Easy (1) | 5-10% | 5-10 questions | Confidence building |
| Easy (2) | 20-25% | 20-25 questions | Foundation testing |
| Medium (3) | 40-45% | 40-45 questions | Core competency |
| Hard (4) | 20-25% | 20-25 questions | Advanced understanding |
| Very Hard (5) | 5-10% | 5-10 questions | Expert discrimination |

**Rationale**: Bell curve distribution ensures appropriate challenge without discouragement. Most questions should test core competency.

### Combined Distribution Matrix (100-Question Example)

This is a guideline, not a strict requirement. Adjust based on topic complexity and learning objectives.

| Bloom's Level | Very Easy | Easy | Medium | Hard | Very Hard | Total |
|--------------|-----------|------|---------|------|-----------|--------|
| Remember (1) | 2 | 5 | 5 | 2 | 0 | 14 |
| Understand (2) | 2 | 6 | 9 | 5 | 1 | 23 |
| Apply (3) | 1 | 5 | 12 | 8 | 2 | 28 |
| Analyze (4) | 0 | 3 | 10 | 8 | 2 | 23 |
| Evaluate (5) | 0 | 1 | 4 | 2 | 4 | 11 |
| Create (6) | 0 | 0 | 0 | 0 | 1 | 1 |
| **Total** | **5** | **20** | **40** | **25** | **10** | **100** |

### Implementation Considerations

1. **Progressive Difficulty**: 
   - Start assessments with easier questions to build confidence
   - Gradually increase complexity throughout the exam

2. **Time Allocation**:
   - Easy questions: 60 seconds average
   - Medium questions: 90 seconds average
   - Hard questions: 120 seconds average

3. **Domain Balance**:
   - Ensure each CISSP domain receives proportional representation
   - Adjust based on domain weight in actual exam

4. **Question Sequencing**:
   - Mix difficulty levels to prevent fatigue
   - Avoid clustering all hard questions together

5. **Adaptive Considerations**:
   - For adaptive testing, adjust subsequent questions based on performance
   - Maintain overall distribution targets across the assessment

### Quality Assurance Metrics

Track these metrics to ensure proper distribution:
- Average difficulty per domain
- Bloom's level coverage per topic
- Time-to-complete by difficulty level
- Success rate correlation with difficulty
- Distribution variance from targets

## Question Seeder Organization

### File Structure

Questions should be organized in seeder files by domain and lesson (matching CISSPSeeder structure):

```
database/seeders/questions/
├── CISSP_Question_Generation_Guide.md
├── D1_SecurityRiskManagement/
│   ├── D1L1_ProfessionalEthicsQuestionsSeeder.php
│   ├── D1L2_SecurityFoundationsQuestionsSeeder.php
│   ├── D1L3_SecurityGovernanceQuestionsSeeder.php
│   ├── D1L4_LegalComplianceQuestionsSeeder.php
│   ├── D1L5_RiskManagementQuestionsSeeder.php
│   ├── D1L6_PersonnelSecurityQuestionsSeeder.php
│   └── D1L7_BusinessContinuityQuestionsSeeder.php
├── D2_AssetSecurity/
│   ├── D2L1_AssetClassificationQuestionsSeeder.php
│   ├── D2L2_AssetProvisioningMgmtQuestionsSeeder.php
│   ├── D2L3_DataLifecycleQuestionsSeeder.php
│   └── D2L4_DataSecurityComplianceQuestionsSeeder.php
├── D3_SecurityArchitectureEngineering/
│   ├── D3L1_SecureDesignPrinciplesQuestionsSeeder.php
│   ├── D3L2_SecurityModelsControlsQuestionsSeeder.php
│   ├── D3L3_ArchitectureVulnerabilitiesQuestionsSeeder.php
│   ├── D3L4_CryptographySolutionsQuestionsSeeder.php
│   ├── D3L5_CryptanalyticAttacksQuestionsSeeder.php
│   ├── D3L6_PhysicalSecurityDesignQuestionsSeeder.php
│   ├── D3L7_PhysicalSecurityControlsQuestionsSeeder.php
│   └── D3L8_SystemLifecycleManagementQuestionsSeeder.php
├── D4_CommunicationNetworkSecurity/
│   ├── D4L1_NetworkArchitectureDesignQuestionsSeeder.php
│   ├── D4L2_NetworkInfrastructureQuestionsSeeder.php
│   ├── D4L3_NetworkTechnologiesQuestionsSeeder.php
│   ├── D4L4_ComponentSecurityQuestionsSeeder.php
│   └── D4L5_SecureCommunicationsQuestionsSeeder.php
├── D5_IdentityAccessManagement/
│   ├── D5L1_AccessControlQuestionsSeeder.php
│   ├── D5L2_IdentityProvisioningQuestionsSeeder.php
│   ├── D5L3_AuthenticationStrategyQuestionsSeeder.php
│   ├── D5L4_AuthenticationSystemsQuestionsSeeder.php
│   ├── D5L5_AuthorizationMechanismsQuestionsSeeder.php
│   └── D5L6_FederationSSOQuestionsSeeder.php
├── D6_SecurityAssessmentTesting/
│   ├── D6L1_AssessmentAuditStrategiesQuestionsSeeder.php
│   ├── D6L2_SecurityControlTestingQuestionsSeeder.php
│   └── D6L3_DataCollectionAnalysisQuestionsSeeder.php
├── D7_SecurityOperations/
│   ├── D7L1_InvestigationsForensicsQuestionsSeeder.php
│   ├── D7L2_MonitoringDetectionQuestionsSeeder.php
│   ├── D7L3_OperationsManagementQuestionsSeeder.php
│   ├── D7L4_IncidentManagementQuestionsSeeder.php
│   ├── D7L5_BusinessContinuityQuestionsSeeder.php
│   └── D7L6_PhysicalPersonnelSecurityQuestionsSeeder.php
└── D8_SoftwareDevelopmentSecurity/
    ├── D8L1_SecureSDLCQuestionsSeeder.php
    ├── D8L2_SoftwareSecurityControlsQuestionsSeeder.php
    ├── D8L3_AssessmentTestingQuestionsSeeder.php
    └── D8L4_SoftwareDeploymentQuestionsSeeder.php
```

### Questions Per Lesson

Each lesson seeder should contain:
- **25-30 questions** per lesson total (distributed across all topics in the lesson)
- Balanced distribution across difficulty and Bloom's levels  
- All questions are single-answer MCQs (CISSP format)
- Clear topic focus while acknowledging cross-domain concepts
- Avoid duplicate or overly similar questions

### Seeder Template Structure

```php
<?php

namespace Database\Seeders\Questions\D1_SecurityRiskManagement;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Question;
use App\Models\QuestionType;
use App\Models\DifficultyLevel;
use App\Models\Bloom;

class D1L1_ProfessionalEthicsQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D1L1 Professional Ethics Questions...');
        
        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (!$mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');
            return;
        }
        
        $questions = [
            [
                'type_id' => $mcqType->id,
                'content' => 'According to the ISC2 Code of Ethics, which canon takes precedence over all others?',
                'options' => [
                    'Provide diligent and competent service to principals',
                    'Protect society, the common good, necessary public trust and confidence, and the infrastructure',
                    'Act honorably, honestly, justly, responsibly, and legally',
                    'Advance and protect the profession'
                ],
                'correct_options' => ['Protect society, the common good, necessary public trust and confidence, and the infrastructure'],
                'justifications' => [
                    'Incorrect. While providing competent service is important, it is the third canon in priority.',
                    'Correct! The first canon of the ISC2 Code of Ethics prioritizes protecting society above all other considerations.',
                    'Incorrect. Acting honorably is the second canon, subordinate to protecting society.',
                    'Incorrect. Advancing the profession is the fourth and lowest priority canon.'
                ],
                'difficulty_id' => $this->getDifficultyId(2), // Easy
                'bloom_id' => $this->getBloomId(1), // Remember
                'metadata' => json_encode([
                    'domain' => 'Security and Risk Management',
                    'lesson' => 'Professional Ethics',
                    'references' => ['ISC2 Code of Ethics'],
                    'tags' => ['ethics', 'professional-conduct', 'isc2'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high'
                ]),
                'status' => 'draft'
            ],
            // ... more questions
        ];
        
        $createdCount = 0;
        foreach ($questions as $index => $questionData) {
            try {
                // Extract topic code for pivot table
                $topicCode = $questionData['topic_code'] ?? 'ISC2 Organizational Ethics';
                unset($questionData['topic_code']); // Remove before creating question
                
                // Create the question
                $question = Question::create($questionData);
                
                // Link to topic via pivot table
                $topic = DB::table('topics')->where('code', $topicCode)->first();
                if ($topic) {
                    DB::table('question_topic')->insert([
                        'question_id' => $question->id,
                        'topic_id' => $topic->id,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                } else {
                    $this->command->warn("Topic not found: {$topicCode} for question index {$index}");
                }
                
                $createdCount++;
            } catch (\Exception $e) {
                $this->command->error("Failed to create question at index {$index}: " . $e->getMessage());
            }
        }
        
        $this->command->info("✅ Seeded {$createdCount} of " . count($questions) . " Professional Ethics questions");
    }
    
    private function getDifficultyId(int $level): int
    {
        $difficulty = DifficultyLevel::where('difficulty_score', $level)->first();
        if (!$difficulty) {
            throw new \Exception("Difficulty level {$level} not found");
        }
        return $difficulty->id;
    }
    
    private function getBloomId(int $level): int
    {
        $bloom = Bloom::find($level); // Bloom IDs are sequential 1-6
        if (!$bloom) {
            throw new \Exception("Bloom level {$level} not found");
        }
        return $bloom->id;
    }
}
```

## Question Uniqueness and Variation Guidelines

To build a comprehensive question bank while avoiding duplicates:

1. **Content Uniqueness**
   - Each question must test a distinct aspect of the topic
   - Avoid rephrasing the same concept multiple times
   - Use different scenarios to test the same principle
   - Vary the perspective (developer, auditor, manager, analyst)

2. **Question Variations**
   - Change the context (small business vs enterprise)
   - Alter the industry (healthcare, finance, government)
   - Modify the threat scenario
   - Adjust the constraints (budget, time, compliance)

3. **Duplicate Detection**
   - Review existing questions before creating new ones
   - Check for similar question stems
   - Ensure different learning objectives
   - Validate unique correct answers

4. **Example Variations for "Least Privilege"**
   ```
   - Role-based: "A new database administrator needs access to..."
   - Incident-based: "After a security breach, access reviews revealed..."
   - Audit finding: "During an audit, excessive permissions were found..."
   - Implementation: "When implementing least privilege, which approach..."
   ```

## Enhanced Question Structure with Metadata

Example of a complete question ready for seeding:

```php
[
    'type_id' => $mcqType->id,
    'content' => 'A financial institution is implementing network segmentation to comply with PCI DSS requirements. Which approach would **BEST** balance security and operational efficiency?',
    'options' => [
        'Implement a flat network with strong perimeter defenses',
        'Create separate VLANs for each department with strict ACLs',
        'Segment based on data classification and system criticality',
        'Use physical separation for all payment processing systems'
    ],
    'correct_options' => ['Segment based on data classification and system criticality'],
    'justifications' => [
        'Incorrect. A flat network violates PCI DSS segmentation requirements and creates a single point of failure.',
        'Incorrect. Department-based segmentation doesn\'t align with data sensitivity and may create unnecessary complexity.',
        'Correct! Segmenting by data classification and criticality provides appropriate protection while maintaining operational efficiency.',
        'Incorrect. Physical separation is expensive and often unnecessary; logical segmentation can meet PCI DSS requirements.'
    ],
    'difficulty_id' => $this->getDifficultyId(3), // Medium
    'bloom_id' => $this->getBloomId(3), // Apply
    'topic_code' => 'network-segmentation',
    'metadata' => json_encode([
        'domain' => 'Communication and Network Security',
        'lesson' => 'Network Architecture & Design',
        'references' => ['PCI DSS 4.0', 'NIST SP 800-125'],
        'tags' => ['network-segmentation', 'pci-dss', 'compliance'],
        'estimated_time' => 90,
        'real_world_relevance' => 'high',
        'industry_context' => 'financial-services'
    ]),
    'status' => 'draft'
]
```

## Domain-Based Question Distribution

For a 250-question CISSP practice exam following actual exam weightings:

| Domain | Weight | Questions (250 total) | Per Lesson (avg) |
|--------|--------|----------------------|------------------|
| D1: Security & Risk Management | 16% | 40 | ~6 per lesson |
| D2: Asset Security | 10% | 25 | ~6 per lesson |
| D3: Security Architecture | 13% | 33 | ~4 per lesson |
| D4: Communication & Network | 13% | 33 | ~7 per lesson |
| D5: IAM | 12% | 30 | ~5 per lesson |
| D6: Security Assessment | 12% | 30 | ~10 per lesson |
| D7: Security Operations | 13% | 33 | ~6 per lesson |
| D8: Software Development | 10% | 25 | ~6 per lesson |
| **Total** | **99%** | **249** | |

## Question Writing Workflow

1. **Topic Analysis**
   - Review the topic's study notes
   - Identify key concepts to test
   - Consider real-world applications
   - Note cross-domain connections

2. **Question Planning**
   - Target distribution: 30% easy, 45% medium, 25% hard
   - Mix Bloom's levels appropriately
   - Include both theoretical and practical questions
   - Balance single-select and multi-select

3. **Question Creation**
   - Write clear, concise questions
   - Create plausible distractors
   - Craft educational justifications
   - Add comprehensive metadata

4. **Quality Review**
   - Check for ambiguity
   - Verify correct answers
   - Ensure justifications teach
   - Validate metadata accuracy

5. **Testing Integration**
   - Questions link to topics
   - Support adaptive testing
   - Track performance metrics
   - Enable targeted remediation

```