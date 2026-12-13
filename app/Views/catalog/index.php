<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- NAVBAR -->
<div class="announcement-bar">
    Gratis ongkir untuk pembelian di atas Rp 350.000
</div>

<header class="site-header">
    <nav class="navbar navbar-expand-lg container-fluid site-nav">

        <a class="navbar-brand brand-logo" href="<?= base_url('/') ?>">
            reloka<span>.</span>
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">

            <ul class="navbar-nav ms-lg-4 me-auto nav-links">

                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/') ?>">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="<?= base_url('/koleksi') ?>">
                        Koleksi
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/#tentang') ?>">
                        Tentang
                    </a>
                </li>

            </ul>


            <form class="search-form"
                  action="<?= base_url('/koleksi') ?>"
                  method="get">

                <input type="search"
                       name="q"
                       value="<?= esc($filters['keyword']) ?>"
                       placeholder="Cari item, gaya, atau brand...">

                <button type="submit" aria-label="Cari">
                    <svg viewBox="0 0 24 24">
                        <circle cx="10.8" cy="10.8" r="6.8"></circle>
                        <path d="m16 16 5 5"></path>
                    </svg>
                </button>

            </form>


            <div class="nav-actions">

                <a href="#" class="icon-link" aria-label="Wishlist">
                    <svg viewBox="0 0 24 24">
                        <path d="M20.8 8.8c0 5.1-8.8 10.2-8.8 10.2S3.2 13.9 3.2 8.8A4.5 4.5 0 0 1 12 6.7a4.5 4.5 0 0 1 8.8 2.1Z"></path>
                    </svg>
                </a>

                <a href="#" class="icon-link" aria-label="Keranjang">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 4h2l2.1 11.1a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 1.9-1.5L21 8H6"></path>
                        <circle cx="10" cy="20" r="1"></circle>
                        <circle cx="18" cy="20" r="1"></circle>
                    </svg>
                </a>

                <a href="#" class="icon-link" aria-label="Akun">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M4 21a8 8 0 0 1 16 0"></path>
                    </svg>
                </a>

            </div>

        </div>
    </nav>
</header>


