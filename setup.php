<?php
require __DIR__ . '/app/db.php';

$db->exec("
    CREATE TABLE IF NOT EXISTS gorevler (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        baslik TEXT NOT NULL,
        durum TEXT NOT NULL DEFAULT 'bekliyor',
        oncelik TEXT NOT NULL DEFAULT 'orta',
        son_tarih TEXT,
        olusturma TEXT DEFAULT CURRENT_TIMESTAMP
    )
");

$stmt = $db->prepare("INSERT INTO gorevler (baslik, durum, oncelik, son_tarih) VALUES (?, ?, ?, ?)");
$ornekler = [
    ['Market alışverişi', 'bekliyor',   'orta',   date('Y-m-d', strtotime('+2 days'))],
    ['Rapor hazırla',     'bekliyor',   'yuksek', date('Y-m-d', strtotime('-1 days'))],
    ['Faturaları öde',    'tamamlandi', 'yuksek', date('Y-m-d', strtotime('-3 days'))],
    ['Spor yap',          'bekliyor',   'dusuk',  date('Y-m-d', strtotime('+5 days'))],
    ['Toplantı notları',  'tamamlandi', 'orta',   date('Y-m-d', strtotime('-2 days'))],
];
foreach ($ornekler as $o) {
    $stmt->execute($o);
}
echo "Tamam, tablo ve örnek veriler oluşturuldu.\n";