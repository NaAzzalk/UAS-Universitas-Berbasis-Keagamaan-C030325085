## Prompt F1 — Pondasi Desain & Komponen Blade

Baca AGENTS.md, docs/PRD.md, dan folder design/.
Tugas: bangun pondasi FRONTEND (design tokens, layout, dan komponen Blade) saja.
- Layout public, admin (sidebar sesuai @can + drawer mobile), serta error 403/404 berbahasa Indonesia
- Komponen Blade reusable: topbar, navbar, footer, judul bagian, card (berita, pengumuman, agenda, prodi, fasilitas, testimoni), badge status, empty state, modal hapus, flash alert, toggle, dan image preview
- Tailwind CSS dan Alpine.js melalui Vite, bukan CDN
- Ikuti design/DESIGN.md
- Jangan ubah migration atau logika backend
Tampilkan rencana dulu. Setelah disetujui, kerjakan dan jalankan npm run build.

## Prompt F2 — Frontend Halaman Publik & `/agenda`

Baca AGENTS.md, docs/PRD.md, dan folder design/.
Tugas: bangun FRONTEND halaman publik saja.
- Beranda: hero slider, sambutan pimpinan, sorotan agenda kajian & kegiatan, berita, pengumuman, visi-misi, program studi, fasilitas, testimoni, dan footer 4 kolom
- Halaman khusus /agenda: filter pencarian/kategori/status/bulan, 3 mode tampilan (daftar kartu, tabel jadwal, kalender bulanan dari /agenda/events), dan detail
- Halaman daftar & detail: berita, pengumuman (tautan lampiran), dan program studi
- Tailwind CSS dan Alpine.js (hero slider, menu mobile, filter tab, kalender) melalui Vite, bukan CDN
- Ikuti design/DESIGN.md
- Data contoh disiapkan di controller jika backend/migration belum ada
Tampilkan rencana dulu. Setelah disetujui, kerjakan, jalankan npm run build,
dan periksa semua route.

## Prompt F3 — Frontend Panel Admin & Login

Baca AGENTS.md, docs/PRD.md, dan folder design/.
Tugas: bangun FRONTEND panel admin dan halaman login saja.
- Halaman login sesuai identitas UIA (pertahankan field, action, dan CSRF bawaan)
- Dashboard: kartu statistik ringkas serta tabel agenda terdekat dan berita terbaru
- CRUD agenda: tabel (filter, urutan, toggle aktif/sorotan, modal hapus) dan form 2 kolom (info kegiatan, jadwal/lokasi, preview poster)
- CRUD berita & pengumuman (role editor terkunci draft, tanpa hapus/terbitkan), modul konten & pengaturan situs (form tunggal sambutan & settings), dan kelola pengguna (super_admin)
- Tailwind CSS dan Alpine.js melalui Vite, bukan CDN; ikuti design/DESIGN.md
Tampilkan rencana dulu. Setelah disetujui, kerjakan, jalankan npm run build,
dan periksa semua route.
