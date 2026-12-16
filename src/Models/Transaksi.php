<?php
abstract class Transaksi implements TransaksiInterface
{
    private Database $db;
    private Akun $akun;           // Association: Transaksi berhubungan dengan Akun
    private Kategori $kategori;   // Association: Transaksi berhubungan dengan Kategori
    private float $nominal;
    private string $tanggal;
    private string $catatan;

    public function __construct(Database $db, Akun $akun, Kategori $kategori, float $nominal, string $tanggal, string $catatan = '')
    {
        $this->db = $db;
        $this->akun = $akun;
        $this->kategori = $kategori;
        $this->setNominal($nominal);
        $this->tanggal = $tanggal;
        $this->catatan = $catatan;
    }

    public function setNominal(float $nominal): void
    {
        if ($nominal <= 0) {
            throw new NominalTidakValidException("Nominal harus lebih besar dari 0");
        }
        $this->nominal = $nominal;
    }

    // Method abstract: wajib diisi oleh class turunan
    abstract protected function validasi(): void;

    public function simpan(): bool
    {
        if ($this->kategori->getJenis() !== $this->getJenis()) {
            throw new Exception("Kategori '{$this->kategori->getNama()}' bukan kategori {$this->getJenis()}");
        }
        $this->validasi();

        $pdo = $this->db->getKoneksi();
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare(
                "INSERT INTO transaksi (akun_id, kategori_id, jenis, nominal, catatan, tanggal)
                 VALUES (:akun, :kategori, :jenis, :nominal, :catatan, :tanggal)"
            );
            $stmt->execute([
                'akun'     => $this->akun->getId(),
                'kategori' => $this->kategori->getId(),
                'jenis'    => $this->getJenis(),
                'nominal'  => $this->nominal,
                'catatan'  => $this->catatan,
                'tanggal'  => $this->tanggal,
            ]);
            $this->akun->ubahSaldo($this->hitungDampakSaldo());
            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function getAkun(): Akun { return $this->akun; }
    public function getKategori(): Kategori { return $this->kategori; }
    public function getNominal(): float { return $this->nominal; }
    public function getTanggal(): string { return $this->tanggal; }
    public function getCatatan(): string { return $this->catatan; }
}
