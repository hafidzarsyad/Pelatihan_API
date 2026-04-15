<?php
// Menentukan host database (biasanya 'localhost' untuk server lokal)
$host = 'localhost';

// Menentukan username untuk login ke database (default XAMPP biasanya 'root')
$user = 'root';

// Menentukan password untuk login ke database (default XAMPP kosong '')
$pass = '';

// Menentukan nama database yang akan dipakai
$db   = 'training_api';

// Membuat koneksi ke MySQL dengan parameter di atas
$conn = mysqli_connect($host, $user, $pass, $db);

// Mengecek apakah koneksi berhasil
if (!$conn) {
    // Jika gagal, kirim status HTTP 500 (Internal Server Error)
    http_response_code(500);

    // Kirim response JSON berisi pesan error
    echo json_encode(['status'=>'error','message'=>'Koneksi database gagal']);

    // Hentikan eksekusi script agar tidak lanjut ke bawah
    exit;
}
?>
