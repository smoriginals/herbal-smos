<?php
// =============================================
// user/includes/header.php - User Panel Header
// =============================================
require_once __DIR__ . '/../../includes/config.php';

// Protect user pages
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

$userName  = htmlspecialchars($_SESSION['user_name']  ?? 'Member', ENT_QUOTES, 'UTF-8');
$userEmail = htmlspecialchars($_SESSION['user_email'] ?? '',        ENT_QUOTES, 'UTF-8');
$initials  = strtoupper(substr($userName, 0, 1));
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($panelTitle) ? htmlspecialchars($panelTitle) . ' | ' : '' ?>My Account — <?= SITE_NAME ?></title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🌿</text></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="panel-body">

<!-- ── USER SIDEBAR ── -->
<aside class="panel-sidebar" id="panelSidebar">
    <div class="sidebar-logo">
        <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:.3rem;">
            <div style="width:32px;height:32px;background:linear-gradient(135deg,var(--gold),var(--gold-light));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.9rem;flex-shrink:0;">🌿</div>
            <span class="logo-text"><?= SITE_NAME ?></span>
        </div>
        <span class="logo-sub">Member Portal</span>
    </div>

    <!-- User Profile Card in Sidebar -->
    <div style="padding:1.2rem 1.5rem;background:rgba(255,255,255,.05);margin:.5rem .8rem;border-radius:var(--radius-sm);">
        <div style="display:flex;align-items:center;gap:.8rem;">
            <div style="width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-light));display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--green-deep);font-size:1rem;flex-shrink:0;">
                <?= $initials ?>
            </div>
            <div>
                <div style="color:var(--white);font-size:.88rem;font-weight:600;"><?= $userName ?></div>
                <span style="display:inline-block;background:var(--gold);color:var(--green-deep);border-radius:50px;padding:.1rem .5rem;font-size:.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;">Premium</span>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-section-label">My Account</div>
        <a href="<?= SITE_URL ?>/user/dashboard.php" class="sidebar-link <?= $currentPage==='dashboard.php'?'active':'' ?>">
            <span class="icon"><i class="fas fa-th-large"></i></span> Dashboard
        </a>
        <a href="#" class="sidebar-link">
            <span class="icon"><i class="fas fa-user"></i></span> My Profile
        </a>
        <a href="#" class="sidebar-link">
            <span class="icon"><i class="fas fa-shopping-bag"></i></span> My Orders
        </a>
        <a href="#" class="sidebar-link">
            <span class="icon"><i class="fas fa-heart"></i></span> Wishlist
        </a>
        <a href="#" class="sidebar-link">
            <span class="icon"><i class="fas fa-star"></i></span> My Reviews
        </a>

        <div class="sidebar-section-label" style="margin-top:1rem;">Wellness</div>
        <a href="#" class="sidebar-link">
            <span class="icon"><i class="fas fa-leaf"></i></span> Wellness Plan
        </a>
        <a href="#" class="sidebar-link">
            <span class="icon"><i class="fas fa-calendar-alt"></i></span> Consultations
        </a>

        <div class="sidebar-section-label" style="margin-top:1rem;">Settings</div>
        <a href="#" class="sidebar-link">
            <span class="icon"><i class="fas fa-cog"></i></span> Account Settings
        </a>
        <a href="<?= SITE_URL ?>/index.php" class="sidebar-link" target="_blank">
            <span class="icon"><i class="fas fa-external-link-alt"></i></span> Visit Store
        </a>
        <a href="<?= SITE_URL ?>/user/logout.php" class="sidebar-link" style="color:rgba(231,76,60,.7);">
            <span class="icon"><i class="fas fa-sign-out-alt"></i></span> Logout
        </a>
    </nav>
</aside>

<!-- Sidebar overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ── PANEL MAIN ── -->
<div class="panel-main">

    <!-- Panel Header -->
    <header class="panel-header">
        <div class="panel-header-left">
            <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle Sidebar">
                <i class="fas fa-bars"></i>
            </button>
            <span class="panel-title"><?= isset($panelTitle) ? htmlspecialchars($panelTitle) : 'My Dashboard' ?></span>
        </div>
        <div class="panel-header-right">
            <span class="header-badge" style="background:var(--gold-pale);color:var(--green-deep);">
                <i class="fas fa-crown" style="margin-right:.3rem;color:var(--gold);"></i> Premium Member
            </span>
            <a href="<?= SITE_URL ?>/index.php" class="btn btn-outline" style="padding:.4rem .9rem;font-size:.78rem;">
                <i class="fas fa-store"></i> Shop
            </a>
            <div class="header-avatar" title="<?= $userName ?>"><?= $initials ?></div>
        </div>
    </header>
