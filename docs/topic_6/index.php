<?php
// Set header agar response berupa JSON
header('Content-Type: application/json');

// Izinkan semua domain mengakses API (CORS)
header('Access-Control-Allow-Origin: *');

// Izinkan metode HTTP tertentu (GET, POST, PUT, PATCH, DELETE, OPTIONS)
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');

// Izinkan header tambahan seperti Content-Type dan Authorization
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Jika request adalah OPTIONS (preflight CORS), balas 200 OK lalu hentikan eksekusi
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Ambil metode HTTP yang digunakan (GET, POST, dll.)
$method   = $_SERVER['REQUEST_METHOD'];

// Ambil parameter 'request' dari URL (misalnya ?request=auth/login)
$request  = isset($_GET['request']) ? $_GET['request'] : '';

// Routing: jika request adalah auth/login, arahkan ke file auth.php
if ($request === 'auth/login') {
    require_once 'auth.php';

// Jika request adalah books, arahkan ke file books.php
} elseif ($request === 'books') {
    require_once 'books.php';

// Jika tidak ada resource yang cocok, balas 404 Not Found
} else {
    http_response_code(404);
    echo json_encode([
        'status' => 'error',
        'message' => 'Resource tidak ditemukan'
    ]);
}
