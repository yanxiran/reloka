<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Checkout — Reloka') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=EB+Garamond:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/checkout.css?v=') ?>">
</head>

<body class="checkout-body">

<header class="co-header">
    <div class="co-header-inner">

        <a href="<?= site_url('/') ?>" class="co-logo">
            reloka
        </a>

        <div class="co-secure">
            <?= function_exists('icon') ? icon('lock', 16) : '♙' ?>
            <span>Checkout Aman</span>
        </div>

        <a href="<?= site_url('tentang') ?>" class="co-help">
            Butuh bantuan?
        </a>

    </div>
</header>

<main class="co-main">
    <?= $this->renderSection('content') ?>
</main>


<footer class="co-footer">
    <div class="co-footer-inner">

        <div class="co-footer-brand">
            <a href="<?= site_url('/') ?>" class="co-footer-logo">
                reloka
            </a>
            <p>Preloved fashion, thoughtfully reloved.</p>
        </div>

        <nav class="co-footer-links" aria-label="Informasi dan kebijakan">
            <a href="<?= site_url('tentang') ?>">Kebijakan Privasi</a>
            <a href="<?= site_url('tentang') ?>">Syarat &amp; Ketentuan</a>
            <a href="<?= site_url('tentang') ?>">Kebijakan Retur</a>
        </nav>

        <div class="co-footer-bottom">
            <span class="co-copyright">
                © <?= date('Y') ?> Reloka. All rights reserved.
            </span>
        </div>

    </div>
</footer>

<script src="<?= base_url('assets/js/app.js') ?>"></script>

</body>
</html>