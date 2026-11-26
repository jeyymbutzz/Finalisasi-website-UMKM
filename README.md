# PT Andalas Rasa Sejahtera - Website UMKM

Website dinamis UMKM **Kuliner Olahan Lokal & Minuman Herbal** berbasis Laravel 11/12 dan Bootstrap 5 (CDN).

## Fitur
- Halaman publik: profil usaha, visi & misi, filter kategori, katalog produk, detail produk
- Admin CRUD produk (`/admin/products`) dengan upload gambar dan flash message
- 2 tabel berelasi (`categories` hasMany `products`) dengan eager loading
- Validasi form sisi server, tampilan responsif, seeder lengkap beserta gambar contoh

## Kebutuhan
- PHP >= 8.2 (ekstensi: pdo_sqlite / sqlite3, mbstring, fileinfo)
- Composer

## Instalasi

```bash
git clone https://github.com/jeyymbutzz
/umkm-app.git
cd umkm-app

composer install

cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate

touch database/database.sqlite   # Windows: type nul > database\database.sqlite

php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka http://127.0.0.1:8000 untuk halaman publik dan http://127.0.0.1:8000/admin/products untuk admin.

## Menggunakan MySQL (opsional)
Ubah di `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=umkm_app
DB_USERNAME=root
DB_PASSWORD=
```

Buat database `umkm_app`, lalu jalankan `php artisan migrate:fresh --seed`.

## Mengubah Identitas Usaha
Edit `config/umkm.php` dan `public/images/logo.svg`.

## Catatan
Halaman admin belum memakai autentikasi. Untuk produksi, lindungi route `/admin` dengan login.