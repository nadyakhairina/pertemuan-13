<?php

declare(strict_types=1);

require_once __DIR__ . '/src/DiskonPelajar.php';
require_once __DIR__ . '/src/DiskonMember.php';
require_once __DIR__ . '/src/TanpaDiskon.php';
require_once __DIR__ . '/src/Kasir.php';
require_once __DIR__ . '/src/LayananTransaksiToko.php';

$kasir = new Kasir();
$layananTransaksi = new LayananTransaksiToko($kasir);

// Uji langsung Kasir::bayar(float $total, Diskon $d): float
echo "Kasir bayar (100000, DiskonPelajar): " . $kasir->bayar(100000, new DiskonPelajar()) . PHP_EOL;
echo "Kasir bayar (100000, DiskonMember): " . $kasir->bayar(100000, new DiskonMember()) . PHP_EOL;
echo "Kasir bayar (100000, TanpaDiskon): " . $kasir->bayar(100000, new TanpaDiskon()) . PHP_EOL;
echo str_repeat('-', 50) . PHP_EOL;

// Contoh Dependency Injection pada service toko
$daftarTransaksi = [
    $layananTransaksi->prosesPembayaran('Siswa A', 100000, new DiskonPelajar()),
    $layananTransaksi->prosesPembayaran('Member B', 100000, new DiskonMember()),
    $layananTransaksi->prosesPembayaran('Umum C', 100000, new TanpaDiskon()),
];

foreach ($daftarTransaksi as $trx) {
    echo sprintf(
        "Pelanggan: %s | Awal: %.0f | Hemat: %.0f | Bayar: %.0f | Skema: %s%s",
        $trx['pelanggan'],
        $trx['total_awal'],
        $trx['hemat'],
        $trx['total_bayar'],
        $trx['metode_diskon'],
        PHP_EOL
    );
}
