<?= $this->extend('layouts/order') ?>

<?= $this->section('content') ?>
<?php
$c    = fn($v) => str_replace('Rp ', 'Rp', rupiah((int) $v));
$ship = $o['shipping'] === 'ekspres'
    ? ['Express · J&T Express', 'Estimasi 1–2 hari kerja']
    : ['Regular · J&T Express', 'Estimasi 2–4 hari kerja'];
$steps = ['Keranjang', 'Pengiriman', 'Pembayaran', 'Selesai'];
?>

<section class="o-stepper-wrap">
    <div class="ostepper">
        <?php foreach ($steps as $i => $s): ?>
            <div class="ostep <?= $i === 3 ? 'last' : '' ?>">
                <span class="dot"><?= $i === 3 ? icon('check', 18) : $i + 1 ?></span>
                <span><?= strtoupper($s) ?></span>
            </div>
            <?php if ($i < 3): ?><span class="oline"></span><?php endif; ?>
        <?php endforeach; ?>
    </div>
</section>

<main class="o-main">
    <div class="o-hero">
        <div class="ok-ring"><span><?= icon('check', 44) ?></span></div>
        <p class="eyebrow green">PEMBAYARAN BERHASIL</p>
        <h1 class="serif">Terima kasih, pesananmu sudah kami terima.</h1>
        <p class="o-sub">Kami sedang menyiapkan barang pilihanmu. Detail pesanan juga sudah dikirim ke <b><?= esc($o['email']) ?></b>.</p>
    </div>

    <div class="o-grid">
        <!-- KIRI -->
        <div class="o-card">
            <div class="o-card-head">
                <div>
                    <p class="eyebrow gold">NOMOR PESANAN</p>
                    <div class="o-no">
                        <span class="serif"><?= esc($o['order_no']) ?></span>
                        <button type="button" class="copy-btn" data-copy="<?= esc($o['order_no']) ?>" aria-label="Salin nomor pesanan"><?= icon('copy', 16) ?></button>
                    </div>
                </div>
                <span class="o-badge">Sedang diproses</span>
            </div>

            <div class="o-body">
                <div class="o-sec">
                    <span class="mint-ic"><?= icon('box', 22) ?></span>
                    <div class="o-sec-body">
                        <h3 class="serif">Estimasi tiba</h3>
                        <p class="o-strong"><?= idn_range($o['created_at'], $o['shipping']) ?></p>
                        <p class="muted small">Pesanan akan dikemas maksimal 1×24 jam sebelum diserahkan ke kurir.</p>

                        <div class="trk">
                            <div class="trk-n done"><i><?= icon('check', 12) ?></i><span>Dipesan</span></div>
                            <span class="trk-l"></span>
                            <div class="trk-n"><i></i><span>Dikemas</span></div>
                            <span class="trk-l"></span>
                            <div class="trk-n"><i></i><span>Dikirim</span></div>
                        </div>
                    </div>
                </div>

                <div class="o-sec">
                    <span class="mint-ic"><?= icon('pin', 22) ?></span>
                    <div class="o-sec-body">
                        <h3 class="serif">Dikirim ke</h3>
                        <p class="o-strong"><?= esc($o['name']) ?></p>
                        <p class="muted small"><?= esc($o['address']) ?>, <?= esc($o['city']) ?> <?= esc($o['postcode']) ?><br><?= esc($o['phone']) ?></p>
                    </div>
                </div>

                <div class="o-sec">
                    <span class="mint-ic"><?= icon('truck', 22) ?></span>
                    <div class="o-sec-body o-ship">
                        <div>
                            <h3 class="serif">Metode pengiriman</h3>
                            <p class="o-strong"><?= esc($ship[0]) ?></p>
                            <p class="muted small"><?= $ship[1] ?></p>
                        </div>
                        <b class="o-ship-price"><?= $c($o['shipping_cost']) ?></b>
                    </div>
                </div>
            </div>
        </div>

        <!-- KANAN -->
        <aside class="o-card o-sum">
            <div class="o-sum-head">
                <h3 class="serif">Ringkasan pesanan</h3>
                <span class="small"><b><?= count($o['items']) ?> barang</b></span>
            </div>

            <?php foreach ($o['items'] as $it): ?>
                <div class="o-item">
                    <img src="<?= base_url($it['image']) ?>" alt="">
                    <div>
                        <span class="pill pill-mint"><?= grade_letter($it['grade']) ?></span>
                        <h4 class="serif"><?= esc($it['name']) ?></h4>
                        <p class="muted small">Ukuran <?= esc($it['size']) ?> · 1 barang</p>
                        <b><?= $c($it['price']) ?></b>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="o-rows">
                <div><span>Subtotal</span><span><?= $c($o['subtotal']) ?></span></div>
                <div><span>Pengiriman</span><span><?= $c($o['shipping_cost']) ?></span></div>
                <?php if ($o['discount'] > 0): ?>
                    <div class="vc"><span>Voucher #<?= esc($o['voucher']) ?></span><span>−<?= $c($o['discount']) ?></span></div>
                <?php endif; ?>
            </div>

            <div class="o-total"><span>Total dibayar</span><strong class="serif"><?= $c($o['total']) ?></strong></div>

            <div class="o-pay">
                <span class="white-ic"><?= icon('bag', 18) ?></span>
                <div><b><?= esc($o['payment']) ?></b><small>Pembayaran terverifikasi pada <?= idn_dt($o['created_at']) ?></small></div>
            </div>
        </aside>
    </div>
</main>

<section class="o-next">
    <div class="o-next-in">
        <div>
            <h3 class="serif">Selanjutnya mau ke mana?</h3>
            <p class="muted">Pantau perjalanan pesanan atau lanjut temukan barang unik lainnya.</p>
        </div>
        <a href="<?= site_url('/') ?>" class="btn btn-outline-w"><?= icon('home', 18) ?> Kembali ke beranda</a>
        <a href="<?= site_url('akun') ?>" class="btn btn-primary">Lihat Pesanan</a>
    </div>
</section>
<?= $this->endSection() ?>