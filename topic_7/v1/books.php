<?php
// Set header agar output selalu berupa JSON
header('Content-Type: application/json');

// Data dummy awal
$books = [
    ['id' => 1, 'title' => 'Harry Potter', 'author' => 'JK Rowling'],
    ['id' => 2, 'title' => 'Lord of the Rings', 'author' => 'Tolkien']
];

// Ambil method HTTP (GET, POST, PUT, PATCH, DELETE)
$method = $_SERVER['REQUEST_METHOD'];

// Ambil parameter id dari query string jika ada (contoh: ?id=1)
$id     = $_GET['id'] ?? null;

// Fungsi untuk ambil input body (hanya mendukung x-www-form-urlencoded)
function getInput() {
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    // Jika body berupa form-urlencoded
    if (stripos($contentType, 'application/x-www-form-urlencoded') !== false) {
        // Untuk POST otomatis masuk ke $_POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $_POST;
        } else {
            // PUT/PATCH harus parse manual dari php://input
            parse_str(file_get_contents("php://input"), $data);
            return $data;
        }
    }
    // Default: kosong
    return [];
}

// Ambil input body sesuai format
$input = getInput();

// Switch berdasarkan method
switch ($method) {
    case 'GET':
        // Jika ada id, cari buku berdasarkan id
        if ($id) {
            $book = array_filter($books, function($b) use ($id) {
                return $b['id'] == $id;
            });
            // Jika ketemu tampilkan, kalau tidak error
            echo json_encode(reset($book) ?: ['error' => 'Buku tidak ditemukan']);
        } else {
            // Jika tidak ada id, tampilkan semua buku
            echo json_encode($books);
        }
        break;

    case 'POST':
        // Buat buku baru dari input
        $newBook = [
            'id'     => count($books) + 1,
            'title'  => $input['title'] ?? 'Tanpa Judul',
            'author' => $input['author'] ?? 'Tanpa Penulis'
        ];
        // Tambahkan ke array buku
        $books[] = $newBook;
        // Set status code 201 (Created)
        http_response_code(201);
        // Tambahkan message agar jelas berhasil
        echo json_encode([
            'message' => 'Data buku berhasil ditambahkan',
            'data'    => $newBook
        ]);
        break;

    case 'PUT':
        // Update penuh data buku
        http_response_code(200);
        echo json_encode([
            'message' => 'Buku berhasil diupdate penuh pada v1',
            'id' => $id,
            'data_baru' => [
                'title' => $input['title'] ?? null,
                'author' => $input['author'] ?? null
            ]
        ]);
        break;

    case 'PATCH':
        // Update sebagian data buku
        http_response_code(200);
        echo json_encode([
            'message' => 'Buku berhasil diupdate sebagian pada v1',
            'id' => $id,
            'field_terkirim' => $input
        ]);
        break;

    case 'DELETE':
        // Hapus buku berdasarkan id
        http_response_code(200);
        echo json_encode(['message' => 'Buku berhasil dihapus pada v1', 'id' => $id]);
        break;

    default:
        // Method tidak diizinkan
        http_response_code(405);
        echo json_encode(['error' => 'Method tidak diizinkan']);
}
?>
