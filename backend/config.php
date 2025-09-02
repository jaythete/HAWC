<?php
// backend/config.php
return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'intern_task',
        'username' => 'root',
        'password' => '',
        'driver' => 'mysql', // or pgsql
    ],
    'jwt_secret' => 'replace_with_a_strong_secret_key'
];
