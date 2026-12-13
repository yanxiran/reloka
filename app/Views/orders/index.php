<?php
$aktif = ($counts['processing'] ?? 0) + ($counts['shipped'] ?? 0);

$tabs = [
    ''           => ['Semua', 'all'],
    'processing' => ['Diproses', 'processing'],
    'shipped'    => ['Dikirim', 'shipped'],
    'done'       => ['Selesai', 'done'],
    'cancelled'  => ['Dibatalkan', 'cancelled'],
];

$wa = static fn (string $text) => 'https://wa.me/6281234567890?text=' . rawurlencode($text);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Pesanan saya — Reloka') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/pesanan.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/wishlist.css') ?>">
</head>
<body>

<header class="top">
    <div class="wrap wide">
        <a class="logo" href="<?= site_url('/') ?>">reloka</a>
        <nav>
            <a href="<?= site_url('/') ?>">Beranda</a>
            <a href="<?= site_url('koleksi') ?>">Katalog</a>
            <a href="<?= site_url('tentang') ?>">Tentang Reloka</a>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="wrap">
        <a class="back" href="<?= site_url('akun') ?>"><?= icon('arrow-left', 16) ?> Kembali ke akun</a>
        <p class="eyebrow">RIWAYAT BELANJA</p>
        <div class="hero-row">
            <div>
                <h1>Pesanan saya</h1>
                <p class="muted">Pantau pesanan aktif dan lihat kembali perjalanan thrifting-mu.</p>
            </div>
            <div class="sums">
                <div><b><?= (int) ($counts['all'] ?? 0) ?></b><span>Total pesanan</span></div>
                <div class="sand"><b><?= (int) $aktif ?></b><span>Pesanan aktif</span></div>
            </div>
        </div>
    </div>
</section>

<main class="wrap">
    <nav class="tabs">
        <?php foreach ($tabs as $key => [$label, $count]): ?>
            <a class="<?= $tab === $key ? 'on' : '' ?>" href="<?= site_url('pesanan') . ($key ? '?status=' . $key : '') ?>">
                <?= $label ?> <em><?= (int) ($counts[$count] ?? 0) ?></em>
            </a>
        <?php endforeach ?>
    </nav>

    <?php foreach ($orders as $o): ?>
        <?php
        $status = $o['status'];
        $items  = $o['items'];
        $item   = $items[0] ?? [];
        $jumlah = count($items);
        $url    = site_url('pesanan/' . rawurlencode($o['order_no']));
        $label  = $tabs[$status][0] ?? 'Diproses';
        ?>
        <article class="card">
            <div class="card-head">
                <div><small>NOMOR PESANAN</small><b>#<?= esc($o['order_no']) ?></b></div>
                <div><small>TANGGAL</small><b><?= esc(idn_date($o['created_at'])) ?></b></div>
                <span class="badge <?= esc($status, 'attr') ?>"><?= esc(strtoupper($label)) ?></span>
            </div>

            <div class="card-body">
                <div class="thumb">
                    <?php if (! empty($item['image'])): ?>
                        <img src="<?= esc(base_url(ltrim($item['image'], '/')), 'attr') ?>" alt="<?= esc($item['name'] ?? '', 'attr') ?>">
                    <?php endif ?>
                    <?php if ($jumlah > 1): ?><span>+<?= $jumlah - 1 ?></span><?php endif ?>
                </div>

                <div class="info">
                    <h3><?= esc($item['name'] ?? 'Produk Reloka') ?></h3>
                    <p class="muted">
                        <?= esc(grade_text($item['grade'] ?? 'like_new')) ?> · Ukuran <?= esc($item['size'] ?? '-') ?> · <?= $jumlah ?> barang
                    </p>

                    <?php if ($status === 'processing'): ?>
                        <span class="note sand"><?= icon('box', 14) ?> Sedang dikemas oleh penjual</span>
                    <?php elseif ($status === 'shipped'): ?>
                        <span class="note"><?= icon('truck', 14) ?> Paket menuju <?= esc($o['city'] ?? 'alamatmu') ?></span>
                    <?php elseif ($status === 'cancelled'): ?>
                        <span class="note red">Pesanan dibatalkan</span>
                    <?php endif ?>
                </div>

                <div class="total"><small>TOTAL BELANJA</small><b><?= rp((int) $o['total']) ?></b></div>
            </div>

            <div class="card-foot">
                <a href="<?= $url ?>">Lihat detail pesanan ›</a>

                <?php if ($status === 'processing'): ?>
                    <a class="btn" target="_blank" rel="noopener" href="<?= esc($wa('Halo Reloka, saya ingin bertanya soal pesanan #' . $o['order_no']), 'attr') ?>">Hubungi penjual</a>
                <?php elseif ($status === 'shipped'): ?>
                    <a class="btn dark" href="<?= $url ?>"><?= icon('truck', 16) ?> Lacak paket</a>
                <?php else: ?>
                    <form method="post" action="<?= site_url('pesanan/' . rawurlencode($o['order_no']) . '/beli-lagi') ?>">
                        <?= csrf_field() ?>
                        <button class="btn dark" type="submit">↻ Beli lagi</button>
                    </form>
                <?php endif ?>
            </div>
        </article>
    <?php endforeach ?>

    <?php if (empty($orders)): ?>
        <div class="card empty">
            <p class="muted">Belum ada pesanan di kategori ini.</p>
            <a class="btn dark" href="<?= site_url('koleksi') ?>">Mulai belanja</a>
        </div>
    <?php endif ?>

    <div class="help">
        <div>
            <h3>Ada masalah dengan pesanan?</h3>
            <p class="muted">Reloka Care siap membantu setiap hari, pukul 09.00–20.00 WIB.</p>
        </div>
        <a class="btn" target="_blank" rel="noopener" href="<?= esc($wa('Halo Reloka Care, saya butuh bantuan.'), 'attr') ?>">Hubungi kami</a>
    </div>
</main>

</body>
</html>