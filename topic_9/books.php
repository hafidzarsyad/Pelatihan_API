<?php
header('Content-Type: application/json');

// Data dummy
$books = [
    ['id' => 1, 'title' => 'Harry Potter', 'author' => 'JK Rowling'],
    ['id' => 2, 'title' => 'Lord of the Rings', 'author' => 'Tolkien']
];

// Ambil method dan id dari query string
$method = $_SERVER['REQUEST_METHOD'];
$id     = isset($_GET['id']) ? (int) $_GET['id'] : null;

// Fungsi ambil input body untuk x-www-form-urlencoded
function getInput() {
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

    if (stripos($contentType, 'application/x-www-form-urlencoded') !== false) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $_POST;
        } else {
            parse_str(file_get_contents("php://input"), $data);
            return $data;
        }
    }

    return [];
}

// Fungsi response error agar konsisten
function errorResponse($code, $message) {
    http_response_code($code);
    echo json_encode([
        'status' => 'error',
        'code' => $code,
        'message' => $message
    ]);
    exit;
}

$input = getInput();

try {
    switch ($method) {
        case 'GET':
            if ($id !== null) {
                $book = array_filter($books, function($b) use ($id) {
                    return $b['id'] == $id;
                });

                $result = reset($book);

                if (!$result) {
                    errorResponse(404, 'Buku tidak ditemukan');
                }

                echo json_encode([
                    'status' => 'success',
                    'code' => 200,
                    'data' => $result
                ]);
            } else {
                echo json_encode([
                    'status' => 'success',
                    'code' => 200,
                    'data' => $books
                ]);
            }
            break;

        case 'POST':
            if (empty($input)) {
                errorResponse(400, 'Body x-www-form-urlencoded wajib diisi');
            }

            if (empty($input['title']) || empty($input['author'])) {
                errorResponse(400, 'Field title dan author wajib diisi');
            }

            $newBook = [
                'id'     => count($books) + 1,
                'title'  => trim($input['title']),
                'author' => trim($input['author'])
            ];

            http_response_code(201);
            echo json_encode([
                'status' => 'success',
                'code' => 201,
                'message' => 'Buku berhasil ditambahkan',
                'data' => $newBook
            ]);
            break;

        case 'PUT':
            if ($id === null || $id <= 0) {
                errorResponse(400, 'Parameter id wajib diisi');
            }

            if (empty($input)) {
                errorResponse(400, 'Body x-www-form-urlencoded wajib diisi');
            }

            if (empty($input['title']) || empty($input['author'])) {
                errorResponse(400, 'Untuk PUT, title dan author wajib diisi semua');
            }

            $book = array_filter($books, function($b) use ($id) {
                return $b['id'] == $id;
            });

            if (!reset($book)) {
                errorResponse(404, 'Buku yang akan diupdate tidak ditemukan');
            }

            echo json_encode([
                'status' => 'success',
                'code' => 200,
                'message' => 'Buku berhasil diupdate penuh',
                'data' => [
                    'id' => $id,
                    'title' => trim($input['title']),
                    'author' => trim($input['author'])
                ]
            ]);
            break;

        case 'PATCH':
            if ($id === null || $id <= 0) {
                errorResponse(400, 'Parameter id wajib diisi');
            }

            if (empty($input)) {
                errorResponse(400, 'Body x-www-form-urlencoded wajib diisi');
            }

            $book = array_filter($books, function($b) use ($id) {
                return $b['id'] == $id;
            });

            if (!reset($book)) {
                errorResponse(404, 'Buku yang akan diupdate tidak ditemukan');
            }

            $allowedFields = ['title', 'author'];
            $sentFields = array_intersect(array_keys($input), $allowedFields);

            if (empty($sentFields)) {
                errorResponse(400, 'Untuk PATCH, minimal kirim field title atau author');
            }

            echo json_encode([
                'status' => 'success',
                'code' => 200,
                'message' => 'Buku berhasil diupdate sebagian',
                'id' => $id,
                'field_terkirim' => $input
            ]);
            break;

        case 'DELETE':
            if ($id === null || $id <= 0) {
                errorResponse(400, 'Parameter id wajib diisi');
            }

            $book = array_filter($books, function($b) use ($id) {
                return $b['id'] == $id;
            });

            if (!reset($book)) {
                errorResponse(404, 'Buku yang akan dihapus tidak ditemukan');
            }

            echo json_encode([
                'status' => 'success',
                'code' => 200,
                'message' => 'Buku berhasil dihapus',
                'id' => $id
            ]);
            break;

        default:
            errorResponse(405, 'Method tidak diizinkan');
    }
} catch (Throwable $e) {
    errorResponse(500, 'Terjadi kesalahan pada server: ' . $e->getMessage());
}
?>