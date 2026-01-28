<?php
/**
 * Application Entry Point
 */

// Load configuration FIRST (before starting session)
require_once __DIR__ . '/../config/config.php';

// Start session AFTER configuration is loaded
// This allows session ini settings to be configured properly
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load utilities
require_once __DIR__ . '/../src/utils/Database.php';
require_once __DIR__ . '/../src/utils/Helper.php';

// Simple routing
$request_uri = $_SERVER['REQUEST_URI'];
$script_name = $_SERVER['SCRIPT_NAME'];

// Remove query string from URI for routing
$request_uri = strtok($request_uri, '?');

$path = str_replace(dirname($script_name), '', $request_uri);
$path = trim($path, '/');

// Default route
if (empty($path)) {
    $path = 'home';
}

// Parse route
$parts = explode('/', $path);
$controller = !empty($parts[0]) ? $parts[0] : 'home';
$action = !empty($parts[1]) ? $parts[1] : 'index';
$params = array_slice($parts, 2);

// Load controller
$controller_file = __DIR__ . '/../src/controllers/' . ucfirst($controller) . 'Controller.php';

if (file_exists($controller_file)) {
    require_once $controller_file;
    $controller_class = ucfirst($controller) . 'Controller';
    
    if (class_exists($controller_class)) {
        $controller_instance = new $controller_class();
        $method = $action . 'Action';
        
        if (method_exists($controller_instance, $method)) {
            call_user_func_array([$controller_instance, $method], $params);
        } else {
            http_response_code(404);
            echo "Action not found: $action";
        }
    } else {
        http_response_code(404);
        echo "Controller class not found: $controller_class";
    }
} else {
    http_response_code(404);
    echo "Page not found";
}
