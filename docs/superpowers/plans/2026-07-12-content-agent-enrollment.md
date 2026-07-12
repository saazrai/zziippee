# Content Agent Enrollment & Token Hardening Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace the single shared `AGENT_ENROLLMENT_SECRET` self-registration flow with per-machine, admin-issued one-time enrollment codes; add a reset/lost-token-recovery path; harden the bearer-token comparison to a split `{id}|{secret}` + `hash_equals()` scheme; make heartbeat/claim/offline timing server-driven; and capture agent version/platform metadata at registration.

**Architecture:** Everything routes through `AgentRegistry` as the single service owning agent lifecycle (`createPending`, `issueEnrollmentCode`, `redeemEnrollmentCode`, `resetEnrollment`, `heartbeat`, `markOfflineInactiveAgents`). `AgentController` (API, token-authenticated) and the admin `AgentsController` (session-authenticated) are thin wrappers over it. `AuthenticateAgent` middleware is rewritten to parse `{id}|{secret}` and compare via `hash_equals()` instead of a SQL lookup on a hashed secret.

**Tech Stack:** Laravel 13 / PHP 8.2+, PostgreSQL, Pest 4, Inertia + Vue 3 + TS, Vitest.

**Spec:** `docs/superpowers/specs/2026-07-12-content-agent-enrollment-design.md`

## Global Constraints

- TDD mandatory: write the failing test before implementation code, for every step that changes behavior.
- `./vendor/bin/pest`, `php artisan pint --test`, `./vendor/bin/phpstan` (level 6) must all be clean before the feature is done.
- No bolt-on migrations — edit `database/migrations/2026_07_12_000000_create_agent_tables.php` in place. `migrate:fresh --seed` is dev-only (never on UAT/prod) — see Deployment Note at the end of this plan.
- Models extend `BaseModel`; validation lives in Form Requests or inline `$request->validate()` for small controller-local payloads (existing `AgentController` pattern uses inline validation — follow it).
- Frontend: Vue files PascalCase, `npm run lint:naming` must stay clean.
- `env()` calls only inside `config/*.php` files.
- Every commit is its own `git commit`, following this repo's `feat:`/`fix:`/`refactor:`/`test:`/`docs:` prefix convention.

---

## File Structure

| File | Responsibility |
|---|---|
| `database/migrations/2026_07_12_000000_create_agent_tables.php` | Rename `api_token`→`api_token_hash`, add `enrollment_code_hash`/`enrollment_code_created_at`, default status `pending` |
| `app/Enums/AgentStatus.php` | Add `Pending` case |
| `app/Models/Agent.php` | `$fillable`/`$hidden` for renamed + new columns |
| `app/Services/Scheduler/AgentRegistry.php` | All agent lifecycle logic (enrollment, reset, heartbeat, stale sweep) |
| `app/Http/Middleware/AuthenticateAgent.php` | Split-token parsing, `hash_equals`, production HTTPS gate |
| `app/Http/Controllers/Api/AgentController.php` | `register()`/`heartbeat()` rewritten for codes + policy |
| `app/Http/Controllers/Admin/Inventory/AgentsController.php` | New `store()` (Add Agent) + `resetEnrollment()` |
| `config/agents.php` | New — `heartbeat_interval`/`claim_interval`/`offline_after` |
| `config/services.php` | Remove `agent.enrollment_secret` |
| `routes/admin.php` | New `agents.store` / `agents.reset-enrollment` routes |
| `resources/js/pages/admin/Inventory/Agents.vue` | Add Agent form, enrollment-code modal, Reset button, Pending badge |
| `phpunit.xml` | Remove `AGENT_ENROLLMENT_SECRET` test env var |
| Various `tests/**/*.php` | Renamed column references, new/rewritten scenarios (see per-task) |
| `docs/ARCHITECTURE.md`, `docs/CODEBASE_GUIDE.md`, `docs/ONBOARDING.md`, `docs/TESTING_GUIDE.md` | Remove/replace `AGENT_ENROLLMENT_SECRET` mentions |

---

### Task 1: Rename `api_token` → `api_token_hash` and add enrollment scaffolding (pure refactor, zero behavior change)

This is a mechanical rename across every file that touches the `agents.api_token` column, plus additive schema/enum scaffolding for later tasks. Nothing here changes observable behavior — the full existing agent test suite must still pass unchanged at the end of this task. Doing this as one atomic task (rather than interleaving it with new features) keeps every later task's diff small and behavior-focused.

**Files:**
- Modify: `database/migrations/2026_07_12_000000_create_agent_tables.php`
- Modify: `app/Enums/AgentStatus.php`
- Modify: `app/Models/Agent.php`
- Modify: `app/Services/Scheduler/AgentRegistry.php`
- Modify: `app/Http/Middleware/AuthenticateAgent.php`
- Modify: `app/Http/Controllers/Api/AgentController.php`
- Modify: `tests/Unit/Services/Scheduler/AgentRegistryTest.php`
- Modify: `tests/Unit/Services/Scheduler/AssignmentServiceTest.php`
- Modify: `tests/Unit/Jobs/Scheduler/AssignTasksJobTest.php`
- Modify: `tests/Unit/Services/Scheduler/TaskQueueTest.php`
- Modify: `tests/Feature/Scheduler/AgentApiTest.php`
- Modify: `tests/Feature/Scheduler/AgentsControllerTest.php`
- Modify: `tests/Feature/Scheduler/Phase6AssignmentAndActionsTest.php`

**Interfaces:**
- Produces: `agents.api_token_hash` (nullable string), `agents.enrollment_code_hash` (nullable string), `agents.enrollment_code_created_at` (nullable timestamp), `AgentStatus::Pending`. All later tasks build on these.

- [ ] **Step 1: Edit the migration**

In `database/migrations/2026_07_12_000000_create_agent_tables.php`, replace the `agents` table block:

```php
Schema::create('agents', function (Blueprint $table) {
    $table->id();
    $table->string('name')->unique();
    $table->string('api_token_hash', 64)->nullable()->unique();
    $table->string('enrollment_code_hash', 64)->nullable();
    $table->timestamp('enrollment_code_created_at')->nullable();
    $table->string('status', 32)->default('pending');
    $table->json('capabilities')->nullable();
    $table->json('metadata')->nullable();
    $table->timestamp('last_seen_at')->nullable();
    $table->timestamps();
});
```

- [ ] **Step 2: Add `Pending` to `AgentStatus`**

In `app/Enums/AgentStatus.php`:

```php
enum AgentStatus: string
{
    case Pending = 'pending';
    case Online = 'online';
    case Busy = 'busy';
    case Offline = 'offline';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Online => 'Online',
            self::Busy => 'Busy',
            self::Offline => 'Offline',
        };
    }

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
```

- [ ] **Step 3: Update the `Agent` model**

In `app/Models/Agent.php`, replace `$fillable` and `$hidden`:

```php
protected $fillable = [
    'name',
    'api_token_hash',
    'enrollment_code_hash',
    'enrollment_code_created_at',
    'status',
    'capabilities',
    'metadata',
    'last_seen_at',
];

protected $hidden = [
    'api_token_hash',
    'enrollment_code_hash',
];
```

Also update the class docblock property list: `@property string|null $api_token_hash`, add `@property string|null $enrollment_code_hash`, `@property Carbon|null $enrollment_code_created_at` (replacing the old `@property string $api_token`).

- [ ] **Step 4: Rename references in `AgentRegistry.php`**

In `app/Services/Scheduler/AgentRegistry.php`, in both `register()` and `rotateToken()`, change `'api_token' => hash('sha256', $plainToken)` to `'api_token_hash' => hash('sha256', $plainToken)`. (These two methods are removed entirely in Task 8 — for now just keep them compiling against the renamed column.)

- [ ] **Step 5: Rename reference in `AuthenticateAgent.php`**

In `app/Http/Middleware/AuthenticateAgent.php`, change:

```php
$agent = Agent::where('api_token', $hashed)->first();
```

to:

```php
$agent = Agent::where('api_token_hash', $hashed)->first();
```

- [ ] **Step 6: Rename reference in `AgentController.php`**

In `app/Http/Controllers/Api/AgentController.php`, in `register()`, change:

```php
if (! $presentedToken || ! hash_equals($existing->api_token, hash('sha256', $presentedToken))) {
```

to:

```php
if (! $presentedToken || ! hash_equals($existing->api_token_hash, hash('sha256', $presentedToken))) {
```

- [ ] **Step 7: Fix test fixtures — mechanical `api_token` → `api_token_hash` rename**

In each of these files, every `'api_token' => hash('sha256', ...)` inside an `Agent::create([...])` call becomes `'api_token_hash' => hash('sha256', ...)`:
- `tests/Unit/Services/Scheduler/AssignmentServiceTest.php` (3 occurrences)
- `tests/Unit/Jobs/Scheduler/AssignTasksJobTest.php` (1 occurrence)
- `tests/Unit/Services/Scheduler/TaskQueueTest.php` (3 occurrences)
- `tests/Feature/Scheduler/AgentsControllerTest.php` (1 occurrence, in `Agent::create([...])` at the top of `'agents index renders...'`)
- `tests/Feature/Scheduler/Phase6AssignmentAndActionsTest.php` (3 occurrences, in `'assign task endpoint...'` and `'dashboard returns...'`)

