<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesPublicUploads;
use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\LeaderMessage;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Models\SystemLink;
use App\Models\Testimonial;
use App\Models\VisionMission;
use Illuminate\View\View;

class HomeController extends Controller
{
    use HandlesPublicUploads;

    /**
     * Menampilkan beranda utama (11 seksi) langsung dari database dengan eager loading.
     */
    public function index(): View
    {
        $siteSetting = SiteSetting::current();

        $heroSlides = HeroSlide::query()
            ->active()
            ->ordered()
            ->get()
            ->map(fn (HeroSlide $slide) => [
                'eyebrow' => $slide->eyebrow,
                'judul' => $slide->judul,
                'subjudul' => $slide->subjudul,
                'gambar' => $this->resolvePublicUrl($slide->gambar),
                'teks_tombol' => $slide->teks_tombol,
                'tautan_tombol' => $slide->tautan_tombol ?: route('prodi.index'),
                'teks_tombol_sekunder' => $slide->teks_tombol_sekunder,
                'tautan_tombol_sekunder' => $slide->tautan_tombol_sekunder ?: route('agenda.index'),
            ]);

        $leader = LeaderMessage::query()->active()->first();
        $leaderMessage = $leader ? [
            'nama_pimpinan' => $leader->nama_pimpinan,
            'jabatan' => $leader->jabatan,
            'judul' => $leader->judul ?: 'Sambutan Pimpinan',
            'kutipan' => $leader->kutipan,
            'foto' => $this->resolvePublicUrl($leader->foto),
            'isi_sambutan' => array_values(array_filter(preg_split("/\r?\n\r?\n/", (string) $leader->isi_sambutan))),
        ] : [
            'nama_pimpinan' => 'Pimpinan Universitas',
            'jabatan' => 'Universitas Islam Al-Hikmah',
            'judul' => 'Sambutan Pimpinan',
            'kutipan' => '',
            'foto' => null,
            'isi_sambutan' => [],
        ];

        $agendas = Agenda::query()
            ->with('user')
            ->publiclyVisible()
            ->orderByDesc('is_featured')
            ->ordered()
            ->limit(6)
            ->get()
            ->map(fn (Agenda $a) => [
                'id' => $a->id,
                'judul' => $a->judul,
                'slug' => $a->slug,
                'jenis' => $a->jenis,
                'kategori' => $a->kategori,
                'pemateri' => $a->pemateri,
                'lokasi' => $a->lokasi,
                'tanggal' => $a->tanggal_mulai?->toDateString(),
                'jam_mulai' => substr((string) $a->jam_mulai, 0, 5),
                'jam_selesai' => substr((string) $a->jam_selesai, 0, 5),
                'kuota' => $a->kuota,
                'link' => $a->link,
                'status_acara' => $a->status_acara,
                'gambar' => $this->resolvePublicUrl($a->gambar),
                'deskripsi' => $a->deskripsi,
            ]);

        $news = News::query()
            ->with('user')
            ->latestPublished()
            ->limit(6)
            ->get()
            ->map(fn (News $item) => [
                'id' => $item->id,
                'judul' => $item->judul,
                'slug' => $item->slug,
                'kategori' => $item->kategori,
                'ringkasan' => $item->ringkasan,
                'gambar_sampul' => $this->resolvePublicUrl($item->gambar_sampul),
                'tanggal_terbit' => $item->tanggal_terbit?->toDateString(),
                'penulis' => $item->user?->name ?? 'Humas UIA',
            ]);

        $announcements = Announcement::query()
            ->with('user')
            ->published()
            ->notExpired()
            ->orderByDesc('tanggal_terbit')
            ->limit(5)
            ->get()
            ->map(fn (Announcement $item) => [
                'id' => $item->id,
                'judul' => $item->judul,
                'slug' => $item->slug,
                'isi' => $item->isi,
                'lampiran' => $this->resolvePublicUrl($item->lampiran),
                'tanggal_terbit' => $item->tanggal_terbit?->toDateString(),
                'tanggal_berakhir' => $item->tanggal_berakhir?->toDateString(),
            ]);

        $vmRows = VisionMission::query()->active()->ordered()->get();
        $visionMissions = [
            'visi' => $vmRows->firstWhere('jenis', 'visi')?->isi ?? '',
            'misi' => $vmRows->where('jenis', 'misi')->pluck('isi')->values()->all(),
            'tujuan' => $vmRows->where('jenis', 'tujuan')->pluck('isi')->values()->all(),
        ];

        $studyPrograms = StudyProgram::query()
            ->active()
            ->ordered()
            ->limit(4)
            ->get()
            ->map(fn (StudyProgram $p) => [
                'id' => $p->id,
                'nama' => $p->nama,
                'slug' => $p->slug,
                'jenjang' => $p->jenjang,
                'fakultas' => $p->fakultas,
                'akreditasi' => $p->akreditasi,
                'nama_ketua_prodi' => $p->nama_ketua_prodi,
                'gambar' => $this->resolvePublicUrl($p->gambar),
                'deskripsi' => $p->deskripsi,
            ]);

        $facilities = Facility::query()
            ->active()
            ->ordered()
            ->limit(4)
            ->get()
            ->map(fn (Facility $f) => [
                'nama' => $f->nama,
                'deskripsi' => $f->deskripsi,
                'gambar' => $this->resolvePublicUrl($f->gambar),
            ]);

        $testimonials = Testimonial::query()
            ->active()
            ->ordered()
            ->limit(3)
            ->get()
            ->map(fn (Testimonial $t) => [
                'nama' => $t->nama,
                'asal_status' => $t->asal_status,
                'isi_testimoni' => $t->isi_testimoni,
                'foto' => $this->resolvePublicUrl($t->foto),
            ]);

        $systemLinks = SystemLink::query()->active()->ordered()->get();

        return view('public.home', compact(
            'siteSetting',
            'heroSlides',
            'leaderMessage',
            'agendas',
            'news',
            'announcements',
            'visionMissions',
            'studyPrograms',
            'facilities',
            'testimonials',
            'systemLinks',
        ));
    }
}
