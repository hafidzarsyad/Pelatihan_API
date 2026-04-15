<?php
// Set header agar output selalu berupa JSON
header('Content-Type: application/json');

// Data dummy awal
$books = [
    ['id' => 1, 'title' => 'Harry Potter', 'author' => 'JK Rowling', 'price' => 120000, 'isbn' => '9780747532743'],
    ['id' => 2, 'title' => 'Lord of the Rings', 'author' => 'Tolkien', 'price' => 150000, 'isbn' => '9780261102385']
];

// Ambil method HTTP (GET, POST, PUT, PATCH, DELETE)
$method = $_SERVER['REQUEST_METHOD'];

// Ambil parameter id dari query string jika ada (contoh: ?id=1)
$id     = $_GET['id'] ?? null;

// Fungsi untuk ambil input body (mendukung JSON dan x-www-form-urlencoded)
function getInput() {
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    // Jika body berupa JSON
    if (stripos($contentType, 'application/json') !== false) {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    } 
    // Jika body berupa form-urlencoded
    elseif (stripos($contentType, 'application/x-www-form-urlencoded') !== false) {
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
            'author' => $input['author'] ?? 'Tanpa Penulis',
            'price'  => $input['price'] ?? 0,
            'isbn'   => $input['isbn'] ?? 'Tanpa ISBN'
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
            'message' => 'Buku berhasil diupdate penuh pada v2',
            'id' => $id,
            'data_baru' => [
                'title' => $input['title'] ?? null,
                'author' => $input['author'] ?? null,
                'price' => $input['price'] ?? null,
                'isbn' => $input['isbn'] ?? null
            ]
        ]);
        break;

    case 'PATCH':
        // Update sebagian data buku
        http_response_code(200);
        echo json_encode([
            'message' => 'Buku berhasil diupdate sebagian pada v2',
            'id' => $id,
            'field_terkirim' => $input
        ]);
        break;

    case 'DELETE':
        // Hapus buku berdasarkan id
        http_response_code(200);
        echo json_encode(['message' => 'Buku berhasil dihapus pada v2', 'id' => $id]);
        break;

    default:
        // Method tidak diizinkan
        http_response_code(405);
        echo json_encode(['error' => 'Method tidak diizinkan']);
}
?>
