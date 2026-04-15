<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

$method = $_SERVER['REQUEST_METHOD'];

// Ambil hanya path tanpa query string
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestUri = explode('/', trim($path, '/'));

// Contoh:
// http://localhost/training_api/topic_7/v1/index.php/books
// http://localhost/training_api/topic_7/v1/index.php/books?id=1

$resource = isset($requestUri[4]) ? $requestUri[4] : '';
$id       = isset($requestUri[5]) ? $requestUri[5] : null;

if ($resource === 'books') {
    require_once 'books.php';
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Resource tidak ditemukan']);
}
?>