# Sistem Desain — Universitas Islam Al-Hikmah (UIA)

> Sumber: Proyek Stitch **Portal Web Kampus Islam UIA** (`projects/4407737802026906547`)  
> Sistem Desain Stitch: `Universitas Islam Al-Hikmah — Design System` (`assets/canvas_node_node_10845906433538617783`)  
> Versi Desain: `DESIGN_V2` · Diunduh: 26 Desember 2026

Dokumen ini menjadi acuan tunggal warna, tipografi, jarak, elevasi, komponen, dan tata letak dari 6 layar Stitch sebelum tahap implementasi Laravel/Blade.

---

## 1. Inventaris Halaman di Folder `design/`

| No | Halaman | Viewport | Berkas HTML | Tangkapan Layar |
| :- | :--- | :--- | :--- | :--- |
| 1 | Beranda Portal Publik (Desktop) | `1440 × 5241 px` | `design/beranda-desktop.html` | `design/beranda-desktop.png` |
| 2 | Beranda Portal Publik (Mobile) | `390 × 3851 px` (kanvas Stitch `3823 px`) | `design/beranda-mobile.html` | `design/beranda-mobile.png` |
| 3 | Agenda Kajian — Mode Kalender | `1440 × 1207 px` | `design/agenda-kalender.html` | `design/agenda-kalender.png` |
| 4 | Agenda Kajian — Mode Daftar Kartu | `1440 × 1687 px` | `design/agenda-daftar-kartu.html` | `design/agenda-daftar-kartu.png` |
| 5 | Dashboard Admin — Ringkasan Portal | `1440 × 1024 px` | `design/admin-dashboard.html` | `design/admin-dashboard.png` |
| 6 | Admin CRUD — Kelola Agenda Kajian | `1440 × 1024 px` | `design/admin-agenda-crud.html` | `design/admin-agenda-crud.png` |

> **Catatan Sumber Tangkapan Layar & Gambar:**
> - Metadata `screenshot` pada API Stitch kosong untuk keenam layar, sehingga setiap berkas PNG dihasilkan langsung dari berkas HTML hasil unduhan menggunakan Chromium headless (`--headless=new` untuk layar desktop, dan Chrome DevTools Protocol `Emulation.setDeviceMetricsOverride` `width=390, deviceScaleFactor=2, mobile=true` untuk layar mobile).
> - Berkas `beranda-mobile.html`, `agenda-daftar-kartu.html`, dan `admin-agenda-crud.html` menyematkan seluruh foto sebagai *base64 data URI*.
> - Pada `beranda-desktop.html`, **7 dari 17 gambar** masih berupa tautan eksternal `https://lh3.googleusercontent.com/aida/...` yang memerlukan autentikasi Google sehingga tampak sebagai ikon gambar rusak pada render lokal:
>   1. Program Studi — `Teknik Informatika`
>   2. Fasilitas — `Masjid Kampus Al-Hikmah`
>   3. Fasilitas — `Perpustakaan Terpadu`
>   4. Fasilitas — `Auditorium Utama`
>   5. Testimoni — `Nadia Azzahra`
>   6. Testimoni — `Muhammad Farhan`
>   7. Testimoni — `Ir. Hendra Kusuma`

---

## 2. Identitas Visual & Gaya

- **Karakter:** Modern, tenang, akademis, dan berwibawa — terinspirasi dari arsitektur akademik Islam kontemporer.
- **Prinsip Utama:** Ruang putih (*whitespace*) lapang, hierarki tipografi klasik-modern (`Lora` + `Plus Jakarta Sans`), sudut membulat `12–16px`, garis tepi tipis `#e2e8f0`, bayangan lembut, serta ikon garis (*outline* dari Material Symbols Outlined).
- **Ornamen Geometris:** Motif watermark bintang geometris Islami 8 sudut (SVG inline) beropasitas samar **4–6%** hanya digunakan secara terkendali pada:
  1. Hero Slider / Banner Header (`#064e3b`)
  2. Kartu Sambutan Rektor & Kartu Visi (`#064e3b`)
  3. Footer Portal Publik (`#064e3b`)
  4. Bagian bawah Sidebar Panel Admin (`#064e3b`)
  - Tidak digunakan pada kartu konten biasa agar keterbacaan tetap maksimal.
