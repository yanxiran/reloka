<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="stepper-wrap"><?= view('partials/stepper', ['step' => 1]) ?></section>

<section class="cart-sec">
    <div class="container">
        <form id="cartForm" method="post" action="<?= site_url('keranjang/checkout') ?>">
            <?= csrf_field() ?>
            <div class="cart-grid">
                <div>
                    <div class="cart-head">
                        <h1 class="serif">Keranjang Belanja (<?= count($items) ?>)</h1>
                        <label class="check small"><input type="checkbox" id="checkAll" checked><span class="box"><?= icon('check', 12) ?></span><b>Pilih semua</b></label>
                    </div>

                    <?php if (! $items): ?>
                        <div class="cart-item empty-cart">
                            <p>Keranjangmu masih kosong.</p>
                            <a href="<?= site_url('koleksi') ?>" class="btn btn-primary">Mulai belanja</a>
                            <a href="<?= site_url('keranjang/demo') ?>" class="ulink small">Isi contoh keranjang</a>
                        </div>
                    <?php endif; ?>

                    <?php foreach ($items as $p): ?>
                        <div class="cart-item">
                            <div class="ci-row">
                                <label class="check">
                                    <input type="checkbox" class="item-check" name="items[]" value="<?= $p['slug'] ?>"
                                           data-price="<?= $p['price'] ?>" <?= $p['sold'] ? 'disabled' : 'checked' ?>>
                                    <span class="box"><?= icon('check', 12) ?></span>
                                </label>
                                <a href="<?= site_url('produk/' . $p['slug']) ?>" class="ci-img"><img src="<?= base_url($p['image']) ?>" alt=""></a>
                                <div class="ci-info">
                                    <h3 class="serif"><?= esc($p['name']) ?></h3>
                                    <p class="meta"><?= esc($p['brand']) ?> · Ukuran <?= $p['size'] === 'L' && $p['slug'] === 'sheer-lace-outer' ? 'M' : esc($p['size']) ?></p>
                                    <div class="ci-qty"><span class="pill"><?= $p['sold'] ? 'LIKE NEW' : grade_label($p['grade']) ?></span><span class="meta">Jumlah: 1 (barang unik)</span></div>
                                    <div class="ci-actions">
                                        <button type="submit" class="lb orange" formaction="<?= site_url('keranjang/hapus/' . $p['slug']) ?>" formnovalidate>Hapus</button>
                                        <?php if (! $p['sold']): ?>
                                            <button type="submit" class="lb green" formaction="<?= site_url('keranjang/wishlist/' . $p['slug']) ?>" formnovalidate>Pindah ke Wishlist</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <strong class="ci-price"><?= rupiah($p['price']) ?></strong>
                            </div>
                            <?php if ($p['sold']): ?>
                                <div class="alert"><?= icon('warn', 18) ?> Item ini baru saja terjual. Hapus untuk melanjutkan.</div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <a href="<?= site_url('koleksi') ?>" class="back-link">‹ Lanjut belanja</a>
                </div>

                <aside class="summary">
                    <h3 class="serif">Ringkasan Pesanan</h3>
                    <div class="row"><span>Subtotal (<b id="selCount">0</b> item)</span><b id="subtotal">Rp 0</b></div>
                    <div class="row"><span>Estimasi ongkir</span><b>Dihitung nanti</b></div>

                    <label class="lbl">Kode pos / kota tujuan</label>
                    <input class="input" type="text" placeholder="Contoh: 12120 atau Jakarta">

                    <label class="lbl">Kode voucher</label>
                    <div class="voucher"><input class="input" type="text" placeholder="Masukkan kode"><button type="button" class="btn btn-outline">Pakai</button></div>

                    <hr>
                    <div class="total"><span>Total</span><strong class="serif" id="total">Rp 0</strong></div>
                    <button type="submit" class="btn btn-primary btn-checkout" id="goCheckout">Lanjut ke checkout</button>
                    <p class="secure"><?= icon('lock', 14) ?> Pembayaran aman</p>
                </aside>
            </div>
        </form>
    </div>
</section>

<section class="sec sec-white sec-lg">
    <div class="container">
        <div class="sec-head">
            <h2 class="serif big">Lengkapi gayamu</h2>
            <a href="<?= site_url('koleksi') ?>" class="link-arrow">Lihat koleksi <?= icon('arrow', 14) ?></a>
        </div>
        <div class="grid5">
            <?php foreach ($more as $m) { echo view('partials/product_card', ['p' => $m]); } ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>