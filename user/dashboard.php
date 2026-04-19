<?php
session_start();
$pageTitle = "Dashboard";
$activePage = "dashboard";
require_once '../config/database.php';

// Ambil data cafe
$stmt = $pdo->query("SELECT COUNT(*) as total FROM cafe");
$totalCafe = $stmt->fetch()['total'];

// Ambil kriteria
$stmt = $pdo->query("SELECT COUNT(*) as total FROM kriteria");
$totalKriteria = $stmt->fetch()['total'];

// Hitung WP dengan bobot default untuk rekomendasi
$kriteria = $pdo->query("SELECT * FROM kriteria ORDER BY id")->fetchAll();
$cafes = $pdo->query("SELECT c.*, GROUP_CONCAT(f.nama_fasilitas SEPARATOR ', ') as fasilitas FROM cafe c LEFT JOIN fasilitas_cafe f ON c.id = f.cafe_id GROUP BY c.id")->fetchAll();
$nilaiAll = $pdo->query("SELECT * FROM nilai_cafe")->fetchAll();

// Buat matrix nilai
$matrix = [];
foreach ($nilaiAll as $n) {
    $matrix[$n['cafe_id']][$n['kriteria_id']] = $n['nilai'];
}

// Normalisasi bobot
$totalBobot = array_sum(array_column($kriteria, 'bobot_default'));
$bobotNorm = [];
foreach ($kriteria as $k) {
    $w = $k['bobot_default'] / $totalBobot;
    $bobotNorm[$k['id']] = ($k['atribut'] == 'cost') ? -$w : $w;
}

// Hitung Vektor S
$vektorS = [];
foreach ($cafes as $cafe) {
    $s = 1;
    foreach ($kriteria as $k) {
        $nilai = $matrix[$cafe['id']][$k['id']] ?? 1;
        $s *= pow($nilai, $bobotNorm[$k['id']]);
    }
    $vektorS[$cafe['id']] = $s;
}

// Hitung Vektor V
$totalS = array_sum($vektorS);
$vektorV = [];
foreach ($vektorS as $id => $s) {
    $vektorV[$id] = $s / $totalS;
}

// Urutkan
arsort($vektorV);
$ranking = array_keys($vektorV);

// Cafe terbaik
$bestId = $ranking[0];
$bestCafe = null;
foreach ($cafes as $c) {
    if ($c['id'] == $bestId) { $bestCafe = $c; break; }
}

// Top 3
$top3 = array_slice($ranking, 0, 3);

// Riwayat
$riwayat = [];
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT a.*, c.nama_cafe FROM analisis a JOIN hasil_analisis ha ON a.id = ha.analisis_id JOIN cafe c ON ha.cafe_id = c.id WHERE a.user_id = ? AND ha.ranking = 1 ORDER BY a.tanggal DESC LIMIT 5");
    $stmt->execute([$_SESSION['user_id']]);
    $riwayat = $stmt->fetchAll();
}

include '../includes/header_user.php';
?>

<p style="font-size:14px;color:#6b7280;margin-bottom:20px">Selamat Datang!</p>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🏠</div>
        <div>
            <div class="stat-label">Total Cafe Tersedia</div>
            <div class="stat-value"><?= $totalCafe ?> Alternatif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🏆</div>
        <div>
            <div class="stat-label">Terbaik Hari Ini</div>
            <div class="stat-value"><?= $bestCafe['nama_cafe'] ?></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">≔</div>
        <div>
            <div class="stat-label">Kriteria Evaluasi</div>
            <div class="stat-value"><?= $totalKriteria ?> Kriteria</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 280px;gap:20px;margin-bottom:20px">
    <!-- Rekomendasi -->
    <div class="rekomendasi-card">
        <div class="badge-rekomendasi">● REKOMENDASI TERBAIK HARI INI</div>
        <h2><?= $bestCafe['nama_cafe'] ?></h2>
        <p>Berdasarkan bobot bawaan sistem (default), cafe ini menempati urutan pertama dengan keseimbangan fasilitas, harga, dan kenyamanan terbaik.</p>
        <div class="rekomendasi-footer">
            <div class="skor-badge">
                <div class="skor-label">SKOR WP (V-VALUE)</div>
                <div class="skor-value"><?= number_format($vektorV[$bestId] * 100, 1) ?>%</div>
            </div>
            <a href="ringkasan.php?id=<?= $bestId ?>" class="btn-detail">Lihat Detail ›</a>
        </div>
    </div>

    <!-- Riwayat -->
    <div class="riwayat-card">
        <div class="section-title" style="margin-bottom:12px">🕐 Riwayat Analisis</div>
        <?php if (empty($riwayat)): ?>
            <div class="riwayat-empty">
                <p>Belum ada riwayat.<br>Silakan login atau lakukan analisis terlebih dahulu.</p>
                <a href="/cafedss/index.php" class="btn-login-link">Login Sekarang</a>
            </div>
        <?php else: ?>
            <?php foreach ($riwayat as $r): ?>
                <div style="padding:8px 0;border-bottom:1px solid #f3f4f6;font-size:13px">
                    <strong><?= $r['nama_cafe'] ?></strong><br>
                    <span style="color:#6b7280"><?= date('d M Y', strtotime($r['tanggal'])) ?></span>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Top 3 -->
<div class="section-header">
    <div class="section-title">Top 3 Alternatif</div>
    <a href="analisis.php" class="section-link">Analisis Kustom →</a>
</div>
<div class="top3-grid">
    <?php foreach ($top3 as $i => $id): ?>
        <?php $cafe = null; foreach ($cafes as $c) { if ($c['id'] == $id) { $cafe = $c; break; } } ?>
        <div class="top3-card">
            <div class="top3-rank">#<?= $i+1 ?> &nbsp; <span style="font-size:16px;font-weight:800"><?= number_format($vektorV[$id]*100,1) ?>%</span></div>
            <div class="top3-nama"><?= $cafe['nama_cafe'] ?></div>
            <div class="top3-alamat">📍 <?= $cafe['alamat'] ?></div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Cara Penggunaan -->
<div class="cara-card">
    <h3>Cara Penggunaan Sistem</h3>
    <p>Tiga langkah mudah menemukan rekomendasi cafe yang paling pas untuk kebutuhan nugas dan kerja kelompokmu.</p>
    <div class="cara-grid">
        <div class="cara-item">
            <div class="cara-num">1</div>
            <div class="cara-icon">📋</div>
            <div class="cara-title">Isi Kuesioner</div>
            <div class="cara-desc">Tentukan tingkat kepentingan kriteria seperti harga, jarak, dan fasilitas sesuai prioritasmu.</div>
        </div>
        <div class="cara-item">
            <div class="cara-num">2</div>
            <div class="cara-icon">📊</div>
            <div class="cara-title">Proses Analisis</div>
            <div class="cara-desc">Sistem membandingkan cafe secara otomatis menggunakan metode Weighted Product.</div>
        </div>
        <div class="cara-item">
            <div class="cara-num">3</div>
            <div class="cara-icon">🏆</div>
            <div class="cara-title">Lihat Hasil</div>
            <div class="cara-desc">Dapatkan rekomendasi cafe terbaik lengkap dengan peringkat dan skor kecocokan.</div>
        </div>
    </div>
</div>

<?php include '../includes/footer_user.php'; ?>