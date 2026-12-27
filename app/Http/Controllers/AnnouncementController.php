<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesPublicUploads;
use App\Models\Announcement;
use App\Models\SiteSetting;
use App\Models\SystemLink;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    use HandlesPublicUploads;

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $query = Announcement::query()
            ->with('user')
            ->published()
            ->notExpired()
            ->orderByDesc('tanggal_terbit');

        if ($q !== '') {
            $term = '%' . mb_strtolower($q) . '%';
            $query->where(function (Builder $sub) use ($term) {
                $sub->whereRaw('LOWER(judul) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(isi) LIKE ?', [$term]);
            });
        }

        $announcements = $query->get()->map(fn (Announcement $item) => $this->presentAnnouncement($item));

        return view('public.pengumuman.index', [
            'siteSetting' => SiteSetting::current(),
            'systemLinks' => SystemLink::query()->active()->ordered()->get(),
            'announcements' => $announcements,
            'q' => $q,
        ]);
    }

    public function show(string $slug): View
    {
        $record = Announcement::query()
            ->with('user')
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $others = Announcement::query()
            ->with('user')
            ->published()
            ->notExpired()
            ->where('id', '!=', $record->id)
            ->orderByDesc('tanggal_terbit')
            ->limit(3)
            ->get()
            ->map(fn (Announcement $item) => $this->presentAnnouncement($item));

        return view('public.pengumuman.show', [
            'siteSetting' => SiteSetting::current(),
            'systemLinks' => SystemLink::query()->active()->ordered()->get(),
            'announcement' => $this->presentAnnouncement($record),
            'others' => $others,
        ]);
    }

    private function presentAnnouncement(Announcement $item): array
    {
        return [
            'id' => $item->id,
            'judul' => $item->judul,
            'slug' => $item->slug,
            'isi' => array_values(array_filter(preg_split("/\r?\n\r?\n/", (string) $item->isi))),
            'lampiran' => $this->resolvePublicUrl($item->lampiran),
            'nama_lampiran' => $item->lampiran ? basename($item->lampiran) : null,
            'tanggal_terbit' => $item->tanggal_terbit?->toDateString(),
            'tanggal_berakhir' => $item->tanggal_berakhir?->toDateString(),
            'status' => $item->status,
        ];
    }
}
