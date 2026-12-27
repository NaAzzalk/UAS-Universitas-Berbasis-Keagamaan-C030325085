@props([
    'item' => null,
    'name' => null,
    'degree' => null,
    'accreditation' => null,
    'head' => null,
    'image' => null,
    'href' => '#',
])

@php
    $nama = $name ?? data_get($item, 'nama', '');
    $jenjang = $degree ?? data_get($item, 'jenjang', 'S1');
    $akreditasi = $accreditation ?? data_get($item, 'akreditasi');
    $kaprodi = $head ?? data_get($item, 'nama_ketua_prodi');
    $rawImage = $image ?? data_get($item, 'gambar');
    $imageUrl = $rawImage
        ? (str_starts_with($rawImage, 'http') || str_starts_with($rawImage, 'data:') ? $rawImage : asset('storage/' . ltrim($rawImage, '/')))
        : null;
    $link = $href !== '#'
        ? $href
        : (data_get($item, 'slug') && Route::has('prodi.show') ? route('prodi.show', data_get($item, 'slug')) : '#');
@endphp

<article {{ $attributes->merge(['class' => 'group flex h-full flex-col overflow-hidden rounded-lg border border-border bg-surface-card shadow-card transition-all ease-state-change hover:shadow-card-hover']) }}>
    <div class="relative aspect-video w-full overflow-hidden bg-soft-emerald">
        @if ($imageUrl)
            <img
                src="{{ $imageUrl }}"
                alt="Program Studi {{ $nama }}"
                loading="lazy"
                class="h-full w-full object-cover transition-transform duration-surface-enter ease-surface-enter group-hover:scale-[1.03]"
            >
        @else
            <div class="flex h-full w-full items-center justify-center text-primary/35" aria-hidden="true">
                <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.25">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                </svg>
            </div>
        @endif
    </div>

    <div class="flex flex-1 flex-col gap-2.5 p-4 sm:p-5">
        <div class="flex flex-wrap items-center gap-1.5">
            @if ($jenjang)
                <x-badge-status :status="$jenjang" :label="$jenjang" />
            @endif
            @if ($akreditasi)
                <x-badge-status :status="$akreditasi" :label="$akreditasi" />
            @endif
        </div>

        <h3 class="font-title text-title-sm leading-snug text-on-surface sm:text-title-md">
            {{ $nama }}
        </h3>

        @if ($kaprodi)
            <p class="text-label-sm text-on-surface-secondary">Kaprodi: {{ $kaprodi }}</p>
        @endif

        <a href="{{ $link }}" class="mt-auto inline-flex items-center gap-1 pt-1 font-label text-label-md text-primary transition-colors hover:text-primary-hover">
            Detail Program
            <span aria-hidden="true" class="transition-transform group-hover:translate-x-0.5">→</span>
        </a>
    </div>
</article>
