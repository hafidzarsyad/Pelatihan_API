<?php
// Menentukan host database (biasanya localhost untuk server lokal)
$host = 'localhost';
// Menentukan username database (default MySQL biasanya 'root')
$user = 'root';
// Menentukan password database (kosong jika belum diatur)
$pass = '';
// Menentukan nama database yang akan digunakan
$db   = 'training_api';

// Membuat koneksi ke database MySQL dengan parameter di atas
$conn = mysqli_connect($host, $user, $pass, $db);

// Jika koneksi gagal, kirim response error 500 (Internal Server Error)
if (!$conn) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Koneksi database gagal: ' . mysqli_connect_error()
    ]);
    exit; // Hentikan eksekusi script
}

// Fungsi helper untuk mengirim response JSON dengan kode status tertentu
function sendJson($code, $data) {
    http_response_code($code); // Set HTTP status code
    echo json_encode($data);   // Encode data ke format JSON
    exit;                      // Hentikan eksekusi script setelah mengirim response
}
