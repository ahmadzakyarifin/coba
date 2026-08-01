# Company Profile — DPP GRADASI (Laravel 12 + Blade + Breeze)

Website company profile dinamis: seluruh konten (nama situs, logo, teks, foto, video URL) dikelola lewat Admin Panel, tanpa ubah kode.

## Stack
- Laravel 12, PHP 8.2+
- Blade (server-rendered) + Tailwind CSS (CDN) + Alpine.js + Phosphor Icons
- MariaDB/MySQL
- Laravel Breeze (Blade stack) untuk autentikasi admin

## Struktur
- `app/Models` — Role, User, Setting, Slider, Berita, BeritaTag, Kegiatan, KegiatanTag, KegiatanGallery, Pengurus, PesanKontak, ActivityLog
- `app/Http/Controllers/Admin` — controller panel admin
- `app/Http/Controllers/Public` — controller halaman publik
- `database/migrations` + `database/seeders` — skema & data awal
- `resources/views` — `public/` (halaman publik) & `admin/` (panel admin)

## Akun awal
- Super Admin: `admin@gradasi.org` / `password` (diubah di production)
- Admin: `admin2@gradasi.org` / `password`

## Perintah umum
```bash
composer install
cp .env.example .env   # sesuaikan DB_*
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

## Layout Admin (default Breeze)
Breeze dipasang sesuai paket `laravel/breeze` versi 2.x (Blade stack). Login/reset password memakai `resources/views/auth/*`. Halaman admin memakai layout `layouts/admin` (sidebar GRADASI).

## Catatan
- Semua upload gambar → `storage/app/public` (disk public), akses via `storage:link`.
- Video profil hanya URL eksternal (YouTube/Vimeo embed).
- Soft delete untuk berita, kegiatan, pengurus, slider.
- Konten publik 100% dari database (settings/sliders/berita/kegiatan/pengurus).
