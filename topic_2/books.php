<?php
// Simulasi database menggunakan array (sementara, nanti bisa diganti MySQL)
$books = [
    ['id' => 1, 'title' => 'Harry Potter', 'author' => 'JK Rowling'],
    ['id' => 2, 'title' => 'Lord of the Rings', 'author' => 'Tolkien']
];

// Fungsi untuk mengambil input dari x-www-form-urlencoded
function getInput() {
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

    // Untuk POST, data otomatis masuk ke $_POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        return $_POST;
    }

    // Untuk PUT dan PATCH, perlu dibaca manual dari php://input
    if (
        stripos($contentType, 'application/x-www-form-urlencoded') !== false ||
        $_SERVER['REQUEST_METHOD'] === 'PUT' ||
        $_SERVER['REQUEST_METHOD'] === 'PATCH'
    ) {
        parse_str(file_get_contents("php://input"), $data);
        return $data;
    }

    return [];
}

// Ambil input
$input = getInput();

// Menentukan aksi berdasarkan metode HTTP
switch ($method) {
    case 'GET':
        if ($id) {
            // Jika ada ID, cari buku berdasarkan ID
            $book = array_filter($books, function($b) use ($id) {
                return $b['id'] == $id;
            });

            // Ambil data pertama hasil filter, jika tidak ada tampilkan error
            echo json_encode(reset($book) ?: ['error' => 'Buku tidak ditemukan']);
        } else {
            // Jika tidak ada ID, tampilkan semua data buku
            echo json_encode($books);
        }
        break;

    case 'POST':
        // Membuat buku baru dari input x-www-form-urlencoded
        $newBook = [
            'id'     => count($books) + 1,
            'title'  => $input['title'] ?? 'Tanpa Judul',
            'author' => $input['author'] ?? 'Tanpa Penulis'
        ];

        // Tambahkan buku baru ke array
        $books[] = $newBook;

        // Set status HTTP 201 (Created)
        http_response_code(201);

        // Kirim data buku baru sebagai JSON
        echo json_encode($newBook);
        break;

    case 'PUT':
        // Simulasi update penuh
        http_response_code(200);
        echo json_encode([
            'message' => 'Buku berhasil diupdate penuh',
            'id' => $id,
            'data_baru' => [
                'title' => $input['title'] ?? null,
                'author' => $input['author'] ?? null
            ]
        ]);
        break;

    case 'PATCH':
        // Simulasi update sebagian
        http_response_code(200);
        echo json_encode([
            'message' => 'Buku berhasil diupdate sebagian',
            'id' => $id,
            'field_terkirim' => $input
        ]);
        break;

    case 'DELETE':
        // Simulasi penghapusan buku berdasarkan ID
        http_response_code(200);
        echo json_encode([
            'message' => 'Buku berhasil dihapus',
            'id' => $id
        ]);
        break;

    default:
        // Jika metode HTTP tidak diizinkan, kirim error 405
        http_response_code(405);
        echo json_encode(['error' => 'Method tidak diizinkan']);
}
?>