- **Suara & Bahasa:** 100% Bahasa Indonesia baku, formal namun hangat (contoh: *"Selengkapnya →"*, *"Lihat Detail"*, *"Akan Datang"*, *"Berlangsung"*, *"Selesai"*). Format tanggal Indonesia (`28 Des 2026`, `04 Jan 2027`) dan waktu WIB (`09.00–11.00 WIB`) wajib memakai `tabular-nums`.

---

## 3. Warna (Color Tokens)

Palet utama berakar pada **Deep Emerald (`#064e3b`)** dan aksen **Gold (`#c89b3c`)** di atas latar putih gading hangat (`#fafaf9`).

| Token | Hex | Pasangan Teks (`on-*`) | Hex Teks | Penggunaan Utama |
| :--- | :--- | :--- | :--- | :--- |
| `primary` | `#064e3b` | `on-primary` | `#ffffff` | Topbar, overlay hero, banner agenda, kartu visi, sidebar admin, tombol utama, tanggal terpilih kalender, status aktif paginasi |
| `primary-hover` | `#047857` | `on-primary-hover` | `#ffffff` | State hover tombol utama dan tautan aksen hijau |
| `soft-emerald` | `#ecfdf5` | `on-soft-emerald` | `#064e3b` | Latar seksi Testimoni, hover baris tabel, badge kategori `Kajian` & status `Akan Datang`, penanda tanggal "hari ini" di kalender, tombol sekunder `Ubah`, kotak ikon KPI |
| `accent` | `#c89b3c` | `on-accent` | `#0f172a` | Tombol CTA hero (`Jelajahi Program Studi`), garis bawah menu aktif, bingkai potret Rektor, badge `Baru` & `Super Admin`, badge `Berlangsung` & `Unggul`, indikator titik `Seminar` |
| `soft-gold` | `#fef9ee` | `on-soft-gold` | `#0f172a` | Latar seksi Highlight Agenda Kajian, badge tanggal agenda, sel tanggal terpilih di kalender, badge kategori `Seminar`, kotak ikon KPI Pengumuman |
| `surface` | `#fafaf9` | `on-surface` | `#0f172a` | Latar halaman utama (publik & admin), latar `<thead>` tabel |
| `surface-card` | `#ffffff` | `on-surface-card` | `#0f172a` | Permukaan kartu, kalender, toolbar filter, panel tabel, topbar admin |
| `on-surface-secondary` | `#475569` | — | — | Teks sekunder, deskripsi kartu, metadata jadwal/lokasi, label header tabel, ikon netral |
| `border` | `#e2e8f0` | — | — | Garis tepi kartu, input, pemisah baris tabel (`divide-y`), batas sel kalender |
| `danger` | `#e11d48` | `on-danger` | `#ffffff` | Tombol aksi destruktif (`Hapus`) dan status peringatan admin |
| `teal-badge` | `#0f766e` | `on-teal-badge` | `#ffffff` | Badge kategori & titik kalender `Kegiatan Kampus` |

> **Catatan Kontras:** Seluruh warna teks di atas `primary`, `primary-hover`, `danger`, dan `teal-badge` menggunakan `#ffffff`; sedangkan di atas `accent`, `soft-gold`, `surface`, dan `surface-card` menggunakan `#0f172a`. Di atas `soft-emerald`, gunakan `#064e3b`.

---

## 4. Tipografi

### Keluarga Font

| Peran Token | Font Family | Sumber |
| :--- | :--- | :--- |
| `display` / `headline` | **Lora** (serif, fallback `sans-serif` di config Stitch) | Google Fonts (`wght@600;700`, italic `400` di beranda) |
| `title` / `body` / `label` | **Plus Jakarta Sans** (sans-serif) | Google Fonts (`wght@400;500;600;700`) |
| Ikon | **Material Symbols Outlined** | Google Fonts (`wght,FILL@100..700,0..1&display=block`) |

### Tautan Google Fonts
```html
<link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
```

### Skala Tipografi

