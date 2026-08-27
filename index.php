<?php require 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home - Perpustakaan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="app-shell">
    <?php require 'includes/sidebar.php'; ?>
    <div class="main-content">
        <h1>Dasbor</h1>
        <div class="card">
            <p>Selamat datang di Sistem Informasi Perpustakaan.</p>
            <p>Gunakan menu di sebelah kiri untuk mengelola data siswa, data buku, dan data peminjaman.</p>
        </div>

        <?php
            $totalAnggota = $pdo->query("SELECT COUNT(*) FROM anggota")->fetchColumn();
            $totalBuku  = $pdo->query("SELECT COUNT(*) FROM buku")->fetchColumn();
            $totalPinjam = $pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status='Dipinjam'")->fetchColumn();
        ?>
        <div class="stat-grid" style="margin-top:22px;">
            <div class="stat-card">
                <div class="label">Total Anggota Terdaftar</div>
                <div class="value"><?= $totalAnggota ?></div>
            </div>
            <div class="stat-card gold">
                <div class="label">Total Judul Buku</div>
                <div class="value"><?= $totalBuku ?></div>
            </div>
            <div class="stat-card warn">
                <div class="label">Buku Sedang Dipinjam</div>
                <div class="value"><?= $totalPinjam ?></div>
            </div>
        </div>
    </div>
</div>
</div>
</body>
</html>