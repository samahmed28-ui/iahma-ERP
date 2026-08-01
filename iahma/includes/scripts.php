    <!-- jQuery (local) -->
    <script src="<?= url('js/jquery-3.7.1.min.js') ?>"></script>
    <!-- Bootstrap 5 bundle (local) -->
    <script src="<?= url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <!-- DataTables -->
    <script src="<?= url('js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= url('js/dataTables.bootstrap5.min.js') ?>"></script>
    <!-- Chart.js (local) -->
    <script src="<?= url('assets/vendor/chartjs/chart.umd.min.js') ?>"></script>
    <!-- GST / TDS / Payment calculations -->
    <script src="<?= url('assets/js/calculations.js') ?>"></script>
    <!-- App behaviour (sidebar, confirms, double-submit guard) -->
    <script src="<?= url('assets/js/app.js') ?>"></script>
    <!-- Default DataTable init -->
    <script>
    $(function () {
        if ($.fn.DataTable) {
            $('#myDataTable').DataTable({
                pageLength: <?= defined('DEFAULT_PAGE_SIZE') ? (int) DEFAULT_PAGE_SIZE : 25 ?>,
                language: { search: 'Filter:' }
            });
        }
    });
    </script>
    <?php if (isset($extraScripts)) echo $extraScripts; ?>
</body>
</html>
