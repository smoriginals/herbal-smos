<?php
// =============================================
// admin/logout.php - Admin Logout
// =============================================
require_once '../includes/config.php';

// Destroy admin session variables
unset($_SESSION['admin_id'], $_SESSION['admin_name'], $_SESSION['admin_role']);

// Full session destroy if needed
// session_destroy();

header('Location: ' . SITE_URL . '/admin/login.php?logout=1');
exit;
?>
