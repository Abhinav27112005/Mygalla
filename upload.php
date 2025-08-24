<?php
require "vendor/autoload.php";
require "db.php";

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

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

// Add row_number column if it doesn't exist (for existing databases)
try {
    $conn->exec("ALTER TABLE products_temp ADD COLUMN row_number INT");
} catch (PDOException $e) {
    // Column already exists, continue
}

// Function to check if file is allowed
function isAllowedFileType($filename) {
    $allowedExtensions = ['csv', 'xls', 'xlsx'];
    $fileExtension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($fileExtension, $allowedExtensions);
}

// Function to read Excel/CSV file using PhpSpreadsheet
function readSpreadsheetData($filePath) {
    try {
        $spreadsheet = IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();
        $data = [];
        
        foreach ($worksheet->getRowIterator() as $rowIndex => $row) {
            $rowData = [];
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);
            
            foreach ($cellIterator as $cell) {
                $value = $cell->getCalculatedValue();
                
                // Handle date values
                if (Date::isDateTime($cell)) {
                    $value = Date::excelToDateTimeObject($value)->format('Y-m-d');
                }
                
                $rowData[] = (string)$value;
            }
            
            $data[$rowIndex] = $rowData;
        }
        
        return $data;
    } catch (Exception $e) {
        throw new Exception("Could not read spreadsheet: " . $e->getMessage());
    }
}

if (isset($_FILES['uploadedFile']) && $_FILES['uploadedFile']['error'] == 0) {
    $originalFileName = $_FILES['uploadedFile']['name'];
    $fileName = $_FILES['uploadedFile']['tmp_name'];
    
    // Check file type
    if (!isAllowedFileType($originalFileName)) {
        header("Location: uploadfailed.php?error=" . urlencode("Invalid file type. Only CSV, XLS, and XLSX files are allowed."));
        exit;
    }
    
    // Check file size (10MB limit)
    if ($_FILES['uploadedFile']['size'] > 10 * 1024 * 1024) {
        header("Location: uploadfailed.php?error=" . urlencode("File too large. Maximum size is 10MB."));
        exit;
    }
    
    try {
        // Read spreadsheet data using PhpSpreadsheet
        $spreadsheetData = readSpreadsheetData($fileName);
        
        // Clear temp table before each upload
        $conn->exec("TRUNCATE TABLE products_temp");
        
        $successCount = 0;
        $failCount = 0;
        $skippedRows = 0;
        $headerRow = null;
        
        foreach ($spreadsheetData as $rowIndex => $rowData) {
            // First row is header
            if ($rowIndex == 1) {
                $headerRow = $rowData;
                continue;
            }
            
            // Skip completely empty rows
            if (empty(array_filter($rowData, function($value) { return !empty(trim($value)); }))) {
                $skippedRows++;
                continue;
            }
            
            // Ensure we have at least 4 columns for required data
            while (count($rowData) < 6) {
                $rowData[] = '';
            }
            
            // Extract data safely and clean it
            $productName = trim($rowData[0] ?? '');
            $sku         = trim($rowData[1] ?? '');
            $price       = trim($rowData[2] ?? '');
            $quantity    = trim($rowData[3] ?? '');
            $category    = trim($rowData[4] ?? '');
            $description = trim($rowData[5] ?? '');
            
            // Clean price and quantity (preserve negative signs for proper validation)
            $price = preg_replace('/[^0-9.-]/', '', $price);
            $quantity = preg_replace('/[^0-9-]/', '', $quantity);
            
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
            
            // Check for duplicate SKU in this batch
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
                // Handle database errors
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
                    // Skip this row if we can't insert it at all
                }
            }
        }
        
        // Redirect to summary page
        header("Location: viewupload.php?success=$successCount&fail=$failCount&skipped=$skippedRows&total=" . ($successCount + $failCount));
        exit;
        
    } catch (Exception $e) {
        header("Location: uploadfailed.php?error=" . urlencode("Error reading file: " . $e->getMessage()));
        exit;
    }
} else {
    header("Location: uploadfailed.php?error=No file uploaded or upload error occurred");
    exit;
}
?>