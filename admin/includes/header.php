<?php
// =============================================
// admin/includes/header.php - Admin Panel Header
// =============================================
require_once __DIR__ . '/../../includes/config.php';

// Protect admin pages
if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . SITE_URL . '/admin/login.php');
    exit;
}

$adminName = htmlspecialchars($_SESSION['admin_name'] ?? 'Admin', ENT_QUOTES, 'UTF-8');
$adminRole = htmlspecialchars($_SESSION['admin_role'] ?? 'Administrator', ENT_QUOTES, 'UTF-8');
$initials  = strtoupper(substr($adminName, 0, 1));
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($panelTitle) ? htmlspecialchars($panelTitle) . ' | ' : '' ?>Admin — <?= SITE_NAME ?></title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🛡️</text></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="panel-body">

<!-- ── SIDEBAR ── -->
<aside class="panel-sidebar" id="panelSidebar">
    <div class="sidebar-logo">
        <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:.3rem;">
            <div style="width:32px;height:32px;background:linear-gradient(135deg,var(--gold),var(--gold-light));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.9rem;flex-shrink:0;">🌿</div>
            <span class="logo-text"><?= SITE_NAME ?></span>
        </div>
        <span class="logo-sub">Admin Control Panel</span>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Main</div>
        <a href="<?= SITE_URL ?>/admin/dashboard.php" class="sidebar-link <?= $currentPage==='dashboard.php'?'active':'' ?>">
            <span class="icon"><i class="fas fa-th-large"></i></span> Dashboard
        </a>
        <a href="<?= SITE_URL ?>/admin/user-list.php" class="sidebar-link <?= $currentPage==='user-list.php'?'active':'' ?>">
            <span class="icon"><i class="fas fa-users"></i></span> User Management
        </a>

        <div class="sidebar-section-label" style="margin-top:1rem;">Commerce</div>
        <a href="#" class="sidebar-link">
            <span class="icon"><i class="fas fa-box"></i></span> Products
        </a>
        <a href="#" class="sidebar-link">
            <span class="icon"><i class="fas fa-shopping-cart"></i></span> Orders
        </a>
        <a href="#" class="sidebar-link">
            <span class="icon"><i class="fas fa-tags"></i></span> Categories
        </a>

        <div class="sidebar-section-label" style="margin-top:1rem;">Reports</div>
        <a href="#" class="sidebar-link">
            <span class="icon"><i class="fas fa-chart-bar"></i></span> Analytics
        </a>
        <a href="#" class="sidebar-link">
            <span class="icon"><i class="fas fa-file-invoice-dollar"></i></span> Revenue
        </a>

        <div class="sidebar-section-label" style="margin-top:1rem;">System</div>
        <a href="#" class="sidebar-link">
            <span class="icon"><i class="fas fa-cog"></i></span> Settings
        </a>
        <a href="<?= SITE_URL ?>/index.php" class="sidebar-link" target="_blank">
            <span class="icon"><i class="fas fa-external-link-alt"></i></span> View Website
        </a>
        <a href="<?= SITE_URL ?>/admin/logout.php" class="sidebar-link" style="color:rgba(231,76,60,.7);">
            <span class="icon"><i class="fas fa-sign-out-alt"></i></span> Logout
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar"><?= $initials ?></div>
            <div class="sidebar-user-info">
                <div class="name"><?= $adminName ?></div>
                <div class="role"><?= $adminRole ?></div>
            </div>
        </div>
    </div>
</aside>

<!-- Sidebar overlay for mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ── PANEL MAIN ── -->
<div class="panel-main">

    <!-- Panel Header -->
    <header class="panel-header">
        <div class="panel-header-left">
            <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle Sidebar">
                <i class="fas fa-bars"></i>
            </button>
            <span class="panel-title"><?= isset($panelTitle) ? htmlspecialchars($panelTitle) : 'Dashboard' ?></span>
        </div>
        <div class="panel-header-right">
            <span class="header-badge"><i class="fas fa-shield-alt" style="margin-right:.3rem;"></i> Admin</span>
            <div style="position:relative;">
                <button style="background:none;border:none;cursor:pointer;color:var(--text-light);font-size:1.1rem;padding:.3rem;" title="Notifications">
                    <i class="fas fa-bell"></i>
                    <span style="position:absolute;top:-2px;right:-2px;width:8px;height:8px;background:var(--gold);border-radius:50%;"></span>
                </button>
            </div>
            <div class="header-avatar" title="<?= $adminName ?>"><?= $initials ?></div>
        </div>
    </header>

    <!-- Page Content starts after this in each page -->
