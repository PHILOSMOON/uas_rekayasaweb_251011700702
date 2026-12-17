# TokoLokal - Toko Online UMKM (`uas_rekayasaweb_251011700702`)

Proyek UAS Mata Kuliah Rekayasa Web, Program Studi Sistem Informasi S-1, Universitas Pamulang (Semester Gasal 2026/2027).

- NIM: `251011700702` (digit terakhir: `2`)
- Tema: TokoLokal - Toko Online UMKM
- Entitas: `users`, `kategori`, `produk`, `pelanggan`, `pesanan`, `detail_pesanan`
- Role: `admin`, `pelanggan`
- Upload berkas: Foto produk (JPG/PNG, maks. 2 MB) lewat Laravel Storage disk `public`
- Aturan bisnis: Checkout memakai `DB::transaction`, stok berkurang otomatis dan ditolak kalau stok tidak cukup, total harga dihitung di server (bukan dari input user).

## Daftar Fitur

1. **Database dan Model Eloquent**
   - 6 tabel utama (`users`, `kategori`, `produk`, `pelanggan`, `pesanan`, `detail_pesanan`) plus tabel bawaan Laravel (`personal_access_tokens`, `sessions`, `cache`, `jobs`).
   - Relasi model (`hasOne`, `hasMany`, `belongsTo`, `belongsToMany`, `hasManyThrough`) dan eager loading `with()` supaya tidak kena N+1 query.
   - Factory dan seeder untuk akun admin, 10 pelanggan, 6 kategori, 24 produk, dan 10 pesanan awal.
   - File ERD disimpan di `docs/erd.png`.

2. **Autentikasi, Multi-Role, dan Keamanan**
   - Register (otomatis menjadi `pelanggan`), login (redirect sesuai role), dan logout di `app/Http/Controllers/AuthController.php`.
   - Pembatasan akses lewat middleware `EnsureRole` (`role:admin` / `role:pelanggan`), Gate `kelola-toko` di `AppServiceProvider.php`, dan `PesananPolicy.php`. Akses yang tidak berhak dibalas `403`.
   - Pembatasan percobaan login 5 kali per menit (`throttle:login`).

3. **CRUD, Blade, Upload File, dan Checkout**
   - Layout utama `resources/views/layouts/app.blade.php` dengan menu berbeda untuk admin dan pelanggan, plus partial pesan `resources/views/partials/alerts.blade.php`.
   - CRUD lengkap dengan pencarian dan pagination memakai resource controller di `app/Http/Controllers/Admin/KategoriController.php` dan `app/Http/Controllers/Admin/ProdukController.php`.
   - Pengelolaan pesanan admin (`Admin\PesananController`) dan checkout pelanggan (`Pelanggan\PesananController`).
   - Validasi memakai Form Request dengan pesan bahasa Indonesia (`KategoriRequest`, `ProdukRequest`, `CheckoutRequest`) dan `old()`.
   - Upload foto produk disimpan dengan nama unik UUID, dan foto lama langsung dihapus saat update atau hapus produk.
   - Logika checkout dan pembatalan pesanan memakai `DB::transaction` di `app/Services/CheckoutService.php`.

4. **RESTful API (`/api/v1`) dan Integrasi Dashboard**
   - Endpoint RESTful di `routes/api.php` memakai autentikasi Sanctum dan API Resource (`ProdukResource`, `PesananResource`, `ApiCollection`) dengan format JSON `{success, message, data}`.
   - Halaman dashboard admin dan pelanggan memanggil `/api/v1/pesanan` dan `/api/v1/produk` lewat `fetch()`, lengkap dengan indikator loading dan pesan error.
   - Koleksi Postman berisi 12 request beserta contoh respons ada di `docs/TokoLokal.postman_collection.json`.

5. **Testing, Debugging, dan Deployment**
   - 16 test PHPUnit (Feature & Unit test dengan `RefreshDatabase`) yang semuanya lulus.

## Analisis Keamanan

| Aspek | Penanganan | Lokasi Kode |
|---|---|---|
| CSRF | Semua form memakai `@csrf` dan meta `csrf-token` di layout utama. | `resources/views/layouts/app.blade.php`, `resources/views/auth/*.blade.php`, `resources/views/admin/**/*.blade.php`, `resources/views/pelanggan/**/*.blade.php` |
| XSS | Output Blade memakai `{{ }}`. Data API di JS dirender pakai `textContent`, bukan `innerHTML`. | `resources/views/**/*.blade.php`, `resources/views/admin/dashboard.blade.php`, `resources/views/pelanggan/dashboard.blade.php` |
| SQL Injection | Query memakai Eloquent dan query builder berparameter (`where`, `like`, `whereIn`). | `app/Http/Controllers/HomeController.php`, `app/Models/Produk.php`, `app/Services/CheckoutService.php` |
| Password Hash | Cast `'password' => 'hashed'` (bcrypt) pada model `User` dan dicek lewat `Auth::attempt()` / `Hash::check()`. | `app/Models/User.php`, `app/Http/Controllers/AuthController.php`, `app/Http/Controllers/Api/V1/AuthApiController.php` |
| Mass Assignment | `User` hanya membuka `name`, `email`, `password` di `#[Fillable]`; `role` diisi eksplisit di server. | `app/Models/User.php`, `app/Http/Controllers/AuthController.php`, `app/Models/Pesanan.php` |
| Brute Force | `throttle:login` (5x/menit per email dan IP) di route login web/API, dan `throttle:api` (60x/menit). | `app/Providers/AppServiceProvider.php`, `routes/web.php`, `routes/api.php` |
| Security Header | Header `X-Frame-Options`, `X-Content-Type-Options`, dan `Referrer-Policy`. | `app/Http/Middleware/SecurityHeaders.php`, `bootstrap/app.php` |

