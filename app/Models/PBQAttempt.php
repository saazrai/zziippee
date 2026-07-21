<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * PBQAttempt Model
 *
 * Tracks user submissions and results for PBQ assessments.
 * Stores answers, session state, scoring results, and attempt status.
 *
 * @property int $id
 * @property int|null $user_id
 * @property int $pbq_id FK → pbqs.id (integer)
 * @property string $status in_progress | active | submitted | graded | reviewed | expired
 * @property string $mode practice | exam | review | preview
 * @property int $current_step Current step index
 * @property int|null $time_remaining Seconds remaining (exam countdown)
 * @property array<string, mixed> $answers User answers keyed by component ID
 * @property array<string, mixed>|null $result Full scoring result
 * @property float|null $score Final score percentage
 * @property int|null $total Total possible points
 * @property int|null $correct Number correct
 * @property int|null $incorrect Number incorrect
 * @property array<string, mixed>|null $component_details Per-component scoring details
 * @property Carbon|null $started_at
 * @property Carbon|null $submitted_at
 * @property Carbon|null $graded_at
 * @property Carbon|null $reviewed_at
 * @property Carbon|null $expires_at
 * @property Carbon|null $last_saved_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class PBQAttempt extends BaseModel
{
    protected $table = 'pbq_attempts';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'pbq_id',
        'status',
        'mode',
        'current_step',
        'time_remaining',
        'answers',
        'result',
        'score',
        'total',
        'correct',
        'incorrect',
        'component_details',
        'started_at',
        'submitted_at',
        'graded_at',
        'reviewed_at',
        'expires_at',
        'last_saved_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'answers' => 'array',
        'result' => 'array',
        'component_details' => 'array',
        'score' => 'decimal:2',
        'total' => 'integer',
        'correct' => 'integer',
        'incorrect' => 'integer',
        'current_step' => 'integer',
        'time_remaining' => 'integer',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'graded_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'expires_at' => 'datetime',
        'last_saved_at' => 'datetime',
    ];

    // ── Relationships ─────────────────────────────────────────────────────────

    /**
     * The user who made this attempt.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The PBQ being attempted.
     * FK: pbq_attempts.pbq_id → pbqs.id (integer auto-increment)
     *
     * @return BelongsTo<PBQ, $this>
     */
    public function pbq(): BelongsTo
    {
        return $this->belongsTo(PBQ::class, 'pbq_id', 'id');
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeInProgress(Builder $query): Builder
    {
        return $query->where('status', 'in_progress');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeSubmitted(Builder $query): Builder
    {
        return $query->where('status', 'submitted');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeGraded(Builder $query): Builder
    {
        return $query->where('status', 'graded');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    // ── Status transitions ────────────────────────────────────────────────────

    public function markAsSubmitted(): void
    {
        $this->update([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);
    }

    public function markAsGraded(): void
    {
        $this->update([
            'status' => 'graded',
            'graded_at' => now(),
        ]);
    }

    public function markAsReviewed(): void
    {
        $this->update([
            'status' => 'reviewed',
            'reviewed_at' => now(),
        ]);
    }

    // ── Scoring ───────────────────────────────────────────────────────────────

    /**
     * Calculate score from the stored answers against the given PBQ config.
     * Returns a structured result array with per-component breakdown.
     *
     * @param  array<string, mixed>  $pbqConfig
     * @return array<string, mixed>
     */
    public function calculateScore(array $pbqConfig): array
    {
        $components = $pbqConfig['components'] ?? [];
        $scoring = $pbqConfig['scoring'] ?? [];
        $constraints = $pbqConfig['constraints'] ?? [];
        $answers = $this->answers ?? [];

        // When min_answers is set, unanswered components are skipped (not penalised)
        $hasMinAnswers = isset($constraints['min_answers']);

        $totalScore = 0;
        $maxScore = 0;
        $correctCount = 0;
        $incorrectCount = 0;
        $skippedCount = 0;
        $componentDetails = [];

        foreach ($components as $component) {
            $componentId = $component['id'];
            $correctAnswers = (array) ($component['correct_answers'] ?? []);
            $pointsPerSlot = $scoring['per_component_correct'] ?? 1;

            $componentAnswers = $answers[$componentId] ?? [];
            if (is_string($componentAnswers)) {
                $componentAnswers = $componentAnswers !== '' ? [$componentAnswers] : [];
            }
            if (! is_array($componentAnswers)) {
                $componentAnswers = [];
            }
            $answeredSet = collect($componentAnswers)->filter(fn ($a) => ! empty($a));

            $isScorable = ($component['scorable'] ?? true) !== false;

            // Non-scorable: practice-only UI; omit from breakdown and score entirely
            if (! $isScorable) {
                continue;
            }

            // Skip unanswered scorable components when a min_answers constraint is active
            if ($hasMinAnswers && $answeredSet->isEmpty()) {
                $skippedCount++;
                $componentDetails[] = [
                    'component_id' => $componentId,
                    'component_label' => $component['label'] ?? $component['description'] ?? $componentId,
                    'correct_answers' => $correctAnswers,
                    'user_answers' => $componentAnswers,
                    'is_correct' => false,
                    'is_skipped' => true,
                    'is_not_scored' => false,
                    'score' => 0,
                    'justification' => $component['justification'] ?? null,
                ];

                continue;
            }

            $maxScore += $pointsPerSlot;

            $componentScore = 0;
            $status = 'Incorrect';

            $isOrderedDragSequence = ($component['type'] ?? '') === 'drag_target'
                && ($component['ordered'] ?? false) === true;

            if ($isOrderedDragSequence) {
                $n = count($correctAnswers);
                $orderedMatches = 0;
                for ($i = 0; $i < $n; $i++) {
                    $ua = $componentAnswers[$i] ?? '';
                    $ca = $correctAnswers[$i] ?? '';
                    if ($ua !== '' && $ua === $ca) {
                        $orderedMatches++;
                    }
                }
                $filledSlots = 0;
                for ($i = 0; $i < $n; $i++) {
                    if (($componentAnswers[$i] ?? '') !== '') {
                        $filledSlots++;
                    }
                }
                if ($orderedMatches === $n && $filledSlots === $n) {
                    $componentScore = $pointsPerSlot;
                    $status = 'Correct';
                    $correctCount++;
                } elseif ($orderedMatches > 0 || $filledSlots > 0) {
                    $componentScore = ($orderedMatches / $n) * $pointsPerSlot;
                    $status = 'Partial';
                    $incorrectCount++;
                } else {
                    $incorrectCount++;
                }
            } else {
                $correctSet = collect($correctAnswers);
                $matches = $answeredSet->filter(fn ($ans) => $correctSet->contains($ans))->count();

                if ($matches === count($correctAnswers) && $matches > 0) {
                    $componentScore = $pointsPerSlot;
                    $status = 'Correct';
                    $correctCount++;
                } elseif ($matches > 0) {
                    $componentScore = ($matches / count($correctAnswers)) * $pointsPerSlot;
                    $status = 'Partial';
                    $incorrectCount++;
                } else {
                    $incorrectCount++;
                }
            }

            $totalScore += $componentScore;

            $componentDetails[] = [
                'component_id' => $componentId,
                'component_label' => $component['label'] ?? $component['description'] ?? $componentId,
                'correct_answers' => $correctAnswers,
                'user_answers' => $componentAnswers,
                'is_correct' => $status === 'Correct',
                'is_skipped' => false,
                'is_not_scored' => false,
                'score' => round($componentScore, 2),
                'justification' => $component['justification'] ?? null,
            ];
        }

        $percentage = $maxScore > 0 ? ($totalScore / $maxScore) * 100 : 0;

        return [
            'score' => round($percentage, 2),
            'total' => $maxScore,
            'totalScore' => round($totalScore, 2),
            'correct' => $correctCount,
            'incorrect' => $incorrectCount,
            'skipped' => $skippedCount,
            'details' => $componentDetails,
        ];
    }

    /**
     * Persist a scoring result onto the attempt record.
     *
     * @param  array<string, mixed>  $result
     */
    public function saveResult(array $result): void
    {
        $this->update([
            'score' => $result['score'],
            'total' => $result['total'],
            'correct' => $result['correct'],
            'incorrect' => $result['incorrect'],
            'component_details' => $result['details'],
            'result' => $result,
        ]);
    }
}
