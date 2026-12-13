<?php
$order = is_array($order ?? null) ? $order : [];

$rupiah = static function ($value): string {
    return 'Rp' . number_format((float) $value, 0, ',', '.');
};

// Data produk dari snapshot pesanan.
$orderItems = $order['items'] ?? [];

if (is_string($orderItems)) {
    $decoded = json_decode($orderItems, true);
    $orderItems = is_array($decoded) ? $decoded : [];
}

if (! is_array($orderItems)) {
    $orderItems = [];
}

// Informasi pesanan.
$orderNo     = $order['order_no'] ?? '-';
$orderName   = $order['name'] ?? 'Pelanggan Reloka';
$orderEmail  = $order['email'] ?? '';
$orderPhone  = $order['phone'] ?? '';
$orderStatus = strtolower((string) ($order['status'] ?? 'processing'));

$statusLabels = [
    'processing' => 'Sedang diproses',
    'pending'    => 'Menunggu pembayaran',
    'paid'       => 'Pembayaran diterima',
    'completed'  => 'Selesai',
    'shipped'    => 'Dalam pengiriman',
    'cancelled'  => 'Dibatalkan',
    'canceled'   => 'Dibatalkan',
];

$statusLabel = $statusLabels[$orderStatus] ?? 'Pesanan diterima';

// Perhitungan.
$subtotal     = (int) ($order['subtotal'] ?? 0);
$shippingCost = (int) ($order['shipping_cost'] ?? 0);
$discount     = (int) ($order['discount'] ?? 0);
$total        = (int) ($order['total'] ?? ($subtotal + $shippingCost - $discount));

$voucher = $order['voucher'] ?? '';

// Pengiriman.
$shipping = strtolower((string) ($order['shipping'] ?? 'reguler'));
$shippingLabel = $shipping === 'ekspres' ? 'Ekspres' : 'Reguler';

// Pembayaran disimpan sebagai label, misalnya "Transfer Bank - BNI".
$paymentLabel = trim((string) ($order['payment'] ?? 'Belum ditentukan'));

if ($paymentLabel === '') {
    $paymentLabel = 'Belum ditentukan';
}

// Alamat penerima.
$fullAddress = trim(implode(', ', array_filter([
    $order['address'] ?? '',
    $order['city'] ?? '',
    $order['province'] ?? '',
    $order['postcode'] ?? '',
])));

// Jumlah seluruh barang.
$totalItems = 0;

foreach ($orderItems as $item) {
    $totalItems += max(1, (int) ($item['qty'] ?? 1));
}

// Status timeline.
$isPacked = in_array($orderStatus, ['shipped', 'completed'], true);
$isShipped = in_array($orderStatus, ['shipped', 'completed'], true);
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pesanan Berhasil — Reloka</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/checkout-success.css?v=' . time()) ?>">
</head>

<body class="success-body">


<header class="success-header">
    <div class="success-header-inner">

        <a href="<?= site_url('/') ?>" class="success-logo">
            reloka
        </a>

        <div class="success-secure">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <rect x="5" y="10" width="14" height="11" rx="2"></rect>
                <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
            </svg>
            <span>Checkout Aman</span>
        </div>

        <a href="<?= site_url('tentang') ?>" class="success-help">
            Butuh bantuan?
        </a>

    </div>
</header>

<nav class="success-progress" aria-label="Tahapan checkout">
    <div class="success-progress-inner">
        <div class="progress-step completed">
            <span class="step-circle">✓</span>
            <span class="step-label">KERANJANG</span>
        </div>

        <span class="step-line completed-line"></span>

        <div class="progress-step completed">
            <span class="step-circle">✓</span>
            <span class="step-label">PENGIRIMAN</span>
        </div>

        <span class="step-line completed-line"></span>

        <div class="progress-step completed">
            <span class="step-circle">✓</span>
            <span class="step-label">PEMBAYARAN</span>
        </div>

        <span class="step-line completed-line"></span>

        <div class="progress-step current">
            <span class="step-circle">4</span>
            <span class="step-label">SELESAI</span>
        </div>
    </div>
</nav>

