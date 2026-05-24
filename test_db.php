<?php
require_once __DIR__ . '/includes/config.php';

try {
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    echo "PDO connection OK.\n";
    $stmt = $pdo->query('SELECT DATABASE() as db');
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo 'Connected to DB: ' . ($row['db'] ?? 'unknown');
} catch (PDOException $e) {
    http_response_code(500);
    echo 'PDO error: ' . $e->getMessage();
}

// also test mysqli using root config.php
if (file_exists(__DIR__ . '/config.php')) {
    include __DIR__ . '/config.php';
    if (isset($conn) && $conn instanceof mysqli) {
        echo "\nMysqli connection OK.";
    } else {
        echo "\nMysqli connection not available or failed.";
    }
}