<main class="catalog-page">

    <!-- BREADCRUMB -->
    <div class="breadcrumb-area">

        <a href="<?= base_url('/') ?>">Beranda</a>

        <span>›</span>

        <span>Koleksi</span>

    </div>


    <!-- CATALOG LAYOUT -->
    <div class="catalog-layout">


        <!-- FILTER SIDEBAR -->
        <aside class="filter-sidebar">

            <form action="<?= base_url('/koleksi') ?>"
                  method="get"
                  id="catalogFilterForm">

                <div class="filter-header">

                    <h2>Filter</h2>

                    <a href="<?= base_url('/koleksi') ?>"
                       class="reset-filter">
                        Reset
                    </a>

                </div>


                <!-- SEARCH QUERY -->
                <input type="hidden"
                       name="q"
                       value="<?= esc($filters['keyword']) ?>">


                <!-- CATEGORY -->
                <div class="filter-group">

                    <h3>Kategori</h3>

                    <label class="filter-option">

                        <input type="checkbox"
                               id="allCategories"
                               <?= empty($filters['category']) ? 'checked' : '' ?>>

                        <span>All</span>

                    </label>


                    <?php foreach ($categories as $category): ?>

                        <label class="filter-option">

                            <input type="checkbox"
                                   name="category[]"
                                   value="<?= esc($category['slug']) ?>"
                                   class="category-checkbox"
                                <?= in_array(
                                    $category['slug'],
                                    $filters['category']
                                ) ? 'checked' : '' ?>>

                            <span><?= esc($category['name']) ?></span>

                        </label>

                    <?php endforeach; ?>

                </div>


                <!-- SIZE -->
                <div class="filter-group">

                    <h3>Ukuran</h3>

                    <div class="size-options">

                        <?php
                        $sizes = ['XS', 'S', 'M', 'L', 'XL'];
                        ?>

                        <?php foreach ($sizes as $size): ?>

                            <label class="size-option">

                                <input type="radio"
                                       name="size"
                                       value="<?= $size ?>"
                                       <?= $filters['size'] === $size ? 'checked' : '' ?>>

                                <span><?= $size ?></span>

                            </label>

                        <?php endforeach; ?>

                    </div>

                </div>


                <!-- CONDITION -->
                <div class="filter-group">

                    <h3>Grade Kondisi</h3>

                    <?php
                    $grades = [
                        'Like New',
                        'Good',
                        'Defect Minor'
                    ];
                    ?>

                    <?php foreach ($grades as $grade): ?>

                        <label class="filter-option">

                            <input type="checkbox"
                                   name="grade[]"
                                   value="<?= esc($grade) ?>"
                                   <?= in_array(
                                       $grade,
                                       $filters['grade']
                                   ) ? 'checked' : '' ?>>

                            <span><?= esc($grade) ?></span>

                        </label>

                    <?php endforeach; ?>

                </div>


                <!-- SORTING -->
                <input type="hidden"
                       name="sort"
                       value="<?= esc($filters['sort'] ?: 'newest') ?>"
                       id="mobileSortValue">


                <button type="submit" class="apply-filter">
                    Terapkan
                </button>

            </form>

        </aside>



        <!-- PRODUCT CONTENT -->
        <section class="catalog-content">


            <!-- TITLE AND SORT -->
            <div class="catalog-heading">

                <div class="catalog-title">

                    <h1>Semua Koleksi</h1>

                    <span><?= $total ?> item</span>

                </div>


                <div class="sort-wrapper">

                    <label for="sortProducts">
                        Urutkan:
                    </label>

                    <select id="sortProducts"
                            class="sort-select">

                        <option value="newest"
                            <?= $filters['sort'] === 'newest' || empty($filters['sort']) ? 'selected' : '' ?>>
                            Terbaru
                        </option>

                        <option value="price_low"
                            <?= $filters['sort'] === 'price_low' ? 'selected' : '' ?>>
                            Harga Terendah
                        </option>

                        <option value="price_high"
                            <?= $filters['sort'] === 'price_high' ? 'selected' : '' ?>>
                            Harga Tertinggi
                        </option>

                        <option value="name"
                            <?= $filters['sort'] === 'name' ? 'selected' : '' ?>>
                            Nama Produk
                        </option>

                    </select>

                </div>

            </div>



            <!-- PRODUCT GRID -->
            <div class="catalog-product-grid">

                <?php if (!empty($products)): ?>

                    <?php foreach ($products as $product): ?>

                        <article class="catalog-product-card">

                            <div class="catalog-product-image">

                                <img src="<?= esc($product['image']) ?>"
                                     alt="<?= esc($product['name']) ?>"
                                     loading="lazy">


                                <!-- CONDITION BADGE -->
                                <span class="condition-badge
                                    <?= $product['condition_grade'] === 'Like New' ? 'grade-like-new' : '' ?>
                                    <?= $product['condition_grade'] === 'Good' ? 'grade-good' : '' ?>
                                    <?= $product['condition_grade'] === 'Defect Minor' ? 'grade-defect' : '' ?>">

                                    <?= esc($product['condition_grade']) ?>

                                </span>


                                <!-- WISHLIST -->
                                <button type="button"
                                        class="catalog-wishlist"
                                        aria-label="Tambah wishlist"
                                        aria-pressed="false">

                                    ♡

                                </button>


                                <!-- SOLD -->
                                <?php if (!empty($product['is_sold'])): ?>

                                    <div class="sold-overlay">

                                        <span>TERJUAL</span>

                                    </div>

                                <?php endif; ?>

                            </div>


                            <div class="catalog-product-info">

                                <h3>
                                    <?= esc($product['name']) ?>
                                </h3>

                                <p>
                                    Ukuran <?= esc($product['size']) ?>
                                    ·
                                    <?= esc($product['brand']) ?>
                                </p>

                                <strong>
                                    Rp <?= number_format(
                                        (float) $product['price'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </strong>

                            </div>

                        </article>

                    <?php endforeach; ?>


                <?php else: ?>

                    <div class="catalog-empty">

                        <span>✳</span>

                        <h2>Produk tidak ditemukan</h2>

                        <p>
                            Coba ubah kategori, ukuran,
                            atau grade kondisi yang kamu pilih.
                        </p>

                        <a href="<?= base_url('/koleksi') ?>">
                            Reset Filter
                        </a>

                    </div>

                <?php endif; ?>

            </div>



            <!-- PAGINATION -->
            <?php if ($totalPages > 1): ?>

                <div class="catalog-pagination">

                    <?php
                    $previousPage = max(1, $page - 1);
                    $nextPage = min($totalPages, $page + 1);
                    ?>

                    <?php
                    $previousQuery = $filters;
                    $previousQuery['page'] = $previousPage;

                    $nextQuery = $filters;
                    $nextQuery['page'] = $nextPage;
                    ?>


                    <a href="<?= base_url('/koleksi') . '?' . http_build_query($previousQuery) ?>"
                       class="page-link-custom <?= $page <= 1 ? 'disabled' : '' ?>">

                        Sebelumnya

                    </a>


                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                        <?php
                        $pageQuery = $filters;
                        $pageQuery['page'] = $i;
                        ?>

                        <a href="<?= base_url('/koleksi') . '?' . http_build_query($pageQuery) ?>"
                           class="page-number <?= $page === $i ? 'active' : '' ?>">

                            <?= $i ?>

                        </a>

                    <?php endfor; ?>


                    <a href="<?= base_url('/koleksi') . '?' . http_build_query($nextQuery) ?>"
                       class="page-link-custom <?= $page >= $totalPages ? 'disabled' : '' ?>">

                        Berikutnya

                    </a>

                </div>

            <?php endif; ?>

        </section>

    </div>

</main>



<!-- FOOTER -->
<footer class="catalog-footer">

    <div class="catalog-footer-inner">

        <a href="<?= base_url('/') ?>" class="brand-logo footer-logo">
            reloka<span>.</span>
        </a>


        <div class="catalog-footer-links">

            <a href="<?= base_url('/#tentang') ?>">Tentang</a>

            <a href="#">Bantuan</a>

            <a href="#">Kebijakan Retur</a>

            <a href="#">Kontak</a>

        </div>


        <span class="copyright">
            © <?= date('Y') ?> Reloka. All rights reserved.
        </span>

    </div>

</footer>


<?= $this->endSection() ?>