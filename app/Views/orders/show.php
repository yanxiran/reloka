<?= $this->extend('layouts/order') ?>

<?= $this->section('content') ?>
<?php
$s    = order_status($o['status']);
$ship = $o['shipping'] === 'ekspres'
    ? ['J&T Express Ekspres', 'Estimasi 1–2 hari kerja', 1, 2]
    : ['J&T Express Regular', 'Estimasi 2–4 hari kerja', 3, 5];

$paidAt    = date('Y-m-d H:i:s', strtotime($o['created_at'] . ' +1 minute'));
$etaFull   = idn_span($o['created_at'], $ship[2], $ship[3]);
$etaShort  = idn_span($o['created_at'], $ship[2], $ship[3], true);
$prepShort = idn_span($o['created_at'], 0, 1, true);
$stage     = ['processing' => 1, 'shipped' => 2, 'done' => 3][$o['status']] ?? -1;
$resi      = $o['tracking_no'] ?? '';

if ($o['status'] === 'cancelled') {
    $steps = [
        ['t' => 'Pesanan dibuat', 'd' => 'Pesananmu berhasil dicatat.', 'r' => idn_long($o['created_at']), 'st' => 'done'],
        ['t' => 'Pesanan dibatalkan', 'd' => $o['cancel_reason'] ?: 'Pesanan ini sudah dibatalkan.', 'r' => '', 'st' => 'bad'],
    ];
} else {
    $steps = [
        ['t' => 'Pembayaran terverifikasi', 'd' => 'Pembayaran melalui ' . $o['payment'] . ' berhasil diterima.', 'r' => idn_long($paidAt), 'st' => 'done'],
        ['t' => 'Pesanan sedang disiapkan', 'd' => 'Penjual sedang memeriksa dan mengemas barangmu.', 'r' => 'Estimasi ' . $prepShort, 'st' => $stage >= 1 ? 'done' : ''],
        ['t' => 'Pesanan diserahkan ke kurir', 'd' => $resi ? 'Paket sudah dijemput. Nomor resi: ' . $resi . '.' : 'Nomor resi akan muncul setelah paket dijemput.', 'r' => $stage >= 2 ? 'Dalam perjalanan' : 'Menunggu', 'st' => $stage >= 2 ? 'done' : ''],
        ['t' => 'Pesanan tiba', 'd' => 'Pastikan kondisi paket baik sebelum diterima.', 'r' => $stage >= 3 ? 'Sudah tiba' : 'Estimasi ' . $etaShort, 'st' => $stage >= 3 ? 'done' : ''],
    ];
}

