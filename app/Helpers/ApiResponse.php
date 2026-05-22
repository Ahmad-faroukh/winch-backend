<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Response;

class ApiResponse extends Response
{
    /**
     * @param string $message
     * @param mixed $payload
     * @param int $status
     * @return JsonResponse
     */
    public static function success(string $message, mixed $payload = [], int $status = 200): JsonResponse
    {
        return Response::json([
            'message' => $message,
            'payload' => $payload,
            'errors'  => null
        ], $status);
    }

    /**
     * @param string $message
     * @param mixed $errors
     * @param int $status
     * @return JsonResponse
     */
    public static function error(string $message, mixed $errors = [], int $status = 422): JsonResponse
    {
        return Response::json([
            'message' => $message,
            'payload' => null,
            'errors'  => $errors
        ], $status);
    }
}
