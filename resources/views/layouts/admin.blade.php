@props([
    'title' => null,
    'breadcrumb' => null,
])

@php
    $pageTitle = $title
        ? "{$title} — Admin UIA"
        : (View::hasSection('title') ? trim($__env->yieldContent('title')) . ' — Admin UIA' : 'Dashboard — Admin UIA');

    $crumb = $breadcrumb ?? (View::hasSection('breadcrumb') ? trim($__env->yieldContent('breadcrumb')) : ($title ?? 'Dashboard'));

    $user = auth()->user();
    $userName = $user?->name ?? 'Pengelola UIA';
    $userInitials = collect(explode(' ', trim($userName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'U';

    $roleLabel = 'Pengelola';
    $roleStatus = 'editor';
    if ($user && method_exists($user, 'hasRole')) {
        if ($user->hasRole('super_admin')) {
            $roleLabel = 'Super Admin';
            $roleStatus = 'super_admin';
        } elseif ($user->hasRole('editor')) {
            $roleLabel = 'Editor';
            $roleStatus = 'editor';
        }
    }

    $homeUrl = Route::has('home') ? route('home') : url('/');
    $logoutUrl = Route::has('logout') ? route('logout') : url('/logout');
    $dashboardUrl = Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin');

    $routeOrHash = fn (string $name) => Route::has($name) ? route($name) : '#';
@endphp

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }}</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full bg-surface text-on-surface antialiased">
    <div
        x-data="{ sidebarOpen: false }"
        x-on:keydown.escape.window="sidebarOpen = false"
        class="flex min-h-screen"
    >
        {{-- Backdrop drawer mobile --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition:enter="transition ease-surface-enter duration-surface-enter"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-state-change duration-state-change"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-[1px] lg:hidden"
            aria-hidden="true"
        ></div>

        {{-- Sidebar kiri tetap 260px (desktop) / drawer geser (mobile) --}}
        <aside
            id="uia-admin-sidebar"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 flex w-[260px] shrink-0 flex-col overflow-hidden bg-primary text-white shadow-xl transition-transform duration-surface-enter ease-surface-enter lg:sticky lg:top-0 lg:h-screen lg:shadow-none"
            aria-label="Navigasi panel admin"
        >
            {{-- Watermark bintang geometris 8 sudut di bawah sidebar --}}
            <x-watermark size="md" position="bottom-left" opacity="opacity-[0.06]" />

            {{-- Brand header sidebar --}}
            <div class="relative z-10 flex h-16 items-center justify-between gap-2 border-b border-white/10 px-5">
                <a href="{{ $dashboardUrl }}" class="flex min-w-0 items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-control bg-white/10 text-accent" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                            <rect x="6" y="6" width="12" height="12" rx="1" />
                            <rect x="6" y="6" width="12" height="12" rx="1" transform="rotate(45 12 12)" />
                            <circle cx="12" cy="12" r="2.2" fill="currentColor" stroke="none" />
                        </svg>
                    </span>
                    <div class="min-w-0 leading-tight">
                        <span class="block truncate font-title text-title-sm font-bold text-white">UIA Admin Portal</span>
                        <span class="block truncate text-[11px] text-white/65">Panel Pengelola</span>
                    </div>
                </a>

                <button
                    type="button"
                    @click="sidebarOpen = false"
                    aria-label="Tutup menu samping"
                    class="rounded-control p-1.5 text-white/75 transition-colors hover:bg-white/10 hover:text-white lg:hidden"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Daftar menu berbasis hak akses (@can / @canany) sesuai docs/PRD.md --}}
            <nav class="relative z-10 flex-1 space-y-5 overflow-y-auto px-3 py-4">
                {{-- Menu Dashboard --}}
                <div>
                    <x-admin.sidebar-link :href="$dashboardUrl" :active="request()->routeIs('admin.dashboard') || request()->is('admin')">
                        <x-slot:icon>
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                            </svg>
                        </x-slot:icon>
                        Dashboard
                    </x-admin.sidebar-link>
                </div>

                {{-- Grup: Modul Utama --}}
                @canany(['agenda.lihat'])
                    <div class="space-y-1">
                        <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-white/50">Modul Utama</p>
                        @can('agenda.lihat')
                            <x-admin.sidebar-link :href="$routeOrHash('admin.agendas.index')" :active="request()->routeIs('admin.agendas.*') || request()->is('admin/agenda*')" badge="Baru">
                                <x-slot:icon>
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                    </svg>
                                </x-slot:icon>
                                Agenda &amp; Kegiatan
                            </x-admin.sidebar-link>
                        @endcan
                    </div>
                @endcanany

                {{-- Grup: Konten Portal --}}
                @canany(['hero_slider.lihat', 'sambutan.lihat', 'berita.lihat', 'pengumuman.lihat', 'visi_misi.lihat', 'prodi.lihat', 'fasilitas.lihat', 'testimoni.lihat', 'tautan_sistem.lihat'])
                    <div class="space-y-1">
                        <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-white/50">Konten Portal</p>

                        @can('hero_slider.lihat')
                            <x-admin.sidebar-link :href="$routeOrHash('admin.hero-slides.index')" :active="request()->routeIs('admin.hero-slides.*')">
                                <x-slot:icon>
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Z" />
                                    </svg>
                                </x-slot:icon>
                                Hero Slider
                            </x-admin.sidebar-link>
                        @endcan

                        @can('sambutan.lihat')
                            <x-admin.sidebar-link :href="$routeOrHash('admin.leader-messages.edit')" :active="request()->routeIs('admin.leader-messages.*')">
                                <x-slot:icon>
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                    </svg>
                                </x-slot:icon>
                                Sambutan Pimpinan
                            </x-admin.sidebar-link>
                        @endcan

                        @can('berita.lihat')
                            <x-admin.sidebar-link :href="$routeOrHash('admin.news.index')" :active="request()->routeIs('admin.news.*')">
                                <x-slot:icon>
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5" />
                                    </svg>
                                </x-slot:icon>
                                Berita
                            </x-admin.sidebar-link>
                        @endcan

                        @can('pengumuman.lihat')
                            <x-admin.sidebar-link :href="$routeOrHash('admin.announcements.index')" :active="request()->routeIs('admin.announcements.*')">
                                <x-slot:icon>
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" />
                                    </svg>
                                </x-slot:icon>
                                Pengumuman
                            </x-admin.sidebar-link>
                        @endcan

                        @can('visi_misi.lihat')
                            <x-admin.sidebar-link :href="$routeOrHash('admin.vision-missions.index')" :active="request()->routeIs('admin.vision-missions.*')">
                                <x-slot:icon>
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0 2.77-.693a9 9 0 0 1 6.208.682l.108.054a9 9 0 0 0 6.086.71l3.114-.732a48.524 48.524 0 0 1-.005-10.499l-3.11.732a9 9 0 0 1-6.085-.711l-.108-.054a9 9 0 0 0-6.208-.682L3 4.5M3 15V4.5" />
                                    </svg>
                                </x-slot:icon>
                                Visi &amp; Misi
                            </x-admin.sidebar-link>
                        @endcan

                        @can('prodi.lihat')
                            <x-admin.sidebar-link :href="$routeOrHash('admin.study-programs.index')" :active="request()->routeIs('admin.study-programs.*')">
                                <x-slot:icon>
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                                    </svg>
                                </x-slot:icon>
                                Program Studi
                            </x-admin.sidebar-link>
                        @endcan

                        @can('fasilitas.lihat')
                            <x-admin.sidebar-link :href="$routeOrHash('admin.facilities.index')" :active="request()->routeIs('admin.facilities.*')">
                                <x-slot:icon>
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                                    </svg>
                                </x-slot:icon>
                                Fasilitas
                            </x-admin.sidebar-link>
                        @endcan

                        @can('testimoni.lihat')
                            <x-admin.sidebar-link :href="$routeOrHash('admin.testimonials.index')" :active="request()->routeIs('admin.testimonials.*')">
                                <x-slot:icon>
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                                    </svg>
                                </x-slot:icon>
                                Testimoni
                            </x-admin.sidebar-link>
                        @endcan

                        @can('tautan_sistem.lihat')
                            <x-admin.sidebar-link :href="$routeOrHash('admin.system-links.index')" :active="request()->routeIs('admin.system-links.*')">
                                <x-slot:icon>
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
                                    </svg>
                                </x-slot:icon>
                                Tautan Sistem
                            </x-admin.sidebar-link>
                        @endcan
                    </div>
                @endcanany

                {{-- Grup: Sistem --}}
                @canany(['pengguna.lihat', 'pengaturan.lihat'])
                    <div class="space-y-1">
                        <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-white/50">Sistem</p>

                        @can('pengguna.lihat')
                            <x-admin.sidebar-link :href="$routeOrHash('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                                <x-slot:icon>
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                </x-slot:icon>
                                Manajemen Pengguna
                            </x-admin.sidebar-link>
                        @endcan

                        @can('pengaturan.lihat')
                            <x-admin.sidebar-link :href="$routeOrHash('admin.settings.edit')" :active="request()->routeIs('admin.settings.*')">
                                <x-slot:icon>
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                </x-slot:icon>
                                Pengaturan Situs
                            </x-admin.sidebar-link>
                        @endcan
                    </div>
                @endcanany
            </nav>
        </aside>

        {{-- Area kerja utama --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Topbar putih --}}
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-border bg-surface-card px-4 sm:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        :aria-expanded="sidebarOpen.toString()"
                        aria-controls="uia-admin-sidebar"
                        aria-label="Buka menu navigasi admin"
                        class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-control border border-border text-on-surface transition-colors hover:bg-soft-emerald hover:text-primary lg:hidden"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <div class="flex min-w-0 items-center gap-2 text-body-sm">
                        <a href="{{ $dashboardUrl }}" class="hidden text-on-surface-secondary transition-colors hover:text-primary sm:inline">Admin</a>
                        <span class="hidden text-border sm:inline" aria-hidden="true">/</span>
                        <span class="truncate font-semibold text-on-surface">{{ $crumb }}</span>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                    <a
                        href="{{ $homeUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="hidden items-center gap-1.5 rounded-control border border-border bg-surface-card px-3 py-1.5 font-label text-label-md text-on-surface-secondary transition-colors hover:border-primary/30 hover:bg-soft-emerald hover:text-primary sm:inline-flex"
                    >
                        <span>Lihat Website</span>
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                        </svg>
                    </a>

                    <div class="hidden items-center gap-2.5 border-l border-border pl-3 md:flex">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary font-label text-label-md text-white">
                            {{ $userInitials }}
                        </span>
                        <div class="leading-tight">
                            <p class="max-w-[140px] truncate font-label text-label-md text-on-surface">{{ $userName }}</p>
                            <x-badge-status :status="$roleStatus" :label="$roleLabel" class="mt-0.5 px-2 py-0 text-[10px]" />
                        </div>
                    </div>

                    <form method="POST" action="{{ $logoutUrl }}">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 rounded-control border border-border bg-surface-card px-3 py-1.5 font-label text-label-md text-on-surface-secondary transition-colors hover:border-danger/30 hover:bg-rose-50 hover:text-danger"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            {{-- Konten halaman admin --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <x-flash-alert class="mb-5" />

                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Modal hapus global siap dipakai oleh setiap halaman admin --}}
    <x-modal-hapus />

    @stack('scripts')
</body>
</html>
