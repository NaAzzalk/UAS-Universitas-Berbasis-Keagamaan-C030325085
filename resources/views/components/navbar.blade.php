@props([
    'setting' => null,
])

@php
    $data = $setting ?? ($siteSetting ?? null);
    $nama = data_get($data, 'nama_institusi') ?: 'Universitas Islam Al-Hikmah';
    $singkatan = data_get($data, 'singkatan') ?: 'UIA Al-Hikmah';
    $tagline = data_get($data, 'tagline') ?: 'Ilmu • Adab • Peradaban';
    $logoPath = data_get($data, 'logo');

    $homeUrl = Route::has('home') ? route('home') : url('/');
    $agendaUrl = Route::has('agenda.index') ? route('agenda.index') : url('/agenda');
    $beritaUrl = Route::has('berita.index') ? route('berita.index') : ($homeUrl . '#berita');
    $pengumumanUrl = Route::has('pengumuman.index') ? route('pengumuman.index') : ($homeUrl . '#pengumuman');
    $prodiUrl = Route::has('prodi.index') ? route('prodi.index') : ($homeUrl . '#program-studi');
    $loginUrl = Route::has('login') ? route('login') : url('/login');
    $adminUrl = Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin');

    $navItems = [
        ['label' => 'Beranda', 'href' => $homeUrl, 'active' => request()->is('/')],
        ['label' => 'Profil', 'href' => $homeUrl . '#profil', 'active' => false],
        ['label' => 'Program Studi', 'href' => $prodiUrl, 'active' => request()->is('program-studi*')],
        ['label' => 'Agenda', 'href' => $agendaUrl, 'active' => request()->is('agenda*')],
        ['label' => 'Berita', 'href' => $beritaUrl, 'active' => request()->is('berita*')],
        ['label' => 'Pengumuman', 'href' => $pengumumanUrl, 'active' => request()->is('pengumuman*')],
        ['label' => 'Fasilitas', 'href' => $homeUrl . '#fasilitas', 'active' => false],
        ['label' => 'Kontak', 'href' => $homeUrl . '#kontak', 'active' => false],
    ];
@endphp

<header
    x-data="{ mobileMenuOpen: false }"
    x-on:keydown.escape.window="mobileMenuOpen = false"
    class="sticky top-0 z-40 border-b border-border bg-surface-card/95 backdrop-blur-sm"
>
    <div class="uia-container flex h-14 items-center justify-between gap-4 lg:h-[72px]">
        {{-- Logo & nama institusi --}}
        <a href="{{ $homeUrl }}" class="flex min-w-0 items-center gap-2.5 lg:gap-3">
            @if ($logoPath)
                <img
                    src="{{ asset('storage/' . ltrim($logoPath, '/')) }}"
                    alt="Logo {{ $nama }}"
                    class="h-9 w-9 shrink-0 rounded-control object-contain lg:h-10 lg:w-10"
                >
            @else
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-control bg-primary text-accent shadow-card lg:h-10 lg:w-10" aria-hidden="true">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <rect x="6" y="6" width="12" height="12" rx="1" />
                        <rect x="6" y="6" width="12" height="12" rx="1" transform="rotate(45 12 12)" />
                        <circle cx="12" cy="12" r="2.2" fill="currentColor" stroke="none" />
                    </svg>
                </span>
            @endif

            <div class="min-w-0 leading-tight">
                <span class="block truncate font-headline text-title-sm font-bold text-primary sm:hidden">
                    {{ $singkatan }}
                </span>
                <span class="hidden truncate font-headline text-title-md font-bold text-primary sm:block">
                    {{ $nama }}
                </span>
                <span class="hidden truncate text-[11px] font-medium text-on-surface-secondary sm:block">
                    {{ $tagline }}
                </span>
            </div>
        </a>

        {{-- Navigasi desktop --}}
        <nav aria-label="Navigasi utama" class="hidden items-center gap-1 xl:gap-2 lg:flex">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    @if ($item['active']) aria-current="page" @endif
                    class="relative whitespace-nowrap px-2.5 py-2 font-label text-label-lg transition-colors ease-state-change {{ $item['active'] ? 'text-primary' : 'text-on-surface-secondary hover:text-primary' }}"
                >
                    {{ $item['label'] }}
                    @if ($item['active'])
                        <span class="absolute right-2.5 bottom-0 left-2.5 h-[3px] rounded-full bg-accent" aria-hidden="true"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Tombol aksi & hamburger mobile --}}
        <div class="flex shrink-0 items-center gap-2">
            @auth
                <a href="{{ $adminUrl }}" class="uia-btn-primary px-3.5 py-2 text-label-md lg:px-5 lg:py-2.5 lg:text-label-lg">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                    </svg>
                    <span class="hidden sm:inline">Panel Admin</span>
                    <span class="sm:hidden">Admin</span>
                </a>
            @else
                <a href="{{ $loginUrl }}" class="uia-btn-primary px-3.5 py-2 text-label-md lg:px-5 lg:py-2.5 lg:text-label-lg">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                    </svg>
                    <span>Login</span>
                </a>
            @endauth

            <button
                type="button"
                @click="mobileMenuOpen = !mobileMenuOpen"
                :aria-expanded="mobileMenuOpen.toString()"
                aria-controls="uia-mobile-drawer"
                aria-label="Buka menu navigasi"
                class="inline-flex h-10 w-10 items-center justify-center rounded-control border border-border text-on-surface transition-colors hover:bg-soft-emerald hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent lg:hidden"
            >
                <svg x-show="!mobileMenuOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
                <svg x-show="mobileMenuOpen" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Drawer navigasi mobile --}}
    <div
        id="uia-mobile-drawer"
        x-show="mobileMenuOpen"
        x-cloak
        x-transition:enter="transition ease-surface-enter duration-surface-enter"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-state-change duration-state-change"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="border-t border-border bg-surface-card shadow-card-hover lg:hidden"
    >
        <nav aria-label="Navigasi seluler" class="uia-container space-y-1 py-3">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    @click="mobileMenuOpen = false"
                    @if ($item['active']) aria-current="page" @endif
                    class="flex items-center justify-between rounded-control px-3 py-2.5 font-label text-label-lg transition-colors {{ $item['active'] ? 'bg-soft-emerald text-primary' : 'text-on-surface-secondary hover:bg-surface hover:text-primary' }}"
                >
                    <span>{{ $item['label'] }}</span>
                    @if ($item['active'])
                        <span class="h-2 w-2 rounded-full bg-accent" aria-hidden="true"></span>
                    @endif
                </a>
            @endforeach
        </nav>
    </div>
</header>
