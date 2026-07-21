<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HashController extends Controller
{
    /**
     * Maximum file size allowed (5MB in bytes)
     */
    const MAX_FILE_SIZE = 5242880; // 5MB

    /**
     * Maximum number of files per request
     */
    const MAX_FILES = 5;

    /**
     * Allowed file extensions
     */
    const ALLOWED_EXTENSIONS = ['txt', 'pdf', 'bin'];

    /**
     * Supported hash algorithms
     *
     * @var array<string, array<string, mixed>>
     */
    private array $supportedAlgorithms = [
        'md5' => [
            'name' => 'MD5',
            'length' => 128, // bits
            'hex_length' => 32,
        ],
        'sha1' => [
            'name' => 'SHA1',
            'length' => 160, // bits
            'hex_length' => 40,
        ],
        'sha256' => [
            'name' => 'SHA256',
            'length' => 256, // bits
            'hex_length' => 64,
        ],
        'sha384' => [
            'name' => 'SHA384',
            'length' => 384, // bits
            'hex_length' => 96,
        ],
        'sha512' => [
            'name' => 'SHA512',
            'length' => 512, // bits
            'hex_length' => 128,
        ],
        'sha224' => [
            'name' => 'SHA224',
            'length' => 224, // bits
            'hex_length' => 56,
        ],
        'sha3-256' => [
            'name' => 'SHA3-256',
            'length' => 256, // bits
            'hex_length' => 64,
        ],
        'sha3-512' => [
            'name' => 'SHA3-512',
            'length' => 512, // bits
            'hex_length' => 128,
        ],
    ];

    /**
     * Available algorithms list
     *
     * @return array<string, array<string, mixed>>
     */
    public function getAvailableAlgorithms(): array
    {
        return $this->supportedAlgorithms;
    }

    /**
     * Text Hashing Endpoint
     * Hashes text input using selected algorithms
     *
     * @return JsonResponse
     */
    public function hashText(Request $request)
    {
        $request->validate([
            'text' => 'nullable|string|max:1048576', // 1MB max text
            'algorithms' => 'required|array|min:1',
            'algorithms.*' => 'in:'.implode(',', array_keys($this->supportedAlgorithms)),
        ]);

        // Read from raw JSON to preserve leading/trailing whitespace —
        // TrimStrings middleware strips it from $request->input().
        $raw = json_decode($request->getContent(), true);
        $text = $raw['text'] ?? $request->input('text') ?? '';
        $selectedAlgorithms = $request->input('algorithms');
        $startTime = microtime(true);

        $results = [];

        foreach ($selectedAlgorithms as $algorithm) {
            $hash = hash($algorithm, $text);
            $results[$algorithm] = [
                'hash' => $hash,
                'algorithm_name' => $this->supportedAlgorithms[$algorithm]['name'],
                'bit_length' => $this->supportedAlgorithms[$algorithm]['length'],
                'hex_length' => $this->supportedAlgorithms[$algorithm]['hex_length'],
            ];
        }

        $processingTime = (microtime(true) - $startTime) * 1000; // Convert to ms

        return response()->json([
            'success' => true,
            'input_type' => 'text',
            'input_preview' => strlen($text) > 50 ? substr($text, 0, 50).'...' : $text,
            'input_length' => strlen($text),
            'algorithms' => $selectedAlgorithms,
            'results' => $results,
            'processing_time_ms' => round($processingTime, 2),
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * File Hashing Endpoint
     * Hashes uploaded files using selected algorithms
     *
     * @return JsonResponse
     */
    public function hashFiles(Request $request)
    {
        $request->validate([
            'files' => 'required|array|min:1|max:'.self::MAX_FILES,
            'files.*' => 'required|file|mimes:'.implode(',', self::ALLOWED_EXTENSIONS).'|max:'.self::MAX_FILE_SIZE,
            'algorithms' => 'required|array|min:1',
            'algorithms.*' => 'in:'.implode(',', array_keys($this->supportedAlgorithms)),
        ]);

        $selectedAlgorithms = $request->input('algorithms');
        $files = $request->file('files');
        $startTime = microtime(true);

        $results = [];

        // Process files sequentially to prevent memory overload
        foreach ($files as $file) {
            $fileName = $file->getClientOriginalName();
            $fileSize = $file->getSize();
            $fileMimeType = $file->getMimeType();
            $fileExtension = $file->getClientOriginalExtension();

            // Create temporary file path
            $tempPath = $file->getRealPath();

            $fileHashes = [];

            // Calculate each hash
            foreach ($selectedAlgorithms as $algorithm) {
                $hash = hash_file($algorithm, $tempPath);
                $fileHashes[$algorithm] = [
                    'hash' => $hash,
                    'algorithm_name' => $this->supportedAlgorithms[$algorithm]['name'],
                    'bit_length' => $this->supportedAlgorithms[$algorithm]['length'],
                    'hex_length' => $this->supportedAlgorithms[$algorithm]['hex_length'],
                ];
            }

            // Temp files are automatically deleted after request processing
            // But we ensure cleanup for peace of mind
            unset($tempPath);

            $results[] = [
                'filename' => $fileName,
                'size' => $this->formatBytes($fileSize),
                'size_bytes' => $fileSize,
                'mime_type' => $fileMimeType,
                'extension' => $fileExtension,
                'hashes' => $fileHashes,
            ];
        }

        $processingTime = (microtime(true) - $startTime) * 1000; // Convert to ms

        return response()->json([
            'success' => true,
            'input_type' => 'files',
            'file_count' => count($files),
            'total_files_size' => $this->formatBytes(array_sum(array_column($files, 'size'))),
            'algorithms' => $selectedAlgorithms,
            'results' => $results,
            'processing_time_ms' => round($processingTime, 2),
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        if ($bytes === 0) {
            return '0 B';
        }

        $bytes = min($bytes, self::MAX_FILE_SIZE);
        $power = floor(log($bytes, 1024));
        $power = min($power, count($units) - 1);

        return sprintf('%.2f %s', $bytes / (1024 ** $power), $units[$power]);
    }

    /**
     * Verify hash comparison for file integrity check
     */
    public function verifyHash(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:'.implode(',', self::ALLOWED_EXTENSIONS).'|max:'.self::MAX_FILE_SIZE,
            'algorithm' => 'required|in:'.implode(',', array_keys($this->supportedAlgorithms)),
            'expected_hash' => 'required|string',
        ]);

        $file = $request->file('file');
        $algorithm = $request->input('algorithm');
        $expectedHash = $request->input('expected_hash');

        $calculatedHash = hash_file($algorithm, $file->getRealPath());

        return response()->json([
            'success' => true,
            'file' => $file->getClientOriginalName(),
            'algorithm' => $this->supportedAlgorithms[$algorithm]['name'],
            'calculated_hash' => $calculatedHash,
            'expected_hash' => $expectedHash,
            'match' => hash_equals($calculatedHash, $expectedHash),
        ]);
    }
}
