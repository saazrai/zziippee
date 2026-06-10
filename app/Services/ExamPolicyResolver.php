<?php

namespace App\Services;

use App\Models\ExamSetting;

class ExamPolicyResolver
{
    /**
     * Resolve effective learner-facing exam policy.
     */
    public function resolve(ExamSetting $setting): array
    {
        $config = is_array($setting->examType?->configuration) ? $setting->examType->configuration : [];
        $policy = is_array($config['policy'] ?? null) ? $config['policy'] : [];

        $adaptive = (bool) ($config['adaptive_questioning'] ?? false);
        $navigationAllowed = (bool) ($config['navigation_allowed'] ?? false);

        return [
            'allow_skip' => (bool) ($policy['allow_skip'] ?? false),
            'allow_backtrack' => (bool) ($policy['allow_backtrack'] ?? false),
            'allow_mark_for_review' => (bool) ($policy['allow_mark_for_review'] ?? false),
            'allow_review_before_submit' => (bool) ($policy['allow_review_before_submit'] ?? false),
            'allow_review_after_submit' => (bool) ($policy['allow_review_after_submit'] ?? false),
            'adaptive_mode' => $adaptive,
            'navigation_mode' => $adaptive
                ? 'cat_adaptive'
                : ($navigationAllowed ? 'linear_navigable' : 'linear_locked'),
        ];
    }

    /**
     * Merge persisted state policy with latest setting policy.
     *
     * @param  array<string, mixed>  $state
     */
    public function resolveFromState(array $state, ?ExamSetting $setting): array
    {
        $statePolicy = is_array($state['policy'] ?? null) ? $state['policy'] : [];
        $defaultPolicy = [
            'allow_skip' => false,
            'allow_backtrack' => false,
            'allow_mark_for_review' => false,
            'allow_review_before_submit' => false,
            'allow_review_after_submit' => false,
            'adaptive_mode' => false,
            'navigation_mode' => 'linear_locked',
        ];

        if ($setting) {
            return array_merge(
                $defaultPolicy,
                $statePolicy,
                $this->resolve($setting)
            );
        }

        return array_merge($defaultPolicy, $statePolicy);
    }
}
