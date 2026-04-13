<?php

namespace Database\Seeders\Questions\D5_IdentityAccessManagement;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Seeder;

class D5L5_AuthorizationDraftQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding D5L5 Authorization Draft Questions...');

        // Get required IDs with error handling
        $mcqType = QuestionType::where('code', 'MCQ')->first();
        if (! $mcqType) {
            $this->command->error('MCQ question type not found. Please run QuestionTypeSeeder first.');

            return;
        }

        $questions = [
            // Modern Authorization Models (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Attribute-Based Access Control (ABAC) makes decisions based on:',
                'options' => [
                    'User roles only',
                    'Multiple attributes of subject, resource, and environment',
                    'Time of day only',
                    'Network location only',
                ],
                'correct_options' => ['Multiple attributes of subject, resource, and environment'],
                'justifications' => [
                    'Incorrect. ABAC goes beyond roles.',
                    'Correct! ABAC evaluates user attributes, resource attributes, and environmental context.',
                    'Incorrect. Time is just one possible attribute.',
                    'Incorrect. Location is just one attribute.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'ABAC',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['ABAC', 'Attribute-Based Access'],
                    'tags' => ['abac', 'attributes'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Policy-Based Access Control (PBAC) centralizes:',
                'options' => [
                    'User passwords',
                    'Authorization logic in policy engines',
                    'Network configurations',
                    'Application code',
                ],
                'correct_options' => ['Authorization logic in policy engines'],
                'justifications' => [
                    'Incorrect. PBAC manages policies, not passwords.',
                    'Correct! PBAC externalizes authorization decisions to centralized policy engines.',
                    'Incorrect. Not related to networking.',
                    'Incorrect. Separates policy from code.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'PBAC',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['PBAC', 'Policy Engines', 'OPA'],
                    'tags' => ['pbac', 'policy-based'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Relationship-Based Access Control (ReBAC) is ideal for:',
                'options' => [
                    'Simple file systems',
                    'Social networks and collaborative platforms',
                    'Single-user systems',
                    'Static websites',
                ],
                'correct_options' => ['Social networks and collaborative platforms'],
                'justifications' => [
                    'Incorrect. ReBAC is complex for simple systems.',
                    'Correct! ReBAC models access based on relationships between users and resources.',
                    'Incorrect. No relationships in single-user.',
                    'Incorrect. Static sites don\'t need complex auth.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'ReBAC',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['ReBAC', 'Graph-Based Access', 'Zanzibar'],
                    'tags' => ['rebac', 'relationship-based'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Dynamic authorization evaluates permissions:',
                'options' => [
                    'Once at login',
                    'At the time of access request',
                    'Weekly',
                    'Never',
                ],
                'correct_options' => ['At the time of access request'],
                'justifications' => [
                    'Incorrect. Dynamic means real-time evaluation.',
                    'Correct! Dynamic authorization makes decisions based on current context at access time.',
                    'Incorrect. Too infrequent for dynamic.',
                    'Incorrect. Authorization is required.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Dynamic Authorization',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Dynamic Authorization', 'Real-Time Access'],
                    'tags' => ['dynamic-auth', 'real-time'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Fine-grained authorization controls access at the level of:',
                'options' => [
                    'Entire applications only',
                    'Individual data fields and actions',
                    'Networks only',
                    'Countries only',
                ],
                'correct_options' => ['Individual data fields and actions'],
                'justifications' => [
                    'Incorrect. That\'s coarse-grained.',
                    'Correct! Fine-grained authorization can control access to specific fields, rows, or operations.',
                    'Incorrect. Too high-level.',
                    'Incorrect. Geographic is just one dimension.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Fine-Grained Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Fine-Grained Authorization', 'Field-Level Security'],
                    'tags' => ['fine-grained', 'granular'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Contextual authorization considers:',
                'options' => [
                    'User identity only',
                    'Environmental factors like location, time, and device',
                    'Application name only',
                    'Password strength',
                ],
                'correct_options' => ['Environmental factors like location, time, and device'],
                'justifications' => [
                    'Incorrect. Context goes beyond identity.',
                    'Correct! Contextual auth evaluates environmental conditions when making access decisions.',
                    'Incorrect. Application is just one factor.',
                    'Incorrect. Not related to authorization context.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Contextual Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Contextual Authorization', 'Environmental Factors'],
                    'tags' => ['contextual', 'environmental'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Externalized authorization provides:',
                'options' => [
                    'Hard-coded permissions in applications',
                    'Centralized policy management across applications',
                    'No authorization',
                    'Slower performance only',
                ],
                'correct_options' => ['Centralized policy management across applications'],
                'justifications' => [
                    'Incorrect. Externalization removes hard-coding.',
                    'Correct! Externalized auth centralizes policies outside applications for consistency.',
                    'Incorrect. Still provides authorization.',
                    'Incorrect. Can improve performance with caching.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Externalized Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Externalized Authorization', 'Policy Decision Points'],
                    'tags' => ['externalized', 'centralized'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Graph-based authorization models excel at:',
                'options' => [
                    'Simple yes/no decisions',
                    'Complex relationship hierarchies and inheritance',
                    'Password management',
                    'Network routing',
                ],
                'correct_options' => ['Complex relationship hierarchies and inheritance'],
                'justifications' => [
                    'Incorrect. Graphs handle complex relationships.',
                    'Correct! Graph models efficiently represent and query complex permission hierarchies.',
                    'Incorrect. Not related to passwords.',
                    'Incorrect. Authorization, not networking.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Graph Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Graph Authorization', 'Google Zanzibar'],
                    'tags' => ['graph-auth', 'zanzibar'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Delegated authorization allows:',
                'options' => [
                    'Permanent permission transfer',
                    'Temporary permission granting by resource owners',
                    'No authorization',
                    'Anonymous access',
                ],
                'correct_options' => ['Temporary permission granting by resource owners'],
                'justifications' => [
                    'Incorrect. Delegation is typically temporary.',
                    'Correct! Delegated auth lets users grant limited access to their resources to others.',
                    'Incorrect. Still requires authorization.',
                    'Incorrect. Delegation requires authentication.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Delegated Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Delegated Authorization', 'OAuth Scopes'],
                    'tags' => ['delegation', 'oauth'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Policy as Code in authorization enables:',
                'options' => [
                    'Manual policy updates only',
                    'Version control and automated testing of policies',
                    'Slower policy evaluation',
                    'Less security',
                ],
                'correct_options' => ['Version control and automated testing of policies'],
                'justifications' => [
                    'Incorrect. Enables automation.',
                    'Correct! Policy as Code allows policies to be managed like software with CI/CD.',
                    'Incorrect. Can improve performance.',
                    'Incorrect. Enhances security through testing.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Policy as Code',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Policy as Code', 'Open Policy Agent'],
                    'tags' => ['policy-code', 'opa'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Cloud and API Authorization (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'OAuth 2.0 scopes define:',
                'options' => [
                    'User passwords',
                    'Specific permissions granted to applications',
                    'Network ports',
                    'Database schemas',
                ],
                'correct_options' => ['Specific permissions granted to applications'],
                'justifications' => [
                    'Incorrect. OAuth avoids password sharing.',
                    'Correct! Scopes limit what actions an OAuth token can perform on resources.',
                    'Incorrect. Not related to networking.',
                    'Incorrect. Not related to database structure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'OAuth Scopes',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['OAuth 2.0', 'Authorization Scopes'],
                    'tags' => ['oauth', 'scopes'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'API gateway authorization provides:',
                'options' => [
                    'Database access only',
                    'Centralized access control for microservices',
                    'File system permissions',
                    'Desktop application control',
                ],
                'correct_options' => ['Centralized access control for microservices'],
                'justifications' => [
                    'Incorrect. API gateways handle API access.',
                    'Correct! API gateways enforce authorization policies before requests reach microservices.',
                    'Incorrect. Not related to file systems.',
                    'Incorrect. For API/microservice access.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'API Gateway Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['API Gateway', 'Microservice Security'],
                    'tags' => ['api-gateway', 'microservices'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cloud IAM policies use the principle of:',
                'options' => [
                    'Allow by default',
                    'Explicit allow with implicit deny',
                    'No access control',
                    'Permanent access',
                ],
                'correct_options' => ['Explicit allow with implicit deny'],
                'justifications' => [
                    'Incorrect. Cloud IAM denies by default.',
                    'Correct! Cloud IAM requires explicit allow statements; everything else is denied.',
                    'Incorrect. Strong access control required.',
                    'Incorrect. Access can be temporary.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Cloud IAM',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Cloud IAM', 'Policy Evaluation'],
                    'tags' => ['cloud-iam', 'policies'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Resource-based policies differ from identity-based policies by:',
                'options' => [
                    'No difference',
                    'Being attached to resources rather than identities',
                    'Requiring passwords',
                    'Being less secure',
                ],
                'correct_options' => ['Being attached to resources rather than identities'],
                'justifications' => [
                    'Incorrect. Significant differences exist.',
                    'Correct! Resource policies are attached to resources and can grant cross-account access.',
                    'Incorrect. Both use policy-based access.',
                    'Incorrect. Both can be equally secure.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Resource Policies',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Resource-Based Policies', 'Cross-Account Access'],
                    'tags' => ['resource-policies', 'cross-account'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Service-to-service authorization in microservices uses:',
                'options' => [
                    'User passwords',
                    'Service accounts and mutual TLS',
                    'No authentication',
                    'Shared secrets only',
                ],
                'correct_options' => ['Service accounts and mutual TLS'],
                'justifications' => [
                    'Incorrect. Services don\'t use user passwords.',
                    'Correct! Microservices authenticate using service accounts and mTLS for secure communication.',
                    'Incorrect. Authentication required between services.',
                    'Incorrect. mTLS provides better security.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Service Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Service-to-Service Auth', 'mTLS'],
                    'tags' => ['service-auth', 'mtls'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'JWT authorization checks should verify:',
                'options' => [
                    'Token format only',
                    'Signature, expiration, issuer, and claims',
                    'Token length',
                    'Color coding',
                ],
                'correct_options' => ['Signature, expiration, issuer, and claims'],
                'justifications' => [
                    'Incorrect. Must verify multiple aspects.',
                    'Correct! JWT validation must check signature validity, expiration time, trusted issuer, and required claims.',
                    'Incorrect. Length not a security feature.',
                    'Incorrect. No color coding in JWTs.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'JWT Authorization',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['JWT', 'Token Validation'],
                    'tags' => ['jwt', 'token-validation'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'API rate limiting serves as:',
                'options' => [
                    'Authentication mechanism',
                    'Authorization control for resource consumption',
                    'Encryption method',
                    'Backup system',
                ],
                'correct_options' => ['Authorization control for resource consumption'],
                'justifications' => [
                    'Incorrect. Rate limiting is post-authentication.',
                    'Correct! Rate limiting authorizes how much of a resource an identity can consume.',
                    'Incorrect. Not related to encryption.',
                    'Incorrect. Not a backup mechanism.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Rate Limiting',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['API Rate Limiting', 'Resource Control'],
                    'tags' => ['rate-limiting', 'resource-control'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Cross-origin resource sharing (CORS) controls:',
                'options' => [
                    'Server performance',
                    'Which domains can access resources',
                    'Database connections',
                    'File permissions',
                ],
                'correct_options' => ['Which domains can access resources'],
                'justifications' => [
                    'Incorrect. CORS is about access control.',
                    'Correct! CORS policies authorize which origins can make cross-domain requests.',
                    'Incorrect. Not related to databases.',
                    'Incorrect. CORS is for web resources.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'CORS',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['CORS', 'Cross-Origin Security'],
                    'tags' => ['cors', 'cross-origin'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Temporal authorization grants access:',
                'options' => [
                    'Forever',
                    'For specified time windows or durations',
                    'Never',
                    'Randomly',
                ],
                'correct_options' => ['For specified time windows or durations'],
                'justifications' => [
                    'Incorrect. Temporal means time-limited.',
                    'Correct! Temporal authorization restricts access to specific time periods or durations.',
                    'Incorrect. Does grant access.',
                    'Incorrect. Based on time, not random.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Temporal Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Temporal Authorization', 'Time-Based Access'],
                    'tags' => ['temporal', 'time-based'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Policy information points (PIPs) in authorization provide:',
                'options' => [
                    'Authentication services',
                    'Additional attributes for policy decisions',
                    'Network routing',
                    'Data storage',
                ],
                'correct_options' => ['Additional attributes for policy decisions'],
                'justifications' => [
                    'Incorrect. PIPs support authorization, not authentication.',
                    'Correct! PIPs supply attributes like user roles, resource metadata for policy evaluation.',
                    'Incorrect. Not related to networking.',
                    'Incorrect. PIPs provide data, not store it.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'PIP',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Policy Information Point', 'XACML'],
                    'tags' => ['pip', 'policy-architecture'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            // Advanced Authorization Concepts (10 questions)
            [
                'type_id' => $mcqType->id,
                'content' => 'Break-glass authorization allows:',
                'options' => [
                    'Normal access only',
                    'Emergency override with full audit trail',
                    'Anonymous access',
                    'Permanent elevated privileges',
                ],
                'correct_options' => ['Emergency override with full audit trail'],
                'justifications' => [
                    'Incorrect. Break-glass is for emergencies.',
                    'Correct! Break-glass provides emergency access override with comprehensive auditing.',
                    'Incorrect. Still requires authentication.',
                    'Incorrect. Temporary for emergencies only.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Break-Glass',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Break-Glass Access', 'Emergency Override'],
                    'tags' => ['break-glass', 'emergency'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Separation of duties in authorization prevents:',
                'options' => [
                    'All access',
                    'Single person from completing critical transactions alone',
                    'Authentication',
                    'Logging',
                ],
                'correct_options' => ['Single person from completing critical transactions alone'],
                'justifications' => [
                    'Incorrect. SoD controls access, not prevents it.',
                    'Correct! SoD requires multiple people to complete sensitive operations, preventing fraud.',
                    'Incorrect. Authentication still required.',
                    'Incorrect. Logging is important for SoD.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 2, // Understand
                'topic_code' => 'Separation of Duties',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['SoD', 'Segregation of Duties'],
                    'tags' => ['sod', 'segregation'],
                    'estimated_time' => 75,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Least privilege authorization ensures users have:',
                'options' => [
                    'Maximum possible access',
                    'Minimum access required for their role',
                    'No access',
                    'Admin access',
                ],
                'correct_options' => ['Minimum access required for their role'],
                'justifications' => [
                    'Incorrect. Opposite of least privilege.',
                    'Correct! Least privilege grants only the minimum permissions needed to perform job functions.',
                    'Incorrect. Users need some access.',
                    'Incorrect. Admin violates least privilege.',
                ],
                'difficulty_id' => 2, // Easy
                'bloom_id' => 2, // Understand
                'topic_code' => 'Least Privilege',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Least Privilege', 'Minimum Access'],
                    'tags' => ['least-privilege', 'minimal-access'],
                    'estimated_time' => 60,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Privacy-preserving authorization techniques include:',
                'options' => [
                    'Exposing all user data',
                    'Zero-knowledge proofs and homomorphic encryption',
                    'No authorization',
                    'Plain text policies',
                ],
                'correct_options' => ['Zero-knowledge proofs and homomorphic encryption'],
                'justifications' => [
                    'Incorrect. Privacy-preserving protects data.',
                    'Correct! These techniques allow authorization decisions without revealing sensitive data.',
                    'Incorrect. Still provides authorization.',
                    'Incorrect. Policies can expose information.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Privacy Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Privacy-Preserving Auth', 'ZKP'],
                    'tags' => ['privacy', 'zkp'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Authorization decision caching improves:',
                'options' => [
                    'Security only',
                    'Performance while maintaining consistency',
                    'Nothing',
                    'Complexity only',
                ],
                'correct_options' => ['Performance while maintaining consistency'],
                'justifications' => [
                    'Incorrect. Primary benefit is performance.',
                    'Correct! Caching reduces authorization latency but must handle cache invalidation properly.',
                    'Incorrect. Significant performance benefits.',
                    'Incorrect. Can reduce complexity.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Auth Caching',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Authorization Caching', 'Performance'],
                    'tags' => ['caching', 'performance'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Consent-based authorization is critical for:',
                'options' => [
                    'System performance',
                    'Privacy regulations compliance',
                    'Network speed',
                    'Color schemes',
                ],
                'correct_options' => ['Privacy regulations compliance'],
                'justifications' => [
                    'Incorrect. Not performance related.',
                    'Correct! Consent-based auth ensures users explicitly approve data access, required by GDPR/CCPA.',
                    'Incorrect. Not network related.',
                    'Incorrect. Not UI related.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 3, // Apply
                'topic_code' => 'Consent Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Consent Management', 'GDPR', 'Privacy'],
                    'tags' => ['consent', 'privacy'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Obligation-based authorization requires:',
                'options' => [
                    'No follow-up actions',
                    'Specific actions after granting access',
                    'Denial of all requests',
                    'User passwords',
                ],
                'correct_options' => ['Specific actions after granting access'],
                'justifications' => [
                    'Incorrect. Obligations require actions.',
                    'Correct! Obligations mandate actions like logging, notifications, or data masking after access.',
                    'Incorrect. Can grant access with obligations.',
                    'Incorrect. Not about authentication.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 3, // Apply
                'topic_code' => 'Obligation Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Obligation-Based Access', 'XACML Obligations'],
                    'tags' => ['obligations', 'post-auth'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Conflict resolution in authorization policies uses:',
                'options' => [
                    'Random selection',
                    'Precedence rules like deny-overrides',
                    'No resolution',
                    'User preference',
                ],
                'correct_options' => ['Precedence rules like deny-overrides'],
                'justifications' => [
                    'Incorrect. Must be deterministic.',
                    'Correct! Conflict resolution uses algorithms like deny-overrides or permit-overrides for consistency.',
                    'Incorrect. Conflicts must be resolved.',
                    'Incorrect. System rules, not user preference.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Conflict Resolution',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Policy Conflicts', 'Combining Algorithms'],
                    'tags' => ['conflicts', 'policy-combination'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Authorization analytics help identify:',
                'options' => [
                    'Network problems',
                    'Over-privileged accounts and access anomalies',
                    'Hardware failures',
                    'Software bugs',
                ],
                'correct_options' => ['Over-privileged accounts and access anomalies'],
                'justifications' => [
                    'Incorrect. Focus on access patterns.',
                    'Correct! Analytics identify excessive permissions and unusual access patterns for security.',
                    'Incorrect. Not hardware monitoring.',
                    'Incorrect. Not code analysis.',
                ],
                'difficulty_id' => 3, // Medium
                'bloom_id' => 4, // Analyze
                'topic_code' => 'Auth Analytics',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Authorization Analytics', 'Access Intelligence'],
                    'tags' => ['analytics', 'access-intelligence'],
                    'estimated_time' => 90,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],

            [
                'type_id' => $mcqType->id,
                'content' => 'Decentralized authorization using blockchain provides:',
                'options' => [
                    'Central control point',
                    'Immutable audit trail and distributed trust',
                    'Faster processing only',
                    'Anonymous access',
                ],
                'correct_options' => ['Immutable audit trail and distributed trust'],
                'justifications' => [
                    'Incorrect. Blockchain is decentralized.',
                    'Correct! Blockchain authorization provides tamper-proof logs and eliminates single trust points.',
                    'Incorrect. Often slower than centralized.',
                    'Incorrect. Blockchain can be transparent.',
                ],
                'difficulty_id' => 4, // Hard
                'bloom_id' => 5, // Evaluate
                'topic_code' => 'Blockchain Auth',
                'metadata' => json_encode([
                    'domain' => 'Identity and Access Management',
                    'lesson' => 'Authorization Mechanisms',
                    'references' => ['Blockchain Authorization', 'Distributed Ledger'],
                    'tags' => ['blockchain', 'decentralized'],
                    'estimated_time' => 105,
                    'real_world_relevance' => 'high',
                ]),
                'status' => 'draft',
            ],
        ];

        // Insert questions
        foreach ($questions as $questionData) {
            Question::create($questionData);
        }

        $this->command->info('Successfully seeded '.count($questions).' D5L5 Authorization draft questions');
    }
}
