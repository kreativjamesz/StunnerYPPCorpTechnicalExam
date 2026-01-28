<?php
/**
 * Database Seeder Runner
 * Run this file to seed sample data
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/utils/Database.php';

echo "========================================\n";
echo "  Database Seeder\n";
echo "========================================\n\n";

$db = Database::getInstance()->getConnection();

// Check if musics table exists
try {
    $db->query("SELECT 1 FROM musics LIMIT 1");
} catch (PDOException $e) {
    die("❌ Musics table does not exist. Please run migrations first:\n   php database/migrate.php\n\n");
}

echo "Seeding sample data...\n\n";

// Run seeders
$seeders_dir = __DIR__ . '/seeders';
$seeders = glob($seeders_dir . '/*.php');

foreach ($seeders as $seeder) {
    $seeder_name = basename($seeder);
    echo "Running seeder: $seeder_name\n";
    
    try {
        require_once $seeder;
    } catch (Exception $e) {
        echo "✗ Seeder failed: $seeder_name - " . $e->getMessage() . "\n";
    }
}

echo "\n✓ Seeding completed!\n";
