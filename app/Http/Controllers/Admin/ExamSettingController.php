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

class ExamSettingController extends Controller
{
    public function index(): Response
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
                    'available_from' => $setting->available_from?->toISOString(),
                    'available_until' => $setting->available_until?->toISOString(),
                    'is_active' => $setting->is_active,
                    'created_at' => $setting->created_at->toISOString(),
                    'updated_at' => $setting->updated_at->toISOString(),
                ];
            });

        return inertia('admin/exam-settings/Index', [
            'examSettings' => $examSettings,
        ]);
    }

    public function create(): Response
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

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'exam_type_id' => [
                'required',
                'exists:exam_types,id',
                Rule::unique('exam_settings')->where(fn ($query) => $query->where('course_id', $request->course_id)),
            ],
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

        ExamSetting::create($validated);

        return redirect()->route('admin.exam-settings.index')
            ->with('success', 'Exam settings created successfully.');
    }

    public function show(ExamSetting $examSetting): Response
    {
        return inertia('admin/exam-settings/Show', [
            'examSetting' => $examSetting->load(['course', 'examType']),
        ]);
    }

    public function edit(ExamSetting $examSetting): Response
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

    public function update(Request $request, ExamSetting $examSetting): RedirectResponse
    {
        $validated = $request->validate([
            'exam_type_id' => [
                'required',
                'exists:exam_types,id',
                Rule::unique('exam_settings')->where(fn ($query) => $query->where('course_id', $examSetting->course_id))->ignore($examSetting->id),
            ],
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

        $examSetting->update($validated);

        return redirect()->route('admin.exam-settings.index')
            ->with('success', 'Exam settings updated successfully.');
    }

    public function destroy(ExamSetting $examSetting): RedirectResponse
    {
        $examSetting->delete();

        return redirect()->route('admin.exam-settings.index')
            ->with('success', 'Exam settings deleted successfully.');
    }

    public function toggleStatus(ExamSetting $examSetting): RedirectResponse
    {
        $examSetting->update([
            'is_active' => ! $examSetting->is_active,
        ]);

        return back()->with('success', 'Exam settings status updated successfully.');
    }
}
