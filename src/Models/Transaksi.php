<?php
// Dikerjakan oleh: Kiki
// Materi: Abstract Class, Enkapsulasi, dan Asosiasi ("Has-a") ke objek User

namespace KasKu\Models;

use KasKu\Contracts\TransaksiInterface;
use KasKu\Exceptions\KasKuException;

abstract class Transaksi implements TransaksiInterface
{
    protected int $id;
    // ASOSIASI ("Has-a"): Transaksi menyimpan referensi objek User pencatat secara permanen
    protected User $pencatat;
    private string $kategori;
    private float $nominal;
    private string $keterangan;
    private string $tanggal;

    public function __construct(
        int $id,
        User $pencatat,
        string $kategori,
        float $nominal,
        string $keterangan,
        string $tanggal
    ) {
        $this->id = $id;
        $this->pencatat = $pencatat;
        $this->setKategori($kategori);
        $this->setNominal($nominal);
        $this->setKeterangan($keterangan);
        $this->tanggal = $tanggal;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getPencatat(): User
    {
        return $this->pencatat;
    }

    public function getKategori(): string
    {
        return $this->kategori;
    }

    public function setKategori(string $kategori): void
    {
        $kategori = trim($kategori);
        if ($kategori === '') {
            throw new KasKuException('Kategori transaksi tidak boleh kosong.');
        }
        $this->kategori = $kategori;
    }

    public function getNominal(): float
    {
        return $this->nominal;
    }

    public function setNominal(float $nominal): void
    {
        if ($nominal <= 0) {
            throw new KasKuException('Nominal transaksi harus lebih besar dari 0.');
        }
        $this->nominal = $nominal;
    }

    public function getKeterangan(): string
    {
        return $this->keterangan;
    }

    public function setKeterangan(string $keterangan): void
    {
        $keterangan = trim($keterangan);
        if ($keterangan === '') {
            throw new KasKuException('Keterangan transaksi wajib diisi.');
        }
        $this->keterangan = $keterangan;
    }

    public function getTanggal(): string
    {
        return $this->tanggal;
    }
}
