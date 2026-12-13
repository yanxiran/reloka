<?= $this->extend('layouts/member') ?>

<?= $this->section('content') ?>
<?php
$adLabels   = ['Rumah', 'Kantor', 'Apartemen'];
$reopenNew  = (bool) session()->getFlashdata('open_modal');
$reopenEdit = (int) session()->getFlashdata('open_edit');
$adMode     = $reopenEdit ? 'edit' : ($reopenNew ? 'new' : '');
$editPrimary = false;
foreach ($list as $row) {
    if ((int) $row['id'] === $reopenEdit) { $editPrimary = (bool) $row['is_primary']; }
}
$adAction = $adMode === 'edit' ? site_url('akun/alamat/' . $reopenEdit . '/ubah') : site_url('akun/alamat');
?>

<section class="pg-head">
    <div class="mb-c nw">
        <a href="<?= site_url('akun') ?>" class="pg-back"><?= icon('arrow-left', 18) ?> Kembali ke akun</a>
        <p class="eyebrow green">PENGIRIMAN</p>
        <h1 class="serif">Daftar alamat</h1>
        <p class="mb-sub">Simpan alamat yang sering digunakan agar proses checkout berikutnya lebih cepat.</p>
        <a href="<?= site_url('akun/alamat/tambah') ?>" class="btn btn-primary btn-add-ad" data-ad-open="new"><?= icon('plus', 18) ?> Tambah alamat</a>
    </div>
</section>

