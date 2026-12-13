<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- HERO -->
<section class="container hero">
    <div class="hero-text">
        <p class="eyebrow">KOLEKSI PRELOVED PILIHAN</p>
        <h1 class="serif">Thrift terkurasi, kondisi transparan.</h1>
        <p class="lead">Pakaian berkualitas dengan karakter unik, diperiksa dan diukur satu per satu agar kamu bisa belanja preloved tanpa ragu.</p>
        <div class="hero-btns">
            <a href="<?= site_url('koleksi') ?>" class="btn btn-primary">Belanja Sekarang <?= icon('arrow', 16) ?></a>
            <a href="#" class="btn btn-outline">Panduan Ukuran</a>
        </div>
    </div>
    <div class="hero-img"><img src="<?= base_url('images/hero.png') ?>" alt="Koleksi Reloka"></div>
</section>

<!-- FEATURES -->
<section class="features">
    <div class="container feat-grid">
        <div class="feat">
            <span class="feat-ic"><?= icon('leaf', 20) ?></span>
            <div><h4 class="serif">Dikurasi &amp; disterilisasi</h4><p>Siap pakai saat tiba</p></div>
        </div>
        <div class="feat">
            <span class="feat-ic"><?= icon('check', 20) ?></span>
            <div><h4 class="serif">Grade kondisi jelas</h4><p>Tanpa kejutan tersembunyi</p></div>
        </div>
        <div class="feat">
            <span class="feat-ic"><?= icon('pen', 20) ?></span>
            <div><h4 class="serif">Panduan ukuran presisi</h4><p>Diukur manual per item</p></div>
        </div>
    </div>
</section>

<!-- KATEGORI -->
<section class="sec sec-bg">
    <div class="container">
        <div class="sec-head">
            <div><p class="eyebrow">TEMUKAN GAYAMU</p><h2 class="serif">Belanja per Kategori</h2></div>
            <a href="<?= site_url('koleksi') ?>" class="link-arrow">Semua kategori <?= icon('arrow', 14) ?></a>
        </div>
        <div class="grid4 cats">
            <?php foreach (['atasan' => 'Atasan', 'bawahan' => 'Bawahan', 'outer' => 'Outer', 'dress' => 'Dress'] as $k => $v): ?>
                <a href="<?= site_url('koleksi?kategori[]=' . $k) ?>" class="cat">
                    <div class="cat-img"><img src="<?= base_url('images/cat-' . $k . '.png') ?>" alt="<?= $v ?>"></div>
                    <h3 class="serif"><?= $v ?></h3>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- BARU DATANG -->
<section class="sec sec-white">
    <div class="container">
        <div class="sec-head">
            <div><p class="eyebrow">DROP MINGGU INI</p><h2 class="serif">Baru Datang</h2></div>
            <a href="<?= site_url('koleksi') ?>" class="link-arrow">Lihat semua koleksi <?= icon('arrow', 14) ?></a>
        </div>
        <div class="grid4">
            <?php foreach ($new as $p) { echo view('partials/product_card', ['p' => $p]); } ?>
        </div>
    </div>
</section>

<!-- DAMPAK -->
<section class="sec sec-bg" id="tentang">
    <div class="container">
        <div class="impact">
            <div class="impact-img"><img src="<?= base_url('images/impact.png') ?>" alt="Tumpukan tekstil"></div>
            <div class="impact-body">
                <p class="eyebrow">RELOKA UNTUK BUMI</p>
                <h2 class="serif">Setiap pakaian preloved = satu pakaian tidak terbuang.</h2>
                <p class="muted">Pilihan kecilmu membantu memperpanjang usia pakaian dan mengurangi limbah tekstil.</p>
                <div class="stats">
                    <div><strong class="serif">2.480</strong><span>pakaian diselamatkan</span></div>
                    <div><strong class="serif">744 kg</strong><span>tekstil diselamatkan</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('footer') ?>
<footer class="footer-big">
    <div class="container">
        <a href="<?= site_url('/') ?>" class="logo light">reloka</a>
        <h2 class="serif">Dapatkan info drop & promo terbaru</h2>
        <p class="fmuted">Akses awal ke koleksi mingguan, promo pilihan, dan tips merawat pakaian favoritmu.</p>

        <div class="fcols">
            <div><h5>BELANJA</h5><a href="#">Wanita</a><a href="#">Pria</a><a href="#">Aksesori</a><a href="#">Baru Masuk</a></div>
            <div><h5>BANTUAN</h5><a href="#">Panduan Ukuran</a><a href="#">Grade Kondisi</a><a href="#">Pengiriman</a><a href="#">FAQ</a></div>
            <div><h5>RELOKA</h5><a href="#">Tentang Kami</a><a href="#">Jurnal</a><a href="#">Dampak Kami</a><a href="#">Hubungi Kami</a></div>
        </div>

        <div class="fbottom"><span>© 2026 Reloka. Gaya berulang, dampak berkurang.</span><span>Medan, Indonesia</span></div>
    </div>
</footer>
<?= $this->endSection() ?>