<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ConceptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage catalog') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'canonical_concept' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
            'topic_ids' => ['nullable', 'array'],
            'topic_ids.*' => ['integer', 'exists:topics,id'],
        ];
    }
}
