<?php

namespace App\Services\AI;

use App\Contracts\AIProviderInterface;
use App\Support\AI\StreamingHttpClient;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class OllamaProvider implements AIProviderInterface
{
    private string $streamPartialBuffer = '';
    private string $streamAccumulator = '';

    public function generate(string $prompt, array $options = []): string
      {
         $config = config('ai.providers.ollama', []);
         $baseUrl = data_get($config, 'base_url', env('OLLAMA_BASE_URL', 'http://localhost:11434'));
         $timeout = (int) data_get($config, 'timeout', 120);
         $model = $options['model'] ?? config('ai.tasks.generate.model') ?? config('ai.tasks.preprocess.model') ?? env('OLLAMA_DEFAULT_MODEL', 'llama3');

        if (! is_string($baseUrl) || trim($baseUrl) === '') {
            throw new RuntimeException('Ollama base URL is not configured.');
          }

        if (! is_string($model) || trim($model) === '') {
            throw new RuntimeException('Ollama model is not configured.');
          }

         try {
             $response = Http::timeout($timeout)
                 ->connectTimeout(10)
                 ->post(rtrim($baseUrl, '/').'/api/generate', [
                      'model' => $model,
                      'prompt' => $prompt,
                      'stream' => false,
                      'options' => [
                          'temperature' => $options['temperature'] ?? config('ai.generation.temperature', 0.7),
                          'num_predict' => $options['max_tokens'] ?? config('ai.generation.max_tokens', 4096),
                      ],
                  ]);
          } catch (\Exception $exception) {
            throw new RuntimeException(
                sprintf(
                      'Ollama request timed out after %ds for model [%s]. Try increasing OLLAMA_TIMEOUT or using a smaller model.',
                      $timeout,
                      $model
                 ),
                previous: $exception
              );
          }

        if (! $response->successful()) {
            throw new RuntimeException('Ollama request failed: '.$response->body());
          }

          $output = (string) data_get($response->json(), 'response', '');
        if ($output === '') {
            throw new RuntimeException('Ollama returned an empty response.');
          }

        return $output;
      }

    public function streamToBuffer(string $prompt, array $payload, callable $emit): string
      {
          $config = config('ai.providers.ollama', []);
          $baseUrl = data_get($config, 'base_url', env('OLLAMA_BASE_URL', 'http://localhost:11434'));
          $model = $payload['model'] ?? config('ai.tasks.generate.model') ?? config('ai.tasks.preprocess.model') ?? env('OLLAMA_DEFAULT_MODEL', 'llama3');

        if (! is_string($baseUrl) || trim($baseUrl) === '') {
            throw new RuntimeException('Ollama base URL is not configured.');
          }

        if (! is_string($model) || trim($model) === '') {
            throw new RuntimeException('Ollama model is not configured.');
          }

          $streamPayload = [
              'model' => $model,
              'prompt' => $prompt,
              'stream' => true,
              'options' => [
                  'temperature' => $payload['temperature'] ?? config('ai.generation.temperature', 0.7),
                  'num_predict' => $payload['max_tokens'] ?? config('ai.generation.max_tokens', 4096),
              ],
          ];

          $client = new StreamingHttpClient();
          $timeout = (int) data_get($config, 'timeout', 300);

          $this->streamPartialBuffer = '';
          $this->streamAccumulator = '';

        return $client->post(
            rtrim($baseUrl, '/').'/api/generate',
            json_encode($streamPayload),
             [
                  'Content-Type: application/json',
              ],
              $timeout,
            fn (string $chunk) => $this->parseChunk($chunk, $emit),
          );
      }

    private function parseChunk(string $data, callable $emit): string
      {
          $this->streamPartialBuffer .= $data;

        while (($pos = strpos($this->streamPartialBuffer, "\n")) !== false) {
              $line = substr($this->streamPartialBuffer, 0, $pos);
              $this->streamPartialBuffer = substr($this->streamPartialBuffer, $pos + 1);

              $line = trim($line);
            if ($line === '') {
                  continue;
              }

              $data = json_decode($line, true);
            if (! is_array($data)) {
                continue;
              }

              $responseText = (string) ($data['response'] ?? '');

              // Ollama sends accumulated text in each line — extract only the delta
              $newContent = str_replace($this->streamAccumulator, '', $responseText);
            if ($newContent !== '') {
                  $this->streamAccumulator .= $newContent;
                  $emit('streaming', ['delta' => $newContent, 'accumulated' => $this->streamAccumulator]);
              }

              // Final line signals completion
            if ((bool) ($data['done'] ?? false)) {
                if ($this->streamAccumulator !== '') {
                      $emit('streaming', ['delta' => '', 'accumulated' => $this->streamAccumulator]);
                  }
                  $emit('complete', ['result' => $this->streamAccumulator]);

                  $this->streamPartialBuffer = '';
                  $this->streamAccumulator = '';

                return $this->streamAccumulator;
              }
          }

        return $this->streamPartialBuffer;
      }

    public function getName(): string
      {
        return 'ollama';
      }

    public function getAvailableModels(): array
      {
        return config('ai.providers.ollama.models', []);
      }
}
