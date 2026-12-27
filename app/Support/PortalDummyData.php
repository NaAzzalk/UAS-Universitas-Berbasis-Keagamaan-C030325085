<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Penyedia data contoh sementara untuk frontend halaman publik
 * sebelum migration dan model database Portal UIA dibuat.
 */
class PortalDummyData
{
    public static function siteSetting(): array
    {
        return [
            'nama_institusi' => 'Universitas Islam Al-Hikmah',
            'singkatan' => 'UIA Al-Hikmah',
            'tagline' => 'Ilmu • Adab • Peradaban',
            'logo' => null,
            'alamat' => 'Jl. Pendidikan Islam No. 88, Ciputat Timur, Tangerang Selatan, Banten 15412',
            'telepon' => '(021) 7452-8810',
            'email' => 'humas@uia.ac.id',
            'jam_layanan' => 'Senin–Jumat, 08.00–16.00 WIB',
            'facebook' => 'https://facebook.com/uialhikmah',
            'instagram' => 'https://instagram.com/uialhikmah',
            'youtube' => 'https://youtube.com/@uialhikmah',
            'teks_footer' => '© 2026 Universitas Islam Al-Hikmah. Hak cipta dilindungi.',
        ];
    }

    public static function heroSlides(): Collection
    {
        return collect([
            [
                'eyebrow' => 'Portal Akademik Resmi UIA',
                'judul' => 'Membina Ilmu, Meneguhkan Adab, Mencerahkan Peradaban',
                'subjudul' => 'Memadukan tradisi keilmuan Islam otentik dengan riset dan inovasi teknologi modern untuk melahirkan pemimpin masa depan yang berintegritas.',
                'gambar' => asset('images/demo/hero-kampus.jpg'),
                'teks_tombol' => 'Jelajahi Program Studi',
                'tautan_tombol' => route('prodi.index'),
                'teks_tombol_sekunder' => 'Lihat Agenda Kajian',
                'tautan_tombol_sekunder' => route('agenda.index'),
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'eyebrow' => 'Kajian & Diskursus Ilmiah',
                'judul' => 'Merawat Tradisi Keilmuan di Tengah Tantangan Era Digital',
                'subjudul' => 'Ikuti rangkaian kajian tafsir tematik, halaqah hadits, dan seminar nasional terbuka untuk sivitas akademika serta masyarakat umum.',
                'gambar' => asset('images/demo/agenda-tafsir.jpg'),
                'teks_tombol' => 'Buka Kalender Agenda',
                'tautan_tombol' => route('agenda.index', ['mode' => 'kalender']),
                'teks_tombol_sekunder' => 'Berita Kampus',
                'tautan_tombol_sekunder' => route('berita.index'),
                'urutan' => 2,
                'is_active' => true,
            ],
            [
                'eyebrow' => 'Kampus Berdaya Saing Global',
                'judul' => 'Jejaring Riset dan Kemitraan Akademik Internasional',
                'subjudul' => 'Program pertukaran mahasiswa, kolaborasi riset lintas disiplin, dan lingkungan belajar terpadu berstandar unggul.',
                'gambar' => asset('images/demo/berita-wisuda.jpg'),
                'teks_tombol' => 'Kenali Fasilitas',
                'tautan_tombol' => route('home') . '#fasilitas',
                'teks_tombol_sekunder' => 'Pengumuman Resmi',
                'tautan_tombol_sekunder' => route('pengumuman.index'),
                'urutan' => 3,
                'is_active' => true,
            ],
        ]);
    }

    public static function leaderMessage(): array
    {
        return [
            'nama_pimpinan' => 'Prof. Dr. H. Ahmad Fauzi, M.Ag.',
            'jabatan' => 'Rektor Universitas Islam Al-Hikmah',
            'judul' => 'Membangun Generasi Berilmu dan Berakhlak',
            'kutipan' => 'Pendidikan tinggi Islam harus menjadi oase keteladanan intelektual dan moral. Di UIA, setiap mahasiswa dibimbing untuk menguasai disiplin ilmunya secara mendalam sekaligus merawat adab sebagai fondasi pengabdian kepada umat dan bangsa.',
            'foto' => asset('images/demo/rektor.jpg'),
            'isi_sambutan' => [
                'Assalamu\'alaikum warahmatullahi wabarakatuh.',
                'Selamat datang di Portal Resmi Universitas Islam Al-Hikmah (UIA). Di tengah percepatan perubahan sosial dan teknologi, perguruan tinggi memiliki tanggung jawab besar bukan hanya menghasilkan lulusan yang cakap secara profesional, tetapi juga kokoh dalam integritas moral, moderasi beragama, serta kepedulian sosial.',
                'Melalui integrasi khazanah keilmuan Islam dengan sains dan teknologi modern, UIA terus menghadirkan kurikulum adaptif, riset terapan yang berdampak, serta tradisi kajian ilmiah rutin yang menghidupkan atmosfer akademik di seluruh lingkungan kampus.',
                'Semoga portal ini menjadi jendela informasi yang bermanfaat bagi calon mahasiswa, orang tua, mitra, alumni, dan masyarakat luas dalam mengenal serta berkolaborasi bersama Universitas Islam Al-Hikmah.',
                'Wassalamu\'alaikum warahmatullahi wabarakatuh.',
            ],
            'is_active' => true,
        ];
    }

