<?php
// Memanggil file konfigurasi (misalnya koneksi database, fungsi sendJson, dll.)
require_once 'config.php';

// Cek apakah metode request adalah POST, jika bukan kirim error 405 (Method Not Allowed)
if ($method !== 'POST') {
    sendJson(405, ['status' => 'error', 'message' => 'Method tidak diizinkan']);
}

// Ambil input username dari POST, trim untuk menghapus spasi
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
// Ambil input password dari POST, trim untuk menghapus spasi
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

// Validasi: jika username atau password kosong, kirim error 400 (Bad Request)
if ($username === '' || $password === '') {
    sendJson(400, ['status' => 'error', 'message' => 'Username dan password wajib diisi']);
}

// Siapkan query dengan prepared statement untuk mencari user berdasarkan username
$stmt = mysqli_prepare($conn, 'SELECT id, username, password_hash, role FROM users WHERE username = ? LIMIT 1');
// Bind parameter username ke query
mysqli_stmt_bind_param($stmt, 's', $username);
// Eksekusi query
mysqli_stmt_execute($stmt);
// Ambil hasil query
$result = mysqli_stmt_get_result($stmt);
// Ambil data user dalam bentuk array asosiatif
$userData = mysqli_fetch_assoc($result);

// Validasi: jika user tidak ditemukan atau password tidak cocok, kirim error 401 (Unauthorized)
if (!$userData || !password_verify($password, $userData['password_hash'])) {
    sendJson(401, ['status' => 'error', 'message' => 'Username atau password salah']);
}

// Jika login berhasil, buat token acak sepanjang 32 byte (64 karakter hex)
$token = bin2hex(random_bytes(32));
// Tentukan masa berlaku token (1 hari dari sekarang)
$expiresAt = date('Y-m-d H:i:s', strtotime('+1 day'));

// Simpan token ke tabel api_tokens dengan status aktif
$insert = mysqli_prepare($conn, 'INSERT INTO api_tokens (user_id, token, expires_at, is_active) VALUES (?, ?, ?, 1)');
mysqli_stmt_bind_param($insert, 'iss', $userData['id'], $token, $expiresAt);
mysqli_stmt_execute($insert);

// Kirim response sukses dalam format JSON berisi token, expiry, dan data user
sendJson(200, [
    'status' => 'success',
    'message' => 'Login berhasil',
    'token' => $token,
    'expires_at' => $expiresAt,
    'user' => [
        'id' => $userData['id'],
        'username' => $userData['username'],
        'role' => $userData['role']
    ]
]);
