<?php
require "db.php";

// Get all failed records from temp table
$stmt = $conn->prepare("SELECT * FROM products_temp WHERE error_message IS NOT NULL AND error_message != '' ORDER BY row_number");
$stmt->execute();
$failedRecords = $stmt->fetchAll();

if (empty($failedRecords)) {
    header("Location: viewupload.php?error=No failed records found");
    exit;
}

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="failed_records_' . date('Y-m-d_H-i-s') . '.csv"');
header('Cache-Control: no-cache, must-revalidate');

// Open output stream
$output = fopen('php://output', 'w');

// Write CSV header
fputcsv($output, [
    'Row Number',
    'Product Name',
    'SKU', 
    'Price',
    'Quantity',
    'Category',
    'Description',
    'Error Message'
]);

// Write failed records
foreach ($failedRecords as $record) {
    fputcsv($output, [
        $record['row_number'],
        $record['product_name'],
        $record['sku'],
        $record['price'],
        $record['quantity'],
        $record['category'],
        $record['description'],
        $record['error_message']
    ]);
}

fclose($output);
exit;
?>
