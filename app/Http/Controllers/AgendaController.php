<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesPublicUploads;
use App\Models\Agenda;
use App\Models\SiteSetting;
use App\Models\SystemLink;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AgendaController extends Controller
{
    use HandlesPublicUploads;

    /**
     * Halaman khusus Agenda Kajian & Jadwal Kegiatan (filter + 3 mode tampilan).
     */
    public function index(Request $request): View
    {
        $siteSetting = SiteSetting::current();
        $systemLinks = SystemLink::query()->active()->ordered()->get();

        $baseQuery = Agenda::query()->publiclyVisible();
        $stats = [
            'kajian' => (clone $baseQuery)->ofJenis('Agenda Kajian')->count(),
            'kegiatan' => (clone $baseQuery)->ofJenis('Jadwal Kegiatan')->count(),
            'akan_datang' => (clone $baseQuery)->ofStatus('Akan Datang')->count(),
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

        $query = $this->applyFilters(
            Agenda::query()->with('user')->publiclyVisible(),
            $filters
        )->ordered();

        $paginated = (clone $query)->paginate(6)->withQueryString();
        $paginated->setCollection(
            $paginated->getCollection()->map(fn (Agenda $a) => $this->presentAgenda($a))
        );

        $tableAgendas = $query->get()->map(fn (Agenda $a) => $this->presentAgenda($a));

        $monthOptions = Agenda::query()
            ->publiclyVisible()
            ->orderBy('tanggal_mulai')
            ->pluck('tanggal_mulai')
            ->map(fn ($date) => Carbon::parse($date)->format('Y-m'))
            ->unique()
            ->values()
            ->mapWithKeys(fn (string $ym) => [
                $ym => Carbon::createFromFormat('Y-m', $ym)->locale('id')->translatedFormat('F Y'),
            ]);

        $categories = Agenda::query()
            ->publiclyVisible()
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $statuses = ['Akan Datang', 'Berlangsung', 'Selesai'];

        return view('public.agenda.index', [
            'siteSetting' => $siteSetting,
            'systemLinks' => $systemLinks,
            'agendas' => $paginated,
            'tableAgendas' => $tableAgendas,
            'stats' => $stats,
            'filters' => $filters,
            'mode' => $mode,
            'monthOptions' => $monthOptions,
            'categories' => $categories,
            'statuses' => $statuses,
        ]);
    }

    /**
     * Endpoint JSON untuk kalender bulanan interaktif (/agenda/events).
     */
    public function events(Request $request): JsonResponse
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'jenis' => trim((string) $request->query('jenis', '')),
            'kategori' => trim((string) $request->query('kategori', '')),
            'status' => trim((string) $request->query('status', '')),
            'bulan' => '',
        ];

        $query = $this->applyFilters(
            Agenda::query()->publiclyVisible(),
            $filters
        );

        $month = (int) $request->query('month', 0);
        $year = (int) $request->query('year', 0);

        if ($month >= 1 && $month <= 12 && $year >= 2000 && $year <= 2100) {
            $query->inMonth($year, $month);
        }

        $events = $query->orderBy('tanggal_mulai')
            ->orderBy('jam_mulai')
            ->get()
            ->map(function (Agenda $item) {
                $mulai = str_replace(':', '.', substr((string) $item->jam_mulai, 0, 5));
                $selesai = str_replace(':', '.', substr((string) $item->jam_selesai, 0, 5));

                return [
                    'id' => $item->id,
                    'judul' => $item->judul,
                    'slug' => $item->slug,
                    'tanggal' => $item->tanggal_mulai?->toDateString(),
                    'jenis' => $item->jenis,
                    'kategori' => $item->kategori,
                    'waktu' => "{$mulai}–{$selesai} WIB",
                    'lokasi' => $item->lokasi,
                    'pemateri' => $item->pemateri,
                    'status_acara' => $item->status_acara,
                    'url' => route('agenda.show', $item->slug),
                ];
            })
            ->values();

        return response()->json([
            'events' => $events,
            'total' => $events->count(),
        ]);
    }

    /**
     * Halaman detail agenda berdasarkan slug.
     */
    public function show(string $slug): View
    {
        $record = Agenda::query()
            ->with('user')
            ->publiclyVisible()
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Agenda::query()
            ->with('user')
            ->publiclyVisible()
            ->where('id', '!=', $record->id)
            ->ordered()
            ->limit(3)
            ->get()
            ->map(fn (Agenda $a) => $this->presentAgenda($a));

        return view('public.agenda.show', [
            'siteSetting' => SiteSetting::current(),
            'systemLinks' => SystemLink::query()->active()->ordered()->get(),
            'agenda' => $this->presentAgenda($record),
            'related' => $related,
        ]);
    }

    private function applyFilters(Builder $query, array $filters): Builder
    {
        if ($filters['q'] !== '') {
            $term = '%' . mb_strtolower($filters['q']) . '%';
            $query->where(function (Builder $sub) use ($term) {
                $sub->whereRaw('LOWER(judul) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(pemateri) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(lokasi) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(kategori) LIKE ?', [$term]);
            });
        }

        if ($filters['jenis'] !== '') {
            $query->ofJenis($filters['jenis']);
        }

        if ($filters['kategori'] !== '') {
            $query->ofKategori($filters['kategori']);
        }

        if ($filters['status'] !== '') {
            $query->ofStatus($filters['status']);
        }

        if ($filters['bulan'] !== '' && preg_match('/^(\d{4})-(\d{2})$/', $filters['bulan'], $matches)) {
            $query->inMonth((int) $matches[1], (int) $matches[2]);
        }

        return $query;
    }

    private function presentAgenda(Agenda $a): array
    {
        return [
            'id' => $a->id,
            'judul' => $a->judul,
            'slug' => $a->slug,
            'jenis' => $a->jenis,
            'kategori' => $a->kategori,
            'pemateri' => $a->pemateri,
            'lokasi' => $a->lokasi,
            'tanggal' => $a->tanggal_mulai?->toDateString(),
            'tanggal_selesai' => $a->tanggal_selesai?->toDateString(),
            'jam_mulai' => substr((string) $a->jam_mulai, 0, 5),
            'jam_selesai' => substr((string) $a->jam_selesai, 0, 5),
            'kuota' => $a->kuota,
            'link' => $a->link,
            'status_acara' => $a->status_acara,
            'gambar' => $this->resolvePublicUrl($a->gambar),
            'deskripsi' => $a->deskripsi,
            'rundown' => [],
        ];
    }
}
