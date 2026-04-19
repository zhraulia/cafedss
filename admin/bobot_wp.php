<?php
session_start();
$pageTitle = "Pengaturan Bobot Bawaan (WP)";
$activePage = "bobot_wp";
require_once '../config/database.php';

// Simpan bobot
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_POST['bobot'] as $id => $val) {
        $pdo->prepare("UPDATE kriteria SET bobot_default = ? WHERE id = ?")->execute([$val, $id]);
    }

    // Log
    $stmt = $pdo->prepare("INSERT INTO aktivitas_log (user_id, deskripsi, role_aktor) VALUES (?, 'Mengubah bobot kriteria', 'admin')");
    $stmt->execute([$_SESSION['user_id']]);

    header("Location: bobot_wp.php?success=1");
    exit;
}

$kriteria = $pdo->query("SELECT * FROM kriteria ORDER BY id")->fetchAll();
$labelBobot = ['', 'Sangat Rendah', 'Rendah', 'Sedang', 'Tinggi', 'Sangat Tinggi'];

include 'includes/header_admin.php';
?>

<?php if (isset($_GET['success'])): ?>
<div class="alert-success">✅ Bobot berhasil disimpan!</div>
<?php endif; ?>

<div class="card">
    <div class="card-title">⚖️ Pengaturan Bobot Bawaan (WP)</div>
    <p style="font-size:13px;color:#6b7280;margin-bottom:16px">Sesuaikan nilai bobot awal untuk perhitungan DSS pengguna baru.</p>

    <div class="alert-info">
        ⚠️ <strong>PANDUAN ADMIN:</strong> Sistem secara otomatis akan mengubah bobot kriteria yang bersifat Cost menjadi nilai negatif saat proses normalisasi. Kamu hanya perlu mengatur nilai kepentingan pada skala positif 1-5.
    </div>

    <form method="POST">
        <?php foreach ($kriteria as $k): ?>
        <div class="bobot-item">
            <div class="bobot-header">
                <span class="kriteria-nama"><?= $k['nama_kriteria'] ?></span>
                <span class="badge-<?= $k['atribut'] ?>"><?= strtoupper($k['atribut']) ?></span>
                <span class="bobot-val" id="val-<?= $k['id'] ?>"><?= $labelBobot[$k['bobot_default']] ?></span>
            </div>
            <div class="slider-labels">
                <?php foreach (array_slice($labelBobot, 1) as $l): ?>
                    <span><?= $l ?></span>
                <?php endforeach; ?>
            </div>
            <input type="range" name="bobot[<?= $k['id'] ?>]" min="1" max="5"
                   value="<?= $k['bobot_default'] ?>"
                   oninput="document.getElementById('val-<?= $k['id'] ?>').textContent = ['','Sangat Rendah','Rendah','Sedang','Tinggi','Sangat Tinggi'][this.value]">
        </div>
        <?php endforeach; ?>
        <button type="submit" class="btn-primary" style="margin-top:16px">💾 Simpan Perubahan</button>
    </form>
</div>

<?php include 'includes/footer_admin.php'; ?>