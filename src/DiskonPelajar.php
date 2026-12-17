<?php

declare(strict_types=1);

require_once __DIR__ . '/Diskon.php';

class DiskonPelajar implements Diskon
{
    private const PERSEN_POTONGAN = 0.10; // Diskon 10% -> bayar 90% (0.9)

    public function hitung(float $total): float
    {
        $totalAman = max(0.0, $total);
        return $totalAman * (1 - self::PERSEN_POTONGAN);
    }
}
