<?php
// Mengatur header agar response berupa JSON
header('Content-Type: application/json');

// Mengizinkan akses dari semua origin (CORS)
header('Access-Control-Allow-Origin: *');

// Menentukan metode HTTP yang diizinkan (GET, POST, PUT, PATCH, DELETE)
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE');

// Menentukan header tambahan yang diizinkan (Content-Type, Authorization)
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Menyimpan metode HTTP yang digunakan client (GET, POST, dll)
$method = $_SERVER['REQUEST_METHOD'];

// Memecah URI request menjadi array berdasarkan tanda '/'
$requestUri = explode('/', trim($_SERVER['REQUEST_URI'], '/'));

// Contoh URL yang dipakai:
// http://localhost/training_api/topic_2/index.php/books
// http://localhost/training_api/topic_2/index.php/books/1

// Menentukan resource (misalnya 'books') dari URI
$resource = isset($requestUri[3]) ? $requestUri[3] : '';

// Menentukan ID resource jika ada (misalnya '1')
$id       = isset($requestUri[4]) ? $requestUri[4] : null;

// Mengecek apakah resource yang diminta adalah 'books'
if ($resource === 'books') {
    // Jika ya, maka load file books.php untuk menangani request
    require_once 'books.php';
} else {
    // Jika tidak, kirim response error 404 (resource tidak ditemukan)
    http_response_code(404);
    echo json_encode(array('error' => 'Resource tidak ditemukan'));
}
?>
