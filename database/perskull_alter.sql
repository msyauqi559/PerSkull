-- ========================================================
-- Script Alter Kolom Aplikasi PerSkull (Aman Dijalankan Ulang)
-- Hanya menambahkan kolom yang diizinkan pada tabel yang ada
-- Tanpa menambah tabel baru
-- ========================================================

USE db_perskull;

DROP PROCEDURE IF EXISTS AddColumnIfNotExists;

DELIMITER $$
CREATE PROCEDURE AddColumnIfNotExists(
    IN tableName VARCHAR(64),
    IN colName VARCHAR(64),
    IN colDef TEXT
)
BEGIN
    IF NOT EXISTS (
        SELECT * FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
        AND TABLE_NAME = tableName
        AND COLUMN_NAME = colName
    ) THEN
        SET @sql = CONCAT('ALTER TABLE `', tableName, '` ADD COLUMN `', colName, '` ', colDef);
        PREPARE stmt FROM @sql;
        EXECUTE stmt;
        DEALLOCATE PREPARE stmt;
    END IF;
END $$
DELIMITER ;

-- 1. Tambah kolom 'role' pada tabel user (nilai: 'admin' atau 'peminjam')
CALL AddColumnIfNotExists('user', 'role', "VARCHAR(20) NOT NULL DEFAULT 'peminjam'");

-- 2. Tambah kolom 'Sinopsis' pada tabel buku (nullable)
CALL AddColumnIfNotExists('buku', 'Sinopsis', "TEXT NULL");

-- 3. Tambah kolom 'Cover' pada tabel buku (nullable)
CALL AddColumnIfNotExists('buku', 'Cover', "VARCHAR(255) NULL");

-- Bersihkan stored procedure pembantu
DROP PROCEDURE IF EXISTS AddColumnIfNotExists;
