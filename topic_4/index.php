<?php
// Mengatur header agar response API berupa JSON
header('Content-Type: application/json');

// Mengizinkan akses dari semua origin (CORS)
header('Access-Control-Allow-Origin: *');

// Menentukan metode HTTP yang diizinkan (GET, POST, PUT, DELETE)
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE');

// Menentukan header tambahan yang diizinkan (misalnya Content-Type)
header('Access-Control-Allow-Headers: Content-Type');

// Menyimpan metode HTTP yang digunakan client (GET, POST, dll)
$method   = $_SERVER['REQUEST_METHOD'];

// Menangkap parameter 'request' dari query string (?request=books)
$resource = isset($_GET['request']) ? $_GET['request'] : '';

// Menangkap parameter 'id' dari query string (?id=1)
$id = isset($_GET['id']) ? $_GET['id'] : null;

// Mengecek apakah resource yang diminta adalah 'books'
if ($resource === 'books') {
    // Jika ya, maka load file books.php untuk menangani resource 'books'
    require_once "books.php";
} else {
    // Jika tidak, kirim response error 404 (resource tidak ditemukan)
    http_response_code(404);
    echo json_encode(array("error" => "Resource tidak ditemukan"));
}
?>
