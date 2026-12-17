# TokoLokal – Toko Online UMKM (`uas_rekayasaweb_251011700702`)

Proyek Ujian Akhir Semester (UAS) Mata Kuliah **Rekayasa Web** – Program Studi Sistem Informasi S-1, Universitas Pamulang (Semester Gasal 2026/2027).

- **NIM**: `251011700702` (Digit terakhir: `2`)
- **Tema Aplikasi**: **TokoLokal – Toko Online UMKM**
- **Entitas Utama**: `users`, `kategori`, `produk`, `pelanggan`, `pesanan`, `detail_pesanan`
- **Role Pengguna**: `admin`, `pelanggan`
- **Berkas Unggahan**: Foto produk (`JPG`/`PNG`, maks. `2 MB`, disimpan pada disk `public` Laravel Storage dengan nama unik UUID)
- **Aturan Bisnis Khusus**: Checkout memakai `DB::transaction` (dengan `lockForUpdate`), stok produk berkurang otomatis dan pesanan ditolak apabila stok tidak cukup (rollback menyeluruh), serta total harga dan subtotal dihitung sepenuhnya di server berdasarkan harga produk di database (bukan dari input pengguna).

---

## Daftar Fitur

1. **Basis Data & Eloquent ORM (Tugas 1)**
   - 6 tabel inti (`users`, `kategori`, `produk`, `pelanggan`, `pesanan`, `detail_pesanan`) + tabel pendukung Laravel (`personal_access_tokens`, `sessions`, `cache`, `jobs`).
   - Relasi lengkap (`hasOne`, `hasMany`, `belongsTo`, `belongsToMany`, `hasManyThrough`) dan *eager loading* (`with`) untuk mencegah *N+1 query*.
   - Factory & Seeder otomatis menghasilkan akun admin, 10 akun pelanggan, 6 kategori, 24 produk, dan 10 pesanan contoh.
   - ERD tersimpan di [`docs/erd.png`](docs/erd.png) dan [`docs/erd.svg`](docs/erd.svg).

2. **Autentikasi, Otorisasi Multi-Role, & Keamanan (Tugas 2)**
   - Registrasi (otomatis sebagai `pelanggan`), login (redirect sesuai role), dan logout (`AuthController`).
   - Middleware kustom [`EnsureRole`](app/Http/Middleware/EnsureRole.php) (`role:admin`, `role:pelanggan`) serta [`PesananPolicy`](app/Policies/PesananPolicy.php) & Gate `kelola-toko` pada [`AppServiceProvider`](app/Providers/AppServiceProvider.php) — akses tidak sah menghasilkan respons **HTTP 403**.
   - Pembatasan percobaan login (*rate limiting*) 5 kali/menit per email + IP (`throttle:login`).

3. **Modul Inti CRUD, Upload Berkas, & Aturan Bisnis (Tugas 3)**
   - Layout induk Blade ([`resources/views/layouts/app.blade.php`](resources/views/layouts/app.blade.php)) dengan navigasi dinamis sesuai role dan partial notifikasi ([`resources/views/partials/alerts.blade.php`](resources/views/partials/alerts.blade.php)).
   - CRUD lengkap (*index* dengan *pagination* & pencarian, *create*, *show*, *edit*, *delete*) menggunakan *resource controller* pada [`KategoriController`](app/Http/Controllers/Admin/KategoriController.php) dan [`ProdukController`](app/Http/Controllers/Admin/ProdukController.php), ditambah pengelolaan pesanan Admin ([`Admin\PesananController`](app/Http/Controllers/Admin/PesananController.php)) dan Checkout Pelanggan ([`Pelanggan\PesananController`](app/Http/Controllers/Pelanggan/PesananController.php)).
   - Validasi dengan Form Request berbahasa Indonesia ([`KategoriRequest`](app/Http/Requests/KategoriRequest.php), [`ProdukRequest`](app/Http/Requests/ProdukRequest.php), [`CheckoutRequest`](app/Http/Requests/CheckoutRequest.php)) dan `old()` input.
   - Upload foto produk memakai `Storage::disk('public')` dengan nama unik UUID; foto lama otomatis dihapus saat produk diperbarui atau dihapus.
   - Logika checkout transaksional pada [`CheckoutService`](app/Services/CheckoutService.php).

