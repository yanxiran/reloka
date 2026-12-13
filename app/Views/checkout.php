<?= $this->extend('layouts/checkout') ?>
<?= $this->section('content') ?>

<?php
$errors = session()->getFlashdata('errors') ?? [];
$user = is_array($user ?? null) ? $user : [];

$emailValue = old('email', $user['email'] ?? '');
$nameValue  = old('nama', $user['nama'] ?? '');
$phoneValue = old('phone', $user['phone'] ?? '');

$shippingValue = old('shipping', 'reguler');
$paymentValue  = old('payment', 'qris');

$subtotal = (int) ($subtotal ?? 0);
$shippingCost = $shippingValue === 'ekspres' ? 32000 : 18000;

$voucherValue = old('voucher', '');
$discountValue = strtoupper(trim($voucherValue, '#')) === 'PAKAULANG' ? 20000 : 0;

$total = max(0, $subtotal + $shippingCost - $discountValue);

function checkoutRupiah($value)
{
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
}
?>

<main class="checkout-page">
    <div class="checkout-container">

        <!-- PROGRESS -->
        <div class="checkout-progress">
            <div class="progress-step">
                <span class="progress-number">1</span>
                <span>Keranjang</span>
            </div>

            <div class="progress-line"></div>

            <div class="progress-step active">
                <span class="progress-number">2</span>
                <span>Checkout</span>
            </div>

            <div class="progress-line"></div>

            <div class="progress-step">
                <span class="progress-number">3</span>
                <span>Selesai</span>
            </div>
        </div>

        <?php if (! empty($errors)): ?>
            <div class="checkout-alert">
                <strong>Periksa kembali data checkout kamu:</strong>
                <ul style="margin:8px 0 0;padding-left:18px;">
                    <?php foreach ($errors as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endif ?>

        <form action="<?= site_url('checkout/process') ?>" method="post">
            <?= csrf_field() ?>

            <div class="checkout-grid">

                <!-- KOLOM KIRI -->
                <div class="checkout-main">

                    <!-- INFORMASI KONTAK -->
                    <section class="checkout-card">
                        <div class="checkout-card-title">
                            <span class="checkout-index">1</span>
                            <h2>Informasi Kontak</h2>
                        </div>

                        <div class="checkout-form-grid">
                            <div class="checkout-field">
                                <label>Email / WhatsApp</label>
                                <input
                                    type="text"
                                    name="email"
                                    value="<?= esc($emailValue) ?>"
                                    placeholder="nama@email.com atau 08..."
                                    required
                                >
                                <?php if (isset($errors['email'])): ?>
                                    <small class="checkout-error"><?= esc($errors['email']) ?></small>
                                <?php endif ?>
                            </div>

                            <div class="checkout-field">
                                <label>Nama lengkap</label>
                                <input
                                    type="text"
                                    name="nama"
                                    value="<?= esc($nameValue) ?>"
                                    placeholder="Nama penerima"
                                    required
                                >
                                <?php if (isset($errors['nama'])): ?>
                                    <small class="checkout-error"><?= esc($errors['nama']) ?></small>
                                <?php endif ?>
                            </div>

                            <div class="checkout-field full">
                                <label>Nomor HP</label>
                                <input
                                    type="tel"
                                    name="phone"
                                    value="<?= esc($phoneValue) ?>"
                                    placeholder="08xxxxxxxxxx"
                                    required
                                >
                                <?php if (isset($errors['phone'])): ?>
                                    <small class="checkout-error"><?= esc($errors['phone']) ?></small>
                                <?php endif ?>
                            </div>
                        </div>

                        <div class="checkout-inline">
                            <label class="checkout-check">
                                <input type="checkbox" name="save_info" value="1" checked>
                                Simpan informasi saya
                            </label>

                            <?php if (empty($user['id'])): ?>
                                <span>
                                    Sudah punya akun?
                                    <a href="<?= site_url('masuk') ?>">Masuk</a>
                                </span>
                            <?php endif ?>
                        </div>
                    </section>

                    <!-- ALAMAT PENGIRIMAN -->
                    <section class="checkout-card">
                        <div class="checkout-card-title">
                            <span class="checkout-index">2</span>
                            <h2>Alamat Pengiriman</h2>
                        </div>

                        <div class="checkout-form-grid">
                            <div class="checkout-field">
                                <label>Nama jalan</label>
                                <input
                                    type="text"
                                    name="jalan"
                                    value="<?= esc(old('jalan')) ?>"
                                    placeholder="Nama jalan"
                                >
                            </div>

                            <div class="checkout-field">
                                <label>Provinsi</label>
                                <input
                                    type="text"
                                    name="provinsi"
                                    value="<?= esc(old('provinsi')) ?>"
                                    placeholder="Masukkan provinsi"
                                    required
                                >
                                <?php if (isset($errors['provinsi'])): ?>
                                    <small class="checkout-error"><?= esc($errors['provinsi']) ?></small>
                                <?php endif ?>
                            </div>

                            <div class="checkout-field">
                                <label>Kota / Kabupaten</label>
                                <input
                                    type="text"
                                    name="kota"
                                    value="<?= esc(old('kota')) ?>"
                                    placeholder="Masukkan kota atau kabupaten"
                                    required
                                >
                                <?php if (isset($errors['kota'])): ?>
                                    <small class="checkout-error"><?= esc($errors['kota']) ?></small>
                                <?php endif ?>
                            </div>

                            <div class="checkout-field">
                                <label>Kode Pos</label>
                                <input
                                    type="text"
                                    name="kodepos"
                                    value="<?= esc(old('kodepos')) ?>"
                                    placeholder="Contoh: 12120"
                                    maxlength="5"
                                    required
                                >
                                <?php if (isset($errors['kodepos'])): ?>
                                    <small class="checkout-error"><?= esc($errors['kodepos']) ?></small>
                                <?php endif ?>
                            </div>

                            <div class="checkout-field full">
                                <label>Alamat lengkap</label>
                                <textarea
                                    name="alamat"
                                    placeholder="Jalan, nomor rumah, RT/RW, patokan..."
                                    required
                                ><?= esc(old('alamat')) ?></textarea>

                                <?php if (isset($errors['alamat'])): ?>
                                    <small class="checkout-error"><?= esc($errors['alamat']) ?></small>
                                <?php endif ?>
                            </div>

                            <div class="checkout-field full">
                                <label>Catatan untuk kurir (opsional)</label>
                                <textarea
                                    name="catatan"
                                    placeholder="Patokan alamat atau instruksi khusus..."
                                ><?= esc(old('catatan')) ?></textarea>
                            </div>
                        </div>
                    </section>

                    <!-- METODE PENGIRIMAN -->
                    <section class="checkout-card">
                        <div class="checkout-card-title">
                            <span class="checkout-index">3</span>
                            <h2>Metode Pengiriman</h2>
                        </div>

                        <div class="shipping-options">
                            <label class="shipping-option">
                                <span class="shipping-option-left">
                                    <input
                                        type="radio"
                                        name="shipping"
                                        value="reguler"
                                        <?= $shippingValue === 'reguler' ? 'checked' : '' ?>
                                    >
                                    <span>
                                        <strong>Reguler</strong>
                                        <small>Estimasi tiba 3–5 hari kerja</small>
                                    </span>
                                </span>
                                <span class="shipping-price">Rp 18.000</span>
                            </label>

                            <label class="shipping-option">
                                <span class="shipping-option-left">
                                    <input
                                        type="radio"
                                        name="shipping"
                                        value="ekspres"
                                        <?= $shippingValue === 'ekspres' ? 'checked' : '' ?>
                                    >
                                    <span>
                                        <strong>Ekspres</strong>
                                        <small>Estimasi tiba 1–2 hari kerja</small>
                                    </span>
                                </span>
                                <span class="shipping-price">Rp 32.000</span>
                            </label>
                        </div>
                    </section>

                    <!-- METODE PEMBAYARAN -->
                    <section class="checkout-card">
                        <div class="checkout-card-title">
                            <span class="checkout-index">4</span>
                            <h2>Metode Pembayaran</h2>
                        </div>

                        <div class="payment-tabs">

                            <label class="payment-tab">
                                <input
                                    type="radio"
                                    name="payment"
                                    value="qris"
                                    <?= $paymentValue === 'qris' ? 'checked' : '' ?>
                                >
                                QRIS
                            </label>

                            <label class="payment-tab">
                                <input
                                    type="radio"
                                    name="payment"
                                    value="ewallet"
                                    <?= $paymentValue === 'ewallet' ? 'checked' : '' ?>
                                >
                                E-wallet
                            </label>

                            <label class="payment-tab">
                                <input
                                    type="radio"
                                    name="payment"
                                    value="va"
                                    <?= $paymentValue === 'va' ? 'checked' : '' ?>
                                >
                                VA Bank
                            </label>

                            <label class="payment-tab">
                                <input
                                    type="radio"
                                    name="payment"
                                    value="transfer"
                                    <?= $paymentValue === 'transfer' ? 'checked' : '' ?>
                                >
                                Transfer Bank
                            </label>

                        </div>

                        <!-- QRIS -->
                        <div class="payment-panel" id="payment-qris">
                            <span class="payment-badge">QRIS</span>
                            <span class="payment-badge gold">Tanpa biaya</span>

                            <div class="payment-qr-layout">
                                <div class="qr-placeholder">
                                    <div>
                                        <span>▦</span>
                                        QRIS
                                        <small>Belum tersedia</small>
                                    </div>
                                </div>

                                <div class="payment-qr-detail">
                                    <h3>Scan untuk membayar</h3>
                                    <p>
                                        Gunakan aplikasi pembayaran yang mendukung QRIS
                                        untuk menyelesaikan transaksi.
                                    </p>

                                    <div class="payment-amount">
                                        <span>Nominal pembayaran</span>
                                        <strong id="qrisAmount"><?= checkoutRupiah($total) ?></strong>
                                    </div>

                                    <div class="payment-expired">
                                        ◷ Batas pembayaran ditentukan setelah gateway aktif.
                                    </div>

                                    <div class="payment-note">
                                        QRIS asli memerlukan integrasi payment gateway.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- E-WALLET -->
                        <div class="payment-panel" id="payment-ewallet" hidden>
                            <h3>Pilih E-wallet</h3>
                            <p>
                                Pilih dompet digital yang ingin kamu gunakan.
                            </p>

                            <div class="payment-options">
                                <?php
                                $ewallets = [
                                    'GoPay' => 'GP',
                                    'OVO' => 'OVO',
                                    'DANA' => 'DANA',
                                    'ShopeePay' => 'SP'
                                ];
                                ?>

                                <?php foreach ($ewallets as $wallet => $short): ?>
                                    <label class="payment-choice">
                                        <input
                                            type="radio"
                                            name="ewallet"
                                            value="<?= esc($wallet) ?>"
                                            <?= old('ewallet', 'GoPay') === $wallet ? 'checked' : '' ?>
                                        >

                                        <span class="payment-choice-icon">
                                            <?= esc($short) ?>
                                        </span>

                                        <span>
                                            <strong><?= esc($wallet) ?></strong>
                                            <small>Bayar melalui <?= esc($wallet) ?></small>
                                        </span>
                                    </label>
                                <?php endforeach ?>
                            </div>

                            <div class="payment-bank-info">
                                <div>
                                    <small>NAMA PENERIMA</small>
                                    <strong id="ewalletName">RELOKA (SIMULASI)</strong>
                                    <p>Contoh nama akun penerima.</p>
                                </div>

                                <div>
                                    <small>NOMOR E-WALLET</small>
                                    <strong id="ewalletNumber">08XX-XXXX-1234</strong>
                                    <p>Nomor contoh, bukan nomor aktif.</p>
                                </div>
                            </div>

                            <div class="payment-amount">
                                <span>Nominal pembayaran</span>
                                <strong id="ewalletAmount"><?= checkoutRupiah($total) ?></strong>
                            </div>

                            <div class="payment-warning">
                                Nomor e-wallet di atas hanya contoh simulasi.
                                Jangan melakukan pembayaran sungguhan.
                            </div>
                        </div>

                        <!-- VIRTUAL ACCOUNT -->
                        <div class="payment-panel" id="payment-va" hidden>
                            <h3>Pilih Virtual Account</h3>
                            <p>
                                Pilih bank untuk melihat contoh informasi Virtual Account.
                            </p>

                            <div class="payment-options">
                                <?php
                                $vaBanks = [
                                    'BCA' => 'BCA',
                                    'Mandiri' => 'MAN',
                                    'BNI' => 'BNI',
                                    'BRI' => 'BRI'
                                ];
                                ?>

                                <?php foreach ($vaBanks as $bank => $short): ?>
                                    <label class="payment-choice">
                                        <input
                                            type="radio"
                                            name="va"
                                            value="<?= esc($bank) ?>"
                                            <?= old('va', 'BCA') === $bank ? 'checked' : '' ?>
                                        >

                                        <span class="payment-choice-icon">
                                            <?= esc($short) ?>
                                        </span>

                                        <span>
                                            <strong><?= esc($bank) ?></strong>
                                            <small>Virtual Account <?= esc($bank) ?></small>
                                        </span>
                                    </label>
                                <?php endforeach ?>
                            </div>

                            <div class="payment-bank-info">
                                <div>
                                    <small>METODE PEMBAYARAN</small>
                                    <strong id="vaBankName"><?= esc(old('va', 'BCA')) ?> Virtual Account</strong>
                                    <p>Contoh Virtual Account.</p>
                                </div>

                                <div>
                                    <small>NOMOR VIRTUAL ACCOUNT</small>
                                    <strong id="vaNumber">0000 0000 0000 0000</strong>
                                    <p>Nomor dummy, bukan nomor aktif.</p>
                                </div>
                            </div>

                            <div class="payment-amount">
                                <span>Nominal pembayaran</span>
                                <strong id="vaAmount"><?= checkoutRupiah($total) ?></strong>
                            </div>

                            <div class="payment-warning">
                                Nomor VA asli harus diterbitkan oleh payment gateway.
                                Nomor di atas hanya contoh tampilan.
                            </div>
                        </div>

                        <!-- TRANSFER BANK -->
                        <div class="payment-panel" id="payment-transfer" hidden>
                            <h3>Transfer Bank Manual</h3>
                            <p>
                                Pilih bank untuk melihat contoh informasi rekening tujuan.
                            </p>

                            <div class="payment-options">
                                <?php
                                $transferBanks = ['BCA', 'Mandiri', 'BNI', 'BRI'];
                                ?>

                                <?php foreach ($transferBanks as $bank): ?>
                                    <label class="payment-choice">
                                        <input
                                            type="radio"
                                            name="transfer_bank"
                                            value="<?= esc($bank) ?>"
                                            <?= old('transfer_bank', 'BCA') === $bank ? 'checked' : '' ?>
                                        >

                                        <span class="payment-choice-icon">
                                            <?= esc($bank) ?>
                                        </span>

                                        <span>
                                            <strong><?= esc($bank) ?></strong>
                                            <small>Transfer melalui <?= esc($bank) ?></small>
                                        </span>
                                    </label>
                                <?php endforeach ?>
                            </div>

                            <div class="payment-bank-info">
                                <div>
                                    <small>BANK TUJUAN</small>
                                    <strong id="transferBankName"><?= esc(old('transfer_bank', 'BCA')) ?></strong>
                                    <p>Contoh bank tujuan transfer.</p>
                                </div>

                                <div>
                                    <small>NOMOR REKENING</small>
                                    <strong id="transferNumber">0000 0000 0000 0000</strong>
                                    <p>Nomor dummy, bukan rekening aktif.</p>
                                </div>
                            </div>

                            <div class="payment-amount">
                                <span>Nominal transfer</span>
                                <strong id="transferAmount"><?= checkoutRupiah($total) ?></strong>
                            </div>

                            <div class="payment-warning">
                                Nomor rekening di atas hanya contoh simulasi.
                                Ganti dengan rekening resmi Reloka sebelum menerima pembayaran.
                            </div>
                        </div>

                    </section>

                </div>

                <!-- KOLOM KANAN: RINGKASAN -->
                <aside class="checkout-summary">
                    <h2>Ringkasan Pesanan</h2>

                    <div class="summary-products">
                        <?php foreach ($items as $item): ?>
                            <div class="summary-product">
                                <img
                                    src="<?= esc(base_url($item['image'] ?? 'assets/images/no-image.png')) ?>"
                                    alt="<?= esc($item['name'] ?? 'Produk Reloka') ?>"
                                    onerror="this.style.display='none'"
                                >

                                <div class="summary-product-info">
                                    <strong><?= esc($item['name'] ?? 'Produk') ?></strong>

                                    <small>
                                        <?= esc($item['brand'] ?? 'Reloka') ?>
                                        · Ukuran <?= esc($item['size'] ?? '-') ?>
                                    </small>
                                </div>

                                <span class="summary-product-price">
                                    <?= checkoutRupiah($item['price'] ?? 0) ?>
                                </span>
                            </div>
                        <?php endforeach ?>
                    </div>

                    <!-- VOUCHER -->
                    <div class="summary-voucher">
                        <label>Kode voucher</label>

                        <div class="voucher-row">
                            <input
                                type="text"
                                name="voucher"
                                id="voucherInput"
                                value="<?= esc($voucherValue) ?>"
                                placeholder="Masukkan kode"
                            >

                            <button type="button" id="applyVoucher">Pakai</button>
                        </div>

                        <small id="voucherMessage" style="display:block;margin-top:7px;font-size:10px;color:#718078;">
                            Gunakan kode PAKAULANG untuk potongan Rp20.000.
                        </small>
                    </div>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <strong><?= checkoutRupiah($subtotal) ?></strong>
                    </div>

                    <div class="summary-row">
                        <span>Ongkos kirim</span>
                        <strong id="shippingDisplay"><?= checkoutRupiah($shippingCost) ?></strong>
                    </div>

                    <div class="summary-row">
                        <span>Diskon voucher</span>
                        <strong id="discountDisplay"><?= checkoutRupiah($discountValue) ?></strong>
                    </div>

                    <div class="summary-row">
                        <span>Biaya pembayaran</span>
                        <strong>Gratis</strong>
                    </div>

                    <div class="summary-total">
                        <span>Total bayar</span>
                        <strong id="totalDisplay"><?= checkoutRupiah($total) ?></strong>
                    </div>

                    <button type="submit" class="checkout-submit" id="checkoutSubmit">
                        <span>Checkout</span>
                        <span aria-hidden="true">→</span>
                    </button>

                    <div class="checkout-safe">
                        🔒 Data &amp; pembayaran aman
                    </div>
                </aside>

            </div>
        </form>

        <a href="<?= site_url('keranjang') ?>" class="checkout-back">
            ← Kembali ke keranjang
        </a>

    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const shippingRadios = document.querySelectorAll('input[name="shipping"]');
    const shippingDisplay = document.getElementById('shippingDisplay');
    const discountDisplay = document.getElementById('discountDisplay');
    const totalDisplay = document.getElementById('totalDisplay');

    const voucherInput = document.getElementById('voucherInput');
    const voucherButton = document.getElementById('applyVoucher');
    const voucherMessage = document.getElementById('voucherMessage');

    const paymentRadios = document.querySelectorAll('input[name="payment"]');

    const subtotal = <?= json_encode($subtotal) ?>;
    let discount = <?= json_encode($discountValue) ?>;

    // DATA CONTOH PEMBAYARAN
    // Seluruh nomor di bawah adalah dummy, bukan nomor aktif.
    const paymentData = {
        ewallet: {
            'GoPay': {
                number: '08XX-XXXX-1234',
                name: 'RELOKA (SIMULASI)'
            },
            'OVO': {
                number: '08XX-XXXX-2345',
                name: 'RELOKA (SIMULASI)'
            },
            'DANA': {
                number: '08XX-XXXX-3456',
                name: 'RELOKA (SIMULASI)'
            },
            'ShopeePay': {
                number: '08XX-XXXX-4567',
                name: 'RELOKA (SIMULASI)'
            }
        },

        va: {
            'BCA': {
                number: '0000 0000 0000 0000'
            },
            'Mandiri': {
                number: '1111 1111 1111 1111'
            },
            'BNI': {
                number: '2222 2222 2222 2222'
            },
            'BRI': {
                number: '3333 3333 3333 3333'
            }
        },

        transfer: {
            'BCA': {
                number: '0000 0000 0000 0000'
            },
            'Mandiri': {
                number: '1111 1111 1111 1111'
            },
            'BNI': {
                number: '2222 2222 2222 2222'
            },
            'BRI': {
                number: '3333 3333 3333 3333'
            }
        }
    };

    function rupiah(number) {
        return 'Rp ' + Number(number).toLocaleString('id-ID');
    }

    // UPDATE TOTAL
    function updateTotal() {
        const selectedShipping = document.querySelector(
            'input[name="shipping"]:checked'
        );

        const shipping = selectedShipping && selectedShipping.value === 'ekspres'
            ? 32000
            : 18000;

        const total = Math.max(0, subtotal + shipping - discount);

        shippingDisplay.textContent = rupiah(shipping);
        discountDisplay.textContent = rupiah(discount);
        totalDisplay.textContent = rupiah(total);

        [
            'qrisAmount',
            'ewalletAmount',
            'vaAmount',
            'transferAmount'
        ].forEach(function (id) {
            const element = document.getElementById(id);

            if (element) {
                element.textContent = rupiah(total);
            }
        });
    }

    // VOUCHER
    if (voucherButton) {
        voucherButton.addEventListener('click', function () {
            const code = voucherInput.value
                .trim()
                .replace(/^#+/, '')
                .toUpperCase();

            if (code === 'PAKAULANG') {
                discount = 20000;

                voucherMessage.textContent =
                    'Voucher berhasil diterapkan! Potongan Rp20.000.';

                voucherMessage.style.color = '#28704e';
            } else {
                discount = 0;

                voucherMessage.textContent = 'Kode voucher tidak valid.';
                voucherMessage.style.color = '#b64c42';
            }

            updateTotal();
        });
    }

    shippingRadios.forEach(function (radio) {
        radio.addEventListener('change', updateTotal);
    });

    // UPDATE PANEL PEMBAYARAN
    function updatePaymentPanel() {
        const selected = document.querySelector(
            'input[name="payment"]:checked'
        );

        const payment = selected ? selected.value : 'qris';

        // Tampilkan panel yang dipilih saja
        ['qris', 'ewallet', 'va', 'transfer'].forEach(function (method) {
            const panel = document.getElementById('payment-' + method);

            if (panel) {
                panel.hidden = method !== payment;
            }
        });

        // E-WALLET
        const selectedWallet = document.querySelector(
            'input[name="ewallet"]:checked'
        );

        const walletName = selectedWallet
            ? selectedWallet.value
            : 'GoPay';

        const walletData = paymentData.ewallet[walletName];

        if (walletData) {
            const nameElement = document.getElementById('ewalletName');
            const numberElement = document.getElementById('ewalletNumber');

            if (nameElement) {
                nameElement.textContent = walletData.name;
            }

            if (numberElement) {
                numberElement.textContent = walletData.number;
            }
        }

        // VIRTUAL ACCOUNT
        const selectedVA = document.querySelector(
            'input[name="va"]:checked'
        );

        const vaData = selectedVA
            ? paymentData.va[selectedVA.value]
            : paymentData.va['BCA'];

        const vaBankName = document.getElementById('vaBankName');
        const vaNumber = document.getElementById('vaNumber');

        if (vaData) {
            if (vaBankName) {
                vaBankName.textContent =
                    (selectedVA ? selectedVA.value : 'BCA') + ' Virtual Account';
            }

            if (vaNumber) {
                vaNumber.textContent = vaData.number;
            }
        }

        // TRANSFER BANK
        const selectedTransfer = document.querySelector(
            'input[name="transfer_bank"]:checked'
        );

        const transferBank = selectedTransfer
            ? selectedTransfer.value
            : 'BCA';

        const transferData = paymentData.transfer[transferBank];

        const transferBankName = document.getElementById('transferBankName');
        const transferNumber = document.getElementById('transferNumber');

        if (transferData) {
            if (transferBankName) {
                transferBankName.textContent = transferBank;
            }

            if (transferNumber) {
                transferNumber.textContent = transferData.number;
            }
        }
    }

    // EVENT PERGANTIAN METODE PEMBAYARAN
    paymentRadios.forEach(function (radio) {
        radio.addEventListener('change', updatePaymentPanel);
    });

    // EVENT PERGANTIAN BANK DAN E-WALLET
    document.querySelectorAll(
        'input[name="ewallet"], input[name="va"], input[name="transfer_bank"]'
    ).forEach(function (radio) {
        radio.addEventListener('change', updatePaymentPanel);
    });

    // JALANKAN SAAT HALAMAN DIBUKA
    updateTotal();
    updatePaymentPanel();

});
</script>

<?= $this->endSection() ?>