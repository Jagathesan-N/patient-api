<?php
/**
 * JSON Middleware
 * ----------------
 * Runs before any controller logic:
 *  - Forces every response to be JSON
 *  - Adds basic CORS headers (handy when testing from Postman / a frontend)
 *  - Provides a helper to safely read the JSON request body
 */

class JsonMiddleware
{
    public static function handle()
    {
        header("Content-Type: application/json; charset=UTF-8");
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization");

        // Preflight requests (browsers send OPTIONS before PUT/DELETE/POST)
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }
    }

    /**
     * Reads and decodes the raw JSON body of the request.
     * Returns an empty array if the body is missing or invalid.
     *
     * @return array
     */
    public static function getJsonInput()
    {
        $raw = file_get_contents("php://input");

        if (empty($raw)) {
            return [];
        }

        $decoded = json_decode($raw, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            require_once __DIR__ . '/../helpers/Response.php';
            Response::error("Invalid JSON payload", 400);
        }

        return $decoded ?? [];
    }
}
