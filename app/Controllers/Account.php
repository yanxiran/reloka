<?php

namespace App\Controllers;

use App\Models\AddressModel;
use App\Models\OrderModel;
use App\Models\UserModel;
use App\Models\WishlistModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Router\Exceptions\RedirectException;

class Account extends BaseController
{
    private function me(): array
    {
        $u = (new UserModel())->find(session()->get('user')['id'] ?? 0);
        if (! $u) {
            session()->remove('user');
            throw new RedirectException(site_url('masuk'));
        }
        return $u;
    }

    /* ================= dashboard / tamu ================= */

    public function index()
    {
        if (! session()->get('user')) {
            return view('account/guest', ['title' => 'Akun tamu — Reloka']);
        }

        $user   = $this->me();
        $orders = (new OrderModel())->where('user_id', $user['id'])->orderBy('id', 'DESC')->findAll();
        $latest = $orders[0] ?? null;
        if ($latest) {
            $latest['items'] = json_decode($latest['items'], true) ?: [];
        }

        $stats = [
            'orders'     => count($orders),
            'processing' => count(array_filter($orders, fn($o) => $o['status'] === 'processing')),
            'wishlist'   => (new WishlistModel())->where('user_id', $user['id'])->countAllResults(),
            'addresses'  => (new AddressModel())->where('user_id', $user['id'])->countAllResults(),
        ];
        $address = (new AddressModel())->primaryFor((int) $user['id']);

        return view('account/dashboard', compact('user', 'latest', 'stats', 'address') + ['title' => 'Akunku — Reloka']);
    }

    /** Lacak pesanan tamu: nomor pesanan + email saat checkout */
    public function track()
    {
        $no    = strtoupper(trim((string) $this->request->getPost('nomor')));
        $email = strtolower(trim((string) $this->request->getPost('email')));

        $o = (new OrderModel())->where('order_no', $no)->first();
        if (! $o || strtolower($o['email']) !== $email) {
            return redirect()->to('/akun')->withInput()
                ->with('track_error', 'Nomor pesanan atau email tidak cocok.');
        }

        session()->set('track_order', $no);
        return redirect()->to('/selesai/' . $no);
    }

    /* ================= pengaturan akun (4 tab) ================= */

    public function settings()
    {
        $tab = (string) $this->request->getGet('tab');
        if (! in_array($tab, ['profil', 'keamanan', 'notifikasi', 'privasi'], true)) {
            $tab = 'profil';
        }

        return view('account/settings', [
            'user'     => $this->me(),
            'tab'      => $tab,
            'title'    => 'Pengaturan akun — Reloka',
            'hdr'      => 'none',
            'noFooter' => true,
        ]);
    }

