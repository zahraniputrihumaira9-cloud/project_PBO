<?php
// Dikerjakan oleh: Rifat
// Materi: Interface untuk Dependensi ("Uses-a")

namespace KasKu\Contracts;

interface LaporanInterface
{
    public function formatJudul(string $judul): string;
    public function formatNominal(float $angka): string;
}
