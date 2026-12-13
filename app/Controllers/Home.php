<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Home extends BaseController
{
    public function index()
    {
        $m = new ProductModel();

        $new = $m->pick([
            'blue-ethnic-tenun-vest',
            'red-ruffled-camisole',
            'high-waist-khaki',
            'elegant-black-cape-dress'
        ]);


        // =====================================
        // GRADE PRODUK HOMEPAGE
        // =====================================

        if (isset($new[0])) {
            $new[0]['grade'] = 'like_new';
        }

        if (isset($new[1])) {
            $new[1]['grade'] = 'good';
        }

        if (isset($new[2])) {
            $new[2]['grade'] = 'defect';
        }

        if (isset($new[3])) {
            $new[3]['grade'] = 'like_new';
        }


        // =====================================
        // TAMPILKAN HOMEPAGE
        // =====================================

        return view('home', [
            'new' => $new
        ]);
    }
}