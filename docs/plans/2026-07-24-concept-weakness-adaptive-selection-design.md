# Concept-Weakness-Weighted Adaptive Question Selection — Design

**Generated:** 2026-07-24
**Purpose:** Bias adaptive practice question selection toward a learner's weaker concepts *across sessions*, while still allowing occasional review of mastered concepts, without adding AI/LLM inference or a new architectural layer.

---

## Problem

Today, `AdaptivePracticeService`/`QuestionPoolService` selection is:
- **Within-session only**: `nextQuestion()` steps difficulty up/down based on the last answer and excludes only question IDs already asked *in this assessment* (`AdaptivePracticeService.php:340`).
- **Uniform at the concept level**: `QuestionPoolService::randomIdForObjectiveAtDifficulty()` picks uniformly at random among all published, non-exam questions at a difficulty for an objective — it has no notion of which underlying concept a question belongs to, or how the learner has historically performed on that concept.

Result: a concept the learner has already mastered is exactly as likely to be re-served as one they consistently miss, and nothing carries over between sessions. This design adds a weakness signal per `(user, concept)` and uses it to bias — not replace — the existing random selection.

Out of scope: `LearnerProficiencyService::bandForScore()` (learner-facing proficiency band) and `AdaptivePracticeService::computeMastery()` (session difficulty tier) are untouched. Per existing project rules, mastery tier must never be surfaced as proficiency, and this new weakness score must never be surfaced as either — it is purely an internal selection weight.

---

## Design Decisions

### 1. Weakness score formula (recency-weighted, smoothed accuracy)

**Decision:** A pure function, no DB access, so it's unit-testable in isolation:

```php
/**
 * @param  array<int, array{correct: bool, age_days: float}>  $attempts
 */
function conceptWeakness(
    array $attempts,
    float $priorMean = 0.7,      // assumed accuracy with zero data — "average until proven otherwise"
    float $priorStrength = 2.0,  // virtual decayed attempts behind the prior
    float $halfLifeDays = 14.0,  // an attempt's influence halves every 14 days
    float $epsilon = 0.05,       // floor so a 100%-accuracy concept can still resurface
): float {
    $weightedCorrect = 0.0;
    $weightedTotal = 0.0;
    foreach ($attempts as $a) {
        $w = 0.5 ** ($a['age_days'] / $halfLifeDays);
        $weightedCorrect += $w * ($a['correct'] ? 1 : 0);
        $weightedTotal += $w;
    }

    $smoothedAccuracy = ($weightedCorrect + $priorStrength * $priorMean)
        / ($weightedTotal + $priorStrength);

    return max($epsilon, 1 - $smoothedAccuracy);
}
```