<section class="pg-body">
    <div class="mb-c nw">
        <?php if ($m = session()->getFlashdata('ok')): ?><div class="notice ok"><?= icon('check', 16) ?> <?= esc($m) ?></div><?php endif; ?>

        <div class="ad-bar">
            <b><?= count($list) ?> alamat tersimpan</b>
            <span>Alamat utama otomatis dipilih saat checkout</span>
        </div>

        <?php if (! $list): ?>
            <div class="wl-empty">
                <p class="serif">Belum ada alamat tersimpan.</p>
                <p class="muted">Tambahkan alamat agar checkout berikutnya lebih cepat.</p>
            </div>
        <?php endif; ?>

        <?php foreach ($list as $a): ?>
            <article class="ad-item <?= $a['is_primary'] ? 'primary' : '' ?>">
                <span class="ad-ic"><?= icon(addr_icon($a['label']), 24) ?></span>
                <div class="ad-i-body">
                    <h3 class="serif"><?= esc($a['label']) ?> <?php if ($a['is_primary']): ?><span class="ad-badge">ALAMAT UTAMA</span><?php endif; ?></h3>
                    <p class="nm"><?= esc($a['name']) ?></p>
                    <p class="ph"><?= esc(fmt_phone($a['phone'])) ?></p>
                    <p class="ad-text"><?= esc(addr_full($a)) ?></p>
                </div>
                <div class="ad-side">
                    <a href="<?= site_url('akun/alamat/' . $a['id'] . '/ubah') ?>" class="btn btn-outline-w btn-edit-sm"
                       data-ad-open="edit"
                       data-action="<?= site_url('akun/alamat/' . $a['id'] . '/ubah') ?>"
                       data-label="<?= esc($a['label']) ?>"
                       data-name="<?= esc($a['name']) ?>"
                       data-phone="<?= esc($a['phone']) ?>"
                       data-address="<?= esc(addr_full($a)) ?>"
                       data-primary="<?= $a['is_primary'] ? '1' : '0' ?>"><?= icon('pen', 16) ?> Edit</a>
                    <?php if (! $a['is_primary']): ?>
                        <form method="post" action="<?= site_url('akun/alamat/utama/' . $a['id']) ?>"><?= csrf_field() ?>
                            <button type="submit" class="lk lk-green">Jadikan utama</button></form>
                        <form method="post" action="<?= site_url('akun/alamat/hapus/' . $a['id']) ?>" onsubmit="return confirm('Hapus alamat ini?')"><?= csrf_field() ?>
                            <button type="submit" class="lk lk-red">Hapus</button></form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>

        <div class="care">
            <span class="white-ic big"><?= icon('lock', 22) ?></span>
            <div>
                <h4 class="serif">Privasi alamatmu terjaga</h4>
                <p>Informasi alamat hanya digunakan untuk keperluan pengiriman dan tidak akan dibagikan di luar proses pemenuhan pesanan.</p>
            </div>
        </div>

        <!-- MODAL TAMBAH / EDIT ALAMAT -->
        <div class="ad-modal" id="adModal" role="dialog" aria-modal="true" aria-labelledby="adModalTitle"
             data-mode="<?= esc($adMode) ?>" <?= $adMode ? '' : 'hidden' ?>>
            <div class="ad-modal-card">
                <button type="button" class="ad-modal-x" data-ad-close aria-label="Tutup"><?= icon('x', 16) ?></button>

                <p class="eyebrow green" id="adModalEyebrow"><?= $adMode === 'edit' ? 'EDIT ALAMAT' : 'ALAMAT BARU' ?></p>
                <h2 class="serif" id="adModalTitle"><?= $adMode === 'edit' ? 'Ubah alamat' : 'Tambah alamat' ?></h2>

                <form method="post" id="adForm" action="<?= $adAction ?>" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="modal" value="1">

                    <div class="field <?= err('label') ? 'has-err' : '' ?>">
                        <label>Label alamat</label>
                        <div class="pillr-row">
                            <?php foreach ($adLabels as $l): ?>
                                <label class="pillr"><input type="radio" name="label" value="<?= $l ?>" <?= old('label', 'Rumah', false) === $l ? 'checked' : '' ?>><span><?= $l ?></span></label>
                            <?php endforeach; ?>
                        </div>
                        <?php if (err('label')): ?><p class="errmsg"><?= icon('warn', 14) ?> <?= esc(err('label')) ?></p><?php endif; ?>
                    </div>

                    <div class="field <?= err('nama') ? 'has-err' : '' ?>">
                        <label for="adNama">Nama penerima</label>
                        <input class="input" id="adNama" name="nama" placeholder="Nama lengkap penerima" value="<?= oldv('nama') ?>" autocomplete="name">
                        <?php if (err('nama')): ?><p class="errmsg"><?= icon('warn', 14) ?> <?= esc(err('nama')) ?></p><?php endif; ?>
                    </div>

                    <div class="field <?= err('phone') ? 'has-err' : '' ?>">
                        <label for="adPhone">Nomor WhatsApp</label>
                        <input class="input" id="adPhone" name="phone" placeholder="Contoh: 081234567890" value="<?= oldv('phone') ?>" inputmode="numeric" autocomplete="tel">
                        <?php if (err('phone')): ?><p class="errmsg"><?= icon('warn', 14) ?> <?= esc(err('phone')) ?></p><?php endif; ?>
                    </div>

                    <div class="field <?= err('alamat') ? 'has-err' : '' ?>">
                        <label for="adAlamat">Alamat lengkap</label>
                        <textarea class="input" id="adAlamat" name="alamat" rows="2" placeholder="Nama jalan, nomor rumah, RT/RW, kecamatan, kota, kode pos"><?= oldv('alamat') ?></textarea>
                        <?php if (err('alamat')): ?><p class="errmsg"><?= icon('warn', 14) ?> <?= esc(err('alamat')) ?></p><?php endif; ?>
                    </div>

                    <label class="ad-pri" id="adPriWrap" <?= ($adMode === 'edit' && ! $editPrimary) ? '' : 'hidden' ?>>
                        <input type="checkbox" name="primary" value="1" id="adPrimary" <?= old('primary') ? 'checked' : '' ?>>
                        <span>Jadikan alamat utama</span>
                    </label>

                    <div class="ad-form-act">
                        <button type="button" class="btn btn-outline-w btn-md" data-ad-close>Batal</button>
                        <button type="submit" class="btn btn-primary btn-md" id="adSubmit"><?= $adMode === 'edit' ? 'Simpan perubahan' : 'Simpan alamat' ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('after') ?>
