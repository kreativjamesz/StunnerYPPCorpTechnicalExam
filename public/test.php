<?php
/**
 * Quick Test Script
 * Run this to verify your setup is working
 * Access via: http://localhost:8000/test.php (if in public folder)
 * Or: php test.php (from command line)
 */

echo "<h1>🧪 Application Test</h1>";
echo "<style>body{font-family:Arial;padding:20px;} .ok{color:green;} .error{color:red;} .info{color:blue;}</style>";

$tests = [];
$passed = 0;
$failed = 0;

// Test 1: PHP Version
echo "<h2>1. PHP Version</h2>";
$phpVersion = phpversion();
echo "<p class='info'>PHP Version: $phpVersion</p>";
if (version_compare($phpVersion, '7.4.0', '>=')) {
    echo "<p class='ok'>✅ PHP version is compatible (7.4+)</p>";
    $passed++;
} else {
    echo "<p class='error'>❌ PHP version too old. Need 7.4+</p>";
    $failed++;
}

// Test 2: Required Extensions
echo "<h2>2. PHP Extensions</h2>";
$required = ['pdo', 'pdo_mysql', 'mbstring', 'session'];
foreach ($required as $ext) {
    if (extension_loaded($ext)) {
        echo "<p class='ok'>✅ $ext extension loaded</p>";
        $passed++;
    } else {
        echo "<p class='error'>❌ $ext extension NOT loaded</p>";
        $failed++;
    }
}

// Test 3: File Structure
echo "<h2>3. File Structure</h2>";
$requiredFiles = [
    'config/config.php',
    'src/utils/Database.php',
    'src/utils/Helper.php',
    'src/utils/Env.php',
    'public/index.php',
    '.env'
];

foreach ($requiredFiles as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        echo "<p class='ok'>✅ $file exists</p>";
        $passed++;
    } else {
        echo "<p class='error'>❌ $file NOT found</p>";
        $failed++;
    }
}

// Test 4: Environment File
echo "<h2>4. Environment Configuration</h2>";
if (file_exists(__DIR__ . '/.env')) {
    echo "<p class='ok'>✅ .env file exists</p>";
    $passed++;
    
    // Try to load env
    if (file_exists(__DIR__ . '/src/utils/Env.php')) {
        require_once __DIR__ . '/src/utils/Env.php';
        Env::load();
        
        $dbHost = Env::get('DB_HOST');
        $dbName = Env::get('DB_NAME');
        echo "<p class='info'>DB Host: $dbHost</p>";
        echo "<p class='info'>DB Name: $dbName</p>";
    }
} else {
    echo "<p class='error'>❌ .env file NOT found. Copy .env.example to .env</p>";
    $failed++;
}

// Test 5: Database Connection (if configured)
echo "<h2>5. Database Connection</h2>";
try {
    if (file_exists(__DIR__ . '/config/config.php') && file_exists(__DIR__ . '/src/utils/Database.php')) {
        require_once __DIR__ . '/config/config.php';
        require_once __DIR__ . '/src/utils/Database.php';
        
        $db = Database::getInstance()->getConnection();
        echo "<p class='ok'>✅ Database connection successful!</p>";
        $passed++;
        
        // Test query
        $stmt = $db->query("SELECT 1 as test");
        $result = $stmt->fetch();
        if ($result) {
            echo "<p class='ok'>✅ Database query test passed</p>";
            $passed++;
        }
    } else {
        echo "<p class='error'>❌ Cannot test database - config files missing</p>";
        $failed++;
    }
} catch (Exception $e) {
    echo "<p class='error'>❌ Database connection failed: " . $e->getMessage() . "</p>";
    echo "<p class='info'>💡 This is OK if you haven't set up the database yet</p>";
    $failed++;
}

// Test 6: Directory Permissions
echo "<h2>6. Directory Permissions</h2>";
$writableDirs = ['public', 'database'];
foreach ($writableDirs as $dir) {
    $path = __DIR__ . '/' . $dir;
    if (is_dir($path)) {
        if (is_writable($path)) {
            echo "<p class='ok'>✅ $dir is writable</p>";
            $passed++;
        } else {
            echo "<p class='info'>ℹ️ $dir is not writable (may be OK)</p>";
        }
    }
}

// Summary
echo "<h2>📊 Test Summary</h2>";
echo "<p><strong>Passed: <span class='ok'>$passed</span></strong></p>";
echo "<p><strong>Failed: <span class='error'>$failed</span></strong></p>";

if ($failed == 0) {
    echo "<h2 class='ok'>🎉 All tests passed! Your setup is ready.</h2>";
} else {
    echo "<h2 class='error'>⚠️ Some tests failed. Please fix the issues above.</h2>";
}

echo "<hr>";
echo "<p><a href='index.php'>← Go to Homepage</a></p>";
