<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

trait ApiResponse
{
    /**
     * Format respons sukses API secara seragam.
     */
    protected function successResponse(mixed $data, string $message = 'Berhasil', bool $status = true): JsonResponse
    {
        if ($data instanceof JsonResource || $data instanceof ResourceCollection) {
            return $data->additional([
                'status'  => $status,
                'message' => $message,
            ])->response();
        }

        return response()->json([
            'data'    => $data,
            'status'  => $status,
            'message' => $message,
        ]);
    }

    /**
     * Format respons error API secara seragam.
     */
    protected function errorResponse(string $message, int $code = 400, mixed $errors = null): JsonResponse
    {
        $response = [
            'status'  => false,
            'message' => $message,
        ];

        if (!empty($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }
}