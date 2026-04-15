<?php
// Memanggil konfigurasi (misalnya koneksi database dan fungsi sendJson)
require_once 'config.php';

function getBearerToken() {
    $header = '';

    // Cek apakah header Authorization tersedia di $_SERVER
    if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
        $header = trim($_SERVER['HTTP_AUTHORIZATION']);
    // Jika tidak, coba ambil dari apache_request_headers (untuk server Apache)
    } elseif (function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
        if (isset($headers['Authorization'])) {
            $header = trim($headers['Authorization']);
        }
    }

    // Jika tidak ada header atau tidak diawali dengan "Bearer ", kembalikan null
    if (!$header || stripos($header, 'Bearer ') !== 0) {
        return null;
    }

    // Ambil token setelah kata "Bearer "
    return trim(substr($header, 7));
}

function requireAuth($conn) {
    // Ambil token dari header Authorization
    $token = getBearerToken();

    // Jika token tidak ditemukan, kirim error 401 (Unauthorized)
    if (!$token) {
        sendJson(401, ['status' => 'error', 'message' => 'Token tidak ditemukan']);
    }

    // Query untuk mencari user berdasarkan token
    $sql = 'SELECT u.id, u.username, u.role, t.token, t.expires_at, t.is_active
            FROM api_tokens t
            JOIN users u ON u.id = t.user_id
            WHERE t.token = ? LIMIT 1';

    // Gunakan prepared statement untuk keamanan
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $token);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    // Jika token tidak valid atau tidak aktif, kirim error 401
    if (!$user || (int)$user['is_active'] !== 1) {
        sendJson(401, ['status' => 'error', 'message' => 'Token tidak valid']);
    }

    // Jika token sudah kedaluwarsa, kirim error 401
    if (strtotime($user['expires_at']) < time()) {
        sendJson(401, ['status' => 'error', 'message' => 'Token sudah kedaluwarsa']);
    }

    // Jika valid, kembalikan data user
    return $user;
}

function requireRole($currentUser, $roles = []) {
    // Cek apakah role user termasuk dalam daftar role yang diizinkan
    if (!in_array($currentUser['role'], $roles)) {
        // Jika tidak, kirim error 403 (Forbidden)
        sendJson(403, ['status' => 'error', 'message' => 'Akses ditolak']);
    }
}
