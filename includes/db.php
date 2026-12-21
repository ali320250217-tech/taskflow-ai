<?php
// Update these values to match your local MySQL installation.
$DB_HOST = 'localhost';
$DB_NAME = 'taskflow_ai';
$DB_USER = 'root';
$DB_PASS = '';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
         PDO::ATTR_EMULATE_PREPARES => false]
    );
} catch (PDOException $e) {
    http_response_code(500);
    if (str_contains($e->getMessage(), 'Unknown database')) {
        exit('Database not found. Import database/schema.sql first.');
    }
    exit('Database connection failed. Check includes/db.php settings.');
}

// Each browser session gets its own private workspace (no registration required).
$workspaceId = hash('sha256', session_id());
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
