<?php

namespace App\Services;

use App\Models\ExamSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ExamPolicyResolver
{
    /**
     * Resolve effective learner-facing exam policy.
     *
     * @return array{allow_skip: bool, allow_backtrack: bool, allow_mark_for_review: bool, allow_review_before_submit: bool, allow_review_after_submit: bool, adaptive_mode: bool, navigation_mode: string}
     */
    public function resolve(ExamSetting $setting): array
    {
        $config = is_array($setting->examType?->configuration) ? $setting->examType->configuration : [];
        $policy = is_array($config['policy'] ?? null) ? $config['policy'] : [];

        // CAT is not implemented yet; adaptive settings run as locked-linear, and the
        // resolved policy must describe the engine that actually runs. resolve() sits
        // on per-answer hot paths, so warn at most once per setting per hour.
        $adaptiveRequested = (bool) ($config['adaptive_questioning'] ?? false);
        if ($adaptiveRequested && Cache::add("exam-policy:cat-fallback-warned:{$setting->id}", true, now()->addHour())) {
            Log::warning('exam_policy_resolver: adaptive questioning requested but CAT engine is not implemented; resolving as locked-linear', [
                'exam_setting_id' => $setting->id,
            ]);
        }
        $navigationAllowed = (bool) ($config['navigation_allowed'] ?? false) && ! $adaptiveRequested;

        // Admin-saved configurations only carry top-level keys (see
        // ExamTypeController::validateConfigurationKeys); the policy block
        // exists for seeded/legacy data and wins when present.
        $allowSkip = (bool) ($policy['allow_skip'] ?? $config['can_review_skip_questions'] ?? false);

        return [
            'allow_skip' => $allowSkip,
            'allow_backtrack' => (bool) ($policy['allow_backtrack']
                ?? ($navigationAllowed && (bool) ($config['allow_backtrack'] ?? false))),
            'allow_mark_for_review' => (bool) ($policy['allow_mark_for_review']
                ?? ($allowSkip && $navigationAllowed)),
            'allow_review_before_submit' => (bool) ($policy['allow_review_before_submit']
                ?? ($navigationAllowed && (bool) ($config['show_question_palette'] ?? false))),
            'allow_review_after_submit' => (bool) ($policy['allow_review_after_submit'] ?? true),
            'adaptive_mode' => false,
            'navigation_mode' => $navigationAllowed ? 'linear_navigable' : 'linear_locked',
        ];
    }

    /**
     * Merge persisted state policy with latest setting policy.
     *
     * @param  array<string, mixed>  $state
     * @return array<string, mixed>
     */
    public function resolveFromState(array $state, ?ExamSetting $setting): array
    {
        $statePolicy = is_array($state['policy'] ?? null) ? $state['policy'] : [];
        $defaultPolicy = [
            'allow_skip' => false,
            'allow_backtrack' => false,
            'allow_mark_for_review' => false,
            'allow_review_before_submit' => false,
            'allow_review_after_submit' => true,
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
