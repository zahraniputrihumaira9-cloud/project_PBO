<?php
// Dikerjakan oleh: Kiki (Halaman Manajemen Kas)
require_once __DIR__ . '/includes/auth_check.php';

use KasKu\Exceptions\KasKuException;
use KasKu\Helpers\FormatHelper;
use KasKu\Models\Pemasukan;
use KasKu\Models\Pengeluaran;
use KasKu\Models\Pengurus;

$pesan = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!($currentUser instanceof Pengurus)) {
            throw new KasKuException('Hanya Pengurus yang berhak menambah atau menghapus transaksi kas.');
        }

        if (isset($_POST['aksi']) && $_POST['aksi'] === 'tambah') {
            $jenis = $_POST['jenis'] ?? 'pemasukan';
            $kategori = $_POST['kategori'] ?? '';
            $nominal = (float)($_POST['nominal'] ?? 0);
            $keterangan = $_POST['keterangan'] ?? '';
            $tanggal = $_POST['tanggal'] ?? date('Y-m-d');

            if ($jenis === 'pemasukan') {
                $trx = new Pemasukan(0, $currentUser, $kategori, $nominal, $keterangan, $tanggal);
            } else {
                $trx = new Pengeluaran(0, $currentUser, $kategori, $nominal, $keterangan, $tanggal);
            }

            $service->simpanTransaksi($trx);
            $pesan = 'Transaksi berhasil dicatat: ' . $trx->getRingkasan();
        } elseif (isset($_POST['aksi']) && $_POST['aksi'] === 'hapus') {
            $service->hapusTransaksi((int)$_POST['id']);
            $pesan = 'Transaksi berhasil dihapus.';
        }
    } catch (KasKuException $e) {
        $error = $e->getMessage();
    }
}

$daftarTransaksi = $service->getSemuaTransaksi();
$ringkasan = $service->hitungRingkasanKas();

require_once __DIR__ . '/includes/header.php';
?>

<?php if ($pesan): ?><div class="alert alert-success"><?= htmlspecialchars($pesan) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card">
    <h2>Manajemen Kas Organisasi</h2>
    <p>Total Saldo Saat Ini: <strong><?= FormatHelper::rupiah($ringkasan['saldo_akhir']) ?></strong></p>
</div>

<?php if ($currentUser instanceof Pengurus): ?>
<div class="card">
    <h3>Catat Transaksi Baru</h3>
    <form method="POST">
        <input type="hidden" name="aksi" value="tambah">
        <div class="grid-3">
            <div class="form-group">
                <label>Jenis Transaksi</label>
                <select name="jenis">
                    <option value="pemasukan">Pemasukan (+)</option>
                    <option value="pengeluaran">Pengeluaran (-)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="kategori" placeholder="Contoh: Iuran / Konsumsi" required>
            </div>
            <div class="form-group">
                <label>Nominal (Rp)</label>
                <input type="number" name="nominal" min="1" step="100" required>
            </div>
        </div>
        <div class="grid-3">
            <div class="form-group">
                <label>Keterangan</label>
                <input type="text" name="keterangan" placeholder="Rincian transaksi" required>
            </div>
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group" style="display: flex; align-items: flex-end;">
                <button type="submit" class="btn">Simpan Transaksi</button>
            </div>
        </div>
    </form>
</div>
<?php endif; ?>

<div class="card">
    <h3>Riwayat Seluruh Transaksi</h3>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th>Nominal</th>
                <th>Pencatat</th>
                <?php if ($currentUser instanceof Pengurus): ?><th>Aksi</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($daftarTransaksi as $trx): ?>
            <tr>
                <td><?= FormatHelper::tanggalIndo($trx->getTanggal()) ?></td>
                <td>
                    <span class="badge <?= $trx->getJenis() === 'pemasukan' ? 'badge-masuk' : 'badge-keluar' ?>">
                        <?= ucfirst($trx->getJenis()) ?>
                    </span>
                </td>
                <td><?= htmlspecialchars($trx->getKategori()) ?></td>
                <td><?= htmlspecialchars($trx->getKeterangan()) ?></td>
                <td><?= FormatHelper::rupiah($trx->getNominal()) ?></td>
                <td><?= htmlspecialchars($trx->getPencatat()->getNama()) ?></td>
                <?php if ($currentUser instanceof Pengurus): ?>
                <td>
                    <form method="POST" onsubmit="return confirm('Hapus transaksi ini?');">
                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="id" value="<?= $trx->getId() ?>">
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
