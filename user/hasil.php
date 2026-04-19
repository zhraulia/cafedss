<?php
session_start();
$pageTitle = "Rekomendasi";
$activePage = "hasil";
require_once '../config/database.php';

$analisisId = $_GET['id'] ?? $_SESSION['analisis_id'] ?? null;

if (!$analisisId) {
    header("Location: analisis.php");
    exit;
}

$hasil = $pdo->prepare("SELECT ha.*, c.nama_cafe, c.alamat, c.jam_operasional, GROUP_CONCAT(f.nama_fasilitas SEPARATOR ', ') as fasilitas FROM hasil_analisis ha JOIN cafe c ON ha.cafe_id = c.id LEFT JOIN fasilitas_cafe f ON c.id = f.cafe_id WHERE ha.analisis_id = ? GROUP BY ha.id ORDER BY ha.ranking");
$hasil->execute([$analisisId]);
$hasilList = $hasil->fetchAll();

$best = $hasilList[0] ?? null;

include '../includes/header_user.php';
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
    <h2 style="font-size:18px;font-weight:700">Rekomendasi</h2>
    <a href="export_pdf.php?id=<?= $analisisId ?>" class="btn-detail-kecil">⬇ Pratinjau PDF</a>
</div>

<?php if ($best): ?>
<!-- Top Rekomendasi -->
<div class="hasil-top-card">
    <div class="hasil-badge">● #1 COCOK UNTUK KAMU</div>
    <h2><?= $best['nama_cafe'] ?></h2>
    <p>Berdasarkan preferensi kamu, cafe ini menawarkan keseimbangan terbaik sesuai prioritasmu.</p>
    <div class="hasil-info">
        <?php if ($best['fasilitas']): ?>
        <div class="info-item">
            <span>📶</span>
            <div><div class="info-label">FASILITAS</div><div class="info-value"><?= $best['fasilitas'] ?></div></div>
        </div>
        <?php endif; ?>
        <div class="info-item">
            <span>📍</span>
            <div><div class="info-label">LOKASI</div><div class="info-value"><?= $best['alamat'] ?></div></div>
        </div>
        <div class="skor-kecocokan"><?= number_format($best['vektor_v']*100, 2) ?>%</div>
        <a href="ringkasan.php?id=<?= $best['cafe_id'] ?>&analisis=<?= $analisisId ?>" class="btn-detail">Lihat Detail ›</a>
    </div>
</div>
<?php endif; ?>

<!-- Tabel Semua -->
<div class="tabel-hasil">
    <div class="tabel-header">
        <div class="tabel-title">Semua Alternatif Diurutkan</div>
        <div class="tabel-sort">Diurutkan berdasarkan Nilai V</div>
    </div>

    <?php foreach ($hasilList as $h): ?>
    <div class="cafe-row">
        <div class="rank-badge"><?= $h['ranking'] ?></div>
        <div class="cafe-info">
            <div class="cafe-nama"><?= $h['nama_cafe'] ?> <?= $h['ranking']==1 ? '✓' : '' ?></div>
            <div class="cafe-alamat">📍 <?= $h['alamat'] ?></div>
            <?php if ($h['fasilitas']): ?>
            <div class="cafe-fasilitas">
                <?php foreach (explode(', ', $h['fasilitas']) as $f): ?>
                    <span class="tag-fasilitas"><?= trim($f) ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        <div class="cafe-skor">
            <div class="skor-persen"><?= number_format($h['vektor_v']*100, 2) ?>%</div>
            <div class="skor-detail">S=<?= number_format($h['vektor_s'],3) ?></div>
        </div>
        <a href="ringkasan.php?id=<?= $h['cafe_id'] ?>&analisis=<?= $analisisId ?>" class="btn-detail-kecil">Detail ›</a>
    </div>
    <?php endforeach; ?>
</div>

<?php include '../includes/footer_user.php'; ?>