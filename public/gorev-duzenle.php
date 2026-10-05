<?php
require __DIR__ . '/../app/auth.php';
$k = giris_zorunlu();

$id = (int)get_metin('id');

// Görev bu kullanıcıya ait değilse hiç bulunamaz (başkasının numarasını yazsa bile)
$stmt = $db->prepare("SELECT * FROM gorevler WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $k['id']]);
$gorev = $stmt->fetch();

if (!$gorev) {
    flash('error', 'Görev bulunamadı.');
    header('Location: /gorevler.php');
    exit;
}

$hatalar  = [];
$baslik   = $gorev['baslik'];
$oncelik  = $gorev['oncelik'];
$durum    = $gorev['durum'];
$sonTarih = $gorev['son_tarih'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $baslik   = post_metin('baslik');
    $oncelik  = post_metin('oncelik');
    $durum    = post_metin('durum');
    $sonTarih = post_metin('son_tarih');

    if (!csrf_kontrol()) {
        $hatalar[] = 'Oturum süresi doldu, sayfayı yenileyip tekrar dene.';
    }
    if ($baslik === '') {
        $hatalar[] = 'Görev başlığı boş olamaz.';
    } elseif (metin_uzunluk($baslik) > 150) {
        $hatalar[] = 'Görev başlığı en fazla 150 karakter olabilir.';
    }
    if (!isset(ONCELIKLER[$oncelik])) {
        $hatalar[] = 'Geçersiz öncelik seçildi.';
    }
    if (!isset(DURUMLAR[$durum])) {
        $hatalar[] = 'Geçersiz durum seçildi.';
    }
    if ($sonTarih !== '' && !tarih_gecerli($sonTarih)) {
        $hatalar[] = 'Son tarih geçerli bir tarih olmalı.';
    }

    if (!$hatalar) {
        $guncelle = $db->prepare(
                "UPDATE gorevler SET baslik = ?, oncelik = ?, durum = ?, son_tarih = ?
             WHERE id = ? AND user_id = ?"
        );
        $guncelle->execute([$baslik, $oncelik, $durum, $sonTarih !== '' ? $sonTarih : null, $id, $k['id']]);

        flash('success', 'Görev güncellendi.');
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
                            <?= csrf_field() ?>
                            <div class="box-body">
                                <div class="form-group">
                                    <label for="baslik">Başlık</label>
                                    <input type="text" class="form-control" id="baslik" name="baslik"
                                           maxlength="150" value="<?= htmlspecialchars($baslik) ?>">
                                </div>

                                <div class="form-group">
                                    <label for="oncelik">Öncelik</label>
                                    <select class="form-control" id="oncelik" name="oncelik">
                                        <?php foreach (ONCELIKLER as $anahtar => $o): ?>
                                            <option value="<?= $anahtar ?>" <?= $oncelik === $anahtar ? 'selected' : '' ?>><?= $o[0] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="durum">Durum</label>
                                    <select class="form-control" id="durum" name="durum">
                                        <?php foreach (DURUMLAR as $anahtar => $d): ?>
                                            <option value="<?= $anahtar ?>" <?= $durum === $anahtar ? 'selected' : '' ?>><?= $d[0] ?></option>
                                        <?php endforeach; ?>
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