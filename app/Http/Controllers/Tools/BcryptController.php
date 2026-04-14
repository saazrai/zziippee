<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tools\BcryptGenerateRequest;
use App\Http\Requests\Tools\BcryptVerifyRequest;
use App\Http\Requests\Tools\BcryptSimulateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class BcryptController extends Controller
{
    /**
     * Generate a BCrypt hash from plaintext password
     *
     * @param BcryptGenerateRequest $request
     * @return JsonResponse
     */
    public function generateHash(BcryptGenerateRequest $request): JsonResponse
    {
        $password = $request->validated('password');
        $cost = $request->validated('cost');

        // Generate hash using Laravel's Hash facade (bcrypt internally)
        $hash = Hash::make($password, ['rounds' => $cost]);

        // Parse and return hash structure
        $hashStructure = $this->parseHashStructure($hash);

        return response()->json([
            'success' => true,
            'message' => 'Hash generated successfully',
            'data' => [
                'hash' => $hash,
                'cost' => $cost,
                'hash_structure' => $hashStructure,
            ],
        ]);
    }

    /**
     * Verify a password against a BCrypt hash
     *
     * @param BcryptVerifyRequest $request
     * @return JsonResponse
     */
    public function verifyHash(BcryptVerifyRequest $request): JsonResponse
    {
        $password = $request->validated('password');
        $hash = $request->validated('hash');

        // Verify using Laravel's Hash facade
        $match = Hash::check($password, $hash);

        return response()->json([
            'success' => true,
            'message' => $match ? 'Password matches hash' : 'Password does not match hash',
            'data' => [
                'match' => $match,
                'hash' => $hash,
                'hash_masked' => $this->maskHash($hash),
            ],
        ]);
    }

    /**
     * Simulate hashing with different cost factors to demonstrate performance impact
     *
     * @param BcryptSimulateRequest $request
     * @return JsonResponse
     */
    public function simulateCost(BcryptSimulateRequest $request): JsonResponse
    {
        $password = $request->validated('password');
        $costs = $request->validated('costs', [8, 10, 12, 14]);

        $results = [];

        foreach ($costs as $cost) {
            $startTime = microtime(true);
            $hash = Hash::make($password, ['rounds' => $cost]);
            $endTime = microtime(true);
            $timeMs = round(($endTime - $startTime) * 1000, 2);

            $results[] = [
                'cost' => $cost,
                'time_ms' => $timeMs,
                'hash' => $hash,
                'iterations' => pow(2, $cost),
                'strength' => $this->getStrengthLabel($cost),
            ];
        }

        return response()->json([
            'success' => true,
            'message' => 'Simulation completed successfully',
            'data' => [
                'password_length' => strlen($password),
                'results' => $results,
            ],
        ]);
    }

    /**
     * Parse BCrypt hash into its component parts
     *
     * @param string $hash
     * @return array
     */
    private function parseHashStructure(string $hash): array
    {
        // BCrypt hash format: $2y$cost$salt+hash
        // Example: $2y$12$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7i9EIZG6EjBQTEYH.z53D27

        $parts = explode('$', $hash);

        if (count($parts) < 4) {
            return [
                'algorithm' => 'unknown',
                'cost' => null,
                'salt' => null,
                'hash' => null,
            ];
        }

        return [
            'algorithm' => '$' . $parts[1] . '$',
            'algorithm_name' => $parts[1] === '2y' ? 'BCrypt' : $parts[1],
            'cost' => $parts[2],
            'salt' => $parts[3],
            'full_hash' => $hash,
            'explanation' => [
                'algorithm' => 'The $2y$ prefix identifies this as a BCrypt hash',
                'cost' => 'The ' . $parts[2] . ' indicates 2^' . $parts[2] . ' = ' . pow(2, $parts[2]) . ' hashing iterations',
                'salt' => 'The ' . strlen($parts[3]) . '-character salt ensures unique hashes even for identical passwords',
                'hash' => 'The remaining portion is the actual password hash combined with the salt',
            ],
        ];
    }

    /**
     * Mask hash for display (show first/last few chars only)
     *
     * @param string $hash
     * @return string
     */
    private function maskHash(string $hash): string
    {
        if (strlen($hash) <= 20) {
            return str_repeat('*', strlen($hash));
        }

        return substr($hash, 0, 10) . '...' . substr($hash, -7);
    }

    /**
     * Get strength label for cost factor
     *
     * @param int $cost
     * @return string
     */
    private function getStrengthLabel(int $cost): string
    {
        if ($cost <= 8) {
            return 'Weak (fast, not recommended for production)';
        } elseif ($cost <= 10) {
            return 'Moderate (acceptable for low-security applications)';
        } elseif ($cost <= 12) {
            return 'Strong (recommended minimum for most applications)';
        } elseif ($cost <= 14) {
            return 'Very Strong (good for sensitive data)';
        }

        return 'Maximum (very slow, use with caution)';
    }
}
