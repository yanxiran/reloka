<?php
if (! function_exists('wished_slugs')) {
    function wished_slugs(): array
    {
        static $slugs = null;

        if ($slugs === null) {
            $slugs = [];

            if ($u = session()->get('user')) {
                $rows  = (new \App\Models\WishlistModel())->where('user_id', $u['id'])->findAll();
                $slugs = array_column($rows, 'slug');
            }
        }

        return $slugs;
    }
}

$wished = in_array($p['slug'], wished_slugs(), true);
?>
<article class="pcard <?= $p['sold'] ? 'is-sold' : '' ?>">
    <div class="pcard-media">
        <a href="<?= site_url('produk/' . $p['slug']) ?>">
            <img src="<?= base_url($p['image']) ?>" alt="<?= esc($p['name']) ?>" loading="lazy">
        </a>
        <span class="pill pill-badge"><?= grade_label($p['grade']) ?></span>
        <button
            type="button"
            class="heart <?= $wished ? 'on' : '' ?>"
            data-slug="<?= esc($p['slug']) ?>"
            aria-label="Simpan ke wishlist"
        ><?= icon('heart', 18) ?></button>
        <?php if ($p['sold']): ?><span class="pill sold-pill">TERJUAL</span><?php endif; ?>
    </div>
    <a href="<?= site_url('produk/' . $p['slug']) ?>" class="pcard-body">
        <h3><?= esc($p['name']) ?></h3>
        <p class="meta">Ukuran <?= esc($p['size']) ?> · <?= esc($p['brand']) ?></p>
        <p class="price"><?= rupiah($p['price']) ?></p>
    </a>
</article>