$banner = [
    'processing' => ['Pesanan sedang disiapkan', 'Barangmu sedang melalui pemeriksaan terakhir sebelum dikemas dengan aman.'],
    'shipped'    => ['Pesanan dalam perjalanan', 'Paket sudah diserahkan ke kurir dan menuju alamatmu.'],
    'done'       => ['Pesanan sudah tiba', 'Terima kasih sudah berbelanja di Reloka. Semoga dipakai lama dan dicintai.'],
    'cancelled'  => ['Pesanan dibatalkan', $o['cancel_reason'] ?: 'Pesanan ini sudah dibatalkan.'],
][$o['status']] ?? ['Pesanan diproses', ''];
?>
<main class="od-page">
    <a href="<?= site_url('selesai/' . $o['order_no']) ?>" class="od-back"><?= icon('arrow-left', 20) ?> Kembali ke konfirmasi</a>

    <div class="od-title">
        <div>
            <p class="eyebrow green">DETAIL PESANAN</p>
            <h1 class="serif">Pesanan #<?= esc($o['order_no']) ?></h1>
            <p class="muted">Dibuat pada <?= idn_long($o['created_at']) ?></p>
        </div>
        <a href="<?= site_url('pesanan/' . $o['order_no'] . '/invoice') ?>" target="_blank" class="btn btn-outline-w btn-inv"><?= icon('download', 18) ?> Unduh invoice</a>
    </div>

    <section class="od-banner">
        <span class="od-bi"><?= icon($o['status'] === 'cancelled' ? 'warn' : ($o['status'] === 'shipped' ? 'truck' : 'box'), 26) ?></span>
        <div>
            <p class="eyebrow gold">STATUS SAAT INI</p>
            <h2 class="serif"><?= esc($banner[0]) ?></h2>
            <p><?= esc($banner[1]) ?></p>
        </div>
        <?php if ($o['status'] !== 'cancelled'): ?>
            <div class="od-eta"><small>ESTIMASI TIBA</small><b><?= icon('calendar', 20) ?> <?= $etaFull ?></b></div>
        <?php endif; ?>
    </section>

    <div class="od-grid">
        <div class="od-col l">
            <section class="od-card" id="perjalanan">
                <div class="od-card-h"><h3 class="serif">Perjalanan pesanan</h3><span class="st st-mint"><?= $s['badge'] ?></span></div>
                <ol class="tl">
                    <?php foreach ($steps as $i => $st):
                        $line = isset($steps[$i + 1]) && $steps[$i + 1]['st'] !== '' && $st['st'] === 'done';
                    ?>
                        <li class="<?= $st['st'] ?> <?= $line ? 'line' : '' ?>">
                            <span class="tl-dot"><?= $st['st'] === 'done' ? icon('check', 14) : ($st['st'] === 'bad' ? icon('x', 14) : '') ?></span>
                            <div class="tl-b">
                                <div class="tl-t"><b><?= esc($st['t']) ?></b><small><?= esc($st['r']) ?></small></div>
                                <p><?= esc($st['d']) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </section>

            <section class="od-card">
                <div class="od-card-h bb"><h3 class="serif">Barang yang dibeli</h3><b class="small"><?= count($o['items']) ?> barang</b></div>
                <?php foreach ($o['items'] as $it): ?>
                    <div class="buy-item">
                        <img src="<?= base_url($it['image']) ?>" alt="">
                        <div class="bi-body">
                            <span class="pill pill-mint"><?= grade_letter($it['grade']) ?></span>
                            <h4 class="serif"><?= esc($it['name']) ?></h4>
                            <p class="muted">Ukuran <?= esc($it['size']) ?> · <?= grade_note($it['grade']) ?></p>
                            <div class="bi-price"><span class="muted">1 × <?= rp((int) $it['price']) ?></span><b><?= rp((int) $it['price']) ?></b></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </section>
        </div>

        <div class="od-col">
            <section class="od-card">
                <h3 class="serif" style="margin-bottom:28px">Info pengiriman</h3>
                <div class="ship-row">
                    <?= icon('pin', 22) ?>
                    <div>
                        <b><?= esc($o['name']) ?></b>
                        <p class="muted"><?= esc($o['address']) ?>, <?= esc($o['city']) ?>, <?= esc($o['province']) ?> <?= esc($o['postcode']) ?></p>
                        <b class="ph"><?= esc(fmt_phone($o['phone'])) ?></b>
                    </div>
                </div>
                <hr>
                <div class="ship-row">
                    <?= icon('truck', 22) ?>
                    <div>
                        <b><?= $ship[0] ?></b>
                        <p class="muted"><?= $ship[1] ?></p>
                        <?php if ($resi): ?>
                            <span class="chip-resi">Resi: <?= esc($resi) ?> <button type="button" class="copy-btn dk" data-copy="<?= esc($resi) ?>" aria-label="Salin resi"><?= icon('copy', 14) ?></button></span>
                        <?php else: ?>
                            <span class="chip-resi">Resi belum tersedia</span>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <section class="od-card">
                <h3 class="serif" style="margin-bottom:28px">Rincian pembayaran</h3>
                <div class="pay-rows">
                    <div><span>Subtotal barang</span><span><?= rp((int) $o['subtotal']) ?></span></div>
                    <div><span>Pengiriman</span><span><?= rp((int) $o['shipping_cost']) ?></span></div>
                    <?php if ($o['discount'] > 0): ?><div class="vc"><span>Voucher</span><span>−<?= rp((int) $o['discount']) ?></span></div><?php endif; ?>
                </div>
                <div class="pay-total"><b>Total</b><strong class="serif"><?= rp((int) $o['total']) ?></strong></div>
                <div class="pay-with"><span>Dibayar dengan</span><b><?= esc($o['payment']) ?></b></div>
            </section>

            <section class="help-card">
                <span class="white-ic big"><?= icon('chat', 22) ?></span>
                <div>
                    <h4 class="serif">Ada kendala?</h4>
                    <p>Tim Reloka Care siap membantu pesananmu.</p>
                    <a href="<?= care_wa('Halo Reloka Care, saya ada kendala dengan pesanan #' . $o['order_no']) ?>" target="_blank" rel="noopener" class="help-link">Hubungi kami <?= icon('chev-right', 18) ?></a>
                </div>
            </section>
        </div>
    </div>
</main>
<?= $this->endSection() ?>