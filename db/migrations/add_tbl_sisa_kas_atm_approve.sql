-- Arsip approve sisa kas ATM oleh supervisor PJPUR
CREATE TABLE IF NOT EXISTS tbl_sisa_kas_atm_approve (
  id INT NOT NULL AUTO_INCREMENT,
  Referenc_Master VARCHAR(30) NOT NULL COMMENT 'ref order',
  CASHP_ID VARCHAR(12) NOT NULL COMMENT 'TID',
  Tanggal_approved DATETIME NOT NULL COMMENT 'waktu approve supervisor',
  Nominal DOUBLE NOT NULL COMMENT 'nominal sisa kas yang di-approve',
  Denom_id DOUBLE DEFAULT NULL,
  User_id VARCHAR(20) DEFAULT NULL COMMENT 'supervisor yang approve',
  PRIMARY KEY (id),
  KEY idx_ref_tid (Referenc_Master, CASHP_ID),
  KEY idx_tanggal_approved (Tanggal_approved)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
