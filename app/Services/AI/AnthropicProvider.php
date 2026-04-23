<?php

namespace App\Services\AI;

use App\Contracts\AIProviderInterface;
use App\Support\AI\StreamingHttpClient;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class AnthropicProvider implements AIProviderInterface
{
    private string $streamPartialBuffer = '';
    private bool $streamInDataLine = false;
    private string $streamAccumulator = '';

    public function generate(string $prompt, array $options = []): string
     {
         $config = config('ai.providers.anthropic');
         $response = Http::withHeaders([
             'x-api-key' => $config['api_key'],
             'anthropic-version' => $config['version'],
         ])->timeout($config['timeout'])
             ->post(rtrim($config['base_url'], '/').'/messages', [
                 'model' => $options['model'] ?? config('ai.tasks.validate.model'),
                 'max_tokens' => $options['max_tokens'] ?? config('ai.generation.max_tokens', 4096),
                 'temperature' => $options['temperature'] ?? config('ai.generation.temperature', 0.7),
                 'messages' => [
                     ['role' => 'user', 'content' => $prompt],
                 ],
             ]);

        if (! $response->successful()) {
            throw new RuntimeException('Anthropic request failed: '.$response->body());
         }

        return (string) data_get($response->json(), 'content.0.text', '');
       }

    public function streamToBuffer(string $prompt, array $payload, callable $emit): string
     {
         $config = config('ai.providers.anthropic');
         $apiKey = data_get($config, 'api_key', env('ANTHROPIC_API_KEY'));
         $baseUrl = rtrim(data_get($config, 'base_url', env('ANTHROPIC_BASE_URL', 'https://api.anthropic.com/v1')), '/');
         $model = $payload['model'] ?? config('ai.tasks.validate.model');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            throw new RuntimeException('Anthropic API key is not configured.');
         }

        if (! is_string($baseUrl) || trim($baseUrl) === '') {
            throw new RuntimeException('Anthropic base URL is not configured.');
         }

         $streamPayload = [
             'model' => $model,
             'max_tokens' => $payload['max_tokens'] ?? config('ai.generation.max_tokens', 4096),
             'temperature' => $payload['temperature'] ?? config('ai.generation.temperature', 0.7),
             'stream' => true,
             'messages' => [['role' => 'user', 'content' => $prompt]],
         ];

        if ($payload['json_mode'] ?? false) {
             $streamPayload['response_format'] = ['type' => 'json_object'];
         }

         $client = new StreamingHttpClient();
         $timeout = (int) data_get($config, 'timeout', 90);

         $this->streamPartialBuffer = '';
         $this->streamInDataLine = false;
         $this->streamAccumulator = '';

        return $client->post(
             $baseUrl.'/messages',
            json_encode($streamPayload),
             [
                 'Content-Type: application/json',
                 'x-api-key' => $apiKey,
                 'anthropic-version' => $config['version'] ?? '2023-06-01',
                 'anthropic-dangerous-direct-browser-access' => 'true',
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

             // Skip non-data lines (event type, retry-after, etc.)
            if (! str_starts_with($line, 'data: ')) {
                 $this->streamInDataLine = false;
                continue;
             }

             $this->streamInDataLine = true;
             $jsonStr = substr($line, 6);

             $lineData = json_decode($jsonStr, true);
            if (! is_array($lineData)) {
                continue;
             }

             $type = $lineData['type'] ?? '';

            if ($type === 'content_block_delta') {
                 $deltaText = $lineData['delta']['text'] ?? null;
                if ($deltaText !== null && $deltaText !== '') {
                     $this->streamAccumulator .= $deltaText;
                     $emit('streaming', ['delta' => $deltaText, 'accumulated' => $this->streamAccumulator]);
                 }
             } elseif ($type === 'message_stop') {
                if ($this->streamAccumulator !== '') {
                     $emit('streaming', ['delta' => '', 'accumulated' => $this->streamAccumulator]);
                 }
                 $emit('complete', ['result' => $this->streamAccumulator]);

                 $this->streamPartialBuffer = '';
                 $this->streamAccumulator = '';
                 $this->streamInDataLine = false;

                return $this->streamAccumulator;
             }
         }

        return $this->streamPartialBuffer;
     }

    public function getName(): string
     {
        return 'anthropic';
     }

    public function getAvailableModels(): array
     {
        return config('ai.providers.anthropic.models', []);
     }
}
