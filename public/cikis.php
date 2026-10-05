<?php
require __DIR__ . '/../app/auth.php';

// Sadece geçerli anahtarlı POST isteği çıkış yaptırır
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_kontrol()) {
    header('Location: /');
    exit;
}

$_SESSION = [];
session_regenerate_id(true);
flash('success', 'Çıkış yapıldı.');
header('Location: /giris.php');
exit;