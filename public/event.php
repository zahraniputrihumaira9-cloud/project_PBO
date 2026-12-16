<?php
// Dikerjakan oleh: Rifat (Halaman Manajemen Event, Anggaran, & Pendaftaran)
require_once __DIR__ . '/includes/auth_check.php';

use KasKu\Exceptions\KasKuException;
use KasKu\Helpers\FormatHelper;
use KasKu\Models\AnggaranEvent;
use KasKu\Models\Event;
use KasKu\Models\Pengurus;

$pesan = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $aksi = $_POST['aksi'] ?? '';
        if ($aksi === 'tambah_event') {
            if (!($currentUser instanceof Pengurus)) {
                throw new KasKuException('Hanya Pengurus yang dapat membuat event baru.');
            }
            $event = new Event(
                0,
                $currentUser,
                $_POST['nama_event'] ?? '',
                $_POST['lokasi'] ?? '',
                $_POST['tanggal_event'] ?? date('Y-m-d')
            );
            $service->simpanEvent($event);
            $pesan = 'Event baru berhasil dibuat.';
        } elseif ($aksi === 'tambah_anggaran') {
            if (!($currentUser instanceof Pengurus)) {
                throw new KasKuException('Hanya Pengurus yang dapat menambah anggaran.');
            }
            $anggaran = new AnggaranEvent(0, $_POST['item_kebutuhan'] ?? '', (float)($_POST['estimasi_biaya'] ?? 0));
            $service->tambahAnggaranEvent((int)$_POST['event_id'], $anggaran);
            $pesan = 'Item anggaran berhasil ditambahkan ke event.';
        } elseif ($aksi === 'daftar_event') {
            $service->daftarPesertaEvent((int)$_POST['event_id'], $currentUser->getId());
            $pesan = 'Anda berhasil mendaftar ke event ini.';
        }
    } catch (KasKuException $e) {
        $error = $e->getMessage();
    }
}

$daftarEvent = $service->getSemuaEvent();
$formatter = new FormatHelper();

require_once __DIR__ . '/includes/header.php';
?>

<?php if ($pesan): ?><div class="alert alert-success"><?= htmlspecialchars($pesan) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if ($currentUser instanceof Pengurus): ?>
<div class="card">
    <h3>Buat Event Kampus Baru</h3>
    <form method="POST">
        <input type="hidden" name="aksi" value="tambah_event">
        <div class="grid-3">
            <div class="form-group">
                <label>Nama Event</label>
                <input type="text" name="nama_event" placeholder="Contoh: Seminar Nasional IT" required>
            </div>
            <div class="form-group">
                <label>Lokasi</label>
                <input type="text" name="lokasi" placeholder="Aula Kampus" required>
            </div>
            <div class="form-group">
                <label>Tanggal Event</label>
                <input type="date" name="tanggal_event" required>
            </div>
        </div>
        <button type="submit" class="btn">Simpan Event</button>
    </form>
</div>
<?php endif; ?>

<?php foreach ($daftarEvent as $ev): ?>
<div class="card">
    <h3><?= htmlspecialchars($ev->cetakRingkasan($formatter)) ?></h3>
    <p>
        <strong>Lokasi:</strong> <?= htmlspecialchars($ev->getLokasi()) ?> |
        <strong>Tanggal:</strong> <?= FormatHelper::tanggalIndo($ev->getTanggalEvent()) ?> |
        <strong>PJ:</strong> <?= htmlspecialchars($ev->getPenanggungJawab()->getNama()) ?> |
        <strong>Peserta:</strong> <?= $service->getJumlahPesertaEvent($ev->getId()) ?> orang
    </p>

    <table>
        <thead>
            <tr>
                <th>Item Kebutuhan Anggaran</th>
                <th>Estimasi Biaya</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($ev->getDaftarAnggaran())): ?>
            <tr><td colspan="2">Belum ada rincian anggaran.</td></tr>
        <?php else: ?>
            <?php foreach ($ev->getDaftarAnggaran() as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item->getItemKebutuhan()) ?></td>
                <td><?= FormatHelper::rupiah($item->getEstimasiBiaya()) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <div style="margin-top: 14px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
        <form method="POST">
            <input type="hidden" name="aksi" value="daftar_event">
            <input type="hidden" name="event_id" value="<?= $ev->getId() ?>">
            <button type="submit" class="btn btn-success btn-sm">Daftar Jadi Peserta</button>
        </form>

        <?php if ($currentUser instanceof Pengurus): ?>
        <form method="POST" style="display: flex; gap: 8px; flex-wrap: wrap;">
            <input type="hidden" name="aksi" value="tambah_anggaran">
            <input type="hidden" name="event_id" value="<?= $ev->getId() ?>">
            <input type="text" name="item_kebutuhan" placeholder="Item kebutuhan" required style="padding: 5px;">
            <input type="number" name="estimasi_biaya" placeholder="Biaya (Rp)" min="1" required style="padding: 5px; width: 130px;">
            <button type="submit" class="btn btn-sm">+ Tambah Anggaran</button>
        </form>
        <?php endif; ?>
    </div>
</div>
<?php endforeach; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
