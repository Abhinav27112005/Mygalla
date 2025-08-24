# Product Upload System

## Deployment Requirements

### PHP Extensions Required:
- PDO
- PDO_MySQL
- mbstring
- zip
- xml
- gd (for image processing if needed)

### Composer Dependencies:
- phpoffice/phpspreadsheet

### Database:
- MySQL 5.7+ or MariaDB 10.2+

### Server Requirements:
- PHP 7.4+ (8.0+ recommended)
- Memory limit: 256MB+ (for large Excel files)
- Upload limit: 10MB+
- Execution time: 300+ seconds (for large file processing)

## Environment Variables Needed:
```env
DB_HOST=your_database_host
DB_NAME=your_database_name
DB_USER=your_database_user
DB_PASS=your_database_password
```

## Deployment Steps:

### For Railway/Render:
1. Push code to GitHub
2. Connect repository to hosting platform
3. Set environment variables
4. Deploy

### For Heroku:
1. Install Heroku CLI
2. Create app: `heroku create your-app-name`
3. Add ClearDB: `heroku addons:create cleardb:ignite`
4. Deploy: `git push heroku main`

### For Traditional Hosting:
1. Upload files via FTP
2. Run composer install
3. Import database schema
4. Update db.php with credentials

## Files Structure for Deployment:
```
/
├── public/ (web root)
│   ├── index.html
│   ├── *.php files
│   └── uploads/
├── vendor/ (composer dependencies)
├── composer.json
└── README.md
```
