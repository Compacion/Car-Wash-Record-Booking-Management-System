# Installation Guide - Car Wash Management System

## Quick Start (5 minutes)

### Prerequisites
- PHP 7.4+ with MySQLi extension
- MySQL 5.7+
- Apache/Nginx with write permissions
- Web browser

### Step 1: Place Files
Extract all files to your web directory:
```
C:\xampp\htdocs\CarWashS\           (Windows XAMPP)
/var/www/html/CarWashS/             (Linux)
/Applications/XAMPP/htdocs/CarWashS/ (macOS)
```

### Step 2: Create Database
Open phpMyAdmin or MySQL CLI:

```sql
CREATE DATABASE car_wash_db;
```

### Step 3: Configure Connection
Edit `backend/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');        // Your MySQL password
define('DB_NAME', 'car_wash_db');
```

### Step 4: Initialize Database
Open in browser:
```
http://localhost/CarWashS/init-db.php
```

✓ You should see: "Database initialization completed successfully!"

### Step 5: Login
Go to: `http://localhost/CarWashS/frontend/index.php`

**Admin Login:**
- Email: `admin@carwash.local`
- Password: `admin123`

## Detailed Setup Instructions

### Windows (XAMPP)

1. **Start XAMPP**
   - Open XAMPP Control Panel
   - Start Apache and MySQL

2. **Copy Files**
   - Extract CarWashS folder to `C:\xampp\htdocs\`

3. **Create Database**
   - Open `http://localhost/phpmyadmin`
   - Click "New" in left panel
   - Enter database name: `car_wash_db`
   - Click "Create"

4. **Configure**
   - Edit `C:\xampp\htdocs\CarWashS\backend\config.php`
   - Update database credentials if needed

5. **Initialize**
   - Visit `http://localhost/CarWashS/init-db.php`
   - Verify success message

6. **Access**
   - Visit `http://localhost/CarWashS/frontend/index.php`
   - Login with admin credentials

### Linux (Apache)

1. **Install Requirements**
```bash
sudo apt-get update
sudo apt-get install apache2 mysql-server php php-mysql php-mysqli
```

2. **Enable mod_rewrite**
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

3. **Copy Files**
```bash
sudo cp -r CarWashS /var/www/html/
sudo chown -R www-data:www-data /var/www/html/CarWashS
```

4. **Create Database**
```bash
mysql -u root -p
CREATE DATABASE car_wash_db;
EXIT;
```

5. **Configure**
```bash
sudo nano /var/www/html/CarWashS/backend/config.php
```
Update database credentials

6. **Initialize**
```bash
curl http://localhost/CarWashS/init-db.php
```

7. **Set Permissions**
```bash
sudo chmod -R 755 /var/www/html/CarWashS
```

### macOS (XAMPP/MAMP)

1. **Install XAMPP**
   - Download from apachefriends.org
   - Extract to `/Applications/XAMPP`

2. **Start Services**
   - Open XAMPP Control Panel
   - Start Apache and MySQL

3. **Copy Files**
```bash
cp -r CarWashS /Applications/XAMPP/htdocs/
```

4. **Configure**
   - Edit `CarWashS/backend/config.php`
   - Update database credentials

5. **Create Database**
   - Open `http://localhost/phpmyadmin`
   - Create database `car_wash_db`

6. **Initialize**
   - Visit `http://localhost/CarWashS/init-db.php`

7. **Access**
   - Visit `http://localhost/CarWashS/frontend/index.php`

## Troubleshooting

### "Connection Failed" Error
1. Verify MySQL is running
2. Check database credentials in `config.php`
3. Ensure database exists
4. Check user has proper permissions

### "File not found" Error
1. Verify files are in correct directory
2. Check Apache document root
3. Test with `http://localhost/index.html`

### Login Not Working
1. Clear browser cache and cookies
2. Verify database initialized successfully
3. Check credentials (email/password format)
4. Verify sessions are enabled in PHP

### CSS/JS Not Loading
1. Check file paths in HTML
2. Verify Apache serving static files
3. Check browser console for errors
4. Clear browser cache (Ctrl+Shift+Del)

### Database Structure Issues
1. Re-run `init-db.php`
2. Drop existing tables and recreate
3. Check MySQL error logs
4. Verify PHP MySQLi extension is enabled

## Environment Variables (Optional)

Create `.env` file in root:
```
APP_ENV=development
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=
DB_NAME=car_wash_db
```

## Security Notes

⚠️ **Before Production:**

1. Change default credentials
2. Update password hashing (MD5 → bcrypt)
3. Enable SSL/HTTPS
4. Set strong database passwords
5. Restrict file permissions
6. Enable firewall rules
7. Regular backups

## Advanced Configuration

### Email Notifications (Future)
```php
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_USER', 'your-email@gmail.com');
define('MAIL_PASS', 'your-app-password');
```

### Payment Gateway (Future)
```php
define('STRIPE_KEY', 'sk_test_...');
define('STRIPE_PUBLISHABLE_KEY', 'pk_test_...');
```

## Database Backup

### Manual Backup
```bash
mysqldump -u root -p car_wash_db > backup.sql
```

### Restore from Backup
```bash
mysql -u root -p car_wash_db < backup.sql
```

## Support Resources

- **Documentation:** See README.md
- **MySQL Documentation:** https://dev.mysql.com/doc/
- **PHP Documentation:** https://www.php.net/docs.php
- **Apache Documentation:** https://httpd.apache.org/docs/

## Success Checklist

✓ PHP version 7.4+: `<?php phpversion(); ?>`
✓ MySQL running and accessible
✓ Database created (`car_wash_db`)
✓ Files in correct directory
✓ `config.php` credentials updated
✓ `init-db.php` ran successfully
✓ Login page accessible
✓ Can login with test credentials

## Next Steps

After installation:

1. **Customize Business Info**
   - Go to Settings
   - Update business name and contact

2. **Add Your Services**
   - Services page
   - Delete sample services (optional)
   - Add your actual services

3. **Import Customers** (if applicable)
   - Manually add or batch import

4. **Train Staff**
   - Show dashboard navigation
   - Explain appointment workflow
   - Review payment processing

5. **Schedule Backup**
   - Set up automated backups
   - Test restore procedures

---

**Estimated Setup Time:** 10-15 minutes  
**Support:** Check README.md for more information

Happy managing! 🚗
