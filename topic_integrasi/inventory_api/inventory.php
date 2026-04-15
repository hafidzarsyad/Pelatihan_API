<?php
$inventory = [
    ['book_id' => 1, 'stock' => 12, 'rack' => 'A1'],
    ['book_id' => 2, 'stock' => 5, 'rack' => 'B3'],
    ['book_id' => 3, 'stock' => 8, 'rack' => 'C2']
];

echo json_encode($inventory, JSON_PRETTY_PRINT);
?>