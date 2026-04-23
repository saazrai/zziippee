<?php

namespace Database\Seeders;

use App\Models\AIProviderSetting;
use Illuminate\Database\Seeder;

class AIProviderSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaultProvider = env('AI_DEFAULT_PROVIDER', 'openai');
        $generateModel = env('AI_GENERATE_MODEL', env('OPENAI_DEFAULT_MODEL', 'gpt-5.4'));
        $regenerateModel = env('AI_REGENERATE_MODEL', $generateModel);
        $validateModel = env('AI_VALIDATE_MODEL', env('ANTHROPIC_DEFAULT_MODEL', 'claude-sonnet-4-6'));
        $preprocessModel = env('AI_PREPROCESS_MODEL', env('OLLAMA_DEFAULT_MODEL', 'gemma4:31b'));

        $providers = [
            'ollama' => [
                'is_enabled' => true,
                'priority' => 3,
                'models' => array_values(array_unique(array_filter([
                    env('OLLAMA_DEFAULT_MODEL', 'gemma4:31b'),
                    'gemma4:31b',
                    'llama3',
                    'mistral',
                    'phi3',
                ]))),
                'task_models' => [
                    'generate' => $generateModel,
                    'regenerate' => $regenerateModel,
                    'preprocess' => $preprocessModel,
                ],
            ],
            'openai' => [
                'is_enabled' => filled(env('OPENAI_API_KEY')),
                'priority' => 1,
                'models' => array_values(array_unique(array_filter([
                    'gpt-5.4',
                    env('OPENAI_DEFAULT_MODEL', 'gpt-5.4'),
                    'gpt-4o',
                    'gpt-4o-mini',
                    'gpt-4-turbo',
                ]))),
                'task_models' => [
                    'generate' => env('OPENAI_DEFAULT_MODEL', 'gpt-5.4'),
                    'regenerate' => env('OPENAI_DEFAULT_MODEL', 'gpt-5.4'),
                ],
            ],
            'anthropic' => [
                'is_enabled' => filled(env('ANTHROPIC_API_KEY')),
                'priority' => 2,
                'models' => array_values(array_unique(array_filter([
                    'claude-opus-4-7-thinking-high',
                    env('ANTHROPIC_DEFAULT_MODEL', 'claude-sonnet-4-6'),
                    'claude-sonnet-4-6',
                    'claude-haiku-4-5-20251001',
                ]))),
                'task_models' => [
                    'validate' => $validateModel,
                ],
            ],
        ];

        AIProviderSetting::query()->update(['is_default' => false]);

        foreach ($providers as $provider => $payload) {
            AIProviderSetting::query()->updateOrCreate(
                ['provider' => $provider],
                [
                    'is_enabled' => $payload['is_enabled'],
                    'is_default' => $provider === $defaultProvider,
                    'models' => $payload['models'],
                    'task_models' => $payload['task_models'],
                    'priority' => $payload['priority'],
                ]
            );
        }
    }
}
