# Sistem Manajemen Tambak & Budidaya Perikanan

Aplikasi web berbasis Laravel untuk mengelola kegiatan budidaya perikanan: data kolam, benih ikan, siklus budidaya, pemantauan kualitas air, jadwal pakan, estimasi panen, dan distribusi hasil panen. Logika bisnis dibangun dengan class PBO buatan sendiri (abstract class, interface, trait, custom exception, service layer), bukan hanya mengandalkan Model dan Controller bawaan Laravel.

Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO) dengan Laravel, **Project No. 10**.

## 1. Nama & Deskripsi Aplikasi

**Sistem Manajemen Tambak & Budidaya Perikanan**

Aplikasi ini membantu pengelola tambak mencatat seluruh alur budidaya, mulai dari penebaran benih sampai distribusi hasil panen:

- Kolam air tawar dan tambak air payau dimodelkan sebagai objek domain dengan aturan masing-masing (kepadatan tebar dan baku mutu air berbeda).
- Kualitas air dievaluasi otomatis (baik, waspada, buruk) berdasarkan baku mutu jenis kolam.
- Estimasi panen (bobot, jumlah hidup, biomassa, tanggal, pendapatan) dihitung dari data siklus dan target benih.
- Jadwal pakan harian dapat dibuat otomatis dari estimasi biomassa.
- Distribusi dibatasi oleh stok hasil panen yang tersedia.

## 2. Identitas Mahasiswa

| | |
|---|---|
| Nama | Gustave Dewangga |
| NPM | 2025606601054 |
| Kelas | B |
| Semester | 3 |
| No. Project | 10 |

## 3. Teknologi yang Digunakan

| Komponen | Versi |
|---|---|
| PHP | 8.2 atau lebih baru |
| Laravel | 12 |
| Database | SQLite (bawaan) atau MySQL 8 / MariaDB 10.4+ (XAMPP) |
| Frontend | Blade, Bootstrap 5.3, Bootstrap Icons (via CDN) |
| Pengujian | PHPUnit (`php artisan test`) |
| Dependency manager | Composer 2 |

## 4. Daftar Fitur Aplikasi

1. **Autentikasi**: login dan logout.
2. **Hak akses (role)**: `admin` (akses penuh, termasuk menghapus kolam, benih, dan siklus) dan `operator` (CRUD operasional, tanpa hak hapus data master).
3. **Dashboard**: statistik kolam, siklus aktif, estimasi biomassa, panen dan nilai distribusi bulan ini, estimasi panen terdekat, peringatan kualitas air, dan jadwal pakan hari ini.
4. **CRUD 6 entitas**: Kolam, Benih Ikan, Siklus Budidaya, Kualitas Air, Jadwal Pakan, Distribusi.
5. **Database**: 7 tabel dengan relasi Eloquent (`hasMany`, `belongsTo`, `hasOne`).
6. **Validasi dan keamanan**: validasi form, proteksi CSRF, password ter-hash, pembatasan akses berdasarkan role, aturan bisnis (kapasitas kolam, kolam terpakai, kesesuaian jenis air, stok panen).
7. **Pencarian dan filter** pada setiap daftar data.
8. **Laporan** periode: hasil panen (termasuk FCR aktual), distribusi, ringkasan kualitas air per kolam; ekspor CSV dan cetak.
9. **Antarmuka** responsif berbasis Bootstrap 5.
10. **Fitur pembeda**:
    - Evaluasi kualitas air otomatis sesuai baku mutu masing-masing jenis kolam.
    - Estimasi panen (tanggal, biomassa, pendapatan).
    - Pembuatan jadwal pakan harian otomatis dari estimasi biomassa (`FeedCalculator`).

## 5. Pemetaan Implementasi 14 Materi PBO

