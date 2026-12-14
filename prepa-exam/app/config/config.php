<?php
return [
    // Set DB_DSN (for example mysql:host=127.0.0.1;dbname=cooperative;charset=utf8mb4),
    // DB_USER and DB_PASSWORD to use MySQL. SQLite remains the local fallback.
    'db_dsn'     => getenv('DB_DSN') ?: 'sqlite:' . __DIR__ . '/../../database/app.sqlite',
    'db_user'    => getenv('DB_USER') ?: null,
    'db_password'=> getenv('DB_PASSWORD') ?: null,
    'views_path' => __DIR__ . '/../views',
];
