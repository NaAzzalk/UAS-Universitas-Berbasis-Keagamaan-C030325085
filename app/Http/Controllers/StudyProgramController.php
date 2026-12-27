<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesPublicUploads;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Models\SystemLink;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    use HandlesPublicUploads;

    public function index(Request $request): View
    {
        $jenjang = trim((string) $request->query('jenjang', ''));
        $akreditasi = trim((string) $request->query('akreditasi', ''));

        $query = StudyProgram::query()->active()->ordered();

        if ($jenjang !== '') {
            $query->where('jenjang', 'LIKE', '%' . $jenjang . '%');
        }

        if ($akreditasi !== '') {
            $query->where('akreditasi', $akreditasi);
        }

        $programs = $query->get()->map(fn (StudyProgram $p) => $this->presentProgram($p));

        $accreditations = StudyProgram::query()
            ->active()
            ->whereNotNull('akreditasi')
            ->distinct()
            ->orderBy('akreditasi')
            ->pluck('akreditasi');

        return view('public.prodi.index', [
            'siteSetting' => SiteSetting::current(),
            'systemLinks' => SystemLink::query()->active()->ordered()->get(),
            'programs' => $programs,
            'filters' => ['jenjang' => $jenjang, 'akreditasi' => $akreditasi],
            'accreditations' => $accreditations,
        ]);
    }

    public function show(string $slug): View
    {
        $record = StudyProgram::query()
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        $others = StudyProgram::query()
            ->active()
            ->where('id', '!=', $record->id)
            ->ordered()
            ->limit(3)
            ->get()
            ->map(fn (StudyProgram $p) => $this->presentProgram($p));

        return view('public.prodi.show', [
            'siteSetting' => SiteSetting::current(),
            'systemLinks' => SystemLink::query()->active()->ordered()->get(),
            'program' => $this->presentProgram($record),
            'others' => $others,
        ]);
    }

    private function presentProgram(StudyProgram $p): array
    {
        return [
            'id' => $p->id,
            'nama' => $p->nama,
            'slug' => $p->slug,
            'jenjang' => $p->jenjang,
            'fakultas' => $p->fakultas,
            'akreditasi' => $p->akreditasi,
            'nama_ketua_prodi' => $p->nama_ketua_prodi,
            'gambar' => $this->resolvePublicUrl($p->gambar),
            'deskripsi' => $p->deskripsi,
            'prospek' => [],
        ];
    }
}
