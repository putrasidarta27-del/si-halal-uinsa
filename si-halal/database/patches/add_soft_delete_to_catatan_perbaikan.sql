-- Apply once to preserve audit references while hiding deleted findings.
ALTER TABLE catatan_perbaikan
    ADD COLUMN deleted_at TIMESTAMP NULL DEFAULT NULL;
