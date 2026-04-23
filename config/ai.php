<?php

return [
    'default' => env('AI_DEFAULT_PROVIDER', 'openai'),
    'fallback' => env('AI_FALLBACK_PROVIDER', 'anthropic'),
    'tasks' => [
        'generate' => [
            'provider' => env('AI_GENERATE_PROVIDER', env('AI_DEFAULT_PROVIDER', 'openai')),
            'model' => env('AI_GENERATE_MODEL', env('OPENAI_DEFAULT_MODEL', 'gpt-5.4')),
        ],
        'regenerate' => [
            'provider' => env('AI_REGENERATE_PROVIDER', env('AI_DEFAULT_PROVIDER', 'openai')),
            'model' => env('AI_REGENERATE_MODEL', env('OPENAI_DEFAULT_MODEL', 'gpt-5.4')),
        ],
        'validate' => [
            'provider' => env('AI_VALIDATE_PROVIDER', 'anthropic'),
            'model' => env('AI_VALIDATE_MODEL', env('ANTHROPIC_DEFAULT_MODEL', 'claude-sonnet-4-6')),
        ],
        'preprocess' => [
            'provider' => env('AI_PREPROCESS_PROVIDER', 'ollama'),
            'model' => env('AI_PREPROCESS_MODEL', env('OLLAMA_DEFAULT_MODEL', 'llama3')),
        ],
    ],
    'providers' => [
        'openai' => [
            'api_key' => env('OPENAI_API_KEY'),
            'base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
            'timeout' => 90,
            'models' => ['gpt-5.4', 'gpt-4o', 'gpt-4o-mini', 'gpt-4-turbo'],
        ],
        'anthropic' => [
            'api_key' => env('ANTHROPIC_API_KEY'),
            'base_url' => env('ANTHROPIC_BASE_URL', 'https://api.anthropic.com/v1'),
            'timeout' => 90,
            'version' => '2023-06-01',
            'models' => ['claude-opus-4-7-thinking-high', 'claude-sonnet-4-6', 'claude-haiku-4-5-20251001'],
        ],
        'ollama' => [
            'base_url' => env('OLLAMA_BASE_URL', 'http://localhost:11434'),
            'timeout' => (int) env('OLLAMA_TIMEOUT', 300),
            'models' => ['llama3', 'mistral', 'phi3'],
        ],
    ],
    'generation' => [
        'max_retries' => 3,
        'ollama_max_retries' => (int) env('AI_OLLAMA_MAX_RETRIES', 1),
        'max_tokens' => 8192,
        'temperature' => 0.7,
    ],
];
