<?php
session_start();
// Proteksi: tamu boleh akses, tapi tandai
$isTamu = !isset($_SESSION['user_id']);
$pageTitle = "Admin Portal";
$activePage = "dashboard";
require_once '../config/database.php';

// Total cafe
$totalCafe = $pdo->query("SELECT COUNT(*) FROM cafe")->fetchColumn();

// Total analisis
$totalAnalisis = $pdo->query("SELECT COUNT(*) FROM analisis")->fetchColumn();

// Cafe paling sering jadi #1
$topCafe = $pdo->query("
    SELECT c.nama_cafe, COUNT(*) as total 
    FROM hasil_analisis ha 
    JOIN cafe c ON ha.cafe_id = c.id 
    WHERE ha.ranking = 1 
    GROUP BY ha.cafe_id 
    ORDER BY total DESC 
    LIMIT 1
")->fetch();

// Aktivitas terbaru
$aktivitas = $pdo->query("
    SELECT al.*, u.nama 
    FROM aktivitas_log al 
    LEFT JOIN users u ON al.user_id = u.id 
    ORDER BY al.created_at DESC 
    LIMIT 4
")->fetchAll();

// Data grafik ranking cafe
$grafikData = $pdo->query("
    SELECT c.nama_cafe, COUNT(*) as total 
    FROM hasil_analisis ha 
    JOIN cafe c ON ha.cafe_id = c.id 
    WHERE ha.ranking = 1 
    GROUP BY ha.cafe_id 
    ORDER BY total DESC
")->fetchAll();

// Insight kriteria paling populer
$insightKriteria = $pdo->query("
    SELECT k.nama_kriteria, AVG(ba.bobot) as rata 
    FROM bobot_analisis ba 
    JOIN kriteria k ON ba.kriteria_id = k.id 
    GROUP BY ba.kriteria_id 
    ORDER BY rata DESC 
    LIMIT 2
")->fetchAll();

include 'includes/header_admin.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🏠</div>
        <div>
            <div class="stat-label">Total Alternatif (Cafe)</div>
            <div class="stat-value"><?= $totalCafe ?></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📋</div>
        <div>
            <div class="stat-label">Total Analisis Selesai</div>
            <div class="stat-value"><?= $totalAnalisis ?></div>
        </div>
    </div>
    <?php if ($topCafe): ?>
    <div class="stat-card stat-highlight">
        <div class="stat-icon">⭐</div>
        <div>
            <div class="stat-label">Paling Sering #1</div>
            <div class="stat-value"><?= $topCafe['nama_cafe'] ?></div>
        </div>
    </div>
    <?php endif; ?>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">
    <!-- Insight -->
    <div class="card">
        <div class="card-title">📈 Insight Pengguna</div>
        <?php if (!empty($insightKriteria)): ?>
        <p style="font-size:13px;color:#6b7280;margin-bottom:8px">
            Berdasarkan data minggu ini, pengguna paling sering memilih kriteria 
            <?php foreach ($insightKriteria as $i => $ins): ?>
                <strong style="color:#F97316"><?= $ins['nama_kriteria'] ?></strong><?= $i < count($insightKriteria)-1 ? ' dan ' : '' ?>
            <?php endforeach; ?>
            sebagai faktor <strong>Sangat Penting</strong>.
        </p>
        <?php else: ?>
        <p style="font-size:13px;color:#6b7280">Belum ada data analisis.</p>
        <?php endif; ?>
    </div>

    <!-- Grafik -->
    <div class="card">
        <div class="card-title">📊 Grafik Ranking Cafe (Default)</div>
        <canvas id="grafikCafe" height="120"></canvas>
    </div>
</div>

<!-- Aktivitas Terbaru -->
<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
        <div class="card-title">🕐 Aktivitas Terbaru</div>
        <a href="rekapitulasi.php" style="font-size:13px;color:#F97316">Lihat Semua →</a>
    </div>
    <?php if (empty($aktivitas)): ?>
        <p style="font-size:13px;color:#6b7280">Belum ada aktivitas.</p>
    <?php else: ?>
        <?php foreach ($aktivitas as $a): ?>
        <div class="aktivitas-item">
            <div class="aktivitas-avatar"><?= strtoupper(substr($a['role_aktor'] ?? 'T', 0, 1)) ?></div>
            <div class="aktivitas-info">
                <div class="aktivitas-desc"><?= $a['deskripsi'] ?></div>
                <div class="aktivitas-nama"><?= $a['nama'] ?? 'Tamu (Guest)' ?></div>
            </div>
            <div class="aktivitas-waktu"><?= date('d M Y H:i', strtotime($a['created_at'])) ?></div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('grafikCafe').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($grafikData, 'nama_cafe')) ?>,
        datasets: [{
            label: 'Frekuensi #1',
            data: <?= json_encode(array_column($grafikData, 'total')) ?>,
            backgroundColor: '#F97316',
            borderRadius: 6
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>

<?php include 'includes/footer_admin.php'; ?>