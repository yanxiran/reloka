
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Invoice <?= esc($o['order_no']) ?> — Reloka</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=EB+Garamond:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/invoice.css?v=1') ?>">
</head>
<body class="inv-body">
<div class="inv">
    <div class="inv-top">
        <span class="logo">reloka</span>
        <div class="inv-r"><b>INVOICE</b><br>#<?= esc($o['order_no']) ?><br><span class="muted"><?= idn_long($o['created_at']) ?></span></div>
    </div>

    <div class="inv-two">
        <div>
            <small>DIKIRIM KE</small>
            <p><b><?= esc($o['name']) ?></b><br><?= esc($o['address']) ?><br><?= esc($o['city']) ?>, <?= esc($o['province']) ?> <?= esc($o['postcode']) ?><br><?= esc(fmt_phone($o['phone'])) ?></p>
        </div>
        <div>
            <small>PEMBAYARAN</small>
            <p><b><?= esc($o['payment']) ?></b><br>Status: <?= $o['status'] === 'cancelled' ? 'Dibatalkan' : 'Lunas' ?><br>Pengiriman: <?= $o['shipping'] === 'ekspres' ? 'Ekspres' : 'Reguler' ?></p>
        </div>
    </div>

    <table class="inv-t">
        <thead><tr><th>Barang</th><th>Ukuran</th><th>Grade</th><th class="r">Harga</th></tr></thead>
        <tbody>
        <?php foreach ($o['items'] as $it): ?>
            <tr><td><?= esc($it['name']) ?></td><td><?= esc($it['size']) ?></td><td><?= grade_text($it['grade']) ?></td><td class="r"><?= rp((int) $it['price']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="inv-sum">
        <div><span>Subtotal</span><span><?= rp((int) $o['subtotal']) ?></span></div>
        <div><span>Pengiriman</span><span><?= rp((int) $o['shipping_cost']) ?></span></div>
        <?php if ($o['discount'] > 0): ?><div><span>Voucher</span><span>−<?= rp((int) $o['discount']) ?></span></div><?php endif; ?>
        <div class="tot"><span>Total</span><span><?= rp((int) $o['total']) ?></span></div>
    </div>

    <p class="inv-note muted">Terima kasih sudah berbelanja di Reloka. Gaya berulang, dampak berkurang.</p>
    <button class="btn btn-primary inv-print" onclick="window.print()">Cetak / Simpan PDF</button>
</div>
<script>window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 500); });</script>
</body>
</html>