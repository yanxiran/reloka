<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pesanan extends BaseController
{
    private function mine(string $no): array
    {
        $o = (new OrderModel())->where(['order_no' => $no, 'user_id' => session()->get('user')['id']])->first();
        if (! $o) {
            throw PageNotFoundException::forPageNotFound();
        }
        $o['items'] = json_decode($o['items'], true) ?: [];
        return $o;
    }

    public function index()
    {
        $uid = session()->get('user')['id'];
        $all = (new OrderModel())->where('user_id', $uid)->orderBy('id', 'DESC')->findAll();

        $counts = ['all' => count($all), 'processing' => 0, 'shipped' => 0, 'done' => 0, 'cancelled' => 0];
        foreach ($all as $o) {
            $counts[$o['status']] = ($counts[$o['status']] ?? 0) + 1;
        }

        $tab = (string) $this->request->getGet('status');
        if (! in_array($tab, ['processing', 'shipped', 'done', 'cancelled'], true)) {
            $tab = '';
        }

        $orders = array_map(function ($o) {
            $o['items'] = json_decode($o['items'], true) ?: [];
            return $o;
        }, $tab ? array_values(array_filter($all, fn($o) => $o['status'] === $tab)) : $all);

        return view('orders/index', compact('orders', 'counts', 'tab') + ['title' => 'Pesanan saya — Reloka']);
    }

    public function show(string $no)
    {
        return view('orders/show', [
            'o'        => $this->mine($no),
            'title'    => 'Pesanan #' . $no . ' — Reloka',
            'noFooter' => true,
        ]);
    }

    public function invoice(string $no)
    {
        return view('orders/invoice', ['o' => $this->mine($no)]);
    }

    /** Beli lagi: masukkan kembali barang yang masih tersedia ke keranjang */
    public function rebuy(string $no)
    {
        $o    = $this->mine($no);
        $pm   = new ProductModel();
        $cart = session()->get('cart') ?? [];

        foreach ($o['items'] as $it) {
            $p = $pm->find($it['slug']);
            if ($p && ! $p['sold'] && ! in_array($p['slug'], $cart, true)) {
                $cart[] = $p['slug'];
            }
        }
        session()->set('cart', $cart);
        return redirect()->to('/keranjang');
    }
}