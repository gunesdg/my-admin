<?php
require __DIR__ . '/../../app/auth.php';
$k   = admin_zorunlu();
$kid = (int)$k['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_kontrol()) {
        flash('error', 'Oturum süresi doldu, işlem yapılmadı. Tekrar dene.');
    } else {
        $id    = (int)post_metin('id');
        $islem = post_metin('islem');

        $s = $db->prepare("SELECT * FROM users WHERE id = ?");
        $s->execute([$id]);
        $hedef = $s->fetch();

        if (!$hedef) {
            flash('error', 'Kullanıcı bulunamadı.');
        } elseif ($id === $kid) {
            flash('error', 'Kendi hesabın üzerinde bu işlemi yapamazsın.');
        } elseif ($islem === 'durum_degistir') {
            $yeni = $hedef['aktif'] ? 0 : 1;
            $db->prepare("UPDATE users SET aktif = ? WHERE id = ?")->execute([$yeni, $id]);
            flash('success', $yeni ? 'Kullanıcı aktif yapıldı.' : 'Kullanıcı pasif yapıldı.');
        } elseif ($islem === 'sil') {
            $db->beginTransaction();
            $db->prepare("DELETE FROM gorevler WHERE user_id = ?")->execute([$id]);
            $db->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
            $db->commit();
            flash('success', 'Kullanıcı ve görevleri silindi.');
        }
    }
    header('Location: /admin/kullanicilar.php');
    exit;
}

$s = $db->prepare(
    "SELECT u.*,
        (SELECT COUNT(*) FROM gorevler g WHERE g.user_id = u.id) AS gorev_sayisi,
        (SELECT COUNT(*) FROM gorevler g
          WHERE g.user_id = u.id AND g.durum != 'tamamlandi' AND g.son_tarih < ?) AS geciken
     FROM users u ORDER BY u.id"
);
$s->execute([bugun()]);
$kullanicilar = $s->fetchAll();

require __DIR__ . '/../../views/layout/head.php';
require __DIR__ . '/../../views/layout/navbar.php';
require __DIR__ . '/../../views/layout/sidebar.php';
?>
    <div class="content-wrapper">
        <section class="content-header">
            <h1>Kullanıcılar <small>Kullanıcı yönetimi</small></h1>
        </section>

        <section class="content">
            <div class="box">
                <div class="box-header">
                    <h3 class="box-title"><?= count($kullanicilar) ?> kullanıcı</h3>
                    <div class="box-tools">
                        <a href="/admin/kullanici-form.php" class="btn btn-sm btn-primary">
                            <i class="fa fa-plus"></i> Yeni kullanıcı
                        </a>
                    </div>
                </div>

                <div class="box-body table-responsive no-padding">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th style="width:50px">No</th>
                            <th>Ad Soyad</th>
                            <th>E-posta</th>
                            <th>Rol</th>
                            <th>Durum</th>
                            <th>Görev</th>
                            <th style="width:170px">İşlemler</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($kullanicilar as $u):
                            $kendisi = ((int)$u['id'] === $kid);
                            ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td>
                                    <?= htmlspecialchars($u['ad'] . ' ' . $u['soyad']) ?>
                                    <?= $kendisi ? '<small class="text-muted">(sen)</small>' : '' ?>
                                </td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td>
                                <span class="label <?= $u['rol'] === 'admin' ? 'label-danger' : 'label-info' ?>">
                                    <?= $u['rol'] === 'admin' ? 'Yönetici' : 'Kullanıcı' ?>
                                </span>
                                </td>
                                <td>
                                <span class="label <?= $u['aktif'] ? 'label-success' : 'label-default' ?>">
                                    <?= $u['aktif'] ? 'Aktif' : 'Pasif' ?>
                                </span>
                                </td>
                                <td>
                                    <?= (int)$u['gorev_sayisi'] ?>
                                    <?php if ($u['geciken'] > 0): ?>
                                        <small class="text-red">(<?= (int)$u['geciken'] ?> gecikti)</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="/admin/kullanici-gorevler.php?id=<?= $u['id'] ?>"
                                       class="btn btn-xs btn-default" title="Görevlerini gör">
                                        <i class="fa fa-list"></i>
                                    </a>
                                    <a href="/admin/kullanici-form.php?id=<?= $u['id'] ?>"
                                       class="btn btn-xs btn-primary" title="Düzenle">
                                        <i class="fa fa-pencil"></i>
                                    </a>

                                    <?php if (!$kendisi): ?>
                                        <form method="post" action="/admin/kullanicilar.php" style="display:inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                            <button type="submit" name="islem" value="durum_degistir"
                                                    class="btn btn-xs <?= $u['aktif'] ? 'btn-warning' : 'btn-success' ?>"
                                                    title="<?= $u['aktif'] ? 'Pasif yap' : 'Aktif yap' ?>">
                                                <i class="fa <?= $u['aktif'] ? 'fa-ban' : 'fa-check' ?>"></i>
                                            </button>
                                            <button type="submit" name="islem" value="sil"
                                                    class="btn btn-xs btn-danger" title="Sil"
                                                    data-confirm="Kullanıcı ve tüm görevleri kalıcı olarak silinecek.">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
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