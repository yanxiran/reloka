<?php

namespace App\Controllers;

use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Order extends BaseController
{
    public function show(string $no)
    {
        $o    = (new OrderModel())->where('order_no', $no)->first();
        $user = session()->get('user');

        $allowed = $o && (
            ($user && (int) $o['user_id'] === (int) $user['id'])
            || session()->get('track_order') === $no
        );
        if (! $allowed) {
            throw PageNotFoundException::forPageNotFound();
        }

        $o['items'] = json_decode($o['items'], true) ?: [];
        return view('order_done', ['o' => $o, 'title' => 'Pesanan ' . $no . ' — Reloka']);
    }
}