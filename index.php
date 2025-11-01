<?php
header("Content-Type: application/json; charset=UTF-8");

require_once "config/Database.php";
require_once "config/Auth.php";
require_once "controllers/CartController.php";


$db = (new Database())->getConnection();
$auth = new Auth();


$apiKey = null;
if (isset($_SERVER['HTTP_X_API_KEY'])) {
    $apiKey = $_SERVER['HTTP_X_API_KEY'];
} elseif (function_exists('getallheaders')) {
    $headers = getallheaders();
    if (isset($headers['X-API-Key'])) {
        $apiKey = $headers['X-API-Key'];
    }
}

if (!$apiKey || !$auth->checkApiKey($apiKey)) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}


$controller = new CartController($db);


$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$segments = explode('/', trim($uri, '/'));
$resource = $segments[1] ?? null;
$id = is_numeric($segments[2] ?? null) ? (int) $segments[2] : null;

if ($resource !== 'carts') {
    http_response_code(404);
    echo json_encode(["error" => "Resource not found"]);
    exit;
}

$controller->handleRequest($method, $id);

