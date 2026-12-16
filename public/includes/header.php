<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KasKu - Sistem Manajemen Kas & Event Kampus</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar">
    <div class="container nav-inner">
        <a href="index.php" class="brand">KasKu<span>EventSpace</span></a>
        <ul class="nav-links">
            <li><a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Dashboard</a></li>
            <li><a href="kas.php" class="<?= $currentPage === 'kas.php' ? 'active' : '' ?>">Kas Organisasi</a></li>
            <li><a href="event.php" class="<?= $currentPage === 'event.php' ? 'active' : '' ?>">Event Kampus</a></li>
            <li><a href="anggota.php" class="<?= $currentPage === 'anggota.php' ? 'active' : '' ?>">Anggota</a></li>
        </ul>
        <div class="user-info">
            <span><?= htmlspecialchars($currentUser->getNama()) ?> (<?= htmlspecialchars(ucfirst($currentUser->getRole())) ?>)</span>
            <a href="logout.php" class="btn btn-sm btn-danger">Keluar</a>
        </div>
    </div>
</nav>
<main class="container">
