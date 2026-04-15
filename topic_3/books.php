<?php
// Simulasi database menggunakan array (sementara, nanti bisa diganti MySQL)
$books = [
    ['id' => 1, 'title' => 'Harry Potter', 'author' => 'JK Rowling'],
    ['id' => 2, 'title' => 'Lord of the Rings', 'author' => 'Tolkien']
];

// Membaca input JSON dari body request (misalnya POST/PUT/PATCH)
$input = json_decode(file_get_contents('php://input'), true);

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
        // Membuat buku baru dari input JSON
        $newBook = [
            'id'     => count($books) + 1, // ID baru = jumlah buku + 1
            'title'  => $input['title'] ?? 'Tanpa Judul', // Jika tidak ada title, default "Tanpa Judul"
            'author' => $input['author'] ?? 'Tanpa Penulis' // Jika tidak ada author, default "Tanpa Penulis"
        ];
        // Tambahkan buku baru ke array
        $books[] = $newBook;
        // Set status HTTP 201 (Created)
        http_response_code(201);
        // Kirim data buku baru sebagai JSON
        echo json_encode($newBook);
        break;

    case 'PUT':
    case 'PATCH':
        // Untuk latihan, hanya simulasi update (belum benar-benar ubah array)
        http_response_code(200);
        echo json_encode(['message' => 'Buku berhasil diupdate', 'id' => $id]);
        break;

    case 'DELETE':
        // Simulasi penghapusan buku berdasarkan ID
        http_response_code(200);
        echo json_encode(['message' => 'Buku berhasil dihapus', 'id' => $id]);
        break;

    default:
        // Jika metode HTTP tidak diizinkan, kirim error 405
        http_response_code(405);
        echo json_encode(['error' => 'Method tidak diizinkan']);
}
?>