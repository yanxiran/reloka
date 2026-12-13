<?= $this->extend('layouts/account') ?>

<?= $this->section('content') ?>

<!-- HERO AKUN TAMU -->
<section class="g-hero">
    <div class="g-wrap g-hero-grid">

        <div class="g-hero-copy">
            <p class="g-eyebrow g-gold">SELAMAT DATANG DI RELOKA</p>

            <h1 class="g-serif">
                Thrifting tetap mudah, bahkan sebelum punya akun.
            </h1>

            <p class="g-lead">
                Kamu sedang berbelanja sebagai tamu. Masuk untuk menyimpan
                wishlist, melacak semua pesanan, dan checkout lebih cepat.
            </p>

            <?php if ($m = session()->getFlashdata('info')): ?>
                <div class="g-info">
                    <?= icon('warn', 18) ?>
                    <span><?= esc($m) ?></span>
                </div>
            <?php endif; ?>

            <div class="g-hero-actions">
                <a href="<?= site_url('masuk') ?>" class="g-btn g-btn-gold">
                    Masuk ke akun
                </a>

                <a href="<?= site_url('daftar') ?>" class="g-btn g-btn-ghost">
                    Daftar gratis
                </a>
            </div>
        </div>

        <!-- KARTU AKUN TAMU -->
        <aside class="g-guest-card">

            <div class="g-avatar">
                <?= icon('user', 25) ?>
            </div>

            <h2 class="g-serif">Akun tamu</h2>

            <p class="g-card-description">
                Data belanja hanya tersimpan di perangkat ini.
            </p>

            <div class="g-card-divider"></div>

            <ul class="g-benefits">
                <li>
                    <span class="g-check"><?= icon('check', 12) ?></span>
                    <span>Checkout tetap aman</span>
                </li>

                <li>
                    <span class="g-check"><?= icon('check', 12) ?></span>
                    <span>Lacak pesanan dengan email</span>
                </li>

                <li>
                    <span class="g-check"><?= icon('check', 12) ?></span>
                    <span>Keranjang tersimpan sementara</span>
                </li>
            </ul>

        </aside>
    </div>
</section>


<!-- KARTU PELACAKAN DAN KEUNTUNGAN AKUN -->
<section class="g-content">

    <div class="g-content-grid">

        <!-- LACAK PESANAN -->
        <div class="g-panel g-track-panel">

            <span class="g-icon-circle">
                <?= icon('box', 20) ?>
            </span>

            <h2 class="g-panel-title g-serif">
                Lacak pesanan tamu
            </h2>

            <p class="g-panel-description">
                Masukkan nomor pesanan dan email yang digunakan saat checkout.
            </p>

            <form method="post" action="<?= site_url('akun/lacak') ?>">
                <?= csrf_field() ?>

                <div class="g-field">
                    <label for="guest-order-number">
                        Nomor pesanan
                    </label>

                    <input
                        type="text"
                        id="guest-order-number"
                        name="nomor"
                        value="<?= esc(old('nomor')) ?>"
                        placeholder="Contoh: RLK-240624-0198"
                        required
                    >
                </div>

                <div class="g-field">
                    <label for="guest-order-email">
                        Email saat checkout
                    </label>

                    <input
                        type="email"
                        id="guest-order-email"
                        name="email"
                        value="<?= esc(old('email')) ?>"
                        placeholder="nama@email.com"
                        required
                    >

                    <?php if ($e = session()->getFlashdata('track_error')): ?>
                        <p class="g-error">
                            <?= icon('warn', 14) ?>
                            <?= esc($e) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <button type="submit" class="g-btn g-btn-primary g-track-button">
                    <span>Lacak pesanan</span>
                    <?= icon('arrow', 16) ?>
                </button>

            </form>
        </div>


        <!-- KEUNTUNGAN MEMILIKI AKUN -->
        <div class="g-panel g-account-panel">

            <p class="g-eyebrow g-green">
                LEBIH NYAMAN DENGAN AKUN
            </p>

            <h2 class="g-panel-title g-serif g-account-heading">
                Satu akun, semua jadi lebih mudah.
            </h2>

            <ul class="g-account-benefits">

                <li>
                    <span class="g-feature-icon">
                        <?= icon('box', 19) ?>
                    </span>

                    <div>
                        <h3 class="g-serif">Semua pesanan tersimpan</h3>
                        <p>
                            Pantau status dan riwayat belanja tanpa
                            memasukkan nomor pesanan lagi.
                        </p>
                    </div>
                </li>

                <li>
                    <span class="g-feature-icon">
                        <?= icon('heart', 19) ?>
                    </span>

                    <div>
                        <h3 class="g-serif">Wishlist lintas perangkat</h3>
                        <p>
                            Simpan barang incaran dan buka kembali kapan saja.
                        </p>
                    </div>
                </li>

                <li>
                    <span class="g-feature-icon">
                        <?= icon('pin', 19) ?>
                    </span>

                    <div>
                        <h3 class="g-serif">Checkout lebih cepat</h3>
                        <p>
                            Alamat pengiriman tersimpan aman untuk
                            pembelian berikutnya.
                        </p>
                    </div>
                </li>

            </ul>

            <a href="<?= site_url('daftar') ?>" class="g-create-account">
                Buat akun Reloka
                <?= icon('arrow', 16) ?>
            </a>

        </div>

    </div>
</section>


<!-- BANTUAN -->
<section class="g-help">
    <div class="g-wrap g-help-inner">

        <span class="g-help-icon">
            <?= icon('chat', 21) ?>
        </span>

        <div class="g-help-text">
            <h3 class="g-serif">
                Butuh bantuan dengan pesanan?
            </h3>

            <p>
                Reloka Care siap membantu setiap hari,
                pukul 09.00–20.00 WIB.
            </p>
        </div>

        <a href="mailto:care@reloka.id" class="g-help-button">
            Hubungi kami
        </a>

    </div>
</section>

<?= $this->endSection() ?>