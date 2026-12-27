@props([
    'item' => null,
    'title' => null,
    'summary' => null,
    'date' => null,
    'category' => 'Berita Kampus',
    'image' => null,
    'href' => '#',
])

@php
    $judul = $title ?? data_get($item, 'judul', '');
    $ringkasan = $summary ?? data_get($item, 'ringkasan', '');
    $kategori = data_get($item, 'kategori') ?: $category;
    $rawDate = $date ?? data_get($item, 'tanggal_terbit');
    $formattedDate = $rawDate instanceof \DateTimeInterface
        ? \Illuminate\Support\Carbon::instance($rawDate)->locale('id')->translatedFormat('d M Y')
        : (is_string($rawDate) && $rawDate !== '' ? \Illuminate\Support\Carbon::parse($rawDate)->locale('id')->translatedFormat('d M Y') : null);
    $rawImage = $image ?? data_get($item, 'gambar_sampul');
    $imageUrl = $rawImage
        ? (str_starts_with($rawImage, 'http') || str_starts_with($rawImage, 'data:') ? $rawImage : asset('storage/' . ltrim($rawImage, '/')))
        : null;
    $link = $href !== '#'
        ? $href
        : (data_get($item, 'slug') && Route::has('berita.show') ? route('berita.show', data_get($item, 'slug')) : '#');
@endphp

<article {{ $attributes->merge(['class' => 'group flex h-full flex-col overflow-hidden rounded-lg border border-border bg-surface-card shadow-card transition-all ease-state-change hover:shadow-card-hover']) }}>
    <a href="{{ $link }}" class="flex h-full flex-col">
        <div class="relative aspect-video w-full overflow-hidden bg-soft-emerald">
            @if ($imageUrl)
                <img
                    src="{{ $imageUrl }}"
                    alt="{{ $judul }}"
                    loading="lazy"
                    class="h-full w-full object-cover transition-transform duration-surface-enter ease-surface-enter group-hover:scale-[1.03]"
                >
            @else
                <div class="flex h-full w-full items-center justify-center text-primary/35" aria-hidden="true">
                    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.25">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5" />
                    </svg>
                </div>
            @endif
        </div>

        <div class="flex flex-1 flex-col gap-2 p-5">
            <div class="flex flex-wrap items-center gap-2 text-label-sm text-on-surface-secondary tabular-nums">
                @if ($formattedDate)
                    <span>{{ $formattedDate }}</span>
                    <span aria-hidden="true">•</span>
                @endif
                <span class="font-semibold text-primary">{{ $kategori }}</span>
            </div>

            <h3 class="font-title text-title-md text-on-surface transition-colors group-hover:text-primary line-clamp-2">
                {{ $judul }}
            </h3>

            @if ($ringkasan)
                <p class="text-body-sm text-on-surface-secondary line-clamp-2">
                    {{ $ringkasan }}
                </p>
            @endif

            <span class="mt-auto inline-flex items-center gap-1 pt-2 font-label text-label-md text-primary transition-colors group-hover:text-primary-hover">
                Baca Selengkapnya
                <span aria-hidden="true" class="transition-transform group-hover:translate-x-0.5">→</span>
            </span>
        </div>
    </a>
</article>
