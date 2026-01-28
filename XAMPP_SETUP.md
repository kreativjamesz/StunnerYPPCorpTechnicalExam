# XAMPP Setup Guide

Quick setup guide for running this project with XAMPP on Windows.

## Prerequisites
- XAMPP installed (PHP 7.4+)
- Apache and MySQL services running in XAMPP Control Panel

## Quick Setup (5 minutes)

### Step 1: Project Location
You can keep your project in its current location or move it to `C:\xampp\htdocs\`

### Step 2: Database Setup
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Click "New" to create a database
3. Name it: `stunneryppcorp_db`
4. Click "Create"
5. Import the SQL file:
   - Click on `stunneryppcorp_db` database
   - Go to "Import" tab
   - Choose file: `database/stunneryppcorp_db.sql`
   - Click "Go"

### Step 3: Configure Environment
1. Open `.env` file in the project root
2. Update database settings:
   ```env
   DB_HOST=localhost
   DB_NAME=stunneryppcorp_db
   DB_USER=root
   DB_PASS=          # Leave empty if XAMPP MySQL has no password
   ```

### Step 4: Enable mod_rewrite
1. Open: `C:\xampp\apache\conf\httpd.conf`
2. Find this line (around line 166):
   ```apache
   #LoadModule rewrite_module modules/mod_rewrite.so
   ```
3. Remove the `#` to uncomment:
   ```apache
   LoadModule rewrite_module modules/mod_rewrite.so
   ```
4. Save the file
5. Restart Apache in XAMPP Control Panel

### Step 5: Access the Application

#### Option A: Direct Access (Easiest)
If project is in `C:\xampp\htdocs\FullStackDeveloperStunnerTPPCorp\`:
- URL: `http://localhost/FullStackDeveloperStunnerTPPCorp/public/`

#### Option B: Virtual Host (Recommended)
1. Open: `C:\xampp\apache\conf\extra\httpd-vhosts.conf`
2. Add at the end:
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
   **Note:** Update the DocumentRoot path to match your actual project location!

3. Open `C:\Windows\System32\drivers\etc\hosts` as Administrator
4. Add this line:
   ```
   127.0.0.1    exam.local
   ```
5. Save the file
6. Restart Apache
7. Access: `http://exam.local`

## Troubleshooting

### 404 Error or "Page not found"
- Make sure mod_rewrite is enabled
- Check that `.htaccess` file exists in `public/` folder
- Verify Apache `AllowOverride All` is set

### Database Connection Error
- Check MySQL is running in XAMPP
- Verify database name in `.env` matches phpMyAdmin
- Check username/password in `.env`
- Default XAMPP MySQL: user=`root`, password=`` (empty)

### CSS/JS not loading
- Check browser console for 404 errors
- Verify asset paths in views
- Make sure `public/assets/` folder exists

### Permission Denied
- Make sure Apache has read permissions to project folder
- Check Windows folder permissions

## Testing
1. Open browser: `http://localhost/FullStackDeveloperStunnerTPPCorp/public/`
2. You should see "Welcome" page
3. Check browser console for errors (F12)

## Need Help?
- Check Apache error logs: `C:\xampp\apache\logs\error.log`
- Check PHP error logs: `C:\xampp\php\logs\php_error_log`
