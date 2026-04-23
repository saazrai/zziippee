<?php

namespace App\Support\AI;

use RuntimeException;

class StreamingHttpClient
{
     /**
      * Make a streaming POST request. The $readCallback receives each data chunk as it arrives from the remote server.
      * Returns the full response body (includes headers in the raw body).
      */
    public function post(
        string $url,
        string $body,
        array $headers,
        int $timeout,
        callable $readCallback,
     ): string {
          $ch = curl_init();

        if ($ch === false) {
            throw new RuntimeException('Failed to initialize cURL handle.');
         }

         curl_setopt_array($ch, [
             CURLOPT_URL            => $url,
             CURLOPT_POST           => true,
             CURLOPT_POSTFIELDS     => $body,
             CURLOPT_HTTPHEADER     => $this->buildCurlHeaders($headers),
             CURLOPT_RETURNTRANSFER => false,  // stream to WRITEFUNCTION callback
             CURLOPT_TIMEOUT        => $timeout,
             CURLOPT_CONNECTTIMEOUT => 10,
             CURLOPT_SSL_VERIFYPEER => true,
         ]);

         // Streaming: write function is called for each chunk as it arrives from the remote server.
         // This gives us control between chunks (unlike Guzzle's wait() which blocks the entire PHP process).
        curl_setopt($ch, CURLOPT_WRITEFUNCTION, function ($curlHandle, $data) use ($readCallback): int {
             $readCallback($data);
            return strlen($data);
         });

         $response = curl_exec($ch);

        if (curl_errno($ch) !== CURLE_OK) {
             $error = curl_error($ch);
            curl_close($ch);
            throw new RuntimeException('cURL error: ' . $error);
          }

          $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode < 200 || $httpCode >= 300) {
            throw new RuntimeException("HTTP {$httpCode}: " . substr($response ?: '', 0, 500));
          }

        return $response;
       }

     private function buildCurlHeaders(array $headers): array
        {
            $curlHeaders = [];
         foreach ($headers as $name => $value) {
                $curlHeaders[] = is_int($name) ? $value : "{$name}: {$value}";
             }

            return $curlHeaders;
         }
     }
