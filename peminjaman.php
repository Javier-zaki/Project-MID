<?php
require 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_pinjam'])) {
    $stmt = $pdo->prepare("INSERT INTO peminjaman (id_anggota, id_buku, tanggal_pinjam, status) VALUES (?, ?, ?, 'Dipinjam')");
    $stmt->execute([
        (int) $_POST['id_anggota'],
        (int) $_POST['id_buku'],
        $_POST['tanggal_pinjam'],
    ]);
    header("Location: peminjaman.php");
    exit;
}

// Tandai sudah dikembalikan
if (isset($_GET['kembalikan'])) {
    $stmt = $pdo->prepare("UPDATE peminjaman SET status='Dikembalikan', tanggal_kembali=CURDATE() WHERE id = ?");
    $stmt->execute([$_GET['kembalikan']]);
    header("Location: peminjaman.php");
    exit;
}

// Proses update data (edit anggota/buku/tanggal/status)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_pinjam'])) {
    $tglKembali = trim($_POST['tanggal_kembali']) !== '' ? $_POST['tanggal_kembali'] : null;
    $stmt = $pdo->prepare("UPDATE peminjaman SET id_anggota=?, id_buku=?, tanggal_pinjam=?, tanggal_kembali=?, status=? WHERE id=?");
    $stmt->execute([
        (int) $_POST['id_anggota'],
        (int) $_POST['id_buku'],
        $_POST['tanggal_pinjam'],
        $tglKembali,
        $_POST['status'],
        (int) $_POST['id'],
    ]);
    header("Location: peminjaman.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $stmt = $pdo->prepare("DELETE FROM peminjaman WHERE id = ?");
    $stmt->execute([$_GET['hapus']]);
    header("Location: peminjaman.php");
    exit;
}

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM peminjaman WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editData = $stmt->fetch();
}

$data = $pdo->query("
    SELECT p.id, a.nama AS nama_anggota, a.nomor_anggota, b.judul AS judul_buku, p.tanggal_pinjam, p.tanggal_kembali, p.status
    FROM peminjaman p
    JOIN anggota a ON p.id_anggota = a.id
    JOIN buku b ON p.id_buku = b.id
    ORDER BY p.id DESC
")->fetchAll();

$listAnggota = $pdo->query("SELECT id, nama, nomor_anggota FROM anggota ORDER BY nama")->fetchAll();
$listBuku    = $pdo->query("SELECT id, judul FROM buku ORDER BY judul")->fetchAll();

// Simbol status: centang untuk sudah dikembalikan, buku terbuka untuk masih dipinjam
function statusIcon($status) {
    if ($status === 'Dikembalikan') {
        return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12l6 6L20 6"/></svg>';
    }
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 5c3-1.5 6-1.5 9 0v14c-3-1.5-6-1.5-9 0V5Z"/><path d="M22 5c-3-1.5-6-1.5-9 0v14c3-1.5 6-1.5 9 0V5Z"/></svg>';
}
function statusClass($status) {
    return $status === 'Dikembalikan' ? 'selesai' : 'aktif';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman - Perpustakaan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="app-shell">
    <?php require 'includes/sidebar.php'; ?>
    <div class="main-content">
        <h1>Data Peminjaman</h1>

        <table>
            <tr>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($data as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['nama_anggota']) ?> <span class="mono" style="color:var(--muted); font-size:11px;">(<?= htmlspecialchars($row['nomor_anggota']) ?>)</span></td>
                <td><?= htmlspecialchars($row['judul_buku']) ?></td>
                <td><?= htmlspecialchars($row['tanggal_pinjam']) ?></td>
                <td><?= htmlspecialchars($row['tanggal_kembali'] ?? '-') ?></td>
                <td>
                    <span class="badge-icon <?= statusClass($row['status']) ?>">
                        <?= statusIcon($row['status']) ?>
                        <?= htmlspecialchars($row['status']) ?>
                    </span>
                </td>
                <td>
                    <?php if ($row['status'] === 'Dipinjam'): ?>
                        <a href="peminjaman.php?kembalikan=<?= $row['id'] ?>">Kembalikan</a> |
                    <?php endif; ?>
                    <a href="peminjaman.php?edit=<?= $row['id'] ?>">Edit</a> |
                    <a class="btn-delete" href="peminjaman.php?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <form class="inline-form" method="post">
            <?php if ($editData): ?>
                <input type="hidden" name="id" value="<?= $editData['id'] ?>">
            <?php endif; ?>

            <label>Anggota</label>
            <select name="id_anggota" required>
                <option value="">-- Pilih Anggota --</option>
                <?php foreach ($listAnggota as $a): ?>
                    <option value="<?= $a['id'] ?>" <?= ($editData && $editData['id_anggota'] == $a['id']) ? 'selected' : '' ?>><?= htmlspecialchars($a['nama']) ?> — <?= htmlspecialchars($a['nomor_anggota']) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Buku</label>
            <select name="id_buku" required>
                <option value="">-- Pilih Buku --</option>
                <?php foreach ($listBuku as $b): ?>
                    <option value="<?= $b['id'] ?>" <?= ($editData && $editData['id_buku'] == $b['id']) ? 'selected' : '' ?>><?= htmlspecialchars($b['judul']) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" value="<?= htmlspecialchars($editData['tanggal_pinjam'] ?? '') ?>" required>

            <?php if ($editData): ?>
                <label>Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" value="<?= htmlspecialchars($editData['tanggal_kembali'] ?? '') ?>">

                <label>Status</label>
                <select name="status">
                    <option value="Dipinjam" <?= $editData['status'] == 'Dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                    <option value="Dikembalikan" <?= $editData['status'] == 'Dikembalikan' ? 'selected' : '' ?>>Dikembalikan</option>
                </select>

                <button type="submit" name="edit_pinjam">Simpan Perubahan</button>
                <a href="peminjaman.php" style="margin-left:10px;">Batal</a>
            <?php else: ?>
                <button type="submit" name="tambah_pinjam">Tambah Peminjaman</button>
            <?php endif; ?>
        </form>
    </div>
</div>
</div>
</body>
</html>