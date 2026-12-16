<?php
// Dikerjakan oleh: Rani
// Materi: Pewarisan (Inheritance) & Polimorfisme (Polymorphism)

namespace KasKu\Models;

class Pengurus extends User
{
    public function getRole(): string
    {
        return 'pengurus';
    }

    public function getHakAkses(): string
    {
        return 'Akses Penuh (Kelola Kas, Event, dan Anggota)';
    }

    public function bolehKelolaKas(): bool
    {
        return true;
    }
}
