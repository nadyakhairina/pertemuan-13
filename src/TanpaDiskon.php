<?php

declare(strict_types=1);

require_once __DIR__ . '/Diskon.php';

class TanpaDiskon implements Diskon
{
    public function hitung(float $total): float
    {
        return max(0.0, $total);
    }
}
