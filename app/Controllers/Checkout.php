<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Checkout extends BaseController
{
    private array $ship = [
        'reguler' => 18000,
        'ekspres' => 32000,
    ];

    /**
     * Mengambil produk yang akan di-checkout.
     */
    private function items(): array
    {
        $m = new ProductModel();

        $sel = session()->get('checkout_items')
            ?: session()->get('cart')
            ?: [
                'casual-olive-overshirt',
                'brown-wrap-blouse',
            ];

        if (! is_array($sel)) {
            return [];
        }

        return array_values(
            array_filter(
                $m->pick($sel),
                static fn($p) => empty($p['sold'])
            )
        );
    }

    /**
     * HALAMAN CHECKOUT
     */
    public function index()
    {
        $items = $this->items();

        if (empty($items)) {
            return redirect()->to('/keranjang')
                ->with('error', 'Keranjang kamu masih kosong.');
        }

        $subtotal = array_sum(array_column($items, 'price'));

        $user = session()->get('user');

        if (! is_array($user)) {
            $user = [];
        }

        return view('checkout', [
            'title'    => 'Checkout — Reloka',
            'items'    => $items,
            'subtotal' => $subtotal,
            'user'     => $user,
        ]);
    }

    /**
     * PROSES PESANAN
     */
    public function process()
    {
        $rules = [
            'email'    => 'required',
            'nama'     => 'required',
            'phone'    => 'required|min_length[9]',
            'provinsi' => 'required',
            'kota'     => 'required',
            'alamat'   => 'required',
            'kodepos'  => 'required|numeric',
            'shipping' => 'required|in_list[reguler,ekspres]',
            'payment'  => 'required|in_list[qris,ewallet,va,transfer]',
        ];

        $messages = [
            'email' => [
                'required' => 'Email / WhatsApp wajib diisi.',
            ],
            'nama' => [
                'required' => 'Nama penerima wajib diisi.',
            ],
            'phone' => [
                'required'   => 'Nomor HP wajib diisi.',
                'min_length' => 'Nomor HP minimal 9 karakter.',
            ],
            'provinsi' => [
                'required' => 'Provinsi wajib diisi.',
            ],
            'kota' => [
                'required' => 'Kota / Kabupaten wajib diisi.',
            ],
            'alamat' => [
                'required' => 'Alamat lengkap wajib diisi.',
            ],
            'kodepos' => [
                'required' => 'Kode pos wajib diisi.',
                'numeric'  => 'Kode pos harus berupa angka.',
            ],
            'shipping' => [
                'required' => 'Pilih metode pengiriman.',
                'in_list'  => 'Metode pengiriman tidak valid.',
            ],
            'payment' => [
                'required' => 'Pilih metode pembayaran.',
                'in_list'  => 'Metode pembayaran tidak valid.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Pastikan produk masih tersedia.
        $items = $this->items();

        if (empty($items)) {
            return redirect()->to('/keranjang')
                ->with('error', 'Produk tidak tersedia untuk checkout.');
        }

        // Hitung subtotal.
        $subtotal = array_sum(array_column($items, 'price'));

        // Metode pengiriman.
        $method = (string) $this->request->getPost('shipping');

        $shipCost = $this->ship[$method];

        // Voucher.
        $voucher = strtoupper(
            ltrim(
                trim((string) $this->request->getPost('voucher')),
                '#'
            )
        );

        $discount = $voucher === 'PAKAULANG' ? 20000 : 0;

        if ($discount === 0) {
            $voucher = '';
        }

        // Metode pembayaran.
        $pay = (string) $this->request->getPost('payment');

        $label = match ($pay) {
            'ewallet' => 'E-wallet - ' .
                ($this->request->getPost('ewallet') ?: 'Belum dipilih'),

            'va' => 'VA - ' .
                ($this->request->getPost('va') ?: 'Belum dipilih'),

            'transfer' => 'Transfer Bank - ' .
                ($this->request->getPost('transfer_bank') ?: 'Belum dipilih'),

            default => 'QRIS',
        };

        // Snapshot produk.
        $snapshot = array_map(static fn($p) => [
            'slug'  => $p['slug'] ?? '',
            'name'  => $p['name'] ?? '',
            'brand' => $p['brand'] ?? '',
            'size'  => $p['size'] ?? '',
            'price' => $p['price'] ?? 0,
            'grade' => $p['grade'] ?? '',
            'image' => $p['image'] ?? '',
        ], $items);

        $orders = new OrderModel();

        // Buat nomor pesanan unik.
        do {
            $no = 'RLK-' . date('ymd') . '-' . random_int(1000, 9999);

            $existingOrder = $orders
                ->where('order_no', $no)
                ->first();

        } while ($existingOrder);

        // Ambil data pengguna jika sudah login.
        $user = session()->get('user');

        $userId = (
            is_array($user) &&
            isset($user['id'])
        ) ? $user['id'] : null;

        // Data pesanan.
        $orderData = [
            'order_no'      => $no,
            'user_id'       => $userId,

            'email'         => trim((string) $this->request->getPost('email')),
            'name'          => trim((string) $this->request->getPost('nama')),
            'phone'         => trim((string) $this->request->getPost('phone')),

            'province'      => trim((string) $this->request->getPost('provinsi')),
            'city'          => trim((string) $this->request->getPost('kota')),
            'address'       => trim((string) $this->request->getPost('alamat')),
            'postcode'      => trim((string) $this->request->getPost('kodepos')),
            'note'          => trim((string) $this->request->getPost('catatan')),

            'shipping'      => $method,
            'shipping_cost' => $shipCost,

            'payment'       => $label,

            'voucher'       => $voucher,
            'discount'      => $discount,

            'subtotal'      => $subtotal,
            'total'         => max(0, $subtotal + $shipCost - $discount),

            'status'        => 'processing',

            'items'         => json_encode(
                $snapshot,
                JSON_UNESCAPED_UNICODE
            ),
        ];

        // Simpan pesanan ke database.
        $inserted = $orders->insert($orderData);

        if ($inserted === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Pesanan gagal disimpan. Silakan coba kembali.');
        }

        // Hapus produk yang sudah dibeli dari keranjang.
        $cart = session()->get('cart') ?? [];

        if (! is_array($cart)) {
            $cart = [];
        }

        $purchasedSlugs = array_column($items, 'slug');

        $cart = array_values(
            array_diff($cart, $purchasedSlugs)
        );

        session()->set('cart', $cart);

        // Bersihkan pilihan checkout.
        session()->remove('checkout_items');

        // Simpan nomor pesanan untuk validasi akses halaman sukses.
        session()->set('last_order_no', $no);

        // ARAHKAN KE HALAMAN CHECKOUT SUCCESS.
        return redirect()->to(
            site_url('checkout-success/' . $no)
        );
    }

    /**
     * HALAMAN CHECKOUT BERHASIL
     */
    public function success(string $orderNo)
    {
        $orders = new OrderModel();

        // Cari pesanan berdasarkan nomor pesanan.
        $order = $orders
            ->where('order_no', $orderNo)
            ->first();

        if (! $order) {
            throw PageNotFoundException::forPageNotFound(
                'Pesanan tidak ditemukan.'
            );
        }

        // Ambil sesi pengguna.
        $lastOrderNo = session()->get('last_order_no');

        $user = session()->get('user');

        $userId = (
            is_array($user) &&
            isset($user['id'])
        ) ? $user['id'] : null;

        // Periksa kepemilikan pesanan.
        $isLatestOrder = $lastOrderNo === $orderNo;

        $isOwner = (
            $userId !== null &&
            isset($order['user_id']) &&
            (string) $order['user_id'] === (string) $userId
        );

        if (! $isLatestOrder && ! $isOwner) {
            return redirect()->to('/')
                ->with('error', 'Kamu tidak memiliki akses ke pesanan tersebut.');
        }

        // Tampilkan halaman checkout-success.
        return view('checkout-success', [
            'title' => 'Pesanan Berhasil — Reloka',
            'order' => $order,
        ]);
    }
}