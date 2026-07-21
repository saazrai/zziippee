<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Spatie\Permission\Models\Permission;

class UpdateStudyNoteBlockRequest extends FormRequest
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

    /**
     * @return array<string, mixed>
     */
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
