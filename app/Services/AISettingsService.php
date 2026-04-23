<?php

namespace App\Services;

use App\Models\AIProviderSetting;

class AISettingsService
{
    public function getDefaultProvider(): string
    {
        $default = AIProviderSetting::query()
            ->where('is_enabled', true)
            ->where('is_default', true)
            ->first();

        return $default?->provider ?? config('ai.default', 'openai');
    }

    public function getFallbackProvider(string $primaryProvider): string
    {
        $fallback = AIProviderSetting::query()
            ->where('is_enabled', true)
            ->where('provider', '!=', $primaryProvider)
            ->orderBy('priority')
            ->value('provider');

        return $fallback ?? config('ai.fallback', 'anthropic');
    }

    public function getTaskProvider(string $task): string
    {
        $defaultProvider = $this->getDefaultProvider();
        $provider = AIProviderSetting::query()
            ->where('provider', $defaultProvider)
            ->where('is_enabled', true)
            ->value('provider');

        return $provider ?? (config("ai.tasks.{$task}.provider") ?? $defaultProvider);
    }

    public function getTaskModel(string $task, string $provider): ?string
    {
        $setting = AIProviderSetting::query()
            ->where('provider', $provider)
            ->where('is_enabled', true)
            ->first();

        if ($setting) {
            $taskModel = data_get($setting->task_models, $task);
            if (is_string($taskModel) && $taskModel !== '') {
                return $taskModel;
            }

            $firstModel = $setting->models[0] ?? null;
            if (is_string($firstModel) && $firstModel !== '') {
                return $firstModel;
            }
        }

        return config("ai.tasks.{$task}.model");
    }
}
