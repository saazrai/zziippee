<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Spatie\Permission\Models\Permission;

class StoreGeneratedStudyNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user) {
            return false;
        }

        $guard = config('auth.defaults.guard', 'web');
        $permissionCandidates = ['manage study-notes', 'manage study notes', 'manage catalog'];

        foreach ($permissionCandidates as $permissionName) {
            $exists = Permission::query()
                ->where('name', $permissionName)
                ->where('guard_name', $guard)
                ->exists();

            if ($exists && $user->hasPermissionTo($permissionName, $guard)) {
                return true;
            }
        }

        return false;
    }

    public function rules(): array
    {
        return [
            'topic_id' => ['required', 'exists:topics,id'],
            'ai_prompt' => ['nullable', 'string', 'max:16384'],
            '_source' => ['nullable', 'in:workspace'],
            'study_note' => ['required', 'array'],
            'study_note.title' => ['required', 'string', 'max:255'],
            'study_note.level' => ['required', 'in:beginner,intermediate,advanced'],
            'study_note.description' => ['nullable', 'string', 'max:4096'],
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