| Token | Font | Ukuran | Weight | Line Height | Letter Spacing | Penggunaan |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `display-lg` | Lora | `48px` | `700` | `56px` | `-0.5px` | Judul utama Hero (Desktop) |
| `display-lg-mobile` | Lora | `30px` | `700` | `38px` | `-0.25px` | Judul utama Hero (Mobile) |
| `headline-lg` | Lora | `36px` | `700` | `44px` | `-0.25px` | Judul banner halaman & seksi besar (Desktop) |
| `headline-lg-mobile` | Lora | `26px` | `700` | `34px` | `-0.25px` | Judul seksi besar (Mobile) |
| `headline-md` | Lora | `28px` | `600` | `36px` | `normal` | Sub-judul seksi, kutipan visi |
| `headline-sm` | Lora | `22px` | `600` | `30px` | `normal` | Judul kartu editorial / heading mobile |
| `title-lg` | Plus Jakarta Sans | `20px` | `700` | `28px` | `normal` | Angka KPI, judul bulan kalender, angka tanggal besar |
| `title-md` | Plus Jakarta Sans | `18px` | `600` | `26px` | `normal` | Judul kartu agenda/berita/tabel ringkasan |
| `title-sm` | Plus Jakarta Sans | `16px` | `600` | `24px` | `normal` | Judul kartu ringkas / nama item sidebar |
| `body-lg` | Plus Jakarta Sans | `16px` | `400` | `26px` | `normal` | Teks pengantar hero & paragraf utama |
| `body-md` | Plus Jakarta Sans | `15px` | `400` | `24px` | `normal` | Isi artikel, baris tabel utama, deskripsi |
| `body-sm` | Plus Jakarta Sans | `14px` | `400` | `20px` | `normal` | Metadata waktu/lokasi, keterangan kartu |
| `label-lg` | Plus Jakarta Sans | `14px` | `600` | `20px` | `normal` | Teks tombol utama, item navigasi |
| `label-md` | Plus Jakarta Sans | `13px` | `600` | `18px` | `normal` | Header tabel, eyebrow seksi, tautan aksi |
| `label-sm` | Plus Jakarta Sans | `12px` | `600` | `16px` | `normal` | Badge status/kategori, label bulan tanggal, footer mini |

**Aturan Angka:** Wajib menggunakan `tabular-nums` pada angka kalender, metrik KPI, kolom urutan tabel, tanggal, jam jadwal, dan paginasi.

---

## 5. Tata Letak, Grid & Jarak (Spacing)

### Skala Jarak (Kelipatan `4px` / `8px`)

| Token | Nilai | Penggunaan Umum |
| :--- | :--- | :--- |
| `gutter-xs` | `4px` | Jarak ikon kecil / spasi mikro antar baris tanggal |
| `gutter-sm` | `8px` | Gap antar badge, tombol aksi baris, pil filter |
| `gutter-md` | `16px` | Padding mobile (`px-4`), jarak elemen di dalam kartu |
| `gutter-lg` | `24px` | Padding kartu desktop (`p-6`), gap antar kartu grid, `page-margin` |
| `gutter-xl` | `32px` | Jarak antar kolom besar / blok toolbar |
| `section` | `64px` | Padding vertikal antar seksi portal publik (`py-16`) |
| `page-margin` | `24px` | Margin horizontal standar desktop |

### Struktur Grid per Jenis Layar

1. **Portal Publik Desktop (`1440px`):**
   - Kontainer utama `max-w-[1280px] mx-auto px-6`.
   - Topbar informasi (kontak & jam layanan) di atas `#064e3b`.
   - Navbar lengket (*sticky*) putih dengan logo UIA, 8 tautan menu horizontal (aktif: garis bawah emas `#c89b3c`), dan tombol `Login`.
   - Grid 12 kolom:
     - Sambutan Rektor: 2 kolom (potret berbingkai emas / kutipan + nama).
     - Highlight Agenda Kajian: 3 kolom di atas latar `#fef9ee`.
     - Berita & Pengumuman: 8 kolom (grid 2×2 berita) + 4 kolom (daftar pengumuman).
     - Visi & Misi: 2 kolom (6/6).
     - Program Studi & Fasilitas: 4 kolom.
     - Testimoni: 3 kolom di atas latar `#ecfdf5`.
     - Footer: 3–4 kolom di atas `#064e3b`.
2. **Portal Publik Mobile (`390px` / target minimum `375px`):**
   - Padding halaman `16px`.
   - Sticky navbar ringkas `56px` (logo singkat, tombol `Login`, tombol menu *hamburger*).
   - Seluruh seksi utama runtuh ke 1 kolom; **Program Studi** dan **Fasilitas Kampus** memakai grid **2 kolom** ringkas.
   - Tab filter Agenda mendukung geser horizontal.
