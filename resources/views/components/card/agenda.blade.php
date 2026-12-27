@props([
    'item' => null,
    'variant' => 'compact',
    'title' => null,
    'category' => null,
    'jenis' => null,
    'status' => null,
    'date' => null,
    'time' => null,
    'location' => null,
    'speaker' => null,
    'quota' => null,
    'image' => null,
    'href' => '#',
    'showShare' => false,
])

@php
    $judul = $title ?? data_get($item, 'judul', '');
    $kategori = $category ?? data_get($item, 'kategori') ?? ($jenis ?? data_get($item, 'jenis', 'Kajian'));
    $statusAcara = $status ?? data_get($item, 'status_acara', 'Akan Datang');
    $lokasi = $location ?? data_get($item, 'lokasi', '');
    $pemateri = $speaker ?? data_get($item, 'pemateri', '');
    $kuota = $quota ?? data_get($item, 'kuota');

    $rawDate = $date ?? data_get($item, 'tanggal');
    $carbonDate = null;
    if ($rawDate instanceof \DateTimeInterface) {
        $carbonDate = \Illuminate\Support\Carbon::instance($rawDate)->locale('id');
    } elseif (is_string($rawDate) && $rawDate !== '') {
        $carbonDate = \Illuminate\Support\Carbon::parse($rawDate)->locale('id');
    }
    $dayNum = $carbonDate ? $carbonDate->format('d') : '--';
    $monthShort = $carbonDate ? mb_strtoupper($carbonDate->translatedFormat('M')) : '---';

    $jamMulai = data_get($item, 'jam_mulai');
    $jamSelesai = data_get($item, 'jam_selesai');
    $waktu = $time;
    if (! $waktu && $jamMulai) {
        $mulai = str_replace(':', '.', substr((string) $jamMulai, 0, 5));
        $selesai = $jamSelesai ? str_replace(':', '.', substr((string) $jamSelesai, 0, 5)) : null;
        $waktu = $selesai ? "{$mulai}–{$selesai} WIB" : "{$mulai} WIB";
    }

    $rawImage = $image ?? data_get($item, 'gambar') ?? data_get($item, 'poster');
    $imageUrl = $rawImage
        ? (str_starts_with($rawImage, 'http') || str_starts_with($rawImage, 'data:') ? $rawImage : asset('storage/' . ltrim($rawImage, '/')))
        : null;

    $link = $href !== '#'
        ? $href
        : (data_get($item, 'slug') && Route::has('agenda.show') ? route('agenda.show', data_get($item, 'slug')) : '#');
@endphp

