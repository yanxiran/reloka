<?= $this->extend('layouts/member') ?>

<?= $this->section('content') ?>
<?php
// Ambil data terbaru dari database (termasuk foto profil)
$userId = $user['id'] ?? (current_user()['id'] ?? null);

if ($userId) {
    $row = db_connect()->table('users')->where('id', $userId)->get()->getRowArray();

    if ($row) {
        $user = array_merge($user ?? [], $row);
    }
}

$foto = $user['avatar'] ?? '';

// Informasi tanggal bergabung
$createdAt = $user['created_at'] ?? date('Y-m-d H:i:s');
$ts        = strtotime($createdAt) ?: time();
$since     = mb_strtoupper(idn_month((int) date('n', $ts)) . ' ' . date('Y', $ts));

// Informasi kontak
$email = $user['email'] ?? '';

if (empty($email) && ($user['type'] ?? '') === 'email') {
    $email = $user['identifier'] ?? '';
}

$contact = implode(' · ', array_filter([$email, fmt_phone($user['phone'] ?? '')]));

// Statistik
$stats = array_merge([
    'orders'     => 0,
    'processing' => 0,
    'wishlist'   => 0,
    'addresses'  => 0,
], $stats ?? []);

// Pesanan terbaru
$latestItems = $latest['items'] ?? [];

if (is_string($latestItems)) {
    $decoded     = json_decode($latestItems, true);
    $latestItems = is_array($decoded) ? $decoded : [];
}

$latestItem = $latestItems[0] ?? ['name' => '-', 'grade' => 'like_new', 'size' => '-', 'image' => ''];

$latestStatus = ! empty($latest) ? order_status($latest['status'] ?? '') : null;

$address = $address ?? null;
?>

