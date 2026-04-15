<?php
header('Content-Type: application/json');

// Ganti path ini sesuai lokasi project Anda di localhost
$booksUrl = 'http://localhost/training_api/topic_integrasi/books_api/index.php?request=books';
$inventoryUrl = 'http://localhost/training_api/topic_integrasi/inventory_api/index.php?request=inventory';

$booksJson = @file_get_contents($booksUrl);
$inventoryJson = @file_get_contents($inventoryUrl);

if ($booksJson === false || $inventoryJson === false) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Gagal mengambil data dari salah satu sistem'
    ]);
    exit;
}

$books = json_decode($booksJson, true);
$inventory = json_decode($inventoryJson, true);

if (!is_array($books) || !is_array($inventory)) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Response dari salah satu sistem tidak valid'
    ]);
    exit;
}

// Ubah inventory menjadi map agar mudah digabung
$inventoryMap = [];
foreach ($inventory as $item) {
    $inventoryMap[$item['book_id']] = [
        'stock' => $item['stock'],
        'rack'  => $item['rack']
    ];
}

// Gabungkan data books dan inventory
$result = [];
foreach ($books as $book) {
    $extra = $inventoryMap[$book['id']] ?? [
        'stock' => 0,
        'rack'  => '-'
    ];

    $result[] = array_merge($book, $extra);
}

echo json_encode($result, JSON_PRETTY_PRINT);
?>