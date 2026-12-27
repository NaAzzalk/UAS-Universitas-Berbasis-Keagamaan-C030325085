<?php

namespace Tests\Feature;

use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\News;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditorRestrictionsTest extends TestCase
{
    use RefreshDatabase;

    private User $editor;

    private User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->editor = User::query()->where('email', 'editor@uia.ac.id')->firstOrFail();
        $this->superAdmin = User::query()->where('email', 'superadmin@uia.ac.id')->firstOrFail();
    }

    public function test_editor_tidak_bisa_mengakses_users_settings_dan_modul_super_admin(): void
    {
        $blocked = [
            '/admin/users',
            '/admin/settings',
            '/admin/hero-slides',
            '/admin/leader-messages',
            '/admin/vision-missions',
            '/admin/study-programs',
            '/admin/facilities',
            '/admin/testimonials',
            '/admin/system-links',
        ];

        foreach ($blocked as $uri) {
            $this->actingAs($this->editor)->get($uri)->assertForbidden();
        }
    }

    public function test_editor_dipaksa_draft_saat_menambah_berita_pengumuman_dan_agenda(): void
    {
        // Coba paksa status published via payload pada Berita
        $this->actingAs($this->editor)->post(route('admin.news.store'), [
            'judul' => 'Berita Uji Editor',
            'kategori' => 'Kampus',
            'ringkasan' => 'Ringkasan singkat berita uji.',
            'isi' => 'Isi berita uji oleh editor.',
            'status' => 'published',
        ])->assertRedirect(route('admin.news.index'));

        $this->assertDatabaseHas('news', [
            'judul' => 'Berita Uji Editor',
            'user_id' => $this->editor->id,
            'status' => 'draft',
            'tanggal_terbit' => null,
        ]);

        // Coba paksa status published via payload pada Pengumuman
        $this->actingAs($this->editor)->post(route('admin.announcements.store'), [
            'judul' => 'Pengumuman Uji Editor',
            'isi' => 'Isi pengumuman uji.',
            'tanggal_terbit' => '2026-12-27',
            'status' => 'published',
        ])->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseHas('announcements', [
            'judul' => 'Pengumuman Uji Editor',
            'user_id' => $this->editor->id,
            'status' => 'draft',
        ]);

        // Coba paksa Published + is_active + is_featured via payload pada Agenda
        $this->actingAs($this->editor)->post(route('admin.agendas.store'), [
            'judul' => 'Usulan Agenda Editor',
            'jenis' => 'Agenda Kajian',
            'kategori' => 'Kajian',
            'pemateri' => 'Ust. Uji Coba',
            'lokasi' => 'Ruang Diskusi',
            'tanggal_mulai' => '2027-01-18',
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'kuota' => 50,
            'status_acara' => 'Akan Datang',
            'publikasi' => 'Published',
            'is_active' => 1,
            'is_featured' => 1,
            'deskripsi' => 'Deskripsi usulan agenda.',
        ])->assertRedirect(route('admin.agendas.index'));

        $this->assertDatabaseHas('agendas', [
            'judul' => 'Usulan Agenda Editor',
            'user_id' => $this->editor->id,
            'publikasi' => 'Draft',
            'is_active' => false,
            'is_featured' => false,
        ]);
    }

    public function test_editor_tidak_bisa_ubah_milik_orang_lain_atau_yang_sudah_published_dan_tidak_bisa_hapus_terbitkan(): void
    {
        $ownDraftNews = News::query()->where('user_id', $this->editor->id)->where('status', 'draft')->firstOrFail();
        $ownPubNews = News::query()->where('user_id', $this->editor->id)->where('status', 'published')->firstOrFail();
        $otherNews = News::query()->where('user_id', $this->superAdmin->id)->firstOrFail();

        $this->actingAs($this->editor)->get(route('admin.news.edit', $ownDraftNews))->assertOk();
        $this->actingAs($this->editor)->get(route('admin.news.edit', $ownPubNews))->assertForbidden();
        $this->actingAs($this->editor)->get(route('admin.news.edit', $otherNews))->assertForbidden();
        $this->actingAs($this->editor)->delete(route('admin.news.destroy', $ownDraftNews))->assertForbidden();
        $this->actingAs($this->editor)->patch(route('admin.news.toggle-publish', $ownDraftNews))->assertForbidden();

        $otherAnn = Announcement::query()->where('user_id', $this->superAdmin->id)->firstOrFail();
        $this->actingAs($this->editor)->get(route('admin.announcements.edit', $otherAnn))->assertForbidden();
        $this->actingAs($this->editor)->delete(route('admin.announcements.destroy', $otherAnn))->assertForbidden();
        $this->actingAs($this->editor)->patch(route('admin.announcements.toggle-publish', $otherAnn))->assertForbidden();

        $otherAgenda = Agenda::query()->where('user_id', $this->superAdmin->id)->firstOrFail();
        $this->actingAs($this->editor)->get(route('admin.agendas.edit', $otherAgenda))->assertForbidden();
        $this->actingAs($this->editor)->delete(route('admin.agendas.destroy', $otherAgenda))->assertForbidden();
        $this->actingAs($this->editor)->patch(route('admin.agendas.toggle-active', $otherAgenda))->assertForbidden();
    }
}
