<?php
require "vendor/autoload.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Create new spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set headers
$sheet->setCellValue('A1', 'Product Name');
$sheet->setCellValue('B1', 'SKU');
$sheet->setCellValue('C1', 'Price');
$sheet->setCellValue('D1', 'Quantity');
$sheet->setCellValue('E1', 'Category');
$sheet->setCellValue('F1', 'Description');

// Sample data with some errors
$data = [
    ['Gaming Laptop', 'GL001', 999.99, 50, 'Electronics', 'High-performance gaming laptop'],
    ['', 'EMPTY001', 15.99, 50, 'Electronics', 'Missing product name'], // Error: empty product name
    ['Invalid Price Product', 'IP002', 'not_a_number', 25, 'Electronics', 'Price is not numeric'], // Error: invalid price
    ['Negative Quantity', 'NQ003', 19.99, -5, 'Electronics', 'Negative quantity'], // Error: negative quantity
    ['Short SKU', 'X', 39.99, 10, 'Electronics', 'SKU too short'], // Error: SKU too short
    ['Wireless Mouse', 'WM002', 25.99, 200, 'Electronics', 'Ergonomic wireless mouse'],
    ['Office Chair', 'OC003', 149.50, 75, 'Furniture', 'Comfortable office chair'],
    ['Duplicate SKU', 'DUP001', 49.99, 20, 'Electronics', 'First instance'],
    ['Duplicate SKU Again', 'DUP001', 59.99, 30, 'Electronics', 'Duplicate SKU error'], // Error: duplicate SKU
    ['', '', '', '', '', ''], // Empty row - should be skipped
    ['Programming Book', 'PB004', 39.99, 30, 'Books', 'Learn programming fundamentals'],
    ['Zero Price', 'ZP004', 0, 15, 'Electronics', 'Price is zero'], // Error: zero price
    ['Missing Quantity', 'MQ005', 25.99, '', 'Electronics', 'Quantity is empty'], // Error: empty quantity
    ['Valid Product', 'VP006', 199.99, 75, 'Books', 'Another valid product']
];

// Add data to spreadsheet
$row = 2;
foreach ($data as $rowData) {
    $col = 'A';
    foreach ($rowData as $value) {
        $sheet->setCellValue($col . $row, $value);
        $col++;
    }
    $row++;
}

// Auto-size columns
foreach (range('A', 'F') as $columnID) {
    $sheet->getColumnDimension($columnID)->setAutoSize(true);
}

// Save as Excel file
$writer = new Xlsx($spreadsheet);
$writer->save('sample_product_upload_with_errors.xlsx');

echo "Sample Excel file created: sample_product_upload_with_errors.xlsx\n";
echo "This file contains various validation errors for testing purposes.\n";
?>
