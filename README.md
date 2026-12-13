# Modern Navbar & Sidebar Collection

Kumpulan navbar, dock, dan sidebar siap pakai, dibangun dengan Laravel 13, MySQL, dan Filament 5.

## Menjalankan secara lokal

Syarat: PHP 8.2+ (ekstensi `zip` aktif), Composer, Node.js 18+, dan MySQL (Laragon).

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env`, lalu:

```bash
php artisan migrate
php artisan db:seed      # hanya sekali, untuk 14 demo awal
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000` untuk katalog, dan `http://127.0.0.1:8000/admin` untuk panel admin.

Buat akun admin pertama:

```bash
php artisan make:filament-user
```

## Menambah navbar baru

1. Buat ZIP berisi `index.html`, `styles.css`, dan `script.js` langsung di root ZIP (atau di dalam satu folder).
2. Buka `/admin/navbars`, klik **New**.
3. Isi judul, slug (huruf kecil, angka, dan tanda hubung), kategori, dan deskripsi.
4. Upload ZIP di bagian **File Demo**, lalu simpan.

Sistem akan menyalin demo ke `public/demos/<slug>/` dan mengisi kode HTML, CSS, dan JavaScript secara otomatis.

## Mode preview

- **Desktop**: untuk navbar atas, dock, dan island. Atur lebar dan tinggi area preview agar sisi kosong terpotong.
- **Mobile**: untuk sidebar dan menu hamburger. Preview ditampilkan seperti layar HP (390×844).

## Struktur singkat

- `app/Support/DemoImporter.php`: mengekstrak ZIP dan mengisi kode.
- `app/Filament/Resources/Navbars/`: panel admin.
- `public/demos/<slug>/`: file demo yang dibuka iframe.
- `resources/views/`: katalog dan halaman detail.
