<?php

namespace App\Exam\Factories;

use App\Exam\Contracts\ExamEngineInterface;
use App\Exam\Engines\CatAdaptiveEngine;
use App\Exam\Engines\LinearPracticeEngine;
use App\Exam\Engines\SimulationEngine;
use App\Models\ExamSetting;
use App\Services\ExamPolicyResolver;

/**
 * Factory that selects the appropriate ExamEngine based on resolved exam policy.
 *
 * Resolution order: adaptive_mode → CatAdaptiveEngine, linear_locked → SimulationEngine(LinearPracticeEngine), else → LinearPracticeEngine.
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
        if ((bool) ($policy['adaptive_mode'] ?? false)) {
            return app(CatAdaptiveEngine::class);
        }

        $linear = app(LinearPracticeEngine::class);
        $navigationMode = (string) ($policy['navigation_mode'] ?? 'linear_locked');
        if ($navigationMode === 'linear_locked') {
            return new SimulationEngine($linear);
        }

        return $linear;
    }
}
