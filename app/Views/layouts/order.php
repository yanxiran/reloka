<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-name" content="<?= csrf_token() ?>">
    <meta name="csrf-hash" content="<?= csrf_hash() ?>">

    <title><?= esc($title ?? 'Pesanan — Reloka') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=EB+Garamond:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/order.css?v=2') ?>">
</head>

<body class="order-body">

<header class="o-header">
    <div class="container">
        <a href="<?= site_url('/') ?>" class="logo">reloka</a>

        <span class="o-secure">
            <?= icon('lock', 18) ?>
            Belanja aman
        </span>
    </div>
</header>

<?= $this->renderSection('content') ?>

<footer class="o-footer">
    <?= icon('mail', 18) ?>
    <span>Butuh bantuan?</span>
    <a href="<?= site_url('tentang') ?>" class="ulink">
        <b>Hubungi Reloka Care</b>
    </a>
</footer>

<script src="<?= base_url('assets/js/app.js') ?>"></script>

</body>
</html>