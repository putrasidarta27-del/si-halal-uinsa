<?php

namespace App\Support;

class TarifPembayaranCalculator
{
    public const DEFAULT_BIAYA_PER_KM = 25000;

    public static function calculate($nominalDasar, $jarakKm, $biayaPerKm): float
    {
        return round((float) $nominalDasar + ((float) $jarakKm * (float) $biayaPerKm));
    }
}
