<?php

namespace App\Http\Requests\Admin;

use App\Models\AIProviderSetting;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Permission\Models\Permission;

class GenerateStudyNoteRequest extends FormRequest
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
            'course_id' => ['required', 'exists:courses,id'],
            'domain' => ['required', 'string', 'max:255'],
            'lesson' => ['required', 'string', 'max:255'],
            'topic' => ['required', 'string', 'max:255'],
            'level' => ['sometimes', 'in:advanced'],
            'mode' => ['sometimes', 'in:exam_focused'],
            'provider' => ['nullable', function ($attribute, $value, $fail) {
                $allowed = AIProviderSetting::where('is_enabled', true)->pluck('provider')->all();
                if (! empty($value) && ! in_array($value, $allowed)) {
                    $fail('The selected provider is not enabled.');
                }
            }, ],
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
