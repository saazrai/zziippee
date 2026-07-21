<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Spatie\Permission\Models\Permission;

class ReorderStudyNoteBlocksRequest extends FormRequest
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
            'blocks' => ['required', 'array', 'min:1'],
            'blocks.*.id' => ['required', 'integer', 'exists:study_note_blocks,id'],
            'blocks.*.sort_order' => ['required', 'integer', 'min:0'],
        ];
    }
}