3. **Halaman Agenda Publik (`1440px`):**
   - Banner header `#064e3b` + *breadcrumb* + watermark bintang 8 sudut di kanan.
   - Toolbar filter putih melayang/tumpang tindih dengan batas bawah banner (pencarian, dropdown bulan pada mode kartu, filter kategori, filter status, dan tab tersegmentasi: `Daftar Kartu` / `Tabel Jadwal` / `Kalender`).
   - Mode Kalender: grid **8/4** (kalender bulanan di kiri, panel detail tanggal *sticky* di kanan).
   - Mode Daftar Kartu: grid **3 kolom** dengan paginasi di tengah bawah.
4. **Panel Admin (`1440px`):**
   - Sidebar kiri tetap lebar **`260px`** berwarna `#064e3b` (grup: Dashboard, `MODUL UTAMA`, `KONTEN PORTAL`, `SISTEM`, watermark di bawah).
   - Topbar putih: *breadcrumb* di kiri; tombol `Lihat Website ↗`, ikon notifikasi, avatar + nama + badge peran (`Super Admin`), dan tombol `Keluar` di kanan.
   - Area kerja fluida dengan latar `#fafaf9`:
     - Dashboard: baris atas **5 kartu metrik KPI**, baris bawah **2 kartu tabel ringkasan (6/6)**.
     - CRUD Agenda: header halaman + tombol `+ Tambah Agenda`, toolbar filter putih dengan tombol `Reset`, kartu tabel data + footer info jumlah & paginasi.

---

## 6. Bentuk (Radius), Elevasi & Gerak

### Border Radius

| Token | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `rounded-sm` | `4px` | Aksen kecil |
| `rounded` (`DEFAULT`) | `8px` | Tombol, input, select, tombol paginasi, kotak tanggal kecil |
| `rounded-md` | `12px` | Kotak tanggal agenda, kotak ikon KPI, thumbnail poster, sel kalender |
| `rounded-lg` | `16px` | Kartu konten, kontainer kalender, panel tabel, toolbar filter, kartu visi/misi |
| `rounded-xl` | `24px` | Kontainer besar / frame unggulan |
| `rounded-full` | `9999px` | Badge status/kategori, pil filter, titik kalender, avatar, toggle switch, tombol ikon bulat |

### Elevasi & Kedalaman
- Mengutamakan kontras permukaan (`#fafaf9` → kartu `#ffffff`) dan batas tipis `1px solid #e2e8f0`.
- `shadow-sm`: kartu standar, tombol utama, panel tabel, dan kontainer kalender.
- `shadow-md`: efek hover kartu interaktif (`card-interactive`) dan toolbar filter yang tumpang tindih dengan banner header.

### Transisi & Mikro-interaksi

| Token | Durasi | Delay | Kurva | Penggunaan |
| :--- | :--- | :--- | :--- | :--- |
| `state-change` | `150ms` | `0ms` | `ease-out` | Perubahan warna tombol, tautan, hover baris tabel, bayangan kartu |
| `surface-enter` | `250ms` | `0ms` | `cubic-bezier(0.2, 0, 0, 1)` | Pergeseran slider hero, drawer menu, atau panel detail |

---

## 7. Katalog Komponen

### A. Tombol (Button)
- **Primary Emerald:** `bg-primary text-on-primary hover:bg-primary-hover rounded px-5 py-2.5 shadow-sm focus-visible:ring-2 focus-visible:ring-accent`.
- **Accent Gold CTA:** `bg-accent text-on-accent hover:opacity-90 rounded px-5 py-2.5 shadow-sm focus-visible:ring-2 focus-visible:ring-primary` (Hero CTA).
- **Outline Secondary:** `border border-border bg-surface-card text-on-surface hover:bg-soft-emerald hover:text-on-soft-emerald rounded px-5 py-2.5` (atau outline emerald pada panel detail kalender).
- **Destructive:** `bg-danger text-on-danger hover:opacity-90 rounded px-4 py-2` (`Hapus`).
- **Disabled:** `bg-border text-on-surface-secondary cursor-not-allowed opacity-70`.
- **Icon Button:** `w-10 h-10 rounded-full border border-border bg-surface-card text-on-surface-secondary hover:bg-soft-emerald hover:text-on-soft-emerald` (mis. tombol Bagikan).
- **With Icon:** Menggabungkan ikon Material Symbols Outlined (`text-lg`) + label dengan `gap-2` (mis. `add` + `Tambah Agenda`).

