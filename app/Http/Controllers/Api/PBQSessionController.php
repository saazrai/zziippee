<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PBQ;
use App\Models\PBQAttempt;
use App\Services\PbqTextInputValidator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * PBQSessionController
 *
 * Handles PBQ session lifecycle for the frontend usePBQSession composable:
 *  POST   /api/pbq-sessions              Start a new session
 *  GET    /api/pbq-sessions/{id}         Load an existing session
 *  PATCH  /api/pbq-sessions/{id}/progress Auto-save progress
 *  POST   /api/pbq-sessions/{id}/submit  Submit for scoring
 */
class PBQSessionController extends Controller
{
    // ── Helpers ───────────────────────────────────────────────────────────────

    /**
     * Find a PBQ by slug.
     * Only falls back to pbq_id UUID lookup when the value is a valid UUID,
     * because PostgreSQL will reject casting a non-UUID string to the uuid column type.
     */
    private function findPBQ(string $identifier): PBQ
    {
        $query = PBQ::where('slug', $identifier);

        if (Str::isUuid($identifier)) {
            $query->orWhere('pbq_id', $identifier);
        }

        return $query->firstOrFail();
    }

    // ── Endpoints ─────────────────────────────────────────────────────────────

    /**
     * Start a new PBQ session.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pbq_id' => 'required|string',
            'mode' => 'required|in:practice,exam,review,preview',
        ]);

        $pbq = $this->findPBQ($validated['pbq_id']);

        if ($validated['mode'] !== 'preview' && ! $pbq->is_published) {
            return response()->json(['error' => 'This PBQ is not available.'], 404);
        }

        $attempt = PBQAttempt::create([
            'user_id' => Auth::id(),
            'pbq_id' => $pbq->id,
            'status' => 'active',
            'mode' => $validated['mode'],
            'answers' => [],
            'current_step' => 0,
            'started_at' => now(),
        ]);

        // Exam mode: set time limit and expiry
        if ($validated['mode'] === 'exam') {
            $seconds = ($pbq->metadata['estimated_time_minutes'] ?? 15) * 60;
            $attempt->update([
                'time_remaining' => $seconds,
                'expires_at' => now()->addSeconds($seconds),
            ]);
        }

        return response()->json([
            'success' => true,
            'session' => $attempt->fresh(),
        ], 201);
    }

    /**
     * Load an existing session.
     */
    public function show(string $id): JsonResponse
    {
        $attempt = PBQAttempt::findOrFail($id);

        if ($attempt->user_id !== Auth::id() && ! Auth::user()?->hasRole('admin')) {
            return response()->json(['error' => 'Unauthorized.'], 403);
        }

        // Expire stale exam sessions
        if ($attempt->mode === 'exam'
            && $attempt->expires_at
            && now()->greaterThan($attempt->expires_at)
            && $attempt->status === 'active'
        ) {
            $attempt->update(['status' => 'expired']);

            return response()->json(['error' => 'Session has expired.'], 410);
        }

        return response()->json([
            'success' => true,
            'session' => $attempt,
        ]);
    }

    /**
     * Save session progress (auto-save from the frontend).
     */
    public function updateProgress(Request $request, string $id): JsonResponse
    {
        $attempt = PBQAttempt::findOrFail($id);

        if ($attempt->user_id !== Auth::id() && ! Auth::user()?->hasRole('admin')) {
            return response()->json(['error' => 'Unauthorized.'], 403);
        }

        $validated = $request->validate([
            'answers' => 'required|array',
            'current_step' => 'nullable|integer|min:0',
            'time_remaining' => 'nullable|integer|min:0',
        ]);

        $attempt->update([
            'answers' => $validated['answers'],
            'current_step' => $validated['current_step'] ?? $attempt->current_step,
            'time_remaining' => $validated['time_remaining'] ?? $attempt->time_remaining,
            'last_saved_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'session' => $attempt->fresh(),
            'last_saved_at' => $attempt->last_saved_at?->toIso8601String(),
        ]);
    }

    /**
     * Submit a session for scoring.
     */
    public function submit(Request $request, string $id): JsonResponse
    {
        $attempt = PBQAttempt::findOrFail($id);

        if ($attempt->user_id !== Auth::id() && ! Auth::user()?->hasRole('admin')) {
            return response()->json(['error' => 'Unauthorized.'], 403);
        }

        if (! in_array($attempt->status, ['active', 'in_progress'])) {
            return response()->json(['error' => 'Session is not in a submittable state.'], 422);
        }

        $validated = $request->validate([
            'answers' => 'required|array',
            'time_taken' => 'nullable|integer|min:0',
        ]);

        $pbq = $attempt->pbq;

        $textInputErrors = PbqTextInputValidator::validationErrors(
            $validated['answers'],
            $pbq->components ?? []
        );
        if ($textInputErrors !== []) {
            return response()->json([
                'error' => 'Validation failed',
                'details' => $textInputErrors,
            ], 422);
        }

        // Score answers
        $attempt->answers = $validated['answers'];
        $result = $attempt->calculateScore($pbq->toArray());

        // Build the frontend-compatible result shape
        $frontendResult = [
            'score' => $result['score'],
            'total' => $result['total'],
            'correct' => $result['correct'],
            'incorrect' => $result['incorrect'],
            'breakdown' => $result['details'],  // frontend expects 'breakdown'
            'message' => $this->resultMessage($result['score']),
        ];

        // Persist everything in one update
        $attempt->update([
            'status' => 'submitted',
            'answers' => $validated['answers'],
            'score' => $result['score'],
            'total' => $result['total'],
            'correct' => $result['correct'],
            'incorrect' => $result['incorrect'],
            'component_details' => $result['details'],
            'result' => $frontendResult,
            'submitted_at' => now(),
            'graded_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'result' => $frontendResult,
            'attempt_id' => $attempt->id,
            'message' => $frontendResult['message'],
        ]);
    }

    // ── Private helpers ───────────────────────────────────────────────────────

    private function resultMessage(float $score): string
    {
        if ($score >= 80) {
            return 'Excellent! You have a strong understanding of the diagram.';
        }
        if ($score >= 60) {
            return 'Good job! There is room for improvement.';
        }
        if ($score >= 40) {
            return 'Fair. Review the concepts and try again.';
        }

        return 'Keep going. Review the diagram and try again.';
    }
}
