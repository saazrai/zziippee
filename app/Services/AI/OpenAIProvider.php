<?php

namespace App\Services\AI;

use App\Contracts\AIProviderInterface;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenAIProvider implements AIProviderInterface
{
    public function generate(string $prompt, array $options = []): string
      {
        $config = config('ai.providers.openai', []);
          $apiKey = data_get($config, 'api_key', env('OPENAI_API_KEY'));
          $baseUrl = data_get($config, 'base_url', env('OPENAI_BASE_URL', 'https://api.openai.com/v1'));
         $timeout = (int) data_get($config, 'timeout', 90);
          $model = $options['model'] ?? config('ai.tasks.generate.model') ?? env('OPENAI_DEFAULT_MODEL', 'gpt-4o');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            throw new RuntimeException('OpenAI API key is not configured.');
         }

        if (! is_string($baseUrl) || trim($baseUrl) === '') {
             throw new RuntimeException('OpenAI base URL is not configured.');
          }

         if (! is_string($model) || trim($model) === '') {
             throw new RuntimeException('OpenAI model is not configured.');
           }

           $payload = [
               'model' => $model,
                'messages' => [['role' => 'user', 'content' => $prompt]],
              'temperature' => $options['temperature'] ?? config('ai.generation.temperature', 0.7),
          ];

         $maxTokens = $options['max_tokens'] ?? config('ai.generation.max_tokens', 4096);
        if (str_starts_with($model, 'gpt-5')) {
             $payload['max_completion_tokens'] = $maxTokens;
            } else {
              $payload['max_tokens'] = $maxTokens;
           }

         if ($options['json_mode'] ?? false) {
              $payload['response_format'] = ['type' => 'json_object'];
            }

           $response = Http::withToken($apiKey)
             ->timeout($timeout)
             ->post(rtrim($baseUrl, '/').'/chat/completions', $payload);

        if (! $response->successful()) {
              throw new RuntimeException('OpenAI request failed: '.$response->body());
           }

         $content = (string) data_get($response->json(), 'choices.0.message.content', '');
          if ($content === '') {
               throw new RuntimeException('OpenAI returned an empty response payload.');
            }

        return $content;
      }

    public function streamToBuffer(string $prompt, array $payload, callable $emit): string
       {
          $config = config('ai.providers.openai', []);
         $apiKey = data_get($config, 'api_key', env('OPENAI_API_KEY'));
          $baseUrl = rtrim(data_get($config, 'base_url', env('OPENAI_BASE_URL', 'https://api.openai.com/v1')), '/');
         $model = $payload['model'] ?? config('ai.tasks.generate.model') ?? env('OPENAI_DEFAULT_MODEL', 'gpt-4o');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            throw new RuntimeException('OpenAI API key is not configured.');
           }

          if (! is_string($baseUrl) || trim($baseUrl) === '') {
             throw new RuntimeException('OpenAI base URL is not configured.');
          }

          $streamPayload = [
              'model' => $model,
              'messages' => [['role' => 'user', 'content' => $prompt]],
               'temperature' => $payload['temperature'] ?? config('ai.generation.temperature', 0.7),
               'stream' => true,
          ];

          $maxTokens = $payload['max_tokens'] ?? config('ai.generation.max_tokens', 4096);
         if (str_starts_with($model, 'gpt-5')) {
              $streamPayload['max_completion_tokens'] = $maxTokens;
            } else {
               $streamPayload['max_tokens'] = $maxTokens;
           }

          if ($payload['json_mode'] ?? false) {
             $streamPayload['response_format'] = ['type' => 'json_object'];
             }

          $client = new StreamingHttpClient();
          $timeout = (int) data_get($config, 'timeout', 90);

         return $client->post(
              rtrim($baseUrl, '/').'/chat/completions',
             json_encode($streamPayload),
             [
                  'Content-Type: application/json',
                 'Authorization: Bearer ' . $apiKey,
                   'X-OpenAI-Client: zziippee-laravel',
              ],
           $timeout,
            fn (string $chunk) => $this->parseChunk($chunk, $emit),
         );
        }

    private function parseChunk(string $data, callable $emit): string
       {
          static $accumulator = '';
          static $partialBuffer = '';

          // First call: reset state for a fresh request
           if ($accumulator === '' && $partialBuffer === '') {
              $accumulator = '';
               $partialBuffer = '';
            }

          // Prepend any leftover partial data from previous chunk
           $partialBuffer .= $data;

          // Process complete lines (SSE format uses \r\n or \n line endings)
         while (($pos = strpos($partialBuffer, "\n")) !== false) {
               $line = substr($partialBuffer, 0, $pos);
              $partialBuffer = substr($partialBuffer, $pos + 1);

                // Skip non-data lines (event type, retry-after, etc.)
               if (! str_starts_with($line, 'data: ')) {
                  continue;
                }

               $jsonStr = substr($line, 6);

              // Stream end marker — flush final accumulated data and emit complete
               if ($jsonStr === '[DONE]') {
                   if ($accumulator !== '') {
                       $emit('streaming', ['delta' => '', 'accumulated' => $accumulator]);
                    }
                   $emit('complete', ['result' => $accumulator]);

                  return '';
                }

                 $lineData = json_decode($jsonStr, true);
                if (! is_array($lineData)) {
                  continue;
                }

                // Only process chat.completion.chunk events
               if (($lineData['object'] ?? '') !== 'chat.completion.chunk') {
                   continue;
                }

                 $choices = $lineData['choices'] ?? [];
                if (empty($choices)) {
                    continue;
                  }

                 $content = $choices[0]['delta']['content'] ?? null;
                if ($content !== null && $content !== '') {
                     $accumulator .= $content;
                      $emit('streaming', ['delta' => $content, 'accumulated' => $accumulator]);
                   }
            }

           // Return any leftover partial line (no newline terminator yet)
            return $partialBuffer;
         }

    public function getName(): string
       {
          return 'openai';
        }

    public function getAvailableModels(): array
       {
           return config('ai.providers.openai.models', []);
         }
     }
