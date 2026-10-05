<?php
require __DIR__ . '/../app/auth.php';

$mevcut = kullanici();
if ($mevcut) {
    header('Location: ' . ($mevcut['rol'] === 'admin' ? '/admin/' : '/'));
    exit;
}

// Hangi sekme seçili? Sadece iki değer kabul edilir.
$tip = ($_SERVER['REQUEST_METHOD'] === 'POST') ? post_metin('giris_tipi') : get_metin('tip');
if (!in_array($tip, ['kullanici', 'admin'], true)) {
    $tip = 'kullanici';
}

$hata  = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(post_metin('email'));
    $sifre = $_POST['sifre'] ?? '';
    if (!is_string($sifre)) {
        $sifre = '';
    }

    if (!csrf_kontrol()) {
        $hata = 'Oturum süresi doldu, sayfayı yenileyip tekrar dene.';
    } else {
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $k = $stmt->fetch();

        if (!$k || !password_verify($sifre, $k['sifre'])) {
            $hata = 'E-posta veya şifre hatalı.';
        } elseif (!$k['aktif']) {
            $hata = 'Hesabın pasif durumda. Yöneticiyle iletişime geç.';
        } elseif ($tip === 'admin' && $k['rol'] !== 'admin') {
            $hata = 'Bu hesap yönetici hesabı değil. "Kullanıcı Girişi" sekmesini kullan.';
        } elseif ($tip === 'kullanici' && $k['rol'] === 'admin') {
            $hata = 'Bu bir yönetici hesabı. "Yönetici Girişi" sekmesini kullan.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$k['id'];
            flash('success', 'Hoş geldin.');
            header('Location: ' . ($k['rol'] === 'admin' ? '/admin/' : '/'));
            exit;
        }
    }
}

$flash = pull_flash();
$adminSekme = ($tip === 'admin');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giriş | Görev Listem</title>
    <link rel="stylesheet" href="/assets/vendor/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="/assets/css/AdminLTE.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
    <div class="login-logo"><a href="/"><b>Görev</b>Listem</a></div>

    <div class="login-box-body">

        <ul class="nav nav-tabs nav-justified" style="margin-bottom:20px">
            <li class="<?= !$adminSekme ? 'active' : '' ?>">
                <a href="/giris.php?tip=kullanici"><i class="fa fa-user"></i> Kullanıcı Girişi</a>
            </li>
            <li class="<?= $adminSekme ? 'active' : '' ?>">
                <a href="/giris.php?tip=admin"><i class="fa fa-shield"></i> Yönetici Girişi</a>
            </li>
        </ul>

        <p class="login-box-msg">
            <?= $adminSekme ? 'Yönetici hesabınla giriş yap' : 'Kullanıcı hesabınla giriş yap' ?>
        </p>

        <?php if ($hata): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($hata) ?></div>
        <?php endif; ?>

        <form method="post" action="/giris.php">
            <?= csrf_field() ?>
            <input type="hidden" name="giris_tipi" value="<?= $tip ?>">

            <div class="form-group has-feedback">
                <input type="email" name="email" class="form-control" placeholder="E-posta"
                       value="<?= htmlspecialchars($email) ?>" required autofocus>
                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
            </div>

            <div class="form-group has-feedback">
                <input type="password" name="sifre" class="form-control" placeholder="Şifre" required>
                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-flat">
                <?= $adminSekme ? 'Giriş yap' : 'Giriş yap' ?>
            </button>
        </form>
    </div>
</div>

<script src="/assets/vendor/sweetalert2/sweetalert2.all.min.js"></script>
<?php if ($flash): ?>
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: <?= js_json($flash['tip']) ?>,
            title: <?= js_json($flash['mesaj']) ?>,
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    </script>
<?php endif; ?>
</body>
</html>