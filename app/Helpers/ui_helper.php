<?php

if (! function_exists('rupiah')) {
    function rupiah(int $v): string
    {
        return 'Rp ' . number_format($v, 0, ',', '.');
    }
}

if (! function_exists('grade_label')) {
    function grade_label(string $g): string
    {
        return ['like_new' => 'LIKE NEW', 'good' => 'GOOD', 'defect' => 'DEFECT MINOR'][$g] ?? strtoupper($g);
    }
}

if (! function_exists('cart_count')) {
    function cart_count(): int
    {
        return count(session()->get('cart') ?? []);
    }
}

if (! function_exists('err')) {
    function err(string $field): string
    {
        $e = session()->getFlashdata('errors');
        return $e[$field] ?? '';
    }
}

if (! function_exists('icon')) {
    function icon(string $name, int $size = 20, string $class = ''): string
    {
        $p = [
            'calendar'   => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
            'arrow-left' => '<path d="M19 12H5"/><path d="m12 19-7-7 7-7"/>',
            'login'      => '<path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="m10 17 5-5-5-5"/><path d="M15 12H3"/>',
            'x'          => '<path d="M18 6 6 18M6 6l12 12"/>',
            'chev-down'  => '<path d="m6 9 6 6 6-6"/>',
            'settings'   => '<path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/>',
            'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
            'heart'    => '<path d="M19 14c1.5-1.5 3-3.2 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4 3 5.5l7 7z"/>',
            'bag'      => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
            'user'     => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
            'arrow'    => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
            'leaf'     => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.5 2 8 0 5.5-4.8 10-10 10z"/><path d="M2 21c0-3 1.9-5.5 6-7"/>',
            'check'    => '<path d="M20 6 9 17l-5-5"/>',
            'pen'      => '<path d="M17 3a2.8 2.8 0 0 1 4 4L7.5 20.5 2 22l1.5-5.5z"/>',
            'lock'     => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
            'warn'     => '<path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
            'clock'    => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
            'download' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/>',
            'plus'     => '<path d="M12 5v14M5 12h14"/>',
                        'box'        => '<path d="M21 8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',
            'pin'        => '<path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
            'truck'      => '<path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.7a1 1 0 0 0-.2-.6l-3.4-4.3a1 1 0 0 0-.8-.4H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>',
            'home'       => '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/>',
            'mail'       => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
            'chat'       => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22z"/><path d="M8 12h.01M12 12h.01M16 12h.01"/>',
            'shield'     => '<path d="M20 13c0 5-3.5 7.5-7.7 9a1 1 0 0 1-.6 0C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.2-2.7a1.2 1.2 0 0 1 1.6 0C14.5 3.8 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
            'refresh'    => '<path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.7 2.7L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.7-2.7L3 16"/><path d="M8 16H3v5"/>',
            'eye'        => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
            'copy'       => '<rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
            'chev-left'  => '<path d="m15 18-6-6 6-6"/>',
            'chev-right' => '<path d="m9 18 6-6-6-6"/>',
            'building'   => '<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4M10 10h4M10 14h4M10 18h4"/>',
            'bell'       => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>',
        ][$name] ?? '';

        return '<svg class="icon ' . $class . '" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
    }

    if (! function_exists('oldv')) {
    /** nilai input lama / default, sudah di-escape (tanpa double-escape) */
    function oldv(string $k, $d = ''): string
    {
        return esc((string) old($k, $d, false));
    }
}

if (! function_exists('regions')) {
    function regions(): array
    {
        return [
            'Sumatera Utara' => ['Medan', 'Rantauprapat', 'Binjai', 'Pematangsiantar', 'Tebing Tinggi'],
            'DKI Jakarta'    => ['Jakarta Selatan', 'Jakarta Pusat', 'Jakarta Barat', 'Jakarta Timur', 'Jakarta Utara'],
            'Jawa Barat'     => ['Bandung', 'Bekasi', 'Bogor', 'Depok', 'Cimahi'],
            'Jawa Tengah'    => ['Semarang', 'Solo', 'Magelang', 'Tegal'],
            'Jawa Timur'     => ['Surabaya', 'Malang', 'Sidoarjo', 'Kediri'],
            'DI Yogyakarta'  => ['Yogyakarta', 'Sleman', 'Bantul'],
            'Bali'           => ['Denpasar', 'Badung', 'Gianyar'],
        ];
    }
}

if (! function_exists('guess_region')) {
    /** tebak [provinsi, kota] dari teks alamat */
    function guess_region(string $addr): array
    {
        $low = mb_strtolower($addr);
        foreach (regions() as $prov => $cities) {
            foreach ($cities as $c) {
                if (preg_match('/\b' . preg_quote(mb_strtolower($c), '/') . '\b/u', $low)) {
                    return [$prov, $c];
                }
            }
        }
        return ['', ''];
    }
}

if (! function_exists('guess_postcode')) {
    function guess_postcode(string $addr): string
    {
        preg_match_all('/\b\d{5}\b/', $addr, $m);
        return $m[0] ? end($m[0]) : '';
    }
}

if (! function_exists('addr_full')) {
    /** alamat lengkap untuk tampilan (alamat lama yang terpisah ikut digabung) */
    function addr_full(array $a): string
    {
        $s    = trim($a['address'] ?? '');
        $city = trim($a['city'] ?? '');
        $pos  = trim($a['postcode'] ?? '');
        if ($city !== '' && stripos($s, $city) === false) {
            $s .= ', ' . $city;
        }
        if ($pos !== '' && strpos($s, $pos) === false) {
            $s .= ' ' . $pos;
        }
        return $s;
    }
}

if (! function_exists('addr_icon')) {
    function addr_icon(string $label): string
    {
        return $label === 'Rumah' ? 'home' : 'building';
    }
}

if (! function_exists('profile_completeness')) {
    /** @return array{0:int,1:string} [persen, teks petunjuk] */
    function profile_completeness(array $u): array
    {
        $checks = [
            'foto profil'         => ! empty($u['avatar']),
            'nama lengkap'        => ! empty($u['name']),
            'username'            => ! empty($u['username']),
            'email terverifikasi' => ! empty($u['email_verified_at']),
            'nomor WhatsApp'      => ! empty($u['phone']),
            'tanggal lahir'       => ! empty($u['birthdate']),
            'kota domisili'       => ! empty($u['city']),
            'gender'              => ! empty($u['gender']),
            'deskripsi singkat'   => ! empty($u['bio']),
        ];
        $pct     = (int) round(count(array_filter($checks)) / count($checks) * 100);
        $missing = array_keys(array_filter($checks, fn($v) => ! $v));
        $hint    = $missing
            ? 'Lengkapi ' . $missing[0] . ' untuk mendapatkan pengalaman berbelanja yang lebih personal.'
            : 'Profilmu sudah lengkap. Terima kasih!';
        return [$pct, $hint];
    }
}
    
    if (! function_exists('current_user')) {
    function current_user(): ?array
    {
        return session()->get('user');
    }
}

if (! function_exists('grade_letter')) {
    function grade_letter(string $g): string
    {
        return $g === 'like_new' ? 'GRADE A' : 'GRADE B';
    }
}

if (! function_exists('grade_text')) {
    function grade_text(string $g): string
    {
        return 'Grade ' . substr(grade_letter($g), -1);
    }
}

if (! function_exists('grade_note')) {
    function grade_note(string $g): string
    {
        return ['like_new' => 'Kondisi sangat baik', 'good' => 'Kondisi baik', 'defect' => 'Ada cacat minor (sesuai catatan)'][$g] ?? 'Kondisi baik';
    }
}

if (! function_exists('rp')) {
    /** "Rp189.000" (tanpa spasi, gaya halaman akun) */
    function rp(int $v): string
    {
        return 'Rp' . number_format($v, 0, ',', '.');
    }
}

if (! function_exists('care_wa')) {
    /** GANTI nomor WhatsApp Reloka Care di sini (format 62...) */
    function care_wa(string $text = 'Halo Reloka Care, saya butuh bantuan.'): string
    {
        return 'https://wa.me/6281234567890?text=' . rawurlencode($text);
    }
}

if (! function_exists('initials')) {
    function initials(string $n): string
    {
        $n = trim($n);
        return mb_strtoupper(mb_substr($n !== '' ? $n : 'R', 0, 1));
    }
}

if (! function_exists('avatar')) {
    function avatar(?array $u, string $cls = ''): string
    {
        if (! empty($u['avatar'])) {
            return '<img class="av ' . $cls . '" src="' . base_url('uploads/avatars/' . $u['avatar']) . '" alt="">';
        }
        return '<span class="av av-i ' . $cls . '">' . esc(initials($u['name'] ?? 'R')) . '</span>';
    }
}

if (! function_exists('fmt_phone')) {
    function fmt_phone(?string $p): string
    {
        return $p ? preg_replace('/^(\d{4})(\d{4})(\d+)$/', '$1 $2 $3', $p) : '';
    }
}

if (! function_exists('idn_month')) {
    function idn_month(int $n, bool $short = false): string
    {
        $long  = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $short_ = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        return ($short ? $short_ : $long)[$n];
    }
}

if (! function_exists('idn_date')) {
    /** "24 Juni 2024" */
    function idn_date(string $dt): string
    {
        $t = strtotime($dt);
        return date('j', $t) . ' ' . idn_month((int) date('n', $t)) . ' ' . date('Y', $t);
    }
}

if (! function_exists('idn_long')) {
    /** "24 Juni 2024, 14.31 WIB" */
    function idn_long(string $dt): string
    {
        return idn_date($dt) . ', ' . date('H.i', strtotime($dt)) . ' WIB';
    }
}

if (! function_exists('idn_span')) {
    /** "27–29 Juni 2024" atau (short) "27–29 Jun" */
    function idn_span(string $from, int $a, int $b, bool $short = false): string
    {
        $t1 = strtotime($from . " +$a days");
        $t2 = strtotime($from . " +$b days");
        $d1 = (int) date('j', $t1);
        $d2 = (int) date('j', $t2);
        $m1 = idn_month((int) date('n', $t1), $short);
        $m2 = idn_month((int) date('n', $t2), $short);
        $y  = $short ? '' : ' ' . date('Y', $t2);

        if (date('Y-m', $t1) === date('Y-m', $t2)) {
            return $d1 . '–' . $d2 . ' ' . $m2 . $y;
        }
        return $d1 . ' ' . $m1 . '–' . $d2 . ' ' . $m2 . $y;
    }
}

if (! function_exists('ago_text')) {
    function ago_text(?string $dt): string
    {
        if (! $dt) {
            return 'belum pernah';
        }
        $d = (int) floor((time() - strtotime($dt)) / 86400);
        return $d <= 0 ? 'hari ini' : $d . ' hari lalu';
    }
}

if (! function_exists('order_status')) {
    function order_status(string $s): array
    {
        $a = [
            'processing' => ['tab' => 'Diproses', 'badge' => 'DIPROSES', 'short' => 'Sedang disiapkan', 'cls' => 'st-proc'],
            'shipped'    => ['tab' => 'Dikirim', 'badge' => 'DIKIRIM', 'short' => 'Sedang dikirim', 'cls' => 'st-ship'],
            'done'       => ['tab' => 'Selesai', 'badge' => 'SELESAI', 'short' => 'Selesai', 'cls' => 'st-done'],
            'cancelled'  => ['tab' => 'Dibatalkan', 'badge' => 'DIBATALKAN', 'short' => 'Dibatalkan', 'cls' => 'st-cancel'],
        ];
        return $a[$s] ?? $a['processing'];
    }
}

if (! function_exists('wishlist_slugs')) {
    /** daftar slug wishlist milik user yang login (dicache per request) */
    function wishlist_slugs(): array
    {
        static $s = null;
        if ($s === null) {
            $u = session()->get('user');
            $s = $u
                ? array_column(db_connect()->table('wishlists')->select('slug')->where('user_id', $u['id'])->get()->getResultArray(), 'slug')
                : [];
        }
        return $s;
    }
}

if (! function_exists('account_counts')) {
    function account_counts(): array
    {
        static $c = null;
        if ($c === null) {
            $c = ['orders' => 0, 'wishlist' => 0, 'addresses' => 0];
            if ($u = session()->get('user')) {
                $db = db_connect();
                $c['orders']    = $db->table('orders')->where('user_id', $u['id'])->countAllResults();
                $c['wishlist']  = $db->table('wishlists')->where('user_id', $u['id'])->countAllResults();
                $c['addresses'] = $db->table('addresses')->where('user_id', $u['id'])->countAllResults();
            }
        }
        return $c;
    }
}

if (! function_exists('idn_range')) {
    /** "Kamis–Sabtu, 27–29 Juni 2024" */
    function idn_range(string $created, string $ship): string
    {
        $d = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $m = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        [$a, $b] = $ship === 'ekspres' ? [1, 2] : [3, 5];
        $t1 = strtotime($created . " +$a days");
        $t2 = strtotime($created . " +$b days");

        $s = $d[date('w', $t1)] . '–' . $d[date('w', $t2)] . ', ';
        if (date('m Y', $t1) === date('m Y', $t2)) {
            return $s . date('j', $t1) . '–' . date('j', $t2) . ' ' . $m[(int) date('n', $t2)] . ' ' . date('Y', $t2);
        }
        return $s . date('j', $t1) . ' ' . $m[(int) date('n', $t1)] . '–' . date('j', $t2) . ' ' . $m[(int) date('n', $t2)] . ' ' . date('Y', $t2);
    }
}

if (! function_exists('idn_dt')) {
    /** "24 Jun 2024, 14.32 WIB" */
    function idn_dt(string $dt): string
    {
        $m = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $t = strtotime($dt);
        return date('j', $t) . ' ' . $m[(int) date('n', $t)] . ' ' . date('Y, H.i', $t) . ' WIB';
    }
}
}