<main class="success-main">
    <div class="success-container">

        <!-- HERO -->
        <section class="success-hero">
            <div class="success-check">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m5 12 4.5 4.5L19 7"></path>
                </svg>
            </div>

            <span class="success-eyebrow">PESANAN BERHASIL DIBUAT</span>

            <h1>
                Terima kasih telah
                <br class="desktop-break">
                memilih Reloka.
            </h1>

            <p>
                Pesananmu sudah kami terima dan sedang menunggu proses selanjutnya.
                <?php if (! empty($orderEmail)): ?>
                    Detail pesanan ditujukan ke
                    <strong><?= esc($orderEmail) ?></strong>.
                <?php else: ?>
                    Silakan simpan nomor pesananmu untuk memudahkan pengecekan.
                <?php endif ?>
            </p>
        </section>

        <!-- DETAIL DAN RINGKASAN -->
        <section class="success-grid">

            <!-- DETAIL PESANAN -->
            <div class="success-detail-card">

                <div class="success-order-header">
                    <div class="order-heading">
                        <span class="order-label">NOMOR PESANAN</span>

                        <div class="order-number-row">
                            <h2 id="orderNumber"><?= esc($orderNo) ?></h2>

                            <button
                                type="button"
                                class="copy-order"
                                id="copyOrder"
                                title="Salin nomor pesanan"
                                aria-label="Salin nomor pesanan"
                            >
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <rect x="8" y="8" width="11" height="12" rx="2"></rect>
                                    <path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <span class="order-status">
                        <?= esc($statusLabel) ?>
                    </span>
                </div>

                <div class="success-detail-content">

                    <!-- ESTIMASI DAN STATUS -->
                    <div class="detail-section">
                        <div class="detail-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 3 20 7v10l-8 4-8-4V7l8-4Z"></path>
                                <path d="m4 7 8 4 8-4M12 11v10"></path>
                            </svg>
                        </div>

                        <div class="detail-body">
                            <h3>Informasi pesanan</h3>

                            <strong class="detail-highlight">
                                <?= esc($shippingLabel ?: 'Pengiriman reguler') ?>
                            </strong>

                            <p>
                                Pesanan akan diproses dan dikemas sebelum diserahkan kepada kurir.
                                Kamu dapat memantau perubahan status pesanan melalui halaman akun.
                            </p>

                            <div class="order-timeline">
                                <div class="timeline-item active">
                                    <span class="timeline-dot">✓</span>
                                    <small>Dipesan</small>
                                </div>

                                <span class="timeline-line <?= ! empty($isPacked) ? 'active' : '' ?>"></span>

                                <div class="timeline-item <?= ! empty($isPacked) ? 'active' : '' ?>">
                                    <span class="timeline-dot">
                                        <?= ! empty($isPacked) ? '✓' : '' ?>
                                    </span>
                                    <small>Dikemas</small>
                                </div>

                                <span class="timeline-line <?= ! empty($isShipped) ? 'active' : '' ?>"></span>

                                <div class="timeline-item <?= ! empty($isShipped) ? 'active' : '' ?>">
                                    <span class="timeline-dot">
                                        <?= ! empty($isShipped) ? '✓' : '' ?>
                                    </span>
                                    <small>Dikirim</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="detail-divider"></div>

                    <!-- ALAMAT -->
                    <div class="detail-section">
                        <div class="detail-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"></path>
                                <circle cx="12" cy="10" r="2.5"></circle>
                            </svg>
                        </div>

                        <div class="detail-body">
                            <h3>Alamat pengiriman</h3>

                            <strong><?= esc($orderName) ?></strong>

                            <p class="address-text">
                                <?= esc($fullAddress ?: 'Alamat pengiriman belum tersedia.') ?>
                            </p>

                            <?php if (! empty($orderPhone)): ?>
                                <p class="detail-phone"><?= esc($orderPhone) ?></p>
                            <?php endif ?>
                        </div>
                    </div>

                    <div class="detail-divider"></div>

                    <!-- PENGIRIMAN -->
                    <div class="detail-section">
                        <div class="detail-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M3 7h11v11H3z"></path>
                                <path d="M14 11h4l3 3v4h-7z"></path>
                                <circle cx="7.5" cy="18" r="2"></circle>
                                <circle cx="17.5" cy="18" r="2"></circle>
                            </svg>
                        </div>

                        <div class="detail-body shipping-detail">
                            <h3>Metode pengiriman</h3>

                            <div class="shipping-detail-row">
                                <div>
                                    <strong><?= esc($shippingLabel ?: 'Reguler') ?></strong>
                                    <p>Estimasi 2–4 hari kerja setelah diserahkan ke kurir.</p>
                                </div>

                                <strong class="shipping-price">
                                    <?= $rupiah($shippingCost) ?>
                                </strong>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- RINGKASAN PESANAN -->
            <aside class="success-summary">

                <div class="summary-heading">
                    <div>
                        <span class="summary-eyebrow">DETAIL TRANSAKSI</span>
                        <h2>Ringkasan pesanan</h2>
                    </div>

                    <span class="summary-count"><?= (int) $totalItems ?> barang</span>
                </div>

                <!-- PRODUK -->
                <div class="success-products">
                    <?php if (! empty($orderItems)): ?>

                        <?php foreach ($orderItems as $item): ?>
                            <?php
                                $image = $item['image'] ?? '';
                                $quantity = max(1, (int) ($item['qty'] ?? 1));
                                $grade = $item['grade'] ?? 'Good';
                                $imageUrl = '';

                                if ($image !== '') {
                                    $imageUrl = preg_match('/^https?:\/\//i', $image)
                                        ? $image
                                        : base_url(ltrim($image, '/'));
                                }
                            ?>

                            <div class="success-product">
                                <div class="success-product-image">
                                    <?php if ($imageUrl): ?>
                                        <img
                                            src="<?= esc($imageUrl) ?>"
                                            alt="<?= esc($item['name'] ?? 'Produk Reloka') ?>"
                                            loading="lazy"
                                            onerror="this.style.display='none'; this.parentElement.classList.add('image-fallback');"
                                        >
                                    <?php else: ?>
                                        <span>reloka</span>
                                    <?php endif ?>
                                </div>

                                <div class="success-product-info">
                                    <span class="product-grade">
                                        <?= esc($grade) ?>
                                    </span>

                                    <h3><?= esc($item['name'] ?? 'Produk') ?></h3>

                                    <p>
                                        <?php if (! empty($item['size'])): ?>
                                            Ukuran <?= esc($item['size']) ?> ·
                                        <?php endif ?>
                                        <?= $quantity ?> barang
                                    </p>

                                    <strong>
                                        <?= $rupiah((int) ($item['price'] ?? 0) * $quantity) ?>
                                    </strong>
                                </div>
                            </div>
                        <?php endforeach ?>

                    <?php else: ?>
                        <p class="empty-products">
                            Detail produk tidak tersedia.
                        </p>
                    <?php endif ?>
                </div>

                <!-- RINCIAN BIAYA -->
                <div class="summary-calculations">
                    <div class="summary-line">
                        <span>Subtotal</span>
                        <strong><?= $rupiah($subtotal) ?></strong>
                    </div>

                    <div class="summary-line">
                        <span>Pengiriman</span>
                        <strong><?= $rupiah($shippingCost) ?></strong>
                    </div>

                    <?php if ($discount > 0): ?>
                        <div class="summary-line discount-line">
                            <span>
                                Voucher <?= ! empty($voucher) ? '#' . esc($voucher) : '' ?>
                            </span>
                            <strong>−<?= $rupiah($discount) ?></strong>
                        </div>
                    <?php endif ?>
                </div>

                <!-- TOTAL -->
                <div class="summary-total">
                    <span>Total pesanan</span>
                    <strong><?= $rupiah($total) ?></strong>
                </div>

                <!-- PEMBAYARAN -->
                <div class="payment-confirmation">
                    <div class="payment-lock">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="5" y="10" width="14" height="11" rx="2"></rect>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                        </svg>
                    </div>

                    <div class="payment-info">
                        <strong><?= esc($paymentLabel) ?></strong>
                        <p>Metode pembayaran yang dipilih.</p>
                    </div>
                </div>

            </aside>
        </section>
    </div>
