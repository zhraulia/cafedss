<?php if (!isset($_SESSION)) session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'CafeDSS' ?></title>
    <link rel="stylesheet" href="/cafedss/assets/css/user.css">
</head>
<body>
<div class="layout">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span class="brand-icon">☀️</span>
            <div>
                <div class="brand-name">CafeDSS</div>
            </div>
        </div>
        <a href="/cafedss/user/dashboard.php" class="btn-analisis">
            ⊕ Mulai Analisis
        </a>
        <nav class="sidebar-nav">
            <a href="/cafedss/user/dashboard.php" class="nav-item <?= ($activePage=='dashboard') ? 'active' : '' ?>">
                ⊞ Dashboard
            </a>
            <a href="/cafedss/user/analisis.php" class="nav-item <?= ($activePage=='analisis') ? 'active' : '' ?>">
                ≔ Analisis WP
            </a>
            <a href="/cafedss/user/hasil.php" class="nav-item <?= ($activePage=='hasil') ? 'active' : '' ?>">
                ↑ Hasil
            </a>
        </nav>
        <div class="sidebar-bottom">
             <a href="/cafedss/admin/dashboard.php" class="nav-item">⚙ Area Admin</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                <a href="/cafedss/index.php?logout=1" class="nav-item" style="color:#ef4444" 
   onclick="return confirm('Apakah kamu yakin ingin keluar?')">↩ Keluar</a>
                 <?php endif; ?>
        </div>
    </aside>
    <!-- Main Content -->
    <main class="main-content">
        <div class="topbar">
            <h1 class="page-title"><?= $pageTitle ?? '' ?></h1>
            <div class="topbar-right">
                <input type="text" placeholder="Cari apa saja..." class="search-input">
                <div class="user-badge">
                    <?php if (isset($_SESSION['nama'])): ?>
                        <span><?= $_SESSION['nama'] ?></span>
                    <?php else: ?>
                        <span>Tamu<br><small>Belum Login</small></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>