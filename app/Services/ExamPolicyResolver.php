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
        $base = is_array($setting->examType?->configuration) ? $setting->examType->configuration : [];
        $overrides = is_array($setting->policy_overrides) ? $setting->policy_overrides : [];
        $merged = array_replace_recursive($base, $overrides);
        $policy = is_array($merged['policy'] ?? null) ? $merged['policy'] : [];

        $adaptive = (bool) ($merged['adaptive_questioning'] ?? false);
        $allowBacktrack = (bool) ($merged['allow_backtrack'] ?? false);
        $allowSkip = (bool) ($merged['can_review_skip_questions'] ?? false);
        $allowReviewBeforeSubmit = (bool) ($merged['show_question_palette'] ?? false);
        $navigationAllowed = (bool) ($merged['navigation_allowed'] ?? false);

        $resolvedAllowSkip = array_key_exists('allow_skip', $policy)
            ? (bool) $policy['allow_skip']
            : $allowSkip;
        $resolvedAllowBacktrack = array_key_exists('allow_backtrack', $policy)
            ? (bool) $policy['allow_backtrack']
            : ($navigationAllowed && $allowBacktrack);
        $resolvedAllowMarkForReview = array_key_exists('allow_mark_for_review', $policy)
            ? (bool) $policy['allow_mark_for_review']
            : ($resolvedAllowSkip && $navigationAllowed);
        $resolvedAllowReviewBeforeSubmit = array_key_exists('allow_review_before_submit', $policy)
            ? (bool) $policy['allow_review_before_submit']
            : ($allowReviewBeforeSubmit && $navigationAllowed);
        $resolvedAllowReviewAfterSubmit = array_key_exists('allow_review_after_submit', $policy)
            ? (bool) $policy['allow_review_after_submit']
            : (bool) $setting->allow_review;

        return [
            'allow_skip' => $resolvedAllowSkip,
            'allow_backtrack' => $resolvedAllowBacktrack,
            'allow_mark_for_review' => $resolvedAllowMarkForReview,
            'allow_review_before_submit' => $resolvedAllowReviewBeforeSubmit,
            'allow_review_after_submit' => $resolvedAllowReviewAfterSubmit,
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

