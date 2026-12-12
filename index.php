<?php

declare(strict_types=1);

require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Produk.php';

// 3 object Mahasiswa dan tampilkan info() + predikat()
$mahasiswaList = [
    new Mahasiswa('24.24.032999', 'Rabiatul Adawiyah', 'Pendidikan Teknologi Informasi', 3.80),
    new Mahasiswa('24.24.032998', 'Budi Santoso', 'Pendidikan Teknologi Informasi', 3.20),
    new Mahasiswa('24.24.032997', 'Siti Rahma', 'Pendidikan Teknologi Informasi', 2.90),
];

foreach ($mahasiswaList as $mhs) {
    echo $mhs->info() . " | Predikat: {$mhs->predikat()}\n";
}

echo "\n";

// Contoh penggunaan class Produk
$produk = new Produk('Keyboard Mechanical', 450000, 5);
echo $produk->info() . "\n";