4. **RESTful API Sanctum & Integrasi Dashboard (Tugas 4)**
   - Endpoint API pada [`routes/api.php`](routes/api.php) dengan prefiks `/api/v1` menggunakan autentikasi token Laravel Sanctum dan API Resource ([`ProdukResource`](app/Http/Resources/ProdukResource.php), [`PesananResource`](app/Http/Resources/PesananResource.php), [`ApiCollection`](app/Http/Resources/ApiCollection.php)) dengan format JSON konsisten (`success`, `message`, `data`) dan status HTTP `200`, `201`, `401`, `403`, `404`, `422`.
   - Dashboard Admin ([`resources/views/admin/dashboard.blade.php`](resources/views/admin/dashboard.blade.php)) dan Dashboard Pelanggan ([`resources/views/pelanggan/dashboard.blade.php`](resources/views/pelanggan/dashboard.blade.php)) memanggil endpoint `/api/v1/pesanan` dan `/api/v1/produk` melalui `fetch()`, lengkap dengan indikator pemuatan (*spinner*) dan penanganan galat.
   - Koleksi Postman berisi 12 request beserta contoh respons tersimpan di [`docs/TokoLokal.postman_collection.json`](docs/TokoLokal.postman_collection.json).

5. **Pengujian Otomatis, Debugging, & Deployment (Tugas 5)**
   - 16 *automated test* (PHPUnit Feature & Unit Test dengan `RefreshDatabase`) mencakup login, otorisasi role, proteksi keamanan, CRUD + upload file, aturan bisnis checkout, N+1 *eager loading*, dan seluruh endpoint API.

---

## Analisis Keamanan Aplikasi

| Ancaman / Kontrol | Implementasi di TokoLokal | Letak Kode |
|---|---|---|
| **CSRF (Cross-Site Request Forgery)** | Seluruh form HTML menyertakan direktif `@csrf` dan meta tag `csrf-token` di layout induk; divalidasi otomatis oleh grup middleware `web`. | `resources/views/layouts/app.blade.php`, `resources/views/auth/*.blade.php`, `resources/views/admin/**/*.blade.php`, `resources/views/pelanggan/**/*.blade.php` |
| **XSS (Cross-Site Scripting)** | Seluruh output dinamis di Blade dicetak dengan sintaks `{{ ... }}` yang otomatis memanggil `htmlspecialchars()`. Pada integrasi API dashboard, rendering DOM menggunakan `element.textContent` (bukan `innerHTML`). | Seluruh berkas `resources/views/**/*.blade.php`, `resources/views/admin/dashboard.blade.php`, `resources/views/pelanggan/dashboard.blade.php` |
| **SQL Injection** | Seluruh kueri memakai Eloquent ORM dan *query builder* berparameter (`where`, `like`, `whereIn`), tidak pernah menyambung input mentah ke SQL string. | `app/Http/Controllers/HomeController.php`, `app/Models/Produk.php` (`scopeCari`), `app/Services/CheckoutService.php` |
| **Password Hashing** | Kolom `password` pada model `User` memakai cast `'password' => 'hashed'` (bcrypt) dan verifikasi lewat `Auth::attempt()` / `Hash::check()`. | `app/Models/User.php`, `app/Http/Controllers/AuthController.php`, `app/Http/Controllers/Api/V1/AuthApiController.php` |
| **Mass Assignment** | Model `User` memakai `#[Fillable(['name', 'email', 'password'])]` dan sengaja tidak memasukkan `role`. Nilai `role` di-assign eksplisit di server (`User::ROLE_PELANGGAN`). Model lain juga membatasi `$fillable`. | `app/Models/User.php`, `app/Http/Controllers/AuthController.php`, `app/Models/Pesanan.php` |
| **Brute Force (Rate Limiting)** | Route `POST /login` dan `POST /api/v1/login` dibatasi `throttle:login` (5 percobaan/menit per kombinasi `email\|IP`), dan seluruh API dibatasi `throttle:api` (60 req/menit). | `app/Providers/AppServiceProvider.php`, `routes/web.php`, `routes/api.php` |
| **Security Headers** | Menambahkan header `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, dan `Referrer-Policy`. | `app/Http/Middleware/SecurityHeaders.php`, `bootstrap/app.php` |

---

## Langkah Instalasi Lokal (XAMPP + MySQL/SQLyog)

1. **Prasyarat**: PHP `>= 8.2` (diuji pada PHP `8.5.10`), Composer `>= 2.x`, MySQL/MariaDB (XAMPP), dan Git.
2. **Clone / masuk ke direktori proyek**:
   ```bash
   cd uas_rekayasaweb_251011700702
   composer install
   ```
3. **Salin dan atur `.env`**:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   Pastikan konfigurasi database MySQL pada `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=uas_rekayasaweb_251011700702
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Buat database** `uas_rekayasaweb_251011700702` melalui SQLyog / phpMyAdmin (`utf8mb4_unicode_ci`).
5. **Jalankan migrasi dan seeder**:
   ```bash
   php artisan migrate:fresh --seed
   ```
