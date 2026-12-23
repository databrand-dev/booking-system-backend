<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    protected function successResponse(mixed $data, string $message = '', int $statusCode = 200): JsonResponse
    {
        $response = ['data' => $data];
        if (! empty($message)) {
            $response['message'] = $message;
        }

        return response()->json(data: $response, status: $statusCode);
    }

    protected function errorResponse(string $message, int $statusCode = 400, mixed $errors = null): JsonResponse
    {
        $response = ['message' => $message];

        if (! is_null($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json(data: $response, status: $statusCode);
    }
}
