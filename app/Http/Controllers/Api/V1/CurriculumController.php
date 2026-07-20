<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Domain;
use App\Models\Objective;
use App\Models\Product;
use App\Services\CourseOutlineService;
use App\Services\CurriculumQueryService;
use App\Services\LearnerProficiencyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CurriculumController extends Controller
{
    public function __construct(
        private readonly CurriculumQueryService $curriculumQuery,
        private readonly CourseOutlineService $courseOutline,
        private readonly LearnerProficiencyService $learnerProficiency,
    ) {}

    /**
     * Display the user's dashboard with enrollments and recent results.
     */
    public function dashboard(): JsonResponse
    {
        $user = request()->user();

        return response()->json(['data' => $this->curriculumQuery->getDashboardData($user)]);
    }

    /**
     * List all active enrollments for the authenticated user.
     */
    public function enrollments(): JsonResponse
    {
        $user = request()->user();

        return response()->json(['data' => $this->curriculumQuery->getActiveEnrollments($user)->all()]);
    }

    /**
     * Display the learn product home page with course outline and stats.
     */
    public function courseHome(Request $request): JsonResponse
    {
        $productSlug = $request->route('product');
        $product = is_string($productSlug) ? Product::where('slug', $productSlug)->firstOrFail() : $productSlug;

        $course = $product->course()->firstOrFail();
        $stats = $this->curriculumQuery->getProductCourseStats($product);

        return response()->json([
            'data' => [
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'description' => $product->description,
                    'short_description' => $product->short_description,
                    'types' => $this->curriculumQuery->getProductTypes($product),
                ],
                'course' => [
                    'id' => $course->id,
                    'name' => $course->name,
                    'code' => $course->code,
                    'domains' => $this->courseOutline->forProduct($product)['domains'],
                ],
                'progress' => [
                    'completed_lessons' => 0,
                    'total_lessons' => $stats['totalLessons'],
                ],
                'stats' => $stats,
                // Same flat map objectives() returns — keyed "{scope_type}:{scope_id}"
                // (course|domain|objective) — the Course Home screen only needs the
                // "course:{$course->id}" entry, but the shape stays consistent everywhere
                // proficiency is exposed rather than trimming it down per endpoint.
                'proficiency' => $this->learnerProficiency->summaryForProduct((int) $request->user()->id, (int) $product->id),
            ],
        ]);
    }

    /**
     * List domains with lesson counts and latest assessments.
     */
    public function domains(Request $request): JsonResponse
    {
        $productSlug = $request->route('product');
        $product = is_string($productSlug) ? Product::where('slug', $productSlug)->firstOrFail() : $productSlug;

        $course = $product->course()->firstOrFail();

        return response()->json([
            'data' => [
                'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
                'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
                'domains' => $this->curriculumQuery->getDomainsList($product, includeObjectives: true),
                'latestAssessments' => $this->curriculumQuery->getLatestDomainAssessments($product, $request->user()),
            ],
        ]);
    }

    /**
     * Display domain detail with assessment history and question count.
     */
    public function domainDetail(Request $request, string $productSlug, Domain $domain): JsonResponse
    {
        $product = Product::where('slug', $productSlug)->firstOrFail();

        $course = $product->course()->firstOrFail();
        $detail = $this->curriculumQuery->getDomainDetailData($product, $domain, $request->user());

        return response()->json([
            'data' => [
                'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
                'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
                'domain' => ['id' => $domain->id, 'number' => $domain->number, 'name' => $domain->name, 'slug' => $domain->slug],
                'assessment' => $detail['assessmentData'],
                'totalQuestions' => $detail['totalQuestions'],
                'completedAssessments' => $detail['completedCount'],
                'averageScore' => $detail['bestScore'],
            ],
        ]);
    }

    /**
     * List objectives with mastery levels and question counts.
     */
    public function objectives(Request $request): JsonResponse
    {
        $productSlug = $request->route('product');
        $product = is_string($productSlug) ? Product::where('slug', $productSlug)->firstOrFail() : $productSlug;

        $course = $product->course()->firstOrFail();
        $data = $this->curriculumQuery->getObjectivesList($product, $request->user());

        return response()->json([
            'data' => [
                'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
                'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
                'domains' => $data['domainsWithObjectives'],
                'latestAssessments' => $data['latestAssessmentsWithResponses'],
                'latestCompletedAssessments' => $data['latestCompletedAssessmentsWithResponses'],
                'proficiency' => $data['proficiency'],
            ],
        ]);
    }

    /**
     * Display objective detail with assessment history and mastery info.
     */
    public function objectiveDetail(Request $request, string $productSlug, Objective $objective): JsonResponse
    {
        $product = Product::where('slug', $productSlug)->firstOrFail();

        $course = $product->course()->firstOrFail();
        $domain = $objective->domain;
        $detail = $this->curriculumQuery->getObjectiveDetailData($product, $objective, $request->user());

        return response()->json([
            'data' => [
                'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
                'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
                'domain' => ['id' => $domain->id, 'number' => $domain->number, 'name' => $domain->name, 'slug' => $domain->slug],
                'objective' => ['id' => $objective->id, 'number' => $objective->number, 'name' => $objective->name, 'slug' => $objective->slug],
                'assessment' => $detail['assessmentData'],
                'totalQuestions' => $detail['totalQuestions'],
                'completedAssessments' => $detail['completedCount'],
                'bestScore' => $detail['bestScore'],
                'topics' => $detail['topics'],
                'adaptiveBounds' => $detail['adaptiveBounds'],
            ],
        ]);
    }

    /**
     * Full attempt history for one objective — every attempt (resumable or
     * completed), not just the latest. Mirrors the web Attempts page.
     */
    public function objectiveAttempts(Request $request, string $productSlug, Objective $objective): JsonResponse
    {
        $product = Product::where('slug', $productSlug)->firstOrFail();
        $domain = $objective->domain;
        $history = $this->curriculumQuery->getObjectiveAttemptHistory($product, $objective, $request->user());

        return response()->json([
            'data' => [
                'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
                'domain' => ['id' => $domain->id, 'number' => $domain->number, 'name' => $domain->name, 'slug' => $domain->slug],
                'objective' => ['id' => $objective->id, 'number' => $objective->number, 'name' => $objective->name, 'slug' => $objective->slug],
                'attempts' => $history['attempts'],
                'summary' => $history['summary'],
            ],
        ]);
    }
}
