<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bloom;
use App\Models\Course;
use App\Models\DifficultyLevel;
use App\Models\Domain;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuestionType;
use App\Models\Topic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * QuestionController
 *
 * Handles question management in the admin panel.
 * Provides filtering by course, lesson, topic, type, and status,
 * as well as bulk import functionality.
 */
class QuestionController extends Controller
{
    /**
     * Display a listing of questions.
     *
     * Retrieves paginated questions with filtering options:
     * - Course (via domain)
     * - Lesson (via domain)
     * - Topic
     * - Question type
     * - Status (draft/published/retired)
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $query = Question::query()
            ->with(['topics.lessons', 'type', 'difficulty', 'bloom', 'usages'])
            ->orderBy('id');

        // Filter by course (via domain)
        if ($request->has('course_id') && $request->get('course_id') !== 'all') {
            $query->whereHas('topics.lessons', function ($q) use ($request) {
                $q->where('lessons.course_id', $request->course_id);
            });
        }

        // Filter by lesson (via domain)
        if ($request->has('lesson_id') && $request->get('lesson_id') !== 'all') {
            $query->whereHas('topics.lessons', function ($q) use ($request) {
                $q->where('lessons.id', $request->get('lesson_id'));
            });
        }

        // Filter by topic
        if ($request->has('topic_id') && $request->get('topic_id') !== 'all') {
            $query->whereHas('topics', function ($q) use ($request) {
                $q->where('id', $request->get('topic_id'));
            });
        }

        // Filter by type
        if ($request->has('type_id') && $request->get('type_id') !== 'all') {
            $query->where('type_id', $request->get('type_id'));
        }

        // Filter by status
        if ($request->has('status') && $request->get('status') !== 'all') {
            $statusMap = [
                'draft' => 'draft',
                'published' => 'published',
                'retired' => 'retired',
            ];
            if (isset($statusMap[$request->get('status')])) {
                $query->where('status', $statusMap[$request->get('status')]);
            }
        }

        $perPage = $request->get('per_page', 50);
        $questions = $query->paginate($perPage);

        return Inertia::render('admin/questions/Index', [
            'questions' => $questions,
            'courses' => Course::orderBy('name')->get(),
            'questionTypes' => QuestionType::orderBy('name')->get(),
            'filters' => [
                'course_id' => $request->get('course_id'),
                'domain_id' => $request->get('domain_id'),
                'lesson_id' => $request->get('lesson_id'),
                'topic_id' => $request->get('topic_id'),
                'type_id' => $request->get('type_id'),
                'status' => $request->get('status'),
                'per_page' => (int) $perPage,
            ],
        ]);
    }

    /**
     * Show the import form.
     *
     * @return Response
     */
    public function import()
    {
        return Inertia::render('admin/questions/Import', [
            'courses' => Course::select('id', 'code', 'name')->orderBy('name')->get(),
        ]);
    }

    /**
     * Show a specific question.
     *
     * @return Response
     */
    public function show(string|int $id)
    {
        $question = Question::with(['topics.lessons', 'type', 'difficulty', 'bloom'])
            ->findOrFail($id);

        $previousQuestionId = Question::query()
            ->where('id', '<', $question->id)
            ->orderByDesc('id')
            ->value('id');

        $nextQuestionId = Question::query()
            ->where('id', '>', $question->id)
            ->orderBy('id')
            ->value('id');

        return Inertia::render('admin/questions/Show', [
            'question' => $question,
            'previousQuestionId' => $previousQuestionId,
            'nextQuestionId' => $nextQuestionId,
        ]);
    }

    /**
     * Preview a question in learner-style interactive mode (no persistence).
     *
     * @return Response
     */
    public function preview(string|int $id)
    {
        $question = Question::with(['topics.lessons', 'type', 'difficulty', 'bloom'])
            ->findOrFail($id);

        $previousQuestionId = Question::query()
            ->where('id', '<', $question->id)
            ->orderByDesc('id')
            ->value('id');

        $nextQuestionId = Question::query()
            ->where('id', '>', $question->id)
            ->orderBy('id')
            ->value('id');

        return Inertia::render('admin/questions/Preview', [
            'question' => $question,
            'previousQuestionId' => $previousQuestionId,
            'nextQuestionId' => $nextQuestionId,
        ]);
    }

    /**
     * Show the edit form for a specific question.
     *
     * @return Response
     */
    public function edit(string|int $id)
    {
        $question = Question::with(['topics', 'type', 'difficulty', 'bloom'])
            ->findOrFail($id);

        return Inertia::render('admin/questions/Edit', [
            'question' => $question,
            'courses' => Course::orderBy('name')->get(),
            'topics' => Topic::orderBy('name')->get(['id', 'name']),
            'questionTypes' => QuestionType::orderBy('name')->get(),
            'difficultyLevels' => DifficultyLevel::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('difficulty_score')
                ->get(['id', 'name']),
            'blooms' => Bloom::query()
                ->where('is_active', true)
                ->orderBy('id')
                ->get(['id', 'name']),
            'selectedTopics' => $question->topics->pluck('id')->values(),
        ]);
    }

    /**
     * Get domains for a specific course.
     *
     * AJAX endpoint for course selection dropdown.
     *
     * @return JsonResponse
     */
    public function domainsByCourse(Request $request)
    {
        $domains = Domain::where('course_id', $request->course_id)
            ->orderBy('name')
            ->get();

        return response()->json($domains);
    }

    /**
     * Get lessons for a specific domain.
     *
     * AJAX endpoint for lesson selection dropdown.
     *
     * @return JsonResponse
     */
    public function lessonsByDomain(Request $request)
    {
        $courseId = $request->integer('course_id');
        if (! $courseId && $request->filled('domain_id')) {
            $courseId = Domain::query()
                ->whereKey($request->integer('domain_id'))
                ->value('course_id');
        }

        $lessons = Lesson::query()
            ->when($courseId, fn ($q) => $q->where('course_id', $courseId))
            ->orderBy('number')
            ->get(['id', 'number', 'name']);

        return response()->json($lessons);
    }

    /**
     * Get topics for a specific lesson.
     *
     * AJAX endpoint for topic selection dropdown.
     *
     * @return JsonResponse
     */
    public function topicsByLesson(Request $request)
    {
        $topics = Topic::query()
            ->join('lesson_topic', 'lesson_topic.topic_id', '=', 'topics.id')
            ->where('lesson_topic.lesson_id', $request->lesson_id)
            ->orderBy('name')
            ->select('topics.*')
            ->get();

        return response()->json($topics);
    }
}
