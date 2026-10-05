<?php
// Sadece terminalden: php gecis-adim2.php  (birden fazla çalıştırılsa da zarar vermez)
if (PHP_SAPI !== 'cli') {
    exit('Bu betik sadece terminalden çalıştırılabilir.');
}
// php olustur-admin.php            → yönetici
// php olustur-admin.php kullanici  → normal kullanıcı (admin paneli gelene kadar geçici)
$rol = (($argv[1] ?? '') === 'kullanici') ? 'kullanici' : 'admin';
require __DIR__ . '/app/db.php';

$admin = $db->query("SELECT id, email FROM users WHERE rol = 'admin' ORDER BY id LIMIT 1")->fetch();
if (!$admin) {
    exit("Önce 'php olustur-admin.php' ile bir yönetici oluştur.\n");
}

$db->beginTransaction();

// 1) user_id sütunu yoksa ekle
$sutunlar = array_column($db->query("PRAGMA table_info(gorevler)")->fetchAll(), 'name');
if (!in_array('user_id', $sutunlar, true)) {
    $db->exec("ALTER TABLE gorevler ADD COLUMN user_id INTEGER REFERENCES users(id) ON DELETE CASCADE");
    echo "user_id sütunu eklendi.\n";
}

// 2) Sahipsiz görevleri ilk yöneticiye ver
$stmt = $db->prepare("UPDATE gorevler SET user_id = ? WHERE user_id IS NULL");
$stmt->execute([$admin['id']]);
echo $stmt->rowCount() . " görev {$admin['email']} hesabına atandı.\n";

// 3) Eski durum adını yenisiyle değiştir
$n = $db->exec("UPDATE gorevler SET durum = 'yapilacak' WHERE durum = 'bekliyor'");
echo "$n görevin durumu 'bekliyor' → 'yapilacak' yapıldı.\n";

$db->exec("CREATE INDEX IF NOT EXISTS idx_gorevler_user ON gorevler(user_id)");

$db->commit();
echo "Tamam.\n";