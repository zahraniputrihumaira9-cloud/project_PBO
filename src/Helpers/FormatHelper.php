<?php
// Dikerjakan oleh: Acha
// Materi: Single Responsibility Principle (SOLID - S) & Implementasi LaporanInterface

namespace KasKu\Helpers;

use KasKu\Contracts\LaporanInterface;

class FormatHelper implements LaporanInterface
{
    public function formatJudul(string $judul): string
    {
        return strtoupper(trim($judul));
    }

    public function formatNominal(float $angka): string
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }

    public static function rupiah(float $angka): string
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }

    public static function tanggalIndo(string $tanggal): string
    {
        $timestamp = strtotime($tanggal);
        return $timestamp ? date('d M Y', $timestamp) : $tanggal;
    }
}