In `tests/Feature/Scheduler/AgentApiTest.php`, change the one direct assertion:

```php
->and(Agent::first()->api_token)->toBe(hash('sha256', $first->json('token')));
```

to:

```php
->and(Agent::first()->api_token_hash)->toBe(hash('sha256', $first->json('token')));
```

and the second occurrence:

```php
->and(Agent::first()->api_token)->toBe(hash('sha256', $second->json('token')));
```

to:

```php
->and(Agent::first()->api_token_hash)->toBe(hash('sha256', $second->json('token')));
```

In `tests/Unit/Services/Scheduler/AgentRegistryTest.php`, change:

```php
->and($result['agent']->api_token)->toBe(hash('sha256', $result['token']));
```

to:

```php
->and($result['agent']->api_token_hash)->toBe(hash('sha256', $result['token']));
```

and:

```php
->and($first['agent']->fresh()->api_token)->toBe($first['agent']->api_token)
```

to:

```php
->and($first['agent']->fresh()->api_token_hash)->toBe($first['agent']->api_token_hash)
```

- [ ] **Step 8: Run the full existing agent-related suite and verify it's still green**

Run: `./vendor/bin/pest tests/Unit/Services/Scheduler tests/Unit/Jobs/Scheduler tests/Feature/Scheduler`
Expected: PASS, same test count as before this task (pure rename, no behavior change).

- [ ] **Step 9: Run `migrate:fresh` locally to confirm the migration is valid**

Run: `php artisan migrate:fresh --seed` (dev-only, local `zziippee` DB per `.env` — never on UAT/prod)
Expected: migrations run clean, no errors.

- [ ] **Step 10: Commit**

```bash
git add database/migrations/2026_07_12_000000_create_agent_tables.php \
  app/Enums/AgentStatus.php app/Models/Agent.php app/Services/Scheduler/AgentRegistry.php \
  app/Http/Middleware/AuthenticateAgent.php app/Http/Controllers/Api/AgentController.php \
  tests/Unit/Services/Scheduler/AgentRegistryTest.php tests/Unit/Services/Scheduler/AssignmentServiceTest.php \
  tests/Unit/Jobs/Scheduler/AssignTasksJobTest.php tests/Unit/Services/Scheduler/TaskQueueTest.php \
  tests/Feature/Scheduler/AgentApiTest.php tests/Feature/Scheduler/AgentsControllerTest.php \
  tests/Feature/Scheduler/Phase6AssignmentAndActionsTest.php
git commit -m "refactor: rename agents.api_token to api_token_hash, add enrollment columns and Pending status"
```

---

### Task 2: `AgentRegistry::createPending()`

**Files:**
- Modify: `app/Services/Scheduler/AgentRegistry.php`
- Modify: `tests/Unit/Services/Scheduler/AgentRegistryTest.php`

**Interfaces:**
- Produces: `AgentRegistry::createPending(string $name): Agent` — throws `RuntimeException` on duplicate name.

- [ ] **Step 1: Write the failing tests**

Add to `tests/Unit/Services/Scheduler/AgentRegistryTest.php`:

```php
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
```

- [ ] **Step 2: Run to verify failure**

Run: `./vendor/bin/pest tests/Unit/Services/Scheduler/AgentRegistryTest.php --filter=createPending`
Expected: FAIL with "Call to undefined method App\Services\Scheduler\AgentRegistry::createPending()"

- [ ] **Step 3: Implement**

Add to `app/Services/Scheduler/AgentRegistry.php`:

```php
/**
 * Admin-side: create a named agent slot ahead of enrollment. No token
 * exists yet — the operator still needs to redeem an enrollment code
 * on the actual MacBook via issueEnrollmentCode()/redeemEnrollmentCode().
 */
public function createPending(string $name): Agent
{
    if (Agent::where('name', $name)->exists()) {
        throw new RuntimeException("Agent name '{$name}' is already registered.");
    }

    try {
        return Agent::create([
            'name' => $name,
            'status' => AgentStatus::Pending,
        ]);
    } catch (UniqueConstraintViolationException) {
        throw new RuntimeException("Agent name '{$name}' is already registered.");
    }
}
```

- [ ] **Step 4: Run to verify pass**

Run: `./vendor/bin/pest tests/Unit/Services/Scheduler/AgentRegistryTest.php --filter=createPending`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add app/Services/Scheduler/AgentRegistry.php tests/Unit/Services/Scheduler/AgentRegistryTest.php
git commit -m "feat: add AgentRegistry::createPending for admin-provisioned agent slots"
```

---

### Task 3: `AgentRegistry::issueEnrollmentCode()`

**Files:**
- Modify: `app/Services/Scheduler/AgentRegistry.php`
- Modify: `tests/Unit/Services/Scheduler/AgentRegistryTest.php`

**Interfaces:**
- Consumes: `Agent` (from Task 2's `createPending`)
- Produces: `AgentRegistry::issueEnrollmentCode(Agent $agent): string` — returns plaintext `"{id}|{secret}"`, stores only the secret's SHA-256 hash.

- [ ] **Step 1: Write the failing test**

Add to `tests/Unit/Services/Scheduler/AgentRegistryTest.php`:

```php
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
```

- [ ] **Step 2: Run to verify failure**

Run: `./vendor/bin/pest tests/Unit/Services/Scheduler/AgentRegistryTest.php --filter=issueEnrollmentCode`
Expected: FAIL with "Call to undefined method ...::issueEnrollmentCode()"

- [ ] **Step 3: Implement**

Add to `app/Services/Scheduler/AgentRegistry.php`:

```php
/**
 * Issue a fresh one-time enrollment code for an agent slot (new or reset).
 * Returns the plaintext code exactly once; only its secret's hash is
 * persisted, matching how bearer tokens are stored.
 */
public function issueEnrollmentCode(Agent $agent): string
{
    $secret = Str::random(32);

    $agent->update([
        'enrollment_code_hash' => hash('sha256', $secret),
        'enrollment_code_created_at' => now(),
    ]);

    return "{$agent->id}|{$secret}";
}
```

- [ ] **Step 4: Run to verify pass**

Run: `./vendor/bin/pest tests/Unit/Services/Scheduler/AgentRegistryTest.php --filter=issueEnrollmentCode`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add app/Services/Scheduler/AgentRegistry.php tests/Unit/Services/Scheduler/AgentRegistryTest.php
git commit -m "feat: add AgentRegistry::issueEnrollmentCode"
```

---

### Task 4: `AgentRegistry::redeemEnrollmentCode()`

**Files:**
- Modify: `app/Services/Scheduler/AgentRegistry.php`
- Modify: `tests/Unit/Services/Scheduler/AgentRegistryTest.php`

**Interfaces:**
- Consumes: `Agent::createPending()`, `issueEnrollmentCode()` from Tasks 2–3.
- Produces: `AgentRegistry::redeemEnrollmentCode(string $code, array $capabilities = [], array $metadata = []): ?array{agent: Agent, token: string}` — `null` on any invalid/unknown/consumed/malformed code (never throws).

- [ ] **Step 1: Write the failing tests**

Add to `tests/Unit/Services/Scheduler/AgentRegistryTest.php`:

```php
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
```

- [ ] **Step 2: Run to verify failure**

Run: `./vendor/bin/pest tests/Unit/Services/Scheduler/AgentRegistryTest.php --filter=redeemEnrollmentCode`
Expected: FAIL with "Call to undefined method ...::redeemEnrollmentCode()"

- [ ] **Step 3: Implement**

Add to `app/Services/Scheduler/AgentRegistry.php` (add `use Illuminate\Support\Facades\DB;` to the imports):

```php
/**
 * Redeem a one-time enrollment code, issuing a real bearer token.
 * Runs inside a row-locked transaction so two agents racing to redeem the
 * same code can never both succeed — the loser sees enrollment_code_hash
 * already null and gets a clean null back, never a duplicate token.
 *
 * @param  array<string, mixed>  $capabilities
 * @param  array<string, mixed>  $metadata
 * @return array{agent: Agent, token: string}|null
 */
public function redeemEnrollmentCode(string $code, array $capabilities = [], array $metadata = []): ?array
{
    [$id, $secret] = explode('|', $code, 2) + [null, null];

    if (! $id || ! $secret || ! ctype_digit($id)) {
        return null;
    }

    return DB::transaction(function () use ($id, $secret, $capabilities, $metadata) {
        $agent = Agent::whereKey((int) $id)->lockForUpdate()->first();

        if (! $agent || ! $agent->enrollment_code_hash
            || ! hash_equals($agent->enrollment_code_hash, hash('sha256', $secret))) {
            return null;
        }

        $tokenSecret = Str::random(40);
        $plainToken = "{$agent->id}|{$tokenSecret}";

        $agent->update([
            'api_token_hash' => hash('sha256', $tokenSecret),
            'enrollment_code_hash' => null,
            'enrollment_code_created_at' => null,
            'status' => AgentStatus::Online,
            'capabilities' => $capabilities,
            'metadata' => array_merge($agent->metadata ?? [], $metadata),
            'last_seen_at' => now(),
        ]);

        return ['agent' => $agent, 'token' => $plainToken];
    });
}
```

