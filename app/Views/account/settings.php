<?= $this->extend('layouts/order') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/settings.css?v=1') ?>">
<?php
$tabs = [
    'profil'     => ['Profil', 'Data pribadi', 'user'],
    'keamanan'   => ['Keamanan', 'Kata sandi & akses', 'shield'],
    'notifikasi' => ['Notifikasi', 'Pesanan & promo', 'bell'],
    'privasi'    => ['Privasi', 'Data & akun', 'lock'],
];
$av    = (string) ($user['avatar'] ?? '');
$avUrl = $av === '' ? '' : base_url(str_starts_with($av, 'uploads/') ? $av : 'uploads/avatars/' . $av);
?>
<main class="od-page nw st-page">
    <a href="<?= site_url('akun') ?>" class="pg-back"><?= icon('arrow-left', 18) ?> Kembali ke akun</a>
    <p class="eyebrow green">PREFERENSI PERSONAL</p>
    <h1 class="serif mb-h1">Pengaturan akun</h1>
    <p class="mb-sub">Atur informasi profil, keamanan, dan cara Reloka menghubungimu.</p>

    <div class="set-grid">
        <nav class="set-nav">
            <?php foreach ($tabs as $k => [$t, $sub, $ic]): ?>
                <a href="<?= site_url('akun/pengaturan?tab=' . $k) ?>" class="<?= $tab === $k ? 'active' : '' ?>">
                    <?= icon($ic, 22) ?>
                    <span><b><?= $t ?></b><small><?= $sub ?></small></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div>
            <?php if ($m = session()->getFlashdata('ok')): ?><div class="notice ok"><?= icon('check', 16) ?> <?= esc($m) ?></div><?php endif; ?>

            <?php if ($tab === 'profil'): ?>
                <section class="set-card">
                    <div class="set-photo">
                        <span class="av-wrap">
                            <?php if ($avUrl): ?>
                                <img class="av lg" src="<?= esc($avUrl, 'attr') ?>" alt="Foto profil">
                            <?php else: ?>
                                <?= avatar($user, 'lg') ?>
                            <?php endif; ?>
                            <i class="dot-on"></i>
                        </span>
                    <div><h3 class="serif">Foto profil</h3><p class="muted">JPG atau PNG, maksimal 2 MB.</p></div>
                        <span class="ro-badge"><?= icon('lock', 16) ?> HANYA DAPAT DILIHAT</span>
                    </div>
                    <hr>
                    <label class="fl">Nama lengkap</label>
                    <div class="ro"><span><?= esc($user['name']) ?></span></div>

                    <label class="fl">Email</label>
                    <div class="ro">
                        <span><?= esc($user['email'] ?: '—') ?></span>
                        <?php if (! empty($user['email_verified_at'])): ?><em class="ver"><?= icon('check', 16) ?> Terverifikasi</em><?php endif; ?>
                    </div>

                    <label class="fl">Nomor WhatsApp</label>
                    <div class="ro"><span><?= esc($user['phone'] ? fmt_phone($user['phone']) : '—') ?></span></div>

                    <div class="ro-note">
                        <?= icon('lock', 20) ?>
                        <span>Informasi profil tidak dapat diubah dari halaman Pengaturan Akun.</span>
                        <a href="<?= site_url('akun/profil') ?>" class="ulink">Edit profil</a>
                    </div>
                </section>

            <?php elseif ($tab === 'keamanan'): ?>
                <section class="set-card">
                    <h3 class="serif">Kata sandi</h3>
                    <p class="muted" style="margin:6px 0 26px">Terakhir diubah <?= ago_text($user['password_changed_at'] ?? $user['created_at']) ?>.</p>
                    <form method="post" action="<?= site_url('akun/sandi') ?>" novalidate>
                        <?= csrf_field() ?>
                        <div class="field <?= err('current') ? 'has-err' : '' ?>">
                            <label>Kata sandi saat ini</label>
                            <input class="input" type="password" name="current" autocomplete="current-password">
                            <?php if (err('current')): ?><p class="errmsg"><?= icon('warn', 14) ?> <?= esc(err('current')) ?></p><?php endif; ?>
                        </div>
                        <div class="two">
                            <div class="field <?= err('password') ? 'has-err' : '' ?>">
                                <label>Kata sandi baru</label>
                                <input class="input" type="password" name="password" placeholder="Minimal 6 karakter" autocomplete="new-password">
                                <?php if (err('password')): ?><p class="errmsg"><?= icon('warn', 14) ?> <?= esc(err('password')) ?></p><?php endif; ?>
                            </div>
                            <div class="field <?= err('confirm') ? 'has-err' : '' ?>">
                                <label>Ulangi kata sandi baru</label>
                                <input class="input" type="password" name="confirm" autocomplete="new-password">
                                <?php if (err('confirm')): ?><p class="errmsg"><?= icon('warn', 14) ?> <?= esc(err('confirm')) ?></p><?php endif; ?>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-md">Ubah kata sandi</button>
                    </form>
                </section>

            <?php elseif ($tab === 'notifikasi'): ?>
                <section class="set-card">
                    <h3 class="serif">Notifikasi</h3>
                    <p class="muted" style="margin:6px 0 10px">Pilih kabar apa yang ingin kamu terima dari Reloka.</p>
                    <form method="post" action="<?= site_url('akun/notifikasi') ?>">
                        <?= csrf_field() ?>
                        <label class="sw"><span><b>Update pesanan</b><small>Status pembayaran, pengemasan, dan pengiriman lewat email.</small></span>
                            <input type="checkbox" name="notif_order" value="1" <?= $user['notif_order'] ? 'checked' : '' ?>><i></i></label>
                        <label class="sw"><span><b>Info drop &amp; promo</b><small>Akses awal koleksi mingguan dan promo pilihan lewat email.</small></span>
                            <input type="checkbox" name="notif_promo" value="1" <?= $user['notif_promo'] ? 'checked' : '' ?>><i></i></label>
                        <label class="sw"><span><b>Pesan WhatsApp</b><small>Kabar penting soal pesananmu ke nomor WhatsApp terdaftar.</small></span>
                            <input type="checkbox" name="notif_wa" value="1" <?= $user['notif_wa'] ? 'checked' : '' ?>><i></i></label>
                        <button type="submit" class="btn btn-primary btn-md" style="margin-top:26px">Simpan preferensi</button>
                    </form>
                </section>

            <?php else: ?>
                <section class="set-card">
                    <h3 class="serif">Privasi</h3>
                    <form method="post" action="<?= site_url('akun/privasi') ?>">
                        <?= csrf_field() ?>
                        <label class="sw"><span><b>Profil publik</b><small>Nama depan, foto, dan deskripsi bisa dilihat pengguna lain. Email dan WhatsApp tetap privat.</small></span>
                            <input type="checkbox" name="is_public" value="1" <?= $user['is_public'] ? 'checked' : '' ?>><i></i></label>
                        <button type="submit" class="btn btn-primary btn-md" style="margin-top:26px">Simpan pengaturan</button>
                    </form>
                </section>

                <section class="set-card">
                    <h3 class="serif">Data &amp; akun</h3>
                    <p class="muted" style="margin:6px 0 20px">Unduh salinan datamu (profil, alamat, wishlist, dan pesanan) dalam format JSON.</p>
                    <a href="<?= site_url('akun/data') ?>" class="btn btn-outline-w btn-md"><?= icon('download', 16) ?> Unduh data saya</a>
                </section>

                <section class="set-card danger">
                    <h3 class="serif">Hapus akun</h3>
                    <p class="muted" style="margin:6px 0 20px">Profil, alamat, dan wishlist akan dihapus permanen. Riwayat pesanan tetap disimpan sebagai catatan transaksi.</p>
                    <form method="post" action="<?= site_url('akun/hapus') ?>" onsubmit="return confirm('Yakin ingin menghapus akunmu secara permanen?')" novalidate>
                        <?= csrf_field() ?>
                        <div class="field <?= err('delete') ? 'has-err' : '' ?>">
                            <label>Masukkan kata sandi untuk konfirmasi</label>
                            <input class="input" type="password" name="password" autocomplete="current-password">
                            <?php if (err('delete')): ?><p class="errmsg"><?= icon('warn', 14) ?> <?= esc(err('delete')) ?></p><?php endif; ?>
                        </div>
                        <button type="submit" class="btn btn-danger btn-md">Hapus akun saya</button>
                    </form>
                </section>
            <?php endif; ?>
        </div>
    </div>
</main>
<?= $this->endSection() ?>