<?php
$uid   = (int)kullanici()['id'];
$bugun = bugun();

$say = function (string $kosul = '', array $param = []) use ($db, $uid): int {
    $s = $db->prepare("SELECT COUNT(*) FROM gorevler WHERE user_id = ? " . $kosul);
    $s->execute(array_merge([$uid], $param));
    return (int)$s->fetchColumn();
};

$toplam     = $say();
$bekleyen   = $say("AND durum != 'tamamlandi'");
$tamamlanan = $say("AND durum = 'tamamlandi'");
$geciken    = $say("AND durum != 'tamamlandi' AND son_tarih < ?", [$bugun]);

$s = $db->prepare("SELECT * FROM gorevler WHERE user_id = ? ORDER BY id DESC LIMIT 7");
$s->execute([$uid]);
$sonGorevler = $s->fetchAll();
?>

<div class="row">
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box">
            <span class="info-box-icon bg-aqua"><i class="fa fa-tasks"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Toplam görev</span>
                <span class="info-box-number"><?= $toplam ?></span>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box">
            <span class="info-box-icon bg-yellow"><i class="fa fa-clock-o"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Bekleyen</span>
                <span class="info-box-number"><?= $bekleyen ?></span>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box">
            <span class="info-box-icon bg-green"><i class="fa fa-check"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Tamamlanan</span>
                <span class="info-box-number"><?= $tamamlanan ?></span>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box">
            <span class="info-box-icon bg-red"><i class="fa fa-warning"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Geciken</span>
                <span class="info-box-number"><?= $geciken ?></span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">Son eklenen görevler</h3>
            </div>
            <div class="box-body no-padding">
                <div class="table-responsive">
                    <table class="table no-margin">
                        <thead>
                        <tr>
                            <th>Görev No</th>
                            <th>Görev</th>
                            <th>Durum</th>
                            <th>Son tarih</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (!$sonGorevler): ?>
                            <tr><td colspan="4" class="text-center text-muted">Henüz görev yok.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($sonGorevler as $g): ?>
                            <tr>
                                <td><?= $g['id'] ?></td>
                                <td><?= htmlspecialchars($g['baslik']) ?></td>
                                <td>
                                    <span class="label <?= DURUMLAR[$g['durum']][1] ?>">

                                        <?= DURUMLAR[$g['durum']][0] ?>

                                    </span>
                                </td>
                                <td><?= $g['son_tarih'] ? htmlspecialchars($g['son_tarih']) : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="box-footer clearfix">
                <a href="/gorev-ekle.php" class="btn btn-sm btn-primary pull-left">Yeni görev</a>
                <a href="/gorevler.php" class="btn btn-sm btn-default pull-right">Tüm görevleri gör</a>
            </div>
        </div>
    </div>
</div>