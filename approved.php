<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Approved</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card border-success">
                    <div class="card-header bg-success text-white">
                        <h4><i class="fas fa-check-circle"></i> Products Approved Successfully!</h4>
                    </div>
                    <div class="card-body text-center">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                        <h3 class="text-success mt-3"><?php echo $_GET['count'] ?? 0; ?> Products</h3>
                        <p class="lead">have been successfully added to the main products database.</p>
                        
                        <div class="mt-4">
                            <a href="index.html" class="btn btn-primary">
                                <i class="fas fa-upload"></i> Upload More Products
                            </a>
                            <a href="view_products.php" class="btn btn-success">
                                <i class="fas fa-list"></i> View All Products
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
