<?php
require "db.php";

// Get all products from main table
$stmt = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="all_products_' . date('Y-m-d_H-i-s') . '.csv"');
header('Cache-Control: no-cache, must-revalidate');

// Open output stream
$output = fopen('php://output', 'w');

// Write CSV header
fputcsv($output, [
    'ID',
    'Product Name',
    'SKU', 
    'Price',
    'Quantity',
    'Category',
    'Description',
    'Created At'
]);

// Write product records
foreach ($products as $product) {
    fputcsv($output, [
        $product['id'],
        $product['product_name'],
        $product['sku'],
        $product['price'],
        $product['quantity'],
        $product['category'],
        $product['description'],
        $product['created_at']
    ]);
}

fclose($output);
exit;
