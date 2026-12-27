# PRD Portal Institusi Universitas Islam Al-Hikmah

## 1. Latar Belakang dan Tujuan Produk
Universitas Islam Al-Hikmah membutuhkan portal web profil institusi yang modern, responsif, dan merepresentasikan identitas keislaman kontemporer (palet hijau zamrud tua dan aksen emas). Selain menyajikan informasi profil akademik, berita, pengumuman, dan fasilitas, portal ini harus dilengkapi **modul khusus Agenda Kajian dan Jadwal Kegiatan** yang terintegrasi penuh antara halaman publik dan panel admin dengan kontrol akses berbasis peran (*Role-Based Access Control* / RBAC).

**Tujuan Utama:**
1. Menyediakan wajah digital institusi yang informatif, cepat diakses dari perangkat mobile maupun desktop, dan seluruh kontennya bersumber dari database.
2. Memudahkan sivitas akademika dan masyarakat umum menemukan informasi **Agenda Kajian** dan **Jadwal Kegiatan** (tampilan kartu, tabel, maupun kalender bulanan).
3. Memberikan kemudahan bagi tim pengelola kampus dalam memperbarui konten melalui panel admin yang aman sesuai matriks hak akses masing-masing role.


## 2. Persona Pengguna
1. **Pengunjung Publik (Calon Mahasiswa, Orang Tua, Masyarakat):** Mencari informasi program studi, akreditasi, berita kampus, pengumuman resmi, serta jadwal kajian/kegiatan.
2. **Editor (`editor`):** Staf/kontributor yang bertugas membuat draf berita, pengumuman, dan usulan agenda kajian/kegiatan miliknya sendiri tanpa wewenang publikasi atau penghapusan.
3. **Admin (`super_admin`):** Administrator utama dengan akses penuh ke seluruh sistem, termasuk manajemen pengguna, pengaturan role, dan konfigurasi identitas situs (`site_settings`).


## 3. Kebutuhan Fitur Publik (Frontend)

### 3.1 Beranda Portal (`/` - 11 Seksi Utama)
1. **Topbar Informasi:** Menampilkan nomor telepon, email resmi, jam layanan, dan tautan media sosial.
2. **Navbar Sticky & Responsif:** Logo + nama institusi, menu navigasi utama (Beranda, Profil, Program Studi, Berita, Pengumuman, Agenda & Kegiatan, Fasilitas, Kontak), tombol menuju Panel Admin/Login, serta menu *drawer/hamburger* pada layar mobile.
3. **Hero Slider Otomatis:** Menampilkan slide informasi utama dari database (minimal 3 slide) dengan overlay kontras, tombol *next/prev*, indikator titik, dan tombol *Call-to-Action* (CTA).
4. **Sambutan Pimpinan:** Foto/ilustrasi rektor, nama dan jabatan, kutipan/hadits, ringkasan sambutan, serta modal/halaman detail sambutan lengkap.
5. **Berita Terbaru:** Menampilkan hingga 6 kartu berita terbaru berstatus `published` dengan tombol baca selengkapnya (berdasarkan `slug`).
6. **Pengumuman Resmi:** Daftar pengumuman aktif yang belum melewati `tanggal_berakhir`, dilengkapi indikator lampiran berkas.
7. **Modul Khusus — Sorotan Agenda Kajian & Jadwal Kegiatan:**
   * Filter tab cepat: `Semua`, `Agenda Kajian`, `Jadwal Kegiatan`.
   * Kolom pencarian kata kunci (judul, pemateri, lokasi, kategori).
   * Filter status acara (`Akan Datang`, `Berlangsung`, `Selesai`).
   * Kartu menampilkan tanggal besar, kategori, waktu, lokasi, pemateri, kuota, dan tombol **Detail**.
