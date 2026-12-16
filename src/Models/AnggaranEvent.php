<?php
// Dikerjakan oleh: Rifat
// Materi: Komposisi (Part class dari Event) & Enkapsulasi

namespace KasKu\Models;

use KasKu\Exceptions\KasKuException;

class AnggaranEvent
{
    private int $id;
    private string $itemKebutuhan;
    private float $estimasiBiaya;

    public function __construct(int $id, string $itemKebutuhan, float $estimasiBiaya)
    {
        $this->id = $id;
        $this->setItemKebutuhan($itemKebutuhan);
        $this->setEstimasiBiaya($estimasiBiaya);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getItemKebutuhan(): string
    {
        return $this->itemKebutuhan;
    }

    public function setItemKebutuhan(string $item): void
    {
        $item = trim($item);
        if ($item === '') {
            throw new KasKuException('Nama item anggaran tidak boleh kosong.');
        }
        $this->itemKebutuhan = $item;
    }

    public function getEstimasiBiaya(): float
    {
        return $this->estimasiBiaya;
    }

    public function setEstimasiBiaya(float $biaya): void
    {
        if ($biaya <= 0) {
            throw new KasKuException('Estimasi biaya anggaran harus lebih dari 0.');
        }
        $this->estimasiBiaya = $biaya;
    }
}
