<?php
// Dikerjakan oleh: Kiki
// Materi: Inheritance, Polymorphism, & Open/Closed Principle (SOLID - O)

namespace KasKu\Models;

use KasKu\Helpers\FormatHelper;

class Pemasukan extends Transaksi
{
    public function getJenis(): string
    {
        return 'pemasukan';
    }

    public function hitungDampakSaldo(): float
    {
        return $this->getNominal();
    }

    public function getRingkasan(): string
    {
        return sprintf(
            '[MASUK] %s (%s) - %s',
            $this->getKategori(),
            FormatHelper::rupiah($this->getNominal()),
            $this->getKeterangan()
        );
    }
}
