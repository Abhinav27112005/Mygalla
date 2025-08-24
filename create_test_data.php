<?php
require "db.php";

echo "Creating test upload data...\n\n";

try {
    // Clear existing temp data
    $conn->exec("TRUNCATE TABLE products_temp");

    // Insert some test data
    $testData = [
        ['Test Product 1', 'TEST001', 19.99, 10, 'Electronics', 'Test description 1', null, 2],
        ['Test Product 2', 'TEST002', 29.99, 20, 'Electronics', 'Test description 2', null, 3],
        ['Invalid Product', '', 0, -5, 'Electronics', 'Invalid product', 'SKU is required, Price must be a positive number, Quantity must be a non-negative number', 4],
        ['Test Product 3', 'TEST003', 39.99, 30, 'Home', 'Test description 3', null, 5],
    ];

    $stmt = $conn->prepare("INSERT INTO products_temp (product_name, sku, price, quantity, category, description, error_message, row_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    foreach ($testData as $data) {
        $stmt->execute($data);
    }

    echo "✓ Created " . count($testData) . " test records in products_temp\n";
    echo "📊 Now you can test 'View Last Upload' functionality\n";
    echo "📊 Test data includes valid and invalid records\n\n";

    // Show what was created
    $stmt = $conn->query("SELECT * FROM products_temp ORDER BY id");
    $records = $stmt->fetchAll();

    foreach ($records as $record) {
        echo "Row {$record['row_number']}: {$record['product_name']} ({$record['sku']}) - ";
        echo empty($record['error_message']) ? "✓ Valid" : "❌ " . $record['error_message'];
        echo "\n";
    }

    echo "\n🌐 Now you can:\n";
    echo "1. Open viewupload.php to see the upload summary\n";
    echo "2. Test the approval process\n";
    echo "3. Test the progress loaders\n";
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
