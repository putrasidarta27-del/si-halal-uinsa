-- Apply once to databases that still have uq_penugasan_pengajuan.
-- The current database_sistem_halal_v2.sql already defines the composite key.
ALTER TABLE penugasan
    ADD UNIQUE KEY uq_penugasan_auditor (id_pengajuan, id_auditor);

ALTER TABLE penugasan
    DROP INDEX uq_penugasan_pengajuan;
