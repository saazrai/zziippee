<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreGeneratedStudyNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'topic_id' => ['required', 'exists:topics,id'],
            'ai_prompt' => ['nullable', 'string'],
            '_source' => ['nullable', 'in:workspace'],
            'study_note' => ['required', 'array'],
            'study_note.title' => ['required', 'string', 'max:255'],
            'study_note.level' => ['required', 'in:beginner,intermediate,advanced'],
            'study_note.description' => ['nullable', 'string'],
            'study_note.tags' => ['nullable', 'array'],
            'study_note.estimated_study_minutes' => ['nullable', 'integer', 'min:1'],
            'blocks' => ['required', 'array', 'min:1'],
            'blocks.*.type' => ['required', 'in:text,quiz,video,image,code,assignment,case_study'],
            'blocks.*.content' => ['required', 'array'],
            'blocks.*.content.markdown' => ['required_if:blocks.*.type,text', 'string', 'min:40'],
            'blocks.*.content.subtopic_id' => ['nullable', 'string', 'max:255'],
            'blocks.*.content.src' => ['required_if:blocks.*.type,image', 'nullable', 'url', 'max:2048'],
            'blocks.*.content.alt' => ['nullable', 'string', 'max:255'],
            'blocks.*.content.caption' => ['nullable', 'string', 'max:500'],
            'blocks.*.difficulty_levels' => ['required', 'array', 'min:1'],
        ];
    }
}
