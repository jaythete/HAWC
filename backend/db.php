<?php
// backend/db.php - simple PDO wrapper
$config = require __DIR__ . '/config.php';
$db = $config['db'];
$dsn = "{$db['driver']}:host={$db['host']};dbname={$db['database']};port={$db['port']}";
try {
    $pdo = new PDO($dsn, $db['username'], $db['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'DB connection failed: '.$e->getMessage()]);
    exit;
}
