<?php
/**
 * Main Router
 * ------------
 * Every request to /api/* is rewritten (see .htaccess) to this file
 * with the requested path passed as ?request=...
 *
 * Example:
 *   GET /api/patients        -> request = "patients"
 *   GET /api/patients/5      -> request = "patients/5"
 */

require_once __DIR__ . '/middlewares/JsonMiddleware.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/PatientController.php';
require_once __DIR__ . '/helpers/Response.php';

// 1. Run middleware first (headers, CORS, OPTIONS short-circuit)
JsonMiddleware::handle();

// 2. Open DB connection
$database = new Database();
$db = $database->connect();

// 3. Parse the requested path into segments
//    "patients/5" -> ["patients", "5"]
$request = isset($_GET['request']) ? trim($_GET['request'], '/') : '';
$segments = $request === '' ? [] : explode('/', $request);

$resource = $segments[0] ?? null;   // e.g. "patients"
$id       = $segments[1] ?? null;   // e.g. "5"
$method   = $_SERVER['REQUEST_METHOD'];

// 4. Route to the correct controller/method
if ($resource === 'patients') {
    $controller = new PatientController($db);

    switch ($method) {
        case 'GET':
            if ($id) {
                $controller->show($id);
            } else {
                $controller->index();
            }
            break;

        case 'POST':
            $input = JsonMiddleware::getJsonInput();
            $controller->store($input);
            break;

        case 'PUT':
            if (!$id) {
                Response::error("Patient ID is required for update", 400);
            }
            $input = JsonMiddleware::getJsonInput();
            $controller->update($id, $input);
            break;

        case 'DELETE':
            if (!$id) {
                Response::error("Patient ID is required for delete", 400);
            }
            $controller->destroy($id);
            break;

        default:
            Response::error("HTTP method not allowed", 405);
    }
} else {
    Response::notFound("Endpoint not found");
}
