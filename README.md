# Product Upload System Documentation

## Overview
This is a robust PHP product upload system that supports CSV and Excel files with real-time progress tracking for both file upload and database approval processes.

## Features
- File upload with real-time progress (CSV, XLS, XLSX)
- Database approval with real-time progress  
- Duplicate SKU detection and handling
- Error validation and reporting
- Failed records download as CSV
- Large file support (1000+ rows)
- Beautiful Bootstrap UI with progress bars

## Folder Structure

### Main Files
- `index.html` - Main upload form with AJAX progress
- `upload.php` - Standard upload (fallback)
- `upload_with_progress.php` - AJAX upload with real-time progress
- `viewupload.php` - Upload summary with AJAX approval
- `approve_upload.php` - Database approval with real-time progress
- `approved.php` - Success page after approval
- `db.php` - Database connection (PDO)

### Utility Files
- `download_failed.php` - Export failed records as CSV
- `download.php` - Export all products as CSV
- `view_products.php` - View all approved products
- `clear_temp.php` - Clear temporary upload data
- `reset_db.php` - Reset database tables (for development)

### Test Files
- `sample.csv` - Sample CSV format
- `sample_large.csv` - Large CSV for testing
- `sample_with_errors.csv` - CSV with validation errors
- `sample_product_upload_with_errors.xlsx` - Excel with errors
- `test_progress.html` - Test progress functionality

### Dependencies
- `composer.json` - Composer dependencies
- `vendor/` - Composer packages (PHPSpreadsheet)

## How Progress System Works

### Upload Progress (index.html → upload_with_progress.php)
1. User selects file in `index.html`
2. JavaScript prevents form submission and uses AJAX
3. File sent to `upload_with_progress.php?action=upload`
4. PHP streams JSON progress updates as each row is processed
5. Progress bar updates in real-time
6. On completion, redirects to `viewupload.php`

### Approval Progress (viewupload.php → approve_upload.php)
1. User clicks "Approve & Save" button in `viewupload.php`
2. JavaScript opens modal with progress bar
3. AJAX call to `approve_upload.php?action=approve`
4. PHP streams JSON progress updates as each record is saved
5. Progress bar updates in real-time
6. Shows final results with error details if any

## Database Tables

### products_temp
- Temporary storage during upload
- Includes validation errors
- Row numbers for error tracking

### products  
- Final approved products
- SKU must be unique (enforced by database)
- Automatically created if not exists

## Error Handling

### Upload Errors
- File type validation (CSV/XLS/XLSX only)
- File size limit (10MB)
- Required field validation
- Duplicate SKU detection within upload
- Numeric field validation

### Approval Errors  
- Duplicate SKU check against existing products
- Database constraint violations
- Connection errors

## Progress Updates

Both upload and approval send JSON progress in this format:
```json
{
  "status": "progress",
  "progress": 75,
  "processed": 75,
  "total": 100,
  "success": 70,
  "errors": 5
}
```

Final result:
```json
{
  "status": "complete",
  "success": 95,
  "errors": 5,
  "errorMessages": ["SKU 'ABC123' already exists"]
}
```

## UI Features
- Bootstrap 5 styling
- FontAwesome icons
- Real-time progress bars
- Modal dialogs for approval
- Responsive design
- File type validation
- Error highlighting

## Testing
Use `test_progress.html` to test the progress system without uploading actual files.

## Configuration
- Database settings in `db.php`
- File size limits in upload files
- Progress update frequency (usleep values)
- Validation rules in processing functions
