<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HMACController extends Controller
{
    /**
     * Generate a random secret key for HMAC operations.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function generateKey(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'length' => 'nullable|integer|in:16,32,64',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid key length. Must be 16, 32, or 64 bytes.',
            ], 422);
        }

        $length = $request->integer('length', 32);

        // Generate cryptographically secure random bytes
        $key = random_bytes($length);

        return response()->json([
            'success' => true,
            'data' => [
                'hex' => bin2hex($key),
                'base64' => base64_encode($key),
                'length' => $length,
                'hex_length' => $length * 2, // Hex is 2 chars per byte
            ],
        ]);
    }

    /**
     * Generate HMAC for a message using a secret key.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function generateHmac(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:10000',
            'secret_key' => 'required|string',
            'algorithm' => 'nullable|string|in:sha1,sha256,sha512',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $message = $request->string('message')->toString();
        $secretKey = $request->string('secret_key')->toString();
        $algorithm = strtolower($request->string('algorithm', 'sha256')->toString());

        // Generate HMAC using PHP's built-in hash_hmac function
        $hmac = hash_hmac($algorithm, $message, $secretKey, false); // false = hex output
        $hmacBase64 = hash_hmac($algorithm, $message, $secretKey, true); // true = raw output, then base64

        $messagePreview = mb_substr($message, 0, 80);
        if (mb_strlen($message) > 80) {
            $messagePreview .= '...';
        }

        return response()->json([
            'success' => true,
            'data' => [
                'hmac_hex' => $hmac,
                'hmac_base64' => base64_encode($hmacBase64),
                'algorithm' => strtoupper($algorithm),
                'message_preview' => $messagePreview,
                'message_length' => mb_strlen($message),
                'hmac_length_hex' => strlen($hmac),
                'steps' => [
                    [
                        'number' => 1,
                        'title' => 'Prepare Message and Secret Key',
                        'description' => 'The original message is combined with the shared secret key. The secret must be kept confidential and be the same on both sender and receiver sides.',
                        'input' => "Message: \"{$messagePreview}\"\nSecret Key: " . $this->maskKey($secretKey),
                        'output' => "Combined for HMAC computation",
                    ],
                    [
                        'number' => 2,
                        'title' => 'Apply HMAC Algorithm',
                        'description' => "The message and key are processed through {$algorithm} based HMAC (Hash-based Message Authentication Code). This creates a keyed hash that provides both integrity and authentication.",
                        'input' => mb_strlen($message).' bytes message + '.strlen($secretKey).' bytes secret',
                        'output' => "HMAC computed using hash_hmac('{$algorithm}', message, secret)",
                    ],
                    [
                        'number' => 3,
                        'title' => 'Output HMAC',
                        'description' => 'The resulting HMAC is a fixed-length digest that uniquely represents the message-key combination. Any change to either will produce a completely different HMAC.',
                        'input' => 'Computed HMAC bytes',
                        'output' => $hmac,
                    ],
                ],
            ],
        ]);
    }

    /**
     * Verify an HMAC against a message and secret key.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function verifyHmac(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:10000',
            'secret_key' => 'required|string',
            'hmac' => 'required|string',
            'algorithm' => 'nullable|string|in:sha1,sha256,sha512',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $message = $request->string('message')->toString();
        $secretKey = $request->string('secret_key')->toString();
        $receivedHmacHex = $request->string('hmac')->toString();
        $algorithm = strtolower($request->string('algorithm', 'sha256')->toString());

        // Recalculate HMAC using the same algorithm
        $computedHmac = hash_hmac($algorithm, $message, $secretKey, false);

        // Use hash_equals for timing-attack safe comparison
        $isValid = hash_equals($computedHmac, $receivedHmacHex);

        $messagePreview = mb_substr($message, 0, 80);
        if (mb_strlen($message) > 80) {
            $messagePreview .= '...';
        }

        return response()->json([
            'success' => true,
            'data' => [
                'is_valid' => $isValid,
                'received_hmac' => $receivedHmacHex,
                'computed_hmac' => $computedHmac,
                'algorithm' => strtoupper($algorithm),
                'steps' => [
                    [
                        'number' => 1,
                        'title' => 'Recalculate HMAC',
                        'description' => 'Using the received message and the shared secret key, recalculate the HMAC using the same algorithm.',
                        'input' => "Message: \"{$messagePreview}\"\nSecret Key: " . $this->maskKey($secretKey),
                        'output' => "Computed HMAC: {$computedHmac}",
                    ],
                    [
                        'number' => 2,
                        'title' => 'Compare HMACs',
                        'description' => 'Compare the received HMAC with the computed HMAC using a timing-attack safe comparison (hash_equals).',
                        'input' => "Received: {$receivedHmacHex}\nComputed: {$computedHmac}",
                        'output' => $isValid
                            ? 'MATCH - HMACs are identical'
                            : 'MISMATCH - HMACs differ',
                    ],
                    [
                        'number' => 3,
                        'title' => 'Validation Result',
                        'description' => $isValid
                            ? 'The message is authentic and has not been tampered with. The sender possessed the correct secret key.'
                            : 'The message may have been tampered with, or the secret key is incorrect.',
                        'input' => 'Comparison result',
                        'output' => $isValid
                            ? '✅ VALID - Message integrity and authenticity confirmed'
                            : '❌ INVALID - Integrity or authenticity failed',
                    ],
                ],
            ],
        ]);
    }

    /**
     * Helper method to mask a secret key for display.
     *
     * @param string $key
     * @return string
     */
    private function maskKey(string $key): string
    {
        if (strlen($key) <= 16) {
            return str_repeat('*', strlen($key));
        }
        return substr($key, 0, 6) . str_repeat('*', strlen($key) - 12) . substr($key, -6);
    }
}
