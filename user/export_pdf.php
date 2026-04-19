<?php
session_start();
require_once '../config/database.php';

$analisisId = $_GET['id'] ?? $_SESSION['analisis_id'] ?? null;
if (!$analisisId) { header("Location: analisis.php"); exit; }

$hasil = $pdo->prepare("SELECT ha.*, c.nama_cafe FROM hasil_analisis ha JOIN cafe c ON ha.cafe_id = c.id WHERE ha.analisis_id = ? ORDER BY ha.ranking");
$hasil->execute([$analisisId]);
$hasilList = $hasil->fetchAll();

$bobotStmt = $pdo->prepare("SELECT ba.bobot, k.nama_kriteria FROM bobot_analisis ba JOIN kriteria k ON ba.kriteria_id = k.id WHERE ba.analisis_id = ?");
$bobotStmt->execute([$analisisId]);
$bobotList = $bobotStmt->fetchAll();

$totalBobot = array_sum(array_column($bobotList, 'bobot'));
$best = $hasilList[0] ?? null;
$nama = $_SESSION['nama'] ?? 'Mahasiswa Tamu';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan CafeDSS</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; color: #111; }
        h1 { text-align: center; font-size: 20px; margin-bottom: 4px; }
        .subtitle { text-align: center; color: #666; font-size: 13px; margin-bottom: 24px; }
        hr { border: none; border-top: 2px solid #F97316; margin-bottom: 24px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .section-title { font-weight: 700; font-size: 13px; text-transform: uppercase; margin-bottom: 8px; }
        .info-row { font-size: 13px; margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #f3f4f6; padding: 10px; text-align: left; font-size: 13px; }
        td { padding: 10px; font-size: 13px; border-bottom: 1px solid #f3f4f6; }
        .rank1 { font-weight: 700; color: #F97316; }
        .kesimpulan { background: #fff7ed; border-left: 4px solid #F97316; padding: 14px; font-size: 13px; font-style: italic; }
        .footer { text-align: center; font-size: 11px; color: #9ca3af; margin-top: 40px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="text-align:center;margin-bottom:20px">
        <button onclick="window.print()" style="background:#F97316;color:white;border:none;padding:10px 24px;border-radius:8px;font-size:14px;cursor:pointer">🖨 Cetak / Simpan PDF</button>
        <a href="hasil.php?id=<?= $analisisId ?>" style="margin-left:12px;color:#6b7280;font-size:13px">← Kembali</a>
    </div>

    <h1>LAPORAN REKOMENDASI CAFE</h1>
    <p class="subtitle">Decision Support System (DSS) - Metode Weighted Product</p>
    <hr>

    <div class="grid">
        <div>
            <div class="section-title">Informasi Pengguna</div>
            <div class="info-row">Nama &nbsp;&nbsp;&nbsp;: <?= $nama ?></div>
            <div class="info-row">Tanggal : <?= date('d F Y') ?></div>
        </div>
        <div>
            <div class="section-title">Preferensi Bobot</div>
            <?php foreach ($bobotList as $b): ?>
                <div class="info-row"><?= $b['nama_kriteria'] ?> <strong style="float:right"><?= $b['bobot'] ?> / 5</strong></div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="section-title">Hasil Perankingan (V-Value)</div>
    <table>
        <tr><th>Rank</th><th>Nama Cafe</th><th>Nilai V</th></tr>
        <?php foreach ($hasilList as $h): ?>
        <tr>
            <td><?= $h['ranking'] == 1 ? '<span class="rank1">1 ✓</span>' : $h['ranking'] ?></td>
            <td class="<?= $h['ranking']==1 ? 'rank1' : '' ?>"><?= $h['nama_cafe'] ?></td>
            <td><?= number_format($h['vektor_v']*100, 2) ?>%</td>
        </tr>
        <?php endforeach; ?>
    </table>

    <?php if ($best): ?>
    <div class="kesimpulan">
        <strong>Kesimpulan:</strong> Berdasarkan perhitungan metode Weighted Product, alternatif terbaik yang direkomendasikan adalah <strong><?= $best['nama_cafe'] ?></strong> dengan persentase kecocokan <strong><?= number_format($best['vektor_v']*100, 2) ?>%</strong> terhadap preferensi yang diberikan.
    </div>
    <?php endif; ?>

    <div class="footer">Dokumen ini di-generate otomatis oleh sistem CafeDSS.</div>
</body>
</html>