<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    /**
     * Success response with data.
     */
    public static function success(mixed $data = null, string $message = 'Success', int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => $message,
            'timestamp' => now()->toIso8601String(),
        ], $statusCode);
    }

    /**
     * Success response with paginated data.
     */
    public static function paginated(mixed $data, string $message = 'Success'): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $data->items(),
            'message' => $message,
            'pagination' => [
                'total' => $data->total(),
                'count' => $data->count(),
                'per_page' => $data->perPage(),
                'current_page' => $data->currentPage(),
                'total_pages' => $data->lastPage(),
                'links' => [
                    'first' => $data->url(1),
                    'last' => $data->url($data->lastPage()),
                    'prev' => $data->previousPageUrl(),
                    'next' => $data->nextPageUrl(),
                ],
            ],
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Created response.
     */
    public static function created(mixed $data = null, string $message = 'Resource created'): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => $message,
            'timestamp' => now()->toIso8601String(),
        ], 201);
    }

    /**
     * Error response.
     *
     * @param array<string, mixed>|array<int, string>|null $errors
     */
    public static function error(string $message, ?array $errors = null, int $statusCode = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'timestamp' => now()->toIso8601String(),
        ], $statusCode);
    }

    /**
     * Unauthorized response.
     */
    public static function unauthorized(string $message = 'Unauthorized'): JsonResponse
    {
        return self::error($message, null, 401);
    }

    /**
     * Forbidden response.
     */
    public static function forbidden(string $message = 'Forbidden'): JsonResponse
    {
        return self::error($message, null, 403);
    }

    /**
     * Not found response.
     */
    public static function notFound(string $resource = 'Resource', ?string $message = null): JsonResponse
    {
        $message = $message ?? "{$resource} not found";

        return self::error($message, null, 404);
    }

    /**
     * Validation error response.
     *
     * @param array<string, mixed>|array<int, string> $errors
     */
    public static function validationErrors(array $errors, string $message = 'Validation failed'): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'timestamp' => now()->toIso8601String(),
        ], 422);
    }

    /**
     * Unprocessable entity response.
     */
    public static function unprocessable(string $message = 'Unprocessable entity'): JsonResponse
    {
        return self::error($message, null, 422);
    }

    /**
     * Internal server error response.
     */
    public static function serverError(string $message = 'Internal server error'): JsonResponse
    {
        return self::error($message, null, 500);
    }

    /**
     * Method not allowed response.
     */
    public static function methodNotAllowed(string $message = 'Method not allowed'): JsonResponse
    {
        return self::error($message, null, 405);
    }

    /**
     * Conflict response. Extra fields (e.g. state_version) are merged at the
     * top level so callers that need a flat {message, state_version} body
     * (docs/08-exam-spec.md §8.6) don't have to dig into a nested `errors` key.
     *
     * @param array<string, mixed> $extra
     */
    public static function conflict(string $message, array $extra = []): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            ...$extra,
            'timestamp' => now()->toIso8601String(),
        ], 409);
    }

    /**
     * Bad request response.
     */
    public static function badRequest(string $message): JsonResponse
    {
        return self::error($message, null, 400);
    }
}