    public static function agendas(): Collection
    {
        return collect([
            [
                'id' => 1,
                'judul' => 'Kajian Tafsir Tematik: Etika Digital dalam Islam',
                'slug' => 'kajian-tafsir-tematik-etika-digital',
                'jenis' => 'Agenda Kajian',
                'kategori' => 'Kajian',
                'pemateri' => 'Dr. KH. M. Luthfi Hakim, M.A.',
                'lokasi' => 'Masjid Kampus Al-Hikmah',
                'tanggal' => '2026-12-28',
                'jam_mulai' => '09:00',
                'jam_selesai' => '11:00',
                'kuota' => 250,
                'link' => 'https://zoom.us/j/uia-tafsir-digital',
                'status_acara' => 'Akan Datang',
                'publikasi' => 'Published',
                'is_active' => true,
                'gambar' => asset('images/demo/agenda-tafsir.jpg'),
                'deskripsi' => 'Kajian tafsir tematik yang mengulas prinsip tabayyun, amanah informasi, dan adab bermedia sosial dari perspektif Al-Qur\'an serta tafsir klasik-kontemporer.',
                'rundown' => [
                    '09.00–09.15 WIB — Pembukaan dan tilawah Al-Qur\'an',
                    '09.15–10.20 WIB — Pemaparan materi inti tafsir tematik',
                    '10.20–10.50 WIB — Sesi tanya jawab dan diskusi interaktif',
                    '10.50–11.00 WIB — Doa penutup dan dokumentasi',
                ],
            ],
            [
                'id' => 2,
                'judul' => 'Halaqah Hadits Arbain An-Nawawi',
                'slug' => 'halaqah-hadits-arbain-an-nawawi',
                'jenis' => 'Agenda Kajian',
                'kategori' => 'Kajian',
                'pemateri' => 'Dr. H. Zainuddin Lubis, M.Ag.',
                'lokasi' => 'Ruang Seminar Lt. 2',
                'tanggal' => '2026-12-28',
                'jam_mulai' => '16:00',
                'jam_selesai' => '17:30',
                'kuota' => 80,
                'link' => null,
                'status_acara' => 'Akan Datang',
                'publikasi' => 'Published',
                'is_active' => true,
                'gambar' => asset('images/demo/agenda-hadits.jpg'),
                'deskripsi' => 'Pembahasan rutin hadits-hadits pokok dalam kitab Al-Arbain An-Nawawiyyah dengan pendekatan sanad, syarah ulama, dan kontekstualisasi kehidupan mahasiswa.',
                'rundown' => [
                    '16.00–16.10 WIB — Muqaddimah dan muroja\'ah hadits sebelumnya',
                    '16.10–17.05 WIB — Pembacaan matan dan syarah hadits',
                    '17.05–17.30 WIB — Diskusi dan doa penutup',
                ],
            ],
            [
                'id' => 3,
                'judul' => 'Simposium Filantropi Islam & Pemberdayaan Umat',
                'slug' => 'simposium-filantropi-islam-pemberdayaan',
                'jenis' => 'Jadwal Kegiatan',
                'kategori' => 'Seminar',
                'pemateri' => 'Prof. Dr. Hj. Siti Rahmawati, M.E.',
                'lokasi' => 'Daring / Zoom Meeting',
                'tanggal' => '2026-12-29',
                'jam_mulai' => '09:00',
                'jam_selesai' => '12:00',
                'kuota' => 400,
                'link' => 'https://zoom.us/j/uia-simposium-filantropi',
                'status_acara' => 'Akan Datang',
                'publikasi' => 'Published',
                'is_active' => true,
                'gambar' => asset('images/demo/agenda-simposium.jpg'),
                'deskripsi' => 'Forum ilmiah nasional yang membahas tata kelola zakat, infak, sedekah, dan wakaf produktif dalam mendukung kemandirian ekonomi masyarakat.',
                'rundown' => [
                    '09.00–09.20 WIB — Sambutan Dekan FEB Syariah',
                    '09.20–10.45 WIB — Paparan panel narasumber nasional',
                    '10.45–11.45 WIB — Diskusi panel dan perumusan rekomendasi',
                    '11.45–12.00 WIB — Penutupan & pembagian e-sertifikat',
                ],
            ],
            [
                'id' => 4,
                'judul' => 'Dzikir & Doa Akhir Tahun Bersama Sivitas',
                'slug' => 'dzikir-dan-doa-akhir-tahun',
                'jenis' => 'Jadwal Kegiatan',
                'kategori' => 'Kegiatan Kampus',
                'pemateri' => 'Ust. H. Abdurrahman Wahid, Lc.',
                'lokasi' => 'Lapangan Utama UIA',
                'tanggal' => '2026-12-30',
                'jam_mulai' => '16:00',
                'jam_selesai' => '17:30',
                'kuota' => 600,
                'link' => null,
                'status_acara' => 'Berlangsung',
                'publikasi' => 'Published',
                'is_active' => true,
                'gambar' => asset('images/demo/agenda-dzikir.jpg'),
                'deskripsi' => 'Momentum muhasabah dan doa bersama seluruh dosen, tenaga kependidikan, serta mahasiswa Universitas Islam Al-Hikmah menyongsong tahun baru dengan semangat pengabdian.',
                'rundown' => [
                    '16.00–16.20 WIB — Pembacaan dzikir bersama',
                    '16.20–17.05 WIB — Tausiyah muhasabah akhir tahun',
                    '17.05–17.30 WIB — Doa bersama dan ramah tamah',
                ],
            ],
            [
                'id' => 5,
                'judul' => 'Bedah Buku Fiqih Muamalah Kontemporer',
                'slug' => 'bedah-buku-fiqih-muamalah-kontemporer',
                'jenis' => 'Agenda Kajian',
                'kategori' => 'Kajian',
                'pemateri' => 'Dr. Hj. Nurul Hidayah, M.H.I.',
                'lokasi' => 'Perpustakaan Terpadu',
                'tanggal' => '2026-12-26',
                'jam_mulai' => '13:00',
                'jam_selesai' => '15:00',
                'kuota' => 120,
                'link' => null,
                'status_acara' => 'Selesai',
                'publikasi' => 'Published',
                'is_active' => true,
                'gambar' => asset('images/demo/agenda-bedah-buku.jpg'),
                'deskripsi' => 'Diskusi mendalam mengenai akad transaksi digital, fintech syariah, dan perlindungan konsumen berdasarkan kaidah fiqih muamalah serta fatwa DSN-MUI.',
                'rundown' => [
                    '13.00–13.15 WIB — Pengantar moderator',
                    '13.15–14.15 WIB — Bedah bab unggulan buku',
                    '14.15–15.00 WIB — Tanya jawab dan foto bersama',
                ],
            ],
            [
                'id' => 6,
                'judul' => 'Seminar Nasional Ekonomi Syariah 2027',
                'slug' => 'seminar-nasional-ekonomi-syariah-2027',
                'jenis' => 'Jadwal Kegiatan',
                'kategori' => 'Seminar',
                'pemateri' => 'Prof. Dr. H. Ahmad Fauzi, M.Ag.',
                'lokasi' => 'Auditorium Utama / Zoom',
                'tanggal' => '2027-01-04',
                'jam_mulai' => '08:30',
                'jam_selesai' => '12:00',
                'kuota' => 500,
                'link' => 'https://youtube.com/@uialhikmah',
                'status_acara' => 'Akan Datang',
                'publikasi' => 'Published',
                'is_active' => true,
                'gambar' => asset('images/demo/agenda-simposium.jpg'),
                'deskripsi' => 'Seminar pembuka tahun akademik 2027 yang mengangkat tema penguatan ekosistem industri halal, pembiayaan inklusif, dan transformasi bank syariah.',
                'rundown' => [
                    '08.30–09.00 WIB — Registrasi peserta',
                    '09.00–09.30 WIB — Keynote speech Rektor UIA',
                    '09.30–11.30 WIB — Sesi paralel & diskusi interaktif',
                    '11.30–12.00 WIB — Penutup',
                ],
            ],
            [
                'id' => 7,
                'judul' => 'Lokakarya AI & Etika Keilmuan Islam',
                'slug' => 'lokakarya-ai-dan-etika-keilmuan',
                'jenis' => 'Jadwal Kegiatan',
                'kategori' => 'Seminar',
                'pemateri' => 'Ir. Rizky Maulana, M.Kom.',
                'lokasi' => 'Laboratorium Terpadu Lt. 3',
                'tanggal' => '2027-01-09',
                'jam_mulai' => '09:00',
                'jam_selesai' => '12:30',
                'kuota' => 60,
                'link' => 'https://zoom.us/j/uia-lokakarya-ai',
                'status_acara' => 'Akan Datang',
                'publikasi' => 'Published',
                'is_active' => true,
                'gambar' => asset('images/demo/agenda-lokakarya.jpg'),
                'deskripsi' => 'Pelatihan praktis pemanfaatan kecerdasan buatan untuk riset akademik secara bertanggung jawab, transparan, dan selaras nilai integritas ilmiah.',
                'rundown' => [
                    '09.00–10.00 WIB — Pengenalan etika AI dalam riset',
                    '10.00–11.45 WIB — Praktik langsung alur riset terbantu AI',
                    '11.45–12.30 WIB — Evaluasi karya dan tanya jawab',
                ],
            ],
            [
                'id' => 8,
                'judul' => 'Kajian Subuh: Spiritualitas Mahasiswa di Era Modern',
                'slug' => 'kajian-subuh-spiritualitas-mahasiswa',
                'jenis' => 'Agenda Kajian',
                'kategori' => 'Kajian',
                'pemateri' => 'KH. Fathurrahman, M.Pd.I.',
                'lokasi' => 'Masjid Kampus Al-Hikmah',
                'tanggal' => '2027-01-15',
                'jam_mulai' => '05:15',
                'jam_selesai' => '06:30',
                'kuota' => 300,
                'link' => null,
                'status_acara' => 'Akan Datang',
                'publikasi' => 'Published',
                'is_active' => true,
                'gambar' => asset('images/demo/fasilitas-masjid.jpg'),
                'deskripsi' => 'Kajian ba\'da Subuh rutin bulanan untuk membangun ketenangan jiwa, kedisiplinan ibadah, dan ketangguhan karakter bagi mahasiswa.',
                'rundown' => [
                    '05.15–06.00 WIB — Tausiyah spiritualitas pagi',
                    '06.00–06.15 WIB — Tanya jawab ringan',
                    '06.15–06.30 WIB — Doa dan sarapan bersama',
                ],
            ],
            [
                'id' => 9,
                'judul' => 'Aksi Bakti Sosial & Layanan Kesehatan Gratis',
                'slug' => 'aksi-bakti-sosial-kesehatan-gratis',
                'jenis' => 'Jadwal Kegiatan',
                'kategori' => 'Kegiatan Kampus',
                'pemateri' => 'Tim Pengabdian Masyarakat UIA',
                'lokasi' => 'Halaman Gedung Rektorat',
                'tanggal' => '2027-01-22',
                'jam_mulai' => '08:00',
                'jam_selesai' => '13:00',
                'kuota' => 200,
                'link' => null,
                'status_acara' => 'Akan Datang',
                'publikasi' => 'Published',
                'is_active' => true,
                'gambar' => asset('images/demo/agenda-dzikir.jpg'),
                'deskripsi' => 'Kegiatan pengabdian kepada masyarakat sekitar kampus berupa pemeriksaan kesehatan gratis, edukasi gizi keluarga, dan santunan sosial.',
                'rundown' => [
                    '08.00–08.30 WIB — Pembukaan dan doa',
                    '08.30–12.00 WIB — Layanan kesehatan dan pembagian paket sosial',
                    '12.00–13.00 WIB — Penutup',
                ],
            ],
        ]);
    }

