<?php

namespace Tests\Feature;

use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudAndUploadTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->superAdmin = User::query()->where('email', 'superadmin@uia.ac.id')->firstOrFail();
    }

    public function test_super_admin_dapat_mengakses_seluruh_halaman_admin_dan_mengelola_user(): void
    {
        $uris = [
            '/admin',
            '/admin/agendas',
            '/admin/news',
            '/admin/announcements',
            '/admin/hero-slides',
            '/admin/leader-messages',
            '/admin/vision-missions',
            '/admin/study-programs',
            '/admin/facilities',
            '/admin/testimonials',
            '/admin/system-links',
            '/admin/settings',
            '/admin/users',
        ];

        foreach ($uris as $uri) {
            $this->actingAs($this->superAdmin)->get($uri)->assertOk();
        }

        // Tidak boleh menonaktifkan atau menghapus akun diri sendiri
        $this->actingAs($this->superAdmin)
            ->patch(route('admin.users.toggle-active', $this->superAdmin))
            ->assertRedirect();
        $this->assertTrue($this->superAdmin->fresh()->is_active);

        $this->actingAs($this->superAdmin)
            ->delete(route('admin.users.destroy', $this->superAdmin))
            ->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $this->superAdmin->id]);
    }

    public function test_validasi_dan_siklus_file_upload_poster_agenda(): void
    {
        Storage::fake('public');

        // Gunakan byte PNG 1x1 valid agar pengujian berjalan tanpa bergantung pada ekstensi PHP GD
        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

        // Tolak gambar > 2 MB
        $tooBig = UploadedFile::fake()->createWithContent('besar.png', $tinyPng . str_repeat('0', 2200 * 1024));
        $this->actingAs($this->superAdmin)->post(route('admin.agendas.store'), [
            'judul' => 'Agenda Poster Terlalu Besar',
            'jenis' => 'Agenda Kajian',
            'kategori' => 'Kajian',
            'pemateri' => 'Ust. Ahmad',
            'lokasi' => 'Masjid Kampus',
            'tanggal_mulai' => '2027-01-20',
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'kuota' => 100,
            'status_acara' => 'Akan Datang',
            'deskripsi' => 'Uji batas ukuran gambar.',
            'gambar' => $tooBig,
        ])->assertSessionHasErrors('gambar');

        // Tolak format non-gambar
        $badType = UploadedFile::fake()->create('bukan-gambar.pdf', 100, 'application/pdf');
        $this->actingAs($this->superAdmin)->post(route('admin.agendas.store'), [
            'judul' => 'Agenda Poster Salah Format',
            'jenis' => 'Agenda Kajian',
            'kategori' => 'Kajian',
            'pemateri' => 'Ust. Ahmad',
            'lokasi' => 'Masjid Kampus',
            'tanggal_mulai' => '2027-01-20',
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'kuota' => 100,
            'status_acara' => 'Akan Datang',
            'deskripsi' => 'Uji format gambar.',
            'gambar' => $badType,
        ])->assertSessionHasErrors('gambar');

        // Upload valid -> tersimpan di disk public
        $poster1 = UploadedFile::fake()->createWithContent('poster-1.png', $tinyPng);
        $this->actingAs($this->superAdmin)->post(route('admin.agendas.store'), [
            'judul' => 'Agenda Dengan Poster',
            'jenis' => 'Agenda Kajian',
            'kategori' => 'Kajian',
            'pemateri' => 'Dr. H. Fauzi',
            'lokasi' => 'Masjid Kampus',
            'tanggal_mulai' => '2027-01-25',
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'kuota' => 150,
            'status_acara' => 'Akan Datang',
            'publikasi' => 'Published',
            'is_active' => 1,
            'is_featured' => 1,
            'deskripsi' => 'Uji unggah poster.',
            'gambar' => $poster1,
        ])->assertRedirect(route('admin.agendas.index'));

        $agenda = Agenda::query()->where('judul', 'Agenda Dengan Poster')->firstOrFail();
        $oldPath = $agenda->gambar;
        Storage::disk('public')->assertExists($oldPath);

        // Toggle active & featured
        $this->actingAs($this->superAdmin)->patch(route('admin.agendas.toggle-active', $agenda));
        $this->assertFalse($agenda->fresh()->is_active);
        $this->actingAs($this->superAdmin)->patch(route('admin.agendas.toggle-featured', $agenda));
        $this->assertFalse($agenda->fresh()->is_featured);

        // Ganti poster -> file lama terhapus, file baru tersimpan
        $poster2 = UploadedFile::fake()->createWithContent('poster-2.png', $tinyPng);
        $this->actingAs($this->superAdmin)->put(route('admin.agendas.update', $agenda), [
            'judul' => 'Agenda Dengan Poster',
            'jenis' => 'Agenda Kajian',
            'kategori' => 'Kajian',
            'pemateri' => 'Dr. H. Fauzi',
            'lokasi' => 'Masjid Kampus',
            'tanggal_mulai' => '2027-01-25',
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'kuota' => 150,
            'status_acara' => 'Akan Datang',
            'publikasi' => 'Published',
            'is_active' => 1,
            'deskripsi' => 'Uji ganti poster.',
            'gambar' => $poster2,
        ])->assertRedirect(route('admin.agendas.index'));

        $newPath = $agenda->fresh()->gambar;
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($newPath);

        // Hapus agenda -> file baru ikut terhapus
        $this->actingAs($this->superAdmin)->delete(route('admin.agendas.destroy', $agenda))
            ->assertRedirect(route('admin.agendas.index'));
        Storage::disk('public')->assertMissing($newPath);
        $this->assertDatabaseMissing('agendas', ['id' => $agenda->id]);
    }

    public function test_validasi_dan_siklus_file_lampiran_pengumuman(): void
    {
        Storage::fake('public');

        // Tolak lampiran > 5 MB
        $tooBigPdf = UploadedFile::fake()->create('besar.pdf', 6000, 'application/pdf');
        $this->actingAs($this->superAdmin)->post(route('admin.announcements.store'), [
            'judul' => 'Pengumuman Lampiran Besar',
            'isi' => 'Uji batas ukuran PDF.',
            'tanggal_terbit' => '2026-12-27',
            'lampiran' => $tooBigPdf,
        ])->assertSessionHasErrors('lampiran');

        // Tolak format tidak diizinkan
        $badExt = UploadedFile::fake()->create('skrip.txt', 10, 'text/plain');
        $this->actingAs($this->superAdmin)->post(route('admin.announcements.store'), [
            'judul' => 'Pengumuman Salah Format',
            'isi' => 'Uji format lampiran.',
            'tanggal_terbit' => '2026-12-27',
            'lampiran' => $badExt,
        ])->assertSessionHasErrors('lampiran');

        // Upload valid -> hapus record menghapus file lampiran
        $pdf = UploadedFile::fake()->create('edaran.pdf', 250, 'application/pdf');
        $this->actingAs($this->superAdmin)->post(route('admin.announcements.store'), [
            'judul' => 'Pengumuman Lampiran Valid',
            'isi' => 'Isi pengumuman valid.',
            'tanggal_terbit' => '2026-12-27',
            'status' => 'published',
            'lampiran' => $pdf,
        ])->assertRedirect(route('admin.announcements.index'));

        $ann = Announcement::query()->where('judul', 'Pengumuman Lampiran Valid')->firstOrFail();
        $filePath = $ann->lampiran;
        Storage::disk('public')->assertExists($filePath);

        $this->actingAs($this->superAdmin)->delete(route('admin.announcements.destroy', $ann))
            ->assertRedirect(route('admin.announcements.index'));
        Storage::disk('public')->assertMissing($filePath);
    }
}
