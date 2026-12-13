<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('koleksi', 'Collection::index');
$routes->get('produk/(:segment)', 'Product::show/$1');
$routes->get('tentang', 'Page::about');
$routes->get('kurasi', 'Page::curation');

// Autentikasi
$routes->get('masuk', 'Auth::login');
$routes->post('masuk', 'Auth::attemptLogin');
$routes->get('daftar', 'Auth::register');
$routes->post('daftar', 'Auth::attemptRegister');
$routes->post('keluar', 'Auth::logout');

// Akun (tamu / member)
$routes->get('akun', 'Account::index');
$routes->post('akun/lacak', 'Account::track');

// ==========================================
// AKUN PENGGUNA TERDAFTAR
// ==========================================

$routes->group('', ['filter' => 'auth:pembeli'], static function ($routes) {

    // Dashboard akun
    $routes->get('akun', 'Account::dashboard');

    // Update profil
    $routes->post('akun/pengaturan/profil', 'Account::updateProfile');

    // Update password
    $routes->post('akun/pengaturan/password', 'Account::updatePassword');

    // Logout
    $routes->post('logout', 'Auth::logout');

});

// Wishlist toggle (tamu otomatis diarahkan ke login)
$routes->post('wishlist/toggle', 'Wishlist::toggle');

// Keranjang (tamu boleh)
$routes->get('keranjang', 'Cart::index');
$routes->get('keranjang/demo', 'Cart::demo');
$routes->post('keranjang/tambah', 'Cart::add');
$routes->post('keranjang/hapus/(:segment)', 'Cart::remove/$1');
$routes->post('keranjang/wishlist/(:segment)', 'Cart::wishlist/$1');
$routes->post('keranjang/checkout', 'Cart::toCheckout');

// Checkout (wajib login)
$routes->get('checkout', 'Checkout::index', ['filter' => 'auth']);
$routes->post('checkout/proses', 'Checkout::process', ['filter' => 'auth']);
$routes->get('selesai/(:segment)', 'Order::show/$1');
$routes->post('checkout/process', 'Checkout::process');
$routes->get('checkout-success/(:segment)', 'Checkout::success/$1');

// Area member (wajib login)
$routes->group('', ['filter' => 'auth:member'], static function ($routes) {
    // profil & pengaturan
    $routes->get('akun/profil', 'Account::editProfile');
    $routes->post('akun/profil', 'Account::saveProfile');
    $routes->get('akun/pengaturan', 'Account::settings');
    $routes->post('akun/sandi', 'Account::savePassword');
    $routes->post('akun/notifikasi', 'Account::saveNotifications');
    $routes->post('akun/privasi', 'Account::savePrivacy');
    $routes->get('akun/data', 'Account::exportData');
    $routes->post('akun/hapus', 'Account::deleteAccount');
    $routes->post('akun/avatar', 'Account::avatar');
    $routes->post('akun/avatar/hapus', 'Account::removeAvatar');

    // alamat
    $routes->get('akun/alamat', 'Account::addresses');
    $routes->get('akun/alamat/tambah', 'Account::addAddress');
    $routes->post('akun/alamat', 'Account::saveAddress');
    $routes->get('akun/alamat/(:num)/ubah', 'Account::editAddress/$1');
    $routes->post('akun/alamat/(:num)/ubah', 'Account::updateAddress/$1');
    $routes->post('akun/alamat/hapus/(:num)', 'Account::deleteAddress/$1');
    $routes->post('akun/alamat/utama/(:num)', 'Account::primaryAddress/$1');

    // wishlist
    $routes->get('wishlist', 'Wishlist::index');
    $routes->post('wishlist/hapus/(:segment)', 'Wishlist::remove/$1');
    $routes->post('wishlist/pindah/(:segment)', 'Wishlist::toCart/$1');

    // pesanan
    $routes->get('pesanan', 'Pesanan::index');
    $routes->get('pesanan/(:segment)', 'Pesanan::show/$1');
    $routes->get('pesanan/(:segment)/invoice', 'Pesanan::invoice/$1');
    $routes->post('pesanan/(:segment)/beli-lagi', 'Pesanan::rebuy/$1');
});