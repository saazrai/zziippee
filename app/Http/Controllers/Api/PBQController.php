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
 * PBQ (Performance-Based Question) API Controller
 *
 * - GET  /api/pbqs              List all active PBQs
 * - GET  /api/pbqs/{slug}       Get a single PBQ by slug
 * - POST /api/pbqs/{slug}/submit Submit answers and receive scored results
 * - GET  /api/pbqs/{slug}/attempts Attempt history (admin: all; user: own)
 */
class PBQController extends Controller
{
    // ── Helpers ───────────────────────────────────────────────────────────────

    /**
     * Find a PBQ by its human-readable slug.
     * Only falls back to pbq_id UUID lookup when the value is a valid UUID,
     * because PostgreSQL will reject casting a non-UUID string to the uuid column type.
     */
    private function findBySlug(string $slug): PBQ
    {
        $query = PBQ::where('slug', $slug);

        if (Str::isUuid($slug)) {
            $query->orWhere('pbq_id', $slug);
        }

        return $query->firstOrFail();
    }

    // ── Endpoints ─────────────────────────────────────────────────────────────

    /**
     * List all active PBQs.
     */
    public function index(Request $request): JsonResponse
    {
        $query = PBQ::query();

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        } else {
            $query->active();
        }

        $pbqs = $query->paginate($request->input('per_page', 10));

        return response()->json([
            'pbqs' => $pbqs->items(),
            'total' => $pbqs->total(),
            'page' => $pbqs->currentPage(),
            'per_page' => $pbqs->perPage(),
            'last_page' => $pbqs->lastPage(),
        ]);
    }

    /**
     * Get a single PBQ by slug.
     */
    public function show(string $slug): JsonResponse
    {
        $pbq = $this->findBySlug($slug);

        if (! $pbq->is_published) {
            return response()->json(['error' => 'This PBQ is not available.'], 404);
        }

        return response()->json([
            'pbq' => $pbq,
            'metadata' => [
                'instructions' => $pbq->instructions,
                'estimatedTime' => ($pbq->metadata['estimated_time_minutes'] ?? 15).' minutes',
            ],
        ]);
    }

    /**
     * Submit answers for a PBQ and return scored results.
     *
     * Accepts flat answers map:  { "componentId": ["selected_value", ...] }
     */
    public function submit(Request $request, string $slug): JsonResponse
    {
        $validated = $request->validate([
            'answers' => 'required|array',
            'time_taken' => 'nullable|integer|min:0',
        ]);

        $pbq = $this->findBySlug($slug);
        $user = Auth::user();

        // Validate unique_options constraint
        if ($pbq->constraints['unique_options'] ?? false) {
            $allValues = collect($validated['answers'])->flatten()->filter()->all();
            if (count($allValues) !== count(array_unique($allValues))) {
                return response()->json([
                    'error' => 'Validation failed',
                    'details' => ['Each option can only be used once.'],
                ], 422);
            }
        }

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

        // Create or update the attempt
        $attempt = PBQAttempt::updateOrCreate(
            [
                'user_id' => $user?->id,
                'pbq_id' => $pbq->id,
                'status' => 'in_progress',
            ],
            [
                'answers' => $validated['answers'],
                'mode' => 'practice',
                'started_at' => now(),
            ]
        );

        // Score the submission
        $result = $attempt->calculateScore($pbq->toArray());

        // Persist the scored result
        $attempt->saveResult($result);
        $attempt->markAsSubmitted();
        $attempt->markAsGraded();

        return response()->json([
            'success' => true,
            'message' => $this->resultMessage($result['score']),
            'result' => [
                'score' => $result['score'],
                'total' => $result['total'],
                'correct' => $result['correct'],
                'incorrect' => $result['incorrect'],
                'breakdown' => $result['details'],
                'message' => $this->resultMessage($result['score']),
            ],
        ]);
    }

    /**
     * Attempt history for a PBQ.
     * Admin: all users; authenticated user: own attempts only.
     */
    public function attempts(string $slug, Request $request): JsonResponse
    {
        $pbq = $this->findBySlug($slug);
        $query = PBQAttempt::where('pbq_id', $pbq->id);

        if (! Auth::user()?->hasRole('admin')) {
            $query->where('user_id', Auth::id());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $attempts = $query->latest()->paginate($request->input('per_page', 10));

        return response()->json([
            'attempts' => $attempts->items(),
            'total' => $attempts->total(),
            'page' => $attempts->currentPage(),
        ]);
    }

    /**
     * All attempts by the authenticated user across all PBQs.
     */
    public function userAttempts(Request $request): JsonResponse
    {
        $query = PBQAttempt::where('user_id', Auth::id())
            ->with(['pbq:id,slug,title,type']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $attempts = $query->latest()->paginate($request->input('per_page', 10));

        return response()->json([
            'attempts' => $attempts->items(),
            'total' => $attempts->total(),
            'page' => $attempts->currentPage(),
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
