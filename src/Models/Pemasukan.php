<?php
class Pemasukan extends Transaksi
{
    public function getJenis(): string
    {
        return 'pemasukan';
    }

    public function hitungDampakSaldo(): float
    {
        return $this->getNominal(); // saldo bertambah
    }

    protected function validasi(): void
    {
        // Pemasukan tidak punya aturan khusus
    }
}
