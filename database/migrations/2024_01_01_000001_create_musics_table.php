<?php
/**
 * Migration: Create Musics Table
 * Mini CMS: Song Lyrics
 */

$db = Database::getInstance()->getConnection();

// Create musics table
$db->exec("
    CREATE TABLE IF NOT EXISTS musics (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        artist VARCHAR(255) NOT NULL,
        album VARCHAR(255) NULL,
        genre VARCHAR(100) NULL,
        lyrics TEXT NOT NULL,
        status ENUM('draft', 'published') DEFAULT 'published',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_title (title),
        INDEX idx_artist (artist),
        INDEX idx_status (status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");

echo "  → Created musics table\n";
