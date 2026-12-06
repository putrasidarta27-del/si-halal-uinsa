<?php

namespace App\Support;

use Illuminate\Support\Collection;

class FindingDeduplicator
{
    public static function signature($kategori, $detail, $instruksi)
    {
        return json_encode([
            self::normalize($kategori),
            self::normalize($detail),
            self::normalize($instruksi),
        ], JSON_UNESCAPED_UNICODE);
    }

    public static function group(Collection $findings)
    {
        $groups = [];

        foreach ($findings as $finding) {
            $signature = self::signature(
                $finding->kategori_temuan,
                $finding->detail_ketidaksesuaian,
                $finding->instruksi_perbaikan
            );

            if (!isset($groups[$signature])) {
                $finding->related_catatan_ids = [$finding->id_catatan];
                $groups[$signature] = $finding;
                continue;
            }

            $relatedIds = $groups[$signature]->related_catatan_ids;
            $relatedIds[] = $finding->id_catatan;
            $finding->related_catatan_ids = array_values(array_unique($relatedIds));
            $groups[$signature] = $finding;
        }

        return collect(array_values($groups));
    }

    public static function uniqueLines($text)
    {
        $lines = preg_split('/\R/u', (string) $text);
        $uniqueLines = [];
        $seen = [];
        $numberedCount = 0;

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            $identity = preg_replace('/^\d+\.\s*/u', '', $line);
            $identity = preg_replace('/\s*\(Status:.*$/u', '', $identity);
            $signature = self::normalize($identity);

            if (isset($seen[$signature])) {
                continue;
            }
            $seen[$signature] = true;

            if (preg_match('/^\d+\.\s*(.*)$/u', $line, $matches)) {
                $numberedCount++;
                $line = sprintf('%02d. ', $numberedCount) . $matches[1];
            }

            $uniqueLines[] = $line;
        }

        return implode("\n", $uniqueLines);
    }

    private static function normalize($value)
    {
        $normalized = preg_replace('/\s+/u', ' ', trim((string) $value));

        return mb_strtolower($normalized === null ? trim((string) $value) : $normalized, 'UTF-8');
    }
}
