<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudyNoteBlockRequest extends FormRequest
{
    public function authorize(): bool
      {
        return true;
      }

    public function rules(): array
      {
        return [
             'type' => ['sometimes', 'in:text,quiz,video,image,code,assignment,case_study'],
             'content' => ['sometimes', 'array'],
             // Image src can be added later during inline editing.
             'content.src' => ['nullable', 'url', 'max:2048'],
             'content.alt' => ['nullable', 'string', 'max:255'],
             'content.caption' => ['nullable', 'string', 'max:500'],
             'sort_order' => ['nullable', 'integer', 'min:0'],
             'difficulty_levels' => ['nullable', 'array'],
             'is_active' => ['boolean'],
         ];
       }
    }
