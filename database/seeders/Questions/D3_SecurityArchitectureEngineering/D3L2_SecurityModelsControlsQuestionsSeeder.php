<?php

namespace Database\Seeders\Questions\D3_SecurityArchitectureEngineering;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D3L2_SecurityModelsControlsQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D3L2 Security Models & Controls Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Bell-LaPadula - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'The Bell-LaPadula model primarily focuses on:',
                'options' => [
                    'Data integrity',
                    'Data confidentiality',
                    'Data availability',
                    'Data authenticity',
                ],
                'correct_options' => ['Data confidentiality'],
                'justifications' => [
                    'Incorrect. Integrity is the focus of the Biba model.',
                    'Correct! Bell-LaPadula is designed to prevent unauthorized disclosure of classified information.',
                    'Incorrect. Availability is not the primary focus.',
                    'Incorrect. Authenticity is not the model\'s focus.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Bell LaPadula Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Bell-LaPadula', 'Confidentiality Models'],
                    'tags' => ['bell-lapadula', 'confidentiality'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Bell-LaPadula Rules - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'The Bell-LaPadula "Simple Security Property" states:',
                'options' => [
                    'No read up',
                    'No write down',
                    'No read down',
                    'No write up',
                ],
                'correct_options' => ['No read up'],
                'justifications' => [
                    'Correct! Simple Security Property prevents subjects from reading data at higher classification levels.',
                    'Incorrect. This describes the *-property (star property).',
                    'Incorrect. Reading down is allowed in Bell-LaPadula.',
                    'Incorrect. Writing up is allowed in Bell-LaPadula.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Bell LaPadula Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Simple Security Property', 'MAC'],
                    'tags' => ['bell-lapadula', 'rules'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Biba Model - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'The Biba model is designed to protect:',
                'options' => [
                    'Confidentiality through classification',
                    'Integrity through integrity levels',
                    'Availability through redundancy',
                    'Authentication through biometrics',
                ],
                'correct_options' => ['Integrity through integrity levels'],
                'justifications' => [
                    'Incorrect. Confidentiality is Bell-LaPadula\'s focus.',
                    'Correct! Biba uses integrity levels to prevent unauthorized modification of data.',
                    'Incorrect. Biba doesn\'t address availability.',
                    'Incorrect. Biba doesn\'t handle authentication.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Biba Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Biba Model', 'Integrity Models'],
                    'tags' => ['biba', 'integrity'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Biba Rules - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In the Biba model, the "Simple Integrity Axiom" means:',
                'options' => [
                    'No write up',
                    'No read down',
                    'No write down',
                    'No read up',
                ],
                'correct_options' => ['No read down'],
                'justifications' => [
                    'Incorrect. This is the *-integrity axiom.',
                    'Correct! Subjects cannot read data at lower integrity levels to prevent contamination.',
                    'Incorrect. Writing down is allowed in Biba.',
                    'Incorrect. Reading up is allowed in Biba.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Biba Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Simple Integrity Axiom', 'Integrity Protection'],
                    'tags' => ['biba', 'rules'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Star Property - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The Bell-LaPadula *-property (star property) prevents:',
                'options' => [
                    'Reading classified information',
                    'Writing to lower classification levels',
                    'Accessing the system',
                    'Creating new classifications',
                ],
                'correct_options' => ['Writing to lower classification levels'],
                'justifications' => [
                    'Incorrect. This is the simple security property.',
                    'Correct! The *-property prevents writing down to prevent classified information leakage.',
                    'Incorrect. Access control is separate from the *-property.',
                    'Incorrect. Classification creation is an administrative function.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Star Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Star Property', 'Information Flow'],
                    'tags' => ['star-property', 'bell-lapadula'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Clark-Wilson - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The Clark-Wilson model uses which concept to ensure integrity?',
                'options' => [
                    'Security labels',
                    'Well-formed transactions',
                    'Access control lists',
                    'Encryption keys',
                ],
                'correct_options' => ['Well-formed transactions'],
                'justifications' => [
                    'Incorrect. Security labels are used in MAC models.',
                    'Correct! Clark-Wilson ensures integrity through well-formed transactions and separation of duties.',
                    'Incorrect. ACLs are a general access control mechanism.',
                    'Incorrect. Encryption is not central to Clark-Wilson.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Clark Wilson Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Clark-Wilson', 'Commercial Integrity'],
                    'tags' => ['clark-wilson', 'transactions'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Brewer-Nash - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A consultant working for competing banks would be restricted by which model?',
                'options' => [
                    'Bell-LaPadula',
                    'Biba',
                    'Brewer-Nash (Chinese Wall)',
                    'Graham-Denning',
                ],
                'correct_options' => ['Brewer-Nash (Chinese Wall)'],
                'justifications' => [
                    'Incorrect. Bell-LaPadula handles classification, not conflicts.',
                    'Incorrect. Biba focuses on integrity levels.',
                    'Correct! Brewer-Nash prevents access to competing organizations\' data to avoid conflicts of interest.',
                    'Incorrect. Graham-Denning defines access control commands.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Brewer Nash Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Chinese Wall', 'Conflict of Interest'],
                    'tags' => ['brewer-nash', 'chinese-wall'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Model Comparison - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Which security model would be **MOST** appropriate for a military classification system?',
                'options' => [
                    'Clark-Wilson',
                    'Bell-LaPadula',
                    'Brewer-Nash',
                    'Graham-Denning',
                ],
                'correct_options' => ['Bell-LaPadula'],
                'justifications' => [
                    'Incorrect. Clark-Wilson is for commercial integrity.',
                    'Correct! Bell-LaPadula was designed for military multi-level security with classification levels.',
                    'Incorrect. Brewer-Nash handles conflicts of interest.',
                    'Incorrect. Graham-Denning is a general access control model.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Bell LaPadula Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Military Security', 'Model Selection'],
                    'tags' => ['model-comparison', 'military'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Graham-Denning - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'The Graham-Denning model defines how many primitive operations?',
                'options' => [
                    'Four',
                    'Six',
                    'Eight',
                    'Ten',
                ],
                'correct_options' => ['Eight'],
                'justifications' => [
                    'Incorrect. Graham-Denning has more operations.',
                    'Incorrect. This is fewer than defined.',
                    'Correct! Graham-Denning defines eight primitive operations for securely creating and deleting objects and subjects.',
                    'Incorrect. This is more than defined.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Graham Denning HRU Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Graham-Denning', 'Access Control Operations'],
                    'tags' => ['graham-denning', 'operations'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Model Application - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'A financial system needs to prevent data corruption while allowing information flow between departments. Which model combination is **BEST**?',
                'options' => [
                    'Bell-LaPadula only',
                    'Biba for integrity with Clark-Wilson for transactions',
                    'Brewer-Nash only',
                    'Graham-Denning with Bell-LaPadula',
                ],
                'correct_options' => ['Biba for integrity with Clark-Wilson for transactions'],
                'justifications' => [
                    'Incorrect. Bell-LaPadula doesn\'t address integrity.',
                    'Correct! Biba prevents integrity violations while Clark-Wilson ensures well-formed transactions, ideal for financial systems.',
                    'Incorrect. Brewer-Nash addresses conflicts, not integrity.',
                    'Incorrect. Neither addresses commercial integrity needs.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Clark Wilson Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Model Integration', 'Financial Systems'],
                    'tags' => ['model-selection', 'financial'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Lattice-Based Access Control - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'In lattice-based access control, the "least upper bound" represents:',
                'options' => [
                    'Lowest security level',
                    'Highest security level',
                    'Minimum classification combining two levels',
                    'Maximum classification combining two levels',
                ],
                'correct_options' => ['Minimum classification combining two levels'],
                'justifications' => [
                    'Incorrect. This isn\'t about absolute levels.',
                    'Incorrect. This isn\'t the highest level.',
                    'Correct! The least upper bound is the minimum classification that dominates both original levels in the lattice.',
                    'Incorrect. This would be the greatest lower bound.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Bell LaPadula Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Lattice Security', 'Mathematical Models'],
                    'tags' => ['lattice', 'access-control'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Clark-Wilson CDI/UDI - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In Clark-Wilson, CDI stands for:',
                'options' => [
                    'Classified Data Items',
                    'Constrained Data Items',
                    'Critical Data Interface',
                    'Controlled Data Input',
                ],
                'correct_options' => ['Constrained Data Items'],
                'justifications' => [
                    'Incorrect. Clark-Wilson doesn\'t use classification.',
                    'Correct! CDIs are Constrained Data Items that can only be modified through well-formed transactions.',
                    'Incorrect. This is not the correct terminology.',
                    'Incorrect. This is not what CDI represents.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Clark Wilson Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['CDI', 'Clark-Wilson Components'],
                    'tags' => ['clark-wilson', 'cdi'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Chinese Wall Implementation - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'In Brewer-Nash, once a subject accesses Company A\'s data, they cannot access:',
                'options' => [
                    'Any other company\'s data',
                    'Data from companies in the same conflict class',
                    'Their own company\'s data',
                    'Any data at higher levels',
                ],
                'correct_options' => ['Data from companies in the same conflict class'],
                'justifications' => [
                    'Incorrect. Only conflicting companies are restricted.',
                    'Correct! The model prevents access to competing companies\' data within the same conflict of interest class.',
                    'Incorrect. Own company data remains accessible.',
                    'Incorrect. This isn\'t about hierarchical levels.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Brewer Nash Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Conflict Classes', 'Dynamic Separation'],
                    'tags' => ['chinese-wall', 'conflicts'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Model Design - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a security model for a healthcare system handling both patient confidentiality and medical record integrity. The **BEST** approach is:',
                'options' => [
                    'Implement Bell-LaPadula for all data',
                    'Use Biba model exclusively',
                    'Combine Bell-LaPadula for confidentiality with Clark-Wilson for integrity',
                    'Apply Brewer-Nash to prevent conflicts',
                ],
                'correct_options' => ['Combine Bell-LaPadula for confidentiality with Clark-Wilson for integrity'],
                'justifications' => [
                    'Incorrect. This only addresses confidentiality.',
                    'Incorrect. This only addresses integrity.',
                    'Correct! Healthcare needs both: Bell-LaPadula protects patient privacy while Clark-Wilson ensures medical record accuracy through controlled updates.',
                    'Incorrect. Conflict of interest isn\'t the primary concern.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Clark Wilson Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Healthcare Security', 'Model Integration'],
                    'tags' => ['healthcare', 'model-design'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100...
            // Bell-LaPadula Tranquility - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'The Bell-LaPadula "tranquility principle" states that:',
                'options' => [
                    'Users must remain calm during access',
                    'Security labels cannot change during operation',
                    'Systems must have redundancy',
                    'Access must be logged',
                ],
                'correct_options' => ['Security labels cannot change during operation'],
                'justifications' => [
                    'Incorrect. This is not a security concept.',
                    'Correct! Strong tranquility prevents security labels from changing while the system operates.',
                    'Incorrect. Redundancy is unrelated to tranquility.',
                    'Incorrect. Logging is separate from tranquility.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Bell LaPadula Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Tranquility Principle', 'Security Properties'],
                    'tags' => ['bell-lapadula', 'tranquility'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Biba Invocation Property - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The Biba "invocation property" prevents:',
                'options' => [
                    'Reading higher integrity data',
                    'Writing to lower integrity levels',
                    'Lower integrity subjects invoking higher integrity subjects',
                    'Creating new integrity levels',
                ],
                'correct_options' => ['Lower integrity subjects invoking higher integrity subjects'],
                'justifications' => [
                    'Incorrect. This is the simple integrity axiom.',
                    'Incorrect. This is the *-integrity axiom.',
                    'Correct! The invocation property prevents lower integrity processes from invoking higher integrity ones.',
                    'Incorrect. Level creation is administrative.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Biba Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Invocation Property', 'Integrity Protection'],
                    'tags' => ['biba', 'invocation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Access Matrix - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'In an access control matrix, rows typically represent:',
                'options' => [
                    'Objects',
                    'Subjects',
                    'Permissions',
                    'Time periods',
                ],
                'correct_options' => ['Subjects'],
                'justifications' => [
                    'Incorrect. Objects are typically columns.',
                    'Correct! Rows represent subjects (users/processes) in the access control matrix.',
                    'Incorrect. Permissions are cell values.',
                    'Incorrect. Time is not a matrix dimension.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Graham Denning HRU Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Access Matrix', 'DAC'],
                    'tags' => ['access-matrix', 'structure'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // HRU Model - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The Harrison-Ruzzo-Ullman (HRU) model extends Graham-Denning by:',
                'options' => [
                    'Adding integrity controls',
                    'Proving safety problem undecidability',
                    'Including encryption',
                    'Supporting cloud computing',
                ],
                'correct_options' => ['Proving safety problem undecidability'],
                'justifications' => [
                    'Incorrect. HRU doesn\'t add integrity controls.',
                    'Correct! HRU proved that determining if a system is secure (safety problem) is undecidable in general case.',
                    'Incorrect. Encryption isn\'t part of HRU.',
                    'Incorrect. HRU predates cloud computing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Graham Denning HRU Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['HRU Model', 'Safety Problem'],
                    'tags' => ['hru', 'undecidability'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Clark-Wilson TPs - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'In Clark-Wilson, a TP (Transformation Procedure) must:',
                'options' => [
                    'Transform data to encrypted format',
                    'Maintain or improve data integrity',
                    'Reduce data size',
                    'Increase processing speed',
                ],
                'correct_options' => ['Maintain or improve data integrity'],
                'justifications' => [
                    'Incorrect. Encryption isn\'t the TP purpose.',
                    'Correct! TPs are well-formed transactions that transform CDIs while maintaining their integrity.',
                    'Incorrect. Size reduction isn\'t the goal.',
                    'Incorrect. Performance isn\'t the TP purpose.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Clark Wilson Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Transformation Procedures', 'Well-Formed Transactions'],
                    'tags' => ['clark-wilson', 'tp'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Model Limitations - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'The **MAIN** limitation of Bell-LaPadula in modern systems is:',
                'options' => [
                    'It\'s too complex to implement',
                    'It doesn\'t address integrity',
                    'It requires expensive hardware',
                    'It only works on mainframes',
                ],
                'correct_options' => ['It doesn\'t address integrity'],
                'justifications' => [
                    'Incorrect. Implementation is straightforward.',
                    'Correct! Bell-LaPadula focuses solely on confidentiality, ignoring integrity needs crucial for modern systems.',
                    'Incorrect. No special hardware required.',
                    'Incorrect. It can work on any system.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Bell LaPadula Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Model Limitations', 'Modern Requirements'],
                    'tags' => ['limitations', 'bell-lapadula'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Covert Channels - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Bell-LaPadula\'s *-property can still allow information leakage through:',
                'options' => [
                    'Direct file transfer',
                    'Covert channels',
                    'Network protocols',
                    'User errors',
                ],
                'correct_options' => ['Covert channels'],
                'justifications' => [
                    'Incorrect. Direct transfer is prevented by the model.',
                    'Correct! Covert channels (timing, storage) can leak information despite *-property restrictions.',
                    'Incorrect. Protocols follow the model rules.',
                    'Incorrect. User errors are outside the model scope.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Star Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Covert Channels', 'Information Leakage'],
                    'tags' => ['covert-channels', 'star-property'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Dynamic Separation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Unlike static separation of duties, Brewer-Nash implements:',
                'options' => [
                    'Permanent access restrictions',
                    'Dynamic access restrictions based on history',
                    'Time-based access control',
                    'Location-based restrictions',
                ],
                'correct_options' => ['Dynamic access restrictions based on history'],
                'justifications' => [
                    'Incorrect. Brewer-Nash restrictions change over time.',
                    'Correct! Access rights change dynamically based on previous data access history.',
                    'Incorrect. Time isn\'t the determining factor.',
                    'Incorrect. Location isn\'t considered.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Brewer Nash Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Dynamic Separation', 'Access History'],
                    'tags' => ['brewer-nash', 'dynamic'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Integrity Levels - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In Biba, a subject with "High" integrity can:',
                'options' => [
                    'Write to any integrity level',
                    'Only write to High or Medium integrity',
                    'Only write to High integrity',
                    'Not write at all',
                ],
                'correct_options' => ['Write to any integrity level'],
                'justifications' => [
                    'Correct! High integrity subjects can write down to any level (no write up restriction).',
                    'Incorrect. They can write to Low as well.',
                    'Incorrect. Writing down is allowed.',
                    'Incorrect. Writing is permitted.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Biba Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Integrity Levels', 'Write Access'],
                    'tags' => ['biba', 'integrity-levels'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Commercial vs Military - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When evaluating models for a banking system, Clark-Wilson is preferred over Bell-LaPadula because:',
                'options' => [
                    'It\'s simpler to implement',
                    'It addresses integrity and separation of duties',
                    'It provides better confidentiality',
                    'It\'s certified by regulators',
                ],
                'correct_options' => ['It addresses integrity and separation of duties'],
                'justifications' => [
                    'Incorrect. Clark-Wilson is actually more complex.',
                    'Correct! Banking needs integrity controls and separation of duties for financial transactions, which Clark-Wilson provides.',
                    'Incorrect. Bell-LaPadula provides better confidentiality.',
                    'Incorrect. Certification isn\'t model-specific.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Clark Wilson Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Commercial Security', 'Model Selection'],
                    'tags' => ['banking', 'model-comparison'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Model Integration - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design a model for a law firm handling multiple clients\' confidential data with integrity requirements. The **OPTIMAL** solution is:',
                'options' => [
                    'Bell-LaPadula with custom integrity rules',
                    'Biba model with confidentiality extensions',
                    'Brewer-Nash for conflicts with Clark-Wilson for integrity',
                    'Graham-Denning with mandatory controls',
                ],
                'correct_options' => ['Brewer-Nash for conflicts with Clark-Wilson for integrity'],
                'justifications' => [
                    'Incorrect. Custom rules complicate the proven model.',
                    'Incorrect. Biba doesn\'t handle conflicts of interest.',
                    'Correct! Brewer-Nash prevents lawyers from accessing competing clients\' data while Clark-Wilson ensures document integrity through controlled modifications.',
                    'Incorrect. This doesn\'t address conflict of interest.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Brewer Nash Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Model Integration', 'Legal Industry'],
                    'tags' => ['law-firm', 'integration'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Continue with remaining questions...
            // Noninterference - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'The noninterference model ensures:',
                'options' => [
                    'Users cannot interfere with system operation',
                    'High-level actions don\'t affect low-level observations',
                    'Network traffic doesn\'t interfere',
                    'Processes run in isolation',
                ],
                'correct_options' => ['High-level actions don\'t affect low-level observations'],
                'justifications' => [
                    'Incorrect. This isn\'t about system operation.',
                    'Correct! Noninterference ensures actions at higher security levels don\'t influence what lower levels can observe.',
                    'Incorrect. This isn\'t about network interference.',
                    'Incorrect. Process isolation is different from noninterference.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Bell LaPadula Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Noninterference', 'Information Flow'],
                    'tags' => ['noninterference', 'theory'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Take-Grant Model - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'The Take-Grant model uses which primitives?',
                'options' => [
                    'Read and Write',
                    'Take, Grant, Create, and Remove',
                    'Allow and Deny',
                    'Get and Put',
                ],
                'correct_options' => ['Take, Grant, Create, and Remove'],
                'justifications' => [
                    'Incorrect. These are general operations.',
                    'Correct! Take-Grant model uses these four primitives to model access right propagation.',
                    'Incorrect. These are firewall rules.',
                    'Incorrect. These aren\'t Take-Grant primitives.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Graham Denning HRU Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Take-Grant Model', 'Access Propagation'],
                    'tags' => ['take-grant', 'primitives'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Lipner Model - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'The Lipner model combines which two models?',
                'options' => [
                    'Biba and Clark-Wilson',
                    'Bell-LaPadula and Biba',
                    'Brewer-Nash and Graham-Denning',
                    'Clark-Wilson and HRU',
                ],
                'correct_options' => ['Bell-LaPadula and Biba'],
                'justifications' => [
                    'Incorrect. Lipner doesn\'t use Clark-Wilson.',
                    'Correct! Lipner combines Bell-LaPadula for confidentiality with Biba for integrity in one model.',
                    'Incorrect. These aren\'t combined in Lipner.',
                    'Incorrect. This isn\'t the Lipner combination.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Biba Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Lipner Model', 'Hybrid Models'],
                    'tags' => ['lipner', 'hybrid'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Separation Principle - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Clark-Wilson enforces separation of duties through:',
                'options' => [
                    'Different user passwords',
                    'Separate roles for certification and enforcement',
                    'Physical separation of systems',
                    'Time-based access windows',
                ],
                'correct_options' => ['Separate roles for certification and enforcement'],
                'justifications' => [
                    'Incorrect. Passwords don\'t enforce separation.',
                    'Correct! Clark-Wilson separates those who certify TPs from those who execute them.',
                    'Incorrect. Physical separation isn\'t required.',
                    'Incorrect. Time windows aren\'t part of the model.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Clark Wilson Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Separation of Duties', 'Certification'],
                    'tags' => ['clark-wilson', 'separation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Model Assumptions - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Bell-LaPadula assumes which of the following?',
                'options' => [
                    'All users are malicious',
                    'Trusted subjects exist that can violate *-property',
                    'No covert channels exist',
                    'All data has the same value',
                ],
                'correct_options' => ['Trusted subjects exist that can violate *-property'],
                'justifications' => [
                    'Incorrect. It assumes users follow rules.',
                    'Correct! Bell-LaPadula allows trusted subjects to violate *-property for legitimate downgrading.',
                    'Incorrect. It acknowledges covert channels exist.',
                    'Incorrect. It specifically classifies data by sensitivity.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Bell LaPadula Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Trusted Subjects', 'Model Assumptions'],
                    'tags' => ['bell-lapadula', 'trusted-subjects'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Access Control Commands - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'Graham-Denning\'s "create object" command allows:',
                'options' => [
                    'Making new user accounts',
                    'Creating new files or resources',
                    'Generating passwords',
                    'Building new systems',
                ],
                'correct_options' => ['Creating new files or resources'],
                'justifications' => [
                    'Incorrect. User accounts are subjects, not objects.',
                    'Correct! Create object allows subjects to create new objects (files, resources) in the system.',
                    'Incorrect. Password generation isn\'t an object creation.',
                    'Incorrect. This is beyond the model scope.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Graham Denning HRU Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Graham-Denning Commands', 'Object Creation'],
                    'tags' => ['graham-denning', 'commands'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Sanitization - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Moving data from Secret to Unclassified in Bell-LaPadula requires:',
                'options' => [
                    'Administrator approval only',
                    'Trusted subject with sanitization process',
                    'Automatic downgrade after time',
                    'User with Secret clearance',
                ],
                'correct_options' => ['Trusted subject with sanitization process'],
                'justifications' => [
                    'Incorrect. Technical process is also needed.',
                    'Correct! A trusted subject must sanitize/redact sensitive information before downgrading classification.',
                    'Incorrect. Classification doesn\'t automatically change.',
                    'Incorrect. Regular users cannot downgrade.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Star Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Sanitization', 'Downgrading'],
                    'tags' => ['sanitization', 'classification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // IVP in Clark-Wilson - Medium (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In Clark-Wilson, an IVP (Integrity Verification Procedure) is used to:',
                'options' => [
                    'Encrypt data items',
                    'Verify CDIs maintain valid state',
                    'Authenticate users',
                    'Monitor network traffic',
                ],
                'correct_options' => ['Verify CDIs maintain valid state'],
                'justifications' => [
                    'Incorrect. Encryption isn\'t IVP\'s purpose.',
                    'Correct! IVPs verify that Constrained Data Items remain in a valid, consistent state.',
                    'Incorrect. Authentication is separate from IVP.',
                    'Incorrect. Network monitoring isn\'t IVP\'s role.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Clark Wilson Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['IVP', 'Integrity Verification'],
                    'tags' => ['clark-wilson', 'ivp'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Conflict Classes - Hard (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'In Brewer-Nash, if a consultant accesses data from Bank A and Manufacturing Company B:',
                'options' => [
                    'They cannot access any more data',
                    'They cannot access other banks but can access other manufacturers',
                    'They can access any non-financial data',
                    'They must wait 30 days before new access',
                ],
                'correct_options' => ['They cannot access other banks but can access other manufacturers'],
                'justifications' => [
                    'Incorrect. Access to non-conflicting data remains.',
                    'Correct! They\'re blocked from Bank A\'s competitors but can access non-competing manufacturers.',
                    'Incorrect. Financial status doesn\'t determine access.',
                    'Incorrect. Time delays aren\'t part of the model.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Brewer Nash Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Conflict Classes', 'Access Rules'],
                    'tags' => ['brewer-nash', 'conflicts'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Model Evolution - Very Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'For a modern cloud-based system requiring both confidentiality and integrity with dynamic access needs, the **BEST** approach is:',
                'options' => [
                    'Implement Bell-LaPadula as-is',
                    'Use only commercial models',
                    'Adapt RBAC with elements from multiple formal models',
                    'Avoid formal models entirely',
                ],
                'correct_options' => ['Adapt RBAC with elements from multiple formal models'],
                'justifications' => [
                    'Incorrect. Bell-LaPadula alone is insufficient.',
                    'Incorrect. Military models have valuable concepts too.',
                    'Correct! Modern systems benefit from RBAC flexibility enhanced with formal model principles for specific security properties.',
                    'Incorrect. Formal models provide proven security properties.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Clark Wilson Model',
                'metadata' => json_encode([
                    'domain' => 'Security Architecture and Engineering',
                    'lesson' => 'Security Models & Controls',
                    'references' => ['Model Evolution', 'Cloud Security'],
                    'tags' => ['modern-systems', 'adaptation'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Process each question
        DB::transaction(function () use ($questions) {
            foreach ($questions as $index => $questionData) {
                try {
                    // Extract topic code before creating question
                    $topicCode = $questionData['topic_code'];
                    unset($questionData['topic_code']);

                    // Create the question
                    $question = Question::create($questionData);

                    // Link to topic using topic code
                    $topic = DB::table('topics')->where('code', $topicCode)->first();
                    if ($topic) {
                        DB::table('question_topic')->insert([
                            'question_id' => $question->id,
                            'topic_id' => $topic->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        $this->command->warn("Topic not found for code: {$topicCode}");
                    }

                } catch (\Exception $e) {
                    $this->command->error("Error creating question at index {$index}: ".$e->getMessage());
                }
            }
        });

        $this->command->info('✓ D3L2 Security Models & Controls Questions seeded successfully!');
    }
}