## Cara Instalasi Lokal (XAMPP + MySQL/SQLyog)

1. Pastikan sudah terpasang PHP >= 8.2 (diuji di 8.5.10), Composer, MySQL (XAMPP), dan Git.
2. Masuk ke folder proyek dan install dependency:
   ```bash
   cd uas_rekayasaweb_251011700702
   composer install
   ```
3. Salin `.env.example` menjadi `.env` lalu generate key:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   Sesuaikan koneksi MySQL di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=uas_rekayasaweb_251011700702
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Buat database `uas_rekayasaweb_251011700702` di SQLyog atau phpMyAdmin.
5. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate:fresh --seed
   ```
6. Buat link storage publik:
   ```bash
   php artisan storage:link
   ```
   Kalau di Windows muncul `Access is denied`, jalankan `cmd /c "mklink /J public\storage storage\app\public"`.
7. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
   Buka lewat browser di alamat server lokal yang muncul.

## Akun Uji

| Role | Email | Password | Halaman Awal |
|---|---|---|---|
| Admin | `admin@tokolokal.test` | `password` | `/admin/dashboard` |
| Pelanggan | `pelanggan@tokolokal.test` | `password` | `/dashboard` |

## Hasil Automated Test

Menjalankan `php artisan test` menghasilkan **16 tests passed (103 assertions)** dengan `RefreshDatabase`:
- `ExampleTest`: akses halaman katalog utama.
- `AuthAndRoleTest`: proteksi role saat registrasi, redirect login per role, akses terlarang `403`, rate limiting login `429`, dan escaping XSS Blade.
- `ProdukCrudAndUploadTest`: CRUD produk, upload foto PNG unik, penghapusan foto lama saat update/delete, dan validasi format file bahasa Indonesia.
- `CheckoutBusinessRuleTest`: pengurangan stok dalam transaksi, perhitungan total di server, dan rollback saat stok kurang.
- `ApiEndpointTest`: login token Sanctum, `401` tanpa token, `403` role pelanggan, CRUD produk API (`200`, `201`, `404`, `422`), dan checkout API.
- `ModelAndQueryTest`: helper `isAdmin()` dan pengecekan query eager loading supaya tidak terjadi N+1.

## Catatan Debugging

1. **Link `public/storage` gagal dibuat di Windows (`Access is denied`)**
   - Gejala: Perintah `php artisan storage:link` gagal dengan pesan `Access is denied.`, sehingga folder `public/storage` tidak terbuat dan foto upload tidak bisa dibuka.
   - Penyebab: Pembuatan symbolic link di Windows tanpa akses Administrator ditolak oleh sistem.
   - Perbaikan: Membuat directory junction dengan `cmd /c "mklink /J public\storage storage\app\public"`.

2. **`ExampleTest` error 500 (`no such table: produk`)**
   - Gejala: Saat awal menjalankan `php artisan test`, `ExampleTest` gagal `500` dan tercatat di `storage/logs/laravel.log` error `SQLSTATE[HY000]: General error: 1 no such table: produk`.
   - Penyebab: Route `/` sudah diarahkan ke `HomeController@index` yang membaca tabel `produk`, tetapi `RefreshDatabase` di `tests/Feature/ExampleTest.php` belum diaktifkan.
   - Perbaikan: Menambahkan `use RefreshDatabase;` dan data dummy `Kategori` serta `Produk` di `ExampleTest`.

3. **Potensi error 500 pada logout API session dan hapus data berelasi**
   - Gejala: Memanggil `/api/v1/logout` lewat cookie session SPA atau menghapus kategori/produk yang masih terhubung ke data lain bisa memicu error 500 (`TransientToken::delete()` tidak ada, atau constraint foreign key `restrictOnDelete`).
   - Penyebab: Di mode stateful Sanctum, `currentAccessToken()` mengembalikan `TransientToken` yang tidak punya method `delete()`, sedangkan relasi `restrictOnDelete()` menolak penghapusan di level SQL.
   - Perbaikan: Mengecek `method_exists($token, 'delete')` di `AuthApiController::logout`, serta mengecek `exists()` sebelum menghapus pada `KategoriController`, `ProdukController`, dan `ProdukApiController`.

4. **Fetch API di dashboard mengembalikan `401` saat memakai port selain 8000**
   - Gejala: Panel pesanan live di dashboard sempat menampilkan error `401 Tidak terautentikasi` ketika dijalankan di port berbeda dari `127.0.0.1:8000` meskipun user sudah login.
   - Penyebab: Konfigurasi `config/sanctum.php` belum mengaktifkan `Sanctum::currentRequestHost()`, jadi session cookie tidak dikenali sebagai request stateful pada host/port yang sedang aktif.
   - Perbaikan: Mempublish `config/sanctum.php` dan mengaktifkan `Sanctum::currentRequestHost()` pada daftar `stateful`.

## Konfigurasi Produksi

Templat konfigurasi produksi disiapkan di `.env.production.example` (`APP_ENV=production`, `APP_DEBUG=false`, `LOG_LEVEL=warning`, `SESSION_ENCRYPT=true`, `SESSION_SECURE_COOKIE=true`).

Langkah rilis di server:
```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate --force
php artisan migrate --force
php artisan storage:link
php artisan optimize
```
Pastikan document root web server mengarah ke folder `public/` dan folder `storage/` serta `bootstrap/cache/` punya izin tulis. Proses `config:cache`, `route:cache`, dan `view:cache` sudah diuji berjalan tanpa error.

## Catatan Penggunaan AI

Bantuan AI (Gemini) dipakai sebagai referensi penyusunan struktur kode, pembuatan test PHPUnit, dan perapihan dokumentasi pada proyek ini.
