
# RELOKA

**Preloved Fashion Store**

Reloka adalah website e-commerce yang menyediakan berbagai pilihan pakaian preloved dengan pengalaman belanja yang praktis, nyaman, dan mudah digunakan.

## Tentang Proyek

Reloka dikembangkan sebagai platform penjualan pakaian preloved yang memungkinkan pengguna melihat koleksi produk, memilih produk, menyimpan produk favorit, dan melakukan pemesanan melalui website.

## Fitur

- Beranda dan katalog produk
- Kategori produk
- Detail produk
- Keranjang belanja
- Wishlist
- Registrasi dan login pengguna
- Pengelolaan akun pengguna
- Alamat pengiriman
- Checkout dan pemesanan
- Riwayat pesanan
- Detail pesanan dan invoice

## Teknologi

- PHP
- CodeIgniter 4
- MySQL / MariaDB
- HTML
- CSS
- JavaScript
- Composer

## Persyaratan

- PHP 8.2 atau lebih baru
- Composer
- MySQL atau MariaDB
- Web server (Laragon)

## Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/yanxiran/reloka.git
   ```

2. Masuk ke folder proyek:

   ```bash
   cd reloka
   ```

3. Install dependensi:

   ```bash
   composer install
   ```

4. Salin `.env.example` menjadi `.env`.

5. Sesuaikan konfigurasi database pada `.env`.

6. Buat database dengan nama `reloka` melalui MySQL.

7. Jalankan aplikasi:

   ```bash
   php spark serve
   ```

8. Buka alamat:

   ```text
   http://localhost:8080
   ```

## Konfigurasi Database

Pastikan database sudah dibuat dan konfigurasi koneksi pada `.env` sudah sesuai dengan lingkungan lokal.

Jika proyek menggunakan migration atau seeder, jalankan sesuai kebutuhan proyek.

## Catatan

- File `.env` tidak disertakan dalam repository.
- Data pengguna dan informasi sensitif tidak boleh dipublikasikan.
- Database lokal tidak otomatis ikut tersedia ketika repository di-clone.

## Pengembang

Reloka — Preloved Fashion Store.
