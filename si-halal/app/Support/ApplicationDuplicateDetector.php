<?php

namespace App\Support;

class ApplicationDuplicateDetector
{
    public static function matches(array $candidate, object $existing): bool
    {
        $bothHaveNib = !empty($candidate['nib']) && !empty($existing->nib);
        $sameOwner = $bothHaveNib
            ? self::normalize($candidate['nib']) === self::normalize($existing->nib)
            : self::normalize($candidate['nama_usaha']) === self::normalize($existing->nama_usaha)
                && self::normalize($candidate['nama_penanggung_jawab']) === self::normalize($existing->nama_penanggung_jawab);

        $sameProduct = self::normalize($candidate['nama_produk']) === self::normalize($existing->nama_produk)
            && self::normalize($candidate['merek_dagang'] ?? '') === self::normalize($existing->merek_dagang ?? '')
            && self::normalize($candidate['varian_produk'] ?? '') === self::normalize($existing->varian_produk ?? '')
            && self::normalize($candidate['jenis_produk'] ?? '') === self::normalize($existing->jenis_produk ?? '');

        return $sameOwner && $sameProduct;
    }

    public static function normalize($value): string
    {
        $normalized = preg_replace('/\s+/u', ' ', trim((string) $value));

        return mb_strtolower($normalized === null ? trim((string) $value) : $normalized, 'UTF-8');
    }
}
