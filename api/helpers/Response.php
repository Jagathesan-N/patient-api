<?php
/**
 * Response Helper
 * ----------------
 * Ensures every endpoint returns the exact same JSON shape:
 * { "status": bool, "message": string, "data": mixed }
 */

class Response
{
    /**
     * Send a JSON response and stop execution.
     *
     * @param int    $httpCode  HTTP status code (200, 201, 400, 404, 500 ...)
     * @param bool   $status    true = success, false = failure
     * @param string $message   Human readable message
     * @param mixed  $data      Payload (array, object, or empty array)
     */
    public static function json($httpCode, $status, $message, $data = [])
    {
        http_response_code($httpCode);
        echo json_encode([
            "status"  => $status,
            "message" => $message,
            "data"    => $data
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        exit();
    }

    public static function success($message, $data = [], $httpCode = 200)
    {
        self::json($httpCode, true, $message, $data);
    }

    public static function error($message, $httpCode = 400, $data = [])
    {
        self::json($httpCode, false, $message, $data);
    }

    public static function notFound($message = "Resource not found")
    {
        self::json(404, false, $message, []);
    }
}