    public static function news(): Collection
    {
        return collect([
            [
                'id' => 1,
                'judul' => 'Program Studi PAI Raih Akreditasi Unggul BAN-PT',
                'slug' => 'prodi-pai-raih-akreditasi-unggul-ban-pt',
                'kategori' => 'Prestasi',
                'ringkasan' => 'Pencapaian peringkat akreditasi tertinggi berkat inovasi kurikulum integratif, publikasi dosen, dan keterlibatan alumni di tingkat nasional.',
                'isi' => [
                    'Program Studi Pendidikan Agama Islam (PAI) Universitas Islam Al-Hikmah resmi meraih peringkat Akreditasi Unggul dari Badan Akreditasi Nasional Perguruan Tinggi (BAN-PT) untuk periode lima tahun mendatang.',
                    'Capaian ini merupakan buah dari kolaborasi berkelanjutan antara pimpinan fakultas, dosen, mahasiswa, tenaga kependidikan, serta para alumni yang konsisten meningkatkan mutu pembelajaran berbasis riset dan teknologi pendidikan.',
                    'Rektor UIA menyampaikan apresiasi mendalam dan berharap prestasi ini mendorong seluruh program studi lain untuk terus memperkuat budaya mutu akademik serta pelayanan kepada masyarakat.',
                ],
                'gambar_sampul' => asset('images/demo/berita-pai.jpg'),
                'penulis' => 'Humas UIA',
                'tanggal_terbit' => '2026-12-22',
                'status' => 'published',
            ],
            [
                'id' => 2,
                'judul' => 'Wisuda ke-24 UIA Luluskan 840 Sarjana dan Magister',
                'slug' => 'wisuda-ke-24-uia-luluskan-840-sarjana-magister',
                'kategori' => 'Akademik',
                'ringkasan' => 'Prosesi berlangsung khidmat di Auditorium Utama dengan pesan pengabdian, etika keilmuan, dan kesiapan berkontribusi bagi masyarakat.',
                'isi' => [
                    'Universitas Islam Al-Hikmah kembali menyelenggarakan Sidang Senat Terbuka Wisuda ke-24 yang mengukuhkan 840 lulusan program Sarjana (S1) dan Magister (S2) dari berbagai fakultas.',
                    'Dalam orasi ilmiahnya, pimpinan universitas menekankan pentingnya memadukan kompetensi profesional dengan keteladanan akhlak karimah agar lulusan mampu menjadi solusi nyata di tengah masyarakat.',
                    'Wisuda kali ini juga menganugerahkan penghargaan kepada 12 lulusan berprestasi akademik terbaik serta penerima beasiswa tahfidz Al-Qur\'an.',
                ],
                'gambar_sampul' => asset('images/demo/berita-wisuda.jpg'),
                'penulis' => 'Biro Akademik',
                'tanggal_terbit' => '2026-12-18',
                'status' => 'published',
            ],
            [
                'id' => 3,
                'judul' => 'Mahasiswa UIA Juara 1 Debat Ekonomi Islam Nasional',
                'slug' => 'mahasiswa-uia-juara-1-debat-ekonomi-islam-nasional',
                'kategori' => 'Kemahasiswaan',
                'ringkasan' => 'Tim delegasi Fakultas Ekonomi dan Bisnis Islam mengungguli 32 perguruan tinggi dalam kompetisi debat ilmiah tingkat nasional.',
                'isi' => [
                    'Delegasi mahasiswa Program Studi Ekonomi Syariah UIA berhasil menyabet Juara 1 pada ajang Kompetisi Debat Ekonomi Islam Nasional 2026 yang diikuti 32 universitas dari seluruh Indonesia.',
                    'Argumentasi berbasis data empiris, penguasaan maqashid syariah, dan kemampuan komunikasi yang runtut menjadi keunggulan utama tim UIA pada babak final.',
                    'Fakultas berkomitmen terus memperluas pembinaan minat bakat ilmiah dan pendampingan kompetisi internasional bagi seluruh mahasiswa.',
                ],
                'gambar_sampul' => asset('images/demo/berita-debat.jpg'),
                'penulis' => 'Bagian Kemahasiswaan',
                'tanggal_terbit' => '2026-12-12',
                'status' => 'published',
            ],
            [
                'id' => 4,
                'judul' => 'Penandatanganan MoU Pertukaran Mahasiswa dengan Al-Azhar',
                'slug' => 'penandatanganan-mou-pertukaran-mahasiswa-al-azhar',
                'kategori' => 'Kerja Sama',
                'ringkasan' => 'Membuka peluang riset bersama, kuliah tamu internasional, dan program beasiswa studi musim gugur di Kairo.',
                'isi' => [
                    'Universitas Islam Al-Hikmah menandatangani nota kesepahaman (MoU) kerja sama akademik dengan mitra perguruan tinggi di Kairo untuk memperkuat jejaring keilmuan global.',
                    'Ruang lingkup kerja sama meliputi pertukaran mahasiswa dan dosen, penyelenggaraan seminar internasional bersama, serta akses digital terhadap koleksi manuskrip keislaman.',
                    'Pendaftaran seleksi gelombang pertama bagi mahasiswa semester lima ke atas dijadwalkan dibuka pada awal semester genap 2026/2027.',
                ],
                'gambar_sampul' => asset('images/demo/berita-alazhar.jpg'),
                'penulis' => 'Kantor Kerja Sama',
                'tanggal_terbit' => '2026-12-05',
                'status' => 'published',
            ],
            [
                'id' => 5,
                'judul' => 'Workshop Penulisan Jurnal Bereputasi bagi Dosen Muda',
                'slug' => 'workshop-penulisan-jurnal-bereputasi-dosen-muda',
                'kategori' => 'Riset',
                'ringkasan' => 'Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) memfasilitasi pendampingan publikasi artikel ilmiah terindeks nasional dan internasional.',
                'isi' => [
                    'Sebanyak 45 dosen muda mengikuti workshop intensif strategi penulisan dan publikasi jurnal ilmiah bereputasi yang diselenggarakan LPPM UIA selama dua hari.',
                    'Materi mencakup struktur artikel empiris, manajemen referensi modern, pemilihan jurnal sasaran yang kredibel, serta simulasi tanggapan terhadap catatan reviewer.',
                ],
                'gambar_sampul' => asset('images/demo/agenda-lokakarya.jpg'),
                'penulis' => 'LPPM UIA',
                'tanggal_terbit' => '2026-11-28',
                'status' => 'published',
            ],
            [
                'id' => 6,
                'judul' => 'Revitalisasi Perpustakaan Digital & Ruang Koleksi Turats',
                'slug' => 'revitalisasi-perpustakaan-digital-ruang-turats',
                'kategori' => 'Fasilitas',
                'ringkasan' => 'Hadir dengan area baca kolaboratif yang lebih tenang, akses ribuan jurnal daring, dan katalog digital kitab klasik.',
                'isi' => [
                    'Perpustakaan Terpadu UIA merampungkan revitalisasi lantai dua dengan menghadirkan ruang diskusi kelompok kedap suara serta ruang khusus koleksi kitab turats terindeks.',
                    'Sivitas akademika kini dapat memesan ruang baca dan mengakses pangkalan data e-journal secara lebih cepat melalui terminal layanan mandiri di lobi perpustakaan.',
                ],
                'gambar_sampul' => asset('images/demo/fasilitas-perpustakaan.jpg'),
                'penulis' => 'Humas UIA',
                'tanggal_terbit' => '2026-11-20',
                'status' => 'published',
            ],
        ]);
    }

