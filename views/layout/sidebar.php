<?php
require_once __DIR__ . '/../../app/auth.php';
$sk    = kullanici();
$sAd   = $sk ? $sk['ad'] . ' ' . $sk['soyad'] : '';
$sRol  = ($sk['rol'] ?? '') === 'admin' ? 'Yönetici' : 'Kullanıcı';
?>
<aside class="main-sidebar">
    <section class="sidebar">

        <div class="user-panel">
            <div class="pull-left image">
                <img src="/assets/img/user2-160x160.jpg" class="img-circle" alt="Kullanıcı">
            </div>
            <div class="pull-left info">
                <p><?= htmlspecialchars($sAd) ?></p>
                <a href="#"><i class="fa fa-circle text-success"></i> <?= $sRol ?></a>
            </div>
        </div>

        <ul class="sidebar-menu" data-widget="tree">
            <li class="header">MENÜ</li>

            <li class="active">
                <a href="/"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a>
            </li>

            <li class="treeview">
                <a href="#">
                    <i class="fa fa-tasks"></i> <span>Görevler</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li><a href="/gorevler.php"><i class="fa fa-circle-o"></i> Tüm görevler</a></li>
                    <li><a href="/gorev-ekle.php"><i class="fa fa-circle-o"></i> Yeni görev</a></li>
                    <li><a href="/gorevler.php?durum=tamamlandi"><i class="fa fa-circle-o"></i> Tamamlananlar</a></li>
                </ul>
            </li>

            <li>
                <a href="/takvim.php"><i class="fa fa-calendar"></i> <span>Takvim</span></a>
            </li>

            <li>
                <a href="/mailbox.php"><i class="fa fa-envelope"></i> <span>Mailbox</span></a>
            </li>

            <?php if (($sk['rol'] ?? '') === 'admin'): ?>
                <li class="header">YÖNETİM</li>
                <li><a href="/admin/"><i class="fa fa-shield"></i> <span>Yönetim paneli</span></a></li>
                <li><a href="/admin/kullanicilar.php"><i class="fa fa-users"></i> <span>Kullanıcılar</span></a></li>
                <li><a href="/gorev-ekle.php"><i class="fa fa-plus-circle"></i> <span>Görev ata</span></a></li>
            <?php endif; ?>

            <li class="header">ÖNCELİKLER</li>
            <li><a href="/gorevler.php?oncelik=yuksek"><i class="fa fa-circle-o text-red"></i> <span>Yüksek</span></a></li>
            <li><a href="/gorevler.php?oncelik=orta"><i class="fa fa-circle-o text-yellow"></i> <span>Orta</span></a></li>
            <li><a href="/gorevler.php?oncelik=dusuk"><i class="fa fa-circle-o text-aqua"></i> <span>Düşük</span></a></li>
        </ul>
    </section>
</aside>