<?php

declare(strict_types=1);

class Mahasiswa
{
    public function __construct(
        private string $nim,
        private string $nama,
        private string $prodi,
        private float $ipk
    ) {
    }

    public function info(): string
    {
        return "NIM: {$this->nim} | Nama: {$this->nama} | Prodi: {$this->prodi} | IPK: "
            . number_format($this->ipk, 2);
    }

    public function predikat(): string
    {
        if ($this->ipk >= 3.51) {
            return 'Cumlaude';
        }

        if ($this->ipk >= 3.01) {
            return 'Sangat Memuaskan';
        }

        return 'Memuaskan';
    }
}
