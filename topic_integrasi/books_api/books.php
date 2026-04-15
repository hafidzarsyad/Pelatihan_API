<?php
$books = [
    ['id' => 1, 'title' => 'Harry Potter', 'author' => 'JK Rowling'],
    ['id' => 2, 'title' => 'Lord of the Rings', 'author' => 'Tolkien'],
    ['id' => 3, 'title' => 'Clean Code', 'author' => 'Robert C. Martin']
];

echo json_encode($books, JSON_PRETTY_PRINT);
?>