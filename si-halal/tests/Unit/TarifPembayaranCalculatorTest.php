<?php

namespace Tests\Unit;

use App\Support\TarifPembayaranCalculator;
use PHPUnit\Framework\TestCase;

class TarifPembayaranCalculatorTest extends TestCase
{
    public function test_total_is_base_fee_plus_distance_rate(): void
    {
        $this->assertSame(125000.0, TarifPembayaranCalculator::calculate(100000, 2.5, 10000));
    }

    public function test_zero_distance_keeps_base_fee(): void
    {
        $this->assertSame(100000.0, TarifPembayaranCalculator::calculate(100000, 0, 10000));
    }

    public function test_total_is_rounded_to_whole_rupiah(): void
    {
        $this->assertSame(30002.0, TarifPembayaranCalculator::calculate(30000, 0.015, 100));
    }

    public function test_default_distance_rate_is_twenty_five_thousand_per_kilometer(): void
    {
        $this->assertSame(
            50250.0,
            TarifPembayaranCalculator::calculate(0, 2.01, TarifPembayaranCalculator::DEFAULT_BIAYA_PER_KM)
        );
    }
}
