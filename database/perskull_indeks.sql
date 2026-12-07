-- ========================================================
-- PerSkull Database Indexes Optimization
-- File: database/perskull_indeks.sql
-- Aman dijalankan ulang (Idempotent)
-- ========================================================

USE `db_perskull`;

DELIMITER $$

DROP PROCEDURE IF EXISTS AddIndexIfNotExists $$
CREATE PROCEDURE AddIndexIfNotExists(
    IN tblName VARCHAR(64),
    IN idxName VARCHAR(64),
    IN idxCols VARCHAR(255)
)
BEGIN
    DECLARE idxCount INT;
    SELECT COUNT(1) INTO idxCount
    FROM information_schema.statistics
    WHERE table_schema = DATABASE()
      AND table_name = tblName
      AND index_name = idxName;

    IF idxCount = 0 THEN
        SET @sqlStatement = CONCAT('CREATE INDEX `', idxName, '` ON `', tblName, '` (', idxCols, ')');
        PREPARE stmt FROM @sqlStatement;
        EXECUTE stmt;
        DEALLOCATE PREPARE stmt;
    END IF;
END $$

DELIMITER ;

-- 1. Tabel peminjaman: indeks filter status dan komposit pencarian ketersediaan
CALL AddIndexIfNotExists('peminjaman', 'idx_peminjaman_status', '`StatusPeminjaman`');
CALL AddIndexIfNotExists('peminjaman', 'idx_peminjaman_buku_status', '`BukuID`, `StatusPeminjaman`');
CALL AddIndexIfNotExists('peminjaman', 'idx_peminjaman_user_status', '`UserID`, `StatusPeminjaman`');
CALL AddIndexIfNotExists('peminjaman', 'idx_peminjaman_tanggal', '`TanggalPeminjaman`');

-- 2. Tabel kategoribuku_relasi: indeks komposit relasi buku & kategori
CALL AddIndexIfNotExists('kategoribuku_relasi', 'idx_kbr_buku_kategori', '`BukuID`, `KategoriID`');
CALL AddIndexIfNotExists('kategoribuku_relasi', 'idx_kbr_kategori_buku', '`KategoriID`, `BukuID`');

-- 3. Tabel ulasanbuku: indeks pencarian ulasan per buku
CALL AddIndexIfNotExists('ulasanbuku', 'idx_ulasan_buku', '`BukuID`');
CALL AddIndexIfNotExists('ulasanbuku', 'idx_ulasan_user', '`UserID`');

-- 4. Tabel koleksipribadi: indeks pencarian koleksi per user dan buku
CALL AddIndexIfNotExists('koleksipribadi', 'idx_koleksi_user_buku', '`UserID`, `BukuID`');

-- 5. Tabel user: indeks filter role peminjam & login username
CALL AddIndexIfNotExists('user', 'idx_user_role', '`role`');
CALL AddIndexIfNotExists('user', 'idx_user_username', '`Username`');

-- Bersihkan procedure temporary
DROP PROCEDURE IF EXISTS AddIndexIfNotExists;

