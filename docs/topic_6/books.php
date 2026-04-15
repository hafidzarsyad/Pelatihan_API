<?php
// Memanggil middleware (misalnya fungsi requireAuth dan requireRole)
require_once 'middleware.php';
// Mengecek user yang sedang login dengan validasi token
$currentUser = requireAuth($conn);

// Routing berdasarkan method HTTP
switch ($method) {
    case 'GET':
        // Jika ada parameter id, ambil data buku berdasarkan id
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            $stmt = mysqli_prepare($conn, 'SELECT id, title, author FROM books WHERE id = ?');
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);

            // Jika data tidak ditemukan, kirim error 404
            if (!$row) {
                sendJson(404, ['status' => 'error', 'message' => 'Data tidak ditemukan']);
            }

            // Jika data ditemukan, kirim response JSON
            sendJson(200, $row);
        }

        // Jika tidak ada id, ambil semua data buku
        $result = mysqli_query($conn, 'SELECT id, title, author FROM books ORDER BY id ASC');
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        // Kirim semua data buku dalam format JSON
        sendJson(200, $data);
        break;

    case 'POST':
        // Ambil input title dan author dari POST
        $title = isset($_POST['title']) ? trim($_POST['title']) : '';
        $author = isset($_POST['author']) ? trim($_POST['author']) : '';

        // Validasi input wajib diisi
        if ($title === '' || $author === '') {
            sendJson(400, ['status' => 'error', 'message' => 'Title dan author wajib diisi']);
        }

        // Insert data buku baru dengan prepared statement
        $stmt = mysqli_prepare($conn, 'INSERT INTO books (title, author) VALUES (?, ?)');
        mysqli_stmt_bind_param($stmt, 'ss', $title, $author);
        mysqli_stmt_execute($stmt);

        // Response sukses dengan status 201 (Created)
        sendJson(201, ['status' => 'success', 'message' => 'Data berhasil ditambahkan']);
        break;

    case 'PUT':
        // Ambil id dari parameter GET
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        // Ambil data dari body request (PUT)
        parse_str(file_get_contents('php://input'), $putData);
        $title = isset($putData['title']) ? trim($putData['title']) : '';
        $author = isset($putData['author']) ? trim($putData['author']) : '';

        // Validasi input wajib diisi
        if ($id <= 0 || $title === '' || $author === '') {
            sendJson(400, ['status' => 'error', 'message' => 'ID, title, dan author wajib diisi']);
        }

        // Update data buku berdasarkan id
        $stmt = mysqli_prepare($conn, 'UPDATE books SET title = ?, author = ? WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'ssi', $title, $author, $id);
        mysqli_stmt_execute($stmt);

        // Response sukses
        sendJson(200, ['status' => 'success', 'message' => 'Data berhasil diperbarui']);
        break;

    case 'PATCH':
        // Ambil id dari parameter GET
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        // Ambil data dari body request (PATCH)
        parse_str(file_get_contents('php://input'), $patchData);

        // Validasi id wajib diisi
        if ($id <= 0) {
            sendJson(400, ['status' => 'error', 'message' => 'ID wajib diisi']);
        }

        // Siapkan field yang akan diupdate
        $fields = [];
        $types = '';
        $values = [];

        // Jika ada title, tambahkan ke field update
        if (isset($patchData['title']) && trim($patchData['title']) !== '') {
            $fields[] = 'title = ?';
            $types .= 's';
            $values[] = trim($patchData['title']);
        }

        // Jika ada author, tambahkan ke field update
        if (isset($patchData['author']) && trim($patchData['author']) !== '') {
            $fields[] = 'author = ?';
            $types .= 's';
            $values[] = trim($patchData['author']);
        }

        // Validasi minimal satu field harus diisi
        if (empty($fields)) {
            sendJson(400, ['status' => 'error', 'message' => 'Minimal satu field harus diisi']);
        }

        // Buat query update dinamis berdasarkan field yang diisi
        $sql = 'UPDATE books SET ' . implode(', ', $fields) . ' WHERE id = ?';
        $types .= 'i';
        $values[] = $id;

        // Eksekusi query update
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, $types, ...$values);
        mysqli_stmt_execute($stmt);

        // Response sukses
        sendJson(200, ['status' => 'success', 'message' => 'Data berhasil diperbarui sebagian']);
        break;

    case 'DELETE':
        // Hanya role admin yang boleh menghapus data
        requireRole($currentUser, ['admin']);
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        // Validasi id wajib diisi
        if ($id <= 0) {
            sendJson(400, ['status' => 'error', 'message' => 'ID wajib diisi']);
        }

        // Hapus data buku berdasarkan id
        $stmt = mysqli_prepare($conn, 'DELETE FROM books WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);

        // Response sukses
        sendJson(200, ['status' => 'success', 'message' => 'Data berhasil dihapus']);
        break;

    default:
        // Jika method tidak dikenali, kirim error 405 (Method Not Allowed)
        sendJson(405, ['status' => 'error', 'message' => 'Method tidak diizinkan']);
}
