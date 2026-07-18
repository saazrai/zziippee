<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\QuestionType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class QuestionTypeController extends Controller
{
    /**
     * Initialize controller middleware.
     */
    public function __construct()
    {
        $this->middleware('can:manage master data');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $query = QuestionType::query();

        // Apply filters
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', '%'.$request->search.'%')
                    ->orWhere('code', 'LIKE', '%'.$request->search.'%')
                    ->orWhere('description', 'LIKE', '%'.$request->search.'%');
            });
        }

        if ($request->status && $request->status !== 'all') {
            $isActive = $request->status === 'active';
            $query->where('is_active', $isActive);
        }

        // Get results and transform data for Vue components
        $questionTypes = $query->orderBy('id')->get()->transform(function ($item) {
            return [
                'id' => $item->id,
                'code' => $item->code,
                'name' => $item->name,
                'description' => $item->description,
                'status' => $item->is_active ? 'active' : 'inactive',
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
            ];
        });

        return Inertia::render('admin/master/question-types/Index', [
            'questionTypes' => ['data' => $questionTypes],
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('admin/master/question-types/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:10|unique:question_types,code',
            'name' => 'required|string|max:255|unique:question_types,name',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        // Map to original table structure
        QuestionType::create([
            'code' => $validated['code'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'is_active' => $validated['status'] === 'active',
        ]);

        return redirect()->route('admin.master.question-types.index')
            ->with('success', 'Question type created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(QuestionType $questionType): Response
    {
        return Inertia::render('admin/master/question-types/Show', [
            'questionType' => $questionType,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(QuestionType $questionType): Response
    {
        return Inertia::render('admin/master/question-types/Edit', [
            'questionType' => $questionType,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $questionType = QuestionType::findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|max:10|unique:question_types,code,'.$id,
            'name' => 'required|string|max:255|unique:question_types,name,'.$id,
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        // Map to original table structure
        $questionType->update([
            'code' => $validated['code'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'is_active' => $validated['status'] === 'active',
        ]);

        return redirect()->route('admin.master.question-types.index')
            ->with('success', 'Question type updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $questionType = QuestionType::findOrFail($id);
        $questionType->delete();

        return redirect()->route('admin.master.question-types.index')
            ->with('success', 'Question type deleted successfully.');
    }
}
