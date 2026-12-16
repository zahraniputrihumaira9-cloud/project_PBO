<?php
// Dikerjakan oleh: Rifat
// Materi: Asosiasi ("Has-a" ke Event dan User) & Dependensi ("Uses-a" ke Pengurus)

namespace KasKu\Models;

class PendaftaranEvent
{
    private int $id;
    private Event $event;
    private User $peserta;
    private string $statusHadir;

    public function __construct(int $id, Event $event, User $peserta, string $statusHadir = 'terdaftar')
    {
        $this->id = $id;
        $this->event = $event;
        $this->peserta = $peserta;
        $this->statusHadir = $statusHadir;
    }

    public function getEvent(): Event
    {
        return $this->event;
    }

    public function getPeserta(): User
    {
        return $this->peserta;
    }

    public function getStatusHadir(): string
    {
        return $this->statusHadir;
    }

    // DEPENDENSI ("Uses-a"): Pengurus hanya digunakan sesaat di parameter method untuk verifikasi
    public function tandaiHadir(Pengurus $verifikator): string
    {
        if ($verifikator->bolehKelolaKas()) {
            $this->statusHadir = 'hadir';
            return 'Kehadiran dikonfirmasi oleh ' . $verifikator->getNama();
        }
        return 'Gagal verifikasi.';
    }
}
