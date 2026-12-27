# Sistem Manajemen Akademik (Mahasiswa & Mata Kuliah)

Aplikasi web sederhana berbasis Laravel 13 untuk mengelola data Mahasiswa beserta Mata Kuliah menggunakan Eloquent ORM, Seeder dan Factory

---

## 👤 Identitas Mahasiswa
* **Nama:** Muhammad Raihan Arrasyid
* **NIM:** C030325085
* **Kelas:** TI-3E

---

## 📝 Deskripsi Proyek
Proyek ini dibuat untuk memenuhi tugas akhir modul praktikum Pemrograman Web. Aplikasi ini menghubungkan dua tabel utama:
1. **`matakuliahs`**: Menyimpan master data mata kuliah (Kode MK, Nama MK, SKS).
2. **`mahasiswas`**: Menyimpan data profil mahasiswa beserta relasi *foreign key* `matakuliah_id`.


## 🛠️ Perintah Artisan yang Digunakan
Berikut adalah daftar perintah Artisan yang dijalankan dalam proses pembuatan dan pengembangan proyek ini:

1. **Pembuatan Model & Migration:**
  
    php artisan make:model Matakuliah -m
    php artisan make:model Mahasiswa -mcr

2. **Pembuatan Factory & Seeder:**
    php artisan make:factory MahasiswaFactory
    php artisan make:seeder AkademikSeeder

3. **Eksekusi Database & Server:**
    php artisan migrate:fresh --seed
    php artisan serve


## 🚀 Cara Menjalankan Proyek
Ikuti langkah-langkah berikut untuk menjalankan proyek di lingkungan lokal:

1. **Clone / Ekstrak Folder Proyek**
     Masuk ke direktori utama proyek di terminal/command prompt.

2. **Install Dependency Composer**
    composer install

3. **Konfigurasi Environment (.env)**

    Buka file .env dan atur koneksi database MySQL:

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=praktikum_laravel
    DB_USERNAME=root
    DB_PASSWORD=

4. **Jalankan Migration & Seeding Data Dummy**
    php artisan migrate:fresh --seed

5. **Jalankan Server Lokal**
    php artisan serve

6. **Akses Aplikasi melalui Browser**
    Buka alamat berikut di browser:

Daftar Mahasiswa: http://127.0.0.1:8000/mahasiswa