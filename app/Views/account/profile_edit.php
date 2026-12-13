<?= $this->extend('layouts/order') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/edit-profile.css') ?>">
<?php
$genders = ['perempuan' => 'Perempuan', 'laki-laki' => 'Laki-laki', 'tidak' => 'Tidak ingin menyebutkan'];
$curGender = old('gender', $user['gender'] ?? '', false);
$emailVerified = ! empty($user['email_verified_at']);
$foto = $user['avatar'] ?? '';
?>
<main class="od-page nw">
    <a href="<?= site_url('akun') ?>" class="pg-back"><?= icon('arrow-left', 18) ?> Kembali ke akun</a>
    <p class="eyebrow green">PROFIL PRIBADI</p>
    <h1 class="serif mb-h1">Edit profil</h1>
    <p class="mb-sub">Perbarui informasi dirimu agar pengalaman berbelanja di Reloka semakin personal.</p>

    <?php if ($m = session()->getFlashdata('ok')): ?><div class="notice ok" style="margin-top:28px"><?= icon('check', 16) ?> <?= esc($m) ?></div><?php endif; ?>
    <?php if ($m = session()->getFlashdata('bad')): ?><div class="notice bad" style="margin-top:28px"><?= icon('warn', 16) ?> <?= esc($m) ?></div><?php endif; ?>

    <div class="ep-grid">
        <section class="fm-card ep-card">
            <!-- FOTO PROFIL -->
            <div class="ep-photo">
                <span class="av-wrap ring">
                    <img id="avatarPreview" alt="Foto profil"
                         <?= $foto ? 'src="' . esc(base_url($foto), 'attr') . '"' : '' ?>
                         style="width:96px;height:96px;border-radius:50%;object-fit:cover;<?= $foto ? '' : 'display:none;' ?>">
                    <?php if (! $foto): ?>
                        <span id="avatarInitial"><?= avatar($user, 'xxl') ?></span>
                    <?php endif; ?>
                    <i class="dot-on"></i>
                </span>
                <div>
                    <h3 class="serif">Foto profil</h3>
                    <p class="muted">Pilih foto JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                    <div class="ep-photo-act">
                        <label class="btn btn-primary btn-md"><?= icon('pen', 16) ?> Ganti foto
                            <input type="file" id="avatarInput" name="avatar" accept="image/jpeg,image/png,image/webp" form="avatarForm" hidden>
                        </label>
                        <?php if ($foto): ?>
                            <button type="submit" form="avatarDel" class="lk lk-red">Hapus</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <hr>

            <form id="profileForm" method="post" action="<?= site_url('akun/profil') ?>" novalidate>
                <?= csrf_field() ?>
                <h3 class="serif ep-h">Informasi dasar</h3>
                <p class="muted" style="margin-bottom:26px">Informasi ini membantu kami mengenalmu lebih baik.</p>

                <div class="two">
                    <div class="field <?= err('name') ? 'has-err' : '' ?>">
                        <label>Nama lengkap</label>
                        <input class="input" name="name" value="<?= oldv('name', $user['name']) ?>">
                        <?php if (err('name')): ?><p class="errmsg"><?= icon('warn', 14) ?> <?= esc(err('name')) ?></p><?php endif; ?>
                    </div>
                </div>

                <div class="two">
                    <div class="field <?= err('email') ? 'has-err' : '' ?>">
                        <label>Email</label>
                        <div class="with-ic">
                            <input class="input" type="email" name="email" value="<?= oldv('email', $user['email'] ?? '') ?>" placeholder="nama@email.com">
                            <?php if ($emailVerified): ?><?= icon('check', 18) ?><?php endif; ?>
                        </div>
                        <?php if (err('email')): ?><p class="errmsg"><?= icon('warn', 14) ?> <?= esc(err('email')) ?></p>
                        <?php elseif ($emailVerified): ?><p class="hint ok-t">Email terverifikasi</p>
                        <?php elseif (! empty($user['email'])): ?><p class="hint warn-t">Email belum terverifikasi</p><?php endif; ?>
                    </div>
                    <div class="field <?= err('phone') ? 'has-err' : '' ?>">
                        <label>Nomor WhatsApp</label>
                        <input class="input" name="phone" value="<?= oldv('phone', fmt_phone($user['phone'] ?? '')) ?>" placeholder="08xx xxxx xxxx" inputmode="numeric">
                        <?php if (err('phone')): ?><p class="errmsg"><?= icon('warn', 14) ?> <?= esc(err('phone')) ?></p><?php endif; ?>
                    </div>
                </div>

                <div class="two">
                    <div class="field <?= err('birthdate') ? 'has-err' : '' ?>">
                        <label>Tanggal lahir</label>
                        <input class="input" type="date" name="birthdate" max="<?= date('Y-m-d') ?>" value="<?= oldv('birthdate', $user['birthdate'] ?? '') ?>">
                        <?php if (err('birthdate')): ?><p class="errmsg"><?= icon('warn', 14) ?> <?= esc(err('birthdate')) ?></p><?php endif; ?>
                    </div>
                    <div class="field">
                        <label>Kota domisili</label>
                        <input class="input" name="city" value="<?= oldv('city', $user['city'] ?? '') ?>" placeholder="Contoh: Jakarta Pusat">
                    </div>
                </div>

                <div class="field">
                    <label>Gender</label>
                    <div class="pillr-row">
                        <?php foreach ($genders as $k => $v): ?>
                            <label class="pillr"><input type="radio" name="gender" value="<?= $k ?>" <?= $curGender === $k ? 'checked' : '' ?>><span><?= $v ?></span></label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="field <?= err('bio') ? 'has-err' : '' ?>">
                    <label>Tentang kamu</label>
                    <input class="input" name="bio" id="bioInput" maxlength="120" data-count="bioCount" value="<?= oldv('bio', $user['bio'] ?? '') ?>" placeholder="Ceritakan gaya berpakaianmu singkat saja">
                    <div class="bio-meta"><span>Opsional, tampil di profilmu.</span><span id="bioCount">0/120</span></div>
                    <?php if (err('bio')): ?><p class="errmsg"><?= icon('warn', 14) ?> <?= esc(err('bio')) ?></p><?php endif; ?>
                </div>

                <div class="ea-act">
                    <a href="<?= site_url('akun') ?>" class="btn btn-outline-w btn-md">Batal</a>
                    <button type="submit" class="btn btn-primary btn-md"><?= icon('pen', 16) ?> Simpan profil</button>
                </div>
            </form>
        </section>

        <aside class="ep-side">
            <div class="cp-card">
                <p class="eyebrow gold sm">KELENGKAPAN PROFIL</p>
                <div class="cp-top"><strong class="serif"><?= $pct ?>%</strong><?= icon('user', 28) ?></div>
                <div class="cp-bar"><i style="width:<?= $pct ?>%"></i></div>
                <p><?= esc($hint) ?></p>
            </div>
            <div class="pub-card">
                <h3 class="serif">Yang terlihat publik</h3>
                <ul>
                    <li><?= icon('check', 16) ?> Nama depan dan username</li>
                    <li><?= icon('check', 16) ?> Foto dan deskripsi profil</li>
                    <li class="lk-i"><?= icon('lock', 16) ?> Email dan WhatsApp tetap privat</li>
                </ul>
            </div>
            <div class="sand-card">
                <b>Catatan privasi</b>
                <p>Data pribadi hanya digunakan untuk meningkatkan pengalamanmu dan memproses transaksi.</p>
            </div>
        </aside>
    </div>

    <!-- FORM FOTO (di luar form utama agar tidak bersarang) -->
    <form id="avatarForm" method="post" action="<?= site_url('akun/avatar') ?>" enctype="multipart/form-data"><?= csrf_field() ?></form>
    <form id="avatarDel" method="post" action="<?= site_url('akun/avatar/hapus') ?>"><?= csrf_field() ?></form>
</main>

<script>
document.getElementById('avatarInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;

    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran foto maksimal 2 MB.');
        this.value = '';
        return;
    }

    // tampilkan pratinjau, lalu langsung unggah
    const img = document.getElementById('avatarPreview');
    img.src = URL.createObjectURL(file);
    img.style.display = 'inline-block';
    document.getElementById('avatarInitial')?.remove();
    document.getElementById('avatarForm').submit();
});
</script>
<?= $this->endSection() ?>