**Reasoning:**
- **Time-decay instead of sequential EMA**: exponential decay by age is commutative (order of attempts doesn't matter to the math), so it can be computed as a single weighted sum over whatever rows are fetched — no need to replay history in chronological order. Same "recent performance matters more" property as EMA/Leitner, simpler to implement and test.
- **Bayesian shrinkage (`priorStrength`)**: a concept with 1 wrong attempt would otherwise score as 100% weak; blending toward `priorMean` prevents one unlucky answer from dominating the sampling weight.
- **Epsilon floor**: guarantees spaced review — a concept can be de-prioritized but never fully excluded, so mastery isn't "permanent" and can be re-checked occasionally.
- All four constants are named parameters (not magic numbers) so they can be tuned from one place later.

### 2. Storage: on-the-fly, no new table for v1

**Decision:** Compute weakness scores per session-start (or per next-question call) from existing `AssessmentResponse` rows. Do **not** add a rollup table yet.

**Reasoning:**
- Per-objective concept counts are small (tens, not thousands); one query joining `AssessmentResponse → Assessment (user_id) → Question → concepts` per session is sub-millisecond and not a hot path (it runs once per question, same frequency as the existing `randomIdForObjectiveAtDifficulty` query).
- Avoids a schema migration and an incremental-update code path for a v1 that hasn't been measured yet — consistent with not building for hypothetical scale.
- **Revisit trigger**: if profiling shows this aggregate becoming expensive (e.g. very long-lived accounts with thousands of responses per objective), add `create_concept_masteries_table` (`user_id`, `concept_id`, `weighted_correct`, `weighted_total`, `last_answered_at`) updated incrementally wherever an `AssessmentResponse` is written, and swap the query for a row read. No call-site changes needed elsewhere if this happens later — it's isolated to `ConceptMasteryService`.

### 3. New canonical service: `ConceptMasteryService`

**Decision:** New service, same shape/precedent as `LearnerProficiencyService`.

```php
final class ConceptMasteryService
{
    /** @return array<int, float> concept_id => weakness (0..1) */
    public function weaknessScoresForUser(int $userId, int $objectiveId): array;

    /** pure function from Decision 1, exposed for unit testing */
    public function conceptWeakness(array $attempts, ...): float;
}
```

`weaknessScoresForUser()`:
1. Resolve concept IDs for the objective (topics → concepts, same join pattern already used in `QuestionPoolService::forObjective`).
2. One query: `AssessmentResponse` joined to `Assessment` (`user_id = $userId`) and to `Question` (`questionable_type = Question::class`), joined to `concepts` via the existing morph-to-many pivot, selecting `concept_id, is_correct, answered_at`. **Filter `whereNotNull('answered_at')`.** `assessment_responses.answered_at` is nullable ("when the user submitted their answer") and `is_correct` defaults to `false` (`2026_04_30_020700_create_assessment_responses_table.php:26,49`) — a row can exist for a question that was only *presented*, not yet answered. Without this filter such rows would silently count as wrong attempts and inflate weakness.
3. Group rows by `concept_id` in PHP, compute `age_days = now()->diffInDays(answered_at)` per row, call `conceptWeakness()` per group.
4. Concepts with zero rows get `conceptWeakness([])` → resolves to `1 - priorMean` (cold-start neutral weakness), so unseen concepts aren't starved or over-sampled relative to seen ones.

### 4. Weighted question selection

**Decision:** New method alongside the existing uniform one — do not change `randomIdForObjectiveAtDifficulty`'s behavior/signature (it's used elsewhere, e.g. `firstQuestion()` before any answer history exists).

```php
// QuestionPoolService
public function weightedIdForObjectiveAtDifficulty(
    int $objectiveId,
    int $difficultyId,
    array $excludeIds,
    array $weaknessByConceptId,   // from ConceptMasteryService
    ?callable $needlePicker = null, // (int $totalWeight): int — test seam only; production omits it
): ?int;

/**
 * Deterministic cumulative-weight selection given an explicit needle. No randomness —
 * this is the piece that's actually unit-testable with fixed inputs/outputs.
 *
 * @param  array<int, array{id:int, weight:int}>  $weightedIds  positive integer weights
 */
private function pickByCumulativeWeight(array $weightedIds, int $needle): ?int
{
    $cumulative = 0;
    foreach ($weightedIds as $item) {
        $cumulative += $item['weight'];
        if ($needle <= $cumulative) {
            return $item['id'];
        }
    }

    return $weightedIds === [] ? null : $weightedIds[array_key_last($weightedIds)]['id'];
}
```

Algorithm:
1. Fetch candidate question IDs at the difficulty exactly as `randomIdForObjectiveAtDifficulty` does today, but also eager-load each question's mapped `concept_id`s.
2. Per-question weight = **max** weakness across its mapped concepts (not average) — if a question touches one weak and one strong concept, we still want its weak-concept value; averaging would dilute the signal. Questions with no concept mapping get the neutral default weight `1 - priorMean` (0.3), matching the cold-start value rather than an arbitrary constant.
3. Quantize float weights to integer "weight points" (`max(1, round(weight * 1000))`), sum to `$totalWeight`, then draw `$needle = $needlePicker ? $needlePicker($totalWeight) : random_int(1, $totalWeight)` and delegate to `pickByCumulativeWeight()`. This is the same shape as `ExamQuestionSelectionService::pickDomainByWeight()`, split into a randomness-producing outer call and a deterministic inner one — the split is the fix for the P1 test-flakiness issue below, not a stylistic choice.
4. If the candidate set is empty at this difficulty, cascade exactly as today (`cascadeOrder()` in `AdaptivePracticeService`) — unchanged.

