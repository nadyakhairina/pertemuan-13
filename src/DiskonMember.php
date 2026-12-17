<?php

declare(strict_types=1);

require_once __DIR__ . '/Diskon.php';

class DiskonMember implements Diskon
{
    private const NOMINAL_POTONGAN = 5000.0; // Potong Rp 5.000

    public function hitung(float $total): float
    {
        $totalAman = max(0.0, $total);
        return max(0.0, $totalAman - self::NOMINAL_POTONGAN);
    }
}
