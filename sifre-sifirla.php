<?php
// Sadece terminalden: php sifre-sifirla.php
if (PHP_SAPI !== 'cli') {
    exit('Bu betik sadece terminalden çalıştırılabilir.');
}

require __DIR__ . '/app/db.php';

function sor(string $soru): string
{
    echo $soru;
    return trim((string)fgets(STDIN));
}

$kullanicilar = $db->query("SELECT id, ad, soyad, email, rol, aktif FROM users ORDER BY id")->fetchAll();

if (!$kullanicilar) {
    exit("Hiç kullanıcı yok. Önce 'php olustur-admin.php' çalıştır.\n");
}

echo "Kayıtlı kullanıcılar:\n";
foreach ($kullanicilar as $k) {
    printf(
        "  #%d  %s %s  <%s>  rol: %s  %s\n",
        $k['id'], $k['ad'], $k['soyad'], $k['email'], $k['rol'],
        $k['aktif'] ? 'aktif' : 'PASİF'
    );
}
echo "\n";

$email = strtolower(sor('Şifresi sıfırlanacak e-posta: '));
$sifre = sor('Yeni şifre (en az 8 karakter): ');

if (strlen($sifre) < 8) {
    exit("Şifre en az 8 karakter olmalı.\n");
}

$stmt = $db->prepare("UPDATE users SET sifre = ?, aktif = 1 WHERE email = ?");
$stmt->execute([password_hash($sifre, PASSWORD_DEFAULT), $email]);

if ($stmt->rowCount() === 0) {
    echo "Bu e-posta kayıtlı değil, yukarıdaki listeden aynen yaz.\n";
} else {
    echo "Şifre güncellendi, hesap aktif. Şimdi giriş yapabilirsin.\n";
}