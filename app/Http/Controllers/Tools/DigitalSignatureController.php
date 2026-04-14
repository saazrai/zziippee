<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DigitalSignatureController extends Controller
{
    private const ALGO_MAP = [
        'SHA256' => OPENSSL_ALGO_SHA256,
        'SHA384' => OPENSSL_ALGO_SHA384,
        'SHA512' => OPENSSL_ALGO_SHA512,
    ];

    /**
     * Decrypt an RSA PKCS#1 v1.5 signature with the public key and extract
     * the raw hash hex from the DigestInfo ASN.1 wrapper.
     *
     * DigestInfo DER structure for SHA-256/384/512 always has a 19-byte header;
     * the actual hash bytes begin at offset 19.
     */
    private function decryptSignatureHash(mixed $publicKey, string $signatureRaw): ?string
    {
        $digestInfo = '';
        $ok = openssl_public_decrypt($signatureRaw, $digestInfo, $publicKey, OPENSSL_PKCS1_PADDING);
        if (! $ok || strlen($digestInfo) < 20) {
            return null;
        }

        // Skip the 19-byte DigestInfo header; everything after is the raw hash
        $hashBytes = substr($digestInfo, 19);

        return bin2hex($hashBytes);
    }

    public function generateKeys(Request $request): JsonResponse
    {
        $request->validate([
            'key_size' => 'nullable|integer|in:1024,2048,4096',
        ]);

        $keySize = $request->integer('key_size', 2048);

        $config = [
            'digest_alg'       => 'sha256',
            'private_key_bits' => $keySize,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ];

        $keyPair = openssl_pkey_new($config);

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

    public function signMessage(Request $request): JsonResponse
    {
        $request->validate([
            'message'     => 'required|string|max:10000',
            'private_key' => 'required|string',
            'algorithm'   => 'nullable|string|in:SHA256,SHA384,SHA512',
        ]);

        $message       = $request->string('message')->toString();
        $privateKeyPem = $request->string('private_key')->toString();
        $algorithm     = strtoupper($request->string('algorithm', 'SHA256')->toString());

        // Step 1: hash the message
        $hashAlgo    = strtolower($algorithm); // sha256 / sha384 / sha512
        $messageHash = hash($hashAlgo, $message);

        // Load private key – never log it
        $privateKey = openssl_pkey_get_private($privateKeyPem);
        if ($privateKey === false) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid private key format. Ensure it is a valid PEM-encoded RSA private key.',
            ], 422);
        }

        $opensslAlg = self::ALGO_MAP[$algorithm] ?? OPENSSL_ALGO_SHA256;

        // Step 2: sign (hash + encrypt with private key)
        $signatureRaw = '';
        $result       = openssl_sign($message, $signatureRaw, $privateKey, $opensslAlg);

        if (! $result) {
            return response()->json([
                'success' => false,
                'message' => 'Signing failed. Ensure your private key is valid.',
            ], 500);
        }

        $signatureBase64 = base64_encode($signatureRaw);

        return response()->json([
            'success' => true,
            'data'    => [
                'message_hash'    => $messageHash,
                'signature'       => $signatureBase64,
                'algorithm'       => $algorithm,
                'message_preview' => mb_substr($message, 0, 120),
                'steps'           => [
                    [
                        'number'      => 1,
                        'title'       => 'Message → '.$algorithm.' Hash',
                        'description' => 'The original message is hashed using '.$algorithm.'. This produces a fixed-length digest that uniquely represents the message.',
                        'input'       => mb_substr($message, 0, 80).(mb_strlen($message) > 80 ? '…' : ''),
                        'output'      => $messageHash,
                    ],
                    [
                        'number'      => 2,
                        'title'       => 'Hash → Encrypted with Private Key',
                        'description' => 'The hash is encrypted using your RSA private key via openssl_sign(). This creates a signature that only the holder of the private key could have produced.',
                        'input'       => $messageHash,
                        'output'      => mb_substr($signatureBase64, 0, 64).'…',
                    ],
                    [
                        'number'      => 3,
                        'title'       => 'Digital Signature Ready',
                        'description' => 'The Base64-encoded signature can now be transmitted alongside the original message.',
                        'input'       => 'Encrypted hash bytes',
                        'output'      => $signatureBase64,
                    ],
                ],
            ],
        ]);
    }

    public function verifySignature(Request $request): JsonResponse
    {
        $request->validate([
            'message'    => 'required|string|max:10000',
            'signature'  => 'required|string',
            'public_key' => 'required|string',
            'algorithm'  => 'nullable|string|in:SHA256,SHA384,SHA512',
        ]);

        $message         = $request->string('message')->toString();
        $signatureBase64 = $request->string('signature')->toString();
        $publicKeyPem    = $request->string('public_key')->toString();
        $algorithm       = strtoupper($request->string('algorithm', 'SHA256')->toString());

        // Step 1: hash the received message
        $hashAlgo            = strtolower($algorithm);
        $receivedMessageHash = hash($hashAlgo, $message);

        // Load public key
        $publicKey = openssl_pkey_get_public($publicKeyPem);
        if ($publicKey === false) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid public key format. Ensure it is a valid PEM-encoded RSA public key.',
            ], 422);
        }

        // Decode Base64 signature
        $signatureRaw = base64_decode($signatureBase64, true);
        if ($signatureRaw === false) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid signature encoding. Expected Base64.',
            ], 422);
        }

        $opensslAlg = self::ALGO_MAP[$algorithm] ?? OPENSSL_ALGO_SHA256;

        // Step 2a: decrypt the signature bytes with the public key to recover the original hash
        $decryptedHash = $this->decryptSignatureHash($publicKey, $signatureRaw);

        // Step 2b: verify – openssl_verify also does this internally and does the comparison
        $verifyResult = openssl_verify($message, $signatureRaw, $publicKey, $opensslAlg);
        $isValid      = $verifyResult === 1;

        $decryptedHashDisplay = $decryptedHash ?? 'Could not decrypt — signature may be malformed';

        return response()->json([
            'success' => true,
            'data'    => [
                'is_valid'              => $isValid,
                'received_message_hash' => $receivedMessageHash,
                'decrypted_hash'        => $decryptedHashDisplay,
                'algorithm'             => $algorithm,
                'steps'                 => [
                    [
                        'number'      => 1,
                        'title'       => 'Hash Received Message',
                        'description' => 'The received message is independently hashed using '.$algorithm.'.',
                        'output'      => $receivedMessageHash,
                    ],
                    [
                        'number'      => 2,
                        'title'       => 'Decrypt Signature with Public Key',
                        'description' => 'The signature is decrypted using the sender\'s public key via RSA, unwrapping the DigestInfo ASN.1 structure to reveal the original hash.',
                        'output'      => $decryptedHashDisplay,
                    ],
                    [
                        'number'      => 3,
                        'title'       => 'Compare Hashes',
                        'description' => 'Both hashes are compared. If they match, the message is authentic and unmodified.',
                        'match'       => $isValid,
                        'output'      => $isValid
                            ? '✓ Hashes match — Signature VALID'
                            : '✗ Hashes do NOT match — Signature INVALID',
                    ],
                ],
            ],
        ]);
    }
}
