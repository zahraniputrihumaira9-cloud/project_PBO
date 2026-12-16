<?php
// Dikerjakan oleh: Acha (Dashboard Utama)
require_once __DIR__ . '/includes/auth_check.php';

use KasKu\Helpers\FormatHelper;

$ringkasan = $service->hitungRingkasanKas();
$transaksiTerbaru = array_slice($service->getSemuaTransaksi(), 0, 5);
$daftarEvent = $service->getSemuaEvent();
$formatter = new FormatHelper();

require_once __DIR__ . '/includes/header.php';
?>

<div class="card">
    <h2>Selamat Datang, <?= htmlspecialchars($currentUser->getNama()) ?></h2>
    <p>Jabatan: <strong><?= htmlspecialchars($currentUser->getJabatan()) ?></strong> &mdash; <?= htmlspecialchars($currentUser->getHakAkses()) ?></p>
</div>

<div class="grid-3">
    <div class="stat-box masuk">
        <div class="stat-label">Total Pemasukan</div>
        <div class="stat-value"><?= FormatHelper::rupiah($ringkasan['total_masuk']) ?></div>
    </div>
    <div class="stat-box keluar">
        <div class="stat-label">Total Pengeluaran</div>
        <div class="stat-value"><?= FormatHelper::rupiah($ringkasan['total_keluar']) ?></div>
    </div>
    <div class="stat-box saldo">
        <div class="stat-label">Saldo Kas Saat Ini</div>
        <div class="stat-value"><?= FormatHelper::rupiah($ringkasan['saldo_akhir']) ?></div>
    </div>
</div>

<div class="card">
    <h3>Transaksi Kas Terbaru</h3>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th>Nominal</th>
                <th>Pencatat</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($transaksiTerbaru as $trx): ?>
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
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="card">
    <h3>Agenda Event Kampus</h3>
    <table>
        <thead>
            <tr>
                <th>Ringkasan Event (Dependensi Formatter)</th>
                <th>Lokasi</th>
                <th>Tanggal</th>
                <th>Penanggung Jawab</th>
                <th>Peserta</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($daftarEvent as $ev): ?>
            <tr>
                <td><?= htmlspecialchars($ev->cetakRingkasan($formatter)) ?></td>
                <td><?= htmlspecialchars($ev->getLokasi()) ?></td>
                <td><?= FormatHelper::tanggalIndo($ev->getTanggalEvent()) ?></td>
                <td><?= htmlspecialchars($ev->getPenanggungJawab()->getNama()) ?></td>
                <td><?= $service->getJumlahPesertaEvent($ev->getId()) ?> orang</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
