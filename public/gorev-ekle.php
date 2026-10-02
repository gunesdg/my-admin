<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../app/db.php';

$hatalar = [];
$baslik = '';
$oncelik = 'orta';
$sonTarih = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $baslik   = trim($_POST['baslik'] ?? '');
    $oncelik  = $_POST['oncelik'] ?? 'orta';
    $sonTarih = $_POST['son_tarih'] ?? '';

    if ($baslik === '') {
        $hatalar[] = 'Görev başlığı boş olamaz.';
    } elseif (mb_strlen($baslik) > 150) {
        $hatalar[] = 'Görev başlığı en fazla 150 karakter olabilir.';
    }

    if (!in_array($oncelik, ['yuksek', 'orta', 'dusuk'], true)) {
        $hatalar[] = 'Geçersiz öncelik seçildi.';
    }

    if ($sonTarih !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $sonTarih)) {
        $hatalar[] = 'Son tarih geçerli bir tarih olmalı.';
    }

    if (!$hatalar) {
        $stmt = $db->prepare(
            "INSERT INTO gorevler (baslik, oncelik, son_tarih) VALUES (?, ?, ?)"
        );
        $stmt->execute([$baslik, $oncelik, $sonTarih !== '' ? $sonTarih : null]);

        header('Location: /gorev-ekle.php?basarili=1');
        exit;
    }
}

require __DIR__ . '/../views/layout/head.php';
require __DIR__ . '/../views/layout/navbar.php';
require __DIR__ . '/../views/layout/sidebar.php';
?>
    <div class="content-wrapper">
        <section class="content-header">
            <h1>Yeni Görev <small>Görev ekle</small></h1>
        </section>

        <section class="content">
            <div class="row">
                <div class="col-md-6">

                    <?php if (isset($_GET['basarili'])): ?>
                        <div class="alert alert-success">Görev eklendi.</div>
                    <?php endif; ?>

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
                            <div class="box-body">
                                <div class="form-group">
                                    <label for="baslik">Başlık</label>
                                    <input type="text" class="form-control" id="baslik" name="baslik"
                                           placeholder="Ne yapılacak?" maxlength="150"
                                           value="<?= htmlspecialchars($baslik) ?>">
                                </div>

                                <div class="form-group">
                                    <label for="oncelik">Öncelik</label>
                                    <select class="form-control" id="oncelik" name="oncelik">
                                        <option value="yuksek" <?= $oncelik === 'yuksek' ? 'selected' : '' ?>>Yüksek</option>
                                        <option value="orta"   <?= $oncelik === 'orta'   ? 'selected' : '' ?>>Orta</option>
                                        <option value="dusuk"  <?= $oncelik === 'dusuk'  ? 'selected' : '' ?>>Düşük</option>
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