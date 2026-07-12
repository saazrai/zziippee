<?php

use App\Services\Scheduler\AgentRegistry;

test('rejects a request with no bearer token', function () {
    $this->postJson('/api/agent/heartbeat')->assertStatus(401);
});

test('rejects a malformed token with no separator', function () {
    $this->withHeader('Authorization', 'Bearer not-a-valid-token')
        ->postJson('/api/agent/heartbeat')
        ->assertStatus(401);
});

test('rejects a non-numeric agent id without a database error', function () {
    $this->withHeader('Authorization', 'Bearer abc|some-secret')
        ->postJson('/api/agent/heartbeat')
        ->assertStatus(401);
});

test('rejects a tampered secret for a real agent', function () {
    $registry = app(AgentRegistry::class);
    $agent = $registry->createPending('agent-mw-01');
    $code = $registry->issueEnrollmentCode($agent);
    $result = $registry->redeemEnrollmentCode($code);
    [$id] = explode('|', $result['token'], 2);

    $this->withHeader('Authorization', "Bearer {$id}|wrong-secret")
        ->postJson('/api/agent/heartbeat')
        ->assertStatus(401);
});

test('accepts a valid id|secret token', function () {
    $registry = app(AgentRegistry::class);
    $agent = $registry->createPending('agent-mw-02');
    $code = $registry->issueEnrollmentCode($agent);
    $result = $registry->redeemEnrollmentCode($code);

    $this->withHeader('Authorization', "Bearer {$result['token']}")
        ->postJson('/api/agent/heartbeat')
        ->assertStatus(200);
});

test('rejects plain HTTP in production', function () {
    config(['app.env' => 'production']);

    $registry = app(AgentRegistry::class);
    $agent = $registry->createPending('agent-mw-03');
    $code = $registry->issueEnrollmentCode($agent);
    $result = $registry->redeemEnrollmentCode($code);

    $this->withHeader('Authorization', "Bearer {$result['token']}")
        ->postJson('/api/agent/heartbeat')
        ->assertStatus(403);
});