**Reasoning:** Reuses the exact weighting idiom already proven in this codebase for domain-blueprint weighting, just applied to concepts derived from performance instead of an editorial `weight_percentage` column. Keeps `QuestionPoolService` as the single place that knows how to turn "a set of candidate IDs + weights" into a pick. The `$needlePicker` seam is intentionally minimal — an optional callable, `null` in every production call site, only ever supplied by tests — not a general Randomizer-injection redesign.

### 5. Integration point in `AdaptivePracticeService`

**Decision:** Thread `$userId` through the existing private `questionAtDifficulty()` (line 489), its public caller `firstQuestion()`, and `nextQuestion()` — and fix `recordAnswer()`'s internal call to `nextQuestion()`, which is the one call site that will not compile/will null-out silently if missed.

```php
// firstQuestion(Objective $objective, int $userId): ?Question
// nextQuestion(Objective $objective, array $adaptiveState, bool $lastCorrect, int $userId): ?Question

private function questionAtDifficulty(int $objectiveId, int $targetDifficulty, array $excludeIds, int $userId): ?Question
{
    $weakness = app(ConceptMasteryService::class)->weaknessScoresForUser($userId, $objectiveId);

    foreach ($this->cascadeOrder($targetDifficulty) as $difficulty) {
        $id = $this->pool->weightedIdForObjectiveAtDifficulty($objectiveId, $difficulty, $excludeIds, $weakness);
        if ($id !== null) {
            return Question::with(['type:id,name'])->find($id);
        }
    }

    return null;
}
```

**The call site that must change (`AdaptivePracticeService.php:158`):** `recordAnswer()` already has `$assessment` in scope, which carries `user_id`. Rather than adding a new parameter to `recordAnswer()`'s public signature (it has two existing callers — see below — that don't pass one today), derive the user ID from the assessment already passed in:

```php
// recordAnswer(), inside the `if (! $isDone)` branch — was:
//   $nextQuestion = $this->nextQuestion($objective, $updatedMetadata, $isCorrect);
// becomes:
$nextQuestion = $this->nextQuestion($objective, $updatedMetadata, $isCorrect, (int) $assessment->user_id);
```

**Reasoning:** Difficulty stepping, convergence detection (`convergenceReached()`), and stopping rules (`isDone()`) are untouched — the weakness weighting only changes *which question at a given difficulty* gets served, not *when* the session ends or how difficulty moves.

**Actual caller inventory** (verified against current code, not assumed): the adaptive engine is only entered/continued from two places —
- `ObjectivesController::start()` (`app/Http/Controllers/Learn/ObjectivesController.php:83`) calls `firstQuestion($objective)` → needs `auth()->id()` added as a second argument.
- `Api\V1\PracticeController::startObjective()` (`app/Http/Controllers/Api/V1/PracticeController.php:29`) calls `firstQuestion($objective)` → same fix, `auth()->id()`.
- Both controllers' answer-submission actions (`ObjectivesController.php:328`, `PracticeController.php:548`) call `recordAnswer($assessment, ...)`, which internally drives `nextQuestion()` — fixed once, inside `recordAnswer()`, per the snippet above. Neither call site needs to change.

`DomainsController` and `Api\V1\ExamController` do **not** call `firstQuestion`/`nextQuestion`/`recordAnswer` at all — they only use `finalizeLinearAssessment()`, `buildReviewQuestions()`, and `scorePercentage()` (linear/exam-review helpers on the same service), or read `ExamState` directly from `LinearPracticeEngine`. They're unrelated to this change and out of scope, not integration points.

**Not in scope for this pass:** `LinearPracticeEngine`/domain tests. That engine pulls a batch up front for a fixed-length quiz and is architecturally different (no per-question adaptive loop); wiring weakness weighting into it, if wanted, is a separate follow-up once this is validated on adaptive practice.

---

## Testing Strategy (TDD order)

1. **Unit — `ConceptMasteryService::conceptWeakness()`** (no DB): pure-function table tests —
   - no attempts → `1 - priorMean`
   - all-correct, recent → low weakness, floored at `epsilon` if it would hit 0
   - all-incorrect, recent → weakness near 1
   - old wrong answers decay toward the prior as `age_days` grows
   - single wrong attempt doesn't spike weakness to 1.0 (shrinkage working)
