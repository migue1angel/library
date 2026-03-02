<?php

// Reutilizamos timestamps relativos para evitar conflictos entre seeds y pruebas.
$now = time();

return [
    'clean_code' => [
        'title' => 'Clean Code',
        'author' => 'Robert C. Martin',
        'published_at' => '2008-08-01',
        'status' => 1,
        'created_at' => $now - 1000,
        'updated_at' => $now - 900,
    ],
    'ddd' => [
        'title' => 'Domain-Driven Design',
        'author' => 'Eric Evans',
        'published_at' => '2003-08-30',
        'status' => 1,
        'created_at' => $now - 800,
        'updated_at' => $now - 700,
    ],
    'refactoring' => [
        'title' => 'Refactoring',
        'author' => 'Martin Fowler',
        'published_at' => '1999-07-08',
        'status' => 1,
        'created_at' => $now - 600,
        'updated_at' => $now - 500,
    ],
];
