<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Send a unified successful API response.
     */
    public function sendResponse($records, $message = '', $statusCode = 200)
    {
        return response()->json([
            'error' => false,
            'message' => $message,
            'records' => $records
        ], $statusCode);
    }

    /**
     * Send a unified error API response.
     */
    public function sendError($message, $errors = [], $statusCode = 404)
    {
        $response = [
            'error' => true,
            'message' => $message,
        ];

        if (!empty($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }
}
