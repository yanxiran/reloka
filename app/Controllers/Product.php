<?php

namespace App\Controllers;

use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Product extends BaseController
{
    public function show(string $slug)
    {
        $m = new ProductModel();
        $p = $m->find($slug);
        if (! $p) {
            throw PageNotFoundException::forPageNotFound();
        }

        $p['detail_brand'] = $p['detail_brand'] ?? $p['brand'];
        $p['measure'] = ['Lebar Dada' => '52 cm', 'Panjang' => '71 cm', 'Bahu' => '45 cm', 'Lengan' => '61 cm'];
        $p['note'] = 'Kondisi sangat baik. Terdapat bekas pemakaian ringan dan satu titik samar di ujung lengan kanan, terlihat pada foto close-up. Tidak ada sobek atau kancing hilang.';
        $p['desc'] = 'Kemeja Oxford klasik dengan motif garis biru-putih dan potongan relaxed. Material katun terasa ringan namun tetap berstruktur, ideal untuk dipakai langsung atau sebagai outer tipis. Telah melalui proses kurasi, pencucian, dan pemeriksaan detail oleh tim Reloka.';

        return view('product_detail', ['p' => $p, 'more' => $m->others($slug, 4)]);
    }
}