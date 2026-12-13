<?= $this->extend('layouts/member') ?>

<?= $this->section('content') ?>
<?php
$cats = [
    ''        => 'All',
    'atasan'  => 'Atasan',
    'bawahan' => 'Bawahan',
    'outer'   => 'Outer',
    'dress'   => 'Dress'
];

$sorts = [
    'terbaru' => 'Terbaru disimpan',
    'terlama' => 'Terlama disimpan',
    'termurah' => 'Harga terendah',
    'termahal' => 'Harga tertinggi'
];
?>

<section class="wl-head">
    <div class="mb-c">
        <div class="wl-head-in">
            <div class="wl-head-text">
                <p class="eyebrow green">KOLEKSI PILIHANMU</p>
                <h1 class="serif">Wishlist</h1>
                <p class="mb-sub">
                    Simpan sekarang, putuskan nanti. Karena setiap pakaian preloved hanya tersedia satu.
                </p>
            </div>

            <span class="wl-count">
                <?= icon('heart', 15) ?>
                <?= (int) $total ?> barang tersimpan
            </span>
        </div>
    </div>
</section>

<section class="wl-body">
    <div class="mb-c">

        <?php if ($m = session()->getFlashdata('ok')): ?>
            <div class="notice ok">
                <?= icon('check', 16) ?>
                <?= esc($m) ?>
            </div>
        <?php endif; ?>

        <?php if ($m = session()->getFlashdata('bad')): ?>
            <div class="notice bad">
                <?= icon('warn', 16) ?>
                <?= esc($m) ?>
            </div>
        <?php endif; ?>

        <div class="wl-bar">

            <div class="wl-pills">
                <?php foreach ($cats as $k => $v): ?>
                    <a
                        href="<?= site_url('wishlist?' . http_build_query(array_filter([
                            'kategori' => $k,
                            'urut'     => $sort !== 'terbaru' ? $sort : ''
                        ]))) ?>"
                        class="<?= $kat === $k ? 'active' : '' ?>"
                    >
                        <?= esc($v) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <form method="get" action="<?= site_url('wishlist') ?>" class="wl-sort">

                <?php if ($kat): ?>
                    <input type="hidden" name="kategori" value="<?= esc($kat) ?>">
                <?php endif; ?>

                <select name="urut" aria-label="Urutkan wishlist" onchange="this.form.submit()">
                    <?php foreach ($sorts as $k => $v): ?>
                        <option value="<?= esc($k) ?>" <?= $sort === $k ? 'selected' : '' ?>>
                            <?= esc($v) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <?php if (! $items): ?>
            <div class="wl-empty">
                <div class="wl-empty-icon">
                    <?= icon('heart', 26) ?>
                </div>

                <p class="serif">
                    <?= $total
                        ? 'Tidak ada item di kategori ini.'
                        : 'Wishlist-mu masih kosong.' ?>
                </p>

                <p class="muted">
                    Tekan ikon hati pada barang yang kamu suka untuk menyimpannya di sini.
                </p>

                <a href="<?= site_url('koleksi') ?>" class="btn btn-primary">
                    Jelajahi koleksi
                </a>
            </div>
        <?php else: ?>

            <div class="wl-grid">
                <?php foreach ($items as $p): ?>
                    <article class="wl-card <?= ! empty($p['sold']) ? 'is-sold' : '' ?>">

                        <div class="wl-media">
                            <a href="<?= site_url('produk/' . $p['slug']) ?>">
                                <img
                                    src="<?= base_url($p['image']) ?>"
                                    alt="<?= esc($p['name']) ?>"
                                    loading="lazy"
                                    onerror="this.style.display='none'"
                                >
                            </a>

                            <span class="wl-grade">
                                <?= grade_label($p['grade']) ?>
                            </span>

                            <form
                                method="post"
                                action="<?= site_url('wishlist/hapus/' . $p['slug']) ?>"
                                class="wl-x-form"
                                onsubmit="return confirm('Hapus barang ini dari wishlist?')"
                            >
                                <?= csrf_field() ?>

                                <button
                                    type="submit"
                                    class="wl-x"
                                    aria-label="Hapus dari wishlist"
                                    title="Hapus dari wishlist"
                                >
                                    <?= icon('x', 14) ?>
                                </button>
                            </form>

                            <?php if (! empty($p['sold'])): ?>
                                <span class="wl-sold">Sudah terjual</span>
                            <?php endif; ?>
                        </div>

                        <div class="wl-body-c">

                            <div class="wl-meta">
                                <span><?= esc($p['cat']) ?></span>
                                <span>Ukuran <?= esc($p['size']) ?></span>
                            </div>

                            <h3 class="serif">
                                <?= esc($p['name']) ?>
                            </h3>

                            <p class="wl-price">
                                <b><?= rp($p['price']) ?></b>

                                <?php if (! empty($p['old_price'])): ?>
                                    <s><?= rp($p['old_price']) ?></s>
                                <?php endif; ?>
                            </p>

                            <?php if (! empty($p['sold'])): ?>
                                <button type="button" class="wl-btn off" disabled>
                                    <?= icon('bag', 16) ?>
                                    Tidak tersedia
                                </button>
                            <?php else: ?>
                                <form
                                    method="post"
                                    action="<?= site_url('wishlist/pindah/' . $p['slug']) ?>"
                                >
                                    <?= csrf_field() ?>

                                    <button type="submit" class="wl-btn">
                                        <?= icon('bag', 16) ?>
                                        Pindah ke keranjang
                                    </button>
                                </form>
                            <?php endif; ?>

                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>

    </div>
</section>

<section class="wl-cta">
    <div class="wl-cta-in">
        <div>
            <h3 class="serif">Barang preloved tidak menunggu lama.</h3>
            <p>Setiap item hanya satu. Amankan favoritmu sebelum ditemukan orang lain.</p>
        </div>

        <a href="<?= site_url('koleksi') ?>" class="btn btn-gold btn-cta">
            Lihat koleksi terbaru
        </a>
    </div>
</section>

<?= $this->endSection() ?>