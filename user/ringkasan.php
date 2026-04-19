<?php
session_start();
$pageTitle = "Ringkasan";
$activePage = "hasil";
require_once '../config/database.php';

$cafeId = $_GET['id'] ?? null;
$analisisId = $_GET['analisis'] ?? $_SESSION['analisis_id'] ?? null;

if (!$cafeId) { header("Location: hasil.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM cafe WHERE id = ?");
$stmt->execute([$cafeId]);
$cafe = $stmt->fetch();

$stmt = $pdo->prepare("SELECT nama_fasilitas FROM fasilitas_cafe WHERE cafe_id = ?");
$stmt->execute([$cafeId]);
$fasilitas = $stmt->fetchAll();

$kriteria = $pdo->query("SELECT * FROM kriteria ORDER BY id")->fetchAll();

$stmt = $pdo->prepare("SELECT nc.*, k.nama_kriteria FROM nilai_cafe nc JOIN kriteria k ON nc.kriteria_id = k.id WHERE nc.cafe_id = ?");
$stmt->execute([$cafeId]);
$nilaiCafe = $stmt->fetchAll();

include '../includes/header_user.php';
?>

<a href="hasil.php<?= $analisisId ? '?id='.$analisisId : '' ?>" class="btn-kembali">← Kembali ke Hasil</a>

<!-- Hero -->
<div class="ringkasan-hero">
    <?php if ($cafe['foto_url']): ?>
        <img src="/cafedss/<?= $cafe['foto_url'] ?>" alt="<?= $cafe['nama_cafe'] ?>">
    <?php else: ?>
        <div style="width:100%;height:100%;background:linear-gradient(135deg,#F97316,#111827)"></div>
    <?php endif; ?>
    <div class="ringkasan-hero-text">
        <h2><?= $cafe['nama_cafe'] ?></h2>
        <p>📍 <?= $cafe['alamat'] ?></p>
    </div>
</div>

<!-- Body -->
<div class="ringkasan-body">
    <div class="info-utama-card">
        <h3 class="deskripsi-title" style="margin-bottom:14px">Informasi Utama</h3>
        <div class="info-grid">
            <div class="info-box">
                <div class="info-box-label">JAM OPERASIONAL</div>
                <div class="info-box-value">⏰ <?= $cafe['jam_operasional'] ?></div>
            </div>
            <div class="info-box">
                <div class="info-box-label">FASILITAS</div>
                <div class="info-box-value">📶 <?= implode(', ', array_column($fasilitas, 'nama_fasilitas')) ?></div>
            </div>
        </div>
        <h3 class="deskripsi-title">Deskripsi</h3>
        <p class="deskripsi-text"><?= $cafe['deskripsi'] ?></p>
    </div>

    <div class="skor-card">
        <div class="skor-card-title">⭐ Skor Kriteria (WP)</div>
        <?php foreach ($nilaiCafe as $n): ?>
        <div class="skor-item">
            <div class="skor-item-header">
                <span><?= $n['nama_kriteria'] ?></span>
                <span><?= round($n['nilai']) ?> / 5</span>
            </div>
            <div class="skor-bar">
                <div class="skor-bar-fill" style="width:<?= ($n['nilai']/5)*100 ?>%"></div>
            </div>
        </div>
        <?php endforeach; ?>
        <a href="analisis.php" class="btn-bandingkan">Bandingkan via Analisis</a>
    </div>
</div>

<?php include '../includes/footer_user.php'; ?>