<?php

namespace App\Models;

class ProductModel
{
    private function data(): array
    {
        return [
            ['slug' => 'casual-olive-overshirt', 'name' => 'Casual Olive Overshirt', 'brand' => 'COS', 'detail_brand' => 'Ralph Lauren', 'size' => 'M', 'price' => 189000, 'grade' => 'like_new', 'cat' => 'atasan', 'sold' => false],
            ['slug' => 'brown-wrap-blouse', 'name' => 'Brown Wrap Blouse', 'brand' => '& Other Stories', 'size' => 'M', 'price' => 279000, 'grade' => 'good', 'cat' => 'atasan', 'sold' => false],
            ['slug' => 'wide-leg-pants', 'name' => 'Wide-Leg Pants', 'brand' => 'Ralph Lauren', 'size' => 'L', 'price' => 210000, 'grade' => 'like_new', 'cat' => 'bawahan', 'sold' => false],
            ['slug' => 'high-waist-khaki', 'name' => 'High-Waist Khaki', 'brand' => 'Massimo Dutti', 'size' => 'S', 'price' => 245000, 'grade' => 'good', 'cat' => 'bawahan', 'sold' => false],
            ['slug' => 'sheer-lace-outer', 'name' => 'Sheer Lace Outer', 'brand' => 'Mango', 'size' => 'L', 'price' => 325000, 'grade' => 'like_new', 'cat' => 'outer', 'sold' => true],
            ['slug' => 'classic-beige-waistcoat', 'name' => 'Classic Beige Waistcoat', 'brand' => 'Weekday', 'size' => 'L', 'price' => 199000, 'grade' => 'defect', 'cat' => 'outer', 'sold' => false],
            ['slug' => 'elegant-black-cape-dress', 'name' => 'Elegant Black Cape Dress', 'brand' => 'Zara', 'size' => 'S', 'price' => 219000, 'grade' => 'good', 'cat' => 'dress', 'sold' => false],
            ['slug' => 'red-ruffled-camisole', 'name' => 'Red Ruffled Camisole', 'brand' => 'Uniqlo', 'size' => 'XL', 'price' => 129000, 'grade' => 'like_new', 'cat' => 'atasan', 'sold' => false],
            ['slug' => 'blue-ethnic-tenun-vest', 'name' => 'Blue Ethnic Tenun Vest', 'brand' => 'Uniqlo', 'size' => 'XL', 'price' => 129000, 'grade' => 'like_new', 'cat' => 'outer', 'sold' => false],
        ];
    }

    public function all(): array
    {
        return array_map(function ($p) {
            $p['image'] = 'images/products/' . $p['slug'] . '.png';
            return $p;
        }, $this->data());
    }

    public function find(string $slug): ?array
    {
        foreach ($this->all() as $p) {
            if ($p['slug'] === $slug) {
                return $p;
            }
        }
        return null;
    }

    public function pick(array $slugs): array
    {
        $out = [];
        foreach ($slugs as $s) {
            if ($p = $this->find($s)) {
                $out[] = $p;
            }
        }
        return $out;
    }

    public function filter(array $f, string $sort = 'terbaru', string $q = ''): array
    {
        $items = $this->all();

        $cat   = array_diff($f['cat'] ?? [], ['all']);
        $size  = $f['size'] ?? [];
        $grade = $f['grade'] ?? [];
        $q     = strtolower(trim($q));

        $items = array_values(array_filter($items, function ($p) use ($cat, $size, $grade, $q) {
            return (! $cat   || in_array($p['cat'], $cat))
                && (! $size  || in_array($p['size'], $size))
                && (! $grade || in_array($p['grade'], $grade))
                && (! $q     || str_contains(strtolower($p['name'] . ' ' . $p['brand']), $q));
        }));

        if ($sort === 'terendah') {
            usort($items, fn($a, $b) => $a['price'] <=> $b['price']);
        } elseif ($sort === 'tertinggi') {
            usort($items, fn($a, $b) => $b['price'] <=> $a['price']);
        }

        return $items;
    }

    public function others(string $exclude, int $n): array
    {
        $order = ['blue-ethnic-tenun-vest', 'red-ruffled-camisole', 'high-waist-khaki', 'elegant-black-cape-dress', 'classic-beige-waistcoat'];
        $out = [];
        foreach ($order as $s) {
            if ($s !== $exclude && count($out) < $n) {
                $out[] = $this->find($s);
            }
        }
        return $out;
    }
}