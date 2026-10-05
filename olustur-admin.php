<?php
// Sadece terminalden çalışır.
//   php olustur-admin.php            → yönetici hesabı
//   php olustur-admin.php kullanici  → normal kullanıcı (admin paneli gelene kadar geçici)
if (PHP_SAPI !== 'cli') {
    exit('Bu betik sadece terminalden çalıştırılabilir.');
}
// php olustur-admin.php            → yönetici
// php olustur-admin.php kullanici  → normal kullanıcı (admin paneli gelene kadar geçici)
$rol = (($argv[1] ?? '') === 'kullanici') ? 'kullanici' : 'admin';
require __DIR__ . '/app/db.php';

$rol = (($argv[1] ?? '') === 'kullanici') ? 'kullanici' : 'admin';

$db->exec("
    CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        ad TEXT NOT NULL,
        soyad TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        sifre TEXT NOT NULL,
        rol TEXT NOT NULL DEFAULT 'kullanici',
        aktif INTEGER NOT NULL DEFAULT 1,
        olusturma TEXT DEFAULT CURRENT_TIMESTAMP
    )
");

function sor(string $soru): string
{
    echo $soru;
    return trim((string)fgets(STDIN));
}

echo "Yeni hesap oluşturuluyor ($rol).\n";
$ad    = sor('Ad: ');
$soyad = sor('Soyad: ');
$email = strtolower(sor('E-posta: '));
$sifre = sor('Şifre (en az 8 karakter): ');

if ($ad === '' || $soyad === '') {
    exit("Ad ve soyad boş olamaz.\n");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Geçerli bir e-posta gir.\n");
}
if (strlen($sifre) < 8) {
    exit("Şifre en az 8 karakter olmalı.\n");
}

try {
    $stmt = $db->prepare(
        "INSERT INTO users (ad, soyad, email, sifre, rol) VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->execute([$ad, $soyad, $email, password_hash($sifre, PASSWORD_DEFAULT), $rol]);
    echo "Hesap oluşturuldu ($rol): $email\n";
    $stmt->execute([$ad, $soyad, $email, password_hash($sifre, PASSWORD_DEFAULT), $rol]);
    echo "Hesap oluşturuldu ($rol): $email\n";
}
catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo "Bu e-posta zaten kayıtlı.\n";
    } else {
        throw $e;
    }
}