<?php
session_start();
// Kalau sudah login, redirect sesuai role
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: user/dashboard.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CafeDSS - Temukan Tempat Produktif Terbaikmu</title>
    <link rel="stylesheet" href="assets/css/landing.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="nav-brand">
        <span class="brand-icon">☀️</span>
        <span class="brand-name">CafeDSS</span>
    </div>
    <div class="nav-right">
        <a href="index.php?login=1&role=admin" class="btn-admin">Bagian Admin</a>
        <a href="index.php?login=1" class="btn-mulai">Mulai Analisis</a>
    </div>
</nav>

<!-- Hero -->
<section class="hero">
    <div class="hero-left">
        <div class="hero-badge">⚡ SUPPORTED WITH WEIGHTED PRODUCT (WP)</div>
        <h1>Temukan Tempat <span class="highlight">Produktif Terbaikmu</span></h1>
        <p>Kesulitan mencari tempat yang tepat untuk belajar atau nugas bareng di sekitar universitasmu? Biarkan sistem pendukung keputusan kami merekomendasikan kafe terbaik berdasarkan apa yang paling penting bagi kamu.</p>
        <a href="index.php?login=1" class="btn-hero">Mulai Analisis →</a>
    </div>
    <div class="hero-right">
        <div class="hero-img-wrapper">
            <img src="assets/img/hero-cafe.jpg" alt="Cafe" onerror="this.style.background='linear-gradient(135deg,#F97316,#111827)';this.style.width='100%';this.style.height='100%'">
            <div class="hero-badge-float">
                <span class="badge-dot">●</span>
                <div>
                    <div class="badge-label">AKURASI ANALISIS</div>
                    <div class="badge-value">Lebih dari 95%</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Fitur -->
<section class="fitur">
    <div class="fitur-card">
        <div class="fitur-icon">🎯</div>
        <div class="fitur-title">Algoritma Cerdas</div>
        <div class="fitur-desc">Menggunakan metode Weighted Product yang terbukti secara matematis untuk mengevaluasi berbagai kriteria secara bersamaan.</div>
    </div>
    <div class="fitur-card">
        <div class="fitur-icon">⭐</div>
        <div class="fitur-title">Peringkat Personal</div>
        <div class="fitur-desc">Sesuaikan bobot untuk fasilitas, kenyamanan, harga, jam buka, dan lokasi agar sesuai dengan kebutuhan spesifik kamu.</div>
    </div>
    <div class="fitur-card">
        <div class="fitur-icon">⚡</div>
        <div class="fitur-title">Hasil Instan</div>
        <div class="fitur-desc">Dapatkan peringkat 3 teratas langsung dengan skor terperinci yang menjelaskan mengapa sebuah kafe direkomendasikan.</div>
    </div>
</section>

<!-- Tim -->
<section class="tim">
    <div class="tim-card">
        <div class="tim-title">⭐ TIM PENGEMBANG KELOMPOK 9 ⭐</div>
        <div class="tim-list">
            <div class="tim-item">
                <span>Dhyva Aulia Hendri</span>
                <span class="tim-nim">2411521001</span>
            </div>
            <div class="tim-item">
                <span>Arifah Huwaina Azre</span>
                <span class="tim-nim">2411521003</span>
            </div>
            <div class="tim-item">
                <span>Zahra Aulia Nasution</span>
                <span class="tim-nim">2411521015</span>
            </div>
            <div class="tim-item">
                <span>Nur Hazizah Welyazhari</span>
                <span class="tim-nim">2411522039</span>
            </div>
        </div>
    </div>
</section>

</body>
</html>