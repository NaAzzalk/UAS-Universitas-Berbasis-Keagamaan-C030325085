Buatkan rangkaian 6 layar UI web yang konsisten untuk portal "Universitas Islam Al-Hikmah (UIA)" dengan seluruh teks UI dalam Bahasa Indonesia (tanpa Lorem Ipsum).

TEMA & DESIGN SYSTEM:
- Gaya Visual: Modern, tenang, berwibawa, terinspirasi arsitektur akademik Islam kontemporer dengan whitespace bersih, sudut membulat 12–16px, bayangan lembut, ikon garis (outline) rapi, dan motif watermark bintang geometris Islami 8 sudut samar (opasitas 4–6%) hanya pada Hero/Header, kartu Rektor/Visi, Footer, dan bawah sidebar admin.
- Palet Warna: Primary Deep Emerald #064e3b, Hover #047857, Soft Emerald #ecfdf5, Accent Gold #c89b3c, Soft Gold #fef9ee, Background #fafaf9, Card Surface #ffffff, Border #e2e8f0, Teks Utama #0f172a, Teks Sekunder #475569, Aksen Hapus #e11d48.
- Tipografi (Google Fonts): "Lora" (serif) untuk judul utama & kutipan portal publik; "Plus Jakarta Sans" (sans-serif, angka tabular) untuk navigasi, isi 15–16px, tombol, badge, kalender, dan seluruh Panel Admin.

DAFTAR LAYAR:

