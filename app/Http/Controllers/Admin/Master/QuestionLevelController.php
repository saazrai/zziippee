<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\QuestionLevel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class QuestionLevelController extends Controller
{
    /**
     * Initialize controller middleware.
     */
    public function __construct()
    {
        $this->middleware('can:manage master data');
    }

    /**
     * Display a listing of question levels.
     */
    public function index(Request $request): Response
    {
        $levels = QuestionLevel::query()
            ->where('is_active', true)
            ->orderBy('level')
            ->paginate(15);

        return Inertia::render('admin/master/question-levels/Index', [
            'levels' => $levels,
            'filters' => [
                'search' => $request->get('search'),
            ],
        ]);
    }

    /**
     * Show the form for creating a new question level.
     */
    public function create(): Response
    {
        return Inertia::render('admin/master/question-levels/Create');
    }

    /**
     * Store a newly created question level.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:question_levels,name'],
            'code' => ['required', 'string', 'max:50', 'unique:question_levels,code'],
            'description' => ['nullable', 'string'],
            'level' => ['required', 'integer', 'min:1', 'max:6', 'unique:question_levels,level'],
            'sort_order' => ['integer', 'min:0', 'default:0'],
            'is_active' => ['boolean', 'default:true'],
        ]);

        QuestionLevel::create($validated);

        return redirect()->route('admin.master.question-levels.index')
            ->with('success', 'Question level created successfully.');
    }

    /**
     * Display the specified question level.
     */
    public function show(QuestionLevel $questionLevel): Response
    {
        $level = $questionLevel->loadCount('questions');

        return Inertia::render('admin/master/question-levels/Show', [
            'level' => $level,
        ]);
    }

    /**
     * Show the form for editing the specified question level.
     */
    public function edit(QuestionLevel $questionLevel): Response
    {
        return Inertia::render('admin/master/question-levels/Edit', [
            'level' => $questionLevel,
        ]);
    }

    /**
     * Update the specified question level.
     */
    public function update(Request $request, QuestionLevel $questionLevel): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255', 'unique:question_levels,name,'.$questionLevel->id],
            'code' => ['sometimes', 'required', 'string', 'max:50', 'unique:question_levels,code,'.$questionLevel->id],
            'description' => ['nullable', 'string'],
            'level' => ['sometimes', 'required', 'integer', 'min:1', 'max:6', 'unique:question_levels,level,'.$questionLevel->id],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $questionLevel->update($validated);

        return redirect()->route('admin.master.question-levels.index')
            ->with('success', 'Question level updated successfully.');
    }

    /**
     * Remove the specified question level.
     */
    public function destroy(QuestionLevel $questionLevel): RedirectResponse
    {
        if ($questionLevel->questions()->any()) {
            return back()
                ->with('error', 'Cannot delete question level that has associated questions.');
        }

        $questionLevel->delete();

        return redirect()->route('admin.master.question-levels.index')
            ->with('success', 'Question level deleted successfully.');
    }

    /**
     * Toggle the status of a question level.
     */
    public function toggleStatus(QuestionLevel $questionLevel): RedirectResponse
    {
        $questionLevel->update(['is_active' => ! $questionLevel->is_active]);

        return back()
            ->with('success', 'Question level status updated successfully.');
    }

    /**
     * Update sort order for multiple levels.
     */
    public function updateSortOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'levels' => ['required', 'array', 'min:1'],
            'levels.*.id' => ['required', 'exists:question_levels,id'],
            'levels.*.sort_order' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($validated['levels'] as $level) {
            QuestionLevel::where('id', $level['id'])
                ->update(['sort_order' => $level['sort_order']]);
        }

        return back()
            ->with('success', 'Sort order updated successfully.');
    }
}
