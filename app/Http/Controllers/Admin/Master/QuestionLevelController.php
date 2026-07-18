<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\QuestionLevel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class QuestionLevelController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('manage master data');

        $query = QuestionLevel::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('code', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        $levels = $query
            ->orderBy('level')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('admin/master/question-levels/Index', [
            'levels' => $levels,
            'filters' => $request->only(['search']),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage master data');

        return Inertia::render('admin/master/question-levels/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage master data');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:question_levels,name'],
            'code' => ['required', 'string', 'max:50', 'unique:question_levels,code'],
            'description' => ['nullable', 'string'],
            'level' => ['required', 'integer', 'min:1', 'max:6', 'unique:question_levels,level'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $validated['is_active'] ?? true;

        QuestionLevel::create($validated);

        return redirect()->route('admin.master.question-levels.index')
            ->with('success', 'Question level created successfully.');
    }

    public function show(QuestionLevel $questionLevel): Response
    {
        $this->authorize('manage master data');

        $level = [
            ...$questionLevel->toArray(),
            'questions_count' => 0,
        ];

        return Inertia::render('admin/master/question-levels/Show', [
            'level' => $level,
        ]);
    }

    public function edit(QuestionLevel $questionLevel): Response
    {
        $this->authorize('manage master data');

        return Inertia::render('admin/master/question-levels/Edit', [
            'level' => $questionLevel,
        ]);
    }

    public function update(Request $request, QuestionLevel $questionLevel): RedirectResponse
    {
        $this->authorize('manage master data');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:question_levels,name,'.$questionLevel->id],
            'code' => ['required', 'string', 'max:50', 'unique:question_levels,code,'.$questionLevel->id],
            'description' => ['nullable', 'string'],
            'level' => ['required', 'integer', 'min:1', 'max:6', 'unique:question_levels,level,'.$questionLevel->id],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $validated['is_active'] ?? false;
        $questionLevel->update($validated);

        return redirect()->route('admin.master.question-levels.index')
            ->with('success', 'Question level updated successfully.');
    }

    public function destroy(QuestionLevel $questionLevel): RedirectResponse
    {
        $this->authorize('manage master data');

        $questionLevel->delete();

        return redirect()->route('admin.master.question-levels.index')
            ->with('success', 'Question level deleted successfully.');
    }

    public function toggleStatus(QuestionLevel $questionLevel): JsonResponse
    {
        $this->authorize('manage master data');

        $questionLevel->update(['is_active' => ! $questionLevel->is_active]);

        return response()->json(['success' => true, 'is_active' => $questionLevel->is_active]);
    }

    public function updateSortOrder(Request $request): RedirectResponse
    {
        $this->authorize('manage master data');

        $validated = $request->validate([
            'levels' => ['required', 'array', 'min:1'],
            'levels.*.id' => ['required', 'exists:question_levels,id'],
            'levels.*.sort_order' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($validated['levels'] as $level) {
            QuestionLevel::where('id', $level['id'])->update(['sort_order' => $level['sort_order']]);
        }

        return redirect()->route('admin.master.question-levels.index')
            ->with('success', 'Sort order updated successfully.');
    }
}
