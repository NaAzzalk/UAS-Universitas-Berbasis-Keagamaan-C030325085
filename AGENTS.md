# Konteks Proyek
**Portal Resmi Universitas Islam Al-Hikmah (UIA)** — Website profil institusi pendidikan tinggi Islam yang modern, responsif, dan terintegrasi dengan modul khusus **Agenda Kajian & Jadwal Kegiatan** (halaman publik dan panel admin CRUD berbasis RBAC).
- **Peran :**  kamu pengembang Laravel senior.
- **Stack Utama:** Laravel (Backend), Blade + Tailwind CSS + Alpine.js (Frontend), MySQL (Database), `spatie/laravel-permission` (RBAC).
- **Identitas Visual:** Palet warna hijau zamrud tua (`#064e3b` / `#047857`) dan aksen emas (`#c89b3c`), tipografi bersih, *mobile-first* (`375px` hingga desktop).
- **Dokumen Acuan:** `docs/PRD.md`. Jangan menambah fitur di luar PRD.
# Aturan proyek

---

# Aturan Wajib (Guardrails)
1. **Bahasa Indonesia:** Gunakan bahasa Indonesia untuk seluruh teks antarmuka, pesan validasi, notifikasi flash, halaman galat (`403`/`404`), dan komentar kode.
2. **Konvensi Laravel:** Gunakan migration, model Eloquent dengan `$fillable` eksplisit, FormRequest untuk validasi server-side, Resource Controller (namespace `Admin` untuk backend), dan Policy/middleware permission.
3. **Jaga Autentikasi & Rahasia:** Jangan menghapus fitur login/autentikasi yang sudah ada. Jangan mengubah isi berkas `.env` dan jangan menulis kredensial/API key ke dalam kode.
4. **Keamanan Dasar:**
   - Wajib proteksi CSRF (`@csrf`) pada setiap form.
   - Hindari `{!! !!}` kecuali untuk konten yang sudah disanitasi; gunakan `{{ }}` untuk mencegah XSS.
   - Validasi tipe dan ukuran unggahan berkas (gambar maks 2 MB: `jpg/png/webp`; lampiran pengumuman maks 5 MB: `pdf/doc/docx`). Simpan ke storage publik (`php artisan storage:link`) dan hapus berkas lama saat data dihapus/diganti.
   - Hindari raw SQL dan fungsi khusus MySQL.
5. **Seeder Wajib:** Setiap tabel/fitur baru wajib disertai seeder data contoh realistis berbahasa Indonesia.
6. **Kerja Bertahap:** Kerjakan **hanya tahap yang diminta** pada setiap prompt. Tampilkan rencana terlebih dahulu .Jangan melompat ke tahap berikutnya sebelum diverifikasi.
7. **Verifikasi Wajib:** Setelah selesai tiap tahap, jalankan dan laporkan hasil dari:
   - `php artisan migrate:fresh --seed`
   - `php artisan route:list`
   - `npm run build` (jika menyentuh aset frontend)
   - `php artisan test` (pada tahap pengujian)

---

# Kriteria Selesai (Ringkas)
- Seluruh seksi beranda dan `/agenda` bersumber dari database dan responsif di layar ponsel (`375px`) maupun desktop.
- Perubahan data dan *toggle* `is_active` di admin langsung tercermin di halaman publik.
- RBAC berjalan ketat sesuai tabel di PRD.
- `php artisan test` dan `npm run build` lulus tanpa error.