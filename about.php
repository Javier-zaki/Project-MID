<?php require 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>About - Perpustakaan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="app-shell">
    <?php require 'includes/sidebar.php'; ?>
    <div class="main-content">
        <h1>Tentang Aplikasi</h1>

        <p class="about-lead">Sistem informasi manajemen perpustakaan sekolah — dibangun untuk mempermudah pendataan buku, anggota, dan sirkulasi peminjaman secara digital.</p>

        <div class="card about-intro">
            <p><strong>Perpustakaan Digital</strong> adalah proyek kolaboratif yang dikembangkan untuk membantu pengelolaan perpustakaan berjalan lebih rapi dan efisien — mulai dari katalog buku, data anggota, hingga riwayat peminjaman dan pengembalian.</p>
            <div class="tech-stack">
                <span class="badge-jenis">PHP</span>
                <span class="badge-jenis">MySQL</span>
                <span class="badge-jenis">HTML &amp; CSS</span>
            </div>
        </div>

        <h2 class="team-heading">Tim Pengembang</h2>

        <div class="team-grid">
            <div class="team-card">
                <span class="crown-badge" title="Leader">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7Z"/><path d="M5 19h14"/></svg>
                </span>
                <span class="check-badge" title="Anggota Pertama">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12l6 6L20 6"/></svg>
                </span>
                <div class="team-avatar"><img src="my bini gw.jpg" alt="Javier"></div>
                <div class="team-name">Javier</div>
                <div class="team-role">Leader / Admin</div>
            </div>

            <div class="team-card">
                <span class="check-badge" title="Anggota Kedua">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12l6 6L20 6"/></svg>
                </span>
                <div class="team-avatar"><img src="Aras.jpg" alt="Aras"></div>
                <div class="team-name">Aras</div>
                <div class="team-role">Anggota</div>
            </div>

            <div class="team-card">
                <span class="check-badge" title="Anggota Ketiga">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12l6 6L20 6"/></svg>
                </span>
                <div class="team-avatar"><img src="Farel.jpg" alt="Farel"></div>
                <div class="team-name">Farel</div>
                <div class="team-role">Anggota</div>
            </div>

            <div class="team-card">
                <span class="check-badge" title="Anggota Keempat">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12l6 6L20 6"/></svg>
                </span>
                <div class="team-avatar"><img src="Khalid.jpg" alt="Khalid"></div>
                <div class="team-name">Khalid</div>
                <div class="team-role">Anggota</div>
            </div>

            <div class="team-card">
                <span class="check-badge" title="Anggota Terakhir">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12l6 6L20 6"/></svg>
                </span>
                <div class="team-avatar"><img src="Luthfi.jpg" alt="A. Luthfi"></div>
                <div class="team-name">A. Luthfi</div>
                <div class="team-role">Anggota</div>
            </div>
        </div>
    </div>
</div>
</body>
</html>