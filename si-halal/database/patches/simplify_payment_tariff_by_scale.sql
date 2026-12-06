-- Run only when upgrading the earlier scale-and-business-type tariff table.
-- Consolidate or back up existing tariff values before applying this change.
ALTER TABLE tarif_pembayaran
    DROP INDEX uq_tarif_skala_jenis,
    DROP COLUMN jenis_usaha,
    ADD UNIQUE KEY uq_tarif_skala (skala_usaha);
