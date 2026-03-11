<?php

$now = time();

return [
    'software' => [
        'id' => 1,
        'name' => 'Software Engineering',
        'slug' => 'software-engineering',
        'description' => 'Practices and patterns for software teams.',
        'created_at' => $now - 1200,
        'updated_at' => $now - 1100,
    ],
    'architecture' => [
        'id' => 2,
        'name' => 'Architecture',
        'slug' => 'architecture',
        'description' => 'System design and architecture guidance.',
        'created_at' => $now - 1000,
        'updated_at' => $now - 900,
    ],
    'refactoring' => [
        'id' => 3,
        'name' => 'Refactoring',
        'slug' => 'refactoring',
        'description' => 'Code quality and improvement techniques.',
        'created_at' => $now - 800,
        'updated_at' => $now - 700,
    ],
];