2. **Feature — `ConceptMasteryServiceTest`** (`RefreshDatabase`): build curriculum via existing `setupCurriculum()`-style factories (see `tests/Feature/QuestionPoolServiceTest.php`), create `AssessmentResponse` rows across two concepts with different correctness/ages for a user, assert `weaknessScoresForUser()` ranks the concept with worse/more-recent misses higher.
3. **Weight computation and selection — fully deterministic, no `random_int()` in any assertion path.** A 1.0-vs-`epsilon` skew still leaves the low-weight candidate reachable through `random_int()`; asserting "the higher-weight candidate is returned" on a single real draw is a flake with nonzero failure probability, not a deterministic test, and a single-candidate setup only exercises the fallback/empty-cascade path, not weighting. Instead:
   - **Unit-test weight derivation** directly (given a question's mapped concept IDs + a `weaknessByConceptId` map, assert the computed integer weight equals `max()` of the mapped concepts' weakness quantized, and equals the neutral default for an unmapped question) — pure function, no randomness.
   - **Unit-test `pickByCumulativeWeight()`** directly with explicit needle values, no real randomness involved: `needle = 1` → first item; `needle` = exactly the lower boundary's cumulative weight → that item (boundary is inclusive, `<=`); `needle` = boundary + 1 → the next item; `needle = totalWeight` → last item. This is what actually proves the cumulative-weight logic is correct, independent of `random_int()`.
   - **One deterministic integration test** on `weightedIdForObjectiveAtDifficulty()` against a real DB-backed candidate set, using the `$needlePicker` test seam (e.g. `fn ($total) => 1` and `fn ($total) => $total`) to force the low-end and high-end draw and assert the exact expected question ID both times — covers the full weight-computation → selection pipeline without depending on `random_int()`'s actual output.
   - Production behavior (the real `random_int()` draw) is intentionally left unasserted on *which* ID it returns — only that it returns a member of the candidate set — since asserting more than that about a genuine random draw is exactly the flakiness this fixes.
4. **Feature — `AdaptivePracticeServiceTest`/`ObjectivesControllerTest` additions**: cross-session carryover is proved by chaining two already-deterministic facts rather than one flaky end-to-end random test — (a) `ConceptMasteryServiceTest` (item 2) already proves `weaknessScoresForUser()` correctly reflects two sessions of skewed history, and (b) `QuestionPoolServiceTest` (item 3) already proves `weightedIdForObjectiveAtDifficulty()` honors a given weakness map via the needle seam. At the `AdaptivePracticeService` layer, mock/spy `ConceptMasteryService`/`QuestionPoolService` to assert `questionAtDifficulty()` passes the second session's real `$userId` through and forwards whatever weakness map comes back — no additional randomness seam needed at this layer, since the layers below it are already covered deterministically.
5. Regression: existing `QuestionPoolServiceTest` and `ObjectivesControllerTest` cases must keep passing unchanged — `randomIdForObjectiveAtDifficulty` and `firstQuestion`'s pre-history behavior are untouched.

---

## Migration Path

No schema migration for v1 (Decision 2). If/when a rollup table is added later, it will be `create_concept_masteries_table` per this project's migration rules (new table, not a bolt-on), populated by backfilling from existing `AssessmentResponse` history the first time it's introduced.

---

## Performance Notes

- New query per question-selection call: one join across `AssessmentResponse`/`Assessment`/`Question`/`concepts` scoped to one user + one objective's concept set — same order of magnitude as the existing candidate-question query it sits next to.
- No network calls, no ML inference, no added latency class — this is arithmetic over rows already being fetched for other purposes.
- If this ever needs to be cheaper, the escape hatch is the rollup table in Decision 2, not a change to the algorithm.

---

## Summary

- ✅ No AI/LLM — weighted random sampling over a recency-decayed, shrinkage-smoothed accuracy score (Leitner/Elo-flavored, not novel research)
- ✅ Reuses an existing idiom (`ExamQuestionSelectionService::pickDomainByWeight`'s cumulative-weight pick) rather than inventing a new one
- ✅ One new service (`ConceptMasteryService`), one new method on `QuestionPoolService`, a threaded parameter through `AdaptivePracticeService` — no new architectural layer
- ✅ No migration for v1; clear, isolated escape hatch if profiling later says otherwise
- ✅ Fully TDD-able: the core formula is a pure function before any DB code is written
