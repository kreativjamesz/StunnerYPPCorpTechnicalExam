<?php
/**
 * Application Configuration
 * Loads configuration from .env file
 */

// Load .env file
require_once __DIR__ . '/../src/utils/Env.php';
Env::load();

// Database Configuration
define('DB_HOST', Env::get('DB_HOST', 'localhost'));
define('DB_NAME', Env::get('DB_NAME', 'stunneryppcorp_db'));
define('DB_USER', Env::get('DB_USER', 'root'));
define('DB_PASS', Env::get('DB_PASS', ''));
define('DB_CHARSET', Env::get('DB_CHARSET', 'utf8mb4'));

// Application Configuration
define('APP_NAME', Env::get('APP_NAME', 'Technical Exam'));
define('APP_URL', Env::get('APP_URL', 'http://localhost:8000'));
define('APP_ENV', Env::get('APP_ENV', 'development')); // development, production

// Error Reporting (disable in production)
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Timezone
$timezone = Env::get('APP_TIMEZONE', 'Asia/Manila');
date_default_timezone_set($timezone);

// Session Configuration
ini_set('session.cookie_httponly', Env::get('SESSION_COOKIE_HTTPONLY', 1));
ini_set('session.use_only_cookies', Env::get('SESSION_USE_ONLY_COOKIES', 1));
ini_set('session.cookie_secure', Env::get('SESSION_COOKIE_SECURE', 0)); // Set to 1 if using HTTPS
