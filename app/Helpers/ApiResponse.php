<?php

namespace App\Helpers;

class ApiResponse
{
    public static function send($code = 200, $success = true, $message = null, $data = null)
    {
        $response = [
            'success' => $success,
            'message' => $message,
            'data'    => $data,
        ];

        return response()->json($response, $code);
    }
}
