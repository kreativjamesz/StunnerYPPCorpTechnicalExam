<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title . ' - ' . APP_NAME : APP_NAME; ?></title>
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body>
    <!-- Top Navbar -->
    <nav class="top-navbar">
        <div class="navbar-content">
            <div class="navbar-left">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <h1 class="navbar-brand"><?php echo APP_NAME; ?></h1>
            </div>
            <div class="navbar-right">
                <div class="user-menu">
                    <span class="user-name">James Billy Vasig</span>
                    <div class="user-avatar">JB</div>
                </div>
            </div>
        </div>
    </nav>

    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-content">
                <nav class="sidebar-nav">
                    <a href="/" class="nav-item <?php echo (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '/music') === false && $_SERVER['REQUEST_URI'] === '/') ? 'active' : ''; ?>" data-tooltip="Dashboard">
                        <span class="nav-icon">🏠</span>
                        <span class="nav-text">Dashboard</span>
                    </a>
                    <a href="/music" class="nav-item <?php echo (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '/music') !== false) ? 'active' : ''; ?>" data-tooltip="Song Lyrics">
                        <span class="nav-icon">🎵</span>
                        <span class="nav-text">Song Lyrics</span>
                    </a>
                    <a href="/music" class="nav-item" data-tooltip="Add New Song">
                        <span class="nav-icon">➕</span>
                        <span class="nav-text">Add New Song</span>
                    </a>
                    <a href="/music" class="nav-item" data-tooltip="Statistics">
                        <span class="nav-icon">📊</span>
                        <span class="nav-text">Statistics</span>
                    </a>
                    <div class="nav-divider"></div>
                    <a href="#" class="nav-item" data-tooltip="Settings">
                        <span class="nav-icon">⚙️</span>
                        <span class="nav-text">Settings</span>
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content" id="mainContent">