    public static function announcements(): Collection
    {
        return collect([
            [
                'id' => 1,
                'judul' => 'Jadwal Pengisian KRS Semester Genap 2026/2027',
                'slug' => 'jadwal-pengisian-krs-semester-genap-2026-2027',
                'isi' => [
                    'Diberitahukan kepada seluruh mahasiswa aktif Universitas Islam Al-Hikmah bahwa pengisian Kartu Rencana Studi (KRS) Semester Genap Tahun Akademik 2026/2027 akan dilaksanakan pada tanggal 11 hingga 22 Januari 2027.',
                    'Mahasiswa wajib berkonsultasi dengan Dosen Pembimbing Akademik sebelum melakukan validasi mata kuliah. Pastikan tidak ada tanggungan administrasi akademik agar akses pengisian berjalan lancar.',
                ],
                'lampiran' => asset('dokumen/jadwal-krs-genap-2026-2027.pdf'),
                'nama_lampiran' => 'Jadwal-KRS-Genap-2026-2027.pdf',
                'tanggal_terbit' => '2026-12-24',
                'tanggal_berakhir' => '2027-01-25',
                'status' => 'published',
            ],
            [
                'id' => 2,
                'judul' => 'Pembukaan Beasiswa Tahfidz & Prestasi Akademik',
                'slug' => 'pembukaan-beasiswa-tahfidz-dan-prestasi-akademik',
                'isi' => [
                    'Universitas Islam Al-Hikmah membuka pendaftaran Beasiswa Tahfidz Al-Qur\'an (minimal hafalan 10 juz) dan Beasiswa Prestasi Akademik untuk semester genap 2026/2027.',
                    'Berkas persyaratan dikumpulkan melalui bagian kemahasiswaan paling lambat 18 Januari 2027 untuk mengikuti tahapan seleksi wawancara dan uji hafalan.',
                ],
                'lampiran' => asset('dokumen/panduan-uas-ganjil-cbt.pdf'),
                'nama_lampiran' => 'Panduan-Beasiswa-Tahfidz-2027.pdf',
                'tanggal_terbit' => '2026-12-20',
                'tanggal_berakhir' => '2027-01-20',
                'status' => 'published',
            ],
            [
                'id' => 3,
                'judul' => 'Panduan Pelaksanaan UAS Ganjil Berbasis CBT',
                'slug' => 'panduan-pelaksanaan-uas-ganjil-berbasis-cbt',
                'isi' => [
                    'Seluruh peserta Ujian Akhir Semester (UAS) Ganjil dimohon membaca panduan tata tertib ujian berbasis Computer Based Test (CBT) yang terlampir.',
                    'Peserta diharapkan hadir minimal 20 menit sebelum jadwal ujian dimulai dengan membawa kartu ujian dan identitas mahasiswa aktif.',
                ],
                'lampiran' => asset('dokumen/panduan-uas-ganjil-cbt.pdf'),
                'nama_lampiran' => 'Panduan-UAS-Ganjil-CBT.pdf',
                'tanggal_terbit' => '2026-12-15',
                'tanggal_berakhir' => '2027-01-10',
                'status' => 'published',
            ],
            [
                'id' => 4,
                'judul' => 'Edaran Libur Akhir Tahun & Layanan Administrasi',
                'slug' => 'edaran-libur-akhir-tahun-layanan-administrasi',
                'isi' => [
                    'Menindaklanjuti kalender akademik dan libur bersama akhir tahun, layanan administrasi tatap muka di kampus tutup sementara pada tanggal 31 Desember 2026 hingga 1 Januari 2027.',
                    'Pelayanan kembali beroperasi normal pada hari Senin, 4 Januari 2027 pukul 08.00–16.00 WIB. Kebutuhan mendesak dapat disampaikan melalui email humas@uia.ac.id.',
                ],
                'lampiran' => asset('dokumen/edaran-libur-akhir-tahun.pdf'),
                'nama_lampiran' => 'Edaran-Libur-Akhir-Tahun.pdf',
                'tanggal_terbit' => '2026-12-09',
                'tanggal_berakhir' => '2027-01-05',
                'status' => 'published',
            ],
        ]);
    }