<script>
(function () {
  var modal = document.getElementById('adModal');
  if (!modal) return;
  var form    = document.getElementById('adForm');
  var eyebrow = document.getElementById('adModalEyebrow');
  var title   = document.getElementById('adModalTitle');
  var submit  = document.getElementById('adSubmit');
  var priWrap = document.getElementById('adPriWrap');
  var priBox  = document.getElementById('adPrimary');
  var nama    = document.getElementById('adNama');
  var phone   = document.getElementById('adPhone');
  var alamat  = document.getElementById('adAlamat');
  var newAction = <?= json_encode(site_url('akun/alamat')) ?>;
  var lastFocus = null;

  function setLabel(v) {
    var r = form.querySelector('input[name="label"][value="' + v + '"]');
    (r || form.querySelector('input[name="label"]')).checked = true;
  }
  function clearErrors() {
    form.querySelectorAll('.has-err').forEach(function (f) { f.classList.remove('has-err'); });
    form.querySelectorAll('.errmsg').forEach(function (e) { e.remove(); });
  }
  function grow() { alamat.style.height = 'auto'; alamat.style.height = Math.max(alamat.scrollHeight, 40) + 'px'; }

  function show() {
    lastFocus = document.activeElement;
    modal.hidden = false;
    document.documentElement.classList.add('ad-lock');
    requestAnimationFrame(function () { modal.classList.add('on'); grow(); });
    setTimeout(function () { nama.focus(); }, 60);
  }
  function hide() {
    modal.classList.remove('on');
    document.documentElement.classList.remove('ad-lock');
    setTimeout(function () { modal.hidden = true; }, 180);
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  }

  function openNew() {
    clearErrors(); form.reset();
    form.action = newAction;
    eyebrow.textContent = 'ALAMAT BARU';
    title.textContent   = 'Tambah alamat';
    submit.textContent  = 'Simpan alamat';
    priWrap.hidden = true; priBox.checked = false;
    setLabel('Rumah');
    show();
  }
  function openEdit(a) {
    clearErrors(); form.reset();
    form.action = a.dataset.action;
    eyebrow.textContent = 'EDIT ALAMAT';
    title.textContent   = 'Ubah alamat';
    submit.textContent  = 'Simpan perubahan';
    setLabel(a.dataset.label);
    nama.value   = a.dataset.name || '';
    phone.value  = a.dataset.phone || '';
    alamat.value = a.dataset.address || '';
    priBox.checked = false;
    priWrap.hidden = a.dataset.primary === '1';
    show();
  }

  document.querySelectorAll('[data-ad-open]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      e.preventDefault();
      a.dataset.adOpen === 'edit' ? openEdit(a) : openNew();
    });
  });
  modal.querySelectorAll('[data-ad-close]').forEach(function (b) { b.addEventListener('click', hide); });
  modal.addEventListener('mousedown', function (e) { if (e.target === modal) hide(); });
  document.addEventListener('keydown', function (e) {
    if (modal.hidden) return;
    if (e.key === 'Escape') { hide(); return; }
    if (e.key === 'Tab') {                       /* fokus tetap di dalam modal */
      var f = modal.querySelectorAll('button, input:not([type=hidden]), textarea, [href]');
      f = Array.prototype.filter.call(f, function (x) { return !x.disabled && x.offsetParent !== null; });
      if (!f.length) return;
      var first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });
  alamat.addEventListener('input', grow);

  /* buka kembali (dengan pesan error) setelah validasi server gagal */
  if (modal.dataset.mode) {
    modal.hidden = false;
    document.documentElement.classList.add('ad-lock');
    requestAnimationFrame(function () { modal.classList.add('on'); grow(); });
  }
})();
</script>
<?= $this->endSection() ?>