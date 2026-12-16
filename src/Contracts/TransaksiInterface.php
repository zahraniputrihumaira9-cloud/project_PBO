<?php
// Dikerjakan oleh: Kiki
// Materi: Interface & Interface Segregation Principle (SOLID - I)

namespace KasKu\Contracts;

interface TransaksiInterface
{
    public function getJenis(): string;
    public function getNominal(): float;
    public function hitungDampakSaldo(): float;
    public function getRingkasan(): string;
}
