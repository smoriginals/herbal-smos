<?php
// =============================================
// user/logout.php - User Logout
// =============================================
require_once '../includes/config.php';

// Clear user session variables
unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email']);

// Redirect to login page
header('Location: ' . SITE_URL . '/login.php?logout=1');
exit;
?>
