<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GenerateStudyNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'exists:courses,id'],
            'domain' => ['required', 'string', 'max:255'],
            'lesson' => ['required', 'string', 'max:255'],
            'topic' => ['required', 'string', 'max:255'],
            'level' => ['sometimes', 'in:advanced'],
            'mode' => ['sometimes', 'in:exam_focused'],
            'provider' => ['nullable', 'in:openai,anthropic,ollama'],
            'model' => ['nullable', 'string', 'max:100'],
            'prompt' => ['nullable', 'string'],
        ];
    }

    protected function prepareForValidation(): void
    {
        // CISSP generation is intentionally fixed to advanced + exam-focused.
        $this->merge([
            'level' => 'advanced',
            'mode' => 'exam_focused',
        ]);
    }
}
