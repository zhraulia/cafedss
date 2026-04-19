<?php
session_start();
$pageTitle = "Analisis WP";
$activePage = "analisis";
require_once '../config/database.php';

$kriteria = $pdo->query("SELECT * FROM kriteria ORDER BY id")->fetchAll();

$labelBobot = ['', 'Tidak Penting', 'Kurang Penting', 'Cukup Penting', 'Penting', 'Sangat Penting'];

include '../includes/header_user.php';
?>

<form method="POST" action="proses_analisis.php">
<div class="analisis-card">
    <div class="analisis-header">
        <div class="analisis-icon">≔</div>
        <div class="analisis-title">Bobot Preferensi</div>
    </div>
    <p class="analisis-subtitle">Sesuaikan penggeser di bawah ini untuk menunjukkan seberapa penting setiap kriteria bagi kamu.</p>

    <?php foreach ($kriteria as $k): ?>
    <div class="kriteria-item">
        <div class="kriteria-header">
            <div>
                <span class="kriteria-nama"><?= $k['nama_kriteria'] ?></span>
                <span class="badge-<?= $k['atribut'] ?>"><?= strtoupper($k['atribut']) ?></span>
            </div>
            <div class="kriteria-selected" id="label-<?= $k['id'] ?>"><?= $labelBobot[$k['bobot_default']] ?></div>
        </div>
        <p class="kriteria-desc">Pilih tingkat kepentingan untuk <?= strtolower($k['nama_kriteria']) ?>.</p>
        
        <div class="slider-labels">
            <?php foreach (array_slice($labelBobot, 1) as $label): ?>
                <span><?= $label ?></span>
            <?php endforeach; ?>
        </div>
        
        <input type="range" name="bobot[<?= $k['id'] ?>]" min="1" max="5" 
               value="<?= $k['bobot_default'] ?>"
               oninput="updateLabel(<?= $k['id'] ?>, this.value)">
    </div>
    <?php endforeach; ?>
</div>

<div style="overflow:hidden;margin-bottom:40px">
    <button type="submit" class="btn-hitung">Hitung Rekomendasi →</button>
</div>
</form>

<script>
const labels = ['', 'Tidak Penting', 'Kurang Penting', 'Cukup Penting', 'Penting', 'Sangat Penting'];
function updateLabel(id, val) {
    document.getElementById('label-' + id).textContent = labels[val];
}
</script>

<?php include '../includes/footer_user.php'; ?>