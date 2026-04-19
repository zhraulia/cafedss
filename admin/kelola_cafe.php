<?php
session_start();
$pageTitle = "Manajemen Data Cafe";
$activePage = "kelola_cafe";
require_once '../config/database.php';

// Hapus cafe
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $pdo->prepare("DELETE FROM fasilitas_cafe WHERE cafe_id = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM nilai_cafe WHERE cafe_id = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM cafe WHERE id = ?")->execute([$id]);
    header("Location: kelola_cafe.php?success=hapus");
    exit;
}

// Tambah / Edit cafe
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id            = $_POST['id'] ?? null;
    $nama          = $_POST['nama_cafe'];
    $alamat        = $_POST['alamat'];
    $deskripsi     = $_POST['deskripsi'];
    $jam           = $_POST['jam_operasional'];
    $foto          = $_POST['foto_url'];
    $fasilitas     = $_POST['fasilitas'] ?? [];
    $nilai         = $_POST['nilai'] ?? [];

    if ($id) {
        // Update
        $stmt = $pdo->prepare("UPDATE cafe SET nama_cafe=?, alamat=?, deskripsi=?, jam_operasional=?, foto_url=? WHERE id=?");
        $stmt->execute([$nama, $alamat, $deskripsi, $jam, $foto, $id]);
        $cafeId = $id;
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO cafe (nama_cafe, alamat, deskripsi, jam_operasional, foto_url) VALUES (?,?,?,?,?)");
        $stmt->execute([$nama, $alamat, $deskripsi, $jam, $foto]);
        $cafeId = $pdo->lastInsertId();
    }

    // Update fasilitas
    $pdo->prepare("DELETE FROM fasilitas_cafe WHERE cafe_id = ?")->execute([$cafeId]);
    foreach ($fasilitas as $f) {
        if (trim($f)) {
            $pdo->prepare("INSERT INTO fasilitas_cafe (cafe_id, nama_fasilitas) VALUES (?,?)")->execute([$cafeId, trim($f)]);
        }
    }

    // Update nilai kriteria
    $pdo->prepare("DELETE FROM nilai_cafe WHERE cafe_id = ?")->execute([$cafeId]);
    foreach ($nilai as $kriteriaId => $val) {
        $pdo->prepare("INSERT INTO nilai_cafe (cafe_id, kriteria_id, nilai) VALUES (?,?,?)")->execute([$cafeId, $kriteriaId, $val]);
    }

    header("Location: kelola_cafe.php?success=simpan");
    exit;
}

$cafes    = $pdo->query("SELECT c.*, GROUP_CONCAT(f.nama_fasilitas SEPARATOR ', ') as fasilitas FROM cafe c LEFT JOIN fasilitas_cafe f ON c.id = f.cafe_id GROUP BY c.id")->fetchAll();
$kriteria = $pdo->query("SELECT * FROM kriteria ORDER BY id")->fetchAll();
$nilaiAll = $pdo->query("SELECT * FROM nilai_cafe")->fetchAll();
$matrix   = [];
foreach ($nilaiAll as $n) {
    $matrix[$n['cafe_id']][$n['kriteria_id']] = $n['nilai'];
}

// Edit mode
$editCafe = null;
$editFasilitas = [];
$editNilai = [];
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM cafe WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editCafe = $stmt->fetch();
    $stmt = $pdo->prepare("SELECT nama_fasilitas FROM fasilitas_cafe WHERE cafe_id = ?");
    $stmt->execute([$_GET['edit']]);
    $editFasilitas = array_column($stmt->fetchAll(), 'nama_fasilitas');
    $stmt = $pdo->prepare("SELECT * FROM nilai_cafe WHERE cafe_id = ?");
    $stmt->execute([$_GET['edit']]);
    foreach ($stmt->fetchAll() as $n) {
        $editNilai[$n['kriteria_id']] = $n['nilai'];
    }
}

include 'includes/header_admin.php';
?>

