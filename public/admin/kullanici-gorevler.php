<?php
require __DIR__ . '/../../app/auth.php';
$k = admin_zorunlu();

$id = (int)get_metin('id');
$s = $db->prepare("SELECT * FROM users WHERE id = ?");
$s->execute([$id]);
$u = $s->fetch();

if (!$u) {
    flash('error', 'Kullanıcı bulunamadı.');
    header('Location: /admin/kullanicilar.php');
    exit;
}

$s = $db->prepare(
    "SELECT * FROM gorevler WHERE user_id = ?
     ORDER BY CASE durum WHEN 'tamamlandi' THEN 1 ELSE 0 END, son_tarih IS NULL, son_tarih ASC, id DESC"
);
$s->execute([$id]);
$gorevler = $s->fetchAll();
$bugun = bugun();

require __DIR__ . '/../../views/layout/head.php';
require __DIR__ . '/../../views/layout/navbar.php';
require __DIR__ . '/../../views/layout/sidebar.php';
?>
    <div class="content-wrapper">
        <section class="content-header">
            <h1><?= htmlspecialchars($u['ad'] . ' ' . $u['soyad']) ?> <small>görevleri</small></h1>
        </section>

        <section class="content">
            <div class="box">
                <div class="box-header">
                    <h3 class="box-title"><?= count($gorevler) ?> görev</h3>
                    <div class="box-tools">
                        <?php if ($u['aktif']): ?>
                            <a href="/gorev-ekle.php?kullanici=<?= (int)$u['id'] ?>" class="btn btn-sm btn-primary">
                                <i class="fa fa-plus"></i> Bu kullanıcıya görev ekle
                            </a>
                        <?php endif; ?>
                        <a href="/admin/kullanicilar.php" class="btn btn-sm btn-default">
                            <i class="fa fa-arrow-left"></i> Kullanıcılara dön
                        </a>
                    </div>
                </div>
                <div class="box-body table-responsive no-padding">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th style="width:50px">No</th>
                            <th>Görev</th>
                            <th>Öncelik</th>
                            <th>Durum</th>
                            <th>Son tarih</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (!$gorevler): ?>
                            <tr><td colspan="5" class="text-center text-muted">Bu kullanıcının görevi yok.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($gorevler as $g):
                            $bitti   = $g['durum'] === 'tamamlandi';
                            $gecikti = !$bitti && $g['son_tarih'] && $g['son_tarih'] < $bugun;
                            ?>
                            <tr>
                                <td><?= $g['id'] ?></td>
                                <td>
                                    <?php if ($bitti): ?>
                                        <del class="text-muted"><?= htmlspecialchars($g['baslik']) ?></del>
                                    <?php else: ?>
                                        <?= htmlspecialchars($g['baslik']) ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="label <?= ONCELIKLER[$g['oncelik']][1] ?>"><?= ONCELIKLER[$g['oncelik']][0] ?></span>
                                </td>
                                <td>
                                    <span class="label <?= DURUMLAR[$g['durum']][1] ?>"><?= DURUMLAR[$g['durum']][0] ?></span>
                                </td>
                                <td class="<?= $gecikti ? 'text-red' : '' ?>">
                                    <?= $g['son_tarih'] ? htmlspecialchars($g['son_tarih']) : '-' ?>
                                    <?= $gecikti ? '<small>(gecikti)</small>' : '' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
<?php
require __DIR__ . '/../../views/layout/footer.php';
require __DIR__ . '/../../views/layout/control-sidebar.php';
require __DIR__ . '/../../views/layout/scripts.php';