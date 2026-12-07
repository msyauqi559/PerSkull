-- ========================================================
-- Database: db_perskull (Struktur Bersih Siap Isi)
-- Aplikasi: PerSkull - Perpustakaan Digital Sekolah
-- Tanggal Ekspor: 2026-11-17 07:00:31
-- Total Tabel: 7 (Sesuai Aturan Keras Maksimal 7 Tabel)
-- Akun Administrator: admin@gmail.com / Admin123
-- ========================================================

CREATE DATABASE IF NOT EXISTS `db_perskull` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_perskull`;

SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------------
-- Struktur tabel `user`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `UserID` int NOT NULL AUTO_INCREMENT,
  `Username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `NamaLengkap` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Alamat` text COLLATE utf8mb4_unicode_ci,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'peminjam',
  PRIMARY KEY (`UserID`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data untuk tabel `user`
INSERT INTO `user` (`UserID`, `Username`, `Password`, `Email`, `NamaLengkap`, `Alamat`, `role`) VALUES ('1', 'admin', '$2y$12$HiZtSPfEAkWUe9T/RoiYfOAHgH3Ee7.HJ6DWo.vb350VlMv1jg5jq', 'admin@gmail.com', 'Administrator Perpustakaan', 'Ruang Perpustakaan SMK Negeri 1', 'admin');

-- --------------------------------------------------------
-- Struktur tabel `buku`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `buku`;
CREATE TABLE `buku` (
  `BukuID` int NOT NULL AUTO_INCREMENT,
  `Judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Penulis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Penerbit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `TahunTerbit` int NOT NULL,
  `Sinopsis` text COLLATE utf8mb4_unicode_ci,
  `Cover` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`BukuID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Struktur tabel `kategoribuku`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `kategoribuku`;
CREATE TABLE `kategoribuku` (
  `KategoriID` int NOT NULL AUTO_INCREMENT,
  `NamaKategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`KategoriID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Struktur tabel `kategoribuku_relasi`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `kategoribuku_relasi`;
CREATE TABLE `kategoribuku_relasi` (
  `KategoriBukuID` int NOT NULL AUTO_INCREMENT,
  `BukuID` int NOT NULL,
  `KategoriID` int NOT NULL,
  PRIMARY KEY (`KategoriBukuID`),
  KEY `fk_kategoribuku_relasi_buku` (`BukuID`),
  KEY `fk_kategoribuku_relasi_kategori` (`KategoriID`),
  CONSTRAINT `fk_kategoribuku_relasi_buku` FOREIGN KEY (`BukuID`) REFERENCES `buku` (`BukuID`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_kategoribuku_relasi_kategori` FOREIGN KEY (`KategoriID`) REFERENCES `kategoribuku` (`KategoriID`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Struktur tabel `peminjaman`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `peminjaman`;
CREATE TABLE `peminjaman` (
  `PeminjamanID` int NOT NULL AUTO_INCREMENT,
  `UserID` int NOT NULL,
  `BukuID` int NOT NULL,
  `TanggalPeminjaman` date NOT NULL,
  `TanggalPengembalian` date DEFAULT NULL,
  `StatusPeminjaman` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`PeminjamanID`),
  KEY `fk_peminjaman_user` (`UserID`),
  KEY `fk_peminjaman_buku` (`BukuID`),
  CONSTRAINT `fk_peminjaman_buku` FOREIGN KEY (`BukuID`) REFERENCES `buku` (`BukuID`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_peminjaman_user` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Struktur tabel `ulasanbuku`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `ulasanbuku`;
CREATE TABLE `ulasanbuku` (
  `UlasanID` int NOT NULL AUTO_INCREMENT,
  `UserID` int NOT NULL,
  `BukuID` int NOT NULL,
  `Ulasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `Rating` int NOT NULL,
  PRIMARY KEY (`UlasanID`),
  KEY `fk_ulasanbuku_user` (`UserID`),
  KEY `fk_ulasanbuku_buku` (`BukuID`),
  CONSTRAINT `fk_ulasanbuku_buku` FOREIGN KEY (`BukuID`) REFERENCES `buku` (`BukuID`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_ulasanbuku_user` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Struktur tabel `koleksipribadi`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `koleksipribadi`;
CREATE TABLE `koleksipribadi` (
  `KoleksiID` int NOT NULL AUTO_INCREMENT,
  `UserID` int NOT NULL,
  `BukuID` int NOT NULL,
  PRIMARY KEY (`KoleksiID`),
  KEY `fk_koleksipribadi_user` (`UserID`),
  KEY `fk_koleksipribadi_buku` (`BukuID`),
  CONSTRAINT `fk_koleksipribadi_buku` FOREIGN KEY (`BukuID`) REFERENCES `buku` (`BukuID`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_koleksipribadi_user` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
