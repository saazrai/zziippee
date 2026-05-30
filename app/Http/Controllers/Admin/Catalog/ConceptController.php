<?php

namespace App\Http\Controllers\Admin\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ConceptRequest;
use App\Models\Concept;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ConceptController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Concept::query()->withCount('topics');

        if ($search = $request->input('search')) {
            $query->where('name', 'ilike', "%{$search}%");
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }
        if ($courseId = $request->integer('course_id', 0)) {
            $query->whereHas('topics', fn ($q) =>
                $q->whereHas('objective', fn ($q2) =>
                    $q2->whereHas('domain', fn ($q3) =>
                        $q3->where('course_id', $courseId)
                    )
                )
            );
        }

        $paginator = $query
            ->with('topics.objective.domain.course')
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        $paginator->getCollection()->transform(function (Concept $concept): Concept {
            $concept->course_codes = $concept->topics
                ->map(fn ($t) => $t->objective?->domain?->course?->code)
                ->filter()
                ->unique()
                ->sort()
                ->values()
                ->implode(', ');
            $concept->makeHidden('topics');
            return $concept;
        });

        $concepts = $paginator;
        $courses = Course::orderBy('name')->get(['id', 'name']);

        return Inertia::render('Admin/Catalog/concepts/Index', [
            'concepts' => $concepts,
            'courses'  => $courses,
            'filters'  => $request->only(['search', 'status', 'course_id']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Catalog/concepts/Edit', [
            'concept'          => null,
            'topicsTree'       => [],
            'selectedByCourse' => [],
        ]);
    }

    public function store(ConceptRequest $request): RedirectResponse
    {
        $concept = Concept::create([
            'name'      => $request->input('name'),
            'canonical_concept' => $request->input('canonical_concept'),
            'is_active' => $request->boolean('is_active', true),
        ]);
        $this->syncTopics($concept, $request->input('topic_ids', []));

        return redirect()->route('admin.catalog.concepts.index')->with('success', 'Concept created.');
    }

    public function edit(Concept $concept): Response
    {
        $selectedByCourse = [];
        foreach ($concept->topics()->with('objective.domain')->get() as $topic) {
            $courseId = $topic->objective?->domain?->course_id;
            if ($courseId) {
                $selectedByCourse[(string) $courseId] = $topic->id;
            }
        }

        return Inertia::render('Admin/Catalog/concepts/Edit', [
            'concept'          => $concept,
            'topicsTree'       => $this->buildTopicsTree(),
            'selectedByCourse' => $selectedByCourse,
        ]);
    }

    public function update(ConceptRequest $request, Concept $concept): RedirectResponse
    {
        $concept->update([
            'name'      => $request->input('name'),
            'canonical_concept' => $request->input('canonical_concept'),
            'is_active' => $request->boolean('is_active', $concept->is_active),
        ]);
        $this->syncTopics($concept, $request->input('topic_ids', []));

        return redirect()->route('admin.catalog.concepts.index')->with('success', 'Concept updated.');
    }

    public function updateDetails(Request $request, Concept $concept): JsonResponse
    {
        $validated = $request->validate([
            'name'      => ['sometimes', 'required', 'string', 'max:255'],
            'canonical_concept' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
        $concept->update($validated);
        return response()->json(['ok' => true, 'slug' => $concept->fresh()->slug]);
    }

    public function assignTopic(Request $request, Concept $concept): JsonResponse
    {
        $validated = $request->validate([
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'topic_id'  => ['nullable', 'integer', 'exists:topics,id'],
        ]);

        // Get all topic IDs belonging to this course
        $courseTopicIds = DB::table('topics')
            ->join('objectives', 'topics.objective_id', '=', 'objectives.id')
            ->join('domains', 'objectives.domain_id', '=', 'domains.id')
            ->where('domains.course_id', $validated['course_id'])
            ->pluck('topics.id')
            ->toArray();

        // Detach any existing assignment for this course
        if ($courseTopicIds) {
            $concept->topics()->detach($courseTopicIds);
        }

        // Attach the new topic if provided (not "None")
        if ($validated['topic_id']) {
            $maxOrder = DB::table('topic_concept')
                ->where('topic_id', $validated['topic_id'])
                ->max('order') ?? 0;
            $concept->topics()->attach($validated['topic_id'], ['order' => $maxOrder + 1]);
        }

        return response()->json(['ok' => true]);
    }

    public function destroy(Concept $concept): RedirectResponse
    {
        $concept->delete();

        return redirect()->back()->with('success', 'Concept deleted.');
    }

    public function toggleStatus(Concept $concept): RedirectResponse
    {
        $concept->is_active = ! $concept->is_active;
        $concept->save();

        return redirect()->back()->with('success', 'Concept status updated.');
    }


    public function importForm(int $courseId): Response
    {
        return Inertia::render('Admin/Catalog/concepts/Import', [
            'courseId' => $courseId,
        ]);
    }

    private function buildTopicsTree(): array
    {
        return Course::with([
            'domains'                     => fn ($q) => $q->orderBy('number'),
            'domains.objectives'          => fn ($q) => $q->orderBy('number')->orderBy('order'),
            'domains.objectives.topics'   => fn ($q) => $q->select('topics.id', 'topics.name', 'topics.objective_id', 'topics.order')->orderBy('order'),
        ])
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($course) => [
                'id'      => $course->id,
                'name'    => $course->name,
                'domains' => $course->domains->map(fn ($domain) => [
                    'id'         => $domain->id,
                    'name'       => $domain->name,
                    'objectives' => $domain->objectives->map(fn ($obj) => [
                        'id'     => $obj->id,
                        'label'  => $obj->number ? "{$obj->number} — {$obj->code}" : $obj->code,
                        'topics' => $obj->topics->map(fn ($topic) => [
                            'id'   => $topic->id,
                            'name' => $topic->name,
                        ])->values()->all(),
                    ])->values()->all(),
                ])->values()->all(),
            ])->all();
    }

    private function syncTopics(Concept $concept, array $topicIds): void
    {
        $current  = $concept->topics()->pluck('topics.id')->toArray();
        $toDetach = array_diff($current, $topicIds);
        $toAttach = array_diff($topicIds, $current);

        if ($toDetach) {
            $concept->topics()->detach($toDetach);
        }

        foreach ($toAttach as $topicId) {
            $maxOrder = DB::table('topic_concept')
                ->where('topic_id', $topicId)
                ->max('order') ?? 0;
            $concept->topics()->attach($topicId, ['order' => $maxOrder + 1]);
        }
    }
}
