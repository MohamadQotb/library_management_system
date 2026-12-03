<?php

namespace App\Traits;

trait ApiResponseTrait
{
    public function successResponse(string $message = "Success", mixed $data = null, int $code = 200)
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    public function errorResponse(string $message = "Error", mixed $errors = null, int $code = 400)
    {
        $responseArray = [
            'status' => false,
            'message' => $message,
        ];

        if ($errors) {
            $responseArray['errors'] = $errors;
        }

        return response()->json($responseArray, $code);
    }
}
