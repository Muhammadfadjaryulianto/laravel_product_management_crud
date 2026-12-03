# Manajemen Produk — Technical Test Web Development (Aksesmu)

Aplikasi CRUD data produk dengan Laravel, Blade, dan Tailwind CSS.

## Teknologi
- Laravel 13 (PHP 8.4 atau lebih baru; diuji dengan PHP 8.5)
- Tailwind CSS 4 (Vite)
- MySQL 8

## Fitur
- Daftar produk dalam tabel (terbaru di atas)
- Tambah dan edit produk dengan validasi (Form Request)
- Hapus produk dengan dialog konfirmasi
- Seeder 5 produk contoh

## Struktur data `products`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | primary key, auto increment |
| name | varchar(100) | wajib |
| description | text | opsional |
| price | decimal(10,2) | wajib, 0 sampai 99.999.999,99 |
| stock | integer | wajib, default 0 |
| created_at, updated_at | timestamp | |

## Menjalankan di lokal
```bash
git clone https://github.com/Muhammadfadjaryulianto/laravel_product_management_crud.git
cd laravel_product_management_crud
composer install
cp .env.example .env
php artisan key:generate
```
Buat database MySQL (misalnya `laravel_products`), lalu isi `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`. Kemudian:
```bash
php artisan migrate --seed
npm install && npm run build
composer run dev
```
Buka `http://localhost:8000`.

## Pengujian
```bash
php artisan test
```
Tes memakai SQLite in-memory, sehingga tidak menyentuh database MySQL.

## Keputusan desain
- **Form Request** memisahkan validasi dari controller.
- **Route resource** tanpa `show`, karena halaman detail tidak diminta.
- **`$fillable`** di model untuk melindungi dari mass assignment.
- **Cast `decimal:2`** agar harga tidak kehilangan presisi.
- Tidak ada autentikasi, karena di luar cakupan soal.