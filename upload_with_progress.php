<?php
require "vendor/autoload.php";
require "db.php";

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

// Check if this is an AJAX request for progress
if (isset($_GET['action']) && $_GET['action'] === 'upload') {
    header('Content-Type: application/json');
    
    if (!isset($_FILES['uploadedFile']) || $_FILES['uploadedFile']['error'] !== 0) {
        echo json_encode(['status' => 'error', 'message' => 'No file uploaded or upload error']);
        exit;
    }
    
    $originalFileName = $_FILES['uploadedFile']['name'];
    $fileName = $_FILES['uploadedFile']['tmp_name'];
    
    // File validation
    $allowedExtensions = ['csv', 'xls', 'xlsx'];
    $fileExtension = strtolower(pathinfo($originalFileName, PATHINFO_EXTENSION));
    
    if (!in_array($fileExtension, $allowedExtensions)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid file type. Only CSV, XLS, and XLSX files are allowed.']);
        exit;
    }
    
    if ($_FILES['uploadedFile']['size'] > 10 * 1024 * 1024) {
        echo json_encode(['status' => 'error', 'message' => 'File too large. Maximum size is 10MB.']);
        exit;
    }
    
    try {
        // Create tables if they don't exist
        $conn->exec("CREATE TABLE IF NOT EXISTS products_temp (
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
        
        // Add row_number column if it doesn't exist
        try {
            $conn->exec("ALTER TABLE products_temp ADD COLUMN row_number INT");
        } catch (PDOException $e) {
            // Column already exists
        }
        
        // Read spreadsheet data
        echo json_encode(['status' => 'reading', 'message' => 'Reading spreadsheet...']) . "\n";
        flush();
        
        $spreadsheet = IOFactory::load($fileName);
        $worksheet = $spreadsheet->getActiveSheet();
        $data = [];
        
        $totalRows = $worksheet->getHighestRow();
        $currentRow = 0;
        
        foreach ($worksheet->getRowIterator() as $rowIndex => $row) {
            $rowData = [];
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);
            
            foreach ($cellIterator as $cell) {
                $value = $cell->getCalculatedValue();
                if (Date::isDateTime($cell)) {
                    $value = Date::excelToDateTimeObject($value)->format('Y-m-d');
                }
                $rowData[] = (string)$value;
            }
            
            $data[$rowIndex] = $rowData;
            $currentRow++;
            
            // Send reading progress every 100 rows
            if ($currentRow % 100 === 0) {
                $progress = round(($currentRow / $totalRows) * 50); // Reading is 50% of total
                echo json_encode([
                    'status' => 'reading',
                    'progress' => $progress,
                    'message' => "Reading row $currentRow of $totalRows..."
                ]) . "\n";
                flush();
            }
        }
        
        echo json_encode(['status' => 'processing', 'message' => 'Processing data...']) . "\n";
        flush();
        
        // Clear temp table
        $conn->exec("TRUNCATE TABLE products_temp");
        
        $successCount = 0;
        $failCount = 0;
        $skippedRows = 0;
        $processedRows = 0;
        $totalDataRows = count($data) - 1; // Exclude header
        
        foreach ($data as $rowIndex => $rowData) {
            // First row is header
            if ($rowIndex == 1) {
                continue;
            }
            
            // Skip completely empty rows
            if (empty(array_filter($rowData, function($value) { return !empty(trim($value)); }))) {
                $skippedRows++;
                continue;
            }
            
            // Ensure we have at least 6 columns
            while (count($rowData) < 6) {
                $rowData[] = '';
            }
            
            // Extract and clean data
            $productName = trim($rowData[0] ?? '');
            $sku = trim($rowData[1] ?? '');
            $price = preg_replace('/[^0-9.-]/', '', trim($rowData[2] ?? ''));
            $quantity = preg_replace('/[^0-9-]/', '', trim($rowData[3] ?? ''));
            $category = trim($rowData[4] ?? '');
            $description = trim($rowData[5] ?? '');
            
            $errors = [];
            
            // Validation
            if (empty($productName)) {
                $errors[] = "Product name is required";
            }
            if (empty($sku)) {
                $errors[] = "SKU is required";
            } elseif (strlen($sku) < 2) {
                $errors[] = "SKU must be at least 2 characters";
            }
            if (empty($price) || !is_numeric($price) || floatval($price) <= 0) {
                $errors[] = "Price must be a positive number";
            }
            if (empty($quantity) || !is_numeric($quantity) || intval($quantity) < 0) {
                $errors[] = "Quantity must be a non-negative number";
            }
            
            // Check for duplicate SKU
            if (!empty($sku)) {
                try {
                    $checkStmt = $conn->prepare("SELECT id FROM products_temp WHERE sku = ?");
                    $checkStmt->execute([$sku]);
                    if ($checkStmt->rowCount() > 0) {
                        $errors[] = "Duplicate SKU in this upload";
                    }
                } catch (PDOException $e) {
                    // Continue processing
                }
            }
            
            $errorMessage = !empty($errors) ? implode(", ", $errors) : null;
            
            try {
                $stmt = $conn->prepare("INSERT INTO products_temp 
                    (product_name, sku, price, quantity, category, description, error_message, row_number) 
                    VALUES (?,?,?,?,?,?,?,?)");
                
                $stmt->execute([
                    $productName, 
                    $sku, 
                    floatval($price) ?: 0, 
                    intval($quantity) ?: 0, 
                    $category, 
                    $description, 
                    $errorMessage,
                    $rowIndex
                ]);
                
                if (empty($errors)) {
                    $successCount++;
                } else {
                    $failCount++;
                }
                
            } catch (PDOException $e) {
                $failCount++;
                try {
                    $stmt = $conn->prepare("INSERT INTO products_temp 
                        (product_name, sku, price, quantity, category, description, error_message, row_number) 
                        VALUES (?,?,?,?,?,?,?,?)");
                    $stmt->execute([
                        $productName, 
                        $sku ?: "ERROR_ROW_$rowIndex", 
                        0, 
                        0, 
                        $category, 
                        $description, 
                        "Database error: " . $e->getMessage(),
                        $rowIndex
                    ]);
                } catch (PDOException $e2) {
                    // Skip this row
                }
            }
            
            $processedRows++;
            
            // Send progress update
            $progress = round(($processedRows / $totalDataRows) * 100);
            echo json_encode([
                'status' => 'progress',
                'progress' => $progress,
                'processed' => $processedRows,
                'total' => $totalDataRows,
                'success' => $successCount,
                'errors' => $failCount
            ]) . "\n";
            flush();
            
            // Small delay to show progress (remove in production if needed)
            usleep(25000); // 0.025 seconds
        }
        
        // Send final result
        echo json_encode([
            'status' => 'complete',
            'success' => $successCount,
            'errors' => $failCount,
            'skipped' => $skippedRows,
            'total' => $successCount + $failCount
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Error processing file: ' . $e->getMessage()
        ]);
    }
    exit;
}

// If not AJAX, redirect to regular upload
header("Location: upload.php");
exit;
