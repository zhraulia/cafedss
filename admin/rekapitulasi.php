<?php
session_start();
$pageTitle = "Rekapitulasi Hasil Analisis";
$activePage = "rekapitulasi";
require_once '../config/database.php';

// Export CSV
if (isset($_GET['export'])) {
    $data = $pdo->query("
        SELECT a.id, u.nama as pengguna, a.tanggal, c.nama_cafe, ha.vektor_v
        FROM analisis a
        LEFT JOIN users u ON a.user_id = u.id
        JOIN hasil_analisis ha ON a.id = ha.analisis_id
        JOIN cafe c ON ha.cafe_id = c.id
        WHERE ha.ranking = 1
        ORDER BY a.tanggal DESC
    ")->fetchAll();

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="rekapitulasi.csv"');
    $f = fopen('php://output', 'w');
    fputcsv($f, ['ID Sesi', 'Pengguna', 'Tanggal', 'Rekomendasi #1', 'Skor V']);
    foreach ($data as $d) {
        fputcsv($f, [
            'RC-' . str_pad($d['id'], 4, '0', STR_PAD_LEFT),
            $d['pengguna'] ?? 'Tamu (Guest)',
            date('d M Y', strtotime($d['tanggal'])),
            $d['nama_cafe'],
            number_format($d['vektor_v'] * 100, 1) . '%'
        ]);
    }
    fclose($f);
    exit;
}

// Data rekap
$rekap = $pdo->query("
    SELECT a.id, u.nama as pengguna, a.tanggal, a.is_tamu, c.nama_cafe, ha.vektor_v
    FROM analisis a
    LEFT JOIN users u ON a.user_id = u.id
    JOIN hasil_analisis ha ON a.id = ha.analisis_id
    JOIN cafe c ON ha.cafe_id = c.id
    WHERE ha.ranking = 1
    ORDER BY a.tanggal DESC
")->fetchAll();

// Statistik
$topRekomen = $pdo->query("
    SELECT c.nama_cafe, COUNT(*) as total
    FROM hasil_analisis ha JOIN cafe c ON ha.cafe_id = c.id
    WHERE ha.ranking = 1
    GROUP BY ha.cafe_id ORDER BY total DESC LIMIT 1
")->fetch();

$rataV = $pdo->query("SELECT AVG(vektor_v) as rata FROM hasil_analisis WHERE ranking = 1")->fetch();

include 'includes/header_admin.php';
?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">
    <div class="stat-card">
        <div class="stat-icon">🏆</div>
        <div>
            <div class="stat-label">Rekomendasi Terbanyak</div>
            <div class="stat-value"><?= $topRekomen['nama_cafe'] ?? '-' ?></div>
            <?php if ($topRekomen): ?>
            <div style="font-size:12px;color:#F97316">Direkomendasikan <?= $topRekomen['total'] ?>x</div>
            <?php endif; ?>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📈</div>
        <div>
            <div class="stat-label">Rata-rata Skor Tertinggi</div>
            <div class="stat-value"><?= $rataV ? number_format($rataV['rata']*100, 1).'%' : '-' ?></div>
        </div>
    </div>
</div>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
        <div class="card-title">📋 Data Historis Perhitungan</div>
        <a href="rekapitulasi.php?export=1" class="btn-primary" style="font-size:13px">⬇ Ekspor CSV</a>
    </div>

    <?php if (empty($rekap)): ?>
        <p style="color:#6b7280;font-size:13px">Belum ada data analisis.</p>
    <?php else: ?>
    <table class="tabel-admin">
        <thead>
            <tr>
                <th>ID Sesi</th>
                <th>Pengguna</th>
                <th>Tanggal Analisis</th>
                <th>Rekomendasi (Top 1)</th>
                <th>Skor V</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rekap as $r): ?>
            <tr>
                <td style="color:#F97316;font-weight:600">RC-<?= str_pad($r['id'], 4, '0', STR_PAD_LEFT) ?></td>
                <td><?= $r['is_tamu'] ? 'Tamu (Guest)' : ($r['pengguna'] ?? '-') ?></td>
                <td><?= date('d M Y', strtotime($r['tanggal'])) ?></td>
                <td><span class="badge-cafe"><?= $r['nama_cafe'] ?></span></td>
                <td><strong><?= number_format($r['vektor_v']*100, 1) ?>%</strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php include 'includes/footer_admin.php'; ?>