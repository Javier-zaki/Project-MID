CREATE DATABASE IF NOT EXISTS perpustakaan;
USE perpustakaan;

-- Tabel Jenis Buku (mis. Fiksi, Non-Fiksi, Referensi, Buku Pelajaran)
CREATE TABLE IF NOT EXISTS jenis_buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL UNIQUE
);
INSERT INTO jenis_buku (nama) VALUES
    ('Fiksi'), ('Non-Fiksi'), ('Referensi'), ('Buku Pelajaran')
    ON DUPLICATE KEY UPDATE nama = nama;

-- Tabel Genre Buku
CREATE TABLE IF NOT EXISTS genre (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL UNIQUE
);
INSERT INTO genre (nama) VALUES
    ('Petualangan'), ('Biografi'), ('Fantasi'), ('Horor'), ('Romansa'),
    ('Sains'), ('Sejarah'), ('Motivasi'), ('Misteri'), ('Teknologi')
    ON DUPLICATE KEY UPDATE nama = nama;

-- Tabel Data Buku
CREATE TABLE IF NOT EXISTS buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_buku VARCHAR(20) NOT NULL UNIQUE,
    judul VARCHAR(150) NOT NULL,
    pengarang VARCHAR(100),
    stok INT NOT NULL DEFAULT 0,
    id_jenis INT NULL,
    sinopsis TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_jenis) REFERENCES jenis_buku(id) ON DELETE SET NULL
);

-- Tabel relasi Buku <-> Genre (satu buku bisa punya lebih dari satu genre)
CREATE TABLE IF NOT EXISTS buku_genre (
    id_buku INT NOT NULL,
    id_genre INT NOT NULL,
    PRIMARY KEY (id_buku, id_genre),
    FOREIGN KEY (id_buku) REFERENCES buku(id) ON DELETE CASCADE,
    FOREIGN KEY (id_genre) REFERENCES genre(id) ON DELETE CASCADE
);

-- Tabel Data Anggota (Siswa / Guru / Staf Sekolah) — menggantikan tabel siswa, tidak pakai NIS
CREATE TABLE IF NOT EXISTS anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis ENUM('siswa','guru','staf') NOT NULL,
    nomor_anggota VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    kelas_unit VARCHAR(50) NOT NULL,
    alamat VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS anggota_counter (
    jenis VARCHAR(10) PRIMARY KEY,
    counter INT NOT NULL DEFAULT 0
);
INSERT INTO anggota_counter (jenis, counter) VALUES
    ('siswa', 0), ('guru', 0), ('staf', 0)
    ON DUPLICATE KEY UPDATE jenis = jenis;

-- Tabel Data Peminjaman
CREATE TABLE IF NOT EXISTS peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_anggota INT NOT NULL,
    id_buku INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE NULL,
    status ENUM('Dipinjam','Dikembalikan') NOT NULL DEFAULT 'Dipinjam',
    FOREIGN KEY (id_anggota) REFERENCES anggota(id) ON DELETE CASCADE,
    FOREIGN KEY (id_buku) REFERENCES buku(id) ON DELETE CASCADE
);
