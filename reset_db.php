<?php
require "db.php";

echo "Resetting database tables...\n";

// Drop and recreate products_temp table with correct structure
$conn->exec("DROP TABLE IF EXISTS products_temp");
$conn->exec("CREATE TABLE products_temp (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(255) NOT NULL,
    sku VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    category VARCHAR(100),
    description TEXT,
    error_message TEXT,
    row_number INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Ensure products table exists
$conn->exec("CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(255) NOT NULL,
    sku VARCHAR(100) NOT NULL UNIQUE,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    category VARCHAR(100),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

echo "Database tables reset successfully!\n";
echo "You can now upload files without column errors.\n";
?>