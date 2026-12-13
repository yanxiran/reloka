<?php
$seg    = service('uri')->getSegment(1);
$active = $seg === '' ? 'beranda' : ($seg === 'tentang' ? 'tentang' : 'koleksi');

$n  = cart_count();
$wc = 0;

if ($u = session()->get('user')) {
    $wc = (new \App\Models\WishlistModel())
        ->where('user_id', $u['id'])
        ->countAllResults();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-name" content="<?= csrf_token() ?>">
    <meta name="csrf-hash" content="<?= csrf_hash() ?>">
    <meta name="wishlist-url" content="<?= site_url('wishlist/toggle') ?>">

    <title><?= esc($title ?? 'Reloka — Thrift terkurasi, kondisi transparan') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=EB+Garamond:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">

    <?php if (($footer ?? '') === 'about'): ?>
        <link rel="stylesheet" href="<?= base_url('assets/css/about.css') ?>">
    <?php endif; ?>

    <style>
        /* =====================================
           WISHLIST BADGE HEADER
        ===================================== */

        .hicons .wishwrap {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .hicons .wishwrap .wl-badge {
            position: absolute;
            top: -9px;
            right: -10px;
            z-index: 5;

            display: flex;
            min-width: 23px;
            height: 23px;
            align-items: center;
            justify-content: center;

            padding: 0 5px;
            border: 2px solid #fff;
            border-radius: 50px;

            color: #fff;
            background: #cf4939;

            font-family: 'Inter', sans-serif;
            font-size: 10px;
            font-weight: 700;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
        }

        .hicons .wishwrap .wl-badge[hidden] {
            display: none !important;
        }
    </style>
</head>

<body>

<div class="topbar">
    Gratis ongkir untuk pembelian di atas Rp 350.000
</div>

<header class="header">
    <div class="container">

        <a href="<?= site_url('/') ?>" class="logo">
            reloka
        </a>

        <nav class="nav">
            <a href="<?= site_url('/') ?>"
               class="<?= $active === 'beranda' ? 'active' : '' ?>">
                Beranda
            </a>

            <a href="<?= site_url('koleksi') ?>"
               class="<?= $active === 'koleksi' ? 'active' : '' ?>">
                Koleksi
            </a>

            <a href="<?= site_url('tentang') ?>"
               class="<?= $active === 'tentang' ? 'active' : '' ?>">
                Tentang
            </a>
        </nav>

        <form class="search" action="<?= site_url('koleksi') ?>" method="get">
            <?= icon('search', 16) ?>

            <input
                type="text"
                name="q"
                placeholder="Cari item, gaya, atau brand..."
            >
        </form>

        <div class="hicons">

            <!-- WISHLIST -->
            <a href="<?= site_url('wishlist') ?>"
               class="wishwrap"
               aria-label="Wishlist">

                <?= icon('heart', 22) ?>

                <span
                    class="wl-badge"
                    id="wishBadge"
                    <?= $wc > 0 ? '' : 'hidden' ?>
                >
                    <?= $wc > 99 ? '99+' : $wc ?>
                </span>
            </a>

            <!-- KERANJANG -->
            <a href="<?= site_url('keranjang') ?>"
               class="bagwrap"
               aria-label="Keranjang">

                <?= icon('bag', 22) ?>

                <?php if ($n > 0): ?>
                    <span class="badge">
                        <?= $n ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- AKUN -->
            <a href="<?= site_url('akun') ?>" aria-label="Akun">
                <?= icon('user', 22) ?>
            </a>

        </div>
    </div>
</header>

<?= $this->renderSection('content') ?>

<?= view('partials/footer_' . ($footer ?? 'simple')) ?>

<script src="<?= base_url('assets/js/app.js') ?>"></script>

</body>
</html>