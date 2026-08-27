<?php
require 'includes/config.php';

// ===== Jenis Buku =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_jenis'])) {
    $stmt = $pdo->prepare("INSERT INTO jenis_buku (nama) VALUES (?)");
    $stmt->execute([trim($_POST['nama_jenis'])]);
    header("Location: referensi.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_jenis'])) {
    $stmt = $pdo->prepare("UPDATE jenis_buku SET nama=? WHERE id=?");
    $stmt->execute([trim($_POST['nama_jenis']), (int) $_POST['id_jenis']]);
    header("Location: referensi.php");
    exit;
}
if (isset($_GET['hapus_jenis'])) {
    $stmt = $pdo->prepare("DELETE FROM jenis_buku WHERE id = ?");
    $stmt->execute([$_GET['hapus_jenis']]);
    header("Location: referensi.php");
    exit;
}

// ===== Genre =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_genre'])) {
    $stmt = $pdo->prepare("INSERT INTO genre (nama) VALUES (?)");
    $stmt->execute([trim($_POST['nama_genre'])]);
    header("Location: referensi.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_genre'])) {
    $stmt = $pdo->prepare("UPDATE genre SET nama=? WHERE id=?");
    $stmt->execute([trim($_POST['nama_genre']), (int) $_POST['id_genre']]);
    header("Location: referensi.php");
    exit;
}
if (isset($_GET['hapus_genre'])) {
    $stmt = $pdo->prepare("DELETE FROM genre WHERE id = ?");
    $stmt->execute([$_GET['hapus_genre']]);
    header("Location: referensi.php");
    exit;
}

$editJenis = null;
if (isset($_GET['edit_jenis'])) {
    $stmt = $pdo->prepare("SELECT * FROM jenis_buku WHERE id = ?");
    $stmt->execute([$_GET['edit_jenis']]);
    $editJenis = $stmt->fetch();
}
$editGenre = null;
if (isset($_GET['edit_genre'])) {
    $stmt = $pdo->prepare("SELECT * FROM genre WHERE id = ?");
    $stmt->execute([$_GET['edit_genre']]);
    $editGenre = $stmt->fetch();
}

$listJenis = $pdo->query("
    SELECT j.*, (SELECT COUNT(*) FROM buku b WHERE b.id_jenis = j.id) AS total_buku
    FROM jenis_buku j ORDER BY j.nama
")->fetchAll();

$listGenre = $pdo->query("
    SELECT g.*, (SELECT COUNT(*) FROM buku_genre bg WHERE bg.id_genre = g.id) AS total_buku
    FROM genre g ORDER BY g.nama
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jenis & Genre Buku - Perpustakaan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="app-shell">
    <?php require 'includes/sidebar.php'; ?>
    <div class="main-content">
        <h1>Jenis & Genre Buku</h1>
        <p>Kelola daftar jenis buku dan genre yang bisa dipilih saat mengisi data buku.</p>

        <div class="ref-grid">
            <div class="ref-panel">
                <h2>Jenis Buku</h2>
                <table>
                    <tr><th>Nama</th><th>Jml Buku</th><th>Aksi</th></tr>
                    <?php if (!$listJenis): ?>
                        <tr><td colspan="3" style="text-align:center; color:var(--muted);">Belum ada jenis buku.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($listJenis as $j): ?>
                    <tr>
                        <td><?= htmlspecialchars($j['nama']) ?></td>
                        <td><?= (int) $j['total_buku'] ?></td>
                        <td>
                            <a href="referensi.php?edit_jenis=<?= $j['id'] ?>">Edit</a> |
                            <a class="btn-delete" href="referensi.php?hapus_jenis=<?= $j['id'] ?>" onclick="return confirm('Hapus jenis buku ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>

                <form class="inline-form" method="post">
                    <?php if ($editJenis): ?><input type="hidden" name="id_jenis" value="<?= $editJenis['id'] ?>"><?php endif; ?>
                    <label>Nama Jenis</label>
                    <input type="text" name="nama_jenis" value="<?= htmlspecialchars($editJenis['nama'] ?? '') ?>" required>
                    <?php if ($editJenis): ?>
                        <button type="submit" name="edit_jenis">Simpan Perubahan</button>
                        <a href="referensi.php" style="margin-left:10px;">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="tambah_jenis">Tambah Jenis</button>
                    <?php endif; ?>
                </form>
            </div>

            <div class="ref-panel">
                <h2>Genre</h2>
                <table>
                    <tr><th>Nama</th><th>Jml Buku</th><th>Aksi</th></tr>
                    <?php if (!$listGenre): ?>
                        <tr><td colspan="3" style="text-align:center; color:var(--muted);">Belum ada genre.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($listGenre as $g): ?>
                    <tr>
                        <td><?= htmlspecialchars($g['nama']) ?></td>
                        <td><?= (int) $g['total_buku'] ?></td>
                        <td>
                            <a href="referensi.php?edit_genre=<?= $g['id'] ?>">Edit</a> |
                            <a class="btn-delete" href="referensi.php?hapus_genre=<?= $g['id'] ?>" onclick="return confirm('Hapus genre ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>

                <form class="inline-form" method="post">
                    <?php if ($editGenre): ?><input type="hidden" name="id_genre" value="<?= $editGenre['id'] ?>"><?php endif; ?>
                    <label>Nama Genre</label>
                    <input type="text" name="nama_genre" value="<?= htmlspecialchars($editGenre['nama'] ?? '') ?>" required>
                    <?php if ($editGenre): ?>
                        <button type="submit" name="edit_genre">Simpan Perubahan</button>
                        <a href="referensi.php" style="margin-left:10px;">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="tambah_genre">Tambah Genre</button>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
</body>
</html>