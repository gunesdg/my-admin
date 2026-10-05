</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="/assets/vendor/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="/assets/vendor/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- FastClick -->
<script src="/assets/vendor/fastclick/lib/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="/assets/js/adminlte.min.js"></script>
<!-- Sparkline -->
<script src="/assets/vendor/jquery-sparkline/dist/jquery.sparkline.min.js"></script>
<!-- SlimScroll -->
<script src="/assets/vendor/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<!-- ChartJS -->
<script src="/assets/vendor/chart.js/Chart.js"></script>

<!-- Dashboard kutularını ekleyince açacağım:
<script src="/assets/vendor/jvectormap/jquery-jvectormap-1.2.2.min.js"></script>
<script src="/assets/vendor/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
<script src="/assets/js/pages/dashboard2.js"></script>
-->
<script src="/assets/vendor/sweetalert2/sweetalert2.all.min.js"></script>
<script src="/assets/js/app.js"></script>

<?php
require_once __DIR__ . '/../../app/helpers.php';
$flash = pull_flash();
?>
<?php if ($flash): ?>
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: <?= js_json($flash['tip']) ?>,
            title: <?= js_json($flash['mesaj']) ?>,
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    </script>
<?php endif; ?>
</body>
</html>
</body>
</html>