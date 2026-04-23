<?php

namespace App\Services;

use App\Contracts\AIProviderInterface;
use App\Services\AI\AnthropicProvider;
use App\Services\AI\OllamaProvider;
use App\Services\AI\OpenAIProvider;
use RuntimeException;
use Throwable;

class AIService
{
    public function __construct(
        protected readonly OpenAIProvider $openai,
        protected readonly AnthropicProvider $anthropic,
        protected readonly OllamaProvider $ollama,
        protected readonly AISettingsService $aiSettings,
     ) {}

    public function run(string $task, string $prompt, ?string $providerName = null, ?string $model = null, array $options = []): string
     {
        $providerWasExplicitlySelected = $providerName !== null;
        $primaryProviderName = $providerName ?? $this->aiSettings->getTaskProvider($task);
        $fallbackProviderName = $this->aiSettings->getFallbackProvider($primaryProviderName);
        $modelName = $model ?? $this->aiSettings->getTaskModel($task, $primaryProviderName);
        $payload = array_merge($options, ['model' => $modelName]);

        try {
            return $this->provider($primaryProviderName)->generate($prompt, $payload);
         } catch (Throwable $exception) {
            LoggingService::warning('Primary AI provider failed', [
                 'task' => $task,
                 'provider' => $primaryProviderName,
                 'error' => $exception->getMessage(),
             ]);

            if ($providerWasExplicitlySelected) {
                throw new RuntimeException(
                    sprintf('AI generation failed for provider [%s]: %s', $primaryProviderName, $exception->getMessage()),
                    previous: $exception
                 );
             }

            if ($fallbackProviderName === $primaryProviderName) {
                throw new RuntimeException(
                    sprintf('AI generation failed for provider [%s]: %s', $primaryProviderName, $exception->getMessage()),
                    previous: $exception
                 );
             }

            try {
                $fallbackModelName = $this->aiSettings->getTaskModel($task, $fallbackProviderName);
                $fallbackPayload = array_merge($options, ['model' => $fallbackModelName]);

                return $this->provider($fallbackProviderName)->generate($prompt, $fallbackPayload);
             } catch (Throwable $fallbackException) {
                throw new RuntimeException(
                    sprintf(
                         'AI generation failed for providers [%s, %s]. Primary error: %s. Fallback error: %s.',
                        $primaryProviderName,
                        $fallbackProviderName,
                        $exception->getMessage(),
                        $fallbackException->getMessage()
                     ),
                    previous: $fallbackException
                 );
             }
         }
     }

    public function streamForGeneration(string $task, string $prompt, ?string $providerName = null, ?string $model = null, array $options = [], ?callable $emit = null): void
      {
        if ($emit === null) {
             $emit = fn () => null; // no-op when no emitter is provided (safety fallback)
         }

         $providerWasExplicitlySelected = $providerName !== null;
         $primaryProviderName = $providerName ?? $this->aiSettings->getTaskProvider($task);
         $fallbackProviderName = $this->aiSettings->getFallbackProvider($primaryProviderName);
         $modelName = $model ?? $this->aiSettings->getTaskModel($task, $primaryProviderName);
         $payload = array_merge($options, ['model' => $modelName]);

        try {
              $this->provider($primaryProviderName)->streamToBuffer($prompt, $payload, $emit);
          // On success the provider emitted 'complete'. StudyNoteGenerationService parses downstream.
          } catch (Throwable $exception) {
            LoggingService::warning('Primary AI provider stream failed', [
                 'task' => $task,
                 'provider' => $primaryProviderName,
                 'error' => $exception->getMessage(),
             ]);

            if ($providerWasExplicitlySelected || $fallbackProviderName === $primaryProviderName) {
                throw new RuntimeException(
                    sprintf('AI generation failed for provider [%s]: %s', $primaryProviderName, $exception->getMessage()),
                     previous: $exception
                 );
             }

            // Try fallback provider
            try {
                  $fallbackModelName = $this->aiSettings->getTaskModel($task, $fallbackProviderName);
                  $fallbackPayload = array_merge($options, ['model' => $fallbackModelName]);

                  $emit('retry', ['attempt' => 2, 'provider' => $fallbackProviderName, 'delay' => 1]);
                usleep(1_000_000); // brief pause between retries

                 $this->provider($fallbackProviderName)->streamToBuffer($prompt, $fallbackPayload, $emit);
              } catch (Throwable $fallbackException) {
                throw new RuntimeException(
                    sprintf(
                         'AI generation failed for providers [%s, %s]. Primary error: %s. Fallback error: %s.',
                         $primaryProviderName,
                         $fallbackProviderName,
                         $exception->getMessage(),
                          $fallbackException->getMessage()
                     ),
                    previous: $fallbackException
                 );
              }
          }
      }

    private function provider(string $providerName): AIProviderInterface
     {
        return match ($providerName) {
             'openai' => $this->openai,
             'anthropic' => $this->anthropic,
             'ollama' => $this->ollama,
            default => throw new RuntimeException("Unsupported AI provider [{$providerName}]"),
         };
     }
}
