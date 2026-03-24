<?php

namespace App\Http\Controllers;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


abstract class Controller
{
    public function success($data = null, $message = "Operation completed successfully", $code = 200)
    {
        return response()->json([
            "success" => true,
            "message" => $message,
            "data" => $data,
            "timestamp" => now()->toDateTimeString(),
        ], $code);
    }

    protected function error($message, $code = 400, $data = null)
{
    return response()->json([
        'success' => false,
        'message' => $message,
        'data' => $data
    ], $code);
}

}
