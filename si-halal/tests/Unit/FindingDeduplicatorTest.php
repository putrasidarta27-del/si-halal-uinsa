<?php

namespace Tests\Unit;

use App\Support\FindingDeduplicator;
use PHPUnit\Framework\TestCase;

class FindingDeduplicatorTest extends TestCase
{
    public function test_identical_findings_across_rounds_are_grouped(): void
    {
        $findings = collect([
            (object) [
                'id_catatan' => 1,
                'kategori_temuan' => 'Proses produksi',
                'detail_ketidaksesuaian' => 'es batu air tidak murni',
                'instruksi_perbaikan' => 'unggah lagi daftar bahan',
            ],
            (object) [
                'id_catatan' => 2,
                'kategori_temuan' => ' proses   PRODUKSI ',
                'detail_ketidaksesuaian' => 'ES BATU air tidak murni',
                'instruksi_perbaikan' => 'unggah lagi daftar bahan',
            ],
            (object) [
                'id_catatan' => 3,
                'kategori_temuan' => 'Proses produksi',
                'detail_ketidaksesuaian' => 'pisang busuk',
                'instruksi_perbaikan' => 'unggah bahan',
            ],
        ]);

        $grouped = FindingDeduplicator::group($findings);

        $this->assertCount(2, $grouped);
        $this->assertSame(2, $grouped->first()->id_catatan);
        $this->assertSame([1, 2], $grouped->first()->related_catatan_ids);
    }

    public function test_duplicate_report_lines_are_removed_and_renumbered(): void
    {
        $reportFindings = implode("\n", [
            '01. Proses produksi: es batu air tidak murni (Status: Sudah Sesuai)',
            '02. proses PRODUKSI: ES BATU air tidak murni (Status: Menunggu)',
            '03. Bahan baku: pisang busuk (Status: Sudah Sesuai)',
        ]);

        $uniqueLines = FindingDeduplicator::uniqueLines($reportFindings);

        $this->assertSame(implode("\n", [
            '01. Proses produksi: es batu air tidak murni (Status: Sudah Sesuai)',
            '02. Bahan baku: pisang busuk (Status: Sudah Sesuai)',
        ]), $uniqueLines);
    }
}