1. Beranda Portal Publik (Desktop Web 1440px)
- Topbar (#064e3b): "(021) 7452-8810 • humas@uia.ac.id • Sen–Jum, 08.00–16.00 WIB" (kiri).
- Sticky Navbar (putih): logo emerald-emas + "Universitas Islam Al-Hikmah"; menu: Beranda (aktif garis bawah emas), Profil, Program Studi, Agenda, Berita, Pengumuman, Fasilitas, Kontak; tombol solid emerald "Login".
- Hero Slider (~560px): foto masjid/kampus modern + overlay gradien emerald gelap, judul serif "Membina Ilmu, Meneguhkan Adab, Mencerahkan Peradaban", subjudul singkat, tombol emas "Jelajahi Program Studi" + tombol garis putih "Lihat Agenda Kajian", panah slider & indikator titik emas.
- Sambutan Rektor (2 kolom): potret Rektor berbingkai garis emas offset (kiri); label "SAMBUTAN REKTOR", judul "Membangun Generasi Berilmu dan Berakhlak", kutipan singkat, "Prof. Dr. H. Ahmad Fauzi, M.Ag.", tautan "Selengkapnya →" (kanan).
- Highlight Agenda Kajian (latar #fef9ee): tab filter pil ("Semua" aktif emerald, "Kajian", "Seminar", "Kegiatan Kampus"), grid 3 kartu putih (blok tanggal kiri atas, kategori, judul, waktu/lokasi, pemateri, status): [28 DES | Kajian | Kajian Tafsir Tematik: Etika Digital dalam Islam | 09.00–11.00 WIB • Masjid Kampus | Akan Datang], [04 JAN | Seminar | Seminar Nasional Ekonomi Syariah 2027 | 08.30–12.00 WIB • Auditorium/Zoom | Akan Datang], [30 DES | Kegiatan Kampus | Dzikir & Doa Akhir Tahun | 16.00–17.30 WIB • Lapangan Utama | Berlangsung]; tombol tengah "Lihat Kalender & Semua Agenda".
- Berita & Pengumuman (grid 8/4): kiri grid 2x2 kartu berita foto 16:9 (Akreditasi Unggul PAI, Wisuda ke-24, Juara Debat Ekonomi Islam, Kerja Sama Al-Azhar); kanan kartu putih "Pengumuman" bergaris atas emas dengan 4 item bertanggal & ikon PDF.
- Visi & Misi (2 kolom): kartu #064e3b "VISI" dengan pemisah emas + kartu putih "MISI & TUJUAN" bernomor 1–4 berbadge lingkaran emas.
- Program Studi (4 kolom): kartu thumbnail dengan badge "S1/S2" & "Unggul/Baik Sekali" (Pendidikan Agama Islam, Ekonomi Syariah, Hukum Keluarga Islam, Teknik Informatika) + "Detail Program →".
- Fasilitas (galeri 4 kolom): foto membulat beroverlay gelap (Masjid Kampus Al-Hikmah, Perpustakaan Terpadu, Auditorium Utama, Laboratorium Terpadu).
- Testimoni (3 kolom di #ecfdf5): kartu kutipan putih, ikon kutip emas, avatar, nama, peran (Alumni 2023, Mahasiswa Semester 6, Mitra Industri).
- Footer 3 kolom (#064e3b): logo & alamat, Tautan Cepat, Kontak & Sosmed, copyright "© 2026 Universitas Islam Al-Hikmah. Hak cipta dilindungi."

2. Beranda Portal Publik (Mobile Web 375px)
- Versi responsif 1 kolom dari Layar 1: sticky navbar 56px (logo + "UIA Al-Hikmah", pil "Login", hamburger), hero ~420px ("Membina Ilmu, Meneguhkan Adab", CTA ringkas), kartu Rektor berbingkai cincin emas, bagian Agenda (#fef9ee) dengan tab pil geser horizontal & 2 kartu bertumpuk + CTA lebar penuh, Berita & Pengumuman bertumpuk, Visi/Misi bertumpuk, Program Studi & Fasilitas 1–2 kolom, footer #064e3b ringkas.

3. Agenda Kajian — Mode Kalender Bulanan (Desktop Web 1440px)
- Sticky navbar sama ("Agenda" aktif garis emas) + header banner #064e3b (breadcrumb "Beranda / Agenda Kajian", judul "Agenda Kajian & Jadwal Kegiatan").
- Toolbar filter putih tumpang tindih dengan header: pencarian "Cari judul atau pemateri...", dropdown "Semua Kategori" & "Semua Status", tab tersegmentasi kanan ("Daftar Kartu", "Tabel Jadwal", "Kalender" aktif solid emerald).
- Konten 8/4:
  * Kiri (8 kolom): Kartu Kalender "Desember 2026" (panah prev/next, tombol "Hari Ini", grid Sen–Min, 1 Des pada Selasa; hari ini 26 lingkaran soft emerald; terpilih 28 lingkaran solid #064e3b + latar #fef9ee; titik kategori: Kajian emerald tgl 26 & 28, Seminar emas tgl 29, Kegiatan Kampus teal tgl 30 + legenda).
  * Kanan (4 kolom): Panel detail sticky "Agenda Tanggal 28 Des 2026" (badge "2 Kegiatan") berisi 2 kartu ringkas ("Kajian Tafsir Tematik: Etika Digital dalam Islam" 09.00–11.00 WIB, Masjid Kampus; "Halaqah Hadits Arbain An-Nawawi" 16.00–17.30 WIB, Ruang Seminar Lt. 2) dengan tombol "Lihat Detail".
- Footer portal ringkas #064e3b.

4. Agenda Kajian — Mode Daftar Kartu (Desktop Web 1440px)
- Navbar & header sama dengan Layar 3. Toolbar filter menambah dropdown bulan ("Desember 2026 / Semua Bulan") dengan tab "Daftar Kartu" aktif emerald.
- Grid 3 kolom berisi 6 kartu agenda: poster 16:9 dengan overlay blok tanggal kiri atas & badge status kanan atas, tag kategori, judul, ikon waktu & lokasi/Daring Zoom, nama pemateri, tombol "Lihat Detail" + ikon bagikan.
- Paginasi tengah (Prev, 1 aktif, 2, 3, Next) + footer ringkas #064e3b.

5. Dashboard Admin — "Ringkasan Portal" (Desktop Web 1440px)
- Shell Admin: sidebar kiri tetap 260px (#064e3b) dengan logo "UIA Admin Portal", menu berikon (aktif berlatar emerald transparan + garis kiri emas #c89b3c): "Dashboard" (AKTIF); MODUL UTAMA: "Agenda & Kegiatan" (badge emas "Baru"); KONTEN PORTAL: Hero Slider, Sambutan Pimpinan, Berita, Pengumuman, Visi & Misi, Program Studi, Fasilitas, Testimoni, Tautan Sistem; SISTEM: Manajemen Pengguna, Pengaturan Situs. Topbar putih: breadcrumb "Admin / Dashboard", tombol "Lihat Website ↗", notifikasi, avatar "H. Ahmad Ridwan" + badge emas "Super Admin", tombol "Keluar".
- Konten: sapaan "Assalamu'alaikum, H. Ahmad Ridwan" + tombol "+ Tambah Agenda" & "+ Tulis Berita"; baris atas 5 kartu metrik (42 Total Berita, 8 Pengumuman Aktif, 12 Agenda Mendatang, 14 Program Studi, 18 Fasilitas Kampus); baris bawah 2 kartu tabel ringkasan 6/6 ("Agenda Kajian Terdekat" & "Berita Terbaru", 4 baris + "Lihat Semua →").

6. Admin CRUD — Kelola Agenda Kajian (Desktop Web 1440px)
- Shell Admin sama dengan Layar 5 ("Agenda & Kegiatan" aktif di sidebar).
- Header "Agenda Kajian & Jadwal Kegiatan" + tombol "+ Tambah Agenda". Toolbar filter putih: pencarian "Cari judul, pemateri, atau lokasi...", dropdown Kategori, Status, Status Publik, & tombol "Reset".
- Tabel data 5 baris dengan sorotan hover #ecfdf5/50: kolom Urutan (panah naik/turun + angka), Poster & Kegiatan (thumbnail 48x36px + judul + pemateri), Kategori (pil warna), Jadwal (tanggal & jam 2 baris), Lokasi (atau pil "Daring / Zoom"), Status (Akan Datang/Berlangsung/Selesai), Tampil Publik (toggle switch emerald/abu), Aksi ("Ubah" emerald & "Hapus" rose #e11d48).
- Footer kartu: "Menampilkan 1–5 dari 18 agenda" + paginasi bernomor.