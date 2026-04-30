<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\ExamSetting;
use App\Models\ExamType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Response;

/**
 * ExamSettingController
 *
 * Manages exam settings configuration for courses.
 * Allows setting question counts, durations, passing percentages,
 * attempt limits, and randomization options per course and exam type.
 */
class ExamSettingController extends Controller
{
    /**
     * Display a listing of exam settings.
     *
     * Retrieves all exam settings with associated course and exam type
     * information, formatted for display in the admin interface.
     *
     * @return Response
     */
    public function index()
    {
        $examSettings = ExamSetting::with(['course', 'examType'])
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($setting) {
                return [
                    'id' => $setting->id,
                    'course_id' => $setting->course_id,
                    'course_name' => $setting->course->name ?? 'N/A',
                    'course_code' => $setting->course->code ?? 'N/A',
                    'exam_type_id' => $setting->exam_type_id,
                    'exam_type' => $setting->examType->name ?? 'N/A',
                    'question_count' => $setting->question_count,
                    'duration_minutes' => $setting->duration_minutes,
                    'duration_for_humans' => $setting->duration_for_humans,
                    'passing_percentage' => $setting->passing_percentage,
                    'max_attempts' => $setting->max_attempts,
                    'has_unlimited_attempts' => $setting->has_unlimited_attempts,
                    'cooldown_minutes' => $setting->cooldown_minutes,
                    'randomize_questions' => $setting->randomize_questions,
                    'randomize_answers' => $setting->randomize_answers,
                    'show_results' => $setting->show_results,
                    'show_correct_answers' => $setting->show_correct_answers,
                    'allow_review' => $setting->allow_review,
                    'is_active' => $setting->is_active,
                    'is_available' => $setting->is_available,
                    'available_from' => $setting->available_from?->toISOString(),
                    'available_until' => $setting->available_until?->toISOString(),
                    'created_at' => $setting->created_at->toISOString(),
                    'updated_at' => $setting->updated_at->toISOString(),
                ];
            });

        return inertia('admin/exam-settings/Index', [
            'examSettings' => $examSettings,
        ]);
    }

    /**
     * Show the form for creating a new exam setting.
     *
     * Provides a list of active courses and exam types for selection,
     * along with default setting values.
     *
     * @return Response
     */
    public function create()
    {
        return inertia('admin/exam-settings/Create', [
            'courses' => Course::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'code']),
            'examTypes' => ExamType::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name']),
            'defaultSettings' => [
                'question_count' => 100,
                'duration_minutes' => 180,
                'passing_percentage' => 70,
                'max_attempts' => 3,
                'cooldown_minutes' => 0,
                'randomize_questions' => true,
                'randomize_answers' => true,
                'show_results' => true,
                'show_correct_answers' => false,
                'allow_review' => true,
                'is_active' => true,
            ],
        ]);
    }

    /**
     * Store a newly created exam setting.
     *
     * Creates a new exam setting for a specific course and exam type
     * with validated configuration parameters.
     *
     * @return RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'policy_overrides' => 'nullable|array',
            'question_count' => 'required|integer|min:1|max:500',
            'duration_minutes' => 'required|integer|min:1|max:600',
            'passing_percentage' => 'required|integer|min:0|max:100',
            'max_attempts' => 'required|integer|min:0|max:100',
            'cooldown_minutes' => 'required|integer|min:0',
            'randomize_questions' => 'boolean',
            'randomize_answers' => 'boolean',
            'show_results' => 'boolean',
            'show_correct_answers' => 'boolean',
            'allow_review' => 'boolean',
            'available_from' => 'nullable|date',
            'available_until' => 'nullable|date|after:available_from',
            'is_active' => 'boolean',
            'exam_type_id' => [
                'required',
                'exists:exam_types,id',
                Rule::unique('exam_settings')->where(fn ($query) => $query->where('course_id', $request->course_id)),
            ],
        ]);

        $validated['is_active'] = $validated['is_active'] ?? true;
        $validated['randomize_questions'] = $validated['randomize_questions'] ?? true;
        $validated['randomize_answers'] = $validated['randomize_answers'] ?? true;
        $validated['show_results'] = $validated['show_results'] ?? true;
        $validated['show_correct_answers'] = $validated['show_correct_answers'] ?? false;
        $validated['allow_review'] = $validated['allow_review'] ?? true;
        $validated['policy_overrides'] = $validated['policy_overrides'] ?? [];

        ExamSetting::create($validated);

        return redirect()->route('admin.exam-settings.index')
            ->with('success', 'Exam settings created successfully.');
    }

    /**
     * Display a specific exam setting.
     *
     * @return Response
     */
    public function show(ExamSetting $examSetting)
    {
        return inertia('admin/exam-settings/Show', [
            'examSetting' => $examSetting->load(['course', 'examType']),
        ]);
    }

    /**
     * Show the form for editing a specific exam setting.
     *
     * @return Response
     */
    public function edit(ExamSetting $examSetting)
    {
        return inertia('admin/exam-settings/Edit', [
            'examSetting' => $examSetting->load(['course', 'examType']),
            'courses' => Course::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'code']),
            'examTypes' => ExamType::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }

    /**
     * Update a specific exam setting.
     *
     * Updates the configuration for an existing exam setting.
     * Applies default values for optional fields not provided.
     *
     * @return RedirectResponse
     */
    public function update(Request $request, ExamSetting $examSetting)
    {
        $validated = $request->validate([
            'exam_type_id' => [
                'required',
                'exists:exam_types,id',
                Rule::unique('exam_settings')->where(fn ($query) => $query->where('course_id', $examSetting->course_id))->ignore($examSetting->id),
            ],
            'policy_overrides' => 'nullable|array',
            'question_count' => 'required|integer|min:1|max:500',
            'duration_minutes' => 'required|integer|min:1|max:600',
            'passing_percentage' => 'required|integer|min:0|max:100',
            'max_attempts' => 'required|integer|min:0|max:100',
            'cooldown_minutes' => 'required|integer|min:0',
            'randomize_questions' => 'boolean',
            'randomize_answers' => 'boolean',
            'show_results' => 'boolean',
            'show_correct_answers' => 'boolean',
            'allow_review' => 'boolean',
            'available_from' => 'nullable|date',
            'available_until' => 'nullable|date|after:available_from',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $validated['is_active'] ?? true;
        $validated['randomize_questions'] = $validated['randomize_questions'] ?? true;
        $validated['randomize_answers'] = $validated['randomize_answers'] ?? true;
        $validated['show_results'] = $validated['show_results'] ?? true;
        $validated['show_correct_answers'] = $validated['show_correct_answers'] ?? false;
        $validated['allow_review'] = $validated['allow_review'] ?? true;
        $validated['policy_overrides'] = $validated['policy_overrides'] ?? [];

        $examSetting->update($validated);

        return redirect()->route('admin.exam-settings.index')
            ->with('success', 'Exam settings updated successfully.');
    }

    /**
     * Delete a specific exam setting.
     *
     * @return RedirectResponse
     */
    public function destroy(ExamSetting $examSetting)
    {
        $examSetting->delete();

        return redirect()->route('admin.exam-settings.index')
            ->with('success', 'Exam settings deleted successfully.');
    }

    /**
     * Toggle the active status of an exam setting.
     *
     * Quick action to enable or disable an exam setting without
     * modifying other configuration values.
     *
     * @return RedirectResponse
     */
    public function toggleStatus(ExamSetting $examSetting)
    {
        $examSetting->update([
            'is_active' => ! $examSetting->is_active,
        ]);

        return back()->with('success', 'Exam settings status updated successfully.');
    }
}
