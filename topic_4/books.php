<?php
// Menghubungkan file konfigurasi database (config.php berisi koneksi $conn)
require_once 'config.php';

// Menentukan aksi berdasarkan metode HTTP yang diterima
switch ($method) {

    case 'GET':
        // Jika ada parameter id di query string (?id=1), ambil detail data
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id']; // Konversi id ke integer

            // Query untuk mengambil data buku berdasarkan id
            $query = mysqli_query($conn, "SELECT * FROM books WHERE id = $id");

            // Jika data ditemukan, tampilkan sebagai JSON
            if ($query && mysqli_num_rows($query) > 0) {
                echo json_encode(mysqli_fetch_assoc($query));
            } else {
                // Jika tidak ditemukan, kirim error 404
                http_response_code(404);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Data tidak ditemukan'
                ]);
            }
        } else {
            // Jika tidak ada id, ambil semua data buku
            $query = mysqli_query($conn, "SELECT * FROM books");
            $data = [];

            // Loop hasil query dan masukkan ke array $data
            while ($row = mysqli_fetch_assoc($query)) {
                $data[] = $row;
            }

            // Tampilkan semua data dalam format JSON
            echo json_encode($data);
        }
        break;

    case 'POST':
        // Ambil data dari input form (x-www-form-urlencoded / form-data)
        $title  = isset($_POST['title']) ? trim($_POST['title']) : '';
        $author = isset($_POST['author']) ? trim($_POST['author']) : '';

        // Validasi: title dan author wajib diisi
        if (empty($title) || empty($author)) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'message' => 'Title dan author wajib diisi'
            ]);
            exit;
        }

        // Escape input untuk mencegah SQL Injection
        $title  = mysqli_real_escape_string($conn, $title);
        $author = mysqli_real_escape_string($conn, $author);

        // Query insert data baru ke tabel books
        $query = mysqli_query($conn, "INSERT INTO books (title, author) VALUES ('$title', '$author')");

        // Jika berhasil insert
        if ($query) {
            http_response_code(201); // Status 201 Created
            echo json_encode([
                'status' => 'success',
                'message' => 'Data berhasil ditambahkan'
            ]);
        } else {
            // Jika gagal insert
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal menambahkan data'
            ]);
        }
        break;

    case 'PUT':
        // PUT untuk update penuh (replace semua field)
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        // Ambil input dari body PUT (x-www-form-urlencoded)
        parse_str(file_get_contents("php://input"), $putData);

        $title  = isset($putData['title']) ? trim($putData['title']) : '';
        $author = isset($putData['author']) ? trim($putData['author']) : '';

        // Validasi: id, title, dan author wajib diisi
        if ($id <= 0 || empty($title) || empty($author)) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'message' => 'ID, title, dan author wajib diisi'
            ]);
            exit;
        }

        // Escape input
        $title  = mysqli_real_escape_string($conn, $title);
        $author = mysqli_real_escape_string($conn, $author);

        // Cek apakah data dengan id tersebut ada
        $check = mysqli_query($conn, "SELECT * FROM books WHERE id = $id");
        if (mysqli_num_rows($check) == 0) {
            http_response_code(404);
            echo json_encode([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ]);
            exit;
        }

        // Query update penuh
        $query = mysqli_query($conn, "UPDATE books SET title='$title', author='$author' WHERE id=$id");

        if ($query) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Data berhasil diperbarui'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal memperbarui data'
            ]);
        }
        break;

    case 'PATCH':
        // PATCH untuk update sebagian field
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        // Ambil input dari body PATCH
        parse_str(file_get_contents("php://input"), $patchData);

        // Validasi id
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'message' => 'ID wajib diisi'
            ]);
            exit;
        }

        // Cek apakah data dengan id tersebut ada
        $check = mysqli_query($conn, "SELECT * FROM books WHERE id = $id");
        if (mysqli_num_rows($check) == 0) {
            http_response_code(404);
            echo json_encode([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ]);
            exit;
        }

        // Array untuk menampung field yang akan diupdate
        $fields = [];

        // Jika ada field title
        if (isset($patchData['title']) && trim($patchData['title']) !== '') {
            $title = mysqli_real_escape_string($conn, trim($patchData['title']));
            $fields[] = "title='$title'";
        }

        // Jika ada field author
        if (isset($patchData['author']) && trim($patchData['author']) !== '') {
            $author = mysqli_real_escape_string($conn, trim($patchData['author']));
            $fields[] = "author='$author'";
        }

        // Validasi: minimal satu field harus diisi
        if (empty($fields)) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'message' => 'Minimal satu field harus diisi'
            ]);
            exit;
        }

        // Query update parsial
        $sql = "UPDATE books SET " . implode(", ", $fields) . " WHERE id=$id";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Data berhasil diperbarui sebagian'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal memperbarui data'
            ]);
        }
        break;

    case 'DELETE':
        // DELETE data berdasarkan id
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        // Validasi id
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'message' => 'ID wajib diisi'
            ]);
            exit;
        }

        // Cek apakah data ada
        $check = mysqli_query($conn, "SELECT * FROM books WHERE id = $id");
        if (mysqli_num_rows($check) == 0) {
            http_response_code(404);
            echo json_encode([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ]);
            exit;
        }

        // Query hapus data
        $query = mysqli_query($conn, "DELETE FROM books WHERE id=$id");

        if ($query) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Data berhasil dihapus'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal menghapus data'
            ]);
        }
        break;

    default:
        // Jika metode HTTP tidak diizinkan, kirim error 405
        http_response_code(405);
        echo json_encode([
            'status' => 'error',
            'message' => 'Method tidak diizinkan'
        ]);
        break;
}
?>