    public static function visionMissions(): array
    {
        return [
            'visi' => 'Menjadi universitas Islam terkemuka di Asia Tenggara yang unggul dalam integrasi ilmu pengetahuan, teknologi, dan adab Qurani pada tahun 2035.',
            'misi' => [
                'Menyelenggarakan pendidikan tinggi bermutu yang memadukan khazanah keilmuan Islam dan sains kontemporer.',
                'Mengembangkan riset terapan dan publikasi ilmiah bereputasi yang memberi solusi nyata bagi masyarakat.',
                'Membina karakter sivitas akademika yang berakhlak mulia, moderat, dan berjiwa kepemimpinan amanah.',
                'Memperluas jejaring kemitraan global dengan perguruan tinggi, lembaga keislaman, dan industri strategis.',
            ],
            'tujuan' => [
                'Menghasilkan lulusan berintegritas yang kompeten secara akademik maupun profesional.',
                'Mewujudkan tata kelola universitas yang transparan, akuntabel, dan berorientasi mutu berkelanjutan.',
            ],
        ];
    }

    public static function studyPrograms(): Collection
    {
        return collect([
            [
                'id' => 1,
                'nama' => 'Pendidikan Agama Islam',
                'slug' => 'pendidikan-agama-islam',
                'jenjang' => 'S1/S2',
                'fakultas' => 'Fakultas Tarbiyah dan Keguruan',
                'akreditasi' => 'Unggul',
                'nama_ketua_prodi' => 'Dr. H. Rahmat Hidayat, M.Pd.I.',
                'gambar' => asset('images/demo/prodi-pai.jpg'),
                'deskripsi' => 'Menyiapkan pendidik, pengembang kurikulum, dan akademisi pendidikan Islam yang inovatif, berwawasan moderasi, serta adaptif terhadap pembelajaran digital.',
                'prospek' => ['Guru & Dosen PAI', 'Pengembang Kurikulum', 'Peneliti Pendidikan Islam', 'Pengelola Lembaga Pendidikan'],
            ],
            [
                'id' => 2,
                'nama' => 'Ekonomi Syariah',
                'slug' => 'ekonomi-syariah',
                'jenjang' => 'S1/S2',
                'fakultas' => 'Fakultas Ekonomi dan Bisnis Islam',
                'akreditasi' => 'Unggul',
                'nama_ketua_prodi' => 'Prof. Dr. Hj. Siti Rahmawati, M.E.',
                'gambar' => asset('images/demo/prodi-esy.jpg'),
                'deskripsi' => 'Fokus pada pengembangan keuangan syariah, perbankan, filantropi Islam, serta kewirausahaan halal berbasis riset pasar dan etika bisnis Islami.',
                'prospek' => ['Analis Keuangan Syariah', 'Manajer Bank Syariah', 'Pengelola ZISWAF', 'Wirausaha Industri Halal'],
            ],
            [
                'id' => 3,
                'nama' => 'Hukum Keluarga Islam',
                'slug' => 'hukum-keluarga-islam',
                'jenjang' => 'S1',
                'fakultas' => 'Fakultas Syariah dan Hukum',
                'akreditasi' => 'Baik Sekali',
                'nama_ketua_prodi' => 'Dr. Hj. Nurul Hidayah, M.H.I.',
                'gambar' => asset('images/demo/prodi-hki.jpg'),
                'deskripsi' => 'Mengkaji hukum keluarga, peradilan agama, mediasi, serta regulasi wakaf dan waris secara komprehensif melalui perpaduan fikih klasik dan hukum positif Indonesia.',
                'prospek' => ['Hakim Peradilan Agama', 'Mediator & Konsultan Hukum', 'Advokat Syariah', 'Penghulu & Penyuluh Agama'],
            ],
            [
                'id' => 4,
                'nama' => 'Teknik Informatika',
                'slug' => 'teknik-informatika',
                'jenjang' => 'S1',
                'fakultas' => 'Fakultas Sains dan Teknologi',
                'akreditasi' => 'Baik Sekali',
                'nama_ketua_prodi' => 'Ir. Rizky Maulana, M.Kom.',
                'gambar' => asset('images/demo/agenda-lokakarya.jpg'),
                'deskripsi' => 'Mengintegrasikan rekayasa perangkat lunak, kecerdasan buatan, dan keamanan siber dengan nilai etika keilmuan Islam untuk membangun teknologi yang bermaslahat.',
                'prospek' => ['Software Engineer', 'Data & AI Specialist', 'Cyber Security Analyst', 'Arsitek Sistem Informasi'],
            ],
            [
                'id' => 5,
                'nama' => 'Ilmu Al-Qur\'an dan Tafsir',
                'slug' => 'ilmu-al-quran-dan-tafsir',
                'jenjang' => 'S1',
                'fakultas' => 'Fakultas Ushuluddin',
                'akreditasi' => 'Unggul',
                'nama_ketua_prodi' => 'Dr. KH. M. Luthfi Hakim, M.A.',
                'gambar' => asset('images/demo/agenda-tafsir.jpg'),
                'deskripsi' => 'Mendalami ulumul Qur\'an, metodologi tafsir klasik hingga kontemporer, serta kajian tematik untuk menjawab persoalan kebangsaan dan kemanusiaan.',
                'prospek' => ['Peneliti & Mufassir Muda', 'Dosen & Pengajar Tahfidz', 'Penulis Konten Keislaman', 'Editor Naskah Ilmiah'],
            ],
            [
                'id' => 6,
                'nama' => 'Manajemen Bisnis Syariah',
                'slug' => 'manajemen-bisnis-syariah',
                'jenjang' => 'D4/S1',
                'fakultas' => 'Fakultas Ekonomi dan Bisnis Islam',
                'akreditasi' => 'Baik',
                'nama_ketua_prodi' => 'Dr. H. Arif Budiman, M.M.',
                'gambar' => asset('images/demo/berita-debat.jpg'),
                'deskripsi' => 'Membentuk manajer operasional, pemasaran, dan sumber daya insani yang mahir mengelola bisnis berkelanjutan berlandaskan prinsip kejujuran dan keadilan.',
                'prospek' => ['Manajer Operasional', 'Digital Marketing Syariah', 'Konsultan UMKM Halal', 'Business Analyst'],
            ],
        ]);
    }

