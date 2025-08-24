<?php
require "db.php";

// Get all records from temp table
$stmt = $conn->query("SELECT * FROM products_temp ORDER BY id");
$records = $stmt->fetchAll();

// Calculate counts from actual data if not provided via GET
$successCount = $_GET['success'] ?? 0;
$failCount = $_GET['fail'] ?? 0;
$skippedRows = $_GET['skipped'] ?? 0;
$totalRows = $_GET['total'] ?? 0;

// If no GET parameters provided, calculate from database records
if ($successCount == 0 && $failCount == 0 && $totalRows == 0 && !empty($records)) {
    foreach ($records as $record) {
        if (empty($record['error_message'])) {
            $successCount++;
        } else {
            $failCount++;
        }
    }
    $totalRows = count($records);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Summary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <h2><i class="fas fa-file-upload"></i> Upload Summary</h2>
                
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card border-success">
                            <div class="card-body text-center">
                                <i class="fas fa-check-circle text-success" style="font-size: 2.5rem;"></i>
                                <h3 class="text-success"><?php echo $successCount; ?></h3>
                                <p class="text-success">Successful Records</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-danger">
                            <div class="card-body text-center">
                                <i class="fas fa-times-circle text-danger" style="font-size: 2.5rem;"></i>
                                <h3 class="text-danger"><?php echo $failCount; ?></h3>
                                <p class="text-danger">Failed Records</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-warning">
                            <div class="card-body text-center">
                                <i class="fas fa-exclamation-triangle text-warning" style="font-size: 2.5rem;"></i>
                                <h3 class="text-warning"><?php echo $skippedRows; ?></h3>
                                <p class="text-warning">Skipped Rows</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-info">
                            <div class="card-body text-center">
                                <i class="fas fa-file-alt text-info" style="font-size: 2.5rem;"></i>
                                <h3 class="text-info"><?php echo $totalRows; ?></h3>
                                <p class="text-info">Total Processed</p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!empty($records)): ?>
                    <div class="card">
                        <div class="card-header">
                            <h5>Uploaded Data Preview</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Status</th>
                                            <th>Row #</th>
                                            <th>Product Name</th>
                                            <th>SKU</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Category</th>
                                            <th>Description</th>
                                            <th>Error Message</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($records as $record): ?>
                                            <tr class="<?php echo empty($record['error_message']) ? 'table-success' : 'table-danger'; ?>">
                                                <td>
                                                    <?php if (empty($record['error_message'])): ?>
                                                        <i class="fas fa-check text-success"></i>
                                                    <?php else: ?>
                                                        <i class="fas fa-times text-danger"></i>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($record['row_number'] ?? 'N/A'); ?></td>
                                                <td><?php echo htmlspecialchars($record['product_name']); ?></td>
                                                <td><?php echo htmlspecialchars($record['sku']); ?></td>
                                                <td><?php echo htmlspecialchars($record['price']); ?></td>
                                                <td><?php echo htmlspecialchars($record['quantity']); ?></td>
                                                <td><?php echo htmlspecialchars($record['category']); ?></td>
                                                <td><?php echo htmlspecialchars(substr($record['description'], 0, 50)) . (strlen($record['description']) > 50 ? '...' : ''); ?></td>
                                                <td>
                                                    <?php if (!empty($record['error_message'])): ?>
                                                        <span class="text-danger"><?php echo htmlspecialchars($record['error_message']); ?></span>
                                                    <?php else: ?>
                                                        <span class="text-success">Valid</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card">
                        <div class="card-header">
                            <h5>No Upload Data Found</h5>
                        </div>
                        <div class="card-body text-center">
                            <i class="fas fa-info-circle text-info" style="font-size: 3rem;"></i>
                            <h5 class="mt-3">No Recent Upload Data</h5>
                            <p class="text-muted">There is no pending upload data to display. This could mean:</p>
                            <ul class="list-unstyled text-muted">
                                <li>• No files have been uploaded recently</li>
                                <li>• The last upload was already approved and processed</li>
                                <li>• The temporary data was cleared</li>
                            </ul>
                            <div class="mt-4">
                                <a href="index.html" class="btn btn-primary">
                                    <i class="fas fa-upload"></i> Upload New File
                                </a>
                                <a href="view_products.php" class="btn btn-secondary">
                                    <i class="fas fa-list"></i> View All Products
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="mt-3">
                    <a href="index.html" class="btn btn-primary">
                        <i class="fas fa-upload"></i> Upload Another File
                    </a>
                    <?php if ($successCount > 0 && !empty($records)): ?>
                        <button id="approveBtn" class="btn btn-success" onclick="startApproval()">
                            <i class="fas fa-check"></i> Approve & Save Valid Records
                        </button>
                    <?php endif; ?>
                    <?php if ($failCount > 0 && !empty($records)): ?>
                        <a href="download_failed.php" class="btn btn-danger">
                            <i class="fas fa-download"></i> Download Failed Records (CSV)
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($records)): ?>
                        <a href="clear_temp.php" class="btn btn-warning">
                            <i class="fas fa-trash"></i> Clear Temporary Data
                        </a>
                    <?php endif; ?>
                    <a href="view_products.php" class="btn btn-secondary">
                        <i class="fas fa-list"></i> View All Products
                    </a>
                </div>
                
                <!-- Approval Progress Modal -->
                <div class="modal fade" id="approvalModal" tabindex="-1" aria-labelledby="approvalModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="approvalModalLabel">
                                    <i class="fas fa-database"></i> Approving Records
                                </h5>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span id="approvalProgressText">Preparing approval...</span>
                                        <span id="approvalProgressPercent">0%</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" 
                                             role="progressbar" 
                                             id="approvalProgressBar" 
                                             style="width: 0%"></div>
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-muted" id="approvalProgressDetails">Starting approval process...</small>
                                    </div>
                                </div>
                                
                                <div id="approvalResults" style="display: none;">
                                    <div class="alert alert-success">
                                        <h6><i class="fas fa-check-circle"></i> Approval Complete!</h6>
                                        <div id="approvalSummary"></div>
                                    </div>
                                    <div id="approvalErrors" style="display: none;">
                                        <h6 class="text-danger"><i class="fas fa-exclamation-triangle"></i> Errors Encountered:</h6>
                                        <ul id="errorList" class="list-unstyled"></ul>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="closeModal" style="display: none;">Close</button>
                                <button type="button" class="btn btn-primary" id="continueBtn" style="display: none;" onclick="redirectToApproved()">Continue</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let approvalSuccessCount = 0;
        
        function redirectToApproved() {
            window.location.href = `approved.php?count=${approvalSuccessCount}`;
        }
        
        function startApproval() {
            // Show the modal
            const approvalModal = new bootstrap.Modal(document.getElementById('approvalModal'));
            approvalModal.show();
            
            // Disable the approve button
            document.getElementById('approveBtn').disabled = true;
            
            // Start the approval process
            fetch('approve_upload.php?action=approve', {
                method: 'GET'
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.body.getReader();
            })
            .then(reader => {
                const decoder = new TextDecoder();
                let buffer = '';
                
                function processText({done, value}) {
                    if (done) {
                        // Process any remaining buffer
                        if (buffer.trim()) {
                            try {
                                const data = JSON.parse(buffer);
                                handleApprovalUpdate(data);
                            } catch (e) {
                                console.error('Error parsing final JSON:', e);
                            }
                        }
                        return;
                    }
                    
                    buffer += decoder.decode(value, {stream: true});
                    
                    // Split by newlines and process complete JSON objects
                    const lines = buffer.split('\n');
                    buffer = lines.pop(); // Keep incomplete line in buffer
                    
                    for (const line of lines) {
                        if (line.trim()) {
                            try {
                                const data = JSON.parse(line);
                                handleApprovalUpdate(data);
                            } catch (e) {
                                console.error('Error parsing JSON:', e, line);
                            }
                        }
                    }
                    
                    return reader.read().then(processText);
                }
                
                return reader.read().then(processText);
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('approvalProgressText').textContent = 'Error occurred during approval';
                document.getElementById('approvalProgressDetails').textContent = error.message;
                document.getElementById('approveBtn').disabled = false;
                document.getElementById('closeModal').style.display = 'block';
            });
        }
        
        function handleApprovalUpdate(data) {
            const progressBar = document.getElementById('approvalProgressBar');
            const progressText = document.getElementById('approvalProgressText');
            const progressPercent = document.getElementById('approvalProgressPercent');
            const progressDetails = document.getElementById('approvalProgressDetails');
            
            if (data.status === 'progress') {
                progressBar.style.width = data.progress + '%';
                progressPercent.textContent = data.progress + '%';
                progressText.textContent = 'Saving to database...';
                progressDetails.textContent = `Record ${data.processed} of ${data.total} - Success: ${data.success}, Errors: ${data.errors}`;
            } else if (data.status === 'complete') {
                progressBar.style.width = '100%';
                progressPercent.textContent = '100%';
                progressText.textContent = 'Approval Complete!';
                progressDetails.textContent = `All records processed - Success: ${data.success}, Errors: ${data.errors}`;
                
                // Store success count for redirect
                approvalSuccessCount = data.success;
                
                // Show results
                document.getElementById('approvalResults').style.display = 'block';
                document.getElementById('approvalSummary').innerHTML = 
                    `<strong>${data.success}</strong> records successfully saved to database.<br>` +
                    `<strong>${data.errors}</strong> records had errors and were skipped.`;
                
                // Show errors if any
                if (data.errorMessages && data.errorMessages.length > 0) {
                    document.getElementById('approvalErrors').style.display = 'block';
                    const errorList = document.getElementById('errorList');
                    errorList.innerHTML = '';
                    data.errorMessages.forEach(error => {
                        const li = document.createElement('li');
                        li.className = 'text-danger';
                        li.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + error;
                        errorList.appendChild(li);
                    });
                }
                
                // Show action buttons
                document.getElementById('closeModal').style.display = 'block';
                document.getElementById('continueBtn').style.display = 'block';
                
                // Re-enable approve button (in case user wants to close modal)
                document.getElementById('approveBtn').disabled = false;
                
            } else if (data.status === 'error') {
                progressText.textContent = 'Error occurred';
                progressDetails.textContent = data.message;
                document.getElementById('approveBtn').disabled = false;
                document.getElementById('closeModal').style.display = 'block';
            }
        }
    </script>
</body>
</html>
