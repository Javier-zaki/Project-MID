<?php
require 'includes/config.php';

$prefixJenis = ['siswa' => 'SK', 'guru' => 'GR', 'staf' => 'SS'];
$labelJenis  = ['siswa' => 'Siswa', 'guru' => 'Guru', 'staf' => 'Staf Sekolah'];

// Ambil / kunci nomor anggota berikutnya untuk suatu jenis. Counter tidak pernah
// berkurang meski anggota dihapus, sehingga nomor tidak pernah dipakai ulang.
function commitNomorAnggota(PDO $pdo, string $jenis, array $prefixJenis): string {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("SELECT counter FROM anggota_counter WHERE jenis = ? FOR UPDATE");
    $stmt->execute([$jenis]);
    $counter = (int) $stmt->fetchColumn() + 1;
    $upd = $pdo->prepare("UPDATE anggota_counter SET counter = ? WHERE jenis = ?");
    $upd->execute([$counter, $jenis]);
    $pdo->commit();
    return $prefixJenis[$jenis] . '-' . str_pad((string) $counter, 4, '0', STR_PAD_LEFT);
}

// Proses tambah data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_anggota'])) {
    $jenis = $_POST['jenis'] ?? '';
    if (!isset($prefixJenis[$jenis])) {
        die('Jenis anggota tidak valid.');
    }
    $nomor = commitNomorAnggota($pdo, $jenis, $prefixJenis);
    $stmt = $pdo->prepare("INSERT INTO anggota (jenis, nomor_anggota, nama, kelas_unit, alamat) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $jenis,
        $nomor,
        trim($_POST['nama']),
        trim($_POST['kelas_unit']),
        trim($_POST['alamat']),
    ]);
    header("Location: anggota.php");
    exit;
}

// Proses update data (jenis & nomor anggota terkunci, tidak ikut diubah)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_anggota'])) {
    $stmt = $pdo->prepare("UPDATE anggota SET nama=?, kelas_unit=?, alamat=? WHERE id=?");
    $stmt->execute([
        trim($_POST['nama']),
        trim($_POST['kelas_unit']),
        trim($_POST['alamat']),
        (int) $_POST['id'],
    ]);
    header("Location: anggota.php");
    exit;
}

// Proses hapus data
if (isset($_GET['hapus'])) {
    $stmt = $pdo->prepare("DELETE FROM anggota WHERE id = ?");
    $stmt->execute([$_GET['hapus']]);
    header("Location: anggota.php");
    exit;
}

// Ambil data yang mau diedit (jika ada)
$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM anggota WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editData = $stmt->fetch();
}

$data = $pdo->query("SELECT * FROM anggota ORDER BY id DESC")->fetchAll();

// Counter saat ini per jenis, dipakai untuk pratinjau nomor anggota berikutnya di form (tanpa menguncinya)
$counterRows = $pdo->query("SELECT jenis, counter FROM anggota_counter")->fetchAll();
$counters = ['siswa' => 0, 'guru' => 0, 'staf' => 0];
foreach ($counterRows as $c) {
    $counters[$c['jenis']] = (int) $c['counter'];
}

$jenisAktif = $editData['jenis'] ?? ($_POST['jenis'] ?? 'siswa');
if (!isset($prefixJenis[$jenisAktif])) $jenisAktif = 'siswa';
$nomorPreview = $editData['nomor_anggota'] ?? ($prefixJenis[$jenisAktif] . '-' . str_pad((string) ($counters[$jenisAktif] + 1), 4, '0', STR_PAD_LEFT));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota - Perpustakaan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="app-shell">
    <?php require 'includes/sidebar.php'; ?>
    <div class="main-content">
        <h1>Data Anggota</h1>

        <table>
            <tr>
                <th>No. Anggota</th>
                <th>Jenis</th>
                <th>Nama</th>
                <th>Kelas / Unit</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($data as $row): ?>
            <tr>
                <td class="mono"><?= htmlspecialchars($row['nomor_anggota']) ?></td>
                <td><span class="badge <?= htmlspecialchars($row['jenis']) ?>"><?= htmlspecialchars($labelJenis[$row['jenis']] ?? $row['jenis']) ?></span></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['kelas_unit']) ?></td>
                <td><?= htmlspecialchars($row['alamat']) ?></td>
                <td>
                    <a href="anggota.php?edit=<?= $row['id'] ?>">Edit</a> |
                    <a class="btn-delete" href="anggota.php?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <form class="inline-form" method="post">
            <?php if ($editData): ?>
                <input type="hidden" name="id" value="<?= $editData['id'] ?>">
            <?php endif; ?>

            <label>Jenis Anggota</label>
            <select name="jenis" id="jenis-select" <?= $editData ? 'disabled' : '' ?> required>
                <option value="siswa" <?= $jenisAktif == 'siswa' ? 'selected' : '' ?>>Siswa</option>
                <option value="guru" <?= $jenisAktif == 'guru' ? 'selected' : '' ?>>Guru</option>
                <option value="staf" <?= $jenisAktif == 'staf' ? 'selected' : '' ?>>Staf Sekolah</option>
            </select>

            <label>Nomor Anggota (otomatis)</label>
            <input type="text" id="nomor-preview" value="<?= htmlspecialchars($nomorPreview) ?>" readonly>

            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($editData['nama'] ?? '') ?>" required>

            <label>Kelas / Unit</label>
            <input type="text" name="kelas_unit" placeholder="mis. IX-A, Kurikulum, Wali Kelas VII" value="<?= htmlspecialchars($editData['kelas_unit'] ?? '') ?>" required>

            <label>Alamat</label>
            <input type="text" name="alamat" value="<?= htmlspecialchars($editData['alamat'] ?? '') ?>">

            <?php if ($editData): ?>
                <button type="submit" name="edit_anggota">Simpan Perubahan</button>
                <a href="anggota.php" style="margin-left:10px;">Batal</a>
            <?php else: ?>
                <button type="submit" name="tambah_anggota">Tambah Anggota</button>
            <?php endif; ?>
        </form>
    </div>
</div>
</div>

<?php if (!$editData): ?>
<script>

(function(){
    var prefixJenis = <?= json_encode($prefixJenis) ?>;
    var counters = <?= json_encode($counters) ?>;
    function pad(n){ return String(n).padStart(4, '0'); }
    function preview(jenis){ return prefixJenis[jenis] + '-' + pad((counters[jenis] || 0) + 1); }
    var sel = document.getElementById('jenis-select');
    var out = document.getElementById('nomor-preview');
    if (sel && out) {
        sel.addEventListener('change', function(){ out.value = preview(sel.value); });
    }
})();
</script>
<?php endif; ?>
</body>
</html>