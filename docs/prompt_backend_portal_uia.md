## Prompt B1 — Database, Model Eloquent & Seeder

Baca AGENTS.md dan docs/PRD.md.
Tugas: bangun lapisan DATABASE, model Eloquent, dan seeder saja (jangan buat controller/view).
- Migration & model (timestamps, $fillable eksplisit, casts, relasi, dan query scope): site_settings, hero_slides, leader_messages, news, announcements, vision_missions, study_programs, facilities, testimonials, system_links, serta modul khusus agendas
- Tambahkan kolom is_active pada users bila belum ada; indeks pada slug, status, is_active, tanggal_mulai, dan kategori
- Seeder data contoh realistis berbahasa Indonesia (identitas UIA, aset lokal public/images/placeholder, 8–10 agenda lintas bulan/kategori/status)
- Jangan ubah .env atau menghapus sistem login yang sudah ada
Tampilkan rencana dulu. Setelah disetujui, kerjakan, jalankan php artisan migrate:fresh --seed,
dan laporkan ringkasan tabel serta jumlah baris.

## Prompt B2 — RBAC, Policy & Keamanan Login

Baca AGENTS.md dan docs/PRD.md.
Tugas: bangun lapisan RBAC (spatie/laravel-permission), Policy, dan keamanan login saja.
- Pasang spatie/laravel-permission, trait HasRoles di User, alias middleware role/permission di bootstrap/app.php
- RolePermissionSeeder: permission modul.aksi (+ .terbitkan untuk berita, pengumuman, agenda), role super_admin, editor, dan 3 akun uji (berikan sandi yang kuat)
- NewsPolicy & AnnouncementPolicy: editor hanya akses/ubah milik sendiri dan status terkunci draft (tanpa hapus/terbitkan)
- Tolak login akun nonaktif (is_active = false) dan tolak user tanpa role masuk /admin (HTTP 403); buat view errors/403 dan 404 berbahasa Indonesia
Tampilkan rencana dulu. Setelah disetujui, kerjakan, jalankan migrate:fresh --seed,
permission:cache-reset, dan tampilkan tabel matriks role × permission.

## Prompt B3 — Controller Publik, Endpoint Kalender & Admin CRUD

Baca AGENTS.md dan docs/PRD.md.
Tugas: bangun BACKEND controller publik, endpoint kalender, admin CRUD, FormRequest, dan route.
- Publik: HomeController (11 seksi beranda + eager loading), AgendaController (index filter/3 mode, JSON /agenda/events, show slug), serta NewsController, AnnouncementController, dan StudyProgramController
- Admin (namespace Admin, FormRequest, middleware auth + role + permission + Policy): DashboardController, CRUD agendas (+ toggle is_active/is_featured, urutan), news, announcements (editor dipaksa draft di server-side), modul konten (hero, visi-misi, prodi, fasilitas, testimoni, tautan sistem), form tunggal leader-message & settings (super_admin), dan users (super_admin)
- Validasi unggahan file (gambar maks 2 MB, lampiran PDF/DOC maks 5 MB) ke disk public; hapus file lama saat ganti/hapus
Tampilkan rencana dulu. Setelah disetujui, kerjakan dan laporkan hasil php artisan route:list.

## Prompt B4 — Feature Test & Audit Backend

Baca AGENTS.md dan docs/PRD.md.
Tugas: tulis dan jalankan feature test serta audit keamanan backend.
- Uji akses publik (/ , /agenda, /agenda/events, berita, pengumuman, prodi) HTTP 200 dan filter /agenda/events hanya mengembalikan data aktif
- Uji login aktif/gagal/nonaktif, proteksi /admin (guest & user tanpa role), batasan editor, batasan admin_konten di users/settings, serta akses penuh super_admin
- Uji validasi dan penghapusan file upload memakai Storage::fake('public')
- Audit $fillable, query N+1 (eager loading), dan perbarui README.md (instalasi, migrate/seed, storage:link, akun uji + peringatan produksi)
Kerjakan, jalankan php artisan test, dan laporkan hasilnya.
