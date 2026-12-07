-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: db_perskull
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `buku`
--

DROP TABLE IF EXISTS `buku`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `buku` (
  `BukuID` int NOT NULL AUTO_INCREMENT,
  `Judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Penulis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Penerbit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `TahunTerbit` int NOT NULL,
  `Sinopsis` text COLLATE utf8mb4_unicode_ci,
  `Cover` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`BukuID`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `buku`
--

LOCK TABLES `buku` WRITE;
/*!40000 ALTER TABLE `buku` DISABLE KEYS */;
INSERT INTO `buku` VALUES (1,'Dasar Pemrograman Web dengan PHP dan MySQL','Budi Raharjo','Informatika Bandung',2021,'Buku panduan praktis untuk memahami konsep pemrograman web sisi server, pengelolaan basis data relasional, dan pembuatan aplikasi dinamis bagi siswa kejuruan.',NULL),(2,'Clean Code: Panduan Menulis Kode yang Rapi','Robert C. Martin','Prentice Hall',2019,'Prinsip, pola, dan praktik terbaik dalam rekayasa perangkat lunak agar kode mudah dibaca, diuji, dipelihara, dan dikembangkan secara tim.',NULL),(3,'Laskar Pelangi','Andrea Hirata','Bentang Pustaka',2005,'Kisah perjuangan sepuluh anak di Belitung dalam menempuh pendidikan di tengah berbagai keterbatasan fasilitas dan tantangan hidup.',NULL),(4,'Bumi Manusia','Pramoedya Ananta Toer','Hasta Mitra',2005,'Roman sejarah yang mengisahkan pergulatan Minke, seorang pemuda pribumi terpelajar, menghadapi ketidakadilan sistem kolonial Hindia Belanda.',NULL),(5,'Struktur Data dan Algoritma dengan Python','Rinaldi Munir','Informatika',2022,'Penjelasan sistematis mengenai konsep algoritma komputasi, analisis kompleksitas waktu, serta implementasi struktur data dasar hingga lanjut.',NULL),(6,'Sejarah Nasional Indonesia: Zaman Pergerakan','Sartono Kartodirdjo','Balai Pustaka',2010,'Rekonstruksi mendalam mengenai lahirnya kesadaran kebangsaan, organisasi pergerakan awal, dan strategi perjuangan kemerdekaan Indonesia.',NULL),(7,'Fisika Dasar untuk Sains dan Teknik','Halliday & Resnick','Erlangga',2018,'Buku teks standar yang mengupas mekanika, termodinamika, gelombang, dan elektromagnetisme dengan pendekatan pemecahan masalah ilmiah.',NULL),(8,'Filosofi Teras','Henry Manampiring','Kompas',2019,'Penerapan filsafat Stoisisme kuno untuk melatih ketenangan mental, pengendalian emosi negatif, dan ketangguhan generasi muda masa kini.',NULL),(9,'Atomic Habits','James Clear','Gramedia Pustaka Utama',2020,'Metode teruji untuk membangun kebiasaan baik dan memutus kebiasaan buruk melalui perbaikan kecil yang konsisten setiap hari.',NULL),(10,'Rancang Bangun Jaringan Komputer','Iwan Sofana','Informatika',2020,'Konfigurasi perutean, manajemen alokasi bandwidth, keamanan jaringan nirkabel, dan implementasi firewall menggunakan RouterOS Mikrotik.',NULL),(11,'Kalkulus Jilid 1','Dale Varberg & Edwin Purcell','Erlangga',2017,'Pembahasan materi fungsi, limit, turunan diferensial, serta aplikasi integral dalam sains dan permodelan matematika rekayasa.',NULL),(12,'Nusantara: Sejarah Kerajaan dan Kepulauan','Bernard H. M. Vlekke','Kepustakaan Populer Gramedia',2016,'Tinjauan komprehensif mengenai dinamika politik, jalur perdagangan maritim rempah-rempah, dan interaksi masyarakat di kepulauan Nusantara.',NULL),(13,'Seni Memulai Bisnis Rintisan','Guy Kawasaki','Bentang Pustaka',2021,'Langkah taktis memvalidasi ide produk, mencari pendanaan awal, merekrut anggota tim inti, dan meluncurkan layanan ke pasar nyata.',NULL),(14,'Negeri 5 Menara','Ahmad Fuadi','Gramedia Pustaka Utama',2009,'Inspirasi semangat Man Jadda Wajada dari kehidupan santri di pondok pesantren yang bertekad menaklukkan impian ke penjuru dunia.',NULL),(15,'Praktik Pembukuan dan Akuntansi Dasar','Hery, S.E., M.Si.','Gava Media',2021,'Panduan pencatatan transaksi jurnal, penyusunan neraca saldo, dan laporan arus kas yang mudah dipraktikkan untuk kegiatan usaha.',NULL),(16,'Desain Antarmuka Pengguna untuk Aplikasi Mobile','Wahana Komputer','Andi Publisher',2022,'Prinsip desain berpusat pada pengguna, pembuatan wireframe, prototyping interaktif, dan pedoman aksesibilitas digital masa kini.',NULL);
/*!40000 ALTER TABLE `buku` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategoribuku`
--

DROP TABLE IF EXISTS `kategoribuku`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategoribuku` (
  `KategoriID` int NOT NULL AUTO_INCREMENT,
  `NamaKategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`KategoriID`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategoribuku`
--

LOCK TABLES `kategoribuku` WRITE;
/*!40000 ALTER TABLE `kategoribuku` DISABLE KEYS */;
INSERT INTO `kategoribuku` VALUES (1,'Teknologi & Komputer'),(2,'Sains & Matematika'),(3,'Fiksi & Sastra'),(4,'Sejarah & Budaya'),(5,'Pengembangan Diri'),(6,'Kewirausahaan & Bisnis');
/*!40000 ALTER TABLE `kategoribuku` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategoribuku_relasi`
--

DROP TABLE IF EXISTS `kategoribuku_relasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategoribuku_relasi` (
  `KategoriBukuID` int NOT NULL AUTO_INCREMENT,
  `BukuID` int NOT NULL,
  `KategoriID` int NOT NULL,
  PRIMARY KEY (`KategoriBukuID`),
  KEY `idx_kbr_buku_kategori` (`BukuID`,`KategoriID`),
  KEY `idx_kbr_kategori_buku` (`KategoriID`,`BukuID`),
  CONSTRAINT `fk_kategoribuku_relasi_buku` FOREIGN KEY (`BukuID`) REFERENCES `buku` (`BukuID`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_kategoribuku_relasi_kategori` FOREIGN KEY (`KategoriID`) REFERENCES `kategoribuku` (`KategoriID`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategoribuku_relasi`
--

LOCK TABLES `kategoribuku_relasi` WRITE;
/*!40000 ALTER TABLE `kategoribuku_relasi` DISABLE KEYS */;
INSERT INTO `kategoribuku_relasi` VALUES (1,1,1),(2,2,1),(3,3,3),(4,4,3),(5,4,4),(6,5,1),(7,6,4),(8,7,2),(9,8,5),(10,9,5),(11,10,1),(12,11,2),(13,12,4),(14,13,6),(15,14,3),(16,15,6),(17,16,1);
/*!40000 ALTER TABLE `kategoribuku_relasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `koleksipribadi`
--

DROP TABLE IF EXISTS `koleksipribadi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `koleksipribadi` (
  `KoleksiID` int NOT NULL AUTO_INCREMENT,
  `UserID` int NOT NULL,
  `BukuID` int NOT NULL,
  PRIMARY KEY (`KoleksiID`),
  KEY `fk_koleksipribadi_buku` (`BukuID`),
  KEY `idx_koleksi_user_buku` (`UserID`,`BukuID`),
  CONSTRAINT `fk_koleksipribadi_buku` FOREIGN KEY (`BukuID`) REFERENCES `buku` (`BukuID`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_koleksipribadi_user` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `koleksipribadi`
--

LOCK TABLES `koleksipribadi` WRITE;
/*!40000 ALTER TABLE `koleksipribadi` DISABLE KEYS */;
INSERT INTO `koleksipribadi` VALUES (1,8,2),(2,8,5);
/*!40000 ALTER TABLE `koleksipribadi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `peminjaman`
--

DROP TABLE IF EXISTS `peminjaman`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `peminjaman` (
  `PeminjamanID` int NOT NULL AUTO_INCREMENT,
  `UserID` int NOT NULL,
  `BukuID` int NOT NULL,
  `TanggalPeminjaman` date NOT NULL,
  `TanggalPengembalian` date DEFAULT NULL,
  `StatusPeminjaman` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`PeminjamanID`),
  KEY `idx_peminjaman_status` (`StatusPeminjaman`),
  KEY `idx_peminjaman_buku_status` (`BukuID`,`StatusPeminjaman`),
  KEY `idx_peminjaman_user_status` (`UserID`,`StatusPeminjaman`),
  KEY `idx_peminjaman_tanggal` (`TanggalPeminjaman`),
  CONSTRAINT `fk_peminjaman_buku` FOREIGN KEY (`BukuID`) REFERENCES `buku` (`BukuID`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_peminjaman_user` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `peminjaman`
--

LOCK TABLES `peminjaman` WRITE;
/*!40000 ALTER TABLE `peminjaman` DISABLE KEYS */;
INSERT INTO `peminjaman` VALUES (1,8,1,'2026-11-16',NULL,'Dipinjam'),(2,9,3,'2026-11-08',NULL,'Dipinjam'),(3,10,9,'2026-11-04','2026-11-10','Dikembalikan');
/*!40000 ALTER TABLE `peminjaman` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ulasanbuku`
--

DROP TABLE IF EXISTS `ulasanbuku`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ulasanbuku` (
  `UlasanID` int NOT NULL AUTO_INCREMENT,
  `UserID` int NOT NULL,
  `BukuID` int NOT NULL,
  `Ulasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `Rating` int NOT NULL,
  PRIMARY KEY (`UlasanID`),
  KEY `idx_ulasan_buku` (`BukuID`),
  KEY `idx_ulasan_user` (`UserID`),
  CONSTRAINT `fk_ulasanbuku_buku` FOREIGN KEY (`BukuID`) REFERENCES `buku` (`BukuID`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_ulasanbuku_user` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ulasanbuku`
--

LOCK TABLES `ulasanbuku` WRITE;
/*!40000 ALTER TABLE `ulasanbuku` DISABLE KEYS */;
INSERT INTO `ulasanbuku` VALUES (1,10,9,'Buku yang sangat membuka wawasan mengenai pentingnya disiplin dan pembentukan rutinitas belajar yang konsisten.',5),(2,8,2,'Penjelasannya sangat aplikatif untuk siswa jurusan RPL. Membuat kita sadar pentingnya menulis kode yang rapi dan terstruktur.',5);
/*!40000 ALTER TABLE `ulasanbuku` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `UserID` int NOT NULL AUTO_INCREMENT,
  `Username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `NamaLengkap` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Alamat` text COLLATE utf8mb4_unicode_ci,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'peminjam',
  PRIMARY KEY (`UserID`),
  KEY `idx_user_role` (`role`),
  KEY `idx_user_username` (`Username`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'admin','$2y$12$bJNAnz.i3OHw7MNOkx1MEe/PEE6tcv7Xn83UuLVS2o0KYEKAisYt.','admin@gmail.com','Administrator Perpustakaan','Ruang Perpustakaan SMK Negeri 1','admin'),(8,'fauzian','$2y$12$4mOQUtTLLWbgf8oC7y6OEe8cL3kVq3qQH5T/Bo88LGc6Ylbl9Dpn6','fauzi.ahmad@siswa.sch.id','Ahmad Fauzi','Jl. Merpati No. 12, Kel. Sukamaju','peminjam'),(9,'siti_aisyah','$2y$12$KRI/6t91xa0otEfC/8OrqOd2nw0DoZKb.n8QerLomgir5V40ydIWi','siti.rahma@siswa.sch.id','Siti Aisyah','Jl. Mawar Indah Blok B3 No. 7','peminjam'),(10,'budi_santoso','$2y$12$ke8oN828ETQioRvNMp0E1.RfKH31gWfmWwvAViVKzEMvO3aPYnM.u','budi.santoso@siswa.sch.id','Budi Santoso','Jl. Cendrawasih No. 45','peminjam');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-22 20:35:27