### B. Badge & Indikator
- **Badge Numerik / Status Emerald:** `rounded-full px-2.5 py-0.5 bg-soft-emerald text-on-soft-emerald label-sm tabular-nums` (mis. `2 Kegiatan`, `Akan Datang`, `Kajian`).
- **Badge Gold / Accent:** `rounded-full px-2.5 py-0.5 bg-accent text-on-accent label-sm` (mis. `Baru`, `Super Admin`, `Berlangsung`, `Unggul`).
- **Badge Soft Gold:** `rounded-full px-2.5 py-0.5 bg-soft-gold text-on-soft-gold border border-accent/30` (`Seminar`).
- **Badge Teal:** `rounded-full px-2.5 py-0.5 bg-teal-badge text-on-teal-badge` (`Kegiatan Kampus`).
- **Badge Dot (Kalender):** Lingkaran `8 × 8 px` (`w-2 h-2 rounded-full`):
  - `Kajian` → `bg-primary` (`#064e3b`)
  - `Seminar` → `bg-accent` (`#c89b3c`)
  - `Kegiatan Kampus` → `bg-teal-badge` (`#0f766e`)

### C. Kartu (Card)
- **KPI Metric Card (Admin):** `bg-surface-card border border-border rounded-lg p-6 shadow-sm`; angka besar `title-lg tabular-nums` di kiri, kotak ikon `40 × 40 px rounded-md bg-soft-emerald` di kanan, label `body-md text-on-surface-secondary` di bawah.
- **Agenda Highlight Card (Beranda):** `bg-surface-card border border-border rounded-lg p-6 shadow-sm`; kotak tanggal `bg-soft-gold border border-accent/30 rounded-md` (`28 / DES`), badge kategori, judul, jam & lokasi (`tabular-nums`), pemateri, footer garis atas dengan status & tautan `Lihat Detail →`.
- **Agenda Poster Card (Daftar Kartu):** Foto banner 16:9 dengan badge tanggal mengambang kiri atas & badge status kanan atas, badge kategori, judul, daftar ikon (jam, lokasi, pemateri), tombol penuh `Lihat Detail` + tombol ikon `Bagikan`.
- **Berita Card:** Foto 16:9, tanggal + kategori, judul, ringkasan singkat, tautan kartu interaktif (`hover:shadow-md`).
- **Pengumuman Card:** Daftar vertikal dengan tanggal, judul, dan ikon lampiran/PDF merah halus di kanan.
- **Program Studi Card:** Foto 16:9, badge jenjang (`S1`/`S1/S2`) + akreditasi (`Unggul`/`Baik Sekali`), judul, tautan `Detail Program →`.
- **Fasilitas Card:** Foto ber-overlay gradasi gelap di bawah dengan judul putih bersih.
- **Testimoni Card:** Tanda kutip serif besar, isi kutipan miring, avatar bulat + nama + peran (alumni/mahasiswa/mitra).

### D. Navigasi, Filter & Kontrol Data
- **Segmented Tabs (Mode Agenda):** Grup 3 tombol (`Daftar Kartu`, `Tabel Jadwal`, `Kalender`); tab aktif `bg-primary text-on-primary`.
- **Filter Toolbar:** Kontainer putih `rounded-lg border border-border shadow-sm/md p-3–4`, input cari berikon kaca pembesar, dropdown kategori/status/bulan, dan tombol `Reset` (admin).
- **Kalender Bulanan:** Grid 7 kolom (`Sen–Min`), navigasi bulan `<` `Hari Ini` `>`, sel tanggal dengan `min-h` konsisten; hari ini = lingkaran `soft-emerald`, tanggal terpilih = latar `soft-gold` + border `accent` + lingkaran tanggal solid `primary`; legenda dot kategori di bawah grid.
- **Tabel Standar & Interaktif (Admin):** Header `bg-surface border-b border-border`, baris `divide-y divide-border hover:bg-soft-emerald/50`, kolom urutan (panah naik/turun + angka `tabular-nums`), thumbnail poster, kategori, jadwal, lokasi, status, **Toggle Switch `Tampil Publik`** (`is_active`), tombol aksi `Ubah` & `Hapus`.
- **Paginasi:** Tombol `Prev`, nomor halaman (`bg-primary text-white` untuk aktif), dan `Next` di kanan footer kartu tabel (admin) atau tengah bawah (publik).

