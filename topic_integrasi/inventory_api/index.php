<?php
header('Content-Type: application/json');

$resource = $_GET['request'] ?? '';

if ($resource === 'inventory') {
    require_once 'inventory.php';
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Resource tidak ditemukan']);
}
?>