<?php

namespace App\Http\Controllers;

use App\Support\PortalDummyData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    /**
     * Menampilkan daftar pengumuman resmi kampus beserta status masa berlaku dan lampiran.
     */
    public function index(Request $request): View
    {
        $all = PortalDummyData::announcements()->where('status', 'published')->values();
        $q = trim((string) $request->query('q', ''));

        $filtered = $all->filter(function (array $item) use ($q) {
            if ($q === '') {
                return true;
            }
            $haystack = mb_strtolower($item['judul'] . ' ' . implode(' ', $item['isi']));

            return str_contains($haystack, mb_strtolower($q));
        })->values();

        return view('public.pengumuman.index', [
            'siteSetting' => PortalDummyData::siteSetting(),
            'systemLinks' => PortalDummyData::systemLinks(),
            'announcements' => $filtered,
            'q' => $q,
        ]);
    }

    /**
     * Menampilkan detail pengumuman resmi lengkap dengan tautan unduh lampiran.
     */
    public function show(string $slug): View
    {
        $all = PortalDummyData::announcements()->where('status', 'published')->values();
        $item = $all->firstWhere('slug', $slug);

        abort_if(! $item, 404);

        $others = $all->where('slug', '!=', $slug)->take(3)->values();

        return view('public.pengumuman.show', [
            'siteSetting' => PortalDummyData::siteSetting(),
            'systemLinks' => PortalDummyData::systemLinks(),
            'announcement' => $item,
            'others' => $others,
        ]);
    }
}
