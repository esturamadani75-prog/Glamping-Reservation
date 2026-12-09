# Sistem Manajemen Reservasi - Merapi Glamping

Aplikasi web untuk pengelolaan reservasi dan ketersediaan unit glamping berbasis Laravel.

## Fitur Utama
- **Pengunjung:** Lihat katalog unit, baca artikel, cek ketersediaan stok & simulasi harga, reservasi unit, pembayaran (simulasi), dan cek status booking (cetak kartu check-in + QR).
- **User:** Register/login, edit profil, lihat riwayat booking, statistik pengeluaran, dan pengajuan pembatalan (kalkulasi refund otomatis berdasarkan H-3 check-in dan status asuransi).
- **Staff:** Dashboard operasional harian, konfirmasi/tolak pengajuan pembatalan, update status selesai booking, serta kelola data unit glamping dan artikel.
- **Admin:** Semua akses staff, manajemen akun pengguna (admin/staff/user), dan pantau log aktivitas sistem.

## Kebutuhan Sistem
- PHP >= 8.2 (ekstensi `pdo_sqlite` / `pdo_mysql`, `mbstring`, `openssl`)
- Composer
- Koneksi internet (library frontend seperti Tailwind CSS, Alpine.js, dan Chart.js dimuat via CDN)

## Cara Menjalankan Project

1. **Install dependency**
   ```bash
   composer install
   ```

2. **Setup file environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Setup Database**
   Project ini default menggunakan SQLite biar praktis. Tinggal buat file kosong `database.sqlite` di dalam folder `database/`:
   ```bash
   touch database/database.sqlite   #windows New-Item database/database.sqlite -ItemType File
   ```
   *(Kalau mau pakai MySQL, buat database `merapi_glamping` lalu sesuaikan `DB_CONNECTION` dan konfigurasi database di file `.env`)*.

4. **Migrasi & Seeding Data**
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Jalankan Server**
   ```bash
   php artisan serve
   ```
   Buka di browser: `http://127.0.0.1:8000`

## Akun Demo
Bisa langsung dipakai buat testing (di halaman login juga tersedia tombol isi otomatis):

| Role | Email | Password |
| :--- | :--- | :--- |
| Admin | `admin@demo.test` | `Admin#2026` |
| Staff | `staff@demo.test` | `Staff#2026` |
| User | `user@demo.test` | `User#2026` |

## Data Booking Dummy
Untuk tes fitur **Cek Booking** (masukkan kode di bawah beserta email `user@demo.test`):
- `MGTS-DEMO01` : Status confirmed, pakai asuransi (check-in H-10, estimasi refund 100%).
- `MGTS-DEMO02` : Status confirmed, ada pengajuan batal status pending (estimasi refund 50%).
- `MGTS-DEMO03` : Riwayat booking yang sudah selesai.
- `MGTS-DEMO04` : Jadwal check-in hari ini (tampil di dashboard staff).
- `MGTS-DEMO05` : Belum dibayar (untuk tes simulasi pembayaran).

## Struktur Routing
- `routes/web.php` & `routes/auth.php` : Konfigurasi utama dan autentikasi.
- `routes/publik.php` : Halaman depan, katalog, artikel, form reservasi, dan cek booking.
- `routes/user.php` : Dashboard user, riwayat, statistik, dan pembatalan.
- `routes/panel.php` : Halaman operasional Staff (`/staff`) dan Admin (`/admin`).

## Catatan
- Fitur pembayaran masih berupa simulasi (sandbox), belum terhubung ke payment gateway asli.
- Data kontak bisnis di `config/glamping.php` masih menggunakan data dummy.
## Upgrade UI premium
Tema forest green / warm ivory, logo dan favicon baru, hero, kartu unit, form pencarian, navigasi, komponen formulir, panel dan aksesibilitas. Foto unit dapat ditambahkan melalui panel staff atau file lokal sesuai `public/images/merapi/SOURCES.md`. Tidak perlu migrasi tambahan untuk upgrade tampilan. PHP lint dilakukan; pengujian Laravel/browser memerlukan instalasi dependency dan koneksi CDN.
