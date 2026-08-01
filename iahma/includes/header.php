<?php
/**
 * Page header — opens <html>, <head>, <body>, includes topnav and opens layout divs.
 * Close with includes/footer.php + includes/scripts.php.
 */

// Resolve asset base — works whether included from root or a subdirectory.
$_headerBase = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
// For pages in the project root this yields e.g. /iahma
// For pages in a sub-folder this would yield /iahma/mast — adjust if needed.
// We use the url()/asset() helpers from helpers.php which already handle this.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' &mdash; ' : '' ?><?= e(defined('APP_NAME') ? APP_NAME : 'IAHMA TECHNOLOGY') ?></title>

    <!-- Bootstrap 5 (local) -->
    <link rel="stylesheet" href="<?= url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>">
    <!-- Bootstrap Icons (local) -->
    <link rel="stylesheet" href="<?= url('assets/vendor/bootstrap-icons/font/bootstrap-icons.min.css') ?>">
    <!-- DataTables -->
    <link rel="stylesheet" href="<?= url('css/jquery.dataTables.min.css') ?>">
    <link rel="stylesheet" href="<?= url('css/dataTables.bootstrap5.min.css') ?>">
    <!-- App styles -->
    <link rel="stylesheet" href="<?= url('assets/css/app.css') ?>">
    <?php if (isset($extraHead)) echo $extraHead; ?>
</head>
<body class="sb-nav-fixed">

<?php require_once __DIR__ . '/navbar-top.php'; ?>

<div id="layoutSidenav">

<?php require_once __DIR__ . '/sidebar.php'; ?>

    <div id="layoutSidenav_content">
        <main>