<main class="mb-main">

    <p class="eyebrow green">AKUN SAYA</p>
    <h1 class="serif mb-h1">Halo, <?= esc(explode(' ', trim($user['name'] ?? 'Member'))[0]) ?>.</h1>
    <p class="mb-sub">Kelola pesanan dan informasi akunmu dalam satu tempat.</p>

    <div class="ac-grid">

        <?= view('partials/account_side', ['user' => $user, 'active' => 'ringkasan']) ?>

        <div class="ac-main">

            <?php if ($message = session()->getFlashdata('ok')): ?>
                <div class="notice ok"><?= icon('check', 16) ?> <?= esc($message) ?></div>
            <?php endif; ?>

            <?php if ($message = session()->getFlashdata('bad')): ?>
                <div class="notice bad"><?= icon('warn', 16) ?> <?= esc($message) ?></div>
            <?php endif; ?>

            <!-- BANNER PROFIL -->
            <section class="pf-banner">

                <form class="pf-av-form" method="post" action="<?= site_url('akun/avatar') ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <?php if ($foto): ?>
                        <img src="<?= esc(base_url($foto), 'attr') ?>" alt="Foto profil"
                             style="width:78px;height:78px;border-radius:50%;object-fit:cover;">
                    <?php else: ?>
                        <?= avatar($user, 'xl') ?>
                    <?php endif; ?>

                    <label class="av-edit" title="Ganti foto profil">
                        <?= icon('pen', 14) ?>
                        <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" hidden
                               onchange="this.form.submit()">
                    </label>

                </form>

                <div class="pf-info">
                    <p class="eyebrow gold">MEMBER SEJAK <?= esc($since) ?></p>
                    <h2 class="serif"><?= esc($user['name'] ?? 'Member Reloka') ?></h2>
                    <p><?= esc($contact ?: 'Lengkapi informasi kontakmu') ?></p>
                </div>

                <a href="<?= site_url('akun/profil') ?>" class="btn btn-ghost btn-edit">Edit profil</a>

            </section>

            <!-- STATISTIK AKUN -->
            <section class="st-grid">
                <?php foreach ([
                    ['box', 'orders', 'Total pesanan'],
                    ['truck', 'processing', 'Sedang diproses'],
                    ['heart', 'wishlist', 'Wishlist'],
                    ['pin', 'addresses', 'Alamat tersimpan'],
                ] as [$ikon, $key, $label]): ?>
                    <div class="st-card">
                        <span class="mint-ic"><?= icon($ikon, 22) ?></span>
                        <strong><?= number_format((int) $stats[$key], 0, ',', '.') ?></strong>
                        <span><?= $label ?></span>
                    </div>
                <?php endforeach; ?>
            </section>

            <!-- PESANAN TERBARU -->
            <section class="rc-card">

                <div class="rc-head">
                    <div>
                        <h3 class="serif">Pesanan terbaru</h3>
                        <p>Pantau status dan riwayat belanjamu.</p>
                    </div>
                    <a href="<?= site_url('pesanan') ?>">Lihat semua <?= icon('chev-right', 18) ?></a>
                </div>

                <?php if (! empty($latest)): ?>

                    <?php
                    $itemImage = $latestItem['image'] ?? '';
                    $imagePath = $itemImage ? base_url(ltrim($itemImage, '/')) : '';
                    $itemName  = $latestItem['name'] ?? '-';
                    $itemGrade = $latestItem['grade'] ?? 'like_new';
                    $itemSize  = $latestItem['size'] ?? '-';
                    $itemCount = count($latestItems);
                    $orderDate = ! empty($latest['created_at']) ? idn_date($latest['created_at']) : '-';
                    ?>

                    <div class="rc-box">

                        <div class="rc-box-h">
                            <b>#<?= esc($latest['order_no'] ?? '-') ?></b>
                            <span><?= esc($orderDate) ?></span>
                            <?php if ($latestStatus): ?>
                                <span class="st lg <?= esc($latestStatus['cls'] ?? '') ?>">
                                    <?= esc($latestStatus['short'] ?? 'Diproses') ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="rc-box-b">

                            <?php if ($imagePath): ?>
                                <img src="<?= esc($imagePath) ?>" alt="<?= esc($itemName) ?>" loading="lazy"
                                     onerror="this.style.display='none'">
                            <?php else: ?>
                                <div class="rc-product-placeholder"><?= icon('image', 24) ?></div>
                            <?php endif; ?>

                            <div class="rc-i">
                                <h4 class="serif"><?= esc($itemName) ?></h4>
                                <p><?= $itemCount ?> barang · <?= esc(grade_text($itemGrade)) ?> · Ukuran <?= esc($itemSize) ?></p>
                                <b><?= rp((int) ($latest['total'] ?? 0)) ?></b>
                            </div>

                            <a href="<?= site_url('pesanan/' . rawurlencode($latest['order_no'] ?? '')) ?>"
                               class="btn btn-outline-w btn-detail">
                                Lihat detail <?= icon('arrow', 18) ?>
                            </a>

                        </div>

                    </div>

                <?php else: ?>

                    <div class="rc-empty">
                        <p class="muted">Kamu belum punya pesanan.</p>
                        <a href="<?= site_url('koleksi') ?>" class="btn btn-primary">Mulai belanja</a>
                    </div>

                <?php endif; ?>

            </section>

            <!-- ALAMAT DAN KEAMANAN -->
            <section class="sm-grid">

                <div class="sm-card">
                    <div class="sm-top">
                        <span class="mint-ic"><?= icon('pin', 22) ?></span>
                        <a href="<?= site_url('akun/alamat') ?>">Kelola</a>
                    </div>

                    <h3 class="serif">Alamat utama</h3>

                    <?php if (! empty($address)): ?>
                        <p><b class="dk"><?= esc($address['label'] ?? 'Alamat') ?> · <?= esc($address['name'] ?? '') ?></b></p>
                        <p>
                            <?= esc($address['address'] ?? '') ?>,
                            <?= esc($address['city'] ?? '') ?>
                            <?= esc($address['postcode'] ?? '') ?>
                        </p>
                    <?php else: ?>
                        <p>Belum ada alamat tersimpan. Alamat dari checkout pertamamu akan tersimpan otomatis.</p>
                    <?php endif; ?>
                </div>

                <div class="sm-card">
                    <div class="sm-top">
                        <span class="mint-ic"><?= icon('lock', 22) ?></span>
                        <a href="<?= site_url('akun/pengaturan#keamanan') ?>">Atur</a>
                    </div>

                    <h3 class="serif">Keamanan akun</h3>

                    <p>
                        Kata sandi terakhir diubah
                        <?= esc(ago_text($user['password_changed_at'] ?? $createdAt)) ?>.
                        Akunmu dalam kondisi aman.
                    </p>

                    <?php if (! empty($user['email_verified_at'])): ?>
                        <p class="sm-ok"><?= icon('check', 16) ?> Email sudah terverifikasi</p>
                    <?php elseif (! empty($user['email'])): ?>
                        <p class="sm-ok warn"><?= icon('warn', 16) ?> Email belum terverifikasi</p>
                    <?php else: ?>
                        <p class="sm-ok warn"><?= icon('warn', 16) ?> Tambahkan email di pengaturan</p>
                    <?php endif; ?>
                </div>

            </section>

        </div>

    </div>

</main>

<?= $this->endSection() ?>


<?= $this->section('after') ?>

<footer class="mb-foot">
    Butuh bantuan?
    <a href="<?= esc(care_wa()) ?>" target="_blank" rel="noopener noreferrer" class="ulink">
        <b>Hubungi Reloka Care</b>
    </a>
</footer>

<?= $this->endSection() ?>