- [ ] **Step 4: Run to verify pass**

Run: `./vendor/bin/pest tests/Unit/Services/Scheduler/AgentRegistryTest.php --filter=redeemEnrollmentCode`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add app/Services/Scheduler/AgentRegistry.php tests/Unit/Services/Scheduler/AgentRegistryTest.php
git commit -m "feat: add AgentRegistry::redeemEnrollmentCode with transactional race protection"
```

---

### Task 5: `AgentRegistry::releaseAgentTasks()` refactor + `resetEnrollment()`

**Files:**
- Modify: `app/Services/Scheduler/AgentRegistry.php`
- Modify: `tests/Unit/Services/Scheduler/AgentRegistryTest.php`

**Interfaces:**
- Produces: `AgentRegistry::resetEnrollment(Agent $agent): string` (returns new plaintext code); private `releaseAgentTasks(int|array $agentIds): void`, now shared by both `resetEnrollment()` and `markOfflineInactiveAgents()`.

- [ ] **Step 1: Write the failing tests**

Add to `tests/Unit/Services/Scheduler/AgentRegistryTest.php`:

```php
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
```

- [ ] **Step 2: Run to verify failure**

Run: `./vendor/bin/pest tests/Unit/Services/Scheduler/AgentRegistryTest.php --filter=resetEnrollment`
Expected: FAIL with "Call to undefined method ...::resetEnrollment()"

- [ ] **Step 3: Implement — extract `releaseAgentTasks()` and add `resetEnrollment()`**

In `app/Services/Scheduler/AgentRegistry.php`, replace the body of `markOfflineInactiveAgents()`:

```php
public function markOfflineInactiveAgents(int $inactiveSeconds = 120): int
{
    $inactiveAgentIds = Agent::where('status', '!=', AgentStatus::Offline->value)
        ->where('last_seen_at', '<', now()->subSeconds($inactiveSeconds))
        ->pluck('id');

    if ($inactiveAgentIds->isEmpty()) {
        return 0;
    }

    $this->releaseAgentTasks($inactiveAgentIds->all());

    return Agent::whereIn('id', $inactiveAgentIds)->update([
        'status' => AgentStatus::Offline->value,
    ]);
}

/**
 * Release any tasks assigned/running on the given agent(s) back to pending
 * so another agent can pick them up. Shared by the stale-agent sweep and
 * resetEnrollment() — both cases mean "this agent can't finish what it had."
 *
 * @param  int|array<int, int>  $agentIds
 */
private function releaseAgentTasks(int|array $agentIds): void
{
    AgentTask::whereIn('agent_id', (array) $agentIds)
        ->whereIn('status', [AgentTaskStatus::Assigned->value, AgentTaskStatus::Running->value])
        ->update([
            'status' => AgentTaskStatus::Pending->value,
            'agent_id' => null,
        ]);
}

/**
 * Revoke an agent's current token immediately and issue a fresh enrollment
 * code, releasing any in-flight tasks. Used both for lost-token recovery
 * and routine re-provisioning — a lost token is treated as possibly
 * compromised, not merely missing, so revocation is immediate.
 */
public function resetEnrollment(Agent $agent): string
{
    $this->releaseAgentTasks($agent->id);

    $agent->update([
        'api_token_hash' => null,
        'status' => AgentStatus::Pending,
    ]);

    return $this->issueEnrollmentCode($agent);
}
```

- [ ] **Step 4: Run to verify pass**

Run: `./vendor/bin/pest tests/Unit/Services/Scheduler/AgentRegistryTest.php`
Expected: PASS (all tests, including the pre-existing `markOfflineInactiveAgents` ones — the refactor must not change their behavior)

- [ ] **Step 5: Commit**

```bash
git add app/Services/Scheduler/AgentRegistry.php tests/Unit/Services/Scheduler/AgentRegistryTest.php
git commit -m "feat: add AgentRegistry::resetEnrollment, extract shared releaseAgentTasks"
```

---

### Task 6: `config/agents.php` + config-driven `markOfflineInactiveAgents()` default + `heartbeat()` metadata

**Files:**
- Create: `config/agents.php`
- Modify: `app/Services/Scheduler/AgentRegistry.php`
- Modify: `tests/Unit/Services/Scheduler/AgentRegistryTest.php`

**Interfaces:**
- Produces: `config('agents.heartbeat_interval'|'claim_interval'|'offline_after')`; `AgentRegistry::heartbeat(Agent $agent, ?AgentStatus $status = null, ?array $capabilities = null, ?array $metadata = null): Agent` (new 4th param, merges into existing metadata rather than replacing); `markOfflineInactiveAgents(?int $inactiveSeconds = null)` (now defaults from config).

- [ ] **Step 1: Write the failing tests**

Add to `tests/Unit/Services/Scheduler/AgentRegistryTest.php`:

```php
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
```

(These use the still-present `register()` method as a quick fixture-creation shortcut — it's removed in Task 8, at which point these two tests get updated to use `createPending()`/`redeemEnrollmentCode()` instead, per Task 8 Step 1.)

- [ ] **Step 2: Run to verify failure**

Run: `./vendor/bin/pest tests/Unit/Services/Scheduler/AgentRegistryTest.php --filter="heartbeat merges|markOfflineInactiveAgents defaults"`
Expected: FAIL — `heartbeat()` doesn't accept a 4th argument; config key doesn't exist yet.

- [ ] **Step 3: Create `config/agents.php`**

```php
<?php

return [
    'heartbeat_interval' => (int) env('AGENT_HEARTBEAT_INTERVAL', 45),
    'claim_interval' => (int) env('AGENT_CLAIM_INTERVAL', 15),
    'offline_after' => (int) env('AGENT_OFFLINE_AFTER', 120),
];
```

- [ ] **Step 4: Update `heartbeat()` and `markOfflineInactiveAgents()`**

In `app/Services/Scheduler/AgentRegistry.php`, replace `heartbeat()`:

```php
/**
 * @param  array<string, mixed>|null  $capabilities
 * @param  array<string, mixed>|null  $metadata
 */
