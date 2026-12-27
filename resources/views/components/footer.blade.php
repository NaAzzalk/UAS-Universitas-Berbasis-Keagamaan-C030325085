@props([
    'setting' => null,
    'systemLinks' => [],
])

@php
    $data = $setting ?? ($siteSetting ?? null);
    $nama = data_get($data, 'nama_institusi') ?: 'Universitas Islam Al-Hikmah';
    $alamat = data_get($data, 'alamat') ?: 'Jl. Pendidikan Islam No. 88, Ciputat Timur, Tangerang Selatan, Banten 15412';
    $telepon = data_get($data, 'telepon') ?: '(021) 7452-8810';
    $email = data_get($data, 'email') ?: 'humas@uia.ac.id';
    $jamLayanan = data_get($data, 'jam_layanan') ?: 'Senin–Jumat, 08.00–16.00 WIB';
    $teksFooter = data_get($data, 'teks_footer') ?: ('© ' . date('Y') . ' ' . $nama . '. Hak cipta dilindungi.');

    $homeUrl = Route::has('home') ? route('home') : url('/');
    $agendaUrl = Route::has('agenda.index') ? route('agenda.index') : url('/agenda');
    $beritaUrl = Route::has('berita.index') ? route('berita.index') : ($homeUrl . '#berita');
    $prodiUrl = Route::has('prodi.index') ? route('prodi.index') : ($homeUrl . '#program-studi');
    $links = collect($systemLinks ?? []);
@endphp

<footer id="kontak" class="relative overflow-hidden bg-primary text-white">
    <x-watermark size="lg" position="bottom-left" opacity="opacity-[0.05]" />
    <x-watermark size="md" position="top-right" opacity="opacity-[0.04]" />

    <div class="uia-container relative z-10 py-12 lg:py-16">
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4 lg:gap-10">
            {{-- Kolom 1: Identitas & alamat kampus --}}
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-control bg-white/10 text-accent" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                            <rect x="6" y="6" width="12" height="12" rx="1" />
                            <rect x="6" y="6" width="12" height="12" rx="1" transform="rotate(45 12 12)" />
                            <circle cx="12" cy="12" r="2.2" fill="currentColor" stroke="none" />
                        </svg>
                    </span>
                    <span class="font-headline text-title-md font-bold leading-snug text-white">
                        {{ $nama }}
                    </span>
                </div>

                <p class="text-body-sm leading-relaxed text-white/80">
                    {{ $alamat }}
                </p>
            </div>

            {{-- Kolom 2: Tautan cepat --}}
            <div>
                <h3 class="mb-4 font-title text-title-sm text-accent">Tautan Cepat</h3>
                <ul class="space-y-2.5 text-body-sm text-white/80">
                    <li><a href="{{ $homeUrl }}#profil" class="transition-colors hover:text-white">Profil Universitas</a></li>
                    <li><a href="{{ $prodiUrl }}" class="transition-colors hover:text-white">Program Studi</a></li>
                    <li><a href="{{ $agendaUrl }}" class="transition-colors hover:text-white">Agenda Kajian &amp; Kegiatan</a></li>
                    <li><a href="{{ $beritaUrl }}" class="transition-colors hover:text-white">Berita &amp; Kabar Kampus</a></li>
                    <li><a href="{{ $homeUrl }}#fasilitas" class="transition-colors hover:text-white">Fasilitas Kampus</a></li>
                </ul>
            </div>

            {{-- Kolom 3: Tautan sistem informasi --}}
            <div>
                <h3 class="mb-4 font-title text-title-sm text-accent">Tautan Sistem</h3>
                <ul class="space-y-2.5 text-body-sm text-white/80">
                    @forelse ($links as $link)
                        <li>
                            <a
                                href="{{ data_get($link, 'url', '#') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 transition-colors hover:text-white"
                            >
                                <span>{{ data_get($link, 'nama') }}</span>
                                <svg class="h-3.5 w-3.5 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                                </svg>
                            </a>
                        </li>
                    @empty
                        <li><a href="{{ $homeUrl }}#program-studi" class="transition-colors hover:text-white">Portal Akademik</a></li>
                        <li><a href="{{ $homeUrl }}#fasilitas" class="transition-colors hover:text-white">Perpustakaan Digital</a></li>
                        <li><a href="{{ $agendaUrl }}" class="transition-colors hover:text-white">Kalender Kegiatan</a></li>
                    @endforelse
                </ul>
            </div>

            {{-- Kolom 4: Kontak & jam layanan --}}
            <div>
                <h3 class="mb-4 font-title text-title-sm text-accent">Kontak &amp; Layanan</h3>
                <ul class="space-y-2.5 text-body-sm text-white/80 tabular-nums">
                    <li>Telepon: {{ $telepon }}</li>
                    <li>Email: {{ $email }}</li>
                    <li>{{ $jamLayanan }}</li>
                </ul>
            </div>
        </div>

        <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-white/15 pt-6 text-label-sm text-white/75 sm:flex-row">
            <p>{{ $teksFooter }}</p>
            <div class="flex items-center gap-5">
                <a href="{{ $homeUrl }}" class="transition-colors hover:text-white">Beranda</a>
                <a href="{{ $agendaUrl }}" class="transition-colors hover:text-white">Agenda</a>
            </div>
        </div>
    </div>
</footer>
