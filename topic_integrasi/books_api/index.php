<?php
header('Content-Type: application/json');

$resource = $_GET['request'] ?? '';

if ($resource === 'books') {
    require_once 'books.php';
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Resource tidak ditemukan']);
}
?>