public function heartbeat(Agent $agent, ?AgentStatus $status = null, ?array $capabilities = null, ?array $metadata = null): Agent
{
    $attributes = [
        'status' => $status ?? AgentStatus::Online,
        'last_seen_at' => now(),
    ];

    if ($capabilities !== null) {
        $attributes['capabilities'] = $capabilities;
    }

    if ($metadata !== null) {
        $attributes['metadata'] = array_merge($agent->metadata ?? [], $metadata);
    }

    $agent->update($attributes);

    return $agent;
}
```

And change `markOfflineInactiveAgents()`'s signature:

```php
public function markOfflineInactiveAgents(?int $inactiveSeconds = null): int
{
    $inactiveSeconds ??= (int) config('agents.offline_after', 120);

    $inactiveAgentIds = Agent::where('status', '!=', AgentStatus::Offline->value)
        ->where('last_seen_at', '<', now()->subSeconds($inactiveSeconds))
        ->pluck('id');

    // ... rest unchanged
```

- [ ] **Step 5: Run to verify pass**

Run: `./vendor/bin/pest tests/Unit/Services/Scheduler/AgentRegistryTest.php`
Expected: PASS

- [ ] **Step 6: Commit**

```bash
git add config/agents.php app/Services/Scheduler/AgentRegistry.php tests/Unit/Services/Scheduler/AgentRegistryTest.php
git commit -m "feat: add config/agents.php, config-driven offline threshold, heartbeat metadata merge"
```

---

### Task 7: `AuthenticateAgent` middleware — split token, `hash_equals`, production HTTPS gate

**Files:**
- Modify: `app/Http/Middleware/AuthenticateAgent.php`
- Create: `tests/Feature/Middleware/AuthenticateAgentTest.php`

**Interfaces:**
- Consumes: `AgentRegistry::createPending()`, `issueEnrollmentCode()`, `redeemEnrollmentCode()` (Tasks 2–4) as test fixtures.
- Produces: unchanged external contract (`$request->attributes->get('agent')`), but internal token format is now `{id}|{secret}` matched via `hash_equals()`.

- [ ] **Step 1: Write the failing tests**

Create `tests/Feature/Middleware/AuthenticateAgentTest.php`:

```php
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
```

- [ ] **Step 2: Run to verify failure**

Run: `./vendor/bin/pest tests/Feature/Middleware/AuthenticateAgentTest.php`
Expected: several FAIL — current middleware still does a single SHA-256 SQL lookup, doesn't parse `id|secret`, and has no HTTPS gate.

- [ ] **Step 3: Implement**

Replace `app/Http/Middleware/AuthenticateAgent.php`:

```php
<?php

namespace App\Http\Middleware;

use App\Models\Agent;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateAgent
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (config('app.env') === 'production' && ! $request->secure()) {
            return new JsonResponse(['message' => 'HTTPS required.'], 403);
        }

        [$id, $secret] = explode('|', (string) $request->bearerToken(), 2) + [null, null];

        $agent = ($id !== null && $id !== '' && ctype_digit($id)) ? Agent::find((int) $id) : null;

        if (! $agent || ! $secret || ! $agent->api_token_hash
            || ! hash_equals($agent->api_token_hash, hash('sha256', $secret))) {
            return new JsonResponse(['message' => 'Unauthorized. Invalid token.'], 401);
        }

        $agent->update(['last_seen_at' => now()]);

        $request->attributes->set('agent', $agent);

        return $next($request);
    }
}
```

Note: `config('app.env')` is used instead of `app()->environment('production')` specifically because it's overridable at runtime via `config(['app.env' => 'production'])` in tests — `app()->environment()` is cached at boot and won't reflect a runtime `config()` change.

- [ ] **Step 4: Run to verify pass**

Run: `./vendor/bin/pest tests/Feature/Middleware/AuthenticateAgentTest.php`
Expected: PASS

- [ ] **Step 5: Run the broader agent suite to confirm no regressions**

Run: `./vendor/bin/pest tests/Feature/Scheduler tests/Unit/Services/Scheduler`
Expected: PASS (existing `heartbeat requires authentication...`, `claim`, `start`, `result` tests still use the old shared-secret `register()` flow at this point in the plan — Task 8 rewires that — so their tokens are still plain 40-char strings without an `id|` prefix. Since `explode('|', $token, 2)` on a token with no `|` yields `[$token, null]`, `$id` = the whole 40-char string, `ctype_digit()` fails on it (non-numeric), so `$agent` = null → 401. **This will break those tests until Task 8.** See Step 6.)

- [ ] **Step 6: Confirm the expected, temporary breakage**

Run: `./vendor/bin/pest tests/Feature/Scheduler/AgentApiTest.php`
Expected: the `claim`, `start`, `result`, and second `heartbeat` test now FAIL with 401 — this is expected and resolved by Task 8, which rewrites `AgentController::register()` (and the `registerAgent()` test helper) to issue real `{id}|{secret}` tokens. Do not attempt to fix this in Task 7; proceed directly to Task 8.

- [ ] **Step 7: Commit**

```bash
git add app/Http/Middleware/AuthenticateAgent.php tests/Feature/Middleware/AuthenticateAgentTest.php
git commit -m "feat: harden AuthenticateAgent to split-token hash_equals comparison with production HTTPS gate"
```

---

### Task 8: Rewrite `AgentController::register()` for code-based enrollment; remove old `AgentRegistry::register()`/`rotateToken()`

This is the task that resolves Task 7's expected breakage — after this task, the full suite is green again.

**Files:**
- Modify: `app/Http/Controllers/Api/AgentController.php`
- Modify: `app/Services/Scheduler/AgentRegistry.php`
- Modify: `tests/Feature/Scheduler/AgentApiTest.php`
- Modify: `tests/Unit/Services/Scheduler/AgentRegistryTest.php`
- Modify: `tests/Feature/Scheduler/Phase6AssignmentAndActionsTest.php`

**Interfaces:**
- Consumes: `AgentRegistry::redeemEnrollmentCode()` (Task 4).
- Produces: `POST /api/agent/register` now takes `{code, capabilities?, agent_version?, protocol_version?, platform?}`, returns `{token, agent, policy}` or `422`.

- [ ] **Step 1: Update `heartbeat()`-adjacent `AgentRegistryTest.php` fixtures from Task 6 to not depend on `register()`**

The two tests added in Task 6 (`heartbeat merges metadata instead of replacing it`, `markOfflineInactiveAgents defaults its threshold from config`) used `$registry->register(...)` as a quick fixture shortcut. Replace both fixtures:

```php
test('heartbeat merges metadata instead of replacing it', function () {
    $registry = new AgentRegistry;
    $agent = $registry->createPending('agent-beta-01');
    $code = $registry->issueEnrollmentCode($agent);
    $result = $registry->redeemEnrollmentCode($code, ['generate'], ['os' => 'macos']);

    $updated = $registry->heartbeat($result['agent'], null, null, ['agent_version' => '1.2.0']);

    expect($updated->metadata)->toBe(['os' => 'macos', 'agent_version' => '1.2.0']);
});

test('markOfflineInactiveAgents defaults its threshold from config', function () {
    config(['agents.offline_after' => 60]);

    $registry = new AgentRegistry;
    $agent = $registry->createPending('agent-old');
    $code = $registry->issueEnrollmentCode($agent);
    $result = $registry->redeemEnrollmentCode($code);
    $result['agent']->update(['last_seen_at' => now()->subSeconds(90)]);

    $count = $registry->markOfflineInactiveAgents();

    expect($count)->toBe(1)
        ->and($result['agent']->fresh()->status)->toBe(AgentStatus::Offline);
});
```

- [ ] **Step 2: Delete the now-obsolete `register()`/`rotateToken()` tests**

In `tests/Unit/Services/Scheduler/AgentRegistryTest.php`, delete these three tests entirely (their target methods are removed in Step 4 below):
- `'register creates a new agent and returns plain token'`
- `'register throws and never overwrites an agent that already exists'`
- `'rotateToken issues a new token for an existing agent without creating a duplicate'`

- [ ] **Step 3: Rewrite `AgentApiTest.php`'s register-related tests**

Replace the `registerAgent()` helper and the four register-scenario tests at the top of `tests/Feature/Scheduler/AgentApiTest.php`:

```php
use App\Services\Scheduler\AgentRegistry;

/**
 * Create a Pending agent via the registry and redeem its enrollment code
 * through the real HTTP endpoint — matching how a real Content Agent
 * completes enrollment after an admin provisions it. Returns the raw
 * TestResponse.
 *
 * @param  array<int, string>  $capabilities
 */
function registerAgent(string $name, array $capabilities = []): TestResponse
{
    $agent = app(AgentRegistry::class)->createPending($name);
    $code = app(AgentRegistry::class)->issueEnrollmentCode($agent);

    return test()->postJson('/api/agent/register', [
        'code' => $code,
        'capabilities' => $capabilities,
    ]);
}

test('register creates a new agent and returns plain token and policy', function () {
    $response = registerAgent('agent-test-01', ['generate', 'validate']);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'token',
            'agent' => ['id', 'name', 'status', 'capabilities', 'metadata'],
            'policy' => ['heartbeat_interval', 'claim_interval', 'offline_after'],
        ]);

    $agent = Agent::where('name', 'agent-test-01')->firstOrFail();
    expect($agent->status)->toBe(AgentStatus::Online)
        ->and($agent->capabilities)->toBe(['generate', 'validate']);
});

test('register captures agent_version, protocol_version, and platform into metadata', function () {
    $agent = app(AgentRegistry::class)->createPending('agent-versioned');
    $code = app(AgentRegistry::class)->issueEnrollmentCode($agent);

    $response = test()->postJson('/api/agent/register', [
        'code' => $code,
        'agent_version' => '1.3.0',
        'protocol_version' => 1,
        'platform' => 'macos-arm64',
    ]);

    $response->assertStatus(201);

    expect($agent->fresh()->metadata)->toBe([
        'agent_version' => '1.3.0',
        'protocol_version' => 1,
        'platform' => 'macos-arm64',
    ]);
});

test('register rejects an already-consumed enrollment code', function () {
    $agent = app(AgentRegistry::class)->createPending('agent-reused');
    $code = app(AgentRegistry::class)->issueEnrollmentCode($agent);

    test()->postJson('/api/agent/register', ['code' => $code])->assertStatus(201);
    $second = test()->postJson('/api/agent/register', ['code' => $code]);

    $second->assertStatus(422)->assertJson(['message' => 'Invalid or already-used enrollment code.']);
});

test('register rejects an unknown enrollment code', function () {
    $response = test()->postJson('/api/agent/register', ['code' => '999999|not-a-real-secret']);

    $response->assertStatus(422)->assertJson(['message' => 'Invalid or already-used enrollment code.']);
});
```

This replaces (deletes) the previous `'register requires a valid enrollment secret'`, `'register rejects re-registering an existing name without the current token'`, and `'register rotates the token when the current token is presented for an existing name'` tests — those scenarios no longer exist in the new design (no shared secret, no name-based re-registration/rotation; lost-token recovery is the admin-driven `resetEnrollment` flow covered in Task 12).

- [ ] **Step 4: Remove `register()`/`rotateToken()` from `AgentRegistry` and rewrite `AgentController::register()`**

In `app/Services/Scheduler/AgentRegistry.php`, delete the `register()` and `rotateToken()` methods entirely.

Replace `app/Http/Controllers/Api/AgentController.php` in full:

```php
<?php

namespace App\Http\Controllers\Api;