</main>

<!-- CTA -->
<section class="success-next">
    <div class="success-next-inner">
        <div class="success-next-text">
            <span class="next-eyebrow">A LITTLE SOMETHING FOR YOU</span>
            <h2>Selanjutnya mau ke mana?</h2>
            <p>
                Terima kasih sudah memberi kesempatan kedua
                untuk fashion yang masih punya cerita.
            </p>
        </div>

        <div class="success-actions">
            <a href="<?= site_url('/') ?>" class="button-home">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m3 11 9-8 9 8"></path>
                    <path d="M5 10v10h14V10M9 20v-6h6v6"></path>
                </svg>
                Kembali ke beranda
            </a>

            <a href="<?= site_url('akun') ?>" class="button-orders">
                Lihat pesanan
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="success-footer">
    <div class="success-footer-inner">
        <div class="success-footer-brand">
            <a href="<?= site_url('/') ?>">reloka</a>
            <p>Preloved fashion, thoughtfully reloved.</p>
        </div>

        <div class="success-footer-help">
            <span>Butuh bantuan?</span>
            <a href="<?= site_url('tentang') ?>">Hubungi Reloka Care</a>
        </div>

        <span class="success-copyright">
            © <?= date('Y') ?> Reloka. All rights reserved.
        </span>
    </div>
</footer>

<div class="copy-toast" id="copyToast" role="status" aria-live="polite">
    <span>✓</span>
    Nomor pesanan berhasil disalin.
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const copyButton = document.getElementById('copyOrder');
    const orderNumber = document.getElementById('orderNumber');
    const toast = document.getElementById('copyToast');
    let toastTimer;

    if (!copyButton || !orderNumber || !toast) return;

    copyButton.addEventListener('click', async function () {
        const value = orderNumber.textContent.trim();

        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(value);
            } else {
                const input = document.createElement('textarea');
                input.value = value;
                input.style.position = 'fixed';
                input.style.opacity = '0';
                document.body.appendChild(input);
                input.select();

                const copied = document.execCommand('copy');
                input.remove();

                if (!copied) throw new Error('Copy gagal');
            }

            toast.classList.add('show');
            clearTimeout(toastTimer);

            toastTimer = setTimeout(function () {
                toast.classList.remove('show');
            }, 2200);

        } catch (error) {
            toast.textContent = 'Nomor pesanan: ' + value;
            toast.classList.add('show');

            clearTimeout(toastTimer);
            toastTimer = setTimeout(function () {
                toast.classList.remove('show');
            }, 3000);
        }
    });
});
</script>

</body>
</html>