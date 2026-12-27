<?php

namespace App\Http\Controllers;

use App\Support\PortalDummyData;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class BeritaController extends Controller
{
    /**
     * Menampilkan daftar berita kampus dengan pencarian dan filter kategori.
     */
    public function index(Request $request): View
    {
        $all = PortalDummyData::news()->where('status', 'published')->values();
        $categories = $all->pluck('kategori')->unique()->values();

        $q = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        $filtered = $all->filter(function (array $item) use ($q, $kategori) {
            if ($q !== '') {
                $haystack = mb_strtolower($item['judul'] . ' ' . $item['ringkasan'] . ' ' . $item['kategori']);
                if (! str_contains($haystack, mb_strtolower($q))) {
                    return false;
                }
            }
            if ($kategori !== '' && $item['kategori'] !== $kategori) {
                return false;
            }

            return true;
        })->values();

        $page = max(1, (int) $request->query('page', 1));
        $perPage = 6;
        $news = new LengthAwarePaginator(
            $filtered->forPage($page, $perPage)->values(),
            $filtered->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('public.berita.index', [
            'siteSetting' => PortalDummyData::siteSetting(),
            'systemLinks' => PortalDummyData::systemLinks(),
            'news' => $news,
            'categories' => $categories,
            'filters' => ['q' => $q, 'kategori' => $kategori],
        ]);
    }

    /**
     * Menampilkan halaman detail berita berdasarkan slug.
     */
    public function show(string $slug): View
    {
        $all = PortalDummyData::news()->where('status', 'published')->values();
        $item = $all->firstWhere('slug', $slug);

        abort_if(! $item, 404);

        $related = $all->where('slug', '!=', $slug)->take(3)->values();

        return view('public.berita.show', [
            'siteSetting' => PortalDummyData::siteSetting(),
            'systemLinks' => PortalDummyData::systemLinks(),
            'article' => $item,
            'related' => $related,
        ]);
    }
}