use App\Enums\AgentStatus;
use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\AgentTask;
use App\Services\Scheduler\AgentRegistry;
use App\Services\Scheduler\TaskQueue;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AgentController extends Controller
{
    public function __construct(
        private readonly AgentRegistry $registry,
        private readonly TaskQueue $taskQueue,
    ) {}

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string'],
            'capabilities' => ['nullable', 'array'],
            'capabilities.*' => ['string'],
            'agent_version' => ['nullable', 'string', 'max:32'],
            'protocol_version' => ['nullable', 'integer'],
            'platform' => ['nullable', 'string', 'max:64'],
        ]);

        $metadata = array_filter([
            'agent_version' => $validated['agent_version'] ?? null,
            'protocol_version' => $validated['protocol_version'] ?? null,
            'platform' => $validated['platform'] ?? null,
        ], fn ($value) => $value !== null);

        $result = $this->registry->redeemEnrollmentCode(
            $validated['code'],
            $validated['capabilities'] ?? [],
            $metadata
        );

        if (! $result) {
            return response()->json(['message' => 'Invalid or already-used enrollment code.'], 422);
        }

        $agent = $result['agent'];

        return response()->json([
            'token' => $result['token'],
            'agent' => [
                'id' => $agent->id,
                'name' => $agent->name,
                'status' => $agent->status->value,
                'capabilities' => $agent->capabilities,
                'metadata' => $agent->metadata,
            ],
            'policy' => config('agents'),
        ], 201);
    }

    public function heartbeat(Request $request): JsonResponse
    {
        /** @var Agent $agent */
        $agent = $request->attributes->get('agent');

        $validated = $request->validate([
            'status' => ['nullable', Rule::in(AgentStatus::values())],
            'capabilities' => ['nullable', 'array'],
            'capabilities.*' => ['string'],
        ]);

        $statusEnum = isset($validated['status']) ? AgentStatus::from($validated['status']) : null;
        $capabilities = $validated['capabilities'] ?? null;

        $updated = $this->registry->heartbeat($agent, $statusEnum, $capabilities);

        return response()->json([
            'status' => $updated->status->value,
            'last_seen_at' => $updated->last_seen_at?->toIso8601String(),
        ]);
    }

    public function claim(Request $request): JsonResponse
    {
        /** @var Agent $agent */
        $agent = $request->attributes->get('agent');

        $task = $this->taskQueue->claim($agent);

        return response()->json([
            'task' => $task,
        ]);
    }

    public function start(Request $request, AgentTask $task): JsonResponse
    {
        /** @var Agent $agent */
        $agent = $request->attributes->get('agent');

        $started = $this->taskQueue->start($task, $agent);

        return response()->json([
            'task' => $started,
        ]);
    }

    public function result(Request $request, AgentTask $task): JsonResponse
    {
        /** @var Agent $agent */
        $agent = $request->attributes->get('agent');

        $validated = $request->validate([
            'status' => ['required', Rule::in(['completed', 'failed'])],
            'result_summary' => ['nullable', 'array'],
            'error' => ['nullable', 'string'],
        ]);

        if ($validated['status'] === 'completed') {
            $finished = $this->taskQueue->complete($task, $agent, $validated['result_summary'] ?? []);
        } else {
            $finished = $this->taskQueue->fail($task, $agent, $validated['error'] ?? 'Task execution failed.');
        }

        return response()->json([
            'task' => $finished,
        ]);
    }
}
```

(`heartbeat()` is intentionally left as-is here — Task 9 adds the version fields and `policy` to it specifically.)

- [ ] **Step 5: Rewrite the two register calls in `Phase6AssignmentAndActionsTest.php`**

In `tests/Feature/Scheduler/Phase6AssignmentAndActionsTest.php`, `'failed task returns to pending within retry cap and can be re-claimed by another agent'` currently does two `X-Agent-Enrollment-Secret` header registrations. Add `use App\Services\Scheduler\AgentRegistry;` to the file's imports, then replace:

```php
$agent1Reg = $this->withHeader('X-Agent-Enrollment-Secret', config('services.agent.enrollment_secret'))
    ->postJson('/api/agent/register', ['name' => 'worker-alpha']);
$token1 = $agent1Reg->json('token');
```

with:

```php
$registry = app(AgentRegistry::class);
$agent1 = $registry->createPending('worker-alpha');
$code1 = $registry->issueEnrollmentCode($agent1);
$agent1Reg = $this->postJson('/api/agent/register', ['code' => $code1]);
$token1 = $agent1Reg->json('token');
```

and:

```php
$agent2Reg = $this->withHeader('X-Agent-Enrollment-Secret', config('services.agent.enrollment_secret'))
    ->postJson('/api/agent/register', ['name' => 'worker-beta']);
$token2 = $agent2Reg->json('token');
```

with:

```php
$agent2 = $registry->createPending('worker-beta');
$code2 = $registry->issueEnrollmentCode($agent2);
$agent2Reg = $this->postJson('/api/agent/register', ['code' => $code2]);
$token2 = $agent2Reg->json('token');
```

(Inlined via `AgentRegistry` directly rather than reusing `AgentApiTest.php`'s `registerAgent()` helper — Pest only makes top-level functions from a test file globally available when that file is part of the same run; relying on it here would break `pest tests/Feature/Scheduler/Phase6AssignmentAndActionsTest.php` run in isolation.)

- [ ] **Step 6: Run the full suite and verify everything is green again**

Run: `./vendor/bin/pest`
Expected: PASS — this resolves Task 7's expected breakage.

- [ ] **Step 7: Commit**

```bash
git add app/Http/Controllers/Api/AgentController.php app/Services/Scheduler/AgentRegistry.php \
  tests/Feature/Scheduler/AgentApiTest.php tests/Unit/Services/Scheduler/AgentRegistryTest.php \
  tests/Feature/Scheduler/Phase6AssignmentAndActionsTest.php
git commit -m "feat: rewrite AgentController::register for code-based enrollment, remove shared-secret flow"
```

---

### Task 9: `AgentController::heartbeat()` — version fields + policy response

**Files:**
- Modify: `app/Http/Controllers/Api/AgentController.php`
- Modify: `tests/Feature/Scheduler/AgentApiTest.php`

**Interfaces:**
- Produces: `POST /api/agent/heartbeat` now accepts optional `agent_version`/`protocol_version`/`platform`, response gains `policy`.

- [ ] **Step 1: Write the failing test**

In `tests/Feature/Scheduler/AgentApiTest.php`, replace `'heartbeat requires authentication and updates agent status and last_seen_at'`:

```php
test('heartbeat requires authentication and updates agent status and last_seen_at', function () {
    $unauthorized = $this->postJson('/api/agent/heartbeat', ['status' => 'busy']);
    $unauthorized->assertStatus(401);

    $registerResponse = registerAgent('agent-test-02');
    $token = $registerResponse->json('token');

    $response = $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/agent/heartbeat', [
            'status' => 'busy',
            'capabilities' => ['generate'],
            'agent_version' => '1.4.0',
            'protocol_version' => 1,
            'platform' => 'macos-arm64',
        ]);

    $response->assertStatus(200)
        ->assertJson(['status' => 'busy'])
        ->assertJsonStructure(['status', 'last_seen_at', 'policy' => ['heartbeat_interval', 'claim_interval', 'offline_after']]);

    $agent = Agent::where('name', 'agent-test-02')->firstOrFail();
    expect($agent->status)->toBe(AgentStatus::Busy)
        ->and($agent->capabilities)->toBe(['generate'])
        ->and($agent->metadata)->toBe([
            'agent_version' => '1.4.0',
            'protocol_version' => 1,
            'platform' => 'macos-arm64',
        ]);
});

test('heartbeat policy values come from config, not hardcoded response values', function () {
    config(['agents.heartbeat_interval' => 99, 'agents.claim_interval' => 33, 'agents.offline_after' => 300]);

    $registerResponse = registerAgent('agent-test-policy');
    $token = $registerResponse->json('token');

    $response = $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/agent/heartbeat');

    $response->assertStatus(200)->assertJson([
        'policy' => ['heartbeat_interval' => 99, 'claim_interval' => 33, 'offline_after' => 300],
    ]);
});
```

- [ ] **Step 2: Run to verify failure**

Run: `./vendor/bin/pest tests/Feature/Scheduler/AgentApiTest.php --filter="heartbeat requires"`
Expected: FAIL — no `policy` key, no metadata capture yet.

- [ ] **Step 3: Implement**

In `app/Http/Controllers/Api/AgentController.php`, replace `heartbeat()`:

```php
public function heartbeat(Request $request): JsonResponse
{
    /** @var Agent $agent */
    $agent = $request->attributes->get('agent');

    $validated = $request->validate([
        'status' => ['nullable', Rule::in(AgentStatus::values())],
        'capabilities' => ['nullable', 'array'],
        'capabilities.*' => ['string'],
        'agent_version' => ['nullable', 'string', 'max:32'],
        'protocol_version' => ['nullable', 'integer'],
        'platform' => ['nullable', 'string', 'max:64'],
    ]);

    $statusEnum = isset($validated['status']) ? AgentStatus::from($validated['status']) : null;
    $capabilities = $validated['capabilities'] ?? null;

    $metadata = array_filter([
        'agent_version' => $validated['agent_version'] ?? null,
        'protocol_version' => $validated['protocol_version'] ?? null,
        'platform' => $validated['platform'] ?? null,
    ], fn ($value) => $value !== null);

    $updated = $this->registry->heartbeat($agent, $statusEnum, $capabilities, $metadata !== [] ? $metadata : null);

    return response()->json([
        'status' => $updated->status->value,
        'last_seen_at' => $updated->last_seen_at?->toIso8601String(),
        'policy' => config('agents'),
    ]);
}
```

- [ ] **Step 4: Run to verify pass**

Run: `./vendor/bin/pest tests/Feature/Scheduler/AgentApiTest.php`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add app/Http/Controllers/Api/AgentController.php tests/Feature/Scheduler/AgentApiTest.php
git commit -m "feat: capture version/platform metadata and return policy on heartbeat"
```

