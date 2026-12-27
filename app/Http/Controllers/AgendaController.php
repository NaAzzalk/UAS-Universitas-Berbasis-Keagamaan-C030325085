<?php

namespace App\Http\Controllers;

use App\Support\PortalDummyData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class AgendaController extends Controller
{
    /**
     * Menampilkan halaman khusus Agenda Kajian & Jadwal Kegiatan (3 mode tampilan).
     */
    public function index(Request $request): View
    {
        $siteSetting = PortalDummyData::siteSetting();
        $systemLinks = PortalDummyData::systemLinks();
        $allActive = PortalDummyData::agendas()
            ->where('is_active', true)
            ->sortBy('tanggal')
            ->values();

        // Statistik ringkas untuk bagian atas halaman
        $stats = [
            'kajian' => $allActive->where('jenis', 'Agenda Kajian')->count(),
            'kegiatan' => $allActive->where('jenis', 'Jadwal Kegiatan')->count(),
            'akan_datang' => $allActive->where('status_acara', 'Akan Datang')->count(),
        ];

        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'jenis' => trim((string) $request->query('jenis', '')),
            'kategori' => trim((string) $request->query('kategori', '')),
            'status' => trim((string) $request->query('status', '')),
            'bulan' => trim((string) $request->query('bulan', '')),
        ];

        $mode = (string) $request->query('mode', 'kartu');
        if (! in_array($mode, ['kartu', 'tabel', 'kalender'], true)) {
            $mode = 'kartu';
        }

        $filtered = $this->applyFilters($allActive, $filters);

        // Daftar pilihan bulan dari data agenda
        $monthOptions = $allActive
            ->map(fn (array $item) => Carbon::parse($item['tanggal'])->format('Y-m'))
            ->unique()
            ->sort()
            ->values()
            ->mapWithKeys(fn (string $ym) => [
                $ym => Carbon::createFromFormat('Y-m', $ym)->locale('id')->translatedFormat('F Y'),
            ]);

        $categories = $allActive->pluck('kategori')->unique()->values();
        $statuses = ['Akan Datang', 'Berlangsung', 'Selesai'];

        // Paginasi 6 kartu per halaman untuk mode kartu
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 6;
        $agendas = new LengthAwarePaginator(
            $filtered->forPage($page, $perPage)->values(),
            $filtered->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('public.agenda.index', [
            'siteSetting' => $siteSetting,
            'systemLinks' => $systemLinks,
            'agendas' => $agendas,
            'tableAgendas' => $filtered,
            'stats' => $stats,
            'filters' => $filters,
            'mode' => $mode,
            'monthOptions' => $monthOptions,
            'categories' => $categories,
            'statuses' => $statuses,
        ]);
    }

    /**
     * Endpoint JSON untuk komponen kalender bulanan interaktif (/agenda/events).
     */
    public function events(Request $request): JsonResponse
    {
        $allActive = PortalDummyData::agendas()
            ->where('is_active', true)
            ->sortBy('tanggal')
            ->values();

        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'jenis' => trim((string) $request->query('jenis', '')),
            'kategori' => trim((string) $request->query('kategori', '')),
            'status' => trim((string) $request->query('status', '')),
            'bulan' => '',
        ];

        $month = (int) $request->query('month', 0);
        $year = (int) $request->query('year', 0);

        $filtered = $this->applyFilters($allActive, $filters);

        if ($month >= 1 && $month <= 12 && $year >= 2000 && $year <= 2100) {
            $filtered = $filtered->filter(function (array $item) use ($month, $year) {
                $date = Carbon::parse($item['tanggal']);

                return $date->month === $month && $date->year === $year;
            })->values();
        }

        $events = $filtered->map(function (array $item) {
            $mulai = str_replace(':', '.', substr($item['jam_mulai'], 0, 5));
            $selesai = str_replace(':', '.', substr($item['jam_selesai'], 0, 5));

            return [
                'id' => $item['id'],
                'judul' => $item['judul'],
                'slug' => $item['slug'],
                'tanggal' => $item['tanggal'],
                'jenis' => $item['jenis'],
                'kategori' => $item['kategori'],
                'waktu' => "{$mulai}–{$selesai} WIB",
                'lokasi' => $item['lokasi'],
                'pemateri' => $item['pemateri'],
                'status_acara' => $item['status_acara'],
                'url' => route('agenda.show', $item['slug']),
            ];
        })->values();

        return response()->json([
            'events' => $events,
            'total' => $events->count(),
        ]);
    }

    /**
     * Menampilkan detail lengkap satu agenda kajian atau kegiatan.
     */
    public function show(string $slug): View
    {
        $allActive = PortalDummyData::agendas()->where('is_active', true)->values();
        $agenda = $allActive->firstWhere('slug', $slug);

        abort_if(! $agenda, 404);

        $related = $allActive
            ->where('slug', '!=', $slug)
            ->sortBy('tanggal')
            ->take(3)
            ->values();

        return view('public.agenda.show', [
            'siteSetting' => PortalDummyData::siteSetting(),
            'systemLinks' => PortalDummyData::systemLinks(),
            'agenda' => $agenda,
            'related' => $related,
        ]);
    }

    /**
     * Menerapkan filter pencarian, jenis, kategori, status, dan bulan.
     */
    private function applyFilters(Collection $items, array $filters): Collection
    {
        return $items->filter(function (array $item) use ($filters) {
            if ($filters['q'] !== '') {
                $needle = mb_strtolower($filters['q']);
                $haystack = mb_strtolower(implode(' ', [
                    $item['judul'],
                    $item['pemateri'],
                    $item['lokasi'],
                    $item['kategori'],
                    $item['jenis'],
                ]));

                if (! str_contains($haystack, $needle)) {
                    return false;
                }
            }

            if ($filters['jenis'] !== '' && $item['jenis'] !== $filters['jenis']) {
                return false;
            }

            if ($filters['kategori'] !== '' && $item['kategori'] !== $filters['kategori']) {
                return false;
            }

            if ($filters['status'] !== '' && $item['status_acara'] !== $filters['status']) {
                return false;
            }

            if ($filters['bulan'] !== '' && ! str_starts_with($item['tanggal'], $filters['bulan'])) {
                return false;
            }

            return true;
        })->values();
    }
}
