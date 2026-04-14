<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RSAController extends Controller
{
    private const PADDING_MAP = [
        'OAEP'  => OPENSSL_PKCS1_OAEP_PADDING,
        'PKCS1' => OPENSSL_PKCS1_PADDING,
    ];

    public function generateKeys(Request $request): JsonResponse
    {
        $request->validate([
            'key_size' => 'nullable|integer|in:1024,2048,4096',
        ]);

        $keySize = $request->integer('key_size', 2048);

        $keyPair = openssl_pkey_new([
            'digest_alg'       => 'sha256',
            'private_key_bits' => $keySize,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ]);

        if ($keyPair === false) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate key pair. Check OpenSSL configuration.',
            ], 500);
        }

        openssl_pkey_export($keyPair, $privateKey);
        $keyDetails = openssl_pkey_get_details($keyPair);
        $publicKey  = $keyDetails['key'];

        return response()->json([
            'success' => true,
            'data'    => [
                'public_key'  => $publicKey,
                'private_key' => $privateKey,
                'key_size'    => $keySize,
            ],
        ]);
    }

    public function encrypt(Request $request): JsonResponse
    {
        $request->validate([
            'plaintext'    => 'required|string|max:10000',
            'public_key'   => 'required|string',
            'padding_mode' => 'nullable|string|in:OAEP,PKCS1',
        ]);

        $plaintext    = $request->string('plaintext')->toString();
        $publicKeyPem = $request->string('public_key')->toString();
        $paddingMode  = strtoupper($request->string('padding_mode', 'OAEP')->toString());

        $publicKey = openssl_pkey_get_public($publicKeyPem);
        if ($publicKey === false) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid public key format. Ensure it is a valid PEM-encoded RSA public key.',
            ], 422);
        }

        $keyDetails = openssl_pkey_get_details($publicKey);
        $keyBits    = $keyDetails['bits'] ?? 0;
        $maxBytes   = $paddingMode === 'OAEP' ? ($keyBits / 8) - 42 : ($keyBits / 8) - 11;

        if (strlen($plaintext) > $maxBytes) {
            return response()->json([
                'success' => false,
                'message' => "Plaintext too long for {$keyBits}-bit key with {$paddingMode} padding. Maximum {$maxBytes} bytes.",
            ], 422);
        }

        $padding   = self::PADDING_MAP[$paddingMode] ?? OPENSSL_PKCS1_OAEP_PADDING;
        $encrypted = '';
        $result    = openssl_public_encrypt($plaintext, $encrypted, $publicKey, $padding);

        if (! $result) {
            return response()->json([
                'success' => false,
                'message' => 'Encryption failed. Ensure your public key is valid.',
            ], 500);
        }

        $ciphertextBase64 = base64_encode($encrypted);
        $plaintextPreview = mb_substr($plaintext, 0, 80).(mb_strlen($plaintext) > 80 ? '…' : '');

        return response()->json([
            'success' => true,
            'data'    => [
                'ciphertext'       => $ciphertextBase64,
                'padding_mode'     => $paddingMode,
                'key_bits'         => $keyBits,
                'plaintext_length' => strlen($plaintext),
                'steps'            => [
                    [
                        'number'      => 1,
                        'title'       => 'Plaintext Ready',
                        'description' => 'The original message ('.strlen($plaintext).' bytes) is prepared for RSA encryption.',
                        'input'       => $plaintextPreview,
                        'output'      => strlen($plaintext).' bytes of plaintext',
                    ],
                    [
                        'number'      => 2,
                        'title'       => 'Apply '.$paddingMode.' Padding',
                        'description' => $paddingMode === 'OAEP'
                            ? 'OAEP (Optimal Asymmetric Encryption Padding) adds random bytes and a hash mask to prevent chosen-ciphertext attacks. Recommended for all new systems.'
                            : 'PKCS#1 v1.5 padding prepends a structured block before the plaintext. Simpler but more vulnerable than OAEP to certain oracle attacks.',
                        'input'       => strlen($plaintext).' bytes plaintext',
                        'output'      => ($keyBits / 8).' bytes padded block (RSA block size)',
                    ],
                    [
                        'number'      => 3,
                        'title'       => 'Encrypt with RSA Public Key',
                        'description' => 'The padded block is encrypted using the recipient\'s RSA public key via modular exponentiation (m^e mod n). Only the private key holder can reverse this.',
                        'input'       => ($keyBits / 8).' bytes padded block',
                        'output'      => $ciphertextBase64,
                    ],
                ],
            ],
        ]);
    }

    public function decrypt(Request $request): JsonResponse
    {
        $request->validate([
            'ciphertext'   => 'required|string',
            'private_key'  => 'required|string',
            'padding_mode' => 'nullable|string|in:OAEP,PKCS1',
        ]);

        $ciphertextBase64 = $request->string('ciphertext')->toString();
        $privateKeyPem    = $request->string('private_key')->toString();
        $paddingMode      = strtoupper($request->string('padding_mode', 'OAEP')->toString());

        $privateKey = openssl_pkey_get_private($privateKeyPem);
        if ($privateKey === false) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid private key format. Ensure it is a valid PEM-encoded RSA private key.',
            ], 422);
        }

        $ciphertextRaw = base64_decode($ciphertextBase64, true);
        if ($ciphertextRaw === false) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid ciphertext encoding. Expected Base64.',
            ], 422);
        }

        $padding   = self::PADDING_MAP[$paddingMode] ?? OPENSSL_PKCS1_OAEP_PADDING;
        $plaintext = '';
        $result    = openssl_private_decrypt($ciphertextRaw, $plaintext, $privateKey, $padding);

        if (! $result) {
            return response()->json([
                'success' => false,
                'message' => 'Decryption failed. Ensure the private key matches the public key used for encryption and the padding mode is correct.',
            ], 422);
        }

        $keyDetails = openssl_pkey_get_details($privateKey);
        $keyBits    = $keyDetails['bits'] ?? 0;

        return response()->json([
            'success' => true,
            'data'    => [
                'plaintext'    => $plaintext,
                'padding_mode' => $paddingMode,
                'key_bits'     => $keyBits,
                'steps'        => [
                    [
                        'number'      => 1,
                        'title'       => 'Decode Ciphertext',
                        'description' => 'The Base64-encoded ciphertext is decoded back to raw bytes for RSA processing.',
                        'input'       => mb_substr($ciphertextBase64, 0, 64).'…',
                        'output'      => strlen($ciphertextRaw).' bytes raw ciphertext',
                    ],
                    [
                        'number'      => 2,
                        'title'       => 'Decrypt with RSA Private Key',
                        'description' => 'The raw ciphertext is decrypted using the RSA private key via modular exponentiation (c^d mod n), reversing the original encryption.',
                        'input'       => strlen($ciphertextRaw).' bytes raw ciphertext',
                        'output'      => ($keyBits / 8).' bytes padded block recovered',
                    ],
                    [
                        'number'      => 3,
                        'title'       => 'Strip '.$paddingMode.' Padding → Plaintext',
                        'description' => 'The '.$paddingMode.' padding is verified and stripped, recovering the original plaintext.',
                        'input'       => 'Padded block',
                        'output'      => $plaintext,
                    ],
                ],
            ],
        ]);
    }
}
