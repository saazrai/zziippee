<?php

namespace App\Exam\Factories;

use App\Exam\Contracts\ExamEngineInterface;
use App\Exam\Engines\LinearPracticeEngine;
use App\Exam\Engines\SimulationEngine;
use App\Models\ExamSetting;
use App\Services\ExamPolicyResolver;

/**
 * Factory that selects the appropriate ExamEngine based on resolved exam policy.
 *
 * linear_locked → SimulationEngine, else → LinearPracticeEngine. Adaptive (CAT)
 * settings are resolved to linear_locked by ExamPolicyResolver until a CAT engine exists.
 */
class ExamEngineFactory
{
    public function __construct(private readonly ExamPolicyResolver $policyResolver) {}

    /**
     * Return the engine instance configured for the given exam setting's policy.
     */
    public function forSetting(ExamSetting $setting): ExamEngineInterface
    {
        $policy = $this->policyResolver->resolve($setting);
        $linear = app(LinearPracticeEngine::class);

        $navigationMode = (string) ($policy['navigation_mode'] ?? 'linear_locked');
        if ($navigationMode === 'linear_locked') {
            return new SimulationEngine($linear);
        }

        return $linear;
    }
}
