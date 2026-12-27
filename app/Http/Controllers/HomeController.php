<?php

namespace App\Http\Controllers;

use App\Support\PortalDummyData;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan beranda utama Portal Universitas Islam Al-Hikmah.
     */
    public function index(): View
    {
        $siteSetting = PortalDummyData::siteSetting();
        $heroSlides = PortalDummyData::heroSlides();
        $leaderMessage = PortalDummyData::leaderMessage();
        $agendas = PortalDummyData::agendas()
            ->where('is_active', true)
            ->sortBy('tanggal')
            ->values();
        $news = PortalDummyData::news()->take(4);
        $announcements = PortalDummyData::announcements()->take(4);
        $visionMissions = PortalDummyData::visionMissions();
        $studyPrograms = PortalDummyData::studyPrograms()->take(4);
        $facilities = PortalDummyData::facilities();
        $testimonials = PortalDummyData::testimonials();
        $systemLinks = PortalDummyData::systemLinks();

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