@if ($variant === 'poster')
    {{-- Varian Poster untuk halaman Daftar Kartu /agenda --}}
    <article
        x-data="{ copied: false }"
        {{ $attributes->merge(['class' => 'group flex h-full flex-col overflow-hidden rounded-lg border border-border bg-surface-card shadow-card transition-all ease-state-change hover:shadow-card-hover']) }}
    >
        <div class="relative aspect-video w-full overflow-hidden bg-soft-emerald">
            @if ($imageUrl)
                <img
                    src="{{ $imageUrl }}"
                    alt="{{ $judul }}"
                    loading="lazy"
                    class="h-full w-full object-cover transition-transform duration-surface-enter ease-surface-enter group-hover:scale-[1.03]"
                >
            @else
                <div class="relative flex h-full w-full items-center justify-center bg-primary text-white/30" aria-hidden="true">
                    <x-watermark size="sm" position="center" opacity="opacity-[0.08]" />
                    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.25">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                </div>
            @endif

            {{-- Badge tanggal mengambang kiri atas --}}
            <div class="absolute top-3 left-3 min-w-[52px] rounded-md border border-accent/30 bg-surface-card/95 px-2.5 py-1.5 text-center shadow-sm tabular-nums backdrop-blur-sm">
                <span class="block font-title text-title-md font-bold leading-none text-primary">{{ $dayNum }}</span>
                <span class="mt-0.5 block font-label text-[11px] uppercase leading-none text-on-surface-secondary">{{ $monthShort }}</span>
            </div>

            {{-- Badge status kanan atas --}}
            <div class="absolute top-3 right-3">
                <x-badge-status :status="$statusAcara" class="shadow-sm" />
            </div>
        </div>

        <div class="flex flex-1 flex-col gap-3 p-5">
            <div>
                <x-badge-status :status="$kategori" :label="$kategori" />
                <h3 class="mt-2 font-title text-title-md leading-snug text-on-surface line-clamp-2">
                    {{ $judul }}
                </h3>
            </div>

            <ul class="space-y-1.5 text-body-sm text-on-surface-secondary tabular-nums">
                @if ($waktu)
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>{{ $waktu }}</span>
                    </li>
                @endif
                @if ($lokasi)
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <span class="truncate">{{ $lokasi }}</span>
                    </li>
                @endif
                @if ($pemateri)
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        <span class="truncate">{{ $pemateri }}</span>
                    </li>
                @endif
                @if ($kuota)
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                        </svg>
                        <span>Kuota {{ number_format((int) $kuota, 0, ',', '.') }} peserta</span>
                    </li>
                @endif
            </ul>

            <div class="mt-auto flex items-center gap-2 pt-2">
                <a href="{{ $link }}" class="uia-btn-primary flex-1 py-2.5 text-label-md">
                    Lihat Detail
                </a>

                @if ($showShare)
                    <button
                        type="button"
                        @click="navigator.clipboard?.writeText(@js(url($link))); copied = true; setTimeout(() => copied = false, 2000)"
                        :aria-label="copied ? 'Tautan disalin' : 'Bagikan agenda'"
                        title="Salin tautan agenda"
                        class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-control border border-border bg-surface-card text-on-surface-secondary transition-colors hover:border-primary/30 hover:bg-soft-emerald hover:text-primary"
                    >
                        <svg x-show="!copied" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 1 0 0 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186 9.566-5.314m-9.566 7.5 9.566 5.314m0 0a2.25 2.25 0 1 0 3.935 2.186 2.25 2.25 0 0 0-3.935-2.186Zm0-12.814a2.25 2.25 0 1 0 3.933-2.185 2.25 2.25 0 0 0-3.933 2.185Z" />
                        </svg>
                        <svg x-show="copied" x-cloak class="h-4 w-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </button>
                @endif
            </div>
        </div>
    </article>
@else
    {{-- Varian Compact untuk seksi Highlight Agenda di Beranda --}}
    <article {{ $attributes->merge(['class' => 'flex h-full flex-col justify-between gap-4 rounded-lg border border-border bg-surface-card p-5 shadow-card transition-all ease-state-change hover:shadow-card-hover sm:p-6']) }}>
        <div class="flex items-start gap-3.5">
            <div class="min-w-[56px] shrink-0 rounded-md border border-accent/30 bg-soft-gold px-3 py-2 text-center tabular-nums">
                <span class="block font-title text-title-lg leading-none text-primary">{{ $dayNum }}</span>
                <span class="mt-1 block font-label text-label-sm uppercase leading-none text-on-surface-secondary">{{ $monthShort }}</span>
            </div>

            <div class="min-w-0 flex-1 space-y-2">
                <x-badge-status :status="$kategori" :label="$kategori" />
                <h3 class="font-title text-title-md leading-snug text-on-surface line-clamp-2">
                    {{ $judul }}
                </h3>
            </div>
        </div>

        <ul class="space-y-1.5 text-body-sm text-on-surface-secondary tabular-nums">
            @if ($waktu || $lokasi)
                <li class="flex items-center gap-2">
                    <svg class="h-4 w-4 shrink-0 text-on-surface-secondary/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span class="truncate">{{ collect([$waktu, $lokasi])->filter()->implode(' • ') }}</span>
                </li>
            @endif
            @if ($pemateri)
                <li class="flex items-center gap-2">
                    <svg class="h-4 w-4 shrink-0 text-on-surface-secondary/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                    <span class="truncate">{{ $pemateri }}</span>
                </li>
            @endif
            @if ($kuota)
                <li class="flex items-center gap-2">
                    <svg class="h-4 w-4 shrink-0 text-on-surface-secondary/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                    <span>Kuota {{ number_format((int) $kuota, 0, ',', '.') }} peserta</span>
                </li>
            @endif
        </ul>

        <footer class="flex items-center justify-between gap-2 border-t border-border pt-3.5">
            <x-badge-status :status="$statusAcara" />
            <a href="{{ $link }}" class="inline-flex items-center gap-1 whitespace-nowrap font-label text-label-md text-primary transition-colors hover:text-primary-hover">
                Lihat Detail
                <span aria-hidden="true">→</span>
            </a>
        </footer>
    </article>
@endif
