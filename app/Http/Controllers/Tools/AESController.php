<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class AESController extends Controller
{
    /**
     * @return array{0: bool, 1: string, 2?: string}
     */
    private function decodeBinaryMaterial(string $value, string $format, int $expectedByteLength): array
    {
        if ($format === 'hex') {
            $clean = preg_replace('/\s+/', '', $value) ?? '';
            if ($clean === '') {
                return [false, '', 'Hex value is empty.'];
            }
            if (strlen($clean) % 2 !== 0) {
                return [false, '', 'Hex string must have an even number of characters.'];
            }
            if (! ctype_xdigit($clean)) {
                return [false, '', 'Invalid hexadecimal characters.'];
            }
            $bin = hex2bin($clean);
            if ($bin === false) {
                return [false, '', 'Invalid hex encoding.'];
            }
            if (strlen($bin) !== $expectedByteLength) {
                return [false, '', "Decoded key/IV must be exactly {$expectedByteLength} bytes; got ".strlen($bin).'.'];
            }

            return [true, $bin, ''];
        }

        if ($format === 'base64') {
            $bin = base64_decode($value, true);
            if ($bin === false) {
                return [false, '', 'Invalid Base64 encoding.'];
            }
            if (strlen($bin) !== $expectedByteLength) {
                return [false, '', "Decoded Base64 must be exactly {$expectedByteLength} bytes; got ".strlen($bin).'.'];
            }

            return [true, $bin, ''];
        }

        $bin = $value;
        $len = strlen($bin);
        if ($len < $expectedByteLength) {
            $bin = str_pad($bin, $expectedByteLength, "\0");
        } elseif ($len > $expectedByteLength) {
            $bin = substr($bin, 0, $expectedByteLength);
        }

        return [true, $bin, ''];
    }

    private function keyByteLength(int $bits): int
    {
        return $bits / 8;
    }

    private function cipherMethod(int $bits, string $mode): string
    {
        return 'aes-'.$bits.'-'.strtolower($mode);
    }

    private function lastOpenSslError(): string
    {
        $msg = openssl_error_string();

        return $msg !== false ? $msg : 'OpenSSL error';
    }

    private function decryptFailedResponse(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Decryption failed: '.$this->lastOpenSslError(),
        ], 422);
    }

    private function encryptOptions(string $mode, string $padding): int
    {
        if (in_array($mode, ['CTR', 'GCM'], true)) {
            return OPENSSL_RAW_DATA;
        }

        $options = OPENSSL_RAW_DATA;
        if (($mode === 'CBC' || $mode === 'ECB') && $padding === 'NONE') {
            $options |= OPENSSL_ZERO_PADDING;
        }

        return $options;
    }

    public function encrypt(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'plaintext' => 'required|string|max:1048576',
            'key' => 'required|string|max:8192',
            'key_format' => 'required|in:hex,base64,plaintext',
            'iv' => 'nullable|string|max:8192',
            'iv_format' => 'required|in:hex,base64,plaintext',
            'key_size' => 'required|integer|in:128,192,256',
            'mode' => 'required|in:CBC,ECB,CTR,GCM',
            'padding' => 'required|in:PKCS7,NONE',
            'output_format' => 'required|in:base64,hex',
        ]);

        $bits = (int) $validated['key_size'];
        $mode = strtoupper($validated['mode']);
        $keyLen = $this->keyByteLength($bits);
        $method = $this->cipherMethod($bits, $mode);

        if (! in_array($method, openssl_get_cipher_methods(), true)) {
            return response()->json([
                'success' => false,
                'message' => "Cipher {$method} is not available on this server.",
            ], 422);
        }

        [$okKey, $key, $keyErr] = $this->decodeBinaryMaterial($validated['key'], $validated['key_format'], $keyLen);
        if (! $okKey) {
            return response()->json([
                'success' => false,
                'message' => $keyErr,
                'errors' => ['key' => [$keyErr]],
            ], 422);
        }

        $iv = '';
        if ($mode === 'ECB') {
            $iv = '';
        } else {
            $ivInput = $validated['iv'] ?? '';
            if ($ivInput === null || $ivInput === '') {
                return response()->json([
                    'success' => false,
                    'message' => 'An IV is required for '.$mode.' mode.',
                    'errors' => ['iv' => ['IV is required']],
                ], 422);
            }
            [$okIv, $iv, $ivErr] = $this->decodeBinaryMaterial($ivInput, $validated['iv_format'], 16);
            if (! $okIv) {
                return response()->json([
                    'success' => false,
                    'message' => $ivErr,
                    'errors' => ['iv' => [$ivErr]],
                ], 422);
            }
        }

        $padding = $validated['padding'];
        if (in_array($mode, ['CTR', 'GCM'], true) && $padding !== 'NONE') {
            return response()->json([
                'success' => false,
                'message' => 'CTR and GCM modes require padding NONE.',
                'errors' => ['padding' => ['Use NONE for this mode']],
            ], 422);
        }

        $options = $this->encryptOptions($mode, $padding);

        if (($mode === 'CBC' || $mode === 'ECB') && $padding === 'NONE') {
            if (strlen($validated['plaintext']) % 16 !== 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Plaintext length must be a multiple of 16 bytes when using NONE padding with CBC or ECB.',
                    'errors' => ['plaintext' => ['Invalid plaintext length']],
                ], 422);
            }
        }

        try {
            if ($mode === 'GCM') {
                $tag = '';
                $ct = openssl_encrypt($validated['plaintext'], $method, $key, OPENSSL_RAW_DATA, $iv, $tag, '', 16);
                if ($ct === false) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Encryption failed: '.$this->lastOpenSslError(),
                    ], 422);
                }
                $raw = $ct.$tag;
            } else {
                $ct = openssl_encrypt($validated['plaintext'], $method, $key, $options, $iv);
                if ($ct === false) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Encryption failed: '.$this->lastOpenSslError(),
                    ], 422);
                }
                $raw = $ct;
            }
        } catch (Throwable) {
            return response()->json(['success' => false, 'message' => 'Encryption failed.'], 500);
        }

        $b64 = base64_encode($raw);
        $hex = bin2hex($raw);
        $out = $validated['output_format'] === 'hex' ? $hex : $b64;

        $plaintextPreview = mb_substr($validated['plaintext'], 0, 80).(mb_strlen($validated['plaintext']) > 80 ? '…' : '');
        $ivDisplay = $mode === 'ECB' ? 'N/A (ECB mode uses no IV)' : '16-byte IV ready';

        return response()->json([
            'success' => true,
            'data' => [
                'ciphertext' => $out,
                'ciphertext_base64' => $b64,
                'ciphertext_hex' => $hex,
                'steps' => [
                    [
                        'number' => 1,
                        'title' => 'Key Ready',
                        'description' => "A {$bits}-bit AES key ({$keyLen} bytes) is loaded and validated for AES-{$bits}-{$mode}.",
                        'output' => "{$keyLen} bytes ({$bits}-bit) key prepared",
                    ],
                    [
                        'number' => 2,
                        'title' => 'IV + Mode: '.$mode,
                        'description' => $mode === 'ECB'
                            ? 'ECB (Electronic Codebook) mode encrypts each 16-byte block independently. No IV required, but identical blocks produce identical ciphertext — avoid in production.'
                            : "Mode: {$mode}. A 16-byte IV is used to randomise the first block, ensuring different ciphertexts even for the same plaintext.",
                        'output' => $ivDisplay,
                    ],
                    [
                        'number' => 3,
                        'title' => 'AES Encrypt → '.$validated['output_format'],
                        'description' => "Plaintext is encrypted with AES-{$bits}-{$mode}".($padding === 'PKCS7' ? ', PKCS7 padding applied.' : ', no padding (plaintext is a multiple of 16 bytes).'),
                        'input' => $plaintextPreview,
                        'output' => mb_substr($out, 0, 64).(strlen($out) > 64 ? '…' : ''),
                    ],
                ],
            ],
        ]);
    }

    public function decrypt(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ciphertext' => 'required|string|max:2097152',
            'ciphertext_format' => 'required|in:base64,hex',
            'key' => 'required|string|max:8192',
            'key_format' => 'required|in:hex,base64,plaintext',
            'iv' => 'nullable|string|max:8192',
            'iv_format' => 'required|in:hex,base64,plaintext',
            'key_size' => 'required|integer|in:128,192,256',
            'mode' => 'required|in:CBC,ECB,CTR,GCM',
            'padding' => 'required|in:PKCS7,NONE',
            'output_format' => 'required|in:plaintext,base64',
        ]);

        $bits = (int) $validated['key_size'];
        $mode = strtoupper($validated['mode']);
        $keyLen = $this->keyByteLength($bits);
        $method = $this->cipherMethod($bits, $mode);

        if (! in_array($method, openssl_get_cipher_methods(), true)) {
            return response()->json([
                'success' => false,
                'message' => "Cipher {$method} is not available on this server.",
            ], 422);
        }

        [$okKey, $key, $keyErr] = $this->decodeBinaryMaterial($validated['key'], $validated['key_format'], $keyLen);
        if (! $okKey) {
            return response()->json([
                'success' => false,
                'message' => $keyErr,
                'errors' => ['key' => [$keyErr]],
            ], 422);
        }

        $iv = '';
        if ($mode === 'ECB') {
            $iv = '';
        } else {
            $ivInput = $validated['iv'] ?? '';
            if ($ivInput === null || $ivInput === '') {
                return response()->json([
                    'success' => false,
                    'message' => 'An IV is required for '.$mode.' mode.',
                    'errors' => ['iv' => ['IV is required']],
                ], 422);
            }
            [$okIv, $iv, $ivErr] = $this->decodeBinaryMaterial($ivInput, $validated['iv_format'], 16);
            if (! $okIv) {
                return response()->json([
                    'success' => false,
                    'message' => $ivErr,
                    'errors' => ['iv' => [$ivErr]],
                ], 422);
            }
        }

        $padding = $validated['padding'];
        if (in_array($mode, ['CTR', 'GCM'], true) && $padding !== 'NONE') {
            return response()->json([
                'success' => false,
                'message' => 'CTR and GCM modes require padding NONE.',
                'errors' => ['padding' => ['Use NONE for this mode']],
            ], 422);
        }

        $options = $this->encryptOptions($mode, $padding);

        $raw = $this->decodeCiphertextPayload($validated['ciphertext'], $validated['ciphertext_format']);
        if ($raw === null) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid ciphertext encoding.',
                'errors' => ['ciphertext' => ['Invalid encoding']],
            ], 422);
        }

        if ($mode === 'GCM' && strlen($raw) < 17) {
            return response()->json([
                'success' => false,
                'message' => 'Ciphertext is too short for GCM (need at least 1 byte data + 16 byte tag).',
            ], 422);
        }

        try {
            if ($mode === 'GCM') {
                $tag = substr($raw, -16);
                $body = substr($raw, 0, -16);
                $plain = openssl_decrypt($body, $method, $key, OPENSSL_RAW_DATA, $iv, $tag);
                if ($plain === false) {
                    return $this->decryptFailedResponse();
                }
            } else {
                $plain = openssl_decrypt($raw, $method, $key, $options, $iv);
                if ($plain === false) {
                    return $this->decryptFailedResponse();
                }
            }
        } catch (Throwable) {
            return response()->json(['success' => false, 'message' => 'Decryption failed.'], 500);
        }

        $plainB64 = base64_encode($plain);
        $plainPreview = mb_substr($plain, 0, 80).(mb_strlen($plain) > 80 ? '…' : '');

        return response()->json([
            'success' => true,
            'data' => [
                'plaintext' => $plain,
                'plaintext_base64' => $plainB64,
                'steps' => [
                    [
                        'number' => 1,
                        'title' => 'Decode Ciphertext',
                        'description' => "Ciphertext decoded from {$validated['ciphertext_format']} back to raw bytes.",
                        'output' => strlen($raw).' bytes raw ciphertext',
                    ],
                    [
                        'number' => 2,
                        'title' => 'AES-'.$bits.'-'.$mode.' Decrypt',
                        'description' => "Raw bytes decrypted with AES-{$bits}-{$mode} using the matching key and IV via modular inverse cipher rounds.",
                        'output' => strlen($plain).' bytes padded block recovered',
                    ],
                    [
                        'number' => 3,
                        'title' => 'Strip Padding → Plaintext',
                        'description' => ($padding === 'PKCS7' ? 'PKCS7 padding is verified and stripped, recovering the original plaintext.' : 'No padding to strip — plaintext recovered directly.'),
                        'output' => $plainPreview,
                    ],
                ],
            ],
        ]);
    }

    private function decodeCiphertextPayload(string $ciphertext, string $format): ?string
    {
        if ($format === 'hex') {
            $clean = preg_replace('/\s+/', '', $ciphertext) ?? '';
            if ($clean === '' || strlen($clean) % 2 !== 0 || ! ctype_xdigit($clean)) {
                return null;
            }
            $bin = hex2bin($clean);

            return $bin === false ? null : $bin;
        }

        $bin = base64_decode($ciphertext, true);

        return $bin === false ? null : $bin;
    }

    public function generateKey(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'key_size' => 'required|integer|in:128,192,256',
        ]);

        $len = (int) ($validated['key_size'] / 8);
        $bytes = random_bytes($len);

        return response()->json([
            'success' => true,
            'data' => [
                'key_hex' => bin2hex($bytes),
                'key_base64' => base64_encode($bytes),
            ],
        ]);
    }
}
