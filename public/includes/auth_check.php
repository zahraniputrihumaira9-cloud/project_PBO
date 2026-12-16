<?php
session_start();
require_once __DIR__ . '/../../src/autoload.php';

use KasKu\Core\KasService;
use KasKu\Core\KoneksiPDO;

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$koneksi = new KoneksiPDO();
$service = new KasService($koneksi);
$currentUser = $service->getUserById((int)$_SESSION['user_id']);

if (!$currentUser) {
    session_destroy();
    header('Location: login.php');
    exit;
}
