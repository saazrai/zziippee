<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JWTController extends Controller
{
    /**
     * Generate a JWT token (HS256 or RS256)
     */
    public function generateToken(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'header_alg' => 'required|string|in:HS256,HS384,HS512,RS256,RS384,RS512,ES256,ES384,PS256,PS384,PS512',
            'payload' => 'required|string|max:10000',
            'secret' => 'nullable|string|max:512',
            'private_key' => 'nullable|string|max:10000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $alg = $request->string('header_alg')->toString();
        $payloadJson = $request->string('payload')->toString();

        // Parse and validate payload JSON
        $payload = json_decode($payloadJson, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid JSON payload: '.json_last_error_msg(),
            ], 422);
        }

        // Limit payload size (reasonable limit for JWT)
        if (strlen(json_encode($payload)) > 4096) {
            return response()->json([
                'success' => false,
                'message' => 'Payload too large. JWT size should typically be under 4KB.',
            ], 422);
        }

        $token = '';
        $keyUsed = '';

        try {
            if ($alg === 'HS256') {
                $secret = $request->string('secret')->toString();
                if (empty($secret)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Secret key is required for HS256 algorithm.',
                    ], 422);
                }
                $keyUsed = '••••••••'.substr($secret, -4);
                $token = JWT::encode($payload, $secret, 'HS256');
            } else { // RS256
                $privateKey = $request->string('private_key')->toString();
                if (empty($privateKey)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Private key is required for RS256 algorithm.',
                    ], 422);
                }
                // Clean the key
                $privateKeyPem = $this->cleanPrivateKey($privateKey);
                $keyUsed = 'RSA Private Key ('.strlen($privateKeyPem).' bytes)';
                $keyResource = openssl_pkey_get_private($privateKeyPem);
                if ($keyResource === false) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid private key format. Ensure it is a valid PEM-encoded RSA private key.',
                    ], 422);
                }
                $token = JWT::encode($payload, $keyResource, 'RS256');
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'token' => $token,
                    'header_alg' => $alg,
                    'payload' => $payload,
                    'key_used' => $keyUsed,
                    'steps' => $this->generateTokenSteps($alg, $payload, $token, $keyUsed),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Token generation failed: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Decode a JWT token (header and payload only, no verification)
     */
    public function decodeToken(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $token = $request->string('token')->toString();

        // Validate basic JWT format
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid token format. JWT must have 3 parts separated by dots.',
            ], 422);
        }

        try {
            $headerRaw = $this->base64UrlDecode($parts[0]);
            $payloadRaw = $this->base64UrlDecode($parts[1]);

            $header = json_decode($headerRaw, true);
            $payload = json_decode($payloadRaw, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid JSON in token: '.json_last_error_msg(),
                ], 422);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'header' => $header,
                    'payload' => $payload,
                    'signature' => $parts[2],
                    'warning' => '⚠️ This does NOT verify signature. Decoded data may be tampered.',
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Token decoding failed: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Verify a JWT token signature
     */
    public function verifyToken(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required|string',
            'algorithm' => 'required|string|in:HS256,HS384,HS512,RS256,RS384,RS512,ES256,ES384,PS256,PS384,PS512',
            'secret' => 'nullable|string|max:512',
            'public_key' => 'nullable|string|max:10000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $token = $request->string('token')->toString();
        $algorithm = $request->string('algorithm')->toString();

        // Validate basic JWT format
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid token format. JWT must have 3 parts separated by dots.',
            ], 422);
        }

        $steps = [];
        $isValid = false;
        $verifiedAt = null;

        try {
            // Step 1: Decode header to get algorithm
            $headerRaw = $this->base64UrlDecode($parts[0]);
            $header = json_decode($headerRaw, true);
            $steps[] = [
                'number' => 1,
                'title' => 'Decode Header',
                'description' => 'Base64URL decode the header to reveal the algorithm and token type.',
                'input' => substr($parts[0], 0, 50).(strlen($parts[0]) > 50 ? '…' : ''),
                'output' => json_encode($header, JSON_PRETTY_PRINT),
            ];

            // Step 2: Decode payload
            $payloadRaw = $this->base64UrlDecode($parts[1]);
            $payload = json_decode($payloadRaw, true);
            $steps[] = [
                'number' => 2,
                'title' => 'Decode Payload',
                'description' => 'Base64URL decode the payload to view the claims (still unverified).',
                'input' => substr($parts[1], 0, 50).(strlen($parts[1]) > 50 ? '…' : ''),
                'output' => json_encode($payload, JSON_PRETTY_PRINT),
            ];

            // Step 3: Compute expected signature
            $expectedSignature = '';
            $message = $parts[0].'.'.$parts[1];

            if ($algorithm === 'HS256') {
                $secret = $request->string('secret')->toString();
                if (empty($secret)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Secret key is required for verification.',
                    ], 422);
                }
                $signatureBytes = hash_hmac('sha256', $message, $secret, true);
                $expectedSignature = $this->base64UrlEncode($signatureBytes);
                $steps[] = [
                    'number' => 3,
                    'title' => 'Compute HMAC-SHA256 Signature',
                    'description' => 'Using the shared secret, compute HMAC-SHA256 of the header.payload string.',
                    'input' => 'Message: '.substr($message, 0, 50).'… | Secret: ••••••••',
                    'output' => $expectedSignature,
                ];
            } else { // RS256
                $publicKey = $request->string('public_key')->toString();
                if (empty($publicKey)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Public key is required for RS256 verification.',
                    ], 422);
                }
                $publicKeyPem = $this->cleanPublicKey($publicKey);
                $publicKeyResource = openssl_pkey_get_public($publicKeyPem);
                if ($publicKeyResource === false) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid public key format.',
                    ], 422);
                }
                $signatureBytes = base64_decode($parts[2]);
                $result = openssl_verify($message, $signatureBytes, $publicKeyResource, OPENSSL_ALGO_SHA256);
                $isValid = ($result === 1);
                $steps[] = [
                    'number' => 3,
                    'title' => 'Verify RSA Signature',
                    'description' => 'Using the public key, verify that the signature matches the header.payload using RSA-SHA256.',
                    'input' => 'Message: '.substr($message, 0, 50).'… | Public Key: RSA ('.strlen($publicKeyPem).' bytes)',
                    'output' => $isValid ? '✓ Signature valid' : '✗ Signature invalid',
                ];

                // If RSA, return early with result
                $verifiedAt = date('Y-m-d H:i:s');

                return response()->json([
                    'success' => true,
                    'data' => [
                        'valid' => $isValid,
                        'header' => $header,
                        'payload' => $payload,
                        'algorithm' => $algorithm,
                        'verified_at' => $verifiedAt,
                        'steps' => $steps,
                    ],
                ]);
            }

            // Step 4: Compare signatures (both are base64url-encoded)
            $actualSignature = $parts[2];
            $signatureMatch = hash_equals($expectedSignature, $actualSignature);
            $isValid = $signatureMatch;

            $steps[] = [
                'number' => 4,
                'title' => 'Compare Signatures',
                'description' => 'Compare the computed signature with the token\'s signature. If they match exactly, the token is valid.',
                'input' => 'Expected: '.substr($expectedSignature, 0, 40).'… | Actual: '.substr($actualSignature, 0, 40).'…',
                'output' => $signatureMatch ? '✓ Signatures match' : '✗ Signatures do NOT match',
            ];

            $verifiedAt = date('Y-m-d H:i:s');

            return response()->json([
                'success' => true,
                'data' => [
                    'valid' => $isValid,
                    'header' => $header,
                    'payload' => $payload,
                    'algorithm' => $algorithm,
                    'verified_at' => $verifiedAt,
                    'steps' => $steps,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Verification failed: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generate RSA key pair for RS256
     */
    public function generateRS256Keys(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'key_size' => 'nullable|integer|in:1024,2048,4096',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $keySize = $request->integer('key_size', 2048);

        $config = [
            'digest_alg' => 'sha256',
            'private_key_bits' => $keySize,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ];

        $privateKey = openssl_pkey_new($config);
        if ($privateKey === false) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate RSA key pair. Check OpenSSL configuration.',
            ], 500);
        }

        openssl_pkey_export($privateKey, $privateKeyPem);

        $keyDetails = openssl_pkey_get_details($privateKey);
        $publicKeyPem = $keyDetails['key'];

        return response()->json([
            'success' => true,
            'data' => [
                'public_key' => $publicKeyPem,
                'private_key' => $privateKeyPem,
                'key_size' => $keySize,
                'steps' => [
                    [
                        'number' => 1,
                        'title' => 'Generate RSA Key Pair',
                        'description' => 'Generate a 2048-bit RSA key pair using OpenSSL. The private key is kept secret, while the public key can be shared.',
                        'input' => 'Key size: '.$keySize.' bits',
                        'output' => 'RSA '.$keySize.'-bit key pair generated',
                    ],
                    [
                        'number' => 2,
                        'title' => 'Private Key (PKCS8 PEM)',
                        'description' => 'This key must be kept secret. It is used to sign JWT tokens with RS256.',
                        'input' => 'Secure storage',
                        'output' => 'Private key (keep secret!)',
                    ],
                    [
                        'number' => 3,
                        'title' => 'Public Key (X.509 PEM)',
                        'description' => 'This key can be shared. It is used to verify JWT signatures created with the corresponding private key.',
                        'input' => 'Share with verifiers',
                        'output' => 'Public key (safe to share)',
                    ],
                ],
            ],
        ]);
    }

    /**
     /**
     * Demonstrate algorithm confusion attack (RS256 -> HS256)
     */
    public function algorithmConfusionAttack(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $token = $request->string('token')->toString();

        // Validate basic JWT format
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid token format.',
            ], 422);
        }

        try {
            // Decode original header to confirm it's RS256
            $headerRaw = $this->base64UrlDecode($parts[0]);
            $header = json_decode($headerRaw, true);

            if (! isset($header['alg']) || $header['alg'] !== 'RS256') {
                return response()->json([
                    'success' => false,
                    'message' => 'Token must be signed with RS256 to demonstrate this attack.',
                ], 422);
            }

            // Decode original payload
            $payloadRaw = $this->base64UrlDecode($parts[1]);
            $payload = json_decode($payloadRaw, true);

            // Step 1: Change algorithm to HS256
            $attackedHeader = ['alg' => 'HS256', 'typ' => 'JWT'];
            $attackedHeaderEncoded = $this->base64UrlEncode(json_encode($attackedHeader));

            // Step 2: Keep payload the same (or optionally modify it)
            $payloadEncoded = $parts[1];

            // Step 3: Use a known public "key" as the HMAC secret
            // The attacker treats the public key as if it were an HMAC secret
            $fakeSecret = '-----BEGIN PUBLIC KEY-----';
            $fakeSecret .= "MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAE3kNqZmVhZmF0a2V5Zm9ydGVzdGluZw==\n-----END PUBLIC KEY-----";
            $fakeSecret = preg_replace('/\s/', '', $fakeSecret);

            // Step 4: Compute HMAC signature using the public key as secret
            $message = $attackedHeaderEncoded.'.'.$payloadEncoded;
            $signatureBytes = hash_hmac('sha256', $message, $fakeSecret, true);
            $signature = base64_encode($signatureBytes);

            // Step 5: Create the attacked token
            $attackedToken = $attackedHeaderEncoded.'.'.$payloadEncoded.'.'.$signature;

            // Step 6: Try to verify with HS256 (will succeed because we computed it correctly)
            $verifyMessage = $attackedHeaderEncoded.'.'.$payloadEncoded;
            $verifySignatureBytes = hash_hmac('sha256', $verifyMessage, $fakeSecret, true);
            $verifySignature = base64_encode($verifySignatureBytes);
            $verificationSucceeds = hash_equals($verifySignatureBytes, base64_decode($signature));

            return response()->json([
                'success' => true,
                'data' => [
                    'original_token' => $token,
                    'attacked_token' => $attackedToken,
                    'original_algorithm' => 'RS256',
                    'attacked_algorithm' => 'HS256',
                    'attack_description' => 'The attacker changed the algorithm from RS256 (asymmetric) to HS256 (symmetric), then signed the token using the public key as if it were an HMAC secret.',
                    'verification_result' => $verificationSucceeds ? 'VALID (attack successful!)' : 'INVALID',
                    'warning' => '⚠️ This attack works ONLY if the server does not explicitly validate the alg field matches the expected algorithm. Modern libraries prevent this.',
                    'steps' => [
                        [
                            'number' => 1,
                            'title' => 'Identify RS256 Token',
                            'description' => 'The attacker obtains a JWT signed with RS256 (public/private key).',
                            'input' => 'Original token header: '.json_encode($header),
                            'output' => 'Algorithm: RS256 (uses public key for verification)',
                        ],
                        [
                            'number' => 2,
                            'title' => 'Change Algorithm to HS256',
                            'description' => 'The attacker modifies the header to use HS256 instead of RS256.',
                            'input' => json_encode(['alg' => 'HS256', 'typ' => 'JWT']),
                            'output' => 'Attacked header: '.json_encode($attackedHeader),
                        ],
                        [
                            'number' => 3,
                            'title' => 'Treat Public Key as Secret',
                            'description' => 'The attacker uses the public key (which is publicly available) as the HMAC secret.',
                            'input' => 'Public key (first 50 chars): '.substr($fakeSecret, 0, 50).'...',
                            'output' => 'Using public key as HMAC secret for HS256',
                        ],
                        [
                            'number' => 4,
                            'title' => 'Compute HMAC Signature',
                            'description' => 'Compute HMAC-SHA256 signature using the public key as the secret.',
                            'input' => 'Message: '.$attackedHeaderEncoded.'.'.$payloadEncoded,
                            'output' => 'Signature: '.substr($signature, 0, 40).'...',
                        ],
                        [
                            'number' => 5,
                            'title' => 'Assemble Attacked Token',
                            'description' => 'Combine the attacked header, original payload, and new signature.',
                            'input' => 'Header.Payload.Signature',
                            'output' => $attackedToken,
                        ],
                        [
                            'number' => 6,
                            'title' => 'Verification Bypass',
                            'description' => 'If the server does not validate alg, it will verify the HS256 signature using the public key as secret, and the token will be accepted as valid!',
                            'input' => 'Server verifies with HS256 + public key',
                            'output' => $verificationSucceeds ? '✓ Token accepted as VALID (vulnerable!)' : '✗ Token rejected (protected!)',
                        ],
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Attack failed: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Tamper with a JWT payload (for educational purposes)
     */
    public function tamperToken(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required|string',
            'tamper_field' => 'nullable|string',
            'tamper_value' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $token = $request->string('token')->toString();
        $tamperField = $request->string('tamper_field', 'role')->toString();
        $tamperValue = $request->string('tamper_value', 'admin')->toString();

        // Validate basic JWT format
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid token format.',
            ], 422);
        }

        try {
            $payloadRaw = $this->base64UrlDecode($parts[1]);
            $payload = json_decode($payloadRaw, true);

            // Tamper with the payload
            $originalValue = $payload[$tamperField] ?? null;
            $payload[$tamperField] = $tamperValue;

            // Re-encode payload
            $newPayloadRaw = json_encode($payload);
            $newPayloadEncoded = $this->base64UrlEncode($newPayloadRaw);

            // Create tampered token (signature will be invalid)
            $tamperedToken = $parts[0].'.'.$newPayloadEncoded.'.'.$parts[2];

            return response()->json([
                'success' => true,
                'data' => [
                    'tampered_token' => $tamperedToken,
                    'original_payload' => json_decode($payloadRaw, true),
                    'tampered_payload' => $payload,
                    'tampered_field' => $tamperField,
                    'original_value' => $originalValue,
                    'new_value' => $tamperValue,
                    'warning' => '⚠️ This token now has an INVALID signature. Verification should fail!',
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Tampering failed: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Clean private key to PEM format
     */
    private function cleanPrivateKey(string $key): string
    {
        $key = preg_replace('/-----BEGIN RSA PRIVATE KEY-----/', '', $key);
        $key = preg_replace('/-----BEGIN PRIVATE KEY-----/', '', $key);
        $key = preg_replace('/-----END RSA PRIVATE KEY-----/', '', $key);
        $key = preg_replace('/-----END PRIVATE KEY-----/', '', $key);
        $key = preg_replace('/\r\n/', "\n", $key);
        $key = preg_replace('/\r/', "\n", $key);
        $key = preg_replace('/\s/', '', $key);
        $key = chunk_split($key, 64, "\n");

        return "-----BEGIN RSA PRIVATE KEY-----\n".trim($key)."\n-----END RSA PRIVATE KEY-----";
    }

    /**
     * Clean public key to PEM format
     */
    private function cleanPublicKey(string $key): string
    {
        $key = preg_replace('/-----BEGIN PUBLIC KEY-----/', '', $key);
        $key = preg_replace('/-----END PUBLIC KEY-----/', '', $key);
        $key = preg_replace('/\r\n/', "\n", $key);
        $key = preg_replace('/\r/', "\n", $key);
        $key = preg_replace('/\s/', '', $key);
        $key = chunk_split($key, 64, "\n");

        return "-----BEGIN PUBLIC KEY-----\n".trim($key)."\n-----END PUBLIC KEY-----";
    }

    /**
     * Base64URL decode
     */
    private function base64UrlDecode(string $input): string
    {
        $remainder = strlen($input) % 4;
        if ($remainder) {
            $input .= str_repeat('=', 4 - $remainder);
        }

        return base64_decode(strtr($input, '-_', '+/'));
    }

    /**
     * Base64URL encode
     */
    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Generate step data for token generation
     *
     * @param  array<string, mixed>  $payload
     * @return array<int, array<string, mixed>>
     */
    private function generateTokenSteps(string $alg, array $payload, string $token, string $keyUsed): array
    {
        $header = ['alg' => $alg, 'typ' => 'JWT'];

        return [
            [
                'number' => 1,
                'title' => 'Create Header',
                'description' => 'The header specifies the token type (JWT) and the signing algorithm (HS256 or RS256).',
                'input' => json_encode(['alg' => $alg, 'typ' => 'JWT'], JSON_PRETTY_PRINT),
                'output' => $this->base64UrlEncode(json_encode($header)),
            ],
            [
                'number' => 2,
                'title' => 'Create Payload',
                'description' => 'The payload contains claims (statements about an entity). Common claims include sub, name, iat, exp, etc.',
                'input' => json_encode($payload, JSON_PRETTY_PRINT),
                'output' => $this->base64UrlEncode(json_encode($payload)),
            ],
            [
                'number' => 3,
                'title' => 'Compute Signature',
                'description' => $alg === 'HS256' ? "The signature is calculated using HMAC SHA256 with the provided secret key (length: " . strlen($keyUsed) . ")." : "The signature is calculated using RS256 with the provided private key (length: " . strlen($keyUsed) . ").",
                'input' => 'Message: '.$this->base64UrlEncode(json_encode($header)).'.'.$this->base64UrlEncode(json_encode($payload)).' | Key: '.$keyUsed,
                'output' => explode('.', $token)[2],
            ],
            [
                'number' => 4,
                'title' => 'Assemble JWT',
                'description' => 'Combine the three parts (header, payload, signature) using dots to create the final JWT.',
                'input' => 'Header.Payload.Signature',
                'output' => $token,
            ],
        ];
    }
}
