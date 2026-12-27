<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isSuperAdmin = $user->hasRole('super_admin');

        $agendaBase = Agenda::query()->when(! $isSuperAdmin, fn ($q) => $q->where('user_id', $user->id));
        $newsBase = News::query()->when(! $isSuperAdmin, fn ($q) => $q->where('user_id', $user->id));
        $annBase = Announcement::query()->when(! $isSuperAdmin, fn ($q) => $q->where('user_id', $user->id));

        $stats = [
            'total_berita' => (clone $newsBase)->count(),
            'berita_terbit' => (clone $newsBase)->published()->count(),
            'pengumuman_aktif' => (clone $annBase)->published()->notExpired()->count(),
            'agenda_kajian' => (clone $agendaBase)->ofJenis('Agenda Kajian')->count(),
            'jadwal_kegiatan' => (clone $agendaBase)->ofJenis('Jadwal Kegiatan')->count(),
            'agenda_mendatang' => (clone $agendaBase)->ofStatus('Akan Datang')->count(),
            'draft_nonaktif' => (clone $agendaBase)->where(function ($q) {
                $q->where('publikasi', 'Draft')->orWhere('is_active', false);
            })->count(),
            'total_prodi' => StudyProgram::query()->active()->count(),
            'total_fasilitas' => Facility::query()->active()->count(),
        ];

        $upcomingAgendas = (clone $agendaBase)
            ->with('user')
            ->orderBy('tanggal_mulai')
            ->orderBy('jam_mulai')
            ->limit(5)
            ->get();

        $latestNews = (clone $newsBase)
            ->with('user')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'upcomingAgendas', 'latestNews', 'isSuperAdmin'));
    }
}
