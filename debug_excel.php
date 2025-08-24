<?php
require "vendor/autoload.php";
require "db.php";

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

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

// Debug a specific Excel file
if (isset($_GET['debug']) && isset($_GET['file'])) {
    $fileName = $_GET['file'];
    
    if (!file_exists($fileName)) {
        echo "File not found: $fileName";
        exit;
    }
    
    try {
        echo "<h2>Debug Excel File: $fileName</h2>";
        
        $spreadsheetData = readSpreadsheetData($fileName);
        
        echo "<h3>Total Rows Found: " . count($spreadsheetData) . "</h3>";
        
        echo "<h3>First 10 rows:</h3>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>Row #</th><th>Column A</th><th>Column B</th><th>Column C</th><th>Column D</th><th>Column E</th><th>Column F</th></tr>";
        
        $count = 0;
        foreach ($spreadsheetData as $rowIndex => $rowData) {
            if ($count >= 10) break;
            
            echo "<tr>";
            echo "<td>$rowIndex</td>";
            for ($i = 0; $i < 6; $i++) {
                $value = $rowData[$i] ?? '';
                echo "<td>" . htmlspecialchars($value) . "</td>";
            }
            echo "</tr>";
            $count++;
        }
        echo "</table>";
        
        // Test validation on a few rows
        echo "<h3>Validation Test (First 5 data rows):</h3>";
        $validationCount = 0;
        
        foreach ($spreadsheetData as $rowIndex => $rowData) {
            // Skip header row
            if ($rowIndex == 1) continue;
            
            if ($validationCount >= 5) break;
            
            // Skip empty rows
            if (empty(array_filter($rowData, function($value) { return !empty(trim($value)); }))) {
                continue;
            }
            
            // Extract data
            $productName = trim($rowData[0] ?? '');
            $sku         = trim($rowData[1] ?? '');
            $price       = trim($rowData[2] ?? '');
            $quantity    = trim($rowData[3] ?? '');
            $category    = trim($rowData[4] ?? '');
            $description = trim($rowData[5] ?? '');
            
            echo "<div style='border: 1px solid #ccc; margin: 10px; padding: 10px;'>";
            echo "<h4>Row $rowIndex:</h4>";
            echo "<p><strong>Product Name:</strong> '$productName' " . (empty($productName) ? "<span style='color: red;'>❌ EMPTY</span>" : "<span style='color: green;'>✅</span>") . "</p>";
            echo "<p><strong>SKU:</strong> '$sku' " . (empty($sku) ? "<span style='color: red;'>❌ EMPTY</span>" : (strlen($sku) < 2 ? "<span style='color: red;'>❌ TOO SHORT</span>" : "<span style='color: green;'>✅</span>")) . "</p>";
            echo "<p><strong>Price:</strong> '$price' " . (!is_numeric($price) || $price <= 0 ? "<span style='color: red;'>❌ INVALID</span>" : "<span style='color: green;'>✅</span>") . "</p>";
            echo "<p><strong>Quantity:</strong> '$quantity' " . (!is_numeric($quantity) || $quantity < 0 ? "<span style='color: red;'>❌ INVALID</span>" : "<span style='color: green;'>✅</span>") . "</p>";
            echo "<p><strong>Category:</strong> '$category'</p>";
            echo "<p><strong>Description:</strong> '$description'</p>";
            echo "</div>";
            
            $validationCount++;
        }
        
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
    
    exit;
}

echo "<h2>Excel File Debugger</h2>";
echo "<p>To debug an Excel file, use: <code>debug_excel.php?debug=1&file=path_to_file.xlsx</code></p>";
echo "<p>Example: <a href='debug_excel.php?debug=1&file=sample_product_upload_with_errors.xlsx'>Debug sample file</a></p>";
?>
