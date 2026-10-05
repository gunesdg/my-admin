<?php
require __DIR__ . '/../app/auth.php';

$k   = giris_zorunlu();
$uid = (int)$k['id'];

// --- İşlemler: durum değiştir / tamamla / sil ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_kontrol()) {
        flash('error', 'Oturum süresi doldu, işlem yapılmadı. Tekrar dene.');
    } else {
        $id        = (int)post_metin('id');
        $islem     = post_metin('islem');
        $etkilenen = 0;
        $basari    = '';

        // Her sorguda "AND user_id = ?" var: başkasının görevine dokunulamaz
        if ($islem === 'tamamla') {
            $s = $db->prepare("UPDATE gorevler SET durum = 'tamamlandi' WHERE id = ? AND user_id = ?");
            $s->execute([$id, $uid]);
            $etkilenen = $s->rowCount();
            $basari    = 'Görev tamamlandı.';
        } elseif ($islem === 'durum') {
            $yeni = post_metin('yeni_durum');
            if (isset(DURUMLAR[$yeni])) {
                $s = $db->prepare("UPDATE gorevler SET durum = ? WHERE id = ? AND user_id = ?");
                $s->execute([$yeni, $id, $uid]);
                $etkilenen = $s->rowCount();
                $basari    = 'Durum "' . DURUMLAR[$yeni][0] . '" olarak güncellendi.';
            }
        } elseif ($islem === 'sil') {
            $s = $db->prepare("DELETE FROM gorevler WHERE id = ? AND user_id = ?");
            $s->execute([$id, $uid]);
            $etkilenen = $s->rowCount();
            $basari    = 'Görev silindi.';
        }

        if ($etkilenen > 0) {
            flash('success', $basari);
        } else {
            flash('error', 'İşlem yapılamadı: görev bulunamadı.');
        }
    }

    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

// --- Filtreler ---
$where  = ['user_id = ?'];
$params = [$uid];

$oncelik = get_metin('oncelik');
if (isset(ONCELIKLER[$oncelik])) {
    $where[]  = 'oncelik = ?';
    $params[] = $oncelik;
}

$durum = get_metin('durum');
if (isset(DURUMLAR[$durum])) {
    $where[]  = 'durum = ?';
    $params[] = $durum;
}

// --- Sıralama (kullanıcıdan gelen değer SQL'e girmez, sadece anahtar seçilir) ---
$siralamalar = [
        'varsayilan' => ['Varsayılan sıralama',       "CASE durum WHEN 'tamamlandi' THEN 1 ELSE 0 END, son_tarih IS NULL, son_tarih ASC, id DESC"],
        'son_yakin'  => ['Son tarih: yakından uzağa', "son_tarih IS NULL, son_tarih ASC, id DESC"],
        'son_uzak'   => ['Son tarih: uzaktan yakına', "son_tarih IS NULL, son_tarih DESC, id DESC"],
        'yeni'       => ['Eklenme: en yeni',          "olusturma DESC, id DESC"],
        'eski'       => ['Eklenme: en eski',          "olusturma ASC, id ASC"],
];
$sirala = get_metin('sirala');
if (!isset($siralamalar[$sirala])) {
    $sirala = 'varsayilan';
}

$stmt = $db->prepare(
        "SELECT * FROM gorevler WHERE " . implode(' AND ', $where) . " ORDER BY " . $siralamalar[$sirala][1]
);
$stmt->execute($params);
$gorevler = $stmt->fetchAll();

$bugun = bugun();

if (isset(ONCELIKLER[$oncelik])) {
    $altBaslik = ONCELIKLER[$oncelik][0] . ' öncelikli görevler';
} elseif (isset(DURUMLAR[$durum])) {
    $altBaslik = DURUMLAR[$durum][0] . ' görevler';
} else {
    $altBaslik = 'Tüm görevler';
}

