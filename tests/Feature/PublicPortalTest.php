<?php

namespace Tests\Feature;

use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\News;
use App\Models\StudyProgram;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_beranda_dan_halaman_daftar_publik_dapat_diakses(): void
    {
        $this->get('/')->assertOk()->assertSee('Universitas Islam Al-Hikmah');
        $this->get('/agenda')->assertOk()->assertSee('Agenda Kajian');
        $this->get('/agenda?mode=tabel')->assertOk();
        $this->get('/agenda?mode=kalender')->assertOk();
        $this->get('/berita')->assertOk();
        $this->get('/pengumuman')->assertOk();
        $this->get('/program-studi')->assertOk();
    }

    public function test_halaman_detail_publik_dan_penolakan_draft(): void
    {
        $agendaPublik = Agenda::query()->publiclyVisible()->firstOrFail();
        $agendaDraft = Agenda::query()->where('publikasi', 'Draft')->firstOrFail();
        $newsPublik = News::query()->published()->firstOrFail();
        $newsDraft = News::query()->where('status', 'draft')->firstOrFail();
        $announcement = Announcement::query()->published()->firstOrFail();
        $prodi = StudyProgram::query()->active()->firstOrFail();

        $this->get(route('agenda.show', $agendaPublik->slug))->assertOk()->assertSee($agendaPublik->judul);
        $this->get(route('agenda.show', $agendaDraft->slug))->assertNotFound();

        $this->get(route('berita.show', $newsPublik->slug))->assertOk()->assertSee($newsPublik->judul);
        $this->get(route('berita.show', $newsDraft->slug))->assertNotFound();

        $this->get(route('pengumuman.show', $announcement->slug))->assertOk()->assertSee($announcement->judul);
        $this->get(route('prodi.show', $prodi->slug))->assertOk()->assertSee($prodi->nama);
        $this->get('/halaman-yang-tidak-ada')->assertNotFound()->assertSee('Halaman Tidak Ditemukan');
    }

    public function test_endpoint_agenda_events_hanya_mengembalikan_data_aktif_dan_published(): void
    {
        $draftAgenda = Agenda::query()->where('publikasi', 'Draft')->firstOrFail();

        $response = $this->getJson('/agenda/events?year=2027&month=1');
        $response->assertOk()
            ->assertJsonStructure(['events', 'total'])
            ->assertJson(['total' => 3]);

        $slugs = collect($response->json('events'))->pluck('slug')->all();
        $this->assertNotContains($draftAgenda->slug, $slugs);

        // Nonaktifkan satu agenda published di bulan Desember 2026 lalu pastikan langsung terfilter
        $activeDec = Agenda::query()->publiclyVisible()->inMonth(2026, 12)->firstOrFail();
        $activeDec->update(['is_active' => false]);

        $decResponse = $this->getJson('/agenda/events?year=2026&month=12');
        $decResponse->assertOk()->assertJson(['total' => 4]);
        $decSlugs = collect($decResponse->json('events'))->pluck('slug')->all();
        $this->assertNotContains($activeDec->slug, $decSlugs);

        // Filter kata kunci
        $filtered = $this->getJson('/agenda/events?year=2026&month=12&q=tafsir');
        $filtered->assertOk()->assertJson(['total' => 1]);
    }
}
