<?php

namespace Tests\Unit;

use App\Support\ApplicationDuplicateDetector;
use PHPUnit\Framework\TestCase;

class ApplicationDuplicateDetectorTest extends TestCase
{
    public function test_same_owner_and_product_are_duplicates_but_different_products_are_allowed(): void
    {
        $application = (object) [
            'nama_usaha' => 'CV Keripik Gedhang',
            'nama_penanggung_jawab' => 'Nur Aisyah',
            'nib' => '123456',
            'nama_produk' => 'Jus Pisang',
            'merek_dagang' => 'Hiu',
            'varian_produk' => 'Original',
            'jenis_produk' => 'Minuman Olahan',
        ];
        $candidate = (array) $application;
        $candidate['nama_usaha'] = ' cv KERIPIK   Gedhang ';
        $candidate['nama_produk'] = 'jus pisang';

        $this->assertTrue(ApplicationDuplicateDetector::matches($candidate, $application));

        $candidate['nama_produk'] = 'Keripik Pisang';
        $this->assertFalse(ApplicationDuplicateDetector::matches($candidate, $application));

        $candidate['nama_produk'] = 'Jus Pisang';
        $candidate['nib'] = '654321';
        $this->assertFalse(ApplicationDuplicateDetector::matches($candidate, $application));

        $candidate['nib'] = '123456';
        $candidate['nama_penanggung_jawab'] = 'Orang Lain';
        $this->assertTrue(ApplicationDuplicateDetector::matches($candidate, $application));
    }
}
