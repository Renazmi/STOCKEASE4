# StockEase - Inventory Management System

A comprehensive inventory management system built with CodeIgniter 4.

## Features

- User authentication (Admin and User roles)
- Inventory management with cost price tracking
- Sales tracking and reporting
- Stock management
- Activity logging
- User management (Admin only)

## Requirements

- PHP 7.4 or higher
- MySQL 5.7+ or MariaDB 10.2+
- Apache/Nginx web server
- Composer (for dependencies)

## Installation

### Step 1: Clone/Download the Project

Extract the project to your web server directory:
- **XAMPP**: `C:\xampp\htdocs\JCNOV2-master`
- **WAMP**: `C:\wamp64\www\JCNOV2-master`
- **Linux**: `/var/www/html/JCNOV2-master`

### Step 2: Install Dependencies

Open terminal/command prompt in the project root and run:

```bash
composer install
```

### Step 3: Database Setup

1. Open phpMyAdmin (or your MySQL client)
2. Create a new database named `stockease`
3. Import the `database.sql` file:
   - Click on the `stockease` database
   - Go to "Import" tab
   - Choose file `database.sql`
   - Click "Go"

**Important**: The `database.sql` file is the **ONLY** database file you need. It contains:
- Complete database schema
- All required tables including `cost_price` column
- Default admin and user accounts

### Step 4: Configure Database Connection

Edit `app/Config/Database.php`:

```php
public array $default = [
    'hostname' => 'localhost',
    'username' => 'root',        // Your MySQL username
    'password' => '',            // Your MySQL password
    'database' => 'stockease',
    'DBDriver' => 'MySQLi',
    'port'     => 3306,
];
```

### Step 5: Configure Base URL

Edit `app/Config/App.php`:

```php
public string $baseURL = 'http://localhost:8080/';
```

Change `8080` to your web server port if different.

### Step 6: Set Permissions (Linux/Mac)

```bash
chmod -R 755 writable/
```

### Step 7: Start Your Web Server

- **XAMPP**: Start Apache and MySQL from XAMPP Control Panel
- **WAMP**: Start all services from WAMP menu
- **Linux**: Use `sudo service apache2 start` and `sudo service mysql start`

### Step 8: Access the Application

Open your browser and navigate to:
- `http://localhost:8080/` (or your configured port)

## Default Login Credentials

### Admin Account
- **Username**: `admin`
- **Password**: `admin123`

### User Account
- **Username**: `user`
- **Password**: `user123`

**Important**: Change these passwords after first login!

## Project Structure

```
JCNOV2-master/
├── app/
│   ├── Controllers/      # Application controllers
│   ├── Models/          # Database models
│   ├── Views/           # View templates
│   ├── Config/          # Configuration files
│   └── Database/
│       └── Migrations/   # Database migrations
├── database.sql         # MAIN DATABASE FILE (Import this!)
├── public/              # Public assets
└── writable/            # Logs, cache, uploads
```

## Database Information

### Main Database File
- **File**: `database.sql`
- **Database Name**: `stockease`
- **Description**: Complete database schema with all tables and columns

### Key Tables
- `users` - User accounts
- `inventory` - Product inventory (includes `cost_price` column)
- `sales` - Sales records
- `stock_additions` - Stock addition logs
- `activities` - Activity/audit log

### Automatic Column Management

The application automatically ensures the `cost_price` column exists in the inventory table. When adding items:
1. The system checks if `cost_price` column exists
2. Creates it automatically if missing
3. Then proceeds with the insert/update

This ensures the application works on any computer, even if the database was imported without the latest schema.

## Troubleshooting

### Error: "Unknown column 'cost_price' in 'field list'"
- **Solution**: Make sure you imported the latest `database.sql` file
- The application will automatically add the column on first use, but it's better to use the complete database.sql

### Error: "Database connection failed"
- Check `app/Config/Database.php` settings
- Ensure MySQL is running
- Verify database `stockease` exists

### Error: "404 Not Found"
- Check `app/Config/App.php` baseURL setting
- Ensure `.htaccess` file exists in `public/` directory
- Verify Apache mod_rewrite is enabled

### URLs not working on another computer
- All URLs are now relative and work on any domain/port
- Just update `app/Config/App.php` baseURL to match your server

## Testing on Another Computer

1. Copy the entire project folder
2. Import `database.sql` on the new computer
3. Update `app/Config/Database.php` with new database credentials
4. Update `app/Config/App.php` baseURL if needed
5. Run `composer install` if needed
6. That's it! The application should work immediately.

## Development

### Running Migrations (Optional)

If you prefer using migrations instead of importing SQL:

```bash
php spark migrate
```

### Creating New Migrations

```bash
php spark make:migration MigrationName
```

## Support

For issues or questions:
1. Check the logs in `writable/logs/`
2. Verify database connection settings
3. Ensure all required PHP extensions are installed

## License

This project is for educational/demonstration purposes.

