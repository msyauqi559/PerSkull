-- Tambah kolom Stok pada tabel buku (aturan Fase 5 PerSkull, default 3 eksemplar per buku)
ALTER TABLE `buku`
    ADD COLUMN `Stok` INT NOT NULL DEFAULT 3 AFTER `TahunTerbit`;

