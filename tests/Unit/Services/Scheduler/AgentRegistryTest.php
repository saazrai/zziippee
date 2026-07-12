<?php

use App\Enums\AgentStatus;
use App\Enums\AgentTaskStatus;
use App\Enums\AgentTaskType;
use App\Models\Agent;
use App\Models\AgentTask;
use App\Models\InventoryCourse;
use App\Models\Worksheet;
use App\Services\Scheduler\AgentRegistry;

test('register creates a new agent and returns plain token', function () {
    $registry = new AgentRegistry;

    $result = $registry->register('agent-alpha-01', ['generate', 'validate'], ['os' => 'linux']);

    expect($result)->toHaveKeys(['agent', 'token'])
        ->and(strlen($result['token']))->toBe(40)
        ->and($result['agent']->name)->toBe('agent-alpha-01')
        ->and($result['agent']->status)->toBe(AgentStatus::Online)
        ->and($result['agent']->capabilities)->toBe(['generate', 'validate'])
        ->and($result['agent']->metadata)->toBe(['os' => 'linux'])
        ->and($result['agent']->api_token_hash)->toBe(hash('sha256', $result['token']));
});

test('register throws and never overwrites an agent that already exists', function () {
    $registry = new AgentRegistry;
    $first = $registry->register('agent-alpha-01', ['generate']);

    expect(fn () => $registry->register('agent-alpha-01', ['generate', 'validate']))
        ->toThrow(RuntimeException::class, "Agent name 'agent-alpha-01' is already registered.");

    // The original agent and its token must be completely untouched.
    expect(Agent::count())->toBe(1)
        ->and($first['agent']->fresh()->api_token_hash)->toBe($first['agent']->api_token_hash)
        ->and($first['agent']->fresh()->capabilities)->toBe(['generate']);
});

test('rotateToken issues a new token for an existing agent without creating a duplicate', function () {
    $registry = new AgentRegistry;
    $first = $registry->register('agent-alpha-01', ['generate']);
    $firstToken = $first['token'];

    $second = $registry->rotateToken($first['agent'], ['generate', 'validate'], ['version' => '2.0']);

    expect($second['agent']->id)->toBe($first['agent']->id)
        ->and($second['token'])->not->toBe($firstToken)
        ->and($second['agent']->capabilities)->toBe(['generate', 'validate'])
        ->and(Agent::count())->toBe(1);
});

test('heartbeat updates last_seen_at status and optional capabilities', function () {
    $registry = new AgentRegistry;
    $reg = $registry->register('agent-beta-01', ['generate']);
    $agent = $reg['agent'];

    $updated = $registry->heartbeat($agent, AgentStatus::Busy, ['generate', 'regenerate']);

    expect($updated->status)->toBe(AgentStatus::Busy)
        ->and($updated->capabilities)->toBe(['generate', 'regenerate']);
});

test('markOfflineInactiveAgents transitions inactive agents offline', function () {
    $registry = new AgentRegistry;
    $reg1 = $registry->register('agent-old', ['generate']);
    $reg2 = $registry->register('agent-recent', ['generate']);

    $reg1['agent']->update(['last_seen_at' => now()->subMinutes(5)]);

    $count = $registry->markOfflineInactiveAgents(120);

    expect($count)->toBe(1)
        ->and($reg1['agent']->fresh()->status)->toBe(AgentStatus::Offline)
        ->and($reg2['agent']->fresh()->status)->toBe(AgentStatus::Online);
});

test('markOfflineInactiveAgents releases the offline agent\'s stuck tasks back to pending', function () {
    $registry = new AgentRegistry;
    $reg = $registry->register('agent-crashed', ['generate']);
    $agent = $reg['agent'];
    $agent->update(['last_seen_at' => now()->subMinutes(5)]);

    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create(['inventory_course_id' => $course->id]);

    $stuckTask = AgentTask::create([
        'agent_id' => $agent->id,
        'worksheet_id' => $worksheet->id,
        'type' => AgentTaskType::Generate,
        'status' => AgentTaskStatus::Running,
    ]);

    $registry->markOfflineInactiveAgents(120);

    expect($stuckTask->fresh()->status)->toBe(AgentTaskStatus::Pending)
        ->and($stuckTask->fresh()->agent_id)->toBeNull();
});

test('createPending creates an agent with Pending status and no token', function () {
    $registry = new AgentRegistry;

    $agent = $registry->createPending('agent-alpha-01');

    expect($agent->name)->toBe('agent-alpha-01')
        ->and($agent->status)->toBe(AgentStatus::Pending)
        ->and($agent->api_token_hash)->toBeNull();
});

test('createPending throws for a duplicate name', function () {
    $registry = new AgentRegistry;
    $registry->createPending('agent-alpha-01');

    expect(fn () => $registry->createPending('agent-alpha-01'))
        ->toThrow(RuntimeException::class, "Agent name 'agent-alpha-01' is already registered.");

    expect(Agent::count())->toBe(1);
});

test('a never-redeemed Pending agent is excluded from the stale-offline sweep', function () {
    $registry = new AgentRegistry;
    $registry->createPending('agent-never-enrolled');

    $count = $registry->markOfflineInactiveAgents(120);

    expect($count)->toBe(0)
        ->and(Agent::first()->status)->toBe(AgentStatus::Pending);
});

