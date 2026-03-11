<?php

// Reutilizamos timestamps relativos para evitar conflictos entre seeds y pruebas.
$now = time();

return [
    'clean_code' => [
        'title' => 'Clean Code',
        'isbn' => '9780132350884',
        'price' => 39.99,
        'stock' => 15,
        'author_id' => 1,
        'category_id' => 1,
        'published_at' => '2008-08-01',
        'description' => 'A handbook of agile software craftsmanship.',
        'status' => 1,
        'created_at' => $now - 1000,
        'updated_at' => $now - 900,
    ],
    'ddd' => [
        'title' => 'Domain-Driven Design',
        'isbn' => '9780321125217',
        'price' => 44.99,
        'stock' => 10,
        'author_id' => 2,
        'category_id' => 2,
        'published_at' => '2003-08-30',
        'description' => 'Tackling complexity in the heart of software.',
        'status' => 1,
        'created_at' => $now - 800,
        'updated_at' => $now - 700,
    ],
    'refactoring' => [
        'title' => 'Refactoring',
        'isbn' => '9780201485677',
        'price' => 49.99,
        'stock' => 8,
        'author_id' => 3,
        'category_id' => 3,
        'published_at' => '1999-07-08',
        'description' => 'Improving the design of existing code.',
        'status' => 1,
        'created_at' => $now - 600,
        'updated_at' => $now - 500,
    ],
];
