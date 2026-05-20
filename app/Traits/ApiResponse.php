<?php

namespace App\Traits;

trait ApiResponse
{
    protected function successResponse(string $message, mixed $data = null, array $meta = [], int $status = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data ?? new \stdClass(),
            'meta' => [
                'pagination' => $meta['pagination'] ?? new \stdClass(),
            ],
        ], $status);
    }

    protected function errorResponse(string $message, array $errors = [], int $status = 400)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $status);
    }
}
