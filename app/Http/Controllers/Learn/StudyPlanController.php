<?php

namespace App\Http\Controllers\Learn;

use App\Http\Controllers\Controller;
use App\Models\Domain;
use App\Models\Lesson;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;

class StudyPlanController extends Controller
{
    /**
     * Display study plan for a product
     */
    public function index(Product $product): Response
    {
        return Inertia::render('learn/study-plan/Dashboard', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => $this->courseOutlineForProduct($product),
            'studyPlan' => null,
            'insights' => null,
            'weeklySchedule' => [],
            'todaySchedule' => [],
            'adaptationAvailable' => false,
        ]);
    }

    /**
     * Domains → lessons → topics for learner navigation.
     */
    /**
     * @return array<string, mixed>
     */
    protected function courseOutlineForProduct(Product $product): array
    {
        $course = $product->course()->firstOrFail();
        $domains = Domain::where('course_id', $course->id)
            ->orderBy('number')
            ->orderBy('name')
            ->get();

        $lessons = Lesson::query()
            ->join('lesson_topic', 'lesson_topic.lesson_id', '=', 'lessons.id')
            ->join('topics', 'topics.id', '=', 'lesson_topic.topic_id')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->whereIn('objectives.domain_id', $domains->pluck('id'))
            ->select('lessons.*', 'objectives.domain_id')
            ->orderBy('lessons.number')
            ->orderBy('lessons.code')
            ->distinct()
            ->get()
            ->groupBy('domain_id');

        return [
            'id' => $course->id,
            'name' => $course->name,
            'code' => $course->code,
            'domains' => $domains->map(function ($domain) use ($lessons) {
                $domainLessons = ($lessons[$domain->id] ?? collect())->map(function ($lesson) {
                    return [
                        'id' => $lesson->id,
                        'number' => $lesson->number ?? 0,
                        'code' => $lesson->code,
                        'name' => $lesson->name,
                        'slug' => $lesson->slug,
                    ];
                })->values()->all();

                return [
                    'id' => $domain->id,
                    'number' => $domain->number,
                    'name' => $domain->name,
                    'slug' => $domain->slug,
                    'lessons' => $domainLessons,
                ];
            })->values()->all(),
        ];
    }
}
