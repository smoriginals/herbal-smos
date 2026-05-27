<?php
// =============================================
// includes/header.php - Main Site Header
// =============================================
require_once __DIR__ . '/config.php';
$siteName = SITE_NAME;
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= SITE_NAME ?> — <?= SITE_TAGLINE ?>. Premium herbal wellness products crafted with pure nature.">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' : '' ?><?= $siteName ?></title>
    <!-- Favicon placeholder -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🌿</text></svg>">
    <!-- Google Fonts preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- ── NAVBAR ── -->
<nav class="navbar" id="mainNavbar">
    <div class="container navbar-inner">
        <!-- Logo -->
        <a href="<?= SITE_URL ?>/index.php" class="nav-logo">
            <div class="logo-icon">🌿</div>
            <div>
                <span class="logo-text"><?= $siteName ?></span>
                <span class="logo-sub">Pure . Natural . Luxe</span>
            </div>
        </a>

        <!-- Desktop Nav Links -->
        <ul class="nav-links">
            <li><a href="<?= SITE_URL ?>/index.php"   class="<?= $currentPage==='index.php'   ? 'active':'' ?>">Home</a></li>
            <li><a href="<?= SITE_URL ?>/about.php"   class="<?= $currentPage==='about.php'   ? 'active':'' ?>">About</a></li>
            <li><a href="<?= SITE_URL ?>/contact.php" class="<?= $currentPage==='contact.php' ? 'active':'' ?>">Contact</a></li>
        </ul>

        <!-- Desktop CTA -->
        <div class="nav-cta">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?= SITE_URL ?>/user/dashboard.php" class="btn btn-outline">My Account</a>
            <?php else: ?>
                <a href="<?= SITE_URL ?>/login.php"  class="btn btn-outline">Login</a>
                <a href="<?= SITE_URL ?>/signup.php" class="btn btn-primary">Get Started</a>
            <?php endif; ?>
        </div>

        <!-- Hamburger -->
        <button class="hamburger" id="hamburger" aria-label="Toggle Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<!-- Mobile Nav Overlay -->
<div class="mobile-nav-overlay" id="mobileOverlay"></div>

<!-- Mobile Nav Drawer -->
<nav class="mobile-nav" id="mobileNav">
    <a href="<?= SITE_URL ?>/index.php">🏠 Home</a>
    <a href="<?= SITE_URL ?>/about.php">🌿 About</a>
    <a href="<?= SITE_URL ?>/contact.php">📩 Contact</a>
    <div style="border-top:1px solid rgba(255,255,255,.1);margin-top:1rem;padding-top:1rem;">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="<?= SITE_URL ?>/user/dashboard.php">👤 My Dashboard</a>
        <?php else: ?>
            <a href="<?= SITE_URL ?>/login.php">🔑 Login</a>
            <a href="<?= SITE_URL ?>/signup.php">✨ Sign Up</a>
        <?php endif; ?>
    </div>
</nav>
