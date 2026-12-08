
<?php helper('url'); ?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Dashboard Admin') ?></title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css') ?>">

    <!-- OverlayScrollbars -->
    <link rel="stylesheet"
          href="<?= base_url('assets/vendor/overlayScrollbars/css/OverlayScrollbars.min.css') ?>">

    <!-- AdminLTE -->
    <link rel="stylesheet"
          href="<?= base_url('assets/css/adminlte.min.css') ?>">

    <!-- Custom CSS -->
    <link rel="stylesheet"
          href="<?= base_url('assets/css/custom.css') ?>">

</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">
