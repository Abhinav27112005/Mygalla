<?php
require "db.php";

echo "Testing database connection and tables...\n\n";

try {
    // Test connection
    echo "✓ Database connection successful\n";

    // Check if products_temp table exists and has records
    $stmt = $conn->query("SELECT COUNT(*) as count FROM products_temp");
    $tempCount = $stmt->fetch()['count'];
    echo "📊 Records in products_temp: $tempCount\n";

    // Check if products table exists and has records
    $stmt = $conn->query("SELECT COUNT(*) as count FROM products");
    $prodCount = $stmt->fetch()['count'];
    echo "📊 Records in products: $prodCount\n";

    // Show table structure
    echo "\n📋 products_temp table structure:\n";
    $stmt = $conn->query("DESCRIBE products_temp");
    $cols = $stmt->fetchAll();
    foreach ($cols as $col) {
        echo "  - {$col['Field']} ({$col['Type']})\n";
    }

    echo "\n📋 products table structure:\n";
    $stmt = $conn->query("DESCRIBE products");
    $cols = $stmt->fetchAll();
    foreach ($cols as $col) {
        echo "  - {$col['Field']} ({$col['Type']})\n";
    }

    // Show recent records from products_temp if any
    if ($tempCount > 0) {
        echo "\n📄 Recent records in products_temp:\n";
        $stmt = $conn->query("SELECT * FROM products_temp ORDER BY id DESC LIMIT 5");
        $records = $stmt->fetchAll();
        foreach ($records as $record) {
            echo "  Row {$record['row_number']}: {$record['product_name']} ({$record['sku']}) - ";
            echo empty($record['error_message']) ? "✓ Valid" : "❌ " . $record['error_message'];
            echo "\n";
        }
    }
} catch (PDOException $e) {
    echo "❌ Database error: " . $e->getMessage() . "\n";
}
