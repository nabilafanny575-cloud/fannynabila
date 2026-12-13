# Fannystore — Aplikasi E-Commerce PHP Native

## Menjalankan aplikasi

1. Pastikan PHP 8+, MySQL, dan server web (misalnya XAMPP) tersedia.
2. Impor `database.sql` melalui phpMyAdmin atau jalankan `mysql -u root -p < database.sql`.
3. Sesuaikan host, username, password, dan nama database di bagian awal `koneksi.php`.
4. Letakkan folder ini di document root server (contohnya `htdocs/fannystore`) atau jalankan dari folder ini dengan `php -S localhost:8000`.
5. Buka `http://localhost:8000` dan gunakan `admin.php` untuk mengelola katalog.

## File utama

- `index.php` — katalog dan pencarian produk.
- `keranjang.php` — pengelolaan isi keranjang.
- `checkout.php` — data pembeli, pembuatan pesanan, dan pengurangan stok.
- `nota.php` — bukti transaksi yang dapat dicetak.
- `admin.php` — CRUD produk dan daftar pesanan masuk.
- `database.sql` — skema dan delapan contoh produk.
- `assets/style.css` — gaya antarmuka responsif.

Query data menggunakan prepared statements; keluaran teks di-escape dan form perubahan data memakai token CSRF. Untuk toko yang dipasang di internet, tambahkan autentikasi admin sebelum membuka `admin.php` bagi publik dan gunakan konfigurasi kredensial database yang sesuai.
