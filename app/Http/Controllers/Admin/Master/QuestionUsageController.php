<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\Usage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class QuestionUsageController extends Controller
{
    /**
     * Initialize controller middleware.
     */
    public function __construct()
    {
        $this->middleware('can:manage master data');
    }

    /**
     * Display a listing of usages.
     */
    public function index(Request $request): Response
    {
        $query = Usage::query();

        // Apply search filter
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $usages = $query->orderBy('name')->paginate(15)->withQueryString();

        return Inertia::render('admin/master/usages/Index', [
            'usages' => $usages,
            'filters' => [
                'search' => $request->get('search'),
            ],
        ]);
    }

    /**
     * Show the form for creating a new usage.
     */
    public function create(): Response
    {
        return Inertia::render('admin/master/usages/Create');
    }

    /**
     * Store a newly created usage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:usages,name'],
            'description' => ['nullable', 'string'],
        ]);

        Usage::create($validated);

        return redirect()->route('admin.master.usages.index')
            ->with('success', 'Usage created successfully.');
    }

    /**
     * Display the specified usage.
     */
    public function show(Usage $questionUsage): Response
    {
        $usage = $questionUsage;

        return Inertia::render('admin/master/usages/Show', [
            'usage' => $usage,
        ]);
    }

    /**
     * Show the form for editing the specified usage.
     */
    public function edit(Usage $questionUsage): Response
    {
        return Inertia::render('admin/master/usages/Edit', [
            'usage' => $questionUsage,
        ]);
    }

    /**
     * Update the specified usage.
     */
    public function update(Request $request, Usage $questionUsage): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('usages', 'name')->ignore($questionUsage->id)],
            'description' => ['nullable', 'string'],
        ]);

        $questionUsage->update($validated);

        return redirect()->route('admin.master.usages.index')
            ->with('success', 'Usage updated successfully.');
    }

    /**
     * Remove the specified usage.
     */
    public function destroy(Usage $questionUsage): RedirectResponse
    {
        $questionUsage->delete();

        return redirect()->route('admin.master.usages.index')
            ->with('success', 'Usage deleted successfully.');
    }
}
