# Quick Start Guide - Development & Testing

## 🚀 Fastest Way to Run (PHP Built-in Server)

### Step 1: Setup Environment
```bash
# Make sure .env file exists
cp .env.example .env

# Edit .env and set your database (if needed)
# For quick testing without database, you can skip this
```

### Step 2: Start PHP Server
```bash
# Navigate to project root
cd D:\Workspace\@LARAVEL\FullStackDeveloperStunnerTPPCorp

# Start PHP built-in server
php -S localhost:8000 -t public
```

### Step 3: Open Browser
- Open: `http://localhost:8000`
- You should see: "Welcome" page

**That's it!** The server will run until you press `Ctrl+C`

---

## 🖥️ Using XAMPP (Windows)

### Method 1: Direct Access (No Configuration)

1. **Start XAMPP:**
   - Open XAMPP Control Panel
   - Start Apache
   - Start MySQL (if using database)

2. **Access the app:**
   - If project is in: `D:\Workspace\@LARAVEL\FullStackDeveloperStunnerTPPCorp\`
   - Open browser: `http://localhost/FullStackDeveloperStunnerTPPCorp/public/`
   - Or if in htdocs: `http://localhost/FullStackDeveloperStunnerTPPCorp/public/`

### Method 2: Virtual Host (Recommended)

1. **Edit XAMPP vhosts:**
   - Open: `C:\xampp\apache\conf\extra\httpd-vhosts.conf`
   - Add:
   ```apache
   <VirtualHost *:80>
       ServerName exam.local
       DocumentRoot "D:/Workspace/@LARAVEL/FullStackDeveloperStunnerTPPCorp/public"
       <Directory "D:/Workspace/@LARAVEL/FullStackDeveloperStunnerTPPCorp/public">
           Options Indexes FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

2. **Edit hosts file:**
   - Open as Admin: `C:\Windows\System32\drivers\etc\hosts`
   - Add: `127.0.0.1    exam.local`

3. **Restart Apache** in XAMPP Control Panel

4. **Access:** `http://exam.local`

---

## ✅ Testing Checklist

### Basic Functionality Test

1. **Homepage loads:**
   - ✅ Visit: `http://localhost:8000` or your XAMPP URL
   - ✅ Should see: "Welcome" page with title

2. **Routing works:**
   - ✅ Visit: `http://localhost:8000/home`
   - ✅ Should see: Same welcome page

3. **404 handling:**
   - ✅ Visit: `http://localhost:8000/nonexistent`
   - ✅ Should see: "Page not found" or 404 error

4. **Assets load:**
   - ✅ Check browser console (F12) - no 404 errors for CSS/JS
   - ✅ Page should have styling

### Database Connection Test (if using database)

1. **Check database connection:**
   - Create a test controller or visit a page that uses database
   - Should not show connection errors

2. **Test in browser console:**
   - Open Developer Tools (F12)
   - Check Console tab for errors
   - Check Network tab for failed requests

---

## 🐛 Troubleshooting

### "Page not found" or 404
- ✅ Check `.htaccess` exists in `public/` folder
- ✅ Verify mod_rewrite is enabled (XAMPP)
- ✅ Check URL path is correct

### "Database connection failed"
- ✅ Check `.env` file has correct credentials
- ✅ Verify MySQL is running (XAMPP)
- ✅ Test connection in phpMyAdmin

### CSS/JS not loading
- ✅ Check browser console (F12)
- ✅ Verify `public/assets/` folder exists
- ✅ Check file paths in views

### PHP errors
- ✅ Check `APP_ENV=development` in `.env`
- ✅ Check PHP error logs
- ✅ Enable error display in `config/config.php`

---

## 📝 Development Tips

1. **Keep server running:**
   - PHP built-in server: Keep terminal open
   - XAMPP: Keep Control Panel open

2. **Watch for errors:**
   - Browser console (F12)
   - PHP error logs
   - Apache error logs (XAMPP)

3. **Hot reload:**
   - PHP files: Just refresh browser
   - CSS/JS: Hard refresh (Ctrl+F5)

4. **Database changes:**
   - Run migrations: `php database/migrate.php`
   - Or import SQL: Use phpMyAdmin

---

## 🎯 Quick Test Commands

```bash
# Test PHP syntax
php -l public/index.php

# Test database connection (if you create a test script)
php -r "require 'config/config.php'; require 'src/utils/Database.php'; echo 'DB OK';"

# Check PHP version
php -v

# List all routes (manual check)
# Visit: http://localhost:8000/home
```

---

## 📚 Next Steps

Once the app is running:
1. ✅ Verify homepage loads
2. ✅ Check browser console for errors
3. ✅ Test database connection (if needed)
4. ✅ Start building your exam features!

Happy coding! 🚀