    public static function facilities(): Collection
    {
        return collect([
            [
                'nama' => 'Masjid Kampus Al-Hikmah',
                'deskripsi' => 'Pusat ibadah berkapasitas 2.500 jamaah sekaligus ruang utama kajian ilmiah dan pembinaan spiritual mahasiswa.',
                'gambar' => asset('images/demo/fasilitas-masjid.jpg'),
            ],
            [
                'nama' => 'Perpustakaan Terpadu',
                'deskripsi' => 'Koleksi buku akademik, jurnal digital internasional, serta ruang baca kitab turats yang tenang dan modern.',
                'gambar' => asset('images/demo/fasilitas-perpustakaan.jpg'),
            ],
            [
                'nama' => 'Auditorium Utama',
                'deskripsi' => 'Gedung serbaguna berstandar akustik modern untuk wisuda, seminar nasional, dan konferensi internasional.',
                'gambar' => asset('images/demo/agenda-simposium.jpg'),
            ],
            [
                'nama' => 'Laboratorium Terpadu',
                'deskripsi' => 'Fasilitas praktikum rekayasa perangkat lunak, riset data, dan multimedia untuk menunjang inovasi mahasiswa.',
                'gambar' => asset('images/demo/fasilitas-lab.jpg'),
            ],
        ]);
    }

