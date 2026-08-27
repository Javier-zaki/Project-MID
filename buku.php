<?php
require 'includes/config.php';

// Hapus data buku
if (isset($_GET['hapus'])) {
    $stmt = $pdo->prepare("DELETE FROM buku WHERE id = ?");
    $stmt->execute([$_GET['hapus']]);
    header("Location: buku.php");
    exit;
}

// Proses tambah buku baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_buku'])) {
    $idJenis = $_POST['id_jenis'] !== '' ? (int) $_POST['id_jenis'] : null;

    $stmt = $pdo->prepare("INSERT INTO buku (kode_buku, judul, pengarang, stok, id_jenis, sinopsis) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        trim($_POST['kode_buku']),
        trim($_POST['judul']),
        trim($_POST['pengarang']),
        (int) $_POST['stok'],
        $idJenis,
        trim($_POST['sinopsis']),
    ]);
    $idBuku = (int) $pdo->lastInsertId();

    if (!empty($_POST['genre'])) {
        $insGenre = $pdo->prepare("INSERT INTO buku_genre (id_buku, id_genre) VALUES (?, ?)");
        foreach ($_POST['genre'] as $idGenre) {
            $insGenre->execute([$idBuku, (int) $idGenre]);
        }
    }

    header("Location: buku.php");
    exit;
}

// Proses simpan perubahan (edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_buku'])) {
    $id      = (int) $_POST['id'];
    $idJenis = $_POST['id_jenis'] !== '' ? (int) $_POST['id_jenis'] : null;

    $stmt = $pdo->prepare("UPDATE buku SET kode_buku=?, judul=?, pengarang=?, stok=?, id_jenis=?, sinopsis=? WHERE id=?");
    $stmt->execute([
        trim($_POST['kode_buku']),
        trim($_POST['judul']),
        trim($_POST['pengarang']),
        (int) $_POST['stok'],
        $idJenis,
        trim($_POST['sinopsis']),
        $id,
    ]);

    // Simpan ulang relasi genre (many-to-many)
    $pdo->prepare("DELETE FROM buku_genre WHERE id_buku = ?")->execute([$id]);
    if (!empty($_POST['genre'])) {
        $insGenre = $pdo->prepare("INSERT INTO buku_genre (id_buku, id_genre) VALUES (?, ?)");
        foreach ($_POST['genre'] as $idGenre) {
            $insGenre->execute([$id, (int) $idGenre]);
        }
    }

    header("Location: buku.php");
    exit;
}

// Daftar jenis & genre — dipakai untuk filter, form tambah/edit, dan panel detail
$listJenis = $pdo->query("SELECT * FROM jenis_buku ORDER BY nama")->fetchAll();
$listGenre = $pdo->query("SELECT * FROM genre ORDER BY nama")->fetchAll();

// Data untuk form edit
$editData     = null;
$editGenreIds = [];
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM buku WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editData = $stmt->fetch();
    if ($editData) {
        $stmtG = $pdo->prepare("SELECT id_genre FROM buku_genre WHERE id_buku = ?");
        $stmtG->execute([$editData['id']]);
        $editGenreIds = array_column($stmtG->fetchAll(), 'id_genre');
    }
}

