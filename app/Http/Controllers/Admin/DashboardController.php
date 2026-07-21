<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Question;
use App\Models\User;
use App\Models\Vendor;
use Carbon\Carbon;
use Inertia\Inertia;
use Inertia\Response;

/**
 * DashboardController
 *
 * Handles the display of the admin dashboard with comprehensive statistics
 * and analytics about users, enrollments, courses, and vendors.
 */
class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     *
     * Retrieves statistics about users, enrollments, courses, and vendors,
     * along with distribution data for enrollment status, vendor course distribution,
     * and role distribution to power the admin dashboard.
     *
     * @return Response
     */
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'new_users_today' => User::whereDate('created_at', Carbon::today())->count(),
            'new_users_week' => User::where('created_at', '>=', Carbon::now()->subWeek())->count(),

            'total_enrollments' => Enrollment::count(),
            'active_enrollments' => Enrollment::where('status', 'active')->count(),
            'enrollments_week' => Enrollment::where('purchased_at', '>=', Carbon::now()->subWeek())->count(),
            'total_courses' => Course::where('is_active', true)->count(),
            'total_vendors' => Vendor::where('is_active', true)->count(),
        ];

        $recentUsers = User::latest()
            ->take(5)
            ->get(['id', 'name', 'email', 'created_at', 'last_login_at']);

        $recentEnrollments = Enrollment::with([
            'user:id,name,email',
            'course:id,name,code',
        ])
            ->latest('purchased_at')
            ->take(5)
            ->get();

        $enrollmentStatusDistribution = Enrollment::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        $vendorCourseDistribution = Vendor::withCount('courses')
            ->where('is_active', true)
            ->orderBy('courses_count', 'desc')
            ->take(5)
            ->get(['id', 'name', 'code']);

        $roleDistribution = User::selectRaw('COUNT(users.id) as count, roles.name as role')
            ->leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->where('model_has_roles.model_type', 'App\\Models\\User')
            ->orWhereNull('model_has_roles.model_id')
            ->groupBy('roles.name')
            ->get()
            ->map(function (object $item) {
                return [
                    'role' => $item->role ?? 'No Role',
                    /** @phpstan-ignore property.notFound */
                    'count' => (int) $item->count,
                ];
            });

        $examStats = $this->buildExamStats();
        $recentExamAttempts = Assessment::query()
            ->with(['user:id,name,email', 'product:id,name'])
            ->where('type', 'exam')
            ->where('status', 'completed')
            ->latest('completed_at')
            ->take(8)
            ->get()
            ->map(fn (Assessment $attempt) => [
                'id' => $attempt->id,
                'user_name' => $attempt->user?->name,
                'product_name' => $attempt->product?->name,
                'score' => (float) ($attempt->score ?? 0),
                'duration_seconds' => (int) ($attempt->duration_seconds ?? 0),
                'completed_at' => optional($attempt->completed_at)->toIso8601String(),
            ])
            ->values()
            ->all();
        $examDomainWeaknesses = $this->buildExamDomainWeaknesses();

        return Inertia::render('admin/Dashboard', [
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'recentEnrollments' => $recentEnrollments,
            'enrollmentStatusDistribution' => $enrollmentStatusDistribution,
            'vendorCourseDistribution' => $vendorCourseDistribution,
            'roleDistribution' => $roleDistribution,
            'examStats' => $examStats,
            'recentExamAttempts' => $recentExamAttempts,
            'examDomainWeaknesses' => $examDomainWeaknesses,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildExamStats(): array
    {
        $completedAttempts = Assessment::query()
            ->where('type', 'exam')
            ->where('status', 'completed');
        $totalCompleted = (clone $completedAttempts)->count();
        $avgScore = (float) ((clone $completedAttempts)->avg('score') ?? 0);
        $avgDuration = (float) ((clone $completedAttempts)->avg('duration_seconds') ?? 0);
        $passCount = Assessment::query()
            ->leftJoin('exam_settings', 'assessments.exam_setting_id', '=', 'exam_settings.id')
            ->where('assessments.type', 'exam')
            ->where('assessments.status', 'completed')
            ->whereRaw('COALESCE(assessments.score, 0) >= COALESCE(exam_settings.passing_percentage, 70)')
            ->count();

        return [
            'total_attempts' => Assessment::query()->where('type', 'exam')->count(),
            'completed_attempts' => $totalCompleted,
            'average_score' => round($avgScore, 1),
            'pass_rate' => $totalCompleted > 0 ? round(($passCount / $totalCompleted) * 100, 1) : 0.0,
            'average_duration_seconds' => (int) round($avgDuration),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildExamDomainWeaknesses(): array
    {
        $responses = AssessmentResponse::query()
            ->with('questionable.topics.domain')
            ->where('questionable_type', Question::class)
            ->whereHas('assessment', fn ($query) => $query->where('type', 'exam')->where('status', 'completed'))
            ->latest('answered_at')
            ->take(800)
            ->get();

        $domainStats = [];
        foreach ($responses as $response) {
            $question = $response->questionable;
            if (! $question instanceof Question) {
                continue;
            }
            foreach ($question->topics as $topic) {
                $domain = $topic->domain;
                if (! $domain) {
                    continue;
                }
                $key = (string) $domain->id;
                if (! isset($domainStats[$key])) {
                    $domainStats[$key] = [
                        'id' => $domain->id,
                        'name' => $domain->name,
                        'total' => 0,
                        'correct' => 0,
                    ];
                }
                $domainStats[$key]['total']++;
                if ($response->is_correct) {
                    $domainStats[$key]['correct']++;
                }
            }
        }

        return collect($domainStats)
            ->map(function (array $item) {
                $accuracy = $item['total'] > 0 ? round(($item['correct'] / $item['total']) * 100, 1) : 0.0;

                return [
                    ...$item,
                    'accuracy' => $accuracy,
                ];
            })
            ->sortBy('accuracy')
            ->take(5)
            ->values()
            ->all();
    }
}
