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
    public function paginatedResponse(string $message, $resourceCollection, int $code = 200)
    {
        $paginated = $resourceCollection->response()->getData(true);

        return response()->json([
            'status'  => true,
            'message' => $message,
            'data'    => $paginated['data'],
            'meta'    => [
                'current_page' => $paginated['meta']['current_page'],
                'last_page'    => $paginated['meta']['last_page'],
                'per_page'     => $paginated['meta']['per_page'],
                'total'        => $paginated['meta']['total'],
            ],
        ], $code);
    }
}
