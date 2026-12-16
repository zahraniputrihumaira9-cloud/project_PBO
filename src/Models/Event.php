<?php
// Dikerjakan oleh: Rifat
// Materi: Asosiasi ("Has-a" ke Pengurus), Komposisi (memiliki AnggaranEvent), & Dependensi ("Uses-a" LaporanInterface)

namespace KasKu\Models;

use KasKu\Contracts\LaporanInterface;
use KasKu\Exceptions\KasKuException;

class Event
{
    private int $id;
    // ASOSIASI ("Has-a"): Event memiliki penanggung jawab (Pengurus)
    private Pengurus $penanggungJawab;
    private string $namaEvent;
    private string $lokasi;
    private string $tanggalEvent;
    private string $status;
    /** @var AnggaranEvent[] KOMPOSISI: Daftar anggaran milik Event ini */
    private array $daftarAnggaran = [];

    public function __construct(
        int $id,
        Pengurus $penanggungJawab,
        string $namaEvent,
        string $lokasi,
        string $tanggalEvent,
        string $status = 'rencana'
    ) {
        $this->id = $id;
        $this->penanggungJawab = $penanggungJawab;
        $this->setNamaEvent($namaEvent);
        $this->setLokasi($lokasi);
        $this->tanggalEvent = $tanggalEvent;
        $this->status = $status;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getPenanggungJawab(): Pengurus
    {
        return $this->penanggungJawab;
    }

    public function getNamaEvent(): string
    {
        return $this->namaEvent;
    }

    public function setNamaEvent(string $namaEvent): void
    {
        $namaEvent = trim($namaEvent);
        if ($namaEvent === '') {
            throw new KasKuException('Nama event tidak boleh kosong.');
        }
        $this->namaEvent = $namaEvent;
    }

    public function getLokasi(): string
    {
        return $this->lokasi;
    }

    public function setLokasi(string $lokasi): void
    {
        $lokasi = trim($lokasi);
        if ($lokasi === '') {
            throw new KasKuException('Lokasi event wajib diisi.');
        }
        $this->lokasi = $lokasi;
    }

    public function getTanggalEvent(): string
    {
        return $this->tanggalEvent;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function tambahAnggaran(AnggaranEvent $anggaran): void
    {
        $this->daftarAnggaran[] = $anggaran;
    }

    /** @return AnggaranEvent[] */
    public function getDaftarAnggaran(): array
    {
        return $this->daftarAnggaran;
    }

    public function hitungTotalAnggaran(): float
    {
        $total = 0.0;
        foreach ($this->daftarAnggaran as $item) {
            $total += $item->getEstimasiBiaya();
        }
        return $total;
    }

    // DEPENDENSI ("Uses-a"): Objek LaporanInterface hanya numpang lewat di parameter method
    public function cetakRingkasan(LaporanInterface $formatter): string
    {
        return $formatter->formatJudul($this->namaEvent)
            . ' | Total Anggaran: '
            . $formatter->formatNominal($this->hitungTotalAnggaran());
    }
}
