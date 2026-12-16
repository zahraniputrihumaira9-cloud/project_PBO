<?php
// Dikerjakan oleh: Kiki
// Materi: Inheritance, Polymorphism, & Liskov Substitution Principle (SOLID - L)

namespace KasKu\Models;

use KasKu\Helpers\FormatHelper;

class Pengeluaran extends Transaksi
{
    public function getJenis(): string
    {
        return 'pengeluaran';
    }

    public function hitungDampakSaldo(): float
    {
        return -$this->getNominal();
    }

    public function getRingkasan(): string
    {
        return sprintf(
            '[KELUAR] %s (%s) - %s',
            $this->getKategori(),
            FormatHelper::rupiah($this->getNominal()),
            $this->getKeterangan()
        );
    }
}
