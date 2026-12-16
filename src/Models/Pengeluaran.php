<?php
class Pengeluaran extends Transaksi
{
    public function getJenis(): string
    {
        return 'pengeluaran';
    }

    public function hitungDampakSaldo(): float
    {
        return -$this->getNominal(); // saldo berkurang
    }

    protected function validasi(): void
    {
        if ($this->getAkun()->getSaldo() < $this->getNominal()) {
            throw new SaldoTidakCukupException(
                "Saldo akun {$this->getAkun()->getNama()} tidak cukup"
            );
        }
    }
}
