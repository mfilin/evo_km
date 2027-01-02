<?php

return [
    'driver' => env('DB_TYPE', 'mysql'),
    'host' => env('DB_HOST', 'db'),
    'port' => env('DB_PORT', '3306'),
    'database' => env('DB_DATABASE', 'evo_km'),
    'username' => env('DB_USERNAME', 'evo_user'),
    'password' => env('DB_PASSWORD', ''),
    'unix_socket' => env('DB_SOCKET', ''),
    'charset' => env('DB_CHARSET', 'utf8mb4'),
    'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
    'prefix' => env('DB_PREFIX', 'evo_'),
    'method' => env('DB_METHOD', 'SET CHARACTER SET'),
    'strict' => env('DB_STRICT', false),
    'engine' => env('DB_ENGINE', 'innodb'),
    'options' => [
        PDO::ATTR_STRINGIFY_FETCHES => true,
    ],
];
