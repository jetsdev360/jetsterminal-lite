-- Truncate tbl_master_order_atm (hapus semua data, reset AUTO_INCREMENT)
-- PERINGATAN: Operasi destruktif — semua baris akan dihapus permanen.
-- Sesuaikan nama database di bawah jika environment berbeda.

USE jets_terminal_mdr;

-- Tampilkan jumlah baris sebelum truncate
SELECT COUNT(*) AS rows_before FROM tbl_master_order_atm;

SET FOREIGN_KEY_CHECKS = 0;

TRUNCATE TABLE tbl_master_order_atm;

SET FOREIGN_KEY_CHECKS = 1;

-- Verifikasi: harus 0
SELECT COUNT(*) AS rows_after FROM tbl_master_order_atm;
