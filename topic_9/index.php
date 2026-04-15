<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestUri = explode('/', trim($path, '/'));

// Untuk struktur:
// http://localhost/training_api/topic_9/index.php/books
// http://localhost/training_api/topic_9/index.php/books?id=1

$resource = isset($requestUri[3]) ? $requestUri[3] : '';

if ($resource === 'books') {
    require_once 'books.php';
} else {
    http_response_code(404);
    echo json_encode([
        'status' => 'error',
        'code' => 404,
        'message' => 'Resource tidak ditemukan'
    ]);
}
?>