8. **Visi, Misi & Tujuan:** Banner visi utama dan dua kolom berisi daftar misi strategis serta tujuan universitas.
9. **Program Studi:** Grid kartu program studi lengkap dengan jenjang (`D3/D4/S1/S2`), akreditasi, nama kaprodi, dan modal/halaman detail.
10. **Fasilitas Kampus:** Grid galeri sarana prasarana (Masjid Agung, Perpustakaan Digital & Kitab Turats, Auditorium, Lab, Ma'had, Pusat Kesehatan & Olahraga).
11. **Footer 4 Kolom:** Identitas & alamat kampus, tautan cepat, informasi kontak, dan hak cipta.

### 3.2 Halaman Khusus Agenda Kajian & Jadwal Kegiatan (`/agenda`)
1. **Statistik Ringkas:** Total Agenda Kajian aktif, total Jadwal Kegiatan aktif, dan jumlah acara berstatus `Akan Datang`.
2. **Tiga Mode Tampilan:**
   * **Daftar Kartu:** Tampilan visual modern seperti di beranda.
   * **Tabel Jadwal:** Daftar ringkas terstruktur untuk pemindaian cepat.
   * **Kalender Bulanan Interaktif:** Navigasi bulan sebelumnya/berikutnya, penanda titik hijau (Agenda Kajian) dan emas (Jadwal Kegiatan), serta panel detail tanggal terpilih.
3. **Modal / Halaman Detail Agenda:** Menampilkan rincian lengkap tanggal, jam, lokasi, pemateri, kuota, status, deskripsi, serta tombol pendaftaran/tautan streaming.


## 4. Kebutuhan Fitur Admin (Backend `/admin`)

1. **Dashboard Ringkasan:** Statistik jumlah total Agenda Kajian, Jadwal Kegiatan, konten `Published`, dan `Draft/Nonaktif`, serta daftar 5 jadwal terdekat.
2. **CRUD Modul Khusus (Agenda Kajian & Jadwal Kegiatan):**
   * **Daftar (Read):** Tabel dengan pencarian real-time, filter berdasarkan jenis (`Agenda Kajian` / `Jadwal Kegiatan`), status publikasi (`Published` / `Draft`), dan status acara (`Akan Datang` / `Berlangsung` / `Selesai`).
   * **Tambah & Ubah (Create & Update):** Form dengan validasi *server-side* & *client-side* (judul, jenis, kategori, pemateri, lokasi, tanggal, jam mulai/selesai, kuota, tautan pendaftaran/streaming opsional, status acara, status publikasi, *toggle* aktif publik, dan deskripsi).
   * **Toggle Aktif Publik:** Sakelar langsung di tabel untuk menampilkan/menyembunyikan jadwal dari halaman publik.
   * **Hapus (Delete):** Dialog konfirmasi khusus sebelum penghapusan permanen.
3. **CRUD Modul Konten Pendukung:**
   * Berita & Pengumuman (dengan unggah gambar maks 2 MB & lampiran PDF/DOC maks 5 MB, *slug* unik otomatis, dan penghapusan berkas fisik saat data dihapus).
   * Hero Slider, Visi & Misi, Program Studi, Fasilitas, Testimoni, dan Tautan Sistem Informasi (mendukung pengaturan `urutan` dan `is_active`).
   * Sambutan Pimpinan & Pengaturan Situs (`site_settings`) dalam format form tunggal.
4. **Manajemen Pengguna & Role:** Khusus `super_admin` untuk membuat/mengubah akun, menetapkan role, dan menonaktifkan akun.


## 5. Matriks Hak Akses (RBAC)

Menggunakan paket `spatie/laravel-permission` dengan pola permission `modul.aksi` (contoh: `agenda.lihat`, `agenda.tambah`, `agenda.ubah`, `agenda.hapus`, `agenda.terbitkan`):

| Modul / Aksi | `super_admin` | `editor` | Pengguna Biasa / Guest |
| : | :: | :: | :: |
| Akses Halaman Publik & `/agenda` | Ya | Ya | Ya |
| Masuk ke Panel Admin (`/admin`) | Ya  | Ya | **Ditolak (403 / Redirect)** |
| Lihat Daftar Agenda, Berita & Pengumuman | Semua | Milik Sendiri | Tidak |
| Tambah Agenda, Berita & Pengumuman | Ya | Ya (otomatis `Draft`) | Tidak |
| Ubah Agenda, Berita & Pengumuman | Semua | Milik Sendiri (`Draft`) | Tidak |
| Terbitkan (`Published`) & Toggle Aktif | Ya | **Tidak** | Tidak |
| Hapus Agenda, Berita & Pengumuman | Ya | **Tidak** | Tidak |
| Kelola Hero, Sambutan, Visi-Misi, Prodi, Fasilitas, Tautan Sistem | Ya | Tidak | Tidak |
| Kelola Pengaturan Situs (`site_settings`) | Ya | Tidak | Tidak |
| Kelola Pengguna & Role | Ya | Tidak | Tidak |


## 6. Struktur Data Utama (Skema Database)

Seluruh tabel menggunakan `timestamps` (`created_at`, `updated_at`) dan `is_active` (boolean) jika relevan.

### 6.1 Tabel Khusus: `agendas` (Agenda Kajian & Jadwal Kegiatan)
| Kolom | Tipe Data | Keterangan |
| : | : | : |
| `id` | `bigint unsigned` (PK) | Primary key auto-increment |
| `judul` | `varchar(200)` | Judul kajian atau kegiatan (wajib) |
| `slug` | `varchar(220)` (unique) | Slug ramah URL otomatis dari judul |
| `jenis` | `enum` | `'Agenda Kajian'` atau `'Jadwal Kegiatan'` |
| `kategori` | `varchar(100)` | Contoh: Kajian Tafsir, Seminar Nasional, Wisuda |
| `pemateri` | `varchar(150)` | Nama ustadz, pembicara, atau penanggung jawab |
| `lokasi` | `varchar(150)` | Lokasi gedung, masjid, atau ruang daring |
| `tanggal` | `date` | Tanggal pelaksanaan |
| `jam_mulai` | `time` | Waktu mulai acara |
| `jam_selesai` | `time` | Waktu selesai acara |
| `kuota` | `integer unsigned` | Kapasitas/kuota peserta |
| `link` | `varchar(255)` (nullable) | Tautan pendaftaran atau live streaming |
| `status_acara` | `enum` | `'Akan Datang'`, `'Berlangsung'`, `'Selesai'` |
| `publikasi` | `enum` | `'Draft'`, `'Published'` |
| `is_active` | `boolean` | `true` = tampil di halaman publik |
| `deskripsi` | `text` | Rincian materi atau rundown kegiatan |
| `user_id` | `bigint unsigned` (FK) | Relasi ke tabel `users` (pemilik data) |

### 6.2 Tabel Konten Portal Lainnya
1. `site_settings`: `nama_institusi`, `singkatan`, `tagline`, `logo`, `alamat`, `telepon`, `email`, `jam_layanan`, `facebook`, `instagram`, `youtube`, `teks_footer`.
2. `hero_slides`: `judul`, `subjudul`, `gambar`, `teks_tombol`, `tautan_tombol`, `urutan`, `is_active`.
3. `leader_messages`: `nama_pimpinan`, `jabatan`, `foto`, `isi_sambutan`, `is_active`.
4. `news`: `judul`, `slug`, `ringkasan`, `isi`, `gambar_sampul`, `status`, `tanggal_terbit`, `user_id`.
5. `announcements`: `judul`, `slug`, `isi`, `lampiran`, `tanggal_terbit`, `tanggal_berakhir`, `status`, `user_id`.
6. `vision_missions`: `jenis` (`visi`/`misi`/`tujuan`), `isi`, `urutan`, `is_active`.
7. `study_programs`: `nama`, `jenjang`, `slug`, `deskripsi`, `akreditasi`, `nama_ketua_prodi`, `gambar`, `urutan`, `is_active`.
8. `facilities`: `nama`, `deskripsi`, `gambar`, `urutan`, `is_active`.
9. `testimonials`: `nama`, `asal_status`, `isi_testimoni`, `foto`, `urutan`, `is_active`.
10. `system_links`: `nama`, `url`, `urutan`, `is_active`.

## 7. Kebutuhan Non-Fungsional
* **Keamanan:** Proteksi CSRF pada seluruh form, validasi unggahan berkas (tipe & ukuran), perlindungan *mass assignment* (`$fillable`), dan pencegahan XSS dengan escaping output Blade (`{{ }}`).
* **Performa:** Menggunakan *eager loading* (`with()`) untuk mencegah masalah *N+1 query* serta *lazy loading* pada elemen gambar publik.
* **Responsivitas & Aksesibilitas:** Tampilan *mobile-first* teruji rapi pada lebar layar ponsel (`375px`), tablet, dan desktop, dengan kontras warna teks memadai serta atribut `alt` pada gambar.
* **Lokalisasi:** Seluruh teks antarmuka, pesan validasi, notifikasi flash, serta halaman galat `403` dan `404` berbahasa Indonesia.

## 8. Di luar lingkup
PMB online, SIAKAD, pembayaran.

## 9. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal).
Kode harus portabel ke PostgreSQL: pakai Eloquent, hindari SQL khusus MySQL.

## 10. Kriteria Selesai (*Definition of Done*)
Proyek dinyatakan selesai dan siap diterima apabila seluruh kriteria berikut terpenuhi:
- [ ] Seluruh seksi halaman publik (Hero, Sambutan, Berita, Pengumuman, Agenda Kajian & Kegiatan, Visi-Misi, Program Studi, Fasilitas, Footer) tampil rapi tanpa error konsol dan seluruh datanya berasal dari database.
- [ ] Halaman `/agenda` mendukung 3 mode tampilan (Daftar Kartu, Tabel Jadwal, Kalender Bulanan Interaktif) dengan filter dan pencarian berfungsi normal.
- [ ] Sinkronisasi data berjalan *real-time*: setiap perubahan status `is_active`, penambahan, pembaruan, atau penghapusan data di Panel Admin langsung tercermin di halaman publik.
- [ ] RBAC berjalan ketat sesuai matriks: `editor` tidak dapat menghapus/mempublikasikan data dan hanya melihat/mengubah data miliknya; `admin_konten` tidak dapat mengakses pengaturan situs maupun manajemen pengguna; pengguna tanpa role ditolak masuk `/admin` (HTTP `403`).
- [ ] Seluruh form CRUD memiliki validasi lengkap dengan pesan kesalahan berbahasa Indonesia dan mempertahankan input lama (`old()`) saat validasi gagal.
- [ ] Seluruh pengujian otomatis (*Feature Test* PHPUnit/Pest) untuk akses publik, autentikasi, RBAC, dan CRUD utama lulus tanpa kegagalan (`php artisan test` hijau).
- [ ] Dokumentasi `README.md` telah diperbarui dengan panduan instalasi, migrasi/seeding, dan daftar akun uji coba per role.