    public function savePassword()
    {
        $cur  = (string) $this->request->getPost('current');
        $new  = (string) $this->request->getPost('password');
        $conf = (string) $this->request->getPost('confirm');
        $user = $this->me();
        $err  = [];

        if (! password_verify($cur, $user['password'])) {
            $err['current'] = 'Kata sandi saat ini salah';
        }
        if (strlen($new) < 6) {
            $err['password'] = 'Kata sandi baru minimal 6 karakter';
        } elseif ($new !== $conf) {
            $err['confirm'] = 'Konfirmasi kata sandi tidak sama';
        }
        if ($err) {
            return redirect()->to('/akun/pengaturan?tab=keamanan')->with('errors', $err);
        }

        (new UserModel())->update($user['id'], [
            'password'            => password_hash($new, PASSWORD_DEFAULT),
            'password_changed_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/akun/pengaturan?tab=keamanan')->with('ok', 'Kata sandi berhasil diubah.');
    }

    public function saveNotifications()
    {
        $p = $this->request->getPost();
        (new UserModel())->update($this->me()['id'], [
            'notif_order' => empty($p['notif_order']) ? 0 : 1,
            'notif_promo' => empty($p['notif_promo']) ? 0 : 1,
            'notif_wa'    => empty($p['notif_wa']) ? 0 : 1,
        ]);
        return redirect()->to('/akun/pengaturan?tab=notifikasi')->with('ok', 'Preferensi notifikasi disimpan.');
    }

    public function savePrivacy()
    {
        (new UserModel())->update($this->me()['id'], [
            'is_public' => $this->request->getPost('is_public') ? 1 : 0,
        ]);
        return redirect()->to('/akun/pengaturan?tab=privasi')->with('ok', 'Pengaturan privasi disimpan.');
    }

    public function exportData()
    {
        $u = $this->me();
        unset($u['password']);

        $orders = array_map(function ($o) {
            $o['items'] = json_decode($o['items'], true);
            return $o;
        }, (new OrderModel())->where('user_id', $u['id'])->findAll());

        $data = [
            'profil'   => $u,
            'alamat'   => (new AddressModel())->forUser((int) $u['id']),
            'wishlist' => array_column((new WishlistModel())->where('user_id', $u['id'])->findAll(), 'slug'),
            'pesanan'  => $orders,
        ];

        return $this->response
            ->setHeader('Content-Disposition', 'attachment; filename="data-reloka.json"')
            ->setJSON($data);
    }

    public function deleteAccount()
    {
        $u = $this->me();
        if (! password_verify((string) $this->request->getPost('password'), $u['password'])) {
            return redirect()->to('/akun/pengaturan?tab=privasi')
                ->with('errors', ['delete' => 'Kata sandi salah. Akun belum dihapus.']);
        }

        $db = db_connect();
        $db->table('wishlists')->where('user_id', $u['id'])->delete();
        $db->table('addresses')->where('user_id', $u['id'])->delete();

        if (! empty($u['avatar']) && is_file(FCPATH . 'uploads/avatars/' . $u['avatar'])) {
            @unlink(FCPATH . 'uploads/avatars/' . $u['avatar']);
        }
        (new UserModel())->delete($u['id']); // pesanan tetap disimpan sebagai catatan transaksi

        session()->destroy();
        return redirect()->to('/');
    }

    /* ================= edit profil ================= */

    public function editProfile()
    {
        $user = db_connect()->table('users')
            ->where('id', current_user()['id'])
            ->get()->getRowArray();

        $fields = ['name', 'username', 'email', 'phone', 'birthdate', 'city', 'gender', 'bio', 'avatar'];
        $filled = count(array_filter($fields, static fn ($f) => ! empty($user[$f])));
        $pct    = (int) round($filled / count($fields) * 100);

        return view('account/profile_edit', [
            'title' => 'Edit Profil — Reloka',
            'user'  => $user,
            'pct'   => $pct,
            'hint'  => $pct < 100 ? 'Lengkapi data yang masih kosong.' : 'Profilmu sudah lengkap.',
        ]);
    }

    public function avatar()
    {
        $rules = [
            'avatar' => 'uploaded[avatar]|is_image[avatar]|max_size[avatar,2048]'
                      . '|mime_in[avatar,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('akun/profil')
                ->with('bad', 'Pilih foto JPG, PNG, atau WEBP, maksimal 2 MB.');
        }

        $file = $this->request->getFile('avatar');
        $name = $file->getRandomName();
        $file->move(FCPATH . 'uploads/avatars', $name);

        $this->simpanAvatar('uploads/avatars/' . $name);

        return redirect()->to('akun/profil')->with('ok', 'Foto profil berhasil diperbarui.');
    }

    public function removeAvatar()
    {
        $this->simpanAvatar(null);

        return redirect()->to('akun/profil')->with('ok', 'Foto profil dihapus.');
    }

    private function simpanAvatar(?string $path): void
    {
        $id    = current_user()['id'];
        $table = db_connect()->table('users');
        $old   = $table->where('id', $id)->get()->getRowArray()['avatar'] ?? '';

        $table->where('id', $id)->update(['avatar' => $path]);

        // hapus file foto lama
        if (str_starts_with((string) $old, 'uploads/avatars/') && is_file(FCPATH . $old)) {
            unlink(FCPATH . $old);
        }
    }

    public function saveProfile()
{
    $id = (int) current_user()['id'];

    $rules = [
        'name'      => 'required|min_length[3]|max_length[100]',
        'username'  => "permit_empty|alpha_dash|max_length[30]|is_unique[users.username,id,{$id}]",
        'email'     => "required|valid_email|is_unique[users.email,id,{$id}]",
        'phone'     => 'permit_empty|regex_match[/^[0-9+\-\s]{9,20}$/]',
        'birthdate' => 'permit_empty|valid_date[Y-m-d]',
        'city'      => 'permit_empty|max_length[100]',
        'gender'    => 'permit_empty|in_list[perempuan,laki-laki,tidak]',
        'bio'       => 'permit_empty|max_length[120]',
    ];

    if (! $this->validate($rules)) {
        return redirect()->to('akun/profil')
            ->withInput()
            ->with('errors', $this->validator->getErrors())
            ->with('bad', implode(' ', $this->validator->getErrors()));
    }

    $data = [];
    foreach (array_keys($rules) as $field) {
        $value = trim((string) $this->request->getPost($field));
        $data[$field] = $value === '' ? null : $value;
    }

    db_connect()->table('users')->where('id', $id)->update($data);

    return redirect()->to('akun/profil')->with('ok', 'Profil berhasil disimpan.');
}

    /* ================= alamat ================= */

    /** validasi + susun data alamat dari form (dipakai tambah & edit) */
    private function addressInput(array &$err): array
    {
        $label  = (string) $this->request->getPost('label');
        $nama   = trim((string) $this->request->getPost('nama'));
        $phone  = preg_replace('/\D/', '', (string) $this->request->getPost('phone'));
        $phone  = preg_replace('/^62/', '0', $phone);
        $alamat = trim((string) $this->request->getPost('alamat'));

        if (! in_array($label, ['Rumah', 'Kantor', 'Apartemen'], true)) {
            $err['label'] = 'Pilih label alamat';
        }
        if (mb_strlen($nama) < 2) {
            $err['nama'] = 'Nama penerima wajib diisi';
        }
        if (! preg_match('/^08[0-9]{8,12}$/', $phone)) {
            $err['phone'] = 'Nomor WhatsApp tidak valid (contoh: 081234567890)';
        }
        if (mb_strlen($alamat) < 10) {
            $err['alamat'] = 'Tulis alamat selengkapnya: jalan, nomor, RT/RW, kecamatan, kota, kode pos';
        }

        [$prov, $city] = guess_region($alamat);

        return [
            'label'    => $label,
            'name'     => $nama,
            'phone'    => $phone,
            'address'  => $alamat,
            'province' => $prov,
            'city'     => $city,
            'postcode' => guess_postcode($alamat),
        ];
    }

    public function addresses()
    {
        $user = $this->me();
        $list = (new AddressModel())->forUser((int) $user['id']);

        return view('account/addresses', compact('user', 'list') + ['title' => 'Daftar alamat — Reloka']);
    }

    public function saveAddress()
    {
        $err  = [];
        $data = $this->addressInput($err);
        if ($err) {
            return redirect()->to('/akun/alamat')->withInput()->with('errors', $err)->with('open_modal', true);
        }

        $uid = (int) session()->get('user')['id'];
        $m   = new AddressModel();

        $data['user_id']    = $uid;
        $data['is_primary'] = $m->where('user_id', $uid)->countAllResults() === 0 ? 1 : 0;
        $m->insert($data);

        return redirect()->to('/akun/alamat')->with('ok', 'Alamat berhasil ditambahkan.');
    }

    public function editAddress(int $id)
    {
        $user = $this->me();
        $edit = (new AddressModel())->where(['id' => $id, 'user_id' => $user['id']])->first();
        if (! $edit) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('account/address_edit', compact('user', 'edit') + [
            'title'    => 'Edit alamat — Reloka',
            'noFooter' => true,
        ]);
    }

    public function updateAddress(int $id)
    {
        $uid = (int) session()->get('user')['id'];
        $m   = new AddressModel();
        $ex  = $m->where(['id' => $id, 'user_id' => $uid])->first();
        if (! $ex) {
            throw PageNotFoundException::forPageNotFound();
        }

        $err  = [];
        $data = $this->addressInput($err);
                if ($err) {
            // dikirim dari popup -> buka kembali popup edit di halaman daftar
            if ($this->request->getPost('modal')) {
                return redirect()->to('/akun/alamat')->withInput()->with('errors', $err)->with('open_edit', $id);
            }
            return redirect()->to('/akun/alamat/' . $id . '/ubah')->withInput()->with('errors', $err);
        }

        // alamat utama tidak boleh hilang: kalau sekarang utama, tetap utama
        if (empty($ex['is_primary']) && $this->request->getPost('primary')) {
            db_connect()->table('addresses')->where('user_id', $uid)->update(['is_primary' => 0]);
            $data['is_primary'] = 1;
        }

        $m->update($id, $data);
        return redirect()->to('/akun/alamat')->with('ok', 'Alamat berhasil diperbarui.');
    }

        public function addAddress()
    {
        return redirect()->to('/akun/alamat')->with('open_modal', true);
    }

    public function deleteAddress(int $id)
    {
        $uid = (int) session()->get('user')['id'];
        $m   = new AddressModel();
        $m->where(['id' => $id, 'user_id' => $uid])->delete();

        // pastikan selalu ada 1 alamat utama
        if ($m->where(['user_id' => $uid, 'is_primary' => 1])->countAllResults() === 0 && ($f = $m->primaryFor($uid))) {
            $m->update($f['id'], ['is_primary' => 1]);
        }
        return redirect()->to('/akun/alamat')->with('ok', 'Alamat dihapus.');
    }

    public function primaryAddress(int $id)
    {
        $uid = (int) session()->get('user')['id'];
        $m   = new AddressModel();
        if ($m->where(['id' => $id, 'user_id' => $uid])->first()) {
            db_connect()->table('addresses')->where('user_id', $uid)->update(['is_primary' => 0]);
            $m->update($id, ['is_primary' => 1]);
        }
        return redirect()->to('/akun/alamat')->with('ok', 'Alamat utama diperbarui.');
    }
}