<?php
// =============================================
// config.php - Site Configuration & DB Setup
// =============================================

define('SITE_NAME', 'Verdana Herbals');
define('SITE_TAGLINE', 'Pure Nature. Elevated Wellness.');

// Auto-detect SITE_URL — works on localhost and on live hosting (Hostinger, etc.)
$_protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$_host     = $_SERVER['HTTP_HOST'];
// Compute the project root path relative to the document root
// config.php lives at <project-root>/includes/config.php, so dirname(__DIR__) = project root
$_docRoot  = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '/');
$_projRoot = rtrim(str_replace('\\', '/', dirname(__DIR__)), '/');
$_basePath = str_replace($_docRoot, '', $_projRoot);
define('SITE_URL', $_protocol . '://' . $_host . $_basePath);
unset($_protocol, $_host, $_docRoot, $_projRoot, $_basePath);

// Database Configuration (future-ready)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'herbal_db');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Optional: DB connection (commented for now, enable when DB is ready)
/*
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
*/
?>
