# Portal Resmi Universitas Islam Al-Hikmah (UIA)

Website profil institusi pendidikan tinggi Islam berbasis **Laravel 13**, **Blade**, **Tailwind CSS v4**, **Alpine.js** (dibundel melalui Vite, tanpa CDN), dan **`spatie/laravel-permission`** (RBAC), terintegrasi penuh dengan modul khusus **Agenda Kajian & Jadwal Kegiatan** (daftar kartu, tabel jadwal, dan kalender bulanan interaktif).

---

## Identitas Mahasiswa
* **Nama:** Muhammad Raihan Arrasyid
* **NIM:** C030325085
* **Kelas:** TI-3E

---

## Fitur Utama
- **Halaman Publik:**
  - Beranda 11 seksi berbasis database (topbar, navbar *sticky* + *drawer* mobile, hero slider otomatis, sambutan pimpinan + modal, sorotan agenda + filter tab, berita terkini, pengumuman resmi, visi-misi-tujuan, program studi, fasilitas, testimoni, dan footer 4 kolom).
  - Halaman khusus **`/agenda`** dengan filter pencarian/jenis/kategori/status/bulan, 3 mode tampilan (**Daftar Kartu**, **Tabel Jadwal**, **Kalender Bulanan** dari endpoint JSON `/agenda/events`), serta halaman detail.
  - Daftar & detail **Berita**, **Pengumuman** (lengkap dengan tautan unduh lampiran), dan **Program Studi**.
  - Halaman galat `403` dan `404` berbahasa Indonesia.
- **Panel Admin (`/admin`) Berbasis RBAC (2 Role):**
  - **`super_admin`** — akses penuh ke seluruh 47 permission (termasuk terbitkan/hapus konten, form tunggal Sambutan & Pengaturan Situs, serta Manajemen Pengguna).
  - **`editor`** — hanya mengelola draf **Agenda**, **Berita**, dan **Pengumuman** milik sendiri (status terkunci `draft`/`Draft` di *server-side*, tanpa izin hapus maupun terbitkan).
  - Keamanan login: menolak akun nonaktif (`is_active = false`), otomatis *logout* bila akun dinonaktifkan di tengah sesi, dan pembatasan percobaan login gagal (*rate limiter*).
  - Validasi unggahan ke disk `public`: gambar `jpg/jpeg/png/webp` maks. **2 MB**; lampiran pengumuman `pdf/doc/docx` maks. **5 MB**; berkas lama otomatis terhapus saat diganti atau dihapus.

---

## Kebutuhan Sistem
- PHP `^8.3` (dengan ekstensi `pdo_mysql`/`pdo_pgsql`/`pdo_sqlite`, `mbstring`, `fileinfo`)
- Composer
- Node.js & NPM
- MySQL (lokal) — skema & query Eloquent portabel ke PostgreSQL/SQLite

---

## Panduan Instalasi & Menjalankan Secara Lokal

1. **Pasang dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

2. **Konfigurasi environment (`.env`)**
   Salin berkas `.env.example` menjadi `.env` (jika belum ada), lalu sesuaikan koneksi database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=universitas_islam_alhikmah
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Buat *application key* bila belum ada:
   ```bash
   php artisan key:generate
   ```

3. **Migrasi database & seeder data contoh**
   ```bash
   php artisan migrate:fresh --seed
   php artisan permission:cache-reset
   ```

4. **Hubungkan penyimpanan publik (`storage:link`)**
   ```bash
   php artisan storage:link
   ```

5. **Kompilasi aset frontend (Tailwind CSS, Alpine.js, font lokal)**
   ```bash
   npm run build
   ```

6. **Jalankan server pengembangan**
   ```bash
   php artisan serve
   ```
   Akses portal di `http://127.0.0.1:8000` dan panel admin di `http://127.0.0.1:8000/login`.

---

## Menjalankan Pengujian Otomatis

```bash
php artisan test
```
Seluruh *Feature Test* berjalan menggunakan SQLite `:memory:` (konfigurasi di `phpunit.xml`) mencakup akses publik, filter JSON `/agenda/events`, autentikasi & akun nonaktif, proteksi RBAC `super_admin`/`editor`/tanpa role, serta validasi & siklus berkas unggahan (`Storage::fake('public')`).

---

## Daftar Akun Uji Coba (`RolePermissionSeeder`)

| Peran | Email | Sandi Default Lokal | Override `.env` |
| :--- | :--- | :--- | :--- |
| **`super_admin`** | `superadmin@uia.ac.id` | `UiaAdmin#2026!` | `SEED_SUPER_ADMIN_PASSWORD` |
| **`editor`** | `editor@uia.ac.id` | `UiaEditor#2026!` | `SEED_EDITOR_PASSWORD` |
| *(tanpa role — uji `403`)* | `pengguna@uia.ac.id` | `UiaUser#2026!` | `SEED_USER_PASSWORD` |

> **⚠️ Peringatan Keamanan Produksi:**
> Akun dan kata sandi di atas **hanya** ditujukan untuk pengembangan lokal dan pengujian. Sebelum aplikasi dideploy ke lingkungan produksi:
> 1. **Jangan** menggunakan kata sandi default seeder — atur variabel `SEED_*_PASSWORD` atau ubah sandi seluruh akun melalui menu **Manajemen Pengguna** dan hapus akun uji yang tidak diperlukan.
> 2. Pastikan `APP_ENV=production` dan `APP_DEBUG=false` di berkas `.env` produksi.
> 3. Gunakan koneksi HTTPS serta pastikan berkas `.env` tidak pernah dimasukkan ke repositori publik.
