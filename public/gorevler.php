<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require __DIR__ . '/../app/db.php';

$mesaj = $_SESSION['mesaj'] ?? null;
unset($_SESSION['mesaj']);

$oncelikler = [
    'yuksek' => ['Yüksek', 'label-danger'],
    'orta'   => ['Orta',   'label-warning'],
    'dusuk'  => ['Düşük',  'label-info'],
];
$durumlar = [
    'bekliyor'   => ['Bekliyor',   'label-warning'],
    'tamamlandi' => ['Tamamlandı', 'label-success'],
];

// --- İşlemler (tamamla / geri al / sil) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id    = (int)($_POST['id'] ?? 0);
    $islem = $_POST['islem'] ?? '';

    if ($id > 0) {
        if ($islem === 'tamamla') {
            $db->prepare("UPDATE gorevler SET durum = 'tamamlandi' WHERE id = ?")->execute([$id]);
        } elseif ($islem === 'geri_al') {
            $db->prepare("UPDATE gorevler SET durum = 'bekliyor' WHERE id = ?")->execute([$id]);
        } elseif ($islem === 'sil') {
            $db->prepare("DELETE FROM gorevler WHERE id = ?")->execute([$id]);
        }
    }

    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

// --- Filtreler ---
$where  = [];
$params = [];

$oncelik = $_GET['oncelik'] ?? '';
if (isset($oncelikler[$oncelik])) {
    $where[]  = 'oncelik = ?';
    $params[] = $oncelik;
}

$durum = $_GET['durum'] ?? '';
if (isset($durumlar[$durum])) {
    $where[]  = 'durum = ?';
    $params[] = $durum;
}

$siralamalar = [
        'varsayilan' => ['Varsayılan sıralama',          "durum ASC, son_tarih IS NULL, son_tarih ASC, id DESC"],
        'son_yakin'  => ['Son tarih: yakından uzağa',    "son_tarih IS NULL, son_tarih ASC, id DESC"],
        'son_uzak'   => ['Son tarih: uzaktan yakına',    "son_tarih IS NULL, son_tarih DESC, id DESC"],
        'yeni'       => ['Eklenme: en yeni',             "olusturma DESC, id DESC"],
        'eski'       => ['Eklenme: en eski',             "olusturma ASC, id ASC"],
];
$sirala = $_GET['sirala'] ?? 'varsayilan';
if (!isset($siralamalar[$sirala])) {
    $sirala = 'varsayilan';
}

$sql = "SELECT * FROM gorevler"
        . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
        . " ORDER BY " . $siralamalar[$sirala][1];
$stmt = $db->prepare($sql);
$stmt->execute($params);
$gorevler = $stmt->fetchAll();

$bugun = date('Y-m-d');

// Sayfa başlığı
if (isset($oncelikler[$oncelik])) {
    $altBaslik = $oncelikler[$oncelik][0] . ' öncelikli görevler';
} elseif ($durum === 'tamamlandi') {
    $altBaslik = 'Tamamlananlar';
} else {
    $altBaslik = 'Tüm görevler';
}

require __DIR__ . '/../views/layout/head.php';
require __DIR__ . '/../views/layout/navbar.php';
require __DIR__ . '/../views/layout/sidebar.php';
?>
    <div class="content-wrapper">
        <section class="content-header">
            <h1>Görevler <small><?= htmlspecialchars($altBaslik) ?></small></h1>
        </section>

        <section class="content">
            <?php if ($mesaj): ?>
                <div class="alert alert-success"><?= htmlspecialchars($mesaj) ?></div>
            <?php endif; ?>
            <div class="row">
                <div class="col-xs-12">
                    <div class="box">
                        <div class="box-header">
                            <h3 class="box-title"><?= count($gorevler) ?> görev</h3>
                            <form method="get" action="/gorevler.php" style="display:inline-block; margin-left:15px">
                                <?php if (isset($oncelikler[$oncelik])): ?>
                                    <input type="hidden" name="oncelik" value="<?= htmlspecialchars($oncelik) ?>">
                                <?php endif; ?>
                                <?php if (isset($durumlar[$durum])): ?>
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
                                    <th>Durum</th>
                                    <th>Son tarih</th>
                                    <th style="width: 150px">İşlemler</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php if (!$gorevler): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Gösterilecek görev yok.</td>
                                    </tr>
                                <?php endif; ?>

                                <?php foreach ($gorevler as $g):
                                    $gecikti = $g['durum'] === 'bekliyor' && $g['son_tarih'] && $g['son_tarih'] < $bugun;
                                    ?>
                                    <tr>
                                        <td><?= $g['id'] ?></td>
                                        <td>
                                            <a href="/gorev-duzenle.php?id=<?= $g['id'] ?>" style="color:inherit">
                                                <?php if ($g['durum'] === 'tamamlandi'): ?>
                                                    <del class="text-muted"><?= htmlspecialchars($g['baslik']) ?></del>
                                                <?php else: ?>
                                                    <?= htmlspecialchars($g['baslik']) ?>
                                                <?php endif; ?>
                                            </a>
                                        </td>
                                        <td>
                                        <span class="label <?= $oncelikler[$g['oncelik']][1] ?>">
                                            <?= $oncelikler[$g['oncelik']][0] ?>
                                        </span>
                                        </td>
                                        <td>
                                        <span class="label <?= $durumlar[$g['durum']][1] ?>">
                                            <?= $durumlar[$g['durum']][0] ?>
                                        </span>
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
                                                <input type="hidden" name="id" value="<?= $g['id'] ?>">
                                                <?php if ($g['durum'] === 'bekliyor'): ?>
                                                    <button type="submit" name="islem" value="tamamla"
                                                            class="btn btn-xs btn-success" title="Tamamlandı yap">
                                                        <i class="fa fa-check"></i>
                                                    </button>
                                                <?php else: ?>
                                                    <button type="submit" name="islem" value="geri_al"
                                                            class="btn btn-xs btn-default" title="Geri al">
                                                        <i class="fa fa-undo"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <button type="submit" name="islem" value="sil"
                                                        class="btn btn-xs btn-danger" title="Sil"
                                                        onclick="return confirm('Bu görev silinsin mi?')">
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