| # | Materi | Class / Implementasi | Lokasi file |
|---|--------|----------------------|-------------|
| 1 | Pengenalan PBO dan Laravel | Proyek Laravel 12, konfigurasi `.env`, route, migration | `bootstrap/app.php`, `routes/web.php`, `.env.example` |
| 2 | Class dan Object | `AquaculturePond`, `FreshwaterPond`, `BrackishPond`, `PondFactory`, `WaterReading`, `WaterEvaluation`, `CycleSnapshot`, `HarvestEstimate`, `HarvestEstimator`, `FeedCalculator` | `app/Domain/`, `app/Services/` |
| 3 | Property dan Method | Method proses bisnis: `volumeM3()`, `kapasitasMaksimalEkor()`, `evaluate()`, `estimate()`, `pakanHarianKg()` | `app/Domain/Pond/AquaculturePond.php`, `app/Services/HarvestEstimator.php`, `app/Services/FeedCalculator.php` |
| 4 | Constructor dan Destructor | `__construct()` dan `__destruct()` pada `AquaculturePond` (penghitung instansi aktif); constructor promotion pada value object | `app/Domain/Pond/AquaculturePond.php`, `app/Domain/Water/WaterReading.php` |
| 5 | Encapsulation | Property `private` (`kode`, `nama`, `luasM2`, `kedalamanM`) dengan getter/setter yang memvalidasi nilai | `app/Domain/Pond/AquaculturePond.php` |
| 6 | Inheritance | Parent `AquaculturePond` diturunkan ke `FreshwaterPond` dan `BrackishPond` (`extends`) | `app/Domain/Pond/` |
| 7 | Polymorphism | Override `kepadatanMaksimalPerM3()`, `getStandards()`, `deskripsi()`, `jenisAir()` dengan perilaku berbeda per jenis kolam | `app/Domain/Pond/FreshwaterPond.php`, `app/Domain/Pond/BrackishPond.php` |
| 8 | Abstraction | `abstract class AquaculturePond` (tidak dapat diinstansiasi) dengan abstract method | `app/Domain/Pond/AquaculturePond.php` |
| 9 | Interface | `WaterQualityInterface` (diimplementasi `AquaculturePond`), `HarvestEstimatableInterface` (diimplementasi `HarvestEstimator`) | `app/Interfaces/` |
| 10 | Static, Final, dan Trait | Trait `FormatsIndonesian`; `Format` (final class, static method); `PondFactory::make()` (static); `final volumeM3()`; child class `final` | `app/Traits/FormatsIndonesian.php`, `app/Support/Format.php`, `app/Domain/Pond/PondFactory.php` |
| 11 | Exception Handling | `AquacultureException` (induk) dan 6 custom exception; `try-catch` di controller | `app/Exceptions/`, `app/Http/Controllers/` |
| 12 | Relasi Objek dan Database | 7 tabel, relasi Eloquent, scope pencarian dan filter, seeder | `database/migrations/`, `app/Models/`, `database/seeders/` |
| 13 | MVC dan Service Layer | Route, Controller, Service (logika PBO), Model, View Blade terpisah | `routes/web.php`, `app/Http/Controllers/`, `app/Services/`, `app/Models/`, `resources/views/` |
| 14 | Testing dan Publikasi | Unit test dan feature test, riwayat commit bertahap, README, video demo | `tests/Unit/`, `tests/Feature/`, `README.md` |

### Struktur class utama

```
app/
├── Domain/
│   ├── Pond/        AquaculturePond (abstract), FreshwaterPond, BrackishPond, PondFactory
│   ├── Water/       WaterReading, WaterEvaluation
│   └── Harvest/     CycleSnapshot, HarvestEstimate
├── Interfaces/      WaterQualityInterface, HarvestEstimatableInterface
├── Traits/          FormatsIndonesian
├── Support/         Format
├── Exceptions/      AquacultureException + 6 turunan
├── Services/        CultivationService, DistributionService, HarvestEstimator,
│                    FeedCalculator, WaterQualityService, ReportService
├── Models/          User, Pond, FishSeed, CultivationCycle, WaterQuality,
│                    FeedingSchedule, Distribution
└── Http/            Controllers, Middleware (role)
```

### Aturan bisnis yang dilindungi custom exception

| Exception | Kondisi |
|---|---|
| `InvalidPondDataException` | Data kolam tidak valid (nama kosong, luas atau kedalaman <= 0, jenis tidak dikenal) |
| `KolamSedangDipakaiException` | Kolam masih memiliki siklus aktif |
| `KapasitasKolamTerlampauiException` | Jumlah tebar melebihi kapasitas kolam |
| `JenisAirTidakSesuaiException` | Benih air tawar ditebar di kolam air payau (atau sebaliknya) |
| `SiklusTidakAktifException` | Aksi pada siklus yang sudah dipanen |
| `StokPanenTidakCukupException` | Distribusi melebihi stok hasil panen |