---

### Task 10: Remove `AGENT_ENROLLMENT_SECRET` entirely

**Files:**
- Modify: `config/services.php`
- Modify: `phpunit.xml`

**Interfaces:** none — pure removal of now-dead config.

- [ ] **Step 1: Remove from `config/services.php`**

Delete the `'agent' => ['enrollment_secret' => env('AGENT_ENROLLMENT_SECRET')]` block (around line 78-80).

- [ ] **Step 2: Remove from `phpunit.xml`**

Delete the line `<env name="AGENT_ENROLLMENT_SECRET" value="test-agent-enrollment-secret"/>`.

- [ ] **Step 3: Confirm nothing else references it**

Run: `grep -rn "AGENT_ENROLLMENT_SECRET\|enrollment_secret\|X-Agent-Enrollment-Secret" app config tests routes`
Expected: no output (all references were removed across Tasks 8 and 10).

- [ ] **Step 4: Run the full suite**

Run: `./vendor/bin/pest`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add config/services.php phpunit.xml
git commit -m "chore: remove dead AGENT_ENROLLMENT_SECRET config"
```

---

### Task 11: Admin `AgentsController::store()` (Add Agent)

**Files:**
- Modify: `app/Http/Controllers/Admin/Inventory/AgentsController.php`
- Modify: `routes/admin.php`
- Modify: `tests/Feature/Scheduler/AgentsControllerTest.php`

**Interfaces:**
- Consumes: `AgentRegistry::createPending()`, `issueEnrollmentCode()` (Tasks 2–3).
- Produces: `POST /admin/inventory/agents` (route name `admin.inventory.agents.store`) — redirects back with `session(['success', 'enrollment_code', 'enrolled_agent_name'])` on success, `session(['error'])` on duplicate name.

- [ ] **Step 1: Write the failing tests**

Add to `tests/Feature/Scheduler/AgentsControllerTest.php`:

```php
test('store creates a pending agent and flashes a one-time enrollment code', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('admin.inventory.agents.store'), ['name' => 'agent-new-01']);

    $response->assertRedirect();

    $agent = Agent::where('name', 'agent-new-01')->firstOrFail();
    expect($agent->status)->toBe(AgentStatus::Pending)
        ->and($agent->api_token_hash)->toBeNull()
        ->and($agent->enrollment_code_hash)->not->toBeNull();

    $response->assertSessionHas('enrollment_code');
    [$id] = explode('|', session('enrollment_code'), 2);
    expect((int) $id)->toBe($agent->id);
});

test('store rejects a duplicate agent name', function () {
    Agent::create(['name' => 'agent-dup', 'status' => AgentStatus::Pending]);

    $response = $this->actingAs($this->admin)
        ->post(route('admin.inventory.agents.store'), ['name' => 'agent-dup']);

    $response->assertSessionHas('error');
    expect(Agent::count())->toBe(1);
});
```

- [ ] **Step 2: Run to verify failure**

Run: `./vendor/bin/pest tests/Feature/Scheduler/AgentsControllerTest.php --filter=store`
Expected: FAIL — route `admin.inventory.agents.store` doesn't exist.

- [ ] **Step 3: Add the route**

In `routes/admin.php`, immediately after the existing `agents.index` route:

```php
Route::get('/agents', [InventoryAgentsController::class, 'index'])->name('agents.index');
Route::post('/agents', [InventoryAgentsController::class, 'store'])->name('agents.store');
```

- [ ] **Step 4: Implement `store()`**

In `app/Http/Controllers/Admin/Inventory/AgentsController.php`, add a constructor and the `store()` method:

```php
use App\Services\Scheduler\AgentRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class AgentsController extends Controller
{
    public function __construct(private readonly AgentRegistry $registry) {}

    public function index(): Response { /* unchanged */ }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        try {
            $agent = $this->registry->createPending($validated['name']);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $code = $this->registry->issueEnrollmentCode($agent);

        return back()->with([
            'success' => "Agent '{$agent->name}' created.",
            'enrollment_code' => $code,
            'enrolled_agent_name' => $agent->name,
        ]);
    }
}
```

- [ ] **Step 5: Run to verify pass**

Run: `./vendor/bin/pest tests/Feature/Scheduler/AgentsControllerTest.php`
Expected: PASS

- [ ] **Step 6: Commit**

```bash
git add app/Http/Controllers/Admin/Inventory/AgentsController.php routes/admin.php tests/Feature/Scheduler/AgentsControllerTest.php
git commit -m "feat: add admin Add Agent action (creates Pending slot + one-time enrollment code)"
```

---

### Task 12: Admin `AgentsController::resetEnrollment()`

**Files:**
- Modify: `app/Http/Controllers/Admin/Inventory/AgentsController.php`
- Modify: `routes/admin.php`
- Modify: `tests/Feature/Scheduler/AgentsControllerTest.php`

**Interfaces:**
- Consumes: `AgentRegistry::resetEnrollment()` (Task 5).
- Produces: `POST /admin/inventory/agents/{agent}/reset-enrollment` (route name `admin.inventory.agents.reset-enrollment`).

- [ ] **Step 1: Write the failing tests**

Add to `tests/Feature/Scheduler/AgentsControllerTest.php`:

```php
test('resetEnrollment revokes the current token and flashes a working new enrollment code', function () {
    $registry = app(AgentRegistry::class);
    $agent = $registry->createPending('agent-reset-01');
    $firstCode = $registry->issueEnrollmentCode($agent);
    $firstResult = $registry->redeemEnrollmentCode($firstCode);
    $oldToken = $firstResult['token'];

    $response = $this->actingAs($this->admin)
        ->post(route('admin.inventory.agents.reset-enrollment', $agent->fresh()));

    $response->assertRedirect()->assertSessionHas('enrollment_code');

    $fresh = $agent->fresh();
    expect($fresh->api_token_hash)->toBeNull()
        ->and($fresh->status)->toBe(AgentStatus::Pending);

    // Old token is rejected immediately — not just nulled in the DB, but actually
    // refused by the live API.
    $this->withHeader('Authorization', "Bearer {$oldToken}")
        ->postJson('/api/agent/heartbeat')
        ->assertStatus(401);

    // The freshly-flashed code is a real, working enrollment code.
    $newCode = session('enrollment_code');
    $redeemResponse = $this->postJson('/api/agent/register', ['code' => $newCode]);
    $redeemResponse->assertStatus(201);
});

test('resetEnrollment releases the agent\'s in-flight tasks back to pending', function () {
    $registry = app(AgentRegistry::class);
    $agent = $registry->createPending('agent-reset-02');
    $code = $registry->issueEnrollmentCode($agent);
    $result = $registry->redeemEnrollmentCode($code);

    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create(['inventory_course_id' => $course->id]);
    $task = AgentTask::create([
        'agent_id' => $result['agent']->id,
        'worksheet_id' => $worksheet->id,
        'type' => AgentTaskType::Generate,
        'status' => AgentTaskStatus::Running,
    ]);

    $this->actingAs($this->admin)
        ->post(route('admin.inventory.agents.reset-enrollment', $result['agent']));

    expect($task->fresh()->status)->toBe(AgentTaskStatus::Pending)
        ->and($task->fresh()->agent_id)->toBeNull();
});
```

Add `use App\Services\Scheduler\AgentRegistry;` to the file's imports if not already present from prior tasks.

- [ ] **Step 2: Run to verify failure**

Run: `./vendor/bin/pest tests/Feature/Scheduler/AgentsControllerTest.php --filter=resetEnrollment`
Expected: FAIL — route doesn't exist.

- [ ] **Step 3: Add the route**

In `routes/admin.php`:

```php
Route::post('/agents/{agent}/reset-enrollment', [InventoryAgentsController::class, 'resetEnrollment'])->name('agents.reset-enrollment');
```

- [ ] **Step 4: Implement**

Add to `app/Http/Controllers/Admin/Inventory/AgentsController.php`:

```php
public function resetEnrollment(Agent $agent): RedirectResponse
{
    $code = $this->registry->resetEnrollment($agent);

    return back()->with([
        'success' => "Enrollment reset for '{$agent->name}'.",
        'enrollment_code' => $code,
        'enrolled_agent_name' => $agent->name,
    ]);
}
```

- [ ] **Step 5: Run to verify pass**

Run: `./vendor/bin/pest tests/Feature/Scheduler/AgentsControllerTest.php`
Expected: PASS

- [ ] **Step 6: Commit**

```bash
git add app/Http/Controllers/Admin/Inventory/AgentsController.php routes/admin.php tests/Feature/Scheduler/AgentsControllerTest.php
git commit -m "feat: add admin Reset Enrollment action for lost-token recovery"
```

---

### Task 13: `Agents.vue` — Add Agent form, enrollment-code modal, Reset button, Pending badge

**Files:**
- Modify: `resources/js/pages/admin/Inventory/Agents.vue`
- Create: `tests/js/pages/Admin/Inventory/Agents.test.ts`

**Interfaces:**
- Consumes: `admin.inventory.agents.store`, `admin.inventory.agents.reset-enrollment` routes (Tasks 11–12); flash keys `success`/`error`/`enrollment_code`/`enrolled_agent_name`.

- [ ] **Step 1: Write the failing test**

Create `tests/js/pages/Admin/Inventory/Agents.test.ts`:

```typescript
import { describe, it, expect, vi } from 'vitest';
import { mount } from '@vue/test-utils';
import Agents from '@/pages/Admin/Inventory/Agents.vue';

