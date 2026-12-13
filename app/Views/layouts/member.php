<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-name" content="<?= csrf_token() ?>">
    <meta name="csrf-hash" content="<?= csrf_hash() ?>">

    <title><?= esc($title ?? 'Reloka') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=EB+Garamond:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/account-dashboard.css?v=6') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/wishlist.css?v=101') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/address.css?v=2') ?>">

    <?= $this->renderSection('styles') ?>
</head>

<body class="mb-body">

<header class="mb-header">
    <div class="mb-wrap">

        <a href="<?= site_url('/') ?>" class="logo">
            reloka
        </a>

        <nav>
            <a href="<?= site_url('/') ?>">Beranda</a>
            <a href="<?= site_url('koleksi') ?>">Katalog</a>
            <a href="<?= site_url('tentang') ?>">Tentang Reloka</a>
        </nav>

    </div>
</header>

<?= $this->renderSection('content') ?>

<?= $this->renderSection('after') ?>

<script src="<?= base_url('assets/js/app.js') ?>"></script>

</body>
</html>