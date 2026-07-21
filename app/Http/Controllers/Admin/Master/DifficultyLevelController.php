<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\DifficultyLevel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class DifficultyLevelController extends Controller
{
    /**
     * Initialize controller middleware.
     */
    public function __construct()
    {
        $this->middleware('can:manage master data');
    }

    /**
     * Display a listing of difficulty levels.
     */
    public function index(Request $request): Response
    {
        $levels = DifficultyLevel::query()
            ->orderBy('difficulty_score')
            ->paginate(15);

        return Inertia::render('admin/master/difficulty-levels/Index', [
            'levels' => $levels,
            'filters' => [
                'search' => $request->get('search'),
            ],
        ]);
    }

    /**
     * Show the form for creating a new difficulty level.
     */
    public function create(): Response
    {
        return Inertia::render('admin/master/difficulty-levels/Create');
    }

    /**
     * Store a newly created difficulty level.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:difficulty_levels,name'],
            'description' => ['nullable', 'string'],
            'difficulty_score' => ['required', 'integer', 'min:1', 'max:5', 'unique:difficulty_levels,difficulty_score'],
            'sort_order' => ['integer', 'min:0', 'default:0'],
            'is_active' => ['boolean', 'default:true'],
        ]);

        DifficultyLevel::create($validated);

        return redirect()->route('admin.master.difficulty-levels.index')
            ->with('success', 'Difficulty level created successfully.');
    }

    /**
     * Display the specified difficulty level.
     */
    public function show(DifficultyLevel $difficultyLevel): Response
    {
        $level = $difficultyLevel->loadCount('pbqs');

        return Inertia::render('admin/master/difficulty-levels/Show', [
            'level' => $level,
        ]);
    }

    /**
     * Show the form for editing the specified difficulty level.
     */
    public function edit(DifficultyLevel $difficultyLevel): Response
    {
        return Inertia::render('admin/master/difficulty-levels/Edit', [
            'level' => $difficultyLevel,
        ]);
    }

    /**
     * Update the specified difficulty level.
     */
    public function update(Request $request, DifficultyLevel $difficultyLevel): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('difficulty_levels', 'name')->ignore($difficultyLevel->id)],
            'description' => ['nullable', 'string'],
            'difficulty_score' => ['sometimes', 'required', 'integer', 'min:1', 'max:5', Rule::unique('difficulty_levels', 'difficulty_score')->ignore($difficultyLevel->id)],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $difficultyLevel->update($validated);

        return redirect()->route('admin.master.difficulty-levels.index')
            ->with('success', 'Difficulty level updated successfully.');
    }

    /**
     * Remove the specified difficulty level.
     */
    public function destroy(DifficultyLevel $difficultyLevel): RedirectResponse
    {
        if ($difficultyLevel->pbqs()->exists()) {
            return back()
                ->with('error', 'Cannot delete difficulty level that has associated questions.');
        }

        $difficultyLevel->delete();

        return redirect()->route('admin.master.difficulty-levels.index')
            ->with('success', 'Difficulty level deleted successfully.');
    }

    /**
     * Toggle the status of a difficulty level.
     */
    public function toggleStatus(DifficultyLevel $difficultyLevel): RedirectResponse
    {
        $difficultyLevel->update(['is_active' => ! $difficultyLevel->is_active]);

        return back()
            ->with('success', 'Difficulty level status updated successfully.');
    }

    /**
     * Update sort order for multiple levels.
     */
    public function updateSortOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'levels' => ['required', 'array', 'min:1'],
            'levels.*.id' => ['required', 'exists:difficulty_levels,id'],
            'levels.*.sort_order' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($validated['levels'] as $level) {
            DifficultyLevel::where('id', $level['id'])
                ->update(['sort_order' => $level['sort_order']]);
        }

        return back()
            ->with('success', 'Sort order updated successfully.');
    }
}
