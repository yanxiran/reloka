<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$cats  = ['all' => 'All', 'atasan' => 'Atasan', 'bawahan' => 'Bawahan', 'outer' => 'Outer', 'dress' => 'Dress'];
$grades = ['like_new' => 'Like New', 'good' => 'Good', 'defect' => 'Defect Minor'];
$allChecked = empty(array_diff($f['cat'], ['all']));
?>
<div class="container">
    <nav class="crumbs"><a href="<?= site_url('/') ?>">Beranda</a><span>›</span><a href="<?= site_url('koleksi') ?>">Koleksi</a></nav>

    <div class="shop">
        <aside class="filter">
            <form id="filterForm" method="get" action="<?= site_url('koleksi') ?>">
                <div class="filter-head"><h3 class="serif">Filter</h3><a href="<?= site_url('koleksi') ?>">Reset</a></div>

                <h5 class="f-title">KATEGORI</h5>
                <div class="f-list" id="catList">
                    <?php foreach ($cats as $k => $v): ?>
                        <label class="check">
                            <input type="checkbox" name="kategori[]" value="<?= $k ?>"
                                <?= ($k === 'all' ? $allChecked : in_array($k, $f['cat'])) ? 'checked' : '' ?>>
                            <span class="box"><?= icon('check', 12) ?></span><span><?= $v ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <h5 class="f-title">UKURAN</h5>
                <div class="chips">
                    <?php foreach (['XS', 'S', 'M', 'L', 'XL'] as $s): ?>
                        <label class="chip">
                            <input type="checkbox" name="ukuran[]" value="<?= $s ?>" <?= in_array($s, $f['size']) ? 'checked' : '' ?>>
                            <span><?= $s ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <h5 class="f-title">GRADE KONDISI</h5>
                <div class="f-list">
                    <?php foreach ($grades as $k => $v): ?>
                        <label class="check">
                            <input type="checkbox" name="grade[]" value="<?= $k ?>" <?= in_array($k, $f['grade']) ? 'checked' : '' ?>>
                            <span class="box"><?= icon('check', 12) ?></span><span><?= $v ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Terapkan</button>
            </form>
        </aside>

        <section class="shop-main">
            <div class="shop-head">
                <h1 class="serif">Semua Koleksi <small><?= count($items) ?> item</small></h1>
                <label class="sort">Urutkan:
                    <select name="urut" form="filterForm" onchange="document.getElementById('filterForm').submit()">
                        <option value="terbaru" <?= $sort === 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                        <option value="terendah" <?= $sort === 'terendah' ? 'selected' : '' ?>>Harga Terendah</option>
                        <option value="tertinggi" <?= $sort === 'tertinggi' ? 'selected' : '' ?>>Harga Tertinggi</option>
                    </select>
                </label>
            </div>

            <?php if ($items): ?>
                <div class="grid3">
                    <?php foreach ($items as $p) { echo view('partials/product_card', ['p' => $p]); } ?>
                </div>
            <?php else: ?>
                <p class="empty">Tidak ada item yang cocok dengan filtermu.</p>
            <?php endif; ?>

            <nav class="pager">
                <a class="pg disabled">Sebelumnya</a>
                <a class="pg num active">1</a><a class="pg num">2</a><a class="pg num">3</a><span class="dots">...</span>
                <a class="pg">Berikutnya</a>
            </nav>
        </section>
    </div>
</div>
<?= $this->endSection() ?>