const routerPost = vi.fn();

vi.mock('@inertiajs/vue3', () => ({
    Head: { template: '<div />' },
    router: { post: routerPost },
    usePage: vi.fn(() => ({ props: {} })),
}));

vi.mock('@/layouts/AdminLayout.vue', () => ({
    default: { template: '<div><slot /></div>' },
}));

globalThis.route = vi.fn((name: string, id?: any) => `/admin/inventory/${name}/${id ?? ''}`) as any;

describe('Agents.vue', () => {
    const props = {
        agents: [
            { id: 1, name: 'agent-online', status: 'online', capabilities: ['generate'], last_seen_at: '2026-07-12 10:00:00' },
            { id: 2, name: 'agent-pending', status: 'pending', capabilities: [], last_seen_at: null },
        ],
        pending_tasks: [],
    };

    it('submits the Add Agent form with the entered name', async () => {
        const wrapper = mount(Agents, { props });

        await wrapper.get('[data-testid="new-agent-name"]').setValue('agent-new-01');
        await wrapper.get('[data-testid="add-agent-submit"]').trigger('click');

        expect(routerPost).toHaveBeenCalledWith(
            '/admin/inventory/agents.store/',
            { name: 'agent-new-01' },
            expect.any(Object),
        );
    });

    it('renders a Pending status badge', () => {
        const wrapper = mount(Agents, { props });
        expect(wrapper.text()).toContain('pending');
    });

    it('shows the enrollment code modal when flash.enrollment_code is present', async () => {
        const { usePage } = await import('@inertiajs/vue3');
        (usePage as any).mockReturnValue({
            props: { flash: { enrollment_code: '1|secret-abc', enrolled_agent_name: 'agent-new-01' } },
        });

        const wrapper = mount(Agents, { props });

        expect(wrapper.text()).toContain('1|secret-abc');
    });

    it('confirms before resetting enrollment', async () => {
        vi.stubGlobal('confirm', vi.fn(() => false));

        const wrapper = mount(Agents, { props });
        await wrapper.get('[data-testid="reset-enrollment-1"]').trigger('click');

        expect(routerPost).not.toHaveBeenCalled();
    });
});
```

- [ ] **Step 2: Run to verify failure**

Run: `npm run test -- Agents.test.ts`
Expected: FAIL — `[data-testid="new-agent-name"]` etc. don't exist yet.

- [ ] **Step 3: Implement**

Replace `resources/js/pages/admin/Inventory/Agents.vue` in full:

```vue
<script setup lang="ts">
import { Head, router, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { ref, watch } from 'vue';

interface AgentItem {
    id: number;
    name: string;
    status: string;
    capabilities: string[];
    last_seen_at: string | null;
}

interface PendingTask {
    id: number;
    type: string;
    priority: number;
    required_capabilities: string[];
    attempt_count: number;
    max_attempts: number;
    created_at: string | null;
    worksheet: {
        id: number;
        title: string;
        course: {
            name: string;
            vendor: string | null;
        } | null;
    } | null;
}

const props = defineProps<{
    agents: AgentItem[];
    pending_tasks: PendingTask[];
}>();

const page = usePage();
const flashSuccess = ref<string | null>((page.props.flash as any)?.success ?? null);
const flashError = ref<string | null>((page.props.flash as any)?.error ?? null);
const enrollmentCode = ref<string | null>((page.props.flash as any)?.enrollment_code ?? null);
const enrolledAgentName = ref<string | null>((page.props.flash as any)?.enrolled_agent_name ?? null);

const dismissFlash = () => {
    flashSuccess.value = null;
    flashError.value = null;
};

watch(
    () => (page.props.flash as any),
    (flash) => {
        flashSuccess.value = flash?.success ?? null;
        flashError.value = flash?.error ?? null;
        if (flash?.enrollment_code) {
            enrollmentCode.value = flash.enrollment_code;
            enrolledAgentName.value = flash.enrolled_agent_name ?? null;
        }
    },
);

function closeEnrollmentModal() {
    enrollmentCode.value = null;
    enrolledAgentName.value = null;
}

function copyEnrollmentCode() {
    if (enrollmentCode.value) {
        navigator.clipboard?.writeText(enrollmentCode.value);
    }
}

const newAgentName = ref('');
const creatingAgent = ref(false);

function createAgent() {
    if (!newAgentName.value.trim() || creatingAgent.value) return;

    creatingAgent.value = true;
    router.post(
        route('admin.inventory.agents.store'),
        { name: newAgentName.value.trim() },
        {
            onSuccess: () => {
                newAgentName.value = '';
            },
            onFinish: () => {
                creatingAgent.value = false;
            },
        },
    );
}

const resettingAgentId = ref<number | null>(null);

function resetEnrollment(agent: AgentItem) {
    if (resettingAgentId.value !== null) return;
    if (!confirm(`Reset enrollment for '${agent.name}'? Its current token will stop working immediately.`)) return;

    resettingAgentId.value = agent.id;
    router.post(
        route('admin.inventory.agents.reset-enrollment', agent.id),
        {},
        {
            onFinish: () => {
                resettingAgentId.value = null;
            },
        },
    );
}

const selectedAgentId = ref<Record<number, number | null>>({});
const assigningTaskId = ref<number | null>(null);

function assignTask(task: PendingTask) {
    const agentId = selectedAgentId.value[task.id];
    if (!agentId || assigningTaskId.value !== null) return;

    assigningTaskId.value = task.id;
    router.post(route('admin.inventory.tasks.assign', task.id), { agent_id: agentId }, {
        onFinish: () => {
            assigningTaskId.value = null;
        },
    });
}
</script>

<template>
    <Head title="Content Agents - Management Plane" />

    <AdminLayout>
        <div class="space-y-6">
            <!-- Flash Message -->
            <div
                v-if="flashSuccess"
                class="rounded-lg p-4 text-sm font-medium flex items-center justify-between bg-emerald-50 border border-emerald-200 text-emerald-700 dark:bg-emerald-900/20 dark:border-emerald-800 dark:text-emerald-400"
            >
                <span>{{ flashSuccess }}</span>
                <button @click="dismissFlash" class="ml-4 text-emerald-500 hover:text-emerald-700 dark:text-emerald-400 dark:hover:text-emerald-300 text-lg leading-none">&times;</button>
            </div>
            <div
                v-if="flashError"
                class="rounded-lg p-4 text-sm font-medium flex items-center justify-between bg-rose-50 border border-rose-200 text-rose-700 dark:bg-rose-900/20 dark:border-rose-800 dark:text-rose-400"
            >
                <span>{{ flashError }}</span>
                <button @click="dismissFlash" class="ml-4 text-rose-500 hover:text-rose-700 dark:text-rose-400 dark:hover:text-rose-300 text-lg leading-none">&times;</button>
            </div>

            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Content Agents</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Registered execution-plane agents and tasks awaiting assignment
                </p>
            </div>

            <!-- Add Agent -->
            <div class="admin-panel bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Add Agent</h2>
                <div class="flex items-center gap-2">
                    <input
                        v-model="newAgentName"
                        data-testid="new-agent-name"
                        type="text"
                        placeholder="Agent name (e.g. m3-max-01)"
                        class="flex-1 text-sm rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white px-3 py-2"
                        @keyup.enter="createAgent"
                    />
                    <button
                        data-testid="add-agent-submit"
                        @click="createAgent"
                        :disabled="creatingAgent || !newAgentName.trim()"
                        class="px-3 py-2 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white text-sm font-medium rounded-lg transition"
                    >
                        Add Agent
                    </button>
                </div>
            </div>

            <!-- Agents Table -->
            <div class="admin-panel bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Agents</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <th class="py-3 px-4">Name</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Capabilities</th>
                                <th class="py-3 px-4">Last Seen</th>
                                <th class="py-3 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm">
                            <tr v-for="agent in agents" :key="agent.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="py-3 px-4 font-medium text-gray-900 dark:text-white">{{ agent.name }}</td>
                                <td class="py-3 px-4">
                                    <span
                                        class="px-2 py-0.5 rounded-full text-xs font-medium"
                                        :class="{
                                            'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300': agent.status === 'online',
                                            'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300': agent.status === 'busy',
                                            'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300': agent.status === 'offline',
                                            'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300': agent.status === 'pending',
                                        }"
                                    >
                                        {{ agent.status }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-xs text-gray-500 dark:text-gray-400">
                                    {{ agent.capabilities.join(', ') || '—' }}
                                </td>
                                <td class="py-3 px-4 text-xs text-gray-500 dark:text-gray-400">
                                    {{ agent.last_seen_at || 'Never' }}
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <button
                                        :data-testid="`reset-enrollment-${agent.id}`"
                                        @click="resetEnrollment(agent)"
                                        :disabled="resettingAgentId === agent.id"
                                        class="px-2.5 py-1.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 disabled:opacity-50 text-gray-700 dark:text-gray-200 text-xs font-medium rounded-lg transition"
                                    >
                                        Reset enrollment
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="agents.length === 0">
                                <td colspan="5" class="py-6 text-center text-gray-400">No agents registered yet.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pending Tasks Table -->
            <div class="admin-panel bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Pending Tasks</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <th class="py-3 px-4">Type</th>
                                <th class="py-3 px-4">Worksheet</th>
                                <th class="py-3 px-4">Priority</th>
                                <th class="py-3 px-4">Attempts</th>
                                <th class="py-3 px-4 text-right">Assign</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm">
                            <tr v-for="task in pending_tasks" :key="task.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="py-3 px-4 capitalize font-medium text-gray-900 dark:text-white">{{ task.type }}</td>
                                <td class="py-3 px-4 text-xs text-gray-500 dark:text-gray-400">
                                    <span v-if="task.worksheet">
                                        {{ task.worksheet.course?.vendor }} — {{ task.worksheet.course?.name }} / {{ task.worksheet.title }}
                                    </span>
                                    <span v-else>—</span>
                                </td>
                                <td class="py-3 px-4 text-gray-700 dark:text-gray-300">{{ task.priority }}</td>
                                <td class="py-3 px-4 text-xs text-gray-500 dark:text-gray-400">{{ task.attempt_count }} / {{ task.max_attempts }}</td>
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <select
                                            v-model="selectedAgentId[task.id]"
                                            class="text-xs rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white px-2 py-1.5"
                                        >
                                            <option :value="null">Select agent...</option>
                                            <option v-for="agent in agents" :key="agent.id" :value="agent.id">
                                                {{ agent.name }} ({{ agent.status }})
                                            </option>
                                        </select>
                                        <button
                                            @click="assignTask(task)"
                                            :disabled="assigningTaskId === task.id || !selectedAgentId[task.id]"
                                            class="px-2.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white text-xs font-medium rounded-lg transition"
                                        >
                                            <span v-if="assigningTaskId === task.id" class="animate-spin mr-1">↻</span>
                                            Assign
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="pending_tasks.length === 0">
                                <td colspan="5" class="py-6 text-center text-gray-400">No pending tasks.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Enrollment Code Modal -->
        <div v-if="enrollmentCode" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg max-w-md w-full p-6 space-y-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Enrollment code for '{{ enrolledAgentName }}'
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Copy this into the agent's config on that MacBook now — it will not be shown again.
                </p>
                <div class="flex items-center gap-2">
                    <code class="flex-1 text-xs bg-gray-100 dark:bg-gray-900 rounded-lg px-3 py-2 break-all text-gray-900 dark:text-gray-100">
                        {{ enrollmentCode }}
                    </code>
                    <button
                        @click="copyEnrollmentCode"
                        class="px-3 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 text-xs font-medium rounded-lg transition"
                    >
                        Copy
                    </button>
                </div>
                <div class="flex justify-end">
                    <button
                        @click="closeEnrollmentModal"
                        class="px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition"
                    >
                        Done
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
```

- [ ] **Step 4: Run to verify pass**

Run: `npm run test -- Agents.test.ts`
Expected: PASS

- [ ] **Step 5: Run naming lint**

Run: `npm run lint:naming`
Expected: PASS (file already PascalCase, unchanged path)

- [ ] **Step 6: Commit**

```bash
git add resources/js/pages/admin/Inventory/Agents.vue tests/js/pages/Admin/Inventory/Agents.test.ts
git commit -m "feat: add Add Agent form, enrollment-code modal, and Reset enrollment button to admin Agents page"
```

---

### Task 14: Update docs referencing the old enrollment-secret flow

**Files:**
- Modify: `docs/ARCHITECTURE.md`
- Modify: `docs/CODEBASE_GUIDE.md`
- Modify: `docs/ONBOARDING.md`
- Modify: `docs/TESTING_GUIDE.md`

No tests — documentation only.

- [ ] **Step 1: `docs/ARCHITECTURE.md`**

Replace (around line 102):

```
- **Content Agents** authenticate differently: `POST /api/agent/register` with `AGENT_ENROLLMENT_SECRET` → receives a bearer token; `AuthenticateAgent` middleware validates it on subsequent calls.
```

with:

```
- **Content Agents** authenticate differently: an admin provisions a named agent slot and issues a one-time enrollment code; `POST /api/agent/register` redeems that code for a split `{id}|{secret}` bearer token; `AuthenticateAgent` middleware validates it via `hash_equals()` on subsequent calls. See `docs/superpowers/specs/2026-07-12-content-agent-enrollment-design.md`.
```

- [ ] **Step 2: `docs/CODEBASE_GUIDE.md`**

Replace (around line 126):

```
- Notable app-specific configs: `ai.php` (LLM providers per task), `inventory.php` (Drive root, scan tuning), `privacy.php`, `audit.php`, `inertia.php`, `ziggy.php`, `services.php` (gateway keys, `agent.enrollment_secret`).
```

with:

```
- Notable app-specific configs: `ai.php` (LLM providers per task), `inventory.php` (Drive root, scan tuning), `agents.php` (heartbeat/claim/offline timing policy), `privacy.php`, `audit.php`, `inertia.php`, `ziggy.php`, `services.php` (gateway keys).
```

- [ ] **Step 3: `docs/ONBOARDING.md`**

Replace (around line 30):

```
Minimum `.env` for local work: `DB_*` (PostgreSQL), `APP_URL=http://localhost:8000`. Optional until you touch those areas: Razorpay/Stripe test keys, `GOOGLE_SHEETS_CREDENTIALS` (service-account JSON at `storage/app/google/service-account.json`), `BREVO_API_KEY`, AI provider keys (`config/ai.php`), `AGENT_ENROLLMENT_SECRET`.
```

with:

```
Minimum `.env` for local work: `DB_*` (PostgreSQL), `APP_URL=http://localhost:8000`. Optional until you touch those areas: Razorpay/Stripe test keys, `GOOGLE_SHEETS_CREDENTIALS` (service-account JSON at `storage/app/google/service-account.json`), `BREVO_API_KEY`, AI provider keys (`config/ai.php`). Content Agents enroll via an admin-issued one-time code (`admin/inventory/agents`), not an env var.
```

- [ ] **Step 4: `docs/TESTING_GUIDE.md`**

Replace (around line 27):

```
- `phpunit.xml` defines the test env: `zziippee_test` DB, `array` cache/mail, `sync` queue, auditing ON, bcrypt rounds 4, `AGENT_ENROLLMENT_SECRET=test-agent-enrollment-secret`.
```

with:

```
- `phpunit.xml` defines the test env: `zziippee_test` DB, `array` cache/mail, `sync` queue, auditing ON, bcrypt rounds 4.
```

- [ ] **Step 5: Commit**

```bash
git add docs/ARCHITECTURE.md docs/CODEBASE_GUIDE.md docs/ONBOARDING.md docs/TESTING_GUIDE.md
git commit -m "docs: update Content Agent auth references for enrollment-code flow"
```

---

### Task 15: Full quality gate

**Files:** none (verification only)

- [ ] **Step 1: Full Pest suite**

Run: `./vendor/bin/pest`
Expected: PASS, 0 failures

- [ ] **Step 2: Pint**

Run: `php artisan pint --test`
Expected: no files would be changed (if it reports files, run `php artisan pint` to fix, then re-run `pest` and commit as `style: pint formatting`)

- [ ] **Step 3: PHPStan**

Run: `./vendor/bin/phpstan`
Expected: no errors at level 6

- [ ] **Step 4: JS lint + naming + tests**

Run: `npm run lint && npm run lint:naming && npm run test`
Expected: all clean/PASS

- [ ] **Step 5: Build**

Run: `npm run build`
Expected: succeeds

- [ ] **Step 6: Final verification commit if any formatting fixes were needed**

```bash
git add -A
git commit -m "style: pint/lint formatting fixes"
```
(Skip this step entirely if Steps 2 and 4 reported no changes.)

---

## Deployment Note (not a task — read before deploying to UAT/production)

This plan edits `database/migrations/2026_07_12_000000_create_agent_tables.php` in place, per this repo's no-bolt-on migration rule, and validates it via `migrate:fresh` in dev. `uat` already has real `agents` rows, so simply deploying this migration file unchanged will not retroactively apply the rename/new columns there — Laravel's migration tracking table already marks that file as run.

CLAUDE.md's migration rules acknowledge this gap ("Environments with real data ... get new incremental migrations instead, plus targeted `migrations`-table corrections for drift") while separately listing `add_*`/`rename_*` migrations under Forbidden Practices. Reconciling those two statements is a deployment-time decision, not a coding-time one — at deploy time, decide (with the person merging this) whether to: (a) write a short-lived incremental migration that applies just the delta and is removed once every real environment has caught up, or (b) apply the schema change via a manual `ALTER TABLE` against UAT/production and correct the `migrations` table accordingly. Either way, do this deliberately and not as an automatic part of a deploy script.