## 6. Panduan Instalasi dan Konfigurasi Database dari Awal

### Kebutuhan

- PHP 8.2 atau lebih baru, dengan ekstensi `mbstring`, `openssl`, `fileinfo`, `curl`, `zip`, `pdo_sqlite` dan `sqlite3` (atau `pdo_mysql`)
- Composer 2
- XAMPP (opsional, jika memakai MySQL)

### Langkah instalasi

```bash
# 1. Clone repository
git clone https://github.com/2025606601054-lgtm/pbo-laravel-10-perikanan.git
cd pbo-laravel-10-perikanan

# 2. Pasang dependency
composer install

# 3. Salin file environment (Windows: copy .env.example .env)
cp .env.example .env

# 4. Buat application key
php artisan key:generate
```

### Konfigurasi database

**Opsi A: SQLite (paling mudah, tanpa server database)**

Buat file database kosong, lalu pastikan di `.env` tertulis `DB_CONNECTION=sqlite`.

```bash
# Windows (Command Prompt)
type nul > database\database.sqlite

# Linux / Mac
touch database/database.sqlite
```

**Opsi B: MySQL (XAMPP)**

1. Jalankan Apache dan MySQL di XAMPP Control Panel.
2. Buka http://localhost/phpmyadmin, buat database baru bernama `perikanan`.
3. Ubah bagian database di file `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perikanan
DB_USERNAME=root
DB_PASSWORD=
```

### Migrasi, data contoh, dan menjalankan aplikasi

```bash
php artisan migrate --seed
php artisan serve
```

Buka http://localhost:8000.

### Akun demo (hasil seeder)

| Role | Email | Password |
|---|---|---|
| Admin | admin@tambak.test | password |
| Operator | operator@tambak.test | password |

### Menjalankan pengujian

```bash
php artisan test
```

### Masalah umum di Windows (XAMPP)

- **`composer install` gagal dengan `curl error 60`**: unduh `cacert.pem` dari https://curl.se/ca/cacert.pem, simpan di `C:\xampp\php\extras\ssl\`, lalu isi `curl.cainfo` dan `openssl.cafile` di `php.ini` dengan path file tersebut.
- **`cp` tidak dikenali**: gunakan `copy .env.example .env`.
- **Folder `vendor` tidak ada / `artisan` error**: jalankan `composer install` sampai selesai tanpa error.

## 7. Screenshot Tampilan Aplikasi

> Simpan gambar di folder `docs/screenshots/` pada repository, lalu pastikan nama file sesuai di bawah ini.

| Halaman | Screenshot |
|---|---|
| Login | ![Login](docs/screenshots/01-login.png) |
| Dashboard | ![Dashboard](docs/screenshots/02-dashboard.png) |
| Data Kolam | ![Kolam](docs/screenshots/03-kolam.png) |
| Detail Kolam (baku mutu dari objek domain) | ![Detail Kolam](docs/screenshots/04-detail-kolam.png) |
| Benih Ikan | ![Benih Ikan](docs/screenshots/05-benih-ikan.png) |
| Siklus Budidaya dan estimasi panen | ![Siklus](docs/screenshots/06-siklus.png) |
| Kualitas Air | ![Kualitas Air](docs/screenshots/07-kualitas-air.png) |
| Jadwal Pakan | ![Jadwal Pakan](docs/screenshots/08-jadwal-pakan.png) |
| Distribusi | ![Distribusi](docs/screenshots/09-distribusi.png) |
| Laporan | ![Laporan](docs/screenshots/10-laporan.png) |

## 8. Video Demonstrasi YouTube

Tautan video: **(tempel link YouTube di sini)**

Durasi 15 sampai 20 menit, mencakup perkenalan, latar belakang masalah, demo fitur, penjelasan 14 materi PBO, bedah source code, dan penjelasan riwayat commit.

## Lisensi

Proyek ini dibuat untuk keperluan tugas besar mata kuliah dan berjalan di atas framework Laravel (lisensi MIT).
