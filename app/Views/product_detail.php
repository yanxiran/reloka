<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <nav class="crumbs">
        <a href="<?= site_url('/') ?>">Beranda</a><span>›</span>
        <a href="<?= site_url('koleksi') ?>">Koleksi</a><span>›</span>
        <a href="<?= site_url('koleksi?kategori[]=' . $p['cat']) ?>"><?= ucfirst($p['cat']) ?></a><span>›</span>
        <b><?= esc($p['name']) ?></b>
    </nav>

    <div class="detail">
        <div class="gallery">
            <div class="g-main"><img id="gMain" src="<?= base_url($p['image']) ?>" alt="<?= esc($p['name']) ?>"></div>
            <div class="g-thumbs">
                <?php foreach (['Depan' => 'center top', 'Belakang' => 'left center', 'Label' => 'center 40%', 'Close-up cacat' => 'right 45%'] as $lbl => $pos): ?>
                    <button type="button" class="g-thumb <?= $lbl === 'Depan' ? 'active' : '' ?>" data-src="<?= base_url($p['image']) ?>" data-pos="<?= $pos ?>">
                        <img src="<?= base_url($p['image']) ?>" style="object-position:<?= $pos ?>" alt="<?= $lbl ?>">
                        <span><?= $lbl ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="info">
            <p class="eyebrow"><?= esc(strtoupper($p['detail_brand'])) ?></p>
            <h1 class="serif"><?= esc($p['name']) ?></h1>
            <div class="price-row">
                <strong class="serif"><?= rupiah($p['price']) ?></strong>
                <span class="pill"><?= grade_label($p['grade']) ?></span>
                <a href="#" class="ulink small">Apa itu grade?</a>
            </div>

            <hr>
            <p class="stock">Stok: 1 pcs - barang unik, sekali beli</p>

            <div class="size-row"><span><b>Ukuran: <?= esc($p['size']) ?></b> (tertera di label)</span><a href="#" class="ulink small">Panduan Ukuran</a></div>
            <div class="measure">
                <?php foreach ($p['measure'] as $k => $v): ?>
                    <div><span><?= strtoupper($k) ?></span><b><?= $v ?></b></div>
                <?php endforeach; ?>
            </div>

            <div class="note">
                <span class="note-ic"><?= icon('check', 18) ?></span>
                <div><h4 class="serif">Catatan kondisi</h4><p><?= esc($p['note']) ?></p></div>
            </div>

            <form class="buy" method="post" action="<?= site_url('keranjang/tambah') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="slug" value="<?= $p['slug'] ?>">
                <button type="button" class="heart-lg heart" aria-label="Wishlist"><?= icon('heart', 22) ?></button>
                <button type="submit" class="btn btn-primary btn-add" <?= $p['sold'] ? 'disabled' : '' ?>>
                    <?= icon('plus', 16) ?> <?= $p['sold'] ? 'Terjual' : 'Tambah ke Keranjang' ?>
                </button>
            </form>

            <hr>
            <div class="assure">
                <span class="a1"><?= icon('check', 14) ?> Sudah dicuci &amp; disterilisasi</span>
                <a href="#" class="a2"><?= icon('bag', 14) ?> Info pengiriman &amp; retur</a>
            </div>
        </div>
    </div>

    <div class="tabs" data-tabs>
        <div class="tab-nav">
            <button class="active" data-tab="t1">Deskripsi</button>
            <button data-tab="t2">Pengiriman &amp; Retur</button>
            <button data-tab="t3">Ulasan (12)</button>
        </div>
        <div class="tab-pane active" id="t1"><p><?= esc($p['desc']) ?></p></div>
        <div class="tab-pane" id="t2"><p>Pengiriman 2–4 hari kerja (reguler) atau 1–2 hari kerja (ekspres). Retur dapat diajukan maksimal 3 hari setelah barang diterima selama kondisi sesuai catatan.</p></div>
        <div class="tab-pane" id="t3"><p>Belum ada ulasan untuk item ini.</p></div>
    </div>
</div>

<section class="sec sec-white sec-lg">
    <div class="container">
        <div class="sec-head">
            <h2 class="serif big">Mungkin kamu suka</h2>
            <a href="<?= site_url('koleksi') ?>" class="link-arrow">Lihat koleksi <?= icon('arrow', 14) ?></a>
        </div>
        <div class="grid4">
            <?php foreach ($more as $m) { echo view('partials/product_card', ['p' => $m]); } ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>