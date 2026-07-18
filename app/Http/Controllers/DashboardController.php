<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Objective;
use Illuminate\Support\Facades\Auth;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the user's dashboard.
     */
    public function index(): Response
    {
        $user = Auth::user();

        $enrollments = $user->enrollments()
            ->where('status', 'active')
            ->with(['course:id,name,code', 'product:id,name,slug'])
            ->orderByDesc('created_at')
            ->get();

        $completedExams = Assessment::query()
            ->where('user_id', $user->id)
            ->where('type', 'exam')
            ->where('status', 'completed')
            ->get(['id', 'score']);

        $recentResults = Assessment::query()
            ->where('user_id', $user->id)
            ->whereIn('type', ['exam', 'objective'])
            ->where('status', 'completed')
            ->whereNotNull('completed_at')
            ->with('product:id,name,slug')
            ->orderByDesc('completed_at')
            ->limit(5)
            ->get();

        $objectivesById = Objective::query()
            ->whereIn('id', $recentResults
                ->where('type', 'objective')
                ->map(fn (Assessment $a) => $a->metadata['objective_id'] ?? null)
                ->filter()
                ->unique())
            ->get(['id', 'name', 'slug'])
            ->keyBy('id');

        return inertia('dashboard/Index', [
            'enrollments' => $enrollments->map(fn ($enrollment) => [
                'id' => $enrollment->id,
                'course' => [
                    'name' => $enrollment->course?->name,
                    'code' => $enrollment->course?->code,
                ],
                'product' => $enrollment->product ? [
                    'name' => $enrollment->product->name,
                    'slug' => $enrollment->product->slug,
                ] : null,
                'enrolled_at' => optional($enrollment->purchased_at ?? $enrollment->created_at)->toIso8601String(),
            ])->values(),
            'stats' => [
                'enrolledCourses' => $enrollments->count(),
                'examsCompleted' => $completedExams->count(),
                'bestScore' => $completedExams->isNotEmpty() ? (int) round($completedExams->max('score')) : null,
                'averageScore' => $completedExams->isNotEmpty() ? (int) round($completedExams->avg('score')) : null,
            ],
            'recentResults' => $recentResults->map(function (Assessment $assessment) use ($objectivesById) {
                $objective = $assessment->type === 'objective'
                    ? $objectivesById->get($assessment->metadata['objective_id'] ?? null)
                    : null;

                $url = null;
                if ($assessment->product) {
                    $url = $assessment->type === 'exam'
                        ? route('learn.exams.results', [$assessment->product->slug, $assessment->id])
                        : ($objective
                            ? route('learn.objectives.test.review', [$assessment->product->slug, $objective->slug, $assessment->id])
                            : null);
                }

                return [
                    'id' => $assessment->id,
                    'type' => $assessment->type,
                    'label' => $assessment->type === 'exam' ? 'Practice Exam' : ($objective?->name ?? 'Practice Quiz'),
                    'product' => $assessment->product?->name,
                    'score' => (int) round($assessment->score ?? 0),
                    'correct' => $assessment->correct_answers,
                    'total' => $assessment->total_questions,
                    'completed_at' => optional($assessment->completed_at)->toIso8601String(),
                    'url' => $url,
                ];
            })->values(),
        ]);
    }
}
