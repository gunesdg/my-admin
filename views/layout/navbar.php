<?php
if (!isset($db)) {
    require_once __DIR__ . '/../../app/db.php';
}

$gecikenSayi = (int)$db->query(
        "SELECT COUNT(*) FROM gorevler WHERE durum = 'bekliyor' AND son_tarih < date('now')"
)->fetchColumn();
$gecikenListe = $db->query(
        "SELECT baslik, son_tarih FROM gorevler
     WHERE durum = 'bekliyor' AND son_tarih < date('now')
     ORDER BY son_tarih ASC LIMIT 5"
)->fetchAll();

$yaklasanSayi = (int)$db->query(
        "SELECT COUNT(*) FROM gorevler
     WHERE durum = 'bekliyor' AND son_tarih BETWEEN date('now') AND date('now', '+3 days')"
)->fetchColumn();
$yaklasanListe = $db->query(
        "SELECT baslik, son_tarih FROM gorevler
     WHERE durum = 'bekliyor' AND son_tarih BETWEEN date('now') AND date('now', '+3 days')
     ORDER BY son_tarih ASC LIMIT 5"
)->fetchAll();
?>
<header class="main-header">
    <a href="/" class="logo">
        <span class="logo-mini"><b>G</b>L</span>
        <span class="logo-lg"><b>Görev</b>Listem</span>
    </a>

    <nav class="navbar navbar-static-top">
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
            <span class="sr-only">Menüyü aç/kapat</span>
        </a>

        <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">

                <!-- Geciken görevler -->
                <li class="dropdown notifications-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="fa fa-bell-o"></i>
                        <?php if ($gecikenSayi > 0): ?>
                            <span class="label label-danger"><?= $gecikenSayi ?></span>
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="header">
                            <?= $gecikenSayi > 0 ? "$gecikenSayi geciken görevin var" : 'Geciken görevin yok' ?>
                        </li>
                        <li>
                            <ul class="menu">
                                <?php foreach ($gecikenListe as $g): ?>
                                    <li>
                                        <a href="/gorevler.php?durum=bekliyor">
                                            <i class="fa fa-warning text-red"></i>
                                            <?= htmlspecialchars($g['baslik']) ?>
                                            <small class="pull-right"><?= htmlspecialchars($g['son_tarih']) ?></small>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                        <li class="footer"><a href="/gorevler.php?durum=bekliyor">Bekleyen görevleri gör</a></li>
                    </ul>
                </li>

                <!-- Yaklaşan görevler -->
                <li class="dropdown tasks-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="fa fa-flag-o"></i>
                        <?php if ($yaklasanSayi > 0): ?>
                            <span class="label label-warning"><?= $yaklasanSayi ?></span>
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="header">
                            <?= $yaklasanSayi > 0 ? "3 gün içinde $yaklasanSayi görevin var" : '3 gün içinde görev yok' ?>
                        </li>
                        <li>
                            <ul class="menu">
                                <?php foreach ($yaklasanListe as $g): ?>
                                    <li>
                                        <a href="/gorevler.php?durum=bekliyor">
                                            <h3>
                                                <?= htmlspecialchars($g['baslik']) ?>
                                                <small class="pull-right"><?= htmlspecialchars($g['son_tarih']) ?></small>
                                            </h3>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                        <li class="footer"><a href="/gorevler.php">Tüm görevleri gör</a></li>
                    </ul>
                </li>

                <!-- Kullanıcı -->
                <li class="dropdown user user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <img src="/assets/img/user2-160x160.jpg" class="user-image" alt="Kullanıcı">
                        <span class="hidden-xs">Kullanıcı</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="user-header">
                            <img src="/assets/img/user2-160x160.jpg" class="img-circle" alt="Kullanıcı">
                            <p>Kullanıcı <small>Görev Listem</small></p>
                        </li>
                        <li class="user-footer">
                            <div class="pull-left">
                                <a href="#" class="btn btn-default btn-flat">Profil</a>
                            </div>
                            <div class="pull-right">
                                <a href="#" class="btn btn-default btn-flat">Çıkış</a>
                            </div>
                        </li>
                    </ul>
                </li>

                <!-- Sağ panel -->
                <li>
                    <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
                </li>
            </ul>
        </div>
    </nav>
</header>