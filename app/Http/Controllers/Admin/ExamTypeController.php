<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExamSetting;
use App\Models\ExamType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Response;

/**
 * ExamTypeController
 *
 * Manages exam types in the system.
 * Exam types define the structure and configuration for different
 * assessment formats (e.g., multiple choice, practical, oral).
 */
class ExamTypeController extends Controller
{
    /**
     * Display a listing of exam types.
     *
     * @return Response
     */
    public function index()
    {
        $examTypes = ExamType::orderBy('name')->get();

        return inertia('admin/exam-types/Index', [
            'examTypes' => $examTypes,
        ]);
    }

    /**
     * Show the form for creating a new exam type.
     *
     * @return Response
     */
    public function create()
    {
        return inertia('admin/exam-types/Create');
    }

    /**
     * Store a newly created exam type.
     *
     * Creates a new exam type with the provided name, code,
     * description, and optional configuration.
     *
     * @return RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:exam_types',
            'description' => 'required|string',
            'configuration' => 'nullable',
            'is_active' => 'boolean',
        ]);

        $validated['configuration'] = $this->normalizeConfiguration($validated['configuration'] ?? null);
        $this->validateConfigurationKeys($validated['configuration']);
        $validated['is_active'] = $validated['is_active'] ?? true;

        ExamType::create($validated);

        return redirect()->route('admin.exam-types.index')
            ->with('success', 'Exam type created successfully.');
    }

    /**
     * Display a specific exam type.
     *
     * Shows exam type details along with associated exam settings.
     *
     * @return Response
     */
    public function show(ExamType $examType)
    {
        return inertia('admin/exam-types/Show', [
            'examType' => $examType->load('examSettings'),
        ]);
    }

    /**
     * Show the form for editing a specific exam type.
     *
     * @return Response
     */
    public function edit(ExamType $examType)
    {
        return inertia('admin/exam-types/Edit', [
            'examType' => $examType,
        ]);
    }

    /**
     * Update a specific exam type.
     *
     * Updates the name, code, description, and configuration
     * of an existing exam type.
     *
     * @return RedirectResponse
     */
    public function update(Request $request, ExamType $examType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:exam_types,code,'.$examType->id,
            'description' => 'required|string',
            'configuration' => 'nullable',
            'is_active' => 'boolean',
        ]);

        $validated['configuration'] = $this->normalizeConfiguration($validated['configuration'] ?? null);
        $this->validateConfigurationKeys($validated['configuration']);
        $validated['is_active'] = $validated['is_active'] ?? true;

        $examType->update($validated);

        return redirect()->route('admin.exam-types.index')
            ->with('success', 'Exam type updated successfully.');
    }

    /**
     * Delete a specific exam type.
     *
     * @return RedirectResponse
     */
    public function destroy(ExamType $examType)
    {
        $isReferenced = ExamSetting::withTrashed()->where('exam_type_id', $examType->id)->exists();
        if ($isReferenced) {
            return redirect()->route('admin.exam-types.index')
                ->with('error', 'Cannot delete this exam type because it is referenced by exam settings. Deactivate it instead.');
        }

        $examType->delete();

        return redirect()->route('admin.exam-types.index')
            ->with('success', 'Exam type deleted successfully.');
    }

    /**
     * Toggle the active status of an exam type.
     *
     * Quick action to enable or disable an exam type.
     *
     * @return RedirectResponse
     */
    public function toggleStatus(ExamType $examType)
    {
        $examType->update([
            'is_active' => ! $examType->is_active,
        ]);

        return back()->with('success', 'Exam type status updated successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function normalizeConfiguration(mixed $configuration): array
    {
        if ($configuration === null || $configuration === '') {
            return [];
        }

        if (is_array($configuration)) {
            return $configuration;
        }

        if (is_string($configuration)) {
            $decoded = json_decode($configuration, true);
            if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
                throw ValidationException::withMessages([
                    'configuration' => 'Configuration must be a valid JSON object.',
                ]);
            }

            return $decoded;
        }

        throw ValidationException::withMessages([
            'configuration' => 'Configuration must be a JSON object.',
        ]);
    }

    /**
     * @param  array<string, mixed>  $configuration
     */
    private function validateConfigurationKeys(array $configuration): void
    {
        $allowedKeys = [
            'adaptive_questioning',
            'pre_selected_question_set',
            'navigation_allowed',
            'can_review_skip_questions',
            'scoring_basis',
            'question_selection_method',
            'difficulty_adaptation',
            'randomize_order',
            'allow_backtrack',
            'show_question_palette',
            'loft_style',
            'irt_enabled',
            'stopping_criteria',
        ];

        $unknownKeys = array_diff(array_keys($configuration), $allowedKeys);
        if (! empty($unknownKeys)) {
            throw ValidationException::withMessages([
                'configuration' => 'Unsupported configuration keys: '.implode(', ', $unknownKeys),
            ]);
        }
    }
}
