<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Collection extends BaseController
{
    public function index()
    {
        $f = [
            'cat'   => (array) $this->request->getGet('kategori'),
            'size'  => (array) $this->request->getGet('ukuran'),
            'grade' => (array) $this->request->getGet('grade'),
        ];
        $sort  = $this->request->getGet('urut') ?? 'terbaru';
        $q     = (string) $this->request->getGet('q');
        $items = (new ProductModel())->filter($f, $sort, $q);

        return view('collection', compact('items', 'f', 'sort'));
    }
}