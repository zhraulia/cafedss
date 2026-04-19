<?php
session_start();
require_once '../config/database.php';

$bobotInput = $_POST['bobot'] ?? [];
$kriteria = $pdo->query("SELECT * FROM kriteria ORDER BY id")->fetchAll();
$cafes = $pdo->query("SELECT c.*, GROUP_CONCAT(f.nama_fasilitas SEPARATOR ', ') as fasilitas FROM cafe c LEFT JOIN fasilitas_cafe f ON c.id = f.cafe_id GROUP BY c.id")->fetchAll();
$nilaiAll = $pdo->query("SELECT * FROM nilai_cafe")->fetchAll();

$matrix = [];
foreach ($nilaiAll as $n) {
    $matrix[$n['cafe_id']][$n['kriteria_id']] = $n['nilai'];
}

// Normalisasi bobot
$totalBobot = array_sum($bobotInput);
$bobotNorm = [];
foreach ($kriteria as $k) {
    $w = ($bobotInput[$k['id']] ?? $k['bobot_default']) / $totalBobot;
    $bobotNorm[$k['id']] = ($k['atribut'] == 'cost') ? -$w : $w;
}

// Hitung S
$vektorS = [];
foreach ($cafes as $cafe) {
    $s = 1;
    foreach ($kriteria as $k) {
        $nilai = $matrix[$cafe['id']][$k['id']] ?? 1;
        $s *= pow($nilai, $bobotNorm[$k['id']]);
    }
    $vektorS[$cafe['id']] = $s;
}

// Hitung V
$totalS = array_sum($vektorS);
$vektorV = [];
foreach ($vektorS as $id => $s) {
    $vektorV[$id] = $s / $totalS;
}

arsort($vektorV);
$ranking = array_keys($vektorV);

// Simpan ke database
$userId = $_SESSION['user_id'] ?? null;
$isTamu = $userId ? 0 : 1;

$stmt = $pdo->prepare("INSERT INTO analisis (user_id, is_tamu) VALUES (?, ?)");
$stmt->execute([$userId, $isTamu]);
$analisisId = $pdo->lastInsertId();

// Simpan bobot
foreach ($bobotInput as $kriteriaId => $bobot) {
    $stmt = $pdo->prepare("INSERT INTO bobot_analisis (analisis_id, kriteria_id, bobot) VALUES (?, ?, ?)");
    $stmt->execute([$analisisId, $kriteriaId, $bobot]);
}

// Simpan hasil
$rank = 1;
foreach ($ranking as $cafeId) {
    $stmt = $pdo->prepare("INSERT INTO hasil_analisis (analisis_id, cafe_id, vektor_s, vektor_v, ranking) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$analisisId, $cafeId, $vektorS[$cafeId], $vektorV[$cafeId], $rank]);
    $rank++;
}

// Log aktivitas
if ($userId) {
    $stmt = $pdo->prepare("INSERT INTO aktivitas_log (user_id, deskripsi, role_aktor) VALUES (?, 'Melakukan analisis preferensi', 'mahasiswa')");
    $stmt->execute([$userId]);
}

$_SESSION['analisis_id'] = $analisisId;
header("Location: hasil.php?id=$analisisId");
exit;