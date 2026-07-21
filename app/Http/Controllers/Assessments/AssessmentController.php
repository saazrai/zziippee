<?php

namespace App\Http\Controllers\Assessments;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class AssessmentController extends Controller
{
    /**
     * Display the assessments dashboard.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        $assessments = collect();
        if ($user && method_exists($user, 'assessments')) {
            $assessments = $user->assessments()
                ->with(['assessmentResponses'])
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();
        }

        $availableAssessments = [
            'diagnostic' => [
                'title' => 'Diagnostic Assessment',
                'description' => 'Evaluate your current knowledge level',
                'duration' => '45-60 minutes',
                'questions' => 50,
            ],
            'practice' => [
                'title' => 'Practice Tests',
                'description' => 'Test your knowledge on specific topics',
                'duration' => '30-45 minutes',
                'questions' => 25,
            ],
            'exam' => [
                'title' => 'Full Exam Simulation',
                'description' => 'Complete exam experience with time limits',
                'duration' => '3-4 hours',
                'questions' => 150,
            ],
            'domain' => [
                'title' => 'Domain Tests',
                'description' => 'Focus on specific knowledge domains',
                'duration' => '20-30 minutes',
                'questions' => 20,
            ],
        ];

        $statistics = [
            'total_assessments' => $assessments->count(),
            'average_score' => $assessments->avg('score') ?? 0,
            'best_score' => $assessments->max('score') ?? 0,
            'last_assessment' => $assessments->first()?->created_at,
            'improvement_rate' => $this->calculateImprovementRate($assessments),
        ];

        return Inertia::render('Assessments/Index', [
            'assessments' => $assessments,
            'availableAssessments' => $availableAssessments,
            'statistics' => $statistics,
        ]);
    }

    /**
     * Calculate improvement rate based on assessment history.
     *
     * @param  Collection<int, \App\Models\Assessment>  $assessments
     */
    private function calculateImprovementRate(Collection $assessments): float
    {
        if ($assessments->count() < 2) {
            return 0;
        }

        $firstScore = $assessments->last()->score ?? 0;
        $lastScore = $assessments->first()->score ?? 0;

        if ($firstScore == 0) {
            return 0;
        }

        return round((($lastScore - $firstScore) / $firstScore) * 100, 1);
    }
}
