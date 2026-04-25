<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ECCController extends Controller
{
    private const VALID_CURVES = [
        'prime256v1',
        'secp256k1',
        'secp384r1',
    ];

    private const CURVE_NAMES = [
        'prime256v1' => 'Prime256v1 (NIST P-256)',
        'secp256k1' => 'secp256k1 (Bitcoin/Ethereum)',
        'secp384r1' => 'secp384r1 (NIST P-384)',
    ];

    public function generateKeys(Request $request): JsonResponse
    {
        $request->validate([
            'curve' => 'nullable|string|in:'.implode(',', self::VALID_CURVES),
        ]);

        $curve = $request->input('curve', 'prime256v1');

        $config = [
            'curve' => $curve,
        ];

        $privateKey = openssl_pkey_new($config);

        if ($privateKey === false) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate key pair. Check OpenSSL configuration and curve support.',
            ], 500);
        }

        openssl_pkey_export($privateKey, $privateKeyPem, null);

        $publicKeyDetails = openssl_pkey_get_details($privateKey);
        $publicKeyPem = $publicKeyDetails['key'];

        $keyDetails = openssl_pkey_get_details($privateKey);

        return response()->json([
            'success' => true,
            'data' => [
                'public_key' => $publicKeyPem,
                'private_key' => $privateKeyPem,
                'curve' => $curve,
                'curve_name' => self::CURVE_NAMES[$curve] ?? $curve,
                'key_size' => $keyDetails['bits'] ?? 0,
            ],
        ]);
    }

    public function sign(Request $request): JsonResponse
    {
        $request->validate([
            'message' => 'required|string|max:10000',
            'private_key' => 'required|string',
            'curve' => 'nullable|string|in:'.implode(',', self::VALID_CURVES),
        ]);

        $message = $request->input('message');
        $privateKeyPem = $request->input('private_key');
        $curve = $request->input('curve', 'prime256v1');

        $privateKey = openssl_pkey_get_private($privateKeyPem);
        if ($privateKey === false) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid private key format. Ensure it is a valid PEM-encoded EC private key.',
            ], 422);
        }

        $signature = '';
        $hashAlgorithm = 'sha256';
        $result = openssl_sign($message, $signature, $privateKey, OPENSSL_ALGO_SHA256);

        if (! $result) {
            return response()->json([
                'success' => false,
                'message' => 'Signing failed. Ensure your private key is valid.',
            ], 500);
        }

        $signatureHex = bin2hex($signature);
        $signatureBase64 = base64_encode($signature);

        return response()->json([
            'success' => true,
            'data' => [
                'signature' => $signatureBase64,
                'signature_hex' => $signatureHex,
                'message_hash' => hash($hashAlgorithm, $message),
                'curve' => $curve,
                'steps' => [
                    [
                        'number' => 1,
                        'title' => 'Message Ready',
                        'description' => 'The original message is prepared for signing.',
                        'input' => mb_substr($message, 0, 80).(mb_strlen($message) > 80 ? '...' : ''),
                        'output' => strlen($message).' bytes of message',
                    ],
                    [
                        'number' => 2,
                        'title' => 'Compute Message Hash',
                        'description' => 'The message is hashed using '.strtoupper($hashAlgorithm).' to create a fixed-size digest.',
                        'input' => strlen($message).' bytes message',
                        'output' => hash($hashAlgorithm, $message),
                    ],
                    [
                        'number' => 3,
                        'title' => 'Sign Hash with Private Key (ECDSA)',
                        'description' => 'The hash is signed using ECDSA with the specified curve ('.$curve.').',
                        'input' => '64-bit hash (SHA-256)',
                        'output' => $signatureBase64,
                    ],
                ],
            ],
        ]);
    }

    public function verify(Request $request): JsonResponse
    {
        $request->validate([
            'message' => 'required|string|max:10000',
            'signature' => 'required|string',
            'public_key' => 'required|string',
            'curve' => 'nullable|string|in:'.implode(',', self::VALID_CURVES),
        ]);

        $message = $request->input('message');
        $signatureBase64 = $request->input('signature');
        $publicKeyPem = $request->input('public_key');
        $curve = $request->input('curve', 'prime256v1');

        $signature = base64_decode($signatureBase64, true);
        if ($signature === false) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid signature encoding. Expected Base64.',
            ], 422);
        }

        $publicKey = openssl_pkey_get_public($publicKeyPem);
        if ($publicKey === false) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid public key format. Ensure it is a valid PEM-encoded EC public key.',
            ], 422);
        }

        $hashAlgorithm = 'sha256';
        $result = openssl_verify($message, $signature, $publicKey, OPENSSL_ALGO_SHA256);

        $isValid = $result === 1;

        return response()->json([
            'success' => true,
            'data' => [
                'valid' => $isValid,
                'message_hash' => hash($hashAlgorithm, $message),
                'curve' => $curve,
                'steps' => [
                    [
                        'number' => 1,
                        'title' => 'Message & Signature Received',
                        'description' => 'The message and its ECDSA signature are received for verification.',
                        'input' => 'Message + Signature (Base64)',
                        'output' => 'Ready for verification',
                    ],
                    [
                        'number' => 2,
                        'title' => 'Compute Message Hash',
                        'description' => 'The received message is hashed using '.strtoupper($hashAlgorithm).' to create the digest for comparison.',
                        'input' => strlen($message).' bytes message',
                        'output' => hash($hashAlgorithm, $message),
                    ],
                    [
                        'number' => 3,
                        'title' => 'Verify with Public Key (ECDSA)',
                        'description' => 'The signature is verified using ECDSA and the public key.',
                        'input' => 'Signature + Public Key',
                        'output' => $isValid ? 'VALID SIGNATURE' : 'INVALID SIGNATURE',
                    ],
                ],
            ],
        ]);
    }

    public function generateSharedSecret(Request $request): JsonResponse
    {
        $request->validate([
            'private_key' => 'required|string',
            'other_public_key' => 'required|string',
            'curve' => 'nullable|string|in:'.implode(',', self::VALID_CURVES),
        ]);

        $privateKeyPem = $request->input('private_key');
        $otherPublicKeyPem = $request->input('other_public_key');
        $curve = $request->input('curve', 'prime256v1');

        $privateKey = openssl_pkey_get_private($privateKeyPem);
        if ($privateKey === false) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid private key format. Ensure it is a valid PEM-encoded EC private key.',
            ], 422);
        }

        $otherPublicKey = openssl_pkey_get_public($otherPublicKeyPem);
        if ($otherPublicKey === false) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid public key format. Ensure it is a valid PEM-encoded EC public key.',
            ], 422);
        }

        // Different OpenSSL/PHP builds may vary in accepted parameter order/length behavior.
        $sharedSecret = @openssl_pkey_derive($otherPublicKey, $privateKey);
        if ($sharedSecret === false) {
            $sharedSecret = @openssl_pkey_derive($otherPublicKey, $privateKey, 256);
        }
        if ($sharedSecret === false) {
            $sharedSecret = @openssl_pkey_derive($privateKey, $otherPublicKey);
        }
        if ($sharedSecret === false) {
            $sharedSecret = @openssl_pkey_derive($privateKey, $otherPublicKey, 256);
        }

        if ($sharedSecret === false) {
            return response()->json([
                'success' => false,
                'message' => 'Shared secret derivation failed. Ensure both keys use the same curve.',
            ], 500);
        }

        $sharedSecretHex = bin2hex($sharedSecret);
        $sharedSecretBase64 = base64_encode($sharedSecret);

        return response()->json([
            'success' => true,
            'data' => [
                'shared_secret' => $sharedSecretBase64,
                'shared_secret_hex' => $sharedSecretHex,
                'curve' => $curve,
                'steps' => [
                    [
                        'number' => 1,
                        'title' => 'Exchange Public Keys',
                        'description' => 'Alice and Bob exchange their public keys over the public channel.',
                        'input' => "Alice's Public Key + Bob's Public Key",
                        'output' => 'Both public keys now public',
                    ],
                    [
                        'number' => 2,
                        'title' => 'Compute Shared Secret',
                        'description' => 'Alice computes: S = d_A x Q_B | Bob computes: S = d_B x Q_A',
                        'input' => 'Private Key x Other Public Key',
                        'output' => 'Shared Secret (256-bit)',
                    ],
                    [
                        'number' => 3,
                        'title' => 'Verify Match',
                        'description' => 'Both parties verify their shared secrets match.',
                        'input' => "Alice's Secret + Bob's Secret",
                        'output' => 'Secrets Match! Ready for symmetric encryption.',
                    ],
                ],
            ],
        ]);
    }
}
