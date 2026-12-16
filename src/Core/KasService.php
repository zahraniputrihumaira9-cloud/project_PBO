<?php
// Dikerjakan oleh: Acha
// Materi:
// - Asosiasi ("Has-a") ke DatabaseInterface lewat Constructor Injection
// - Dependensi ("Uses-a") ke Transaksi lewat Method Parameter Injection
// - SOLID: Single Responsibility, Open/Closed, Liskov Substitution, Dependency Inversion

namespace KasKu\Core;

use KasKu\Contracts\DatabaseInterface;
use KasKu\Exceptions\KasKuException;
use KasKu\Models\Anggota;
use KasKu\Models\AnggaranEvent;
use KasKu\Models\Event;
use KasKu\Models\Pemasukan;
use KasKu\Models\Pengeluaran;
use KasKu\Models\Pengurus;
use KasKu\Models\Transaksi;
use KasKu\Models\User;
use PDO;

class KasService
{
    // ASOSIASI ("Has-a"): Bergantung pada Interface (DIP), bukan class KoneksiPDO langsung
    private PDO $db;

    public function __construct(DatabaseInterface $database)
    {
        $this->db = $database->getConnection();
    }

    public function login(string $email, string $password): ?User
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => trim($email)]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($password, $row['password'])) {
            return null;
        }

        return $this->mapRowToUser($row);
    }

    /** @return User[] */
    public function getSemuaUser(): array
    {
        $stmt = $this->db->query('SELECT * FROM users ORDER BY role ASC, nama ASC');
        $hasil = [];
        foreach ($stmt->fetchAll() as $row) {
            $hasil[] = $this->mapRowToUser($row);
        }
        return $hasil;
    }

    public function getUserById(int $id): ?User
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? $this->mapRowToUser($row) : null;
    }

    public function tambahUser(string $nama, string $nim, string $email, string $password, string $role, string $jabatan): void
    {
        if (strlen($password) < 4) {
            throw new KasKuException('Password minimal 4 karakter.');
        }

        $cek = $this->db->prepare('SELECT id FROM users WHERE email = :email OR nim = :nim LIMIT 1');
        $cek->execute(['email' => trim($email), 'nim' => trim($nim)]);
        if ($cek->fetch()) {
            throw new KasKuException('NIM atau Email sudah terdaftar.');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            'INSERT INTO users (nama, nim, email, password, role, jabatan) VALUES (:nama, :nim, :email, :password, :role, :jabatan)'
        );
        $stmt->execute([
            'nama'     => trim($nama),
            'nim'      => trim($nim),
            'email'    => trim($email),
            'password' => $hash,
            'role'     => $role === 'pengurus' ? 'pengurus' : 'anggota',
            'jabatan'  => trim($jabatan) !== '' ? trim($jabatan) : 'Anggota Aktif',
        ]);
    }

    private function mapRowToUser(array $row): User
    {
        if ($row['role'] === 'pengurus') {
            return new Pengurus((int)$row['id'], $row['nama'], $row['nim'], $row['email'], $row['jabatan']);
        }
        return new Anggota((int)$row['id'], $row['nama'], $row['nim'], $row['email'], $row['jabatan']);
    }

    // DEPENDENSI ("Uses-a"): Menerima objek Transaksi di parameter method
    public function simpanTransaksi(Transaksi $transaksi): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO kas_transaksi (user_id, jenis, kategori, nominal, keterangan, tanggal)
             VALUES (:user_id, :jenis, :kategori, :nominal, :keterangan, :tanggal)'
        );
        $stmt->execute([
            'user_id'    => $transaksi->getPencatat()->getId(),
            'jenis'      => $transaksi->getJenis(),
            'kategori'   => $transaksi->getKategori(),
            'nominal'    => $transaksi->getNominal(),
            'keterangan' => $transaksi->getKeterangan(),
            'tanggal'    => $transaksi->getTanggal(),
        ]);
    }

    public function hapusTransaksi(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM kas_transaksi WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    /** @return Transaksi[] */
    public function getSemuaTransaksi(): array
    {
        $sql = 'SELECT t.*, u.nama, u.nim, u.email, u.role, u.jabatan
                FROM kas_transaksi t
                JOIN users u ON t.user_id = u.id
                ORDER BY t.tanggal DESC, t.id DESC';
        $rows = $this->db->query($sql)->fetchAll();

        $daftar = [];
        foreach ($rows as $row) {
            $pencatat = $this->mapRowToUser($row);
            if ($row['jenis'] === 'pemasukan') {
                $daftar[] = new Pemasukan(
                    (int)$row['id'],
                    $pencatat,
                    $row['kategori'],
                    (float)$row['nominal'],
                    $row['keterangan'],
                    $row['tanggal']
                );
            } else {
                $daftar[] = new Pengeluaran(
                    (int)$row['id'],
                    $pencatat,
                    $row['kategori'],
                    (float)$row['nominal'],
                    $row['keterangan'],
                    $row['tanggal']
                );
            }
        }
        return $daftar;
    }

    public function hitungRingkasanKas(): array
    {
        $transaksiList = $this->getSemuaTransaksi();
        $totalMasuk = 0.0;
        $totalKeluar = 0.0;
        $saldoAkhir = 0.0;

        foreach ($transaksiList as $trx) {
            $dampak = $trx->hitungDampakSaldo();
            $saldoAkhir += $dampak;
            if ($trx->getJenis() === 'pemasukan') {
                $totalMasuk += $trx->getNominal();
            } else {
                $totalKeluar += $trx->getNominal();
            }
        }

        return [
            'total_masuk'  => $totalMasuk,
            'total_keluar' => $totalKeluar,
            'saldo_akhir'  => $saldoAkhir,
        ];
    }

    public function simpanEvent(Event $event): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO events (penanggung_jawab_id, nama_event, lokasi, tanggal_event, status)
             VALUES (:pj_id, :nama, :lokasi, :tanggal, :status)'
        );
        $stmt->execute([
            'pj_id'   => $event->getPenanggungJawab()->getId(),
            'nama'    => $event->getNamaEvent(),
            'lokasi'  => $event->getLokasi(),
            'tanggal' => $event->getTanggalEvent(),
            'status'  => $event->getStatus(),
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function tambahAnggaranEvent(int $eventId, AnggaranEvent $anggaran): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO event_anggaran (event_id, item_kebutuhan, estimasi_biaya) VALUES (:event_id, :item, :biaya)'
        );
        $stmt->execute([
            'event_id' => $eventId,
            'item'     => $anggaran->getItemKebutuhan(),
            'biaya'    => $anggaran->getEstimasiBiaya(),
        ]);
    }

    public function daftarPesertaEvent(int $eventId, int $userId): void
    {
        $cek = $this->db->prepare('SELECT id FROM event_peserta WHERE event_id = :e AND user_id = :u');
        $cek->execute(['e' => $eventId, 'u' => $userId]);
        if ($cek->fetch()) {
            throw new KasKuException('Anda sudah terdaftar pada event ini.');
        }

        $stmt = $this->db->prepare('INSERT INTO event_peserta (event_id, user_id) VALUES (:e, :u)');
        $stmt->execute(['e' => $eventId, 'u' => $userId]);
    }

    /** @return Event[] */
    public function getSemuaEvent(): array
    {
        $sql = 'SELECT e.*, u.nama, u.nim, u.email, u.jabatan
                FROM events e
                JOIN users u ON e.penanggung_jawab_id = u.id
                ORDER BY e.tanggal_event ASC';
        $rows = $this->db->query($sql)->fetchAll();

        $events = [];
        foreach ($rows as $row) {
            $pj = new Pengurus(
                (int)$row['penanggung_jawab_id'],
                $row['nama'],
                $row['nim'],
                $row['email'],
                $row['jabatan']
            );
            $event = new Event(
                (int)$row['id'],
                $pj,
                $row['nama_event'],
                $row['lokasi'],
                $row['tanggal_event'],
                $row['status']
            );

            $stmtAnggaran = $this->db->prepare('SELECT * FROM event_anggaran WHERE event_id = :eid');
            $stmtAnggaran->execute(['eid' => $event->getId()]);
            foreach ($stmtAnggaran->fetchAll() as $a) {
                $event->tambahAnggaran(new AnggaranEvent((int)$a['id'], $a['item_kebutuhan'], (float)$a['estimasi_biaya']));
            }

            $events[] = $event;
        }
        return $events;
    }

    public function getJumlahPesertaEvent(int $eventId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM event_peserta WHERE event_id = :eid');
        $stmt->execute(['eid' => $eventId]);
        return (int)$stmt->fetchColumn();
    }
}
