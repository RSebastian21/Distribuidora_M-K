<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= $this->renderSection('title'); ?>
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('public/plugins/fontawesome-free/css/all.min.css') ?>">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="<?= base_url('public/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') ?>">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= base_url('public/dist/css/adminlte.min.css') ?>">
    <?= $this->renderSection('styles'); ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <!-- Navbar -->
        <?= $this->include('Dashboard/navbar'); ?>
        <!-- /.navbar -->
        <!-- ASIDE -->
        <?= $this->include('Dashboard/aside'); ?>
        <!-- /ASIDE  -->
        <div class="content-wrapper">
            <?= $this->renderSection('titulo'); ?>
            <?= $this->renderSection('content'); ?>
        </div>
        <!-- FOOTER -->
        <?= $this->include('Dashboard/footer'); ?>

    </div>
    <!-- jQuery -->
    <script src="<?= base_url('public/plugins/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('public/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('public/plugins/sweetalert2/sweetalert2.all.min.js') ?>"></script>
    <script src="<?= base_url('public/dist/js/adminlte.min.js') ?>"></script>
    <script src="<?= base_url('public/dist/js/pages/generales.js') ?>"></script>
    <script>
        var URL_PY = '<?= base_url('') ?>';
    </script>
    <?= $this->renderSection('scripts'); ?>
</body>
</html>