# SIPT - Sistem Informasi Produk & Transaksi

Aplikasi web untuk mengelola data produk, mencatat pesanan, dan melihat laporan penjualan toko.

## Teknologi
PHP 8 (PDO), MySQL/MariaDB, HTML, CSS, dan JavaScript tanpa dependensi eksternal.

## Fitur
- Login dengan peran admin dan kasir (hak akses dibedakan, lihat bagian Hak akses)
- Dashboard ringkasan dan grafik
- Kelola produk: tambah, ubah, hapus, cari, pagination
- Pesanan dengan transaksi database dan pengurangan stok otomatis
- Laporan penjualan

## Instalasi
1. Salin folder ke `htdocs` XAMPP
2. Import `schema.sql` melalui phpMyAdmin (membuat database `sipt`)
3. Sesuaikan koneksi di `config.php` bila perlu
4. Buka `http://localhost/sipt`

## Akun bawaan
- admin / admin123
- kasir / kasir123

## Hak akses
| Menu | Admin | Kasir |
|---|---|---|
| Dashboard | Penuh | Tanpa ringkasan omzet |
| Produk | Tambah, ubah, hapus, cari | Lihat dan cari |
| Pesanan | Ya | Ya |
| Laporan penjualan | Ya | Tidak (dialihkan ke Dashboard) |
