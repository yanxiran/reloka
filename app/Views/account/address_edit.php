<?= $this->extend('layouts/order') ?>

<?= $this->section('content') ?>
<?php $labels = ['Rumah', 'Kantor', 'Apartemen']; ?>
<main class="ea">
    <a href="<?= site_url('akun/alamat') ?>" class="pg-back"><?= icon('arrow-left', 18) ?> Kembali ke daftar alamat</a>
    <p class="eyebrow green">PENGATURAN ALAMAT</p>
    <h1 class="serif mb-h1">Edit alamat</h1>
    <p class="mb-sub">Pastikan detail penerima dan alamat sudah benar agar paket tiba tanpa kendala.</p>

    <div class="ea-grid">
        <section class="fm-card ea-card">
            <div class="ea-head">
                <span class="mint-ic"><?= icon(addr_icon($edit['label']), 22) ?></span>
                <div>
                    <h3 class="serif">Informasi alamat</h3>
                    <p class="muted">Terakhir diperbarui pada <?= idn_date($edit['updated_at'] ?: $edit['created_at']) ?></p>
                </div>
            </div>

            <form method="post" action="<?= site_url('akun/alamat/' . $edit['id'] . '/ubah') ?>" novalidate>
                <?= csrf_field() ?>

                <div class="field">
                    <label>Label alamat</label>
                    <div class="pillr-row">
                        <?php foreach ($labels as $l): ?>
                            <label class="pillr"><input type="radio" name="label" value="<?= $l ?>" <?= old('label', $edit['label'], false) === $l ? 'checked' : '' ?>><span><?= $l ?></span></label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="two">
                    <div class="field <?= err('nama') ? 'has-err' : '' ?>">
                        <label>Nama penerima</label>
                        <input class="input" name="nama" value="<?= oldv('nama', $edit['name']) ?>">
                        <?php if (err('nama')): ?><p class="errmsg"><?= icon('warn', 14) ?> <?= esc(err('nama')) ?></p><?php endif; ?>
                    </div>
                    <div class="field <?= err('phone') ? 'has-err' : '' ?>">
                        <label>Nomor WhatsApp</label>
                        <input class="input" name="phone" value="<?= oldv('phone', fmt_phone($edit['phone'])) ?>" inputmode="numeric">
                        <?php if (err('phone')): ?><p class="errmsg"><?= icon('warn', 14) ?> <?= esc(err('phone')) ?></p><?php endif; ?>
                    </div>
                </div>

                <div class="field <?= err('alamat') ? 'has-err' : '' ?>">
                    <label>Alamat lengkap</label>
                    <textarea class="input" name="alamat" rows="2"><?= oldv('alamat', addr_full($edit)) ?></textarea>
                    <?php if (err('alamat')): ?><p class="errmsg"><?= icon('warn', 14) ?> <?= esc(err('alamat')) ?></p>
                    <?php else: ?><p class="hint">Sertakan nama jalan, nomor bangunan, RT/RW, kecamatan, kota, dan kode pos.</p><?php endif; ?>
                </div>

                <label class="pri-box">
                    <span class="check">
                        <input type="checkbox" name="primary" value="1" <?= $edit['is_primary'] ? 'checked disabled' : '' ?>>
                        <span class="box"><?= icon('check', 12) ?></span>
                    </span>
                    <span>
                        <b>Jadikan alamat utama</b>
                        <small>Alamat ini akan otomatis dipilih saat kamu melakukan checkout.</small>
                    </span>
                </label>

                <div class="ea-act">
                    <a href="<?= site_url('akun/alamat') ?>" class="btn btn-outline-w btn-md">Batal</a>
                    <button type="submit" class="btn btn-primary btn-md"><?= icon('pen', 16) ?> Simpan perubahan</button>
                </div>
            </form>
        </section>

        <aside class="ea-side">
            <div class="map-card">
                <div class="map-ph">
                    <svg viewBox="0 0 320 180" preserveAspectRatio="none" aria-hidden="true">
                        <g stroke="#b7cdc0" stroke-width="1.2" fill="none">
                            <path d="M0 40 L320 12"/><path d="M0 118 L320 150"/><path d="M52 0 L22 180"/><path d="M262 0 L292 180"/>
                        </g>
                    </svg>
                    <span class="map-pin"><span><?= icon('pin', 26) ?></span></span>
                </div>
                <div class="map-body">
                    <h3 class="serif">Titik lokasi</h3>
                    <p>Pin membantu kurir menemukan alamatmu dengan lebih akurat.</p>
                    <button type="button" class="pin-link" onclick="alert('Fitur pin peta akan segera tersedia.')">Sesuaikan pin <?= icon('chev-right', 16) ?></button>
                </div>
            </div>
            <div class="sand-card sc-row">
                <span class="lock-ic"><?= icon('lock', 20) ?></span>
                <div><b>Data tetap aman</b><p>Perubahan alamat hanya diterapkan ke pesanan yang dibuat setelah disimpan.</p></div>
            </div>
        </aside>
    </div>
</main>
<?= $this->endSection() ?>