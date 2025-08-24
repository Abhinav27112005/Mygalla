<?php 

function loadEnvFile($filePath):bool{
    if(!file_exists($filePath)){
        echo "env file not exists";
        return false;
    }
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach($lines as $line){
        if(strpos(trim($line), '#') === 0){
            continue;
        }
        $parts = explode('=', $line, 2);

        if(count($parts) == 2){
            $name = trim($parts[0]);
            $value = trim($parts[1]);
            //set the environment variable
            $_ENV[$name] = $value;
        }
    }
    return true;
}

if(!loadEnvFile(__DIR__ . '/.env')){
    die('.env file not found!');
}

$dbHost = $_ENV['DB_HOST'] ?? null;
$dbName = $_ENV['DB_NAME'] ?? null;
$dbUser = $_ENV['DB_USER'] ?? null;
// $dbPassword = '' ?? $_ENV['DB_PASSWORD'] ?? null;
$dbPassword = '';
$dbPort = $_ENV['DB_PORT'] ?? 3309;

if(!$dbHost || !$dbName || !$dbUser){
    die('Missing database credentials in .env file!');
}

try{
     $dsn = "mysql:host={$dbHost};port={$dbPort};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPassword, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}`");
    
    // Connect to specific database
    $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
    $conn = new PDO($dsn, $dbUser, $dbPassword, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    // echo "✅ MySQL database connected successfully!<br>";
    // echo "📊 Database: {$dbName}<br>";
}
catch(PDOException $e){
    die('❌ Database connection failed: ' . $e->getMessage());  
}
$shareconn=$conn;
?>