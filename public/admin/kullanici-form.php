<?php
require __DIR__ . '/../../app/auth.php';
$k = admin_zorunlu();

$id      = (int)get_metin('id');
$duzenle = $id > 0;
$kendisi = $duzenle && $id === (int)$k['id'];

$hedef = null;
if ($duzenle) {
    $s = $db->prepare("SELECT * FROM users WHERE id = ?");
    $s->execute([$id]);
    $hedef = $s->fetch();
    if (!$hedef) {
        flash('error', 'Kullanıcı bulunamadı.');
        header('Location: /admin/kullanicilar.php');
        exit;
    }
}

$hatalar = [];
$ad      = $hedef['ad']    ?? '';
$soyad   = $hedef['soyad'] ?? '';
$email   = $hedef['email'] ?? '';
$rol     = $hedef['rol']   ?? 'kullanici';
$aktif   = $hedef ? (int)$hedef['aktif'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad    = post_metin('ad');
    $soyad = post_metin('soyad');
    $email = strtolower(post_metin('email'));
    $rol   = post_metin('rol');
    $aktif = post_metin('aktif') === '1' ? 1 : 0;
    $sifre = $_POST['sifre'] ?? '';
    if (!is_string($sifre)) {
        $sifre = '';
    }

    // Kendi hesabında rol ve aktiflik değiştirilemez (yönetici kalmama riskine karşı)
    if ($kendisi) {
        $rol   = $hedef['rol'];
        $aktif = 1;
    }

    if (!csrf_kontrol()) {
        $hatalar[] = 'Oturum süresi doldu, sayfayı yenileyip tekrar dene.';
    }
    if ($ad === '' || $soyad === '') {
        $hatalar[] = 'Ad ve soyad boş olamaz.';
    } elseif (metin_uzunluk($ad) > 50 || metin_uzunluk($soyad) > 50) {
        $hatalar[] = 'Ad ve soyad en fazla 50 karakter olabilir.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $hatalar[] = 'Geçerli bir e-posta gir.';
    }
    if (!in_array($rol, ['admin', 'kullanici'], true)) {
        $hatalar[] = 'Geçersiz rol seçildi.';
    }
    if (!$duzenle || $sifre !== '') {
        if (strlen($sifre) < 8) {
            $hatalar[] = 'Şifre en az 8 karakter olmalı.';
        } elseif (strlen($sifre) > 72) {
            $hatalar[] = 'Şifre en fazla 72 karakter olabilir.';
        }
    }

    if (!$hatalar) {
        $s = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $s->execute([$email, $id]);
        if ($s->fetch()) {
            $hatalar[] = 'Bu e-posta başka bir hesapta kayıtlı.';
        }
    }

    if (!$hatalar) {
        if ($duzenle) {
            if ($sifre !== '') {
                $db->prepare(
                    "UPDATE users SET ad=?, soyad=?, email=?, rol=?, aktif=?, sifre=? WHERE id=?"
                )->execute([$ad, $soyad, $email, $rol, $aktif, password_hash($sifre, PASSWORD_DEFAULT), $id]);
            } else {
                $db->prepare(
                    "UPDATE users SET ad=?, soyad=?, email=?, rol=?, aktif=? WHERE id=?"
                )->execute([$ad, $soyad, $email, $rol, $aktif, $id]);
            }
            flash('success', 'Kullanıcı güncellendi.');
        } else {
            $db->prepare(
                "INSERT INTO users (ad, soyad, email, sifre, rol, aktif) VALUES (?, ?, ?, ?, ?, ?)"
            )->execute([$ad, $soyad, $email, password_hash($sifre, PASSWORD_DEFAULT), $rol, $aktif]);
            flash('success', 'Kullanıcı eklendi.');
        }
        header('Location: /admin/kullanicilar.php');
        exit;
    }
}

require __DIR__ . '/../../views/layout/head.php';
require __DIR__ . '/../../views/layout/navbar.php';
require __DIR__ . '/../../views/layout/sidebar.php';
?>
    <div class="content-wrapper">
        <section class="content-header">
            <h1><?= $duzenle ? 'Kullanıcıyı Düzenle' : 'Yeni Kullanıcı' ?></h1>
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
                        <form method="post" action="/admin/kullanici-form.php<?= $duzenle ? '?id=' . $id : '' ?>">
                            <?= csrf_field() ?>
                            <div class="box-body">

                                <div class="form-group">
                                    <label for="ad">Ad</label>
                                    <input type="text" class="form-control" id="ad" name="ad" maxlength="50"
                                           value="<?= htmlspecialchars($ad) ?>">
                                </div>

                                <div class="form-group">
                                    <label for="soyad">Soyad</label>
                                    <input type="text" class="form-control" id="soyad" name="soyad" maxlength="50"
                                           value="<?= htmlspecialchars($soyad) ?>">
                                </div>

                                <div class="form-group">
                                    <label for="email">E-posta</label>
                                    <input type="email" class="form-control" id="email" name="email" maxlength="190"
                                           value="<?= htmlspecialchars($email) ?>">
                                </div>

                                <div class="form-group">
                                    <label for="sifre"><?= $duzenle ? 'Yeni şifre' : 'Şifre' ?></label>
                                    <input type="password" class="form-control" id="sifre" name="sifre"
                                           autocomplete="new-password" maxlength="72">
                                    <p class="help-block">
                                        <?= $duzenle
                                            ? 'Değiştirmek istemiyorsan boş bırak.'
                                            : 'En az 8 karakter. Kullanıcıya bu şifreyi sen iletirsin.' ?>
                                        <label style="font-weight:normal; margin-left:10px">
                                            <input type="checkbox"
                                                   onclick="document.getElementById('sifre').type = this.checked ? 'text' : 'password'">
                                            Göster
                                        </label>
                                    </p>
                                </div>

                                <div class="form-group">
                                    <label for="rol">Rol</label>
                                    <select class="form-control" id="rol" name="rol" <?= $kendisi ? 'disabled' : '' ?>>
                                        <option value="kullanici" <?= $rol === 'kullanici' ? 'selected' : '' ?>>Kullanıcı</option>
                                        <option value="admin"     <?= $rol === 'admin'     ? 'selected' : '' ?>>Yönetici</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="aktif">Hesap durumu</label>
                                    <select class="form-control" id="aktif" name="aktif" <?= $kendisi ? 'disabled' : '' ?>>
                                        <option value="1" <?= $aktif ? 'selected' : '' ?>>Aktif</option>
                                        <option value="0" <?= !$aktif ? 'selected' : '' ?>>Pasif (giriş yapamaz)</option>
                                    </select>
                                    <?php if ($kendisi): ?>
                                        <p class="help-block">Kendi rolünü ve durumunu değiştiremezsin.</p>
                                    <?php endif; ?>
                                </div>

                            </div>
                            <div class="box-footer">
                                <button type="submit" class="btn btn-primary"><?= $duzenle ? 'Güncelle' : 'Kaydet' ?></button>
                                <a href="/admin/kullanicilar.php" class="btn btn-default">Vazgeç</a>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </section>
    </div>
<?php
require __DIR__ . '/../../views/layout/footer.php';
require __DIR__ . '/../../views/layout/control-sidebar.php';
require __DIR__ . '/../../views/layout/scripts.php';