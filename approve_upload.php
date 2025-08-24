<?php
require "db.php";

// Create main products table if it doesn't exist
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

// Check if this is an AJAX request for progress
if (isset($_GET['action']) && $_GET['action'] === 'approve') {
    header('Content-Type: application/json');
    
    try {
        // Get valid records from temp table
        $validRecords = $conn->prepare("SELECT * FROM products_temp WHERE error_message IS NULL OR error_message = ''");
        $validRecords->execute();
        $records = $validRecords->fetchAll();
        
        $totalRecords = count($records);
        $processedCount = 0;
        $successCount = 0;
        $errorCount = 0;
        $errors = [];
        
        foreach ($records as $record) {
            try {
                // Check if SKU already exists in main products table
                $checkStmt = $conn->prepare("SELECT id FROM products WHERE sku = ?");
                $checkStmt->execute([$record['sku']]);
                
                if ($checkStmt->rowCount() > 0) {
                    $errors[] = "SKU '{$record['sku']}' already exists in database";
                    $errorCount++;
                } else {
                    // Insert the record
                    $insertStmt = $conn->prepare("INSERT INTO products (product_name, sku, price, quantity, category, description) VALUES (?, ?, ?, ?, ?, ?)");
                    $insertStmt->execute([
                        $record['product_name'],
                        $record['sku'],
                        $record['price'],
                        $record['quantity'],
                        $record['category'],
                        $record['description']
                    ]);
                    $successCount++;
                }
            } catch (PDOException $e) {
                $errors[] = "Error with SKU '{$record['sku']}': " . $e->getMessage();
                $errorCount++;
            }
            
            $processedCount++;
            
            // Send progress update
            $progress = round(($processedCount / $totalRecords) * 100);
            echo json_encode([
                'status' => 'progress',
                'progress' => $progress,
                'processed' => $processedCount,
                'total' => $totalRecords,
                'success' => $successCount,
                'errors' => $errorCount
            ]) . "\n";
            flush();
            
            // Small delay to show progress (remove in production if needed)
            usleep(50000); // 0.05 seconds
        }
        
        // Clear temp table
        $conn->exec("TRUNCATE TABLE products_temp");
        
        // Send final result
        echo json_encode([
            'status' => 'complete',
            'success' => $successCount,
            'errors' => $errorCount,
            'errorMessages' => $errors
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
    exit;
}

// Regular approval (fallback for non-AJAX)
try {
    // Move valid records from temp to main table, avoiding duplicates
    $stmt = $conn->prepare("INSERT IGNORE INTO products (product_name, sku, price, quantity, category, description)
                           SELECT product_name, sku, price, quantity, category, description 
                           FROM products_temp 
                           WHERE error_message IS NULL OR error_message = ''");
    $stmt->execute();
    $approvedCount = $stmt->rowCount();
    
    // Clear temp table
    $conn->exec("TRUNCATE TABLE products_temp");
    
    header("Location: approved.php?count=$approvedCount");
} catch (PDOException $e) {
    header("Location: uploadfailed.php?error=" . urlencode("Database error: " . $e->getMessage()));
}
exit;