// Data untuk panel detail (sinopsis, genre, jenis, dll)
$detailData   = null;
$detailGenres = [];
if (isset($_GET['detail'])) {
    $stmt = $pdo->prepare("
        SELECT b.*, j.nama AS nama_jenis
        FROM buku b
        LEFT JOIN jenis_buku j ON b.id_jenis = j.id
        WHERE b.id = ?
    ");
    $stmt->execute([$_GET['detail']]);
    $detailData = $stmt->fetch();
    if ($detailData) {
        $stmtG = $pdo->prepare("
            SELECT g.nama FROM buku_genre bg
            JOIN genre g ON bg.id_genre = g.id
            WHERE bg.id_buku = ?
            ORDER BY g.nama
        ");
        $stmtG->execute([$detailData['id']]);
        $detailGenres = array_column($stmtG->fetchAll(), 'nama');
    }
}

// Filter tabel: Semua / per Jenis / per Genre
$filterJenis = isset($_GET['filter_jenis']) ? (int) $_GET['filter_jenis'] : 0;
$filterGenre = isset($_GET['filter_genre']) ? (int) $_GET['filter_genre'] : 0;

$sql    = "SELECT b.*, j.nama AS nama_jenis FROM buku b LEFT JOIN jenis_buku j ON b.id_jenis = j.id";
$joins  = '';
$where  = [];
$params = [];

if ($filterGenre > 0) {
    $joins .= " INNER JOIN buku_genre bg ON bg.id_buku = b.id AND bg.id_genre = ?";
    $params[] = $filterGenre;
}
if ($filterJenis > 0) {
    $where[]  = "b.id_jenis = ?";
    $params[] = $filterJenis;
}

$sql .= $joins;
if ($where) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " GROUP BY b.id ORDER BY b.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll();

// Genre tiap buku yang tampil di tabel (untuk badge)
$genreByBuku = [];
if ($data) {
    $ids = array_column($data, 'id');
    $in  = implode(',', array_fill(0, count($ids), '?'));
    $stmtGA = $pdo->prepare("
        SELECT bg.id_buku, g.nama FROM buku_genre bg
        JOIN genre g ON bg.id_genre = g.id
        WHERE bg.id_buku IN ($in)
        ORDER BY g.nama
    ");
    $stmtGA->execute($ids);
    foreach ($stmtGA->fetchAll() as $r) {
        $genreByBuku[$r['id_buku']][] = $r['nama'];
    }
}

function stokPillClass($stok) {
    if ($stok <= 0) return 'out';
    if ($stok <= 3) return 'low';
    return 'ok';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku - Perpustakaan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="app-shell">
    <?php require 'includes/sidebar.php'; ?>
    <div class="main-content">
        <h1>Data Buku</h1>

        <form class="filter-bar" method="get">
            <div>
                <label>Jenis Buku</label>
                <select name="filter_jenis" onchange="this.form.submit()">
                    <option value="0" <?= $filterJenis === 0 ? 'selected' : '' ?>>Semua Jenis</option>
                    <?php foreach ($listJenis as $j): ?>
                        <option value="<?= $j['id'] ?>" <?= $filterJenis === (int) $j['id'] ? 'selected' : '' ?>><?= htmlspecialchars($j['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Genre</label>
                <select name="filter_genre" onchange="this.form.submit()">
                    <option value="0" <?= $filterGenre === 0 ? 'selected' : '' ?>>Semua Genre</option>
                    <?php foreach ($listGenre as $g): ?>
                        <option value="<?= $g['id'] ?>" <?= $filterGenre === (int) $g['id'] ? 'selected' : '' ?>><?= htmlspecialchars($g['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if ($filterJenis || $filterGenre): ?>
                <a href="buku.php" class="filter-reset">Reset Filter</a>
            <?php endif; ?>
        </form>

        <table>
            <tr>
                <th>Kode</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Jenis</th>
                <th>Genre</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
            <?php if (!$data): ?>
            <tr><td colspan="7" style="text-align:center; color:var(--muted);">Tidak ada buku yang cocok dengan filter ini.</td></tr>
            <?php endif; ?>
            <?php foreach ($data as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['kode_buku']) ?></td>
                <td><?= htmlspecialchars($row['judul']) ?></td>
                <td><?= htmlspecialchars($row['pengarang']) ?></td>
                <td><?= $row['nama_jenis'] ? '<span class="badge-jenis">' . htmlspecialchars($row['nama_jenis']) . '</span>' : '<span style="color:var(--muted);">-</span>' ?></td>
                <td>
                    <?php if (!empty($genreByBuku[$row['id']])): ?>
                        <?php foreach ($genreByBuku[$row['id']] as $g): ?>
                            <span class="genre-tag"><?= htmlspecialchars($g) ?></span>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <span style="color:var(--muted);">-</span>
                    <?php endif; ?>
                </td>
                <td><span class="stok-pill <?= stokPillClass((int) $row['stok']) ?>"><?= (int) $row['stok'] ?> eks</span></td>
                <td>
                    <a href="buku.php?detail=<?= $row['id'] ?>">Detail</a> |
                    <a href="buku.php?edit=<?= $row['id'] ?>">Edit</a> |
                    <a class="btn-delete" href="buku.php?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <?php if ($detailData): ?>
        <div class="detail-card">
            <div class="detail-card-head">
                <h2><?= htmlspecialchars($detailData['judul']) ?></h2>
                <a href="buku.php" class="detail-close">Tutup ✕</a>
            </div>
            <div class="detail-meta">
                <div><span>Kode Buku</span><strong class="mono"><?= htmlspecialchars($detailData['kode_buku']) ?></strong></div>
                <div><span>Pengarang</span><strong><?= htmlspecialchars($detailData['pengarang'] ?: '-') ?></strong></div>
                <div><span>Jenis Buku</span><strong><?= htmlspecialchars($detailData['nama_jenis'] ?: '-') ?></strong></div>
                <div><span>Stok</span><strong><?= (int) $detailData['stok'] ?> eks</strong></div>
            </div>
            <div class="detail-genre">
                <span>Genre</span>
                <div>
                    <?php if ($detailGenres): ?>
                        <?php foreach ($detailGenres as $g): ?>
                            <span class="genre-tag"><?= htmlspecialchars($g) ?></span>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <span style="color:var(--muted);">Belum ada genre</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="detail-sinopsis">
                <span>Sinopsis</span>
                <p><?= nl2br(htmlspecialchars($detailData['sinopsis'] ?: 'Belum ada sinopsis untuk buku ini.')) ?></p>
            </div>
        </div>
        <?php endif; ?>

        <form class="inline-form" method="post">
            <?php if ($editData): ?>
                <input type="hidden" name="id" value="<?= $editData['id'] ?>">
            <?php endif; ?>

            <label>Kode Buku</label>
            <input type="text" name="kode_buku" value="<?= htmlspecialchars($editData['kode_buku'] ?? '') ?>" required>

            <label>Judul</label>
            <input type="text" name="judul" value="<?= htmlspecialchars($editData['judul'] ?? '') ?>" required>

            <label>Pengarang</label>
            <input type="text" name="pengarang" value="<?= htmlspecialchars($editData['pengarang'] ?? '') ?>">

            <label>Stok</label>
            <input type="number" name="stok" min="0" value="<?= htmlspecialchars($editData['stok'] ?? '') ?>" required>

            <label>Jenis Buku</label>
            <select name="id_jenis">
                <option value="">-- Pilih Jenis --</option>
                <?php foreach ($listJenis as $j): ?>
                    <option value="<?= $j['id'] ?>" <?= (isset($editData['id_jenis']) && $editData['id_jenis'] == $j['id']) ? 'selected' : '' ?>><?= htmlspecialchars($j['nama']) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Genre</label>
            <div class="checkbox-group">
                <?php foreach ($listGenre as $g): ?>
                    <label class="checkbox-item">
                        <input type="checkbox" name="genre[]" value="<?= $g['id'] ?>" <?= in_array($g['id'], $editGenreIds) ? 'checked' : '' ?>>
                        <?= htmlspecialchars($g['nama']) ?>
                    </label>
                <?php endforeach; ?>
            </div>

            <label>Sinopsis</label>
            <textarea name="sinopsis" rows="4" placeholder="Ringkasan cerita / isi buku..."><?= htmlspecialchars($editData['sinopsis'] ?? '') ?></textarea>

            <?php if ($editData): ?>
                <button type="submit" name="edit_buku">Simpan Perubahan</button>
                <a href="buku.php" style="margin-left:10px;">Batal</a>
            <?php else: ?>
                <button type="submit" name="tambah_buku">Tambah Buku</button>
            <?php endif; ?>
        </form>
    </div>
</div>
</div>
</body>
</html>