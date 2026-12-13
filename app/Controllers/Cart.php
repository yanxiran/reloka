<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Cart extends BaseController
{
    /**
     * HALAMAN KERANJANG
     */
    public function index()
    {
        $m = new ProductModel();

        // Ambil keranjang dari session
        $cart = session()->get('cart') ?? [];

        if (! is_array($cart)) {
            $cart = [];
        }

        // Ambil detail produk berdasarkan slug
        $items = $m->pick($cart);

        // Produk rekomendasi
        $more = $m->pick([
            'blue-ethnic-tenun-vest',
            'elegant-black-cape-dress',
            'classic-beige-waistcoat',
            'red-ruffled-camisole',
            'high-waist-khaki',
        ]);

        return view('cart', [
            'items' => $items,
            'more'  => $more,
        ]);
    }


    /**
     * KERANJANG DEMO
     */
    public function demo()
    {
        session()->set('cart', [
            'casual-olive-overshirt',
            'brown-wrap-blouse',
            'sheer-lace-outer',
        ]);

        return redirect()->to('/keranjang');
    }


    /**
     * TAMBAH PRODUK KE KERANJANG
     */
    public function add()
    {
        $slug = trim((string) $this->request->getPost('slug'));

        // Validasi slug
        if ($slug === '') {
            return redirect()->back()
                ->with('error', 'Produk tidak ditemukan.');
        }

        $m = new ProductModel();

        // ProductModel menggunakan find(), bukan where()
        $product = $m->find($slug);

        // Periksa apakah produk tersedia
        if (! $product) {
            return redirect()->back()
                ->with('error', 'Produk tidak ditemukan.');
        }

        // Key status produk adalah sold
        if (! empty($product['sold'])) {
            return redirect()->back()
                ->with('error', 'Maaf, produk ini sudah terjual.');
        }

        // Ambil keranjang dari session
        $cart = session()->get('cart') ?? [];

        if (! is_array($cart)) {
            $cart = [];
        }

        // Produk preloved hanya tersedia satu buah
        if (! in_array($slug, $cart, true)) {
            $cart[] = $slug;
        }

        session()->set('cart', array_values(array_unique($cart)));

        return redirect()->to('/keranjang')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }


    /**
     * HAPUS PRODUK DARI KERANJANG
     */
    public function remove(string $slug)
    {
        $cart = session()->get('cart') ?? [];

        if (! is_array($cart)) {
            $cart = [];
        }

        $cart = array_values(
            array_filter(
                $cart,
                fn($item) => $item !== $slug
            )
        );

        session()->set('cart', $cart);

        // Bersihkan juga dari pilihan checkout
        $checkoutItems = session()->get('checkout_items') ?? [];

        if (is_array($checkoutItems)) {
            $checkoutItems = array_values(
                array_filter(
                    $checkoutItems,
                    fn($item) => $item !== $slug
                )
            );

            session()->set('checkout_items', $checkoutItems);
        }

        return redirect()->to('/keranjang')
            ->with('success', 'Produk berhasil dihapus dari keranjang.');
    }


    /**
     * PINDAHKAN PRODUK KE WISHLIST
     */
    public function wishlist(string $slug)
    {
        $m = new ProductModel();

        // Pastikan produk benar-benar ada
        $product = $m->find($slug);

        if (! $product) {
            return redirect()->to('/keranjang')
                ->with('error', 'Produk tidak ditemukan.');
        }

        // Ambil wishlist
        $wishlist = session()->get('wishlist') ?? [];

        if (! is_array($wishlist)) {
            $wishlist = [];
        }

        // Hindari produk duplikat
        if (! in_array($slug, $wishlist, true)) {
            $wishlist[] = $slug;
        }

        session()->set(
            'wishlist',
            array_values(array_unique($wishlist))
        );

        // Hapus produk dari keranjang
        return $this->remove($slug);
    }


    /**
     * PILIH PRODUK UNTUK CHECKOUT
     */
    public function toCheckout()
    {
        $m = new ProductModel();

        // Ambil produk yang dipilih
        $selected = $this->request->getPost('items');

        if (! is_array($selected) || empty($selected)) {
            return redirect()->to('/keranjang')
                ->with('error', 'Pilih minimal satu produk untuk checkout.');
        }

        // Validasi ulang produk yang dipilih
        $validItems = [];

        foreach ($selected as $slug) {
            $slug = trim((string) $slug);

            if ($slug === '') {
                continue;
            }

            $product = $m->find($slug);

            // Produk harus tersedia dan belum terjual
            if ($product && empty($product['sold'])) {
                $validItems[] = $slug;
            }
        }

        $validItems = array_values(array_unique($validItems));

        if (empty($validItems)) {
            return redirect()->to('/keranjang')
                ->with('error', 'Tidak ada produk tersedia untuk checkout.');
        }

        // Simpan produk pilihan checkout
        session()->set('checkout_items', $validItems);

        // Jika belum login, arahkan ke akun
        if (! session()->get('user')) {

            session()->set(
                'redirect_after_login',
                site_url('checkout')
            );

            return redirect()->to('/akun')
                ->with(
                    'info',
                    'Masuk atau daftar dulu untuk melanjutkan checkout. Keranjangmu tetap tersimpan.'
                );
        }

        // Jika sudah login, lanjut checkout
        return redirect()->to('/checkout');
    }
}