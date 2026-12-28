# Tugas UAS Project Portal Web Universitas Islam Al-Hikmah (UIA)
---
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