<?php

namespace Database\Seeders\Questions\D3_SecurityArchitectureEngineering;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D3L2_SecurityModelsAdvancedDraftQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D3L2 Advanced Security Models Draft Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Bell-LaPadula Advanced Scenarios (6 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'In a Bell-LaPadula implementation, a user with Secret clearance and need-to-know for categories A and B attempts to read a document classified Secret with categories A, B, and C. The result will be:',
                'options' => [
                    'Access granted - clearance level matches',
                    'Access denied - missing category C',
                    'Access granted - has partial categories',
                    'System administrator approval required',
                ],
                'correct_options' => ['Access denied - missing category C'],
                'justifications' => [
                    'Incorrect. Bell-LaPadula requires both level and all categories.',
                    'Correct! The user lacks need-to-know for category C, violating the security property.',
                    'Incorrect. Bell-LaPadula requires all categories, not partial.',
                    'Incorrect. Bell-LaPadula enforces mandatory access control without exceptions.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Bell-LaPadula', 'Category-Based Access'],
                    'tags' => ['bell-lapadula', 'categories', 'need-to-know'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A covert channel in Bell-LaPadula could be created through:',
                'options' => [
                    'Reading down to lower classifications',
                    'Writing up to higher classifications',
                    'Modulating system resource usage',
                    'Using strong authentication',
                ],
                'correct_options' => ['Modulating system resource usage'],
                'justifications' => [
                    'Incorrect. Reading down is explicitly allowed.',
                    'Incorrect. Writing up is explicitly allowed.',
                    'Correct! Resource modulation (CPU, disk, timing) can signal information across security levels.',
                    'Incorrect. Authentication doesn\'t create covert channels.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Covert Channels', 'Bell-LaPadula Limitations'],
                    'tags' => ['covert-channels', 'bell-lapadula'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The Tranquility Principle in Bell-LaPadula can be implemented as:',
                'options' => [
                    'Subjects can change their clearance level at will',
                    'Classifications never change (Strong Tranquility)',
                    'Objects can be reclassified if no security violation occurs',
                    'All users have equal access rights',
                ],
                'correct_options' => ['Classifications never change (Strong Tranquility)'],
                'justifications' => [
                    'Incorrect. Subject clearance changes could violate security.',
                    'Correct! Strong Tranquility prevents any classification changes to maintain security properties.',
                    'Incorrect. This describes Weak Tranquility.',
                    'Incorrect. This violates the entire model.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Tranquility Principle', 'Bell-LaPadula'],
                    'tags' => ['tranquility', 'classification-stability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Bell-LaPadula\'s *-property (star property) prevents a subject at Secret level from:',
                'options' => [
                    'Reading Top Secret documents',
                    'Writing to Unclassified documents',
                    'Reading Secret documents',
                    'Writing to Top Secret documents',
                ],
                'correct_options' => ['Writing to Unclassified documents'],
                'justifications' => [
                    'Incorrect. Simple Security Property prevents this.',
                    'Correct! Star property prevents write-down to prevent information leakage.',
                    'Incorrect. Same-level access is allowed.',
                    'Incorrect. Write-up is permitted.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Star Property', 'Bell-LaPadula'],
                    'tags' => ['star-property', 'write-down'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'In a multilevel secure database using Bell-LaPadula, polyinstantiation addresses:',
                'options' => [
                    'Performance optimization',
                    'Inference attacks through unique key constraints',
                    'Data redundancy',
                    'Query optimization',
                ],
                'correct_options' => ['Inference attacks through unique key constraints'],
                'justifications' => [
                    'Incorrect. Polyinstantiation reduces performance.',
                    'Correct! Polyinstantiation allows multiple tuple versions to prevent inference from constraint violations.',
                    'Incorrect. It creates redundancy for security, not eliminates it.',
                    'Incorrect. It complicates rather than optimizes queries.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Polyinstantiation', 'MLS Databases'],
                    'tags' => ['polyinstantiation', 'inference-attacks'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The System High mode of operation in Bell-LaPadula requires:',
                'options' => [
                    'All users have clearance for highest data classification',
                    'System operates at lowest classification level',
                    'Dynamic classification adjustment',
                    'No clearance requirements',
                ],
                'correct_options' => ['All users have clearance for highest data classification'],
                'justifications' => [
                    'Correct! System High mode requires all users to be cleared for the highest classification present.',
                    'Incorrect. This would be System Low mode.',
                    'Incorrect. Classifications are fixed in operation.',
                    'Incorrect. Clearances are strictly required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['System High', 'Security Modes'],
                    'tags' => ['system-high', 'security-modes'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Biba Model Advanced (6 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'In Biba\'s Low-Water-Mark policy, a subject reading lower integrity data:',
                'options' => [
                    'Is prevented from reading',
                    'Has its integrity level lowered to match',
                    'Can continue at current integrity level',
                    'Must be authenticated again',
                ],
                'correct_options' => ['Has its integrity level lowered to match'],
                'justifications' => [
                    'Incorrect. Low-Water-Mark allows reading down.',
                    'Correct! The subject\'s integrity drops to prevent contaminating higher integrity data.',
                    'Incorrect. This would violate integrity protection.',
                    'Incorrect. Authentication doesn\'t address integrity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Biba Model', 'Low-Water-Mark'],
                    'tags' => ['biba', 'low-water-mark'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A system implementing both Bell-LaPadula and Biba faces challenges because:',
                'options' => [
                    'They use different mathematical foundations',
                    'Read and write restrictions conflict',
                    'Performance degrades significantly',
                    'User training is complex',
                ],
                'correct_options' => ['Read and write restrictions conflict'],
                'justifications' => [
                    'Incorrect. Both use lattice-based models.',
                    'Correct! BLP allows read-down/write-up while Biba requires read-up/write-down, creating conflicts.',
                    'Incorrect. Performance impact is implementation-specific.',
                    'Incorrect. Training is not the fundamental issue.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Model Conflicts', 'BLP-Biba Integration'],
                    'tags' => ['model-conflicts', 'blp-biba'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Biba\'s Ring Policy is suitable for:',
                'options' => [
                    'Military classification systems',
                    'Pipeline data processing systems',
                    'Financial audit systems',
                    'Email servers',
                ],
                'correct_options' => ['Pipeline data processing systems'],
                'justifications' => [
                    'Incorrect. Military systems focus on confidentiality.',
                    'Correct! Ring Policy allows data flow in one direction through integrity levels, perfect for pipelines.',
                    'Incorrect. Audit systems need bidirectional access.',
                    'Incorrect. Email requires flexible communication.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Biba Ring Policy', 'Data Pipeline Security'],
                    'tags' => ['ring-policy', 'pipeline-processing'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The invocation property in Biba prevents:',
                'options' => [
                    'Lower integrity subjects from reading higher integrity data',
                    'Lower integrity subjects from invoking higher integrity processes',
                    'Higher integrity subjects from writing to lower integrity objects',
                    'Peer-level communications',
                ],
                'correct_options' => ['Lower integrity subjects from invoking higher integrity processes'],
                'justifications' => [
                    'Incorrect. This is the simple integrity property.',
                    'Correct! Invocation property prevents low integrity subjects from corrupting high integrity processes.',
                    'Incorrect. This is the *-integrity property.',
                    'Incorrect. Same-level operations are permitted.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Biba Invocation Property', 'Process Integrity'],
                    'tags' => ['invocation-property', 'process-protection'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'In a medical records system using Biba, lab results should have:',
                'options' => [
                    'Lower integrity than physician notes',
                    'Higher integrity than billing records',
                    'Equal integrity to all medical data',
                    'No integrity level assigned',
                ],
                'correct_options' => ['Higher integrity than billing records'],
                'justifications' => [
                    'Incorrect. Lab results are primary data sources.',
                    'Correct! Lab results are source data with high integrity; billing is derived and less critical.',
                    'Incorrect. Different data types warrant different integrity levels.',
                    'Incorrect. All data needs integrity classification.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Biba Applications', 'Healthcare Systems'],
                    'tags' => ['biba-healthcare', 'integrity-levels'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Biba addresses which Bell-LaPadula limitation?',
                'options' => [
                    'Covert channel prevention',
                    'Integrity protection',
                    'Availability guarantees',
                    'User authentication',
                ],
                'correct_options' => ['Integrity protection'],
                'justifications' => [
                    'Incorrect. Biba has similar covert channel issues.',
                    'Correct! Biba focuses on integrity while Bell-LaPadula focuses only on confidentiality.',
                    'Incorrect. Neither model addresses availability.',
                    'Incorrect. Both assume authentication exists.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Biba vs Bell-LaPadula', 'Model Comparison'],
                    'tags' => ['model-comparison', 'integrity-focus'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Clark-Wilson Advanced (6 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'In Clark-Wilson, a Transformation Procedure (TP) that debits one account and credits another must:',
                'options' => [
                    'Execute as quickly as possible',
                    'Maintain the sum of all accounts (well-formed transaction)',
                    'Log the transaction only',
                    'Require manager approval',
                ],
                'correct_options' => ['Maintain the sum of all accounts (well-formed transaction)'],
                'justifications' => [
                    'Incorrect. Speed is not a Clark-Wilson concern.',
                    'Correct! Well-formed transactions maintain integrity constraints like balanced accounting.',
                    'Incorrect. Logging alone doesn\'t ensure integrity.',
                    'Incorrect. Approval is access control, not integrity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Clark-Wilson', 'Well-formed Transactions'],
                    'tags' => ['clark-wilson', 'well-formed-transactions'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Clark-Wilson\'s separation of duty is enforced through:',
                'options' => [
                    'Different clearance levels',
                    'User-TP binding restrictions',
                    'Time-based access controls',
                    'Encryption requirements',
                ],
                'correct_options' => ['User-TP binding restrictions'],
                'justifications' => [
                    'Incorrect. Clark-Wilson doesn\'t use clearance levels.',
                    'Correct! Users are bound to specific TPs, preventing single user from performing all steps.',
                    'Incorrect. Time restrictions aren\'t part of the model.',
                    'Incorrect. Encryption isn\'t a Clark-Wilson mechanism.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Clark-Wilson', 'Separation of Duty'],
                    'tags' => ['separation-of-duty', 'user-tp-binding'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Unconstrained Data Items (UDIs) in Clark-Wilson can be transformed to CDIs through:',
                'options' => [
                    'Direct user modification',
                    'Integrity Verification Procedures (IVPs)',
                    'Transformation Procedures (TPs) only',
                    'Automatic classification',
                ],
                'correct_options' => ['Transformation Procedures (TPs) only'],
                'justifications' => [
                    'Incorrect. Users cannot directly modify CDIs.',
                    'Incorrect. IVPs verify but don\'t transform.',
                    'Correct! Only certified TPs can transform UDIs into CDIs, ensuring integrity.',
                    'Incorrect. Classification must go through TPs.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Clark-Wilson', 'UDI to CDI'],
                    'tags' => ['udi-cdi', 'transformation-procedures'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The certification rules in Clark-Wilson (C1-C5) are enforced by:',
                'options' => [
                    'End users during operation',
                    'Security officers during system design',
                    'Automated runtime checks',
                    'External auditors only',
                ],
                'correct_options' => ['Security officers during system design'],
                'justifications' => [
                    'Incorrect. Users work within certified rules.',
                    'Correct! Certification rules are implemented by security officers to ensure system integrity.',
                    'Incorrect. Enforcement rules (E1-E4) handle runtime.',
                    'Incorrect. Auditors verify but don\'t enforce.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Clark-Wilson Rules', 'Certification Rules'],
                    'tags' => ['certification-rules', 'security-design'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Clark-Wilson\'s triple (User, TP, CDI) binding ensures:',
                'options' => [
                    'Confidentiality of data',
                    'Authorized users can only modify specific data through specific programs',
                    'Fastest data access',
                    'Encryption of sensitive data',
                ],
                'correct_options' => ['Authorized users can only modify specific data through specific programs'],
                'justifications' => [
                    'Incorrect. Clark-Wilson focuses on integrity, not confidentiality.',
                    'Correct! The triple binding restricts which users can use which programs on which data.',
                    'Incorrect. Performance isn\'t the goal.',
                    'Incorrect. Encryption isn\'t part of Clark-Wilson.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Clark-Wilson Triple', 'Access Control'],
                    'tags' => ['triple-binding', 'access-control'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A bank implementing Clark-Wilson for wire transfers would likely:',
                'options' => [
                    'Allow any teller to approve any amount',
                    'Require different TPs for initiation and approval',
                    'Use the same TP for all transactions',
                    'Bypass controls for trusted employees',
                ],
                'correct_options' => ['Require different TPs for initiation and approval'],
                'justifications' => [
                    'Incorrect. This violates separation of duty.',
                    'Correct! Different TPs enforce separation between initiating and approving transfers.',
                    'Incorrect. Different transaction types need different controls.',
                    'Incorrect. Clark-Wilson enforces controls uniformly.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Clark-Wilson Banking', 'Separation of Duty'],
                    'tags' => ['banking-application', 'wire-transfers'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Other Models (12 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'The Brewer-Nash (Chinese Wall) model prevents conflicts of interest by:',
                'options' => [
                    'Encrypting all competitive data',
                    'Dynamically adjusting access based on prior accesses',
                    'Requiring management approval',
                    'Segregating data physically',
                ],
                'correct_options' => ['Dynamically adjusting access based on prior accesses'],
                'justifications' => [
                    'Incorrect. Encryption doesn\'t prevent conflicts.',
                    'Correct! Once a user accesses one company\'s data, they\'re blocked from competitors.',
                    'Incorrect. The model works automatically.',
                    'Incorrect. Segregation is logical, not physical.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Brewer-Nash', 'Chinese Wall'],
                    'tags' => ['chinese-wall', 'conflict-of-interest'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'In Brewer-Nash, the conflict of interest (COI) classes are determined by:',
                'options' => [
                    'User preferences',
                    'Business relationships and competition',
                    'Security clearance levels',
                    'Data sensitivity',
                ],
                'correct_options' => ['Business relationships and competition'],
                'justifications' => [
                    'Incorrect. COI is based on business conflicts, not preferences.',
                    'Correct! Companies in competition are placed in the same COI class to prevent information flow.',
                    'Incorrect. Clearance levels aren\'t used in Brewer-Nash.',
                    'Incorrect. Sensitivity doesn\'t determine conflicts.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['COI Classes', 'Brewer-Nash'],
                    'tags' => ['coi-classes', 'business-conflicts'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The Graham-Denning model focuses on:',
                'options' => [
                    'Data integrity verification',
                    'Secure creation and deletion of subjects and objects',
                    'Multilevel security classifications',
                    'Conflict of interest prevention',
                ],
                'correct_options' => ['Secure creation and deletion of subjects and objects'],
                'justifications' => [
                    'Incorrect. Graham-Denning is about access rights.',
                    'Correct! Graham-Denning defines eight primitive operations for secure object/subject lifecycle.',
                    'Incorrect. It doesn\'t use security levels.',
                    'Incorrect. That\'s Brewer-Nash.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Graham-Denning', 'Access Control Models'],
                    'tags' => ['graham-denning', 'primitive-operations'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The Harrison-Ruzzo-Ullman (HRU) model\'s key finding was:',
                'options' => [
                    'Access control is always decidable',
                    'Safety question is undecidable in general case',
                    'All systems can be proven secure',
                    'Integrity is more important than confidentiality',
                ],
                'correct_options' => ['Safety question is undecidable in general case'],
                'justifications' => [
                    'Incorrect. HRU proved the opposite.',
                    'Correct! HRU showed that determining if a system is safe from unauthorized access is undecidable.',
                    'Incorrect. HRU showed this is impossible in general.',
                    'Incorrect. HRU focused on access control theory.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['HRU Model', 'Undecidability'],
                    'tags' => ['hru-model', 'safety-problem'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The Take-Grant model uses directed graphs to represent:',
                'options' => [
                    'Network topology',
                    'Rights propagation between subjects and objects',
                    'Data flow diagrams',
                    'Organizational hierarchy',
                ],
                'correct_options' => ['Rights propagation between subjects and objects'],
                'justifications' => [
                    'Incorrect. Not about network structure.',
                    'Correct! Take-Grant uses graphs to model how access rights can be transferred.',
                    'Incorrect. It\'s about access rights, not data flow.',
                    'Incorrect. Not about organizational structure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Take-Grant Model', 'Access Propagation'],
                    'tags' => ['take-grant', 'rights-propagation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'low',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The Lipner model combines which two models for commercial use?',
                'options' => [
                    'Brewer-Nash and Graham-Denning',
                    'Bell-LaPadula and Biba',
                    'Clark-Wilson and Take-Grant',
                    'HRU and Chinese Wall',
                ],
                'correct_options' => ['Bell-LaPadula and Biba'],
                'justifications' => [
                    'Incorrect. These models serve different purposes.',
                    'Correct! Lipner combines BLP\'s confidentiality with Biba\'s integrity for commercial systems.',
                    'Incorrect. Not the Lipner combination.',
                    'Incorrect. These aren\'t combined in Lipner.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 1, // Remember
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Lipner Model', 'Commercial Security'],
                    'tags' => ['lipner-model', 'model-combination'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The Non-interference model ensures:',
                'options' => [
                    'Users cannot interfere with system operations',
                    'High-level actions cannot be inferred from low-level observations',
                    'Processes run without interruption',
                    'Network traffic is isolated',
                ],
                'correct_options' => ['High-level actions cannot be inferred from low-level observations'],
                'justifications' => [
                    'Incorrect. It\'s about information flow, not operations.',
                    'Correct! Non-interference prevents low-level users from detecting high-level activities.',
                    'Incorrect. Not about process scheduling.',
                    'Incorrect. It\'s about information flow, not network isolation.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Non-interference Model', 'Information Flow'],
                    'tags' => ['non-interference', 'covert-channel-prevention'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'medium',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'In a law firm using Brewer-Nash, after accessing Company A\'s data, a lawyer:',
                'options' => [
                    'Can access Company B\'s data if they\'re not competitors',
                    'Cannot access any other company\'s data',
                    'Must wait 24 hours before accessing competitor data',
                    'Needs supervisor approval for Company B',
                ],
                'correct_options' => ['Can access Company B\'s data if they\'re not competitors'],
                'justifications' => [
                    'Correct! Brewer-Nash only blocks access to companies in the same COI class.',
                    'Incorrect. Access to non-competing companies is allowed.',
                    'Incorrect. Time delays aren\'t part of the model.',
                    'Incorrect. The model works automatically without approvals.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Brewer-Nash Application', 'Legal Industry'],
                    'tags' => ['chinese-wall-application', 'law-firm'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The Goguen-Meseguer model extends non-interference by:',
                'options' => [
                    'Adding encryption requirements',
                    'Defining multiple domains with permitted information flows',
                    'Requiring biometric authentication',
                    'Implementing real-time monitoring',
                ],
                'correct_options' => ['Defining multiple domains with permitted information flows'],
                'justifications' => [
                    'Incorrect. Not about encryption.',
                    'Correct! Goguen-Meseguer allows defining which domains can observe which others.',
                    'Incorrect. Authentication isn\'t the focus.',
                    'Incorrect. It\'s a theoretical model, not monitoring.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Goguen-Meseguer', 'Non-interference Extensions'],
                    'tags' => ['goguen-meseguer', 'domain-separation'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'low',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'The Sutherland model focuses on preventing:',
                'options' => [
                    'Direct information leakage',
                    'Inference through state transitions',
                    'Malware propagation',
                    'Unauthorized access',
                ],
                'correct_options' => ['Inference through state transitions'],
                'justifications' => [
                    'Incorrect. It\'s about inference, not direct leakage.',
                    'Correct! Sutherland addresses information inference through observing state changes.',
                    'Incorrect. Not about malware.',
                    'Incorrect. It\'s about inference channels specifically.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 2, // Understand
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Sutherland Model', 'Inference Prevention'],
                    'tags' => ['sutherland-model', 'state-inference'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'low',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'A financial services firm needing both confidentiality and integrity should implement:',
                'options' => [
                    'Bell-LaPadula only',
                    'Biba only',
                    'Lipner or custom hybrid model',
                    'Brewer-Nash only',
                ],
                'correct_options' => ['Lipner or custom hybrid model'],
                'justifications' => [
                    'Incorrect. BLP only addresses confidentiality.',
                    'Incorrect. Biba only addresses integrity.',
                    'Correct! Financial services need both properties, requiring a hybrid approach like Lipner.',
                    'Incorrect. Brewer-Nash addresses conflicts, not integrity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Model Selection', 'Financial Services'],
                    'tags' => ['model-selection', 'hybrid-models'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Role-Based Access Control (RBAC) differs from mandatory models by:',
                'options' => [
                    'Using job functions rather than security labels',
                    'Being more secure',
                    'Requiring no administration',
                    'Preventing all policy violations',
                ],
                'correct_options' => ['Using job functions rather than security labels'],
                'justifications' => [
                    'Correct! RBAC assigns permissions based on organizational roles, not security classifications.',
                    'Incorrect. Security depends on implementation and requirements.',
                    'Incorrect. RBAC requires significant administration.',
                    'Incorrect. Policy violations are still possible.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Security Models',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['RBAC', 'Access Control Models'],
                    'tags' => ['rbac', 'discretionary-vs-mandatory'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Insert questions in batches
        $chunks = array_chunk($questions, 50);
        foreach ($chunks as $chunk) {
            Question::insert($chunk);
        }

        $this->command->info('Successfully seeded '.count($questions).' D3L2 Advanced Security Models draft questions.');
    }
}