<?php if (isset($_GET['success'])): ?>
<div class="alert-success">✅ Data berhasil <?= $_GET['success'] == 'hapus' ? 'dihapus' : 'disimpan' ?>!</div>
<?php endif; ?>

<!-- Form Tambah/Edit -->
<div class="card" style="margin-bottom:20px">
    <div class="card-title"><?= $editCafe ? '✏️ Edit Cafe' : '➕ Tambah Cafe Baru' ?></div>
    <form method="POST">
        <?php if ($editCafe): ?>
            <input type="hidden" name="id" value="<?= $editCafe['id'] ?>">
        <?php endif; ?>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px">
            <div>
                <label class="form-label">Nama Cafe</label>
                <input type="text" name="nama_cafe" class="form-input" required value="<?= $editCafe['nama_cafe'] ?? '' ?>">
            </div>
            <div>
                <label class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-input" required value="<?= $editCafe['alamat'] ?? '' ?>">
            </div>
            <div>
                <label class="form-label">Jam Operasional</label>
                <input type="text" name="jam_operasional" class="form-input" placeholder="08:00 - 22:00" value="<?= $editCafe['jam_operasional'] ?? '' ?>">
            </div>
            <div>
                <label class="form-label">URL Foto</label>
                <input type="text" name="foto_url" class="form-input" placeholder="assets/img/cafe.jpg" value="<?= $editCafe['foto_url'] ?? '' ?>">
            </div>
        </div>
        <div style="margin-bottom:12px">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-input" rows="3"><?= $editCafe['deskripsi'] ?? '' ?></textarea>
        </div>
        <div style="margin-bottom:12px">
            <label class="form-label">Fasilitas (pisah dengan koma)</label>
            <input type="text" name="fasilitas[]" class="form-input" placeholder="Wi-Fi, AC, Printer" value="<?= implode(', ', $editFasilitas) ?>">
        </div>
        <div style="margin-bottom:16px">
            <label class="form-label">Nilai Kriteria (1-5)</label>
            <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:8px">
                <?php foreach ($kriteria as $k): ?>
                <div>
                    <label style="font-size:12px;color:#6b7280"><?= $k['nama_kriteria'] ?></label>
                    <input type="number" name="nilai[<?= $k['id'] ?>]" min="1" max="5" 
                           class="form-input" value="<?= $editNilai[$k['id']] ?? 3 ?>">
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <button type="submit" class="btn-primary"><?= $editCafe ? '💾 Simpan Perubahan' : '➕ Tambah Cafe' ?></button>
        <?php if ($editCafe): ?>
            <a href="kelola_cafe.php" class="btn-secondary">Batal</a>
        <?php endif; ?>
    </form>
</div>

<!-- Tabel Cafe -->
<div class="card">
    <div class="card-title">🏠 Daftar Cafe</div>
    <table class="tabel-admin">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Cafe</th>
                <th>Alamat</th>
                <?php foreach ($kriteria as $k): ?>
                    <th>C<?= $k['id'] ?></th>
                <?php endforeach; ?>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cafes as $i => $c): ?>
            <tr>
                <td>#<?= $i+1 ?></td>
                <td>
                    <strong><?= $c['nama_cafe'] ?></strong><br>
                    <small style="color:#F97316"><?= $c['fasilitas'] ?></small>
                </td>
                <td><?= $c['alamat'] ?></td>
                <?php foreach ($kriteria as $k): ?>
                    <td><span class="nilai-badge"><?= $matrix[$c['id']][$k['id']] ?? '-' ?></span></td>
                <?php endforeach; ?>
                <td>
                    <a href="kelola_cafe.php?edit=<?= $c['id'] ?>" class="btn-edit">Edit</a>
                    <a href="kelola_cafe.php?hapus=<?= $c['id'] ?>" class="btn-hapus" 
                       onclick="return confirm('Yakin hapus cafe ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer_admin.php'; ?>