test('issueEnrollmentCode stores only the hash and returns the plaintext code once', function () {
    $registry = new AgentRegistry;
    $agent = $registry->createPending('agent-alpha-01');

    $code = $registry->issueEnrollmentCode($agent);

    [$id, $secret] = explode('|', $code, 2);

    expect($id)->toBe((string) $agent->id)
        ->and($agent->fresh()->enrollment_code_hash)->toBe(hash('sha256', $secret))
        ->and($agent->fresh()->enrollment_code_hash)->not->toBe($code)
        ->and($agent->fresh()->enrollment_code_created_at)->not->toBeNull();
});

test('redeemEnrollmentCode issues a bearer token and clears the code on valid redemption', function () {
    $registry = new AgentRegistry;
    $agent = $registry->createPending('agent-alpha-01');
    $code = $registry->issueEnrollmentCode($agent);

    $result = $registry->redeemEnrollmentCode($code, ['generate'], ['agent_version' => '1.0.0']);

    expect($result)->not->toBeNull()
        ->and($result['agent']->id)->toBe($agent->id)
        ->and($result['agent']->status)->toBe(AgentStatus::Online)
        ->and($result['agent']->capabilities)->toBe(['generate'])
        ->and($result['agent']->metadata)->toBe(['agent_version' => '1.0.0'])
        ->and($result['agent']->api_token_hash)->not->toBeNull()
        ->and($result['agent']->enrollment_code_hash)->toBeNull();

    [, $tokenSecret] = explode('|', $result['token'], 2);
    expect($result['agent']->api_token_hash)->toBe(hash('sha256', $tokenSecret));
});

test('redeemEnrollmentCode rejects an already-consumed code', function () {
    $registry = new AgentRegistry;
    $agent = $registry->createPending('agent-alpha-01');
    $code = $registry->issueEnrollmentCode($agent);

    $registry->redeemEnrollmentCode($code);
    $second = $registry->redeemEnrollmentCode($code);

    expect($second)->toBeNull();
});

test('redeemEnrollmentCode rejects an unknown agent id', function () {
    $registry = new AgentRegistry;

    expect($registry->redeemEnrollmentCode('999999|nonexistent-secret'))->toBeNull();
});

test('redeemEnrollmentCode rejects a tampered secret for a real agent id', function () {
    $registry = new AgentRegistry;
    $agent = $registry->createPending('agent-alpha-01');
    $registry->issueEnrollmentCode($agent);

    expect($registry->redeemEnrollmentCode("{$agent->id}|wrong-secret"))->toBeNull();
});

test('redeemEnrollmentCode rejects a malformed or non-numeric-id code without a database error', function () {
    $registry = new AgentRegistry;

    expect($registry->redeemEnrollmentCode('not-a-valid-code'))->toBeNull()
        ->and($registry->redeemEnrollmentCode('abc|some-secret'))->toBeNull();
});

test('resetEnrollment revokes the current token immediately and issues a new code', function () {
    $registry = new AgentRegistry;
    $agent = $registry->createPending('agent-alpha-01');
    $firstCode = $registry->issueEnrollmentCode($agent);
    $registry->redeemEnrollmentCode($firstCode);

    $newCode = $registry->resetEnrollment($agent->fresh());

    $fresh = $agent->fresh();
    expect($fresh->api_token_hash)->toBeNull()
        ->and($fresh->status)->toBe(AgentStatus::Pending)
        ->and($fresh->enrollment_code_hash)->not->toBeNull()
        ->and($newCode)->not->toBe($firstCode);
});

test('resetEnrollment releases the agent\'s in-flight tasks back to pending', function () {
    $registry = new AgentRegistry;
    $agent = $registry->createPending('agent-alpha-01');
    $code = $registry->issueEnrollmentCode($agent);
    $result = $registry->redeemEnrollmentCode($code);
    $onlineAgent = $result['agent'];

    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create(['inventory_course_id' => $course->id]);
    $task = AgentTask::create([
        'agent_id' => $onlineAgent->id,
        'worksheet_id' => $worksheet->id,
        'type' => AgentTaskType::Generate,
        'status' => AgentTaskStatus::Running,
    ]);

    $registry->resetEnrollment($onlineAgent);

    expect($task->fresh()->status)->toBe(AgentTaskStatus::Pending)
        ->and($task->fresh()->agent_id)->toBeNull();
});

test('heartbeat merges metadata instead of replacing it', function () {
    $registry = new AgentRegistry;
    $reg = $registry->register('agent-beta-01', ['generate'], ['os' => 'macos']);
    $agent = $reg['agent'];

    $updated = $registry->heartbeat($agent, null, null, ['agent_version' => '1.2.0']);

    expect($updated->metadata)->toBe(['os' => 'macos', 'agent_version' => '1.2.0']);
});

test('markOfflineInactiveAgents defaults its threshold from config', function () {
    config(['agents.offline_after' => 60]);

    $registry = new AgentRegistry;
    $reg = $registry->register('agent-old', ['generate']);
    $reg['agent']->update(['last_seen_at' => now()->subSeconds(90)]);

    $count = $registry->markOfflineInactiveAgents();

    expect($count)->toBe(1)
        ->and($reg['agent']->fresh()->status)->toBe(AgentStatus::Offline);
});
