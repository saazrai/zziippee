<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    /**
     * Aggregate learning stats across all products.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        // Active enrollments
        $enrollmentCount = $user->enrollments()
            ->where('status', 'active')
            ->count();

        // Completed assessments (exams + objectives)
        $completedExams = Assessment::query()
            ->where('user_id', $user->id)
            ->where('type', 'exam')
            ->where('status', 'completed')
            ->count();

        $completedObjectives = Assessment::query()
            ->where('user_id', $user->id)
            ->where('type', 'objective')
            ->where('status', 'completed')
            ->count();

        // Best and average exam scores
        $examScores = Assessment::query()
            ->where('user_id', $user->id)
            ->where('type', 'exam')
            ->where('status', 'completed')
            ->whereNotNull('score')
            ->get(['score']);

        $bestScore = $examScores->isNotEmpty() ? (int) round($examScores->max('score')) : null;
        $averageScore = $examScores->isNotEmpty() ? (int) round($examScores->avg('score')) : null;

        // Recent activity (last 30 days)
        $thirtyDaysAgo = now()->subDays(30);
        $recentAssessments = Assessment::query()
            ->where('user_id', $user->id)
            ->whereIn('status', ['in_progress', 'completed'])
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->count();

        return response()->json([
            'data' => [
                'enrollments' => [
                    'active' => $enrollmentCount,
                ],
                'assessments' => [
                    'exams_completed' => $completedExams,
                    'objectives_completed' => $completedObjectives,
                    'recent_30_days' => $recentAssessments,
                ],
                'scores' => [
                    'best_exam_score' => $bestScore,
                    'average_exam_score' => $averageScore,
                ],
            ],
        ]);
    }

    /**
     * Placeholder for notifications (no notification system exists yet).
     */
    public function notifications(Request $request): JsonResponse
    {
        return response()->json([
            'data' => [],
            'message' => 'Notifications feature coming soon.',
        ]);
    }

    /**
     * Per-product progress breakdown.
     */
    public function productProgress(Request $request): JsonResponse
    {
        $productSlug = $request->route('product');
        $product = is_string($productSlug) ? Product::where('slug', $productSlug)->firstOrFail() : $productSlug;

        // Verify enrollment
        if (! $request->user()->hasAccessToProduct($product)) {
            return response()->json([
                'error' => 'You must be enrolled in this course to view progress.',
            ], 403);
        }

        $course = $product->course;
        if (! $course) {
            return response()->json([
                'error' => 'Course not found for this product.',
            ], 404);
        }

        // Enrollment info
        $enrollment = $request->user()->enrollments()
            ->where('product_id', $product->id)
            ->where('status', 'active')
            ->first();

        if (! $enrollment) {
            return response()->json([
                'error' => 'Active enrollment not found.',
            ], 404);
        }

        // Completed assessments for this product
        $completedExams = Assessment::query()
            ->where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->where('status', 'completed')
            ->count();

        $completedObjectives = Assessment::query()
            ->where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->where('type', 'objective')
            ->where('status', 'completed')
            ->count();

        // Domain progress (based on domain assessments)
        $domainAssessments = Assessment::query()
            ->where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->where('type', 'domain')
            ->whereIn('status', ['in_progress', 'completed'])
            ->get()
            ->groupBy(fn ($a): ?int => isset($a->metadata['domain_id']) ? (int) $a->metadata['domain_id'] : null)
            ->filter(fn ($a, $domainId) => $domainId !== null);

        $domainProgress = [];
        foreach ($course->domains as $domain) {
            $assessments = $domainAssessments->get($domain->id);
            $latest = $assessments?->first();

            $domainProgress[] = [
                'domain_id' => $domain->id,
                'name' => $domain->name,
                'slug' => $domain->slug,
                'status' => $latest ? $latest->status : null,
                'score' => $latest ? $latest->score : null,
                'completed_assessments' => $assessments?->where('status', 'completed')->count() ?? 0,
            ];
        }

        // Objective progress (based on objective assessments)
        $objectiveAssessments = Assessment::query()
            ->where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->where('type', 'objective')
            ->whereIn('status', ['in_progress', 'completed'])
            ->get();

        $objectiveProgress = [];
        foreach ($course->domains as $domain) {
            $domainObjectives = $domain->objectives()->where('is_active', true)->get();
            foreach ($domainObjectives as $objective) {
                $assessments = $objectiveAssessments->where(fn ($a) => ($a->metadata['objective_id'] ?? null) == $objective->id);
                $latest = $assessments->first();

                $objectiveProgress[] = [
                    'objective_id' => $objective->id,
                    'name' => $objective->name,
                    'slug' => $objective->slug,
                    'status' => $latest ? $latest->status : null,
                    'score' => $latest ? $latest->score : null,
                    'mastery_label' => $latest ? ($latest->metadata['mastery_label'] ?? null) : null,
                    'completed_assessments' => $assessments->where('status', 'completed')->count(),
                ];
            }
        }

        return response()->json([
            'data' => [
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                ],
                'course' => [
                    'id' => $course->id,
                    'name' => $course->name,
                    'code' => $course->code,
                ],
                'enrollment' => [
                    'enrolled_at' => optional($enrollment->purchased_at ?? $enrollment->created_at)->toIso8601String(),
                ],
                'summary' => [
                    'exams_completed' => $completedExams,
                    'objectives_completed' => $completedObjectives,
                    'domains_tracked' => count($domainProgress),
                    'objectives_tracked' => count($objectiveProgress),
                ],
                'domain_progress' => $domainProgress,
                'objective_progress' => $objectiveProgress,
            ],
        ]);
    }
}