    public static function testimonials(): Collection
    {
        return collect([
            [
                'nama' => 'Nadia Azzahra, S.E.',
                'asal_status' => 'Alumni 2023 • Ekonomi Syariah',
                'isi_testimoni' => 'Pembinaan riset dan adab di UIA membentuk kesiapan saya saat berkarier di lembaga perbankan syariah nasional.',
                'foto' => null,
            ],
            [
                'nama' => 'Muhammad Farhan',
                'asal_status' => 'Mahasiswa Semester 6 • PAI',
                'isi_testimoni' => 'Suasana masjid kampus, perpustakaan yang nyaman, dan kajian ilmiah rutin membuat proses kuliah terasa sangat bermakna.',
                'foto' => null,
            ],
            [
                'nama' => 'Ir. Hendra Kusuma',
                'asal_status' => 'Mitra Industri Teknologi',
                'isi_testimoni' => 'Lulusan Teknik Informatika UIA memiliki kompetensi teknis yang kuat sekaligus etika profesional yang sangat baik.',
                'foto' => null,
            ],
        ]);
    }

    public static function systemLinks(): Collection
    {
        return collect([
            ['nama' => 'Perpustakaan Digital', 'url' => '#fasilitas'],
            ['nama' => 'Kalender Agenda UIA', 'url' => route('agenda.index', ['mode' => 'kalender'])],
            ['nama' => 'Arsip Pengumuman', 'url' => route('pengumuman.index')],
        ]);
    }
}
