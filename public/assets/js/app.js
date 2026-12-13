document.addEventListener('DOMContentLoaded', () => {
  const rp = n => 'Rp ' + Number(n).toLocaleString('id-ID');
  const meta = n => { const m = document.querySelector('meta[name="' + n + '"]'); return m ? m.content : ''; };

  /* tampilkan / sembunyikan kata sandi */
  document.querySelectorAll('[data-toggle-pass]').forEach(b =>
    b.addEventListener('click', () => {
      const i = b.parentElement.querySelector('input');
      i.type = i.type === 'password' ? 'text' : 'password';
    })
  );

  /* salin teks (nomor pesanan / resi) */
  document.querySelectorAll('[data-copy]').forEach(b =>
    b.addEventListener('click', () => {
      const t = b.dataset.copy;
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(t);
      } else {
        const a = document.createElement('textarea');
        a.value = t; document.body.appendChild(a); a.select();
        document.execCommand('copy'); a.remove();
      }
      b.classList.add('copied');
      setTimeout(() => b.classList.remove('copied'), 1200);
    })
  );

  /* upload foto profil otomatis terkirim */
  document.querySelectorAll('[data-autosubmit]').forEach(i =>
    i.addEventListener('change', () => i.form.submit())
  );

  /* wishlist (ikon hati) */
  const setWishBadge = n => {
    const el = document.getElementById('wishBadge');
    if (!el || typeof n !== 'number') return;
    el.textContent = n > 99 ? '99+' : n;
    el.hidden = n <= 0;
    el.classList.remove('pop');
    void el.offsetWidth; /* restart animasi */
    el.classList.add('pop');
  };

  document.querySelectorAll('.heart[data-slug]').forEach(b =>
    b.addEventListener('click', async e => {
      e.preventDefault(); e.stopPropagation();

      const url = meta('wishlist-url');
      if (!url) {
        console.error('[wishlist] <meta name="wishlist-url"> tidak ada di layout');
        return;
      }

      const fd = new FormData();
      fd.append('slug', b.dataset.slug);
      fd.append(meta('csrf-name'), meta('csrf-hash'));

      try {
        const r = await fetch(url, {
          method: 'POST',
          body: fd,
          credentials: 'same-origin',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
          }
        });

        if (r.redirected) { location.href = r.url; return; }
        if (!r.ok) {
          console.error('[wishlist] server membalas', r.status, await r.text());
          return;
        }

        const j = await r.json();
        const h = document.querySelector('meta[name="csrf-hash"]');
        if (j.csrf && h) h.content = j.csrf;
        if (j.login) { location.href = j.login; return; }

        document
          .querySelectorAll('.heart[data-slug="' + b.dataset.slug + '"]')
          .forEach(x => x.classList.toggle('on', !!j.on));

        setWishBadge(j.count);
      } catch (err) {
        console.error('[wishlist]', err);
      }
    })
  );

  /* galeri produk */
  document.querySelectorAll('.g-thumb').forEach(t =>
    t.addEventListener('click', () => {
      document.querySelectorAll('.g-thumb').forEach(x => x.classList.remove('active'));
      t.classList.add('active');
      const m = document.getElementById('gMain');
      m.src = t.dataset.src;
      m.style.objectPosition = t.dataset.pos;
    })
  );

  /* tabs */
  document.querySelectorAll('[data-tabs]').forEach(w => {
    w.querySelectorAll('.tab-nav button').forEach(btn =>
      btn.addEventListener('click', () => {
        w.querySelectorAll('.tab-nav button, .tab-pane').forEach(x => x.classList.remove('active'));
        btn.classList.add('active');
        w.querySelector('#' + btn.dataset.tab).classList.add('active');
      })
    );
  });

  /* filter kategori: "All" vs lainnya */
  const catList = document.getElementById('catList');
  if (catList) {
    const boxes = [...catList.querySelectorAll('input')];
    const all = boxes.find(b => b.value === 'all');
    boxes.forEach(b => b.addEventListener('change', () => {
      if (b === all && all.checked) boxes.forEach(x => { if (x !== all) x.checked = false; });
      else if (b !== all && b.checked) all.checked = false;
      if (!boxes.some(x => x.checked)) all.checked = true;
    }));
  }

  /* keranjang */
  const cart = document.getElementById('cartForm');
  if (cart) {
    const boxes = [...cart.querySelectorAll('.item-check')];
    const all = document.getElementById('checkAll');
    const calc = () => {
      let s = 0, n = 0;
      boxes.forEach(b => { if (b.checked) { s += +b.dataset.price; n++; } });
      document.getElementById('selCount').textContent = n;
      document.getElementById('subtotal').textContent = rp(s);
      document.getElementById('total').textContent = rp(s);
      document.getElementById('goCheckout').disabled = n === 0;
      document.getElementById('goCheckout').style.opacity = n === 0 ? .5 : 1;
    };
    boxes.forEach(b => b.addEventListener('change', calc));
    all && all.addEventListener('change', () => { boxes.forEach(b => { if (!b.disabled) b.checked = all.checked; }); calc(); });
    calc();
  }

  /* provinsi → kota (checkout & halaman alamat) */
  const prov = document.getElementById('provinsi'), kota = document.getElementById('kota');
  if (prov && kota) {
    const regions = {
      'Sumatera Utara': ['Medan', 'Rantauprapat', 'Binjai', 'Pematangsiantar', 'Tebing Tinggi'],
      'DKI Jakarta': ['Jakarta Selatan', 'Jakarta Pusat', 'Jakarta Barat', 'Jakarta Timur', 'Jakarta Utara'],
      'Jawa Barat': ['Bandung', 'Bekasi', 'Bogor', 'Depok', 'Cimahi'],
      'Jawa Tengah': ['Semarang', 'Solo', 'Magelang', 'Tegal'],
      'Jawa Timur': ['Surabaya', 'Malang', 'Sidoarjo', 'Kediri'],
      'DI Yogyakarta': ['Yogyakarta', 'Sleman', 'Bantul'],
      'Bali': ['Denpasar', 'Badung', 'Gianyar']
    };
    Object.keys(regions).forEach(p => prov.add(new Option(p, p)));
    const fill = () => {
      kota.length = 1;
      (regions[prov.value] || []).forEach(c => kota.add(new Option(c, c)));
    };
    prov.addEventListener('change', fill);
    if (prov.dataset.old) {
      prov.value = prov.dataset.old; fill();
      kota.value = kota.dataset.old || '';
    }
  }

  /* checkout */
  const co = document.getElementById('checkoutForm');
  if (co) {
    const sub = +document.getElementById('coSub').dataset.val;
    let disc = 0;
    const upd = () => {
      const ship = +co.querySelector('input[name=shipping]:checked').dataset.cost;
      document.getElementById('coShip').textContent = rp(ship);
      document.querySelectorAll('[data-total]').forEach(e => e.textContent = rp(sub + ship - disc));
      const rv = document.getElementById('rowVoucher');
      if (rv) rv.hidden = disc === 0;
    };
    const vb = document.getElementById('voucherBtn');
    if (vb) vb.addEventListener('click', () => {
      const v = document.getElementById('voucherInput').value.trim().toUpperCase().replace('#', '');
      const m = document.getElementById('voucherMsg');
      disc = v === 'PAKAULANG' ? 20000 : 0;
      m.textContent = disc ? 'Voucher berhasil dipakai.' : 'Kode voucher tidak valid.';
      m.className = 'vmsg ' + (disc ? 'ok' : 'bad');
      upd();
    });
    co.querySelectorAll('input[name=shipping]').forEach(r => r.addEventListener('change', upd));

    co.querySelectorAll('input[name=payment]').forEach(r => r.addEventListener('change', () => {
      document.querySelectorAll('.pay-panel').forEach(p => p.classList.toggle('active', p.dataset.panel === r.value));
    }));

    /* QR dummy */
    const q = document.getElementById('qr');
    if (q) {
      const n = 25, c = 10, rnd = (() => { let s = 7; return () => (s = (s * 9301 + 49297) % 233280) / 233280; })();
      const finder = (x, y) => {
        const f = (ox, oy) => x >= ox && x < ox + 7 && y >= oy && y < oy + 7 ? [x - ox, y - oy] : null;
        const p = f(0, 0) || f(n - 7, 0) || f(0, n - 7);
        if (!p) return null;
        const [a, b] = p;
        return (a === 0 || a === 6 || b === 0 || b === 6) || (a >= 2 && a <= 4 && b >= 2 && b <= 4);
      };
      let r = '';
      for (let y = 0; y < n; y++) for (let x = 0; x < n; x++) {
        const fnd = finder(x, y);
        const near = (x < 8 && y < 8) || (x > n - 9 && y < 8) || (x < 8 && y > n - 9);
        const on = fnd !== null ? fnd : (!near && rnd() > .5);
        if (on) r += `<rect x="${x * c}" y="${y * c}" width="${c}" height="${c}"/>`;
      }
      q.innerHTML = `<svg viewBox="0 0 ${n * c} ${n * c}" fill="#1E3A2F" shape-rendering="crispEdges">${r}</svg>`;
    }
  }
});