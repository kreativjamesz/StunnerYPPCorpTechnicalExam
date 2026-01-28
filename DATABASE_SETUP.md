# Database Setup Guide

Complete guide to set up and test the database with sample data.

## Step 1: Create Database

### Using phpMyAdmin (XAMPP)
1. Open: `http://localhost/phpmyadmin`
2. Click "New" to create database
3. Name: `stunneryppcorp_db`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

### Using MySQL Command Line
```sql
CREATE DATABASE stunneryppcorp_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## Step 2: Update .env File

Make sure your `.env` file has correct database credentials:

```env
DB_HOST=localhost
DB_NAME=stunneryppcorp_db
DB_USER=root
DB_PASS=          # Leave empty if XAMPP MySQL has no password
DB_CHARSET=utf8mb4
```

## Step 3: Run Migrations

This will create the database tables:

```bash
php database/migrate.php
```

**Expected Output:**
```
Running migration: 2024_01_01_000001_create_users_table
  → Created users table
✓ Migration completed: 2024_01_01_000001_create_users_table

All migrations completed!
```

## Step 4: Seed Sample Data

This will insert sample users into the database:

```bash
php database/seed.php
```

**Expected Output:**
```
========================================
  Database Seeder
========================================

Seeding sample data...

Running seeder: UserSeeder.php
✓ Seeded 5 users

✓ Seeding completed!
```

## Step 5: Test in Browser

1. **View Users List:**
   - URL: `http://localhost:8000/user`
   - Should show: Table with 5 sample users

2. **View User Details:**
   - URL: `http://localhost:8000/user/show/1`
   - Should show: Details of first user

## What Was Created?

### Database Tables

1. **migrations** - Tracks which migrations have been run
2. **users** - Sample users table with:
   - id (Primary Key)
   - name
   - email (Unique)
   - role (admin, user, moderator)
   - status (active, inactive)
   - created_at
   - updated_at

### Sample Data

5 sample users:
- John Doe (admin)
- Jane Smith (user)
- Bob Johnson (user)
- Alice Williams (moderator)
- Charlie Brown (user, inactive)

## MVC Structure Used

### Model
- `src/models/User.php` - User model with CRUD operations
- Extends `BaseModel` for common database operations

### Controller
- `src/controllers/UserController.php` - Handles user requests
- Methods: `indexAction()`, `showAction()`

### View
- `src/views/user/index.php` - Users list page
- `src/views/user/show.php` - User details page

## Testing Database Connection

### Quick Test Script
```bash
php -r "require 'config/config.php'; require 'src/utils/Database.php'; \$db = Database::getInstance()->getConnection(); echo 'Database connected!';"
```

### Check Users Count
```bash
php -r "require 'config/config.php'; require 'src/utils/Database.php'; \$db = Database::getInstance()->getConnection(); \$stmt = \$db->query('SELECT COUNT(*) as count FROM users'); echo 'Users: ' . \$stmt->fetch()['count'];"
```

## Troubleshooting

### "Database connection failed"
- ✅ Check MySQL is running (XAMPP Control Panel)
- ✅ Verify database name in `.env` matches created database
- ✅ Check username/password in `.env`
- ✅ Test connection in phpMyAdmin

### "Table doesn't exist"
- ✅ Run migrations: `php database/migrate.php`
- ✅ Check database name is correct

### "No users found"
- ✅ Run seeder: `php database/seed.php`
- ✅ Check users table in phpMyAdmin

### Migration already run?
- Migrations track what's been run in `migrations` table
- To re-run, delete from `migrations` table or drop and recreate database

## Exporting Database

### Method 1: Using Export Script
```bash
php database/export.php
```
This will create `database/stunneryppcorp_db.sql`

### Method 2: Using mysqldump
```bash
mysqldump -h localhost -u root stunneryppcorp_db > database/stunneryppcorp_db.sql
```

### Method 3: Using phpMyAdmin
1. Open: `http://localhost/phpmyadmin`
2. Select database: `stunneryppcorp_db`
3. Click "Export" tab
4. Choose "Quick" method
5. Click "Go" to download

### Method 4: Using MySQL Workbench
1. Open MySQL Workbench
2. Connect to database
3. Server → Data Export
4. Select `stunneryppcorp_db`
5. Export to file

## Next Steps

Now that database is working:
1. ✅ Test the MVC structure
2. ✅ View songs in browser
3. ✅ Export database for submission
4. ✅ Start building your exam features!

Happy coding! 🚀
