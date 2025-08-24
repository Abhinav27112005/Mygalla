<?php
// Environment-based database configuration
$dbHost = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?? 'localhost';
$dbName = $_ENV['DB_NAME'] ?? getenv('DB_NAME') ?? 'your_database_name';
$dbUser = $_ENV['DB_USER'] ?? getenv('DB_USER') ?? 'root';
$dbPass = $_ENV['DB_PASS'] ?? getenv('DB_PASS') ?? '';

// For Heroku ClearDB (if using Heroku)
if (isset($_ENV['CLEARDB_DATABASE_URL'])) {
    $cleardb_url = parse_url($_ENV['CLEARDB_DATABASE_URL']);
    $dbHost = $cleardb_url["host"];
    $dbName = substr($cleardb_url["path"], 1);
    $dbUser = $cleardb_url["username"];
    $dbPass = $cleardb_url["password"];
}

// For Railway MySQL (if using Railway)
if (isset($_ENV['DATABASE_URL'])) {
    $database_url = parse_url($_ENV['DATABASE_URL']);
    if ($database_url['scheme'] === 'mysql') {
        $dbHost = $database_url['host'];
        $dbName = substr($database_url['path'], 1);
        $dbUser = $database_url['user'];
        $dbPass = $database_url['pass'];
    }
}

try {
    $dsn = "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4";
    $conn = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
