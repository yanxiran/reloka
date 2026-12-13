<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\WishlistModel;

class Wishlist extends BaseController
{
    public function index()
    {
        $user = session()->get('user');
        $pm   = new ProductModel();
        $rows = (new WishlistModel())->where('user_id', $user['id'])->orderBy('id', 'DESC')->findAll();

        $items = [];
        foreach ($rows as $r) {
            if ($p = $pm->find($r['slug'])) {
                $items[] = $p; // urutan awal: terbaru disimpan
            }
        }
        $total = count($items);

        $kat  = (string) $this->request->getGet('kategori');
        $sort = (string) ($this->request->getGet('urut') ?: 'terbaru');

        if (in_array($kat, ['atasan', 'bawahan', 'outer', 'dress'], true)) {
            $items = array_values(array_filter($items, fn($p) => $p['cat'] === $kat));
        } else {
            $kat = '';
        }

        if ($sort === 'terlama') {
            $items = array_reverse($items);
        } elseif ($sort === 'termurah') {
            usort($items, fn($a, $b) => $a['price'] <=> $b['price']);
        } elseif ($sort === 'termahal') {
            usort($items, fn($a, $b) => $b['price'] <=> $a['price']);
        } else {
            $sort = 'terbaru';
        }

        return view('wishlist', compact('items', 'total', 'kat', 'sort') + ['title' => 'Wishlist — Reloka']);
    }

    /** dipanggil lewat AJAX dari ikon hati */
    public function toggle()
    {
        $user = session()->get('user');
        if (! $user) {
            session()->set('redirect_after_login', $this->request->getServer('HTTP_REFERER') ?: site_url('/'));
            return $this->response->setJSON(['login' => site_url('masuk'), 'csrf' => csrf_hash()]);
        }

        $slug = (string) $this->request->getPost('slug');
        if (! (new ProductModel())->find($slug)) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'not found', 'csrf' => csrf_hash()]);
        }

        $m   = new WishlistModel();
        $row = $m->where(['user_id' => $user['id'], 'slug' => $slug])->first();
        if ($row) {
            $m->delete($row['id']);
            $on = false;
        } else {
            $m->insert(['user_id' => $user['id'], 'slug' => $slug]);
            $on = true;
        }

        $count = $m->where('user_id', $user['id'])->countAllResults();

        return $this->response->setJSON([
            'on'    => $on,
            'count' => $count,
            'csrf'  => csrf_hash(),
        ]);
    }

    public function remove(string $slug)
    {
        $user = session()->get('user');
        (new WishlistModel())->where(['user_id' => $user['id'], 'slug' => $slug])->delete();
        return redirect()->back()->with('ok', 'Dihapus dari wishlist.');
    }

    public function toCart(string $slug)
    {
        $user = session()->get('user');
        $p    = (new ProductModel())->find($slug);

        if (! $p || $p['sold']) {
            return redirect()->back()->with('bad', 'Maaf, barang ini sudah tidak tersedia.');
        }

        $cart = session()->get('cart') ?? [];
        if (! in_array($slug, $cart, true)) {
            $cart[] = $slug;
        }
        session()->set('cart', $cart);
        (new WishlistModel())->where(['user_id' => $user['id'], 'slug' => $slug])->delete();

        return redirect()->back()->with('ok', $p['name'] . ' dipindahkan ke keranjang.');
    }
}