require __DIR__ . '/../views/layout/head.php';
require __DIR__ . '/../views/layout/navbar.php';
require __DIR__ . '/../views/layout/sidebar.php';
?>
    <div class="content-wrapper">
        <section class="content-header">
            <h1>Görevlerim <small><?= htmlspecialchars($altBaslik) ?></small></h1>
        </section>

        <section class="content">
            <div class="row">
                <div class="col-xs-12">
                    <div class="box">
                        <div class="box-header">
                            <h3 class="box-title"><?= count($gorevler) ?> görev</h3>

                            <form method="get" action="/gorevler.php" style="display:inline-block; margin-left:15px">
                                <?php if (isset(ONCELIKLER[$oncelik])): ?>
                                    <input type="hidden" name="oncelik" value="<?= htmlspecialchars($oncelik) ?>">
                                <?php endif; ?>
                                <?php if (isset(DURUMLAR[$durum])): ?>
                                    <input type="hidden" name="durum" value="<?= htmlspecialchars($durum) ?>">
                                <?php endif; ?>
                                <select name="sirala" class="form-control input-sm" onchange="this.form.submit()">
                                    <?php foreach ($siralamalar as $anahtar => $s): ?>
                                        <option value="<?= $anahtar ?>" <?= $sirala === $anahtar ? 'selected' : '' ?>><?= $s[0] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </form>

                            <div class="box-tools">
                                <a href="/gorev-ekle.php" class="btn btn-sm btn-primary">
                                    <i class="fa fa-plus"></i> Yeni görev
                                </a>
                            </div>
                        </div>

                        <div class="box-body table-responsive no-padding">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th style="width: 50px">No</th>
                                    <th>Görev</th>
                                    <th>Öncelik</th>
                                    <th style="width: 170px">Durum</th>
                                    <th>Son tarih</th>
                                    <th style="width: 130px">İşlemler</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php if (!$gorevler): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Gösterilecek görev yok.</td>
                                    </tr>
                                <?php endif; ?>

                                <?php foreach ($gorevler as $g):
                                    $bitti   = $g['durum'] === 'tamamlandi';
                                    $gecikti = !$bitti && $g['son_tarih'] && $g['son_tarih'] < $bugun;
                                    ?>
                                    <tr>
                                        <td><?= $g['id'] ?></td>
                                        <td>
                                            <a href="/gorev-duzenle.php?id=<?= $g['id'] ?>" style="color:inherit">
                                                <?php if ($bitti): ?>
                                                    <del class="text-muted"><?= htmlspecialchars($g['baslik']) ?></del>
                                                <?php else: ?>
                                                    <?= htmlspecialchars($g['baslik']) ?>
                                                <?php endif; ?>
                                            </a>
                                        </td>
                                        <td>
                                        <span class="label <?= ONCELIKLER[$g['oncelik']][1] ?>">
                                            <?= ONCELIKLER[$g['oncelik']][0] ?>
                                        </span>
                                        </td>
                                        <td>
                                            <form method="post" action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>" style="margin:0">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" value="<?= $g['id'] ?>">
                                                <input type="hidden" name="islem" value="durum">
                                                <select name="yeni_durum" class="form-control input-sm" onchange="this.form.submit()">
                                                    <?php foreach (DURUMLAR as $anahtar => $d): ?>
                                                        <option value="<?= $anahtar ?>" <?= $g['durum'] === $anahtar ? 'selected' : '' ?>><?= $d[0] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </form>
                                        </td>
                                        <td class="<?= $gecikti ? 'text-red' : '' ?>">
                                            <?= $g['son_tarih'] ? htmlspecialchars($g['son_tarih']) : '-' ?>
                                            <?= $gecikti ? '<small>(gecikti)</small>' : '' ?>
                                        </td>
                                        <td>
                                            <a href="/gorev-duzenle.php?id=<?= $g['id'] ?>" class="btn btn-xs btn-primary" title="Düzenle">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <form method="post" action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>" style="display:inline">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" value="<?= $g['id'] ?>">
                                                <?php if (!$bitti): ?>
                                                    <button type="submit" name="islem" value="tamamla"
                                                            class="btn btn-xs btn-success" title="Tamamlandı yap">
                                                        <i class="fa fa-check"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <button type="submit" name="islem" value="sil"
                                                        class="btn btn-xs btn-danger" title="Sil"
                                                        data-confirm="Bu görev kalıcı olarak silinecek.">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
<?php
require __DIR__ . '/../views/layout/footer.php';
require __DIR__ . '/../views/layout/control-sidebar.php';
require __DIR__ . '/../views/layout/scripts.php';