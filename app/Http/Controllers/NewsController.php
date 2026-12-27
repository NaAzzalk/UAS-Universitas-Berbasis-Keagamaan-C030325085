<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesPublicUploads;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\SystemLink;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    use HandlesPublicUploads;

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        $query = News::query()->with('user')->latestPublished();

        if ($q !== '') {
            $term = '%' . mb_strtolower($q) . '%';
            $query->where(function (Builder $sub) use ($term) {
                $sub->whereRaw('LOWER(judul) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(ringkasan) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(kategori) LIKE ?', [$term]);
            });
        }

        if ($kategori !== '') {
            $query->ofKategori($kategori);
        }

        $news = $query->paginate(6)->withQueryString();
        $news->setCollection(
            $news->getCollection()->map(fn (News $item) => $this->presentNews($item))
        );

        $categories = News::query()
            ->published()
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('public.berita.index', [
            'siteSetting' => SiteSetting::current(),
            'systemLinks' => SystemLink::query()->active()->ordered()->get(),
            'news' => $news,
            'categories' => $categories,
            'filters' => ['q' => $q, 'kategori' => $kategori],
        ]);
    }

    public function show(string $slug): View
    {
        $record = News::query()
            ->with('user')
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $related = News::query()
            ->with('user')
            ->latestPublished()
            ->where('id', '!=', $record->id)
            ->limit(3)
            ->get()
            ->map(fn (News $item) => $this->presentNews($item));

        return view('public.berita.show', [
            'siteSetting' => SiteSetting::current(),
            'systemLinks' => SystemLink::query()->active()->ordered()->get(),
            'article' => $this->presentNews($record),
            'related' => $related,
        ]);
    }

    private function presentNews(News $item): array
    {
        return [
            'id' => $item->id,
            'judul' => $item->judul,
            'slug' => $item->slug,
            'kategori' => $item->kategori,
            'ringkasan' => $item->ringkasan,
            'isi' => array_values(array_filter(preg_split("/\r?\n\r?\n/", (string) $item->isi))),
            'gambar_sampul' => $this->resolvePublicUrl($item->gambar_sampul),
            'penulis' => $item->user?->name ?? 'Humas UIA',
            'tanggal_terbit' => $item->tanggal_terbit?->toDateString(),
            'status' => $item->status,
        ];
    }
}
