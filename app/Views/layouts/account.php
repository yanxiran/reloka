<?php

$u = current_user();
$n = cart_count();

// Mengambil nama pengguna dengan aman.
$userName = 'Akun';

if ($u && !empty($u['name'])) {
    $userName = explode(' ', trim($u['name']))[0];
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= esc($title ?? 'Akun — Reloka') ?></title>

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=EB+Garamond:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <!-- CSS UTAMA -->
    <link
        rel="stylesheet"
        href="<?= base_url('assets/css/style.css') ?>"
    >

    <!-- CSS KHUSUS HALAMAN AKUN -->
    <link
        rel="stylesheet"
        href="<?= base_url('assets/css/account-guest.css') ?>"
    >

</head>

<body class="ac-body">

    <!-- HEADER -->
    <header class="ac-header">

        <div class="container">

            <!-- LOGO -->
            <a href="<?= site_url('/') ?>" class="logo">
                reloka
            </a>

            <!-- NAVIGASI -->
            <nav class="ac-nav">

                <a href="<?= site_url('/') ?>">
                    Beranda
                </a>

                <a href="<?= site_url('koleksi') ?>">
                    Katalog
                </a>

                <a href="<?= site_url('tentang') ?>">
                    Tentang Reloka
                </a>

            </nav>

            <!-- MENU KANAN -->
            <div class="ac-right">

                <!-- WISHLIST -->
                <a
                    href="<?= site_url('wishlist') ?>"
                    aria-label="Wishlist"
                >
                    <?= icon('heart', 22) ?>
                </a>

                <!-- KERANJANG -->
                <a
                    href="<?= site_url('keranjang') ?>"
                    class="bagwrap"
                    aria-label="Keranjang"
                >

                    <?= icon('bag', 22) ?>

                    <?php if ($n > 0): ?>
                        <span class="badge">
                            <?= (int) $n ?>
                        </span>
                    <?php endif; ?>

                </a>

                <span class="vr"></span>

                <!-- AKUN -->
                <a
                    href="<?= site_url('akun') ?>"
                    class="ac-user"
                >

                    <?= icon('user', 18) ?>

                    <span>
                        <?= esc($userName) ?>
                    </span>

                </a>

            </div>

        </div>

    </header>

    <!-- KONTEN HALAMAN -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- JAVASCRIPT UTAMA -->
    <script src="<?= base_url('assets/js/app.js') ?>"></script>

</body>
</html>