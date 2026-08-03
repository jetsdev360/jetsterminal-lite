-- Master Mesin history support: version rows on merk/denom/cashpoint_id change
ALTER TABLE tbl_master_mesin
  ADD COLUMN IF NOT EXISTS id INT NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST,
  ADD COLUMN IF NOT EXISTS expired DATETIME NULL DEFAULT NULL;
