<?php
require __DIR__ . '/../app/auth.php';
$k     = giris_zorunlu();
$admin = ($k['rol'] === 'admin');

// Yönetici, görev atayabileceği aktif kullanıcıların listesini görür
$atanabilirler = [];
if ($admin) {
    $atanabilirler = $db->query(
            "SELECT id, ad, soyad, email FROM users WHERE aktif = 1 ORDER BY ad, soyad"
    )->fetchAll();
}
$atanabilirIdler = array_map('intval', array_column($atanabilirler, 'id'));

$hatalar  = [];
$baslik   = '';
$oncelik  = 'orta';
$sonTarih = '';
$atananId = (int)$k['id'];

// Adres çubuğundan ön seçim: /gorev-ekle.php?kullanici=3 (yalnızca yönetici)
if ($admin) {
    $istenen = (int)get_metin('kullanici');
    if (in_array($istenen, $atanabilirIdler, true)) {
        $atananId = $istenen;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $baslik   = post_metin('baslik');
    $oncelik  = post_metin('oncelik');
    $sonTarih = post_metin('son_tarih');

    if (!csrf_kontrol()) {
        $hatalar[] = 'Oturum süresi doldu, sayfayı yenileyip tekrar dene.';
    }

    // Normal kullanıcıdan gelen user_id yok sayılır: sadece kendine görev ekleyebilir
    if ($admin) {
        $atananId = (int)post_metin('user_id');
        if (!in_array($atananId, $atanabilirIdler, true)) {
            $hatalar[] = 'Görevin atanacağı aktif bir kullanıcı seç.';
        }
    } else {
        $atananId = (int)$k['id'];
    }

    if ($baslik === '') {
        $hatalar[] = 'Görev başlığı boş olamaz.';
    } elseif (metin_uzunluk($baslik) > 150) {
        $hatalar[] = 'Görev başlığı en fazla 150 karakter olabilir.';
    }
    if (!isset(ONCELIKLER[$oncelik])) {
        $hatalar[] = 'Geçersiz öncelik seçildi.';
    }
    if ($sonTarih !== '' && !tarih_gecerli($sonTarih)) {
        $hatalar[] = 'Son tarih geçerli bir tarih olmalı.';
    }

    if (!$hatalar) {
        $stmt = $db->prepare(
                "INSERT INTO gorevler (user_id, baslik, durum, oncelik, son_tarih)
             VALUES (?, ?, 'yapilacak', ?, ?)"
        );
        $stmt->execute([$atananId, $baslik, $oncelik, $sonTarih !== '' ? $sonTarih : null]);

        if ($admin && $atananId !== (int)$k['id']) {
            flash('success', 'Görev kullanıcıya atandı.');
            header('Location: /admin/kullanici-gorevler.php?id=' . $atananId);
        } else {
            flash('success', 'Görev eklendi.');
            header('Location: /gorevler.php');
        }
        exit;
    }
}

require __DIR__ . '/../views/layout/head.php';
require __DIR__ . '/../views/layout/navbar.php';
require __DIR__ . '/../views/layout/sidebar.php';
?>
    <div class="content-wrapper">
        <section class="content-header">
            <h1>Yeni Görev <small><?= $admin ? 'Görev ekle / ata' : 'Görev ekle' ?></small></h1>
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

                        <form method="post" action="/gorev-ekle.php">
                            <?= csrf_field() ?>
                            <div class="box-body">

                                <?php if ($admin): ?>
                                    <div class="form-group">
                                        <label for="user_id">Görev kime atanacak?</label>
                                        <select class="form-control" id="user_id" name="user_id">
                                            <?php foreach ($atanabilirler as $u): ?>
                                                <option value="<?= (int)$u['id'] ?>"
                                                        <?= (int)$u['id'] === $atananId ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars( ' ' . $u['email'] . '') ?>

                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                <?php endif; ?>

                                <div class="form-group">
                                    <label for="baslik">Başlık</label>
                                    <input type="text" class="form-control" id="baslik" name="baslik"
                                           placeholder="Ne yapılacak?" maxlength="150"
                                           value="<?= htmlspecialchars($baslik) ?>">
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
                                    <label for="son_tarih">Son tarih</label>
                                    <input type="date" class="form-control" id="son_tarih" name="son_tarih"
                                           value="<?= htmlspecialchars($sonTarih) ?>">
                                </div>
                            </div>

                            <div class="box-footer">
                                <button type="submit" class="btn btn-primary">Kaydet</button>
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