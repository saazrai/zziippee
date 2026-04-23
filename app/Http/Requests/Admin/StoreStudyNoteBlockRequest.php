<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudyNoteBlockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'in:text,quiz,video,image,code,assignment,case_study'],
            'content' => ['required', 'array'],
            // Allow creating an image block first, then providing src via inline edit.
            'content.src' => ['nullable', 'url', 'max:2048'],
            'content.alt' => ['nullable', 'string', 'max:255'],
            'content.caption' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'difficulty_levels' => ['nullable', 'array'],
        ];
    }
}
