<?php

namespace App\Http\Controllers\Api;

use App\Http\Responses\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

abstract class ApiController extends BaseController
{
     /**
        * Return a success response.
        */
    protected function successResponse(mixed $data = null, string $message = 'Success'): JsonResponse
      {
          return ApiResponse::success($data, $message);
      }

      /**
        * Return a paginated success response.
        */
    protected function paginatedResponse(mixed $data, string $message = 'Success'): JsonResponse
      {
          return ApiResponse::paginated($data, $message);
      }

      /**
        * Return a created response.
        */
    protected function createdResponse(mixed $data = null, string $message = 'Resource created'): JsonResponse
      {
          return ApiResponse::created($data, $message);
      }

      /**
        * Return an error response.
        */
    protected function errorResponse(string $message, array $errors = null, int $statusCode = 400): JsonResponse
      {
          return ApiResponse::error($message, $errors, $statusCode);
      }

      /**
        * Return an unauthorized response.
        */
    protected function unauthorized(string $message = 'Unauthorized'): JsonResponse
      {
          return ApiResponse::unauthorized($message);
      }

      /**
        * Return a forbidden response.
        */
    protected function forbidden(string $message = 'Forbidden'): JsonResponse
      {
          return ApiResponse::forbidden($message);
      }

      /**
        * Return a not found response.
        */
    protected function notFound(string $resource = 'Resource', string $message = null): JsonResponse
      {
          return ApiResponse::notFound($resource, $message);
      }

      /**
        * Return a validation error response.
        */
    protected function validationErrors(array $errors, string $message = 'Validation failed'): JsonResponse
      {
          return ApiResponse::validationErrors($errors, $message);
      }

      /**
        * Return a bad request response.
        */
    protected function badRequest(string $message): JsonResponse
      {
          return ApiResponse::badRequest($message);
      }

      /**
        * Return a conflict response.
        */
    protected function conflict(string $message): JsonResponse
      {
          return ApiResponse::conflict($message);
      }

      /**
        * Handle exception and return error response.
        */
    protected function handleException(\Throwable $e): JsonResponse
      {
          // Log the exception for debugging
          \Log::error('API Exception: ' . $e->getMessage(), [
              'class' => static::class,
              'file' => $e->getFile(),
              'line' => $e->getLine(),
              'trace' => $e->getTraceAsString(),
          ]);

          // Return appropriate error based on exception type
          if ($e instanceof \Illuminate\Validation\ValidationException) {
               return $this->validationErrors($e->errors(), 'Validation failed');
          }

          if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
               $resource = class_basename($e->getModel());
               return $this->notFound($resource);
          }

          // For debug mode, include more details
          if (config('app.debug')) {
               return $this->errorResponse($e->getMessage(), [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
               ], 500);
          }

          return $this->errorResponse('An unexpected error occurred. Please try again later.');
      }
}
