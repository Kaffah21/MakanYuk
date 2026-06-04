# MakanYu

Aplikasi Laravel untuk pemesanan makanan dan minuman dengan tampilan modern minimalis bertema biru-hijau.

## Fitur

- Landing page modern
- Autentikasi dengan Laravel Breeze
- Katalog menu dan detail item
- Keranjang, checkout mock, dan riwayat pesanan
- Dashboard admin untuk kategori dan menu
- Notifikasi email pesanan
- Tailwind CSS dengan komponen modern

## Jalankan Lokal

```bash
composer install
npm install
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

## Akun Demo

Buat akun baru dari halaman register, lalu buka dashboard dan menu admin.

## Catatan

- Pembayaran masih mock/demo.
- Email pesanan akan dikirim jika konfigurasi mail sudah tersedia.
