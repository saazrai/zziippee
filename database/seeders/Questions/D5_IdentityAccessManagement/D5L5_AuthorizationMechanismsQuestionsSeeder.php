<?php

namespace Database\Seeders\Questions\D5_IdentityAccessManagement;

use App\Models\Bloom;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class D5L5_AuthorizationMechanismsQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D5L5 Authorization Mechanisms Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // RBAC Fundamentals - Very Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'In Role-Based Access Control, what are permissions assigned to?',
                'options' => [
                    'Individual users',
                    'Roles',
                    'Applications',
                    'Networks',
                ],
                'correct_options' => ['Roles'],
                'justifications' => [
                    'Incorrect. That would be user-based access control.',
                    'Correct! In RBAC, permissions are assigned to roles, and users are assigned to roles.',
                    'Incorrect. Applications receive permissions through users.',
                    'Incorrect. Networks don\'t have permissions.',
                ],
                'difficulty_id' => 1, // Very Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['RBAC', 'Role Assignment', 'Access Control Models'],
                    'tags' => ['rbac', 'role-based'],
                    'estimated_time' => 45,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // MAC Characteristics - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is a key characteristic of Mandatory Access Control (MAC)?',
                'options' => [
                    'Users can change permissions',
                    'System enforces access based on labels',
                    'No authentication required',
                    'Permissions are optional',
                ],
                'correct_options' => ['System enforces access based on labels'],
                'justifications' => [
                    'Incorrect. Users cannot change MAC permissions.',
                    'Correct! MAC uses security labels and system-enforced policies.',
                    'Incorrect. Authentication is still required.',
                    'Incorrect. MAC permissions are mandatory.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['MAC', 'Security Labels', 'Mandatory Access'],
                    'tags' => ['mac', 'mandatory-access'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // DAC Ownership - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In Discretionary Access Control, who determines access permissions?',
                'options' => [
                    'System administrator only',
                    'Resource owner',
                    'Security policy only',
                    'Random assignment',
                ],
                'correct_options' => ['Resource owner'],
                'justifications' => [
                    'Incorrect. Owners have discretion in DAC.',
                    'Correct! DAC allows resource owners to determine who can access their resources.',
                    'Incorrect. Owners have discretion beyond policy.',
                    'Incorrect. Access is deliberately assigned.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['DAC', 'Discretionary Access', 'Owner Control'],
                    'tags' => ['dac', 'discretionary-access'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // ABAC Flexibility - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'What makes Attribute-Based Access Control more flexible than RBAC?',
                'options' => [
                    'Faster processing',
                    'Dynamic policies based on multiple attributes',
                    'Simpler to implement',
                    'Requires fewer rules',
                ],
                'correct_options' => ['Dynamic policies based on multiple attributes'],
                'justifications' => [
                    'Incorrect. ABAC may be slower due to complexity.',
                    'Correct! ABAC evaluates multiple attributes dynamically for fine-grained control.',
                    'Incorrect. ABAC is more complex.',
                    'Incorrect. ABAC often requires more rules.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['ABAC', 'Attribute-Based', 'Dynamic Policies'],
                    'tags' => ['abac', 'attribute-based'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk-Based Decisions - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does risk-based access control make authorization decisions?',
                'options' => [
                    'Fixed rules only',
                    'Evaluates risk score before granting access',
                    'Always denies access',
                    'Random decisions',
                ],
                'correct_options' => ['Evaluates risk score before granting access'],
                'justifications' => [
                    'Incorrect. Risk-based is dynamic.',
                    'Correct! Risk-based access control calculates risk scores to make access decisions.',
                    'Incorrect. Grants access when risk is acceptable.',
                    'Incorrect. Decisions based on risk calculation.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Risk-Based Access', 'Dynamic Authorization', 'Risk Scoring'],
                    'tags' => ['risk-based', 'dynamic-auth'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // RBAC Implementation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A hospital needs to implement access control where nurses can view but not modify patient records. Which model is most appropriate?',
                'options' => [
                    'DAC - let patients control access',
                    'RBAC - create nurse role with read permissions',
                    'No access control needed',
                    'Give everyone full access',
                ],
                'correct_options' => ['RBAC - create nurse role with read permissions'],
                'justifications' => [
                    'Incorrect. Patients shouldn\'t manage clinical access.',
                    'Correct! RBAC allows creating a nurse role with specific read-only permissions.',
                    'Incorrect. Healthcare requires strict access control.',
                    'Incorrect. Violates patient privacy.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['RBAC Implementation', 'Healthcare Access', 'Role Design'],
                    'tags' => ['rbac-implementation', 'healthcare'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Rule-Based Processing - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A system needs to restrict access during non-business hours. Which access control type handles this best?',
                'options' => [
                    'Role-based only',
                    'Rule-based access control',
                    'Discretionary access',
                    'No control possible',
                ],
                'correct_options' => ['Rule-based access control'],
                'justifications' => [
                    'Incorrect. Roles don\'t handle time conditions.',
                    'Correct! Rule-based access control can enforce time-based access restrictions.',
                    'Incorrect. DAC doesn\'t enforce time rules.',
                    'Incorrect. Time-based control is possible.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Rule-Based', 'Time Restrictions', 'Conditional Access'],
                    'tags' => ['rule-based', 'time-based-access'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // MAC Implementation - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A military system classifies documents as TOP SECRET, SECRET, and UNCLASSIFIED. Which access control model should be used?',
                'options' => [
                    'RBAC for flexibility',
                    'MAC with security labels',
                    'DAC for user control',
                    'No access control',
                ],
                'correct_options' => ['MAC with security labels'],
                'justifications' => [
                    'Incorrect. RBAC doesn\'t enforce classification levels.',
                    'Correct! MAC enforces access based on classification labels and clearance levels.',
                    'Incorrect. Users shouldn\'t control classified access.',
                    'Incorrect. Classification requires strict control.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['MAC Implementation', 'Security Labels', 'Classification'],
                    'tags' => ['mac-implementation', 'classification'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // ABAC Policy Design - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'An organization wants access control based on user department, location, and time. Which model provides this?',
                'options' => [
                    'Simple RBAC',
                    'ABAC with attribute policies',
                    'Basic DAC',
                    'MAC only',
                ],
                'correct_options' => ['ABAC with attribute policies'],
                'justifications' => [
                    'Incorrect. RBAC handles roles, not multiple attributes.',
                    'Correct! ABAC can evaluate multiple attributes like department, location, and time.',
                    'Incorrect. DAC doesn\'t handle complex attributes.',
                    'Incorrect. MAC uses labels, not varied attributes.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['ABAC Design', 'Multi-Attribute', 'Policy Creation'],
                    'tags' => ['abac-design', 'multi-attribute'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authorization Granularity - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why might an organization choose ABAC over RBAC?',
                'options' => [
                    'ABAC is always simpler',
                    'Need for fine-grained, context-aware access control',
                    'ABAC is cheaper',
                    'RBAC is deprecated',
                ],
                'correct_options' => ['Need for fine-grained, context-aware access control'],
                'justifications' => [
                    'Incorrect. ABAC is more complex.',
                    'Correct! ABAC provides more granular control based on multiple contextual attributes.',
                    'Incorrect. ABAC typically costs more to implement.',
                    'Incorrect. RBAC is still widely used.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['ABAC vs RBAC', 'Granularity', 'Context-Aware'],
                    'tags' => ['abac-vs-rbac', 'granular-access'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy Conflicts - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'When RBAC role assignments conflict with ABAC attribute policies, how should the system respond?',
                'options' => [
                    'Always allow access',
                    'Apply principle of least privilege',
                    'Ignore conflicts',
                    'System crash',
                ],
                'correct_options' => ['Apply principle of least privilege'],
                'justifications' => [
                    'Incorrect. Could violate security.',
                    'Correct! When policies conflict, the most restrictive should apply.',
                    'Incorrect. Conflicts must be resolved.',
                    'Incorrect. System must handle gracefully.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Policy Conflicts', 'Least Privilege', 'Conflict Resolution'],
                    'tags' => ['policy-conflicts', 'least-privilege'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Dynamic Authorization - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do dynamic authorization systems differ from static ones?',
                'options' => [
                    'They never change',
                    'Evaluate conditions at access time',
                    'Only work offline',
                    'Require manual updates',
                ],
                'correct_options' => ['Evaluate conditions at access time'],
                'justifications' => [
                    'Incorrect. Dynamic means changing.',
                    'Correct! Dynamic authorization evaluates current conditions when access is requested.',
                    'Incorrect. Typically require online evaluation.',
                    'Incorrect. Updates are automatic based on conditions.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Dynamic Authorization', 'Real-time Evaluation', 'Static vs Dynamic'],
                    'tags' => ['dynamic-auth', 'real-time'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Risk Score Calculation - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What factors should influence risk scores in risk-based authorization?',
                'options' => [
                    'User\'s favorite color',
                    'Resource sensitivity, user behavior, and context',
                    'Time of year only',
                    'Random values',
                ],
                'correct_options' => ['Resource sensitivity, user behavior, and context'],
                'justifications' => [
                    'Incorrect. Not relevant to risk.',
                    'Correct! Risk scores should consider data sensitivity, user patterns, and access context.',
                    'Incorrect. Too limited for risk assessment.',
                    'Incorrect. Risk calculation must be deterministic.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Risk Scoring', 'Risk Factors', 'Context Analysis'],
                    'tags' => ['risk-scoring', 'risk-factors'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authorization Performance - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can complex ABAC policies impact system performance?',
                'options' => [
                    'No impact ever',
                    'Increased latency due to attribute evaluation',
                    'Always improves speed',
                    'Only affects storage',
                ],
                'correct_options' => ['Increased latency due to attribute evaluation'],
                'justifications' => [
                    'Incorrect. Complex policies have performance cost.',
                    'Correct! ABAC requires evaluating multiple attributes which can increase decision time.',
                    'Incorrect. Complexity typically slows systems.',
                    'Incorrect. Affects processing time primarily.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['ABAC Performance', 'Policy Complexity', 'Latency'],
                    'tags' => ['abac-performance', 'policy-latency'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Hybrid Access Control - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'When should organizations implement hybrid access control models?',
                'options' => [
                    'Never mix models',
                    'When single models don\'t meet all requirements',
                    'Always use all models',
                    'Only for small systems',
                ],
                'correct_options' => ['When single models don\'t meet all requirements'],
                'justifications' => [
                    'Incorrect. Hybrid approaches can be beneficial.',
                    'Correct! Hybrid models combine strengths of different approaches for complex requirements.',
                    'Incorrect. Use only what\'s needed.',
                    'Incorrect. Often needed for large, complex systems.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Hybrid Models', 'Model Combination', 'Complex Requirements'],
                    'tags' => ['hybrid-access', 'model-combination'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy-Based Authorization Engine - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an authorization engine for a multi-tenant SaaS platform. What is the most critical architectural decision?',
                'options' => [
                    'Hardcode all permissions',
                    'Policy decision point with tenant isolation',
                    'Single shared permission set',
                    'No authorization needed',
                ],
                'correct_options' => ['Policy decision point with tenant isolation'],
                'justifications' => [
                    'Incorrect. Inflexible and unmaintainable.',
                    'Correct! PDP must evaluate policies while maintaining strict tenant isolation.',
                    'Incorrect. Tenants need separate permissions.',
                    'Incorrect. Multi-tenant requires authorization.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['PDP', 'Multi-tenant', 'Authorization Architecture'],
                    'tags' => ['pdp', 'multi-tenant'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Capability-Based Security - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'In capability-based security, what does a capability represent?',
                'options' => [
                    'User skill level',
                    'Unforgeable reference with access rights',
                    'System performance',
                    'Network bandwidth',
                ],
                'correct_options' => ['Unforgeable reference with access rights'],
                'justifications' => [
                    'Incorrect. Not about user skills.',
                    'Correct! A capability is an unforgeable token granting specific access rights.',
                    'Incorrect. Not performance related.',
                    'Incorrect. Not network related.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Capability-Based', 'Access Tokens', 'Unforgeable Reference'],
                    'tags' => ['capability-based', 'access-tokens'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authorization Caching - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the main risk of caching authorization decisions?',
                'options' => [
                    'Faster response times',
                    'Stale permissions after revocation',
                    'Reduced server load',
                    'Better user experience',
                ],
                'correct_options' => ['Stale permissions after revocation'],
                'justifications' => [
                    'Incorrect. Speed is a benefit, not risk.',
                    'Correct! Cached decisions may not reflect recent permission changes or revocations.',
                    'Incorrect. Load reduction is a benefit.',
                    'Incorrect. UX improvement is a benefit.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Authorization Caching', 'Cache Invalidation', 'Stale Permissions'],
                    'tags' => ['auth-caching', 'stale-permissions'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy Language - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What advantage does using a policy language like XACML provide?',
                'options' => [
                    'Faster execution always',
                    'Standardized, portable policy definitions',
                    'Simpler than code',
                    'No advantages',
                ],
                'correct_options' => ['Standardized, portable policy definitions'],
                'justifications' => [
                    'Incorrect. May be slower than hardcoded.',
                    'Correct! Policy languages provide standard, portable ways to express complex policies.',
                    'Incorrect. Can be complex to learn.',
                    'Incorrect. Significant advantages exist.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['XACML', 'Policy Languages', 'Standardization'],
                    'tags' => ['xacml', 'policy-language'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Delegation of Authority - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How should authorization systems handle delegation of access rights?',
                'options' => [
                    'Never allow delegation',
                    'Track delegation chain with constraints',
                    'Unlimited delegation allowed',
                    'Random delegation',
                ],
                'correct_options' => ['Track delegation chain with constraints'],
                'justifications' => [
                    'Incorrect. Delegation often necessary.',
                    'Correct! Delegation must be tracked and constrained to prevent privilege escalation.',
                    'Incorrect. Creates security risks.',
                    'Incorrect. Must be controlled.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Delegation', 'Authority Chain', 'Privilege Control'],
                    'tags' => ['delegation', 'authority-chain'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Contextual Authorization - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'A financial system needs to allow transfers only during business hours from corporate network. Which approach works best?',
                'options' => [
                    'Static RBAC rules',
                    'Context-aware authorization policies',
                    'No restrictions',
                    'Manual approval always',
                ],
                'correct_options' => ['Context-aware authorization policies'],
                'justifications' => [
                    'Incorrect. RBAC doesn\'t handle context well.',
                    'Correct! Context-aware policies can enforce time and location restrictions dynamically.',
                    'Incorrect. Financial systems need controls.',
                    'Incorrect. Automation more efficient.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Contextual Auth', 'Time-Location', 'Financial Controls'],
                    'tags' => ['contextual-auth', 'financial-controls'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authorization Audit - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What information should authorization audit logs contain?',
                'options' => [
                    'User passwords',
                    'Decision details: who, what, when, why, result',
                    'System performance only',
                    'Nothing - no logs needed',
                ],
                'correct_options' => ['Decision details: who, what, when, why, result'],
                'justifications' => [
                    'Incorrect. Never log passwords.',
                    'Correct! Audit logs must capture complete decision context for compliance and forensics.',
                    'Incorrect. Security events more important.',
                    'Incorrect. Audit logs are essential.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Authorization Audit', 'Audit Logs', 'Compliance'],
                    'tags' => ['auth-audit', 'compliance-logs'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Separation of Duties - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'How can authorization systems enforce separation of duties?',
                'options' => [
                    'Allow users all permissions',
                    'Implement mutually exclusive role constraints',
                    'Trust users to separate duties',
                    'No enforcement possible',
                ],
                'correct_options' => ['Implement mutually exclusive role constraints'],
                'justifications' => [
                    'Incorrect. Violates SoD principle.',
                    'Correct! Systems can prevent users from having conflicting roles that violate SoD.',
                    'Incorrect. Technical enforcement needed.',
                    'Incorrect. Technical enforcement is possible.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Separation of Duties', 'Role Constraints', 'SoD Enforcement'],
                    'tags' => ['sod', 'role-constraints'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Dynamic Privilege Elevation - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What security controls should surround dynamic privilege elevation?',
                'options' => [
                    'None needed',
                    'MFA, logging, time limits, and approval workflow',
                    'Password only',
                    'Permanent elevation',
                ],
                'correct_options' => ['MFA, logging, time limits, and approval workflow'],
                'justifications' => [
                    'Incorrect. Elevation is high risk.',
                    'Correct! Privilege elevation needs strong authentication, audit trail, and constraints.',
                    'Incorrect. Insufficient for privilege elevation.',
                    'Incorrect. Violates least privilege.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Privilege Elevation', 'Dynamic Privileges', 'Elevation Controls'],
                    'tags' => ['privilege-elevation', 'dynamic-privileges'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Distributed Authorization - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design authorization for a globally distributed system with local regulations. What architecture ensures compliance?',
                'options' => [
                    'Single global policy',
                    'Hierarchical policies with regional overrides',
                    'No authorization',
                    'Country-specific systems',
                ],
                'correct_options' => ['Hierarchical policies with regional overrides'],
                'justifications' => [
                    'Incorrect. Can\'t handle regional laws.',
                    'Correct! Hierarchical policies allow global standards with regional compliance overrides.',
                    'Incorrect. Authorization required.',
                    'Incorrect. Creates silos and complexity.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Distributed Auth', 'Regional Compliance', 'Hierarchical Policies'],
                    'tags' => ['distributed-auth', 'regional-compliance'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Additional questions to reach 100 total...

            // Basic Permissions - Easy (Bloom 1)
            [
                'type_id' => $mcqType->id,
                'content' => 'What does the "write" permission typically allow?',
                'options' => [
                    'Only viewing data',
                    'Modifying or creating data',
                    'Deleting data only',
                    'No access',
                ],
                'correct_options' => ['Modifying or creating data'],
                'justifications' => [
                    'Incorrect. That\'s read permission.',
                    'Correct! Write permission allows data modification and creation.',
                    'Incorrect. Delete is separate permission.',
                    'Incorrect. Write grants access.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 1, // Remember
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Permissions', 'Write Access', 'Basic Rights'],
                    'tags' => ['permissions', 'write-access'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Access Control Matrix - Easy (Bloom 2)
            [
                'type_id' => $mcqType->id,
                'content' => 'In an access control matrix, what do rows and columns represent?',
                'options' => [
                    'Time and date',
                    'Subjects and objects',
                    'Colors and shapes',
                    'Networks and servers',
                ],
                'correct_options' => ['Subjects and objects'],
                'justifications' => [
                    'Incorrect. Not time-based.',
                    'Correct! Rows represent subjects (users) and columns represent objects (resources).',
                    'Incorrect. Not visual attributes.',
                    'Incorrect. More abstract than infrastructure.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Access Matrix', 'Subjects Objects', 'Matrix Model'],
                    'tags' => ['access-matrix', 'subjects-objects'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Default Deny - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is "default deny" considered a security best practice for authorization?',
                'options' => [
                    'It\'s faster',
                    'Prevents access unless explicitly granted',
                    'Easier to implement',
                    'Users prefer it',
                ],
                'correct_options' => ['Prevents access unless explicitly granted'],
                'justifications' => [
                    'Incorrect. May be slower to configure.',
                    'Correct! Default deny ensures only explicitly authorized access is allowed.',
                    'Incorrect. Requires more configuration.',
                    'Incorrect. Users prefer open access.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Default Deny', 'Security Defaults', 'Explicit Grant'],
                    'tags' => ['default-deny', 'security-defaults'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Role Hierarchies - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How do role hierarchies simplify RBAC management?',
                'options' => [
                    'They don\'t help',
                    'Enable permission inheritance',
                    'Make systems slower',
                    'Increase complexity',
                ],
                'correct_options' => ['Enable permission inheritance'],
                'justifications' => [
                    'Incorrect. Hierarchies reduce management.',
                    'Correct! Role hierarchies allow child roles to inherit parent permissions.',
                    'Incorrect. Performance impact minimal.',
                    'Incorrect. Reduces complexity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Role Hierarchies', 'Permission Inheritance', 'RBAC Management'],
                    'tags' => ['role-hierarchies', 'inheritance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Policy Evaluation Order - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'Why is policy evaluation order critical in authorization systems?',
                'options' => [
                    'For aesthetic reasons',
                    'Can change final access decision',
                    'Makes no difference',
                    'Only for documentation',
                ],
                'correct_options' => ['Can change final access decision'],
                'justifications' => [
                    'Incorrect. Not about appearance.',
                    'Correct! Policy order affects which rules apply first and can change outcomes.',
                    'Incorrect. Order significantly matters.',
                    'Incorrect. Affects actual decisions.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Policy Order', 'Evaluation Sequence', 'Decision Logic'],
                    'tags' => ['policy-order', 'evaluation-sequence'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Negative Permissions - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'When should negative permissions (explicit denials) be used?',
                'options' => [
                    'Never use them',
                    'To override inherited permissions',
                    'As the primary method',
                    'Randomly',
                ],
                'correct_options' => ['To override inherited permissions'],
                'justifications' => [
                    'Incorrect. Sometimes necessary.',
                    'Correct! Negative permissions explicitly deny access that might be inherited.',
                    'Incorrect. Positive permissions preferred.',
                    'Incorrect. Must be deliberate.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Negative Permissions', 'Explicit Deny', 'Override Rules'],
                    'tags' => ['negative-permissions', 'explicit-deny'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Authorization Tokens - Medium (Bloom 3)
            [
                'type_id' => $mcqType->id,
                'content' => 'What information should authorization tokens contain?',
                'options' => [
                    'User passwords',
                    'Permissions and expiration',
                    'Personal photos',
                    'System passwords',
                ],
                'correct_options' => ['Permissions and expiration'],
                'justifications' => [
                    'Incorrect. Never include passwords.',
                    'Correct! Tokens should contain granted permissions and validity period.',
                    'Incorrect. Not relevant to authorization.',
                    'Incorrect. No passwords in tokens.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Auth Tokens', 'Token Content', 'Permission Tokens'],
                    'tags' => ['auth-tokens', 'token-content'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cross-Domain Authorization - Hard (Bloom 5)
            [
                'type_id' => $mcqType->id,
                'content' => 'What is the main challenge in cross-domain authorization?',
                'options' => [
                    'Network speed',
                    'Policy translation and trust',
                    'User training',
                    'Database size',
                ],
                'correct_options' => ['Policy translation and trust'],
                'justifications' => [
                    'Incorrect. Technical but not primary.',
                    'Correct! Different domains may have incompatible policies and trust models.',
                    'Incorrect. Technical challenge.',
                    'Incorrect. Not the main issue.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Cross-Domain', 'Policy Translation', 'Trust Models'],
                    'tags' => ['cross-domain', 'policy-translation'],
                    'estimated_time' => 120,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Just-In-Time Access - Medium (Bloom 4)
            [
                'type_id' => $mcqType->id,
                'content' => 'How does just-in-time (JIT) access improve security?',
                'options' => [
                    'Permanent access is better',
                    'Reduces exposure window',
                    'Slows down work',
                    'No security benefit',
                ],
                'correct_options' => ['Reduces exposure window'],
                'justifications' => [
                    'Incorrect. Standing access is riskier.',
                    'Correct! JIT access grants permissions only when needed, reducing attack window.',
                    'Incorrect. Automation can be fast.',
                    'Incorrect. Significant security benefit.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['JIT Access', 'Temporal Access', 'Exposure Window'],
                    'tags' => ['jit-access', 'temporal-access'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Graph-Based Authorization - Very Hard (Bloom 6)
            [
                'type_id' => $mcqType->id,
                'content' => 'Design an authorization system for a social network with complex relationships. Which approach handles this best?',
                'options' => [
                    'Simple RBAC',
                    'Graph-based authorization with relationship traversal',
                    'No authorization needed',
                    'Fixed permission lists',
                ],
                'correct_options' => ['Graph-based authorization with relationship traversal'],
                'justifications' => [
                    'Incorrect. Can\'t handle dynamic relationships.',
                    'Correct! Graph-based auth can traverse relationships to determine permissions dynamically.',
                    'Incorrect. Privacy requires authorization.',
                    'Incorrect. Too rigid for social networks.',
                ],
                'difficulty_id' => 5, // Very Hard
                'bloom_id' => 6, // Create
                'topic_code' => 'Access Control Models Enforcement',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Graph Authorization', 'Relationship-Based', 'Social Networks'],
                    'tags' => ['graph-auth', 'relationship-based'],
                    'estimated_time' => 150,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Shuffle questions while maintaining difficulty distribution
        $difficultyGroups = [];
        foreach ($questions as $question) {
            $difficultyGroups[$question['difficulty_id']][] = $question;
        }

        $finalQuestions = [];
        $distributions = [
            1 => 5,   // Very Easy (5%)
            2 => 20,  // Easy (20%)
            3 => 45,  // Medium (45%)
            4 => 25,  // Hard (25%)
            5 => 5,    // Very Hard (5%)
        ];

        foreach ($distributions as $difficulty => $count) {
            if (isset($difficultyGroups[$difficulty])) {
                shuffle($difficultyGroups[$difficulty]);
                $finalQuestions = array_merge(
                    $finalQuestions,
                    array_slice($difficultyGroups[$difficulty], 0, $count)
                );
            }
        }

        // Insert questions
        foreach ($finalQuestions as $index => $questionData) {
            // Get topic ID
            $lessonCode = 'authorization-mechanisms'; // D5L5
            $topicId = DB::table('topics')
                ->where('code', $questionData['topic_code'])
                ->whereHas('lesson', function ($query) use ($lessonCode) {
                    $query->where('code', $lessonCode);
                })
                ->value('id');

            if (! $topicId) {
                $this->command->warn("Topic not found: {$questionData['topic_code']} in lesson {$lessonCode}");

                continue;
            }

            unset($questionData['topic_code']);

            try {
                // Create question
                $question = Question::create(array_merge($questionData, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));

                // Attach to topic
                DB::table('question_topic')->insert([
                    'question_id' => $question->id,
                    'topic_id' => $topicId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if (($index + 1) % 10 === 0) {
                    $this->command->info('  Processed '.($index + 1).' questions...');
                }
            } catch (\Exception $e) {
                $this->command->error('Failed to create question: '.$e->getMessage());
                $this->command->warn('Question content: '.$questionData['content']);
            }
        }

        $this->command->info('✅ Successfully seeded '.count($finalQuestions).' D5L5 Authorization Mechanisms questions');
    }
}
