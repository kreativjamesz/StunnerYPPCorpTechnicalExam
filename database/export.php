<?php
/**
 * Database Export Script
 * Exports the database to SQL file
 * 
 * Usage: php database/export.php
 */

require_once __DIR__ . '/../config/config.php';

$dbName = DB_NAME;
$outputFile = __DIR__ . '/stunneryppcorp_db.sql';

echo "========================================\n";
echo "  Database Export\n";
echo "========================================\n\n";

// Get database connection to verify it works
try {
    require_once __DIR__ . '/../src/utils/Database.php';
    $db = Database::getInstance()->getConnection();
    echo "✓ Database connection successful\n\n";
} catch (Exception $e) {
    die("✗ Database connection failed: " . $e->getMessage() . "\n");
}

// Check if mysqldump is available
$mysqldump = 'mysqldump';
$command = sprintf(
    '%s -h%s -u%s %s %s > %s 2>&1',
    escapeshellarg($mysqldump),
    escapeshellarg(DB_HOST),
    escapeshellarg(DB_USER),
    !empty(DB_PASS) ? '-p' . escapeshellarg(DB_PASS) : '',
    escapeshellarg($dbName),
    escapeshellarg($outputFile)
);

echo "Exporting database: $dbName\n";
echo "Output file: $outputFile\n\n";

// Execute mysqldump
exec($command, $output, $returnCode);

if ($returnCode === 0) {
    $fileSize = filesize($outputFile);
    echo "✓ Database exported successfully!\n";
    echo "  File: $outputFile\n";
    echo "  Size: " . number_format($fileSize / 1024, 2) . " KB\n\n";
    echo "You can now include this file in your GitHub repository.\n";
} else {
    echo "✗ Export failed!\n";
    echo "Error output:\n";
    echo implode("\n", $output) . "\n\n";
    echo "Alternative: Use phpMyAdmin or MySQL Workbench to export manually.\n";
    echo "Or run this command manually:\n";
    echo "mysqldump -h" . DB_HOST . " -u" . DB_USER . " " . (!empty(DB_PASS) ? "-p" : "") . " $dbName > $outputFile\n";
}
