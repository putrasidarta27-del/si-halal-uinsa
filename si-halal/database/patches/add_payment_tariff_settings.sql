CREATE TABLE tarif_pembayaran (
    id_tarif INT AUTO_INCREMENT PRIMARY KEY,
    skala_usaha VARCHAR(30) NOT NULL,
    nominal_dasar DECIMAL(12,2) NOT NULL DEFAULT 0,
    biaya_per_km DECIMAL(12,2) NOT NULL DEFAULT 0,
    updated_by INT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    UNIQUE KEY uq_tarif_skala (skala_usaha)
) ENGINE=InnoDB;

ALTER TABLE pembayaran
    ADD COLUMN jarak_km DECIMAL(8,2) NULL DEFAULT NULL,
    ADD COLUMN biaya_per_km DECIMAL(12,2) NULL DEFAULT NULL,
    ADD COLUMN biaya_ditetapkan_manual TINYINT(1) NOT NULL DEFAULT 1,
    ADD COLUMN catatan_perubahan_tagihan TEXT NULL;
