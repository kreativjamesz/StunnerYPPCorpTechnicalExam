<?php
/**
 * Database Migration Runner
 * Run this file to execute all migrations
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/utils/Database.php';

$db = Database::getInstance()->getConnection();
$migrations_dir = __DIR__ . '/migrations';

if (!is_dir($migrations_dir)) {
    die("Migrations directory not found: $migrations_dir\n");
}

// Create migrations table if it doesn't exist
$db->exec("
    CREATE TABLE IF NOT EXISTS migrations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        migration VARCHAR(255) NOT NULL,
        batch INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");

// Get already run migrations
$stmt = $db->query("SELECT migration FROM migrations");
$run_migrations = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Get all migration files
$files = glob($migrations_dir . '/*.php');
sort($files);

$batch = 1;
if (!empty($run_migrations)) {
    $stmt = $db->query("SELECT MAX(batch) as max_batch FROM migrations");
    $batch = $stmt->fetch()['max_batch'] + 1;
}

foreach ($files as $file) {
    $migration_name = basename($file, '.php');
    
    if (!in_array($migration_name, $run_migrations)) {
        echo "Running migration: $migration_name\n";
        
        try {
            $db->beginTransaction();

            // Run the migration file (may contain DDL which can auto-commit in MySQL)
            require_once $file;

            $stmt = $db->prepare("INSERT INTO migrations (migration, batch) VALUES (?, ?)");
            $stmt->execute([$migration_name, $batch]);

            // Commit only if a transaction is still active
            if ($db->inTransaction()) {
                $db->commit();
            }
            echo "✓ Migration completed: $migration_name\n";
        } catch (Exception $e) {
            // Some DDL statements auto-commit and end the transaction, so guard rollBack()
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            die("✗ Migration failed: $migration_name - " . $e->getMessage() . "\n");
        }
    } else {
        echo "Skipping already run migration: $migration_name\n";
    }
}

echo "\nAll migrations completed!\n";
