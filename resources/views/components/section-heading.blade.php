@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'align' => 'left',
    'invert' => false,
])

@php
    $isCenter = $align === 'center';
    $eyebrowColor = $invert ? 'text-accent' : 'text-primary';
    $titleColor = $invert ? 'text-white' : 'text-on-surface';
    $subtitleColor = $invert ? 'text-white/80' : 'text-on-surface-secondary';
@endphp

<div {{ $attributes->merge(['class' => $isCenter ? 'mx-auto max-w-2xl text-center' : 'flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between']) }}>
    <div class="{{ $isCenter ? 'space-y-2' : 'max-w-2xl space-y-1.5' }}">
        @if ($eyebrow)
            <p class="font-label text-label-md uppercase tracking-wider {{ $eyebrowColor }}">
                {{ $eyebrow }}
            </p>
        @endif

        <h2 class="font-headline text-headline-lg-mobile font-bold tracking-tight sm:text-headline-lg {{ $titleColor }}">
            {{ $title }}
        </h2>

        @if ($subtitle)
            <p class="text-body-md {{ $subtitleColor }}">
                {{ $subtitle }}
            </p>
        @endif
    </div>

    @if (! $isCenter && $slot->isNotEmpty())
        <div class="shrink-0">
            {{ $slot }}
        </div>
    @endif
</div>
