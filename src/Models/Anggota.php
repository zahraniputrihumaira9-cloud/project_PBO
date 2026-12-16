<?php
// Dikerjakan oleh: Rani
// Materi: Pewarisan (Inheritance) & Polimorfisme (Polymorphism)

namespace KasKu\Models;

class Anggota extends User
{
    public function getRole(): string
    {
        return 'anggota';
    }

    public function getHakAkses(): string
    {
        return 'Akses Terbatas (Lihat Kas & Daftar Event)';
    }

    public function bolehKelolaKas(): bool
    {
        return false;
    }
}
