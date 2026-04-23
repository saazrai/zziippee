<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ReorderStudyNoteBlocksRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'blocks' => ['required', 'array', 'min:1'],
            'blocks.*.id' => ['required', 'integer', 'exists:study_note_blocks,id'],
            'blocks.*.sort_order' => ['required', 'integer', 'min:0'],
        ];
    }
}
