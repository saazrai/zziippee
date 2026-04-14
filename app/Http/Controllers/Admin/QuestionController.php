<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Question;
use App\Models\QuestionType;
use App\Models\Topic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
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
            ->with(['topics.lessons', 'type', 'difficulty', 'bloom'])
            ->orderBy('id', 'desc');

        // Filter by course (via domain)
        if ($request->has('course_id') && $request->get('course_id') !== 'all') {
            $query->whereHas('topics.lessons', function ($q) use ($request) {
                $q->where('domain_id', $request->course_id);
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

        $perPage = $request->get('per_page', 20);
        $questions = $query->paginate($perPage);

        return Inertia::render('admin/questions/Index', [
            'questions' => $questions,
            'courses' => Course::orderBy('name')->get(),
            'questionTypes' => QuestionType::orderBy('name')->get(),
        ]);
    }

    /**
     * Show the import form.
     *
     * @return Response
     */
    public function import()
    {
        return Inertia::render('admin/questions/Import');
    }

    /**
     * Import questions from file.
     *
     * Accepts XLSX, XLS, or CSV files up to 10MB.
     * TODO: Implement file parsing and question import logic.
     *
     * @return RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        // TODO: Implement file parsing and question import logic
        // For now, just redirect back with success message
        return redirect()
            ->route('admin.content.questions.index')
            ->with('success', 'Questions imported successfully (Demo)');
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
        $lessons = PBQ::select('lesson_id', 'id as lesson_id_temp')
            ->where('domain_id', $request->domain_id)
            ->distinct()
            ->orderBy('lesson_id')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->lesson_id_temp,
                    'name' => 'Lesson '.$item->lesson_id_temp,
                ];
            });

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
        $topics = Topic::where('lesson_id', $request->lesson_id)
            ->orderBy('name')
            ->get();

        return response()->json($topics);
    }
}
