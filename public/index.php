<?php
require __DIR__ . '/../app/db.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../views/layout/head.php';
require __DIR__ . '/../views/layout/navbar.php';
require __DIR__ . '/../views/layout/sidebar.php';
?>
    <div class="content-wrapper">
        <section class="content-header">
            <h1>Dashboard <small>Görev özeti</small></h1>
        </section>
        <section class="content">
            <?php require __DIR__ . '/../views/dashboard.php'; ?>
        </section>
    </div>
<?php
require __DIR__ . '/../views/layout/footer.php';
require __DIR__ . '/../views/layout/control-sidebar.php';
require __DIR__ . '/../views/layout/scripts.php';