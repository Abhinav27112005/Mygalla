<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Failed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card border-danger">
                    <div class="card-header bg-danger text-white">
                        <h4><i class="fas fa-exclamation-triangle"></i> Upload Failed</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-danger">
                            <i class="fas fa-times-circle"></i>
                            <strong>Error:</strong>
                            <?php echo htmlspecialchars($_GET['error'] ?? 'Unknown error occurred'); ?>
                        </div>

                        <h5>Common Issues and Solutions:</h5>
                        <ul>
                            <li><strong>No file uploaded:</strong> Please select a CSV file before clicking upload</li>
                            <li><strong>File could not be opened:</strong> Make sure the file is a valid CSV format</li>
                            <li><strong>File too large:</strong> Check your file size (max 10MB)</li>
                            <li><strong>Invalid format:</strong> Only CSV files are accepted</li>
                        </ul>

                        <h6>Expected CSV Format:</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Product Name</th>
                                        <th>SKU</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Category</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Sample Product</td>
                                        <td>SKU001</td>
                                        <td>29.99</td>
                                        <td>100</td>
                                        <td>Electronics</td>
                                        <td>Product description</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            <a href="index.html" class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i> Try Again
                            </a>
                            <a href="sample.csv" class="btn btn-secondary" download>
                                <i class="fas fa-download"></i> Download Sample CSV
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>