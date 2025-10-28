<?php

namespace App\Traits;

trait ApiResponses
{
    protected function success(string $message, $data, int $status = 200)
    {
        return response()->json([
            'message' => $message,
            'data' => $data,
            'status' => $status,
        ], $status);
    }

    protected function ok(string $message, $data)
    {
        return $this->success($message, $data, 200);
    }

    protected function error(string $message, $data, int $status = 400)
    {
        return response()->json([
            'message' => $message,
            'data' => $data,
            'status' => $status,
        ], $status);
    }
}
