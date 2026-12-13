<?php
$c = account_counts();

// Ambil foto terbaru dari database, agar muncul di semua halaman akun
$foto   = $user['avatar'] ?? '';
$userId = $user['id'] ?? (current_user()['id'] ?? null);

if ($userId) {
    $row  = db_connect()->table('users')->select('avatar')->where('id', $userId)->get()->getRowArray();
    $foto = $row['avatar'] ?? '';
}

$menu = [
    'ringkasan'  => ['Ringkasan akun', 'user', 'akun', null],
    'pesanan'    => ['Pesanan saya', 'box', 'pesanan', $c['orders']],
    'wishlist'   => ['Wishlist', 'heart', 'wishlist', $c['wishlist']],
    'alamat'     => ['Daftar alamat', 'pin', 'akun/alamat', null],
    'pengaturan' => ['Pengaturan akun', 'settings', 'akun/pengaturan', null],
];
?>
<aside class="ac-side">
    <div class="ac-side-user">
        <?php if ($foto): ?>
            <img src="<?= esc(base_url($foto), 'attr') ?>" alt="Foto profil"
                 style="width:50px;height:50px;border-radius:50%;object-fit:cover;flex-shrink:0;">
        <?php else: ?>
            <?= avatar($user, 'md') ?>
        <?php endif; ?>
        <div>
            <b><?= esc($user['name']) ?></b>
            <span><?= esc(($user['email'] ?? '') ?: ($user['identifier'] ?? '')) ?></span>
        </div>
    </div>

    <nav>
        <?php foreach ($menu as $key => [$label, $ic, $url, $badge]): ?>
            <a href="<?= site_url($url) ?>" class="<?= ($active ?? '') === $key ? 'active' : '' ?>">
                <?= icon($ic, 20) ?> <?= $label ?>
                <?php if ($badge): ?><em><?= $badge ?></em><?php endif; ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <form method="post" action="<?= site_url('keluar') ?>" class="ac-logout">
        <?= csrf_field() ?>
        <button type="submit"><?= icon('login', 20) ?> Keluar</button>
    </form>
</aside>