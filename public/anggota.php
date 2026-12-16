<?php
// Dikerjakan oleh: Rani (Halaman Data Anggota & Pengurus)
require_once __DIR__ . '/includes/auth_check.php';

use KasKu\Exceptions\KasKuException;
use KasKu\Models\Pengurus;

$pesan = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!($currentUser instanceof Pengurus)) {
            throw new KasKuException('Hanya Pengurus yang dapat menambahkan anggota baru.');
        }
        $service->tambahUser(
            $_POST['nama'] ?? '',
            $_POST['nim'] ?? '',
            $_POST['email'] ?? '',
            $_POST['password'] ?? '',
            $_POST['role'] ?? 'anggota',
            $_POST['jabatan'] ?? 'Anggota Aktif'
        );
        $pesan = 'Pengguna baru berhasil ditambahkan.';
    } catch (KasKuException $e) {
        $error = $e->getMessage();=
    }
}

$daftarUser = $service->getSemuaUser();

require_once __DIR__ . '/includes/header.php';
?>

<?php if ($pesan): ?><div class="alert alert-success"><?= htmlspecialchars($pesan) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if ($currentUser instanceof Pengurus): ?>
<div class="card">
    <h3>Tambah Anggota / Pengurus Baru</h3>
    <form method="POST">
        <div class="grid-3">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" required>
            </div>
            <div class="form-group">
                <label>NIM</label>
                <input type="text" name="nim" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
        </div>
        <div class="grid-3">
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Role (Polimorfisme)</label>
                <select name="role">
                    <option value="anggota">Anggota</option>
                    <option value="pengurus">Pengurus</option>
                </select>
            </div>
            <div class="form-group">
                <label>Jabatan</label>
                <input type="text" name="jabatan" placeholder="Contoh: Sekretaris / Anggota Divisi" required>
            </div>
        </div>
        <button type="submit" class="btn">Simpan Pengguna</button>
    </form>
</div>
<?php endif; ?>

<div class="card">
    <h3>Daftar Anggota & Pengurus Organisasi</h3>
    <table>
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Jabatan</th>
                <th>Hak Akses (Polymorphism)</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($daftarUser as $usr): ?>
            <tr>
                <td><?= htmlspecialchars($usr->getNim()) ?></td>
                <td><?= htmlspecialchars($usr->getNama()) ?></td>
                <td><?= htmlspecialchars($usr->getEmail()) ?></td>
                <td><span class="badge badge-info"><?= ucfirst($usr->getRole()) ?></span></td>
                <td><?= htmlspecialchars($usr->getJabatan()) ?></td>
                <td><?= htmlspecialchars($usr->getHakAkses()) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
