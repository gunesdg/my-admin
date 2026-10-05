<?php
require_once __DIR__ . '/db.php';

// Giriş yapmış kullanıcıyı döndürür, yoksa null.
// Rol ve aktiflik her istekte veritabanından okunur (değişiklik hemen geçerli olsun diye).
function kullanici(): ?array
{
    global $db;
    static $onbellek = false;

    if ($onbellek !== false) {
        return $onbellek;
    }

    $id = $_SESSION['user_id'] ?? null;
    if (!$id) {
        return $onbellek = null;
    }

    $stmt = $db->prepare("SELECT id, ad, soyad, email, rol, aktif FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $k = $stmt->fetch();

    // Kullanıcı silinmiş ya da pasif yapılmışsa oturumu düşür
    if (!$k || !$k['aktif']) {
        unset($_SESSION['user_id']);
        return $onbellek = null;
    }

    return $onbellek = $k;
}

// Giriş yapılmamışsa giriş sayfasına yollar
function giris_zorunlu(): array
{
    $k = kullanici();
    if (!$k) {
        header('Location: /giris.php');
        exit;
    }
    return $k;
}
// Sadece yöneticilerin girebildiği sayfalar için
function admin_zorunlu(): array
{
    $k = giris_zorunlu();
    if ($k['rol'] !== 'admin') {
        flash('error', 'Bu sayfaya erişim yetkin yok.');
        header('Location: /');
        exit;
    }
    return $k;
}