<?php

declare(strict_types=1);

require_once __DIR__ . '/Diskon.php';
require_once __DIR__ . '/Kasir.php';

class LayananTransaksiToko
{
    private Kasir $kasir;

    public function __construct(Kasir $kasir)
    {
        $this->kasir = $kasir;
    }

    public function prosesPembayaran(string $namaPelanggan, float $totalBelanja, Diskon $diskon): array
    {
        $totalBayar = $this->kasir->bayar($totalBelanja, $diskon);
        $hemat = max(0.0, $totalBelanja - $totalBayar);

        return [
            'pelanggan' => $namaPelanggan,
            'total_awal' => $totalBelanja,
            'hemat' => $hemat,
            'total_bayar' => $totalBayar,
            'metode_diskon' => get_class($diskon),
        ];
    }
}
