<?php

$now = time();

return [
    'robert_martin' => [
        'id' => 1,
        'name' => 'Robert C. Martin',
        'bio' => 'Author of Clean Code and agile thought leader.',
        'created_at' => $now - 1200,
        'updated_at' => $now - 1100,
    ],
    'eric_evans' => [
        'id' => 2,
        'name' => 'Eric Evans',
        'bio' => 'Known for Domain-Driven Design.',
        'created_at' => $now - 1000,
        'updated_at' => $now - 900,
    ],
    'martin_fowler' => [
        'id' => 3,
        'name' => 'Martin Fowler',
        'bio' => 'Software design and refactoring expert.',
        'created_at' => $now - 800,
        'updated_at' => $now - 700,
    ],
];
