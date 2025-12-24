# Database Setup Guide

## Error: "No connection could be made because the target machine actively refused it"

This means MySQL is not running. Follow these steps:

## Solution 1: Using XAMPP

1. **Start XAMPP Control Panel**
   - Open XAMPP Control Panel
   - Click "Start" button next to **MySQL**
   - Wait for it to show "Running" status

2. **Verify MySQL is Running**
   - MySQL should show port 3306
   - If port is different, update `config/config.php`

3. **Import Database**
   - Click "Admin" button next to MySQL (opens phpMyAdmin)
   - Click "New" to create database
   - Name it: `driving_experience_db`
   - Click "Import" tab
   - Choose file: `database.sql`
   - Click "Go"

## Solution 2: Using WAMP

1. **Start WAMP**
   - Click WAMP icon in system tray
   - Click "Start All Services"
   - Wait for icon to turn green

2. **Import Database**
   - Left-click WAMP icon
   - Select "phpMyAdmin"
   - Follow steps 3-6 from XAMPP solution above

## Solution 3: Using MySQL Command Line

If you have MySQL installed separately:

1. **Start MySQL Service (Windows)**
   ```cmd
   net start MySQL
   ```
   Or search for "Services" → Find "MySQL" → Right-click → Start

2. **Import Database**
   ```cmd
   cd "c:\Users\DELL\Downloads\pw system\task_backend\Backend_project"
   mysql -u root -p < database.sql
   ```
   Enter password when prompted (usually empty for local dev)

## Solution 4: Check MySQL Port

If MySQL is running but still getting error:

1. **Find MySQL Port**
   - Open XAMPP/WAMP control panel
   - Check what port MySQL is using (default: 3306)

2. **Update config.php if needed**
   - Open `config/config.php`
   - Change:
   ```php
   define('DB_HOST', 'localhost:3307'); // if using port 3307
   ```

## Verify Connection

After starting MySQL, test the connection:

1. Open browser
2. Navigate to: `http://localhost/Backend_project/`
3. You should see the home page without errors

## Common Issues

### Issue: Port 3306 already in use
- Another MySQL instance is running
- Change XAMPP MySQL port to 3307
- Update `config/config.php` accordingly

### Issue: MySQL won't start
- Port conflict (check if another app uses 3306)
- Previous MySQL instance crashed
- Restart computer and try again

### Issue: Access denied for user 'root'
- Update `config/config.php`:
  ```php
  define('DB_PASS', 'your_password_here');
  ```

## Quick Test

After fixing, run this to verify:

```cmd
php -r "new PDO('mysql:host=localhost', 'root', '');"
```

If no error appears, MySQL is accessible!
