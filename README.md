# Full Stack Developer Technical Exam

## Project Overview
This is a Native PHP + MySQL application built for the Full Stack Web Developer technical exam.

## Requirements
- PHP 7.4 or higher
- MySQL 5.7+ or MariaDB 10.3+
- Apache/Nginx web server
- Composer (optional, for dependencies if needed)

## Setup Instructions

### 1. Clone the Repository
```bash
git clone <repository-url>
cd FullStackDeveloperStunnerTPPCorp
```

### 2. Database Setup
1. Create a new MySQL database:
```sql
CREATE DATABASE stunneryppcorp_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Run migrations to create tables:
```bash
php database/migrate.php
```

3. Seed sample data (optional):
```bash
php database/seed.php
```

**OR** import the database directly:
```bash
mysql -u root -p stunneryppcorp_db < database/stunneryppcorp_db.sql
```

**See `DATABASE_SETUP.md` for detailed instructions with sample data.**

### 3. Configuration
1. Copy the environment file:
```bash
cp .env.example .env
```

2. Update `.env` with your database credentials:
```env
DB_HOST=localhost
DB_NAME=stunneryppcorp_db
DB_USER=root
DB_PASS=your_password
```

### 4. Web Server Setup

#### Using XAMPP (Recommended for Windows)

1. **Copy project to XAMPP htdocs:**
   - Copy the entire project folder to: `C:\xampp\htdocs\`
   - Or keep it in your current location

2. **Option A: Access via subdirectory (Easiest)**
   - If project is in `C:\xampp\htdocs\FullStackDeveloperStunnerTPPCorp\`
   - Access via: `http://localhost/FullStackDeveloperStunnerTPPCorp/public/`
   - Update `.env`: `APP_URL=http://localhost/FullStackDeveloperStunnerTPPCorp/public`

3. **Option B: Create Virtual Host (Better for development)**
   - Open `C:\xampp\apache\conf\extra\httpd-vhosts.conf`
   - Add this configuration:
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
   - Update `C:\Windows\System32\drivers\etc\hosts` (as Administrator):
   ```
   127.0.0.1    exam.local
   ```
   - Restart Apache in XAMPP Control Panel
   - Access via: `http://exam.local`
   - Update `.env`: `APP_URL=http://exam.local`

4. **Enable mod_rewrite in XAMPP:**
   - Open `C:\xampp\apache\conf\httpd.conf`
   - Find and uncomment: `LoadModule rewrite_module modules/mod_rewrite.so`
   - Restart Apache

5. **Database Setup in XAMPP:**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Create database: `stunneryppcorp_db`
   - Import `database/stunneryppcorp_db.sql` or run migrations
   - Update `.env` with XAMPP MySQL credentials (usually `root` with no password)

#### Using PHP Built-in Server (Development)
```bash
php -S localhost:8000 -t public
```

#### Using Apache (Linux/Mac)
1. Point your Apache document root to the `public` directory
2. Enable mod_rewrite
3. Access via: `http://localhost`

#### Using Nginx
Configure Nginx to point to the `public` directory

### 5. Access the Application
Open your browser and navigate to:
- XAMPP (subdirectory): `http://localhost/FullStackDeveloperStunnerTPPCorp/public/`
- XAMPP (virtual host): `http://exam.local` (if configured)
- PHP Built-in Server: `http://localhost:8000`
- Production: `http://your-domain.com`

### 6. Test Your Setup
Run the test script to verify everything is working:
- PHP Built-in Server: `http://localhost:8000/test.php`
- XAMPP: `http://localhost/FullStackDeveloperStunnerTPPCorp/public/test.php`

Or run from command line:
```bash
php public/test.php
```

## Project Structure
```
├── config/          # Configuration files
├── database/        # Database migrations and seeders
├── public/          # Public web root (index.php, assets)
├── src/             # Application source code
│   ├── controllers/ # Controllers
│   ├── models/      # Models
│   ├── views/       # Views/templates
│   └── utils/       # Utility functions
└── README.md        # This file
```

## Database

### Export Database
You can export the database using one of these methods:

#### Method 1: Using Export Script (Recommended)
```bash
php database/export.php
```
This will create `database/stunneryppcorp_db.sql`

#### Method 2: Using mysqldump (Command Line)
```bash
mysqldump -h localhost -u root stunneryppcorp_db > database/stunneryppcorp_db.sql
```

#### Method 3: Using phpMyAdmin (XAMPP)
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Select database: `stunneryppcorp_db`
3. Click "Export" tab
4. Choose "Quick" or "Custom" method
5. Click "Go" to download SQL file

#### Method 4: Using MySQL Workbench
1. Open MySQL Workbench
2. Connect to your database
3. Server → Data Export
4. Select `stunneryppcorp_db`
5. Choose export location
6. Start Export

### Database Files
- SQL Export: `database/stunneryppcorp_db.sql` (run export script to generate)
- Migrations: `database/migrations/`
- Seeders: `database/seeders/`

## Notes
- This project uses Native PHP (no framework)
- Follows MVC-like structure for organization
- All database operations use PDO with prepared statements

## Author
James Billy Vasig
