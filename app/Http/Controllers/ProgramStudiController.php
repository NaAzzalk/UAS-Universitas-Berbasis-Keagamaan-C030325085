<?php

namespace App\Http\Controllers;

use App\Support\PortalDummyData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramStudiController extends Controller
{
    /**
     * Menampilkan daftar program studi dengan filter jenjang dan akreditasi.
     */
    public function index(Request $request): View
    {
        $all = PortalDummyData::studyPrograms()->values();
        $jenjang = trim((string) $request->query('jenjang', ''));
        $akreditasi = trim((string) $request->query('akreditasi', ''));

        $filtered = $all->filter(function (array $item) use ($jenjang, $akreditasi) {
            if ($jenjang !== '' && ! str_contains($item['jenjang'], $jenjang)) {
                return false;
            }
            if ($akreditasi !== '' && $item['akreditasi'] !== $akreditasi) {
                return false;
            }

            return true;
        })->values();

        return view('public.prodi.index', [
            'siteSetting' => PortalDummyData::siteSetting(),
            'systemLinks' => PortalDummyData::systemLinks(),
            'programs' => $filtered,
            'filters' => ['jenjang' => $jenjang, 'akreditasi' => $akreditasi],
            'accreditations' => $all->pluck('akreditasi')->unique()->values(),
        ]);
    }

    /**
     * Menampilkan detail lengkap satu program studi.
     */
    public function show(string $slug): View
    {
        $all = PortalDummyData::studyPrograms()->values();
        $program = $all->firstWhere('slug', $slug);

        abort_if(! $program, 404);

        $others = $all->where('slug', '!=', $slug)->take(3)->values();

        return view('public.prodi.show', [
            'siteSetting' => PortalDummyData::siteSetting(),
            'systemLinks' => PortalDummyData::systemLinks(),
            'program' => $program,
            'others' => $others,
        ]);
    }
}
