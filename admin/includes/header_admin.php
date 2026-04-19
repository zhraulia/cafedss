<?php if (!isset($_SESSION)) session_start();

// Proteksi halaman admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /cafedss/index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin - CafeDSS' ?></title>
    <link rel="stylesheet" href="/cafedss/assets/css/admin.css">
</head>
<body>
<div class="layout">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span class="brand-icon">☀️</span>
            <div>
                <div class="brand-name">CafeDSS</div>
                <div class="brand-sub">ADMIN PANEL</div>
            </div>
        </div>
        <nav class="sidebar-nav">
            <a href="/cafedss/admin/dashboard.php" class="nav-item <?= ($activePage=='dashboard') ? 'active' : '' ?>">
                🕐 Dashboard Admin
            </a>
            <a href="/cafedss/admin/kelola_cafe.php" class="nav-item <?= ($activePage=='kelola_cafe') ? 'active' : '' ?>">
                🏠 Kelola Cafe
            </a>
            <a href="/cafedss/admin/bobot_wp.php" class="nav-item <?= ($activePage=='bobot_wp') ? 'active' : '' ?>">
                ⚖️ Atur Bobot WP
            </a>
            <a href="/cafedss/admin/rekapitulasi.php" class="nav-item <?= ($activePage=='rekapitulasi') ? 'active' : '' ?>">
                📊 Rekapitulasi Hasil
            </a>
        </nav>
        <div class="sidebar-bottom">
            <a href="/cafedss/index.php?logout=1" class="nav-item"
   onclick="return confirm('Apakah kamu yakin ingin keluar?')">↩ Keluar</a>
        </div>
    </aside>
    <!-- Main -->
    <main class="main-content">
        <div class="topbar">
            <h1 class="page-title"><?= $pageTitle ?? '' ?></h1>
            <div class="topbar-right">
                <div class="user-badge">
                    <span><?= $_SESSION['nama'] ?? 'Admin' ?><br><small>Sistem SPK</small></span>
                </div>
            </div>
        </div>