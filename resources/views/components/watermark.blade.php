@props([
    'size' => 'md',
    'position' => 'top-right',
    'opacity' => 'opacity-[0.05]',
])

@php
    $sizeClasses = match ($size) {
        'sm' => 'h-48 w-48',
        'lg' => 'h-96 w-96',
        default => 'h-64 w-64',
    };

    $positionClasses = match ($position) {
        'top-left' => '-top-12 -left-12',
        'bottom-left' => '-bottom-14 -left-14',
        'bottom-right' => '-bottom-12 -right-12',
        'center' => 'top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2',
        default => '-top-12 -right-12',
    };
@endphp

{{-- Motif watermark bintang geometris Islami 8 sudut (hanya untuk area hero, visi, footer, & sidebar admin) --}}
<svg
    aria-hidden="true"
    viewBox="0 0 200 200"
    fill="none"
    {{ $attributes->merge(['class' => "pointer-events-none absolute select-none text-white {$sizeClasses} {$positionClasses} {$opacity}"]) }}
>
    <rect x="42" y="42" width="116" height="116" stroke="currentColor" stroke-width="4" />
    <rect x="42" y="42" width="116" height="116" stroke="currentColor" stroke-width="4" transform="rotate(45 100 100)" />
    <circle cx="100" cy="100" r="34" stroke="currentColor" stroke-width="3" />
</svg>
