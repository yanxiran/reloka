<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class Catalog extends BaseController
{
    public function index()
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();

        $page = max(1, (int) $this->request->getGet('page'));

        $categories = $this->request->getGet('category');
        $grades     = $this->request->getGet('grade');

        $filters = [
            'category' => is_array($categories) ? $categories : [],
            'size'     => trim((string) $this->request->getGet('size')),
            'grade'    => is_array($grades) ? $grades : [],
            'keyword'  => trim((string) $this->request->getGet('q')),
            'sort'     => trim((string) $this->request->getGet('sort'))
        ];

        $perPage = 9;

        $result = $productModel->getCatalogProducts(
            $filters,
            $perPage,
            $page
        );

        $totalPages = max(
            1,
            (int) ceil($result['total'] / $perPage)
        );

        $data = [
            'pageTitle'  => 'Semua Koleksi - Reloka',
            'categories' => $categoryModel->getActiveCategories(),
            'products'   => $result['products'],
            'total'      => $result['total'],
            'page'       => $page,
            'totalPages' => $totalPages,
            'filters'    => $filters
        ];

        return view('catalog/index', $data);
    }
}