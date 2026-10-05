<?php
require __DIR__ . '/../../app/auth.php';
$k = admin_zorunlu();

$say = function (string $sql, array $param = []) use ($db): int {
    $s = $db->prepare($sql);
    $s->execute($param);
    return (int)$s->fetchColumn();
};

$toplamKullanici = $say("SELECT COUNT(*) FROM users");
$aktifKullanici  = $say("SELECT COUNT(*) FROM users WHERE aktif = 1");
$toplamGorev     = $say("SELECT COUNT(*) FROM gorevler");
$tamamlanan      = $say("SELECT COUNT(*) FROM gorevler WHERE durum = 'tamamlandi'");
$bekleyen        = $say("SELECT COUNT(*) FROM gorevler WHERE durum != 'tamamlandi'");
$geciken         = $say("SELECT COUNT(*) FROM gorevler WHERE durum != 'tamamlandi' AND son_tarih < ?", [bugun()]);

$sonKullanicilar = $db->query("SELECT * FROM users ORDER BY id DESC LIMIT 5")->fetchAll();

require __DIR__ . '/../../views/layout/head.php';
require __DIR__ . '/../../views/layout/navbar.php';
require __DIR__ . '/../../views/layout/sidebar.php';
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>Yönetim Paneli <small>Genel durum</small></h1>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-4 col-sm-6 col-xs-12">
                <div class="info-box">
                    <span class="info-box-icon bg-aqua"><i class="fa fa-users"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Toplam kullanıcı</span>
                        <span class="info-box-number"><?= $toplamKullanici ?> <small>(<?= $aktifKullanici ?> aktif)</small></span>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 col-xs-12">
                <div class="info-box">
                    <span class="info-box-icon bg-purple"><i class="fa fa-tasks"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Toplam görev</span>
                        <span class="info-box-number"><?= $toplamGorev ?></span>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 col-xs-12">
                <div class="info-box">
                    <span class="info-box-icon bg-green"><i class="fa fa-check"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Tamamlanan görev</span>
                        <span class="info-box-number"><?= $tamamlanan ?></span>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 col-xs-12">
                <div class="info-box">
                    <span class="info-box-icon bg-yellow"><i class="fa fa-clock-o"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Bekleyen görev</span>
                        <span class="info-box-number"><?= $bekleyen ?></span>
                    </div>
                </div>
            </div>
            <div