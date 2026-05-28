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
            'blocks.*.content.questions' => ['required_if:blocks.*.type,quiz', 'array', 'min:1'],
            'blocks.*.content.questions.*.content' => ['required_with:blocks.*.content.questions', 'string', 'min:5'],
            'blocks.*.content.questions.*.options' => ['required_with:blocks.*.content.questions', 'array', 'min:2'],
            'blocks.*.content.questions.*.options.*' => ['required_with:blocks.*.content.questions.*.options', 'string', 'min:1'],
            'blocks.*.content.questions.*.correct_options' => ['required_with:blocks.*.content.questions', 'array', 'min:1'],
            'blocks.*.content.questions.*.correct_options.*' => ['required_with:blocks.*.content.questions.*.correct_options', 'string', 'min:1'],
            'blocks.*.content.questions.*.explanation' => ['nullable', 'string', 'max:2000'],
            'blocks.*.content.questions.*.justifications' => ['nullable', 'array'],
            'blocks.*.content.questions.*.justifications.*' => ['nullable', 'string'],
            'blocks.*.difficulty_levels' => ['required', 'array', 'min:1'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $blocks = $this->input('blocks');

            if (! is_array($blocks)) {
                return;
            }

            $blockCount = count($blocks);
            if ($blockCount < 5 || $blockCount > 15) {
                $validator->errors()->add('blocks', 'Study note must contain 5 to 15 blocks.');
            }

            $quizBlocks = array_values(array_filter($blocks, static fn ($block) => ($block['type'] ?? null) === 'quiz'));
            if (count($quizBlocks) !== 1) {
                $validator->errors()->add('blocks', 'Study note must contain exactly one quiz block.');

                return;
            }

            $lastBlock = end($blocks);
            if (($lastBlock['type'] ?? null) !== 'quiz') {
                $validator->errors()->add('blocks', 'Quiz block must be the final block.');
            }

            $quizQuestions = $quizBlocks[0]['content']['questions'] ?? [];
            if (! is_array($quizQuestions) || count($quizQuestions) < 3 || count($quizQuestions) > 5) {
                $validator->errors()->add('blocks', 'Quiz block must contain 3 to 5 questions.');

                return;
            }

            foreach ($quizQuestions as $index => $question) {
                $path = 'blocks.quiz.questions.'.$index;
                $options = $question['options'] ?? [];
                $justifications = $question['justifications'] ?? [];
                $correctOptions = $question['correct_options'] ?? [];

                if (! is_array($options) || count($options) !== 4) {
                    $validator->errors()->add($path, 'Each quiz question must have exactly 4 options.');
                }

                if (! is_array($justifications) || count($justifications) !== 4) {
                    $validator->errors()->add($path, 'Each quiz question must have exactly 4 justifications.');
                }

                if (! is_array($correctOptions) || count($correctOptions) < 1) {
                    $validator->errors()->add($path, 'Each quiz question must include at least one correct option.');

                    continue;
                }

                foreach ($correctOptions as $correctOption) {
                    if (! in_array($correctOption, $options, true)) {
                        $validator->errors()->add($path, 'Correct options must match the question options.');
                        break;
                    }
                }
            }
        });
    }
}
