<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../app/db.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM gorevler WHERE id = ?");
$stmt->execute([$id]);
$gorev = $stmt->fetch();

// Görev yoksa listeye dön
if (!$gorev) {
    header('Location: /gorevler.php');
    exit;
}

$hatalar  = [];
$baslik   = $gorev['baslik'];
$oncelik  = $gorev['oncelik'];
$durum    = $gorev['durum'];
$sonTarih = $gorev['son_tarih'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $baslik   = trim($_POST['baslik'] ?? '');
    $oncelik  = $_POST['oncelik'] ?? '';
    $durum    = $_POST['durum'] ?? '';
    $sonTarih = $_POST['son_tarih'] ?? '';

    if ($baslik === '') {
        $hatalar[] = 'Görev başlığı boş olamaz.';
    } elseif (strlen($baslik) > 300) {
        $hatalar[] = 'Görev başlığı çok uzun.';
    }

    if (!in_array($oncelik, ['yuksek', 'orta', 'dusuk'], true)) {
        $hatalar[] = 'Geçersiz öncelik seçildi.';
    }

    if (!in_array($durum, ['bekliyor', 'tamamlandi'], true)) {
        $hatalar[] = 'Geçersiz durum seçildi.';
    }

    if ($sonTarih !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $sonTarih)) {
        $hatalar[] = 'Son tarih geçerli bir tarih olmalı.';
    }

    if (!$hatalar) {
        $guncelle = $db->prepare(
            "UPDATE gorevler SET baslik = ?, oncelik = ?, durum = ?, son_tarih = ? WHERE id = ?"
        );
        $guncelle->execute([$baslik, $oncelik, $durum, $sonTarih !== '' ? $sonTarih : null, $id]);

        $_SESSION['mesaj'] = 'Görev güncellendi.';
        header('Location: /gorevler.php');
        exit;
    }
}

require __DIR__ . '/../views/layout/head.php';
require __DIR__ . '/../views/layout/navbar.php';
require __DIR__ . '/../views/layout/sidebar.php';
?>
    <div class="content-wrapper">
        <section class="content-header">
            <h1>Görevi Düzenle <small>No: <?= $id ?></small></h1>
        </section>

        <section class="content">
            <div class="row">
                <div class="col-md-6">

                    <?php if ($hatalar): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($hatalar as $h): ?>
                                <div><?= htmlspecialchars($h) ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title">Görev bilgileri</h3>
                        </div>

                        <form method="post" action="/gorev-duzenle.php?id=<?= $id ?>">
                            <div class="box-body">
                                <div class="form-group">
                                    <label for="baslik">Başlık</label>
                                    <input type="text" class="form-control" id="baslik" name="baslik"
                                           maxlength="150" value="<?= htmlspecialchars($baslik) ?>">
                                </div>

                                <div class="form-group">
                                    <label for="oncelik">Öncelik</label>
                                    <select class="form-control" id="oncelik" name="oncelik">
                                        <option value="yuksek" <?= $oncelik === 'yuksek' ? 'selected' : '' ?>>Yüksek</option>
                                        <option value="orta"   <?= $oncelik === 'orta'   ? 'selected' : '' ?>>Orta</option>
                                        <option value="dusuk"  <?= $oncelik === 'dusuk'  ? 'selected' : '' ?>>Düşük</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="durum">Durum</label>
                                    <select class="form-control" id="durum" name="durum">
                                        <option value="bekliyor"   <?= $durum === 'bekliyor'   ? 'selected' : '' ?>>Bekliyor</option>
                                        <option value="tamamlandi" <?= $durum === 'tamamlandi' ? 'selected' : '' ?>>Tamamlandı</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="son_tarih">Son tarih</label>
                                    <input type="date" class="form-control" id="son_tarih" name="son_tarih"
                                           value="<?= htmlspecialchars($sonTarih) ?>">
                                </div>
                            </div>

                            <div class="box-footer">
                                <button type="submit" class="btn btn-primary">Güncelle</button>
                                <a href="/gorevler.php" class="btn btn-default">Vazgeç</a>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </section>
    </div>
<?php
require __DIR__ . '/../views/layout/footer.php';
require __DIR__ . '/../views/layout/control-sidebar.php';
require __DIR__ . '/../views/layout/scripts.php';