6. **Hubungkan storage publik** (agar foto produk yang diunggah tampil di browser):
   ```bash
   php artisan storage:link
   ```
   *(Catatan Windows non-admin: bila `storage:link` mengalami `Access is denied`, jalankan `cmd /c "mklink /J public\storage storage\app\public"`).*
7. **Jalankan server pengembangan**:
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000`.

---

## Akun Uji Setiap Role

| Role | Email | Password | Dashboard |
|---|---|---|---|
| **Admin** | `admin@tokolokal.test` | `password` | `/admin/dashboard` |
| **Pelanggan** | `pelanggan@tokolokal.test` | `password` | `/dashboard` |

---

## Hasil Automated Test

Jalankan seluruh pengujian menggunakan:
```bash
php artisan test
```
Hasil pengujian terbaru: **16 tests passed (103 assertions)** menggunakan SQLite `:memory:` (`RefreshDatabase`), mencakup:
- `Tests\Feature\ExampleTest`: halaman katalog `/` (`200 OK`).
- `Tests\Feature\AuthAndRoleTest`: registrasi anti *privilege escalation*, login redirect sesuai role, penolakan akses tidak sah (`403`) lewat middleware & Policy, *rate limiting* login (`429`), dan *XSS escaping* Blade.
- `Tests\Feature\ProdukCrudAndUploadTest`: CRUD produk, upload foto PNG valid dengan nama unik, penghapusan foto lama saat update & delete, serta penolakan berkas non-gambar dengan pesan validasi bahasa Indonesia.
- `Tests\Feature\CheckoutBusinessRuleTest`: checkout `DB::transaction`, pengurangan stok otomatis, kalkulasi total di server (mengabaikan manipulasi input), dan rollback otomatis bila stok kurang.
- `Tests\Feature\ApiEndpointTest`: autentikasi token Sanctum (`/api/v1/login`, `/api/v1/me`), penolakan `401` tanpa token, otorisasi `403` role pelanggan, CRUD produk API (`200`, `201`, `404`, `422`), dan endpoint `/api/v1/checkout`.
- `Tests\Unit\ModelAndQueryTest`: helper role `User::isAdmin()` dan verifikasi *eager loading* pesanan mencegah *N+1 query* (konstan <= 5 kueri).

---

## Catatan Debugging (Temuan & Perbaikan)

1. **Tautan `public/storage` Gagal Dibuat di Windows (`Access is denied`)**
   - **Gejala**: Perintah `php artisan storage:link` menampilkan galat `Access is denied.` sehingga folder `public/storage` tidak terbentuk dan berkas foto produk yang diunggah berpotensi gagal diakses (`404`).
   - **Penyebab**: Pembuatan *symbolic link* (`mklink`) di Windows tanpa hak Administrator/Developer Mode ditolak oleh sistem operasi.
   - **Perbaikan**: Membuat *directory junction* dengan `cmd /c "mklink /J public\storage storage\app\public"` dan memverifikasi folder target terhubung ke `storage\app\public`.

2. **Test Bawaan `ExampleTest` Gagal HTTP 500 (`no such table: produk`)**
   - **Gejala**: Saat menjalankan `php artisan test`, `ExampleTest` gagal dengan status `500` dan tercatat di `storage/logs/laravel.log` pesan `PDOException: SQLSTATE[HY000]: General error: 1 no such table: produk`.
   - **Penyebab**: Route `/` diarahkan ke `HomeController@index` yang mengakses tabel `produk`, namun pada `tests/Feature/ExampleTest.php` trait `RefreshDatabase` belum diaktifkan sehingga tabel belum dimigrasi pada database pengujian `:memory:`.
   - **Perbaikan**: Mengaktifkan `use RefreshDatabase;` dan membuat data awal `Kategori` + `Produk` di `ExampleTest`, sehingga `GET /` lulus dengan status `200`.

3. **Potensi Galat 500 pada API Logout Session (`TransientToken`) & Penghapusan Data Berelasi (`restrictOnDelete`)**
   - **Gejala**: Saat memanggil `/api/v1/logout` menggunakan sesi cookie SPA atau menghapus kategori/produk yang sudah dipakai pada produk/riwayat pesanan, berisiko memunculkan galat server (`Call to undefined method TransientToken::delete()` atau SQL `Integrity constraint violation` 500).
   - **Penyebab**: Pada mode stateful SPA Sanctum, `currentAccessToken()` mengembalikan `TransientToken` yang tidak memiliki method `delete()`, dan *foreign key* `restrictOnDelete()` melempar `QueryException` jika data masih direferensikan.
   - **Perbaikan**: Menambahkan pengecekan `method_exists($token, 'delete')` pada [`AuthApiController::logout`](app/Http/Controllers/Api/V1/AuthApiController.php) serta validasi relasi `exists()` pada [`KategoriController::destroy`](app/Http/Controllers/Admin/KategoriController.php), [`ProdukController::destroy`](app/Http/Controllers/Admin/ProdukController.php), dan [`ProdukApiController::destroy`](app/Http/Controllers/Api/V1/ProdukApiController.php) agar mengembalikan pesan galat terstruktur (`422` / *flash error*).

4. **Dashboard API `fetch('/api/v1/pesanan')` Mengembalikan `401` pada Port Selain `:8000`**
   - **Gejala**: Saat dashboard Admin/Pelanggan dibuka pada port kustom (mis. `:8099`) atau host selain `127.0.0.1:8000`, panel pesanan dari API menampilkan pesan `401 Tidak terautentikasi. Sertakan token Bearer yang valid.` walaupun pengguna sudah login.
   - **Penyebab**: Konfigurasi bawaan `config/sanctum.php` belum mengaktifkan `Sanctum::currentRequestHost()`, sehingga *cookie session* tidak dianggap *stateful* untuk host/port aktif.
   - **Perbaikan**: Mempublikasikan [`config/sanctum.php`](config/sanctum.php) dan mengaktifkan `Sanctum::currentRequestHost()` di daftar `stateful`, sehingga `fetch('/api/v1/pesanan')` berhasil memuat data dengan status `200`.

---

## Konfigurasi & Panduan Deployment Produksi

Aplikasi telah dilengkapi templat konfigurasi produksi di [`.env.production.example`](.env.production.example) dan telah diverifikasi proses *caching* konfigurasinya (`config:cache`, `route:cache`, `view:cache` berhasil tanpa galat).

Langkah rilis ke server produksi / VPS (atau layanan *free hosting* seperti Laravel Cloud / Railway / Render / Shared Hosting cPanel):

1. Salin berkas proyek ke server dan pasang dependensi tanpa *dev-dependencies*:
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
2. Gunakan pengaturan dari `.env.production.example` sebagai `.env` di server produksi:
   - `APP_ENV=production`
   - `APP_DEBUG=false` (wajib dimatikan agar jejak galat tidak bocor ke publik)
   - `LOG_LEVEL=warning`
   - `SESSION_ENCRYPT=true` dan `SESSION_SECURE_COOKIE=true` (saat memakai HTTPS)
   - Isi kredensial database produksi (`DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) dan `APP_URL`.
3. Generate key & migrasi database produksi:
   ```bash
   php artisan key:generate --force
   php artisan migrate --force
   php artisan storage:link
   ```
4. Optimalkan cache konfigurasi, route, dan view:
   ```bash
   php artisan optimize
   ```
5. Arahkan *DocumentRoot* Web Server (Nginx/Apache) ke direktori `public/` dan pastikan direktori `storage/` serta `bootstrap/cache/` dapat ditulis oleh *user* web server (`www-data`).

---

## Catatan Penggunaan Alat Bantu AI (Sesuai Petunjuk Soal Poin 5)

Pengembangan proyek ini dibantu oleh **Asisten AI (Antigravity / Gemini)** pada seluruh tahapan perancangan dan implementasi (Tugas 1–5): penyusunan migrasi, model Eloquent, seeder, middleware & policy keamanan, controller CRUD + upload file, layanan transaksi checkout (`CheckoutService`), RESTful API Sanctum + koleksi Postman, integrasi `fetch()` pada dashboard, penulisan *automated test* PHPUnit, proses debugging, serta penyusunan dokumentasi `README.md` dan diagram ERD. Seluruh kode telah diuji, diverifikasi, dan siap dijelaskan pada sesi demo.
