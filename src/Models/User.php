<?php
// Dikerjakan oleh: Rani
// Materi: Abstract Class, Enkapsulasi (private/protected + getter/setter)

namespace KasKu\Models;

use KasKu\Exceptions\KasKuException;

abstract class User
{
    protected int $id;
    private string $nama;
    private string $nim;
    private string $email;
    protected string $jabatan;

    public function __construct(int $id, string $nama, string $nim, string $email, string $jabatan = 'Anggota')
    {
        $this->id = $id;
        $this->setNama($nama);
        $this->setNim($nim);
        $this->setEmail($email);
        $this->jabatan = trim($jabatan) !== '' ? trim($jabatan) : 'Anggota';
    }

    abstract public function getRole(): string;
    abstract public function getHakAkses(): string;

    public function getId(): int
    {
        return $this->id;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNama(string $nama): void
    {
        $nama = trim($nama);
        if ($nama === '') {
            throw new KasKuException('Nama pengguna tidak boleh kosong.');
        }
        $this->nama = $nama;
    }

    public function getNim(): string
    {
        return $this->nim;
    }

    public function setNim(string $nim): void
    {
        $nim = trim($nim);
        if ($nim === '') {
            throw new KasKuException('NIM tidak boleh kosong.');
        }
        $this->nim = $nim;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $email = trim($email);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new KasKuException('Format email tidak valid.');
        }
        $this->email = $email;
    }

    public function getJabatan(): string
    {
        return $this->jabatan;
    }
}
