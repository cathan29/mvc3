<?php
session_start();
require_once __DIR__ . '/../app/core/autoload.php';

// 1. Router Logic
// Default view is 'dashboard'
$view = $_GET['view'] ?? 'dashboard';

// 2. White List ng Allowed Pages
// IMPORTANT: Idinagdag ko ang 'enrollment' dito
$allowed_views = ['dashboard', 'students', 'courses', 'curriculum', 'enrollment'];

if (!in_array($view, $allowed_views)) {
    // Kung ang tinype sa URL ay wala sa listahan, balik sa dashboard
    $view = 'dashboard';
}

// 3. Define Path
$viewPath = __DIR__ . "/../app/views/{$view}.php";

// 4. Load Layout
if (file_exists($viewPath)) {
    $layoutPath = __DIR__ . '/../app/views/layouts/app_layout.php';
    
    if (file_exists($layoutPath)) {
        require_once $layoutPath;
    } else {
        die("Error: Layout file missing at " . $layoutPath);
    }
} else {
    // Fallback error just in case
    echo "<h1 style='color:white; text-align:center; margin-top:50px;'>404 - Page Not Found</h1>";
}
?>