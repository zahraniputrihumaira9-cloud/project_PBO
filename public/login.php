<?php
session_start();
require_once __DIR__ . '/../src/autoload.php';

use KasKu\Core\KasService;
use KasKu\Core\KoneksiPDO;
use KasKu\Exceptions\KasKuException;

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $service = new KasService(new KoneksiPDO());
        $user = $service->login($_POST['email'] ?? '', $_POST['password'] ?? '');
        if ($user) {
            $_SESSION['user_id'] = $user->getId();
            header('Location: index.php');
            exit;
        } else {
            $error = 'Email atau password salah.';
        }
    } catch (KasKuException $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KasKu EventSpace</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container login-wrapper">
    <div class="card">
        <h2>Masuk ke KasKu</h2>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="contoh: kiki@kasku.ac.id" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Password (demo: 123456)" required>
            </div>
            <button type="submit" class="btn" style="width: 100%;">Login</button>
        </form>
        <p style="margin-top: 14px; font-size: 12px; color: #555;">
            <strong>Akun Demo (password: 123456):</strong><br>
            Pengurus: rani@kasku.ac.id / kiki@kasku.ac.id / rifat@kasku.ac.id<br>
            Anggota: acha@kasku.ac.id
        </p>
    </div>
</div>
</body>
</html>
