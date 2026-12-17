<?php

declare(strict_types=1);

interface Diskon
{
    public function hitung(float $total): float;
}