---

## 8. Rangkuman Seksi per Layar

1. **`beranda-desktop.html` & `beranda-mobile.html`:** Topbar → Sticky Navbar → Hero Slider (`~560px` desktop / `~420px` mobile) → Sambutan Rektor → Highlight Agenda Kajian (`#fef9ee`) → Berita Terkini & Pengumuman → Visi & Misi → Program Studi Unggulan → Fasilitas Kampus Terpadu → Testimoni (`#ecfdf5`, khusus desktop di ekspor ini) → Footer (`#064e3b`).
2. **`agenda-kalender.html`:** Sticky Navbar (`Agenda` aktif bergaris bawah emas) → Banner Header `#064e3b` → Toolbar Filter tumpang tindih → Grid 8/4 (Kalender Desember 2026 + Panel Detail Sticky `Agenda Tanggal 28 Des 2026`) → Footer ringkas.
3. **`agenda-daftar-kartu.html`:** Sticky Navbar → Banner Header `#064e3b` → Toolbar Filter (+ dropdown bulan) → Grid 3 kolom (6 kartu agenda dengan poster, badge tanggal, badge status, metadata, tombol detail & bagikan) → Paginasi tengah → Footer ringkas.
4. **`admin-dashboard.html`:** Sidebar `260px` (`Dashboard` aktif) → Topbar putih → Sapaan & aksi cepat (`Tambah Agenda`, `Tulis Berita`) → 5 Kartu Metrik KPI (`42`, `8`, `12`, `14`, `18`) → 2 Kartu Tabel Ringkasan 6/6 (`Agenda Kajian Terdekat`, `Berita Terbaru`).
5. **`admin-agenda-crud.html`:** Sidebar `260px` (`Agenda & Kegiatan` aktif dengan badge `Baru`) → Topbar putih → Header halaman + tombol `Tambah Agenda` → Toolbar Filter (`Cari`, `Kategori`, `Status`, `Status Publik`, `Reset`) → Tabel CRUD 5 baris dengan urutan, poster, kategori, jadwal, lokasi, status, toggle `Tampil Publik`, aksi `Ubah`/`Hapus`, dan paginasi.

---

## 9. Catatan Polish Visual (Untuk Tahap Implementasi Laravel Nanti)

Temuan kecil dari inspeksi tangkapan layar agar langsung dirapikan saat membangun Blade/Tailwind:
1. **Ikon ganda pada tombol admin:** Pada `admin-dashboard.png` dan `admin-agenda-crud.png`, tombol `Tambah Agenda` menampilkan tanda `+` dua kali (`+ + Tambah Agenda`). Hapus karakter `+` literal jika sudah memakai ikon Material `add`.
2. **Pembungkusan badge pada tabel admin:** Pada `admin-agenda-crud.png`, badge `Kegiatan Kampus` dan `Akan Datang` terpecah menjadi dua baris. Tambahkan `whitespace-nowrap` pada komponen badge status/kategori.
3. **Jarak panah `<select>`:** Pada filter dropdown (`Semua Kategori`, `Semua Status`, `Desember 2026`), teks sedikit berdekatan/bertumpuk dengan ikon chevron bawaan `forms` Tailwind. Pastikan padding kanan (`pr-8` / `pr-9`) cukup agar teks tidak menabrak chevron.
4. **7 gambar eksternal pada `beranda-desktop.html`:** Saat tahap implementasi Laravel, gunakan berkas gambar lokal di `storage/app/public/` (terhubung via `php artisan storage:link`) beserta seeder agar tidak bergantung pada URL eksternal Stitch.
5. **Fallback font serif:** Pastikan `tailwind.config` / `@theme` menggunakan fallback `Georgia, serif` untuk `Lora` (bukan `sans-serif`).
6. **Tombol menu & responsivitas mobile:** Tambahkan menu drawer mobile Alpine.js pada navbar `375px` serta pembungkus `overflow-x-auto` untuk tabel admin di layar kecil.
